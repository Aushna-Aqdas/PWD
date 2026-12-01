<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Province;
use App\Models\Thqusers;
use DB;
use Redirect;
use GuzzleHttp\Client;

use Illuminate\Http\Request;
class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */

     protected function validator(array $data)
{
    $rules = [
        'captcha' => [
            'required',
            function ($attribute, $value, $fail) {
                if (strtolower($value) !== strtolower(session('captcha_code'))) {
                    $fail('The CAPTCHA code is incorrect.');
                }
            },
        ],
    ];

    if ($data['optr'] == 'optrcnic') {
        $rules = array_merge($rules, [
            'name' => ['required', 'string', 'max:255'],
            'cnic' => [
                'required',
                'unique:users',
                function ($attribute, $value, $fail) {
                    $exists = DB::table('users')
                        ->where('crms', $value)
                        ->exists();
                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken for CRMS For User Registration');
                    }
                }
            ],
            'crms' => ['nullable'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'province' => ['required'],
            'district' => ['required'],
            'board' => ['required'],
            'phoneno' => ['nullable'],
            'roles' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    } elseif ($data['optr'] == 'optrcrms') {
        $rules = array_merge($rules, [
            'name' => ['required', 'string', 'max:255'],
            'cnic' => ['nullable'],
            'crms' => [
                'required',
                'unique:users',
                function ($attribute, $value, $fail) {
                    $exists = DB::table('users')
                        ->where('cnic', $value)
                        ->exists();
                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken for CNIC For User Registration');
                    }
                }
            ],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'province' => ['required'],
            'district' => ['required'],
            'board' => ['required'],
            'phoneno' => ['nullable'],
            'roles' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    } elseif ($data['optr'] == 'optrboth') {
        $rules = array_merge($rules, [
            'name' => ['required', 'string', 'max:255'],
            'cnic' => [
                'required',
                'unique:users',
                function ($attribute, $value, $fail) {
                    $exists = DB::table('users')
                        ->where('crms', $value)
                        ->exists();
                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken for CRMS For User Registration');
                    }
                }
            ],
            'crms' => [
                'required',
                'unique:users',
                function ($attribute, $value, $fail) {
                    $exists = DB::table('users')
                        ->where('cnic', $value)
                        ->exists();
                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken for CNIC For User Registration');
                    }
                }
            ],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'province' => ['required'],
            'district' => ['required'],
            'board' => ['required'],
            'phoneno' => ['nullable'],
            'roles' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    } else {
        $rules = array_merge($rules, [
            'optr' => ['required'],
        ]);
    }

    return Validator::make($data, $rules);
}
    // protected function validator(array $data)
    // {
    //     if($data['optr'] == 'optrcnic'){


    //     return Validator::make($data, [
    //         'name' => ['required', 'string', 'max:255'],
    //         'cnic' => ['required','unique:users',function ($attribute, $value, $fail) {
    //             $exists = DB::table('users')
    //               ->where('crms', $value)
    //               ->exists();

    //             if ($exists) {
    //               $fail('The ' . $attribute . ' has already been taken for CRMS For User Registration');
    //             }
    //           }],
    //         'crms' => [''],
    //         'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
    //         'province'=> ['required'],
    //         'district'=> ['required'],
    //         'board'=> ['required'],
    //         'phoneno'=> [''],
    //         'roles' => 'required',
    //         'password' => ['required', 'string', 'min:8', 'confirmed'],
    //     ]);
    // }
    // elseif($data['optr'] == 'optrcrms'){


    //     return Validator::make($data, [
    //         'name' => ['required', 'string', 'max:255'],
    //         'cnic' => [''],
    //         'crms' => ['required','unique:users', function ($attribute, $value, $fail) {
    //             $exists = DB::table('users')
    //               ->where('cnic', $value)
    //               ->exists();

    //             if ($exists) {
    //               $fail('The ' . $attribute . ' has already been taken for CNIC For User Registration');
    //             }
    //           }],
    //         'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
    //         'province'=> ['required'],
    //         'district'=> ['required'],
    //         'board'=> ['required'],
    //         'phoneno'=> [''],
    //         'roles' => 'required',
    //         'password' => ['required', 'string', 'min:8', 'confirmed'],
    //     ]);
    // }
    // elseif($data['optr'] == 'optrboth'){


    //     return Validator::make($data, [
    //         'name' => ['required', 'string', 'max:255'],
    //         'cnic' => ['required','unique:users', function ($attribute, $value, $fail) {
    //             $exists = DB::table('users')
    //               ->where('crms', $value)
    //               ->exists();

    //             if ($exists) {
    //               $fail('The ' . $attribute . ' has already been taken for CRMS For User Registration');
    //             }
    //           }],
    //         'crms' => ['required','unique:users', function ($attribute, $value, $fail) {
    //             $exists = DB::table('users')
    //               ->where('cnic', $value)
    //               ->exists();

    //             if ($exists) {
    //               $fail('The ' . $attribute . ' has already been taken for CNIC For User Registration');
    //             }
    //           }],
    //         'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
    //         'province'=> ['required'],
    //         'district'=> ['required'],
    //         'board'=> ['required'],
    //         'phoneno'=> [''],
    //         'roles' => 'required',
    //         'password' => ['required', 'string', 'min:8', 'confirmed'],
    //     ]);
    // }else{

    //     return Validator::make($data, [
    //         'optr'=> ['required'],
    //     ]);
    // }
    // }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        if($data['optr'] == 'optrcnic'){
            $data['crms'] = null;
        }elseif($data['optr'] == 'optrcrms'){

            $data['cnic'] = null;
        }
        $user= User::create([
            'name' => $data['name'],
            'cnic' => $data['cnic'],
            'crms' => $data['crms'],
            'province' => $data['province'],
            'division' => $data['division'],
            'district' => $data['district'],
            'board' => $data['board'],
            'email' => $data['email'],
            'phoneno' => $data['phoneno'],
            'password' => Hash::make($data['password']),
        ]);
        $user->assignRole($data['roles']);

        // thq start
            $THQboard = MBoard::where('name', 'like', 'THQ%')->where('id', $data['board'])->count();
            if($THQboard == 1)
            {
                if(empty($data['cnic'])){
                    $currentUser = User::where('crms', $data['crms'])->first();
                }else{
                    $currentUser = User::where('cnic', $data['cnic'])->first();
                }

                $tehsil_id = MBoard::where('id', $data['board'])->select('btehsil_id')->first();
                $tehsil_id = $tehsil_id->btehsil_id;

              $userTehsil = User::find($currentUser->id);
              $userTehsil->tehsil = $tehsil_id;
              $userTehsil->save();

              $userTehsil = new Thqusers();
              $userTehsil->user_id = $currentUser->id;
              $userTehsil->province = $data['province'];
              $userTehsil->district = $data['district'];
              $userTehsil->division = $data['division'];
              $userTehsil->tehsil = $tehsil_id;
              $userTehsil->board = $data['board'];
              $userTehsil->save();
            }
        // thq end
        session()->forget('captcha_code');
        return $user;
    }

       public function regprovince($id)
    {
        $provinces=Province::all();
        $data['provinces'] = Province::get(["name","id"]);
        $data['dabHospitals'] = $this->getDabHospitals();
        $data['tabHospitals'] = $this->getTabHospitals();
        return view('auth.register', $data, compact('id'));
    }
    public function regbdistrict(Request $request)
    {
        $data['bdistricts'] = Bdistrict::where("province_id",$request->province_id)
                    ->get(["name","id"]);
        return response()->json($data);
    }
    public function regmboard(Request $request)
    {
        $data['mboards'] = Mboard::where("bdistrict_id",$request->bdistrict_id)
                    ->get(["name","id"]);
        return response()->json($data);

      }
    //   public function sendotp(Request $request)
    //   {
    //     try{
    //     $check =DB::select("SELECT phoneno from users where cnic = $request->cnic and phoneno = $request->number ")[0]->phoneno;


    // }


    //     catch (\Exception $e) {

    //         return Redirect::back()->withErrors(['msg' => 'kindly give correct cnic and phoneno']);

    //     }
    //     $id =DB::select("SELECT id from users where cnic = $request->cnic and phoneno = $request->number ")[0]->id;

    //     $securityKey    = config('services.messagepitb.securityKey');
    //     $dataNumber     = $check;
    //     $rand =rand(0, 99999);


    //     $smsText        = 'Your Verfification code is '.$rand.'';

    //     // Your Account SID and Auth Token from twilio.com/console
    //     $model  = array(
    //         'phone_no'  => $dataNumber,
    //         'sms_text'  => $smsText,
    //         'sec_key'   => $securityKey,
    //         'sms_language'  =>'english'
    //     );


    //     $post_string    = http_build_query($model);

    //     $url    = config('services.messagepitb.url');
    //     // dd($url);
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
    //     //  print_r($res_txt);
    //     $user = User::find($id);

    //     $user->update([

    //  'remember_token' => $rand,


    //     ]);
    //     return view('auth.otp',compact('id'));
    //   }


    public function sendotp(Request $request)
{
    try {
        $check = DB::select("SELECT phoneno from users where cnic = ? and phoneno = ?", [$request->cnic, $request->number])[0]->phoneno;
    } catch (\Exception $e) {
        return Redirect::back()->withErrors(['msg' => 'kindly give correct cnic and phoneno']);
    }

    $id = DB::select("SELECT id from users where cnic = ? and phoneno = ?", [$request->cnic, $request->number])[0]->id;

    $securityKey = config('services.messagepitb.securityKey');
    $dataNumber = $check;
    $rand = rand(0, 99999);
    $smsText = 'Your Verification code is ' . $rand . '';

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
        'sms_language' => 'english'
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

    $user = User::find($id);
    $user->update([
        'remember_token' => $rand,
    ]);

    return view('auth.otp', compact('id'));
}
      public function verifyotp(Request $request)
      {
        try{
            $check =DB::select("SELECT id from users where remember_token = $request->otp and id = $request->id ")[0]->id;

            return view('auth.newpass',compact('check'));
        }


            catch (\Exception $e) {

                return Redirect::back()->withErrors(['msg' => 'kindly give correct OTP']);

            }

      }
      public function newpass(Request $request)
      {
        $this->validate($request, [

            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::find($request->id);
        try {
            // en
            $cnic       = $user->cnic;
            $password   = Hash::make($request['password']);
            $client     = new Client();
            $response   = $client->request('POST', 'https://enabled.punjab.gov.pk/api/enabled/checkpwdinenabled', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'cnic' => $cnic,
                ],
            ]);
            $pwds = json_decode($response->getBody());
            if($pwds->status == 200){
                $client = new Client();
                $response = $client->request('POST', 'https://enabled.punjab.gov.pk/api/enabled/updatepassword', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ],
                    'json' => [
                        'password' => $password,
                        'cnic' => $cnic,
                    ],
                ]);
                $basicpwds = json_decode($response->getBody());
            }
            $user->update([
                'password' => $password,
            ]);
            return redirect()->route('login')->withErrors(['msg' => 'Password change']);
            // en
        } catch (\Throwable $th) {
            $user->update([
                'password' => Hash::make($request['password']),
            ]);
            return redirect()->route('login')->withErrors(['msg' => 'Password change']);
        }
      }

      //new - u- for division


