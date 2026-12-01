<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Services\BispPmtService;
use App\Services\SpedApprovalHistory;

class SEDVerifierController extends Controller
{

public function index()
{
    ini_set('max_execution_time', 900);

    $opened = $this->getAccountsOpenedCounts();
    $ap     = $this->getApprovalFlowCounts();
    $trancheApprovalCounts = $this->getPendingTrancheVerifierApprovalCounts();
    $verifierStatusCounts = $this->getVerifierStatusCounts();
    $debitCardStatusCounts = $this->getDebitCardStatusCounts();

    return view('sedverifier.sedverifier', [
        'totalAccountsOpened'    => $opened['total'],
        'selfAccountsOpened'     => $opened['self'],
        'guardianAccountsOpened' => $opened['guardian'],
        'totalPendingCases'      => $this->getPendingCasesCount(),
        'dataCorrectCounts'      => $this->getDataCorrectSpedCounts(),
        'approvedAccountsCount'  => $ap['approved'],

        // approval flow
        'apWaiting'       => $ap['waiting'],
        'apApproved'      => $ap['approved'],
        'apRejected'      => $ap['rejected'],
        'apAtDeo'         => $ap['at_deo'],
        'apDeoApproved'   => $ap['deo_approved'],
        'apDeoRejected'   => $ap['deo_rejected'],
        'apAdminRejected' => $ap['admin_rejected'],
        'apFinal'         => $ap['final'],
        'trancheApprovalCounts' => $trancheApprovalCounts,
        'verifierStatusCounts' => $verifierStatusCounts,
        'debitCardStatusCounts' => $debitCardStatusCounts,
    ]);
    
}

private function currentVerifierSchoolEmis()
{
    $board = auth()->user()->board ?? null;
    if ($board === null || $board === '') {
        // Local testing override: set SED_VERIFIER_EMIS=03010103 in .env
        $override = env('SED_VERIFIER_EMIS') ?: env('DUMMY_SPED_TRANCHE_EMIS');
        return $override ? (string) $override : null;
    }

    $board = is_string($board) ? trim($board) : $board;

    $school = DB::table('schools')->where('id', $board)->first(['id', 'emis_code']);
    if (! $school) {
        $school = DB::table('schools')->where('emis_code', (string) $board)->first(['id', 'emis_code']);
    }
    if (! $school && is_numeric($board)) {
        $school = DB::table('schools')->where('id', (int) $board)->first(['id', 'emis_code']);
    }

    if ($school && ! empty($school->emis_code)) {
        return (string) $school->emis_code;
    }

    // Last resort for local: explicit EMIS override when board is set but orphaned.
    if (app()->environment('local')) {
        $override = env('SED_VERIFIER_EMIS') ?: env('DUMMY_SPED_TRANCHE_EMIS');
        if ($override) {
            return (string) $override;
        }
    }

    return null;
}

private function latestVerifierStatuses()
{
    return DB::table('hc_verifier as hv')
        ->select('hv.pwdpinfos_id', 'hv.verification_status', 'hv.updated_at')
        ->whereRaw('hv.id = (SELECT MAX(latest.id) FROM hc_verifier as latest WHERE latest.pwdpinfos_id = hv.pwdpinfos_id)');
}

private function verifierStatusMap(): array
{
    return [
        'not_in_my_school' => 'Not in my school',
        'died' => 'Died',
        'itself_not_eligible' => 'Itself not eligible',
        'passout' => 'Passout',
    ];
}

private function getVerifierStatusCounts(): array
{
    $counts = array_fill_keys(array_keys($this->verifierStatusMap()), 0);
    $emis = $this->currentVerifierSchoolEmis();

    if (! $emis) {
        return $counts;
    }

    $statusCounts = DB::table('himmatcards as hc')
        ->joinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
        ->where('hc.sed', 2)
        ->where('hc.emis_code', $emis)
        ->whereIn('v.verification_status', array_values($this->verifierStatusMap()))
        ->select('v.verification_status')
        ->selectRaw('COUNT(DISTINCT hc.pwdpinfos_id) as total')
        ->groupBy('v.verification_status')
        ->pluck('total', 'verification_status');

    foreach ($this->verifierStatusMap() as $key => $status) {
        $counts[$key] = (int) ($statusCounts[$status] ?? 0);
    }

    return $counts;
}

private function debitCardStatusCtes(string $emis, string $batch, string $fromDate): array
{
    $sql = "
        WITH valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at,
                   CASE
                       WHEN ha.card_no = 'yes' THEN 'with_card'
                       WHEN ha.card_no IS NULL THEN 'without_card'
                       WHEN ha.card_no = 'no' THEN 'other'
                   END AS card_status
            FROM hc_accounts AS ha
            JOIN himmatcards AS hc
              ON hc.pwdpinfos_id = ha.pwdpinfos_id
             AND hc.sed = 2
             AND hc.emis_code = :emis
            JOIN hcboptrans_responses AS htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
            JOIN hcbop_stats ON hcbop_stats.pwdpinfos_id = htr.pwdpinfos_id
            WHERE ha.batch_no = :batch_filter
              AND ha.trans_send LIKE '%t1%'
              AND (ha.card_no IS NULL OR ha.card_no IN ('yes', 'no'))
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
            JOIN valid_accounts AS va ON va.account_no = t.Accountnumber
            WHERE t.transactiontype = 'debit'
              AND (t.transaction_code != 'BLB' OR t.transaction_code IS NULL)
              AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB AS d
                    WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate
              )
              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
            GROUP BY t.Accountnumber
        )
    ";

    return [$sql, [
        'emis' => $emis,
        'batch_filter' => $batch,
        'from_date' => $fromDate,
    ]];
}

private function getDebitCardStatusCounts(): array
{
    $counts = ['with_card' => 0, 'without_card' => 0, 'other' => 0];
    $emis = $this->currentVerifierSchoolEmis();

    if (! $emis) {
        return $counts;
    }

    [$ctes, $bindings] = $this->debitCardStatusCtes($emis, 'SPED-Batch-1', '2026-06-18 00:00:00');
    $rows = DB::select($ctes . "
        SELECT va.card_status, COUNT(DISTINCT va.pwdpinfos_id) AS total
        FROM pwd.account_transactions AS t
        JOIN subquery AS s
          ON s.Accountnumber = t.Accountnumber
         AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
        JOIN valid_accounts AS va ON va.account_no = t.Accountnumber
        JOIN hcbop_topups ON hcbop_topups.pwdpinfos_id = va.pwdpinfos_id
        JOIN hcbop_registrations ON hcbop_registrations.id = hcbop_topups.registrations_id
        WHERE t.transactiontype = 'debit'
        GROUP BY va.card_status
    ", $bindings);

    foreach ($rows as $row) {
        $counts[$row->card_status] = (int) $row->total;
    }

    return $counts;
}

public function debitCardStatus(Request $request)
{
    $data = $request->validate([
        'status' => 'required|in:with_card,without_card,other',
        'batch' => 'nullable|string|max:100',
        'from_date' => 'nullable|date',
    ]);

    $emis = $this->currentVerifierSchoolEmis();
    abort_unless($emis, 403, 'Verifier account is not assigned to a school.');

    $status = $data['status'];
    $batch = $data['batch'] ?? 'SPED-Batch-1';
    $fromDate = isset($data['from_date'])
        ? Carbon::parse($data['from_date'])->format('Y-m-d H:i:s')
        : '2026-06-18 00:00:00';
    $titles = [
        'with_card' => 'Payment with Card',
        'without_card' => 'Payment Without Card',
        'other' => 'Payment outside Camp',
    ];

    [$ctes, $bindings] = $this->debitCardStatusCtes($emis, $batch, $fromDate);
    $bindings['batch_label'] = $batch;
    $bindings['status'] = $status;
    $records = DB::select($ctes . "
        SELECT DISTINCT
               va.pwdpinfos_id, hcbop_registrations.name, hcbop_registrations.tehsil,
               hcbop_registrations.district, hcbop_registrations.phone,
               hcbop_registrations.fatherorhusband_name, hcbop_registrations.cnic,
               :batch_label AS BATCH, t.created_at, va.card_status
        FROM pwd.account_transactions AS t
        JOIN subquery AS s
          ON s.Accountnumber = t.Accountnumber
         AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
        JOIN valid_accounts AS va ON va.account_no = t.Accountnumber
        JOIN hcbop_topups ON hcbop_topups.pwdpinfos_id = va.pwdpinfos_id
        JOIN hcbop_registrations ON hcbop_registrations.id = hcbop_topups.registrations_id
        WHERE t.transactiontype = 'debit'
          AND va.card_status = :status
    ", $bindings);

    return view('sedverifier.debit_card_status', [
        'records' => $records,
        'batch' => $batch,
        'fromDate' => $fromDate,
        'status' => $status,
        'title' => $titles[$status],
    ]);
}

public function verifierStatusPage($type)
{
    $statusMap = $this->verifierStatusMap();
    abort_unless(array_key_exists($type, $statusMap), 404);

    $emis = $this->currentVerifierSchoolEmis();
    abort_unless($emis, 403, 'Verifier account is not assigned to a school.');

    $status = $statusMap[$type];
    $rows = DB::table('himmatcards as hc')
        ->joinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'hc.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->where('hc.sed', 2)
        ->where('hc.emis_code', $emis)
        ->where('v.verification_status', $status)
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

    $labels = [
        'not_in_my_school' => 'Not In My School',
        'died' => 'Died',
        'itself_not_eligible' => 'Itself Not Eligible',
        'passout' => 'Passout',
    ];
    $colors = [
        'not_in_my_school' => '#3498db',
        'died' => '#7f8c8d',
        'itself_not_eligible' => '#e67e22',
        'passout' => '#9b59b6',
    ];
    $icons = [
        'not_in_my_school' => 'fa-school',
        'died' => 'fa-heart-broken',
        'itself_not_eligible' => 'fa-user-times',
        'passout' => 'fa-graduation-cap',
    ];

    return view('SpecialEducation.verifierStatDetail', [
        'rows' => $rows,
        'count' => $rows->count(),
        'label' => $labels[$type],
        'color' => $colors[$type],
        'icon' => $icons[$type],
        'type' => $type,
        'isOwnSchoolScoped' => true,
        'schoolTransferUrl' => route('sed.verifier.school.update.own'),
    ]);
}

public function updateVerifierSchoolFromVerifier(Request $request)
{
    $data = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'school_id' => 'required|integer|exists:schools,id',
    ]);

    $sourceEmis = $this->currentVerifierSchoolEmis();
    abort_unless($sourceEmis, 403, 'Verifier account is not assigned to a school.');

    DB::transaction(function () use ($data, $sourceEmis) {
        $card = DB::table('himmatcards')
            ->where('pwdpinfos_id', $data['pwdpinfos_id'])
            ->where('sed', 2)
            ->where('emis_code', $emis)
            ->lockForUpdate()
            ->first();

        if (! $card || $card->emis_code !== $sourceEmis) {
            abort(422, 'Yeh record aap ke school ka nahi hai ya pehle transfer ho chuka hai.');
        }

        $school = DB::table('schools')->where('id', $data['school_id'])->first();
        if (! $school || (string) $school->emis_code === (string) $sourceEmis) {
            abort(422, 'Meherbani karke doosra school select karein.');
        }

        $latest = DB::table('hc_verifier')
            ->where('pwdpinfos_id', $data['pwdpinfos_id'])
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

        if (! $latest || $latest->verification_status !== 'Not in my school') {
            abort(422, 'Yeh record ab "Not in my school" status mein nahi hai.');
        }

        DB::table('himmatcards')
            ->where('id', $card->id)
            ->update([
                'school' => $school->school_name,
                'emis_code' => $school->emis_code,
                'updated_at' => now(),
            ]);

        DB::table('hc_verifier')
            ->where('id', $latest->id)
            ->update([
                'verification_status' => 'Verified',
                'updated_at' => now(),
            ]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Student naye school mein transfer ho gaya aur purane school ki list se hata diya gaya.',
    ]);
}

public function updateVerifierStatusFromQueue(Request $request)
{
    $data = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'verification_status' => 'required|string|in:Not in my school,Died,Itself not eligible,Passout',
    ]);

    $emis = $this->currentVerifierSchoolEmis();
    abort_unless($emis, 403, 'Verifier account is not assigned to a school.');

    DB::transaction(function () use ($data, $emis) {
        $card = DB::table('himmatcards')
            ->where('pwdpinfos_id', $data['pwdpinfos_id'])
            ->where('sed', 2)
            ->lockForUpdate()
            ->first();

        if (! $card || (string) $card->emis_code !== (string) $emis) {
            abort(422, 'This record is not of your school or it has already been transferred.');
        }

        $account = DB::table('hc_accounts')
            ->where('pwdpinfos_id', $data['pwdpinfos_id'])
            ->first();
        $personalInfo = DB::table('pwdpinfos')
            ->where('id', $data['pwdpinfos_id'])
            ->first();

        $latest = DB::table('hc_verifier')
            ->where('pwdpinfos_id', $data['pwdpinfos_id'])
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

        $payload = [
            'verifier_id' => auth()->id(),
            'pwdpinfos_id' => $data['pwdpinfos_id'],
            'verification_status' => $data['verification_status'],
            'district' => $personalInfo->district ?? null,
            'tehsil' => $personalInfo->tehsil ?? null,
            'board' => auth()->user()->board,
            'cnic_issuedate' => $account->cnic_issuedate ?? null,
            'verified_date' => now()->toDateString(),
            'status_remarks' => 'SPED Case',
            'updated_at' => now(),
        ];

        if ($latest) {
            DB::table('hc_verifier')
                ->where('id', $latest->id)
                ->update($payload);
            return;
        }

        DB::table('hc_verifier')->insert($payload + [
            'himmat_id' => $card->id,
            'created_at' => now(),
        ]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Verifier status updated successfully.',
        'verification_status' => $data['verification_status'],
    ]);
}

