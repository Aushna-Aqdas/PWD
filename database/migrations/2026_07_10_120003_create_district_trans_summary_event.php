<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateDistrictTransSummaryEvent extends Migration
{
    public function up()
    {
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

                IF GET_LOCK('lock_dts_all', 0) != 1 THEN
                    LEAVE proc_all;
                END IF;

                CALL update_district_trans_credit_summary();
                CALL update_district_trans_debit_summary();

                DO RELEASE_LOCK('lock_dts_all');
            END
        ");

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
    }
}