public function regbdivision(Request $request)

    {

        $data['bdivisions'] = DB::table('divisions')->where("province_id",$request->province_id)

                    ->get(["name","id"]);

        return response()->json($data);

    }

//new - u- for division

public function registerbdistrict(Request $request)

    {

        $data['bdistricts'] = Bdistrict::where("division_id",$request->division_id)

                    ->get(["name","id"]);

        return response()->json($data);

    }
    /**
     * Show the registration form with DAB and TAB hospital location data.
     */
    public function showRegistrationForm()
    {
        $dabHospitals = $this->getDabHospitals();
        $tabHospitals = $this->getTabHospitals();

        return view('auth.register', compact('dabHospitals', 'tabHospitals'));
    }

    /**
     * Get all District Assessment Board (DAB) hospitals with map links.
     */
    public function getDabHospitals()
    {
        $customMapLinks = $this->getCustomMapLinks();

        $rawDabList = [
            "BBH RWP", "BVH Bahawalpur", "DHQ Bahawalnagar", "DHQ Bhakkar", "DHQ Hospital Chakwal",
            "DHQ Chiniot", "DHQ Faisalabad", "DHQ Gujranwala", "DHQ Gujrat", "DHQ Hafizabad",
            "DHQ Hospital Jhang", "DHQ Jhelum", "DHQ Kahnewal", "DHQ Kasur", "DHQ Khushab",
            "DHQ Layyah", "DHQ Lodhran", "DHQ Hospital Murala Road Mandi Bahauddin", "DHQ Mianwali", "DHQ Multan",
            "DHQ Muzaffargarh", "District Head Qatar Nankana sahib", "DHQ Narowal", "DHQ Okara", "DHQ Hospital PAKPATTAN",
            "DHQ Rajanpur", "Rawalpindi Teching Hospital, Rawalpindi", "DHQ Sargoda", "DHQ Sheikhupura", "DHQ Sialkot",
            "DHQ Toba Tek Singh", "DHQ Vehari", "DTH D.G Khan", "Asfand Yar Bukhari DHQ Hospital Attock", "Jinnah Hospital Lahore",
            "Lahore General Hospital", "Mayo Hospital Lahore", "MMHL Lahore", "Services Hospital Lahore",
            "Sir Ganga Ram Hospital Lahore", "STH Sahiwal", "SZH Rahim Yar Khan", "The Children's Hospital Lahore"
        ];

        $dabHospitals = [];
        foreach ($rawDabList as $name) {
            $link = isset($customMapLinks[$name])
                ? $customMapLinks[$name]
                : ('https://www.google.com/maps/search/?api=1&query=' . urlencode($name . ' Hospital Punjab'));
            $dabHospitals[] = ['name' => $name, 'link' => $link];
        }

        return $dabHospitals;
    }

    /**
     * Get all Tehsil Assessment Board (TAB) hospitals with map links.
     */
    public function getTabHospitals()
    {
        $customMapLinks = $this->getCustomMapLinks();

        $rawTabList = [
            "THQ 18 Hazari", "Tehsil Head Quarter Hospital AhmadPur Sial", "THQ Ahmedpur East", "THQ Alipur", "Tehsil Head Quarter Arifwala",
            "THQ Behra", "THQ Bhalwal", "THQ Bhowana", "THQ Burewala", "THQ ChakJhumra",
            "THQ Chichawatni", "THQ Chishtian", "THQ Choa Saiden Shah", "THQ Chunian", "THQ CWK Sarwar Shaheed",
            "THQ Darya Khan", "THQ Daska", "THQ Depalpur", "THQ Dunya pur", "THQ Hospital Fatehjang",
            "THQ Ferozewala", "THQ Fort Abbas", "THQ Gojra", "THQ Gujjar Khan", "THQ Haroonabad",
            "THQ Hasan Abdaal", "THQ Hasilpur", "Tehsil Headquarter hospital Tehsil Hazro", "THQ Isa Khel", "THQ Jahanian",
            "THQ Jalalpur Pirwala", "THQ Jampur", "Shaheed Uzair Mehmood THQ Hospital Jand", "THQ Jaranwala", "THQ Jatoi",
            "THQ Kabirwala", "THQ Kahror pacca", "THQ Kahuta", "THQ Kallar Syedan", "THQ Kalur Kot",
            "THQ Kamalia", "THQ Kamoke", "THQ Karor Lal Eason", "THQ Khairpur Tamiwali", "THQ Khanpur",
            "THQ Kharian", "THQ Kot Addu", "THQ Kot Chutta", "THQ Kot Radha Kishan", "THQ Kotmomin",
            "THQ Kottli Sattian", "THQ Lalian", "THQ Liaqatpur", "THQ Mailsi", "THQ Mankera",
            "THQ Mian Channu", "THQ Minchinabad", "THQ Muridke", "Tehsil Headquater Hospital Murree", "THQ Muzaffargarh",
            "THQ Naushera", "THQ Noorpur Thal", "THQ Pasrur", "THQ Pattoki", "THQ PD Khan",
            "TEHSIL HEAD QUARTER/MCH HOSPITAL PHALIA M B.DIN", "Tehsil headquarter hospital pindi gheb", "THQ PindiBhattian", "THQ Piplan", "THQ Pir Mahal",
            "THQ Quaidabad", "THQ RK", "THQ Sadiqabad", "THQ Safdarabad", "THQ Sahiwal",
            "THQ Sambrial", "TEHSIL HEAD QUARTER HOSPITAL SANGLA HILL", "THQ HOSPITAL SHAHKOT", "THQ Shahpur", "THQ Shakargarh",
            "THQ Sharaqpur", "Tehsil Head quarter hospital Shorkot", "THQ Shujabad", "THQ Sillianwali", "THQ SKP",
            "THQ Sohawa", "THQ Sumandri", "THQ Talagang", "THQ Tandlianwala", "THQ Taunsa",
            "THQ Taxila", "THQ Wazirabad", "THQ Yazman"
        ];

        $tabHospitals = [];
        foreach ($rawTabList as $name) {
            $link = isset($customMapLinks[$name])
                ? $customMapLinks[$name]
                : ('https://www.google.com/maps/search/?api=1&query=' . urlencode($name . ' Hospital Punjab'));
            $tabHospitals[] = ['name' => $name, 'link' => $link];
        }

        return $tabHospitals;
    }

    /**
     * Custom direct map links for verified hospitals.
     */
    public function getCustomMapLinks()
    {
        return [
            'DHQ Kahnewal' => 'https://maps.app.goo.gl/kR846wb1UBWKVVi78',
            'DHQ Hospital PAKPATTAN' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Hospital Road opposite District Head quarter Hospital pakpattan'),
            'Tehsil Head Quarter Arifwala' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Tehsil Head Quarter Arifwala, Qaboola Road, Canal Colony Arifwala'),
            'Tehsil Headquater Hospital Murree' => 'https://www.google.com/maps?q=33.909195,73.395555',
            'Asfand Yar Bukhari DHQ Hospital Attock' => 'https://maps.app.goo.gl/Fgx1gSJAD3o1RZrD7?g_st=ac',
            'THQ Hospital Fatehjang' => 'https://maps.app.goo.gl/U6gYsHs6YntUx6nY6',
            'Tehsil Headquarter hospital Tehsil Hazro' => 'https://www.google.com/maps/place/THQ+-+Tehsil+Head+Quaters+Hazro+(Civil+Hospital)/@33.8999626,72.4787161,17z/data=!3m1!4b1!4m6!3m5!1s0x38df1cfd861d82c5:0x8a2a5099a164e001!8m2!3d33.8999582!4d72.481291!16s%2Fg%2F11bwkgjx05?entry=ttu&g_ep=EgoyMDI2MDkxNC4wIKXMDSoASAFQAw%3D%3D',
            'Tehsil headquarter hospital pindi gheb' => 'https://maps.app.goo.gl/V4JwJPD8zWszGhXEA',
            'Shaheed Uzair Mehmood THQ Hospital Jand' => 'https://maps.app.goo.gl/ujz9PNVEpxZx7tmu7',
            'DHQ Hospital Murala Road Mandi Bahauddin' => 'https://maps.app.goo.gl/HTGXvxdihy7Y1afA8',
            'DHQ Hospital Chakwal' => 'https://maps.app.goo.gl/UUCnsPFRFaeCpoxW8',
            'DHQ Chakwal' => 'https://maps.app.goo.gl/UUCnsPFRFaeCpoxW8',
            'THQ HOSPITAL SHAHKOT' => 'https://www.google.com/maps?q=31.57791838073128,73.48838567367554',
            'THQ hospital shahkot' => 'https://www.google.com/maps?q=31.57791838073128,73.48838567367554',
            'THQ ShahKot' => 'https://www.google.com/maps?q=31.57791838073128,73.48838567367554',
            'TEHSIL HEAD QUARTER HOSPITAL SANGLA HILL' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('THQ Sangla Hill Hospital Punjab'),
            'THQ Sangla Hill' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('THQ Sangla Hill Hospital Punjab'),
            'District Head Qatar Nankana sahib' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('DHQ Nankana Sahib Hospital Punjab'),
            'DHQ Nankana Sahib' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('DHQ Nankana Sahib Hospital Punjab'),
            'Tehsil Head Quarter Hospital AhmadPur Sial' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('THQ Ahmad PurSial Hospital Punjab'),
            'THQ Ahmad PurSial' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('THQ Ahmad PurSial Hospital Punjab'),
            'Tehsil Head quarter hospital Shorkot' => 'https://www.google.com/maps/search/?api=1&query=MSSU+THQ+Hospital+Shorkot%2C+Jhang%2C+Punjab%2C+Pakistan',
            'THQ Shorkot' => 'https://www.google.com/maps/search/?api=1&query=MSSU+THQ+Hospital+Shorkot%2C+Jhang%2C+Punjab%2C+Pakistan',
            'Rawalpindi Teching Hospital, Rawalpindi' => 'https://maps.app.goo.gl/xEfMRANPWC2aeNT78?g_st=aw',
            'DHQ Rawalpindi' => 'https://maps.app.goo.gl/xEfMRANPWC2aeNT78?g_st=aw',
            'DHQ Hospital Jhang' => 'https://maps.app.goo.gl/qGLSJwkweJv7hp7A8?g_st=aw',
            'DHQ Jhang' => 'https://maps.app.goo.gl/qGLSJwkweJv7hp7A8?g_st=aw',
        ];
    }
}
