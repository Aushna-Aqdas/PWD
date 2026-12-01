<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assessmentreport;
use App\Models\Concession;
use App\Models\Concessionstats;
use App\Models\PWDConcession;
use App\Models\Pwdpinfo;
use App\Models\PWDConcessionCnic;
use Carbon\Carbon;
use Validator, Redirect, Response, File, DB, Auth;
use App\Services\BispPmtService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Http;
use PhpParser\Node\Stmt\Catch_;
use PhpParser\Node\Stmt\TryCatch;

class ConcessionController extends Controller
{
    public function match(Request $request, $name)
    {
        $user = Assessmentreport::leftJoin('pwdpinfos', function ($join) {
            $join->on('pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id');
        })
            ->where('regnum', $name)->select(
                'pwdpinfos.id as pwdpinfos_id',
                'assessmentreports.regnum as pcrdp',
                'pwdpinfos.cnic as cnic',
                'assessmentreports.adistrict as district',
                'assessmentreports.aboard as board'
            )->get();
        if (count($user) > 0) {
            return response()->json([
                'success' => 'Getting Data',
                'status' => 200,
                'user' => $user,
            ], 200);
        }
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
            'user' => '',
        ], 403);
    }

    public function store(Request $request)
    {
        $userData = $request->input();
        $rules = [
            'pwdpinfos_id' => 'required',
            'pcrdp' => 'required',
            'cnic' => 'required',
            'status' => 'required',
            'fundtype' => 'required',
            'fund' => 'required',
            'applied_date' => 'required',
            'validtill_date' => 'required',
            'frequency' => 'required',
            'district' => 'required',
            'board' => 'required',
        ];
        $validator = Validator::make($userData, $rules);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $concession = new Concession;
        $concession->pwdpinfos_id = $request->get('pwdpinfos_id');
        $concession->pcrdp = $request->get('pcrdp');
        $concession->cnic = $request->get('cnic');
        $concession->servicename = $request->get('servicename');
        $concession->status = $request->get('status');
        $concession->fundtype = $request->get('fundtype');
        $concession->fund = $request->get('fund');
        $concession->applied_date = $request->get('applied_date');
        $concession->validtill_date = $request->get('validtill_date');
        $concession->frequency = $request->get('frequency');
        $concession->adistrict = $request->get('district');
        $concession->aboard = $request->get('board');
        $concession->save();

        return response()->json([
            'success' => 'Pwd saved in concession table successfully',
            'concession' => $concession,
            'status' => 200
        ], 200);
    }

    public function concessiondata(Request $request, $uid)
    {

        $userInfo = DB::table('pwdpinfos')->where('user_id', $uid)->first();

        if ($userInfo) {

            $pwdInfoID = $userInfo->id;

            $concessions = DB::table('concessions')->where('pwdpinfos_id', $pwdInfoID)->get();

            if ($concessions->isNotEmpty()) {

                return response()->json([

                    'message' => 'Concessions',

                    'list' => $concessions,

                    'status' => 200

                ], 200);
            } else {

                return response()->json([

                    'success' => 'No Data',

                    'status' => 403,

                    'list' => [],

                ], 403);
            }
        } else {

            return response()->json([

                'error' => 'User not found',

                'status' => 404,

                'list' => [],

            ], 404);
        }
    }
    public function bmpaidlived(Request $request)
    {
        $getAllCNIC = DB::connection('mysql5')->table('regforms')->select('cnic')
            ->where('comverify', 'Yes')
            ->where('print', 'Yes')
            ->whereNotNull('scancopy')
            ->where('deoverify', 'Yes')
            ->pluck('cnic')
            ->toArray();
        foreach ($getAllCNIC as $cnic) {
            $pwdcount = DB::table('pwdpinfos')->where('cnic', $cnic)->count();
            if ($pwdcount == 1) {
                $checkuser  = DB::connection('mysql5')->table('regforms')->where('cnic', $cnic)->first();
                $pwdcerti   = Pwdpinfo::leftjoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')->where('pwdpinfos.cnic', $checkuser->cnic)->first();
                $date           = Carbon::createFromFormat('Y-m-d', $checkuser->meeting_date);
                $newDate        = $date->addYear();
                $validtill_date = $newDate->format('Y-m-d');

                $concession                 = new Concession;
                $concession->pwdpinfos_id   = $pwdcerti->id;
                $concession->pcrdp          = $pwdcerti->regnum;
                $concession->cnic           = $pwdcerti->cnic;
                $concession->servicename    = 'Bait-ul-Maal';
                $concession->status         = 'Active';
                $concession->fundtype       = 'Cash/Cheque';
                $concession->fund           = $checkuser->amount;
                $concession->applied_date   = $checkuser->meeting_date;
                $concession->validtill_date = $validtill_date;
                $concession->frequency      = '1 Year';
                $concession->adistrict      = $pwdcerti->adistrict;
                $concession->aboard         = $pwdcerti->aboard;
                $concession->save();
            }
        }

        return "Save Bait-ul-maal into concession for paid pwds";
    }
