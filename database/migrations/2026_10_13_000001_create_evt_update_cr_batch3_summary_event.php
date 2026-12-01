<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEvtUpdateCrBatch3SummaryEvent extends Migration
{
    public function up()
    {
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
    }

    public function down()
    {
        DB::unprepared('DROP EVENT IF EXISTS evt_update_cr_batch3_summary');
    }
}
