<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Models\HcAccounts;
use App\Models\AccountTransactions;
use App\Models\HcbopInquiry;
use App\Models\HcbopinquiryResponses;
use App\Models\HcbopRegistration;
use App\Models\HcbopResponse;
use App\Models\HcbopStats;
use App\Models\HcboptransResponses;
use App\Models\Hctopup;

class HCBOPScheduleTopUpS3 extends Command
{
    use UsesHcbopTopUpControl;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hcbop:schedule-topups3 {--date=} {--batch=} {--column=} {--controlled}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Handles HCBOP registration top-ups';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $filters = $this->resolveTopUpFilters(3, '2026-07-03(2)', 'Batch-1');
        if ($filters === null) {
            return Command::SUCCESS;
        }
        $dateFilter = self::escapeSqlLiteral($filters['date']);
        $batchFilter = self::escapeSqlLiteral($filters['batch']);
        $dateColumn = $filters['date_column'];
        $controlled = $filters['controlled'];

//         $sql = "SELECT hcbop_topups.pwdpinfos_id, hcbop_registrations.cnic, hcbop_registrations.phone, hc_accounts.account_no, fund_transactions.transfer_amount, fund_transactions.transaction_no
//             FROM hcbop_registrations
//             JOIN hcbop_topups ON hcbop_topups.registrations_id = hcbop_registrations.id
//             JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_topups.pwdpinfos_id
//             JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcbop_topups.pwdpinfos_id
//             WHERE fund_transactions.pwdpinfos_id not in (select pwdpinfos_id from hcbopinquiry_responses)
//             AND hcbop_registrations.soft_del IS NULL
//             AND hc_accounts.account_no IS NOT NULL and hcbop_topups.soft_del is null
//             and hcbop_topups.director_verification = '1' 
//             and hcbop_topups.verification_date = '2025-01-07'
// -- and hcbop_topups.pwdpinfos_id in  (202038,
// -- 209180)
//             ORDER BY hcbop_registrations.id ASC 
//             -- LIMIT 1;
//             ";
        $sql = $this->buildScheduleTopUpCandidateSql(3, $dateColumn, $dateFilter, $batchFilter);

        $pwdpinfos = DB::select($this->applyControlledPage($sql, $controlled));

     $count = count($pwdpinfos);
        $this->logControlledBatchCount($controlled, $count);

// Output the count
                                                                                            //   dd($count);
        // Shared token once; refresh only when expired. Mock mode skips real BOP.
        $access_token = \App\Services\HcbopBopApiClient::getToken();

