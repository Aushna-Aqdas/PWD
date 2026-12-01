<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('building_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('building_categories', 'tier_id')) {
                $table->unsignedBigInteger('tier_id')->nullable()->after('name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('building_categories', function (Blueprint $table) {
            if (Schema::hasColumn('building_categories', 'tier_id')) {
                $table->dropColumn('tier_id');
            }
        });
    }
    
};
