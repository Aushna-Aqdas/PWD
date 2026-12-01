<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Assessmentreport;
use App\Models\Bdistrict;
use App\Models\Cause;
use App\Models\Causeofd;
use App\Models\User;
use App\Models\Updateddetail;
use App\Models\Docform;
use App\Models\Province;
use App\Models\Pwdpinfo;
use App\Models\Pwdpedu;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Pwdpfile;
use App\Models\DraftUser;
use App\Models\Nature;
use App\Models\Natureofd;
use App\Models\Serprofiller;
use App\Models\Serviceprovider;
use App\Models\Sp_olddata;
use App\Models\Tehsil;
use Illuminate\Support\Facades\File;
use App\Models\Thqusers;
use App\Models\Type;
use App\Models\Typeofd;
use Spatie\Permission\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use \DateTime;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Auth;

class ServiceProviderUsersController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $data = User::role('serviceprovider')->orderBy('id', 'DESC')->paginate(5);
    return view('serviceprovider.serviceprovideruser', compact('data'))
      ->with('i', ($request->input('page', 1) - 1) * 5);
  }
  public function oldCertificateLive()
  {
    return view('serviceprovider.oldcertificatesentry');
  }

  public function gettehsils(Request $request)

  {

    $data['tehsils'] = DB::connection('mysql10')->table('tehsils')->where("district_id", $request->district_id)

      ->get(["tehsil_name", "id", "district_id"]);


    return response()->json($data);
  }

  public function viewapplicantslist()
  {
    $id = Auth::user()->id;

    $forms = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil')
      ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.source', 'Helpdesk-' . $id)
      ->get();

    return view('serviceprovider.dheeraniapplilist', compact('forms'));
  }

  public function viewapplicantsdetail($id)
  {

    $detail = DB::connection('mysql10')->select("SELECT *, districts.name as dname, tehsils.tehsil_name as teh_name FROM brideinfos
    left join brideparents on brideinfos.user_id = brideparents.user_id
    left join groominfos on groominfos.user_id = brideinfos.user_id
    left join groomparents on groomparents.user_id = brideinfos.user_id
    left join attachments on attachments.user_id = brideinfos.user_id
    left join users on users.id = brideinfos.user_id
    left join tehsils on tehsils.id = users.tehsil
    left join districts on districts.id = users.district
    where brideinfos.user_id = '$id';
");


    return view('serviceprovider.dheeraniapplidetail', compact('detail'));
  }


  public function dheerani()
  {


    $district   = DB::connection('mysql10')->select('SELECT * FROM districts');

    $tehsil     = DB::connection('mysql10')->select('SELECT * FROM tehsils');
    $qualification   = DB::connection('mysql10')->select('SELECT * FROM qualifications');


    return view('serviceprovider.dheeraniform', compact('district', 'tehsil', 'qualification'));
  }


//   public function dheeranistorecheck(Request $request)

//   {

//     $check = $request->validate([

//       'confirmation' => '',
//       'user_id' => '',


//     ]);

//     $check['user_id'] = $request->useridfile;

//     $userId = $check['user_id'];



//     $b = DB::connection('mysql10')->table('brideinfos')->updateOrInsert(
//       ['user_id' => $check['user_id']], // Check if a user with this CNIC exists
//       $check // If it exists, update it; otherwise, create a new entry
//     );


//     $datanum = DB::connection('mysql10')->select("SELECT phoneno from users where id = '$userId'")[0]->phoneno;



//     $securityKey    = config('services.messagepitb.securityKey');

//     $dataNumber     = $datanum;


//     $smsText = 'آپ کی درخواست پنجاب دِهـى رانى پروگرام میں جمع ہو چکی ہے۔ مزید معلومات کے لیے cmp.punjab.gov.pk اس لنک پر کلک کر کے آپ اپنے قومی شناختی کارڈ اور پاسورڈ کے ذریعے لاگن کرکے اپنی درخواست  کو ٹریک کر سکتے ہیں۔ اگر درخواست مکمل نہیں ہے توفارم کومکمل کریں۔ نا مکمل درخواست تصدیق کیلئے آگے نہیں بھیجی جاۓ گی';
//     // Your Account SID and Auth Token from twilio.com/console
//     $model  = array(
//       'phone_no'  => $dataNumber,
//       'sms_text'  => $smsText,
//       'sec_key'  => $securityKey,
//       'sms_language'  => 'urdu'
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



//     return redirect()->route('serviceprovider.viewapplilist');
//   }

public function dheeranistorecheck(Request $request)
{
    $check = $request->validate([
        'confirmation' => '',
        'user_id' => '',
    ]);

    $check['user_id'] = $request->useridfile;
    $userId = $check['user_id'];

    $b = DB::connection('mysql10')->table('brideinfos')->updateOrInsert(
        ['user_id' => $check['user_id']],
        $check
    );

    $datanum = DB::connection('mysql10')->select("SELECT phoneno FROM users WHERE id = '$userId'")[0]->phoneno;

    $securityKey = config('services.messagepitb.securityKey');
    $dataNumber = $datanum;
    $smsText = 'آپ کی درخواست پنجاب دِهـى رانى پروگرام میں جمع ہو چکی ہے۔ مزید معلومات کے لیے cmp.punjab.gov.pk اس لنک پر کلک کر کے آپ اپنے قومی شناختی کارڈ اور پاسورڈ کے ذریعے لاگن کرکے اپنی درخواست کو ٹریک کر سکتے ہیں۔ اگر درخواست مکمل نہیں ہے توفارم کومکمل کریں۔ نا مکمل درخواست تصدیق کیلئے آگے نہیں بھیجی جاۓ گی';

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
        // Handle cURL error разные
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

    return redirect()->route('serviceprovider.viewapplilist');
}

  public function storedheeraniform(Request $request)
  {

    $date = Carbon::now();

    $id = Auth::user()->id;

    $step = $request->input('step');

    switch ($step) {

      case 1:
        // Validate and process data for step 1
        $user = $request->validate([

          'name' => '',
          'cnic' => '',
          'phoneno' => '',
          'gender' => '',
          'email' => '',
          'district' => 'required',
          'tehsil' => 'required',
          'role' => '',
          'telcom' => '',
          'source' => '',
          'otp' => '',
          'verify' => '',
          'password' => '',
          'created_at' => '',

        ]);

        $user['name'] = $request->bride_name;
        $user['cnic'] = $request->bride_cnic;
        $user['gender'] = 'Female';
        $user['telcom'] = 'Jazz';
        $user['role'] = 'User';
        $user['source'] = 'Helpdesk-' . $id;
        $user['otp'] = '11111';
        $user['verify'] = '1';
        $user['password'] = Hash::make($user['cnic']);
        $user['created_at'] = $date;



        $userinfo = DB::connection('mysql10')->table('users')->updateOrInsert(
          ['cnic' => $user['cnic']], // Check if a user with this CNIC exists
          $user // If it exists, update it; otherwise, create a new entry
        );

        $user_id = DB::connection('mysql10')->table('users')->where('cnic', $user['cnic'])->value('id');

        $bride = $request->validate([
          'user_id' => '',
          'source' => '',
          'bride_name' => 'required|string|max:255',
          'bride_cnic' => 'required|string|size:13',
          'bridedob' => 'required',
          'religion' => 'required',
          'bage' => 'required',
          'bqualification' => '',
          'selectone' => 'required',
          'place' => 'required',
          'nationality' => 'required',
          'created_at' => '',

        ]);

        $bride['source'] = 'Helpdesk-' . $id;

        $bride['user_id'] = $user_id;

        $bride['created_at'] = $date;


        $brideinfo = DB::connection('mysql10')->table('brideinfos')->updateOrInsert(
          ['user_id' => $bride['user_id']], // Check if a user with this CNIC exists
          $bride // If it exists, update it; otherwise, create a new entry
        );

        break;

      case 2:

        // Validate and process data for step 2
        $brideparent = $request->validate([
          'user_id' => '',
          'guardian_type' => '',
          'bride_father_name' => '',
          'bride_father_cnic' => '',
          'bride_mother_name' => '',
          'bride_guardian_name' => '',
          'bride_mother_cnic' => '',
          'bride_guardian_cnic' => '',
          'brelation' => '',
          'bcontact' => 'required',
          'bsource' => '',
          'bincome' => '',
          'braddress' => 'required',
          'bpaddress' => 'required',
          'created_at' => '',
        ]);


        $brideparent['created_at'] = $date;

        $bridep = DB::connection('mysql10')->table('brideparents')->updateOrInsert(
          ['user_id' => $brideparent['user_id']], // Check if a user with this CNIC exists
          $brideparent // If it exists, update it; otherwise, create a new entry
        );


        break;

      case 3:

        // Validate and process data for step 2
        $groom = $request->validate([
          'user_id' => '',
          'groom_name' => 'required|string|max:255',
          'groom_cnic' => 'required|string|max:15',
          'groomdob' => 'required',
          'gage' => 'required',
          'gqualification' => 'required',
          'created_at' => '',
        ]);

        $groom['created_at'] = $date;


        $groominfo = DB::connection('mysql10')->table('groominfos')->updateOrInsert(
          ['user_id' =>   $groom['user_id']], // Check if a user with this CNIC exists
          $groom // If it exists, update it; otherwise, create a new entry
        );

        break;

      case 4:
        // Validate and process data for step 2
        $groomparent = $request->validate([
          'user_id' => '',
          'groom_guardian_type' => '',
          'groom_father_name' => '',
          'groom_father_cnic' => '',
          'groom_mother_name' => '',
          'groom_guardian_name' => '',
          'groom_mother_cnic' => '',
          'groom_guardian_cnic' => '',
          'grelation' => '',
          'gcontact' => 'required',
          'gsource' => '',
          'gincome' => '',
          'graddress' => 'required',
          'gpaddress' => 'required',
        ]);

        $groomparent['created_at'] = $date;

        $groomp = DB::connection('mysql10')->table('groomparents')->updateOrInsert(
          ['user_id' =>   $groomparent['user_id']], // Check if a user with this CNIC exists
          $groomparent // If it exists, update it; otherwise, create a new entry
        );

        break;

      case 5:
        // Validate and process data for step 2
        $attach = $request->validate([
          'user_id' => 'required|integer', // Ensure user_id is required and an integer
          'bride_profile' => 'required|file|mimes:jpeg,png,jpg|max:2048',
          'bridecnic' => 'required|file|mimes:jpeg,png,jpg|max:2048',
          'bridecnicback' => 'required|file|mimes:jpeg,png,jpg|max:2048',
          'bridefathercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'bridemothercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'brideguardiancnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'bridefathercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'bridemothercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'brideguardiancnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'groom_profile' => 'required|file|mimes:jpeg,png,jpg|max:2048',
          'groomcnic' => 'required|file|mimes:jpeg,png,jpg|max:2048',
          'groomfathercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'groommothercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'groomguardiancnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'groomcnicback' => 'required|file|mimes:jpeg,png,jpg|max:2048',
          'groomfathercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'groommothercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'groomguardiancnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'disable' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'deathcerti' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'nikkah' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
          'created_at' => '',
        ]);

        // Define an array of fields that need file handling
        $fields = [
          'bride_profile',
          'bridecnic',
          'bridecnicback',
          'bridefathercnic',
          'bridemothercnic',
          'brideguardiancnic',
          'bridefathercnicback',
          'bridemothercnicback',
          'brideguardiancnicback',
          'groom_profile',
          'groomcnic',
          'groomfathercnic',
          'groommothercnic',
          'groomguardiancnic',
          'groomcnicback',
          'groomfathercnicback',
          'groommothercnicback',
          'groomguardiancnicback',
          'disable',
          'deathcerti',
          'nikkah',
        ];

        $attach['created_at'] = $date;

        // Handle file uploads
        foreach ($fields as $field) {
          if ($request->hasFile($field)) {
            // Get the uploaded file
            $file = $request->file($field);

            // Create a unique file name
            $fileName = time() . '_' . $attach['user_id'] . '_' . $field . '_' . $file->getClientOriginalName();

            // Prepare the HTTP request to send the file
            $response = Http::attach('file', file_get_contents($file), $fileName)
              ->post('https://cmp.punjab.gov.pk/pics');

            // Store the file name in the array for later use
            $attach[$field] = $fileName;
          }
        }



        $attachment = DB::connection('mysql10')->table('attachments')->updateOrInsert(
          ['user_id' =>   $attach['user_id']], // Check if a user with this CNIC exists
          $attach // If it exists, update it; otherwise, create a new entry
        );

        break;


      default:
        return response()->json(['message' => 'Invalid step'], 400);
    }

    if ($step == '1') {
      return response()->json(['message' => 'Step 1 saved successfully!', 'user_id' => $user_id], 200);
    } else {
      return response()->json(['message' => 'Step ' . $step . ' saved successfully!'], 200);
    }
  }


  public function livedCertificates(Request $request)
  {
    $user_id = auth()->user()->id;
    $total = DB::table('sp_olddata')
      ->where('sp_user_id', '=', $user_id)
      ->count();

    $pending = DB::table('sp_olddata')
      ->where('sp_user_id', '=', $user_id)
      ->whereNotIn('regnum', function ($query) {
        $query->select('regnum')->from('assessmentreports');
      })
      ->count();

    // dd($pending);
    $resolved = DB::table('sp_olddata')
      ->where('sp_user_id', '=', $user_id)
      ->whereIn('regnum', function ($query) {
        $query->select('regnum')->from('assessmentreports');
      })
      ->count();

    $data[0]['total'] = $total;
    $data[0]['pending'] = $pending;
    $data[0]['resolved'] = $resolved;

    return view('serviceprovider.livedCertificates', compact('data', 'total', 'pending', 'resolved'));
  }

  public function livedCertificatesList(Request $request, $type)
  {
    $user_id = auth()->user()->id;

    if ($type == 'total') {
      $total = DB::table('sp_olddata')
        ->select('profilepic', 'cnic', 'name', 'mboard_id', 'regnum', 'phone')
        ->where('sp_user_id', '=', $user_id)
        ->get();
      $data = $total;
    }
    if ($type == 'pending') {
      $pending = DB::table('sp_olddata')
        ->select('profilepic', 'cnic', 'name', 'mboard_id', 'regnum', 'phone')
        ->where('sp_user_id', '=', $user_id)
        ->whereNotIn('regnum', function ($query) {
          $query->select('regnum')->from('assessmentreports');
        })
        ->get();
      $data = $pending;
    }
    if ($type == 'resolved') {
      $resolved = DB::table('sp_olddata')
        ->select('profilepic', 'cnic', 'name', 'mboard_id', 'regnum', 'phone')
        ->where('sp_user_id', '=', $user_id)
        ->whereIn('regnum', function ($query) {
          $query->select('regnum')->from('assessmentreports');
        })
        ->get();
      $data = $resolved;
    }

    $boards = DB::table('mboards')->get();

    foreach ($data as $dat) {
      foreach ($boards as $b) {
        if ($b->id == $dat->mboard_id) {
          $dat->mboard_id = $b->name;
        }
      }
    }


    return view('serviceprovider.livedCertificatesList', compact('type', 'data'));
  }

  public function checkPCRDP(Request $request)
  {
    $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    $exists = DB::table('assessmentreports')
      ->where('regnum', '=', $na)
      ->exists();
    $existsCNIC = DB::table('users')
      ->where('cnic', '=', $request['cnic'])
      ->exists();
    $existsCRMS = DB::table('users')
      ->where('crms', '=', $request['crms'])
      ->exists();
    $existsSp = DB::table('sp_olddata')
      ->where('regnum', '=', $na)
      ->exists();

    $pwdpinfo = null;
    if ($request->cnic != 0) {

      $cnic = $request['cnic'];
      $pwdpinfoExists = DB::table('pwdpinfos')
        ->where('cnic', '=', $cnic)
        ->where(function ($query) {
          $query->whereNotIn('id', function ($subQuery) {
            $subQuery->select('pwdpinfos_id')->from('assessmentreports');
          })->orWhereIn('id', function ($subQuery) {
            $subQuery->select('pwdpinfos_id')->from('assessmentreports')->whereNull('regn');
          });
        })
        ->exists();
      if ($pwdpinfoExists) {
        $pwdpinfo = DB::table('pwdpinfos')
          ->join('users', 'users.cnic', '=', 'pwdpinfos.cnic')
          ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
          ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
          ->where('pwdpinfos.cnic', '=', $cnic)
          ->select('pwdpinfos.*', 'users.*', 'assessmentreports.*', 'docforms.*')
          ->first();
      }
    }

    return response()->json(['existsPCRDP' => $exists, 'existsCNIC' => $existsCNIC, 'existsCRMS' => $existsCRMS, 'pwdpinfo' => $pwdpinfo, 'existsSp' => $existsSp]);
  }

  public function checkDuplicatePCRDP(Request $request)
  {
    $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    $exists = DB::table('assessmentreports')
      ->where('regnum', '=', $na)
      ->exists();

    return response()->json(['existsPCRDP' => $exists]);
  }

  public function saveOldCertiData(Request $request)
  {

    $rules = [
      'name' => 'required',
      'father_spouse_name' => '',
      'profilepic' => 'nullable',
      'province' => 'required',
      'district' => 'required',
      'tehsil' => 'nullable',
      'division' => 'nullable',
      'switch_2' => '',
      // // 'cnic' => 'nullable',
      // // 'crms' => 'nullable',
      // 'cnic' => $request->switch_2 == 'yes' ? 'alpha_num|size:13' : 'nullable',
      // 'crms' => $request->switch_2 == 'no' ? 'alpha_num|size:14' : 'nullable',
      'cnic_belong' => 'required',
      'attachment_dc' => 'nullable',
      'regdt' => 'required',
      'regd' => 'required',
      'regb' => 'required',
      'regn' => 'required',
      'regdep' => 'nullable',
      'nature' => 'nullable',
      'cause' => 'nullable',
      'type' => 'nullable',
      'phone' => 'nullable',
      'source' => 'nullable',
      'nationality' => 'nullable',
      'qualification' => 'nullable',
      'relationship' => 'nullable',
      'religion' => 'nullable',
      'maritalstatus' => 'nullable',
      'gender' => 'nullable',
      'dob' => 'nullable',
      'paddress' => 'nullable',
      'ppaddress' => 'nullable',
      'mboard_id' => 'nullable',
      'regdate' => 'nullable',
      'fittowork' => 'nullable',
      'fitjob' => 'nullable',
      'training' => 'nullable',
    ];

    $messages = [
      'switch_2.required' => 'CNIC/CRMS is Required.',
      'cnic.required' => 'CNIC is required ',
      'cnic.numeric' => 'CNIC must be a number.',
      'cnic.unique' => 'CNIC must be unique.',
      'crms.required' => 'CRMS is required when switch_2 is set to no.',
      'crms.string' => 'CRMS must be a string.',
      'crms.size' => 'CRMS must be exactly 14 characters long.',
      'crms.unique' => 'CRMS must be unique.'
    ];

    if ($request->input('switch_2') == 'yes') {
      $rules['cnic'] = ['required', 'numeric', 'unique:sp_olddata', 'unique:users', function ($attribute, $value, $fail) {
        $exists = DB::table('sp_olddata')
          ->where('crms', $value)
          ->exists();

        if ($exists) {
          $fail('The ' . $attribute . ' has already been taken for CRMS.');
        }
      }, function ($attribute, $value, $fail) {
        $exists = DB::table('users')
          ->where('crms', $value)
          ->exists();

        if ($exists) {
          $fail('The ' . $attribute . ' has already been taken for CRMS For User Registration');
        }
      }];
    }

    // if ($request->input('switch_2') == 'no') {
    //   $rules['crms'] = 'required|string|size:14|unique:sp_olddata';
    // }

    if ($request->input('switch_2') == 'no') {
      $rules['crms'] = [
        'required',
        'string',
        'regex:/^[a-zA-Z0-9]{10,14}$/',
        'unique:sp_olddata',
        'unique:users',
        function ($attribute, $value, $fail) {
          $exists = DB::table('sp_olddata')
            ->where('cnic', $value)
            ->exists();

          if ($exists) {
            $fail('The ' . $attribute . 'has already been taken for CNIC.');
          }
        },
        function ($attribute, $value, $fail) {
          $exists = DB::table('users')
            ->where('cnic', $value)
            ->exists();

          if ($exists) {
            $fail('The ' . $attribute . 'has already been taken for CNIC For User Registration');
          }
        }
      ];
    }

    // $validatedData = $request->validate($rules, $messages);
    // dd($validatedData);
    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
      return redirect()->back()
        ->withErrors($validator)
        ->withInput();
    }

    $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    $exists = DB::table('assessmentreports')
      ->where('regnum', '=', $na)
      ->exists();
    if ($exists) {
      return redirect()->with('status', 'This PCRDP No Is already Exists. Refresh Page & Try Another PCRDP NO');
    }

    if ($request->hasFile('image')) {
      $fileName = time() . $request->file('image')->getClientOriginalName();
      $oldcertiimg = $fileName;
      $request->file('image')->move(public_path('uploads/oldcertificateimg/'), $fileName);
    }
    if ($request->hasFile('profilepic')) {
      $fileName = time() . $request->file('profilepic')->getClientOriginalName();
      $profileimg = $fileName;
      $request->file('profilepic')->move(public_path('uploads/profileimg/'), $fileName);
    }

    $liscenceimg = null;
    if ($request->hasFile('license')) {
      $fileName = time() . $request->file('license')->getClientOriginalName();
      $liscenceimg = $fileName;
      $request->file('license')->move(public_path('uploads/licenseimg/'), $fileName);
    }

    if (!is_null($request->vehicle_own)) {
      $vehicleId = $request->vehicle_own;
    } elseif (!is_null($request->vehicle_public)) {
      $vehicleId = $request->vehicle_public;
    } else {
      $vehicleId = null;
    }
    $user_id = auth()->user()->id;
    $user_province = auth()->user()->province;
    $user_tehsil = auth()->user()->tehsil;
    $user_division = auth()->user()->division;
    $user_board = auth()->user()->board;
    $sp_olddata = new Sp_olddata();

    $sp_olddata->sp_user_id        = $user_id;
    $sp_olddata->name              = $request->input('name');
    $sp_olddata->father_spouse_name = $request->input('father_spouse_name');
    $sp_olddata->profilepic        = $profileimg;
    $sp_olddata->province          = $user_province;
    $sp_olddata->district          = $request->input('district');
    $sp_olddata->tehsil            = $user_tehsil;
    $sp_olddata->division          = $user_division;
    $sp_olddata->cnic              = $request->input('cnic');
    $sp_olddata->crms              = $request->input('crms');
    $sp_olddata->cnic_belong       = $request->input('cnic_belong');
    $sp_olddata->attachment_dc     = $oldcertiimg;
    $sp_olddata->regnum            = 'PCRDP/' . $request->input('regdt') . '/' . $request->input('regd') . '/' . $request->input('regb') . '-PB-' . $request->input('regn');
    $sp_olddata->regb              = $request->input('regb');
    $sp_olddata->regn              = $request->input('regn');
    $sp_olddata->regdep            = null;
    $sp_olddata->nature            = $request->input('nature');
    $sp_olddata->phone             = $request->input('phone');
    $sp_olddata->cause             = $request->input('cause');
    $sp_olddata->type              = $request->input('type');
    $sp_olddata->source            = 'service provider';
    $sp_olddata->nationality       = $request->input('nationality');
    $sp_olddata->qualification     = $request->input('qualification');
    $sp_olddata->relationship      = $request->input('relationship');
    $sp_olddata->maritalstatus     = $request->input('maritalstatus');
    $sp_olddata->dob               = $request->input('dob');
    $sp_olddata->gender            = $request->input('gender');
    $sp_olddata->paddress          = $request->input('paddress');
    $sp_olddata->ppaddress         = $request->input('ppaddress');
    $sp_olddata->religion          = $request->input('religion');
    $sp_olddata->mboard_id         = $user_board;
    $sp_olddata->regdate           = $request->input('regdate');
    $sp_olddata->fittowork         = $request->input('fittowork');
    $sp_olddata->fitjob            = $request->input('fitjob');
    $sp_olddata->dtraining         = $request->input('training');
    $sp_olddata->vehicle           = $request->input('vehicle');
    $sp_olddata->vehicle_id        = $vehicleId;
    $sp_olddata->vehicledocstatus  = $liscenceimg;

    $sp_olddata->save();


    return redirect()->route('serviceprovider.dashboard');
  }

  public function spoldentrysave(Request $request)
  {
    // dd($request->all());
    $na = $request->regnum;
    $checkPcrdp = Assessmentreport::where('regnum', '=', $na)->where('regnum', '!=', 'PCRDP///-PB-')->count();
    // dd($checkPcrdp, $na);
    $aprovince = $request['province'];
    $adistrict = $request['district'];
    $aboard = $request['mboard_id'];
    if ($checkPcrdp >= 1) {

      return redirect()->back()->with('status', 'PCRDP already exist in system, Contact to your coordinate team.');
    } else {
      $data = DB::table('sp_olddata')->where('id', $request->id)->first();

      $da = $request->cnic . '@gmail.com';
      $user = null;

      if ($request->has('cnic') && !empty($request->cnic)) {
        $user = User::updateOrCreate([
          'cnic' => $request['cnic']
        ], [
          'name' => $request['name'],
          'cnic' => $request['cnic'],
          'email' => $da,
          'province' => $request['province'],
          'district' => $request['district'],
          'tehsil' => $request['tehsil'],
          'division' => $request['division'],
          'phoneno' => $request['phone'],
          'source' => 'service provider',
          'board' => $request['mboard_id'],
          'password' => Hash::make('12345678'),
        ]);
        $user->assignRole('user');
        $uid = DB::select("SELECT id from users where cnic = '$request->cnic'")[0]->id;
      } elseif ($request->has('crms') && !empty($request->crms)) {
        $user = User::updateOrCreate([
          'crms' => $request['crms']
        ], [
          'name' => $request['name'],
          'crms' => $request['crms'],
          'email' => $da,
          'province' => $request['province'],
          'district' => $request['district'],
          'tehsil' => $request['tehsil'],
          'division' => $request['division'],
          'phoneno' => $request['phone'],
          'source' => 'service provider',
          'board' => $request['mboard_id'],
          'password' => Hash::make('12345678'),
        ]);
        $user->assignRole('user');
        $uid = DB::select("SELECT id from users where crms = '$request->crms'")[0]->id;
      }

      //  dd($user);

      // $user = User::updateOrCreate([
      //     'cnic' => $request['bform']
      // ], [
      //     'name' => $request['name'],
      //     'cnic' => $request['bform'],
      //     'email' => $da,
      //     'province' => $request['province'],
      //     'district' => $request['district'],
      //     'board' => $request['board'],
      //     'password' => Hash::make('12345678'),
      // ]);



      // if ($request->hasFile('image')) {
      //     $fileName = time() . $request->file('image')->getClientOriginalName();
      //     $datapinfo['image'] = $fileName;
      //     $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
      // }

      $pwdtype = null;
      if ($request['typeofd'] == 1 || $request['typeofd'] == 2) {
        $pwdtype = 1;
      } elseif ($request['typeofd'] == 3) {
        $pwdtype = 6;
      } elseif ($request['typeofd'] == 4) {
        $pwdtype = 2;
      } elseif ($request['typeofd'] == 6) {
        $pwdtype = 3;
      } elseif ($request['typeofd'] == 7) {
        $pwdtype = 4;
      } elseif ($request['typeofd'] == 9) {
        $pwdtype = 5;
      }

      $string = $request['name'];
      $parts = explode(" ", $string);
      $lastname = '';

      foreach ($parts as $key => $str) {
        if ($key != 0) {
          $lastname .= $str;
        }
      }

      if ($request->has('cnic') && !empty($request->cnic)) {
        $pwdinfo = Pwdpinfo::updateOrCreate([
          'cnic' => $request['cnic']
        ], [
          'image' => $request['profilepic'],
          'user_id' => $uid,
          'firstname' => $parts[0],
          'lastname' => $lastname,
          'father_spouse_name' => $request['father_spouse_name'],
          'relationship' => $request['relationship'],
          'religion' => $request['religion'],
          'nationality' => $request['nationality'],
          'cnic' => $request['cnic'],
          'aboutcnic' => $request['cnic_belong'],
          'dob' => $request['dob'],
          'qualification' => $request['qualification'],
          'gender' => $request['gender'],
          'maritalstatus' => $request['maritalstatus'],
          'typeofd' => $pwdtype,
          'causeofd' => $request['causeofd'],
          'paddress' => $request['paddress'],
          'ppaddress' => $request['ppaddress'],
          'province' => $request['province'],
          'district' => $request['district'],
          'tehsil' => $request['tehsil'],
          'phone' => $request['phone'],
          'regdate' => '2021-09-30',
          'source' => 'service provider',
        ]);

        $pwd = DB::select("SELECT id from pwdpinfos where cnic = '$request->cnic'")[0]->id;

        $ch = $request['cnic'];
      } elseif ($request->has('crms') && !empty($request->crms)) {
        $pwdinfo = Pwdpinfo::updateOrCreate([
          'cnic' => $request['crms']
        ], [
          'image' => $request['profilepic'],
          'user_id' => $uid,
          'firstname' => $parts[0],
          'lastname' => $lastname,
          'father_spouse_name' => $request['father_spouse_name'],
          'relationship' => $request['relationship'],
          'religion' => $request['religion'],
          'nationality' => $request['nationality'],
          'cnic' => $request['crms'],
          'aboutcnic' => $request['cnic_belong'],
          'dob' => $request['dob'],
          'qualification' => $request['qualification'],
          'gender' => $request['gender'],
          'maritalstatus' => $request['maritalstatus'],
          'typeofd' => $pwdtype,
          'causeofd' => $request['causeofd'],
          'paddress' => $request['paddress'],
          'ppaddress' => $request['ppaddress'],
          'district' => $request['district'],
          'phone' => $request['phone'],
          'regdate' => $request['regdate'],
          'source' => 'service provider',
        ]);
        $pwd = DB::select("SELECT id from pwdpinfos where cnic = '$request->crms'")[0]->id;
        $ch = $request['crms'];
      }

      // if ($request->secure()) {
      //   try {
      //     $client     = new Client();
      //     $user_id       = $uid;
      //     $pwdcnic        = Pwdpinfo::where('user_id', $user_id)->first();
      //     $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
      //       'headers' => [
      //         'Accept' => 'application/json',
      //         'Content-Type' => 'application/json',
      //       ],
      //     ]);
      //     $da         = json_decode($response->getBody(), true);
      //     $autho      = $da['token'];
      //     $client1    = new Client();
      //     $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwdcnic->cnic;
      //     $headers    =   [
      //       'Authorization' => 'Bearer ' . $autho,
      //       'Content-Type' => 'application/json',
      //     ];
      //     $response1 = $client1->post($url, [
      //       'headers' => $headers,
      //     ]);
      //     $userDataStatusCode = $response1->getStatusCode();
      //     if ($userDataStatusCode == 200) {
      //       $pmt                        = json_decode($response1->getBody(), true);
      //       $pmtcode                    = $pmt['pmT_SCALED'];
      //       $assessmentreport           = Pwdpinfo::find($pwd);
      //       $assessmentreport->pmtscore = $pmtcode;
      //       $assessmentreport->update();
      //     }
      //   } catch (ClientException $e) {
      //     $response = $e->getResponse();
      //     $statusCode = $response->getStatusCode();
      //   }
      // }
      // $pwdinfo = Pwdpinfo::updateOrCreate([
      //     'cnic' => $request['cnic']
      // ],
      // [
      //     'image' => $request['profilepic'],
      //     'user_id' => $uid,
      //     'firstname' => $parts[0],
      //     'lastname' => $lastname,
      //     'father_spouse_name' => $request['father_spouse_name'],
      //     'relationship' => $request['relationship'],
      //     'religion' => $request['religion'],
      //     'nationality' => $request['nationality'],
      //     'cnic' => $request['cnic'],
      //     'aboutcnic' => $request['cnic_belong'],
      //     'dob' => $request['dob'],
      //     'qualification' => $request['qualification'],
      //     'gender' => $request['gender'],
      //     'maritalstatus' => $request['maritalstatus'],
      //     'typeofd' => $pwdtype,
      //     'causeofd' => $request['cause'],
      //     'paddress' => $request['paddress'],
      //     'ppaddress' => $request['ppaddress'],
      //     'district' => $request['district'],
      //     'phone' => '03000000000',
      //     'regdate' => $request['regdate'],
      // ]);

      // dd($pwdinfo);

      $profile = DB::select("SELECT id from adates where mboard_id = '$request->mboard_id' and boardnum = 'Board 0'")[0]->id;;


      $docform = Docform::updateOrCreate([
        'pwdpinfos_id' => $pwd
      ], [
        'pwdpinfos_id' => $pwd,
        'docprofile_id' => $profile,
        'boardnum' => 'Board 0',
        'board_id' => $request['mboard_id'],
        'boarddate' => $request['regdate'],
        'docfname' => auth()->user()->name,
        'doclname' => 'vendor',
        'docdate' => $request['regdate'],
        'prosthisis' => $request['prosthisis'],
        'pmdc' => $ch,
        'typeofd' => $request['typeofd'],
        'causeofd' => $request['causeofd'],
        'natureofd' => $request['natureofd'],
      ]);
      // dd($docform,$request->all());

      if ($request['typeofd'] == 10) {
        $regdep = 'Not Disabled';
      } elseif ($request['typeofd'] == 11) {
        $regdep = null;
      } else {
        $regdep = 'Disabled';
      }

      $assessment = Assessmentreport::updateOrCreate([
        'pwdpinfos_id' => $pwd
      ], [
        'pwdpinfos_id' => $pwd,
        'aprovince' => $request['province'],
        'adistrict' => $request['district'],
        'aboard' => $request['mboard_id'],
        'adate' => $request['regdate'],
        'regnum' => $na,
        'regb' => $request['regb'],
        'regn' => $request['regn'],
        'regdep' => $regdep,
        'fittowork' => $request['fittowork'],
        'fitjob' => $request['fitjob'],
        'prosthesis' => $request['prosthisis'],
        'dtraining' =>  $request['training'],
        'equipment' =>  $request['mequip'],
        'mtreatment' =>  $request['treat'],
        'cmdhq' =>  $request['cmdhq'],
        'cmdhqverified' =>  $request['cmdhqverified'],
        'vocationalm' =>  $request['vocationalm'],
        'vocationalmverified' =>  $request['vocationalmverified'],
        'technicalm' =>  $request['technicalm'],
        'technicalmverified' =>  $request['technicalmverified'],
        'swofficer' =>  $request['swofficer'],
        'swofficerverified' =>  $request['swofficerverified'],
      ]);
      // dd($user,$pwdinfo,$docform,$assessment,$request->all());

      return redirect()->route('consultantdoc.spconsultantindex', compact('aprovince', 'aboard', 'adistrict'));
    }
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    $roles = Role::pluck('name', 'name')->all();
    return view('serviceprovider.createserviceprovider', compact('roles'));
  }

  public function edit($id)
  {
    $user = User::find($id);
    $roles = Role::pluck('name', 'name')->all();
    $userRole = $user->roles->pluck('name', 'name')->all();
    return view('serviceprovider.editserviceprovideruser', compact('user', 'roles', 'userRole'));
  }
  public function serviceprovidercenter(Request $request, $id)
  {
    $user           =   User::find($id);
    $districts      =   DB::table('bdistricts')->get();
    $departments    =   DB::table('serprodepartments')->get();
    $centers        =   DB::table('serprocenters')->get();
    return view('serviceprovider.serviceprovidercenter', compact('id', 'centers', 'departments', 'districts', 'user'));
  }
  public function getcenterbydepartmentserviceprovider(Request $request)
  {
    $data['centers'] = DB::table('serprocenters')->where("department_id", $request->department_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  public function store_center_serviceprovider(Request $request)
  {
    DB::insert('insert into serviceproviders ( user_id,name,district_id, serprodepartment_id,serprocenter_id) values (?,?,?,?,?)', [$request->user_id, $request->name, $request->district, $request->department, $request->center]);
    return redirect('/serviceproviderusers');
  }

  public function baitulmaalfiller(Request $request)
  {
    $user_id = auth()->user()->id;
    // dd($user_id);
    $user = auth()->user()->board;
    $mboard = DB::select("SELECT name from mboards where id = $user")[0]->name;

    $province   = DB::connection('mysql5')->select('SELECT * FROM provinces');
    $division   = DB::connection('mysql5')->select('SELECT * FROM divisions');
    $district   = DB::connection('mysql5')->select('SELECT * FROM districts');
    $tehsil     = DB::connection('mysql5')->select('SELECT * FROM tehsils');
    $registerserviceprovider  = DB::connection('mysql5')
      ->table('users')
      ->where('users.source', 'like', '%serviceprovider-%' . $user_id . '%')
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('regforms')
          ->whereRaw('regforms.user_id = users.id');
      })
      ->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province_id) {
          $dat->province_id = $b->pname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division_id) {
          $dat->division_id = $b->divname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district_id) {
          $dat->district_id = $b->dname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($tehsil as $b) {
        if ($b->id == $dat->tehsil_id) {
          $dat->tehsil_id = $b->tname;
        }
      }
    }
    // form required

    $user       = $user_id;
    return view('serviceprovider.bmcreatelist', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }
  public function againregister(Request $request, $id)
  {
      $regform = DB::connection('mysql5')->table('regforms')->where('id', $id)->first();
      if (!$regform) {
          // If the record doesn't exist, return an error or redirect
          return redirect()->back()->with('error', 'Record not found.');
      }

      // Step 2: Insert the data into `oldregforms`
      $oldRegformData = (array) $regform;

      unset($oldRegformData['ddforwarddate']);
      unset($oldRegformData['deoforwarddate']);
      unset($oldRegformData['chequeuploaddate']);

      unset($oldRegformData['dgoffice']);
      unset($oldRegformData['acceptDecision']);
      unset($oldRegformData['deoacceptDecision']);
      unset($oldRegformData['comacceptDecision']);
      unset($oldRegformData['under']);

      unset($oldRegformData['dgverify']);

      unset($oldRegformData['zakatcheck']);

      unset($oldRegformData['forwardoptions']);

      unset($oldRegformData['ubldate']);

      unset($oldRegformData['confirm_delete']);

      unset($oldRegformData['delete_remarks']);

      unset($oldRegformData['transfer_remarks']);

      unset($oldRegformData['tnumber']);

      unset($oldRegformData['priority']);

      unset($oldRegformData['priorityremarks']);
      unset($oldRegformData['id']); // Remove the `id` column

      $oldRegformData['regform_id'] = $id;




      $oldRegformData['created_at'] = now(); // Update the created_at timestamp
      $oldRegformData['updated_at'] = now(); // Update the updated_at timestamp

      DB::connection('mysql5')->table('oldregforms')->insert($oldRegformData);

      // Step 3: Delete the record from `regforms`
      DB::connection('mysql5')->table('regforms')->where('id', $id)->delete();
      return redirect()->route('serviceprovider.regcreate', ['id' => $regform->id]);

  }

  public function oldbmregistered(Request $request)
  {
    $user_id = auth()->user()->id;
    $user = auth()->user()->board;
    $userDistrict = auth()->user()->district;
    $mboard = DB::select("SELECT name from mboards where id = $user")[0]->name;

    $province   = DB::connection('mysql5')->select('SELECT * FROM provinces');
    $division   = DB::connection('mysql5')->select('SELECT * FROM divisions');
    $district   = DB::connection('mysql5')->select('SELECT * FROM districts');
    $tehsil     = DB::connection('mysql5')->select('SELECT * FROM tehsils');
    $registerserviceprovider  = DB::connection('mysql5')
      ->table('users')
      ->where('users.district_id', '=', $userDistrict)
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('regforms')
          ->whereRaw('regforms.user_id = users.id');
      })
      ->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province_id) {
          $dat->province_id = $b->pname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division_id) {
          $dat->division_id = $b->divname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district_id) {
          $dat->district_id = $b->dname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($tehsil as $b) {
        if ($b->id == $dat->tehsil_id) {
          $dat->tehsil_id = $b->tname;
        }
      }
    }
    // form required

    $user       = $user_id;
    return view('serviceprovider.bmoldcreatelist', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }

  public function oldpwdregistered(Request $request)
  {
    $user_id      = auth()->user()->id;
    $user         = auth()->user()->board;
    $userDistrict = auth()->user()->district;
    // dd($user);
    $mboard     = DB::select("SELECT name from mboards where id = $user")[0]->name;
    $province   = DB::select('SELECT * FROM provinces');
    $division   = DB::select('SELECT * FROM divisions');
    $district   = DB::select('SELECT * FROM bdistricts');
    $tehsil     = DB::select('SELECT * FROM mboards');
    $registerserviceprovider  = DB::table('users')
      ->leftJoin('model_has_roles', 'model_has_roles.model_id', 'users.id')
      ->where('model_has_roles.model_type', 'App\Models\User')
      ->where('users.board', '=', $user)
      ->where('model_has_roles.role_id', '=', '15')
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })->orderBy('users.id', 'desc')
      ->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province) {
          $dat->province_id = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division) {
          $dat->division_id = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district_id = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($tehsil as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }

    $user = $user_id;
    return view('serviceprovider.pwdoldcreatelist', compact('registerserviceprovider', 'user_id', 'district'));
  }

  public function oldregbmuser()
  {
    $user_id = auth()->user()->id;
    $user = auth()->user()->board;
    $userDistrict = auth()->user()->district;
    $mboard = DB::select("SELECT name from mboards where id = $user")[0]->name;

    $province   = DB::connection('mysql5')->select('SELECT * FROM provinces');
    $division   = DB::connection('mysql5')->select('SELECT * FROM divisions');
    $district   = DB::connection('mysql5')->select('SELECT * FROM districts');
    $tehsil     = DB::connection('mysql5')->select('SELECT * FROM tehsils');
    $registerserviceprovider  = DB::connection('mysql5')
      ->table('users')
      ->where('users.district_id', '=', $userDistrict)
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('regforms')
          ->whereRaw('regforms.user_id = users.id');
      })
      ->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province_id) {
          $dat->province_id = $b->pname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division_id) {
          $dat->division_id = $b->divname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district_id) {
          $dat->district_id = $b->dname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($tehsil as $b) {
        if ($b->id == $dat->tehsil_id) {
          $dat->tehsil_id = $b->tname;
        }
      }
    }
    // form required

    $user       = $user_id;
    return view('serviceprovider.oldregbmuser', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }


  public function createbmuser(Request $request)
  {
    $provinces   = DB::connection('mysql5')->select('SELECT * FROM provinces');
    return view('serviceprovider.createbmuser', compact('provinces'));
  }
  public function registercopy(Request $request)
  {
    $data = DB::connection('mysql5')->select("SELECT * from users where cnic = $request->id and (tehsil_id is null or tehsil_id = 'N/A')");
    return response()->json($data);
  }
  public function whofillerlist(Request $request)
  {
    $user_id                            = auth()->user()->id;
    $serviceprovider                    = Serviceprovider::where('user_id', $user_id)->first();
    $serviceprovider_id                 = $serviceprovider->id;
    $serprofiller                       = new Serprofiller();
    $serprofiller->user_id              = $user_id;
    $serprofiller->serviceprovider_id   = $serviceprovider_id;
    $serprofiller->name                 = $request->name;
    $serprofiller->cnic                 = $request->cnic;
    $serprofiller->phone                = $request->phone;
    $serprofiller->district_id          = $request->district;
    $serprofiller->save();
    // form required
    $district   = DB::connection('mysql5')->select('SELECT * FROM districts');
    $tehsil     = DB::connection('mysql5')->select('SELECT * FROM tehsils');

    $user       = $user_id;
    return view('serviceprovider.bmcreatelist', compact('serprofiller', 'serviceprovider_id', 'user_id', 'district', 'tehsil'));
  }
  public function serviceprovider_regcreate(Request $request, $id)
  {

    $district = DB::connection('mysql5')->select('SELECT * FROM districts');
    $tehsil = DB::connection('mysql5')->select('SELECT * FROM tehsils');
    $users = DB::connection('mysql5')->select("SELECT * FROM users where id = '$id'")[0];
    $d = $users->district_id;
    $t = $users->tehsil_id;
    
    if (empty($t)) {
        return redirect()->back()
            ->withInput()
            ->with('status', 'Tehsil is not entered for this user.');
    }
    
    $dn = DB::connection('mysql5')->select("SELECT dname from districts where id = '$d' ")[0]->dname;
    $tn = DB::connection('mysql5')->select("SELECT tname from tehsils where id = '$t' ")[0]->tname;
    
    // Fixed: Added intval() to convert string to integer
    if ($d == '1' && ($t == '5' || $t == '1')) {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '1' or tehsil = '5' ) order by id desc limit 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // Fixed here
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $tehsil_sr = $dn . '/' . $tn . '-' . $reg;
    } elseif ($d == '1' && ($t == '4' || $t == '156')) {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '156' or tehsil = '4' ) order by id desc limit 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // Fixed here
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $tehsil_sr = $dn . '/' . $tn . '-' . $reg;
    } elseif ($d == '1') {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and tehsil = '$t' order by id desc limit 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // Fixed here
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $tehsil_sr = $dn . '/' . $tn . '-' . $reg;
    } else {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' order by id desc limit 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // Fixed here
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $tehsil_sr = $dn . '/' . $tn . '-' . $reg;
    }
    
    // Rest of your code continues...
    $user = $id;
    $cnic = $users->cnic;
    $client     = new Client(['verify' => false]);
    $headers = [
      'Accept' => 'application/json',
      'HEADER_APP_KEY' => '7e0d90d5716640db41228609840943e52ea320c7564ca759c9e698df09773227',
      'HEADER_API_KEY' => '79c67435a92f5831992a5d11f920bd9f',
      'Authorization' => 'Bearer {{token}}'
    ];
    $options = [
      'multipart' => [
        [
          'name' => 'cnic',
          'contents' => intval($cnic)
        ]
      ]
    ];
    
    try {
      $res = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
        'headers' => $headers,
        'multipart' => $options['multipart']
      ]);
      $data = json_decode($res->getBody());

      $zakatcheck = '1';
      try {
        $c = count($data->data);

        $d = $data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year;
      } catch (\Throwable $th) {
        $d = $data->data->releases_guzara_allowance[0]->complete_financial_year;
      }
      $date = Carbon::parse($d);
      $modifiedDate = $date->addYear();
      $dateOnly = $modifiedDate->format('Y-m-d');
    } catch (\Exception $ex) {
      if (isset($data)) {
        $zakatcheck = '1';
      } else {
        $zakatcheck = '0';
      }
    }
    $da = date('Y-m-d H:i:s');
    $matchcnic = DB::connection('mysql5')->table('regforms')->where('cnic', $cnic)->first();
    if (is_null($matchcnic)) {
    } else {
      $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($matchcnic->meeting_date)));
      if ($incrementedDate >= $da) {
        $comment = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $matchcnic->meeting_date . 'بیت المال ‌‌فنڈ لیـا ہے۔
            اب آپ بیت المال کے لیے دوبارہ تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
        return redirect()->route('serviceprovider.baitulmaalfiller')->with('status', $comment);
      }
    }