private function getPendingTrancheVerifierApprovalCounts(): array
{
    $schoolEmis = $this->currentVerifierSchoolEmis();
    $counts = ['t1' => 0, 't2' => 0, 't3' => 0, 't4' => 0, 't5' => 0];
    if (! $schoolEmis) {
        return $counts;
    }

    foreach (SpedApprovalHistory::activeTranches() as $tranche) {
        $priorTranche = SpedApprovalHistory::priorTranche($tranche);
        $query = DB::table('hc_accounts as a')
            ->join('himmatcards as h', function ($join) {
                $join->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                    ->where('h.sed', 2);
            })
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'a.pwdpinfos_id')
            ->join('sped_topup_approvals as account_approval', function ($join) {
                $join->on('account_approval.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                    ->where('account_approval.stage', 'admin_approved');
            })
            // No current decision, or rejected (resubmit). Never re-queue admin_approved.
            ->whereNotExists(function ($sub) use ($tranche) {
                $sub->select(DB::raw(1))
                    ->from('sped_tranche_approvals as cur')
                    ->whereColumn('cur.pwdpinfos_id', 'a.pwdpinfos_id')
                    ->where('cur.tranche', $tranche)
                    ->whereNotIn('cur.stage', ['verifier_rejected', 'deo_rejected', 'admin_rejected']);
            })
            ->whereNotNull('a.account_no')
            ->where('h.emis_code', $schoolEmis)
            ->where(function ($statusQuery) {
                $statusQuery->whereNull('v.verification_status')
                    ->orWhereNotIn('v.verification_status', array_values($this->verifierStatusMap()));
            });

        if ($priorTranche !== null) {
            $query->whereExists(function ($sub) use ($priorTranche) {
                $sub->select(DB::raw(1))
                    ->from('sped_tranche_approvals as prior_approval')
                    ->whereColumn('prior_approval.pwdpinfos_id', 'a.pwdpinfos_id')
                    ->where('prior_approval.tranche', $priorTranche)
                    ->where('prior_approval.stage', 'admin_approved');
            });
        }

        $counts[$tranche] = $query->count();
    }

    return $counts;
}

public function approvedAccounts()
{
    $emis = DB::table('schools')->where('id', auth()->user()->board)->value('emis_code');

    $rows = DB::table('sped_topup_approvals as ap')
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'ap.pwdpinfos_id')
        ->join('himmatcards as hc', function ($j) {
            $j->on('hc.pwdpinfos_id', '=', 'ap.pwdpinfos_id')->where('hc.sed', 2);
        })
        ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'ap.pwdpinfos_id')
        ->where('hc.emis_code', $emis)
        ->where(function ($statusQuery) {
            $statusQuery->whereNull('v.verification_status')
                ->orWhereNotIn('v.verification_status', array_values($this->verifierStatusMap()));
        })
        ->whereNotNull('ap.verifier_by')
        ->where('ap.stage', '<>', 'verifier_rejected')
        ->select(
            'ap.pwdpinfos_id', 'ap.stage',
            DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''),' ',COALESCE(p.lastname,''))) as student_name"),
            'a.name as account_holder_name', 'a.cnic', 'a.phone', 'a.account_no', 'hc.school',
            DB::raw("DATE_FORMAT(ap.verifier_date,'%d-%m-%Y') as verifier_date")
        )
        ->orderByDesc('ap.updated_at')
        ->get();

   return view('sedverifier.approved_accounts', ['rows' => $rows]);
}
public function accountsOpenedAction(Request $request)
{
    return $this->accountApprovalAction($request);
}

