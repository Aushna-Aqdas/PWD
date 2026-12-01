<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'deo_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedInteger('deo_code')->nullable()->after('district')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'deo_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex(['deo_code']);
                $table->dropColumn('deo_code');
            });
        }
    }
};