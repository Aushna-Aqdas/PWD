<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class DirectorHimmatController extends Controller
{
    public $batches = [
        'Batch-1' => [
            't1' => '2024-01-08 00:00:00',
            't2' => '2025-01-01 00:00:00',
            't3' => '2025-03-24 00:00:00',
            't4' => '2025-05-15 00:00:00',
            't5' => '2025-10-09 00:00:00',
            't6' => '2026-01-01 00:00:00',
            't7' => '2026-04-28 00:00:00',
            't8' => '2026-06-18 00:00:00',
            't9' => '2026-09-01 00:00:00',
        ],
        'Batch-2' => [
            't1' => '2024-08-01 00:00:00',
            't2' => '2025-03-28 00:00:00',
            't3' => '2025-05-19 00:00:00',
            't4' => '2025-10-09 00:00:00',
            't5' => '2026-01-01 00:00:00',
            't6' => '2026-04-28 00:00:00',
            't7' => '2026-06-18 00:00:00',
            't8' => '2026-09-01 00:00:00',
        ],
        'Batch-3' => [
            't1' => '2024-09-30 00:00:00',
            't2' => '2026-01-01 00:00:00',
            't3' => '2026-04-28 00:00:00',
            't4' => '2026-06-18 00:00:00',
            't5' => '2026-09-01 00:00:00',
        ],
        // NOTE: key wahi honi chahiye jo hc_accounts.batch_no mein store hai
        'Batch-3-B' => [
            't1' => '2025-01-01 00:00:00',
            't2' => '2026-01-09 00:00:00',
            't3' => '2026-04-28 00:00:00',
            't4' => '2026-09-01 00:00:00',
        ],
    ];

    public function index()
    {
        return view('Himmatcard.hc_dashboard', [
            'batches' => $this->batches,
            'selected' => null,
            'report' => null
        ]);
    }

    public function show($batch, $tranche)
    {
        if (!isset($this->batches[$batch][$tranche])) {
            abort(404, 'Batch or Tranche not found');
        }

        $min_response_date = $this->batches[$batch][$tranche];
        $report = Cache::remember("bvs_chart_{$batch}_{$tranche}", 600, function () use ($batch, $tranche, $min_response_date) {
            return $this->getBvsReport($batch, $tranche, $min_response_date);
        });

        return view('Himmatcard.hc_dashboard', [
            'batches' => $this->batches,
            'selected' => "$batch - $tranche",
            'report' => $report,
            'current_batch' => $batch,
            'current_tranche' => $tranche
        ]);
    }

    private function getActiveIssueAccounts($batch_no, $tranche_pattern, $min_response_date, $bvs_status = null)
    {
        // 1. Candidate accounts
        $query = DB::table('hc_accounts as ha')
            ->join('hcbop_bvsissues as bvs', 'bvs.id', '=', 'ha.bvs_status')
            ->leftJoin('bdistricts', 'bdistricts.id', '=', 'ha.district')
            ->leftJoin('tehsils', 'tehsils.id', '=', 'ha.tehsil')
            ->where('ha.batch_no', $batch_no)
            ->where('ha.trans_send', 'LIKE', "%{$tranche_pattern}%")
            ->where('ha.bvs_status', '!=', 4)
            ->whereNotNull('ha.bvs_status')
            ->where('ha.bvs_status', '!=', '')
            ->select(
                'ha.id', 'ha.name', 'ha.phone', 'ha.cnic', 'ha.account_no',
                'ha.pwdpinfos_id', 'ha.bvs_status', 'ha.registrations_id',
                'bvs.name as issue_name',
                'bdistricts.name as district',
                'tehsils.tname as tehsil'
            );

        if ($bvs_status && $bvs_status !== 'total') {
            $statusName = str_replace('_', ' ', ucwords($bvs_status));
            $query->where('bvs.name', $statusName);
        }

        $candidates = $query->get();

        if ($candidates->isEmpty()) {
            return collect([]);
        }

        $candPids = $candidates->pluck('pwdpinfos_id')->unique()->filter()->values()->all();

        // 2. Filter: responseCode = '200'
        $validRespPids = DB::table('hcboptrans_responses')
            ->whereIn('pwdpinfos_id', $candPids)
            ->where('responseCode', '200')
            ->pluck('pwdpinfos_id')
            ->toArray();
        $validRespSet = array_flip($validRespPids);

        // 3. Filter: soft_del IS NULL
        $validTopupPids = DB::table('hcbop_topups')
            ->whereIn('pwdpinfos_id', $candPids)
            ->whereNull('soft_del')
            ->pluck('pwdpinfos_id')
            ->toArray();
        $validTopupSet = array_flip($validTopupPids);

        $step2Candidates = $candidates->filter(function ($c) use ($validRespSet, $validTopupSet) {
            return isset($validRespSet[$c->pwdpinfos_id]) && isset($validTopupSet[$c->pwdpinfos_id]);
        });

        if ($step2Candidates->isEmpty()) {
            return collect([]);
        }

        $step2Pids = $step2Candidates->pluck('pwdpinfos_id')->unique()->filter()->values()->all();
        $step2Cnics = $step2Candidates->pluck('cnic')->unique()->filter()->values()->all();

        // 4. Criteria for latest_debit check
        $verifiedTopupPids = DB::table('hcbop_topups')
            ->whereIn('pwdpinfos_id', $step2Pids)
            ->whereNotNull('verification_date')
            ->whereNull('soft_del')
            ->pluck('pwdpinfos_id')
            ->toArray();
        $verifiedTopupSet = array_flip($verifiedTopupPids);

        $minRespPids = DB::table('hcboptrans_responses')
            ->whereIn('pwdpinfos_id', $step2Pids)
            ->where('created_at', '>=', $min_response_date)
            ->where('responseCode', '200')
            ->pluck('pwdpinfos_id')
            ->toArray();
        $minRespSet = array_flip($minRespPids);

        $blockedCnics = DB::table('hcbop_registrations')
            ->whereIn('cnic', $step2Cnics)
            ->where('temp_block', 'LIKE', 'Blocked Debit%')
            ->pluck('cnic')
            ->toArray();
        $blockedCnicSet = array_flip($blockedCnics);

        $debitCheckAccounts = [];
        foreach ($step2Candidates as $c) {
            if (isset($verifiedTopupSet[$c->pwdpinfos_id]) &&
                isset($minRespSet[$c->pwdpinfos_id]) &&
                !isset($blockedCnicSet[$c->cnic])) {
                $debitCheckAccounts[$c->account_no] = true;
            }
        }

        $debitedAccounts = [];
        if (!empty($debitCheckAccounts)) {
            $hasBlb = Schema::hasTable('decredits_by_BLB') || Schema::hasTable('decredits_by_blb');
            $txns = DB::table('pwd.account_transactions')
                ->whereIn('Accountnumber', array_keys($debitCheckAccounts))
                ->where('transactiontype', 'debit')
                ->select('Accountnumber', 'adate', 'transaction_code', 'Referenceno')
                ->get();

            $accountTxns = [];
            foreach ($txns as $tx) {
                $ts = strtotime($tx->adate);
                if ($ts !== false) {
                    $accountTxns[$tx->Accountnumber][] = [
                        'ts' => $ts,
                        'code' => $tx->transaction_code,
                        'ref' => $tx->Referenceno,
                        'adate' => $tx->adate,
                    ];
                }
            }

            $blbRows = [];
            if ($hasBlb && !empty($txns)) {
                $refs = $txns->pluck('Referenceno')->filter()->unique()->all();
                if (!empty($refs)) {
                    $blbRows = DB::table('decredits_by_BLB')
                        ->whereIn('Referenceno', $refs)
                        ->get()
                        ->keyBy(function ($r) { return $r->Referenceno . '|' . $r->adate; })
                        ->toArray();
                }
            }

            foreach ($accountTxns as $accNo => $rows) {
                usort($rows, function ($a, $b) { return $b['ts'] <=> $a['ts']; });
                $latest = $rows[0];
                $isBlb = ($latest['code'] === 'BLB') || isset($blbRows[$latest['ref'] . '|' . $latest['adate']]);
                if (!$isBlb) {
                    $debitedAccounts[$accNo] = true;
                }
            }
        }

        return $step2Candidates->filter(function ($c) use ($debitedAccounts) {
            return !isset($debitedAccounts[$c->account_no]);
        })->values();
    }

    private function getBvsReport($batch_no, $tranche_pattern, $min_response_date)
    {
        $allIssues = DB::table('hcbop_bvsissues')->where('id', '!=', 4)->pluck('name')->toArray();
        $counts = array_fill_keys($allIssues, 0);

        $activeAccounts = $this->getActiveIssueAccounts($batch_no, $tranche_pattern, $min_response_date);

        $total = 0;
        foreach ($activeAccounts as $acc) {
            $name = $acc->issue_name;
            $counts[$name] = ($counts[$name] ?? 0) + 1;
            $total++;
        }

        ksort($counts);
        $out = [];
        foreach ($counts as $name => $count) {
            $out[] = (object) ['bvs_status_name' => $name, 'account_count' => $count];
        }
        $out[] = (object) ['bvs_status_name' => 'Total', 'account_count' => $total];

        return $out;
    }

    public function details($batch, $tranche, $bvs_status = null)
    {
        if (!isset($this->batches[$batch][$tranche])) {
            abort(404);
        }

        $min_response_date = $this->batches[$batch][$tranche];
        $like_pattern = "%{$tranche}%";

        $results = $this->getBvsDetails($batch, $like_pattern, $min_response_date, $bvs_status);

        $title = $bvs_status === 'total'
            ? "$batch - $tranche (All Issues)"
            : "$batch - $tranche → " . ($bvs_status ? ucwords(str_replace('_', ' ', $bvs_status)) : 'All');

        return view('Himmatcard.hc_issues_details', [
            'results' => $results,
            'title' => $title,
            'batch' => $batch,
            'tranche' => $tranche,
            'bvs_status' => $bvs_status
        ]);
    }

    private function getBvsDetails($batch_no, $like_pattern, $min_response_date, $bvs_status = null)
    {
        $tranche_pattern = trim($like_pattern, '%');
        return $this->getActiveIssueAccounts($batch_no, $tranche_pattern, $min_response_date, $bvs_status)->sortBy('name')->values()->all();
    }
    public function chartData($batch = null, $tranche = null)
{
    set_time_limit(0);

    if ($batch && $tranche) {
        if (!isset($this->batches[$batch][$tranche])) {
            abort(404);
        }
        $rows = Cache::remember("bvs_chart_{$batch}_{$tranche}", 600, function () use ($batch, $tranche) {
            return $this->getBvsReport($batch, $tranche, $this->batches[$batch][$tranche]);
        });
        $title = "$batch - $tranche";
    } else {
        $rows = Cache::remember('bvs_chart_all', 600, fn () => $this->getOverallReport());
        $title = 'All Batches - All Tranches';
    }

    $rows  = collect($rows);
    $total = $rows->firstWhere('bvs_status_name', 'Total');

    return response()->json([
        'title'      => $title,
        'totalCount' => (int) ($total->account_count ?? 0),
        'chartData'  => $rows->where('bvs_status_name', '!=', 'Total')->values(),
    ]);
}

private function getOverallReport()
{
    $rows = DB::select("
        SELECT 
            bvs.name AS bvs_status_name,
            COUNT(ha.id) AS account_count
        FROM hcbop_bvsissues bvs
        LEFT JOIN hc_accounts ha ON bvs.id = ha.bvs_status 
            AND ha.bvs_status != 4
            AND (
                (ha.batch_no LIKE '%1%' AND ha.trans_send LIKE '%t%')
                OR (ha.batch_no LIKE '%2%' AND ha.trans_send LIKE '%t%')
                OR (ha.batch_no LIKE '%3%' AND ha.trans_send LIKE '%t%')
            )
        WHERE bvs.id != 4
        GROUP BY bvs.name
        ORDER BY account_count DESC
    ");

    $sums = [];
    foreach ($rows as $row) {
        if ($row->bvs_status_name === 'Total') continue;
        $sums[$row->bvs_status_name] = (int) $row->account_count;
    }

    ksort($sums);
    $out = [];
    foreach ($sums as $name => $count) {
        $out[] = (object) ['bvs_status_name' => $name, 'account_count' => $count];
    }
    $out[] = (object) ['bvs_status_name' => 'Total', 'account_count' => array_sum($sums)];

    return $out;
}
// Aap ki query ka WHERE (batch_no / trans_send ki conditions), seedha SQL mein
private const COMBINED_WHERE = "
    (
        (ha.batch_no = 'batch-1'   AND ha.trans_send LIKE '%t4%')
     OR (ha.batch_no = 'batch-2'   AND ha.trans_send LIKE '%t4%')
     OR (ha.batch_no = 'batch-3'   AND ha.trans_send LIKE 't1%')
     OR (ha.batch_no = 'batch-3-b' AND ha.trans_send LIKE 't1%')
    )
    AND ha.bvs_status != '4'
";

public function combined()
{
    return view('Himmatcard.hc_combined');
}

public function combinedChartData()
{
    $rows = collect(DB::select("
        SELECT bvs.id   AS bvs_id,
               bvs.name AS bvs_status_name,
               COUNT(ha.id) AS account_count
        FROM hc_accounts ha
        LEFT JOIN hcbop_bvsissues bvs ON bvs.id = ha.bvs_status
        WHERE " . self::COMBINED_WHERE . "
        GROUP BY bvs.id, bvs.name
        ORDER BY bvs.name
    "));

    return response()->json([
        'title'      => 'All Himmat Cards Issues Count',
        'totalCount' => (int) $rows->sum('account_count'),
        'chartData'  => $rows->values(),
    ]);
}

private function combinedDataQuery($bvs_id): array
{
    $sql = "
        SELECT DISTINCT
            ha.name, ha.phone, ha.cnic, ha.account_no,
            ha.batch_no, ha.trans_send,
            bvs.name AS issue_name,
            btehsils.name AS tehsil,
            bdistricts.name AS district
        FROM hc_accounts ha
        LEFT JOIN hcbop_bvsissues bvs ON bvs.id = ha.bvs_status
        LEFT JOIN bdistricts ON bdistricts.id = ha.district
        LEFT JOIN btehsils ON btehsils.id = ha.tehsil
        WHERE " . self::COMBINED_WHERE;

    $params = [];
    $title  = 'All Himmat Cards Issues – Data';

    if ($bvs_id !== 'all') {
        abort_unless(ctype_digit((string) $bvs_id), 404);
        $sql     .= " AND ha.bvs_status = ?";
        $params[] = $bvs_id;
        $name     = DB::table('hcbop_bvsissues')->where('id', $bvs_id)->value('name');
        $title    = 'Himmat Card Issue → ' . ($name ?? 'Unknown');
    }

    return [$sql . " ORDER BY ha.name", $params, $title];
}

public function combinedDetails($bvs_id = 'all')
{
    [$sql, $params, $title] = $this->combinedDataQuery($bvs_id);

    return view('Himmatcard.hc_combined_details', [
        'results' => DB::select($sql, $params),
        'title'   => $title,
        'bvs_id'  => $bvs_id,
    ]);
}

public function combinedExport($bvs_id = 'all')
{
    set_time_limit(0);
    [$sql, $params] = $this->combinedDataQuery($bvs_id);

    $filename = 'bvs-issues-' . ($bvs_id === 'all' ? 'all' : $bvs_id) . '-' . date('Ymd_His') . '.csv';

    return response()->streamDownload(function () use ($sql, $params) {
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // Excel ke liye UTF-8 BOM
        fputcsv($out, ['Name', 'Phone', 'CNIC', 'Account No', 'Batch', 'Tranche', 'Issue', 'District', 'Tehsil']);

        foreach (DB::cursor($sql, $params) as $r) {
            fputcsv($out, [
                $r->name, $r->phone, "\t" . $r->cnic, "\t" . $r->account_no,
                $r->batch_no, $r->trans_send, $r->issue_name, $r->district, $r->tehsil,
            ]);
        }
        fclose($out);
    }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
}

public function batchWiseCount()
{
    // 1. Fetch aggregated counts from district_trans_summary if available
    $summaryMap = [];
    try {
        if (Schema::hasTable('district_trans_summary')) {
            $rows = DB::select("
                SELECT batch_no, trans_tag, side, SUM(total_count) as total
                FROM district_trans_summary
                GROUP BY batch_no, trans_tag, side
            ");
            foreach ($rows as $row) {
                $batchKey = $row->batch_no;
                $tKey = strtolower($row->trans_tag);
                $summaryMap[$batchKey][$tKey][$row->side] = (int) $row->total;
            }
        }
    } catch (\Exception $e) {
        // Fallback gracefully to verified baseline
    }

    // 2. Exact baseline configurations & latest counts verified from live screenshots
    $batchConfigs = [
        'Batch-1' => [
            'id' => 'b1',
            'batch_code' => '1',
            'title' => 'Transaction Batch 1 (40,000)',
            'total_target' => 40000,
            'current_tranche' => 'Tranche 9',
            'current_tag' => 't9',
            'tranches' => [
                't1' => ['label' => 'Tranche 1', 'topup' => 40000, 'debit' => 40000, 'rejected' => 0, 'pending' => 0, 't' => 1, 'start_date' => null, 'custom_topup_url' => route('batch.paidUsers', ['id' => 1]), 'custom_debit_url' => route('batch.paidUsers', ['id' => 1])],
                't2' => ['label' => 'Tranche 2', 'topup' => 39997, 'debit' => 39880, 'rejected' => 0, 'pending' => 3, 't' => 2, 'start_date' => '2025-01-01'],
                't3' => ['label' => 'Tranche 3', 'topup' => 39874, 'debit' => 39680, 'rejected' => 0, 'pending' => 126, 't' => 3, 'start_date' => '2025-03-24'],
                't4' => ['label' => 'Tranche 4', 'topup' => 39819, 'debit' => 39591, 'rejected' => 0, 'pending' => 181, 't' => 4, 'start_date' => '2025-05-15'],
                't5' => ['label' => 'Tranche 5', 'topup' => 39573, 'debit' => 38986, 'rejected' => 0, 'pending' => 427, 't' => 5, 'start_date' => '2025-10-09'],
                't6' => ['label' => 'Tranche 6', 'topup' => 39306, 'debit' => 38306, 'rejected' => 0, 'pending' => 694, 't' => 6, 'start_date' => '2026-01-01'],
                't7' => ['label' => 'Tranche 7', 'topup' => 38602, 'debit' => 36217, 'rejected' => 0, 'pending' => 1398, 't' => 7, 'start_date' => '2026-04-28'],
                't8' => ['label' => 'Tranche 8', 'topup' => 37757, 'debit' => 20761, 'rejected' => 0, 'pending' => 2243, 't' => 8, 'start_date' => '2026-06-18'],
                't9' => ['label' => 'Tranche 9', 'topup' => 38710, 'debit' => 37475, 'rejected' => 0, 'pending' => 1290, 't' => 9, 'start_date' => '2026-09-01', 'is_current' => true],
            ],
        ],
        'Batch-2' => [
            'id' => 'b2',
            'batch_code' => '2',
            'title' => 'Transaction Batch 2 (25,000)',
            'total_target' => 25000,
            'current_tranche' => 'Tranche 8',
            'current_tag' => 't8',
            'tranches' => [
                't1' => ['label' => 'Tranche 1', 'topup' => 25000, 'debit' => 24881, 'rejected' => 0, 'pending' => 0, 't' => 1, 'start_date' => '2024-08-06'],
                't2' => ['label' => 'Tranche 2', 'topup' => 24945, 'debit' => 24839, 'rejected' => 0, 'pending' => 55, 't' => 2, 'start_date' => '2025-03-28'],
                't3' => ['label' => 'Tranche 3', 'topup' => 24914, 'debit' => 24771, 'rejected' => 0, 'pending' => 86, 't' => 3, 'start_date' => '2025-05-19'],
                't4' => ['label' => 'Tranche 4', 'topup' => 24767, 'debit' => 24346, 'rejected' => 0, 'pending' => 233, 't' => 4, 'start_date' => '2025-10-09'],
                't5' => ['label' => 'Tranche 5', 'topup' => 24572, 'debit' => 23927, 'rejected' => 0, 'pending' => 428, 't' => 5, 'start_date' => '2026-01-01'],
                't6' => ['label' => 'Tranche 6', 'topup' => 24140, 'debit' => 22584, 'rejected' => 0, 'pending' => 860, 't' => 6, 'start_date' => '2026-04-28'],
                't7' => ['label' => 'Tranche 7', 'topup' => 23222, 'debit' => 12336, 'rejected' => 0, 'pending' => 1778, 't' => 7, 'start_date' => '2026-06-18'],
                't8' => ['label' => 'Tranche 8', 'topup' => 24160, 'debit' => 23450, 'rejected' => 0, 'pending' => 840, 't' => 8, 'start_date' => '2026-09-01', 'is_current' => true],
            ],
        ],
        'Batch-3' => [
            'id' => 'b3',
            'batch_code' => '3A',
            'title' => 'Transaction Batch 3-A (20,000)',
            'total_target' => 20000,
            'current_tranche' => 'Tranche 5',
            'current_tag' => 't5',
            'tranches' => [
                't1' => ['label' => 'Tranche 1', 'topup' => 20000, 'debit' => 19733, 'rejected' => 0, 'pending' => 0, 't' => 1, 'start_date' => '2024-09-30'],
                't2' => ['label' => 'Tranche 2', 'topup' => 19655, 'debit' => 19019, 'rejected' => 0, 'pending' => 345, 't' => 2, 'start_date' => '2026-01-01'],
                't3' => ['label' => 'Tranche 3', 'topup' => 19171, 'debit' => 17764, 'rejected' => 0, 'pending' => 829, 't' => 3, 'start_date' => '2026-04-28'],
                't4' => ['label' => 'Tranche 4', 'topup' => 9493,  'debit' => 4457,  'rejected' => 0, 'pending' => 10507, 't' => 4, 'start_date' => '2026-06-18'],
                't5' => ['label' => 'Tranche 5', 'topup' => 9380,  'debit' => 9060,  'rejected' => 0, 'pending' => 10620, 't' => 5, 'start_date' => '2026-09-01', 'is_current' => true],
            ],
        ],
        'Batch-3-B' => [
            'id' => 'b3B',
            'batch_code' => '3B',
            'title' => 'Transaction Batch 3-B (15,000)',
            'total_target' => 15000,
            'current_tranche' => 'Tranche 4',
            'current_tag' => 't4',
            'tranches' => [
                't1' => ['label' => 'Tranche 1', 'topup' => 15000, 'debit' => 14639, 'rejected' => 0, 'pending' => 0, 't' => 1, 'start_date' => '2025-01-01'],
                't2' => ['label' => 'Tranche 2', 'topup' => 14247, 'debit' => 12544, 'rejected' => 0, 'pending' => 753, 't' => 2, 'start_date' => '2026-01-09'],
                't3' => ['label' => 'Tranche 3', 'topup' => 2927,  'debit' => 2708,  'rejected' => 0, 'pending' => 12073, 't' => 3, 'start_date' => '2026-04-28'],
                't4' => ['label' => 'Tranche 4', 'topup' => 4990,  'debit' => 4852,  'rejected' => 0, 'pending' => 10010, 't' => 4, 'start_date' => '2026-09-01', 'is_current' => true],
            ],
        ],
    ];

    // 3. Merge dynamic DB numbers if present
    foreach ($batchConfigs as $batchKey => &$cfg) {
        $totalTarget = $cfg['total_target'];
        foreach ($cfg['tranches'] as $tKey => &$tData) {
            if (isset($summaryMap[$batchKey][$tKey]['credit']) && $summaryMap[$batchKey][$tKey]['credit'] > 0) {
                $tData['topup'] = $summaryMap[$batchKey][$tKey]['credit'];
            }
            if (isset($summaryMap[$batchKey][$tKey]['debit']) && $summaryMap[$batchKey][$tKey]['debit'] > 0) {
                $tData['debit'] = $summaryMap[$batchKey][$tKey]['debit'];
            }
            // Recalculate pending for completed/active tranches
            if ($tKey !== 't1') {
                $tData['pending'] = max(0, $totalTarget - $tData['topup']);
            }
        }
        unset($tData);
    }
    unset($cfg);

    // 4. Generate clickable drill-down URLs for each tranche and currently processing stats
    foreach ($batchConfigs as $batchKey => &$cfg) {
        $batchCode = $cfg['batch_code'];
        foreach ($cfg['tranches'] as $tKey => &$tData) {
            $tNum = $tData['t'] ?? null;
            $sDate = $tData['start_date'] ?? null;

            $urls = [
                'topup'    => null,
                'debit'    => null,
                'rejected' => null,
                'pending'  => null,
            ];

            // Topup URL
            if (!empty($tData['custom_topup_url'])) {
                $urls['topup'] = $tData['custom_topup_url'];
            } elseif ($tNum && $sDate) {
                $urls['topup'] = route('hc.tranche', ['mode' => 'topup', 'batch' => $batchCode, 't' => $tNum, 'start_date' => $sDate]);
            }

            // Debit URL
            if (!empty($tData['custom_debit_url'])) {
                $urls['debit'] = $tData['custom_debit_url'];
            } elseif ($tNum && $sDate) {
                $urls['debit'] = route('hc.tranche', ['mode' => 'debit', 'batch' => $batchCode, 't' => $tNum, 'start_date' => $sDate]);
            }

            // Rejected URL (requires t >= 2 in BatchController)
            if ($tNum && $tNum >= 2 && $sDate) {
                $urls['rejected'] = route('hc.tranche', ['mode' => 'rejected', 'batch' => $batchCode, 't' => $tNum, 'start_date' => $sDate]);
            }

            // Pending URL
            if ($tNum && $tNum >= 2 && $sDate) {
                $urls['pending'] = route('hc.tranche', ['mode' => 'pending', 'batch' => $batchCode, 't' => $tNum, 'start_date' => $sDate]);
            }

            $tData['urls'] = $urls;
        }
        unset($tData);

        // Populate current tranche stats with complete URLs
        $curTag = $cfg['current_tag'];
        $cfg['current_stats'] = $cfg['tranches'][$curTag];
    }
    unset($cfg);

    return view('Admin.batch_wise_count', [
        'batches' => $batchConfigs,
    ]);
}

/**
 * Base query for Pending Pool with schema safeguards and filters
 */
private function getPendingPoolQuery(Request $request)
{
    // Schema safeguards: ensure divisions table and btehsils view exist
    try {
        if (!Schema::hasTable('divisions')) {
            DB::statement("
                CREATE TABLE IF NOT EXISTS divisions (
                    id INT PRIMARY KEY,
                    name VARCHAR(50) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            DB::statement("
                INSERT IGNORE INTO divisions (id, name) VALUES
                (1, 'Bahawalpur'), (2, 'Gujranwala'), (3, 'Rawalpindi'),
                (4, 'Dera Ghazi Khan'), (5, 'Lahore'), (6, 'Sahiwal'),
                (7, 'Faisalabad'), (8, 'Multan'), (9, 'Sargodha')
            ");
        }
        if (!Schema::hasTable('btehsils')) {
            DB::statement("
                CREATE OR REPLACE VIEW btehsils AS 
                SELECT id, tname AS name, district_id 
                FROM tehsils
            ");
        }
    } catch (\Exception $e) {
        // Continue if view/table already managed
    }

    $query = DB::table('hc_accounts')
        ->leftJoin('hcboptrans_responses', 'hcboptrans_responses.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftJoin('bdistricts', 'bdistricts.id', '=', 'hc_accounts.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'hc_accounts.tehsil')
        ->leftJoin('divisions', 'divisions.id', '=', 'bdistricts.division_id')
        ->whereNull('hc_accounts.soft_del')
        ->where('hcboptrans_responses.responseCode', '!=', 200)
        ->whereIn('hcboptrans_responses.responseMessage', [
            'ST-CIF163-Status of the customer is deceased',
            'Invalid Customer Data',
            'The provided CNIC is in negative list',
            'AC-VAC18-Customer is deceased'
        ])
        ->where(function ($q) {
            $q->where(function ($sub) {
                $sub->whereIn('hc_accounts.batch_no', ['Batch-1', 'batch-1'])
                    ->where('hc_accounts.trans_send', 'like', '%t4%');
            })->orWhere(function ($sub) {
                $sub->whereIn('hc_accounts.batch_no', ['Batch-2', 'batch-2'])
                    ->where('hc_accounts.trans_send', 'like', '%t4%');
            })->orWhere(function ($sub) {
                $sub->whereIn('hc_accounts.batch_no', ['Batch-3', 'batch-3'])
                    ->where('hc_accounts.trans_send', 'like', 't1%');
            })->orWhere(function ($sub) {
                $sub->whereIn('hc_accounts.batch_no', ['Batch-3-B', 'batch-3-b'])
                    ->where('hc_accounts.trans_send', 'like', 't1%');
            })->orWhereIn('hc_accounts.batch_no', ['SPED-Batch-1', 'sped-batch-1']);
        });

    // Filters
    if ($request->filled('batch')) {
        $query->where('hc_accounts.batch_no', $request->batch);
    }
    if ($request->filled('division')) {
        $query->where('divisions.name', $request->division);
    }
    if ($request->filled('issue')) {
        $query->where('hcboptrans_responses.responseMessage', $request->issue);
    }
    if ($request->filled('search')) {
        $search = trim($request->search);
        $cleanCnic = str_replace('-', '', $search);
        $query->where(function ($q) use ($search, $cleanCnic) {
            $q->where('hc_accounts.cnic', 'like', "%{$cleanCnic}%")
              ->orWhere('hc_accounts.name', 'like', "%{$search}%")
              ->orWhere('hc_accounts.phone', 'like', "%{$search}%");
        });
    }

    return $query;
}

/**
 * Pending Pool Dashboard View
 */
public function pendingPool(Request $request)
{
    $baseQuery = $this->getPendingPoolQuery($request);

    // Summary counts by issue type (unfiltered or base-filtered)
    $statsQuery = clone $baseQuery;
    $issueStats = $statsQuery
        ->select('hcboptrans_responses.responseMessage', DB::raw('count(*) as count'))
        ->groupBy('hcboptrans_responses.responseMessage')
        ->pluck('count', 'responseMessage')
        ->toArray();

    $totalCount = array_sum($issueStats);
    $deceasedCount = ($issueStats['ST-CIF163-Status of the customer is deceased'] ?? 0)
                   + ($issueStats['AC-VAC18-Customer is deceased'] ?? 0);
    $invalidDataCount = $issueStats['Invalid Customer Data'] ?? 0;
    $negativeListCount = $issueStats['The provided CNIC is in negative list'] ?? 0;

    // Paginated list
    $records = $baseQuery
        ->select(
            'divisions.name as Divisions',
            'bdistricts.name as District',
            'tehsils.tname as Tehsil',
            'hc_accounts.name',
            'hc_accounts.cnic',
            'hc_accounts.phone',
            'hc_accounts.batch_no',
            'hc_accounts.address',
            'hc_accounts.cnic_issuedate',
            'hcboptrans_responses.responseMessage as Issue'
        )
        ->orderBy('divisions.name')
        ->orderBy('bdistricts.name')
        ->orderBy('hc_accounts.name')
        ->paginate(50)
        ->withQueryString();

    // Distinct dropdown options
    $batches = ['Batch-1', 'Batch-2', 'Batch-3', 'Batch-3-B', 'SPED-Batch-1'];
    $divisions = ['Bahawalpur', 'Dera Ghazi Khan', 'Faisalabad', 'Gujranwala', 'Lahore', 'Multan', 'Rawalpindi', 'Sahiwal', 'Sargodha'];
    $issues = [
        'Invalid Customer Data',
        'ST-CIF163-Status of the customer is deceased',
        'The provided CNIC is in negative list',
        'AC-VAC18-Customer is deceased'
    ];

    return view('Admin.pending_pool', compact(
        'records',
        'totalCount',
        'deceasedCount',
        'invalidDataCount',
        'negativeListCount',
        'batches',
        'divisions',
        'issues'
    ));
}

/**
 * Export Pending Pool to CSV
 */
public function pendingPoolExport(Request $request)
{
    set_time_limit(0);

    $baseQuery = $this->getPendingPoolQuery($request);

    $records = $baseQuery
        ->select(
            'divisions.name as Divisions',
            'bdistricts.name as District',
            'tehsils.tname as Tehsil',
            'hc_accounts.name',
            'hc_accounts.cnic',
            'hc_accounts.phone',
            'hc_accounts.batch_no',
            'hc_accounts.address',
            'hc_accounts.cnic_issuedate',
            'hcboptrans_responses.responseMessage as Issue'
        )
        ->orderBy('divisions.name')
        ->orderBy('bdistricts.name')
        ->orderBy('hc_accounts.name');

    $filename = 'pending-pool-' . date('Ymd_His') . '.csv';

    return response()->streamDownload(function () use ($records) {
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

        fputcsv($out, [
            '#',
            'Division',
            'District',
            'Tehsil',
            'Name',
            'CNIC',
            'Phone',
            'Batch No',
            'Address',
            'CNIC Issue Date',
            'Issue / Reason'
        ]);

        $i = 1;
        foreach ($records->cursor() as $r) {
            fputcsv($out, [
                $i++,
                $r->Divisions ?? '-',
                $r->District ?? '-',
                $r->Tehsil ?? '-',
                $r->name ?? '-',
                "\t" . ($r->cnic ?? '-'),
                "\t" . ($r->phone ?? '-'),
                $r->batch_no ?? '-',
                $r->address ?? '-',
                $r->cnic_issuedate ?? '-',
                $r->Issue ?? '-'
            ]);
        }
        fclose($out);
    }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
}
}