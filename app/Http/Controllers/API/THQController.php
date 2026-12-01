<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\THQ;
use App\Models\User;
use App\Models\Pwdpinfo;
use App\Models\Docform;
use App\Models\Assessmentreport;
use Hash;


class THQController extends Controller
{
    public function msogetpcrdp(Request $request, $id, $board)
    {
            $id    = $id;
            $board = $board;
            try {
                    $regno = DB::select("SELECT regn
                                            from thqs
                                            where regn like '______'
                                            and regn not like '%-%'
                                            and regn not like '%/%' and board = '$board'
                                            order by regn desc limit 1")[0]->regn;
                    $regn = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
                }
            catch(\Exception $ex){
                $regn = '000001';
            }
            $regb= DB::select("SELECT * from regbs where id = '$board'");
            $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
            $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
            $car  = mb_substr($name, 0, 1);
            if($car == 'T'){
                $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
            }
            else
            {
                $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
            }
            $regdt=$regd[0]->regdt_id;
            $regbs = $regb[0]->name;
            $regds = $regb[0]->regd_id;
            return response()->json([
                'msg'=>'PCRDP new generated successfully...!',
                'regdt'=> $regdt,
                'regbs'=> $regbs,
                'regds'=> $regds,
                'regn'=> $regn,
                'status'=> '200',
                ]
                , 200);
    }
    public function storemso(Request $request)
    {
        $checkCnicInUser = DB::table('users')->where('cnic', $request->cnic)->count();
        if ($checkCnicInUser == '0') {

                $na = 'PCRDP'.'/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'-PB-'.$request['regn'];
            try {
                    $check = DB::select("SELECT certificate_no from thqs where certificate_no = '$na'")[0]->regnum;
                    return response()->json([
                        'msg'=>'Certificate number duplicate',
                        'status'=> '202',
                        ]
                        , 202);
                }
            catch (\Exception $e)
                {
                }

            try {
                $checkcnic = DB::select("SELECT cnic from thqs where cnic = '$request->cnic'")[0]->cnic;
                return response()->json([
                    'msg'=>'CNIC number duplicate',
                    'status'=> '202',
                    ]
                    , 202);
                }
            catch (\Exception $e) {
                }
            $use = $request->user_id;
            $regdr =  str_replace("/","-","$request->regd");

            $data = $request->validate([
                'certificate_no' => '',
                'certificate_image'=> '',
                'cnic'=>'',
                'phone'=>'',
                'remarks'=>'',
            ]);
            $fName = NULL;

            if($request->hasFile('certificate_image')) {
                $fileName = time().$request->file('certificate_image')->getClientOriginalName();
                $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                $fName = 'PCRDP-'.$request['regdt'].'-'.$regdr.'-'.$request['regb'].'-PB-'.$request->regn.'.'.$extension;
                // $fName ='PCRDP-'.$request['regdt'].'-'.$regdr.'-'.$request['regb'].'-PB-'.$request->regn.'.'.'
                $request->file('certificate_image')->storeAs('thqdata/', $fName, 'public');
                // \Storage::disk('public')->putFileAs('thqdata/', $request->file('certificate_image'), $fName);
            }
            else
            {
                $image                 = $request->certificate_image;
                $image                 = str_replace('data:image/png;base64,', '', $image);
                $image                 = str_replace(' ', '+', $image);
                $fName                 ='PCRDP-'.$request['regdt'].'-'.$regdr.'-'.$request['regb'].'-PB-'.$request->regn.'.'.'png';
                file_put_contents(public_path('thqdata/'.$fName), base64_decode($image));
            }

            $checkTHQ = DB::table('thqs')->where('cnic', $request->cnic)->count();
            if ($checkTHQ == '0') {
                $thq = new THQ;
                $thq->certificate_no    = 'PCRDP/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'-PB-'.$request['regn'];
                $thq->certificate_image = $fName;
                $thq->regn              = $request['regn'];
                $thq->phone             = $data['phone'];
                $thq->cnic              = $data['cnic'];
                $thq->user_id           = $use;
                $thq->province          = $request->province;
                $thq->board             = $request->board;
                $thq->district          = $request->district;
                $thq->remarks           = $data['remarks'];
                $thq->appdata           = '1';
                $thq->save();
                return response()->json([
                    'msg'=>'User is created',
                    'status'=> '200',
                    'thqUser' => $thq
                    ]
                    , 200);
            } else {
                return response()->json([
                    'msg'=>'User already exist in the system',
                    'status'=> '202',
                    ]
                    , 202);
            }
        }
        else {
            return response()->json([
                'msg'=>'User already exist in the system',
                'status'=> '202',
                ]
                , 202);
        }
    }
    public function archivethqs(Request $request, $id, $offset){
        $olddata = DB::select("SELECT thqs.*
        FROM thqs
        LEFT JOIN pwdpinfos ON thqs.cnic = pwdpinfos.cnic
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
        WHERE thqs.user_id = $id
        AND assessmentreports.regnum IS NULL
        LIMIT 10 OFFSET $offset");
   
        return response() -> json(
            ['msg' => 'Archive THQs',
            'status' => 200,
            'OldData' => $olddata]
            , 200);
    }
    
    public function searchThqEntry(Request $request, $id, $key){

        $searchResults = DB::table('thqs')

        ->select('*')

        ->where('user_id', $id)

        ->where('certificate_no', 'LIKE', '%'.$key.'%')

        ->orWhere('cnic', 'LIKE', '%'.$key.'%')

        ->get();

        return response() -> json([

            'msg' => 'Search finished',

            'status' => 200,

            'searchResults' => $searchResults,

        ], 200);



    }

    public function thqentrysavemso(Request $request)
    {

        $na = 'PCRDP'.'/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'-PB-'.$request['regn'];

        $da = $request->bform.'@gmail.com';

        $user= User::updateOrCreate(['cnic' => $request->bform],

            [

            'name' => $request['name'],

            'cnic' => $request['bform'],

            'email'=>$da,

            'province' => $request['province'],

            'district' => $request['district'],

            'board' => $request['board'],

            'appdata' => 1,

            'phoneno' => $request['phone'],

            'password' => Hash::make('12345678'),

        ]);

        

        $user->assignRole($request['roles']);

        $uid = DB::select("SELECT id from users where cnic = '$request->bform'")[0]->id;

        $datapinfo['image'] = null;

        if($request->hasFile('image')){

            $fName = time().$request->file('image')->getClientOriginalName(); 

            $extension = pathinfo($fName, PATHINFO_EXTENSION);

            $datapinfo['image'] = $fName.'.'.$extension;

            $request->file('image')->storeAs('uploads/profileimg/', $datapinfo['image'], 'public');

        }

        else{

            $image = $request->image;

            $image = str_replace('data:image/png;base64,', '', $image);

            $image = str_replace(' ', '+', $image);

            $fName = time().'.'.'png';

            $datapinfo['image'] = $fName;

            file_put_contents(public_path('uploads/profileimg/'.$fName), base64_decode($image));

        }

        

       

        $pwdinfo= Pwdpinfo::updateOrCreate(['cnic' => $request->bform],

           [

            'image' => $datapinfo['image'],

            'user_id' => $uid,              

            'firstname' => $request['name'],

            'lastname' => $request['lname'],

            'father_spouse_name' => $request['father_spouse_name'],

            'relationship' => $request['relationship'],

            'religion' => $request['religion'],

            'nationality' => $request['nationality'],

            'cnic' => $request['bform'],

            'aboutcnic' => $request['aboutcnic'],

            'dob'=> $request['dob'],

            'qualification' => $request['quali'],

            'gender'=>$request['gender'],

            'maritalstatus' => $request['mstatus'],

            'typeofd' => $request['typeofd'],

            'causeofd'=>$request['causeofd'],

            'paddress'=>$request['pmaddress'],

            'ppaddress'=>$request['praddress'],

            'district'=>$request['district'],

            'phone'=>$request['phone'],

            'regdate'=>$request['date'],
            'appdata' => '1',

        ]);

        

        $profile = DB::select("SELECT id from adates where mboard_id = '$request->board' and boardnum = 'Board 0'")[0]->id;

        $pwd = DB::select("SELECT id from pwdpinfos where cnic = '$request->bform'")[0]->id;

        $docform= Docform::updateOrCreate(['pwdpinfos_id' => $pwd],

           [

            'pwdpinfos_id' => $pwd,

            'docprofile_id'=>$profile, 

            'boardnum'=>'Board 0',

            'board_id'=>$request['board'],

            'boarddate'=>$request['date'],

            'docdate'=>$request['date'],

            'prosthisis'=>$request['prosthisis'],

            'mequip'=>$request['mequip'],

            'typeofd' => $request['typeofd'],

            'causeofd'=>$request['causeofd'],

            'natureofd'=>$request['natureofd'],

            'appdata' => '1',

        ]);

        $assessment= Assessmentreport::updateOrCreate(['pwdpinfos_id' => $pwd],

           [

            'pwdpinfos_id' => $pwd,

            'aprovince' => $request['province'],

            'adistrict'=>$request['district'],

            'aboard' => $request['board'],

            'adate' => $request['date'],

            'regnum' => 'PCRDP'.'/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'-PB-'.$request['regn'],

            'regb' => $request['regb'],

            'regn' =>$request['regn'],

            'regdep' => $request['regdep'],

            'fittowork' => $request['fittowork'],

            'fitjob' =>  $request['job'],

            'prosthesis' =>  $request['prosthisis'],

            'dtraining' =>  $request['training'],

            'equipment' =>  $request['mequip'],

            'appdata' => '1',
        ]);

        $board =$request['board'];

        return response()->json([

                'msg'=>'Data submitted sucessfully...!',

                'user'=> $user,

                'pwdinfo' => $pwdinfo,

                'docform' => $docform,

                'assessment' => $assessment,

                'status'=> '200',

                ], 200);

       

    }
    public function update(Request $request, $userID, $id){
        $userRole = $request['role'];
        if($userRole == 'thqswo'){
            $province = $request['province'];
            $district = $request['district'];
            $board = $request['board'];
        }
        else{
            $olddata = DB::select("SELECT * from bdolds where user_id = '$userID'");
            foreach($olddata as $old){
                $province=$old->province;
                $district=$old->district;
                $board=$old->board;
            }
        }
        if($request['checkdisable'] == 'notdisabled'){
            $regdr =  str_replace("/","-","$request->regd");
            $data = $request->validate([
                'certificate_no' => '',
                'certificate_image'=> '',
                'cnic'=>'',
                'phone'=>'',
                'remarks'=>'',
            ]);
             $data['certificate_image'] = null;
            if($request->hasFile('certifile')){
                $image_path = public_path('/thqdata/'. $request->oldcert);
                if(file_exists($image_path)){
                    unlink($image_path);
                }
                $file = time() . $request->file('certifile')->getClientOriginalName();
                $extension = pathinfo($file, PATHINFO_EXTENSION);
                $destinationPath = 'thqdate/';
                $file = $request->hasFile('certifile');
                $fileName = uniqid() .'_'.$request['cnic_notdis'].'_notdisabled'.'.'.$extension;
                $request->file('certifile')->move(public_path('/thqdata'), $fileName);
                $data['certificate_image']=  $fileName;
            }
            elseif($request['image'] != ''){
                $image                 = $request->image;
                $image                 = str_replace('data:image/png;base64,', '', $image);
                $image                 = str_replace(' ', '+', $image);
                $fName                 = uniqid() .'_'.$request['cnic_notdis'].'_notdisabled'.'.jpg';
                file_put_contents(public_path('thqdata/'.$fName), base64_decode($image));
                $data['certificate_image'] = $fName;
            }
            else{
                $data['certificate_image']= $request->oldcert;
            }

            THQ::updateOrCreate(['id'   => $userID],[
                'certificate_no' => $request['cnic_notdis'].'_notdisabled',
                'certificate_image'=> $data['certificate_image'],
                'phone'=> $request['phone_notdis'],
                'cnic'=> $request['cnic_notdis'],
                'user_id'=>$id,
                'province'=>$province,
                'board'=>$board,
                'district'=>$district,
                'remarks'=>$request['remarks_notdis'],
            ]);
        }
        else {
            $regdr =  str_replace("/","-","$request->regd");
            $data = $request->validate([
                'certificate_no' => '',
                'certificate_image'=> '',
                'cnic'=>'',
                'phone'=>'',
                'remarks'=>'',
                'regdt'=>'required',
                'regb'=>'required',
                'regd'=>'required',
                'regn'=>'required',
            ]);
            $data['certificate_image'] = null;
            if($request->hasFile('certifile')){
                $image_path = public_path('/thqdata/'.$request->oldcert);
                if(file_exists($image_path)){
                    unlink($image_path);
                }
                $file = time() . $request->file('certifile')->getClientOriginalName();
                $extension = pathinfo($file, PATHINFO_EXTENSION);
                $destinationPath = 'thqdata/';
                $file = $request->hasFile('certifile');
                $fileName = 'PCRDP-'.$request['regdt'].'-'.$regdr.'-'.$request['regb'].'-PB-'.$request->regn.'.'.$extension;
                $request->file('certifile')->move(public_path('/thqdata'), $fileName);
                $data['certificate_image']=  $fileName;
            }
            elseif($request['image'] != ''){
                    $image                 = $request->image;
                    $image                 = str_replace('data:image/png;base64,', '', $image);
                    $image                 = str_replace(' ', '+', $image);
                    $fName                 = 'PCRDP-'.$request['regdt'].'-'.$regdr.'-'.$request['regb'].'-PB-'.$request->regn.'.jpg';
                    file_put_contents(public_path('thqdata/'.$fName), base64_decode($image));
                    $data['certificate_image'] = $fName;
            }
            else{
                $data['certificate_image']= $request->oldcert;
            }
            THQ::updateOrCreate(['id'   => $userID,],
            [
                'certificate_no' => $request['regnum'].'/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'-PB-'.$request['regn'],
                'certificate_image'=> $data['certificate_image'],
                'phone'=> $data['phone'],
                'cnic'=> $data['cnic'],
                'user_id'=>$id,
                'province'=>$province,
                'board'=>$board,
                'district'=>$district,
                'remarks'=>$data['remarks'],
            ]);
        }

        return response() -> json([
            'msg' => 'THQ update finished',
            'status' => 200,
        ], 200);
    }
    public function updateArchiveThqs(Request $request, $id, $offset){

        $olddata = DB::select("SELECT thqs.*

        FROM thqs

        WHERE thqs.user_id = $id

        LIMIT 10 OFFSET $offset");

        return response() -> json(

            ['msg' => 'Archive THQs',

            'status' => 200,

            'OldData' => $olddata]

            , 200);

    }
}
