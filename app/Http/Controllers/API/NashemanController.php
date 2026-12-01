<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,Redirect,Response,File,DB,Auth;
use App\Models\Nasheman;
use App\Models\Pwdpinfo;
use App\Models\Type;
use App\Models\Bdistrict;
use App\Models\Nashemancenter;
use App\Models\NashemanCourse;
use App\Models\Degreename;
use App\Models\User;

class NashemanController extends Controller
{
    public function getNashemanCenter(Request $request)
    {
        $center = Nashemancenter::select('id','name','bdistrict_id')->get();
        if(count($center) > 0){
            return response()->json([
                'success'=>'Getting All Center...!',
                'status' => 200,
                'center' =>$center,
            ], 200);
        }
        return response()->json([
            'success'=>'No Data',
            'status' => 403,
        ], 403);
    }
    public function getcoursebycenter(Request $request, $qualification, $center)
    {
        if($qualification == '32' || $qualification == '35' ){
            $courses = DB::table('nasheman_courses')->where("center_id",$center)->where("id" ,"!=","6")
            ->where("id" ,"!=","15")->where("id" ,"!=","17")->get(["name","id"]);
        }
        else{
            $courses = DB::table('nasheman_courses')->where("center_id",$center)->select("name","id")->get();
        }
        if(count($courses) > 0){
            return response()->json([
                'success'=>'Getting All Courses...!',
                'status' => 200,
                'courses' =>$courses,
            ], 200);
        }
        return response()->json([
            'success'=>'No Data',
            'status' => 403,
            'courses' => '',
        ], 403);
    }

    public function getcoursedurationbycourse(Request $request, $course_id)
    {
        $durations = DB::table('nashemancoursedurations')->where("course_id",$course_id)->select("id","name", "course_id")->get();
        if(count($durations) > 0){
            return response()->json([
                'success'=>'Getting Course Duration ...!',
                'status' => 200,
                'duration' =>$durations,
            ], 200);
        }
        return response()->json([
            'success'=>'No Data ...!',
            'status' => 403,
            'duration' => '',
        ], 403);
    }

