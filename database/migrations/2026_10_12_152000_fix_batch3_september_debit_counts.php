<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Fix Batch-3 t5 / Batch-3-B t4 Debit showing 0 on Director + DD dashboards.
 *
 * Root cause: September debit procs/events existed in code but summary tables
 * were never filled (migrate does not CALL; manual SQL patch skipped
 * update_debit_batch3(_b)_summary).
 *
 * This migration:
 * 1) Ensures summary rows exist
 * 2) Recreates Director debit summary procs (debit_batch3*_summary)
 * 3) Recreates DD DTS debit tranche procs (district_trans_summary)
 * 4) Enables events + event_scheduler
 * 5) CALLs procs so counts populate immediately
 */
class FixBatch3SeptemberDebitCounts extends Migration
{
    public function up()
    {
        $this->ensureSummaryRows();
        $this->recreateDirectorDebitProcs();
        $this->recreateDtsDebitTrancheProcs();
        $this->ensureEvents();
        $this->refreshCounts();
    }

    public function down()
    {
        // Keep procedures/events; do not wipe counts.
    }

    private function ensureSummaryRows(): void
    {
        $rows = [
            ['debit_batch3_summary', 'Batch-3', 't5'],
            ['debit_batch3b_summary', 'Batch-3-B', 't4'],
            ['cr_batch3_summary', 'Batch-3', 't5'],
            ['cr_batch3b_summary', 'Batch-3-B', 't4'],
        ];

        foreach ($rows as [$table, $batch, $type]) {
            DB::statement(
                "INSERT INTO {$table} (batch_no, transaction_type, cr_count)
                 SELECT ?, ?, 0
                 WHERE NOT EXISTS (
                     SELECT 1 FROM {$table} WHERE batch_no = ? AND transaction_type = ?
                 )",
                [$batch, $type, $batch, $type]
            );
        }
    }

    private function recreateDirectorDebitProcs(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_debit_batch3_summary');
        DB::unprepared($this->directorDebitBatch3());

        DB::unprepared('DROP PROCEDURE IF EXISTS update_debit_batch3b_summary');
        DB::unprepared($this->directorDebitBatch3b());
    }

