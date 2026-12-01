<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Account opening approvals
        Schema::create('sed_account_approvals', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('pwdpinfos_id')->unique();
            $t->string('emis_code', 50)->nullable()->index();
            $t->unsignedBigInteger('approved_by');
            $t->date('approved_at');
            $t->timestamps();
        });

        // Accounts Opened list se hide hone wale (Died / Passout / Not eligible)
        Schema::create('sed_account_exclusions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('pwdpinfos_id')->unique();
            $t->enum('status', ['Died', 'Passout', 'Not eligible due to criteria']);
            $t->unsignedBigInteger('marked_by');
            $t->dateTime('marked_at');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sed_account_exclusions');
        Schema::dropIfExists('sed_account_approvals');
    }
};