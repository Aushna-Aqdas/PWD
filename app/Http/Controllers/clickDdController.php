<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\CnicRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\OldDataIssue;
use App\Models\HimmatRecord;
use App\Models\Pwdpinfo;
class clickDdController extends Controller
{
    private const DD_BATCHES = [
        '1'  => ['name' => 'Batch-1',   'blb' => false],
        '2'  => ['name' => 'Batch-2',   'blb' => false],
        '3A' => ['name' => 'Batch-3',   'blb' => true],
        '3B' => ['name' => 'Batch-3-B', 'blb' => true],
    ];

    public function trancheReport(Request $request, string $mode)
    {
        abort_unless(in_array($mode, ['topup', 'debit', 'rejected'], true), 404);

        $rules = [
            'batch'      => 'required|in:1,2,3A,3B',
            't'          => 'required|integer|min:1|max:30',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
        ];
        $request->validate($rules);

        $district = auth()->user()->district;
        abort_if(empty($district), 403, 'District not found');

        $cfg = self::DD_BATCHES[$request->input('batch')];
        $batch = $cfg['name'];
        $t = (int) $request->input('t');

        $start = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()->toDateTimeString()
            : null;
        $end = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->addDay()->startOfDay()->toDateTimeString()
            : null;

        if ($mode === 'rejected') {
            $tokens = [];
            for ($i = $t === 1 ? 1 : 2; $i <= $t; $i++) {
                $tokens[] = 't' . $i;
            }
            $in = implode(',', array_fill(0, count($tokens), '?'));

            $rejected = DB::select("
                SELECT hc_accounts.name, hc_accounts.father_spouse_name, hc_accounts.cnic,
                       hcbop_registrations.phone, hc_accounts.beneficiary_status, hc_accounts.batch_no,
                       bdistricts.name AS district, btehsils.name AS tehsil,
                       hc_accounts.created_at AS date,
                       hc_accounts.soft_del AS rejection_reason
                FROM hc_accounts
                LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
                LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district
                LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
                WHERE hc_accounts.soft_del = 'cnic updated'
                  AND hc_accounts.trans_issues IN ($in)
                  AND hc_accounts.batch_no = ?
                  AND hc_accounts.district = ?
            ", array_merge($tokens, [$batch, $district]));

            $type = 't' . $t;
            $modeTitle = $mode;
            if ($request->input('batch') === '2') {
                $rejected2 = $rejected;
                return view('Director.rejected2', [
                    'rejected2' => $rejected2,
                    'type' => $type,
                    'mode' => $modeTitle,
                    'batch' => $batch,
                ]);
            }

            return view('Director.rejected', [
                'rejected' => $rejected,
                'type' => $type,
                'mode' => $modeTitle,
                'batch' => $batch,
            ]);
        }

        $column = $t === 1 ? 'verification_date' : 'transactions' . $t;
        $tRegexp = 't' . $t . '([^0-9]|$)';
        $endSql = $end ? 'AND hcboptrans_responses.created_at < ?' : '';
        $startSql = $start ? 'AND hcboptrans_responses.created_at >= ?' : '';
        $blbSql = $cfg['blb']
            ? "AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d
                               WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate)"
            : '';
        $debitOnly = $mode === 'debit' ? "WHERE x.debit = 'Yes'" : '';

        $bindings = [$batch, $tRegexp];
        if ($start) {
            $bindings[] = $start;
        }
        if ($end) {
            $bindings[] = $end;
        }
        $bindings[] = $district;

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
                    INNER JOIN hcboptrans_responses
                        ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
                    LEFT JOIN hc_accounts
                        ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
                    LEFT JOIN bdistricts ON hc_accounts.district = bdistricts.id
                    LEFT JOIN guardians ON hc_accounts.pwdpinfos_id = guardians.pwdpinfos_id
                    LEFT JOIN pwdpinfos ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
                    WHERE hc_accounts.batch_no = ?
                      AND hc_accounts.trans_send REGEXP ?
                      AND hcbop_topups.`{$column}` IS NOT NULL
                      AND hcbop_topups.soft_del IS NULL
                      AND hcboptrans_responses.responseCode = '200'
                      AND hc_accounts.registrations_id NOT IN (
                            SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                      $startSql $endSql
                      AND hc_accounts.district = ?
                ) r
                WHERE r.rn = 1
            ) x
            $debitOnly
        ", $bindings);

