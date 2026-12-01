<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateSpedDebitBatch1SummaryAddT2 extends Migration
{
    public function up()
    {
        DB::statement(" 
            INSERT INTO debit_sped_batch1_summary (batch_no, transaction_type, cr_count)
            SELECT 'SPED-Batch-1', 't2', 0
            WHERE NOT EXISTS (
                SELECT 1 FROM debit_sped_batch1_summary
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't2'
            )
        ");

        DB::unprepared('DROP PROCEDURE IF EXISTS update_sped_debit_batch1_summary');

        DB::unprepared(" 
            CREATE PROCEDURE update_sped_debit_batch1_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_t2_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO v_t1_count
                FROM pwd.account_transactions AS t
                JOIN (
                    SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                    FROM pwd.account_transactions AS t
                    JOIN (
                        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                        FROM hc_accounts AS ha
                        JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                        JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                        JOIN himmatcards AS hcd ON hcd.pwdpinfos_id = ha.pwdpinfos_id AND hcd.sed = 2
                        WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t1%'
                          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                          AND htr.created_at >= '2026-06-18 00:00:00' AND htr.responseCode = '200'
                          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                    ) AS va ON t.Accountnumber = va.account_no
                    WHERE t.transactiontype = 'debit'
                      AND (transaction_code != 'BLB' OR transaction_code IS NULL)
                      AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                    GROUP BY t.Accountnumber
                ) AS s ON t.Accountnumber = s.Accountnumber
                   AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
                JOIN (
                    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                    FROM hc_accounts AS ha
                    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                    JOIN himmatcards AS hcd ON hcd.pwdpinfos_id = ha.pwdpinfos_id AND hcd.sed = 2
                    WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t1%'
                      AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                      AND htr.created_at >= '2026-06-18 00:00:00' AND htr.responseCode = '200'
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                ) AS va ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit';

                SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO v_t2_count
                FROM pwd.account_transactions AS t
                JOIN (
                    SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                    FROM pwd.account_transactions AS t
                    JOIN (
                        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                        FROM hc_accounts AS ha
                        JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                        JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                        JOIN himmatcards AS hcd ON hcd.pwdpinfos_id = ha.pwdpinfos_id AND hcd.sed = 2
                        WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t2%'
                          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                          AND htr.created_at >= '2026-09-28 00:00:00' AND htr.responseCode = '200'
                          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                    ) AS va ON t.Accountnumber = va.account_no
                    WHERE t.transactiontype = 'debit'
                      AND (transaction_code != 'BLB' OR transaction_code IS NULL)
                      AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                    GROUP BY t.Accountnumber
                ) AS s ON t.Accountnumber = s.Accountnumber
                   AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
                JOIN (
                    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                    FROM hc_accounts AS ha
                    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                    JOIN himmatcards AS hcd ON hcd.pwdpinfos_id = ha.pwdpinfos_id AND hcd.sed = 2
                    WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t2%'
                      AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                      AND htr.created_at >= '2026-09-28 00:00:00' AND htr.responseCode = '200'
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                ) AS va ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit';

                UPDATE debit_sped_batch1_summary
                SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't1';

                UPDATE debit_sped_batch1_summary
                SET cr_count = v_t2_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't2';
            END
        ");

        DB::unprepared('CALL update_sped_debit_batch1_summary()');
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_sped_debit_batch1_summary');

        DB::unprepared(" 
            CREATE PROCEDURE update_sped_debit_batch1_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO v_t1_count
                FROM pwd.account_transactions AS t
                JOIN (
                    SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                    FROM pwd.account_transactions AS t
                    JOIN (
                        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                        FROM hc_accounts AS ha
                        JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                        JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                        JOIN himmatcards AS hcd ON hcd.pwdpinfos_id = ha.pwdpinfos_id AND hcd.sed = 2
                        WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t1%'
                          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                          AND htr.created_at >= '2026-06-18 00:00:00' AND htr.responseCode = '200'
                          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                    ) AS va ON t.Accountnumber = va.account_no
                    WHERE t.transactiontype = 'debit'
                      AND (transaction_code != 'BLB' OR transaction_code IS NULL)
                      AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                    GROUP BY t.Accountnumber
                ) AS s ON t.Accountnumber = s.Accountnumber
                   AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
                JOIN (
                    SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
                    FROM hc_accounts AS ha
                    JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                    JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
                    JOIN himmatcards AS hcd ON hcd.pwdpinfos_id = ha.pwdpinfos_id AND hcd.sed = 2
                    WHERE ha.batch_no = 'SPED-Batch-1' AND trans_send LIKE '%t1%'
                      AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
                      AND htr.created_at >= '2026-06-18 00:00:00' AND htr.responseCode = '200'
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                ) AS va ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit';

                UPDATE debit_sped_batch1_summary
                SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't1';
            END
        ");

        DB::statement("DELETE FROM debit_sped_batch1_summary WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't2'");
    }
}