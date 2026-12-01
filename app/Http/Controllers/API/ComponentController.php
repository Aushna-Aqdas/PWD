<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,Redirect,Response,File,DB,Auth;
use Hash;
use App\Models\User;
use App\Models\Type;
use App\Models\Typeofd;
use App\Models\Cause;
use App\Models\Causeofd;

use App\Models\Regdt;
use App\Models\Regd;
use App\Models\Regb;
use Illuminate\Support\Str;


class ComponentController extends Controller
{
    public function UpdateinfoTracking(Request $request, $id)
    {
        $update = DB::table('updateddetails')->where('pwdpinfo_id',$id)->select('id')->count();
        // dd($disboard);
        $green = 0;
        $red = 0;
        $pending = 0;
        $updateinfo = DB::select("SELECT * from updateddetails where pwdpinfo_id = $id ");
                     if($updateinfo !=[]){

                         foreach($updateinfo as $info){
                             if($info->approval == '0'){
                                 $red++;
                             }
                             if($info->approval == '1'){
                                 $green++;
                             }
                             if($info->approval == ''){
                                $pending++;
                             }

                         }
                        if($pending > 0){
                            $signal = 0;
                        }
                         else if($green == 0 && $red > 0){
                             $signal = 2;
                         }
                         else if($green > 0 && $red == 0){
                             $signal = 1;
                         }
                         else if($green > 0 && $red > 0){
                             $signal = 1;
                         }
                     }
                     else{
                         $signal = 0;
                         $updateinfo = "";
                     }
        return response()->json([
            'success'=>'Getting tracking for update details',
            'status' => 200,
            'updateRequest' => $update,
            'approval' => $signal,
            'certificate' => $signal,
        ], 200);
    }
    
    public function prothisis(Request $request)

    {

            $prothisis = DB::table('prothesiss')->select('id','name')->get();

            if(count($prothisis) > 0){

                return response()->json([

                    'success'=>'Getting prothesiss',

                    'status' => 200,

                    'prothisis' =>$prothisis,

                ], 200);

            }

            return response()->json([

                'success'=>'No Data',

                'status' => 403,

            ], 403);

    }

    public function mtreatments(Request $request)

    {

            $mtreatments = DB::table('mtreatments')->select('id','name')->get();

            if(count($mtreatments) > 0){

                return response()->json([

                    'success'=>'Getting mtreatments',

                    'status' => 200,

                    'mtreatments' =>$mtreatments,

                ], 200);

            }

            return response()->json([

                'success'=>'No Data',

                'status' => 403,

            ], 403);

    }

    public function mequipments(Request $request)

    {

            $mequipments = DB::table('mequipments')->select('id','name')->get();

            if(count($mequipments) > 0){

                return response()->json([

                    'success'=>'Getting mequipments',

                    'status' => 200,

                    'mequipments' =>$mequipments,

                ], 200);

            }

            return response()->json([

                'success'=>'No Data',

                'status' => 403,

            ], 403);

    }
   public function typeofd(Request $request)

    {

        if($request->isMethod('get'))

        {

            $typeofd = DB::table('mso_types')->select('id','name')->get();

            return response()->json([

                'success'=>'Getting All Typeofd',

                'status' => 200,

                'typeofd' =>$typeofd,

            ], 200); 

        }

    }

    // fine

    public function causeofd(Request $request, $id)

    {

        $causeofd = DB::table('causes')->where('type_id', $id)->select('id','name','name_id')->get();

        if(count($causeofd) > 0){

            return response()->json([

                'success'=>'Getting All causeofd',

                'status' => 200,

                'causeofd' =>$causeofd,

            ], 200); 

        }   

    }
    // Verification
    public  function dabtab(Request $request)
    {
        if($request->isMethod('get'))
        {
            $dabtab = Regdt::select('id','name')->get();
            return response()->json([
                'success'=>'Getting Boards',
                'status' => 200,
                'Boards' =>$dabtab,
            ], 200); 
        }
    }
    public function disteh(Request $request, $name)
    {
            $disteh = Regd::where('regdt_id',$name)->select('id','name')->get();
            if(count($disteh) > 0){
                return response()->json([
                    'success'=>'Getting District/Tehsil',
                    'status' => 200,
                    'disteh' =>$disteh,
                ], 200);
            }
            return response()->json([
                'success'=>'No Data',
                'status' => 403,
            ], 403);
    }
    public function disboard(Request $request, $name)
    {   
            $disboard = Regb::where('regd_id',$name)->select('id','name')->get();
            // dd($disboard);
            if(count($disboard) > 0){
                return response()->json([
                    'success'=>'Getting Board By District/Tehsil',
                    'status' => 200,
                    'disboard' =>$disboard,
                ], 200);
            }
            return response()->json([
                'success'=>'No Data',
                'status' => 403,
            ], 403);
    }
     public function forgetpassword(Request $request)

    {

        if($request->isMethod('post'))

        {

            $userData = $request->input();

            $rules = [

                'regdt' => '',

                'regd' => '',

                'regb' => '',

                'regn' => '',

                'cnic' => '',

                'password' => '',

            ];

            $validator = Validator::make($userData, $rules);

            if($validator->fails()){

                return response()->json($validator->errors(),422);

            }

            $oldregnum =$request['regn'].'-'.'DC'.'-'.$request['regb'].'-'.$request['regd'].'.'.'pdf';

            

            if ($request['regdt'] != NULL && $request['regd'] != NULL && $request['regb'] != NULL && $request['regn'] != NULL && $request['cnic'] != NULL && $request['password'] != NULL) {

                $regnum='PCRDP'.'/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'-PB-'.$request['regn'];

                $pwdpinfos = DB::select("SELECT * 

                    FROM assessmentreports 

                    join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id

                    left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id

                    where assessmentreports.regnum = '$regnum'

                    and pwdpinfos.cnic = $request->cnic

                ");

                if ($pwdpinfos == TRUE) {

                    $cnic = $request->cnic;

                    $user = User::where('cnic', $cnic)->firstOrFail();

                    $user->password = Hash::make($request['password']);
                    $user->apppassword = '1';
                    $user->update();

                    return response()->json([

                        'message'=>'User Password Updated',

                        'user' => $user,

                        'status' => 200

                    ],

                    200); 

                }

                else{

                    return response()->json([

                        'message'=>'Enter Wrong Information or User Not Exist',

                        'status' => 403

                    ],

                    403);

                }

            }

            else {

                return response()->json([

                    'message'=>'Request Not Accepted',

                    'status'=> 406,

                ],

                 406);

            }

        }

    }
}