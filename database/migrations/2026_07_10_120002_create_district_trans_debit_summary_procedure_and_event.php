<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateDistrictTransDebitSummaryProcedureAndEvent extends Migration
{
    public function up()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_debit_summary');

        DB::unprepared("
            CREATE PROCEDURE update_district_trans_debit_summary()
            proc_debit: BEGIN
                DECLARE v_execution_time TIME;

                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DO RELEASE_LOCK('lock_dts_debit');
                    RESIGNAL;
                END;

                -- Skip if previous debit refresh still running (prevents empty-table errors)
                IF GET_LOCK('lock_dts_debit', 0) != 1 THEN
                    LEAVE proc_debit;
                END IF;

                SET v_execution_time = CURTIME();

                -- Build into staging first (main table stays readable during long debit run)
                DELETE FROM district_trans_summary_stg WHERE side = 'debit';

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )

                -- Batch-1 t1 (views: recent_debit_transactions + valid_hc_accounts)
                SELECT
                    hc_accounts.district,
                    'Batch-1',
                    't1',
                    'debit',
                    COUNT(DISTINCT t.Accountnumber),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.account_transactions t
                JOIN recent_debit_transactions subquery
                  ON t.Accountnumber = subquery.Accountnumber
                 AND t.adate = subquery.last_entry_date
                JOIN valid_hc_accounts accounts
                  ON t.hc_account_id = accounts.hc_account_id
                JOIN hc_accounts
                  ON accounts.pwdpinfos_id = hc_accounts.pwdpinfos_id
                WHERE t.transactiontype = 'debit'
                GROUP BY hc_accounts.district

                UNION ALL

                -- Batch-1 t2..t8
                SELECT
                    va.district,
                    'Batch-1',
                    va.trans_tag,
                    'debit',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't2' trans_tag,'2025-01-01 00:00:00' dt_from,2 tx_no
                        UNION ALL SELECT 't3','2025-03-24 00:00:00',3
                        UNION ALL SELECT 't4','2025-05-15 00:00:00',4
                        UNION ALL SELECT 't5','2025-10-09 00:00:00',5
                        UNION ALL SELECT 't6','2026-01-01 00:00:00',6
                        UNION ALL SELECT 't7','2026-04-28 00:00:00',7
                        UNION ALL SELECT 't8','2026-06-18 00:00:00',8
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no='Batch-1' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id=htr.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at>=m.dt_from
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
                WHERE EXISTS (
                    SELECT 1 FROM pwd.account_transactions t
                    WHERE t.Accountnumber=va.account_no AND t.transactiontype='debit'
                      AND STR_TO_DATE(t.adate,'%m/%d/%Y %l:%i:%s %p')>va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag

                UNION ALL

                -- Batch-2 t1 (special, 25000 cap)
                SELECT
                    va.district,
                    'Batch-2',
                    't1',
                    'debit',
                    CASE
                        WHEN COUNT(DISTINCT va.pwdpinfos_id) > 25000 THEN 25000
                        ELSE COUNT(DISTINCT va.pwdpinfos_id)
                    END,
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM (
                    SELECT ha.district, ha.account_no, ha.pwdpinfos_id
                    FROM hc_accounts ha
                    JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE ha.batch_no = 'Batch-2'
                      AND ha.trans_send LIKE '%t1%'
                      AND ha.soft_del IS NULL
                      AND htr.responseCode = '200'
                      AND htr.created_at >= '2024-08-06 00:00:00'
                      AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                      AND ha.registrations_id NOT IN (
                          SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                      )
                ) va
                JOIN (
                    SELECT
                        t.Accountnumber,
                        MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
                    FROM pwd.account_transactions t
                    JOIN hc_accounts ac ON t.Accountnumber = ac.account_no
                    WHERE t.transactiontype = 'debit' AND ac.batch_no = 'Batch-2'
                    GROUP BY t.Accountnumber
                ) ld ON ld.Accountnumber = va.account_no
                JOIN pwd.account_transactions t
                  ON t.Accountnumber = ld.Accountnumber
                 AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = ld.last_entry_date
                 AND t.transactiontype = 'debit'
                GROUP BY va.district

                UNION ALL

                -- Batch-2 t2..t7
                SELECT
                    va.district,
                    'Batch-2',
                    va.trans_tag,
                    'debit',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't2' trans_tag,'2025-03-28 00:00:00' dt_from,2 tx_no
                        UNION ALL SELECT 't3','2025-05-19 00:00:00',3
                        UNION ALL SELECT 't4','2025-10-09 00:00:00',4
                        UNION ALL SELECT 't5','2026-01-01 00:00:00',5
                        UNION ALL SELECT 't6','2026-04-28 00:00:00',6
                        UNION ALL SELECT 't7','2026-06-18 00:00:00',7
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no='Batch-2' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at>=m.dt_from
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
                WHERE EXISTS (
                    SELECT 1 FROM pwd.account_transactions t
                    WHERE t.Accountnumber=va.account_no AND t.transactiontype='debit'
                      AND STR_TO_DATE(t.adate,'%m/%d/%Y %l:%i:%s %p')>va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag

                UNION ALL

                -- Batch-3 t1..t4
                SELECT
                    va.district,
                    'Batch-3',
                    va.trans_tag,
                    'debit',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't1' trans_tag,'2024-09-30 00:00:00' dt_from,1 tx_no
                        UNION ALL SELECT 't2','2026-01-01 00:00:00',2
                        UNION ALL SELECT 't3','2026-04-28 00:00:00',3
                        UNION ALL SELECT 't4','2026-06-18 00:00:00',4
                    ) m
                    JOIN hc_accounts ha ON ha.batch_no='Batch-3' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id=htr.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at>=m.dt_from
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
                    SELECT 1 FROM pwd.account_transactions t
                    WHERE t.Accountnumber=va.account_no AND t.transactiontype='debit'
                      AND (t.transaction_code<>'BLB' OR t.transaction_code IS NULL)
                      AND NOT EXISTS (
                          SELECT 1 FROM decredits_by_BLB d
                          WHERE d.Referenceno=t.Referenceno AND d.adate=t.adate
                      )
                      AND STR_TO_DATE(t.adate,'%m/%d/%Y %l:%i:%s %p')>va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag

                UNION ALL

                -- Batch-3-B t1..t3
                SELECT
                    va.district,
                    'Batch-3-B',
                    va.trans_tag,
                    'debit',
                    COUNT(DISTINCT va.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM (
                    SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM (
                        SELECT 't1' trans_tag,'2026-01-01 00:00:00' dt_from,1 tx_no
                        UNION ALL SELECT 't2','2026-04-28 00:00:00',2
                        UNION ALL SELECT 't3','2026-06-18 00:00:00',3
                    ) m
                    JOIN hc_accounts ha
                      ON ha.batch_no LIKE '%3-B%'
                     AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
                     AND ha.district IS NOT NULL
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id=ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id=htr.pwdpinfos_id
                    WHERE htr.responseCode='200' AND htr.created_at>=m.dt_from
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                      AND (
                           (m.tx_no=1 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                        OR (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                        OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                      )
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM pwd.account_transactions t
                    WHERE t.Accountnumber=va.account_no AND t.transactiontype='debit'
                      AND (t.transaction_code<>'BLB' OR t.transaction_code IS NULL)
                      AND NOT EXISTS (
                          SELECT 1 FROM decredits_by_BLB d
                          WHERE d.Referenceno=t.Referenceno AND d.adate=t.adate
                      )
                      AND STR_TO_DATE(t.adate,'%m/%d/%Y %l:%i:%s %p')>va.trans_created_at
                )
                GROUP BY va.district, va.trans_tag;

                -- Quick swap only (milliseconds) — dashboard never sees empty debit data
                START TRANSACTION;
                    DELETE FROM district_trans_summary WHERE side = 'debit';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_debit');
            END
        ");

        // No CALL on migrate — debit is heavy; refresh manually / via event.
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_debit_summary');
        DB::statement("DELETE FROM district_trans_summary WHERE side = 'debit'");
    }
}
