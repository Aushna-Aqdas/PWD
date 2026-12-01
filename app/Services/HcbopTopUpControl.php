<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class HcbopTopUpControl
{
    public const CONTROL_PATH = 'app/hcbop_topup_control.json';
    public const RUNS_PATH = 'app/hcbop_topup_runs.json';
    /** Dashboard run processes this many rows, then the next page. */
    public const PAGE_SIZE = 200;

    /** @deprecated single file — kept for old reads only */
    public const LOG_PATH = 'logs/hcbop_topup_schedule.log';
    public const LOG_DIR = 'logs/hcbop_topup_schedule';
    public const COMBO_LOG_DIR = 'logs/hcbop_topup_schedule/combo';

    /**
     * Transaction no => artisan signature + command label.
     * 1–8: dedicated commands (existing).
     * 9–12: generic hcbop:schedule-topup {n} — nayi Txn pe sirf map entry.
     */
    public static function commandMap(): array
    {
        return [
            1 => ['signature' => 'hcbop:schedule-topups',  'label' => 'S',  'column' => 'verification_date'],
            2 => ['signature' => 'hcbop:schedule-topupss', 'label' => 'SS', 'column' => 'transactions2'],
            3 => ['signature' => 'hcbop:schedule-topups3', 'label' => 'S3', 'column' => 'transactions3'],
            4 => ['signature' => 'hcbop:schedule-topups4', 'label' => 'S4', 'column' => 'transactions4'],
            5 => ['signature' => 'hcbop:schedule-topups5', 'label' => 'S5', 'column' => 'transactions5'],
            6 => ['signature' => 'hcbop:schedule-topups6', 'label' => 'S6', 'column' => 'transactions6'],
            7 => ['signature' => 'hcbop:schedule-topups7', 'label' => 'S7', 'column' => 'transactions7'],
            8 => ['signature' => 'hcbop:schedule-topups8', 'label' => 'S8', 'column' => 'transactions8'],
            9 => ['signature' => 'hcbop:schedule-topups9', 'label' => 'S9', 'column' => 'transactions9'],
            10 => ['signature' => 'hcbop:schedule-topup', 'label' => 'S10', 'column' => 'transactions10', 'generic' => true],
            11 => ['signature' => 'hcbop:schedule-topup', 'label' => 'S11', 'column' => 'transactions11', 'generic' => true],
            12 => ['signature' => 'hcbop:schedule-topup', 'label' => 'S12', 'column' => 'transactions12', 'generic' => true],
        ];
    }

    public static function dateColumns(): array
    {
        return [
            'verification_date',
            'transactions2',
            'transactions3',
            'transactions4',
            'transactions5',
            'transactions6',
            'transactions7',
            'transactions8',
            'transactions9',
            'transactions10',
            'transactions11',
            'transactions12',
        ];
    }

    public static function normalizeDateColumn(?string $column, int $transactionNo): string
    {
        $column = trim((string) $column);
        $allowed = self::dateColumns();
        if ($column !== '' && in_array($column, $allowed, true)) {
            return $column;
        }

        $map = self::commandMap();
        return $map[$transactionNo]['column'] ?? 'verification_date';
    }

    public static function defaults(): array
    {
        return [
            'running' => false,
            'run_id' => null,
            'transaction_no' => null,
            'date' => null,
            'date_column' => null,
            'batch_no' => null,
            'command_label' => null,
            'command_signature' => null,
            'total_count' => 0,
            'remaining_count' => 0,
            'processed_count' => 0,
            'started_by' => null,
            'started_at' => null,
            'stopped_by' => null,
            'stopped_at' => null,
        ];
    }

    public static function get(): array
    {
        $path = storage_path(self::CONTROL_PATH);
        if (!is_file($path)) {
            return self::defaults();
        }

        $data = json_decode((string) file_get_contents($path), true);
        if (!is_array($data)) {
            return self::defaults();
        }

        return array_merge(self::defaults(), $data);
    }

    public static function save(array $data): void
    {
        $path = storage_path(self::CONTROL_PATH);
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $path,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );
    }

    public static function isRunning(): bool
    {
        return (bool) (self::get()['running'] ?? false);
    }

    /**
     * Optional background spawn. Production pe exec/proc_open aksar disable hote hain —
     * is liye kabhi throw nahi; processing processOnePage (dashboard poll) se hoti hai.
     */
    public static function launchRunner(): void
    {
        $php = self::resolveCliPhpBinary();
        $artisan = base_path('artisan');
        $logDir = storage_path(self::LOG_DIR);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $runnerLog = $logDir . '/runner.log';

        $canExec = \function_exists('exec');
        $canProc = \function_exists('proc_open');
        if (!$canExec && !$canProc) {
            self::log('RUNNER LAUNCH SKIP | exec/proc_open disabled — web poll processOnePage use hoga');
            return;
        }

        self::log(sprintf(
            'RUNNER LAUNCH | php=%s | artisan=%s | exec=%s | proc_open=%s',
            $php,
            $artisan,
            $canExec ? 'yes' : 'no',
            $canProc ? 'yes' : 'no'
        ));

        try {
            if (DIRECTORY_SEPARATOR === '\\') {
                if (!$canProc) {
                    self::log('RUNNER LAUNCH SKIP | proc_open unavailable on Windows');
                    return;
                }
                $proc = @\proc_open(
                    [$php, $artisan, 'hcbop:topup-runner'],
                    [
                        0 => ['pipe', 'r'],
                        1 => ['file', $runnerLog, 'a'],
                        2 => ['file', $runnerLog, 'a'],
                    ],
                    $pipes,
                    base_path(),
                    null,
                    ['bypass_shell' => true]
                );
                if (!is_resource($proc)) {
                    self::log('RUNNER LAUNCH FAIL | proc_open failed php=' . $php);
                    return;
                }
                if (isset($pipes[0]) && is_resource($pipes[0])) {
                    fclose($pipes[0]);
                }
                self::log('RUNNER LAUNCHED | windows proc_open ok');
                return;
            }

            $pid = '';
            $code = 0;
            $cmd = 'nohup ' . escapeshellarg($php) . ' ' . escapeshellarg($artisan)
                . ' hcbop:topup-runner >> ' . escapeshellarg($runnerLog) . ' 2>&1 & echo $!';

            if ($canExec) {
                $out = [];
                @\exec($cmd, $out, $code);
                $pid = trim((string) ($out[0] ?? ''));
            }

            if ($pid === '' && $canProc) {
                $proc = @\proc_open(
                    $cmd,
                    [
                        0 => ['pipe', 'r'],
                        1 => ['pipe', 'w'],
                        2 => ['file', $runnerLog, 'a'],
                    ],
                    $pipes,
                    base_path()
                );
                if (is_resource($proc)) {
                    if (isset($pipes[0]) && is_resource($pipes[0])) {
                        fclose($pipes[0]);
                    }
                    if (isset($pipes[1]) && is_resource($pipes[1])) {
                        $pid = trim((string) stream_get_contents($pipes[1]));
                        fclose($pipes[1]);
                    }
                    if (\function_exists('proc_close')) {
                        @\proc_close($proc);
                    }
                }
            }

            if ($pid !== '') {
                self::log(sprintf('RUNNER LAUNCHED | pid=%s | exit=%s | log=%s', $pid, $code, $runnerLog));
            } else {
                self::log('RUNNER LAUNCH SKIP | no pid — web poll processOnePage use hoga | log=' . $runnerLog);
            }
        } catch (\Throwable $e) {
            self::log('RUNNER LAUNCH SKIP | ' . $e->getMessage() . ' — web poll processOnePage use hoga');
        }
    }

    /**
     * php-fpm / cgi binary cannot run artisan; pick a CLI php.
     */
    public static function resolveCliPhpBinary(): string
    {
        $configured = trim((string) env('HCBOP_PHP_BINARY', ''));
        if ($configured !== '' && is_executable($configured)) {
            return $configured;
        }

        $candidates = [];
        $bin = (string) PHP_BINARY;
        if ($bin !== '') {
            $candidates[] = $bin;
            // php-fpm8.2 → php8.2, php-fpm → php
            if (stripos($bin, 'php-fpm') !== false) {
                $candidates[] = preg_replace('/php-fpm/i', 'php', $bin);
            }
        }
        $candidates = array_merge($candidates, [
            '/usr/bin/php',
            '/usr/local/bin/php',
            'php',
        ]);

        foreach ($candidates as $path) {
            $path = trim((string) $path);
            if ($path === '') {
                continue;
            }
            if ($path === 'php' || (is_file($path) && is_executable($path))) {
                if (stripos($path, 'php-fpm') !== false || stripos($path, 'php-cgi') !== false) {
                    continue;
                }
                return $path;
            }
        }

        return $bin !== '' ? $bin : 'php';
    }

    /**
     * One page of top-up via current PHP request (dashboard poll / Start).
     * No cron, no exec — works jab background runner spawn fail ho.
     *
     * @return array{did_work:bool, skipped:?string, exit_code:?int, control:array}
     */
    public static function processOnePage(): array
    {
        @set_time_limit(300);
        $control = self::get();

        if (!($control['running'] ?? false)) {
            return ['did_work' => false, 'skipped' => 'not_running', 'exit_code' => null, 'control' => $control];
        }

        $lockPath = storage_path('framework/hcbop-topup-runner.lock');
        $lockDir = dirname($lockPath);
        if (!is_dir($lockDir)) {
            @mkdir($lockDir, 0755, true);
        }
        $lockHandle = @fopen($lockPath, 'c+');
        if ($lockHandle === false) {
            return ['did_work' => false, 'skipped' => 'lock_open_failed', 'exit_code' => null, 'control' => $control];
        }
        if (!flock($lockHandle, LOCK_EX | LOCK_NB)) {
            fclose($lockHandle);
            return ['did_work' => false, 'skipped' => 'busy', 'exit_code' => null, 'control' => $control];
        }

        ftruncate($lockHandle, 0);
        rewind($lockHandle);
        fwrite($lockHandle, (string) getmypid());
        fflush($lockHandle);

        try {
            $transactionNo = (int) ($control['transaction_no'] ?? 0);
            $map = self::commandMap();
            if (!isset($map[$transactionNo])) {
                self::log('WEB PAGE SKIP | invalid transaction_no=' . $transactionNo);
                return ['did_work' => false, 'skipped' => 'invalid_txn', 'exit_code' => null, 'control' => self::get()];
            }

            $date = trim((string) ($control['date'] ?? ''));
            $batchNo = trim((string) ($control['batch_no'] ?? ''));
            $dateColumn = self::normalizeDateColumn($control['date_column'] ?? null, $transactionNo);
            if ($date === '' || $batchNo === '') {
                self::log('WEB PAGE SKIP | missing date/batch');
                return ['did_work' => false, 'skipped' => 'missing_date_batch', 'exit_code' => null, 'control' => self::get()];
            }

            $signature = $map[$transactionNo]['signature'];
            $label = $map[$transactionNo]['label'];
            $page = (int) ($control['web_page'] ?? 0) + 1;

            self::log(sprintf(
                'WEB PAGE %s | date=%s | date_column=%s | trans_no=%s | command=%s (%s) | batch=%s | remaining=%s',
                $page,
                $date,
                $dateColumn,
                $transactionNo,
                $label,
                $signature,
                $batchNo,
                $control['remaining_count'] ?? 0
            ));

            $callParams = [
                '--date' => $date,
                '--batch' => $batchNo,
                '--column' => $dateColumn,
                '--controlled' => true,
            ];
            if (!empty($map[$transactionNo]['generic']) || $signature === 'hcbop:schedule-topup') {
                $callParams['transaction'] = $transactionNo;
            }

            $exitCode = 0;
            $level = ob_get_level();
            ob_start();
            try {
                $exitCode = Artisan::call($signature, $callParams);
            } catch (\Throwable $e) {
                self::log('WEB PAGE ERROR | ' . $e->getMessage());
                throw $e;
            } finally {
                while (ob_get_level() > $level) {
                    ob_end_clean();
                }
            }

            $controlAfter = self::get();
            try {
                $controlAfter = self::refreshCounts();
            } catch (\Throwable $e) {
                // keep
            }
            $controlAfter['web_page'] = $page;
            self::save($controlAfter);

            self::log(sprintf(
                'WEB PAGE DONE | page=%s | exit=%s | total=%s | remaining=%s | processed=%s',
                $page,
                $exitCode,
                $controlAfter['total_count'] ?? 0,
                $controlAfter['remaining_count'] ?? 0,
                $controlAfter['processed_count'] ?? 0
            ));

            return [
                'did_work' => true,
                'skipped' => null,
                'exit_code' => $exitCode,
                'control' => $controlAfter,
            ];
        } finally {
            flock($lockHandle, LOCK_UN);
            ftruncate($lockHandle, 0);
            fclose($lockHandle);
        }
    }

    public static function escapeSqlLiteral(string $value): string
    {
        return str_replace("'", "''", $value);
    }

    /**
     * Same pending query used by schedule commands — returns how many rows remain.
     * $dateColumn = hcbop_topups column that holds the date (can differ from trans no).
     */
    /**
     * Valid successful topups: responseCode 200 and not marked duplicate.
     */
    public static function countValidSuccessfulTopups($pwdpinfosId): int
    {
        $row = DB::selectOne(
            "SELECT COUNT(*) as count FROM hcboptrans_responses
             WHERE pwdpinfos_id = ?
               AND (responseCode = '200' OR responseCode = 200)
               AND COALESCE(duplicate, 0) = 0",
            [$pwdpinfosId]
        );

        return (int) ($row->count ?? 0);
    }

    /**
     * Shared candidate SQL for schedule commands + dashboard countPending.
     * Txn N requires prior N-1: stats.inquiry, stats.topup, valid 200 count.
     */
    public static function scheduleCandidateSql(
        int $transactionNo,
        string $dateColumn,
        string $dateFilter,
        string $batchFilter
    ): string {
        $allowed = self::dateColumns();
        if (!in_array($dateColumn, $allowed, true)) {
            $dateColumn = self::normalizeDateColumn($dateColumn, $transactionNo);
        }
        $dateFilter = self::escapeSqlLiteral($dateFilter);
        $batchFilter = self::escapeSqlLiteral($batchFilter);
        $prior = max(0, $transactionNo - 1);

        return "SELECT
    hcbop_topups.pwdpinfos_id,
    hcbop_registrations.cnic,
    hcbop_registrations.phone,
    hc_accounts.account_no,
    fund_transactions.transfer_amount,
    fund_transactions.transaction_no,
    COALESCE(trans_status.success_count, 0) AS success_count,
    COALESCE(trans_status.trans_count, 0) AS trans_count,
    trans_status.latest_response_code,
    trans_status.latest_response_message,
    COALESCE(CAST(hcbop_stats.inquiry AS UNSIGNED), 0) AS stats_inquiry,
    COALESCE(CAST(hcbop_stats.topup AS UNSIGNED), 0) AS stats_topup,
    1 AS needs_inquiry
FROM hcbop_registrations
JOIN hcbop_topups
    ON hcbop_topups.registrations_id = hcbop_registrations.id
JOIN fund_transactions
    ON fund_transactions.pwdpinfos_id = hcbop_topups.pwdpinfos_id
JOIN hc_accounts
    ON hc_accounts.pwdpinfos_id = hcbop_topups.pwdpinfos_id
LEFT JOIN hcbop_stats
    ON hcbop_stats.pwdpinfos_id = hcbop_topups.pwdpinfos_id
LEFT JOIN (
    SELECT
        tr.pwdpinfos_id,
        COUNT(*) AS trans_count,
        SUM(
            CASE
                WHEN (tr.responseCode = '200' OR tr.responseCode = 200)
                     AND COALESCE(tr.duplicate, 0) = 0
                THEN 1 ELSE 0
            END
        ) AS success_count,
        SUBSTRING_INDEX(GROUP_CONCAT(tr.responseCode ORDER BY tr.id DESC), ',', 1) AS latest_response_code,
        SUBSTRING_INDEX(
            GROUP_CONCAT(tr.responseMessage ORDER BY tr.id DESC SEPARATOR '|~|'),
            '|~|',
            1
        ) AS latest_response_message
    FROM hcboptrans_responses AS tr
    GROUP BY tr.pwdpinfos_id
) AS trans_status
    ON trans_status.pwdpinfos_id = hcbop_topups.pwdpinfos_id
WHERE
    hcbop_registrations.soft_del IS NULL
    AND hc_accounts.account_no IS NOT NULL
    AND hcbop_topups.soft_del IS NULL
    AND hcbop_topups.director_verification = '1'
    AND hcbop_topups.{$dateColumn} = '{$dateFilter}'
    AND hc_accounts.batch_no = '{$batchFilter}'
GROUP BY
    hcbop_topups.pwdpinfos_id,
    hcbop_registrations.cnic,
    hcbop_registrations.phone,
    hc_accounts.account_no,
    fund_transactions.transfer_amount,
    fund_transactions.transaction_no,
    trans_status.success_count,
    trans_status.trans_count,
    trans_status.latest_response_code,
    trans_status.latest_response_message,
    hcbop_stats.inquiry,
    hcbop_stats.topup
HAVING
    fund_transactions.transaction_no = {$transactionNo}
    /*
     * Last response code/message ignore (400/200/ICD etc. vary).
     * Secure gate: valid 200 count = stats.topup = stats.inquiry
     * and valid 200 < active fund transaction_no (i.e. ready for this txn).
     */
    AND COALESCE(trans_status.success_count, 0) = COALESCE(CAST(hcbop_stats.topup AS UNSIGNED), 0)
    AND COALESCE(CAST(hcbop_stats.inquiry AS UNSIGNED), 0) = COALESCE(CAST(hcbop_stats.topup AS UNSIGNED), 0)
    AND COALESCE(trans_status.success_count, 0) = {$prior}
    AND COALESCE(CAST(hcbop_stats.topup AS UNSIGNED), 0) = {$prior}
    AND COALESCE(trans_status.success_count, 0) < fund_transactions.transaction_no
ORDER BY hcbop_registrations.id ASC
";
    }

    public static function countPending(int $transactionNo, string $date, string $batchNo, ?string $dateColumn = null): int
    {
        $map = self::commandMap();
        if (!isset($map[$transactionNo])) {
            throw new \InvalidArgumentException('Invalid transaction number.');
        }

        $col = self::normalizeDateColumn($dateColumn, $transactionNo);
        $date = trim($date);
        $batch = trim($batchNo);

        $inner = self::scheduleCandidateSql($transactionNo, $col, $date, $batch);
        $sql = "SELECT COUNT(*) AS cnt FROM ({$inner}) AS t";

        $row = DB::selectOne($sql);
        return (int) ($row->cnt ?? 0);
    }

    public static function getRuns(): array
    {
        $path = storage_path(self::RUNS_PATH);
        if (!is_file($path)) {
            return [];
        }
        $data = json_decode((string) file_get_contents($path), true);
        return is_array($data) ? $data : [];
    }

    public static function saveRuns(array $runs): void
    {
        $path = storage_path(self::RUNS_PATH);
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(
            $path,
            json_encode($runs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );
    }

    public static function upsertRun(array $run): void
    {
        $runs = self::getRuns();
        $found = false;
        foreach ($runs as $i => $existing) {
            if (($existing['id'] ?? null) === ($run['id'] ?? null)) {
                $runs[$i] = array_merge($existing, $run);
                $found = true;
                break;
            }
        }
        if (!$found) {
            array_unshift($runs, $run);
        }
        // keep last 100 runs
        $runs = array_slice($runs, 0, 100);
        self::saveRuns($runs);
    }

    /**
     * Same date + batch + trans + date_column already started once → block re-run.
     */
    public static function findExistingRun(int $transactionNo, string $date, string $batchNo, string $dateColumn): ?array
    {
        $date = trim($date);
        $batchNo = trim($batchNo);
        $dateColumn = self::normalizeDateColumn($dateColumn, $transactionNo);

        foreach (self::getRuns() as $run) {
            if (
                (int) ($run['transaction_no'] ?? 0) === $transactionNo
                && trim((string) ($run['date'] ?? '')) === $date
                && trim((string) ($run['batch_no'] ?? '')) === $batchNo
                && trim((string) ($run['date_column'] ?? '')) === $dateColumn
            ) {
                return $run;
            }
        }

        return null;
    }

    public static function assertNotAlreadyRun(int $transactionNo, string $date, string $batchNo, string $dateColumn): void
    {
        $existing = self::findExistingRun($transactionNo, $date, $batchNo, $dateColumn);
        if ($existing === null) {
            return;
        }

        $status = (string) ($existing['status'] ?? '-');
        $remaining = (int) ($existing['remaining_count'] ?? 0);
        $hint = ($status === 'stopped' && $remaining > 0)
            ? ' Runs list se Resume dabao — sirf remaining chalenge.'
            : ' Dobara Start nahi ho sakta.';

        throw new \RuntimeException(sprintf(
            'Yeh combination pehle chal chuki hai — date=%s, column=%s, batch=%s, trans=%s, status=%s, remaining=%s, started_at=%s.%s',
            $date,
            self::normalizeDateColumn($dateColumn, $transactionNo),
            $batchNo,
            $transactionNo,
            $status,
            $remaining,
            $existing['started_at'] ?? '-',
            $hint
        ));
    }

    public static function findRunById(string $runId): ?array
    {
        $runId = trim($runId);
        if ($runId === '') {
            return null;
        }
        foreach (self::getRuns() as $run) {
            if ((string) ($run['id'] ?? '') === $runId) {
                return $run;
            }
        }
        return null;
    }

    /**
     * STOPPED run with remaining > 0 → resume same combo.
     * Query sirf pending rows pick karti hai (already processed skip).
     */
    public static function resume(string $runId, ?string $resumedBy = null): array
    {
        if (self::isRunning()) {
            throw new \RuntimeException('TopUp already running. Pehle Stop karein.');
        }

        $run = self::findRunById($runId);
        if ($run === null) {
            throw new \RuntimeException('Run nahi mili.');
        }

        $status = (string) ($run['status'] ?? '');
        if ($status === 'running') {
            throw new \RuntimeException('Yeh run pehle se running hai.');
        }
        if ($status === 'completed') {
            throw new \RuntimeException('Yeh run complete ho chuki hai — Resume nahi.');
        }
        if ($status !== 'stopped') {
            throw new \RuntimeException('Sirf STOPPED run Resume ho sakti hai.');
        }

        $transactionNo = (int) ($run['transaction_no'] ?? 0);
        $date = trim((string) ($run['date'] ?? ''));
        $batchNo = trim((string) ($run['batch_no'] ?? ''));
        $dateColumn = self::normalizeDateColumn($run['date_column'] ?? null, $transactionNo);
        $map = self::commandMap();
        if (!isset($map[$transactionNo]) || $date === '' || $batchNo === '') {
            throw new \RuntimeException('Run data incomplete — Resume nahi ho sakta.');
        }

        $remaining = self::countPending($transactionNo, $date, $batchNo, $dateColumn);
        if ($remaining <= 0) {
            self::upsertRun([
                'id' => $run['id'],
                'status' => 'completed',
                'remaining_count' => 0,
                'processed_count' => (int) ($run['total_count'] ?? $run['processed_count'] ?? 0),
                'stopped_at' => now()->toDateTimeString(),
            ]);
            throw new \RuntimeException('Remaining 0 — sab process ho chuke. Resume ki zaroorat nahi.');
        }

        $originalTotal = max((int) ($run['total_count'] ?? 0), $remaining);
        $processed = max(0, $originalTotal - $remaining);

        $runPatch = [
            'id' => $run['id'],
            'status' => 'running',
            'date_column' => $dateColumn,
            'total_count' => $originalTotal,
            'remaining_count' => $remaining,
            'processed_count' => $processed,
            'stopped_by' => null,
            'stopped_at' => null,
            'resumed_by' => $resumedBy,
            'resumed_at' => now()->toDateTimeString(),
        ];
        self::upsertRun($runPatch);

        $data = array_merge(self::defaults(), [
            'running' => true,
            'run_id' => $run['id'],
            'transaction_no' => $transactionNo,
            'date' => $date,
            'date_column' => $dateColumn,
            'batch_no' => $batchNo,
            'command_label' => $map[$transactionNo]['label'],
            'command_signature' => $map[$transactionNo]['signature'],
            'total_count' => $originalTotal,
            'remaining_count' => $remaining,
            'processed_count' => $processed,
            'started_by' => $run['started_by'] ?? $resumedBy,
            'started_at' => $run['started_at'] ?? now()->toDateTimeString(),
            'stopped_by' => null,
            'stopped_at' => null,
        ]);
        self::save($data);

        self::log(sprintf(
            'RESUMED | date=%s | date_column=%s | trans_no=%s | command=%s | batch=%s | total=%s | remaining=%s | processed=%s | by=%s',
            $date,
            $dateColumn,
            $transactionNo,
            $map[$transactionNo]['label'],
            $batchNo,
            $originalTotal,
            $remaining,
            $processed,
            $resumedBy ?? '-'
        ));

        return $data;
    }

    public static function start(int $transactionNo, string $date, string $batchNo, ?string $startedBy = null, ?string $dateColumn = null): array
    {
        $map = self::commandMap();
        if (!isset($map[$transactionNo])) {
            throw new \InvalidArgumentException('Invalid transaction number.');
        }

        $dateColumn = self::normalizeDateColumn($dateColumn, $transactionNo);
        self::assertNotAlreadyRun($transactionNo, $date, $batchNo, $dateColumn);

        $total = self::countPending($transactionNo, $date, $batchNo, $dateColumn);
        $runId = now()->format('YmdHis') . '-' . $transactionNo;

        $run = [
            'id' => $runId,
            'status' => 'running',
            'date' => $date,
            'date_column' => $dateColumn,
            'batch_no' => $batchNo,
            'transaction_no' => $transactionNo,
            'command_label' => $map[$transactionNo]['label'],
            'command_signature' => $map[$transactionNo]['signature'],
            'total_count' => $total,
            'remaining_count' => $total,
            'processed_count' => 0,
            'started_by' => $startedBy,
            'started_at' => now()->toDateTimeString(),
            'stopped_by' => null,
            'stopped_at' => null,
        ];
        self::upsertRun($run);

        $data = array_merge(self::defaults(), [
            'running' => true,
            'run_id' => $runId,
            'transaction_no' => $transactionNo,
            'date' => $date,
            'date_column' => $dateColumn,
            'batch_no' => $batchNo,
            'command_label' => $map[$transactionNo]['label'],
            'command_signature' => $map[$transactionNo]['signature'],
            'total_count' => $total,
            'remaining_count' => $total,
            'processed_count' => 0,
            'started_by' => $startedBy,
            'started_at' => now()->toDateTimeString(),
            'stopped_by' => null,
            'stopped_at' => null,
        ]);

        self::save($data);
        self::log(sprintf(
            'STARTED | date=%s | date_column=%s | trans_no=%s | command=%s | batch=%s | total=%s | remaining=%s | by=%s',
            $date,
            $dateColumn,
            $transactionNo,
            $map[$transactionNo]['label'],
            $batchNo,
            $total,
            $total,
            $startedBy ?? '-'
        ));

        return $data;
    }

    public static function stop(?string $stoppedBy = null): array
    {
        $data = self::get();
        $remaining = 0;
        if (!empty($data['transaction_no']) && !empty($data['date']) && !empty($data['batch_no'])) {
            try {
                $remaining = self::countPending(
                    (int) $data['transaction_no'],
                    (string) $data['date'],
                    (string) $data['batch_no'],
                    $data['date_column'] ?? null
                );
            } catch (\Throwable $e) {
                $remaining = (int) ($data['remaining_count'] ?? 0);
            }
        }

        $processed = max(0, (int) ($data['total_count'] ?? 0) - $remaining);
        $data['running'] = false;
        $data['remaining_count'] = $remaining;
        $data['processed_count'] = $processed;
        $data['stopped_by'] = $stoppedBy;
        $data['stopped_at'] = now()->toDateTimeString();
        self::save($data);

        // Allow next Start/Resume to acquire flock even if a dead runner left the lock file.
        $lockPath = storage_path('framework/hcbop-topup-runner.lock');
        if (is_file($lockPath)) {
            @unlink($lockPath);
        }

        if (!empty($data['run_id'])) {
            self::upsertRun([
                'id' => $data['run_id'],
                'status' => $remaining > 0 ? 'stopped' : 'completed',
                'remaining_count' => $remaining,
                'processed_count' => $processed,
                'stopped_by' => $stoppedBy,
                'stopped_at' => $data['stopped_at'],
            ]);
        }

        self::log(sprintf(
            'STOPPED | date=%s | date_column=%s | trans_no=%s | command=%s | batch=%s | total=%s | remaining=%s | processed=%s | by=%s',
            $data['date'] ?? '-',
            $data['date_column'] ?? '-',
            $data['transaction_no'] ?? '-',
            $data['command_label'] ?? '-',
            $data['batch_no'] ?? '-',
            $data['total_count'] ?? 0,
            $remaining,
            $processed,
            $stoppedBy ?? '-'
        ));

        return $data;
    }

    /**
     * Refresh remaining count from DB while a run is active (or after a batch).
     */
    public static function refreshCounts(?int $processedDelta = null): array
    {
        $data = self::get();
        if (empty($data['transaction_no']) || empty($data['date']) || empty($data['batch_no'])) {
            return $data;
        }

        $remaining = self::countPending(
            (int) $data['transaction_no'],
            (string) $data['date'],
            (string) $data['batch_no'],
            $data['date_column'] ?? null
        );
        $total = (int) ($data['total_count'] ?? 0);
        if ($total < $remaining) {
            $total = $remaining;
        }
        $processed = max(0, $total - $remaining);
        if ($processedDelta !== null) {
            $processed = max($processed, (int) ($data['processed_count'] ?? 0) + $processedDelta);
        }

        $data['total_count'] = $total;
        $data['remaining_count'] = $remaining;
        $data['processed_count'] = $processed;

        if ($remaining === 0) {
            $data['running'] = false;
            if (empty($data['stopped_at'])) {
                $data['stopped_at'] = now()->toDateTimeString();
            }
            $status = 'completed';
        } elseif ($data['running']) {
            $status = 'running';
        } else {
            $status = !empty($data['stopped_at']) ? 'stopped' : 'idle';
        }

        self::save($data);

        if (!empty($data['run_id'])) {
            self::upsertRun([
                'id' => $data['run_id'],
                'status' => $status === 'idle' ? 'stopped' : $status,
                'date_column' => $data['date_column'] ?? null,
                'total_count' => $total,
                'remaining_count' => $remaining,
                'processed_count' => $processed,
                'stopped_at' => $data['stopped_at'] ?? null,
            ]);
        }

        self::log(sprintf(
            'COUNT | date=%s | date_column=%s | trans_no=%s | command=%s | batch=%s | total=%s | remaining=%s | processed=%s',
            $data['date'],
            $data['date_column'] ?? '-',
            $data['transaction_no'],
            $data['command_label'] ?? '-',
            $data['batch_no'],
            $total,
            $remaining,
            $processed
        ));

        return $data;
    }

    public static function logFilePath(?string $date = null): string
    {
        $date = self::normalizeLogDate($date);
        return storage_path(self::LOG_DIR . '/' . $date . '.log');
    }

    public static function normalizeLogDate(?string $date): string
    {
        $date = trim((string) $date);
        if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }
        return now()->toDateString();
    }

    public static function listLogDates(): array
    {
        $dates = [];
        $dir = storage_path(self::LOG_DIR);
        if (is_dir($dir)) {
            foreach (glob($dir . '/*.log') ?: [] as $file) {
                $base = basename($file, '.log');
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $base)) {
                    $dates[] = $base;
                }
            }
        }
        rsort($dates);
        if (is_file(storage_path(self::LOG_PATH))) {
            $dates[] = 'legacy';
        }
        return array_values(array_unique($dates));
    }

    public static function currentComboKey(?array $control = null): ?string
    {
        $combo = self::comboFromControl($control ?: self::get());
        if ($combo === null) {
            return null;
        }
        return self::comboKey(
            (int) $combo['transaction_no'],
            (string) $combo['date'],
            (string) $combo['batch_no'],
            (string) $combo['date_column']
        );
    }

    public static function log(string $message, ?array $combo = null): void
    {
        $line = now()->format('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL;

        // 1) day file (overview)
        $dayPath = self::logFilePath(now()->toDateString());
        $dayDir = dirname($dayPath);
        if (!is_dir($dayDir)) {
            @mkdir($dayDir, 0755, true);
        }
        @file_put_contents($dayPath, $line, FILE_APPEND | LOCK_EX);

        // 2) one file per combination
        $combo = $combo ?: self::comboFromControl(self::get());
        if ($combo !== null) {
            $comboPath = self::comboLogFilePath(
                (int) $combo['transaction_no'],
                (string) $combo['date'],
                (string) $combo['batch_no'],
                (string) $combo['date_column']
            );
            $comboDir = dirname($comboPath);
            if (!is_dir($comboDir)) {
                @mkdir($comboDir, 0755, true);
            }
            @file_put_contents($comboPath, $line, FILE_APPEND | LOCK_EX);
        }
    }

    public static function comboFromControl(array $data): ?array
    {
        $date = trim((string) ($data['date'] ?? ''));
        $batch = trim((string) ($data['batch_no'] ?? ''));
        $trans = (int) ($data['transaction_no'] ?? 0);
        if ($date === '' || $batch === '' || $trans < 1) {
            return null;
        }
        return [
            'transaction_no' => $trans,
            'date' => $date,
            'batch_no' => $batch,
            'date_column' => self::normalizeDateColumn($data['date_column'] ?? null, $trans),
        ];
    }

    public static function comboKey(int $transactionNo, string $date, string $batchNo, string $dateColumn): string
    {
        $safe = static function ($v) {
            $v = trim((string) $v);
            $v = preg_replace('/[^A-Za-z0-9._-]+/', '_', $v);
            return $v !== '' ? $v : 'na';
        };

        return sprintf(
            't%s__%s__%s__%s',
            $transactionNo,
            $safe($date),
            $safe(self::normalizeDateColumn($dateColumn, $transactionNo)),
            $safe($batchNo)
        );
    }

    public static function comboLogFilePath(int $transactionNo, string $date, string $batchNo, string $dateColumn): string
    {
        return storage_path(self::COMBO_LOG_DIR . '/' . self::comboKey($transactionNo, $date, $batchNo, $dateColumn) . '.log');
    }

    public static function comboLabel(int $transactionNo, string $date, string $batchNo, string $dateColumn): string
    {
        $map = self::commandMap();
        $label = $map[$transactionNo]['label'] ?? (string) $transactionNo;
        return sprintf(
            'date=%s | col=%s | batch=%s | trans=%s (%s)',
            $date,
            self::normalizeDateColumn($dateColumn, $transactionNo),
            $batchNo,
            $transactionNo,
            $label
        );
    }

    /**
     * Combinations that have a log file (and/or appear in runs list).
     * @return array<int, array{key:string,label:string,transaction_no:int,date:string,batch_no:string,date_column:string}>
     */
    public static function listComboLogs(): array
    {
        $byKey = [];

        foreach (self::getRuns() as $run) {
            $trans = (int) ($run['transaction_no'] ?? 0);
            $date = trim((string) ($run['date'] ?? ''));
            $batch = trim((string) ($run['batch_no'] ?? ''));
            if ($trans < 1 || $date === '' || $batch === '') {
                continue;
            }
            $column = self::normalizeDateColumn($run['date_column'] ?? null, $trans);
            $key = self::comboKey($trans, $date, $batch, $column);
            $byKey[$key] = [
                'key' => $key,
                'label' => self::comboLabel($trans, $date, $batch, $column),
                'transaction_no' => $trans,
                'date' => $date,
                'batch_no' => $batch,
                'date_column' => $column,
                'status' => $run['status'] ?? null,
            ];
        }

        $dir = storage_path(self::COMBO_LOG_DIR);
        if (is_dir($dir)) {
            foreach (glob($dir . '/*.log') ?: [] as $file) {
                $key = basename($file, '.log');
                if (isset($byKey[$key])) {
                    continue;
                }
                // parse t1__date__col__batch
                if (!preg_match('/^t(\d+)__(.+)__(.+)__(.+)$/', $key, $m)) {
                    continue;
                }
                $trans = (int) $m[1];
                $date = str_replace('_', '-', $m[2]); // best-effort; label still usable via key
                // keep raw segments for label if parse imperfect
                $byKey[$key] = [
                    'key' => $key,
                    'label' => 'file: ' . $key,
                    'transaction_no' => $trans,
                    'date' => $m[2],
                    'batch_no' => $m[4],
                    'date_column' => $m[3],
                    'status' => null,
                ];
            }
        }

        return array_values($byKey);
    }

    public static function readComboLog(string $comboKey, int $lines = 400): string
    {
        $comboKey = preg_replace('/[^A-Za-z0-9._-]+/', '', $comboKey);
        if ($comboKey === '') {
            return '';
        }
        return self::tailFile(storage_path(self::COMBO_LOG_DIR . '/' . $comboKey . '.log'), $lines);
    }

    public static function readLog(int $lines = 200, ?string $date = null, ?string $comboKey = null): string
    {
        $comboKey = trim((string) $comboKey);
        if ($comboKey !== '') {
            return self::readComboLog($comboKey, $lines);
        }

        $raw = trim((string) $date);
        if ($raw === 'legacy') {
            return self::tailFile(storage_path(self::LOG_PATH), $lines);
        }

        $day = self::normalizeLogDate($raw !== '' ? $raw : null);
        $path = self::logFilePath($day);

        if (!is_file($path) && ($raw === '' || $day === now()->toDateString()) && is_file(storage_path(self::LOG_PATH))) {
            return self::tailFile(storage_path(self::LOG_PATH), $lines);
        }

        return self::tailFile($path, $lines);
    }

    /**
     * Read last N lines without loading whole file (1 lac+ safe).
     */
    public static function tailFile(string $path, int $lines): string
    {
        if (!is_file($path) || $lines <= 0) {
            return '';
        }

        $fp = @fopen($path, 'rb');
        if ($fp === false) {
            return '';
        }

        $buffer = '';
        $chunkSize = 4096;
        $pos = -1;
        $lineCount = 0;
        $stat = fstat($fp);
        $fileSize = (int) ($stat['size'] ?? 0);
        if ($fileSize === 0) {
            fclose($fp);
            return '';
        }

        while ($lineCount <= $lines && -$pos < $fileSize) {
            $seek = max(-$fileSize, $pos - $chunkSize + 1);
            $readSize = -$seek + $pos + 1;
            fseek($fp, $seek, SEEK_END);
            $chunk = fread($fp, $readSize);
            if ($chunk === false) {
                break;
            }
            $buffer = $chunk . $buffer;
            $lineCount = substr_count($buffer, "\n");
            $pos = $seek - 1;
            if (-$seek >= $fileSize) {
                break;
            }
        }
        fclose($fp);

        $parts = preg_split("/\r\n|\n|\r/", $buffer);
        if ($parts === false) {
            return '';
        }
        if ($parts !== [] && end($parts) === '') {
            array_pop($parts);
        }
        return implode(PHP_EOL, array_slice($parts, -$lines));
    }
}
