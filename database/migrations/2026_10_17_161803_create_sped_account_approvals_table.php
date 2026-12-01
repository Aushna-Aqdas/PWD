<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sped_account_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hc_account_id')->unique();   // hc_accounts.id
            $table->unsignedBigInteger('pwdpinfos_id')->index();

            // Stage 1 — Accounts Opened page: approved / rejected
            $table->enum('status', ['approved', 'rejected']);
            $table->date('status_date');
            $table->unsignedBigInteger('status_by')->nullable();

            // Stage 2 — Approved page: top-up ke liye approved / rejected
            $table->enum('topup_status', ['approved', 'rejected'])->nullable();
            $table->date('topup_date')->nullable();
            $table->unsignedBigInteger('topup_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sped_account_approvals');
    }
};