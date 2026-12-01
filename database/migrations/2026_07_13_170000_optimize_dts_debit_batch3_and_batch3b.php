<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Split Batch-3 / Batch-3-B debit into per-tranche procedures (like batch-wise split).
 * Each run is smaller + staggered events so they don't pile up.
 *
 * Batch-3:  update_dts_debit_batch3_t1 .. t4
 * Batch-3-B: update_dts_debit_batch3b_t1 .. t3
 * Wrappers: update_dts_debit_batch3 / update_dts_debit_batch3b (call all tranches)
 *
 * Does NOT CALL on migrate.
 */
class OptimizeDtsDebitBatch3AndBatch3b extends Migration
{
    public function up()
    {
        $procs = [
            'update_dts_debit_batch3',
            'update_dts_debit_batch3_t1', 'update_dts_debit_batch3_t2',
            'update_dts_debit_batch3_t3', 'update_dts_debit_batch3_t4',
            'update_dts_debit_batch3b',
            'update_dts_debit_batch3b_t1', 'update_dts_debit_batch3b_t2',
            'update_dts_debit_batch3b_t3',
        ];
        foreach ($procs as $p) {
            DB::unprepared("DROP PROCEDURE IF EXISTS {$p}");
        }

        $events = [
            'evt_dts_debit_batch3', 'evt_dts_debit_batch3b',
            'evt_dts_debit_batch3_t1', 'evt_dts_debit_batch3_t2',
            'evt_dts_debit_batch3_t3', 'evt_dts_debit_batch3_t4',
            'evt_dts_debit_batch3b_t1', 'evt_dts_debit_batch3b_t2',
            'evt_dts_debit_batch3b_t3',
        ];
        foreach ($events as $e) {
            DB::unprepared("DROP EVENT IF EXISTS {$e}");
        }

        // Batch-3 tranches
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t1', 'lock_dts_d_b3_t1', 'tmp_d3_t1',
            'Batch-3', 't1', 'verification_date IS NOT NULL', '2024-09-30 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t2', 'lock_dts_d_b3_t2', 'tmp_d3_t2',
            'Batch-3', 't2', 'transactions2 IS NOT NULL', '2026-01-01 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t3', 'lock_dts_d_b3_t3', 'tmp_d3_t3',
            'Batch-3', 't3', 'transactions3 IS NOT NULL', '2026-04-28 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t4', 'lock_dts_d_b3_t4', 'tmp_d3_t4',
            'Batch-3', 't4', 'transactions4 IS NOT NULL', '2026-06-18 00:00:00'
        );

        // Batch-3-B tranches
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3b_t1', 'lock_dts_d_b3b_t1', 'tmp_d3b_t1',
            'Batch-3-B', 't1', 'verification_date IS NOT NULL', '2026-01-01 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3b_t2', 'lock_dts_d_b3b_t2', 'tmp_d3b_t2',
            'Batch-3-B', 't2', 'transactions2 IS NOT NULL', '2026-04-28 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3b_t3', 'lock_dts_d_b3b_t3', 'tmp_d3b_t3',
            'Batch-3-B', 't3', 'transactions3 IS NOT NULL', '2026-06-18 00:00:00'
        );

        // Wrappers (manual full refresh)
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch3()
            BEGIN
                CALL update_dts_debit_batch3_t1();
                CALL update_dts_debit_batch3_t2();
                CALL update_dts_debit_batch3_t3();
                CALL update_dts_debit_batch3_t4();
            END
        ");
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch3b()
            BEGIN
                CALL update_dts_debit_batch3b_t1();
                CALL update_dts_debit_batch3b_t2();
                CALL update_dts_debit_batch3b_t3();
            END
        ");

        // Staggered events — one tranche at a time
        $specs = [
            ['evt_dts_debit_batch3_t1', 'update_dts_debit_batch3_t1', 35],
            ['evt_dts_debit_batch3_t2', 'update_dts_debit_batch3_t2', 40],
            ['evt_dts_debit_batch3_t3', 'update_dts_debit_batch3_t3', 45],
            ['evt_dts_debit_batch3_t4', 'update_dts_debit_batch3_t4', 50],
            ['evt_dts_debit_batch3b_t1', 'update_dts_debit_batch3b_t1', 55],
            ['evt_dts_debit_batch3b_t2', 'update_dts_debit_batch3b_t2', 60],
            ['evt_dts_debit_batch3b_t3', 'update_dts_debit_batch3b_t3', 65],
        ];
        foreach ($specs as [$evt, $proc, $mins]) {
            DB::unprepared("
                CREATE EVENT {$evt}
                ON SCHEDULE EVERY 60 MINUTE
                STARTS CURRENT_TIMESTAMP + INTERVAL {$mins} MINUTE
                ON COMPLETION PRESERVE
                ENABLE
                DO CALL {$proc}()
            ");
        }
    }

    public function down()
    {
        // Keep wrappers; drop tranche procs/events if rolling back this migration only
    }

    /**
     * Batch-1/2 style: slim temp + EXISTS, but only one tranche.
     * Temp limited to accounts with that trans_tag (smaller extract).
     * Swap only that batch + side + trans_tag.
     */
    private function createDebitTrancheProc(
        string $procName,
        string $lockName,
        string $tmpName,
        string $batchNo,
        string $transTag,
        string $topupCond,
        string $dtFrom
    ): void {
        $label = str_replace('-', '', $procName); // unused, for clarity
        unset($label);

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
                SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci,
                       STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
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
                WHERE side = 'debit'
                  AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                  AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, '{$batchNo}', '{$transTag}', 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM hc_accounts ha
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                      AND ha.trans_send LIKE '%{$transTag}%'
                      AND htr.responseCode = '200'
                      AND htr.created_at >= '{$dtFrom}'
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$topupCond})
                      AND ha.registrations_id NOT IN (
                          SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                      )
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM {$tmpName} t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district;

                DROP TEMPORARY TABLE IF EXISTS {$tmpName};

                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                      AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                      AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                COMMIT;

                DO RELEASE_LOCK('{$lockName}');
            END
        ");
    }
}
