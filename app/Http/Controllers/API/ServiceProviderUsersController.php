<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Bdistrict;
use App\Models\User;
use App\Models\BDivision;
use App\Models\Pwdpinfo;
use App\Models\Serprofiller;
use App\Models\Serviceprovider;
use Spatie\Permission\Models\Role;
use App\Models\Docprofile;
use App\Models\Pwdpedu;
use App\Models\Pwdpfile;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use Illuminate\Support\Facades\Http;
use DB;
use Hash;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServiceProviderUsersController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function serviceproviderdashboard($uid)
  {
    $user1 = $uid;
    $user =  Docprofile::all()->where('user_id', $user1)->first();
    $bmtotal  = DB::connection('mysql5')
      ->table('users')
      ->where('users.source', 'like', '%serviceprovider-%' . $user1 . '%')
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('regforms')
          ->whereRaw('regforms.user_id = users.id');
      })
      ->count();

    $drtc = DB::select("
            SELECT
                COUNT(id) AS total,
                COUNT(CASE WHEN DATE(created_at) = DATE(NOW()) THEN id END) AS current_day,
                COUNT(CASE WHEN MONTH(created_at) = MONTH(NOW()) THEN id END) AS current_month,
                COUNT(CASE WHEN YEAR(created_at) = YEAR(NOW()) THEN id END) AS current_year
            FROM
                formdrtcs
            WHERE
                user_id = :user_id", ['user_id' => $user1]);


    $currentDate = Carbon::now()->toDateString();
    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;
    $bmtoday  = DB::connection('mysql5')
      ->table('users')
      ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
      ->where('users.source', 'like', '%serviceprovider-%' . $user1 . '%')
      ->where('reg_date', $currentDate)
      ->count();
    $bmmonth  = DB::connection('mysql5')
      ->table('users')
      ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
      ->where('users.source', 'like', '%serviceprovider-%' . $user1 . '%')
      ->whereMonth('reg_date', $currentMonth)
      ->count();
    $bmyear  = DB::connection('mysql5')
      ->table('users')
      ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
      ->where('users.source', 'like', '%serviceprovider-%' . $user1 . '%')
      ->whereYear('reg_date', $currentYear)
      ->count();

    $pwdtillappointment = DB::SELECT("
            SELECT
                COUNT(DISTINCT CASE WHEN appointments.id IS NOT NULL THEN appointments.id END) AS total,
                COUNT(DISTINCT CASE WHEN DATE(appointments.created_at) = CURDATE() THEN appointments.id END) AS today,
                COUNT(DISTINCT CASE WHEN MONTH(appointments.created_at) = $currentMonth THEN appointments.id END) AS monthly,
                COUNT(DISTINCT CASE WHEN YEAR(appointments.created_at) = $currentYear THEN appointments.id END) AS yearly
            FROM users
            LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
            LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id
            WHERE users.source LIKE '%serviceprovider-%{$user1}%'
                AND EXISTS (
                    SELECT 1
                    FROM appointments
                    WHERE appointments.pwdpinfos_id = pwdpinfos.id
                )
            GROUP BY appointments.id
        ");

    if ($user != "") {
      $user = $user->user_id;
    } else {
      $user = "";
    }
    return response()->json(
      [
        'msg' => 'Service Provider Dashboard Counts',
        'user' => $user,
        'bmtotal' =>  $bmtotal,
        'bmtoday' =>  $bmtoday,
        'bmmonth' =>  $bmmonth,
        'bmyear' =>  $bmyear,
        'drtc' =>  $drtc,
        'bmyear' =>  $bmyear,
        'pwdtillappointment' =>  $pwdtillappointment,
        'status' => 200
      ],
      200
    );
  }
  public function baitulmaalfiller(Request $request, $uid, $bid)
  {
    $user_id                            = $uid;
    // $serviceprovider                    = Serviceprovider::where('user_id', $user_id)->first();
    // $serviceprovider_id                 = $serviceprovider->id;

    // $serprofiller                       = new Serprofiller();
    // $serprofiller->user_id              = $user_id;
    // $serprofiller->serviceprovider_id   = $serviceprovider_id;
    // $serprofiller->name                 = $request->name;
    // $serprofiller->cnic                 = $request->cnic;
    // $serprofiller->phone                = $request->phone;
    // $serprofiller->district_id          = $request->district;
    // $serprofiller->save();
    // view required
    $board = $bid;
    $mboard = DB::select("SELECT name from mboards where id = $board")[0]->name;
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

    $user       = $user_id;
    return response()->json(
      [
        'msg' => 'Bait ul Maal List',
        'registerserviceprovider' => $registerserviceprovider,
        'district' =>  $district,
        'tehsil' =>  $tehsil,
        'user_id' =>  $user_id,
        'status' => 200
      ],
      200
    );
  }

  public function searchBMUser(Request $request, $uid, $bid, $key)
  {
    $user_id                            = $uid;
    // $serviceprovider                    = Serviceprovider::where('user_id', $user_id)->first();
    // $serviceprovider_id                 = $serviceprovider->id;

    // $serprofiller                       = new Serprofiller();
    // $serprofiller->user_id              = $user_id;
    // $serprofiller->serviceprovider_id   = $serviceprovider_id;
    // $serprofiller->name                 = $request->name;
    // $serprofiller->cnic                 = $request->cnic;
    // $serprofiller->phone                = $request->phone;
    // $serprofiller->district_id          = $request->district;
    // $serprofiller->save();
    // view required
    $board = $bid;
    $mboard = DB::select("SELECT name from mboards where id = $board")[0]->name;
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
      ->where(function ($query) use ($key) {
        $query->where('users.cnic', 'like', '%' . $key . '%')
          ->orWhere('users.name', 'like', '%' . $key . '%');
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

    $user       = $user_id;
    return response()->json(
      [
        'msg' => 'Bait ul Maal List',
        'registerserviceprovider' => $registerserviceprovider,
        'district' =>  $district,
        'tehsil' =>  $tehsil,
        'user_id' =>  $user_id,
        'status' => 200
      ],
      200
    );
  }
  function getCategories()
  {
    $categories = DB::connection('mysql5')->select('SELECT id, name FROM category_id where id < 5');
    return response()->json(
      [
        'msg' => 'BM Registration Categories',
        'categories' => $categories,
        'status' => 200
      ],
      200
    );
  }

  public function serviceprovider_regstore(Request $request, $uid)
  {

    $district = DB::connection('mysql5')->table('districts')->get();
    $tehsil   = DB::connection('mysql5')->table('tehsils')->get();
    $data = $request->validate([
      'district' => '',
      'tehsil' => '',
      'user_id' => '',
      'image' => '',
      'category' => '',
      'disable' =>  '',
      'pcrdp' =>  '',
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
      'source' => ''
    ]);
    $currentTimestamp       = date("Y-m-d H:i:s");
    $data['reg_date']       = date('Y-m-d');
    $data['category']       = $request->cat;
    $data['cnic']           = $request->bmcnic;
    $data['created_at']     = $currentTimestamp;
    $data['updated_at']     = $currentTimestamp;
    if ($data['source'] == 'PWD') {
      $data['source']         = 'pwd-app';
      $data['appdata']        = '4';
    } else {
      $data['source']         = 'pwd-app-serviceprovider-' . $uid;
      $data['appdata']        = '3';
    }

    if ($data['service'] == 'Yes') {
      $data['otherservice'] = json_encode($data['otherservice']);
    } else {
      $data['otherservice'] = null;
    }
    if ($request->has('image')) {
      $fileName = $request->applicantname . '_image' . '.png';
      $data['image'] = $fileName;
      $image = $request->file('image');
      $base64image = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
      $base64['image'] = $fileName;
      $base64['base64image'] = $base64image;
    }
    if (request()->affidavite != '') {
      $data['affidavite'] = $request['affidavite'];
      if (request()->file('affidavite')) {
        $fileName = time() . request()->file('affidavite')->getClientOriginalName();
        $data['affidavite'] = $fileName;
        $affidavite = $request->file('affidavite');
        $base64affidavite = 'data:image/png;base64,' . base64_encode(file_get_contents($affidavite));
        $base64['affidavite'] = $fileName;
        $base64['base64affidavite'] = $base64affidavite;
      }
    }
    if ($data['disable'] == 'yes') {
      $validatorp = Validator::make($request->all(), [
        'regdt' => 'required',
        'regd' => 'required',
        'regb' => 'required',
        'regn' => 'required',
      ])->stopOnFirstFailure(true);
      $pn =   'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
      $data = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$pn'");
      if (empty($data)) {
        return response()->json(
          [
            'msg' => 'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for a disability certificate. If you have a disability certificate and your record is not found in the system, visit the above link and register your complaint there',
            'status' => 200
          ],
          200
        );
      }

      $data['pcrdp'] = 'PRCDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    } else {
      $data['pcrdp'] = 'NO';
    }
    // Tehsil_sr
    $bmu  = DB::connection('mysql5')->table('users')->where('id', $data['user_id'])->first();
    $d = $bmu->district_id;
    $t = $bmu->tehsil_id;
    $dn = DB::connection('mysql5')->select("SELECT dname  from districts where id = '$d' ")[0]->dname;
    $tn = DB::connection('mysql5')->select("SELECT tname  from tehsils where id = '$t' ")[0]->tname;
    if ($d == '1' && ($t == '5' || $t == '1')) {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '1' or tehsil = '5' )  order by id desc limit 1")[0]->regn;
        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    } elseif ($d == '1' && ($t == '4' || $t == '156')) {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '156' or tehsil = '4' ) order by id desc limit 1")[0]->regn;

        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    } elseif ($d == '1') {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and tehsil = '$t'  order by id desc limit 1")[0]->regn;
        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    } else {
      try {
        $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d'  order by id desc limit 1")[0]->regn;
        $ex = explode("-", $regn);
        $reg = $ex[1] + 1;
      } catch (\Exception $ex) {
        $reg = '1';
      }
      $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
    }
    // end_tehsil_sr

    // PMTCode

      // try {

      //     $client = new Client([
      //         'timeout' => 20,
      //         'connect_timeout' => 10
      //     ]);

      //     $response = $client->request(
      //         'POST',
      //         'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345',
      //         [
      //             'headers' => [
      //                 'Accept' => 'application/json',
      //                 'Content-Type' => 'application/json',
      //             ],
      //         ]
      //     );

      //     $da = json_decode($response->getBody(), true);

      //     $autho = $da['token'] ?? null;

      //     if ($autho) {

      //         $client1 = new Client([
      //             'timeout' => 20,
      //             'connect_timeout' => 10
      //         ]);

      //         $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC=' . $request->bmcnic;

      //         $headers = [
      //             'Authorization' => 'Bearer ' . $autho,
      //             'Content-Type' => 'application/json',
      //         ];

      //         $response1 = $client1->post($url, [
      //             'headers' => $headers,
      //         ]);

      //         if ($response1->getStatusCode() == 200) {

      //             $pmt = json_decode($response1->getBody(), true);

      //             $data['pmtcode'] = $pmt['pmT_SCALED'] ?? null;
      //         } else {

      //             $data['pmtcode'] = null;
      //         }

      //     } else {

      //         $data['pmtcode'] = null;
      //     }

      // } catch (\Exception $e) {

      //     $data['pmtcode'] = null;

      //     \Log::error('BISP API Error: ' . $e->getMessage());
      // }

    // end_PMTcode

    $regform  = DB::connection('mysql5')->table('regforms')->insert($data);
    $regform  = DB::connection('mysql5')->table('regforms')->where('user_id', $data['user_id'])->first();
    $regid    = $regform->id;
    $name     = $regform->applicantname;
    //SMS CODE
    $datanum        = $request->bmcontact;
    $securityKey    = config('services.messagepitb.securityKey');
    $dataNumber     = $datanum;
    $smsText = 'آپ کی درخواست کامیابی کے ساتھ جمع کر دی گئی ہے۔ تصدیق اور منظوری کے بعد آپ کو مطلع کیا جائے گا';
    $model  = array(
      'phone_no'    => $dataNumber,
      'sms_text'    => $smsText,
      'sec_key'    => $securityKey,
      'sms_language'    => 'urdu'
    );
    $post_string    = http_build_query($model);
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
    $gr = $curl_response;
    $res_txt = json_decode($gr);

    $data1 = request()->validate([
      'relatives.*.rname' => '',
      'relatives.*.rrelation' => '',
      'relatives.*.rage' => '',
      'relatives.*.roccupation' => '',
      'relatives.*.reducation' => '',
      'relatives.*.rincome' => '',
    ]);
    if (count($request->rname) > 0) {
      foreach ($request->rname as $relatives => $v) {
        if ($data['source'] == 'PWD') {
          $data1 = array(
            'regform_id'    => $regform->id,
            'rname'         => $request->rname[$relatives],
            'rrelation'     => $request->rrelation[$relatives],
            'rage'          => $request->rage[$relatives],
            'roccupation'   => $request->roccupation[$relatives],
            'reducation'    => $request->reducation[$relatives],
            'rincome'       => $request->rincome[$relatives],
            'source'        => 'pwd-app',
            'appdata'       => '4',
          );
        } else {
          $data1 = array(
            'regform_id'    => $regform->id,
            'rname'         => $request->rname[$relatives],
            'rrelation'     => $request->rrelation[$relatives],
            'rage'          => $request->rage[$relatives],
            'roccupation'   => $request->roccupation[$relatives],
            'reducation'    => $request->reducation[$relatives],
            'rincome'       => $request->rincome[$relatives],
            'source'        => 'pwd-app-serviceprovider-' . $uid,
            'appdata'       => '3',
          );
        }



        $d = array();
        array_push($d, $data1);
        $data['regform_id'] = $regform->id;
        DB::connection('mysql5')->table('relatives')->Insert($d);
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

      ]);
      $dataedu['regform_id'] = $regform->id;
      $dataedu['fcnic']     = $request['fcnic'];
      if ($request->file('fcnic')) {
        $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
        $dataedu['fcnic']       = $fileName;
        $fcnic                  = $request->file('fcnic');
        $base64fcnic            = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnic));
        $base64['fcnic']        = $fileName;
        $base64['base64fcnic']  = $base64fcnic;
      }
      $dataedu['fcnicback'] = $request['fcnicback'];
      if ($request->file('fcnicback')) {
        $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
        $dataedu['fcnicback'] = $fileName;
        $fcnicback = $request->file('fcnicback');
        $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
        $base64['fcnicback'] = $fileName;
        $base64['base64fcnicback'] = $base64fcnicback;
      }
      $dataedu['scnic'] = $request['scnic'];
      if ($request->file('scnic')) {
        $fileName               = time() . request()->file('scnic')->getClientOriginalName();
        $dataedu['scnic'] = $fileName;
        $scnic = $request->file('scnic');
        $base64scnic = 'data:image/png;base64,' . base64_encode(file_get_contents($scnic));
        $base64['scnic'] = $fileName;
        $base64['base64scnic'] = $base64scnic;
      }
      $dataedu['scnicback'] = $request['scnicback'];
      if ($request->file('scnicback')) {
        $fileName               = time() . request()->file('scnicback')->getClientOriginalName();

        $dataedu['scnicback'] = $fileName;
        $scnicback = $request->file('scnicback');
        $base64scnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($scnicback));
        $base64['scnicback'] = $fileName;
        $base64['base64scnicback'] = $base64scnicback;
      }
      $dataedu['slip'] = $request['slip'];
      if ($request->file('slip')) {
        $fileName               = time() . request()->file('slip')->getClientOriginalName();

        $dataedu['slip'] = $fileName;
        $slip = $request->file('slip');
        $base64slip = 'data:image/png;base64,' . base64_encode(file_get_contents($slip));
        $base64['slip'] = $fileName;
        $base64['base64slip'] = $base64slip;
      }
      $dataedu['deathcerti'] = $request['deathcerti'];
      if ($request->file('deathcerti')) {
        $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
        $dataedu['deathcerti'] = $fileName;
        $deathcerti = $request->file('deathcerti');
        $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
        $base64['deathcerti'] = $fileName;
        $base64['base64deathcerti'] = $base64deathcerti;
      }
      $dataedu['disablecerti'] = $request['disablecerti'];
      if ($request->file('disablecerti')) {
        $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
        $dataedu['disablecerti'] = $fileName;
        $disablecerti = $request->file('disablecerti');
        $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
        $base64['disablecerti'] = $fileName;
        $base64['base64disablecerti'] = $base64disablecerti;
      }
      $dataedu['admcerti'] = $request['admcerti'];
      if ($request->file('admcerti')) {
        $fileName               = time() . request()->file('admcerti')->getClientOriginalName();
        $dataedu['admcerti'] = $fileName;
        $admcerti = $request->file('admcerti');
        $base64admcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($admcerti));
        $base64['admcerti'] = $fileName;
        $base64['base64admcerti'] = $base64admcerti;
      }
      $dataedu['resultcard'] = $request['resultcard'];
      if ($request->file('resultcard')) {
        $fileName               = time() . request()->file('resultcard')->getClientOriginalName();
        $dataedu['resultcard'] = $fileName;
        $resultcard = $request->file('resultcard');
        $base64resultcard = 'data:image/png;base64,' . base64_encode(file_get_contents($resultcard));
        $base64['resultcard'] = $fileName;
        $base64['base64resultcard'] = $base64resultcard;
      }
      $dataedu['scholcerti'] = $request['scholcerti'];
      if ($request->file('scholcerti')) {
        $fileName               = time() . request()->file('scholcerti')->getClientOriginalName();
        $dataedu['scholcerti'] = $fileName;
        $scholcerti = $request->file('scholcerti');
        $base64scholcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($scholcerti));
        $base64['scholcerti'] = $fileName;
        $base64['base64scholcerti'] = $base64scholcerti;
      }
      $dataedu['hostelcerti'] = $request['hostelcerti'];
      if ($request->file('hostelcerti')) {
        $fileName               = time() . request()->file('hostelcerti')->getClientOriginalName();
        $dataedu['hostelcerti'] = $fileName;
        $hostelcerti = $request->file('hostelcerti');
        $base64hostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($hostelcerti));
        $base64['hostelcerti'] = $fileName;
        $base64['base64hostelcerti'] = $base64hostelcerti;
      }
      $dataedu['nohostelcerti'] = $request['nohostelcerti'];
      if ($request->file('nohostelcerti')) {
        $fileName               = time() . request()->file('nohostelcerti')->getClientOriginalName();
        $dataedu['nohostelcerti'] = $fileName;
        $nohostelcerti = $request->file('nohostelcerti');
        $base64nohostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($nohostelcerti));
        $base64['nohostelcerti'] = $fileName;
        $base64['base64nohostelcerti'] = $base64nohostelcerti;
      }
      if ($data['source'] == 'PWD') {
        $dataedu['source'] = 'pwd-app';
        $dataedu['appdata'] = '4';
      } else {

        $dataedu['source'] = 'pwd-app-serviceprovider-' . $uid;
        $dataedu['appdata'] = '3';
      }

      $educationform = DB::connection('mysql5')->table('educationforms')->insert($dataedu);
      $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
      // if ($response->successful()) {
      return response()->json(
        [
          'success' => 'BM Registration Form Uploaded...!',
          'regform_id' => $regform->id,
          'request' => $request->all(),
          'status' => 200
        ],
        200
      );
      // }

    } elseif ($request->cat == '2') {
      if ($request->cat == 2) {
        $data1 = $request->validate([
          'gender' => 'required|string|in:Female',
        ]);
      }
      $datamarg = $request->validate([
        'regform_id' => '',
        'sourceofincome' => '',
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
        'adate' => 'nullable|min:6|max:255|date|after_or_equal:today - 90 days| before_or_equal:today',
        'regname' => '',
        'regaddress' => '',
        'nikahnama' => '',
        'groomcnicfront' => '',
        'groomcnicback' => '',
        'bridecnicfront' => '',
        'bridecnicback' => '',
        'pmtcode' => '',
      ]);

      $datamarg['regform_id'] = $regform->id;
      //nikahnama

      if (request()->nikahnama != '') {
        $data['nikahnama'] = $request['nikahnama'];
        if ($request->file('nikahnama')) {
          $fileName               = time() . request()->file('nikahnama')->getClientOriginalName();
          $datamarg['nikahnama'] = $fileName;
          $nikahnama = $request->file('nikahnama');
          $base64nikahnama = 'data:image/png;base64,' . base64_encode(file_get_contents($nikahnama));
          $base64['nikahnama'] = $fileName;
          $base64['base64nikahnama'] = $base64nikahnama;
        }
      }

      $datamarg['groomcnicfront'] = $request['groomcnicfront'];

      if ($request->file('groomcnicfront')) {
        $fileName               = time() . request()->file('groomcnicfront')->getClientOriginalName();
        $datamarg['groomcnicfront'] = $fileName;
        $groomcnicfront = $request->file('groomcnicfront');
        $base64groomcnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicfront));
        $base64['groomcnicfront'] = $fileName;
        $base64['base64groomcnicfront'] = $base64groomcnicfront;
      }

      $datamarg['groomcnicback'] = $request['groomcnicback'];

      if ($request->file('groomcnicback')) {
        $fileName               = time() . request()->file('groomcnicback')->getClientOriginalName();
        $datamarg['groomcnicback'] = $fileName;
        $groomcnicback = $request->file('groomcnicback');
        $base64groomcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicback));
        $base64['groomcnicback'] = $fileName;
        $base64['base64groomcnicback'] = $base64groomcnicback;
      }

      $datamarg['bridecnicfront'] = $request['bridecnicfront'];

      if ($request->file('bridecnicfront')) {
        $fileName               = time() . request()->file('bridecnicfront')->getClientOriginalName();
        $datamarg['bridecnicfront'] = $fileName;
        $bridecnicfront = $request->file('bridecnicfront');
        $base64bridecnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicfront));
        $base64['bridecnicfront'] = $fileName;
        $base64['base64bridecnicfront'] = $base64bridecnicfront;
      }

      $datamarg['bridecnicback'] = $request['bridecnicback'];
      if ($request->file('bridecnicback')) {
        $fileName               = time() . request()->file('bridecnicback')->getClientOriginalName();
        $datamarg['bridecnicback'] = $fileName;
        $bridecnicback = $request->file('bridecnicback');
        $base64bridecnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicback));
        $base64['bridecnicback'] = $fileName;
        $base64['base64bridecnicback'] = $base64bridecnicback;
      }
      if ($data['source'] == 'PWD') {
        $datamarg['source'] = 'pwd-app';
        $datamarg['appdata'] = '4';
      }
      else{

        $datamarg['source'] = 'pwd-app-serviceprovider-' . $uid;
        $datamarg['appdata'] = '3';
      }
      $marriageform = DB::connection('mysql5')->table('marriageforms')->insert($datamarg);
      $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
      return response()->json(
        [
          'success' => 'BM Registration Form Uploaded...!',
          'regform_id' => $regform->id,
          'request' => $request->all(),
          'status' => 200
        ],
        200
      );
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
      ]);

      $datamed['regform_id'] = $regform->id;
      $datamed['fcnic'] = $request['fcnic'];
      if ($request->file('fcnic')) {
        $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
        $datamed['fcnic'] = $fileName;
        $bridecnicback = $request->file('fcnic');
        $base64fcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicback));
        $base64['fcnic'] = $fileName;
        $base64['base64fcnic'] = $base64fcnic;
      }

      $datamed['fcnicback'] = $request['fcnicback'];
      if ($request->file('fcnicback')) {
        $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
        $datamed['fcnicback'] = $fileName;
        $fcnicback = $request->file('fcnicback');
        $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
        $base64['fcnicback'] = $fileName;
        $base64['base64fcnic'] = $base64fcnicback;
      }

      if ($datamed['source'] == 'PWD') {
        $datamed['source']         = 'pwd-app';
        $datamed['appdata']        = '4';
      } else {
        $datamed['source']         = 'pwd-app-serviceprovider-' . $uid;
        $datamed['appdata']        = '3';
      }

      $medicalform  = DB::connection('mysql5')->table('medicalforms')->insert($datamed);
      $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);

      return response()->json(
        [
          'success' => 'BM Registration Form Uploaded...!',
          'regform_id' => $regform->id,
          'request' => $request->all(),
          'status' => 200
        ],
        200
      );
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

      ]);
      $datadis['regform_id'] = $regform->id;
      $datadis['deathcerti'] = $request['deathcerti'];
      if ($request->file('deathcerti')) {
        $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
        $datadis['deathcerti']  = $fileName;
        $deathcerti = $request->file('deathcerti');
        $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
        $base64['deathcerti'] = $fileName;
        $base64['base64deathcerti'] = $base64deathcerti;
      }
      $datadis['disablecerti'] = $request['disablecerti'];
      if ($request->file('disablecerti')) {
        $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
        $datadis['disablecerti'] = $fileName;
        $disablecerti = $request->file('disablecerti');
        $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
        $base64['disablecerti'] = $fileName;
        $base64['base64disablecerti'] = $base64disablecerti;
      }

      $datadis['cnicfront'] = $request['cnicfront'];
      if ($request->file('cnicfront')) {
        $fileName               = time() . request()->file('cnicfront')->getClientOriginalName();
        $datadis['cnicfront'] = $fileName;
        $cnicfront = $request->file('cnicfront');
        $base64cnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($cnicfront));
        $base64['cnicfront'] = $fileName;
        $base64['base64cnicfront'] = $base64cnicfront;
      }

      $datadis['backcnic'] = $request['backcnic'];
      if ($request->file('backcnic')) {
        $fileName               = time() . request()->file('backcnic')->getClientOriginalName();
        $datadis['backcnic'] = $fileName;
        $backcnic = $request->file('backcnic');
        $base64backcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($backcnic));
        $base64['backcnic'] = $fileName;
        $base64['base64backcnic'] = $base64backcnic;
      }

      if ($datadis['source'] == 'PWD') {
        $datadis['source']         = 'pwd-app';
        $datadis['appdata']        = '4';
      } else {
        $datadis['source']         = 'pwd-app-serviceprovider-' . $uid;
        $datadis['appdata']        = '3';
      }


      $disableform = DB::connection('mysql5')->table('disableforms')->insert($datadis);
      $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
      return response()->json(
        [
          'success' => 'BM Registration Form Uploaded...!',
          'regform_id' => $regform->id,
          'request' => $request->all(),
          'status' => 200
        ],
        200
      );
    }
  }

