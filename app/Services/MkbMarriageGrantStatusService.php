<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Push marriage-grant status for mkb_applications to CRM MarriageGrantStatus API.
 * Logs every attempt to mkb_status_api_logs.
 *
 * Uses CMP DB connection (mysql10) — same data as cmp-web MkbMarriageGrantStatusService.
 * Runtime: storetvccommiteeverifi / mkbstoretvccommiteeverifi → statusCode 12/13.
 */
class MkbMarriageGrantStatusService
{
    protected MkbStatusApiLogService $logService;

    /** CMP / MKB tables live on mysql10 in pwdlive. */
    private const DB = 'mysql10';

    public function __construct(MkbStatusApiLogService $logService)
    {
        $this->logService = $logService;
    }

    private const CRM_ENDPOINT = 'MaryumKoBtao/MarriageGrantStatus';

    /**
     * Sync status for all (or selected) mkb_applications CNICs.
     * Only posts to CRM when status changed vs last successful mkb_status_api_logs entry
     * (or last push failed / never sent). Use $force to always send.
     *
     * Posts in concurrent batches and aborts early if CRM keeps timing out.
     *
     * @param  array<int, string>  $cnics
     * @return array<int, array<string, mixed>>
     */
    public function syncAll(array $cnics = [], bool $force = false): array
    {
        $query = DB::connection(self::DB)->table('mkb_applications')
            ->whereNotNull('cnic')
            ->where('cnic', '!=', '')
            ->whereNotNull('mkb_user_id');

        if (!empty($cnics)) {
            $clean = array_map(fn ($c) => str_replace('-', '', (string) $c), $cnics);
            $query->whereIn('cnic', $clean);
        }

        $applications = $query->orderBy('id')->get();
        $results = [];
        $pending = [];

        foreach ($applications as $app) {
            $prepared = $this->prepareSync($app, $force);

            if (!empty($prepared['skipped'])) {
                $results[] = $prepared['result'];
                continue;
            }

            $pending[] = $prepared;
        }

        if ($pending === []) {
            return $results;
        }

        $concurrency = max(1, (int) config('services.mkb_crm.concurrency', 5));
        $abortAfter = max(1, (int) config('services.mkb_crm.abort_after_timeouts', 3));
        $consecutiveTimeouts = 0;
        $aborted = false;

        foreach (array_chunk($pending, $concurrency) as $batch) {
            if ($aborted || $consecutiveTimeouts >= $abortAfter) {
                $aborted = true;
                foreach ($batch as $item) {
                    $results[] = $this->abortResult(
                        $item['payload'],
                        'Aborted — CRM timed out repeatedly; remaining CNICs not sent.'
                    );
                }
                continue;
            }

            $batchResults = $this->postBatchToCrm($batch);

            foreach ($batchResults as $result) {
                $results[] = $result;

                if ($this->isTimeoutFailure($result)) {
                    $consecutiveTimeouts++;
                } else {
                    $consecutiveTimeouts = 0;
                }
            }

            if ($consecutiveTimeouts >= $abortAfter) {
                $aborted = true;
            }
        }

        return $results;
    }

    /**
     * Build update-status shaped payload from current CMP tables and POST to CRM
     * only when status has updated since last successful log.
     *
     * @param  object  $app  mkb_applications row
     * @return array<string, mixed>
     */
    public function syncOne($app, bool $force = false): array
    {
        $prepared = $this->prepareSync($app, $force);

        if (!empty($prepared['skipped']) || empty($prepared['ready'])) {
            return $prepared['result'];
        }

        return $this->postBatchToCrm([$prepared])[0];
    }

