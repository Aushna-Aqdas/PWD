<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sped_tranche_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->string('tranche', 2);
            $table->string('stage', 30)->index();

            $table->unsignedBigInteger('verifier_by')->nullable();
            $table->date('verifier_date')->nullable();
            $table->string('verifier_remarks', 255)->nullable();

            $table->unsignedBigInteger('deo_by')->nullable();
            $table->date('deo_date')->nullable();
            $table->string('deo_remarks', 255)->nullable();

            $table->unsignedBigInteger('admin_by')->nullable();
            $table->date('admin_date')->nullable();
            $table->string('admin_remarks', 255)->nullable();

            $table->timestamps();
            $table->unique(['pwdpinfos_id', 'tranche']);
        });

        DB::statement("
            INSERT INTO sped_tranche_approvals
                (pwdpinfos_id, tranche, stage, admin_date, created_at, updated_at)
            SELECT pwdpinfos_id, 't1', 'admin_approved', verification_date, NOW(), NOW()
            FROM hcbop_topups
            WHERE director_verification = 1 AND verification_date IS NOT NULL
            UNION ALL
            SELECT pwdpinfos_id, 't2', 'admin_approved', transactions2, NOW(), NOW()
            FROM hcbop_topups WHERE transactions2 IS NOT NULL
            UNION ALL
            SELECT pwdpinfos_id, 't3', 'admin_approved', transactions3, NOW(), NOW()
            FROM hcbop_topups WHERE transactions3 IS NOT NULL
            UNION ALL
            SELECT pwdpinfos_id, 't4', 'admin_approved', transactions4, NOW(), NOW()
            FROM hcbop_topups WHERE transactions4 IS NOT NULL
            UNION ALL
            SELECT pwdpinfos_id, 't5', 'admin_approved', transactions5, NOW(), NOW()
            FROM hcbop_topups WHERE transactions5 IS NOT NULL
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('sped_tranche_approvals');
    }
};