<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Assessmentreport;
use App\Models\Bdistrict;
use App\Models\Biometric;
use App\Models\BTehsil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Guardian;
use App\Models\Mso_type;
use App\Models\Causeofd;

use App\Models\Tehsil;
use Illuminate\Support\Facades\Storage;
use App\Models\HimmatVerifications;
use App\Models\Type;
use App\Models\Cause;
use App\Models\Degreename;
use App\Models\Docform;
use App\Models\Grade;
use App\Models\HcAccounts;
use App\Models\HcDraftinfos;
use App\Models\HcProthesis;
use App\Models\HimmatVerification;
use App\Models\Majorsub;
use App\Models\Mboard;
use App\Models\Prothesis;
use App\Models\Province;
use App\Models\Pwdpedu;
use App\Models\Pwdpfile;
use App\Models\Pwdpinfo;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Schedule;
use App\Models\Typeofd;
use App\Models\Uniname;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\BispPmtService;
use DateTime;
use Exception;
use Hash;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Date;
use Carbon\Carbon;

class DastakController extends Controller
{
    public function convertToYmd($date) {
        $parsedDate = Carbon::parse($date);
        return $parsedDate->format('Y-m-d');
    }

    public function province()
    {
        $provinces = Province::select('id', 'name')->get();

        return response()->json([
            'success' => 'Getting Provinces',
            'status' => 200,
            'provinces' => $provinces,
        ], 200);
        // }
    }

    public function getdivisions(Request $request, $province_id)

    {
        $divisions = DB::table('divisions')->where('province_id', $province_id)->select('id', 'name')->get();
        if (count($divisions) > 0) {
            return response()->json([
                'success' => 'Getting Dependent Divisions',
                'status' => 200,
                'divisions' => $divisions,
            ], 200);
        }
        return response()->json([
            'error' => 'Unauthorize access',
            'status' => 401,
        ], 401);
    }
    public function getdistricts(Request $request, $division_id)
    {

        $districts = Bdistrict::where('division_id', $division_id)->select('id', 'name')->get();
        if (count($districts) > 0) {
            return response()->json([
                'success' => 'Getting Dependent Districts',
                'status' => 200,
                'districts' => $districts,
            ], 200);
        }
        return response()->json([
            'error' => 'Unauthorize access',
            'status' => 401,
        ], 401);
    }
    public function getboards(Request $request, $bdistrict_id)
    {
        $boards = Mboard::where('bdistrict_id', $bdistrict_id)->select('id', 'name')->get();
        if (count($boards) > 0) {
            return response()->json([
                'success' => 'Getting Dependent Boards',
                'status' => 200,
                'boards' => $boards,
            ], 200);
        }
        return response()->json([
            'error' => 'Unauthorize access',
            'status' => 401,
        ], 401);
    }
    public function getGenders()
    {
        $genders = [
            ['label' => 'Male', 'value' => 'Male'],
            ['label' => 'Female', 'value' => 'Female'],
            ['label' => 'Transgender', 'value' => 'Transgender'],
        ];
        return response()->json(['genders' => $genders, 'status' => 200], 200);
    }
    public function getAgeGroups()
    {
        $ageGroups = [
            ['label' => '0-5', 'value' => '0-5'],
            ['label' => '6-10', 'value' => '6-10'],
            ['label' => '11-15', 'value' => '11-15'],
            ['label' => '16-20', 'value' => '16-20'],
            ['label' => '21-25', 'value' => '21-25'],
            ['label' => '26-30', 'value' => '26-30'],
            ['label' => '31-35', 'value' => '31-35'],
            ['label' => '36-40', 'value' => '36-40'],
            ['label' => '41-45', 'value' => '41-45'],
            ['label' => '46-50', 'value' => '46-50'],
            ['label' => '51-55', 'value' => '51-55'],
            ['label' => '56-60', 'value' => '56-60'],
            ['label' => '61-65', 'value' => '61-65'],
            ['label' => '66-70', 'value' => '66-70'],
            ['label' => '71-75', 'value' => '71-75'],
            ['label' => '76-100', 'value' => '76-100'],
            ['label' => '101-120', 'value' => '101-120'],

        ];
        return response()->json(['agegroups' => $ageGroups, 'status' => 200], 200);
    }
    public function getMaritalStatus()
    {
        $maritalStatus = [
            ['label' => 'Single', 'value' => 'Single'],
            ['label' => 'Divorced', 'value' => 'Divorced'],
            ['label' => 'Widow', 'value' => 'Widow'],
            ['label' => 'Married', 'value' => 'Married']
        ];
        return response()->json(['maritalStatus' => $maritalStatus, 'status' => 200], 200);
    }

    public function typeofd(Request $request)