// public function serviceprovider_regstore(Request $request, $uid)
// {
//     $district = DB::connection('mysql5')->table('districts')->get();
//     $tehsil   = DB::connection('mysql5')->table('tehsils')->get();
//     $data = $request->validate([
//         'district' => '',
//         'tehsil' => '',
//         'user_id' => '',
//         'image' => '',
//         'category' => '',
//         'disable' => '',
//         'pcrdp' => '',
//         'applicantname' => '',
//         'fathername' => '',
//         'cnic' => '',
//         'contact' => '',
//         'dob' => '',
//         'agegroup' => '',
//         'gender' => '',
//         'address' => '',
//         'paddress' => '',
//         'yourincome' => '',
//         'parentincome' => '',
//         'affidavite' => '',
//         'service' => '',
//         'otherservice' => '',
//         'reg_date' => '',
//         'source' => ''
//     ]);
//     $currentTimestamp       = date("Y-m-d H:i:s");
//     $data['reg_date']       = date('Y-m-d');
//     $data['category']       = $request->cat;
//     $data['cnic']           = $request->bmcnic;
//     $data['created_at']     = $currentTimestamp;
//     $data['updated_at']     = $currentTimestamp;
//     if ($data['source'] == 'PWD') {
//         $data['source']         = 'pwd-app';
//         $data['appdata']        = '4';
//     } else {
//         $data['source']         = 'pwd-app-serviceprovider-' . $uid;
//         $data['appdata']        = '3';
//     }

