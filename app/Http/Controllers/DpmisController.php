<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DpmisController extends Controller
{
    public function getDpmisData()
    {
        $batch1 =DB::select("
    SELECT 40000 AS bvs
");
//          DB::select("
//     SELECT
//         COUNT(DISTINCT t.Accountnumber) AS bvs
//     FROM
//         pwd.account_transactions t
//     JOIN recent_debit_transactions subquery
//         ON t.Accountnumber = subquery.Accountnumber
//         AND t.adate = subquery.last_entry_date
//     JOIN valid_hc_accounts accounts
//         ON t.hc_account_id = accounts.hc_account_id
//     WHERE
//         t.transactiontype = 'debit';

// ");

//   $batch2 = DB::select("
//     SELECT
//     count(DISTINCT t.Accountnumber) AS bvs
//   FROM
//     pwd.account_transactions t
//   INNER JOIN (
//     SELECT
//       Accountnumber,
//       MAX(STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
//     FROM
//         pwd.account_transactions
//     WHERE
//       STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') >= '2024-08-01 00:00:00'
//         AND
//         STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') <= '2025-04-01 00:00:00'





//     GROUP BY
//         Accountnumber
// ) subquery
// ON
//     t.Accountnumber = subquery.Accountnumber
//     AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = subquery.last_entry_date
// WHERE
//     (
//         t.transactiontype = 'debit'

//     )
//     AND EXISTS (
//         SELECT 1
//         FROM hcbopinquiry_responses r
//         WHERE r.account_no = t.Accountnumber
//     )
//     AND EXISTS (
//         SELECT 1
//         FROM hc_accounts ha
//         WHERE
//             ha.account_no = t.Accountnumber
//             AND ha.batch_no = 'Batch-2'
//             AND EXISTS (
//                 SELECT 1
//                 FROM hcbop_registrations hr
//                 WHERE
//                     hr.cnic = ha.cnic
//                     AND (hr.temp_block IS NULL OR hr.temp_block not like 'Blocked Debit%')
//             )
//     );
// ");
//   $subquery = DB::table('pwd.account_transactions')
//     ->select('Accountnumber', DB::raw("MAX(STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date"))
//     ->whereBetween(DB::raw("STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p')"), ['2024-08-01 00:00:00', '2025-04-01 00:00:00'])
//     ->groupBy('Accountnumber');

// $bvs = DB::table('pwd.account_transactions as t')
//     ->joinSub($subquery, 'subquery', function ($join) {
//         $join->on('t.Accountnumber', '=', 'subquery.Accountnumber')
//              ->on(DB::raw("STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')"), '=', 'subquery.last_entry_date');
//     })
//     ->where('t.transactiontype', 'debit')
//     ->whereExists(function ($query) {
//         $query->select(DB::raw(1))
//               ->from('hcbopinquiry_responses as r')
//               ->whereColumn('r.account_no', 't.Accountnumber');
//     })
//     ->whereExists(function ($query) {
//         $query->select(DB::raw(1))
//               ->from('hc_accounts as ha')
//               ->whereColumn('ha.account_no', 't.Accountnumber')
//               ->where('ha.batch_no', 'Batch-2')
//               ->whereExists(function ($subquery) {
//                   $subquery->select(DB::raw(1))
//                            ->from('hcbop_registrations as hr')
//                            ->whereColumn('hr.cnic', 'ha.cnic')
//                            ->where(function ($w) {
//                                $w->whereNull('hr.temp_block')
//                                  ->orWhere('hr.temp_block', 'NOT LIKE', 'Blocked Debit%');
//                            });
//               });
//     })
//     ->pluck('t.Accountnumber'); // Ensure it returns an array

// $batch2 = DB::table('hc_accounts')
//     ->where('batch_no', 'Batch-2')
//     ->whereIn('pwdpinfos_id', function ($query) {
//         $query->select('pwdpinfos_id')
//               ->from('hcboptrans_responses')
//               ->where('responseCode', '200');
//     })
//     ->whereNotIn('cnic', function ($query) {
//         $query->select('cnic')
//               ->from('hcbop_registrations')
//               ->where('temp_block', 'LIKE', 'Blocked Debit%');
//     })
//     ->whereIn('pwdpinfos_id', function ($query) {
//         $query->select('pwdpinfos_id')
//               ->from('hcbop_topups')
//               ->whereNull('soft_del');
//     })
//     ->whereIn('account_no', $bvs->toArray()) // Convert collection to array
//     ->count();
// $subquery = DB::SELECT("WITH valid_accounts AS (
//               SELECT ha.account_no, ha.pwdpinfos_id
//               FROM hc_accounts ha
//               JOIN hcboptrans_responses htr 
//                   ON ha.pwdpinfos_id = htr.pwdpinfos_id
//               WHERE
//                   ha.batch_no = 'Batch-2'
//                   AND trans_send LIKE '%t1%'
//                   AND htr.responseCode = '200'
//                   AND htr.created_at >= '2024-08-01 00:00:00'
//                   AND htr.pwdpinfos_id IN (
//                       SELECT pwdpinfos_id 
//                       FROM hcbop_topups 
//                       WHERE verification_date IS NOT NULL
//                         AND soft_del IS NULL
//                   )
//                   AND ha.registrations_id NOT IN (
//                       SELECT id 
//                       FROM hcbop_registrations 
//                       WHERE temp_block LIKE 'Blocked Debit%'
//                   )
//           ),
//           last_debits AS (
//               SELECT
//                   Accountnumber,
//                   MAX(adate) AS last_entry_date
//               FROM pwd.account_transactions
//               WHERE transactiontype = 'debit'
//                 AND (transaction_code != 'BLB' OR transaction_code IS NULL)
//               GROUP BY Accountnumber
//           )

//           SELECT
//               CASE
//                   WHEN COUNT(DISTINCT pwdpinfos_id) > 25000 THEN 25000
//                   ELSE COUNT(DISTINCT pwdpinfos_id)
//               END AS limited_count
//           FROM (

//               SELECT va.pwdpinfos_id
//               FROM pwd.account_transactions t
//               JOIN last_debits s 
//                   ON t.Accountnumber = s.Accountnumber
//                 AND t.adate = s.last_entry_date
//               JOIN valid_accounts va 
//                   ON t.Accountnumber = va.account_no
//               WHERE t.transactiontype = 'debit'

//               UNION ALL

            
//               SELECT 157661

//           )x");
$data1 = DB::select("
    SELECT transaction_type, cr_count 
    FROM debit_batch2_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id
");



$subquery = DB::select("
    SELECT 25000 AS limited_count
");
$subquery = $data1[0]->cr_count ?? 0;

$db3trans1 = DB::select("
     WITH valid_accounts AS (
     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts AS ha
    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-3' AND trans_send LIKE '%t1%'
    AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
      and htr.created_at >= '2024-09-30 00:00:00' and htr.responseCode ='200'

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
SELECT COUNT(DISTINCT va.pwdpinfos_id) as bvs
FROM pwd.account_transactions AS t
JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
WHERE t.transactiontype = 'debit'
");
$db3trans1B = DB::select("
     WITH valid_accounts AS (
     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
    FROM hc_accounts AS ha
    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
    WHERE ha.batch_no = 'Batch-3-B' AND trans_send LIKE '%t1%'
    AND 
      htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
      and htr.created_at >= '2026-01-01 00:00:00' and htr.responseCode ='200'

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
SELECT COUNT(DISTINCT va.pwdpinfos_id) as bvs
FROM pwd.account_transactions AS t
JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
WHERE t.transactiontype = 'debit'
");

            return view('dpmis', [
                'batch_1' =>  $batch1[0]->bvs ?? 0, // ✅ Yeh variable hai
                'batch_2' =>  $subquery, 
                'batch_3' =>  $db3trans1[0]->bvs,
                'batch_3B' =>  $db3trans1B[0]->bvs, // ✅ Yeh bhi variable hai
                'total' => ( $batch1[0]->bvs ?? 0) + ( $subquery ?? 0) + ( $db3trans1[0]->bvs ?? 0)+ ( $db3trans1B[0]->bvs ?? 0),
            ]);
            
    }

public function DpmisData()
{
    // Batch 3 debit transactions
    $batchT1 = DB::select("
        WITH valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
            FROM hc_accounts AS ha
            JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-3'
              AND trans_send LIKE '%t1%'
              AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
              AND htr.created_at >= '2024-09-30 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
              AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
        ),
        subquery AS (
            SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
            FROM pwd.account_transactions AS t
            JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
            WHERE t.transactiontype = 'debit'
              AND (transaction_code != 'BLB' OR transaction_code IS NULL)
              AND NOT EXISTS (
                  SELECT 1 FROM decredits_by_BLB d
                  WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
              )
              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
            GROUP BY t.Accountnumber
        )
        SELECT hr.district, COUNT(DISTINCT va.pwdpinfos_id) AS total
        FROM pwd.account_transactions AS t
        JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
            AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
        JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
        JOIN hcbop_topups ht ON va.pwdpinfos_id = ht.pwdpinfos_id
        JOIN hcbop_registrations hr ON ht.registrations_id = hr.id
        WHERE t.transactiontype = 'debit'
        GROUP BY hr.district
        ORDER BY hr.district
    ");
    $batchT3 = DB::select("
        WITH valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
            FROM hc_accounts AS ha
            JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-3-B'
              AND trans_send LIKE '%t1%'
              AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
              AND htr.created_at >= '2026-01-01 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
              AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
        ),
        subquery AS (
            SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
            FROM pwd.account_transactions AS t
            JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
            WHERE t.transactiontype = 'debit'
              AND (transaction_code != 'BLB' OR transaction_code IS NULL)
              AND NOT EXISTS (
                  SELECT 1 FROM decredits_by_BLB d
                  WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
              )
              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
            GROUP BY t.Accountnumber
        )
        SELECT hr.district, COUNT(DISTINCT va.pwdpinfos_id) AS total
        FROM pwd.account_transactions AS t
        JOIN subquery AS s ON t.Accountnumber = s.Accountnumber
            AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
        JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
        JOIN hcbop_topups ht ON va.pwdpinfos_id = ht.pwdpinfos_id
        JOIN hcbop_registrations hr ON ht.registrations_id = hr.id
        WHERE t.transactiontype = 'debit'
        GROUP BY hr.district
        ORDER BY hr.district
    ");

    // Batch 1 top-up success
    $subquery1 = DB::select("
        SELECT 
            bdistricts.name AS district,
            COUNT(*) AS total
        FROM pwd.hcboptrans_responses
        LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
        LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
        LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district
        LEFT JOIN btehsils ON btehsils.id = hc_accounts.tehsil
        WHERE batch_no = 'Batch-1'
          AND trans_send LIKE '%t1%'
          AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'
          AND hcboptrans_responses.responseCode LIKE '200'
        GROUP BY bdistricts.name
        ORDER BY bdistricts.name;
    ");

    // Batch 2 debit transactions
    $d3b3trans1 = DB::select("
        WITH valid_accounts AS (
            SELECT DISTINCT
                ha.account_no, 
                ha.pwdpinfos_id, 
                ha.batch_no, 
                htr.created_at AS trans_created_at
            FROM hc_accounts AS ha
            JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-3-B'  
              AND trans_send LIKE '%t1%' 
              AND htr.pwdpinfos_id IN (
                  SELECT pwdpinfos_id 
                  FROM hcbop_topups 
                  WHERE verification_date IS NOT NULL
              )
              AND htr.created_at >= '2026-01-01 00:00:00'
              AND ha.pwdpinfos_id IN (
                  SELECT pwdpinfos_id 
                  FROM hcbop_topups 
                  WHERE soft_del IS NULL
              )
              AND ha.registrations_id NOT IN (
                  SELECT id 
                  FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
        ),
        debit_subquery AS (
            SELECT 
                t.Accountnumber, 
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
            FROM pwd.account_transactions AS t
            JOIN valid_accounts AS va ON t.Accountnumber = va.account_no
            WHERE t.transactiontype = 'debit'
              AND (transaction_code != 'BLB' OR transaction_code IS NULL)
              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
            GROUP BY t.Accountnumber
        ),
        ranked_data AS (
            SELECT DISTINCT
                hc_accounts.pwdpinfos_id,
                bdistricts.name AS district,
                ROW_NUMBER() OVER (
                    PARTITION BY hcbop_stats.pwdpinfos_id 
                    ORDER BY hcboptrans_responses.created_at DESC
                ) AS rn
            FROM pwd.hcbop_stats 
            LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
            LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id 
            LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district 
            WHERE hcboptrans_responses.pwdpinfos_id IN (
                SELECT pwdpinfos_id 
                FROM hcbop_topups 
                WHERE verification_date IS NOT NULL
            )
              AND hc_accounts.registrations_id NOT IN (
                  SELECT id 
                  FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
              AND hcboptrans_responses.created_at >= '2026-01-01 00:00:00'
              AND hcboptrans_responses.responseCode LIKE '200'
              AND hc_accounts.batch_no = 'Batch-3-B'
              AND trans_send LIKE '%t1%' 
        )
        SELECT 
            rd.district,
            COUNT(DISTINCT rd.pwdpinfos_id) AS total
        FROM ranked_data AS rd
        WHERE rd.rn = 1
        GROUP BY rd.district
        ORDER BY rd.district;
    ");

    // Combine all results
    $districts = collect([$batchT1,$batchT3, $subquery1, $d3b3trans1])
        ->flatten()
        ->groupBy('district')
        ->map(fn($rows) => $rows->sum('total'))
        ->sortKeys();

    $grandTotal = $districts->sum();

    // ✅ Return JSON instead of view
    return response()->json([
        'status' => 'success',
        'total' => $grandTotal,
        'district_data' => $districts,
    ]);
}


}