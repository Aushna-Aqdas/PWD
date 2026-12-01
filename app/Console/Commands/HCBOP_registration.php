<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\HcAccounts;
use App\Models\HcbopStats;
use DB;
use GuzzleHttp\Client;
use Carbon\Carbon;

class HCBOP_registration extends Command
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
        $pwdpinfosList = DB::table('hc_accounts')
                        ->leftJoin('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
                        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
                        ->leftJoin('btehsils', 'hc_accounts.tehsil', '=', 'btehsils.id')
                        ->where('directorverification', '1')
                        ->whereNotIn('hc_accounts.pwdpinfos_id', function($query) {
                            $query->select('pwdpinfos_id')
                                  ->from('hcbop_stats');
                        })
                        ->select('hc_accounts.cnic', 'pwdpinfos.phone', 'hc_accounts.name', 'hc_accounts.dob', 'hc_accounts.retrieval_ref_no', 'hc_accounts.father_spouse_name','pwdpinfos.nationality', 'hc_accounts.segment_id', 'bdistricts.name as district','btehsils.name as tehsil')
                        ->get();

        foreach ($pwdpinfosList as $pwdpinfos) {
                // PUSH TO BOP FOR Account Creation !
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'http://192.168.74.43:9741/Token',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => 'grant_type=password&Username=VTBOYVR3PT0%3D&Password=G%2Fqbm8QCGpok9oNcjTjtAXfn5yzEe43EFo6qAhMkeqU%3D',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/x-www-form-urlencoded'
                    ),
                ));
                $response = curl_exec($curl);
                curl_close($curl);
                $data = json_decode($response, true);
                $access_token = $data['access_token'];
                $client = new Client();
                $headers = [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer '.$access_token
                ];
                $date       = Carbon::now()->format('j/n/Y');
                $dateTime   = Carbon::now()->format('YmdHis');
                $body = [
                "Channel" => "BLB",
                        "RequestDate"   => $date,
                        "Stan"          => "220033",
                        "Prefix"        => "0214",
                        "Product"       => "SWHC",
                        "URLType"       => "REGISTRATION",
                        "RequestParams" => [
                            [
                                "Key" => "Mobile Number",
                                "Value" => $pwdpinfos->phone,
                                "MappingName" => "Mobile Number"
                            ],
                            [
                                "Key" => "CNIC",
                                "Value" => $pwdpinfos->cnic,
                                "MappingName" => "CNIC"
                            ],
                            [
                                "Key" => "Date Time",
                                "Value" => $dateTime,
                                "MappingName" => "Date Time"
                            ],
                            [
                                "Key" => "Retrieval Reference Number",
                                "Value" => $pwdpinfos->retrieval_ref_no,
                                "MappingName" => "Retrieval Reference Number"
                            ],
                            [
                                "Key" => "Name",
                                "Value" => $pwdpinfos->name,
                                "MappingName" => "Name"
                            ],
                            [
                                "Key" => "DOB",
                                "Value" => $pwdpinfos->dob,
                                "MappingName" => "DOB"
                            ],
                            [
                                "Key" => "FatherOrHusband_Name",
                                "Value" => $pwdpinfos->father_spouse_name,
                                "MappingName" => "FatherOrHusband_Name"
                            ],
                            [
                                "Key" => "Nationality",
                                "Value" => $pwdpinfos->nationality,
                                "MappingName" => "Nationality"
                            ],
                            [
                                "Key" => "PlaceOfBirth",
                                "Value" => $pwdpinfos->district,
                                "MappingName" => "PlaceOfBirth"
                            ],
                            [
                                "Key" => "Segment ID",
                                "Value" => "SWHC",
                                "MappingName" => "Segment ID"
                            ],
                            [
                                "Key" => "Province",
                                "Value" => "Punjab",
                                "MappingName" => "Province"
                            ],
                            [
                                "Key" => "District",
                                "Value" => $pwdpinfos->district,
                                "MappingName" => "District"
                            ],
                            [
                                "Key" => "Tehsil",
                                "Value" => $pwdpinfos->tehsil,
                                "MappingName" => "Tehsil"
                            ]
                        ]
                ];
                $response1 = $client->post('http://192.168.74.43:9741/api/BB/REGISTRATION', [
                    'headers' => $headers,
                    'json' => $body
                ]);
                $registration = json_decode($response1->getBody());
                $userDataStatusCode = $response1->getStatusCode();
                if ($userDataStatusCode == 200) 
                {   
                    $accountNo = $registration->data->accountNo;
                    $retrieval_Reference_Number = $registration->data->retrieval_Reference_Number;
                    $hc = HcAccounts::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'account_no'        => $accountNo,
                            'retrieval_ref_no'  => $retrieval_Reference_Number
                        ]
                    );
                    $c = HcbopStats::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'cnic'              => $pwdpinfos->cnic,
                            'registration'      => 1
                        ]
                    );
                    // return response()->json([
                    //     'message'   => 'BOP POST Successfully...!',
                    //     'data'      => $registration,
                    //     'status'    => 200  
                    // ], 200);
                } 
                else 
                {
                    $c = HcbopStats::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'cnic'  => $pwdpinfos->cnic,
                            'registration'      => 0
                        ]
                    );
                    // return response()->json([
                    //     'message'   => 'Data Is Not Post..!',
                    //     'data'      => [],
                    //     'status'    => 404  
                    // ], 404);
                }
            }
        }

}
