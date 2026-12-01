<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Assessmentreport;
use App\Models\Concession;
use App\Models\PWDConcession;
use App\Models\PWDConcessionCnic;
use App\Models\Pwdpinfo;
use App\Services\BispPmtService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use PhpParser\Node\Stmt\Catch_;

class BISPController extends Controller
{
    // PMT score
    public function PMTscore(Request $request)
    {
        $bispPmt = app(BispPmtService::class);
        $getAllCNIC         = Pwdpinfo::select('pwdpinfos.id')
        ->whereNull('pwdpinfos.pmtscore')
        ->pluck('pwdpinfos.id')
        ->toArray();

        foreach ($getAllCNIC as $cnic) {
            try {
                $pwd                        = Pwdpinfo::where('id', $cnic)->first();
                $pmtResult = $bispPmt->getPmtScore($pwd->cnic);
                if ($pmtResult['success']) {
                    $pmtcode                 = $pmtResult['pmt_score'];
                    $pwdpinfos               = Pwdpinfo::find($pwd->id);
                    $pwdpinfos->pmtscore     = $pmtcode;
                    $pwdpinfos->update();
                }
            } catch (\Throwable $e) {
                // keep going for remaining CNICs
            }
            usleep(50000);
        }
        return response()->json([
            'success' => "PMT Score Updated for PWD`s in Info",
            'status' => 200,
        ], 200);
    }

    /**
     * Test BISP NDEP GetPMT (live or mock).
     * Optional: ?scenario=zero|lt45|gt45|random|error|not_found (forces mock for this request)
     */
    public function testPmt(Request $request)
    {
        $cnic = preg_replace('/[^0-9]/', '', (string) $request->query('cnic', ''));
        if ($cnic === '') {
            return response()->json([
                'error' => 'cnic query param required',
                'examples' => [
                    'not_found' => '/api/bisp-pmt/test?cnic=4240130830730',
                    'lt45_live' => '/api/bisp-pmt/test?cnic=4240130830732',
                    'zero_mock' => '/api/bisp-pmt/test?cnic=1111111111111&scenario=zero',
                    'gt45_mock' => '/api/bisp-pmt/test?cnic=1111111111113&scenario=gt45',
                    'lt45_mock' => '/api/bisp-pmt/test?cnic=1111111111112&scenario=lt45',
                    'random_mock' => '/api/bisp-pmt/test?cnic=1111111111114&scenario=random',
                    'error_mock' => '/api/bisp-pmt/test?cnic=1111111111115&scenario=error',
                ],
            ], 422);
        }

        $scenario = $request->query('scenario');
        if (!empty($scenario)) {
            config([
                'services.bisp_ndep.mock' => true,
                'services.bisp_ndep.mock_scenario' => strtolower((string) $scenario),
            ]);
        }

        $result = app(BispPmtService::class)->getPmtScore($cnic);

        return response()->json([
            'mock' => app(BispPmtService::class)->mockEnabled(),
            'cnic' => $cnic,
            'result' => $result,
        ]);
    }
    // public function PMTscore(Request $request)
    // {
    //     $client = new Client();

    //     $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
    //         'headers' => [

    //             'Accept' => 'application/json',

    //             'Content-Type' => 'application/json',

    //         ],

    //     ]);

    //     $da = json_decode($response->getBody(), true);
    //     $autho = $da['token'];

    //     // ->whereBetween('pwdpinfos.id', [$start_index, $end_index])-
    //     $getAllCNIC         = Pwdpinfo::join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
    //         ->select('pwdpinfos.id')
    //         ->whereNotNull('assessmentreports.regn')
    //         ->whereNull('assessmentreports.pmtscore')
    //         ->pluck('pwdpinfos.id')
    //         ->toArray();

    //     foreach ($getAllCNIC as $cnic) {
    //         try {
    //             $pwd                        = Pwdpinfo::where('id', $cnic)->first();
    //             $client1 = new Client();
    //             $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC=' . $pwd->cnic;
    //             $headers = [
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
    //                 $assment                    = Assessmentreport::where('pwdpinfos_id', $pwd->id)->first();

