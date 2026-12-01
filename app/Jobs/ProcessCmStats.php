<?php

namespace App\Jobs;
use Illuminate\Foundation\Bus\Dispatchable;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessCmStats implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $key;

    public function __construct($key)
    {
        $this->key = $key;
    }


    public function handle()
    {
        $data = [];

        $data['shortlistedPWDS'] = DB::select("SELECT COUNT(DISTINCT himmatcards.pwdpinfos_id) as shortListedPwds_HC
            from himmatcards
            left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
            WHERE himmatcards.soft_del IS NULL");

        $data['verifiedPWDs'] = DB::select("SELECT COUNT(DISTINCT hc_verifier.pwdpinfos_id) AS verifiedPwds_HC
            from himmatcards
            left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
            WHERE himmatcards.soft_del IS NULL AND verification_status = 'Verified'");

        $data['BOPAccounts'] = DB::select("SELECT COUNT(hc_accounts.id) AS bopAccountsOpening_HC
            FROM pwd.hc_accounts
            WHERE account_no IS NOT NULL
            AND pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)");

        $data['CardReceived'] = DB::select("SELECT COUNT(hc_accounts.id) AS bopcardreceived_HC
            FROM pwd.hc_accounts
            WHERE card_no = 'yes'
            AND pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcboptrans_responses WHERE responseCode = 200)");

        $data['CardPending'] = DB::select("SELECT COUNT(hc_accounts.id) AS bopcardreceived_HC
            FROM pwd.hc_accounts
            WHERE cardstatus IS NULL AND card_no = 'yes'
            AND pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcboptrans_responses)");

        $data['transactions'] = DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) AS bopCardDistribution_HC
            FROM hcbop_stats");
        $data['batch1'] = DB::select("SELECT
    COUNT(DISTINCT t.Accountnumber) AS bvs
FROM
    pwd.account_transactions t
INNER JOIN (
    SELECT
        Accountnumber,
        MAX(adate) AS last_entry_date
    FROM
        pwd.account_transactions
    WHERE
        transactiontype = 'debit' and 
                
STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') >= '2024-09-01 00:00:00'
AND
STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') <= '2025-01-01 00:00:00'

    GROUP BY
        Accountnumber
) subquery
ON
    t.Accountnumber = subquery.Accountnumber
    AND t.adate = subquery.last_entry_date
WHERE
    t.transactiontype = 'debit' 
    AND t.Accountnumber IN (SELECT account_no FROM hcbopinquiry_responses)
    AND t.hc_account_id IN (
        SELECT id
        FROM hc_accounts
        WHERE
            batch_no = 'Batch-1'
            AND pwdpinfos_id IN (
                SELECT pwdpinfos_id
                FROM hcbop_registrations
              where temp_block is null or temp_block not like 'Blocked Debit%'
            )
    )
")[0]->bvs ?? 0;
$data['batch2'] = DB::select("WITH valid_accounts AS (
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
WHERE t.transactiontype = 'debit'")[0]->limited_count ?? 0;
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
            $cr3b2 =  DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
 inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
 left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
 WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t3%' and hcbop_topups.soft_del is null
 AND  hcboptrans_responses.responseCode = '200'
 and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
and hcboptrans_responses.created_at >= '2025-05-19 00:00:00'")[0]->cr ?? 0;
$data = [
    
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
                ]
            
    ]
];
        $data['genderCounts'] = DB::select("
            SELECT pwdpinfos.gender, COUNT(DISTINCT himmatcards.pwdpinfos_id) AS gender_count,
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
            GROUP BY pwdpinfos.gender
        ");

        // Benefit count
        $data['benefitted'] = DB::table('hc_verifier')
            ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
            ->where('hc_verifier.verification_status', 'Verified')
            ->where('hcbop_stats.topup', 1)
            ->distinct('hc_verifier.pwdpinfos_id')->count();

        $data['notBenefitted'] = DB::table('hc_verifier')
            ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
            ->where('hc_verifier.verification_status', 'Verified')
            ->where(function ($query) {
                $query->where('hcbop_stats.topup', 0)->orWhereNull('hcbop_stats.topup');
            })
            ->distinct('hc_verifier.pwdpinfos_id')->count();

        // Verified count by District
        $data['verifiedByDistrict'] = DB::select("
            SELECT bdistricts.name as district, COUNT(*) AS verified_count
            FROM himmatcards
            LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
            JOIN bdistricts ON bdistricts.id = hc_verifier.district
            WHERE himmatcards.soft_del IS NULL
              AND verification_status = 'Verified'
              AND bdistricts.id NOT IN ('41')
            GROUP BY district
            ORDER BY bdistricts.name
        ");

        // Verified count by Division
        $data['verifiedByDivision'] = DB::select("
            SELECT divisions.name as division, COUNT(*) AS verified_count
            FROM himmatcards
            LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
            JOIN bdistricts ON bdistricts.id = hc_verifier.district
            JOIN divisions ON bdistricts.division_id = divisions.id
            WHERE himmatcards.soft_del IS NULL
              AND verification_status = 'Verified'
            GROUP BY divisions.name
            ORDER BY divisions.name
        ");

        // Data shared with BOP manually (Excel logs)
        $data['dataSharedWithBop_HC']['dataSharedWithExcel_HC'] = [
            ['date' => '06-09-2024', 'data' => '1424'],
            ['date' => '05-09-2024', 'data' => '1748'],
            ['date' => '04-09-2024', 'data' => '1658'],
            ['date' => '03-09-2024', 'data' => '1704'],
            ['date' => '02-09-2024', 'data' => '1983'],
            ['date' => '01-09-2024', 'data' => '780'],
            ['date' => '31-08-2024', 'data' => '1042'],
            ['date' => '30-08-2024', 'data' => '1191'],
            ['date' => '28-08-2024', 'data' => '28939'],
        ];

        // Data shared with BOP via API
        $data['dataSharedWithBop_HC']['dataSharedWithApi_HC'] = DB::select("
            SELECT DATE(created_at) AS date, COUNT(DISTINCT pwdpinfos_id) AS data
            FROM hcbop_stats
            WHERE registration = 1
            GROUP BY DATE(created_at)
        ");

        // Data shared by Director PCRDP
        $data['dataSharedWithBop_HC']['dataSharedByDirectorPCRDP_HC'] = DB::select("
            SELECT DATE_FORMAT(fund_transactions.adate, '%d-%m-%Y') AS date, COUNT(id) AS data
            FROM fund_transactions
            GROUP BY adate
            ORDER BY adate DESC
        ");

        // HC Card Distribution
        $distributionResults = DB::select("
            SELECT
                bdistricts.name AS district,
                COUNT(DISTINCT CASE WHEN hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions) THEN hc_accounts.pwdpinfos_id END) AS total_batch_1,
                COUNT(CASE WHEN hcbop_topups.director_verification = '1' AND hc_accounts.bvs = 'yes' AND hcboptrans_responses.responseCode = 200 THEN hcbop_topups.pwdpinfos_id END) AS total_topup_pushed,
                COUNT(CASE WHEN hcbop_topups.director_verification = '1' AND hc_accounts.bvs = 'yes' AND hc_accounts.camp_date LIKE '2024-10-08%' AND hcboptrans_responses.responseCode = 200 THEN hcbop_topups.pwdpinfos_id END) AS total_topup_pushed_08,
                COUNT(CASE WHEN hcbop_topups.director_verification = '1' AND hc_accounts.bvs = 'yes' AND hc_accounts.camp_date LIKE '2024-10-09%' AND hcboptrans_responses.responseCode = 200 THEN hcbop_topups.pwdpinfos_id END) AS total_topup_pushed_09,
                COUNT(CASE WHEN hcbop_topups.director_verification = '1' AND hc_accounts.bvs = 'yes' AND hc_accounts.camp_date LIKE '2024-10-10%' AND hcboptrans_responses.responseCode = 200 THEN hcbop_topups.pwdpinfos_id END) AS total_topup_pushed_10,
                COUNT(CASE WHEN hcbop_topups.director_verification = '1' AND hc_accounts.bvs = 'yes' AND hc_accounts.camp_date LIKE '2024-10-11%' AND hcboptrans_responses.responseCode = 200 THEN hcbop_topups.pwdpinfos_id END) AS total_topup_pushed_11,
                COUNT(CASE WHEN hcbop_topups.director_verification = '1' AND hc_accounts.bvs = 'yes' AND hc_accounts.camp_date LIKE '2024-10-12%' AND hcboptrans_responses.responseCode = 200 THEN hcbop_topups.pwdpinfos_id END) AS total_topup_pushed_12
            FROM pwd.hc_accounts
            LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district
            LEFT JOIN hcbop_topups ON hcbop_topups.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hc_accounts.pwdpinfos_id
            WHERE hc_accounts.account_no IS NOT NULL
            GROUP BY bdistricts.name
        ");

        $districtsData = [];
        foreach ($distributionResults as $row) {
            $percentage = $row->total_batch_1 > 0 ? ($row->total_topup_pushed / $row->total_batch_1) * 100 : 0;
            $districtsData[] = [
                'district' => $row->district,
                'total_batch_1' => $row->total_batch_1,
                'total_topup_pushed' => $row->total_topup_pushed,
                'total_topup_pushed_08' => $row->total_topup_pushed_08,
                'total_topup_pushed_09' => $row->total_topup_pushed_09,
                'total_topup_pushed_10' => $row->total_topup_pushed_10,
                'total_topup_pushed_11' => $row->total_topup_pushed_11,
                'total_topup_pushed_12' => $row->total_topup_pushed_12,
                'percentage' => round($percentage, 2),
            ];
        }

        $data['districtWiseDistribution_HC'] = $districtsData;

        // Cache result for 5 minutes
       Cache::put("cm_stats_result_{$this->key}", $data, now()->addMinutes(10));
    }
}
