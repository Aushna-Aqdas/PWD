<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\StoreReassessmentRequest;
use App\Http\Requests\UpdateReassessmentRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Reassessment;
use App\Models\Mboard;
use App\Models\Bdistrict;
use App\Models\Typeofd;
use App\Models\Province;
use Validator,Redirect,Response,File;
use App\Models\Appointment;
use App\Models\Pwdpinfo;
use App\Models\Docform;
use App\Models\Docprofile;
use App\Models\Adate;
use App\Models\Causeofd;
use App\Models\Nature;
use App\Models\Prosthesis;
use App\Models\Type;
use App\Models\Cause;
use App\Models\BTehsil;
use App\Models\Schedule;

class ReassessmentController extends Controller
{
    public function requestass(Request $request)
    {
        if($request->hasFile('reassessfile')) {
            $fileName = time().$request->file('reassessfile')->getClientOriginalName();
            $datapinfo['reassessfile'] = $fileName;
            $request->file('reassessfile')->storeAs('uploadfiles/reassessmentfile/', $fileName, 'public');
        }
        else{
            $fileName = '';
        }
        $newdata = Reassessment::updateOrCreate(['user_id' => $request->user_id], [
            'user_id'=>$request->user_id,
            'pwdpinfos_id'=>$request->pwdpinfos_id,
            'reassess' => DB::raw('reassess + 1'),
            'reassessreason'=> $request->reassessreason,
            'reassessremarks'=> $request->reassessremarks,
            'reassessfile'=> $fileName,
            'ddarequest'=>'',
            'appoint'=>'',
            'mdfillform'=>'',
            'ddv'=>'',
            'appdata'=>'1',
        ]);
        return response()->json([

            'success'=>'Your request sent for Reassessment process!',

            'status' => 200,

            'requestReassessment' => $newdata,

        ], 200);
    }

    public function CheckUserAssessmentReq(Request $request, $id)

    {

        $requestData = DB::table('reassessments')->where('pwdpinfos_id', $id)->select('*')->get();

        if(count($requestData) > 0){

            return response()->json([

                'success'=>'Getting Reassessement Request Data',

                'status' => 200,

                'ReassessmentRequestData' =>$requestData,

            ], 200);

        }

        return response()->json([

            'success'=>'No Data',

            'status' => 403,

        ], 403);

    }

    // public function appointupdate(Request $request)

    // {

    //     $sch = Schedule::where('id', '=', $request->adate)->get();
    //     if (isset($sch[0])) {
    //         $check = DB::table('appointments')
    //             ->where('ddate', $sch[0]->start_datetime)
    //             ->where('aboard', $sch[0]->board_id)
    //             ->distinct()
    //             ->count('pwdpinfos_id');
    //     } else {
    //         return response()->json(['message' => 'Schedule not found', 'request' => $request -> all()], 404);
    //     }





    //     if($check == $sch[0]->limit)

    //     {
    //         return response()->json([
    //             'status'=>'Kindly select other date',
    //             'status' => 204,
    //         ], 204);

    //     }

    //     else

    //     {

    //         $regdate = DB::select("SELECT regdate from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->regdate;

    //         if($regdate > "2021-10-01"){

    //             $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;

    //             $securityKey    = config('services.messagepitb.securityKey');

    //             $dataNumber     = $datanum;

    //             $n = str_split($sch['0']->start_datetime,10);

    //             $na = str_split($n['1'],7);

    //             $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ '.$n['0']. ' کو '.$na['1']. ' ۔ ' .$na['0']. ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';



    //             $model  = array(

    //                     'phone_no'  => $dataNumber,

    //                     'sms_text'  => $smsText,

    //                     'sec_key' => $securityKey,

    //                     'sms_language'  =>'urdu'

    //                 );





    //                 $post_string    = http_build_query($model);

    //                 $url    = config('services.messagepitb.url');

    //                 $ch     = curl_init();// or die("Cannot init");

    //                 curl_setopt($ch, CURLOPT_URL, $url);

