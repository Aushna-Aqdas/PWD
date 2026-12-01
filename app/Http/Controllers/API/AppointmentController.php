<?php
namespace App\Http\Controllers\API;
use Validator,Redirect,Response,File,DB;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Docform;
use App\Http\Controllers\Controller;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Docprofile;
use App\Models\Typeofd;
use App\Models\Causeofd;
use App\Model\Mso_type;
use App\Models\Adate;
use App\Models\Cause;
use App\Models\Schedule;
use App\Models\Reassessment;
use App\Models\Mso_type as ModelsMso_type;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tldata;

use Illuminate\Support\Facades\Auth;
class AppointmentController extends Controller{
    public function aindex(Bdistrict $districts, Mboard $boards,Typeofd $typeofds, $board, $role, $offset){
    $appointments = Appointment::leftJoin('pwdpinfos as appoint_pinfos', 'appoint_pinfos.id', '=', 'appointments.pwdpinfos_id')
        ->leftJoin('mso_types', 'appoint_pinfos.typeofd', '=', 'mso_types.id')
        ->leftJoin('mboards', 'mboards.id', '=', 'appointments.aboard')
        ->where('appointments.aboard', $board)
        ->whereNotIn('appointments.pwdpinfos_id', function ($query) {
            $query->select('pwdpinfos_id')->from('docforms');
        })
        ->where('appoint_pinfos.regdate', '>', '2021-10-01')
        ->select('appointments.*', 'appointments.id as appointment_id', 'appoint_pinfos.*')
        ->limit(5)
        ->offset($offset)
        ->get();

        $types = ModelsMso_type::all();
        $causes = Causeofd::all();
        $provinces = Province::all();
        $districts = Bdistrict::all();
        $boards = Mboard::all();
        foreach($appointments as $app){

            foreach($provinces as $prov){
                if($prov -> id == $app -> aprovince){
                    $app -> aprovince = $prov -> name;
                }
            }
            foreach($boards as $br){
                if($br -> id == $app -> aboard){
                    $app -> aboard = $br -> name;
                }
            }
            foreach($districts as $dr){
                if($dr -> id == $app -> adistrict){
                    $app -> adistrict = $dr -> name;
                }
            }

        }


    if ($role == 'vendor') {
        $role = 'vendor';
    } else if ($role == 'Assessment Board') {
        $role = 'Assessment Board';
    }else if ($role == 'Medical Board') {
        $role = 'Medical Board';
    }
    else {
        $role = 'other';
    }
    return response()->json([
        'appointments' => $appointments,
        'types' => $types,
        'role' =>  $role,
        'status' => 200
        ], 200
    );
}

    public function searchAppointment($board, $key){
        $appointments = Appointment::leftJoin('pwdpinfos as appoint_pinfos', 'appoint_pinfos.id', '=', 'appointments.pwdpinfos_id')
        ->leftJoin('mso_types', 'appoint_pinfos.typeofd', '=', 'mso_types.id')
        ->leftJoin('mboards', 'mboards.id', '=', 'appointments.aboard')
        ->where('appointments.aboard', $board)
        ->whereNotIn('appointments.pwdpinfos_id', function ($query) {
            $query->select('pwdpinfos_id')->from('docforms');
        })
        ->where('appoint_pinfos.regdate', '>', '2021-10-01')
        ->where(function ($query) use ($key) {
            $query->where(DB::raw('LOWER(appoint_pinfos.cnic)'), 'LIKE', '%' . strtolower($key) . '%')
                ->orWhere(DB::raw('LOWER(CONCAT(appoint_pinfos.firstname, " ", appoint_pinfos.lastname))'), 'LIKE', '%' . strtolower($key) . '%')
                ->orWhere(DB::raw('LOWER(mso_types.name)'), 'LIKE', '%' . strtolower($key) . '%')
                ->orWhere(DB::raw('LOWER(appointments.ddate)'), 'LIKE', '%' . strtolower($key) . '%')
                ->orWhere(DB::raw('LOWER(mboards.name)'), 'LIKE', '%' . $key . '%');
        })
        ->select('appointments.*', 'appointments.id as appointment_id', 'appoint_pinfos.*')
        ->get();
        $types = ModelsMso_type::all();
        $causes = Causeofd::all();
        $provinces = Province::all();
        $districts = Bdistrict::all();
        $boards = Mboard::all();
        foreach($appointments as $app){
            foreach($provinces as $prov){
                if($prov -> id == $app -> aprovince){
                    $app -> aprovince = $prov -> name;
                }
            }
            foreach($boards as $br){
                if($br -> id == $app -> aboard){
                    $app -> aboard = $br -> name;
                }
            }
            foreach($districts as $dr){
                if($dr -> id == $app -> adistrict){
                    $app -> adistrict = $dr -> name;
                }
            }

        }

        return response()->json([
            'Search Results' => $appointments,
            'types' => $types,
            'Success' => 'Search Succeed!',
            'status' => 200
            ], 200
        );

    }
    // public function update(Request $request, $id){
    //     $sch = Schedule::where('id', '=', $request->dateid)->get();
    //     if(empty($sch)){
    //         return response()->json([
    //             'Success' => 'Schedule Record Not Found...!',
    //             'status' => 404
    //             ], 404
    //         );
    //     }
    //     $check=DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) as c from appointments where ddate = '$sch[0]->start_datetime' and aboard = '$sch[0]->board_id'")[0]->c;
    //     if($check == $sch[0]->limit){
    //         return response()->json([
    //             'Success' => 'Choose another date...!',
    //             'status' => 404
    //             ], 404
    //         );
    //     }
    //     else{
    //         $datanum = DB::select("SELECT phone from pwdpinfos where id = '$id' ")[0]->phone;
    //         $securityKey    = config('services.messagepitb.securityKey');
    //         $dataNumber     = $datanum;
    //         $n = str_split($sch['0']->start_datetime, 10);
    //         $na = str_split($n['1'], 7);
    //         $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ '.$n['0']. ' کو '.$na['1']. ' ۔ ' .$na['0']. ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

