<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateSpedDebitBatch1SummaryProcedureAndEvent extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('debit_sped_batch1_summary')) {
            DB::statement("
                CREATE TABLE debit_sped_batch1_summary (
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

        foreach (['t1'] as $transactionType) {
            DB::statement("
                INSERT INTO debit_sped_batch1_summary (batch_no, transaction_type, cr_count)
                SELECT 'SPED-Batch-1', ?, 0
                WHERE NOT EXISTS (
                    SELECT 1 FROM debit_sped_batch1_summary
                    WHERE batch_no = 'SPED-Batch-1' AND transaction_type = ?
                )
           ", [$transactionType, $transactionType]);
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS update_sped_debit_batch1_summary');

        DB::unprepared("
            CREATE PROCEDURE update_sped_debit_batch1_summary()
            BEGIN
                DECLARE v_t1_count INT;
                DECLARE v_execution_time TIME;

                SET v_execution_time = CURTIME();

                 SELECT COALESCE(COUNT(DISTINCT t.Accountnumber), 0) INTO v_t1_count
                FROM pwd.account_transactions t
                JOIN recent_debit_transactions subquery
                    ON t.Accountnumber = subquery.Accountnumber
                    AND t.adate = subquery.last_entry_date
                JOIN valid_hc_accounts accounts
                    ON t.hc_account_id = accounts.hc_account_id
                WHERE t.transactiontype = 'debit';

                UPDATE debit_sped_batch1_summary
                SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
                WHERE batch_no = 'SPED-Batch-1' AND transaction_type = 't1';
            END
        ");

        DB::unprepared('DROP EVENT IF EXISTS evt_update_sped_debit_batch1_summary');

        DB::unprepared("
            CREATE EVENT evt_update_sped_debit_batch1_summary
            ON SCHEDULE EVERY 30 MINUTE
            STARTS CURRENT_TIMESTAMP
            ON COMPLETION PRESERVE
            ENABLE
            DO
                CALL update_sped_debit_batch1_summary()
        ");

        DB::unprepared('CALL update_sped_debit_batch1_summary()');
    }

    public function down()
    {
        DB::unprepared('DROP EVENT IF EXISTS evt_update_sped_debit_batch1_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_sped_debit_batch1_summary');
        DB::statement("DELETE FROM debit_sped_batch1_summary WHERE batch_no = 'SPED-Batch-1'");
    }
}
