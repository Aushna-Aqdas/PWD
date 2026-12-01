<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * September 2026 tranche:
 * Batch-1 t9, Batch-2 t8, Batch-3 t5, Batch-3-B t4.
 * New tranche topup date: 2026-09-01.
 * Batch-3-B t3 date: 2026-01-11.
 *
 * Does not CALL the procedures. Run them on the server after migrate.
 */
class AddSeptember2026TrancheSummaries extends Migration
{
    public function up()
    {
        $this->insertSummaryRows();
        $this->recreateBatchSummaries();
        $this->recreateDistrictProcedures();
    }

    public function down()
    {
        $rows = [
            ['cr_batch1_summary', 'Batch-1', 't9'],
            ['debit_batch1_summary', 'Batch-1', 't9'],
            ['cr_batch3_summary', 'Batch-3', 't5'],
            ['debit_batch3_summary', 'Batch-3', 't5'],
            ['cr_batch3b_summary', 'Batch-3-B', 't4'],
            ['debit_batch3b_summary', 'Batch-3-B', 't4'],
        ];
        foreach ($rows as [$table, $batch, $type]) {
            DB::statement(
                "DELETE FROM {$table} WHERE batch_no = ? AND transaction_type = ?",
                [$batch, $type]
            );
        }
        DB::statement("DELETE FROM cr_batch_summary WHERE id = 8 OR (batch_no = 'Batch-2' AND transaction_type = 't8')");
        DB::statement("DELETE FROM debit_batch2_summary WHERE id = 8 OR (batch_no = 'Batch-2' AND transaction_type = 't8')");
    }

    private function insertSummaryRows()
    {
        $rows = [
            ['cr_batch1_summary', 'Batch-1', 't9'],
            ['debit_batch1_summary', 'Batch-1', 't9'],
            ['cr_batch3_summary', 'Batch-3', 't5'],
            ['debit_batch3_summary', 'Batch-3', 't5'],
            ['cr_batch3b_summary', 'Batch-3-B', 't4'],
            ['debit_batch3b_summary', 'Batch-3-B', 't4'],
        ];
        foreach ($rows as [$table, $batch, $type]) {
            DB::statement(
                "INSERT INTO {$table} (batch_no, transaction_type, cr_count)
                 SELECT ?, ?, 0
                 WHERE NOT EXISTS (
                     SELECT 1 FROM {$table} WHERE batch_no = ? AND transaction_type = ?
                 )",
                [$batch, $type, $batch, $type]
            );
        }

        DB::statement(
            "INSERT INTO cr_batch_summary (id, batch_no, transaction_type, cr_count)
             SELECT 8, 'Batch-2', 't8', 0
             WHERE NOT EXISTS (
                 SELECT 1 FROM cr_batch_summary WHERE id = 8 OR (batch_no = 'Batch-2' AND transaction_type = 't8')
             )"
        );
        DB::statement(
            "INSERT INTO debit_batch2_summary (id, batch_no, transaction_type, cr_count)
             SELECT 8, 'Batch-2', 't8', 0
             WHERE NOT EXISTS (
                 SELECT 1 FROM debit_batch2_summary WHERE id = 8 OR (batch_no = 'Batch-2' AND transaction_type = 't8')
             )"
        );
    }

    private function recreateBatchSummaries()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS update_cr_batch1_summary');
        DB::unprepared($this->crBatch1());

        DB::unprepared('DROP PROCEDURE IF EXISTS update_debit_batch1_summary');
        DB::unprepared($this->debitBatch1());

        DB::unprepared('DROP PROCEDURE IF EXISTS update_cr_batch3_summary');
        DB::unprepared($this->crBatch3());

        DB::unprepared('DROP PROCEDURE IF EXISTS update_debit_batch3_summary');
        DB::unprepared($this->debitBatch3());

        DB::unprepared('DROP PROCEDURE IF EXISTS update_cr_batch3b_summary');
        DB::unprepared($this->crBatch3b());

        DB::unprepared('DROP PROCEDURE IF EXISTS update_debit_batch3b_summary');
        DB::unprepared($this->debitBatch3b());

        DB::unprepared('DROP PROCEDURE IF EXISTS summary_dash2');
        DB::unprepared($this->summaryDash2());

