<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Subdepartment;
use App\Models\Employer;
use App\Models\Mso_type;
use App\Models\Jobquota;
use App\Models\Scale;
use App\Models\Pwdjobqouta;
use App\Models\Pwddesignation;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use DB;

class ThreePercentController extends Controller
{

    public function storejobquotas(Request $request)
    {
        $jobrequests = $request->validate([
            'user_id' => 'required',
            'AdminDep' => 'required',
            'subAdmindep' => 'required',
            'postname' => 'required',
            'scale' => 'required',
            'postrecruitment' => 'required',
            'postvacant' => 'required',
            'postfilled' => 'required',
        ]);

        $AdminDep = json_encode($request->AdminDep);
        $subAdmindep = json_encode($request->subAdmindep);
        $postname = json_encode($request->postname);
        $scale = json_encode($request->scale);
        $postrecruitment = json_encode($request->postrecruitment);
        $postvacant = json_encode($request->postvacant);
        $postfilled = json_encode($request->postfilled);
        $decodeAdminDep = json_decode($AdminDep);
        $decodesubAdmindep = json_decode($subAdmindep);
        $decodepostname = json_decode($postname);
        $decodescale = json_decode($scale);
        $decodepostrecruitment = json_decode($postrecruitment);
        $decodepostvacant = json_decode($postvacant);
        $decodepostfilled = json_decode($postfilled);

        if (count($decodeAdminDep) > 0) {
            foreach ($decodeAdminDep as $index => $v) {
                $datajob = array(
                    'user_id' => auth()->user()->id,
                    'department_id' => $decodeAdminDep[$index],
                    'subdepartment_id' => $decodesubAdmindep[$index],
                    'postname' => $decodepostname[$index],
                    'scale' => $decodescale[$index],
                    'postrecruitment' => $decodepostrecruitment[$index],
                    'postvacant' => $decodepostvacant[$index],
                    'postfilled' => $decodepostfilled[$index],
                    'created_at' => now()->format('Y-m-d\TH:i:s'),
                    'updated_at' => now()->format('Y-m-d\TH:i:s'),
                );
                $d = array();
                array_push($d, $datajob);
                Jobquota::Insert($d);
            }
        }
        return redirect('/employer/dashboard');
    }

    public function qoutaFormPwdStore(Request $request)
    {
        $pwdjob = new Pwdjobqouta();
        $pcrdp = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        $cnic = $request->cnic;
        $data = DB::table('assessmentreports')
            ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->select('pwdpinfos.id', 'assessmentreports.regn', 'assessmentreports.regdep', 'pwdpinfos.image', 'assessmentreports.regnum', 'pwdpinfos.cnic', 'pwdpinfos.id', 'pwdpinfos.firstname', 'pwdpinfos.phone', 'pwdpinfos.lastname', 'assessmentreports.aboard')
            ->where(function ($queryBuilder) use ($cnic, $pcrdp) {
                $queryBuilder->where('assessmentreports.regnum', '=', $pcrdp)
                    ->orWhere('pwdpinfos.cnic', '=',  $cnic);
            })->whereNotNull('assessmentreports.regn')->first();
        $employer = Employer::where('user_id', auth()->user()->id)->first();
        $jobquota = Jobquota::where('user_id', auth()->user()->id)->first();
        $subdepartmentId = $jobquota ? $jobquota->subdepartment_id : null;
        $pwdjob->cnic = $request->cnic;
        $pwdjob->name = $request->name;
        $pwdjob->phone = $request->phone;
        $pwdjob->department_id = $employer->department_id;
        $pwdjob->subdepartment_id = $subdepartmentId;
        $pwdjob->post_id = $request->post_id;

        if ($data == null) {
            $pwdjob->pcrdp = $pcrdp;
            $pwdjob->pwdpinfos_id = NULL;
            $pcrdpno                      = $pcrdp;
            $date                         = Carbon::now()->format('Y-m-d');

            $validatedData = $request->validate([
                'cnic' => '',
                'phone' => '',
            ]);
            $user_id = auth()->user()->id;

            $dataForAPI = [
                'users_id' => $user_id,
                'cnic' => $validatedData['cnic'],
                'phoneno' => $validatedData['phone'],
                'req_date' => $date,
                'status' => NULL,
                'source' => 'pwd-web-employer Login Issue',
                'pcrdpno' => $pcrdpno,
            ];
            $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/getwebcomplainsemployer', $dataForAPI);
        } else {
            $pwdjob->pcrdp = $data->regnum;
            $pwdjob->pwdpinfos_id = $data->id;
        }
        $pwdjob->save();

        return redirect('/ListThreePercent');
    }

