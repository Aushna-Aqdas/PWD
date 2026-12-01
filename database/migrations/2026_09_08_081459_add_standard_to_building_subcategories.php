<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('building_subcategories', function (Blueprint $table) {
            if (!Schema::hasColumn('building_subcategories', 'standard')) {
                $table->text('standard')->nullable()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('building_subcategories', function (Blueprint $table) {
            if (Schema::hasColumn('building_subcategories', 'standard')) {
                $table->dropColumn('standard');
            }
        });
    }
};