    {

        if ($request->isMethod('get')) {

            $typeofd = DB::table('mso_types')->select('id', 'name')->get();

            return response()->json([

                'success' => 'Getting All Typeofd',

                'status' => 200,

                'typeofd' => $typeofd,

            ], 200);
        }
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
    function numberToWord($number)
    {
        $words = [
            0 => 'Zero',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
        ];

        return $words[$number] ?? 'Unknown';
    }
    public function getRegDep()
    {
        $depFamily = [];
        for ($i = 0; $i <= 10; $i++) {
            $depFamily[] = ['label' => $this->numberToWord($i), 'value' => $i];
        }
        return response()->json(['dependentmembers' => $depFamily, 'status' => 200], 200);
    }
    public function getReligions()
    {
        $religions = [
            ['label' => 'Muslim', 'value' => 'Muslim'],
            ['label' => 'Non-Muslim', 'value' => 'Non-Muslim'],
            ['label' => 'Christian', 'value' => 'Christian'],

        ];
        return response()->json(['religions' => $religions, 'status' => 200], 200);
    }
    public function getNationalities()
    {
        $nation = [
            ['label' => 'Pakistani', 'value' => 'Pakistani'],
            ['label' => 'Dual Nationality Pakistani and Other', 'value' => 'Double Pakistani and Other']

        ];
        return response()->json(['nationalities' => $nation, 'status' => 200], 200);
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
    public function tehsil(Request $request, $id)

    {

        $tehsil = DB::table('tehsils')->where('district_id', $id)->select('id', 'tname')->get();

        if (count($tehsil) > 0) {

            return response()->json([

                'success' => 'Getting All tehsils',

                'status' => 200,

                'tehsil' => $tehsil,

            ], 200);
        }
    }
    public function getQualifications(Request $request)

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
    public function getQualificationLevels()
    {
        $qualification = [
            ['label' => '18 years', 'value' => '18 years'],
            ['label' => '16 years', 'value' => '16 years'],
            ['label' => '14 years', 'value' => '14 years'],
            ['label' => '12 years', 'value' => '12 years'],
            ['label' => '10 years', 'value' => '10 years'],
            ['label' => '8 years', 'value' => '8 years'],
            ['label' => '5 years', 'value' => '5 years'],
            ['label' => '4 years', 'value' => '4 years'],
            ['label' => '3 years', 'value' => '3 years'],
            ['label' => '2 years', 'value' => '2 years'],
            ['label' => '1 years', 'value' => '1 years'],
            ['label' => 'Perp', 'value' => 'Perp'],
            ['label' => 'Nursery', 'value' => 'Nursery'],
            ['label' => 'None', 'value' => 'None'],
        ];

        return response()->json(['qualification' => $qualification, 'status' => 200], 200);
    }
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
    public function getdistrictsbyprovince(Request $request, $province_id)

    {

        $districts = DB::table('bdistricts')->where('province_id', $province_id)->select('id', 'name')->get();

        if (count($districts) > 0) {

            return response()->json([

                'success' => 'Getting Districts by Province',

                'status' => 200,

                'districts' => $districts,

            ], 200);
        }

        return response()->json([

            'error' => 'Unauthorize access',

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
        }
        elseif ($request->reg < '2021-10-01') {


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


    public function storepwdpinfos(Request $request)
    {
        if ($request->isMethod('post')) {
$userWithBoth = User::where('cnic', $request['cnic'])->where('email', $request['email'])->first();
$userWithEmail = User::where('email', $request['email'])->first();
$userWithCnic = User::where('cnic', $request['cnic'])->first();


if (!$userWithBoth && ($userWithEmail || $userWithCnic)) {
    return response()->json([
        "status" => false,
        "message" => "This CNIC or Email is already registered with another account. Please use a different CNIC or Email."
    ], 422);
}
            $AccountCount = Pwdpinfo::where('cnic', $request['cnic'])->count();
            if($AccountCount != 0){
                $pwdpinfos = Pwdpinfo::where('cnic', $request['cnic'])->first();
                if($pwdpinfos -> source != 'Dastak' || $pwdpinfos -> appdata != '4'){
                    return response()->json([
                        "status" => false,
                        "message" => "This case is already Registered from a different domain than DASTAK"
                    ], 422);
                }
                else{
                    $rules = [
                        'name' => 'required',
                        'cnic' => 'required',
                        'province' => 'required',
                        'division' => 'required',
                        'district' => 'required',
                        'board' => 'required',
                        'phoneno' => 'required',
                        'email' => 'required|email',
                        'image' => 'required',

                        'firstname' => 'required',
                        'lastname' => 'required',
                        'relationship' => 'required|in:Father_Name,Spouse_Name',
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
                        'paddress' => 'required',
                        'ppaddress' => 'required',
                        'nationality' => 'required',

                        'tehsil' => '',
                        'phone' => 'required',
                        'regdate' => 'required',
                        'vehicle_id' => 'required',
                        'vehicledocstatus' => '',
                        'uniname' => '',
                        'degreename' => '',
                        'majorsub' => '',
                        'grade' => '',
                        'passingyear' => '',
                        'companyname' => '',
                        'jobtype' => '',
                        'designation' => '',
                        'jobfrom' => '',
                        'jobto' => '',
                        'imagecnicf' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                        'imagecnicb' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                        'degreefile' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                        'certifile' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                        'expfile' => 'nullable|mimes:jpeg,jpg,png|max:2048'
                    ];


                    $validator = Validator::make($request->all(), $rules);

                    if ($validator->fails()) {
                        $errors = $validator->errors();
                        $errorMessage = implode(' ', $errors->all());
                        return response()->json([
                            "status" => false,
                            "message" => $errorMessage
                        ], 422);
                    }

                    $input              = $request->all();

                    $UserCount = User::where('cnic', $input['cnic'])
                        ->Where('email', $input['email'])
                        ->count();

                    if ($UserCount == 0) {
                        $user = new User();

                        $user->cnic = $input['cnic'];
                        $user->name = $input['firstname'] . " " . $input['lastname'];
                        $user->email = $input['email'];
                        $user->province = $input['province'];
                        $user->division = $input['division'];
                        $user->district = $input['district'];
                        $user->board = $input['board'];
                        $user->tehsil = Mboard::where('id', $input['board'])->first()->btehsil_id;
                        $user->password = bcrypt($input['cnic']);
                        $user->phoneno = $input['phoneno'];
                        $user->appdata = '4';
                        $user->source = 'Dastak';
                        $user->save();
                    } else {
                        $user = User::where('cnic', $input['cnic'])
                            ->orWhere('email', $input['email'])
                            ->first();
                        $user->cnic = $input['cnic'];
                        $user->name = $input['firstname'] . " " . $input['lastname'];
                        $user->email = $input['email'];
                        $user->province = $input['province'];
                        $user->division = $input['division'];
                        $user->district = $input['district'];
                        $user->board = $input['board'];
                        $user->tehsil = Mboard::where('id', $input['board'])->first()->btehsil_id;
                        $user->password = bcrypt($input['cnic']);
                        $user->phoneno = $input['phoneno'];
                        $user->appdata = '4';
                        $user->source = 'Dastak';
                        $user->save();
                    }



                    $user->assignRole('user');

                    $uid = $user->id;


                    $pwdregData = $request->input();


                    if ($request->hasFile('image')) {
                        $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
                        $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');
                        $image = $fileName;
                    } else {
                        $image = NULL;
                    }

                    if ($request->hasFile('vehicledocstatus')) {
                        $license = time() . '_' . $request->file('vehicledocstatus')->getClientOriginalName();
                        $request->file('vehicledocstatus')->storeAs('uploadfiles/license', $license, 'public');
                        $vehicledocstatus = $license;
                    } else {
                        $vehicledocstatus = NULL;
                    }
                    $vehicle = Vehicle::where('id', $request['vehicle_id'])->first();
                    $vehType = $vehicle->type;

                    $dobInput = str_replace('"', '', $request->dob) ?: $request->dob;
                    $formats = ['m/d/Y', 'd-m-Y', 'Y-m-d', 'd/MM/yyyy'];
                    foreach ($formats as $format) {
                        try {
                            $dob = Date::instance(Carbon::createFromFormat($format, $dobInput));
                            break;
                        } catch (\Exception $e) {
                        }
                    }
                    $regdateInput  = str_replace('"', '', $request->regdate) ?: $request->regdate;
                    $formats = ['m/d/Y', 'd-m-Y', 'Y-m-d', 'd/MM/yyyy'];
                    foreach ($formats as $format) {
                        try {
                            $regdate = Date::instance(Carbon::createFromFormat($format, $regdateInput));
                            break;
                        } catch (\Exception $e) {
                        }
                    }
                    $pwdreg = Pwdpinfo::updateOrCreate(
                        ['user_id' => $uid],
                        [
                            'image'                => $image,
                            'user_id'              => $uid,
                            'vehicledocstatus' =>                $vehicledocstatus,
                            'cnic'            => $input['cnic'],
                            'firstname'            => $request->firstname,
                            'lastname'             => $request->lastname,
                            'relationship'         => $request->relationship,
                            'father_spouse_name'   => $request->father_spouse_name,
                            'gender'               => $request->gender,
                            'agegroup'             => $request->agegroup,
                            'dob'                  => $dob,
                            'qualification'        => $request->qualification,
                            'maritalstatus'        => $request->maritalstatus,
                            'depfamily'            => $request->depfamily,
                            'religion'             => $request->religion,
                            'typeofd'              => $request->typeofd,
                            'causeofd'             => $request->causeofd,
                            'paddress'             => $request->ppaddress,
                            'ppaddress'            => $request->paddress,
                            'nationality'          => $request->nationality,
                            'district'             => $request->district,
                            'province'             => $request->province,
                            'tehsil'               => $request->tehsil,
                            'phone'                => $request->phone,
                            'regdate'              => $regdate,
                            'disabilitycnic'       => $request->disabilitycnic,
                            'aboutcnic'            => $request->aboutcnic,
                            'vehicle_id'           => $request->vehicle_id,
                            'vehicle'              => $vehType,
                            'source'               => 'Dastak',
                            'appdata'              => '4',
                        ]
                    );
                    app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdreg, (string) ($input['cnic'] ?? $pwdreg->cnic));




                    // save PMTScore for new
                    // if ($request->secure()) {
                    //     try {
                    //         $client     = new Client();
                    //         $pwd        = Pwdpinfo::where('user_id', $uid)->first();
                    //         $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
                    //             'headers' => [
                    //                 'Accept' => 'application/json',
                    //                 'Content-Type' => 'application/json',
                    //             ],
                    //         ]);
                    //         $da         = json_decode($response->getBody(), true);
                    //         $autho      = $da['token'];
                    //         $client1    = new Client();
                    //         $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
                    //         $headers    =   [
                    //             'Authorization' => 'Bearer ' . $autho,
                    //             'Content-Type' => 'application/json',
                    //         ];
                    //         $response1 = $client1->post($url, [
                    //             'headers' => $headers,
                    //         ]);
                    //         $userDataStatusCode = $response1->getStatusCode();
                    //         if ($userDataStatusCode == 200) {
                    //             $pmt                        = json_decode($response1->getBody(), true);
                    //             $pmtcode                    = $pmt['pmT_SCALED'];
                    //             $assessmentreport           = Pwdpinfo::find($pwd->id);
                    //             $assessmentreport->pmtscore = $pmtcode;
                    //             $assessmentreport->update();
                    //         }
                    //     } catch (ClientException $e) {
                    //         $response = $e->getResponse();
                    //         $statusCode = $response->getStatusCode();
                    //         $assessmentreport           = Pwdpinfo::find($pwd->id);
                    //         $assessmentreport->pmtscore = 'Cnic does not exits';
                    //         $assessmentreport->update();
                    //     }
                    //     usleep(10000);
                    // }



                    try {
                        // Attempt to parse the date using the d/m/Y format
                        $parsedDate2 = Carbon::createFromFormat('d/m/Y', $request->passingyear);
                    } catch (Exception $e) {
                        try {
                            // If the first format doesn't match, try Y-m-d or another format
                            $parsedDate2 = Carbon::parse($request->passingyear);
                        } catch (Exception $e) {
                            // Handle the error if parsing fails for all formats
                            return 'Invalid date format';
                        }
                    }
                    if (is_null($request->uniname) || $request->uniname === '') {
                        $passingyear=  NULL;
                    }
                    else {
                        $passingyear=  $parsedDate2->format('Y-m-d');
                    }
                    $pwdedu = Pwdpedu::updateOrCreate(
                        ['pwdpinfos_id' => $pwdreg->id],
                        [
                            'uniname'      => $request->uniname,
                            'degreename'   => $request->degreename,
                            'majorsub'     => $request->majorsub,
                            'grade'        => $request->grade,
                            'passingyear'  => $passingyear,
                            'appdata'      => '4',
                        ]
                    );



                    try {
                        // Attempt to parse the date using the d/m/Y format
                        $parsedDate = Carbon::createFromFormat('d/m/Y', $request->jobfrom);
                    } catch (Exception $e) {
                        try {
                            // If the first format doesn't match, try Y-m-d or another format
                            $parsedDate = Carbon::parse($request->jobfrom);
                        } catch (Exception $e) {
                            // Handle the error if parsing fails for all formats
                            return 'Invalid date format';
                        }
                    }

                    try {
                        // Attempt to parse the date using the d/m/Y format
                        $parsedDate1 = Carbon::createFromFormat('d/m/Y', $request->jobto);
                    } catch (Exception $e) {
                        try {
                            // If the first format doesn't match, try Y-m-d or another format
                            $parsedDate1 = Carbon::parse($request->jobto);
                        } catch (Exception $e) {
                            // Handle the error if parsing fails for all formats
                            return 'Invalid date format';
                        }
                    }
                    if (is_null($request->companyname) || $request->companyname === '') {
                        $start=  NULL;
                        $end=  NULL;
                    }
                    else {
                        $start =  $parsedDate->format('Y-m-d');
                        $end =  $parsedDate1->format('Y-m-d');
                    }


                    $pwdjob = Pwdpjob::updateOrCreate(
                        ['pwdpinfos_id' => $pwdreg->id],
                        [
                            'companyname' => str_replace('"', '', $request->companyname),
                            'jobtype'     => str_replace('"', '', $request->jobtype),
                            'designation' => str_replace('"', '', $request->designation),
                            'jobfrom'     => $start,
                            'jobto'       => $end,
                            'appdata'     => '4',
                        ]
                    );

                    $pwdpjob2s = Pwdpjob2::updateOrCreate(
                        ['pwdpinfos_id' => $pwdreg->id],
                        [
                            'experience'  => str_replace('"', '', $request->experience),
                            'achivements' => str_replace('"', '', $request->achivements),
                            'suitablejob' => str_replace('"', '', $request->suitablejob),
                            'appdata'     => '4',
                        ]
                    );
                    $job2 = Pwdpjob2::where('pwdpinfos_id', '=', $pwdreg->id)->get();

                    $filesCount = Pwdpfile::where('pwdpinfos_id', $pwdreg->id)->count();

                    if ($filesCount == 0) {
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
                        $vdatafiles['appdata'] = '4';
                        $vdatafiles->save();
                    } else {
                        $vdatafiles = Pwdpfile::where('pwdpinfos_id', $pwdreg->id)->first();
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
                        $vdatafiles['appdata'] = '4';
                        $vdatafiles->save();
                    }

                    $files = Pwdpfile::where('pwdpinfos_id', '=', $pwdreg->id)->get();
                    return response()->json(
                        [
                            'success' => 'User Added successfully',
                            'application_id' => $pwdreg->id,
                            'count' => $filesCount
                        ],
                        201
                    );
                }
            }
            else{
                $rules = [
                    'name' => 'required',
                    'cnic' => 'required',
                    'province' => 'required',
                    'division' => 'required',
                    'district' => 'required',
                    'board' => 'required',
                    'phoneno' => 'required',
                    'email' => 'required|email',
                    'image' => 'required',
                    'cnic' => 'required',
                    'firstname' => 'required',
                    'lastname' => 'required',
                    'relationship' => 'required|in:Father_Name,Spouse_Name',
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
                    'paddress' => 'required',
                    'ppaddress' => 'required',
                    'nationality' => 'required',
                    'district' => 'required',
                    'province' => 'required',
                    'tehsil' => '',
                    'phone' => 'required',
                    'regdate' => 'required',
                    'vehicle_id' => 'required',
                    'vehicledocstatus' => '',
                    'uniname' => '',
                    'degreename' => '',
                    'majorsub' => '',
                    'grade' => '',
                    'passingyear' => '',
                    'companyname' => '',
                    'jobtype' => '',
                    'designation' => '',
                    'jobfrom' => '',
                    'jobto' => '',
                    'imagecnicf' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                    'imagecnicb' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                    'degreefile' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                    'certifile' => 'nullable|mimes:jpeg,jpg,png|max:2048',
                    'expfile' => 'nullable|mimes:jpeg,jpg,png|max:2048'
                ];


                $validator = Validator::make($request->all(), $rules);

                if ($validator->fails()) {
                    $errors = $validator->errors();
                    $errorMessage = implode(' ', $errors->all());
                    return response()->json([
                        "status" => false,
                        "message" => $errorMessage
                    ], 422);
                }

                $input              = $request->all();

                $UserCount = User::where('cnic', $input['cnic'])
                    ->orWhere('email', $input['email'])
                    ->count();

                if ($UserCount == 0) {
                    $user = new User();

                    $user->cnic = $input['cnic'];
                    $user->name = $input['firstname'] . " " . $input['lastname'];
                    $user->email = $input['email'];
                    $user->province = $input['province'];
                    $user->division = $input['division'];
                    $user->district = $input['district'];
                    $user->board = $input['board'];
                    $user->tehsil = Mboard::where('id', $input['board'])->first()->btehsil_id;
                    $user->password = bcrypt($input['cnic']);
                    $user->phoneno = $input['phoneno'];
                    $user->appdata = '4';
                    $user->source = 'Dastak';
                    $user->save();
                } else {
                    $user = User::where('cnic', $input['cnic'])
                        ->orWhere('email', $input['email'])
                        ->first();
                    $user->cnic = $input['cnic'];
                    $user->name = $input['firstname'] . " " . $input['lastname'];
                    $user->email = $input['email'];
                    $user->province = $input['province'];
                    $user->division = $input['division'];
                    $user->district = $input['district'];
                    $user->board = $input['board'];
                    $user->tehsil = Mboard::where('id', $input['board'])->first()->btehsil_id;
                    $user->password = bcrypt($input['cnic']);
                    $user->phoneno = $input['phoneno'];
                    $user->appdata = '4';
                    $user->source = 'Dastak';
                    $user->save();
                }



                $user->assignRole('user');

                $uid = $user->id;


                $pwdregData = $request->input();


                if ($request->hasFile('image')) {
                    $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
                    $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');
                    $image = $fileName;
                } else {
                    $image = NULL;
                }

                if ($request->hasFile('vehicledocstatus')) {
                    $license = time() . '_' . $request->file('vehicledocstatus')->getClientOriginalName();
                    $request->file('vehicledocstatus')->storeAs('uploadfiles/license', $license, 'public');
                    $vehicledocstatus = $license;
                } else {
                    $vehicledocstatus = NULL;
                }
                $vehicle = Vehicle::where('id', $request['vehicle_id'])->first();
                $vehType = $vehicle->type;

                $dobInput = str_replace('"', '', $request->dob) ?: $request->dob;
                $formats = ['m/d/Y', 'd-m-Y', 'Y-m-d', 'd/MM/yyyy'];
                foreach ($formats as $format) {
                    try {
                        $dob = Date::instance(Carbon::createFromFormat($format, $dobInput));
                        break;
                    } catch (\Exception $e) {
                    }
                }
                $regdateInput  = str_replace('"', '', $request->regdate) ?: $request->regdate;
                $formats = ['m/d/Y', 'd-m-Y', 'Y-m-d', 'd/MM/yyyy'];
                foreach ($formats as $format) {
                    try {
                        $regdate = Date::instance(Carbon::createFromFormat($format, $regdateInput));
                        break;
                    } catch (\Exception $e) {
                    }
                }
                $pwdreg = Pwdpinfo::updateOrCreate(
                    ['user_id' => $uid],
                    [
                        'image'                => $image,
                        'user_id'              => $uid,
                        'vehicledocstatus' =>                $vehicledocstatus,
                        'cnic'            => $input['cnic'],
                        'firstname'            => $request->firstname,
                        'lastname'             => $request->lastname,
                        'relationship'         => $request->relationship,
                        'father_spouse_name'   => $request->father_spouse_name,
                        'gender'               => $request->gender,
                        'agegroup'             => $request->agegroup,
                        'dob'                  => $dob,
                        'qualification'        => $request->qualification,
                        'maritalstatus'        => $request->maritalstatus,
                        'depfamily'            => $request->depfamily,
                        'religion'             => $request->religion,
                        'typeofd'              => $request->typeofd,
                        'causeofd'             => $request->causeofd,
                        'paddress'             => $request->ppaddress,
                        'ppaddress'            => $request->paddress,
                        'nationality'          => $request->nationality,
                        'district'             => $request->district,
                        'province'             => $request->province,
                        'tehsil'               => $request->tehsil,
                        'phone'                => $request->phone,
                        'regdate'              => $regdate,
                        'disabilitycnic'       => $request->disabilitycnic,
                        'aboutcnic'            => $request->aboutcnic,
                        'vehicle_id'           => $request->vehicle_id,
                        'vehicle'              => $vehType,
                        'source'               => 'Dastak',
                        'appdata'              => '4',
                    ]
                );
                app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdreg, (string) ($input['cnic'] ?? $pwdreg->cnic));




                // save PMTScore for new
                // if ($request->secure()) {
                //     try {
                //         $client     = new Client();
                //         $pwd        = Pwdpinfo::where('user_id', $uid)->first();
                //         $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
                //             'headers' => [
                //                 'Accept' => 'application/json',
                //                 'Content-Type' => 'application/json',
                //             ],
                //         ]);
                //         $da         = json_decode($response->getBody(), true);
                //         $autho      = $da['token'];
                //         $client1    = new Client();
                //         $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
                //         $headers    =   [
                //             'Authorization' => 'Bearer ' . $autho,
                //             'Content-Type' => 'application/json',
                //         ];
                //         $response1 = $client1->post($url, [
                //             'headers' => $headers,
                //         ]);
                //         $userDataStatusCode = $response1->getStatusCode();
                //         if ($userDataStatusCode == 200) {
                //             $pmt                        = json_decode($response1->getBody(), true);
                //             $pmtcode                    = $pmt['pmT_SCALED'];
                //             $assessmentreport           = Pwdpinfo::find($pwd->id);
                //             $assessmentreport->pmtscore = $pmtcode;
                //             $assessmentreport->update();
                //         }
                //     } catch (ClientException $e) {
                //         $response = $e->getResponse();
                //         $statusCode = $response->getStatusCode();
                //         $assessmentreport           = Pwdpinfo::find($pwd->id);
                //         $assessmentreport->pmtscore = 'Cnic does not exits';
                //         $assessmentreport->update();
                //     }
                //     usleep(10000);
                // }



                try {
                    // Attempt to parse the date using the d/m/Y format
                    $parsedDate2 = Carbon::createFromFormat('d/m/Y', $request->passingyear);
                } catch (Exception $e) {
                    try {
                        // If the first format doesn't match, try Y-m-d or another format
                        $parsedDate2 = Carbon::parse($request->passingyear);
                    } catch (Exception $e) {
                        // Handle the error if parsing fails for all formats
                        return 'Invalid date format';
                    }
                }
                if (is_null($request->uniname) || $request->uniname === '') {
                    $passingyear=  NULL;
                }
                else {
                    $passingyear=  $parsedDate2->format('Y-m-d');
                }
                $pwdedu = Pwdpedu::updateOrCreate(
                    ['pwdpinfos_id' => $pwdreg->id],
                    [
                        'uniname'      => $request->uniname,
                        'degreename'   => $request->degreename,
                        'majorsub'     => $request->majorsub,
                        'grade'        => $request->grade,
                        'passingyear'  => $passingyear,
                        'appdata'      => '4',
                    ]
                );



                try {
                    // Attempt to parse the date using the d/m/Y format
                    $parsedDate = Carbon::createFromFormat('d/m/Y', $request->jobfrom);
                } catch (Exception $e) {
                    try {
                        // If the first format doesn't match, try Y-m-d or another format
                        $parsedDate = Carbon::parse($request->jobfrom);
                    } catch (Exception $e) {
                        // Handle the error if parsing fails for all formats
                        return 'Invalid date format';
                    }
                }

                try {
                    // Attempt to parse the date using the d/m/Y format
                    $parsedDate1 = Carbon::createFromFormat('d/m/Y', $request->jobto);
                } catch (Exception $e) {
                    try {
                        // If the first format doesn't match, try Y-m-d or another format
                        $parsedDate1 = Carbon::parse($request->jobto);
                    } catch (Exception $e) {
                        // Handle the error if parsing fails for all formats
                        return 'Invalid date format';
                    }
                }
                if (is_null($request->companyname) || $request->companyname === '') {
                    $start=  NULL;
                    $end=  NULL;
                }
                else {
                    $start =  $parsedDate->format('Y-m-d');
                    $end =  $parsedDate1->format('Y-m-d');
                }


                $pwdjob = Pwdpjob::updateOrCreate(
                    ['pwdpinfos_id' => $pwdreg->id],
                    [
                        'companyname' => str_replace('"', '', $request->companyname),
                        'jobtype'     => str_replace('"', '', $request->jobtype),
                        'designation' => str_replace('"', '', $request->designation),
                        'jobfrom'     => $start,
                        'jobto'       => $end,
                        'appdata'     => '4',
                    ]
                );

                $pwdpjob2s = Pwdpjob2::updateOrCreate(
                    ['pwdpinfos_id' => $pwdreg->id],
                    [
                        'experience'  => str_replace('"', '', $request->experience),
                        'achivements' => str_replace('"', '', $request->achivements),
                        'suitablejob' => str_replace('"', '', $request->suitablejob),
                        'appdata'     => '4',
                    ]
                );
                $job2 = Pwdpjob2::where('pwdpinfos_id', '=', $pwdreg->id)->get();

                $filesCount = Pwdpfile::where('pwdpinfos_id', $pwdreg->id)->count();

                if ($filesCount == 0) {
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
                    $vdatafiles['appdata'] = '4';
                    $vdatafiles->save();
                } else {
                    $vdatafiles = Pwdpfile::where('pwdpinfos_id', $pwdreg->id)->first();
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
                    $vdatafiles['appdata'] = '4';
                    $vdatafiles->save();
                }

                $files = Pwdpfile::where('pwdpinfos_id', '=', $pwdreg->id)->get();
                return response()->json(
                    [
                        'success' => 'User Added successfully',
                        'application_id' => $pwdreg->id,
                        'count' => $filesCount
                    ],
                    201
                );
            }

        }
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

    //             'aprovince' => '',

    //             'adistrict' => '',

    //             'aboard' => '',

    //             'adate' => '',

    //         ]);

    //         $app = Appointment::where('pwdpinfos_id',$request['pwdpinfos_id'])->count();

    //         if ($app == 1) {
    //             $app = Appointment::where('pwdpinfos_id',$request['pwdpinfos_id'])->first();
    //             $app->pwdpinfos_id = $request['pwdpinfos_id'];
    //             $app->aprovince = $request['aprovince'];
    //             $app->adistrict = $request['adistrict'];
    //             $app->aboard = $request['aboard'];
    //             $app->adate = $sch[0]->title;
    //             $app->ddate = $sch[0]->start_datetime;
    //             $app->appdata = '4';
    //             $app->save();

    //         } else {
    //             $app = new Appointment;
    //             $app->pwdpinfos_id = $request['pwdpinfos_id'];
    //             $app->aprovince = $request['aprovince'];
    //             $app->adistrict = $request['adistrict'];
    //             $app->aboard = $request['aboard'];
    //             $app->adate = $sch[0]->title;
    //             $app->ddate = $sch[0]->start_datetime;
    //             $app->appdata = '4';
    //             $app->save();

    //         }
    //         $client = new Client();

    //         try {
    //             $response = $client->request('POST', 'https://crm-dastak.punjab.gov.pk/api/intimate-pwd-status', [
    //                 'headers' => [
    //                     'HEADER_API_KEY' => 'mtLdxj7SXwDuuymFdn42hQNOaTXqEsin',
    //                     'HEADER_APP_KEY' => '915b2ba787a3d39a58a3a68c3384eb34c5502231b370d33b2b5fe3e5667bdec4',
    //                 ],
    //                 'form_params' => [
    //                     'application_id' => $request['pwdpinfos_id'],
    //                     'status' => 'Complete | Appointment Booked',
    //                     'date' => date("Y-m-d"),
    //                     'remarks' => 'Appointment date is ' . $app->ddate,
    //                     'status_code' => '1',
    //                 ],
    //                 'timeout' => 0,
    //                 'allow_redirects' => true,
    //             ]);

    //             $body = $response->getBody();

    //             $content = $body->getContents();
    //         } catch (RequestException $e) {
    //             if ($e->hasResponse()) {
    //                 $response = $e->getResponse();
    //                 $statusCode = $response->getStatusCode();
    //                 $body = $response->getBody()->getContents();
    //                 // echo "Error: " . $statusCode . " " . $responseBody;
    //             } else {
    //                 // echo "Error: " . $e->getMessage();
    //             }
    //         }

    //         return response()->json([

    //             'success' => 'Store Appointment',

    //             'SMS' => $smsText,

    //             'intimation' => $body,

    //             'status' => 200,

    //             'appointment' => $app,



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
        $regdate = DB::select("SELECT regdate from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->regdate;

        if ($regdate > "2021-10-01") {
            $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;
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
        }

        $data = $request->validate([
            'aprovince' => '',
            'adistrict' => '',
            'aboard' => '',
            'adate' => '',
        ]);

        $app = Appointment::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
        if ($app == 1) {
            $app = Appointment::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
            $app->pwdpinfos_id = $request['pwdpinfos_id'];
            $app->aprovince = $request['aprovince'];
            $app->adistrict = $request['adistrict'];
            $app->aboard = $request['aboard'];
            $app->adate = $sch[0]->title;
            $app->ddate = $sch[0]->start_datetime;
            $app->appdata = '4';
            $app->save();
        } else {
            $app = new Appointment;
            $app->pwdpinfos_id = $request['pwdpinfos_id'];
            $app->aprovince = $request['aprovince'];
            $app->adistrict = $request['adistrict'];
            $app->aboard = $request['aboard'];
            $app->adate = $sch[0]->title;
            $app->ddate = $sch[0]->start_datetime;
            $app->appdata = '4';
            $app->save();
        }

        $client = new Client();
        try {
            $response = $client->request('POST', 'https://crm-dastak.punjab.gov.pk/api/intimate-pwd-status', [
                'headers' => [
                    'HEADER_API_KEY' => 'mtLdxj7SXwDuuymFdn42hQNOaTXqEsin',
                    'HEADER_APP_KEY' => '915b2ba787a3d39a58a3a68c3384eb34c5502231b370d33b2b5fe3e5667bdec4',
                ],
                'form_params' => [
                    'application_id' => $request['pwdpinfos_id'],
                    'status' => 'Complete | Appointment Booked',
                    'date' => date("Y-m-d"),
                    'remarks' => 'Appointment date is ' . $app->ddate,
                    'status_code' => '1',
                ],
                'timeout' => 0,
                'allow_redirects' => true,
            ]);

            $body = $response->getBody();
            $content = $body->getContents();
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $response = $e->getResponse();
                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();
            } else {
            }
        }

        return response()->json([
            'success' => 'Store Appointment',
            'SMS' => $smsText,
            'intimation' => $body,
            'status' => 200,
            'appointment' => $app,
        ], 200);
    }
}
    public function dataForAPI()
    {
        $provinces = Province::select('id', 'name')->get();
        $divisions = DB::table('divisions')->select('id', 'name', 'province_id')->get();
        $districts = Bdistrict::select('id', 'name', 'division_id')->get();
        $boards = Mboard::select('id', 'name', 'bdistrict_id', 'btehsil_id')->get();
        $tehsil = DB::table('tehsils')->select('id', 'tname', 'district_id')->get();
        $genders = [
            ['label' => 'Male', 'value' => 'Male'],
            ['label' => 'Female', 'value' => 'Female'],
            ['label' => 'Transgender', 'value' => 'Transgender'],
        ];
        $ageGroups = [
            ['label' => '0-5', 'value' => '0-5'],
            ['label' => '6-10', 'value' => '6-10'],
            ['label' => '11-15', 'value' => '11-15'],
            ['label' => '16-20', 'value' => '16-20'],
            ['label' => '21-25', 'value' => '21-25'],
            ['label' => '26-30', 'value' => '26-30'],
            ['label' => '31-35', 'value' => '31-35'],
            ['label' => '36-40', 'value' => '36-40'],
            ['label' => '41-45', 'value' => '41-45'],
            ['label' => '46-50', 'value' => '46-50'],
            ['label' => '51-55', 'value' => '51-55'],
            ['label' => '56-60', 'value' => '56-60'],
            ['label' => '61-65', 'value' => '61-65'],
            ['label' => '66-70', 'value' => '66-70'],
            ['label' => '71-75', 'value' => '71-75'],
            ['label' => '76-100', 'value' => '76-100'],
            ['label' => '101-120', 'value' => '101-120'],

        ];
        $maritalStatus = [
            ['label' => 'Single', 'value' => 'Single'],
            ['label' => 'Divorced', 'value' => 'Divorced'],
            ['label' => 'Widow', 'value' => 'Widow'],
            ['label' => 'Married', 'value' => 'Married']
        ];
        $typeofd = DB::table('mso_types')->select('id', 'name')->get();
        $causeofds = Causeofd::get();
        $depFamily = [];
        for ($i = 0; $i <= 10; $i++) {
            $depFamily[] = ['label' => $this->numberToWord($i), 'value' => $i];
        }
        $religions = [
            ['label' => 'Muslim', 'value' => 'Muslim'],
            ['label' => 'Non-Muslim', 'value' => 'Non-Muslim'],
            ['label' => 'Christian', 'value' => 'Christian'],

        ];
        $nation = [
            ['label' => 'Pakistani', 'value' => 'Pakistani'],
            ['label' => 'Dual Nationality Pakistani and Other', 'value' => 'Dual Nationality Pakistani and Other']

        ];
        $relationship = [
            ['label' => 'Father', 'value' => 'Father_Name'],
            ['label' => 'Spouse', 'value' => 'Spouse_Name']

        ];
        $vehicleType = [
            ['label' => 'Own', 'value' => 'own'],
            ['label' => 'Public', 'value' => 'public']

        ];
        $vehicles = DB::select("SELECT vehicles.id, CONCAT(vehicles.name, ' - ', vehicles.type) AS name, vehicles.type, vehicles.document FROM vehicles");

        $modifiedVehicles = [];

        foreach ($vehicles as $veh) {
            if ($veh->document == '') {
                $veh->document = 'Not Required';
            }
            $modifiedVehicles[] = $veh;
        }

        // You can now use $modifiedVehicles instead of $vehicles


        $qualification = [
            ['label' => '18 years', 'value' => '18 years'],
            ['label' => '16 years', 'value' => '16 years'],
            ['label' => '14 years', 'value' => '14 years'],
            ['label' => '12 years', 'value' => '12 years'],
            ['label' => '10 years', 'value' => '10 years'],
            ['label' => '8 years', 'value' => '8 years'],
            ['label' => '5 years', 'value' => '5 years'],
            ['label' => '4 years', 'value' => '4 years'],
            ['label' => '3 years', 'value' => '3 years'],
            ['label' => '2 years', 'value' => '2 years'],
            ['label' => '1 years', 'value' => '1 years'],
            ['label' => 'Perp', 'value' => 'Perp'],
            ['label' => 'Nursery', 'value' => 'Nursery'],
            ['label' => 'None', 'value' => 'None'],
        ];

        $degrees = Degreename::select('id', 'name')->get();
        $uninames = Uniname::select('id', 'name')->get();
        $majorsubs = Majorsub::select('id', 'name')->get();
        $grades = Grade::select('id', 'name')->get();

        return response()->json([
            'success' => 'API Data',
            'provinces' => $provinces,
            'divisions' => $divisions,
            'districts' => $districts,
            'tehsils' => $tehsil,
            'boards' => $boards,
            'genders' => $genders,
            'ageGroups' => $ageGroups,
            'relationship' => $relationship,
            'maritalStatus' => $maritalStatus,
            'typesofd' => $typeofd,
            'causesofd' => $causeofds,
            'dependentFamily' => $depFamily,
            'religions' => $religions,
            'nation' => $nation,
            'vehicles' => $vehicles,
            'qualification' => $qualification,
            'degrees' => $degrees,
            'uninames' => $uninames,
            'majorsubs' => $majorsubs,
            'grades' => $grades,
            'vehicleType' => $vehicleType


        ]);
    }
}