//     public function allconcession(Request $request)
//     {
//         try {
//         $data =  DB::select("SELECT users.id, pwdpinfos.cnic
//                                 FROM users
//                                 JOIN pwdpinfos ON pwdpinfos.user_id = users.id
//                                 LEFT JOIN model_has_roles ON model_has_roles.model_id = users.id
//                                 WHERE model_has_roles.role_id = 15
//                                     -- AND pwdpinfos.cnic = '3520214480738'
//                                     -- AND pwdpinfos.cnic = '3730310859758'
//                                     AND pwdpinfos.cnic IS NOT NULL
//                                     AND LENGTH(pwdpinfos.cnic) = 13
//                                     AND pwdpinfos.cnic REGEXP '^[0-9]{13}$'
//                                     AND SUBSTRING(pwdpinfos.cnic, 1, 1) <> '0'
//                                     AND users.id NOT IN (SELECT user_id FROM concessionstats)
//                                     LIMIT 10
//                             ");
//         foreach ($data as $cnic) {
//             $user_id    = $cnic->id;
//             $cnic       = $cnic->cnic;
//             $pwdpinfo   = Pwdpinfo::where('user_id', $user_id)->first();
//             $cstats     = Concessionstats::where('user_id', $user_id)->first();
//             $c = Concessionstats::updateOrCreate(
//                 ['user_id' => $user_id],
//                 [
//                     'cnic' => $cnic,
//                 ]
//             );
//             // Zakat
//             try {
//                 $client = new Client(['verify' => false]);
//                 $headers = [
//                     'Accept' => 'application/json',
//                     'HEADER_APP_KEY' => '7e0d90d5716640db41228609840943e52ea320c7564ca759c9e698df09773227',
//                     'HEADER_API_KEY' => '79c67435a92f5831992a5d11f920bd9f',
//                     'Authorization' => 'Bearer {{token}}'
//                 ];
//                 $options = [
//                     'multipart' => [
//                         [
//                             'name' => 'cnic',
//                             'contents' => $cnic,
//                         ]
//                     ]
//                 ];
//                 $res    = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
//                     'headers'   => $headers,
//                     'multipart' => $options['multipart']
//                 ]);
//                 $data   = json_decode($res->getBody());
//                 if ($data->data == []) {
//                     $c = Concessionstats::updateOrCreate(
//                         ['user_id' => $user_id],
//                         [
//                             'pwdpinfos_id' => $pwdpinfo->id,
//                             'zakat' => '0'
//                         ]
//                     );
//                 } else {
//                     $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard from pwdpinfos
//                         left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
//                         where cnic ='$cnic'");
//                     if (is_object($data->data)) {
//                         $stack = [$data->data];
//                         $stack = count($stack);
//                     } else if (is_array($data->data)) {
//                         $stack = $data->data;
//                         $stack = count($stack);
//                     } else {
//                         $stack = $data->data;
//                         $stack = count($stack);
//                     }
//                     try {
//                         if (empty($pwd) || $pwd == '[]') {
//                             for ($i = 1; $i < $stack; $i++) {
//                                 $concession = Concession::where('pwdpinfos_id', $pwdpinfo->id)
//                                     ->where('applied_date', $data->data[$i - 1]->releases_guzara_allowance[0]->created_at)
//                                     ->first();
//                                 if ($concession) {
//                                 } else {
//                                     $concession                 = new Concession;
//                                     $concession->pwdpinfos_id   = $pwdpinfo->id;
//                                     $concession->pcrdp          = '';
//                                     $concession->cnic           = $cnic;
//                                     $concession->servicename    = 'Zakat';
//                                     $concession->status         = 'Active';
//                                     $concession->fundtype       = 'Cash';
//                                     $concession->fund           = $data->data[$i - 1]->amount;
//                                     $concession->applied_date   = $data->data[$i - 1]->releases_guzara_allowance[0]->created_at;
//                                     $concession->validtill_date = $data->data[$i - 1]->releases_guzara_allowance[0]->complete_financial_year;
//                                     $concession->frequency      = 'One time in a year';
//                                     $concession->adistrict      = '';
//                                     $concession->aboard         = '';
//                                     $concession->save();
//                                 }
//                             }
//                             Concessionstats::updateOrCreate(
//                                 ['user_id' => $user_id],
//                                 [
//                                     'pwdpinfos_id' => $pwdpinfo->id,
//                                     'zakat' => '1'
//                                 ]
//                             );
//                         } else {
//                             for ($i = 1; $i < $stack; $i++) {
//                                 $concession = Concession::where('pwdpinfos_id', $pwdpinfo->id)
//                                     ->where('applied_date', $data->data[$i - 1]->releases_guzara_allowance[0]->created_at)
//                                     ->first();
//                                 if ($concession) {
//                                 } else {
//                                     $concession                 = new Concession();
//                                     $concession->pwdpinfos_id   = $pwd[0]->id;
//                                     $concession->pcrdp          = '';
//                                     $concession->cnic           = $cnic;
//                                     $concession->servicename    = 'Zakat';
//                                     $concession->status         = 'Active';
//                                     $concession->fundtype       = 'Cash';
//                                     $concession->fund           = $data->data[$i - 1]->amount;
//                                     $concession->applied_date   = $data->data[$i - 1]->releases_guzara_allowance[0]->created_at;
//                                     $concession->validtill_date = $data->data[$i - 1]->releases_guzara_allowance[0]->complete_financial_year;
//                                     $concession->frequency      = 'One time in a year';
//                                     if (isset($pwd[0]->adistrict)) {
//                                         # code...
//                                         $concession->adistrict      = $pwd[0]->adistrict;
//                                         $concession->aboard         = $pwd[0]->aboard;
//                                     } else {
//                                         # code...
//                                         $concession->adistrict      = '';
//                                         $concession->aboard         = '';
//                                     }
//                                     $concession->save();
//                                 }
//                             }
//                             Concessionstats::updateOrCreate(
//                                 ['user_id' => $user_id],
//                                 [
//                                     'pwdpinfos_id' => $pwdpinfo->id,
//                                     'zakat' => '1'
//                                 ]
//                             );
//                         }
//                     } catch (\Throwable $th) {
//                         sleep(3);
//                         Concessionstats::updateOrCreate(
//                             ['user_id' => $user_id],
//                             [
//                                 'pwdpinfos_id' => $pwdpinfo->id,
//                                 'zakat' => '0'
//                             ]
//                         );
//                     }
//                 }
//             } catch (\Throwable $th) {
//                 sleep(3);
//                 // return $pwdpinfo;
//                 Concessionstats::updateOrCreate(
//                     ['user_id' => $user_id],
//                     [
//                         'pwdpinfos_id' => $pwdpinfo->id,
//                         'zakat' => '0'
//                     ]
//                 );
//             }
//             // end zakat
//             // PSPA start

