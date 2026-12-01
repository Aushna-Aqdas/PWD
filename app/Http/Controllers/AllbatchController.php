<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AllbatchController extends Controller
{
     public function getTopUpSummary()
    {
        $creditb1trans1 = DB::select("SELECT count(*) as cr FROM pwd.hcboptrans_responses

    left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
WHERE  batch_no = 'Batch-1' AND trans_send LIKE '%t1%'   AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'

  AND  hcboptrans_responses.responseCode LIKE '200'");
   $creditb2trans1 = DB::select("SELECT  count(distinct hc_accounts.pwdpinfos_id ) as cr FROM pwd.hcbop_topups
        inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
        left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
        -- left join hcbop_registrations on hc_accounts.registrations_id = hcbop_registrations.id
        WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t1%' 
        AND  hcboptrans_responses.responseCode = '200'
        -- and hcbop_registrations.temp_block  like 'Blocked Debit%'
         and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
         AND 
          hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
          and hcboptrans_responses.created_at >= '2024-08-01 00:00:00'
      ");
    

        $credittrans2 = DB::select(" SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) AS cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
    hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
and hcboptrans_responses.created_at >= '2025-01-01 00:00:00'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN (
        SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t2%'
    )
");

        $credittrans3 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
    hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
    and hcboptrans_responses.created_at >= '2025-03-24 00:00:00'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t3%' )

");
 $credittrans4 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
and hcboptrans_responses.created_at >= '2025-05-15 00:00:00'

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t4%' )
");
 $credittrans5 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
and hcboptrans_responses.created_at >= '2025-09-10 00:00:00'

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t5%' )
");
$credittrans6 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null)
and hcboptrans_responses.created_at >= '2026-01-01 00:00:00'

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t6%' )
");
    
return response()->json([
            'cr1' => $creditb1trans1[0]->cr,
            'cr1b1' => $creditb1trans1[0]->cr,
            'cr1b2' => $creditb2trans1[0]->cr,
            'cr2' => $credittrans2[0]->cr,
            'cr3' => $credittrans3[0]->cr ,
            'cr4' => $credittrans4[0]->cr,
            'cr5' => $credittrans5[0]->cr,
            'cr6' => $credittrans6[0]->cr
        ]);
    }
   
    public function Batch1()
    {
        $creditData = DB::select("
            SELECT transaction_type, cr_count
            FROM cr_batch1_summary
            WHERE batch_no = 'Batch-1'
            ORDER BY id
        ");

        $creditb1trans1 = (object) ['cr' => $creditData[0]->cr_count ?? 0];
        $credittrans2    = (object) ['cr' => $creditData[1]->cr_count ?? 0];
        $credittrans3    = (object) ['cr' => $creditData[2]->cr_count ?? 0];
        $credittrans4    = (object) ['cr' => $creditData[3]->cr_count ?? 0];
        $credittrans5    = (object) ['cr' => $creditData[4]->cr_count ?? 0];
        $credittrans6    = (object) ['cr' => $creditData[5]->cr_count ?? 0];
        $credittrans7    = (object) ['cr' => $creditData[6]->cr_count ?? 0];
        $credittrans8    = (object) ['cr' => $creditData[7]->cr_count ?? 0];
        $credittrans9    = (object) ['cr' => $creditData[8]->cr_count ?? 0];

        $debitData = DB::select("
            SELECT transaction_type, cr_count
            FROM debit_batch1_summary
            WHERE batch_no = 'Batch-1'
            ORDER BY id
        ");

        $batch1    = (object) ['bvs' => $debitData[0]->cr_count ?? 0];
        $dbtrans2  = (object) ['bvs' => $debitData[1]->cr_count ?? 0];
        $dbtrans3  = (object) ['bvs' => $debitData[2]->cr_count ?? 0];
        $dbtrans4  = (object) ['bvs' => $debitData[3]->cr_count ?? 0];
        $dbtrans5  = (object) ['bvs' => $debitData[4]->cr_count ?? 0];
        $dbtrans6  = (object) ['bvs' => $debitData[5]->cr_count ?? 0];
        $dbtrans7  = (object) ['bvs' => $debitData[6]->cr_count ?? 0];
        $dbtrans8  = (object) ['bvs' => $debitData[7]->cr_count ?? 0];
        $dbtrans9  = (object) ['bvs' => $debitData[8]->cr_count ?? 0];

$rejectedtrans2 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues = 't2'
AND batch_no LIKE '%1%'");
$rejectedtrans3 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3')
AND batch_no LIKE '%1%'");
$rejectedtrans4 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4')
AND batch_no LIKE '%1%'");
$rejectedtrans5 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5')
AND batch_no LIKE '%1%'");
$rejectedtrans6 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5','t6')
AND batch_no LIKE '%1%'");

$rejectedtrans7 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5','t6','t7')
AND batch_no LIKE '%1%'");
$rejectedtrans8 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5','t6','t7','t8')
AND batch_no LIKE '%1%'");
$rejectedtrans9 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5','t6','t7','t8','t9')
AND batch_no LIKE '%1%'");
        return response()->json([
            'd2' => $dbtrans2->bvs,
            'd3' => $dbtrans3->bvs,
            'd4' => $dbtrans4->bvs,
            'd5' => $dbtrans5->bvs,
            'd6' => $dbtrans6->bvs,
            'd7' => $dbtrans7->bvs,
            'd8' => $dbtrans8->bvs,
            'd9' => $dbtrans9->bvs,
            'r2' => $rejectedtrans2[0]->bvs,
            'r3' => $rejectedtrans3[0]->bvs,
            'r4' => $rejectedtrans4[0]->bvs,
            'r5' => $rejectedtrans5[0]->bvs,
            'r6' => $rejectedtrans6[0]->bvs,
            'r7' => $rejectedtrans7[0]->bvs,
            'r8' => $rejectedtrans8[0]->bvs,
            'r9' => $rejectedtrans9[0]->bvs,
            'd1' => $batch1->bvs,
            'c1' => $creditb1trans1->cr,
            'c2' => $credittrans2->cr,
            'c3' => $credittrans3->cr,
            'c4' => $credittrans4->cr,
            'c5' => $credittrans5->cr,
            'c6' => $credittrans6->cr,
            'c7' => $credittrans7->cr,
            'c8' => $credittrans8->cr,
            'c9' => $credittrans9->cr,
            'pending2' => abs(40000 - $credittrans2->cr),
            'pending3' => abs(40000 - $credittrans3->cr),
            'pending4' => abs(40000 - $credittrans4->cr),
            'pending5' => abs(40000 - $credittrans5->cr),
            'pending6' => abs(40000 - $credittrans6->cr),
            'pending7' => abs(40000 - $credittrans7->cr),
            'pending8' => abs(40000 - $credittrans8->cr),
            'pending9' => abs(40000 - $credittrans9->cr),
        ]);
    }
     public function Batch3()
    {
        $creditData = DB::select("
            SELECT transaction_type, cr_count
            FROM cr_batch3_summary
            WHERE batch_no = 'Batch-3'
            ORDER BY id
        ");

        $debitData = DB::select("
            SELECT transaction_type, cr_count
            FROM debit_batch3_summary
            WHERE batch_no = 'Batch-3'
            ORDER BY id
        ");

        $crttrans1 = (object) ['cr' => $creditData[0]->cr_count ?? 0];
        $crttrans2 = (object) ['cr' => $creditData[1]->cr_count ?? 0];
        $crttrans3 = (object) ['cr' => $creditData[2]->cr_count ?? 0];
        $crttrans4 = (object) ['cr' => $creditData[3]->cr_count ?? 0];
        $crttrans5 = (object) ['cr' => $creditData[4]->cr_count ?? 0];
        $db3trans1 = (object) ['bvs' => $debitData[0]->cr_count ?? 0];
        $db3trans2 = (object) ['bvs' => $debitData[1]->cr_count ?? 0];
        $db3trans3 = (object) ['bvs' => $debitData[2]->cr_count ?? 0];
        $db3trans4 = (object) ['bvs' => $debitData[3]->cr_count ?? 0];
        $db3trans5 = (object) ['bvs' => $debitData[4]->cr_count ?? 0];

$reject3trans1 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues = 't1'
AND batch_no LIKE '%3%'");
$reject3trans2 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in( 't1','t2')
AND batch_no LIKE '%3%'");
$reject3trans3 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3')
AND batch_no LIKE '%3%'");
$reject3trans4 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4')
AND batch_no LIKE '%3%'");
$reject3trans5 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5')
AND batch_no LIKE '%3%'");


        return response()->json([
            'db3' => $db3trans1->bvs,
            'd2b3' => $db3trans2->bvs,
            'd3b3' => $db3trans3->bvs,
            'd4b3' => $db3trans4->bvs,
            'd5b3' => $db3trans5->bvs,
            'rej1' => $reject3trans1[0]->bvs,
            'rej2' => $reject3trans2[0]->bvs,
            'rej3' => $reject3trans3[0]->bvs,
            'rej4' => $reject3trans4[0]->bvs,
            'rej5' => $reject3trans5[0]->bvs,
            'cr3t1' => $crttrans1->cr,
            'cr3t2' => $crttrans2->cr,
            'cr3t3' => $crttrans3->cr,
            'cr3t4' => $crttrans4->cr,
            'cr3t5' => $crttrans5->cr,
            'pend3t2' => abs(20000 - $crttrans2->cr),
            'pend3t3' => abs(20000 - $crttrans3->cr),
            'pend3t4' => abs(20000 - $crttrans4->cr),
            'pend3t5' => abs(20000 - $crttrans5->cr),
        ]);
    }

    public function Batch3B()
    {
        $creditData = DB::select("
            SELECT transaction_type, cr_count
            FROM cr_batch3b_summary
            WHERE batch_no = 'Batch-3-B'
            ORDER BY id
        ");

        $debitData = DB::select("
            SELECT transaction_type, cr_count
            FROM debit_batch3b_summary
            WHERE batch_no = 'Batch-3-B'
            ORDER BY id
        ");

        $crttrans1B = (object) ['cr' => $creditData[0]->cr_count ?? 0];
        $crttrans2B = (object) ['cr' => $creditData[1]->cr_count ?? 0];
        $crttrans3B = (object) ['cr' => $creditData[2]->cr_count ?? 0];
        $crttrans4B = (object) ['cr' => $creditData[3]->cr_count ?? 0];
        $db3trans1B = (object) ['bvs' => $debitData[0]->cr_count ?? 0];
        $db3trans2B = (object) ['bvs' => $debitData[1]->cr_count ?? 0];
        $db3trans3B = (object) ['bvs' => $debitData[2]->cr_count ?? 0];
        $db3trans4B = (object) ['bvs' => $debitData[3]->cr_count ?? 0];

$reject3trans1B = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues = 't1'
AND batch_no LIKE '%3B%'");
$reject3trans2B = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ( 't1','t2')
AND batch_no LIKE '%3B%'");
$reject3trans3B = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ( 't2','t3')
AND batch_no LIKE '%3B%'");
$reject4trans3B = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ( 't2','t3', 't4')
AND batch_no LIKE '%3B%'");

        return response()->json([
            'db3B' => $db3trans1B->bvs,
            'd2b3B' => $db3trans2B->bvs,
            'd3b3B' => $db3trans3B->bvs,
            'd4b3B' => $db3trans4B->bvs,
            'rej1B' => $reject3trans1B[0]->bvs,
            'rej2B' => $reject3trans2B[0]->bvs,
            'rej3B' => $reject3trans3B[0]->bvs,
            'cr3t1B' => $crttrans1B->cr,
            'cr3t2B' => $crttrans2B->cr,
            'cr3t3B' => $crttrans3B->cr,
            'cr3t4B' => $crttrans4B->cr,
            'pend3Bt2' => abs(15000 - $crttrans2B->cr),
            'pend3Bt3' => abs(15000 - $crttrans3B->cr),
            'pend3Bt4' => abs(15000 - $crttrans4B->cr),
        ]);
    }

 public function Year(Request $request)
    {

         $creditb1trans1 = DB::select("SELECT count(*) as cr FROM pwd.hcboptrans_responses

    left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
WHERE  batch_no = 'Batch-1' AND trans_send LIKE '%t1%'   AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'

  AND  hcboptrans_responses.responseCode LIKE '200' ")[0]->cr ?? 0;

       $creditb2trans1 = DB::select("SELECT  count(distinct hc_accounts.pwdpinfos_id ) as cr FROM pwd.hcbop_topups
        inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
        left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
        -- left join hcbop_registrations on hc_accounts.registrations_id = hcbop_registrations.id
        WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t1%' 
        AND  hcboptrans_responses.responseCode = '200'
        -- and hcbop_registrations.temp_block  like 'Blocked Debit%'
         and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
         AND 
          hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
          and hcboptrans_responses.created_at >= '2024-08-01 00:00:00'
      ")[0]->cr ?? 0;
    

        $credittrans2 = DB::select(" SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) AS cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
    hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
and hcboptrans_responses.created_at >= '2025-01-01 00:00:00'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN (
        SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t2%'
    )
")[0]->cr ?? 0;

        $credittrans3 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
    hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
    and hcboptrans_responses.created_at >= '2025-03-24 00:00:00'
    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t3%' )

")[0]->cr ?? 0;
 $credittrans4 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
and hcboptrans_responses.created_at >= '2025-05-15 00:00:00'

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t4%' )
")[0]->cr ?? 0;
 $credittrans5 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
and hcboptrans_responses.created_at >= '2025-09-10 00:00:00'

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t5%' )
")[0]->cr ?? 0;
$credittrans6  = DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t6%')")[0]->cr ?? 0;

 $crb2trans2 = DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t2%' and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and
hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
and hcboptrans_responses.created_at >= '2025-03-28 00:00:00'")[0]->cr ?? 0;
$crb2trans3 = DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t3%' and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
and hcboptrans_responses.created_at >= '2025-05-19 00:00:00'")[0]->cr ?? 0;
$crb2trans4 = DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t4%' and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
and hcboptrans_responses.created_at >= '2025-10-09 00:00:00'")[0]->cr ?? 0;
$crb2trans5 = DB::select("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t5%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00'")[0]->cr ?? 0;  
$crb2trans6  =DB::select("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t6%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00'")[0]->cr ?? 0;
$crb2trans7= DB::select("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t7%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions7 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00'")[0]->cr ?? 0;
$crb2trans8= DB::select("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t8%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions8 is not null) and hcboptrans_responses.created_at >= '2026-09-14 00:00:00'")[0]->cr ?? 0;

$credittrans5 = DB::select("
SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
and hcboptrans_responses.created_at >= '2025-10-09 00:00:00'

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t5%' )
")[0]->cr ?? 0;

$credittrans7 =DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions7 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t7%')")[0]->cr ?? 0;
$credittrans8 = DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions8 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t8%')")[0]->cr ?? 0;
$credittrans9 = DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions9 is not null) and hcboptrans_responses.created_at >= '2026-09-14 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t9%')")[0]->cr ?? 0;

$crttrans1 = DB::select("
SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr
FROM pwd.hcbop_stats
LEFT JOIN hcboptrans_responses
    ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
WHERE
  hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
and hcboptrans_responses.created_at >= '2024-10-07 00:00:00'
and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null))

    AND hcboptrans_responses.responseCode LIKE '200'
    AND hcboptrans_responses.pwdpinfos_id IN
        (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like 't1%' and soft_del is null)
")[0]->cr ?? 0;
$crttrans4 = DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t4%' and soft_del is null)")[0]->cr ?? 0;
$crttrans5 = DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null) and hcboptrans_responses.created_at >= '2026-09-15 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t5%' and soft_del is null)")[0]->cr ?? 0;
$crttrans1B = DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2025-01-01 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like 't1%' and soft_del is null)")[0]->cr ?? 0;
$crttrans2= DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t2%' and soft_del is null)")[0]->cr ?? 0;    
$crttrans3  =DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t3%' and soft_del is null)")[0]->cr ?? 0;
$crttrans2B = DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like '%t2%' and soft_del is null)")[0]->cr ?? 0;
$crttrans3B = DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like '%t3%' and soft_del is null)")[0]->cr ?? 0;
$crttrans4B = DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null) and hcboptrans_responses.created_at >= '2026-09-14 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like '%t4%' and soft_del is null)")[0]->cr ?? 0;
$batchData = [
    
    'FY_2024_2025' => [
           'title' => 'FY 2024-2025',
                'months' => [
                    [
                        'month' => 'October 2024',
                        'total' => 40000,
                        'successful' => $creditb1trans1,
                        'Pending' => 40000 - $creditb1trans1
                    ],
                     [
                        'month' => 'January 2025',
                        'total' => 65000,
                        'successful' => $credittrans2  + $creditb2trans1,
                        'Pending' => 65000 - ($credittrans2  + $creditb2trans1)
                    ],
                    [
                        'month' => 'March 2025',
                        'total' => 65000,
                        'successful' => $credittrans3  + $crb2trans2,
                        'Pending' => 65000 - ($credittrans3  + $crb2trans2)
                    ],
                    [
                        'month' => 'May 2025',
                        'total' => 65000,
                        'successful' => $credittrans4 + $crb2trans3,
                        'Pending' => 65000 - ($credittrans4 + $crb2trans3)
                    ],
                    // [
                    //     'month' => 'Sep 2025',
                    //     'total' => 65000,
                    //     'successful' => $cr5b1 + $cr4b2,
                    //     'Pending' => 65000 - ($cr5b1 + $cr4b2)
                    // ],
                ]
            
                ],
               'FY_2025_2026' => [
                    'title' => 'FY 2025-2026',
                    'months' => [
                        [
                            'month' => 'September 2025',
                            'total' => '85000',
                            'successful' => $credittrans5 + $crb2trans4 + $crttrans1,
                            'Pending' => 85000 - ($credittrans5 + $crb2trans4 + $crttrans1)
                        ],
                        [
                            'month' => 'December 2025',
                            'total' => '100000',
                            'successful' => $credittrans6 + $crb2trans5 + $crttrans2+ $crttrans1B,
                            'Pending' => 100000-($credittrans6 + $crb2trans5 + $crttrans2+ $crttrans1B),
                        ],
                          [
                            'month' => 'March 2026',
                            'total' => '100000',
                            'successful' => $credittrans7 + $crb2trans6 + $crttrans3+ $crttrans2B,
                            'Pending' => 100000-($credittrans7 + $crb2trans6 + $crttrans3+ $crttrans2B),
                        ],
                        [
                            'month' => 'June 2026',
                            'total' => '100000',
                            'successful' => $credittrans8 + $crb2trans7 + $crttrans4+ $crttrans3B,
                            'Pending' => 100000-($credittrans8 + $crb2trans7 + $crttrans4+ $crttrans3B),
                        ],
                    ],
                ],
                'FY_2026_2027' => [
                    'title' => 'FY 2026-2027',
                    'months' => [
                        [
                            'month' => 'September 2026',
                            'total' => '100000',
                            'successful' => $credittrans9 + $crb2trans8 + $crttrans5 + $crttrans4B,
                            'Pending' => 100000 - ($credittrans9 + $crb2trans8 + $crttrans5 + $crttrans4B),
                        ],
                    ],
                ],


];
    
    return response()->json(['batchdata' => $batchData]);
}
}