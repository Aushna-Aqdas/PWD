<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\HcAccounts;
use App\Models\HcbopStats;
use DB;
use GuzzleHttp\Client;
use Carbon\Carbon;

class HCBOP_topup extends Command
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
                        ->Join('fund_transactions', 'hc_accounts.pwdpinfos_id', '=', 'fund_transactions.pwdpinfos_id')
                        ->leftJoin('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
                        ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
                        ->leftJoin('btehsils', 'hc_accounts.tehsil', '=', 'btehsils.id')
                        ->where('directorverification', '1')
                        ->whereNotIn('hc_accounts.pwdpinfos_id', function($query) {
                            $query->select('pwdpinfos_id')
                                  ->from('hcbop_stats')->where('registration', '=', '1')->where('inquiry', '=', '1')->whereNull('topup');
                        })
                        ->select('hc_accounts.pwdpinfos_id','hc_accounts.cnic','fund_transactions.transfer_amount', 'pwdpinfos.phone', 'hc_accounts.','hc_accounts.account_no', 'hc_accounts.name', 'hc_accounts.dob', 'hc_accounts.father_spouse_name','pwdpinfos.nationality', 'hc_accounts.segment_id', 'bdistricts.name as district','btehsils.name as tehsil')
                        ->get();
        foreach ($pwdpinfosList as $pwdpinfos) {
                // PUSH TO BOP FOR Account TOPUP!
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
                    "RequestDate" => $date,
                    "Stan" => "220033",
                    "Prefix" => "0214",
                    "Product" => "SWHC",
                    "URLType" => "TopUp",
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
                            "Key" => "Segment ID",
                            "Value" => "SWHC",
                            "MappingName" => "Segment ID"
                        ],
                        [
                            "Key" => "AccountNo",
                            "Value" => $pwdpinfos->account_no,
                            "MappingName" => "AccountNo"
                        ],
                        [
                            "Key" => "Amount",
                            "Value" => $pwdpinfos->transfer_amount,
                            "MappingName" => "Amount"
                        ]
                    ]
                ];
                $response = $client->post('http://192.168.74.43:9741/api/BB/TopUp', [
                    'headers' => $headers,
                    'json' => $body
                ]);
                $top = json_decode($response->getBody());
                $userDataStatusCode = $response->getStatusCode();
                if ($userDataStatusCode == 200) 
                {
                    $c = HcbopStats::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'cnic'  => $pwdpinfos->cnic,
                            'topup'      => 1
                        ]
                    );
                    // return response()->json([
                    //     'message'   => 'BOP PWD INQUIRY Successfully...!',
                    //     'data'      => $top,
                    //     'status'    => 200  
                    // ], 200);
                } 
                else 
                {
                    $c = HcbopStats::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'cnic'  => $pwdpinfos->cnic,
                            'topup'      => 0
                        ]
                    );
                    // return response()->json([
                    //     'message'   => 'NO DATA...!',
                    //     'data'      => [],
                    //     'status'    => 404  
                    // ], 404);
                }
            }
}

}
