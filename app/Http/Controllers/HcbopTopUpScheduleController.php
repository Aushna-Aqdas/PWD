<?php

namespace App\Http\Controllers;

use App\Services\HcbopTopUpControl;
use App\Services\HcbopBopApiClient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class HcbopTopUpScheduleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:TopUp']);
    }

    public function index()
    {
        Role::firstOrCreate(['name' => 'TopUp', 'guard_name' => 'web']);

        $control = HcbopTopUpControl::get();
        $commandMap = HcbopTopUpControl::commandMap();
        $dateColumns = HcbopTopUpControl::dateColumns();
        $runs = HcbopTopUpControl::getRuns();
        $comboLogs = HcbopTopUpControl::listComboLogs();

        $comboKey = trim((string) request('combo_key', ''));
        if ($comboKey === '') {
            $comboKey = (string) (HcbopTopUpControl::currentComboKey($control) ?? '');
        }
        if ($comboKey === '' && !empty($comboLogs[0]['key'])) {
            $comboKey = $comboLogs[0]['key'];
        }

        $log = $comboKey !== ''
            ? HcbopTopUpControl::readLog(400, null, $comboKey)
            : HcbopTopUpControl::readLog(250, now()->toDateString());
        $apiLog = $comboKey !== ''
            ? HcbopBopApiClient::readApiLog(400, null, $comboKey)
            : HcbopBopApiClient::readApiLog(300, now()->toDateString());

        $selectedComboLabel = null;
        foreach ($comboLogs as $c) {
            if (($c['key'] ?? '') === $comboKey) {
                $selectedComboLabel = $c['label'] ?? $comboKey;
                break;
            }
        }
        if ($selectedComboLabel === null && $comboKey !== '') {
            $selectedComboLabel = $comboKey;
        }

        return view('Admin.hcbop_topup_schedule', compact(
            'control',
            'commandMap',
            'dateColumns',
            'runs',
            'log',
            'apiLog',
            'comboLogs',
            'comboKey',
            'selectedComboLabel'
        ));
    }

    public function previewCount(Request $request)
    {
        $validated = $request->validate([
            'transaction_no' => 'required|integer|min:1|max:12',
            'date' => 'required|string|max:50',
            'batch_no' => 'required|string|max:100',
            'date_column' => ['required', 'string', Rule::in(HcbopTopUpControl::dateColumns())],
        ]);

        try {
            $count = HcbopTopUpControl::countPending(
                (int) $validated['transaction_no'],
                trim($validated['date']),
                trim($validated['batch_no']),
                $validated['date_column']
            );
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 422);
        }

        $map = HcbopTopUpControl::commandMap();
        $txn = (int) $validated['transaction_no'];
        $existing = HcbopTopUpControl::findExistingRun(
            $txn,
            trim($validated['date']),
            trim($validated['batch_no']),
            $validated['date_column']
        );

        return response()->json([
            'success' => true,
            'count' => $count,
            'date' => trim($validated['date']),
            'date_column' => $validated['date_column'],
            'batch_no' => trim($validated['batch_no']),
            'transaction_no' => $txn,
            'command_label' => $map[$txn]['label'] ?? '',
            'already_run' => $existing !== null,
            'existing_run' => $existing,
        ]);
    }

    public function start(Request $request)
    {
        $validated = $request->validate([
            'transaction_no' => 'required|integer|min:1|max:12',
            'date' => 'required|string|max:50',
            'batch_no' => 'required|string|max:100',
            'date_column' => ['required', 'string', Rule::in(HcbopTopUpControl::dateColumns())],
        ]);

        if (HcbopTopUpControl::isRunning()) {
            return back()->with('error', 'TopUp already running. Pehle Stop karein.');
        }

        try {
            $data = HcbopTopUpControl::start(
                (int) $validated['transaction_no'],
                trim($validated['date']),
                trim($validated['batch_no']),
                optional(auth()->user())->email,
                $validated['date_column']
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $comboKey = HcbopTopUpControl::comboKey(
            (int) $data['transaction_no'],
            (string) $data['date'],
            (string) $data['batch_no'],
            (string) $data['date_column']
        );

        // Server pe exec disabled hai — background runner use nahi.
        // Processing yahin + logs poll (har ~5s) se processOnePage.
        try {
            HcbopTopUpControl::processOnePage();
        } catch (\Throwable $e) {
            HcbopTopUpControl::log('WEB PAGE FAIL on start | ' . $e->getMessage());
        }

        $mockNote = HcbopBopApiClient::mockEnabled()
            ? ' | BOP MOCK — dummy Success, DB updates chalenge'
            : '';

        return redirect()
            ->route('hcbop.topup-schedule.index', ['combo_key' => $comboKey])
            ->with(
                'success',
                'Start ho gaya. Count: ' . ($data['total_count'] ?? 0) .
                ' | date=' . $data['date'] .
                ' | column=' . $data['date_column'] .
                ' | batch=' . $data['batch_no'] .
                ' | trans=' . $data['transaction_no'] .
                ' | Page open rakho — har ~5s process hoga. Stop ya remaining 0 pe ruk jayegi.' .
                $mockNote
            );
    }

    public function stop()
    {
        if (!HcbopTopUpControl::isRunning()) {
            return back()->with('error', 'Koi TopUp running nahi hai.');
        }

        $before = HcbopTopUpControl::get();
        $data = HcbopTopUpControl::stop(optional(auth()->user())->email);

        $comboKey = HcbopTopUpControl::currentComboKey($before) ?: HcbopTopUpControl::currentComboKey($data);

        return redirect()
            ->route('hcbop.topup-schedule.index', array_filter(['combo_key' => $comboKey]))
            ->with(
                'success',
                'Stopped. Remaining: ' . ($data['remaining_count'] ?? 0) .
                ', Processed: ' . ($data['processed_count'] ?? 0) . '.'
            );
    }

    public function resume(Request $request)
    {
        $validated = $request->validate([
            'run_id' => 'required|string|max:80',
        ]);

        try {
            $data = HcbopTopUpControl::resume(
                trim($validated['run_id']),
                optional(auth()->user())->email
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $comboKey = HcbopTopUpControl::comboKey(
            (int) $data['transaction_no'],
            (string) $data['date'],
            (string) $data['batch_no'],
            (string) $data['date_column']
        );

        try {
            HcbopTopUpControl::processOnePage();
        } catch (\Throwable $e) {
            HcbopTopUpControl::log('WEB PAGE FAIL on resume | ' . $e->getMessage());
        }

        return redirect()
            ->route('hcbop.topup-schedule.index', ['combo_key' => $comboKey])
            ->with(
                'success',
                'Resume — sirf remaining chalenge. Remaining: ' . ($data['remaining_count'] ?? 0) .
                ' | Processed pehle: ' . ($data['processed_count'] ?? 0) .
                ' | date=' . $data['date'] .
                ' | batch=' . $data['batch_no'] .
                ' | trans=' . $data['transaction_no'] .
                ' | Page open rakho — har ~5s process hoga.'
            );
    }

    public function logs(Request $request)
    {
        $control = HcbopTopUpControl::get();
        if ($control['running'] ?? false) {
            try {
                $pageResult = HcbopTopUpControl::processOnePage();
                $control = $pageResult['control'] ?? $control;
            } catch (\Throwable $e) {
                HcbopTopUpControl::log('WEB PAGE FAIL on poll | ' . $e->getMessage());
            }
            try {
                $control = HcbopTopUpControl::refreshCounts();
            } catch (\Throwable $e) {
                // keep last known counts
            }
        }

        $comboKey = trim((string) $request->query('combo_key', ''));
        if ($comboKey === '') {
            $comboKey = (string) (HcbopTopUpControl::currentComboKey($control) ?? '');
        }

        return response()->json([
            'running' => HcbopTopUpControl::isRunning(),
            'control' => $control,
            'runs' => HcbopTopUpControl::getRuns(),
            'combo_key' => $comboKey,
            'combo_logs' => HcbopTopUpControl::listComboLogs(),
            'mock' => HcbopBopApiClient::mockEnabled(),
            'log' => $comboKey !== ''
                ? HcbopTopUpControl::readLog(400, null, $comboKey)
                : HcbopTopUpControl::readLog(250, now()->toDateString()),
            'api_log' => $comboKey !== ''
                ? HcbopBopApiClient::readApiLog(400, null, $comboKey)
                : HcbopBopApiClient::readApiLog(300, now()->toDateString()),
        ]);
    }
}
