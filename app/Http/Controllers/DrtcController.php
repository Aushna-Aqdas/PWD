<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Pwdpinfo;
use App\Models\Pcrdp;
use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\Type;
use App\Models\Nature;
use App\Models\Cause;
use App\Models\formdrtc;
use App\Models\Districtofd;
use App\Models\drtcfamily;
use App\Models\totalap;
use App\Models\Appointment;
use App\Models\Pwdpedu;
use App\Models\Docform;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Pwdpjob;
use App\Models\Pwdpfile;
use App\Models\Degreename;
use App\Models\Uniname;
use App\Models\Majorsub;
use App\Models\Grade;
use App\Models\User;
use App\Models\Assessmentreport;
use App\Models\Typeofd;
use App\Models\Tehsil;
use App\Models\Natureofd;
use App\Models\Causeofd;
use App\Models\RemBalance;
use App\Models\Status;
use App\Models\Concession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DateTime;

class DrtcController extends Controller
{
  public function index1()
  {
    return view('Drtc.welcome');
  }
  public function oldindex1()
  {
    return view('Drtc.oldwelcome');
  }
  public function index(request $request)
  {
    $user1              = Auth::user()->name;
    $tehsils            = Tehsil::select('id', 'tname')->get();
    $pwdpinfos          = DB::select("SELECT * FROM pwdpinfos
                          Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                          left  join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                          where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                          and formdrtcs.status is null and formdrtcs.swonamev ='$user1'");
    return view('Drtc.swo', compact('pwdpinfos', 'tehsils'));
  }
  public function index8(request $request)
  {
    $user1              = Auth::user()->district;
    $tehsils            = Tehsil::select('id', 'tname')->get();
    $users              = User::whereHas('roles', function ($q) {
                            $q->whereIn('roles.name', ['Drtc Swo', 'Assessment Board', 'thqswo']);
                          })->get();

    $pwdpinfos          = DB::select("SELECT * FROM pwdpinfos
                          Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                          left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                          where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                          and formdrtcs.status is null
                          and formdrtcs.swonamev is null
                          and formdrtcs.district=$user1");

    $dist               = DB::select("SELECT name from bdistricts
                          where id = $user1")[0]->name;
    $status             = DB::select("SELECT status
                          from statuses where District = '$dist'")[0]->status;
    return view('Drtc.ddswo', compact('pwdpinfos', 'tehsils', 'users', 'status'));
  }
  public function statussave(Request $request)
  {
    $id       = auth()->user()->id;
    $division = auth()->user()->division;
    $di       = auth()->user()->district;
    $a        = DB::select("select name
                from bdistricts where id = '$di'")[0]->name;
    $b        = DB::select("SELECT id
                from statuses where District = '$a'")[0]->id;

    $student              = Status::find($b);
    $student->user_id     = $id;
    $student->division_id = $division;
    $student->status      = $request->status;
    $student->update();
    return response()->json($student);
  }
  public function filter(request $request)
  {
    $tehsils            = Tehsil::select('id', 'tname')->get();
    $pwdpinfos          = DB::select("SELECT * FROM pwdpinfos
                          Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                          left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                          where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                          and formdrtcs.tehsil_id=$request->tehsil_id
                          and formdrtcs.status is null  ");
    return view('Drtc.swo', compact('pwdpinfos', 'tehsils'));
  }
  public function index2(Request $request)
  {
    $dist       = auth()->user()->district;
    $current    = RemBalance::where('district',$dist)->first();
    $user1      = Auth::user()->district;
    $pwdpinfos  = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                  and (formdrtcs.status != 'rejected')

                  and  formdrtcs.status1 is null
                  and formdrtcs.district=$user1");
    $request->session()->put('pwdpinfos_id', $request->pwdpinfos_id);
    $request->session()->put('min', $request->min);
    $request->session()->put('md', $request->md);
    $request->session()->put('bdistrict', $request->bdistrict);
    return view('Drtc.dd', compact('pwdpinfos', 'current'));
  }
  public function oldindex2(Request $request)
  {
    $user1      = Auth::user()->district;
    $pwdpinfos  = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                  and formdrtcs.appdate  < '2023-01-01'
                  and formdrtcs.district = $user1 ");
    return view('Drtc.oldapplicant', compact('pwdpinfos'));
  }

  public function index3()
  {
    $pwdpinfos        = DB::select("SELECT *
                        FROM pwdpinfos
                        Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                        left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                        where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                        and (formdrtcs.status1 = 'Recommended')
                        and formdrtcs.min is not null
                        and formdrtcs.chk is  null");
    return view('Drtc.accepted', compact('pwdpinfos'));
  }
  public function indexf()
  {
    $user       = Auth::user()->id;
    $pwdpinfos  = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN (SELECT pwdpinfos_id FROM formdrtcs )
                  and (formdrtcs.status1 = 'Recommended')
                  and formdrtcs.min is not null ");
    return view('Drtc.finalaccepted', compact('pwdpinfos'));
  }
  public function index4()
  {
    $pwdpinfos  = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                  and (formdrtcs.status1 = 'Rejected')  ");
    return view('Drtc.rejected', compact('pwdpinfos'));
  }
  public function index5()
  {
    $pwdpinfos = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                  and formdrtcs.status is null ");
    return view('Drtc.applicant', compact('pwdpinfos'));
  }
  public function index6()
  {
    $user         = Auth::user()->id;
    $pwdpinfo_id  = Pwdpinfo::where('user_id', $user)->first('id');
    $pwdpinfos    = DB::select("SELECT *
                    FROM pwdpinfos Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                    left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                    where pwdpinfos.id  IN (SELECT pwdpinfos_id FROM formdrtcs )
                    and (formdrtcs.status = 'verified')
                    and pwdpinfos.id = '$pwdpinfo_id' ");
    return view('Drtc.aaccepted', compact('pwdpinfos'));
  }
  public function index7()
  {
    $user         = Auth::user()->id;
    $pwdpinfo_id  = Pwdpinfo::where('user_id', $user)->first('id');
    $pwdpinfos    = DB::select("SELECT *
                    FROM pwdpinfos Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                    left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                    where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                    and (formdrtcs.status = 'rejected')
                    or (formdrtcs.gcp = 'Yes')
                    and pwdpinfos.id = '$pwdpinfo_id'");
    return view('Drtc.arejected', compact('pwdpinfos'));
  }
  public function index9()
  {
    $bdistricts = Bdistrict::select('id', 'name')->get();
    $pwdpinfos  = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                  and (formdrtcs.status = 'verified')
                  and formdrtcs.status1 is null ");
    return view('Drtc.md', compact('pwdpinfos', 'bdistricts'));
  }
  public function getapi()
  {
    $ip = unserialize(file_get_contents("http://ip-api.com/php/"));
  }
  public function session(Request $request)
  {
    $request->session()->put('pwdpinfos_id', $request->pwdpinfos_id);
    $request->session()->put('aid', $request->aid);
    $request->session()->put('district', $request->district);
    $request->session()->put('tehsil_id', $request->tehsil_id);
    $request->session()->put('dincome', $request->dincome);
    $request->session()->put('residence', $request->residence);
    $request->session()->put('accountn', $request->accountn);
    $request->session()->put('accounthn', $request->accounthn);
    $request->session()->put('accountr', $request->accountr);
    $request->session()->put('gc', $request->gc);
    $request->session()->put('gcp', $request->gcp);
    $request->session()->put('appdate', $request->appdate);
    $request->session()->put('name1', $request->name1);
    $request->session()->put('age1', $request->age1);
    $request->session()->put('disable1', $request->disable1);
    $request->session()->put('monthly1', $request->monthly1);
    $request->session()->put('relation1', $request->relation1);
    // dd($request->all());
    return view('Drtc.certificate2');
  }
  public function session1(Request $request)
  {
    // dd($request->all());
    $request->session()->put('pwdpinfos_id', $request->pwdpinfos_id);
    $request->session()->put('aid', $request->aid);
    $request->session()->put('dname', $request->dname);
    $request->session()->put('dfile', $request->dfile);
    $request->session()->put('district', $request->district);
    $request->session()->put('tehsil_id', $request->tehsil_id);
    $request->session()->put('dincome', $request->dincome);
    $request->session()->put('residence', $request->residence);
    $request->session()->put('accountn', $request->accountn);
    $request->session()->put('accounthn', $request->accounthn);
    $request->session()->put('accountr', $request->accountr);
    $request->session()->put('gc', $request->gc);
    $request->session()->put('gcp', $request->gcp);
    $request->session()->put('appdate', $request->appdate);
    $request->session()->put('name1', $request->name1);
    $request->session()->put('age1', $request->age1);
    $request->session()->put('disable1', $request->disable1);
    $request->session()->put('monthly1', $request->monthly1);
    $request->session()->put('relation1', $request->relation1);
    return view('Drtc.certificate1');
  }
  public function dsession(Request $request)
  {
    $bdistricts = Bdistrict::select('id','name')->get();
    $user1      = Auth::user()->district;
    $date       = Carbon::now()->format('Y-m-d');
    $pwdpinfos  = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                  and (formdrtcs.status = 'verified')
                  and (formdrtcs.status1 = 'recommended')
                  and (formdrtcs.mindate = '$date')
                  and formdrtcs.district=$user1");
    return view('Drtc.mom', compact('pwdpinfos','bdistricts'));
  }
//   public function store(Request $request)
//   {
//     // dd($request->all());
//     $fddata = request()->validate([
//       'aid' => 'required',
//       'dname' => '',
//       'dfile' => '',
//       'tehsil_id' => '',
//       'name' => '',
//       'district' => '',
//       'accountn' => '',
//       'accounthn' => '',
//       'accountr' => '',
//       'dincome' => 'required',
//       'residence' => 'required',
//       'gc' => 'required',
//       'gcp' => 'required',
//       'appdate' => 'required',
//       'afile' => 'required_if:gcp,==,No',
//       'pwdpinfos_id' => 'required',
//     ]);
//     if($fddata['gcp'] == 'No'){
//       $mime = Str::before(Str::after($request->afile, 'data:'), ';');
//       if ($mime !== 'image/png') {
//           return redirect()->back()->with('error','Image Type PNG Required.');
//       }
//     }
//     if($fddata['aid'] == 'Assistive'){

//       $mime = Str::before(Str::after($request->dfile, 'data:'), ';');
//       if ($mime !== 'image/png') {
//         return redirect()->back()->with('error','Image Type PNG Required.');
//       }
//     }



//     $datanum        = DB::select("SELECT phone
//                       from pwdpinfos
//                       where id = '$request->pwdpinfos_id' ")[0]->phone;
//     $securityKey    = config('services.messagepitb.securityKey');
//     $dataNumber     = $datanum;
//     $smsText = ' آپ کی درخواست جمع ہو چکی ہے جس کو آپ اس لِنک http://https://dpmis.punjab.gov.pk/statusپر ٹریک کر سکتے ہیں۔';
//     $model  = array(
//       'phone_no'  => $dataNumber,
//       'sms_text'  => $smsText,
//       'sec_key'  => $securityKey,
//       'sms_language'  => 'urdu'
//     );
//     $post_string    = http_build_query($model);
//     $url            = config('services.messagepitb.url');
//     $ch             = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $url);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
//     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//     curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
//     $curl_response  = curl_exec($ch);
//     $gr             = $curl_response;
//     $res_txt        = json_decode($gr);
//     $user           = auth()->user();
//     $fddata['user_id'] = $user->id;
//     if (request()->dfile != '') {
//       $myimg            = $request->dfile;
//       $destinationPath  = "uploadfiles/Assistive";
//       $web_capture_part = explode(";base64,", $myimg);
//       $image_type_aux   = explode("image/", $web_capture_part[0]);
//       $image_base64     = base64_decode($web_capture_part[1]);
//       $myimgName        = uniqid() . '.png';
//       $file             = $destinationPath . $myimgName;
//       file_put_contents($file, $image_base64);
//       $fddata['dfile']  = $myimgName;
//     }
//     if (request()->afile != '') {
//       $myimg            = $request->afile;
//       $destinationPath  = "uploadfiles/Affidavit";
//       $web_capture_part = explode(";base64,", $myimg);
//       $image_type_aux   = explode("image/", $web_capture_part[0]);
//       $image_base64     = base64_decode($web_capture_part[1]);
//       $myimgName        = uniqid() . '.png';
//       $file = $destinationPath . $myimgName;
//       file_put_contents($file, $image_base64);
//       $fddata['afile']  = $myimgName;
//     }
//     if(auth()->user()->hasRole('serviceprovider')){
//       $fddata['source'] = 'pwd-web-serviceprovider-'.$user->id;
//     }
//     else{
//       $fddata['source'] = null;
//     }
//     $formdrtc = formdrtc::create($fddata);
//     $sdata    = request()->validate([
//                 'drtcfamilies.*.name1' => '',
//                 'drtcfamilies.*.age1' => '',
//                 'drtcfamilies.*.disable1' => '',
//                 'drtcfamilies.*.monthly1' => '',
//                 'drtcfamilies.*.relation1' => '',
//               ]);
//     if (count(json_decode($request->name1)) > 0) {
//       foreach (json_decode($request->name1) as $drtcfamily => $v) {
//         $sdata = array(
//           'formdrtc_id' => $formdrtc->id,
//           'name1'       => json_decode($request->name1)[$drtcfamily],
//           'age1'        => json_decode($request->age1)[$drtcfamily],
//           'disable1'    => json_decode($request->disable1)[$drtcfamily],
//           'monthly1'    => json_decode($request->monthly1)[$drtcfamily],
//           'relation1'   => json_decode($request->relation1)[$drtcfamily]
//         );
//         $d                    = array();
//         array_push($d, $sdata);
//         $sdata['formdrtc_id'] = $formdrtc->id;
//         drtcfamily::Insert($d);
//       }
//     }
//     if(auth()->user()->hasRole('serviceprovider')){
//       return redirect('/serviceprovider/drtcrequestfiller');
//     }
//     return redirect('/Applicationdrtcdetail');
//   }


  public function oldstore(Request $request)
  {
    $fdata = request()->validate([
      'aid'       => '',
      'dname'     => '',
      'swofile'   => '',
      'tehsil_id' => '',
      'name'      => '',
      'district' => '',
      'accountn' => '',
      'accounthn' => '',
      'accountr' => '',
      'dincome' => '',
      'residence' => '',
      'status' => '',
      'swoname' => '',
      'status1' => '',
      'remarkd' => '',
      'appdate' => '',
      'md' => 'required',
      'min' => '',
      'chk' => '',
      'pwdpinfos_id' => '',


    ]);

    $request->validate([
      'swofile' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
      'min' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
      'chk' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
    ]);
    $user             = auth()->user();
    $fdata['user_id'] = $user->id;
    if ($request->hasFile('swofile')) {
      $fileName         = time() . '.' . $request->file('swofile')->getClientOriginalName();
      $fdata['swofile'] = $fileName;
      $request->file('swofile')->move(public_path('uploadfiles/Assistive'), $fileName);
    }
    if ($request->hasFile('min')) {
      $fileName     = time() . '.' . $request->file('min')->getClientOriginalName();
      $fdata['min'] = $fileName;
      $request->file('min')->move(public_path('/uploadfiles/minutes/'), $fileName);
    }
    if ($request->hasFile('chk')) {
      $fileName     = time() . '.' . $request->file('chk')->getClientOriginalName();
      $fdata['chk'] = $fileName;
      $request->file('chk')->move(public_path('/uploadfiles/minutes/'), $fileName);
    }
    $t                = strtotime($request->appdate);
    $date             = new DateTime("@$t");
    $fdata['appdate'] = date_format($date, "Y-m-d");
    $formdrtc         = formdrtc::create($fdata);
    $pwdpinfos_id     = $fdata['pwdpinfos_id'];
    $userData         = DB::select("SELECT *
                        from assessmentreports
                        LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                        where assessmentreports.pwdpinfos_id = '$pwdpinfos_id'");
    $formdrtcpwd      = DB::table('formdrtcs')
                        ->where('pwdpinfos_id', $pwdpinfos_id)
                        ->orderBy('id', 'desc')->first();
    $formdrtc_id      = $formdrtcpwd->id;

    $drt              = DB::table('formdrtcs')
                        ->where('id', $formdrtc_id)
                        ->get();

    $approveDate      =  substr($drt[0]->md, 0, 10);
    $dt               = strtotime($approveDate);
    $till_date        =  date("Y-m-d", strtotime("+5 years", $dt));

    $concession                   = new Concession;
    $concession->pwdpinfos_id     = $formdrtcpwd->pwdpinfos_id;
    $concession->pcrdp            = $userData[0]->regnum;
    $concession->cnic             = $userData[0]->cnic;
    $concession->servicename      = 'DRTC';
    $concession->status           = 'Active';
    $concession->fundtype         = 'Cash';
    $concession->fund             = $formdrtcpwd->remarkd;
    $concession->applied_date     = $approveDate;
    $concession->validtill_date   = $till_date;
    $concession->frequency        = '5 Years';
    $concession->adistrict        = $userData[0]->adistrict;
    $concession->aboard           = $userData[0]->aboard;
    $concession->save();
    return redirect('/Applicationdrtcdetailold');
  }
  public function show(Request $request)
  {
    // dd($request->all());
    $districts  = Bdistrict::select('id','name')->get();
    $types      = Type::select('id','name')->get();
    $natures    = Nature::select('id','name')->get();
    $causes     = Cause::select('id','name')->get();
    $tehsils    = Tehsil::select('id','tname', 'district_id')->get();


    $data       = $request->validate([
                    'regdt' => '',
                    'regd' => '',
                    'regb' => '',
                    'regn' => '',
                  ]);

    $regnum     = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    $fittowork = 'No';
    $oldregnum  = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';

    $za         = DB::select(DB::raw("SELECT *
                  FROM   assessmentreports
                  WHERE
                  regnum = '$regnum'
                  "));

    $currentDateTime  = Carbon::now();
    $newDateTime      = Carbon::now()->subYears(5);
    foreach ($za as $za1)
    {
      $zain = DB::select(DB::raw("SELECT formdrtcs.id as fid,formdrtcs.status as fstatus,formdrtcs.status1 as fstatus1,formdrtcs.md,assessmentreports.fittowork
      FROM   assessmentreports left join formdrtcs on formdrtcs.pwdpinfos_id = assessmentreports.pwdpinfos_id
      WHERE
      assessmentreports.pwdpinfos_id = '$za1->pwdpinfos_id'
      ORDER BY fid desc limit 1
      "));



    }

    if (empty($za))
    {
      Session::flash('message');
      return redirect()->route('dashboard');
    } else
    {
      foreach ($zain as $result1)
      {

        if ($result1->fstatus == null and $result1->fstatus1 == null and $result1->fid != null)
        {
          return redirect('/DrtcServices')->with('message', 'You Have Already Submitted  Your  Request and Request Is In Proccess.');
        }
        if ($result1->fittowork == 'No' && $result1->md   > $newDateTime && $result1->fstatus1   == 'Recommended')
        {

          Session::flash('message2');
          return redirect()->route('dashboard');
        } elseif ($result1->fittowork == 'No')
        {
          $pwdpinfos = DB::table('pwdpinfos')
    ->select(
        'pwdpinfos.id as pid',
        'pwdpinfos.user_id as puser_id',
        'pwdpinfos.image as image','pwdpinfos.firstname as firstname','pwdpinfos.lastname as lastname','pwdpinfos.relationship as relationship','pwdpinfos.father_spouse_name as father_spouse_name','pwdpinfos.gender as gender','pwdpinfos.cnic as cnic','pwdpinfos.agegroup as agegroup','pwdpinfos.dob	 as dob','pwdpinfos.qualification	 as qualification','pwdpinfos.maritalstatus	 as maritalstatus','pwdpinfos.depfamily	 as depfamily','pwdpinfos.religion	 as religion'	,'docforms.typeofd	 as docform_typeofd','docforms.causeofd	 as docform_causeofd' ,'pwdpinfos.paddress	 as paddress','pwdpinfos.ppaddress	 as ppaddress' ,'pwdpinfos.nationality	 as nationality','pwdpinfos.district	 as district','pwdpinfos.phone	 as phone','pwdpinfos.regdate	 as regdate','pwdpinfos.created_at		 as pcreated_at	','pwdpinfos.updated_at		 as pupdated_at' ,'assessmentreports.id as id','assessmentreports.pwdpinfos_id as pwdpinfos_id','assessmentreports.aprovince as aprovince','assessmentreports.adistrict as adistrict','assessmentreports.aboard as aboard','assessmentreports.adate as adate','assessmentreports.regnum as regnum','assessmentreports.regb as regb','assessmentreports.regn as regn','assessmentreports.regdep as regdep','assessmentreports.fittowork as fittowork','assessmentreports.fitjob as fitjob','assessmentreports.prosthesis as prosthesis','assessmentreports.dtraining as dtraining','assessmentreports.equipment as equipment','assessmentreports.mtreatment as mtreatment','assessmentreports.cmdhq as cmdhq','assessmentreports.cmdhqverified as cmdhqverified','assessmentreports.reasoncmdhq as reasoncmdhq','assessmentreports.vocationalm as vocationalm','assessmentreports.vocationalmverified as vocationalmverified','assessmentreports.reasonvocationalm as reasonvocationalm','assessmentreports.technicalm as technicalm','assessmentreports.technicalmverified as technicalmverified','assessmentreports.reasontechnicalm as reasontechnicalm','assessmentreports.swofficer as swofficer','assessmentreports.swofficerverified as swofficerverified','assessmentreports.reasonswofficer as reasonswofficer','assessmentreports.created_at as created_at','assessmentreports.updated_at as updated_at','docforms.natureofd	 as docform_natureofd',

    )
    ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
    ->where('assessmentreports.regnum', $regnum)
    ->get();
          return view('Drtc.certificate', compact('pwdpinfos', 'tehsils', 'districts','types','natures', 'causes'));
        } else
        {
          return redirect('/DrtcServices')->with('message', 'Kindly first check your Fit to Work. If Fit to work is "NO" then able to apply.');
        }
      }
    }
  }
  //
  public function oldshow(Request $request)
  {
    $user         = Auth::user()->id;
    $docforms     = Docform::where('user_id', $user)->get();
    $types        = Type::select('id','name')->get();
    $districts    = Bdistrict::select('id','name')->get();
    $tehsils      = Tehsil::select('id','tname', 'district_id')->get();


    $natures      = Nature::select('id','name')->get();
    $causes       = Cause::select('id','name')->get();
    $data         = $request->validate([
                      'regdt' => '',
                      'regd' => '',
                      'regb' => '',
                      'regn' => '',
                    ]);

    $regnum     = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    $fittowork  = 'No';
    $oldregnum  = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';

    $za         = DB::select(DB::raw("SELECT *
                  FROM   assessmentreports
                  WHERE
                  regnum = '$regnum'
                  "));

    $currentDateTime  = Carbon::now();
    $newDateTime      = Carbon::now()->subYears(5);
    foreach ($za as $za1) {

      $zain = DB::select(DB::raw("SELECT formdrtcs.id as fid,formdrtcs.status as fstatus,formdrtcs.status1 as fstatus1,formdrtcs.md,assessmentreports.fittowork
      FROM   assessmentreports left join formdrtcs on formdrtcs.pwdpinfos_id = assessmentreports.pwdpinfos_id
      WHERE
      assessmentreports.pwdpinfos_id = '$za1->pwdpinfos_id'
      ORDER BY fid desc limit 1
      "));
    }

    if (empty($za)) {
      return redirect('/DrtcServicesold')->with('message','PCRDP NO. Not found...!');
    } else {
      foreach ($zain as $result1) {
        if ($result1->md  > $newDateTime && $result1->fstatus1   == 'Recommended') {
          return redirect('/DrtcServicesold')->with('message','This Applicant Has Already Taken This Service. He Can Apply For This Service After 5 Years.');
        }

        if ($result1->fittowork == 'No' || $result1->fittowork == 'Yes' || $result1->fittowork == '') {
          $pwdpinfos = DB::table('pwdpinfos')
    ->select(
        'pwdpinfos.id as pid',
        'pwdpinfos.user_id as puser_id',
        'pwdpinfos.image as image','pwdpinfos.firstname as firstname','pwdpinfos.lastname as lastname','pwdpinfos.relationship as relationship','pwdpinfos.father_spouse_name as father_spouse_name','pwdpinfos.gender as gender','pwdpinfos.cnic as cnic','pwdpinfos.agegroup as agegroup','pwdpinfos.dob	 as dob','pwdpinfos.qualification	 as qualification','pwdpinfos.maritalstatus	 as maritalstatus','pwdpinfos.depfamily	 as depfamily','pwdpinfos.religion	 as religion'	,'docforms.typeofd	 as docform_typeofd','docforms.causeofd	 as docform_causeofd' ,'pwdpinfos.paddress	 as paddress','pwdpinfos.ppaddress	 as ppaddress' ,'pwdpinfos.nationality	 as nationality','pwdpinfos.district	 as district','pwdpinfos.phone	 as phone','pwdpinfos.regdate	 as regdate','pwdpinfos.created_at		 as pcreated_at	','pwdpinfos.updated_at		 as pupdated_at' ,'assessmentreports.id as id','assessmentreports.pwdpinfos_id as pwdpinfos_id','assessmentreports.aprovince as aprovince','assessmentreports.adistrict as adistrict','assessmentreports.aboard as aboard','assessmentreports.adate as adate','assessmentreports.regnum as regnum','assessmentreports.regb as regb','assessmentreports.regn as regn','assessmentreports.regdep as regdep','assessmentreports.fittowork as fittowork','assessmentreports.fitjob as fitjob','assessmentreports.prosthesis as prosthesis','assessmentreports.dtraining as dtraining','assessmentreports.equipment as equipment','assessmentreports.mtreatment as mtreatment','assessmentreports.cmdhq as cmdhq','assessmentreports.cmdhqverified as cmdhqverified','assessmentreports.reasoncmdhq as reasoncmdhq','assessmentreports.vocationalm as vocationalm','assessmentreports.vocationalmverified as vocationalmverified','assessmentreports.reasonvocationalm as reasonvocationalm','assessmentreports.technicalm as technicalm','assessmentreports.technicalmverified as technicalmverified','assessmentreports.reasontechnicalm as reasontechnicalm','assessmentreports.swofficer as swofficer','assessmentreports.swofficerverified as swofficerverified','assessmentreports.reasonswofficer as reasonswofficer','assessmentreports.created_at as created_at','assessmentreports.updated_at as updated_at','docforms.natureofd	 as docform_natureofd',

    )
    ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
    ->where('assessmentreports.regnum', $regnum)
    ->get();
          return view('Drtc.oldcertificate', compact('pwdpinfos', 'tehsils', 'districts','types','natures', 'causes'));
        } else {
          if (auth()->user()->hasrole('Drtc Swo')) {
            Session::flash('message1');
            return redirect()->route('dsdashboard');
          } else  if (auth()->user()->hasrole('thqswo')) {
            Session::flash('message1');
            return redirect()->route('thqdashboard');
          }
        }
      }
    }
  }
  //
  public function detail(Request $request, $id)
  {
    $formdrtcs          = formdrtc::where('pwdpinfos_id', $id)->get();
    $drtcfamilies       = drtcfamily::all();
    $pwdpinfos          = Pwdpinfo::where('id', $id)->get();
    $types              = Type::all();
    $natures            = Nature::all();
    $causes             = Cause::all();
    $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->get();
    $docforms           = Docform::where('pwdpinfos_id', $id)->get();
    $districtofds       = Districtofd::get();
    $ip                 = unserialize(file_get_contents("http://ip-api.com/php/"));
    return view('Drtc.show', compact('ip', 'pwdpinfos','docforms', 'assessmentreports','districtofds', 'drtcfamilies', 'formdrtcs', 'types', 'natures', 'causes'));
  }
  //
  public function detail1(Request $request, $id)
  {
    $types              = Type::select('id','name')->get();
    $natures            = Nature::select('id','name')->get();
    $causes             = Cause::select('id','name')->get();
    $formdrtcs          = DB::select("SELECT *
                            FROM formdrtcs
                            where pwdpinfos_id =  $id ");
    $zin                = DB::select("SELECT
                            lat,lon ,swonamev
                            FROM formdrtcs
                            where pwdpinfos_id =  $id ");
    $drtcfamilies       = drtcfamily::get();
    $pwdpinfos          = Pwdpinfo::where('id', $id)->get();
    $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->get();
    $docforms           = Docform::where('pwdpinfos_id', $id)->get();
    $districtofds       = Districtofd::get();
    return view('Drtc.show1', compact('pwdpinfos', 'docforms', 'assessmentreports', 'districtofds', 'drtcfamilies', 'formdrtcs', 'zin', 'types', 'natures', 'causes'));
  }
  //
  public function detail2(Request $request, $id)
  {
    $districts          = Bdistrict::select('id','name')->get();
    $formdrtcs          = formdrtc::where('pwdpinfos_id', $id)->get();
    $drtcfamilies       = drtcfamily::get();
    $pwdpinfos          = Pwdpinfo::where('id', $id)->get();
    $types              = Type::select('id','name')->get();
    $natures            = Nature::select('id','name')->get();
    $causes             = Cause::select('id','name')->get();
    $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->get();
    $docforms           = Docform::where('pwdpinfos_id', $id)->get();
    $districtofds       = Districtofd::select('id','name')->get();
    return view('Drtc.show2', compact('pwdpinfos', 'docforms', 'assessmentreports', 'districts','districtofds',  'drtcfamilies', 'formdrtcs', 'types', 'natures', 'causes'));
  }
  //
  public function adetail(Request $request, $id)
  {
    $formdrtcs          = formdrtc::where('pwdpinfos_id', $id)->get();
    $drtcfamilies       = drtcfamily::get();
    $pwdpinfos          = Pwdpinfo::where('id', $id)->get();
    $types              = Type::select('id','name')->get();
    $natures            = Nature::select('id','name')->get();
    $causes             = Cause::select('id','name')->get();
    $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->get();
    $docforms = Docform::where('pwdpinfos_id', $id)->get();
    $districtofds = Districtofd::select('id','name')->get();
    return view('Drtc.ashow', compact('pwdpinfos', 'docforms', 'assessmentreports', 'drtcfamilies', 'formdrtcs', 'types', 'natures', 'causes'));
  }
  //
  public function status()
  {
    try {
      $id = Auth::user()->id;
      $in = DB::select("SELECT id from pwdpinfos where user_id = '$id'")[0]->id;
      $formdrtcs = DB::select("SELECT id from formdrtcs where pwdpinfos_id = ' $in'");
      $sw = DB::table('formdrtcs')->select('id', 'swonamev')->where('pwdpinfos_id', '=',  $in)->where('swonamev', '!=', NULL)->get();
      $swv = DB::table('formdrtcs')->select('id', 'status')->where('pwdpinfos_id', '=',  $in)->where('status', '=', 'verified')->get();
      $ddv = DB::table('formdrtcs')->select('id', 'status1')->where('pwdpinfos_id', '=',  $in)->where('status1', '=', 'Recommended')->get();
      $dcv = DB::table('formdrtcs')->select('id', 'min')->where('pwdpinfos_id', '=',  $in)->where('min', '!=', NULL)->get();
      $chks = DB::table('formdrtcs')->select('id', 'chk')->where('pwdpinfos_id', '=',  $in)->where('chk', '!=', NULL)->get();
      if (empty($formdrtcs)) {
        $a = 0;
      } else {
        $a = 1;
      }
      if ($sw->isEmpty()) {
        $b = 0;
      } else {
        $b = 1;
      }
      if ($swv->isEmpty()) {
        $c = 0;
      } else {
        $c = 1;
      }

      if ($ddv->isEmpty()) {
        $e = 0;
      } else {
        $e = 1;
      }

      if ($dcv->isEmpty()) {
        $f = 0;
      } else {
        $f = 1;
      }
      if ($chks->isEmpty()) {
        $d = 0;
      } else {
        $d = 1;
      }

      $i = 7;
    } catch (\Exception $exception) {
      return redirect()->back();
    }
    return view('status.status')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'i'));
  }
  //
  public function ddcountindex()
  {
    $user     = Auth::user()->district;
    $year     = now()->format('Y');
    $typeofds = DB::select("SELECT
                types.id as ID, types.name as Types,
                Count(formdrtcs.id) as Applicant,
                count(case when formdrtcs.status = 'verified' and formdrtcs.status1 is null then formdrtcs.status end) as Approvedswo,
                count(case when formdrtcs.status is null and formdrtcs.swonamev is  not null then formdrtcs.id end) as pendingswo,
                count(case when formdrtcs.status is not null and formdrtcs.status1 is null then formdrtcs.id end) as pending,
                count(case when formdrtcs.status1 = 'Recommended' then formdrtcs.status1 end) as Approved,
                count(case when formdrtcs.status = 'rejected' then formdrtcs.status end) as Rejectedswo,
                count(case when formdrtcs.status1 = 'rejected' then formdrtcs.status1 end) as Rejected
                FROM formdrtcs
                Right JOIN docforms ON docforms.pwdpinfos_id = formdrtcs.pwdpinfos_id
                left join types on types.id = docforms.typeofd
                where formdrtcs.district = '$user' and formdrtcs.created_at LIKE '$year%'
                Group By types.name,types.id ORDER By types.name");

    return view('Drtc.ddreport', ['typeofds' => $typeofds, 'year' => $year]);
  }
  //
  public function ddreport(Request $request)
  {
    $user     = Auth::user()->district;
    $year     = $request->year;
    $soem     = explode('-', $year);
    $year     = $soem[0];
    $typeofds = DB::select("SELECT
                  types.id as ID, types.name as Types,
                  Count(formdrtcs.id) as Applicant,
                  count(case when formdrtcs.status = 'verified' and formdrtcs.status1 is null then formdrtcs.status end) as Approvedswo,
                  count(case when formdrtcs.status is null and formdrtcs.swonamev is  not null  then formdrtcs.id end) as pendingswo,
                  count(case when formdrtcs.status is not null and formdrtcs.status1 is null then formdrtcs.id end) as pending,
                  count(case when formdrtcs.status1 = 'Recommended' then formdrtcs.status1 end) as Approved,
                  count(case when formdrtcs.status = 'rejected' then formdrtcs.status end) as Rejectedswo,
                  count(case when formdrtcs.status1 = 'rejected' then formdrtcs.status1 end) as Rejected
                      FROM formdrtcs
                      Right JOIN docforms ON docforms.pwdpinfos_id = formdrtcs.pwdpinfos_id
                      left join types on types.id = docforms.typeofd
                      where formdrtcs.district = '$user' and formdrtcs.created_at LIKE '$year%'
                      Group By types.name,types.id ORDER By types.name");
    return view('Drtc.ddreport', ['typeofds' => $typeofds, 'year' => $year]);
  }
  //
  public function pcrdpcountindex(Request $request)
  {
    $year       = now()->format('Y');
    $prevyear   = $year - 1;
    $sum1       = DB::select("SELECT
                  sum(ammount) as amount from directdeposits ");
    $sum2       = DB::select("SELECT
                  sum(amount) as amount from entityforms where confirm = 'confirmed' ");
    $sum        =  DB::select("select
                  sum(amount) as uamount from utilizations")[0]->uamount;
    $total      = ($sum1[0]->amount + $sum2[0]->amount) - $sum;
    $remaining  = DB::select("SELECT
                  * from reamining_balances where created_at LIKE '$prevyear%'");

    if ($remaining == [])
    {
    } else
    {
      $remaining = $remaining[0]->rembalance;
    }
    $divds      = DB::select("select id,name from divisions");
    $division   = DB::select("select id,name from divisions");
    $district   = DB::select("select id, name, division_id from bdistricts ");
    $funds      = DB::select("SELECT * from utilizations where date LIKE '$year%'");
    $profitt    = DB::select("SELECT * from d_dutilizations where date LIKE '$year%'");
    $balancee   = DB::select("SELECT * from d_dutilizations where date LIKE '$year%'");

    $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null  and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%'  ");

    $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' ");
    $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' ");
    $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' ");
    $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%'");
    $a = 0;
    $b = 0;
    $c = 0;
    $d = 0;
    return view('Drtc.pcrdpreport', compact('division', 'district', 'hearing', 'physicald', 'physicaln', 'visual', 'intlectual', 'funds', 'profitt', 'balancee', 'year', 'remaining', 'a', 'b', 'c', 'd', 'divds', 'total'));
  }

  //
  public function filters(Request $request, $sd = 0, $ed = 0, $dis = 0, $div = 0)
  {
    $sum1 = DB::select("SELECT sum(ammount) as amount from directdeposits ");
    $sum2 = DB::select("SELECT sum(amount) as amount from entityforms where confirm = 'confirmed' ");
    $sum =  DB::select("select sum(amount) as uamount from utilizations")[0]->uamount;;
    $total      = ($sum1[0]->amount + $sum2[0]->amount) - $sum;
    $totalaps   = totalap::get();
    $year       = now()->format('Y');
    $a          = $request->sdate;
    $b          = $request->edate;
    $c          = $request->div;
    $d          = $request->dis;
    $prevyear   = $year - 1;
    $remaining  = DB::select("SELECT * from rem_balances where created_at LIKE '$prevyear%'");
    if ($a != "") {
      $test     = explode('-', $a);
      $prevyear = $test[0] - 1;
    }
    $divds = DB::select("select * from divisions");
    if ($a == null && $c != null and $d != null) {
      $division   = DB::select("select * from divisions where id  = $c");
      $district   = DB::select("select * from bdistricts where id = $d ");
      $funds      = DB::select("SELECT * from utilizations where date LIKE '$year%' and Division = $c and District = $d");
      $profitt    = DB::select("SELECT * from d_dutilizations where date LIKE '$year%' and division = $c and district = $d");
      $balancee   = DB::select("SELECT * from d_dutilizations where date LIKE '$year%' and division = $c and district = $d");
      $physicaln  = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.appdate > '2022-12-31' and fmd LIKE '$year%' and  formdrtcs.district = $d");
      $hearing    = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district = $d");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district = $d");
      $physicald  = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%'  and formdrtcs.district = $d");
      $visual     = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and formdrtcs.district = $d");

    } else if ($a == null && $c == null and $d != null) {
      $division = DB::select("select * from divisions");
      $district = DB::select("select * from bdistricts where id = $d ");
      $funds    = DB::select("SELECT * from utilizations where date LIKE '$year%'  and District = $d");
      $profitt  = DB::select("SELECT * from d_dutilizations where date LIKE '$year%'  and district = $d");
      $balancee = DB::select("SELECT * from d_dutilizations where date LIKE '$year%'  and district = $d");
      $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district = $d");
      $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district = $d");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district = $d");
      $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%'  and formdrtcs.district = $d");
      $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and fodate > '2022-12-31' and formdrtcs.md LIKE '$year%' and formdrtcs.district = $d");
    } else if ($a != null && $c == null and $d == null) {
      $remaining = DB::select("SELECT * from rem_balances where created_at LIKE '$prevyear%'");

      $division = DB::select("select * from divisions ");
      $district = DB::select("select * from bdistricts ");
      $funds = DB::select("SELECT * from utilizations where date BETWEEN '$a%' and '$b%' ");
      $profitt = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%' ");
      $balancee = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%'");


      $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' ");

      $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' ");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' ");
      $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%'  ");
      $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' ");
    } else if ($a != null && $c != null and $d == null) {
      $remaining = DB::select("SELECT * from rem_balances where created_at LIKE '$prevyear%'");

      $div = DB::select("SELECT id from bdistricts where division_id = $c");
      $array = [];
      foreach ($div as $div) {
        array_push($array, $div->id);
      }
      $div = implode(',', $array);
      $division = DB::select("select * from divisions where id  = $c");
      $district = DB::select("select * from bdistricts where id in ($div) ");


      $funds = DB::select("SELECT * from utilizations where date BETWEEN '$a%' and '$b%' and Division = $c ");
      $profitt = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%' and division = $c ");
      $balancee = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%' and division = $c  ");


      $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district in  ($div)");

      $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district in ($div)");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%'  and  formdrtcs.district in ($div)");
      $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and formdrtcs.district in ($div)");
      $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and formdrtcs.district in ($div)");
    } else if ($a != null && $c != null and $d != null) {
      $remaining = DB::select("SELECT * from rem_balances where created_at LIKE '$prevyear%'");

      $division = DB::select("select * from divisions where id  = $c");
      $district = DB::select("select * from bdistricts where id = $d ");

      $funds = DB::select("SELECT * from utilizations where date BETWEEN '$a%' and '$b%' and Division = $c and District = $d");
      $profitt = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%' and division = $c and district = $d");
      $balancee = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%' and division = $c and district = $d");


      $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district = $d");

      $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district = $d");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district = $d");
      $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%'  and formdrtcs.district = $d");
      $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and formdrtcs.district = $d");
    } else if ($a != null && $c == null and $d != null) {

      $remaining = DB::select("SELECT * from rem_balances where created_at LIKE '$prevyear%'");

      $division = DB::select("select * from divisions where id  = $c");
      $district = DB::select("select * from bdistricts where id = $d ");

      $funds = DB::select("SELECT * from utilizations where date BETWEEN '$a%' and '$b%' and Division = $c and District = $d");
      $profitt = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%' and division = $c and district = $d");
      $balancee = DB::select("SELECT * from d_dutilizations where date BETWEEN '$a%' and '$b%' and division = $c and district = $d");


      $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district = $d");

      $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district = $d");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and  formdrtcs.district = $d");
      $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%'  and formdrtcs.district = $d");
      $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md BETWEEN '$a%' and '$b%' and formdrtcs.district = $d");
    } else if ($a == null && $c != null and $d == null) {
      $div = DB::select("SELECT id from bdistricts where division_id = $c");
      $array = [];
      foreach ($div as $div) {
        array_push($array, $div->id);
      }
      $div = implode(',', $array);
      $division = DB::select("select * from divisions where id  = $c");
      $district = DB::select("select * from bdistricts where division_id = $c ");

      $funds = DB::select("SELECT * from utilizations where date LIKE '$year%' and Division = $c");
      $profitt = DB::select("SELECT * from d_dutilizations where date LIKE '$year%' and division = $c");
      $balancee = DB::select("SELECT * from d_dutilizations where date LIKE '$year%' and division = $c ");


      $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district in ($div)");

      $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district in ($div)");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and  formdrtcs.district in ($div)");
      $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%'  and formdrtcs.district in ($div)");
      $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' and formdrtcs.district in ($div)");
    } else if ($a == null && $c == null and $d == null) {
      $division = DB::select("select * from divisions ");
      $district = DB::select("select * from bdistricts ");
      $funds = DB::select("SELECT * from utilizations where date LIKE '$year%' ");
      $profitt = DB::select("SELECT * from d_dutilizations where date LIKE '$year%'");
      $balancee = DB::select("SELECT * from d_dutilizations where date LIKE '$year%'");
      $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%'   ");
      $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' ");
      $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' ");
      $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%'  ");
      $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.md > '2022-12-31' and formdrtcs.md LIKE '$year%' ");
    }
    if ($remaining == []) {
    } else {
      $remaining = $remaining[0]->rembalance;
    }
    return view('Drtc.pcrdpreport', compact('division', 'district', 'hearing', 'physicald', 'physicaln', 'visual', 'intlectual', 'funds', 'profitt', 'balancee', 'totalaps', 'total', 'year', 'a', 'b', 'c', 'd', 'divds', 'remaining'));
  }
  //
  public function edit($id)
  {
    $drtcfamilies       = drtcfamily::get();
    $formdrtcs          = formdrtc::where('pwdpinfos_id', $id)->get();
    $districts          = Bdistrict::select('id','name')->get();
    $pwdpinfos          = Pwdpinfo::where('id', $id)->get();
    $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->get();
    return view('/Drtc.editcert', compact('pwdpinfos','assessmentreports', 'districts','drtcfamilies', 'formdrtcs'));
  }
  //
  public function editold($id)
  {
    $districts  = Bdistrict::select('id','name')->get();
    $provinces  = Province::select('id','name')->get();
    $types      = Type::select('id','name')->get();
    $tehsils    = Tehsil::select('id','name','district_id')->get();
    $natures    = Nature::select('id','name')->get();
    $causes     = Cause::select('id','name')->get();
    $pwdpinfos  = DB::select("SELECT
                  formdrtcs.*,formdrtcs.id as fid, pwdpinfos.id as pid,pwdpinfos.user_id as puser_id,pwdpinfos.image as image,pwdpinfos.firstname as firstname,pwdpinfos.lastname as lastname,pwdpinfos.relationship as relationship,pwdpinfos.father_spouse_name as father_spouse_name,pwdpinfos.gender as gender,pwdpinfos.cnic as cnic,pwdpinfos.agegroup as agegroup,pwdpinfos.dob	 as dob,pwdpinfos.qualification	 as qualification,pwdpinfos.maritalstatus	 as maritalstatus,pwdpinfos.depfamily	 as depfamily,pwdpinfos.religion	 as religion	,docforms.typeofd	 as docform_typeofd,docforms.causeofd	 as docform_causeofd ,pwdpinfos.paddress	 as paddress,pwdpinfos.ppaddress	 as ppaddress ,pwdpinfos.nationality	 as nationality,pwdpinfos.district	 as district,pwdpinfos.phone	 as phone,pwdpinfos.regdate	 as regdate,pwdpinfos.created_at		 as pcreated_at	,pwdpinfos.updated_at		 as pupdated_at ,assessmentreports.id as id,assessmentreports.pwdpinfos_id as pwdpinfos_id,assessmentreports.aprovince as aprovince,assessmentreports.adistrict as adistrict,assessmentreports.aboard as aboard,assessmentreports.adate as adate,assessmentreports.regnum as regnum,assessmentreports.regb as regb,assessmentreports.regn as regn,assessmentreports.regdep as regdep,assessmentreports.fittowork as fittowork,assessmentreports.fitjob as fitjob,assessmentreports.prosthesis as prosthesis,assessmentreports.dtraining as dtraining,assessmentreports.equipment as equipment,assessmentreports.mtreatment as mtreatment,assessmentreports.cmdhq as cmdhq,assessmentreports.cmdhqverified as cmdhqverified,assessmentreports.reasoncmdhq as reasoncmdhq,assessmentreports.vocationalm as vocationalm,assessmentreports.vocationalmverified as vocationalmverified,assessmentreports.reasonvocationalm as reasonvocationalm,assessmentreports.technicalm as technicalm,assessmentreports.technicalmverified as technicalmverified,assessmentreports.reasontechnicalm as reasontechnicalm,assessmentreports.swofficer as swofficer,assessmentreports.swofficerverified as swofficerverified,assessmentreports.reasonswofficer as reasonswofficer,assessmentreports.created_at as created_at,assessmentreports.updated_at as updated_at,docforms.natureofd	 as docform_natureofd FROM pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id left join formdrtcs on pwdpinfos.id = formdrtcs.pwdpinfos_id
                  where formdrtcs.id = $id");
    return view('/Drtc.oldeditcert', compact('pwdpinfos', 'districts', 'causes', 'natures', 'types', 'tehsils'));
  }
  //
  public function update(Request $request, $id)
  {
    $fddata = request()->validate([
      'aid' => '',
      'dname' => '',
      'dfile' => '',
      'accountn' => '',
      'accounthn' => '',
      'accountr' => '',
      'dincome' => '',
      'residence' => '',
      'kc' => '',
      'hc' => '',
      'gc' => '',
      'gcp' => '',
      'appdate' => '',
      'afile' => '',
      'pwdpinfos_id' => '',

    ]);
    if($fddata['gcp'] == 'No'){
      $mime = Str::before(Str::after($request->afile, 'data:'), ';');
      if ($mime !== 'image/png') {
          return redirect()->back()->with('error','Image Type PNG Required.');
      }
    }
    if($fddata['aid'] == 'Assistive'){

      $mime = Str::before(Str::after($request->dfile, 'data:'), ';');
      if ($mime !== 'image/png') {
        return redirect()->back()->with('error','Image Type PNG Required.');
      }
    }

    if (request()->dfile != '') {
      $myimg            = $request->dfile;
      $destinationPath  = "uploadfiles/Assistive";
      $web_capture_part = explode(";base64,", $myimg);
      $image_type_aux   = explode("image/", $web_capture_part[0]);
      $image_type       = $image_type_aux[1];
      $image_base64     = base64_decode($web_capture_part[1]);
      $myimgName        = uniqid() . '.png';
      $file             = $destinationPath . $myimgName;
      file_put_contents($file, $image_base64);
      $fddata['dfile']  = $myimgName;
    }
    if (request()->afile != '') {
      $myimg            = $request->afile;
      $destinationPath  = "uploadfiles/Affidavit";
      $web_capture_part = explode(";base64,", $myimg);
      $image_type_aux   = explode("image/", $web_capture_part[0]);
      $image_type       = $image_type_aux[1];
      $image_base64     = base64_decode($web_capture_part[1]);
      $myimgName        = uniqid() . '.png';
      $file             = $destinationPath . $myimgName;
      file_put_contents($file, $image_base64);
      $fddata['afile']  = $myimgName;
    }
    $formdrtcs          = formdrtc::find($id);
    $formdrtcs->update($fddata);
    $sdata = request()->validate([
      'drtcfamilies.*.name1'      => '',
      'drtcfamilies.*.age1'       => '',
      'drtcfamilies.*.disable1'   => '',
      'drtcfamilies.*.monthly1'   => '',
      'drtcfamilies.*.relation1'  => '',
    ]);
    $sub_date = [];
    if (count((is_countable($request->name1) ? $request->name1 : [])))
    {
      foreach ($request->name1 as $drtcfamily => $v)
      {
        $sdata[] = array(
          'main_id'       => $request->main_id[$drtcfamily],
          'formdrtcs_id'  => $formdrtcs->id,
          'name1'         => $request->name1[$drtcfamily],
          'age1'          => $request->age1[$drtcfamily],
          'disable1'      => $request->disable1[$drtcfamily],
          'monthly1'      => $request->monthly1[$drtcfamily],
          'relation1'     => $request->relation1[$drtcfamily]
        );
        $i = 0;
        $new_array = [];
        try {
          foreach ($sdata as $check) {
            $new_array = [
              'name1'     => $check['name1'],
              'age1'      => $check['age1'],
              'disable1'  => $check['disable1'],
              'monthly1'  => $check['monthly1'],
              'relation1' => $check['relation1'],
            ];
            $result       = drtcfamily::where('id', $check['main_id'])->update($new_array);
          }
        } catch (Exception $e) {
        }
        return redirect('/Applicationdrtcdetail');
      }
    }
  }
  //
  public function update1(Request $request, $id)
  {
    $input = request()->validate([
      'status' => 'required',
      'remarks' => '',
      'swoname' => 'required',
      'swocnic' => 'required',
      'swodesig' => 'required',
      'swocon' => '',
      'swofile' => '',
      'lat' => '',
      'lon' => '',
    ]);

    $request->validate([
      'swofile' => 'nullable|file|mimes:jpeg,png,jpg,pdf',

    ]);

    if (request()->swofile != '')
    {
      $myimg            = $request->swofile;
      $destinationPath  = "uploadfiles/Assistive";
      $web_capture_part = explode(";base64,", $myimg);
      $image_type_aux   = explode("image/", $web_capture_part[0]);
      $image_type       = $image_type_aux[1];
      $image_base64     = base64_decode($web_capture_part[1]);
      $myimgName        = uniqid() . '.png';
      $file             = $destinationPath . $myimgName;
      file_put_contents($file, $image_base64);
      $input['swofile'] = $myimgName;
    }
    $formdrtcs = formdrtc::find($id);
    $formdrtcs->update($input);
    return redirect('/Applicationdrtc');
  }
  //
  public function update3($id)
  {
    $input = request()->validate([
      'swonamev' => 'required',
    ]);
    $formdrtcs = formdrtc::find($id);
    $formdrtcs->update($input);
    return redirect('/Applicationdrtcddswo');
  }
  //
  public function update5(Request $request, $id)
  {

    $securityKey    = config('services.messagepitb.securityKey');
    $dataNumber   = $request->phone;
    $smsText = ' آپ DRTCفنڈ کے لیے اہل قرار دئیے گئے ہیں اور آپ کا چیک تیا ر ہو چکا ہے۔ ';
    $model  = array(
      'phone_no'  => $dataNumber,
      'sms_text'  => $smsText,
      'sec_key'  => $securityKey,
      'sms_language'  => 'urdu'
    );
    $post_string    = http_build_query($model);
    $url            = config('services.messagepitb.url');
    $ch             = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
    $curl_response  = curl_exec($ch);
    $gr             = $curl_response;
    $res_txt        = json_decode($gr);
    $input  = request()->validate([
      'chk' => 'required|file|mimes:png,jepg,jpg,pdf',
    ]);
    $formdrtcs = formdrtc::find($id);
    if ($request->chk != '')
    {
      $fileName     = time() . '.' . $request->file('chk')->getClientOriginalName();
      $input['chk'] = $fileName;
      $request->file('chk')->move(public_path('/uploadfiles/minutes/'),  $fileName);
    }
    $formdrtcs->update($input);
    return redirect('/DrtcAcceptedfinal');
  }
  //
  public function update4(Request $request, $id)
  {
    $input = request()->validate([
      'min' => 'required|file|mimes:jpeg,jpg,png,pdf',
      'md' => 'required',
      'mdistrict' => '',
    ]);
    if ($request->min != '')
    {
      $fileName           = Carbon::now()->format('Y-m-') . request()->mdistrict . '.png';
      $input['min']       = $fileName;
      $request->file('min')->move(public_path('/uploadfiles/minutes/'),  $fileName);
    }
    $date                         = Carbon::now()->format('Y-m-d');
    $user1                        = Auth::user()->district;
    formdrtc::where('mindate', '=', $date)->where('min', '=', NULL)->where('district', '=', $user1)
      ->update(['min' => $fileName, 'md' => $request->md]);
    $drt                          = DB::table('formdrtcs')->where('id', $id)->get();
    $pwdpinfos_id                 = $drt[0]->pwdpinfos_id;
    $userData                     = DB::select("SELECT *
                                    from assessmentreports
                                    LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                                    where assessmentreports.pwdpinfos_id = '$pwdpinfos_id'");

    $approveDate                  =  substr($drt[0]->md, 0, 10);
    $dt                           = strtotime($approveDate);
    $till_date                    =  date("Y-m-d", strtotime("+5 years", $dt));
    $concession                   = new Concession;
    $concession->pwdpinfos_id     = $pwdpinfos_id;
    $concession->pcrdp            = $userData[0]->regnum;
    $concession->cnic             = $userData[0]->cnic;
    $concession->servicename      = 'DRTC';
    $concession->status           = 'Active';
    $concession->fundtype         = 'Cash';
    $concession->fund             = $drt[0]->remarkd;
    $concession->applied_date     = $approveDate;
    $concession->validtill_date   = $till_date;
    $concession->frequency        = '5 Years';
    $concession->adistrict        = $userData[0]->adistrict;
    $concession->aboard           = $userData[0]->aboard;
    $concession->save();

    return redirect('/DrtcAccepted');
  }
  //
  public function update2(Request $request, $id)
  {
    $input = request()->validate([
      'status1' => '',
      'remarkd' => '',
      'mindate' => '',
    ]);
    $typeofds   = DB::select("SELECT
                  typeofds.id as ID, typeofds.name as Types,bdistricts.id,bdistricts.name,formdrtcs.district as district,  Count(formdrtcs.id) as Applicant,count(case when formdrtcs.status1 = 'verified' then formdrtcs.status1 end) as Approved,Count(formdrtcs.id) as Applicant,count(case when formdrtcs.status1 = 'rejected' then formdrtcs.status1 end) as Rejected
                  FROM  bdistricts
                  left join formdrtcs on bdistricts.id = formdrtcs.district
                  left JOIN typeofds ON typeofds.name = formdrtcs.name
                  Group By bdistricts.name,typeofds.name ORDER By typeofds.name desc ");
    $formdrtcs  = formdrtc::find($id);
    $formdrtcs->update($input);
    $dist       = auth()->user()->district;
    $current_balance  = DB::select("SELECT * from rem_balances where district = $dist ");
    $total_amount     = $current_balance[0]->currentbalance - $input['remarkd'];
    RemBalance::find($current_balance[0]->id)->update([
        'currentbalance' => $total_amount,
    ]);
    foreach ($typeofds as $ty)
    {
      if ($ty->ID == '1')
      {
        $data = request()->validate([
          'Deaf_Dumb' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Deaf_Dumb' => $ty->Approved
        ]);
      } elseif ($ty->ID == '2')
      {
        $data = request()->validate([
          'Hearing_Impaired' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Hearing_Impaired' => $ty->Approved
        ]);
      } elseif ($ty->ID == '3')
      {
        $data = request()->validate([
          'Hemophilia_and_Non_Willebrand_Disease' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Hemophilia_and_Non_Willebrand_Disease' => $ty->Approved
        ]);
      } elseif ($ty->ID == '4')
      {
        $dataf = request()->validate([
          'Intellectual_Impaired' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Intellectual_Impaired' => $ty->Approved
        ]);
      } elseif ($ty->ID == '5')
      {
        $data = request()->validate([
          'Medicine_Treatment' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Medicine_Treatment' => $ty->Approved
        ]);
      } elseif ($ty->ID == '6')
      {
        $data = request()->validate([
          'Neurological_Disorder' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Neurological_Disorder' => $ty->Approved
        ]);
      } elseif ($ty->ID == '7')
      {
        $data = request()->validate([
          'Physical_Impaired' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Physical_Impaired' => $ty->Approved
        ]);
      } elseif ($ty->ID == '8')
      {
        $data = request()->validate([
          'Skin' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Skin' => $ty->Approved
        ]);
      } elseif ($ty->ID == '9')
      {
        $data = request()->validate([
          'Visually_Impaired' => '',
        ]);
        $totalaps = totalap::find($ty->id);
        $totalaps->update([
          'Visually_Impaired' => $ty->Approved
        ]);
      }
    }
    return redirect('/DrtcDD');
  }
  //
  public function divmch()
  {
    $user   = Auth::user()->division;
    $user1  = DB::select("Select name from divisions where id = $user");
    foreach ($user1 as $user1)
    {
      $user2 = DB::connection('mysql2')->select("Select * from qprovinces where divname = '$user1->name'");
      foreach ($user2 as $user2)
      {
        $orphansm = DB::connection('mysql2')->select("SELECT Count(DISTINCT orphans.d_admission) as totalm FROM orphans WHERE orphans.Gender='male' and orphans.d_admission='$user2->d_admission'");

        $orphansf = DB::connection('mysql2')->select("SELECT Count(DISTINCT orphans.d_admission) as totalf  FROM orphans WHERE orphans.Gender='female' and orphans.d_admission='$user2->d_admission'");

        $female = DB::connection('mysql2')->select("SELECT Count( orphans.Gender) as totalf FROM orphans
                     WHERE Gender= 'Female' and orphans.d_admission='$user2->d_admission'");
        $male = DB::connection('mysql2')->select("SELECT Count( orphans.Gender) as totalm FROM orphans
                     WHERE Gender= 'Male' and orphans.d_admission='$user2->d_admission'");
        $provinces = DB::connection('mysql2')->select("SELECT count(distinct incharges.bnumber) as pending, orphans.user_district,qprovinces.id as ID,qprovinces.division_id as divid,qprovinces.divname as divname,qprovinces.d_admission as d_admission, qprovinces.name as districtsname, qprovinces.Gender as Model_Children_Home,Count(distinct orphans.bnumber) as Resi, Count(DISTINCT case when  visitors.indate is null or visitors.outdate is not null then  orphans.bnumber end)  as Resident,Count(DISTINCT case when visitors.property =  'No' and visitors.outdate is  null and visitors.indate is not null then  orphan_bnumber end)  as lResident, count(DISTINCT case when visitors.meetingdate = CURRENT_DATE then visitors.id end) as visi , count(DISTINCT case when Month(visitors.meetingdate) = Month(Now()) and year(visitors.meetingdate) = year(Now()) then visitors.id end)as visia
        FROM orphans Right JOIN qprovinces ON qprovinces.d_admission = orphans.d_admission And qprovinces.Gender= orphans.Gender AND orphans.bnumber Not IN(SELECT orphan_bnumber FROM discharges)
        left join incharges on  qprovinces.d_admission  = incharges.user_district  and incharges.bnumber not in (SELECT bnumber FROM orphans)
        left join users on  qprovinces.division_id  = users.division
        Left JOin visitors on visitors.orphan_bnumber = orphans.bnumber where qprovinces.name = '$user2->name'
        Group By qprovinces.id ORDER By qprovinces.id");
        return view('DD.divmch', ['orphansm' => $orphansm, 'orphansf' => $orphansf,  'provinces' => $provinces, 'female' => $female, 'male' => $male,]);
      }
    }
  }
  //
  public function formdata(Request $request)
  {
    $data['state']  = DB::select("SELECT *
                      from bdistricts
                      where division_id = $request->date");
    return response()->json($data);
  }
  //
  public function rejected()
  {
    $user1 = Auth::user()->district;
    $pwdpinfos = DB::select("SELECT *
                  FROM pwdpinfos
                  Left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join formdrtcs on assessmentreports.pwdpinfos_id = formdrtcs.pwdpinfos_id
                  where pwdpinfos.id  IN(SELECT pwdpinfos_id FROM formdrtcs )
                  and (formdrtcs.status = 'rejected')
                  and formdrtcs.status1 is null
                  and formdrtcs.district=$user1  ");
    return view('Drtc.rejectapp', compact('pwdpinfos'));
  }
  // opt
  public function some()
  {
    $year     = now()->format('Y');
    $userData = DB::select("SELECT
                count(case when docforms.typeofd in ('6') then formdrtcs.id end) as phyn,sum(case when docforms.typeofd in ('6') then formdrtcs.remarkd end) as sphyn,count(case when docforms.typeofd in ('1','2') then formdrtcs.id end) as hear,sum(case when docforms.typeofd in ('1','2') then formdrtcs.remarkd end) as shear,count(case when docforms.typeofd in ('3','4') then formdrtcs.id end) as intl,sum(case when docforms.typeofd in ('3','4') then formdrtcs.remarkd end) as sintl,count(case when docforms.typeofd in ('7') then formdrtcs.id end) as phyd,sum(case when docforms.typeofd in ('7') then formdrtcs.remarkd end) as sphyd,count(case when docforms.typeofd in ('9') then formdrtcs.id end) as vis,sum(case when docforms.typeofd in ('9') then formdrtcs.remarkd end) as svis from formdrtcs left join docforms on docforms.pwdpinfos_id = formdrtcs.pwdpinfos_id where formdrtcs.status1 = 'Recommended' and formdrtcs.created_at LIKE '$year%' and formdrtcs.appdate > '2022-12-31'");
    $amount   = DB::select("SELECT
                sum(case when aid = 'Financial' then remarkd end) as famount,sum(case when aid = 'Assistive' then remarkd end) as damount from formdrtcs where status1 = 'Recommended' and appdate > '2022-12-31' and created_at LIKE '$year%'");
    return view('inchargegraphs', compact('userData', 'amount'));
  }
  // opt
  public function updateold(Request $request, $id)
  {
    $fdata = request()->validate([
      'aid' => '',
      'dname' => '',
      'swofile' => '',
      'tehsil_id' => '',
      'name' => '',
      'district' => '',
      'accountn' => '',
      'accounthn' => '',
      'accountr' => '',
      'dincome' => '',
      'residence' => '',
      'status' => '',
      'swoname' => '',
      'status1' => '',
      'remarkd' => '',
      'appdate' => '',
      'mindate' => '',
      'md' => 'required',
      'min' => '',
      'afile' => '',
      'chk' => '',
      'pwdpinfos_id' => '',

    ]);

    $request->validate([
      'swofile' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
      'min' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
      'chk' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
    ]);

    $img  = '/uploadfiles/Assistive/' . $request->swofile1;
    $img1 = '/uploadfiles/minutes/' . $request->min1;
    $img2 = '/uploadfiles/minutes/' . $request->chk1;

    if ($request->hasFile('swofile')) {
      if (file_exists($img)) {
        unlink($img);
      }
      $fileName         = time() . '.' . $request->file('swofile')->getClientOriginalName();
      $fdata['swofile'] = $fileName;
      $request->file('swofile')->move(public_path('uploadfiles/Assistive'), $fileName);
    }
    if ($request->hasFile('min')) {
      if (file_exists($img1)) {
        unlink($img1);
      }
      $fileName     = time() . '.' . $request->file('min')->getClientOriginalName();
      $fdata['min'] = $fileName;
      $request->file('min')->move(public_path('/uploadfiles/minutes/'), $fileName);
    }
    if ($request->hasFile('chk')) {
      if (file_exists($img2)) {
        unlink($img2);
      }
      $fileName     = time() . '.' . $request->file('chk')->getClientOriginalName();
      $fdata['chk'] = $fileName;
      $request->file('chk')->move(public_path('/uploadfiles/minutes/'), $fileName);
    }
    $t                  = strtotime($request->appdate);
    $date               = new DateTime("@$t");
    $fdata['appdate']   = date_format($date, "Y-m-d");
    $data               = formdrtc::find($id);
    $consession         = [];
    try {
      $consession       = DB::table('concessions')
                          ->where('pwdpinfos_id', $data->pwdpinfos_id)->where('applied_date', $data->md)
                          ->where('servicename', 'DRTC')
                          ->first();
      $consessionexist = DB::table('concessions')
                          ->where('pwdpinfos_id', $data->pwdpinfos_id)->where('applied_date', $data->md)->where('servicename', 'DRTC')->count();
      $pwdpinfos_id =  $fdata['pwdpinfos_id'];
      $userData     = DB::select("SELECT * from assessmentreports
                      LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                      where assessmentreports.pwdpinfos_id = '$pwdpinfos_id'");

      $formdrtc_id  = $data->id;
      $formdrtc     = formdrtc::find($id)->update($fdata);
      $drt          = DB::table('formdrtcs')
                      ->where('id', $formdrtc_id)
                      ->get();
      $approveDate  = substr($drt[0]->md, 0, 10);
      $dt           = strtotime($approveDate);
      $till_date    = date("Y-m-d", strtotime("+5 years", $dt));

      if ($consessionexist > 0)
      {
        $true = Concession::where('id', $consession->id)->update([
          "pwdpinfos_id" => $data->pwdpinfos_id,
          "pcrdp" => $userData[0]->regnum,
          "cnic" => $userData[0]->cnic,
          "servicename" => 'DRTC',
          "status" => 'Active',
          "fundtype" => 'Cash',
          "fund" => $data->remarkd,
          "applied_date" => $approveDate,
          "validtill_date" => $till_date,
          "frequency" => '5 Years',
          "adistrict" => $userData[0]->adistrict,
          "aboard" => $userData[0]->aboard,
        ]);
      } else
      {
        $concession                   = new Concession;
        $concession->pwdpinfos_id     = $data->pwdpinfos_id;
        $concession->pcrdp            = $userData[0]->regnum;
        $concession->cnic             = $userData[0]->cnic;
        $concession->servicename      = 'DRTC';
        $concession->status           = 'Active';
        $concession->fundtype         = 'Cash';
        $concession->fund             = $data->remarkd;
        $concession->applied_date     = $approveDate;
        $concession->validtill_date   = $till_date;
        $concession->frequency        = '5 Years';
        $concession->adistrict        = $userData[0]->adistrict;
        $concession->aboard           = $userData[0]->aboard;
        $concession->save();
      }
    } catch (\Exception $exception) {
      return redirect()->back();
    }
    return redirect('/Applicationdrtcdetailold');
  }
}
