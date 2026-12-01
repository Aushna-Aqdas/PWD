<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('studentsdata', function (Blueprint $table) {
            if (!Schema::hasColumn('studentsdata', 'verifier_id')) {
                $table->unsignedBigInteger('verifier_id')->nullable()->after('updated_by');
            }

            if (!Schema::hasColumn('studentsdata', 'institute')) {
                $table->string('institute')->nullable()->after('verifier_id');
            }
        });
    }

    public function down()
    {
        Schema::table('studentsdata', function (Blueprint $table) {
            if (Schema::hasColumn('studentsdata', 'institute')) {
                $table->dropColumn('institute');
            }
            if (Schema::hasColumn('studentsdata', 'verifier_id')) {
                $table->dropColumn('verifier_id');
            }
        });
    }
};
