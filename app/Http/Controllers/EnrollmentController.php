<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Establishment;
    use App\Models\Department;
    use App\Models\Subdepartment;
    use App\Models\BDivision;
    use App\Models\Bdistrict;
    use App\Models\BTehsil;
    use Illuminate\Validation\Rule;
    use App\Models\VipVerifierAssignment;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Storage;

    class EnrollmentController extends Controller
    {
        // ===== FORM SHOW =====
        public function showForm()
        {
            $departments = Department::all();
            $subdepartments = Subdepartment::all();
            $divisions = BDivision::orderBy('name', 'asc')->get();

            return view('DD.enrollment_form', compact('departments', 'subdepartments', 'divisions'));
        }
        // ===== GET DISTRICTS BY DIVISION =====
        public function getDistricts($division_id)
        {
            $districts = Bdistrict::where('division_id', $division_id)
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);

            return response()->json($districts);
        }

        // ===== GET TEHSILS BY DISTRICT =====
        public function getTehsils($district_id)
        {
            $tehsils = BTehsil::where('bdistricts_id', $district_id)
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);

            return response()->json($tehsils);
        }
        // ===== FORM STORE =====
        public function store(Request $request)
        {
            // ===== VALIDATION =====
            $request->validate([
                'establishment_type' => 'required|in:private',
                'division' => 'required|integer|exists:divisions,id',
                'district' => 'required|integer|exists:bdistricts,id',
                'tehsil' => 'required|integer|exists:btehsils,id',
                'name' => 'required|string|max:255',
                'owner_name' => 'required|string|max:255',
                'manager_hr_name' => 'required|string|max:255',
                'hr_cnic' => 'required|digits:13',

                'contact_number' => 'required|digits:11',
                'address' => 'nullable|string',
                'google_map' => 'required|url|max:500',
                'number_of_visits' => 'required|integer|min:0',
                'inspection_date' => 'required|date',
                'ad_supervisor' => 'required|string|max:255',
                'geographical_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                'gps_location' => 'nullable|string',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'capture_type' => 'nullable|string',
                'crpd_form1_date' => 'required|date',
                'crpd_form2_date' => 'required|date',
                'crpd_form3_date' => 'required|date',
                'total_employees' => 'required|integer|min:0',
                'physical_impaired' => 'nullable|integer|min:0',
                'hearing_impaired' => 'nullable|integer|min:0',
                'visual_impaired' => 'nullable|integer|min:0',
                'intellectual_impaired' => 'nullable|integer|min:0',
                'total_wage' => 'required|numeric|min:0',
                'month' => 'required|string',
                'quarter' => 'required|string',
                'year' => 'required|string',
                'notice_1' => 'nullable|string|max:30|regex:/^[A-Z]{3}[0-9]+\/[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/',
                'notice_2' => 'nullable|string|max:30|regex:/^[A-Z]{3}[0-9]+\/[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/',
                'notice_3' => 'nullable|string|max:30|regex:/^[A-Z]{3}[0-9]+\/[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/',
                'notice_4' => 'nullable|string|max:30|regex:/^[A-Z]{3}[0-9]+\/[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/',
                'psid_number' => 'nullable|string',
                'generated_date' => 'nullable|date',
                'deposited_amount' => 'nullable|numeric|min:0',
                'cheque_number' => 'nullable|string',
                'remaining_amount' => 'nullable|numeric|min:0',
                'private_complaint' => 'nullable|string',
                'recommendations_cro' => 'nullable|string',
                'remarks' => 'nullable|string',
                'status' => 'nullable|in:green,yellow,red,pending',
            ]);

            // ===== AUTO CALCULATIONS =====
            $totalEmployees = (int) $request->total_employees;
            $quota3Percent = (int) round($totalEmployees * 0.03);

            $totalPwds = (int) (
                ($request->physical_impaired ?? 0) +
                ($request->hearing_impaired ?? 0) +
                ($request->visual_impaired ?? 0) +
                ($request->intellectual_impaired ?? 0) 
            );

            $deficiency = max(0, $quota3Percent - $totalPwds);

            // ===== IMAGE UPLOAD =====
            $imagePath = null;
            if ($request->hasFile('geographical_picture')) {
                $file = $request->file('geographical_picture');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('geographical_pictures', $filename, 'public');
                $imagePath = 'geographical_pictures/' . $filename;
            }

            Establishment::create([
                // Section 1
                'establishment_type' => 'private',

                // Section 2
                'division_id' => $request->division,
                'district_id' => $request->district,
                'tehsil_id' => $request->tehsil,
                // Section 3
                'name' => $request->name,
                'google_map' => $request->google_map,
                'address' => $request->address,

                // Section 4
                'owner_name' => $request->owner_name,
                'manager_hr_name' => $request->manager_hr_name,
                'hr_cnic' => $request->hr_cnic,                 
                'contact_number' => $request->contact_number,

                // Section 5
                'number_of_visits' => $request->number_of_visits ?? 0,
                'inspection_date' => $request->inspection_date,
                'ad_supervisor' => $request->ad_supervisor,
                'geographical_picture' => $imagePath,
                'gps_location' => $request->gps_location,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'capture_type' => $request->capture_type,

                // Section 6
                'crpd_form1_date' => $request->crpd_form1_date,
                'crpd_form2_date' => $request->crpd_form2_date,
                'crpd_form3_date' => $request->crpd_form3_date,

                // Section 7
                'total_employees' => $totalEmployees,
                'quota_3_percent' => $quota3Percent,

                // Section 8
                'physical_impaired' => $request->physical_impaired ?? 0,
                'hearing_impaired' => $request->hearing_impaired ?? 0,
                'visual_impaired' => $request->visual_impaired ?? 0,
                'intellectual_impaired' => $request->intellectual_impaired ?? 0,
                'total_pwds' => $totalPwds,

                // Section 9
                'deficiency' => $deficiency,
                'total_wage' => $request->total_wage ?? 0,

                // Section 10
                'month' => $request->month,
                'quarter' => $request->quarter,
                'year' => $request->year,

                // Section 11
                'notice_1' => $request->notice_1,
                'notice_2' => $request->notice_2,
                'notice_3' => $request->notice_3,
                'notice_4' => $request->notice_4,

                // Section 12
                'psid_number' => $request->psid_number,
                'generated_date' => $request->generated_date,
                'deposited_amount' => $request->deposited_amount ?? 0,
                'cheque_number' => $request->cheque_number,
                'remaining_amount' => $request->remaining_amount ?? 0,

                // Section 13
                'private_complaint' => $request->private_complaint,
                'recommendations_cro' => $request->recommendations_cro,
                'remarks' => $request->remarks,

                // Section 14
                'status' => $request->status ?? 'pending',

                // Tracking
                'created_by' => Auth::id(),
            ]);

            return redirect()->back()->with('success', 'Establishment Enrollment Saved Successfully!');
        }
        // ===== EDIT FORM SHOW =====
    public function edit($id)
    {
        $establishment = Establishment::where('id', $id)
            ->where('created_by', Auth::id())  
            ->firstOrFail();

        $departments = Department::all();
        $subdepartments = Subdepartment::all();
        $divisions = BDivision::orderBy('name', 'asc')->get();
        $districts = Bdistrict::where('division_id', $establishment->division_id)->orderBy('name', 'asc')->get();
        $tehsils = BTehsil::where('bdistricts_id', $establishment->district_id)->orderBy('name', 'asc')->get();

        return view('DD.enrollment_form', compact(
            'departments',
            'subdepartments',
            'divisions',
            'districts',
            'tehsils',
            'establishment'
        ));
    }

    // ===== UPDATE FORM =====
    public function update(Request $request, $id)
    {
        $establishment = Establishment::where('id', $id)
            ->where('created_by', Auth::id())  
            ->firstOrFail();

        // ===== VALIDATION =====
        $request->validate([
            'establishment_type' => 'required|in:private',
            'division' => 'required|integer|exists:divisions,id',
            'district' => 'required|integer|exists:bdistricts,id',
            'tehsil' => 'required|integer|exists:btehsils,id',
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'manager_hr_name' => 'required|string|max:255',
            'hr_cnic' => 'required|digits:13',
            'contact_number' => 'required|digits:11',
            'address' => 'nullable|string',
            'google_map' => 'required|url|max:500',
            'number_of_visits' => 'required|integer|min:0',
            'inspection_date' => 'required|date',
            'ad_supervisor' => 'required|string|max:255',
            'geographical_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'gps_location' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'capture_type' => 'nullable|string',
            'crpd_form1_date' => 'required|date',
            'crpd_form2_date' => 'required|date',
            'crpd_form3_date' => 'required|date',
        ]);

        // Auto calculations
        $totalEmployees = (int) $request->total_employees;
        $quota3Percent = (int) round($totalEmployees * 0.03);
        $totalPwds = (
            ($request->physical_impaired ?? 0) +
            ($request->hearing_impaired ?? 0) +
            ($request->visual_impaired ?? 0) +
            ($request->intellectual_impaired ?? 0) 
        );
        $deficiency = max(0, $quota3Percent - $totalPwds);

        // Image upload
        $imagePath = $establishment->geographical_picture;
        if ($request->hasFile('geographical_picture')) {
        $file = $request->file('geographical_picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('geographical_pictures', $filename, 'public');
            $imagePath = 'geographical_pictures/' . $filename;
        }

        // Update
        $establishment->update([
            'establishment_type' => 'private',
            'division_id' => $request->division,
            'district_id' => $request->district,
            'tehsil_id' => $request->tehsil,
            'name' => $request->name,
            'google_map' => $request->google_map,
            'address' => $request->address,
            'owner_name' => $request->owner_name,
            'manager_hr_name' => $request->manager_hr_name,
            'hr_cnic' => $request->hr_cnic,
            'contact_number' => $request->contact_number,
            'number_of_visits' => $request->number_of_visits ?? 0,
            'inspection_date' => $request->inspection_date,
            'ad_supervisor' => $request->ad_supervisor,
            'geographical_picture' => $imagePath,
            'gps_location' => $request->gps_location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'capture_type' => $request->capture_type,
            'crpd_form1_date' => $request->crpd_form1_date,
            'crpd_form2_date' => $request->crpd_form2_date,
            'crpd_form3_date' => $request->crpd_form3_date,
            'total_employees' => $totalEmployees,
            'quota_3_percent' => $quota3Percent,
            'physical_impaired' => $request->physical_impaired ?? 0,
            'hearing_impaired' => $request->hearing_impaired ?? 0,
            'visual_impaired' => $request->visual_impaired ?? 0,
            'intellectual_impaired' => $request->intellectual_impaired ?? 0,
            'total_pwds' => $totalPwds,
            'deficiency' => $deficiency,
            'total_wage' => $request->total_wage ?? 0,
            'month' => $request->month,
            'quarter' => $request->quarter,
            'year' => $request->year,
            'notice_1' => $request->notice_1,
            'notice_2' => $request->notice_2,
            'notice_3' => $request->notice_3,
            'notice_4' => $request->notice_4,
            'psid_number' => $request->psid_number,
            'generated_date' => $request->generated_date,
            'deposited_amount' => $request->deposited_amount ?? 0,
            'cheque_number' => $request->cheque_number,
            'remaining_amount' => $request->remaining_amount ?? 0,
            'private_complaint' => $request->private_complaint,
            'recommendations_cro' => $request->recommendations_cro,
            'remarks' => $request->remarks,
            'status' => $request->status ?? 'pending',
        ]);

        return redirect()->route('DD.establishments.index')
            ->with('success', 'Establishment Enrollment Updated Successfully!');
    }
        public function index()
        {
            $establishments = Establishment::with(['division', 'district', 'tehsil'])
                ->where('created_by', Auth::id())   
                ->orderBy('id', 'desc')
                ->paginate(10);

            return view('DD.establishments_list', compact('establishments'));
        }
            // ===== ADMIN : LIST ALL =====

    public function jobQuotaDashboardIndex(Request $request)
    {
        $query = Establishment::with(['division', 'district', 'tehsil'])
            ->leftJoin('divisions', 'pwd_establishments.division_id', '=', 'divisions.id')
            ->leftJoin('bdistricts', 'pwd_establishments.district_id', '=', 'bdistricts.id')
            ->select('pwd_establishments.*')
            ->orderBy('divisions.name', 'asc')
            ->orderBy('bdistricts.name', 'asc');

        if ($request->filled('filter') && $request->filter != 'all') {
            $query->where('pwd_establishments.status', $request->filter);
        }

        $allEstablishmentsForExport = (clone $query)->get();

        $establishments = (clone $query)->paginate(10);

        $stats = [
            'total' => Establishment::count(),
            'green' => Establishment::where('status', 'green')->count(),
            'yellow' => Establishment::where('status', 'yellow')->count(),
            'red' => Establishment::where('status', 'red')->count(),
            'pending' => Establishment::where('status', 'pending')
                ->orWhereNull('status')->count(),
            'total_employees' => Establishment::sum('total_employees'),
            'total_pwds' => Establishment::sum('total_pwds'),
        ];

        return view('JobQuota.all_establishments_list', compact(
            'establishments',
            'stats',
            'allEstablishmentsForExport'
        ));
    }


        public function jobQuotaOverview()
    {
        $stats = [
            'total' => Establishment::count(),
            'green' => Establishment::where('status', 'green')->count(),
            'yellow' => Establishment::where('status', 'yellow')->count(),
            'red' => Establishment::where('status', 'red')->count(),
            'pending' => Establishment::where('status', 'pending')->orWhereNull('status')->count(),
            'total_employees' => Establishment::sum('total_employees'),
            'total_pwds' => Establishment::sum('total_pwds'),
        ];

        return view('JobQuota.dashboard', compact('stats'));
    }
        // ===== ADMIN : EDIT SHOW =====
        public function jobQuotaDashboardEdit($id)
        {
            $establishment = Establishment::findOrFail($id);

            $departments = Department::all();
            $subdepartments = Subdepartment::all();
            $divisions = BDivision::orderBy('name', 'asc')->get();
            $districts = Bdistrict::where('division_id', $establishment->division_id)->orderBy('name', 'asc')->get();
            $tehsils = BTehsil::where('bdistricts_id', $establishment->district_id)->orderBy('name', 'asc')->get();

            return view('DD.enrollment_form', compact(
                'departments',
                'subdepartments',
                'divisions',
                'districts',
                'tehsils',
                'establishment'
            ));
        }
        // ===== ADMIN UPDATE =====
        public function jobQuotaDashboardUpdate(Request $request, $id)
        {
            $establishment = Establishment::findOrFail($id);

            $request->validate([
                'establishment_type' => 'required|in:private',
                'division' => 'required|integer|exists:divisions,id',
                'district' => 'required|integer|exists:bdistricts,id',
                'tehsil' => 'required|integer|exists:btehsils,id',
                'name' => 'required|string|max:255',
                'owner_name' => 'required|string|max:255',
                'manager_hr_name' => 'required|string|max:255',
                'hr_cnic' => 'required|digits:13',
                'contact_number' => 'required|digits:11',
                'address' => 'nullable|string',
                'google_map' => 'required|url|max:500',
                'number_of_visits' => 'required|integer|min:0',
                'inspection_date' => 'required|date',
                'ad_supervisor' => 'required|string|max:255',
                'geographical_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                'gps_location' => 'nullable|string',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'capture_type' => 'nullable|string',
                'crpd_form1_date' => 'required|date',
                'crpd_form2_date' => 'required|date',
                'crpd_form3_date' => 'required|date',
            ]);

            // Auto calculations
            $totalEmployees = (int) $request->total_employees;
            $quota3Percent = (int) round($totalEmployees * 0.03);
            $totalPwds = (
                ($request->physical_impaired ?? 0) +
                ($request->hearing_impaired ?? 0) +
                ($request->visual_impaired ?? 0) +
                ($request->intellectual_impaired ?? 0) 
            );
            $deficiency = max(0, $quota3Percent - $totalPwds);

                // Image upload
            $imagePath = $establishment->geographical_picture;
            if ($request->hasFile('geographical_picture')) {
                $file = $request->file('geographical_picture');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('geographical_pictures', $filename, 'public');
                $imagePath = 'geographical_pictures/' . $filename;
            }

            // Update
            $establishment->update([
                'establishment_type' => 'private',
                'division_id' => $request->division,
                'district_id' => $request->district,
                'tehsil_id' => $request->tehsil,
                'name' => $request->name,
                'google_map' => $request->google_map,
                'address' => $request->address,
                'owner_name' => $request->owner_name,
                'manager_hr_name' => $request->manager_hr_name,
                'hr_cnic' => $request->hr_cnic,
                'contact_number' => $request->contact_number,
                'number_of_visits' => $request->number_of_visits ?? 0,
                'inspection_date' => $request->inspection_date,
                'ad_supervisor' => $request->ad_supervisor,
                'geographical_picture' => $imagePath,
                'gps_location' => $request->gps_location,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'capture_type' => $request->capture_type,
                'crpd_form1_date' => $request->crpd_form1_date,
                'crpd_form2_date' => $request->crpd_form2_date,
                'crpd_form3_date' => $request->crpd_form3_date,
                'total_employees' => $totalEmployees,
                'quota_3_percent' => $quota3Percent,
                'physical_impaired' => $request->physical_impaired ?? 0,
                'hearing_impaired' => $request->hearing_impaired ?? 0,
                'visual_impaired' => $request->visual_impaired ?? 0,
                'intellectual_impaired' => $request->intellectual_impaired ?? 0,
                'total_pwds' => $totalPwds,
                'deficiency' => $deficiency,
                'total_wage' => $request->total_wage ?? 0,
                'month' => $request->month,
                'quarter' => $request->quarter,
                'year' => $request->year,
                'notice_1' => $request->notice_1,
                'notice_2' => $request->notice_2,
                'notice_3' => $request->notice_3,
                'notice_4' => $request->notice_4,
                'psid_number' => $request->psid_number,
                'generated_date' => $request->generated_date,
                'deposited_amount' => $request->deposited_amount ?? 0,
                'cheque_number' => $request->cheque_number,
                'remaining_amount' => $request->remaining_amount ?? 0,
                'private_complaint' => $request->private_complaint,
                'recommendations_cro' => $request->recommendations_cro,
                'remarks' => $request->remarks,
                'status' => $request->status ?? 'pending',
            ]);

            return redirect()->route('JobQuota.establishments.all')
                ->with('success', 'Establishment Enrollment Updated Successfully by Admin!');
        }
    public function ddJobQuotaDashboard()
    {
        // 1. Get Logged in User's District (Assuming DD has a district_id)

        $districtId = Auth::user()->district_id ?? 1; // Fallback to 1 for testing if null

        // 2. Optimized Query with specific Criteria
        // Criteria: Certified (regn not null, regdep like D%), Visual Impaired (typeofd = 9), Fit to Work (Yes)
        $query = "
            SELECT 
                -- 1. Total Certified Visual Impaired PWDs in this district
                COUNT(DISTINCT CASE 
                    WHEN ar.regn IS NOT NULL 
                    AND ar.regdep LIKE 'D%' 
                    AND df.typeofd = 9 
                    THEN ar.pwdpinfos_id 
                END) AS total_visual_impaired,

                -- 2. Certified Visual Impaired AND Fit to Work (Yes)
                COUNT(DISTINCT CASE 
                    WHEN ar.regn IS NOT NULL 
                    AND ar.regdep LIKE 'D%' 
                    AND df.typeofd = 9 
                    AND ar.fittowork = 'Yes' 
                     -- PMT Score filter (Cast text to Decimal)
                AND CAST(p.pmtscore AS DECIMAL(10,2)) < 45
                -- DOB filter (Convert varchar to Date format)
                AND TIMESTAMPDIFF(YEAR, STR_TO_DATE(p.dob, '%Y-%m-%d'), CURDATE()) BETWEEN 18 AND 60
                    THEN ar.pwdpinfos_id 
                END) AS total_fit_to_work
                
            FROM assessmentreports ar
            JOIN docforms df ON df.pwdpinfos_id = ar.pwdpinfos_id
            JOIN pwdpinfos p ON p.id = ar.pwdpinfos_id
            JOIN bdistricts bd ON bd.id = ar.adistrict
            WHERE bd.id = ?
        ";

        // 3. Fetch the Data
        $data = DB::select($query, [$districtId])[0];
 $assignedVipCount = DB::table('vip_verifier_assignments as va')
        ->whereNotNull('va.verifier_id')
        ->whereIn('va.pwdpinfos_id', function ($subquery) use ($districtId) {
            $subquery->select('ar.pwdpinfos_id')
                ->from('assessmentreports as ar')
                ->join('pwdpinfos as p', 'p.id', '=', 'ar.pwdpinfos_id')
                ->where('ar.adistrict', $districtId)
                ->whereNotNull('ar.regn')
                ->where('ar.regdep', 'LIKE', 'D%')
                ->where('ar.fittowork', 'Yes')
                ->whereRaw('CAST(p.pmtscore AS DECIMAL(10,2)) < 45')
                ->whereRaw("TIMESTAMPDIFF(YEAR, STR_TO_DATE(p.dob, '%Y-%m-%d'), CURDATE()) BETWEEN 18 AND 60")
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('docforms as df')
                        ->whereColumn('df.pwdpinfos_id', 'ar.pwdpinfos_id')
                        ->where('df.typeofd', 9);
                });
        })
        ->distinct()
        ->count('va.pwdpinfos_id');
        return view('DD.job_quota_dashboard', compact('data','assignedVipCount'
));
    }