public function trancheApprovalAction(Request $request)
{
    $validated = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'tranche' => 'required|in:t1,t2,t3',
        'action' => 'required|in:approved,rejected',
        'remarks' => 'nullable|string|max:500',
    ]);
    if ($validated['action'] === 'rejected' && ! trim((string) ($validated['remarks'] ?? ''))) {
        return response()->json(['success' => false, 'message' => 'Rejection remarks zaroori hain.'], 422);
    }

    $pwdpinfosId = (int) $validated['pwdpinfos_id'];
    $tranche = $validated['tranche'];
    $emis = $this->currentVerifierSchoolEmis();

    $isOwnOpenedAccount = DB::table('hc_accounts as a')
        ->join('himmatcards as h', function ($join) {
            $join->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')->where('h.sed', 2);
        })
        ->where('a.pwdpinfos_id', $pwdpinfosId)
        ->whereNotNull('a.account_no')
        ->where('h.emis_code', $emis)
        ->exists();

    if (! $isOwnOpenedAccount) {
        return response()->json(['success' => false, 'message' => 'Yeh account aap ke school ka nahi hai ya account open nahi hua.'], 422);
    }

    if (! DB::table('sped_topup_approvals')
        ->where('pwdpinfos_id', $pwdpinfosId)
        ->where('stage', 'admin_approved')
        ->exists()) {
        return response()->json(['success' => false, 'message' => 'Pehle account-opening approval final honi chahiye.'], 422);
    }

    $priorTranche = SpedApprovalHistory::priorTranche($tranche);
    if ($priorTranche !== null) {
        $priorOk = DB::table('sped_tranche_approvals')
            ->where('pwdpinfos_id', $pwdpinfosId)
            ->where('tranche', $priorTranche)
            ->where('stage', 'admin_approved')
            ->exists();
        if (! $priorOk) {
            return response()->json(['success' => false, 'message' => 'Pehle pichli tranche ka final approval complete hona chahiye.'], 422);
        }
    }

    $stage = $validated['action'] === 'approved' ? 'verifier_approved' : 'verifier_rejected';
    try {
        DB::transaction(function () use ($pwdpinfosId, $tranche, $stage, $emis, $validated) {
            $card = DB::table('himmatcards')
                ->where('pwdpinfos_id', $pwdpinfosId)
                ->where('sed', 2)
                ->where('emis_code', $emis)
                ->lockForUpdate()
                ->first();

            if (! $card || (string) $card->emis_code !== (string) $emis) {
                throw new \RuntimeException('This record does not belong to your school.');
            }

            $latestVerifier = DB::table('hc_verifier')
                ->where('pwdpinfos_id', $pwdpinfosId)
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();
            if ($latestVerifier && in_array($latestVerifier->verification_status, array_values($this->verifierStatusMap()), true)) {
                throw new \RuntimeException('The student has verifier status: ' . $latestVerifier->verification_status . '. Further tranche approval is not allowed.');
            }

            $existing = DB::table('sped_tranche_approvals')
                ->where('pwdpinfos_id', $pwdpinfosId)
                ->where('tranche', $tranche)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->stage === 'admin_approved') {
                throw new \RuntimeException('Yeh tranche pehle se admin-approved hai; duplicate approval allowed nahi.');
            }

            // Resubmit only after rejection; never overwrite in-flight approvals.
            if ($existing && ! in_array($existing->stage, ['verifier_rejected', 'deo_rejected', 'admin_rejected'], true)) {
                throw new \RuntimeException('Is tranche ka verifier decision pehle hi submit ho chuka hai.');
            }

            $now = now();
            $approvalData = [
                'stage' => $stage,
                'verifier_by' => auth()->id(),
                'verifier_date' => $now->toDateString(),
                'verifier_remarks' => $validated['remarks'] ?? null,
                'deo_by' => null,
                'deo_date' => null,
                'deo_remarks' => null,
                'admin_by' => null,
                'admin_date' => null,
                'admin_remarks' => null,
                'updated_at' => $now,
            ];

            if ($existing) {
                DB::table('sped_tranche_approvals')
                    ->where('id', $existing->id)
                    ->update($approvalData);
            } else {
                DB::table('sped_tranche_approvals')->insert($approvalData + [
                    'pwdpinfos_id' => $pwdpinfosId,
                    'tranche' => $tranche,
                    'created_at' => $now,
                ]);
            }

            SpedApprovalHistory::log([
                'approval_type' => 'tranche',
                'pwdpinfos_id' => $pwdpinfosId,
                'tranche' => $tranche,
                'emis_code' => $emis,
                'level' => 'verifier',
                'action' => $validated['action'],
                'stage' => $stage,
                'remarks' => $validated['remarks'] ?? null,
            ]);
        });
    } catch (\RuntimeException $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
    }

    return response()->json([
        'success' => true,
        'message' => $validated['action'] === 'approved'
            ? 'Verifier approved; tranche DEO ko bhej di gayi.'
            : 'Tranche rejected.',
        'stage' => $stage,
    ]);
}

    private function getAccountsOpenedCounts()
    {
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $query = DB::table('hc_accounts')
            ->leftJoin('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->whereNotNull('hc_accounts.account_no')
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName);

        return [
            'total' => (clone $query)->count(),
            'self' => (clone $query)
                ->whereRaw("LOWER(TRIM(COALESCE(hc_accounts.beneficiary_status, ''))) = ?", ['self'])
                ->count(),
            'guardian' => (clone $query)
                ->whereRaw("LOWER(TRIM(COALESCE(hc_accounts.beneficiary_status, ''))) = ?", ['guardian'])
                ->count(),
        ];
    }

    private function getPendingCasesCount()
    {
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $count = DB::table('hc_accounts')
            ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->whereIn('hc_accounts.pwdpinfos_id', function ($query) {
                $query->select('pwdpinfos_id')
                    ->from('himmatcards')
                    ->where('sed', '=', '2');
            })
            ->whereIn('hc_accounts.pwdpinfos_id', function ($query) {
                $query->select('pwdpinfos_id')
                    ->from('hcbop_registrations')
                    ->whereNull('soft_del');
            })
            ->whereNull('hc_accounts.account_no')
            ->whereExists(function ($query) use ($schoolName) {
                $query->select(DB::raw(1))
                    ->from('himmatcards')
                    ->whereColumn('himmatcards.pwdpinfos_id', 'hc_accounts.pwdpinfos_id')
                    ->where('himmatcards.sed', '=', '2')
                    ->where('himmatcards.emis_code', '=', $schoolName);
            })
            ->where(function ($statusQuery) {
                $statusQuery->whereNull('v.verification_status')
                    ->orWhereNotIn('v.verification_status', array_values($this->verifierStatusMap()));
            })
            ->count();

        return $count;
    }

    public function studentListsdashboard()
    {
        ini_set('max_execution_time', 900);
        return view('sedverifier.studentLists');
    }

    /**
     * SPED Issues List - Checks sededits table for updates
     */
    public function issues()
   {
    ini_set('max_execution_time', 900);

    $schoolId = auth()->user()->board;
    $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

    $excludedStatuses = array_values($this->verifierStatusMap());

    $verifierLatest = DB::table('hc_verifier as hv')
        ->selectRaw('hv.pwdpinfos_id, hv.verification_status')
        ->whereRaw('hv.id = (select max(id) from hc_verifier where pwdpinfos_id = hv.pwdpinfos_id)');

    $responses = DB::table('pwdpinfos')
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->join('himmatcards as h', function ($join) {
            $join->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')
                 ->where('h.sed', '=', 2);
        })
        ->where('h.emis_code', $schoolName)

        // account_no NULL = show to verifier
        // account_no NOT NULL = do not show to verifier
        ->whereNull('a.account_no')

        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->leftJoinSub($verifierLatest, 'v', 'v.pwdpinfos_id', '=', 'pwdpinfos.id')

        // Exclude the three verification statuses
        ->where(function ($q) use ($excludedStatuses) {
            $q->whereNull('v.verification_status')
              ->orWhereNotIn('v.verification_status', $excludedStatuses);
        })

        // Existing issue conditions remain unchanged
        ->where(function ($q) {
            $q->whereRaw('LENGTH(a.cnic) <> 13')
              ->orWhereRaw('LENGTH(a.phone) <> 11')
              ->orWhere('a.phone', 'LIKE', '%0000000%')
              ->orWhereNull('a.name')
              ->orWhere('a.name', 'LIKE', '%null%')
              ->orWhere('a.name', 'LIKE', '%nill%')
              ->orWhereNull('a.father_spouse_name')
              ->orWhere('a.father_spouse_name', 'LIKE', '%null%')
              ->orWhere('a.father_spouse_name', 'LIKE', '%nill%')
              ->orWhereNull('a.cnic_issuedate')
              ->orWhere('a.cnic_issuedate', '')
              ->orWhere('a.cnic_issuedate', '00-00-0000')
              ->orWhere('a.cnic_issuedate', 'LIKE', '%00%')
              ->orWhereNull('a.dob')
              ->orWhere('a.dob', 'LIKE', '%0000%')
              ->orWhereNull('a.gender')
              ->orWhereRaw("a.address NOT REGEXP '^[a-zA-Z0-9 ,\\/.-]+$'");
        })

        ->whereNotExists(function ($q) {
            $q->select(DB::raw(1))
              ->from('hcbop_responses as r')
              ->whereColumn('r.pwdpinfos_id', 'a.pwdpinfos_id');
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
            DB::raw("COALESCE(v.verification_status, 'Eligible') as verification_status"),
            DB::raw("EXISTS(SELECT 1 FROM sededits se WHERE se.pwdpinfos_id = pwdpinfos.id) as is_updated"),
            DB::raw("(SELECT DATE_FORMAT(MAX(se.updated_at), '%d-%m-%Y') FROM sededits se WHERE se.pwdpinfos_id = pwdpinfos.id) as last_edit_date")
        )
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
            if (empty($row->accountname) || stripos($row->accountname, 'null') !== false || stripos($row->accountname, 'nill') !== false) {
                $issues[] = 'Missing or invalid account name';
            }
            if (empty($row->cnic_issuedate) || $row->cnic_issuedate === '' || $row->cnic_issuedate === '00-00-0000') {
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

        return view('sedverifier.sedissuelist', [
            'responses' => $responses,
            'count'     => $responses->count(),
        ]);
    }

    public function create()
    {
        ini_set('max_execution_time', 900);

        $districts = DB::table('bdistricts')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $tehsils = DB::table('btehsils')
            ->select('id', 'name', 'bdistricts_id')
            ->orderBy('name')
            ->get();

        return view('sedverifier.sedNewStudent', [
            'districts' => $districts,
            'tehsils'   => $tehsils,
        ]);
    }

    /**
     * Check if CNIC exists and has valid PCRDP certificate (AJAX endpoint)
     */
    public function checkCnic(Request $request)
    {
        $cnic = trim($request->input('cnic'));

        // Check if CNIC exists in pwdpinfos
        $existingPwdpinfos = DB::table('pwdpinfos')->where('cnic', '=', $cnic)->first();

        if (!$existingPwdpinfos) {
            return response()->json([
                'exists' => false,
                'can_edit' => false,
                'message' => 'Register the student via DPMIS website and digitize the certificate'
            ]);
        }

        // Check if valid PCRDP certificate exists in assessmentreports
        $assessmentReport = DB::table('assessmentreports')
            ->where('pwdpinfos_id', $existingPwdpinfos->id)
            ->whereNotNull('regn')
            ->whereNotNull('regnum')
            ->where('regdep', 'LIKE', '%disabled%')
            ->first();

        if (!$assessmentReport) {
            return response()->json([
                'exists' => true,
                'can_edit' => false,
                'message' => 'Certificate is not live. First go and digitize the certificate for the student via DPMIS website'
            ]);
        }

        // Check if already edited
        $existingEdit = DB::table('studentsdata')
            ->where('pwdpinfos_id', $existingPwdpinfos->id)
            ->where('action', 'update')
            ->first();

        // Get user data
        $user = DB::table('users')->where('id', $existingPwdpinfos->user_id)->first();

        // Get guardian data if exists
        $guardian = DB::table('guardians')->where('pwdpinfos_id', $existingPwdpinfos->id)->first();

        // Get hc_accounts data
        $hcAccount = DB::table('hc_accounts')->where('pwdpinfos_id', $existingPwdpinfos->id)->first();

        $warningMessage = null;
        if ($existingEdit) {
            $warningMessage = 'Warning: This student has already been edited once. You can edit again, but previous changes will be overwritten.';
        }

        return response()->json([
            'exists' => true,
            'can_edit' => true,
            'has_previous_edit' => $existingEdit ? true : false,
            'warning_message' => $warningMessage,
            'message' => 'Valid PCRDP certificate found. You can edit the information below.',
            'data' => [
                'pwdpinfos_id' => $existingPwdpinfos->id,
                'user_id' => $existingPwdpinfos->user_id,
                'firstname' => $existingPwdpinfos->firstname,
                'lastname' => $existingPwdpinfos->lastname,
                'cnic' => $existingPwdpinfos->cnic,
                'cnicIssuanceDate' => $existingPwdpinfos->cnicIssuanceDate,
                'dob' => $existingPwdpinfos->dob,
                'gender' => $existingPwdpinfos->gender,
                'father_spouse_name' => $existingPwdpinfos->father_spouse_name,
                'phone' => $existingPwdpinfos->phone,
                'district' => $existingPwdpinfos->district,
                'tehsil' => $existingPwdpinfos->tehsil,
                'paddress' => $existingPwdpinfos->paddress,
                'relationship' => $existingPwdpinfos->relationship,
                'beneficiary_status' => $hcAccount->beneficiary_status ?? 'self',
                'guardian' => $guardian ? [
                    'id' => $guardian->id,
                    'firstname' => $guardian->firstname,
                    'lastname' => $guardian->lastname,
                    'cnic' => $guardian->cnic,
                    'cnic_issuedate' => $guardian->cnic_issuedate,
                    'dob' => $guardian->dob,
                    'gender' => $guardian->gender,
                    'phoneno' => $guardian->phoneno,
                    'relation' => $guardian->relation,
                    'father_spouse_name' => $guardian->father_spouse_name,
                    'district' => $guardian->district,
                    'tehsil' => $guardian->tehsil,
                    'address' => $guardian->address,
                ] : null,
            ]
        ]);
    }

    public function store(Request $request)
    {
        ini_set('max_execution_time', 900);

        $cnicToCheck = trim($request->input('pi_cnic'));

        // Check if CNIC exists in pwdpinfos
        $existingPwdpinfos = DB::table('pwdpinfos')->where('cnic', '=', $cnicToCheck)->first();

        if (!$existingPwdpinfos) {
            return redirect()->back()
                ->with('error', 'Register the student via DPMIS website and digitize the certificate')
                ->withInput();
        }

        // Check if valid PCRDP certificate exists
        $assessmentReport = DB::table('assessmentreports')
            ->where('pwdpinfos_id', $existingPwdpinfos->id)
            ->whereNotNull('regn')
            ->whereNotNull('regnum')
            ->where('regdep', 'LIKE', '%disabled%')
            ->first();

        if (!$assessmentReport) {
            return redirect()->back()
                ->with('error', 'Certificate is not live. First go and digitize the certificate for the student via DPMIS website')
                ->withInput();
        }

        // Calculate age from DOB
        $age = null;
        if ($request->filled('pi_dob')) {
            $birthDate = Carbon::parse($request->input('pi_dob'));
            $age = $birthDate->age;
        }

        // Determine if guardian is required
        $beneficiaryStatus = $request->input('beneficiary_status');
        $isMinor = ($age !== null && $age < 18);
        $guardianRequired = ($beneficiaryStatus === 'guardian' || $isMinor);

        // Validation rules
        $validationRules = [
            'pi_firstname'             => 'required|string|max:255',
            'pi_lastname'              => 'required|string|max:255',
            'pi_cnic'                  => 'required|digits:13',
            'pi_gender'                => 'required|string|max:45',
            'pi_cnicIssuanceDate'      => 'required|date',
            'pi_dob'                   => 'required|date',
            'pi_phone'                 => 'required|digits:11',
            'pi_district'              => 'required|integer|exists:bdistricts,id',
            'pi_tehsil'                => 'required|integer|exists:btehsils,id',
            'pi_paddress'              => 'required|string|max:255',
            'beneficiary_status'       => 'required|string|in:self,guardian',
            'relationship'             => 'nullable|string|max:255',
        ];

        // Add guardian validation rules if required
        if ($guardianRequired) {
            $validationRules['guardian_firstname'] = 'required|string|max:255';
            $validationRules['guardian_lastname'] = 'required|string|max:255';
            $validationRules['guardian_cnic'] = 'required|digits:13';
            $validationRules['guardian_gender'] = 'required|string|max:45';
            $validationRules['guardian_phone'] = 'required|digits:11';
            $validationRules['guardian_relation'] = 'required|string|max:255';
            $validationRules['guardian_father_spouse_name'] = 'required|string|max:255';
            $validationRules['guardian_cnic_issuedate'] = 'required|date';
            $validationRules['guardian_dob'] = 'required|date';
            $validationRules['guardian_district'] = 'required|integer|exists:bdistricts,id';
            $validationRules['guardian_tehsil'] = 'required|integer|exists:btehsils,id';
            $validationRules['guardian_address'] = 'required|string|max:255';
        } else {
            $validationRules['guardian_firstname'] = 'nullable|string|max:255';
            $validationRules['guardian_lastname'] = 'nullable|string|max:255';
            $validationRules['guardian_cnic'] = 'nullable|digits:13';
            $validationRules['guardian_gender'] = 'nullable|string|max:45';
            $validationRules['guardian_phone'] = 'nullable|digits:11';
            $validationRules['guardian_relation'] = 'nullable|string|max:255';
            $validationRules['guardian_father_spouse_name'] = 'nullable|string|max:255';
            $validationRules['guardian_cnic_issuedate'] = 'nullable|date';
            $validationRules['guardian_dob'] = 'nullable|date';
            $validationRules['guardian_district'] = 'nullable|integer|exists:bdistricts,id';
            $validationRules['guardian_tehsil'] = 'nullable|integer|exists:btehsils,id';
            $validationRules['guardian_address'] = 'nullable|string|max:255';
        }

        $validationRules['guardian_beneficiary_status'] = 'nullable|integer|in:0,1';

        $request->validate($validationRules);

        // Format CNIC issuance date
        $cnicIssueDate = null;
        if ($request->filled('pi_cnicIssuanceDate')) {
            try {
                $cnicIssueDate = Carbon::parse($request->input('pi_cnicIssuanceDate'))->format('d-m-Y');
            } catch (\Exception $exception) {
                $cnicIssueDate = $request->input('pi_cnicIssuanceDate');
            }
        }

        // Get old data for tracking
        $pwdpinfosId = $existingPwdpinfos->id;
        $userId = $existingPwdpinfos->user_id;

        $oldPwdpinfosData = DB::table('pwdpinfos')->where('id', $pwdpinfosId)->first();
        $oldUserData = DB::table('users')->where('id', $userId)->first();
        $oldGuardianData = DB::table('guardians')->where('pwdpinfos_id', $pwdpinfosId)->first();
        $oldHcAccountData = DB::table('hc_accounts')->where('pwdpinfos_id', $pwdpinfosId)->first();
        $oldHimmatcardData = DB::table('himmatcards')->where('pwdpinfos_id', $pwdpinfosId)->first();

        // Prepare new data
        $newData = [
            'pwdpinfos' => [
                'firstname' => trim($request->input('pi_firstname')),
                'lastname' => trim($request->input('pi_lastname')),
                'cnic' => trim($request->input('pi_cnic')),
                'cnicIssuanceDate' => $cnicIssueDate,
                'dob' => $request->input('pi_dob'),
                'gender' => $request->input('pi_gender'),
                'father_spouse_name' => $request->input('pi_father_spouse_name'),
                'phone' => preg_replace('/\D/', '', $request->input('pi_phone')),
                'district' => $request->input('pi_district'),
                'tehsil' => $request->input('pi_tehsil'),
                'paddress' => $request->input('pi_paddress'),
                'relationship' => $request->input('relationship'),
            ],
            'users' => [
                'name' => trim($request->input('pi_firstname') . ' ' . $request->input('pi_lastname')),
                'cnic' => trim($request->input('pi_cnic')),
                'phoneno' => preg_replace('/\D/', '', $request->input('pi_phone')),
            ],
            'hc_accounts' => [
                'beneficiary_status' => $request->input('beneficiary_status'),
                'name' => trim($request->input('pi_firstname') . ' ' . $request->input('pi_lastname')),
                'cnic' => trim($request->input('pi_cnic')),
                'phone' => preg_replace('/\D/', '', $request->input('pi_phone')),
                'cnic_issuedate' => $cnicIssueDate,
                'dob' => $request->input('pi_dob'),
                'gender' => $request->input('pi_gender'),
                'father_spouse_name' => $request->input('pi_father_spouse_name'),
                'address' => $request->input('pi_paddress'),
                'district' => $request->input('pi_district'),
                'tehsil' => $request->input('pi_tehsil'),
            ],
        ];

        // Add guardian data if provided
        if ($guardianRequired && $request->filled('guardian_firstname')) {
            $guardianCnicIssueDate = null;
            if ($request->filled('guardian_cnic_issuedate')) {
                try {
                    $guardianCnicIssueDate = Carbon::parse($request->input('guardian_cnic_issuedate'))->format('d-m-Y');
                } catch (\Exception $exception) {
                    $guardianCnicIssueDate = $request->input('guardian_cnic_issuedate');
                }
            }

            $newData['guardians'] = [
                'cnic' => trim($request->input('guardian_cnic')),
                'firstname' => trim($request->input('guardian_firstname')),
                'lastname' => trim($request->input('guardian_lastname')),
                'gender' => $request->input('guardian_gender'),
                'phoneno' => preg_replace('/\D/', '', $request->input('guardian_phone')),
                'relation' => $request->input('guardian_relation'),
                'cnic_issuedate' => $guardianCnicIssueDate,
                'father_spouse_name' => $request->input('guardian_father_spouse_name'),
                'dob' => $request->input('guardian_dob'),
                'district' => $request->input('guardian_district'),
                'tehsil' => $request->input('guardian_tehsil'),
                'address' => $request->input('guardian_address'),
                'beneficiary_status' => $request->input('guardian_beneficiary_status', 1),
            ];
        }

        // Check if already edited before
        $existingEdit = DB::table('studentsdata')
            ->where('pwdpinfos_id', $pwdpinfosId)
            ->where('action', 'update')
            ->orderBy('id', 'desc')
            ->first();

        // Store in studentsdata table
        $trackData = [
            'pwdpinfos_id' => $pwdpinfosId,
            'user_id' => $userId,
            'cnic' => $request->input('pi_cnic'),
            'action' => 'update',
            'old_data' => json_encode([
                'pwdpinfos' => $oldPwdpinfosData,
                'users' => $oldUserData,
                'guardians' => $oldGuardianData,
                'hc_accounts' => $oldHcAccountData,
                'himmatcards' => $oldHimmatcardData,
            ]),
            'new_data' => json_encode($newData),
            'updated_by' => auth()->id(),
            'verifier_id' => auth()->id(),
            'institute' => $oldHimmatcardData->school ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::table('studentsdata')->insert($trackData);

        $message = 'Student information has been submitted for DD approval successfully.';
        if ($existingEdit) {
            $message = 'Student information has been updated and submitted for DD approval. Previous changes will be overwritten.';
        }

        return redirect()->route('sed.verifier.dashboard')
            ->with('message', $message);
    }

    /**
     * BOP Issues List - Checks sededits table for updates
     */
    public function bopIssues()
    {
        ini_set('max_execution_time', 900);
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $excludedStatuses = array_values($this->verifierStatusMap());

        $excludedMessages = [
            'transaction id already exist',
            'Agent data not found.',
            'Verification Service is down',
            'Account can not be opened at this time. Please retry.',
            'Service down. Please try again later!',
            'User data already exist',
            'SPED-Guardian Case Account No Populated',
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
            ->groupByRaw('CAST(pwdpinfos_id AS UNSIGNED)');

        $edited = DB::table('sededits')
            ->selectRaw('pwdpinfos_id, 1 as is_updated')
            ->groupBy('pwdpinfos_id');

        $verifierLatest = DB::table('hc_verifier as hv')
            ->selectRaw('hv.pwdpinfos_id, hv.verification_status')
            ->whereRaw('hv.id = (select max(id) from hc_verifier where pwdpinfos_id = hv.pwdpinfos_id)');

        $sedCards = DB::table('himmatcards')
            ->selectRaw('CAST(pwdpinfos_id AS UNSIGNED) as pwd_id')
            ->where('sed', 2)
            ->groupByRaw('CAST(pwdpinfos_id AS UNSIGNED)');

        $responses = DB::table('pwdpinfos as p')
            ->joinSub($sedCards, 'sc', 'sc.pwd_id', '=', 'p.id')
            ->joinSub($bopAgg, 'ba', 'ba.pwd_id', '=', 'p.id')
            ->leftJoin('hc_accounts as a', 'a.pwdpinfos_id', '=', 'p.id')
            ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
            ->leftJoin('himmatcards as h', function ($join) {
                $join->on('h.pwdpinfos_id', '=', 'p.id')
                    ->where('h.sed', '=', 2);
            })
            ->leftJoinSub($edited, 'ed', 'ed.pwdpinfos_id', '=', 'p.id')
            ->leftJoinSub($verifierLatest, 'v', 'v.pwdpinfos_id', '=', 'p.id')
            // Updated verification status filter - EXCLUDES the three statuses
            ->where(function ($q) use ($excludedStatuses) {
                $q->whereNull('v.verification_status')
                    ->orWhereNotIn('v.verification_status', $excludedStatuses);
            })
            ->where('h.emis_code', $schoolName)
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
                DB::raw("COALESCE(v.verification_status, 'Eligible') as verification_status"),
                DB::raw("(SELECT DATE_FORMAT(MAX(se.updated_at), '%d-%m-%Y') FROM sededits se WHERE se.pwdpinfos_id = p.id) as last_edit_date")
            )
            ->groupBy(
                'p.id',
                'p.firstname',
                'p.lastname',
                'p.cnic',
                'd.name',
                't.name',
                'h.school',
                'ba.bop_messages',
                'ba.failure_count',
                'ed.is_updated',
                'a.beneficiary_status',
                'v.verification_status'
            )
            ->orderBy('p.id')
            ->get();

        return view('sedverifier.bopissueslist', [
            'responses' => $responses,
            'count'     => $responses->count(),
        ]);
    }

    public function edit($pwdpinfos_id)
    {
        ini_set('max_execution_time', 900);
        $account = DB::table('hc_accounts')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->first();

        if (! $account) {
            return redirect()->route('sed.verifier.issues')
                ->with('message', 'HC account not found for the selected record.');
        }

        $personalInfo = DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->first();

        $disabilityName = '—';
        $docform = DB::table('docforms')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->orderBy('id', 'desc')
            ->first();

        if ($docform && !empty($docform->typeofd)) {
            $typeId = (int) $docform->typeofd;
            if ($typeId > 0) {
                $disabilityName = DB::table('types')
                    ->where('id', $typeId)
                    ->value('name') ?? '—';
            }
        }

        $districts = DB::table('bdistricts')->select('id', 'name')->orderBy('name')->get();

        $tehsils = collect();
        if ($account->district) {
            $tehsils = DB::table('btehsils')
                ->where('bdistricts_id', $account->district)
                ->select('id', 'name')->orderBy('name')->get();
        }

        $piTehsils = collect();
        if ($personalInfo && $personalInfo->district) {
            $piTehsils = DB::table('btehsils')
                ->where('bdistricts_id', $personalInfo->district)
                ->select('id', 'name')->orderBy('name')->get();
        }

        $guardians      = collect();
        $linkedChildren = collect();
        $guardianRecord = null;

        if ($account->beneficiary_status === 'guardian') {
            $guardianRecord = DB::table('guardians')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->first();

            if ($guardianRecord) {
                $guardianCnic = $guardianRecord->cnic;
                $allGuardianRows = DB::table('guardians')
                    ->where('cnic', $guardianCnic)
                    ->get();

                foreach ($allGuardianRows as $g) {
                    $g->district_name = $g->district
                        ? (DB::table('bdistricts')->where('id', $g->district)->value('name') ?? 'N/A')
                        : 'N/A';
                    $g->tehsil_name = $g->tehsil
                        ? (DB::table('btehsils')->where('id', $g->tehsil)->value('name') ?? 'N/A')
                        : 'N/A';
                }

                $guardians = $allGuardianRows->where('pwdpinfos_id', $pwdpinfos_id)->values();
                $allChildPwdIds = $allGuardianRows->pluck('pwdpinfos_id')->unique()->values();

                $linkedChildren = DB::table('pwdpinfos as p')
                    ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'p.id')
                    ->leftJoin('himmatcards as h', 'h.pwdpinfos_id', '=', 'p.id')
                    ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
                    ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
                    ->whereIn('p.id', $allChildPwdIds)
                    ->select(
                        'p.id as pwdpinfos_id',
                        DB::raw("CONCAT(p.firstname, ' ', p.lastname) as fullname"),
                        'p.cnic as child_cnic',
                        'p.dob',
                        'p.gender as child_gender',
                        'a.beneficiary_status',
                        'a.phone',
                        'h.school',
                        DB::raw("COALESCE(d.name, 'N/A') as district"),
                        DB::raw("COALESCE(t.name, 'N/A') as tehsil"),
                        DB::raw("TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) as age")
                    )
                    ->orderBy('p.id')
                    ->get();
            }
        }

        $history = DB::table('studentsdata')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $verifierRecord = DB::table('hc_verifier')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->orderBy('id', 'desc')
            ->first();

        $existingVerificationStatus = $verifierRecord->verification_status ?? null;

        return view('sedverifier.sedEdit', [
            'account'                    => $account,
            'personalInfo'               => $personalInfo,
            'disabilityName'             => $disabilityName,
            'guardians'                  => $guardians,
            'linkedChildren'             => $linkedChildren,
            'guardianRecord'             => $guardianRecord,
            'history'                    => $history,
            'districts'                  => $districts,
            'tehsils'                    => $tehsils,
            'piTehsils'                  => $piTehsils,
            'existingVerificationStatus' => $existingVerificationStatus,
        ]);
    }

    /**
     * Update SPED record - handles hc_accounts, pwdpinfos, guardians, and hc_verifier
     */
    public function update(Request $request, $pwdpinfos_id)
    {
        ini_set('max_execution_time', 900);

        $request->validate([
            'name'               => 'required|string|max:255',
            'cnic'               => 'required|string|max:15',
            'gender'             => 'required|string',
            'cnic_issuedate'     => 'required|date',
            'phone'              => 'nullable|digits:11',
            'beneficiary_status' => 'nullable|string|in:self,guardian',
            'eligibility'          => 'nullable|string|in:not_eligible',
            'verification_status'  => 'nullable|string|in:Not in my school,Itself not eligible,Died,Passout',
            'verifier_latitude'    => 'nullable|numeric|between:-90,90',
            'verifier_longitude'   => 'nullable|numeric|between:-180,180',
        ]);

        $this->validatePhoneConditionalUniqueness($request, $pwdpinfos_id);

        $account = DB::table('hc_accounts')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->first();

        if (! $account) {
            return redirect()->route('sed.verifier.issues')
                ->with('message', 'HC account not found.');
        }

        $pwdpinfos = DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->first();
        $user = DB::table('users')->where('id', $pwdpinfos->user_id)->first();

        $original = (array) $account;
        $input    = $request->except([
            '_token',
            'pi_unlocked',
            'pi_firstname',
            'pi_lastname',
            'pi_cnic',
            'pi_cnicIssuanceDate',
            'pi_dob',
            'pi_gender',
            'pi_father_spouse_name',
            'pi_phone',
            'pi_district',
            'pi_tehsil',
            'pi_paddress',
            'eligibility',
            'verification_status',
        ]);

        if (isset($input['cnic_issuedate']) && !empty($input['cnic_issuedate'])) {
            try {
                $input['cnic_issuedate'] = \Carbon\Carbon::parse($input['cnic_issuedate'])->format('d-m-Y');
            } catch (\Exception $e) {
            }
        }

        $hiddenFields = [
            'id',
            'pwdpinfos_id',
            'created_at',
            'updated_at',
            'registrations_id',
            'registration_id',
            'registeration_id',
            'sed',
            'SED',
            'segment_id',
            'segment_name',
            'directorverification',
            'int_flag',
            'campofficer_id',
            'soft_del',
            'batch_no',
            'account_no',
            'account_status',
            'cardstatus',
            'adate',
            'retrieval_ref_no',
            'data_ex_check',
            'apicheck',
            'trans_issues',
            'trans_send',
            'guardian_update',
            'card_no',
            'bvs',
            'remarks',
            'bvs_status',
            'updated_bvs_status',
            'camp_date',
            'camp_photo',
            'cash_from',
            'updated_by',
        ];

        $hasChanges = false;
        $updates = [];

        foreach ($input as $field => $value) {
            if ($field === 'guardians') continue;
            if (in_array($field, $hiddenFields)) continue;
            if (array_key_exists($field, $original) && $original[$field] != $value) {
                $updates[$field] = $value;
                $hasChanges = true;
                DB::table('sededits')->insert([
                    'pwdpinfos_id'    => $pwdpinfos_id,
                    'fieldname'       => $field,
                    'changein_fields' => ($original[$field] ?? 'null') . ' => ' . ($value ?? 'null'),
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }

        if (! empty($updates)) {
            $updates['updated_at'] = now();
            DB::table('hc_accounts')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->update($updates);
        }

        if ($request->input('pi_unlocked') == '1') {
            $personalInfo = DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->first();

            if ($personalInfo) {
                $piOriginal = (array) $personalInfo;

                $piAllowedFields = [
                    'firstname',
                    'lastname',
                    'father_spouse_name',
                    'gender',
                    'cnic',
                    'cnicIssuanceDate',
                    'dob',
                    'phone',
                    'district',
                    'tehsil',
                    'paddress',
                ];

                $piUpdates = [];

                foreach ($piAllowedFields as $piField) {
                    $inputKey = 'pi_' . $piField;
                    if (! $request->has($inputKey)) continue;

                    $newVal = $request->input($inputKey);

                    if ($piField === 'dob' && !empty($newVal)) {
                        try {
                            $newVal = \Carbon\Carbon::parse($newVal)->format('Y-m-d');
                        } catch (\Exception $e) {
                        }
                    }

                    if ($piField === 'cnicIssuanceDate' && !empty($newVal)) {
                        try {
                            $newVal = \Carbon\Carbon::parse($newVal)->format('d-m-Y');
                        } catch (\Exception $e) {
                        }
                    }

                    $oldVal = $piOriginal[$piField] ?? null;

                    if ($oldVal != $newVal) {
                        $piUpdates[$piField] = $newVal;
                        $hasChanges = true;
                        DB::table('sededits')->insert([
                            'pwdpinfos_id'    => $pwdpinfos_id,
                            'fieldname'       => 'pi_' . $piField,
                            'changein_fields' => ($oldVal ?? 'null') . ' => ' . ($newVal ?? 'null'),
                            'created_at'      => now(),
                            'updated_at'      => now(),
                        ]);
                    }
                }

                if (! empty($piUpdates)) {
                    $piUpdates['updated_at'] = now();
                    DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->update($piUpdates);
                    if (array_key_exists('cnic', $piUpdates)) {
                        app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfos_id, (string) $piUpdates['cnic']);
                    }
                }
            }
        }

        if ($account->beneficiary_status === 'guardian') {
            $guardiansInput = $request->input('guardians', []);

            foreach ($guardiansInput as $gId => $gData) {
                $origG = DB::table('guardians')->where('id', $gId)->first();
                if (empty($origG)) continue;

                $origGArr     = (array) $origG;
                $guardianCnic = $origG->cnic;

                if (isset($gData['cnic_issuedate']) && !empty($gData['cnic_issuedate'])) {
                    try {
                        $gData['cnic_issuedate'] = \Carbon\Carbon::parse($gData['cnic_issuedate'])->format('d-m-Y');
                    } catch (\Exception $e) {
                    }
                }

                $gUpdates = [];
                foreach ($gData as $gf => $gv) {
                    if (in_array($gf, ['id', 'pwdpinfos_id', 'created_at', 'updated_at', 'district_name', 'tehsil_name'])) continue;
                    if (array_key_exists($gf, $origGArr) && $origGArr[$gf] != $gv) {
                        $gUpdates[$gf] = $gv;
                    }
                }

                if (empty($gUpdates)) continue;

                $hasChanges = true;
                $gUpdates['updated_at'] = now();
                DB::table('guardians')->where('id', $gId)->update($gUpdates);

                foreach ($gUpdates as $gf => $gv) {
                    if ($gf === 'updated_at') continue;
                    DB::table('sededits')->insert([
                        'pwdpinfos_id'    => $pwdpinfos_id,
                        'fieldname'       => 'guardian_' . $gf,
                        'changein_fields' => ($origGArr[$gf] ?? 'null') . ' => ' . ($gv ?? 'null'),
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }

                if (!empty($guardianCnic)) {
                    $siblingGuardians = DB::table('guardians')
                        ->where('cnic', $guardianCnic)
                        ->where('id', '<>', $gId)
                        ->get();

                    foreach ($siblingGuardians as $sibling) {
                        $siblingArr = (array) $sibling;
                        DB::table('guardians')
                            ->where('id', $sibling->id)
                            ->update($gUpdates);

                        foreach ($gUpdates as $gf => $gv) {
                            if ($gf === 'updated_at') continue;
                            DB::table('sededits')->insert([
                                'pwdpinfos_id'    => $sibling->pwdpinfos_id,
                                'fieldname'       => 'guardian_' . $gf,
                                'changein_fields' => ($siblingArr[$gf] ?? 'null') . ' => ' . ($gv ?? 'null') . ' [auto-propagated]',
                                'created_at'      => now(),
                                'updated_at'      => now(),
                            ]);
                        }
                    }
                }
            }
        }

        $eligibility         = $request->input('eligibility');
        $verificationStatus  = $request->input('verification_status');
        $verifierLat         = $request->input('verifier_latitude')  ?: null;
        $verifierLng         = $request->input('verifier_longitude') ?: null;

        if ($eligibility === 'not_eligible' && !empty($verificationStatus)) {
            $himmatCard = DB::table('himmatcards')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->orderByDesc('id')
                ->first(['district', 'tehsil']);
            $existingVerifier = DB::table('hc_verifier')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->orderBy('id', 'desc')
                ->first();

            $hcVerifierPayload = [
                'verifier_id'         => auth()->id(),
                'pwdpinfos_id'        => $pwdpinfos_id,
                'verification_status' => $verificationStatus,
                'district'            => $himmatCard->district ?? null,
                'tehsil'              => $himmatCard->tehsil ?? null,
                'board'               => $user->board ?? null,
                'cnic_issuedate'      => $account->cnic_issuedate ?? null,
                'latitude'            => $verifierLat,
                'longitude'           => $verifierLng,
                'verified_date'       => now()->format('Y-m-d'),
                'status_remarks'      => 'SPED Case',
                'updated_at'          => now(),
            ];

            if ($existingVerifier) {
                DB::table('hc_verifier')
                    ->where('id', $existingVerifier->id)
                    ->update($hcVerifierPayload);
            } else {
                $hcVerifierPayload['himmat_id'] = DB::table('himmatcards')
                    ->where('pwdpinfos_id', $pwdpinfos_id)
                    ->where('sed', 2)
                    ->orderBy('id', 'desc')
                    ->value('id');

                $hcVerifierPayload['created_at'] = now();

                DB::table('hc_verifier')->insert($hcVerifierPayload);
            }
        }

        return redirect()->route('sed.verifier.edit', $pwdpinfos_id)
            ->with('message', 'Changes saved successfully.');
    }

    private function validatePhoneConditionalUniqueness(Request $request, $pwdpinfos_id)
    {
        $phone = preg_replace('/\D/', '', trim($request->input('phone', '')));
        if ($phone === '') {
            return;
        }

        $newCnic   = trim($request->input('cnic', ''));
        $newStatus = $request->input('beneficiary_status');

        if (empty($newStatus) || empty($newCnic)) {
            $current = DB::table('hc_accounts')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->first(['beneficiary_status', 'cnic']);

            if ($current) {
                if (empty($newStatus)) $newStatus = $current->beneficiary_status;
                if (empty($newCnic))   $newCnic   = $current->cnic;
            }
        }

        $duplicates = DB::table('hc_accounts')
            ->where('phone', $phone)
            ->where('pwdpinfos_id', '<>', $pwdpinfos_id)
            ->get(['beneficiary_status', 'cnic']);

        if ($duplicates->isEmpty()) {
            return;
        }

        $allMatchSameGuardian = $duplicates->every(function ($row) use ($newStatus, $newCnic) {
            return $newStatus === 'guardian'
                && $row->beneficiary_status === 'guardian'
                && $row->cnic === $newCnic;
        });

        if (! $allMatchSameGuardian) {
            throw ValidationException::withMessages([
                'phone' => ['Phone number is already used by a different guardian or beneficiary.'],
            ]);
        }
    }

    /**
     * Display list of all students
     */
    public function studentLists()
    {
        $students = DB::table('pwdpinfos')
            ->leftJoin('himmatcards as h', 'h.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('bdistricts', 'h.district', '=', 'bdistricts.id')
            ->leftJoin('btehsils', 'h.tehsil', '=', 'btehsils.id')
            ->select(
                'pwdpinfos.id',
                'pwdpinfos.cnic',
                'pwdpinfos.firstname',
                'pwdpinfos.lastname',
                'pwdpinfos.phone',
                'pwdpinfos.gender',
                'bdistricts.name as district_name',
                'btehsils.name as tehsil_name'
            )
            ->orderBy('pwdpinfos.created_at', 'desc')
            ->get();

        $totalStudents = $students->count();
        $maleCount = $students->where('gender', 'Male')->count();
        $femaleCount = $students->where('gender', 'Female')->count();
        $districtCount = $students->unique('district_name')->count();

        return view('sedverifier.student_lists', [
            'students' => $students,
            'totalStudents' => $totalStudents,
            'maleCount' => $maleCount,
            'femaleCount' => $femaleCount,
            'districtCount' => $districtCount
        ]);
    }

    /**
     * Display list of students with opened accounts
     */
    public function accountsOpened()
{
        $schoolName = $this->currentVerifierSchoolEmis();
        if (! $schoolName) {
            $board = auth()->user()->board ?? '(empty)';
            return redirect()
                ->route('sed.verifier.dashboard')
                ->with('error', 'Verifier school assign nahi hai. users.board = schools.id hona chahiye (abhi board=' . $board . '). Local test ke liye .env mein SED_VERIFIER_EMIS=03010103 set kar sakte ho.');
        }
        $trancheFilter = request()->query('tranche');
        if ($trancheFilter !== null && ! in_array($trancheFilter, SpedApprovalHistory::activeTranches(), true)) {
            abort(404);
        }

        $accounts = DB::table('hc_accounts')
        ->leftJoin('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoin('schools', 'schools.emis_code', '=', 'himmatcards.emis_code')
        ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoin('bdistricts', 'himmatcards.district', '=', 'bdistricts.id')
        ->leftJoin('btehsils', 'himmatcards.tehsil', '=', 'btehsils.id')
        ->leftJoin('sped_topup_approvals as ap', 'ap.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoinSub($this->latestVerifierStatuses(), 'v', 'v.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoin('sped_tranche_approvals as t1', function ($join) {
            $join->on('t1.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
                ->where('t1.tranche', 't1');
        })
        ->whereNotNull('hc_accounts.account_no')
        ->where('himmatcards.sed', '=', '2')
        ->where('himmatcards.emis_code', '=', $schoolName)
        // Account-opening list: already admin-approved accounts are not re-queued.
        ->when(! $trancheFilter, function ($query) {
            $query->where(function ($q) {
                $q->whereNull('ap.stage')
                    ->orWhere('ap.stage', '<>', 'admin_approved');
            });
        })
        ->when($trancheFilter, function ($query) use ($trancheFilter) {
            $query->where('ap.stage', 'admin_approved');

            // Exclude in-flight / final decisions; allow rejected for resubmit.
            $query->whereNotExists(function ($subquery) use ($trancheFilter) {
                $subquery->select(DB::raw(1))
                    ->from('sped_tranche_approvals as current_tranche')
                    ->whereColumn('current_tranche.pwdpinfos_id', 'hc_accounts.pwdpinfos_id')
                    ->where('current_tranche.tranche', $trancheFilter)
                    ->whereNotIn('current_tranche.stage', [
                        'verifier_rejected', 'deo_rejected', 'admin_rejected',
                    ]);
            });

            $priorTranche = SpedApprovalHistory::priorTranche($trancheFilter);
            if ($priorTranche !== null) {
                $query->whereExists(function ($subquery) use ($priorTranche) {
                    $subquery->select(DB::raw(1))
                        ->from('sped_tranche_approvals as prior_tranche')
                        ->whereColumn('prior_tranche.pwdpinfos_id', 'hc_accounts.pwdpinfos_id')
                        ->where('prior_tranche.tranche', $priorTranche)
                        ->where('prior_tranche.stage', 'admin_approved');
                });
            }
        })
        ->select(
            'hc_accounts.id',
            'hc_accounts.pwdpinfos_id',
            'schools.school_name',
            'pwdpinfos.firstname as student_firstname',
            'pwdpinfos.lastname as student_lastname',
            'pwdpinfos.cnic as student_cnic',
            'hc_accounts.name as account_holder_name',
            'hc_accounts.cnic as account_holder_cnic',
            'hc_accounts.phone',
            'hc_accounts.address',
            'hc_accounts.beneficiary_status',
            'hc_accounts.card_received',
            'hc_accounts.card_received_date',
            'hc_accounts.card_received_by',
            DB::raw("COALESCE(v.verification_status, '') as verification_status"),
            DB::raw('COALESCE(ap.stage, t1.stage) as approval_status'),
            DB::raw("DATE_FORMAT(COALESCE(ap.verifier_date, t1.verifier_date), '%d-%m-%Y') as approval_date"),
            DB::raw("COALESCE(bdistricts.name, 'N/A') as district"),
            DB::raw("COALESCE(btehsils.name, 'N/A') as tehsil")
        )
        ->orderBy('pwdpinfos.id')
        ->get();

    $trancheApprovals = DB::table('sped_tranche_approvals')
        ->whereIn('pwdpinfos_id', $accounts->pluck('pwdpinfos_id')->filter()->unique())
        ->get(['pwdpinfos_id', 'tranche', 'stage', 'verifier_by', 'deo_by'])
        ->groupBy('pwdpinfos_id');

    $accounts->transform(function ($account) use ($trancheApprovals) {
        $approvals = $trancheApprovals[$account->pwdpinfos_id] ?? collect();
        $account->tranche_approvals = $approvals->pluck('stage', 'tranche');
        $account->tranche_verifier_by = $approvals->pluck('verifier_by', 'tranche');
        $account->tranche_deo_by = $approvals->pluck('deo_by', 'tranche');
        return $account;
    });

    $totalAccounts = $accounts->count();
    $selfCount = $accounts->filter(function ($account) {
        return strtolower(trim((string) $account->beneficiary_status)) === 'self';
    })->count();
    $guardianCount = $accounts->filter(function ($account) {
        return strtolower(trim((string) $account->beneficiary_status)) === 'guardian';
    })->count();
    $otherBeneficiaryCount = max(0, $totalAccounts - $selfCount - $guardianCount);
    $schoolCount = $accounts->unique('school_name')->count();
    $approvalStats = [
        'waiting' => 0,
        'verifier_approved' => 0,
        'verifier_rejected' => 0,
        'deo_approved' => 0,
        'deo_rejected' => 0,
        'admin_approved' => 0,
        'admin_rejected' => 0,
        'other' => 0,
    ];

    foreach ($accounts as $account) {
        $stage = $account->approval_status;
        if ($stage === null || $stage === '') {
            $approvalStats['waiting']++;
        } elseif (array_key_exists($stage, $approvalStats)) {
            $approvalStats[$stage]++;
        } elseif ($stage === 'approved') {
            $approvalStats['admin_approved']++;
        } elseif ($stage === 'rejected') {
            $approvalStats['admin_rejected']++;
        } else {
            $approvalStats['other']++;
        }
    }

    return view('sedverifier.studentsaccount', [
        'accounts' => $accounts,
        'trancheFilter' => $trancheFilter,
        'totalAccounts' => $totalAccounts,
        'selfCount' => $selfCount,
        'guardianCount' => $guardianCount,
        'otherBeneficiaryCount' => $otherBeneficiaryCount,
        'approvalStats' => $approvalStats,
        'schoolCount' => $schoolCount
    ]);
}

    /**
     * Update card received status
     */
    public function updateCardReceived(Request $request)
    {
        try {
            $validated = $request->validate([
                'account_id' => 'required|integer|exists:hc_accounts,id',
                'card_received' => 'required|in:yes,no',
            ]);

            $updated = DB::table('hc_accounts')
                ->where('id', $validated['account_id'])
                ->update([
                    'card_received' => $validated['card_received'],
                    'card_received_date' => now(),
                    'card_received_by' => auth()->id(),
                    'updated_at' => now(),
                ]);

            if (! $updated) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account not found or no changes were made.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Card status updated successfully',
                'status' => $validated['card_received'],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . collect($e->errors())->flatten()->first(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating card status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display list of pending cases (registered with BOP but no account number)
     */
    public function pendingCases()
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $excludedStatuses = ['Not in my school', 'Itself not eligible', 'Died', 'Passout'];

        $pendingCases = DB::table('hc_accounts')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('bdistricts', 'himmatcards.district', '=', 'bdistricts.id')
            ->leftJoin('btehsils', 'himmatcards.tehsil', '=', 'btehsils.id')
            ->leftJoin('schools', 'schools.emis_code', '=', 'himmatcards.emis_code')
            ->leftJoin('hc_verifier as hv', function ($join) {
                $join->on('hv.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
                    ->whereRaw('hv.id = (select max(id) from hc_verifier where pwdpinfos_id = hv.pwdpinfos_id)');
            })
            ->whereIn('hc_accounts.pwdpinfos_id', function ($query) {
                $query->select('pwdpinfos_id')
                    ->from('himmatcards')
                    ->where('sed', '=', '2');
            })
            ->whereIn('hc_accounts.pwdpinfos_id', function ($query) {
                $query->select('pwdpinfos_id')
                    ->from('hcbop_registrations')
                    ->whereNull('soft_del');
            })
            ->whereNull('hc_accounts.account_no')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->where(function ($q) use ($excludedStatuses) {
                $q->whereNull('hv.verification_status')
                    ->orWhereNotIn('hv.verification_status', $excludedStatuses);
            })
            ->select(
                'hc_accounts.name',
                'hc_accounts.cnic',
                'hc_accounts.phone',
                'hc_accounts.beneficiary_status',
                'hc_accounts.father_spouse_name',
                DB::raw("COALESCE(bdistricts.name, 'N/A') as district"),
                DB::raw("COALESCE(btehsils.name, 'N/A') as tehsil"),
                'schools.school_name'
            )
            ->orderBy('hc_accounts.id', 'desc')
            ->get();

        $totalPending = $pendingCases->count();
        $pendingSelf = $pendingCases->where('beneficiary_status', 'self')->count();
        $pendingGuardian = $pendingCases->where('beneficiary_status', 'guardian')->count();
        $distinctSchools = $pendingCases->unique('school_name')->count();

        return view('sedverifier.pendingstudents', [
            'pendingCases' => $pendingCases,
            'totalPending' => $totalPending,
            'pendingSelf' => $pendingSelf,
            'pendingGuardian' => $pendingGuardian,
            'distinctSchools' => $distinctSchools
        ]);
    }


    /**
     * SPED beneficiaries with opened accounts who received debit transactions without card distribution.
     */
    public function transactionsWithoutCard()
    {
        ini_set('max_execution_time', 900);

        $records = $this->transactionsWithoutCardQuery()->get();

        $totalCount = $records->count();
        $selfCount = $records->where('beneficiary_status', 'self')->count();
        $guardianCount = $records->where('beneficiary_status', 'guardian')->count();
        $schoolCount = $records->unique('school_name')->count();

        return view('sedverifier.transactions_without_card', [
            'records' => $records,
            'totalCount' => $totalCount,
            'selfCount' => $selfCount,
            'guardianCount' => $guardianCount,
            'schoolCount' => $schoolCount,
        ]);
    }

    /**
     * Save card/BVS details for SPED transactions-without-card cases.
     */
    public function saveTransactionWithoutCardDetails(Request $request)
    {
        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'required|nullable',
            'remarks' => 'nullable|string',
            'account_no' => 'required|string',
            'cash_from' => 'required|in:within_camp,outside_camp,pwd_died',
            'pwdpinfos_id' => 'required|integer',
        ]);

        $verifierId = auth()->user()->id;
        $schoolId = auth()->user()->board;
        $campCenter = $schoolId
            ? DB::table('schools')->where('id', $schoolId)->value('school_name')
            : 'SED Dashboard';

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'campofficer_id' => $verifierId,
                'card_no' => $request->card_no,
                'bvs' => $request->bvs,
                'bvs_status' => $request->bvs_status,
                'remarks' => $request->remarks,
                'cash_from' => $request->cash_from,
                'camp_date' => now(),
                'updated_at' => now(),
            ]);

        DB::table('hc_bvsrequests')->insert([
            'campofficer_id' => $verifierId,
            'card_no' => $request->card_no,
            'bvs' => $request->bvs,
            'bvs_status' => $request->bvs_status,
            'remarks' => $request->remarks,
            'account_no' => $request->account_no,
            'pwdpinfos_id' => $request->pwdpinfos_id,
            'camp_center' => $campCenter,
            'cash_from' => $request->cash_from,
            'date' => now()->format('Y-m-d'),
            'datetime' => now()->format('Y-m-d H:i:s'),
            'app_data' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Details updated successfully!',
            'account_no' => $request->account_no,
        ]);
    }

    private function transactionsWithoutCardQuery()
    {
        return DB::table('hc_accounts')
            ->join('account_transactions', 'account_transactions.Accountnumber', '=', 'hc_accounts.account_no')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', function ($join) {
                $join->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
                    ->where('himmatcards.sed', 2);
            })
            ->leftJoin('schools', 'schools.emis_code', '=', 'himmatcards.emis_code')
            ->leftJoin('bdistricts', 'himmatcards.district', '=', 'bdistricts.id')
            ->leftJoin('btehsils', 'himmatcards.tehsil', '=', 'btehsils.id')
            ->whereNotNull('hc_accounts.account_no')
            ->where(function ($query) {
                $query->where('hc_accounts.card_no', 'not like', 'yes')
                    ->orWhereNull('hc_accounts.card_no');
            })
            ->where('account_transactions.transactiontype', 'like', 'debit')
            ->where('account_transactions.transaction_code', '!=', 'BLB')
            ->whereNull('hcbop_registrations.block_bop')
            ->where(function ($query) {
                $query->where('hcbop_registrations.temp_block', 'not like', 'Blocked Debit%')
                    ->orWhereNull('hcbop_registrations.temp_block');
            })
            ->where('hc_accounts.batch_no', 'SED-Batch-1')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'schools.school_name',
                'pwdpinfos.firstname as student_firstname',
                'pwdpinfos.lastname as student_lastname',
                'pwdpinfos.cnic as student_cnic',
                'hc_accounts.name as account_holder_name',
                'hc_accounts.cnic as account_holder_cnic',
                'hcbop_registrations.phone',
                'hc_accounts.account_no',
                'hc_accounts.batch_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.temp_block',
                DB::raw("COALESCE(bdistricts.name, 'N/A') as district"),
                DB::raw("COALESCE(btehsils.name, 'N/A') as tehsil")
            )
            ->distinct();
    }

    public function spedsuccessfultransphase1()
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $transactions = DB::table('hc_accounts')
            ->leftJoin('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('schools', 'schools.emis_code', '=', 'himmatcards.emis_code')
            ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('hcbop_topups', 'hcbop_topups.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->innerJoin('hcboptrans_responses', 'hcboptrans_responses.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('fund_transactions', 'fund_transactions.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->whereNotNull('hc_accounts.account_no')
            ->where('himmatcards.sed', '=', 2)
            ->where('hc_accounts.batch_no', '=', 'SPED-Batch-1')
            ->where('hcbop_topups.director_verification', '=', 1)
            ->where('hcboptrans_responses.responseCode', '=', 200)
            ->where('fund_transactions.transaction_no', '=', 1)
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as account_holder_name',
                'hc_accounts.cnic as account_holder_cnic',
                'hc_accounts.batch_no',
                DB::raw("CONCAT(COALESCE(pwdpinfos.firstname, ''), ' ', COALESCE(pwdpinfos.lastname, '')) as student_name"),
                'pwdpinfos.cnic as student_cnic',
                'schools.school_name',
                DB::raw("DATE_FORMAT(COALESCE(fund_transactions.created_at, hcboptrans_responses.created_at), '%d-%m-%Y') as transaction_date")
            )
            ->orderBy('fund_transactions.created_at', 'desc')
            ->distinct()
            ->get();

        $totalTransactions = $transactions->count();
        $schoolCount = $transactions->unique('school_name')->count();
        $beneficiaryCount = $transactions->unique('pwdpinfos_id')->count();

        return view('sedverifier.spedsuccessfultransphase1', [
            'transactions' => $transactions,
            'totalTransactions' => $totalTransactions,
            'schoolCount' => $schoolCount,
            'beneficiaryCount' => $beneficiaryCount,
        ]);
    }

    // ============================================================
    // SPED BVS FUNCTIONS - Similar to Camp Officer but SPED Specific
    // ============================================================

    /**
     * SPED BVS Accounts (Add Details) - Similar to campofficer_hc_bvs_accounts
     */
    public function spedBvsAccounts(Request $request)
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $spedAccounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
                'himmatcards.school as school_name'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->whereNull('hcbop_registrations.block_bop')
            ->whereNull('hcbop_registrations.update_bop')
            ->whereNull('hc_accounts.card_no')
            ->whereNotNull('account_no')
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();

        return view('sedverifier.sped_bvs_accounts', [
            'spedAccounts' => $spedAccounts
        ]);
    }

    /**
     * Save SPED Account Details - Similar to camp officer saveAccountDetails
     */
    public function saveSpedAccountDetails(Request $request)
    {
        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'required|exists:hcbop_bvsissues,id',
            'remarks' => 'required|string',
            'account_no' => 'required|string',
            'pwdpinfos_id' => 'required|integer|exists:pwdpinfos,id',
        ]);

        $user_id = auth()->user()->id;
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('school_name');

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->where('account_no', $request->account_no)
            ->update([
                'campofficer_id' => $user_id,
                'card_no' => $request->card_no,
                'bvs' => $request->bvs,
                'bvs_status' => $request->bvs_status,
                'remarks' => $request->remarks,
                'camp_date' => now(),
                'updated_at' => now(),
            ]);

        DB::table('hc_bvsrequests')->insert([
            'campofficer_id' => $user_id,
            'card_no' => $request->card_no,
            'bvs' => $request->bvs,
            'bvs_status' => $request->bvs_status,
            'remarks' => $request->remarks,
            'account_no' => $request->account_no,
            'pwdpinfos_id' => $request->pwdpinfos_id,
            'camp_center' => $schoolName ?? 'SPED Dashboard',
            'date' => now()->format('Y-m-d'),
            'datetime' => now()->format('Y-m-d H:i:s'),
            'app_data' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Details updated successfully',
            'account_no' => $request->account_no
        ]);
    }

    /**
     * SPED BVS Accounts Submitted - Similar to campofficer_hc_bvs_accounts_submitted
     */
    public function spedBvsAccountsSubmitted(Request $request)
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $spedAccounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
                'himmatcards.school as school_name'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->where('hc_accounts.bvs_status', '4')
            ->where('hc_accounts.bvs', 'yes')
            ->whereNotNull('account_no')
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->whereNull('hc_accounts.updated_bvs_status')
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();

        $totalCount = $spedAccounts->count();
        $statusCounts = $spedAccounts->groupBy('beneficiary_status')->map->count()->toArray();

        return view('sedverifier.sped_bvs_accounts_submitted', [
            'spedAccounts' => $spedAccounts,
            'totalCount' => $totalCount,
            'statusCounts' => $statusCounts,
            'schoolName' => $schoolName
        ]);
    }

    /**
     * Update SPED BVS Status - Similar to campofficer update_bvs_status
     */
    public function updateSpedBvsStatus(Request $request)
    {
        $request->validate([
            'applicant_id' => 'required|integer|exists:pwdpinfos,id',
            'issue_id' => 'required|integer|in:9,10'
        ]);

        $user_id = Auth::user()->id;
        $applicant_id = $request->input('applicant_id');
        $issue_id = $request->input('issue_id');

        $updated = DB::table('hc_accounts')
            ->where('pwdpinfos_id', $applicant_id)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('himmatcards')
                    ->whereColumn('himmatcards.pwdpinfos_id', 'hc_accounts.pwdpinfos_id')
                    ->where('himmatcards.sed', '=', '2');
            })
            ->update(['updated_bvs_status' => $issue_id]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'BVS status updated successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update BVS status'], 400);
        }
    }

    /**
     * SPED BVS Accounts Issues - Similar to campofficer_hc_bvs_accounts_issues
     */
    public function spedBvsAccountsIssues()
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $spedAccounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftJoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.card_no',
                'hc_accounts.bvs',
                'hc_accounts.remarks',
                'hc_accounts.bvs_status',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
                'himmatcards.school as school_name'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->whereNull('hcbop_registrations.block_bop')
            ->whereNotNull('hc_accounts.card_no')
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->where(function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('hc_accounts.bvs_status', '!=', '4')
                        ->whereNotNull('hc_accounts.bvs_status');
                })
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('hc_accounts.bvs_status', '4')
                            ->where('hc_accounts.bvs', 'no');
                    });
            })
            ->whereNotNull('account_no')
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->orderBy('hc_accounts.pwdpinfos_id')
            ->get();

        $totalCount = $spedAccounts->count();

        return view('sedverifier.sped_bvs_issues', [
            'spedAccounts' => $spedAccounts,
            'totalCount' => $totalCount
        ]);
    }

    /**
     * Save SPED Account Info - For updating BVS details from issues page
     */
    public function saveSpedAccountInfo(Request $request)
    {
        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'required|nullable',
            'remarks' => 'nullable|string',
            'account_no' => 'required|string',
            'pwdpinfos_id' => 'required|integer',
        ]);

        $campofficer_id = auth()->user()->id;
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('school_name');

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'campofficer_id' => $campofficer_id,
                'card_no' => $request->card_no,
                'bvs' => $request->bvs,
                'bvs_status' => $request->bvs_status,
                'remarks' => $request->remarks,
                'camp_date' => now(),
                'updated_at' => now(),
            ]);

        DB::table('hc_bvsrequests')->insert([
            'campofficer_id' => $campofficer_id,
            'card_no' => $request->card_no,
            'bvs' => $request->bvs,
            'bvs_status' => $request->bvs_status,
            'remarks' => $request->remarks,
            'account_no' => $request->account_no,
            'pwdpinfos_id' => $request->pwdpinfos_id,
            'camp_center' => $schoolName ?? 'SPED Dashboard',
            'date' => now()->format('Y-m-d'),
            'datetime' => now()->format('Y-m-d H:i:s'),
            'app_data' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Details updated successfully!',
            'account_no' => $request->account_no
        ]);
    }

    /**
     * SPED Guardian Update Form - Similar to campofficer updateBeneficiaryInfo
     */
    public function spedGuardianUpdateForm($type, $pwdpinfos_id)
    {
        $isSped = DB::table('himmatcards')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->where('sed', '=', '2')
            ->exists();

        if (!$isSped) {
            return redirect()->back()->with('error', 'This is not a SPED case');
        }

        if ($type === 'guardian') {
            $beneficiaryInfo = DB::table('guardians')->where('pwdpinfos_id', $pwdpinfos_id)->first();
        } else {
            $beneficiaryInfo = DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->first();
        }

        if (!$beneficiaryInfo) {
            return redirect()->route('sed.verifier.sped.bvs.issues')
                ->with('error', 'Record not found for this beneficiary.');
        }

        return view('sedverifier.sped_guardian_update_form', [
            'beneficiaryInfo'   => $beneficiaryInfo,
            'beneficiaryStatus' => $type,
            'pwdpinfos_id'      => $pwdpinfos_id,
        ]);
    }

    /**
     * Update SPED Guardian Information
     */
    public function spedGuardianUpdate(Request $request, $pwdpinfos_id)
    {
        $isSped = DB::table('himmatcards')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->where('sed', '=', '2')
            ->exists();

        if (!$isSped) {
            return redirect()->back()->with('error', 'This is not a SPED case.');
        }

        $validated = $request->validate([
            'firstname'          => ['required', 'regex:/^[\p{L}\s]+$/u'],
            'lastname'           => ['required', 'regex:/^[\p{L}\s]+$/u'],
            'father_spouse_name' => ['required', 'regex:/^[\p{L}\s]+$/u'],
            'cnic'               => ['required', 'regex:/^\d{13}$/'],
            'phoneno'            => ['required', 'regex:/^03\d{9}$/'],
            'gender'             => 'required|in:Male,Female,Transgender',
            'dob'                => 'required|date|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),
            'cnic_issuedate'     => 'required|date|before_or_equal:today',
            'district'           => 'required|string',
            'tehsil'             => 'required|string',
            'address'            => ['nullable', 'regex:/^[\p{L}0-9\s\.,\/\-]+$/u'],
            'relation'           => 'required|in:Father,Mother,Son,Daughter,Husband,Wife,Close Relative,Guardian',
        ]);

        $guardian = DB::table('guardians')->where('pwdpinfos_id', $pwdpinfos_id)->first();

        if (!$guardian) {
            return redirect()->route('sed.verifier.sped.bvs.issues')
                ->with('error', 'Guardian record not found. Cannot update.');
        }

        $campofficer_id = auth()->user()->id;
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('school_name');
        $campCenter = $schoolName ?? 'SPED Dashboard';

        try {
            $oldFirstName = $guardian->firstname ?? null;
            $oldLastName = $guardian->lastname ?? null;

            DB::table('hc_updates')->insert([
                'pwdpinfos_id' => $pwdpinfos_id,
                'beneficiary_status' => 'guardian',
                'old_firstname' => $oldFirstName,
                'new_firstname' => $validated['firstname'],
                'old_lastname' => $oldLastName,
                'new_lastname' => $validated['lastname'],
                'old_father_spouse_name' => $guardian->father_spouse_name ?? null,
                'new_father_spouse_name' => $validated['father_spouse_name'],
                'old_cnic' => $guardian->cnic ?? null,
                'new_cnic' => $validated['cnic'],
                'old_gender' => $guardian->gender ?? null,
                'new_gender' => $validated['gender'],
                'old_phone' => $guardian->phoneno ?? null,
                'new_phone' => $validated['phoneno'],
                'old_relationship' => $guardian->relation ?? null,
                'new_relationship' => $validated['relation'],
                'old_cnic_issuedate' => $guardian->cnic_issuedate ?? null,
                'new_cnic_issuedate' => $validated['cnic_issuedate'],
                'old_dob' => $guardian->dob ?? null,
                'new_dob' => $validated['dob'],
                'old_address' => $guardian->address ?? null,
                'new_address' => $validated['address'],
                'district' => $validated['district'],
                'tehsil' => $validated['tehsil'],
                'campofficer_id' => $campofficer_id,
                'camp_center' => $campCenter,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('hc_accounts')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->update([
                    'name' => trim($validated['firstname'] . ' ' . $validated['lastname']),
                    'father_spouse_name' => $validated['father_spouse_name'],
                    'cnic' => $validated['cnic'],
                    'gender' => $validated['gender'],
                    'phone' => $validated['phoneno'],
                    'relationship' => $validated['relation'],
                    'cnic_issuedate' => $validated['cnic_issuedate'],
                    'dob' => $validated['dob'],
                    'district' => $validated['district'],
                    'tehsil' => $validated['tehsil'],
                    'address' => $validated['address'],
                    'beneficiary_status' => 'guardian',
                    'camp_date' => now(),
                    'updated_at' => now(),
                ]);

            DB::table('guardians')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->update([
                    'firstname' => $validated['firstname'],
                    'lastname' => $validated['lastname'],
                    'father_spouse_name' => $validated['father_spouse_name'],
                    'cnic' => $validated['cnic'],
                    'gender' => $validated['gender'],
                    'phoneno' => $validated['phoneno'],
                    'relation' => $validated['relation'],
                    'cnic_issuedate' => $validated['cnic_issuedate'],
                    'dob' => $validated['dob'],
                    'district' => $validated['district'],
                    'tehsil' => $validated['tehsil'],
                    'address' => $validated['address'],
                    'updated_at' => now(),
                ]);

            DB::table('hcbop_registrations')
                ->where('pwdpinfos_id', $pwdpinfos_id)
                ->update(['update_bop' => 1]);

            if ($request->query('source') === 'hc_accounts_submitted') {
                return redirect()->route('sed.verifier.sped.bvs.accounts')
                    ->with('success', 'Guardian details updated successfully!');
            }

            return redirect()->route('sed.verifier.sped.bvs.issues')
                ->with('success', 'Details updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update guardian information. Please try again.')
                ->withInput();
        }
    }

    /**
     * SPED Change Self Beneficiary - Similar to campofficer changeSelfBeneficiary
     */
    public function spedChangeSelfBeneficiary($type, $pwdpinfos_id)
    {
        $isSped = DB::table('himmatcards')
            ->where('pwdpinfos_id', $pwdpinfos_id)
            ->where('sed', '=', '2')
            ->exists();

        if (!$isSped) {
            return redirect()->back()->with('error', 'This is not a SPED case');
        }

        $beneficiaryInfo = DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->first();

        return view('sedverifier.sped_change_self_beneficiary', [
            'beneficiaryInfo' => $beneficiaryInfo,
            'beneficiaryStatus' => $type,
            'pwdpinfos_id' => $pwdpinfos_id,
        ]);
    }

    /**
     * Save SPED Beneficiary Info - Similar to camp officer saveBeneficiaryInfo
     */
    public function saveSpedBeneficiaryInfo(Request $request)
    {
        $request->validate([
            'pwdpinfos_id' => 'required|integer',
            'beneficiary_status' => 'required|string'
        ]);

        $isSped = DB::table('himmatcards')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->where('sed', '=', '2')
            ->exists();

        if (!$isSped) {
            return redirect()->back()->with('error', 'This is not a SPED case');
        }

        $campofficer_id = auth()->user()->id;
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('school_name');

        if ($request['beneficiary_status'] == 'guardian') {
            $oldguadians = DB::table('guardians')
                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                ->first();

            DB::table('hc_updates')
                ->insert([
                    'pwdpinfos_id' =>  $request->pwdpinfos_id,
                    'beneficiary_status' => $request->beneficiary_status,
                    'old_firstname' => $oldguadians->firstname ?? null,
                    'new_firstname' => $request->fname,
                    'old_lastname' => $oldguadians->lastname ?? null,
                    'new_lastname' => $request->lname,
                    'old_father_spouse_name' => $oldguadians->father_spouse_name ?? null,
                    'new_father_spouse_name' => $request->fsname,
                    'old_cnic' => $oldguadians->cnic ?? null,
                    'new_cnic' => $request->cnic,
                    'old_gender' => $oldguadians->gender ?? null,
                    'new_gender' => $request->gender,
                    'old_phone' => $oldguadians->phoneno ?? null,
                    'new_phone' => $request->phone,
                    'old_relationship' => $oldguadians->relation ?? null,
                    'new_relationship' => $request->relationship,
                    'old_cnic_issuedate' => $oldguadians->cnic_issuedate ?? null,
                    'new_cnic_issuedate' => $request->idate,
                    'old_dob' => $oldguadians->dob ?? null,
                    'new_dob' => $request->dob,
                    'old_address' => $oldguadians->address ?? null,
                    'new_address' => $request->address,
                    'district' => $request->district,
                    'tehsil' => $request->tehsil,
                    'campofficer_id' => $campofficer_id,
                    'camp_center' => $schoolName ?? 'SPED Dashboard',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'name' => $request->fname . ' ' . $request->lname,
                'father_spouse_name' => $request->fsname,
                'cnic' => $request->cnic,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'relationship' => $request->relationship,
                'cnic_issuedate' => $request->idate,
                'dob' => $request->dob,
                'district' => $request->district,
                'tehsil' => $request->tehsil,
                'address' => $request->address,
                'beneficiary_status' => $request->beneficiary_status,
                'camp_date' => now(),
                'updated_at' => now(),
            ]);

        DB::table('guardians')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'firstname' => $request->fname,
                'lastname' => $request->lname,
                'father_spouse_name' => $request->fsname,
                'cnic' => $request->cnic,
                'gender' => $request->gender,
                'phoneno' => $request->phone,
                'relation' => $request->relationship,
                'cnic_issuedate' => $request->idate,
                'dob' => $request->dob,
                'district' => $request->district,
                'tehsil' => $request->tehsil,
                'address' => $request->address,
                'updated_at' => now(),
            ]);

        DB::table('hcbop_registrations')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update(['update_bop' => 1]);

        if ($request->query('source') === 'hc_accounts_submitted') {
            return redirect()->route('sed.verifier.sped.bvs.accounts')
                ->with('success', 'Guardian details updated successfully!');
        }

        return redirect()->route('sed.verifier.sped.bvs.issues')
            ->with('success', 'Details updated successfully!');
    }

    /**
     * Save SPED Self Beneficiary Info - Similar to camp officer saveSelfBeneficiaryInfo
     */
    public function saveSpedSelfBeneficiaryInfo(Request $request)
    {
        $request->validate([
            'pwdpinfos_id' => 'required|integer',
            'beneficiary_status' => 'required|string',
            'fname' => 'required|string',
            'lname' => 'required|string',
            'fsname' => 'required|string',
            'address' => 'required|string',
            'cnic' => 'required|string',
            'phone' => 'required|string',
            'idate' => 'required|string',
            'relationship' => 'required|string',
            'dob' => 'required|string',
            'gender' => 'required|string',
            'district' => 'required|string',
            'tehsil' => 'required|string',
            'block_reason' => 'required|string',
        ]);

        $isSped = DB::table('himmatcards')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->where('sed', '=', '2')
            ->exists();

        if (!$isSped) {
            return redirect()->back()->with('error', 'This is not a SPED case');
        }

        $campofficer_id = auth()->user()->id;
        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('school_name');

        $oldguadians = DB::table('hc_accounts')->where('pwdpinfos_id', $request->pwdpinfos_id)->first();
        $oldFirstName = null;
        $oldLastName = null;

        if ($oldguadians && !empty($oldguadians->name)) {
            $nameParts = explode(' ', $oldguadians->name, 2);
            $oldFirstName = $nameParts[0];
            $oldLastName = $nameParts[1] ?? null;
        }

        $blockBop = null;

        if ($oldguadians && ($request->cnic !== $oldguadians->cnic || !empty($request->block_reason))) {
            $blockBop = 1;
        }

        DB::table('hc_updates')
            ->insert([
                'pwdpinfos_id' =>  $request->pwdpinfos_id,
                'beneficiary_status' => $request->beneficiary_status,
                'old_firstname' => $oldFirstName,
                'new_firstname' => $request->fname,
                'old_lastname' => $oldLastName,
                'new_lastname' => $request->lname,
                'old_father_spouse_name' => $oldguadians->father_spouse_name ?? null,
                'new_father_spouse_name' => $request->fsname,
                'old_cnic' => $oldguadians->cnic ?? null,
                'new_cnic' => $request->cnic,
                'old_gender' => $oldguadians->gender ?? null,
                'new_gender' => $request->gender,
                'old_phone' => $oldguadians->phoneno ?? null,
                'new_phone' => $request->phone,
                'old_relationship' => $oldguadians->relation ?? null,
                'new_relationship' => $request->relationship,
                'old_cnic_issuedate' => $oldguadians->cnic_issuedate ?? null,
                'new_cnic_issuedate' => $request->idate,
                'old_dob' => $oldguadians->dob ?? null,
                'new_dob' => $request->dob,
                'old_address' => $oldguadians->address ?? null,
                'new_address' => $request->address,
                'district' => $request->district,
                'tehsil' => $request->tehsil,
                'campofficer_id' => $campofficer_id,
                'camp_center' => $schoolName ?? 'SPED Dashboard',
                'account_no' => $oldguadians->account_no ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'name' => $request->fname . ' ' . $request->lname,
                'father_spouse_name' => $request->fsname,
                'cnic' => $request->cnic,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'relationship' => $request->relationship,
                'cnic_issuedate' => $request->idate,
                'dob' => $request->dob,
                'district' => $request->district,
                'beneficiary_status' => $request->beneficiary_status,
                'tehsil' => $request->tehsil,
                'address' => $request->address,
                'camp_date' => now(),
                'updated_at' => now(),
            ]);

        DB::table('guardians')
            ->updateOrInsert(
                ['pwdpinfos_id' => $request->pwdpinfos_id],
                [
                    'firstname' => $request->fname,
                    'lastname' => $request->lname,
                    'father_spouse_name' => $request->fsname,
                    'cnic' => $request->cnic,
                    'gender' => $request->gender,
                    'phoneno' => $request->phone,
                    'relation' => $request->relationship,
                    'cnic_issuedate' => $request->idate,
                    'dob' => $request->dob,
                    'district' => $request->district,
                    'tehsil' => $request->tehsil,
                    'address' => $request->address,
                    'updated_at' => now(),
                ]
            );

        DB::table('hcbop_registrations')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update(['update_bop' => 1, 'block_bop' => $blockBop, 'block_reason' => $request->block_reason]);

        return redirect()->route('sed.verifier.sped.bvs.issues')
            ->with('success', 'Details updated successfully!');
    }

    /**
     * SPED PWDs Outside - Similar to pwds_outside_campofficer
     */
    public function spedPwdsOutside()
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $results = DB::table('hc_accounts')
            ->join('account_transactions', 'account_transactions.Accountnumber', '=', 'hc_accounts.account_no')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where(function ($query) {
                $query->where('hc_accounts.card_no', 'not like', 'yes')
                    ->orWhereNull('hc_accounts.card_no');
            })
            ->where('account_transactions.transactiontype', 'like', 'debit')
            ->where('account_transactions.transaction_code', '!=', 'BLB')
            ->whereNull('hcbop_registrations.block_bop')
            ->where(function ($query) {
                $query->where('hcbop_registrations.temp_block', 'not like', 'Blocked Debit%')
                    ->orWhereNull('hcbop_registrations.temp_block');
            })
            ->whereIn('hc_accounts.batch_no', [
                'Batch-1',
                'Batch-2',
                'Batch-3',
                'Batch-3-B'
            ])
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hc_accounts.batch_no',
                'hcbop_registrations.temp_block'
            )
            ->get();

        $totalCount = $results->count();

        return view('sedverifier.sped_pwds_outside', compact('results', 'totalCount'));
    }

    /**
     * Blocked SPED Students - Similar to campofficer blocked_pwds route
     */
    public function blockedSpedStudents()
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $blockedStudents = DB::table('hc_accounts')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->join('himmatcards', function ($join) {
                $join->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
                    ->where('himmatcards.sed', '=', 2);
            })
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hc_accounts.bvs',
                'hc_accounts.bvs_status',
                'hc_accounts.remarks as bvsremarks',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_registrations.temp_block',
                'hcbop_bvsissues.name as bvsissue',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic'
            )
            ->whereNotNull('hcbop_registrations.temp_block')
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->orderBy('hc_accounts.pwdpinfos_id')
            ->get();

        $totalCount = $blockedStudents->count();

        return view('sedverifier.blocked_sped_students', [
            'blockedStudents' => $blockedStudents,
            'totalCount' => $totalCount,
            'schoolName' => $schoolName,
        ]);
    }
    /**
     * SPED BVS Accounts Issues Submitted - Similar to campofficer_hc_bvs_accounts_issues_submitted
     */
    public function spedBvsAccountsIssuesSubmitted()
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $spedAccounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftJoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.card_no',
                'hc_accounts.bvs',
                'hc_accounts.remarks',
                'hc_accounts.bvs_status',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
                'himmatcards.school as school_name'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->whereNull('hcbop_registrations.block_bop')
            ->whereNotNull('hc_accounts.card_no')
            ->where('hcbop_registrations.update_bop', '1')
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->whereNotNull('account_no')
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();

        return view('sedverifier.sped_bvs_issues_submitted', [
            'spedAccounts' => $spedAccounts
        ]);
    }

    /**
     * SPED Beneficiary Issues Submitted - Similar to beneficiary_issues_submitted
     */
    public function spedBeneficiaryIssuesSubmitted()
    {
        ini_set('max_execution_time', 900);

        $schoolId = auth()->user()->board;
        $schoolName = DB::table('schools')->where('id', $schoolId)->value('emis_code');

        $spedAccounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftJoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.card_no',
                'hc_accounts.bvs',
                'hc_accounts.remarks',
                'hc_accounts.bvs_status',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
                'himmatcards.school as school_name'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->where('hcbop_registrations.block_bop', '1')
            ->whereNotNull('hc_accounts.card_no')
            ->where('hcbop_registrations.update_bop', '1')
            ->where('himmatcards.sed', '=', '2')
            ->where('himmatcards.emis_code', '=', $schoolName)
            ->whereNotNull('account_no')
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();

        return view('sedverifier.sped_beneficiary_issues_submitted', [
            'spedAccounts' => $spedAccounts
        ]);
    }
