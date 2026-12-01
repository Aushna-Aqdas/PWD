<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Subdepartment;
use App\Models\User;
use App\Models\Employer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class EmployerController extends Controller
{
    public function signup(Request $request)
    {
        return view('Employers.signup');
    }

    public function create(Request $request)
    {
        $data = $request->input();
        if ($data['addDepartment'] != NULL) {
            $dep = Department::create([
                'name'  =>    $data['addDepartment'],
            ]);
            $data['department'] = $dep->id;
        }
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'cnic' => ['required', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phoneno' => [''],
            'roles' => 'required',
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            return redirect()->back();
        }
        $user = User::create([
            'name'  =>    $data['name'],
            'email' =>    $data['email'],
            'cnic'  =>    $data['cnic'],
            'phoneno' =>  $data['phoneno'],
            'province' => NULL,
            'division' => NULL,
            'district' => NULL,
            'tehsil' =>   NULL,
            'password' => Hash::make($data['password']),
        ]);

        $user->assignRole($data['roles']);
        $employer = new Employer();
        $employer->user_id = $user->id;
        $employer->department_id = $data['department'];
        $employer->designation = $data['designation'];
        $employer->save();
        return redirect('/login');
    }

    public function getsubdepartment(Request $request)
    {
        $data['subdepartments'] = Subdepartment::where("department_id", $request->department_id)
            ->get(["name", "id"]);
        return response()->json($data);
    }

    public function dashboard(Request $request)
    {
        return view('Employers.dashboard');
    }

    public function complaint(Request $request)
    {
        return view('Employers.complaint');
    }

    public function StoreComplaint(Request $request)
    {
        $pcrdpno = 'PCRDP/' . $request->regdt . '/' . $request->regd . '/' . $request->regb . '-PB-' . $request->regn;
        $date    = Carbon::now()->format('Y-m-d');

        $validatedData = $request->validate([
            'cnic' => '',
            'complaint_details' => '',
            'phoneno' => '',
        ]);
        $user_id = auth()->user()->id;
        $dataForAPI = [
            'users_id' => $user_id,
            'category' => '2',
            'subcategory' => '22',
            'complaint_type' => 'Complaint',
            'district' => '',
            'noc' => '',
            'cnic' => $validatedData['cnic'],
            'phoneno' => $validatedData['phoneno'],
            'complaint_details' => $validatedData['complaint_details'],
            'complaint_type' => 'Complaint',
            'req_date' => $date,
            'status' => NULL,
            'source' => 'pwd-web-employer',
            'regdt' => $request->regdt,
            'regd' => $request->regd,
            'regb' => $request->regb,
            'regn' => $request->regn,
        ];
        $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/getwebcomplainsemployer', $dataForAPI);
        if ($response->successful()) {
            return redirect('/employer/dashboard');
        } else {
            return back()->with('error', 'API request failed');
        }
    }
}
