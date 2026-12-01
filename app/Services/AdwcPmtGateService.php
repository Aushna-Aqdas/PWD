<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * ADWC workflow PMT gate:
 * - If ADWC already has numeric pmt_score → use it (≤45 allow, >45 block)
 * - If missing / NA / not found → call BISP PMT API (retry once on NA), save on ADWC applicants only
 * - Then allow forward or return "PMT not exist"
 * - Device handover stage should not call this gate
 * - MKB (mkb_adwc) restriction waived through configured date; score is still fetched/saved
 */
class AdwcPmtGateService
{
    public const DD_CONN = 'mysql11';

    public const THRESHOLD = 45.0;

    // Match WCCM applicants.pmt_status values (same ADWC DB via mysql11)
    public const STATUS_CLEARED = 'cleared';
    public const STATUS_REJECTED_HIGH = 'rejected_high';
    public const STATUS_REJECTED_NOT_FOUND = 'rejected_not_found';
    public const STATUS_API_ERROR = 'api_error';
    public const STATUS_PENDING = 'pending';

    protected BispPmtService $bispPmtService;

    public function __construct(?BispPmtService $bispPmtService = null)
    {
        $this->bispPmtService = $bispPmtService ?? app(BispPmtService::class);
    }

    /**
     * Gate an existing ADWC applicant by id.
     *
     * @return array{allowed:bool,message:string,pmt_score:float|string|null,pmt_status:?string}
     */
    public function ensureEligibleForApplicant(int $applicantId): array
    {
        $applicant = DB::connection(self::DD_CONN)->table('applicants')
            ->where('id', $applicantId)
            ->whereNull('softdel')
            ->first();

        if (! $applicant) {
            return $this->deny('Applicant not found.', null, null);
        }

        $decision = $this->ensureEligibleForCnic(
            (string) ($applicant->cnic ?? ''),
            (int) $applicant->id,
            $applicant->source ?? null
        );
        $decision['cnic'] = $applicant->cnic ?? null;
        $decision['applicant_id'] = $applicantId;

        return $decision;
    }

    /**
     * Gate by CNIC (e.g. before promoting adwc_applications → applicants).
     * When $applicantId is provided, result is saved on that row.
     *
     * @return array{allowed:bool,message:string,pmt_score:float|string|null,pmt_status:?string}
     */
    public function ensureEligibleForCnic(string $cnic, ?int $applicantId = null, ?string $source = null): array
    {
        $cnic = preg_replace('/[^0-9]/', '', $cnic ?? '');
        if ($cnic === '' || strlen($cnic) < 13) {
            return $this->deny('Invalid CNIC for PMT check.', null, self::STATUS_REJECTED_NOT_FOUND);
        }

        if ($applicantId === null) {
            $row = DB::connection(self::DD_CONN)->table('applicants')
                ->whereRaw('REPLACE(REPLACE(cnic, "-", ""), " ", "") = ?', [$cnic])
                ->whereNull('softdel')
                ->orderByDesc('id')
                ->first();
            $applicantId = $row->id ?? null;
            $source = $source ?? ($row->source ?? null);
        }

        // Already have numeric score on ADWC → decide without re-fetch
        if ($applicantId) {
            $applicant = DB::connection(self::DD_CONN)->table('applicants')
                ->where('id', $applicantId)
                ->first();

            $source = $source ?? ($applicant->source ?? null);

            if ($this->isNumericScore($applicant->pmt_score ?? null)) {
                return $this->finalizeDecision(
                    $this->decideFromNumeric((float) $applicant->pmt_score),
                    $source
                );
            }
        }

        // Missing / NA / not found → always call PMT API, save on ADWC, then decide
        $result = $this->fetchPmtWithNaRetry($cnic);
        if (! ($result['success'] ?? false)) {
            $this->persistApplicantPmt($applicantId, null, self::STATUS_API_ERROR, null);

            return $this->finalizeDecision(
                $this->deny(
                    'PMT verification failed. Please try again shortly.',
                    null,
                    self::STATUS_API_ERROR
                ),
                $source
            );
        }

        $rawScore = $result['pmt_score'] ?? null;
        $householdId = $result['household_id'] ?? null;

        if (! $this->isNumericScore($rawScore)) {
            $this->persistApplicantPmt($applicantId, null, self::STATUS_REJECTED_NOT_FOUND, $householdId);

            return $this->finalizeDecision(
                $this->deny('PMT not exist', null, self::STATUS_REJECTED_NOT_FOUND),
                $source
            );
        }

        $score = (float) $rawScore;
        $status = $score <= self::THRESHOLD ? self::STATUS_CLEARED : self::STATUS_REJECTED_HIGH;
        $this->persistApplicantPmt($applicantId, $score, $status, $householdId);

        return $this->finalizeDecision($this->decideFromNumeric($score), $source);
    }