//     if ($data['service'] == 'Yes') {
//         $data['otherservice'] = json_encode($data['otherservice']);
//     } else {
//         $data['otherservice'] = null;
//     }
//     if ($request->has('image')) {
//         $fileName = $request->applicantname . '_image' . '.png';
//         $data['image'] = $fileName;
//         $image = $request->file('image');
//         $base64image = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
//         $base64['image'] = $fileName;
//         $base64['base64image'] = $base64image;
//     }
//     if (request()->affidavite != '') {
//         $data['affidavite'] = $request['affidavite'];
//         if (request()->file('affidavite')) {
//             $fileName = time() . request()->file('affidavite')->getClientOriginalName();
//             $data['affidavite'] = $fileName;
//             $affidavite = $request->file('affidavite');
//             $base64affidavite = 'data:image/png;base64,' . base64_encode(file_get_contents($affidavite));
//             $base64['affidavite'] = $fileName;
//             $base64['base64affidavite'] = $base64affidavite;
//         }
//     }
//     if ($data['disable'] == 'yes') {
//         $validatorp = Validator::make($request->all(), [
//             'regdt' => 'required',
//             'regd' => 'required',
//             'regb' => 'required',
//             'regn' => 'required',
//         ])->stopOnFirstFailure(true);
//         $pn = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
//         $data_check = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$pn'");
//         if (empty($data_check)) {
//             return response()->json(
//                 [
//                     'msg' => 'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for a disability certificate. If you have a disability certificate and your record is not found in the system, visit the above link and register your complaint there',
//                     'status' => 200
//                 ],
//                 200
//             );
//         }