    //                 $assessmentreport           = Assessmentreport::find($assment->id);
    //                 $assessmentreport->pmtscore = $pmtcode;
    //                 $assessmentreport->update();
    //             }
    //         } catch (ClientException $e) {
    //             $response = $e->getResponse();
    //             $statusCode = $response->getStatusCode();
    //             // $errorMessage = json_decode($response->getBody(), true)['message'];
    //         }
    //         usleep(50000);
    //     }
    //     return response()->json([
    //         'success' => "PMT Score Uploaded on Not Fit to Work PWD`s",
    //         'status' => 200,
    //     ], 200);
    // }
    // BISP data Store API For Concession
    public function BISPstore(Request $request, $start_index, $end_index)
    {
        $getAllCNIC         = Pwdpinfo::select('cnic')
            ->whereBetween('id', [$start_index, $end_index])
            ->pluck('cnic')
            ->toArray();
        $auth_endpoint      = "https://192.168.140.121:8081/api/Users/authenticate";
        $data               =   [
            'username' => 'pitb',
            'password' => 'pitb@training',
        ];
        $authjson_encode    = json_encode($data);
        $client             = new \GuzzleHttp\Client(['verify' => false]);
        $authresponse       = $client->request('POST', $auth_endpoint, [
            'headers' => [
                'Content-Type' => 'application/json',
                'HEADER_APP_KEY' => '28609840943e52ea320c7564ca759c9e698d',
                'HEADER_API_KEY' => 'f90553bef33d6c5018d23b8040e7f9c9',
            ],
            'body' => $authjson_encode,
        ]);

        $authBody           = $authresponse->getBody();
        $authstatusCode     = $authresponse->getStatusCode();
        if ($authstatusCode == 200) {
            $responseAuthArray  = json_decode($authBody, true);
            $auth_token         = $responseAuthArray['token'];
            $auth_token         = "Bearer " . $auth_token;
            foreach ($getAllCNIC as $cnic) {
                try {
                    $userDataEndpoint = "https://192.168.140.121:8081/api/Beneficiary/ProgramEnrollment?cnic=$cnic&searchby=RECEIVER_CNIC";
                    $userDataResponse = $client->request('GET', $userDataEndpoint, [
                        'headers' => [
                            'Authorization' => $auth_token,
                        ],
                    ]);
                    $userDataStatusCode = $userDataResponse->getStatusCode();
                    
                    if ($userDataStatusCode == 200) {
                        $userDataBody       = $userDataResponse->getBody();
                        $responseUserArray  = json_decode($userDataBody, true);
                        if ($responseUserArray[0]["benefits"] != null) {
                            $pwd = DB::table('pwdpinfos')
                                    ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                                    ->where('cnic', $responseUserArray[0]['benefitToCnic'])
                                    ->select('pwdpinfos.id as id', 'assessmentreports.regnum', 'assessmentreports.adistrict', 'assessmentreports.aboard')
                                    ->first();
                                    $applied_date                = $responseUserArray[0]["benefits"][0]["benefitValueDate"];
                                    $applied_date                = substr($applied_date, 0, 10);
                            $checkInConcession              = Concession::where('cnic', $cnic)->where('servicename', 'BISP')->count();
                            if ($checkInConcession == 0) {
                                $concession                  = new Concession();
                                $concession->pwdpinfos_id    = $pwd->id;
                                $concession->pcrdp           = $pwd->regnum;
                                $concession->cnic            = $cnic;
                                $concession->servicename     = 'BISP';
                                $concession->status          = 'Active';
                                $concession->fundtype        = 'Asset';
                                $concession->fund            = $responseUserArray[0]["benefits"][0]["benefitValue"];
                                $concession->applied_date    = $applied_date;
                                $concession->validtill_date  = $applied_date;
                                $concession->frequency       = $responseUserArray[0]["benefits"][0]["benefitPeriod"];
                                $concession->adistrict       = $pwd->adistrict;
                                $concession->aboard          = $pwd->aboard;
                                $concession->save();
                            }
                        }
                    }
                } catch (ClientException $e) {
                    $response = $e->getResponse();
                    $statusCode = $response->getStatusCode();
                    // $errorMessage = json_decode($response->getBody(), true)['message'];
                    // return "Error: $statusCode - $errorMessage";
                }
            }
           
        }
    }


