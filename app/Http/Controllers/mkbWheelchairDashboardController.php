<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str; // Import Str facade
use Ramsey\Uuid\Uuid; // Import Uuid for unique ID generation
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage; // Add this line
use Illuminate\Http\Request;
use App\Services\ApplicationService;

class mkbWheelchairDashboardController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService
    ) {
    }

    public function show()
    {

        return view('DD.mkbwheelchairdashboard');
    }
    public function mkbSaveSWD(Request $request)
{
    $validated = $request->validate([
        'swd_id' => 'required',
    ]);

    $ids = $request->input('ids', $request->input('id'));
    $ids = is_array($ids) ? $ids : [$ids];

    $updatedCount = DB::connection('mysql11')->table('adwc_applications')
        ->whereIn('id', $ids)
        ->update([
            'swoid' => $request->swd_id,
            'updated_at' => now()
        ]);

    if ($updatedCount > 0) {
        return response()->json([
            'success' => true,
            'updated_count' => $updatedCount
        ]);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Failed to assign SWD or no applicants found.'
        ]);
    }
}
public function mkbViewUsers(Request $request)
{
    try {
        // Get the authenticated user's district ID
        $authUserDistrictId = auth()->user()->district;
        
        // Get the district name from bdistricts table (for display only)
        $districtName = DB::table('bdistricts')
            ->where('id', $authUserDistrictId)
            ->value('name') ?? 'Unknown District';
        
        // Fetch applicants from adwc_applications table
        $applications = DB::connection('mysql11')->table('adwc_applications')
            ->leftJoin('users as swd_users', 'adwc_applications.swoid', '=', 'swd_users.id')
        ->select(
                'adwc_applications.id',
                'adwc_applications.name',
                'adwc_applications.cnic',
                'adwc_applications.phone',
                'adwc_applications.district', // Now an INT
                'adwc_applications.tehsil',
                'adwc_applications.address',
                'adwc_applications.category',
                'adwc_applications.subcategory',
                'adwc_applications.swoid',
                'adwc_applications.check',
                'adwc_applications.remarks',
                'adwc_applications.response', // Added response column
                'adwc_applications.created_at',
                'adwc_applications.updated_at',
                'swd_users.name as swd_name'
            )
->where('adwc_applications.district', ''.$authUserDistrictId)      
->where('adwc_applications.response', 'like', '%Application submitted successfully%')
            ->where(function($query) {
                $query->whereNull('adwc_applications.swoid')
                      ->orWhere('adwc_applications.swoid', '')
                      ->orWhere('adwc_applications.swoid', '0');
            })
            ->orderBy('adwc_applications.created_at', 'desc')
            ->get();
        // Get district and tehsil names for display
        $applications = $applications->map(function ($app) {
            // Get district name
            $districtName = DB::table('bdistricts')
                ->where('id', $app->district)
                ->value('name') ?? 'Unknown District';
                
            // Get tehsil name
            $tehsilName = DB::table('btehsils')
                ->where('id', $app->tehsil)
                ->value('name') ?? 'Unknown Tehsil';
            
            return (object) [
                'id' => $app->id,
                'applicant_id' => $app->id,
                'name' => $app->name,
                'cnic' => $app->cnic,
                'phone' => $app->phone,
                'districtId' => $app->district, // Keep ID for reference
                'districtName' => $districtName,
                'tehsilId' => $app->tehsil,
                'tehsilName' => $tehsilName,
                'address' => $app->address,
                'category' => $app->category,
                'subcategory' => $app->subcategory,
                'swoid' => $app->swoid,
                'swdName' => $app->swd_name,
                'status' => $app->check,
                'remarks' => $app->remarks,
                'response' => $app->response,
                'created_at' => $app->created_at,
                'updated_at' => $app->updated_at,
                'source' => 'ADWC'
            ];
        });

        // Get SWD officers for the current district
        $roles = ['vwc'];
        $swds = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->whereIn('roles.name', $roles)
            ->where('users.district', $authUserDistrictId)
        ->select('users.id', 'users.name')
            ->get();

        $totalCount = $applications->count();
        
        return view('DD.mkbviewusers', compact('districtName', 'applications', 'swds', 'totalCount'));
        
    } catch (\Exception $e) {
        \Log::error('Error in mkbViewUsers: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return view('DD.mkbviewusers', [
            'districtName' => 'Error',
            'applications' => collect(),
            'swds' => collect(),
            'totalCount' => 0
        ]);
    }
}