    public function getsubdepbydep(Request $request)
    {
        $data['subcategory'] = DB::table('pwdsubdepartments')->where("department_id", $request->department_id)

            ->get(["name", "id"]);
        return response()->json($data);
    }
    public function getpwdbycnicpcrdp(Request $request)
    {
        $cnic = $request->cnic;
        $pcrdp = $request->pcrdp;
        $data['pwd'] = DB::table('assessmentreports')
            ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('users', 'users.id', '=', 'pwdpinfos.user_id')
            ->leftJoin('jobquotas', 'jobquotas.user_id', '=', 'users.id')

            ->select(
                'pwdpinfos.id',
                'assessmentreports.regn',
                'assessmentreports.regdep',
                'pwdpinfos.image',
                'docforms.typeofd',
                'docforms.typeofd',
                'jobquotas.postname',
                'assessmentreports.regnum',
                'pwdpinfos.cnic',
                'pwdpinfos.firstname',
                'pwdpinfos.phone',
                'pwdpinfos.lastname',
                'assessmentreports.aboard'
            )
            ->where(function ($queryBuilder) use ($cnic, $pcrdp) {
                $queryBuilder->where('assessmentreports.regnum', '=', $pcrdp)
                    ->orWhere('pwdpinfos.cnic', '=',  $cnic);
            })->whereNotNull('assessmentreports.regn')->first();
        return response()->json($data);
    }

    public function ThreePercent()
    {
        $user_id = auth()->user()->id;
        $employer = Employer::where('user_id', auth()->user()->id)->first();
        $scales = Scale::all();
        // Attached departments of employer's department - alphabetical
        $subdepartments = Subdepartment::where('department_id', $employer->department_id)
            ->orderBy('name', 'asc')
            ->get();

        // Searchable only when more than 50 attached departments
        $useSearchableSubdepartment = $subdepartments->count() > 50;

        // Posts / Cadres - alphabetical
        $jobpostnames = DB::table('jobpostnames')
            ->orderBy('postname', 'asc')
            ->get(['id', 'postname']);

        return view('ThreePercent.ThreePercent', compact(
            'user_id',
            'employer',
            'scales',
            'subdepartments',
            'useSearchableSubdepartment',
            'jobpostnames'
        ));
    }

    public function getpostnames(Request $request)
    {
        $data['jobpostnames'] = DB::table('jobpostnames')->where("subdepartment_id", $request->subdepartment_id)->get(["postname", "id"]);
        return response()->json($data);
    }

    public function ListThreePercent()
    {
        $id     = auth()->user()->name;
        $job    = jobquota::where('user_id', auth()->user()->id)->get();
        $dep    = Department::select('id', 'name')->get();
        $subdep = Subdepartment::select('id', 'name')->get();
        $type   = Mso_type::select('id', 'name')->get();

        foreach ($job as $dat) {
            foreach ($dep as $b) {
                if ($b->id == $dat->department_id) {
                    $dat->department_id = $b->name;
                }
            }
            foreach ($subdep as $b) {
                if ($b->id == $dat->subdepartment_id) {
                    $dat->subdepartment_id = $b->name;
                }
            }
            foreach ($type as $b) {
                if ($b->id == $dat->categorypost) {
                    $dat->categorypost = $b->name;
                }
            }
        }
        $jsonDecodepwddep = json_decode($job);
        return view('ThreePercent.ListThreePercent', compact('jsonDecodepwddep', 'id'));
    }

    public function threePercentPost(Request $request, $id)
    {
        $user_id = auth()->user()->id;
        $employer = Employer::leftJoin('jobquotas', 'jobquotas.user_id', '=', 'employers.user_id')->where('employers.user_id', auth()->user()->id)->first();
        $postname = DB::table('jobquotas')->where('id', $id)->first();
        return view('ThreePercent.qoutaForm', compact('user_id', 'employer', 'postname'));
    }

    public function pwdqoutalist()
    {
        $id     = auth()->user()->name;
        $employer = Employer::where('user_id', auth()->user()->id)->first();
        $pwdjobqouta = Pwdjobqouta::where('department_id', $employer->department_id)->get();
        $pwdjob = Pwddesignation::where('department_id', $employer->department_id)->get();
        $dep    = Department::select('id', 'name')->get();

        foreach ($pwdjobqouta as $dat) {
            foreach ($dep as $b) {
                if ($b->id == $dat->department_id) {
                    $dat->department_id = $b->name;
                }
            }
            foreach ($pwdjob as $b) {
                if ($b->id == $dat->post_id) {
                    $dat->post_id = $b->name;
                }
            }
        }
        $jsonDecodepwddep = json_decode($pwdjobqouta);
        return view('ThreePercent.pwdqoutalist', compact('jsonDecodepwddep', 'id'));
    }
    public function editThreePercent($id)
    {
        $jobquota = Jobquota::findOrFail($id);

        $department = Department::find($jobquota->department_id);
        $subdepartment = Subdepartment::find($jobquota->subdepartment_id);

        $departmentName = $department ? $department->name : 'N/A';
        $subdepartmentName = $subdepartment ? $subdepartment->name : 'N/A';
        $scales = Scale::all();

        return view('ThreePercent.EditThreePercent', compact('jobquota', 'departmentName', 'subdepartmentName', 'scales'));
    }

    public function updateThreePercent(Request $request, $id)
    {
        $request->validate([
            'scale' => 'required|string',
            'postrecruitment' => 'required|string',
            'postvacant' => 'required|string',
            'postfilled' => 'required|string',
        ]);

        $jobquota = Jobquota::findOrFail($id);

        $jobquota->scale = $request->scale;
        $jobquota->postrecruitment = $request->postrecruitment;
        $jobquota->postvacant = $request->postvacant;
        $jobquota->postfilled = $request->postfilled;
        $jobquota->save();

        return redirect()->back()->with('success', 'Post updated successfully!');
    }
}
