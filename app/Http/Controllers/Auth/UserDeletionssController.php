<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserDeletionssController extends Controller
{
    private const AUTHORIZED_EMAIL = 'ahmaddpmis@gmail.com';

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

    public function index()
    {
        $this->abortIfUnauthorized();
        return view('Admin.user-deletion');
    }
    private function saveBackup(string $operation, string $tableName, array $rows): void
    {
        if (empty($rows)) return;
        $now = now();
        $user = Auth::user()->email;
        $inserts = [];
        foreach ($rows as $row) {
            $inserts[] = [
                'operation'   => $operation,                        // DELETE | UPDATE
                'table_name'  => $tableName,
                'record_id'   => $row->id ?? ($row->pwdpinfos_id ?? null),
                'backup_data' => json_encode($row),
                'operated_by' => $user,
                'created_at'  => $now,
            ];
        }
        // chunk in 200s to avoid huge inserts
        foreach (array_chunk($inserts, 5000) as $chunk) {
            DB::table('admin_operation_backups')->insert($chunk);
        }
    }
    public function executeDeleteUsers(Request $request)
        {
            $this->abortIfUnauthorized();

            $request->validate([
                'numbers'       => 'required|array|min:1|max:5000',
                'numbers.*'     => 'required|string|max:20',
                'filter_regn'   => 'nullable|in:0,1',
                'filter_regnum' => 'nullable|in:0,1',
                'filter_role'   => 'nullable|in:0,1',
            ]);

            $numbers   = array_values(array_unique($request->numbers));
            $ph        = implode(',', array_fill(0, count($numbers), '?'));
            $regnOn    = (bool)(int)$request->input('filter_regn',   1);
            $regnumOn  = (bool)(int)$request->input('filter_regnum', 1);
            $roleOn    = (bool)(int)$request->input('filter_role',   1);

            $joins = "
                LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
                LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN model_has_roles ON model_has_roles.model_id = users.id
                LEFT JOIN roles ON roles.id = model_has_roles.role_id
            ";

            $conditions  = [];
            if ($regnOn)   $conditions[] = "regn IS NULL";
            if ($regnumOn) $conditions[] = "regnum IS NULL";
            if ($roleOn)   $conditions[] = "roles.id = 15";

            $conditions[]  = "(users.cnic IN ({$ph}) OR users.crms IN ({$ph}))";
            $whereParams   = array_merge($numbers, $numbers);
            $where         = implode(" AND ", $conditions);

            $users = DB::select(
                "SELECT DISTINCT users.* FROM users {$joins} WHERE {$where}",
                $whereParams
            );

            if (empty($users))
                return response()->json(['message' => 'No users found.', 'deleted' => 0], 200);

            $ids  = array_column($users, 'id');
            $idph = implode(',', array_fill(0, count($ids), '?'));

            $rowCount = DB::transaction(function () use ($users, $ids, $idph) {
                $this->saveBackup('DELETE', 'users', $users);
                return DB::delete("DELETE FROM users WHERE id IN ({$idph})", $ids);
            });

            return response()->json(['message' => 'Users deleted.', 'deleted' => $rowCount], 200);
        }
    public function executeDeleteHcboptrans(Request $request)
    {
        $this->abortIfUnauthorized();

        $request->validate([
            'numbers'         => 'required|array|min:1|max:5000',
            'numbers.*'       => 'required|string|max:20',
            'response_filter' => 'nullable|in:0,1',
            'intflag_filter'  => 'nullable|in:0,1',
        ]);

        $numbers        = array_values(array_unique($request->numbers));
        $ph             = implode(',', array_fill(0, count($numbers), '?'));
        $responseFilter = (int) $request->input('response_filter', 1);
        $intflagFilter  = (int) $request->input('intflag_filter', 0);

        $conditions = [];
        if ($responseFilter) $conditions[] = "responseCode != 200";
        if ($intflagFilter)  $conditions[] = "int_flag IS NOT NULL";

        if (empty($conditions)) {
            return response()->json(['message' => 'Select at least one filter.'], 422);
        }

        $whereFilters = count($conditions) > 1
            ? "(" . implode(" OR ", $conditions) . ")"
            : $conditions[0];

        $whereClause = "{$whereFilters} AND hcboptrans_responses.pwdpinfos_id IN ({$ph})";
        $join = "LEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id";

        $rowCount = DB::transaction(function () use ($join, $whereClause, $numbers) {

            $toDelete = DB::select("
                SELECT hcboptrans_responses.*
                FROM hcboptrans_responses
                {$join}
                WHERE {$whereClause}
            ", $numbers);

            $this->saveBackup('DELETE', 'hcboptrans_responses', $toDelete);

            return DB::delete("
                DELETE hcboptrans_responses
                FROM hcboptrans_responses
                {$join}
                WHERE {$whereClause}
            ", $numbers);
        });

        return response()->json([
            'message' => 'hcboptrans_responses deleted Successfully.',
            'deleted' => $rowCount
        ], 200);
    }

    public function executeDeleteHcbopinquiry(Request $request)
    {
        $this->abortIfUnauthorized();

        $request->validate(['numbers' => 'required|array|min:1|max:5000', 'numbers.*' => 'required|string|max:20']);
        $numbers = array_values(array_unique($request->numbers));
        $ph = implode(',', array_fill(0, count($numbers), '?'));
        $rowCount = DB::transaction(function () use ($ph, $numbers) {
            $toDelete = DB::select("
                SELECT h1.* FROM hcbopinquiry_responses h1
                JOIN (
                    SELECT id FROM (
                        SELECT id, pwdpinfos_id,
                        ROW_NUMBER() OVER (PARTITION BY pwdpinfos_id ORDER BY created_at DESC) AS rn
                        FROM hcbopinquiry_responses
                    ) x WHERE x.rn = 1
                ) d ON h1.id = d.id
                WHERE h1.pwdpinfos_id IN ({$ph})
            ", $numbers);
            $this->saveBackup('DELETE', 'hcbopinquiry_responses', $toDelete);

            return DB::delete("
                DELETE h1 FROM hcbopinquiry_responses h1
                JOIN (
                    SELECT id FROM (
                        SELECT id, pwdpinfos_id,
                        ROW_NUMBER() OVER (PARTITION BY pwdpinfos_id ORDER BY created_at DESC) AS rn
                        FROM hcbopinquiry_responses 
                    ) x WHERE x.rn = 1
                ) d ON h1.id = d.id
                 And pwdpinfos_id IN ({$ph})
            ", $numbers);
        });

        return response()->json(['message' => 'hcbopinquiry_responses (latest) deleted Successfully.', 'deleted' => $rowCount], 200);
    }
    public function executeUpdateTopups(Request $request)
        {
            $this->abortIfUnauthorized();

            set_time_limit(600);

            $allowedColumns = [
                'pwdpinfos_id', 'registrations_id', 'soft_del', 'director_verification', 'verification_date',
                'transactions2', 'transactions3', 'transactions4',
                'transactions5', 'transactions6', 'transactions7', 'transactions8',
            ];

            $request->validate([
                'column'              => 'required|string',
                'rows'                => 'required|array|min:1|max:5000',
                'rows.*._key'  => 'required|string|max:20',  // ← _key
                'rows.*.value'        => 'nullable|string|max:200',
            ]);

            $col = $request->column;
            if (!in_array($col, $allowedColumns))
                return response()->json(['message' => "Invalid column: {$col}"], 422);

            $rows     = $request->rows;
            $ids      = array_column($rows, '_key');  // ← _key
            $ph       = implode(',', array_fill(0, count($ids), '?'));
            $cases    = '';
            $bindings = [];

            foreach ($rows as $row) {
                $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
                $bindings[]  = $row['_key'];   // ← _key
                $bindings[]  = $row['value'];
            }

            $rowCount = DB::transaction(function () use ($col, $cases, $bindings, $ph, $ids) {
                $before = DB::select("SELECT * FROM hcbop_topups WHERE pwdpinfos_id IN ({$ph})", $ids);
                $this->saveBackup('UPDATE', 'hcbop_topups', $before);

                array_push($bindings, ...$ids);

                return DB::update("
                    UPDATE hcbop_topups
                    SET `{$col}` = CASE{$cases} ELSE `{$col}` END
                    WHERE pwdpinfos_id IN ({$ph})
                ", $bindings);
            });

            return response()->json([
                'message' => "hcbop_topups.{$col} updated Successfully.",
                'updated' => $rowCount,
            ], 200);
        }
    public function executeUpdateFundTransactions(Request $request)
    {
        $this->abortIfUnauthorized();

        $request->validate([
            'numbers'        => 'required|array|min:1|max:5000',
            'numbers.*'      => 'required|string|max:20',
            'transaction_no' => 'required|string|max:50',
        ]);

        $numbers = array_values(array_unique($request->numbers));
        $ph = implode(',', array_fill(0, count($numbers), '?'));
        $rowCount = DB::transaction(function () use ($ph, $numbers, $request) {
            $before = DB::select("SELECT * FROM fund_transactions WHERE pwdpinfos_id IN ({$ph})", $numbers);
            $this->saveBackup('UPDATE', 'fund_transactions', $before);

            return DB::update("
                UPDATE fund_transactions
                SET transaction_no = ?
                WHERE pwdpinfos_id IN ({$ph})
            ", array_merge([$request->transaction_no], $numbers));
        });

        return response()->json(['message' => 'fund_transactions updated Successfully.', 'updated' => $rowCount], 200);
    }
   public function executeUpdateHcbopStats(Request $request)
{
    $this->abortIfUnauthorized();
    set_time_limit(600);

    $allowedColumns = ['pwdpinfos_id', 'cnic', 'inquiry', 'registration', 'topup'];

    $request->validate([
        'columns'        => 'required|array|min:1',
        'columns.*'      => 'required|string',
        'rows'           => 'required|array|min:1|max:5000',
        'rows.*._key'    => 'required|string|max:20',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
    $ids      = array_column($rows, '_key');  // ← WHERE clause key alag
    $ph       = implode(',', array_fill(0, count($ids), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
            $bindings[]  = $row['_key'];        // ← original key
            $bindings[]  = $row[$col] ?? null;  // ← new value
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM hcbop_stats WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'hcbop_stats', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update(
        "UPDATE hcbop_stats SET {$set} WHERE pwdpinfos_id IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'hcbop_stats (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}
public function executeUpdateHcbopRegistrations(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'   => 'required|array|min:1|max:5000',
        'numbers.*' => 'required|string|max:500',
    ]);

    $numbers = array_values(array_unique($request->numbers));
    $ph = implode(',', array_fill(0, count($numbers), '?'));
    $rowCount = DB::transaction(function () use ($ph, $numbers) {
        $before = DB::select("SELECT * FROM hcbop_registrations WHERE pwdpinfos_id IN ({$ph})", $numbers);
        $this->saveBackup('UPDATE', 'hcbop_registrations', $before);

        return DB::update("
            UPDATE hcbop_registrations r
            JOIN hc_accounts a ON r.pwdpinfos_id = a.pwdpinfos_id
            SET
                r.pwdpinfos_id          = a.pwdpinfos_id,
                r.cnic                 = a.cnic,
                r.phone                = a.phone,
                r.name                 = a.name,
                r.dob                  = a.dob,
                r.fatherorhusband_name = a.father_spouse_name,
                r.cnicissue_date       = a.cnic_issuedate,
                r.gender = CASE
                    WHEN a.gender = 'male'   THEN 'M'
                    WHEN a.gender = 'female' THEN 'F'
                    ELSE a.gender
                END
            WHERE r.pwdpinfos_id IN ({$ph})
        ", $numbers);
    });

    return response()->json(['message' => 'hcbop_registrations updated Successfully.', 'updated' => $rowCount], 200);
}

public function executeInsertHcAccounts(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows' => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'      => 'required|string|max:20',
        'rows.*.name'              => 'required|string|max:200',
        'rows.*.relationship'      => 'required|string|max:100',
        'rows.*.father_spouse_name'=> 'required|string|max:200',
        'rows.*.gender'            => 'required|string|max:10',
        'rows.*.cnic'              => 'required|string|max:20',
        'rows.*.dob'               => 'required|string|max:20',
        'rows.*.district'          => 'required|string|max:20',
        'rows.*.tehsil'            => 'required|string|max:20',
        'rows.*.address'           => 'required|string|max:500',
        'rows.*.cnic_issuedate'    => 'required|string|max:20',
        'rows.*.batch_no'          => 'required|string|max:50',
        'rows.*.beneficiary_status'=> 'required|string|max:50',
        'rows.*.phone'             => 'required|string|max:20',
        'rows.*.created_at'        => 'required|string|max:30',
        'rows.*.updated_at'        => 'required|string|max:30',
        // 'rows.*.remarks'           => 'required|string|max:500',
        // 'rows.*.updated_by'        => 'required|string|max:30',
    ]);

    $rows = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'));
    $bindings = [];
    foreach ($rows as $r) {
        array_push($bindings,
            $r['pwdpinfos_id'], $r['name'], $r['relationship'], $r['father_spouse_name'],
            $r['gender'], $r['cnic'], $r['dob'], $r['district'], $r['tehsil'],
            $r['address'], $r['cnic_issuedate'], $r['batch_no'], $r['beneficiary_status'],
            $r['phone'], $r['created_at'], $r['updated_at']
        );
    }
    $backupRows = array_map(function($r) { return (object) $r; }, $rows);
    $rowCount = DB::transaction(function () use ($backupRows, $placeholders, $bindings) {
        $this->saveBackup('INSERT', 'hc_accounts', $backupRows);

        return DB::affectingStatement("
            INSERT INTO hc_accounts
                (pwdpinfos_id, name, relationship, father_spouse_name, gender, cnic, dob,
                 district, tehsil, address, cnic_issuedate, batch_no, beneficiary_status,
                 phone, created_at, updated_at)
            VALUES {$placeholders}
        ", $bindings);
    });

    return response()->json(['message' => 'hc_accounts inserted Successfully.', 'inserted' => $rowCount], 200);
}
public function executeInsertHcbopRegistrations(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'   => 'required|array|min:1|max:5000',
        'numbers.*' => 'required|string|max:500',
    ]);

    $numbers = array_values(array_unique($request->numbers));
    $ph      = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {

        $before = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id IN ({$ph})", $numbers);
        $backupRows = array_map(function($r) { return (object)(array)$r; }, $before);
        $this->saveBackup('INSERT', 'hcbop_registrations', $backupRows);

        return DB::affectingStatement("
            INSERT INTO hcbop_registrations
                (pwdpinfos_id, cnic, phone, name, dob, fatherorhusband_name, cnicissue_date, gender,
                 nationality, placeofbirth, address, province, district, tehsil, eligible_date)
            SELECT
                a.pwdpinfos_id, a.cnic, a.phone, a.name, a.dob, a.father_spouse_name, a.cnic_issuedate,
                CASE WHEN LOWER(a.gender) = 'male'   THEN 'M'
                     WHEN LOWER(a.gender) = 'female' THEN 'F'
                     ELSE NULL END,
                'PK',
                bdistricts.name,
                CASE WHEN hc.school_name NOT LIKE 'SPED-%'
                     THEN CONCAT('SPED-', hc.school_name)
                     ELSE hc.school_name END,
                'Punjab',
                bdistricts.name,
                CASE WHEN btehsils.name = '18Hazari' THEN 'Athara Hazari'
                     ELSE btehsils.name END,
                CURDATE()
            FROM hc_accounts a
            LEFT JOIN bdistricts  ON bdistricts.id     = a.district
            LEFT JOIN btehsils    ON btehsils.id        = a.tehsil
            LEFT JOIN himmatcards ac ON ac.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN schools     hc ON hc.emis_code    = ac.emis_code
            WHERE a.pwdpinfos_id IN ({$ph})
        ", $numbers);
    });

    return response()->json([
        'message'  => 'hcbop_registrations inserted successfully.',
        'inserted' => $rowCount,
    ], 200);
}
public function executeDeleteHcbopResponses(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'           => 'nullable|array|max:5000',
        'numbers.*'         => 'nullable|string|max:20',
        'sed'               => 'nullable|integer',
        'account_filter'    => 'nullable|boolean',
        'no_account_filter' => 'nullable|boolean',
        'msg_filter'        => 'nullable|boolean',
    ]);

    $numbers   = array_values(array_unique($request->numbers ?? []));
    $msgOn   = (bool)(int)($request->input('msg_filter',        0));
    $sedOn     = $request->filled('sed');
    $accOn   = (bool)(int)($request->input('account_filter',    0));
    $noAccOn = (bool)(int)($request->input('no_account_filter', 0));

    // ✅ sirf msgFilter on ho to nums optional, warna required
    $onlyMsgMode = $msgOn && !$sedOn && !$accOn && !$noAccOn;
    if (empty($numbers) && !$onlyMsgMode) {
        return response()->json([
            'message' => 'pwdpinfos_id required hai — sirf responseMessage filter on hone par optional hota hai.'
        ], 422);
    }

    $params = [];
    $where  = "";

    if ($sedOn) {
        $where   .= "pwdpinfos_id IN (SELECT pwdpinfos_id FROM himmatcards WHERE sed = ?)";
        $params[] = $request->sed;
    }
    if ($accOn) {
        $where .= ($where ? " AND " : "") .
            "pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE account_no IS NOT NULL)";
    }
    if ($noAccOn) {
        $where .= ($where ? " AND " : "") .
            "pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE account_no IS NULL)";
    }
    if ($msgOn) {
        $where .= ($where ? " AND " : "") . "responseMessage IN (
            'Account can not be opened at this time. Please retry.',
            'General Processing Error',
            'transaction id already exist',
            'Verification Service is down',
            'Service down. Please try again later!',
            'ing=%UTF-8%?><S:Envelope xmlns:S=\"http://schemas.xmlsoap.org/soap/envelope/\"><S:Header><work:WorkContext xmlns:work=\"http://oracle.com/weblogic/soap/workarea/\">rO0ABXejABJ3ZWJsb2dpYy5hcHAuR1dFSkIAAADWAAAAI3dlYmxvZ2ljLndvcmthcmVhLlN0cmluZ1dvcmtDb250ZXh0AAg',
            'verification limit for current citizen number has been exhausted',
            'NO ACCOUNT FOUND'
        )";
    }

    // ✅ nums sirf tab add karo jab ho
    if (!empty($numbers)) {
        $ph     = implode(',', array_fill(0, count($numbers), '?'));
        $where .= ($where ? " AND " : "") . "pwdpinfos_id IN ({$ph})";
        array_push($params, ...$numbers);
    }

    $where .= ($where ? " AND " : "") . "responseCode != 200";

    $toDelete = DB::select("SELECT * FROM hcbop_responses WHERE {$where}", $params);
    $this->saveBackup('DELETE', 'hcbop_responses', $toDelete);

    $rowCount = DB::delete("DELETE FROM hcbop_responses WHERE {$where}", $params);

    return response()->json([
        'message' => 'hcbop_responses deleted Successfully.',
        'deleted' => $rowCount,
    ], 200);
}

public function executeInsertHimmatcards(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                  => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'   => 'required|string|max:20',
        'rows.*.district'       => 'required|string|max:20',
        'rows.*.tehsil'         => 'required|string|max:20',
        'rows.*.board'          => 'nullable|string|max:100',
        'rows.*.fittowork'      => 'nullable|string|max:50',
        'rows.*.pmt_score'      => 'nullable|string|max:20',
        'rows.*.sed'            => 'nullable|string|max:100',
        'rows.*.school'         => 'nullable|string|max:200',
        'rows.*.assigned_to'    => 'nullable|string|max:100',
        'rows.*.assign_date'    => 'nullable|string|max:30',
        'rows.*.batch_no'       => 'nullable|string|max:50',
        'rows.*.verified'       => 'nullable|string|max:50',
        'rows.*.verified_date'  => 'nullable|string|max:30',
        'rows.*.created_at'     => 'required|string|max:30',
        'rows.*.updated_at'     => 'required|string|max:30',
        'rows.*.emis_code'      => 'nullable|string|max:50',
    ]);

    $rows = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'));
    $bindings = [];
    foreach ($rows as $r) {
        array_push($bindings,
            $r['pwdpinfos_id'], $r['district'], $r['tehsil'], $r['board'] ?? null,
            $r['fittowork'] ?? null, $r['pmt_score'] ?? null, $r['sed'] ?? null,
            $r['school'] ?? null, $r['assigned_to'] ?? null, $r['assign_date'] ?? null,
            $r['batch_no'] ?? null, $r['verified'] ?? null, $r['verified_date'] ?? null,
            $r['created_at'], $r['updated_at'], $r['emis_code'] ?? null
        );
    }
    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'himmatcards', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO himmatcards
            (pwdpinfos_id, district, tehsil, board, fittowork, pmt_score, sed,
             school, assigned_to, assign_date, batch_no, verified, verified_date,
             created_at, updated_at, emis_code)
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'himmatcards inserted Successfully.', 'inserted' => $rowCount], 200);
}

public function executeInsertHcVerifier(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                       => 'required|array|min:1|max:5000',
        'rows.*.verifier_id'         => 'required|string|max:20',
        'rows.*.pwdpinfos_id'        => 'required|string|max:20',
        'rows.*.himmat_id'           => 'nullable|string|max:20',
        'rows.*.district'            => 'nullable|string|max:20',
        'rows.*.tehsil'              => 'nullable|string|max:20',
        'rows.*.board'               => 'nullable|string|max:100',
        'rows.*.picture'             => 'nullable|string|max:500',
        'rows.*.verification_status' => 'nullable|string|max:50',
        'rows.*.verified_date'       => 'nullable|string|max:30',
        'rows.*.status_remarks'      => 'nullable|string|max:500',
        'rows.*.employment_status'   => 'nullable|string|max:50',
        'rows.*.designation'         => 'nullable|string|max:100',
        'rows.*.govt_employe'        => 'nullable|string|max:5',
        'rows.*.longitude'           => 'nullable|string|max:30',
        'rows.*.latitude'            => 'nullable|string|max:30',
        'rows.*.beneficiary_info'    => 'nullable|string|max:1000',
        'rows.*.cnic_issuedate'      => 'nullable|string|max:20',
        'rows.*.assistive_device'    => 'nullable|string|max:200',
        'rows.*.duplicate_value'     => 'nullable|string|max:10',
        'rows.*.created_at'          => 'required|string|max:30',
        'rows.*.updated_at'          => 'required|string|max:30',
    ]);

    $cols = ['verifier_id','pwdpinfos_id','himmat_id','district','tehsil','board','picture',
             'verification_status','verified_date','status_remarks','employment_status',
             'designation','govt_employe','longitude','latitude','beneficiary_info',
             'cnic_issuedate','assistive_device','duplicate_value','created_at','updated_at'];

    $rows = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(' . implode(',', array_fill(0, 21, '?')) . ')'));
    $bindings = [];
    foreach ($rows as $r) {
        foreach ($cols as $col) {
            $bindings[] = $r[$col] ?? null;
        }
    }
    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'hc_verifier', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO hc_verifier (" . implode(', ', $cols) . ")
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'hc_verifier inserted Successfully.', 'inserted' => $rowCount], 200);
}