//             $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard,adistrict
//             from pwdpinfos
//             left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
//             where cnic ='$cnic'");
//             try {
//                 $da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [
//                     "Security_Key" => "5b32061159b30e12aa309052ae870e11",
//                     "CNIC" =>  $cnic
//                 ])->json();
//                 if ($da['StatusCode'] == '002') {
//                     if (empty($pwd) || $pwd == '[]') {
//                         $concession = Concession::where('pwdpinfos_id', $pwd->id)
//                             ->where('applied_date', $da['Details']['RegistrationDate'])
//                             ->first();

//                         if ($concession) {
//                         } else {
//                             $concession = new Concession();
//                             $concession->pwdpinfos_id = $pwd->id;
//                             $concession->pcrdp = '';
//                             $concession->cnic = $cnic;
//                             $concession->servicename = $da['Details']['ServiceName'];
//                             $concession->status = 'Active';
//                             $concession->fundtype = $da['Details']['BenefitType'];
//                             $concession->fund = $da['Details']['BenefitAmount'];
//                             $concession->applied_date = $da['Details']['RegistrationDate'];
//                             $concession->validtill_date = $da['Details']['ServiceValidTillDate'];
//                             $concession->frequency = $da['Details']['ServiceValidTillDate'];
//                             $concession->adistrict = $da['Details']['District'];
//                             $concession->aboard = '';
//                             $concession->save();
//                         }

//                         Concessionstats::updateOrCreate(
//                             ['user_id' => $user_id],
//                             [
//                                 'pwdpinfos_id' => $pwdpinfo->id,
//                                 'pspa' => '1'
//                             ]
//                         );
//                     } else {

//                         $pwdpinfos_id = $pwd[0]->id; // Get the pwdpinfos_id
//                         $registrationDate = $da['Details']['RegistrationDate'];
//                         $concession = Concession::where('pwdpinfos_id', $pwdpinfos_id)
//                             ->where('applied_date', $registrationDate)
//                             ->first();

//                         if ($concession) {
//                         } else {
//                             // Create a new record
//                             $concession = new Concession();
//                             $concession->pwdpinfos_id = $pwdpinfos_id;
//                             $concession->pcrdp = $pwd[0]->regnum;
//                             $concession->cnic = $cnic;
//                             $concession->servicename = $da['Details']['ServiceName'];
//                             $concession->status = 'Active';
//                             $concession->fundtype = $da['Details']['BenefitType'];
//                             $concession->fund = $da['Details']['BenefitAmount'];
//                             $concession->applied_date = $registrationDate;
//                             $concession->validtill_date = $da['Details']['ServiceValidTillDate'];
//                             $concession->frequency = $da['Details']['ServiceValidTillDate'];
//                             if (isset($pwd[0]->adistrict)) {
//                                 $concession->adistrict = $pwd[0]->adistrict;
//                                 $concession->aboard = $pwd[0]->aboard;
//                             } else {
//                                 $concession->adistrict = '';
//                                 $concession->aboard = '';
//                             }

//                             $concession->save();
//                         }

//                         Concessionstats::updateOrCreate(
//                             ['user_id' => $user_id],
//                             [
//                                 'pwdpinfos_id' => $pwdpinfo->id,
//                                 'pspa' => '1'
//                             ]
//                         );
//                     }
//                 } else {
//                     Concessionstats::updateOrCreate(
//                         ['user_id' => $user_id],
//                         [
//                             'pwdpinfos_id' => $pwdpinfo->id,
//                             'pspa' => '0
//                             '
//                         ]
//                     );
//                 }
//             } catch (\Throwable $th) {
//                 Concessionstats::updateOrCreate(
//                     ['user_id' => $user_id],
//                     [
//                         'pwdpinfos_id' => $pwdpinfo->id,
//                         'pspa' => '0
//                         '
//                     ]
//                 );
//             }
//             // end PSPA

//             // DRTC Start
//             $drtc = DB::select("SELECT * FROM formdrtcs left join pwdpinfos on formdrtcs.pwdpinfos_id = pwdpinfos.id
//             where cnic ='$cnic' and status1 = 'Recommended' and remarkd is not null");

