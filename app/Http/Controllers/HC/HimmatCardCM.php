<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use App\Models\Biometric;
use App\Models\BTehsil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Guardian;
use App\Models\Mso_type;
use App\Models\Causeofd;

use App\Models\Tehsil;
use Illuminate\Support\Facades\Storage;
use App\Models\HimmatVerifications;
use App\Models\Type;
use App\Models\Cause;
use App\Models\HcAccounts;
use App\Models\HcDraftinfos;
use App\Models\HcProthesis;
use App\Models\HimmatVerification;
use App\Models\Prothesis;
use App\Models\Pwdpinfo;
use App\Models\Typeofd;
use Faker\Core\Number;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HimmatCardCM extends Controller
{
    public function HimmatCardStats(Request $request){
        $shortlistedPWDS    = DB::select("SELECT COUNT(DISTINCT himmatcards.pwdpinfos_id) as shortListedPwds_HC
                                            from himmatcards
                                            left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                            WHERE himmatcards.soft_del IS NULL");
        $verifiedPWDs       = DB::select("SELECT COUNT(DISTINCT hc_verifier.pwdpinfos_id) AS verifiedPwds_HC
                                            from himmatcards
                                            left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                            WHERE himmatcards.soft_del IS NULL AND  verification_status = 'Verified'");
        $BOPAccounts        = DB::select("SELECT  COUNT(hc_accounts.id) AS bopAccountsOpening_HC
                                             FROM pwd.hc_accounts
                                             where account_no is not null
                                             and pwdpinfos_id in (select pwdpinfos_id from fund_transactions)
                                            ");
             $CardRe        = DB::select("SELECT  COUNT(hc_accounts.id) AS bopcardreceived_HC
                                             FROM pwd.hc_accounts
                                             where card_no  = 'yes'
                                             and pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses where responseCode = 200)
                                            ");
               $CardRep        = DB::select("SELECT  COUNT(hc_accounts.id) AS bopcardreceived_HC
                                             FROM pwd.hc_accounts
                                             where cardstatus is null and card_no  = 'yes'
                                             and pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses)
                                            ");
        $transactions       = DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) AS bopCardDistribution_HC
                                            FROM hcbop_stats
                                                where topup = 1");


           $batch1 = DB::select("
    SELECT 40000 AS bvs
");
//            DB::select("SELECT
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

 $cr1b1 = DB::select("SELECT count(*) as cr FROM pwd.hcboptrans_responses

    left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
WHERE  batch_no = 'Batch-1' AND trans_send LIKE '%t1%'  AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'

  AND  hcboptrans_responses.responseCode LIKE '200'")[0]->cr ?? 0;
   $cr2b1 = DB::select(" SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) AS cr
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
            $cr1b2 = DB::select("SELECT  count(distinct hc_accounts.pwdpinfos_id ) as cr FROM pwd.hcbop_topups
        inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
        left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
        -- left join hcbop_registrations on hc_accounts.registrations_id = hcbop_registrations.id
        WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t1%' and hcbop_topups.soft_del is null
        AND  hcboptrans_responses.responseCode = '200'
        -- and hcbop_registrations.temp_block  like 'Blocked Debit%'
         and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
         AND 
          hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
          and hcboptrans_responses.created_at >= '2024-08-01 00:00:00'
      ")[0]->cr ?? 0;
            // Fetch data for $cr2b1, $cr1b2 when beneficiaries are 65,000
$cr2b2 = DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t2%' and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and 
hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
and hcboptrans_responses.created_at >= '2025-03-28 00:00:00'")[0]->cr ?? 0;
            $cr3b1 = DB::select("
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
 $cr4b1 =  DB::select("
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
 $cr5b1 =  DB::select("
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
            $cr3b2 =  DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t3%' and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
and hcboptrans_responses.created_at >= '2025-05-19 00:00:00'")[0]->cr ?? 0;
  $cr4b2 =  DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t4%' and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
and hcboptrans_responses.created_at >= '2025-10-09 00:00:00'")[0]->cr ?? 0;
      $cr1b3 = DB::select("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr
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
        // Static array for now – can later be fetched from DB
  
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
                            'month' => 'Waiting For Fund',
                            'total' => '15000',
                            'successful' => 0,
                            'Pending' => 0,
                        ],
                    ],
                ],


];


       
$subquery = DB::SELECT("WITH valid_accounts AS (
    SELECT ha.account_no, ha.pwdpinfos_id
    FROM hc_accounts ha
    JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
    WHERE
        ha.batch_no = 'Batch-2' AND trans_send LIKE '%t1%'
           AND 
          htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
          and htr.created_at >= '2024-08-01 00:00:00' and htr.responseCode = '200'
     


    AND ha.pwdpinfos_id IN (
        SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
    )
    AND ha.registrations_id NOT IN (
        SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
    )
),
last_debits AS (
    SELECT
        t.Accountnumber,
        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
    FROM pwd.account_transactions t
    WHERE t.transactiontype = 'debit'
     AND (transaction_code != 'BLB' OR transaction_code IS NULL)
    GROUP BY t.Accountnumber
)
SELECT
    CASE
        WHEN COUNT(Distinct pwdpinfos_id) > 25000 THEN 25000
        ELSE COUNT(Distinct pwdpinfos_id)
    END AS limited_count
FROM pwd.account_transactions t
JOIN last_debits s ON
    t.Accountnumber = s.Accountnumber
    AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_entry_date
JOIN valid_accounts va ON t.Accountnumber = va.account_no
WHERE t.transactiontype = 'debit'");

$batch3= DB::SELECT("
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
"
    );
$bvs = $batch1[0]->bvs + $subquery[0]->limited_count + $batch3[0]->bvs ;

$batch3Data = [
    'Beneficiaries' => [
        "Batch 1 : {$batch1[0]->bvs}/40,000",
        "Batch 2 : {$subquery[0]->limited_count}/25,000",
        "Batch 3 : 35,000",
        "A : {$batch3[0]->bvs}/20,000",
        "B : 15,000 (Awaiting funds)"
    ]
];




        // $genderCounts = DB::select("SELECT pwdpinfos.gender,COUNT(*) AS gender_count
        //                                     from himmatcards
        //                                     left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
        //                                     INNER JOIN pwdpinfos ON hc_verifier.pwdpinfos_id = pwdpinfos.id
        //                                     WHERE himmatcards.soft_del IS NULL
        //                                     AND hc_verifier.verification_status = 'Verified'
        //                             GROUP BY pwdpinfos.gender");

        $genderCounts =DB::select
            ("SELECT pwdpinfos.gender, COUNT(DISTINCT himmatcards.pwdpinfos_id)AS gender_count,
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
            GROUP BY pwdpinfos.gender"); 

        $benefitted         = DB::table('hc_verifier')
                                    ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
                                    ->where('hc_verifier.verification_status', 'Verified')
                                    ->where('hcbop_stats.topup', 1)
                                    ->distinct('hc_verifier.pwdpinfos_id')
                                    ->count();

        $notBenefitted      = DB::table('hc_verifier')
                                    ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
                                    ->where('hc_verifier.verification_status', 'Verified')
                                    ->where(function($query) {
                                        $query->where('hcbop_stats.topup', 0)
                                            ->orWhereNull('hcbop_stats.topup');
                                    })
                                    ->distinct('hc_verifier.pwdpinfos_id')
                                    ->count();

        $verifiedByDistrict = DB::select("SELECT bdistricts.name as district, COUNT(*) AS verified_count
                                    from himmatcards
                                    left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                    JOIN bdistricts on bdistricts.id = hc_verifier.district
                                     WHERE himmatcards.soft_del IS NULL
                                    AND verification_status = 'Verified'
                                    and bdistricts.id not in ('41')
                                    GROUP BY district
                                    order by bdistricts.name");


        $verifiedByDivision = DB::select("SELECT divisions.name as division, COUNT(*) AS verified_count
                                    from himmatcards
                                    LEFT JOIN hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                    JOIN bdistricts on bdistricts.id = hc_verifier.district
                                    join divisions on bdistricts.division_id =divisions.id
                                     WHERE himmatcards.soft_del IS NULL
                                    AND verification_status = 'Verified'
                                    GROUP BY divisions.name
                                    order by divisions.name");

        $dataShareBOPExcel  = [
            [
                'date' => '06-09-2024',
                'data' => '1424',
            ],
            [
                'date' => '05-09-2024',
                'data' => '1748',
            ],
            [
                'date' => '04-09-2024',
                'data' => '1658',
            ],
            [
                'date' => '03-09-2024',
                'data' => '1704',
            ],
            [
                'date' => '02-09-2024',
                'data' => '1983',
            ],
            [
                'date' => '01-09-2024',
                'data' => '780',
            ],
            [
                'date' => '31-08-2024',
                'data' => '1042',
            ],
            [
                'date' => '30-08-2024',
                'data' => '1191',
            ],
            [
                'date' => '28-08-2024',
                'data' => '28939',
            ],
        ];
        $dataSharedWithApi_HC = DB::select('SELECT date(created_at) as date, COUNT(DISTINCT pwdpinfos_id) as data FROM hcbop_stats WHERE registration = 1 GROUP BY date(created_at); ');

        $DirectorPCRDP = DB::select("SELECT DATE_FORMAT(fund_transactions.adate, '%d-%m-%Y') as date, count(fund_transactions.id) as data
                        from fund_transactions
                        group by fund_transactions.adate
                        ORDER BY adate DESC
                    ");
        $dataArray = json_decode(json_encode($DirectorPCRDP), true);

        $dataSharedByDirectorPCRDP_HC = $dataArray;


        // HC Card Distribution start
        $results = DB::select("
                SELECT
                    bdistricts.name AS district,
                    COUNT( distinct case  when
                    (hc_accounts.pwdpinfos_id in (select pwdpinfos_id from fund_transactions))
                     then hc_accounts.pwdpinfos_id end)  AS total_batch_1,
                    COUNT(CASE
                        WHEN hcbop_topups.director_verification = '1'
                            AND hc_accounts.bvs = 'yes'
                            AND hcboptrans_responses.responseCode = 200
                        THEN hcbop_topups.pwdpinfos_id
                    END) AS total_topup_pushed,
                    COUNT(CASE
                        WHEN hcbop_topups.director_verification = '1'
                            AND hc_accounts.bvs = 'yes'
                            AND hc_accounts.camp_date like '2024-10-08%'
                            AND hcboptrans_responses.responseCode = 200
                        THEN hcbop_topups.pwdpinfos_id
                    END) AS total_topup_pushed_08,
                    COUNT(CASE
                        WHEN hcbop_topups.director_verification = '1'
                            AND hc_accounts.bvs = 'yes'
                            AND hc_accounts.camp_date like '2024-10-09%'
                            AND hcboptrans_responses.responseCode = 200
                        THEN hcbop_topups.pwdpinfos_id
                    END) AS total_topup_pushed_09,
                    COUNT(CASE
                        WHEN hcbop_topups.director_verification = '1'
                            AND hc_accounts.bvs = 'yes'
                            AND hc_accounts.camp_date like '2024-10-10%'
                            AND hcboptrans_responses.responseCode = 200
                        THEN hcbop_topups.pwdpinfos_id
                    END) AS total_topup_pushed_10,
                    COUNT(CASE
                        WHEN hcbop_topups.director_verification = '1'
                            AND hc_accounts.bvs = 'yes'
                            AND hc_accounts.camp_date like '2024-10-11%'
                            AND hcboptrans_responses.responseCode = 200
                        THEN hcbop_topups.pwdpinfos_id
                    END) AS total_topup_pushed_11,
                    COUNT(CASE
                        WHEN hcbop_topups.director_verification = '1'
                            AND hc_accounts.bvs = 'yes'
                            AND hc_accounts.camp_date like '2024-10-12%'
                            AND hcboptrans_responses.responseCode = 200
                        THEN hcbop_topups.pwdpinfos_id
                    END) AS total_topup_pushed_12
                FROM
                    pwd.hc_accounts
                LEFT JOIN
                    bdistricts ON bdistricts.id = hc_accounts.district
                LEFT JOIN
                    hcbop_topups ON hcbop_topups.pwdpinfos_id = hc_accounts.pwdpinfos_id
                LEFT JOIN
                    hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
                LEFT JOIN
                    fund_transactions ON fund_transactions.pwdpinfos_id = hc_accounts.pwdpinfos_id
                WHERE
                    hc_accounts.account_no IS NOT NULL
                GROUP BY
                    bdistricts.name;
        ");

        // Process and organize the data for the view
        $districtsData = [];
        foreach ($results as $row) {
            $percentage = $row->total_batch_1 > 0 ? ($row->total_topup_pushed / $row->total_batch_1) * 100 : 0;
            $districtsData[] = [
                'district'              => $row->district,
                'total_batch_1'         => $row->total_batch_1,
                'total_topup_pushed'    => $row->total_topup_pushed,
                'total_topup_pushed_08' => $row->total_topup_pushed_08,
                'total_topup_pushed_09' => $row->total_topup_pushed_09,
                'total_topup_pushed_10' => $row->total_topup_pushed_10,
                'total_topup_pushed_11' => $row->total_topup_pushed_11,
                'total_topup_pushed_12' => $row->total_topup_pushed_12,
                'percentage'            => $percentage,
            ];
        }
        // HC Card Distribution end


        return response()->json([
            'summary' => [
                'shortlisted'   => $shortlistedPWDS[0]->shortListedPwds_HC,
                'verified'      => $verifiedPWDs[0]->verifiedPwds_HC,
                'BOPAccounts'   => $BOPAccounts[0]->bopAccountsOpening_HC,
                'Cardreceived'  => $CardRe[0]->bopcardreceived_HC,
                'Cardpending'   => $CardRep[0]->bopcardreceived_HC,
                'FundsAllocate' => $transactions[0]->bopCardDistribution_HC,
                'Transaction' =>  $bvs,
                'TransactionBatch1' =>  $batch1[0]->bvs,
                'TransactionBatch2' => $subquery[0]->limited_count,
                'TransactionBatch3' => $batch3[0]->bvs,
            ],
            'VerifiedWithRespectToGender' => $genderCounts,
            'benefitPWDs' => [
                // 'benefitted' => $benefitted,
                // 'NotBenefitted' => $notBenefitted
                // 'benefitted'    => $BOPAccounts[0]->bopAccountsOpening_HC,
                // 'NotBenefitted' => $CardRe[0]->bopcardreceived_HC,
                   'benefitted' => $batch1[0]->bvs,
                    'benefitted2' => $subquery[0]->limited_count,
                    'benefitted3' =>$batch3[0]->bvs,
                'NotBenefitted' => 25000 - (int) $subquery[0]->limited_count,


            ],
            'Batch Data' =>[
            $batchData,
            ],
              'Batch3 Data3' =>[
            $batch3Data,
            ],
            'verifiedByDistrict' => $verifiedByDistrict,
            'verifiedByDivision' => $verifiedByDivision,
            'dataSharedWithBop_HC' => [
                "dataSharedWithExcel_HC"        => $dataShareBOPExcel,
                "dataSharedWithApi_HC"          => $dataSharedWithApi_HC,
                "dataSharedByDirectorPCRDP_HC"  => $dataSharedByDirectorPCRDP_HC
            ],
            'districtWiseDistribution_HC' => $districtsData,
            'status' => 200
        ], 200);

    }

    public function verificationDataByDistrict(Request $request){
        $registrations = DB::table('hcbop_registrations')
                    ->leftJoin('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                    ->leftJoin('biometrics', 'biometrics.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                    ->leftJoin('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                    ->when(DB::raw('hc_verifier.beneficiary_info = "guardian"'), function ($query) {
                        $query->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                            ->addSelect('guardians.*');
                    })
                    ->whereNull('hcbop_registrations.soft_del')
                    ->select('hcbop_registrations.district', 'hc_verifier.*', 'biometrics.*', 'hc_accounts.*')
                    ->groupBy('hcbop_registrations.district')
                    ->get();

        return response() -> json([
            "registrations" => $registrations,
            "status" => 200
        ], 200);
    }
    public function carddetails(Request $request){
        $data = DB::select("SELECT
                            hc_accounts.name AS Name,
                            father_spouse_name AS Father_SpouseName,
                            cnic,
                            phone,
                            beneficiary_status,
                            btehsils.name as tehsil,
                            bdistricts.name as district,
                            CASE
                                WHEN cardstatus = 'yes' THEN 'Card handed over'
                                WHEN cardstatus IS NULL THEN 'Pending/Absent'
                            END AS CardStatus
                        FROM
                            pwd.hc_accounts
                            left join bdistricts on bdistricts.id = district
                            left join btehsils on btehsils.id = tehsil
                        WHERE
                            bvs = 'yes'  and   hc_accounts.pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses where responseCode = 200)");
         return response() -> json([
            "data" => $data,
            "status" => 200
        ], 200);
    }

   
    
}