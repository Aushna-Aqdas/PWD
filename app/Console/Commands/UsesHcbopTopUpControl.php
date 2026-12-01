<?php

namespace App\Console\Commands;

use App\Services\HcbopTopUpControl;

trait UsesHcbopTopUpControl
{
    /**
     * Candidate SQL for schedule top-up txn N.
     * Prior gate: stats.inquiry >= N-1, stats.topup = N-1, valid 200 (duplicate=0) = N-1.
     * Inquiry always runs each attempt; ICD retries use trans_count >= N.
     */
    protected function buildScheduleTopUpCandidateSql(
        int $transactionNo,
        string $dateColumn,
        string $dateFilter,
        string $batchFilter
    ): string {
        return HcbopTopUpControl::scheduleCandidateSql($transactionNo, $dateColumn, $dateFilter, $batchFilter);
    }

    /** Valid successful topups only: responseCode 200 and duplicate = 0 */
    protected function countValidSuccessfulTopups($pwdpinfosId): int
    {
        return HcbopTopUpControl::countValidSuccessfulTopups($pwdpinfosId);
    }

    /**
     * Resolve date/batch/column for this command.
     * When --controlled, values come from schedule UI / CLI options.
     * Otherwise keep existing hardcoded defaults for manual runs.
     */
    protected function resolveTopUpFilters(
        int $transactionNo,
        string $defaultDate,
        string $defaultBatch,
        ?string $defaultColumn = null
    ): ?array {
        $controlled = (bool) $this->option('controlled');
        $date = $this->option('date');
        $batch = $this->option('batch');
        $column = $this->option('column');

        if ($controlled) {
            $control = HcbopTopUpControl::get();
            if (!($control['running'] ?? false)) {
                $this->info('TopUp schedule is stopped.');
                return null;
            }
            if ((int) ($control['transaction_no'] ?? 0) !== $transactionNo) {
                $this->info('This command is not the selected transaction.');
                return null;
            }
            $date = $date ?: ($control['date'] ?? null);
            $batch = $batch ?: ($control['batch_no'] ?? null);
            $column = $column ?: ($control['date_column'] ?? null);
        }

        $date = $date !== null && $date !== '' ? $date : $defaultDate;
        $batch = $batch !== null && $batch !== '' ? $batch : $defaultBatch;
        if ($defaultColumn === null) {
            $defaultColumn = HcbopTopUpControl::commandMap()[$transactionNo]['column'] ?? 'verification_date';
        }
        $dateColumn = HcbopTopUpControl::normalizeDateColumn($column ?: $defaultColumn, $transactionNo);

        if ($controlled) {
            HcbopTopUpControl::log(sprintf(
                'COMMAND RUN | date=%s | date_column=%s | trans_no=%s | command=%s | batch=%s',
                $date,
                $dateColumn,
                $transactionNo,
                HcbopTopUpControl::commandMap()[$transactionNo]['label'] ?? $transactionNo,
                $batch
            ));
        }

        return [
            'date' => $date,
            'batch' => $batch,
            'date_column' => $dateColumn,
            'controlled' => $controlled,
        ];
    }

    protected function logControlledBatchCount(bool $controlled, int $count): void
    {
        if (!$controlled) {
            return;
        }
        HcbopTopUpControl::refreshCounts();
        HcbopTopUpControl::log('BATCH SELECTED COUNT | count=' . $count);
    }

    protected function tickControlledProgress(bool $controlled): void
    {
        if (!$controlled) {
            return;
        }
        static $n = 0;
        $n++;
        if ($n === 1 || $n % 50 === 0) {
            HcbopTopUpControl::refreshCounts();
        }
    }

    protected function shouldStopControlledTopUp(bool $controlled): bool
    {
        if (!$controlled) {
            return false;
        }

        if (!HcbopTopUpControl::isRunning()) {
            HcbopTopUpControl::log('COMMAND STOPPED mid-run by UI');
            echo "Stopped by user\n";
            return true;
        }

        return false;
    }

    /**
     * Dashboard runs one page at a time so a large queue does not sit in one long query.
     * Manual CLI (without --controlled) still selects the full set.
     */
    protected function applyControlledPage(string $sql, bool $controlled): string
    {
        if (!$controlled) {
            return $sql;
        }
        $sql = rtrim(trim($sql));
        if (substr($sql, -1) === ';') {
            $sql = rtrim(substr($sql, 0, -1));
        }
        return $sql . "\nLIMIT " . (int) HcbopTopUpControl::PAGE_SIZE;
    }

    protected static function escapeSqlLiteral(string $value): string
    {
        return str_replace("'", "''", $value);
    }
}