private function getDataCorrectSpedCounts()
{
    $emis = $this->currentVerifierSchoolEmis();
    if (! $emis) {
        return [
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
        ];
    }

    $pending = $this->dataCorrectSpedQuery($emis)->count();

    $rows = DB::table('sped_data_correct_logs as l')
        ->whereExists(function ($q) use ($emis) {
            $q->select(DB::raw(1))
              ->from('himmatcards as hc')
              ->whereColumn('hc.pwdpinfos_id', 'l.pwdpinfos_id')
              ->where('hc.sed', '=', '2')
              ->where('hc.emis_code', '=', $emis);
        })
        ->selectRaw('l.action, COUNT(*) as total')
        ->groupBy('l.action')
        ->pluck('total', 'action');

    return [
        'pending' => (int) $pending,
        'approved' => (int) ($rows['approved'] ?? 0),
        'rejected' => (int) ($rows['rejected'] ?? 0),
    ];
}
private function dataCorrectSpedQuery($emisCode)
{
    $badPhones = ['03000000000', '80302578263', '32302297778', '06027575722'];

    $badDobs = [
        '0197-01-01', '0951-07-01', '0995-01-01', '098001-01',
        '0000-00-00', '1199-07-10', '1559-12-21',
    ];

    // har pwdpinfos_id ka latest verifier row
    $latestVerifier = DB::table('hc_verifier as v')
        ->join(
            DB::raw('(SELECT pwdpinfos_id, MAX(id) AS latest_id FROM hc_verifier GROUP BY pwdpinfos_id) lv'),
            'lv.latest_id', '=', 'v.id'
        )
        ->select('v.pwdpinfos_id', 'v.verification_status');

    return DB::table('hc_accounts as a')
        ->joinSub($latestVerifier, 'v', 'v.pwdpinfos_id', '=', 'a.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('btehsils as t', 't.id', '=', 'a.tehsil')
        ->leftJoin('schools as s', function ($join) use ($emisCode) {
            $join->where('s.emis_code', '=', $emisCode);
        })
        ->whereNull('a.account_no')
        ->where('v.verification_status', 'verified')
        ->whereExists(function ($q) use ($emisCode) {
            $q->select(DB::raw(1))
              ->from('himmatcards as hc')
              ->whereColumn('hc.pwdpinfos_id', 'a.pwdpinfos_id')
              ->where('hc.sed', '=', '2')
              ->where('hc.emis_code', '=', $emisCode);
        })
        ->whereNotExists(function ($q) {
            $q->select(DB::raw(1))
              ->from('hcbop_registrations as r')
              ->whereColumn('r.pwdpinfos_id', 'a.pwdpinfos_id');
        })
        ->whereNotExists(function ($q) {
            $q->select(DB::raw(1))
              ->from('sped_data_correct_logs as l')
              ->whereColumn('l.pwdpinfos_id', 'a.pwdpinfos_id');
        })
        ->whereRaw('LENGTH(a.cnic) = 13')
        ->where('a.cnic', 'not like', '123456%')
        ->where('a.cnic', 'not like', '%00000000%')
        ->whereNotNull('a.dob')
        ->whereNotIn('a.dob', $badDobs)
        ->whereRaw("a.father_spouse_name REGEXP '^[a-zA-Z .]+$'")
        ->whereRaw("LOWER(TRIM(a.father_spouse_name)) NOT IN ('null', 'nill')")
        ->whereRaw("a.name REGEXP '^[a-zA-Z .]+$'")
        ->whereNotNull('a.cnic_issuedate')
        ->whereRaw('a.cnic_issuedate < NOW()')
        ->where('a.cnic_issuedate', 'not like', '%0000%')
        ->whereNotNull('a.phone')
        ->whereRaw('LENGTH(a.phone) = 11')
        ->whereNotIn('a.phone', $badPhones)
        ->select(
            'a.pwdpinfos_id', 'a.name', 'a.cnic', 'a.phone',
            'a.father_spouse_name', 'a.gender', 'a.dob',
            'a.cnic_issuedate', 'a.beneficiary_status',
            DB::raw("COALESCE(d.name, 'N/A') as district"),
            DB::raw("COALESCE(t.name, 'N/A') as tehsil"),
            DB::raw("COALESCE(s.school_name, 'N/A') as school_name")
        )
        ->orderBy('a.pwdpinfos_id');
}

public function dataCorrectSped()
{
    ini_set('max_execution_time', 900);

    $emis = $this->currentVerifierSchoolEmis();

    $pending = $emis ? $this->dataCorrectSpedQuery($emis)->get() : collect();

    $processed = $emis
        ? DB::table('sped_data_correct_logs as l')
            ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'l.pwdpinfos_id')
            ->leftJoin('users as u', 'u.id', '=', 'l.action_by')
            ->whereExists(function ($q) use ($emis) {
                $q->select(DB::raw(1))
                  ->from('himmatcards as hc')
                  ->whereColumn('hc.pwdpinfos_id', 'l.pwdpinfos_id')
                  ->where('hc.sed', '=', '2')
                  ->where('hc.emis_code', '=', $emis);
            })
            ->select(
                'l.pwdpinfos_id',
                'a.name',
                'a.cnic',
                'a.phone',
                'l.action',
                'l.remarks',
                'u.name as action_by_name',
                DB::raw("DATE_FORMAT(l.action_date, '%d-%m-%Y') as action_date")
            )
            ->orderBy('l.id', 'desc')
            ->get()
        : collect();

    return view('sedverifier.Datacorrectsped', [
        'pending'        => $pending,
        'processed'      => $processed,
        'pendingCount'   => $pending->count(),
        'approvedCount'  => $processed->where('action', 'approved')->count(),
        'rejectedCount'  => $processed->where('action', 'rejected')->count(),
    ]);
}