//         $data['pcrdp'] = 'PRCDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
//     } else {
//         $data['pcrdp'] = 'NO';
//     }
//     // Tehsil_sr
//     $bmu  = DB::connection('mysql5')->table('users')->where('id', $data['user_id'])->first();
//     $d = $bmu->district_id;
//     $t = $bmu->tehsil_id;
//     $dn = DB::connection('mysql5')->select("SELECT dname from districts where id = '$d' ")[0]->dname;
//     $tn = DB::connection('mysql5')->select("SELECT tname from tehsils where id = '$t' ")[0]->tname;
//     if ($d == '1' && ($t == '5' || $t == '1')) {
//         try {
//             $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '1' or tehsil = '5' ) order by id desc limit 1")[0]->regn;
//             $ex = explode("-", $regn);
//             $reg = $ex[1] + 1;
//         } catch (\Exception $ex) {
//             $reg = '1';
//         }
//         $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     } elseif ($d == '1' && ($t == '4' || $t == '156')) {
//         try {
//             $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '156' or tehsil = '4' ) order by id desc limit 1")[0]->regn;
//             $ex = explode("-", $regn);
//             $reg = $ex[1] + 1;
//         } catch (\Exception $ex) {
//             $reg = '1';
//         }
//         $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     } elseif ($d == '1') {
//         try {
//             $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and tehsil = '$t' order by id desc limit 1")[0]->regn;
//             $ex = explode("-", $regn);
//             $reg = $ex[1] + 1;
//         } catch (\Exception $ex) {
//             $reg = '1';
//         }
//         $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     } else {
//         try {
//             $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' order by id desc limit 1")[0]->regn;
//             $ex = explode("-", $regn);
//             $reg = $ex[1] + 1;
//         } catch (\Exception $ex) {
//             $reg = '1';
//         }
//         $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
//     }
//     // end_tehsil_sr

//     // PMTCode
//     $client = new Client();
//     $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
//         'headers' => [
//             'Accept' => 'application/json',
//             'Content-Type' => 'application/json',
//         ],
//     ]);
//     $da = json_decode($response->getBody(), true);
//     $autho = $da['token'];
//     $client1 = new Client();
//     $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC=' . $request->bmcnic;
//     $headers = [
//         'Authorization' => 'Bearer ' . $autho,
//         'Content-Type' => 'application/json',
//     ];
//     $response1 = $client1->post($url, [
//         'headers' => $headers,
//     ]);
//     $pmt      = json_decode($response1->getBody(), true);
//     $pmtcode  = $pmt['pmT_SCALED'];
//     $data['pmtcode'] = $pmtcode;
//     // end_PMTcode

//     $regform  = DB::connection('mysql5')->table('regforms')->insert($data);
//     $regform  = DB::connection('mysql5')->table('regforms')->where('user_id', $data['user_id'])->first();
//     $regid    = $regform->id;
//     $name     = $regform->applicantname;
//     // SMS CODE
//     $datanum        = $request->bmcontact;
//     $securityKey    = config('services.messagepitb.securityKey');
//     $dataNumber     = $datanum;
//     $smsText = 'آپ کی درخواست کامیابی کے ساتھ جمع کر دی گئی ہے۔ تصدیق اور منظوری کے بعد آپ کو مطلع کیا جائے گا';

//     // Insert SMS log with 'pending' status
//     $createdAt = now();
//     DB::table('sms_logs')->insert([
//         'phone_no' => $dataNumber,
//         'message' => $smsText,
//         'status' => 'pending',
//         'error' => null,
//         'created_at' => $createdAt,
//         'updated_at' => $createdAt,
//     ]);

//     $model  = array(
//         'phone_no'    => $dataNumber,
//         'sms_text'    => $smsText,
//         'sec_key'    => $securityKey,
//         'sms_language' => 'urdu'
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
//     $curl_error = curl_error($ch);