    public function refreshPage()
    {
        // Redirect to the same action to refresh the page
        return redirect('/api/apiforallconcessions');
    }

    private function renderPage()
    {
        // HTML content of the page
        return '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>My Page</title>
        </head>
        <body>
            <h1>My Page Content</h1>
            <a href="/api/refreshPage">Refresh Page</a>
        </body>
        </html>';
    }

    public function apiforzakat(Request $request, $f,$t)
    {
        // try {
            ini_set('max_execution_time', 380);
            $data =  DB::select("SELECT cnic from pwdconcessioncnic where id between '$f' and '$t' AND zakat IS NULL");
            
            foreach ($data as $cnic) 
            {
                    $cnic = $cnic->cnic;
                    sleep(3);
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
                    // dd();
                    sleep(1);
                    if ($data->data == [] || isset( $data->data->cnic[0]) ) {
                        PWDConcessionCnic::updateOrCreate(
                            ['CNIC' => $cnic],
                            [
                                'CNIC'  => $cnic,
                                'zakat' => '2'
                            ]
                        );
                    } else {
                        
                        $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard from pwdpinfos 
                        left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id 
                        where cnic ='$cnic'"); 
                        try {
                            //code...
                            $c = count($data);
                            if(empty($pwd) || $pwd == '[]')
                            {
                                $concession                 = new PWDConcession;
                                $concession->pwdpinfos_id   = '2';
                                $concession->pcrdp          = '';
                                $concession->cnic           = $cnic;
                                $concession->servicename    = 'Zakat';
                                $concession->status         = 'Active';
                                $concession->fundtype       = 'Cash';
                                $concession->fund           = $data->data[$c-1]->amount;
                                $concession->applied_date   = $data->data[$c-1]->releases_guzara_allowance[0]->created_at;
                                $concession->validtill_date = $data->data[$c-1]->releases_guzara_allowance[0]->complete_financial_year;
                                $concession->frequency      = 'One time in a year';
                                $concession->adistrict      = '';
                                $concession->aboard         = '';
                                $concession->save();
                                PWDConcessionCnic::updateOrCreate(
                                    ['CNIC' => $cnic],
                                    [
                                        'CNIC'  => $cnic,
                                        'zakat' => '1'
                                    ]
                                );
                                sleep(3);
                            }
                            else
                            {
                                $concession                 = new PWDConcession;
                                $concession->pwdpinfos_id   = $pwd[0]->id;
                                $concession->pcrdp          = '';
                                $concession->cnic           = $cnic;
                                $concession->servicename    = 'Zakat';
                                $concession->status         = 'Active';
                                $concession->fundtype       = 'Cash';
                                $concession->fund           = $data->data[$c-1]->amount;
                                $concession->applied_date   = $data->data[$c-1]->releases_guzara_allowance[0]->created_at;
                                $concession->validtill_date = $data->data[$c-1]->releases_guzara_allowance[0]->complete_financial_year;
                                $concession->frequency      = 'One time in a year';
                                if (isset( $pwd[0]->adistrict)) {
                                    # code...
                                    $concession->adistrict      = $pwd[0]->adistrict;
                                    $concession->aboard         = $pwd[0]->aboard;
                                } else {
                                    # code...
                                    $concession->adistrict      = '';
                                    $concession->aboard         = '';
                                }
                                
                                $concession->save();
                                PWDConcessionCnic::updateOrCreate(
                                    ['CNIC' => $cnic],
                                    [
                                        'CNIC' => $cnic,
                                        'zakat' => '1'
                                    ]
                                );
                                sleep(3);
                            }
                        } catch (\Throwable $th) {
                            //throw $th;
                            if(empty($pwd) || $pwd == '[]')
                            {
                                $concession                 = new PWDConcession;
                                $concession->pwdpinfos_id   = '2';
                                $concession->pcrdp          = '';
                                $concession->cnic           = $cnic;
                                $concession->servicename    = 'Zakat';
                                $concession->status         = 'Active';
                                $concession->fundtype       = 'Cash';
                                $concession->fund           = $data->data->amount;
                                $concession->applied_date   = $data->data->releases_guzara_allowance[0]->created_at;
                                $concession->validtill_date = $data->data->releases_guzara_allowance[0]->complete_financial_year;
                                $concession->frequency      = 'One time in a year';
                                $concession->adistrict      = '';
                                $concession->aboard         = '';
                                $concession->save();
                                PWDConcessionCnic::updateOrCreate(
                                    ['CNIC' => $cnic],
                                    [
                                        'CNIC'  => $cnic,
                                        'zakat' => '1'
                                    ]
                                );
                                sleep(3);
                            }
                            else
                            {

                                $concession                 = new PWDConcession;
                                $concession->pwdpinfos_id   = $pwd[0]->id;
                                $concession->pcrdp          = '';
                                $concession->cnic           = $cnic;
                                $concession->servicename    = 'Zakat';
                                $concession->status         = 'Active';
                                $concession->fundtype       = 'Cash';
                                $concession->fund           = $data->data->amount;
                                $concession->applied_date   = $data->data->releases_guzara_allowance[0]->created_at;
                                $concession->validtill_date = $data->data->releases_guzara_allowance[0]->complete_financial_year;
                                $concession->frequency      = 'One time in a year';
                                if (isset( $pwd[0]->adistrict)) {
                                    # code...
                                    $concession->adistrict      = $pwd[0]->adistrict;
                                    $concession->aboard         = $pwd[0]->aboard;
                                } else {
                                    # code...
                                    $concession->adistrict      = '';
                                    $concession->aboard         = '';
                                }
                                
                                $concession->save();
                                PWDConcessionCnic::updateOrCreate(
                                    ['CNIC' => $cnic],
                                    [
                                        'CNIC' => $cnic,
                                        'zakat' => '1'
                                    ]
                                );
                                sleep(3);
                            }
                        }
                           
                    }
            }

        // } catch (\Throwable $th) {

        // }
        return 'Done for zakat';
    }

