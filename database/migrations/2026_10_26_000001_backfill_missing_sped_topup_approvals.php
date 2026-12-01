<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sped_topup_approvals')) {
            throw new RuntimeException('The sped_topup_approvals table must exist before it can be backfilled.');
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
        // Backfilled approvals may have been acted on, so rollback must not delete them.
    }
};