//     // Identify the record to update
//     $recordIdentifier = [
//         'phone_no' => $dataNumber,
//         'created_at' => $createdAt,
//     ];

//     // Update SMS log based on response
//     if ($curl_error || !$curl_response) {
//         DB::table('sms_logs')->where($recordIdentifier)->update([
//             'status' => 'failed',
//             'error' => $curl_error ?: 'No response from API',
//             'updated_at' => now(),
//         ]);
//     } else {
//         $res_txt = json_decode($curl_response, true);
//         if ($res_txt && isset($res_txt['status']) && $res_txt['status'] === 'success') {
//             DB::table('sms_logs')->where($recordIdentifier)->update([
//                 'status' => 'sent',
//                 'error' => null,
//                 'updated_at' => now(),
//             ]);
//         } else {
//             DB::table('sms_logs')->where($recordIdentifier)->update([
//                 'status' => 'failed',
//                 'error' => $res_txt['message'] ?? 'Unknown error',
//                 'updated_at' => now(),
//             ]);
//         }
//     }

//     curl_close($ch);

//     $data1 = request()->validate([
//         'relatives.*.rname' => '',
//         'relatives.*.rrelation' => '',
//         'relatives.*.rage' => '',
//         'relatives.*.roccupation' => '',
//         'relatives.*.reducation' => '',
//         'relatives.*.rincome' => '',
//     ]);
//     if (count($request->rname) > 0) {
//         foreach ($request->rname as $relatives => $v) {
//             if ($data['source'] == 'PWD') {
//                 $data1 = array(
//                     'regform_id'    => $regform->id,
//                     'rname'         => $request->rname[$relatives],
//                     'rrelation'     => $request->rrelation[$relatives],
//                     'rage'          => $request->rage[$relatives],
//                     'roccupation'   => $request->roccupation[$relatives],
//                     'reducation'    => $request->reducation[$relatives],
//                     'rincome'       => $request->rincome[$relatives],
//                     'source'        => 'pwd-app',
//                     'appdata'       => '4',
//                 );
//             } else {
//                 $data1 = array(
//                     'regform_id'    => $regform->id,
//                     'rname'         => $request->rname[$relatives],
//                     'rrelation'     => $request->rrelation[$relatives],
//                     'rage'          => $request->rage[$relatives],
//                     'roccupation'   => $request->roccupation[$relatives],
//                     'reducation'    => $request->reducation[$relatives],
//                     'rincome'       => $request->rincome[$relatives],
//                     'source'        => 'pwd-app-serviceprovider-' . $uid,
//                     'appdata'       => '3',
//                 );
//             }
//             $d = array();
//             array_push($d, $data1);
//             $data['regform_id'] = $regform->id;
//             DB::connection('mysql5')->table('relatives')->Insert($d);
//         }
//     }
//     if ($request->cat == '1') {
//         $dataedu = $request->validate([
//             'regform_id' => '',
//             'studentname' => '',
//             'studentcnic' => '',
//             'relation' => '',
//             'schoolname' => '',
//             'rollnumber' => '',
//             'grade' => '',
//             'tmarks' => '',
//             'obmarks' => '',
//             'fcnic' => '',
//             'scnic' => '',
//             'fcnicback' => '',
//             'scnicback' => '',
//             'slip' => '',
//             'deathcerti' => '',
//             'disablecerti' => '',
//             'admcerti' => '',
//             'resultcard' => '',
//             'scholcerti' => '',
//             'hostelcerti' => '',
//             'nohostelcerti' => '',
//         ]);
//         $dataedu['regform_id'] = $regform->id;
//         $dataedu['fcnic']     = $request['fcnic'];
//         if ($request->file('fcnic')) {
//             $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
//             $dataedu['fcnic']       = $fileName;
//             $fcnic                  = $request->file('fcnic');
//             $base64fcnic            = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnic));
//             $base64['fcnic']        = $fileName;
//             $base64['base64fcnic']  = $base64fcnic;
//         }
//         $dataedu['fcnicback'] = $request['fcnicback'];
//         if ($request->file('fcnicback')) {
//             $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
//             $dataedu['fcnicback'] = $fileName;
//             $fcnicback = $request->file('fcnicback');
//             $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
//             $base64['fcnicback'] = $fileName;
//             $base64['base64fcnicback'] = $base64fcnicback;
//         }
//         $dataedu['scnic'] = $request['scnic'];
//         if ($request->file('scnic')) {
//             $fileName               = time() . request()->file('scnic')->getClientOriginalName();
//             $dataedu['scnic'] = $fileName;
//             $scnic = $request->file('scnic');
//             $base64scnic = 'data:image/png;base64,' . base64_encode(file_get_contents($scnic));
//             $base64['scnic'] = $fileName;
//             $base64['base64scnic'] = $base64scnic;
//         }
//         $dataedu['scnicback'] = $request['scnicback'];
//         if ($request->file('scnicback')) {
//             $fileName               = time() . request()->file('scnicback')->getClientOriginalName();
//             $dataedu['scnicback'] = $fileName;
//             $scnicback = $request->file('scnicback');
//             $base64scnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($scnicback));
//             $base64['scnicback'] = $fileName;
//             $base64['base64scnicback'] = $base64scnicback;
//         }
//         $dataedu['slip'] = $request['slip'];
//         if ($request->file('slip')) {
//             $fileName               = time() . request()->file('slip')->getClientOriginalName();
//             $dataedu['slip'] = $fileName;
//             $slip = $request->file('slip');
//             $base64slip = 'data:image/png;base64,' . base64_encode(file_get_contents($slip));
//             $base64['slip'] = $fileName;
//             $base64['base64slip'] = $base64slip;
//         }
//         $dataedu['deathcerti'] = $request['deathcerti'];
//         if ($request->file('deathcerti')) {
//             $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
//             $dataedu['deathcerti'] = $fileName;
//             $deathcerti = $request->file('deathcerti');
//             $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
//             $base64['deathcerti'] = $file;
//             $base64['base64deathcerti'] = $base64deathcerti;
//         }
//         $dataedu['disablecerti'] = $request['disablecerti'];
//         if ($request->file('disablecerti')) {
//             $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
//             $dataedu['disablecerti'] = $fileName;
//             $disablecerti = $request->file('disablecerti');
//             $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
//             $base64['disablecerti'] = $fileName;
//             $base64['base64disablecerti'] = $base64disablecerti;
//         }
//         $dataedu['admcerti'] = $request['admcerti'];
//         if ($request->file('admcerti')) {
//             $fileName               = time() . request()->file('admcerti')->getClientOriginalName();
//             $dataedu['admcerti'] = $fileName;
//             $admcerti = $request->file('admcerti');
//             $base64admcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($admcerti));
//             $base64['admcerti'] = $fileName;
//             $base64['base64admcerti'] = $base64admcerti;
//         }
//         $dataedu['resultcard'] = $request['resultcard'];
//         if ($request->file('resultcard')) {
//             $fileName               = time() . request()->file('resultcard')->getClientOriginalName();
//             $dataedu['resultcard'] = $fileName;
//             $resultcard = $request->file('resultcard');
//             $base64resultcard = 'data:image/png;base64,' . base64_encode(file_get_contents($resultcard));
//             $base64['resultcard'] = $fileName;
//             $base64['base64resultcard'] = $base64resultcard;
//         }
//         $dataedu['scholcerti'] = $request['scholcerti'];
//         if ($request->file('scholcerti')) {
//             $fileName               = time() . request()->file('scholcerti')->getClientOriginalName();
//             $dataedu['scholcerti'] = $fileName;
//             $scholcerti = $request->file('scholcerti');
//             $base64scholcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($scholcerti));
//             $base64['scholcerti'] = $fileName;
//             $base64['base64scholcerti'] = $base64scholcerti;
//         }
//         $dataedu['hostelcerti'] = $request['hostelcerti'];
//         if ($request->file('hostelcerti')) {
//             $fileName               = time() . request()->file('hostelcerti')->getClientOriginalName();
//             $dataedu['hostelcerti'] = $fileName;
//             $hostelcerti = $request->file('hostelcerti');
//             $base64hostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($hostelcerti));
//             $base64['hostelcerti'] = $fileName;
//             $base64['base64hostelcerti'] = $base64hostelcerti;
//         }
//         $dataedu['nohostelcerti'] = $request['nohostelcerti'];
//         if ($request->file('nohostelcerti')) {
//             $fileName               = time() . request()->file('nohostelcerti')->getClientOriginalName();
//             $dataedu['nohostelcerti'] = $fileName;
//             $nohostelcerti = $request->file('nohostelcerti');
//             $base64nohostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($nohostelcerti));
//             $base64['nohostelcerti'] = $fileName;
//             $base64['base64nohostelcerti'] = $base64nohostelcerti;
//         }
//         if ($data['source'] == 'PWD') {
//             $dataedu['source'] = 'pwd-app';
//             $dataedu['appdata'] = '4';
//         } else {
//             $dataedu['source'] = 'pwd-app-serviceprovider-' . $uid;
//             $dataedu['appdata'] = '3';
//         }
//         $educationform = DB::connection('mysql5')->table('educationforms')->insert($dataedu);
//         $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
//         return response()->json(
//             [
//                 'success' => 'BM Registration Form Uploaded...!',
//                 'regform_id' => $regform->id,
//                 'request' => $request->all(),
//                 'status' => 200
//             ],
//             200
//         );
//     } elseif ($request->cat == '2') {
//         if ($request->cat == 2) {
//             $data1 = $request->validate([
//                 'gender' => 'required|string|in:Female',
//             ]);
//         }
//         $datamarg = $request->validate([
//             'regform_id' => '',
//             'sourceofincome' => '',
//             'bridename' => '',
//             'bridecnic' => '',
//             'brideage' => '',
//             'groomname' => '',
//             'groomfathername' => '',
//             'groomcnic' => '',
//             'groomaddress' => '',
//             'income' => '',
//             'married' => '',
//             'margdate' => '',
//             'adate' => 'nullable|min:6|max:255|date|after_or_equal:today - 90 days|before_or_equal:today',
//             'regname' => '',
//             'regaddress' => '',
//             'nikahnama' => '',
//             'groomcnicfront' => '',
//             'groomcnicback' => '',
//             'bridecnicfront' => '',
//             'bridecnicback' => '',
//             'pmtcode' => '',
//         ]);
//         $datamarg['regform_id'] = $regform->id;
//         if (request()->nikahnama != '') {
//             $data['nikahnama'] = $request['nikahnama'];
//             if ($request->file('nikahnama')) {
//                 $fileName               = time() . request()->file('nikahnama')->getClientOriginalName();
//                 $datamarg['nikahnama'] = $fileName;
//                 $nikahnama = $request->file('nikahnama');
//                 $base64nikahnama = 'data:image/png;base64,' . base64_encode(file_get_contents($nikahnama));
//                 $base64['nikahnama'] = $fileName;
//                 $base64['base64nikahnama'] = $base64nikahnama;
//             }
//         }
//         $datamarg['groomcnicfront'] = $request['groomcnicfront'];
//         if ($request->file('groomcnicfront')) {
//             $fileName               = time() . request()->file('groomcnicfront')->getClientOriginalName();
//             $datamarg['groomcnicfront'] = $fileName;
//             $groomcnicfront = $request->file('groomcnicfront');
//             $base64groomcnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicfront));
//             $base64['groomcnicfront'] = $fileName;
//             $base64['base64groomcnicfront'] = $base64groomcnicfront;
//         }
//         $datamarg['groomcnicback'] = $request['groomcnicback'];
//         if ($request->file('groomcnicback')) {
//             $fileName               = time() . request()->file('groomcnicback')->getClientOriginalName();
//             $datamarg['groomcnicback'] = $fileName;
//             $groomcnicback = $request->file('groomcnicback');
//             $base64groomcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicback));
//             $base64['groomcnicback'] = $fileName;
//             $base64['base64groomcnicback'] = $base64groomcnicback;
//         }
//         $datamarg['bridecnicfront'] = $request['bridecnicfront'];
//         if ($request->file('bridecnicfront')) {
//             $fileName               = time() . request()->file('bridecnicfront')->getClientOriginalName();
//             $datamarg['bridecnicfront'] = $fileName;
//             $bridecnicfront = $request->file('bridecnicfront');
//             $base64bridecnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicfront));
//             $base64['bridecnicfront'] = $fileName;
//             $base64['base64bridecnicfront'] = $base64bridecnicfront;
//         }
//         $datamarg['bridecnicback'] = $request['bridecnicback'];
//         if ($request->file('bridecnicback')) {
//             $fileName               = time() . request()->file('bridecnicback')->getClientOriginalName();
//             $datamarg['bridecnicback'] = $fileName;
//             $bridecnicback = $request->file('bridecnicback');
//             $base64bridecnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicback));
//             $base64['bridecnicback'] = $fileName;
//             $base64['base64bridecnicback'] = $base64bridecnicback;
//         }
//         if ($data['source'] == 'PWD') {
//             $datamarg['source'] = 'pwd-app';
//             $datamarg['appdata'] = '4';
//         } else {
//             $datamarg['source'] = 'pwd-app-serviceprovider-' . $uid;
//             $datamarg['appdata'] = '3';
//         }
//         $marriageform = DB::connection('mysql5')->table('marriageforms')->insert($datamarg);
//         $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
//         return response()->json(
//             [
//                 'success' => 'BM Registration Form Uploaded...!',
//                 'regform_id' => $regform->id,
//                 'request' => $request->all(),
//                 'status' => 200
//             ],
//             200
//         );
//     } elseif ($request->cat == '3') {
//         $datamed = $request->validate([
//             'regform_id' => '',
//             'residence' => '',
//             'houserent' => '',
//             'disease' => '',
//             'expensedetail' => '',
//             'treatmentfrom' => '',
//             'treatmentexpense' => '',
//             'name' => '',
//             'fname' => '',
//             'cnic' => '',
//             'address' => '',
//             'paddress' => '',
//             'relation' => '',
//             'fcnic' => '',
//             'fcnicback' => '',
//         ]);
//         $datamed['regform_id'] = $regform->id;
//         $datamed['fcnic'] = $request['fcnic'];
//         if ($request->file('fcnic')) {
//             $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
//             $datamed['fcnic'] = $fileName;
//             $fcnic = $request->file('fcnic');
//             $base64fcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnic));
//             $base64['fcnic'] = $fileName;
//             $base64['base64fcnic'] = $base64fcnic;
//         }
//         $datamed['fcnicback'] = $request['fcnicback'];
//         if ($request->file('fcnicback')) {
//             $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
//             $datamed['fcnicback'] = $fileName;
//             $fcnicback = $request->file('fcnicback');
//             $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
//             $base64['fcnicback'] = $fileName;
//             $base64['base64fcnic'] = $base64fcnicback;
//         }
//         if ($data['source'] == 'PWD') {
//             $datamed['source']         = 'pwd-app';
//             $datamed['appdata']        = '4';
//         } else {
//             $datamed['source']         = 'pwd-app-serviceprovider-' . $uid;
//             $datamed['appdata']        = '3';
//         }
//         $medicalform  = DB::connection('mysql5')->table('medicalforms')->insert($datamed);
//         $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
//         return response()->json(
//             [
//                 'success' => 'BM Registration Form Uploaded...!',
//                 'regform_id' => $regform->id,
//                 'request' => $request->all(),
//                 'status' => 200
//             ],
//             200
//         );
//     } elseif ($request->cat == '4' || $request->cat == '8') {
//         $datadis = $request->validate([
//             'regform_id' => '',
//             'residence' => '',
//             'houserent' => '',
//             'skill' => '',
//             'expensedetail' => '',
//             'need' => '',
//             'purpose' => '',
//             'property' => '',
//             'deathcerti' => '',
//             'disablecerti' =>。私
//             'cnicfront' => '',
//             'backcnic' => '',
//         ]);
//         $datadis['regform_id'] = $regform->id;
//         $datadis['deathcerti'] = $request['deathcerti'];
//         if ($request->file('deathcerti')) {
//             $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
//             $datadis['deathcerti']  = $fileName;
//             $deathcerti = $request->file('deathcerti');
//             $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
//             $base64['deathcerti'] = $fileName;
//             $base64['base64deathcerti'] = $base64deathcerti;
//         }
//         $datadis['disablecerti'] = $request['disablecerti'];
//         if ($request->file('disablecerti')) {
//             $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
//             $datadis['disablecerti'] = $fileName;
//             $disablecerti = $request->file('disablecerti');
//             $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
//             $base64['disablecerti'] = $fileName;
//             $base64['base64disablecerti'] = $base64disablecerti;
//         }
//         $datadis['cnicfront'] = $request['cnicfront'];
//         if ($request->file('cnicfront')) {
//             $fileName               = time() . request()->file('cnicfront')->getClientOriginalName();
//             $datadis['cnicfront'] = $fileName;
//             $cnicfront = $request->file('cnicfront');
//             $base64cnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($cnicfront));
//             $base64['cnicfront'] = $fileName;
//             $base64['base64cnicfront'] = $base64cnicfront;
//         }
//         $datadis['backcnic'] = $request['backcnic'];
//         if ($request->file('backcnic')) {
//             $fileName               = time() . request()->file('backcnic')->getClientOriginalName();
//             $datadis['backcnic'] = $fileName;
//             $backcnic = $request->file('backcnic');
//             $base64backcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($backcnic));
//             $base64['backcnic'] = $fileName;
//             $base64['base64backcnic'] = $base64backcnic;
//         }
//         if ($data['source'] == 'PWD') {
//             $datadis['source']         = 'pwd-app';
//             $datadis['appdata']        = '4';
//         } else {
//             $datadis['source']         = 'pwd-app-serviceprovider-' . $uid;
//             $datadis['appdata']        = '3';
//         }
//         $disableform = DB::connection('mysql5')->table('disableforms')->insert($datadis);
//         $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
//         return response()->json(
//             [
//                 'success' => 'BM Registration Form Uploaded...!',
//                 'regform_id' => $regform->id,
//                 'request' => $request->all(),
//                 'status' => 200
//             ],
//             200
//         );
//     }
// }

  public function searchBaitulmaalotpList(Request $request, $uid, $districtId, $key)
  {
    $user_id        = $uid;
    $user_district  = $districtId;
    $listOtp = DB::connection('mysql5')->select("
              SELECT
                  users.id,
                  users.name as name,
                  users.cnic,
                  users.code as otp,
                  users.status as otpVerified,
                  users.contact as phoneno,
                  users.created_at as created_at,
                  users.updated_at,
                  users.district_id
              FROM
                  users
              LEFT JOIN
                  regforms ON regforms.user_id = users.id
              WHERE
                  users.district_id = $user_district
                  AND tehsil_id IS NOT NULL
                  AND users.status IS NULL
                  AND (
                    users.cnic LIKE '%" . $key . "%'
                    OR users.contact LIKE '%" . $key . "%'
                    OR users.name LIKE '%" . $key . "%'
                  )
              ORDER BY
                  users.created_at DESC");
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
    if (empty($arrayOtp)) {
      return response()->json(
        [
          'success' => 'No record found against the entered key...!',
          'arrayOtp' => $arrayOtp,
          'status' => 200
        ],
        200
      );
    } else {
      return response()->json(
        [
          'success' => 'Search succeed!',
          'arrayOtp' => $arrayOtp,
          'status' => 200
        ],
        200
      );
    }
  }
  public function baitulmaalotplist(Request $request, $uid, $districtId, $offset)
  {
    $user_id        = $uid;
    $user_district  = $districtId;
    $listOtp        = DB::connection('mysql5')->SELECT("SELECT users.id, users.name as name, users.cnic,
    users.code as otp, users.status as otpVerified, users.contact as phoneno,
    users.created_at as created_at, users.updated_at, users.district_id
            FROM users
            left JOIN regforms ON regforms.user_id = users.id
            WHERE users.district_id = $user_district AND tehsil_id IS NOT NULL AND users.status IS NULL
                order by users.created_at desc limit 8 offset $offset");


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
    return response()->json(
      [
        'msg' => 'Bait ul Maal OTP List',
        'arrayOtp' => $arrayOtp,
        'status' => 200
      ],
      200
    );
  }

  public function bmuserstore(Request $request, $uid, $source)
  {

    $data = $request->validate([
      'name' => ['required', 'string', 'max:255'],
      'cnic' => ['required', 'string', 'max:13'],
      'email' => ['nullable', 'string', 'email', 'max:255'],
      'contact' => ['required', 'string', 'max:11'],
      'province_id' => 'required',
      'division_id' => 'required',
      'district_id' => 'required',
      'tehsil_id' => 'required',
      'password' => ['required', 'string', 'min:8'],
    ]);
    $role = 'user';
    $dataForAPI = [
      'user_id' => $uid,
      'name' => $data['name'],
      'cnic' => $data['cnic'],
      'email' => $data['email'],
      'contact' => $data['contact'],
      'province' => $data['province_id'],
      'division' => $data['division_id'],
      'district' => $data['district_id'],
      'tehsil' => $data['tehsil_id'],
      'source' => $source,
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
      return response()->json(
        [
          'msg' => 'Successfully registered BM user',
          'body' => $body,
          'status' => 200
        ],
        200
      );
    } else {
      return response()->json(
        [
          'msg' => 'Error! Server is not responding...Retry later.',
          'status' => 503
        ],
        503
      );
    }
  }

  public function bmstorecomplaint(Request $request, $uid)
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
      'users_id' => '0' . $uid,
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
      'app_source' => 'PWD Serviceprovider',
      'app_data' => '1',
    ];
    $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/cmsswbm-complains', $complainData);
    if ($response->successful()) {
      return response()->json(
        [
          'success' => 'Complaint submitted successfully...!.',
          'status' => 200
        ],
        200
      );
    } else {
      return response()->json(
        [
          'success' => 'Failed to submit complaint...Retry later.',
          'status' => 200
        ],
        200
      );
    }
  }

  public function oldbmregistered(Request $request, $uid, $bid, $did, $offset)
  {
    $user_id = $uid;
    $user = $bid;
    $userDistrict = $did;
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
      ->limit(8)
      ->offset($offset)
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

    $user       = $user_id;

    return response()->json(
      [
        'success' => 'Old Users Bait ul Maal.',
        'registerserviceprovider' => $registerserviceprovider,
        'user_id' => $user_id,
        'district' => $district,
        'tehsil' => $tehsil,
        'status' => 200
      ],
      200
    );
  }
  public function searchOldbmregistered(Request $request, $uid, $bid, $did, $key)
  {
    $user_id = $uid;
    $user = $bid;
    $userDistrict = $did;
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
      ->where(function ($query) use ($key) {
        $query->where('users.cnic', 'like', '%' . $key . '%')
          ->orWhere('users.name', 'like', '%' . $key . '%');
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

    return response()->json(
      [
        'success' => 'Old Users Bait ul Maal.',
        'registerserviceprovider' => $registerserviceprovider,
        'user_id' => $user_id,
        'district' => $district,
        'tehsil' => $tehsil,
        'status' => 200
      ],
      200
    );
  }
  public function oldregbmuser($uid, $bid, $did, $offset)
  {
    $user_id = $uid;
    $user = $bid;
    $userDistrict = $did;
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
      ->limit(8)
      ->offset($offset)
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
    $user       = $user_id;
    return response()->json(
      [
        'success' => 'Old Registered Users',
        'registerserviceprovider' => $registerserviceprovider,
        'user_id' => $user_id,
        'district' => $district,
        'tehsil' => $tehsil,
        'status' => 200
      ],
      200
    );
  }

  public function searchOldregbmuser($uid, $bid, $did, $key)
  {
    $user_id = $uid;
    $user = $bid;
    $userDistrict = $did;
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
      ->where(function ($query) use ($key) {
        $query->where('users.cnic', 'like', '%' . $key . '%')
          ->orWhere('users.name', 'like', '%' . $key . '%');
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

    $user       = $user_id;
    return response()->json(
      [
        'success' => 'Old Registered Users',
        'registerserviceprovider' => $registerserviceprovider,
        'user_id' => $user_id,
        'district' => $district,
        'tehsil' => $tehsil,
        'status' => 200
      ],
      200
    );
  }

  public function bmcomplaintstats(Request $request, $uid, $did)
  {
    $user_id = $uid;
    $user_district = $did;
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
    return response()->json(
      [
        'success' => 'Bait ul Maal complaint statistics',
        'appdata' => $appdata,
        'labels' => $labels,
        'data' => $data,
        'system' => $system,
        'status' => 200
      ],
      200
    );
  }

  public function bmcomplaint(Request $request)
  {
    $system   = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/systems');
    $system   = json_decode($system->body())->systems;
    $district = DB::connection('mysql5')->table('districts')->get();
    return response()->json(
      [
        'success' => 'BM complaint system/district',
        'system' => $system,
        'district' => $district,
        'status' => 200
      ],
      200
    );
  }
  public function checkCategoryFundsStatus(Request $request, $tid)
  {
    $tehsil  = $tid;
    $st1query = DB::connection('mysql5')->select("SELECT * FROM assigntehsils WHERE tehsils = ?", [$tehsil]);

    if (count($st1query) > 0) {
      $data = $st1query[0]->assigntehsils;
      $data = trim($data, "()");
      $assignTehsilsArray = explode(',', $data);
      $assignTehsilsArray = array_map('trim', $assignTehsilsArray, array_fill(0, count($assignTehsilsArray), "'"));
    } else {

      $data = null;
    }

    $st2query = DB::connection('mysql5')->select("
              SELECT *
              FROM funddistricts
              LEFT JOIN serviceterminations
              ON funddistricts.id = serviceterminations.funddistricts_id
              WHERE tehsil IN (" . implode(',', $assignTehsilsArray) . ")
              AND status = '0'
            ");


    return response()->json([
      'success' => 'Service terminations category-wise status...!',
      'st1query' => $st1query,
      'st2query' => $st2query,
      'assignTehsilsArray' => $assignTehsilsArray,
      'status' => 200
      ], 200
    );


  }
  public function pwdfiller(Request $request, $uid)
  {
    $user_id    = $uid;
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
    return response()->json(
      [
        'success' => 'Service terminations category-wise status...!',
        'registerserviceprovider' => $registerserviceprovider,
        'user_id' => $user_id,
        'district' => $district,
        'tehsil' => $tehsil,
        'status' => 200
      ],
      200
    );
  }
  public function pwdpinfoslist(Request $request, $uid)
  {
    $user_id    = $uid;
    $province   = DB::select('SELECT provinces.id, provinces.name FROM provinces');
    $division   = DB::select('SELECT divisions.id, divisions.name  FROM divisions');
    $district   = DB::select('SELECT bdistricts.id, bdistricts.name  FROM bdistricts');
    $tehsil     = DB::select('SELECT btehsils.id, btehsils.name  FROM btehsils');
    $board      = DB::select('SELECT mboards.id, mboards.name  FROM mboards');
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
      ->select('users.*', 'users.id as user_id', 'pwdpinfos.*', 'pwdpinfos.id as pwdpinfoid')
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
    return response()->json(
      [
        'registerserviceprovider' => $registerserviceprovider,
        'user_id' => $user_id,
        'district' => $district,
        'tehsil' => $tehsil,
        'status' => 200
      ],
      200
    );
  }
  public function storepwdpinfos(Request $request, $id)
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
        return response() -> json([
          'message' => 'Invalid Date of Birth',
          'status' => 422
          ], 422);
      }

      $pwdreg = new Pwdpinfo();
      $pwdreg->user_id                          = $request->users_id;
      $pwdreg->cnic                             = $request->cnic;
      $pwdreg->cnicIssuanceDate                    = $request->cnicissuedate;
      $pwdreg->firstname                        = $request->firstname;
      $pwdreg->lastname                         = $request->lastname;
      $pwdreg->relationship                     = $request->relationship;
      $pwdreg->father_spouse_name               = $request->father_spouse_name;
      $pwdreg->gender                           = $request->gender;
      $pwdreg->agegroup                         = $request->agegroup;
      $pwdreg->dob                              = date("Y-m-d", strtotime(str_replace('"', '', $request->dob)));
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
      $pwdreg->source                           = 'PWD-app-serviceprovider-' . $id;
      $pwdreg->appdata                          = '3';
      if ($request->hasFile('image')) {
        $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');
        $pwdreg['image'] = $fileName;
      }
      if ($request->hasFile('vehicledocstatus')) {

                $license = time() . '_' . $request->file('vehicledocstatus')->getClientOriginalName();

                $request->file('vehicledocstatus')->storeAs('uploadfiles/license', $license, 'public');

                $pwdreg['vehicledocstatus'] = $license;
            }
            else {
              $datapinfo['vehicledocstatus'] = NULL;
            }
      $pwdreg->save();
      // save PMTScore for new

    //     if ($request->secure()) {

    //         try {

    //             $client = new Client([
    //                 'timeout' => 20,
    //                 'connect_timeout' => 10
    //             ]);

    //             $pwd = Pwdpinfo::where('user_id', $request->users_id)->first();

    //             $response = $client->request(
    //                 'POST',
    //                 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345',
    //                 [
    //                     'headers' => [
    //                         'Accept' => 'application/json',
    //                         'Content-Type' => 'application/json',
    //                     ],
    //                 ]
    //             );

    //             $da = json_decode($response->getBody(), true);

    //             $autho = $da['token'] ?? null;

    //             if ($autho) {

    //                 $client1 = new Client([
    //                     'timeout' => 20,
    //                     'connect_timeout' => 10
    //                 ]);

    //                 $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;

    //                 $headers = [
    //                     'Authorization' => 'Bearer ' . $autho,
    //                     'Content-Type' => 'application/json',
    //                 ];

    //                 $response1 = $client1->post($url, [
    //                     'headers' => $headers,
    //                 ]);

    //                 if ($response1->getStatusCode() == 200) {

    //                     $pmt = json_decode($response1->getBody(), true);

    //                     $assessmentreport = Pwdpinfo::find($pwd->id);

    //                     if ($assessmentreport) {
    //                         $assessmentreport->pmtscore = $pmt['pmT_SCALED'] ?? null;
    //                         $assessmentreport->update();
    //                     }
    //                 }
    //             }

    //         } catch (\Exception $e) {

    //             // API timeout/error handle

    //             $assessmentreport = Pwdpinfo::find($pwd->id);

    //             if ($assessmentreport) {
    //                 $assessmentreport->pmtscore = null;
    //                 $assessmentreport->update();
    //             }

    //             \Log::error('BISP API Error: ' . $e->getMessage());
    //         }

    //         usleep(10000);
    // }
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
      $pwdedu->appdata         = '3';
      $pwdedu->save();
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
      $pwdjob->appdata               = '3';
      $pwdjob->save();
      $pwdpjob2s = new Pwdpjob2();
      $pwdpjob2s->pwdpinfos_id = $pwdreg->id;
      $pwdpjob2s->experience   = str_replace('"', '', $request->experience);
      $pwdpjob2s->achivements  = str_replace('"', '', $request->achivements);
      $pwdpjob2s->suitablejob  = str_replace('"', '', $request->suitablejob);
      $pwdpjob2s->appdata  = '3';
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
      $vdatafiles = new Pwdpfile();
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
  protected function storepwduser(Request $request, $uid)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'required',
      'cnic' => 'unique:users',
      'crms' => 'unique:users',
      'province' => '',
      'division' => '',
      'district' => '',
      'board' => '',
      'phoneno' => '',
      'email' => 'required|email|unique:users,email',
      'password' => 'required',
      'roles' => 'required'
    ]);
    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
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
        $user->source    = 'pwd-app-serviceprovider-' . $uid;
        $user->update();
        $user->assignRole($request->input('roles'));
        return response()->json(
          [
            'user' => $user,
            'cnic' => $input['cnic'],
            'success' => 'User created successfully with CNIC...!',
            'status' => 200
          ],
          200
        );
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
        $user->source    = 'pwd-app-serviceprovider-' . $uid;
        $user->update();
        $user->assignRole($request->input('roles'));
        return response()->json(
          [
            'user' => $user,
            'crms' => $input['crms'],
            'success' => 'User created successfully with CRMS...!',
            'status' => 200
          ],
          200
        );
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
        $user->source    = 'pwd-app-serviceprovider-' . $uid;
        $user->update();
        $user->assignRole($request->input('roles'));
        return response()->json(
          [
            'user' => $user,
            'crms' => $input['crms'],
            'cnic' => $input['cnic'],
            'success' => 'User created successfully with both CNIC and CRMS...!',
            'status' => 200
          ],
          200
        );
      }
    }
    $input['password']  = Hash::make($input['password']);
    $input['source']    = 'pwd-app-serviceprovider-' . $uid;
    $user               = User::create($input);
    $user->assignRole($request->input('roles'));
    return response()->json(
      [
        'user' => $user, 'success' => 'User created successfully...!',
        'status' => 200
      ],
      200
    );
  }
}
?>
