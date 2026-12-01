<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Capture;

class VoluntaryController extends Controller
{
    // ─── Receive voluntary case from VMIS ─────────────────
    public function receive(Request $request)
    {
        // Validate API key
        if ($request->header('X-Api-Key') !== env('VMIS_API_KEY', 'vmis-secret-key')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        try {
            // Update or confirm the capture record status in beggars DB
            $capture = Capture::find($request->capture_id);

            if (!$capture) {
                return response()->json(['success' => false, 'message' => 'Capture not found'], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Case received in DD pending queue',
                'data'    => ['capture_id' => $capture->id, 'status' => $capture->capturing_status]
            ]);

        } catch (\Exception $e) {
            \Log::error('Voluntary receive error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ─── Pending list ──────────────────────────────────────
    public function pending()
    {
        $cases = Capture::voluntaryPending()
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();

        return view('DD.voluntary-pending', compact('cases'));
    }

    // ─── Approved list ─────────────────────────────────────
    public function approved()
    {
        $cases = Capture::voluntaryApproved()
            ->orderBy('dd_decided_at', 'desc')
            ->get()
            ->toArray();

        return view('DD.voluntary-approved', compact('cases'));
    }

    // ─── Rejected list ─────────────────────────────────────
    public function rejected()
    {
        $cases = Capture::voluntaryRejected()
            ->orderBy('dd_decided_at', 'desc')
            ->get()
            ->toArray();

        return view('DD.voluntary-rejected', compact('cases'));
    }

    // ─── Discharge list ────────────────────────────────────
    public function discharge()
    {
        // Discharge requests — approved cases where discharge is pending
        $cases = Capture::voluntaryApproved()
            ->whereNotNull('discharge_requested_at')
            ->where(function($q) {
                $q->where('discharge_status', 'pending_dd_approval')
                  ->orWhere('discharge_status', 'approved');
            })
            ->orderBy('discharge_requested_at', 'desc')
            ->get()
            ->toArray();

        return view('DD.voluntary-discharge', compact('cases'));
    }

    // ─── Approve case ──────────────────────────────────────
    public function approve(Request $request, $id)
    {
        try {
            $capture = Capture::find($id);

            if (!$capture) {
                return response()->json(['success' => false, 'message' => 'Case not found'], 404);
            }

            $capture->status         = 'approved';
            $capture->dd_decided_at  = now();
            $capture->dd_decided_by  = Auth::user()->id;
            $capture->save();

            return response()->json(['success' => true, 'message' => 'Case approved successfully']);

        } catch (\Exception $e) {
            \Log::error('Voluntary approve error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ─── Reject case ───────────────────────────────────────
    public function reject(Request $request, $id)
    {
        $request->validate(['remarks' => 'required|string|max:1000']);

        try {
            $capture = Capture::find($id);

            if (!$capture) {
                return response()->json(['success' => false, 'message' => 'Case not found'], 404);
            }

            $capture->status         = 'rejected';
            $capture->dd_remarks     = $request->remarks;
            $capture->dd_decided_at  = now();
            $capture->dd_decided_by  = Auth::user()->id;
            $capture->save();

            return response()->json(['success' => true, 'message' => 'Case rejected successfully']);

        } catch (\Exception $e) {
            \Log::error('Voluntary reject error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ─── Approve discharge ─────────────────────────────────
    public function approveDischarge(Request $request, $id)
    {
        try {
            $capture = Capture::find($id);

            if (!$capture) {
                return response()->json(['success' => false, 'message' => 'Case not found'], 404);
            }

            $capture->discharge_status     = 'approved';
            $capture->discharge_decided_at = now();
            $capture->discharge_decided_by = Auth::user()->id;
            $capture->save();

            return response()->json(['success' => true, 'message' => 'Discharge approved successfully']);

        } catch (\Exception $e) {
            \Log::error('Discharge approve error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ─── Reject discharge ──────────────────────────────────
    public function rejectDischarge(Request $request, $id)
    {
        $request->validate(['remarks' => 'required|string|max:1000']);

        try {
            $capture = Capture::find($id);

            if (!$capture) {
                return response()->json(['success' => false, 'message' => 'Case not found'], 404);
            }

            $capture->discharge_status     = 'rejected';
            $capture->discharge_remarks    = $request->remarks;
            $capture->discharge_decided_at = now();
            $capture->discharge_decided_by = Auth::user()->id;
            $capture->save();

            return response()->json(['success' => true, 'message' => 'Discharge rejected successfully']);

        } catch (\Exception $e) {
            \Log::error('Discharge reject error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }
}
