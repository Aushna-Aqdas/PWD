<?php

namespace App\Http\Controllers;

use App\Services\SpedApprovalHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Exports\SedExport; 
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel; 

class SedDashboardController extends Controller
{
    private function latestVerifierStatuses()
    {
        return DB::table('hc_verifier as hv')
            ->select('hv.pwdpinfos_id', 'hv.verification_status')
            ->whereRaw('hv.id = (SELECT MAX(latest.id) FROM hc_verifier as latest WHERE latest.pwdpinfos_id = hv.pwdpinfos_id)');
    }

    // Page Load
    public function index()
    {
        $user = auth()->user();
        if ($user && !$user->hasAnyRole(['admin', 'Admin', 'SED', 'SEDverifier'])) {
            abort(403, 'USER DOES NOT HAVE THE RIGHT ROLES.');
        }

        return view('SpecialEducation.seddashboard');
    }

    // API Data
 public function getSedDashboardData(Request $request)
{
   $data = DB::table('himmatcards as hc')
    ->join('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
    ->selectRaw("
        COUNT(CASE WHEN hc.sed = 1 THEN hc.id END) AS in_himmat_card,
        COUNT(CASE WHEN hc.sed = 2 THEN hc.id END) AS not_in_himmat_card,
        COUNT(CASE WHEN hc.sed IN (1,2) THEN hc.id END) AS total_main,

        COUNT(CASE WHEN hc.sed IN (1,2) AND p.gender = 'Male' THEN hc.id END) AS total_male,
        COUNT(CASE WHEN hc.sed IN (1,2) AND p.gender = 'Female' THEN hc.id END) AS total_female,
        COUNT(CASE WHEN hc.sed IN (1,2) AND p.gender = 'Transgender' THEN hc.id END) AS total_Transgender
    ")
        ->first();
$bop_push = DB::select("SELECT count(distinct h.pwdpinfos_id) as bop_push from hcbop_responses h left join himmatcards hc on hc.pwdpinfos_id = h.pwdpinfos_id
where sed='2' and responseCode is not null  and responseMessage not in ('Account can not be opened at this time. Please retry.',
        'Agent data not found.',
        'Verification Service is down',
        'Service down. Please try again later!',
        'User data already exist',
        'User data already exist.',
        'transaction id already exist',
        'BLB account already exist with same A/C class.')");
        $bop_push = (int) ($bop_push[0]->bop_push ?? 0);
    $bop_account = DB::select("SELECT COUNT(*) as bop_account
FROM himmatcards h
JOIN hc_accounts a 
    ON h.pwdpinfos_id = a.pwdpinfos_id

LEFT JOIN bdistricts b 
    ON b.id = a.district

LEFT JOIN divisions d 
    ON d.id = b.division_id

WHERE h.sed = 2
AND a.account_no IS NOT NULL
AND d.name IS NOT NULL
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
)");
        $bop_account = (int) ($bop_account[0]->bop_account ?? 0);
            $bop_account_total = DB::select("SELECT COUNT(*) as bop_account
FROM himmatcards h
JOIN hc_accounts a 
    ON h.pwdpinfos_id = a.pwdpinfos_id

LEFT JOIN bdistricts b 
    ON b.id = a.district

LEFT JOIN divisions d 
    ON d.id = b.division_id

WHERE h.sed = 2
AND a.account_no IS NOT NULL
AND d.name IS NOT NULL
");
        $bop_account_total = (int) ($bop_account_total[0]->bop_account ?? 0);
$bop_excluded = DB::select("
    SELECT hv.verification_status AS status, COUNT(*) AS total
    FROM himmatcards h
    JOIN hc_accounts a
        ON h.pwdpinfos_id = a.pwdpinfos_id
    LEFT JOIN bdistricts b
        ON b.id = a.district
    LEFT JOIN divisions d
        ON d.id = b.division_id
    JOIN hc_verifier hv
        ON hv.pwdpinfos_id = h.pwdpinfos_id
       AND hv.id = (
            SELECT MAX(latest.id)
            FROM hc_verifier latest
            WHERE latest.pwdpinfos_id = h.pwdpinfos_id
       )
    WHERE h.sed = 2
      AND a.account_no IS NOT NULL
      AND d.name IS NOT NULL
      AND hv.verification_status IN ('Not in my school', 'Died', 'Itself not eligible', 'Passout')
    GROUP BY hv.verification_status
");

$bop_excl = [
    'not_in_my_school'    => 0,
    'died'                => 0,
    'itself_not_eligible' => 0,
    'passout'             => 0,
];
$map = [
    'Not in my school'    => 'not_in_my_school',
    'Died'                => 'died',
    'Itself not eligible' => 'itself_not_eligible',
    'Passout'             => 'passout',
];
foreach ($bop_excluded as $r) {
    $bop_excl[$map[$r->status]] = (int) $r->total;
}
$bop_excluded_total = array_sum($bop_excl);   // == $bop_account_total - $bop_account
$bops_accountyes = DB::select("SELECT COUNT(*) as bop_account
FROM himmatcards h
JOIN hc_accounts a 
    ON h.pwdpinfos_id = a.pwdpinfos_id
LEFT JOIN bdistricts b 
    ON b.id = a.district
LEFT JOIN divisions d 
    ON d.id = b.division_id
WHERE h.sed = 2
AND a.card_received = 'yes'
AND a.account_no IS NOT NULL
AND d.name IS NOT NULL");

$bops_accountyes = (int) ($bops_accountyes[0]->bop_account ?? 0);
     $bop_issues = DB::select("SELECT COUNT(DISTINCT h.pwdpinfos_id) AS bop_issues
FROM hcbop_responses h
LEFT JOIN himmatcards hc
    ON hc.pwdpinfos_id = h.pwdpinfos_id
WHERE hc.sed = 2

AND h.pwdpinfos_id IN (
    SELECT a.pwdpinfos_id
    FROM hc_accounts a
    WHERE a.account_no IS NULL
)

AND h.responseCode != 200

AND h.responseMessage NOT IN (
    'Account can not be opened at this time. Please retry.',
    'Agent data not found.',
    'Verification Service is down',
    'Service down. Please try again later!',
    'User data already exist',
    'User data already exist.',
    'transaction id already exist',
    'BLB account already exist with same A/C class.'
)

AND NOT EXISTS (
    SELECT 1
    FROM hc_verifier v
    WHERE v.pwdpinfos_id = h.pwdpinfos_id
      AND v.id = (
          SELECT MAX(latest.id)
          FROM hc_verifier latest
          WHERE latest.pwdpinfos_id = h.pwdpinfos_id
      )
      AND v.verification_status IN (
          'Not in my school',
          'Died',
          'Itself not eligible',
          'Passout'
      )
)");
        $bop_issues  = (int) ($bop_issues[0]->bop_issues ?? 0);
     $SPED_issues = DB::select("
  select count(*) as total from hc_accounts
   where pwdpinfos_id in (select pwdpinfos_id from himmatcards where sed = 2)
   and account_no is null
   and pwdpinfos_id not in (select pwdpinfos_id from hcbop_registrations)
   AND NOT EXISTS (
       SELECT 1
       FROM hc_verifier v
       WHERE v.pwdpinfos_id = hc_accounts.pwdpinfos_id
         AND v.id = (
             SELECT MAX(latest.id)
             FROM hc_verifier latest
             WHERE latest.pwdpinfos_id = hc_accounts.pwdpinfos_id
         )
         AND v.verification_status IN ('Not in my school', 'Itself not eligible', 'Died', 'Passout')
   )
   AND (name IS NULL OR name LIKE 'null'
    OR father_spouse_name IS NULL 
    OR father_spouse_name LIKE '%null%' 
    OR father_spouse_name LIKE '%nill%'
    OR hc_accounts.father_spouse_name  not REGEXP '^[a-zA-Z .]+$'
    OR LENGTH(cnic) <> 13
    OR cnic not like '%000000%'
    OR LENGTH(phone) <> 11 
    OR phone is not null
    OR phone LIKE '%0000000%'
    OR cnic_issuedate IS NULL 
    OR cnic_issuedate LIKE '%00%' 
    OR cnic_issuedate = ''
    OR dob IS NULL 
    OR dob LIKE '%0000%')
");

$SPED_issues = (int) ($SPED_issues[0]->total ?? 0);
     $rows = DB::select("
WITH valid_accounts AS (
    SELECT
        ha.account_no,
        ha.pwdpinfos_id,
        htr.created_at AS trans_created_at,
        CASE
            WHEN ha.card_no IS NULL THEN 'without_card'
            WHEN ha.card_no = 'yes' THEN 'with_card'
            WHEN ha.card_no = 'no'  THEN 'other'
        END AS card_status
    FROM hc_accounts AS ha
    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE ha.batch_no = 'SPED-Batch-1'
      AND trans_send LIKE '%t1%'
      AND (ha.card_no IS NULL OR ha.card_no IN ('yes','no'))
      AND htr.pwdpinfos_id IN (
          SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
      )
      AND htr.created_at >= '2026-06-18 00:00:00'
      AND htr.responseCode = '200'
      AND ha.pwdpinfos_id IN (
          SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
      )
      AND ha.registrations_id NOT IN (
          SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
      )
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
SELECT va.card_status, COUNT(DISTINCT va.pwdpinfos_id) AS total
FROM pwd.account_transactions AS t
JOIN subquery AS s
     ON t.Accountnumber = s.Accountnumber
    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
INNER JOIN hcbop_topups ON va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
INNER JOIN hcbop_registrations ON hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype = 'debit'
GROUP BY va.card_status
");

$counts = collect($rows)->pluck('total', 'card_status');

$debit_with_card    = (int) ($counts['with_card'] ?? 0);
$debit_without_card = (int) ($counts['without_card'] ?? 0);
$debit_other        = (int) ($counts['other'] ?? 0);
 $SPED_gender = DB::select("SELECT 
    COUNT(CASE WHEN a.gender = 'male' THEN 1 END) as male,
    COUNT(CASE WHEN a.gender = 'female' THEN 1 END) as female,
    COUNT(CASE WHEN a.gender = 'Transgender' THEN 1 END) as transgender
FROM himmatcards h
JOIN hc_accounts a ON h.pwdpinfos_id = a.pwdpinfos_id
WHERE h.sed = 2
AND a.account_no IS NOT NULL
");
$SPED_gender = $SPED_gender[0];

   $SPEDcard = DB::select("SELECT COUNT(h.id) AS SPEDcard
FROM pwd.hc_accounts h
Left JOIN himmatcards hc 
    ON hc.pwdpinfos_id = h.pwdpinfos_id
WHERE h.card_no = 'yes'
AND hc.sed = 2
AND h.pwdpinfos_id IN (
    SELECT pwdpinfos_id 
    FROM hcboptrans_responses
);");
         $SPEDcard  =  (int) ($SPEDcard[0]->SPEDcard ?? 0);
        $total = ($bop_account > 0) 
    ? (($SPEDcard / $bop_account) * 100) 
    : 0;
     $verifier_stats = DB::table('himmatcards as hc')
        ->joinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
        ->where('hc.sed', 2)
        ->selectRaw("
            SUM(CASE WHEN v.verification_status = 'Not in my school' THEN 1 ELSE 0 END) AS not_in_my_school,
            SUM(CASE WHEN v.verification_status = 'Itself not eligible' THEN 1 ELSE 0 END) AS itself_not_eligible,
            SUM(CASE WHEN v.verification_status = 'Died' THEN 1 ELSE 0 END) AS died,
            SUM(CASE WHEN v.verification_status = 'Passout' THEN 1 ELSE 0 END) AS passout
        ")
        ->first();
$excludedVerifierStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
$eligibleVerifierStatus = function ($query) use ($excludedVerifierStatuses) {
    $query->whereNull('v.verification_status')
        ->orWhereNotIn('v.verification_status', $excludedVerifierStatuses);
};

$directorAccepted = DB::table('hcbop_topups')
    ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hcbop_topups.pwdpinfos_id')
    ->where('h.sed', '=', '2')
    ->where('hcbop_topups.director_verification', 1)
    ->count();

$directorRejected = DB::table('hcbop_topups')
    ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hcbop_topups.pwdpinfos_id')
    ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hcbop_topups.pwdpinfos_id')
    ->where('h.sed', '=', '2')
    ->where('hcbop_topups.director_verification', 0)
    ->where($eligibleVerifierStatus)
    ->count();

$directorPending = DB::table('hc_accounts')
    ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
    ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
    ->whereNotNull('hc_accounts.account_no')
    ->where('h.sed', '=', '2')
    ->where($eligibleVerifierStatus)
    ->count() - $directorAccepted - $directorRejected;
    $dc = DB::table('sped_data_correct_logs')->selectRaw("
    COALESCE(SUM(action = 'approved'),0)                    AS verifier_approved,
    COALESCE(SUM(stage = 'verifier_approved'),0)            AS pending_deo,
    COALESCE(SUM(stage = 'deo_approved'),0)                 AS pending_admin,
    COALESCE(SUM(stage = 'admin_approved'),0)               AS admin_final,
    COALESCE(SUM(stage IN ('verifier_rejected','deo_rejected','admin_rejected')),0) AS rejected
")->first();
$ap = DB::table('sped_topup_approvals')->selectRaw("
    COALESCE(SUM(verifier_by IS NOT NULL AND stage <> 'verifier_rejected'),0) AS verifier_approved,
    COALESCE(SUM(stage = 'verifier_rejected'),0)                              AS verifier_rejected,
    COALESCE(SUM(stage = 'verifier_approved'),0)                              AS pending_deo,
    COALESCE(SUM(deo_by IS NOT NULL
             AND stage IN ('deo_approved','admin_approved','admin_rejected')),0) AS deo_approved,
    COALESCE(SUM(stage = 'deo_rejected'),0)                                   AS deo_rejected,
    COALESCE(SUM(stage = 'deo_approved'),0)                                   AS pending_admin,
    COALESCE(SUM(stage = 'admin_approved'),0)                                 AS admin_approved,
    COALESCE(SUM(stage = 'admin_rejected'),0)                                 AS admin_rejected
")->first();

    return response()->json([
        'total_main'      => $data->total_main,
        'in_himmat_card'  => $data->in_himmat_card,
        'not_in_himmat'   => $data->not_in_himmat_card,
        'total_male'      =>  $SPED_gender->male,
        'total_female'      =>  $SPED_gender->female,
        'total_Transgender'      =>  $SPED_gender->transgender,
        'Not_SPED_digitize' => max(0, 29768 - (int) $data->total_main),
        'bop_pushed'      => $bop_push,
        'bop_account'     => $bop_account,
        'bop_account_total' => $bop_account_total,
        'bop_excl_not_in_my_school'    => $bop_excl['not_in_my_school'],
        'bop_excl_died'                => $bop_excl['died'],
        'bop_excl_itself_not_eligible' => $bop_excl['itself_not_eligible'],
        'bop_excl_passout'             => $bop_excl['passout'],
        'bop_excluded_total'           => $bop_excluded_total,
        'bops_accountyes' => $bops_accountyes,
        'bop_issues'      => $bop_issues ,
        'SPEDissues'     => $SPED_issues,
        'debit_with_card'    => $debit_with_card,
        'debit_without_card' => $debit_without_card,
        'debit_other'        => $debit_other,
        'carddistribute'        => $SPEDcard,
        'Breakdown'      => $total,
        'bop_batch1'      => 0,
        'topup'           => 0,
        'topup_t1'        => 0,
        'topup_t2'        => 0,
        'Not_digitize' => max(0, 38265 - 34600),
        'not_in_my_school'    => $verifier_stats->not_in_my_school ?? 0,
        'itself_not_eligible' => $verifier_stats->itself_not_eligible ?? 0,
        'died'                => $verifier_stats->died ?? 0,
        'passout' => $verifier_stats->passout ?? 0,
        'inprocess'      => ((int) $data->not_in_himmat_card
            - $bop_account
            - $bop_issues
            - $SPED_issues
            - (int) ($verifier_stats->not_in_my_school ?? 0)
            - (int) ($verifier_stats->itself_not_eligible ?? 0)
            - (int) ($verifier_stats->died ?? 0)
            - (int) ($verifier_stats->passout ?? 0)),
        'director_accepted' => $directorAccepted,
        'director_rejected' => $directorRejected,
        'director_pending'  => $directorPending,
        'dc_verifier_approved' => (int) $dc->verifier_approved,
        'dc_pending_deo'       => (int) $dc->pending_deo,
        'dc_pending_admin'     => (int) $dc->pending_admin,   // DEO ne approve kiye, admin ke intezar mein
        'dc_admin_final'       => (int) $dc->admin_final,
        'dc_rejected'          => (int) $dc->rejected,
        'ap_verifier_approved' => (int) $ap->verifier_approved,
        'ap_verifier_rejected' => (int) $ap->verifier_rejected,
        'ap_pending_deo'       => (int) $ap->pending_deo,
        'ap_deo_approved'      => (int) $ap->deo_approved,
        'ap_deo_rejected'      => (int) $ap->deo_rejected,
        'ap_pending_admin'     => (int) $ap->pending_admin,   // Administrator ke intezar mein
        'ap_admin_approved'    => (int) $ap->admin_approved,
        'ap_admin_rejected'    => (int) $ap->admin_rejected,
        'ap_total_rejected'    => (int) ($ap->verifier_rejected + $ap->deo_rejected + $ap->admin_rejected),
        'topup_all_accounts' => max(0, $bop_account - (int) $directorAccepted),
        'director_t2_accepted' => DB::table('hcbop_topups')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hcbop_topups.pwdpinfos_id')
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hcbop_topups.pwdpinfos_id')
            ->where('h.sed', '=', '2')
            ->where('hcbop_topups.director_verification', 1)
            ->whereNotNull('hcbop_topups.transactions2')
            ->where($eligibleVerifierStatus)
            ->count(),
    ]);
}
        public function alreadyHC()
        {
        $SEDALLData = DB::select("SELECT 
    dv.name AS division,
    hv.verification_status,
    COUNT(DISTINCT hv.pwdpinfos_id) AS total
FROM hc_verifier hv
JOIN himmatcards h 
    ON h.pwdpinfos_id = hv.pwdpinfos_id
JOIN hc_accounts a 
    ON a.pwdpinfos_id = hv.pwdpinfos_id
LEFT JOIN bdistricts b 
    ON b.id = a.district
LEFT JOIN divisions dv 
    ON dv.id = b.division_id
WHERE h.sed = 1
GROUP BY dv.name, hv.verification_status
UNION ALL
SELECT 
    'Grand Total' AS division,
    NULL AS verification_status,
    COUNT(DISTINCT hv.pwdpinfos_id) AS total
FROM hc_verifier hv
JOIN himmatcards h 
    ON h.pwdpinfos_id = hv.pwdpinfos_id
WHERE h.sed = 1");
        return view('SpecialEducation.alreadySED', compact('SEDALLData'));
        }
          public function bopcreate()
        {
        $bopcreate = DB::select("SELECT 
    CASE 
        WHEN d.name IS NULL THEN 'Total'
        ELSE d.name
    END AS division_name,

    COUNT(*) AS bop_account

FROM himmatcards h

JOIN hc_accounts a 
    ON h.pwdpinfos_id = a.pwdpinfos_id

LEFT JOIN bdistricts b 
    ON b.id = a.district

LEFT JOIN divisions d 
    ON d.id = b.division_id

WHERE h.sed = 2
AND a.account_no IS NOT NULL
AND d.name IS NOT NULL 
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

GROUP BY d.name WITH ROLLUP");
        return view('SpecialEducation.bopcreate', compact('bopcreate'));
        }

        public function issuseSed()
        {
            $issuesSED = DB::select("SELECT distinct h.pwdpinfos_id, 
	a.name,
    a.phone,
    a.cnic,
    a.father_spouse_name,
    d.name AS district,
    t.name AS tehsil,
    hc.school,
    responseMessage  from hcbop_responses h left join himmatcards hc on hc.pwdpinfos_id = h.pwdpinfos_id
    LEFT JOIN hc_accounts a
    ON a.pwdpinfos_id = h.pwdpinfos_id
    LEFT JOIN bdistricts d
    ON d.id = a.district
LEFT JOIN btehsils t
    ON t.id = a.tehsil
where sed='2'
 and h.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where account_no is null)
 and responseCode != 200  and responseMessage not in ('Account can not be opened at this time. Please retry.',
        'Agent data not found.',
        'Verification Service is down',
        'Service down. Please try again later!',
        'User data already exist',
        'User data already exist.',
        'transaction id already exist',
        'BLB account already exist with same A/C class.')
  AND NOT EXISTS (
      SELECT 1
      FROM hc_verifier v
      WHERE v.pwdpinfos_id = h.pwdpinfos_id
        AND v.id = (
            SELECT MAX(latest.id)
            FROM hc_verifier latest
            WHERE latest.pwdpinfos_id = h.pwdpinfos_id
        )
        AND v.verification_status IN ('Not in my school', 'Died', 'Itself not eligible', 'Passout')
  );
        ");
         return view('SpecialEducation.sedIssues', compact('issuesSED'));
        }
public function bopIssuesdashboard()
{
    ini_set('max_execution_time', 900);

    $excludedMessages = [
        'transaction id already exist',
        'Agent data not found.',
        'Verification Service is down',
        'Account can not be opened at this time. Please retry.',
        'Service down. Please try again later!',
        'User data already exist',
        'BLB account already exist with same A/C class.',
        'User data already exist.'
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
        ->whereIn('pwdpinfos_id', DB::table('hc_accounts')
            ->select('pwdpinfos_id')
            ->whereNull('account_no'))
        ->groupByRaw('CAST(pwdpinfos_id AS UNSIGNED)');
    $edited = DB::table('sededits')
        ->selectRaw('pwdpinfos_id, 1 as is_updated')
        ->groupBy('pwdpinfos_id');
    $sedCards = DB::table('himmatcards')
        ->selectRaw('CAST(pwdpinfos_id AS UNSIGNED) as pwd_id')
        ->where('sed', 2)
        ->groupByRaw('CAST(pwdpinfos_id AS UNSIGNED)');
    $excludedStatuses = ['Not in my school', 'Itself not eligible', 'Died', 'Passout'];
    $responses = DB::table('pwdpinfos as p')
        ->joinSub($sedCards, 'sc', 'sc.pwd_id', '=', 'p.id')
        ->joinSub($bopAgg, 'ba', 'ba.pwd_id', '=', 'p.id')
        ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'p.id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->leftJoin('himmatcards as h', function($join) {
            $join->on('h.pwdpinfos_id', '=', 'p.id')
                 ->where('h.sed', '=', 2);
        })
        ->leftJoinSub($edited, 'ed', 'ed.pwdpinfos_id', '=', 'p.id')
        ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'p.id')
        ->where(function ($query) use ($excludedStatuses) {
            $query->whereNull('v.verification_status')
                ->orWhereNotIn('v.verification_status', $excludedStatuses);
        })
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
  public function SPEDissuse()
    {
        ini_set('max_execution_time', 900);
        $responses = DB::table('pwdpinfos')
            ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'pwdpinfos.id')

            ->join('himmatcards as h', function ($join) {
                $join->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                     ->where('h.sed', '=', 2);
            })
            ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->where(function ($query) {
                $query->whereNull('v.verification_status')
                    ->orWhereNotIn('v.verification_status', ['Not in my school', 'Itself not eligible', 'Died', 'Passout']);
            })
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

    //   ->orWhereRaw("a.address NOT REGEXP '^[a-zA-Z0-9 ,\\/.-]+$'");
})

            // ->whereNotExists(function ($q) {
            //     $q->select(DB::raw(1))
            //       ->from('hcbop_responses as r')
            //       ->whereColumn('r.pwdpinfos_id', 'a.pwdpinfos_id');
            // })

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
public function divisionwise()
{
    $division = DB::select("
SELECT  
    CASE  
        WHEN divisions.name IS NULL THEN 'Total'
        ELSE divisions.name
    END AS name,
    COUNT(DISTINCT CASE  
        WHEN hc_accounts.account_no IS NOT NULL  
        AND (
            latest_verifier.verification_status IS NULL
            OR latest_verifier.verification_status NOT IN (
                'Died', 'Passout', 'Itself not eligible', 'Not in my school'
            )
        )
        THEN hc_accounts.pwdpinfos_id  
    END) AS successful_accounts,

    COUNT(DISTINCT CASE  
        WHEN hcbop_responses.responseCode != 200  
        AND hc_accounts.account_no IS NULL
        AND (
            latest_verifier.verification_status IS NULL
            OR latest_verifier.verification_status NOT IN (
                'Died', 'Passout', 'Itself not eligible', 'Not in my school'
            )
        )
        AND sededits.pwdpinfos_id IS NULL  AND (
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
        AND hc_accounts.account_no IS NULL
        AND (
            latest_verifier.verification_status IS NULL
            OR latest_verifier.verification_status NOT IN (
                'Died', 'Passout', 'Itself not eligible', 'Not in my school'
            )
        )
        AND sededits.pwdpinfos_id IS NOT NULL  AND (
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
        AND hc_accounts.account_no IS NULL
        AND (
            latest_verifier.verification_status IS NULL
            OR latest_verifier.verification_status NOT IN (
                'Died', 'Passout', 'Itself not eligible', 'Not in my school'
            )
        )
        AND hc_accounts.pwdpinfos_id IN (
            SELECT pwdpinfos_id FROM hcbop_registrations
        )  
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
        AND hc_accounts.account_no IS NULL
        AND (
            latest_verifier.verification_status IS NULL
            OR latest_verifier.verification_status NOT IN (
                'Died', 'Passout', 'Itself not eligible', 'Not in my school'
            )
        )
        AND hcbop_responses.pwdpinfos_id IS NULL  
        THEN hc_accounts.pwdpinfos_id  
    END) AS invalid_cases,

    COUNT(DISTINCT CASE  
        WHEN hcbop_responses.pwdpinfos_id IS NULL
        AND hc_accounts.account_no IS NULL
        AND (
            latest_verifier.verification_status IS NULL
            OR latest_verifier.verification_status NOT IN (
                'Died', 'Passout', 'Itself not eligible', 'Not in my school'
            )
        )
        THEN hc_accounts.pwdpinfos_id  
    END) AS no_response_cases

FROM hc_accounts  

LEFT JOIN bdistricts  
    ON bdistricts.id = hc_accounts.district  

LEFT JOIN divisions  
    ON divisions.id = bdistricts.division_id  

LEFT JOIN himmatcards  
    ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id  

LEFT JOIN hc_verifier AS latest_verifier
    ON latest_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
    AND latest_verifier.id = (
        SELECT MAX(latest.id)
        FROM hc_verifier AS latest
        WHERE latest.pwdpinfos_id = hc_accounts.pwdpinfos_id
    )

LEFT JOIN hcbop_responses  
    ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id  

LEFT JOIN sededits  
    ON sededits.pwdpinfos_id = hc_accounts.pwdpinfos_id  

WHERE himmatcards.sed = 2  
AND bdistricts.id IS NOT NULL  
AND divisions.name IS NOT NULL  

GROUP BY divisions.name WITH ROLLUP;
    ");

    return view('SpecialEducation.divisionwise', compact('division'));
}
public function SPEDCard()
        {
            $data = DB::select("SELECT 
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
Left JOIN himmatcards hc 
    ON hc.pwdpinfos_id = h.pwdpinfos_id
WHERE h.card_no = 'yes'
AND hc.sed = 2
AND h.pwdpinfos_id IN (
    SELECT pwdpinfos_id 
    FROM hcboptrans_responses);");
         return view('Himmatcard.Director.hc_card_distribution', compact('data'));
        }

    public function distributedcardsSPED(Request $request)
    {
        $results = DB::select("
           WITH valid_ids AS (
    SELECT DISTINCT pwdpinfos_id
    FROM hcboptrans_responses
),
funded_ids AS (
    SELECT DISTINCT pwdpinfos_id
    FROM fund_transactions
)

SELECT
    bd.name AS district,

    -- Total accounts for both batches
    COUNT(CASE
        WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND v.pwdpinfos_id IS NOT NULL
        THEN a.id
    END) AS total_accounts,

    -- Only count account_no if pwdpinfos_id exists in fund_transactions
    COUNT(CASE
        WHEN a.account_no IS NOT NULL AND f.pwdpinfos_id IS NOT NULL
        THEN a.account_no
    END) AS account_numbers,

    -- Daily counts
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

FROM
    pwd.hc_accounts a
JOIN
    bdistricts bd ON bd.id = a.district
LEFT JOIN
    valid_ids v ON v.pwdpinfos_id = a.pwdpinfos_id
LEFT JOIN
    funded_ids f ON f.pwdpinfos_id = a.pwdpinfos_id
LEFT JOIN himmatcards hc 
    ON hc.pwdpinfos_id = a.pwdpinfos_id
WHERE
    bd.id NOT IN ('41')
 AND hc.sed = 2
GROUP BY
    bd.name
ORDER BY
    bd.name ASC;


        ");
        // Process and organize the data for the view
        $districtsData = [];
        foreach ($results as $row) {
            $percentage = $row->total_accounts > 0 ? ($row->total_accounts / $row->account_numbers) * 100 : 0;

            $districtData = [
                'district' => $row->district,
                'total_accounts' => $row->total_accounts,
                'account_numbers' => $row->account_numbers,
                'percentage' => $percentage,
                'day_6' => $row->day_6,
                'day_6_name' => $row->day_6_name,
                'day_5' => $row->day_5,
                'day_5_name' => $row->day_5_name,
                'day_4' => $row->day_4,
                'day_4_name' => $row->day_4_name,
                'day_3' => $row->day_3,
                'day_3_name' => $row->day_3_name,
                'day_2' => $row->day_2,
                'day_2_name' => $row->day_2_name,
                'day_1' => $row->day_1,
                'day_1_name' => $row->day_1_name,
                'today' => $row->today,
                'today_name' => $row->today_name,
            ];

            // foreach ($dateRange as $date) {
            //     $alias = str_replace('-', '_', $date);
            //     $districtData["total_topup_pushed_{$alias}"] = $row->{"total_topup_pushed_{$alias}"} ?? 0;
            // }

            $districtsData[] = $districtData;
        }

        // Sort the array by percentage in descending order
        usort($districtsData, function ($a, $b) {
            return $b['percentage'] <=> $a['percentage'];
        });

        return view('Himmatcard.HCBOP.distributedcards', compact('districtsData'));
    }
 public function divisionwisestats()
    {
        ini_set('max_execution_time', 900);

        $excludedStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
        $accounts = DB::table('hc_accounts')
           ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')

        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')

        ->leftJoin('bdistricts as b', 'b.id', '=', 'hc_accounts.district')

        ->leftJoin('btehsils as t', 't.id', '=', 'hc_accounts.tehsil')
            ->whereNotNull('hc_accounts.account_no')
            ->where('h.sed', '=', '2') 
            ->where(function ($query) use ($excludedStatuses) {
                $query->whereNull('v.verification_status')
                    ->orWhereNotIn('v.verification_status', $excludedStatuses);
            })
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

        $totalAccounts = $accounts->count();
        $selfCount = $accounts->where('beneficiary_status', 'self')->count();
        $guardianCount = $accounts->where('beneficiary_status', 'guardian')->count();
        $schoolCount = $accounts->unique('school')->count();
        $cardReceivedYesCount = $accounts->where('card_received', 'yes')->count();
        $pwdpinfosIds = $accounts->pluck('pwdpinfos_id')->filter()->unique()->toArray();
 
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
            'accounts' => $accounts,
            'totalAccounts' => $totalAccounts,
            'selfCount' => $selfCount,
            'guardianCount' => $guardianCount,
            'schoolCount' => $schoolCount,
            'cardReceivedYesCount' => $cardReceivedYesCount,
            'verificationMap'=> $verificationMap,
        ]);
    }


     public function accountstats()
    {
        ini_set('max_execution_time', 900);
        
        $accounts = DB::table('hc_accounts')
           ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')

        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')

        ->leftJoin('bdistricts as b', 'b.id', '=', 'hc_accounts.district')

        ->leftJoin('btehsils as t', 't.id', '=', 'hc_accounts.tehsil')
            ->whereNotNull('hc_accounts.account_no')
            ->where('h.sed', '=', '2')
        ->join('sped_topup_approvals as ap', 'ap.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->whereIn('ap.stage', ['deo_approved', 'admin_approved', 'admin_rejected']) 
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
                'ap.stage as account_approval_stage',
                DB::raw("COALESCE(b.name, 'N/A') as district"),
                DB::raw("COALESCE(t.name, 'N/A') as tehsil")
            )
            ->orderBy('p.id')
            ->get();

        $totalAccounts = $accounts->count();
        $selfCount = $accounts->where('beneficiary_status', 'self')->count();
        $guardianCount = $accounts->where('beneficiary_status', 'guardian')->count();
        $schoolCount = $accounts->unique('school')->count();
        $pwdpinfosIds = $accounts->pluck('pwdpinfos_id')->filter()->unique()->toArray();
 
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

        $t1ApprovalMap = DB::table('sped_tranche_approvals')
            ->where('tranche', 't1')
            ->whereIn('pwdpinfos_id', $pwdpinfosIds)
            ->pluck('stage', 'pwdpinfos_id');
        $accountApprovalMap = $accounts->pluck('account_approval_stage', 'pwdpinfos_id');

        return view('SpecialEducation.director_accounts', [
            'accounts' => $accounts,
            'totalAccounts' => $totalAccounts,
            'selfCount' => $selfCount,
            'guardianCount' => $guardianCount,
            'schoolCount' => $schoolCount,
            'verificationMap'=> $verificationMap,
            't1ApprovalMap' => $t1ApprovalMap,
            'accountApprovalMap' => $accountApprovalMap,
        ]);
    }
    public function directorVerify(\Illuminate\Http\Request $request)
{
    $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'action'       => 'required|in:accept,reject',
        'remarks'      => 'nullable|string|max:255',
    ]);

    $pwdpinfosId          = (int) $request->input('pwdpinfos_id');
    $action               = $request->input('action');
    $directorVerification = $action === 'accept' ? 1 : 0;

    try {
        DB::transaction(function () use ($pwdpinfosId, $action, $directorVerification, $request) {

            $ap = DB::table('sped_topup_approvals')
                ->where('pwdpinfos_id', $pwdpinfosId)
                ->where('stage', 'deo_approved')
                ->lockForUpdate()
                ->first();

            if (! $ap) {
                throw new \Exception('Account-opening/T1 ko final approve karne se pehle DEO approval zaroori hai.');
            }

            $existing = DB::table('hcbop_topups')->where('pwdpinfos_id', $pwdpinfosId)->first();

            if ($existing) {
                DB::table('hcbop_topups')
                    ->where('pwdpinfos_id', $pwdpinfosId)
                    ->update([
                        'director_verification' => $directorVerification,
                        'verification_date'     => now()->toDateString(),
                    ]);
            } else {
                $himmatcard = DB::table('himmatcards')
                    ->where('pwdpinfos_id', $pwdpinfosId)->where('sed', 2)->first();

                DB::table('hcbop_topups')->insert([
                    'pwdpinfos_id'          => $pwdpinfosId,
                    'registrations_id'      => $himmatcard->id ?? null,
                    'soft_del'              => null,
                    'director_verification' => $directorVerification,
                    'verification_date'     => now()->toDateString(),
                ]);
            }

            $stage = $action === 'accept' ? 'admin_approved' : 'admin_rejected';
            DB::table('sped_topup_approvals')
                ->where('id', $ap->id)
                ->update([
                    'stage'         => $stage,
                    'admin_by'      => auth()->id(),
                    'admin_date'    => now()->format('Y-m-d'),
                    'admin_remarks' => $request->input('remarks'),
                    'updated_at'    => now(),
                ]);

            SpedApprovalHistory::log([
                'approval_type' => 'account',
                'pwdpinfos_id' => $pwdpinfosId,
                'emis_code' => DB::table('himmatcards')->where('pwdpinfos_id', $pwdpinfosId)->where('sed', 2)->value('emis_code'),
                'level' => 'admin',
                'action' => $action === 'accept' ? 'approved' : 'rejected',
                'stage' => $stage,
                'remarks' => $request->input('remarks'),
            ]);
            // Account final does not complete T1. Keep existing tranche rows (incl. rejections) for audit.
        });

        return response()->json([
            'success' => true,
            'message' => $action === 'accept'
                ? 'Account final approved. Ab T1 verifier approval queue mein available hai.'
                : 'Rejected. director_verification set to 0.',
        ]);
    } catch (\Exception $e) {
        \Log::error('directorVerify error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
    }
}
public function topupList()
{
    $latestVerifierStatuses = DB::table('hc_verifier as hv')
        ->select('hv.pwdpinfos_id', 'hv.verification_status')
        ->whereRaw('hv.id = (select max(latest.id) from hc_verifier as latest where latest.pwdpinfos_id = hv.pwdpinfos_id)');

    $accounts = DB::table('hc_accounts')
        ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('hcbop_topups as t', 't.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoinSub($latestVerifierStatuses, 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->whereNotNull('hc_accounts.account_no')
        ->where('h.sed', '=', '2')
        ->where('t.director_verification', '=', 1)
        ->where(function ($statusQuery) {
            $statusQuery->whereNull('v.verification_status')
                ->orWhereNotIn('v.verification_status', ['Not in my school', 'Died', 'Itself not eligible', 'Passout']);
        })
        ->select('h.school', 'p.firstname as student_firstname', 'p.lastname as student_lastname',
                 'p.cnic as student_cnic', 'hc_accounts.name as account_holder_name',
                 'hc_accounts.cnic as account_holder_cnic', 'hc_accounts.phone',
                 'hc_accounts.address', 'hc_accounts.beneficiary_status',
                 'hc_accounts.pwdpinfos_id', 't.verification_date',
                 't.transactions2', 't.transactions3', 't.transactions4',
                 't.transactions5', 't.transactions6', 't.transactions7',
                 't.transactions8', 't.transactions9')
        ->orderBy('t.verification_date', 'desc')->get();

    $trancheApprovalMap = [];
    $trancheApprovals = DB::table('sped_tranche_approvals')
        ->whereIn('pwdpinfos_id', $accounts->pluck('pwdpinfos_id')->unique())
        ->whereIn('tranche', ['t1', 't2', 't3', 't4', 't5'])
        ->get(['pwdpinfos_id', 'tranche', 'stage']);

    foreach ($trancheApprovals as $approval) {
        $trancheApprovalMap[$approval->pwdpinfos_id][$approval->tranche] = $approval->stage;
    }

    return view('SpecialEducation.director_topup_list', [
        'acceptedAccounts'  => $accounts,
        'acceptedCount'     => $accounts->count(),
        'selfAccepted'      => $accounts->where('beneficiary_status','self')->count(),
        'guardianAccepted'  => $accounts->where('beneficiary_status','guardian')->count(),
        'schoolAccepted'    => $accounts->unique('school')->count(),
        'trancheApprovalMap' => $trancheApprovalMap,
    ]);
}

public function directorApproveTranche(Request $request)
{
    $request->validate([
        'pwdpinfos_ids'   => 'required|array|min:1',
        'pwdpinfos_ids.*' => 'required|integer',
        'tranche'         => 'required|string|in:t1,t2,t3',
        'action'          => 'nullable|string|in:approved,rejected',
        'remarks'         => 'nullable|string|max:500',
    ]);

    $ids     = $request->input('pwdpinfos_ids');
    $tranche = strtolower($request->input('tranche'));
    $action  = $request->input('action', 'approved');
    $remarks = $request->input('remarks');

    $columnMap = [
        't2' => 'transactions2',
        't3' => 'transactions3',
    ];

    $column = $columnMap[$tranche] ?? null;
    $priorTranche = SpedApprovalHistory::priorTranche($tranche);

    try {
        $affected = DB::transaction(function () use ($ids, $tranche, $column, $priorTranche, $action, $remarks) {
            $uniqueIds = array_values(array_unique(array_map('intval', $ids)));
            DB::table('himmatcards')
                ->whereIn('pwdpinfos_id', $uniqueIds)
                ->where('sed', 2)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $latestVerifierStatuses = DB::table('hc_verifier as hv')
                ->whereIn('hv.pwdpinfos_id', $uniqueIds)
                ->whereRaw('hv.id = (select max(latest.id) from hc_verifier as latest where latest.pwdpinfos_id = hv.pwdpinfos_id)')
                ->lockForUpdate()
                ->get(['hv.pwdpinfos_id', 'hv.verification_status']);
            $excludedStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
            foreach ($latestVerifierStatuses as $latestVerifier) {
                if (in_array($latestVerifier->verification_status, $excludedStatuses, true)) {
                    throw new \Exception('Student ' . $latestVerifier->pwdpinfos_id . ' has verifier status "' . $latestVerifier->verification_status . '"; tranche approval cannot proceed.');
                }
            }

            $accountApprovals = DB::table('sped_topup_approvals')
                ->whereIn('pwdpinfos_id', $uniqueIds)
                ->where('stage', 'admin_approved')
                ->lockForUpdate()
                ->count();

            if ($accountApprovals !== count($uniqueIds)) {
                throw new \Exception('Account-opening approval final honi chahiye; koi record update nahi hua.');
            }

            if ($priorTranche !== null) {
                $priorApprovals = DB::table('sped_tranche_approvals')
                    ->whereIn('pwdpinfos_id', $uniqueIds)
                    ->where('tranche', $priorTranche)
                    ->where('stage', 'admin_approved')
                    ->lockForUpdate()
                    ->count();

                if ($priorApprovals !== count($uniqueIds)) {
                    throw new \Exception('Pichli tranche ka final approval zaroori hai; koi record update nahi hua.');
                }
            }

            // Never re-approve already admin_approved rows.
            $alreadyFinal = DB::table('sped_tranche_approvals')
                ->whereIn('pwdpinfos_id', $uniqueIds)
                ->where('tranche', $tranche)
                ->where('stage', 'admin_approved')
                ->lockForUpdate()
                ->count();
            if ($alreadyFinal > 0) {
                throw new \Exception('Kuch selected cases pehle se ' . strtoupper($tranche) . ' admin-approved hain; duplicate allowed nahi.');
            }

            $approvals = DB::table('sped_tranche_approvals')
                ->whereIn('pwdpinfos_id', $uniqueIds)
                ->where('tranche', $tranche)
                ->where('stage', 'deo_approved')
                ->lockForUpdate()
                ->get(['id', 'pwdpinfos_id']);

            if ($approvals->count() !== count($uniqueIds)) {
                throw new \Exception('Har selected case ke liye DEO approval zaroori hai; koi record update nahi hua.');
            }

            $stage = $action === 'approved' ? 'admin_approved' : 'admin_rejected';

            if ($action === 'approved' && $column !== null) {
                $updated = DB::table('hcbop_topups')
                    ->whereIn('pwdpinfos_id', $uniqueIds)
                    ->update([
                        $column      => now()->toDateString(),
                        'updated_at' => now(),
                    ]);

                if ($updated !== count($uniqueIds)) {
                    throw new \Exception('Some selected accounts are not available for final approval; no record was updated.');
                }
            } else {
                $updated = count($uniqueIds);
            }

            DB::table('sped_tranche_approvals')
                ->whereIn('pwdpinfos_id', $uniqueIds)
                ->where('tranche', $tranche)
                ->where('stage', 'deo_approved')
                ->update([
                    'stage' => $stage,
                    'admin_by' => auth()->id(),
                    'admin_date' => now()->toDateString(),
                    'admin_remarks' => $remarks,
                    'updated_at' => now(),
                ]);

            foreach ($uniqueIds as $pwdId) {
                SpedApprovalHistory::log([
                    'approval_type' => 'tranche',
                    'pwdpinfos_id' => $pwdId,
                    'tranche' => $tranche,
                    'emis_code' => DB::table('himmatcards')->where('pwdpinfos_id', $pwdId)->where('sed', 2)->value('emis_code'),
                    'level' => 'admin',
                    'action' => $action,
                    'stage' => $stage,
                    'remarks' => $remarks,
                ]);
            }

            return $updated;
        });

        return response()->json([
            'success'  => true,
            'message'  => count($ids) . ' record(s) successfully ' . $action . ' for ' . strtoupper($tranche) . '.',
            'column'   => $action === 'approved' ? $column : null,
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

public function topupT2List()
{
    $excludedStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
    $accounts = DB::table('hc_accounts')
        ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('hcbop_topups as t', 't.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->whereNotNull('hc_accounts.account_no')
        ->where('h.sed', '=', '2')
        ->where('t.director_verification', '=', 1)
        ->whereNotNull('t.transactions2')
        ->where(function ($query) use ($excludedStatuses) {
            $query->whereNull('v.verification_status')
                ->orWhereNotIn('v.verification_status', $excludedStatuses);
        })
        ->select('h.school', 'p.firstname as student_firstname', 'p.lastname as student_lastname',
                 'p.cnic as student_cnic', 'hc_accounts.name as account_holder_name',
                 'hc_accounts.cnic as account_holder_cnic', 'hc_accounts.phone',
                 'hc_accounts.address', 'hc_accounts.beneficiary_status',
                 'hc_accounts.pwdpinfos_id', 't.verification_date', 't.transactions2')
        ->orderBy('t.transactions2', 'desc')->get();

    return view('SpecialEducation.director_topup_t2_list', [
        'acceptedAccounts'  => $accounts,
        'acceptedCount'     => $accounts->count(),
        'selfAccepted'      => $accounts->where('beneficiary_status','self')->count(),
        'guardianAccepted'  => $accounts->where('beneficiary_status','guardian')->count(),
        'schoolAccepted'    => $accounts->unique('school')->count(),
    ]);
}
 
//  public function pendingCases()
//     {
//         ini_set('max_execution_time', 900);
        
//         // Get pending cases based on the provided query
//         $pendingCases = DB::table('hc_accounts')
//             ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
//             ->leftJoin('bdistricts', 'pwdpinfos.district', '=', 'bdistricts.id')
//             ->leftJoin('btehsils', 'pwdpinfos.tehsil', '=', 'btehsils.id')
//             ->leftJoin('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
//             ->leftJoin('schools', 'schools.emis_code', '=', 'himmatcards.emis_code')
//             ->whereIn('hc_accounts.pwdpinfos_id', function($query) {
//                 $query->select('pwdpinfos_id')
//                       ->from('himmatcards')
//                       ->where('sed', '=', '2');
//             })
//             ->whereIn('hc_accounts.pwdpinfos_id', function($query) {
//                 $query->select('pwdpinfos_id')
//                       ->from('hcbop_registrations')
//                       ->whereNull('soft_del');
//             })
//             ->whereNull('hc_accounts.account_no')
//             ->select(
//                 'hc_accounts.name',
//                 'hc_accounts.cnic',
//                 'hc_accounts.phone',
//                 'hc_accounts.beneficiary_status',
//                 'hc_accounts.father_spouse_name',
//                 DB::raw("COALESCE(bdistricts.name, 'N/A') as district"),
//                 DB::raw("COALESCE(btehsils.name, 'N/A') as tehsil"),
//                 'schools.school_name'
//             )
//             ->orderBy('hc_accounts.id', 'desc')
//             ->get();
        
//         $totalPending = $pendingCases->count();
//         $pendingSelf = $pendingCases->where('beneficiary_status', 'self')->count();
//         $pendingGuardian = $pendingCases->where('beneficiary_status', 'guardian')->count();
//         $distinctSchools = $pendingCases->unique('school_name')->count();
        
//         return view('sedverifier.pendingstudents', [
//             'pendingCases' => $pendingCases,
//             'totalPending' => $totalPending,
//             'pendingSelf' => $pendingSelf,
//             'pendingGuardian' => $pendingGuardian,
//             'distinctSchools' => $distinctSchools
//         ]);
//     }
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
GROUP BY divisions.name WITH ROLLUP;
    ");

    return view('SpecialEducation.newcasedivision', compact('division'));
}
public function districtWiseCount()
{
    $data = DB::table('himmatcards')
        ->leftJoin('bdistricts', 'bdistricts.id', '=', 'himmatcards.district')
        ->select(
            DB::raw("COALESCE(bdistricts.name, 'Grand Total') as district"),
            DB::raw('COUNT(himmatcards.pwdpinfos_id) as total')
        )
        ->where('sed', 2)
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
) hc 
    ON hc.pwdpinfos_id = hca.pwdpinfos_id

LEFT JOIN (
    SELECT DISTINCT pwdpinfos_id
    FROM hcbop_registrations
) hr 
    ON hr.pwdpinfos_id = hca.pwdpinfos_id

LEFT JOIN (
    SELECT pwdpinfos_id, verification_status
    FROM hc_verifier v
    WHERE v.id = (
        SELECT MAX(latest.id)
        FROM hc_verifier latest
        WHERE latest.pwdpinfos_id = v.pwdpinfos_id
    )
) hv
    ON hv.pwdpinfos_id = hca.pwdpinfos_id

LEFT JOIN bdistricts bd 
    ON bd.id = hca.district

LEFT JOIN divisions dv 
    ON dv.id = bd.division_id

WHERE hr.pwdpinfos_id IS NULL
  AND hca.account_no IS NULL
  AND (
      hv.verification_status IS NULL
      OR hv.verification_status NOT IN ('Not in my school', 'Itself not eligible', 'Died', 'Passout')
  )

  AND (
        hca.name IS NULL
        OR hca.name = 'null'

        OR hca.father_spouse_name IS NULL
        OR hca.father_spouse_name LIKE '%null%'
        OR hca.father_spouse_name LIKE '%nill%'
        OR hca.father_spouse_name NOT REGEXP '^[a-zA-Z .]+$'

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

GROUP BY dv.name
WITH ROLLUP;
    ");

    return view('SpecialEducation.newcasedivision', compact('division'));
}
// public function verifiedAccounts()
// {
//     ini_set('max_execution_time', 900);
 
//     // ── 1. Pull every hcbop_topups row that has been decided (0 or 1) ──────
//     $topups = DB::table('hcbop_topups')
//         ->whereIn('director_verification', [0, 1])
//         ->whereNull('soft_del')
//         ->get(['pwdpinfos_id', 'registrations_id', 'director_verification', 'verification_date']);
 
//     if ($topups->isEmpty()) {
//         return view('SpecialEducation.spedverifiedaccounts', [
//             'accounts'      => collect(),
//             'totalVerified' => 0,
//             'acceptedCount' => 0,
//             'rejectedCount' => 0,
//             'schoolCount'   => 0,
//         ]);
//     }
 
//     $pwdpinfosIds = $topups->pluck('pwdpinfos_id')->filter()->unique()->toArray();
 
//     // Build a quick-lookup map: pwdpinfos_id → { status, verification_date }
//     $topupMap = [];
//     foreach ($topups as $t) {
//         $topupMap[$t->pwdpinfos_id] = [
//             'director_status'   => $t->director_verification == 1 ? 'accepted' : 'rejected',
//             'verification_date' => $t->verification_date,
//         ];
//     }
 
//     // ── 2. Join account + personal info for those IDs ────────────────────────
//     $accounts = DB::table('hc_accounts')
//         ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
//         ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc_accounts.pwdpinfos_id')
//         ->leftJoin('bdistricts as b', 'b.id', '=', 'hc_accounts.district')
//         ->leftJoin('btehsils as t', 't.id', '=', 'hc_accounts.tehsil')
//         ->whereIn('hc_accounts.pwdpinfos_id', $pwdpinfosIds)
//         ->whereNotNull('hc_accounts.account_no')
//         ->where('h.sed', '=', '2')
//         ->select(
//             'h.id as himmatcard_id',
//             'hc_accounts.pwdpinfos_id',
//             'h.school',
//             'p.firstname as student_firstname',
//             'p.lastname  as student_lastname',
//             'p.cnic      as student_cnic',
//             'hc_accounts.name  as account_holder_name',
//             'hc_accounts.cnic  as account_holder_cnic',
//             'hc_accounts.phone',
//             'hc_accounts.address',
//             'hc_accounts.beneficiary_status',
//             DB::raw("COALESCE(b.name, 'N/A') as district"),
//             DB::raw("COALESCE(t.name, 'N/A') as tehsil")
//         )
//         ->orderBy('p.id')
//         ->get();
 
//     // ── 3. Merge director_status + verification_date into each account row ───
//     $accounts = $accounts->map(function ($item) use ($topupMap) {
//         $info = $topupMap[$item->pwdpinfos_id] ?? null;
//         $item->director_status   = $info['director_status']   ?? null;
//         $item->verification_date = $info['verification_date'] ?? null;
//         return $item;
//     });
 
//     // ── 4. Summary counts ────────────────────────────────────────────────────
//     $totalVerified = $accounts->count();
//     $acceptedCount = $accounts->where('director_status', 'accepted')->count();
//     $rejectedCount = $accounts->where('director_status', 'rejected')->count();
//     $schoolCount   = $accounts->unique('school')->count();
 
//     return view('SpecialEducation.spedverifiedaccounts', [
//         'accounts'      => $accounts,
//         'totalVerified' => $totalVerified,
//         'acceptedCount' => $acceptedCount,
//         'rejectedCount' => $rejectedCount,
//         'schoolCount'   => $schoolCount,
//     ]);
// }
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

    $rows = DB::table('himmatcards as hc')
        ->join('hc_verifier as v', 'v.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->where('hc.sed', 2)
        ->where('v.verification_status', $status)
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
        'passout'             => 'Passout',
    ];

    $colorMap = [
        'not_in_my_school'    => '#3498db',
        'itself_not_eligible' => '#e67e22',
        'died'                => '#7f8c8d',
        'passout'             => '#9b59b6',
    ];

    $iconMap = [
        'not_in_my_school'    => 'fa-school',
        'itself_not_eligible' => 'fa-user-times',
        'died'                => 'fa-heart-broken',
        'passout'             => 'fa-graduation-cap',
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

    try {
        DB::transaction(function () use ($data) {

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
public function getSedTransaction1Data()
{
    // Successful TopUP (credit) for Tranche 1
    $creditData = DB::select("
        SELECT transaction_type, cr_count
        FROM cr_sped_batch1_summary
        WHERE batch_no = 'SPED-Batch-1'
        ORDER BY id
    ");
    $topupT1 = $creditData[0]->cr_count ?? 0;

    // Debit for Tranche 1
    $debitData = DB::select("
        SELECT transaction_type, cr_count
        FROM debit_sped_batch1_summary
        WHERE batch_no = 'SPED-Batch-1'
        ORDER BY id
    ");
    $debitT1 = $debitData[0]->cr_count ?? 0;

    // Issues / rejected for Tranche 1
    $rejectedData = DB::select("
       SELECT COUNT(DISTINCT hcboptrans_responses.pwdpinfos_id) AS bvs
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE hcboptrans_responses.pwdpinfos_id IN (
    SELECT pwdpinfos_id
    FROM hcbop_topups
    WHERE verification_date IS NOT NULL
)
AND hcboptrans_responses.created_at >= '2026-06-18 00:00:00'
AND hcbop_stats.pwdpinfos_id IN (
    SELECT pwdpinfos_id
    FROM hc_accounts
    WHERE registrations_id IN (
        SELECT id
        FROM hcbop_registrations
        WHERE temp_block IS NULL
    )
)
AND hcboptrans_responses.responseCode != '200'
AND hcboptrans_responses.pwdpinfos_id IN (
    SELECT pwdpinfos_id
    FROM hc_accounts
    WHERE batch_no = 'SPED-Batch-1'
      AND trans_send LIKE 't1'
      AND soft_del IS NULL
)
    ");
        $rejectedData2 = DB::select("
        SELECT COUNT(DISTINCT hcboptrans_responses.pwdpinfos_id) AS bvs
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE hcboptrans_responses.pwdpinfos_id IN (
    SELECT pwdpinfos_id
    FROM hcbop_topups
    WHERE transactions2 IS NOT NULL
)
AND hcboptrans_responses.created_at >= '2026-09-28 00:00:00'
AND hcbop_stats.pwdpinfos_id IN (
    SELECT pwdpinfos_id
    FROM hc_accounts
    WHERE registrations_id IN (
        SELECT id
        FROM hcbop_registrations
        WHERE temp_block IS NULL
    )
)
AND hcboptrans_responses.responseCode != '200'
AND hcboptrans_responses.pwdpinfos_id IN (
    SELECT pwdpinfos_id
    FROM hc_accounts
    WHERE batch_no = 'SPED-Batch-1'
      AND trans_send LIKE '%t2%'
      AND soft_del IS NULL
)
    ");
    $rejectedT1 = $rejectedData[0]->bvs ?? 0;
    $rejectedT2 = $rejectedData2[0]->bvs ?? 0;

    // Pending in reconcile for Tranche 1
    $pendingT1 = abs(29768 - $topupT1);

    // Successful TopUP for Tranche 2
    $topupT2 = $creditData[1]->cr_count ?? 0;

    // Debit for Tranche 2
    $debitT2 = $debitData[1]->cr_count ?? 0;

    // Issues / rejected for Tranche 2

    // Pending in reconcile for Tranche 2
    $pendingT2 = abs(29768 - $topupT2);

    return response()->json([
        'topup_t1'    => $topupT1,
        'debit_t1'    => $debitT1,
        'rejected_t1' => $rejectedT1,
        'pending_t1'  => $pendingT1,
        'topup_t2'    => $topupT2,
        'debit_t2'    => $debitT2,
        'rejected_t2' => $rejectedT2,
        'pending_t2'  => $pendingT2,
    ]);
}

public function instituteStats()
{
    $user = auth()->user();
    if (!$user || !$user->hasAnyRole(['admin', 'Admin', 'SED', 'SEDverifier'])) {
        abort(403, 'USER DOES NOT HAVE THE RIGHT ROLES.');
    }

    $cacheKey = 'sed_institute_stats_v5';
    $staleKey = 'sed_institute_stats_v5_stale';
    $buildingKey = 'sed_institute_stats_v5_building';
    $freshTtl = 1800;   // 30 minutes
    $staleTtl = 86400;  // keep last good result for 24h

    $rows = Cache::get($cacheKey);
    if (is_array($rows)) {
        return response()->json([
            'eligible_target_available' => false,
            'rows' => $rows,
        ]);
    }

    $stale = Cache::get($staleKey);

    // Fresh cache expired: return stale/building NOW, rebuild after response is flushed
    if (Cache::add($buildingKey, 1, 900)) {
        $response = is_array($stale)
            ? response()->json([
                'eligible_target_available' => false,
                'rows' => $stale,
                'stale' => true,
            ])
            : response()->json([
                'eligible_target_available' => false,
                'rows' => [],
                'building' => true,
                'message' => 'Institute statistics are being prepared. Please refresh in a moment.',
            ], 202);

        $response->send();
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }
        ignore_user_abort(true);
        set_time_limit(900);

        try {
            $built = $this->buildInstituteStatsRows();
            Cache::put($cacheKey, $built, $freshTtl);
            Cache::put($staleKey, $built, $staleTtl);
        } catch (\Throwable $e) {
            report($e);
        } finally {
            Cache::forget($buildingKey);
        }

        return $response;
    }

    if (is_array($stale)) {
        return response()->json([
            'eligible_target_available' => false,
            'rows' => $stale,
            'stale' => true,
        ]);
    }

    return response()->json([
        'eligible_target_available' => false,
        'rows' => [],
        'building' => true,
        'message' => 'Institute statistics are being prepared. Please refresh in a moment.',
    ], 202);
}

private function buildInstituteStatsRows(): array
{
        $excludedVerifierStatuses = ['Not in my school', 'Died', 'Itself not eligible', 'Passout'];
        $excludedBopMessages = [
            'Account can not be opened at this time. Please retry.',
            'Agent data not found.',
            'Verification Service is down',
            'Service down. Please try again later!',
            'User data already exist',
            'User data already exist.',
            'transaction id already exist',
            'BLB account already exist with same A/C class.',
        ];
        $t1Start = '2026-06-18 00:00:00';
        $t2Start = '2026-09-28 00:00:00';

        $useDeoCode = Schema::hasColumn('schools', 'deo_code')
            && Schema::hasColumn('users', 'deo_code');
        $schoolDeoColumn = $useDeoCode ? 's.deo_code' : 's.district_id';
        $userDeoColumn = $useDeoCode ? 'u.deo_code' : 'u.district';

        $deoUsers = DB::table('users as u')
            ->join('model_has_roles as mhr', 'mhr.model_id', '=', 'u.id')
            ->join('roles as r', 'r.id', '=', 'mhr.role_id')
            ->where('mhr.model_type', 'App\\Models\\User')
            ->whereIn('r.name', ['deos', 'deo'])
            ->whereNotNull($userDeoColumn)
            ->selectRaw("$userDeoColumn as deo_scope")
            ->selectRaw('MIN(u.id) as user_id')
            ->groupBy($userDeoColumn);

        $byEmis = [];
        $schools = DB::table('schools as s')
            ->leftJoinSub($deoUsers, 'du', 'du.deo_scope', '=', $schoolDeoColumn)
            ->leftJoin('users as deo', 'deo.id', '=', 'du.user_id')
            ->whereNotNull('s.emis_code')
            ->where('s.emis_code', '<>', '')
            ->orderBy('s.school_name')
            ->get([
                's.emis_code',
                's.deo_code',
                's.school_name as institute_name',
                DB::raw("COALESCE(NULLIF(deo.name, ''), CASE WHEN s.deo_code IS NULL THEN 'Unassigned' ELSE CONCAT('DEO ', s.deo_code) END) as deo_name"),
            ]);

        foreach ($schools as $school) {
            $emis = (string) $school->emis_code;
            $byEmis[$emis] = [
                'emis_code' => $emis,
                'deo_name' => $school->deo_name,
                'institute_name' => $school->institute_name,
                'eligible_total' => null,
                'digitized' => 0,
                'not_digitized' => null,
                'accounts_open' => 0,
                'account_pending' => 0,
                'verifier_not_in_my_school' => 0,
                'verifier_passout' => 0,
                'verifier_itself_not_eligible' => 0,
                'verifier_died' => 0,
                'topup_t1_total' => 0,
                'topup_t1' => 0,
                'issues_t1' => 0,
                'topup_t1_pending' => 0,
                'debit_t1' => 0,
                'topup_t2_total' => 0,
                'topup_t2' => 0,
                'issues_t2' => 0,
                'topup_t2_pending' => 0,
                'debit_t2' => 0,
                'debit_t1_total' => 0,
                'debit_t1_pending' => 0,
                'debit_t2_total' => 0,
                'debit_t2_pending' => 0,
                'sped_issues' => 0,
                'bop_issues' => 0,
            ];
        }

        if (!$byEmis) {
            return [];
        }

        $mergeCounts = function ($records, array $fields) use (&$byEmis) {
            foreach ($records as $record) {
                $emis = (string) $record->emis_code;
                if (!isset($byEmis[$emis])) {
                    continue;
                }
                foreach ($fields as $source => $target) {
                    $byEmis[$emis][$target] = (int) $record->{$source};
                }
            }
        };

        $mergeCounts(
            DB::table('himmatcards as h')
                ->join('pwdpinfos as p', 'p.id', '=', 'h.pwdpinfos_id')
                ->whereIn('h.sed', [1, 2])
                ->select('h.emis_code')
                ->selectRaw('COUNT(DISTINCT h.pwdpinfos_id) as digitized')
                ->groupBy('h.emis_code')
                ->get(),
            ['digitized' => 'digitized']
        );

        $accountsByPerson = DB::table('hc_accounts')
            ->select('pwdpinfos_id')
            ->selectRaw('MAX(account_no IS NOT NULL) as account_open')
            ->groupBy('pwdpinfos_id');

        $mergeCounts(
            DB::table('himmatcards as h')
                ->leftJoinSub($accountsByPerson, 'a', 'a.pwdpinfos_id', '=', 'h.pwdpinfos_id')
                ->where('h.sed', 2)
                ->select('h.emis_code')
                ->selectRaw("
                    COUNT(DISTINCT h.pwdpinfos_id) as account_total,
                    COUNT(DISTINCT CASE WHEN a.account_open = 1 THEN h.pwdpinfos_id END) as accounts_open,
                    COUNT(DISTINCT CASE WHEN a.account_open IS NULL OR a.account_open = 0 THEN h.pwdpinfos_id END) as account_pending
                ")
                ->groupBy('h.emis_code')
                ->get(),
            [
                'account_total' => 'account_total',
                'accounts_open' => 'accounts_open',
                'account_pending' => 'account_pending',
            ]
        );

        $mergeCounts(
            DB::table('himmatcards as h')
                ->joinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'h.pwdpinfos_id')
                ->where('h.sed', 2)
                ->select('h.emis_code')
                ->selectRaw("
                    COUNT(DISTINCT CASE WHEN v.verification_status = 'Not in my school' THEN h.pwdpinfos_id END) as verifier_not_in_my_school,
                    COUNT(DISTINCT CASE WHEN v.verification_status = 'Passout' THEN h.pwdpinfos_id END) as verifier_passout,
                    COUNT(DISTINCT CASE WHEN v.verification_status = 'Itself not eligible' THEN h.pwdpinfos_id END) as verifier_itself_not_eligible,
                    COUNT(DISTINCT CASE WHEN v.verification_status = 'Died' THEN h.pwdpinfos_id END) as verifier_died
                ")
                ->groupBy('h.emis_code')
                ->get(),
            [
                'verifier_not_in_my_school' => 'verifier_not_in_my_school',
                'verifier_passout' => 'verifier_passout',
                'verifier_itself_not_eligible' => 'verifier_itself_not_eligible',
                'verifier_died' => 'verifier_died',
            ]
        );

        foreach ([
            [
                'total' => 'topup_t1_total',
                'topup_column' => 'verification_date',
                'tranche' => '%t1%',
            ],
            [
                'total' => 'topup_t2_total',
                'topup_column' => 'transactions2',
                'tranche' => '%t2%',
            ],
        ] as $topupCohort) {
            $mergeCounts(
                DB::table('hc_accounts as a')
                    ->join('himmatcards as h', function ($join) {
                        $join->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                            ->where('h.sed', '=', 2);
                    })
                    ->where('a.batch_no', 'SPED-Batch-1')
                    ->whereNull('a.soft_del')
                    ->where('a.trans_send', 'like', $topupCohort['tranche'])
                    ->whereIn('a.registrations_id', function ($query) {
                        $query->select('id')
                            ->from('hcbop_registrations')
                            ->whereNull('temp_block');
                    })
                    ->whereIn('a.pwdpinfos_id', function ($query) use ($topupCohort) {
                        $query->select('pwdpinfos_id')
                            ->from('hcbop_topups')
                            ->whereNull('soft_del')
                            ->whereNotNull($topupCohort['topup_column']);
                    })
                    ->select('h.emis_code')
                    ->selectRaw('COUNT(DISTINCT a.pwdpinfos_id) as cohort_total')
                    ->groupBy('h.emis_code')
                    ->get(),
                ['cohort_total' => $topupCohort['total']]
            );
        }

        $mergeCounts(
            DB::table('hcbop_responses as r')
                ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'r.pwdpinfos_id')
                ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'h.pwdpinfos_id')
                ->where('h.sed', 2)
                ->where('r.responseCode', '<>', 200)
                ->whereNotIn('r.responseMessage', $excludedBopMessages)
                ->whereIn('r.pwdpinfos_id', function ($query) {
                    $query->select('pwdpinfos_id')
                        ->from('hc_accounts')
                        ->whereNull('account_no');
                })
                ->where(function ($query) use ($excludedVerifierStatuses) {
                    $query->whereNull('v.verification_status')
                        ->orWhereNotIn('v.verification_status', $excludedVerifierStatuses);
                })
                ->select('h.emis_code')
                ->selectRaw('COUNT(DISTINCT r.pwdpinfos_id) as bop_issues')
                ->groupBy('h.emis_code')
                ->get(),
            ['bop_issues' => 'bop_issues']
        );

        $mergeCounts(
            DB::table('hc_accounts as a')
                ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                ->where('h.sed', 2)
                ->whereNull('a.account_no')
                ->whereNotIn('a.pwdpinfos_id', function ($query) {
                    $query->select('pwdpinfos_id')->from('hcbop_registrations');
                })
                ->where(function ($query) use ($excludedVerifierStatuses) {
                    $query->whereNull('v.verification_status')
                        ->orWhereNotIn('v.verification_status', $excludedVerifierStatuses);
                })
                ->where(function ($query) {
                    $query->whereNull('a.name')
                        ->orWhere('a.name', 'like', 'null')
                        ->orWhereNull('a.father_spouse_name')
                        ->orWhere('a.father_spouse_name', 'like', '%null%')
                        ->orWhere('a.father_spouse_name', 'like', '%nill%')
                        ->orWhereRaw("a.father_spouse_name NOT REGEXP '^[a-zA-Z .]+$'")
                        ->orWhereRaw('LENGTH(a.cnic) <> 13')
                        ->orWhere('a.cnic', 'not like', '%000000%')
                        ->orWhereRaw('LENGTH(a.phone) <> 11')
                        ->orWhereNotNull('a.phone')
                        ->orWhere('a.phone', 'like', '%0000000%')
                        ->orWhereNull('a.cnic_issuedate')
                        ->orWhere('a.cnic_issuedate', 'like', '%00%')
                        ->orWhere('a.cnic_issuedate', '')
                        ->orWhereNull('a.dob')
                        ->orWhere('a.dob', 'like', '%0000%');
                })
                ->select('h.emis_code')
                ->selectRaw('COUNT(DISTINCT a.pwdpinfos_id) as sped_issues')
                ->groupBy('h.emis_code')
                ->get(),
            ['sped_issues' => 'sped_issues']
        );

        $mergeCounts(
            DB::table('pwd.hcbop_stats as hs')
                ->join('hcboptrans_responses as r', 'r.pwdpinfos_id', '=', 'hs.pwdpinfos_id')
                ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'hs.pwdpinfos_id')
                ->join('himmatcards as h', function ($join) {
                    $join->on('h.pwdpinfos_id', '=', 'hs.pwdpinfos_id')
                        ->where('h.sed', '=', 2);
                })
                ->where('a.batch_no', 'SPED-Batch-1')
                ->whereNull('a.soft_del')
                ->where('r.responseCode', '200')
                ->whereIn('r.pwdpinfos_id', function ($query) {
                    $query->select('pwdpinfos_id')
                        ->from('hcbop_topups')
                        ->whereNotNull('verification_date');
                })
                ->whereIn('a.registrations_id', function ($query) {
                    $query->select('id')
                        ->from('hcbop_registrations')
                        ->whereNull('temp_block');
                })
                ->where(function ($query) use ($t1Start, $t2Start) {
                    $query->where(function ($tranche) use ($t1Start) {
                        $tranche->where('r.created_at', '>=', $t1Start)
                            ->where('a.trans_send', 'like', '%t1%');
                    })->orWhere(function ($tranche) use ($t2Start) {
                        $tranche->where('r.created_at', '>=', $t2Start)
                            ->where('a.trans_send', 'like', '%t2%');
                    });
                })
                ->select('h.emis_code')
                ->selectRaw("
                    COUNT(DISTINCT CASE WHEN r.created_at >= '{$t1Start}' AND a.trans_send LIKE '%t1%' THEN r.pwdpinfos_id END) as topup_t1,
                    COUNT(DISTINCT CASE WHEN r.created_at >= '{$t2Start}' AND a.trans_send LIKE '%t2%' THEN r.pwdpinfos_id END) as topup_t2
                ")
                ->groupBy('h.emis_code')
                ->get(),
            ['topup_t1' => 'topup_t1', 'topup_t2' => 'topup_t2']
        );

        $mergeCounts(
            DB::table('pwd.hcbop_stats as hs')
                ->join('hcboptrans_responses as r', 'r.pwdpinfos_id', '=', 'hs.pwdpinfos_id')
                ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'hs.pwdpinfos_id')
                ->join('himmatcards as h', function ($join) {
                    $join->on('h.pwdpinfos_id', '=', 'hs.pwdpinfos_id')
                        ->where('h.sed', '=', 2);
                })
                ->where('a.batch_no', 'SPED-Batch-1')
                ->whereNull('a.soft_del')
                ->where('r.responseCode', '<>', 200)
                ->whereIn('a.registrations_id', function ($query) {
                    $query->select('id')
                        ->from('hcbop_registrations')
                        ->whereNull('temp_block');
                })
                ->where(function ($query) use ($t1Start, $t2Start) {
                    $query->where(function ($tranche) use ($t1Start) {
                        $tranche->where('r.created_at', '>=', $t1Start)
                            ->where('a.trans_send', 't1')
                            ->whereIn('a.pwdpinfos_id', function ($subquery) {
                                $subquery->select('pwdpinfos_id')
                                    ->from('hcbop_topups')
                                    ->whereNotNull('verification_date');
                            });
                    })->orWhere(function ($tranche) use ($t2Start) {
                        $tranche->where('r.created_at', '>=', $t2Start)
                            ->where('a.trans_send', 'like', '%t2%')
                            ->whereIn('a.pwdpinfos_id', function ($subquery) {
                                $subquery->select('pwdpinfos_id')
                                    ->from('hcbop_topups')
                                    ->whereNotNull('transactions2');
                            });
                    });
                })
                ->select('h.emis_code')
                ->selectRaw("
                    COUNT(DISTINCT CASE WHEN r.created_at >= '{$t1Start}' AND a.trans_send = 't1' THEN r.pwdpinfos_id END) as issues_t1,
                    COUNT(DISTINCT CASE WHEN r.created_at >= '{$t2Start}' AND a.trans_send LIKE '%t2%' THEN r.pwdpinfos_id END) as issues_t2
                ")
                ->groupBy('h.emis_code')
                ->get(),
            ['issues_t1' => 'issues_t1', 'issues_t2' => 'issues_t2']
        );

        $debitCounts = function (string $start, string $tranche) {
            return DB::select("
                SELECT
                    va.emis_code,
                    COUNT(DISTINCT va.pwdpinfos_id) AS debit_count
                FROM (
                    SELECT ha.account_no, ha.pwdpinfos_id, hc.emis_code, htr.created_at AS trans_created_at
                    FROM hc_accounts AS ha
                    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    JOIN pwd.hcbop_stats AS hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
                    JOIN himmatcards AS hc ON hc.pwdpinfos_id = ha.pwdpinfos_id AND hc.sed = 2
                    WHERE ha.batch_no = 'SPED-Batch-1'
                      AND ha.trans_send LIKE ?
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
                      AND (t.transaction_code <> 'BLB' OR t.transaction_code IS NULL)
                      AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                      AND NOT EXISTS (
                          SELECT 1 FROM decredits_by_BLB d
                          WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate
                      )
                )
                GROUP BY va.emis_code
            ", ['%' . $tranche . '%', $start]);
        };

        $mergeCounts($debitCounts($t1Start, 't1'), ['debit_count' => 'debit_t1']);
        $mergeCounts($debitCounts($t2Start, 't2'), ['debit_count' => 'debit_t2']);

        foreach ($byEmis as &$row) {
            $row['topup_t1_pending'] = max(0, $row['topup_t1_total'] - $row['topup_t1'] - $row['issues_t1']);
            $row['topup_t2_pending'] = max(0, $row['topup_t2_total'] - $row['topup_t2'] - $row['issues_t2']);
            $row['debit_t1_total'] = $row['topup_t1'];
            $row['debit_t1_pending'] = max(0, $row['debit_t1_total'] - $row['debit_t1']);
            $row['debit_t2_total'] = $row['topup_t2'];
            $row['debit_t2_pending'] = max(0, $row['debit_t2_total'] - $row['debit_t2']);
        }
        unset($row);

        return array_values($byEmis);
}

public function spedt1(Request $request)
{
    $start_date = $request->start_date;

    // trans=t1 ya trans[]=t1 dono chalein
    $trans = (array) ($request->trans ?? ['t1', 't2']);
    $trans = array_values(array_intersect($trans, ['t1', 't2', 't3']));
    if (empty($trans)) { $trans = ['t1', 't2']; }

    // Table alias ke sath, taake column ambiguous na ho
    $transCondition = '(' . implode(' OR ', array_map(
        fn($t) => "hc_accounts.trans_send LIKE '%$t%'", $trans
    )) . ')';
    $transConditionHa = str_replace('hc_accounts.', 'ha.', $transCondition);

    // T2 select ho to verification transactions2 se, warna verification_date se
    $verifyCol = (count($trans) === 1 && $trans[0] === 't2')
        ? 'transactions2'
        : 'verification_date';

    $topups = DB::select("
SELECT 
    rd.name, rd.father_spouse_name, rd.batch_no, rd.phone, rd.cnic,
    rd.beneficiary_status, rd.district, rd.tehsil, rd.school,
    rd.date, rd.pwdpinfos_id, rd.trans_send,
    CASE WHEN df.pwdpinfos_id IS NOT NULL THEN 'Yes' ELSE 'No' END AS debit
FROM (
    SELECT 
        hc_accounts.name,
        hc_accounts.father_spouse_name,
        hc_accounts.phone,
        hc_accounts.batch_no, 
        hcbop_stats.cnic,
        hc_accounts.beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hc.school,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        hc_accounts.trans_send,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id, hc_accounts.trans_send
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
    FROM pwd.hcbop_stats 
    LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
    LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district 
    LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil 
    LEFT JOIN himmatcards AS hc ON hc.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE hcboptrans_responses.pwdpinfos_id IN (
            SELECT pwdpinfos_id FROM hcbop_topups WHERE $verifyCol IS NOT NULL
        )
      AND hc_accounts.registrations_id NOT IN (
            SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
        )
      AND hcboptrans_responses.created_at >= ?
      AND hcboptrans_responses.responseCode LIKE '200'
      AND hc_accounts.batch_no = 'SPED-Batch-1'  
      AND $transCondition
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
          AND $transConditionHa
          AND htr.pwdpinfos_id IN (
              SELECT pwdpinfos_id FROM hcbop_topups WHERE $verifyCol IS NOT NULL
          )
          AND htr.created_at >= ?
          AND ha.pwdpinfos_id IN (
              SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
          )
          AND ha.registrations_id NOT IN (
              SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
          )
    ) AS va
    JOIN pwd.account_transactions AS t ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit'
      AND (t.transaction_code != 'BLB' OR t.transaction_code IS NULL)
      AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
) AS df ON rd.pwdpinfos_id = df.pwdpinfos_id
WHERE rd.rn = 1", [$start_date, $start_date]);

    return view('SpecialEducation.spedsuccessfult1', compact('topups'));
}

public function SPEDDebit1b3(Request $request)
   {
    $start_date = $request->start_date;
       $debitData1 = DB::select("
          WITH valid_accounts AS (
     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts AS ha
    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t1%'
    AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'

    AND ha.pwdpinfos_id IN (
        SELECT pwdpinfos_id
        FROM hcbop_topups
        WHERE soft_del IS NULL
    )
   and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')

),
subquery AS (
    SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
    FROM pwd.account_transactions AS t
    JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit'
      AND (transaction_code != 'BLB' OR transaction_code IS NULL) AND NOT EXISTS (
    SELECT 1
    FROM decredits_by_BLB d
    WHERE d.Referenceno = t.Referenceno
      AND d.adate = t.adate
)

    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
    GROUP BY t.Accountnumber
)
SELECT DISTINCT va.pwdpinfos_id, name,hcbop_registrations.tehsil,hcbop_registrations.district,himmatcards.school AS school,phone,fatherorhusband_name,hcbop_registrations.cnic,'SPED-Batch-1' AS BATCH,t.created_at
FROM pwd.account_transactions AS t
JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
 inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
LEFT JOIN himmatcards
    ON himmatcards.pwdpinfos_id = va.pwdpinfos_id
WHERE t.transactiontype = 'debit'
       ");
   
       return view('SpecialEducation.speddebitt1', compact('debitData1'));
   }
   public function inHimmatCardList()
{
    ini_set('max_execution_time', 900);

    $rows = DB::table('himmatcards as hc')
        ->join('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', DB::raw('COALESCE(a.district, hc.district)'))
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->where('hc.sed', 1)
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
private function dcRows(array $stages)
{
    return DB::table('sped_data_correct_logs as l')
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

public function dataCorrectAdmin()
{
    return view('SpecialEducation.datacorrect_stage', [
        'role'      => 'admin',
        'title'     => 'Data Correct SPED — Administrator Final Approval',
        'pending'   => $this->dcRows(['deo_approved']),
        'processed' => $this->dcRows(['admin_approved']),
        'rejected'  => $this->dcRows(['verifier_rejected', 'deo_rejected', 'admin_rejected']),
        'actionUrl' => route('sed.datacorrect.admin.action'),
        'counts'    => [],
    ]);
}

public function dataCorrectAdminAction(Request $request)
{
    $v = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'action'       => 'required|in:approved,rejected',
        'remarks'      => 'nullable|string|max:255',
    ]);
    $id = (int) $v['pwdpinfos_id'];

    try {
        DB::transaction(function () use ($v, $id) {

            // sirf wo case jo DEO approve kar chuka ho; lock taake double-click par 2 baar insert na ho
            $log = DB::table('sped_data_correct_logs')
                ->where('pwdpinfos_id', $id)
                ->where('stage', 'deo_approved')
                ->lockForUpdate()
                ->first();

            if (! $log) {
                throw new \Exception('Yeh case DEO approval ke baad wali list mein nahi hai ya pehle hi process ho chuka hai.');
            }

            if ($v['action'] === 'approved') {

                $alreadyIn = DB::table('hcbop_registrations')->where('pwdpinfos_id', $id)->exists();
                if ($alreadyIn) {
                    throw new \Exception('Yeh case pehle se hcbop_registrations mein maujood hai.');
                }

                $inserted = DB::insert("
                    INSERT INTO hcbop_registrations
                      (pwdpinfos_id, cnic, phone, name, dob, fatherorhusband_name, cnicissue_date, gender,
                       nationality, placeofbirth, address, province, district, tehsil, eligible_date)
                    SELECT a.pwdpinfos_id, a.cnic, a.phone, a.name, a.dob, a.father_spouse_name, a.cnic_issuedate,
                      CASE WHEN LOWER(a.gender) = 'male' THEN 'M'
                           WHEN LOWER(a.gender) = 'female' THEN 'F'
                           ELSE NULL END,
                      'PK',
                      bdistricts.name,
                      CASE WHEN hc.school_name NOT LIKE 'SPED-%'
                           THEN CONCAT('SPED-', hc.school_name)
                           ELSE hc.school_name END,
                      'Punjab',
                      bdistricts.name,
                      CASE WHEN btehsils.name = '18Hazari' THEN 'Athara Hazari' ELSE btehsils.name END,
                      CURDATE()
                    FROM hc_accounts a
                    LEFT JOIN bdistricts ON bdistricts.id = a.district
                    LEFT JOIN btehsils   ON btehsils.id   = a.tehsil
                    LEFT JOIN himmatcards ac ON ac.pwdpinfos_id = a.pwdpinfos_id AND ac.sed = '2'
                    LEFT JOIN schools hc ON hc.emis_code = ac.emis_code
                    WHERE a.pwdpinfos_id = ?
                    LIMIT 1
                ", [$id]);

                if (! $inserted) {
                    throw new \Exception('hcbop_registrations mein insert nahi ho saka.');
                }
            }

            DB::table('sped_data_correct_logs')
                ->where('id', $log->id)
                ->update([
                    'stage'             => $v['action'] === 'approved' ? 'admin_approved' : 'admin_rejected',
                    'admin_action_by'   => auth()->id(),
                    'admin_action_date' => now()->format('Y-m-d'),   // final approval ki date
                    'admin_remarks'     => $v['remarks'] ?? null,
                    'updated_at'        => now(),
                ]);
        });
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
    }

    return response()->json([
        'success'     => true,
        'message'     => $v['action'] === 'approved'
            ? 'Final approved — record BOP registration mein add ho gaya.'
            : 'Rejected.',
        'action_date' => now()->format('d-m-Y'),
    ]);
}
public function accountRejectedAdmin()
{
    $rows = DB::table('sped_topup_approvals as ap')
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('himmatcards as hc', function ($j) {
            $j->on('hc.pwdpinfos_id', '=', 'ap.pwdpinfos_id')->where('hc.sed', 2);
        })
        ->leftJoin('users as vu', 'vu.id', '=', 'ap.verifier_by')
        ->leftJoin('users as du', 'du.id', '=', 'ap.deo_by')
        ->leftJoin('users as au', 'au.id', '=', 'ap.admin_by')
        ->whereIn('ap.stage', ['verifier_rejected', 'deo_rejected', 'admin_rejected'])
        ->select(
            'ap.pwdpinfos_id', 'ap.stage',
            DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''),' ',COALESCE(p.lastname,''))) as student_name"),
            'a.name as account_holder_name', 'a.cnic', 'a.phone', 'a.account_no',
            DB::raw("COALESCE(d.name,'N/A') as district"),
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

    return view('SpecialEducation.topup_approval_list', [
        'title'      => 'Rejected Accounts',
        'tab'        => 'rejected',
        'rows'       => $rows,
        'counts'     => [],
        'showAction' => false,
        'actionUrl'  => '',
        'baseUrl'    => '',
    ]);
}
public function approvalOverview()
{
    $rows = DB::table('sped_topup_approvals as ap')
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('himmatcards as hc', function ($j) {
            $j->on('hc.pwdpinfos_id', '=', 'ap.pwdpinfos_id')->where('hc.sed', 2);
        })
        ->leftJoin('users as vu', 'vu.id', '=', 'ap.verifier_by')
        ->leftJoin('users as du', 'du.id', '=', 'ap.deo_by')
        ->leftJoin('users as au', 'au.id', '=', 'ap.admin_by')
        ->select(
            'ap.pwdpinfos_id', 'ap.stage',
            DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''),' ',COALESCE(p.lastname,''))) as student_name"),
            'a.name as account_holder_name', 'a.cnic', 'a.phone', 'a.beneficiary_status',
            DB::raw("COALESCE(d.name,'N/A') as district"),
            DB::raw("COALESCE(hc.school,'N/A') as school"),
            'vu.name as verifier_name', 'ap.verifier_remarks', DB::raw("DATE_FORMAT(ap.verifier_date,'%d-%m-%Y') as verifier_date"),
            'du.name as deo_name', 'ap.deo_remarks', DB::raw("DATE_FORMAT(ap.deo_date,'%d-%m-%Y') as deo_date"),
            'au.name as admin_name', 'ap.admin_remarks', DB::raw("DATE_FORMAT(ap.admin_date,'%d-%m-%Y') as admin_date")
        )
        ->orderByDesc('ap.updated_at')
        ->get();

    return view('SpecialEducation.approval_overview', [
        'title'   => 'All Approvals',
        'rows'    => $rows,
        'backUrl' => route('sed.dashboard'),
    ]);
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
public function approvalList($stage)
{
    abort_unless(isset(self::AP_STAGES[$stage]), 404);
    [$title, $stages] = self::AP_STAGES[$stage];

    $rows = DB::table('sped_topup_approvals as ap')
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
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
            'a.name as account_holder_name', 'a.cnic', 'a.phone', 'a.beneficiary_status',
            DB::raw("COALESCE(d.name,'N/A') as district"),
            DB::raw("COALESCE(hc.school,'N/A') as school"),
            'vu.name as verifier_name', 'ap.verifier_remarks', DB::raw("DATE_FORMAT(ap.verifier_date,'%d-%m-%Y') as verifier_date"),
            'du.name as deo_name', 'ap.deo_remarks', DB::raw("DATE_FORMAT(ap.deo_date,'%d-%m-%Y') as deo_date"),
            'au.name as admin_name', 'ap.admin_remarks', DB::raw("DATE_FORMAT(ap.admin_date,'%d-%m-%Y') as admin_date")
        )
        ->orderByDesc('ap.updated_at')
        ->get();

    return view('SpecialEducation.approval_stage_list', [
        'title'   => $title,
        'rows'    => $rows,
        'backUrl' => route('sed.dashboard'),
    ]);
}
public function sedStats(Request $request)
{
    $base = DB::table('himmatcards')->where('sed', '2');

    $total      = (clone $base)->count();
    $institutes = (clone $base)->whereNotNull('emis_code')->distinct()->count('emis_code');
    $noSchool   = (clone $base)->whereNull('emis_code')->count();

    $query = DB::table('himmatcards as hc')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('schools as s', 's.emis_code', '=', 'hc.emis_code')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'hc.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'hc.tehsil')
        ->where('hc.sed', '2')
        ->select([
            'hc.id', 'p.firstname', 'p.lastname', 'p.cnic',
            's.school_name', 'd.name as district', 't.name as tehsil',
            'p.father_spouse_name', 'p.phone as phone_no',
        ])
        ->orderBy('s.school_name')
        ->orderBy('hc.id');

    if ($request->filled('search')) {
        $term = $request->search;
        $query->where(function ($q) use ($term) {
            $q->where('p.cnic', 'like', "%{$term}%")
              ->orWhere('p.firstname', 'like', "%{$term}%")
              ->orWhere('p.lastname', 'like', "%{$term}%")
              ->orWhere('p.phone', 'like', "%{$term}%")
              ->orWhere('s.school_name', 'like', "%{$term}%");
        });
    }

    $records = $query->simplePaginate(50)->withQueryString();

    return view('SpecialEducation.sed_stats', compact('records', 'total', 'institutes', 'noSchool'));
}

public function sedStatsExport(Request $request)
{
    return Excel::download(
        new SedExport($request->input('search')),
        'sed_report_' . now()->format('Y-m-d_His') . '.xlsx'
    );
}
 private function typeConfig(): array
    {
        return [
            't1' => [
                'label'      => 'T1',
                'trans_send' => 't1',
                'date'       => '2026-06-18 00:00:00',
                'verified'   => fn ($q) => $q->select('pwdpinfos_id')
                                             ->from('hcbop_topups')
                                             ->whereNotNull('verification_date'),
            ],
            't2' => [
                'label'      => 'T2',
                'trans_send' => '%t2%',
                'date'       => '2026-09-28 00:00:00',
                'verified'   => fn ($q) => $q->select('pwdpinfos_id')
                                             ->from('hcbop_topups')
                                             ->whereNotNull('transactions2'),
            ],
        ];
    }
 
    // Count aur list dono isi query se banti hain
    private function baseQuery(string $type)
    {
        $cfg = $this->typeConfig()[$type];
 
        return DB::table('pwd.hcbop_stats as s')
            ->join('hcboptrans_responses as r', 'r.pwdpinfos_id', '=', 's.pwdpinfos_id')
            ->where('r.created_at', '>=', $cfg['date'])
            ->where('r.responseCode', '!=', '200')
            ->whereIn('r.pwdpinfos_id', $cfg['verified'])
            ->whereIn('s.pwdpinfos_id', function ($q) {
                $q->select('pwdpinfos_id')
                  ->from('hc_accounts')
                  ->whereIn('registrations_id', function ($q2) {
                      $q2->select('id')
                         ->from('hcbop_registrations')
                         ->whereNull('temp_block');
                  });
            })
            ->whereIn('r.pwdpinfos_id', function ($q) use ($cfg) {
                $q->select('pwdpinfos_id')
                  ->from('hc_accounts')
                  ->where('batch_no', 'SPED-Batch-1')
                  ->where('trans_send', 'like', $cfg['trans_send'])
                  ->whereNull('soft_del');
            });
    }
 
    private function failedCount(string $type): int
    {
        return (clone $this->baseQuery($type))->distinct()->count('r.pwdpinfos_id');
    }
 
    // Students ki list (name, cnic, phone, school, district, tehsil, response message)
    private function failedStudents(string $type)
    {
        return $this->baseQuery($type)
            ->leftJoin('pwdpinfos as p', 'p.id', '=', 'r.pwdpinfos_id')
            ->leftJoin('hc_accounts as a', function ($j) {
                $j->on('a.pwdpinfos_id', '=', 'r.pwdpinfos_id')
                  ->where('a.batch_no', 'SPED-Batch-1')
                  ->whereNull('a.soft_del');
            })
            ->leftJoin('hcbop_registrations as reg', 'reg.id', '=', 'a.registrations_id')
            ->leftJoin('himmatcards as hc', 'hc.pwdpinfos_id', '=', 'r.pwdpinfos_id')
            ->leftJoin('schools as sc', 'sc.emis_code', '=', 'hc.emis_code')
            ->leftJoin('bdistricts as d', 'd.id', '=', 'hc.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'hc.tehsil')
            ->select(
                'r.pwdpinfos_id',
                'r.responseMessage as cr',
                'r.responseCode',
                'r.created_at as failed_at',
                'p.firstname',
                'p.lastname',
                'p.cnic',
                'reg.phone as phone',
                'sc.school_name as school_name',
                'd.name as district',
                't.name as tehsil'
            )
            ->orderByDesc('r.created_at')
            ->get()
            ->unique('pwdpinfos_id')   // har student sirf aik baar (latest failure)
            ->values();
    }
 
    public function stats(?string $type = null)
    {
        $config = $this->typeConfig();
        if ($type !== null && ! isset($config[$type])) {
            abort(404);
        }

        $types = $type ? [$type] : array_keys($config);

        $stats = [];
        foreach ($types as $key) {
            $cfg = $config[$key];

            $stats[] = [
                'type'  => $cfg['label'],
                'date'  => $cfg['date'],
                'total' => $this->failedCount($key),
            ];
        }

        // List sirf T1 / T2 page par
        $students = $type ? $this->failedStudents($type) : null;

        return view('SpecialEducation.topupissues', compact('stats', 'type', 'students'));
    }

}