public function mkbMigrateApplicant(Request $request)
{
    $request->validate([
        'applicant_id' => 'required',
        'migratedistrict' => 'required|integer',
    ]);

    // Note: migratedistrict is now the district ID (integer)
    
    // Get current applicant data
    $applicant = DB::connection('mysql11')->table('adwc_applications')
        ->where('id', $request->applicant_id)
        ->first();

    if (!$applicant) {
        return redirect()->back()->with('error', 'Applicant not found.');
    }

    // Update the adwc_applications table with new district ID
    $updated = DB::connection('mysql11')->table('adwc_applications')
        ->where('id', $request->applicant_id)
        ->update([
            'district' => $request->migratedistrict, // Store as INT
            'swoid' => null,
            'updated_at' => now()
        ]);

    if ($updated) {
        return redirect()->route('mkb.viewUsers')->with('message', 'Applicant migrated successfully.');
    } else {
        return redirect()->back()->with('error', 'Failed to migrate applicant.');
    }
}


 public function mkbVerifiedCases()
    {
        ini_set('max_execution_time', 900);

        $authUserDistrict = auth()->user()->district;

        $users = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->select(
                'users.id',
                'applicants.name',
                'applicants.id as applicant_id',
                'applicants.cnic as cnic',
                'applicants.phone as phone',
                'applicants.email as email',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'ad_verifies.verification_status as verification_status',
                'devices.name as device_name',
                'applicants.swoId as swoId',
                'ad_verifies.source as source',
                // Status columns from assessments
                'assessments.dd_approval',
                'assessments.nac_status',
                'assessments.scrty_status',
                'assessments.dwru_status',
                'assessments.forwarded_by_director',
                'assessments.device_received_status',
                'assessments.device_picture',
                'assessments.thumb_impression'
            )
            ->distinct()
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'Data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->get();
        $users = $this->applicationService->attachVerifierNames($users, 'swoId');

        $combined = $users->map(function ($user) {
            return (object) [
                'id' => $user->applicant_id,
                'name' => $user->name,
                'cnic' => $user->cnic,
                'phone' => $user->phone,
                'email' => $user->email,
                'verification_status' => $user->verification_status,
                'district_name' => $user->district_name,
                'tehsil_name' => $user->tehsil_name,
                'device_name' => $user->device_name,
                'verifier_name' => $user->verifier_name,
                'source' => $user->source,
                // Status values
                'dd_approval' => $user->dd_approval,
                'nac_status' => $user->nac_status,
                'scrty_status' => $user->scrty_status,
                'dwru_status' => $user->dwru_status,
                'forwarded_by_director' => $user->forwarded_by_director,
                'device_received_status' => $user->device_received_status,
                'device_picture' => $user->device_picture,
                'thumb_impression' => $user->thumb_impression
            ];
        });

        $ddDistrict = DB::table('bdistricts')
            ->where('id', auth()->user()->district)
            ->value('name') ?? 'Unknown District';

        $totalApplicants = $combined->count();

        return view('DD.mkbverifiedcases', compact('ddDistrict', 'combined', 'totalApplicants'));
    }

    public function handleMkbAction(Request $request)
    {
        try {
            $validated = $request->validate([
                'applicant_id' => 'required|exists:mysql11.applicants,id',
                'action_type' => 'required|in:mark_received',
                'remarks' => 'nullable|string|max:500',
                'attachments' => 'nullable|array',
                'attachments.*' => 'file|max:5120', // 5MB max per file
            ]);

            $applicantId = $validated['applicant_id'];
            $userId = auth()->id();
            $now = now();

            // Check if assessment record exists
            $assessment = DB::connection('mysql11')->table('assessments')
                ->where('application_id', $applicantId)
                ->first();

            // Set ALL fields in one go
            $updateData = [
                // DD Approval
                'dd_approval' => 'Accepted',
                
                // NAC Committee
                'nac_status' => 'Accept',
                'nac_submitted_by' => $userId,
                'nac_submitted_at' => $now,
                
                // Security Committee
                'scrty_status' => 'Accept',
                'scrty_submitted_by' => $userId,
                'scrty_submitted_at' => $now,
                
                // DWRU Committee
                'dwru_status' => 'Accept',
                'drwc_submitted_by' => $userId,
                'drwc_submitted_at' => $now,
                
                // Forwarding
                'forwarded_by_director' => 'shortlist',
                'forwarded_at' => $now,
                
                // Device Received
                'device_received_status' => 'Received',
                'device_received_date' => $now->toDateString(),
                
                // Meeting dates
                'meeting_date' => $now->toDateString(),
                'drwc_meeting_date' => $now->toDateString(),
                'scrty_meeting_date' => $now->toDateString(),
                
                // Timestamps
                'updated_at' => $now,
                
                // Optional remarks
                'general_pwd_suggestions' => $validated['remarks'] ?? null,
            ];

            // Handle file uploads
            if ($request->hasFile('attachments')) {
                $attachments = $request->file('attachments');
                
                foreach ($attachments as $index => $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $fileName = 'applicant_' . $applicantId . '_' . time() . '_' . $index . '.' . $extension;
                    $filePath = 'attachments/applicant_' . $applicantId . '/' . $fileName;
                    
                    // Store in storage/app/public
                    Storage::disk('public')->putFileAs('attachments/applicant_' . $applicantId, $file, $fileName);
                    
                    // Map to appropriate column based on filename
                    $lowerName = strtolower($originalName);
                    if (str_contains($lowerName, 'device') || str_contains($lowerName, 'picture') || str_contains($lowerName, 'image')) {
                        $updateData['device_picture'] = $filePath;
                    } elseif (str_contains($lowerName, 'thumb') || str_contains($lowerName, 'impression')) {
                        $updateData['thumb_impression'] = $filePath;
                    } else {
                        $updateData['deviceremarks'] = $filePath;
                    }
                }
            }

            if ($assessment) {
                // Update existing record
                DB::connection('mysql11')->table('assessments')
                    ->where('application_id', $applicantId)
                    ->update($updateData);
            } else {
                // Create new record
                $updateData['application_id'] = $applicantId;
                $updateData['created_at'] = $now;
                DB::connection('mysql11')->table('assessments')->insert($updateData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Applicant marked as received with all approvals completed successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Handle MKB Action Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Action failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