public function vipPwdApplicationsList()
{
    $districtId = Auth::user()->district_id ?? 1;

    $query = "
        SELECT
            ar.pwdpinfos_id AS applicant_id,
            CONCAT(p.firstname, ' ', p.lastname) AS pwd_name,
            p.cnic,
            ar.regn AS registration_no,
            'Visual Impaired' AS disability_type,
            ar.fittowork,
            bd.name AS district_name,
            bt.name AS tehsil_name,
            va.status AS assignment_status
           
        FROM assessmentreports ar
LEFT JOIN vip_verifier_assignments va
    ON va.pwdpinfos_id = ar.pwdpinfos_id
        INNER JOIN pwdpinfos p
            ON p.id = ar.pwdpinfos_id

        LEFT JOIN bdistricts bd
            ON bd.id = ar.adistrict

        LEFT JOIN btehsils bt
            ON bt.id = p.tehsil
 
        WHERE ar.adistrict = ?
            AND ar.regn IS NOT NULL
            AND ar.regdep LIKE 'D%'
            AND ar.fittowork = 'Yes'
            AND CAST(p.pmtscore AS DECIMAL(10,2)) < 45
            AND TIMESTAMPDIFF(YEAR, STR_TO_DATE(p.dob, '%Y-%m-%d'), CURDATE()) BETWEEN 18 AND 60
            AND EXISTS (
                SELECT 1
                FROM docforms df
                WHERE df.pwdpinfos_id = ar.pwdpinfos_id
                AND df.typeofd = 9
            )

        ORDER BY ar.id DESC
    ";

    $applications = DB::select($query, [$districtId]);

    $verifiers = DB::table('users')
        ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
        ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
        ->where('roles.name', 'verifier')
        ->where('users.district', $districtId)
        ->select('users.id', 'users.name')
        ->distinct()
        ->orderBy('users.name')
        ->get();

    $totalCount = count($applications);

    $ddDistrict = Auth::user()->district->name ?? 'District';

    return view('DD.vip_applications_list', compact(
        'applications',
        'verifiers',
        'totalCount',
        'ddDistrict'
    ));
}