$dateOnly = null;

    $options = [
      'multipart' => [
        [
          'name' => 'cnic',
          'contents' => intval($cnic)

        ]
      ]
    ];
    try {
      $res = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
        'headers' => $headers,
        'multipart' => $options['multipart']
      ]);
      $data = json_decode($res->getBody());
      if (isset($data)) {
        $zakatcheck     = '1';
        try {
          $c = count($data->data);

          $d = $data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year;
        } catch (\Throwable $th) {
          $d = $data->data->releases_guzara_allowance[0]->complete_financial_year;
        }
        $date           = Carbon::parse($d);
        $modifiedDate   = $date->addYear();
        $dateOnly       = $modifiedDate->format('Y-m-d');
      }
    } catch (\Exception $ex) {
      if (isset($data)) {

        $zakatcheck = '1';
      } else {
        $zakatcheck = '0';
      }
    }
    $da = date('Y-m-d H:i:s');
    $matchcnic = DB::connection('mysql5')->table('regforms')->where('cnic', $cnic)->first();
    if (is_null($matchcnic)) {
    } else {
      $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($matchcnic->meeting_date)));
      if ($incrementedDate >= $da) {
        $comment = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $matchcnic->meeting_date . 'بیت المال ‌‌فنڈ لیـا ہے۔
        اب آپ بیت المال کے لیے دوبارہ تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
        return redirect()->route('serviceprovider.baitulmaalfiller')->with('status', $comment);
      }
    }
    if (empty($data->data)) {
      $status = 'You are eligible for BM services for this fiscal year';
      $temp = DB::connection('mysql5')->table('tempregforms')->where('user_id', '=', $user)->orderBy('id', 'asc')->first();

      if (is_null($temp)) {
        $temprelatives = [];
        $tempdisable = [];
        $tempeducation = [];
        $tempmarriage = [];
        $tempmedical = [];
      } else {
        $temprelatives = DB::connection('mysql5')->table('temprelatives')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->get();
        $tempdisable = DB::connection('mysql5')->table('tempdisableforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempeducation = DB::connection('mysql5')->table('tempeducationforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmarriage = DB::connection('mysql5')->table('tempmarriageforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmedical = DB::connection('mysql5')->table('tempmedicalforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        // dd($tempdisable);
      }
      $temp = json_decode(json_encode($temp), true);
      $relatives = json_decode(json_encode($temprelatives), true);
      $tempdisable = json_decode(json_encode($tempdisable), true);
      $tempeducation = json_decode(json_encode($tempeducation), true);
      $tempmarriage = json_decode(json_encode($tempmarriage), true);
      $tempmedical = json_decode(json_encode($tempmedical), true);

      return  view('serviceprovider.regformcreate', compact('users', 'district', 'tehsil', 'temprelatives', 'tempdisable', 'tempeducation', 'tempmarriage', 'tempmedical', 'temp', 'zakatcheck'))->with('status', $status);
    } elseif (!empty($dateOnly) && $dateOnly >= $da) {
      try {
        $c = count($data->data);
        $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year)));
        $message = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year . 'زکوٰۃ ‌‌فنڈ لیـا ہے۔
      اب آپ بیت المال کو تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
      } catch (\Throwable $th) {
        $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($data->data->releases_guzara_allowance[0]->complete_financial_year)));
        $message = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $data->data->releases_guzara_allowance[0]->complete_financial_year . 'زکوٰۃ ‌‌فنڈ لیـا ہے۔
      اب آپ بیت المال کو تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
      }

      return redirect()->route('serviceprovider.baitulmaalfiller')->with('status', $message);
    }
     else {
      $status = 'You are eligible for BM services for this fiscal year';
      $temp = DB::connection('mysql5')->table('tempregforms')->where('user_id', '=', $user)->orderBy('id', 'asc')->first();
      if (is_null($temp)) {
        $temprelatives = [];
        $tempdisable = [];
        $tempeducation = [];
        $tempmarriage = [];
        $tempmedical = [];
      } else {
        $temprelatives = DB::connection('mysql5')->table('temprelatives')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->get();
        $tempdisable = DB::connection('mysql5')->table('tempdisableforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempeducation = DB::connection('mysql5')->table('tempeducationforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmarriage = DB::connection('mysql5')->table('tempmarriageforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmedical = DB::connection('mysql5')->table('tempmedicalforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
      }
      $temp = json_decode(json_encode($temp), true);
      $relatives = json_decode(json_encode($temprelatives), true);
      $tempdisable = json_decode(json_encode($tempdisable), true);
      $tempeducation = json_decode(json_encode($tempeducation), true);
      $tempmarriage = json_decode(json_encode($tempmarriage), true);
      $tempmedical = json_decode(json_encode($tempmedical), true);


      return  view('serviceprovider.regformcreate', compact('users', 'district', 'tehsil', 'temprelatives', 'tempdisable', 'tempeducation', 'tempmarriage', 'tempmedical', 'temp', 'zakatcheck'))->with('status', $status);
    }
  }
  public function serviceprovider_rregcreate(Request $request, $id)
  {

    $district   = DB::connection('mysql5')->select('SELECT * FROM districts');
    $tehsil     = DB::connection('mysql5')->select('SELECT * FROM tehsils');
    $users      = DB::connection('mysql5')->select("SELECT * FROM regforms where id = '$id'")[0];
    $d          = $users->district;
    $t          = $users->tehsil;
    $dn         = DB::connection('mysql5')->select("SELECT dname  from districts where id = '$d' ")[0]->dname;
    $tn         = DB::connection('mysql5')->select("SELECT tname  from tehsils where id = '$t' ")[0]->tname;
    if ($d == '1' && ($t == '5' || $t == '1')) {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '1' or tehsil = '5' )  order by id desc limit 1")[0]->regn;
        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $tehsil_sr = $dn  . '/' . $tn . '-' . $reg;
    } elseif ($d == '1' && ($t == '4' || $t == '156')) {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '156' or tehsil = '4' ) order by id desc limit 1")[0]->regn;

        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $tehsil_sr = $dn . '/' . $tn . '-' . $reg;
    } elseif ($d == '1') {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and tehsil = '$t'  order by id desc limit 1")[0]->regn;
        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $tehsil_sr = $dn . '/' . $tn . '-' . $reg;
    } else {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d'  order by id desc limit 1")[0]->regn;
        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $tehsil_sr = $dn . '/' . $tn . '-' . $reg;
    }
    $user       = $id;
    $cnic       = $users->cnic;
    $client     = new Client(['verify' => false]);
    $headers = [
      'Accept' => 'application/json',
      'HEADER_APP_KEY' => '7e0d90d5716640db41228609840943e52ea320c7564ca759c9e698df09773227',
      'HEADER_API_KEY' => '79c67435a92f5831992a5d11f920bd9f',
      'Authorization' => 'Bearer {{token}}'
    ];
    $options = [
      'multipart' => [
        [
          'name' => 'cnic',
          'contents' => intval($cnic)
        ]
      ]
    ];
    try {
      $res = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
        'headers' => $headers,
        'multipart' => $options['multipart']
      ]);
      $data = json_decode($res->getBody());

      $zakatcheck = '1';
      try {
        $c = count($data->data);

        $d = $data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year;
      } catch (\Throwable $th) {
        $d = $data->data->releases_guzara_allowance[0]->complete_financial_year;
      }
      $date = Carbon::parse($d);
      $modifiedDate = $date->addYear();
      $dateOnly = $modifiedDate->format('Y-m-d');
    } catch (\Exception $ex) {
      if (isset($data)) {
        $zakatcheck = '1';
      } else {
        $zakatcheck = '0';
      }
    }
    $da = date('Y-m-d H:i:s');
    $matchcnic = DB::connection('mysql5')->table('regforms')->where('cnic', $cnic)->first();
    // dd($matchcnic);
    if (is_null($matchcnic)) {
    } else {
      $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($matchcnic->meeting_date)));
      if ($incrementedDate >= $da && $matchcnic->archiveapplications === null) {
        $comment = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $matchcnic->meeting_date . 'بیت المال ‌‌فنڈ لیـا ہے۔
            اب آپ بیت المال کے لیے دوبارہ تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
        return redirect()->route('serviceprovider.baitulmaalfiller')->with('status', $comment);
      }elseif(!empty($matchcnic)&&$matchcnic->archiveapplications =='1'){

        $message = 'آپ کی درخواست 6 ماہ سے پرانی ہے۔ سوشل ویلفیئر اور بیت المال کی پالیسی کے مطابق درخواست کا دوبارہ اندراج کریں۔';
        return redirect()->back()->with('showReRegistration', true)->with('message', $message)->with('matchid',$matchcnic->id);

    }
    }

    $options = [
      'multipart' => [
        [
          'name' => 'cnic',
          'contents' => intval($cnic)

        ]
      ]
    ];
    try {
      $res = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
        'headers' => $headers,
        'multipart' => $options['multipart']
      ]);
      $data = json_decode($res->getBody());
      if (isset($data)) {
        $zakatcheck     = '1';
        try {
          $c = count($data->data);

          $d = $data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year;
        } catch (\Throwable $th) {
          $d = $data->data->releases_guzara_allowance[0]->complete_financial_year;
        }
        $date           = Carbon::parse($d);
        $modifiedDate   = $date->addYear();
        $dateOnly       = $modifiedDate->format('Y-m-d');
      }
    } catch (\Exception $ex) {
      if (isset($data)) {

        $zakatcheck = '1';
      } else {
        $zakatcheck = '0';
      }
    }
    $da = date('Y-m-d H:i:s');
    $matchcnic = DB::connection('mysql5')->table('regforms')->where('cnic', $cnic)->first();
    if (is_null($matchcnic)) {
    } else {
      $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($matchcnic->meeting_date)));
      if ($incrementedDate >= $da && $matchcnic->archiveapplications === null) {
        $comment = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $matchcnic->meeting_date . 'بیت المال ‌‌فنڈ لیـا ہے۔
        اب آپ بیت المال کے لیے دوبارہ تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
        return redirect()->route('serviceprovider.baitulmaalfiller')->with('status', $comment);
      }elseif(!empty($matchcnic)&&$matchcnic->archiveapplications =='1'){
        $message = 'آپ کی درخواست 6 ماہ سے پرانی ہے۔ سوشل ویلفیئر اور بیت المال کی پالیسی کے مطابق درخواست کا دوبارہ اندراج کریں۔';
        return redirect()->route('serviceprovider.rregcreate')->with('showReRegistration', true)->with('message', $message)->with('id',$matchcnic->id);

    }
    }
    if (empty($data->data)) {
      $status = 'You are eligible for BM services for this fiscal year';
      $temp = DB::connection('mysql5')->table('tempregforms')->where('user_id', '=', $user)->orderBy('id', 'asc')->first();

      if (is_null($temp)) {
        $temprelatives = [];
        $tempdisable = [];
        $tempeducation = [];
        $tempmarriage = [];
        $tempmedical = [];
      } else {
        $temprelatives = DB::connection('mysql5')->table('temprelatives')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->get();
        $tempdisable = DB::connection('mysql5')->table('tempdisableforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempeducation = DB::connection('mysql5')->table('tempeducationforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmarriage = DB::connection('mysql5')->table('tempmarriageforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmedical = DB::connection('mysql5')->table('tempmedicalforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        // dd($tempdisable);
      }
      $temp = (array) $temp;
      $relatives = (array) $temprelatives;
      $tempdisable = (array) $tempdisable;
      $tempeducation = (array) $tempeducation;
      $tempmarriage = (array) $tempmarriage;
      $tempmedical = (array) $tempmedical;
      return  view('serviceprovider.regformcreate', compact('users', 'district', 'tehsil', 'temprelatives', 'tempdisable', 'tempeducation', 'tempmarriage', 'tempmedical', 'temp', 'zakatcheck'))->with('status', $status);
    } elseif ($dateOnly >= $da && $matchcnic->archiveapplications === null) {
      try {
        $c = count($data->data);
        $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year)));
        $message = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $data->data[$c - 1]->releases_guzara_allowance[0]->complete_financial_year . 'زکوٰۃ ‌‌فنڈ لیـا ہے۔
      اب آپ بیت المال کو تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
      } catch (\Throwable $th) {
        $incrementedDate = date('Y-m-d', strtotime('+1 year', strtotime($data->data->releases_guzara_allowance[0]->complete_financial_year)));
        $message = 'پالیسی کے مطابق ایک وقت میں ایک سروس زکوٰۃ یا بیت المال حاصل کی جا سکتی ہے۔ آپ نے تاریخ '  . $data->data->releases_guzara_allowance[0]->complete_financial_year . 'زکوٰۃ ‌‌فنڈ لیـا ہے۔
      اب آپ بیت المال کو تاریخ' . $incrementedDate . ' کے بعد اپلائی کر سکتے ہیں';
      }

      return redirect()->route('serviceprovider.baitulmaalfiller')->with('status', $message);
    }elseif(!empty($matchcnic)&&$matchcnic->archiveapplications =='1'){
      $message = 'آپ کی درخواست 6 ماہ سے پرانی ہے۔ سوشل ویلفیئر اور بیت المال کی پالیسی کے مطابق درخواست کا دوبارہ اندراج کریں۔';
      return redirect()->route('serviceprovider.rregcreate')->with('showReRegistration', true)->with('message', $message);

  }
     else {
      $status = 'You are eligible for BM services for this fiscal year';
      $temp = DB::connection('mysql5')->table('tempregforms')->where('user_id', '=', $user)->orderBy('id', 'asc')->first();
      if (is_null($temp)) {
        $temprelatives = [];
        $tempdisable = [];
        $tempeducation = [];
        $tempmarriage = [];
        $tempmedical = [];
      } else {
        $temprelatives = DB::connection('mysql5')->table('temprelatives')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->get();
        $tempdisable = DB::connection('mysql5')->table('tempdisableforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempeducation = DB::connection('mysql5')->table('tempeducationforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmarriage = DB::connection('mysql5')->table('tempmarriageforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmedical = DB::connection('mysql5')->table('tempmedicalforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
      }

      return  view('serviceprovider.regformcreate', compact('users', 'district', 'tehsil', 'temprelatives', 'tempdisable', 'tempeducation', 'tempmarriage', 'tempmedical', 'temp', 'zakatcheck'))->with('status', $status);
    }
  }

  public function serviceprovider_regsave(Request $request)
  {
    $endpoint = "https://bm.punjab.gov.pk/api/regformpostserviceprovider";
    $requestData = $request->all();
    $data = collect([])->merge($requestData)->all();
    $json_encode = json_encode($data);
    $client = new \GuzzleHttp\Client(['verify' => false]);
    $response = $client->request('POST', $endpoint, [
      'headers' => [
        'Content-Type' => 'application/json',
      ],
      'body' => $json_encode,
    ]);
    $statusCode = $response->getStatusCode();
    $pwds = $response->getBody();
    $responseArray = json_decode($pwds, true);
    return $responseArray;
    $results = $responseArray['data'];
    if ($results != []) {
      $responseCode = $responseArray['data'];
      return $responseCode;
    }
  }
  public function getDivision(Request $request)
  {
    $data['divisions'] = DB::connection('mysql5')
      ->table('divisions')
      ->where('province_id', $request->province_id)
      ->get(['divname', 'id']);
    return response()->json($data);
  }
  public function getDistrict(Request $request)
  {
    $data['districts'] = DB::connection('mysql5')
      ->table('districts')
      ->where('division_id', $request->division_id)
      ->get(['dname', 'id']);
    return response()->json($data);
  }
  public function getTehsil(Request $request)
  {
    $data['tehsils'] = DB::connection('mysql5')
      ->table('tehsils')
      ->where('district_id', $request->district_id)
      ->get(['tname', 'id']);
    return response()->json($data);
  }
  public function bmuserstore(Request $request)
  {
    $data = $request->validate(
      [
        'name' => ['required', 'string', 'max:255'],
        'cnic' => ['required', 'string', 'max:13'],
        'email' => ['nullable', 'string', 'email', 'max:255'],
        'contact' => ['required', 'string', 'max:11'],
        'province_id' => 'required',
        'division_id' => 'required',
        'district_id' => 'required',
        'tehsil_id' => 'required',
        'password' => ['required', 'string', 'min:8', 'confirmed'],
      ]
    );

    $role = 'user';

    $checkcnic = DB::connection('mysql5')->table('users')->where('cnic', $data['cnic'])->count();
    if ($checkcnic == 0) {
      # code...
      $dataForAPI = [
        'user_id' => auth()->user()->id,
        'name' => $data['name'],
        'cnic' => $data['cnic'],
        'email' => $data['email'],
        'contact' => $data['contact'],
        'province' => $data['province_id'],
        'division' => $data['division_id'],
        'district' => $data['district_id'],
        'tehsil' => $data['tehsil_id'],
        'role' => $role,
        'password' => $data['password'],
      ];
      $client     = new Client();
      $response   = $client->request('POST', 'https://bm.punjab.gov.pk/api/registerBMpwd', [
        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',
        ],
        'json' =>  $dataForAPI,
      ]);
      if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
        $body = $response->getBody()->getContents();
        return redirect('/serviceprovider/baitulmaalfiller');
      } else {
        return redirect('serviceprovider/createbmuser')->withInput()->withErrors(['server' => 'Server is not responding...!']);
      }
    } else {

      return redirect('/serviceprovider/baitulmaalfiller')->with('status', 'User already exist in system...!');
    }
  }
  public function bmarchivelist(){

    $user_id = auth()->user()->id;
    $province   = DB::connection('mysql5')->select('SELECT * FROM provinces');
    $division   = DB::connection('mysql5')->select('SELECT * FROM divisions');
    $district   = DB::connection('mysql5')->select('SELECT * FROM districts');
    $tehsil     = DB::connection('mysql5')->select('SELECT * FROM tehsils');
    $category     = DB::connection('mysql5')->select('SELECT * FROM category_id');


    $registerserviceprovider = DB::connection('mysql5')
    ->table('regforms')
    ->where('source', 'like', '%serviceprovider-%' . $user_id . '%') // Filtering source like users table
    ->where('archiveapplications', 1) // Adding condition for archiveapplications
    ->get();



    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district_id = $b->dname;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($category as $b) {
        if ($b->id == $dat->category) {
          $dat->category = $b->cname;
        }
      }
    }

    foreach ($registerserviceprovider as $dat) {
      foreach ($tehsil as $b) {
        if ($b->id == $dat->tehsil) {
          $dat->tehsil_id = $b->tname;
        }
      }
    }
    // form required

    $user       = $user_id;
    return view('serviceprovider.bmarchivelist', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));

  }
