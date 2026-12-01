<?php

namespace App\Http\Controllers;

use Validator, Redirect, Response, File, DB, Auth;
use App\Models\User;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Docprofile;
use App\Models\Adate;
use App\Models\Typeofd;
use App\Models\Causeofd;
use Illuminate\Http\Request;
use App\Models\BTehsil;
use App\Models\Schedule;
use App\Models\Reassessment;
use App\Models\AppointmentChangeHistory;
use App\Models\Mso_type;
use App\Models\Thqusers;
use Carbon\Carbon;
use Illuminate\Support\Str;



class AppointmentController extends Controller
{
  function __construct()
  {
    $this->middleware('permission:appointment-list|appointment-create|appointment-edit|appointment-delete', ['only' => ['index', 'store', 'show']]);
    $this->middleware('permission:appointment-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:appointment-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:appointment-delete', ['only' => ['destroy']]);
  }
  //opt
  public function getbtehsil(Request $request)
  {
    $data['mboards'] = BTehsil::where("bdistricts_id", $request->bdistrict_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function index()
  {
    $user = Auth::user()->id;
    $pwdpinfo = DB::select(DB::raw("SELECT *
        FROM   pwdpinfos
        WHERE
        user_id = '$user' And ID  IN (SELECT pwdpinfos_id FROM appointments)
        "));
    $appointments = Appointment::get();
    $boards = Mboard::select('id', 'name')->get();
    $MSOtypes = Mso_type::select('id', 'name')->get();
    foreach ($appointments as $data) {
      foreach ($MSOtypes as $b) {
        if ($b->id == $data->typeofd) {
          $data->typeofd = $b->name;
        }
      }
    }
    foreach ($appointments as $data) {
      foreach ($boards as $b) {
        if ($b->id == $data->aboard) {
          $data->aboard = $b->name;
        }
      }
    }
    if (auth()->user()->hasrole('vendor')) {
      $role = 'vendor';
    } else if (auth()->user()->hasrole('Assessment Board')) {
      $role = 'Assessment Board';
    } else {
      $role = 'other';
    }
    return view('dpregformviews.appointment.aindex', compact('pwdpinfo', 'appointments', 'role'));
  }

  // Index function for medical board/doctor

  // optimized
  public function aindex()
  {
    $user         = Auth::user()->board;
    $appointments = DB::select("SELECT *, pwdpinfos.source as pwdpinfos_source, appointments.id as appointment_id
                        FROM appointments LEFT JOIN pwdpinfos ON pwdpinfos.id = appointments.pwdpinfos_id
                        WHERE appointments.aboard = $user and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id FROM docforms)
                        and pwdpinfos.regdate >'2021-10-01' ");
    $boards       = Mboard::select('id', 'name')->get();
    $MSOtypes     = Mso_type::select('id', 'name')->get();
    foreach ($appointments as $data) {
      foreach ($MSOtypes as $b) {
        if ($b->id == $data->typeofd) {
          $data->typeofd = $b->name;
        }
      }
    }
    foreach ($appointments as $data) {
      foreach ($boards as $b) {
        if ($b->id == $data->aboard) {
          $data->aboard = $b->name;
        }
      }
    }
    if (auth()->user()->hasrole('vendor')) {
      $role = 'vendor';
    } else if (auth()->user()->hasrole('Assessment Board')) {
      $role = 'Assessment Board';
    } else {
      $role = 'other';
    }
    return view('dpregformviews.appointment.aindex', compact('appointments', 'role'));
  }

  // opt
  public function reaindex()
  {
    $user = Auth::user()->board;
    $appointments = DB::select("SELECT *
          FROM appointments
          Right JOIN pwdpinfos ON pwdpinfos.id = appointments.pwdpinfos_id
          Right join reassessments on reassessments.pwdpinfos_id = pwdpinfos.id
          Right JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
          WHERE appointments.aboard = $user
              and reassessments.reassessreason='2'
              and  reassessments.ddarequest ='1'
              and  reassessments.appoint ='1'
              and (docforms.remarks is null or docforms.pac_id is not null)
              and reassessments.mdfillform = ''
          group by docforms.pwdpinfos_id
          ORDER BY docforms.created_at DESC");
    $boards = Mboard::select('id', 'name')->get();
    return view('dpregformviews.appointment.reindexcopy', compact('appointments', 'boards'));
  }


  // for files entry by vendor dashboard
  // opt
  public function oldfilesentry()
  {
    $user = Auth::user()->board;
    $appointments = DB::select("SELECT * FROM appointments LEFT JOIN pwdpinfos ON pwdpinfos.id = appointments.pwdpinfos_id
       WHERE appointments.aboard = $user and appointments.pwdpinfos_id not in (SELECT
      pwdpinfos_id FROM docforms) and pwdpinfos.regdate <'2021-10-01' ");

    $pwdpinfo = DB::select('SELECT *
      FROM   pwdpinfos
      WHERE  ID  IN (SELECT pwdpinfos_id FROM appointments)');

    $provinces = Province::select('id', 'name')->get();
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    $typeofds = Typeofd::select('id', 'name')->get();
    $MSOtypes = Mso_type::select('id', 'name')->get();
    foreach ($appointments as $data) {
      foreach ($MSOtypes as $b) {
        if ($b->id == $data->typeofd) {
          $data->typeofd = $b->name;
        }
      }
    }
    foreach ($appointments as $data) {
      foreach ($boards as $b) {
        if ($b->id == $data->aboard) {
          $data->aboard = $b->name;
        }
      }
    }
    if (auth()->user()->hasrole('vendor')) {
      $role = 'vendor';
    } else if (auth()->user()->hasrole('Assessment Board')) {
      $role = 'Assessment Board';
    } else {
      $role = 'other';
    }
    return view('dpregformviews.appointment.aindex', compact('pwdpinfo', 'typeofds', 'appointments', 'districts', 'boards', 'role'));
  }
  //opt



//   public function create(Request $request)
//   {

//     $causeofds = Causeofd::select('id', 'name')->get();
//     if (auth()->user()->hasrole('serviceprovider')) {
//       $user = $request->user_id;
//       $us_sp              = User::find($user);
//       $us_sp->source      = 'pwd-web-serviceprovider-' . auth()->user()->id;
//       $us_sp->update();
//     } else {
//       $user = Auth::user()->id;
//     }
//     $pwdpinfo = Pwdpinfo::where('user_id', $user)->get();
//     $reg = DB::select("SELECT regdate from pwdpinfos where user_id = '$user'")[0]->regdate;
//     $type = DB::select("SELECT typeofd from pwdpinfos where user_id = '$user'")[0]->typeofd;

//     $client = new \GuzzleHttp\Client();

//     $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category',  [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $pwds = json_decode($cat->getBody());
//     $category = $pwds->category;
//     $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory',  [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $pwds2 = json_decode($subcat->getBody());
//     $subcategory = $pwds2->subcategory;
//     $districts = Bdistrict::select('id', 'name')->get();
//     return view('dpregformviews.appointment.acreate', compact('pwdpinfo', 'causeofds', 'reg', 'type', 'category', 'subcategory', 'districts'));
//   }





// public function create(Request $request)
// {
//     $causeofds = Causeofd::select('id', 'name')->get();

//     // Determine user
//     if (auth()->user()->hasrole('serviceprovider')) {
//         $user = $request->user_id;
//         $us_sp = User::find($user);
//         $us_sp->source = 'pwd-web-serviceprovider-' . auth()->user()->id;
//         $us_sp->update();
//     } else {
//         $user = Auth::user()->id;
//     }

//     // Get Pwdpinfo record
//     $pwdpinfo = Pwdpinfo::where('user_id', $user)->get();

//     // Try to get pwdpinfos_id from request or fallback
//     $request_pwdpinfos_id = $request->pwdpinfos_id;

//     if (!$request_pwdpinfos_id) {
//         $basicInfoFallback = Pwdpinfo::where('user_id', $user)->first();
//         $request_pwdpinfos_id = $basicInfoFallback?->id;
//     }

//     // If still missing, log and stop
//     if (!$request_pwdpinfos_id) {
//         \Log::warning('Missing pwdpinfos_id in create() for user ID: ' . $user);
//         return back()->with('error', 'Unable to proceed: missing personal info ID.');
//     }

//     // Get reg date and type
//     $reg = DB::select("SELECT regdate FROM pwdpinfos WHERE user_id = '$user'")[0]->regdate ?? null;
//     $type = DB::select("SELECT typeofd FROM pwdpinfos WHERE user_id = '$user'")[0]->typeofd ?? null;

//     // External API data fetch
//     $client = new \GuzzleHttp\Client();

//     $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category', [
//         'headers' => [
//             'Accept' => 'application/json',
//             'Content-Type' => 'application/json',
//         ],
//     ]);
//     $pwds = json_decode($cat->getBody());
//     $category = $pwds->category;

//     $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory', [
//         'headers' => [
//             'Accept' => 'application/json',
//             'Content-Type' => 'application/json',
//         ],
//     ]);
//     $pwds2 = json_decode($subcat->getBody());
//     $subcategory = $pwds2->subcategory;

//     $districts = Bdistrict::select('id', 'name')->get();

//     // Dastak API Integration
//     try {
//         $basicInfo = DB::select("SELECT * FROM pwdpinfos WHERE id = '$request_pwdpinfos_id'")[0];
//         $users = DB::select("SELECT * FROM users WHERE id = '$basicInfo->user_id'")[0];

//         $apiData = [
//             'name' => $basicInfo->firstname,
//             'cnic' => $basicInfo->cnic,
//             'address' => $basicInfo->ppaddress,
//             'phone' => $basicInfo->phone,
//             'email' => $users->email,
//             'dept_tehsil_id' => $basicInfo->tehsil,
//             'dept_district_id' => $basicInfo->district,
//             'booking_date' => $reg,
//             'service_id' => 111,
//             'status' => 1,
//             'dept_transaction_id' => $basicInfo->user_id,
//             'fee' => 0,
//             'source' => 116,
//             'psid' => null,
//         ];

//         $apiClient = new \GuzzleHttp\Client();
//         $response = $apiClient->post('https://dastakstaging.pitb.gov.pk/api/dlims-selfserice-complate-task', [
//             'form_params' => $apiData,
//             'headers' => [
//                 'Accept' => 'application/json',
//                 'Content-Type' => 'application/x-www-form-urlencoded',
//                 'HEADER_API_KEY' => 'QewNnVKkfV8PKscUzaSVhqZIErXVws6y',
//                 'HEADER_APP_KEY' => '915b2ba787a3d39a58a3a68c3384eb34c5502231b370d33b2b5fe3e5667bdec4',
//             ],
//             'timeout' => 30,
//         ]);

//         $responseData = json_decode($response->getBody(), true);

//         $responseEntry = [
//             'pwdpinfos_id' => $request_pwdpinfos_id,
//             'user_id' => $basicInfo->user_id,
//             'status_code' => $responseData['status_code'] ?? null,
//             'message' => $responseData['message'] ?? null,
//             'success' => $responseData['success'] ? 'true' : 'false',
//             'dastak_task_id' => $responseData['data']['dastak_task_id'] ?? null,
//             'dastak_tracking_number' => $responseData['data']['dastak_tracking_number'] ?? null,
//             'code' => $responseData['code'] ?? null,
//             'source'=>'web',
//             'created_at' => now(),
//             'updated_at' => now(),
//         ];

//         $responseEntry['responsebody'] = json_encode($responseEntry);

//         DB::table('dastak_responses')->insert($responseEntry);

//     } catch (\Exception $e) {
//         \Log::error('Dastak API Error: ' . $e->getMessage());

//         DB::table('dastak_responses')->insert([
//             'pwdpinfos_id' => $request_pwdpinfos_id,
//             'user_id' => $basicInfo->user_id ?? null,
//             'status_code' => null,
//             'message' => $e->getMessage(),
//             'success' => 'false',
//             'dastak_task_id' => null,
//             'dastak_tracking_number' => null,
//             'code' => null,
//             'responsebody' => json_encode(['error' => $e->getMessage()]),
//             'created_at' => now(),
//             'updated_at' => now(),
//         ]);
//     }

//     return view('dpregformviews.appointment.acreate', compact(
//         'pwdpinfo',
//         'causeofds',
//         'reg',
//         'type',
//         'category',
//         'subcategory',
//         'districts'
//     ));
// }


public function create(Request $request)
{
    $causeofds = Causeofd::select('id', 'name')->get();

    // Determine user
    if (auth()->user()->hasrole('serviceprovider')) {
        $user = $request->user_id;
        $us_sp = User::find($user);
        $us_sp->source = 'pwd-web-serviceprovider-' . auth()->user()->id;
        $us_sp->update();
    } else {
        $user = Auth::user()->id;
    }

    // Get Pwdpinfo record
    $pwdpinfo = Pwdpinfo::where('user_id', $user)->get();

    // Try to get pwdpinfos_id from request or fallback
    $request_pwdpinfos_id = $request->pwdpinfos_id;

    if (!$request_pwdpinfos_id) {
        $basicInfoFallback = Pwdpinfo::where('user_id', $user)->first();
        $request_pwdpinfos_id = $basicInfoFallback?->id;
    }

    // If still missing, log and stop
    if (!$request_pwdpinfos_id) {
        \Log::warning('Missing pwdpinfos_id in create() for user ID: ' . $user);
        return back()->with('error', 'Unable to proceed: missing personal info ID.');
    }

    // Get reg date and type
    $reg = DB::select("SELECT regdate FROM pwdpinfos WHERE user_id = '$user'")[0]->regdate ?? null;
    $type = DB::select("SELECT typeofd FROM pwdpinfos WHERE user_id = '$user'")[0]->typeofd ?? null;

    // External API data fetch
    $client = new \GuzzleHttp\Client();

    $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $pwds = json_decode($cat->getBody());
    $category = $pwds->category;

    $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $pwds2 = json_decode($subcat->getBody());
    $subcategory = $pwds2->subcategory;

    $districts = Bdistrict::select('id', 'name')->get();

    // Dastak API Integration (Environment-based)
    try {
          if(auth()->user()->hasrole('user')){
        $basicInfo = DB::select("SELECT * FROM pwdpinfos WHERE id = '$request_pwdpinfos_id'")[0];
        $users = DB::select("SELECT * FROM users WHERE id = '$basicInfo->user_id'")[0];

        $apiData = [
            'name' => $basicInfo->firstname,
            'cnic' => $basicInfo->cnic,
            'address' => $basicInfo->ppaddress,
            'phone' => $basicInfo->phone,
            'email' => $users->email,
            'dept_tehsil_id' => $basicInfo->tehsil,
            'dept_district_id' => $basicInfo->district,
            'booking_date' => $reg,
            'service_id' => 111,
            'status' => 1,
            'dept_transaction_id' => $basicInfo->user_id,
            'fee' => 0,
            'source' => 116,
            'psid' => null,
        ];

        $apiClient = new \GuzzleHttp\Client();

        // Determine which API to call based on environment
       if (Str::startsWith(request()->root(), 'https://') && request()->isSecure()) {
            
             $response = $apiClient->post(config('services.dastak.DASTAK_LIVE_URL'), [
                'form_params' => $apiData,
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'HEADER_API_KEY' => config('services.dastak.DASTAK_LIVE_KEY'),
                    'HEADER_APP_KEY' => config('services.dastak.DASTAK_LIVE_APP_KEY'),
                ],
                'timeout' => 30,
            ]);
            
        } else {
           
           $response = $apiClient->post(config('services.dastak.DASTAK_STAGING_URL'), [
                'form_params' => $apiData,
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'HEADER_API_KEY' => config('services.dastak.DASTAK_STAGING_KEY'),
                    'HEADER_APP_KEY' => config('services.dastak.DASTAK_STAGING_APP_KEY'),
                ],
                'timeout' => 30,
            ]);
        }

        $responseData = json_decode($response->getBody(), true);

        DB::table('dastak_responses')->insert([
            'pwdpinfos_id' => $request_pwdpinfos_id,
            'user_id' => $basicInfo->user_id,
            'status_code' => $responseData['status_code'] ?? null,
            'message' => $responseData['message'] ?? null,
            'success' => $responseData['success'] ? 'true' : 'false',
            'dastak_task_id' => $responseData['data']['dastak_task_id'] ?? null,
            'dastak_tracking_number' => $responseData['data']['dastak_tracking_number'] ?? null,
            'code' => $responseData['code'] ?? null,
            'source' => 'web', // Keep the original source value
            'responsebody' => json_encode($responseData),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
}
    } catch (\Exception $e) {

        \Log::error('Dastak API Error: ' . $e->getMessage());
if(auth()->user()->hasrole('user')){
        DB::table('dastak_responses')->insert([
            'pwdpinfos_id' => $request_pwdpinfos_id,
            'user_id' => $basicInfo->user_id ?? null,
            'status_code' => null,
            'message' => $e->getMessage(),
            'success' => 'false',
            'dastak_task_id' => null,
            'dastak_tracking_number' => null,
            'code' => null,
            'source' => 'web', // Keep the original source value even for errors
            'responsebody' => json_encode(['error' => $e->getMessage()]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
      }
    }

    return view('dpregformviews.appointment.acreate', compact(
        'pwdpinfo',
        'causeofds',
        'reg',
        'type',
        'category',
        'subcategory',
        'districts'
    ));
}

  // optimize
  public function show($id)
  {
    $pwdpinfo = Pwdpinfo::where('id', $id)->get();
    $appointments = Appointment::where('pwdpinfos_id', $id)->get();
    $provinces = Province::select('id', 'name')->get();
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('dpregformviews.appointment.showappointment', compact('pwdpinfo', 'appointments', 'provinces', 'districts', 'boards'));
  }
  //opt
  public function getbdistrictcenter(Request $request)
  {
    $data['centers'] = DB::table('nashemancenters')->where("bdistrict_id", $request->bdistrict_id)->get(["name", "id"]);
    return response()->json($data);
  }
  //opt
  public function getdurationbycourse(Request $request)
  {
    $data['durations'] = DB::table('nashemancoursedurations')->where("course_id", $request->course_id)->get(["name", "id"]);
    return response()->json($data);
  }
  //opt


//   public function store(Request $request)
//   {
//     $sch = DB::select("SELECT * FROM schedules WHERE id = $request->adate");
//     $date = $sch[0]->start_datetime;
//     $board = $sch[0]->board_id;
//     $type = $sch[0]->type;

//     $check = DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) as c
//     from appointments
//     inner join pwdpinfos on pwdpinfos.id = appointments.pwdpinfos_id
//     where ddate = '$date'
//     and aboard = '$board'
//     and pwdpinfos.typeofd = '$type' ")[0]->c;
//     // dd($check,$sch);

//     $currentDateTime = Carbon::now();


//     if ($check == $sch[0]->limit) {
//       return Redirect::back()->withErrors(['msg' => 'Kindly select other date']);
//     } else {
//       $regdate = DB::select("SELECT regdate from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->regdate;

//       if ($regdate > "2021-10-01") {
//         $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;

//         $securityKey    = config('services.messagepitb.securityKey');
//         $dataNumber     = $datanum;
//         $n = str_split($sch['0']->start_datetime, 10);
//         $na = str_split($n['1'], 7);
//         $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $na['1'] . ' ۔ ' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
//         $model  = array(
//           'phone_no'  => $dataNumber,
//           'sms_text'  => $smsText,
//           'sec_key' => $securityKey,
//           'sms_language'  => 'urdu'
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
//         DB::table('smscount')
//           ->where('id', 1)
//           ->update([
//             'app_count' => DB::raw('app_count + 1'),
//           ]);
//       }
//       $data = $request->validate([
//         'aprovince' => 'required',
//         'adistrict' => 'required',
//         'aboard' => 'required',
//         'adate' => 'required',
//       ]);
//       if (auth()->user()->hasRole('serviceprovider')) {
//         Appointment::insert([
//           'pwdpinfos_id' => $request['pwdpinfos_id'],
//           'aprovince' => $request['aprovince'],
//           'adistrict' => $request['adistrict'],
//           'aboard' => $request['aboard'],
//           'adate' => $sch[0]->title,
//           'ddate' => $sch[0]->start_datetime,
//           'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
//           'created_at' => $currentDateTime,
//           'updated_at' => $currentDateTime
//         ]);
//       } else {
//         Appointment::insert([
//           'pwdpinfos_id' => $request['pwdpinfos_id'],
//           'aprovince' => $request['aprovince'],
//           'adistrict' => $request['adistrict'],
//           'aboard' => $request['aboard'],
//           'adate' => $sch[0]->title,
//           'ddate' => $sch[0]->start_datetime,
//           'created_at' => $currentDateTime,
//           'updated_at' => $currentDateTime
//         ]);
//       }

//       // thq start
//       $THQboard = MBoard::where('name', 'like', 'THQ%')->where('id', $request['aboard'])->count();
//       if ($THQboard == 1) {
//         $tehsil_id = MBoard::where('id', $request['aboard'])->select('btehsil_id')->first();
//         $tehsil_id = $tehsil_id->btehsil_id;
//         $userInThq  = Pwdpinfo::where('id', $request['pwdpinfos_id'])->first();
//         $userTHQ  = Thqusers::where('user_id', $userInThq->user_id)->count();
//         if ($userTHQ == 0) {
//           $userTehsil = new Thqusers();
//           $userTehsil->user_id = $userInThq->user_id;
//           $userTehsil->pwdpinfos_id = $request['pwdpinfos_id'];
//           $userTehsil->province = $request['aprovince'];
//           $userTehsil->district = $request['adistrict'];
//           $userTehsil->tehsil = $tehsil_id;
//           $userTehsil->board = $request['aboard'];
//           $userTehsil->save();
//           $u  = User::find($userInThq->user_id);
//           $u->tehsil  = $tehsil_id;
//           $u->save();
//         } else {

//           $userInThq  = Thqusers::where('user_id', $userInThq->user_id)->first();
//           $userTehsil = Thqusers::find($userInThq->id);
//           $userTehsil->pwdpinfos_id = $request['pwdpinfos_id'];
//           $userTehsil->province = $request['aprovince'];
//           $userTehsil->district = $request['adistrict'];
//           $userTehsil->tehsil = $tehsil_id;
//           $userTehsil->board = $request['aboard'];
//           $userTehsil->save();
//         }
//       }
//       // thq end

//       if (Auth::user()->role == 'vendor') {
//         return redirect()->route('appointment.aindex');
//       } else if (auth()->user()->hasrole('serviceprovider')) {
//         return redirect()->route('serviceprovider.dashboard');
//       } else {
//         return redirect()->route('user-registration.index');
//       }
//     }
//   }

public function store(Request $request)
{
    $sch = DB::select("SELECT * FROM schedules WHERE id = $request->adate");
    $date = $sch[0]->start_datetime;
    $board = $sch[0]->board_id;
    $type = $sch[0]->type;

    $check = DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) as c
                        FROM appointments
                        INNER JOIN pwdpinfos ON pwdpinfos.id = appointments.pwdpinfos_id
                        WHERE ddate = '$date'
                        AND aboard = '$board'
                        AND pwdpinfos.typeofd = '$type'")[0]->c;

    $currentDateTime = Carbon::now();

    if ($check == $sch[0]->limit) {
        return Redirect::back()->withErrors(['msg' => 'Kindly select other date']);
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

        if (auth()->user()->hasRole('serviceprovider')) {
            Appointment::insert([
                'pwdpinfos_id' => $request['pwdpinfos_id'],
                'aprovince' => $request['aprovince'],
                'adistrict' => $request['adistrict'],
                'aboard' => $request['aboard'],
                'adate' => $sch[0]->title,
                'ddate' => $sch[0]->start_datetime,
                'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
                'created_at' => $currentDateTime,
                'updated_at' => $currentDateTime
            ]);
        } else {
            Appointment::insert([
                'pwdpinfos_id' => $request['pwdpinfos_id'],
                'aprovince' => $request['aprovince'],
                'adistrict' => $request['adistrict'],
                'aboard' => $request['aboard'],
                'adate' => $sch[0]->title,
                'ddate' => $sch[0]->start_datetime,
                'created_at' => $currentDateTime,
                'updated_at' => $currentDateTime
            ]);
        }

        // THQ start
        $THQboard = MBoard::where('name', 'like', 'THQ%')->where('id', $request['aboard'])->count();
        if ($THQboard == 1) {
            $tehsil_id = MBoard::where('id', $request['aboard'])->select('btehsil_id')->first();
            $tehsil_id = $tehsil_id->btehsil_id;
            $userInThq = Pwdpinfo::where('id', $request['pwdpinfos_id'])->first();
            $userTHQ = Thqusers::where('user_id', $userInThq->user_id)->count();
            if ($userTHQ == 0) {
                $userTehsil = new Thqusers();
                $userTehsil->user_id = $userInThq->user_id;
                $userTehsil->pwdpinfos_id = $request['pwdpinfos_id'];
                $userTehsil->province = $request['aprovince'];
                $userTehsil->district = $request['adistrict'];
                $userTehsil->tehsil = $tehsil_id;
                $userTehsil->board = $request['aboard'];
                $userTehsil->save();
                $u = User::find($userInThq->user_id);
                $u->tehsil = $tehsil_id;
                $u->save();
            } else {
                $userInThq = Thqusers::where('user_id', $userInThq->user_id)->first();
                $userTehsil = Thqusers::find($userInThq->id);
                $userTehsil->pwdpinfos_id = $request['pwdpinfos_id'];
                $userTehsil->province = $request['aprovince'];
                $userTehsil->district = $request['adistrict'];
                $userTehsil->tehsil = $tehsil_id;
                $userTehsil->board = $request['aboard'];
                $userTehsil->save();
            }
        }
        // THQ end

        if (Auth::user()->role == 'vendor') {
            return redirect()->route('appointment.aindex');
        } else if (auth()->user()->hasRole('serviceprovider')) {
            return redirect()->route('serviceprovider.dashboard');
        } else {
            return redirect()->route('user-registration.index');
        }
    }
}


  //opt
  public function bookingindex(Pwdpinfo $pwdpinfo)
  {
    $provinces = Province::select('id', 'name')->get();
    $data['provinces'] = Province::get(["name", "id"]);
    return view('dpregformviews.appointment.acreate', $data,  compact('pwdpinfo'));
  }
  //opt
  public function getbdistrict(Request $request)
  {
    $data['bdistricts'] = Bdistrict::where("province_id", $request->province_id)->get(["name", "id"]);
    return response()->json($data);
  }
  //opt
  public function getmboard(Request $request)
  {
    $data['mboards'] = Mboard::where("bdistrict_id", $request->bdistrict_id)->get(["name", "id"]);
    return response()->json($data);
  }
  //opt
  public function getadate(Request $request)
  {
    $data['adates'] = Adate::where("mboard_id", $request->mboard_id)->get(["name", "id", "requestfor", "boardnum"]);
    return response()->json($data);
  }
  //opt
  public function getddate(Request $request)
  {
    $d = date('Y-m-d h:m:s');
    // $check = DB::select("SELECT s.id, s.type, s.limit, s.start_datetime, s.end_datetime, s.title, s.board_id,
    // ( SELECT COUNT(a.pwdpinfos_id) FROM appointments a INNER JOIN pwdpinfos p ON a.pwdpinfos_id = p.id WHERE a.aboard = $board AND p.typeofd = $typeofd and ddate = s.start_datetime ) AS booked_count FROM schedules s
    // WHERE s.board_id = $board AND s.end_datetime > '2024-08-19' AND s.type = $type AND s.title != 'Board 0' AND
    // ( SELECT COUNT(a.pwdpinfos_id) FROM appointments a INNER JOIN pwdpinfos p ON a.pwdpinfos_id = p.id WHERE a.aboard = $board AND p.typeofd = $typeofd and ddate = s.start_datetime ) < s.limit;");

    if ($request->reg > '2021-10-01') {
      // $data['ddates'] = Schedule::where("board_id", $request->mboard_id)
      //   ->where("type", $request->typeofd)
      //   ->where("title", "!=", "Board 0")
      //   ->where("end_datetime", '>=', $d)
      //   ->get(["id", "type", "limit", "start_datetime", "end_datetime", "title"]);
      $data['ddates'] = DB::select(
        "SELECT s.id, s.type, s.start_datetime, s.end_datetime, s.title
         FROM schedules s
         WHERE s.board_id = ?
           AND s.end_datetime > ?
           AND s.type = ?
           AND s.title != 'Board 0'
           AND (
               SELECT COUNT(a.pwdpinfos_id)
               FROM appointments a
               INNER JOIN pwdpinfos p ON a.pwdpinfos_id = p.id
               WHERE a.aboard = ?
                 AND p.typeofd = ?
                 AND ddate = s.start_datetime
               ) < s.limit",
        [
            $request->mboard_id,
            $d,
            $request->typeofd,
            $request->mboard_id,
            $request->typeofd,
        ]
    );


    } elseif ($request->reg < '2021-10-01') {
      // $data['ddates'] = Schedule::where("board_id", $request->mboard_id)
      //   ->where("type", $request->typeofd)
      //   ->where("title", "=", "Board 0")
      //   ->get(["id", "type", "limit", "start_datetime", "end_datetime", "title"]);
      $data['ddates'] = DB::select(
        "SELECT s.id, s.type, s.start_datetime, s.end_datetime, s.title
         FROM schedules s
         WHERE s.board_id = ?
           AND s.type = ?
           AND s.title = 'Board 0'
           AND (
               SELECT COUNT(a.pwdpinfos_id)
               FROM appointments a
               INNER JOIN pwdpinfos p ON a.pwdpinfos_id = p.id
               WHERE a.aboard = ?
                 AND p.typeofd = ?
                 AND ddate = s.start_datetime
               ) < s.limit",
        [
            $request->mboard_id,
            $request->typeofd,
            $request->mboard_id,
            $request->typeofd,
        ]
    );

    }

    return response()->json($data);
  }
  //opt
  public function edit($id)
  {

    $appointments = Appointment::where('id', '=', $id)->get();
    $appo = DB::select("SELECT  *
                FROM   appointments
                WHERE  id = '$id' ");
    foreach ($appo as $appos) {
      $app = $appos->pwdpinfos_id;
    }

    $pwdpinfo = Pwdpinfo::where('id', $app)->get();

    return view('/dpregformviews.appointment.aedit', compact('pwdpinfo', 'appointments'));
  }
  //opt




//   public function update(Request $request, $id)
//   {

//     $sch = Schedule::where('id', '=', $request->dateid)->get();
//     $ddate = $sch[0]->start_datetime;
//     $aboard = $sch[0]->board_id;
//     $type = $sch[0]->type;
//     $check = DB::select("SELECT COUNT( DISTINCT pwdpinfos_id) as c from appointments
// left join pwdpinfos on pwdpinfos.id = appointments.pwdpinfos_id
//     where ddate = '$ddate' and aboard = '$aboard' and typeofd = '$type'")[0]->c;
// //    dd($check , $sch);
//     if ($check >= $sch[0]->limit) {
//         return Redirect::back()->with(['msg' => 'Kindly select other date']);
//     } else {

//       $datanum = DB::select("SELECT phone from pwdpinfos where id = '$id' ")[0]->phone;
//       $securityKey    = config('services.messagepitb.securityKey');
//       $dataNumber     = $datanum;
//       $n = str_split($sch['0']->start_datetime, 10);
//       $na = str_split($n['1'], 7);
//       $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $na['1'] . ' ۔ ' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

//       // Your Account SID and Auth Token from twilio.com/console
//       $model  = array(
//         'phone_no'  => $dataNumber,
//         'sms_text'  => $smsText,
//         'sec_key' => $securityKey,
//         'sms_language'  => 'urdu'
//       );


//       $post_string    = http_build_query($model);

//       $url    = config('services.messagepitb.url');

//       $ch     = curl_init(); // or die("Cannot init");
//       curl_setopt($ch, CURLOPT_URL, $url);
//       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//       curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
//       curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//       curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
//       curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
//       curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));

//       $curl_response = curl_exec($ch);
//       $gr = $curl_response;
//       $res_txt = json_decode($gr);
//       DB::table('smscount')
//         ->where('id', 1)
//         ->update([
//           'app_count' => DB::raw('app_count + 1'),

//         ]);
//       if (auth()->user()->hasRole('serviceprovider')) {
//         Appointment::updateOrCreate(['pwdpinfos_id' => $id], [
//           'adistrict' => $request->adistrict,
//           'aboard' => $request->aboard,
//           'aprovince' => $request->aprovince,
//           'adate' => $sch[0]->title,
//           'ddate' => $sch[0]->start_datetime,
//           'source' => 'PWD-web-reappoint-serviceprovider-' . auth()->user()->id,
//         ]);
//         if (Reassessment::where('pwdpinfos_id', $id)->exists()) {
//           Reassessment::updateOrCreate(['pwdpinfos_id' => $id], [
//             'appoint' => '1',
//           ]);
//         }
//         return redirect()->back()->with('success', 'Appointment re-booked successfully');
//       } else {
//         Appointment::updateOrCreate(['pwdpinfos_id' => $id], [
//           'adistrict' => $request->adistrict,
//           'aboard' => $request->aboard,
//           'aprovince' => $request->aprovince,
//           'adate' => $sch[0]->title,
//           'ddate' => $sch[0]->start_datetime
//         ]);
//         if (Reassessment::where('pwdpinfos_id', $id)->exists()) {
//           Reassessment::updateOrCreate(['pwdpinfos_id' => $id], [
//             'appoint' => '1',
//           ]);
//         }
//       }
//       return redirect()->route('status')
//         ->with('success', ' updated successfully');
//     }
//   }

public function update(Request $request, $id)
{
    $sch = Schedule::where('id', '=', $request->dateid)->get();
    $ddate = $sch[0]->start_datetime;
    $aboard = $sch[0]->board_id;
    $type = $sch[0]->type;
    $check = DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) as c FROM appointments
                        LEFT JOIN pwdpinfos ON pwdpinfos.id = appointments.pwdpinfos_id
                        WHERE ddate = '$ddate' AND aboard = '$aboard' AND typeofd = '$type'")[0]->c;

    if ($check >= $sch[0]->limit) {
        return Redirect::back()->with(['msg' => 'Kindly select other date']);
    } else {
        $datanum = DB::select("SELECT phone FROM pwdpinfos WHERE id = '$id'")[0]->phone;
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

        if (auth()->user()->hasRole('serviceprovider')) {
            Appointment::updateOrCreate(['pwdpinfos_id' => $id], [
                'adistrict' => $request->adistrict,
                'aboard' => $request->aboard,
                'aprovince' => $request->aprovince,
                'adate' => $sch[0]->title,
                'ddate' => $sch[0]->start_datetime,
                'source' => 'PWD-web-reappoint-serviceprovider-' . auth()->user()->id,
            ]);
            if (Reassessment::where('pwdpinfos_id', $id)->exists()) {
                Reassessment::updateOrCreate(['pwdpinfos_id' => $id], [
                    'appoint' => '1',
                ]);
            }
            return redirect()->back()->with('success', 'Appointment re-booked successfully');
        } else {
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
        }
        return redirect()->route('status')
            ->with('success', ' updated successfully');
    }
}

  //opt
  // Doc controller
  // Appointment Controller
  //opt For check referral case
  public function checkreferralcase($id)
  {
    $user = Auth::user()->board;
    $us = auth()->user()->id;
    $pwdpinfo = Pwdpinfo::where('id', $id)->get();
    $docprofiles = Docprofile::where('aboard', $user)->get();
    $adate = Appointment::where('pwdpinfos_id', $id)->get();
    $refer = DB::table('docforms')->select('*')->where('pwdpinfos_id', $id)->first();
    $pac = DB::table('pacs')->select('*')->where('user_id', $us)->first();
    $type = DB::select("SELECT typeofd from docforms where pwdpinfos_id = $id")[0]->typeofd;
    $causes = DB::select("SELECT * from causes where type_id = $type");
    $natures = DB::select("SELECT * from natures where type_id = $type");
    $prothesis = DB::select("SELECT * from prothesiss where type_id = $type");
    $mequip = DB::select("SELECT * from mequipments where type_id = $type");
    return view('dpregformviews.appointment.checkreferralcase', compact('mequip', 'prothesis', 'natures', 'causes', 'pwdpinfo', 'adate', 'docprofiles', 'refer', 'id', 'type', 'pac'));
  }
  //opt
  public function reassessappoint(Pwdpinfo $pwdpinfo)
{
    $d = date('Y-m-d H:i:s');
    $user = Auth::user()->id;
    $usrp = Auth::user()->province;
    $causeofds = Causeofd::select('id', 'name')->get();
    $pwdpinfo = Pwdpinfo::where('user_id', $user)->get();

    $pwdpinfos_id = $pwdpinfo->first()->id;
    $appointment = DB::table('appointments')
                     ->where('pwdpinfos_id', $pwdpinfos_id)
                     ->first();

    $usrd = $appointment ? $appointment->adistrict : Auth::user()->district;
    $usrb = $appointment ? $appointment->aboard    : Auth::user()->board;

    // ✅ NEW: resolve division from the current district
    $usrDistrictModel = \App\Models\Bdistrict::find($usrd);
    $usrdivision = $usrDistrictModel ? $usrDistrictModel->division_id : null;

    $reg  = DB::select("SELECT typeofd from pwdpinfos where user_id = '$user'")[0]->typeofd;
    $date = DB::select("SELECT * from schedules where board_id = '$usrb' and type='$reg' and end_datetime >= '$d'");

    return view('reassess.appointassess', compact(
        'pwdpinfo', 'causeofds', 'reg', 'usrp', 'usrb', 'usrd', 'usrdivision', 'date'
    ));
}
public function getDivisionsByProvince(Request $request)
{
    $provinceId = $request->input('province_id');

    $divisions = \App\Models\BDivision::query()
        ->when($provinceId, function ($query, $provinceId) {
            return $query->where('province_id', $provinceId);
        })
        ->select('id', 'name')
        ->distinct()
        ->orderBy('name')
        ->get();

    return response()->json(['bdivisions' => $divisions]);
}

public function getBdistrictsByDivision(Request $request)
{
    $bdistricts = \App\Models\Bdistrict::where('division_id', $request->division_id)->get();
    return response()->json(['bdistricts' => $bdistricts]);
}
public function changeBoard(Request $request, Pwdpinfo $pwdpinfo)
{
    $request->validate([
        'new_board_id' => 'required|integer',
        'remarks' => 'nullable|string',
    ]);

    $appointment = DB::table('appointments')->where('pwdpinfos_id', $pwdpinfo->id)->first();

    if (!$appointment) {
        return back()->with('msg', 'No appointment found for this record.');
    }

    $previous_board_id = $appointment->aboard;
    $new_board_id = $request->new_board_id;
    $user = Auth::user()->id;

    DB::beginTransaction();
    try {
        // 1. save history
        AppointmentChangeHistory::create([
            'appointment_id'        => $appointment->id,
            'change_type'           => 'board',
            'previous_district_id'  => $appointment->adistrict,
            'previous_board_id'     => $previous_board_id,
            'new_district_id'       => $appointment->adistrict,
            'new_board_id'          => $new_board_id,
            'changed_by'            => $user,
            'remarks'               => $request->remarks,
            'changed_at'            => now(),
        ]);

        // 2. update appointments
        DB::table('appointments')
            ->where('id', $appointment->id)
            ->update(['aboard' => $new_board_id, 'updated_at' => now()]);

        // 3. update users table so it stays in sync
        DB::table('users')
            ->where('id', $pwdpinfo->user_id)
            ->update(['board' => $new_board_id, 'updated_at' => now()]);

        DB::commit();
        return back()->with('status', 'Board changed successfully.');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('changeBoard error: ' . $e->getMessage());
        return back()->with('msg', 'Failed to change board. Please try again.');
    }
}

public function changeDistrict(Request $request, Pwdpinfo $pwdpinfo)
{
    $request->validate([
        'new_division_id' => 'required|integer',
        'new_district_id' => 'required|integer',
        'new_board_id'    => 'required|integer',
        'remarks'         => 'nullable|string',
    ]);

    $appointment = DB::table('appointments')->where('pwdpinfos_id', $pwdpinfo->id)->first();

    if (!$appointment) {
        return back()->with('msg', 'No appointment found for this record.');
    }

    $previous_district_id = $appointment->adistrict;
    $previous_board_id    = $appointment->aboard;
    $new_division_id = $request->new_division_id;
    $new_district_id = $request->new_district_id;
    $new_board_id    = $request->new_board_id;
    $user = Auth::user()->id;

    DB::beginTransaction();
    try {
        // 1. save history
        AppointmentChangeHistory::create([
            'appointment_id'        => $appointment->id,
            'change_type'           => 'district',
            'previous_district_id'  => $previous_district_id,
            'previous_board_id'     => $previous_board_id,
            'new_district_id'       => $new_district_id,
            'new_board_id'          => $new_board_id,
            'changed_by'            => $user,
            'remarks'               => $request->remarks,
            'changed_at'            => now(),
        ]);

        // 2. update appointments (unchanged — appointments table has no division column)
        DB::table('appointments')
            ->where('id', $appointment->id)
            ->update(['adistrict' => $new_district_id, 'aboard' => $new_board_id, 'updated_at' => now()]);

        // 3. update users table so it stays in sync — NOW includes division
        DB::table('users')
            ->where('id', $pwdpinfo->user_id)
            ->update([
                'division' => $new_division_id,   // NEW
                'district' => $new_district_id,
                'board'    => $new_board_id,
                'updated_at' => now(),
            ]);

        DB::commit();
        return back()->with('status', 'District and board changed successfully.');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('changeDistrict error: ' . $e->getMessage());
        return back()->with('msg', 'Failed to change district. Please try again.');
    }
}

}