//             if (empty($drtc)) {
//                 Concessionstats::updateOrCreate(
//                     ['user_id' => $user_id],
//                     [
//                         'pwdpinfos_id' => $pwdpinfo->id,
//                         'drtc' => '0'
//                     ]
//                 );
//             } else {
//                 foreach ($drtc as $key => $drt) {
//                     $approveDate      =  substr($drt->md, 0, 10);
//                     $dt               = strtotime($approveDate);
//                     $till_date        =  date("Y-m-d", strtotime("+5 years", $dt));
//                     $userData         = DB::select("SELECT regnum,adistrict,aboard
//                     from assessmentreports
//                     LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
//                     where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");
//                     $drconcession = Concession::where('pwdpinfos_id', $pwdpinfo->id)
//                         ->where('applied_date', $approveDate)
//                         ->first();
//                     if ($drconcession) {
//                     } else {
//                         $drtc_concession                   = new Concession;
//                         $drtc_concession->pwdpinfos_id     = $pwdpinfo->id;
//                         $drtc_concession->pcrdp            = $userData[0]->regnum;
//                         $drtc_concession->cnic             = $cnic;
//                         $drtc_concession->servicename      = 'DRTC';
//                         $drtc_concession->status           = 'Active';
//                         $drtc_concession->fundtype         = 'Cash';
//                         $drtc_concession->fund             = $drt->remarkd;
//                         $drtc_concession->applied_date     = $approveDate;
//                         $drtc_concession->validtill_date   = $till_date;
//                         $drtc_concession->frequency        = '5 Years';
//                         $drtc_concession->adistrict        = $userData[0]->adistrict;
//                         $drtc_concession->aboard           = $userData[0]->aboard;
//                         $drtc_concession->save();
//                     }
//                     Concessionstats::updateOrCreate(
//                         ['user_id' => $user_id],
//                         [
//                             'pwdpinfos_id' => $pwdpinfo->id,
//                             'drtc' => 1
//                         ]
//                     );
//                 }
//             }
//             // END DRTC

//             // #enabled Start
//             $en_url        = "https://enabled.punjab.gov.pk/api/getorderproducts/{$cnic}";
//             $en_response   = Http::get($en_url);
//             if ($en_response->successful()) {
//                 $enabled_response = $en_response->json();
//                 if ($enabled_response['status'] == 200) {
//                     $en_fullname = $enabled_response['product'][0]['fullname'];
//                     $en_date = $enabled_response['product'][0]['date'];
//                     $en_total_product_fee = $enabled_response['product'][0]['total_product_fee'];
//                     $en_product = $enabled_response['product'][0]['product'];
//                     $en_cnic = $enabled_response['product'][0]['cnic'];
//                     // return response()->json($enabled_response['product'][0]);

//                     $userData         = DB::select("SELECT regnum,adistrict,aboard
//                     from assessmentreports
//                     LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
//                     where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");

//                     $enabled_approveDate      =  substr($en_date, 0, 10);
//                     $enabled_dt               = strtotime($enabled_approveDate);
//                     $enabled_till_date        =  date("Y-m-d", strtotime("+3 years", $enabled_dt));

//                     $pwdpinfos_id = $pwdpinfo->id; // Get the pwdpinfos_id

//                     // Find the concession record based on conditions
//                     $concession = Concession::where('pwdpinfos_id', $pwdpinfos_id)
//                         ->where('applied_date', $enabled_approveDate)
//                         ->first();

//                     if ($concession) {
//                     } else {
//                         // Create a new record
//                         $concession = new Concession();
//                         $concession->pwdpinfos_id = $pwdpinfos_id;
//                         $concession->pcrdp = $userData[0]->regnum;
//                         $concession->cnic = $cnic;
//                         $concession->servicename = '#Enabled';
//                         $concession->status = 'Active';
//                         $concession->fundtype = $en_product;
//                         $concession->fund = $en_total_product_fee;
//                         $concession->applied_date = $enabled_approveDate; // Set applied date
//                         $concession->validtill_date = $enabled_till_date; // Set valid till date
//                         $concession->frequency = '3 Years';
//                         $concession->adistrict = $userData[0]->adistrict; // Set adistrict
//                         $concession->aboard = $userData[0]->aboard; // Set aboard
//                         $concession->save(); // Save the new record
//                     }

//                     Concessionstats::updateOrCreate(
//                         ['user_id' => $user_id],
//                         [
//                             'pwdpinfos_id' => $pwdpinfo->id,
//                             'enabled' => 1
//                         ]
//                     );
//                 } else {
//                     Concessionstats::updateOrCreate(
//                         ['user_id' => $user_id],
//                         [
//                             'pwdpinfos_id' => $pwdpinfo->id,
//                             'enabled' => '0'
//                         ]
//                     );
//                 }
//             } else {
//                 Concessionstats::updateOrCreate(
//                     ['user_id' => $user_id],
//                     [
//                         'pwdpinfos_id' => $pwdpinfo->id,
//                         'enabled' => '0'
//                     ]
//                 );
//             }
//             sleep(3);
//             // #enabled End

//             // Bait-ul-Maal start
//             $bmconcess = DB::connection('mysql5')->select("SELECT
//                         t.reg_date,
//                         t.amount AS product_fee,
//                         c.name AS category_name
//                     FROM
//                         regforms AS t
//                     LEFT JOIN
//                         category_id AS c ON t.category = c.id
//                     WHERE t.cnic = $cnic AND t.comverify = 'Yes'
//             ");
//             if (empty($bmconcess)) {
//                 Concessionstats::updateOrCreate(
//                     ['user_id' => $user_id],
//                     [
//                         'pwdpinfos_id' => $pwdpinfo->id,
//                         'bm' => '0'
//                     ]
//                 );
//             } else {
//                 $i = 1;
//                 foreach ($bmconcess as $key => $bmcon) {

//                     $userData         = DB::select("SELECT regnum,adistrict,aboard
//                                             from assessmentreports
//                                             LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
//                                             where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");

//                     $bmcond_approveDate      =  substr($bmcon->reg_date, 0, 10);
//                     $bmcond_dt               = strtotime($bmcond_approveDate);
//                     $bmcond_till_date        =  date("Y-m-d", strtotime("+1 years", $bmcond_dt));