        return view('Director.topupsbatch2', compact('topups', 'mode'));
    }

    public function crtr1b1()
    {
        ini_set('max_execution_time', 300);
        $user_district = auth()->user()->district;
        // $data                               = [];
        $data = DB::select("
            SELECT 
                hc_accounts.name,
                hc_accounts.father_spouse_name,
                hcboptrans_responses.cnic,
                bdistricts.name as district,
                btehsils.name as tehsil,
                beneficiary_status,
                hcbop_registrations.phone,
                hcboptrans_responses.created_at,
                hc_accounts.cardstatus 
            FROM pwd.hcboptrans_responses 
            LEFT JOIN hcbop_registrations 
                ON hcbop_registrations.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
            LEFT JOIN hc_accounts 
                ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id 
            LEFT JOIN bdistricts 
                ON bdistricts.id = hc_accounts.district
            LEFT JOIN btehsils 
                ON btehsils.id = hc_accounts.tehsil
            WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t1%' 
                AND hcboptrans_responses.created_at < '2025-01-08'
                AND hcboptrans_responses.responseCode LIKE '200'
                AND hc_accounts.district =$user_district");

        return view('Director.paidusers', compact('data'));
    }
    public function crtr2b1()
    {
        // Batch 2 کے Topups کی نئی Query
        $topups = DB::select("
                SELECT  hc_accounts.beneficiary_status,CASE 
    WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
         AND hc_accounts.beneficiary_status = 'self' 
        THEN pwdpinfos.phone

    WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
         AND hc_accounts.beneficiary_status = 'guardian' 
        THEN guardians.phoneno

    ELSE hc_accounts.phone
END as phone, hc_accounts.name,hc_accounts.father_spouse_name,hcboptrans_responses.cnic,bdistricts.name as district,btehsils.name as tehsil,hcboptrans_responses.created_at,batch_no
from
 pwd.hcbop_topups
inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join guardians on hc_accounts.pwdpinfos_id = guardians.pwdpinfos_id
left join pwdpinfos on hc_accounts.pwdpinfos_id = pwdpinfos.id
left join bdistricts on bdistricts.id =hc_accounts.district
left join btehsils on btehsils.id =hc_accounts.tehsil
WHERE batch_no = 'Batch-2' and hcbop_topups.soft_del is null 
AND  hcboptrans_responses.responseCode = '200'
and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.created_at <= '2025-03-26 00:00:00'
        ");

        return view('Director.topupsbatch2', compact('topups'));
    }
    public function crtr3b1(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
FROM pwd.hcbop_stats 
 LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
left join hc_accounts on hc_accounts.pwdpinfos_id= hcbop_stats.pwdpinfos_id 
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE
    hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
    and hcboptrans_responses.created_at >= '$start_date'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
    (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t3%' )
 AND hc_accounts.district =$user_district
 )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }
   public function crtr4b1(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
FROM pwd.hcbop_stats 
 LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
left join hc_accounts on hc_accounts.pwdpinfos_id= hcbop_stats.pwdpinfos_id 
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE
   hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
    and hcboptrans_responses.created_at >= '$start_date'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t4%' )
 AND hc_accounts.district =$user_district
  )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }
    public function crtr5b1(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
FROM pwd.hcbop_stats 
 LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
left join hc_accounts on hc_accounts.pwdpinfos_id= hcbop_stats.pwdpinfos_id 
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE
   hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
    and hcboptrans_responses.created_at >= '$start_date'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t5%' )
 AND hc_accounts.district =$user_district
  )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }
    public function crtr6b1(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
FROM pwd.hcbop_stats 
 LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
left join hc_accounts on hc_accounts.pwdpinfos_id= hcbop_stats.pwdpinfos_id 
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE
   hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null)
    and hcboptrans_responses.created_at >= '$start_date'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t6%' )
 AND hc_accounts.district =$user_district
  )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }
   public function cr2tr2b1(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
    FROM pwd.hcbop_stats
 LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
left join hc_accounts on hc_accounts.pwdpinfos_id= hcbop_stats.pwdpinfos_id 
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE  
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
    and hcboptrans_responses.created_at >= '$start_date'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t2%' )
 AND hc_accounts.district =$user_district
 )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }
   public function Debit(Request $request)
   {
       $user_district = auth()->user()->district;
    
       $start_date = $request->start_date;
   
       $debitData = DB::select("
           WITH valid_accounts AS (
               SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
               FROM hc_accounts AS ha
               JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
               JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
               WHERE ha.batch_no = 'Batch-1' AND trans_send LIKE '%t2%'
                  AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
                 AND ha.district =$user_district
                 AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                 and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
           ),
           subquery AS (
               SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
               FROM pwd.account_transactions AS t
               JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
               WHERE t.transactiontype = 'debit'
                 AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
               GROUP BY t.Accountnumber
           )
           SELECT DISTINCT va.pwdpinfos_id,name,fatherorhusband_name,hr.cnic,tehsil,district,phone,'Batch-1' AS BATCH
           FROM pwd.account_transactions AS t
           JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
           JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
           JOIN hcbop_registrations AS hr ON hr.pwdpinfos_id = va.pwdpinfos_id
           WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit', compact('debitData'));
   }
      public function Debitb1t3(Request $request)
   {
       $user_district = auth()->user()->district;
    
       $start_date = $request->start_date;
       $end_date = $request->end_date;
   
       $debitData = DB::select("
           WITH valid_accounts AS (
               SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
               FROM hc_accounts AS ha
               JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
               JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
               WHERE ha.batch_no = 'Batch-1' AND trans_send LIKE '%t3%'
                  AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
                 AND ha.district =$user_district
                 AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                 and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
           ),
           subquery AS (
               SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
               FROM pwd.account_transactions AS t
               JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
               WHERE t.transactiontype = 'debit'
                 AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
               GROUP BY t.Accountnumber
           )
           SELECT DISTINCT va.pwdpinfos_id, name,fatherorhusband_name,hr.cnic,tehsil,district,phone,'Batch-1' AS BATCH
           FROM pwd.account_transactions AS t
           JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
           JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
           JOIN hcbop_registrations AS hr ON hr.pwdpinfos_id = va.pwdpinfos_id
           WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit', compact('debitData'));
   }
      public function Debitb1t4(Request $request)
   {
       $user_district = auth()->user()->district;
    
       $start_date = $request->start_date;
   
       $debitData = DB::select("
           WITH valid_accounts AS (
               SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
               FROM hc_accounts AS ha
               JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
               JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
               WHERE ha.batch_no = 'Batch-1' AND trans_send LIKE '%t4%'
                AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
                 AND ha.district =$user_district
                 AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                 and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
           ),
           subquery AS (
               SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
               FROM pwd.account_transactions AS t
               JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
               WHERE t.transactiontype = 'debit'
                 AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
               GROUP BY t.Accountnumber
           )
           SELECT DISTINCT va.pwdpinfos_id, name,fatherorhusband_name,hr.cnic,tehsil,district,phone,'Batch-1' AS BATCH
           FROM pwd.account_transactions AS t
           JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
           JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
           JOIN hcbop_registrations AS hr ON hr.pwdpinfos_id = va.pwdpinfos_id
           WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit', compact('debitData'));
   }
   public function Debitb1t5(Request $request)
   {
       $user_district = auth()->user()->district;
    
       $start_date = $request->start_date;
   
       $debitData = DB::select("
           WITH valid_accounts AS (
               SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
               FROM hc_accounts AS ha
               JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
               JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
               WHERE ha.batch_no = 'Batch-1' AND trans_send LIKE '%t5%'
                AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
                 AND ha.district =$user_district
                 AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                 and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
           ),
           subquery AS (
               SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
               FROM pwd.account_transactions AS t
               JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
               WHERE t.transactiontype = 'debit'
                 AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
               GROUP BY t.Accountnumber
           )
           SELECT DISTINCT va.pwdpinfos_id, name,fatherorhusband_name,hr.cnic,tehsil,district,phone,'Batch-1' AS BATCH
           FROM pwd.account_transactions AS t
           JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
           JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
           JOIN hcbop_registrations AS hr ON hr.pwdpinfos_id = va.pwdpinfos_id
           WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit', compact('debitData'));
   }
      public function Debitb1t6(Request $request)
   {
       $user_district = auth()->user()->district;
    
       $start_date = $request->start_date;
   
       $debitData = DB::select("
           WITH valid_accounts AS (
               SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
               FROM hc_accounts AS ha
               JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
               JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
               WHERE ha.batch_no = 'Batch-1' AND trans_send LIKE '%t6%'
                AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
                 AND ha.district =$user_district
                 AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                 and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
           ),
           subquery AS (
               SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
               FROM pwd.account_transactions AS t
               JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
               WHERE t.transactiontype = 'debit'
                 AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
               GROUP BY t.Accountnumber
           )
           SELECT DISTINCT va.pwdpinfos_id, name,fatherorhusband_name,hr.cnic,tehsil,district,phone,'Batch-1' AS BATCH
           FROM pwd.account_transactions AS t
           JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
           JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
           JOIN hcbop_registrations AS hr ON hr.pwdpinfos_id = va.pwdpinfos_id
           WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit', compact('debitData'));
   }
   public function getRejected(Request $request)
   {
       $user_district = auth()->user()->district;
       $type = $request->get('type', 't2'); // Default: only 't2'
   
       if ($type === 't3') {
        $transIssuesCondition = "IN ('t2','t3')";
    } elseif ($type === 't4') {
        $transIssuesCondition  = "IN ('t2','t3','t4')";
    } elseif ($type === 't5') {
        $transIssuesCondition  = "IN ('t2','t3','t4','t5')";
     } elseif ($type === 't6') {
        $transIssuesCondition  = "IN ('t2','t3','t4','t5','t6')";
    } elseif ($type === 't7') {
        $transIssuesCondition  = "IN ('t2','t3','t4','t5','t6','t7')";
    } elseif ($type === 't8') {
        $transIssuesCondition  = "IN ('t2','t3','t4','t5','t6','t7','t8')";
    } else {
        $transIssuesCondition = "= 't2'";
    }
       $rejected = DB::SELECT("
       SELECT hc_accounts.name, father_spouse_name, hc_accounts.cnic, 
              hcbop_registrations.phone, beneficiary_status, batch_no, 
              bdistricts.name as district, btehsils.name as tehsil, 
              hc_accounts.created_at as date,hc_accounts.soft_del AS rejection_reason  
       FROM hc_accounts
       LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
       LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district 
       LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
       WHERE hc_accounts.soft_del = 'cnic updated' and trans_issues $transIssuesCondition
       AND batch_no LIKE '%1%'
       AND hc_accounts.district =$user_district
   ");
   
   
       return view('Director.rejected',compact('rejected','type'));
   }
   

   public function getBatch2Data(Request $request)
{
    $user_district = auth()->user()->district;
    $s = $this->getDistrictTransSummaryMap($user_district, 'Batch-1');

    $rej2b1 = DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->where('trans_issues', 't2')
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();
   $rej3b1= DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->whereIn('trans_issues', ['t2', 't3'])
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();
   $rej4b1= DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->whereIn('trans_issues', ['t2', 't3','t4'])
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();
    $rej5b1= DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->whereIn('trans_issues', ['t2', 't3','t4','t5'])
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();
    $rej6b1= DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->whereIn('trans_issues', ['t2', 't3','t4','t5','t6'])
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();
   $rej7b1= DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->whereIn('trans_issues', ['t2', 't3','t4','t5','t6','t7'])
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();
    $rej8b1= DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->whereIn('trans_issues', ['t2', 't3','t4','t5','t6','t7','t8'])
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();
    $rej9b1= DB::table('hc_accounts')
   ->where('soft_del', 'cnic updated')
   ->whereIn('trans_issues', ['t2', 't3','t4','t5','t6','t7','t8','t9'])
   ->where('batch_no', 'like', '%1%')
   ->where('district', $user_district) 
   ->count();

    return response()->json([
        'rej2b1' => $rej2b1,
        'rej3b1' => $rej3b1,
        'rej4b1' => $rej4b1,
        'rej5b1' => $rej5b1,
        'rej6b1' => $rej6b1,
        'rej7b1' => $rej7b1,
        'rej8b1' => $rej8b1,
        'rej9b1' => $rej9b1,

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

        'cr1b1' => $this->summaryCount($s, 'credit', 't1'),
        'batch1'=> $this->summaryCount($s, 'debit', 't1')
    ]);
}

public function getBatch3Data(Request $request)
{
    $user_district = auth()->user()->district;
    $s = $this->getDistrictTransSummaryMap($user_district, 'Batch-2');

    $rej2b2 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't2')
        ->where('batch_no', 'like', '%2%')
        ->where('district', $user_district)
        ->count();
    $rej3b2 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
       ->whereIn('trans_issues', ['t2', 't3'])
        ->where('batch_no', 'like', '%2%')
        ->where('district', $user_district)
        ->count();
    $rej4b2 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
       ->whereIn('trans_issues', ['t2', 't3', 't4'])
        ->where('batch_no', 'like', '%2%')
        ->where('district', $user_district)
        ->count();
    $rej5b2 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
       ->whereIn('trans_issues', ['t2', 't3', 't4', 't5'])
        ->where('batch_no', 'like', '%2%')
        ->where('district', $user_district)
        ->count();
    $rej6b2 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
       ->whereIn('trans_issues', ['t2', 't3', 't4', 't5', 't6'])
        ->where('batch_no', 'like', '%2%')
        ->where('district', $user_district)
        ->count();
            $rej7b2 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
       ->whereIn('trans_issues', ['t2', 't3', 't4', 't5', 't6', 't7'])
        ->where('batch_no', 'like', '%2%')
        ->where('district', $user_district)
        ->count();
            $rej8b2 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
       ->whereIn('trans_issues', ['t2', 't3', 't4', 't5', 't6', 't7', 't8'])
        ->where('batch_no', 'like', '%2%')
        ->where('district', $user_district)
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
        'batch2'=> $this->summaryCount($s, 'debit', 't1')
    ]);
}
public function getBatch4Data(Request $request)
{
    $user_district = auth()->user()->district;
    $s = $this->getDistrictTransSummaryMap($user_district, 'Batch-3');

    $rej1b3 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't1')
        ->where('batch_no', 'like', '%3%')
        ->where('district', $user_district)
        ->count();
  $rej2b3 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't2')
        ->where('batch_no', 'like', '%3%')
        ->where('district', $user_district)
        ->count();
         $rej3b3 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't3')
        ->where('batch_no', 'like', '%3%')
        ->where('district', $user_district)
        ->count();
         $rej4b3 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't4')
        ->where('batch_no', 'like', '%3%')
        ->where('district', $user_district)
        ->count();
         $rej5b3 = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't5')
        ->where('batch_no', 'like', '%3%')
        ->where('district', $user_district)
        ->count();

    return response()->json([
         'cr1b3' => $this->summaryCount($s, 'credit', 't1'),
        'cr2b3' => $this->summaryCount($s, 'credit', 't2'),
        'cr3b3'=> $this->summaryCount($s, 'credit', 't3'),
        'cr4b3' => $this->summaryCount($s, 'credit', 't4'),
        'cr5b3' => $this->summaryCount($s, 'credit', 't5'),
        'deb1b3' => $this->summaryCount($s, 'debit', 't1'),
        'deb2b3' => $this->summaryCount($s, 'debit', 't2'),
        'deb3b3' => $this->summaryCount($s, 'debit', 't3'),
        'deb4b3' => $this->summaryCount($s, 'debit', 't4'),
        'deb5b3' => $this->summaryCount($s, 'debit', 't5'),
         'rej1b3' => $rej1b3,
        'rej2b3' => $rej2b3,
        'rej3b3' => $rej3b3,
        'rej4b3' => $rej4b3,
        'rej5b3' => $rej5b3
    
    ]);
}
public function getBatch4DataB(Request $request)
{
    $user_district = auth()->user()->district;
    $s = $this->getDistrictTransSummaryMap($user_district, 'Batch-3-B');

    $rej1b3B = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't1')
        ->where('batch_no', 'like', '%3-B%')
        ->where('district', $user_district)
        ->count();
      $rej2b3B = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't2')
        ->where('batch_no', 'like', '%3-B%')
        ->where('district', $user_district)
        ->count();

    $rej3b3B = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't3')
        ->where('batch_no', 'like', '%3-B%')
        ->where('district', $user_district)
        ->count();
    $rej4b3B = DB::table('hc_accounts')
        ->where('soft_del', 'cnic updated')
        ->where('trans_issues', 't4')
        ->where('batch_no', 'like', '%3-B%')
        ->where('district', $user_district)
        ->count();

    return response()->json([
        'cr1b3B' => $this->summaryCount($s, 'credit', 't1'),
        'cr2b3B' => $this->summaryCount($s, 'credit', 't2'),
        'cr3b3B' => $this->summaryCount($s, 'credit', 't3'),
        'cr4b3B' => $this->summaryCount($s, 'credit', 't4'),
        'deb1b3B' => $this->summaryCount($s, 'debit', 't1'),
        'deb2b3B' => $this->summaryCount($s, 'debit', 't2'),
        'deb3b3B' => $this->summaryCount($s, 'debit', 't3'),
        'deb4b3B' => $this->summaryCount($s, 'debit', 't4'),
        'rej1b3B' => $rej1b3B,
        'rej2b3B' => $rej2b3B,
        'rej3b3B' => $rej3b3B,
        'rej4b3B' => $rej4b3B
    ]);
}