    // PWD able to apply for nasheman or not
    public function whoapplied(Request $request,$id)
    {
        $pwdpinfos = Pwdpinfo::select('pwdpinfos.*','pwdpinfos.maritalstatus', 'docforms.typeofd')
        ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
        ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('assessmentreports.fittowork', '=', 'yes')
        ->where('user_id', '=', $id)->count();
        if($pwdpinfos == '1'){
            return response()->json([
                'success'=>'Able to apply for nasheman',
                'status' => 200,
                'Approval' => true,
            ], 200);
        }
        elseif ($pwdpinfos == '0') {
            return response()->json([
                'success'=>'Not able to apply for nasheman',
                'status' => 404,
                'Approval' => false,
            ], 404);
        }
    }
    // PWD check residence
    public function residence(Request $request,$id)
    {
        $residence = DB::table('pwdpinfos')
        ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
        ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('assessmentreports.fittowork', '=', 'yes')
        ->where('pwdpinfos.gender', '=', 'male')
        ->where('pwdpinfos.user_id', '=', $id)
        ->where('pwdpinfos.district', '!=', '1')
        ->count();
        if($residence == '1'){
            return response()->json([
                'success'=>'PWD residence is lahore',
                'status' => 200,
                'residence' => 'Lahore',
            ], 200);
        }
        elseif ($residence == '0') {
            return response()->json([
                'success'=>'Pwd residence outside lahore',
                'status' => 403,
                'residence' => 'Other',
            ], 403);
        }
    }
    // apply for course
    public function store(Request $request)
    {
        if($request->isMethod('post'))
        {
            $userData = $request->input();

            // return $userData['pwdinfoID'];
            $pwdpinfo_id = $userData['pwdinfoID'];
            $ce = $request->get('center');
            $district = DB::select("SELECT bdistrict_id from nashemancenters where id = '$ce'  ")[0]->bdistrict_id;
            $nasheman = new Nasheman();
            $nasheman->pwdpinfo_id = $pwdpinfo_id;
            $nasheman->district_id =$district;
            $nasheman->center_id = $request->get('center');
            $nasheman->qualification_id = $request->get('qualification');
            $nasheman->course_id = $request->get('courses');
            $nasheman->duration = $request->get('duration');
            $nasheman->registrationdate = date("Y-m-d");
            $nasheman->residence = $request->get('residence');
            $nasheman->appdata = '1';
            $nasheman->save();
            return response()->json([
                'success' => 'Apply For Nasheman Course successfully',
                'nasheman'=> $nasheman,
                'status' => 200
            ], 200);
        }
    }
    // applied list of course by pwd
    public function list(Request $request, $id)
    {
            $nasheman = Nasheman::where('pwdpinfo_id',$id)->select('*')->get();
            if(count($nasheman) > 0){
                return response()->json([
                    'success'=>'Get courses applied by PWD',
                    'status' => 200,
                    'nashemanlist' =>$nasheman,
                ], 200);
            }
            return response()->json([
                'success'=>'No Data',
                'status' => 403,
            ], 403);
    }
    // done
    public function allcourses(Request $request)
    {
            $nasheman = NashemanCourse::select('id','name','center_id')->get();
            if(count($nasheman) > 0){
                return response()->json([
                    'success'=>'Get All Courses',
                    'status' => 200,
                    'courses' =>$nasheman,
                ], 200);
            }
            return response()->json([
                'success'=>'No Data',
                'status' => 403,
            ], 403);
    }
    // done
    public function getdistrictbycenter(Request $request, $center_id)
    {
        $district = Nashemancenter::where('id',$center_id)->select('bdistrict_id')->get();
        if(count($district) > 0){
            return response()->json([
                'success'=>'Get district by center_id',
                'status' => 200,
                'district' =>$district,
            ], 200);
        }
        return response()->json([
            'success'=>'No Data',
            'status' => 403,
        ], 403);
    }
     // done
     public function getbdistrictcenter(Request $request, $district_id)
     {
         $district = Nashemancenter::where('bdistrict_id',$district_id)->select('id','name','bdistrict_id')->get();
         if(count($district) > 0){
             return response()->json([
                 'success'=>'Get district by center_id',
                 'status' => 200,
                 'district' =>$district,
             ], 200);
         }
         return response()->json([
             'success'=>'No Data',
             'status' => 403,
         ], 403);
     }
    // edit nasheman req form
    public function edit(Request $request, $id)
    {
        $editnasheman = Nasheman::where('id',$id)->select('*')->get();
        if(count($editnasheman) > 0){
            return response()->json([
                'success'=>'Get Nasheman by id',
                'status' => 200,
                'NashemanData' =>$editnasheman,
            ], 200);
        }
        return response()->json([
            'success'=>'No Data',
            'status' => 403,
        ], 403);
    }
        // update nasheman req form
    public function update(Request $request, $id)
    {
        $nasheman = Nasheman::where('id',$id)->select('*')->get();
        if(count($nasheman) > 0){
            $userData = $request->input();
            $rules = [
                'pcrdp' => 'required',
                'adistrict' => 'required',
                'center' => 'required',
                'qualification' => 'required',
                'courses' => 'required',
                'duration' => 'required',
                'residence' => '',
                ];
                $validator = Validator::make($userData, $rules);
                if($validator->fails()){
                    return response()->json($validator->errors(),422);
                }
               $updatenasheman = Nasheman::find($id);
               $updatenasheman->update([
                    'pwdpinfo_id' => $request->get('pcrdp'),
                    'district_id' => $request->get('adistrict'),
                    'center_id'=> $request->get('center'),
                    'qualification_id'=> $request->get('qualification'),
                    'course_id'=> $request->get('courses'),
                    'duration' => $request->get('duration'),
                    'residence' => $request->get('residence'),
               ]);
            return response()->json([
                'success'=>'Successfully Updated',
                'status' => 200,
                'UpdatedNashemanData' =>$updatenasheman,
            ], 200);
        }
        return response()->json([
            'success'=>'No Data',
            'status' => 403,
        ], 403);
    }

    public function getCertificatebyUSerId($id, Request $request)
    {
        $pwd = Pwdpinfo::where('user_id',$id)->first();
        $nas = Nasheman::where('pwdpinfo_id', $pwd->id)->first();
        $pwdpinfos = DB::table('users')
        ->leftjoin('pwdpinfos','pwdpinfos.user_id', '=', 'users.id')
                 ->leftjoin('docforms','pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
                 ->leftjoin('nashemans','pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
                 ->leftjoin('assessmentreports','pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                 ->select('nashemans.id as nas_id', 'nashemans.*', 'pwdpinfos.*')
                 ->where('nashemans.pwdpinfo_id', '!=' , NULL)
                 ->where('nashemans.approval', '=' , 'Accepted')
                 ->where('nashemans.statusemployment', '!=', NULL)
                 ->where('pwdpinfos.id', '=', $nas->pwdpinfo_id)->get();
        if($pwdpinfos == '' || $pwdpinfos == NULL || $pwdpinfos == '[]')
        {
            return response()->json([
                        'success'=>'No Nasheman Certificate Yet',
                        'status' => 402,
                        'nashemancertificate' =>$pwdpinfos,
            ], 402);
        }
        else
        {
            return response()->json([
                'success'=>'Get Nasheman Certificates',
                'status' => 200,
                'nashemancertificate' =>$pwdpinfos,
            ], 200);
        }
    }
}
