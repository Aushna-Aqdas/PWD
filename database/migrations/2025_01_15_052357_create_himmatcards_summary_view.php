<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateHimmatcardsSummaryView extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::statement("
            CREATE OR REPLACE VIEW himmatcards_summary AS
            SELECT
                COUNT(DISTINCT CASE WHEN hc.pwdpinfos_id IS NOT NULL THEN hc.pwdpinfos_id END) AS total_eligible,
                COUNT(DISTINCT hc.assigned_to) AS total_assigned,
                COUNT(DISTINCT hv.pwdpinfos_id) AS total_count,
                COUNT(DISTINCT CASE WHEN hv.verification_status = 'Verified' THEN hv.pwdpinfos_id END) AS Verified,
                COUNT(DISTINCT CASE WHEN hv.verification_status = 'Not Verified' THEN hv.pwdpinfos_id END) AS Not_Verified,
                COUNT(DISTINCT CASE WHEN hv.verification_status = 'Not Found' THEN hv.pwdpinfos_id END) AS Not_Found,
                COUNT(DISTINCT CASE WHEN hv.verification_status = 'In Progress' THEN hv.pwdpinfos_id END) AS In_Progress,
                COUNT(DISTINCT CASE WHEN hv.verification_status = 'Died' THEN hv.pwdpinfos_id END) AS Died,
                SUM(CASE WHEN hc.verified IS NULL THEN 1 ELSE 0 END) AS rejected
            FROM
                himmatcards hc
            INNER JOIN
                hc_accounts ha ON ha.pwdpinfos_id = hc.pwdpinfos_id
            LEFT JOIN
                hc_verifier hv ON hv.pwdpinfos_id = hc.pwdpinfos_id
            LEFT JOIN
                pwdpinfos pi ON hc.pwdpinfos_id = pi.id
            LEFT JOIN
                assessmentreports ar ON pi.id = ar.pwdpinfos_id
            LEFT JOIN
                hcbop_registrations hbr ON ha.cnic = hbr.cnic
            LEFT JOIN
                fund_transactions ft ON pi.id = ft.pwdpinfos_id
            LEFT JOIN
                pwdconcessioncnic pcc ON ha.cnic = pcc.cnic
            LEFT JOIN
                pwdconcessions pc ON pi.cnic = pc.cnic AND pc.servicename IN ('Ham Qadam', 'Zakat', 'Job', 'kafalat programe')
            WHERE
                hc.soft_del IS NULL
                AND (
                    (hv.verification_status = 'Verified' AND hbr.cnic IS NULL)
                    OR (
                        hc.verified = 'approved'
                        AND ar.regdep LIKE 'D%'
                        AND ar.fittowork = 'No'
                        AND ft.pwdpinfos_id IS NULL
                        AND pcc.cnic IS NOT NULL
                        AND pc.cnic IS NULL
                    )
                    OR (
                        hc.verified IS NULL
                        AND hv.verification_status = 'Verified'
                    )
                    OR (
                        hv.verification_status LIKE 'ver%'
                        AND hc.verified = 'approved'
                        AND ha.batch_no != 'batch-1'
                        AND hbr.phone IS NULL
                        AND ha.cnic_issuedate IS NOT NULL
                        AND ha.name NOT REGEXP '^[a-zA-Z\\s]+$'
                        AND ha.father_spouse_name NOT REGEXP '^[a-zA-Z\\s]+$'
                    )
                );
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS himmatcards_summary");
    }
}


