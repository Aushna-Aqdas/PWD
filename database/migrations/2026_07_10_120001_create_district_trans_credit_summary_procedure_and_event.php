<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateDistrictTransCreditSummaryProcedureAndEvent extends Migration
{
    public function up()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_credit_summary');

        DB::unprepared("
            CREATE PROCEDURE update_district_trans_credit_summary()
            proc_credit: BEGIN
                DECLARE v_execution_time TIME;

                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DO RELEASE_LOCK('lock_dts_credit');
                    RESIGNAL;
                END;

                -- Skip if previous credit refresh still running
                IF GET_LOCK('lock_dts_credit', 0) != 1 THEN
                    LEAVE proc_credit;
                END IF;

                SET v_execution_time = CURTIME();

                -- Build into staging first (main table stays readable)
                DELETE FROM district_trans_summary_stg WHERE side = 'credit';

                INSERT INTO district_trans_summary_stg (
                    district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                )

                -- Batch-1 t1 (special: COUNT(*), created_at < cutoff)
                SELECT
                    ha.district,
                    'Batch-1',
                    't1',
                    'credit',
                    COUNT(*),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcboptrans_responses hr
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE ha.batch_no = 'Batch-1'
                  AND hr.created_at < '2025-01-08 00:00:00'
                  AND hr.responseCode LIKE '200'
                GROUP BY ha.district

                UNION ALL

                -- Batch-1 t2..t8
                SELECT
                    ha.district,
                    'Batch-1',
                    x.trans_tag,
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM (
                    SELECT 't2' trans_tag, 'transactions2' topup_col, '2025-01-01 00:00:00' dt_from
                    UNION ALL SELECT 't3','transactions3','2025-03-24 00:00:00'
                    UNION ALL SELECT 't4','transactions4','2025-05-15 00:00:00'
                    UNION ALL SELECT 't5','transactions5','2025-10-09 00:00:00'
                    UNION ALL SELECT 't6','transactions6','2026-01-01 00:00:00'
                    UNION ALL SELECT 't7','transactions7','2026-04-28 00:00:00'
                    UNION ALL SELECT 't8','transactions8','2026-06-18 00:00:00'
                ) x
                JOIN hc_accounts ha
                  ON ha.batch_no = 'Batch-1'
                 AND ha.trans_send LIKE CONCAT('%', x.trans_tag, '%')
                JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ha.pwdpinfos_id
                JOIN hcbop_stats hs ON hs.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.responseCode LIKE '200'
                  AND hr.created_at >= x.dt_from
                  AND (
                        (x.topup_col = 'transactions2' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                     OR (x.topup_col = 'transactions3' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                     OR (x.topup_col = 'transactions4' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                     OR (x.topup_col = 'transactions5' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                     OR (x.topup_col = 'transactions6' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                     OR (x.topup_col = 'transactions7' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                     OR (x.topup_col = 'transactions8' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
                  )
                GROUP BY ha.district, x.trans_tag

                UNION ALL

                -- Batch-2 t1..t7
                SELECT
                    ha.district,
                    'Batch-2',
                    x.trans_tag,
                    'credit',
                    COUNT(DISTINCT ht.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM (
                    SELECT 't1' trans_tag, 'verification_date' topup_col, '2024-08-01 00:00:00' dt_from
                    UNION ALL SELECT 't2','transactions2','2025-03-28 00:00:00'
                    UNION ALL SELECT 't3','transactions3','2025-05-19 00:00:00'
                    UNION ALL SELECT 't4','transactions4','2025-10-09 00:00:00'
                    UNION ALL SELECT 't5','transactions5','2026-01-01 00:00:00'
                    UNION ALL SELECT 't6','transactions6','2026-04-28 00:00:00'
                    UNION ALL SELECT 't7','transactions7','2026-06-18 00:00:00'
                ) x
                JOIN pwd.hcbop_topups ht ON ht.soft_del IS NULL
                INNER JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ht.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE ha.batch_no = 'Batch-2'
                  AND ha.trans_send LIKE CONCAT('%', x.trans_tag, '%')
                  AND hr.responseCode = '200'
                  AND hr.created_at >= x.dt_from
                  AND ha.registrations_id NOT IN (
                      SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                  )
                  AND (
                        (x.topup_col = 'verification_date' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
                     OR (x.topup_col = 'transactions2' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
                     OR (x.topup_col = 'transactions3' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
                     OR (x.topup_col = 'transactions4' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
                     OR (x.topup_col = 'transactions5' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
                     OR (x.topup_col = 'transactions6' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
                     OR (x.topup_col = 'transactions7' AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
                  )
                GROUP BY ha.district, x.trans_tag

                UNION ALL

                -- Batch-3 t1
                SELECT
                    ha.district,
                    'Batch-3',
                    't1',
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND hr.created_at >= '2024-10-07 00:00:00'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE '200'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no = 'Batch-3' AND trans_send LIKE 't1%' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                -- Batch-3 t2
                SELECT
                    ha.district,
                    'Batch-3',
                    't2',
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
                  AND hr.created_at >= '2026-01-01 00:00:00'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE '200'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no = 'Batch-3' AND trans_send LIKE '%t2%' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                -- Batch-3 t3
                SELECT
                    ha.district,
                    'Batch-3',
                    't3',
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
                  AND hr.created_at >= '2026-04-28 00:00:00'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE '200'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no = 'Batch-3' AND trans_send LIKE '%t3%' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                -- Batch-3 t4
                SELECT
                    ha.district,
                    'Batch-3',
                    't4',
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL)
                  AND hr.created_at >= '2026-06-18 00:00:00'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE '200'
                  AND hr.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no = 'Batch-3' AND trans_send LIKE '%t4%' AND soft_del IS NULL
                  )
                GROUP BY ha.district

                UNION ALL

                -- Batch-3-B t1 (INNER JOIN so district never NULL / wrong batch)
                SELECT
                    ha.district,
                    'Batch-3-B',
                    't1',
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                INNER JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha
                  ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no LIKE '%3-B%'
                 AND ha.soft_del IS NULL
                 AND ha.trans_send LIKE 't1%'
                 AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                  AND hr.created_at >= '2025-01-01 00:00:00'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE '200'
                GROUP BY ha.district

                UNION ALL

                -- Batch-3-B t2
                SELECT
                    ha.district,
                    'Batch-3-B',
                    't2',
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                INNER JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha
                  ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no LIKE '%3-B%'
                 AND ha.soft_del IS NULL
                 AND ha.trans_send LIKE '%t2%'
                 AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
                  AND hr.created_at >= '2026-04-28 00:00:00'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE '200'
                GROUP BY ha.district

                UNION ALL

                -- Batch-3-B t3
                SELECT
                    ha.district,
                    'Batch-3-B',
                    't3',
                    'credit',
                    COUNT(DISTINCT hs.pwdpinfos_id),
                    v_execution_time,
                    'PROCEDURE_UPDATE'
                FROM pwd.hcbop_stats hs
                INNER JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
                INNER JOIN hc_accounts ha
                  ON ha.pwdpinfos_id = hr.pwdpinfos_id
                 AND ha.batch_no LIKE '%3-B%'
                 AND ha.soft_del IS NULL
                 AND ha.trans_send LIKE '%t3%'
                 AND ha.district IS NOT NULL
                WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
                  AND hr.created_at >= '2026-06-18 00:00:00'
                  AND hs.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL)
                  )
                  AND hr.responseCode LIKE '200'
                GROUP BY ha.district;

                -- Quick swap: old data remains until this short transaction
                START TRANSACTION;
                    DELETE FROM district_trans_summary WHERE side = 'credit';
                    INSERT INTO district_trans_summary (
                        district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    )
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'credit';
                COMMIT;

                DO RELEASE_LOCK('lock_dts_credit');
            END
        ");

        // No CALL on migrate — refresh manually / via event after procedure create.
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_credit_summary');
        DB::statement("DELETE FROM district_trans_summary WHERE side = 'credit'");
    }
}