    public function apiforpspa(Request $request, $f,$t)
    {
        ini_set('max_execution_time', 380);
        $data =  DB::select("SELECT cnic from pwdconcessioncnic where id between '$f' and '$t' AND (pespa = '0' OR pespa IS NULL) ");
        foreach ($data as $cnic) 
        {
            $cnic = $cnic->cnic;
                 
            $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard,adistrict 
            from pwdpinfos 
            left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id 
            where cnic ='$cnic'"); 
            PWDConcessionCnic::updateOrCreate(
                ['CNIC' => $cnic],
                [
                    'CNIC' => $cnic,
                ]
            );
            $da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [
                "Security_Key" => "5b32061159b30e12aa309052ae870e11",
                "CNIC" =>  $cnic
            ])->json();
            if($da['StatusCode'] == '002'){
                if(empty($pwd) || $pwd == '[]')
                {
                    $concession = new PWDConcession;
                    $concession->pwdpinfos_id = '1';
                    $concession->pcrdp='';
                    $concession->cnic= $cnic;
                    $concession->servicename=$da['Details']['ServiceName'];
                    $concession->status='Active';
                    $concession->fundtype=$da['Details']['BenefitType'];
                    $concession->fund=$da['Details']['BenefitAmount'];
                    $concession->applied_date=$da['Details']['RegistrationDate'];
                    $concession->validtill_date=$da['Details']['ServiceValidTillDate'];
                    $concession->frequency=$da['Details']['ServiceValidTillDate'];
                    $concession->adistrict=$da['Details']['District'];
                    $concession->aboard='';
                    $concession->save();

                        PWDConcessionCnic::updateOrCreate(
                            ['CNIC' => $cnic],
                            [
                                'CNIC' => $cnic,
                                'pespa' => '1'
                            ]
                        );
                }
                else
                {
                    $concession = new PWDConcession;
                    $concession->pwdpinfos_id  = $pwd[0]->id;
                    $concession->pcrdp       =$pwd[0]->regnum;
                    $concession->cnic= $cnic;
                    $concession->servicename=$da['Details']['ServiceName'];
                    $concession->status='Active';
                    $concession->fundtype=$da['Details']['BenefitType'];
                    $concession->fund=$da['Details']['BenefitAmount'];
                    $concession->applied_date=$da['Details']['RegistrationDate'];
                    $concession->validtill_date=$da['Details']['ServiceValidTillDate'];
                    $concession->frequency=$da['Details']['ServiceValidTillDate'];
                    if (isset( $pwd[0]->adistrict)) {
                        # code...
                        $concession->adistrict      = $pwd[0]->adistrict;
                        $concession->aboard         = $pwd[0]->aboard;
                    } else {
                        # code...
                        $concession->adistrict      = '';
                        $concession->aboard         = '';
                    }
                    $concession->save();
                    PWDConcessionCnic::updateOrCreate(
                        ['CNIC' => $cnic],
                        [
                            'CNIC' => $cnic,
                            'pespa' => '1'
                        ]
                    );
                }
            }
            else{
                PWDConcessionCnic::updateOrCreate(
                    ['CNIC' => $cnic],
                    [
                        'CNIC'  => $cnic,
                        'pespa' => '2'
                    ]
                );
            }
        }
        return 'Done for pspa';
    }

    public function apiforallconcessions(Request $request)

    {
        echo $this->renderPage();
        // , $start_index , $end_index
        // Fetch List of pwd
            $data = DB::SELECT("SELECT cnic
                FROM pwdpinfos 
                left join assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
                left join docforms on docforms.pwdpinfos_id = pwdpinfos.id
                where (pwdpinfos.pmtscore IS NOT NULL 
                        AND pwdpinfos.pmtscore != '0' 
                        AND pwdpinfos.pmtscore != 'Cnic does not exits' 
                        AND pwdpinfos.pmtscore >= -10 AND pwdpinfos.pmtscore <= 37)
                    AND cnic not in (select CNIC FROM pwdconcessioncnic)
                    AND regn IS NOT NULL
                    AND fittowork = 'No'
                ");
        foreach ($data as $cnic) {
            $cnic = $cnic->cnic;
            $exists = PWDConcessionCnic::where('cnic', $cnic)->exists();
            if ($exists) {
                # code...
            } else {
                # code...
                // PSPA START
           
        // PSPA END

        // Zakat Start
        // Zakat end

        // DRTC START
        $userData = DB::select("SELECT pwdpinfos.id, cnic,regnum,aboard,adistrict from pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id where cnic ='$cnic'"); 
        $drtc =  DB::select("SELECT formdrtcs.md,formdrtcs.remarkd from formdrtcs left join pwdpinfos on pwdpinfos.id = formdrtcs.pwdpinfos_id 
        where pwdpinfos.cnic = '$cnic' and formdrtcs.remarkd is not null and formdrtcs.status1 = 'Recommended'");
        if ($drtc == []) {
            # code...
        } else {
            $approveDate                  =  substr($drtc[0]->md, 0, 10);
            $dt                           = strtotime($approveDate);
            $till_date                    =  date("Y-m-d", strtotime("+5 years", $dt));
            $concession                   = new PWDConcession;
            $concession->pwdpinfos_id     = $userData[0]->id;
            $concession->pcrdp            = $userData[0]->regnum;
            $concession->cnic             = $userData[0]->cnic;
            $concession->servicename      = 'DRTC';
            $concession->status           = 'Active';
            $concession->fundtype         = 'Cash';
            $concession->fund             = $drtc[0]->remarkd;
            $concession->applied_date     = $approveDate;
            $concession->validtill_date   = $till_date;
            $concession->frequency        = '5 Years';
            if (isset( $userData[0]->adistrict)) {
                # code...
                $concession->adistrict      = $userData[0]->adistrict;
                $concession->aboard         = $userData[0]->aboard;
            } else {
                # code...
                $concession->adistrict      = '';
                $concession->aboard         = '';
            }
            $concession->save();
            PWDConcessionCnic::updateOrCreate(
                ['CNIC' => $cnic],
                [
                    'CNIC' => $cnic,
                    'drtc' => '1'
                ]
            );
        }
        // DRTC END

        // BM start
        $client1 = new Client();
        $url = 'https://bm.punjab.gov.pk/bmcheck/' . $cnic;
        $headers = [
            'Content-Type' => 'application/json',
        ];
        $response1 = $client1->get($url, [
            'headers' => $headers,
        ]);
        $BM = json_decode($response1->getBody(), true);
        if ($BM == []) {
            # code...
        } else {
            $concession                   = new PWDConcession;
            $concession->pwdpinfos_id     = $userData[0]->id;
            $concession->pcrdp            = $userData[0]->regnum;
            $concession->cnic             = $userData[0]->cnic;
            $concession->servicename      = 'Bait-ul-Maal';
            $concession->status           = 'Active';
            $concession->fundtype         = 'Cash';
            $concession->fund             = $BM[0]['amount'];
            $concession->applied_date     = $BM[0]['reg_date'];
            $concession->validtill_date   = $BM[0]['meeting_date'];
            $concession->frequency        = '5 Years';
            
            
            if (isset( $userData[0]->adistrict)) {
                # code...
                $concession->adistrict      = $userData[0]->adistrict;
                $concession->aboard         = $userData[0]->aboard;
            } else {
                # code...
                $concession->adistrict      = '';
                $concession->aboard         = '';
            }
            $concession->save();
            PWDConcessionCnic::updateOrCreate(
                ['CNIC' => $cnic],
                [
                    'CNIC' => $cnic,
                    'bm' => '1'
                ]
            );
        }
        sleep(3);
        }
        }
        // BM END
        return 'Done';
    }
    public function pspacheck($cnic)
    {
        $da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [

            "Security_Key" => "5b32061159b30e12aa309052ae870e11",
            "CNIC" =>  $cnic
        ])->json();
        return response()->json($da);
    }
    public function zakatcheck($cnic)
    {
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

        // Use $client->request instead of creating a new Request instance
        $res = $client->request('POST', 'https://zuis.punjab.gov.pk/api/beneficiary/list', [
            'headers' => $headers,
            'multipart' => $options['multipart']
        ]);

        $data = json_decode($res->getBody());
        return $data->data;
    }
    public function bispcheck($cnic)
    {
        $client     = new Client();
        $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $da      = json_decode($response->getBody(), true);
        $autho   = $da['token'];
        $client1 = new Client();
        $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC=' . $cnic;
        $headers = [
            'Authorization' => 'Bearer ' . $autho,
            'Content-Type' => 'application/json',
        ];
        $response1 = $client1->post($url, [
            'headers' => $headers,
        ]);
        $pmt = json_decode($response1->getBody(), true);
        return $pmt;
    }
    public function drtccheck($cnic)
    {

        $drtc =  DB::select("SELECT formdrtcs.md,formdrtcs.remarkd from formdrtcs left join pwdpinfos on pwdpinfos.id = formdrtcs.pwdpinfos_id where pwdpinfos.cnic = '$cnic' and formdrtcs.remarkd is not null and formdrtcs.status1 = 'Recommended'");
        return response()->json($drtc);
    }
    public function storeConcessionInBISP(Request $request, $start_index, $end_index)
    {
                // $getAllCNIC         = Pwdpinfo::select('cnic')
                //                         ->whereBetween('id', [$start_index, $end_index])
                //                         ->pluck('cnic')
                //                         ->toArray();
                $data               =   [
                    'username' => 'pitb',
                    'password' => 'pitb@training',
                ];
                $authjson_encode    = json_encode($data);
                
                $client             = new \GuzzleHttp\Client(['debug' =>false,'verify' => false,]);
                $auth_endpoint      = "https://192.168.140.121:8081/api/Users/authenticate";
                $authresponse       = $client->request('POST', $auth_endpoint, [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'body' => $authjson_encode,
                ]);
                $authBody           = $authresponse->getBody();
                $authstatusCode     = $authresponse->getStatusCode();
                return $authBody;
            if ($authstatusCode == 200) {
                $responseAuthArray  = json_decode($authBody, true);
                $auth_token         = $responseAuthArray['token'];
                $auth_token         = "Bearer " . $auth_token;
                // foreach ($getAllCNIC as $cnic) {
    
                    try {
                        $cnic = '1610199368255';
                        $userDataEndpoint = "https://192.168.140.121:8081/api/Beneficiary/ProgramEnrollment?cnic=$cnic&searchby=RECEIVER_CNIC";
                        $userDataResponse = $client->request('GET', $userDataEndpoint, [
                            'headers' => [
                                'Authorization' => $auth_token,
                            ],
                        ]);
                        $userDataStatusCode = $userDataResponse->getStatusCode();
                        
                        if ($userDataStatusCode == 200) {
                            $userDataBody       = $userDataResponse->getBody();
                            $responseUserArray  = json_decode($userDataBody, true);
                            $checkConcession    = Concession::where('cnic', $cnic)->where('servicename', '!=', 'BISP')->get(); 
                            // foreach ($checkConcession as $key => $value) {
                            //     if ($responseUserArray[0]["benefits"] != null) 
                            //     {
                            //         if (count($responseUserArray[0]["benefits"]) > 0) 
                            //         {
                            //             for ($i=0; $i < count($responseUserArray[0]["benefits"]); $i++) { 
                            //                 // if ($responseUserArray[0]["benefits"][$i]["assetCode"] ) {
                            //                 //     # code...
                            //                 // } else {
                            //                 //     # code...
                            //                 // }
                                            
                            //                 return response()->json([
                            //                     'success'=> "PMT Score Uploaded on Not Fit to Work PWD`s",
                            //                     'status' => $key. $value,
                            //                     'i++' => $i,
                            //                     'responseUserArray' => $responseUserArray,
                            //                 ], 200);
                            //             }
                            //         }
                            //     }
                                
                            // }
                            if ($responseUserArray[0]["benefits"] != null) {
                                $pwd = DB::table('pwdpinfos')
                                        ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                                        ->where('cnic', $responseUserArray[0]['benefitToCnic'])
                                        ->select('pwdpinfos.id as id', 'assessmentreports.regnum', 'assessmentreports.adistrict', 'assessmentreports.aboard')
                                        ->first();
                                        $applied_date                = $responseUserArray[0]["benefits"][0]["benefitValueDate"];
                                        $applied_date                = substr($applied_date, 0, 10);
                                $checkInConcession               = PWDConcession::where('cnic', $cnic)->where('servicename', 'BISP')->count();
                                if ($checkInConcession == 0) {
                                    $concession                  = new PWDConcession();
                                    $concession->pwdpinfos_id    = $pwd->id;
                                    $concession->pcrdp           = $pwd->regnum;
                                    $concession->cnic            = $cnic;
                                    $concession->servicename     = 'BISP';
                                    $concession->status          = 'Active';
                                    $concession->fundtype        = 'Asset';
                                    $concession->fund            = $responseUserArray[0]["benefits"][0]["benefitValue"];
                                    $concession->applied_date    = $applied_date;
                                    $concession->validtill_date  = $applied_date;
                                    $concession->frequency       = $responseUserArray[0]["benefits"][0]["benefitPeriod"];
                                    $concession->adistrict       = $pwd->adistrict;
                                    $concession->aboard          = $pwd->aboard;
                                    $concession->save();
                                }
                            }
                        }
                    } catch (ClientException $e) {
                        $response = $e->getResponse();
                        $statusCode = $response->getStatusCode();
                        // $errorMessage = json_decode($response->getBody(), true)['message'];
                        // return "Error: $statusCode - $errorMessage";
                    }
                }
                return response()->json([
                    'message' => 'BISP record save in concession table from pwdpinfos_id : '.$start_index .' to '.$end_index,
                    'status' => 200
                ], 200);
            // }
    }
}
