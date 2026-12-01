<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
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

class allconcession extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $data =  DB::select("SELECT users.id, pwdpinfos.cnic 
                                    FROM users
                                    JOIN pwdpinfos ON pwdpinfos.user_id = users.id
                                    LEFT JOIN model_has_roles ON model_has_roles.model_id = users.id
                                    WHERE model_has_roles.role_id = 15 
                                        -- AND pwdpinfos.cnic = '3520214480738'
                                        -- AND pwdpinfos.cnic = '3730310859758'
                                        AND pwdpinfos.cnic IS NOT NULL 
                                        AND LENGTH(pwdpinfos.cnic) = 13 
                                        AND pwdpinfos.cnic REGEXP '^[0-9]{13}$'
                                        AND SUBSTRING(pwdpinfos.cnic, 1, 1) <> '0'
                                        AND users.id NOT IN (SELECT user_id FROM concessionstats)
                                        LIMIT 10
                                ");
            
            foreach ($data as $cnic) {
                $user_id    = $cnic->id;
                $cnic       = $cnic->cnic;
                $pwdpinfo   = Pwdpinfo::where('user_id', $user_id)->first();
                $cstats     = Concessionstats::where('user_id', $user_id)->first();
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
                    $res    = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
                        'headers'   => $headers,
                        'multipart' => $options['multipart']
                    ]);
                    $data   = json_decode($res->getBody());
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
                                        $concession                 = new Concession;
                                        $concession->pwdpinfos_id   = $pwdpinfo->id;
                                        $concession->pcrdp          = '';
                                        $concession->cnic           = $cnic;
                                        $concession->servicename    = 'Zakat';
                                        $concession->status         = 'Active';
                                        $concession->fundtype       = 'Cash';
                                        $concession->fund           = $data->data[$i - 1]->amount;
                                        $concession->applied_date   = $data->data[$i - 1]->releases_guzara_allowance[0]->created_at;
                                        $concession->validtill_date = $data->data[$i - 1]->releases_guzara_allowance[0]->complete_financial_year;
                                        $concession->frequency      = 'One time in a year';
                                        $concession->adistrict      = '';
                                        $concession->aboard         = '';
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
                                        $concession                 = new Concession();
                                        $concession->pwdpinfos_id   = $pwd[0]->id;
                                        $concession->pcrdp          = '';
                                        $concession->cnic           = $cnic;
                                        $concession->servicename    = 'Zakat';
                                        $concession->status         = 'Active';
                                        $concession->fundtype       = 'Cash';
                                        $concession->fund           = $data->data[$i - 1]->amount;
                                        $concession->applied_date   = $data->data[$i - 1]->releases_guzara_allowance[0]->created_at;
                                        $concession->validtill_date = $data->data[$i - 1]->releases_guzara_allowance[0]->complete_financial_year;
                                        $concession->frequency      = 'One time in a year';
                                        if (isset($pwd[0]->adistrict)) {
                                            # code...
                                            $concession->adistrict      = $pwd[0]->adistrict;
                                            $concession->aboard         = $pwd[0]->aboard;
                                        } else {
                                            # code...
                                            $concession->adistrict      = '';
                                            $concession->aboard         = '';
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
                    // return $pwdpinfo;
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
                        "CNIC" =>  $cnic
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

                            $pwdpinfos_id = $pwd[0]->id; // Get the pwdpinfos_id
                            $registrationDate = $da['Details']['RegistrationDate'];
                            $concession = Concession::where('pwdpinfos_id', $pwdpinfos_id)
                                ->where('applied_date', $registrationDate)
                                ->first();

                            if ($concession) {
                            } else {
                                // Create a new record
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
                                'pspa' => '0
                                '
                            ]
                        );
                    }
                } catch (\Throwable $th) {
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id' => $pwdpinfo->id,
                            'pspa' => '0
                            '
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
                        $approveDate      =  substr($drt->md, 0, 10);
                        $dt               = strtotime($approveDate);
                        $till_date        =  date("Y-m-d", strtotime("+5 years", $dt));
                        $userData         = DB::select("SELECT regnum,adistrict,aboard
                        from assessmentreports
                        LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                        where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");
                        $drconcession = Concession::where('pwdpinfos_id', $pwdpinfo->id)
                            ->where('applied_date', $approveDate)
                            ->first();
                        if ($drconcession) {
                        } else {
                            $drtc_concession                   = new Concession;
                            $drtc_concession->pwdpinfos_id     = $pwdpinfo->id;
                            $drtc_concession->pcrdp            = $userData[0]->regnum;
                            $drtc_concession->cnic             = $cnic;
                            $drtc_concession->servicename      = 'DRTC';
                            $drtc_concession->status           = 'Active';
                            $drtc_concession->fundtype         = 'Cash';
                            $drtc_concession->fund             = $drt->remarkd;
                            $drtc_concession->applied_date     = $approveDate;
                            $drtc_concession->validtill_date   = $till_date;
                            $drtc_concession->frequency        = '5 Years';
                            $drtc_concession->adistrict        = $userData[0]->adistrict;
                            $drtc_concession->aboard           = $userData[0]->aboard;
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
                $en_url        = "https://enabled.punjab.gov.pk/api/getorderproducts/{$cnic}";
                $en_response   = Http::get($en_url);
                if ($en_response->successful()) {
                    $enabled_response = $en_response->json();
                    if ($enabled_response['status'] == 200) {
                        $en_fullname = $enabled_response['product'][0]['fullname'];
                        $en_date = $enabled_response['product'][0]['date'];
                        $en_total_product_fee = $enabled_response['product'][0]['total_product_fee'];
                        $en_product = $enabled_response['product'][0]['product'];
                        $en_cnic = $enabled_response['product'][0]['cnic'];
                        // return response()->json($enabled_response['product'][0]);

                        $userData         = DB::select("SELECT regnum,adistrict,aboard
                        from assessmentreports
                        LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                        where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");

                        $enabled_approveDate      =  substr($en_date, 0, 10);
                        $enabled_dt               = strtotime($enabled_approveDate);
                        $enabled_till_date        =  date("Y-m-d", strtotime("+3 years", $enabled_dt));

                        $pwdpinfos_id = $pwdpinfo->id; // Get the pwdpinfos_id

                        // Find the concession record based on conditions
                        $concession = Concession::where('pwdpinfos_id', $pwdpinfos_id)
                            ->where('applied_date', $enabled_approveDate)
                            ->first();

                        if ($concession) {
                        } else {
                            // Create a new record
                            $concession = new Concession();
                            $concession->pwdpinfos_id = $pwdpinfos_id;
                            $concession->pcrdp = $userData[0]->regnum;
                            $concession->cnic = $cnic;
                            $concession->servicename = '#Enabled';
                            $concession->status = 'Active';
                            $concession->fundtype = $en_product;
                            $concession->fund = $en_total_product_fee;
                            $concession->applied_date = $enabled_approveDate; // Set applied date
                            $concession->validtill_date = $enabled_till_date; // Set valid till date
                            $concession->frequency = '3 Years';
                            $concession->adistrict = $userData[0]->adistrict; // Set adistrict
                            $concession->aboard = $userData[0]->aboard; // Set aboard
                            $concession->save(); // Save the new record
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

                        $userData         = DB::select("SELECT regnum,adistrict,aboard
                                                from assessmentreports
                                                LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                                                where assessmentreports.pwdpinfos_id = '$pwdpinfo->id'");

                        $bmcond_approveDate      =  substr($bmcon->reg_date, 0, 10);
                        $bmcond_dt               = strtotime($bmcond_approveDate);
                        $bmcond_till_date        =  date("Y-m-d", strtotime("+1 years", $bmcond_dt));

                        $concession                   = new Concession;
                        $concession->pwdpinfos_id     = $pwdpinfo->id;
                        $concession->pcrdp            = $userData[0]->regnum;
                        $concession->cnic             = $cnic;
                        $concession->servicename      = 'Bait-ul-maal. ' . $bmcon->category_name;
                        $concession->status           = 'Active';
                        $concession->fundtype         = 'Cash';
                        $concession->fund             = $bmcon->product_fee;
                        $concession->applied_date     = $bmcond_approveDate;
                        $concession->validtill_date   = $bmcond_till_date;
                        $concession->frequency        = '1 Year';
                        $concession->adistrict        = $userData[0]->adistrict;
                        $concession->aboard           = $userData[0]->aboard;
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
                    $pwd        = Pwdpinfo::where('user_id', $user_id)->first();
                    $pmtResult  = app(BispPmtService::class)->getPmtScore($pwd->cnic);
                    if ($pmtResult['success']) {
                        $pmtcode                    = $pmtResult['pmt_score'];

                        $assessmentreport           = Pwdpinfo::find($pwd->id);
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
                                'pwdpinfos_id'  => $pwdpinfo->id,
                                'pmtscore'      => $chk
                            ]
                        );
                    }
                } catch (\Throwable $e) {
                    Concessionstats::updateOrCreate(
                        ['user_id' => $user_id],
                        [
                            'pwdpinfos_id'  => $pwdpinfo->id,
                            'pmtscore'      => 0
                        ]
                    );
                }

                // PMTSCORE END
            }
            sleep(5);
            return redirect('/api/allconcession');
        } catch (\Throwable $th) {
            $securityKey    = config('services.messagepitb.securityKey');
            $phoneNumbers = ['03170079997', '03490164823'];
            $smsText = 'All Concessions API have any error, KIndly Check it...!';
            foreach ($phoneNumbers as $dataNumber) {
                $model  = array(
                    'phone_no'  => $dataNumber,
                    'sms_text'  => $smsText,
                    'sec_key' => $securityKey,
                    'sms_language'  => 'urdu'
                );
                $post_string    = http_build_query($model);
                $url    = config('services.messagepitb.url');
                $ch     = curl_init();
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
                $securityKey = config('services.messagepitb.securityKey');
                $post_string = http_build_query($model);
                $curl_response = curl_exec($ch);
                $gr = $curl_response;
                $res_txt = json_decode($gr);
            }
        }
    }
}
