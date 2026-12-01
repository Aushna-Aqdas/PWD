<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sped_approval_history', function (Blueprint $table) {
            $table->id();
            $table->string('approval_type', 20); // account | tranche
            $table->unsignedBigInteger('pwdpinfos_id')->index();
            $table->string('tranche', 2)->nullable()->index(); // t1|t2|t3|...
            $table->string('emis_code', 32)->nullable();
            $table->string('level', 20); // verifier | deo | admin
            $table->string('action', 20); // approved | rejected
            $table->string('stage', 40); // resulting stage
            $table->unsignedBigInteger('acted_by')->nullable()->index();
            $table->string('acted_by_name', 191)->nullable();
            $table->string('remarks', 500)->nullable();
            $table->timestamp('acted_at');
            $table->timestamps();

            $table->index(['approval_type', 'pwdpinfos_id', 'tranche'], 'sped_appr_hist_type_pwd_tranche');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sped_approval_history');
    }
};
