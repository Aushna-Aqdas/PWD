<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('sped_data_correct_logs', function (Blueprint $t) {
            $t->string('stage', 30)->nullable()->after('action')->index();
            // verifier_approved | deo_approved | admin_approved
            // verifier_rejected | deo_rejected | admin_rejected

            $t->unsignedBigInteger('deo_action_by')->nullable();
            $t->date('deo_action_date')->nullable();
            $t->string('deo_remarks', 255)->nullable();

            $t->unsignedBigInteger('admin_action_by')->nullable();
            $t->date('admin_action_date')->nullable();
            $t->string('admin_remarks', 255)->nullable();
        });

        // Purane records: pehle verifier approve par insert ho chuka hai,
        // is liye unhein final approved maan lo, warna wo DEO/Admin ki list mein phans jayenge
        DB::table('sped_data_correct_logs')->where('action', 'approved')->update(['stage' => 'admin_approved']);
        DB::table('sped_data_correct_logs')->where('action', 'rejected')->update(['stage' => 'verifier_rejected']);
    }

    public function down()
    {
        Schema::table('sped_data_correct_logs', function (Blueprint $t) {
            $t->dropColumn(['stage','deo_action_by','deo_action_date','deo_remarks',
                            'admin_action_by','admin_action_date','admin_remarks']);
        });
    }
};