<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;

use Auth;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB;

use App\Models\Pwdpinfo;

use App\Models\Pwdpedu;

use App\Models\Pwdpjob;

use App\Models\Pwdpjob2;

use App\Models\Pwdpfile;

use App\Models\Assessmentreport;

use App\Models\drtcfamily;

use App\Models\Degreename;

use App\Models\Uniname;

use App\Models\Majorsub;

use App\Models\Grade;

use App\Models\Typeofd;

use App\Models\Districtofd;

use App\Models\Causeofd;

use App\Models\User;

use App\Models\Mso_type;

use App\Models\formdrtc;

use Illuminate\Http\Request;



class ApidrtcController extends Controller

{

     // post API function

    //  public function apiformdrtc(Request $request, Assessmentreport $assessmentreports, Pwdpinfo $pwdpinfos)

    //  {





    //     $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;

    //     // return response()->json(['success'=>'Application Added successfully',

    //     // 'DRTC Application'=> $datanum,

    //     // ]

    //     //  , 201);

    //     $securityKey    = config('services.messagepitb.securityKey');



    //     $dataNumber     = $datanum;







    //     // $smsText        = 'آپ کی اپوائنٹمنٹ نیچے دی گئ تاریخ پر بُک ہو چکی ہے، میڈیکل معائنے کے لیے اپنے متعلقہ ہسپتال میں تشریف لے جائیں۔ '.$request['ddate'].'';

    // $smsText = ' آپ کی درخواست جمع ہو چکی ہے جس کو آپ اس لِنک http://https://dpmis.punjab.gov.pk/statusپر ٹریک کر سکتے ہیں۔';



    // // Your Account SID and Auth Token from twilio.com/console

    //     $model  = array(

    //         'phone_no'  => $dataNumber,

    //         'sms_text'  => $smsText,

    //         'sec_key' => $securityKey,

    //         'sms_language'  =>'urdu'

    //     );





    //     $post_string    = http_build_query($model);



    //     $url    = config('services.messagepitb.url');



    //     $ch     = curl_init();// or die("Cannot init");

    //     curl_setopt($ch, CURLOPT_URL, $url);

    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    //     curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");

    //     curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);

    //     curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: '.strlen($post_string)) );



    //     $curl_response= curl_exec($ch);

    //     $gr =$curl_response;

    //     $res_txt = json_decode($gr);

    //      if($request->isMethod('post'))

    //      {





    //          $rules = [

    //             'aid' => '',

    //             'dname' => '',

    //             'dfile' => '',

    //             'tehsil_id' => '',

    //             // 'name' => '',

    //             'district' => '',

    //             'accountn' => '',

    //             'accounthn' => '',

    //             'accountr' => '',

    //             'dincome' => '',

    //             'residence' => '',

    //                  'gc' => '',

    //                  'gcp' => '',

    //                  'appdate' => '',

    //             'afile' => '',

    //             'pwdpinfos_id' => '',

    //          ];

    //          $user = auth()->user();











    //           // dfile

    //           if(!empty($request->dfile)){



    //             $fileName = time().'_'.$request->dfile->getClientOriginalName();



    //               $request->file('dfile')->storeAs('uploadfiles/Assistive', $fileName, 'public');



    //           }



    //           else{



    //             $fileName = null;



    //           }





    //           if(!empty($request->afile)){



    //             $fileName1 = time().'_'.$request->afile->getClientOriginalName();



    //               $request->file('afile')->storeAs('uploadfiles/Affidavit', $fileName1, 'public');



    //           }



    //           else{



    //             $fileName1 = null;



    //           }



    //           $formdrtc = new formdrtc();

    //           $formdrtc->user_id = $request->user_id;

    //           $formdrtc->aid = $request->aid;

    //           $formdrtc->dname = $request->dname;



    //           $formdrtc->tehsil_id = $request->tehsil_id;

    //           // $formdrtc->name = $request->name;

    //           $formdrtc->district = $request->district;

    //           $formdrtc->accountn = $request->accountn;

    //           $formdrtc->accounthn = $request->accounthn;

    //           $formdrtc->accountr = $request->accountr;

    //           $formdrtc->dincome = $request->dincome;

    //           $formdrtc->gc = $request->gc;

    //           $formdrtc->gcp = $request->gcp;

    //           $formdrtc->appdate = $request->appdate;

    //           $formdrtc->residence = $request->residence;

    //           $formdrtc->pwdpinfos_id = $request->pwdpinfos_id;

    //             $formdrtc->dfile         = $fileName;

    //            $formdrtc->afile         = $fileName1;
    //            $formdrtc->appdata         = '1';









    //          $formdrtc->save();















    //          $name1=json_decode($request->name1);

    //          $age1=json_decode($request->age1);

    //          $disable1=json_decode($request->disable1);

    //          $monthly1=json_decode($request->monthly1);

    //          $relation1=json_decode($request->relation1);

    //          for ($i=0; $i < count($name1); $i++) {

    //            # code...



    //            $family = new drtcfamily;



    //          $family->formdrtc_id=$formdrtc->id;

    //            $family->name1=$name1[$i];

    //            $family->age1=$age1[$i];

    //            $family->disable1=$disable1[$i];

    //            $family->monthly1=$monthly1[$i];

    //            $family->relation1=$relation1[$i];
    //            $family->appdata= '1';

    //            $family->save();

