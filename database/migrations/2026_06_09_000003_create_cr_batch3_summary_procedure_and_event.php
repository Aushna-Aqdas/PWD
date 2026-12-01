<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCrBatch3SummaryProcedureAndEvent extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('cr_batch3_summary')) {
            DB::statement("
                CREATE TABLE cr_batch3_summary (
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

        foreach (['t1', 't2', 't3'] as $transactionType) {
            DB::statement("
                INSERT INTO cr_batch3_summary (batch_no, transaction_type, cr_count)
                SELECT 'Batch-3', ?, 0
                WHERE NOT EXISTS (
                    SELECT 1 FROM cr_batch3_summary
                    WHERE batch_no = 'Batch-3' AND transaction_type = ?
                )
            ", [$transactionType, $transactionType]);
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS update_cr_batch3_summary');

        DB::unprepared("
            CREATE PROCEDURE update_cr_batch3_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_t2_count INT;
                DECLARE v_t3_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t1_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2024-10-07 00:00:00'
                  AND hcbop_stats.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts
                          WHERE registrations_id IN (
                              SELECT id FROM hcbop_registrations WHERE temp_block IS NULL
                          )
                      )
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts
                          WHERE batch_no = 'Batch-3' AND trans_send LIKE 't1%' AND soft_del IS NULL
                      );

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t2_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2026-01-01 00:00:00'
                  AND hcbop_stats.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts
                          WHERE registrations_id IN (
                              SELECT id FROM hcbop_registrations WHERE temp_block IS NULL
                          )
                      )
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts
                          WHERE batch_no = 'Batch-3' AND trans_send LIKE '%t2%' AND soft_del IS NULL
                      );

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t3_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL
                      )
                  AND hcboptrans_responses.created_at >= '2026-04-28 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                          SELECT pwdpinfos_id FROM hc_accounts
                          WHERE batch_no = 'Batch-3' AND trans_send LIKE '%t3%'
                      );

                UPDATE cr_batch3_summary
                SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-3' AND transaction_type = 't1';

                UPDATE cr_batch3_summary
                SET cr_count = v_t2_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-3' AND transaction_type = 't2';

                UPDATE cr_batch3_summary
                SET cr_count = v_t3_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'Batch-3' AND transaction_type = 't3';
            END
        ");

        DB::unprepared('DROP EVENT IF EXISTS evt_update_cr_batch3_summary');

        DB::unprepared("
            CREATE EVENT evt_update_cr_batch3_summary
            ON SCHEDULE EVERY 30 MINUTE
            STARTS CURRENT_TIMESTAMP
            ON COMPLETION PRESERVE
            ENABLE
            DO
                CALL update_cr_batch3_summary()
        ");

        DB::unprepared('CALL update_cr_batch3_summary()');
    }

    public function down()
    {
        DB::unprepared('DROP EVENT IF EXISTS evt_update_cr_batch3_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_cr_batch3_summary');
        DB::statement("DELETE FROM cr_batch3_summary WHERE batch_no = 'Batch-3'");
    }
}
