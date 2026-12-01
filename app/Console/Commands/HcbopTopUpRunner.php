<?php

namespace App\Console\Commands;

use App\Services\HcbopTopUpControl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class HcbopTopUpRunner extends Command
{
    protected $signature = 'hcbop:topup-runner';

    protected $description = 'Runs the selected HCBOP top-up command when UI schedule is started';

    public function handle()
    {
        @set_time_limit(0);
        $control = HcbopTopUpControl::get();

        if (!($control['running'] ?? false)) {
            $this->line('TopUp not running — skip.');
            return Command::SUCCESS;
        }

        HcbopTopUpControl::log(sprintf(
            'RUNNER START | pid=%s | date=%s | col=%s | trans=%s | batch=%s | remaining=%s',
            getmypid(),
            $control['date'] ?? '-',
            $control['date_column'] ?? '-',
            $control['transaction_no'] ?? '-',
            $control['batch_no'] ?? '-',
            $control['remaining_count'] ?? 0
        ));

        $lockPath = storage_path('framework/hcbop-topup-runner.lock');
        $lockDir = dirname($lockPath);
        if (!is_dir($lockDir)) {
            @mkdir($lockDir, 0755, true);
        }
        $lockHandle = @fopen($lockPath, 'c+');
        if ($lockHandle === false) {
            HcbopTopUpControl::log('RUNNER SKIP | lock file open failed');
            return Command::SUCCESS;
        }
        if (!flock($lockHandle, LOCK_EX | LOCK_NB)) {
            rewind($lockHandle);
            $holderPid = trim((string) @stream_get_contents($lockHandle));
            $stale = $holderPid !== '' && ctype_digit($holderPid) && !self::pidAlive((int) $holderPid);
            if ($stale) {
                HcbopTopUpControl::log('RUNNER LOCK STALE | clearing dead pid=' . $holderPid);
                flock($lockHandle, LOCK_UN);
                fclose($lockHandle);
                @unlink($lockPath);
                $lockHandle = @fopen($lockPath, 'c+');
                if ($lockHandle === false || !flock($lockHandle, LOCK_EX | LOCK_NB)) {
                    HcbopTopUpControl::log('RUNNER SKIP | lock still held after stale clear');
                    if (is_resource($lockHandle)) {
                        fclose($lockHandle);
                    }
                    return Command::SUCCESS;
                }
            } else {
                HcbopTopUpControl::log('RUNNER SKIP | another runner holds lock | pid=' . ($holderPid !== '' ? $holderPid : '?'));
                fclose($lockHandle);
                return Command::SUCCESS;
            }
        }

        ftruncate($lockHandle, 0);
        rewind($lockHandle);
        fwrite($lockHandle, (string) getmypid());
        fflush($lockHandle);

        try {
            return $this->runControlled($control);
        } finally {
            flock($lockHandle, LOCK_UN);
            ftruncate($lockHandle, 0);
            fclose($lockHandle);
        }
    }

    private static function pidAlive(int $pid): bool
    {
        if ($pid < 1) {
            return false;
        }
        if (DIRECTORY_SEPARATOR === '\\') {
            $out = [];
            @exec('tasklist /FI "PID eq ' . $pid . '" /NH 2>NUL', $out);
            $joined = implode(' ', $out);
            return stripos($joined, (string) $pid) !== false;
        }
        if (function_exists('posix_kill')) {
            return @posix_kill($pid, 0);
        }
        return is_dir('/proc/' . $pid);
    }

    private function runControlled(array $control): int
    {
        $transactionNo = (int) ($control['transaction_no'] ?? 0);
        $map = HcbopTopUpControl::commandMap();

        if (!isset($map[$transactionNo])) {
            HcbopTopUpControl::log('SKIP | invalid transaction_no=' . $transactionNo);
            return Command::SUCCESS;
        }

        $date = trim((string) ($control['date'] ?? ''));
        $batchNo = trim((string) ($control['batch_no'] ?? ''));
        $dateColumn = HcbopTopUpControl::normalizeDateColumn($control['date_column'] ?? null, $transactionNo);
        $signature = $map[$transactionNo]['signature'];
        $label = $map[$transactionNo]['label'];

        if ($date === '' || $batchNo === '') {
            HcbopTopUpControl::log('SKIP | missing date/batch');
            return Command::SUCCESS;
        }

        HcbopTopUpControl::log(sprintf(
            'SCHEDULE CALL | date=%s | date_column=%s | trans_no=%s | command=%s (%s) | batch=%s',
            $date,
            $dateColumn,
            $transactionNo,
            $label,
            $signature,
            $batchNo
        ));

        $callParams = [
            '--date' => $date,
            '--batch' => $batchNo,
            '--column' => $dateColumn,
            '--controlled' => true,
        ];

        // Generic S9+: hcbop:schedule-topup {transaction}
        if (!empty($map[$transactionNo]['generic']) || $signature === 'hcbop:schedule-topup') {
            $callParams['transaction'] = $transactionNo;
        }

        $exitCode = 0;
        $page = 0;
        $previousRemaining = null;

        do {
            if (!HcbopTopUpControl::isRunning()) {
                break;
            }

            $page++;
            HcbopTopUpControl::log(sprintf(
                'PAGE %s | size=%s | date=%s | trans_no=%s | batch=%s',
                $page,
                HcbopTopUpControl::PAGE_SIZE,
                $date,
                $transactionNo,
                $batchNo
            ));

            $level = ob_get_level();
            ob_start();
            try {
                $exitCode = Artisan::call($signature, $callParams);
            } finally {
                while (ob_get_level() > $level) {
                    ob_end_clean();
                }
            }

            try {
                $controlAfter = HcbopTopUpControl::refreshCounts();
            } catch (\Throwable $e) {
                $controlAfter = HcbopTopUpControl::get();
            }

            $remaining = (int) ($controlAfter['remaining_count'] ?? 0);
            if ($previousRemaining !== null && $remaining >= $previousRemaining) {
                HcbopTopUpControl::log('PAGE STOP | remaining did not drop | remaining=' . $remaining);
                break;
            }
            $previousRemaining = $remaining;
        } while (HcbopTopUpControl::isRunning() && (int) ($controlAfter['remaining_count'] ?? 0) > 0);

        $controlAfter = HcbopTopUpControl::get();

        HcbopTopUpControl::log(sprintf(
            'SCHEDULE DONE | date=%s | date_column=%s | trans_no=%s | command=%s | batch=%s | total=%s | remaining=%s | processed=%s | pages=%s | exit=%s',
            $date,
            $dateColumn,
            $transactionNo,
            $label,
            $batchNo,
            $controlAfter['total_count'] ?? 0,
            $controlAfter['remaining_count'] ?? 0,
            $controlAfter['processed_count'] ?? 0,
            $page,
            $exitCode
        ));

        return $exitCode === 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
