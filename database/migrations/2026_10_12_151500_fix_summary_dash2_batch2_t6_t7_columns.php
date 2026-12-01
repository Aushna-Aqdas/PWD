<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * summary_dash2 Batch-2 t6/t7 were counting transactions5.
 * t6 must use transactions6, t7 must use transactions7, matching allquery.php.
 * Does not CALL the procedure.
 */
class FixSummaryDash2Batch2T6T7Columns extends Migration
{
    public function up()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS summary_dash2');
        DB::unprepared($this->procedure('transactions6', 'transactions7'));
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS summary_dash2');
        DB::unprepared($this->procedure('transactions5', 'transactions5'));
    }

    private function procedure($t6Column, $t7Column)
    {
        return "
CREATE PROCEDURE summary_dash2()
BEGIN
    DECLARE v_t1_count INT;
    DECLARE v_t2_count INT;
    DECLARE v_t3_count INT;
    DECLARE v_t4_count INT;
    DECLARE v_t5_count INT;
    DECLARE v_t6_count INT;
    DECLARE v_t7_count INT;
    DECLARE v_t8_count INT;
    DECLARE v_execution_time TIME;
    SET v_execution_time = CURTIME();

    SELECT COALESCE(COUNT(DISTINCT hc_accounts.pwdpinfos_id), 0) INTO v_t1_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t1%'
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2024-08-01 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t2_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t2%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2025-03-28 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t3_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t3%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2025-05-19 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t4_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t4%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2025-10-09 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t5_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t5%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2026-01-01 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t6_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t6%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$t6Column} IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2026-04-28 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t7_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t7%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$t7Column} IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2026-06-18 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t8_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t8%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2026-09-01 00:00:00';

    UPDATE cr_batch_summary SET cr_count = v_t1_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 1;
    UPDATE cr_batch_summary SET cr_count = v_t2_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 2;
    UPDATE cr_batch_summary SET cr_count = v_t3_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 3;
    UPDATE cr_batch_summary SET cr_count = v_t4_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 4;
    UPDATE cr_batch_summary SET cr_count = v_t5_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 5;
    UPDATE cr_batch_summary SET cr_count = v_t6_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 6;
    UPDATE cr_batch_summary SET cr_count = v_t7_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 7;
    UPDATE cr_batch_summary SET cr_count = v_t8_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP WHERE id = 8;
END
";
    }
}
