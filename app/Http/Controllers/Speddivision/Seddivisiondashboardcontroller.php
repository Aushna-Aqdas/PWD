<?php

namespace App\Http\Controllers\Speddivision;

use App\Http\Controllers\Controller;
use App\Services\SpedApprovalHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Seddivisiondashboardcontroller extends Controller
{
    /** BOP messages jo issues mein count nahi hote (overall dashboard jaisa) */
    private const EXCLUDED = "'Account can not be opened at this time. Please retry.',
        'Agent data not found.',
        'Verification Service is down',
        'Service down. Please try again later!',
        'User data already exist',
        'User data already exist.',
        'transaction id already exist',
        'BLB account already exist with same A/C class.'";

    // ===================== PAGE =====================
    public function index()
    {
        $r       = $this->resolve();
        $deoCode = $r['deoCode'];
        $label   = $r['label'];

        return view('SpecialEducation.speddivision.Seddivisiondashboard', compact('deoCode', 'label'));
    }

    // =====================================================================
    //  DEO SCOPE  (is poore controller ka core)
    // =====================================================================
    private ?array $ctx = null;

    /**
     * Login par jo DEO hai sirf usi ke schools ka data.
     * users.district -> schools.deo_code (us district mein sab se zyada schools wala code)
     * schools.deo_code -> schools.emis_code -> himmatcards.emis_code -> students
     */
       private function resolve(): array
{
    if ($this->ctx !== null) {
        return $this->ctx;
    }

    $u = auth()->user();
    abort_if(!$u || empty($u->deo_code), 403, 'Is login ka DEO code assign nahi hai.');

    $deoCode = (int) $u->deo_code;

    $schoolCount = DB::table('schools')->where('deo_code', $deoCode)->count();
    abort_if($schoolCount === 0, 403, 'Is DEO code ke koi schools nahi mile.');

    $label = 'DEO ' . $deoCode . ' (' . $schoolCount . ' Schools)';

    $emis  = "SELECT emis_code FROM schools WHERE deo_code = $deoCode";
    $scope = "SELECT pwdpinfos_id FROM himmatcards WHERE emis_code IN ($emis)";

    return $this->ctx = compact('deoCode', 'label', 'emis', 'scope');
}

    /** DEO ke schools ke emis_code ki subquery */
    private function deoEmis(): string
    {
        return $this->resolve()['emis'];
    }

    /** DEO ke students (pwdpinfos_id) ki subquery */
    private function deoScope(): string
    {
        return $this->resolve()['scope'];
    }

    /** raw SQL mein " AND <emis column> IN (DEO schools)" */
    private function andEmis(string $col): string
    {
        return " AND $col IN (" . $this->deoEmis() . ")";
    }

    /** raw SQL mein " AND <pwdpinfos_id column> IN (DEO students)" */
    private function andScope(string $col): string
    {
        return " AND $col IN (" . $this->deoScope() . ")";
    }

    private function latestVerifierStatuses()
    {
        return DB::table('hc_verifier as hv')
            ->select('hv.pwdpinfos_id', 'hv.verification_status')
            ->whereRaw('hv.id = (SELECT MAX(latest.id) FROM hc_verifier as latest WHERE latest.pwdpinfos_id = hv.pwdpinfos_id)');
    }

    // ===================== MAIN TILES API =====================
    public function data()
    {
        ini_set('max_execution_time', 900);
        $r = $this->resolve();
        $cacheKey = 'sed_district_data_v2_' . ($r['deoCode'] ?? 'x');

        return response()->json(Cache::remember($cacheKey, 180, function () use ($r) {
            return $this->buildDashboardData($r);
        }));
    }

    private function buildDashboardData(array $r): array
    {
        $dc = $this->dcCounts();
        $ap = $this->apCounts();
        $trancheApprovals = DB::table('sped_tranche_approvals as ta')
            ->whereIn('ta.tranche', ['t1', 't2', 't3', 't4', 't5'])
            ->whereRaw('ta.pwdpinfos_id IN (' . $this->deoScope() . ')')
            ->selectRaw("
                COALESCE(SUM(ta.stage = 'verifier_approved'), 0) AS pending_deo,
                COALESCE(SUM(ta.stage = 'deo_approved'), 0) AS deo_approved,
                COALESCE(SUM(ta.stage = 'admin_approved'), 0) AS admin_final,
                COALESCE(SUM(ta.stage IN ('verifier_rejected', 'deo_rejected', 'admin_rejected')), 0) AS rejected
            ")
            ->first();
        $emis  = $r['emis'];     // schools.deo_code se is DEO ke schools ke emis_code
        $scope = $r['scope'];    // in schools ke students (pwdpinfos_id)
        $ex    = self::EXCLUDED;
        $accIds = $scope;
        $excludedVerifierStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
        $eligibleVerifierStatus = function ($query) use ($excludedVerifierStatuses) {
            $query->whereNull('v.verification_status')
                ->orWhereNotIn('v.verification_status', $excludedVerifierStatuses);
        };

        // ---- Digitized / New case / Already in HC ----
        $data = DB::table('himmatcards as hc')
            ->join('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
            ->whereRaw("hc.emis_code IN ($emis)")
            ->selectRaw("
                COUNT(CASE WHEN hc.sed = 1 THEN hc.id END) AS in_himmat_card,
                COUNT(CASE WHEN hc.sed = 2 THEN hc.id END) AS not_in_himmat_card,
                COUNT(CASE WHEN hc.sed IN (1,2) THEN hc.id END) AS total_main
            ")
            ->first();

        // ---- BOP pushed ----
        $bop_push = DB::selectOne("
            SELECT COUNT(DISTINCT h.pwdpinfos_id) AS c
            FROM hcbop_responses h
            LEFT JOIN himmatcards hc ON hc.pwdpinfos_id = h.pwdpinfos_id
            WHERE hc.sed = '2'
              AND h.responseCode IS NOT NULL
              AND h.responseMessage NOT IN ($ex)
              AND h.pwdpinfos_id IN ($accIds)
        ")->c;

        // ---- BOP accounts created ----
        $bop_account = DB::selectOne("
            SELECT COUNT(*) AS c
            FROM himmatcards h
            JOIN hc_accounts a ON h.pwdpinfos_id = a.pwdpinfos_id
            WHERE h.sed = 2
              AND a.account_no IS NOT NULL
              AND h.emis_code IN ($emis)
              AND NOT EXISTS (
                  SELECT 1
                  FROM hc_verifier hv
                  WHERE hv.pwdpinfos_id = h.pwdpinfos_id
                    AND hv.id = (
                        SELECT MAX(latest.id)
                        FROM hc_verifier latest
                        WHERE latest.pwdpinfos_id = h.pwdpinfos_id
                    )
                    AND hv.verification_status IN ('Not in my school', 'Died', 'Itself not eligible', 'Passout')
              )
        ")->c;

        // ---- BOP issues ----
        $bop_issues = DB::selectOne("
            SELECT COUNT(DISTINCT h.pwdpinfos_id) AS c
            FROM hcbop_responses h
            LEFT JOIN himmatcards hc ON hc.pwdpinfos_id = h.pwdpinfos_id
            WHERE hc.sed = '2'
              AND h.responseCode != 200
              AND h.responseMessage NOT IN ($ex)
              AND h.pwdpinfos_id IN ($accIds)
              AND NOT EXISTS (
                  SELECT 1
                  FROM hc_verifier hv
                  WHERE hv.pwdpinfos_id = hc.pwdpinfos_id
                    AND hv.id = (
                        SELECT MAX(latest.id)
                        FROM hc_verifier latest
                        WHERE latest.pwdpinfos_id = hc.pwdpinfos_id
                    )
                    AND hv.verification_status IN ('Not in my school', 'Died', 'Itself not eligible', 'Passout')
              )
        ")->c;

        // ---- SPED (CNIC) issues ---- (conditions overall dashboard wali hi hain)
        $SPED_issues = DB::selectOne("
            SELECT COUNT(*) AS c
            FROM hc_accounts
            WHERE pwdpinfos_id IN ($scope)
              AND pwdpinfos_id IN (SELECT pwdpinfos_id FROM himmatcards WHERE sed = 2)
              AND account_no IS NULL
              AND pwdpinfos_id NOT IN (SELECT pwdpinfos_id FROM hcbop_registrations)
              AND NOT EXISTS (
                  SELECT 1
                  FROM hc_verifier hv
                  WHERE hv.pwdpinfos_id = hc_accounts.pwdpinfos_id
                    AND hv.id = (
                        SELECT MAX(latest.id)
                        FROM hc_verifier latest
                        WHERE latest.pwdpinfos_id = hc_accounts.pwdpinfos_id
                    )
                    AND hv.verification_status IN ('Not in my school', 'Died', 'Itself not eligible', 'Passout')
              )
              AND (name IS NULL OR name LIKE 'null'
                OR father_spouse_name IS NULL
                OR father_spouse_name LIKE '%null%'
                OR father_spouse_name LIKE '%nill%'
                OR hc_accounts.father_spouse_name NOT REGEXP '^[a-zA-Z .]+\$'
                OR LENGTH(cnic) <> 13
                OR cnic NOT LIKE '%000000%'
                OR LENGTH(phone) <> 11
                OR phone IS NOT NULL
                OR phone LIKE '%0000000%'
                OR cnic_issuedate IS NULL
                OR cnic_issuedate LIKE '%00%'
                OR cnic_issuedate = ''
                OR dob IS NULL
                OR dob LIKE '%0000%')
        ")->c;

        // ---- Debit card status (lighter EXISTS; heavy CTE was causing 504) ----
        $counts = ['with_card' => 0, 'without_card' => 0, 'other' => 0];
        try {
            $rows = DB::select("
                SELECT /*+ MAX_EXECUTION_TIME(20000) */ va.card_status, COUNT(DISTINCT va.pwdpinfos_id) AS total
                FROM (
                    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at,
                        CASE
                            WHEN ha.card_no IS NULL THEN 'without_card'
                            WHEN ha.card_no = 'yes' THEN 'with_card'
                            WHEN ha.card_no = 'no'  THEN 'other'
                        END AS card_status
                    FROM hc_accounts AS ha
                    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                    WHERE ha.batch_no = 'SPED-Batch-1'
                      AND ha.pwdpinfos_id IN ($scope)
                      AND trans_send LIKE '%t1%'
                      AND (ha.card_no IS NULL OR ha.card_no IN ('yes','no'))
                      AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                      AND htr.created_at >= '2026-06-18 00:00:00'
                      AND htr.responseCode = '200'
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                ) AS va
                WHERE EXISTS (
                    SELECT 1
                    FROM pwd.account_transactions AS t
                    WHERE t.Accountnumber = va.account_no
                      AND t.transactiontype = 'debit'
                      AND (t.transaction_code != 'BLB' OR t.transaction_code IS NULL)
                      AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                      AND NOT EXISTS (
                          SELECT 1 FROM decredits_by_BLB d
                          WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate
                      )
                )
                GROUP BY va.card_status
            ");
            $counts = collect($rows)->pluck('total', 'card_status')->all();
        } catch (\Throwable $e) {
            Log::warning('sed-district debit card counts failed', ['error' => $e->getMessage()]);
        }

        // ---- Gender (accounts) ----
        $g = DB::selectOne("
            SELECT
                COUNT(CASE WHEN a.gender = 'male' THEN 1 END) AS male,
                COUNT(CASE WHEN a.gender = 'female' THEN 1 END) AS female,
                COUNT(CASE WHEN a.gender = 'Transgender' THEN 1 END) AS transgender
            FROM himmatcards h
            JOIN hc_accounts a ON h.pwdpinfos_id = a.pwdpinfos_id
            WHERE h.sed = 2 AND a.account_no IS NOT NULL AND h.emis_code IN ($emis)
        ");

        // ---- Card distribution ----
        $SPEDcard = DB::selectOne("
            SELECT COUNT(h.id) AS c
            FROM pwd.hc_accounts h
            LEFT JOIN himmatcards hc ON hc.pwdpinfos_id = h.pwdpinfos_id
            WHERE h.card_no = 'yes'
              AND hc.sed = 2
              AND hc.emis_code IN ($emis)
              AND h.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcboptrans_responses)
        ")->c;

        $breakdown = $bop_account > 0 ? ($SPEDcard / $bop_account) * 100 : 0;

        // ---- Verifier stats ----
        $v = DB::selectOne("
            SELECT
                SUM(CASE WHEN v.verification_status = 'Not in my school' THEN 1 ELSE 0 END) AS not_in_my_school,
                SUM(CASE WHEN v.verification_status = 'Itself not eligible' THEN 1 ELSE 0 END) AS itself_not_eligible,
                SUM(CASE WHEN v.verification_status = 'Died' THEN 1 ELSE 0 END) AS died,
                SUM(CASE WHEN v.verification_status = 'Passout' THEN 1 ELSE 0 END) AS passout
            FROM himmatcards hc
            INNER JOIN hc_verifier v ON v.pwdpinfos_id = hc.pwdpinfos_id
            WHERE hc.sed = 2 AND hc.emis_code IN ($emis)
        ");

        // ---- Director verification ----
        $topupBase = fn () => DB::table('hcbop_topups')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hcbop_topups.pwdpinfos_id')
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hcbop_topups.pwdpinfos_id')
            ->where('h.sed', '2')
            ->whereRaw("h.emis_code IN ($emis)")
            ->where($eligibleVerifierStatus);

        $directorAccepted = $topupBase()->where('hcbop_topups.director_verification', 1)->count();
        $directorRejected = $topupBase()->where('hcbop_topups.director_verification', 0)->count();
        $directorT2       = $topupBase()->where('hcbop_topups.director_verification', 1)
                                ->whereNotNull('hcbop_topups.transactions2')->count();

        $directorPending = DB::table('hc_accounts')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->whereNotNull('hc_accounts.account_no')
            ->where('h.sed', '2')
            ->whereRaw("h.emis_code IN ($emis)")
            ->where($eligibleVerifierStatus)
            ->count() - $directorAccepted - $directorRejected;

        return [
            'total_main'         => $data->total_main,
            'in_himmat_card'     => $data->in_himmat_card,
            'not_in_himmat'      => $data->not_in_himmat_card,
            'total_male'         => $g->male,
            'total_female'       => $g->female,
            'total_Transgender'  => $g->transgender,
            'bop_pushed'         => $bop_push,
            'bop_account'        => $bop_account,
            'bop_issues'         => $bop_issues,
            'SPEDissues'         => $SPED_issues,
            'debit_with_card'    => (int) ($counts['with_card'] ?? 0),
            'debit_without_card' => (int) ($counts['without_card'] ?? 0),
            'debit_other'        => (int) ($counts['other'] ?? 0),
            'carddistribute'     => $SPEDcard,
            'Breakdown'          => $breakdown,
            'inprocess'          => $data->not_in_himmat_card - $bop_account - $bop_issues - $SPED_issues,
            'not_in_my_school'    => $v->not_in_my_school ?? 0,
            'itself_not_eligible' => $v->itself_not_eligible ?? 0,
            'died'                => $v->died ?? 0,
            'passout'             => $v->passout ?? 0,
            'director_accepted'   => $directorAccepted,
            'director_rejected'   => $directorRejected,
            'director_pending'    => $directorPending,
            'topup_all_accounts' => $ap['pending_deo'],
            'director_t2_accepted'=> $directorT2,
            'ap_verifier_approved' => $ap['verifier_approved'],
            'ap_verifier_rejected' => $ap['verifier_rejected'],
            'ap_pending_deo'       => $ap['pending_deo'],
            'ap_deo_approved'      => $ap['deo_approved'],
            'ap_deo_rejected'      => $ap['deo_rejected'],
            'ap_admin_approved'    => $ap['admin_approved'],
            'ap_admin_rejected'    => $ap['admin_rejected'],
            'dc_verifier_approved' => $dc['verifier_approved'],
            'dc_pending_deo'       => $dc['pending_deo'],
            'dc_deo_approved'      => $dc['deo_approved'],
            'dc_admin_final'       => $dc['admin_final'],
            'dc_rejected'          => $dc['rejected'],
            'tranche_pending_deo'  => (int) $trancheApprovals->pending_deo,
            'tranche_deo_approved' => (int) $trancheApprovals->deo_approved,
            'tranche_admin_final'  => (int) $trancheApprovals->admin_final,
            'tranche_rejected'     => (int) $trancheApprovals->rejected,
        ];
    }

    // ===================== TRANSACTION 1 API =====================
    // Overall dashboard summary tables (cr_sped_batch1_summary etc.) DEO-wise nahi hain,
    // is liye yahan live query hai. Overall wale numbers se ek baar match zaroor check karein.
    public function transaction1()
    {
        ini_set('max_execution_time', 900);

        $r = $this->resolve();
        $cacheKey = 'sed_district_t1_v2_' . ($r['deoCode'] ?? 'x');

        return response()->json(Cache::remember($cacheKey, 180, function () use ($r) {
            $emis  = $r['emis'];
            $scope = $r['scope'];

            $eligible = DB::table('himmatcards')
                ->whereIn('sed', [1, 2])
                ->whereRaw("emis_code IN ($emis)")
                ->count();

            $t1Start = '2026-06-18 00:00:00';
            $t2Start = '2026-09-28 00:00:00';

            $topupT1 = $this->topupCount($scope, $t1Start);
            $topupT2 = $this->topupCount($scope, $t2Start);

            $debitT1 = 0;
            $debitT2 = 0;
            try {
                $debitT1 = $this->debitCount($scope, $t1Start);
                $debitT2 = $this->debitCount($scope, $t2Start);
            } catch (\Throwable $e) {
                Log::warning('sed-district transaction1 debit counts failed', ['error' => $e->getMessage()]);
            }

            $rej = fn ($t) => (int) DB::selectOne("
                SELECT COUNT(*) AS c FROM hc_accounts
                WHERE soft_del = 'cnic updated'
                  AND trans_issues = '$t'
                  AND batch_no LIKE '%1%'
                  AND pwdpinfos_id IN ($scope)
            ")->c;

            return [
                'topup_t1'    => $topupT1,
                'debit_t1'    => $debitT1,
                'rejected_t1' => $rej('t1'),
                'pending_t1'  => max(0, $eligible - $topupT1),
                'topup_t2'    => $topupT2,
                'debit_t2'    => $debitT2,
                'rejected_t2' => $rej('t2'),
                'pending_t2'  => max(0, $eligible - $topupT2),
            ];
        }));
    }

    /** spedt1() wali logic + DEO filter */
    private function topupCount(string $scope, string $start): int
    {
        return (int) DB::selectOne("
            SELECT COUNT(DISTINCT hcbop_stats.pwdpinfos_id) AS c
            FROM pwd.hcbop_stats
            JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE hc_accounts.pwdpinfos_id IN ($scope)
              AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
              AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
              AND hcboptrans_responses.created_at >= ?
              AND hcboptrans_responses.responseCode LIKE '200'
              AND hc_accounts.batch_no = 'SPED-Batch-1'
              AND trans_send LIKE '%t1%'
        ", [$start])->c;
    }

    /** SPEDDebit1b3() wali logic + DEO filter (EXISTS — lighter than double STR_TO_DATE join) */
    private function debitCount(string $scope, string $start): int
    {
        return (int) DB::selectOne("
            SELECT /*+ MAX_EXECUTION_TIME(20000) */ COUNT(DISTINCT va.pwdpinfos_id) AS c
            FROM (
                SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                FROM hc_accounts AS ha
                JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE ha.batch_no = 'SPED-Batch-1'
                  AND ha.pwdpinfos_id IN ($scope)
                  AND trans_send LIKE '%t1%'
                  AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND htr.created_at >= ?
                  AND htr.responseCode = '200'
                  AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                  AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
            ) AS va
            WHERE EXISTS (
                SELECT 1
                FROM pwd.account_transactions AS t
                WHERE t.Accountnumber = va.account_no
                  AND t.transactiontype = 'debit'
                  AND (t.transaction_code != 'BLB' OR t.transaction_code IS NULL)
                  AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                  AND NOT EXISTS (
                      SELECT 1 FROM decredits_by_BLB d
                      WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate
                  )
            )
        ", [$start])->c;
    }

    // =====================================================================
    //  ALREADY IN HIMMAT CARD (division-wise)
    // =====================================================================
    public function alreadyHC()
    {
        $SEDALLData = DB::select("
            SELECT
                dv.name AS division,
                hv.verification_status,
                COUNT(DISTINCT hv.pwdpinfos_id) AS total
            FROM hc_verifier hv
            JOIN himmatcards h ON h.pwdpinfos_id = hv.pwdpinfos_id
            JOIN hc_accounts a ON a.pwdpinfos_id = hv.pwdpinfos_id
            LEFT JOIN bdistricts b ON b.id = a.district
            LEFT JOIN divisions dv ON dv.id = b.division_id
            WHERE h.sed = 1
              " . $this->andEmis('h.emis_code') . "
            GROUP BY dv.name, hv.verification_status
            UNION ALL
            SELECT
                'Grand Total' AS division,
                NULL AS verification_status,
                COUNT(DISTINCT hv.pwdpinfos_id) AS total
            FROM hc_verifier hv
            JOIN himmatcards h ON h.pwdpinfos_id = hv.pwdpinfos_id
            WHERE h.sed = 1
              " . $this->andEmis('h.emis_code') . "
        ");

        return view('SpecialEducation.alreadySED', compact('SEDALLData'));
    }

    // =====================================================================
    //  BOP ACCOUNTS CREATED
    // =====================================================================
    public function bopcreate()
    {
        $bopcreate = DB::select("
            SELECT
                CASE WHEN d.name IS NULL THEN 'Total' ELSE d.name END AS division_name,
                COUNT(*) AS bop_account
            FROM himmatcards h
            JOIN hc_accounts a ON h.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN bdistricts b ON b.id = a.district
            LEFT JOIN divisions d ON d.id = b.division_id
            WHERE h.sed = 2
              AND a.account_no IS NOT NULL
              AND d.name IS NOT NULL
              " . $this->andEmis('h.emis_code') . "
            GROUP BY d.name WITH ROLLUP
        ");

        return view('SpecialEducation.bopcreate', compact('bopcreate'));
    }

    // =====================================================================
    //  BOP ISSUES (simple list)
    // =====================================================================
    public function issuseSed()
    {
        $ex = self::EXCLUDED;

        $issuesSED = DB::select("
            SELECT DISTINCT h.pwdpinfos_id,
                a.name,
                a.phone,
                a.cnic,
                a.father_spouse_name,
                d.name AS district,
                t.name AS tehsil,
                hc.school,
                responseMessage
            FROM hcbop_responses h
            LEFT JOIN himmatcards hc ON hc.pwdpinfos_id = h.pwdpinfos_id
            LEFT JOIN hc_accounts a ON a.pwdpinfos_id = h.pwdpinfos_id
            LEFT JOIN bdistricts d ON d.id = a.district
            LEFT JOIN btehsils t ON t.id = a.tehsil
            WHERE sed = '2'
              AND responseCode != 200
              AND responseMessage NOT IN ($ex)
              " . $this->andEmis('hc.emis_code') . "
        ");

        return view('SpecialEducation.sedIssues', compact('issuesSED'));
    }

    // =====================================================================
    //  BOP ISSUES (dashboard list)
    // =====================================================================
    public function bopIssuesdashboard()
    {
        ini_set('max_execution_time', 900);

        $emis = $this->deoEmis();

        $excludedMessages = [
            'transaction id already exist',
            'Agent data not found.',
            'Verification Service is down',
            'Account can not be opened at this time. Please retry.',
            'Service down. Please try again later!',
            'User data already exist',
            'BLB account already exist with same A/C class.',
            'User data already exist.',
        ];

        $bopAgg = DB::table('hcbop_responses')
            ->selectRaw("
                CAST(pwdpinfos_id AS UNSIGNED) as pwd_id,
                GROUP_CONCAT(
                    DISTINCT responseMessage
                    ORDER BY responseMessage
                    SEPARATOR ' | '
                ) as bop_messages,
                COUNT(*) as failure_count,
                MAX(updated_at) as bop_response_timestamp,
                DATE_FORMAT(MAX(updated_at), '%d-%m-%Y') as bop_response_updated_at
            ")
            ->where('responseCode', '<>', 200)
            ->whereNotIn('responseMessage', $excludedMessages)
            ->whereNotNull('pwdpinfos_id')
            ->groupByRaw('CAST(pwdpinfos_id AS UNSIGNED)');

        $edited = DB::table('sededits')
            ->selectRaw('pwdpinfos_id, 1 as is_updated')
            ->groupBy('pwdpinfos_id');

        // yahi subquery students ko restrict karti hai -> DEO filter yahan
        $sedCards = DB::table('himmatcards')
            ->selectRaw('CAST(pwdpinfos_id AS UNSIGNED) as pwd_id')
            ->where('sed', 2)
            ->when($emis, fn ($q) => $q->whereRaw("emis_code IN ($emis)"))
            ->groupByRaw('CAST(pwdpinfos_id AS UNSIGNED)');

        $responses = DB::table('pwdpinfos as p')
            ->joinSub($sedCards, 'sc', 'sc.pwd_id', '=', 'p.id')
            ->joinSub($bopAgg, 'ba', 'ba.pwd_id', '=', 'p.id')
            ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'p.id')
            ->leftJoin('himmatcards as h', function ($join) {
                $join->on('h.pwdpinfos_id', '=', 'p.id')
                     ->where('h.sed', '=', 2);
            })
            ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
            ->leftJoinSub($edited, 'ed', 'ed.pwdpinfos_id', '=', 'p.id')
            ->select(
                'p.id as pwdpinfos_id',
                DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''), ' ', COALESCE(p.lastname,''))) as name"),
                'p.cnic',
                DB::raw("COALESCE(d.name, 'N/A') as district"),
                DB::raw("COALESCE(t.name, 'N/A') as tehsil"),
                DB::raw("COALESCE(h.school, 'N/A') as school"),
                'ba.bop_messages',
                'ba.failure_count',
                'ba.bop_response_updated_at',
                DB::raw("(SELECT MAX(se.updated_at) FROM sededits se WHERE se.pwdpinfos_id = p.id) as last_edit_timestamp"),
                DB::raw('COALESCE(ed.is_updated, 0) as is_updated'),
                'a.beneficiary_status',
                DB::raw("(SELECT DATE_FORMAT(MAX(s.updated_at), '%d-%m-%Y') FROM sededits s WHERE s.pwdpinfos_id = p.id) as last_edit_date")
            )
            ->groupBy(
                'p.id', 'p.firstname', 'p.lastname', 'p.cnic',
                'd.name', 't.name', 'h.school', 'ba.bop_messages', 'ba.failure_count',
                'ed.is_updated', 'a.beneficiary_status'
            )
            ->orderBy('p.id')
            ->get();

        return view('SpecialEducation.specialED', [
            'responses' => $responses,
            'count'     => $responses->count(),
        ]);
    }

    // =====================================================================
    //  SPED (CNIC) ISSUES
    // =====================================================================
    public function SPEDissuse()
    {
        ini_set('max_execution_time', 900);

        $emis = $this->deoEmis();

        $responses = DB::table('pwdpinfos')
            ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->join('himmatcards as h', function ($join) {
                $join->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                     ->where('h.sed', '=', 2);
            })
            ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
            ->when($emis, fn ($q) => $q->whereRaw("h.emis_code IN ($emis)"))
            ->whereNull('a.account_no')
            ->whereNotIn('a.pwdpinfos_id', function ($q) {
                $q->select('pwdpinfos_id')->from('hcbop_registrations');
            })
            ->where(function ($q) {
                $q->whereRaw('LENGTH(a.cnic) <> 13')
                  ->orWhereRaw('LENGTH(a.phone) <> 11')
                  ->orWhere('a.phone', 'LIKE', '%0000000%')
                  ->orWhereNotNull('a.phone')

                  ->orWhereNull('a.name')
                  ->orWhere('a.name', 'LIKE', '%null%')
                  ->orWhere('a.name', 'LIKE', '%nill%')

                  ->orWhereNull('a.father_spouse_name')
                  ->orWhere('a.father_spouse_name', 'LIKE', '%null%')
                  ->orWhere('a.father_spouse_name', 'LIKE', '%nill%')
                  ->orWhereRaw("a.father_spouse_name NOT REGEXP '^[a-zA-Z .]+$'")

                  ->orWhereNull('a.cnic_issuedate')
                  ->orWhere('a.cnic_issuedate', '')
                  ->orWhere('a.cnic', 'NOT LIKE', '%000000%')
                  ->orWhere('a.cnic_issuedate', '00-00-0000')
                  ->orWhere('a.cnic_issuedate', 'LIKE', '%00%')

                  ->orWhereNull('a.dob')
                  ->orWhere('a.dob', 'LIKE', '%0000%')

                  ->orWhereNull('a.gender');
            })
            ->select(
                'pwdpinfos.id as pwdpinfos_id',
                DB::raw("CONCAT(pwdpinfos.firstname, ' ', pwdpinfos.lastname) as studentname"),
                'a.cnic',
                'a.phone',
                'a.name as accountname',
                'a.father_spouse_name',
                'a.gender',
                'a.dob',
                'a.cnic_issuedate',
                DB::raw("COALESCE(d.name, 'N/A') as district"),
                DB::raw("COALESCE(t.name, 'N/A') as tehsil"),
                'h.school',
                'a.beneficiary_status',
                DB::raw("EXISTS(
                    SELECT 1 FROM sededits s
                    WHERE s.pwdpinfos_id = pwdpinfos.id
                ) as is_updated"),
                DB::raw("(SELECT DATE_FORMAT(MAX(s.updated_at), '%d-%m-%Y') FROM sededits s WHERE s.pwdpinfos_id = pwdpinfos.id) as last_edit_date")
            )
            ->distinct()
            ->orderBy('pwdpinfos.id')
            ->get();

        $responses = $responses->map(function ($row) {
            $issues = [];

            if (empty($row->cnic) || strlen($row->cnic) != 13) {
                $issues[] = 'Invalid CNIC (must be 13 characters)';
            }
            if (empty($row->phone) || strlen($row->phone) != 11) {
                $issues[] = 'Invalid phone number (must be 11 characters)';
            }
            if (empty($row->accountname) ||
                stripos($row->accountname, 'null') !== false ||
                stripos($row->accountname, 'nill') !== false) {
                $issues[] = 'Missing or invalid account name';
            }
            if (empty($row->cnic_issuedate) ||
                $row->cnic_issuedate === '' ||
                $row->cnic_issuedate === '00-00-0000') {
                $issues[] = 'Missing CNIC issue date';
            }
            if (empty($row->father_spouse_name)) {
                $issues[] = 'Missing father/spouse name';
            }
            if (empty($row->gender)) {
                $issues[] = 'Missing gender';
            }
            if (empty($row->dob)) {
                $issues[] = 'Missing date of birth';
            }

            $row->bop_messages  = implode(' | ', $issues);
            $row->failure_count = count($issues);

            return $row;
        });

        return view('SpecialEducation.SPEDissues', [
            'responses' => $responses,
            'count'     => $responses->count(),
        ]);
    }

    // =====================================================================
    //  DIVISION-WISE SUMMARY
    // =====================================================================
    public function divisionwise()
    {
        $division = DB::select("
            SELECT
                CASE WHEN divisions.name IS NULL THEN 'Total' ELSE divisions.name END AS name,

                COUNT(DISTINCT CASE
                    WHEN hc_accounts.account_no IS NOT NULL
                    THEN hc_accounts.pwdpinfos_id
                END) AS successful_accounts,

                COUNT(DISTINCT CASE
                    WHEN hcbop_responses.responseCode != 200
                    AND sededits.pwdpinfos_id IS NULL AND (
                        hcbop_responses.responseMessage IS NULL
                        OR hcbop_responses.responseMessage NOT IN (
                            'transaction id already exist',
                            'Agent data not found.',
                            'Verification Service is down',
                            'Account can not be opened at this time. Please retry.',
                            'Service down. Please try again later!',
                            'User data already exist',
                            'BLB account already exist with same A/C class.',
                            'User data already exist.'
                        )
                    )
                    THEN hc_accounts.pwdpinfos_id
                END) AS unresolved_cases,

                COUNT(DISTINCT CASE
                    WHEN hcbop_responses.responseCode != 200
                    AND sededits.pwdpinfos_id IS NOT NULL AND (
                        hcbop_responses.responseMessage IS NULL
                        OR hcbop_responses.responseMessage NOT IN (
                            'transaction id already exist',
                            'Agent data not found.',
                            'Verification Service is down',
                            'Account can not be opened at this time. Please retry.',
                            'Service down. Please try again later!',
                            'User data already exist',
                            'BLB account already exist with same A/C class.',
                            'User data already exist.'
                        )
                    )
                    THEN hc_accounts.pwdpinfos_id
                END) AS attempt_case,

                COUNT(DISTINCT CASE
                    WHEN hcbop_responses.pwdpinfos_id IS NULL
                    AND sededits.pwdpinfos_id IS NOT NULL
                    AND hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_registrations)
                    THEN hc_accounts.pwdpinfos_id
                END) AS bop_response_underprocess,

                COUNT(DISTINCT CASE
                    WHEN (
                        LENGTH(TRIM(hc_accounts.cnic)) <> 13
                        OR LENGTH(TRIM(hc_accounts.phone)) <> 11
                        OR hc_accounts.name IS NULL
                        OR hc_accounts.name LIKE '%null%'
                        OR hc_accounts.name LIKE '%nill%'
                        OR hc_accounts.cnic_issuedate IS NULL
                        OR hc_accounts.cnic_issuedate = ''
                        OR hc_accounts.cnic_issuedate = '00-00-0000'
                        OR hc_accounts.father_spouse_name IS NULL
                        OR hc_accounts.gender IS NULL
                        OR hc_accounts.dob IS NULL
                    )
                    AND hcbop_responses.pwdpinfos_id IS NULL
                    THEN hc_accounts.pwdpinfos_id
                END) AS invalid_cases,

                COUNT(DISTINCT CASE
                    WHEN hcbop_responses.pwdpinfos_id IS NULL
                    THEN hc_accounts.pwdpinfos_id
                END) AS no_response_cases

            FROM hc_accounts
            LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district
            LEFT JOIN divisions ON divisions.id = bdistricts.division_id
            LEFT JOIN himmatcards ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN hcbop_responses ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN sededits ON sededits.pwdpinfos_id = hc_accounts.pwdpinfos_id

            WHERE himmatcards.sed = 2
              AND bdistricts.id IS NOT NULL
              AND divisions.name IS NOT NULL
              " . $this->andEmis('himmatcards.emis_code') . "

            GROUP BY divisions.name WITH ROLLUP
        ");

        return view('SpecialEducation.divisionwise', compact('division'));
    }

    // =====================================================================
    //  CARD DISTRIBUTION LIST
    // =====================================================================
    public function SPEDCard()
    {
        $data = DB::select("
            SELECT
                h.name AS Name,
                h.father_spouse_name AS Father_SpouseName,
                h.cnic,
                h.phone,
                h.beneficiary_status,
                hc.school,
                DATE(h.camp_date) AS Date,
                t.name AS tehsil,
                d.name AS district,
                CASE
                    WHEN h.card_no = 'yes' THEN 'Card handed over'
                    ELSE 'Pending/Absent'
                END AS CardStatus
            FROM hc_accounts h
            LEFT JOIN bdistricts d ON d.id = h.district
            LEFT JOIN btehsils t ON t.id = h.tehsil
            LEFT JOIN himmatcards hc ON hc.pwdpinfos_id = h.pwdpinfos_id
            WHERE h.card_no = 'yes'
              AND hc.sed = 2
              AND h.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcboptrans_responses)
              " . $this->andEmis('hc.emis_code') . "
        ");

        return view('Himmatcard.Director.hc_card_distribution', compact('data'));
    }

    // =====================================================================
    //  CARD DISTRIBUTION (district-wise breakdown)
    // =====================================================================
    public function distributedcardsSPED(Request $request)
    {
        $results = DB::select("
            WITH valid_ids AS (
                SELECT DISTINCT pwdpinfos_id FROM hcboptrans_responses
            ),
            funded_ids AS (
                SELECT DISTINCT pwdpinfos_id FROM fund_transactions
            )
            SELECT
                bd.name AS district,

                COUNT(CASE
                    WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND v.pwdpinfos_id IS NOT NULL
                    THEN a.id
                END) AS total_accounts,

                COUNT(CASE
                    WHEN a.account_no IS NOT NULL AND f.pwdpinfos_id IS NOT NULL
                    THEN a.account_no
                END) AS account_numbers,

                COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 6 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_6,
                DATE_FORMAT(CURDATE() - INTERVAL 6 DAY, '%W') AS day_6_name,

                COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 5 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_5,
                DATE_FORMAT(CURDATE() - INTERVAL 5 DAY, '%W') AS day_5_name,

                COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 4 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_4,
                DATE_FORMAT(CURDATE() - INTERVAL 4 DAY, '%W') AS day_4_name,

                COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 3 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_3,
                DATE_FORMAT(CURDATE() - INTERVAL 3 DAY, '%W') AS day_3_name,

                COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 2 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_2,
                DATE_FORMAT(CURDATE() - INTERVAL 2 DAY, '%W') AS day_2_name,

                COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 1 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_1,
                DATE_FORMAT(CURDATE() - INTERVAL 1 DAY, '%W') AS day_1_name,

                COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS today,
                DATE_FORMAT(CURDATE(), '%W') AS today_name

            FROM pwd.hc_accounts a
            JOIN bdistricts bd ON bd.id = a.district
            LEFT JOIN valid_ids v ON v.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN funded_ids f ON f.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN himmatcards hc ON hc.pwdpinfos_id = a.pwdpinfos_id
            WHERE bd.id NOT IN ('41')
              AND hc.sed = 2
              " . $this->andEmis('hc.emis_code') . "
            GROUP BY bd.name
            ORDER BY bd.name ASC
        ");

        $districtsData = [];
        foreach ($results as $row) {
            $percentage = $row->total_accounts > 0 && $row->account_numbers > 0
                ? ($row->total_accounts / $row->account_numbers) * 100
                : 0;

            $districtsData[] = [
                'district'        => $row->district,
                'total_accounts'  => $row->total_accounts,
                'account_numbers' => $row->account_numbers,
                'percentage'      => $percentage,
                'day_6' => $row->day_6, 'day_6_name' => $row->day_6_name,
                'day_5' => $row->day_5, 'day_5_name' => $row->day_5_name,
                'day_4' => $row->day_4, 'day_4_name' => $row->day_4_name,
                'day_3' => $row->day_3, 'day_3_name' => $row->day_3_name,
                'day_2' => $row->day_2, 'day_2_name' => $row->day_2_name,
                'day_1' => $row->day_1, 'day_1_name' => $row->day_1_name,
                'today' => $row->today, 'today_name' => $row->today_name,
            ];
        }

        usort($districtsData, fn ($a, $b) => $b['percentage'] <=> $a['percentage']);

        return view('Himmatcard.HCBOP.distributedcards', compact('districtsData'));
    }

    // =====================================================================
    //  ACCOUNT STATS (division wise stats)
    // =====================================================================
    public function divisionwisestats()
    {
        ini_set('max_execution_time', 900);

        $emis = $this->deoEmis();

        $accounts = DB::table('hc_accounts')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('bdistricts as b', 'b.id', '=', 'hc_accounts.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'hc_accounts.tehsil')
            ->whereNotNull('hc_accounts.account_no')
            ->where('h.sed', '=', '2')
            ->when($emis, fn ($q) => $q->whereRaw("h.emis_code IN ($emis)"))
            ->select(
                'h.id as himmatcard_id',
                'hc_accounts.id',
                'hc_accounts.pwdpinfos_id',
                'h.school',
                'p.firstname as student_firstname',
                'p.lastname as student_lastname',
                'p.cnic as student_cnic',
                'hc_accounts.name as account_holder_name',
                'hc_accounts.cnic as account_holder_cnic',
                'hc_accounts.phone',
                'hc_accounts.address',
                'hc_accounts.beneficiary_status',
                'hc_accounts.card_received',
                DB::raw("COALESCE(b.name, 'N/A') as district"),
                DB::raw("COALESCE(t.name, 'N/A') as tehsil")
            )
            ->orderBy('p.id')
            ->get();

        $totalAccounts        = $accounts->count();
        $selfCount            = $accounts->where('beneficiary_status', 'self')->count();
        $guardianCount        = $accounts->where('beneficiary_status', 'guardian')->count();
        $schoolCount          = $accounts->unique('school')->count();
        $cardReceivedYesCount = $accounts->where('card_received', 'yes')->count();
        $pwdpinfosIds         = $accounts->pluck('pwdpinfos_id')->filter()->unique()->toArray();

        $topups = DB::table('hcbop_topups')
            ->whereIn('pwdpinfos_id', $pwdpinfosIds)
            ->get(['pwdpinfos_id', 'registrations_id', 'director_verification']);

        $verificationMap = [];
        foreach ($topups as $topup) {
            if ($topup->director_verification == 1) {
                $verificationMap[$topup->pwdpinfos_id] = 'accepted';
            } elseif ($topup->director_verification == 0) {
                $verificationMap[$topup->pwdpinfos_id] = 'rejected';
            }
        }

        return view('SpecialEducation.speddivisionstats', [
            'accounts'             => $accounts,
            'totalAccounts'        => $totalAccounts,
            'selfCount'            => $selfCount,
            'guardianCount'        => $guardianCount,
            'schoolCount'          => $schoolCount,
            'cardReceivedYesCount' => $cardReceivedYesCount,
            'verificationMap'      => $verificationMap,
        ]);
    }

    // =====================================================================
    //  DIRECTOR: ALL ACCOUNTS
    // =====================================================================
    public function accountstats()
    {
        ini_set('max_execution_time', 900);

        $emis = $this->deoEmis();

        $accounts = DB::table('hc_accounts')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('bdistricts as b', 'b.id', '=', 'hc_accounts.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'hc_accounts.tehsil')
            ->whereNotNull('hc_accounts.account_no')
            ->where('h.sed', '=', '2')
            ->when($emis, fn ($q) => $q->whereRaw("h.emis_code IN ($emis)"))
            ->select(
                'h.id as himmatcard_id',
                'hc_accounts.pwdpinfos_id',
                'h.school',
                'p.firstname as student_firstname',
                'p.lastname as student_lastname',
                'p.cnic as student_cnic',
                'hc_accounts.name as account_holder_name',
                'hc_accounts.cnic as account_holder_cnic',
                'hc_accounts.phone',
                'hc_accounts.address',
                'hc_accounts.beneficiary_status',
                DB::raw("COALESCE(b.name, 'N/A') as district"),
                DB::raw("COALESCE(t.name, 'N/A') as tehsil")
            )
            ->orderBy('p.id')
            ->get();

        $totalAccounts = $accounts->count();
        $selfCount     = $accounts->where('beneficiary_status', 'self')->count();
        $guardianCount = $accounts->where('beneficiary_status', 'guardian')->count();
        $schoolCount   = $accounts->unique('school')->count();
        $pwdpinfosIds  = $accounts->pluck('pwdpinfos_id')->filter()->unique()->toArray();

        $topups = DB::table('hcbop_topups')
            ->whereIn('pwdpinfos_id', $pwdpinfosIds)
            ->get(['pwdpinfos_id', 'registrations_id', 'director_verification']);

        $verificationMap = [];
        foreach ($topups as $topup) {
            if ($topup->director_verification == 1) {
                $verificationMap[$topup->pwdpinfos_id] = 1;
            } elseif ($topup->director_verification === 0) {
                $verificationMap[$topup->pwdpinfos_id] = 0;
            }
        }

        return view('SpecialEducation.director_accounts', [
            'accounts'        => $accounts,
            'totalAccounts'   => $totalAccounts,
            'selfCount'       => $selfCount,
            'guardianCount'   => $guardianCount,
            'schoolCount'     => $schoolCount,
            'verificationMap' => $verificationMap,
        ]);
    }

    // =====================================================================
    //  DIRECTOR: ACCEPT / REJECT  (POST)
    // =====================================================================
public function accountApprovalsDeo(Request $request)
{
    // 1) Dashboard tiles: ?stage=...
    if ($key = $request->query('stage')) {
        abort_unless(isset(self::AP_STAGES[$key]), 404);
        [$title, $stages] = self::AP_STAGES[$key];
        return view('SpecialEducation.approval_stage_list', [
            'title'   => $title . ' (DEO)',
            'rows'    => $this->apRows($stages),
            'backUrl' => route('sed.district.dashboard'),
        ]);
    }

    // 2) Tabs page: ?tab=pending|approved|rejected
    $tab = $request->query('tab', 'pending');

    if ($tab === 'rejected') {
        return view('SpecialEducation.account_rejected', [
            'title'   => 'Rejected Accounts (DEO)',
            'rows'    => $this->apRows(['verifier_rejected', 'deo_rejected', 'admin_rejected']),
            'backUrl' => route('deo.account.approvals'),
        ]);
    }

    $stagesMap = [
        'pending'  => ['verifier_approved'],
        'approved' => ['deo_approved', 'admin_approved'],
    ];
    abort_unless(isset($stagesMap[$tab]), 404);

    return view('SpecialEducation.topup_approval_list', [
        'title'      => 'Account Approvals (DEO)',
        'tab'        => $tab,
        'rows'       => $this->apRows($stagesMap[$tab]),
        'counts'     => $this->apCounts(),
        'showAction' => $tab === 'pending',
        'actionUrl'  => route('deo.account.approval.action'),
        'baseUrl'    => route('deo.account.approvals'),
    ]);
}
public function accountApprovalDeoAction(Request $request)
{
    $v = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'action'       => 'required|in:approved,rejected',
        'remarks'      => 'nullable|string|max:255',
    ]);

    $id = (int) $v['pwdpinfos_id'];
    $stage = $v['action'] === 'approved' ? 'deo_approved' : 'deo_rejected';
    try {
        $affected = DB::transaction(function () use ($id, $v, $stage) {
            $approval = DB::table('sped_topup_approvals')
                ->where('pwdpinfos_id', $id)
                ->where('stage', 'verifier_approved')
                ->whereRaw("pwdpinfos_id IN (" . $this->deoScope() . ")")
                ->lockForUpdate()
                ->first();

            if (! $approval) {
                return false;
            }

            $now = now();
            DB::table('sped_topup_approvals')
                ->where('id', $approval->id)
                ->update([
                    'stage' => $stage,
                    'deo_by' => auth()->id(),
                    'deo_date' => $now->toDateString(),
                    'deo_remarks' => $v['remarks'] ?? null,
                    'updated_at' => $now,
                ]);

            SpedApprovalHistory::log([
                'approval_type' => 'account',
                'pwdpinfos_id' => $id,
                'level' => 'deo',
                'action' => $v['action'],
                'stage' => $stage,
                'remarks' => $v['remarks'] ?? null,
                'emis_code' => DB::table('himmatcards')->where('pwdpinfos_id', $id)->where('sed', 2)->value('emis_code'),
            ]);

            // T1 tranche is separate after account admin final — do not mirror here.
            return true;
        });
    } catch (\RuntimeException $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
    } catch (\Throwable $e) {
        \Log::error('SPED top-up DEO approval failed', [
            'pwdpinfos_id' => $id,
            'error' => $e->getMessage(),
        ]);
        return response()->json(['success' => false, 'message' => 'Approval save nahi ho saki. Dobara koshish karein.'], 500);
    }

    if (! $affected) {
        return response()->json(['success' => false,
            'message' => 'Yeh case aap ke DEO ka nahi hai ya pehle hi process ho chuka hai.'], 422);
    }

    return response()->json([
        'success' => true,
        'message' => $v['action'] === 'approved' ? 'Approved. Case Administrator ko bhej diya gaya.' : 'Rejected.',
        'action_date' => now()->format('d-m-Y'),
    ]);
}

    // =====================================================================
    //  DIRECTOR: TRANSACTION 1 TOPUP LIST
    // =====================================================================
    public function topupList()
    {
        $emis = $this->deoEmis();

        $accounts = DB::table('hc_accounts')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_topups as t', 't.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->whereNotNull('hc_accounts.account_no')
            ->where('h.sed', '=', '2')
            ->where('t.director_verification', '=', 1)
            ->where(function ($query) {
                $query->whereNull('v.verification_status')
                    ->orWhereNotIn('v.verification_status', ['Not in my school', 'Died', 'Itself not eligible', 'Passout']);
            })
            ->when($emis, fn ($q) => $q->whereRaw("h.emis_code IN ($emis)"))
            ->select('h.school', 'p.firstname as student_firstname', 'p.lastname as student_lastname',
                     'p.cnic as student_cnic', 'hc_accounts.name as account_holder_name',
                     'hc_accounts.cnic as account_holder_cnic', 'hc_accounts.phone',
                     'hc_accounts.address', 'hc_accounts.beneficiary_status',
                     'hc_accounts.pwdpinfos_id', 't.verification_date',
                     't.transactions2', 't.transactions3', 't.transactions4',
                     't.transactions5', 't.transactions6', 't.transactions7',
                     't.transactions8', 't.transactions9')
            ->orderBy('t.verification_date', 'desc')
            ->get();

        $trancheApprovalMap = [];
        $trancheApprovals = DB::table('sped_tranche_approvals')
            ->whereIn('pwdpinfos_id', $accounts->pluck('pwdpinfos_id')->unique())
            ->whereIn('tranche', ['t2', 't3', 't4', 't5'])
            ->get(['pwdpinfos_id', 'tranche', 'stage']);

        foreach ($trancheApprovals as $approval) {
            $trancheApprovalMap[$approval->pwdpinfos_id][$approval->tranche] = $approval->stage;
        }

        return view('SpecialEducation.director_topup_list', [
            'acceptedAccounts'   => $accounts,
            'acceptedCount'      => $accounts->count(),
            'selfAccepted'       => $accounts->where('beneficiary_status', 'self')->count(),
            'guardianAccepted'   => $accounts->where('beneficiary_status', 'guardian')->count(),
            'schoolAccepted'     => $accounts->unique('school')->count(),
            'trancheApprovalMap' => $trancheApprovalMap,
        ]);
    }

    // =====================================================================
    //  DIRECTOR: APPROVE TRANCHE (POST)
    // =====================================================================
    public function directorApproveTranche(Request $request)
    {
        $request->validate([
            'pwdpinfos_ids'   => 'required|array|min:1',
            'pwdpinfos_ids.*' => 'required|integer',
            'tranche'         => 'required|string|in:t1,t2,t3,t4,t5,t6,t7,t8,t9',
        ]);

        $ids     = $request->input('pwdpinfos_ids');
        $tranche = strtolower($request->input('tranche'));

        $columnMap = [
            't1' => 'verification_date',
            't2' => 'transactions2',
            't3' => 'transactions3',
            't4' => 'transactions4',
            't5' => 'transactions5',
            't6' => 'transactions6',
            't7' => 'transactions7',
            't8' => 'transactions8',
            't9' => 'transactions9',
        ];

        $column = $columnMap[$tranche] ?? 'transactions2';
        $scope  = $this->deoScope();

        try {
            // DEO sirf apne schools ke students approve kar sakta hai
            $affected = DB::table('hcbop_topups')
                ->whereIn('pwdpinfos_id', $ids)
                ->when($scope, fn ($q) => $q->whereRaw("pwdpinfos_id IN ($scope)"))
                ->update([
                    $column      => now()->toDateString(),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success'  => true,
                'message'  => $affected . ' record(s) successfully approved for ' . strtoupper($tranche) . '.',
                'column'   => $column,
                'affected' => $affected,
            ]);
        } catch (\Exception $e) {
            \Log::error('directorApproveTranche error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =====================================================================
    //  DIRECTOR: TRANSACTION 2 TOPUP LIST
    // =====================================================================
    public function topupT2List()
    {
        $emis = $this->deoEmis();

        $accounts = DB::table('hc_accounts')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_topups as t', 't.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->whereNotNull('hc_accounts.account_no')
            ->where('h.sed', '=', '2')
            ->where('t.director_verification', '=', 1)
            ->whereNotNull('t.transactions2')
            ->where(function ($query) {
                $query->whereNull('v.verification_status')
                    ->orWhereNotIn('v.verification_status', ['Not in my school', 'Died', 'Itself not eligible', 'Passout']);
            })
            ->when($emis, fn ($q) => $q->whereRaw("h.emis_code IN ($emis)"))
            ->select('h.school', 'p.firstname as student_firstname', 'p.lastname as student_lastname',
                     'p.cnic as student_cnic', 'hc_accounts.name as account_holder_name',
                     'hc_accounts.cnic as account_holder_cnic', 'hc_accounts.phone',
                     'hc_accounts.address', 'hc_accounts.beneficiary_status',
                     'hc_accounts.pwdpinfos_id', 't.verification_date', 't.transactions2')
            ->orderBy('t.transactions2', 'desc')
            ->get();

        return view('SpecialEducation.director_topup_t2_list', [
            'acceptedAccounts' => $accounts,
            'acceptedCount'    => $accounts->count(),
            'selfAccepted'     => $accounts->where('beneficiary_status', 'self')->count(),
            'guardianAccepted' => $accounts->where('beneficiary_status', 'guardian')->count(),
            'schoolAccepted'   => $accounts->unique('school')->count(),
        ]);
    }

    // =====================================================================
    //  NEW CASE: DIVISION / DISTRICT WISE
    // =====================================================================
    public function newdivisionwise()
    {
        $division = DB::select("
            SELECT
                COALESCE(divisions.name, 'Grand Total') AS division,
                COUNT(himmatcards.pwdpinfos_id) AS total
            FROM himmatcards
            LEFT JOIN bdistricts ON bdistricts.id = himmatcards.district
            LEFT JOIN divisions ON divisions.id = bdistricts.division_id
            WHERE sed = 2
              " . $this->andEmis('himmatcards.emis_code') . "
            GROUP BY divisions.name WITH ROLLUP
        ");

        return view('SpecialEducation.newcasedivision', compact('division'));
    }

    public function districtWiseCount()
    {
        $emis = $this->deoEmis();

        $data = DB::table('himmatcards')
            ->leftJoin('bdistricts', 'bdistricts.id', '=', 'himmatcards.district')
            ->select(
                DB::raw("COALESCE(bdistricts.name, 'Grand Total') as district"),
                DB::raw('COUNT(himmatcards.pwdpinfos_id) as total')
            )
            ->where('sed', 2)
            ->when($emis, fn ($q) => $q->whereRaw("himmatcards.emis_code IN ($emis)"))
            ->groupBy(DB::raw('bdistricts.name WITH ROLLUP'))
            ->get();

        return view('SpecialEducation.district_wise_count', compact('data'));
    }

    public function issuesspdivisionwise()
    {
        $division = DB::select("
            SELECT
                COALESCE(dv.name, 'Grand Total') AS division,
                COUNT(DISTINCT hca.pwdpinfos_id) AS total
            FROM hc_accounts hca
            INNER JOIN (
                SELECT DISTINCT pwdpinfos_id
                FROM himmatcards
                WHERE sed = 2
                  " . $this->andEmis('emis_code') . "
            ) hc ON hc.pwdpinfos_id = hca.pwdpinfos_id
            LEFT JOIN (
                SELECT DISTINCT pwdpinfos_id FROM hcbop_registrations
            ) hr ON hr.pwdpinfos_id = hca.pwdpinfos_id
            LEFT JOIN bdistricts bd ON bd.id = hca.district
            LEFT JOIN divisions dv ON dv.id = bd.division_id
            WHERE hr.pwdpinfos_id IS NULL
              AND hca.account_no IS NULL
              AND (
                    hca.name IS NULL
                    OR hca.name = 'null'

                    OR hca.father_spouse_name IS NULL
                    OR hca.father_spouse_name LIKE '%null%'
                    OR hca.father_spouse_name LIKE '%nill%'
                    OR hca.father_spouse_name NOT REGEXP '^[a-zA-Z .]+\$'

                    OR LENGTH(TRIM(hca.cnic)) <> 13
                    OR hca.cnic NOT LIKE '%000000%'

                    OR LENGTH(TRIM(hca.phone)) <> 11
                    OR hca.phone LIKE '%0000000%'
                    OR hca.phone IS NOT NULL

                    OR hca.cnic_issuedate IS NULL
                    OR hca.cnic_issuedate LIKE '%00%'
                    OR hca.cnic_issuedate = ''

                    OR hca.dob IS NULL
                    OR hca.dob LIKE '%0000%'
              )
            GROUP BY dv.name WITH ROLLUP
        ");

        return view('SpecialEducation.newcasedivision', compact('division'));
    }
    public function verifierStatPage($type)
    {
        $statusMap = [
            'not_in_my_school'    => 'Not in my school',
            'itself_not_eligible' => 'Itself not eligible',
            'died'                => 'Died',
            'passout' => 'Passout'
        ];

        if (!array_key_exists($type, $statusMap)) {
            abort(404);
        }

        $status = $statusMap[$type];
        $emis   = $this->deoEmis();

        $rows = DB::table('himmatcards as hc')
            ->join('hc_verifier as v', 'v.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
            ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
            ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
            ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
            ->where('hc.sed', 2)
            ->where('v.verification_status', $status)
            ->when($emis, fn ($q) => $q->whereRaw("hc.emis_code IN ($emis)"))
            ->whereRaw('v.id = (SELECT MAX(id) FROM hc_verifier WHERE pwdpinfos_id = hc.pwdpinfos_id)')
            ->select(
                'p.id as pwdpinfos_id',
                DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''), ' ', COALESCE(p.lastname,''))) as student_name"),
                DB::raw("COALESCE(a.cnic, p.cnic, '—') as cnic"),
                DB::raw("COALESCE(a.phone, '—') as phone"),
                DB::raw("COALESCE(a.name, '—') as account_name"),
                DB::raw("COALESCE(a.father_spouse_name, '—') as father_name"),
                DB::raw("COALESCE(d.name, 'N/A') as district"),
                DB::raw("COALESCE(t.name, 'N/A') as tehsil"),
                DB::raw("COALESCE(hc.school, 'N/A') as school"),
                'hc.emis_code',
                'v.verification_status',
                DB::raw("DATE_FORMAT(v.updated_at, '%d-%m-%Y') as verified_date")
            )
            ->orderBy('d.name')
            ->orderBy('p.id')
            ->get();

        $labelMap = [
            'not_in_my_school'    => 'Not In My School',
            'itself_not_eligible' => 'Itself Not Eligible',
            'died'                => 'Died',
            'passout' => 'Passout' 
        ];
        $colorMap = [
            'not_in_my_school'    => '#3498db',
            'itself_not_eligible' => '#e67e22',
            'died'                => '#7f8c8d',
            'passout' => '#7b2a99'
        ];
        $iconMap = [
            'not_in_my_school'    => 'fa-school',
            'itself_not_eligible' => 'fa-user-times',
            'died'                => 'fa-heart-broken',
            'passout' => 'fa-graduation-cap'  
        ];

        return view('SpecialEducation.verifierStatDetail', [
            'rows'  => $rows,
            'count' => $rows->count(),
            'label' => $labelMap[$type],
            'color' => $colorMap[$type],
            'icon'  => $iconMap[$type],
            'type'  => $type,
        ]);
    }
    public function searchSchools(Request $request)
    {
        $q = trim($request->get('q', ''));

        $query = DB::table('schools')->select('id', 'school_name', 'emis_code');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('school_name', 'like', "%{$q}%")
                  ->orWhere('emis_code', 'like', "%{$q}%");
            });
        }

        return response()->json(
            $query->orderBy('school_name')->limit(50)->get()
        );
    }

    public function updateVerifierSchool(Request $request)
    {
        $data = $request->validate([
            'pwdpinfos_id' => 'required|integer',
            'school_id'    => 'required|integer|exists:schools,id',
        ]);

        $emis = $this->deoEmis();

        try {
            DB::transaction(function () use ($data, $emis) {

                // DEO sirf apne schools ke student ka school badal sakta hai
                if ($emis) {
                    $inScope = DB::table('himmatcards')
                        ->where('pwdpinfos_id', $data['pwdpinfos_id'])
                        ->where('sed', 2)
                        ->whereRaw("emis_code IN ($emis)")
                        ->exists();

                    if (!$inScope) {
                        throw new \Exception('Ye record aap ke DEO ke schools ka nahi hai.');
                    }
                }

                $school = DB::table('schools')->where('id', $data['school_id'])->first();

                $latest = DB::table('hc_verifier')
                    ->where('pwdpinfos_id', $data['pwdpinfos_id'])
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                if (!$latest || $latest->verification_status !== 'Not in my school') {
                    throw new \Exception('This record yet not "Not in my school" mode.');
                }

                DB::table('himmatcards')
                    ->where('pwdpinfos_id', $data['pwdpinfos_id'])
                    ->where('sed', 2)
                    ->update([
                        'school'     => $school->school_name,
                        'emis_code'  => $school->emis_code,
                        'updated_at' => now(),
                    ]);

                DB::table('hc_verifier')
                    ->where('id', $latest->id)
                    ->update([
                        'verification_status' => 'Verified',
                        'updated_at'          => now(),
                    ]);
            });
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json(['success' => true, 'message' => 'School update And Verified.']);
    }

    // =====================================================================
    //  SUCCESSFUL TOPUP LIST (t1 / t2)
    // =====================================================================
    public function spedt1(Request $request)
    {
        // pehle $start_date seedha SQL mein tha (SQL injection ka khatra) - ab bind ho raha hai
        $start_date = \Carbon\Carbon::parse($request->start_date ?? '2026-06-18 00:00:00')->format('Y-m-d H:i:s');

        $topups = DB::select("
            SELECT
                rd.name,
                rd.father_spouse_name,
                rd.batch_no,
                rd.phone,
                rd.cnic,
                rd.beneficiary_status,
                rd.district,
                rd.tehsil,
                rd.school,
                rd.date,
                rd.pwdpinfos_id,
                CASE
                    WHEN df.pwdpinfos_id IS NOT NULL THEN 'Yes'
                    ELSE 'No'
                END AS debit
            FROM (
                SELECT
                    hc_accounts.name,
                    father_spouse_name,
                    hc_accounts.phone,
                    hc_accounts.batch_no,
                    hcbop_stats.cnic,
                    beneficiary_status,
                    bdistricts.name AS district,
                    btehsils.name AS tehsil,
                    hc.school,
                    hcboptrans_responses.created_at AS date,
                    hcbop_stats.pwdpinfos_id,
                    ROW_NUMBER() OVER (
                        PARTITION BY hcbop_stats.pwdpinfos_id
                        ORDER BY hcboptrans_responses.created_at DESC
                    ) AS rn
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district
                LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
                LEFT JOIN himmatcards AS hc ON hc.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                        SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
                    )
                  AND hc_accounts.registrations_id NOT IN (
                        SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                    )
                  AND hcboptrans_responses.created_at >= ?
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hc_accounts.batch_no = 'SPED-Batch-1'
                  AND trans_send LIKE '%t1%'
                  " . $this->andEmis('hc.emis_code') . "
            ) AS rd
            LEFT JOIN (
                SELECT DISTINCT va.pwdpinfos_id
                FROM (
                    SELECT
                        ha.account_no,
                        ha.pwdpinfos_id,
                        htr.created_at AS trans_created_at
                    FROM hc_accounts AS ha
                    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                    WHERE ha.batch_no = 'SPED-Batch-1'
                      AND trans_send LIKE '%t1%'
                      AND htr.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
                      )
                      AND htr.created_at >= ?
                      AND ha.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
                      )
                      AND ha.registrations_id NOT IN (
                          SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                      )
                      " . $this->andScope('ha.pwdpinfos_id') . "
                ) AS va
                JOIN pwd.account_transactions AS t ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit'
                  AND (t.transaction_code != 'BLB' OR t.transaction_code IS NULL)
                  AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
            ) AS df ON rd.pwdpinfos_id = df.pwdpinfos_id
            WHERE rd.rn = 1
        ", [$start_date, $start_date]);

        return view('SpecialEducation.spedsuccessfult1', compact('topups'));
    }

    // =====================================================================
    //  DEBIT LIST (t1 / t2)
    // =====================================================================
    public function SPEDDebit1b3(Request $request)
    {
        $start_date = \Carbon\Carbon::parse($request->start_date ?? '2026-06-18 00:00:00')->format('Y-m-d H:i:s');

        $debitData1 = DB::select("
            WITH valid_accounts AS (
                SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                FROM hc_accounts AS ha
                JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t1%'
                  AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND htr.created_at >= ? AND htr.responseCode = '200'
                  AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                  AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                  " . $this->andScope('ha.pwdpinfos_id') . "
            ),
            subquery AS (
                SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                FROM pwd.account_transactions AS t
                JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit'
                  AND (transaction_code != 'BLB' OR transaction_code IS NULL)
                  AND NOT EXISTS (
                      SELECT 1 FROM decredits_by_BLB d
                      WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate
                  )
                  AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                GROUP BY t.Accountnumber
            )
            SELECT DISTINCT va.pwdpinfos_id, name, hcbop_registrations.tehsil, hcbop_registrations.district,
                   himmatcards.school AS school, phone, fatherorhusband_name, hcbop_registrations.cnic,
                   'SPED-Batch-1' AS BATCH, t.created_at
            FROM pwd.account_transactions AS t
            JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
            JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
            INNER JOIN hcbop_topups ON va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
            INNER JOIN hcbop_registrations ON hcbop_topups.registrations_id = hcbop_registrations.id
            LEFT JOIN himmatcards ON himmatcards.pwdpinfos_id = va.pwdpinfos_id
            WHERE t.transactiontype = 'debit'
        ", [$start_date]);

        return view('SpecialEducation.speddebitt1', compact('debitData1'));
    }

    // =====================================================================
    //  ALREADY IN HIMMAT CARD LIST
    // =====================================================================
    public function inHimmatCardList()
    {
        ini_set('max_execution_time', 900);

        $emis = $this->deoEmis();

        $rows = DB::table('himmatcards as hc')
            ->join('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
            ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
            ->leftJoin('bdistricts as d', 'd.id', '=', DB::raw('COALESCE(a.district, hc.district)'))
            ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
            ->where('hc.sed', 1)
            ->when($emis, fn ($q) => $q->whereRaw("hc.emis_code IN ($emis)"))
            ->select(
                'p.id as pwdpinfos_id',
                DB::raw("COALESCE(a.name, TRIM(CONCAT(COALESCE(p.firstname,''), ' ', COALESCE(p.lastname,'')))) as name"),
                DB::raw("COALESCE(a.cnic, p.cnic, '—') as cnic"),
                DB::raw("COALESCE(a.father_spouse_name, '—') as father_spouse_name"),
                DB::raw("COALESCE(d.name, 'N/A') as district"),
                DB::raw("COALESCE(t.name, 'N/A') as tehsil"),
                DB::raw("COALESCE(hc.school, 'N/A') as school"),
                DB::raw("COALESCE(a.phone, '—') as phone")
            )
            ->orderBy('d.name')
            ->orderBy('p.id')
            ->get();

        return view('SpecialEducation.inHimmatCardList', [
            'rows'  => $rows,
            'count' => $rows->count(),
        ]);
    }

    // =====================================================================
    //  DEBIT CARD STATUS (with card / without card / outside camp)
    // =====================================================================
    public function withoutCardDebit(Request $request)
    {
        $batch    = $request->input('batch', 'SPED-Batch-1');
        $fromDate = $request->input('from_date', '2026-06-18 00:00:00');
        $status   = $request->input('status', 'without_card');

        $conditions = [
            'with_card'    => "ha.card_no = 'yes'",
            'without_card' => "ha.card_no IS NULL",
            'other'        => "ha.card_no = 'no'",
        ];
        $titles = [
            'with_card'    => 'Payment with Card',
            'without_card' => 'Payment Without Card',
            'other'        => 'Payment outside Camp',
        ];

        abort_unless(isset($conditions[$status]), 404);
        $cardCondition = $conditions[$status];
        $scopeFilter   = $this->andScope('ha.pwdpinfos_id');

        $sql = "
            WITH valid_accounts AS (
                SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                FROM hc_accounts AS ha
                JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE ha.batch_no = :batch1
                  AND trans_send LIKE '%t1%'
                  AND $cardCondition
                  AND htr.pwdpinfos_id IN (
                        SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
                  )
                  AND htr.created_at >= :from_date
                  AND htr.responseCode = '200'
                  AND ha.pwdpinfos_id IN (
                        SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
                  )
                  AND ha.registrations_id NOT IN (
                        SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                  )
                  $scopeFilter
            ),
            subquery AS (
                SELECT t.Accountnumber,
                       MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                FROM pwd.account_transactions AS t
                JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit'
                  AND (transaction_code != 'BLB' OR transaction_code IS NULL)
                  AND NOT EXISTS (
                        SELECT 1 FROM decredits_by_BLB d
                        WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate
                  )
                  AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                GROUP BY t.Accountnumber
            )
            SELECT DISTINCT
                   va.pwdpinfos_id, name, tehsil, district, phone,
                   fatherorhusband_name, hcbop_registrations.cnic,
                   :batch2 AS BATCH, t.created_at
            FROM pwd.account_transactions AS t
            JOIN subquery AS s
                 ON t.Accountnumber = s.Accountnumber
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
            JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
            INNER JOIN hcbop_topups ON va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
            INNER JOIN hcbop_registrations ON hcbop_topups.registrations_id = hcbop_registrations.id
            WHERE t.transactiontype = 'debit'
        ";

        $records = DB::select($sql, [
            'batch1'    => $batch,
            'batch2'    => $batch,
            'from_date' => $fromDate,
        ]);

        return view('SpecialEducation.without_card_debit', [
            'records'  => $records,
            'batch'    => $batch,
            'fromDate' => $fromDate,
            'status'   => $status,
            'title'    => $titles[$status],
        ]);
    }
    /** DEO ke students ke data-correct logs */
private function dcBase()
{
    return DB::table('sped_data_correct_logs as l')
        ->whereRaw("l.pwdpinfos_id IN (" . $this->deoScope() . ")");
}

private function dcCounts(): array
{
    $r = $this->dcBase()->selectRaw("
        COALESCE(SUM(l.action = 'approved'),0)                                   AS verifier_approved,
        COALESCE(SUM(l.stage = 'verifier_approved'),0)                           AS pending_deo,
        COALESCE(SUM(l.stage IN ('deo_approved','admin_approved')
                     AND l.deo_action_by IS NOT NULL),0)                         AS deo_approved,
        COALESCE(SUM(l.stage = 'admin_approved'
                     AND l.deo_action_by IS NOT NULL),0)                         AS admin_final,
        COALESCE(SUM(l.stage IN ('verifier_rejected','deo_rejected','admin_rejected')),0) AS rejected
    ")->first();

    return array_map('intval', (array) $r);
}

private function dcRows(array $stages)
{
    return $this->dcBase()
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'l.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->leftJoin('himmatcards as hc', function ($j) {
            $j->on('hc.pwdpinfos_id', '=', 'l.pwdpinfos_id')->where('hc.sed', 2);
        })
        ->leftJoin('users as vu', 'vu.id', '=', 'l.action_by')
        ->leftJoin('users as du', 'du.id', '=', 'l.deo_action_by')
        ->leftJoin('users as au', 'au.id', '=', 'l.admin_action_by')
        ->whereIn('l.stage', $stages)
        ->select(
            'l.pwdpinfos_id', 'a.name', 'a.cnic', 'a.phone', 'a.father_spouse_name',
            'a.beneficiary_status', 'l.stage',
            DB::raw("COALESCE(d.name,'N/A') as district"),
            DB::raw("COALESCE(t.name,'N/A') as tehsil"),
            DB::raw("COALESCE(hc.school,'N/A') as school"),
            'vu.name as verifier_name', 'l.remarks as verifier_remarks',
            DB::raw("DATE_FORMAT(l.action_date,'%d-%m-%Y') as verifier_date"),
            'du.name as deo_name', 'l.deo_remarks',
            DB::raw("DATE_FORMAT(l.deo_action_date,'%d-%m-%Y') as deo_date"),
            'au.name as admin_name', 'l.admin_remarks',
            DB::raw("DATE_FORMAT(l.admin_action_date,'%d-%m-%Y') as admin_date")
        )
        ->orderByDesc('l.id')
        ->get();
}
public function dataCorrectDeo()
{
    return view('SpecialEducation.datacorrect_stage', [
        'role'      => 'deo',
        'title'     => 'Data Correct SPED — DEO Approval',
        'pending'   => $this->dcRows(['verifier_approved']),
        'processed' => $this->dcRows(['deo_approved', 'admin_approved']),
        'rejected'  => $this->dcRows(['verifier_rejected', 'deo_rejected', 'admin_rejected']),
        'actionUrl' => route('deo.datacorrect.action'),
        'counts'    => $this->dcCounts(),
    ]);
}

public function dataCorrectDeoAction(Request $request)
{
    $v = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'action'       => 'required|in:approved,rejected',
        'remarks'      => 'nullable|string|max:255',
    ]);

    $scope = $this->deoScope();

    $affected = DB::table('sped_data_correct_logs')
        ->where('pwdpinfos_id', (int) $v['pwdpinfos_id'])
        ->where('stage', 'verifier_approved')               // sirf verifier-approved case
        ->whereRaw("pwdpinfos_id IN ($scope)")              // sirf apne DEO ke schools
        ->update([
            'stage'           => $v['action'] === 'approved' ? 'deo_approved' : 'deo_rejected',
            'deo_action_by'   => auth()->id(),
            'deo_action_date' => now()->format('Y-m-d'),
            'deo_remarks'     => $v['remarks'] ?? null,
            'updated_at'      => now(),
        ]);

    if (! $affected) {
        return response()->json([
            'success' => false,
            'message' => 'Yeh case aap ke DEO ka nahi hai ya pehle hi process ho chuka hai.',
        ], 422);
    }

    return response()->json([
        'success' => true,
        'message' => $v['action'] === 'approved'
            ? 'Approved — case Administrator ko bhej diya gaya.'
            : 'Rejected.',
        'action_date' => now()->format('d-m-Y'),
    ]);
}

public function trancheApprovals(Request $request)
{
    $tranche = $request->query('tranche', 't1');
    abort_unless(in_array($tranche, SpedApprovalHistory::activeTranches(), true), 404);

    // Dashboard tiles: pending | deo_approved | admin_approved | rejected
    $stageFilter = $request->query('stage', 'pending');
    $stageMap = [
        'pending' => ['verifier_approved'],
        'deo_approved' => ['deo_approved'],
        'admin_approved' => ['admin_approved'],
        'rejected' => ['verifier_rejected', 'deo_rejected', 'admin_rejected'],
    ];
    abort_unless(isset($stageMap[$stageFilter]), 404);
    $stages = $stageMap[$stageFilter];
    $q = trim((string) $request->query('q', ''));
    $perPage = max(25, min(200, (int) $request->query('per_page', 50)));
    $excludedStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
    $latestVerifierStatuses = DB::table('hc_verifier as hv')
        ->select('hv.pwdpinfos_id', 'hv.verification_status')
        ->whereRaw('hv.id = (select max(latest.id) from hc_verifier as latest where latest.pwdpinfos_id = hv.pwdpinfos_id)');

    $base = DB::table('sped_tranche_approvals as ta')
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'ta.pwdpinfos_id')
        ->join('himmatcards as hc', function ($join) {
            $join->on('hc.pwdpinfos_id', '=', 'ta.pwdpinfos_id')->where('hc.sed', 2);
        })
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'ta.pwdpinfos_id')
        ->leftJoin('users as vu', 'vu.id', '=', 'ta.verifier_by')
        ->leftJoinSub($latestVerifierStatuses, 'v', 'v.pwdpinfos_id', '=', 'ta.pwdpinfos_id')
        ->where('ta.tranche', $tranche)
        ->whereIn('ta.stage', $stages)
        ->where(function ($query) use ($excludedStatuses) {
            $query->whereNull('v.verification_status')
                ->orWhereNotIn('v.verification_status', $excludedStatuses);
        })
        ->whereRaw('ta.pwdpinfos_id IN (' . $this->deoScope() . ')');

    if ($q !== '') {
        $digits = preg_replace('/\D+/', '', $q);
        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
        $base->where(function ($query) use ($q, $like, $digits) {
            $query->where('a.cnic', 'like', $like)
                ->orWhere('a.phone', 'like', $like)
                ->orWhere('a.name', 'like', $like)
                ->orWhere('p.firstname', 'like', $like)
                ->orWhere('p.lastname', 'like', $like)
                ->orWhere('hc.school', 'like', $like);
            if ($digits !== '') {
                $query->orWhere('a.cnic', 'like', '%' . $digits . '%')
                    ->orWhere('a.phone', 'like', '%' . $digits . '%');
            }
        });
    }

    $rows = (clone $base)
        ->select(
            'ta.pwdpinfos_id',
            'ta.tranche',
            'ta.stage',
            'ta.deo_remarks',
            'a.name as account_holder_name',
            'a.cnic',
            'a.phone',
            'hc.school',
            'vu.name as verifier_name',
            'ta.verifier_remarks',
            DB::raw("DATE_FORMAT(ta.verifier_date, '%d-%m-%Y') as verifier_date"),
            DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''),' ',COALESCE(p.lastname,''))) as student_name")
        )
        ->orderByDesc('ta.updated_at')
        ->orderBy('ta.verifier_date')
        ->paginate($perPage)
        ->appends($request->query());

    $stageCounts = DB::table('sped_tranche_approvals as ta')
        ->leftJoinSub($latestVerifierStatuses, 'v', 'v.pwdpinfos_id', '=', 'ta.pwdpinfos_id')
        ->where('ta.tranche', $tranche)
        ->where(function ($query) use ($excludedStatuses) {
            $query->whereNull('v.verification_status')
                ->orWhereNotIn('v.verification_status', $excludedStatuses);
        })
        ->whereRaw('ta.pwdpinfos_id IN (' . $this->deoScope() . ')')
        ->selectRaw("
            COALESCE(SUM(ta.stage = 'verifier_approved'), 0) AS pending,
            COALESCE(SUM(ta.stage = 'deo_approved'), 0) AS deo_approved,
            COALESCE(SUM(ta.stage = 'admin_approved'), 0) AS admin_approved,
            COALESCE(SUM(ta.stage IN ('verifier_rejected','deo_rejected','admin_rejected')), 0) AS rejected
        ")
        ->first();

    return view('SpecialEducation.tranche_approval_deo', [
        'rows' => $rows,
        'tranche' => $tranche,
        'stageFilter' => $stageFilter,
        'stageCounts' => $stageCounts,
        'canDecide' => $stageFilter === 'pending',
        'q' => $q,
    ]);
}

public function trancheApprovalDeoAction(Request $request)
{
    $validated = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'tranche' => 'required|in:t1,t2,t3',
        'action' => 'required|in:approved,rejected',
        'remarks' => 'nullable|string|max:500',
    ]);

    $tranche = $validated['tranche'];
    if (! DB::table('sped_topup_approvals')
        ->where('pwdpinfos_id', $validated['pwdpinfos_id'])
        ->where('stage', 'admin_approved')
        ->exists()) {
        return response()->json(['success' => false, 'message' => 'Account-opening approval pehle final honi chahiye.'], 422);
    }

    $priorTranche = SpedApprovalHistory::priorTranche($tranche);
    if ($priorTranche !== null) {
        $priorOk = DB::table('sped_tranche_approvals')
            ->where('pwdpinfos_id', $validated['pwdpinfos_id'])
            ->where('tranche', $priorTranche)
            ->where('stage', 'admin_approved')
            ->exists();
        if (! $priorOk) {
            return response()->json(['success' => false, 'message' => 'Pehle pichli tranche ka final approval complete hona chahiye.'], 422);
        }
    }

    $excludedStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
    $blockedStatus = null;
    $affected = DB::transaction(function () use ($validated, $tranche, $excludedStatuses, &$blockedStatus) {
        DB::table('himmatcards')
            ->where('pwdpinfos_id', (int) $validated['pwdpinfos_id'])
            ->where('sed', 2)
            ->orderBy('id')
            ->lockForUpdate()
            ->get(['id']);

        $latestVerifier = DB::table('hc_verifier as hv')
            ->where('hv.pwdpinfos_id', (int) $validated['pwdpinfos_id'])
            ->whereRaw('hv.id = (select max(latest.id) from hc_verifier as latest where latest.pwdpinfos_id = hv.pwdpinfos_id)')
            ->lockForUpdate()
            ->first(['hv.verification_status']);

        if ($latestVerifier && in_array($latestVerifier->verification_status, $excludedStatuses, true)) {
            $blockedStatus = $latestVerifier->verification_status;
            return 0;
        }

        $stage = $validated['action'] === 'approved' ? 'deo_approved' : 'deo_rejected';
        $updated = DB::table('sped_tranche_approvals')
            ->where('pwdpinfos_id', (int) $validated['pwdpinfos_id'])
            ->where('tranche', $tranche)
            ->where('stage', 'verifier_approved')
            ->whereRaw('pwdpinfos_id IN (' . $this->deoScope() . ')')
            ->update([
                'stage' => $stage,
                'deo_by' => auth()->id(),
                'deo_date' => now()->toDateString(),
                'deo_remarks' => $validated['remarks'] ?? null,
                'updated_at' => now(),
            ]);

        if ($updated) {
            SpedApprovalHistory::log([
                'approval_type' => 'tranche',
                'pwdpinfos_id' => (int) $validated['pwdpinfos_id'],
                'tranche' => $tranche,
                'emis_code' => DB::table('himmatcards')->where('pwdpinfos_id', (int) $validated['pwdpinfos_id'])->where('sed', 2)->value('emis_code'),
                'level' => 'deo',
                'action' => $validated['action'],
                'stage' => $stage,
                'remarks' => $validated['remarks'] ?? null,
            ]);
        }

        return $updated;
    });

    if ($blockedStatus) {
        return response()->json(['success' => false, 'message' => 'This student has verifier status "' . $blockedStatus . '"; further tranche approval is not allowed.'], 422);
    }

    if (! $affected) {
        return response()->json(['success' => false, 'message' => 'Yeh tranche aap ke DEO scope mein pending nahi hai.'], 422);
    }

    return response()->json([
        'success' => true,
        'message' => $validated['action'] === 'approved'
            ? 'DEO approved; ab final approval SED dashboard par hoga.'
            : 'Tranche DEO ne reject kar di.',
    ]);
}

private function apBase()
{
    return DB::table('sped_topup_approvals as ap')
        ->whereRaw("ap.pwdpinfos_id IN (" . $this->deoScope() . ")");
}

private function apCounts(): array
{
    $r = $this->apBase()->selectRaw("
        COALESCE(SUM(ap.verifier_by IS NOT NULL AND ap.stage <> 'verifier_rejected'),0) AS verifier_approved,
        COALESCE(SUM(ap.stage = 'verifier_rejected'),0)                                 AS verifier_rejected,
        COALESCE(SUM(ap.stage = 'verifier_approved'),0)                                 AS pending_deo,
        COALESCE(SUM(ap.deo_by IS NOT NULL
                 AND ap.stage IN ('deo_approved','admin_approved','admin_rejected')),0) AS deo_approved,
        COALESCE(SUM(ap.stage = 'deo_rejected'),0)                                      AS deo_rejected,
        COALESCE(SUM(ap.stage = 'admin_approved'),0)                                    AS admin_approved,
        COALESCE(SUM(ap.stage = 'admin_rejected'),0)                                    AS admin_rejected
    ")->first();

    return array_map('intval', (array) $r);
}

private function apRows(array $stages)
{
    return $this->apBase()
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->leftJoin('himmatcards as hc', function ($j) {
            $j->on('hc.pwdpinfos_id', '=', 'ap.pwdpinfos_id')->where('hc.sed', 2);
        })
        ->leftJoin('users as vu', 'vu.id', '=', 'ap.verifier_by')
        ->leftJoin('users as du', 'du.id', '=', 'ap.deo_by')
        ->leftJoin('users as au', 'au.id', '=', 'ap.admin_by')
        ->whereIn('ap.stage', $stages)
        ->select(
            'ap.pwdpinfos_id', 'ap.stage',
            DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''),' ',COALESCE(p.lastname,''))) as student_name"),
            'a.name as account_holder_name', 'a.cnic', 'a.phone',  'a.beneficiary_status',
            DB::raw("COALESCE(d.name,'N/A') as district"),
            DB::raw("COALESCE(t.name,'N/A') as tehsil"),
            DB::raw("COALESCE(hc.school,'N/A') as school"),
            'vu.name as verifier_name', 'ap.verifier_remarks',
            DB::raw("DATE_FORMAT(ap.verifier_date,'%d-%m-%Y') as verifier_date"),
            'du.name as deo_name', 'ap.deo_remarks',
            DB::raw("DATE_FORMAT(ap.deo_date,'%d-%m-%Y') as deo_date"),
            'au.name as admin_name', 'ap.admin_remarks',
            DB::raw("DATE_FORMAT(ap.admin_date,'%d-%m-%Y') as admin_date")
        )
        ->orderByDesc('ap.updated_at')
        ->get();
}
private const AP_STAGES = [
    'verifier_approved' => ['Approved by Verifier',      ['verifier_approved','deo_approved','deo_rejected','admin_approved','admin_rejected']],
    'verifier_rejected' => ['Rejected by Verifier',      ['verifier_rejected']],
    'pending_deo'       => ['Pending at DEO',            ['verifier_approved']],
    'deo_approved'      => ['Approved by DEO',           ['deo_approved','admin_approved','admin_rejected']],
    'deo_rejected'      => ['Rejected by DEO',           ['deo_rejected']],
    'pending_admin'     => ['Pending at Administrator',  ['deo_approved']],
    'admin_approved'    => ['Final Approved',            ['admin_approved']],
    'admin_rejected'    => ['Rejected by Administrator', ['admin_rejected']],
    'all_rejected'      => ['All Rejected Accounts',     ['verifier_rejected','deo_rejected','admin_rejected']],
];
}