<?php

namespace App\Http\Controllers;

use App\Services\ChildLabourService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CCRSDDController extends Controller
{
    protected $childService;

    public function __construct(ChildLabourService $childService)
    {
        $this->childService = $childService;
    }

    public function index(Request $request)
    {

        $activeTab        = $request->query('type', 'all');
        $workers          = $this->childService->getRecordsByType($activeTab);
        $workers->getCollection()->transform(function ($worker) {
            $worker->district_name = \DB::connection('ccrs')
                ->table('districts')
                ->where('id', $worker->district)
                ->value('name') ?? 'N/A';
            return $worker;
        });
        $totalWorkers     = $workers->total();
        $adswUsers        = $this->childService->getAdswUsers();
        $forwardedWorkers = $this->childService->getForwardedYesRecords();
        $totalRecords     = $this->childService->getTotalReceivedRecords();
        $dashboardStats   = $this->childService->getDashboardStats();
        $workersss        = $this->childService->getReferredWorkers();

        return view('CCRS.DD.dashboard', compact(
            'workers',
            'activeTab',
            'totalWorkers',
            'adswUsers',
            'forwardedWorkers',
            'totalRecords',
            'dashboardStats',
            'workersss'
        ));
    }

    public function approve(Request $request, $id)
    {
        $this->childService->forwardWorker($id, $request->ad_id);
        return redirect()->back()->with('success', 'Worker successfully forwarded!');
    }

    public function updateForwardedAD(Request $request, $id)
    {
        $request->validate([
             'ad_id' => 'required|exists:ccrs.users,id',
        ]);

        $response = $this->childService->updateForwardedAD($id, $request->ad_id);

        if (!$response['status']) {
            return redirect()->back()->with('error', $response['message']);
        }

        return redirect()->back()
            ->with('success', $response['message'])
            ->with('activeSection', 'forwarded_list');
    }
}