//                     $concession                   = new Concession;
//                     $concession->pwdpinfos_id     = $pwdpinfo->id;
//                     $concession->pcrdp            = $userData[0]->regnum;
//                     $concession->cnic             = $cnic;
//                     $concession->servicename      = 'Bait-ul-maal. ' . $bmcon->category_name;
//                     $concession->status           = 'Active';
//                     $concession->fundtype         = 'Cash';
//                     $concession->fund             = $bmcon->product_fee;
//                     $concession->applied_date     = $bmcond_approveDate;
//                     $concession->validtill_date   = $bmcond_till_date;
//                     $concession->frequency        = '1 Year';
//                     $concession->adistrict        = $userData[0]->adistrict;
//                     $concession->aboard           = $userData[0]->aboard;
//                     $concession->save();
//                     Concessionstats::updateOrCreate(
//                         ['user_id' => $user_id],
//                         [
//                             'pwdpinfos_id' => $pwdpinfo->id,
//                             'bm' => $i
//                         ]
//                     );
//                     $i++;
//                 }
//             }
//             // Bait-ul-Maal End

//             // PMTSCORE start
//             try {
//                 $pmtcount   = 1;
//                 $client     = new Client();
//                 $pwd        = Pwdpinfo::where('user_id', $user_id)->first();
//                 $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
//                     'headers' => [
//                         'Accept' => 'application/json',
//                         'Content-Type' => 'application/json',
//                     ],
//                 ]);
//                 $da         = json_decode($response->getBody(), true);
//                 $autho      = $da['token'];
//                 $client1    = new Client();
//                 $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
//                 $headers    =   [
//                     'Authorization' => 'Bearer ' . $autho,
//                     'Content-Type' => 'application/json',
//                 ];
//                 $response1 = $client1->post($url, [
//                     'headers' => $headers,
//                 ]);
//                 $userDataStatusCode = $response1->getStatusCode();
//                 if ($userDataStatusCode == 200) {
//                     $pmt                        = json_decode($response1->getBody(), true);
//                     $pmtcode                    = $pmt['pmT_SCALED'];

//                     $assessmentreport           = Pwdpinfo::find($pwd->id);
//                     $assessmentreport->pmtscore = $pmtcode;
//                     $assessmentreport->update();
//                     if ($pmtcode == 'Cnic does not exits') {
//                         $chk = 0;
//                     } else {
//                         $chk = 1;
//                     }
//                     Concessionstats::updateOrCreate(
//                         ['user_id' => $user_id],
//                         [
//                             'pwdpinfos_id'  => $pwdpinfo->id,
//                             'pmtscore'      => $chk
//                         ]
//                     );
//                 }
//             } catch (ClientException $e) {
//                 $response = $e->getResponse();
//                 $statusCode = $response->getStatusCode();
//                 Concessionstats::updateOrCreate(
//                     ['user_id' => $user_id],
//                     [
//                         'pwdpinfos_id'  => $pwdpinfo->id,
//                         'pmtscore'      => 0
//                     ]
//                 );
//             }

//             // PMTSCORE END
//         }
//         sleep(5);
//         return redirect('/api/allconcession');
//         } catch (\Throwable $th)
//         {
//         $securityKey    = config('services.messagepitb.securityKey');
//         $phoneNumbers = ['03170079997', '03490164823'];
//         $smsText = 'All Concessions API have any error, KIndly Check it...!';
//         foreach ($phoneNumbers as $dataNumber) {
//         $model  = array(
//           'phone_no'  => $dataNumber,
//           'sms_text'  => $smsText,
//           'sec_key' => $securityKey,
//           'sms_language'  => 'urdu'
//         );
//         $post_string    = http_build_query($model);
//         $url    = config('services.messagepitb.url');
//         $ch     = curl_init();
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
//         $securityKey = config('services.messagepitb.securityKey');
//         $post_string = http_build_query($model);
//         $curl_response = curl_exec($ch);
//         $gr = $curl_response;
//         $res_txt = json_decode($gr);
//     }
//     }
// }

