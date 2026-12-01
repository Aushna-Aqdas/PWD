<?php

namespace App\Http\Controllers\API;
use Validator,Redirect,Response,File,DB,Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Province;
use App\Models\Bdistrict;
use App\Models\BDivision;
use App\Models\Mboard;
use App\Models\BTehsil;

class RegisterController extends Controller
{
    public function getdistrictsbyprovince(Request $request, $province_id)

    {

            $districts = DB::table('bdistricts')->where('province_id',$province_id)->select('id','name')->get();

            if(count($districts) > 0){

                return response()->json([

                    'success'=>'Getting Districts by Province',

                    'status' => 200,

                    'districts' =>$districts,

                ], 200);

            }

            return response()->json([

                'error'=>'Unauthorize access',

                'status' => 401,

            ], 401);

    }
    // GET dropdown 
    public function province()
    {
        // if($request->isMethod('get'))
        // {
            $provinces = Province::select('id','name')->get();

            return response()->json([
                'success'=>'Getting Provinces',
                'status' => 200,
                'provinces' =>$provinces,
            ], 200); 
        // }
    }
    public function tehsil(Request $request)



    {



        if($request->isMethod('get'))

        {



            $tehsils = BTehsil::select('id','name', 'bdistricts_id')->get();



            return response()->json([



                'success'=>'Getting All Tehsils',



                'status' => 200,



                'tehsils' =>$tehsils,



            ], 200); 



        }



    }

    public function division(Request $request)
    {
        if($request->isMethod('get'))
        {
            $divisions = BDivision::select('id','name')->get();
            return response()->json([
                'success'=>'Getting All Divisions',
                'status' => 200,
                'divisions' =>$divisions,
            ], 200); 
        }
    }
    public function district(Request $request)
    {
        if($request->isMethod('get'))
        {
            $districts = Bdistrict::select('id','name')->get();
            return response()->json([
                'success'=>'Getting All Districts',
                'status' => 200,
                'districts' =>$districts,
            ], 200); 
        }
    }
    public function board(Request $request)
    {
        if($request->isMethod('get'))
        {
            $boards = Mboard::select('id','name')->get();
            return response()->json([
                'success'=>'Getting All Boards',
                'status' => 200,
                'boards' =>$boards,
            ], 200); 
        }
    }
    // public function tehsil(Request $request)

    // {

    //     if($request->isMethod('get'))

    //     {

    //         $tehsils = BTehsil::select('id','name')->get();

    //         return response()->json([

    //             'success'=>'Getting All Tehsils',

    //             'status' => 200,

    //             'tehsils' =>$tehsils,

    //         ], 200); 

    //     }

    // }
    // End GET dropdown 

// dependent get dropdown
    public function getdivisions(Request $request, $province_id)

    {
            $divisions = DB::table('divisions')->where('province_id',$province_id)->select('id','name')->get();
            if(count($divisions) > 0){
                return response()->json([
                    'success'=>'Getting Dependent Divisions',
                    'status' => 200,
                    'divisions' =>$divisions,
                ], 200);
            }
            return response()->json([
                'error'=>'Unauthorize access',
                'status' => 401,
            ], 401);

    }
    // end

public function getdistricts(Request $request, $division_id)
    {
        
            $districts = Bdistrict::where('division_id',$division_id)->select('id','name')->get();
            if(count($districts) > 0){
            return response()->json([
                'success'=>'Getting Dependent Districts',
                'status' => 200,
                'districts' =>$districts,
            ], 200); 
            }
            return response()->json([
                'error'=>'Unauthorize access',
                'status' => 401,
            ], 401);
    }
    public function getboards(Request $request, $bdistrict_id)
    {
            $boards = Mboard::where('bdistrict_id',$bdistrict_id)->select('id','name')->get();
            if(count($boards) > 0){
                return response()->json([
                    'success'=>'Getting Dependent Boards',
                    'status' => 200,
                    'boards' =>$boards,
                ], 200);
            }
            return response()->json([
                'error'=>'Unauthorize access',
                'status' => 401,
            ], 401);
    }


   
    // End dependent dropdown 

    public function register(Request $request)
    {
        if($request->isMethod('post'))
        {
            $userData = $request->input();
            $rules = [
                "name" =>"required",
                "cnic" =>"required",
                "province" =>"required",
                "division" =>"required",
                "district" =>"required",
                "board" =>"required",
                "email" => "required | email | unique:users",
                "password" => "required",
                "phoneno" => "required"
            ];
            $validator = Validator::make($userData, $rules);
            if($validator->fails()){
                return response()->json($validator->errors(),422);
            }
            $user = new User;
            $user->name = $userData['name'];    
            $user->cnic = $userData['cnic'];    
            $user->province = $userData['province'];    
            $user->division = $userData['division'];    
            $user->district = $userData['district'];    
            $user->board = $userData['board'];
            $user->tehsil = Mboard::where('id', $userData['board'])->first()->btehsil_id;    
            $user->email = $userData['email'];    
            $user->password = bcrypt($userData['password']);
            $user->phoneno = $userData['phoneno']; 
            $user->appdata = '1';   
            $user->otp = $userData['otp']; 
            $user-> otpVerified= $userData['otpVerified']; 
            $user->save();
            $user->assignRole($userData['roles']);
            return response()->json(['success'=>'User Added successfully'], 201); 
        }
    }
}
