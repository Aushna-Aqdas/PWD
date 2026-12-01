<?php

namespace App\Http\Controllers\API;

use Redirect, Response, File, DB, Auth;
use Validator;
// namespace App\Http\Controllers\Validator;
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;

use App\Models\Pwdpinfo;
use App\Models\Regdt;
use App\Models\Pwdpedu;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Pwdpfile;
use App\Models\Degreename;
use App\Models\Assessmentreport;
use App\Models\Uniname;
use App\Models\Majorsub;
use App\Models\Grade;
use App\Models\Typeofd;
use App\Models\Districtofd;
use App\Models\Causeofd;
use App\Models\User;
use App\Models\Mso_type;
use App\Models\Type;
use App\Models\Cause;
use App\Models\Nature;
use Illuminate\Http\Request;
use App\Models\Adate;
use App\Models\Updateddetail;
use App\Models\Schedule;
use App\Models\Bdistrict;
use App\Models\Appointment;
use App\Models\Docform;
use App\Models\Guardian;
use App\Models\HcAccounts;
use App\Models\Regb;
use App\Models\Regd;
use App\Services\BispPmtService;
use Carbon\Carbon;
use Str;
use File;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PwdApiController extends Controller
{
    public function getpwddataforenable($id)

    {




        // dd($id);




        $data = DB::SELECT("SELECT pwdpinfos.image, pwdpinfos.province, pwdpinfos.district, pwdpinfos.tehsil, pwdpinfos.firstname,  pwdpinfos.lastname,
pwdpinfos.dob, pwdpinfos.gender, pwdpinfos.father_spouse_name, pwdpinfos.cnic, pwdpinfos.phone, pwdpinfos.paddress, pwdpinfos.ppaddress, docforms.typeofd, docforms.causeofd, docforms.natureofd from pwdpinfos
left join docforms on pwdpinfos.id = docforms.pwdpinfos_id where
pwdpinfos.id = $id");







        if (count($data) > 0) {




            return response()->json([




                'success' => 'Getting data by pwd data',




                'status' => 200,




                'pwdinfo' => $data,




            ], 200);
        }




        return response()->json([




            'error' => 'Unauthorize access',




            'status' => 401,




        ], 401);
    }

    public function pcrdpcheck($regdt, $regd, $regb, $regn)

    {
        if (str_contains($regd, '-')) {
            $regd = str_replace("-", "/", $regd);
        } else {
            $regd = $regd;
        }
        if (str_contains($regn, '+')) {
            $regn = str_replace("+", "/", $regn);;
        } else {
            $regn = $regn;
        }


        $regdi = str_replace('-', '/', $regd);



        $regnum = 'PCRDP' . '/' . $regdt . '/' . $regdi . '/' . $regb . '-PB-' . $regn;


        // dd($regnum);
        $pcrdp = Assessmentreport::select('regnum', 'pwdpinfos_id')->where("regnum", $regnum)->get();



        if (count($pcrdp) > 0) {



            return response()->json([



                'success' => 'Getting pwdpinfos ID',



                'status' => 200,



                'pwdinfo' => $pcrdp,



            ], 200);
        }



        return response()->json([



            'success' => 'Getting pwdpinfos ID',



            'status' => 200,



            'pwdinfo' => 'no data',



        ], 200);
    }

    public function regdt()



    {



        $regdt = Regdt::select('id', 'name')->get();



        if (count($regdt) > 0) {



            return response()->json([



                'success' => 'Getting DAB/TAB',



                'status' => 200,



                'regb' => $regdt



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }



    public function regd($regdt)



    {



        $regd = Regd::where("regdt_id", $regdt)->get();





        if (count($regd) > 0) {



            return response()->json([



                'success' => 'Getting Reg Districts',



                'status' => 200,



                'regd' => $regd,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }





    public function regb($regd)



    {


        $regdi = str_replace('-', '/', $regd);


        $regboard = Regb::where("regd_id", $regdi)->get();



        if (count($regboard) > 0) {



            return response()->json([



                'success' => 'Getting Reg Boards',



                'status' => 200,



                'regb' => $regboard,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }

    // token api for benazair
    public function pmtcode($cnic)

    {



        $client = new Client();

        $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [



            'headers' => [

                'Accept' => 'application/json',

                'Content-Type' => 'application/json',

            ],

        ]);



        $da = json_decode($response->getBody(), true);

        $autho = $da['token'];

        $client1 = new Client();



        $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC=' . $cnic;



        // $autho = $tokenno;



        $headers = [

            'Authorization' => 'Bearer ' . $autho,

            'Content-Type' => 'application/json',

        ];





        $response1 = $client1->post($url, [

            'headers' => $headers,

        ]);

        $pmt = json_decode($response1->getBody(), true);



        $pmtcode = $pmt['pmT_SCALED'];



        if (count($da) > 0) {



            return response()->json([



                'success' => 'Getting data by pwd data',



                'status' => 200,



                'pmtcode' => $pmtcode,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }


    public function getdocformtypes()

    {

        $types = Type::select('id', 'name')->get();

        if (count($types) > 0) {

            return response()->json([

                'success' => 'Getting Docform Types',

                'status' => 200,

                'types' => $types,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

        ], 401);
    }
    public function getdoccasues()

    {

        $causes = Cause::select('id', 'name')->get();

        if (count($causes) > 0) {

            return response()->json([

                'success' => 'Getting Docform Causes',

                'status' => 200,

                'causes' => $causes,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

        ], 401);
    }
    public function getdocnatures()

    {

        $natures = Nature::select('id', 'name')->get();

        if (count($natures) > 0) {

            return response()->json([

                'success' => 'Getting Docform Natures',

                'status' => 200,

                'natures' => $natures,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

        ], 401);
    }

    public function getdocformcauses($id)

    {

        $causes = Cause::where('type_id', $id)->select('id', 'name_id', 'name', 'type_id')->get();

        if (count($causes) > 0) {

            return response()->json([

                'success' => 'Getting Docform Causes',

                'status' => 200,

                'causes' => $causes,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

        ], 401);
    }

    public function getdocformnatures($id)

    {

        $natures = Nature::where('type_id', $id)->select('id', 'name', 'type_id')->get();

        if (count($natures) > 0) {

            return response()->json([

                'success' => 'Getting Docform Natures',

                'status' => 200,

                'natures' => $natures,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

        ], 401);
    }


    // docform store APi but not in use

    public function docformstore(Request $request)

    {

        $userData = $request->input();

        $rules = [

            'docfname' => '',

            'doclname' => '',

            'pmdc' => '',

            'docdate' => '',

            'prosthisis' => '',

            'mequip' => '',

            'mtreat' => '',

            'natureofd' => '',

            'typeofd' => '',

            'causeofd' => '',

            'suggestcause' => '',

            'remarks' => '',

            'attachment' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',

            'reportimage' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',

            'reportfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',

            'reportfile2' => '',

        ];

        $validator = Validator::make($userData, $rules);

        if ($validator->fails()) {

            return response()->json($validator->errors(), 422);
        }

        if ($request->hasFile('reportimage')) {

            $fileName = time() . $request->file('reportimage')->getClientOriginalName();

            $datafiles['reportimage'] = $fileName;

            $request->file('reportimage')->move(public_path('/uploadreports/'), $fileName);
        }

        if ($request->hasFile('reportfile')) {

            $fileName1 = time() . $request->file('reportfile')->getClientOriginalName();

            $datafiles['reportfile'] = $fileName1;

            $request->file('reportfile')->move(public_path('/uploadreports/'), $fileName1);
        }

        if ($request->hasFile('reportfile2')) {

            $fileName2 = time() . $request->file('reportfile2')->getClientOriginalName();

            $datafiles['reportfile2'] = $fileName2;

            $request->file('reportfile2')->move(public_path('/uploadreports/'), $fileName2);
        }

        if ($request->hasfile('attachment')) {

            $filename = time() . $request->file('attachment')->getClientOriginalName();

            $datafiles['attachment'] = $filename;

            $request->file('attachment')->move('referralcases/', $filename);
        }

        $doc = new Docform;

        $doc->pwdpinfos_id  = $userData['pwdpinfos_id'];

        $doc->docprofile_id = $userData['docprofile_id'];

        $doc->boardnum      = $userData['boardnum'];

        $doc->boarddate     = $userData['boarddate'];

        $doc->board_id      = $userData['board_id'];

        $doc->docfname      = $userData['docfname'];

        $doc->doclname      = $userData['doclname'];

        $doc->pmdc          = $userData['pmdc'];

        $doc->docdate       = $userData['docdate'];

        $doc->prosthisis    = $userData['prosthisis'];

        $doc->mequip        = $userData['mequip'];

        $doc->mtreat        = $userData['mtreat'];

        $doc->natureofd     = $userData['natureofd'];

        $doc->typeofd       = $userData['typeofd'];

        $doc->causeofd      = $userData['causeofd'];

        $doc->suggestcause  = $userData['suggestcause'];

        $doc->remarks       = $userData['remarks'];

        $doc->attachment    = $datafiles['attachment'];

        $doc->reportimage   = $datafiles['reportimage'];

        $doc->reportfile    = $datafiles['reportfile'];

        $doc->reportfile2   = $datafiles['reportfile2'];

        $doc->save();

        $assessment = new Assessmentreport;

        $assessment->pwdpinfos_id            = $userData['pwdpinfos_id'];

        $assessment->aprovince               = $userData['province'];

        $assessment->adistrict               = $userData['district'];

        $assessment->aboard                  = $userData['board_id'];

        $assessment->adate                   = $userData['adate'];

        $assessment->regnum                  = 'PCRDP' . '/' . $userData['regdt'] . '/' . $userData['regd'] . '/' . $userData['regb'] . '-PB-' . $userData['regn'];

        $assessment->regb                    = $userData['regb'];

        $assessment->regn                    = $userData['regn'];

        $assessment->regdep                  = $userData['regdep'];

        $assessment->fittowork               = $userData['fittowork'];

        $assessment->fitjob                  = $userData['fitjob'];

        $assessment->prosthesis              = $userData['prosthesis'];

        $assessment->dtraining               = $userData['dtraining'];

        $assessment->equipment               = $userData['equipment'];

        $assessment->mtreatment              = $userData['mtreatment'];

        $assessment->cmdhq                   = $userData['cmdhq'];

        $assessment->cmdhqverified           = $userData['cmdhqverified'];

        $assessment->reasoncmdhq             = $userData['reasoncmdhq'];

        $assessment->vocationalm             = $userData['vocationalm'];

        $assessment->vocationalmverified     = $userData['vocationalmverified'];

        $assessment->reasonvocationalm       = $userData['reasonvocationalm'];

        $assessment->technicalm              = $userData['technicalm'];

        $assessment->technicalmverified      = $userData['technicalmverified'];

        $assessment->reasontechnicalm        = $userData['reasontechnicalm'];

        $assessment->swofficer               = $userData['swofficer'];

        $assessment->swofficerverified       = $userData['swofficerverified'];

        $assessment->reasonswofficer         = $userData['reasonswofficer'];

        $assessment->save();

        return response()->json([
            'success' => 'Record Added successfully',

            'docform' => $doc,

            'assessmentreport' => $assessment,

        ], 200);
    }
    // update docform with assessmentreport
    public function docformupdate(Request $request, $id)

    {

        $userData = $request->input();

        $rules = [

            'docfname' => '',

            'doclname' => '',

            'pmdc' => '',

            'docdate' => '',

            'prosthisis' => '',

            'mequip' => '',

            'mtreat' => '',

            'natureofd' => '',

            'typeofd' => '',

            'causeofd' => '',

            'suggestcause' => '',

            'remarks' => '',

            'attachment' => '',

            'reportimage' => '',

            'reportfile' => '',

            'reportfile2' => '',

        ];

        $validator = Validator::make($userData, $rules);

        if ($validator->fails()) {

            return response()->json($validator->errors(), 422);
        }

        if ($request->hasFile('reportimage')) {

            $fileName = time() . $request->file('reportimage')->getClientOriginalName();

            $datafiles['reportimage'] = $fileName;

            $request->file('reportimage')->move(public_path('/uploadreports/'), $fileName);
        } else {

            $datafiles['reportimage'] = $request->reportimage;
        }

        if ($request->hasFile('reportfile')) {

            $fileName1 = time() . $request->file('reportfile')->getClientOriginalName();

            $datafiles['reportfile'] = $fileName1;

            $request->file('reportfile')->move(public_path('/uploadreports/'), $fileName1);
        } else {

            $datafiles['reportfile'] = $request->reportfile;
        }

        if ($request->hasFile('reportfile2')) {

            $fileName2 = time() . $request->file('reportfile2')->getClientOriginalName();

            $datafiles['reportfile2'] = $fileName2;

            $request->file('reportfile2')->move(public_path('/uploadreports/'), $fileName2);
        } else {

            $datafiles['reportfile2'] = $request->reportfile2;
        }

        if ($request->hasfile('attachment')) {

            $filename = time() . $request->file('attachment')->getClientOriginalName();

            $datafiles['attachment'] = $filename;

            $request->file('attachment')->move('referralcases/', $filename);
        } else {

            $datafiles['attachment'] = $request->attachment;
        }

        $docid = Docform::where('pwdpinfos_id', $id)->get();

        $doc = Docform::find($docid[0]->id);

        $doc->pwdpinfos_id  = $userData['pwdpinfos_id'];

        $doc->docprofile_id = $userData['docprofile_id'];

        $doc->boardnum      = $userData['boardnum'];

        $doc->boarddate     = $userData['boarddate'];

        $doc->board_id      = $userData['board_id'];

        $doc->docfname      = $userData['docfname'];

        $doc->doclname      = $userData['doclname'];

        $doc->pmdc          = $userData['pmdc'];

        $doc->docdate       = $userData['docdate'];

        $doc->prosthisis    = $userData['prosthisis'];

        $doc->mequip        = $userData['mequip'];

        $doc->mtreat        = $userData['mtreat'];

        $doc->natureofd     = $userData['natureofd'];

        $doc->typeofd       = $userData['typeofd'];

        $doc->causeofd      = $userData['causeofd'];

        $doc->suggestcause  = $userData['suggestcause'];

        $doc->remarks       = $userData['remarks'];

        $doc->attachment    = $datafiles['attachment'];

        $doc->reportimage   = $datafiles['reportimage'];

        $doc->reportfile    = $datafiles['reportfile'];

        $doc->reportfile2   = $datafiles['reportfile2'];

        $doc->update();

        $assid = Assessmentreport::where('pwdpinfos_id', $id)->get();

        $assessment = Assessmentreport::find($assid[0]->id);

        $assessment->pwdpinfos_id            = $userData['pwdpinfos_id'];

        $assessment->aprovince               = $userData['province'];

        $assessment->adistrict               = $userData['district'];

        $assessment->aboard                  = $userData['board_id'];

        $assessment->adate                   = $userData['adate'];

        $assessment->regnum                  = 'PCRDP' . '/' . $userData['regdt'] . '/' . $userData['regd'] . '/' . $userData['regb'] . '-PB-' . $userData['regn'];

        $assessment->regb                    = $userData['regb'];

        $assessment->regn                    = $userData['regn'];

        $assessment->regdep                  = $userData['regdep'];

        $assessment->fittowork               = $userData['fittowork'];

        $assessment->fitjob                  = $userData['fitjob'];

        $assessment->prosthesis              = $userData['prosthesis'];

        $assessment->dtraining               = $userData['dtraining'];

        $assessment->equipment               = $userData['equipment'];

        $assessment->mtreatment              = $userData['mtreatment'];

        $assessment->cmdhq                   = $userData['cmdhq'];

        $assessment->cmdhqverified           = $userData['cmdhqverified'];

        $assessment->reasoncmdhq             = $userData['reasoncmdhq'];

        $assessment->vocationalm             = $userData['vocationalm'];

        $assessment->vocationalmverified     = $userData['vocationalmverified'];

        $assessment->reasonvocationalm       = $userData['reasonvocationalm'];

        $assessment->technicalm              = $userData['technicalm'];

        $assessment->technicalmverified      = $userData['technicalmverified'];

        $assessment->reasontechnicalm        = $userData['reasontechnicalm'];

        $assessment->swofficer               = $userData['swofficer'];

        $assessment->swofficerverified       = $userData['swofficerverified'];

        $assessment->reasonswofficer         = $userData['reasonswofficer'];

        $assessment->update();



        return response()->json([

            'success' => 'Record Update successfully',

            'docform' => $doc,

            'assessmentreport' => $assessment,

        ], 200);
    }


    // post API function
    public function getdocformpwd($id)

    {

        $docforms = Docform::where('pwdpinfos_id', $id)->select('*')->get();

        if (count($docforms) > 0) {

            return response()->json([

                'success' => 'Getting Docform data by pwdpinfos_id',

                'status' => 200,

                'docform_pwd' => $docforms,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

        ], 401);
    }

    public function pwdpinfouser($user_id)

    {

        $pwdpinfo = Pwdpinfo::where('user_id', $user_id)->get();

        if (count($pwdpinfo) > 0) {

            return response()->json([

                'success' => 'Getting Pwdpinfos of PWD`s',

                'status' => 200,

                'pwdpinfo' => $pwdpinfo,

            ], 200);
        }

        return response()->json([

            'error' => 'No Data',

            'status' => 401,

        ], 401);
    }

    public function getddate(Request $request)

    {

        $d = date('Y-m-d h:m:s');

        if ($request->reg > '2021-10-01') {

            $ddates = DB::select("
                SELECT s.id, s.type, s.limit, s.start_datetime, s.end_datetime, s.title
                FROM schedules s
                WHERE s.board_id = :mboard_id2
                AND s.end_datetime >= :current_date
                AND s.type = :typeofd2
                AND s.title != 'Board 0'
                AND (
                    SELECT COUNT(a.pwdpinfos_id)
                    FROM appointments a
                    INNER JOIN pwdpinfos p ON a.pwdpinfos_id = p.id
                    WHERE a.aboard = :mboard_id3
                    AND p.typeofd = :typeofd3
                    AND ddate = s.start_datetime
                ) < s.limit;
            ", [

                'mboard_id2' => $request->mboard_id,
                'current_date' => $d,
                'typeofd2' => $request->typeofd,
                'mboard_id3' => $request->mboard_id,
                'typeofd3' => $request->typeofd,
            ]);


            if (count($ddates) > 0) {

                return response()->json([

                    'success' => 'Getting Dates for appointment',

                    'status' => 200,

                    'ddates' => $ddates,

                ], 200);
            } else {

                return response()->json([

                    'success' => 'No Dates for appointment',

                    'status' => 200,

                ], 200);
            }
        } elseif ($request->reg < '2021-10-01') {


            $ddates = DB::select("
            SELECT s.id, s.type, s.limit, s.start_datetime, s.end_datetime, s.title
            FROM schedules s
            WHERE s.board_id = :mboard_id2
            AND s.type = :typeofd2
            AND s.title = 'Board 0'
            AND (
                SELECT COUNT(a.pwdpinfos_id)
                FROM appointments a
                INNER JOIN pwdpinfos p ON a.pwdpinfos_id = p.id
                WHERE a.aboard = :mboard_id3
                AND p.typeofd = :typeofd3
                AND ddate = s.start_datetime
            ) < s.limit;
        ", [
                'mboard_id2' => $request->mboard_id,
                'typeofd2' => $request->typeofd,
                'mboard_id3' => $request->mboard_id,
                'typeofd3' => $request->typeofd,
            ]);

            if (count($ddates) > 0) {

                return response()->json([

                    'success' => 'Getting Dates for appointment',

                    'status' => 200,

                    'ddates' => $ddates,

                ], 200);
            } else {

                return response()->json([

                    'success' => 'No Dates for appointment',

                    'status' => 200,

                ], 200);
            }
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

        ], 401);
    }

    // public function appointstore(Request $request)

    // {

    //     $sch = Schedule::where('id', '=', $request->adate)->get();

    //     $check = DB::table('appointments')

    //         ->where('ddate', $sch[0]->start_datetime)

    //         ->where('aboard', $sch[0]->board_id)

    //         ->distinct('pwdpinfos_id')->count('pwdpinfos_id');

    //     if ($check == $sch[0]->limit) {

    //         return response()->json([

    //             'success' => 'Kindly select other date',

    //             'status' => 204,

    //         ], 204);
    //     } else {

    //         $regdate = DB::select("SELECT regdate from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->regdate;

    //         if ($regdate > "2021-10-01") {

    //             $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;

    //             $securityKey    = config('services.messagepitb.securityKey');

    //             $dataNumber     = $datanum;

    //             $n = str_split($sch['0']->start_datetime, 10);

    //             $na = str_split($n['1'], 7);

    //             $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $na['1'] . ' ۔ ' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';



    //             $model  = array(

    //                 'phone_no'  => $dataNumber,

    //                 'sms_text'  => $smsText,

    //                 'sec_key' => $securityKey,

    //                 'sms_language'  => 'urdu'

    //             );





    //             $post_string    = http_build_query($model);

    //             $url    = config('services.messagepitb.url');

    //             $ch     = curl_init(); // or die("Cannot init");

    //             curl_setopt($ch, CURLOPT_URL, $url);

    //             curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    //             curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    //             curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    //             curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");

    //             curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);

    //             curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));

    //             $curl_response = curl_exec($ch);

    //             $gr = $curl_response;

    //             $res_txt = json_decode($gr);

    //             DB::table('smscount')

    //                 ->where('id', 1)

    //                 ->update([

    //                     'app_count' => DB::raw('app_count + 1'),

    //                 ]);

    //             // dd($smsText);

    //         }

    //         $data = $request->validate([

    //             'aprovince' => 'required',

    //             'adistrict' => 'required',

    //             'aboard' => 'required',

    //             'adate' => 'required',

    //         ]);

    //         $app = new Appointment;

    //         $app->pwdpinfos_id = $request['pwdpinfos_id'];

    //         $app->aprovince = $request['aprovince'];

    //         $app->adistrict = $request['adistrict'];

    //         $app->aboard = $request['aboard'];

    //         $app->adate =  $sch[0]->title;

    //         $app->ddate = $sch[0]->start_datetime;

    //         $app->appdata = '1';

    //         $app->save();

    //         return response()->json([

    //             'success' => 'Store Appointment',

    //             'status' => 200,

    //             'appointment' => $app,

    //             // 'sms' => $smsText,

    //         ], 200);
    //     }
    // }


    public function appointstore(Request $request)
    {
        $sch = Schedule::where('id', '=', $request->adate)->get();

        $check = DB::table('appointments')
            ->where('ddate', $sch[0]->start_datetime)
            ->where('aboard', $sch[0]->board_id)
            ->distinct('pwdpinfos_id')->count('pwdpinfos_id');

        if ($check == $sch[0]->limit) {
            return response()->json([
                'success' => 'Kindly select other date',
                'status' => 204,
            ], 204);
        } else {
            $regdate = DB::select("SELECT regdate FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->regdate;

            if ($regdate > "2021-10-01") {
                $datanum = DB::select("SELECT phone FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->phone;
                $securityKey = config('services.messagepitb.securityKey');
                $dataNumber = $datanum;
                $n = str_split($sch[0]->start_datetime, 10);
                $na = str_split($n[1], 7);
                $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n[0] . ' کو ' . $na[1] . ' ۔ ' . $na[0] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

                // Insert SMS log with 'pending' status
                $createdAt = now();
                DB::table('sms_logs')->insert([
                    'phone_no' => $dataNumber,
                    'message' => $smsText,
                    'status' => 'pending',
                    'error' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $model = [
                    'phone_no' => $dataNumber,
                    'sms_text' => $smsText,
                    'sec_key' => $securityKey,
                    'sms_language' => 'urdu'
                ];

                $post_string = http_build_query($model);
                $url = config('services.messagepitb.url');

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

                $curl_response = curl_exec($ch);

                // Identify the record to update
                $recordIdentifier = [
                    'phone_no' => $dataNumber,
                    'created_at' => $createdAt,
                ];

                if ($curl_response === false) {
                    // Handle cURL error
                    $error = curl_error($ch);
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $error,
                        'updated_at' => now(),
                    ]);
                } else {
                    // Decode the response
                    $res_txt = json_decode($curl_response, true);
                    if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'sent',
                            'error' => null,
                            'updated_at' => now(),
                        ]);
                    } else {
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'failed',
                            'error' => $res_txt['message'] ?? 'Unknown error',
                            'updated_at' => now(),
                        ]);
                    }
                }

                curl_close($ch);

                DB::table('smscount')
                    ->where('id', 1)
                    ->update([
                        'app_count' => DB::raw('app_count + 1'),
                    ]);
            }

            $data = $request->validate([
                'aprovince' => 'required',
                'adistrict' => 'required',
                'aboard' => 'required',
                'adate' => 'required',
            ]);

            $app = new Appointment;
            $app->pwdpinfos_id = $request['pwdpinfos_id'];
            $app->aprovince = $request['aprovince'];
            $app->adistrict = $request['adistrict'];
            $app->aboard = $request['aboard'];
            $app->adate = $sch[0]->title;
            $app->ddate = $sch[0]->start_datetime;
            $app->appdata = '1';
            $app->save();
            $basicInfo  = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];
            $users = DB::select("select * from users where id = '$basicInfo->user_id'")[0];
            $parseJson = null;
            try {

                $url = 'https://crm-dastak.punjab.gov.pk/api/dlims-selfserice-complate-task';
                $body = [
                    'name'                => $basicInfo->firstname . ' ' . $basicInfo->lastname,
                    'cnic'                => $basicInfo->cnic,
                    'email'               => $users->email,
                    'phone'               => $basicInfo->phone,
                    'address'             => $basicInfo->ppaddress,
                    'dept_district_id'    => $basicInfo->district,
                    'dept_tehsil_id'      => $basicInfo->tehsil,
                    'booking_date'        => $basicInfo->regdate,
                    'service_id'          => 111,
                    'status'              => 1,
                    'dept_transaction_id' => $basicInfo->user_id,
                    'fee'                 => 0,
                    'source'              => 115,
                    'psid'                => null
                ];

                $responseDastak = Http::withHeaders([
                    'HEADER_API_KEY' => 'mtLdxj7SXwDuuymFdn42hQNOaTXqEsin',
                    'HEADER_APP_KEY' => '915b2ba787a3d39a58a3a68c3384eb34c5502231b370d33b2b5fe3e5667bdec4',
                ])->post($url, $body);
                $parseJson = $responseDastak->json();

                DB::table('dastak_responses')->insert([
                    'pwdpinfos_id'          => $request->pwdpinfos_id ?? null,
                    'user_id'               => $basicInfo->user_id ?? null,
                    'status_code'           => $parseJson['status_code'] ?? null,
                    'message'               => $parseJson['message'] ?? null,
                    'success'               => isset($parseJson['success']) && $parseJson['success'] ? '1' : '0',
                    'dastak_task_id'        => $parseJson['data']['dastak_task_id'] ?? null,
                    'dastak_tracking_number' => $parseJson['data']['dastak_tracking_number'] ?? null,
                    'code'                  => $parseJson['code'] ?? null,
                    'responsebody'          => json_encode($parseJson),
                    'created_at'            => now(),
                    'updated_at'            => now(),
                    'source'              => 'app'
                ]);
            } catch (\Throwable $e) {




                DB::table('dastak_responses')->insert([
                    'pwdpinfos_id'          => $request->pwdpinfos_id ?? null,
                    'user_id'               => $basicInfo->user_id ?? null,
                    'status_code'           => null,
                    'message'               => 'Request failed: ' . $e->getMessage(),
                    'success'               => '0',
                    'dastak_task_id'        => null,
                    'dastak_tracking_number' => null,
                    'code'                  => null,
                    'responsebody'          => 'null',
                    'created_at'            => now(),
                    'updated_at'            => now(),
                    'source'              => 'app'
                ]);
            }

            return response()->json([
                'success' => 'Store Appointment',
                'status' => 200,
                'appointment' => $app,
                'dastak' => $parseJson ?? null,
            ], 200);
        }
    }
    public function appointStoreTest(Request $request)
    {
        $sch = Schedule::where('id', '=', $request->adate)->get();

        $check = DB::table('appointments')
            ->where('ddate', $sch[0]->start_datetime)
            ->where('aboard', $sch[0]->board_id)
            ->distinct('pwdpinfos_id')->count('pwdpinfos_id');

        if ($check == $sch[0]->limit) {
            return response()->json([
                'success' => 'Kindly select other date',
                'status' => 204,
            ], 204);
        } else {
            $regdate = DB::select("SELECT regdate FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->regdate;

            if ($regdate > "2021-10-01") {
                $datanum = DB::select("SELECT phone FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->phone;
                $securityKey = config('services.messagepitb.securityKey');
                $dataNumber = $datanum;
                $n = str_split($sch[0]->start_datetime, 10);
                $na = str_split($n[1], 7);
                $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n[0] . ' کو ' . $na[1] . ' ۔ ' . $na[0] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

                // Insert SMS log with 'pending' status
                $createdAt = now();
                DB::table('sms_logs')->insert([
                    'phone_no' => $dataNumber,
                    'message' => $smsText,
                    'status' => 'pending',
                    'error' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $model = [
                    'phone_no' => $dataNumber,
                    'sms_text' => $smsText,
                    'sec_key' => $securityKey,
                    'sms_language' => 'urdu'
                ];

                $post_string = http_build_query($model);
                $url = config('services.messagepitb.url');

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

                $curl_response = curl_exec($ch);

                // Identify the record to update
                $recordIdentifier = [
                    'phone_no' => $dataNumber,
                    'created_at' => $createdAt,
                ];

                if ($curl_response === false) {
                    // Handle cURL error
                    $error = curl_error($ch);
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $error,
                        'updated_at' => now(),
                    ]);
                } else {
                    // Decode the response
                    $res_txt = json_decode($curl_response, true);
                    if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'sent',
                            'error' => null,
                            'updated_at' => now(),
                        ]);
                    } else {
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'failed',
                            'error' => $res_txt['message'] ?? 'Unknown error',
                            'updated_at' => now(),
                        ]);
                    }
                }

                curl_close($ch);

                DB::table('smscount')
                    ->where('id', 1)
                    ->update([
                        'app_count' => DB::raw('app_count + 1'),
                    ]);
            }

            $data = $request->validate([
                'aprovince' => 'required',
                'adistrict' => 'required',
                'aboard' => 'required',
                'adate' => 'required',
            ]);

            $app = new Appointment;
            $app->pwdpinfos_id = $request['pwdpinfos_id'];
            $app->aprovince = $request['aprovince'];
            $app->adistrict = $request['adistrict'];
            $app->aboard = $request['aboard'];
            $app->adate = $sch[0]->title;
            $app->ddate = $sch[0]->start_datetime;
            $app->appdata = '1';
            $app->save();
            $basicInfo  = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];
            $users = DB::select("select * from users where id = '$basicInfo->user_id'")[0];
            $parseJson = null;
            try {

                $url = 'https://dastakstaging.pitb.gov.pk/api/dlims-selfserice-complate-task';
                $body = [
                    'name'                => $basicInfo->firstname . ' ' . $basicInfo->lastname,
                    'cnic'                => $basicInfo->cnic,
                    'email'               => $users->email,
                    'phone'               => $basicInfo->phone,
                    'address'             => $basicInfo->ppaddress,
                    'dept_district_id'    => $basicInfo->district,
                    'dept_tehsil_id'      => $basicInfo->tehsil,
                    'booking_date'        => $basicInfo->regdate,
                    'service_id'          => 111,
                    'status'              => 1,
                    'dept_transaction_id' => $basicInfo->user_id,
                    'fee'                 => 0,
                    'source'              => 115,
                    'psid'                => null
                ];

                $responseDastak = Http::withHeaders([
                    'HEADER_API_KEY' => 'QewNnVKkfV8PKscUzaSVhqZIErXVws6y',
                    'HEADER_APP_KEY' => '915b2ba787a3d39a58a3a68c3384eb34c5502231b370d33b2b5fe3e5667bdec4',
                ])->post($url, $body);
                $parseJson = $responseDastak->json();

                DB::table('dastak_responses')->insert([
                    'pwdpinfos_id'          => $request->pwdpinfos_id ?? null,
                    'user_id'               => $basicInfo->user_id ?? null,
                    'status_code'           => $parseJson['status_code'] ?? null,
                    'message'               => $parseJson['message'] ?? null,
                    'success'               => isset($parseJson['success']) && $parseJson['success'] ? '1' : '0',
                    'dastak_task_id'        => $parseJson['data']['dastak_task_id'] ?? null,
                    'dastak_tracking_number' => $parseJson['data']['dastak_tracking_number'] ?? null,
                    'code'                  => $parseJson['code'] ?? null,
                    'responsebody'          => json_encode($parseJson),
                    'created_at'            => now(),
                    'updated_at'            => now(),
                    'source'              => 'app'
                ]);
            } catch (\Throwable $e) {




                DB::table('dastak_responses')->insert([
                    'pwdpinfos_id'          => $request->pwdpinfos_id ?? null,
                    'user_id'               => $basicInfo->user_id ?? null,
                    'status_code'           => null,
                    'message'               => 'Request failed: ' . $e->getMessage(),
                    'success'               => '0',
                    'dastak_task_id'        => null,
                    'dastak_tracking_number' => null,
                    'code'                  => null,
                    'responsebody'          => 'null',
                    'created_at'            => now(),
                    'updated_at'            => now(),
                    'source'              => 'app'
                ]);
            }

            return response()->json([
                'success' => 'Store Appointment',
                'status' => 200,
                'appointment' => $app,
                'dastak' => $parseJson ?? null,
                'scheme' => request()->getScheme()
            ], 200);
        }
    }
    public function getadate($mboard_id)

    {

        $adate = Adate::where("mboard_id", $mboard_id)->select('id', 'name', 'requestfor', 'boardnum')->get();

        if (count($adate) > 0) {

            return response()->json([

                'success' => 'Getting Dates by Boards',

                'status' => 200,

                'adate' => $adate,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

            'status' => 401,

            'adate' => $adate,

        ], 401);
    }

    public function qualification(Request $request)

    {

        if ($request->isMethod('get')) {

            $qualifications = Degreename::select('id', 'name')->get();

            return response()->json([

                'success' => 'Getting All Qualifications',

                'status' => 200,

                'qualifications' => $qualifications,

            ], 200);
        }
    }
    public function apipwdreg(Request $request)

    {

        if ($request->isMethod('post')) {

            $pwdregData = $request->input();

            $rules = [

                'image' => '',

                'cnic' => '',

                'firstname' => '',

                'lastname' => '',

                'relationship' => '',

                'father_spouse_name' => '',

                'gender' => '',

                'agegroup' => '',

                'dob' => '',

                'qualification' => '',

                'maritalstatus' => '',

                'depfamily' => '',

                'religion' => '',

                'typeofd' => '',

                'causeofd' => '',

                'paddress' => '',

                'ppaddress' => '',

                'nationality' => '',

                'district' => '',

                'province' => '',

                'tehsil' => '',

                'phone' => '',

                'regdate' => '',

                'disabilitycnic' => '',

                'aboutcnic' => '',

                'vehicle' => '',

                'vehicle_id' => '',

                'vehicledocstatus' => ''

            ];



            $validator = Validator::make($pwdregData, $rules);

            if ($validator->fails()) {

                return response()->json($validator->errors(), 422);
            }
            if (strtotime($request->dob) > strtotime(date("Y-m-d"))) {
                return response()->json([
                    'message' => 'Invalid Date of Birth',
                    'status' => 422
                ], 422);
            }


            $pwdreg = new Pwdpinfo();

            $pwdreg->user_id                          = $request->user_id;

            $pwdreg->cnic                             = $request->cnic;

            $pwdreg->cnicIssuanceDate                 = $request->cnicissuedate;

            $pwdreg->firstname                        = $request->firstname;

            $pwdreg->lastname                         = $request->lastname;

            $pwdreg->relationship                     = $request->relationship;

            $pwdreg->father_spouse_name               = $request->father_spouse_name;

            $pwdreg->gender                           = $request->gender;

            $pwdreg->agegroup                         = $request->agegroup;

            $pwdreg->dob = date("Y-m-d", strtotime(str_replace('"', '', $request->dob)));



            $pwdreg->qualification                    = $request->qualification;

            $pwdreg->maritalstatus                    = $request->maritalstatus;

            $pwdreg->depfamily                        = $request->depfamily;

            $pwdreg->religion                         = $request->religion;

            $pwdreg->typeofd                          = $request->typeofd;

            $pwdreg->causeofd                         = $request->causeofd;

            $pwdreg->paddress                         = $request->paddress;

            $pwdreg->ppaddress                        = $request->ppaddress;

            $pwdreg->nationality                      = $request->nationality;

            $pwdreg->district                         = $request->district;

            $pwdreg->province                         = $request->province;

            $pwdreg->tehsil                           = $request->tehsil;

            $pwdreg->phone                            = $request->phone;

            $pwdreg->regdate = date("Y-m-d");

            $pwdreg->disabilitycnic                   = $request->disabilitycnic;

            $pwdreg->aboutcnic                        = $request->aboutcnic;

            $pwdreg->vehicle_id                       = $request->vehicle_id;

            $pwdreg->vehicle                          = $request->vehicle;

            $pwdreg->appdata                          = '1';


            if ($request->hasFile('image')) {

                $fileName = time() . '_' . $request->file('image')->getClientOriginalName();

                $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');

                $pwdreg['image'] = $fileName;
            }
            if ($request->hasFile('vehicledocstatus')) {

                $license = time() . '_' . $request->file('vehicledocstatus')->getClientOriginalName();

                $request->file('vehicledocstatus')->storeAs('uploadfiles/license', $license, 'public');

                $pwdreg['vehicledocstatus'] = $license;
            } else {
                $datapinfo['vehicledocstatus'] = NULL;
            }



            $pwdreg->save();


            // New registration: always fetch PMT (BISP_NDEP_MOCK=true → dummy, no live API)
            try {
                app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdreg);
            } catch (\Throwable $e) {
                // ignore PMT failure on registration
            }


            $dataedu = request()->validate([



                'uniname' => '',

                'degreename' => '',

                'majorsub' => '',

                'grade' => '',

                'passingyear' => '',



            ]);



            $validator2 = Validator::make($dataedu, $rules);

            if ($validator2->fails()) {

                return response()->json($validator2->errors(), 422);
            }



            $pwdedu                  = new Pwdpedu();

            $pwdedu->pwdpinfos_id    = $pwdreg->id;

            $pwdedu->uniname         = $request->uniname;

            $pwdedu->degreename      = $request->degreename;

            $pwdedu->majorsub        = $request->majorsub;

            $pwdedu->grade           = $request->grade;

            $pwdedu->passingyear     = str_replace('"', '', $request->passingyear);

            $pwdedu->appdata         = '1';

            $pwdedu->save();



            // experience



            $datajob = request()->validate([

                'companyname' => '',

                'jobtype' => '',

                'designation' => '',

                'jobfrom' => '',

                'jobto' => '',

            ]);



            $validator3 = Validator::make($datajob, $rules);

            if ($validator3->fails()) {

                return response()->json($validator3->errors(), 422);
            }



            $pwdjob                      = new Pwdpjob();

            $pwdjob->pwdpinfos_id        = $pwdreg->id;

            $pwdjob->companyname         = str_replace('"', '', $request->companyname);

            $pwdjob->jobtype             = str_replace('"', '', $request->jobtype);

            $pwdjob->designation         = str_replace('"', '', $request->designation);

            $pwdjob->jobfrom             = date("Y-m-d", strtotime(str_replace('"', '', $request->jobfrom)));

            $pwdjob->jobto               = date("Y-m-d", strtotime(str_replace('"', '', $request->jobto)));

            $pwdjob->appdata               = '1';

            $pwdjob->save();



            $pwdpjob2s = new Pwdpjob2();

            $pwdpjob2s->pwdpinfos_id = $pwdreg->id;

            $pwdpjob2s->experience   = str_replace('"', '', $request->experience);

            $pwdpjob2s->achivements  = str_replace('"', '', $request->achivements);

            $pwdpjob2s->suitablejob  = str_replace('"', '', $request->suitablejob);

            $pwdpjob2s->appdata  = '1';

            $pwdpjob2s->save();

            $job2 = Pwdpjob2::where('pwdpinfos_id', '=', $pwdreg->id)->get();



            // Files

            $dataFile = request()->validate([

                'imagecnicf' => '',

                'imagecnicb' => '',

                'degreefile' => '',

                //   below one is for b-form -> certifile

                'certifile' => '',

                'expfile' => '',

            ]);



            $validator4 = Validator::make($dataFile, $rules);

            if ($validator4->fails()) {

                return response()->json($validator4->errors(), 422);
            }

            $vdatafiles = new pwdpfile();



            // cnic front

            if ($request->hasFile('imagecnicf')) {

                $fileCnicF = time() . '_' . $request->file('imagecnicf')->getClientOriginalName();

                $request->file('imagecnicf')->storeAs('uploadfiles/cnic', $fileCnicF, 'public');

                $vdatafiles['imagecnicf'] = $fileCnicF;
            }



            //    forcnic back start---------------------------------

            if ($request->hasFile('imagecnicb')) {

                $fileCnicB = time() . '_' . $request->file('imagecnicb')->getClientOriginalName();

                $request->file('imagecnicb')->storeAs('uploadfiles/cnic', $fileCnicB, 'public');

                $vdatafiles['imagecnicb'] = $fileCnicB;
            }

            //  b-form file start---------------------------------

            if ($request->hasFile('certifile')) {

                $fileCerti = time() . '_' . $request->file('certifile')->getClientOriginalName();

                $request->file('certifile')->storeAs('uploadfiles/bform', $fileCerti, 'public');

                $vdatafiles['certifile'] = $fileCerti;
            }

            // for degree ________________

            if (($request->hasFile('degreefile'))) {

                $fileDeg = time() . '_' . $request->file('degreefile')->getClientOriginalName();

                $request->file('degreefile')->storeAs('uploadfiles/education', $fileDeg, 'public');

                $vdatafiles['degreefile'] = $fileDeg;
            }



            if ($request->hasFile('expfile')) {

                $fileExp = time() . '_' . $request->file('expfile')->getClientOriginalName();

                $request->file('expfile')->storeAs('uploadfiles/experience', $fileExp, 'public');

                $vdatafiles['expfile'] = $fileExp;
            }



            $vdatafiles['pwdpinfos_id'] = $pwdreg->id;
            $vdatafiles['appdata'] = '1';
            $vdatafiles->save();



            $files = Pwdpfile::where('pwdpinfos_id', '=', $pwdreg->id)->get();



            return response()->json(
                [
                    'success' => 'User Added successfully',

                    'PWD Register' => $pwdreg,

                    'PWD education' => $pwdedu,

                    'PWD experience1' => $pwdjob,

                    'PWD experience2' => $job2,

                    'PWD Files' => $files

                ],
                201
            );
        }
    }


    // PWD show data get api
    public function apipwdregshow($id)
    {

        $pwdpinfos = Pwdpinfo::where('id', $id)->get();

        $pwdpedus = Pwdpedu::where('pwdpinfos_id', $id)->get();
        $pwdpjobs = Pwdpjob::where('pwdpinfos_id', $id)->get();
        $pwdpjob2s = Pwdpjob2::where('pwdpinfos_id', $id)->get();
        $pwdpfiles = Pwdpfile::where('pwdpinfos_id', $id)->get();


        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD basic info' => $pwdpinfos,
                'PWD experience1' => $pwdpjobs,
                'PWD experience2' => $pwdpjob2s,
                'PWD education' => $pwdpedus,
                'PWD File' => $pwdpfiles,

            ],
            200
        );
    }
    // end
    // dropdown selection APIs start

    public function Degreename()
    {

        $degrees = Degreename::get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD degree' => $degrees,
            ],
            200
        );
    }

    public function uninames()
    {

        $uninames = Uniname::get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD unis' => $uninames,
            ],
            200
        );
    }
    public function majorsub()
    {
        $majorsubs = Majorsub::get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD major subjects' => $majorsubs,
            ],
            200
        );
    }

    public function grades()
    {

        $grades = Grade::get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD grades' => $grades,
            ],
            200
        );
    }

    public function Districtofd()
    {
        $districtofds = Districtofd::get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD district' => $districtofds,
            ],
            200
        );
    }


    public function causeofd()
    {
        $causeofds = Causeofd::get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD cause of d' => $causeofds,
            ],
            200
        );
    }

    public function msotypesofd()
    {
        $typeofds = Mso_type::get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD types of d' => $typeofds,
            ],
            200
        );
    }
    public function apiassessment($id)
    {



        $assess = Assessmentreport::where('pwdpinfos_id', $id)->get();



        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD assessment' => $assess,
            ],
            200
        );
    }
    // public function pwdedu()
    // {
    //     $pwdpedus = Pwdpedu::all();
    //     return response()->json(['success'=>'PWDs data',
    //     'PWD experience1'=> $pwdpedus,

    //     ]
    //      , 200);
    // }

    // public function pwdjob1()
    // {
    //     $pwdpjobs = Pwdpjob::all();
    //     return response()->json(['success'=>'PWDs data',
    //     'PWD experience1'=> $pwdpjobs,
    //     ]
    //      , 200);
    // }

    // dropdown selection APIs end
    public function updatecopy(Request $request, $pwd)

    {

        $date = date('Y-m-d h:i:s', time());

        foreach ($request->changings as $key => $val) {



            if ($key == 'imagecnicf') {

                $fileName = time() . $request->file('imagecnicf')->getClientOriginalName();

                $datapinfo['imagecnincf'] = $fileName;

                $request->move(public_path('uploads/temporary/'), $fileName);

                Updateddetail::insert(

                    [

                        'pwdpinfo_id' => $pwd,

                        'field_name' => $key,

                        'field_newvalue' => $fileName,

                        'appdata' => '1',
                        'created_at' => $date

                    ]

                );
            } else if ($key == 'imagecnicb') {



                $fileName = time() . $request->file('imagecnicb')->getClientOriginalName();

                // dd($fileName);



                $datapinfo['imagecnincb'] = $fileName;

                $request->file('imagecnicb')->move(public_path('uploads/temporary/'), $fileName);



                Updateddetail::insert(

                    [

                        'pwdpinfo_id' => $pwd,

                        'field_name' => $key,

                        'field_newvalue' => $fileName,

                        'appdata' => '1',
                        'created_at' => $date
                    ]

                );
            } else if ($key == 'degreefile') {


                $fileName = time() . $request->file('degreefile')->getClientOriginalName();

                $datapinfo['degreefile'] = $fileName;

                $request->file('degreefile')->move(public_path('uploads/temporary/'), $fileName);

                Updateddetail::insert(

                    [

                        'pwdpinfo_id' => $pwd,

                        'field_name' => $key,

                        'field_newvalue' => $fileName,

                        'appdata' => '1',
                        'created_at' => $date

                    ]

                );
            } else if ($key == 'certifile') {

                $fileName = time() . $request->file('certifile')->getClientOriginalName();

                $datapinfo['certifile'] = $fileName;

                $request->file('certifile')->move(public_path('uploads/temporary/'), $fileName);



                Updateddetail::insert(

                    [

                        'pwdpinfo_id' => $pwd,

                        'field_name' => $key,

                        'field_newvalue' => $fileName,

                        'appdata' => '1',
                        'created_at' => $date


                    ]

                );
            } else if ($key == 'expfile') {

                $fileName = time() . $request->file('expfile')->getClientOriginalName();

                $datapinfo['expfile'] = $fileName;

                $request->file('expfile')->move(public_path('uploads/temporary/'), $fileName);



                Updateddetail::insert(

                    [

                        'pwdpinfo_id' => $pwd,

                        'field_name' => $key,

                        'field_newvalue' => $fileName,

                        'appdata' => '1',
                        'created_at' => $date

                    ]

                );
            } else if ($key == 'image') {

                // dd($request->file('reassessfile'));

                $fileName = time() . $request->file('image')->getClientOriginalName();

                //  dd($fileName);



                $datapinfo['image'] = $fileName;

                $request->file('image')->move(public_path('uploads/temporary/'), $fileName);



                Updateddetail::insert(

                    [

                        'pwdpinfo_id' => $pwd,

                        'field_name' => $key,

                        'field_newvalue' => $fileName,

                        'appdata' => '1',
                        'created_at' => $date

                    ]

                );
            } else {

                Updateddetail::insert(

                    [

                        'pwdpinfo_id' => $pwd,

                        'field_name' => $key,

                        'field_newvalue' => $val,

                        'appdata' => '1',
                        'created_at' => $date

                    ]

                );
            }
        }


        return response()->json(
            [
                'success' => 'PWDs data',

            ],
            200
        );
    }
    public function update(Request $request, $id)

    {



        $this->validate($request, [

            'image' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',

        ]);

        $userData = $request->input();

        $rules = [

            'image'                  => 'file|mimes:jpg,jpeg,bmp,png',

            'cnic'                   => 'required',

            'firstname'              => 'required',

            'lastname'               => '',

            'relationship'           => 'required',

            'father_spouse_name'     => 'required',

            'gender'                 => 'required',

            'agegroup'               => 'required',

            'dob'                    => 'required',

            'qualification'          => 'required',

            'maritalstatus'          => 'required',

            'depfamily'              => 'required',

            'religion'               => 'required',

            'typeofd'                => 'required',

            'causeofd'               => 'required',

            'paddress'               => 'required',

            'ppaddress'              => 'required',

            'nationality'            => 'required',

            'district'               => 'required',

            'phone'                  => 'required',

            'regdate'                => 'required',

        ];

        $validator = Validator::make($userData, $rules);

        if ($validator->fails()) {

            return response()->json($validator->errors(), 422);
        }

        $date = date('Y-m-d h:i:s', time());
        $pwdpinfo = Pwdpinfo::find($id);
        $oldCnic = (string) ($pwdpinfo->cnic ?? '');

        if ($request->hasFile('image')) {

            $fileName = time() . $request->file('image')->getClientOriginalName();

            $userData['image'] = $fileName;

            $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
        }

        $pwdpinfo->image = $userData['image'];

        $pwdpinfo->cnic = $userData['cnic'];

        $pwdpinfo->firstname = $userData['firstname'];

        $pwdpinfo->lastname = $userData['lastname'];

        $pwdpinfo->relationship = $userData['relationship'];

        $pwdpinfo->father_spouse_name = $userData['father_spouse_name'];

        $pwdpinfo->gender = $userData['gender'];

        $pwdpinfo->agegroup = $userData['agegroup'];

        $pwdpinfo->dob = $userData['dob'];

        $pwdpinfo->qualification = $userData['qualification'];

        $pwdpinfo->maritalstatus = $userData['maritalstatus'];

        $pwdpinfo->depfamily = $userData['depfamily'];

        $pwdpinfo->religion = $userData['religion'];

        $pwdpinfo->typeofd = $userData['typeofd'];

        $pwdpinfo->causeofd = $userData['causeofd'];

        $pwdpinfo->paddress = $userData['paddress'];

        $pwdpinfo->ppaddress = $userData['ppaddress'];

        $pwdpinfo->nationality = $userData['nationality'];

        $pwdpinfo->district = $userData['district'];

        $pwdpinfo->phone = $userData['phone'];

        $pwdpinfo->regdate = $userData['regdate'];

        $pwdpinfo->appdata = '1';
        $pwdpinfo->appphone = '1';
        $pwdpinfo->updated_at = $date;

        $pwdpinfo->update();
        if ((string) $userData['cnic'] !== $oldCnic) {
            app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfo, (string) $userData['cnic']);
        }

        // table 1 end

        $dataedu = request()->validate([



            'pwdpedus.*.uniname' => '',

            'pwdpedus.*.degreename' => '',

            'pwdpedus.*.majorsub' => '',

            'pwdpedus.*.grade' => '',

            'pwdpedus.*.passingyear' => '',



        ]);

        $pwdpeduscount = Pwdpedu::Where('pwdpinfos_id', '=', $id)->count();

        $pwdpedus = DB::table('pwdpedus')->Where('pwdpinfos_id', '=', $id)->select('id')->get();

        $cc = count(json_decode($request->uniname));

        $uniname = json_decode($request->uniname);

        $degreename = json_decode($request->degreename);

        $majorsub = json_decode($request->majorsub);

        $grade = json_decode($request->grade);

        $passingyear = json_decode($request->passingyear);

        $date = date('Y-m-d h:i:s', time());

        for ($ii = 0; $ii < $pwdpeduscount; $ii++) {

            Pwdpedu::where(['id' => $pwdpedus[$ii]->id])

                ->update(

                    [

                        'uniname' => $uniname[$ii],

                        'degreename' => $degreename[$ii],

                        'majorsub' => $majorsub[$ii],

                        'grade' => $grade[$ii],

                        'passingyear' => $passingyear[$ii],

                        'updated_at' => $date,

                        'appdata' => '1',

                    ]

                );
        }



        if (count($uniname) != $pwdpeduscount) {



            for ($ii = $pwdpeduscount; $ii < count($uniname); $ii++) {

                Pwdpedu::insert(

                    [

                        'pwdpinfos_id' => $id,

                        'uniname' => $uniname[$ii],

                        'degreename' => $degreename[$ii],

                        'majorsub' => $majorsub[$ii],

                        'grade' => $grade[$ii],

                        'passingyear' => $passingyear[$ii],
                        'appdata' => '1',
                        'updated_at' => $date,


                    ]

                );
            }
        }



        // table 2 end



        $datajob = request()->validate([

            'pwdpjobs.*.companyname' => '',

            'pwdpjobs.*.jobtype' => '',

            'pwdpjobs.*.designation' => '',

            'pwdpjobs.*.jobfrom' => '',

            'pwdpjobs.*.jobto' => '',

        ]);

        $pwdpjobscount = Pwdpjob::Where('pwdpinfos_id', '=', $id)->count();

        $pwdpjobs = DB::table('pwdpjobs')->Where('pwdpinfos_id', '=', $id)->select('id')->get();

        $companyname = json_decode($request->companyname);

        $jobtype =     json_decode($request->jobtype);

        $designation = json_decode($request->designation);

        $jobfrom =     json_decode($request->jobfrom);

        $jobto =       json_decode($request->jobto);



        for ($ii = 0; $ii < $pwdpjobscount; $ii++) {

            Pwdpjob::where(['id' => $pwdpjobs[$ii]->id])

                ->update(

                    [

                        'companyname' => $companyname[$ii],

                        'jobtype' => $jobtype[$ii],

                        'designation' => $designation[$ii],

                        'jobfrom' => $jobfrom[$ii],

                        'jobto' => $jobto[$ii],
                        'appdata' => '1',

                        'updated_at' => $date,

                    ]

                );
        }

        if (count($companyname) != $pwdpjobscount) {



            for ($i = $pwdpjobscount; $i < count($companyname); $i++) {

                Pwdpjob::insert(

                    [

                        'pwdpinfos_id' => $id,

                        'companyname' => $companyname[$i],

                        'jobtype' => $jobtype[$i],

                        'designation' => $designation[$i],

                        'jobfrom' => $jobfrom[$i],

                        'jobto' => $jobto[$i],
                        'appdata' => '1',

                        'created_at' => $date,

                    ]

                );
            }
        }

        // job2

        $datajobs3 = request()->validate([

            'experience' => '',

            'achivements' => '',

            'suitablejob' => '',

        ]);

        Pwdpjob2::where('pwdpinfos_id', $id)->update($datajobs3);



        // files

        $datafile = request()->validate([

            'imagecnicf' => 'file|mimes:jpg,jpeg,bmp,png',

            'imagecnicb' => 'file|mimes:jpg,jpeg,bmp,png',

            'degreefile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',

            'certifile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',

            'expfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',

        ]);

        if ($request->hasFile('imagecnicf')) {

            $fileName = time() . rand(10, 100) . $request->file('imagecnicf')->getClientOriginalName();

            $datafilesu['imagecnicf'] = $fileName;

            $request->file('imagecnicf')->move(public_path('/uploadfiles/cnic/'), $fileName);
        }

        if ($request->hasFile('imagecnicb')) {

            $fileName = time() . rand(10, 100) . $request->file('imagecnicb')->getClientOriginalName();

            $datafilesu['imagecnicb'] = $fileName;

            $request->file('imagecnicb')->move(public_path('/uploadfiles/cnic/'), $fileName);
        }

        if ($request->hasFile('degreefile')) {

            $fileName = time() . rand(10, 100) . $request->file('degreefile')->getClientOriginalName();

            $datafilesu['degreefile'] = $fileName;

            $request->file('degreefile')->move(public_path('/uploadfiles/education/'), $fileName);
        }

        if ($request->hasFile('certifile')) {

            $fileName = time() . rand(10, 100) . $request->file('certifile')->getClientOriginalName();

            $datafilesu['certifile'] = $fileName;

            $request->file('certifile')->move(public_path('/uploadfiles/bform/'), $fileName);
        }

        if ($request->hasFile('expfile')) {

            $fileName = time() . rand(10, 100) . $request->file('expfile')->getClientOriginalName();

            $datafilesu['expfile'] = $fileName;

            $request->file('expfile')->move(public_path('/uploadfiles/experience/'), $fileName);
        }

        Pwdpfile::where('pwdpinfos_id', $id)

            ->update(

                [

                    'imagecnicf' => $datafilesu['imagecnicf'],

                    'imagecnicb' => $datafilesu['imagecnicb'],

                    'degreefile' => $datafilesu['degreefile'],

                    'certifile'  => $datafilesu['certifile'],

                    'expfile'    => $datafilesu['expfile'],
                    'appdata' => '1',
                    'updated_at' => $date,

                ]

            );

        $getpwdpinfo = Pwdpinfo::find($id);

        $getpwdpedus = Pwdpedu::Where('pwdpinfos_id', '=', $id)->get();

        $getpwdpjobs = Pwdpjob::Where('pwdpinfos_id', '=', $id)->get();

        $getpwdpjob2 = Pwdpjob2::where('pwdpinfos_id', $id)->get();

        $getpwdfiles = Pwdpfile::where('pwdpinfos_id', $id)->get();

        return response()->json([

            'success' => 'Getting data',

            'status' => 200,

            'pwdpinfo' => $getpwdpinfo,

            'getpwdpEducation' => $getpwdpedus,

            'pwdJob' => $getpwdpjobs,

            'pwdJob2' => $getpwdpjob2,

            'pwdfiles' => $getpwdfiles,
            'appdata' => '1',

        ], 200);
    }
    public function doctypes()
    {
        $causeofds = Type::all();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD type' => $causeofds,
            ],
            200
        );
    }
    public function docnatures($id)
    {
        $causeofds = Nature::where('type_id', $id)->get();
        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD nature ' => $causeofds,
            ],
            200
        );
    }
    public function getpwdbydistrict(Request $request, $id)

    {

        $pwdusers = Pwdpinfo::where('district', $id)->paginate(20);

        return response()->json([

            'success' => 'Getting data',

            'status' => 200,

            'pwdusers' => $pwdusers,

        ], 200);
    }
    public function updatecopych(Request $request)

    {

        $date               = date('Y-m-d h:i:s', time());
        $data               = DB::select("SELECT *, pwdpinfos.id as pwdpinfos_id
        from pwdpinfos
        left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id where user_id = '$request->user_id'");

        $pwd                = $data[0]->pwdpinfos_id;


        $fileProfile        = null;

        $fileCnicFront      = null;

        $fileCnicBack       = null;

        $fileBF             = null;

        $fileCerti          = null;

        $fileExp            = null;

        $fileEdu            = null;

        $fileMed            = null;

        $filebcerti         = null;
        if ($request->has('update_source')) {
            $beneficiaryInfo = DB::table('hc_verifier')
                ->where('pwdpinfos_id', $request->pwd_id)
                ->value('beneficiary_info');
            $cnicDate = DB::table('hc_verifier')
                ->where('pwdpinfos_id', $request->pwd_id)
                ->value('cnic_issuedate');
            $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->count();
            if ($AccountCount == 0) {
                $HCAccounts = new HcAccounts();
                $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
                $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                $HCAccounts->father_spouse_name = $request->father_spouse_name;
                $HCAccounts->relationship = $request->relationship;
                $HCAccounts->gender = $request->gender;
                $HCAccounts->cnic = $request->cnic;
                $HCAccounts->dob = $request->dob;
                $HCAccounts->address = $request->ppaddress;
                $HCAccounts->district = $basicInfo->district;
                $HCAccounts->tehsil = $basicInfo->tehsil;
                $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                $HCAccounts->beneficiary_status = $request->new_ben;
                $HCAccounts->directorverification = '0';
                $currentTimestamp = date("Y-m-d H:i:s");
                $HCAccounts->created_at = $currentTimestamp;
                $HCAccounts->updated_at = $currentTimestamp;
                $HCAccounts->save();
            } else {
                $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->first();;
                $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
                $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                $HCAccounts->father_spouse_name = $request->father_spouse_name;
                $HCAccounts->relationship = $request->relationship;
                $HCAccounts->gender = $request->gender;
                $HCAccounts->cnic = $request->cnic;
                $HCAccounts->dob = $request->dob;
                $HCAccounts->address = $request->ppaddress;
                $HCAccounts->district = $basicInfo->district;
                $HCAccounts->tehsil = $basicInfo->tehsil;
                $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                $HCAccounts->beneficiary_status = $request->new_ben;
                $HCAccounts->directorverification = '0';
                $currentTimestamp = date("Y-m-d H:i:s");
                $HCAccounts->created_at = $currentTimestamp;
                $HCAccounts->updated_at = $currentTimestamp;
                $HCAccounts->save();
            }
            if (Carbon::parse($cnicDate)->format('m-d-Y') != Carbon::parse($request->cnic_issuedate)->format('m-d-Y')) {
                DB::table('hc_verifier')
                    ->where('pwdpinfos_id', $request->pwd_id)
                    ->update([
                        'cnic_issuedate' => $request->cnic_issuedate,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            if ($request->new_ben != $beneficiaryInfo) {


                DB::table('guardians')
                    ->where('pwdpinfos_id', $request->pwd_id)
                    ->update([
                        'beneficiary_status' => $request->new_ben,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                DB::table('guardians')
                    ->where('pwdpinfos_id', $request->pwd_id)
                    ->update([
                        'beneficiary_update' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                DB::table('hc_verifier')
                    ->where('pwdpinfos_id', $request->pwd_id)
                    ->update([
                        'beneficiary_info' => $request->new_ben
                    ]);
            }
        }

        if ($request->hasFile('degreefile')) {

            $fileD = time() . '_' . $request->file('degreefile')->getClientOriginalName();

            $request->file('degreefile')->storeAs('uploads/temporary', $fileD, 'public');

            $fileEdu = $fileD;
        }

        if ($request->hasFile('certifile')) {

            $fileCer = time() . '_' . $request->file('certifile')->getClientOriginalName();

            $request->file('certifile')->storeAs('uploads/temporary', $fileCer, 'public');

            $fileCerti = $fileCer;
        }
        if ($request->hasFile('expfile')) {

            $fileEx = time() . '_' . $request->file('expfile')->getClientOriginalName();

            $request->file('expfile')->storeAs('uploads/temporary', $fileEx, 'public');

            $fileExp = $fileEx;
        }

        if ($request->hasFile('medfile')) {

            $medfile = time() . '_' . $request->file('medfile')->getClientOriginalName();

            $request->file('medfile')->storeAs('uploads/temporary', $medfile, 'public');

            $fileMed = $medfile;
        }
        //  profile image
        if ($request->hasFile('image')) {

            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();

            $request->file('image')->storeAs('uploads/temporary', $fileName, 'public');

            $fileProfile = $fileName;
        }
        // cnic front
        if ($request->hasFile('imagecnicf')) {

            $fileCnicF = time() . '_' . $request->file('imagecnicf')->getClientOriginalName();

            $request->file('imagecnicf')->storeAs('uploads/temporary', $fileCnicF, 'public');

            $fileCnicFront = $fileCnicF;
        }
        //    forcnic back start---------------------------------
        if ($request->hasFile('imagecnicb')) {

            $fileCnicB = time() . '_' . $request->file('imagecnicb')->getClientOriginalName();

            $request->file('imagecnicb')->storeAs('uploads/temporary', $fileCnicB, 'public');

            $fileCnicBack = $fileCnicB;
        }
        //  b-form file start---------------------------------
        if ($request->hasFile('certifile')) {

            $fileCerti = time() . '_' . $request->file('certifile')->getClientOriginalName();

            $request->file('certifile')->storeAs('uploads/temporary', $fileCerti, 'public');

            $fileBF = $fileCerti;
        }
        if ($request->has('verifier_id')) {

            foreach ($request->except(['verifier_id', 'camp_id', 'role', 'tehsil', 'update_source', 'pwd_id', 'new_ben', 'cnic_issuedate']) as $key => $val) {

                if ($data[0]->$key != $val) {

                    if ($key == 'regdate') {
                        $val = Carbon::parse($val)->format('Y-m-d');
                    }
                    if ($key == 'imagecnicf') {
                        $val = $fileCnicFront;
                    }
                    if ($key == 'imagecnicb') {
                        $val = $fileCnicBack;
                    }
                    if ($key == 'certifile') {
                        $val = $fileBF;
                    }

                    Updateddetail::insert(
                        [
                            'pwdpinfo_id'       => $pwd,
                            'field_name'        => $key,
                            'field_newvalue'    => $val,
                            'cnicf_attach'      => $fileCnicFront,
                            'cnicb_attach'      => $fileCnicBack,
                            'bform_attach'      => $fileBF,
                            'appdata' => '5',
                            'source' => $request->verifier_id,
                            'created_at' => $date,
                        ]
                    );
                }
            }

            return response()->json([
                'success' => 'Update request by Verifier submitted',
                'verifier_id' => $request->verifier_id,
                'status' => 200,
            ], 200);
        }
        foreach ($request->all() as $key => $val) {

            if ($key == 'tehsil' || $key == 'province') {
            } else {
                if ($key == 'firstname' || $key == 'lastname' || $key == 'dob' || $key == 'father_spouse_name' || $key == 'relationship' || $key == 'gender' || $key == 'cnic' || $key == 'ppaddress' || $key == 'paddress' || $key == 'cnicIssuanceDate') {

                    if ($data[0]->$key != $val) {

                        if ($fileCerti != null && $fileCnicFront != null && $fileCnicBack != null) {
                            # code...
                            Updateddetail::insert(
                                [

                                    'pwdpinfo_id'       => $pwd,

                                    'field_name'        => $key,

                                    'field_newvalue'    => $val,
                                    'cnicf_attach'      => $fileCnicFront,
                                    'cnicb_attach'      => $fileCnicBack,
                                    'appdata' => '1',
                                    'created_at' => $date,
                                ]

                            );
                        } else {
                            # code...
                            Updateddetail::insert(
                                [

                                    'pwdpinfo_id'       => $pwd,

                                    'field_name'        => $key,

                                    'field_newvalue'    => $val,
                                    'cnicf_attach'      => $fileCnicFront,
                                    'cnicb_attach'      => $fileCnicBack,
                                    'bform_attach'      => $fileBF,
                                    'appdata' => '1',
                                    'created_at' => $date,
                                ]

                            );
                        }
                    }
                } else {
                    if ($data[0]->$key != $val) {
                        if ($key == 'regdate') {
                            $val = Carbon::parse($val)->format('Y-m-d');
                        }
                        if ($key == 'imagecnicf') {
                            $val = $fileCnicFront;
                        }
                        if ($key == 'imagecnicb') {
                            $val = $fileCnicBack;
                        }
                        if ($key == 'certifile') {
                            $val = $fileBF;
                        }
                        Updateddetail::insert(

                            [

                                'pwdpinfo_id'    => $pwd,

                                'field_name'     => $key,

                                'field_newvalue' => $val,

                                'appdata' => '1',
                                'created_at' => $date,

                            ]

                        );
                    }
                }
            }
        }

        return response()->json([

            'success' => 'Sent updation request',

            'status' => 200,

        ], 200);
    }



    public function updateEdu(Request $request)

    {
        $date = date('Y-m-d h:i:s', time());
        $data = DB::select("SELECT pwdpedus.uniname,pwdpedus.degreename, pwdpedus.majorsub, pwdpedus.grade, pwdpedus.passingyear,pwdpfiles.degreefile, pwdpinfos.id as pwdpinfos_id

                from pwdpinfos

                left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id

                left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id

                where user_id = '$request->user_id'");



        $pwd                = $data[0]->pwdpinfos_id;

        $fileEdu            = null;
        // if($request -> has('update_source')){
        //     $beneficiaryInfo = DB::table('hc_verifier')
        //                     ->where('pwdpinfos_id', $request->pwd_id)
        //                     ->value('beneficiary_info');
        //     $cnicDate = DB::table('hc_verifier')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->value('cnic_issuedate');

        //     if (Carbon::parse($cnicDate)->format('m-d-Y') != Carbon::parse($request->cnic_issuedate)->format('m-d-Y')) {
        //         DB::table('hc_verifier')
        //             ->where('pwdpinfos_id', $request->pwd_id)
        //             ->update([
        //                 'cnic_issuedate' => $request->cnic_issuedate,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ]);


        //             if($request -> new_ben != $beneficiaryInfo){

        //                 $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->count();
        //                 if ($AccountCount == 0) {
        //                     $HCAccounts = new HcAccounts();
        //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
        //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
        //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
        //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
        //                     $HCAccounts->relationship = $request->relationship;
        //                     $HCAccounts->gender = $request->gender;
        //                     $HCAccounts->cnic = $request->cnic;
        //                     $HCAccounts->dob = $request -> dob;
        //                     $HCAccounts->address = $request->ppaddress;
        //                     $HCAccounts->district = $basicInfo->district;
        //                     $HCAccounts->tehsil = $basicInfo->tehsil;
        //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
        //                     $HCAccounts->beneficiary_status = $request->new_ben;
        //                     $HCAccounts->directorverification = '0';
        //                     $currentTimestamp = date("Y-m-d H:i:s");
        //                     $HCAccounts->created_at = $currentTimestamp;
        //                     $HCAccounts->updated_at = $currentTimestamp;
        //                     $HCAccounts->save();
        //                 } else {
        //                     $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->first();;
        //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
        //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
        //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
        //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
        //                     $HCAccounts->relationship = $request->relationship;
        //                     $HCAccounts->gender = $request->gender;
        //                     $HCAccounts->cnic = $request->cnic;
        //                     $HCAccounts->dob = $request -> dob;
        //                     $HCAccounts->address = $request->ppaddress;
        //                     $HCAccounts->district = $basicInfo->district;
        //                     $HCAccounts->tehsil = $basicInfo->tehsil;
        //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
        //                     $HCAccounts->beneficiary_status = $request->new_ben;
        //                     $HCAccounts->directorverification = '0';
        //                     $currentTimestamp = date("Y-m-d H:i:s");
        //                     $HCAccounts->created_at = $currentTimestamp;
        //                     $HCAccounts->updated_at = $currentTimestamp;
        //                     $HCAccounts->save();
        //                 }
        //                 DB::table('guardians')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_status' => $request -> new_ben,
        //                     'created_at' => now(),
        //                     'updated_at' => now(),
        //                 ]);
        //                 DB::table('guardians')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_update' => '1',
        //                     'created_at' => now(),
        //                     'updated_at' => now(),
        //                 ]);

        //                 DB::table('hc_verifier')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_info' => $request -> new_ben
        //                 ]);

        //             }

        //     }
        // }
        if ($request->hasFile('degreefile')) {

            $fileD = time() . '_' . $request->file('degreefile')->getClientOriginalName();

            $request->file('degreefile')->storeAs('uploads/temporary', $fileD, 'public');

            $fileEdu = $fileD;
        }

        foreach ($request->all() as $key => $val) {



            if ($key == 'degreefile') {
            } elseif ($key == 'qualification') {

                Updateddetail::insert(

                    [

                        'pwdpinfo_id'       => $pwd,

                        'field_name'        => $key,

                        'field_newvalue'    => $val,

                        'edu_attach'        => $fileEdu,
                        'appdata'           => '1',
                        'created_at' => $date,
                    ]

                );
            } elseif ($key == 'uniname' || $key == 'degreename' || $key == 'majorsub' || $key == 'grade' || $key == 'passingyear') {

                if ($data[0]->$key != $val) {

                    Updateddetail::insert(

                        [

                            'pwdpinfo_id'    => $pwd,

                            'field_name'     => $key,

                            'field_newvalue' => $val,

                            'edu_attach'        => $fileEdu,
                            'appdata' => '1',
                            'created_at' => $date,
                        ]

                    );
                }
            }
        }

        return response()->json([

            'success' => 'Sent educational updation request',

            'status' => 200,

        ], 200);
    }



    public function updateJob(Request $request)

    {
        $date = date('Y-m-d h:i:s', time());
        $data = DB::select("SELECT  pwdpinfos.id as pwdpinfos_id, pwdpjobs.companyname, pwdpjobs.jobtype, pwdpjobs.designation, pwdpjobs.jobfrom, pwdpjobs.jobto, pwdpjob2s.experience, pwdpjob2s.achivements, pwdpjob2s.suitablejob

                from pwdpinfos

                left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id

                left join pwdpjob2s on pwdpinfos.id = pwdpjob2s.pwdpinfos_id

                left join pwdpjobs on pwdpinfos.id = pwdpjobs.pwdpinfos_id

                where pwdpinfos.user_id = '$request->user_id'");

        $pwd                = $data[0]->pwdpinfos_id;

        $fileExp            = null;

        // if($request -> has('update_source')){
        //     $beneficiaryInfo = DB::table('hc_verifier')
        //                     ->where('pwdpinfos_id', $request->pwd_id)
        //                     ->value('beneficiary_info');
        //     $cnicDate = DB::table('hc_verifier')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->value('cnic_issuedate');

        //     if (Carbon::parse($cnicDate)->format('m-d-Y') != Carbon::parse($request->cnic_issuedate)->format('m-d-Y')) {
        //         DB::table('hc_verifier')
        //             ->where('pwdpinfos_id', $request->pwd_id)
        //             ->update([
        //                 'cnic_issuedate' => $request->cnic_issuedate,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ]);


        //             if($request -> new_ben != $beneficiaryInfo){

        //                 $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->count();
        //                 if ($AccountCount == 0) {
        //                     $HCAccounts = new HcAccounts();
        //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
        //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
        //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
        //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
        //                     $HCAccounts->relationship = $request->relationship;
        //                     $HCAccounts->gender = $request->gender;
        //                     $HCAccounts->cnic = $request->cnic;
        //                     $HCAccounts->dob = $request -> dob;
        //                     $HCAccounts->address = $request->ppaddress;
        //                     $HCAccounts->district = $basicInfo->district;
        //                     $HCAccounts->tehsil = $basicInfo->tehsil;
        //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
        //                     $HCAccounts->beneficiary_status = $request->new_ben;
        //                     $HCAccounts->directorverification = '0';
        //                     $currentTimestamp = date("Y-m-d H:i:s");
        //                     $HCAccounts->created_at = $currentTimestamp;
        //                     $HCAccounts->updated_at = $currentTimestamp;
        //                     $HCAccounts->save();
        //                 } else {
        //                     $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->first();;
        //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
        //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
        //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
        //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
        //                     $HCAccounts->relationship = $request->relationship;
        //                     $HCAccounts->gender = $request->gender;
        //                     $HCAccounts->cnic = $request->cnic;
        //                     $HCAccounts->dob = $request -> dob;
        //                     $HCAccounts->address = $request->ppaddress;
        //                     $HCAccounts->district = $basicInfo->district;
        //                     $HCAccounts->tehsil = $basicInfo->tehsil;
        //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
        //                     $HCAccounts->beneficiary_status = $request->new_ben;
        //                     $HCAccounts->directorverification = '0';
        //                     $currentTimestamp = date("Y-m-d H:i:s");
        //                     $HCAccounts->created_at = $currentTimestamp;
        //                     $HCAccounts->updated_at = $currentTimestamp;
        //                     $HCAccounts->save();
        //                 }
        //                 DB::table('guardians')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_status' => $request -> new_ben,
        //                     'created_at' => now(),
        //                     'updated_at' => now(),
        //                 ]);
        //                 DB::table('guardians')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_update' => '1',
        //                     'created_at' => now(),
        //                     'updated_at' => now(),
        //                 ]);

        //                 DB::table('hc_verifier')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_info' => $request -> new_ben
        //                 ]);

        //             }

        //     }
        // }
        if ($request->hasFile('expfile')) {

            $fileE = time() . '_' . $request->file('expfile')->getClientOriginalName();

            $request->file('expfile')->storeAs('uploads/temporary', $fileE, 'public');

            $fileExp = $fileE;
        }

        foreach ($request->all() as $key => $val) {



            if ($key == 'expfile') {
            } elseif ($key == 'companyname' || $key == 'jobtype' || $key == 'majorsub' || $key == 'designation' || $key == 'jobfrom' || $key == 'jobto' || $key == 'experience' || $key == 'achivements' || $key == 'suitablejob') {

                if ($data[0]->$key != $val) {

                    Updateddetail::insert(

                        [

                            'pwdpinfo_id'    => $pwd,

                            'field_name'     => $key,

                            'field_newvalue' => $val,
                            'exp_attach'        => $fileExp,
                            'appdata' => '1',
                            'created_at' => $date,
                        ]

                    );
                }
            }
        }

        return response()->json([

            'success' => 'Request sent for Experience updation',

            'status' => 200,

        ], 200);
    }

    public function productshipment($cn)

    {



        $client = new \GuzzleHttp\Client();

        $response = $client->request('GET', 'https://api.tcscourier.com/production/track/v1/shipments/detail?consignmentNo=' . $cn,  [



            'headers' => [

                'Accept' => 'application/json',

                'Content-Type' => 'application/json',

                'X-IBM-Client-Id' => '33b3ef31-8474-45d8-aa0f-afed317ef8b8',

            ],

        ]);



        $cnn = json_decode($response->getBody());



        if ($cnn != null) {



            return response()->json([



                'success' => 'Getting shipment',



                'status' => 200,



                'shipment' => $cnn,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }

    public function updateMed(Request $request)

    {


        $date = date('Y-m-d h:i:s', time());
        $data = DB::select("SELECT  pwdpinfos.id as pwdpinfos_id, docforms.typeofd, docforms.causeofd, docforms.natureofd, assessmentreports.regnum, assessmentreports.fittowork

                from pwdpinfos

                left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id

                left join docforms on pwdpinfos.id = docforms.pwdpinfos_id

                left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id

                where pwdpinfos.user_id = '$request->user_id'");



        $pwd                = $data[0]->pwdpinfos_id;

        $fileMed            = null;

        // if($request -> has('update_source')){
        //     $beneficiaryInfo = DB::table('hc_verifier')
        //                     ->where('pwdpinfos_id', $request->pwd_id)
        //                     ->value('beneficiary_info');
        //     $cnicDate = DB::table('hc_verifier')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->value('cnic_issuedate');

        //     if (Carbon::parse($cnicDate)->format('m-d-Y') != Carbon::parse($request->cnic_issuedate)->format('m-d-Y')) {
        //         DB::table('hc_verifier')
        //             ->where('pwdpinfos_id', $request->pwd_id)
        //             ->update([
        //                 'cnic_issuedate' => $request->cnic_issuedate,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ]);


        //             if($request -> new_ben != $beneficiaryInfo){

        //                 $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->count();
        //                 if ($AccountCount == 0) {
        //                     $HCAccounts = new HcAccounts();
        //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
        //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
        //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
        //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
        //                     $HCAccounts->relationship = $request->relationship;
        //                     $HCAccounts->gender = $request->gender;
        //                     $HCAccounts->cnic = $request->cnic;
        //                     $HCAccounts->dob = $request -> dob;
        //                     $HCAccounts->address = $request->ppaddress;
        //                     $HCAccounts->district = $basicInfo->district;
        //                     $HCAccounts->tehsil = $basicInfo->tehsil;
        //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
        //                     $HCAccounts->beneficiary_status = $request->new_ben;
        //                     $HCAccounts->directorverification = '0';
        //                     $currentTimestamp = date("Y-m-d H:i:s");
        //                     $HCAccounts->created_at = $currentTimestamp;
        //                     $HCAccounts->updated_at = $currentTimestamp;
        //                     $HCAccounts->save();
        //                 } else {
        //                     $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->first();;
        //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
        //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];
        //                     $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
        //                     $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
        //                     $HCAccounts->relationship = $basicInfo->relationship;
        //                     $HCAccounts->gender = $basicInfo->gender;
        //                     $HCAccounts->cnic = $basicInfo->cnic;
        //                     $HCAccounts->dob = $basicInfo->dob;
        //                     $HCAccounts->address = $basicInfo->ppaddress;
        //                     $HCAccounts->district = $basicInfo->district;
        //                     $HCAccounts->tehsil = $basicInfo->tehsil;
        //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
        //                     $HCAccounts->beneficiary_status = $request->new_ben;
        //                     $HCAccounts->directorverification = '0';
        //                     $currentTimestamp = date("Y-m-d H:i:s");
        //                     $HCAccounts->created_at = $currentTimestamp;
        //                     $HCAccounts->updated_at = $currentTimestamp;
        //                     $HCAccounts->save();
        //                 }
        //                 DB::table('guardians')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_status' => $request -> new_ben,
        //                     'created_at' => now(),
        //                     'updated_at' => now(),
        //                 ]);
        //                 DB::table('guardians')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_update' => '1',
        //                     'created_at' => now(),
        //                     'updated_at' => now(),
        //                 ]);
        //                 DB::table('hc_verifier')
        //                 ->where('pwdpinfos_id', $request->pwd_id)
        //                 ->update([
        //                     'beneficiary_info' => $request -> new_ben
        //                 ]);


        //             }

        //     }
        // }
        if ($request->hasFile('med_attach')) {

            $fileM = time() . '_' . $request->file('med_attach')->getClientOriginalName();

            $request->file('med_attach')->storeAs('uploads/temporary', $fileM, 'public');

            $fileMed = $fileM;
        }

        foreach ($request->all() as $key => $val) {



            if ($key == 'med_attach') {
            } elseif ($key == 'typeofd' || $key == 'causeofd' || $key == 'natureofd' || $key == 'regnum' || $key == 'fittowork') {



                if ($data[0]->$key != $val) {

                    Updateddetail::insert(

                        [

                            'pwdpinfo_id'    => $pwd,

                            'field_name'     => $key,

                            'field_newvalue' => $val,
                            'med_attach'        => $fileMed,
                            'appdata' => '1',

                            'created_at' => $date,
                        ]

                    );
                }
            }
        }

        return response()->json([

            'success' => 'Request sent for Medical updation',

            'status' => 200,

        ], 200);
    }
    public function getuserdataforenablecheck($id)

    {







        $user_id = DB::SELECT("SELECT id,user_id from
pwdpinfos where id = $id")[0]->user_id;







        $data = DB::select("SELECT * FROM
users where id = $user_id ");




        if (count($data) > 0) {




            return response()->json([




                'success' => 'Getting data by pwdpinfos',




                'status' => 200,




                'pwdinfo' => $data,




            ], 200);
        }




        return response()->json([




            'error' => 'Unauthorize access',




            'status' => 401,




        ], 401);
    }
    public function getenabledata($id)



    {



        $pcrdp = DB::select("SELECT regnum,pwdpinfos_id  from assessmentreports where pwdpinfos_id = '$id' and regn is not null

        ");



        if (count($pcrdp) > 0) {



            return response()->json([



                'success' => 'Getting pcrdp data by pwdpinfos_id',



                'status' => 200,



                'enable_pwd' => $pcrdp,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }



    public function getuserdata($id)

    {



        $data = DB::select("SELECT * FROM users where id = $id");



        if (count($data) > 0) {



            return response()->json([



                'success' => 'Getting data by pwdpinfos',



                'status' => 200,



                'pwdinfo' => $data,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }



    public function getpwdpinfosdata($id)

    {



        $data = Pwdpinfo::where('id', $id)->get();



        if (count($data) > 0) {



            return response()->json([



                'success' => 'Getting data by pwdpinfos',



                'status' => 200,



                'pwdinfo' => $data,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }



    public function typeofddata()

    {



        $typeofds = Type::get();



        if (count($typeofds) > 0) {



            return response()->json([



                'success' => 'Getting Types of Disability',



                'status' => 200,



                'pwdinfo' => $typeofds,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }



    public function enabledistrict()

    {



        $district = Bdistrict::get();



        if (count($district) > 0) {



            return response()->json([



                'success' => 'Getting Types of Disability',



                'status' => 200,



                'pwdinfo' => $district,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }



    public function uploadcerti($regdt, $regd, $regb, $regn)

    {
        if (str_contains($regn, '+')) {
            $regn = str_replace("+", "/", $regn);;
        } else {
            $regn = $regn;
        }
        $regdi = str_replace('-', '/', $regd);



        $regnum = 'PCRDP' . '/' . $regdt . '/' . $regdi . '/' . $regb . '-PB-' . $regn;





        $certificate = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id

        left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id



         where assessmentreports.regnum = '$regnum'

          ");



        if (count($certificate) > 0) {



            return response()->json([



                'success' => 'Getting Types of Disability',



                'status' => 200,



                'pwdinfo' => $certificate,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }



    public function getpwdpinfid($regdt, $regd, $regb, $regn)

    {

        if (str_contains($regn, '+')) {
            $regn = str_replace("+", "/", $regn);;
        } else {
            $regn = $regn;
        }
        $regdi = str_replace('-', '/', $regd);

        $regnum = 'PCRDP' . '/' . $regdt . '/' . $regdi . '/' . $regb . '-PB-' . $regn;



        $pwdid = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$regnum'");



        if (count($pwdid) > 0) {



            return response()->json([



                'success' => 'Getting pwdpinfos ID',



                'status' => 200,



                'pwdinfo' => $pwdid,



            ], 200);
        }



        return response()->json([



            'error' => 'Unauthorize access',



            'status' => 401,



        ], 401);
    }

    // public function updateBasicInfo(Request $request)
    // {
    //     $userData = $request->input();
    //     $data = DB::select("SELECT  pwdpinfos.id as pwdpinfos_id from pwdpinfos where user_id = '$request->user_id'");
    //     $pwd  = $data[0]->pwdpinfos_id;
    //     $Pwdpinfo = Pwdpinfo::find($pwd);
    //     $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$data[0]->pwdpinfos_id]);
    //     $countReg = DB::table('hcbop_registrations')
    //                         ->where('pwdpinfos_id', $data[0]->pwdpinfos_id)
    //                         ->count();
    //     $n = NULL;
    //     $User = User::find($request->user_id);
    //     if ($request->hasFile('image')) {
    //         $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
    //         $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');
    //         $userData['image'] = $fileName;
    //         $Pwdpinfo->image  = $userData['image'];
    //         $Pwdpinfo->appdata  = '1';
    //         $Pwdpinfo->save();
    //         $User->appimage = '1';
    //         $User->save();
    //     }
    //     if ($userData['ppaddress'] != NULL) {
    //         $Pwdpinfo->ppaddress  = $userData['ppaddress'];
    //         $Pwdpinfo->appdata  = '1';
    //         $Pwdpinfo->save();

    //         $User->apptaddress = '1';
    //         $User->save();
    //         if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
    //             if($Accounts[0]->bvs_status != '4'){
    //                 HcAccounts::updateOrCreate(
    //                     ['pwdpinfos_id' => $data[0]->pwdpinfos_id],
    //                     [
    //                         'address' => $userData['ppaddress'],
    //                     ]
    //                 );
    //             }

    //         }
    //     }
    //     if ($userData['phone'] != NULL) {
    //         $securityKey    = config('services.messagepitb.securityKey');
    //         $dataNumber     = $userData['phone'];
    //         $n = rand(10000, 99999);
    //         $hashKey =  $request->hash;
    //         // saving OTP in User
    //         $User = User::find($request->user_id);
    //         $User->otp = $n;
    //         $User->save();
    //         //
    //         $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $n . '  ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں۔
    //         ' . $hashKey . '';
    //         $model  = array(
    //             'phone_no'  => $dataNumber,
    //             'sms_text'  => $smsText,
    //             'sec_key' => $securityKey,
    //             'sms_language'  => 'urdu'
    //         );
    //         $post_string    = http_build_query($model);
    //         $url    = config('services.messagepitb.url');
    //         $ch     = curl_init(); // or die("Cannot init");
    //         curl_setopt($ch, CURLOPT_URL, $url);
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    //         curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
    //         curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
    //         $curl_response = curl_exec($ch);
    //         $gr = $curl_response;
    //         $res_txt = json_decode($gr);
    //     }

    //     // if($request -> has('update_source')){
    //     //     $beneficiaryInfo = DB::table('hc_verifier')
    //     //                     ->where('pwdpinfos_id', $request->pwd_id)
    //     //                     ->value('beneficiary_info');
    //     //     $cnicDate = DB::table('hc_verifier')
    //     //                 ->where('pwdpinfos_id', $request->pwd_id)
    //     //                 ->value('cnic_issuedate');

    //     //     if (Carbon::parse($cnicDate)->format('m-d-Y') != Carbon::parse($request->cnic_issuedate)->format('m-d-Y')) {
    //     //         DB::table('hc_verifier')
    //     //             ->where('pwdpinfos_id', $request->pwd_id)
    //     //             ->update([
    //     //                 'cnic_issuedate' => $request->cnic_issuedate,
    //     //                 'created_at' => now(),
    //     //                 'updated_at' => now(),
    //     //             ]);


    //     //             if($request -> new_ben != $beneficiaryInfo){

    //     //                 $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->count();
    //     //                 if ($AccountCount == 0) {
    //     //                     $HCAccounts = new HcAccounts();
    //     //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
    //     //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
    //     //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
    //     //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
    //     //                     $HCAccounts->relationship = $request->relationship;
    //     //                     $HCAccounts->gender = $request->gender;
    //     //                     $HCAccounts->cnic = $request->cnic;
    //     //                     $HCAccounts->dob = $request -> dob;
    //     //                     $HCAccounts->address = $request->ppaddress;
    //     //                     $HCAccounts->district = $basicInfo->district;
    //     //                     $HCAccounts->tehsil = $basicInfo->tehsil;
    //     //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
    //     //                     $HCAccounts->beneficiary_status = $request->new_ben;
    //     //                     $HCAccounts->directorverification = '0';
    //     //                     $currentTimestamp = date("Y-m-d H:i:s");
    //     //                     $HCAccounts->created_at = $currentTimestamp;
    //     //                     $HCAccounts->updated_at = $currentTimestamp;
    //     //                     $HCAccounts->save();
    //     //                 } else {
    //     //                     $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->first();;
    //     //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
    //     //                      $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
    //     //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
    //     //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
    //     //                     $HCAccounts->relationship = $request->relationship;
    //     //                     $HCAccounts->gender = $request->gender;
    //     //                     $HCAccounts->cnic = $request->cnic;
    //     //                     $HCAccounts->dob = $request -> dob;
    //     //                     $HCAccounts->address = $request->ppaddress;
    //     //                     $HCAccounts->district = $basicInfo->district;
    //     //                     $HCAccounts->tehsil = $basicInfo->tehsil;
    //     //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
    //     //                     $HCAccounts->beneficiary_status = $request->new_ben;
    //     //                     $HCAccounts->directorverification = '0';
    //     //                     $currentTimestamp = date("Y-m-d H:i:s");
    //     //                     $HCAccounts->created_at = $currentTimestamp;
    //     //                     $HCAccounts->updated_at = $currentTimestamp;
    //     //                     $HCAccounts->save();
    //     //                 }
    //     //                 DB::table('guardians')
    //     //                 ->where('pwdpinfos_id', $request->pwd_id)
    //     //                 ->update([
    //     //                     'beneficiary_status' => $request -> new_ben,
    //     //                     'created_at' => now(),
    //     //                     'updated_at' => now(),
    //     //                 ]);
    //     //                 DB::table('guardians')
    //     //                 ->where('pwdpinfos_id', $request->pwd_id)
    //     //                 ->update([
    //     //                     'beneficiary_update' => '1',
    //     //                     'created_at' => now(),
    //     //                     'updated_at' => now(),
    //     //                 ]);

    //     //                 DB::table('hc_verifier')
    //     //                 ->where('pwdpinfos_id', $request->pwd_id)
    //     //                 ->update([
    //     //                     'beneficiary_info' => $request -> new_ben
    //     //                 ]);

    //     //             }

    //     //     }
    //     // }


    //     return response()->json([
    //         'success' => 'Update Basic Information updation request',
    //         'status' => 200,
    //         'OTP' => $n,
    //         'user' => $User,
    //         'pwdpinfo' => $Pwdpinfo,
    //     ], 200);
    // }

    public function updateBasicInfo(Request $request)
    {
        $userData = $request->input();
        $data = DB::select("SELECT pwdpinfos.id as pwdpinfos_id FROM pwdpinfos WHERE user_id = '$request->user_id'");
        $pwd = $data[0]->pwdpinfos_id;
        $Pwdpinfo = Pwdpinfo::find($pwd);
        $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$data[0]->pwdpinfos_id]);
        $countReg = DB::table('hcbop_registrations')
            ->where('pwdpinfos_id', $data[0]->pwdpinfos_id)
            ->count();
        $n = NULL;
        $User = User::find($request->user_id);

        if ($request->hasFile('image')) {
            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');
            $userData['image'] = $fileName;
            $Pwdpinfo->image = $userData['image'];
            $Pwdpinfo->appdata = '1';
            $Pwdpinfo->save();
            $User->appimage = '1';
            $User->save();
        }

        if ($userData['ppaddress'] != NULL) {
            $Pwdpinfo->ppaddress = $userData['ppaddress'];
            $Pwdpinfo->appdata = '1';
            $Pwdpinfo->save();
            $User->apptaddress = '1';
            $User->save();
            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                if ($Accounts[0]->bvs_status != '4') {
                    HcAccounts::updateOrCreate(
                        ['pwdpinfos_id' => $data[0]->pwdpinfos_id],
                        [
                            'address' => $userData['ppaddress'],
                        ]
                    );
                }
            }
        }

        if ($userData['phone'] != NULL) {
            $securityKey = config('services.messagepitb.securityKey');
            $dataNumber = $userData['phone'];
            $n = rand(10000, 99999);
            $hashKey = $request->hash;
            // Saving OTP in User
            $User = User::find($request->user_id);
            $User->otp = $n;
            $User->save();
            //
            $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $n . '  ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں۔ ' . $hashKey . '';

            // Insert SMS log with 'pending' status
            $createdAt = now();
            DB::table('sms_logs')->insert([
                'phone_no' => $dataNumber,
                'message' => $smsText,
                'status' => 'pending',
                'error' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $model = [
                'phone_no' => $dataNumber,
                'sms_text' => $smsText,
                'sec_key' => $securityKey,
                'sms_language' => 'urdu'
            ];

            $post_string = http_build_query($model);
            $url = config('services.messagepitb.url');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

            $curl_response = curl_exec($ch);

            // Identify the record to update
            $recordIdentifier = [
                'phone_no' => $dataNumber,
                'created_at' => $createdAt,
            ];

            if ($curl_response === false) {
                // Handle cURL error
                $error = curl_error($ch);
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'failed',
                    'error' => $error,
                    'updated_at' => now(),
                ]);
            } else {
                // Decode the response
                $res_txt = json_decode($curl_response, true);
                if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'sent',
                        'error' => null,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $res_txt['message'] ?? 'Unknown error',
                        'updated_at' => now(),
                    ]);
                }
            }

            curl_close($ch);
        }

        return response()->json([
            'success' => 'Update Basic Information updation request',
            'status' => 200,
            'OTP' => $n,
            'user' => $User,
            'pwdpinfo' => $Pwdpinfo,
        ], 200);
    }

    public function generateOTPForGuardian(Request $request)
    {
        if ($request['phone'] != NULL) {
            $securityKey = config('services.messagepitb.securityKey');
            $dataNumber = $request['phone'];
            $n = rand(10000, 99999);
            $hashKey = $request->hash;
            $guardian = null;
            $guardianCount = Guardian::where('pwdpinfos_id', $request['pwd_id'])->count();
            if ($guardianCount == 0) {
                $guardian = new Guardian();
                $guardian->pwdpinfos_id         = $request->pwd_id;
                $guardian->guardian_otp         = $n;
                $guardian->phoneno              = $request->phone;
                $guardian->created_at           = now();
                $guardian->updated_at           = now();
                $guardian->save();
            }
            else{
                $guardian = Guardian::where('pwdpinfos_id', $request['pwd_id'])->first();
                $guardian -> pwdpinfos_id      = $request->pwd_id;
                $guardian -> guardian_otp         = $n;
                $guardian -> phoneno              = $request->phone;
                $guardian -> updated_at           = now();
                $guardian->save();
            }
           

            $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $n . '  ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں۔ ' . $hashKey . '';

            $createdAt = now();
            DB::table('sms_logs')->insert([
                'phone_no' => $dataNumber,
                'message' => $smsText,
                'status' => 'pending',
                'error' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $model = [
                'phone_no' => $dataNumber,
                'sms_text' => $smsText,
                'sec_key' => $securityKey,
                'sms_language' => 'urdu'
            ];

            $post_string = http_build_query($model);
            $url = config('services.messagepitb.url');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

            $curl_response = curl_exec($ch);
            $recordIdentifier = [
                'phone_no' => $dataNumber,
                'created_at' => $createdAt,
            ];

            if ($curl_response === false) {
                $error = curl_error($ch);
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'failed',
                    'error' => $error,
                    'updated_at' => now(),
                ]);
            } else {
                $res_txt = json_decode($curl_response, true);
                if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'sent',
                        'error' => null,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $res_txt['message'] ?? 'Unknown error',
                        'updated_at' => now(),
                    ]);
                }
            }

            curl_close($ch);
            return response()->json([
            'success' => 'OTP sent successfully!',
            'status' => 200,
            'OTP' => $n,
            'pwdpinfos_id' => $request['pwd_id'],
            'guardian' => $guardian,
        ], 200);
        }
        else{
            return response()->json([
                'error' => 'Phone number is required',
                'status' => 400,
            ], 400);
        }

        
    }
    public function verifyOtp(Request $request)
    {
        $id              = $request->user_id;
        $code            = $request->code;
        $userCheckDetail = User::where('id', $id)->first();
        $pwdCheckDetail  = Pwdpinfo::where('user_id', $id)->first();
        $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$pwdCheckDetail->id]);
        $countReg = DB::table('hcbop_registrations')
            ->where('pwdpinfos_id', $pwdCheckDetail->id)
            ->count();
        if ($userCheckDetail->otp == $code) {
            $UserDetail     = User::where(['id' => $id])->update([
                'otpVerified' => 1,
                'phoneno' => $request->phone,
                'appphone' => 1,
            ]);
            $pwdDetail     = Pwdpinfo::where(['id' => $pwdCheckDetail->id])->update([
                'phone' => $request->phone,
                'appdata'  => 1,
            ]);
            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                if ($Accounts[0]->bvs_status != '4') {
                    HcAccounts::updateOrCreate(
                        ['pwdpinfos_id' => $pwdCheckDetail->id],
                        [
                            'phone' => $request->phone,
                        ]
                    );
                }
            }
            $userCheckDetail = User::where('id', $id)->first();
            $pwdCheckDetail  = Pwdpinfo::where('user_id', $id)->first();
            // if($request -> has('update_source')){
            //     $beneficiaryInfo = DB::table('hc_verifier')
            //                     ->where('pwdpinfos_id', $request->pwd_id)
            //                     ->value('beneficiary_info');
            //     $cnicDate = DB::table('hc_verifier')
            //                 ->where('pwdpinfos_id', $request->pwd_id)
            //                 ->value('cnic_issuedate');

            //     if (Carbon::parse($cnicDate)->format('m-d-Y') != Carbon::parse($request->cnic_issuedate)->format('m-d-Y')) {
            //         DB::table('hc_verifier')
            //             ->where('pwdpinfos_id', $request->pwd_id)
            //             ->update([
            //                 'cnic_issuedate' => $request->cnic_issuedate,
            //                 'created_at' => now(),
            //                 'updated_at' => now(),
            //             ]);


            //             if($request -> new_ben != $beneficiaryInfo){

            //                 $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->count();
            //                 if ($AccountCount == 0) {
            //                     $HCAccounts = new HcAccounts();
            //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
            //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
            //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
            //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
            //                     $HCAccounts->relationship = $request->relationship;
            //                     $HCAccounts->gender = $request->gender;
            //                     $HCAccounts->cnic = $request->cnic;
            //                     $HCAccounts->dob = $request->dob;
            //                     $HCAccounts->address = $request->ppaddress;
            //                     $HCAccounts->district = $basicInfo->district;
            //                     $HCAccounts->tehsil = $basicInfo->tehsil;
            //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
            //                     $HCAccounts->beneficiary_status = $request->new_ben;
            //                     $HCAccounts->directorverification = '0';
            //                     $currentTimestamp = date("Y-m-d H:i:s");
            //                     $HCAccounts->created_at = $currentTimestamp;
            //                     $HCAccounts->updated_at = $currentTimestamp;
            //                     $HCAccounts->save();
            //                 } else {
            //                     $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->first();;
            //                     $HCAccounts->pwdpinfos_id = $request['pwd_id'];
            //                     $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwd_id'")[0];
            //                     $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
            //                     $HCAccounts->father_spouse_name = $request->father_spouse_name;
            //                     $HCAccounts->relationship = $request->relationship;
            //                     $HCAccounts->gender = $request->gender;
            //                     $HCAccounts->cnic = $request->cnic;
            //                     $HCAccounts->dob = $request->dob;
            //                     $HCAccounts->address = $request->ppaddress;
            //                     $HCAccounts->district = $basicInfo->district;
            //                     $HCAccounts->tehsil = $basicInfo->tehsil;
            //                     $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
            //                     $HCAccounts->beneficiary_status = $request->new_ben;
            //                     $HCAccounts->directorverification = '0';
            //                     $currentTimestamp = date("Y-m-d H:i:s");
            //                     $HCAccounts->created_at = $currentTimestamp;
            //                     $HCAccounts->updated_at = $currentTimestamp;
            //                     $HCAccounts->save();
            //                 }
            //                 DB::table('guardians')
            //                 ->where('pwdpinfos_id', $request->pwd_id)
            //                 ->update([
            //                     'beneficiary_status' => $request -> new_ben,
            //                     'created_at' => now(),
            //                     'updated_at' => now(),
            //                 ]);

            //                 DB::table('guardians')
            //                 ->where('pwdpinfos_id', $request->pwd_id)
            //                 ->update([
            //                     'beneficiary_update' => '1',
            //                     'created_at' => now(),
            //                     'updated_at' => now(),
            //                 ]);
            //                 DB::table('hc_verifier')
            //                 ->where('pwdpinfos_id', $request->pwd_id)
            //                 ->update([
            //                     'beneficiary_info' => $request -> new_ben
            //                 ]);


            //             }

            //     }
            // }
            return response()->json([
                'success' => 'User Phone Number Verified Successfully!',
                'status' => 200,
                'user' => $userCheckDetail,
                'pwdpinfo' => $pwdCheckDetail
            ]);
        } else {
            return response()->json([
                'error' => 'Incorrect OTP Code!',
                'status' => 403,
                'user' => $userCheckDetail,
                'pwdpinfo' => $pwdCheckDetail
            ]);
        }
    }

    // public function resentOtp(Request $request)
    // {
    //     $userData = $request->input();
    //     $data = DB::select("SELECT  pwdpinfos.id as pwdpinfos_id from pwdpinfos where user_id = '$request->user_id'");
    //     $pwd  = $data[0]->pwdpinfos_id;
    //     $Pwdpinfo = Pwdpinfo::find($pwd);
    //     $n = NULL;
    //     $User = User::find($request->user_id);
    //     if ($userData['phone'] != NULL) {

    //         $securityKey    = config('services.messagepitb.securityKey');
    //         $dataNumber     = $userData['phone'];
    //         $n = rand(10000, 99999);
    //         $hashKey = $request->hash;
    //         // saving OTP in User
    //         $User = User::find($request->user_id);
    //         $User->otp = $n;
    //         $User->save();
    //         //
    //         $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $n . '   ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں۔
    //         ' . $hashKey . '';
    //         $model  = array(
    //             'phone_no'  => $dataNumber,
    //             'sms_text'  => $smsText,
    //             'sec_key' => $securityKey,
    //             'sms_language'  => 'urdu'
    //         );
    //         $post_string    = http_build_query($model);
    //         $url    = config('services.messagepitb.url');
    //         $ch     = curl_init(); // or die("Cannot init");
    //         curl_setopt($ch, CURLOPT_URL, $url);
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    //         curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
    //         curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
    //         $curl_response = curl_exec($ch);
    //         $gr = $curl_response;
    //         $res_txt = json_decode($gr);
    //     }
    //     return response()->json([
    //         'success' => 'Update Basic Information updation request',
    //         'status' => 200,
    //         'OTP' => $n,
    //         'user' => $User,
    //         'pwdpinfo' => $Pwdpinfo,
    //     ], 200);
    // }


    public function resentOtp(Request $request)
    {
        $userData = $request->input();
        $data = DB::select("SELECT pwdpinfos.id as pwdpinfos_id FROM pwdpinfos WHERE user_id = '$request->user_id'");
        $pwd = $data[0]->pwdpinfos_id;
        $Pwdpinfo = Pwdpinfo::find($pwd);
        $n = NULL;
        $User = User::find($request->user_id);

        if ($userData['phone'] != NULL) {
            $securityKey = config('services.messagepitb.securityKey');
            $dataNumber = $userData['phone'];
            $n = rand(10000, 99999);
            $hashKey = $request->hash;
            // Saving OTP in User
            $User = User::find($request->user_id);
            $User->otp = $n;
            $User->save();
            //
            $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $n . '   ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں۔ ' . $hashKey . '';

            // Insert SMS log with 'pending' status
            $createdAt = now();
            DB::table('sms_logs')->insert([
                'phone_no' => $dataNumber,
                'message' => $smsText,
                'status' => 'pending',
                'error' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $model = [
                'phone_no' => $dataNumber,
                'sms_text' => $smsText,
                'sec_key' => $securityKey,
                'sms_language' => 'urdu'
            ];

            $post_string = http_build_query($model);
            $url = config('services.messagepitb.url');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

            $curl_response = curl_exec($ch);

            // Identify the record to update
            $recordIdentifier = [
                'phone_no' => $dataNumber,
                'created_at' => $createdAt,
            ];

            if ($curl_response === false) {
                // Handle cURL error
                $error = curl_error($ch);
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'failed',
                    'error' => $error,
                    'updated_at' => now(),
                ]);
            } else {
                // Decode the response
                $res_txt = json_decode($curl_response, true);
                if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'sent',
                        'error' => null,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $res_txt['message'] ?? 'Unknown error',
                        'updated_at' => now(),
                    ]);
                }
            }

            curl_close($ch);
        }

        return response()->json([
            'success' => 'Update Basic Information updation request',
            'status' => 200,
            'OTP' => $n,
            'user' => $User,
            'pwdpinfo' => $Pwdpinfo,
        ], 200);
    }


    // public function GetOtp(Request $request)
    // {
    //     $new = DB::table('otpverfies')->where('id', 1)->update([
    //         'otp' => rand(10000, 99999),
    //     ]);
    //     $code = DB::table('otpverfies')->select('otp', 'status')->first();
    //     $securityKey    = config('services.messagepitb.securityKey');
    //     $dataNumber     = $request->phone;
    //     $codeOtp = $code->otp;
    //     $hashKey = $request->hash;
    //     $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $codeOtp . '   ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں
    //     ' . $hashKey . '';
    //     $model  = array(
    //         'phone_no'  => $dataNumber,
    //         'sms_text'  => $smsText,
    //         'sec_key' => $securityKey,
    //         'sms_language'  => 'urdu'
    //     );
    //     $post_string    = http_build_query($model);
    //     $url    = config('services.messagepitb.url');
    //     $ch     = curl_init(); // or die("Cannot init");
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //     curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
    //     $curl_response = curl_exec($ch);
    //     $gr = $curl_response;
    //     $res_txt = json_decode($gr);

    //     return response()->json([
    //         'success' => 'Get OTP',
    //         'status' => 200,
    //         'otp' => $codeOtp,
    //         'res_txt' => $res_txt,
    //     ], 200);
    // }

    public function GetOtp(Request $request)
    {
        $new = DB::table('otpverfies')->where('id', 1)->update([
            'otp' => rand(10000, 99999),
        ]);
        $code = DB::table('otpverfies')->select('otp', 'status')->first();
        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $request->phone;
        $codeOtp = $code->otp;
        $hashKey = $request->hash;
        $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $codeOtp . '   ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں ' . $hashKey . '';

        // Insert SMS log with 'pending' status
        $createdAt = now();
        DB::table('sms_logs')->insert([
            'phone_no' => $dataNumber,
            'message' => $smsText,
            'status' => 'pending',
            'error' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $model = [
            'phone_no' => $dataNumber,
            'sms_text' => $smsText,
            'sec_key' => $securityKey,
            'sms_language' => 'urdu'
        ];

        $post_string = http_build_query($model);
        $url = config('services.messagepitb.url');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

        $curl_response = curl_exec($ch);

        // Identify the record to update
        $recordIdentifier = [
            'phone_no' => $dataNumber,
            'created_at' => $createdAt,
        ];

        if ($curl_response === false) {
            // Handle cURL error
            $error = curl_error($ch);
            DB::table('sms_logs')->where($recordIdentifier)->update([
                'status' => 'failed',
                'error' => $error,
                'updated_at' => now(),
            ]);
        } else {
            // Decode the response
            $res_txt = json_decode($curl_response, true);
            if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'sent',
                    'error' => null,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'failed',
                    'error' => $res_txt['message'] ?? 'Unknown error',
                    'updated_at' => now(),
                ]);
            }
        }

        curl_close($ch);

        return response()->json([
            'success' => 'Get OTP',
            'status' => 200,
            'otp' => $codeOtp,
            'res_txt' => $res_txt,
        ], 200);
    }



    public function verifyRegisterOtp(Request $request)
    {
        $code            = $request->otp;
        $otpCheck = DB::table('otpverfies')->where('id', '1')->first();
        if ($otpCheck->otp == $code) {
            return response()->json([
                'success' => 'Correct OTP Code!',
                'status' => 200,
                'code' => $code,
            ]);
        } else {
            return response()->json([
                'error' => 'Incorrect OTP Code!',
                'status' => 403,
                'code' => $code,
            ]);
        }
    }
    public function enableapipwdregshow($id)
    {

        $pwdpinfos = Pwdpinfo::where('id', $id)->get();

        $pwdpedus = Pwdpedu::where('pwdpinfos_id', $id)->get();
        $docform = Docform::where('pwdpinfos_id', $id)->get();
        $pwdpjobs = Pwdpjob::where('pwdpinfos_id', $id)->get();
        $pwdpjob2s = Pwdpjob2::where('pwdpinfos_id', $id)->get();
        $pwdpfiles = Pwdpfile::where('pwdpinfos_id', $id)->get();


        return response()->json(
            [
                'success' => 'PWDs data',
                'PWD basic info' => $pwdpinfos,
                'PWD types info' => $docform,
                'PWD experience1' => $pwdpjobs,
                'PWD experience2' => $pwdpjob2s,
                'PWD education' => $pwdpedus,
                'PWD File' => $pwdpfiles,

            ],
            200
        );
    }

    public function getVehicles()
    {
        $vehicles = DB::select("select vehicles.id, vehicles.name, vehicles.type, vehicles.document from vehicles ");
        return response()->json(
            [
                'vehicles' => $vehicles,
                'status' => 200
            ],
            200
        );
    }
}
