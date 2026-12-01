<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use Carbon\Carbon;

class DivisionalHcController extends Controller
{
    private const DIV_BATCHES = [
    '1'  => ['name' => 'Batch-1',   'blb' => false],
    '2'  => ['name' => 'Batch-2',   'blb' => false],
    '3A' => ['name' => 'Batch-3',   'blb' => true],
    '3B' => ['name' => 'Batch-3-B', 'blb' => true],
];

/**
 * /division/hc/tranche/{mode}?batch=1|2|3A|3B&t=9&start_date=2026-09-01[&end_date=...]
 * Sirf logged-in user ke division ke districts ka data.
 */
public function trancheReport(Request $request, string $mode)
{
    abort_unless(in_array($mode, ['topup', 'debit', 'rejected'], true), 404);

    $request->validate([
        'batch'      => 'required|in:1,2,3A,3B',
        't'          => 'required|integer|min:1|max:30',
        'start_date' => 'required|date',
        'end_date'   => 'nullable|date',
    ]);

    $ids = $this->getDivisionDistrictIds();
    abort_if(empty($ids), 403, 'Division not found');
    $idIn = implode(',', array_fill(0, count($ids), '?'));

    $cfg   = self::DIV_BATCHES[$request->input('batch')];
    $batch = $cfg['name'];
    $t     = (int) $request->input('t');

    $start = Carbon::parse($request->input('start_date'))->startOfDay()->toDateTimeString();
    $end   = $request->filled('end_date')
        ? Carbon::parse($request->input('end_date'))->addDay()->startOfDay()->toDateTimeString()
        : null;

    // t1 => verification_date, baqi => transactionsN
    $col     = $t === 1 ? 'verification_date' : 'transactions' . $t;
    $tRegexp = 't' . $t . '([^0-9]|$)';   // t1 ab t10 se match nahi hoga

    /* ---------------- REJECTED ---------------- */
    if ($mode === 'rejected') {
        abort_unless($t >= 2, 404);

        $tokens = [];
        for ($i = 2; $i <= $t; $i++) {
            $tokens[] = 't' . $i;
        }
        $in = implode(',', array_fill(0, count($tokens), '?'));

        $rows = DB::select("
            SELECT hc_accounts.name, father_spouse_name, hc_accounts.cnic,
                   hcbop_registrations.phone, beneficiary_status, batch_no,
                   bdistricts.name AS district, btehsils.name AS tehsil,
                   hc_accounts.created_at AS date
            FROM hc_accounts
            LEFT JOIN bdistricts ON hc_accounts.district = bdistricts.id
            LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
            WHERE hc_accounts.soft_del = 'cnic updated'
              AND trans_issues IN ($in)
              AND batch_no = ?
              AND bdistricts.id IN ($idIn)
        ", array_merge($tokens, [$batch], $ids));

        $type = 't' . $t;
        if ($request->input('batch') === '2') {
            $rejected2 = $rows;
            return view('Director.rejected2', compact('rejected2', 'type'));
        }
        $rejected = $rows;
        return view('Director.rejected', compact('rejected', 'type'));
    }

    /* ---------------- TOPUP / DEBIT ---------------- */
    $endSql = $end ? 'AND hcboptrans_responses.created_at < ?' : '';
    $blbSql = $cfg['blb']
        ? "AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d
                           WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate)"
        : '';
    $debitOnly = $mode === 'debit' ? "WHERE x.debit = 'Yes'" : '';

    $bindings = [$batch, $tRegexp, $start];
    if ($end) {
        $bindings[] = $end;
    }
    $bindings = array_merge($bindings, $ids);

    $topups = DB::select("
        SELECT x.* FROM (
            SELECT r.pwdpinfos_id, r.account_no, r.beneficiary_status, r.phone, r.name,
                   r.father_spouse_name, r.cnic, r.district, r.tehsil,
                   r.created_at, r.created_at AS date, r.batch_no,
                   CASE WHEN EXISTS (
                        SELECT 1 FROM pwd.account_transactions t
                        WHERE t.Accountnumber = r.account_no
                          AND t.transactiontype = 'debit'
                          AND (t.transaction_code != 'BLB' OR t.transaction_code IS NULL)
                          $blbSql
                          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > r.first_date
                   ) THEN 'Yes' ELSE 'No' END AS debit
            FROM (
                SELECT hc_accounts.pwdpinfos_id, hc_accounts.account_no, hc_accounts.beneficiary_status,
                       CASE
                           WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A')
                                AND hc_accounts.beneficiary_status = 'self'
                               THEN pwdpinfos.phone
                           WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A')
                                AND hc_accounts.beneficiary_status = 'guardian'
                               THEN guardians.phoneno
                           ELSE hc_accounts.phone
                       END AS phone,
                       hc_accounts.name, hc_accounts.father_spouse_name,
                       hcboptrans_responses.cnic,
                       bdistricts.name AS district, btehsils.name AS tehsil,
                       hcboptrans_responses.created_at, hc_accounts.batch_no,
                       MIN(hcboptrans_responses.created_at) OVER (PARTITION BY hc_accounts.pwdpinfos_id) AS first_date,
                       ROW_NUMBER() OVER (PARTITION BY hc_accounts.pwdpinfos_id
                                          ORDER BY hcboptrans_responses.created_at DESC) AS rn
                FROM pwd.hcbop_topups
                INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
                LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
                LEFT JOIN bdistricts  ON hc_accounts.district = bdistricts.id
                LEFT JOIN guardians   ON hc_accounts.pwdpinfos_id = guardians.pwdpinfos_id
                LEFT JOIN pwdpinfos   ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN btehsils    ON btehsils.id = hc_accounts.tehsil
                WHERE hc_accounts.batch_no = ?
                  AND hc_accounts.trans_send REGEXP ?
                  AND hcbop_topups.`{$col}` IS NOT NULL
                  AND hcbop_topups.soft_del IS NULL
                  AND hcboptrans_responses.responseCode = '200'
                  AND hc_accounts.registrations_id NOT IN (
                        SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                  AND hcboptrans_responses.created_at >= ? $endSql
                  AND bdistricts.id IN ($idIn)
            ) r
            WHERE r.rn = 1
        ) x
        $debitOnly
    ", $bindings);

    // topup aur debit dono ek hi (phone fallback + debit column wali) view mein
    return view('Director.topupsbatch2', compact('topups', 'mode'));
}
    public function Batch1(Request $request)
   {
    $ids = $this->getDivisionDistrictIds();
    $s = $this->getDivisionTransSummaryMap($ids, 'Batch-1');

    $reject2b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't2')
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $reject3b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->whereIn('trans_issues', ['t2', 't3'])
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $reject4b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->whereIn('trans_issues', ['t2', 't3', 't4'])
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $reject5b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->whereIn('trans_issues', ['t2', 't3', 't4', 't5'])
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $reject6b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->whereIn('trans_issues', ['t2', 't3', 't4', 't5', 't6'])
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $reject7b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->whereIn('trans_issues', ['t2', 't3', 't4', 't5', 't6', 't7'])
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $reject8b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->whereIn('trans_issues', ['t2', 't3', 't4', 't5', 't6', 't7', 't8'])
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $reject9b1 = DB::table('hc_accounts')
        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('soft_del', 'cnic updated')
        ->whereIn('trans_issues', ['t2', 't3', 't4', 't5', 't6', 't7', 't8', 't9'])
        ->where('batch_no', 'like', '%1%')
        ->whereIn('bdistricts.id', $ids)
        ->count();

    return response()->json([
        'batch1' => $this->summaryCount($s, 'debit', 't1'),
        'cr1b1' => $this->summaryCount($s, 'credit', 't1'),
        'rej2b1' => $reject2b1,
        'rej3b1' => $reject3b1,
        'rej4b1' => $reject4b1,
        'rej5b1' => $reject5b1,
        'rej6b1' => $reject6b1,
        'rej7b1' => $reject7b1,
        'rej8b1' => $reject8b1,
        'rej9b1' => $reject9b1,
        'deb2b1' => $this->summaryCount($s, 'debit', 't2'),
        'deb3b1' => $this->summaryCount($s, 'debit', 't3'),
        'deb4b1' => $this->summaryCount($s, 'debit', 't4'),
        'deb5b1' => $this->summaryCount($s, 'debit', 't5'),
        'deb6b1' => $this->summaryCount($s, 'debit', 't6'),
        'deb7b1' => $this->summaryCount($s, 'debit', 't7'),
        'deb8b1' => $this->summaryCount($s, 'debit', 't8'),
        'deb9b1' => $this->summaryCount($s, 'debit', 't9'),
        'cr2b1' => $this->summaryCount($s, 'credit', 't2'),
        'cr3b1' => $this->summaryCount($s, 'credit', 't3'),
        'cr4b1' => $this->summaryCount($s, 'credit', 't4'),
        'cr5b1' => $this->summaryCount($s, 'credit', 't5'),
        'cr6b1' => $this->summaryCount($s, 'credit', 't6'),
        'cr7b1' => $this->summaryCount($s, 'credit', 't7'),
        'cr8b1' => $this->summaryCount($s, 'credit', 't8'),
        'cr9b1' => $this->summaryCount($s, 'credit', 't9'),
    ]);
   }

   public function Batch2(Request $request)
   {
    $ids = $this->getDivisionDistrictIds();
    $s = $this->getDivisionTransSummaryMap($ids, 'Batch-2');

    $rej2b2 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't2')
        ->where('hc_accounts.batch_no', 'like', '%2%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej3b2 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->whereIn('hc_accounts.trans_issues', ['t2', 't3'])
        ->where('hc_accounts.batch_no', 'like', '%2%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej4b2 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->whereIn('hc_accounts.trans_issues', ['t2', 't3', 't4'])
        ->where('hc_accounts.batch_no', 'like', '%2%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej5b2 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->whereIn('hc_accounts.trans_issues', ['t2', 't3', 't4', 't5'])
        ->where('hc_accounts.batch_no', 'like', '%2%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej6b2 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->whereIn('hc_accounts.trans_issues', ['t2', 't3', 't4', 't5', 't6'])
        ->where('hc_accounts.batch_no', 'like', '%2%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej7b2 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->whereIn('hc_accounts.trans_issues', ['t2', 't3', 't4', 't5', 't6', 't7'])
        ->where('hc_accounts.batch_no', 'like', '%2%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej8b2 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->whereIn('hc_accounts.trans_issues', ['t2', 't3', 't4', 't5', 't6', 't7', 't8'])
        ->where('hc_accounts.batch_no', 'like', '%2%')
        ->whereIn('bdistricts.id', $ids)
        ->count();

    return response()->json([
        'rej2b2' => $rej2b2,
        'rej3b2' => $rej3b2,
        'rej4b2' => $rej4b2,
        'rej5b2' => $rej5b2,
        'rej6b2' => $rej6b2,
        'rej7b2' => $rej7b2,
        'rej8b2' => $rej8b2,
        'deb2b2' => $this->summaryCount($s, 'debit', 't2'),
        'deb3b2' => $this->summaryCount($s, 'debit', 't3'),
        'deb4b2' => $this->summaryCount($s, 'debit', 't4'),
        'deb5b2' => $this->summaryCount($s, 'debit', 't5'),
        'deb6b2' => $this->summaryCount($s, 'debit', 't6'),
        'deb7b2' => $this->summaryCount($s, 'debit', 't7'),
        'deb8b2' => $this->summaryCount($s, 'debit', 't8'),
        'cr2b2' => $this->summaryCount($s, 'credit', 't2'),
        'cr3b2' => $this->summaryCount($s, 'credit', 't3'),
        'cr4b2' => $this->summaryCount($s, 'credit', 't4'),
        'cr5b2' => $this->summaryCount($s, 'credit', 't5'),
        'cr6b2' => $this->summaryCount($s, 'credit', 't6'),
        'cr7b2' => $this->summaryCount($s, 'credit', 't7'),
        'cr8b2' => $this->summaryCount($s, 'credit', 't8'),
        'cr1b2' => $this->summaryCount($s, 'credit', 't1'),
        'batch2' => $this->summaryCount($s, 'debit', 't1'),
    ]);
   }
   
public function clickRejected(Request $request)
   {
    $user_division = Auth::user()->division;  // Example: 'Lahore Division'
    $batch1=DB::select("select id from bdistricts  where division_id = $user_division" );
    $ids = collect($batch1)->pluck('id')->toArray();
    $idString = implode(',', $ids);
    $type = $request->get('type', 't2'); // Default: only 't2'
// dd($type);
   if ($type === 't3') {
        $transIssuesCondition = "IN ('t2','t3')";
    } elseif ($type === 't4') {
        $transIssuesCondition  = "IN ('t2','t3','t4')";
    } elseif ($type === 't5') {
        $transIssuesCondition  = "IN ('t2','t3','t4','t5')";
     } elseif ($type === 't6') {
        $transIssuesCondition  = "IN ('t2','t3','t4','t5','t6')";
    } else {
        $transIssuesCondition = "= 't2'";
    }   
        // dd($transIssuesCondition);
    $rejected  = DB::SELECT("SELECT hc_accounts.name, father_spouse_name, hc_accounts.cnic, 
              hcbop_registrations.phone, beneficiary_status, batch_no, 
              bdistricts.name as district, btehsils.name as tehsil, 
              hc_accounts.created_at as date  
       FROM hc_accounts
       LEFT JOIN bdistricts ON hc_accounts.district = bdistricts.id
       LEFT JOIN divisions ON bdistricts.division_id = divisions.id
       LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
       LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
       WHERE hc_accounts.soft_del = 'cnic updated' and trans_issues $transIssuesCondition
       AND batch_no LIKE '%1%'
       AND bdistricts.id IN ($idString)
   ");
   return view('Director.rejected',compact('rejected','type'));
}


public function clickreject2(Request $request)
   {
    $user_division = Auth::user()->division;  // Example: 'Lahore Division'
    $batch1=DB::select("select id from bdistricts  where division_id = $user_division" );
    $ids = collect($batch1)->pluck('id')->toArray();
    $idString = implode(',', $ids); // You can also use auth()->user()->division if fixed per user
   $type = $request->get('type', 't2'); // Default: 't2'

    // Determine the trans_issues condition based on type
    if ($type === 't3') {
        $transIssuesCondition = "IN ('t2','t3')";
    } elseif ($type === 't4') {
        $transIssuesCondition  = "IN ('t2','t3','t4')";
    } elseif ($type === 't5') {
        $transIssuesCondition  = "IN ('t2','t3','t4','t5')";
    } else {
        $transIssuesCondition = "= 't2'";
    }
   
       // Rejection Count for Batch 2
    $rejected2 = DB::SELECT("SELECT hc_accounts.name, father_spouse_name, hc_accounts.cnic, hcbop_registrations.phone, beneficiary_status, batch_no, bdistricts.name as district, btehsils.name as tehsil, hc_accounts.created_at as date FROM hc_accounts 
           LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id 
           LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
           LEFT JOIN divisions ON bdistricts.division_id = divisions.id
           WHERE hc_accounts.soft_del = 'cnic updated' and trans_issues $transIssuesCondition
           AND batch_no LIKE '%2%' 
           AND bdistricts.id IN ($idString)");

           return view('Director.rejected2',compact('rejected2','type'));
   }

       // Batch 2 Limited Count (Max 25k)
      
   public function Himmatcard(Request $request)
{
     $user_division = Auth::user()->division;  // Example: 'Lahore Division'
    $batch1=DB::select("select id from bdistricts  where division_id = $user_division" );
    $ids = collect($batch1)->pluck('id')->toArray();
    $idString = implode(',', $ids);

    // 4️⃣ Run your big query with district filter
    $sql = "
            WITH batch1_valid_accounts AS (
    SELECT 
        accounts.id AS hc_account_id,
        accounts.pwdpinfos_id,
        accounts.district,
        accounts.tehsil,
        accounts.account_no
    FROM hc_accounts accounts
    JOIN hcbop_registrations hbr 
        ON accounts.pwdpinfos_id = hbr.pwdpinfos_id
    WHERE accounts.batch_no = 'Batch-1'
    AND (hbr.temp_block IS NULL OR hbr.temp_block <> 'Blocked Debit')
),

batch1_debits AS (
    SELECT 
        t.Accountnumber,
        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
    FROM pwd.account_transactions t
    WHERE t.transactiontype = 'debit'
    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') 
        BETWEEN '2024-09-01 00:00:00' AND '2025-01-01 00:00:00'
    GROUP BY t.Accountnumber
),

/* ✅ Batch-2 + Batch-3 + Batch-3-B accounts */
batch2_valid_accounts AS (
    SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil, ha.batch_no
    FROM hc_accounts ha
    JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    WHERE ha.batch_no IN ('Batch-2', 'Batch-3', 'Batch-3-B')
    AND htr.responseCode = '200'

    /* ✅ Batch wise date filters */
    AND (
        (ha.batch_no = 'Batch-2' AND htr.created_at >= '2024-08-01 00:00:00')
        OR
        (ha.batch_no = 'Batch-3' AND htr.created_at >= '2024-10-07 00:00:00')
        OR
        (ha.batch_no = 'Batch-3-B' AND htr.created_at >= '2026-01-01 00:00:00')
    )

    AND ha.pwdpinfos_id IN (
        SELECT pwdpinfos_id 
        FROM hcbop_topups 
        WHERE verification_date IS NOT NULL 
        AND soft_del IS NULL
    )

    AND ha.registrations_id NOT IN (
        SELECT id 
        FROM hcbop_registrations 
        WHERE temp_block LIKE 'Blocked Debit%'
    )
),

batch2_debits AS (
    SELECT
        t.Accountnumber,
        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
    FROM pwd.account_transactions t
    WHERE t.transactiontype = 'debit'
    AND (transaction_code != 'BLB' OR transaction_code IS NULL)
    GROUP BY t.Accountnumber
),

combined_data AS (
    SELECT 
        b1.district,
        b1.pwdpinfos_id
    FROM pwd.account_transactions t
    JOIN batch1_debits d1 
        ON t.Accountnumber = d1.Accountnumber 
        AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d1.last_entry_date
    JOIN batch1_valid_accounts b1 
        ON t.hc_account_id = b1.hc_account_id
    WHERE t.transactiontype = 'debit'

    UNION ALL

    SELECT 
        b2.district,
        b2.pwdpinfos_id
    FROM pwd.account_transactions t
    JOIN batch2_debits d2 
        ON t.Accountnumber = d2.Accountnumber 
        AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d2.last_entry_date
    JOIN batch2_valid_accounts b2 
        ON t.Accountnumber = b2.account_no
    WHERE t.transactiontype = 'debit'
),

distributed_final AS (
    SELECT
        district,
        COUNT(DISTINCT pwdpinfos_id) AS distributed_count
    FROM combined_data
    GROUP BY district
),

/* ✅ Successful Trans: Batch-1 + Batch-2 + Batch-3 + Batch-3-B */
successful_trans AS (
    SELECT
        hc_accounts.district AS district_id,
        COUNT(DISTINCT hc_accounts.pwdpinfos_id) AS cr
    FROM pwd.hcboptrans_responses
    LEFT JOIN hc_accounts 
        ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE (
        (batch_no = 'Batch-1' AND hcboptrans_responses.created_at < '2025-01-08 00:00:00')
        OR
        (batch_no = 'Batch-2' AND hcboptrans_responses.created_at >= '2024-08-01 00:00:00')
        OR
        (batch_no = 'Batch-3' AND hcboptrans_responses.created_at >= '2024-10-07 00:00:00')
        OR
        (batch_no = 'Batch-3-B' AND hcboptrans_responses.created_at >= '2026-01-01 00:00:00')
    )
    AND hcboptrans_responses.responseCode = '200'
    AND trans_send LIKE '%t1%'
    AND hc_accounts.registrations_id NOT IN (
        SELECT id FROM hcbop_registrations
        WHERE temp_block LIKE 'Blocked Debit%'
    )
    GROUP BY hc_accounts.district
),

district_data AS (
    SELECT
        bd.id AS district_id,
        bd.name AS district,
        dvs.id AS division_id,
        dvs.name AS division,
        COUNT(CASE 
            WHEN hv.verification_status = 'Verified' AND himmatcards.soft_del IS NULL
            THEN hv.pwdpinfos_id 
        END) AS verified_count,
        COALESCE(df.distributed_count, 0) AS distributed_count,
        COUNT(CASE 
            WHEN a.account_no IS NOT NULL AND f.pwdpinfos_id IS NOT NULL 
            THEN a.account_no 
        END) AS Open_account,
        COALESCE(st.cr, 0) AS cr,
        ROUND(
            CASE 
                WHEN COALESCE(st.cr, 0) > 0 THEN 
                    (1.0 * COALESCE(df.distributed_count, 0) * 100) / st.cr
                ELSE 0
            END, 
        2) AS distribution_percentage
    FROM himmatcards
    LEFT JOIN hc_accounts AS a ON himmatcards.pwdpinfos_id = a.pwdpinfos_id
    LEFT JOIN hc_verifier AS hv ON hv.pwdpinfos_id = himmatcards.pwdpinfos_id
    LEFT JOIN bdistricts AS bd ON bd.id = hv.district
    LEFT JOIN divisions AS dvs ON dvs.id = bd.division_id
    LEFT JOIN (
        SELECT pwdpinfos_id FROM fund_transactions
    ) AS f ON f.pwdpinfos_id = a.pwdpinfos_id
    LEFT JOIN successful_trans AS st ON st.district_id = bd.id
    LEFT JOIN distributed_final AS df ON df.district = bd.id
    WHERE
        bd.province_id = 1
        AND bd.name IS NOT NULL
        AND bd.name != ''
        AND bd.id NOT IN (41)
        AND bd.id IN ($idString)
    GROUP BY bd.id, bd.name, dvs.id, dvs.name, st.cr, df.distributed_count
    HAVING COUNT(CASE 
        WHEN hv.verification_status = 'Verified' 
        THEN hv.pwdpinfos_id 
    END) > 0
),

division_totals AS (
    SELECT
        division,
        'TOTAL' AS district,
        SUM(distributed_count) AS distributed_count,
        SUM(cr) AS cr,
        ROUND(
            CASE WHEN SUM(cr) > 0 
                THEN (1.0 * SUM(distributed_count) * 100) / SUM(cr)
                ELSE 0 END, 2
        ) AS distribution_percentage
    FROM district_data
    GROUP BY division
)

SELECT * FROM (
    SELECT 
        division,
        district,
        distributed_count,
        cr
    FROM division_totals

    UNION ALL

    SELECT 
        division,
        district,
        distributed_count,
        cr
    FROM district_data
) final
ORDER BY division, district

    ";
$result = DB::select($sql);
return view('allbatchcard', [
    'result' => $result
]);


}

public function Batch3(Request $request)
   {
    $ids = $this->getDivisionDistrictIds();
    $s = $this->getDivisionTransSummaryMap($ids, 'Batch-3');

    $rej1b3 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't1')
        ->where('hc_accounts.batch_no', 'like', '%3%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej2b3 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't2')
        ->where('hc_accounts.batch_no', 'like', '%3%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej3b3 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't3')
        ->where('hc_accounts.batch_no', 'like', '%3%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej4b3 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't4')
        ->where('hc_accounts.batch_no', 'like', '%3%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej5b3 = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't5')
        ->where('hc_accounts.batch_no', 'like', '%3%')
        ->whereIn('bdistricts.id', $ids)
        ->count();

    return response()->json([
        'rej1b3' => $rej1b3,
        'cr1b3' => $this->summaryCount($s, 'credit', 't1'),
        'batch3' => $this->summaryCount($s, 'debit', 't1'),
        'rej2b3' => $rej2b3,
        'cr2b3' => $this->summaryCount($s, 'credit', 't2'),
        'debit2b3' => $this->summaryCount($s, 'debit', 't2'),
        'rej3b3' => $rej3b3,
        'cr3b3' => $this->summaryCount($s, 'credit', 't3'),
        'debit3b3' => $this->summaryCount($s, 'debit', 't3'),
        'rej4b3' => $rej4b3,
        'cr4b3' => $this->summaryCount($s, 'credit', 't4'),
        'debit4b3' => $this->summaryCount($s, 'debit', 't4'),
        'rej5b3' => $rej5b3,
        'cr5b3' => $this->summaryCount($s, 'credit', 't5'),
        'debit5b3' => $this->summaryCount($s, 'debit', 't5'),
    ]);
   }

public function Batch3B(Request $request)
   {
    $ids = $this->getDivisionDistrictIds();
    $s = $this->getDivisionTransSummaryMap($ids, 'Batch-3-B');

    $rej1b3B = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't1')
        ->where('hc_accounts.batch_no', 'like', '%3-B%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej2b3B = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't2')
        ->where('hc_accounts.batch_no', 'like', '%3-B%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej3b3B = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't3')
        ->where('hc_accounts.batch_no', 'like', '%3-B%')
        ->whereIn('bdistricts.id', $ids)
        ->count();
    $rej4b3B = DB::table('hc_accounts')
        ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        ->where('hc_accounts.soft_del', '=', 'cnic updated')
        ->where('hc_accounts.trans_issues', 't4')
        ->where('hc_accounts.batch_no', 'like', '%3-B%')
        ->whereIn('bdistricts.id', $ids)
        ->count();

    return response()->json([
        'cr1b3B' => $this->summaryCount($s, 'credit', 't1'),
        'cr2b3B' => $this->summaryCount($s, 'credit', 't2'),
        'cr3b3B' => $this->summaryCount($s, 'credit', 't3'),
        'cr4b3B' => $this->summaryCount($s, 'credit', 't4'),
        'batch3B' => $this->summaryCount($s, 'debit', 't1'),
        'batch3B2' => $this->summaryCount($s, 'debit', 't2'),
        'batch3B3' => $this->summaryCount($s, 'debit', 't3'),
        'batch3B4' => $this->summaryCount($s, 'debit', 't4'),
        'rej2b3B' => $rej2b3B,
        'rej1b3B' => $rej1b3B,
        'rej3b3B' => $rej3b3B,
        'rej4b3B' => $rej4b3B,
    ]);
   }


    private function getDivisionDistrictIds()
    {
        $user_division = Auth::user()->division;
        return DB::table('bdistricts')
            ->where('division_id', $user_division)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Sum district_trans_summary counts for all districts in the user's division.
     */
    private function getDivisionTransSummaryMap(array $districtIds, $batchNo)
    {
        $map = ['credit' => [], 'debit' => []];

        if (empty($districtIds)) {
            return $map;
        }

        try {
            $districtKeys = collect($districtIds)
                ->flatMap(function ($id) {
                    return [$id, (string) $id];
                })
                ->unique()
                ->values()
                ->all();

            $rows = DB::table('district_trans_summary')
                ->where('batch_no', $batchNo)
                ->whereIn('district', $districtKeys)
                ->select('trans_tag', 'side', DB::raw('SUM(total_count) as total_count'))
                ->groupBy('trans_tag', 'side')
                ->get();

            foreach ($rows as $row) {
                $map[$row->side][$row->trans_tag] = (int) $row->total_count;
            }
        } catch (\Throwable $e) {
            \Log::warning('district_trans_summary read failed: ' . $e->getMessage());
        }

        return $map;
    }

    private function summaryCount(array $map, $side, $tag)
    {
        return $map[$side][$tag] ?? 0;
    }

}