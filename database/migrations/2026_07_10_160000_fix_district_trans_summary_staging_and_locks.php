<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FixDistrictTransSummaryStagingAndLocks extends Migration
{
    public function up()
    {
        // Staging table: heavy queries write here first; main table stays readable
        if (!Schema::hasTable('district_trans_summary_stg')) {
            DB::statement("
                CREATE TABLE district_trans_summary_stg (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    district VARCHAR(20) NOT NULL,
                    batch_no VARCHAR(20) NOT NULL,
                    trans_tag VARCHAR(10) NOT NULL,
                    side ENUM('credit', 'debit') NOT NULL,
                    total_count INT UNSIGNED NOT NULL DEFAULT 0,
                    execution_time TIME NULL,
                    updated_by VARCHAR(50) NULL,
                    last_updated TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_stg_district_batch_trans_side (district, batch_no, trans_tag, side),
                    KEY idx_stg_side (side)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        // Recreate procedures with staging + GET_LOCK (classes from earlier migration files)
        require_once database_path('migrations/2026_07_10_120001_create_district_trans_credit_summary_procedure_and_event.php');
        require_once database_path('migrations/2026_07_10_120002_create_district_trans_debit_summary_procedure_and_event.php');

        (new CreateDistrictTransCreditSummaryProcedureAndEvent())->up();
        (new CreateDistrictTransDebitSummaryProcedureAndEvent())->up();

        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_summary');
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_summary');

        DB::unprepared("
            CREATE PROCEDURE update_district_trans_summary()
            proc_all: BEGIN
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DO RELEASE_LOCK('lock_dts_all');
                    RESIGNAL;
                END;

                -- If previous full refresh still running, skip (do not overlap)
                IF GET_LOCK('lock_dts_all', 0) != 1 THEN
                    LEAVE proc_all;
                END IF;

                CALL update_district_trans_credit_summary();
                CALL update_district_trans_debit_summary();

                DO RELEASE_LOCK('lock_dts_all');
            END
        ");

        // 60 min interval — debit often takes longer than 30 min
        DB::unprepared("
            CREATE EVENT evt_update_district_trans_summary
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 5 MINUTE
            ON COMPLETION PRESERVE
            ENABLE
            DO
                CALL update_district_trans_summary()
        ");
    }

    public function down()
    {
        DB::unprepared('DROP EVENT IF EXISTS evt_update_district_trans_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS update_district_trans_summary');
        Schema::dropIfExists('district_trans_summary_stg');
    }
}