//   public function serviceprovider_regstore(Request $request)
//   {
//     $district = DB::connection('mysql5')->table('districts')->get();
//     $tehsil   = DB::connection('mysql5')->table('tehsils')->get();
//     $data = $request->validate([
//       'district' => '',
//       'tehsil' => '',
//       'user_id' => '',
//       'image' => '',
//       'category' => '',
//       'disable' =>  '',
//       'pcrdp' =>  '',
//       'applicantname' => '',
//       'fathername' => '',
//       'cnic' => '',
//       'contact' => '',
//       'dob' => '',
//       'agegroup' => '',
//       'gender' => '',
//       'address' => '',
//       'paddress' => '',
//       'yourincome' => '',
//       'parentincome' => '',
//       'affidavite' => '',
//       'service' => '',
//       'otherservice' => '',
//       'reg_date' => '',
//     ]);


//     $currentTimestamp       = date("Y-m-d H:i:s");
//     $data['reg_date']       = date('Y-m-d');
//     $data['category']       = $request->cat;

//     $data['created_at']     = $currentTimestamp;
//     $data['updated_at']     = $currentTimestamp;
//     $data['source']         = 'serviceprovider-' . auth()->user()->id;
//     $data['appdata']        = '3';

//     if ($data['service'] == 'Yes') {
//       $data['otherservice'] = json_encode($data['otherservice']);
//     } else {
//       $data['otherservice'] = null;
//     }
//     $image = DB::connection('mysql5')->select("SELECT id,image from tempregforms where user_id = $request->user_id");

//     $data['image'] = $image[0]->image;


//     if ($data['disable'] == 'Yes') {
//       $validatorp = Validator::make($request->all(), [
//         'regdt' => 'required',
//         'regd' => 'required',
//         'regb' => 'required',
//         'regn' => 'required',
//       ])->stopOnFirstFailure(true);
//       $pn =   'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
//       $data1 = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$pn'");
//       if (empty($data1)) {
//         return redirect()->back()->with('status', 'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for a disability certificate. If you have a disability certificate and your record is not found in the system, visit the above link and register your complaint there');
//       }

//       $data['pcrdp'] = 'PRCDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
//     } else {
//       $data['pcrdp'] = 'NO';
//     }
//     // Tehsil_sr
//     $bmu  = DB::connection('mysql5')->table('users')->where('id', $data['user_id'])->first();
//     $d = $bmu->district_id;
//     $t = $bmu->tehsil_id;
//     $dn = DB::connection('mysql5')->select("SELECT dname  from districts where id = '$d' ")[0]->dname;
//     $tn = DB::connection('mysql5')->select("SELECT tname  from tehsils where id = '$t' ")[0]->tname;

//     if ($d == '1' && ($t == '5' || $t == '1')) {
//       try {
//         $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '1' or tehsil = '5' )  order by id desc limit 1")[0]->regn;
//         $ex = explode("-", $regn);
//         $reg = $ex[1] + 1;
//       } catch (\Exception $ex) {
//         $reg = '1';
//       }
//       $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     } elseif ($d == '1' && ($t == '4' || $t == '156')) {
//       try {
//         $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '156' or tehsil = '4' ) order by id desc limit 1")[0]->regn;

//         $ex = explode("-", $regn);
//         $reg = $ex[1] + 1;
//       } catch (\Exception $ex) {
//         $reg = '1';
//       }
//       $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     } elseif ($d == '1') {
//       try {
//         $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and tehsil = '$t'  order by id desc limit 1")[0]->regn;
//         $ex = explode("-", $regn);
//         $reg = $ex[1] + 1;
//       } catch (\Exception $ex) {
//         $reg = '1';
//       }
//       $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     } else {
//       try {
//         $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d'  order by id desc limit 1")[0]->regn;
//         $ex = explode("-", $regn);
//         $reg = $ex[1] + 1;
//       } catch (\Exception $ex) {
//         $reg = '1';
//       }
//       $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     }
//     // end_tehsil_sr
//     // PMTCode
//     $client = new Client();

//     $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $da = json_decode($response->getBody(), true);
//     $autho = $da['token'];
//     $client1 = new Client();

//     $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC="' . $request->bmcnic . '"';

//     $headers = [
//       'Authorization' => 'Bearer ' . $autho,
//       'Content-Type' => 'application/json',
//     ];

//     $response1 = $client1->post($url, [
//       'headers' => $headers,
//     ]);

//     $pmt      = json_decode($response1->getBody(), true);
//     $pmtcode  = $pmt['pmT_SCALED'];
//     $data['pmtcode'] = $pmtcode;
//     // end_PMTcode

//     $regform  = DB::connection('mysql5')->table('regforms')->insert($data);
//     $regform  = DB::connection('mysql5')->table('regforms')->where('user_id', $data['user_id'])->first();
//     $regid    = $regform->id;
//     $name     = $regform->applicantname;
//     //SMS CODE
//     $datanum        = $request->contact;
//     $securityKey    = config('services.messagepitb.securityKey');
//     $dataNumber     = $datanum;
//     $smsText = 'آپ کی درخواست کامیابی کے ساتھ جمع کر دی گئی ہے۔ تصدیق اور منظوری کے بعد آپ کو مطلع کیا جائے گا';
//     $model  = array(
//       'phone_no'    => $dataNumber,
//       'sms_text'    => $smsText,
//       'sec_key'    => $securityKey,
//       'sms_language'    => 'urdu'
//     );
//     $post_string    = http_build_query($model);
//     $url = config('services.messagepitb.url');
//     $ch = curl_init();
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

//     $data1 = request()->validate([
//       'relatives.*.rname' => '',
//       'relatives.*.rrelation' => '',
//       'relatives.*.rage' => '',
//       'relatives.*.roccupation' => '',
//       'relatives.*.reducation' => '',
//       'relatives.*.rincome' => '',
//     ]);
//     if ($request->rname[0] != null) {
//       if (count($request->rname) > 0) {
//         foreach ($request->rname as $relatives => $v) {
//           $data1 = array(
//             'regform_id'    => $regform->id,
//             'rname'         => $request->rname[$relatives],
//             'rrelation'     => $request->rrelation[$relatives],
//             'rage'          => $request->rage[$relatives],
//             'roccupation'   => $request->roccupation[$relatives],
//             'reducation'    => $request->reducation[$relatives],
//             'rincome'       => $request->rincome[$relatives],
//             'source'        => 'serviceprovider-' . auth()->user()->id,
//             'appdata'       => '3',
//           );

//           $d = array();
//           array_push($d, $data1);
//           $data['regform_id'] = $regform->id;
//           DB::connection('mysql5')->table('relatives')->Insert($d);
//         }
//       }
//     }
//     if ($request->cat == '1') {
//       $dataedu = $request->validate([
//         'regform_id' => '',
//         'studentname' => '',
//         'studentcnic' => '',
//         'relation' => '',
//         'schoolname' => '',
//         'rollnumber' => '',
//         'challandate' => '',
//         'grade' => '',
//         'tmarks' => '',
//         'obmarks' => '',
//         'fcnic' => '',
//         'scnic' => '',
//         'fcnicback' => '',
//         'scnicback' => '',
//         'slip' => '',
//         'deathcerti' => '',
//         'disablecerti' => '',
//         'admcerti' => '',
//         'resultcard' => '',
//         'scholcerti' => '',
//         'hostelcerti' => '',
//         'nohostelcerti' => '',
//         'challanattachment' => '',

//       ]);
//       $reg = $image[0]->id;
//       $eduimages = DB::connection('mysql5')->select("SELECT fcnic,scnic,fcnicback,scnicback,slip,deathcerti,disablecerti,admcerti,resultcard,hostelcerti,nohostelcerti,challanattachment from tempeducationforms where regform_id = $reg");

//       $dataedu['regform_id'] = $regform->id;
//       $dataedu['fcnic']     = $eduimages[0]->fcnic;
//       $dataedu['scnic'] =  $eduimages[0]->scnic;
//       $dataedu['fcnicback'] = $eduimages[0]->fcnicback;
//       $dataedu['scnicback'] = $eduimages[0]->scnicback;
//       $dataedu['slip'] = $eduimages[0]->slip;
//       $dataedu['deathcerti'] = $eduimages[0]->deathcerti;
//       $dataedu['disablecerti'] = $eduimages[0]->disablecerti;
//       $dataedu['admcerti'] = $eduimages[0]->admcerti;
//       $dataedu['resultcard'] = $eduimages[0]->resultcard;
//       $dataedu['hostelcerti'] = $eduimages[0]->hostelcerti;
//       $dataedu['nohostelcerti'] = $eduimages[0]->nohostelcerti;
//       $dataedu['challanattachment'] = $eduimages[0]->challanattachment;
//       $dataedu['source'] = 'pwd-web-serviceprovider-' . auth()->user()->id;
//       $dataedu['appdata'] = '3';

//       $educationform = DB::connection('mysql5')->table('educationforms')->insert($dataedu);
//       return redirect('/serviceprovider/dashboard');
//     } elseif ($request->cat == '2') {
//       if ($request->cat == 2) {
//         $data1 = $request->validate([
//           'gender' => 'required|string|in:Female',
//         ]);
//       }
//       $datamarg = $request->validate([
//         'regform_id' => '',
//         'sourceofincome' => '',
//         'fgcnicnumber' => '',
//         'bridename' => '',
//         'bridecnic' => '',
//         'brideage' => '',
//         'groomname' => '',
//         'groomfathername' => '',
//         'groomcnic' => '',
//         'groomaddress' => '',
//         'income' => '',
//         'married' => '',
//         'margdate' => '',
//         'adate' => 'nullable|min:6|max:255|date|after_or_equal:today - 90 days| before_or_equal:today',
//         'regname' => '',
//         'regaddress' => '',
//         'nikahnama' => '',
//         'groomcnicfront' => '',
//         'groomcnicback' => '',
//         'bridecnicfront' => '',
//         'bridecnicback' => '',
//         'weddingcard' => '',
//         'pmtcode' => '',
//       ]);

//       $reg = $image[0]->id;
//       $marimages = DB::connection('mysql5')->select("SELECT nikahnama,groomcnicfront,groomcnicback,bridecnicfront,bridecnicback,weddingcard from tempmarriageforms where regform_id = $reg");
//       $datamarg['regform_id'] = $regform->id;
//       //nikahnama
//       $datamarg['nikahnama'] = $marimages[0]->nikahnama;
//       $datamarg['groomcnicfront'] = $marimages[0]->groomcnicfront;;
//       $datamarg['groomcnicback'] = $marimages[0]->groomcnicback;;
//       $datamarg['bridecnicfront'] = $marimages[0]->bridecnicfront;;
//       $datamarg['bridecnicback'] = $marimages[0]->bridecnicback;;
//       $datamarg['weddingcard'] = $marimages[0]->weddingcard;;
//       $datamarg['source'] = 'pwd-web-serviceprovider-' . auth()->user()->id;
//       $datamarg['appdata'] = '3';

//       $marriageform = DB::connection('mysql5')->table('marriageforms')->insert($datamarg);


//       return redirect('/serviceprovider/dashboard');
//     } elseif ($request->cat == '3') {
//       $datamed = $request->validate([
//         'regform_id' => '',
//         'residence' => '',
//         'houserent' => '',
//         'disease' => '',
//         'expensedetail' => '',
//         'treatmentfrom' => '',
//         'treatmentexpense' => '',
//         'name' => '',
//         'fname' => '',
//         'cnic' => '',
//         'address' => '',
//         'paddress' => '',
//         'relation' => '',
//         'fcnic' => '',
//         'fcnicback' => '',
//         'medicalreport' => '',

//       ]);

//       $reg = $image[0]->id;
//       $medimages = DB::connection('mysql5')->select("SELECT fcnic,fcnicback,medicalreport from tempmedicalforms where regform_id = $reg");
//       $datamed['regform_id'] = $regform->id;
//       $datamed['fcnic'] = $medimages[0]->fcnic;;


//       $datamed['fcnicback'] = $medimages[0]->fcnicback;;
//       $datamed['medicalreport'] = $medimages[0]->medicalreport;;
//       $datamed['source'] = 'pwd-web-serviceprovider-' . auth()->user()->id;
//       $datamed['appdata'] = '3';
//       $medicalform  = DB::connection('mysql5')->table('medicalforms')->insert($datamed);


//       return redirect('/serviceprovider/dashboard');
//     } elseif ($request->cat == '4' || $request->cat == '8') {

//       $datadis = $request->validate([
//         'regform_id' => '',
//         'residence' => '',
//         'houserent' => '',
//         'skill' => '',
//         'expensedetail' => '',
//         'need' => '',
//         'purpose' => '',
//         'property' => '',
//         'deathcerti' => '',
//         'disablecerti' => '',
//         'cnicfront' => '',
//         'backcnic' => '',
//         'needymedicalreport' => '',

//       ]);
//       $reg = $image[0]->id;
//       $medimages = DB::connection('mysql5')->select("SELECT deathcerti,disablecerti,cnicfront,backcnic,needymedicalreport from tempdisableforms where regform_id = $reg");


//       $datadis['regform_id'] = $regform->id;
//       $datadis['deathcerti'] = $medimages[0]->deathcerti;;

//       $datadis['disablecerti'] = $medimages[0]->disablecerti;;


//       $datadis['cnicfront'] = $medimages[0]->cnicfront;;


//       $datadis['backcnic'] = $medimages[0]->backcnic;;
//       $datadis['needymedicalreport'] = $medimages[0]->needymedicalreport;;



//       $datadis['source'] = 'serviceprovider-' . auth()->user()->id;
//       $datadis['appdata'] = '3';

//       $disableform = DB::connection('mysql5')->table('disableforms')->insert($datadis);
//       return redirect('/serviceprovider/dashboard');
//     }
//   }


