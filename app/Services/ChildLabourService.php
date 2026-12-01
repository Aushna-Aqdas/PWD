<?php

namespace App\Services;

use App\Models\ChildLabour;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\CCRSUser;

class ChildLabourService
{
    public function getRecordsByType($type)
    {
        $query = ChildLabour::query();

        $userDistrict = Auth::user()->district;


        $query->where('district', $userDistrict)
            ->where(function ($q) {
                $q->whereNull('forwarded')
                    ->orWhere('forwarded', '!=', 'yes');
            })
            ->whereDoesntHave('formBRecord');

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        return $query->latest()->paginate(15);
    }

    public function getAdswUsers()
    {

        $currentUserDistrict = auth()->user()->district;
        $adswRoleId = \DB::connection('ccrs')
            ->table('roles')
            ->where('name', 'ADSW')
            ->value('id');

        $userIds = \DB::connection('ccrs')
            ->table('model_has_roles')
            ->where('role_id', $adswRoleId)
            ->where('model_type', 'App\Models\User')
            ->pluck('model_id');

        return CCRSUser::whereIn('id', $userIds)
            ->whereNotNull('district')
            ->where('district', $currentUserDistrict) 
            ->withCount([
                'childLabourRecords as received_count' => function ($query) {
                    $query->where('forwarded', 'yes');
                },
                'childLabourRecords as pending_count' => function ($query) {
                    $query->where('forwarded', 'yes')
                        ->whereDoesntHave('formBRecord');
                },
                'childLabourRecords as assessed_count' => function ($query) {
                    $query->where('forwarded', 'yes')
                        ->whereHas('formBRecord', function ($q) {
                            $q->whereNull('referral');
                        });
                },
                'childLabourRecords as referred_count' => function ($query) {
                    $query->where('forwarded', 'yes')
                        ->whereHas('formBRecord', function ($q) {
                            $q->whereNotNull('referral');
                        });
                },
                'childLabourRecords as tevta_count' => function ($query) {
                    $query->where('forwarded', 'yes')
                        ->whereHas('formBRecord', function ($q) {
                            $q->where('referral', 'tevta');
                        });
                },
                'childLabourRecords as formal_count' => function ($query) {
                    $query->where('forwarded', 'yes')
                        ->whereHas('formBRecord', function ($q) {
                            $q->where('referral', 'formal');
                        });
                },
                'childLabourRecords as non_formal_count' => function ($query) {
                    $query->where('forwarded', 'yes')
                        ->whereHas('formBRecord', function ($q) {
                            $q->where('referral', 'non-formal');
                        });
                }
            ])
            ->get();
    }

    public function forwardWorker($id, $adId)
    {
        $worker = ChildLabour::findOrFail($id);
        $worker->update([
            'forwarded' => 'yes',
            'ad_id'     => $adId,
        ]);
        return $worker;
    }

    public function updateForwardedAD($id, $adId)
    {
        $worker = ChildLabour::findOrFail($id);

        if ($worker->ad_id == $adId) {
            return [
                'status'  => false,
                'message' => 'This worker is already forwarded to the selected AD.'
            ];
        }

        $worker->update([
            'ad_id'     => $adId,
            'forwarded' => 'yes',
        ]);

        return [
            'status'  => true,
            'message' => 'AD updated successfully.'
        ];
    }

    public function getTotalReceivedRecords()
    {
        $userDistrict = Auth::user()->district;
        return ChildLabour::where('district', $userDistrict)
            ->latest()
            ->paginate(20);
    }

    public function getForwardedYesRecords()
    {
        $userDistrict = Auth::user()->district;
        return ChildLabour::where('district', $userDistrict)
            ->where('forwarded', 'yes')
            ->whereDoesntHave('formBRecord')
            ->latest()
            ->paginate(15);
    }

    public function getDashboardStats()
    {
        $userDistrict = Auth::user()->district;
        return [
            'total'           => ChildLabour::where('district', $userDistrict)->count(),
            'forwarded'       => ChildLabour::where('district', $userDistrict)
                ->where('forwarded', 'yes')
                ->whereDoesntHave('formBRecord')
                ->count(),
            'referred'        => ChildLabour::where('district', $userDistrict)
                ->whereHas('formBRecord', function ($query) {
                    $query->whereNotNull('referral');
                })->count(),
            'newly'           => ChildLabour::where('district', $userDistrict)
                ->whereNull('forwarded')
                ->whereDoesntHave('formBRecord')
                ->count(),
            'assessment_done' => ChildLabour::where('district', $userDistrict)
                ->whereHas('formBRecord', function ($query) {
                    $query->whereNull('referral');
                })->count(),
        ];
    }

    public function getReferredWorkers()
    {
        $userDistrict = Auth::user()->district;
        return ChildLabour::where('district', $userDistrict)
            ->whereHas('formBRecord', function ($query) {
                $query->whereNotNull('referral');
            })
            ->with('formBRecord')
            ->latest()
            ->paginate(15);
    }
}