public function assignVerifier(Request $request)
{
    $request->validate([
        'verifier_id' => 'required|integer',
        'applicant_ids' => 'required|array|min:1',
        'applicant_ids.*' => 'required|integer|distinct',
    ]);

    $districtId = Auth::user()->district_id ?? 1;
    $verifierId = $request->verifier_id;

    // Check verifier belongs to the logged-in DD's district
    $validVerifier = DB::table('users')
        ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
        ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
        ->where('users.id', $verifierId)
        ->where('users.district', $districtId)
        ->where('roles.name', 'verifier')
        ->exists();

    if (!$validVerifier) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid verifier selected.'
        ], 422);
    }

    // Get only applicants who meet the existing VIP criteria
    $eligibleIds = DB::table('assessmentreports as ar')
        ->join('pwdpinfos as p', 'p.id', '=', 'ar.pwdpinfos_id') // Added JOIN for pmtscore & dob
        ->whereIn('ar.pwdpinfos_id', $request->applicant_ids)
        ->where('ar.adistrict', $districtId)
        ->whereNotNull('ar.regn')
        ->where('ar.regdep', 'LIKE', 'D%')
        ->where('ar.fittowork', 'Yes')
       ->whereRaw('CAST(p.pmtscore AS DECIMAL(10,2)) < 45')
        ->whereRaw("TIMESTAMPDIFF(YEAR, STR_TO_DATE(p.dob, '%Y-%m-%d'), CURDATE()) BETWEEN 18 AND 60")
        ->whereExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('docforms as df')
                ->whereColumn('df.pwdpinfos_id', 'ar.pwdpinfos_id')
                ->where('df.typeofd', 9);
        })
        ->distinct()
        ->pluck('ar.pwdpinfos_id')
        ->unique()
        ->values();

    if ($eligibleIds->count() !== count($request->applicant_ids)) {
        return response()->json([
            'success' => false,
            'message' => 'Some selected applicants are invalid or do not meet the VIP criteria.'
        ], 422);
    }

    DB::transaction(function () use ($eligibleIds, $verifierId) {

        foreach ($eligibleIds as $applicantId) {

            VipVerifierAssignment::updateOrCreate(
                [
                    'pwdpinfos_id' => $applicantId
                ],
                [
                    'verifier_id' => $verifierId,
                    'status' => 'pending'
                ]
            );

        }

    });

    return response()->json([
        'success' => true,
        'message' => $eligibleIds->count() . ' applicant(s) assigned successfully.'
    ]);
 }
 
