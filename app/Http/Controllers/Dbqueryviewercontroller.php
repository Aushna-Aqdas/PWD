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

class Dbqueryviewercontroller extends Controller
{
    private const AUTHORIZED_EMAIL = 'ahmaddpmis@gmail.com';

    // Hard-blocked regardless of read/write mode. DDL, privilege, and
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

        if (!$user || strcasecmp(trim((string) $user->email), self::AUTHORIZED_EMAIL) !== 0) {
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

        // Build a table => [columns] map once, up front, so the editor can
        // offer instant autocomplete without round-tripping per keystroke.
        $schemaMap = [];
        foreach ($tables as $t) {
            try {
                $schemaMap[$t] = Schema::getColumnListing($t);
            } catch (\Throwable $e) {
                $schemaMap[$t] = [];
            }
        }

        return view('Admin.query_viewer', compact('tables', 'schemaMap'));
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
        $confirmed = filter_var($request->input('confirm', false), FILTER_VALIDATE_BOOLEAN);

        if ($sql === '') {
            return response()->json(['success' => false, 'error' => 'Query khali hai.']);
        }

        $type = $this->classifyQuery($sql);

        if ($type === null) {
            return response()->json([
                'success' => false,
                'error' => 'Sirf SELECT / SHOW / DESCRIBE / EXPLAIN / INSERT / UPDATE / DELETE queries allowed hain (aik waqt mein sirf aik statement).',
            ]);
        }

        if ($type === 'update' || $type === 'delete') {
            if (!preg_match('/\bWHERE\b/i', $sql)) {
                return response()->json([
                    'success' => false,
                    'error' => 'UPDATE / DELETE query mein WHERE clause zaroori hai (poori table affect nahi ki ja sakti).',
                ]);
            }
            if (!$confirmed) {
                return response()->json([
                    'success' => false,
                    'error' => 'Confirmation required.',
                    'requires_confirm' => true,
                ]);
            }
        }

        if ($type === 'read') {
            $sql = $this->enforceLimit($sql);
            try {
                $rows = DB::select($sql);
            } catch (\Throwable $e) {
                return response()->json(['success' => false, 'error' => 'SQL Error: ' . $e->getMessage()]);
            }
            return $this->jsonResult($rows, $sql);
        }

        // write: insert / update / delete
        try {
            $affected = $this->executeWrite($sql, $type);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => 'SQL Error: ' . $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'type' => 'write',
            'affected' => $affected,
            'sql' => $sql,
        ]);
    }

    private function executeWrite(string $sql, string $type): int
    {
        return match ($type) {
            'insert' => DB::insert($sql) ? 1 : 0,
            'update' => DB::update($sql),
            'delete' => DB::delete($sql),
        };
    }

    /**
     * Classifies a single SQL statement as 'read', 'insert', 'update',
     * 'delete', or null (not allowed). Rejects stacked statements and any
     * forbidden keyword regardless of the leading verb.
     */
    private function classifyQuery(string $sql): ?string
    {
        $trimmed = rtrim(trim($sql), "; \t\n\r");

        // Blank out the *contents* of every quoted string literal before
        // doing any keyword/structure checks. Free-text values (remarks,
        // addresses, names...) routinely contain words like "Replace",
        // "Call", or even a stray semicolon - none of that is SQL syntax,
        // it's just data, and must never be mistaken for a forbidden
        // keyword or a stacked statement.
        $skeleton = $this->stripStringLiterals($trimmed);

        if (strpos($skeleton, ';') !== false) {
            return null; // no stacked statements
        }

        $isCte = (bool) preg_match('/^\s*WITH\s+/i', $trimmed);

        // For `WITH ... AS (...), ... AS (...) SELECT|INSERT|UPDATE|DELETE ...`,
        // the real statement verb sits after all the parenthesized CTE
        // bodies. Strip those bodies out so we're looking at the actual
        // top-level statement, not text inside a CTE definition.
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

            // "SET" is legitimate as part of `UPDATE ... SET col = val`.
            // Only block it when the statement isn't an UPDATE at all
            // (e.g. someone sneaking in `SET @var = 1` / `SET GLOBAL ...`).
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

    /**
     * Returns a copy of the SQL with the contents of every single-quoted
     * string literal blanked out (quotes replaced with spaces, everything
     * inside replaced with spaces), while preserving the surrounding SQL
     * structure untouched. Handles both standard-SQL escaped quotes ('')
     * and backslash-escaped quotes (\'), which is how MySQL text values
     * are typically escaped in generated INSERT/UPDATE statements.
     *
     * This lets keyword/structure checks (forbidden words, stacked
     * statements via ';') run only against actual SQL syntax, not against
     * arbitrary user-entered text sitting inside 'quoted values'.
     */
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

            // Inside a string literal.
            if ($ch === "'") {
                if ($i + 1 < $len && $sql[$i + 1] === "'") {
                    // Escaped quote ('') stays inside the literal.
                    $result .= '  ';
                    $i += 2;
                    continue;
                }
                // Real closing quote.
                $inString = false;
                $result .= ' ';
                $i++;
                continue;
            }

            if ($ch === '\\' && $i + 1 < $len) {
                // Backslash-escaped character inside the literal.
                $result .= '  ';
                $i += 2;
                continue;
            }

            $result .= ' ';
            $i++;
        }

        return $result;
    }

    /**
     * Returns a copy of the string with every balanced (...) group blanked
     * out (parens and everything inside replaced with spaces), leaving
     * only "top level" text. Used to see past CTE definitions - e.g. in
     * `WITH x AS (SELECT ...) SELECT * FROM x`, the CTE body's SELECT is
     * inside parens and gets removed, so the real leading verb of the
     * overall statement (the second SELECT) is what's left over.
     */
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
        $confirmed = filter_var($request->input('confirm', false), FILTER_VALIDATE_BOOLEAN);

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
            return $this->runFilterUpdate($request, $table, $conditions, $whereBindings, $confirmed);
        }

        if ($action === 'delete') {
            return $this->runFilterDelete($table, $conditions, $whereBindings, $confirmed);
        }

        // ---- select (original behaviour) ----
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

    private function runFilterUpdate(Request $request, string $table, array $conditions, array $whereBindings, bool $confirmed)
    {
        $set = $request->input('set', []);

        $setParts = [];
        $setBindings = [];
        foreach ($set as $pair) {
            $col = $pair['column'] ?? '';
            $val = $pair['value'] ?? '';
            if (!preg_match('/^[A-Za-z0-9_]+$/', $col)) {
                continue;
            }
            $setParts[] = "`$col` = ?";
            $setBindings[] = $val;
        }

        if (empty($setParts)) {
            return response()->json(['success' => false, 'error' => 'Kam az kam aik column update karne ke liye chunein.']);
        }

        if (empty($conditions)) {
            return response()->json(['success' => false, 'error' => 'UPDATE ke liye kam az kam aik filter (WHERE) zaroori hai.']);
        }

        if (!$confirmed) {
            return response()->json(['success' => false, 'error' => 'Confirmation required.', 'requires_confirm' => true]);
        }

        $sql = "UPDATE `$table` SET " . implode(', ', $setParts) . ' WHERE ' . implode(' AND ', $conditions);
        $bindings = array_merge($setBindings, $whereBindings);

        try {
            $affected = DB::update($sql, $bindings);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => 'SQL Error: ' . $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'type' => 'write',
            'affected' => $affected,
            'sql' => $this->interpolateForDisplay($sql, $bindings),
        ]);
    }

    private function runFilterDelete(string $table, array $conditions, array $whereBindings, bool $confirmed)
    {
        if (empty($conditions)) {
            return response()->json(['success' => false, 'error' => 'DELETE ke liye kam az kam aik filter (WHERE) zaroori hai (poori table delete nahi ho sakti).']);
        }

        if (!$confirmed) {
            return response()->json(['success' => false, 'error' => 'Confirmation required.', 'requires_confirm' => true]);
        }

        $sql = "DELETE FROM `$table` WHERE " . implode(' AND ', $conditions);

        try {
            $affected = DB::delete($sql, $whereBindings);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => 'SQL Error: ' . $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'type' => 'write',
            'affected' => $affected,
            'sql' => $this->interpolateForDisplay($sql, $whereBindings),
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

            // Header row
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

    // Column names that are identifiers, not quantities. Matched as
    // whole "words" within the column name (snake_case aware) so
    // cnic, cnic_no, account_no, account_number, phone_no, etc. all hit.
    private const IDENTIFIER_COLUMN_PATTERNS = [
        'cnic', 'nic', 'account_no', 'account_number', 'acc_no',
        'phone', 'mobile', 'contact_no', 'contact_number',
        'batch_no', 'ref_no', 'reference_no', 'voucher_no',
        'card_no', 'card_number', 'pin', 'zip', 'zipcode', 'postal_code',
        'tehsil', 'district',
    ];

    /**
     * Decides whether a raw DB value should be written as a numeric Excel
     * cell, or kept as text.
     *
     * Kept as text when:
     *  - the column name looks like an identifier (cnic, account_no, phone, ...)
     *    since these are never meant to be treated as quantities/arithmetic,
     *  - the value has a leading zero (phone numbers, zip codes, IDs like
     *    "0091...") which Excel would otherwise silently strip,
     *  - the value has more than 15 significant digits, since Excel only
     *    stores 15 digits of precision for numeric cells and will corrupt
     *    or round longer numbers (e.g. long account numbers).
     *
     * @return array{0: bool, 1: bool} [isNumeric, isFloat]
     */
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

        // Leading zero (but not "0" itself or "0.xxx") -> treat as text.
        if (preg_match('/^-?0[0-9]/', $str)) {
            return [false, false];
        }

        // More digits than Excel can represent precisely -> keep as text
        // so long CNICs / account numbers don't get silently rounded or
        // flipped into scientific notation.
        $digitsOnly = preg_replace('/[^0-9]/', '', $str);
        if (strlen($digitsOnly) > 15) {
            return [false, false];
        }

        $isFloat = strpos($str, '.') !== false;

        return [true, $isFloat];
    }

    /** Whether a column name looks like an identifier (vs. a real quantity). */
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

    /** Converts a 0-based column index to an Excel column letter (0 -> A, 1 -> B, ...). */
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

    /** Just for showing the user a readable version of the built query (not used for execution). */
    private function interpolateForDisplay(string $sql, array $bindings): string
    {
        foreach ($bindings as $b) {
            $sql = preg_replace('/\?/', "'" . addslashes($b) . "'", $sql, 1);
        }
        return $sql;
    }
}