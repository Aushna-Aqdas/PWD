<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * SAFE refresh: write to stg first, then swap ONLY that batch+side.
 * Credit cannot wipe debit; one batch cannot wipe another.
 * If INSERT into stg fails, main table stays intact.
 *
 *   CALL update_dts_credit_batch1(); ... update_dts_credit_batch3b();
 *   CALL update_dts_debit_batch1();  ... update_dts_debit_batch3b();
 *
 * Does NOT CALL on migrate.
 */
class FixDistrictTransSummarySafeBatchSwap extends Migration
{
    public function up()
    {
        foreach (['update_dts_credit_batch1', 'update_dts_credit_batch2', 'update_dts_credit_batch3', 'update_dts_credit_batch3b',
            'update_dts_debit_batch1', 'update_dts_debit_batch2', 'update_dts_debit_batch3', 'update_dts_debit_batch3b'] as $p) {
            DB::unprepared("DROP PROCEDURE IF EXISTS {$p}");
        }
        // Old full-side wipe events (erased credit when debit ran / reverse)
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_credit_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_debit_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS fix_district_trans_credit_batch3b_t3');
        foreach (['evt_dts_credit_batch1', 'evt_dts_credit_batch2', 'evt_dts_credit_batch3', 'evt_dts_credit_batch3b',
            'evt_dts_debit_batch1', 'evt_dts_debit_batch2', 'evt_dts_debit_batch3', 'evt_dts_debit_batch3b'] as $e) {
            DB::unprepared("DROP EVENT IF EXISTS {$e}");
        }

        $this->creditBatch1();
        $this->creditBatch2();
        $this->creditBatch3();
        $this->creditBatch3b();
        $this->debitBatch1();
        $this->debitBatch2();
        $this->debitBatch3();
        $this->debitBatch3b();
        $this->events();

        // Auto-run events
        try {
            DB::statement('SET GLOBAL event_scheduler = ON');
        } catch (\Throwable $e) {
            // needs SUPER/SYSTEM_VARIABLES_ADMIN — enable manually if this fails
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_credit_summary');
        DB::unprepared("
            CREATE PROCEDURE update_district_trans_credit_summary()
            BEGIN
                CALL update_dts_credit_batch1();
                CALL update_dts_credit_batch2();
                CALL update_dts_credit_batch3();
                CALL update_dts_credit_batch3b();
            END
        ");

        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_debit_summary');
        DB::unprepared("
            CREATE PROCEDURE update_district_trans_debit_summary()
            BEGIN
                CALL update_dts_debit_batch1();
                CALL update_dts_debit_batch2();
                CALL update_dts_debit_batch3();
                CALL update_dts_debit_batch3b();
            END
        ");
    }

    public function down()
    {
        // Old full-side wipe events (erased credit when debit ran / reverse)
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_credit_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_debit_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS fix_district_trans_credit_batch3b_t3');
        foreach (['evt_dts_credit_batch1', 'evt_dts_credit_batch2', 'evt_dts_credit_batch3', 'evt_dts_credit_batch3b',
            'evt_dts_debit_batch1', 'evt_dts_debit_batch2', 'evt_dts_debit_batch3', 'evt_dts_debit_batch3b'] as $e) {
            DB::unprepared("DROP EVENT IF EXISTS {$e}");
        }
        foreach (['update_dts_credit_batch1', 'update_dts_credit_batch2', 'update_dts_credit_batch3', 'update_dts_credit_batch3b',
            'update_dts_debit_batch1', 'update_dts_debit_batch2', 'update_dts_debit_batch3', 'update_dts_debit_batch3b'] as $p) {
            DB::unprepared("DROP PROCEDURE IF EXISTS {$p}");
        }
    }

    private function creditBatch1()
    {
        DB::unprepared("
            CREATE PROCEDURE update_dts_credit_batch1()
            proc_c1: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN DO RELEASE_LOCK('lock_dts_c_b1'); RESIGNAL; END;
                IF GET_LOCK('lock_dts_c_b1', 0) != 1 THEN LEAVE proc_c1; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DELETE FROM district_trans_summary_stg
                WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-1', 't1', 'credit', COUNT(*), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcboptrans_responses hr
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1'
                  AND hr.created_at < '2025-01-08 00:00:00'
                  AND hr.responseCode LIKE '200'
                  AND ha.district IS NOT NULL
                GROUP BY ha.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-1', x.trans_tag, 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT 't2' trans_tag, 2 tx_no, '2025-01-01 00:00:00' dt_from
                    UNION ALL SELECT 't3',3,'2025-03-24 00:00:00'
                    UNION ALL SELECT 't4',4,'2025-05-15 00:00:00'
                    UNION ALL SELECT 't5',5,'2025-10-09 00:00:00'
                    UNION ALL SELECT 't6',6,'2026-01-01 00:00:00'
                    UNION ALL SELECT 't7',7,'2026-04-28 00:00:00'
                    UNION ALL SELECT 't8',8,'2026-06-18 00:00:00'
                ) x
                JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1'
                 AND ha.trans_send LIKE CONCAT('%', x.trans_tag, '%')
                JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ha.pwdpinfos_id
                JOIN hcbop_stats hs ON hs.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.responseCode LIKE '200' AND hr.created_at >= x.dt_from
                  AND ha.district IS NOT NULL
                  AND (
                        (x.tx_no=2 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                     OR (x.tx_no=3 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                     OR (x.tx_no=4 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                     OR (x.tx_no=5 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                     OR (x.tx_no=6 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                     OR (x.tx_no=7 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                     OR (x.tx_no=8 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
                  )
                GROUP BY ha.district, x.trans_tag;

                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_c_b1');
            END
        ");
    }

    private function creditBatch2()
    {
        DB::unprepared("
            CREATE PROCEDURE update_dts_credit_batch2()
            proc_c2: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN DO RELEASE_LOCK('lock_dts_c_b2'); RESIGNAL; END;
                IF GET_LOCK('lock_dts_c_b2', 0) != 1 THEN LEAVE proc_c2; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DELETE FROM district_trans_summary_stg
                WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-2', x.trans_tag, 'credit', COUNT(DISTINCT ht.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT 't1' trans_tag, 1 tx_no, '2024-08-01 00:00:00' dt_from
                    UNION ALL SELECT 't2',2,'2025-03-28 00:00:00'
                    UNION ALL SELECT 't3',3,'2025-05-19 00:00:00'
                    UNION ALL SELECT 't4',4,'2025-10-09 00:00:00'
                    UNION ALL SELECT 't5',5,'2026-01-01 00:00:00'
                    UNION ALL SELECT 't6',6,'2026-04-28 00:00:00'
                    UNION ALL SELECT 't7',7,'2026-06-18 00:00:00'
                ) x
                JOIN pwd.hcbop_topups ht ON ht.soft_del IS NULL
                INNER JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ht.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2'
                  AND ha.trans_send LIKE CONCAT('%', x.trans_tag, '%')
                  AND hr.responseCode = '200' AND hr.created_at >= x.dt_from
                  AND ha.district IS NOT NULL
                  AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                  AND (
                        (x.tx_no=1 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                     OR (x.tx_no=2 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                     OR (x.tx_no=3 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                     OR (x.tx_no=4 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                     OR (x.tx_no=5 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                     OR (x.tx_no=6 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                     OR (x.tx_no=7 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                  )
                GROUP BY ha.district, x.trans_tag;

                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_c_b2');
            END
        ");
    }

    private function creditBatch3()
    {
        DB::unprepared("
            CREATE PROCEDURE update_dts_credit_batch3()
            proc_c3: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN DO RELEASE_LOCK('lock_dts_c_b3'); RESIGNAL; END;
                IF GET_LOCK('lock_dts_c_b3', 0) != 1 THEN LEAVE proc_c3; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DELETE FROM district_trans_summary_stg
                WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-3', 't1', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3' AND ha.soft_del IS NULL AND ha.trans_send LIKE 't1%'
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND hr.created_at >= '2024-10-07 00:00:00'
                  AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
                  AND hr.responseCode LIKE '200' AND ha.district IS NOT NULL
                GROUP BY ha.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-3', 't2', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3' AND ha.soft_del IS NULL AND ha.trans_send LIKE '%t2%'
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
                  AND hr.created_at >= '2026-01-01 00:00:00'
                  AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
                  AND hr.responseCode LIKE '200' AND ha.district IS NOT NULL
                GROUP BY ha.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-3', 't3', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3' AND ha.soft_del IS NULL AND ha.trans_send LIKE '%t3%'
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
                  AND hr.created_at >= '2026-04-28 00:00:00'
                  AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
                  AND hr.responseCode LIKE '200' AND ha.district IS NOT NULL
                GROUP BY ha.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-3', 't4', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3' AND ha.soft_del IS NULL AND ha.trans_send LIKE '%t4%'
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL)
                  AND hr.created_at >= '2026-06-18 00:00:00'
                  AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
                  AND hr.responseCode LIKE '200' AND ha.district IS NOT NULL
                GROUP BY ha.district;

                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_c_b3');
            END
        ");
    }

    private function creditBatch3b()
    {
        // Exact getBatch4DataB cr1/cr2/cr3 — includes t3
        DB::unprepared("
            CREATE PROCEDURE update_dts_credit_batch3b()
            proc_c3b: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN DO RELEASE_LOCK('lock_dts_c_b3b'); RESIGNAL; END;
                IF GET_LOCK('lock_dts_c_b3b', 0) != 1 THEN LEAVE proc_c3b; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DELETE FROM district_trans_summary_stg
                WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-3-B', 't1', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B'
                 AND ha.soft_del IS NULL AND ha.trans_send LIKE 't1%' AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND hr.created_at >= '2025-01-01 00:00:00'
                  AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
                  AND hr.responseCode LIKE '200'
                GROUP BY ha.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-3-B', 't2', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B'
                 AND ha.soft_del IS NULL AND ha.trans_send LIKE '%t2%' AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
                  AND hr.created_at >= '2026-04-28 00:00:00'
                  AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
                  AND hr.responseCode LIKE '200'
                GROUP BY ha.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT ha.district, 'Batch-3-B', 't3', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B'
                 AND ha.soft_del IS NULL AND ha.trans_send LIKE '%t3%' AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
                  AND hr.created_at >= '2026-06-18 00:00:00'
                  AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
                  AND hr.responseCode LIKE '200'
                GROUP BY ha.district;

                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'credit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_c_b3b');
            END
        ");
    }

    private function debitBatch1()
    {
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch1()
            proc_d1: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DROP TEMPORARY TABLE IF EXISTS tmp_d1;
                    DO RELEASE_LOCK('lock_dts_d_b1');
                    RESIGNAL;
                END;
                IF GET_LOCK('lock_dts_d_b1', 0) != 1 THEN LEAVE proc_d1; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DROP TEMPORARY TABLE IF EXISTS tmp_d1;
                CREATE TEMPORARY TABLE tmp_d1 (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    adate_dt DATETIME NULL,
                    KEY idx_acc (Accountnumber, adate_dt)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

                INSERT INTO tmp_d1 (Accountnumber, adate_dt)
                SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
                FROM pwd.account_transactions t
                INNER JOIN (SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no FROM hc_accounts WHERE batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1' AND account_no IS NOT NULL AND account_no <> '') ha
                  ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit';

                DELETE FROM district_trans_summary_stg
                WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT hc_accounts.district, 'Batch-1', 't1', 'debit', COUNT(DISTINCT t.Accountnumber), v_t, 'PROCEDURE_UPDATE'
                FROM pwd.account_transactions t
                JOIN recent_debit_transactions subquery
                  ON t.Accountnumber COLLATE utf8mb4_unicode_ci = subquery.Accountnumber COLLATE utf8mb4_unicode_ci
                 AND t.adate COLLATE utf8mb4_unicode_ci = subquery.last_entry_date COLLATE utf8mb4_unicode_ci
                JOIN valid_hc_accounts accounts ON t.hc_account_id = accounts.hc_account_id
                JOIN hc_accounts ON accounts.pwdpinfos_id = hc_accounts.pwdpinfos_id
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit'
                  AND hc_accounts.district IS NOT NULL
                GROUP BY hc_accounts.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, 'Batch-1', va.trans_tag, 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't2' trans_tag,2 tx_no,'2025-01-01 00:00:00' dt_from
                        UNION ALL SELECT 't3',3,'2025-03-24 00:00:00'
                        UNION ALL SELECT 't4',4,'2025-05-15 00:00:00'
                        UNION ALL SELECT 't5',5,'2025-10-09 00:00:00'
                        UNION ALL SELECT 't6',6,'2026-01-01 00:00:00'
                        UNION ALL SELECT 't7',7,'2026-04-28 00:00:00'
                        UNION ALL SELECT 't8',8,'2026-06-18 00:00:00'
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at >= m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                      AND (
                           (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                        OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                        OR (m.tx_no=4 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                        OR (m.tx_no=5 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                        OR (m.tx_no=6 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                        OR (m.tx_no=7 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                        OR (m.tx_no=8 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
                      )
                ) va
                WHERE EXISTS (SELECT 1 FROM tmp_d1 t WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci AND t.adate_dt > va.trans_created_at)
                GROUP BY va.district, va.trans_tag;

                DROP TEMPORARY TABLE IF EXISTS tmp_d1;
                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_d_b1');
            END
        ");
    }

    private function debitBatch2()
    {
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch2()
            proc_d2: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DROP TEMPORARY TABLE IF EXISTS tmp_d2;
                    DROP TEMPORARY TABLE IF EXISTS tmp_d2_last;
                    DO RELEASE_LOCK('lock_dts_d_b2');
                    RESIGNAL;
                END;
                IF GET_LOCK('lock_dts_d_b2', 0) != 1 THEN LEAVE proc_d2; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DROP TEMPORARY TABLE IF EXISTS tmp_d2;
                CREATE TEMPORARY TABLE tmp_d2 (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    adate_dt DATETIME NULL,
                    KEY idx_acc (Accountnumber, adate_dt)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

                INSERT INTO tmp_d2 (Accountnumber, adate_dt)
                SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
                FROM pwd.account_transactions t
                INNER JOIN (SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no FROM hc_accounts WHERE batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2' AND account_no IS NOT NULL AND account_no <> '') ha
                  ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit';

                DROP TEMPORARY TABLE IF EXISTS tmp_d2_last;
                CREATE TEMPORARY TABLE tmp_d2_last (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    last_entry_date DATETIME NULL,
                    KEY idx_acc (Accountnumber)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

                INSERT INTO tmp_d2_last (Accountnumber, last_entry_date)
                SELECT Accountnumber, MAX(adate_dt) FROM tmp_d2 GROUP BY Accountnumber;

                DELETE FROM district_trans_summary_stg
                WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, 'Batch-2', 't1', 'debit',
                    CASE WHEN COUNT(DISTINCT va.pwdpinfos_id) > 25000 THEN 25000 ELSE COUNT(DISTINCT va.pwdpinfos_id) END,
                    v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT ha.district, ha.account_no, ha.pwdpinfos_id
                    FROM hc_accounts ha
                    JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2'
                      AND ha.trans_send LIKE '%t1%' AND ha.soft_del IS NULL
                      AND htr.responseCode = '200' AND htr.created_at >= '2024-08-06 00:00:00'
                      AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                ) va
                JOIN tmp_d2_last ld ON ld.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                GROUP BY va.district;

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, 'Batch-2', va.trans_tag, 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't2' trans_tag,2 tx_no,'2025-03-28 00:00:00' dt_from
                        UNION ALL SELECT 't3',3,'2025-05-19 00:00:00'
                        UNION ALL SELECT 't4',4,'2025-10-09 00:00:00'
                        UNION ALL SELECT 't5',5,'2026-01-01 00:00:00'
                        UNION ALL SELECT 't6',6,'2026-04-28 00:00:00'
                        UNION ALL SELECT 't7',7,'2026-06-18 00:00:00'
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at >= m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                      AND (
                           (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                        OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                        OR (m.tx_no=4 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                        OR (m.tx_no=5 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                        OR (m.tx_no=6 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                        OR (m.tx_no=7 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                      )
                ) va
                JOIN hcbop_topups ht ON ht.pwdpinfos_id = va.pwdpinfos_id
                JOIN hcbop_registrations reg ON reg.id = ht.registrations_id
                WHERE EXISTS (SELECT 1 FROM tmp_d2 t WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci AND t.adate_dt > va.trans_created_at)
                GROUP BY va.district, va.trans_tag;

                DROP TEMPORARY TABLE IF EXISTS tmp_d2_last;
                DROP TEMPORARY TABLE IF EXISTS tmp_d2;
                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_d_b2');
            END
        ");
    }

    private function debitBatch3()
    {
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch3()
            proc_d3: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DROP TEMPORARY TABLE IF EXISTS tmp_d3;
                    DO RELEASE_LOCK('lock_dts_d_b3');
                    RESIGNAL;
                END;
                IF GET_LOCK('lock_dts_d_b3', 0) != 1 THEN LEAVE proc_d3; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DROP TEMPORARY TABLE IF EXISTS tmp_d3;
                CREATE TEMPORARY TABLE tmp_d3 (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    Referenceno VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    adate VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    transaction_code VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    adate_dt DATETIME NULL,
                    KEY idx_acc (Accountnumber, adate_dt),
                    KEY idx_ref (Referenceno, adate)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

                INSERT INTO tmp_d3 (Accountnumber, Referenceno, adate, transaction_code, adate_dt)
                SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, t.Referenceno COLLATE utf8mb4_unicode_ci,
                       t.adate COLLATE utf8mb4_unicode_ci, t.transaction_code COLLATE utf8mb4_unicode_ci,
                       STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
                FROM pwd.account_transactions t
                INNER JOIN (SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no FROM hc_accounts WHERE batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3' AND account_no IS NOT NULL AND account_no <> '') ha
                  ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit';

                DELETE FROM district_trans_summary_stg
                WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, 'Batch-3', va.trans_tag, 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't1' trans_tag,1 tx_no,'2024-09-30 00:00:00' dt_from
                        UNION ALL SELECT 't2',2,'2026-01-01 00:00:00'
                        UNION ALL SELECT 't3',3,'2026-04-28 00:00:00'
                        UNION ALL SELECT 't4',4,'2026-06-18 00:00:00'
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at >= m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                      AND (
                           (m.tx_no=1 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                        OR (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                        OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                        OR (m.tx_no=4 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                      )
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM tmp_d3 t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND (t.transaction_code <> 'BLB' OR t.transaction_code IS NULL)
                      AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d WHERE d.Referenceno COLLATE utf8mb4_unicode_ci = t.Referenceno AND d.adate COLLATE utf8mb4_unicode_ci = t.adate)
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag;

                DROP TEMPORARY TABLE IF EXISTS tmp_d3;
                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_d_b3');
            END
        ");
    }

    private function debitBatch3b()
    {
        DB::unprepared("
            CREATE PROCEDURE update_dts_debit_batch3b()
            proc_d3b: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DROP TEMPORARY TABLE IF EXISTS tmp_d3b;
                    DO RELEASE_LOCK('lock_dts_d_b3b');
                    RESIGNAL;
                END;
                IF GET_LOCK('lock_dts_d_b3b', 0) != 1 THEN LEAVE proc_d3b; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();

                DROP TEMPORARY TABLE IF EXISTS tmp_d3b;
                CREATE TEMPORARY TABLE tmp_d3b (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    Referenceno VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    adate VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    transaction_code VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    adate_dt DATETIME NULL,
                    KEY idx_acc (Accountnumber, adate_dt),
                    KEY idx_ref (Referenceno, adate)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

                INSERT INTO tmp_d3b (Accountnumber, Referenceno, adate, transaction_code, adate_dt)
                SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, t.Referenceno COLLATE utf8mb4_unicode_ci,
                       t.adate COLLATE utf8mb4_unicode_ci, t.transaction_code COLLATE utf8mb4_unicode_ci,
                       STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
                FROM pwd.account_transactions t
                INNER JOIN (SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no FROM hc_accounts WHERE batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B' AND account_no IS NOT NULL AND account_no <> '') ha
                  ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit';

                DELETE FROM district_trans_summary_stg
                WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';

                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, 'Batch-3-B', va.trans_tag, 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't1' trans_tag,1 tx_no,'2026-01-01 00:00:00' dt_from
                        UNION ALL SELECT 't2',2,'2026-04-28 00:00:00'
                        UNION ALL SELECT 't3',3,'2026-06-18 00:00:00'
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B'
                     AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%') AND ha.district IS NOT NULL
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at >= m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                      AND (
                           (m.tx_no=1 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                        OR (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                        OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                      )
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM tmp_d3b t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND (t.transaction_code <> 'BLB' OR t.transaction_code IS NULL)
                      AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d WHERE d.Referenceno COLLATE utf8mb4_unicode_ci = t.Referenceno AND d.adate COLLATE utf8mb4_unicode_ci = t.adate)
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag;

                DROP TEMPORARY TABLE IF EXISTS tmp_d3b;
                
                -- Safe swap: only this batch + side
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit'
                      AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_d_b3b');
            END
        ");
    }

    private function events()
    {
        // Staggered so they never all run at once
        $specs = [
            ['evt_dts_credit_batch1', 'update_dts_credit_batch1', 2],
            ['evt_dts_credit_batch2', 'update_dts_credit_batch2', 5],
            ['evt_dts_credit_batch3', 'update_dts_credit_batch3', 8],
            ['evt_dts_credit_batch3b', 'update_dts_credit_batch3b', 11],
            ['evt_dts_debit_batch1', 'update_dts_debit_batch1', 20],
            ['evt_dts_debit_batch2', 'update_dts_debit_batch2', 30],
            ['evt_dts_debit_batch3', 'update_dts_debit_batch3', 40],
            ['evt_dts_debit_batch3b', 'update_dts_debit_batch3b', 50],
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
}