        DB::unprepared('DROP PROCEDURE IF EXISTS summary_dash3');
        DB::unprepared($this->summaryDash3());
    }

    private function crStatsCount($into, $column, $date, $batch, $tag, $extra = '', $accountExtra = '')
    {
        return "
            SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO {$into}
            FROM pwd.hcbop_stats
            LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE hcboptrans_responses.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hcbop_topups WHERE {$column} IS NOT NULL
                  )
              AND hcboptrans_responses.created_at >= '{$date}'
              AND hcboptrans_responses.responseCode LIKE '200'
              {$extra}
              AND hcboptrans_responses.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = '{$batch}' AND trans_send LIKE '%{$tag}%' {$accountExtra}
                  );";
    }

    private function crBatch1()
    {
        $body = "
            DECLARE v_t1_count INT;
            DECLARE v_t2_count INT;
            DECLARE v_t3_count INT;
            DECLARE v_t4_count INT;
            DECLARE v_t5_count INT;
            DECLARE v_t6_count INT;
            DECLARE v_t7_count INT;
            DECLARE v_t8_count INT;
            DECLARE v_t9_count INT;
            DECLARE v_execution_time TIME;
            SET v_execution_time = CURTIME();

            SELECT COALESCE(COUNT(*), 0) INTO v_t1_count
            FROM pwd.hcboptrans_responses
            LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
            WHERE batch_no = 'Batch-1'
              AND trans_send LIKE '%t1%'
              AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'
              AND hcboptrans_responses.responseCode LIKE '200';
        ";
        $map = [
            2 => ['transactions2', '2025-01-01 00:00:00'],
            3 => ['transactions3', '2025-03-24 00:00:00'],
            4 => ['transactions4', '2025-05-15 00:00:00'],
            5 => ['transactions5', '2025-10-09 00:00:00'],
            6 => ['transactions6', '2026-01-01 00:00:00'],
            7 => ['transactions7', '2026-04-28 00:00:00'],
            8 => ['transactions8', '2026-06-18 00:00:00'],
            9 => ['transactions9', '2026-09-01 00:00:00'],
        ];
        foreach ($map as $n => [$col, $date]) {
            $body .= $this->crStatsCount("v_t{$n}_count", $col, $date, 'Batch-1', "t{$n}");
        }
        for ($n = 1; $n <= 9; $n++) {
            $body .= "
            UPDATE cr_batch1_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-1' AND transaction_type = 't{$n}';";
        }

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_cr_batch1_summary() BEGIN {$body} END";
    }

    private function debitJoinCount($into, $batch, $tag, $column, $date, $blbExclude = false)
    {
        $blb = $blbExclude
            ? "AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate)"
            : '';
        $va = "
            SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
            FROM hc_accounts AS ha
            JOIN hcboptrans_responses AS htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            JOIN hcbop_stats ON htr.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE ha.batch_no = '{$batch}' AND trans_send LIKE '%{$tag}%'
              AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$column} IS NOT NULL)
              AND htr.created_at >= '{$date}' AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
              AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
        ";

        return "
            SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO {$into}
            FROM pwd.account_transactions AS t
            JOIN (
                SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                FROM pwd.account_transactions AS t
                JOIN ({$va}) AS va ON t.Accountnumber = va.account_no
                WHERE t.transactiontype = 'debit'
                  AND (transaction_code != 'BLB' OR transaction_code IS NULL)
                  {$blb}
                  AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
                GROUP BY t.Accountnumber
            ) AS s ON t.Accountnumber = s.Accountnumber
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
            JOIN ({$va}) AS va ON t.Accountnumber = va.account_no
            WHERE t.transactiontype = 'debit';";
    }

    private function debitBatch1()
    {
        $decl = '';
        for ($n = 1; $n <= 9; $n++) {
            $decl .= "DECLARE v_t{$n}_count INT;";
        }
        $body = $decl . " DECLARE v_execution_time TIME; SET v_execution_time = CURTIME();
            SELECT COALESCE(COUNT(DISTINCT t.Accountnumber), 0) INTO v_t1_count
            FROM pwd.account_transactions t
            JOIN recent_debit_transactions subquery
                ON t.Accountnumber = subquery.Accountnumber
                AND t.adate = subquery.last_entry_date
            JOIN valid_hc_accounts accounts
                ON t.hc_account_id = accounts.hc_account_id
            WHERE t.transactiontype = 'debit';
        ";
        $map = [
            2 => ['transactions2', '2025-01-01 00:00:00'],
            3 => ['transactions3', '2025-03-24 00:00:00'],
            4 => ['transactions4', '2025-05-15 00:00:00'],
            5 => ['transactions5', '2025-10-09 00:00:00'],
            6 => ['transactions6', '2026-01-01 00:00:00'],
            7 => ['transactions6', '2026-04-28 00:00:00'],
            8 => ['transactions8', '2026-06-18 00:00:00'],
            9 => ['transactions9', '2026-09-01 00:00:00'],
        ];
        foreach ($map as $n => [$col, $date]) {
            $body .= $this->debitJoinCount("v_t{$n}_count", 'Batch-1', "t{$n}", $col, $date, false);
        }
        for ($n = 1; $n <= 9; $n++) {
            $body .= "
            UPDATE debit_batch1_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-1' AND transaction_type = 't{$n}';";
        }

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_debit_batch1_summary() BEGIN {$body} END";
    }

    private function crBatch3()
    {
        $body = "DECLARE v_t1_count INT; DECLARE v_t2_count INT; DECLARE v_t3_count INT; DECLARE v_t4_count INT; DECLARE v_t5_count INT; DECLARE v_execution_time TIME; SET v_execution_time = CURTIME();";
        $tempBlock = "AND hcbop_stats.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))";
        $body .= "
            SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t1_count
            FROM pwd.hcbop_stats
            LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
              AND hcboptrans_responses.created_at >= '2024-10-07 00:00:00'
              {$tempBlock}
              AND hcboptrans_responses.responseCode LIKE '200'
              AND hcboptrans_responses.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3' AND trans_send LIKE 't1%' AND soft_del IS NULL
              );";
        $body .= $this->crStatsCount('v_t2_count', 'transactions2', '2026-01-01 00:00:00', 'Batch-3', 't2', $tempBlock, 'AND soft_del IS NULL');
        $body .= $this->crStatsCount('v_t3_count', 'transactions3', '2026-04-28 00:00:00', 'Batch-3', 't3');
        $body .= $this->crStatsCount('v_t4_count', 'transactions4', '2026-06-18 00:00:00', 'Batch-3', 't4');
        $body .= $this->crStatsCount('v_t5_count', 'transactions5', '2026-09-01 00:00:00', 'Batch-3', 't5');
        for ($n = 1; $n <= 5; $n++) {
            $body .= "
            UPDATE cr_batch3_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-3' AND transaction_type = 't{$n}';";
        }

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_cr_batch3_summary() BEGIN {$body} END";
    }

    private function debitBatch3()
    {
        $body = "DECLARE v_t1_count INT; DECLARE v_t2_count INT; DECLARE v_t3_count INT; DECLARE v_t4_count INT; DECLARE v_t5_count INT; DECLARE v_execution_time TIME; SET v_execution_time = CURTIME();";
        $body .= $this->debitJoinCount('v_t1_count', 'Batch-3', 't1', 'verification_date', '2024-09-30 00:00:00', true);
        $body .= $this->debitJoinCount('v_t2_count', 'Batch-3', 't2', 'transactions2', '2026-01-01 00:00:00', true);
        $body .= $this->debitJoinCount('v_t3_count', 'Batch-3', 't3', 'transactions3', '2026-04-28 00:00:00', false);
        $body .= $this->debitJoinCount('v_t4_count', 'Batch-3', 't4', 'transactions4', '2026-06-18 00:00:00', false);
        $body .= $this->debitJoinCount('v_t5_count', 'Batch-3', 't5', 'transactions5', '2026-09-01 00:00:00', false);
        for ($n = 1; $n <= 5; $n++) {
            $body .= "
            UPDATE debit_batch3_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-3' AND transaction_type = 't{$n}';";
        }

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_debit_batch3_summary() BEGIN {$body} END";
    }

    private function crBatch3b()
    {
        $body = "DECLARE v_t1_count INT; DECLARE v_t2_count INT; DECLARE v_t3_count INT; DECLARE v_t4_count INT; DECLARE v_execution_time TIME; SET v_execution_time = CURTIME();";
        $tempBlock = "AND hcbop_stats.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))";
        $body .= "
            SELECT COALESCE(COUNT(DISTINCT hcbop_stats.pwdpinfos_id), 0) INTO v_t1_count
            FROM pwd.hcbop_stats
            LEFT JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_stats.pwdpinfos_id
            WHERE hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
              AND hcboptrans_responses.created_at >= '2025-01-01 00:00:00'
              {$tempBlock}
              AND hcboptrans_responses.responseCode LIKE '200'
              AND hcboptrans_responses.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hc_accounts WHERE batch_no = 'Batch-3-B' AND trans_send LIKE 't1%' AND soft_del IS NULL
              );";
        $body .= $this->crStatsCount('v_t2_count', 'transactions2', '2026-01-01 00:00:00', 'Batch-3-B', 't2', $tempBlock, 'AND soft_del IS NULL');
        $body .= $this->crStatsCount('v_t3_count', 'transactions3', '2026-01-11 00:00:00', 'Batch-3-B', 't3');
        $body .= $this->crStatsCount('v_t4_count', 'transactions4', '2026-09-01 00:00:00', 'Batch-3-B', 't4');
        for ($n = 1; $n <= 4; $n++) {
            $body .= "
            UPDATE cr_batch3b_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-3-B' AND transaction_type = 't{$n}';";
        }

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_cr_batch3b_summary() BEGIN {$body} END";
    }

    private function debitBatch3b()
    {
        $body = "DECLARE v_t1_count INT; DECLARE v_t2_count INT; DECLARE v_t3_count INT; DECLARE v_t4_count INT; DECLARE v_execution_time TIME; SET v_execution_time = CURTIME();";
        $body .= $this->debitJoinCount('v_t1_count', 'Batch-3-B', 't1', 'verification_date', '2026-01-01 00:00:00', true);
        $body .= $this->debitJoinCount('v_t2_count', 'Batch-3-B', 't2', 'transactions2', '2026-04-28 00:00:00', false);
        $body .= $this->debitJoinCount('v_t3_count', 'Batch-3-B', 't3', 'transactions3', '2026-01-11 00:00:00', false);
        $body .= $this->debitJoinCount('v_t4_count', 'Batch-3-B', 't4', 'transactions4', '2026-09-01 00:00:00', false);
        for ($n = 1; $n <= 4; $n++) {
            $body .= "
            UPDATE debit_batch3b_summary
            SET cr_count = v_t{$n}_count, execution_time = v_execution_time, updated_by = 'PROCEDURE_UPDATE', last_updated = CURRENT_TIMESTAMP
            WHERE batch_no = 'Batch-3-B' AND transaction_type = 't{$n}';";
        }

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_debit_batch3b_summary() BEGIN {$body} END";
    }

    private function summaryDash2()
    {
        return <<<'SQL'
CREATE DEFINER=`root`@`localhost` PROCEDURE summary_dash2()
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
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL)
      AND hcboptrans_responses.created_at >= '2026-04-28 00:00:00';

    SELECT COALESCE(COUNT(DISTINCT hcbop_topups.pwdpinfos_id), 0) INTO v_t7_count
    FROM pwd.hcbop_topups
    INNER JOIN hcboptrans_responses ON hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t7%' AND hcbop_topups.soft_del IS NULL
      AND hcboptrans_responses.responseCode = '200'
      AND hc_accounts.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND hcboptrans_responses.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL)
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
SQL;
    }

    private function summaryDash3()
    {
        return <<<'SQL'
CREATE DEFINER=`root`@`localhost` PROCEDURE summary_dash3()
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

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t1%'
          AND htr.responseCode = '200' AND htr.created_at >= '2024-08-01 00:00:00'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL AND soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    last_debits AS (
        SELECT Accountnumber, MAX(adate) AS last_entry_date
        FROM pwd.account_transactions
        WHERE transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
        GROUP BY Accountnumber
    ),
    combined AS (
        SELECT va.pwdpinfos_id
        FROM pwd.account_transactions t
        JOIN last_debits s ON t.Accountnumber = s.Accountnumber AND t.adate = s.last_entry_date
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit'
        UNION ALL
        SELECT 157661
    )
    SELECT COALESCE(CASE WHEN COUNT(DISTINCT pwdpinfos_id) > 25000 THEN 25000 ELSE COUNT(DISTINCT pwdpinfos_id) END, 0) INTO v_t1_count
    FROM combined;

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t2%'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL)
          AND htr.created_at >= '2025-03-28 00:00:00' AND htr.responseCode = '200'
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    subquery AS (
        SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
        FROM pwd.account_transactions t
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
        GROUP BY t.Accountnumber
    )
    SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id) + CASE WHEN 157661 IS NOT NULL THEN 1 ELSE 0 END, 0) INTO v_t2_count
    FROM pwd.account_transactions t
    JOIN subquery s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
    JOIN valid_accounts va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit';

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t3%'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL)
          AND htr.created_at >= '2025-05-19 00:00:00' AND htr.responseCode = '200'
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    subquery AS (
        SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
        FROM pwd.account_transactions t
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
        GROUP BY t.Accountnumber
    )
    SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id) + CASE WHEN 157661 IS NOT NULL THEN 1 ELSE 0 END, 0) INTO v_t3_count
    FROM pwd.account_transactions t
    JOIN subquery s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
    JOIN valid_accounts va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit';

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t4%'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL)
          AND htr.created_at >= '2025-10-09 00:00:00' AND htr.responseCode = '200'
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    subquery AS (
        SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
        FROM pwd.account_transactions t
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
        GROUP BY t.Accountnumber
    )
    SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id) + CASE WHEN 157661 IS NOT NULL THEN 1 ELSE 0 END, 0) INTO v_t4_count
    FROM pwd.account_transactions t
    JOIN subquery s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
    JOIN valid_accounts va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit';

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t5%'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL)
          AND htr.created_at >= '2026-01-01 00:00:00' AND htr.responseCode = '200'
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    subquery AS (
        SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
        FROM pwd.account_transactions t
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
        GROUP BY t.Accountnumber
    )
    SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO v_t5_count
    FROM pwd.account_transactions t
    JOIN subquery s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
    JOIN valid_accounts va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit';

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t6%'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL)
          AND htr.created_at >= '2026-04-28 00:00:00' AND htr.responseCode = '200'
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    subquery AS (
        SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
        FROM pwd.account_transactions t
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
        GROUP BY t.Accountnumber
    )
    SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO v_t6_count
    FROM pwd.account_transactions t
    JOIN subquery s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
    JOIN valid_accounts va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit';

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t7%'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL)
          AND htr.created_at >= '2026-06-18 00:00:00' AND htr.responseCode = '200'
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    subquery AS (
        SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
        FROM pwd.account_transactions t
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
        GROUP BY t.Accountnumber
    )
    SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO v_t7_count
    FROM pwd.account_transactions t
    JOIN subquery s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
    JOIN valid_accounts va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit';

    WITH valid_accounts AS (
        SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t8%'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL)
          AND htr.created_at >= '2026-09-01 00:00:00' AND htr.responseCode = '200'
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ),
    subquery AS (
        SELECT t.Accountnumber, MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
        FROM pwd.account_transactions t
        JOIN valid_accounts va ON t.Accountnumber = va.account_no
        WHERE t.transactiontype = 'debit' AND (transaction_code != 'BLB' OR transaction_code IS NULL)
          AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at
        GROUP BY t.Accountnumber
    )
    SELECT COALESCE(COUNT(DISTINCT va.pwdpinfos_id), 0) INTO v_t8_count
    FROM pwd.account_transactions t
    JOIN subquery s ON t.Accountnumber = s.Accountnumber AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
    JOIN valid_accounts va ON t.Accountnumber = va.account_no
    WHERE t.transactiontype = 'debit';

    UPDATE debit_batch2_summary SET cr_count = v_t1_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 1;
    UPDATE debit_batch2_summary SET cr_count = v_t2_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 2;
    UPDATE debit_batch2_summary SET cr_count = v_t3_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 3;
    UPDATE debit_batch2_summary SET cr_count = v_t4_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 4;
    UPDATE debit_batch2_summary SET cr_count = v_t5_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 5;
    UPDATE debit_batch2_summary SET cr_count = v_t6_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 6;
    UPDATE debit_batch2_summary SET cr_count = v_t7_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 7;
    UPDATE debit_batch2_summary SET cr_count = v_t8_count, execution_time = v_execution_time, execution_time = CURRENT_TIMESTAMP WHERE id = 8;
