<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Pwdpinfo;
use App\Models\Docprofile;
use App\Models\Type;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Olddata;
use App\Models\User;
use App\Models\Docform;
use App\Models\Pwdpfile;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Pwdpedu;
use App\Models\Updateddetail;
use App\Models\Olddataflag;
use App\Models\Assessmentreport;
use App\Models\HcAccounts;
use Carbon\Carbon;
use App\Services\BispPmtService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use App\Models\BoardRoom;


use PDF;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    //opt
    public function index()
    {
        $user1 = Auth::user()->id;
        $user =  Pwdpinfo::where('user_id', $user1)->first();

        // nasheman
        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user1)->count();
        // end

        if ($user != "") {
            $user = $user->user_id;
        } else {
            $user = "";
        }

        $appointment = DB::select("SELECT * from pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id where pwdpinfos.user_id = $user1 and regn is not null ");
        return view('dashboard', compact('user', 'appointment', 'nasheman'));
    }

    //opt
    public function serviceproviderdashboard()
    {
        $user1 = Auth::user()->id;
        $user =  Docprofile::where('user_id', $user1)->first();
        $bmtotal  = DB::connection('mysql5')
            ->table('users')
            ->where('users.source', 'like', '%' . $user1)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('regforms')
                    ->whereRaw('regforms.user_id = users.id');
            })
            ->count();

        $drtc = $results = DB::select("
                SELECT
                    COUNT(id) AS total,
                    COUNT(CASE WHEN DATE(created_at) = DATE(NOW()) THEN id END) AS current_day,
                    COUNT(CASE WHEN MONTH(created_at) = MONTH(NOW()) THEN id END) AS current_month,
                    COUNT(CASE WHEN YEAR(created_at) = YEAR(NOW()) THEN id END) AS current_year
                FROM
                    formdrtcs
                WHERE
                    user_id = $user1
                 ");

        $currentDate = Carbon::now()->toDateString();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $bmtoday  = DB::connection('mysql5')
            ->table('users')
            ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
            ->where('users.source', 'like', '%' . $user1)
            ->where('reg_date', $currentDate)
            ->count();
        $bmmonth  = DB::connection('mysql5')
            ->table('users')
            ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
            ->where('users.source', 'like', '%' . $user1)
            ->whereMonth('reg_date', $currentMonth)
            ->count();
        $bmyear  = DB::connection('mysql5')
            ->table('users')
            ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
            ->where('users.source', 'like', '%' . $user1)
            ->whereYear('reg_date', $currentYear)
            ->count();

        $pwdtillappointment = DB::SELECT("SELECT
                                    COUNT((CASE WHEN pwdpinfos.id THEN `pwdpinfos`.`id` END)) AS `total`,
                                    COUNT((CASE WHEN DATE(pwdpinfos.created_at) = CURDATE() THEN `pwdpinfos`.`id` END)) AS `today`,
                                    COUNT((CASE WHEN (MONTH(pwdpinfos.created_at) = $currentMonth) THEN `pwdpinfos`.`id` END)) AS `monthly`,
                                    COUNT((CASE WHEN (Year(pwdpinfos.created_at) = $currentYear) THEN `pwdpinfos`.`id` END)) AS `yearly`
                                    FROM `users`
                                    LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
                                    WHERE `pwdpinfos`.`source` LIKE '%{$user1}%'
                                         ");
        //  AND EXISTS (
        //     SELECT 1
        //     FROM `appointments`
        //     WHERE `appointments`.`pwdpinfos_id` = `pwdpinfos`.`id`
        // )
        $client = new Client();
        $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabled-lived/' . $user1, [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
            'verify' => false,
        ]);

        $da = json_decode($response->getBody(), true);
        $enabledlived = $da['data'];
        $enabledlived = $da['data'];
        if ($user != "") {
            $user = $user->user_id;
        } else {
            $user = "";
        }
        return view('serviceprovider.dashboard', compact('user', 'bmtotal', 'bmtoday', 'bmmonth', 'bmyear', 'pwdtillappointment', 'drtc', 'enabledlived'));
    }

    //opt
    public function uindex()
    {
        return view('duser.userdashboard');
    }

    //opt
    public function aindex()
    {
        if (auth()->check()) {
            $u = auth()->user();
            if ($u->email === 'maryam@pwd.local' || $u->email === 'admin@pwd.local' || stripos($u->email, 'maryam') !== false || stripos($u->name, 'maryam') !== false) {
                return redirect()->route('admin.new.dashboard');
            }
        }

        $roles = Role::withCount('users')->whereNotIn('id', ['15'])->get();
    $roleCounts = $roles->map(function($role) {
        return [
            'name' => $role->name,
            'count' => $role->users_count
        ];
    });
    return view('home1', ['roleCounts' => $roleCounts]);
}


    //opt
    public function ddindex()
    {
        return redirect('/');
    }

    //new
    //opt
    public function GetDpmisSOP()
    {
        $file = public_path() . "/sop/sops.pdf";
        $headers = array(
            'Content-Type: application/pdf',
        );

        return Response::download($file, 'DPMIS
           SOPs.pdf', $headers);
    }

    //opt
    public function ddindex1()
    {
        return view('DD.dddashboard');
    }

    //opt
    public function mbindex()
    {
        $user1 = Auth::user()->id;
        $user =  Docprofile::where('user_id', $user1)->first();

        if ($user != "") {
            $user = $user->user_id;
        } else {
            $user = "";
        }
        return view('MedicalBoard.MBdashboard', compact('user'));
    }

    //opt
    public function amisindex()
    {
        return view('AMIS.AMISdashboard');
    }

    //opt
    public function abIndexDash(Request $request)
    {
        if (auth()->user()->hasRole('Assessment Board')) {
            $user_district = auth()->user()->district;
            $user_board = auth()->user()->board;
            $RegisteredApp = DB::table('users')->where('appdata', '1')->where('district', $user_district)->count();
            $pwdpinfosApp = DB::table('pwdpinfos')->where('appdata', '1')->where('district', $user_district)->count();
            $appointmentsApp = DB::table('appointments')->where('appdata', '1')->where('adistrict', $user_district)->count();
            $reassessmentsApp = DB::table('reassessments')->where('appdata', '1')->count();
            $updateInfoApp = DB::table('updateddetails')->where('appdata', '1')->count();
            $formdrtcsApp = DB::table('formdrtcs')->where('appdata', '1')->where('district', $user_district)->count();
            $nashemansApp = DB::table('nashemans')->where('appdata', '1')->where('district_id', $user_district)->count();
            // data for information of old record
            $old1        = DB::select("SELECT COUNT( DISTINCT certificate_no) as olddata FROM olddatas where '$user_district' = district and '$user_board' = board");
            $old2        = DB::select("SELECT COUNT( DISTINCT certificate_no) as oldstdata FROM oldestdatas where '$user_district' = district and '$user_board' = board");
            $old3        = DB::select("SELECT COUNT( DISTINCT pwdpinfos_id) as oldstdata FROM docforms WHERE reportfile2 is not null and '$user_board' = board_id");
            $finalold    = ($old1[0]->olddata) + ($old2[0]->oldstdata) + ($old3[0]->oldstdata);
            $qa          = DB::select("SELECT COUNT( DISTINCT pwdinfo_id) as qa FROM qas left join users on users.id = qas.user_id where '$user_board' = qas.board_id");
            $qas         = $qa[0]->qa;
            $oldvendordata = DB::select("select count(pwdpinfos.id) as t from pwdpinfos
                                    left join users on users.id = pwdpinfos.user_id
                                    inner join mboards on mboards.id = users.board
                                    where pwdpinfos.regdate < '2021-10-01'
                                    and '$user_district' = users.district and '$user_board' = users.board")[0]->t;
            $data          = [];
            $queryResult   =   DB::select("SELECT
                        count(DISTINCT( case when assessmentreports.regn IS NOT NULL and
                        docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_pwd_users,
                        count(DISTINCT( case when assessmentreports.fittowork= 'Yes' and assessmentreports.regn is not null
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_yes,
                        count(DISTINCT( case when assessmentreports.fittowork= 'No' and assessmentreports.regn is not null
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_no,
                        count(DISTINCT( case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_null,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.gender = 'Male'
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_male,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.gender = 'Female'
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_female,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.gender = 'transgender'
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_transgender,
                        count(DISTINCT( case when assessmentreports.regn is not null  AND docforms.typeofd = 9
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_visual_impaired,
                        count(DISTINCT( case when assessmentreports.regn is not null  AND docforms.typeofd = 1
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as hearing_new,
                        count(DISTINCT( case when assessmentreports.regn is not null  AND docforms.typeofd = 2
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as hearing_new_2,

                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 6
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as physical_new,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 7
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as physical_new_1,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 8
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as physical_new_2,

                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 4
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_intellectual,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 3
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_hemophilia,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd not in (1,2,3,4,6,7,9)
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_types_other,

                        count(DISTINCT( case when assessmentreports.regn IS NOT NULL  AND pwdpinfos.regdate <= '2021-10-01' then assessmentreports.pwdpinfos_id end))  as oldfile,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.regdate > '2021-10-01' then assessmentreports.pwdpinfos_id end))  as certinew
                        FROM users
                        INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
                        INNER JOIN assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                        INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                        INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
                        Inner JOIN mboards on mboards.id = assessmentreports.aboard
                        WHERE '$user_district' = bdistricts.id and '$user_board' = mboards.id");
            $data = (array) reset($queryResult);
            $gender                       = DB::select('SELECT * FROM `total_gender`');
            $male_female                  = DB::select('SELECT total_gender FROM `total_male_female`');
            $data['total_genders']        = $gender[0]->total_gender;
            $data['docforms'] = Type::select('name')->get();
            $data['total_hearing']        = $data['hearing_new'] + $data['hearing_new_2'];
            $data['total_physical']       = $data['physical_new'] + $data['physical_new_1'];
            $queryResult1   =   DB::select("SELECT
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 6 then typeofd end)  as neurological_new,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 12 then typeofd end)  as neurological_old,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 13 then typeofd end)  as neurological_old_1,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 7 then typeofd end)  as neurological_old_2,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 9 then typeofd end)  as neurological_old_3
        FROM `docforms`
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE '$user_district' = assessmentreports.adistrict AND docforms.board_id = '$user_board'");
            $dataneurological = (array) reset($queryResult1);
            $data['total_neurological']   = $dataneurological['neurological_new'] +  $dataneurological['neurological_old'] +  $dataneurological['neurological_old_1'] +  $dataneurological['neurological_old_2'] +  $dataneurological['neurological_old_3'];
            $data['total_others_skin']          = DB::select('SELECT COUNT(typeofd) As total_visual
        FROM `docforms`
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE ' . $user_district . ' = assessmentreports.adistrict AND docforms.board_id = ' . $user_board . ' AND assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 8');
            $data['total_others_hemophilia']    = DB::select('SELECT COUNT(typeofd) As total_visual
        FROM `docforms`
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE ' . $user_district . ' = assessmentreports.adistrict and docforms.board_id = ' . $user_board . ' AND assessmentreports.regn !="" AND  docforms.typeofd = 3');
            $data['total_other_medical']        = DB::select('SELECT COUNT(typeofd) As total_visual
        FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE ' . $user_district . ' = assessmentreports.adistrict and docforms.board_id = ' . $user_board . ' AND assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 5');
            $data['total_others'] =  $data['total_others_skin'][0]->total_visual + $data['total_others_hemophilia'][0]->total_visual  + $data['total_other_medical'][0]->total_visual;

            return view('AssessmentB.AbIndexDash', compact('finalold', 'qas', 'oldvendordata', 'RegisteredApp', 'pwdpinfosApp', 'appointmentsApp', 'reassessmentsApp', 'updateInfoApp', 'formdrtcsApp', 'nashemansApp'), $data);
        }
    }

    //opt
 public function abindex()
{
    $districts = Bdistrict::all();

    if (auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('DO Welfare') || auth()->user()->hasRole('Vocational Trainer')) {
        return view('AssessmentB.ABdashboard', compact('districts'));
    } else {
        return view('AssessmentB.TevtaDashboard', compact('districts'));
    }
}

 public function storeBoardRoom(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:bdistricts,id',
            'board_id' => 'required|exists:mboards,id',
            'room_number' => [
                'required',
                'string',
                'max:50',
                'regex:/^[0-9\-\/]+$/',
            ],
            'room_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z\s\-\',\.]+$/',
            ],
            'board_member_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z\s\.\-]+$/',
            ],
            'department_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z\s\-\',\.&()]+$/',
            ],
            'hospital_full_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z\s\-\',\.&()]+$/',
            ],
            'contact_number' => [
                'nullable',
                'string',
                'max:15',
                'regex:/^03[0-9]{9}$/',
            ],
            'reception' => [
                'required',
                'string',
                'max:500',
            ],
            'direction_to_reach' => [
                'required',
                'string',
                'max:1000',
            ]
        ], [
            'room_number.regex' => 'Room number can only contain numbers, hyphens (-), and slashes (/).',
            'room_name.regex' => 'Room name can only contain letters, spaces, hyphens, apostrophes, commas, and dots.',
            'board_member_name.regex' => 'Board member name can only contain letters, spaces, dots, and hyphens.',
            'department_name.regex' => 'Department name can only contain letters, spaces, hyphens, apostrophes, commas, dots, ampersand, and parentheses.',
            'hospital_full_name.regex' => 'Hospital name can only contain letters, spaces, hyphens, apostrophes, commas, dots, ampersand, and parentheses.',
            'contact_number.regex' => 'Contact number must be in Pakistani format (03XXXXXXXXX) and exactly 11 digits.',
        ]);

        BoardRoom::create($request->all());

        return redirect()->back()->with('success', 'Board room information saved successfully!');
    }

    public function getBoardsByDistrict($districtId)
    {
        $boards = Mboard::where('bdistrict_id', $districtId)->get();
        return response()->json($boards);
    }


//opt
    public function adminindex()
    {
        if (auth()->check()) {
            $u = auth()->user();
            if ($u->email === 'maryam@pwd.local' || $u->email === 'admin@pwd.local' || ($u->hasRole('Admin') && strtolower(trim($u->name)) === 'maryam')) {
                return redirect()->route('admin.new.dashboard');
            }
        }
        return view('Admin.admindashboard');
    }

    public function newAdminDashboard()
    {
        return view('Admin.new_dashboard');
    }

    //opt
    public function vendorindex()
    {
        return view('qavendor.qavendordashboard');
    }

    //opt
    public function filesentryindex()
    {
        return view('qavendor.filesentrydashboard');
    }

    // for director pcrdp
    //opt
    public function directorindex()
    {
        return redirect('/pwddashboard');
    }

    // for consultant doctors type cause nature
    //opt
    public function consultantdashboard()
    {
        return view('consultantdoc.consultantdashboard');
    }


  public function indexverification()
    {
        return view('consultantverification');
    }

    /**
     * Handle the search request
     */

    public function search(Request $request)
    {
        $request->validate([
            'cnic' => ['required', 'string']
        ]);

        $cnic = str_replace('-', '', $request->input('cnic')); // Remove dashes
        Log::info('Raw Input: ' . $request->input('cnic'));
        Log::info('Normalized Input: ' . $cnic);

        try {
            $results = DB::select("
                SELECT
                    roles.name as role,
                    model_type,
                    pwd.users.cnic,
                    pwd.users.crms,
                    pwdpinfos.cnic as pwd_cnic,
                    docforms.pwdpinfos_id as docform_pwdpinfos_id,
                    pcrdpnos.pcrdpno,
                    assessmentreports.pwdpinfos_id as assessment_pwdpinfos_id,
                    assessmentreports.regnum,
                    assessmentreports.regn
                FROM pwd.users
                INNER JOIN model_has_roles ON pwd.users.id = model_has_roles.model_id
                INNER JOIN roles ON model_has_roles.role_id = roles.id
                LEFT JOIN pwdpinfos ON pwdpinfos.user_id = pwd.users.id
                LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN pcrdpnos ON pcrdpnos.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
                WHERE pwd.users.cnic = :cnic OR pwd.users.crms = :crms
            ", ['cnic' => $cnic, 'crms' => $cnic]);

            if (count($results) > 0) {
                Log::info('Query Result: ' . json_encode($results[0]));
                return response()->json([
                    'success' => true,
                    'data' => $results[0]
                ]);
            } else {
                Log::info('No results for CNIC: ' . $cnic);
                return response()->json([
                    'success' => false,
                    'message' => 'No records found for the provided CNIC/CRMS number'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Search Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching. Please try again.'
            ], 500);
        }
    }




    // for PAC
    //opt
    public function pacdashboard()
    {
        return view('dpregformviews.pac.pacdashboard');
    }

    //opt
    public function dsindex()
    {
        return view('AssessmentB.drtcswodashboard');
    }

    //opt
    public function oldcertificateindex(Request $request)
    {
        return view('qavendor.olddatacertificate');
    }

    //opt
    public function oldcertificateshow(Request $request)
    {
        $olddata =  DB::select("SELECT * from olddatas where board = '$request->aboard' and district = '$request->adistrict' ");
        return view('qavendor.showolddatacertificate', compact('olddata'));
    }

    //opt
    public function olddatacnicu(Request $request, $id)
    {
        Olddata::updateOrCreate(
            ['id' => $id],
            ['cnic' => $request->cnic]
        );
        return redirect()->back();
    }

    //opt
    public function oldcertificatesentry(Request $request, $id)
    {
        $olddata = DB::select("SELECT * from olddatas where id = $id");
        $c = $olddata[0]->cnic;
        $d = explode("/", $olddata[0]->certificate_no);
        $regdt = $d[1];
        $regd = $d[2];
        $n =  explode("-", $d[3]);
        $regb = $n[0];
        $num = $n[2];

        $data = DB::select("SELECT users.id as uid ,users.name as uname, users.cnic as ucnic,users.email as uemail , pwdpinfos.image as pimage, pwdpinfos.firstname as pfname, pwdpinfos.lastname as plname , pwdpinfos.father_spouse_name as pfs, pwdpinfos.relationship as prel, pwdpinfos.religion as preligon , pwdpinfos.nationality as pna, pwdpinfos.cnic as pcnic, pwdpinfos.aboutcnic as pacnic,  pwdpinfos.dob as pdob, pwdpinfos.qualification as pqual, pwdpinfos.gender as pgender , pwdpinfos.maritalstatus as pma, pwdpinfos.typeofd as pty, pwdpinfos.causeofd as pca, pwdpinfos.paddress, pwdpinfos.ppaddress, pwdpinfos.regdate, pwdpinfos.id as pid, docforms.docdate,docforms.boarddate,docforms.typeofd,docforms.causeofd,docforms.natureofd,docforms.mequip,docforms.prosthisis, assessmentreports.fittowork,assessmentreports.fitjob,assessmentreports.dtraining,assessmentreports.equipment,assessmentreports.regn
    	from users left join pwdpinfos on pwdpinfos.user_id = users.id left join docforms on pwdpinfos.id= docforms.pwdpinfos_id left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id where users.cnic = '$c'");

        return view('qavendor.oldcertificatesentry', compact('olddata', 'data', 'regd', 'regdt', 'regb', 'num'));
    }

    //opt
    public function oldentrysave(Request $request)
    {


        $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        $checkPcrdp = Assessmentreport::where('regnum', '=', $na)->where('regnum', '!=', 'PCRDP///-PB-')->count();
        if ($checkPcrdp >= 1) {
            return redirect()->back()->with('status', 'PCRDP already exist in system, Contact to your coordinate team.');
        } else {
            $da = $request->bform . '@gmail.com';
            $user = User::updateOrCreate([
                'cnic' => $request['bform']
            ], [
                'name' => $request['name'],
                'cnic' => $request['bform'],
                'email' => $da,
                'province' => $request['province'],
                'district' => $request['district'],
                'board' => $request['board'],
                'password' => Hash::make('12345678'),
            ]);
            $user->assignRole($request['roles']);
            $uid = DB::select("SELECT id from users where cnic = '$request->bform'")[0]->id;
            if ($request->hasFile('image')) {
                $fileName = time() . $request->file('image')->getClientOriginalName();
                $datapinfo['image'] = $fileName;
                $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
            }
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

            $pwdinfo = Pwdpinfo::updateOrCreate(
                [
                    'cnic' => $request['bform']
                ],
                [
                    'image' => $datapinfo['image'],
                    'user_id' => $uid,
                    'firstname' => $request['name'],
                    'lastname' => $request['lname'],
                    'father_spouse_name' => $request['father_spouse_name'],
                    'relationship' => $request['relationship'],
                    'religion' => $request['religion'],
                    'nationality' => $request['nationality'],
                    'cnic' => $request['bform'],
                    'aboutcnic' => $request['aboutcnic'],
                    'dob' => $request['dob'],
                    'qualification' => $request['quali'],
                    'gender' => $request['gender'],
                    'maritalstatus' => $request['mstatus'],
                    'typeofd' => $pwdtype,
                    'causeofd' => $request['causeofd'],
                    'paddress' => $request['pmaddress'],
                    'ppaddress' => $request['praddress'],
                    'district' => $request['district'],
                    'phone' => '03000000000',
                    'regdate' => $request['date'],
                    'vehicle' => $request['vehicle'],
                    'vehicle_id' => $vehicleId,
                    'vehicledocstatus' => $liscenceimg
                ]
            );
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
            //     }
            //     usleep(10000);
            // }

            $profile = DB::select("SELECT id from adates where mboard_id = '$request->board' and boardnum = 'Board 0'")[0]->id;;
            $pwd = DB::select("SELECT id from pwdpinfos where cnic = '$request->bform'")[0]->id;

            $docform = Docform::updateOrCreate([
                'pwdpinfos_id' => $pwd
            ], [

                'pwdpinfos_id' => $pwd,
                'docprofile_id' => $profile,
                'boardnum' => 'Board 0',
                'board_id' => $request['board'],
                'boarddate' => $request['date'],
                'docdate' => $request['date'],
                'prosthisis' => $request['prosthisis'],
                'mequip' => $request['mequip'],
                'typeofd' => $request['typeofd'],
                'causeofd' => $request['causeofd'],
                'natureofd' => $request['natureofd'],

            ]);

            $assessment = Assessmentreport::updateOrCreate([
                'pwdpinfos_id' => $pwd
            ], [


                'pwdpinfos_id' => $pwd,
                'aprovince' => $request['province'],
                'adistrict' => $request['district'],
                'aboard' => $request['board'],
                'adate' => $request['date'],
                'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
                'regb' => $request['regb'],
                'regn' => $request['regn'],
                'regdep' => $request[''],
                'fittowork' => $request['fittowork'],
                'fitjob' =>  $request['job'],
                'prosthesis' =>  $request['prosthisis'],
                'dtraining' =>  $request['training'],
                'equipment' =>  $request['mequip'],




            ]);

            $new = Olddataflag::updateOrCreate([
                'pwdinfo_id' => $pwd
            ], [
                'pwdinfo_id' => $pwd,
                'vendor' => DB::raw('vendor + 500'),
                'vendordate' => date('Y-m-d'),
            ]);
            return redirect()->route('oldcert.index');
        }
    }

    //opt
    public function oldestcertificate(Request $request)
    {
        return view('qavendor.oldcertificate2008.oldestcertificate');
    }

    //opt
    public function oldestshow(Request $request)
    {
        $olddata = DB::select("SELECT id, certificate_no as no, certificate_image as img from oldestdatas where board = '$request->aboard' and district = '$request->adistrict'");
        return view('qavendor.oldcertificate2008.oldestshow', compact('olddata'));
    }

    //opt
    public function oldestentry(Request $request, $id)
    {
        $olddata = DB::select("SELECT * from oldestdatas where id = $id");
        return view('qavendor.oldcertificate2008.oldestentry', compact('olddata'));
    }

    //opt
    public function oldestsave(Request $request)
    {
        $da = $request->bform . '@gmail.com';
        $user = User::create([
            'name' => $request['name'],
            'cnic' => $request['bform'],
            'email' => $da,
            'province' => $request['province'],
            'district' => $request['district'],
            'board' => $request['board'],
            'password' => Hash::make('12345678'),
        ]);

        $user->assignRole($request['roles']);
        $uid = DB::select("SELECT id from users where cnic = '$request->bform'")[0]->id;

        if ($request->hasFile('image')) {
            $fileName = time() . $request->file('image')->getClientOriginalName();
            $datapinfo['image'] = $fileName;
            $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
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


        $pwdinfo = Pwdpinfo::create([
            'image' => $datapinfo['image'],
            'user_id' => $uid,
            'firstname' => $request['name'],
            'lastname' => $request['lname'],
            'father_spouse_name' => $request['father_spouse_name'],
            'relationship' => $request['relationship'],
            'cnic' => $request['bform'],
            'dob' => $request['dob'],
            'qualification' => $request['quali'],
            'gender' => $request['gender'],
            'maritalstatus' => $request['mstatus'],
            'typeofd' => $request['typeofd'],
            'causeofd' => $request['causeofd'],
            'paddress' => $request['pmaddress'],
            'ppaddress' => $request['praddress'],
            'district' => $request['district'],
            'phone' => '03000000000',
            'regdate' => $request['date'],
            'vehicle' => $request['vehicle'],
            'vehicle_id' => $vehicleId,
            'vehicledocstatus' => $liscenceimg
        ]);


        $profile = DB::select("SELECT id from adates where mboard_id = '$request->board' and boardnum = 'Board 0'")[0]->id;;
        $pwd = DB::select("SELECT id from pwdpinfos where cnic = '$request->bform'")[0]->id;

        $docform = Docform::create([
            'pwdpinfos_id' => $pwd,
            'docprofile_id' => $profile,
            'boardnum' => 'Board 0',
            'board_id' => $request['board'],
            'boarddate' => $request['date'],
            'docdate' => $request['date'],
            'prosthisis' => $request['prosthisis'],
            'mequip' => $request['mequip'],
            'typeofd' => $request['typeofd'],
            'causeofd' => $request['causeofd'],
            'natureofd' => $request['natureofd'],

        ]);

        $assessment = Assessmentreport::create([
            'pwdpinfos_id' => $pwd,
            'aprovince' => $request['province'],
            'adistrict' => $request['district'],
            'aboard' => $request['board'],
            'adate' => $request['date'],
            'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
            'regb' => $request['regb'],
            'regn' => $request['regn'],
            'regdep' => $request[''],
            'fittowork' => $request['fittowork'],
            'fitjob' =>  $request['job'],
            'prosthesis' =>  $request['prosthisis'],
            'dtraining' =>  $request['training'],
            'equipment' =>  $request['mequip'],
        ]);

        $new = Olddataflag::updateOrCreate(['pwdinfo_id'
        => $pwd], [
            'pwdinfo_id' => $pwd,
            'vendor' => DB::raw('vendor + 500'),
            'vendordate' => date('Y-m-d'),
        ]);
        return redirect()->route('oldest.index');
    }

    //opt
    public function changingRequests()
    {
        $di = Auth::user()->district;
        $pwdpinfos = DB::select("SELECT * FROM updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id left join users on pwdpinfos.user_id = users.id where  updateddetails.approval is null and users.district = $di group by updateddetails.pwdpinfo_id ");

        return view('changingsRequest', compact('pwdpinfos'));
    }

    //opt
    public function changing($id)
    {
        $pwdpinfos = DB::select("SELECT *,updateddetails.id
        from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id left join pwdpfiles on pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjob2s on pwdpjob2s.pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjobs on pwdpjobs.pwdpinfos_id = updateddetails.pwdpinfo_id left join users on users.id = pwdpinfos.user_id
        left join assessmentreports on assessmentreports.pwdpinfos_id =  pwdpinfos.id
        left join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        where pwdpinfo_id = '$id'");

        return view('change', compact('pwdpinfos'));
    }

    // directorpcrdp updateinfo dashboard
    //opt
    public function changings($id, Request $request)
    {
        if (auth()->user()->hasrole('Directorpcrdp') == true) {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpedus', 'pwdpedus.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpfiles', 'pwdpfiles.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpjob2s', 'pwdpjob2s.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpjobs', 'pwdpjobs.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('users', 'users.id', '=', 'pwdpinfos.user_id')
                ->select('*', 'updateddetails.id')
                ->where('updateddetails.pwdpinfo_id', '=', $id)
                ->paginate(10)->appends(request()->query());

            return view('updateinfo.pwdReqUpdateInfo', compact('pwdpinfos'));
        } else {
            $pwdpinfos = DB::select("SELECT *,updateddetails.id
                from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
                left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpfiles on pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpjob2s on pwdpjob2s.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpjobs on pwdpjobs.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join assessmentreports on assessmentreports.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join docforms on docforms.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join users on users.id = pwdpinfos.user_id
                where pwdpinfo_id = '$id' and updateddetails.approval is null");

            return view('changes', compact('pwdpinfos', 'id'));
        }
    }

    // end directorpcrdp updateinfo dashboard
    //opt
    public function approval($id, $flag)
    {
        $pwdpinfos = DB::select("SELECT *,users.cnic as ucnic from updateddetails left join pwdpinfos on updateddetails.pwdpinfo_id = pwdpinfos.id left join users on users.id =  pwdpinfos.user_id where updateddetails.id = '$id'")[0];

        if ($flag == 1) {
            $crms = DB::getSchemaBuilder()->getColumnListing('users');
            $columns =  DB::getSchemaBuilder()->getColumnListing('pwdpinfos');
            $columnss =  DB::getSchemaBuilder()->getColumnListing('pwdpedus');
            $colum =  DB::getSchemaBuilder()->getColumnListing('pwdpfiles');
            $colu =  DB::getSchemaBuilder()->getColumnListing('pwdpjobs');
            $col =  DB::getSchemaBuilder()->getColumnListing('pwdpjob2s');
            $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$pwdpinfos->pwdpinfo_id]);
            $countReg = DB::table('hcbop_registrations')
                            ->where('pwdpinfos_id', $pwdpinfos->pwdpinfo_id)
                            ->count();
            $shouldRefreshPmt = false;
            if ($pwdpinfos->cnicf_attach != null && $pwdpinfos->cnicb_attach != null) {
                File::copy(public_path('uploads/temporary/' . $pwdpinfos->cnicf_attach), public_path('uploadfiles/cnic/' . $pwdpinfos->cnicf_attach));

                File::copy(public_path('uploads/temporary/' . $pwdpinfos->cnicb_attach), public_path('uploadfiles/cnic/' . $pwdpinfos->cnicb_attach));

                Pwdpfile::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                    [
                        "imagecnicf" => $pwdpinfos->cnicf_attach,
                        "imagecnicb" => $pwdpinfos->cnicb_attach,
                    ]
                );
            } elseif ($pwdpinfos->edu_attach != null) {

                File::copy(public_path('uploads/temporary/' . $pwdpinfos->edu_attach), public_path('uploadfiles/education/' . $pwdpinfos->edu_attach));

                Pwdpfile::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                    [
                        "degreefile" => $pwdpinfos->edu_attach,
                    ]
                );
            } elseif ($pwdpinfos->exp_attach != null) {

                File::copy(public_path('uploads/temporary/' . $pwdpinfos->exp_attach), public_path('uploadfiles/experience/' . $pwdpinfos->exp_attach));

                Pwdpfile::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                    [
                        "expfile" => $pwdpinfos->exp_attach,
                    ]
                );
            }

            if ($pwdpinfos->field_name == 'causeofd') {
                $sat = Docform::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                    'causeofd' => $pwdpinfos->field_newvalue,
                ]);
            }

            if ($pwdpinfos->field_name == 'typeofd') {
                $sat = Docform::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                    'typeofd' => $pwdpinfos->field_newvalue,
                ]);
            }

            if ($pwdpinfos->field_name == 'natureofd') {
                $sat = Docform::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                    'natureofd' => $pwdpinfos->field_newvalue,
                ]);
            }

            if ($pwdpinfos->field_name == 'regnum') {
                $data = explode('-', $pwdpinfos->field_newvalue);
                $dat = explode('/', $data[0]);
                $sat = Assessmentreport::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                    'regnum' => $pwdpinfos->field_newvalue,
                    'regn' => $data[2],
                    'regb' => $dat[3],
                ]);
            }

            if ($pwdpinfos->field_name == 'fittowork') {
                $sat = Assessmentreport::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                    'fittowork' => $pwdpinfos->field_newvalue,
                ]);
            }

            foreach ($crms as $column) {
                if ($column == $pwdpinfos->field_name) {
                    if ($column == 'crms') {
                        User::updateOrCreate(['id' => $pwdpinfos->user_id], [
                            $column => $pwdpinfos->field_newvalue,
                        ]);
                    }

                    if ($column == 'cnic') {
                        if ($pwdpinfos->field_newvalue === '' || $pwdpinfos->field_newvalue == NULL) {
                            return redirect()->back()->with('Error', 'The CNIC Field can`t be Null.');
                        } else {
                            $exists = DB::select("SELECT count(id) as count from users where cnic  = '$pwdpinfos->field_newvalue'")[0]->count;

                            if ($exists > 0) {
                                return redirect()->back()->with('Error', 'This CNIC Is Already Registered In DPMIS.');
                            }
                            User::updateOrCreate(['id' => $pwdpinfos->user_id], [
                                $column => $pwdpinfos->field_newvalue,
                                'crms' => null
                            ]);
                        }
                    }
                }
            }

            if ($pwdpinfos->ucnic != null) {
                Pwdpinfo::updateOrCreate(['id' => $pwdpinfos->pwdpinfo_id], [
                    'cnic' => $pwdpinfos->ucnic,

                ]);
                $shouldRefreshPmt = true;

                if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                    if($Accounts[0]->bvs_status != '4'){
                        HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                            [
                                'cnic' => $pwdpinfos->ucnic,
                            ]
                        );
                    }

                }
            } else if ($pwdpinfos->crms != null && $pwdpinfos->ucnic == null) {
                $d = Pwdpinfo::updateOrCreate(['id' => $pwdpinfos->pwdpinfo_id], [
                    'cnic' => $pwdpinfos->crms,
                ]);
                $shouldRefreshPmt = true;
            }

            foreach ($columns as $column) {
                if ($column == $pwdpinfos->field_name) {
                    if ($column == 'image') {
                        File::copy(public_path('uploads/temporary/' . $pwdpinfos->field_newvalue), public_path('uploads/profileimg/' . $pwdpinfos->field_newvalue));
                    }
                    Pwdpinfo::updateOrCreate(
                        ['id' => $pwdpinfos->pwdpinfo_id],
                        [
                            $column => $pwdpinfos->field_newvalue,
                        ]
                    );
                    if($column == 'cnic'){
                        $shouldRefreshPmt = true;

                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                            if($Accounts[0]->bvs_status != '4'){
                                HcAccounts::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                    [
                                        $column => $pwdpinfos->field_newvalue,
                                    ]
                                );
                            }

                        }
                    }
                    if ($column == 'relationship'){
                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                            if($Accounts[0]->bvs_status != '4'){
                                HcAccounts::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                    [
                                        $column => $pwdpinfos->field_newvalue,
                                    ]
                                );
                            }

                        }
                    }
                    if($column == 'father_spouse_name'){

                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                            if($Accounts[0]->bvs_status != '4'){
                                HcAccounts::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                    [
                                        $column => $pwdpinfos->field_newvalue,
                                    ]
                                );
                            }

                        }
                    }
                    if($column == 'paddress'){

                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                            if($Accounts[0]->bvs_status != '4'){
                                HcAccounts::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                    [
                                        'address' => $pwdpinfos->field_newvalue,
                                    ]
                                );
                            }

                        }
                    }
                    if($column == 'gender'){

                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                            if($Accounts[0]->bvs_status != '4'){
                                HcAccounts::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                    [
                                        $column => $pwdpinfos->field_newvalue,
                                    ]
                                );
                            }

                        }
                    }
                    if($column == 'dob'){

                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                            if($Accounts[0]->bvs_status != '4'){
                                HcAccounts::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                    [
                                        $column => $pwdpinfos->field_newvalue,
                                    ]
                                );
                            }

                        }
                    }
                    if ($column == 'firstname'){

                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                            if($Accounts[0]->bvs_status != '4'){
                                $nameParts = explode(' ', $Accounts[0]->name);
                                $lastNameHCAccounts = array_pop($nameParts);
                                $firstNameHCAccounts = implode(' ', $nameParts);
                                $firstNameHCAccounts = $pwdpinfos->field_newvalue;
                                $updatedName = trim($firstNameHCAccounts . ' ' . $lastNameHCAccounts);
                                HcAccounts::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                    [
                                        'name' => $updatedName,
                                    ]
                                );
                            }

                        }
                    }
                    if($column == 'lastname'){
                        if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self'){
                            if($Accounts[0]->bvs_status != '4'){
                                $nameParts = explode(' ', $Accounts[0]->name);
                            $lastNameHCAccounts = array_pop($nameParts);
                            $firstNameHCAccounts = implode(' ', $nameParts);
                            $lastNameHCAccounts = $pwdpinfos->field_newvalue;
                            $updatedName = trim($firstNameHCAccounts . ' ' . $lastNameHCAccounts);
                            HcAccounts::updateOrCreate(
                                ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                [
                                    'name' => $updatedName,
                                ]
                            );
                            }
                        }


                    }

                }
            }

            foreach ($colu as $column) {
                if ($column == $pwdpinfos->field_name) {
                    Pwdpjob::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                        [
                            $column => $pwdpinfos->field_newvalue,
                        ]
                    );
                }
            }

            foreach ($columnss as $column) {
                if ($column == $pwdpinfos->field_name) {
                    Pwdpedu::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                        [
                            $column => $pwdpinfos->field_newvalue,
                        ]
                    );
                }
            }

            foreach ($col as $column) {
                if ($column == $pwdpinfos->field_name) {
                    Pwdpjob2::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                        [
                            $column => $pwdpinfos->field_newvalue,
                        ]
                    );
                }
            }

            Updateddetail::updateOrCreate(
                ['id'  => $id],
                [
                    'approval' => '1'
                ]
            );
            Pwdpinfo::updateOrCreate(
                ['id' => $pwdpinfos->pwdpinfo_id],
                [
                    'updated_status' => '1'
                ]
            );
            if (!empty($shouldRefreshPmt)) {
                app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfos->pwdpinfo_id);
            }
        } elseif ($flag == 0) {
            Updateddetail::updateOrCreate(
                ['id' => $id],
                [
                    'approval' => '0'
                ]
            );
        }
        return redirect()->back();
    }

    //opt
    public function requestsDetails()
    {
        $id = auth()->user()->id;
        $idd = DB::select("SELECT id from pwdpinfos where user_id = '$id'");
        $i = $idd[0]->id;
        $reqdetails = DB::select("SELECT *,updateddetails.id,users.cnic as ucnic
                      from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id left joinpwdpfiles on               pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjob2s onpwdpjob2s.              pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjobs on pwdpjobspwdpinfos_id =               updateddetails.pwdpinfo_id left join users on users.id = pwdpinfos.user_id
                      where pwdpinfo_id = $i  ");
        $pwdpinfo_id = DB::select("SELECT * from pwdpinfos where user_id = '$id'");
        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('pwdpinfos.*')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $id)->count();

        $appointment = DB::select("SELECT * from pwdpinfos left join appointments on pwdpinfos.id = appointments.pwdpinfos_id where pwdpinfos.user_id = '$id' ");

        $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');

        $reg = $regn[0]->regn;
        return view('updateinfo.requestDetails', compact('reqdetails', 'reg', 'nasheman', 'pwdpinfo_id'));
    }

    //opt
    public function updaterequestprint(Request $request, $id)
    {
        $pwdpinfos = DB::select("SELECT *,updateddetails.id, updateddetails.id as uid
                from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
                left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpfiles on pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpjob2s on pwdpjob2s.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpjobs on pwdpjobs.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join assessmentreports on assessmentreports.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join docforms on docforms.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join users on users.id = pwdpinfos.user_id
                where pwdpinfo_id = '$id'");

        $districts = Bdistrict::select('id', 'name')->get();
        $boards    = Mboard::select('id', 'name')->get();
        $pdf = PDF::loadView('DD.updateRequestPrint', array('pwdpinfos' => $pwdpinfos, 'districts' => $districts, 'boards' => $boards))->setOptions(['defaultFont' => 'sans-serif'])->setPaper('a4', 'portrait');
        return $pdf->download('UpdateRequest_' . $id . '.pdf');
    }
    public function himmatcard()
    {
        $id = auth()->user()->id;
        $personal = DB::select("SELECT id,image,firstname,lastname,relationship,father_spouse_name,gender,agegroup,dob,maritalstatus,depfamily,religion,paddress,ppaddress,nationality,province,district,tehsil,phone,regdate from pwdpinfos where user_id = $id");

        $id = Pwdpinfo::where('user_id', $id)->get('id');
        $id = $id[0]->id;
        $education = DB::select("SELECT pwdpinfos_id,uniname,degreename,majorsub,grade,passingyear from pwdpedus where pwdpinfos_id = $id ");
        $medical = DB::select("SELECT assessmentreports.pwdpinfos_id,assessmentreports.adistrict,assessmentreports.aboard,assessmentreports.regnum,assessmentreports.adate,assessmentreports.regdep,assessmentreports.fittowork,assessmentreports.fitjob,assessmentreports.prosthesis,assessmentreports.equipment,docforms.typeofd,docforms.causeofd,docforms.natureofd from assessmentreports left join docforms on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id where assessmentreports.pwdpinfos_id = $id ");
        return view('Himmatcard.himmatcard', compact('personal', 'education', 'medical'));
    }

    //dd comaplints section

    public function ddComplaints(Request $request)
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
        return view('DD.ddComplaints', compact('category', 'subcategory', 'districts'));
    }

    public function ddStoreComplaint(Request $request)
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
            'app_data'          => 'PWD Web DD',
        ];
        $response = Http::withoutVerifying()->post('https://complaint-swbm-mis.punjab.gov.pk/api/webcomplains', $dataForAPI);
        if ($response->successful()) {
            $response = $response->body();
            if (auth()->user()->hasrole('DD')) {
                return redirect('/dd/dd-complain-stats');
            }
        } else {
            return back()->with('error', 'API request failed');
        }
    }

    public function ddComplaintStats(Request $request)
    {
        $user_id = auth()->user()->id;
        //   dd('l',$user_id);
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
        return view('DD.ddComplaintstats', compact('appdata', 'labels', 'data', 'system'));
    }

    public function ddShowComplaintData($type, $userId)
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

            return view('DD.complaintShow', compact('type', 'data'));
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


    // verification link

}
