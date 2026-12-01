<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
 use Spatie\Async\Pool;

class allquery1 extends Controller
{
  

public function HimmatCardStats(Request $request)
{
    $pool = Pool::create()->concurrency(40); // Run up to 10 at a time

    // Add all independent DB queries to the async pool
    $shortlistedPWDS = $pool->add(fn() =>
        DB::select("SELECT COUNT(DISTINCT himmatcards.pwdpinfos_id) as shortListedPwds_HC
                    FROM himmatcards
                    LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                    WHERE himmatcards.soft_del IS NULL")
    );

    $verifiedPWDs = $pool->add(fn() =>
        DB::select("SELECT COUNT(DISTINCT hc_verifier.pwdpinfos_id) AS verifiedPwds_HC
                    FROM himmatcards
                    LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                    WHERE himmatcards.soft_del IS NULL AND verification_status = 'Verified'")
    );

    $BOPAccounts = $pool->add(fn() =>
        DB::select("SELECT COUNT(hc_accounts.id) AS bopAccountsOpening_HC
                    FROM pwd.hc_accounts
                    WHERE account_no IS NOT NULL
                    AND pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)")
    );

    $CardRe = $pool->add(fn() =>
        DB::select("SELECT COUNT(hc_accounts.id) AS bopcardreceived_HC
                    FROM pwd.hc_accounts
                    WHERE card_no = 'yes'
                    AND pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcboptrans_responses WHERE responseCode = 200)")
    );

    $CardRep = $pool->add(fn() =>
        DB::select("SELECT COUNT(hc_accounts.id) AS bopcardreceived_HC
                    FROM pwd.hc_accounts
                    WHERE cardstatus IS NULL AND card_no = 'yes'
                    AND pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcboptrans_responses)")
    );

    $transactions = $pool->add(fn() =>
        DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) AS bopCardDistribution_HC FROM hcbop_stats WHERE topup = 1")
    );

    // === add all your other $cr1b1, $cr2b1, etc. queries in the same async pattern ===
    $cr1b1 = $pool->add(fn() => DB::select("SELECT COUNT(*) AS cr FROM pwd.hcboptrans_responses
        LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
        WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t1%'
        AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'
        AND hcboptrans_responses.responseCode LIKE '200'")[0]->cr ?? 0
    );

      $cr2b1 = $pool->add(fn() => DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) AS cr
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
        ")[0]->cr ?? 0
    );


     $cr3b1 = $pool->add(fn() => DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
        FROM pwd.hcbop_stats
        LEFT JOIN hcboptrans_responses
            ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
        WHERE
            hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
            and hcboptrans_responses.created_at >= '2025-03-24 00:00:00'
            AND hcboptrans_responses.responseCode LIKE '200'
            AND hcboptrans_responses.pwdpinfos_id IN
                (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t3%' )
        ")[0]->cr ?? 0
    );

     $cr4b1 = $pool->add(fn() => DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
        FROM pwd.hcbop_stats
        LEFT JOIN hcboptrans_responses
            ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
        WHERE
        hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
        and hcboptrans_responses.created_at >= '2025-05-15 00:00:00'

            AND hcboptrans_responses.responseCode LIKE '200'
            AND hcboptrans_responses.pwdpinfos_id IN
                (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t4%' )
        ")[0]->cr ?? 0
    );

     $cr5b1 = $pool->add(fn() => DB::select("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr
            FROM pwd.hcbop_stats
            LEFT JOIN hcboptrans_responses
                ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE
            hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
            and hcboptrans_responses.created_at >= '2025-10-09 00:00:00'

                AND hcboptrans_responses.responseCode LIKE '200'
                AND hcboptrans_responses.pwdpinfos_id IN
                    (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t5%' )
            ")[0]->cr ?? 0
    );


     $cr1b2 = $pool->add(fn() => DB::select("SELECT transaction_type, cr_count 
    FROM cr_batch_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id
      ")[0]->cr_count ?? 0
    );


     $cr2b2 = $pool->add(fn() => DB::select("SELECT transaction_type, cr_count 
    FROM cr_batch_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id")[1]->cr_count ?? 0
    );

     $cr3b2 = $pool->add(fn() => DB::select("SELECT transaction_type, cr_count 
    FROM cr_batch_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id")[3]->cr_count ?? 0
    );

     $cr4b2 = $pool->add(fn() => DB::select("SELECT transaction_type, cr_count 
    FROM cr_batch_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id")[4]->cr_count ?? 0
    );


    $cr1b3 = $pool->add(fn() => DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr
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
      ")[0]->cr ?? 0
    );


     $batch1 = $pool->add(fn() => DB::select("
    SELECT 40000 AS bvs
")[0]->bvs ?? 0);
    //  DB::select("SELECT
    //     COUNT(DISTINCT t.Accountnumber) AS bvs
    // FROM
    //     pwd.account_transactions t
    // JOIN recent_debit_transactions subquery
    //     ON t.Accountnumber = subquery.Accountnumber
    //     AND t.adate = subquery.last_entry_date
    // JOIN valid_hc_accounts accounts
    //     ON t.hc_account_id = accounts.hc_account_id
    // WHERE
    //     t.transactiontype = 'debit'
    //   ")[0]->bvs ?? 0
    // );



     $subquery = $pool->add(fn() => DB::select("SELECT transaction_type, cr_count 
    FROM debit_batch2_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id")[0]->cr_count ?? 0
    );


$batch3= $pool->add(fn() => DB::select("
WITH valid_accounts AS (
    SELECT 
        ha.account_no, 
        ha.pwdpinfos_id, 
        htr.created_at AS trans_created_at
    FROM hc_accounts ha
    INNER JOIN hcboptrans_responses htr 
        ON ha.pwdpinfos_id = htr.pwdpinfos_id
    INNER JOIN hcbop_stats hs 
        ON htr.pwdpinfos_id = hs.pwdpinfos_id
    INNER JOIN hcbop_topups ht 
        ON ht.pwdpinfos_id = ha.pwdpinfos_id
    WHERE 
        ha.batch_no = 'Batch-3'
        AND ha.trans_send LIKE '%t1%'
        AND ht.verification_date IS NOT NULL
        AND htr.created_at >= '2024-09-30 00:00:00'
        AND htr.responseCode = '200'
        AND ht.soft_del IS NULL
        AND ha.registrations_id NOT IN (
            SELECT id 
            FROM hcbop_registrations 
            WHERE temp_block LIKE 'Blocked Debit%'
        )
),
last_debit AS (
    SELECT 
        t.Accountnumber, 
        MAX(t.adate_dt) AS last_debit_date
    FROM (
        SELECT 
            Accountnumber,
            Referenceno,
            transactiontype,
            transaction_code,
            STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') AS adate_dt
        FROM pwd.account_transactions
        WHERE transactiontype = 'debit'
          AND (transaction_code != 'BLB' OR transaction_code IS NULL)
    ) t
    LEFT JOIN decredits_by_BLB d 
        ON d.Referenceno = t.Referenceno
        AND STR_TO_DATE(d.adate, '%m/%d/%Y %l:%i:%s %p') = t.adate_dt
    WHERE d.Referenceno IS NULL
    GROUP BY t.Accountnumber
)
SELECT COUNT(DISTINCT va.pwdpinfos_id) AS bvs
FROM last_debit s
INNER JOIN valid_accounts va 
    ON va.account_no = s.Accountnumber
INNER JOIN (
    SELECT 
        Accountnumber, 
        STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') AS adate_dt, 
        transactiontype
    FROM pwd.account_transactions
    WHERE transactiontype = 'debit'
) t 
    ON t.Accountnumber = s.Accountnumber
    AND t.adate_dt = s.last_debit_date
WHERE s.last_debit_date > va.trans_created_at
      ")[0]->bvs ?? 0
    );
      $cr1bb3 = $pool->add(fn() => (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3B' and trans_send like 't1%' and soft_del is null)")->cr ?? 0));
     $cr5b2 = $pool->add(fn() =>(DB::selectOne("SELECT transaction_type, cr_count 
    FROM cr_batch_summary
    WHERE batch_no = 'Batch-2' and id = '5'
    ORDER BY id")->cr_count ?? 0));
            $cr1b3 = $pool->add(fn() =>(DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2024-10-07 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like 't1%' and soft_del is null)")->cr ?? 0));
     $cr6b1 = $pool->add(fn() => (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t6%')")->cr ?? 0));
    //  $batch3_bvs = $pool->add(fn() =>(DB::selectOne("WITH valid_accounts AS (SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at FROM hc_accounts AS ha JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE ha.batch_no = 'Batch-3' AND trans_send LIKE '%t1%' AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and htr.created_at >= '2024-09-30 00:00:00' and htr.responseCode ='200' AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL) and ha.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%')), subquery AS (SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date FROM pwd.account_transactions AS t JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL) AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate) AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at GROUP BY t.Accountnumber) SELECT COUNT(DISTINCT va.pwdpinfos_id) as bvs FROM pwd.account_transactions AS t JOIN subquery AS s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit'")->bvs ?? 0));
            $batch3b =$pool->add(fn() =>(DB::selectOne("WITH valid_accounts AS (SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at FROM hc_accounts AS ha JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE ha.batch_no = 'Batch-3B' AND trans_send LIKE '%t1%' AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and htr.created_at >= '2026-01-01 00:00:00' and htr.responseCode ='200' AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL) and ha.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%')), subquery AS (SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date FROM pwd.account_transactions AS t JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL) AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate) AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at GROUP BY t.Accountnumber) SELECT COUNT(DISTINCT va.pwdpinfos_id) as bvs FROM pwd.account_transactions AS t JOIN subquery AS s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit'")->bvs ?? 0));
    $genderCounts= $pool->add(fn() => DB::select("
        SELECT pwdpinfos.gender, COUNT(DISTINCT himmatcards.pwdpinfos_id)AS gender_count,
            (SELECT COUNT(DISTINCT himmatcards.pwdpinfos_id)
            FROM himmatcards
            LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
            WHERE himmatcards.soft_del IS NULL
            AND hc_verifier.verification_status = 'Verified') AS total_verified
            FROM himmatcards
            LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
            INNER JOIN pwdpinfos ON hc_verifier.pwdpinfos_id = pwdpinfos.id
            WHERE himmatcards.soft_del IS NULL
            AND hc_verifier.verification_status = 'Verified'
            GROUP BY pwdpinfos.gender")
    );

     $benefitted = $pool->add(fn() => DB::table('hc_verifier')
                                    ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
                                    ->where('hc_verifier.verification_status', 'Verified')
                                    ->where('hcbop_stats.topup', 1)
                                    ->distinct('hc_verifier.pwdpinfos_id')
                                    ->count());

        $notBenefitted = $pool->add(fn() =>DB::table('hc_verifier')
                                    ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
                                    ->where('hc_verifier.verification_status', 'Verified')
                                    ->where(function($query) {
                                        $query->where('hcbop_stats.topup', 0)
                                            ->orWhereNull('hcbop_stats.topup');
                                    })
                                    ->distinct('hc_verifier.pwdpinfos_id')
                                    ->count());

        $verifiedByDistrict= $pool->add(fn() =>DB::select("SELECT bdistricts.name as district, COUNT(*) AS verified_count
                                    from himmatcards
                                    left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                    JOIN bdistricts on bdistricts.id = hc_verifier.district
                                     WHERE himmatcards.soft_del IS NULL
                                    AND verification_status = 'Verified'
                                    and bdistricts.id not in ('41')
                                    GROUP BY district
                                    order by bdistricts.name"));


        $verifiedByDivision= $pool->add(fn() =>DB::select("SELECT divisions.name as division, COUNT(*) AS verified_count
                                    from himmatcards
                                    LEFT JOIN hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                    JOIN bdistricts on bdistricts.id = hc_verifier.district
                                    join divisions on bdistricts.division_id =divisions.id
                                     WHERE himmatcards.soft_del IS NULL
                                    AND verification_status = 'Verified'
                                    GROUP BY divisions.name
                                    order by divisions.name"));


     $cr2bb3 = $pool->add(fn() => (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2026-05-05 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3B' and trans_send like 't2%' and soft_del is null)")->cr ?? 0));
     $cr6b2 = $pool->add(fn() =>(DB::selectOne("SELECT transaction_type, cr_count 
    FROM cr_batch_summary
    WHERE batch_no = 'Batch-2' and id = '5'
    ORDER BY id")->cr_count ?? 0));
            $cr3b3 = $pool->add(fn() =>(DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2026-05-05 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t3%' and soft_del is null)")->cr ?? 0));
     $cr7b1 = $pool->add(fn() => (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t7%')")->cr ?? 0));


    // ⚡ Add other long DB::select() queries the same way...

    // Wait for all async tasks to complete
    $results = $pool->wait();

    // Retrieve results in same order
       $shortlistedPWDS     = $results[0] ?? [];
    $verifiedPWDs         = $results[1] ?? [];
    $BOPAccounts          = $results[2] ?? [];
    $CardRe               = $results[3] ?? [];
    $CardRep              = $results[4] ?? [];
    $transactions         = $results[5] ?? [];
    $cr1b1 = $results[6] ?? 0;  $cr2b1 = $results[7] ?? 0;
    $cr3b1 = $results[8] ?? 0;  $cr4b1 = $results[9] ?? 0;
    $cr5b1 = $results[10] ?? 0; $cr6b1 = $results[11] ?? 0;
    $cr1b2 = $results[12] ?? 0;
    $cr2b2 = $results[13] ?? 0; $cr3b2 = $results[14] ?? 0;
    $cr4b2 = $results[15] ?? 0; $cr1b3 = $results[16] ?? 0;
    $cr2b3 = $results[17] ?? 0; $cr1bb3 = $results[18] ?? 0;
    $cr5b2 = $results[19] ?? 0;
    $batch1 = $results[20] ?? []; 
    $subquery = $results[21] ?? []; 
    $batch3 = $results[22] ?? [];
     $batch3b = $results[23] ?? [];
    $genderCounts = $results[24] ?? [];
    $benefitted = $results[25] ?? 0;
    $notBenefitted = $results[26] ?? 0;
    $verifiedByDistrict = $results[27] ?? [];
    $verifiedByDivision = $results[28] ?? [];
    $cr6b2 = $results[29] ?? 0; $cr2bb3 = $results[30] ?? 0;
    $cr7b1 = $results[31] ?? 0; $cr3b3 = $results[32] ?? 0;
   

    $batch1_bvs = $batch1[0]->bvs ?? 0;
    $batch2_bvs = $subquery ?? 0;
    $batch3_bvs = $batch3[0]->bvs ?? 0;
     $batch3B_bvs = $batch3b[0]->bvs ?? 0;
$bvs = $batch1_bvs + $batch2_bvs + $batch3_bvs + $batch3B_bvs;

$batch3Data =  [
    'Beneficiaries' => [
        "Batch 1 : {$batch1_bvs }/40,000",
        "Batch 2 : {$batch2_bvs}/25,000",
        "Batch 3 : 35,000",
        "A : {$batch3_bvs}/20,000",
        "B : {$batch3B_bvs}/15,000 "
    ]
];

$batchData = [
    
    'FY_2024_2025' => [
           'title' => 'FY 2024-2025',
                'months' => [
                    [
                        'month' => 'October 2024',
                        'total' => 40000,
                        'successful' => $cr1b1,
                        'Pending' => 40000 - $cr1b1
                    ],
                     [
                        'month' => 'January 2025',
                        'total' => 65000,
                        'successful' => $cr2b1 + $cr1b2,
                        'Pending' => 65000 - ($cr2b1 + $cr1b2)
                    ],
                    [
                        'month' => 'March 2025',
                        'total' => 65000,
                        'successful' => $cr3b1 + $cr2b2,
                        'Pending' => 65000 - ($cr3b1 + $cr2b2)
                    ],
                    [
                        'month' => 'May 2025',
                        'total' => 65000,
                        'successful' => $cr4b1 + $cr3b2,
                        'Pending' => 65000 - ($cr4b1 + $cr3b2)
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
                            'month' => 'October 2025',
                            'total' => '85000',
                            'batches' => [
                                'Batch 1' => 40000,
                                'Batch 2' => 25000,
                                'Batch 3-A' => 20000,
                            ],
                            'tranches' => [
                                'Batch 1 Tranche ' => '5',
                                'Batch 2 Tranche ' => '4',
                                'Batch 3-A Tranche ' => '1',
                            ],
                            'successful' => $cr1b3 + $cr5b1 + $cr4b2,
                            'Pending' => '0',
                            'successfult' => [
                                'Batch 1 Tranche' => $cr5b1,
                                'Batch 2 Tranche' => $cr4b2,
                                'Batch 3-A Tranche' => $cr1b3,
                            ],
                            'pendingt' => [
                                'Batch 1 Tranche' => 40000 - ($cr5b1) ,
                                'Batch 2 Tranche' => 25000 - ($cr4b2),
                                'Batch 3-A Tranche' => 20000 - ($cr1b3),
                            ],
                        ],
                        [
                            'month' => 'january 2026',
                            'total' => '15000',
                            'successful' => $cr2b3 + $cr6b1 + $cr5b2+$cr1bb3,
                            'Pending' => 100000 - ($cr2b3 + $cr6b1 + $cr5b2+$cr1bb3),
                        ],
                        [
                             'month' => 'April 2026',
                            'total' => '100000',
                            'successful' => $cr3b3 + $cr7b1 + $cr6b2+$cr2bb3,
                            'Pending' => 100000 - ($cr3b3 + $cr7b1 + $cr6b2+$cr2bb3),
                        ],
                    ],
                ],


];
    // … continue mapping as per your sequence

    // Continue rest of your business logic as-is:
    // build $batchData, $genderCounts, $benefitted, etc.
    // (you can also move those independent queries into the pool if needed)

    return response()->json([
        'summary' => [
            'shortlisted'  =>$shortlistedPWDS[0]->shortListedPwds_HC ?? 0,

            'verified'     =>$verifiedPWDs[0]->verifiedPwds_HC ?? 0,
            'BOPAccounts'  => $BOPAccounts[0]->bopAccountsOpening_HC ?? 0,
            'Cardreceived' =>  $CardRe[0]->bopcardreceived_HC ?? 0,
            'Cardpending'  =>$CardRep[0]->bopcardreceived_HC ?? 0,
            'transactions' =>$transactions[0]->bopCardDistribution_HC ?? 0,
            'Transaction' =>  $bvs,
            'TransactionBatch1' =>  $batch1_bvs,
            'TransactionBatch2' => $batch2_bvs,
            'TransactionBatch3' => $batch3_bvs,
            'TransactionBatch3B' => $batch3B_bvs,
            'benefitted' => $batch1_bvs,
            'benefitted2' => $batch2_bvs,
            'benefitted3' =>$batch3_bvs,
            'benefitted3b' =>$batch3B_bvs,
            'NotBenefitted' => 35000 - ((int) $batch3_bvs + (int) $batch3B_bvs),
            'VerifiedWithRespectToGender' => $genderCounts,

            
            'Batch Data' => $batchData,
              'Batch3 Data3' => $batch3Data,
            'verifiedByDistrict' => $verifiedByDistrict,
            'verifiedByDivision' => $verifiedByDivision,
        ],
    ]);
}
}