public function vipAssignedApplications()
{
    $districtId = Auth::user()->district_id ?? 1;

    $applications = DB::table('vip_verifier_assignments as va')
        ->join('assessmentreports as ar', 'ar.pwdpinfos_id', '=', 'va.pwdpinfos_id')
        ->join('pwdpinfos as p', 'p.id', '=', 'ar.pwdpinfos_id')
        ->leftJoin('bdistricts as bd', 'bd.id', '=', 'ar.adistrict')
        ->leftJoin('btehsils as bt', 'bt.id', '=', 'p.tehsil')
        ->leftJoin('users as vu', 'vu.id', '=', 'va.verifier_id')
        ->where('ar.adistrict', $districtId)
        ->whereNotNull('va.verifier_id')
        ->whereNotNull('ar.regn')
        ->where('ar.regdep', 'LIKE', 'D%')
        ->where('ar.fittowork', 'Yes')
        ->whereRaw('CAST(p.pmtscore AS DECIMAL(10,2)) < 45')
        ->whereRaw("TIMESTAMPDIFF(YEAR, STR_TO_DATE(p.dob, '%Y-%m-%d'), CURDATE()) BETWEEN 18 AND 60")
        ->whereExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('docforms as df')
                ->whereColumn('df.pwdpinfos_id', 'ar.pwdpinfos_id')
                ->where('df.typeofd', 9);
        })
        ->select(
            'ar.pwdpinfos_id as applicant_id',
            DB::raw("CONCAT(p.firstname, ' ', p.lastname) as pwd_name"),
            'p.cnic',
            'ar.regn as registration_no',
            'bd.name as district_name',
            'bt.name as tehsil_name',
            'vu.name as verifier_name',
            'va.verifier_id',
            'va.status as assignment_status'
        )
        ->orderByDesc('va.id')
        ->distinct()
        ->get();

    $totalCount = $applications->count();

    $ddDistrict = Auth::user()->district->name ?? 'District';

    return view('DD.vip_assigned_applications', compact(
        'applications',
        'totalCount',
        'ddDistrict'
    ));
}


    }
