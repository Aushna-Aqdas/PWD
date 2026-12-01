<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str; // Import Str facade
use Ramsey\Uuid\Uuid; // Import Uuid for unique ID generation
use Carbon\Carbon;

use App\Models\User;
use App\Models\AwarenessForm;
use Dotenv\Exception\ValidationException;
use App\Services\ApplicationService;
use App\Exports\AssignedApplicantsExport;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class viewUserController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService
    ) {
    }
public function getDeviceStats(Request $request)
    {
        try {
            $authUserDistrict = auth()->user()->district;
            $type = $this->applicationService->resolveDdType($request);
            
            $stats = $this->applicationService->getDeviceStatsForDistrict(
                (int) $authUserDistrict, 
                $type
            );
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching device stats: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch device statistics'
            ], 500);
        }
    }
    
public function wheelchairDashboard()
{
    $authUser = auth()->user();
    $authUserDistrict = $authUser->district;

    $type = $this->applicationService->resolveDdType(request());
    extract($this->applicationService->getDashboardStats($type, (int) $authUserDistrict));

    return view('DD.wheelchairdashboard', compact('shortlistedReceivedCount', 'vendorReceivedCount', 'type'));
}

    public function saveSWD(Request $request)
    {
        if ($request->routeIs('mkb.saveSWD')) {
            $request->merge(['type' => 'mkb']);
        }

        $type = $this->applicationService->resolveDdType($request);

        return response()->json($this->applicationService->assignSWO($request, $type));
    }

    public function viewUsers(Request $request)
    {
        $type = $this->applicationService->resolveDdType($request);
        $payload = $this->applicationService->getViewUsersPayload($request, $type);

        $ddDistrict = $payload['districtName'];
        $combined = $payload['combined'];
        $swds = $payload['swds'];
        $users = $payload['applications'];
        $totalCount = $payload['totalCount'];

        return view('DD.view_users', compact('ddDistrict', 'combined', 'swds', 'users', 'totalCount', 'type'));
    }

    public function migrateApplicant(Request $request)
    {
        $type = $this->applicationService->resolveDdType($request);

        if ($type === 'mkb') {
            return $this->applicationService->migrateMkbAdwcDistrict($request);
        }

        return $this->applicationService->migrateGeneralApplicant($request);
    }

    /** Legacy POST URL `/DD/mkb/migrate-applicant` merges channel before dispatch. */
    public function migrateApplicantMkb(Request $request)
    {
        $request->merge(['type' => 'mkb']);

        return $this->migrateApplicant($request);
    }

private function buildAssignedApplicantsQuery($type, $authUserTehsil)
{
    $query = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'users.id',
            'applicants.name',
            'applicants.cnic',
            'applicants.phone',
            'districts.name as district_name',
            'applicants.permanent_address',
            'tehsils.name as tehsil_name',
            'devices.name as device_name',
            'applicants.id as applicant_id',
            'applicants.swoid',
            'applicants.softdel',
            'applicants.parent_device',
            'applicants.device as device_id',
            'ad_verifies.verification_status'
        )
        ->where('applicants.district', $authUserTehsil)
        ->whereNotNull('applicants.swoid')
        ->whereNull('applicants.softdel');

    if ($type !== 'mkb') {
        $query->whereNotNull('applicants.parent_device');
    }

    if ($type === 'mkb') {
        $query->where('applicants.source', ApplicationService::SOURCE_MKB);
    } else {
        $query->where(function($q) {
            $q->whereNull('applicants.source')
              ->orWhere('applicants.source', '')
              ->orWhere('applicants.source', '!=', ApplicationService::SOURCE_MKB);
        });
    }

    return $query;
}

public function viewAssignedApplicants(Request $request)
{
    $authUser = auth()->user();
    if (!$authUser || !$authUser->district) {
        return redirect()->route('login');
    }

    $authUserTehsil = $authUser->district;
    $type = $this->applicationService->resolveDdType($request);

    $assignedApplicants = $this->buildAssignedApplicantsQuery($type, $authUserTehsil)->get();
    $assignedApplicants = $this->applicationService->attachVerifierNames($assignedApplicants, 'swoid');

    $roles = ['vwc'];
    $swds = DB::table('users')
        ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
        ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
        ->whereIn('roles.name', $roles)
        ->where('users.district', $authUserTehsil)
        ->select('users.id', 'users.name')
        ->get();

    $ddDistrict = DB::table('bdistricts')
        ->where('id', auth()->user()->district)
        ->value('name') ?? 'Unknown District';

    $totalCount = $assignedApplicants->count();

    return view('DD.assigned_applicants', compact('ddDistrict', 'assignedApplicants', 'swds', 'totalCount', 'type'));
}