    //                 curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    //                 curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    //                 curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    //                 curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");

    //                 curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);

    //                 curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: '.strlen($post_string)) );

    //                 $curl_response= curl_exec($ch);

    //                 $gr =$curl_response;

    //                 $res_txt = json_decode($gr);

    //                 DB::table('smscount')

    //                 ->where('id', 1)

    //                 ->update([

    //                     'app_count' => DB::raw('app_count + 1'),

    //                 ]);

    //                 // dd($smsText);

    //             }

    //         $data = $request->validate([

    //             'aprovince' => 'required',

    //             'adistrict'=> 'required',

    //             'aboard' => 'required',

    //             'adate'=>'required',

    //         ]);

    //         $app = Appointment::updateOrCreate(
    //             ['pwdpinfos_id' => $request['pwdpinfos_id']],

    //             [
    //                 'aprovince'    => $request['aprovince'],
    //                 'adistrict'    => $request['adistrict'],
    //                 'aboard'       => $request['aboard'],
    //                 'adate'        => $sch[0]->title,
    //                 'ddate'        => $sch[0]->start_datetime,
    //                 'appdata'      => '2',
    //             ]
    //         );

    //         $re = null;

    //         try {
    //             if (Reassessment::where('pwdpinfos_id', $request['pwdpinfos_id'])->exists()) {
    //                 Reassessment::updateOrCreate(['pwdpinfos_id' => $request['pwdpinfos_id']], [
    //                     'appoint' => '1',
    //                 ]);
    //                 $re = Reassessment::where('pwdpinfos_id', $request['pwdpinfos_id'])->get();
    //             }

    //             return response()->json([
    //                 'success' => 'Update Appointment for Reassessment',
    //                 'status' => 200,
    //                 'appointment' => $app ?? null,
    //                 'reassess' => $re,
    //             ], 200);

    //         } catch (\Exception $e) {

    //             return response()->json([
    //                 'error' => 'An error occurred while updating the appointment',
    //                 'message' => $e->getMessage(),
    //             ], 500);
    //         }

    //   }

