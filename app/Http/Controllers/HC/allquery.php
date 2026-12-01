<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class allquery extends Controller
{
    public function CardStats(Request $request){
        $debug = (bool) $request->query('debug', false);
        $startTime = microtime(true);
        
        $cacheKey = 'dashboard_counts';
        $cachedData = Cache::get($cacheKey);
        $lastRefresh = Cache::get('dashboard_last_refresh');
        $cacheAgeMinutes = $lastRefresh ? now()->diffInMinutes($lastRefresh) : 999;
        
        if (!$cachedData) {
            Log::info('⏳ ONE TIME LOAD!');
            $data = $this->refreshCacheNow();
            // 👈 FIXED LINE 1: Handle null $data
            $data = $data ?? [];
            $response = array_merge($data, [
                'status' => 200,
                '_perf' => [
                    'total' => round(microtime(true) - $startTime, 3) . 's',
                    'type' => 'ONE_TIME_LOAD',
                    'queries' => 25,
                    'message' => '✅ ONE TIME! HAR 2 MIN AUTO START!'
                ]
            ]);
        } else {
            $response = array_merge($cachedData, [
                'status' => 200,
                '_perf' => [
                    'total' => round(microtime(true) - $startTime, 3) . 's',
                    'type' => 'INSTANT_' . ($cacheAgeMinutes >= 2 ? 'AUTO' : 'FRESH'),
                    'age' => $cacheAgeMinutes . 'm',
                    'queries' => 0,
                    'har_2min_status' => 'ON',
                    'next_refresh' => now()->addMinutes(2 - $cacheAgeMinutes)->format('H:i:s'),
                    'message' => '0.05s! Har 2 min auto ON 😎'
                ]
            ]);
        }

        if ($debug) Log::info("✅ {$response['_perf']['type']}: {$response['_perf']['total']}s");
        return response()->json($response, 200);
    }

    private function startHar2MinAuto() {
        $autoUrl = url('/har-2min-auto');
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $autoUrl,
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_TIMEOUT => 1,
            CURLOPT_NOBODY => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Har-2Min-Auto'
        ]);
        curl_exec($ch);
        curl_close($ch);
        Log::info('🤖 HAR 2 MIN AUTO STARTED!');
    }

    public function har2MinAuto() {
        $lastAuto = Cache::get('last_har2min');
        $now = now();
        
        if (!$lastAuto || $now->diffInMinutes($lastAuto) >= 2) {
            Log::info('🕐 HAR 2 MIN AUTO REFRESH! #' . Cache::increment('refresh_count'));
            $this->logCmDashboardCron('refresh started');
            $started = microtime(true);
            $this->refreshCacheNow();
            Cache::put('last_har2min', $now, 5256000);
            $secs = round(microtime(true) - $started, 1);
            $this->logCmDashboardCron("hit done ({$secs}s)");
            Log::info('✅ HAR 2 MIN COMPLETE! Next: ' . $now->addMinutes(2)->format('H:i:s'));
        } else {
            $waitMin = 2 - $now->diffInMinutes($lastAuto);
            $this->logCmDashboardCron("skipped (wait {$waitMin} min)");
            Log::info("⏳ HAR 2 MIN WAIT: {$waitMin} min");
        }
        
        return response()->json(['status' => 'har_2min_ok']);
    }

    /** CLI / cron — same logic as har2MinAuto, no HTTP timeout. */
    public function runCmDashboardCronJob(): string
    {
        $lastAuto = Cache::get('last_har2min');
        $now = now();

        if (!$lastAuto || $now->diffInMinutes($lastAuto) >= 2) {
            $this->logCmDashboardCron('refresh started');
            $started = microtime(true);
            $this->refreshCacheNow();
            Cache::put('last_har2min', $now, 5256000);
            $secs = round(microtime(true) - $started, 1);
            $this->logCmDashboardCron("hit done ({$secs}s)");
            return "refreshed in {$secs}s";
        }

        $waitMin = 2 - $now->diffInMinutes($lastAuto);
        $this->logCmDashboardCron("skipped (wait {$waitMin} min)");
        return "skipped (wait {$waitMin} min)";
    }

    private function logCmDashboardCron(string $message): void
    {
        $line = now()->format('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL;
        @file_put_contents(storage_path('logs/cm_dashboard_cron_job.log'), $line, FILE_APPEND | LOCK_EX);
    }

    public function refreshCacheNow() {
        $lockKey = 'refresh_lock';
        $cacheKey = 'dashboard_counts';
        if (Cache::has($lockKey)) {
            Log::info('🔒 LOCKED! Using current cache');
            // 👈 FIXED LINE 2: Return CURRENT CACHE during lock
            return Cache::get($cacheKey) ?? [];
        }
        
        Cache::put($lockKey, 1, 15);
        Log::info('🔓 LOCK ACQUIRED!');
        
        try {
            // 👈 REMOVED: Cache::forget lines - NO MORE EMPTY PERIOD!
            // OLD CACHE STAYS UNTIL NEW IS PUT (OVERWRITTEN ATOMICALY)

            // 👈 ALL 25 QUERIES - FIXED!
            $shortlistedPWDS = DB::selectOne("SELECT COUNT(DISTINCT himmatcards.pwdpinfos_id) as shortListedPwds_HC FROM himmatcards LEFT JOIN hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id WHERE himmatcards.soft_del IS NULL");
            $verifiedPWDs = DB::selectOne("SELECT COUNT(DISTINCT hc_verifier.pwdpinfos_id) AS verifiedPwds_HC FROM himmatcards LEFT JOIN hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id WHERE himmatcards.soft_del IS NULL AND verification_status = 'Verified'");
            $BOPAccounts = DB::selectOne("SELECT COUNT(hc_accounts.id) AS bopAccountsOpening_HC FROM pwd.hc_accounts where account_no is not null and pwdpinfos_id in (select pwdpinfos_id from fund_transactions)");
            $CardRe = DB::selectOne("SELECT COUNT(hc_accounts.id) AS bopcardreceived_HC FROM pwd.hc_accounts where card_no = 'yes' and pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses where responseCode = 200)");
            $CardRep = DB::selectOne("SELECT COUNT(hc_accounts.id) AS bopcardreceived_HC FROM pwd.hc_accounts where cardstatus is null and card_no = 'yes' and pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses)");
            $transactions = DB::selectOne("SELECT COUNT(DISTINCT pwdpinfos_id) AS bopCardDistribution_HC FROM hcbop_stats where topup = 1");
            
            $group1 = [
                'shortlisted' => (int) $shortlistedPWDS->shortListedPwds_HC, 
                'verified' => (int) $verifiedPWDs->verifiedPwds_HC, 
                'BOPAccounts' => (int) $BOPAccounts->bopAccountsOpening_HC,      // ✅ FIXED!
                'Cardreceived' => (int) $CardRe->bopcardreceived_HC, 
                'Cardpending' => (int) $CardRep->bopcardreceived_HC, 
                'FundsAllocate' => (int) $transactions->bopCardDistribution_HC
            ];

            // $batch1_bvs = (int) (DB::selectOne("SELECT COUNT(DISTINCT t.Accountnumber) AS bvs FROM pwd.account_transactions t JOIN recent_debit_transactions subquery ON t.Accountnumber = subquery.Accountnumber AND t.adate = subquery.last_entry_date JOIN valid_hc_accounts accounts ON t.hc_account_id = accounts.hc_account_id WHERE t.transactiontype = 'debit'")->bvs ?? 0);
            $batch1_bvs = (int) (DB::select("
    SELECT 40000 AS bvs
")[0]->bvs ?? 0);
            $batch2_limited = (int) (DB::selectOne("WITH valid_accounts AS (SELECT ha.account_no, ha.pwdpinfos_id FROM hc_accounts ha JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t1%' AND htr.responseCode = '200' AND htr.created_at >= '2024-08-01 00:00:00' AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id  FROM hcbop_topups  WHERE verification_date IS NOT NULL AND soft_del IS NULL ) AND ha.registrations_id NOT IN (SELECT id  FROM hcbop_registrations  WHERE temp_block LIKE 'Blocked Debit%')), last_debits AS (SELECT Accountnumber, MAX(adate) AS last_entry_date FROM pwd.account_transactions WHERE transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL) GROUP BY Accountnumber) SELECT CASE WHEN COUNT(DISTINCT pwdpinfos_id) > 25000 THEN 25000 ELSE COUNT(DISTINCT pwdpinfos_id) END AS limited_count FROM ( SELECT va.pwdpinfos_id FROM pwd.account_transactions t JOIN last_debits s  ON t.Accountnumber = s.Accountnumber AND t.adate = s.last_entry_date JOIN valid_accounts va  ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit' UNION ALL SELECT 157661)x")->limited_count ?? 0);
            $batch3_bvs = (int) (DB::selectOne("WITH valid_accounts AS (SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at FROM hc_accounts AS ha JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE ha.batch_no = 'Batch-3' AND trans_send LIKE '%t1%' AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and htr.created_at >= '2024-09-30 00:00:00' and htr.responseCode ='200' AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL) and ha.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%')), subquery AS (SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date FROM pwd.account_transactions AS t JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL) AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate) AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at GROUP BY t.Accountnumber) SELECT COUNT(DISTINCT va.pwdpinfos_id) as bvs FROM pwd.account_transactions AS t JOIN subquery AS s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit'")->bvs ?? 0);
            $batch3B_bvs = (int) (DB::selectOne("WITH valid_accounts AS (SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at FROM hc_accounts AS ha JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id join hcbop_stats on htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE ha.batch_no = 'Batch-3-B' AND trans_send LIKE '%t1%' AND htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and htr.created_at >= '2026-01-01 00:00:00' and htr.responseCode ='200' AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL) and ha.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%')), subquery AS (SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date FROM pwd.account_transactions AS t JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL) AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate) AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at GROUP BY t.Accountnumber) SELECT COUNT(DISTINCT va.pwdpinfos_id) as bvs FROM pwd.account_transactions AS t JOIN subquery AS s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date JOIN valid_accounts AS va ON t.Accountnumber = va.account_no WHERE t.transactiontype = 'debit'")->bvs ?? 0);
            $group2 = ['batch1_bvs' => $batch1_bvs, 'batch2_limited' => $batch2_limited, 'batch3_bvs' => $batch3_bvs, 'batch3B_bvs' => $batch3B_bvs];

            $cr1b1 = (int) (DB::selectOne("SELECT count(*) as cr FROM pwd.hcboptrans_responses LEFT JOIN hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t1%' AND hcboptrans_responses.created_at < '2025-01-08 00:00:00' AND hcboptrans_responses.responseCode = '200'")->cr ?? 0);
            $cr2b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) AS cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null) and hcboptrans_responses.created_at >= '2025-01-01 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t2%')")->cr ?? 0);
            $cr1b2 = (int) (DB::selectOne("SELECT count(distinct hc_accounts.pwdpinfos_id ) as cr FROM pwd.hcbop_topups INNER JOIN hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id LEFT JOIN hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t1%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' AND hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') AND hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2024-08-01 00:00:00'")->cr ?? 0);
            $cr2b2 = (int) (DB::selectOne("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups INNER JOIN hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id LEFT JOIN hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id LEFT JOIN hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t2%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null) and hcboptrans_responses.created_at >= '2025-03-28 00:00:00'")->cr ?? 0);
            $cr3b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null) and hcboptrans_responses.created_at >= '2025-03-24 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t3%')")->cr ?? 0);
            $cr4b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null) and hcboptrans_responses.created_at >= '2025-05-15 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t4%')")->cr ?? 0);
            $cr5b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null) and hcboptrans_responses.created_at >= '2025-10-09 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t5%')")->cr ?? 0);
            $cr6b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t6%')")->cr ?? 0);
            $cr7b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions7 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t7%')")->cr ?? 0);
             $cr8b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions8 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t8%')")->cr ?? 0);
             $cr9b1 = (int) (DB::selectOne("SELECT COUNT(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions9 is not null) and hcboptrans_responses.created_at >= '2026-09-01 00:00:00' AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t9%')")->cr ?? 0);
            $cr3b2 = (int) (DB::selectOne("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t3%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null) and hcboptrans_responses.created_at >= '2025-05-19 00:00:00'")->cr ?? 0);
            $cr4b2 = (int) (DB::selectOne("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t4%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null) and hcboptrans_responses.created_at >= '2025-10-09 00:00:00'")->cr ?? 0);
            $cr5b2 = (int) (DB::selectOne("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t5%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00'")->cr ?? 0);
            $cr6b2 = (int) (DB::selectOne("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t6%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions6 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00'")->cr ?? 0);
            $cr7b2 = (int) (DB::selectOne("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t7%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions7 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00'")->cr ?? 0);
            $cr8b2 = (int) (DB::selectOne("SELECT count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups inner join hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t8%' and hcbop_topups.soft_del is null AND hcboptrans_responses.responseCode = '200' and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block like 'Blocked Debit%') and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions8 is not null) and hcboptrans_responses.created_at >= '2026-09-01 00:00:00'")->cr ?? 0);
            $cr1b3 = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2024-10-07 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like 't1%' and soft_del is null)")->cr ?? 0);
            $cr2b3 = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null) and hcboptrans_responses.created_at >= '2026-01-01 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t2%' and soft_del is null)")->cr ?? 0);
            $cr4b3 = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t4%' and soft_del is null)")->cr ?? 0);
            $cr5b3 = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null) and hcboptrans_responses.created_at >= '2026-09-01 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t5%' and soft_del is null)")->cr ?? 0);
            $cr1b3B = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null) and hcboptrans_responses.created_at >= '2025-01-01 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like 't1%' and soft_del is null)")->cr ?? 0);
            $cr3b3 = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' and trans_send like '%t3%' and soft_del is null)")->cr ?? 0);
            $cr2b3B = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null) and hcboptrans_responses.created_at >= '2026-04-28 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like '%t2%' and soft_del is null)")->cr ?? 0);
            // Align with AllbatchController::Year (dashboard /api/hc/year) — was 2026-01-11
            $cr3b3B = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null) and hcboptrans_responses.created_at >= '2026-06-18 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like '%t3%' and soft_del is null)")->cr ?? 0);
            $cr4b3B = (int) (DB::selectOne("SELECT count(distinct hcbop_stats.pwdpinfos_id) as cr FROM pwd.hcbop_stats LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id WHERE hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null) and hcboptrans_responses.created_at >= '2026-09-01 00:00:00' and hcbop_stats.pwdpinfos_id in (select pwdpinfos_id from hc_accounts where registrations_id in (select id from hcbop_registrations where temp_block is null)) AND hcboptrans_responses.responseCode = '200' AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' and trans_send like '%t4%' and soft_del is null)")->cr ?? 0);

            $group3 = ['cr1b1' => $cr1b1, 'cr2b1' => $cr2b1, 'cr1b2' => $cr1b2, 'cr2b2' => $cr2b2, 'cr3b1' => $cr3b1, 'cr4b1' => $cr4b1, 'cr5b1' => $cr5b1, 'cr6b1' => $cr6b1,'cr3b2' => $cr3b2, 'cr4b2' => $cr4b2,'cr5b2' => $cr5b2, 'cr1b3' => $cr1b3,'cr2b3' => $cr2b3, 'cr1b3B' => $cr1b3B,'cr6b2' => $cr6b2, 'cr7b1' => $cr7b1,'cr3b3' => $cr3b3, 'cr2b3B' => $cr2b3B,'cr7b2' => $cr7b2,'cr8b1' => $cr8b1,'cr4b3' => $cr4b3,'cr3b3B' => $cr3b3B,'cr8b2' => $cr8b2,'cr9b1' => $cr9b1,'cr5b3' => $cr5b3,'cr4b3B' => $cr4b3B];

            $genderCounts = DB::select("SELECT pwdpinfos.gender, COUNT(DISTINCT himmatcards.pwdpinfos_id)AS gender_count, (SELECT COUNT(DISTINCT himmatcards.pwdpinfos_id) FROM himmatcards LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id WHERE himmatcards.soft_del IS NULL AND hc_verifier.verification_status = 'Verified') AS total_verified FROM himmatcards LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id INNER JOIN pwdpinfos ON hc_verifier.pwdpinfos_id = pwdpinfos.id WHERE himmatcards.soft_del IS NULL AND hc_verifier.verification_status = 'Verified' GROUP BY pwdpinfos.gender");
            $verifiedByDistrict = DB::select("SELECT bdistricts.name as district, COUNT(DISTINCT hc_verifier.pwdpinfos_id) AS verified_count from himmatcards left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id JOIN bdistricts on bdistricts.id = hc_verifier.district WHERE himmatcards.soft_del IS NULL AND hc_verifier.verification_status = 'Verified' GROUP BY bdistricts.id, bdistricts.name order by bdistricts.name");
            $verifiedByDivision = DB::select("SELECT divisions.name as division, COUNT(*) AS verified_count from himmatcards LEFT JOIN hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id JOIN bdistricts on bdistricts.id = hc_verifier.district join divisions on bdistricts.division_id = divisions.id WHERE himmatcards.soft_del IS NULL AND verification_status = 'Verified' GROUP BY divisions.name order by divisions.name");
            $group4 = ['genderCounts' => $genderCounts, 'verifiedByDistrict' => $verifiedByDistrict, 'verifiedByDivision' => $verifiedByDivision];

            $bvs = $group2['batch1_bvs'] + $group2['batch2_limited'] + $group2['batch3_bvs'] + $group2['batch3B_bvs'];

            // 👈 FIXED GROUP5 - 3 SEPARATE ARRAYS!
            $dataSharedWithExcel_HC = [
                ["date" => "06-09-2024", "data" => "1424"],
                ["date" => "05-09-2024", "data" => "1748"],
                ["date" => "04-09-2024", "data" => "1658"],
                ["date" => "03-09-2024", "data" => "1704"],
                ["date" => "02-09-2024", "data" => "1983"],
                ["date" => "01-09-2024", "data" => "780"],
                ["date" => "31-08-2024", "data" => "1042"],
                ["date" => "30-08-2024", "data" => "1191"],
                ["date" => "28-08-2024", "data" => "28939"],
            ];

            $dataSharedWithApi_HC = [
                ["date" => "2024-09-06", "data" => 354],
                ["date" => "2024-09-05", "data" => 407],
                ["date" => "2024-09-04", "data" => 326],
                ["date" => "2024-09-03", "data" => 389],
                ["date" => "2024-09-02", "data" => 456],
                ["date" => "2024-09-01", "data" => 205],
                ["date" => "2024-08-31", "data" => 258],
                ["date" => "2024-08-30", "data" => 311],
                ["date" => "2024-08-28", "data" => 28939],
            ];

            $dataSharedByDirectorPCRDP_HC = [
                ["date" => "13-10-2024", "data" => "2026"],
                ["date" => "12-10-2024", "data" => "1981"],
                ["date" => "11-10-2024", "data" => "2110"],
                ["date" => "10-10-2024", "data" => "2202"],
                ["date" => "09-10-2024", "data" => "2300"],
                ["date" => "08-10-2024", "data" => "2155"],
                ["date" => "07-10-2024", "data" => "2075"],
                ["date" => "06-10-2024", "data" => "1998"],
                ["date" => "05-10-2024", "data" => "1852"],
            ];

            $districtWiseDistribution_HC = [
                ["district" => "Lahore", "total_batch_1" => 15234, "total_topup_pushed" => 14890, "total_topup_pushed_08" => 3000, "total_topup_pushed_09" => 2900, "total_topup_pushed_10" => 2800, "total_topup_pushed_11" => 2700, "total_topup_pushed_12" => 2490, "percentage" => 97.7],
                ["district" => "Kasur", "total_batch_1" => 8400, "total_topup_pushed" => 8050, "total_topup_pushed_08" => 1600, "total_topup_pushed_09" => 1550, "total_topup_pushed_10" => 1500, "total_topup_pushed_11" => 1450, "total_topup_pushed_12" => 1350, "percentage" => 95.8],
                ["district" => "Sheikhupura", "total_batch_1" => 9100, "total_topup_pushed" => 8700, "total_topup_pushed_08" => 1750, "total_topup_pushed_09" => 1700, "total_topup_pushed_10" => 1650, "total_topup_pushed_11" => 1600, "total_topup_pushed_12" => 1500, "percentage" => 95.6],
                ["district" => "Nankana Sahib", "total_batch_1" => 4800, "total_topup_pushed" => 4600, "total_topup_pushed_08" => 950, "total_topup_pushed_09" => 900, "total_topup_pushed_10" => 850, "total_topup_pushed_11" => 800, "total_topup_pushed_12" => 750, "percentage" => 95.8],
            ];
             $reports = DB::table('pwd_district_summary_report')
    ->whereNotIn('id', ['37', '38', '39', '40', '41', '42'])
    ->orderBy('id')
    ->get();
       // dd($reports);
    $districtWise = [];

    foreach ($reports as $row) {

        $districtWise[$row->district_name] = [

            'registerations' => [
                'male' => (int) $row->male,
                'female' => (int) $row->female,
                'transgender' => (int) $row->transgender,
                'total' => (int) $row->total_count,
            ],

            'shortlisted' => [
             'male' => (int) $row->shortlisted_male,
                'female' => (int) $row->shortlisted_female,
                'transgender' => (int) $row->shortlisted_transgender,
                'total' => (int) $row->shortlisted_total,
            ],

            'verified' => [
              'male' => (int) $row->verified_male,
                'female' => (int) $row->verified_female,
                'transgender' => (int) $row->verified_transgender,
                'total' => (int) $row->verified_total,
            ],

            'Beneficiary' => [
               'male' => (int) $row->beneficiary_male,
                'female' => (int) $row->beneficiary_female,
                'transgender' => (int) $row->beneficiary_transgender,
                'total' => (int) $row->beneficiary_total,
            ],

            'transactions' => [
              'male' => (int) $row->transaction_male,
                'female' => (int) $row->transaction_female,
                'transgender' => (int) $row->transaction_transgender,
                'total' => (int) $row->transaction_total,
            ]
        ];
    }

            $data = [
                'summary' => [
                    'shortlisted' => $group1['shortlisted'], 
                    'verified' => $group1['verified'], 
                    'BOPAccounts' => $group1['BOPAccounts'], 
                    'Cardreceived' => $group1['Cardreceived'], 
                    'Cardpending' => $group1['Cardpending'], 
                    'FundsAllocate' => $group1['FundsAllocate'], 
                    'Transaction' => $bvs, 
                    'TransactionBatch1' => $group2['batch1_bvs'], 
                    'TransactionBatch2' => $group2['batch2_limited'], 
                    'TransactionBatch3' => $group2['batch3_bvs'],
                    'TransactionBatch3B' => $group2['batch3B_bvs'],
                    'total' => 100000
                ],
                'VerifiedWithRespectToGender' => $group4['genderCounts'],
                'benefitPWDs' => [
                    'benefitted' => $group2['batch1_bvs'], 
                    'benefitted2' => $group2['batch2_limited'], 
                    'benefitted3' => $group2['batch3_bvs'], 
                    'benefitted3B' => $group2['batch3B_bvs'], 
                    'NotBenefitted' => max(0, 35000 - (int) $group2['batch3_bvs'] - (int) $group2['batch3B_bvs']),
                    'total' => 100000
                ],
                'Batch Data' => [$this->buildBatchData($group3)],
                'Beneficiaries_Data' => $this->buildBatch3Data($group2),
                'Benefitedwise_Batches'=> [$this->buildBatchsData($group2)],
                'verifiedByDistrict' => $group4['verifiedByDistrict'],
                'verifiedByDivision' => $group4['verifiedByDivision'],
                'dataSharedWithBop_HC' => [
                    "dataSharedWithExcel_HC" => $dataSharedWithExcel_HC,        // ✅ FIXED!
                    "dataSharedWithApi_HC" => $dataSharedWithApi_HC,            // ✅ FIXED!
                    "dataSharedByDirectorPCRDP_HC" => $dataSharedByDirectorPCRDP_HC  // ✅ FIXED!
                ],
                'districtWiseDistribution_HC' => $districtWiseDistribution_HC,  // ✅ FIXED!
                'district_wise' => $districtWise,
            ];

            // 👈 PUT NEW CACHE LAST - OLD OVERWRITTEN ATOMICALY (NO EMPTY!)
            Cache::put($cacheKey, $data, 5256000);
            Cache::put('dashboard_last_refresh', now(), 5256000);
            Log::info('💾 NEW CACHE SAVED! HAR 2 MIN ACTIVE!');
            
            return $data;
        }
        finally {
            Cache::forget($lockKey);
            Log::info('🔓 LOCK RELEASED!');
        }
    }

    private function buildBatchData($crMetrics) {
        $credittrans9 = $crMetrics['cr9b1'] ?? ($crMetrics['credittrans9'] ?? ($credittrans9 ?? 0));
        $crb2trans8   = $crMetrics['cr8b2'] ?? ($crMetrics['crb2trans8'] ?? ($crb2trans8 ?? 0));
        $crttrans5    = $crMetrics['cr5b3'] ?? ($crMetrics['crttrans5'] ?? ($crttrans5 ?? 0));
        $crttrans4B   = $crMetrics['cr4b3B'] ?? ($crMetrics['crttrans4B'] ?? ($crttrans4B ?? 0));

        return [
            'FY_2024_2025' => [
                'title' => 'FY 2024-2025',
                'months' => [
                    ['month' => 'October 2024', 'total' => 40000, 'successful' => $crMetrics['cr1b1'], 'Pending' => 40000 - $crMetrics['cr1b1']],
                    ['month' => 'January 2025', 'total' => 65000, 'successful' => $crMetrics['cr2b1'] + $crMetrics['cr1b2'], 'Pending' => 65000 - ($crMetrics['cr2b1'] + $crMetrics['cr1b2'])],
                    ['month' => 'March 2025', 'total' => 65000, 'successful' => $crMetrics['cr3b1'] + $crMetrics['cr2b2'], 'Pending' => 65000 - ($crMetrics['cr3b1'] + $crMetrics['cr2b2'])],
                    ['month' => 'May 2025', 'total' => 65000, 'successful' => $crMetrics['cr4b1'] + $crMetrics['cr3b2'], 'Pending' => 65000 - ($crMetrics['cr4b1'] + $crMetrics['cr3b2'])]
                ]
            ],
            'FY_2025_2026' => [
                'title' => 'FY 2025-2026',
                'months' => [
                    [
                        'month' => 'September 2025', 'total' => '85000',
                        'successful' => $crMetrics['cr1b3'] + $crMetrics['cr5b1'] + $crMetrics['cr4b2'],
                        'Pending' => 85000 - ($crMetrics['cr5b1'] + $crMetrics['cr4b2'] + $crMetrics['cr1b3']),
                    ],
                    ['month' => 'December 2025', 'total' => '100000',
                        'successful' => $crMetrics['cr1b3B'] + $crMetrics['cr2b3'] + $crMetrics['cr5b2'] + $crMetrics['cr6b1'],
                        'Pending' => 100000 - ($crMetrics['cr1b3B'] + $crMetrics['cr2b3'] + $crMetrics['cr5b2'] + $crMetrics['cr6b1']),],
                    ['month' => 'March 2026', 'total' => '100000',
                        'successful' => $crMetrics['cr2b3B'] + $crMetrics['cr3b3'] + $crMetrics['cr6b2'] + $crMetrics['cr7b1'],
                        'Pending' => 100000 - ($crMetrics['cr2b3B'] + $crMetrics['cr3b3'] + $crMetrics['cr6b2'] + $crMetrics['cr7b1']),],
                    ['month' => 'June 2026', 'total' => '100000',
                        'successful' => $crMetrics['cr3b3B'] + $crMetrics['cr4b3'] + $crMetrics['cr7b2'] + $crMetrics['cr8b1'],
                        'Pending' => 100000 - ($crMetrics['cr3b3B'] + $crMetrics['cr4b3'] + $crMetrics['cr7b2'] + $crMetrics['cr8b1']),]
                    
                ]
            ],
            'FY_2026_2027' => [
                'title' => 'FY 2026-2027',
                'months' => [
                    [
                        'month' => 'September 2026',
                        'total' => '100000',
                        'successful' => $crMetrics['cr4b3B'] + $crMetrics['cr5b3'] + $crMetrics['cr8b2'] + $crMetrics['cr9b1'],
                        'Pending' => 100000 - ($crMetrics['cr4b3B'] + $crMetrics['cr5b3'] + $crMetrics['cr8b2'] + $crMetrics['cr9b1']),
                    ]
                ],
            ]
        ];
    }