public function exportAssignedApplicantsExcel(Request $request)
{
    $authUser = auth()->user();
    if (!$authUser || !$authUser->district) {
        return redirect()->route('login');
    }

    $authUserTehsil = $authUser->district;
    $type = $this->applicationService->resolveDdType($request);

    $rows = $this->applicationService->attachVerifierNames(
        $this->buildAssignedApplicantsQuery($type, $authUserTehsil)->get(),
        'swoid'
    )
        ->map(function ($item) {
            return [
                'applicant_id' => $item->applicant_id,
                'name' => $item->name,
                'cnic' => $item->cnic,
                'phone' => $item->phone,
                'district_name' => $item->district_name,
                'tehsil_name' => $item->tehsil_name,
                'device_name' => $item->device_name ?: 'N/A',
                'verifier_name' => $item->verifier_name ?: 'Unassigned',
                'verification_status' => $item->verification_status ?: 'Pending',
                'permanent_address' => $item->permanent_address,
            ];
        })
        ->toArray();

    $fileName = 'assigned_applicants_' . ($type === 'mkb' ? 'mkb' : 'general') . '_' . now()->format('Ymd_His') . '.xlsx';

    return Excel::download(new AssignedApplicantsExport($rows), $fileName);
}

    public function revertSWD(Request $request)
    {
        $request->validate([
            'applicant_id' => 'required',
        ]);
 
        $type = $this->applicationService->resolveDdType($request);
        $applicant = DB::connection('mysql11')->table('applicants')->where('id', $request->applicant_id)->first();

        if (! $applicant) {
            return response()->json(['success' => false, 'message' => 'Applicant not found or type mismatch.']);
        }

        $normalizedSource = $this->applicationService->normalizedApplicantSource($applicant->source ?? null);

        if ($type === 'mkb' && $normalizedSource !== ApplicationService::SOURCE_MKB) {
            return response()->json(['success' => false, 'message' => 'Applicant not found or type mismatch.']);
        }

        $updated = DB::connection('mysql11')->table('applicants')
            ->where('id', $request->applicant_id)
            ->update([
                'swoid' => null,
                'assigndate' => null,
                'updated_at' => now()
            ]);

        if ($updated) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to revert assignment.']);
        }
    }

 public function verified_User(Request $request)
{
    ini_set('max_execution_time', 900);

    $authUserTehsil = auth()->user()->district;
    $type = $this->applicationService->resolveDdType($request);

    $users = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.cnic',
            'applicants.phone',
            'applicants.email',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'ad_verifies.verification_status as verification_status',
            'ad_verifies.updated_at as verified_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->where('applicants.district', $authUserTehsil)
        ->whereNotNull('ad_verifies.verification_status')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('assessments')
                ->whereColumn('assessments.application_id', 'applicants.id')
                ->whereNotNull('assessments.dd_approval');
        });
    
    // Filter based on type
    if ($type === 'mkb') {
        $users->where('applicants.source', ApplicationService::SOURCE_MKB);
    } else {
        // For general cases: EXCLUDE MKB sources
        $users->where(function($q) {
            $q->whereNull('applicants.source')
              ->orWhere('applicants.source', '')
              ->orWhere('applicants.source', '!=', ApplicationService::SOURCE_MKB);
        });
    }
    
    $users = $users->orderBy('applicants.id', 'desc')->get();
    $users = $this->applicationService->attachVerifierNames($users, 'swoId');

    $combined = $users->map(function ($user) {
        return (object) [
            'id' => $user->applicant_id,
            'name' => $user->name,
            'cnic' => $user->cnic,
            'phone' => $user->phone,
            'email' => $user->email,
            'verification_status' => $user->verification_status,
            'verified_date' => $user->verified_date,
            'district_name' => $user->district_name,
            'tehsil_name' => $user->tehsil_name,
            'device_name' => $user->device_name,
            'verifier_name' => $user->verifier_name
        ];
    });

    $ddDistrict = DB::table('bdistricts')
        ->where('id', auth()->user()->district)
        ->value('name') ?? 'Unknown District';

    $totalApplicants = $combined->count();

    $swds = DB::table('users')
        ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
        ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
        ->where('roles.name', 'campofficer')
        ->where('users.district', auth()->user()->district)
        ->select('users.*')
        ->get();

    return view('DD.verifiedUser', compact('ddDistrict', 'combined', 'swds', 'totalApplicants', 'type'));
}
    public function handleAction(Request $request)
    {
        try {
            $validated = $request->validate([
                'applicant_id' => 'required|exists:mysql11.applicants,id',
                'action' => 'required|in:accept,reject',
                'application_remarks' => 'nullable|string|max:255',
            ]);

            $type = $this->applicationService->resolveDdType($request);
            $payload = $this->applicationService->handleDdAction([
                'applicant_id' => $validated['applicant_id'],
                'action' => $validated['action'],
                'application_remarks' => $validated['application_remarks'],
            ], $type);

            return response()->json($payload, ($payload['success'] ?? false) ? 200 : 422);
        } catch (\Exception $e) {
            Log::error('Handle Action Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function handleBulkAction(Request $request)
    {
        try {
            $validated = $request->validate([
                'applicant_ids' => 'required|array',
                'applicant_ids.*' => 'exists:mysql11.applicants,id',
                'action' => 'required|in:accept,reject',
                'application_remarks' => 'nullable|string|max:255',
            ]);

            $type = $this->applicationService->resolveDdType($request);
            $payload = $this->applicationService->handleBulkDdAction([
                'applicant_ids' => $validated['applicant_ids'],
                'action' => $validated['action'],
                'application_remarks' => $validated['application_remarks'],
            ], $type);

            if ($payload['success'] ?? false) {
                $payload['updated_count'] = $payload['updated_count'] ?? count($validated['applicant_ids']);
            }

            return response()->json($payload, ($payload['success'] ?? false) ? 200 : 422);
        } catch (\Exception $e) {
            Log::error('Handle Bulk Action Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function handleMkbMarkReceived(Request $request)
    {
        try {
            $payload = $this->applicationService->markReceivedCompleteWorkflow($request);
            $code = ($payload['success'] ?? false) ? 200 : 422;

            return response()->json($payload, $code);
        } catch (\Exception $e) {
            Log::error('MKB mark received Error: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function applicantDetails($id)
    {
        $authUserDistrict = auth()->user()->district;
        $applicant = DB::connection('mysql11')
            ->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->join('provinces', 'applicants.province', '=', 'provinces.id')
            ->join('divisions', 'applicants.division', '=', 'divisions.id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('districts as guardian_districts', 'ad_verifies.guardian_district', '=', 'guardian_districts.id')
            ->leftJoin('tehsils as guardian_tehsils', 'ad_verifies.guardian_tehsil', '=', 'guardian_tehsils.id')
        ->select(
                'users.id',
                'applicants.name',
                'applicants.father_spouse_name',
                'applicants.cnic',
                'applicants.phone',
                'applicants.email',
                'applicants.dob',
                'applicants.gender',
                'applicants.residential_address',
                'applicants.pcrdp_no',
                'applicants.causeofd',
                'applicants.typeofd',
                'applicants.delivery',
                'provinces.name as province_name',
                'tehsils.name as tehsil_name',
                'divisions.name as division_name',
                'applicants.id as applicant_id',
                'ad_verifies.verification_status',
                'ad_verifies.guardian_name',
                'ad_verifies.guardian_cnic',
                'ad_verifies.guardian_phone_no',
                'ad_verifies.remarks',
                'guardian_tehsils.name as guardian_tehsil_name',
                'guardian_districts.name as guardian_district_name'
            )
            ->where('applicants.id', $id)
            ->first();

        $typeOfDisability = \App\Models\Type::find($applicant->typeofd);
        $causeOfDisability = \App\Models\Cause::find($applicant->causeofd);
        $dob = new \Carbon\Carbon($applicant->dob);
        $age = $dob->age;
        $combined = [
            'id' => $applicant->applicant_id,
            'name' => $applicant->name,
            'father_spouse_name' => $applicant->father_spouse_name,
            'cnic' => $applicant->cnic,
            'phone' => $applicant->phone,
            'email' => $applicant->email,
            'dob' => $applicant->dob,
            'gender' => $applicant->gender,
            'residential_address' => $applicant->residential_address,
            'pcrdp_no' => $applicant->pcrdp_no,
            'typeofd' => $typeOfDisability->name ?? 'N/A',
            'causeofd' => $causeOfDisability->name ?? 'N/A',
            'delivery' => $applicant->delivery,
            'province' => $applicant->province_name,
            'tehsil' => $applicant->tehsil_name,
            'division' => $applicant->division_name,
            'verification_status' => $applicant->verification_status,
            'remarks' => $applicant->remarks ?? 'N/A',
            'guardian_name' => $applicant->guardian_name,
            'guardian_cnic' => $applicant->guardian_cnic,
            'guardian_phone_no' => $applicant->guardian_phone_no,
            'guardian_tehsil' => $applicant->guardian_tehsil_name ?? 'N/A',
            'guardian_district' => $applicant->guardian_district_name ?? 'N/A',
            'age' => $age,
        ];
        // dd($combined['id']);
        return view('DD.applicantDetails', compact('combined'));
    }

  public function dd_rejected(Request $request)
{
    $authUserDistrict = auth()->user()->district;
    $type = $this->applicationService->resolveDdType($request);
    
    $dd_rejected = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.nac_status',
            'ad_verifies.created_at as verification_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->distinct()
        ->where('assessments.dd_approval', 'Rejected')
        ->where('applicants.district', $authUserDistrict)
        ->whereNotNull('ad_verifies.verification_status')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device');
    
    // Filter based on type
    if ($type === 'mkb') {
        $dd_rejected->where('applicants.source', ApplicationService::SOURCE_MKB);
    } else {
        // For general cases: EXCLUDE MKB sources
        $dd_rejected->where(function($q) {
            $q->whereNull('applicants.source')
              ->orWhere('applicants.source', '')
              ->orWhere('applicants.source', '!=', ApplicationService::SOURCE_MKB);
        });
    }
    
    $dd_rejected = $dd_rejected->get();
    $dd_rejected = $this->applicationService->attachVerifierNames($dd_rejected, 'swoId');
    $total_count = $dd_rejected->count();
    return view('DD.dd_rejected', compact('dd_rejected', 'total_count', 'type'));
}
    // nac

    public function nac_dashboard(Request $request)
    {
        $type = $this->applicationService->resolveDdType($request);

        return view('DD.nac_dashboard', compact('type'));
    }
public function dd_approved(Request $request)
{
    $authUserDistrict = auth()->user()->district;
    $type = $this->applicationService->resolveDdType($request);
    
    $dd_approved = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.nac_status',
            'ad_verifies.created_at as verification_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->distinct()
        ->where('assessments.dd_approval', 'Accepted')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device');
    
    // Filter based on type
    if ($type === 'mkb') {
        $dd_approved->where('applicants.source', ApplicationService::SOURCE_MKB);
    } else {
        // For general cases: EXCLUDE MKB sources
        $dd_approved->where(function($q) {
            $q->whereNull('applicants.source')
              ->orWhere('applicants.source', '')
              ->orWhere('applicants.source', '!=', ApplicationService::SOURCE_MKB);
        });
    }
    
    $dd_approved = $dd_approved->get();
    $dd_approved = $this->applicationService->attachVerifierNames($dd_approved, 'swoId');
    $total_count = $dd_approved->count();
    return view('DD.dd_approved', compact('dd_approved', 'total_count', 'type'));
}

    public function showMeeting($meetingNumber)
    {
        return $this->getMeetingData($meetingNumber);
    }



    private function getMeetingData($meetingNumber)
    {
        $authUserDistrict = Auth::user()->district;

        \Log::info("Fetching data for Meeting {$meetingNumber}, District: {$authUserDistrict}");

        $type = $this->applicationService->resolveDdType(request());

        $meetingQuery = DB::connection('mysql11')->table('assessments')
            ->join('applicants', 'applicants.id', '=', 'assessments.application_id')
            ->where('applicants.district', $authUserDistrict)
            ->whereNotNull('assessments.meeting_date');

        $this->applicationService->scopeApplicantsByDdType($meetingQuery, $type);

        $meetingDate = $meetingQuery
            ->orderBy('assessments.meeting_date', 'asc')
            ->pluck('assessments.meeting_date')
            ->unique()
            ->skip($meetingNumber - 1)
            ->first();

        \Log::info("Meeting Date for Meeting {$meetingNumber}:", ['meeting_date' => $meetingDate]);

        if (!$meetingDate) {
            \Log::warning("No meeting date found for Meeting {$meetingNumber}, District: {$authUserDistrict}");
            return view('DD.meeting', [
                'meeting' => collect([]),
                'message' => "No meeting date found for Meeting {$meetingNumber}.",
                'meetingNumber' => $meetingNumber,
                'applicantCount' => 0 // Pass zero if no meeting data
            ]);
        }

        $meetingData = $this->getMeetingApplicants($authUserDistrict, $meetingDate);

        // Calculate the count of applicants
        $applicantCount = $meetingData->count();

        \Log::info("Applicants for Meeting {$meetingNumber}:", [
            'applicants' => $meetingData,
            'count' => $applicantCount
        ]);

        if ($meetingData->isEmpty()) {
            \Log::warning("No applicants found for Meeting {$meetingNumber} on {$meetingDate}");
            return view('DD.meeting', [
                'meeting' => collect([]),
                'message' => "No applicants found for Meeting {$meetingNumber} on {$meetingDate}.",
                'meetingNumber' => $meetingNumber,
                'applicantCount' => 0 // Pass zero if no applicants
            ]);
        }

        return view('DD.meeting', [
            'meeting' => $meetingData,
            'meetingNumber' => $meetingNumber,
            'applicantCount' => $applicantCount // Pass the count to the view
        ]);
    }
    private function getMeetingApplicants($district, $meetingDate)
    {
        $validNacStatuses = [
            'Accept',
            'Rejected (Criteria)',
            'Rejected (Correction)',
            'Referred for Therapy',
            'Absent'
        ];

        $type = $this->applicationService->resolveDdType(request());

        $query = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',
                'assessments.meeting_date'
            )
            ->distinct()
            ->whereIn('assessments.nac_status', $validNacStatuses)
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $district)
            ->where('assessments.meeting_date', $meetingDate)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $this->applicationService->scopeApplicantsByDdType($query, $type);

        // Debug: Log the raw SQL query
        \Log::info('Get Meeting Applicants Query:', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);

        return $query->get();
    }

    public function nacAssessment(Request $request, $id)
    {
        $authUserDistrict = Auth::user()->district;

        $applicant = DB::connection('mysql11')
            ->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id',
                'applicants.name',
                'applicants.cnic',
                'applicants.phone',
                'applicants.email',
                'districts.name as district',
                'tehsils.name as tehsil',
                'devices.name as device_name',
                'ad_verifies.verification_status',
                'ad_verifies.remarks',
                'ad_verifies.applicant_certificate',
                'applicants.swoId as swoId',
                'assessments.dd_approval',
                'assessments.application_remarks',
                'assessments.nac_status',
                'assessments.nac_remarks',
                'applicants.cnicfront',
                'applicants.cnicback',
                'applicants.bform',
                'applicants.attestedAttachment',
                'applicants.experienceLetter',
                'applicants.applicant_pic',
                'applicants.assignDate',
                'applicants.source'
            )
            ->where('applicants.id', $id)
            ->where('applicants.district', $authUserDistrict)
            ->first();

        if (!$applicant) {
            return redirect()->route('nac', ['type' => $request->get('type', 'general')])->with('error', 'Applicant not found.');
        }

        $type = $this->applicationService->resolveDdType($request);

        $baseUrl = config('app.attachment_base_url', 'https://adwc.punjab.gov.pk/');
        $combined = (array) $applicant;
        $combined['verifier_name'] = null;
        $combined = (array) $this->applicationService->attachVerifierNameToRow((object) $combined, 'swoId');

        $combined['cnicfront'] = $combined['cnicfront'] ? $baseUrl . 'upload/applicants/cnicfront/' . $combined['cnicfront'] : null;
        $combined['cnicback'] = $combined['cnicback'] ? $baseUrl . 'upload/applicants/cnicback/' . $combined['cnicback'] : null;
        $combined['bform'] = $combined['bform'] ? $baseUrl . 'upload/applicants/bform/' . $combined['bform'] : null;
        $combined['attestedAttachment'] = $combined['attestedAttachment'] ? $baseUrl . 'upload/applicants/educationdocs/' . $combined['attestedAttachment'] : null;
        $combined['experienceLetter'] = $combined['experienceLetter'] ? $baseUrl . 'upload/applicants/experiencedocs/' . $combined['experienceLetter'] : null;
        $combined['applicant_pic'] = $combined['applicant_pic'] ? $baseUrl . 'upload/applicants/profileimg/' . $combined['applicant_pic'] : null;
        $combined['applicant_certificate'] = $combined['applicant_certificate'] ? $baseUrl . 'upload/applicants/educationdocs/' . $combined['applicant_certificate'] : null;

        return view('DD.nac_assessment', compact('combined', 'type'));
    }

    public function nac(Request $request)
    {
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Please login to access NAC.');
        }

        $authUserDistrict = auth()->user()->district;
        $type = $this->applicationService->resolveDdType($request);
        $approvedApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dd_approval',
                'assessments.nac_status',
                'ad_verifies.created_at as verification_date',
                'devices.name as device_name',
                'applicants.swoId as swoId',
                'applicants.pmt_score',
                'applicants.source'
            )
            ->distinct()
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->where(function ($query) {
                $query->where('assessments.dd_approval', 'Accepted');
            })
            ->where(function ($query) {
                $query->whereNull('assessments.nac_status')
                    ->orWhere('assessments.nac_status', '=', 'absent')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('assessments.nac_status', '=', 'Rejected (Correction)')
                            ->where('assessments.data_correction_check', '=', 1);
                    });
            })
            // ->whereNotNull('ad_verifies.verification_status')
            ;
        $this->applicationService->scopeApplicantsByDdType($approvedApplicants, $type);
        $approvedApplicants = $approvedApplicants->get();
        $approvedApplicants = $this->applicationService->attachVerifierNames($approvedApplicants, 'swoId');

        return view('DD.nac', compact('approvedApplicants', 'type'));
    }

    public function nacSubmit(Request $request)
    {
        try {
            // Validation rules
            $validated = $request->validate([
                'general_pwd_suggestions' => 'required|string|min:10|max:500',

                'meeting_date' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                    'after_or_equal:2020-01-01',
                ],

                'special_remarks' => 'required|string|min:10|max:500',

                'minutes_of_meeting' => 'required|file|mimes:pdf|max:102400|min:10',

                'applicants' => 'required|json',

                'convener-name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[a-zA-Z\s]+$/',
                ],
                'convener-cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/',
                ],

                'secretary-name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[a-zA-Z\s]+$/',
                ],
                'secretary-cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/', // Only digits allowed
                    // Removed the 'unique' rule to allow the same CNIC across assessments
                ],

                // Optional member fields (unchanged)
                'ent_specialist_name' => 'nullable|string',
                'ent_specialist_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'ent_specialist_remark' => 'nullable|string',
                'orthopedic_consultant_name' => 'nullable|string',
                'orthopedic_consultant_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'orthopedic_consultant_remark' => 'nullable|string',
                'secretary_nac_name' => 'nullable|string',
                'secretary_nac_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'secretary_nac_remark' => 'nullable|string',
                'pediatrics_consultant_name' => 'nullable|string',
                'pediatrics_consultant_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'pediatrics_consultant_remark' => 'nullable|string',
                'behavioral_therapist_name' => 'nullable|string',
                'behavioral_therapist_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'behavioral_therapist_remark' => 'nullable|string',
                'speech_pathologist_name' => 'nullable|string',
                'speech_pathologist_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'speech_pathologist_remark' => 'nullable|string',
            ]);

            // Decode applicants JSON
            $applicants = json_decode($request->input('applicants'), true);
            if (!$applicants || !is_array($applicants)) {
                return response()->json(['success' => false, 'message' => 'Invalid applicants data'], 422);
            }

            $typeDd = $this->applicationService->resolveDdType($request);

            // Validate applicants structure
            $validStatuses = [
                'Accept',
                'Rejected (Criteria)',
                'Rejected (Correction)',
                'Referred for Therapy',
                'Absent'
            ];
            foreach ($applicants as $index => $applicant) {
                // Check if required fields are present
                if (!isset($applicant['id']) || !isset($applicant['status'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index $index is missing required fields (id or status)."
                    ], 422);
                }

                $srcRow = DB::connection('mysql11')->table('applicants')->where('id', $applicant['id'])->first();
                if (! $srcRow) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index {$index} is not valid for the selected dashboard channel.",
                    ], 422);
                }
                $rowChannel = $this->applicationService->normalizedApplicantSource($srcRow->source ?? null);
                if ($typeDd === 'mkb' && $rowChannel !== ApplicationService::SOURCE_MKB) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index {$index} is not valid for the selected dashboard channel.",
                    ], 422);
                }

                // Validate status
                if (!in_array($applicant['status'], $validStatuses)) {
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid status for applicant at index $index: {$applicant['status']}"
                    ], 422);
                }

                // PMT gate: Accept cannot proceed unless score <= 45 (device handover exempt elsewhere)
                if ($applicant['status'] === 'Accept') {
                    $pmtGate = $this->applicationService->checkApplicantPmtGate((int) $applicant['id']);
                    if (! ($pmtGate['allowed'] ?? false)) {
                        $applicantCnic = $applicant['cnic'] ?? ($srcRow->cnic ?? ($pmtGate['cnic'] ?? null));
                        $ident = !empty($applicantCnic) ? "CNIC {$applicantCnic}" : "applicant ID {$applicant['id']}";
                        return response()->json([
                            'success' => false,
                            'message' => "PMT blocked applicant {$ident}: " . ($pmtGate['message'] ?? 'PMT not exist'),
                        ], 422);
                    }
                }

                // Validate remarks for Rejected or Referred statuses
                if (str_contains($applicant['status'], 'Rejected') || $applicant['status'] === 'Referred for Therapy') {
                    if (!isset($applicant['remarks']) || empty(trim($applicant['remarks']))) {
                        return response()->json([
                            'success' => false,
                            'message' => "Remarks are required for applicant at index $index with status {$applicant['status']}"
                        ], 422);
                    }
                    // Ensure remarks are within a reasonable length
                    if (strlen($applicant['remarks']) < 10 || strlen($applicant['remarks']) > 500) {
                        return response()->json([
                            'success' => false,
                            'message' => "Remarks for applicant at index $index must be between 10 and 500 characters."
                        ], 422);
                    }
                }
            }

            // Store the minutes of meeting file
            $file = $request->file('minutes_of_meeting');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('minutes', $fileName, 'public');

            // Process each applicant
            foreach ($applicants as $applicant) {
                $status = $applicant['status'];
                $remarks = $applicant['remarks'] ?? null;

                // Only set remarks for Rejected or Referred statuses
                $assessmentRemarks = null;
                if (str_contains($status, 'Rejected') || $status === 'Referred for Therapy') {
                    $assessmentRemarks = $remarks;
                }

                // Update assessments table
                $updated = DB::connection('mysql11')
                    ->table('assessments')
                    ->where('application_id', $applicant['id'])
                    ->update([
                        'nac_status' => $status,
                        'nac_assessment_remarks' => $assessmentRemarks,
                        'general_pwd_suggestions' => $request->general_pwd_suggestions,
                        'meeting_date' => $request->meeting_date,
                        'nac_special_remarks' => $request->special_remarks,
                        'minutes_of_meeting' => $filePath,
                        'updated_at' => now(),
                        'nac_submitted_at' => now(),
                        'nac_submitted_by' => auth()->user()->id,
                    ]);

                if ($updated === 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Assessment record not found for applicant ID: ' . $applicant['id']
                    ], 422);
                }

                // Fetch assessment ID
                $assessment = DB::connection('mysql11')
                    ->table('assessments')
                    ->where('application_id', $applicant['id'])
                    ->first();

                if (!$assessment) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to retrieve assessment for applicant ID: ' . $applicant['id']
                    ], 500);
                }

                $assessmentId = $assessment->id;

                // Define committee members (some fields are optional)
                $members = [
                    'ent_specialist' => [
                        'name' => $request->ent_specialist_name,
                        'cnic' => $request->ent_specialist_cnic,
                        'remarks' => $request->ent_specialist_remark,
                        'department' => 'ENT',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'orthopedic_consultant' => [
                        'name' => $request->orthopedic_consultant_name,
                        'cnic' => $request->orthopedic_consultant_cnic,
                        'remarks' => $request->orthopedic_consultant_remark,
                        'department' => 'Orthopedics',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'secretary_nac' => [
                        'name' => $request->secretary_nac_name,
                        'cnic' => $request->secretary_nac_cnic,
                        'remarks' => $request->secretary_nac_remark,
                        'department' => 'Administration',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'pediatrics_consultant' => [
                        'name' => $request->pediatrics_consultant_name,
                        'cnic' => $request->pediatrics_consultant_cnic,
                        'remarks' => $request->pediatrics_consultant_remark,
                        'department' => 'Pediatrics',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'behavioral_therapist' => [
                        'name' => $request->behavioral_therapist_name,
                        'cnic' => $request->behavioral_therapist_cnic,
                        'remarks' => $request->behavioral_therapist_remark,
                        'department' => 'Psychology',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'speech_pathologist' => [
                        'name' => $request->speech_pathologist_name,
                        'cnic' => $request->speech_pathologist_cnic,
                        'remarks' => $request->speech_pathologist_remark,
                        'department' => 'Speech Therapy',
                        'meeting_date' => $request->meeting_date,
                    ],
                ];

                // Insert or update NAC members (only if data is provided)
                foreach ($members as $title => $data) {
                    if ($data['name'] || $data['cnic'] || $data['remarks']) {
                        DB::connection('mysql11')
                            ->table('nac_members')
                            ->updateOrInsert(
                                ['cnic' => $data['cnic'], 'assessment_id' => $assessmentId],
                                [
                                    'title' => str_replace('_', ' ', ucwords($title)),
                                    'name' => $data['name'],
                                    'designation' => 'Member',
                                    'department' => $data['department'],
                                    'remarks' => $data['remarks'],
                                    'meeting_date' => $data['meeting_date'],
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]
                            );
                    }
                }

                // Handle Convener (mandatory)
                DB::connection('mysql11')
                    ->table('nac_members')
                    ->updateOrInsert(
                        ['cnic' => $request->input('convener-cnic'), 'assessment_id' => $assessmentId],
                        [
                            'title' => 'Medical Superintendent DHQ / Teaching Hospital',
                            'name' => $request->input('convener-name'),
                            'designation' => 'Convener',
                            'department' => 'Hospital',
                            'remarks' => null,
                            'meeting_date' => $request->meeting_date,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );

                // Handle Secretary (mandatory)
                DB::connection('mysql11')
                    ->table('nac_members')
                    ->updateOrInsert(
                        ['cnic' => $request->input('secretary-cnic'), 'assessment_id' => $assessmentId],
                        [
                            'title' => 'Deputy Director, SW & BM',
                            'name' => $request->input('secretary-name'),
                            'designation' => 'Secretary/Member',
                            'department' => 'Social Welfare',
                            'remarks' => null,
                            'meeting_date' => $request->meeting_date,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
            }

            return response()->json(['success' => true, 'message' => 'NAC assessment submitted successfully']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function nacRejectedByCriteria()
    {
        $authUserDistrict = auth()->user()->district;
        $rejectedApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')

            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',

            )

            ->distinct()
            ->where('assessments.nac_status', 'Rejected (Criteria)')
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($rejectedApplicants, $type);

        $rejectedApplicants = $rejectedApplicants->get();

        return view('DD.nac_rejected_by_criteria', compact('rejectedApplicants'));
    }

    public function correctionrequired()
    {
        $authUserDistrict = auth()->user()->district;
        $rejectedApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',

            )

            ->distinct()
            ->where('assessments.nac_status', 'Rejected (Correction)')
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $authUserDistrict)
            // ->whereNotNull('ad_verifies.verification_status')
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($rejectedApplicants, $type);

        $rejectedApplicants = $rejectedApplicants->get();
        return view('DD.correctionrequired', compact('rejectedApplicants'));
    }

    public function referedTherapy()
    {

        $authUserDistrict = auth()->user()->district;
        $referedTherapy = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')

            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',
            )
            ->distinct()
            ->where('assessments.nac_status', 'Reffered for Therapy')
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            // ->whereNotNull('ad_verifies.verification_status')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($referedTherapy, $type);

        $referedTherapy = $referedTherapy->get();
        return view('DD.referedTherapy', compact('referedTherapy'));
    }

    public function absentNAC()
    {

        $authUserDistrict = auth()->user()->district;
        $absentApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',
            )
            ->distinct()
            ->where('applicants.district', $authUserDistrict)
            ->where('assessments.dd_approval', 'Accepted')
            ->where('assessments.nac_status', 'Absent')
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');
            // ->whereNotNull('ad_verifies.verification_status');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($absentApplicants, $type);

        $absentApplicants = $absentApplicants->get();

        return view('DD.absentNAC', compact('absentApplicants'));
    }

    // dwrc

    public function dwruDashboard(Request $request)
    {
        $type = $this->applicationService->resolveDdType($request);

        return view('DD.dwruDashboard', compact('type'));
    }

    public function dwru(Request $request)
    {
        $authUserDistrict = auth()->user()->district;
        $type = $this->applicationService->resolveDdType($request);
        $approvedApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dd_approval',
                'assessments.nac_status',
                'assessments.dwru_status',
                'ad_verifies.created_at as verification_date',
                'devices.name as device_name',
                'applicants.swoId as swoId',
                'applicants.pmt_score',
                'applicants.source'
            )
            ->distinct()
            ->where('assessments.dd_approval', 'Accepted')
            ->where('assessments.scrty_status', 'Accept')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->where(function ($query) {
                $query->whereNull('assessments.dwru_status')
                    ->orWhere('assessments.dwru_status', '=', 'absent')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('assessments.dwru_status', '=', 'Rejected (Correction)')
                            ->where('assessments.data_correction_check', '=', 1);
                    });
            })
        ;
        $this->applicationService->scopeApplicantsByDdType($approvedApplicants, $type);
        $approvedApplicants = $approvedApplicants->get();
        $approvedApplicants = $this->applicationService->attachVerifierNames($approvedApplicants, 'swoId');

        return view('DD.dwru', compact('approvedApplicants', 'type'));
    }

    public function dwruSubmit(Request $request)
    {
        try {
            // Validation rules (unchanged)
            $validated = $request->validate([
                'general_pwd_suggestions' => 'required|string|min:10|max:500',
                'meeting_date' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                    'after_or_equal:2020-01-01',
                ],
                'special_remarks' => 'required|string|min:10|max:500',
                'total_appeals_received' => 'required|integer|min:0|max:1000',
                'appeals_addressed_referred' => [
                    'required',
                    'integer',
                    'min:0',
                    'max:1000',
                    function ($attribute, $value, $fail) use ($request) {
                        $totalAppeals = $request->input('total_appeals_received');
                        if ($value > $totalAppeals) {
                            $fail('The number of appeals addressed and referred cannot exceed the total number of appeals received.');
                        }
                    },
                ],
                'appeals_remarks' => 'nullable|string|min:10|max:500',
                'dwru_minutes_of_meeting' => 'required|file|mimes:pdf|max:10240|min:10',
                'applicants' => 'required|json',
                'chairperson-name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[a-zA-Z\s]+$/',
                ],
                'chairperson-cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/',
                ],
                'secretary-name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[a-zA-Z\s]+$/',
                ],
                'secretary-cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/',
                ],
                // Optional member fields (unchanged)
                'zakat_officer_name' => 'nullable|string',
                'zakat_officer_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'zakat_officer_remark' => 'nullable|string',
                'tevta_manager_name' => 'nullable|string',
                'tevta_manager_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'tevta_manager_remark' => 'nullable|string',
                'healthcare_head_name' => 'nullable|string',
                'healthcare_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'healthcare_head_remark' => 'nullable|string',
                'school_education_head_name' => 'nullable|string',
                'school_education_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'school_education_head_remark' => 'nullable|string',
                'sports_head_name' => 'nullable|string',
                'sports_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'sports_head_remark' => 'nullable|string',
                'industries_head_name' => 'nullable|string',
                'industries_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'industries_head_remark' => 'nullable|string',
                'labour_head_name' => 'nullable|string',
                'labour_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'labour_head_remark' => 'nullable|string',
                'special_education_head_name' => 'nullable|string',
                'special_education_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'special_education_head_remark' => 'nullable|string',
                'social_worker_name' => 'nullable|string',
                'social_worker_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'social_worker_remark' => 'nullable|string',
                'parent_rep_name' => 'nullable|string',
                'parent_rep_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'parent_rep_remark' => 'nullable|string',
                'local_gov_rep_name' => 'nullable|string',
                'local_gov_rep_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'local_gov_rep_remark' => 'nullable|string',
            ]);

            // Decode applicants JSON (unchanged)
            $applicants = json_decode($request->input('applicants'), true);
            if (!$applicants || !is_array($applicants)) {
                return response()->json(['success' => false, 'message' => 'Invalid applicants data'], 422);
            }

            $typeDd = $this->applicationService->resolveDdType($request);

            // Validate applicants structure (unchanged)
            $validStatuses = ['Accept', 'Rejected (Criteria)', 'Rejected (Correction)', 'Referred for Therapy', 'Absent'];
            foreach ($applicants as $index => $applicant) {
                if (!isset($applicant['id']) || !isset($applicant['status'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index $index is missing required fields (id or status)."
                    ], 422);
                }

                $srcRow = DB::connection('mysql11')->table('applicants')->where('id', $applicant['id'])->first();
                if (! $srcRow) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index {$index} is not valid for the selected dashboard channel.",
                    ], 422);
                }
                $rowChannel = $this->applicationService->normalizedApplicantSource($srcRow->source ?? null);
                if ($typeDd === 'mkb' && $rowChannel !== ApplicationService::SOURCE_MKB) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index {$index} is not valid for the selected dashboard channel.",
                    ], 422);
                }

                if (!in_array($applicant['status'], $validStatuses)) {
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid status for applicant at index $index: {$applicant['status']}"
                    ], 422);
                }

                if ($applicant['status'] === 'Accept') {
                    $pmtGate = $this->applicationService->checkApplicantPmtGate((int) $applicant['id']);
                    if (! ($pmtGate['allowed'] ?? false)) {
                        $applicantCnic = $applicant['cnic'] ?? ($srcRow->cnic ?? ($pmtGate['cnic'] ?? null));
                        $ident = !empty($applicantCnic) ? "CNIC {$applicantCnic}" : "applicant ID {$applicant['id']}";
                        return response()->json([
                            'success' => false,
                            'message' => "PMT blocked applicant {$ident}: " . ($pmtGate['message'] ?? 'PMT not exist'),
                        ], 422);
                    }
                }

                if (str_contains($applicant['status'], 'Rejected') || $applicant['status'] === 'Referred for Therapy') {
                    if (!isset($applicant['remarks']) || empty(trim($applicant['remarks']))) {
                        return response()->json([
                            'success' => false,
                            'message' => "Remarks are required for applicant at index $index with status {$applicant['status']}"
                        ], 422);
                    }
                    if (strlen($applicant['remarks']) < 10 || strlen($applicant['remarks']) > 500) {
                        return response()->json([
                            'success' => false,
                            'message' => "Remarks for applicant at index $index must be between 10 and 500 characters."
                        ], 422);
                    }
                }
            }

            // Store the DWRU minutes of meeting file (unchanged)
            $file = $request->file('dwru_minutes_of_meeting');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('dwru_minutes', $fileName, 'public');

            // Process each applicant
            foreach ($applicants as $applicant) {
                $status = $applicant['status'];
                $remarks = $applicant['remarks'] ?? null;

                $assessmentRemarks = null;
                if (str_contains($status, 'Rejected') || $status === 'Referred for Therapy') {
                    $assessmentRemarks = $remarks;
                }

                $updated = DB::connection('mysql11')
                    ->table('assessments')
                    ->where('application_id', $applicant['id'])
                    ->update([
                        'dwru_status' => $status,
                        'dwru_assessment_remarks' => $assessmentRemarks,
                        'general_pwd_suggestions' => $request->general_pwd_suggestions,
                        'dwru_meeting_date' => $request->meeting_date, // Save in dwru_meeting_date for assessments
                        'dwru_special_remarks' => $request->special_remarks,
                        'total_appeals_received' => $request->total_appeals_received,
                        'appeals_addressed_referred' => $request->appeals_addressed_referred,
                        'appeals_remarks' => $request->appeals_remarks,
                        'dwru_minutes_of_meeting' => $filePath,
                        'updated_at' => now(),
                        'dwru_submitted_at' => now(),
                        'dwru_submitted_by' => auth()->user()->id,
                    ]);

                if ($updated === 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Assessment record not found for applicant ID: ' . $applicant['id']
                    ], 422);
                }

                $assessment = DB::connection('mysql11')
                    ->table('assessments')
                    ->where('application_id', $applicant['id'])
                    ->first();

                if (!$assessment) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to retrieve assessment for applicant ID: ' . $applicant['id']
                    ], 500);
                }

                $assessmentId = $assessment->id;

                // Define committee members with meeting_date (existing column in dwru_members)
                $members = [
                    'zakat_officer' => [
                        'name' => $request->zakat_officer_name,
                        'cnic' => $request->zakat_officer_cnic,
                        'remarks' => $request->zakat_officer_remark,
                        'department' => 'Zakat',
                        'meeting_date' => $request->meeting_date, // Use existing meeting_date column
                    ],
                    'tevta_manager' => [
                        'name' => $request->tevta_manager_name,
                        'cnic' => $request->tevta_manager_cnic,
                        'remarks' => $request->tevta_manager_remark,
                        'department' => 'TEVTA',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'healthcare_head' => [
                        'name' => $request->healthcare_head_name,
                        'cnic' => $request->healthcare_head_cnic,
                        'remarks' => $request->healthcare_head_remark,
                        'department' => 'Healthcare',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'school_education_head' => [
                        'name' => $request->school_education_head_name,
                        'cnic' => $request->school_education_head_cnic,
                        'remarks' => $request->school_education_head_remark,
                        'department' => 'School Education',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'sports_head' => [
                        'name' => $request->sports_head_name,
                        'cnic' => $request->sports_head_cnic,
                        'remarks' => $request->sports_head_remark,
                        'department' => 'Sports',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'industries_head' => [
                        'name' => $request->industries_head_name,
                        'cnic' => $request->industries_head_cnic,
                        'remarks' => $request->industries_head_remark,
                        'department' => 'Industries',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'labour_head' => [
                        'name' => $request->labour_head_name,
                        'cnic' => $request->labour_head_cnic,
                        'remarks' => $request->labour_head_remark,
                        'department' => 'Labour',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'special_education_head' => [
                        'name' => $request->special_education_head_name,
                        'cnic' => $request->special_education_head_cnic,
                        'remarks' => $request->special_education_head_remark,
                        'department' => 'Special Education',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'social_worker' => [
                        'name' => $request->social_worker_name,
                        'cnic' => $request->social_worker_cnic,
                        'remarks' => $request->social_worker_remark,
                        'department' => 'Social Welfare',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'parent_rep' => [
                        'name' => $request->parent_rep_name,
                        'cnic' => $request->parent_rep_cnic,
                        'remarks' => $request->parent_rep_remark,
                        'department' => 'Parent Representative',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'local_gov_rep' => [
                        'name' => $request->local_gov_rep_name,
                        'cnic' => $request->local_gov_rep_cnic,
                        'remarks' => $request->local_gov_rep_remark,
                        'department' => 'Local Government',
                        'meeting_date' => $request->meeting_date,
                    ],
                ];

                foreach ($members as $title => $data) {
                    if ($data['name'] || $data['cnic'] || $data['remarks']) {
                        DB::connection('mysql11')
                            ->table('dwru_members')
                            ->updateOrInsert(
                                ['cnic' => $data['cnic'], 'assessment_id' => $assessmentId],
                                [
                                    'title' => str_replace('_', ' ', ucwords(str_replace('_rep', '', $title))),
                                    'name' => $data['name'],
                                    'designation' => in_array($title, ['social_worker', 'parent_rep', 'local_gov_rep']) ? 'Non-Official Member' : 'Member',
                                    'department' => $data['department'],
                                    'remarks' => $data['remarks'],
                                    'meeting_date' => $data['meeting_date'], // Use existing meeting_date column
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]
                            );
                    }
                }

                DB::connection('mysql11')
                    ->table('dwru_members')
                    ->updateOrInsert(
                        ['cnic' => $request->input('chairperson-cnic'), 'assessment_id' => $assessmentId],
                        [
                            'title' => 'Deputy Director / Secretary DWRU Social Welfare & Bait-ul-Maal',
                            'name' => $request->input('chairperson-name'),
                            'designation' => 'Convener',
                            'department' => 'Social Welfare',
                            'remarks' => null,
                            'meeting_date' => $request->meeting_date, // Use existing meeting_date column
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );

                DB::connection('mysql11')
                    ->table('dwru_members')
                    ->updateOrInsert(
                        ['cnic' => $request->input('secretary-cnic'), 'assessment_id' => $assessmentId],
                        [
                            'title' => 'Assistant Director Social Welfare & Bait-ul-Maal',
                            'name' => $request->input('secretary-name'),
                            'designation' => 'Secretary',
                            'department' => 'Social Welfare',
                            'remarks' => null,
                            'meeting_date' => $request->meeting_date, // Use existing meeting_date column
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
            }

            return response()->json(['success' => true, 'message' => 'DWRU assessment submitted successfully']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function dwruAssessment($id)
    {
        $authUserDistrict = Auth::user()->district;

        $applicant = DB::connection('mysql11')
            ->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id',
                'applicants.name',
                'applicants.cnic',
                'applicants.phone',
                'applicants.email',
                'districts.name as district',
                'tehsils.name as tehsil',
                'devices.name as device_name',
                'ad_verifies.verification_status',
                'ad_verifies.applicant_certificate',
                'applicants.swoId as swoId',
                'assessments.dd_approval',
                'assessments.application_remarks',
                'assessments.nac_status',
                'assessments.nac_remarks',
                'applicants.cnicfront',
                'applicants.cnicback',
                'applicants.bform',
                'applicants.attestedAttachment',
                'applicants.experienceLetter',
                'applicants.applicant_pic',
                'applicants.assignDate',
                'applicants.source'
            )
            ->where('applicants.id', $id)
            ->where('applicants.district', $authUserDistrict)
            ->first();

        if (!$applicant) {
            return redirect()->route('nac')->with('error', 'Applicant not found.');
        }

        $baseUrl = config('app.attachment_base_url', 'https://adwc.punjab.gov.pk/');
        $combined = (array) $this->applicationService->attachVerifierNameToRow($applicant, 'swoId');

        // Construct full URLs for attachments using specific subdirectories
        $combined['cnicfront'] = $combined['cnicfront'] ? $baseUrl . 'upload/applicants/cnicfront/' . $combined['cnicfront'] : null;
        $combined['cnicback'] = $combined['cnicback'] ? $baseUrl . 'upload/applicants/cnicback/' . $combined['cnicback'] : null;
        $combined['bform'] = $combined['bform'] ? $baseUrl . 'upload/applicants/bform/' . $combined['bform'] : null;
        $combined['attestedAttachment'] = $combined['attestedAttachment'] ? $baseUrl . 'upload/applicants/educationdocs/' . $combined['attestedAttachment'] : null;
        $combined['experienceLetter'] = $combined['experienceLetter'] ? $baseUrl . 'upload/applicants/experiencedocs/' . $combined['experienceLetter'] : null;
        $combined['applicant_pic'] = $combined['applicant_pic'] ? $baseUrl . 'upload/applicants/profileimg/' . $combined['applicant_pic'] : null;
        $combined['applicant_certificate'] = $combined['applicant_certificate'] ? $baseUrl . 'upload/applicants/educationdocs/' . $combined['applicant_certificate'] : null;

        return view('DD.dwru_assessment', compact('combined'));
    }

    public function nacApproved()
    {
        $authUserDistrict = auth()->user()->district;
        $nacApproved = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dd_approval',
                'assessments.nac_status',
                'ad_verifies.created_at as verification_date',
                'devices.name as device_name',
                'assessments.meeting_date as meeting_date',
                'applicants.swoId as swoId'
            )
            ->distinct()
            ->where('assessments.nac_status', 'Accept')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('assessments.scrty_status')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->get();
        $nacApproved = $this->applicationService->attachVerifierNames($nacApproved, 'swoId');
        $total_count = $nacApproved->count();
        return view('DD.nacApproved', compact('nacApproved', 'total_count'));
    }

    public function dwruRejectedCorrection()
    {
        $authUserDistrict = auth()->user()->district;
        $dwruRejectedCorrection = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dwru_status',
            )
            ->distinct()
            ->where('assessments.dwru_status', 'Rejected (Correction)')
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($dwruRejectedCorrection, $type);

        $dwruRejectedCorrection = $dwruRejectedCorrection->get();

        return view('DD.dwruRejectedCorrection', compact('dwruRejectedCorrection'));
    }

    public function dwruRejectedCriteria()
    {
        $authUserDistrict = auth()->user()->district;
        $dwruRejectedCriteria = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dwru_status',
            )
            ->distinct()
            ->where('assessments.dwru_status', 'Rejected (Criteria)')
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($dwruRejectedCriteria, $type);

        $dwruRejectedCriteria = $dwruRejectedCriteria->get();

        return view('DD.dwruRejectedCriteria', compact('dwruRejectedCriteria'));
    }

    public function dwruMeeting($meetingNumber)
    {
        return $this->getDwruMeetingData($meetingNumber);
    }

    private function getDwruMeetingData($meetingNumber)
    {
        $authUserDistrict = Auth::user()->district;

        \Log::info("Fetching data for DWRU Meeting {$meetingNumber}, District: {$authUserDistrict}");

        $type = $this->applicationService->resolveDdType(request());

        $meetingPick = DB::connection('mysql11')->table('assessments')
            ->join('applicants', 'applicants.id', '=', 'assessments.application_id')
            ->where('applicants.district', $authUserDistrict)
            ->whereNotNull('assessments.dwru_meeting_date');

        $this->applicationService->scopeApplicantsByDdType($meetingPick, $type);

        $meetingDate = $meetingPick
            ->orderBy('assessments.dwru_meeting_date', 'asc')
            ->pluck('assessments.dwru_meeting_date')
            ->unique()
            ->skip($meetingNumber - 1)
            ->first();

        \Log::info("Meeting Date for DWRU Meeting {$meetingNumber}:", ['meeting_date' => $meetingDate]);

        if (!$meetingDate) {
            \Log::warning("No meeting date found for DWRU Meeting {$meetingNumber}, District: {$authUserDistrict}");
            return view("DD.dwruMeeting", [
                'meeting' => collect([]),
                'message' => "No meeting date found for DWRU Meeting {$meetingNumber}.",
                'meetingNumber' => $meetingNumber,
                'applicantCount' => 0 // Pass zero if no meeting data
            ]);
        }

        $meetingData = $this->getDwruMeetingApplicants($authUserDistrict, $meetingDate);

        // Calculate the count of applicants
        $applicantCount = $meetingData->count();

        \Log::info("Applicants for DWRU Meeting {$meetingNumber}:", [
            'applicants' => $meetingData,
            'count' => $applicantCount
        ]);

        if ($meetingData->isEmpty()) {
            \Log::warning("No applicants found for DWRU Meeting {$meetingNumber} on {$meetingDate}");
            return view("DD.dwruMeeting", [
                'meeting' => collect([]),
                'message' => "No applicants found for DWRU Meeting {$meetingNumber} on {$meetingDate}.",
                'meetingNumber' => $meetingNumber,
                'applicantCount' => 0 // Pass zero if no applicants
            ]);
        }

        return view("DD.dwruMeeting", [
            'meeting' => $meetingData,
            'meetingNumber' => $meetingNumber,
            'applicantCount' => $applicantCount // Pass the count to the view
        ]);
    }

    private function getDwruMeetingApplicants($district, $meetingDate)
    {
        $validDwruStatuses = [
            'Accept',
            'Rejected (Criteria)',
            'Rejected (Correction)',
            'Referred for Therapy',
            'Absent'
        ];

        $query = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dwru_status',
                'assessments.dwru_meeting_date'
            )
            ->distinct()
            ->whereIn('assessments.dwru_status', $validDwruStatuses)
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $district)
            ->where('assessments.dwru_meeting_date', $meetingDate)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($query, $type);

        \Log::info('Get DWRU Meeting Applicants Query:', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);
        return $query->get();
    }

    // scrty

    public function scrtyDashboard(Request $request)
    {

        $type = $this->applicationService->resolveDdType($request);

        return view('DD.scrtyDashoard', compact('type'));
    }

    public function scrty(Request $request)
    {
        $authUserDistrict = auth()->user()->district;
        $type = $this->applicationService->resolveDdType($request);
        $approvedApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dd_approval',
                'assessments.nac_status',
                'assessments.scrty_status',
                'ad_verifies.created_at as verification_date',
                'devices.name as device_name',
                'applicants.swoId as swoId',
                'applicants.pmt_score',
                'applicants.source'
            )
            ->distinct()
            ->where('assessments.dd_approval', 'Accepted')
            ->where('assessments.nac_status', 'Accept')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            // ->whereNull('assessments.scrty_status')
            ->whereNotNull('applicants.parent_device')
            ->where(function ($query) {
                $query->whereNull('assessments.scrty_status')
                    ->orWhere('assessments.scrty_status', '=', 'absent')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('assessments.scrty_status', '=', 'Rejected (Correction)')
                            ->where('assessments.data_correction_check', '=', 1);
                    });
            });
        $this->applicationService->scopeApplicantsByDdType($approvedApplicants, $type);
        $approvedApplicants = $approvedApplicants->get();
        $approvedApplicants = $this->applicationService->attachVerifierNames($approvedApplicants, 'swoId');

        return view('DD.scrty', compact('approvedApplicants', 'type'));
    }

    public function scrtySubmit(Request $request)
    {
        try {
            $validated = $request->validate([
                'general_pwd_suggestions' => 'required|string|min:10|max:500',
                'meeting_date' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                    'after_or_equal:2020-01-01',
                ],
                'special_remarks' => 'required|string|min:10|max:500',
                'total_appeals_received' => 'required|integer|min:0|max:1000',
                'appeals_addressed_referred' => [
                    'required',
                    'integer',
                    'min:0',
                    'max:1000',
                    function ($attribute, $value, $fail) use ($request) {
                        $totalAppeals = $request->input('total_appeals_received');
                        if ($value > $totalAppeals) {
                            $fail('The number of appeals addressed and referred cannot exceed the total number of appeals received.');
                        }
                    },
                ],
                'appeals_remarks' => 'nullable|string|min:10|max:500',
                'scrty_minutes_of_meeting' => 'required|file|mimes:pdf|max:10240|min:10',
                'applicants' => 'required|json',
                'chairperson-name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[a-zA-Z\s]+$/',
                ],
                'chairperson-cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/',
                ],
                'secretary-name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[a-zA-Z\s]+$/',
                ],
                'secretary-cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/',
                ],
                'healthcare_head_name' => 'nullable|string',
                'healthcare_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'healthcare_head_remark' => 'nullable|string',
                'special_education_head_name' => 'nullable|string',
                'special_education_head_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'special_education_head_remark' => 'nullable|string',
                'tevta_manager_name' => 'nullable|string',
                'tevta_manager_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'tevta_manager_remark' => 'nullable|string',
                'pwd_member_name' => 'nullable|string',
                'pwd_member_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'pwd_member_remark' => 'nullable|string',
            ]);

            $applicants = json_decode($request->input('applicants'), true);
            if (!$applicants || !is_array($applicants)) {
                return response()->json(['success' => false, 'message' => 'Invalid applicants data'], 422);
            }

            $typeDd = $this->applicationService->resolveDdType($request);

            $validStatuses = ['Accept', 'Rejected (Criteria)', 'Rejected (Correction)', 'Referred for Therapy', 'Absent'];
            foreach ($applicants as $index => $applicant) {
                if (!isset($applicant['id']) || !isset($applicant['status'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index $index is missing required fields (id or status)."
                    ], 422);
                }

                $srcRow = DB::connection('mysql11')->table('applicants')->where('id', $applicant['id'])->first();
                if (! $srcRow) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index {$index} is not valid for the selected dashboard channel.",
                    ], 422);
                }
                $rowChannel = $this->applicationService->normalizedApplicantSource($srcRow->source ?? null);
                if ($typeDd === 'mkb' && $rowChannel !== ApplicationService::SOURCE_MKB) {
                    return response()->json([
                        'success' => false,
                        'message' => "Applicant at index {$index} is not valid for the selected dashboard channel.",
                    ], 422);
                }

                if (!in_array($applicant['status'], $validStatuses)) {
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid status for applicant at index $index: {$applicant['status']}"
                    ], 422);
                }

                if ($applicant['status'] === 'Accept') {
                    $pmtGate = $this->applicationService->checkApplicantPmtGate((int) $applicant['id']);
                    if (! ($pmtGate['allowed'] ?? false)) {
                        $applicantCnic = $applicant['cnic'] ?? ($srcRow->cnic ?? ($pmtGate['cnic'] ?? null));
                        $ident = !empty($applicantCnic) ? "CNIC {$applicantCnic}" : "applicant ID {$applicant['id']}";
                        return response()->json([
                            'success' => false,
                            'message' => "PMT blocked applicant {$ident}: " . ($pmtGate['message'] ?? 'PMT not exist'),
                        ], 422);
                    }
                }

                if (str_contains($applicant['status'], 'Rejected') || $applicant['status'] === 'Referred for Therapy') {
                    if (!isset($applicant['remarks']) || empty(trim($applicant['remarks']))) {
                        return response()->json([
                            'success' => false,
                            'message' => "Remarks are required for applicant at index $index with status {$applicant['status']}"
                        ], 422);
                    }
                    if (strlen($applicant['remarks']) < 10 || strlen($applicant['remarks']) > 500) {
                        return response()->json([
                            'success' => false,
                            'message' => "Remarks for applicant at index $index must be between 10 and 500 characters."
                        ], 422);
                    }
                }
            }

            $file = $request->file('scrty_minutes_of_meeting');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('scrty_minutes', $fileName, 'public');

            foreach ($applicants as $applicant) {
                $status = $applicant['status'];
                $remarks = $applicant['remarks'] ?? null;

                $assessmentRemarks = null;
                if (str_contains($status, 'Rejected') || $status === 'Referred for Therapy') {
                    $assessmentRemarks = $remarks;
                }

                $updated = DB::connection('mysql11')
                    ->table('assessments')
                    ->where('application_id', $applicant['id'])
                    ->update([
                        'scrty_status' => $status,
                        'scrty_assessment_remarks' => $assessmentRemarks,
                        'general_pwd_suggestions' => $request->general_pwd_suggestions,
                        'scrty_meeting_date' => $request->meeting_date,
                        'scrty_special_remarks' => $request->special_remarks,
                        'total_appeals_received' => $request->total_appeals_received,
                        'appeals_addressed_referred' => $request->appeals_addressed_referred,
                        'appeals_remarks' => $request->appeals_remarks,
                        'scrty_minutes_of_meeting' => $filePath,
                        'updated_at' => now(),
                        'scrty_submitted_at' => now(),
                        'scrty_submitted_by' => auth()->user()->id,
                    ]);

                if ($updated === 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Assessment record not found for applicant ID: ' . $applicant['id']
                    ], 422);
                }

                $assessment = DB::connection('mysql11')
                    ->table('assessments')
                    ->where('application_id', $applicant['id'])
                    ->first();

                if (!$assessment) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to retrieve assessment for applicant ID: ' . $applicant['id']
                    ], 500);
                }

                $assessmentId = $assessment->id;

                $members = [
                    'healthcare_head' => [
                        'name' => $request->healthcare_head_name,
                        'cnic' => $request->healthcare_head_cnic,
                        'remarks' => $request->healthcare_head_remark,
                        'department' => 'Healthcare',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'special_education_head' => [
                        'name' => $request->special_education_head_name,
                        'cnic' => $request->special_education_head_cnic,
                        'remarks' => $request->special_education_head_remark,
                        'department' => 'Special Education',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'tevta_manager' => [
                        'name' => $request->tevta_manager_name,
                        'cnic' => $request->tevta_manager_cnic,
                        'remarks' => $request->tevta_manager_remark,
                        'department' => 'TEVTA',
                        'meeting_date' => $request->meeting_date,
                    ],
                    'pwd_member' => [
                        'name' => $request->pwd_member_name,
                        'cnic' => $request->pwd_member_cnic,
                        'remarks' => $request->pwd_member_remark,
                        'department' => 'Disability Welfare',
                        'meeting_date' => $request->meeting_date,
                    ],
                ];

                foreach ($members as $title => $data) {
                    if ($data['name'] || $data['cnic'] || $data['remarks']) {
                        DB::connection('mysql11')
                            ->table('scrty_members')
                            ->updateOrInsert(
                                ['cnic' => $data['cnic'], 'assessment_id' => $assessmentId],
                                [
                                    'title' => str_replace('_', ' ', ucwords($title)),
                                    'name' => $data['name'],
                                    'designation' => $title === 'pwd_member' ? 'Member' : 'Member',
                                    'department' => $data['department'],
                                    'remarks' => $data['remarks'],
                                    'meeting_date' => $data['meeting_date'],
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]
                            );
                    }
                }

                DB::connection('mysql11')
                    ->table('scrty_members')
                    ->updateOrInsert(
                        ['cnic' => $request->input('chairperson-cnic'), 'assessment_id' => $assessmentId],
                        [
                            'title' => 'Deputy Director, SW&BM / Secretary DWRU',
                            'name' => $request->input('chairperson-name'),
                            'designation' => 'Convener',
                            'department' => 'Social Welfare',
                            'remarks' => null,
                            'meeting_date' => $request->meeting_date,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );

                DB::connection('mysql11')
                    ->table('scrty_members')
                    ->updateOrInsert(
                        ['cnic' => $request->input('secretary-cnic'), 'assessment_id' => $assessmentId],
                        [
                            'title' => 'Assistant Director SW&BM HQ',
                            'name' => $request->input('secretary-name'),
                            'designation' => 'Secretary / Member',
                            'department' => 'Social Welfare',
                            'remarks' => null,
                            'meeting_date' => $request->meeting_date,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
            }

            return response()->json(['success' => true, 'message' => 'Scrutiny Committee assessment submitted successfully']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function scrtyRejectedCriteria()
    {
        $authUserDistrict = auth()->user()->district;
        $rejectedApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')

            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',

            )

            ->distinct()
            ->where('assessments.scrty_status', 'Rejected (Criteria)')
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            // ->whereNotNull('ad_verifies.verification_status')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($rejectedApplicants, $type);

        $rejectedApplicants = $rejectedApplicants->get();
        $rejectedApplicants = $this->applicationService->attachVerifierNames($rejectedApplicants, 'swoId');

        return view('DD.scrtyRejectedCriteria', compact('rejectedApplicants'));
    }

    public function scrtyCorrection()
    {
        $authUserDistrict = auth()->user()->district;
        $rejectedApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',

            )

            ->distinct()
            ->where('assessments.scrty_status', 'Rejected (Correction)')
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            // ->whereNotNull('ad_verifies.verification_status')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($rejectedApplicants, $type);

        $rejectedApplicants = $rejectedApplicants->get();
        $rejectedApplicants = $this->applicationService->attachVerifierNames($rejectedApplicants, 'swoId');
        return view('DD.scrtyCorrection', compact('rejectedApplicants'));
    }

    public function absentScrty()
    {

        $authUserDistrict = auth()->user()->district;
        $absentApplicants = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftjoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.nac_status',
            )
            ->distinct()
            ->where('applicants.district', $authUserDistrict)
            ->where('assessments.dd_approval', 'Accepted')
            ->where('assessments.scrty_status', 'Absent')
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');
            // ->whereNotNull('ad_verifies.verification_status');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($absentApplicants, $type);

        $absentApplicants = $absentApplicants->get();
        $absentApplicants = $this->applicationService->attachVerifierNames($absentApplicants, 'swoId');

        return view('DD.absentScrty', compact('absentApplicants'));
    }

    public function scrtyMeeting($meetingNumber)
    {
        return $this->getScrtyMeetingData($meetingNumber);
    }

    // private function getScrtyMeetingData($meetingNumber)
    // {
    //     $authUserDistrict = Auth::user()->district;

    //     \Log::info("Fetching data for Scrty Meeting {$meetingNumber}, District: {$authUserDistrict}");

    //     $meetingDate = DB::connection('mysql11')->table('assessments')
    //         ->join('applicants', 'applicants.id', '=', 'assessments.application_id')
    //         ->where('applicants.district', $authUserDistrict)
    //         ->whereNotNull('assessments.scrty_meeting_date')
    //         ->orderBy('assessments.scrty_meeting_date', 'asc')
    //         ->pluck('assessments.scrty_meeting_date')
    //         ->unique()
    //         ->skip($meetingNumber - 1)
    //         ->first();

    //     \Log::info("Meeting Date for Scrty Meeting {$meetingNumber}:", ['meeting_date' => $meetingDate]);

    //     if (!$meetingDate) {
    //         \Log::warning("No meeting date found for Scrty Meeting {$meetingNumber}, District: {$authUserDistrict}");
    //         return view('DD.scrtyMeeting', [
    //             'meeting' => collect([]),
    //             'message' => "No meeting date found for Scrty Meeting {$meetingNumber}.",
    //             'meetingNumber' => $meetingNumber
    //         ]);
    //     }

    //     $meetingData = $this->getScrtyMeetingApplicants($authUserDistrict, $meetingDate);

    //     \Log::info("Applicants for Scrty Meeting {$meetingNumber}:", ['applicants' => $meetingData]);

    //     if ($meetingData->isEmpty()) {
    //         \Log::warning("No applicants found for Scrty Meeting {$meetingNumber} on {$meetingDate}");
    //         return view('DD.scrtyMeeting', [
    //             'meeting' => collect([]),
    //             'message' => "No applicants found for Scrty Meeting {$meetingNumber} on {$meetingDate}.",
    //             'meetingNumber' => $meetingNumber
    //         ]);
    //     }

    //     return view('DD.scrtyMeeting', [
    //         'meeting' => $meetingData,
    //         'meetingNumber' => $meetingNumber
    //     ]);
    // }

    private function getScrtyMeetingData($meetingNumber)
    {
        $authUserDistrict = Auth::user()->district;

        \Log::info("Fetching data for Scrty Meeting {$meetingNumber}, District: {$authUserDistrict}");

        $type = $this->applicationService->resolveDdType(request());

        $meetingScrty = DB::connection('mysql11')->table('assessments')
            ->join('applicants', 'applicants.id', '=', 'assessments.application_id')
            ->where('applicants.district', $authUserDistrict)
            ->whereNotNull('assessments.scrty_meeting_date');

        $this->applicationService->scopeApplicantsByDdType($meetingScrty, $type);

        $meetingDate = $meetingScrty
            ->orderBy('assessments.scrty_meeting_date', 'asc')
            ->pluck('assessments.scrty_meeting_date')
            ->unique()
            ->skip($meetingNumber - 1)
            ->first();

        \Log::info("Meeting Date for Scrty Meeting {$meetingNumber}:", ['meeting_date' => $meetingDate]);

        if (!$meetingDate) {
            \Log::warning("No meeting date found for Scrty Meeting {$meetingNumber}, District: {$authUserDistrict}");
            return view('DD.scrtyMeeting', [
                'meeting' => collect([]),
                'message' => "No meeting date found for Scrty Meeting {$meetingNumber}.",
                'meetingNumber' => $meetingNumber,
                'applicantCount' => 0 // Pass zero if no meeting data
            ]);
        }

        $meetingData = $this->getScrtyMeetingApplicants($authUserDistrict, $meetingDate);

        // Calculate the count of applicants
        $applicantCount = $meetingData->count();

        \Log::info("Applicants for Scrty Meeting {$meetingNumber}:", [
            'applicants' => $meetingData,
            'count' => $applicantCount
        ]);

        if ($meetingData->isEmpty()) {
            \Log::warning("No applicants found for Scrty Meeting {$meetingNumber} on {$meetingDate}");
            return view('DD.scrtyMeeting', [
                'meeting' => collect([]),
                'message' => "No applicants found for Scrty Meeting {$meetingNumber} on {$meetingDate}.",
                'meetingNumber' => $meetingNumber,
                'applicantCount' => 0 // Pass zero if no applicants
            ]);
        }

        return view('DD.scrtyMeeting', [
            'meeting' => $meetingData,
            'meetingNumber' => $meetingNumber,
            'applicantCount' => $applicantCount // Pass the count to the view
        ]);
    }

    private function getScrtyMeetingApplicants($district, $meetingDate)
    {
        $validScrtyStatuses = [
            'Accept',
            'Rejected (Criteria)',
            'Rejected (Correction)',
            'Referred for Therapy',
            'Absent'
        ];

        $query = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.scrty_status',
                'assessments.scrty_meeting_date'
            )
            ->distinct()
            ->whereIn('assessments.scrty_status', $validScrtyStatuses)
            ->where('assessments.dd_approval', 'Accepted')
            ->where('applicants.district', $district)
            ->where('assessments.scrty_meeting_date', $meetingDate) // Filter by specific meeting date
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($query, $type);

        \Log::info('Get Scrty Meeting Applicants Query:', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);

        return $query->get();
    }

    public function scrtyApproved()
    {
        $authUserDistrict = auth()->user()->district;
        $scApproved = DB::connection('mysql11')->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
                'applicants.id as applicant_id',
                'applicants.name',
                'applicants.father_spouse_name as father_name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'assessments.dd_approval',
                'assessments.nac_status',
                'assessments.scrty_meeting_date as scrty_meeting_date',
                'ad_verifies.created_at as verification_date',
                'devices.name as device_name',
                'applicants.swoId as swoId'
            )
            ->distinct()
            ->where('assessments.scrty_status', 'Accept')
            ->where('applicants.district', $authUserDistrict)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        $type = $this->applicationService->resolveDdType(request());
        $this->applicationService->scopeApplicantsByDdType($scApproved, $type);

        $scApproved = $scApproved->get();
        $scApproved = $this->applicationService->attachVerifierNames($scApproved, 'swoId');
        $total_count = $scApproved->count();
        return view('DD.scrtyApproved', compact('scApproved', 'total_count'));
    }

    // director crpd



   public function director_dwru(Request $request)
{
    ini_set('max_execution_time', 900);
    
        $type = $this->applicationService->resolveDdType($request);
        
        $director_dwru = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'districts.id as district',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.nac_status',
            'assessments.scrty_status',
            'assessments.dwru_status',
            'assessments.forwarded_by_director',
            'assessments.forwarded_to_district',
            'assessments.forwarded_at',
            'ad_verifies.created_at as verification_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->distinct()
        ->where('assessments.dd_approval', 'Accepted')
        ->where('assessments.dwru_status', 'Accept')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device');
    
        $this->applicationService->scopeApplicantsByDdType($director_dwru, $type);
        
        $director_dwru = $director_dwru->get();
        $director_dwru = $this->applicationService->attachVerifierNames($director_dwru, 'swoId');
        $totalApplicants = $director_dwru->count();

    return view('DD.director_dwru', compact('director_dwru', 'totalApplicants', 'type'));
}

    // public function forwardCase(Request $request)
    // {
    //     try {
    //         $applicantId = $request->input('applicant_id');
    //         $districtId = $request->input('district');

    //         $updated = DB::connection('mysql11')->table('assessments')
    //             ->where('application_id', $applicantId)
    //             ->whereNull('forwarded_by_director') // Prevent re-forwarding
    //             ->update([
    //                 'forwarded_by_director' => 1,
    //                 'forwarded_to_district' => $districtId,
    //                 'forwarded_at' => now()
    //             ]);

    //         if ($updated) {
    //             return response()->json(['success' => true, 'message' => 'Case forwarded successfully']);
    //         } else {
    //             return response()->json(['success' => false, 'message' => 'Case already forwarded or not found'], 400);
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    //     }
    // }

    // public function forwardBulkCases(Request $request)
    // {
    //     try {
    //         $cases = $request->input('cases');
    //         $updatedCount = 0;

    //         foreach ($cases as $case) {
    //             // Only update cases where forwarded_by_director is null
    //             $updated = DB::connection('mysql11')->table('assessments')
    //                 ->where('application_id', $case['applicant_id'])
    //                 ->whereNull('forwarded_by_director') // Prevent re-forwarding
    //                 ->update([
    //                     'forwarded_by_director' => 1,
    //                     'forwarded_to_district' => $case['district'],
    //                     'forwarded_at' => now()
    //                 ]);
    //             if ($updated) {
    //                 $updatedCount++;
    //             }
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Cases forwarded successfully',
    //             'updated_count' => $updatedCount
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    //     }

    // }


    public function forwardCase(Request $request)
{
    try {
        $applicantId = $request->input('applicant_id');
        $districtId = $request->input('district_id');

        $pmtGate = $this->applicationService->checkApplicantPmtGate((int) $applicantId);
        if (! ($pmtGate['allowed'] ?? false)) {
            return response()->json([
                'success' => false,
                'message' => $pmtGate['message'] ?? 'PMT not exist',
            ], 422);
        }

        $updated = DB::connection('mysql11')->table('assessments')
            ->where('application_id', $applicantId)
            ->whereNull('forwarded_by_director') // Prevent re-forwarding
            ->update([
                'forwarded_by_director' => 1,
                'forwarded_to_district' => $districtId,
                'forwarded_at' => now()
            ]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'Case forwarded successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Case already forwarded or not found'], 400);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

public function forwardBulkCases(Request $request)
{
    try {
        $cases = $request->input('cases');
        $updatedCount = 0;
        $blocked = [];

        foreach ($cases as $case) {
            $applicantId = (int) $case['applicant_id'];
            $pmtGate = $this->applicationService->checkApplicantPmtGate($applicantId);
            if (! ($pmtGate['allowed'] ?? false)) {
                $appRow = DB::connection('mysql11')->table('applicants')->where('id', $applicantId)->first();
                $cnic = $appRow->cnic ?? ($pmtGate['cnic'] ?? null);
                $ident = !empty($cnic) ? "CNIC {$cnic}" : "ID {$applicantId}";
                $blocked[] = "{$ident}: " . ($pmtGate['message'] ?? 'PMT not exist');
                continue;
            }

            // Only update cases where forwarded_by_director is null
            $updated = DB::connection('mysql11')->table('assessments')
                ->where('application_id', $applicantId)
                ->whereNull('forwarded_by_director') // Prevent re-forwarding
                ->update([
                    'forwarded_by_director' => 1,
                    'forwarded_to_district' => $case['district_id'], // Use 'district_id' from the request
                    'forwarded_at' => now()
                ]);
            if ($updated) {
                $updatedCount++;
            }
        }

        if ($updatedCount === 0 && ! empty($blocked)) {
            return response()->json([
                'success' => false,
                'message' => 'PMT blocked all cases. ' . implode(' | ', $blocked),
                'updated_count' => 0,
            ], 422);
        }

        $message = 'Cases forwarded successfully';
        if (! empty($blocked)) {
            $message .= '. Skipped: ' . implode(' | ', $blocked);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'updated_count' => $updatedCount
        ]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

    // dd_forwarded_cases remains unchanged
// short listed for the device handover


public function uploadThumbImpression(Request $request)
{
    try {
        $request->validate([
            'applicant_id' => 'required|integer',
            'thumb_impression' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $applicantId = $request->input('applicant_id');
        $file = $request->file('thumb_impression');

        $applicant = DB::connection('mysql11')->table('applicants')
            ->where('id', $applicantId)
        ->select('name', 'cnic')
            ->first();

        if (!$applicant) {
            return response()->json(['success' => false, 'message' => 'Applicant not found'], 404);
        }

        $fileExtension = $file->getClientOriginalExtension();
        $sanitizedName = Str::slug($applicant->name);
        $sanitizedCnic = preg_replace('/[^0-9]/', '', $applicant->cnic);
        $timestamp = now()->format('YmdHis');
        $uniqueId = substr(Str::uuid()->toString(), 0, 8);

        $filename = "{$applicantId}_{$sanitizedName}_{$sanitizedCnic}_{$uniqueId}_{$timestamp}.{$fileExtension}";

        $path = $file->storeAs('thumb_impressions', $filename, 'public');

        $updated = DB::connection('mysql11')->table('assessments')
            ->where('application_id', $applicantId)
            ->update(['thumb_impression' => $path]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'Thumb impression uploaded successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update thumb impression path'], 500);
        }
    } catch (\Exception $e) {
        \Log::error('Error in uploadThumbImpression: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

public function uploadDevicePicture(Request $request)
{
    try {
        $request->validate([
            'applicant_id' => 'required|integer',
            'device_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $applicantId = $request->input('applicant_id');
        $file = $request->file('device_picture');

        $applicant = DB::connection('mysql11')->table('applicants')
            ->where('id', $applicantId)
        ->select('name', 'cnic')
            ->first();

        if (!$applicant) {
            return response()->json(['success' => false, 'message' => 'Applicant not found'], 404);
        }

        $fileExtension = $file->getClientOriginalExtension();
        $sanitizedName = Str::slug($applicant->name);
        $sanitizedCnic = preg_replace('/[^0-9]/', '', $applicant->cnic);
        $timestamp = now()->format('YmdHis');
        $uniqueId = substr(Str::uuid()->toString(), 0, 8);

        $filename = "{$applicantId}_{$sanitizedName}_{$sanitizedCnic}_{$uniqueId}_{$timestamp}.{$fileExtension}";

        $path = $file->storeAs('device_pictures', $filename, 'public');

        // Update the assessments table with device_picture only
        $updated = DB::connection('mysql11')->table('assessments')
            ->where('application_id', $applicantId)
            ->update([
                'device_picture' => $path,
            ]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'Picture uploaded successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update picture path'], 500);
        }
    } catch (\Exception $e) {
        \Log::error('Error in uploadDevicePicture: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

public function forwarded_cases(Request $request)
{
    $authUser = auth()->user();
    $authUserDistrict = $authUser->district;
    $type = $this->applicationService->resolveDdType($request);

    $dd_cases = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.nac_status',
            'assessments.scrty_status',
            'assessments.dwru_status',
            'assessments.device_received_status',
            'assessments.device_picture',
            'assessments.thumb_impression',
            'assessments.deviceremarks', // Added deviceremarks
            'ad_verifies.created_at as verification_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->distinct()
        ->where('applicants.district', $authUserDistrict)
        ->where('assessments.dd_approval', 'Accepted')
        ->where('assessments.dwru_status', 'Accept')
        ->where('ad_verifies.verification_status', 'data verified')
        ->where('assessments.forwarded_by_director', 1)
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device');
    $this->applicationService->scopeApplicantsByDdType($dd_cases, $type);
    $dd_cases = $dd_cases->get();

    $totalCases = $dd_cases->count();
    $district_name = DB::connection('mysql11')->table('districts')
        ->where('id', $authUserDistrict)
        ->value('name');

    return view('DD.forwarded_cases', compact('dd_cases', 'totalCases', 'district_name', 'type'));
}

public function updateDeviceStatus(Request $request)
{
    try {
        $request->validate([
            'applicant_id' => 'required|integer',
            'status' => 'required|in:Received,Not Received,Dead',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $applicantId = $request->input('applicant_id');
        $status = $request->input('status');
        $remarks = $request->input('remarks');

        // Prepare data to update
        $updateData = [
            'device_received_status' => $status,
            'deviceremarks' => $remarks,
            'device_received_date' => now(),
        ];

        $updated = DB::connection('mysql11')->table('assessments')
            ->where('application_id', $applicantId)
            ->update($updateData);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'Failed to update device status'], 500);
        }

        // Send SMS if status is "Received"
        if ($status === 'Received') {
            // Fetch applicant's phone number
            $applicant = DB::connection('mysql11')->table('applicants')
                ->where('id', $applicantId)
        ->select('phone')
                ->first();

            if (!$applicant || !$applicant->phone) {
                return response()->json(['success' => false, 'message' => 'Applicant phone number not found'], 500);
            }

            // SMS configuration
            $phone = $applicant->phone;
            $smsText = 'Ãƒâ„¢Ã¢â‚¬Â¦ÃƒËœÃ‚Â¹ÃƒËœÃ‚Â²ÃƒËœÃ‚Â² ÃƒËœÃ‚ÂµÃƒËœÃ‚Â§ÃƒËœÃ‚Â±Ãƒâ„¢Ã‚Â! ÃƒËœÃ‚Â¢Ãƒâ„¢Ã‚Â¾ ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ…â€™ Ãƒâ„¢Ã¢â‚¬Â¦ÃƒËœÃ‚Â¹ÃƒËœÃ‚Â§Ãƒâ„¢Ã‹â€ Ãƒâ„¢Ã¢â‚¬Â  ÃƒËœÃ‚Â¢Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ€ºÃ‚Â(assistive device) ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ…â€™ ÃƒËœÃ‚Â¯ÃƒËœÃ‚Â±ÃƒËœÃ‚Â®Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â§ÃƒËœÃ‚Â³ÃƒËœÃ‚Âª Ãƒâ„¢Ã¢â‚¬Â¦Ãƒâ„¢Ã¢â‚¬Â ÃƒËœÃ‚Â¸Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â± ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â± Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ€ºÃ…â€™ ÃƒÅ¡Ã‚Â¯ÃƒËœÃ‚Â¦Ãƒâ€ºÃ…â€™ Ãƒâ€ºÃ‚ÂÃƒâ€ºÃ¢â‚¬â„¢Ãƒâ€ºÃ¢â‚¬Â ÃƒËœÃ‚Â§Ãƒâ„¢Ã‚Â¾Ãƒâ„¢Ã¢â‚¬Â Ãƒâ€ºÃ¢â‚¬â„¢ Ãƒâ„¢Ã¢â‚¬Â¦ÃƒËœÃ‚ÂªÃƒËœÃ‚Â¹Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ„¢Ã¢â‚¬Å¡Ãƒâ€ºÃ‚Â ÃƒÅ¡Ã‹â€ ÃƒËœÃ‚Â³Ãƒâ„¢Ã‚Â¹ÃƒËœÃ‚Â±ÃƒÅ¡Ã‚Â©Ãƒâ„¢Ã‚Â¹ Ãƒâ„¢Ã¢â‚¬Â¦Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚Âº ÃƒËœÃ‚Â³Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â´Ãƒâ„¢Ã¢â‚¬Å¾ Ãƒâ„¢Ã‹â€ Ãƒâ€ºÃ…â€™Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ„¢Ã‚ÂÃƒâ€ºÃ…â€™ÃƒËœÃ‚Â¦ÃƒËœÃ‚Â± ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ¢â‚¬â„¢ ÃƒÅ¡Ã‹â€ Ãƒâ„¢Ã‚Â¾Ãƒâ„¢Ã‚Â¹Ãƒâ€ºÃ…â€™ ÃƒÅ¡Ã‹â€ ÃƒËœÃ‚Â§ÃƒËœÃ‚Â¦ÃƒËœÃ‚Â±Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚Â©Ãƒâ„¢Ã‚Â¹ÃƒËœÃ‚Â± ÃƒËœÃ‚Â¢Ãƒâ„¢Ã‚ÂÃƒËœÃ‚Â³ ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â§ ÃƒËœÃ‚Â¯Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â±Ãƒâ€ºÃ‚Â ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â±Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚Âº ÃƒËœÃ‚ÂªÃƒËœÃ‚Â§ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ‚Â ÃƒËœÃ‚Â¢Ãƒâ„¢Ã‚Â¾ ÃƒËœÃ‚Â§Ãƒâ„¢Ã‚Â¾Ãƒâ„¢Ã¢â‚¬Â ÃƒËœÃ‚Â§ Ãƒâ„¢Ã¢â‚¬Â¦Ãƒâ„¢Ã¢â‚¬Â ÃƒËœÃ‚Â¸Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â± ÃƒËœÃ‚Â´ÃƒËœÃ‚Â¯Ãƒâ€ºÃ‚Â ÃƒËœÃ‚Â¢Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ€ºÃ‚Â (assistive device) ÃƒËœÃ‚Â­ÃƒËœÃ‚Â§ÃƒËœÃ‚ÂµÃƒâ„¢Ã¢â‚¬Å¾ ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â± ÃƒËœÃ‚Â³ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚ÂºÃƒâ€ºÃ¢â‚¬Â';
            $securityKey = config('services.messagepitb.securityKey');
            $url = config('services.messagepitb.url');

            // Insert SMS log with 'pending' status
            $createdAt = now();
            DB::table('sms_logs')->insert([
                'phone_no' => $phone,
                'message' => $smsText,
                'status' => 'pending',
                'error' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Prepare SMS data
            $model = [
                'phone_no' => $phone,
                'sms_text' => $smsText,
                'sec_key' => $securityKey,
                'sms_language' => 'urdu'
            ];

            $postString = http_build_query($model);

            // Send SMS via cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postString);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($postString)]);

            $curlResponse = curl_exec($ch);
            $curlError = curl_error($ch);

            // Identify the record to update
            $recordIdentifier = [
                'phone_no' => $phone,
                'created_at' => $createdAt,
            ];

            // Update SMS log based on response
            if ($curlError || !$curlResponse) {
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'failed',
                    'error' => $curlError ?: 'No response from API',
                    'updated_at' => now(),
                ]);
                \Log::error('SMS sending failed: ' . $curlError ?: 'No response from API');
            } else {
                $response = json_decode($curlResponse, true);
                if ($response && isset($response['status']) && $response['status'] === 'success') {
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'sent',
                        'error' => null,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $response['message'] ?? 'Unknown error',
                        'updated_at' => now(),
                    ]);
                    \Log::warning('SMS API response: ' . $curlResponse);
                }
            }

            curl_close($ch);
        }

        return response()->json(['success' => true, 'message' => 'Device status updated successfully']);
    } catch (\Exception $e) {
        \Log::error('Error in updateDeviceStatus: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}

// vendor cases

// public function vendor_cases()
// {
//     $authUser = auth()->user();
//     $authUserDistrict = $authUser->district;

//     $vendor_cases = DB::connection('mysql11')->table('applicants')
//         ->join('users', 'users.id', '=', 'applicants.user_id')
//         ->join('districts', 'users.district', '=', 'districts.id')
//         ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
//         ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
//         ->join('vendors', 'applicants.id', '=', 'vendors.applicant_id') // Must exist in vendors table
//         ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
//         ->select(
//             'applicants.id as applicant_id',
//             'applicants.name',
//             'applicants.father_spouse_name as father_name',
//             'applicants.cnic',
//             'applicants.phone',
//             'tehsils.name as tehsil_name',
//             'assessments.dd_approval',
//             'assessments.dwru_status',
//             'assessments.device_received_status',
//             'assessments.device_picture',
//             'assessments.thumb_impression',
//             'assessments.deviceremarks',
//             'assessments.vendor_device_flag',
//             'devices.name as device_name'
//         )
//         ->where('applicants.district', $authUserDistrict)
//         ->where('assessments.vendor_device_flag', 1) // Vendor flag = 1
//         ->whereNotNull('assessments.dwru_status') // DWRU status not null
//         ->whereNull('applicants.softdel')
//         ->get();

//     $totalCases = $vendor_cases->count();
//     $district_name = DB::connection('mysql11')->table('districts')
//         ->where('id', $authUserDistrict)
//         ->value('name');

//     return view('DD.vendor_cases', compact('vendor_cases', 'totalCases', 'district_name'));
// }
 

public function vendor_cases()
{
    $authUser = auth()->user();
    $authUserDistrict = $authUser->district;

    $vendor_cases = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('vendors', 'applicants.id', '=', 'vendors.applicant_id') // Join on applicant_id
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.dwru_status',
            'assessments.device_received_status',
            'assessments.device_picture',
            'assessments.thumb_impression',
            'assessments.deviceremarks',
            'assessments.vendor_device_flag',
            'devices.name as device_name'
        )
        ->where('applicants.district', $authUserDistrict)
        ->where('assessments.vendor_device_flag', 1) // Vendor flag = 1
        ->whereNotNull('assessments.dwru_status') // DWRU status not null
        ->whereNull('applicants.softdel')
        ->get();

    $totalCases = $vendor_cases->count();
    $district_name = DB::connection('mysql11')->table('districts')
        ->where('id', $authUserDistrict)
        ->value('name');

    return view('DD.vendor_cases', compact('vendor_cases', 'totalCases', 'district_name'));
}
public function uploadvendorDevicePicture(Request $request)
{
    try {
        $request->validate([
            'applicant_id' => 'required|integer',
            'device_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $applicantId = $request->input('applicant_id');
        $file = $request->file('device_picture');

        $applicant = DB::connection('mysql11')->table('applicants')
            ->where('id', $applicantId)
        ->select('name', 'cnic')
            ->first();

        if (!$applicant) {
            return response()->json(['success' => false, 'message' => 'Applicant not found'], 404);
        }

        $fileExtension = $file->getClientOriginalExtension();
        $sanitizedName = Str::slug($applicant->name);
        $sanitizedCnic = preg_replace('/[^0-9]/', '', $applicant->cnic);
        $timestamp = now()->format('YmdHis');
        $uniqueId = substr(Str::uuid()->toString(), 0, 8);

        $filename = "{$applicantId}_{$sanitizedName}_{$sanitizedCnic}_{$uniqueId}_{$timestamp}.{$fileExtension}";

        $path = $file->storeAs('device_pictures', $filename, 'public');

        $updated = DB::connection('mysql11')->table('assessments')
            ->where('application_id', $applicantId)
            ->update(['device_picture' => $path]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'Picture uploaded successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update picture path'], 500);
        }
    } catch (\Exception $e) {
        \Log::error('Error in uploadDevicePicture: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
public function uploadvenderThumbImpression(Request $request)
{
    try {
        $request->validate([
            'applicant_id' => 'required|integer',
            'thumb_impression' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $applicantId = $request->input('applicant_id');
        $file = $request->file('thumb_impression');

        $applicant = DB::connection('mysql11')->table('applicants')
            ->where('id', $applicantId)
        ->select('name', 'cnic')
            ->first();

        if (!$applicant) {
            return response()->json(['success' => false, 'message' => 'Applicant not found'], 404);
        }

        $fileExtension = $file->getClientOriginalExtension();
        $sanitizedName = Str::slug($applicant->name);
        $sanitizedCnic = preg_replace('/[^0-9]/', '', $applicant->cnic);
        $timestamp = now()->format('YmdHis');
        $uniqueId = substr(Str::uuid()->toString(), 0, 8);

        $filename = "{$applicantId}_{$sanitizedName}_{$sanitizedCnic}_{$uniqueId}_{$timestamp}.{$fileExtension}";

        $path = $file->storeAs('thumb_impressions', $filename, 'public');

        $updated = DB::connection('mysql11')->table('assessments')
            ->where('application_id', $applicantId)
            ->update(['thumb_impression' => $path]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'Thumb impression uploaded successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update thumb impression path'], 500);
        }
    } catch (\Exception $e) {
        \Log::error('Error in uploadThumbImpression: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
public function updatevendorDeviceStatus(Request $request)
{
    try {
        $request->validate([
            'applicant_id' => 'required|integer',
            'status' => 'required|in:Received,Not Received,Dead',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $applicantId = $request->input('applicant_id');
        $status = $request->input('status');
        $remarks = $request->input('remarks');

        // Prepare data to update
        $updateData = [
            'device_received_status' => $status,
            'deviceremarks' => $remarks,
            'device_received_date' => now(),
        ];

        $updated = DB::connection('mysql11')->table('assessments')
            ->where('application_id', $applicantId)
            ->update($updateData);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'Failed to update device status'], 500);
        }

        // Send SMS if status is "Received"
        if ($status === 'Received') {
            // Fetch applicant's phone number
            $applicant = DB::connection('mysql11')->table('applicants')
                ->where('id', $applicantId)
        ->select('phone')
                ->first();

            if (!$applicant || !$applicant->phone) {
                return response()->json(['success' => false, 'message' => 'Applicant phone number not found'], 500);
            }

            // SMS configuration
            $phone = $applicant->phone;
            $smsText = 'Ãƒâ„¢Ã¢â‚¬Â¦ÃƒËœÃ‚Â¹ÃƒËœÃ‚Â²ÃƒËœÃ‚Â² ÃƒËœÃ‚ÂµÃƒËœÃ‚Â§ÃƒËœÃ‚Â±Ãƒâ„¢Ã‚Â! ÃƒËœÃ‚Â¢Ãƒâ„¢Ã‚Â¾ ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ…â€™ Ãƒâ„¢Ã¢â‚¬Â¦ÃƒËœÃ‚Â¹ÃƒËœÃ‚Â§Ãƒâ„¢Ã‹â€ Ãƒâ„¢Ã¢â‚¬Â  ÃƒËœÃ‚Â¢Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ€ºÃ‚Â(assistive device) ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ…â€™ ÃƒËœÃ‚Â¯ÃƒËœÃ‚Â±ÃƒËœÃ‚Â®Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â§ÃƒËœÃ‚Â³ÃƒËœÃ‚Âª Ãƒâ„¢Ã¢â‚¬Â¦Ãƒâ„¢Ã¢â‚¬Â ÃƒËœÃ‚Â¸Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â± ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â± Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ€ºÃ…â€™ ÃƒÅ¡Ã‚Â¯ÃƒËœÃ‚Â¦Ãƒâ€ºÃ…â€™ Ãƒâ€ºÃ‚ÂÃƒâ€ºÃ¢â‚¬â„¢Ãƒâ€ºÃ¢â‚¬Â ÃƒËœÃ‚Â§Ãƒâ„¢Ã‚Â¾Ãƒâ„¢Ã¢â‚¬Â Ãƒâ€ºÃ¢â‚¬â„¢ Ãƒâ„¢Ã¢â‚¬Â¦ÃƒËœÃ‚ÂªÃƒËœÃ‚Â¹Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ„¢Ã¢â‚¬Å¡Ãƒâ€ºÃ‚Â ÃƒÅ¡Ã‹â€ ÃƒËœÃ‚Â³Ãƒâ„¢Ã‚Â¹ÃƒËœÃ‚Â±ÃƒÅ¡Ã‚Â©Ãƒâ„¢Ã‚Â¹ Ãƒâ„¢Ã¢â‚¬Â¦Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚Âº ÃƒËœÃ‚Â³Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â´Ãƒâ„¢Ã¢â‚¬Å¾ Ãƒâ„¢Ã‹â€ Ãƒâ€ºÃ…â€™Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ„¢Ã‚ÂÃƒâ€ºÃ…â€™ÃƒËœÃ‚Â¦ÃƒËœÃ‚Â± ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ¢â‚¬â„¢ ÃƒÅ¡Ã‹â€ Ãƒâ„¢Ã‚Â¾Ãƒâ„¢Ã‚Â¹Ãƒâ€ºÃ…â€™ ÃƒÅ¡Ã‹â€ ÃƒËœÃ‚Â§ÃƒËœÃ‚Â¦ÃƒËœÃ‚Â±Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚Â©Ãƒâ„¢Ã‚Â¹ÃƒËœÃ‚Â± ÃƒËœÃ‚Â¢Ãƒâ„¢Ã‚ÂÃƒËœÃ‚Â³ ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â§ ÃƒËœÃ‚Â¯Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â±Ãƒâ€ºÃ‚Â ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â±Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚Âº ÃƒËœÃ‚ÂªÃƒËœÃ‚Â§ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ‚Â ÃƒËœÃ‚Â¢Ãƒâ„¢Ã‚Â¾ ÃƒËœÃ‚Â§Ãƒâ„¢Ã‚Â¾Ãƒâ„¢Ã¢â‚¬Â ÃƒËœÃ‚Â§ Ãƒâ„¢Ã¢â‚¬Â¦Ãƒâ„¢Ã¢â‚¬Â ÃƒËœÃ‚Â¸Ãƒâ„¢Ã‹â€ ÃƒËœÃ‚Â± ÃƒËœÃ‚Â´ÃƒËœÃ‚Â¯Ãƒâ€ºÃ‚Â ÃƒËœÃ‚Â¢Ãƒâ„¢Ã¢â‚¬Å¾Ãƒâ€ºÃ‚Â (assistive device) ÃƒËœÃ‚Â­ÃƒËœÃ‚Â§ÃƒËœÃ‚ÂµÃƒâ„¢Ã¢â‚¬Å¾ ÃƒÅ¡Ã‚Â©ÃƒËœÃ‚Â± ÃƒËœÃ‚Â³ÃƒÅ¡Ã‚Â©Ãƒâ€ºÃ…â€™ÃƒÅ¡Ã‚ÂºÃƒâ€ºÃ¢â‚¬Â';
            $securityKey = config('services.messagepitb.securityKey');
            $url = config('services.messagepitb.url');

            // Insert SMS log with 'pending' status
            $createdAt = now();
            DB::table('sms_logs')->insert([
                'phone_no' => $phone,
                'message' => $smsText,
                'status' => 'pending',
                'error' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Prepare SMS data
            $model = [
                'phone_no' => $phone,
                'sms_text' => $smsText,
                'sec_key' => $securityKey,
                'sms_language' => 'urdu'
            ];

            $postString = http_build_query($model);

            // Send SMS via cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postString);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($postString)]);

            $curlResponse = curl_exec($ch);
            $curlError = curl_error($ch);

            // Identify the record to update
            $recordIdentifier = [
                'phone_no' => $phone,
                'created_at' => $createdAt,
            ];

            // Update SMS log based on response
            if ($curlError || !$curlResponse) {
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'failed',
                    'error' => $curlError ?: 'No response from API',
                    'updated_at' => now(),
                ]);
                \Log::error('SMS sending failed: ' . $curlError ?: 'No response from API');
            } else {
                $response = json_decode($curlResponse, true);
                if ($response && isset($response['status']) && $response['status'] === 'success') {
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'sent',
                        'error' => null,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $response['message'] ?? 'Unknown error',
                        'updated_at' => now(),
                    ]);
                    \Log::warning('SMS API response: ' . $curlResponse);
                }
            }

            curl_close($ch);
        }

        return response()->json(['success' => true, 'message' => 'Device status updated successfully']);
    } catch (\Exception $e) {
        \Log::error('Error in updateDeviceStatus: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}



public function vendorCaseDetails($applicantId)
{
    try {
        // Just get ALL data from vendors table
        $vendorData = DB::connection('mysql11')->table('vendors')
            ->where('applicant_id', $applicantId)
            ->first();

        if (!$vendorData) {
            // Return a simple error view
            return view('DD.vendor_case_details', [
                'error' => 'No vendor data found for applicant ID: ' . $applicantId,
                'vendorData' => null,
                'applicantInfo' => null
            ]);
        }

        // Convert to array to see all fields
        $vendorDataArray = (array) $vendorData;

        // Log the data to see what's available
        \Log::info('Vendor Data for ' . $applicantId . ': ' . json_encode(array_keys($vendorDataArray)));

        // Get applicant info
        $applicantInfo = DB::connection('mysql11')->table('applicants')
            ->where('id', $applicantId)
            ->first();

        // Pass SIMPLE data
        return view('DD.vendor_case_details', [
            'vendorData' => $vendorData,
            'applicantInfo' => $applicantInfo,
            'allFields' => array_keys($vendorDataArray) // For debugging
        ]);

    } catch (\Exception $e) {
        \Log::error('Error: ' . $e->getMessage());

        // Return a simple error page
        return response()->view('DD.vendor_case_details', [
            'error' => 'Error: ' . $e->getMessage(),
            'vendorData' => null,
            'applicantInfo' => null
        ]);
    }
}
    // technical

   public function techCommittee(Request $request)
{
    $type = $this->applicationService->resolveDdType($request);
    return view('DD.technical_committee', compact('type'));
}

    public function techSubmit(Request $request)
    {
        try {
            // Validation rules (removed name fields)
            $validated = $request->validate([
                'tech_meeting_date' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                    'after_or_equal:2020-01-01',
                ],
                'tech_special_remarks' => 'required|string|min:10|max:500',
                'tech_grievances_received' => 'required|integer|min:0|max:1000',
                'tech_grievances_addressed' => [
                    'required',
                    'integer',
                    'min:0',
                    'max:1000',
                    function ($attribute, $value, $fail) use ($request) {
                        $totalGrievances = $request->input('tech_grievances_received');
                        if ($value > $totalGrievances) {
                            $fail('The number of grievances addressed cannot exceed the total number of grievances received.');
                        }
                    },
                ],
                'tech_grievances_remarks' => 'nullable|string|min:10|max:500',
                'convener_cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/',
                ],
                'secretary_cnic' => [
                    'required',
                    'string',
                    'size:13',
                    'regex:/^[0-9]+$/',
                ],
                // Optional member fields (removed name validations)
                'ortho_prof_faisal_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'ortho_prof_faisal_remark' => 'nullable|string',
                'ortho_prof_iqbal_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'ortho_prof_iqbal_remark' => 'nullable|string',
                'ortho_asst_wajahat_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'ortho_asst_wajahat_remark' => 'nullable|string',
                'ent_prof_khalid_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'ent_prof_khalid_remark' => 'nullable|string',
                'ent_paed_imran_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'ent_paed_imran_remark' => 'nullable|string',
                'ent_asst_rabia_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'ent_asst_rabia_remark' => 'nullable|string',
                'audiologist_amna_cnic' => 'nullable|string|size:13|regex:/^[0-9]+$/',
                'audiologist_amna_remark' => 'nullable|string',
            ]);

            // Insert into technical_committee table
            $techCommitteeId = DB::connection('mysql11')
                ->table('technical_committee')
                ->insertGetId([
                    'tech_meeting_date' => $request->tech_meeting_date,
                    'tech_special_remarks' => $request->tech_special_remarks,
                    'tech_grievances_received' => $request->tech_grievances_received,
                    'tech_grievances_addressed' => $request->tech_grievances_addressed,
                    'tech_grievances_remarks' => $request->tech_grievances_remarks,
                    'tech_submitted_by' => auth()->user()->id,
                    'tech_submitted_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            // Define committee members (removed name fields, using title as name)
            $members = [
                'ortho_prof_faisal' => [
                    'cnic' => $request->ortho_prof_faisal_cnic,
                    'remarks' => $request->ortho_prof_faisal_remark,
                    'department' => 'Orthopedic',
                    'title' => 'Professor Dr. Faisal Masood',
                ],
                'ortho_prof_iqbal' => [
                    'cnic' => $request->ortho_prof_iqbal_cnic,
                    'remarks' => $request->ortho_prof_iqbal_remark,
                    'department' => 'Orthopedic',
                    'title' => 'Professor Muhammad Iqbal',
                ],
                'ortho_asst_wajahat' => [
                    'cnic' => $request->ortho_asst_wajahat_cnic,
                    'remarks' => $request->ortho_asst_wajahat_remark,
                    'department' => 'Orthopedic',
                    'title' => 'Dr. Wajahat Kamal',
                ],
                'ent_prof_khalid' => [
                    'cnic' => $request->ent_prof_khalid_cnic,
                    'remarks' => $request->ent_prof_khalid_remark,
                    'department' => 'ENT',
                    'title' => 'Professor Dr. Khalid Mehmood',
                ],
                'ent_paed_imran' => [
                    'cnic' => $request->ent_paed_imran_cnic,
                    'remarks' => $request->ent_paed_imran_remark,
                    'department' => 'ENT',
                    'title' => 'Dr. Imran Saeed',
                ],
                'ent_asst_rabia' => [
                    'cnic' => $request->ent_asst_rabia_cnic,
                    'remarks' => $request->ent_asst_rabia_remark,
                    'department' => 'ENT',
                    'title' => 'Dr. Rabia Zaman',
                ],
                'audiologist_amna' => [
                    'cnic' => $request->audiologist_amna_cnic,
                    'remarks' => $request->audiologist_amna_remark,
                    'department' => 'Audiology',
                    'title' => 'Ms. Amna Asghra',
                ],
            ];

            // Insert members
            foreach ($members as $key => $data) {
                if ($data['cnic'] || $data['remarks']) {
                    DB::connection('mysql11')
                        ->table('tech_committee_members')
                        ->updateOrInsert(
                            ['cnic' => $data['cnic'], 'technical_committee_id' => $techCommitteeId],
                            [
                                'title' => $data['title'],
                                'name' => $data['title'], // Use title as the name
                                'designation' => 'Member',
                                'department' => $data['department'],
                                'remarks' => $data['remarks'],
                                'meeting_date' => $request->tech_meeting_date,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]
                        );
                }
            }

            // Insert Convener
            DB::connection('mysql11')
                ->table('tech_committee_members')
                ->updateOrInsert(
                    ['cnic' => $request->convener_cnic, 'technical_committee_id' => $techCommitteeId],
                    [
                        'title' => 'DGSW&BM Punjab',
                        'name' => 'DGSW&BM Punjab', // Use title as name
                        'designation' => 'Convener',
                        'department' => 'Social Welfare',
                        'remarks' => null,
                        'meeting_date' => $request->tech_meeting_date,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

            // Insert Secretary
            DB::connection('mysql11')
                ->table('tech_committee_members')
                ->updateOrInsert(
                    ['cnic' => $request->secretary_cnic, 'technical_committee_id' => $techCommitteeId],
                    [
                        'title' => 'Director (CRPD) SW&BM, Punjab',
                        'name' => 'Director (CRPD) SW&BM, Punjab', // Use title as name
                        'designation' => 'Secretary',
                        'department' => 'Social Welfare',
                        'remarks' => null,
                        'meeting_date' => $request->tech_meeting_date,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

            return response()->json(['success' => true, 'message' => 'Technical Committee submitted successfully']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function adwcDashboardDirector()
    // {
    //     return view('DD.adwcDashboardDirector');
    // }

    public function adwcDashboardDirector(Request $request)
{
    $type = $this->applicationService->resolveDdType($request);
    return view('DD.adwcDashboardDirector', compact('type'));
}

  
public function forwardedCases(Request $request)
{
    $type = $this->applicationService->resolveDdType($request);
    
    $forwarded_cases = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'districts.id as district',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.nac_status',
            'assessments.scrty_status',
            'assessments.dwru_status',
            'assessments.forwarded_by_director',
            'assessments.forwarded_to_district',
            'assessments.forwarded_at',
            'ad_verifies.created_at as verification_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->distinct()
        ->where('assessments.forwarded_by_director', 1)
        ->whereNull('applicants.softdel');
    
    $this->applicationService->scopeApplicantsByDdType($forwarded_cases, $type);
    
    $forwarded_cases = $forwarded_cases->get();
    $forwarded_cases = $this->applicationService->attachVerifierNames($forwarded_cases, 'swoId');
    $totalForwarded = $forwarded_cases->count();

    return view('DD.casesForwarded', compact('forwarded_cases', 'totalForwarded', 'type'));
}


    // public function pendingCases()
    // {
    //     $pending_cases = DB::connection('mysql11')->table('applicants')
    //         ->join('users', 'users.id', '=', 'applicants.user_id')
    //         ->join('districts', 'users.district', '=', 'districts.id')
    //         ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
    //         ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
    //         ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
    //         ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
    //    //         ->select(
    //             'applicants.id as applicant_id',
    //             'applicants.name',
    //             'applicants.father_spouse_name as father_name',
    //             'applicants.cnic',
    //             'applicants.phone',
    //             'districts.id as district',
    //             'districts.name as district_name',
    //             'tehsils.name as tehsil_name',
    //             'assessments.dd_approval',
    //             'assessments.nac_status',
    //             'assessments.scrty_status',
    //             'assessments.dwru_status',
    //             'assessments.forwarded_by_director',
    //             'assessments.forwarded_to_district',
    //             'assessments.forwarded_at',
    //             'ad_verifies.created_at as verification_date',
    //             'devices.name as device_name',
    //             'applicants.swoId as swoId'
    //         )
    //         ->distinct()
    //         ->where('assessments.dd_approval', 'Accepted')
    //         ->where('assessments.dwru_status', 'Accept')
    //         ->where('ad_verifies.verification_status', 'data verified')
    //         ->whereNull('applicants.softdel')
    //         ->whereNotNull('applicants.parent_device')
    //         ->where(function ($query) {
    //             $query->where('assessments.forwarded_by_director', 0)
    //                 ->orWhereNull('assessments.forwarded_by_director');
    //         })
    //         ->get();

    //     $totalPending = $pending_cases->count();

    //     return view('DD.pendingCases', compact('pending_cases', 'totalPending'));
    // }

    public function pendingCases(Request $request)
{
    $type = $this->applicationService->resolveDdType($request);
    
    $pending_cases = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'districts.id as district',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.nac_status',
            'assessments.scrty_status',
            'assessments.dwru_status',
            'assessments.forwarded_by_director',
            'assessments.forwarded_to_district',
            'assessments.forwarded_at',
            'ad_verifies.created_at as verification_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->distinct()
        ->where('assessments.dd_approval', 'Accepted')
        ->where('assessments.dwru_status', 'Accept')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->where(function ($query) {
            $query->where('assessments.forwarded_by_director', 0)
                ->orWhereNull('assessments.forwarded_by_director');
        });
    
    $this->applicationService->scopeApplicantsByDdType($pending_cases, $type);
    
    $pending_cases = $pending_cases->get();
    $pending_cases = $this->applicationService->attachVerifierNames($pending_cases, 'swoId');
    $totalPending = $pending_cases->count();

    return view('DD.pendingCases', compact('pending_cases', 'totalPending', 'type'));
}

    // stats

    public function divisionStatsDashboard()
    {
        // Get the logged-in user's division
        $authUserDivision = auth()->user()->division;

        // 1. Total Applications
        $submittedCount = DB::connection('mysql11')->table('applicants')
            ->where('division', $authUserDivision)
            ->whereNull('softdel')
            ->whereNotNull('parent_device')
            ->count();

        // 2. Verified Applications
        $verifiedCount = DB::connection('mysql11')->table('applicants')
            ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->where('applicants.division', $authUserDivision)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->count();

        // 3. NAC Status Counts
        $nacStatusesRaw = DB::connection('mysql11')->table('applicants')
            ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->where('applicants.division', $authUserDivision)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->groupBy('assessments.nac_status')
            ->selectRaw('assessments.nac_status, COUNT(*) as count')
            ->pluck('count', 'nac_status')
            ->toArray();

        $nacStatuses = [
            'Accept' => $nacStatusesRaw['Accept'] ?? 0,
            'Reject' => ($nacStatusesRaw['Rejected (Criteria)'] ?? 0) + ($nacStatusesRaw['Rejected (Correction)'] ?? 0),
            'Absent' => $nacStatusesRaw['Absent'] ?? 0,
            'Referred' => $nacStatusesRaw['Referred for Therapy'] ?? 0,
        ];

        // 4. SC Status Counts
        $scrtyStatusesRaw = DB::connection('mysql11')->table('applicants')
            ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->where('applicants.division', $authUserDivision)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->groupBy('assessments.scrty_status')
            ->selectRaw('assessments.scrty_status, COUNT(*) as count')
            ->pluck('count', 'scrty_status')
            ->toArray();

        $scrtyStatuses = [
            'Accept' => $scrtyStatusesRaw['Accept'] ?? 0,
            'Reject' => ($scrtyStatusesRaw['Rejected (Criteria)'] ?? 0) + ($scrtyStatusesRaw['Rejected (Correction)'] ?? 0),
            'Absent' => $scrtyStatusesRaw['Absent'] ?? 0,
        ];

        // 5. DWRU Status Counts
        $dwruStatusesRaw = DB::connection('mysql11')->table('applicants')
            ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->where('applicants.division', $authUserDivision)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->groupBy('assessments.dwru_status')
            ->selectRaw('assessments.dwru_status, COUNT(*) as count')
            ->pluck('count', 'dwru_status')
            ->toArray();

        $dwruStatuses = [
            'Accept' => $dwruStatusesRaw['Accept'] ?? 0,
            'Reject' => ($dwruStatusesRaw['Rejected (Criteria)'] ?? 0) + ($dwruStatusesRaw['Rejected (Correction)'] ?? 0),
            'Absent' => $dwruStatusesRaw['Absent'] ?? 0,
        ];

        // 6. NAC Approved
        $nacApprovedCount = $nacStatuses['Accept'];

        // 7. Scrutiny Approved
        $scrtyApprovedCount = $scrtyStatuses['Accept'];

        // 8. DWRU Approved
        $dwruApprovedCount = $dwruStatuses['Accept'];

        // 9. Director (CRPD) Forwarded
        $directorForwardedCount = DB::connection('mysql11')->table('applicants')
            ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->whereNotNull('assessments.forwarded_by_director')
            ->where('applicants.division', $authUserDivision)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->count();

        // 10. Device Handover
        $deviceData = DB::connection('mysql11')->table('assessments')
            ->join('applicants', 'assessments.application_id', '=', 'applicants.id')
            ->join('devices', 'applicants.device', '=', 'devices.id')
            ->where('assessments.device_received_status', 'Received')
            ->where('applicants.division', $authUserDivision)
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->groupBy('devices.name')
            ->selectRaw('devices.name as device_name, COUNT(*) as device_count')
            ->orderBy('device_count', 'desc')
            ->get();

        // Sum device_count for total device handover count
        $deviceHandoverCount = $deviceData->sum('device_count');

        // 11. DD Approval
        $ddApprovalCount = DB::connection('mysql11')->table('applicants')
            ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
            ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
            ->where('assessments.dd_approval', 'accepted')
            ->where('applicants.division', $authUserDivision)
            ->where('ad_verifies.verification_status', 'data verified')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->count();

        return view('DD.division_stats_dashboard', compact(
            'submittedCount',
            'verifiedCount',
            'nacApprovedCount',
            'scrtyApprovedCount',
            'dwruApprovedCount',
            'directorForwardedCount',
            'deviceHandoverCount',
            'nacStatuses',
            'scrtyStatuses',
            'dwruStatuses',
            'ddApprovalCount',
            'deviceData'
        ));
    }

    public function districtStats($metric)
    {
        $authUserDivision = auth()->user()->division;

        // Fetch districts for the user's division
        $districts = DB::connection('mysql11')->table('districts')
            ->where('division_id', $authUserDivision)
            ->pluck('name', 'id')
            ->toArray();

        $districtCounts = [];
        foreach ($districts as $districtId => $districtName) {
            $query = DB::connection('mysql11')->table('applicants')
                ->where('applicants.district', $districtId)
                ->whereNull('applicants.softdel')
                ->whereNotNull('applicants.parent_device');

            switch ($metric) {
                case 'total':
                    $count = $query->count();
                    break;
                case 'verified':
                    $count = $query->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                        ->where('ad_verifies.verification_status', 'data verified')
                        ->count();
                    break;
                case 'dd_approval':
                    $count = $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                        ->where('assessments.dd_approval', 'accepted')
                        ->where('ad_verifies.verification_status', 'data verified')
                        ->count();
                    break;
                case 'nac_approved':
                    $count = $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                        ->where('assessments.nac_status', 'Accept')
                        ->where('ad_verifies.verification_status', 'data verified')
                        ->count();
                    break;
                case 'sc_approved':
                    $count = $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                        ->where('assessments.scrty_status', 'Accept')
                        ->where('ad_verifies.verification_status', 'data verified')
                        ->count();
                    break;
                case 'dwru_approved':
                    $count = $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                        ->where('assessments.dwru_status', 'Accept')
                        ->where('ad_verifies.verification_status', 'data verified')
                        ->count();
                    break;
                case 'director_forwarded':
                    $count = $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                        ->whereNotNull('assessments.forwarded_by_director')
                        ->where('ad_verifies.verification_status', 'data verified')
                        ->count();
                    break;
                case 'device_handover':
                    $count = $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                        ->join('devices', 'applicants.device', '=', 'devices.id')
                        ->where('assessments.device_received_status', 'Received')
                        ->count();
                    break;
                default:
                    $count = 0;
                    break;
            }

            $districtCounts[] = [
                'id' => $districtId,
                'name' => $districtName,
                'count' => $count,
            ];
        }

        $metricTitles = [
            'total' => 'Total Applications',
            'verified' => 'Verified Applications',
            'dd_approval' => 'DD Approval',
            'nac_approved' => 'NAC Approved',
            'sc_approved' => 'SC Approved',
            'dwru_approved' => 'DWRU Approved',
            'director_forwarded' => 'Director (CRPD) Forwarded',
            'device_handover' => 'Device Handover',
        ];

        $metricTitle = $metricTitles[$metric] ?? 'Statistics';

        return view('DD.district_stats', compact('districtCounts', 'metric', 'metricTitle'));
    }

    public function applicantList($metric, $districtId)
    {
        $authUserDivision = auth()->user()->division;

        // Verify the district belongs to the user's division
        $district = DB::connection('mysql11')->table('districts')
            ->where('id', $districtId)
            ->where('division_id', $authUserDivision)
            ->first();

        if (!$district) {
            abort(403, 'Unauthorized access to district.');
        }

        $query = DB::connection('mysql11')->table('applicants')
        ->select(
                'applicants.name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'tehsils.name as tehsil_name',
                'devices.name as device_name'
            )
            ->join('devices', 'applicants.device', '=', 'devices.id')
            ->join('districts', 'applicants.district', '=', 'districts.id')
            ->join('tehsils', 'applicants.tehsil', '=', 'tehsils.id')
            ->where('applicants.district', $districtId)
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device');

        switch ($metric) {
            case 'total':
                // No additional conditions
                break;
            case 'verified':
                $query->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                    ->where('ad_verifies.verification_status', 'data verified');
                break;
            case 'dd_approval':
                $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                    ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                    ->where('assessments.dd_approval', 'accepted')
                    ->where('ad_verifies.verification_status', 'data verified');
                break;
            case 'nac_approved':
                $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                    ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                    ->where('assessments.nac_status', 'Accept')
                    ->where('ad_verifies.verification_status', 'data verified');
                break;
            case 'sc_approved':
                $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                    ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                    ->where('assessments.scrty_status', 'Accept')
                    ->where('ad_verifies.verification_status', 'data verified');
                break;
            case 'dwru_approved':
                $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                    ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                    ->where('assessments.dwru_status', 'Accept')
                    ->where('ad_verifies.verification_status', 'data verified');
                break;
            case 'director_forwarded':
                $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                    ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
                    ->whereNotNull('assessments.forwarded_by_director')
                    ->where('ad_verifies.verification_status', 'data verified');
                break;
            case 'device_handover':
                $query->join('assessments', 'applicants.id', '=', 'assessments.application_id')
                    ->where('assessments.device_received_status', 'Received');
                break;
            default:
                $query->whereRaw('1 = 0'); // Return empty result for invalid metric
                break;
        }

        $applicants = $query->get();

        $metricTitles = [
            'total' => 'Total Applications',
            'verified' => 'Verified Applications',
            'dd_approval' => 'DD Approval',
            'nac_approved' => 'NAC Approved',
            'sc_approved' => 'SC Approved',
            'dwru_approved' => 'DWRU Approved',
            'director_forwarded' => 'Director (CRPD) Forwarded',
            'device_handover' => 'Device Handover',
        ];

        $metricTitle = $metricTitles[$metric] ?? 'Applicants';
        $districtName = $district->name;

        return view('DD.applicant_list', compact('applicants', 'metric', 'districtName', 'metricTitle'));
    }


   public function deputyDirectorStatsDashboard()
{
    // Get the logged-in user's district
    $authUserDistrict = auth()->user()->district;

    // 1. Total Applications
    $submittedCount = DB::connection('mysql11')->table('applicants')
        ->where('district', $authUserDistrict)
        ->whereNull('softdel')
        ->whereNotNull('parent_device')
        ->count();

    // 2. Verified Applications
    $verifiedCount = DB::connection('mysql11')->table('applicants')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->count();

    // 3. NAC Status Counts
    $nacStatusesRaw = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('assessments.nac_status')
        ->selectRaw('assessments.nac_status, COUNT(*) as count')
        ->pluck('count', 'nac_status')
        ->toArray();

    $nacStatuses = [
        'Accept' => $nacStatusesRaw['Accept'] ?? 0,
        'Reject' => ($nacStatusesRaw['Rejected (Criteria)'] ?? 0) + ($nacStatusesRaw['Rejected (Correction)'] ?? 0),
        'Absent' => $nacStatusesRaw['Absent'] ?? 0,
        'Referred' => $nacStatusesRaw['Referred for Therapy'] ?? 0,
    ];

    // 4. SC Status Counts
    $scrtyStatusesRaw = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('assessments.scrty_status')
        ->selectRaw('assessments.scrty_status, COUNT(*) as count')
        ->pluck('count', 'scrty_status')
        ->toArray();

    $scrtyStatuses = [
        'Accept' => $scrtyStatusesRaw['Accept'] ?? 0,
        'Reject' => ($scrtyStatusesRaw['Rejected (Criteria)'] ?? 0) + ($scrtyStatusesRaw['Rejected (Correction)'] ?? 0),
        'Absent' => $scrtyStatusesRaw['Absent'] ?? 0,
    ];

    // 5. DWRU Status Counts
    $dwruStatusesRaw = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('assessments.dwru_status')
        ->selectRaw('assessments.dwru_status, COUNT(*) as count')
        ->pluck('count', 'dwru_status')
        ->toArray();

    $dwruStatuses = [
        'Accept' => $dwruStatusesRaw['Accept'] ?? 0,
        'Reject' => ($dwruStatusesRaw['Rejected (Criteria)'] ?? 0) + ($dwruStatusesRaw['Rejected (Correction)'] ?? 0),
        'Absent' => $dwruStatusesRaw['Absent'] ?? 0,
    ];

    // 6. NAC Approved
    $nacApprovedCount = $nacStatuses['Accept'];

    // 7. Scrutiny Approved
    $scrtyApprovedCount = $scrtyStatuses['Accept'];

    // 8. DWRU Approved
    $dwruApprovedCount = $dwruStatuses['Accept'];

    // 9. Director (CRPD) Forwarded
    $directorForwardedCount = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->whereNotNull('assessments.forwarded_by_director')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->count();

    // 10. Device Handover (Adjusted Query)
    $deviceData = DB::connection('mysql11')->table('assessments')
        ->join('applicants', 'assessments.application_id', '=', 'applicants.id')
        ->join('devices', 'applicants.device', '=', 'devices.id')
        ->where('assessments.device_received_status', 'Received')
        ->where('applicants.district', $authUserDistrict)
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('devices.name')
        ->selectRaw('devices.name as device_name, COUNT(*) as device_count')
        ->orderBy('device_count', 'desc')
        ->get();

    // Sum device_count for total device handover count
    $deviceHandoverCount = $deviceData->sum('device_count');

    // 11. DD Approval
    $ddApprovalCount = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('assessments.dd_approval', 'accepted')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->count();

    return view('DD.deputy_director_stats_dashboard', compact(
        'submittedCount',
        'verifiedCount',
        'nacApprovedCount',
        'scrtyApprovedCount',
        'dwruApprovedCount',
        'directorForwardedCount',
        'deviceHandoverCount',
        'nacStatuses',
        'scrtyStatuses',
        'dwruStatuses',
        'ddApprovalCount',
        'deviceData' // Pass deviceData to the view if needed
    ));
}

    public function directorStatsDashboard()
{
    // 1. Total Applications
    $submittedCount = DB::connection('mysql11')->table('applicants')
        ->whereNull('softdel')
        ->whereNotNull('parent_device')
        ->count();

    // 2. Verified Applications
    $verifiedCount = DB::connection('mysql11')->table('applicants')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->count();

    // 3. NAC Status Counts
    $nacStatusesRaw = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('assessments.nac_status')
        ->selectRaw('assessments.nac_status, COUNT(*) as count')
        ->pluck('count', 'nac_status')
        ->toArray();

    $nacStatuses = [
        'Accept' => $nacStatusesRaw['Accept'] ?? 0,
        'Reject' => ($nacStatusesRaw['Rejected (Criteria)'] ?? 0) + ($nacStatusesRaw['Rejected (Correction)'] ?? 0),
        'Absent' => $nacStatusesRaw['Absent'] ?? 0,
    ];

    // 4. SC Status Counts
    $scrtyStatusesRaw = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('assessments.scrty_status')
        ->selectRaw('assessments.scrty_status, COUNT(*) as count')
        ->pluck('count', 'scrty_status')
        ->toArray();

    $scrtyStatuses = [
        'Accept' => $scrtyStatusesRaw['Accept'] ?? 0,
        'Reject' => ($scrtyStatusesRaw['Rejected (Criteria)'] ?? 0) + ($scrtyStatusesRaw['Rejected (Correction)'] ?? 0),
        'Absent' => $scrtyStatusesRaw['Absent'] ?? 0,
    ];

    // 5. DWRU Status Counts
    $dwruStatusesRaw = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('assessments.dwru_status')
        ->selectRaw('assessments.dwru_status, COUNT(*) as count')
        ->pluck('count', 'dwru_status')
        ->toArray();

    $dwruStatuses = [
        'Accept' => $dwruStatusesRaw['Accept'] ?? 0,
        'Reject' => ($dwruStatusesRaw['Rejected (Criteria)'] ?? 0) + ($dwruStatusesRaw['Rejected (Correction)'] ?? 0),
        'Absent' => $dwruStatusesRaw['Absent'] ?? 0,
    ];

    // 6. NAC Approved
    $nacApprovedCount = $nacStatuses['Accept'];

    // 7. Scrutiny Approved
    $scrtyApprovedCount = $scrtyStatuses['Accept'];

    // 8. DWRU Approved
    $dwruApprovedCount = $dwruStatuses['Accept'];

    // 9. Director (CRPD) Forwarded
    $directorForwardedCount = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->whereNotNull('assessments.forwarded_by_director')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->count();

    // 10. Device Handover
    $deviceData = DB::connection('mysql11')->table('assessments')
        ->join('applicants', 'assessments.application_id', '=', 'applicants.id')
        ->join('devices', 'applicants.device', '=', 'devices.id')
        ->where('assessments.device_received_status', 'Received')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('devices.name')
        ->selectRaw('devices.name as device_name, COUNT(*) as device_count')
        ->orderBy('device_count', 'desc')
        ->get();

    // Sum device_count for total device handover count
    $deviceHandoverCount = $deviceData->sum('device_count');

    // 11. DD Approval
    $ddApprovalCount = DB::connection('mysql11')->table('applicants')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->join('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->where('assessments.dd_approval', 'accepted')
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->count();

    return view('DD.director_stats', compact(
        'submittedCount',
        'verifiedCount',
        'nacApprovedCount',
        'scrtyApprovedCount',
        'dwruApprovedCount',
        'directorForwardedCount',
        'deviceHandoverCount',
        'nacStatuses',
        'scrtyStatuses',
        'dwruStatuses',
        'ddApprovalCount',
        'deviceData' // Added for potential use in the view
    ));
}
public function getHimmatStats()
{
    $user_district = auth()->user()->district;

    $HC = DB::Select("SELECT
    btehsils.name,

    COUNT(a.id) AS total_accounts,

    COUNT(CASE WHEN a.campofficer_id IS NOT NULL THEN 1 END) AS verified,

    COUNT(CASE WHEN a.campofficer_id IS NULL THEN 1 END) AS pending,

    COUNT(CASE
        WHEN a.campofficer_id IS not  NULL AND a.bvs_status != '4' THEN 1
    END) AS issues_pending,
     COUNT(CASE
        WHEN hcbop_registrations.temp_block IS not  NULL THEN hcbop_registrations.id
    END) AS 'block'

FROM
    pwd.hc_accounts AS a
LEFT JOIN
    pwd.btehsils ON a.tehsil = btehsils.id

    left join hcbop_registrations on hcbop_registrations.id=a.registrations_id
WHERE a.district = '$user_district'
    AND a.pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcboptrans_responses)
GROUP BY
    a.tehsil
");
    return view('DD.HCstats', compact('HC'));
}






// update details of the applicants

public function uptDetails()
{
    $authUserDistrict = auth()->user()->district;
    $applicants = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name as father_name',
            'applicants.cnic',
            'applicants.phone',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'assessments.dd_approval',
            'assessments.nac_status',
            'ad_verifies.created_at as verification_date',
            'devices.name as device_name',
            'applicants.swoId as swoId'
        )
        ->distinct()
        ->where('assessments.dd_approval', 'Accepted')
        ->where('applicants.district', $authUserDistrict)
        ->where('ad_verifies.verification_status', 'data verified')
        ->whereNull('applicants.softdel')
        ->whereNull('assessments.device_received_status')
        ->whereNotNull('applicants.parent_device')

        ->get();
    $total_count = $applicants->count();
    return view('DD.uptDetails', compact('applicants', 'total_count'));
}

public function uptApplicantsDetails($id)
{
    $authUserDistrict = Auth::user()->district;

    $applicant = DB::connection('mysql11')
        ->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
        ->leftJoin('parent_devices', 'applicants.parent_device', '=', 'parent_devices.id')
        ->select(
            'applicants.id',
            'applicants.name',
            'applicants.cnic',
            'applicants.father_spouse_name as father_name',
            'applicants.phone',
            'applicants.email',
            'applicants.address',
            'districts.id as district',
            'districts.name as district',
            'tehsils.id as tehsil_id',
            'tehsils.name as tehsil',
            'devices.id as device',
            'devices.name as device_name',
            'parent_devices.id as parent_device',
            'parent_devices.name as parent_device_name'
        )
        ->where('applicants.id', $id)
        ->where('applicants.district', $authUserDistrict)
        ->first();

    if (!$applicant) {
        return redirect()->route('uptDetails')->with('error', 'Applicant not found.');
    }

    $districts = DB::connection('mysql11')->table('districts')
        ->select('id', 'name')->get();
    $tehsils = DB::connection('mysql11')->table('tehsils')
        ->select('id', 'name')->get();
    $devices = DB::connection('mysql11')->table('devices')
        ->select('id', 'name')->get();
    $parent_devices = DB::connection('mysql11')->table('parent_devices')
        ->select('id', 'name')->get();

    return view('DD.uptApplicants', compact('applicant', 'districts', 'tehsils', 'devices', 'parent_devices'));

}



public function updateApplicant(Request $request, $id)
{
    $authUserDistrict = Auth::user()->district;
    $userId = Auth::user()->id;

    try {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cnic' => 'required|string|max:13',
            'father_name' => 'required|string|max:255',
            'phone' => 'required|string|max:11',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'district' => [
                'required',
                Rule::exists('mysql11.districts', 'id'),
            ],
            'tehsil' => [
                'required',
                Rule::exists('mysql11.tehsils', 'id'),
            ],
            'device' => [
                'required',
                Rule::exists('mysql11.devices', 'id'),
            ],
            // Remove parent_device from validation since it will be derived
        ]);

        // Fetch the parent_device from the devices table based on the validated device ID
        $device = DB::connection('mysql11')
            ->table('devices')
            ->where('id', $validated['device'])
        ->select('parent_device')
            ->first();

        if (!$device) {
            return redirect()->route('uptDetails')->with('error', 'Device not found.');
        }

        $parentDeviceId = $device->parent_device;

        $applicant = DB::connection('mysql11')
            ->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->where('applicants.id', $id)
            ->where('applicants.district', $authUserDistrict)
        ->select(
                'applicants.name',
                'applicants.cnic',
                'applicants.father_spouse_name as father_name',
                'applicants.phone',
                'applicants.email',
                'applicants.address',
                'applicants.district',
                'applicants.tehsil',
                'applicants.device',
                'applicants.parent_device'
            )
            ->first();

        if (!$applicant) {
            return redirect()->route('uptDetails')->with('error', 'Applicant not found.');
        }

        $updateData = [
            'applicant_id' => $id,
            'updated_by' => $userId,
        ];

        // Track changes for audit trail
        foreach (['name', 'cnic', 'father_name', 'phone', 'email', 'address', 'district', 'tehsil', 'device', 'parent_device'] as $field) {
            $newValue = $field === 'parent_device' ? $parentDeviceId : $validated[$field] ?? $applicant->$field;
            if ($applicant->$field != $newValue) {
                $updateData[$field] = $applicant->$field;
                $updateData["new_$field"] = $newValue;
            }
        }

        if (count($updateData) > 2) {
            DB::connection('mysql11')->table('updated_details')->insert($updateData);
        }

        // Update applicants table
        DB::connection('mysql11')->table('applicants')
            ->where('id', $id)
            ->update([
                'name' => $validated['name'],
                'cnic' => $validated['cnic'],
                'father_spouse_name' => $validated['father_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'address' => $validated['address'],
                'district' => $validated['district'],
                'tehsil' => $validated['tehsil'],
                'device' => $validated['device'],
                'parent_device' => $parentDeviceId, // Use derived parent_device
                'updated_at' => now(),
            ]);

        // Update ad_verifies table
        DB::connection('mysql11')->table('ad_verifies')
            ->where('applicant_id', $id)
            ->update([
                'device' => $validated['device'],
                'parent_device' => $parentDeviceId, // Use derived parent_device
                'updated_at' => now(),
            ]);

        return redirect()->route('applicant.update', $id)->with('success', 'Applicant details updated successfully.');
    } catch (\Exception $e) {
        \Log::error('Update Applicant Error: ' . $e->getMessage());
        return redirect()->route('applicant.update', $id)->with('error', 'Failed to update applicant: ' . $e->getMessage());
    }
}

    public function adwcComplaint(Request $request)
    {
        // Existing code (unchanged)
        $district = $request->input('district', 1);
        $complaintsApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccompainthistory?district={$district}";
        $categoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccategory?system_id=156";
        $subcategoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwcsubcategory?category_id=317";

        $headers = [
            'Accept' => 'application/json',
            'secret' => 'UJBJgvHTFCfwBKgeelfscRWeB77RKlABekYgyY0FYpki6mGk8Y8iTPkiK0DgFUOm',
            'Content-Type' => 'application/json',
        ];

        try {
            $categoriesResponse = Http::withHeaders($headers)->get($categoriesApiUrl);
            $categories = [];
            if ($categoriesResponse->successful()) {
                $categoryData = $categoriesResponse->json();
                if (isset($categoryData['category']) && is_array($categoryData['category'])) {
                    $categories = array_map(function ($cat) {
                        return ['value' => $cat['id'], 'label' => $cat['name']];
                    }, $categoryData['category']);
                }
            } else {
                Log::warning('Categories API request failed', [
                    'status' => $categoriesResponse->status(),
                    'body' => $categoriesResponse->body(),
                ]);
            }

            $subcategoriesResponse = Http::withHeaders($headers)->get($subcategoriesApiUrl);
            $subcategories = [];
            if ($subcategoriesResponse->successful()) {
                $subcategoryData = $subcategoriesResponse->json();
                if (isset($subcategoryData['subcategory']) && is_array($subcategoryData['subcategory'])) {
                    $subcategories = array_map(function ($sub) {
                        return ['value' => $sub['id'], 'label' => $sub['name']];
                    }, $subcategoryData['subcategory']);
                }
            } else {
                Log::warning('Subcategories API request failed', [
                    'status' => $subcategoriesResponse->status(),
                    'body' => $subcategoriesResponse->body(),
                ]);
            }

            $categoryLookup = collect($categories)->keyBy('value')->toArray();
            $subcategoryLookup = collect($subcategories)->keyBy('value')->toArray();

            $complaintsResponse = Http::withHeaders($headers)->get($complaintsApiUrl);
            $complaints = [];

            if ($complaintsResponse->successful()) {
                $data = $complaintsResponse->json();
                if (isset($data['status']) && $data['status'] === 200 && isset($data['complaint']) && is_array($data['complaint'])) {
                    $complaints = array_map(function ($item) use ($categoryLookup, $subcategoryLookup) {
                        $categoryValue = $item['category'] ?? null;
                        $subcategoryValue = $item['subcategory'] ?? null;
                        return [
                            'id' => $item['id'] ?? null,
                            'name' => $item['name'] ?? 'N/A',
                            'cnic' => $item['cnic'] ?? 'N/A',
                            'phoneno' => $item['phoneno'] ?? 'N/A',
                            'complaint_type' => $item['complaint_type'] ?? 'N/A',
                            'complaint_details' => $item['complaint_details'] ?? 'N/A',
                            'reg_date' => $item['reg_date'] ?? 'N/A',
                            'complaint_file' => $item['complaint_file'] ? "https://complaint-swbm-mis.punjab.gov.pk/pics/{$item['complaint_file']}" : null,
                            'complaint_audio' => $item['complaint_audio'] ? "https://complaint-swbm-mis.punjab.gov.pk/audio/{$item['complaint_audio']}" : null,
                            'category' => $categoryValue,
                            'subcategory' => $subcategoryValue,
                            'category_name' => $categoryLookup[$categoryValue]['label'] ?? 'Unknown Category',
                            'subcategory_name' => $subcategoryLookup[$subcategoryValue]['label'] ?? 'Unknown Subcategory',
                            'district_name' => $item['district_name'] ?? 'N/A',
                            'tehsil_name' => $item['tehsil_name'] ?? 'N/A',
                            'status' => $item['status'] ?? 'N/A',
                            'transfer' => $item['transfer'] ?? 'N/A',
                            'l1_remark' => $item['l1_remark'] ?? 'N/A',
                            'l2_remark' => $item['l2_remark'] ?? 'N/A',
                            'l3_remark' => $item['l3_remark'] ?? 'N/A',
                            'l4_remark' => $item['l4_remark'] ?? 'N/A',
                            'l5_remark' => $item['l5_remark'] ?? 'N/A',
                        ];
                    }, $data['complaint']);
                } else {
                    session()->flash('message', 'No complaints found or invalid API response.');
                }
            } else {
                Log::warning('Complaints API request failed', [
                    'status' => $complaintsResponse->status(),
                    'body' => $complaintsResponse->body(),
                ]);
                session()->flash('message', 'Failed to fetch complaints from API.');
            }

            return view('DD.ddComplaintADWC', compact('complaints', 'district', 'categories', 'subcategories'));
        } catch (\Exception $e) {
            Log::error('Error processing complaints', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'An error occurred while loading complaints.');
            return view('DD.ddComplaintADWC', [
                'complaints' => [],
                'district' => $district,
                'categories' => $categories,
                'subcategories' => $subcategories,
            ]);
        }
    }
    public function getComplaintDetails($id, Request $request)
    {
        $district = $request->input('district', 1);
        $complaintsApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccompainthistory?district={$district}";
        $categoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccategory?system_id=156";
        $subcategoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwcsubcategory?category_id=317";

        $headers = [
            'Accept' => 'application/json',
            'secret' => env('API_SECRET', 'UJBJgvHTFCfwBKgeelfscRWeB77RKlABekYgyY0FYpki6mGk8Y8iTPkiK0DgFUOm'),
            'Content-Type' => 'application/json',
        ];

        try {
            $categories = Cache::remember('categories', now()->addHour(), function () use ($headers, $categoriesApiUrl) {
                $response = Http::withHeaders($headers)->get($categoriesApiUrl);
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['category']) && is_array($data['category'])) {
                        return array_map(function ($cat) {
                            return ['value' => $cat['id'], 'label' => $cat['name']];
                        }, $data['category']);
                    }
                }
                return [];
            });

            $subcategories = Cache::remember('subcategories', now()->addHour(), function () use ($headers, $subcategoriesApiUrl) {
                $response = Http::withHeaders($headers)->get($subcategoriesApiUrl);
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['subcategory']) && is_array($data['subcategory'])) {
                        return array_map(function ($sub) {
                            return ['value' => $sub['id'], 'label' => $sub['name']];
                        }, $data['subcategory']);
                    }
                }
                return [];
            });

            $categoryLookup = collect($categories)->keyBy('value')->toArray();
            $subcategoryLookup = collect($subcategories)->keyBy('value')->toArray();

            $complaintsResponse = Http::withHeaders($headers)->get($complaintsApiUrl);
            if ($complaintsResponse->successful()) {
                $data = $complaintsResponse->json();
                if (isset($data['status']) && $data['status'] === 200 && is_array($data['complaint'])) {
                    $complaint = collect($data['complaint'])->firstWhere('id', $id);
                    if ($complaint && ($complaint['status'] ?? '') === 'inprocess' && ($complaint['transfer'] ?? '') === 'L2') {
                        $complaint = [
                            'id' => $complaint['id'] ?? null,
                            'name' => $complaint['name'] ?? 'N/A',
                            'cnic' => $complaint['cnic'] ?? 'N/A',
                            'phoneno' => $complaint['phoneno'] ?? 'N/A',
                            'complaint_type' => $complaint['complaint_type'] ?? 'N/A',
                            'complaint_details' => $complaint['complaint_details'] ?? 'N/A',
                            'reg_date' => $complaint['reg_date'] ?? 'N/A',
                            'complaint_file' => $complaint['complaint_file'] ? "https://complaint-swbm-mis.punjab.gov.pk/pics/{$complaint['complaint_file']}" : null,
                            'complaint_audio' => $complaint['complaint_audio'] ? "https://complaint-swbm-mis.punjab.gov.pk/audio/{$complaint['complaint_audio']}" : null,
                            'category_name' => $categoryLookup[$complaint['category']]['label'] ?? 'Unknown Category',
                            'subcategory_name' => $subcategoryLookup[$complaint['subcategory']]['label'] ?? 'Unknown Subcategory',
                            'district_name' => $complaint['district_name'] ?? 'N/A',
                            'status' => $complaint['status'] ?? 'N/A',
                            'transfer' => $complaint['transfer'] ?? 'N/A',
                            'l1_remark' => $complaint['l1_remark'] ?? 'N/A',
                        ];
                        return response()->json(['complaint' => $complaint], 200);
                    }
                    return response()->json(['message' => 'Complaint not found or does not meet criteria'], 404);
                }
                return response()->json(['message' => 'Invalid API response'], 400);
            }
            Log::warning('Complaint details API request failed', [
                'status' => $complaintsResponse->status(),
                'body' => $complaintsResponse->body(),
            ]);
            return response()->json(['message' => 'Failed to fetch complaint data'], 500);
        } catch (\Exception $e) {
            Log::error('Error fetching complaint details', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['message' => 'Server error'], 500);
        }
    }

    public function refreshComplaints(Request $request)
    {
        $district = $request->input('district', 1);
        $complaintsApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccompainthistory?district={$district}";
        $categoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccategory?system_id=156";
        $subcategoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwcsubcategory?category_id=317";

        $headers = [
            'Accept' => 'application/json',
            'secret' => env('API_SECRET', 'UJBJgvHTFCfwBKgeelfscRWeB77RKlABekYgyY0FYpki6mGk8Y8iTPkiK0DgFUOm'),
            'Content-Type' => 'application/json',
        ];

        try {
            $categoriesResponse = Http::withHeaders($headers)->get($categoriesApiUrl);
            $categories = [];
            if ($categoriesResponse->successful()) {
                $categoryData = $categoriesResponse->json();
                if (isset($categoryData['category']) && is_array($categoryData['category'])) {
                    $categories = array_map(function ($cat) {
                        return ['value' => $cat['id'], 'label' => $cat['name']];
                    }, $categoryData['category']);
                }
            }

            $subcategoriesResponse = Http::withHeaders($headers)->get($subcategoriesApiUrl);
            $subcategories = [];
            if ($subcategoriesResponse->successful()) {
                $subcategoryData = $subcategoriesResponse->json();
                if (isset($subcategoryData['subcategory']) && is_array($subcategoryData['subcategory'])) {
                    $subcategories = array_map(function ($sub) {
                        return ['value' => $sub['id'], 'label' => $sub['name']];
                    }, $subcategoryData['subcategory']);
                }
            }

            $categoryLookup = collect($categories)->keyBy('value')->toArray();
            $subcategoryLookup = collect($subcategories)->keyBy('value')->toArray();

            $complaintsResponse = Http::withHeaders($headers)->get($complaintsApiUrl);
            $complaints = [];

            if ($complaintsResponse->successful()) {
                $data = $complaintsResponse->json();
                if (isset($data['status']) && $data['status'] === 200 && isset($data['complaint']) && is_array($data['complaint'])) {
                    $complaints = array_filter($data['complaint'], function ($item) {
                        return ($item['status'] ?? '') === 'inprocess' && ($item['transfer'] ?? '') === 'L2';
                    });

                    $complaints = array_map(function ($item) use ($categoryLookup, $subcategoryLookup) {
                        $categoryValue = $item['category'] ?? null;
                        $subcategoryValue = $item['subcategory'] ?? null;
                        return [
                            'id' => $item['id'] ?? null,
                            'name' => $item['name'] ?? 'N/A',
                            'cnic' => $item['cnic'] ?? 'N/A',
                            'phoneno' => $item['phoneno'] ?? 'N/A',
                            'complaint_type' => $item['complaint_type'] ?? 'N/A',
                            'complaint_details' => $item['complaint_details'] ?? 'N/A',
                            'reg_date' => $item['reg_date'] ?? 'N/A',
                            'complaint_file' => $item['complaint_file'] ? "https://complaint-swbm-mis.punjab.gov.pk/pics/{$item['complaint_file']}" : null,
                            'complaint_audio' => $item['complaint_audio'] ? "https://complaint-swbm-mis.punjab.gov.pk/audio/{$item['complaint_audio']}" : null,
                            'category' => $categoryValue,
                            'subcategory' => $subcategoryValue,
                            'category_name' => $categoryLookup[$categoryValue]['label'] ?? 'Unknown Category',
                            'subcategory_name' => $subcategoryLookup[$subcategoryValue]['label'] ?? 'Unknown Subcategory',
                            'district_name' => $item['district_name'] ?? 'N/A',
                            'tehsil_name' => $item['tehsil_name'] ?? 'N/A',
                            'status' => $item['status'] ?? 'N/A',
                            'transfer' => $item['transfer'] ?? 'N/A',
                            'l1_remark' => $item['l1_remark'] ?? 'N/A',
                            'l2_remark' => $item['l2_remark'] ?? 'N/A',
                            'l3_remark' => $item['l3_remark'] ?? 'N/A',
                            'l4_remark' => $item['l4_remark'] ?? 'N/A',
                            'l5_remark' => $item['l5_remark'] ?? 'N/A',
                        ];
                    }, array_values($complaints));
                }
            }

            return response()->json(['complaints' => $complaints], 200);
        } catch (\Exception $e) {
            Log::error('Error refreshing complaints', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['message' => 'Failed to refresh complaints'], 500);
        }
    }


public function deviceForm()
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please log in to access the device inventory.');
    }

    $authUserDistrict = Auth::user()->district;

    if (!$authUserDistrict) {
        Log::error('User district is null for user ID: ' . Auth::id());
        return redirect()->back()->with('error', 'User district not found.');
    }

    // Fetch district name from bdistricts table
    $district = DB::table('bdistricts')
        ->where('id', $authUserDistrict)
        ->select('name')
        ->first();

    if (!$district) {
        Log::error('District not found for ID: ' . $authUserDistrict);
        return redirect()->back()->with('error', 'District not found.');
    }
    $district_name = $district->name;

    // Fetch all device types from devices table
    $devices = DB::connection('mysql11')
        ->table('devices')
        ->select('id', 'name as device_name')
        ->get();

    if ($devices->isEmpty()) {
        Log::warning('No devices found in devices table');
        return view('DD.ddDevice', compact('devices', 'district_name'));
    }


  $deviceData = DB::connection('mysql11')->table('assessments')
        ->join('applicants', 'assessments.application_id', '=', 'applicants.id')
        ->join('devices', 'applicants.device', '=', 'devices.id')
        ->where('assessments.device_received_status', 'Received')
        ->where('applicants.district', $authUserDistrict)
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        ->groupBy('devices.name')
        ->selectRaw('devices.name as device_name, COUNT(*) as device_count')
        ->orderBy('device_count', 'desc')
        ->get();

    // Fetch distributed counts from assessments table
    $distributedCounts = DB::connection('mysql11')
        ->table('assessments')
        ->join('applicants', 'assessments.application_id', '=', 'applicants.id')
        ->where('applicants.district', $authUserDistrict) // Filter by user's district
        ->where('assessments.device_received_status', 'Received')
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device')
        // ->whereNotNull('assessments.device_picture')
        // ->whereNotNull('assessments.thumb_impression')
        // ->whereNotNull('assessments.device_received_date')
        ->select('applicants.device as device_id', DB::raw('COUNT(*) as distributed_count'))
        ->groupBy('applicants.device')
        ->get()
        ->keyBy('device_id'); // Key by device_id for easy lookup

    // Fetch existing pending counts from device_counts table
    $existingCounts = DB::connection('mysql11')
        ->table('device_counts')
        ->where('district_id', $authUserDistrict)
        ->select('device_id', 'pending')
        ->get()
        ->keyBy('device_id');

    // Prepare final devices array with distributed and pending counts
    $devicesWithCounts = $devices->map(function ($device) use ($distributedCounts, $existingCounts) {
        $distributed = $distributedCounts->get($device->id)?->distributed_count ?? 0;
        $pending = $existingCounts->get($device->id)?->pending ?? 0;

        return (object) [
            'id' => $device->id,
            'device_name' => $device->device_name,
            'given' => $distributed, // From assessments table
            'pending' => $pending,   // From device_counts table (manual)
        ];
    });

    return view('DD.ddDevice', [
        'devices' => $devicesWithCounts,
        'district_name' => $district_name
    ]);
}

public function saveDeviceCounts(Request $request)
{
    if (!Auth::check()) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $authUserDistrict = Auth::user()->district;

    if (!$authUserDistrict) {
        Log::error('User district is null during save for user ID: ' . Auth::id());
        return response()->json(['error' => 'User district not found'], 400);
    }

    try {
        $data = $request->validate([
            'counts' => 'required|array',
            'counts.*.device_id' => 'required|exists:mysql11.devices,id',
            'counts.*.pending' => 'required|integer|min:0', // Only pending is editable now
        ]);

        DB::connection('mysql11')->beginTransaction();

        foreach ($data['counts'] as $count) {
            // Get current distributed count from assessments (read-only)
            $distributedCount = DB::connection('mysql11')
                ->table('assessments')
                ->join('applicants', 'assessments.application_id', '=', 'applicants.id')
                ->where('applicants.device', $count['device_id'])
                ->where('applicants.district', $authUserDistrict)
                ->whereNotNull('applicants.parent_device')
                ->where('assessments.device_received_status', 'Received')
                // ->whereNotNull('assessments.device_picture')
                // ->whereNotNull('assessments.thumb_impression')
                // ->whereNotNull('assessments.device_received_date')
                ->count();

            DB::connection('mysql11')
                ->table('device_counts')
                ->updateOrInsert(
                    [
                        'device_id' => $count['device_id'],
                        'district_id' => $authUserDistrict,
                    ],
                    [
                        'given' => $distributedCount, // Auto-calculated from assessments
                        'pending' => $count['pending'], // Manually entered
                        'updated_at' => now(),
                        'created_at' => DB::raw('COALESCE(created_at, NOW())'), // Only set created_at if null
                    ]
                );
        }

        DB::connection('mysql11')->commit();
        return response()->json(['message' => 'Counts saved successfully']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validation failed for saveDeviceCounts: ' . json_encode($e->errors()));
        return response()->json(['error' => 'Validation failed', 'details' => $e->errors()], 422);
    } catch (\Exception $e) {
        DB::connection('mysql11')->rollBack();
        Log::error('Error saving device counts: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to save counts', 'details' => $e->getMessage()], 500);
    }
}

// public function deviceHandover()
// {
//     $authUser = auth()->user();
//     $authUserDistrict = $authUser->district;

//     // Get detailed applicant data first
//     $handoverApplicants = DB::connection('mysql11')->table('applicants')
//         ->join('users', 'users.id', '=', 'applicants.user_id')
//         ->join('districts', 'users.district', '=', 'districts.id')
//         ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
//         ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
//         ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
////         ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
//         ->select(
//             'applicants.id as applicant_id',
//             'applicants.name',
//             'applicants.father_spouse_name',
//             'applicants.cnic',
//             'applicants.phone',
//             'tehsils.name as tehsil_name',
//             'devices.name as device_name',
//             'assessments.device_picture',
//             'assessments.thumb_impression',
//             'assessments.device_received_date',
//             'assessments.deviceremarks',
//             'applicants.swoId as swoId',
//             'ad_verifies.created_at as verification_date'
//         )
//         ->where('assessments.device_received_status', 'Received')
//         ->where('applicants.district', $authUserDistrict)
//         ->whereNull('applicants.softdel')
//         ->whereNotNull('applicants.parent_device')
//         ->orderBy('assessments.device_received_date', 'desc')
//         ->get();

//     // Calculate device distribution from the same data
//     $deviceData = $handoverApplicants->groupBy('device_name')
//         ->map(function($group, $deviceName) {
//             return (object) [
//                 'device_name' => $deviceName ?: 'Not Assigned',
//                 'device_count' => $group->count()
//             ];
//         })
//         ->sortByDesc('device_count')
//         ->values();

//     // Get total count from the actual data
//     $deviceHandoverCount = $handoverApplicants->count();

//     $district_name = DB::connection('mysql11')->table('districts')
//         ->where('id', $authUserDistrict)
//         ->value('name');

//     return view('DD.device_handover', compact(
//         'deviceData',
//         'deviceHandoverCount',
//         'handoverApplicants',
//         'district_name'
//     ));
// }

public function deviceHandover(Request $request)
{
    $authUser = auth()->user();
    $authUserDistrict = $authUser->district;
    
    // Resolve the type (mkb or general) from request
    $type = $this->applicationService->resolveDdType($request);

    // Get detailed applicant data
    $handoverApplicants = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->join('assessments', 'applicants.id', '=', 'assessments.application_id')
        ->leftJoin('devices', 'applicants.device', '=', 'devices.id')        ->leftJoin('ad_verifies', 'applicants.id', '=', 'ad_verifies.applicant_id')
        ->select(
            'applicants.id as applicant_id',
            'applicants.name',
            'applicants.father_spouse_name',
            'applicants.cnic',
            'applicants.phone',
            'tehsils.name as tehsil_name',
            'devices.name as device_name',
            'assessments.device_picture',
            'assessments.thumb_impression',
            'assessments.device_received_date',
            'assessments.deviceremarks',
            'applicants.swoId as swoId',
            'ad_verifies.created_at as verification_date'
        )
        ->where('assessments.device_received_status', 'Received')
        ->where('applicants.district', $authUserDistrict)
        ->whereNull('applicants.softdel')
        ->whereNotNull('applicants.parent_device');

    // Apply type filtering
    $this->applicationService->scopeApplicantsByDdType($handoverApplicants, $type);

    $handoverApplicants = $handoverApplicants->orderBy('assessments.device_received_date', 'desc')
        ->get();

    // Calculate device distribution from filtered data
    $deviceData = $handoverApplicants->groupBy('device_name')
        ->map(function($group, $deviceName) {
            return (object) [
                'device_name' => $deviceName ?: 'Not Assigned',
                'device_count' => $group->count()
            ];
        })
        ->sortByDesc('device_count')
        ->values();

    // Get total count from filtered data
    $deviceHandoverCount = $handoverApplicants->count();

    $district_name = DB::connection('mysql11')->table('districts')
        ->where('id', $authUserDistrict)
        ->value('name');

    return view('DD.device_handover', compact(
        'deviceData',
        'deviceHandoverCount',
        'handoverApplicants',
        'district_name',
        'type'
    ));
}

/**
 * Display the awareness form
 */
public function showAwarenessForm()
{
    return view('DD.awarenessform');
}

public function storeAwarenessForm(Request $request)
{
    try {
        // Validate the request
        $validated = $request->validate([
            'title_of_awareness' => 'required|string|max:255',
            'date_time' => 'required|date',
            'no_of_participants' => 'required|integer|min:1',
            'agenda' => 'required|string|max:255',
            'objectives' => 'required|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        // Log for debugging
        \Log::info('Awareness Form Data Received:', $validated);

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('awareness_attachments', 'public');
            $validated['attachment'] = $attachmentPath;
            \Log::info('File uploaded to:', [$attachmentPath]);
        } else {
            $validated['attachment'] = null;
        }

        // Format date_time for database
        $validated['date_time'] = date('Y-m-d H:i:s', strtotime($validated['date_time']));

        // Create the awareness form record
        $awarenessForm = AwarenessForm::create($validated);

        \Log::info('Awareness Form Created with ID:', [$awarenessForm->id]);

        return response()->json([
            'success' => true,
            'message' => 'Awareness program created successfully!',
            'data' => $awarenessForm
        ], 201);

    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Validation Error:', $e->errors());
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        \Log::error('Server Error:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}

}