        foreach ($pwdpinfos as $pwdpinfos) {
            if ($this->shouldStopControlledTopUp($controlled)) {
                break;
            }
            $this->tickControlledProgress($controlled);

            $access_token = \App\Services\HcbopBopApiClient::getToken();
            $client = new Client();
            $headers = [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $access_token
            ];
            $date       = Carbon::now()->format('d/m/Y');
            $dateTime   = Carbon::now()->format('YmdHis');

            // InQuiry
            // 6 digit stan
            while (true) {
                $minLengt = 6;
                $maxLengt = 6;
                $randomLengt = rand($minLengt, $maxLengt);
                $stanInquiry = rand(pow(10, $randomLengt - 1), pow(10, $randomLengt) - 1);
                $stan_check = Hctopup::where('inquiry_stan', $stanInquiry)->exists();
                if ($stan_check) {
                    continue;
                } else {
                    Hctopup::create([
                        'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                        'cnic'         => $pwdpinfos->cnic,
                        'phone'        => $pwdpinfos->phone,
                        'inquiry_stan' => $stanInquiry,
                    ]);
                    break;
                }
            }
            // Generate retrieval reference number
            do {
                $in_retrieval_ref_no = "SWHC" . rand(1000000000, 9999999999); // 10-digit reference number
                $in_retrieval_ref_no_check = Hctopup::where('inquiry_retrieval_Reference_Number', $in_retrieval_ref_no)->exists();
            } while ($in_retrieval_ref_no_check);
            $url_type       = 'REGISTRATION_INQUIRY';
            $bodyInQuiry = [
                "Channel"          => "BLB",
                "RequestDate"      => $date,
                "Stan"             => $stanInquiry,
                "Prefix"           => "0214",
                "Product"          => "SWHC",
                "URLType"          => $url_type,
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
                        "Value" => "$in_retrieval_ref_no",
                        "MappingName" => " Retrieval Reference Number "
                    ],
                    [
                        "Key" => "Transaction Type",
                        "Value" => "RWCR",
                        "MappingName" => " Transaction Type "
                    ],
                    [
                        "Key" => "IsOriginalCnicSeen",
                        "Value" => "True",
                        "MappingName" => " IsOriginalCnicSeen "
                    ],
                    [
                        "Key" => "Segment ID",
                        "Value" => "SWHC",
                        "MappingName" => "Segment ID"
                    ]
                ]
            ];
            $clientInquiry = new Client();
            $headers = [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $access_token,
            ];

            // Inquiry always runs (no skip)
            $responseBodyInquiry = \App\Services\HcbopBopApiClient::inquiry($bodyInQuiry, (string) $pwdpinfos->account_no);
              echo "Inquiry Check, ".$pwdpinfos->pwdpinfos_id."\n";
            // print_r($responseBodyInquiry);
            // echo "<br>";
            $responseCode                  = $responseBodyInquiry['responseCode'] ?? null;
            $responseMessage               = $responseBodyInquiry['responseMessage'] ?? '';
            $retrieval_Reference_Number    = $responseBodyInquiry['retrieval_Reference_Number'] ?? '';
            $InQuiryAccount                = $responseBodyInquiry['data']['account'] ?? NULL;

            // Inquiry response always saved; stats.inquiry always increments (200 or error)
            $in_resp = new HcbopinquiryResponses();
            $in_resp->pwdpinfos_id                  = $pwdpinfos->pwdpinfos_id;
            $in_resp->cnic                          = $pwdpinfos->cnic;
            $in_resp->responseCode                  = $responseCode;
            $in_resp->responseMessage               = $responseMessage;
            $in_resp->retrieval_Reference_Number    = $retrieval_Reference_Number;
            $in_resp->account_no                    = $InQuiryAccount;
            $in_resp->save();
            HcbopStats::updateOrCreate(
                ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                ['cnic' => $pwdpinfos->cnic]
            )->increment('inquiry', 1);
            if ($responseCode == '200') {
                // Process successful response
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                    [
                        'apicheck' => '3',
                    ]
                );
                $HcBopStats = HcbopStats::where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)->first();
                if ($pwdpinfos->transaction_no == ($HcBopStats->topup ?? null)) {

                } else {
                    // dd($pwdpinfos);
                    if (($responseBodyInquiry['data']['account'] ?? null) == $pwdpinfos->account_no) {
                        // Topup Start

                        while (true) {
                            $minLengt = 16;
                            $maxLengt = 16;
                            $randomLengt = rand($minLengt, $maxLengt);
                            $stan = rand(pow(10, $randomLengt - 1), pow(10, $randomLengt) - 1);
                            $stan_check = Hctopup::where('topup_stan', $stan)->exists();
                            if ($stan_check) {
                                continue;
                            } else {
                                Hctopup::create([
                                    'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                                    'cnic'         => $pwdpinfos->cnic,
                                    'phone'        => $pwdpinfos->phone,
                                    'topup_stan'   => $stan,
                                ]);
                                break;
                            }
                        }
                       $cnic =  $pwdpinfos->pwdpinfos_id;
              // Txn-3 se pehle: sirf valid success (200 + duplicate=0) = 2
              if ($this->countValidSuccessfulTopups($cnic) == 2){
                        $url_type_topUp       = 'TopUp';
                        $bodyTopup = [
                            "Channel"       => "BLB",
                            "RequestDate"   => $date,
                            "Stan"          => $stan,
                            "Prefix"        => "0214",
                            "Product"       => "SWHC",
                            "URLType"       => $url_type_topUp,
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
                                ],
                            ]
                        ];
                        $startTime = microtime(true);
                        $START     = now();
                        $topUpResult = \App\Services\HcbopBopApiClient::topUp($bodyTopup);
                        $TopUpResponse  = $topUpResult['body'];
                        $endTime        = microtime(true);
                        $END            = now();

                        // Calculate the total response time (in seconds)
                        $responseTime = $endTime - $startTime;

                        // Display the details
                        // echo "Request Time: " .$START. "<br>";
                        // echo "TopUp Request:<br>";
                        // print_r($bodyTopup);
                        echo "<br>";
                        // echo "TopUp Response:<br>";
                        // echo $responseTopUp->getBody() ."<br>";
                        // echo "Response Time: " .$END."<br>";

                        // echo "TopUp Response Time diff: " . $responseTime . " seconds<br>";
                          echo "Topup Response, ".($TopUpResponse->responseMessage ?? '')."\n";
                        $userDataStatusCode = $topUpResult['status'];
                        // usleep(500000);
                         $responseCode1                  = $TopUpResponse->responseCode ?? null;
                            $responseMessage1               = $TopUpResponse->responseMessage ?? '';
                            $retrieval_Reference_Number1    = $TopUpResponse->retrieval_Reference_Number ?? '';
                        $trans_resp = new HcboptransResponses();
                        $trans_resp->pwdpinfos_id                  = $pwdpinfos->pwdpinfos_id;
                        $trans_resp->cnic                          = $pwdpinfos->cnic;
                        $trans_resp->responseCode                  = $responseCode1;
                        $trans_resp->responseMessage               = $responseMessage1;
                        $trans_resp->retrieval_Reference_Number    = $retrieval_Reference_Number1;
                        $trans_resp->save();

                        if ($TopUpResponse->responseCode == '200') {
                            $HcbopStats = HcbopStats::updateOrCreate(
    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id], // Matching condition
    [
        'cnic' => $pwdpinfos->cnic,
    ]
)->increment('topup', 1); // Increment the 'topup' value by 1
                               
                        }
                    }
                    }
                }

                // End TopUp
            } else {
                echo 'no data';
            }
            // End InQuiry   

            echo 'done1';
          
        }
         
        echo 'done2';
    
        return Command::SUCCESS;
    }
}