    /**
     * MKB applications keep calling BISP, but are not blocked through the end of this date.
     * From the next day the normal rejection applies again.
     */
    public function restrictionWaivedForMkb(?string $source): bool
    {
        if (strtolower((string) $source) !== 'mkb_adwc') {
            return false;
        }

        $until = (string) config('services.adwc.mkb_pmt_restriction_until', '2026-11-01');

        try {
            $deadline = Carbon::parse($until, 'Asia/Karachi')->endOfDay();
        } catch (Throwable $e) {
            $deadline = Carbon::parse('2026-11-01', 'Asia/Karachi')->endOfDay();
        }

        return now('Asia/Karachi')->lte($deadline);
    }

    public function isPmtBlockingProgress(?string $status): bool
    {
        return in_array($status, [
            self::STATUS_PENDING,
            self::STATUS_API_ERROR,
            self::STATUS_REJECTED_HIGH,
            self::STATUS_REJECTED_NOT_FOUND,
        ], true);
    }

    /**
     * @param  array{allowed:bool,message:string,pmt_score:float|string|null,pmt_status:?string}  $decision
     * @return array{allowed:bool,message:string,pmt_score:float|string|null,pmt_status:?string}
     */
    protected function finalizeDecision(array $decision, ?string $source): array
    {
        if (($decision['allowed'] ?? false) || ! $this->restrictionWaivedForMkb($source)) {
            return $decision;
        }

        $until = config('services.adwc.mkb_pmt_restriction_until', '2026-11-01');

        return [
            'allowed' => true,
            'message' => 'PMT recorded. MKB eligibility restriction waived until ' . $until
                . ($decision['pmt_score'] !== null ? ' (PMT: ' . $decision['pmt_score'] . ')' : ''),
            'pmt_score' => $decision['pmt_score'] ?? null,
            'pmt_status' => $decision['pmt_status'] ?? self::STATUS_CLEARED,
        ];
    }

    /**
     * @return array{allowed:bool,message:string,pmt_score:float|string|null,pmt_status:?string}
     */
    protected function decideFromNumeric(float $score): array
    {
        if ($score <= self::THRESHOLD) {
            return [
                'allowed' => true,
                'message' => 'PMT cleared.',
                'pmt_score' => $score,
                'pmt_status' => self::STATUS_CLEARED,
            ];
        }

        return $this->deny(
            'PMT score is greater than 45. Applicant cannot proceed.',
            $score,
            self::STATUS_REJECTED_HIGH
        );
    }

    /**
     * Fetch PMT; if NA / not found, fetch once more.
     *
     * @return array{success:bool,pmt_score:mixed,household_id:mixed}
     */
    protected function fetchPmtWithNaRetry(string $cnic): array
    {
        $first = $this->bispPmtService->getPmtScore($cnic);
        if (! ($first['success'] ?? false)) {
            return $first;
        }

        if ($this->isNumericScore($first['pmt_score'] ?? null)) {
            return $first;
        }

        Log::info('ADWC PMT NA — retrying once', ['cnic' => $cnic]);

        return $this->bispPmtService->getPmtScore($cnic);
    }

    protected function persistApplicantPmt(?int $applicantId, $score, string $status, $householdId): void
    {
        if (! $applicantId) {
            return;
        }

        try {
            if (! Schema::connection(self::DD_CONN)->hasColumn('applicants', 'pmt_score')) {
                Log::warning('ADWC applicants.pmt_score column missing');

                return;
            }

            $update = [
                'updated_at' => now(),
                'pmt_score' => $this->isNumericScore($score) ? $score : null,
            ];

            if (Schema::connection(self::DD_CONN)->hasColumn('applicants', 'pmt_status')) {
                $update['pmt_status'] = $status;
            }
            if (Schema::connection(self::DD_CONN)->hasColumn('applicants', 'pmt_checked_at')) {
                $update['pmt_checked_at'] = now();
            }
            if (Schema::connection(self::DD_CONN)->hasColumn('applicants', 'household_id') && $householdId !== null) {
                $update['household_id'] = $householdId;
            }

            DB::connection(self::DD_CONN)->table('applicants')
                ->where('id', $applicantId)
                ->update($update);
        } catch (\Throwable $e) {
            Log::error('Failed to save ADWC applicant PMT', [
                'applicant_id' => $applicantId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    protected function isNumericScore($score): bool
    {
        if ($score === null || $score === '') {
            return false;
        }
        if (is_string($score) && stripos($score, 'cnic') !== false) {
            return false;
        }
        if (is_string($score) && strtoupper(trim($score)) === 'NA') {
            return false;
        }

        return is_numeric($score);
    }

    /**
     * @return array{allowed:bool,message:string,pmt_score:float|string|null,pmt_status:?string}
     */
    protected function deny(string $message, $score, ?string $status): array
    {
        return [
            'allowed' => false,
            'message' => $message,
            'pmt_score' => $score,
            'pmt_status' => $status,
        ];
    }
}
