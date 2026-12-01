
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sped_topup_approvals')) {
            Schema::create('sped_topup_approvals', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('pwdpinfos_id')->unique();
                $table->unsignedBigInteger('hc_account_id')->nullable();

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
            });
        }

        DB::statement("
            INSERT INTO sped_topup_approvals
            (
                pwdpinfos_id,
                hc_account_id,
                stage,
                admin_date,
                created_at,
                updated_at
            )
            SELECT
                t.pwdpinfos_id,
                MIN(a.id),
                CASE
                    WHEN MAX(t.director_verification) = 1
                        THEN 'admin_approved'
                    ELSE 'admin_rejected'
                END,
                MAX(t.verification_date),
                NOW(),
                NOW()
            FROM hcbop_topups t
            INNER JOIN himmatcards h
                ON h.pwdpinfos_id = t.pwdpinfos_id
                AND h.sed = 2
            LEFT JOIN hc_accounts a
                ON a.pwdpinfos_id = t.pwdpinfos_id
            LEFT JOIN sped_topup_approvals existing
                ON existing.pwdpinfos_id = t.pwdpinfos_id
            WHERE t.director_verification IN (0, 1)
                AND existing.id IS NULL
            GROUP BY t.pwdpinfos_id
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('sped_topup_approvals');
    }
};
