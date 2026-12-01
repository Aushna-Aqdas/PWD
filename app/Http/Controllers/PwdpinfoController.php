<?php

namespace App\Http\Controllers;

use App\Services\BispPmtService;
use Validator, Redirect, Response, File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Session;
use App\Models\Pwdpinfo;
use App\Models\Pwdpedu;
use App\Models\Pwdpjob;
use App\Models\Assessmentreport;
use App\Models\Pwdpjob2;
use App\Models\Pwdpfile;
use App\Models\Degreename;
use App\Models\Uniname;
use App\Models\Majorsub;
use App\Models\Grade;
use App\Models\Typeofd;
use App\Models\Type;
use App\Models\Nature;
use App\Models\Mso_type;
use App\Models\Districtofd;
use App\Models\Causeofd;
use App\Models\Cause;
use App\Models\User;
use App\Models\Updateddetail;
use Illuminate\Http\Request;
use App\Models\Pcrdpno;
use App\Models\Bdistrict;
use App\Models\Natureofd;
use App\Models\Mboard;
use App\Models\Prothesis;
use App\Models\Docform;
use App\Models\Mequip;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\DraftUser;
use App\Models\HcAccounts;

class PwdpinfoController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:user-registration-list|user-registration-create|user-registration-edit|user-registration-delete', ['only' => ['index', 'pindex', 'store', 'show']]);
        $this->middleware('permission:user-registration-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-registration-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:user-registration-delete', ['only' => ['destroy']]);
    }

    public function index()
    {

        $user = Auth::user()->id;
        $pwdpinfos = Pwdpinfo::select('id', 'image', 'cnic', 'firstname', 'lastname')->where('user_id', $user)->get();
        $appointment = DB::select("SELECT pwdpinfos_id from pwdpinfos left join appointments on pwdpinfos.id = appointments.pwdpinfos_id where pwdpinfos.user_id = $user ");

        return view('dpregformviews.index', compact('pwdpinfos', 'appointment'));
    }

    public function pindex()
    {
        $pwdpinfos = Pwdpinfo::select('id', 'image', 'cnic', 'firstname', 'lastname');

        return view('dpregformviews.index', compact('pwdpinfos'));
    }

    public function approved()
    {

        $id = Auth::user()->district;

        $pwdpinfos = DB::select("SELECT pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, pwdpinfos.phone, updateddetails.pwdpinfo_id
        FROM updateddetails
        left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
        left join users on pwdpinfos.user_id = users.id
        where  approval is not null and users.district = 1
        group by updateddetails.pwdpinfo_id ");

        return view('ApprovedRequests', compact('pwdpinfos'));
    }
    public function approved1()
    {
        return view('Approvedrequest');
    }
    public function getApprovedRequests(Request $request)
    {
        $columns = [
        'pwdpinfos.id',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'users.phoneno'
        ];

        $Ordercolumns  = [
            'pwdpinfos.firstname',
            'pwdpinfos.lastname',
            'pwdpinfos.cnic',
            'users.phoneno'
            ];
        $id = Auth::user()->district;
        // Build the query with joins
        $query = DB::table('updateddetails')
        ->distinct()
        ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
        ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
        ->select($columns)
        ->where('users.district', $id)
        ->whereNotNull('approval');

        // Apply column-specific search if provided
        $searchInputs = $request->input('columns');
        foreach ($searchInputs as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                switch ($index) {
                    case 1: // First Name
                        $query->where('pwdpinfos.firstname', 'like', "%{$searchValue}%");
                        break;
                    case 2: // Last Name
                        $query->where('pwdpinfos.lastname', 'like', "%{$searchValue}%");
                        break;
                    case 3: // CNIC
                        $query->where('pwdpinfos.cnic', 'like', "%{$searchValue}%");
                        break;
                    case 4: // Phone
                        $query->where('users.phoneno', 'like', "%{$searchValue}%");
                        break;
                }
            }
        }

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('pwdpinfos.firstname', 'like', "%{$search}%")
                  ->orWhere('pwdpinfos.lastname', 'like', "%{$search}%")
                  ->orWhere('pwdpinfos.cnic', 'like', "%{$search}%")
                  ->orWhere('users.phoneno', 'like', "%{$search}%");
            });
        }

        // Count the total number of filtered results
        $totalFiltered = $query->count();

        // Apply sorting
        $orderColumnIndex = $request->input('order.0.column', 0); // Default to the first column if not set
        $orderDirection = $request->input('order.0.dir', 'asc'); // Default to ascending if not set

        // Ensure the column index is within bounds and correct column is used for sorting
        if (isset($Ordercolumns[$orderColumnIndex])) {
            $query->orderBy($Ordercolumns[$orderColumnIndex], $orderDirection);
        }

        // Apply pagination
        $users = $query->skip($request->input('start', 0))->take($request->input('length', 10))->get();

        // Return the data in JSON format
        return response()->json([
            'draw' => $request->input('draw'),
            'recordsTotal' => User::count(), // Total records without filtering
            'recordsFiltered' => $totalFiltered, // Total records after filtering
            'data' => $users
        ]);
    }

    public function create()
    {
        $pwdpinfos = DraftUser::where('user_id', auth()->user()->id)->first();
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

        return view('dpregformviews.createregform', compact('pwdpinfos', 'relationshipTypeFromDatabase', 'genderTypeFromDatabase', 'experienceDataExists', 'educationDataExists', 'travelFromDatabase'));
    }

    /**
     * Legacy `/draftuser` route (was incorrectly bound to the DraftUser model).
     */
    public function showDraft()
    {
        return redirect()->route('pwdboard');
    }

    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     $datapinfo = request()->validate([
    //         'cnic' => 'required',
    //         'firstname' => 'required',
    //         'lastname' => '',
    //         'relationship' => 'required',
    //         'father_spouse_name' => 'required',
    //         'gender' => 'required',
    //         'agegroup' => 'required',
    //         'dob' => 'required',
    //         'qualification' => 'required',
    //         'maritalstatus' => 'required',
    //         'depfamily' => 'required',
    //         'religion' => 'required',
    //         'typeofd' => 'required',
    //         'causeofd' => 'required',
    //         'vehicle' => 'required',
    //         'vehicle_id' => '',
    //         'paddress' => 'required',
    //         'ppaddress' => 'required',
    //         'nationality' => 'required',
    //         'district' => 'required',
    //         'province' => 'required',
    //         'tehsil' => 'required',
    //         'phone' => 'required',
    //         'regdate' => 'required',
    //         'disabilitycnic' => '',
    //         'aboutcnic' => '',
    //     ]);

    //     $pwdpinfo = new Pwdpinfo();
    //     if (auth()->user()->hasrole('serviceprovider')) {
    //         $datapinfo['user_id'] = $request->users_id;
    //     } else {
    //         $user = auth()->user();
    //         $datapinfo['user_id'] = $user->id;
    //     }


    //     if ($request->hasFile('image')) {
    //         $fileName = time() . $request->file('image')->getClientOriginalName();
    //         $datapinfo['image'] = $fileName;
    //         $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
    //     } else {
    //         $myimg = $request->image;

    //         $destinationPath = "uploads/profileimg/";

    //         $web_capture_part = explode(";base64,", $myimg);
    //         $image_type_aux = explode("image/", $web_capture_part[0]);
    //         $image_type = $image_type_aux[1];

    //         $image_base64 = base64_decode($web_capture_part[1]);
    //         $myimgName = uniqid() . '.png';

    //         $file = $destinationPath . $myimgName;
    //         file_put_contents($file, $image_base64);
    //         $datapinfo['image'] = $myimgName;
    //     }

    //     if ($request->hasFile('license')) {
    //         $fileName                       = time() . $request->file('license')->getClientOriginalName();
    //         $datapinfo['vehicledocstatus']  = $fileName;
    //         $request->file('license')->move(public_path('uploads/license/'), $fileName);
    //     } else if (isset($request->license)) {
    //         $base64String     = $request->license;
    //         $imageData        = base64_decode($base64String);
    //         $filename         = uniqid() . '.png';
    //         $destinationPath  = "uploads/license/";
    //         file_put_contents($destinationPath . $filename, $imageData);
    //         $datapinfo['vehicledocstatus'] = $filename;
    //     } else {
    //         $datapinfo['vehicledocstatus'] = NULL;
    //     }
    //     // webcam code for image end

    //     $pwdpinfo = Pwdpinfo::create($datapinfo);
    //     // save PMTScore for new
    //     if ($request->secure()) {
    //         try {
    //             $client     = new Client();
    //             $user_id       = $datapinfo['user_id'];
    //             $pwd        = Pwdpinfo::where('user_id', $user_id)->first();
    //             $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
    //                 'headers' => [
    //                     'Accept' => 'application/json',
    //                     'Content-Type' => 'application/json',
    //                 ],
    //             ]);
    //             $da         = json_decode($response->getBody(), true);
    //             $autho      = $da['token'];
    //             $client1    = new Client();
    //             $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
    //             $headers    =   [
    //                 'Authorization' => 'Bearer ' . $autho,
    //                 'Content-Type' => 'application/json',
    //             ];
    //             $response1 = $client1->post($url, [
    //                 'headers' => $headers,
    //             ]);
    //             $userDataStatusCode = $response1->getStatusCode();
    //             if ($userDataStatusCode == 200) {
    //                 $pmt                        = json_decode($response1->getBody(), true);
    //                 $pmtcode                    = $pmt['pmT_SCALED'];
    //                 $assessmentreport           = Pwdpinfo::find($pwd->id);
    //                 $assessmentreport->pmtscore = $pmtcode;
    //                 $assessmentreport->update();
    //             }
    //         } catch (ClientException $e) {
    //             $response = $e->getResponse();
    //             $statusCode = $response->getStatusCode();
    //         }
    //     }

    //     $uniname[]      = json_decode($request->uniname);
    //     $degreename[]   = json_decode($request->degreename);
    //     $majorsub[]     = json_decode($request->majorsub);
    //     $grade[]        = json_decode($request->grade);
    //     $passingyear[]  = json_decode($request->passingyear);

    //     $dataedu = request()->validate([

    //         'pwdpedus.*.uniname' => '',
    //         'pwdpedus.*.degreename' => '',
    //         'pwdpedus.*.majorsub' => '',
    //         'pwdpedus.*.grade' => '',
    //         'pwdpedus.*.passingyear' => '',

    //     ]);



    //     if (count(json_decode($request->uniname)) > 0) {

    //         foreach (json_decode($request->uniname) as $pwdpedu => $v) {

    //             $dataedu = array(

    //                 'pwdpinfos_id'  => $pwdpinfo->id,

    //                 'uniname'       => json_decode($request->uniname)[$pwdpedu],

    //                 'degreename'    => json_decode($request->degreename)[$pwdpedu],

    //                 'majorsub'      => json_decode($request->majorsub)[$pwdpedu],

    //                 'grade'         => json_decode($request->grade)[$pwdpedu],

    //                 'passingyear'   => json_decode($request->passingyear)[$pwdpedu]

    //             );


    //             $d = array();

    //             array_push($d, $dataedu);

    //             $dataedu['pwdpinfos_id'] = $pwdpinfo->id;

    //             Pwdpedu::Insert($d);
    //         }
    //     }

    //     $datajob = request()->validate([

    //         'pwdpjobs.*.companyname' => '',
    //         'pwdpjobs.*.jobtype' => '',
    //         'pwdpjobs.*.designation' => '',
    //         'pwdpjobs.*.jobfrom' => '',
    //         'pwdpjobs.*.jobto' => '',


    //     ]);


    //     if (count(json_decode($request->companyname)) > 0) {

    //         foreach (json_decode($request->companyname) as $pwdpjob => $v) {

    //             $datajob = array(

    //                 'pwdpinfos_id' => $pwdpinfo->id,

    //                 'companyname' => json_decode($request->companyname)[$pwdpjob],

    //                 'jobtype' => json_decode($request->jobtype)[$pwdpjob],

    //                 'designation' => json_decode($request->designation)[$pwdpjob],

    //                 'jobfrom' => json_decode($request->jobfrom)[$pwdpjob],

    //                 'jobto' => json_decode($request->jobto)[$pwdpjob],

    //             );


    //             $d = array();

    //             array_push($d, $datajob);

    //             $datajob['pwdpinfos_id'] = $pwdpinfo->id;

    //             Pwdpjob::Insert($d);
    //         }
    //     }

    //     $datajob2 = request()->validate([

    //         'experience' => '',
    //         'achivements' => '',
    //         'suitablejob' => '',

    //     ]);
    //     $datajob2['pwdpinfos_id'] = $pwdpinfo->id;

    //     $pwdpjob2s = Pwdpjob2::create($datajob2);

    //     $vdatafiles = request()->validate([

    //         'imagecnicf' => '',
    //         'imagecnicb' => '',
    //         'degreefile' => '',
    //         'certifile' => '',
    //         'expfile' => '',
    //     ]);

    //     // webcam cnic front
    //     if ($request->hasFile('imagecnicf')) {
    //         $fileName = time() . $request->file('imagecnicf')->getClientOriginalName();
    //         $vdatafiles['imagecnicf'] = $fileName;
    //         $request->file('imagecnicf')->move(public_path('/uploadfiles/cnic/'), $fileName);
    //     } elseif (request()->imagecnicf != '') {
    //         $myimg1 = $request->imagecnicf;

    //         $destinationPath1 = "uploadfiles/cnic/";

    //         $web_capture_part1 = explode(";base64,", $myimg1);
    //         $image_type_aux1 = explode("image/", $web_capture_part1[0]);
    //         $image_type1 = $image_type_aux1[1];

    //         $image_base641 = base64_decode($web_capture_part1[1]);
    //         $myimgName1 = uniqid() . '.png';

    //         $file1 = $destinationPath1 . $myimgName1;
    //         file_put_contents($file1, $image_base641);
    //         $vdatafiles['imagecnicf'] = $myimgName1;
    //     }
    //     //forcnic back start---------------------------------
    //     if ($request->hasFile('imagecnicb')) {
    //         $fileName = time() . $request->file('imagecnicb')->getClientOriginalName();
    //         $vdatafiles['imagecnicb'] = $fileName;
    //         $request->file('imagecnicb')->move(public_path('/uploadfiles/cnic/'), $fileName);
    //     } elseif (request()->imagecnicb != '') {
    //         $myimg2 = $request->imagecnicb;

    //         $destinationPath2 = "uploadfiles/cnic/";

    //         $web_capture_part2 = explode(";base64,", $myimg2);
    //         $image_type_aux2 = explode("image/", $web_capture_part2[0]);
    //         $image_type2 = $image_type_aux2[1];

    //         $image_base642 = base64_decode($web_capture_part2[1]);
    //         $myimgName2 = uniqid() . '.png';

    //         $file2 = $destinationPath2 . $myimgName2;
    //         file_put_contents($file2, $image_base642);
    //         $vdatafiles['imagecnicb'] = $myimgName2;
    //     }

    //     if ($request->hasFile('certifile')) {
    //         $fileName = time() . $request->file('certifile')->getClientOriginalName();
    //         $vdatafiles['certifile'] = $fileName;
    //         $request->file('certifile')->move(public_path('/uploadfiles/bform/'), $fileName);
    //     } elseif (request()->certifile != '') {
    //         $myimg3 = $request->certifile;

    //         $destinationPath3 = "uploadfiles/bform/";

    //         $web_capture_part3 = explode(";base64,", $myimg3);
    //         $image_type_aux3 = explode("image/", $web_capture_part3[0]);
    //         $image_type3 = $image_type_aux3[1];

    //         $image_base643 = base64_decode($web_capture_part3[1]);
    //         $myimgName3 = uniqid() . '.png';

    //         $file3 = $destinationPath3 . $myimgName3;
    //         file_put_contents($file3, $image_base643);
    //         $vdatafiles['certifile'] = $myimgName3;
    //     }

    //     if ($request->hasFile('degreefile')) {
    //         $fileName = time() . $request->file('degreefile')->getClientOriginalName();
    //         $vdatafiles['degreefile'] = $fileName;
    //         $request->file('degreefile')->move(public_path('/uploadfiles/education/'), $fileName);
    //     }

    //     if ($request->hasFile('expfile')) {
    //         $fileName = time() . $request->file('expfile')->getClientOriginalName();
    //         $vdatafiles['expfile'] = $fileName;
    //         $request->file('expfile')->move(public_path('/uploadfiles/experience/'), $fileName);
    //     }

    //     $vdatafiles['pwdpinfos_id'] = $pwdpinfo->id;
    //     Pwdpfile::insert($vdatafiles);

    //     $user = auth()->user()->id;

    //     $exists = DraftUser::where('user_id', $user)->count();
    //     if ($exists >= 1) {
    //         $exists = DraftUser::where('user_id', $user)->first();
    //         $drafuser = DraftUser::find($exists->id);
    //         $drafuser->delete();
    //     }
    //     if (auth()->user()->hasrole('serviceprovider')) {
    //         return redirect('/serviceprovider/pwdpinfoslist');
    //     } else {
    //         return redirect('/appointment/create');
    //     }
    // }




    public function store(Request $request)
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
            'vehicle_id' => '',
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
            'cnicIssuanceDate' => 'required|date',
        ]);

        $pwdpinfo = new Pwdpinfo();
        if (auth()->user()->hasrole('serviceprovider')) {
            $datapinfo['user_id'] = $request->users_id;
        } else {
            $user = auth()->user();
            $datapinfo['user_id'] = $user->id;
        }

        if ($request->hasFile('image')) {
            $fileName = time() . $request->file('image')->getClientOriginalName();
            $datapinfo['image'] = $fileName;
            $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
        } else {
            $myimg = $request->image;
            $destinationPath = "Uploads/profileimg/";
            $web_capture_part = explode(";base64,", $myimg);
            $image_type_aux = explode("image/", $web_capture_part[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($web_capture_part[1]);
            $myimgName = uniqid() . '.png';
            $file = $destinationPath . $myimgName;
            file_put_contents($file, $image_base64);
            $datapinfo['image'] = $myimgName;
        }

        if ($request->hasFile('license')) {
            $fileName = time() . $request->file('license')->getClientOriginalName();
            $datapinfo['vehicledocstatus'] = $fileName;
            $request->file('license')->move(public_path('uploads/license/'), $fileName);
        } else if (isset($request->license)) {
            $base64String = $request->license;
            $imageData = base64_decode($base64String);
            $filename = uniqid() . '.png';
            $destinationPath = "Uploads/license/";
            file_put_contents($destinationPath . $filename, $imageData);
            $datapinfo['vehicledocstatus'] = $filename;
        } else {
            $datapinfo['vehicledocstatus'] = NULL;
        }

        $pwdpinfo = Pwdpinfo::create($datapinfo);

        // New registration: always fetch PMT (BISP_NDEP_MOCK=true → dummy, no live API)
        try {
            app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfo);
        } catch (\Throwable $e) {
            \Log::error('PMT check failed on registration: ' . $e->getMessage());
        }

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

        $user = auth()->user()->id;
        $exists = DraftUser::where('user_id', $user)->count();
        if ($exists >= 1) {
            $exists = DraftUser::where('user_id', $user)->first();
            $drafuser = DraftUser::find($exists->id);
            $drafuser->delete();
        }

        if (auth()->user()->hasrole('serviceprovider')) {
            return redirect('/serviceprovider/pwdpinfoslist');
        } else {
            return redirect('/appointment/create');
        }
    }


    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     $datapinfo = request()->validate([
    //         'cnic' => 'required',
    //         'firstname' => 'required',
    //         'lastname' => '',
    //         'relationship' => 'required',
    //         'father_spouse_name' => 'required',
    //         'gender' => 'required',
    //         'agegroup' => 'required',
    //         'dob' => 'required',
    //         'qualification' => 'required',
    //         'maritalstatus' => 'required',
    //         'depfamily' => 'required',
    //         'religion' => 'required',
    //         'typeofd' => 'required',
    //         'causeofd' => 'required',
    //         'vehicle' => 'required',
    //         'vehicle_id' => '',
    //         'paddress' => 'required',
    //         'ppaddress' => 'required',
    //         'nationality' => 'required',
    //         'district' => 'required',
    //         'province' => 'required',
    //         'tehsil' => 'required',
    //         'phone' => 'required',
    //         'regdate' => 'required',
    //         'disabilitycnic' => '',
    //         'aboutcnic' => '',
    //         'cnicIssuanceDate' => 'required|date', // Compulsory CNIC issuance date
    //     ]);

    //     $pwdpinfo = new Pwdpinfo();
    //     if (auth()->user()->hasrole('serviceprovider')) {
    //         $datapinfo['user_id'] = $request->users_id;
    //     } else {
    //         $user = auth()->user();
    //         $datapinfo['user_id'] = $user->id;
    //     }

    //     if ($request->hasFile('image')) {
    //         $fileName = time() . $request->file('image')->getClientOriginalName();
    //         $datapinfo['image'] = $fileName;
    //         $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
    //     } else {
    //         $myimg = $request->image;

    //         $destinationPath = "Uploads/profileimg/";

    //         $web_capture_part = explode(";base64,", $myimg);
    //         $image_type_aux = explode("image/", $web_capture_part[0]);
    //         $image_type = $image_type_aux[1];

    //         $image_base64 = base64_decode($web_capture_part[1]);
    //         $myimgName = uniqid() . '.png';

    //         $file = $destinationPath . $myimgName;
    //         file_put_contents($file, $image_base64);
    //         $datapinfo['image'] = $myimgName;
    //     }

    //     if ($request->hasFile('license')) {
    //         $fileName                       = time() . $request->file('license')->getClientOriginalName();
    //         $datapinfo['vehicledocstatus']  = $fileName;
    //         $request->file('license')->move(public_path('uploads/license/'), $fileName);
    //     } else if (isset($request->license)) {
    //         $base64String     = $request->license;
    //         $imageData        = base64_decode($base64String);
    //         $filename         = uniqid() . '.png';
    //         $destinationPath  = "Uploads/license/";
    //         file_put_contents($destinationPath . $filename, $imageData);
    //         $datapinfo['vehicledocstatus'] = $filename;
    //     } else {
    //         $datapinfo['vehicledocstatus'] = NULL;
    //     }

    //     $pwdpinfo = Pwdpinfo::create($datapinfo);

    //     if ($request->secure()) {
    //         try {
    //             $client     = new Client();
    //             $user_id    = $datapinfo['user_id'];
    //             $pwd        = Pwdpinfo::where('user_id', $user_id)->first();
    //             $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
    //                 'headers' => [
    //                     'Accept' => 'application/json',
    //                     'Content-Type' => 'application/json',
    //                 ],
    //             ]);
    //             $da         = json_decode($response->getBody(), true);
    //             $autho      = $da['token'];
    //             $client1    = new Client();
    //             $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
    //             $headers    =   [
    //                 'Authorization' => 'Bearer ' . $autho,
    //                 'Content-Type' => 'application/json',
    //             ];
    //             $response1 = $client1->post($url, [
    //                 'headers' => $headers,
    //             ]);
    //             $userDataStatusCode = $response1->getStatusCode();
    //             if ($userDataStatusCode == 200) {
    //                 $pmt                        = json_decode($response1->getBody(), true);
    //                 $pmtcode                    = $pmt['pmT_SCALED'];
    //                 $assessmentreport           = Pwdpinfo::find($pwd->id);
    //                 $assessmentreport->pmtscore = $pmtcode;
    //                 $assessmentreport->update();
    //             }
    //         } catch (ClientException $e) {
    //             $response = $e->getResponse();
    //             $statusCode = $response->getStatusCode();
    //         }
    //     }

    //     $uniname[]      = json_decode($request->uniname);
    //     $degreename[]   = json_decode($request->degreename);
    //     $majorsub[]     = json_decode($request->majorsub);
    //     $grade[]        = json_decode($request->grade);
    //     $passingyear[]  = json_decode($request->passingyear);

    //     $dataedu = request()->validate([
    //         'pwdpedus.*.uniname' => '',
    //         'pwdpedus.*.degreename' => '',
    //         'pwdpedus.*.majorsub' => '',
    //         'pwdpedus.*.grade' => '',
    //         'pwdpedus.*.passingyear' => '',
    //     ]);

    //     if (count(json_decode($request->uniname)) > 0) {
    //         foreach (json_decode($request->uniname) as $pwdpedu => $v) {
    //             $dataedu = array(
    //                 'pwdpinfos_id'  => $pwdpinfo->id,
    //                 'uniname'       => json_decode($request->uniname)[$pwdpedu],
    //                 'degreename'    => json_decode($request->degreename)[$pwdpedu],
    //                 'majorsub'      => json_decode($request->majorsub)[$pwdpedu],
    //                 'grade'         => json_decode($request->grade)[$pwdpedu],
    //                 'passingyear'   => json_decode($request->passingyear)[$pwdpedu]
    //             );

    //             $d = array();
    //             array_push($d, $dataedu);
    //             $dataedu['pwdpinfos_id'] = $pwdpinfo->id;
    //             Pwdpedu::Insert($d);
    //         }
    //     }

    //     $datajob = request()->validate([
    //         'pwdpjobs.*.companyname' => '',
    //         'pwdpjobs.*.jobtype' => '',
    //         'pwdpjobs.*.designation' => '',
    //         'pwdpjobs.*.jobfrom' => '',
    //         'pwdpjobs.*.jobto' => '',
    //     ]);

    //     if (count(json_decode($request->companyname)) > 0) {
    //         foreach (json_decode($request->companyname) as $pwdpjob => $v) {
    //             $datajob = array(
    //                 'pwdpinfos_id' => $pwdpinfo->id,
    //                 'companyname' => json_decode($request->companyname)[$pwdpjob],
    //                 'jobtype' => json_decode($request->jobtype)[$pwdpjob],
    //                 'designation' => json_decode($request->designation)[$pwdpjob],
    //                 'jobfrom' => json_decode($request->jobfrom)[$pwdpjob],
    //                 'jobto' => json_decode($request->jobto)[$pwdpjob],
    //             );

    //             $d = array();
    //             array_push($d, $datajob);
    //             $datajob['pwdpinfos_id'] = $pwdpinfo->id;
    //             Pwdpjob::Insert($d);
    //         }
    //     }

    //     $datajob2 = request()->validate([
    //         'experience' => '',
    //         'achivements' => '',
    //         'suitablejob' => '',
    //     ]);
    //     $datajob2['pwdpinfos_id'] = $pwdpinfo->id;
    //     $pwdpjob2s = Pwdpjob2::create($datajob2);

    //     $vdatafiles = request()->validate([
    //         'imagecnicf' => '',
    //         'imagecnicb' => '',
    //         'degreefile' => '',
    //         'certifile' => '',
    //         'expfile' => '',
    //     ]);

    //     if ($request->hasFile('imagecnicf')) {
    //         $fileName = time() . $request->file('imagecnicf')->getClientOriginalName();
    //         $vdatafiles['imagecnicf'] = $fileName;
    //         $request->file('imagecnicf')->move(public_path('/uploadfiles/cnic/'), $fileName);
    //     } elseif (request()->imagecnicf != '') {
    //         $myimg1 = $request->imagecnicf;
    //         $destinationPath1 = "uploadfiles/cnic/";
    //         $web_capture_part1 = explode(";base64,", $myimg1);
    //         $image_type_aux1 = explode("image/", $web_capture_part1[0]);
    //         $image_type1 = $image_type_aux1[1];
    //         $image_base641 = base64_decode($web_capture_part1[1]);
    //         $myimgName1 = uniqid() . '.png';
    //         $file1 = $destinationPath1 . $myimgName1;
    //         file_put_contents($file1, $image_base641);
    //         $vdatafiles['imagecnicf'] = $myimgName1;
    //     }

    //     if ($request->hasFile('imagecnicb')) {
    //         $fileName = time() . $request->file('imagecnicb')->getClientOriginalName();
    //         $vdatafiles['imagecnicb'] = $fileName;
    //         $request->file('imagecnicb')->move(public_path('/uploadfiles/cnic/'), $fileName);
    //     } elseif (request()->imagecnicb != '') {
    //         $myimg2 = $request->imagecnicb;
    //         $destinationPath2 = "uploadfiles/cnic/";
    //         $web_capture_part2 = explode(";base64,", $myimg2);
    //         $image_type_aux2 = explode("image/", $web_capture_part2[0]);
    //         $image_type2 = $image_type_aux2[1];
    //         $image_base642 = base64_decode($web_capture_part2[1]);
    //         $myimgName2 = uniqid() . '.png';
    //         $file2 = $destinationPath2 . $myimgName2;
    //         file_put_contents($file2, $image_base642);
    //         $vdatafiles['imagecnicb'] = $myimgName2;
    //     }

    //     if ($request->hasFile('certifile')) {
    //         $fileName = time() . $request->file('certifile')->getClientOriginalName();
    //         $vdatafiles['certifile'] = $fileName;
    //         $request->file('certifile')->move(public_path('/uploadfiles/bform/'), $fileName);
    //     } elseif (request()->certifile != '') {
    //         $myimg3 = $request->certifile;
    //         $destinationPath3 = "uploadfiles/bform/";
    //         $web_capture_part3 = explode(";base64,", $myimg3);
    //         $image_type_aux3 = explode("image/", $web_capture_part3[0]);
    //         $image_type3 = $image_type_aux3[1];
    //         $image_base643 = base64_decode($web_capture_part3[1]);
    //         $myimgName3 = uniqid() . '.png';
    //         $file3 = $destinationPath3 . $myimgName3;
    //         file_put_contents($file3, $image_base643);
    //         $vdatafiles['certifile'] = $myimgName3;
    //     }

    //     if ($request->hasFile('degreefile')) {
    //         $fileName = time() . $request->file('degreefile')->getClientOriginalName();
    //         $vdatafiles['degreefile'] = $fileName;
    //         $request->file('degreefile')->move(public_path('/uploadfiles/education/'), $fileName);
    //     }

    //     if ($request->hasFile('expfile')) {
    //         $fileName = time() . $request->file('expfile')->getClientOriginalName();
    //         $vdatafiles['expfile'] = $fileName;
    //         $request->file('expfile')->move(public_path('/uploadfiles/experience/'), $fileName);
    //     }

    //     $vdatafiles['pwdpinfos_id'] = $pwdpinfo->id;
    //     Pwdpfile::insert($vdatafiles);

    //     $user = auth()->user()->id;
    //     $exists = DraftUser::where('user_id', $user)->count();
    //     if ($exists >= 1) {
    //         $exists = DraftUser::where('user_id', $user)->first();
    //         $drafuser = DraftUser::find($exists->id);
    //         $drafuser->delete();
    //     }

    //     if (auth()->user()->hasrole('serviceprovider')) {
    //         return redirect('/serviceprovider/pwdpinfoslist');
    //     } else {
    //         return redirect('/appointment/create');
    //     }
    // }


    public function show($id)
    {
        $pcrdpno = Pcrdpno::where('pwdpinfos_id', $id)->get();
        if ($pcrdpno == '[]') {
            $pcrdpno = Assessmentreport::where('pwdpinfos_id', $id)->get();

            if ($pcrdpno == '[]') {

                $pcrdpno = '';
            } else {
                $pcrdpno = $pcrdpno[0]->regnum;
            }
        } else {
            $pcrdpno = $pcrdpno[0]->pcrdpno;
        }

        $pwdpinfos          = Pwdpinfo::where('id', $id)->get();
        $degrees            = Degreename::select('id', 'name')->get();
        $uninames           = Uniname::select('id', 'name')->get();
        $majorsubs          = Majorsub::select('id', 'name')->get();
        $grades             = Grade::select('id', 'name')->get();
        $districtofds       = Districtofd::select('id', 'name')->get();
        $causeofds          = Causeofd::select('id', 'name')->get();
        $pwdpedus           = Pwdpedu::where('pwdpinfos_id', $id)->get();
        $pwdpjobs           = Pwdpjob::where('pwdpinfos_id', $id)->get();
        $pwdpjob2s          = Pwdpjob2::where('pwdpinfos_id', $id)->get();
        $docformCheck   = Docform::where('pwdpinfos_id', $id)->count();
        return view('/dpregformviews.showregform', compact('docformCheck', 'pwdpinfos', 'causeofds', 'districtofds', 'pwdpjob2s', 'pcrdpno', 'pwdpedus', 'degrees', 'uninames', 'majorsubs', 'grades'));
    }

    public function show1($id)
    {
        $pwdpinfos    = Pwdpinfo::where('id', $id)->get();
        $degrees      = Degreename::select('id', 'name')->get();
        $uninames     = Uniname::select('id', 'name')->get();
        $majorsubs    = Majorsub::select('id', 'name')->get();
        $grades       = Grade::select('id', 'name')->get();
        $districtofds = Districtofd::select('id', 'name')->get();
        $causeofds    = Causeofd::select('id', 'name')->get();
        $typeofds     = Mso_type::select('id', 'name')->get();

        $pwdpedus     = Pwdpedu::select('degreename', 'uniname', 'majorsub', 'grade', 'passingyear')
            ->where('pwdpinfos_id', $id)
            ->get();

        $pwdpjobs     = Pwdpjob::select('companyname', 'jobtype', 'designation', 'jobfrom', 'jobto')
            ->where('pwdpinfos_id', $id)
            ->get();
        $pwdpjob2s    = Pwdpjob2::select('experience', 'achivements', 'suitablejob')
            ->where('pwdpinfos_id', $id)
            ->get();
        $pwdpfiles    = Pwdpfile::where('pwdpinfos_id', $id)->get();
        $pcrdpno      = Pcrdpno::where('pwdpinfos_id', $id)->get();
        if ($pcrdpno == '[]') {
            $pcrdpno = Assessmentreport::where('pwdpinfos_id', $id)->get();

            if ($pcrdpno == '[]') {

                $pcrdpno = '';
            } else {
                $pcrdpno = $pcrdpno[0]->regnum;
            }
        } else {
            $pcrdpno = $pcrdpno[0]->pcrdpno;
        }

        return view('/dpregformviews.Manualshow', compact('pwdpinfos', 'causeofds', 'districtofds', 'pwdpjob2s', 'pwdpedus', 'degrees', 'pcrdpno', 'uninames', 'majorsubs', 'grades'));
    }

    public function edit($id)

    {
        $grades = Grade::select('id', 'name')->get();
        $majorsubs = Majorsub::select('id', 'name')->get();
        $degreenames = Degreename::select('id', 'name')->get();
        $uninames = Uniname::select('id', 'name')->get();

        $pwdpinfo = Pwdpinfo::find($id);
        $pwdpedus = Pwdpedu::where('pwdpinfos_id', '=', $id)->get();
        $pwdpjobs = Pwdpjob::where('pwdpinfos_id', '=', $id)->get();
        $pwdpjob2s = Pwdpjob2::where('pwdpinfos_id', '=', $id)->get();
        $pwdpfiles = Pwdpfile::where('pwdpinfos_id', '=', $id)->get();

        return view('/dpregformviews.editregform', compact('pwdpinfo', 'pwdpedus', 'pwdpjobs', 'pwdpjob2s', 'pwdpfiles', 'grades', 'majorsubs', 'degreenames', 'uninames'));
    }

    public function update(Request $request, $id)
    {
        // Validate the incoming request
        $data = request()->validate([
            'image' => 'file|mimes:jpg,jpeg,bmp,png',
            'cnic' => 'required',
            'firstname' => 'required',
            'lastname' => '',
            'relationship' => 'required',
            'father_spouse_name' => 'required',
            'gender' => 'required',
            'cnic' => 'required',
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
            'phone' => 'required',
            'regdate' => 'required',
        ]);

        $pwdpinfo = Pwdpinfo::find($id);
        $changedFields = [];
        $changedFiles = [];
        $source = 'MSO';

        // Compare each field to track changes
        foreach ($data as $fieldName => $fieldValue) {
            if ($pwdpinfo->{$fieldName} != $fieldValue) {
                $changedFields[] = [
                    'pwdpinfo_id' => $id,
                    'field_name' => $fieldName,
                    'field_newvalue' => $fieldValue,
                    'approval' => 1,
                    'source' => $source,
                    'updated_at' => now(),
                ];
            }
        }

        // Get existing image record
        $existingImage = DB::table('pwdpinfos')->where('id', $id)->first();

        // Process the image if uploaded
        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->file('image')->extension();
            $data['image'] = $fileName;
            $request->file('image')->move(public_path('/uploads/profileimg/'), $fileName);

            if ($existingImage && $existingImage->image !== $fileName) {
                $changedFiles[] = [
                    'pwdpinfo_id' => $id,
                    'field_name' => 'image',
                    'field_newvalue' => $fileName,
                    'cnicf_attach' => $fileName,
                    'approval' => 1,
                    'source' => $source,
                    'updated_at' => now(),
                ];
            }
        }

        // Update basic info
        $oldCnic = (string) $pwdpinfo->cnic;
        $pwdpinfo->update($data);
        if (isset($data['cnic']) && (string) $data['cnic'] !== $oldCnic) {
            app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfo, (string) $data['cnic']);
        }

        // Validate additional files
        $datafilesu = request()->validate([
            'imagecnicf' => 'file|mimes:jpg,jpeg,bmp,png',
            'imagecnicb' => 'file|mimes:jpg,jpeg,bmp,png',
            'degreefile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
            'certifile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
            'expfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
        ]);

        // Process the additional files and handle the file upload logic
        if ($request->hasFile('imagecnicf')) {
            $fileName = time() . $request->file('imagecnicf')->getClientOriginalName();
            $datafilesu['imagecnicf'] = $fileName;
            $request->file('imagecnicf')->move(public_path('/uploadfiles/cnic/'), $fileName);
        }

        if ($request->hasFile('imagecnicb')) {
            $fileName = time() . $request->file('imagecnicb')->getClientOriginalName();
            $datafilesu['imagecnicb'] = $fileName;
            $request->file('imagecnicb')->move(public_path('/uploadfiles/cnic/'), $fileName);
        }

        if ($request->hasFile('degreefile')) {
            $fileName = time() . $request->file('degreefile')->getClientOriginalName();
            $datafilesu['degreefile'] = $fileName;
            $request->file('degreefile')->move(public_path('/uploadfiles/education/'), $fileName);
        }

        if ($request->hasFile('certifile')) {
            $fileName = time() . $request->file('certifile')->getClientOriginalName();
            $datafilesu['certifile'] = $fileName;
            $request->file('certifile')->move(public_path('/uploadfiles/bform/'), $fileName);
        }

        if ($request->hasFile('expfile')) {
            $fileName = time() . $request->file('expfile')->getClientOriginalName();
            $datafilesu['expfile'] = $fileName;
            $request->file('expfile')->move(public_path('/uploadfiles/experience/'), $fileName);
        }

        // Use updateOrInsert to handle cases where no record exists
        Pwdpfile::updateOrInsert(
            ['pwdpinfos_id' => $id], // Condition for where clause
            $datafilesu // Data to update or insert
        );

        // Insert changes into the UpdatedDetail table
        if (!empty($changedFields)) {
            UpdatedDetail::insert($changedFields);
        }

        if (!empty($changedFiles)) {
            UpdatedDetail::insert($changedFiles);
        }

        // Redirect to the show page after successful update
        return redirect()->route('user-registration.show', $pwdpinfo->id);
    }


    public function educationindex()
    {
        $degreenames = Degreename::select('id', 'name')->get();
        $data['degreenames'] = Degreename::get(["name", "id"]);
        return view('dpregformviews.createregform', $data);
    }
    public function getuniname(Request $request)
    {
        $data['uninames'] = Uniname::where("degreename_id", $request->degreename_id)
            ->get(["name", "id"]);
        return response()->json($data);
    }
    public function getmajorsub(Request $request)
    {
        $data['majorsubs'] = Majorsub::where("uniname_id", $request->uniname_id)
            ->get(["name", "id"]);
        return response()->json($data);
    }
    public function getgrade(Request $request)
    {
        $data['majorsubs'] = Grade::where("uniname_id", $request->uniname_id)
            ->get(["name", "id"]);
        return response()->json($data);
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
        } elseif ($request->vehicle == 'public') {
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
        $request->session()->put('experience', $request->experience);
        $request->session()->put('achivements', $request->achivements);
        $request->session()->put('suitablejob', $request->suitablejob);


        return view('/dpregformviews.pwddoc.browse');
    }
    public function session(Request $request)

    {
        // dd($request->all());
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
        } elseif ($request->vehicle == 'public') {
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


        return view('/dpregformviews.pwddoc.pwddoc1');
    }
    public function sessionimg(Request $request)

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
        $request->session()->put('vehicle', $request->vehicle);
        $request->session()->put('vehicle_id', $request->vehicle_id);
        $request->session()->put('license', $base64licenseFile);


        // dd($request->all());

        return view('/dpregformviews.pwddoc.pwddocimg');
    }

    public function sessioncnicf(Request $request)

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
        $request->session()->put('vehicle', $request->vehicle);
        $request->session()->put('vehicle_id', $request->vehicle_id);
        $request->session()->put('license', $base64licenseFile);

        //   Cnic front


        return view('/dpregformviews..pwddoc.pwddoccnicf');
    }



    public function sessioncnicb(Request $request)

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
        //   Cnic front
        $request->session()->put('imagecnicf', $request->imagecnicf);
        $request->session()->put('imagecnicb', $request->imagecnicb);
        $request->session()->put('vehicle', $request->vehicle);
        $request->session()->put('vehicle_id', $request->vehicle_id);
        $request->session()->put('license', $base64licenseFile);


        //   Cnic back
        //   dd($request->all());
        return view('/dpregformviews.pwddoc.pwddoccnicb');
    }




    public function sessionbform(Request $request)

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
        //   Cnic front
        $request->session()->put('imagecnicf', $request->imagecnicf);
        //   Cnic back
        $request->session()->put('imagecnicb', $request->imagecnicb);
        //   B-form
        $request->session()->put('certifile', $request->certifile);
        $request->session()->put('vehicle', $request->vehicle);
        $request->session()->put('vehicle_id', $request->vehicle_id);
        $request->session()->put('license', $base64licenseFile);


        return view('/dpregformviews.pwddoc.pwddocbform');
    }

    public function sessionedu(Request $request)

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
        //   Cnic front
        $request->session()->put('imagecnicf', $request->imagecnicf);
        //   Cnic back
        $request->session()->put('imagecnicb', $request->imagecnicb);
        //   B-form
        $request->session()->put('certifile', $request->certifile);
        //   education file
        $request->session()->put('degreefile', $request->degreefile);
        $request->session()->put('vehicle', $request->vehicle);
        $request->session()->put('vehicle_id', $request->vehicle_id);
        $request->session()->put('license', $base64licenseFile);

        return view('/dpregformviews.pwddoc.pwddocedu');
    }

    public function sessionexp(Request $request)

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
        //   Cnic front
        $request->session()->put('imagecnicf', $request->imagecnicf);
        //   Cnic back
        $request->session()->put('imagecnicb', $request->imagecnicb);
        //   B-form
        $request->session()->put('certifile', $request->certifile);
        //   education file
        $request->session()->put('degreefile', $request->degreefile);
        $request->session()->put('vehicle', $request->vehicle);
        $request->session()->put('vehicle_id', $request->vehicle_id);
        $request->session()->put('license', $base64licenseFile);

        return view('/dpregformviews.pwddoc.pwddocexp');
    }



    public function editcopy($id)
    {

        $pwdpinfo       = Pwdpinfo::find($id);
        $pwdpjob2s      = Pwdpjob2::where('pwdpinfos_id', '=',  $id)->get();

        if (auth()->user()->hasRole('serviceprovider') || auth()->user()->hasRole('campofficer')) {
            $id     = Pwdpinfo::where('id', $id)->first();
            $id     =  $id->user_id;
        } else {
            $id     = Auth::user()->id;
        }
        $pwdpinfo_id = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate from pwdpinfos where user_id = '$id'");
        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $id)->count();

        $regn = DB::table('assessmentreports')
            ->where('pwdpinfos_id', $pwdpinfo_id[0]->id)
            ->get('regn');
        $reg = $regn[0]->regn;
        $idd = $pwdpinfo_id[0]->id;
        try {
            $dist1 = DB::select("SELECT regn from  rassessmentreports where pwdpinfos_id = $idd")[0]->regn;
        } catch (\Exception $exception) {
            $dist1 = '';
        }

        return view(
            '/updateinfo.editformcopy',
            compact(
                'pwdpinfo',
                'pwdpjob2s',
                'pwdpinfo_id',
                'nasheman',
                'reg',
                'dist1'
            )
        );
    }

    public function eduupdate($id)

    {

        $grades = Grade::select('id', 'name')->get();
        $majorsubs = Majorsub::select('id', 'name')->get();
        $degreenames = Degreename::select('id', 'name')->get();
        $uninames = Uniname::select('id', 'name')->get();
        $pwdpedus = Pwdpedu::where('pwdpinfos_id', '=', $id)->get();


        if (auth()->user()->hasRole('serviceprovider')) {
            $id     = Pwdpinfo::where('id', $id)->first();
            $id     =  $id->user_id;
        } else {
            $id     = Auth::user()->id;
        }
        $pwdpinfo_id = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate from pwdpinfos where user_id = '$id'");
        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $id)
            ->count();



        $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
        $reg = $regn[0]->regn;

        $idd = $pwdpinfo_id[0]->id;
        try {
            $dist1 = DB::select("SELECT regn from  rassessmentreports where pwdpinfos_id = $idd")[0]->regn;
            // dd('try is working right now');

        } catch (\Exception $exception) {
            $dist1 = '';
        }
        return view(
            '/updateinfo.educationedit',
            compact(
                'pwdpedus',
                'grades',
                'majorsubs',
                'degreenames',
                'uninames',
                'pwdpinfo_id',
                'nasheman',
                'reg',
                'dist1'
            )
        );
    }
    public function Medicalupdate($id)

    {

        $causeofd           = Cause::select('id', 'name')->get();
        $typeofd            = Type::select('id', 'name')->get();
        $natureofd          = Nature::select('id', 'name')->get();

        $pwdpinfo           = Docform::where('pwdpinfos_id', '=', $id)->get();




        $fitornot           = DB::select("SELECT fittowork from assessmentreports where pwdpinfos_id = $id");

        $pcrdpno            = DB::select("SELECT regnum from assessmentreports where pwdpinfos_id = $id");

        // $id                 = Auth::user()->id;
        if (auth()->user()->hasRole('serviceprovider')) {
            $id     = Pwdpinfo::where('id', $id)->first();
            $id     =  $id->user_id;
        } else {
            $id     = Auth::user()->id;
        }


        $pwdpinfo_id        = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate from pwdpinfos where user_id = '$id'");

        $nasheman           =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $id)
            ->count();



        $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
        $reg = $regn[0]->regn;
        $regdts = DB::select("SELECT regdts.name from regdts");
        $idd = $pwdpinfo_id[0]->id;

        try {
            $dist1 = DB::select("SELECT regn from  rassessmentreports where pwdpinfos_id = $idd")[0]->regn;
        } catch (\Exception $exception) {
            $dist1 = '';
        }

        return view(
            '/updateinfo.medicalupdate',
            compact(
                'pwdpinfo',
                'causeofd',
                'natureofd',
                'typeofd',
                'pwdpinfo_id',
                'nasheman',
                'reg',
                'fitornot',
                'dist1',
                'regdts',
                'pcrdpno'
            )
        );
    }
    public function updateeducation(Request $request, $id)
    {
        $id = $request->id;
        $currentTimestamp = Carbon::now();
        $formattedTimestamp = $currentTimestamp->format('Y-m-d H:i:s');
        if ($request->has('changings')) {
            if ($request->hasFile('certifile')) {
                $fileName = time() . $request->file('certifile')->getClientOriginalName();
                $request->file('certifile')->move(public_path('/uploads/temporary/'), $fileName);
                foreach ($request->changings as $key => $values) {
                    if ($key == "certifile") {
                    } else {

                        $exists = DB::select("SELECT id from updateddetails where pwdpinfo_id = $id and approval is null and field_name = '$key' order by id desc");
                        if ($exists != []) {
                            if (auth()->user()->hasRole('serviceprovider')) {
                                Updateddetail::find($exists[0]->id)->update([
                                    'field_name' => $key,
                                    'pwdpinfo_id' => $id,
                                    'field_newvalue' => $values,
                                    'edu_attach' => $fileName,
                                    'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
                                    'updated_at' => $formattedTimestamp,
                                ]);
                            } else {
                                Updateddetail::find($exists[0]->id)->update([
                                    'field_name' => $key,
                                    'pwdpinfo_id' => $id,
                                    'field_newvalue' => $values,
                                    'edu_attach' => $fileName,
                                    'updated_at' => $formattedTimestamp,
                                ]);
                            }
                        } else {
                            if (auth()->user()->hasRole('serviceprovider')) {
                                Updateddetail::insert(
                                    [
                                        'field_name' => $key,
                                        'pwdpinfo_id' => $id,
                                        'field_newvalue' => $values,
                                        'edu_attach' => $fileName,
                                        'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
                                        'created_at' => $formattedTimestamp,
                                        'updated_at' => $formattedTimestamp,
                                    ]
                                );
                            } else {
                                Updateddetail::insert(
                                    [
                                        'field_name' => $key,
                                        'pwdpinfo_id' => $id,
                                        'field_newvalue' => $values,
                                        'edu_attach' => $fileName,
                                        'created_at' => $formattedTimestamp,
                                        'updated_at' => $formattedTimestamp,
                                    ]
                                );
                            }
                        }
                    }
                }
            }


            if (auth()->user()->hasRole('serviceprovider')) {
                return redirect('/serviceprovider/updatepwdlist')->with('success', 'PWD education info updated successfully');
            } else {
                return redirect('/status')->with('success', 'true');
            }
        } else {
            if (auth()->user()->hasRole('serviceprovider')) {
                return redirect()->back()->with('error', 'Updation request cannot be submitted without making changes in input fields');
            } else {
                return redirect()->back()->with('error', 'Updation request cannot be submitted without making changes in input fields');
            }
        }
    }

    public function updatemedical(Request $request, $id)
    {

        $currentTimestamp = Carbon::now();
        $formattedTimestamp = $currentTimestamp->format('Y-m-d H:i:s');
        if ($request->has('changings')) {
            if ($request->hasFile('med_attach')) {
                $fileName = time() . $request->file('med_attach')->getClientOriginalName();
                $request->file('med_attach')->move(public_path('/uploads/temporary/'), $fileName);
                foreach ($request->changings as $key => $values) {
                    if ($key == "med_attach") {
                    } else {
                        // ye new add hua hai condition k sath
                        $exists = DB::select("SELECT id from updateddetails where pwdpinfo_id = $id and approval is null and field_name = '$key' order by id desc");
                        if ($exists != []) {
                            if (auth()->user()->hasRole('serviceprovider')) {
                                Updateddetail::find($exists[0]->id)->update([
                                    'field_name' => $key,
                                    'pwdpinfo_id' => $id,
                                    'field_newvalue' => $values,
                                    'med_attach' => $fileName,
                                    'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
                                    'updated_at' => $formattedTimestamp,
                                ]);
                            } else {
                                Updateddetail::find($exists[0]->id)->update([
                                    'field_name' => $key,
                                    'pwdpinfo_id' => $id,
                                    'field_newvalue' => $values,
                                    'med_attach' => $fileName,
                                    'updated_at' => $formattedTimestamp,
                                ]);
                            }
                        } else {
                            if (auth()->user()->hasRole('serviceprovider')) {
                                Updateddetail::insert(
                                    [
                                        'field_name' => $key,
                                        'pwdpinfo_id' => $id,
                                        'field_newvalue' => $values,
                                        'med_attach' => $fileName,
                                        'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
                                        'created_at' => $formattedTimestamp,
                                        'updated_at' => $formattedTimestamp,
                                    ]
                                );
                            } else {
                                Updateddetail::insert(
                                    [
                                        'field_name' => $key,
                                        'pwdpinfo_id' => $id,
                                        'field_newvalue' => $values,
                                        'med_attach' => $fileName,
                                        'created_at' => $formattedTimestamp,
                                        'updated_at' => $formattedTimestamp,
                                    ]
                                );
                            }
                        }
                    }
                }
                if (auth()->user()->hasRole('serviceprovider')) {
                    return redirect('/serviceprovider/updatepwdlist')->with('success', 'PWD medical info updated successfully');
                } else {
                    return redirect('/status')->with('success', 'true');
                }
            }
        } else {
            if (auth()->user()->hasRole('serviceprovider')) {
                return redirect()->back()->with('error', 'Updation request cannot be submitted without making changes in input fields');
            } else {
                return redirect()->back()->with('error', 'Updation request cannot be submitted without making changes in input fields');
            }
        }
    }
    public function updateexperience(Request $request, $id)
    {

        $currentTimestamp = Carbon::now();
        $formattedTimestamp = $currentTimestamp->format('Y-m-d H:i:s');
        if ($request->has('changings')) {
            if ($request->hasFile('expfile')) {
                $fileName = time() . $request->file('expfile')->getClientOriginalName();
                $request->file('expfile')->move(public_path('/uploads/temporary/'), $fileName);
                foreach ($request->changings as $key => $values) {
                    if ($key == "expfile") {
                    } else {
                        // ye new add hua hai condition k sath
                        $exists = DB::select("SELECT id from updateddetails where pwdpinfo_id = $id and approval is null and field_name = '$key' order by id desc");
                        if ($exists != []) {
                            if (auth()->user()->hasRole('serviceprovider')) {
                                Updateddetail::find($exists[0]->id)->update([
                                    'field_name' => $key,
                                    'pwdpinfo_id' => $id,
                                    'field_newvalue' => $values,
                                    'med_attach' => $fileName,
                                    'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
                                    'updated_at' => $formattedTimestamp,
                                ]);
                            } else {
                                Updateddetail::find($exists[0]->id)->update([
                                    'field_name' => $key,
                                    'pwdpinfo_id' => $id,
                                    'field_newvalue' => $values,
                                    'med_attach' => $fileName,
                                    'updated_at' => $formattedTimestamp,
                                ]);
                            }
                        } else {
                            if (auth()->user()->hasRole('serviceprovider')) {
                                Updateddetail::insert(
                                    [
                                        'field_name' => $key,
                                        'pwdpinfo_id' => $id,
                                        'field_newvalue' => $values,
                                        'exp_attach' => $fileName,
                                        'source' => 'PWD-web-serviceprovider-' . auth()->user()->id,
                                        'created_at' => $formattedTimestamp,
                                        'updated_at' => $formattedTimestamp,
                                    ]
                                );
                            } else {
                                Updateddetail::insert(
                                    [
                                        'field_name' => $key,
                                        'pwdpinfo_id' => $id,
                                        'field_newvalue' => $values,
                                        'exp_attach' => $fileName,
                                        'created_at' => $formattedTimestamp,
                                        'updated_at' => $formattedTimestamp,
                                    ]
                                );
                            }
                        }
                    }
                }
                if (auth()->user()->hasRole('serviceprovider')) {
                    return redirect('/serviceprovider/updatepwdlist')->with('success', 'PWD experience info updated successfully');
                } else {
                    return redirect('/status')->with('success', 'true');
                }
            }
        } else {
            if (auth()->user()->hasRole('serviceprovider')) {
                return redirect()->back()->with('error', 'Updation request cannot be submitted without making changes in input fields');
            } else {
                return redirect()->back()->with('error', 'Updation request cannot be submitted without making changes in input fields');
            }
        }
    }

    public function expupdate($id)
    {

        $pwdpinfo = Pwdpjob::where('pwdpinfos_id', '=', $id)->get();
        // $id = Auth::user()->id;
        if (auth()->user()->hasRole('serviceprovider')) {
            $id     = Pwdpinfo::where('id', $id)->first();
            $id     =  $id->user_id;
        } else {
            $id     = Auth::user()->id;
        }
        $pwdpinfo_id = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate from pwdpinfos where user_id = '$id'");

        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $id)
            ->count();

        $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
        $reg = $regn[0]->regn;

        $idd = $pwdpinfo_id[0]->id;
        try {
            $dist1 = DB::select("SELECT regn from  rassessmentreports where pwdpinfos_id = $idd")[0]->regn;
        } catch (\Exception $exception) {
            $dist1 = '';
        }
        return view(
            '/updateinfo.experienceedit',
            compact(
                'pwdpinfo',
                'pwdpinfo_id',
                'nasheman',
                'reg',
                'dist1'
            )
        );
    }

    // director pcrdp updateinfo dashboard function start
    public function updatedInfoPwd(Request $request)
    {
        $user_district = auth()->user()->district;
        if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
            $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(CASE when updateddetails.id THEN updateddetails.id END) as totalUpdatePwd,
            COUNT(CASE when updateddetails.approval IS NULL THEN updateddetails.id END) as pending,
            COUNT(CASE when updateddetails.approval = '1' THEN updateddetails.id END) as approved,
            COUNT(CASE when updateddetails.approval = '0' THEN updateddetails.id END) as rejected
            FROM `updateddetails`
            LEFT JOIN pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms on docforms.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN users on users.id = pwdpinfos.user_id
            left JOIN mboards on mboards.id = users.board
            left JOIN bdistricts on bdistricts.id = mboards.bdistrict_id
            where bdistricts.id = '$user_district'
            GROUP by mboards.name, mboards.id, bdistricts.name
            order by mboards.id ");
        } else {
            $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(CASE when updateddetails.id THEN updateddetails.id END) as totalUpdatePwd,
            COUNT(CASE when updateddetails.approval IS NULL THEN updateddetails.id END) as pending,
            COUNT(CASE when updateddetails.approval = '1' THEN updateddetails.id END) as approved,
            COUNT(CASE when updateddetails.approval = '0' THEN updateddetails.id END) as rejected
            FROM `updateddetails`
            LEFT JOIN pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms on docforms.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN users on users.id = pwdpinfos.user_id
            left JOIN mboards on mboards.id = users.board
            left JOIN bdistricts on bdistricts.id = mboards.bdistrict_id
            GROUP by mboards.name, mboards.id, bdistricts.name
            order by mboards.id
            ");
        }
        return view('updateinfo.directorUpdateInfo', compact('totaldabs'));
    }
    public function totalUpdatedInfoPwd(Request $request)
    {
        if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
            $user_district = auth()->user()->district;

            if ($request->updatePwd == 'total') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->get();
            } else if ($request->updatePwd == 'pending') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->whereNull('updateddetails.approval')
                    ->get();
            } else if ($request->updatePwd == 'rejected') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->where('updateddetails.approval', '=', '0')
                    ->get();
            } else if ($request->updatePwd == 'approved') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->where('updateddetails.approval', '=', '1')
                    ->get();
            }
        } else {
            if ($request->updatePwd == 'total') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->get();
            } else if ($request->updatePwd == 'pending') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->whereNull('updateddetails.approval')
                    ->get();
            } else if ($request->updatePwd == 'rejected') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('updateddetails.approval', '=', '0')
                    ->get();
            } else if ($request->updatePwd == 'approved') {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('updateddetails.approval', '=', '1')
                    ->get();
            }
        }
        $jsonDecodepwdpinfos = json_decode($pwdpinfos);
        return view('updateinfo.pwdUpdateInfo', compact('jsonDecodepwdpinfos'));
    }
    public function boardUpdatedInfoPwd($id, Request $request)
    {
        if ($request->updatePwd == "boardtotal") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id as pwdpinfos_id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->where('mboards.id', '=', $id)
                ->get();
        } else if ($request->updatePwd == "boardpending") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id as pwdpinfos_id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->whereNull('updateddetails.approval')
                ->where('mboards.id', '=', $id)
                ->get();
        } else if ($request->updatePwd == "boardreject") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id as pwdpinfos_id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->where('updateddetails.approval', '=', '0')
                ->where('mboards.id', '=', $id)
                ->get();
        } else if ($request->updatePwd == "boardapproved") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id as pwdpinfos_id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->where('updateddetails.approval', '=', '1')
                ->where('mboards.id', '=', $id)
                ->get();
        }
        $updatepwd = $request->updatePwd;

        return view(
            'updateinfo.pwdUpdateInfoBoard',
            compact(
                'pwdpinfos',
            )
        )
            ->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function searchUpdatedInfoPwd(Request $request)
    {
        $search = $request->q;
        if (auth()->user()->hasRole('DD')) {
            $user_district = auth()->user()->district;
            if ($request->updatePwd == "total") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            } else if ($request->updatePwd == "pending") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->whereNull('updateddetails.approval')
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            } else if ($request->updatePwd == "rejected") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->where('updateddetails.approval', '=', '0')
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            } else if ($request->updatePwd == "approved") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('bdistricts.id', '=', $user_district)
                    ->where('updateddetails.approval', '=', '1')
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            }
        } else {
            if ($request->updatePwd == "total") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            } else if ($request->updatePwd == "pending") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->whereNull('updateddetails.approval')
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            } else if ($request->updatePwd == "rejected") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('updateddetails.approval', '=', '0')
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            } else if ($request->updatePwd == "approved") {
                $pwdpinfos = DB::table('updateddetails')
                    ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                    ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                    ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                    ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                    ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                    ->where('updateddetails.approval', '=', '1')
                    ->where(
                        function ($query) use ($search) {
                            return $query
                                ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                                ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                                ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                        }
                    )
                    ->paginate(10)->appends(request()->query());
            }
        }
        $updatepwd = $request->updatePwd;

        return view(
            'updateinfo.pwdUpdateInfo',
            compact('pwdpinfos')
        )
            ->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function searchboardUpdatedInfoPwd($id, Request $request)
    {
        $search = $request->q;
        if ($request->updatePwd == "boardtotal") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->where('mboards.id', '=', $id)
                ->where(
                    function ($query) use ($search) {
                        return $query
                            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                    }
                )
                ->paginate(10)->appends(request()->query());
        } else if ($request->updatePwd == "boardpending") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->whereNull('updateddetails.approval')
                ->where('mboards.id', '=', $id)
                ->where(
                    function ($query) use ($search) {
                        return $query
                            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                    }
                )
                ->paginate(10)->appends(request()->query());
        } else if ($request->updatePwd == "boardreject") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->where('updateddetails.approval', '=', '0')
                ->where('mboards.id', '=', $id)
                ->where(
                    function ($query) use ($search) {
                        return $query
                            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                    }
                )
                ->paginate(10)->appends(request()->query());
        } else if ($request->updatePwd == "boardapproved") {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
                ->leftJoin('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
                ->select('pwdpinfos.id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.cmdhqverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'updateddetails.*')
                ->where('updateddetails.approval', '=', '1')
                ->where('mboards.id', '=', $id)
                ->where(
                    function ($query) use ($search) {
                        return $query
                            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")

                            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                    }
                )
                ->paginate(10)->appends(request()->query());
        }
        $updatepwd = $request->updatePwd;

        return view(
            'updateinfo.pwdUpdateInfoBoard',
            compact('pwdpinfos')
        )
            ->with('i', ($request->input('page', 1) - 1) * 10);
    }
















    //Update info tracking start
    public function tracking($id)
    {
        $approval = DB::select("SELECT approval from updateddetails where id = $id")[0]->approval;
        // dd($approval);
        return view('updateinfo.updateinfotracking', compact('approval'));
    }
    // end

    public function updatecopy(Request $request, $pwd)
    {
        $id = $request->id;
        $currentTimestamp = Carbon::now();
        $formattedTimestamp = $currentTimestamp->format('Y-m-d H:i:s');
        // dd($request->all());
        if ($request->has('changings')) {
            $fileName = null;
            $file = null;
            $Name = null;
            $bcertificate = null;
            if ($request->hasFile('imagecnicf')) {
                $fileName = time() . '.' . $request->file('imagecnicf')->extension();

                $request->file('imagecnicf')->move(public_path('/uploads/temporary/'), $fileName);
            }
            if ($request->hasFile('CRMS')) {
                $bcertificate = time() . '.' . $request->file('CRMS')->extension();

                $request->file('CRMS')->move(public_path('/uploads/temporary/'), $bcertificate);
            }
            if ($request->hasFile('imagecnicb')) {
                $file = rand() . '.' . $request->file('imagecnicb')->extension();

                $request->file('imagecnicb')->move(public_path('/uploads/temporary/'), $file);
            }
            if ($request->hasFile('Bform')) {
                $Name = rand() . '.' . $request->file('Bform')->extension();

                $request->file('Bform')->move(public_path('/uploads/temporary/'), $Name);
            }
            if ($request->hasFile('image')) {
                $image = rand() . '.' . $request->file('image')->extension();

                $request->file('image')->move(public_path('/uploads/temporary/'), $image);
            }

            $newFirstName = null;
            $newLastName = null;
            $newf = null;
            $newl = null;

            foreach ($request->changings as $key => $val) {
                if($key != 'check1'){

                    $oldpwdpinfos1 = DB::table('pwdpinfos')->select($key)->where('id', $id)->first();
                }

                if ($key == 'check1') {
                } elseif ($key == 'firstname' || $key == 'lastname' || $key == 'dob' || $key == 'father_spouse_name' || $key == 'cnic' || $key == 'gender' || $key == 'paddress') {

                    if(auth()->user()->hasRole('campofficer')){

                        // For firstname and lastname, update and combine to 'name'
                        if ($key == 'firstname') {
                            $newFirstName = $val;
                        }
                        if ($key == 'lastname') {
                            $newLastName = $val;
                        }

                        // Combine first and last name if either has changed
                        if ($newFirstName || $newLastName) {
                            // Retrieve the old record from the database
                            $oldpwdpinfos = DB::table('pwdpinfos')->where('id', $id)->first();
                            $oldRecord = DB::table('hc_accounts')->where('pwdpinfos_id', $id)->first();

                            if ($oldpwdpinfos->firstname != $newFirstName) {
                                $newf = $newFirstName;
                            }

                            if ($oldpwdpinfos->lastname != $newLastName) {
                                $newl = $newLastName;
                            }

                            if ($newFirstName) {
                                DB::table('hc_updates')->updateOrInsert(
                                    ['pwdpinfos_id' => $id],
                                    [
                                        'old_firstname' => $oldpwdpinfos->firstname,
                                        'new_firstname' => $newFirstName,
                                        'updated_at' => now(),
                                    ]
                                );
                            }
                            if ($newLastName) {
                                DB::table('hc_updates')->updateOrInsert(
                                    ['pwdpinfos_id' => $id],
                                    [
                                        'old_lastname' => $oldpwdpinfos->lastname,
                                        'new_lastname' => $newLastName,
                                        'updated_at' => now(),
                                    ]
                                );
                            }
                            // Get the current values if not changed
                            $currentFirstName = $newFirstName ?? explode(' ', $oldRecord->name)[0];
                            $currentLastName = $newLastName ?? explode(' ', $oldRecord->name)[1] ?? '';

                            // Concatenate the first and last name
                            $fullName = trim($currentFirstName . ' ' . $currentLastName);

                            // Update the full name in 'hc_accounts'
                            DB::table('hc_accounts')
                            ->where('pwdpinfos_id', $id)
                            ->update(['name' => $fullName]);
                        }
                        // Update BOP registration
                        DB::table('hcbop_registrations')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->update(['update_bop' => 1]);
                    }

                    // ye new add hua hai
                    $exists = DB::select("SELECT id from updateddetails where pwdpinfo_id = $id and field_name = '$key' and approval is null ORDER BY id desc");

                    if ($exists != []) {
                        Updateddetail::find($exists[0]->id)->update([
                            'pwdpinfo_id' => $pwd,
                            'field_name' => $key,
                            'field_newvalue' => $val,
                            'field_oldvalue' => $oldpwdpinfos1->$key,
                            'cnicf_attach' => $fileName,
                            'cnicb_attach' => $file,
                            'bform_attach' => $Name,
                            'bcertificate' => $bcertificate,
                            'updated_at' => $formattedTimestamp,
                        ]);
                    } else {

                        Updateddetail::insert(

                            [
                                'pwdpinfo_id' => $pwd,
                                'field_name' => $key,
                                'field_newvalue' => $val,
                                'field_oldvalue' => $oldpwdpinfos1->$key,
                                'cnicf_attach' => $fileName,
                                'cnicb_attach' => $file,
                                'bform_attach' => $Name,
                                'bcertificate' => $bcertificate,
                                'created_at' => $formattedTimestamp,
                                'updated_at' => $formattedTimestamp,
                            ]

                        );
                    }
                } else {
                    // Ye b new add hua hai
                    $exists = DB::select("SELECT id from updateddetails where pwdpinfo_id = $id and field_name = '$key' and approval is null ORDER BY id desc");
                    if ($exists != []) {
                        Updateddetail::find($exists[0]->id)->update([
                            'pwdpinfo_id' => $pwd,
                            // 'pwdpinfo_id' => $pwd,
                            'field_oldvalue' => $oldpwdpinfos1->$key,
                            'field_name' => $key,
                            'field_newvalue' => $val,
                            'updated_at' => $formattedTimestamp,
                        ]);
                    } else {
                        Updateddetail::insert(
                            [
                                'pwdpinfo_id' => $pwd,
                                'field_name' => $key,
                                'field_newvalue' => $val,
                                'field_oldvalue' => $oldpwdpinfos1->$key,
                                'created_at' => $formattedTimestamp,
                                'updated_at' => $formattedTimestamp,
                            ]
                        );
                    }
                }
                if ($request->change != '') {
                }
                // for HC
                if (auth()->user()->hasRole('campofficer')) {
                    $oldPhone = DB::table('hc_accounts')
                        ->where('pwdpinfos_id', $id)
                        ->first();

                    if ($oldPhone) {

                        if ($key == 'relationship') {
                            DB::table('hc_updates')
                                ->where('pwdpinfos_id', $id)
                                ->updateOrInsert( // use updateOrInsert to handle both create and update
                                    ['pwdpinfos_id' => $id], // matching condition for update
                                    [
                                        'old_relationship' => $oldPhone->relationship,
                                        'new_relationship' => $val,
                                        'updated_at' => now(),
                                    ]
                                );
                            DB::table('hc_accounts')
                                ->where('pwdpinfos_id', $id)
                                ->update([
                                    'relationship' => $val,
                                ]);
                        }
                        if ($key == 'father_spouse_name') {
                            DB::table('hc_updates')
                                ->where('pwdpinfos_id', $id)
                                ->updateOrInsert(
                                    ['pwdpinfos_id' => $id],
                                    [
                                        'old_father_spouse_name' => $oldPhone->father_spouse_name,
                                        'new_father_spouse_name' => $val,
                                        'updated_at' => now(),
                                    ]
                                );
                            DB::table('hc_accounts')
                                ->where('pwdpinfos_id', $id)
                                ->update([
                                    'father_spouse_name' => $val,
                                ]);
                        }
                        if ($key == 'gender') {
                            DB::table('hc_updates')
                                ->where('pwdpinfos_id', $id)
                                ->updateOrInsert(
                                    ['pwdpinfos_id' => $id],
                                    [
                                        'old_gender' => $oldPhone->gender,
                                        'new_gender' => $val,
                                        'updated_at' => now(),
                                    ]
                                );
                            DB::table('hc_accounts')
                                ->where('pwdpinfos_id', $id)
                                ->update([
                                    'gender' => $val,
                                ]);
                        }
                        if ($key == 'cnic') {
                            DB::table('hc_updates')
                                ->where('pwdpinfos_id', $id)
                                ->updateOrInsert(
                                    ['pwdpinfos_id' => $id],
                                    [
                                        'old_cnic' => $oldPhone->cnic,
                                        'new_cnic' => $val,
                                        'updated_at' => now(),
                                    ]
                                );
                            DB::table('hc_accounts')
                                ->where('pwdpinfos_id', $id)
                                ->update([
                                    'cnic' => $val,
                                ]);
                        }
                        if ($key == 'dob') {
                            DB::table('hc_updates')
                                ->where('pwdpinfos_id', $id)
                                ->updateOrInsert(
                                    ['pwdpinfos_id' => $id],
                                    [
                                        'old_dob' => $oldPhone->dob,
                                        'new_dob' => $val,
                                        'updated_at' => now(),
                                    ]
                                );
                            DB::table('hc_accounts')
                                ->where('pwdpinfos_id', $id)
                                ->update([
                                    'dob' => $val,
                                ]);
                        }
                    }

                    DB::table('hc_updates')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->update(['beneficiary_status' => 'self']);
                    // Update BOP registration
                    DB::table('hcbop_registrations')
                    ->where('pwdpinfos_id', $request->pwdpinfos_id)
                    ->update(['update_bop' => 1]);

                }
            }




            if (auth()->user()->hasRole('campofficer')) {
                return redirect('/campofficer/himmatcard/bvs/hc_accounts_issues')->with('success', 'true');
            }

            // Default redirect for other users
            return redirect('/status')->with('success', 'true');
        } else {

            return redirect()->back()->with('error', 'Updation request cannot be submitted without making changes in input fields');
        }
    }

    // public function basicInformationChanges(Request $request, $pwd)
    // {
    //     $pwdpinfo = Pwdpinfo::find($pwd);
    //     $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$pwd]);
    //     $countReg = DB::table('hcbop_registrations')
    //                         ->where('pwdpinfos_id', $pwd)
    //                         ->count();
    //     if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('serviceprovider') || auth()->user()->hasRole('campofficer')) {
    //         $user_id     = Pwdpinfo::where('id', $pwd)->first();
    //         $user_id     =  $user_id->user_id;
    //     } else {
    //         $user_id     = Auth::user()->id;
    //     }

    //     $pwdpinfo_id = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate from pwdpinfos where user_id = '$user_id'");
    //     $nasheman =  DB::table('pwdpinfos')
    //         ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
    //         ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
    //         ->select('pwdpinfos.*')
    //         ->where('assessmentreports.fittowork', '=', 'yes')
    //         ->where('user_id', '=', $user_id)->count();

    //     $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
    //     $reg = $regn[0]->regn;
    //     $idd = $pwdpinfo_id[0]->id;
    //     try {
    //         $dist1 = DB::select("SELECT regn from  rassessmentreports where pwdpinfos_id = $idd")[0]->regn;
    //         // dd('try is working right now');
    //     } catch (\Exception $exception) {
    //         $dist1 = '';
    //     }
    //     $userData = $request->input();
    //     $Pwdpinfo = Pwdpinfo::find($pwd);
    //     $n = NULL;
    //     $otpcheck = 0;
    //     $phone = 0;
    //     $User = User::find($Pwdpinfo->user_id);
    //     if ($request->hasFile('image')) {
    //         $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
    //         $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');
    //         $userData['image'] = $fileName;
    //         $userC = User::find($user_id);
    //         $userC->appimage  = '0';
    //         $userC->save();
    //         $Pwdpi = Pwdpinfo::find($pwd);
    //         $Pwdpi->image  = $userData['image'];
    //         $Pwdpi->updated_status = '1';
    //         $Pwdpi->save();
    //     }
    //     if ($Pwdpinfo->ppaddress != $request->ppaddress) {
    //         $userC = User::find($user_id);
    //         $userC->apptaddress  = '0';
    //         $userC->save();
    //         $Pwdp = Pwdpinfo::find($pwd);

    //         if (auth()->user()->hasRole('campofficer')) {
    //             $oldAddress = DB::table('hc_accounts')
    //                 ->where('pwdpinfos_id', $pwd)
    //                 ->first();

    //             // Check if an old address exists in the hc_accounts table
    //             if ($oldAddress) {
    //                 // Try to find an existing update for this pwdpinfos_id
    //                 $existingUpdate = DB::table('hc_updates')
    //                     ->where('pwdpinfos_id', $pwd)
    //                     ->first();

    //                 // If there is an existing update, we will update it
    //                 if ($existingUpdate) {
    //                     DB::table('hc_updates')
    //                         ->where('pwdpinfos_id', $pwd)
    //                         ->update([
    //                             'old_address' => $oldAddress->address,
    //                             'new_address' => $userData['ppaddress'],
    //                             'updated_at' => now(),
    //                         ]);
    //                 } else {
    //                     // If there is no existing update, we will create a new record
    //                     DB::table('hc_updates')->insert([
    //                         'pwdpinfos_id' => $pwd, // Add pwdpinfos_id for reference
    //                         'old_address' => $oldAddress->address,
    //                         'new_address' => $userData['ppaddress'],
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ]);
    //                 }
    //                 DB::table('hc_accounts')
    //                 ->where('pwdpinfos_id', $pwd)
    //                 ->update([
    //                     'address' => $userData['ppaddress'],
    //                 ]);
    //                 DB::table('hcbop_registrations')
    //                 ->where('pwdpinfos_id', $pwd)
    //                 ->update([
    //                     'address' => $userData['ppaddress'],
    //                 ]);
    //             }
    //             // Update BOP registration
    //             DB::table('hcbop_registrations')
    //             ->where('pwdpinfos_id', $pwd)
    //             ->update(['update_bop' => 1]);
    //         }


    //         $Pwdp->ppaddress  = $userData['ppaddress'];
    //         $Pwdp->updated_status = '1';
    //         $Pwdp->save();
    //         if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
    //             if($Accounts[0]->bvs_status != '4'){
    //                 HcAccounts::updateOrCreate(
    //                     ['pwdpinfos_id' =>$pwd],
    //                     [
    //                         'address' => $request -> ppaddress,
    //                     ]
    //                 );
    //             }

    //         }
    //     }
    //     if ($userData['phone'] != $Pwdpinfo->phone) {
    //         $securityKey    = config('services.messagepitb.securityKey');
    //         $dataNumber     = $userData['phone'];
    //         $n = rand(10000, 99999);
    //         // saving OTP in User
    //         $User = User::find($Pwdpinfo->user_id);
    //         $User->otp = $n;
    //         $User->save();
    //         $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $n . '  ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں۔';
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
    //         $otpcheck = 1;
    //         $phone = $dataNumber;

    //         if (auth()->user()->hasRole('DD')) {
    //             return view('/DD.editBasicInfoForm', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman',  'reg', 'dist1', 'otpcheck', 'phone'));
    //         } else {
    //             return view('/updateinfo.updateBasicInfo', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman',  'reg', 'dist1', 'otpcheck', 'phone'));
    //         }
    //     }
    //     if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('campofficer')) {
    //         return view('/DD.editBasicInfoForm', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
    //     } else {
    //         return view('/updateinfo.updateBasicInfo', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
    //     }
    // }
    public function basicInformationChanges(Request $request, $pwd)
{
    $pwdpinfo = Pwdpinfo::find($pwd);
    $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$pwd]);
    $countReg = DB::table('hcbop_registrations')
                        ->where('pwdpinfos_id', $pwd)
                        ->count();
    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('serviceprovider') || auth()->user()->hasRole('campofficer')) {
        $user_id = Pwdpinfo::where('id', $pwd)->first();
        $user_id = $user_id->user_id;
    } else {
        $user_id = Auth::user()->id;
    }

    $pwdpinfo_id = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate FROM pwdpinfos WHERE user_id = '$user_id'");
    $nasheman = DB::table('pwdpinfos')
        ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
        ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->select('pwdpinfos.*')
        ->where('assessmentreports.fittowork', '=', 'yes')
        ->where('user_id', '=', $user_id)->count();

    $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
    $reg = $regn[0]->regn;
    $idd = $pwdpinfo_id[0]->id;
    try {
        $dist1 = DB::select("SELECT regn FROM rassessmentreports WHERE pwdpinfos_id = $idd")[0]->regn;
    } catch (\Exception $exception) {
        $dist1 = '';
    }

    $userData = $request->input();
    $Pwdpinfo = Pwdpinfo::find($pwd);
    $n = NULL;
    $otpcheck = 0;
    $phone = 0;
    $User = User::find($Pwdpinfo->user_id);

    if ($request->hasFile('image')) {
        $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->storeAs('uploads/profileimg', $fileName, 'public');
        $userData['image'] = $fileName;
        $userC = User::find($user_id);
        $userC->appimage = '0';
        $userC->save();
        $Pwdpi = Pwdpinfo::find($pwd);
        $Pwdpi->image = $userData['image'];
        $Pwdpi->updated_status = '1';
        $Pwdpi->save();
    }

    if ($Pwdpinfo->ppaddress != $request->ppaddress) {
        $userC = User::find($user_id);
        $userC->apptaddress = '0';
        $userC->save();
        $Pwdp = Pwdpinfo::find($pwd);

        if (auth()->user()->hasRole('campofficer')) {
            $oldAddress = DB::table('hc_accounts')
                ->where('pwdpinfos_id', $pwd)
                ->first();

            if ($oldAddress) {
                $existingUpdate = DB::table('hc_updates')
                    ->where('pwdpinfos_id', $pwd)
                    ->first();

                if ($existingUpdate) {
                    DB::table('hc_updates')
                        ->where('pwdpinfos_id', $pwd)
                        ->update([
                            'old_address' => $oldAddress->address,
                            'new_address' => $userData['ppaddress'],
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('hc_updates')->insert([
                        'pwdpinfos_id' => $pwd,
                        'old_address' => $oldAddress->address,
                        'new_address' => $userData['ppaddress'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                DB::table('hc_accounts')
                    ->where('pwdpinfos_id', $pwd)
                    ->update([
                        'address' => $userData['ppaddress'],
                    ]);
                DB::table('hcbop_registrations')
                    ->where('pwdpinfos_id', $pwd)
                    ->update([
                        'address' => $userData['ppaddress'],
                    ]);
            }
            DB::table('hcbop_registrations')
                ->where('pwdpinfos_id', $pwd)
                ->update(['update_bop' => 1]);
        }

        $Pwdp->ppaddress = $userData['ppaddress'];
        $Pwdp->updated_status = '1';
        $Pwdp->save();
        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
            if ($Accounts[0]->bvs_status != '4') {
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwd],
                    [
                        'address' => $request->ppaddress,
                    ]
                );
            }
        }
    }

    if ($userData['phone'] != $Pwdpinfo->phone) {
        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $userData['phone'];
        $n = rand(10000, 99999);
        // Saving OTP in User
        $User = User::find($Pwdpinfo->user_id);
        $User->otp = $n;
        $User->save();
        $smsText = '<#> آپ کے ذاتی سیل فون نمبر کو اپ ڈیٹ کرنے کے لیے آپ کا OTP یہ ' . $n . '  ہے۔ اپنا OTP دوسرے کے ساتھ شیئر نہ کریں۔';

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

        $otpcheck = 1;
        $phone = $dataNumber;

        if (auth()->user()->hasRole('DD')) {
            return view('/DD.editBasicInfoForm', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
        } else {
            return view('/updateinfo.updateBasicInfo', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
        }
    }

    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('campofficer')) {
        return view('/DD.editBasicInfoForm', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
    } else {
        return view('/updateinfo.updateBasicInfo', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
    }
}

    public function basicInformationUpdate($id)
    {
        $pwdpinfo = Pwdpinfo::find($id);
        if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('serviceprovider') || auth()->user()->hasRole('campofficer')) {
            $user_id     = Pwdpinfo::where('id', $id)->first();
            $user_id     =  $user_id->user_id;
        } else {
            $user_id     = Auth::user()->id;
        }

        $pwdpinfo_id = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate from pwdpinfos where user_id = '$user_id'");
        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user_id)->count();

        $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
        $reg = $regn[0]->regn;
        $idd = $pwdpinfo_id[0]->id;
        try {
            $dist1 = DB::select("SELECT regn from  rassessmentreports where pwdpinfos_id = $idd")[0]->regn;
            // dd('try is working right now');
        } catch (\Exception $exception) {
            $dist1 = '';
        }
        $otpcheck = 0;
        $phone = 0;
        if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('campofficer')) {
            return view('/DD.editBasicInfoForm', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
        } else {
            return view('/updateinfo.updateBasicInfo', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
        }
    }

    public function updateOTPverify(Request $request, $pwd)
    {
        $pwdpinfo = Pwdpinfo::find($pwd);
        $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$pwd]);
        $countReg = DB::table('hcbop_registrations')
                            ->where('pwdpinfos_id', $pwd)
                            ->count();
        if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('serviceprovider') || auth()->user()->hasRole('campofficer')) {
            $user_id     = Pwdpinfo::where('id', $pwd)->first();
            $user_id     =  $user_id->user_id;
        } else {
            $user_id     = Auth::user()->id;
        }
        $pwdpinfo_id = DB::select("SELECT pwdpinfos.id, pwdpinfos.regdate from pwdpinfos where user_id = '$user_id'");
        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user_id)->count();

        $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
        $reg = $regn[0]->regn;
        $idd = $pwdpinfo_id[0]->id;
        try {
            $dist1 = DB::select("SELECT regn from  rassessmentreports where pwdpinfos_id = $idd")[0]->regn;
            // dd('try is working right now');
        } catch (\Exception $exception) {
            $dist1 = '';
        }


        $code            = $request->otp;
        $pwdCheckDetail  = Pwdpinfo::where('id', $pwd)->first();
        $userCheckDetail = User::where('id', $pwdCheckDetail->user_id)->first();

        if ($userCheckDetail->otp == $code) {
            $UserDetail     = User::where(['id' => $pwdCheckDetail->user_id])->update([
                'otpVerified' => 1,
                'appphone' => 0,
                'phoneno' => $request->phone,
            ]);
            if (auth()->user()->hasRole('campofficer')) {
                $oldPhone = DB::table('hc_accounts')
                    ->where('pwdpinfos_id', $pwd)
                    ->first();

                // Check if an old phone exists in the hc_accounts table
                if ($oldPhone) {
                    // Try to find an existing update for this pwdpinfos_id
                    $existingUpdate = DB::table('hc_updates')
                        ->where('pwdpinfos_id', $pwd)
                        ->first();

                    // If there is an existing update, we will update it
                    if ($existingUpdate) {
                        DB::table('hc_updates')
                            ->where('pwdpinfos_id', $pwd)
                            ->update([
                                'old_phone' => $oldPhone->phone,
                                'new_phone' => $request->phone,
                                'updated_at' => now(),
                            ]);
                    } else {
                        // If there is no existing update, we will create a new record
                        DB::table('hc_updates')->insert([
                            'pwdpinfos_id' => $pwd, // Add pwdpinfos_id for reference
                            'old_phone' => $oldPhone->phone,
                            'new_phone' => $request->phone,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    DB::table('hc_accounts')
                    ->where('pwdpinfos_id', $pwd)
                    ->update([
                        'phone' => $request->phone,
                    ]);
                    DB::table('hcbop_registrations')
                    ->where('pwdpinfos_id', $pwd)
                    ->update([
                        'phone' => $request->phone,
                        'update_bop' => 1
                    ]);

                }
            }
            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                if($Accounts[0]->bvs_status != '4'){
                    HcAccounts::updateOrCreate(
                        ['pwdpinfos_id' =>$pwd],
                        [
                            'phone' => $request -> phone,
                        ]
                    );
                }

            }

            $pwdDetail     = Pwdpinfo::where(['id' => $pwd])->update([
                'phone' => $request->phone,
                'updated_status' => 1,
            ]);
            $userCheckDetail = User::where('id', $pwdCheckDetail->user_id)->first();
            $pwdCheckDetail  = Pwdpinfo::where('user_id', $pwd)->first();
            $otpcheck = 0;
            $phone = 0;
            if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('campofficer')) {
                return redirect('/basicInformationUpdate/' . urlencode($pwd));
            } else  if (auth()->user()->hasRole('serviceprovider')) {
                return redirect('/serviceprovider/updatepwdlist');
            } else {
                return view('/updateinfo.updateBasicInfo', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
            }
        } else {
            $otpcheck = 0;
            $phone = 0;
            if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('campofficer')) {
                return redirect('/basicInformationUpdate/' . urlencode($pwd));
            } else {
                return view('/updateinfo.updateBasicInfo', compact('pwdpinfo', 'pwdpinfo_id', 'nasheman', 'reg', 'dist1', 'otpcheck', 'phone'));
            }
        }
    }

    public function draftpwdpinfos(Request $request)
    {
        $jobTable = $request->input('jobTable');
        $companyNames = [];
        $jobtype = [];
        $designation = [];
        $jobfrom = [];
        $jobto = [];
        $experience = null;
        $achivements = null;
        $suitablejob = null;

        foreach ($jobTable as $f) {
            if (isset($f['name']) && strpos($f['name'], 'companyname') !== false) {
                $companyNames[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'jobtype') !== false) {
                $jobtype[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'designation') !== false) {
                $designation[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'jobfrom') !== false) {
                $jobfrom[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'jobto') !== false) {
                $jobto[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'experience') !== false) {
                $experience = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'achivements') !== false) {
                $achivements = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'suitablejob') !== false) {
                $suitablejob = $f['value'];
            }
        }


        if (auth()->user()->hasRole('serviceprovider')) {
            $id = $request->id;
            $pwdpinfos = DraftUser::where('user_id', $id)->first();
        } else {
            $pwdpinfos = DraftUser::where('user_id', auth()->user()->id)->first();
            if (!$pwdpinfos) {
                $pwdpinfos = new DraftUser(['user_id' => auth()->user()->id]);
            }
        }

        $pwdpinfos->companyname = $companyNames;
        $pwdpinfos->jobtype = $jobtype;
        $pwdpinfos->designation = $designation;
        $pwdpinfos->jobfrom = $jobfrom;
        $pwdpinfos->jobto = $jobto;
        $pwdpinfos->experience = $experience;
        $pwdpinfos->achivements = $achivements;
        $pwdpinfos->suitablejob = $suitablejob;

        $pwdpinfos->save();

        return response()->json([
            'message' => 'Draft Data saved successfully',
            'draftdata' => $pwdpinfos,
            'jobTable' => $jobTable,
            'experience' => $experience,
            'achivements' => $achivements,
            'suitablejob' => $suitablejob,
        ]);
    }

    public function draftedu(Request $request)
    {
        $eduTable = $request->input('educationTable');
        $degreename = [];
        $uniname = [];
        $majorsub = [];
        $grade = [];
        $passingyear = [];

        foreach ($eduTable as $f) {
            if (isset($f['name']) && strpos($f['name'], 'degreename') !== false) {
                $degreename[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'uniname') !== false) {
                $uniname[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'majorsub') !== false) {
                $majorsub[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'grade') !== false) {
                $grade[] = $f['value'];
            }
            if (isset($f['name']) && strpos($f['name'], 'passingyear') !== false) {
                $passingyear[] = $f['value'];
            }
        }


        if (auth()->user()->hasRole('serviceprovider')) {
            $id = $request->id;
            $pwdpinfos = DraftUser::where('user_id', $id)->first();
        } else {
            $pwdpinfos = DraftUser::where('user_id', auth()->user()->id)->first();
            if (!$pwdpinfos) {
                $pwdpinfos = new DraftUser(['user_id' => auth()->user()->id]);
            }
        }

        $pwdpinfos->degreename = $degreename;
        $pwdpinfos->uniname = $uniname;
        $pwdpinfos->majorsub = $majorsub;
        $pwdpinfos->grade = $grade;
        $pwdpinfos->passingyear = $passingyear;

        $pwdpinfos->save();

        return response()->json([
            'message' => 'Draft Data saved successfully',
            'draftdata' => $pwdpinfos,

        ]);
    }

    public function saveTodraft(Request $request)
    {
        $field = $request->input('field');
        $value = $request->input('value');

        if (auth()->user()->hasrole('serviceprovider')) {
            $pwdpinfos = DraftUser::where('user_id', $request->id)->first();
            if (!$pwdpinfos) {
                $pwdpinfos = new DraftUser(['user_id' => $request->id]);
            }
        } else {
            $pwdpinfos = DraftUser::where('user_id', auth()->user()->id)->first();
            if (!$pwdpinfos) {
                $pwdpinfos = new DraftUser(['user_id' => auth()->user()->id]);
            }
        }
        $pwdpinfos->$field = $value;
        $pwdpinfos->save();

        return response()->json([
            'message' => 'saveTodraft Data saved successfully',
            'field' => $field,
            'value' => $value,
        ]);
    }

        // division updateinfo dashboard function start
    public function DivisionupdatedInfoPwd(Request $request)
    {
              // Fetch the user's division
            $user_division = auth()->user()->division;
            $division_districts = '';

            // Determine the districts associated with the user's division
            switch ($user_division) {
                case 1:
                    $division_districts = "('3','4','28')";
                    break;
                case 2:
                    $division_districts = "('10','11','12','20','24','34')";
                    break;
                case 3:
                    $division_districts = "('30','14','6','2')";
                    break;
                case 4:
                    $division_districts = "('8','18','23','29')";
                    break;
                case 5:
                    $division_districts = "('1','15','25','33')";
                    break;
                case 6:
                    $division_districts = "('31','27','26')";
                    break;
                case 7:
                    $division_districts = "('9','7','35','13')";
                    break;
                case 8:
                    $division_districts = "('22','19','16','36')";
                    break;
                case 9:
                    $division_districts = "('32','17','21','5')";
                    break;
                default:
                    $division_districts = "('0')";
                    break;
            }

        // Fetch data filtered by the districts associated with the user's division
        $totaldabs = DB::select("
            SELECT bdistricts.name as dname, mboards.name as bname, mboards.id as bid,
                COUNT(CASE WHEN assessmentreports.regn IS NOT NULL THEN assessmentreports.id END) as totalpwd,
                COUNT(CASE WHEN updateddetails.id IS NOT NULL THEN updateddetails.id END) as totalUpdatePwd,
                COUNT(CASE WHEN updateddetails.approval IS NULL THEN updateddetails.id END) as pending,
                COUNT(CASE WHEN updateddetails.approval = '1' THEN updateddetails.id END) as approved,
                COUNT(CASE WHEN updateddetails.approval = '0' THEN updateddetails.id END) as rejected
            FROM updateddetails
            LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN users ON users.id = pwdpinfos.user_id
            LEFT JOIN mboards ON mboards.id = users.board
            LEFT JOIN bdistricts ON bdistricts.id = mboards.bdistrict_id
            WHERE bdistricts.id IN $division_districts
            GROUP BY mboards.name, mboards.id, bdistricts.name
            ORDER BY mboards.id
        ");

        // If the user has specific roles, further filter the data by the user's district
        if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
            $user_district = auth()->user()->district;
            $totaldabs = array_filter($totaldabs, function ($item) use ($user_district) {
                return $item->dname == $user_district;
            });
        }

        return view('updateinfo.directorUpdateInfo', compact('totaldabs'));
    }
}