public function succestopup2()
{
    $user_district = auth()->user()->district;
    $topups2 = DB::select(" WITH ranked as (
 SELECT hcbop_registrations.name,hcbop_registrations.phone,father_spouse_name,hcbop_registrations.tehsil,hcbop_registrations.district,hcboptrans_responses.created_at,batch_no,hcboptrans_responses.cnic ,
 ROW_NUMBER() OVER (PARTITION BY hc_accounts.pwdpinfos_id ORDER BY hcboptrans_responses.created_at DESC) AS rn
 FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
right join hcbop_registrations on hcbop_registrations.id = hc_accounts.registrations_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t1%' and hc_accounts.district=$user_district  and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
 AND 
          hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
          and hcboptrans_responses.created_at >= '2024-08-01 00:00:00'
)
select * from ranked where rn = '1'
");
    return view('Director.succesfultopup3', compact('topups2'));
}

public function getRejectTransactions2(Request $request)
{
    $user_district = auth()->user()->district;
     $type = $request->get('type', 't2'); // Default: only 't2'
   
    if ($type === 't3') {
        $transIssuesCondition = "IN ('t2','t3')";
    } elseif ($type === 't4') {
        $transIssuesCondition = "IN ('t2','t3','t4')";
    } elseif ($type === 't5') {
        $transIssuesCondition = "IN ('t2','t3','t4','t5')";
    } elseif ($type === 't6') {
        $transIssuesCondition = "IN ('t2','t3','t4','t5','t6')";
    } elseif ($type === 't7') {
        $transIssuesCondition = "IN ('t2','t3','t4','t5','t6','t7')";
    } elseif ($type === 't8') {
        $transIssuesCondition = "IN ('t2','t3','t4','t5','t6','t7','t8')";
    } else {
        $transIssuesCondition = "= 't2'";
    }

    $rejected2 = DB::SELECT("SELECT hc_accounts.name, father_spouse_name, hc_accounts.cnic, hcbop_registrations.phone, beneficiary_status, batch_no, bdistricts.name as district, btehsils.name as tehsil, hc_accounts.created_at as date,hc_accounts.soft_del AS rejection_reason
     FROM hc_accounts LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil WHERE hc_accounts.soft_del = 'cnic updated' and trans_issues $transIssuesCondition AND batch_no LIKE '%2%' and hc_accounts.district=$user_district");

    return view('Director.rejected2',compact('rejected2','type'));
}
public function Debit2(Request $request)
   {
    $user_district = auth()->user()->district;
     $start_date = $request->start_date;

       $debitData2 = DB::select("
          WITH valid_accounts AS (
    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts ha
    JOIN hcboptrans_responses htr
        ON ha.pwdpinfos_id = htr.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t2%'
       AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
        AND ha.pwdpinfos_id IN (
            SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
        )
       and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
    and ha.district=$user_district
), subquery AS (
    SELECT
        t.Accountnumber,
        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
    FROM pwd.account_transactions t
    JOIN valid_accounts va
        ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit'
        AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
    GROUP BY t.Accountnumber
)
SELECT DISTINCT va.pwdpinfos_id, name,tehsil,district,phone,fatherorhusband_name,hcbop_registrations.cnic,'Batch-2' AS BATCH
FROM pwd.account_transactions t
JOIN subquery s
    ON t.Accountnumber = s.Accountnumber
    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts va
    ON t.Accountnumber = va.account_no
    inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype='debit'
       ");
   
       return view('Director.debit2', compact('debitData2'));
   }
  public function Debitb2t3(Request $request)
   {
    $user_district = auth()->user()->district;
     $start_date = $request->start_date;

       $debitData2 = DB::select("
          WITH valid_accounts AS (
    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts ha
    JOIN hcboptrans_responses htr
        ON ha.pwdpinfos_id = htr.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t3%'
        AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
        AND ha.pwdpinfos_id IN (
            SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
        )
       and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
    and ha.district=$user_district
), subquery AS (
    SELECT
        t.Accountnumber,
        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
    FROM pwd.account_transactions t
    JOIN valid_accounts va
        ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit'
        AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
    GROUP BY t.Accountnumber
)
SELECT DISTINCT va.pwdpinfos_id, name,tehsil,district,phone,fatherorhusband_name,hcbop_registrations.cnic,'Batch-2' AS BATCH
FROM pwd.account_transactions t
JOIN subquery s
    ON t.Accountnumber = s.Accountnumber
    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts va
    ON t.Accountnumber = va.account_no
    inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype='debit'
       ");
   
       return view('Director.debit2', compact('debitData2'));
   }
    public function Debitb2t4(Request $request)
   {
    $user_district = auth()->user()->district;
     $start_date = $request->start_date;

       $debitData2 = DB::select("
          WITH valid_accounts AS (
    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts ha
    JOIN hcboptrans_responses htr
        ON ha.pwdpinfos_id = htr.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t4%'
        AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
        AND ha.pwdpinfos_id IN (
            SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
        )
       and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
    and ha.district=$user_district
), subquery AS (
    SELECT
        t.Accountnumber,
        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
    FROM pwd.account_transactions t
    JOIN valid_accounts va
        ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit'
        AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
    GROUP BY t.Accountnumber
)
SELECT DISTINCT va.pwdpinfos_id, name,tehsil,district,phone,fatherorhusband_name,hcbop_registrations.cnic,'Batch-2' AS BATCH
FROM pwd.account_transactions t
JOIN subquery s
    ON t.Accountnumber = s.Accountnumber
    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts va
    ON t.Accountnumber = va.account_no
    inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype='debit'
       ");
   
       return view('Director.debit2', compact('debitData2'));
   }
 public function Debitb2t5(Request $request)
   {
    $user_district = auth()->user()->district;
     $start_date = $request->start_date;

       $debitData2 = DB::select("
          WITH valid_accounts AS (
    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts ha
    JOIN hcboptrans_responses htr
        ON ha.pwdpinfos_id = htr.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t5%'
        AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'
        AND ha.pwdpinfos_id IN (
            SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
        )
       and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
    and ha.district=$user_district
), subquery AS (
    SELECT
        t.Accountnumber,
        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
    FROM pwd.account_transactions t
    JOIN valid_accounts va
        ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit'
        AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
    GROUP BY t.Accountnumber
)
SELECT DISTINCT va.pwdpinfos_id, name,tehsil,district,phone,fatherorhusband_name,hcbop_registrations.cnic,'Batch-2' AS BATCH
FROM pwd.account_transactions t
JOIN subquery s
    ON t.Accountnumber = s.Accountnumber
    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts va
    ON t.Accountnumber = va.account_no
    inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype='debit'
       ");
        return view('Director.debit2', compact('debitData2'));
   }
   public function Batch2(Request $request)
   {
    $user_district = auth()->user()->district;
       // Batch 2 کے Topups کی نئی Query
    $start_date = $request->start_date;
       $topups = DB::select("
WITH ranked AS (
               SELECT 
                hc_accounts.beneficiary_status,CASE 
   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'self' 
       THEN pwdpinfos.phone

   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'guardian' 
       THEN guardians.phoneno

   ELSE hc_accounts.phone
END as phone, hc_accounts.name,hc_accounts.father_spouse_name,hcboptrans_responses.cnic,bdistricts.name as district,btehsils.name as tehsil,hcboptrans_responses.created_at,batch_no,
 ROW_NUMBER() OVER (
            PARTITION BY hc_accounts.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
from
pwd.hcbop_topups
inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
left join guardians on hc_accounts.pwdpinfos_id = guardians.pwdpinfos_id
left join pwdpinfos on hc_accounts.pwdpinfos_id = pwdpinfos.id
left join bdistricts on bdistricts.id =hc_accounts.district
left join btehsils on btehsils.id =hc_accounts.tehsil
WHERE batch_no = 'Batch-2'  AND trans_send LIKE '%t2%' and hc_accounts.district='$user_district' and hcbop_topups.soft_del is null 
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and 
hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
and hcboptrans_responses.created_at >= '$start_date'
)
SELECT * FROM ranked
WHERE rn = 1
       ");

       return view('Director.topupsbatch2', compact('topups'));
   }
   public function Batcht3(Request $request)
   {
    $user_district = auth()->user()->district;
       // Batch 2 کے Topups کی نئی Query
    $start_date = $request->start_date;
       $topups = DB::select("
       WITH ranked AS (
               SELECT  
               hc_accounts.beneficiary_status,CASE 
   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'self' 
       THEN pwdpinfos.phone

   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'guardian' 
       THEN guardians.phoneno

   ELSE hc_accounts.phone
END as phone, hc_accounts.name,hc_accounts.father_spouse_name,hcboptrans_responses.cnic,bdistricts.name as district,btehsils.name as tehsil,hcboptrans_responses.created_at,batch_no,
 ROW_NUMBER() OVER (
            PARTITION BY hc_accounts.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn 
from
pwd.hcbop_topups
inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
left join guardians on hc_accounts.pwdpinfos_id = guardians.pwdpinfos_id
left join pwdpinfos on hc_accounts.pwdpinfos_id = pwdpinfos.id
left join bdistricts on bdistricts.id =hc_accounts.district
left join btehsils on btehsils.id =hc_accounts.tehsil
WHERE batch_no = 'Batch-2'  AND trans_send LIKE '%t3%' and hc_accounts.district='$user_district' and hcbop_topups.soft_del is null 
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
and hcboptrans_responses.created_at >= ' $start_date'
)
SELECT * FROM ranked
WHERE rn = 1 
       ");

       return view('Director.topupsbatch2', compact('topups'));
   }

    public function Batcht4(Request $request)
   {
    $user_district = auth()->user()->district;
       // Batch 2 کے Topups کی نئی Query
    $start_date = $request->start_date;
       $topups = DB::select("
       WITH ranked AS (
               SELECT  
               hc_accounts.beneficiary_status,CASE 
   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'self' 
       THEN pwdpinfos.phone

   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'guardian' 
       THEN guardians.phoneno

   ELSE hc_accounts.phone
END as phone, hc_accounts.name,hc_accounts.father_spouse_name,hcboptrans_responses.cnic,bdistricts.name as district,btehsils.name as tehsil,hcboptrans_responses.created_at,batch_no,
 ROW_NUMBER() OVER (
            PARTITION BY hc_accounts.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn 
from
pwd.hcbop_topups
inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
left join guardians on hc_accounts.pwdpinfos_id = guardians.pwdpinfos_id
left join pwdpinfos on hc_accounts.pwdpinfos_id = pwdpinfos.id
left join bdistricts on bdistricts.id =hc_accounts.district
left join btehsils on btehsils.id =hc_accounts.tehsil
WHERE batch_no = 'Batch-2'  AND trans_send LIKE '%t4%' and hc_accounts.district='$user_district' and hcbop_topups.soft_del is null 
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
and hcboptrans_responses.created_at >= ' $start_date'
)
SELECT * FROM ranked
WHERE rn = 1 
       ");

       return view('Director.topupsbatch2', compact('topups'));
   }

    public function Batcht5(Request $request)
   {
    $user_district = auth()->user()->district;
       // Batch 2 کے Topups کی نئی Query
    $start_date = $request->start_date;
       $topups = DB::select("
       WITH ranked AS (
               SELECT  
               hc_accounts.beneficiary_status,CASE 
   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'self' 
       THEN pwdpinfos.phone

   WHEN (hc_accounts.phone IS NULL OR hc_accounts.phone = 'N/A') 
        AND hc_accounts.beneficiary_status = 'guardian' 
       THEN guardians.phoneno

   ELSE hc_accounts.phone
END as phone, hc_accounts.name,hc_accounts.father_spouse_name,hcboptrans_responses.cnic,bdistricts.name as district,btehsils.name as tehsil,hcboptrans_responses.created_at,batch_no,
 ROW_NUMBER() OVER (
            PARTITION BY hc_accounts.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn 
from
pwd.hcbop_topups
inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
left join guardians on hc_accounts.pwdpinfos_id = guardians.pwdpinfos_id
left join pwdpinfos on hc_accounts.pwdpinfos_id = pwdpinfos.id
left join bdistricts on bdistricts.id =hc_accounts.district
left join btehsils on btehsils.id =hc_accounts.tehsil
WHERE batch_no = 'Batch-2'  AND trans_send LIKE '%t5%' and hc_accounts.district='$user_district' and hcbop_topups.soft_del is null 
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
and hcboptrans_responses.created_at >= ' $start_date'
)
SELECT * FROM ranked
WHERE rn = 1 
       ");

       return view('Director.topupsbatch2', compact('topups'));
   }

   public function cr1tr1b3(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
and hcboptrans_responses.created_at >= '$start_date'
and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null))

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like 't1%'  AND hc_accounts.district =$user_district and soft_del is null)
        )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }

   public function cr2tr2b3(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
and hcboptrans_responses.created_at >= '$start_date'
and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null))

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t2%'  AND hc_accounts.district =$user_district and soft_del is null)
        )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }
    public function Debitb1t1b3(Request $request)
   {
    $user_district = auth()->user()->district;
     $start_date = $request->start_date;

       $debitData2 = DB::select("
WITH valid_accounts AS (
     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts AS ha
    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-3' AND trans_send LIKE '%t1%'
    AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'

    AND ha.pwdpinfos_id IN (
        SELECT pwdpinfos_id
        FROM hcbop_topups
        WHERE soft_del IS NULL
    )
   and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
and ha.district=$user_district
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
SELECT DISTINCT va.pwdpinfos_id, name,tehsil,district,phone,fatherorhusband_name,hcbop_registrations.cnic,'Batch 3-A' AS BATCH
FROM pwd.account_transactions AS t
JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit3', compact('debitData2'));
   }

   public function Debitb2t2b3(Request $request)
   {
    $user_district = auth()->user()->district;
     $start_date = $request->start_date;

       $debitData2 = DB::select("
WITH valid_accounts AS (
     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts AS ha
    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-3' AND trans_send LIKE '%t2%'
    AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'

    AND ha.pwdpinfos_id IN (
        SELECT pwdpinfos_id
        FROM hcbop_topups
        WHERE soft_del IS NULL
    )
   and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
and ha.district=$user_district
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
SELECT DISTINCT va.pwdpinfos_id, name,tehsil,district,phone,fatherorhusband_name,hcbop_registrations.cnic,'Batch 3-A' AS BATCH
FROM pwd.account_transactions AS t
JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit3', compact('debitData2'));
   }

   public function cr1tr1b3B(Request $request)
    {
        $user_district = auth()->user()->district;
        $start_date = $request->start_date;
        $topups = DB::select("
WITH ranked_data AS (
    SELECT 
        hc_accounts.name,
        father_spouse_name,
        hc_accounts.phone,
        hcbop_stats.cnic,
        beneficiary_status,
        bdistricts.name AS district,
        btehsils.name AS tehsil,
        hcboptrans_responses.created_at AS date,
        hcbop_stats.pwdpinfos_id,
        ROW_NUMBER() OVER (
            PARTITION BY hcbop_stats.pwdpinfos_id 
            ORDER BY hcboptrans_responses.created_at DESC
        ) AS rn
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join bdistricts on bdistricts.id = hc_accounts.district left join btehsils on btehsils.id = hc_accounts.tehsil 
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
and hcboptrans_responses.created_at >= '$start_date'
and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null))

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like 't1%'  AND hc_accounts.district =$user_district and soft_del is null)
        )

SELECT 
    name, father_spouse_name, phone, cnic, beneficiary_status,
    district, tehsil, date
FROM ranked_data
WHERE rn = 1");
        return view('Director.succesfultopup', compact('topups'));
   }

   public function Debitb1t1b3B(Request $request)
   {
    $user_district = auth()->user()->district;
     $start_date = $request->start_date;

       $debitData2 = DB::select("
WITH valid_accounts AS (
     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts AS ha
    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-3-B' AND trans_send LIKE '%t1%'
    AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
      and htr.created_at >= '$start_date' and htr.responseCode ='200'

    AND ha.pwdpinfos_id IN (
        SELECT pwdpinfos_id
        FROM hcbop_topups
        WHERE soft_del IS NULL
    )
   and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
and ha.district=$user_district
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
SELECT DISTINCT va.pwdpinfos_id, name,tehsil,district,phone,fatherorhusband_name,hcbop_registrations.cnic,'Batch 3-B' AS BATCH
FROM pwd.account_transactions AS t
JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
inner join hcbop_topups on va.pwdpinfos_id = hcbop_topups.pwdpinfos_id
inner join hcbop_registrations on hcbop_topups.registrations_id = hcbop_registrations.id
WHERE t.transactiontype = 'debit'
       ");
   
       return view('Director.debit3B', compact('debitData2'));
   }
//     public function index()
//     {
//         $user = Auth::user();

//         if (!$user->district) {
//             return redirect()->route('dashboard')->with('error', 'Your District is not assigned!');
//         }

//    $records = CnicRecord::select('cnic_records.*','bdistricts.name as dis', 'himmatcard_issues.name', 'himmatcard_issues.phone')
//     ->leftJoin('himmatcard_issues', 'cnic_records.cnic', '=', 'himmatcard_issues.cnic')
//     ->leftJoin('bdistricts', 'cnic_records.district', '=', 'bdistricts.id')
//     ->where('cnic_records.district', $user->district)
//     ->latest()
//     ->paginate(25);
//         return view('DD.cnicDashboard', compact('records'));
//     }

public function store1data(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'cnic'         => ['required', 'size:13', 'regex:/^\d{13}$/'],
        'user_remarks'  => 'nullable|string|max:1000',
        'admin_remarks' => 'nullable|string|max:1000',
        'is_verified'   => 'required|in:0,1',
        'status'        => 'required|in:pending,in_progress,complete',
    ]);

    $cnic = preg_replace('/\D/', '', $request->cnic);

    // آفیشل سٹیٹس چیک کرو
    $official = $this->fetchOfficialHimmatCardStatus($cnic);

    // himmatcard_issues میں سیو کرو
    DB::table('himmatcard_issues')->updateOrInsert(
        ['cnic' => $cnic],
        [
            'name'             => $official['name'] ?? 'نام نہیں ملا',
            'phone'            => $official['phone'] ?? 'فون نہیں ملا',
            'issue_status'     => $official['message'],
            'rejection_reason' => $official['rejection_reason'] ?? null,
            'is_eligible'      => $official['eligible'] ?? false,
            'card_issued'      => $official['card_issued'] ?? false,
            'batch_no'         => $official['batch_no'] ?? null,
            'payment_details'  => isset($official['payments']) ? json_encode($official['payments']) : null,
            'checked_at'       => now(),
            'updated_at'       => now(),
        ]
    );

    $record = CnicRecord::where('cnic', $cnic)
                        ->where('district', $user->district)
                        ->first();

    if ($record) {
        if ($record->user_remarks !== $request->user_remarks) {
            OldDataIssue::create([
                'cnic'              => $record->cnic,
                'old_user_remarks'  => $record->user_remarks,
                'record_id'         => $record->id,
                'edited_by'         => Auth::id(),
            ]);
        }

        // صرف update کرو
        $record->update([
            'user_remarks'  => $request->user_remarks,
            'admin_remarks' => $request->admin_remarks ?? $record->admin_remarks,
            'is_verified'   => $request->is_verified,
            'status'        => $request->status,
            'user_id'       => $user->id,
        ]);

        $msg = "CNIC {$cnic} اپ ڈیٹ ہو گیا!";
    } else {
        // نیا ریکارڈ
        CnicRecord::create([
            'cnic'          => $cnic,
            'user_remarks'  => $request->user_remarks,
            'admin_remarks' => $request->admin_remarks,
            'is_verified'   => $request->is_verified,
            'status'        => $request->status,
            'district'      => $user->district,
            'user_id'       => $user->id,
            'submitted'     => 1,
        ]);
        $msg = "نیا CNIC {$cnic} کامیابی سے ایڈ ہو گیا!";
    }

    $fullMsg = $msg . " | آفیشل سٹیٹس: " . $official['message'];
    return back()->with('success', $fullMsg);
}

private function fetchOfficialHimmatCardStatus($cnic)
{
    $pwdid = DB::table('pwdpinfos')->where('cnic', $cnic)->value('id');

    if (!$pwdid) {
        return [
            'eligible' => false,
            'card_issued' => false,
            'message' => 'PWD رجسٹرڈ نہیں',
            'name' => null,
            'phone' => null,
        ];
    }

    $pwd = DB::table('pwdpinfos')->where('id', $pwdid)->first();
    $name = trim("{$pwd->firstname} {$pwd->lastname}");
    $phone = $pwd->phone ?? null;

    $himmatcard = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->exists();
    $account = DB::table('hc_accounts')->where('pwdpinfos_id', $pwdid)->first();

    if (!$himmatcard) {
        return [
            'eligible' => false,
            'card_issued' => false,
            'message' => 'ہمت کارڈ کے لیے اہل نہیں (2024-08-14 کے بعد رجسٹریشن یا دیگر وجہ)',
            'name' => $name,
            'phone' => $phone,
        ];
    }

    // ریجیکشن چیک
    if ($account && in_array($account->trans_issues, ['t1','t2','t3','t4'])) {
        return [
            'eligible' => true,
            'card_issued' => false,
            'message' => 'کارڈ ایشو ہوا مگر مسترد (Transaction Issue: ' . $account->trans_issues . ')',
            'rejection_reason' => $account->soft_del ?? 'وجہ نہیں دی گئی',
            'name' => $name,
            'phone' => $phone,
        ];
    }

    // پیسے آئے؟
    $payments = DB::table('hcboptrans_responses')
        ->where('pwdpinfos_id', $pwdid)
        ->where('responseCode', 200)
        ->count();

    if ($payments > 0) {
        return [
            'eligible' => true,
            'card_issued' => true,
            'message' => "کارڈ ایشو + {$payments} قسطیں موصول",
            'batch_no' => $account->batch_no ?? 'نامعلوم',
            'payments' => $payments,
            'name' => $name,
            'phone' => $phone,
        ];
    }

    return [
        'eligible' => true,
        'card_issued' => true,
        'message' => 'کارڈ ایشو ہو چکا، پیسے جلد آئیں گے',
        'batch_no' => $account->batch_no ?? 'نامعلوم',
        'name' => $name,
        'phone' => $phone,
    ];
}
public function update1(Request $request, $id)
{
    $record = CnicRecord::findOrFail($id);

    $changesDetected = false;
    $oldData = [];

    // District
    if ($record->district !== $request->district) {
        $oldData['old_district'] = $record->district;
        $changesDetected = true;
    }
    if ($record->remarks !== $request->user_remarks) {
        $oldData['old_user_remarks'] = $record->remarks;
        $changesDetected = true;
    }

    if ($record->admin_remarks !== $request->admin_remarks) {
        $oldData['old_admin_remarks'] = $record->admin_remarks;
        $changesDetected = true;
    }

    if ($changesDetected) {
        OldDataIssue::create([
            'cnic'               => $record->cnic,
            'old_name'           => $request->old_name ?? null, // اگر آپ چھپا فیلڈ بھیج رہے ہو
            'old_phone'          => $request->old_phone ?? null,
            'old_district'       => $oldData['old_district'] ?? $record->district,
            'old_user_remarks'   => $oldData['old_user_remarks'] ?? $record->remarks,
            'old_admin_remarks'  => $oldData['old_admin_remarks'] ?? $record->admin_remarks,
            'record_id'          => $record->id,
            'edited_by'          => Auth::id(),
        ]);
    }
    $record->update([
        'district'       => $request->district,
        'remarks'        => $request->user_remarks,
    ]);

    return back()->with('success', 'CHANGE DATA');
}
public function showHistory($id)
{
    $record = CnicRecord::with('history.editor')->findOrFail($id);
    $history = $record->history()->latest()->get();

    if ($history->count() === 0) {
        return '
            <div class="text-center py-5 text-muted">
                <i class="fas fa-info-circle fa-3x mb-3 opacity-50"></i>
                <h5>کوئی ایڈٹ تاریخ نہیں ملی</h5>
                <p>اس ریکارڈ میں ابھی تک کوئی تبدیلی نہیں کی گئی۔</p>
            </div>';
    }

    $html = '<div class="timeline">';

    foreach ($history as $entry) {
        $html .= '
        <div class="card mb-3 border bg-light">
            <div class="card-body small">
                <div class="d-flex justify-content-between align-items-center text-muted mb-3">
                    <small><i class="fas fa-clock me-1"></i> ' . $entry->created_at->format('d M Y - h:i A') . '</small>
                    <small class="fw-bold text-primary">UPDATE BY:' . ($entry->editor->name ?? 'UNKNOWN') . '</small>
                </div>';

       if ($entry->old_user_remarks !== null) {
    $html .= '
        <div class="mb-3 p-3 bg-light rounded">
            <strong>OLD REMARKS:</strong><br>
            <em class="text-secondary">' . nl2br(e($entry->old_user_remarks)) . '</em>
            <hr>
            <strong class="text-success">NEW REMARKS:</strong><br>
            <em>' . nl2br(e($record->user_remarks ?? 'NULL')) . '</em>
        </div>';
}

        if ($entry->old_admin_remarks !== null) {
            $html .= '
                <div class="mb-2">
                    <strong class="text-dark">ADMIN Remark(OLD):</strong><br>
                    <em class="text-secondary">' . nl2br(e($entry->old_admin_remarks ?: 'NULL')) . '</em>
                </div>';
        }

        if ($entry->old_district !== null) {
            $oldDistrictName = \App\Models\Bdistrict::find($entry->old_district)?->name ?? $entry->old_district;
            $currentDistrictName = \App\Models\Bdistrict::find($record->district)?->name ?? $record->district;

            $html .= '
                <div class="mb-2">
                    <strong class="text-dark">DISTRICT:</strong> 
                    <span class="text-danger">' . $oldDistrictName . '</span> 
                    → <strong>' . $currentDistrictName . '</strong>
                </div>';
        }

        $html .= '
            </div>
        </div>';
    }

    $html .= '</div>';

    return $html;
}

public function index()
{
    if (auth()->user()->hasRole('Directorpcrdp'))  {
        $records = HimmatRecord::with('updatedBy')->latest()->paginate(20);
    } else {
        $records = HimmatRecord::where('district', auth()->user()->district)
                               ->with('updatedBy')
                               ->latest()
                               ->paginate(20);
    }

    return view('DD.cnicDashboard', compact('records'));
}

public function store(Request $request)
{
    $request->validate(['cnic' => 'required|digits:13|unique:himmat_records,cnic']);

    $pwd = Pwdpinfo::where('cnic', $request->cnic)->first();

    if (!$pwd) {
        return back()->withErrors(['cnic' => 'یہ CNIC PWD لسٹ میں نہیں ہے']);
    }
$fullName = trim($pwd->firstname . ' ' . $pwd->lastname);
    HimmatRecord::create([
        'cnic' => $request->cnic,
        'name'   => $fullName,
        'phone' => $pwd->phone,
        'district' => $pwd->district,
        'remarks' => $request->remarks,
        'director_remarks' => $request->director_remarks,
        'updated_by' => auth()->id(),
    ]);

    return back()->with('success', 'Save Record');
}

public function update(Request $request, $id)
{
    $record = HimmatRecord::findOrFail($id);

    if (auth()->user()->hasRole('Directorpcrdp'))  {
        $record->update([
            'remarks' => $request->remarks,
            'updated_by' => auth()->id()
        ]);
    } else {
        $record->update($request->only(['remarks', 'director_remarks', 'status', 'is_verified']));
        $record->updated_by = auth()->id();
        $record->save();
    }

    return back()->with('success', 'UPDATED');
}

public function checkCnic($cnic)
{
    $record = HimmatRecord::where('cnic', $cnic)->first();
    return response()->json($record ? $record : ['exists' => false]);
}

public function pwdInfo($cnic)
{
    $pwd = Pwdpinfo::where('cnic', $cnic)->first();
    return response()->json($pwd ? [
       'firstname' => $pwd->firstname,
    'lastname'  => $pwd->lastname,
    'phone'     => $pwd->phone,
    'district'  => $pwd->district,
    ] : ['exists' => false]);
}

    /**
     * Fast lookup from district_trans_summary (credit/debit pre-aggregated).
     */
    private function getDistrictTransSummaryMap($district, $batchNo)
    {
        $map = ['credit' => [], 'debit' => []];

        try {
            $rows = DB::table('district_trans_summary')
                ->where('batch_no', $batchNo)
                ->where(function ($q) use ($district) {
                    $q->where('district', $district)
                        ->orWhere('district', (string) $district);
                })
                ->get(['trans_tag', 'side', 'total_count']);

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