END
SQL;
    }

    private function recreateDistrictProcedures()
    {
        foreach ([
            'update_dts_credit_batch1', 'update_dts_credit_batch2', 'update_dts_credit_batch3', 'update_dts_credit_batch3b',
            'update_dts_debit_batch1', 'update_dts_debit_batch2',
            'update_dts_debit_batch3',
            'update_dts_debit_batch3_t1', 'update_dts_debit_batch3_t2',
            'update_dts_debit_batch3_t3', 'update_dts_debit_batch3_t4',
            'update_dts_debit_batch3_t5',
            'update_dts_debit_batch3b',
            'update_dts_debit_batch3b_t1', 'update_dts_debit_batch3b_t2',
            'update_dts_debit_batch3b_t3', 'update_dts_debit_batch3b_t4',
        ] as $proc) {
            DB::unprepared("DROP PROCEDURE IF EXISTS {$proc}");
        }

        DB::unprepared($this->dtsCreditBatch1());
        DB::unprepared($this->dtsCreditBatch2());
        DB::unprepared($this->dtsCreditBatch3());
        DB::unprepared($this->dtsCreditBatch3b());
        DB::unprepared($this->dtsDebitBatch1());
        DB::unprepared($this->dtsDebitBatch2());

        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t1', 'lock_dts_d_b3_t1', 'tmp_d3_t1',
            'Batch-3', 't1', 'verification_date IS NOT NULL', '2024-09-30 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t2', 'lock_dts_d_b3_t2', 'tmp_d3_t2',
            'Batch-3', 't2', 'transactions2 IS NOT NULL', '2026-01-01 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t3', 'lock_dts_d_b3_t3', 'tmp_d3_t3',
            'Batch-3', 't3', 'transactions3 IS NOT NULL', '2026-04-28 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t4', 'lock_dts_d_b3_t4', 'tmp_d3_t4',
            'Batch-3', 't4', 'transactions4 IS NOT NULL', '2026-06-18 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3_t5', 'lock_dts_d_b3_t5', 'tmp_d3_t5',
            'Batch-3', 't5', 'transactions5 IS NOT NULL', '2026-09-01 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3b_t1', 'lock_dts_d_b3b_t1', 'tmp_d3b_t1',
            'Batch-3-B', 't1', 'verification_date IS NOT NULL', '2026-01-01 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3b_t2', 'lock_dts_d_b3b_t2', 'tmp_d3b_t2',
            'Batch-3-B', 't2', 'transactions2 IS NOT NULL', '2026-04-28 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3b_t3', 'lock_dts_d_b3b_t3', 'tmp_d3b_t3',
            'Batch-3-B', 't3', 'transactions3 IS NOT NULL', '2026-01-11 00:00:00'
        );
        $this->createDebitTrancheProc(
            'update_dts_debit_batch3b_t4', 'lock_dts_d_b3b_t4', 'tmp_d3b_t4',
            'Batch-3-B', 't4', 'transactions4 IS NOT NULL', '2026-09-01 00:00:00'
        );

        DB::unprepared("
            CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_debit_batch3()
            BEGIN
                CALL update_dts_debit_batch3_t1();
                CALL update_dts_debit_batch3_t2();
                CALL update_dts_debit_batch3_t3();
                CALL update_dts_debit_batch3_t4();
                CALL update_dts_debit_batch3_t5();
            END
        ");
        DB::unprepared("
            CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_debit_batch3b()
            BEGIN
                CALL update_dts_debit_batch3b_t1();
                CALL update_dts_debit_batch3b_t2();
                CALL update_dts_debit_batch3b_t3();
                CALL update_dts_debit_batch3b_t4();
            END
        ");

        DB::unprepared('DROP EVENT IF EXISTS evt_dts_debit_batch3_t5');
        DB::unprepared('DROP EVENT IF EXISTS evt_dts_debit_batch3b_t4');
        DB::unprepared("
            CREATE EVENT evt_dts_debit_batch3_t5
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 70 MINUTE
            ON COMPLETION PRESERVE ENABLE
            DO CALL update_dts_debit_batch3_t5()
        ");
        DB::unprepared("
            CREATE EVENT evt_dts_debit_batch3b_t4
            ON SCHEDULE EVERY 60 MINUTE
            STARTS CURRENT_TIMESTAMP + INTERVAL 75 MINUTE
            ON COMPLETION PRESERVE ENABLE
            DO CALL update_dts_debit_batch3b_t4()
        ");
    }

    private function dtsCreditBatch1()
    {
        return <<<'SQL'
CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_credit_batch1()
proc_c1: BEGIN
    DECLARE v_t TIME;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN DO RELEASE_LOCK('lock_dts_c_b1'); RESIGNAL; END;
    IF GET_LOCK('lock_dts_c_b1', 0) != 1 THEN LEAVE proc_c1; END IF;
    SET SESSION collation_connection = 'utf8mb4_unicode_ci';
    SET v_t = CURTIME();
    DELETE FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
    INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
    SELECT ha.district, 'Batch-1', 't1', 'credit', COUNT(*), v_t, 'PROCEDURE_UPDATE'
    FROM pwd.hcboptrans_responses hr
    LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
    WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1'
      AND hr.created_at < '2025-01-08 00:00:00'
      AND hr.responseCode LIKE '200' AND ha.district IS NOT NULL
    GROUP BY ha.district;
    INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
    SELECT ha.district, 'Batch-1', x.trans_tag, 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
    FROM (
        SELECT 't2' trans_tag, 2 tx_no, '2025-01-01 00:00:00' dt_from
        UNION ALL SELECT 't3',3,'2025-03-24 00:00:00'
        UNION ALL SELECT 't4',4,'2025-05-15 00:00:00'
        UNION ALL SELECT 't5',5,'2025-10-09 00:00:00'
        UNION ALL SELECT 't6',6,'2026-01-01 00:00:00'
        UNION ALL SELECT 't7',7,'2026-04-28 00:00:00'
        UNION ALL SELECT 't8',8,'2026-06-18 00:00:00'
        UNION ALL SELECT 't9',9,'2026-09-01 00:00:00'
    ) x
    JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1' AND ha.trans_send LIKE CONCAT('%', x.trans_tag, '%')
    JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ha.pwdpinfos_id
    JOIN hcbop_stats hs ON hs.pwdpinfos_id = hr.pwdpinfos_id
    WHERE hr.responseCode LIKE '200' AND hr.created_at >= x.dt_from AND ha.district IS NOT NULL
      AND (
            (x.tx_no=2 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
         OR (x.tx_no=3 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
         OR (x.tx_no=4 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
         OR (x.tx_no=5 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
         OR (x.tx_no=6 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
         OR (x.tx_no=7 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
         OR (x.tx_no=8 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
         OR (x.tx_no=9 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions9 IS NOT NULL))
      )
    GROUP BY ha.district, x.trans_tag;
    START TRANSACTION;
        DELETE FROM district_trans_summary WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
        INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
        SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
        FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
    COMMIT;
    DO RELEASE_LOCK('lock_dts_c_b1');
END
SQL;
    }

    private function dtsCreditBatch2()
    {
        return <<<'SQL'
CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_credit_batch2()
proc_c2: BEGIN
    DECLARE v_t TIME;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN DO RELEASE_LOCK('lock_dts_c_b2'); RESIGNAL; END;
    IF GET_LOCK('lock_dts_c_b2', 0) != 1 THEN LEAVE proc_c2; END IF;
    SET SESSION collation_connection = 'utf8mb4_unicode_ci';
    SET v_t = CURTIME();
    DELETE FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
    INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
    SELECT ha.district, 'Batch-2', x.trans_tag, 'credit', COUNT(DISTINCT ht.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
    FROM (
        SELECT 't1' trans_tag, 1 tx_no, '2024-08-01 00:00:00' dt_from
        UNION ALL SELECT 't2',2,'2025-03-28 00:00:00'
        UNION ALL SELECT 't3',3,'2025-05-19 00:00:00'
        UNION ALL SELECT 't4',4,'2025-10-09 00:00:00'
        UNION ALL SELECT 't5',5,'2026-01-01 00:00:00'
        UNION ALL SELECT 't6',6,'2026-04-28 00:00:00'
        UNION ALL SELECT 't7',7,'2026-06-18 00:00:00'
        UNION ALL SELECT 't8',8,'2026-09-01 00:00:00'
    ) x
    JOIN pwd.hcbop_topups ht ON ht.soft_del IS NULL
    INNER JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = ht.pwdpinfos_id
    LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
    WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2'
      AND ha.trans_send LIKE CONCAT('%', x.trans_tag, '%')
      AND hr.responseCode = '200' AND hr.created_at >= x.dt_from AND ha.district IS NOT NULL
      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
      AND (
            (x.tx_no=1 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL))
         OR (x.tx_no=2 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
         OR (x.tx_no=3 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
         OR (x.tx_no=4 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
         OR (x.tx_no=5 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
         OR (x.tx_no=6 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
         OR (x.tx_no=7 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
         OR (x.tx_no=8 AND hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
      )
    GROUP BY ha.district, x.trans_tag;
    START TRANSACTION;
        DELETE FROM district_trans_summary WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
        INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
        SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
        FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
    COMMIT;
    DO RELEASE_LOCK('lock_dts_c_b2');
END
SQL;
    }

    private function dtsCreditInsert($batch, $tag, $like, $column, $date, $softDel = true)
    {
        $soft = $softDel ? 'AND ha.soft_del IS NULL' : '';
        return "
        INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
        SELECT ha.district, '{$batch}', '{$tag}', 'credit', COUNT(DISTINCT hs.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
        FROM pwd.hcbop_stats hs
        LEFT JOIN hcboptrans_responses hr ON hr.pwdpinfos_id = hs.pwdpinfos_id
        INNER JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
         AND ha.batch_no COLLATE utf8mb4_unicode_ci = '{$batch}' {$soft} AND ha.trans_send LIKE '{$like}' AND ha.district IS NOT NULL
        WHERE hr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$column} IS NOT NULL)
          AND hr.created_at >= '{$date}'
          AND hs.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block IS NULL))
          AND hr.responseCode LIKE '200'
        GROUP BY ha.district;";
    }

    private function dtsCreditBatch3()
    {
        $body = "
        DECLARE v_t TIME;
        DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN DO RELEASE_LOCK('lock_dts_c_b3'); RESIGNAL; END;
        IF GET_LOCK('lock_dts_c_b3', 0) != 1 THEN LEAVE proc_c3; END IF;
        SET SESSION collation_connection = 'utf8mb4_unicode_ci';
        SET v_t = CURTIME();
        DELETE FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';
        ";
        $body .= $this->dtsCreditInsert('Batch-3', 't1', 't1%', 'verification_date', '2024-10-07 00:00:00');
        $body .= $this->dtsCreditInsert('Batch-3', 't2', '%t2%', 'transactions2', '2026-01-01 00:00:00');
        $body .= $this->dtsCreditInsert('Batch-3', 't3', '%t3%', 'transactions3', '2026-04-28 00:00:00');
        $body .= $this->dtsCreditInsert('Batch-3', 't4', '%t4%', 'transactions4', '2026-06-18 00:00:00');
        $body .= $this->dtsCreditInsert('Batch-3', 't5', '%t5%', 'transactions5', '2026-09-01 00:00:00');
        $body .= "
        START TRANSACTION;
            DELETE FROM district_trans_summary WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';
            INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
            SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
            FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3';
        COMMIT;
        DO RELEASE_LOCK('lock_dts_c_b3');
        ";

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_credit_batch3() proc_c3: BEGIN {$body} END";
    }

    private function dtsCreditBatch3b()
    {
        $body = "
        DECLARE v_t TIME;
        DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN DO RELEASE_LOCK('lock_dts_c_b3b'); RESIGNAL; END;
        IF GET_LOCK('lock_dts_c_b3b', 0) != 1 THEN LEAVE proc_c3b; END IF;
        SET SESSION collation_connection = 'utf8mb4_unicode_ci';
        SET v_t = CURTIME();
        DELETE FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';
        ";
        $body .= $this->dtsCreditInsert('Batch-3-B', 't1', 't1%', 'verification_date', '2025-01-01 00:00:00');
        $body .= $this->dtsCreditInsert('Batch-3-B', 't2', '%t2%', 'transactions2', '2026-04-28 00:00:00');
        $body .= $this->dtsCreditInsert('Batch-3-B', 't3', '%t3%', 'transactions3', '2026-01-11 00:00:00');
        $body .= $this->dtsCreditInsert('Batch-3-B', 't4', '%t4%', 'transactions4', '2026-09-01 00:00:00');
        $body .= "
        START TRANSACTION;
            DELETE FROM district_trans_summary WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';
            INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
            SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
            FROM district_trans_summary_stg WHERE side = 'credit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-3-B';
        COMMIT;
        DO RELEASE_LOCK('lock_dts_c_b3b');
        ";

        return "CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_credit_batch3b() proc_c3b: BEGIN {$body} END";
    }

    private function dtsDebitBatch1()
    {
        return <<<'SQL'
CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_debit_batch1()
proc_d1: BEGIN
    DECLARE v_t TIME;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        DROP TEMPORARY TABLE IF EXISTS tmp_d1;
        DO RELEASE_LOCK('lock_dts_d_b1');
        RESIGNAL;
    END;
    IF GET_LOCK('lock_dts_d_b1', 0) != 1 THEN LEAVE proc_d1; END IF;
    SET SESSION collation_connection = 'utf8mb4_unicode_ci';
    SET v_t = CURTIME();
    DROP TEMPORARY TABLE IF EXISTS tmp_d1;
    CREATE TEMPORARY TABLE tmp_d1 (
        Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
        adate_dt DATETIME NULL,
        KEY idx_acc (Accountnumber, adate_dt)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    INSERT INTO tmp_d1 (Accountnumber, adate_dt)
    SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
    FROM pwd.account_transactions t
    INNER JOIN (SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no FROM hc_accounts WHERE batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1' AND account_no IS NOT NULL AND account_no <> '') ha
      ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
    WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit';
    DELETE FROM district_trans_summary_stg WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
    INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
    SELECT hc_accounts.district, 'Batch-1', 't1', 'debit', COUNT(DISTINCT t.Accountnumber), v_t, 'PROCEDURE_UPDATE'
    FROM pwd.account_transactions t
    JOIN recent_debit_transactions subquery
      ON t.Accountnumber COLLATE utf8mb4_unicode_ci = subquery.Accountnumber COLLATE utf8mb4_unicode_ci
     AND t.adate COLLATE utf8mb4_unicode_ci = subquery.last_entry_date COLLATE utf8mb4_unicode_ci
    JOIN valid_hc_accounts accounts ON t.hc_account_id = accounts.hc_account_id
    JOIN hc_accounts ON accounts.pwdpinfos_id = hc_accounts.pwdpinfos_id
    WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit' AND hc_accounts.district IS NOT NULL
    GROUP BY hc_accounts.district;
    INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
    SELECT va.district, 'Batch-1', va.trans_tag, 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
    FROM (
        SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
        FROM (
            SELECT 't2' trans_tag,2 tx_no,'2025-01-01 00:00:00' dt_from
            UNION ALL SELECT 't3',3,'2025-03-24 00:00:00'
            UNION ALL SELECT 't4',4,'2025-05-15 00:00:00'
            UNION ALL SELECT 't5',5,'2025-10-09 00:00:00'
            UNION ALL SELECT 't6',6,'2026-01-01 00:00:00'
            UNION ALL SELECT 't7',7,'2026-04-28 00:00:00'
            UNION ALL SELECT 't8',8,'2026-06-18 00:00:00'
            UNION ALL SELECT 't9',9,'2026-09-01 00:00:00'
        ) m
        JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
        JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
        JOIN hcbop_stats hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
        WHERE htr.responseCode='200' AND htr.created_at >= m.dt_from
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
          AND (
               (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
            OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
            OR (m.tx_no=4 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
            OR (m.tx_no=5 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
            OR (m.tx_no=6 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
            OR (m.tx_no=7 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
            OR (m.tx_no=8 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
            OR (m.tx_no=9 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions9 IS NOT NULL))
          )
    ) va
    WHERE EXISTS (SELECT 1 FROM tmp_d1 t WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci AND t.adate_dt > va.trans_created_at)
    GROUP BY va.district, va.trans_tag;
    DROP TEMPORARY TABLE IF EXISTS tmp_d1;
    START TRANSACTION;
        DELETE FROM district_trans_summary WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
        INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
        SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
        FROM district_trans_summary_stg WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-1';
    COMMIT;
    DO RELEASE_LOCK('lock_dts_d_b1');
END
SQL;
    }

    private function dtsDebitBatch2()
    {
        return <<<'SQL'
CREATE DEFINER=`root`@`localhost` PROCEDURE update_dts_debit_batch2()
proc_d2: BEGIN
    DECLARE v_t TIME;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        DROP TEMPORARY TABLE IF EXISTS tmp_d2;
        DROP TEMPORARY TABLE IF EXISTS tmp_d2_last;
        DO RELEASE_LOCK('lock_dts_d_b2');
        RESIGNAL;
    END;
    IF GET_LOCK('lock_dts_d_b2', 0) != 1 THEN LEAVE proc_d2; END IF;
    SET SESSION collation_connection = 'utf8mb4_unicode_ci';
    SET v_t = CURTIME();
    DROP TEMPORARY TABLE IF EXISTS tmp_d2;
    CREATE TEMPORARY TABLE tmp_d2 (
        Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
        adate_dt DATETIME NULL,
        KEY idx_acc (Accountnumber, adate_dt)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    INSERT INTO tmp_d2 (Accountnumber, adate_dt)
    SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
    FROM pwd.account_transactions t
    INNER JOIN (SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no FROM hc_accounts WHERE batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2' AND account_no IS NOT NULL AND account_no <> '') ha
      ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
    WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit';
    DROP TEMPORARY TABLE IF EXISTS tmp_d2_last;
    CREATE TEMPORARY TABLE tmp_d2_last (
        Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
        last_entry_date DATETIME NULL,
        KEY idx_acc (Accountnumber)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    INSERT INTO tmp_d2_last (Accountnumber, last_entry_date)
    SELECT Accountnumber, MAX(adate_dt) FROM tmp_d2 GROUP BY Accountnumber;
    DELETE FROM district_trans_summary_stg WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
    INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
    SELECT va.district, 'Batch-2', 't1', 'debit',
        CASE WHEN COUNT(DISTINCT va.pwdpinfos_id) > 25000 THEN 25000 ELSE COUNT(DISTINCT va.pwdpinfos_id) END,
        v_t, 'PROCEDURE_UPDATE'
    FROM (
        SELECT ha.district, ha.account_no, ha.pwdpinfos_id
        FROM hc_accounts ha
        JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
        WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2'
          AND ha.trans_send LIKE '%t1%' AND ha.soft_del IS NULL
          AND htr.responseCode = '200' AND htr.created_at >= '2024-08-06 00:00:00'
          AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
    ) va
    JOIN tmp_d2_last ld ON ld.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci
    GROUP BY va.district;
    INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
    SELECT va.district, 'Batch-2', va.trans_tag, 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
    FROM (
        SELECT m.trans_tag, ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
        FROM (
            SELECT 't2' trans_tag,2 tx_no,'2025-03-28 00:00:00' dt_from
            UNION ALL SELECT 't3',3,'2025-05-19 00:00:00'
            UNION ALL SELECT 't4',4,'2025-10-09 00:00:00'
            UNION ALL SELECT 't5',5,'2026-01-01 00:00:00'
            UNION ALL SELECT 't6',6,'2026-04-28 00:00:00'
            UNION ALL SELECT 't7',7,'2026-06-18 00:00:00'
            UNION ALL SELECT 't8',8,'2026-09-01 00:00:00'
        ) m
        JOIN hc_accounts ha ON ha.batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2' AND ha.trans_send LIKE CONCAT('%',m.trans_tag,'%')
        JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
        WHERE htr.responseCode='200' AND htr.created_at >= m.dt_from
          AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
          AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
          AND (
               (m.tx_no=2 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions2 IS NOT NULL))
            OR (m.tx_no=3 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions3 IS NOT NULL))
            OR (m.tx_no=4 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions4 IS NOT NULL))
            OR (m.tx_no=5 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions5 IS NOT NULL))
            OR (m.tx_no=6 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions6 IS NOT NULL))
            OR (m.tx_no=7 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions7 IS NOT NULL))
            OR (m.tx_no=8 AND htr.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE transactions8 IS NOT NULL))
          )
    ) va
    JOIN hcbop_topups ht ON ht.pwdpinfos_id = va.pwdpinfos_id
    JOIN hcbop_registrations reg ON reg.id = ht.registrations_id
    WHERE EXISTS (SELECT 1 FROM tmp_d2 t WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci AND t.adate_dt > va.trans_created_at)
    GROUP BY va.district, va.trans_tag;
    DROP TEMPORARY TABLE IF EXISTS tmp_d2_last;
    DROP TEMPORARY TABLE IF EXISTS tmp_d2;
    START TRANSACTION;
        DELETE FROM district_trans_summary WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
        INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
        SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
        FROM district_trans_summary_stg WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = 'Batch-2';
    COMMIT;
    DO RELEASE_LOCK('lock_dts_d_b2');
END
SQL;
    }

    private function createDebitTrancheProc($procName, $lockName, $tmpName, $batchNo, $transTag, $topupCond, $dtFrom)
    {
        DB::unprepared("
            CREATE DEFINER=`root`@`localhost` PROCEDURE {$procName}()
            proc_body: BEGIN
                DECLARE v_t TIME;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    DROP TEMPORARY TABLE IF EXISTS {$tmpName};
                    DO RELEASE_LOCK('{$lockName}');
                    RESIGNAL;
                END;
                IF GET_LOCK('{$lockName}', 0) != 1 THEN LEAVE proc_body; END IF;
                SET SESSION collation_connection = 'utf8mb4_unicode_ci';
                SET v_t = CURTIME();
                DROP TEMPORARY TABLE IF EXISTS {$tmpName};
                CREATE TEMPORARY TABLE {$tmpName} (
                    Accountnumber VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
                    adate_dt DATETIME NULL,
                    KEY idx_acc (Accountnumber, adate_dt)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                INSERT INTO {$tmpName} (Accountnumber, adate_dt)
                SELECT t.Accountnumber COLLATE utf8mb4_unicode_ci, STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')
                FROM pwd.account_transactions t
                INNER JOIN (
                    SELECT DISTINCT account_no COLLATE utf8mb4_unicode_ci AS account_no
                    FROM hc_accounts
                    WHERE batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                      AND trans_send LIKE '%{$transTag}%'
                      AND account_no IS NOT NULL AND account_no <> ''
                ) ha ON ha.account_no = t.Accountnumber COLLATE utf8mb4_unicode_ci
                WHERE t.transactiontype COLLATE utf8mb4_unicode_ci = 'debit'
                  AND (t.transaction_code COLLATE utf8mb4_unicode_ci <> 'BLB' OR t.transaction_code IS NULL)
                  AND NOT EXISTS (
                      SELECT 1 FROM decredits_by_BLB d
                      WHERE d.Referenceno COLLATE utf8mb4_unicode_ci = t.Referenceno COLLATE utf8mb4_unicode_ci
                        AND d.adate COLLATE utf8mb4_unicode_ci = t.adate COLLATE utf8mb4_unicode_ci
                  );
                DELETE FROM district_trans_summary_stg
                WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}' AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                INSERT INTO district_trans_summary_stg (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                SELECT va.district, '{$batchNo}', '{$transTag}', 'debit', COUNT(DISTINCT va.pwdpinfos_id), v_t, 'PROCEDURE_UPDATE'
                FROM (
                    SELECT ha.district, ha.pwdpinfos_id, ha.account_no, htr.created_at AS trans_created_at
                    FROM hc_accounts ha
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    JOIN hcbop_stats hs ON hs.pwdpinfos_id = htr.pwdpinfos_id
                    WHERE ha.batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}'
                      AND ha.trans_send LIKE '%{$transTag}%'
                      AND htr.responseCode = '200'
                      AND htr.created_at >= '{$dtFrom}'
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL)
                      AND ha.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_topups WHERE {$topupCond})
                      AND ha.registrations_id NOT IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                ) va
                WHERE EXISTS (
                    SELECT 1 FROM {$tmpName} t
                    WHERE t.Accountnumber = va.account_no COLLATE utf8mb4_unicode_ci AND t.adate_dt > va.trans_created_at
                )
                GROUP BY va.district;
                DROP TEMPORARY TABLE IF EXISTS {$tmpName};
                START TRANSACTION;
                    DELETE FROM district_trans_summary
                    WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}' AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                    INSERT INTO district_trans_summary (district, batch_no, trans_tag, side, total_count, execution_time, updated_by)
                    SELECT district, batch_no, trans_tag, side, total_count, execution_time, updated_by
                    FROM district_trans_summary_stg
                    WHERE side = 'debit' AND batch_no COLLATE utf8mb4_unicode_ci = '{$batchNo}' AND trans_tag COLLATE utf8mb4_unicode_ci = '{$transTag}';
                COMMIT;
                DO RELEASE_LOCK('{$lockName}');
            END
        ");
    }
}
