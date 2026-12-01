<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Fix verified_* in sp_pwd_district_summary_report:
 * - Match allquery.php total verified (DISTINCT + soft_del + Verified)
 * - Match allquery.php verifiedByDistrict (district = hc_verifier.district)
 * - Do NOT use assessmentreports.adistrict for verified
 */
class UpdatePwdDistrictSummaryVerifiedByVerifierDistrict extends Migration
{
    public function up()
    {
        // Live event/cron uses this name
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_pwd_district_summary_report');
        // Older migration used a different name — clean it up
        // DB::unprepared('DROP PROCEDURE IF EXISTS update_pwd_district_summary_report');

        DB::unprepared("
CREATE PROCEDURE sp_pwd_district_summary_report()
BEGIN
    DECLARE v_execution_time TIME;
    SET v_execution_time = CURTIME();

    TRUNCATE TABLE pwd_district_summary_report;

    INSERT INTO pwd_district_summary_report (
        district_name,
        total_count, male, female, transgender,
        shortlisted_total, shortlisted_male, shortlisted_female, shortlisted_transgender,
        verified_total, verified_male, verified_female, verified_transgender,
        beneficiary_total, beneficiary_male, beneficiary_female, beneficiary_transgender,
        transaction_total, transaction_male, transaction_female, transaction_transgender,
        execution_time
    )
    SELECT
        d.name AS district_name,
        COALESCE(pwd.total_count, 0), COALESCE(pwd.male, 0), COALESCE(pwd.female, 0), COALESCE(pwd.transgender, 0),
        COALESCE(sl.shortlisted_total, 0), COALESCE(sl.shortlisted_male, 0), COALESCE(sl.shortlisted_female, 0), COALESCE(sl.shortlisted_transgender, 0),
        COALESCE(v.verified_total, 0), COALESCE(v.verified_male, 0), COALESCE(v.verified_female, 0), COALESCE(v.verified_transgender, 0),
        COALESCE(b.beneficiary_total, 0), COALESCE(b.beneficiary_male, 0), COALESCE(b.beneficiary_female, 0), COALESCE(b.beneficiary_transgender, 0),
        COALESCE(t.transaction_total, 0), COALESCE(t.transaction_male, 0), COALESCE(t.transaction_female, 0), COALESCE(t.transaction_transgender, 0),
        v_execution_time
    FROM bdistricts d

    -- PWD TOTALS (assessment district)
    LEFT JOIN (
        SELECT ar.adistrict,
               COUNT(p.id) AS total_count,
               SUM(CASE WHEN p.gender='Male' THEN 1 ELSE 0 END) AS male,
               SUM(CASE WHEN p.gender='Female' THEN 1 ELSE 0 END) AS female,
               SUM(CASE WHEN p.gender='Transgender' THEN 1 ELSE 0 END) AS transgender
        FROM pwdpinfos p
        JOIN assessmentreports ar ON ar.pwdpinfos_id = p.id
        GROUP BY ar.adistrict
    ) pwd ON pwd.adistrict = d.id

    -- SHORTLISTED (assessment district)
    LEFT JOIN (
        SELECT ar.adistrict,
               COUNT(DISTINCT hc.pwdpinfos_id) AS shortlisted_total,
               COUNT(DISTINCT CASE WHEN p.gender='Male' THEN hc.pwdpinfos_id END) AS shortlisted_male,
               COUNT(DISTINCT CASE WHEN p.gender='Female' THEN hc.pwdpinfos_id END) AS shortlisted_female,
               COUNT(DISTINCT CASE WHEN p.gender='Transgender' THEN hc.pwdpinfos_id END) AS shortlisted_transgender
        FROM pwdpinfos p
        JOIN assessmentreports ar ON ar.pwdpinfos_id = p.id
        JOIN himmatcards hc ON hc.pwdpinfos_id = p.id
        WHERE hc.soft_del IS NULL
        GROUP BY ar.adistrict
    ) sl ON sl.adistrict = d.id

    -- VERIFIED: same as allquery.php lines 139 + 189
    -- district = hc_verifier.district (NOT ar.adistrict)
    LEFT JOIN (
        SELECT v.district AS district_id,
               COUNT(DISTINCT hc.pwdpinfos_id) AS verified_total,
               COUNT(DISTINCT CASE WHEN p.gender='Male' THEN hc.pwdpinfos_id END) AS verified_male,
               COUNT(DISTINCT CASE WHEN p.gender='Female' THEN hc.pwdpinfos_id END) AS verified_female,
               COUNT(DISTINCT CASE WHEN p.gender='Transgender' THEN hc.pwdpinfos_id END) AS verified_transgender
        FROM himmatcards hc
        INNER JOIN hc_verifier v ON v.pwdpinfos_id = hc.pwdpinfos_id
        INNER JOIN pwdpinfos p ON p.id = hc.pwdpinfos_id
        WHERE hc.soft_del IS NULL
          AND v.verification_status = 'Verified'
        GROUP BY v.district
    ) v ON v.district_id = d.id

    -- BENEFICIARY
    LEFT JOIN (
        SELECT ar.adistrict,
               COUNT(DISTINCT CASE WHEN a.batch_no IN ('Batch-1','Batch-2','Batch-3','Batch-3-B')
                 AND a.account_no IS NOT NULL AND a.trans_send LIKE 't1%' THEN a.pwdpinfos_id END) AS beneficiary_total,
               COUNT(DISTINCT CASE WHEN p.gender='Male' AND a.batch_no IN ('Batch-1','Batch-2','Batch-3','Batch-3-B')
                 AND a.account_no IS NOT NULL AND a.trans_send LIKE 't1%' THEN a.pwdpinfos_id END) AS beneficiary_male,
               COUNT(DISTINCT CASE WHEN p.gender='Female' AND a.account_no IS NOT NULL THEN a.pwdpinfos_id END) AS beneficiary_female,
               COUNT(DISTINCT CASE WHEN p.gender='Transgender' AND a.batch_no IN ('Batch-1','Batch-2','Batch-3','Batch-3-B')
                 AND a.account_no IS NOT NULL AND a.trans_send LIKE 't1%' THEN a.pwdpinfos_id END) AS beneficiary_transgender
        FROM pwdpinfos p
        JOIN assessmentreports ar ON ar.pwdpinfos_id = p.id
        JOIN hc_accounts a ON a.pwdpinfos_id = p.id
        GROUP BY ar.adistrict
    ) b ON b.adistrict = d.id

    -- TRANSACTION
    LEFT JOIN (
        SELECT ar.adistrict,
               COUNT(DISTINCT t.id) AS transaction_total,
               COUNT(DISTINCT CASE WHEN p.gender='Male' THEN t.id END) AS transaction_male,
               COUNT(DISTINCT CASE WHEN p.gender='Female' THEN t.id END) AS transaction_female,
               COUNT(DISTINCT CASE WHEN p.gender='Transgender' THEN t.id END) AS transaction_transgender
        FROM pwdpinfos p
        JOIN assessmentreports ar ON ar.pwdpinfos_id = p.id
        JOIN hc_accounts a ON a.pwdpinfos_id = p.id
        JOIN hcboptrans_responses t ON t.pwdpinfos_id = p.id
        WHERE t.responseCode='200'
        GROUP BY ar.adistrict
    ) t ON t.adistrict = d.id

    WHERE d.id NOT IN (39) AND d.name IS NOT NULL;

END
        ");
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_pwd_district_summary_report');
    }
}
