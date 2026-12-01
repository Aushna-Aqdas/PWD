<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * FINAL: 2 procedures (credit + debit), 1 table (district_trans_summary).
 * Run SEPARATELY so credit is saved even if debit is slow:
 *   CALL update_district_trans_credit_summary();
 *   CALL update_district_trans_debit_summary();
 * Does NOT CALL on migrate.
 */
class CreateDistrictTransSummaryCreditAndDebitProceduresFinal extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE district_trans_summary CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::statement('ALTER TABLE district_trans_summary_stg CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_credit_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_debit_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS fix_district_trans_credit_batch3b_t3');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_credit_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_debit_summary');

        DB::unprepared(
'
CREATE PROCEDURE update_district_trans_credit_summary()
            proc_credit: BEGIN
                DECLARE v_execution_time TIME;

                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DO RELEASE_LOCK(\'lock_dts_credit\');
                    RESIGNAL;
                END;

                IF GET_LOCK(\'lock_dts_credit\', 0) != 1 THEN
                    LEAVE proc_credit;
                END IF;

                SET SESSION collation_connection = \'utf8mb4_unicode_ci\';
                SET v_execution_time = CURTIME();

                DELETE FROM district_trans_summary_stg WHERE side = \'credit\';

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )

                SELECT
                    ha.district,
                    \'Batch-1\',
                    \'t1\',
                    \'credit\',
                    COUNT(*),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcboptrans_responses hr
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-1\'
                  AND hr.created_at < \'2025-01-08 00:00:00\'
                  AND hr.responseCode LIKE \'200\'
                GROUP BY ha.district

                UNION ALL

                SELECT
                    ha.district,
                    \'Batch-1\',
                    x.trans_tag,
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM (
                    SELECT \'t2\' trans_tag, \'transactions2\' topup_col, \'2025-01-01 00:00:00\' dt_from
                    UNION ALL SELECT \'t3\',\'transactions3\',\'2025-03-24 00:00:00\'
                    UNION ALL SELECT \'t4\',\'transactions4\',\'2025-05-15 00:00:00\'
                    UNION ALL SELECT \'t5\',\'transactions5\',\'2025-10-09 00:00:00\'
                    UNION ALL SELECT \'t6\',\'transactions6\',\'2026-01-01 00:00:00\'
                    UNION ALL SELECT \'t7\',\'transactions7\',\'2026-04-28 00:00:00\'
                    UNION ALL SELECT \'t8\',\'transactions8\',\'2026-06-18 00:00:00\'
                ) x
                JOIN hc_accounts ha
                  ON ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-1\'
                 AND ha.trans_send LIKE CONCAT(\'%\', x.trans_tag, \'%\')
                JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ha.pwdpinfos_id
                JOIN hcbop_stats hs ON hs.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.responseCode LIKE \'200\'
                  AND hr.created_at >= x.dt_from
                  AND (
                        (x.topup_col = \'transactions2\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                     OR (x.topup_col = \'transactions3\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                     OR (x.topup_col = \'transactions4\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                     OR (x.topup_col = \'transactions5\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                     OR (x.topup_col = \'transactions6\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                     OR (x.topup_col = \'transactions7\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                     OR (x.topup_col = \'transactions8\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
                  )
                GROUP BY ha.district, x.trans_tag

                UNION ALL

                SELECT
                    ha.district,
                    \'Batch-2\',
                    x.trans_tag,
                    \'credit\',
                    COUNT(DISTINCT ht.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM (
                    SELECT \'t1\' trans_tag, \'verification_date\' topup_col, \'2024-08-01 00:00:00\' dt_from
                    UNION ALL SELECT \'t2\',\'transactions2\',\'2025-03-28 00:00:00\'
                    UNION ALL SELECT \'t3\',\'transactions3\',\'2025-05-19 00:00:00\'
                    UNION ALL SELECT \'t4\',\'transactions4\',\'2025-10-09 00:00:00\'
                    UNION ALL SELECT \'t5\',\'transactions5\',\'2026-01-01 00:00:00\'
                    UNION ALL SELECT \'t6\',\'transactions6\',\'2026-04-28 00:00:00\'
                    UNION ALL SELECT \'t7\',\'transactions7\',\'2026-06-18 00:00:00\'
                ) x
                JOIN pwd.hcbop_topups ht ON ht.soft_del IS NULL
                INNER JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ht.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-2\'
                  AND ha.trans_send LIKE CONCAT(\'%\', x.trans_tag, \'%\')
                  AND hr.responseCode = \'200\'
                  AND hr.created_at >= x.dt_from
                  AND ha.registrations_id NOT IN (
                      SELECT id FROM hcbop_registrations WHERE temp_block LIKE \'Blocked Debit%\'
                  )
                  AND (
                        (x.topup_col = \'verification_date\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                     OR (x.topup_col = \'transactions2\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                     OR (x.topup_col = \'transactions3\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                     OR (x.topup_col = \'transactions4\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                     OR (x.topup_col = \'transactions5\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                     OR (x.topup_col = \'transactions6\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                     OR (x.topup_col = \'transactions7\' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                  )
                GROUP BY ha.district, x.trans_tag

                UNION ALL

                SELECT
                    ha.district,
                    \'Batch-3\',
                    \'t1\',
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND hr.created_at >= \'2024-10-07 00:00:00\'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE \'200\'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3\' AND trans_send LIKE \'t1%\' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                SELECT
                    ha.district,
                    \'Batch-3\',
                    \'t2\',
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
                  AND hr.created_at >= \'2026-01-01 00:00:00\'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE \'200\'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3\' AND trans_send LIKE \'%t2%\' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                SELECT
                    ha.district,
                    \'Batch-3\',
                    \'t3\',
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
                  AND hr.created_at >= \'2026-04-28 00:00:00\'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE \'200\'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3\' AND trans_send LIKE \'%t3%\' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                SELECT
                    ha.district,
                    \'Batch-3\',
                    \'t4\',
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL)
                  AND hr.created_at >= \'2026-06-18 00:00:00\'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE \'200\'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3\' AND trans_send LIKE \'%t4%\' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                -- Batch-3-B t1
                SELECT
                    ha.district,
                    \'Batch-3-B\',
                    \'t1\',
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha
                  ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3-B\'
                 AND ha.soft_del IS NULL
                 AND ha.trans_send LIKE \'t1%\'
                 AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND hr.created_at >= \'2025-01-01 00:00:00\'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE \'200\'
                GROUP BY ha.district

                UNION ALL

                -- Batch-3-B t2
                SELECT
                    ha.district,
                    \'Batch-3-B\',
                    \'t2\',
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha
                  ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3-B\'
                 AND ha.soft_del IS NULL
                 AND ha.trans_send LIKE \'%t2%\'
                 AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
                  AND hr.created_at >= \'2026-04-28 00:00:00\'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE \'200\'
                GROUP BY ha.district

                UNION ALL

                -- Batch-3-B t3
                SELECT
                    ha.district,
                    \'Batch-3-B\',
                    \'t3\',
                    \'credit\',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha
                  ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3-B\'
                 AND ha.soft_del IS NULL
                 AND ha.trans_send LIKE \'%t3%\'
                 AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
                  AND hr.created_at >= \'2026-06-18 00:00:00\'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE \'200\'
                GROUP BY ha.district;

                START TRANSACTION;
                    DELETE FROM district_trans_summary WHERE side = \'credit\';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = \'credit\';
                COMMIT;

                DO RELEASE_LOCK(\'lock_dts_credit\');
            END
'
        );

        DB::unprepared(
'
CREATE PROCEDURE update_district_trans_debit_summary()
            proc_debit: BEGIN
                DECLARE v_execution_time TIME;

                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DROP TEMPORARY TABLE IF EXISTS tmp_dts_debit;
                    DROP TEMPORARY TABLE IF EXISTS tmp_dts_last_b2;
                    DO RELEASE_LOCK(\'lock_dts_debit\');
                    RESIGNAL;
                END;

                IF GET_LOCK(\'lock_dts_debit\', 0) != 1 THEN
                    LEAVE proc_debit;
                END IF;

                SET SESSION collation_connection = \'utf8mb4_unicode_ci\';
                SET v_execution_time = CURTIME();

                DELETE FROM district_trans_summary_stg WHERE side = \'debit\';

                DROP TEMPORARY TABLE IF EXISTS tmp_dts_debit;
                CREATE TEMPORARY TABLE tmp_dts_debit (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    Referenceno VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    adate VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    transaction_code VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
                    adate_dt DATETIME NULL,
                    KEY idx_acc_dt (Accountnumber, adate_dt),
                    KEY idx_ref_adate (Referenceno, adate)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

                INSERT INTO tmp_dts_debit (Accountnumber, Referenceno, adate, transaction_code, adate_dt)
                SELECT
                    t.Accountnumber COLLATE utf8mb4_unicode_ci,
                    t.Referenceno COLLATE utf8mb4_unicode_ci,
                    t.adate COLLATE utf8mb4_unicode_ci,
                    t.transaction_code COLLATE utf8mb4_unicode_ci,
                    STR_TO_DATE(t.adate, \'%m/%d/%Y %l:%i:%s %p\')
                FROM pwd.account_transactions t
                INNER JOIN (
                    SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no
                    FROM hc_accounts
                    WHERE account_no IS NOT NULL
                      AND account_no <> \'\'
                ) ha ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = \'debit\';

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )
                SELECT
                    hc_accounts.district,
                    \'Batch-1\',
                    \'t1\',
                    \'debit\',
                    COUNT(DISTINCT t.Accountnumber),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM pwd.account_transactions t
                JOIN recent_debit_transactions subquery
                  ON t.Accountnumber COLLATE utf8mb4_unicode_ci = subquery.Accountnumber COLLATE utf8mb4_unicode_ci
                 AND t.adate COLLATE utf8mb4_unicode_ci = subquery.last_entry_date COLLATE utf8mb4_unicode_ci
                JOIN valid_hc_accounts accounts
                  ON t.hc_account_id = accounts.hc_account_id
                JOIN hc_accounts
                  ON accounts.pwdpinfos_id = hc_accounts.pwdpinfos_id
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = \'debit\'
                GROUP BY hc_accounts.district;

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )
                SELECT
                    va.district,
                    \'Batch-1\',
                    va.trans_tag,
                    \'debit\',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT \'t2\' trans_tag,\'2025-01-01 00:00:00\' dt_from,2 tx_no
                        UNION ALL SELECT \'t3\',\'2025-03-24 00:00:00\',3
                        UNION ALL SELECT \'t4\',\'2025-05-15 00:00:00\',4
                        UNION ALL SELECT \'t5\',\'2025-10-09 00:00:00\',5
                        UNION ALL SELECT \'t6\',\'2026-01-01 00:00:00\',6
                        UNION ALL SELECT \'t7\',\'2026-04-28 00:00:00\',7
                        UNION ALL SELECT \'t8\',\'2026-06-18 00:00:00\',8
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-1\'
                     AND ha.trans_send LIKE CONCAT(\'%\',m.trans_tag,\'%\')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id=htr.pwdpinfos_id
                    WHERE htr.responseCode=\'200\' AND htr.created_at>=m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE \'Blocked Debit%\')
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
                WHERE EXISTS (
                    SELECT 1 FROM tmp_dts_debit t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag;

                -- Separate temp for Batch-2 last debit (avoids #1137 reopen of tmp_dts_debit)
                DROP TEMPORARY TABLE IF EXISTS tmp_dts_last_b2;
                CREATE TEMPORARY TABLE tmp_dts_last_b2 (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    last_entry_date DATETIME NULL,
                    KEY idx_acc (Accountnumber, last_entry_date)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

                INSERT INTO tmp_dts_last_b2 (Accountnumber, last_entry_date)
                SELECT t.Accountnumber, MAX(t.adate_dt)
                FROM tmp_dts_debit t
                JOIN hc_accounts ac ON t.Accountnumber = ac.account_no COLLATE utf8mb4_unicode_ci
                WHERE ac.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-2\'
                GROUP BY t.Accountnumber;

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )
                SELECT
                    va.district,
                    \'Batch-2\',
                    \'t1\',
                    \'debit\',
                    CASE
                        WHEN COUNT(DISTINCT va.pwdpinfos_id) > 25000 THEN 25000
                        ELSE COUNT(DISTINCT va.pwdpinfos_id)
                    END,
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM (
                    SELECT ha.district, ha.account_no, ha.pwdpinfos_id
                    FROM hc_accounts ha
                    JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-2\'
                      AND ha.trans_send LIKE \'%t1%\'
                      AND ha.soft_del IS NULL
                      AND htr.responseCode = \'200\'
                      AND htr.created_at >= \'2024-08-06 00:00:00\'
                      AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                      AND ha.registrations_id NOT IN (
                          SELECT id FROM hcbop_registrations WHERE temp_block LIKE \'Blocked Debit%\'
                      )
                ) va
                JOIN tmp_dts_last_b2 ld
                  ON ld.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                GROUP BY va.district;

                DROP TEMPORARY TABLE IF EXISTS tmp_dts_last_b2;

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )
                SELECT
                    va.district,
                    \'Batch-2\',
                    va.trans_tag,
                    \'debit\',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT \'t2\' trans_tag,\'2025-03-28 00:00:00\' dt_from,2 tx_no
                        UNION ALL SELECT \'t3\',\'2025-05-19 00:00:00\',3
                        UNION ALL SELECT \'t4\',\'2025-10-09 00:00:00\',4
                        UNION ALL SELECT \'t5\',\'2026-01-01 00:00:00\',5
                        UNION ALL SELECT \'t6\',\'2026-04-28 00:00:00\',6
                        UNION ALL SELECT \'t7\',\'2026-06-18 00:00:00\',7
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-2\'
                     AND ha.trans_send LIKE CONCAT(\'%\',m.trans_tag,\'%\')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    WHERE htr.responseCode=\'200\' AND htr.created_at>=m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE \'Blocked Debit%\')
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
                WHERE EXISTS (
                    SELECT 1 FROM tmp_dts_debit t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag;

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )
                SELECT
                    va.district,
                    \'Batch-3\',
                    va.trans_tag,
                    \'debit\',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT \'t1\' trans_tag,\'2024-09-30 00:00:00\' dt_from,1 tx_no
                        UNION ALL SELECT \'t2\',\'2026-01-01 00:00:00\',2
                        UNION ALL SELECT \'t3\',\'2026-04-28 00:00:00\',3
                        UNION ALL SELECT \'t4\',\'2026-06-18 00:00:00\',4
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3\'
                     AND ha.trans_send LIKE CONCAT(\'%\',m.trans_tag,\'%\')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id=htr.pwdpinfos_id
                    WHERE htr.responseCode=\'200\' AND htr.created_at>=m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE \'Blocked Debit%\')
                      AND (
                           (m.tx_no=1 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                        OR (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                        OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                        OR (m.tx_no=4 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                      )
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM tmp_dts_debit t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND (t.transaction_code <> \'BLB\' OR t.transaction_code IS NULL)
                      AND NOT EXISTS (
                          SELECT 1 FROM decredits_by_BLB d
                          WHERE d.Referenceno COLLATE utf8mb4_unicode_ci = t.Referenceno
                            AND d.adate COLLATE utf8mb4_unicode_ci = t.adate
                      )
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag;

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )
                SELECT
                    va.district,
                    \'Batch-3-B\',
                    va.trans_tag,
                    \'debit\',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    \'PROCEDURE_UPDATE\'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT \'t1\' trans_tag,\'2026-01-01 00:00:00\' dt_from,1 tx_no
                        UNION ALL SELECT \'t2\',\'2026-04-28 00:00:00\',2
                        UNION ALL SELECT \'t3\',\'2026-06-18 00:00:00\',3
                    ) m
                    JOIN hc_accounts ha
                      ON ha.batch_no COLLATE utf8mb4_unicode_ci = \'Batch-3-B\'
                     AND ha.trans_send LIKE CONCAT(\'%\',m.trans_tag,\'%\')
                     AND ha.district IS NOT NULL
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id=htr.pwdpinfos_id
                    WHERE htr.responseCode=\'200\' AND htr.created_at>=m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE \'Blocked Debit%\')
                      AND (
                           (m.tx_no=1 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                        OR (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                        OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                      )
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM tmp_dts_debit t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
                      AND (t.transaction_code <> \'BLB\' OR t.transaction_code IS NULL)
                      AND NOT EXISTS (
                          SELECT 1 FROM decredits_by_BLB d
                          WHERE d.Referenceno COLLATE utf8mb4_unicode_ci = t.Referenceno
                            AND d.adate COLLATE utf8mb4_unicode_ci = t.adate
                      )
                      AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag;

                DROP TEMPORARY TABLE IF EXISTS tmp_dts_debit;

                START TRANSACTION;
                    DELETE FROM district_trans_summary WHERE side = \'debit\';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = \'debit\';
                COMMIT;

                DO RELEASE_LOCK(\'lock_dts_debit\');
            END
'
        );

        DB::unprepared("
            CREATE EVENT evt_update_district_trans_credit_summary
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 2 MINUTE
            ON COMPLETION PRESERVE
            ENABLE
            DO CALL update_district_trans_credit_summary()
        ");

        DB::unprepared("
            CREATE EVENT evt_update_district_trans_debit_summary
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 15 MINUTE
            ON COMPLETION PRESERVE
            ENABLE
            DO CALL update_district_trans_debit_summary()
        ");
    }

    public function down()
    {
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_credit_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_debit_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_credit_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_debit_summary');
    }
}