    /**
     * Runtime push: resolve mkb_applications by user_id (or bride CNIC) and POST to CRM.
     * Used when DD→SWO assign (6/7), SWO (8/9/10/11), TVC concern (12/13),
     * DD verify (14/15), PSC Verified (16), Event Placed (17),
     * NADRA responsemessage (19–24), BVS Done (18–24), or Amount Loaded (25/26).
     *
     * @return array<string, mixed>|null
     */
    public function syncByUserId($userId, bool $force = true): ?array
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return null;
        }

        $cnic = null;
        $brideInfo = DB::connection(self::DB)->table('brideinfos')->where('user_id', $userId)->first();
        if ($brideInfo && !empty($brideInfo->bride_cnic)) {
            $cnic = str_replace('-', '', (string) $brideInfo->bride_cnic);
        }

        $app = DB::connection(self::DB)->table('mkb_applications')
            ->whereNotNull('mkb_user_id')
            ->where(function ($q) use ($userId, $cnic) {
                $q->where('user_id', $userId);
                if ($cnic) {
                    $q->orWhere('cnic', $cnic);
                }
            })
            ->orderByDesc('id')
            ->first();

        // Non-MKB applicants: no CRM push, no mkb_status_api_logs row
        if (!$app) {
            return null;
        }

        return $this->syncOne($app, $force);
    }

    /**
     * @param  object  $app
     * @return array{skipped?: bool, ready?: bool, payload?: array, result?: array}
     */
    private function prepareSync($app, bool $force): array
    {
        $cnic = str_replace('-', '', (string) $app->cnic);
        $payload = $this->buildStatusPayload($app, $cnic);

        if (!$force && !$this->shouldPushToCrm($payload)) {
            return [
                'skipped' => true,
                'result' => [
                    'cnic' => $cnic,
                    'applicationid' => $payload['applicationid'],
                    'success' => true,
                    'skipped' => true,
                    'message' => 'Skipped — status already pushed (no update in mkb_status_api_logs).',
                    'payload' => $payload,
                    'response' => null,
                ],
            ];
        }

        return [
            'ready' => true,
            'payload' => $payload,
        ];
    }

    /**
     * @param  array<int, array{payload: array<string, mixed>}>  $batch
     * @return array<int, array<string, mixed>>
     */
    private function postBatchToCrm(array $batch): array
    {
        $url = $this->crmUrl();
        $headers = $this->crmHeaders();
        $timeout = (int) config('services.mkb_crm.timeout', 8);

        // Laravel 8 has no connectTimeout(); total timeout covers connect + response.
        $responses = Http::pool(function (Pool $pool) use ($batch, $url, $headers, $timeout) {
            foreach ($batch as $index => $item) {
                $pool->as((string) $index)
                    ->timeout($timeout)
                    ->acceptJson()
                    ->asJson()
                    ->withHeaders($headers)
                    ->post($url, $item['payload']);
            }
        });

        $results = [];

        foreach ($batch as $index => $item) {
            $payload = $item['payload'];
            $cnic = $payload['cnic'] ?? '-';
            $response = $responses[(string) $index] ?? null;

            try {
                if ($response instanceof \Throwable) {
                    throw $response;
                }

                if ($response === null) {
                    throw new ConnectionException('No response from CRM pool');
                }

                $body = $response->json();
                if ($body === null) {
                    $body = $response->body();
                }

                $responseData = [
                    'http_status' => $response->status(),
                    'body' => $body,
                ];

                $httpStatus = (int) ($responseData['http_status'] ?? 0);
                $success = $httpStatus >= 200 && $httpStatus < 300;
                // 400 is a bad payload for this CNIC only. Skip it and keep the batch going.
                $crmRejected = $httpStatus === 400;
                $message = $success
                    ? 'Status pushed to CRM successfully'
                    : ('CRM rejected status push (HTTP ' . ($responseData['http_status'] ?? 'n/a') . ')');

                $result = [
                    'cnic' => $cnic,
                    'applicationid' => $payload['applicationid'],
                    'success' => $success,
                    'skipped' => false,
                    'crm_rejected' => $crmRejected,
                    'message' => $message,
                    'payload' => $payload,
                    'response' => $responseData,
                ];

                $this->storeLog($payload, $responseData, $success, $message);
                $results[] = $result;
            } catch (\Throwable $e) {
                Log::error('MKB CRM status sync failed', [
                    'cnic' => $cnic,
                    'error' => $e->getMessage(),
                ]);

                $result = [
                    'cnic' => $cnic,
                    'applicationid' => $payload['applicationid'],
                    'success' => false,
                    'skipped' => false,
                    'message' => $e->getMessage(),
                    'payload' => $payload,
                    'response' => ['error' => $e->getMessage()],
                    'timeout' => $this->messageLooksLikeTimeout($e->getMessage()),
                ];

                $this->storeLog($payload, $result['response'], false, $e->getMessage());
                $results[] = $result;
            }
        }

        return $results;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function abortResult(array $payload, string $message): array
    {
        $result = [
            'cnic' => $payload['cnic'] ?? '-',
            'applicationid' => $payload['applicationid'] ?? null,
            'success' => false,
            'skipped' => false,
            'aborted' => true,
            'message' => $message,
            'payload' => $payload,
            'response' => ['error' => $message],
            'timeout' => true,
        ];

        $this->storeLog($payload, $result['response'], false, $message);

        return $result;
    }

    /**
     * @param  array<string, mixed>  $result
     */
    private function isTimeoutFailure(array $result): bool
    {
        if (!empty($result['timeout'])) {
            return true;
        }

        return $this->messageLooksLikeTimeout((string) ($result['message'] ?? ''));
    }

    private function messageLooksLikeTimeout(string $message): bool
    {
        $lower = strtolower($message);

        return str_contains($lower, 'timed out')
            || str_contains($lower, 'timeout')
            || str_contains($lower, 'cURL error 28');
    }

    /**
     * Push only when:
     * - never successfully sent to CRM, or
     * - last CRM push failed, or
     * - current statusCode differs from last successful CRM push.
     *
     * @param  array<string, mixed>  $payload
     */
    private function shouldPushToCrm(array $payload): bool
    {
        $cnic = $payload['cnic'] ?? null;
        $applicationId = isset($payload['applicationid']) ? (string) $payload['applicationid'] : null;
        $currentStatusCode = (int) ($payload['statusCode'] ?? 0);

        $lastLog = DB::connection(self::DB)->table('mkb_status_api_logs')
            ->where('endpoint', self::CRM_ENDPOINT)
            ->where(function ($q) use ($cnic, $applicationId) {
                if ($cnic) {
                    $q->where('cnic', $cnic);
                }
                if ($applicationId) {
                    $q->orWhere('application_id', $applicationId);
                }
            })
            ->orderByDesc('id')
            ->first();

        // Never pushed before → send
        if (!$lastLog) {
            return true;
        }

        // Last attempt failed → retry
        if (!(bool) $lastLog->success) {
            return true;
        }

        // Status changed since last successful push → send
        return (int) $lastLog->status_code !== $currentStatusCode;
    }

    /**
     * Same shape as /api/mkb/update-status request body.
     *
     * @return array<string, mixed>
     */
    public function buildStatusPayload($app, string $cnic): array
    {
        $brideInfo = DB::connection(self::DB)->table('brideinfos')->where('bride_cnic', $cnic)->first();

        $userId = $app->user_id ?? ($brideInfo->user_id ?? null);

        if (!$userId && $brideInfo) {
            $userId = $brideInfo->user_id;
        }

        $flags = [
            'dd_assign' => 0,
            'swo_verification' => 0,
            'tc_verification' => 0,
            'dd_verification' => 0,
            'psc_verification' => 0,
            'bvs_verification' => 0,
            'amount' => 0,
            'remarks' => 'Application status sync',
            'statusCode' => 5,
        ];

        // DD Assigned to SWO — statusCode 6 Assigned / 7 Not Assigned
        if ($brideInfo) {
            if (!empty($brideInfo->swoid)) {
                $flags['statusCode'] = 6;
                $flags['remarks'] = 'DD Assigned to SWO - Assigned';
            } elseif (!empty($brideInfo->assigndate)) {
                $flags['statusCode'] = 7;
                $flags['remarks'] = 'DD Assigned to SWO - Not Assigned';
            }
        }

        // SWO
        $swo = DB::connection(self::DB)->table('tvcrejections')->where('user_id', $userId)->first();
        if ($swo) {
            $flags['swo_verification'] = 1;
            $rejected = $swo->rejected ?? '';
            $flags['statusCode'] = match ($rejected) {
                'Verified' => 8,
                'Rejected because already married' => 9,
                'Rejected because not interested' => 10,
                'Rejected because not eligible' => 11,
                default => 8,
            };
            if (!empty($swo->reason)) {
                $flags['remarks'] = $swo->reason;
            } elseif ($flags['statusCode'] === 8) {
                $flags['remarks'] = 'Application verified successfully';
            }
        }

        // TVC
        $tvc = DB::connection(self::DB)->table('tvc_committees')->where('user_id', $userId)->first();
        if ($tvc) {
            $flags['tc_verification'] = 1;
            $concern = strtolower((string) ($tvc->concern ?? ''));
            if ($concern === 'verified') {
                $flags['statusCode'] = 12;
                $flags['remarks'] = 'Verified by TVC Committee';
            } else {
                $flags['statusCode'] = 13;
                $flags['remarks'] = $tvc->concern ?? 'Rejected by TVC';
            }
        }

        // DD assign / verification
        if ($brideInfo && !empty($brideInfo->ddverify)) {
            $flags['dd_assign'] = 1;
            $dd = strtolower((string) $brideInfo->ddverify);

            if ($dd === 'pending') {
                $flags['statusCode'] = 0;
                $flags['remarks'] = $brideInfo->ddremarks ?? 'Assigned to DD';
            } elseif ($dd === 'verified') {
                $flags['dd_verification'] = 1;
                $flags['statusCode'] = 14;
                $flags['remarks'] = $brideInfo->ddremarks ?? 'Application Verified by DD';
            } elseif ($dd === 'not interested') {
                $flags['dd_verification'] = 1;
                $flags['statusCode'] = 15;
                $flags['remarks'] = $brideInfo->ddremarks ?? 'Application Rejected by DD';
            }
        }

        // PSC
        $psc = DB::connection(self::DB)->table('psc_meetings')
            ->where('user_id', $userId)
            ->where('concern', 'Verified')
            ->first();
        if ($psc) {
            $flags['psc_verification'] = 1;
            $flags['statusCode'] = 16;
            $flags['remarks'] = $psc->feedback ?: 'Verified by PSC';
        }

        // Event Placed (wedding_date on bopaccounts)
        $eventPlaced = DB::connection(self::DB)->table('bopaccounts')
            ->where('user_id', $userId)
            ->where('wedding', '1')
            ->whereNotNull('wedding_date')
            ->exists();
        if ($eventPlaced) {
            $flags['statusCode'] = 17;
            $flags['remarks'] = 'Event Placed';
        }

        $account = DB::connection(self::DB)->table('accounts')->where('user_id', $userId)->first();
        $nadraResponseStatus = null;

        // NADRA Import responsemessage failures (statusCode 19–24)
        if ($account && (string) ($account->bopresponse ?? '') === '0') {
            $nadraResponseStatus = $this->resolveResponseMessageStatusCode(
                $account->responsemessage ?? null
            );
            if ($nadraResponseStatus !== null) {
                $flags['statusCode'] = $nadraResponseStatus['code'];
                $flags['remarks'] = $nadraResponseStatus['remarks'];
            }
        }

        // BVS
        if ($account && strtolower((string) ($account->bvs_status ?? '')) === 'yes') {
            $flags['bvs_verification'] = 1;
            $flags['statusCode'] = 18;
            $flags['remarks'] = 'BVS Done - Successful';
        }

        // Amount
        if ($account && $account->amount_loaded !== null && $account->amount_loaded !== '') {
            $flags['amount'] = is_numeric($account->amount_loaded)
                ? (float) $account->amount_loaded
                : 0;
            $amountVal = strtolower((string) $account->amount_loaded);
            $flags['statusCode'] = $amountVal === '0' ? 26 : 25;
            $flags['remarks'] = $amountVal === '0' ? 'Amount Loaded - Pending' : 'Amount Loaded - Done';
        }

        // Application submitted / DD→SWO assign only (no later stage)
        if (
            $flags['swo_verification'] === 0
            && $flags['tc_verification'] === 0
            && $flags['dd_assign'] === 0
            && $flags['dd_verification'] === 0
            && $flags['psc_verification'] === 0
            && $flags['bvs_verification'] === 0
            && !$eventPlaced
            && $nadraResponseStatus === null
            && (!$account || $account->amount_loaded === null || $account->amount_loaded === '')
        ) {
            if ($brideInfo && !empty($brideInfo->swoid)) {
                $flags['statusCode'] = 6;
                $flags['remarks'] = 'DD Assigned to SWO - Assigned';
            } elseif ($brideInfo && !empty($brideInfo->assigndate)) {
                $flags['statusCode'] = 7;
                $flags['remarks'] = 'DD Assigned to SWO - Not Assigned';
            } else {
                $flags['statusCode'] = 5;
                $flags['remarks'] = 'Application Submitted Successfully';
            }
        }

        return [
            'applicationid' => $app->mkb_user_id,
            'cnic' => $cnic,
            'dd_assign' => $flags['dd_assign'],
            'swo_verification' => $flags['swo_verification'],
            'tc_verification' => $flags['tc_verification'],
            'dd_verification' => $flags['dd_verification'],
            'psc_verification' => $flags['psc_verification'],
            'bvs_verification' => $flags['bvs_verification'],
            'amount' => $flags['amount'],
            'remarks' => $flags['remarks'],
            'marriagegrantremotid' => $app->id,
            'statusCode' => $flags['statusCode'],
        ];
    }

    /**
     * Map accounts.responsemessage (Nadra Status import) to CRM statusCode 19–24.
     * Returns null for unknown messages (e.g. CARD PRODUCTION PENDING).
     *
     * @return array{code: int, remarks: string}|null
     */
    private function resolveResponseMessageStatusCode(?string $responseMessage): ?array
    {
        $status = $this->normalizeVerificationMessage($responseMessage);
        if ($status === '' || $status === '0') {
            return [
                'code' => 19,
                'remarks' => 'BVS Done - unsuccessful',
            ];
        }

        $mapped = $this->mapVerificationMessageToStatus($responseMessage);
        if ($mapped === null) {
            return null;
        }

        // Successful belongs to BVS path only; NADRA unsuccessful uses 19–24.
        if ($mapped['code'] === 18) {
            return [
                'code' => 19,
                'remarks' => 'BVS Done - unsuccessful',
            ];
        }

        return $mapped;
    }

    /**
     * @return array{code: int, remarks: string}|null
     */
    private function mapVerificationMessageToStatus(?string $value): ?array
    {
        $status = $this->normalizeVerificationMessage($value);
        if ($status === '') {
            return null;
        }

        return match (true) {
            $status === 'successful' => [
                'code' => 18,
                'remarks' => 'BVS Done - Successful',
            ],
            $status === 'unsuccessful' => [
                'code' => 19,
                'remarks' => 'BVS Done - unsuccessful',
            ],
            $status === 'citizen number is not verified' => [
                'code' => 20,
                'remarks' => 'BVS Done - Citizen number is not verified',
            ],
            $status === 'incorrect issue date' => [
                'code' => 21,
                'remarks' => 'BVS Done - Incorrect issue date',
            ],
            in_array($status, [
                'new identity card issued',
                'new identity card has been issued against this citizen number',
            ], true) => [
                'code' => 22,
                'remarks' => 'BVS Done - New identity card has been issued against this citizen number',
            ],
            in_array($status, [
                'cnic does not exist',
                'cnic does not exist in nadra database',
                'cnic does not exists in nadra database',
            ], true) => [
                'code' => 23,
                'remarks' => 'BVS Done - CNIC does not exist in NADRA database',
            ],
            $status === 'invalid citizen number' => [
                'code' => 24,
                'remarks' => 'BVS Done - Invalid citizen number',
            ],
            default => null,
        };
    }

    private function normalizeVerificationMessage(?string $value): string
    {
        $status = strtolower(trim((string) $value));
        $status = preg_replace('/^bvs\s+done\s*-\s*/i', '', $status) ?? $status;

        return rtrim(trim($status), '.');
    }

    private function crmUrl(): string
    {
        $url = (string) config('services.mkb_crm.status_url');

        if (!str_contains($url, 'api-version=')) {
            $url .= (str_contains($url, '?') ? '&' : '?') . 'api-version=1';
        }

        return $url;
    }

    /**
     * @return array<string, string>
     */
    private function crmHeaders(): array
    {
        $username = (string) config('services.mkb_crm.username');
        $password = (string) config('services.mkb_crm.password');
        $appVersion = (string) config('services.mkb_crm.app_version', '1.3.0');
        $systemName = (string) config('services.mkb_crm.system_name', 'CM1000-ADWC');

        $headers = [
            'APP_VERSION_NO' => $appVersion,
            'SystemName' => $systemName,
        ];

        if ($username !== '' && $password !== '') {
            $headers['Username'] = $username;
            $headers['Password'] = $password;
        }

        return $headers;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  mixed  $responseData
     */
    private function storeLog(array $payload, $responseData, bool $success, ?string $message): void
    {
        try {
            $this->logService->log([
                'endpoint' => self::CRM_ENDPOINT,
                'cnic' => $payload['cnic'] ?? null,
                'application_id' => $payload['applicationid'] ?? null,
                'marriage_grant_remote_id' => $payload['marriagegrantremotid'] ?? null,
                'status_code' => $payload['statusCode'] ?? null,
                'api_user_id' => null,
                'success' => $success,
                'message' => $message,
                'request_data' => array_merge($payload, [
                    '_crm_url' => config('services.mkb_crm.status_url'),
                ]),
                'response_data' => $responseData,
                'updated_fields' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error('mkb_status_api_logs write failed', ['error' => $e->getMessage()]);
        }
    }
}
