<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixSpedBatch1T1SummaryQuery extends Migration
{
    public function up()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_sped_batch1_summary');

        DB::unprepared(" 
            CREATE PROCEDURE update_sped_batch1_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_t2_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t1_count
                FROM pwd.hcbop_stats
                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                WHERE hcboptrans_responses.pwdpinfos_id IN (
                    SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
                )
                  AND hcboptrans_responses.created_at >= '2026-06-18 00:00:00'
                  AND hcbop_stats.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE registrations_id IN (
                          SELECT id FROM hcbop_registrations WHERE temp_block IS NULL
                      )
                  )
                  AND hcboptrans_responses.responseCode = '200'
                  AND hcboptrans_responses.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts
                      WHERE batch_no = 'SPED-Batch-1'
                        AND trans_send LIKE '%t1%'
                        AND soft_del IS NULL
                  );

                                SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t2_count
                                FROM pwd.hcbop_stats
                                LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                                WHERE hcboptrans_responses.pwdpinfos_id IN (
                                        SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
                                )
                                    AND hcboptrans_responses.created_at >= '2026-09-28 00:00:00'
                                    AND hcbop_stats.pwdpinfos_id IN (
                                            SELECT pwdpinfos_id FROM hc_accounts
                                            WHERE registrations_id IN (
                                                    SELECT id FROM hcbop_registrations WHERE temp_block IS NULL
                                            )
                                    )
                                    AND hcboptrans_responses.responseCode = '200'
                                    AND hcboptrans_responses.pwdpinfos_id IN (
                                            SELECT pwdpinfos_id FROM hc_accounts
                                            WHERE batch_no = 'SPED-Batch-1'
                                                AND trans_send LIKE '%t2%'
                                                AND soft_del IS NULL
                                    );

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
}