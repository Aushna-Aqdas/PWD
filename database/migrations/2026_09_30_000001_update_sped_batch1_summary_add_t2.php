<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateSpedBatch1SummaryAddT2 extends Migration
{
    public function up()
    {
        DB::statement(" 
            INSERT INTO cr_sped_batch1_summary (batch_no, transaction_type, cr_count)
            SELECT 'SPED-Batch-1', 't2', 0
            WHERE NOT EXISTS (
                SELECT 1 FROM cr_sped_batch1_summary
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't2'
            )
        ");

        DB::unprepared('DROP PROCEDURE IF EXISTS update_sped_batch1_summary');

        DB::unprepared(" 
            CREATE PROCEDURE update_sped_batch1_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_t2_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                SELECT COALESCE(COUNT(*), 0) INTO v_t1_count
                FROM pwd.hcboptrans_responses
                LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
                WHERE batch_no = 'SPED-Batch-1'
                  AND trans_send LIKE '%t1%'
                  AND hcboptrans_responses.created_at >= '2026-06-18 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200';

                SELECT COALESCE(COUNT(*), 0) INTO v_t2_count
                FROM pwd.hcboptrans_responses
                LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
                WHERE batch_no = 'SPED-Batch-1'
                  AND trans_send LIKE '%t2%'
                  AND hcboptrans_responses.created_at >= '2026-09-28 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200';

                UPDATE cr_sped_batch1_summary
                SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't1';

                UPDATE cr_sped_batch1_summary
                SET cr_count = v_t2_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't2';
            END
        ");

        DB::unprepared('CALL update_sped_batch1_summary()');
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_sped_batch1_summary');

        DB::unprepared(" 
            CREATE PROCEDURE update_sped_batch1_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                SELECT COALESCE(COUNT(*), 0) INTO v_t1_count
                FROM pwd.hcboptrans_responses
                LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
                WHERE batch_no = 'SPED-Batch-1'
                  AND trans_send LIKE '%t1%'
                  AND hcboptrans_responses.created_at >= '2026-06-18 00:00:00'
                  AND hcboptrans_responses.responseCode LIKE '200';

                UPDATE cr_sped_batch1_summary
                SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't1';
            END
        ");

        DB::statement("DELETE FROM cr_sped_batch1_summary WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't2'");
    }
}