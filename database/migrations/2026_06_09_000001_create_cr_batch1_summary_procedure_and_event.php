<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCrBatch1SummaryProcedureAndEvent extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('cr_batch1_summary')) {
            DB::statement("
                CREATE TABLE cr_batch1_summary (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    batch_no VARCHAR(20) NOT NULL,
                    transaction_type VARCHAR(10) NOT NULL,
                    cr_count INT UNSIGNED NOT NULL DEFAULT 0,
                    execution_time TIME NULL,
                    updated_by VARCHAR(50) NULL,
                    last_updated TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_batch_transaction (batch_no, transaction_type)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        foreach (['t1', 't2', 't3', 't4', 't5', 't6', 't7'] as $transactionType) {
            DB::statement("
                INSERT INTO cr_batch1_summary (batch_no, transaction_type, cr_count)
                SELECT 'Batch-1', ?, 0
                WHERE NOT EXISTS (
                    SELECT 1 FROM cr_batch1_summary
                    WHERE batch_no = 'Batch-1' AND transaction_type = ?
                )
            ", [$transactionType, $transactionType]);
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS update_cr_batch1_summary');

        DB::unprepared("
            CREATE PROCEDURE update_cr_batch1_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_t2_count INT;
                DECLARE v_t3_count INT;
                DECLARE v_t4_count INT;
                DECLARE v_t5_count INT;
                DECLARE v_t6_count INT;
                DECLARE v_t7_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                SELECT COALESCE(COUNT(*), 0) INTO v_t1_count
                FROM pwd.hcboptrans_responses
                LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
                WHERE batch_no = 'Batch-1'
                  AND trans_send LIKE '%t1%'
                  AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200';

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t2_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2025-01-01 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t2%'
                      );

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t3_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2025-03-24 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t3%'
                      );

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t4_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2025-05-15 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t4%'
                      );

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t5_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2025-10-09 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t5%'
                      );

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t6_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2026-01-01 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t6%'
                      );

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t7_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2026-04-28 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-1' AND trans_send LIKE '%t7%'
                      );

                UPDATE cr_batch1_summary
                SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-1' AND transaction_type = 't1';

                UPDATE cr_batch1_summary
                SET cr_count = v_t2_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-1' AND transaction_type = 't2';

                UPDATE cr_batch1_summary
                SET cr_count = v_t3_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-1' AND transaction_type = 't3';

                UPDATE cr_batch1_summary
                SET cr_count = v_t4_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-1' AND transaction_type = 't4';

                UPDATE cr_batch1_summary
                SET cr_count = v_t5_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-1' AND transaction_type = 't5';

                UPDATE cr_batch1_summary
                SET cr_count = v_t6_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-1' AND transaction_type = 't6';

                UPDATE cr_batch1_summary
                SET cr_count = v_t7_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-1' AND transaction_type = 't7';
            END
        ");

        DB::unprepared('DROP EVENT IF EXISTS evt_update_cr_batch1_summary');

        DB::unprepared("
            CREATE EVENT evt_update_cr_batch1_summary
            ON SCHEDULE EVERY 30 MINUTE
            STARTS CURRENT_TIMESTAMP
            ON COMPLETION PRESERVE
            ENABLE
            DO
                CALL update_cr_batch1_summary()
        ");

        DB::unprepared('CALL update_cr_batch1_summary()');
    }

    public function down()
    {
        DB::unprepared('DROP EVENT IF EXISTS evt_update_cr_batch1_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_cr_batch1_summary');
        DB::statement("DELETE FROM cr_batch1_summary WHERE batch_no = 'Batch-1'");
    }
}