public function serviceprovider_regstore(Request $request)
{
    $district = DB::connection('mysql5')->table('districts')->get();
    $tehsil   = DB::connection('mysql5')->table('tehsils')->get();
    $data = $request->validate([
        'district' => '',
        'tehsil' => '',
        'user_id' => '',
        'image' => '',
        'category' => '',
        'disable' => '',
        'pcrdp' => '',
        'applicantname' => '',
        'fathername' => '',
        'cnic' => '',
        'contact' => '',
        'dob' => '',
        'agegroup' => '',
        'gender' => '',
        'address' => '',
        'paddress' => '',
        'yourincome' => '',
        'parentincome' => '',
        'affidavite' => '',
        'service' => '',
        'otherservice' => '',
        'reg_date' => '',
    ]);

    $currentTimestamp = date("Y-m-d H:i:s");
    $data['reg_date'] = date('Y-m-d');
    $data['category'] = $request->cat;
    $data['created_at'] = $currentTimestamp;
    $data['updated_at'] = $currentTimestamp;
    $data['source'] = 'serviceprovider-' . auth()->user()->id;
    $data['appdata'] = '3';

    $duplicateCnic = DB::connection('mysql5')
    ->table('regforms')
    ->where('cnic', $request->cnic)
    ->exists();

    if ($duplicateCnic) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'CNIC already exists.');
    }

    if ($data['service'] == 'Yes') {
        $data['otherservice'] = json_encode($data['otherservice']);
    } else {
        $data['otherservice'] = null;
    }

    $image = DB::connection('mysql5')->select("SELECT id,image FROM tempregforms WHERE user_id = $request->user_id");
    $data['image'] = $image[0]->image;

    if ($data['disable'] == 'Yes') {
        $validatorp = Validator::make($request->all(), [
            'regdt' => 'required',
            'regd' => 'required',
            'regb' => 'required',
            'regn' => 'required',
        ])->stopOnFirstFailure(true);
        $pn = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        $data1 = DB::select("SELECT pwdpinfos_id FROM assessmentreports WHERE regnum = '$pn'");
        if (empty($data1)) {
            return redirect()->back()->with('status', 'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for a disability certificate. If you have a disability certificate and your record is not found in the system, visit the above link and register your complaint there');
        }
        $data['pcrdp'] = 'PRCDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    } else {
        $data['pcrdp'] = 'NO';
    }

    // Tehsil_sr - FIXED: Added intval() to convert string to integer
    $bmu = DB::connection('mysql5')->table('users')->where('id', $data['user_id'])->first();
    $d = $bmu->district_id;
    $t = $bmu->tehsil_id;
    $dn = DB::connection('mysql5')->select("SELECT dname FROM districts WHERE id = '$d'")[0]->dname;
    $tn = DB::connection('mysql5')->select("SELECT tname FROM tehsils WHERE id = '$t'")[0]->tname;

    if ($d == '1' && ($t == '5' || $t == '1')) {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn FROM regforms WHERE district = '$d' AND (tehsil = '1' OR tehsil = '5') ORDER BY id DESC LIMIT 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // FIXED HERE
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    } elseif ($d == '1' && ($t == '4' || $t == '156')) {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn FROM regforms WHERE district = '$d' AND (tehsil = '156' OR tehsil = '4') ORDER BY id DESC LIMIT 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // FIXED HERE
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    } elseif ($d == '1') {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn FROM regforms WHERE district = '$d' AND tehsil = '$t' ORDER BY id DESC LIMIT 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // FIXED HERE
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    } else {
        try {
            $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn FROM regforms WHERE district = '$d' ORDER BY id DESC LIMIT 1")[0]->regn;
            $ex = explode("-", $regn);
            $reg = intval($ex[1]) + 1; // FIXED HERE
        } catch (\Exception $ex) {
            $reg = '1';
        }
        $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    }

    // PMTCode
    $client = new Client();

    try {
        // 1. Authentication Request
        $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);

        $da = json_decode($response->getBody(), true);

        if (!isset($da['token'])) {
            throw new \Exception('Token not received from API');
        }

        $autho = $da['token'];

        // 2. PMT Score Request
        $client1 = new Client();

        $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC="' . $request->bmcnic . '"';

        $response1 = $client1->request('POST', $url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $autho,
                'Content-Type' => 'application/json',
            ],
        ]);

        $pmt = json_decode($response1->getBody(), true);

        $pmtcode = $pmt['pmT_SCALED'] ?? null;

        $data['pmtcode'] = $pmtcode;

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        $data['pmtcode'] = null;
        \Log::error('PMT API Request Error: ' . $e->getMessage());

    } catch (\Exception $e) {
        $data['pmtcode'] = null;
        \Log::error('PMT General Error: ' . $e->getMessage());
    }

    $regform = DB::connection('mysql5')->table('regforms')->insert($data);
    $regform = DB::connection('mysql5')->table('regforms')->where('user_id', $data['user_id'])->first();
    $regid = $regform->id;
    $name = $regform->applicantname;

    // SMS CODE
    $datanum = $request->contact;
    $securityKey = config('services.messagepitb.securityKey');
    $dataNumber = $datanum;
    $smsText = 'آپ کی درخواست کامیابی کے ساتھ جمع کر دی گئی ہے۔ تصدیق اور منظوری کے بعد آپ کو مطلع کیا جائے گا';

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
        if (isset($res_txt['status']) && $res_txt['status'] === 'success') {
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

    $data1 = request()->validate([
        'relatives.*.rname' => '',
        'relatives.*.rrelation' => '',
        'relatives.*.rage' => '',
        'relatives.*.roccupation' => '',
        'relatives.*.reducation' => '',
        'relatives.*.rincome' => '',
    ]);

    if ($request->rname[0] != null) {
        if (count($request->rname) > 0) {
            foreach ($request->rname as $relatives => $v) {
                $data1 = [
                    'regform_id' => $regform->id,
                    'rname' => $request->rname[$relatives],
                    'rrelation' => $request->rrelation[$relatives],
                    'rage' => $request->rage[$relatives],
                    'roccupation' => $request->roccupation[$relatives],
                    'reducation' => $request->reducation[$relatives],
                    'rincome' => $request->rincome[$relatives],
                    'source' => 'serviceprovider-' . auth()->user()->id,
                    'appdata' => '3',
                ];
                $d = [];
                array_push($d, $data1);
                $data['regform_id'] = $regform->id;
                DB::connection('mysql5')->table('relatives')->insert($d);
            }
        }
    }

    if ($request->cat == '1') {
        $dataedu = $request->validate([
            'regform_id' => '',
            'studentname' => '',
            'studentcnic' => '',
            'relation' => '',
            'schoolname' => '',
            'rollnumber' => '',
            'challandate' => '',
            'grade' => '',
            'tmarks' => '',
            'obmarks' => '',
            'fcnic' => '',
            'scnic' => '',
            'fcnicback' => '',
            'scnicback' => '',
            'slip' => '',
            'deathcerti' => '',
            'disablecerti' => '',
            'admcerti' => '',
            'resultcard' => '',
            'scholcerti' => '',
            'hostelcerti' => '',
            'nohostelcerti' => '',
            'challanattachment' => '',
        ]);

        $reg = $image[0]->id;
        $eduimages = DB::connection('mysql5')->select("SELECT fcnic,scnic,fcnicback,scnicback,slip,deathcerti,disablecerti,admcerti,resultcard,hostelcerti,nohostelcerti,challanattachment FROM tempeducationforms WHERE regform_id = $reg");

        $dataedu['regform_id'] = $regform->id;
        $dataedu['fcnic'] = $eduimages[0]->fcnic;
        $dataedu['scnic'] = $eduimages[0]->scnic;
        $dataedu['fcnicback'] = $eduimages[0]->fcnicback;
        $dataedu['scnicback'] = $eduimages[0]->scnicback;
        $dataedu['slip'] = $eduimages[0]->slip;
        $dataedu['deathcerti'] = $eduimages[0]->deathcerti;
        $dataedu['disablecerti'] = $eduimages[0]->disablecerti;
        $dataedu['admcerti'] = $eduimages[0]->admcerti;
        $dataedu['resultcard'] = $eduimages[0]->resultcard;
        $dataedu['hostelcerti'] = $eduimages[0]->hostelcerti;
        $dataedu['nohostelcerti'] = $eduimages[0]->nohostelcerti;
        $dataedu['challanattachment'] = $eduimages[0]->challanattachment;
        $dataedu['source'] = 'pwd-web-serviceprovider-' . auth()->user()->id;
        $dataedu['appdata'] = '3';

        $educationform = DB::connection('mysql5')->table('educationforms')->insert($dataedu);
        return redirect('/serviceprovider/dashboard');
    } elseif ($request->cat == '2') {
        if ($request->cat == 2) {
            $data1 = $request->validate([
                'gender' => 'required|string|in:Female',
            ]);
        }
        $datamarg = $request->validate([
            'regform_id' => '',
            'sourceofincome' => '',
            'fgcnicnumber' => '',
            'bridename' => '',
            'bridecnic' => '',
            'brideage' => '',
            'groomname' => '',
            'groomfathername' => '',
            'groomcnic' => '',
            'groomaddress' => '',
            'income' => '',
            'married' => '',
            'margdate' => '',
            'adate' => 'nullable|min:6|max:255|date|after_or_equal:today - 90 days|before_or_equal:today',
            'regname' => '',
            'regaddress' => '',
            'nikahnama' => '',
            'groomcnicfront' => '',
            'groomcnicback' => '',
            'bridecnicfront' => '',
            'bridecnicback' => '',
            'weddingcard' => '',
            'pmtcode' => '',
        ]);

        $reg = $image[0]->id;
        $marimages = DB::connection('mysql5')->select("SELECT nikahnama,groomcnicfront,groomcnicback,bridecnicfront,bridecnicback,weddingcard FROM tempmarriageforms WHERE regform_id = $reg");
        $datamarg['regform_id'] = $regform->id;
        $datamarg['nikahnama'] = $marimages[0]->nikahnama;
        $datamarg['groomcnicfront'] = $marimages[0]->groomcnicfront;
        $datamarg['groomcnicback'] = $marimages[0]->groomcnicback;
        $datamarg['bridecnicfront'] = $marimages[0]->bridecnicfront;
        $datamarg['bridecnicback'] = $marimages[0]->bridecnicback;
        $datamarg['weddingcard'] = $marimages[0]->weddingcard;
        $datamarg['source'] = 'pwd-web-serviceprovider-' . auth()->user()->id;
        $datamarg['appdata'] = '3';

        $marriageform = DB::connection('mysql5')->table('marriageforms')->insert($datamarg);
        return redirect('/serviceprovider/dashboard');
    } elseif ($request->cat == '3') {
        $datamed = $request->validate([
            'regform_id' => '',
            'residence' => '',
            'houserent' => '',
            'disease' => '',
            'expensedetail' => '',
            'treatmentfrom' => '',
            'treatmentexpense' => '',
            'name' => '',
            'fname' => '',
            'cnic' => '',
            'address' => '',
            'paddress' => '',
            'relation' => '',
            'fcnic' => '',
            'fcnicback' => '',
            'medicalreport' => '',
        ]);

        $reg = $image[0]->id;
        $medimages = DB::connection('mysql5')->select("SELECT fcnic,fcnicback,medicalreport FROM tempmedicalforms WHERE regform_id = $reg");
        $datamed['regform_id'] = $regform->id;
        $datamed['fcnic'] = $medimages[0]->fcnic;
        $datamed['fcnicback'] = $medimages[0]->fcnicback;
        $datamed['medicalreport'] = $medimages[0]->medicalreport;
        $datamed['source'] = 'pwd-web-serviceprovider-' . auth()->user()->id;
        $datamed['appdata'] = '3';
        $medicalform = DB::connection('mysql5')->table('medicalforms')->insert($datamed);
        return redirect('/serviceprovider/dashboard');
    } elseif ($request->cat == '4' || $request->cat == '8') {
        $datadis = $request->validate([
            'regform_id' => '',
            'residence' => '',
            'houserent' => '',
            'skill' => '',
            'expensedetail' => '',
            'need' => '',
            'purpose' => '',
            'property' => '',
            'deathcerti' => '',
            'disablecerti' => '',
            'cnicfront' => '',
            'backcnic' => '',
            'needymedicalreport' => '',
        ]);

        $reg = $image[0]->id;
        $medimages = DB::connection('mysql5')->select("SELECT deathcerti,disablecerti,cnicfront,backcnic,needymedicalreport FROM tempdisableforms WHERE regform_id = $reg");

        $datadis['regform_id'] = $regform->id;
        $datadis['deathcerti'] = $medimages[0]->deathcerti;
        $datadis['disablecerti'] = $medimages[0]->disablecerti;
        $datadis['cnicfront'] = $medimages[0]->cnicfront;
        $datadis['backcnic'] = $medimages[0]->backcnic;
        $datadis['needymedicalreport'] = $medimages[0]->needymedicalreport;
        $datadis['source'] = 'serviceprovider-' . auth()->user()->id;
        $datadis['appdata'] = '3';

        $disableform = DB::connection('mysql5')->table('disableforms')->insert($datadis);
        return redirect('/serviceprovider/dashboard');
    }
}
  public function pwdfiller(Request $request)
  {
    $user_id    = auth()->user()->id;
    $province   = DB::select('SELECT * FROM provinces');
    $division   = DB::select('SELECT * FROM divisions');
    $district   = DB::select('SELECT * FROM bdistricts');
    $tehsil     = DB::select('SELECT * FROM btehsils');
    $board      = DB::select('SELECT * FROM mboards');
    $registerserviceprovider  = DB::table('users')
      ->where('users.source', 'like', '%serviceprovider-%' . $user_id . '%')
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })
      ->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province) {
          $dat->province = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division) {
          $dat->division = $b->name;
        }
      }
    }

    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($board as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    $user       = $user_id;
    return view('serviceprovider.pwdcreatelist', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }

  public function idlepwdlist(Request $request)
  {
    $user_district      = auth()->user()->district;
    $user_id            = auth()->user()->id;
    $overall = Bdistrict::select('bdistricts.name as District')
      ->leftJoin('users', 'users.district', '=', 'bdistricts.id')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->where('bdistricts.id', $user_district)
      ->groupBy('bdistricts.name')
      ->selectRaw("
        COUNT(CASE
            WHEN users.softdel IS NOT NULL
            THEN users.id
        END) AS softdel,
        COUNT(CASE
            WHEN appointments.source LIKE CONCAT('%', 'reappoint', '%') AND users.softdel IS NULL
            THEN appointments.id
        END) AS reappoint,
        COUNT(CASE
            WHEN appointments.pwdpinfos_id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                AND appointments.ddate < NOW() AND users.softdel IS NULL
            THEN pwdpinfos.id
        END) AS expire_appointment,
        COUNT(CASE
            WHEN pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM appointments)
                AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM docforms)
                AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                AND pwdpinfos.created_at < DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
                AND users.softdel IS NULL
            THEN pwdpinfos.id
        END) AS appointment_not_schedule
    ")
      ->get();


    $registerserviceprovider = Bdistrict::select('bdistricts.name as District')
      ->leftJoin('users', 'users.district', '=', 'bdistricts.id')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->where('bdistricts.id', $user_district)
      ->whereNull('users.softdel')
      ->groupBy('bdistricts.name')
      ->selectRaw("
        COUNT(CASE
            WHEN appointments.pwdpinfos_id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                AND appointments.ddate < NOW()
            THEN pwdpinfos.id
        END) AS expire_appointment,
        COUNT(CASE
            WHEN pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM appointments)
                AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM docforms)
                AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                AND pwdpinfos.created_at < DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
            THEN pwdpinfos.id
        END) AS appointment_not_schedule
    ")
      ->get();

    return view('serviceprovider.pwdidlecount', compact('overall', 'registerserviceprovider', 'user_district'));
  }


  public function createpwduser(Request $request)
  {
    $provinces   = DB::select('SELECT * FROM provinces');
    return view('serviceprovider.regpwd', compact('provinces'));
  }

  public function pwdregistercopy(Request $request)
  {
    if ($request->type == 'cnic') {
      $data = DB::select("SELECT * from users where cnic = '$request->id' ");
    } else if ($request->type == 'crms') {
      $data = DB::select("SELECT * from users where crms = '$request->id' ");
    }
    return response()->json($data);
  }

  public function getpwdDivision(Request $request)
  {
    $data['divisions'] = DB::table('divisions')
      ->where('province_id', $request->province_id)
      ->get(['name', 'id']);
    return response()->json($data);
  }
  public function getpwdDistrict(Request $request)
  {
    $data['districts'] = DB::table('bdistricts')
      ->where('division_id', $request->division_id)
      ->get(['name', 'id']);
    return response()->json($data);
  }
  public function getpwdBoard(Request $request)
  {
    $data['boards'] = DB::table('mboards')
      ->where('bdistrict_id', $request->district_id)
      ->get(['name', 'id']);
    return response()->json($data);
  }

  protected function storepwduser(Request $request)
  {
    $existingUserCnicCount = User::where('cnic', $request->input('cnic'))->count();
    $existingUserCrmsCount = User::where('crms', $request->input('crms'))->count();
    $existinappointment = DB::table('pwdpinfos')
      ->where('cnic', $request->input('cnic'))
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('assessmentreports')
          ->whereRaw('pwdpinfos.id = assessmentreports.pwdpinfos_id');
      })
      ->count();

    if ($existinappointment == 1) {
      return redirect()->back()->with('message', "This user's certificate is already live. You can check this user's status by
      going to the PWDs tracking and searching with their CNIC.");
    }

    // dd($existinappointment);
    if ($existingUserCnicCount == 1) {
      $existingUser = User::where('cnic', $request->input('cnic'))->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })->count();
      if ($existingUser == 0) {
        $existUser = User::where('cnic', $request->input('cnic'))->first();
        $existUser->source = 'PWD-web-serviceprovider-' . auth()->user()->id;
        $existUser->update();
        $existingUser = Pwdpinfo::where('cnic', $request->input('cnic'))->whereExists(function ($query) {
          $query->select(DB::raw(1))
            ->from('appointments')
            ->whereRaw('appointments.pwdpinfos_id = pwdpinfos.id');
        })->count();
        if ($existingUser == 0) {
          return redirect('/serviceprovider/pwdpinfoslist')->with('message', 'PWD already exists in system and has completed their main registration.');
        } else {
          return redirect('/serviceprovider/pwdfiller');
        }
      } else {
        $existUser = User::where('cnic', $request->input('cnic'))->first();
        $existUser->source = 'PWD-web-serviceprovider-' . auth()->user()->id;
        $existUser->update();
        return redirect('/serviceprovider/pwdpinfoslist')->with('message', 'PWD already exists in system and has completed their main registration.');
      }
    }
    if ($existingUserCrmsCount == 1) {
      $existingUser = User::where('crms', $request->input('crms'))->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })->count();
      if ($existingUser == 0) {
        $existUser = User::where('crms', $request->input('crms'))->first();
        $existUser->source = 'PWD-web-serviceprovider-' . auth()->user()->id;
        $existUser->update();
        $existingUser = Pwdpinfo::where('crms', $request->input('crms'))->whereExists(function ($query) {
          $query->select(DB::raw(1))
            ->from('appointments')
            ->whereRaw('appointments.pwdpinfos_id = pwdpinfos.id');
        })->get();
        if ($existingUser == 0) {
          return redirect('/serviceprovider/pwdpinfoslist')->with('message', 'PWD already exists in system and has completed their main registration.');
        } else {
          return redirect('/serviceprovider/pwdfiller');
        }
      } else {
        $existUser = User::where('crms', $request->input('crms'))->first();
        $existUser->source = 'PWD-web-serviceprovider-' . auth()->user()->id;
        $existUser->update();
        return redirect('/serviceprovider/pwdpinfoslist')->with('message', 'PWD already exists in system and has completed their main registration.');
      }
    }

    $validator = Validator::make($request->all(), [
      'name'     => 'required',
      'cnic'     => ['unique:users', function ($attribute, $value, $fail) {
        $exists = DB::table('users')
          ->where('crms', $value)
          ->exists();

        if ($exists) {
          $fail('The ' . $attribute . ' has already been taken for CRMS For User Registration');
        }
      }],
      'crms'     => ['unique:users', function ($attribute, $value, $fail) {
        $exists = DB::table('users')
          ->where('cnic', $value)
          ->exists();

        if ($exists) {
          $fail('The ' . $attribute . ' has already been taken for CNIC For User Registration');
        }
      }],
      'province' => '',
      'division' => '',
      'district' => '',
      'board'    => '',
      'phoneno'  => '',
      'email'    => 'required|email|unique:users,email',
      'password' => 'required|same:confirm-password',
      'roles'    => 'required'
    ]);
    if ($validator->fails()) {
      return redirect()->back()->withErrors($validator)->withInput();
    }

    $input              = $request->all();




    if ($input['optr'] == 'optrcnic') {
      $input['crms'] = null;
      $checkcnic = User::where('cnic', $input['cnic'])->count();
      if ($checkcnic == 1) {
        $user = User::where('cnic', $input['cnic'])->first();
        $user = User::find($user->id);
        $user->name = $input['name'];
        $user->province = $input['province'];
        $user->division = $input['division'];
        $user->district = $input['district'];
        $user->board = $input['board'];
        $user->email = $input['email'];
        $user->phoneno = $input['phoneno'];
        $user->password  = Hash::make($input['password']);
        $user->source    = 'PWD-web-serviceprovider-' . auth()->user()->id;
        $user->update();
        $user->assignRole($request->input('roles'));
        return redirect()->route('serviceprovider.createpwdpinfos', [$user]);
      }
    } elseif ($input['optr'] == 'optrcrms') {
      $input['cnic'] = null;
      $checkcrms = User::where('crms', $input['crms'])->count();
      if ($checkcrms == 1) {
        $user = User::where('crms', $input['crms'])->first();
        $user = User::find($user->id);
        $user->name = $input['name'];
        $user->province = $input['province'];
        $user->division = $input['division'];
        $user->district = $input['district'];
        $user->board = $input['board'];
        $user->email = $input['email'];
        $user->phoneno = $input['phoneno'];
        $user->password  = Hash::make($input['password']);
        $user->source    = 'PWD-web-serviceprovider-' . auth()->user()->id;
        $user->update();
        $user->assignRole($request->input('roles'));
        return redirect()->route('serviceprovider.createpwdpinfos', [$user]);
      }
    } elseif ($input['optr'] == 'optrboth') {
      $checkboth = User::where('crms', $input['crms'])->orwhere('cnic', $input['cnic'])->count();
      if ($checkboth == 1) {
        $user = User::where('crms', $input['crms'])->orwhere('cnic', $input['cnic'])->first();
        $user = User::find($user->id);
        $user->name = $input['name'];
        $user->province = $input['province'];
        $user->division = $input['division'];
        $user->district = $input['district'];
        $user->board = $input['board'];
        $user->email = $input['email'];
        $user->phoneno = $input['phoneno'];
        $user->password  = Hash::make($input['password']);
        $user->source    = 'PWD-web-serviceprovider-' . auth()->user()->id;
        $user->update();
        $user->assignRole($request->input('roles'));
        return redirect()->route('serviceprovider.createpwdpinfos', [$user]);
      }
    }
    $input['password']  = Hash::make($input['password']);
    $input['source']    = 'serviceprovider-' . auth()->user()->id;
    $user               = User::create($input);
    $user->assignRole($request->input('roles'));

    return redirect()->route('serviceprovider.createpwdpinfos', [$user]);
  }

  public function pwdregistered(Request $request)
  {
    $user_id    = auth()->user()->id;
    $province   = DB::select('SELECT * FROM provinces');
    $division   = DB::select('SELECT * FROM divisions');
    $district   = DB::select('SELECT * FROM bdistricts');
    $tehsil     = DB::select('SELECT * FROM btehsils');
    $board      = DB::select('SELECT * FROM mboards');
    $registerserviceprovider  = DB::table('users')
      ->where('users.source', 'like', '%serviceprovider-%' . $user_id . '%')
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })
      ->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province) {
          $dat->province = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division) {
          $dat->division = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($board as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    $user       = $user_id;
    return view('serviceprovider.pwdcreatelist', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }

  public function createpwdpinfos(Request $request, $id)
  {
    $users = User::where('id', $id)->first();
    $pwdpinfos = DraftUser::where('user_id', $id)->first();

    if ($pwdpinfos != null) {

      if (!empty(json_decode($pwdpinfos->companyname, true))) {
        if (
          sizeof(json_decode($pwdpinfos->companyname)) >= 1 && json_decode($pwdpinfos->companyname)[0] != null ||
          sizeof(json_decode($pwdpinfos->jobtype)) >= 1 && json_decode($pwdpinfos->jobtype)[0] != null ||
          sizeof(json_decode($pwdpinfos->designation)) >= 1 && json_decode($pwdpinfos->designation)[0] != null ||
          sizeof(json_decode($pwdpinfos->jobfrom)) >= 1 && json_decode($pwdpinfos->jobfrom)[0] != null ||
          sizeof(json_decode($pwdpinfos->jobto)) >= 1 && json_decode($pwdpinfos->jobto)[0] != null
        ) {
          $experienceDataExists = true;
        } else {
          $experienceDataExists = false;
        }
      } else {
        $experienceDataExists = false;
      }
      if (!empty(json_decode($pwdpinfos->degreename, true))) {
        if (
          sizeof(json_decode($pwdpinfos->degreename)) >= 1 && json_decode($pwdpinfos->degreename)[0] != null ||
          sizeof(json_decode($pwdpinfos->uniname)) >= 1 && json_decode($pwdpinfos->uniname)[0] != null ||
          sizeof(json_decode($pwdpinfos->majorsub)) >= 1 && json_decode($pwdpinfos->majorsub)[0] != null ||
          sizeof(json_decode($pwdpinfos->grade)) >= 1 && json_decode($pwdpinfos->grade)[0] != null ||
          sizeof(json_decode($pwdpinfos->passingyear)) >= 1 && json_decode($pwdpinfos->passingyear)[0] != null
        ) {
          $educationDataExists = true;
        } else {
          $educationDataExists = false;
        }
      } else {
        $educationDataExists = false;
      }
    } else {
      $educationDataExists = false;
      $experienceDataExists = false;
    }

    $relationshipTypeFromDatabase = optional($pwdpinfos)->relationship;
    $genderTypeFromDatabase = optional($pwdpinfos)->gender;
    $travelFromDatabase = optional($pwdpinfos)->vehicle;

    return view('serviceprovider.pwdformcreate', compact('pwdpinfos', 'users', 'id', 'relationshipTypeFromDatabase', 'genderTypeFromDatabase', 'experienceDataExists', 'educationDataExists', 'travelFromDatabase'));
  }
  public function sessionbrowse(Request $request)
  {

    if (isset($request->license)) {
      $licenseFile = $request->file('license');
      if ($licenseFile) {
        $base64licenseFile = base64_encode(file_get_contents($licenseFile->getPathname()));
      } else {
        $base64licenseFile = $request->license;
      }
    } else {
      $base64licenseFile = NULL;
    }
    $request->session()->put('pwdpinfos_id', $request->pwdpinfos_id);
    $request->session()->put('users_id', $request->users_id);
    $request->session()->put('cnic', $request->cnic);
    $request->session()->put('firstname', $request->firstname);
    $request->session()->put('lastname', $request->lastname);
    $request->session()->put('relationship', $request->relationship);
    $request->session()->put('father_spouse_name', $request->father_spouse_name);
    $request->session()->put('gender', $request->gender);
    $request->session()->put('agegroup', $request->agegroup);
    $request->session()->put('dob', $request->dob);
    $request->session()->put('qualification', $request->qualification);
    $request->session()->put('maritalstatus', $request->maritalstatus);
    $request->session()->put('depfamily', $request->depfamily);
    $request->session()->put('religion', $request->religion);
    $request->session()->put('typeofd', $request->typeofd);
    $request->session()->put('causeofd', $request->causeofd);
    $request->session()->put('vehicle', $request->vehicle);
    $request->session()->put('license', $base64licenseFile);
    if ($request->vehicle == 'own') {
      if (isset($request->vehicle_own)) {
        $request->session()->put('vehicle_id', $request->vehicle_own);
      } else {
        $request->session()->put('vehicle_id', $request->vehicle_pulic);
      }
    }
    if ($request->vehicle == 'public') {
      if (isset($request->vehicle_pulic)) {
        $request->session()->put('vehicle_id', $request->vehicle_pulic);
      } else {
        $request->session()->put('vehicle_id', $request->vehicle_own);
      }
    }
    $request->session()->put('paddress', $request->paddress);
    $request->session()->put('ppaddress', $request->ppaddress);
    $request->session()->put('nationality', $request->nationality);
    $request->session()->put('province', $request->province);
    $request->session()->put('district', $request->district);
    $request->session()->put('tehsil', $request->tehsil);
    $request->session()->put('phone', $request->phone);
    $request->session()->put('regdate', $request->regdate);
    $request->session()->put('disabiltycnic', $request->disabiltycnic);
    $request->session()->put('aboutcnic', $request->aboutcnic);
    // Education
    $request->session()->put('uniname', $request->uniname);
    $request->session()->put('degreename', $request->degreename);
    $request->session()->put('majorsub', $request->majorsub);
    $request->session()->put('grade', $request->grade);
    $request->session()->put('passingyear', $request->passingyear);
    // job
    $request->session()->put('companyname', $request->companyname);
    $request->session()->put('jobtype', $request->jobtype);
    $request->session()->put('designation', $request->designation);
    $request->session()->put('jobfrom', $request->jobfrom);
    $request->session()->put('jobto', $request->jobto);
    // Experience
    $request->session()->put('experience', $request->experience);
    $request->session()->put('achivements', $request->achivements);
    $request->session()->put('suitablejob', $request->suitablejob);
    return view('serviceprovider.browse');
  }
  public function session(Request $request)
  {
    if (isset($request->license)) {
      $licenseFile = $request->file('license');
      if ($licenseFile) {
        $base64licenseFile = base64_encode(file_get_contents($licenseFile->getPathname()));
      } else {
        $base64licenseFile = $request->license;
      }
    } else {
      $base64licenseFile = NULL;
    }
    $request->session()->put('pwdpinfos_id', $request->pwdpinfos_id);
    $request->session()->put('users_id', $request->users_id);
    $request->session()->put('cnic', $request->cnic);
    $request->session()->put('firstname', $request->firstname);
    $request->session()->put('lastname', $request->lastname);
    $request->session()->put('relationship', $request->relationship);
    $request->session()->put('father_spouse_name', $request->father_spouse_name);
    $request->session()->put('gender', $request->gender);
    $request->session()->put('agegroup', $request->agegroup);
    $request->session()->put('dob', $request->dob);
    $request->session()->put('qualification', $request->qualification);
    $request->session()->put('maritalstatus', $request->maritalstatus);
    $request->session()->put('depfamily', $request->depfamily);
    $request->session()->put('religion', $request->religion);
    $request->session()->put('typeofd', $request->typeofd);
    $request->session()->put('causeofd', $request->causeofd);
    $request->session()->put('vehicle', $request->vehicle);
    $request->session()->put('license', $base64licenseFile);
    if ($request->vehicle == 'own') {
      if (isset($request->vehicle_own)) {
        $request->session()->put('vehicle_id', $request->vehicle_own);
      } else {
        $request->session()->put('vehicle_id', $request->vehicle_pulic);
      }
    }
    if ($request->vehicle == 'public') {
      if (isset($request->vehicle_pulic)) {
        $request->session()->put('vehicle_id', $request->vehicle_pulic);
      } else {
        $request->session()->put('vehicle_id', $request->vehicle_own);
      }
    }
    $request->session()->put('paddress', $request->paddress);
    $request->session()->put('ppaddress', $request->ppaddress);
    $request->session()->put('nationality', $request->nationality);
    $request->session()->put('province', $request->province);
    $request->session()->put('district', $request->district);
    $request->session()->put('tehsil', $request->tehsil);
    $request->session()->put('phone', $request->phone);
    $request->session()->put('regdate', $request->regdate);
    $request->session()->put('disabiltycnic', $request->disabiltycnic);
    $request->session()->put('aboutcnic', $request->aboutcnic);

    // Education

    $request->session()->put('uniname', $request->uniname);
    $request->session()->put('degreename', $request->degreename);
    $request->session()->put('majorsub', $request->majorsub);
    $request->session()->put('grade', $request->grade);
    $request->session()->put('passingyear', $request->passingyear);
    // job
    $request->session()->put('companyname', $request->companyname);
    $request->session()->put('jobtype', $request->jobtype);
    $request->session()->put('designation', $request->designation);
    $request->session()->put('jobfrom', $request->jobfrom);
    $request->session()->put('jobto', $request->jobto);
    // Experience
    $request->session()->put('experience', $request->experience);
    $request->session()->put('achivements', $request->achivements);
    $request->session()->put('suitablejob', $request->suitablejob);

    return view('serviceprovider.pwddoc1');
  }
  public function sessionimg(Request $request)
  {
    $request->session()->put('pwdpinfos_id', $request->pwdpinfos_id);
    $request->session()->put('users_id', $request->users_id);
    $request->session()->put('cnic', $request->cnic);
    $request->session()->put('firstname', $request->firstname);
    $request->session()->put('lastname', $request->lastname);
    $request->session()->put('relationship', $request->relationship);
    $request->session()->put('father_spouse_name', $request->father_spouse_name);
    $request->session()->put('gender', $request->gender);
    $request->session()->put('agegroup', $request->agegroup);
    $request->session()->put('dob', $request->dob);
    $request->session()->put('qualification', $request->qualification);
    $request->session()->put('maritalstatus', $request->maritalstatus);
    $request->session()->put('depfamily', $request->depfamily);
    $request->session()->put('religion', $request->religion);
    $request->session()->put('typeofd', $request->typeofd);
    $request->session()->put('causeofd', $request->causeofd);
    $request->session()->put('paddress', $request->paddress);
    $request->session()->put('ppaddress', $request->ppaddress);
    $request->session()->put('nationality', $request->nationality);
    $request->session()->put('province', $request->province);
    $request->session()->put('district', $request->district);
    $request->session()->put('tehsil', $request->tehsil);
    $request->session()->put('phone', $request->phone);
    $request->session()->put('regdate', $request->regdate);
    $request->session()->put('disabiltycnic', $request->disabiltycnic);
    $request->session()->put('aboutcnic', $request->aboutcnic);
    // Education
    $request->session()->put('uniname', $request->uniname);
    $request->session()->put('degreename', $request->degreename);
    $request->session()->put('majorsub', $request->majorsub);
    $request->session()->put('grade', $request->grade);
    $request->session()->put('passingyear', $request->passingyear);
    // job
    $request->session()->put('companyname', $request->companyname);
    $request->session()->put('jobtype', $request->jobtype);
    $request->session()->put('designation', $request->designation);
    $request->session()->put('jobfrom', $request->jobfrom);
    $request->session()->put('jobto', $request->jobto);
    // Experience
    $request->session()->put('experience', $request->experience);
    $request->session()->put('achivements', $request->achivements);
    $request->session()->put('suitablejob', $request->suitablejob);
    //   profile image
    $request->session()->put('image', $request->image);

    return view('serviceprovider.pwddocimg');
  }
  public function sessioncnicf(Request $request)
  {
    $request->session()->put('pwdpinfos_id', $request->pwdpinfos_id);
    $request->session()->put('users_id', $request->users_id);
    $request->session()->put('cnic', $request->cnic);
    $request->session()->put('firstname', $request->firstname);
    $request->session()->put('lastname', $request->lastname);
    $request->session()->put('relationship', $request->relationship);
    $request->session()->put('father_spouse_name', $request->father_spouse_name);
    $request->session()->put('gender', $request->gender);
    $request->session()->put('agegroup', $request->agegroup);
    $request->session()->put('dob', $request->dob);
    $request->session()->put('qualification', $request->qualification);
    $request->session()->put('maritalstatus', $request->maritalstatus);
    $request->session()->put('depfamily', $request->depfamily);
    $request->session()->put('religion', $request->religion);
    $request->session()->put('typeofd', $request->typeofd);
    $request->session()->put('causeofd', $request->causeofd);
    $request->session()->put('paddress', $request->paddress);
    $request->session()->put('ppaddress', $request->ppaddress);
    $request->session()->put('nationality', $request->nationality);
    $request->session()->put('province', $request->province);
    $request->session()->put('district', $request->district);
    $request->session()->put('tehsil', $request->tehsil);
    $request->session()->put('phone', $request->phone);
    $request->session()->put('regdate', $request->regdate);
    $request->session()->put('disabiltycnic', $request->disabiltycnic);
    $request->session()->put('aboutcnic', $request->aboutcnic);
    // Education
    $request->session()->put('uniname', $request->uniname);
    $request->session()->put('degreename', $request->degreename);
    $request->session()->put('majorsub', $request->majorsub);
    $request->session()->put('grade', $request->grade);
    $request->session()->put('passingyear', $request->passingyear);
    // job
    $request->session()->put('companyname', $request->companyname);
    $request->session()->put('jobtype', $request->jobtype);
    $request->session()->put('designation', $request->designation);
    $request->session()->put('jobfrom', $request->jobfrom);
    $request->session()->put('jobto', $request->jobto);
    // Experience
    $request->session()->put('experience', $request->experience);
    $request->session()->put('achivements', $request->achivements);
    $request->session()->put('suitablejob', $request->suitablejob);
    //   profile image
    $request->session()->put('image', $request->image);
    $request->session()->put('imagecnicf', $request->imagecnicf);
    //   Cnic front
    return view('serivceprovider.pwddoccnicf');
  }
  public function storepwdpinfos(Request $request)
  {
    $datapinfo = request()->validate([
      'cnic' => 'required',
      'firstname' => 'required',
      'lastname' => '',
      'relationship' => 'required',
      'father_spouse_name' => 'required',
      'gender' => 'required',
      'agegroup' => 'required',
      'dob' => 'required',
      'qualification' => 'required',
      'maritalstatus' => 'required',
      'depfamily' => 'required',
      'religion' => 'required',
      'typeofd' => 'required',
      'causeofd' => 'required',
      'vehicle' => 'required',
      'vehicle_id' => 'required',
      'paddress' => 'required',
      'ppaddress' => 'required',
      'nationality' => 'required',
      'district' => 'required',
      'province' => 'required',
      'tehsil' => 'required',
      'phone' => 'required',
      'regdate' => 'required',
      'disabilitycnic' => '',
      'aboutcnic' => '',

    ]);
    $pwdpinfo = new Pwdpinfo();
    $datapinfo['user_id'] = $request->users_id;
    // $us_sp            = User::find($datapinfo['user_id']);
    // $us_sp->source     = 'serviceprovider-' . auth()->user()->id;
    // $us_sp->update();
    if ($request->hasFile('image')) {
      $fileName = time() . $request->file('image')->getClientOriginalName();
      $datapinfo['image'] = $fileName;
      $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
    } else {
      $myimg = $request->image;
      $destinationPath = "uploads/profileimg/";
      $web_capture_part = explode(";base64,", $myimg);
      $image_type_aux = explode("image/", $web_capture_part[0]);
      $image_type = $image_type_aux[1];
      $image_base64 = base64_decode($web_capture_part[1]);
      $myimgName = uniqid() . '.png';

      $file = $destinationPath . $myimgName;
      file_put_contents($file, $image_base64);
      $datapinfo['image'] = $myimgName;
    }
    // webcam code for image end

    if ($request->hasFile('license')) {
      $fileName                       = time() . $request->file('license')->getClientOriginalName();
      $datapinfo['vehicledocstatus']  = $fileName;
      $request->file('license')->move(public_path('uploads/license/'), $fileName);
    } else if (isset($request->license)) {
      $base64String     = $request->license;
      $imageData        = base64_decode($base64String);
      $filename         = uniqid() . '.png';
      $destinationPath  = "uploads/license/";
      file_put_contents($destinationPath . $filename, $imageData);
      $datapinfo['vehicledocstatus'] = $filename;
    } else {
      $datapinfo['vehicledocstatus'] = NULL;
    }
    if (auth()->user()->hasRole('serviceprovider')) {
      $datapinfo['source'] = 'PWD-web-serviceprovider-' . auth()->user()->id;
    }
    $pwdpinfo = Pwdpinfo::create($datapinfo);
    // save PMTScore for new
    // if ($request->secure()) {
    //   try {
    //     $client     = new Client();
    //     $user_id       = $datapinfo['user_id'];
    //     $pwd        = Pwdpinfo::where('user_id', $user_id)->first();
    //     $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
    //       'headers' => [
    //         'Accept' => 'application/json',
    //         'Content-Type' => 'application/json',
    //       ],
    //     ]);
    //     $da         = json_decode($response->getBody(), true);
    //     $autho      = $da['token'];
    //     $client1    = new Client();
    //     $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
    //     $headers    =   [
    //       'Authorization' => 'Bearer ' . $autho,
    //       'Content-Type' => 'application/json',
    //     ];
    //     $response1 = $client1->post($url, [
    //       'headers' => $headers,
    //     ]);
    //     $userDataStatusCode = $response1->getStatusCode();
    //     if ($userDataStatusCode == 200) {
    //       $pmt                        = json_decode($response1->getBody(), true);
    //       $pmtcode                    = $pmt['pmT_SCALED'];
    //       $assessmentreport           = Pwdpinfo::find($pwd->id);
    //       $assessmentreport->pmtscore = $pmtcode;
    //       $assessmentreport->update();
    //     }
    //   } catch (ClientException $e) {
    //     $response = $e->getResponse();
    //     $statusCode = $response->getStatusCode();
    //     $assessmentreport           = Pwdpinfo::find($pwd->id);
    //     $assessmentreport->pmtscore = 'Cnic does not exits';
    //     $assessmentreport->update();
    //   }
    // }
    $uniname[] = json_decode($request->uniname);
    $degreename[] = json_decode($request->degreename);
    $majorsub[] = json_decode($request->majorsub);
    $grade[] = json_decode($request->grade);
    $passingyear[] = json_decode($request->passingyear);

    $dataedu = request()->validate([

      'pwdpedus.*.uniname' => '',
      'pwdpedus.*.degreename' => '',
      'pwdpedus.*.majorsub' => '',
      'pwdpedus.*.grade' => '',
      'pwdpedus.*.passingyear' => '',

    ]);

    if (count(json_decode($request->uniname)) > 0) {
      foreach (json_decode($request->uniname) as $pwdpedu => $v) {

        $dataedu = array(

          'pwdpinfos_id' => $pwdpinfo->id,

          'uniname' => json_decode($request->uniname)[$pwdpedu],

          'degreename' => json_decode($request->degreename)[$pwdpedu],

          'majorsub' => json_decode($request->majorsub)[$pwdpedu],

          'grade' => json_decode($request->grade)[$pwdpedu],

          'passingyear' => json_decode($request->passingyear)[$pwdpedu]

        );


        $d = array();

        array_push($d, $dataedu);
        //    dd($d);
        $dataedu['pwdpinfos_id'] = $pwdpinfo->id;

        Pwdpedu::Insert($d);
      }
    }

    $datajob = request()->validate([
      'pwdpjobs.*.companyname' => '',
      'pwdpjobs.*.jobtype' => '',
      'pwdpjobs.*.designation' => '',
      'pwdpjobs.*.jobfrom' => '',
      'pwdpjobs.*.jobto' => '',
    ]);


    if (count(json_decode($request->companyname)) > 0) {

      foreach (json_decode($request->companyname) as $pwdpjob => $v) {

        $datajob = array(

          'pwdpinfos_id' => $pwdpinfo->id,

          'companyname' => json_decode($request->companyname)[$pwdpjob],

          'jobtype' => json_decode($request->jobtype)[$pwdpjob],

          'designation' => json_decode($request->designation)[$pwdpjob],

          'jobfrom' => json_decode($request->jobfrom)[$pwdpjob],

          'jobto' => json_decode($request->jobto)[$pwdpjob],

        );


        $d = array();

        array_push($d, $datajob);

        $datajob['pwdpinfos_id'] = $pwdpinfo->id;

        Pwdpjob::Insert($d);
      }
    }

    $datajob2 = request()->validate([

      'experience' => '',
      'achivements' => '',
      'suitablejob' => '',

    ]);
    $datajob2['pwdpinfos_id'] = $pwdpinfo->id;

    $pwdpjob2s = Pwdpjob2::create($datajob2);
    $vdatafiles = request()->validate([

      'imagecnicf' => '',
      'imagecnicb' => '',
      'degreefile' => '',
      'certifile' => '',
      'expfile' => '',
    ]);

    // webcam cnic front
    if ($request->hasFile('imagecnicf')) {
      $fileName = time() . $request->file('imagecnicf')->getClientOriginalName();
      $vdatafiles['imagecnicf'] = $fileName;
      $request->file('imagecnicf')->move(public_path('/uploadfiles/cnic/'), $fileName);
    } elseif (request()->imagecnicf != '') {
      $myimg1 = $request->imagecnicf;

      $destinationPath1 = "uploadfiles/cnic/";

      $web_capture_part1 = explode(";base64,", $myimg1);
      $image_type_aux1 = explode("image/", $web_capture_part1[0]);
      $image_type1 = $image_type_aux1[1];

      $image_base641 = base64_decode($web_capture_part1[1]);
      $myimgName1 = uniqid() . '.png';

      $file1 = $destinationPath1 . $myimgName1;
      file_put_contents($file1, $image_base641);
      $vdatafiles['imagecnicf'] = $myimgName1;
    }
    //forcnic back start---------------------------------
    if ($request->hasFile('imagecnicb')) {
      $fileName = time() . $request->file('imagecnicb')->getClientOriginalName();
      $vdatafiles['imagecnicb'] = $fileName;
      $request->file('imagecnicb')->move(public_path('/uploadfiles/cnic/'), $fileName);
    } elseif (request()->imagecnicb != '') {
      $myimg2 = $request->imagecnicb;

      $destinationPath2 = "uploadfiles/cnic/";

      $web_capture_part2 = explode(";base64,", $myimg2);
      $image_type_aux2 = explode("image/", $web_capture_part2[0]);
      $image_type2 = $image_type_aux2[1];

      $image_base642 = base64_decode($web_capture_part2[1]);
      $myimgName2 = uniqid() . '.png';

      $file2 = $destinationPath2 . $myimgName2;
      file_put_contents($file2, $image_base642);
      $vdatafiles['imagecnicb'] = $myimgName2;
    }
    //b-form file start---------------------------------
    if ($request->hasFile('certifile')) {
      $fileName = time() . $request->file('certifile')->getClientOriginalName();
      $vdatafiles['certifile'] = $fileName;
      $request->file('certifile')->move(public_path('/uploadfiles/bform/'), $fileName);
    } elseif (request()->certifile != '') {
      $myimg3 = $request->certifile;

      $destinationPath3 = "uploadfiles/bform/";

      $web_capture_part3 = explode(";base64,", $myimg3);
      $image_type_aux3 = explode("image/", $web_capture_part3[0]);
      $image_type3 = $image_type_aux3[1];

      $image_base643 = base64_decode($web_capture_part3[1]);
      $myimgName3 = uniqid() . '.png';

      $file3 = $destinationPath3 . $myimgName3;
      file_put_contents($file3, $image_base643);
      $vdatafiles['certifile'] = $myimgName3;
    }
    //education file start---------------------------------
    //experience file start---------------------------------
    //
    if ($request->hasFile('degreefile')) {
      $fileName = time() . $request->file('degreefile')->getClientOriginalName();
      $vdatafiles['degreefile'] = $fileName;
      $request->file('degreefile')->move(public_path('/uploadfiles/education/'), $fileName);
    }

    if ($request->hasFile('expfile')) {
      $fileName = time() . $request->file('expfile')->getClientOriginalName();
      $vdatafiles['expfile'] = $fileName;
      $request->file('expfile')->move(public_path('/uploadfiles/experience/'), $fileName);
    }
    $vdatafiles['pwdpinfos_id'] = $pwdpinfo->id;
    Pwdpfile::insert($vdatafiles);
    //Delete draft user
    $user = $datapinfo['user_id'];

    $exists = DraftUser::where('user_id', $user)->count();
    if ($exists >= 1) {
      $exists = DraftUser::where('user_id', $user)->first();
      $drafuser = DraftUser::find($exists->id);
      $drafuser->delete();
    }
    $user_id = $user;
    return redirect()->route('appointment.create', compact('user_id'));
  }

  public function pwdpinfoslist(Request $request)
  {
    $user_id    = auth()->user()->id;
    $province   = DB::select('SELECT * FROM provinces');
    $division   = DB::select('SELECT * FROM divisions');
    $district   = DB::select('SELECT * FROM bdistricts');
    $tehsil     = DB::select('SELECT * FROM btehsils');
    $board      = DB::select('SELECT * FROM mboards');
    // $appointment = DB::select(DB::raw(1))->from('appointments.id as appointment, *');
    $registerserviceprovider  = DB::table('users')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->where('users.source', 'like', '%serviceprovider-%' . $user_id . '%')
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('appointments')
          ->whereRaw('pwdpinfos.id = appointments.pwdpinfos_id');
      })
      ->select('users.*', 'users.id as user_id', 'pwdpinfos.id as pwdpinfoid')
      ->get();

    // dd($registerserviceprovider);

    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province) {
          $dat->province = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division) {
          $dat->division = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($board as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    $user       = $user_id;
    return view('serviceprovider.pwdpinfoslist', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }

  public function notBookedAppointment(Request $request)
  {
    $user_id    = auth()->user()->id;
    $province   = DB::select('SELECT * FROM provinces');
    $division   = DB::select('SELECT * FROM divisions');
    $district   = DB::select('SELECT * FROM bdistricts');
    $tehsil     = DB::select('SELECT * FROM btehsils');
    $board      = DB::select('SELECT * FROM mboards');

    $registerserviceprovider  = DB::table('users')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->select(
        'users.*',
        'users.id as user_id',
        'pwdpinfos.*',
        'pwdpinfos.id as pwdpinfoid',
        DB::raw("count(case when (
                pwdpinfos.id not in (select pwdpinfos_id from appointments)
                and pwdpinfos.id not in (select pwdpinfos_id from docforms)
                and pwdpinfos.id not in (select pwdpinfos_id from assessmentreports)
                and pwdpinfos.created_at < DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
            ) then pwdpinfos.id end) as `Appointment not schedule`")
      )
      ->where('users.source', 'like', '%serviceprovider-%' . $user_id . '%')
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('appointments')
          ->whereRaw('pwdpinfos.id = appointments.pwdpinfos_id');
      })
      ->groupBy('users.id', 'pwdpinfos.id')
      ->get();

    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province) {
          $dat->province = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division) {
          $dat->division = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($board as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    $user       = $user_id;
    return view('serviceprovider.notBookedAppointment', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }

  public function oldpwdappointmentlist(Request $request)
  {
    $user         = auth()->user()->board;
    $userDistrict = auth()->user()->district;
    // dd($user);
    $mboard     = DB::select("SELECT * from mboards");
    $district   = DB::select('SELECT * FROM bdistricts');

    $registerserviceprovider  = DB::table('pwdpinfos')
      ->select('firstname', 'lastname', 'pwdpinfos.district', 'users.cnic', 'users.phoneno', 'users.board', 'user_id', 'pwdpinfos.id')
      ->leftJoin('users', 'pwdpinfos.user_id', 'users.id')
      ->where('users.district', '=', $userDistrict)
      ->where('users.board', '=', $user)
      ->whereNull('users.source')
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('appointments')
          ->whereRaw('appointments.pwdpinfos_id = pwdpinfos.id');
      })->orderBy('pwdpinfos.id', 'desc')
      ->get();

    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($mboard as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }

    // $user = $user_id;
    return view('serviceprovider.oldpwdAppointmentlist', compact('registerserviceprovider', 'district'));
  }

  public function bmuserstats(Request $request)
  {
    if (auth()->user()->hasRole('serviceprovider')) {
      $user_id = auth()->user()->id;
      $appdata = DB::connection('mysql5')->SELECT("SELECT `regforms`.`reg_date` AS `CombinedDates`,
          COUNT(DISTINCT (CASE WHEN (`users`.`id` = `regforms`.`user_id`) THEN `regforms`.`id` END)) AS `Registered`
          FROM `users`
          LEFT JOIN regforms ON regforms.user_id = users.id
          WHERE `users`.`source` LIKE '%serviceprovider-%{$user_id}%'
              AND EXISTS (
                  SELECT 1
                  FROM `regforms`
                  WHERE `regforms`.`user_id` = `users`.`id`
              )
              GROUP BY `CombinedDates`
              ORDER BY `CombinedDates` DESC;");
      $labels = array_column($appdata, 'CombinedDates');
      $data = array_column($appdata, 'Registered');

      return view('serviceprovider.bmuserstats', compact('appdata', 'labels', 'data'));
    } else {
      return redirect()->back();
    }
  }
  public function drtcstats()
  {
    if (auth()->user()->hasRole('serviceprovider')) {
      $user_id = auth()->user()->id;
      $appdata = DB::select("SELECT DATE(created_at) as CombinedDates,COUNT(id) as Registered from formdrtcs where user_id = $user_id group by CombinedDates,user_id order by CombinedDates desc");
      $labels = array_column($appdata, 'CombinedDates');
      $data = array_column($appdata, 'Registered');

      return view('serviceprovider.drtcstat', compact('appdata', 'labels', 'data'));
    } else {
      return redirect()->back();
    }
  }
  public function baitulmaalotplist(Request $request)
  {
    $user_id        = auth()->user()->id;
    $user_district  = auth()->user()->district;
    $listOtp        = DB::connection('mysql5')->SELECT("SELECT users.id, users.name as name, users.cnic,
    users.code as otp, users.status as otpVerified, users.contact as phoneno,
    users.created_at as created_at, users.updated_at, users.district_id
            FROM users
            left JOIN regforms ON regforms.user_id = users.id
            WHERE users.district_id = $user_district AND tehsil_id IS NOT NULL AND users.status IS NULL
                order by users.created_at desc");


    $arrayOtp = [];
    $districts = DB::connection('mysql5')->table('districts')->get();

    foreach ($listOtp as $otpVerify) {
      $data = [];

      if ($otpVerify->otpVerified == NULL) {

        $data['id']           = $otpVerify->id;
        $data['name']         = $otpVerify->name;
        $data['cnic']         = $otpVerify->cnic;
        $data['otp']          = $otpVerify->otp;
        foreach ($districts as $district) {
          if ($district->id == $otpVerify->district_id) {
            $data['district'] = $district->dname;
          }
        }
        $data['otpVerified']  = $otpVerify->otpVerified;
        $data['phoneno']      = $otpVerify->phoneno;
        $date = Carbon::parse($otpVerify->created_at);
        $dateOnly = $date->format('Y-m-d');
        $data['created_at']   = $dateOnly;
        $data['updated_at']   = $otpVerify->updated_at;
      }
      array_push($arrayOtp, $data);
    }
    return view('serviceprovider.baitulmaalotplist',  compact('arrayOtp'));
  }

  // DRTC
  public function drtcrequestfiller(Request $request)
  {
    $user_id    = auth()->user()->id;
    $province   = DB::select('SELECT * FROM provinces');
    $division   = DB::select('SELECT * FROM divisions');
    $district   = DB::select('SELECT * FROM bdistricts');
    $tehsil     = DB::select('SELECT * FROM btehsils');
    $board      = DB::select('SELECT * FROM mboards');



    $registerserviceprovider  = DB::table('users')
      ->leftjoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftjoin('formdrtcs', 'formdrtcs.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->where('formdrtcs.source', 'like', '%serviceprovider-%' . $user_id . '%')
      ->get();
    // dd($registerserviceprovider);

    foreach ($registerserviceprovider as $dat) {
      foreach ($province as $b) {
        if ($b->id == $dat->province) {
          $dat->province = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($division as $b) {
        if ($b->id == $dat->division) {
          $dat->division = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($board as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    $user       = $user_id;
    return view('serviceprovider.drtcreatelist', compact('registerserviceprovider', 'user_id', 'district', 'tehsil'));
  }
  public function createdrtcrequest(Request $request)
  {
    return view('serviceprovider.drtcwelcome');
  }
  public function drtcshow(Request $request)
  {
    $data = $request->validate([
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
    ]);
    $regnum       = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    $pwdpinfos_id = Assessmentreport::where('regnum', $regnum)->first('pwdpinfos_id');
    $pwdpinfos_id = $pwdpinfos_id->pwdpinfos_id;
    $user         = Pwdpinfo::where('id', $pwdpinfos_id)->first('user_id');
    $user         = $user->user_id;

    $appointments = Appointment::where('pwdpinfos_id', $pwdpinfos_id)->get();
    $docforms     = Docform::where('pwdpinfos_id', $pwdpinfos_id)->get();
    $provinces    = Province::get();
    $districts    = Bdistrict::get();
    $typeofds     = Typeofd::get();
    $types        = Type::get();
    $tehsils      = Tehsil::get();
    $natureofds   = Natureofd::get();
    $causeofds    = Causeofd::get();
    $natures      = Nature::get();
    $causes       = Cause::get();

    $pwdpinfos = Pwdpinfo::select(
      "pwdpinfos.id",
      "pwdpinfos.user_id",
      "pwdpinfos.image",
      "pwdpinfos.firstname",
      "pwdpinfos.lastname",
      "pwdpinfos.relationship",
      "pwdpinfos.father_spouse_name",
      "pwdpinfos.gender",
      "pwdpinfos.cnic",
      "pwdpinfos.dob",
      "pwdpinfos.qualification",
      "pwdpinfos.maritalstatus",
      "pwdpinfos.paddress",
      "pwdpinfos.ppaddress",
      "pwdpinfos.district",
      "pwdpinfos.phone",
      "pwdpinfos.regdate",

      "docforms.id as docform_id",
      "docforms.typeofd as docform_typeofd",
      "docforms.causeofd as docform_causeofd",
      "docforms.natureofd as docform_natureofd",
    )->join("docforms", "docforms.pwdpinfos_id", "=", "pwdpinfos.id")
      ->where('pwdpinfos.id', $pwdpinfos_id)
      ->get();

    $fittowork = 'No';
    $oldregnum = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';

    $za = DB::select(DB::raw("SELECT * FROM   assessmentreports WHERE regnum = '$regnum' "));
    $currentDateTime = Carbon::now();
    $newDateTime = Carbon::now()->subYears(5);

    foreach ($za as $za1) {
      $zain = DB::select(DB::raw("SELECT formdrtcs.id as fid,formdrtcs.pwdpinfos_id as fpwdpinfos_id,formdrtcs.user_id as fuser_id,formdrtcs.aid as faid,formdrtcs.name as fname,formdrtcs.tehsil_id as ftehsil_id,formdrtcs.district as fdistrict,formdrtcs.dname as fdname,formdrtcs.dfile as fdfile,formdrtcs.dincome as fdincome,formdrtcs.residence as fresidence,formdrtcs.accountn as faccountn,formdrtcs.accounthn as faccounthn,formdrtcs.accountr as faccountr,formdrtcs.gc as fgc,formdrtcs.gcp as fgcp,formdrtcs.afile as fafile,formdrtcs.status as fstatus,formdrtcs.swoname as fswoname,formdrtcs.swocnic as fswocnic,formdrtcs.swodesig as fswodesig,formdrtcs.swocon as fswocon,formdrtcs.swofile as fswofile,formdrtcs.remarks as fremarks,formdrtcs.lat as flat,formdrtcs.lon as flon,formdrtcs.status1 as fstatus1,formdrtcs.remarkd as fremarkd,formdrtcs.min as fmin,formdrtcs.swonamev as fmin,formdrtcs.created_at as fcreated_at,formdrtcs.md as md,assessmentreports.id as id,assessmentreports.pwdpinfos_id as pwdpinfos_id,assessmentreports.aprovince as aprovince,assessmentreports.adistrict as adistrict,assessmentreports.aboard as aboard,assessmentreports.adate as adate,assessmentreports.regnum as regnum,assessmentreports.regb as regb,assessmentreports.regn as regn,assessmentreports.regdep as regdep,assessmentreports.fittowork as fittowork,assessmentreports.fitjob as fitjob,assessmentreports.prosthesis as prosthesis,assessmentreports.dtraining as dtraining,assessmentreports.equipment as equipment,assessmentreports.mtreatment as mtreatment,assessmentreports.cmdhq as cmdhq,assessmentreports.cmdhqverified as cmdhqverified,assessmentreports.reasoncmdhq as reasoncmdhq,assessmentreports.vocationalm as vocationalm,assessmentreports.vocationalmverified as vocationalmverified,assessmentreports.reasonvocationalm as reasonvocationalm,assessmentreports.technicalm as technicalm,assessmentreports.technicalmverified as technicalmverified,assessmentreports.reasontechnicalm as reasontechnicalm,assessmentreports.swofficer as swofficer,assessmentreports.swofficerverified as swofficerverified,assessmentreports.reasonswofficer as reasonswofficer,assessmentreports.created_at as created_at,assessmentreports.updated_at as updated_at
      FROM   assessmentreports left join formdrtcs on formdrtcs.pwdpinfos_id = assessmentreports.pwdpinfos_id
      WHERE
      assessmentreports.pwdpinfos_id = '$za1->pwdpinfos_id' ORDER BY fid desc limit 1
      "));
    }
    if (empty($za)) {
      Session::flash('message');
      return redirect()->route('serviceprovider.createdrtcrequest');
    } else {
      foreach ($zain as $result1) {
        if ($result1->fstatus == null and $result1->fstatus1 == null and $result1->fid != null) {
          return redirect('serviceprovider.createdrtcrequest')->with('message', 'You Have Already Submitted  Your  Request and Request Is In Proccess.');
        }
        if ($result1->fittowork == 'No' && $result1->md   > '$newDateTime' && $result1->fstatus1   == 'Recommended') {

          Session::flash('message2');
          return redirect()->route('serviceprovider.drtcrequestfiller');
        } elseif ($result1->fittowork == 'No') {
          $pwdpinfos = DB::select("SELECT pwdpinfos.id as pid,pwdpinfos.user_id as puser_id,pwdpinfos.image as image,pwdpinfos.firstname as firstname,pwdpinfos.lastname as lastname,pwdpinfos.relationship as relationship,pwdpinfos.father_spouse_name as father_spouse_name,pwdpinfos.gender as gender,pwdpinfos.cnic as cnic,pwdpinfos.agegroup as agegroup,pwdpinfos.dob	 as dob,pwdpinfos.qualification	 as qualification,pwdpinfos.maritalstatus	 as maritalstatus,pwdpinfos.depfamily	 as depfamily,pwdpinfos.religion	 as religion	,docforms.typeofd	 as docform_typeofd,docforms.causeofd	 as docform_causeofd ,pwdpinfos.paddress	 as paddress,pwdpinfos.ppaddress	 as ppaddress ,pwdpinfos.nationality	 as nationality,pwdpinfos.district	 as district,pwdpinfos.phone	 as phone,pwdpinfos.regdate	 as regdate,pwdpinfos.created_at		 as pcreated_at	,pwdpinfos.updated_at		 as pupdated_at ,assessmentreports.id as id,assessmentreports.pwdpinfos_id as pwdpinfos_id,assessmentreports.aprovince as aprovince,assessmentreports.adistrict as adistrict,assessmentreports.aboard as aboard,assessmentreports.adate as adate,assessmentreports.regnum as regnum,assessmentreports.regb as regb,assessmentreports.regn as regn,assessmentreports.regdep as regdep,assessmentreports.fittowork as fittowork,assessmentreports.fitjob as fitjob,assessmentreports.prosthesis as prosthesis,assessmentreports.dtraining as dtraining,assessmentreports.equipment as equipment,assessmentreports.mtreatment as mtreatment,assessmentreports.cmdhq as cmdhq,assessmentreports.cmdhqverified as cmdhqverified,assessmentreports.reasoncmdhq as reasoncmdhq,assessmentreports.vocationalm as vocationalm,assessmentreports.vocationalmverified as vocationalmverified,assessmentreports.reasonvocationalm as reasonvocationalm,assessmentreports.technicalm as technicalm,assessmentreports.technicalmverified as technicalmverified,assessmentreports.reasontechnicalm as reasontechnicalm,assessmentreports.swofficer as swofficer,assessmentreports.swofficerverified as swofficerverified,assessmentreports.reasonswofficer as reasonswofficer,assessmentreports.created_at as created_at,assessmentreports.updated_at as updated_at,docforms.natureofd	 as docform_natureofd FROM pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
          left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          where assessmentreports.regnum = '$regnum'");
          return view('serviceprovider.drtccertificate', compact('pwdpinfos', 'tehsils', 'causeofds', 'typeofds', 'natureofds', 'docforms', 'appointments', 'provinces', 'districts', 'types', 'docforms', 'natures', 'causes', 'user'));
        } else {
          Session::flash('message1');
          return redirect()->route('serviceprovider.drtcrequestfiller');
        }
      }
    }
  }


  // #Enabled

  public function enabledrequestfiller(Request $request)
  {
    $user_id    = auth()->user()->id;
    $user       = auth()->user()->board;
    $mboard     = DB::select("SELECT name from mboards where id = $user")[0]->name;

    $district   = DB::connection('mysql5')->select('SELECT * FROM z_district');
    // die('in debugging dpmis enabled')
    $client     = new Client();
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $district = json_decode($response->getBody(), true);
    $district = $district['district'];
    $registerserviceprovider  = DB::connection('mysql5')
      ->table('users')
      ->where('users.source', 'like', '%serviceprovider-%' . $user_id . '%')
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwds')
          ->whereRaw('pwds.user_id = users.id');
      })
      ->orderBy('users.id', 'desc')->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $key => $b) {
        if ($b['id'] == $dat->district) {
          $dat->district = $b['dis_name'];
        }
      }
    }
    // form required
    $user       = $user_id;
    return view('serviceprovider.enabledcreatelist', compact('registerserviceprovider', 'user_id', 'district'));
  }
  public function pcrdpcheck(Request $request)
  {
    $regdt = $request['regdt'];
    $regd = $request['regd'];
    $regdi = str_replace('/', '-', $regd);
    $regb = $request['regb'];
    $regn = $request['regn'];
    if (str_contains($regn, '/')) {
      $regn = str_replace("/", "+", $regn);;
    } else {
      $regn = $regn;
    }

    $mention = 'PCRDP/' . $request['regdt'] . '/' . $regdi . '/' . $request['regb'] . '-PB-' . $regn;
    $Checkp  = Assessmentreport::where('regnum', $mention)->first();
    if ($Checkp == null) {
      return redirect()->route('serviceprovider.enabledrequestfiller')->with('success', 'INCORRECT PCRDP Number, If Your PCRDP No. Is Correct Then Complaint Here');
    } else {
      $pwdpinfos_id = $Checkp->pwdpinfos_id;
      $pwdp = Pwdpinfo::where('id', $pwdpinfos_id)->first();
      $data = DB::select("SELECT * FROM users where id = $pwdp->user_id ");
      $input = $this->validate($request, [
        'd_id' => '',
        'name' => '',
        'cnic' => '',
        'district' => '',
        'contact' => '',
        'mention' => '',
        'status' => '',
        'password' => '',

      ]);
      $ph = $data[0]->phoneno;
      $cn = $data[0]->cnic;
      $client     = new Client();
      $response   = $client->request('POST', 'https://enabled.punjab.gov.pk/api/check-users', [
        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',
        ],
        'json' => [
          'cn' => $cn,
          'ph' => $ph,
          'mention' => $mention,
        ],
      ]);
      $ch = json_decode($response->getBody());

      if ($ch[0]->exist == 1) {
        return redirect()->route('serviceprovider.enabledrequestfiller')->with('success', 'Something went wrong , Kindly correct your phone no from');
      } else {
        $input['d_id']      = 'SWD-' . $data[0]->cnic;
        $input['name']      = $data[0]->name;
        $input['cnic']      = $data[0]->cnic;
        $input['district']  = $data[0]->district;
        $input['contact']   = $data[0]->phoneno;
        $input['mention']   = $mention;
        $input['source']    = 'serviceprovider-' . auth()->user()->id;
        $input['status']    = '1';
        $input['roles']    = 'user';
        $input['password']  = $data[0]->password;
        $client     = new Client();
        $response   = $client->request('POST', 'https://enabled.punjab.gov.pk/api/enabled/saveuser', [
          'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
          ],
          'json' => [
            'input' => $input,
          ],
        ]);
        $pwds = json_decode($response->getBody());
        return redirect()->route('serviceprovider.enabledrequestfiller');
      }
    }
  }

  public function enabledrequestcreate(Request $request, $id)
  {
    $client       = new Client();
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/types', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $types = json_decode($response->getBody(), true);
    $type         = $types['types'];
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/causes', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $causes = json_decode($response->getBody(), true);
    $cause        = $causes['causes'];
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/natures', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $natures = json_decode($response->getBody(), true);
    $nature       = $natures['natures'];
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $districts = json_decode($response->getBody(), true);
    $districts    = $districts['district'];
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $tehsils      = json_decode($response->getBody(), true);
    $tehsils     = $tehsils['tehsil'];
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getprovince', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $provinces      = json_decode($response->getBody(), true);
    $provinces     = $provinces['district'];
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/user/' . $id, [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $user = json_decode($response->getBody(), true);
    $user         = $user['user'];
    $user_id      = $id;
    $pcrdpno      = $user[0]['mention'];
    $assement     = Assessmentreport::where('regnum', $pcrdpno)->first();
    $pw           = $assement->pwdpinfos_id;
    $data         = DB::SELECT("SELECT pwdpinfos.user_id, pwdpinfos.image, pwdpinfos.province, pwdpinfos.district, pwdpinfos.tehsil, pwdpinfos.firstname,  pwdpinfos.lastname, pwdpinfos.dob, pwdpinfos.gender, pwdpinfos.father_spouse_name, pwdpinfos.cnic, pwdpinfos.phone, pwdpinfos.paddress, pwdpinfos.ppaddress, docforms.typeofd, docforms.causeofd, docforms.natureofd from pwdpinfos left join docforms on pwdpinfos.id = docforms.pwdpinfos_id where pwdpinfos.id = $pw");
    $info    = $data;
    $typeofd = $info[0]->typeofd;
    $id = $info[0]->user_id;

    $typeproduct = DB::connection('mysql5')->SELECT("SELECT products.name, products.id, products_type.products_id from products left join products_type on products.id = products_type.products_id  where products_type.type_id = $typeofd and products.id in (SELECT category from productinfos where dgverify = 'verified' and status ='1')");
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/productbytype/' . $typeofd, [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $typeproduct = json_decode($response->getBody(), true);
    $typeproduct         = $typeproduct['typeproduct'];
    return view('serviceprovider.enabledpwdcreate', compact('info', 'type', 'cause', 'nature', 'typeproduct', 'districts', 'user', 'tehsils', 'provinces', 'user_id', 'pcrdpno'));
  }


//   public function enabledrequeststore(Request $request, $user_id)

//   {
//     $detaildata = request()->validate([
//       'id'          => '',
//       'user_id'     => '',
//       'd_id'        => '',
//       'image'       => '',
//       'mention'     => '',
//       'fullname'    => 'required',
//       'dob'         => '',
//       'age'         => '',
//       'gender'      => 'required',
//       'fname'       => 'required',
//       'contact'     => ['required', 'max:11'],
//       'email'       => '',
//       'dtype'       => '',
//       'dcause'      => '',
//       'dnature'     => '',
//       'raddress'    => 'required',
//       'paddress'    => 'required',
//       'district'    => '',
//       'province'    => '',
//       'tehsil'      => '',
//       'cnic'        => ['required', 'max:13'],
//       'status'      => '',
//       'comments'    => '',
//       'product'     => 'required',
//       'postalcode'  => 'required',
//       'enabledate'  => '',
//       'addition'    => 'required',
//       'productcomments' => '',
//       'occupation'  => 'required',
//       'income'      => 'required',
//       'swoname'     => '',
//     ]);


//     $dateTime1      = new DateTime();
//     $date1          = $dateTime1->format('Y-m-d H:i:s');
//     $time1          = $dateTime1->format('H:i:s');

//     // PMT Code Start
//     $client   = new Client();
//     $response = $client->request('GET', 'https://dpmis.punjab.gov.pk/api/enable/pmtcode/' . $request->cnic, [

//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $da       = json_decode($response->getBody(), true);
//     $pmtcode  = $da['pmtcode'];
//     // PMT Code END

//     $now                  = new DateTime();
//     $date                 = new DateTime($request->dob);
//     $interval             = $now->diff($date);
//     $detaildata['age']    = $interval->y;
//     if (str_contains($request->image, "data:image/png;base64,")) {
//       $myimg              = $request->image;
//       $destinationPath    = public_path("/uploads/profileimage/");
//       $web_capture_part   = explode(";base64,", $myimg);
//       $image_type_aux     = explode("image/", $web_capture_part[0]);
//       $image_base64       = base64_decode($web_capture_part[1]);
//       $myimgName          = uniqid() . '.png';
//       $file               = $destinationPath . $myimgName;
//       file_put_contents($file, $image_base64);
//       $detaildata['image'] = $myimgName;
//     }
//     $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/user/' . $user_id, [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $user                   = json_decode($response->getBody(), true);
//     $user                   = $user['user'];
//     $detaildata['d_id']     = $user[0]['d_id'];
//     $detaildata['user_id']  = $user_id;

//     $client       = new Client();
//     $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/types', [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $types = json_decode($response->getBody(), true);
//     $type         = $types['types'];
//     foreach ($type as $index => $ty) {
//       if ($type[$index]['name']  = $request->dtype) {
//         $detaildata['dtype'] = $type[$index]['id'];
//       }
//     }
//     $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/causes', [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $causes = json_decode($response->getBody(), true);
//     $cause        = $causes['causes'];
//     foreach ($cause as $index => $ty) {
//       if ($cause[$index]['name']  = $request->dtype) {
//         $detaildata['dcause'] = $cause[$index]['id'];
//       }
//     }
//     $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/natures', [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $natures = json_decode($response->getBody(), true);
//     $nature       = $natures['natures'];
//     foreach ($nature as $index => $ty) {
//       if ($nature[$index]['name']  = $request->dtype) {
//         $detaildata['dnature'] = $nature[$index]['id'];
//       }
//     }

//     if ($request->province != NULL) {
//       $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getprovince', [
//         'headers' => [
//           'Accept' => 'application/json',
//           'Content-Type' => 'application/json',
//         ],
//       ]);
//       $provinces      = json_decode($response->getBody(), true);
//       $provinces     = $provinces['district'];
//       foreach ($provinces as $index => $ty) {
//         if ($provinces[$index]['pname']  = $request->province) {
//           $detaildata['province'] = $provinces[$index]['id'];
//         }
//       }
//     } else
//       $detaildata['province'] = NULL;

//     if ($request->tehsil != NULL) {
//       $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata', [
//         'headers' => [
//           'Accept' => 'application/json',
//           'Content-Type' => 'application/json',
//         ],
//       ]);
//       $tehsils      = json_decode($response->getBody(), true);
//       $tehsils     = $tehsils['tehsil'];
//       foreach ($tehsils as $index => $ty) {
//         if ($tehsils[$index]['tehsil_name']  = $request->tehsil) {
//           $detaildata['tehsil'] = $tehsils[$index]['id'];
//         }
//       }
//     } else
//       $detaildata['tehsil'] = NULL;

//     $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict', [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//     ]);
//     $districts = json_decode($response->getBody(), true);
//     $districts    = $districts['district'];
//     foreach ($districts as $index => $ty) {
//       if ($districts[$index]['dis_name']  = $request->district) {
//         $detaildata['district'] = $districts[$index]['id'];
//       }
//     }
//     $client     = new Client();
//     $response   = $client->request('POST', 'https://enabled.punjab.gov.pk/api/enabled/pwdstore', [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//       'json' => [
//         'user_id'     => $detaildata['user_id'],
//         'd_id'        => $detaildata['d_id'],
//         'image'       => $detaildata['image'],
//         'mention'     => $request['mention'],
//         'fullname'    => $request['fullname'],
//         'dob'         => $request['dob'],
//         'age'         => $detaildata['age'],
//         'gender'      => $request['gender'],
//         'fname'       => $request['fname'],
//         'contact'     => $request['contact'],
//         'email'       => $request['email'],
//         'pmtcode'     => $pmtcode,
//         'dtype'       => $detaildata['dtype'],
//         'dcause'      => $detaildata['dcause'],
//         'dnature'     => $detaildata['dnature'],
//         'raddress'    => $request['raddress'],
//         'paddress'    => $request['paddress'],
//         'district'    => $detaildata['district'],
//         'province'    => $detaildata['province'],
//         'tehsil'      => $detaildata['tehsil'],
//         'cnic'        => $request['cnic'],
//         'created_at'  => Carbon::now(),
//       ],
//     ]);
//     $pwddata = json_decode($response->getBody());
//     $pwdcnic = $request['cnic'];
//     $pwd_id = $pwddata->enablepwd->id;
//     $response   = $client->request('POST', 'https://enabled.punjab.gov.pk/api/enabled/pwdproductstore', [
//       'headers' => [
//         'Accept' => 'application/json',
//         'Content-Type' => 'application/json',
//       ],
//       'json' => [
//         'user_id' => $detaildata['user_id'],
//         'pwd_id' => $pwd_id,
//         'postalcode' => $request['postalcode'],
//         'enabledate' => Carbon::now(),
//         'addition' => $request['addition'],
//         'productcomments' => $request['productcomments'],
//         'occupation' => $request['occupation'],
//         'income' => $request['income'],
//         'product' => $request['product'],
//         'created_at' => Carbon::now(),
//       ],
//     ]);
//     $pwdproductdata = json_decode($response->getBody());
//     $datanum = $pwddata->enablepwd->contact;
//     $securityKey    = config('services.messagepitb.securityKey');
//     $dataNumber     = $datanum;
//     $smsText = 'آپ کی درخواست جمع ہو چکی ہے۔
//                  enabled.punjab.gov.pk اس لنک پر کلک کر کے آپ اپنے ای میل اور پاسورڈ کے ذریعے اپنی درخواست کی ٹریکنگ کر سکتے ہیں۔
//               ';
//     $model  = array(
//       'phone_no'  => $dataNumber,
//       'sms_text'  => $smsText,
//       'sec_key'  => $securityKey,
//       'sms_language'  => 'urdu'
//     );
//     $post_string    = http_build_query($model);
//     $url    = config('services.messagepitb.url');
//     $ch     = curl_init();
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
//     return redirect()->route('serviceprovider.enabledrequestsubmitted');
//   }



public function enabledrequeststore(Request $request, $user_id)
{
    $detaildata = request()->validate([
        'id' => '',
        'user_id' => '',
        'd_id' => '',
        'image' => '',
        'mention' => '',
        'fullname' => 'required',
        'dob' => '',
        'age' => '',
        'gender' => 'required',
        'fname' => 'required',
        'contact' => ['required', 'max:11'],
        'email' => '',
        'dtype' => '',
        'dcause' => '',
        'dnature' => '',
        'raddress' => 'required',
        'paddress' => 'required',
        'district' => '',
        'province' => '',
        'tehsil' => '',
        'cnic' => ['required', 'max:13'],
        'status' => '',
        'comments' => '',
        'product' => 'required',
        'postalcode' => 'required',
        'enabledate' => '',
        'addition' => 'required',
        'productcomments' => '',
        'occupation' => 'required',
        'income' => 'required',
        'swoname' => '',
    ]);

    $dateTime1 = new DateTime();
    $date1 = $dateTime1->format('Y-m-d H:i:s');
    $time1 = $dateTime1->format('H:i:s');

    // PMT Code Start
    $client = new Client();
    $response = $client->request('GET', 'https://dpmis.punjab.gov.pk/api/enable/pmtcode/' . $request->cnic, [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $da = json_decode($response->getBody(), true);
    $pmtcode = $da['pmtcode'];
    // PMT Code END

    $now = new DateTime();
    $date = new DateTime($request->dob);
    $interval = $now->diff($date);
    $detaildata['age'] = $interval->y;

    if (str_contains($request->image, "data:image/png;base64,")) {
        $myimg = $request->image;
        $destinationPath = public_path("/Uploads/profileimage/");
        $web_capture_part = explode(";base64,", $myimg);
        $image_type_aux = explode("image/", $web_capture_part[0]);
        $image_base64 = base64_decode($web_capture_part[1]);
        $myimgName = uniqid() . '.png';
        $file = $destinationPath . $myimgName;
        file_put_contents($file, $image_base64);
        $detaildata['image'] = $myimgName;
    }

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/user/' . $user_id, [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $user = json_decode($response->getBody(), true);
    $user = $user['user'];
    $detaildata['d_id'] = $user[0]['d_id'];
    $detaildata['user_id'] = $user_id;

    $client = new Client();
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/types', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $types = json_decode($response->getBody(), true);
    $type = $types['types'];
    foreach ($type as $index => $ty) {
        if ($type[$index]['name'] == $request->dtype) {
            $detaildata['dtype'] = $type[$index]['id'];
        }
    }

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/causes', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $causes = json_decode($response->getBody(), true);
    $cause = $causes['causes'];
    foreach ($cause as $index => $ty) {
        if ($cause[$index]['name'] == $request->dcause) {
            $detaildata['dcause'] = $cause[$index]['id'];
        }
    }

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/natures', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $natures = json_decode($response->getBody(), true);
    $nature = $natures['natures'];
    foreach ($nature as $index => $ty) {
        if ($nature[$index]['name'] == $request->dnature) {
            $detaildata['dnature'] = $nature[$index]['id'];
        }
    }

    if ($request->province != NULL) {
        $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getprovince', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $provinces = json_decode($response->getBody(), true);
        $provinces = $provinces['district'];
        foreach ($provinces as $index => $ty) {
            if ($provinces[$index]['pname'] == $request->province) {
                $detaildata['province'] = $provinces[$index]['id'];
            }
        }
    } else {
        $detaildata['province'] = NULL;
    }

    if ($request->tehsil != NULL) {
        $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $tehsils = json_decode($response->getBody(), true);
        $tehsils = $tehsils['tehsil'];
        foreach ($tehsils as $index => $ty) {
            if ($tehsils[$index]['tehsil_name'] == $request->tehsil) {
                $detaildata['tehsil'] = $tehsils[$index]['id'];
            }
        }
    } else {
        $detaildata['tehsil'] = NULL;
    }

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ]);
    $districts = json_decode($response->getBody(), true);
    $districts = $districts['district'];
    foreach ($districts as $index => $ty) {
        if ($districts[$index]['dis_name'] == $request->district) {
            $detaildata['district'] = $districts[$index]['id'];
        }
    }

    $client = new Client();
    $response = $client->request('POST', 'https://enabled.punjab.gov.pk/api/enabled/pwdstore', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
        'json' => [
            'user_id' => $detaildata['user_id'],
            'd_id' => $detaildata['d_id'],
            'image' => $detaildata['image'],
            'mention' => $request['mention'],
            'fullname' => $request['fullname'],
            'dob' => $request['dob'],
            'age' => $detaildata['age'],
            'gender' => $request['gender'],
            'fname' => $request['fname'],
            'contact' => $request['contact'],
            'email' => $request['email'],
            'pmtcode' => $pmtcode,
            'dtype' => $detaildata['dtype'],
            'dcause' => $detaildata['dcause'],
            'dnature' => $detaildata['dnature'],
            'raddress' => $request['raddress'],
            'paddress' => $request['paddress'],
            'district' => $detaildata['district'],
            'province' => $detaildata['province'],
            'tehsil' => $detaildata['tehsil'],
            'cnic' => $request['cnic'],
            'created_at' => Carbon::now(),
        ],
    ]);
    $pwddata = json_decode($response->getBody());
    $pwdcnic = $request['cnic'];
    $pwd_id = $pwddata->enablepwd->id;

    $response = $client->request('POST', 'https://enabled.punjab.gov.pk/api/enabled/pwdproductstore', [
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
        'json' => [
            'user_id' => $detaildata['user_id'],
            'pwd_id' => $pwd_id,
            'postalcode' => $request['postalcode'],
            'enabledate' => Carbon::now(),
            'addition' => $request['addition'],
            'productcomments' => $request['productcomments'],
            'occupation' => $request['occupation'],
            'income' => $request['income'],
            'product' => $request['product'],
            'created_at' => Carbon::now(),
        ],
    ]);
    $pwdproductdata = json_decode($response->getBody());

    $datanum = $pwddata->enablepwd->contact;
    $securityKey = config('services.messagepitb.securityKey');
    $dataNumber = $datanum;
    $smsText = 'آپ کی درخواست جمع ہو چکی ہے۔
                 enabled.punjab.gov.pk اس لنک پر کلک کر کے آپ اپنے ای میل اور پاسورڈ کے ذریعے اپنی درخواست کی ٹریکنگ کر سکتے ہیں۔';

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

    return redirect()->route('serviceprovider.enabledrequestsubmitted');
}
  public function enabledrequestsubmitted(Request $request)
  {
    $user_id                            = auth()->user()->id;
    $user   = auth()->user()->board;
    $mboard = DB::select("SELECT name from mboards where id = $user")[0]->name;
    $client = new client();
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getprovince', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $provinces      = json_decode($response->getBody(), true);
    $province     = $provinces['district'];

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict', [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $districts = json_decode($response->getBody(), true);
    $district    = $districts['district'];
    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled/serviceproviderequest/' . $user_id, [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $serviceproviderequest = json_decode($response->getBody(), true);
    $registerserviceprovider         = $serviceproviderequest['serviceproviderequest'];
    // form required
    return view('serviceprovider.enabledrequestsubmitted', compact('registerserviceprovider'));
  }

  public function pwdcomplaint(Request $request)
  {
    $client = new \GuzzleHttp\Client();
    $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category',  [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $pwds = json_decode($cat->getBody());
    $category = $pwds->category;
    $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory',  [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $pwds2 = json_decode($subcat->getBody());
    $subcategory = $pwds2->subcategory;
    $districts = Bdistrict::select('id', 'name')->get();
    return view('serviceprovider.pwdcomplain', compact('category', 'subcategory', 'districts'));
  }

  // public function pwdcomplaint()
  // {
  //     $client = new \GuzzleHttp\Client();
  //     $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category',  [
  //         'headers' => [
  //             'Accept' => 'application/json',
  //             'Content-Type' => 'application/json',
  //         ],
  //     ]);
  //     $pwds = json_decode($cat->getBody());
  //     $category = $pwds->category;
  //     $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory',  [
  //         'headers' => [
  //             'Accept' => 'application/json',
  //             'Content-Type' => 'application/json',
  //         ],
  //     ]);
  //     $pwds2 = json_decode($subcat->getBody());
  //     $subcategory = $pwds2->subcategory;
  //     $districts = Bdistrict::select('id', 'name')->get();
  //     return view('complain.pwdcomplaint', compact('category', 'subcategory', 'districts'));
  // }

  public function pwdstorecomplaint(Request $request)
  {
    $validatedData = $request->validate([
      'category' => 'required',
      'subcategory' => 'required',
      'districts' => 'required',
      'cnic' => 'required',
      'phoneno' => 'required',
      'complaint_details' => 'required',
      'complaint_audio' => '',
      'complain_pic' => '',
      'complaint_video' => 'image|mimes:jpeg,jpg,png,gif',
    ]);
    $date                         = Carbon::now()->format('Y-m-d');
    if ($request->file('complaint_video')) {
      $file = $request->file('complaint_video');
      $base64Data = base64_encode(File::get($file));
    } else {
      $base64Data = null;
    }

    $dataForAPI = [
      'user_id'           => auth()->user()->id,
      'category'          => $validatedData['category'],
      'subcategory'       => $validatedData['subcategory'],
      'districts'         => $validatedData['districts'],
      'cnic'              => $validatedData['cnic'],
      'phoneno'           => $validatedData['phoneno'],
      'complaint_details' => $validatedData['complaint_details'],
      'complaint_audio'   => $validatedData['complaint_audio'],
      'complaint_pic'     => $validatedData['complain_pic'],
      'complaint_video'   => $base64Data,
      'complaint_type'    => 'Complaint',
      'noc'               => null,
      'system'            => '1',
      'source'            =>  '1',
      'req_date'          => $date,
      'status'            => null,
      'app_source'        => '1',
      'app_data'          => 'PWD Web Serviceprovider',
    ];
    $response = Http::withoutVerifying()->post('https://complaint-swbm-mis.punjab.gov.pk/api/webcomplains', $dataForAPI);
    if ($response->successful()) {
      $response = $response->body();
      if (auth()->user()->hasrole('serviceprovider')) {
        return redirect('/serviceprovider/pwd-complain-stats')->with('success', 'Complaint Submitted Successfully.');
      }
    } else {
      // Handle failed response
      $errorMessage = $response->body();
      return redirect()->back()->with('error', $errorMessage);
    }
  }

  public function pwdcomplaintstats(Request $request)
  {
    $user_id = auth()->user()->id;
    $user_district = auth()->user()->district;
    // $appdata   = Http::withoutVerifying()->get('https://complaint-swbm-mis.punjab.gov.pk/api/pwd/serviceprovider/dailycomplaintstats/' . $user_id);
    // $appdata   = json_decode($appdata->body());

    $client = new Client();
    $response = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/pwd/serviceprovider/dailycomplaintstats/' . $user_id, [
      'verify' => false
    ]);
    // dd($response);
    $appdata = json_decode($response->getBody()->getContents());
    // dd($appdata);

    if (isset($appdata->appdata)) {
      $appdata = $appdata->appdata;
      $labels = array_column($appdata, 'CombinedDates');
      $data = array_column($appdata, 'total');
    } else {
      $appdata = NULL;
      $labels = NULL;
      $data = NULL;
    }

    $system   = Http::withoutVerifying()->get('https://complaint-swbm-mis.punjab.gov.pk/api/pwd/serviceprovider/complaintstats/' . $user_id . '/' . $user_district);
    $system   = json_decode($system->body());
    return view('serviceprovider.pwdcomplaintstats', compact('appdata', 'labels', 'data', 'system'));
  }

  // public function complaintShow($type)
  // {
  //     $userId = auth()->user()->id;
  //     $client = new Client();
  //     $baseUrl = 'https://complaint-swbm-mis.punjab.gov.pk/api/serviceprovider';

  //     $endpoints = [
  //         'total' => "{$baseUrl}total/{$userId}",
  //         'pending' => "{$baseUrl}pending/{$userId}",
  //         'resolved' => "{$baseUrl}resolved/{$userId}"
  //     ];

  //     $data = [];
  //     try {
  //         $response = $client->request('GET', $endpoints[$type], [
  //             'headers' => [
  //                 'Accept' => 'application/json',
  //                 'Content-Type' => 'application/json',
  //             ],
  //             'verify' => true,
  //         ]);
  //         $data = json_decode($response->getBody()->getContents(), true);
  //     } catch (\Exception $e) {
  //         return back()->with('error', 'Failed to fetch data from the API.');
  //     }

  //     return view('serviceprovider.complaintShow', compact('data', 'type'));
  // }

  public function showComplaintData($type, $userId)
  {
    try {
      $data = $this->fetchDataFromApi($type, $userId);
      $districts = DB::select("SELECT * FROM bdistricts");
      $districtMap = [];

      foreach ($districts as $district) {
        $districtMap[$district->id] = $district->name;
      }

      if (array_key_exists('serviceprovidertotal', $data)) {
        foreach ($data['serviceprovidertotal'] as &$dat) {
          if (isset($districtMap[$dat['district']])) {
            $dat['district'] = $districtMap[$dat['district']];
          }
        }
      }

      if (array_key_exists('serviceproviderpending', $data)) {
        foreach ($data['serviceproviderpending'] as &$dat) {
          if (isset($districtMap[$dat['district']])) {
            $dat['district'] = $districtMap[$dat['district']];
          }
        }
      }

      if (array_key_exists('serviceproviderresolved', $data)) {
        foreach ($data['serviceproviderresolved'] as &$dat) {
          if (isset($districtMap[$dat['district']])) {
            $dat['district'] = $districtMap[$dat['district']];
          }
        }
      }

      return view('serviceprovider.complaintShow', compact('type', 'data'));
    } catch (\Exception $e) {
      return redirect()->back()->with('error', $e->getMessage());
    }
  }

  private function fetchDataFromApi($type, $userId)
  {
    $client = new Client();
    $apiUrl = '';
    switch ($type) {
      case 'total':
        $apiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/serviceprovidertotal/{$userId}";
        break;
      case 'pending':
        $apiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/serviceproviderpending/{$userId}";
        break;
      case 'resolved':
        $apiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/serviceproviderresolved/{$userId}";
        break;
      default:
        throw new \Exception('Invalid complaint type.');
    }
    $response = $client->request('GET', $apiUrl, [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
      'verify' => false,
    ]);
    $data = json_decode($response->getBody()->getContents(), true);
    return $data;
  }

  public function bmcomplaint(Request $request)
  {
    $system   = Http::withoutVerifying()->get('https://complaint-swbm-mis.punjab.gov.pk/api/systems');
    $system   = json_decode($system->body())->systems;
    $district = DB::connection('mysql5')->table('districts')->get();
    return view('serviceprovider.bmcomplain', compact('system', 'district'));
  }

  public function bmstorecomplaint(Request $request)
  {
    $data = $request->validate([
      'users_id'        => '',
      'name'            => '',
      'phoneno'         => '',
      'complaint_type'  => '',
      'cnic'            => '',
      'category' => '',
      'subcategory' => '',
      'district' => '',
      'system' => '',
      'source' => '',
      'noc' => '',
      'complaint_details' => '',
      'complaint_audio' => '',
      'complaint_video' => '',
      'complain_pic' => '',
      'complaint_file' => '',
      'reg_date' => '',
      'status' => '',
      'app_source' => '',
      'app_data' => '',
    ]);
    if ($request->has('complaint_file')) {
      $fileName = rand() . time() . '_complaint_file' . '.png';
      $data['complaint_file'] = $fileName;
      $uploadedFile = $request->file('complaint_file')[0];
      if ($uploadedFile) {
        $base64image = 'data:' . $uploadedFile->getMimeType() . ';base64,' . base64_encode(file_get_contents($uploadedFile->getPathname()));
      } else {
        $base64image = null;
      }
      $data['complaint_file'] = $fileName;
      $data['base64complaint_file'] = $base64image;
    } else {
      $data['complaint_file'] = null;
      $data['base64complaint_file'] = null;
    }
    $complainData = [
      'users_id' => '0' . auth()->user()->id,
      'name' => $request->name,
      'cnic' => $request->cnic,
      'phoneno' => $request->phoneno,
      'complaint_type' => $request->complaint_type,
      'category' => $request->category,
      'subcategory' => $request->subcategory,
      'district' => $request->district,
      'system' => $request->system,
      'source' => $request->source,
      'complaint_details' => $request->complaint_details,
      'complaint_audio' => $request->complaint_audio,
      'complaint_video' => $request->complaint_video,
      'complain_pic' => $request->complain_pic,
      'complaint_file' => $data['complaint_file'],
      'base64complaint_file' => $data['base64complaint_file'],
      'reg_date' => $request->reg_date,
      'status' => $request->status,
      'app_source' => '1',
      'app_data' => 'PWD Web Serviceprovider',
    ];
    $response = Http::withoutVerifying()->post('https://complaint-swbm-mis.punjab.gov.pk/api/cmsswbm-complains', $complainData);
    if ($response->successful()) {
      return redirect('/serviceprovider/baitulmaalfiller')->with('success', 'Complaint Sumbitted Successfully.');
    } else {
      return redirect('/serviceprovider/bm-complain')->withErrors(['api_error' => 'Failed to submit complaint.']);
    }
  }



  public function bmcomplaintstats(Request $request)
  {
    $user_id = auth()->user()->id;
    $user_district = auth()->user()->district;
    $appdata   = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/bm/serviceprovider/dailycomplaintstats/' . $user_id);
    $appdata   = json_decode($appdata->body());
    if (isset($appdata->appdata)) {
      $appdata = $appdata->appdata;
      $labels = array_column($appdata, 'CombinedDates');
      $data = array_column($appdata, 'total');
    } else {
      $appdata = NULL;
      $labels = NULL;
      $data = NULL;
    }

    $system   = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/bm/serviceprovider/complaintstats/' . $user_id . '/' . $user_district);
    $system   = json_decode($system->body());
    return view('serviceprovider.bmcomplaintstats', compact('appdata', 'labels', 'data', 'system'));
  }

  public function pwdDetailView($pwdid)
  {
    $pwdpinfos = Pwdpinfo::where('user_id', $pwdid);
    $appointment = DB::select("SELECT * from pwdpinfos left join appointments on pwdpinfos.id = appointments.pwdpinfos_id where pwdpinfos.user_id = $pwdid ");

    return view('dpregformviews.index', compact('pwdpinfos', 'appointment'));
  }

  public function loadImageTemp($request, $path, $fileName, $field)
  {
    $request->file($field)->move(public_path($path), $fileName);
    return $fileName;
  }

  public function regsavetemp(Request $request)
  {

    $id = auth()->user()->id;
    $base64 = [];
    $user_id = $request->user_id;
    $user = DB::connection('mysql5')->table('tempregforms')->where('user_id', $user_id)->first();

    if ($user != null) {
      $dataSave = (array) $user; // Convert object to array
    } else {
      $dataSave['user_id'] = $user_id; // Create an array with user_id
    }
    switch ($request['stepNumber']) {
      case "1":
        $dataSave['category'] = $request['cat'];
        try {


          DB::connection('mysql5')->table('tempregforms')->updateOrInsert(
            ['user_id' => $user_id],
            $dataSave
          );


          return response($dataSave);
        } catch (\Throwable $th) {
          throw $th;
          return response(false);
        }
        break;
      case "2":
        $dataSave = [
          'district' => $request['district'],
          'tehsil' => $request['tehsil'],
          'disable' => $request['disable'],
          'pcrdp' => 'PCRDP/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
          'applicantname' => $request['applicantname'],
          'fathername' => $request['fathername'],
          'cnic' => $request['cnic'],
          'contact' => $request['contact'],
          'dob' => $request['dob'],
          'agegroup' => $request['agegroup'],
          'gender' => $request['gender'],
          'address' => $request['address'],
          'paddress' => $request['paddress'],
          'yourincome' => $request['yourincome'],
          'parentincome' => $request['parentincome'],
          'affidavite' => 'Yes',
          'otherservice' => json_encode($request['otherservice']),
          'service' => $request['service'],
          'reg_date' => $request['reg_date'],
          'dgoffice' => $request['dgoffice'],
          'under' => $request['under'],
          'zakatcheck' => $request['zakatcheck'],
          'source' => 'serviceprovider-' . $id,
        ];
        if ($request->has('image')) {
          $fileName               = time() . request()->file('image')->getClientOriginalName();
          $dataSave['image']       = $fileName;
          $image                    = $request->file('image');
          $base64image            = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
          $base64['image']        = $fileName;
          $base64['base64image']  = $base64image;
        }





        try {
          DB::connection('mysql5')->table('tempregforms')->updateOrInsert(
            ['user_id' => $user_id],
            $dataSave
          );
          $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
          return response('done');
        } catch (\Throwable $th) {
          throw $th;
          return response(false);
        }
        break;
      case "3":
    // First, delete all previous relatives for this form to prevent duplicates
    DB::connection('mysql5')
        ->table('temprelatives')
        ->where('regform_id', $user->id)
        ->delete();

    if (count($request->rname ?? []) > 0) {
        $relativesData = [];
        foreach ($request->rname as $key => $name) {
            if (empty(trim($name))) continue; // skip empty rows

            $relativesData[] = [
                'regform_id'   => $user->id,
                'rname'        => $name,
                'rrelation'    => $request->rrelation[$key] ?? null,
                'rage'         => $request->rage[$key] ?? null,
                'roccupation'  => $request->roccupation[$key] ?? null,
                'reducation'   => $request->reducation[$key] ?? null,
                'rincome'      => $request->rincome[$key] ?? null,
                'source'       => 'serviceprovider-' . $id,
                'appdata'      => '0',
                'created_at'   => now(),
                'updated_at'   => now(),
            ];
        }

        if (!empty($relativesData)) {
            DB::connection('mysql5')->table('temprelatives')->insert($relativesData);
        }
    }
    return response('done');
    break;
      case "4":
        switch ($request['cat']) {
          case "1":
            $dataCheckT = DB::connection('mysql5')->table('tempeducationforms')->where('regform_id', '=', $user->id)->first();
            if ($dataCheckT != null) {
              $dataSaveT = (array) $dataCheckT;
            } else {

              $dataSaveT['regform_id'] = $user->id;
            }
            $dataSaveT = [
              'relation' => $request['relation'],
              'studentcnic' => $request['studentcnic'],
              'studentname' => $request['studentname'],
              'rollnumber' => $request['rollnumber'],
              'challandate' => $request['challandate'],
              'schoolname' => $request['schoolname'],
              'grade' => $request['grade'],
              'tmarks' => $request['tmarks'],
              'obmarks' => $request['obmarks'],
              'source' => 'serviceprovider-' . $id,
              'appdata' => '0'
            ];

            $dataSaveT['challanattachment'] = $request['challanattachmentp'];
            if ($request->file('challanattachment')) {
              $fileName               = time() . request()->file('challanattachment')->getClientOriginalName();
              $dataSaveT['challanattachment']       = $fileName;
              $challanattachment                  = $request->file('challanattachment');
              $base64challanattachment            = 'data:image/png;base64,' . base64_encode(file_get_contents($challanattachment));
              $base64['challanattachment']        = $fileName;
              $base64['base64challanattachment']  = $base64challanattachment;
            }

            $dataSaveT['fcnic'] = $request['fcnicp'];
            if ($request->file('fcnic')) {
              $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
              $dataSaveT['fcnic']       = $fileName;
              $fcnic                  = $request->file('fcnic');
              $base64fcnic            = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnic));
              $base64['fcnic']        = $fileName;
              $base64['base64fcnic']  = $base64fcnic;
            }

            $dataSaveT['fcnicback'] = $request['fcnicbackp'];
            if ($request->file('fcnicback')) {
              $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
              $dataSaveT['fcnicback'] = $fileName;
              $fcnicback = $request->file('fcnicback');
              $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
              $base64['fcnicback'] = $fileName;
              $base64['base64fcnicback'] = $base64fcnicback;
            }
            $dataSaveT['scnic'] = $request['scnicp'];
            if ($request->file('scnic')) {
              $fileName               = time() . request()->file('scnic')->getClientOriginalName();
              $dataSaveT['scnic'] = $fileName;
              $scnic = $request->file('scnic');
              $base64scnic = 'data:image/png;base64,' . base64_encode(file_get_contents($scnic));
              $base64['scnic'] = $fileName;
              $base64['base64scnic'] = $base64scnic;
            }
            $dataSaveT['scnicback'] = $request['scnicbackp'];
            if ($request->file('scnicback')) {
              $fileName               = time() . request()->file('scnicback')->getClientOriginalName();

              $dataSaveT['scnicback'] = $fileName;
              $scnicback = $request->file('scnicback');
              $base64scnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($scnicback));
              $base64['scnicback'] = $fileName;
              $base64['base64scnicback'] = $base64scnicback;
            }
            $dataSaveT['slip'] = $request['slip'];
            if ($request->file('slip')) {
              $fileName               = time() . request()->file('slip')->getClientOriginalName();

              $dataSaveT['slip'] = $fileName;
              $slip = $request->file('slip');
              $base64slip = 'data:image/png;base64,' . base64_encode(file_get_contents($slip));
              $base64['slip'] = $fileName;
              $base64['base64slip'] = $base64slip;
            }
            $dataSaveT['deathcerti'] = $request['deathcertip'];
            if ($request->file('deathcerti')) {

              $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
              $dataSaveT['deathcerti'] = $fileName;
              $deathcerti = $request->file('deathcerti');
              $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
              $base64['deathcerti'] = $fileName;
              $base64['base64deathcerti'] = $base64deathcerti;
            }
            $dataSaveT['disablecerti'] = $request['disablecertip'];
            if ($request->file('disablecerti')) {
              $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
              $dataSaveT['disablecerti'] = $fileName;
              $disablecerti = $request->file('disablecerti');
              $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
              $base64['disablecerti'] = $fileName;
              $base64['base64disablecerti'] = $base64disablecerti;
            }
            $dataSaveT['admcerti'] = $request['admcertip'];
            if ($request->file('admcerti')) {
              $fileName               = time() . request()->file('admcerti')->getClientOriginalName();
              $dataSaveT['admcerti'] = $fileName;
              $admcerti = $request->file('admcerti');
              $base64admcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($admcerti));
              $base64['admcerti'] = $fileName;
              $base64['base64admcerti'] = $base64admcerti;
            }
            $dataSaveT['resultcard'] = $request['resultcardp'];
            if ($request->file('resultcard')) {
              $fileName               = time() . request()->file('resultcard')->getClientOriginalName();
              $dataSaveT['resultcard'] = $fileName;
              $resultcard = $request->file('resultcard');
              $base64resultcard = 'data:image/png;base64,' . base64_encode(file_get_contents($resultcard));
              $base64['resultcard'] = $fileName;
              $base64['base64resultcard'] = $base64resultcard;
            }
            $dataSaveT['scholcerti'] = $request['scholcertip'];
            if ($request->file('scholcerti')) {
              $fileName               = time() . request()->file('scholcerti')->getClientOriginalName();
              $dataSaveT['scholcerti'] = $fileName;
              $scholcerti = $request->file('scholcerti');
              $base64scholcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($scholcerti));
              $base64['scholcerti'] = $fileName;
              $base64['base64scholcerti'] = $base64scholcerti;
            }
            $dataSaveT['hostelcerti'] = $request['hostelcertip'];
            if ($request->file('hostelcerti')) {
              $fileName               = time() . request()->file('hostelcerti')->getClientOriginalName();
              $dataSaveT['hostelcerti'] = $fileName;
              $hostelcerti = $request->file('hostelcerti');
              $base64hostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($hostelcerti));
              $base64['hostelcerti'] = $fileName;
              $base64['base64hostelcerti'] = $base64hostelcerti;
            }
            $dataSaveT['nohostelcerti'] = $request['nohostelcertip'];
            if ($request->file('nohostelcerti')) {
              $fileName               = time() . request()->file('nohostelcerti')->getClientOriginalName();
              $dataSaveT['nohostelcerti'] = $fileName;
              $nohostelcerti = $request->file('nohostelcerti');
              $base64nohostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($nohostelcerti));
              $base64['nohostelcerti'] = $fileName;
              $base64['base64nohostelcerti'] = $base64nohostelcerti;
            }
            try {

              DB::connection('mysql5')->table('tempeducationforms')->updateOrInsert(
                ['regform_id' => $user->id],
                $dataSaveT
              );
              $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
              //                            return response()->json(self::tempData($user));
            } catch (\Throwable $th) {
              return response()->json($th);
              throw $th;
              return response(false);
            }
            break;
          case "2":
            $dataCheckM = DB::connection('mysql5')->table('tempmarriageforms')->where('regform_id', '=', $user->id)->first();

            if ($dataCheckM != null) {
              $dataSaveM = (array) $dataCheckM;
            } else {
              $dataSaveM['regform_id'] = $user->id;
            }
            $dataSaveM = [
              'sourceofincome' => $request['sourceofincome'],
              'fgcnicnumber' => $request['fgcnicnumber'],
              'bridename' => $request['bridename'],
              'bridecnic' => $request['bridecnic'],
              'brideage' => $request['brideage'],
              'groomname' => $request['groomname'],
              'groomfathername' => $request['groomfathername'],
              'groomcnic' => $request['groomcnic'],
              'groomaddress' => $request['groomaddress'],
              'income' => $request['income'],
              'margdate' => $request['margdate'],
              'married' => $request['married'],
              'regname' => $request['regname'],
              'regaddress' => $request['regaddress'],
              'adate' => $request['adate'],
              'source' => 'serviceprovider-' . $id,
              'appdata' => '0'
            ];


            if (request()->nikahnama != '') {
              $dataSaveM['nikahnama'] = $request['nikahnamap'];
              if ($request->file('nikahnama')) {
                $fileName               = time() . request()->file('nikahnama')->getClientOriginalName();
                $dataSaveM['nikahnama'] = $fileName;
                $nikahnama = $request->file('nikahnama');
                $base64nikahnama = 'data:image/png;base64,' . base64_encode(file_get_contents($nikahnama));
                $base64['nikahnama'] = $fileName;
                $base64['base64nikahnama'] = $base64nikahnama;
              }
            }

            $dataSaveM['groomcnicfront'] = $request['groomcnicfrontp'];

            if ($request->file('groomcnicfront')) {
              $fileName               = time() . request()->file('groomcnicfront')->getClientOriginalName();
              $dataSaveM['groomcnicfront'] = $fileName;
              $groomcnicfront = $request->file('groomcnicfront');
              $base64groomcnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicfront));
              $base64['groomcnicfront'] = $fileName;
              $base64['base64groomcnicfront'] = $base64groomcnicfront;
            }

            $dataSaveM['groomcnicback'] = $request['groomcnicbackp'];

            if ($request->file('groomcnicback')) {
              $fileName               = time() . request()->file('groomcnicback')->getClientOriginalName();
              $dataSaveM['groomcnicback'] = $fileName;
              $groomcnicback = $request->file('groomcnicback');
              $base64groomcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicback));
              $base64['groomcnicback'] = $fileName;
              $base64['base64groomcnicback'] = $base64groomcnicback;
            }

            $dataSaveM['bridecnicfront'] = $request['bridecnicfrontp'];

            if ($request->file('bridecnicfront')) {
              $fileName               = time() . request()->file('bridecnicfront')->getClientOriginalName();
              $dataSaveM['bridecnicfront'] = $fileName;
              $bridecnicfront = $request->file('bridecnicfront');
              $base64bridecnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicfront));
              $base64['bridecnicfront'] = $fileName;
              $base64['base64bridecnicfront'] = $base64bridecnicfront;
            }

            $dataSaveM['bridecnicback'] = $request['bridecnicbackp'];
            if ($request->file('bridecnicback')) {
              $fileName               = time() . request()->file('bridecnicback')->getClientOriginalName();
              $dataSaveM['bridecnicback'] = $fileName;
              $bridecnicback = $request->file('bridecnicback');
              $base64bridecnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicback));
              $base64['bridecnicback'] = $fileName;
              $base64['base64bridecnicback'] = $base64bridecnicback;
            }

            $dataSaveM['weddingcard'] = $request['weddingcardp'];
            if ($request->file('weddingcard')) {
              $fileName               = time() . request()->file('weddingcard')->getClientOriginalName();
              $dataSaveM['weddingcard'] = $fileName;
              $weddingcard = $request->file('weddingcard');
              $base64weddingcard = 'data:image/png;base64,' . base64_encode(file_get_contents($weddingcard));
              $base64['weddingcard'] = $fileName;
              $base64['base64weddingcard'] = $base64weddingcard;
            }


            try {
              DB::connection('mysql5')->table('tempmarriageforms')->updateOrInsert(
                ['regform_id' => $user->id],
                $dataSaveM
              );
              $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
              //                            return response()->json(self::tempData($user));
            } catch (\Throwable $th) {
              throw $th;
              return response(false);
            }
            break;
          case "3":
            $dataCheckMe = DB::connection('mysql5')->table('tempmedicalforms')->where('regform_id', '=', $user->id)->first();
            if ($dataCheckMe != null) {
              $dataSaveMe = (array) $dataCheckMe;
            } else {
              $dataSaveMe['regform_id'] = $user->id;
            }
            $dataSaveMe['residence'] = $request['residence'];
            $dataSaveMe['houserent'] =  $request['houserent'];
            $dataSaveMe['disease'] =  $request['disease'];
            $dataSaveMe['treatmentfrom'] =  $request['treatmentfrom'];
            $dataSaveMe['treatmentexpense'] =  $request['treatmentexpense'];
            $dataSaveMe['expensedetail'] =  $request['expensedetail'];
            $dataSaveMe['cnic'] =  $request['concnic'];
            $dataSaveMe['fname'] =  $request['fname'];
            $dataSaveMe['name'] =  $request['name'];
            $dataSaveMe['address'] =  $request['conaddress'];
            $dataSaveMe['paddress'] =  $request['conpaddress'];
            $dataSaveMe['relation'] =  $request['relation'];
            $dataSaveMe['source'] =  'serviceprovider-' . $id;
            $dataSaveMe['appdata'] =  '0';

            $dataSaveMe['fcnic'] = $request['fcnicp'];
            if ($request->hasFile('fcnic')) {
              $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
              $dataSaveMe['fcnic'] = $fileName;
              $fcnic = $request->file('fcnic');
              $base64fcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnic));
              $base64['fcnic'] = $fileName;
              $base64['base64fcnic'] = $base64fcnic;
            }

            $dataSaveMe['fcnicback'] = $request['fcnicbackp'];
            if ($request->hasFile('fcnicback')) {
              $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
              $dataSaveMe['fcnicback'] = $fileName;
              $fcnicback = $request->file('fcnicback');
              $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
              $base64['fcnicback'] = $fileName;
              $base64['base64fcnicback'] = $base64fcnicback;
            }
            $dataSaveMe['medicalreport'] = $request['medicalreportp'];
            if ($request->hasFile('medicalreport')) {
              $fileName               = time() . request()->file('medicalreport')->getClientOriginalName();
              $dataSaveMe['medicalreport'] = $fileName;
              $medicalreport = $request->file('medicalreport');
              $base64medicalreport = 'data:image/png;base64,' . base64_encode(file_get_contents($medicalreport));
              $base64['medicalreport'] = $fileName;
              $base64['base64medicalreport'] = $base64medicalreport;
            }
            try {
              DB::connection('mysql5')->table('tempmedicalforms')->updateOrInsert(
                ['regform_id' => $user->id],
                $dataSaveMe
              );
              $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
            } catch (\Throwable $th) {
              throw $th;
              return response(false);
            }
            break;
          case "4":
            $dataCheckD = DB::connection('mysql5')->table('tempdisableforms')->where('regform_id', '=', $user->id)->first();
            if ($dataCheckD != null) {
              $dataSaveD = (array) $dataCheckD;
            } else {
              $dataSaveD['regform_id'] = $user->id;
            }
            $dataSaveD = [
              'residence' => $request['residence'],
              'houserent' => $request['houserent'],
              'expensedetail' => $request['expensedetail'],
              'skill' => $request['skill'],
              'need' => $request['need'],
              'purpose' => $request['purpose'],
              'property' => $request['property'],
              'source' => 'serviceprovider-' . $id,
              'appdata' => '0'
            ];

            $dataSaveD['deathcerti'] = $request['deathcertip'];
            if ($request->file('deathcerti')) {
              $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
              $dataSaveD['deathcerti']  = $fileName;
              $deathcerti = $request->file('deathcerti');
              $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
              $base64['deathcerti'] = $fileName;
              $base64['base64deathcerti'] = $base64deathcerti;
            }
            $dataSaveD['disablecerti'] = $request['disablecertip'];
            if ($request->file('disablecerti')) {
              $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
              $dataSaveD['disablecerti'] = $fileName;
              $disablecerti = $request->file('disablecerti');
              $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
              $base64['disablecerti'] = $fileName;
              $base64['base64disablecerti'] = $base64disablecerti;
            }

            $dataSaveD['cnicfront'] = $request['cnicfrontp'];
            if ($request->file('cnicfront')) {
              $fileName               = time() . request()->file('cnicfront')->getClientOriginalName();
              $dataSaveD['cnicfront'] = $fileName;
              $cnicfront = $request->file('cnicfront');
              $base64cnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($cnicfront));
              $base64['cnicfront'] = $fileName;
              $base64['base64cnicfront'] = $base64cnicfront;
            }

            $dataSaveD['backcnic'] = $request['backcnicp'];
            if ($request->file('backcnic')) {
              $fileName               = time() . request()->file('backcnic')->getClientOriginalName();
              $dataSaveD['backcnic'] = $fileName;
              $backcnic = $request->file('backcnic');
              $base64backcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($backcnic));
              $base64['backcnic'] = $fileName;
              $base64['base64backcnic'] = $base64backcnic;
            }
            $dataSaveD['needymedicalreport'] = $request['needymedicalreportp'];
            if ($request->file('needymedicalreport')) {
              $fileName               = time() . request()->file('needymedicalreport')->getClientOriginalName();
              $dataSaveD['needymedicalreport'] = $fileName;
              $needymedicalreport = $request->file('needymedicalreport');
              $base64needymedicalreport = 'data:image/png;base64,' . base64_encode(file_get_contents($needymedicalreport));
              $base64['needymedicalreport'] = $fileName;
              $base64['base64needymedicalreport'] = $base64needymedicalreport;
            }
            try {
              DB::connection('mysql5')->table('tempdisableforms')->updateOrInsert(
                ['regform_id' => $user->id],
                $dataSaveD
              );
              $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
            } catch (\Throwable $th) {
              throw $th;
              return response(false);
            }
            break;

          case "8":
            $dataCheckD = DB::connection('mysql5')->table('tempdisableforms')->where('regform_id', '=', $user->id)->first();
            if ($dataCheckD != null) {
              $dataSaveD = (array) $dataCheckD;
            } else {
              $dataSaveD['regform_id'] = $user->id;
            }
            $dataSaveD = [
              'residence' => $request['residence'],
              'houserent' => $request['houserent'],
              'expensedetail' => $request['expensedetail'],
              'skill' => $request['skill'],
              'need' => $request['need'],
              'purpose' => $request['purpose'],
              'property' => $request['property'],
              'source' => 'serviceprovider-' . $id,
              'appdata' => '0'
            ];
            $dataSaveD['deathcerti'] = $request['deathcertip'];
            if ($request->file('deathcerti')) {
              $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
              $dataSaveD['deathcerti']  = $fileName;
              $deathcerti = $request->file('deathcerti');
              $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
              $base64['deathcerti'] = $fileName;
              $base64['base64deathcerti'] = $base64deathcerti;
            }
            $dataSaveD['disablecerti'] = $request['disablecertip'];
            if ($request->file('disablecerti')) {
              $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
              $dataSaveD['disablecerti'] = $fileName;
              $disablecerti = $request->file('disablecerti');
              $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
              $base64['disablecerti'] = $fileName;
              $base64['base64disablecerti'] = $base64disablecerti;
            }

            $dataSaveD['cnicfront'] = $request['cnicfrontp'];
            if ($request->file('cnicfront')) {
              $fileName               = time() . request()->file('cnicfront')->getClientOriginalName();
              $dataSaveD['cnicfront'] = $fileName;
              $cnicfront = $request->file('cnicfront');
              $base64cnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($cnicfront));
              $base64['cnicfront'] = $fileName;
              $base64['base64cnicfront'] = $base64cnicfront;
            }

            $dataSaveD['backcnic'] = $request['backcnicp'];
            if ($request->file('backcnic')) {
              $fileName               = time() . request()->file('backcnic')->getClientOriginalName();
              $dataSaveD['backcnic'] = $fileName;
              $backcnic = $request->file('backcnic');
              $base64backcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($backcnic));
              $base64['backcnic'] = $fileName;
              $base64['base64backcnic'] = $base64backcnic;
            }
            $dataSaveD['needymedicalreport'] = $request['needymedicalreportp'];
            if ($request->file('needymedicalreport')) {
              $fileName               = time() . request()->file('needymedicalreport')->getClientOriginalName();
              $dataSaveD['needymedicalreport'] = $fileName;
              $needymedicalreport = $request->file('needymedicalreport');
              $base64needymedicalreport = 'data:image/png;base64,' . base64_encode(file_get_contents($needymedicalreport));
              $base64['needymedicalreport'] = $fileName;
              $base64['base64needymedicalreport'] = $base64needymedicalreport;
            }
            try {
              DB::connection('mysql5')->table('tempdisableforms')->updateOrInsert(
                ['regform_id' => $user->id],
                $dataSaveD
              );
              $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
            } catch (\Throwable $th) {
              throw $th;
              return response(false);
            }
            break;
        }
        $temp = DB::connection('mysql5')->table('tempregforms')->where('user_id', '=', $user_id)->orderBy('id', 'desc')->first();
        $cat = DB::connection('mysql5')->select("SELECT name from category_id WHERE id = " . $temp->category);
        $temprelatives = DB::connection('mysql5')->table('temprelatives')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->get();
        $tempmedical = DB::connection('mysql5')->table('tempmedicalforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempdisable = DB::connection('mysql5')->table('tempdisableforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempeducation = DB::connection('mysql5')->table('tempeducationforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        $tempmarriage = DB::connection('mysql5')->table('tempmarriageforms')->where('regform_id', '=', $temp->id)->orderBy('id', 'asc')->first();
        return ['temp' => $temp, 'cat' => $cat, 'temprelatives' => $temprelatives, 'tempdisable' => $tempdisable, 'tempeducation' => $tempeducation, 'tempmarriage' => $tempmarriage, 'tempmedical' => $tempmedical];
    }
  }
  public function updatepwdlist(Request $request)
  {
    $user         = auth()->user()->board;
    $userDistrict = auth()->user()->district;
    // dd($user);
    $mboard     = DB::select("SELECT * from mboards");
    $district   = DB::select('SELECT * FROM bdistricts');

    $registerserviceprovider  = DB::table('pwdpinfos')
      ->select('firstname', 'lastname', 'pwdpinfos.district', 'users.cnic', 'users.phoneno', 'users.board', 'user_id', 'pwdpinfos.id', 'regdate')
      ->leftJoin('users', 'pwdpinfos.user_id', 'users.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', 'pwdpinfos.id')
      ->where('assessmentreports.regn', '!=', NULL)
      ->where('users.district', '=', $userDistrict)
      ->where('users.board', '=', $user)
      ->whereNull('users.source')
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('pwdpinfos')
          ->whereRaw('pwdpinfos.user_id = users.id');
      })
      ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('appointments')
          ->whereRaw('appointments.pwdpinfos_id = pwdpinfos.id');
      })->orderBy('pwdpinfos.id', 'desc')
      ->get();

    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($mboard as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    // $user = $user_id;
    return view('serviceprovider.updatePwdList', compact('registerserviceprovider', 'district'));
  }

  public function expire_appointment(Request $request, $id)
  {
    $user         = auth()->user()->board;
    $userDistrict = auth()->user()->district;
    $mboard   = DB::select('SELECT * FROM mboards');
    $district = DB::select('SELECT * FROM bdistricts');
    $typeofd  = DB::select('SELECT * FROM typeofds');
    $registerserviceprovider  = Pwdpinfo::leftJoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
      ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('bdistricts', 'users.district', '=', 'bdistricts.id')
      ->where('bdistricts.id', $userDistrict)
      ->whereNull('users.softdel')
      ->whereIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('appointments')
          ->whereNotIn('pwdpinfos_id', function ($query) {
            $query->select('pwdpinfos_id')
              ->from('assessmentreports');
          })
          ->where('ddate', '<', now());
      })
      ->select('firstname', 'lastname', 'pwdpinfos.district', 'users.cnic', 'users.phoneno', 'users.board', 'user_id', 'pwdpinfos.id', 'pwdpinfos.typeofd', 'regdate')
      ->get();

    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($mboard as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($typeofd as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }

    return view('serviceprovider.reBookAppointment', compact('registerserviceprovider', 'district'));
  }
  public function appointment_not_schedule(Request $request, $id)
  {
    $user         = auth()->user()->board;
    $userDistrict = auth()->user()->district;
    $mboard   = DB::select('SELECT * FROM mboards');
    $district = DB::select('SELECT * FROM bdistricts');
    $typeofd  = DB::select('SELECT * FROM typeofds');
    $registerserviceprovider  = Pwdpinfo::leftJoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
      ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('bdistricts', 'users.district', '=', 'bdistricts.id')
      ->where('bdistricts.id', $userDistrict)
      ->whereNull('users.softdel')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('appointments');
      })
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('docforms');
      })
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('assessmentreports');
      })
      ->whereDate('pwdpinfos.created_at', '<', now()->subMonths(3))
      ->select(
        'firstname',
        'lastname',
        'pwdpinfos.district',
        'users.cnic',
        'users.phoneno',
        'users.board',
        'user_id',
        'pwdpinfos.id',
        'pwdpinfos.typeofd',
        'regdate'
      )
      ->get();
    foreach ($registerserviceprovider as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($mboard as $b) {
        if ($b->id == $dat->board) {
          $dat->board = $b->name;
        }
      }
    }
    foreach ($registerserviceprovider as $dat) {
      foreach ($typeofd as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('serviceprovider.notBookedAppointment', compact('registerserviceprovider', 'district'));
  }
  public function reappointment(Request $request, $id)
  {
    $d          = date('Y-m-d h:m:s');
    $dd         = '2022-10';
    $pwdinfo    = Pwdpinfo::where('id', $id)->first();
    $user       = $pwdinfo->user_id;
    $us         = User::where('id', $user)->first();
    $usrp       = $us->province;
    $usrd       = $us->district;
    $usrb       = $us->board;
    $causeofds  = Causeofd::select('id', 'name')->get();
    $pwdpinfo   = Pwdpinfo::where('user_id', $user)->get();
    $reg        = DB::select("SELECT typeofd from pwdpinfos
                    where
                      user_id = '$user'
                  ")[0]->typeofd;
    $date       = DB::select("SELECT * from schedules
                    where board_id = '$usrb'
                      and type = '$reg'
                      and end_datetime >= '$d'
                  ");
    return view('reassess.appointassess', compact('pwdpinfo', 'causeofds',  'reg', 'usrp', 'usrb', 'usrd', 'date'));
  }
  public function softdel(Request $request, $id)
  {
    $pwdinfo        = Pwdpinfo::where('id', $id)->first();
    $user           = $pwdinfo->user_id;
    $user           = User::find($user);
    $user->softdel  = 'PWD-web-serviceprovider-' . auth()->user()->id;
    $user->update();
    return redirect()->back()->with('success', 'PWD`s is deleted successfully...!');
  }
  public function getassessmentreportbyid(Request $request, $id)
  {
    $data['assrpt'] = DB::table('assessmentreports')->where("id", $id)->select('*')->get();
    return response()->json($data);
  }
  public function getOTPofPWDs(Request $request)
  {
    $district = auth()->user()->district;
    if (auth()->user()->hasRole('serviceprovider')) {
      $OTPList = DB::select("SELECT name, phoneno, cnic, district, otp, DATE(created_at) AS created_date FROM users
      WHERE district = '$district' AND otp IS NOT NULL AND otpVerified IS NULL
      ORDER BY created_at DESC;");

      $districts = DB::select('select id, name from bdistricts');

      foreach ($OTPList as $otp) {
        foreach ($districts as $districtData) {
          if ($districtData->id == $otp->district) {
            $userData = [
              'name' => $otp->name,
              'phoneno' => $otp->phoneno,
              'cnic' => $otp->cnic,
              'otp' => $otp->otp,
              'created_date' => $otp->created_date,
              'district' => $districtData->name
            ];
            $OTPListWithData[] = $userData;
            break;
          }
        }
      }

      return view('serviceprovider.PhoneOTP', compact('OTPListWithData'));
    }
  }
  public function sprecord()
  {

    $query = DB::select("SELECT
        bdistricts.name AS district,
        bdistricts.id AS district_id,
        mboards.id AS board_id,
        mboards.name AS board,
        COUNT(DISTINCT CASE WHEN sp_olddata.cnic THEN sp_olddata.cnic END) AS total_sp_olddata,
        COUNT(DISTINCT CASE WHEN (sp_olddata.cnic NOT IN (SELECT cnic FROM pwdpinfos
            LEFT JOIN assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
            WHERE assessmentreports.regn IS NOT NULL)) THEN sp_olddata.cnic END) AS pending_sp_olddata,
        COUNT(DISTINCT CASE WHEN (sp_olddata.cnic IN (SELECT cnic FROM pwdpinfos
            LEFT JOIN assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
            WHERE assessmentreports.regn IS NOT NULL)) THEN sp_olddata.cnic END) AS lived_sp_olddata,
        COUNT(DISTINCT CASE WHEN (sp_olddata.cnic IN (SELECT cnic FROM pwdpinfos
            LEFT JOIN assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
            WHERE assessmentreports.regn IS NULL)) THEN sp_olddata.cnic END) AS inprocess_sp_olddata
    FROM sp_olddata
    INNER JOIN bdistricts ON bdistricts.id = sp_olddata.district
    INNER JOIN mboards ON mboards.id = sp_olddata.mboard_id
    GROUP BY mboards.name, mboards.id, bdistricts.id, bdistricts.name
    ORDER BY bdistricts.name
    ");

    return view('Director.sprecordstats', compact('query'));
  }

  // Update Request Module added in Service Provider

  public function updateRequest()
  {
    $userBoard = auth()->user()->board;
    $pendingCount = DB::table('updateddetails')
      ->join('pwdpinfos', 'updateddetails.pwdpinfo_id', '=', 'pwdpinfos.id')
      ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->whereNull('updateddetails.approval')
      ->where('assessmentreports.aboard', $userBoard)
      ->where('updateddetails.source', '=', auth()->user()->id)
      ->count();

    $rejectedCount = DB::table('updateddetails')
      ->join('pwdpinfos', 'updateddetails.pwdpinfo_id', '=', 'pwdpinfos.id')
      ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->where('updateddetails.approval', 0)
      ->where('assessmentreports.aboard', $userBoard)
      ->where('updateddetails.source', '=', auth()->user()->id)
      ->count();

    $approvedCount = DB::table('updateddetails')
      ->join('pwdpinfos', 'updateddetails.pwdpinfo_id', '=', 'pwdpinfos.id')
      ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->where('updateddetails.approval', 1)
      ->where('assessmentreports.aboard', $userBoard)
      ->where('updateddetails.source', '=', auth()->user()->id)
      ->count();

    return view('serviceprovider.updateRequest', compact('pendingCount', 'rejectedCount', 'approvedCount'));
  }

  public function updateCnic()
  {
    $userBoard = auth()->user()->board;
    $results = DB::select("
        SELECT pwdpinfos.id, users.name AS name, users.cnic AS cnic, assessmentreports.regnum AS regnum, pwdpinfos.regdate as regdate
        FROM pwdpinfos
        JOIN users ON users.id = pwdpinfos.user_id
        JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN updateddetails ON updateddetails.pwdpinfo_id = pwdpinfos.id AND updateddetails.field_name = 'cnic'
        WHERE assessmentreports.aboard = ?
        AND pwdpinfos.cnic REGEXP ?
        AND pwdpinfos.cnic NOT LIKE 'B0%'
        AND pwdpinfos.cnic NOT LIKE 'B1%'
        AND pwdpinfos.cnic NOT LIKE 'B2%'
        AND pwdpinfos.cnic NOT LIKE 'B3%'
        AND pwdpinfos.cnic NOT LIKE 'B4%'
        AND pwdpinfos.cnic NOT LIKE 'B5%'
        AND pwdpinfos.cnic NOT LIKE 'B6%'
        AND pwdpinfos.cnic NOT LIKE 'B7%'
        AND pwdpinfos.cnic NOT LIKE 'B8%'
        AND pwdpinfos.cnic NOT LIKE 'B9%'
        AND updateddetails.id IS NULL
        ORDER BY users.id DESC
    ", [$userBoard, '[a-zA-Z]']);

    return view('serviceprovider.updateCnic', compact('results'));
  }

  public function updateCnicForm($id)
  {
    $pwdpinfo    = Pwdpinfo::where('id', $id)->get();
    $userBoard   = auth()->user()->board;

    $results = DB::select("
          SELECT pwdpinfos.id AS id, users.name AS name, users.cnic AS ucnic, pwdpinfos.cnic AS rcnic
          FROM pwdpinfos
          JOIN users ON users.id = pwdpinfos.user_id
          JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
          WHERE assessmentreports.aboard = ?
          AND pwdpinfos.cnic REGEXP ?
          AND pwdpinfos.cnic NOT LIKE 'B0%'
          AND pwdpinfos.cnic NOT LIKE 'B1%'
          AND pwdpinfos.cnic NOT LIKE 'B2%'
          AND pwdpinfos.cnic NOT LIKE 'B3%'
          AND pwdpinfos.cnic NOT LIKE 'B4%'
          AND pwdpinfos.cnic NOT LIKE 'B5%'
          AND pwdpinfos.cnic NOT LIKE 'B6%'
          AND pwdpinfos.cnic NOT LIKE 'B7%'
          AND pwdpinfos.cnic NOT LIKE 'B8%'
          AND pwdpinfos.cnic NOT LIKE 'B9%'
          AND pwdpinfos.id = ?
          ORDER BY users.id DESC
      ", [$userBoard, '[a-zA-Z]', $id]);

    return view('serviceprovider.updateCnicForm', compact('results', 'pwdpinfo', 'id'));
  }

  public function updateCnicFormStore(Request $request, $id)
  {
    $rules = [
      'new_cnic'        => 'required',
      'ucnic'           => 'required',
      'rcnic'           => 'required',
      'attachment_type' => 'required',
    ];

    if ($request->input('attachment_type') == 'cnic') {
      $rules['cnic_front'] = 'required|file';
      $rules['cnic_back']  = 'required|file';
    }
    if ($request->input('attachment_type') == 'bform') {
      $rules['bform'] = 'required|file';
    }

    $validator = Validator::make($request->all(), $rules);
    if ($validator->fails()) {
      return redirect()->back()->withErrors($validator)->withInput();
    }
    DB::beginTransaction();

    try {
      $bformPath     = null;
      $cnicFrontPath = null;
      $cnicBackPath  = null;

      if ($request->hasFile('cnic_front')) {
        $cnicFrontPath = time() . '.' . $request->file('cnic_front')->extension();
        $request->file('cnic_front')->move(public_path('/uploads/temporary/'), $cnicFrontPath);
      }
      if ($request->hasFile('cnic_back')) {
        $cnicBackPath = rand() . '.' . $request->file('cnic_back')->extension();
        $request->file('cnic_back')->move(public_path('/uploads/temporary/'), $cnicBackPath);
      }
      if ($request->hasFile('bform')) {
        $bformPath = rand() . '.' . $request->file('bform')->extension();
        $request->file('bform')->move(public_path('/uploads/temporary/'), $bformPath);
      }

      $updatedDetail = Updateddetail::updateOrCreate(
        ['pwdpinfo_id'     => $id,],
        [
          'field_name'     => 'cnic',
          'field_newvalue' => $request->input('new_cnic'),
          'cnicf_attach'   => $cnicFrontPath,
          'cnicb_attach'   => $cnicBackPath,
          'bform_attach'   => $bformPath,
          'source'         => auth()->user()->id
        ]
      );

      DB::commit();

      return redirect()->route('serviceprovider.updateCnic')->with('success', 'CNIC updated successfully');
    } catch (\Exception $e) {
      DB::rollback();
      return redirect()->route('serviceprovider.updateCnicForm', $id)->with('error', 'Failed to update CNIC. Please try again.');
    }
  }

  public function cnicUserList($type)
  {
    $status = null;
    switch ($type) {
      case 'pending':
        $status = null;
        break;
      case 'rejected':
        $status = 0;
        break;
      case 'approved':
        $status = 1;
        break;
      default:
        abort(404);
    }

    $board = auth()->user()->board;

    $users = DB::table('pwdpinfos')
      ->join('users', 'pwdpinfos.user_id', '=', 'users.id')
      ->join('updateddetails', 'updateddetails.pwdpinfo_id', '=', 'pwdpinfos.id')
      ->where('updateddetails.approval', $status)
      ->where('updateddetails.source', '=', auth()->user()->id)
      ->select('users.name as name', 'pwdpinfos.cnic as cnic', 'pwdpinfos.phone as phone', 'pwdpinfos.district as district')
      ->get();

    $district   = DB::select('SELECT * FROM bdistricts');

    foreach ($users as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district) {
          $dat->district = $b->name;
        }
      }
    }

    return view('serviceprovider.cnicUserList', compact('users', 'type'));
  }

  public function duplicateCertificatePwds()
  {
    $duplicateRegnums = DB::table('pwd.assessmentreports')
      ->select('regnum')
      ->groupBy('regnum')
      ->havingRaw('COUNT(regnum) > 1')
      ->pluck('regnum');

    $duplicatePwds = DB::table('pwd.assessmentreports as ar')
      ->join('pwd.pwdpinfos as pi', 'pi.id', '=', 'ar.pwdpinfos_id')
      ->select('pi.firstname', 'pi.lastname', 'pi.father_spouse_name', 'pi.cnic', 'pi.phone', 'ar.regnum')
      ->whereNotNull('ar.regn')
      ->whereIn('ar.regnum', $duplicateRegnums)
      ->whereNull('ar.pcrdp_flag')
      ->orderBy('ar.regnum', 'asc')
      ->get();

    $totalUsers = count($duplicatePwds);

    return view('serviceprovider.duplicateCertificatePwds', compact('duplicatePwds', 'totalUsers'));
  }

  public function editDuplicateCertificate($id)
  {
    $decodedId = urldecode($id);
    $certificate = DB::table('pwd.assessmentreports as ar')
      ->join('pwd.pwdpinfos as pi', 'pi.id', '=', 'ar.pwdpinfos_id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'ar.pwdpinfos_id')
      ->leftJoin('olddatas', 'olddatas.certificate_no', '=', 'ar.regnum')
      ->leftJoin('sp_olddata', 'sp_olddata.regnum', '=', 'ar.regnum')
      ->leftJoin('thqs', 'thqs.certificate_no', '=', 'ar.regnum')
      ->leftJoin('oldestdatas', function ($join) {
        $join->on(DB::raw("CONCAT('PCRDP/', SUBSTRING_INDEX(SUBSTRING_INDEX(olddatas.certificate_no, '(', -1), ')', 1), '/', SUBSTRING_INDEX(SUBSTRING_INDEX(olddatas.certificate_no, '-', -2), '-', 1), '-PB-', SUBSTRING_INDEX(olddatas.certificate_no, '-', -1))"), '=', 'ar.regnum');
      })
      ->select(
        'ar.id',
        'ar.regnum',
        'pi.firstname',
        'pi.lastname',
        'docforms.reportfile2',
        'olddatas.certificate_image as oldcertiimg',
        'sp_olddata.attachment_dc',
        'thqs.certificate_image as thqimg',
        'oldestdatas.certificate_image as oldestimg',
      )
      ->where('ar.regnum', $decodedId)
      ->first();

    if (!$certificate) {
      return redirect()->back()->with('error', 'Certificate not found.');
    }
    // dd($certificate);
    $oldPcrdpParts = explode('/', $certificate->regnum);
    $regdt = $oldPcrdpParts[1] ?? '';
    $regd = $oldPcrdpParts[2] ?? '';

    $regbWithPB = $oldPcrdpParts[3] ?? '';
    $regbParts = explode('-PB-', $regbWithPB);
    $regb = $regbParts[0] ?? '';

    $regn = $regbParts[1] ?? '';
    // dd($regdt,$regd,$regb,$regn);

    return view('serviceprovider.editDuplicateCertificate', compact('certificate', 'regdt', 'regd', 'regb', 'regn'));
  }

  public function updateDuplicateCertificate(Request $request, $id)
  {
    $decodedId = str_replace('-', '/', $id);
    $request->validate([
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => 'required',
    ]);

    $newPcrdp = 'PCRDP/' . $request->regdt . '/' . $request->regd . '/' . $request->regb . '-PB-' . $request->regn;
    $array = explode('-', $newPcrdp);

    if (count($array) > 3) {
      $duplicate = Assessmentreport::where('regnum', $newPcrdp)
      ->get();
      foreach($duplicate as $d){
        $d->pcrdp_flag = 1;
        $d->save();
      }
    } else {
      $duplicate = Assessmentreport::where('regnum', $newPcrdp)
      ->get();
      foreach($duplicate as $d){
        $d->pcrdp_flag = 1;
        $d->save();
      }
    }

    $exists = DB::table('assessmentreports')->where('regnum', $newPcrdp)->exists();
    if ($exists) {
      return redirect()->back()->with('error', 'This PCRDP number already exists. Please refresh the page and try another PCRDP number.');
    }

    $update = DB::table('assessmentreports')
    ->where('id', $id)
      ->update([
         'regnum' => $newPcrdp,
         'regn' => $request->regn,
         'pcrdp_flag' => 2,
    ]);

    return redirect()->route('duplicateCertificatePwds')->with('success', 'PCRDP number updated successfully.');
  }

  public function pwdsWithPcrdpFlag()
  {
    $usersWithPcrdpFlag = DB::table('pwd.assessmentreports as ar')
    ->join('pwd.pwdpinfos as pi', 'pi.id', '=', 'ar.pwdpinfos_id')
    ->select('pi.firstname', 'pi.lastname', 'pi.father_spouse_name', 'pi.cnic', 'pi.phone', 'ar.regnum')
    ->where('ar.pcrdp_flag', 1)
    ->orderBy('ar.regnum', 'asc')
    ->get();

    $totalUsers = count($usersWithPcrdpFlag);

    return view('serviceprovider.pwdsWithPcrdpFlag', compact('usersWithPcrdpFlag', 'totalUsers'));
  }

  public function updatedPcrdpList()
  {
    $updatedPcrdpList = DB::table('pwd.assessmentreports as ar')
    ->join('pwd.pwdpinfos as pi', 'pi.id', '=', 'ar.pwdpinfos_id')
    ->select('pi.firstname', 'pi.lastname', 'pi.father_spouse_name', 'pi.cnic', 'pi.phone', 'ar.regnum')
    ->where('ar.pcrdp_flag', 2)
    ->orderBy('ar.regnum', 'asc')
    ->get();

    $totalUsers = count($updatedPcrdpList);

    return view('serviceprovider.updatedPcrdpList', compact('updatedPcrdpList', 'totalUsers'));
  }


}