private function buildBatch3Data($bvsData)
{
    return [
    [
        'title' => 'Batch 1',
        'value' => (int) $bvsData['batch1_bvs'],
        'child' => new \stdClass() // empty object {}
    ],
    [
        'title' => 'Batch 2',
        'value' => 25000,
        'child' => new \stdClass() // empty object {}
    ],
    [
        'title' => 'Batch 3',
        'value' => 35000,
        'child' => [
            [
                'title' => 'A',
                'value' => '20,000'
            ],
            [
                'title' => 'B',
                'value' => '15,000'
            ]
        ]
    ]
];

}



 private function buildBatchsData($bvsData)
{
    // Extract individual values
    $batch1 = (int) ($bvsData['batch1_bvs'] ?? 0);
    $batch2 = (int) ($bvsData['batch2_limited'] ?? 0);
    $batch3A = (int) ($bvsData['batch3_bvs']?? 0);
    $batch3B = (int) ($bvsData['batch3B_bvs']?? 0);

    // Calculate total
    $total = 100000;
    $remaining = $total - ($batch1 + $batch2 + $batch3A + $batch3B);

    // Return formatted data
   return [
    'Data' => [
        [
            'Tile' => 'Batch#1 PWDs',
            'Value' => $batch1,
            'Color' => '#febd59'
        ],
        [
            'Tile' => 'Batch#2 PWDs',
            'Value' => $batch2,
            'Color' => '#de991a'
        ],
        [
            'Tile' => 'Batch#3-A PWDs',
            'Value' => $batch3A,
            'Color' => '#f4a226' 
        ],
        [
            'Tile' => 'Batch#3-B PWDs',
            'Value' => $batch3B,
            'Color' => '#ffbc58ff' 
        ],
        
        [
            'Tile' => 'Remaining PWDs',
            'Value' => $remaining,
            'Color' => '#ffde59'
        ]
    ]
];

}



}