    //         // Your Account SID and Auth Token from twilio.com/console
    //         $model  = array(
    //             'phone_no'  => $dataNumber,
    //             'sms_text'  => $smsText,
    //             'sec_key' => $securityKey,
    //             'sms_language'  =>'urdu'
    //         );


    //         $post_string    = http_build_query($model);
    //         $url    = config('services.messagepitb.url');
    //         $ch     = curl_init();// or die("Cannot init");
    //         curl_setopt($ch, CURLOPT_URL, $url);
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //         curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
    //         curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
    //         curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: '.strlen($post_string)) );

    //         $curl_response= curl_exec($ch);
    //         $gr =$curl_response;
    //         $res_txt = json_decode($gr);
    //         DB::table('smscount')
    //         ->where('id', 1)
    //         ->update([
    //         'app_count' => DB::raw('app_count + 1'),

    //         ]);


    //         Appointment::updateOrCreate(['pwdpinfos_id' => $id], [
    //             'adistrict' => $request->adistrict,
    //             'aboard' => $request->aboard,
    //             'aprovince' => $request->aprovince,
    //             'adate'=> $sch[0]->title,
    //             'ddate' => $sch[0]->start_datetime

    //         ]);

    //         if(Reassessment::where('pwdpinfos_id', $id)->exists()){
    //             Reassessment::updateOrCreate(['pwdpinfos_id' => $id], [
    //                 'appoint'=> '1',
    //             ]);
    //         }

    //         return response()->json([
    //             'msg' => 'Appointment Details Edited Successfully.',
    //             'request' => $request->all(),
    //             'status' => 200
    //             ], 200
    //         );
    //     }
    // }

    public function update(Request $request, $id)
{
    $sch = Schedule::where('id', '=', $request->dateid)->get();
    if (empty($sch)) {
        return response()->json([
            'Success' => 'Schedule Record Not Found...!',
            'status' => 404
        ], 404);
    }
    $check = DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) as c from appointments where ddate = '$sch[0]->start_datetime' and aboard = '$sch[0]->board_id'")[0]->c;
    if ($check == $sch[0]->limit) {
        return response()->json([
            'Success' => 'Choose another date...!',
            'status' => 404
        ], 404);
    } else {
        $datanum = DB::select("SELECT phone from pwdpinfos where id = '$id' ")[0]->phone;
        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $datanum;
        $n = str_split($sch['0']->start_datetime, 10);
        $na = str_split($n['1'], 7);
        $smsText = 'میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔ آپ ' . $n['0'] . ' کو ' . $na['1'] . '۔ ' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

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

        DB::table('smscount')
            ->where('id', 1)
            ->update([
                'app_count' => DB::raw('app_count + 1'),
            ]);

        Appointment::updateOrCreate(['pwdpinfos_id' => $id], [
            'adistrict' => $request->adistrict,
            'aboard' => $request->aboard,
            'aprovince' => $request->aprovince,
            'adate' => $sch[0]->title,
            'ddate' => $sch[0]->start_datetime
        ]);

        if (Reassessment::where('pwdpinfos_id', $id)->exists()) {
            Reassessment::updateOrCreate(['pwdpinfos_id' => $id], [
                'appoint' => '1',
            ]);
        }

        return response()->json([
            'msg' => 'Appointment Details Edited Successfully.',
            'request' => $request->all(),
            'status' => 200
        ], 200);
    }
}
}
?>