public function allconcession(Request $request)
{
    try {
        $data = DB::select("SELECT users.id, pwdpinfos.cnic
                                FROM users
                                JOIN pwdpinfos ON pwdpinfos.user_id = users.id
                                LEFT JOIN model_has_roles ON model_has_roles.model_id = users.id
                                WHERE model_has_roles.role_id = 15
                                    AND pwdpinfos.cnic IS NOT NULL
                                    AND LENGTH(pwdpinfos.cnic) = 13
                                    AND pwdpinfos.cnic REGEXP '^[0-9]{13}$'
                                    AND SUBSTRING(pwdpinfos.cnic, 1, 1) <> '0'
                                    AND users.id NOT IN (SELECT user_id FROM concessionstats)
                                    LIMIT 10
                            ");
        foreach ($data as $cnic) {
            $user_id = $cnic->id;
            $cnic = $cnic->cnic;
            $pwdpinfo = pWdPinfo::where('user_id', $user_id)->first();
            $cstats = Concessionstats::where('user_id', $user_id)->first();
            $c = Concessionstats::updateOrCreate(
                ['user_id' => $user_id],
                [
                    'cnic' => $cnic,
                ]
            );
            // Zakat
            try {
                $client = new Client(['verify' => false]);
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
                            'contents' => $cnic,
                        ]
                    ]
                ];
                $res = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
                    'headers' => $headers,
                    'multipart' => $options['multipart']
                ]);
                $data = json_decode($res->getBody());
                if ($data->data == []) {
                    $c = Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'zakat' => '0'
                        ]
                    );
                } else {
                    $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard from pwdpinfos
                        left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                        where cnic ='$cnic'");
                    if (is_object($data->data)) {
                        $stack = [$data->data];
                        $stack = count($stack);
                    } else if (is_array($data->data)) {
                        $stack = $data->data;
                        $stack = count($stack);
                    } else {
                        $stack = $data->data;
                        $stack = count($stack);
                    }
                    try {
                        if (empty($pwd) || $pwd == '[]') {
                            for ($i = 1; $i < $stack; $i++) {
                                $concession = Concession::where('pwdpinfos_id', $pwdpinfo->id)
                                    ->where('applied_date', $data->data[$i - 1]->releases_guzara_allowance[0]->created_at)
                                    ->first();
                                if ($concession) {
                                } else {
                                    $concession = new Concession;
                                    $concession->pwdpinfos_id = $pwdpinfo->id;
                                    $concession->pcrdp = '';
                                    $concession->cnic = $cnic;
                                    $concession->servicename = 'Zakat';
                                    $concession->status = 'Active';
                                    $concession->fundtype = 'Cash';
                                    $concession->fund = $data->data[$i - 1]->amount;
                                    $concession->applied_date = $data->data[$i - 1]->releases_guzara_allowance[0]->created_at;
                                    $concession->validtill_date = $data->data[$i - 1]->releases_guzara_allowance[0]->complete_financial_year;
                                    $concession->frequency = 'One time in a year';
                                    $concession->adistrict = '';
                                    $concession->aboard = '';
                                    $concession->save();
                                }
                            }
                            Concessionstats::updateOrCreate(
                                ['user_id' => $user_id],
                                [
                                    'pwdpinfos_id' => $pwdpinfo->id,
                                    'zakat' => '1'
                                ]
                            );
                        } else {
                            for ($i = 1; $i < $stack; $i++) {
                                $concession = Concession::where('pwdpinfos_id', $pwdpinfo->id)
                                    ->where('applied_date', $data->data[$i - 1]->releases_guzara_allowance[0]->created_at)
                                    ->first();
                                if ($concession) {
                                } else {
                                    $concession = new Concession();
                                    $concession->pwdpinfos_id = $pwd[0]->id;
                                    $concession->pcrdp = '';
                                    $concession->cnic = $cnic;
                                    $concession->servicename = 'Zakat';
                                    $concession->status = 'Active';
                                    $concession->fundtype = 'Cash';
                                    $concession->fund = $data->data[$i - 1]->amount;
                                    $concession->applied_date = $data->data[$i - 1]->releases_guzara_allowance[0]->created_at;
                                    $concession->validtill_date = $data->data[$i - 1]->releases_guzara_allowance[0]->complete_financial_year;
                                    $concession->frequency = 'One time in a year';
                                    if (isset($pwd[0]->adistrict)) {
                                        $concession->adistrict = $pwd[0]->adistrict;
                                        $concession->aboard = $pwd[0]->aboard;
                                    } else {
                                        $concession->adistrict = '';
                                        $concession->aboard = '';
                                    }
                                    $concession->save();
                                }
                            }
                            Concessionstats::updateOrCreate(
                                ['user_id' => $user_id],
                                [
                                    'pwdpinfos_id' => $pwdpinfo->id,
                                    'zakat' => '1'
                                ]
                            );
                        }
                    } catch (\Throwable $th) {
                        sleep(3);
                        Concessionstats::updateOrCreate(
                            ['user_id' => $user_id],
                            [
                                'pwdpinfos_id' => $pwdpinfo->id,
                                'zakat' => '0'
                            ]
                        );
                    }
                }
            } catch (\Throwable $th) {
                sleep(3);
                Concessionstats::updateOrCreate(
                    ['user_id' => $user_id],
                    [
                        'pwdpinfos_id' => $pwdpinfo->id,
                        'zakat' => '0'
                    ]
                );
            }
            // end zakat
            // PSPA start
            $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard,adistrict
            from pwdpinfos
            left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
            where cnic ='$cnic'");
            try {
                $da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [
                    "Security_Key" => "5b32061159b30e12aa309052ae870e11",
                    "CNIC" => $cnic
                ])->json();
                if ($da['StatusCode'] == '002') {
                    if (empty($pwd) || $pwd == '[]') {
                        $concession = Concession::where('pwdpinfos_id', $pwd->id)
                            ->where('applied_date', $da['Details']['RegistrationDate'])
                            ->first();
                        if ($concession) {
                        } else {
                            $concession = new Concession();
                            $concession->pwdpinfos_id = $pwd->id;
                            $concession->pcrdp = '';
                            $concession->cnic = $cnic;
                            $concession->servicename = $da['Details']['ServiceName'];
                            $concession->status = 'Active';
                            $concession->fundtype = $da['Details']['BenefitType'];
                            $concession->fund = $da['Details']['BenefitAmount'];
                            $concession->applied_date = $da['Details']['RegistrationDate'];
                            $concession->validtill_date = $da['Details']['ServiceValidTillDate'];
                            $concession->frequency = $da['Details']['ServiceValidTillDate'];
                            $concession->adistrict = $da['Details']['District'];
                            $concession->aboard = '';
                            $concession->save();
                        }
                        Concessionstats::updateOrCreate(
                            ['user_id' => $user_id],
                            [
                                'pwdpinfos_id' => $pwdpinfo->id,
                                'pspa' => '1'
                            ]
                        );
                    } else {
                        $pwdpinfos_id = $pwd[0]->id;
                        $registrationDate = $da['Details']['RegistrationDate'];
                        $concession = Concession::where('pwdpinfos_id', $pwdpinfos_id)
                            ->where('applied_date', $registrationDate)
                            ->first();
                        if ($concession) {
                        } else {
                            $concession = new Concession();
                            $concession->pwdpinfos_id = $pwdpinfos_id;
                            $concession->pcrdp = $pwd[0]->regnum;
                            $concession->cnic = $cnic;
                            $concession->servicename = $da['Details']['ServiceName'];
                            $concession->status = 'Active';
                            $concession->fundtype = $da['Details']['BenefitType'];
                            $concession->fund = $da['Details']['BenefitAmount'];
                            $concession->applied_date = $registrationDate;
                            $concession->validtill_date = $da['Details']['ServiceValidTillDate'];
                            $concession->frequency = $da['Details']['ServiceValidTillDate'];
                            if (isset($pwd[0]->adistrict)) {
                                $concession->adistrict = $pwd[0]->adistrict;
                                $concession->aboard = $pwd[0]->aboard;
                            } else {
                                $concession->adistrict = '';
                                $concession->aboard = '';
                            }
                            $concession->save();
                        }
                        Concessionstats::updateOrCreate(
                            ['user_id' => $user_id],
                            [
                                'pwdpinfos_id' => $pwdpinfo->id,
                                'pspa' => '1'
                            ]
                        );
                    }
                } else {
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'pspa' => '0'
                        ]
                    );
                }
            } catch (\Throwable $th) {
                Concessionstats::updateOrCreate(
                    ['user_id' => $user_id],
                    [
                        'pwdpinfos_id' => $pwdpinfo->id,
                        'pspa' => '0'
                    ]
                );
            }
            // end PSPA
            // DRTC Start
            $drtc = DB::select("SELECT * FROM formdrtcs left join pwdpinfos on formdrtcs.pwdpinfos_id = pwdpinfos.id
            where cnic ='$cnic' and status1 = 'Recommended' and remarkd is not null");
            if (empty($drtc)) {
                Concessionstats::updateOrCreate(
                    ['user_id' => $user_id],
                    [
                        'pwdpinfos_id' => $pwdpinfo->id,
                        'drtc' => '0'
                    ]
                );
            } else {
                foreach ($drtc as $key => $drt) {
                    $approveDate = substr($drt->md, 0, 10);
                    $dt = strtotime($approveDate);
                    $till_date = date("Y-m-d", strtotime("+5 years", $dt));
                    $userData = DB::select("SELECT regnum,adistrict,aboard
                    from assessmentreports
                    LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                    where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");
                    $drconcession = Concession::where('pwdpinfos_id', $pwdpinfo->id)
                        ->where('applied_date', $approveDate)
                        ->first();
                    if ($drconcession) {
                    } else {
                        $drtc_concession = new Concession;
                        $drtc_concession->pwdpinfos_id = $pwdpinfo->id;
                        $drtc_concession->pcrdp = $userData[0]->regnum;
                        $drtc_concession->cnic = $cnic;
                        $drtc_concession->servicename = 'DRTC';
                        $drtc_concession->status = 'Active';
                        $drtc_concession->fundtype = 'Cash';
                        $drtc_concession->fund = $drt->remarkd;
                        $drtc_concession->applied_date = $approveDate;
                        $drtc_concession->validtill_date = $till_date;
                        $drtc_concession->frequency = '5 Years';
                        $drtc_concession->adistrict = $userData[0]->adistrict;
                        $drtc_concession->aboard = $userData[0]->aboard;
                        $drtc_concession->save();
                    }
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'drtc' => 1
                        ]
                    );
                }
            }
            // END DRTC
            // #enabled Start
            $en_url = "https://enabled.punjab.gov.pk/api/getorderproducts/{$cnic}";
            $en_response = Http::get($en_url);
            if ($en_response->successful()) {
                $enabled_response = $en_response->json();
                if ($enabled_response['status'] == 200) {
                    $en_fullname = $enabled_response['product'][0]['fullname'];
                    $en_date = $enabled_response['product'][0]['date'];
                    $en_total_product_fee = $enabled_response['product'][0]['total_product_fee'];
                    $en_product = $enabled_response['product'][0]['product'];
                    $en_cnic = $enabled_response['product'][0]['cnic'];
                    $userData = DB::select("SELECT regnum,adistrict,aboard
                    from assessmentreports
                    LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                    where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");
                    $enabled_approveDate = substr($en_date, 0, 10);
                    $enabled_dt = strtotime($enabled_approveDate);
                    $enabled_till_date = date("Y-m-d", strtotime("+3 years", $enabled_dt));
                    $pwdpinfos_id = $pwdpinfo->id;
                    $concession = Concession::where('pwdpinfos_id', $pwdpinfos_id)
                        ->where('applied_date', $enabled_approveDate)
                        ->first();
                    if ($concession) {
                    } else {
                        $concession = new Concession();
                        $concession->pwdpinfos_id = $pwdpinfos_id;
                        $concession->pcrdp = $userData[0]->regnum;
                        $concession->cnic = $cnic;
                        $concession->servicename = '#Enabled';
                        $concession->status = 'Active';
                        $concession->fundtype = $en_product;
                        $concession->fund = $en_total_product_fee;
                        $concession->applied_date = $enabled_approveDate;
                        $concession->validtill_date = $enabled_till_date;
                        $concession->frequency = '3 Years';
                        $concession->adistrict = $userData[0]->adistrict;
                        $concession->aboard = $userData[0]->aboard;
                        $concession->save();
                    }
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'enabled' => 1
                        ]
                    );
                } else {
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'enabled' => '0'
                        ]
                    );
                }
            } else {
                Concessionstats::updateOrCreate(
                    ['user_id' => $user_id],
                    [
                        'pwdpinfos_id' => $pwdpinfo->id,
                        'enabled' => '0'
                    ]
                );
            }
            sleep(3);
            // #enabled End
            // Bait-ul-Maal start
            $bmconcess = DB::connection('mysql5')->select("SELECT
                        t.reg_date,
                        t.amount AS product_fee,
                        c.name AS category_name
                    FROM
                        regforms AS t
                    LEFT JOIN
                        category_id AS c ON t.category = c.id
                    WHERE t.cnic = $cnic AND t.comverify = 'Yes'
            ");
            if (empty($bmconcess)) {
                Concessionstats::updateOrCreate(
                    ['user_id' => $user_id],
                    [
                        'pwdpinfos_id' => $pwdpinfo->id,
                        'bm' => '0'
                    ]
                );
            } else {
                $i = 1;
                foreach ($bmconcess as $key => $bmcon) {
                    $userData = DB::select("SELECT regnum,adistrict,aboard
                                            from assessmentreports
                                            LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                                            where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");
                    $bmcond_approveDate = substr($bmcon->reg_date, 0, 10);
                    $bmcond_dt = strtotime($bmcond_approveDate);
                    $bmcond_till_date = date("Y-m-d", strtotime("+1 years", $bmcond_dt));
                    $concession = new Concession;
                    $concession->pwdpinfos_id = $pwdpinfo->id;
                    $concession->pcrdp = $userData[0]->regnum;
                    $concession->cnic = $cnic;
                    $concession->servicename = 'Bait-ul-maal. ' . $bmcon->category_name;
                    $concession->status = 'Active';
                    $concession->fundtype = 'Cash';
                    $concession->fund = $bmcon->product_fee;
                    $concession->applied_date = $bmcond_approveDate;
                    $concession->validtill_date = $bmcond_till_date;
                    $concession->frequency = '1 Year';
                    $concession->adistrict = $userData[0]->adistrict;
                    $concession->aboard = $userData[0]->aboard;
                    $concession->save();
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'bm' => $i
                        ]
                    );
                    $i++;
                }
            }
            // Bait-ul-Maal End
            // PMTSCORE start
            try {
                $pwd = Pwdpinfo::where('user_id', $user_id)->first();
                $pmtResult = app(BispPmtService::class)->getPmtScore($pwd->cnic);
                if ($pmtResult['success']) {
                    $pmtcode = $pmtResult['pmt_score'];
                    $assessmentreport = Pwdpinfo::find($pwd->id);
                    $assessmentreport->pmtscore = $pmtcode;
                    $assessmentreport->update();
                    if ($pmtcode == 'Cnic does not exits') {
                        $chk = 0;
                    } else {
                        $chk = 1;
                    }
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'pmtscore' => $chk
                        ]
                    );
                }
            } catch (\Throwable $e) {
                Concessionstats::updateOrCreate(
                    ['user_id' => $user_id],
                    [
                        'pwdpinfos_id' => $pwdpinfo->id,
                        'pmtscore' => 0
                    ]
                );
            }
            // PMTSCORE END
        }
        sleep(5);
        return redirect('/api/allconcession');
    } catch (\Throwable $th) {
        $securityKey = config('services.messagepitb.securityKey');
        $phoneNumbers = ['03170079997', '03490164823'];
        $smsText = 'All Concessions API have any error, KIndly Check it...!';
        foreach ($phoneNumbers as $dataNumber) {
            $model = [
                'phone_no' => $dataNumber,
                'sms_text' => $smsText,
                'sec_key' => $securityKey,
                'sms_language' => 'urdu'
            ];
            $post_string = http_build_query($model);
            $url = config('services.messagepitb.url');

            // First cURL request
            $createdAt1 = now();
            DB::table('sms_logs')->insert([
                'phone_no' => $dataNumber,
                'message' => $smsText,
                'status' => 'pending',
                'error' => null,
                'created_at' => $createdAt1,
                'updated_at' => $createdAt1,
            ]);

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

            $recordIdentifier1 = [
                'phone_no' => $dataNumber,
                'created_at' => $createdAt1,
            ];

            if ($curl_error || !$curl_response) {
                DB::table('sms_logs')->where($recordIdentifier1)->update([
                    'status' => 'failed',
                    'error' => $curl_error ?: 'No response from API',
                    'updated_at' => now(),
                ]);
            } else {
                $res_txt = json_decode($curl_response, true);
                if ($res_txt && isset($res_txt['status']) && $res_txt['status'] === 'success') {
                    DB::table('sms_logs')->where($recordIdentifier1)->update([
                        'status' => 'sent',
                        'error' => null,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('sms_logs')->where($recordIdentifier1)->update([
                        'status' => 'failed',
                        'error' => $res_txt['message'] ?? 'Unknown error',
                        'updated_at' => now(),
                    ]);
                }
            }

            // Second cURL request (preserving original behavior)
            $createdAt2 = now();
            DB::table('sms_logs')->insert([
                'phone_no' => $dataNumber,
                'message' => $smsText,
                'status' => 'pending',
                'error' => null,
                'created_at' => $createdAt2,
                'updated_at' => $createdAt2,
            ]);

            $curl_response = curl_exec($ch);
            $curl_error = curl_error($ch);

            $recordIdentifier2 = [
                'phone_no' => $dataNumber,
                'created_at' => $createdAt2,
            ];

            if ($curl_error || !$curl_response) {
                DB::table('sms_logs')->where($recordIdentifier2)->update([
                    'status' => 'failed',
                    'error' => $curl_error ?: 'No response from API',
                    'updated_at' => now(),
                ]);
            } else {
                $res_txt = json_decode($curl_response, true);
                if ($res_txt && isset($res_txt['status']) && $res_txt['status'] === 'success') {
                    DB::table('sms_logs')->where($recordIdentifier2)->update([
                        'status' => 'sent',
                        'error' => null,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('sms_logs')->where($recordIdentifier2)->update([
                        'status' => 'failed',
                        'error' => $res_txt['message'] ?? 'Unknown error',
                        'updated_at' => now(),
                    ]);
                }
            }

            curl_close($ch);
        }
    }
}


}
