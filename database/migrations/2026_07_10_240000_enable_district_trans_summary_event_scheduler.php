<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Enable MySQL event_scheduler and (re)create auto-refresh events.
 */
class EnableDistrictTransSummaryEventScheduler extends Migration
{
    public function up()
    {
        // Turn scheduler ON (requires privilege; fail loudly so you know)
        DB::statement('SET GLOBAL event_scheduler = ON');

        $specs = [
            ['evt_dts_credit_batch1', 'update_dts_credit_batch1', 2],
            ['evt_dts_credit_batch2', 'update_dts_credit_batch2', 5],
            ['evt_dts_credit_batch3', 'update_dts_credit_batch3', 8],
            ['evt_dts_credit_batch3b', 'update_dts_credit_batch3b', 11],
            ['evt_dts_debit_batch1', 'update_dts_debit_batch1', 20],
            ['evt_dts_debit_batch2', 'update_dts_debit_batch2', 30],
            ['evt_dts_debit_batch3', 'update_dts_debit_batch3', 40],
            ['evt_dts_debit_batch3b', 'update_dts_debit_batch3b', 50],
        ];

        foreach ($specs as [$evt, $proc, $mins]) {
            DB::unprepared("DROP EVENT IF EXISTS {$evt}");
            DB::unprepared("
                CREATE EVENT {$evt}
                ON SCHEDULE EVERY 60 MINUTE
                STARTS CURRENT_TIMESTAMP + INTERVAL {$mins} MINUTE
                ON COMPLETION PRESERVE
                ENABLE
                DO
                    CALL {$proc}()
            ");
        }
    }

    public function down()
    {
        foreach ([
            'evt_dts_credit_batch1', 'evt_dts_credit_batch2', 'evt_dts_credit_batch3', 'evt_dts_credit_batch3b',
            'evt_dts_debit_batch1', 'evt_dts_debit_batch2', 'evt_dts_debit_batch3', 'evt_dts_debit_batch3b',
        ] as $evt) {
            DB::unprepared("DROP EVENT IF EXISTS {$evt}");
        }
    }
}