public function dataCorrectSpedAction(Request $request)
{
    $validated = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'action'       => 'required|in:approved,rejected',
        'remarks'      => 'nullable|string|max:255',
    ]);

    $schoolId = auth()->user()->board;
    $emis     = DB::table('schools')->where('id', $schoolId)->value('emis_code');
    $id       = (int) $validated['pwdpinfos_id'];

    $stillEligible = $this->dataCorrectSpedQuery($emis)
        ->where('a.pwdpinfos_id', $id)
        ->exists();

    if (! $stillEligible) {
        return response()->json([
            'success' => false,
            'message' => 'Yeh case ab list mein nahi hai ya pehle hi process ho chuka hai.',
        ], 422);
    }

    try {
        DB::table('sped_data_correct_logs')->insert([
            'pwdpinfos_id' => $id,
            'action'       => $validated['action'],               // verifier ka action
            'stage'        => $validated['action'] === 'approved' ? 'verifier_approved' : 'verifier_rejected',
            'action_date'  => now()->format('Y-m-d'),
            'action_by'    => auth()->id(),
            'remarks'      => $validated['remarks'] ?? null,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Action fail ho gaya: ' . $e->getMessage(),
        ], 500);
    }

    return response()->json([
        'success'     => true,
        'message'     => $validated['action'] === 'approved'
            ? 'Approved — case DEO ko approval ke liye bhej diya gaya.'
            : 'Rejected — record list se hata diya gaya.',
        'action'      => $validated['action'],
        'action_date' => now()->format('d-m-Y'),
    ]);
}
public function accountApprovalAction(Request $request)
{
    $v = $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'action'       => 'required|in:approved,rejected',
        'remarks'      => 'nullable|string|max:255',
    ]);

    $schoolId = auth()->user()->board;
    $emis     = DB::table('schools')->where('id', $schoolId)->value('emis_code');
    $id       = (int) $v['pwdpinfos_id'];

    // sirf apne school ka opened account
    $account = DB::table('hc_accounts as a')
        ->join('himmatcards as h', function ($j) {
            $j->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')->where('h.sed', 2);
        })
        ->where('a.pwdpinfos_id', $id)
        ->whereNotNull('a.account_no')
        ->where('h.emis_code', $emis)
        ->select('a.id')
        ->first();

    if (! $account) {
        return response()->json(['success' => false, 'message' => 'Yeh account aap ke school ka nahi hai.'], 422);
    }

    $stage = $v['action'] === 'approved' ? 'verifier_approved' : 'verifier_rejected';
    try {
        DB::transaction(function () use ($id, $account, $v, $stage) {
            $existing = DB::table('sped_topup_approvals')
                ->where('pwdpinfos_id', $id)
                ->lockForUpdate()
                ->first();

            // Final admin approval never re-queued. DEO ke baad verifier badal nahi sakta,
            // except rejected cases which may be reconsidered by verifier.
            if ($existing && $existing->stage === 'admin_approved') {
                throw new \RuntimeException('Account pehle se admin-approved hai; duplicate approval allowed nahi.');
            }
            if ($existing && ! in_array($existing->stage, ['verifier_approved', 'verifier_rejected', 'deo_rejected', 'admin_rejected'], true)) {
                throw new \RuntimeException('Yeh case aage process ho chuka hai.');
            }

            $approvalData = [
                'hc_account_id' => $account->id,
                'stage' => $stage,
                'verifier_by' => auth()->id(),
                'verifier_date' => now()->toDateString(),
                'verifier_remarks' => $v['remarks'] ?? null,
                'updated_at' => now(),
            ];
            if ($existing) {
                DB::table('sped_topup_approvals')
                    ->where('id', $existing->id)
                    ->update($approvalData);
            } else {
                DB::table('sped_topup_approvals')->insert($approvalData + [
                    'pwdpinfos_id' => $id,
                    'created_at' => now(),
                ]);
            }

            SpedApprovalHistory::log([
                'approval_type' => 'account',
                'pwdpinfos_id' => $id,
                'tranche' => null,
                'emis_code' => DB::table('himmatcards')->where('pwdpinfos_id', $id)->where('sed', 2)->value('emis_code'),
                'level' => 'verifier',
                'action' => $v['action'],
                'stage' => $stage,
                'remarks' => $v['remarks'] ?? null,
            ]);
            // T1 tranche is a separate queue after account admin final — do not mirror here.
        });
    } catch (\RuntimeException $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
    } catch (\Throwable $e) {
        \Log::error('SPED top-up verifier approval failed', [
            'pwdpinfos_id' => $id,
            'error' => $e->getMessage(),
        ]);
        return response()->json(['success' => false, 'message' => 'Approval save nahi ho saki. Dobara koshish karein.'], 500);
    }

    return response()->json([
        'success' => true,
        'message' => $v['action'] === 'approved' ? 'Approved. Case DEO ko bhej diya gaya.' : 'Rejected.',
        'action_date' => now()->format('d-m-Y'),
        'tranche_stage' => $stage,
    ]);
}
private function getApprovalFlowCounts(): array
{
    $emis = $this->currentVerifierSchoolEmis();
    if (! $emis) {
        return [
            'waiting' => 0, 'approved' => 0, 'rejected' => 0, 'at_deo' => 0,
            'deo_approved' => 0, 'deo_rejected' => 0, 'admin_rejected' => 0, 'final' => 0,
        ];
    }

    $r = DB::table('hc_accounts as a')
        ->join('himmatcards as h', function ($j) {
            $j->on('h.pwdpinfos_id', '=', 'a.pwdpinfos_id')->where('h.sed', 2);
        })
        ->leftJoin('sped_topup_approvals as ap', 'ap.pwdpinfos_id', '=', 'a.pwdpinfos_id')
        ->whereNotNull('a.account_no')
        ->where('h.emis_code', $emis)
        ->selectRaw("
            COALESCE(SUM(ap.id IS NULL),0)                                              AS waiting,
            COALESCE(SUM(ap.verifier_by IS NOT NULL AND ap.stage <> 'verifier_rejected'),0) AS approved,
            COALESCE(SUM(ap.stage = 'verifier_rejected'),0)                             AS rejected,
            COALESCE(SUM(ap.stage = 'verifier_approved'),0)                             AS at_deo,
            COALESCE(SUM(ap.deo_by IS NOT NULL
                     AND ap.stage IN ('deo_approved','admin_approved','admin_rejected')),0) AS deo_approved,
            COALESCE(SUM(ap.stage = 'deo_rejected'),0)                                  AS deo_rejected,
            COALESCE(SUM(ap.stage = 'admin_rejected'),0)                                AS admin_rejected,
            COALESCE(SUM(ap.stage = 'admin_approved'),0)                                AS `final`
        ")
        ->first();

    return array_map('intval', (array) $r);
}

/** Verifier ke school ke saare rejected accounts (verifier / DEO / admin level) */
public function accountRejected()
{
    $emis = DB::table('schools')->where('id', auth()->user()->board)->value('emis_code');
    $by = request('by');
$stages = $by === 'deo'      ? ['deo_rejected']
        : ($by === 'verifier' ? ['verifier_rejected']
        : ['verifier_rejected', 'deo_rejected', 'admin_rejected']);

    $rows = DB::table('sped_topup_approvals as ap')
        ->join('hc_accounts as a', 'a.pwdpinfos_id', '=', 'ap.pwdpinfos_id')
        ->join('himmatcards as hc', function ($j) {
            $j->on('hc.pwdpinfos_id', '=', 'ap.pwdpinfos_id')->where('hc.sed', 2);
        })
        ->leftJoin('pwdpinfos as p', 'p.id', '=', 'ap.pwdpinfos_id')
        ->leftJoin('bdistricts as d', 'd.id', '=', 'a.district')
        ->leftJoin('users as vu', 'vu.id', '=', 'ap.verifier_by')
        ->leftJoin('users as du', 'du.id', '=', 'ap.deo_by')
        ->leftJoin('users as au', 'au.id', '=', 'ap.admin_by')
        ->where('hc.emis_code', $emis)
         ->whereIn('ap.stage', $stages)
        ->select(
            'ap.pwdpinfos_id', 'ap.stage',
            DB::raw("TRIM(CONCAT(COALESCE(p.firstname,''),' ',COALESCE(p.lastname,''))) as student_name"),
            'a.name as account_holder_name', 'a.cnic', 'a.phone', 'a.account_no',
            DB::raw("COALESCE(d.name,'N/A') as district"), 'hc.school',
            'vu.name as verifier_name', 'ap.verifier_remarks', DB::raw("DATE_FORMAT(ap.verifier_date,'%d-%m-%Y') as verifier_date"),
            'du.name as deo_name', 'ap.deo_remarks', DB::raw("DATE_FORMAT(ap.deo_date,'%d-%m-%Y') as deo_date"),
            'au.name as admin_name', 'ap.admin_remarks', DB::raw("DATE_FORMAT(ap.admin_date,'%d-%m-%Y') as admin_date")
        )
        ->orderByDesc('ap.updated_at')
        ->get();

 return view('sedverifier.account_rejected', [
    'title'   => 'My Rejected Accounts',
    'rows'    => $rows,
    'backUrl' => route('sed.verifier.dashboard'),
]);
}


}
