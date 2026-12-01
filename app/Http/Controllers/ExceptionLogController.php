<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ExceptionLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50], true)) {
            $perPage = 25;
        }

        $query = DB::table('exception_logs')
            ->select([
                'id',
                'exception_class',
                'message',
                'route',
                'url',
                'method',
                'file',
                'line',
                'user_id',
                'ip_address',
                'input',
                'trace',
                'created_at',
            ])
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('message', 'like', '%' . $search . '%')
                    ->orWhere('url', 'like', '%' . $search . '%')
                    ->orWhere('route', 'like', '%' . $search . '%')
                    ->orWhere('exception_class', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('method_filter')) {
            $query->where('method', $request->method_filter);
        }

        $errors = $query->paginate($perPage)->appends($request->query());

        // Heavy distinct counts — cache so page load na ruke
        $stats = [
            'total' => Cache::remember('exception_logs_stat_total', 60, function () {
                return (int) DB::table('exception_logs')->count();
            }),
            'today' => (int) DB::table('exception_logs')->whereDate('created_at', today())->count(),
            'unique_users' => Cache::remember('exception_logs_stat_users', 300, function () {
                return (int) DB::table('exception_logs')
                    ->whereNotNull('user_id')
                    ->selectRaw('COUNT(DISTINCT user_id) as c')
                    ->value('c');
            }),
            'unique_routes' => Cache::remember('exception_logs_stat_routes', 300, function () {
                return (int) DB::table('exception_logs')
                    ->whereNotNull('route')
                    ->selectRaw('COUNT(DISTINCT route) as c')
                    ->value('c');
            }),
        ];

        return view('Admin.expectionlog', compact('errors', 'stats', 'perPage'));
    }
}
