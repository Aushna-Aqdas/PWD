<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vip_verifier_assignments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pwdpinfos_id')->unique();
            $table->unsignedBigInteger('verifier_id')->nullable();

            $table->enum('status', [
                'not_assigned',
                'pending',
                'verified',
                'not_eligible',
            ])->default('not_assigned');

            $table->timestamps();

            $table->foreign('pwdpinfos_id')
                ->references('id')
                ->on('pwdpinfos')
                ->onDelete('cascade');

            $table->foreign('verifier_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vip_verifier_assignments');
    }
};