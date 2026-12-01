<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;


class DbQueryViewerReadOnlyController extends Controller
{
    // Separate allow-list for the view-only role.
    private const AUTHORIZED_EMAILS = [
        'aqsashabbir459@gmail.com',
        'aawais5050@gmail.com',
    ];

    // Hard-blocked regardless of anything else. DDL, privilege, and
    // file/process-level statements never go through this tool.
    private const FORBIDDEN_KEYWORDS = [
        'DROP', 'ALTER', 'TRUNCATE', 'CREATE', 'REPLACE', 'GRANT', 'REVOKE',
        'RENAME', 'LOAD_FILE', 'INTO OUTFILE', 'INTO DUMPFILE', 'CALL',
        'EXEC', 'EXECUTE', 'SET ', 'LOCK ', 'UNLOCK ',
    ];

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $this->abortIfUnauthorized();
            return $next($request);
        });
    }

    private function abortIfUnauthorized(): void
    {
        $user = Auth::user();
        $email = $user ? strtolower(trim((string) $user->email)) : null;

        $allowed = array_map('strtolower', self::AUTHORIZED_EMAILS);

        if (!$email || !in_array($email, $allowed, true)) {
            abort(403, 'Unauthorized.');
        }
    }

    /** Show the tab page (Raw SQL + Simple Filter). */
    public function index()
    {
        $this->abortIfUnauthorized();

        $tables = collect(DB::select('SHOW TABLES'))
            ->map(fn($row) => array_values((array) $row)[0])
            ->values();

        $schemaMap = [];
        foreach ($tables as $t) {
            try {
                $schemaMap[$t] = Schema::getColumnListing($t);
            } catch (\Throwable $e) {
                $schemaMap[$t] = [];
            }
        }

        return view('Admin.query_viewer_readonly', compact('tables', 'schemaMap'));
    }

    /** Run a query (raw SQL or filter-built) and return JSON results. */
    public function run(Request $request)
    {
        $this->abortIfUnauthorized();

        $mode = $request->input('mode', 'raw');

        if ($mode === 'raw') {
            return $this->runRaw($request);
        }

        return $this->runFilter($request);
    }

    // ---------------- raw SQL mode ----------------

    private function runRaw(Request $request)
    {
        $sql = trim($request->input('sql', ''));

        if ($sql === '') {
            return response()->json(['success' => false, 'error' => 'Query khali hai.']);
        }

        $type = $this->classifyQuery($sql);

        if ($type === null) {
            return response()->json([
                'success' => false,
                'error' => 'Sirf SELECT / SHOW / DESCRIBE / EXPLAIN queries allowed hain.',
            ]);
        }

        // View-only: classifyQuery may still recognise insert/update/delete
        // (same classifier as the writable controller), but only 'read' is
        // ever allowed to actually run here. No confirm step, no execution.
        if ($type !== 'read') {
            return response()->json([
                'success' => false,
                'error' => 'Yeh view-only access hai. Sirf SELECT / SHOW / DESCRIBE / EXPLAIN queries chal sakti hain — INSERT / UPDATE / DELETE allowed nahi.',
            ]);
        }

        $sql = $this->enforceLimit($sql);
        try {
            $rows = DB::select($sql);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => 'SQL Error: ' . $e->getMessage()]);
        }

        return $this->jsonResult($rows, $sql);
    }

    /**
     * Classifies a single SQL statement as 'read', 'insert', 'update',
     * 'delete', or null (not allowed). Mirrors Dbqueryviewercontroller's
     * classifier exactly so raw-SQL parsing behaves identically between
     * the two controllers. Whether a non-'read' type is actually allowed
     * to run is decided by the caller (runRaw), not here.
     */
    private function classifyQuery(string $sql): ?string
    {
        $trimmed = rtrim(trim($sql), "; \t\n\r");
        $trimmed = $this->normalizeSqlForClassification($trimmed);

        $skeleton = $this->stripStringLiterals($trimmed);

        if (strpos($skeleton, ';') !== false) {
            return null; // no stacked statements
        }

        $isCte = (bool) preg_match('/^\s*WITH\s+/i', $trimmed);

        $cteVerb = null;
        if ($isCte) {
            $topLevel = $this->removeParenGroups($skeleton);
            if (preg_match('/\b(SELECT|INSERT|UPDATE|DELETE)\b/i', $topLevel, $m)) {
                $cteVerb = strtoupper($m[1]);
            } else {
                return null; // WITH clause with no recognizable trailing statement
            }
        }

        $isUpdateStatement = $isCte
            ? ($cteVerb === 'UPDATE')
            : (bool) preg_match('/^\s*UPDATE\s+/i', $trimmed);

        foreach (self::FORBIDDEN_KEYWORDS as $word) {
            $needle = trim($word);

            if ($needle === 'SET' && $isUpdateStatement) {
                continue;
            }

            $pattern = '/\b' . preg_quote($needle, '/') . '\b/i';
            if (preg_match($pattern, $skeleton)) {
                return null;
            }
        }

        if ($isCte) {
            return match ($cteVerb) {
                'SELECT' => 'read',
                'INSERT' => 'insert',
                'UPDATE' => 'update',
                'DELETE' => 'delete',
                default => null,
            };
        }

        if (preg_match('/^\s*(SELECT|SHOW|DESCRIBE|EXPLAIN)\s+/i', $trimmed)) {
            return 'read';
        }
        if (preg_match('/^\s*INSERT\s+/i', $trimmed)) {
            return 'insert';
        }
        if (preg_match('/^\s*UPDATE\s+/i', $trimmed)) {
            return 'update';
        }
        if (preg_match('/^\s*DELETE\s+/i', $trimmed)) {
            return 'delete';
        }

        return null;
    }

    private function stripStringLiterals(string $sql): string
    {
        $result = '';
        $len = strlen($sql);
        $inString = false;
        $i = 0;

        while ($i < $len) {
            $ch = $sql[$i];

            if (!$inString) {
                if ($ch === "'") {
                    $inString = true;
                }
                $result .= ($ch === "'") ? ' ' : $ch;
                $i++;
                continue;
            }

            if ($ch === "'") {
                if ($i + 1 < $len && $sql[$i + 1] === "'") {
                    $result .= '  ';
                    $i += 2;
                    continue;
                }
                $inString = false;
                $result .= ' ';
                $i++;
                continue;
            }

            if ($ch === '\\' && $i + 1 < $len) {
                $result .= '  ';
                $i += 2;
                continue;
            }

            $result .= ' ';
            $i++;
        }

        return $result;
    }

    private function normalizeSqlForClassification(string $sql): string
    {
        $sql = preg_replace('/^\xEF\xBB\xBF/u', '', $sql);

        while (true) {
            if (preg_match('/^\s*(?:--[^\r\n]*|#.*?|\/\*.*?\*\/\s*)+/s', $sql, $m)) {
                $sql = substr($sql, strlen($m[0]));
                continue;
            }
            break;
        }

        return ltrim($sql);
    }

    private function removeParenGroups(string $s): string
    {
        $result = '';
        $depth = 0;
        for ($i = 0, $len = strlen($s); $i < $len; $i++) {
            $ch = $s[$i];
            if ($ch === '(') {
                $depth++;
                continue;
            }
            if ($ch === ')') {
                if ($depth > 0) {
                    $depth--;
                }
                continue;
            }
            $result .= ($depth === 0) ? $ch : ' ';
        }
        return $result;
    }

    // ---------------- filter builder mode ----------------

    private function runFilter(Request $request)
    {
        $action = $request->input('action', 'select'); // select | update | delete
        $table = $request->input('table', '');
        $where = $request->input('where', []);

        if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !Schema::hasTable($table)) {
            return response()->json(['success' => false, 'error' => 'Invalid table.']);
        }

        $allowedOps = ['=', '!=', '>', '<', '>=', '<=', 'LIKE'];
        $conditions = [];
        $whereBindings = [];

        foreach ($where as $cond) {
            $col = $cond['column'] ?? '';
            $op = $cond['operator'] ?? '=';
            $val = $cond['value'] ?? '';

            if (!preg_match('/^[A-Za-z0-9_]+$/', $col) || !in_array($op, $allowedOps, true)) {
                continue;
            }

            $conditions[] = "`$col` $op ?";
            $whereBindings[] = $op === 'LIKE' ? "%$val%" : $val;
        }

        if ($action === 'update') {
            return $this->runFilterUpdate($request, $table, $conditions, $whereBindings);
        }

        if ($action === 'delete') {
            return $this->runFilterDelete($table, $conditions, $whereBindings);
        }

        // ---- select (the only action that actually runs) ----
        $columns = $request->input('columns', '*');

        $safeColumns = '*';
        if ($columns !== '*' && $columns !== '') {
            $cols = array_filter(array_map('trim', explode(',', $columns)), fn($c) => preg_match('/^[A-Za-z0-9_]+$/', $c));
            if (!empty($cols)) {
                $safeColumns = implode(', ', array_map(fn($c) => "`$c`", $cols));
            }
        }

        $sql = "SELECT $safeColumns FROM `$table`";
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql = $this->enforceLimit($sql);

        try {
            $rows = DB::select($sql, $whereBindings);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => 'SQL Error: ' . $e->getMessage()]);
        }

        return $this->jsonResult($rows, $this->interpolateForDisplay($sql, $whereBindings));
    }

    /**
     * Same signature/shape as Dbqueryviewercontroller::runFilterUpdate(),
     * but this is a view-only controller: it rejects before building or
     * running any UPDATE — no DB::update() call exists in this method.
     */
    private function runFilterUpdate(Request $request, string $table, array $conditions, array $whereBindings)
    {
        return response()->json([
            'success' => false,
            'error' => 'Yeh view-only access hai. Is view se koi UPDATE nahi ki ja sakti — sirf data dekh sakte hain.',
        ]);
    }

    /**
     * Same signature/shape as Dbqueryviewercontroller::runFilterDelete(),
     * but this is a view-only controller: it rejects before building or
     * running any DELETE — no DB::delete() call exists in this method.
     */
    private function runFilterDelete(string $table, array $conditions, array $whereBindings)
    {
        return response()->json([
            'success' => false,
            'error' => 'Yeh view-only access hai. Is view se koi DELETE nahi ki ja sakti — sirf data dekh sakte hain.',
        ]);
    }

    /** Export the last-run SELECT query results to a real .xlsx file with numeric cell types. */
    public function export(Request $request): StreamedResponse
    {
        $this->abortIfUnauthorized();

        $sql = trim($request->input('sql', ''));
        $type = $this->classifyQuery($sql);

        abort_if($sql === '' || $type !== 'read', 400, 'Sirf SELECT / SHOW / DESCRIBE queries export ki ja sakti hain.');

        $sql = $this->enforceLimit($sql, 50000);

        try {
            $rows = DB::select($sql);
        } catch (\Throwable $e) {
            abort(400, 'SQL Error: ' . $e->getMessage());
        }

        $filename = 'export_' . now()->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($rows) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $rows = array_map(fn($r) => (array) $r, $rows);
            $columns = !empty($rows) ? array_keys($rows[0]) : [];

            foreach ($columns as $i => $col) {
                $cellCol = $this->columnLetter($i);
                $sheet->setCellValue("{$cellCol}1", $col);
                $sheet->getStyle("{$cellCol}1")->getFont()->setBold(true);
            }
            $sheet->freezePane('A2');

            foreach ($rows as $rowIndex => $row) {
                $excelRow = $rowIndex + 2;
                foreach ($columns as $colIndex => $col) {
                    $cellCol = $this->columnLetter($colIndex);
                    $cellRef = "{$cellCol}{$excelRow}";
                    $value = $row[$col];

                    [$isNumeric, $isFloat] = $this->detectNumeric($value, $col);

                    if ($value === null) {
                        $sheet->setCellValue($cellRef, '');
                    } elseif ($isNumeric) {
                        $sheet->setCellValueExplicit($cellRef, $isFloat ? (float) $value : (int) $value, DataType::TYPE_NUMERIC);
                        $sheet->getStyle($cellRef)->getNumberFormat()->setFormatCode(
                            $isFloat ? '#,##0.00' : '#,##0'
                        );
                    } else {
                        $sheet->setCellValueExplicit($cellRef, (string) $value, DataType::TYPE_STRING);
                    }
                }
            }

            foreach ($columns as $i => $col) {
                $sheet->getColumnDimension($this->columnLetter($i))->setAutoSize(true);
            }

            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /** Export the last-run SELECT query results as a real .sql file. */
    public function exportSql(Request $request): StreamedResponse
    {
        $this->abortIfUnauthorized();

        $sql = trim($request->input('sql', ''));
        $type = $this->classifyQuery($sql);

        abort_if($sql === '' || $type !== 'read', 400, 'Sirf SELECT / SHOW / DESCRIBE queries export ki ja sakti hain.');

        $sql = $this->enforceLimit($sql, 50000);

        try {
            $rows = DB::select($sql);
        } catch (\Throwable $e) {
            abort(400, 'SQL Error: ' . $e->getMessage());
        }

        $rows = array_map(fn($r) => (array) $r, $rows);
        $columns = !empty($rows) ? array_keys($rows[0]) : [];

        $sourceTable = $this->detectSourceTable($sql);
        $filename = 'export_' . ($sourceTable ?: 'query') . '_' . now()->format('Y-m-d_His') . '.sql';

        return response()->streamDownload(function () use ($rows, $columns, $sourceTable) {
            echo "-- Exported " . now()->toDateTimeString() . "\n";
            echo "SET NAMES utf8mb4;\n";
            echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

            if ($sourceTable && Schema::hasTable($sourceTable)) {
                try {
                    $createRow = DB::select("SHOW CREATE TABLE `$sourceTable`");
                    if (!empty($createRow)) {
                        $createSql = (array) $createRow[0];
                        $createSql = $createSql['Create Table'] ?? reset($createSql);
                        echo "DROP TABLE IF EXISTS `$sourceTable`;\n";
                        echo $createSql . ";\n\n";
                    }
                } catch (\Throwable $e) {
                    echo "-- Could not fetch CREATE TABLE for `$sourceTable`: " . $e->getMessage() . "\n\n";
                }
            }

            if (empty($rows)) {
                echo "-- No rows returned.\n";
                return;
            }

            $targetTable = $sourceTable ?: 'query_export';
            $quotedColumns = implode(', ', array_map(fn($c) => "`$c`", $columns));
            $pdo = DB::getPdo();

            $batchSize = 500;
            $batches = array_chunk($rows, $batchSize);

            foreach ($batches as $batch) {
                echo "INSERT INTO `$targetTable` ($quotedColumns) VALUES\n";
                $valueLines = [];
                foreach ($batch as $row) {
                    $vals = array_map(function ($v) use ($pdo) {
                        if ($v === null) {
                            return 'NULL';
                        }
                        return $pdo->quote((string) $v);
                    }, $row);
                    $valueLines[] = '(' . implode(', ', $vals) . ')';
                }
                echo implode(",\n", $valueLines) . ";\n\n";
            }

            echo "SET FOREIGN_KEY_CHECKS=1;\n";
        }, $filename, [
            'Content-Type' => 'application/sql',
        ]);
    }

    private function detectSourceTable(string $sql): ?string
    {
        if (preg_match('/^\s*WITH\s+/i', $sql)) {
            return null;
        }
        if (preg_match('/\bFROM\s+`?([A-Za-z0-9_]+)`?(?:\s+AS\s+\w+|\s+\w+)?\s*(?:WHERE|GROUP|ORDER|LIMIT|JOIN|$)/i', $sql, $m)) {
            $table = $m[1];
            return Schema::hasTable($table) ? $table : null;
        }
        return null;
    }

    private const IDENTIFIER_COLUMN_PATTERNS = [
        'cnic', 'nic', 'account_no', 'account_number', 'acc_no',
        'phone', 'mobile', 'contact_no', 'contact_number',
        'batch_no', 'ref_no', 'reference_no', 'voucher_no',
        'card_no', 'card_number', 'pin', 'zip', 'zipcode', 'postal_code',
        'tehsil', 'district',
    ];

    private function detectNumeric($value, ?string $column = null): array
    {
        if ($value === null || $value === '') {
            return [false, false];
        }

        $str = (string) $value;

        if (!is_numeric($str)) {
            return [false, false];
        }

        if ($column !== null && $this->isIdentifierColumn($column)) {
            return [false, false];
        }

        if (preg_match('/^-?0[0-9]/', $str)) {
            return [false, false];
        }

        $digitsOnly = preg_replace('/[^0-9]/', '', $str);
        if (strlen($digitsOnly) > 15) {
            return [false, false];
        }

        $isFloat = strpos($str, '.') !== false;

        return [true, $isFloat];
    }

    private function isIdentifierColumn(string $column): bool
    {
        $normalized = strtolower($column);

        foreach (self::IDENTIFIER_COLUMN_PATTERNS as $pattern) {
            if (preg_match('/(^|_)' . preg_quote($pattern, '/') . '($|_)/', $normalized)) {
                return true;
            }
        }

        return false;
    }

    private function columnLetter(int $index): string
    {
        return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
    }

    // ---------------- helpers ----------------

    private function enforceLimit(string $sql, int $max = 5000): string
    {
        if (!preg_match('/\bLIMIT\s+\d+/i', $sql)) {
            $sql .= ' LIMIT ' . $max;
        }
        return $sql;
    }

    private function jsonResult(array $rows, string $sql)
    {
        $rows = array_map(fn($r) => (array) $r, $rows);
        $columns = !empty($rows) ? array_keys($rows[0]) : [];

        return response()->json([
            'success' => true,
            'type' => 'read',
            'columns' => $columns,
            'rows' => $rows,
            'sql' => $sql,
        ]);
    }

    private function interpolateForDisplay(string $sql, array $bindings): string
    {
        foreach ($bindings as $b) {
            $sql = preg_replace('/\?/', "'" . addslashes($b) . "'", $sql, 1);
        }
        return $sql;
    }
}