public function executeInsertGuardians(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'   => 'required|array|min:1|max:5000',
        'numbers.*' => 'required|string|max:500',
    ]);

    $numbers = array_values(array_unique($request->numbers));
    $ph = implode(',', array_fill(0, count($numbers), '?'));

    $before = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id IN ({$ph})", $numbers);
    $this->saveBackup('INSERT', 'guardians', $before);

    $rowCount = DB::affectingStatement("
        INSERT INTO guardians
            (pwdpinfos_id, cnic, firstname, lastname, gender, phoneno, relation,
             cnic_issuedate, father_spouse_name, dob, district, tehsil, address, created_at, updated_at)
        SELECT
            ha.pwdpinfos_id, ha.cnic,
            SUBSTRING_INDEX(ha.name, ' ', 1) AS firstname,
            CASE WHEN ha.name LIKE '% %'
                THEN TRIM(SUBSTRING(ha.name, LENGTH(SUBSTRING_INDEX(ha.name, ' ', 1)) + 1))
                ELSE '' END AS lastname,
            ha.gender, ha.phone, ha.relationship,
            ha.cnic_issuedate, ha.father_spouse_name, ha.dob,
            ha.district, ha.tehsil, ha.address,
            ha.created_at, ha.updated_at
        FROM hc_accounts ha
        WHERE ha.pwdpinfos_id IN ({$ph})
    ", $numbers);

    return response()->json(['message' => 'guardians inserted Successfully.', 'inserted' => $rowCount], 200);
}
public function executeUpdateHcAccounts(Request $request)
{
    $this->abortIfUnauthorized();

    set_time_limit(600);

    $allowedColumns = [
        'pwdpinfos_id', 'registrations_id', 'name', 'relationship', 'father_spouse_name', 'gender',
        'cnic', 'dob', 'district', 'tehsil', 'address', 'cnic_issuedate', 'directorverification',
        'segment_id', 'segment_name', 'batch_no', 'beneficiary_status', 'account_no',
        'account_status', 'cardstatus', 'adate', 'retrieval_ref_no', 'phone', 'data_ex_check',
        'apicheck', 'soft_del', 'trans_issues', 'trans_send', 'guardian_update', 'created_at',
        'updated_at', 'card_no', 'bvs', 'remarks', 'bvs_status', 'updated_bvs_status', 'int_flag',
        'campofficer_id', 'camp_date', 'camp_photo', 'cash_from', 'updated_by', 'pending_acc',
        'is_invalid',
    ];

    $request->validate([
        'columns'      => 'required|array|min:1',
        'columns.*'    => 'required|string',
        'cnic_mode'    => 'nullable|boolean',
        'rows'         => 'required|array|min:1|max:5000',
        'rows.*._key'  => 'required|string|max:30',   // ← added
        'sed'          => 'nullable|integer',
        'null_account' => 'nullable|boolean',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
    $cnicMode = $request->boolean('cnic_mode');
    $keyField = $cnicMode ? 'cnic' : 'pwdpinfos_id';
    $keys     = array_column($rows, '_key');          // ← was $keyField
    $keyPh    = implode(',', array_fill(0, count($keys), '?'));

    /* ── Build SET CASE WHEN ── */
    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN `{$keyField}` = ? THEN ?";
            $bindings[]  = $row['_key'] ?? null;      // ← was $row[$keyField]
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    /* ── Build WHERE ── */
    $whereParts  = [];
    $whereParams = [];
    if ($request->filled('sed')) {
        $whereParts[]  = "pwdpinfos_id IN (SELECT pwdpinfos_id FROM himmatcards WHERE sed = ?)";
        $whereParams[] = $request->sed;
    }
    if ($request->boolean('null_account')) {
        $whereParts[] = "account_no IS NULL";
    }
    $whereParts[]  = "`{$keyField}` IN ({$keyPh})";
    array_push($whereParams, ...$keys);

    $where = implode(" AND ", $whereParts);

    /* ── Backup ── */
    $before = DB::select("SELECT * FROM hc_accounts WHERE {$where}", $whereParams);
    $this->saveBackup('UPDATE', 'hc_accounts', $before);

    /* ── Execute ── */
    $rowCount = DB::update(
        "UPDATE hc_accounts SET {$set} WHERE {$where}",
        array_merge($bindings, $whereParams)
    );

    return response()->json([
        'message' => "hc_accounts ({$keyField} mode) updated Successfully.",
        'updated' => $rowCount,
    ], 200);
}
public function executeUpdateHcVerifier(Request $request)
{
    $this->abortIfUnauthorized();

    set_time_limit(600);
    DB::disableQueryLog();

    $allowedColumns = [
        'pwdpinfos_id', 'verifier_id', 'himmat_id', 'district', 'tehsil', 'board', 'picture',
        'verification_status', 'verified_date', 'status_remarks', 'employment_status',
        'designation', 'govt_employe', 'longitude', 'latitude', 'beneficiary_info',
        'cnic_issuedate', 'assistive_device', 'duplicate_value',
    ];

    $request->validate([
        'columns'     => 'required|array|min:1',
        'columns.*'   => 'required|string',
        'rows'        => 'required|array|min:1|max:5000',
        'rows.*._key' => 'required|string|max:30',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
    $ids      = array_column($rows, '_key');           // ← was 'pwdpinfos_id'
    $ph       = implode(',', array_fill(0, count($ids), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
            $bindings[]  = $row['_key'] ?? null;        // ← was $row['pwdpinfos_id']
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM hc_verifier WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'hc_verifier', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update(
        "UPDATE hc_verifier SET {$set} WHERE pwdpinfos_id IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'hc_verifier (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}
public function executeUpdateHcbopResponsesMulti(Request $request)
{
    $this->abortIfUnauthorized();

    set_time_limit(600);
    DB::disableQueryLog();

    $allowedColumns = [
        'pwdpinfos_id', 'responseCode', 'responseMessage', 'retrieval_Reference_Number',
         'created_at', 'updated_at',
    ];

    $request->validate([
        'columns'              => 'required|array|min:1',
        'columns.*'            => 'required|string',
        'rows'                 => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'  => 'required|string|max:20',
    ]);

    // Whitelist check
    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
    $ids      = array_column($rows, 'pwdpinfos_id');
    $ph       = implode(',', array_fill(0, count($ids), '?'));

    // Build CASE WHEN per column
    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
            $bindings[]  = $row['pwdpinfos_id'];
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    // Backup before update
    $before = DB::select("SELECT * FROM hcbop_responses WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'hcbop_responses', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update(
        "UPDATE hcbop_responses SET {$set} WHERE pwdpinfos_id IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'hcbop_responses (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}
public function executeUpdateHcbopRegistrationsCase(Request $request)
{
    $this->abortIfUnauthorized();

    set_time_limit(600);
    DB::disableQueryLog();

    $allowedColumns = [
        'pwdpinfos_id', 'cnic', 'phone', 'name', 'dob', 'fatherorhusband_name', 'cnicissue_date',
        'gender', 'placeofbirth', 'address', 'district', 'tehsil', 'eligible_date',
        'soft_del', 'softdel_reason', 'block_bop', 'block_reason',
        'update_bop', 'special_hc', 'temp_block', 'block_unblock',
    ];

    $request->validate([
        'column'              => 'required|string',
        'rows'                => 'required|array|min:1|max:5000',
        'rows.*._key'  => 'required|string|max:20',  // ← _key
        'rows.*.value'        => 'nullable|string|max:500',
    ]);

    $col = $request->column;
    if (!in_array($col, $allowedColumns))
        return response()->json(['message' => "Invalid column: {$col}"], 422);

    $rows     = $request->rows;
    $ids      = array_column($rows, '_key');  // ← _key
    $ph       = implode(',', array_fill(0, count($ids), '?'));
    $cases    = '';
    $bindings = [];

    foreach ($rows as $row) {
        $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
        $bindings[]  = $row['_key'];   // ← _key
        $bindings[]  = $row['value'];
    }

    $before = DB::select("SELECT * FROM hcbop_registrations WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'hcbop_registrations', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update("
        UPDATE hcbop_registrations
        SET `{$col}` = CASE{$cases} ELSE `{$col}` END
        WHERE pwdpinfos_id IN ({$ph})
    ", $bindings);

    return response()->json(['message' => "hcbop_registrations.{$col} updated Successfully.", 'updated' => $rowCount], 200);
}
public function executeDeleteHcbopRegistrations(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'         => 'required|array|min:1|max:5000',
        'numbers.*'       => 'required|string|max:20',
        'sed'             => 'nullable|integer',
        'account_filter'  => 'nullable|boolean',
        'response_filter' => 'nullable|boolean',
    ]);

    $numbers  = array_values(array_unique($request->numbers));
    $ph       = implode(',', array_fill(0, count($numbers), '?'));
    $params   = [];
    $where    = "";

    if ($request->filled('sed')) {
        $where   .= "pwdpinfos_id IN (SELECT pwdpinfos_id FROM himmatcards WHERE sed = ?)";
        $params[] = $request->sed;
    }

   if ((bool)(int)($request->input('account_filter',  0))) {
        $where .= ($where ? " AND " : "")
                . "pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE account_no IS NOT NULL)";
    }

    if ((bool)(int)($request->input('response_filter',  0))) {
        $where .= ($where ? " AND " : "")
                . "pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_responses WHERE responseCode != 200)";
    }

    $where .= ($where ? " AND " : "") . "pwdpinfos_id IN ({$ph})";
    array_push($params, ...$numbers);

    // Backup before delete
    $toDelete = DB::select("SELECT * FROM hcbop_registrations WHERE {$where}", $params);
    $this->saveBackup('DELETE', 'hcbop_registrations', $toDelete);

    $rowCount = DB::delete("DELETE FROM hcbop_registrations WHERE {$where}", $params);

    return response()->json([
        'message' => 'hcbop_registrations deleted Successfully.',
        'deleted' => $rowCount,
    ], 200);
}
public function executeInsertHcbopTempblock(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'               => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'=> 'required|string|max:20',
        'rows.*.account_no'  => 'required|string|max:30',
    ]);

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?)'));
    $bindings     = [];
    foreach ($rows as $r) {
        $bindings[] = $r['pwdpinfos_id'];
        $bindings[] = $r['account_no'];
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'hcbop_tempblock', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO hcbop_tempblock (pwdpinfos_id, account_no)
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'hcbop_tempblock inserted Successfully.', 'inserted' => $rowCount], 200);
}
public function executeDeleteHimmatcards(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate(['numbers' => 'required|array|min:1|max:5000', 'numbers.*' => 'required|string|max:20']);
    $numbers = array_values(array_unique($request->numbers));
    $ph = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {
        $toDelete = DB::select("SELECT * FROM himmatcards WHERE pwdpinfos_id IN ({$ph})", $numbers);
        $this->saveBackup('DELETE', 'himmatcards', $toDelete);
        return DB::delete("DELETE FROM himmatcards WHERE pwdpinfos_id IN ({$ph})", $numbers);
    });

    return response()->json(['message' => 'himmatcards deleted Successfully.', 'deleted' => $rowCount], 200);
}

public function executeDeleteHcVerifier(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate(['numbers' => 'required|array|min:1|max:5000', 'numbers.*' => 'required|string|max:20']);
    $numbers = array_values(array_unique($request->numbers));
    $ph = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {
        $toDelete = DB::select("SELECT * FROM hc_verifier WHERE pwdpinfos_id IN ({$ph})", $numbers);
        $this->saveBackup('DELETE', 'hc_verifier', $toDelete);
        return DB::delete("DELETE FROM hc_verifier WHERE pwdpinfos_id IN ({$ph})", $numbers);
    });

    return response()->json(['message' => 'hc_verifier deleted Successfully.', 'deleted' => $rowCount], 200);
}

public function executeDeleteGuardians(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate(['numbers' => 'required|array|min:1|max:5000', 'numbers.*' => 'required|string|max:20']);
    $numbers = array_values(array_unique($request->numbers));
    $ph = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {
        $toDelete = DB::select("SELECT * FROM guardians WHERE pwdpinfos_id IN ({$ph})", $numbers);
        $this->saveBackup('DELETE', 'guardians', $toDelete);
        return DB::delete("DELETE FROM guardians WHERE pwdpinfos_id IN ({$ph})", $numbers);
    });

    return response()->json(['message' => 'guardians deleted Successfully.', 'deleted' => $rowCount], 200);
}

public function executeDeleteHcAccounts(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate(['numbers' => 'required|array|min:1|max:5000', 'numbers.*' => 'required|string|max:20']);
    $numbers = array_values(array_unique($request->numbers));
    $ph = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {
        $toDelete = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id IN ({$ph})", $numbers);
        $this->saveBackup('DELETE', 'hc_accounts', $toDelete);
        return DB::delete("DELETE FROM hc_accounts WHERE pwdpinfos_id IN ({$ph})", $numbers);
    });

    return response()->json(['message' => 'hc_accounts deleted Successfully.', 'deleted' => $rowCount], 200);
}

public function executeInsertHcbopTopups(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                       => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'        => 'required|string|max:20',
        'rows.*.registrations_id'    => 'required|string|max:20',
        'rows.*.director_verification' => 'required|string|max:5',
        'rows.*.verification_date'   => 'required|string|max:30',
    ]);

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?,?)'));
    $bindings     = [];
    foreach ($rows as $r) {
        $bindings[] = $r['pwdpinfos_id'];
        $bindings[] = $r['registrations_id'];
        $bindings[] = $r['director_verification'];
        $bindings[] = $r['verification_date'];
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'hcbop_topups', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO hcbop_topups (pwdpinfos_id, registrations_id, director_verification, verification_date)
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'hcbop_topups inserted Successfully.', 'inserted' => $rowCount], 200);
}
public function executeUpdateAssessmentreports(Request $request)
{
    $this->abortIfUnauthorized();

    set_time_limit(600);

    $allowedColumns = [
        'pwdpinfos_id', 'swofficer', 'swofficerverified', 'reasonswofficer', 'swofficerdate',
    ];

    $request->validate([
        'columns'              => 'required|array|min:1',
        'columns.*'            => 'required|string',
        'rows'                 => 'required|array|min:1|max:5000',
        'rows.*._key'    => 'required|string|max:20',  // ← _key
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
   $ids      = array_column($rows, '_key');  // ← _key
    $ph       = implode(',', array_fill(0, count($ids), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
            $bindings[]  = $row['_key']; 
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM assessmentreports WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'assessmentreports', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update(
        "UPDATE assessmentreports SET {$set} WHERE pwdpinfos_id IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'assessmentreports (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}

public function executeDeleteSpOlddata(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'    => 'required|array|min:1|max:5000',
        'numbers.*'  => 'required|string|max:20',
    ]);

    $numbers = array_values(array_unique($request->numbers));
    $ph      = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {
        $toDelete = DB::select(
            "SELECT * FROM sp_olddata WHERE cnic IN ({$ph}) OR crms IN ({$ph})",
            array_merge($numbers, $numbers)
        );
        $this->saveBackup('DELETE', 'sp_olddata', $toDelete);

        return DB::delete(
            "DELETE FROM sp_olddata WHERE cnic IN ({$ph}) OR crms IN ({$ph})",
            array_merge($numbers, $numbers)
        );
    });

    return response()->json(['message' => 'sp_olddata deleted Successfully.', 'deleted' => $rowCount], 200);
}
public function executeUpdateHimmatcards(Request $request)
{
    $this->abortIfUnauthorized();

    set_time_limit(600);

    $allowedColumns = [
        'pwdpinfos_id', 'district', 'tehsil', 'board', 'fittowork', 'pmt_score', 'sed',
        'school', 'special_case', 'assigned_to', 'assign_date', 'batch_no',
        'verified', 'verified_date', 'soft_del', 'soft_del_reason',
        'migfrom_district', 'migrated_date', 'emis_code',
    ];

    $request->validate([
        'columns'              => 'required|array|min:1',
        'columns.*'            => 'required|string',
        'rows'                 => 'required|array|min:1|max:5000',
        'rows.*._key'    => 'required|string|max:20',  // ← _key
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
   $ids      = array_column($rows, '_key');  // ← _key
    $ph       = implode(',', array_fill(0, count($ids), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
            $bindings[]  = $row['_key']; 
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM himmatcards WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'himmatcards', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update(
        "UPDATE himmatcards SET {$set} WHERE pwdpinfos_id IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'himmatcards (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}
public function executeUpdateHcboptransResponses(Request $request)
{
    $this->abortIfUnauthorized();

    set_time_limit(600);

    $allowedColumns = [
        'pwdpinfos_id', 'responseCode', 'responseMessage', 'retrieval_Reference_Number',
        'created_at', 'updated_at',
    ];

    $keyMode = in_array($request->input('key_mode'), ['pwdpinfos_id', 'id'])
        ? $request->input('key_mode')
        : 'pwdpinfos_id';

    $keyField = $keyMode === 'id' ? 'id' : 'pwdpinfos_id';

    $request->validate([
        'columns'              => 'required|array|min:1',
        'columns.*'            => 'required|string',
        'rows'                 => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'  => 'required_if:key_mode,pwdpinfos_id|nullable|string|max:20',
        'rows.*.id'            => 'required_if:key_mode,id|nullable|string|max:20',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns = $request->columns;
    $rows    = $request->rows;
    $keys    = array_column($rows, $keyField);
    $ph      = implode(',', array_fill(0, count($keys), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN `{$keyField}` = ? THEN ?";
            $bindings[]  = $row[$keyField];
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM hcboptrans_responses WHERE `{$keyField}` IN ({$ph})", $keys);
    $this->saveBackup('UPDATE', 'hcboptrans_responses', $before);

    array_push($bindings, ...$keys);

    $rowCount = DB::update(
        "UPDATE hcboptrans_responses SET {$set} WHERE `{$keyField}` IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'hcboptrans_responses (' . implode(', ', $columns) . ') updated successfully. Key: ' . $keyField,
        'updated' => $rowCount,
    ], 200);
}

public function executeInsertHcboptransResponses(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                              => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'               => 'required|string|max:20',
        'rows.*.cnic'                       => 'required|string|max:20',
        'rows.*.responseCode'               => 'required|string|max:10',
        'rows.*.responseMessage'            => 'nullable|string|max:1000',
        'rows.*.retrieval_Reference_Number' => 'nullable|string|max:100',
        'rows.*.created_at'                 => 'required|string|max:30',
        'rows.*.updated_at'                 => 'required|string|max:30',
    ]);

    $cols = ['pwdpinfos_id','cnic','responseCode','responseMessage','retrieval_Reference_Number','created_at','updated_at'];

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(' . implode(',', array_fill(0, 7, '?')) . ')'));
    $bindings     = [];

    foreach ($rows as $r) {
        foreach ($cols as $col) {
            $bindings[] = $r[$col] ?? null;
        }
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'hcboptrans_responses', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO hcboptrans_responses (" . implode(', ', $cols) . ")
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'hcboptrans_responses inserted Successfully.', 'inserted' => $rowCount], 200);
}

public function executeInsertHcbopinquiryResponses(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                              => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'               => 'required|string|max:20',
        'rows.*.cnic'                       => 'required|string|max:20',
        'rows.*.account_no'                 => 'nullable|string|max:30',
        'rows.*.responseCode'               => 'required|string|max:10',
        'rows.*.responseMessage'            => 'nullable|string|max:1000',
        'rows.*.retrieval_Reference_Number' => 'nullable|string|max:100',
        'rows.*.created_at'                 => 'required|string|max:30',
        'rows.*.updated_at'                 => 'required|string|max:30',
    ]);

    $cols = ['pwdpinfos_id','cnic','account_no','responseCode','responseMessage','retrieval_Reference_Number','created_at','updated_at'];

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(' . implode(',', array_fill(0, 8, '?')) . ')'));
    $bindings     = [];

    foreach ($rows as $r) {
        foreach ($cols as $col) {
            $bindings[] = $r[$col] ?? null;
        }
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'hcbopinquiry_responses', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO hcbopinquiry_responses (" . implode(', ', $cols) . ")
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'hcbopinquiry_responses inserted Successfully.', 'inserted' => $rowCount], 200);
}
    public function executeUpdatePwdpinfos(Request $request)
    {
        $this->abortIfUnauthorized();
        set_time_limit(600);

        $allowedColumns = [
           'user_id', 'firstname', 'lastname', 'relationship', 'father_spouse_name',
            'gender', 'cnic', 'cnicIssuanceDate', 'agegroup', 'dob', 'qualification',
            'maritalstatus', 'depfamily', 'religion', 'typeofd', 'causeofd',
            'causeofdreason', 'paddress', 'ppaddress', 'nationality', 'province',
            'district', 'tehsil', 'phone', 'regdate', 'vehicle', 'vehicle_id',
            'vehicledocstatus', 'disabilitycnic', 'aboutcnic', 'appdata', 'source',
            'pmtscore', 'pmtcheck',
        ];

        $allowedKeyModes = ['cnic', 'id', 'user_id'];

        $request->validate([
            'columns'    => 'required|array|min:1',
            'columns.*'  => 'required|string',
            'key_mode'   => 'nullable|in:cnic,id,user_id',
            'rows'       => 'required|array|min:1|max:5000',
            'rows.*.key' => 'required|string|max:30',
        ]);

        foreach ($request->columns as $col) {
            if (!in_array($col, $allowedColumns))
                return response()->json(['message' => "Invalid column: {$col}"], 422);
        }

        $keyMode  = $request->input('key_mode', 'cnic');
        $keyCol   = match($keyMode) {
            'id'      => 'id',
            'user_id' => 'user_id',
            default   => 'cnic',
        };

        $columns  = $request->columns;
        $rows     = $request->rows;
        $keys     = array_column($rows, 'key');
        $ph       = implode(',', array_fill(0, count($keys), '?'));

        $setClauses = [];
        $bindings   = [];

        foreach ($columns as $col) {
            $cases = '';
            foreach ($rows as $row) {
                $cases      .= " WHEN `{$keyCol}` = ? THEN ?";
                $bindings[]  = $row['key'];
                $bindings[]  = $row[$col] ?? null;
            }
            $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
        }

        $set = implode(', ', $setClauses);

        $before = DB::select("SELECT * FROM pwdpinfos WHERE `{$keyCol}` IN ({$ph})", $keys);
        $this->saveBackup('UPDATE', 'pwdpinfos', $before);

        array_push($bindings, ...$keys);

        $rowCount = DB::update(
            "UPDATE pwdpinfos SET {$set} WHERE `{$keyCol}` IN ({$ph})",
            $bindings
        );

        return response()->json([
            'message' => "pwdpinfos ({$keyCol} mode — " . implode(', ', $columns) . ') updated Successfully.',
            'updated' => $rowCount,
        ], 200);
    }
 
    // ── TAB 33 — UPDATE assessmentreports FULL columns (pwdpinfos_id key) ──
    public function executeUpdateAssessmentreportsFull(Request $request)
    {
        $this->abortIfUnauthorized();
        set_time_limit(600);
 
        $allowedColumns = [
            'pwdpinfos_id', 'aprovince', 'adistrict', 'aboard', 'adate', 'expdate', 'regnum',
            'regb', 'regn', 'regdep', 'regdepremarks', 'fittowork', 'fitjob',
            'prosthesis', 'dtraining', 'equipment', 'mtreatment', 'cmdhq',
            'cmdhqverified', 'reasoncmdhq', 'cmdhqdate', 'vocationalm',
            'vocationalmverified', 'reasonvocationalm', 'vocationalmdate',
            'technicalm', 'technicalmverified', 'reasontechnicalm', 'technicalmdate',
            'swofficer', 'swofficerverified', 'reasonswofficer', 'swofficerdate',
            'pmtscore', 'appdata', 'updatestatus', 'backtomsoremarks',
            'created_at', 'updated_at', 'pcrdp_flag',
        ];
 
        $request->validate([
            'columns'              => 'required|array|min:1',
            'columns.*'            => 'required|string',
            'rows'                 => 'required|array|min:1|max:5000',
            'rows.*.pwdpinfos_id'  => 'required|string|max:20',
        ]);
 
        foreach ($request->columns as $col) {
            if (!in_array($col, $allowedColumns))
                return response()->json(['message' => "Invalid column: {$col}"], 422);
        }
 
        $columns  = $request->columns;
        $rows     = $request->rows;
        $ids      = array_column($rows, 'pwdpinfos_id');
        $ph       = implode(',', array_fill(0, count($ids), '?'));
 
        $setClauses = [];
        $bindings   = [];
 
        foreach ($columns as $col) {
            $cases = '';
            foreach ($rows as $row) {
                $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
                $bindings[]  = $row['pwdpinfos_id'];
                $bindings[]  = $row[$col] ?? null;
            }
            $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
        }
 
        $set = implode(', ', $setClauses);
 
        $before = DB::select("SELECT * FROM assessmentreports WHERE pwdpinfos_id IN ({$ph})", $ids);
        $this->saveBackup('UPDATE', 'assessmentreports', $before);
 
        array_push($bindings, ...$ids);
 
        $rowCount = DB::update(
            "UPDATE assessmentreports SET {$set} WHERE pwdpinfos_id IN ({$ph})",
            $bindings
        );
 
        return response()->json([
            'message' => 'assessmentreports (' . implode(', ', $columns) . ') updated Successfully.',
            'updated' => $rowCount,
        ], 200);
    }
 
    // ── TAB 34 — UPDATE docforms (pwdpinfos_id key, multi-column CASE WHEN) ──
    public function executeUpdateDocforms(Request $request)
    {
        $this->abortIfUnauthorized();
        set_time_limit(600);
 
        $allowedColumns = [
            'pwdpinfos_id', 'docprofile_id', 'boardnum', 'board_id', 'pac_id', 'boarddate',
            'docfname', 'doclname', 'edit_vendordn', 'pmdc', 'docdate',
            'natureofd', 'typeofd', 'causeofd', 'causeofdreason', 'pactyperemarks',
            'suggestcause', 'remarks', 'pacremarks', 'pac_approval', 'attachment',
            'prosthisis', 'mequip', 'mtreat', 'nsreason', 'reportimage',
            'reportfile', 'reportfile2', 'appdata', 'created_at', 'updated_at',
        ];
 
        $request->validate([
            'columns'              => 'required|array|min:1',
            'columns.*'            => 'required|string',
            'rows'                 => 'required|array|min:1|max:5000',
            'rows.*.pwdpinfos_id'  => 'required|string|max:20',
        ]);
 
        foreach ($request->columns as $col) {
            if (!in_array($col, $allowedColumns))
                return response()->json(['message' => "Invalid column: {$col}"], 422);
        }
 
        $columns  = $request->columns;
        $rows     = $request->rows;
        $ids      = array_column($rows, 'pwdpinfos_id');
        $ph       = implode(',', array_fill(0, count($ids), '?'));
 
        $setClauses = [];
        $bindings   = [];
 
        foreach ($columns as $col) {
            $cases = '';
            foreach ($rows as $row) {
                $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
                $bindings[]  = $row['pwdpinfos_id'];
                $bindings[]  = $row[$col] ?? null;
            }
            $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
        }
 
        $set = implode(', ', $setClauses);
 
        $before = DB::select("SELECT * FROM docforms WHERE pwdpinfos_id IN ({$ph})", $ids);
        $this->saveBackup('UPDATE', 'docforms', $before);
 
        array_push($bindings, ...$ids);
 
        $rowCount = DB::update(
            "UPDATE docforms SET {$set} WHERE pwdpinfos_id IN ({$ph})",
            $bindings
        );
 
        return response()->json([
            'message' => 'docforms (' . implode(', ', $columns) . ') updated Successfully.',
            'updated' => $rowCount,
        ], 200);
    }
 
    // ── TAB 35 — UPDATE appointments (pwdpinfos_id key, multi-column CASE WHEN) ──
    public function executeUpdateAppointments(Request $request)
    {
        $this->abortIfUnauthorized();
        set_time_limit(600);
 
        $allowedColumns = [
            'pwdpinfos_id', 'aprovince', 'adistrict', 'aboard', 'adate', 'ddate',
            'appdata', 'source', 'created_at', 'updated_at',
        ];
 
        $request->validate([
            'columns'              => 'required|array|min:1',
            'columns.*'            => 'required|string',
            'rows'                 => 'required|array|min:1|max:5000',
            'rows.*.pwdpinfos_id'  => 'required|string|max:20',
        ]);
 
        foreach ($request->columns as $col) {
            if (!in_array($col, $allowedColumns))
                return response()->json(['message' => "Invalid column: {$col}"], 422);
        }
 
        $columns  = $request->columns;
        $rows     = $request->rows;
        $ids      = array_column($rows, 'pwdpinfos_id');
        $ph       = implode(',', array_fill(0, count($ids), '?'));
 
        $setClauses = [];
        $bindings   = [];
 
        foreach ($columns as $col) {
            $cases = '';
            foreach ($rows as $row) {
                $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
                $bindings[]  = $row['pwdpinfos_id'];
                $bindings[]  = $row[$col] ?? null;
            }
            $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
        }
 
        $set = implode(', ', $setClauses);
 
        $before = DB::select("SELECT * FROM appointments WHERE pwdpinfos_id IN ({$ph})", $ids);
        $this->saveBackup('UPDATE', 'appointments', $before);
 
        array_push($bindings, ...$ids);
 
        $rowCount = DB::update(
            "UPDATE appointments SET {$set} WHERE pwdpinfos_id IN ({$ph})",
            $bindings
        );
 
        return response()->json([
            'message' => 'appointments (' . implode(', ', $columns) . ') updated Successfully.',
            'updated' => $rowCount,
        ], 200);
    }
 
    // ── TAB 36 — UPDATE users (CNIC key, multi-column CASE WHEN) ──
   public function executeUpdateUsers(Request $request)
{
    $this->abortIfUnauthorized();
    set_time_limit(600);

    $allowedColumns = [
        'pwdpinfos_id', 'name', 'role', 'cnic', 'crms', 'province', 'division', 'district',
        'tehsil', 'multitehsil', 'board', 'email', 'phoneno',
        'email_verified_at', 'password', 'appdata', 'loggedin', 'loggedinfrom',
        'lastlogin_at', 'apppassword', 'appphone', 'appimage', 'apptaddress',
        'source', 'otp', 'otpVerified', 'softdel', 'created_at', 'updated_at',
    ];

    $request->validate([
        'columns'    => 'required|array|min:1',
        'columns.*'  => 'required|string',
        'key_mode'   => 'nullable|in:cnic,crms,id',
        'rows'       => 'required|array|min:1|max:5000',
        'rows.*.key' => 'required|string|max:30',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $keyMode = $request->input('key_mode', 'cnic');
    $keyCol  = match($keyMode) {
        'crms'  => 'crms',
        'id'    => 'id',
        default => 'cnic',
    };

    $columns  = $request->columns;
    $rows     = $request->rows;
    $keys     = array_column($rows, 'key');
    $ph       = implode(',', array_fill(0, count($keys), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN `{$keyCol}` = ? THEN ?";
            $bindings[]  = $row['key'];
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT id, cnic, crms, name, email, phoneno FROM users WHERE `{$keyCol}` IN ({$ph})", $keys);
    $this->saveBackup('UPDATE', 'users', $before);

    array_push($bindings, ...$keys);

    $rowCount = DB::update(
        "UPDATE users SET {$set} WHERE `{$keyCol}` IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => "users ({$keyCol} mode — " . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}
// ── TAB 37 — INSERT hcbop_stats ──
public function executeInsertHcbopStats(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'               => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'=> 'required|string|max:20',
        'rows.*.cnic'        => 'nullable|string|max:20',
        'rows.*.registration'=> 'nullable|string|max:10',
        'rows.*.created_at'  => 'nullable|string|max:30',
        'rows.*.updated_at'  => 'nullable|string|max:30',
    ]);

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?,?,?)'));
    $bindings     = [];
    foreach ($rows as $r) {
        $bindings[] = $r['pwdpinfos_id'];
        $bindings[] = $r['cnic']         ?? null;
        $bindings[] = $r['registration'] ?? null;
        $bindings[] = $r['created_at']   ?? now();
        $bindings[] = $r['updated_at']   ?? now();
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'hcbop_stats', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO hcbop_stats (pwdpinfos_id, cnic, registration, created_at, updated_at)
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'hcbop_stats inserted Successfully.', 'inserted' => $rowCount], 200);
}

// ── TAB 38 — INSERT hc_guardian_topup ──
public function executeInsertHcGuardianTopup(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'               => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'=> 'required|string|max:20',
        'rows.*.reg_id'      => 'nullable|string|max:20',
        'rows.*.cnic'        => 'nullable|string|max:20',
        'rows.*.account_no'  => 'nullable|string|max:30',
    ]);

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?,?)'));
    $bindings     = [];
    foreach ($rows as $r) {
        $bindings[] = $r['pwdpinfos_id'];
        $bindings[] = $r['reg_id']     ?? null;
        $bindings[] = $r['cnic']       ?? null;
        $bindings[] = $r['account_no'] ?? null;
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'hc_guardian_topup', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO hc_guardian_topup (pwdpinfos_id, reg_id, cnic, account_no)
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'hc_guardian_topup inserted Successfully.', 'inserted' => $rowCount], 200);
}

// ── TAB 39 — INSERT hcbop_registrations_old ──
public function executeInsertHcbopRegistrationsOld(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'   => 'required|array|min:1|max:5000',
        'numbers.*' => 'required|string|max:20',
    ]);

    $numbers = array_values(array_unique($request->numbers));
    $ph      = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {
        $before = DB::select("SELECT * FROM hcbop_registrations WHERE pwdpinfos_id IN ({$ph})", $numbers);
        $backupRows = array_map(fn($r) => (object)(array)$r, $before);
        $this->saveBackup('INSERT', 'hcbop_registrations_old', $backupRows);

        return DB::affectingStatement("
            INSERT INTO hcbop_registrations_old
                (registration_id, pwdpinfos_id, account_no, cnic, phone, name, dob,
                 fatherorhusband_name, nationality, placeofbirth, address, province,
                 district, tehsil, soft_del, softdel_reason, block_bop, block_reason,
                 temp_block, block_unblock, created_at, updated_at)
            SELECT
                a.id, a.pwdpinfos_id, hc.account_no, a.cnic, a.phone, a.name, a.dob,
                a.fatherorhusband_name, a.nationality, a.placeofbirth, a.address,
                a.province, a.district, a.tehsil, a.soft_del, a.softdel_reason,
                a.block_bop, a.block_reason, a.temp_block, a.block_unblock,
                CURDATE(), CURDATE()
            FROM hcbop_registrations a
            LEFT JOIN hc_accounts hc ON hc.pwdpinfos_id = a.pwdpinfos_id
            WHERE a.pwdpinfos_id IN ({$ph})
        ", $numbers);
    });

    return response()->json([
        'message'  => 'hcbop_registrations_old inserted successfully.',
        'inserted' => $rowCount,
    ], 200);
}
// ── TAB 40 — INSERT pwdconcessioncnic ──
public function executeInsertPwdconcessioncnic(Request $request)
{
    $this->abortIfUnauthorized();
 
    $request->validate([
        'numbers'   => 'required|array|min:1|max:5000',
        'numbers.*' => 'required|string|max:20',
    ]);
 
    $numbers = array_values(array_unique($request->numbers));
 
    $backupRows = array_map(fn($cnic) => (object) ['cnic' => $cnic], $numbers);
    $this->saveBackup('INSERT', 'pwdconcessioncnic', $backupRows);
 
    $placeholders = implode(',', array_fill(0, count($numbers), '(?)'));
 
    $rowCount = DB::affectingStatement("
        INSERT INTO pwdconcessioncnic (cnic)
        VALUES {$placeholders}
    ", $numbers);
 
    return response()->json(['message' => 'pwdconcessioncnic inserted Successfully.', 'inserted' => $rowCount], 200);
}

// ── TAB 41 — UPDATE pwdconcessioncnic (CNIC key, multi-column CASE WHEN) ──
public function executeUpdatePwdconcessioncnic(Request $request)
{
    $this->abortIfUnauthorized();
    set_time_limit(600);

    $allowedColumns = ['id', 'cnic', 'zakat', 'bm', 'drtc', 'pespa', 'bisp', 'job', 'created_at', 'updated_at'];

    $request->validate([
        'columns'         => 'required|array|min:1',
        'columns.*'       => 'required|string',
        'rows'            => 'required|array|min:1|max:5000',
        'rows.*.cnic'     => 'required|string|max:20',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
    $keys     = array_column($rows, 'cnic');
    $ph       = implode(',', array_fill(0, count($keys), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN cnic = ? THEN ?";
            $bindings[]  = $row['cnic'];
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM pwdconcessioncnic WHERE cnic IN ({$ph})", $keys);
    $this->saveBackup('UPDATE', 'pwdconcessioncnic', $before);

    array_push($bindings, ...$keys);

    $rowCount = DB::update(
        "UPDATE pwdconcessioncnic SET {$set} WHERE cnic IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'pwdconcessioncnic (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}

// ── TAB 42 — INSERT pwdconcessions ──
public function executeInsertPwdconcessions(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                       => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'        => 'required|string|max:20',
        'rows.*.pcrdp'               => 'nullable|string|max:200',
        'rows.*.cnic'                => 'required|string|max:20',
        'rows.*.servicename'         => 'nullable|string|max:200',
        'rows.*.status'              => 'nullable|string|max:50',
        'rows.*.fundtype'            => 'nullable|string|max:50',
        'rows.*.fund'                => 'nullable|string|max:50',
        'rows.*.applied_date'        => 'nullable|string|max:30',
        'rows.*.validtill_date'      => 'nullable|string|max:50',
        'rows.*.frequency'           => 'nullable|string|max:50',
        'rows.*.adistrict'           => 'nullable|string|max:20',
        'rows.*.aboard'              => 'nullable|string|max:20',
    ]);

    $cols = ['pwdpinfos_id', 'pcrdp', 'cnic', 'servicename', 'status', 'fundtype',
             'fund', 'applied_date', 'validtill_date', 'frequency', 'adistrict', 'aboard'];

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(' . implode(',', array_fill(0, 12, '?')) . ')'));
    $bindings     = [];

    foreach ($rows as $r) {
        foreach ($cols as $col) {
            $bindings[] = $r[$col] ?? null;
        }
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'pwdconcessions', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO pwdconcessions (" . implode(', ', $cols) . ")
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'pwdconcessions inserted Successfully.', 'inserted' => $rowCount], 200);
}
// ── TAB 43 — UPDATE hcbopinquiry_responses (pwdpinfos_id key, multi-column CASE WHEN) ──
public function executeUpdateHcbopinquiryResponses(Request $request)
{
    $this->abortIfUnauthorized();
    set_time_limit(600);

    $allowedColumns = [
        'pwdpinfos_id', 'cnic', 'account_no', 'responseCode', 'responseMessage',
        'retrieval_Reference_Number', 'created_at', 'updated_at',
    ];

    $request->validate([
        'columns'              => 'required|array|min:1',
        'columns.*'            => 'required|string',
        'rows'                 => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'  => 'required|string|max:20',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
    $ids      = array_column($rows, 'pwdpinfos_id');
    $ph       = implode(',', array_fill(0, count($ids), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
            $bindings[]  = $row['pwdpinfos_id'];
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM hcbopinquiry_responses WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'hcbopinquiry_responses', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update(
        "UPDATE hcbopinquiry_responses SET {$set} WHERE pwdpinfos_id IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'hcbopinquiry_responses (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}
public function executeInsertHimmatcardsFromAssessment(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'numbers'   => 'required|array|min:1|max:5000',
        'numbers.*' => 'required|string|max:20',
    ]);

    $numbers = array_values(array_unique($request->numbers));
    $ph      = implode(',', array_fill(0, count($numbers), '?'));

    $rowCount = DB::transaction(function () use ($ph, $numbers) {

        $before = DB::select("
            SELECT a.pwdpinfos_id, a.adistrict, a.aboard, a.fittowork, p.pmtscore
            FROM assessmentreports a
            LEFT JOIN pwdpinfos p ON p.id = a.pwdpinfos_id
            WHERE a.pwdpinfos_id IN ({$ph})
        ", $numbers);

        $backupRows = array_map(function($r) { return (object)(array)$r; }, $before);
        $this->saveBackup('INSERT', 'himmatcards', $backupRows);

        return DB::affectingStatement("
            INSERT INTO himmatcards
                (pwdpinfos_id, district, board, fittowork, pmt_score, created_at, updated_at)
            SELECT
                a.pwdpinfos_id, a.adistrict, a.aboard, a.fittowork, p.pmtscore, NOW(), NOW()
            FROM assessmentreports a
            LEFT JOIN pwdpinfos p ON p.id = a.pwdpinfos_id
            WHERE a.pwdpinfos_id IN ({$ph})
        ", $numbers);
    });

    return response()->json([
        'message'  => 'himmatcards inserted from assessmentreports successfully.',
        'inserted' => $rowCount,
    ], 200);
}
public function executeUpdatePcrdpnos(Request $request)
{
    $this->abortIfUnauthorized();
    set_time_limit(600);

    $allowedColumns = [
        'pwdpinfos_id', 'pcrdpno', 'dabtab', 'distteh', 'board', 'regn',
        'created_at', 'updated_at', 'board_id',
    ];

    $request->validate([
        'columns'     => 'required|array|min:1',
        'columns.*'   => 'required|string',
        'rows'        => 'required|array|min:1|max:5000',
        'rows.*._key' => 'required|string|max:30',
    ]);

    foreach ($request->columns as $col) {
        if (!in_array($col, $allowedColumns))
            return response()->json(['message' => "Invalid column: {$col}"], 422);
    }

    $columns  = $request->columns;
    $rows     = $request->rows;
    $ids      = array_column($rows, '_key');
    $ph       = implode(',', array_fill(0, count($ids), '?'));

    $setClauses = [];
    $bindings   = [];

    foreach ($columns as $col) {
        $cases = '';
        foreach ($rows as $row) {
            $cases      .= " WHEN pwdpinfos_id = ? THEN ?";
            $bindings[]  = $row['_key'] ?? null;
            $bindings[]  = $row[$col] ?? null;
        }
        $setClauses[] = "`{$col}` = CASE{$cases} ELSE `{$col}` END";
    }

    $set = implode(', ', $setClauses);

    $before = DB::select("SELECT * FROM pcrdpnos WHERE pwdpinfos_id IN ({$ph})", $ids);
    $this->saveBackup('UPDATE', 'pcrdpnos', $before);

    array_push($bindings, ...$ids);

    $rowCount = DB::update(
        "UPDATE pcrdpnos SET {$set} WHERE pwdpinfos_id IN ({$ph})",
        $bindings
    );

    return response()->json([
        'message' => 'pcrdpnos (' . implode(', ', $columns) . ') updated Successfully.',
        'updated' => $rowCount,
    ], 200);
}
// ── TAB 46 — INSERT fund_transactions ──
public function executeInsertFundTransactions(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                     => 'required|array|min:1|max:5000',
        'rows.*.pwdpinfos_id'      => 'required|string|max:20',
        'rows.*.hc_acc_id'         => 'required|string|max:20',
        'rows.*.transfer_amount'   => 'required|string|max:30',
        'rows.*.transaction_no'    => 'required|string|max:50',
        'rows.*.adate'             => 'required|string|max:30',
        'rows.*.created_at'        => 'required|string|max:30',
        'rows.*.updated_at'        => 'required|string|max:30',
    ]);

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?,?,?,?,?)'));
    $bindings     = [];
    foreach ($rows as $r) {
        array_push($bindings,
            $r['pwdpinfos_id'], $r['hc_acc_id'], $r['transfer_amount'], $r['transaction_no'],
            $r['adate'], $r['created_at'], $r['updated_at']
        );
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);

    $rowCount = DB::transaction(function () use ($backupRows, $placeholders, $bindings) {
        $this->saveBackup('INSERT', 'fund_transactions', $backupRows);

        return DB::affectingStatement("
            INSERT INTO fund_transactions
                (pwdpinfos_id, hc_acc_id, transfer_amount, transaction_no, adate, created_at, updated_at)
            VALUES {$placeholders}
        ", $bindings);
    });

    return response()->json(['message' => 'fund_transactions inserted Successfully.', 'inserted' => $rowCount], 200);
}
// ── TAB 47 — INSERT docprofiles ──
public function executeInsertDocprofiles(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'                 => 'required|array|min:1|max:5000',
        'rows.*.user_id'       => 'required|string|max:20',
        'rows.*.aprovince'     => 'required|string|max:20',
        'rows.*.adistrict'     => 'required|string|max:20',
        'rows.*.aboard'        => 'required|string|max:20',
        'rows.*.boardnum'      => 'nullable|string|max:100',
        'rows.*.availabledate' => 'nullable|string|max:30',
    ]);

    $cols = ['user_id', 'aprovince', 'adistrict', 'aboard', 'boardnum', 'availabledate'];

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(' . implode(',', array_fill(0, 6, '?')) . ')'));
    $bindings     = [];

    foreach ($rows as $r) {
        foreach ($cols as $col) {
            $bindings[] = $r[$col] ?? null;
        }
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'docprofiles', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO docprofiles (" . implode(', ', $cols) . ")
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'docprofiles inserted Successfully.', 'inserted' => $rowCount], 200);
}

// ── TAB 48 — INSERT regds ──
public function executeInsertRegds(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'            => 'required|array|min:1|max:5000',
        'rows.*.id'       => 'required|string|max:20',
        'rows.*.name'     => 'required|string|max:100',
        'rows.*.regdt_id' => 'required|string|max:20',
    ]);

    $cols = ['id', 'name', 'regdt_id'];

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?)'));
    $bindings     = [];

    foreach ($rows as $r) {
        foreach ($cols as $col) {
            $bindings[] = $r[$col] ?? null;
        }
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'regds', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO regds (" . implode(', ', $cols) . ")
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'regds inserted Successfully.', 'inserted' => $rowCount], 200);
}

// ── TAB 49 — INSERT regbs ──
public function executeInsertRegbs(Request $request)
{
    $this->abortIfUnauthorized();

    $request->validate([
        'rows'           => 'required|array|min:1|max:5000',
        'rows.*.id'      => 'required|string|max:20',
        'rows.*.name'    => 'required|string|max:100',
        'rows.*.regd_id' => 'required|string|max:20',
    ]);

    $cols = ['id', 'name', 'regd_id'];

    $rows         = $request->rows;
    $placeholders = implode(',', array_fill(0, count($rows), '(?,?,?)'));
    $bindings     = [];

    foreach ($rows as $r) {
        foreach ($cols as $col) {
            $bindings[] = $r[$col] ?? null;
        }
    }

    $backupRows = array_map(fn($r) => (object) $r, $rows);
    $this->saveBackup('INSERT', 'regbs', $backupRows);

    $rowCount = DB::affectingStatement("
        INSERT INTO regbs (" . implode(', ', $cols) . ")
        VALUES {$placeholders}
    ", $bindings);

    return response()->json(['message' => 'regbs inserted Successfully.', 'inserted' => $rowCount], 200);
}
}