    //          }





























    //           $drtcfam = drtcfamily::where('formdrtc_id','=',$formdrtc->id)->get();

    //           return response()->json(['success'=>'Application Added successfully',

    //           'DRTC Application'=> $formdrtc,

    //          'DRTC Family'=> $drtcfam,

    //           ]

    //            , 201);



    //     }



    // }

public function apiformdrtc(Request $request, Assessmentreport $assessmentreports, Pwdpinfo $pwdpinfos)
{
    $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;
    $securityKey = config('services.messagepitb.securityKey');
    $dataNumber = $datanum;
    $smsText = 'آپ کی درخواست جمع ہو چکی ہے جس کو آپ اس لِنک http://https://dpmis.punjab.gov.pk/status پر ٹریک کر سکتے ہیں۔';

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
    $curl_error = curl_error($ch);

    // Identify the record to update
    $recordIdentifier = [
        'phone_no' => $dataNumber,
        'created_at' => $createdAt,
    ];

    // Update SMS log based on response
    if ($curl_error || !$curl_response) {
        DB::table('sms_logs')->where($recordIdentifier)->update([
            'status' => 'failed',
            'error' => $curl_error ?: 'No response from API',
            'updated_at' => now(),
        ]);
    } else {
        $res_txt = json_decode($curl_response, true);
        if ($res_txt && isset($res_txt['status']) && $res_txt['status'] === 'success') {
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

    if ($request->isMethod('post')) {
        $rules = [
            'aid' => '',
            'dname' => '',
            'dfile' => '',
            'tehsil_id' => '',
            'district' => '',
            'accountn' => '',
            'accounthn' => '',
            'accountr' => '',
            'dincome' => '',
            'residence' => '',
            'gc' => '',
            'gcp' => '',
            'appdate' => '',
            'afile' => '',
            'pwdpinfos_id' => '',
        ];
        $user = auth()->user();

        // dfile
        if (!empty($request->dfile)) {
            $fileName = time() . '_' . $request->dfile->getClientOriginalName();
            $request->file('dfile')->storeAs('uploadfiles/Assistive', $fileName, 'public');
        } else {
            $fileName = null;
        }

        if (!empty($request->afile)) {
            $fileName1 = time() . '_' . $request->afile->getClientOriginalName();
            $request->file('afile')->storeAs('uploadfiles/Affidavit', $fileName1, 'public');
        } else {
            $fileName1 = null;
        }

        $formdrtc = new formdrtc();
        $formdrtc->user_id = $request->user_id;
        $formdrtc->aid = $request->aid;
        $formdrtc->dname = $request->dname;
        $formdrtc->tehsil_id = $request->tehsil_id;
        $formdrtc->district = $request->district;
        $formdrtc->accountn = $request->accountn;
        $formdrtc->accounthn = $request->accounthn;
        $formdrtc->accountr = $request->accountr;
        $formdrtc->dincome = $request->dincome;
        $formdrtc->gc = $request->gc;
        $formdrtc->gcp = $request->gcp;
        $formdrtc->appdate = $request->appdate;
        $formdrtc->residence = $request->residence;
        $formdrtc->pwdpinfos_id = $request->pwdpinfos_id;
        $formdrtc->dfile = $fileName;
        $formdrtc->afile = $fileName1;
        $formdrtc->appdata = '1';
        $formdrtc->save();

        $name1 = json_decode($request->name1);
        $age1 = json_decode($request->age1);
        $disable1 = json_decode($request->disable1);
        $monthly1 = json_decode($request->monthly1);
        $relation1 = json_decode($request->relation1);

        for ($i = 0; $i < count($name1); $i++) {
            $family = new drtcfamily;
            $family->formdrtc_id = $formdrtc->id;
            $family->name1 = $name1[$i];
            $family->age1 = $age1[$i];
            $family->disable1 = $disable1[$i];
            $family->monthly1 = $monthly1[$i];
            $family->relation1 = $relation1[$i];
            $family->appdata = '1';
            $family->save();
        }

        $drtcfam = drtcfamily::where('formdrtc_id', '=', $formdrtc->id)->get();
        return response()->json([
            'success' => 'Application Added successfully',
            'DRTC Application' => $formdrtc,
            'DRTC Family' => $drtcfam,
        ], 201);
    }
}


// PWD show data

public function apiformdrtcshow($id)

    {



        $formdrtcs = formdrtc::where('pwdpinfos_id', $id)->get();



        $drtcfam = drtcfamily::all()->where('formdrtc_id',$id);





        return response()->json(['success'=>'formdrtc data',

        'formdrtc basic info'=> $formdrtcs,



        'formdrtc family info'=> $drtcfam,





        ]

         , 201);

    }

// end

public function tehsil(Request $request, $id)

{

    $tehsil = DB::table('tehsils')->where('district_id', $id)->select('id','tname')->get();

    if(count($tehsil) > 0){

        return response()->json([

            'success'=>'Getting All tehsils',

            'status' => 200,

            'tehsil' =>$tehsil,

        ], 200);

    }

}

public function tehsilid(Request $request, $id)

{

    $tehsil = DB::table('tehsils')->where('id', $id)->select('tname')->get();

    if(count($tehsil) > 0){

        return response()->json([

            'success'=>'Getting All tehsils',

            'status' => 200,

            'tehsilid' =>$tehsil,

        ], 200);

    }

}

}
