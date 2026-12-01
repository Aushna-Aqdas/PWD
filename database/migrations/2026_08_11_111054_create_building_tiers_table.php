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
        Schema::create('building_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('tier_code', 10)->unique();
            $table->string('tier_name', 100);
            $table->tinyInteger('is_mandatory')->default(0);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('building_tiers');
    }
    
};