    private function recreateDtsDebitTrancheProcs(): void
    {
        $specs = [
            ['update_dts_debit_batch3_t5', 'lock_dts_d_b3_t5', 'tmp_d3_t5', 'Batch-3', 't5', 'transactions5 IS NOT NULL', '2026-09-01 00:00:00'],
            ['update_dts_debit_batch3b_t4', 'lock_dts_d_b3b_t4', 'tmp_d3b_t4', 'Batch-3-B', 't4', 'transactions4 IS NOT NULL', '2026-09-01 00:00:00'],
        ];

        foreach ($specs as $s) {
            DB::unprepared('DROP PROCEDURE IF EXISTS ' . $s[0]);
            $this->createDtsDebitTrancheProc(...$s);
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS update_dts_debit_batch3');
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch3()
            BEGIN
                CALL update_dts_debit_batch3_t1();
                CALL update_dts_debit_batch3_t2();
                CALL update_dts_debit_batch3_t3();
                CALL update_dts_debit_batch3_t4();
                CALL update_dts_debit_batch3_t5();
            END
        ");

        DB::unprepared('DROP PROCEDURE IF EXISTS update_dts_debit_batch3b');
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch3b()
            BEGIN
                CALL update_dts_debit_batch3b_t1();
                CALL update_dts_debit_batch3b_t2();
                CALL update_dts_debit_batch3b_t3();
                CALL update_dts_debit_batch3b_t4();
            END
        ");
    }

    private function ensureEvents(): void
    {
        try {
            DB::statement("SET GLOBAL event_scheduler = ON");
        } catch (\Throwable $e) {
            Log::warning('Could not enable event_scheduler: ' . $e->getMessage());
        }

        DB::unprepared('DROP EVENT IF EXISTS evt_dts_debit_batch3_t5');
        DB::unprepared('DROP EVENT IF EXISTS evt_dts_debit_batch3b_t4');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_debit_batch3_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_debit_batch3b_summary');

        DB::unprepared("
            CREATE EVENT evt_dts_debit_batch3_t5
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 5 MINUTE
            ON COMPLETION PRESERVE ENABLE
            DO CALL update_dts_debit_batch3_t5()
        ");
        DB::unprepared("
            CREATE EVENT evt_dts_debit_batch3b_t4
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 10 MINUTE
            ON COMPLETION PRESERVE ENABLE
            DO CALL update_dts_debit_batch3b_t4()
        ");
        DB::unprepared("
            CREATE EVENT evt_update_debit_batch3_summary
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 15 MINUTE
            ON COMPLETION PRESERVE ENABLE
            DO CALL update_debit_batch3_summary()
        ");
        DB::unprepared("
            CREATE EVENT evt_update_debit_batch3b_summary
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 20 MINUTE
            ON COMPLETION PRESERVE ENABLE
            DO CALL update_debit_batch3b_summary()
        ");
    }

    private function refreshCounts(): void
    {
        $calls = [
            'update_dts_debit_batch3_t5',
            'update_dts_debit_batch3b_t4',
            'update_debit_batch3_summary',
            'update_debit_batch3b_summary',
        ];

        foreach ($calls as $proc) {
            try {
                DB::unprepared("CALL {$proc}()");
            } catch (\Throwable $e) {
                Log::error("Failed CALL {$proc}: " . $e->getMessage());
                throw $e;
            }
        }
    }

    private function debitJoinCount($into, $batch, $tag, $column, $date): string
    {
        $va = "
            SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
            FROM hc_accounts AS ha
            JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE ha.batch_no = '{$batch}' AND trans_send LIKE '%{$tag}%'
              AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$column} IS NOT NULL)
              AND htr.created_at >= '{$date}' AND htr.responseCode LIKE '200'
              AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
              AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
        ";

        // Support common adate formats (NULL dates were wiping debit matches)
        $adate = "COALESCE(
            STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p'),
            STR_TO_DATE(t.adate, '%Y-%m-%d %H:%i:%s'),
            STR_TO_DATE(t.adate, '%d/%m/%Y %H:%i:%s'),
            STR_TO_DATE(t.adate, '%m/%d/%Y %H:%i:%s')
        )";

        return "
            SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO {$into}
            FROM pwd.account_transactions AS t
            JOIN (
                SELECT t.Accountnumber, MAX({$adate}) AS last_debit_date
                FROM pwd.account_transactions AS t
                JOIN ({$va}) AS va ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit'
                  AND (transaction_code != 'BLB' OR transaction_code IS NULL)
                  AND {$adate} > va.trans_created_at
                GROUP BY t.Accountnumber
            ) AS s ON t.Accountnumber = s.Accountnumber
               AND {$adate} = s.last_debit_date
            JOIN ({$va}) AS va ON t.Accountnumber = va.account_no
            WHERE t.transactiontype = 'debit';";
    }

    private function directorDebitBatch3(): string
    {
        $body = "DECLARE v_t1_count INT; DECLARE v_t2_count INT; DECLARE v_t3_count INT; DECLARE v_t4_count INT; DECLARE v_t5_count INT; DECLARE v_execution_time TIME; SET v_execution_time = CURTIME();";
        $body .= $this->debitJoinCount('v_t1_count', 'Batch-3', 't1', 'verification_date', '2024-09-30 00:00:00');
        $body .= $this->debitJoinCount('v_t2_count', 'Batch-3', 't2', 'transactions2', '2026-01-01 00:00:00');
        $body .= $this->debitJoinCount('v_t3_count', 'Batch-3', 't3', 'transactions3', '2026-04-28 00:00:00');
        $body .= $this->debitJoinCount('v_t4_count', 'Batch-3', 't4', 'transactions4', '2026-06-18 00:00:00');
        $body .= $this->debitJoinCount('v_t5_count', 'Batch-3', 't5', 'transactions5', '2026-09-01 00:00:00');
        for ($n = 1; $n <= 5; $n++) {
            $body .= "
            UPDATE debit_batch3_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-3' AND transaction_type = 't{$n}';";
        }

        return "CREATE PROCEDURE update_debit_batch3_summary() BEGIN {$body} END";
    }

    private function directorDebitBatch3b(): string
    {
        $body = "DECLARE v_t1_count INT; DECLARE v_t2_count INT; DECLARE v_t3_count INT; DECLARE v_t4_count INT; DECLARE v_execution_time TIME; SET v_execution_time = CURTIME();";
        $body .= $this->debitJoinCount('v_t1_count', 'Batch-3-B', 't1', 'verification_date', '2026-01-01 00:00:00');
        $body .= $this->debitJoinCount('v_t2_count', 'Batch-3-B', 't2', 'transactions2', '2026-04-28 00:00:00');
        $body .= $this->debitJoinCount('v_t3_count', 'Batch-3-B', 't3', 'transactions3', '2026-01-11 00:00:00');
        $body .= $this->debitJoinCount('v_t4_count', 'Batch-3-B', 't4', 'transactions4', '2026-09-01 00:00:00');
        for ($n = 1; $n <= 4; $n++) {
            $body .= "
            UPDATE debit_batch3b_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-3-B' AND transaction_type = 't{$n}';";
        }

        return "CREATE PROCEDURE update_debit_batch3b_summary() BEGIN {$body} END";
    }

    private function createDtsDebitTrancheProc(
        string $procName,
        string $lockName,
        string $tmpName,
        string $batchNo,
        string $transTag,
        string $topupCond,
        string $dtFrom
    ): void {
        $adate = "COALESCE(
            STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p'),
            STR_TO_DATE(t.adate, '%Y-%m-%d %H:%i:%s'),
            STR_TO_DATE(t.adate, '%d/%m/%Y %H:%i:%s'),
            STR_TO_DATE(t.adate, '%m/%d/%Y %H:%i:%s')
        )";

        DB::unprepared("
            CREATE PROCEDURE {$procName}()
            proc_body: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DROP TEMPORARY TABLE IF EXISTS {$tmpName};
                    DO RELEASE_LOCK('{$lockName}');
                    RESIGNAL;
                END;
                IF GET_LOCK('{$lockName}', 0) != 1 THEN LEAVE proc_body; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();
                DROP TEMPORARY TABLE IF EXISTS {$tmpName};
                CREATE TEMPORARY TABLE {$tmpName} (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    adate_dt DATETIME NULL,
                    KEY idx_acc (Accountnumber, adate_dt)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                INSERT INTO {$tmpName} (Accountnumber, adate_dt)
                SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, {$adate}
                FROM pwd.account_transactions t
                INNER JOIN (
                    SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no
                    FROM hc_accounts
                    WHERE batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                      AND trans_send LIKE '%{$transTag}%'
                      AND account_no IS NOT NULL AND account_no <> ''
                ) ha ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit'
                  AND (t.transaction_code COLLATE utf8mb4_unicode_ci <> 'BLB' OR t.transaction_code IS NULL)
                  AND NOT EXISTS (
                      SELECT 1 FROM decredits_by_BLB d
                      WHERE d.Referenceno COLLATE utf8mb4_unicode_ci = t.Referenceno COLLATE utf8mb4_unicode_ci
                        AND d.adate COLLATE utf8mb4_unicode_ci = t.adate COLLATE utf8mb4_unicode_ci
                  );
                DELETE FROM district_trans_summary_stg
                WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}' AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, '{$batchNo}', '{$transTag}', 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM hc_accounts ha
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                      AND ha.trans_send LIKE '%{$transTag}%'
                      AND htr.responseCode LIKE '200'
                      AND htr.created_at >= '{$dtFrom}'
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$topupCond})
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                      AND ha.district IS NOT NULL
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM {$tmpName} t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND t.adate_dt IS NOT NULL
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district;
                DROP TEMPORARY TABLE IF EXISTS {$tmpName};
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}' AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                    INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}' AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                COMMIT;
                DO RELEASE_LOCK('{$lockName}');
            END
        ");
    }
}