    // }






public function appointupdate(Request $request)
{
    $sch = Schedule::where('id', '=', $request->adate)->get();
    if (isset($sch[0])) {
        $check = DB::table('appointments')
            ->where('ddate', $sch[0]->start_datetime)
            ->where('aboard', $sch[0]->board_id)
            ->distinct()
            ->count('pwdpinfos_id');
    } else {
        return response()->json(['message' => 'Schedule not found', 'request' => $request->all()], 404);
    }

    if ($check == $sch[0]->limit) {
        return response()->json([
            'status' => 'Kindly select other date',
            'status' => 204,
        ], 204);
    } else {
        $regdate = DB::select("SELECT regdate from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->regdate;

        if ($regdate > "2021-10-01") {
            $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;
            $securityKey = config('services.messagepitb.securityKey');
            $dataNumber = $datanum;
            $n = str_split($sch['0']->start_datetime, 10);
            $na = str_split($n['1'], 7);
            $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $na['1'] . ' ۔ ' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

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

            $model = array(
                'phone_no' => $dataNumber,
                'sms_text' => $smsText,
                'sec_key' => $securityKey,
                'sms_language' => 'urdu'
            );

            $post_string = http_build_query($model);
            $url = config('services.messagepitb.url');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));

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

        $app = Appointment::updateOrCreate(
            ['pwdpinfos_id' => $request['pwdpinfos_id']],
            [
                'aprovince' => $request['aprovince'],
                'adistrict' => $request['adistrict'],
                'aboard' => $request['aboard'],
                'adate' => $sch[0]->title,
                'ddate' => $sch[0]->start_datetime,
                'appdata' => '2',
            ]
        );

        $re = null;

        try {
            if (Reassessment::where('pwdpinfos_id', $request['pwdpinfos_id'])->exists()) {
                Reassessment::updateOrCreate(['pwdpinfos_id' => $request['pwdpinfos_id']], [
                    'appoint' => '1',
                ]);
                $re = Reassessment::where('pwdpinfos_id', $request['pwdpinfos_id'])->get();
            }

            return response()->json([
                'success' => 'Update Appointment for Reassessment',
                'status' => 200,
                'appointment' => $app ?? null,
                'reassess' => $re,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred while updating the appointment',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

    public function reassessappointDate(Request $request)

    {

        $d    = date('Y-m-d h:m:s');


      $ddates = DB::select("SELECT count(appointments.pwdpinfos_id) as limitb, schedules.start_datetime, schedules.id,schedules.type,schedules.limit,schedules.start_datetime,schedules.end_datetime,schedules.title
        FROM schedules
        left join appointments on appointments.ddate = schedules.start_datetime
        where board_id = '$request->mboard_id' and type = '$request->typeofd' and end_datetime  > '$d'
        group by schedules.start_datetime, schedules.limit
        ");

        if(count($ddates) > 0)

        {

            return response()->json([

                'success'=>'Getting Dates for appointment',

                'status' => 200,

                'ddates' =>$ddates,

            ], 200);

        }

        else

        {

            return response()->json([

                'success'=>'No Dates for appointment',

                'status' => 403,

            ], 403);

        }

    }
    public function searchAppointment(Bdistrict $districts, Mboard $boards, Typeofd $typeofds, $bid, $key)
    {
        $board = $bid;

        $appointments = DB::table('appointments')
        ->select('pwdpinfos.image', 'pwdpinfos.cnic', DB::raw("CONCAT(pwdpinfos.firstname, ' ', pwdpinfos.lastname) AS fullpwdname"), 'docforms.typeofd', 'aboard', 'ddate', 'pwdpinfos.id as pwdpinfos_id')
        ->rightJoin('pwdpinfos', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
        ->rightJoin('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->rightJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('appointments.aboard', $board)
        ->where('reassessments.reassessreason', '2')
        ->where('reassessments.ddarequest', '1')
        ->where('reassessments.appoint', '1')
        ->where(function ($query) {
            $query->whereNull('docforms.remarks')
                ->orWhereNotNull('docforms.pac_id');
        })
        ->where(function ($query) use ($key){
            $query->where(DB::raw("CONCAT(pwdpinfos.firstname, ' ', pwdpinfos.lastname)"), 'LIKE', '%' . $key . '%')
                  ->orWhere('pwdpinfos.cnic', 'LIKE', '%' . $key . '%');
        })
        ->where('reassessments.mdfillform', '')
        ->groupBy('docforms.pwdpinfos_id')
        ->orderBy('docforms.created_at', 'DESC')
        ->get();

        return response()->json([
            'success'=>'Reassessment record',
            'appoointments' => $appointments,
            'status' => 200,
        ], 200 );
    }

    public function indexcopy(Bdistrict $districts, Mboard $boards, Typeofd $typeofds, $bid, $offset)
    {
        $board = $bid;

        $appointments = DB::table('appointments')
        ->select('pwdpinfos.image', 'cnic', 'firstname', 'lastname', 'docforms.typeofd', 'aboard', 'ddate', 'pwdpinfos.id as pwdpinfos_id')
        ->rightJoin('pwdpinfos', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
        ->rightJoin('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->rightJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('appointments.aboard', $board)
        ->where('reassessments.reassessreason', '2')
        ->where('reassessments.ddarequest', '1')
        ->where('reassessments.appoint', '1')
        ->where(function ($query) {
            $query->whereNull('docforms.remarks')
                ->orWhereNotNull('docforms.pac_id');
        })
        ->where('reassessments.mdfillform', '')
        ->groupBy('docforms.pwdpinfos_id')
        ->orderBy('docforms.created_at', 'DESC')
        ->limit(5)
        ->offset($offset)
        ->get();

        $boards = Mboard::select('id', 'name')->get();


        return response()->json([

            'success'=>'Reassessment record',
            'appoointments' => $appointments,
            'boards' => $boards,
            'status' => 200,
        ], 200 );
    }

}
