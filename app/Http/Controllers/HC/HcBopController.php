<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use App\Console\Commands\HCBOP_topup;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Validator;
use App\Models\HcAccounts;
use App\Models\AccountTransactions;
use App\Models\HcbopInquiry;
use App\Models\HcbopinquiryResponses;
use App\Models\HcbopRegistration;
use App\Models\HcbopResponse;
use App\Models\HcbopStats;
use App\Models\HcboptransResponses;
use App\Models\Hctopup;
use App\Models\HimmatVerification;
use App\Models\Pwdpinfo;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use App\Services\HcBopEligibleApplicantService;

class HcBopController extends Controller
{
    private array $generatedRetrievalRefNos = [];
    private array $generatedStans = [];

    private function getHcbopRegistrationToken(): array
    {
        $cachedToken = Cache::get('hcbop_registration_token');

        if ($cachedToken) {
            return $cachedToken;
        }

        $tokenData = (function () {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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

            return [
                'access_token' => $data['access_token'] ?? null,
                'issued_time' => $data['.issued'] ?? null,
                'expires_time' => $data['.expires'] ?? null,
            ];
        })();

        $cacheUntil = now()->addMinutes(3);

        if (!empty($tokenData['expires_time'])) {
            try {
                $cacheUntil = Carbon::parse($tokenData['expires_time'])->subSeconds(2);
            } catch (\Exception $e) {
                $cacheUntil = now()->addMinutes(3);
            }
        }

        if ($cacheUntil->lessThanOrEqualTo(now())) {
            $cacheUntil = now()->addSeconds(1);
        }

        Cache::put('hcbop_registration_token', $tokenData, $cacheUntil);

        return $tokenData;
    }

    // 1st BOP Registration
    // public function hcbopregistration(Request $request)
    // {
    //     //   abdurRehman share query
    //     $pwdpinfos = DB::table('hc_accounts')
    //         ->leftJoin('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
    //         ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
    //         ->leftJoin('btehsils', 'hc_accounts.tehsil', '=', 'btehsils.id')
    //         // ->where('directorverification', '1')
    //         ->whereIN('hc_accounts.id', [1, 2, 3, 4])
    //         ->whereNotIn('hc_accounts.pwdpinfos_id', function ($query) {
    //             $query->select('pwdpinfos_id')
    //                 ->from('hcbop_stats');
    //         })
    //         ->select(
    //             'hc_accounts.cnic',
    //             'pwdpinfos.phone',
    //             'hc_accounts.name',
    //             'hc_accounts.dob',
    //             'hc_accounts.father_spouse_name',
    //             'pwdpinfos.nationality',
    //             'hc_accounts.segment_id',
    //             'bdistricts.name as district',
    //             'btehsils.name as tehsil',
    //             'hc_accounts.pwdpinfos_id'
    //         )
    //         // ->take(5)
    //         ->get();

    //     foreach ($pwdpinfos as $pwdpinfos) {
    //         $url_type    = 'REGISTRATION';
    //         $date       = Carbon::now()->format('j/n/Y');
    //         $dateTime   = Carbon::now()->format('YmdHis');
    //         while (true) {
    //             $length               = rand(9, 14);
    //             $retrieval_ref_no     = rand(1 * pow(10, $length - 1), (pow(10, $length) - 1));
    //             $retrieval_ref_no_check = Hctopup::where('r_retrieval_Reference_Number', $retrieval_ref_no)->exists();
    //             if ($retrieval_ref_no_check) {
    //                 continue;
    //             } else {
    //                 Hctopup::updateOrCreate(
    //                     [
    //                         'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id
    //                     ],
    //                     [
    //                         'cnic'              => $pwdpinfos->cnic,
    //                         'phone'             => $pwdpinfos->phone,
    //                         'r_retrieval_Reference_Number' => $retrieval_ref_no,
    //                     ]
    //                 );
    //                 break;
    //             }
    //         }
    //         while (true) {
    //             $stan = rand(100000, 999999);
    //             $stan_check = Hctopup::where('stan', $stan)->exists();
    //             if ($stan_check) {
    //                 continue;
    //             } else {
    //                 Hctopup::updateOrCreate(
    //                     [
    //                         'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id
    //                     ],
    //                     [
    //                         'cnic'              => $pwdpinfos->cnic,
    //                         'phone'             => $pwdpinfos->phone,
    //                         'stan'              => $stan,
    //                     ]
    //                 );
    //                 break;
    //             }
    //         }
    //     }

    //     return 'Done For Register HC BOP';
    // }
    public function hcbopregistrations(Request $request)
    {
        // dd('za');
//    $sql = "
//     SELECT hcbop_registrations.*
//     FROM hcbop_registrations
//     JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
//     WHERE hcbop_registrations.pwdpinfos_id NOT IN (
//         SELECT pwdpinfos_id
//         FROM pwd.hcbop_responses
//     )
//     -- AND hcbop_registrations.id = '36104'
//     AND hcbop_registrations.soft_del IS NULL and bop_n_check is not null
//     ORDER BY hcbop_registrations.id ASC
//  limit 1
// ";
        $sql = "SELECT hcbop_registrations.*
FROM hcbop_registrations
 left join fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
LEFT JOIN pwd.hcbop_responses ON pwd.hcbop_responses.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
  join pwdpinfos on hcbop_registrations.pwdpinfos_id = pwdpinfos.id
WHERE pwd.hcbop_responses.pwdpinfos_id IS NULL
  AND hcbop_registrations.soft_del IS NULL
-- and (hcbop_registrations.id in ('91642'))
--   and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
--   and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
--  and temp_block is null
and hcbop_registrations.pwdpinfos_id in (select pwdpinfos_id from himmatcards where sed = '2')
AND LENGTH(hcbop_registrations.cnic) = 13
  AND LENGTH(hcbop_registrations.phone) = 11
  and  (hcbop_registrations.name is not null or hcbop_registrations.name not like 'null' or hcbop_registrations.name not like 'nill') and 
  (hcbop_registrations.cnicissue_date is not null or cnicissue_date != '')

ORDER BY rand() 
--         SELECT hcbop_registrations.*
-- FROM hcbop_registrations
-- JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
-- LEFT JOIN pwd.hcbop_responses ON pwd.hcbop_responses.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
--   join pwdpinfos on hcbop_registrations.pwdpinfos_id = pwdpinfos.id
-- WHERE pwd.hcbop_responses.pwdpinfos_id IS NULL
--   AND hcbop_registrations.soft_del IS NULL
-- -- and (hcbop_registrations.id in ('91642'))
--   and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
--   and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
--   and hcbop_registrations.pwdpinfos_id in (select pwdpinfos_id from himmatcards where sed is null)
--  and temp_block is null

-- ORDER BY hcbop_registrations.id ASC
       LIMIT 1
;";
$pwdpinfos = DB::select($sql);
        // dd($pwdpinfos);

$tokenData = $this->getHcbopRegistrationToken();
$access_token = $tokenData['access_token'];
$issued_time = $tokenData['issued_time'];
$expires_time = $tokenData['expires_time'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = $issued_time ? Carbon::parse($issued_time) : null;
            $expires_carbon = $expires_time ? Carbon::parse($expires_time) : null;


            // Calculate the time difference in seconds between issued and expires times

            foreach ($pwdpinfos as $pwdpinfos) {
                 $current_time = Carbon::now('GMT');
        // Convert the expiration time to a Carbon instance
        // $expires_time = Carbon::createFromFormat('D, d M Y H:i:s \G\M\T', 'Mon, 04 Sep 2024 16:31:45 GMT', 'GMT');
        // dd($current_time, $expires_time);

        // Check if the current time is greater than or equal to the expiration time
        if ($expires_carbon && $current_time->greaterThanOrEqualTo($expires_carbon->copy()->subSeconds(2))) {
            // Token has expired, regenerate the token
            Cache::forget('hcbop_registration_token');
            $tokenData = $this->getHcbopRegistrationToken();

            $access_token = $tokenData['access_token'];
            $issued_time = $tokenData['issued_time'];
            $expires_time = $tokenData['expires_time'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = $issued_time ? Carbon::parse($issued_time) : null;
            $expires_carbon = $expires_time ? Carbon::parse($expires_time) : null;

        }


                $client = new Client();
                $headers = [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $access_token
                ];
                $date       = Carbon::now()->format('d/m/Y');
                $dateTime   = Carbon::now()->format('YmdHis');
                $retrieval_ref_no = $this->generateUniqueRetrievalRefNo();
                Hctopup::create([
                    'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                    'cnic'         => $pwdpinfos->cnic,
                    'phone'        => $pwdpinfos->phone,
                    'r_retrieval_Reference_Number' => $retrieval_ref_no,
                ]);

                $stan = $this->generateUniqueStan();
                Hctopup::create([
                    'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                    'cnic'         => $pwdpinfos->cnic,
                    'phone'        => $pwdpinfos->phone,
                    'stan'         => $stan,
                ]);
                $url_type       = 'REGISTRATION';
                $body = [
                    "Channel"       => "BLB",
                    "RequestDate"   => $date,
                    "Stan"          => $stan,
                    "Prefix"        => "0214",
                    "Product"       => "SWHC",
                    "URLType"       => $url_type,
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
                            "Value" => "$retrieval_ref_no",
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
                            "Value" => $pwdpinfos->fatherorhusband_name,
                            "MappingName" => "FatherOrHusband_Name"
                        ],
                        [
                            "Key" => "Nationality",
                            "Value" => "PK",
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
                        ],
                        [
                            "Key" => "Address",
                            "Value" => $pwdpinfos->address,
                            "MappingName" => "Address"
                        ],
                        [
                  "Key" => "IssuanceDate",
                     "Value" => date("d/m/Y", strtotime($pwdpinfos->cnicissue_date)),
                  "MappingName" => "IssuanceDate"
              ],
                 [
                  "Key" => "BirthYear",
                     "Value" => date("Y", strtotime($pwdpinfos->dob)),
                  "MappingName" => "BirthYear"
              ],
                 [
                  "Key" => "Gender",
                     "Value" => $pwdpinfos->gender,
                  "MappingName" => "Gender"
              ]
              // , [
              //     "Key" => "SPED",
              //        "Value" => "Yes",
              //     "MappingName" => "SPED"
              // ]
                    ]
                ];
                $startTime = microtime(true);
                $START = now();
                $response1 = $client->post('http://172.16.112.109:10002/api/BB/REGISTRATION', [
                    'headers' => $headers,
                    'json' => $body
                ]);
                $registration = json_decode($response1->getBody());
                 $endTime = microtime(true);
                 $END = now();

// Calculate the total response time (in seconds)
$responseTime = $endTime - $startTime;

  // Display the details
// echo "Request Time: " .$START. "<br>";
echo "Request:<br>";
print_r($body);
echo "<br>";
echo "Response:<br>";
echo $response1->getBody(). "<br>";
// echo "Response Time: " .$END."<br>";

echo "Response Time diff: " . $responseTime . " seconds<br>";
                $userDataStatusCode = $response1->getStatusCode();
// usleep(500000);
usleep(5000000);

                    $hcresp = HcbopResponse::create([
                        'pwdpinfos_id'                  => $pwdpinfos->pwdpinfos_id,
                        'cnic'                          => $pwdpinfos->cnic,
                        'responseCode'                  => $registration->responseCode,
                        'responseMessage'               => $registration->responseMessage,
                        'retrieval_Reference_Number'    => $registration->retrieval_Reference_Number
                    ]);
                    if ($registration->responseCode == '200') {
                        # code...
                        $registration_retrieval_Reference_Number = $registration->retrieval_Reference_Number;
                        $accountNo = $registration->data->accountNo;
                        $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'retrieval_ref_no'      => $registration_retrieval_Reference_Number,
                                'account_no'            => $accountNo,
                                'apicheck' => '1',
                            ]
                        );


                        $HcbopStats = HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'  => $pwdpinfos->cnic,
                                'registration'      => 1
                            ]
                        );

                    }
                    else if ($registration->responseCode  == '400' && $registration->responseMessage == 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '1',
                            ]
                        );
                    }
                     else if ($registration->responseCode  == '400' && $registration->responseMessage != 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '400',
                            ]
                        );
                    }
                    else if ($registration->responseCode == '64') {
                    	$hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '64',
                            ]
                        );

                    } else {
                        # code...

                    }


            }
            return view('jodilkrtahai');
    }
public function hcbopregistrationsd(Request $request)
    {
        // dd('za');
   $sql = "
    SELECT hcbop_registrations.*
FROM hcbop_registrations
JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
LEFT JOIN pwd.hcbop_responses ON pwd.hcbop_responses.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
  join pwdpinfos on hcbop_registrations.pwdpinfos_id = pwdpinfos.id
WHERE pwd.hcbop_responses.pwdpinfos_id IS NULL
-- and hcbop_registrations.pwdpinfos_id in (578920)
  AND hcbop_registrations.soft_del IS NULL
  and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
  and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
   and hcbop_registrations.pwdpinfos_id in (select pwdpinfos_id from himmatcards where sed is null)
 and temp_block is null




ORDER BY rand()
-- ORDER BY hcbop_registrations.id desc
    LIMIT 1
";
//         $sql = "SELECT hcbop_registrations.*
// FROM hcbop_registrations
// JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id

//   join pwdpinfos on hcbop_registrations.pwdpinfos_id = pwdpinfos.id
// WHERE hcbop_registrations.cnic not in (Select cnic from hcbop_responses)
// and
//  hcbop_registrations.soft_del IS NULL
//   and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
//   and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
//   and hcbop_registrations.pwdpinfos_id in (Select pwdpinfos_id from hcbop_registrations_old)
//  and temp_block is null

// ORDER BY hcbop_registrations.id desc
//    LIMIT 1
// ;";
$pwdpinfos = DB::select($sql);
        // dd($pwdpinfos);

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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

            $access_token   = $data['access_token'];
            $issued_time    = $data['.issued'];
            $expires_time   = $data['.expires'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = Carbon::parse($issued_time);
            $expires_carbon = Carbon::parse($expires_time);


            // Calculate the time difference in seconds between issued and expires times

            foreach ($pwdpinfos as $pwdpinfos) {
                 $current_time = Carbon::now('GMT');
        // Convert the expiration time to a Carbon instance
        // $expires_time = Carbon::createFromFormat('D, d M Y H:i:s \G\M\T', 'Mon, 04 Sep 2024 16:31:45 GMT', 'GMT');
        // dd($current_time, $expires_time);

        // Check if the current time is greater than or equal to the expiration time
        if ($current_time->greaterThanOrEqualTo($expires_time)) {
            // Token has expired, regenerate the token
             $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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

            $access_token   = $data['access_token'];
            $issued_time    = $data['.issued'];
            $expires_time   = $data['.expires'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = Carbon::parse($issued_time);
            $expires_carbon = Carbon::parse($expires_time);

        }


                $client = new Client();
                $headers = [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $access_token
                ];
                $date       = Carbon::now()->format('d/m/Y');
                $dateTime   = Carbon::now()->format('YmdHis');
                while (true) {
                    $length               = rand(10, 10);
                    $retrieval_ref_no     = rand(1 * pow(10, $length - 1), (pow(10, $length) - 1));
                    $retrieval_ref_no     = "SWHC".$retrieval_ref_no;
                    $retrieval_ref_no_check = Hctopup::where('r_retrieval_Reference_Number', $retrieval_ref_no)->exists();
                    if ($retrieval_ref_no_check) {
                        continue;
                    } else {
                       Hctopup::updateOrCreate(
    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id], // Condition to check if the record exists
    [
        'cnic'                           => $pwdpinfos->cnic,
        'phone'                          => $pwdpinfos->phone,
        'r_retrieval_Reference_Number'   => $retrieval_ref_no,
    ]
);

                        break;
                    }
                }
                while (true) {
                    $stan = rand(100000, 999999);
                    $stan_check = Hctopup::where('stan', $stan)->exists();
                    if ($stan_check) {
                        continue;
                    } else {
                       Hctopup::updateOrCreate(
    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id], // Condition to check if the record exists
    [
        'cnic'                           => $pwdpinfos->cnic,
        'phone'                          => $pwdpinfos->phone,
        'r_retrieval_Reference_Number'   => $retrieval_ref_no,
    ]
);

                        break;
                    }
                }
                $url_type       = 'REGISTRATION';
                $body = [
                    "Channel"       => "BLB",
                    "RequestDate"   => $date,
                    "Stan"          => $stan,
                    "Prefix"        => "0214",
                    "Product"       => "SWHC",
                    "URLType"       => $url_type,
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
                            "Value" => "$retrieval_ref_no",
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
                            "Value" => $pwdpinfos->fatherorhusband_name,
                            "MappingName" => "FatherOrHusband_Name"
                        ],
                        [
                            "Key" => "Nationality",
                            "Value" => "PK",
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
                        ],
                        [
                            "Key" => "Address",
                            "Value" => $pwdpinfos->address,
                            "MappingName" => "Address"
                        ],
                        [
                  "Key" => "IssuanceDate",
                     "Value" => date("d/m/Y", strtotime($pwdpinfos->cnicissue_date)),
                  "MappingName" => "IssuanceDate"
              ],
                 [
                  "Key" => "BirthYear",
                     "Value" => date("Y", strtotime($pwdpinfos->dob)),
                  "MappingName" => "BirthYear"
              ],
                 [
                  "Key" => "Gender",
                     "Value" => $pwdpinfos->gender,
                  "MappingName" => "Gender"
              ]
                    ]
                ];
                $startTime = microtime(true);
                $START = now();
                $response1 = $client->post('http://172.16.112.109:10002/api/BB/REGISTRATION', [
                    'headers' => $headers,
                    'json' => $body
                ]);
                $registration = json_decode($response1->getBody());
                 $endTime = microtime(true);
                 $END = now();

// Calculate the total response time (in seconds)
$responseTime = $endTime - $startTime;

  // Display the details
// echo "Request Time: " .$START. "<br>";
echo "Request:<br>";
print_r($body);
echo "<br>";
echo "Response:<br>";
echo $response1->getBody(). "<br>";
// echo "Response Time: " .$END."<br>";

echo "Response Time diff: " . $responseTime . " seconds<br>";
                $userDataStatusCode = $response1->getStatusCode();
// usleep(500000);
usleep(5000000);

                    $hcresp = HcbopResponse::create([
                        'pwdpinfos_id'                  => $pwdpinfos->pwdpinfos_id,
                        'cnic'                          => $pwdpinfos->cnic,
                        'responseCode'                  => $registration->responseCode,
                        'responseMessage'               => $registration->responseMessage,
                        'retrieval_Reference_Number'    => $registration->retrieval_Reference_Number
                    ]);
                    if ($registration->responseCode == '200') {
                        # code...
                        $registration_retrieval_Reference_Number = $registration->retrieval_Reference_Number;
                        $accountNo = $registration->data->accountNo;
                        $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'retrieval_ref_no'      => $registration_retrieval_Reference_Number,
                                'account_no'            => $accountNo,
                                'apicheck' => '1',
                            ]
                        );


                        $HcbopStats = HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'  => $pwdpinfos->cnic,
                                'registration'      => 1
                            ]
                        );

                    }
                    else if ($registration->responseCode  == '400' && $registration->responseMessage == 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '1',
                            ]
                        );
                    }
                     else if ($registration->responseCode  == '400' && $registration->responseMessage != 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '400',
                            ]
                        );
                    }
                    else if ($registration->responseCode == '64') {
                        $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '64',
                            ]
                        );

                    } else {
                        # code...

                    }


            }
            return view('jodilkrtahai');
    }
public function hcbopregistrationsupdate(Request $request)
    {
        // dd('za');
//    $sql = "
//     SELECT hcbop_registrations.*
//     FROM hcbop_registrations
//     JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
//     WHERE hcbop_registrations.pwdpinfos_id NOT IN (
//         SELECT pwdpinfos_id
//         FROM pwd.hcbop_responses
//     )
//     -- AND hcbop_registrations.id = '36104'
//     AND hcbop_registrations.soft_del IS NULL and bop_n_check is not null
//     ORDER BY hcbop_registrations.id ASC
//  limit 1
// ";
        $sql = "SELECT h.*
FROM hcbop_registrations h
INNER JOIN hcbop_responsesupdate ru 
    ON ru.pwdpinfos_id = h.pwdpinfos_id
WHERE h.soft_del IS NULL

AND EXISTS (
    SELECT 1
    FROM himmatcards hc
    WHERE hc.pwdpinfos_id = h.pwdpinfos_id
    AND hc.sed is null
)

AND NOT EXISTS (
    SELECT 1
    FROM hcbop_responses r
    WHERE r.pwdpinfos_id = h.pwdpinfos_id
    AND r.processed = 1
)

AND CHAR_LENGTH(h.cnic) = 13
AND CHAR_LENGTH(h.phone) = 11
AND h.name IS NOT NULL
AND h.name NOT IN ('null', 'nill')
AND h.cnicissue_date IS NOT NULL
AND h.cnicissue_date != ''

ORDER BY rand() 
--         SELECT hcbop_registrations.*
-- FROM hcbop_registrations
-- JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
-- LEFT JOIN pwd.hcbop_responses ON pwd.hcbop_responses.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
--   join pwdpinfos on hcbop_registrations.pwdpinfos_id = pwdpinfos.id
-- WHERE pwd.hcbop_responses.pwdpinfos_id IS NULL
--   AND hcbop_registrations.soft_del IS NULL
-- -- and (hcbop_registrations.id in ('91642'))
--   and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
--   and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
--   and hcbop_registrations.pwdpinfos_id in (select pwdpinfos_id from himmatcards where sed is null)
--  and temp_block is null

-- ORDER BY hcbop_registrations.id ASC
        LIMIT 1
;";
$pwdpinfos = DB::select($sql);
         // dd($pwdpinfos);

$tokenData = $this->getHcbopRegistrationToken();
$access_token = $tokenData['access_token'];
$issued_time = $tokenData['issued_time'];
$expires_time = $tokenData['expires_time'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = $issued_time ? Carbon::parse($issued_time) : null;
            $expires_carbon = $expires_time ? Carbon::parse($expires_time) : null;


            // Calculate the time difference in seconds between issued and expires times

            foreach ($pwdpinfos as $pwdpinfos) {
                 $current_time = Carbon::now('GMT');
        // Convert the expiration time to a Carbon instance
        // $expires_time = Carbon::createFromFormat('D, d M Y H:i:s \G\M\T', 'Mon, 04 Sep 2024 16:31:45 GMT', 'GMT');
        // dd($current_time, $expires_time);

        // Check if the current time is greater than or equal to the expiration time
        if ($expires_carbon && $current_time->greaterThanOrEqualTo($expires_carbon->copy()->subSeconds(2))) {
            // Token has expired, regenerate the token
            Cache::forget('hcbop_registration_token');
            $tokenData = $this->getHcbopRegistrationToken();

            $access_token = $tokenData['access_token'];
            $issued_time = $tokenData['issued_time'];
            $expires_time = $tokenData['expires_time'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = $issued_time ? Carbon::parse($issued_time) : null;
            $expires_carbon = $expires_time ? Carbon::parse($expires_time) : null;

        }


                $client = new Client();
                $headers = [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $access_token
                ];
                $date       = Carbon::now()->format('d/m/Y');
                $dateTime   = Carbon::now()->format('YmdHis');
                $retrieval_ref_no = $this->generateUniqueRetrievalRefNo();
                Hctopup::create([
                    'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                    'cnic'         => $pwdpinfos->cnic,
                    'phone'        => $pwdpinfos->phone,
                    'r_retrieval_Reference_Number' => $retrieval_ref_no,
                ]);

                $stan = $this->generateUniqueStan();
                Hctopup::create([
                    'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                    'cnic'         => $pwdpinfos->cnic,
                    'phone'        => $pwdpinfos->phone,
                    'stan'         => $stan,
                ]);
                $url_type       = 'REGISTRATION';
                $body = [
                    "Channel"       => "BLB",
                    "RequestDate"   => $date,
                    "Stan"          => $stan,
                    "Prefix"        => "0214",
                    "Product"       => "SWHC",
                    "URLType"       => $url_type,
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
                            "Value" => "$retrieval_ref_no",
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
                            "Value" => $pwdpinfos->fatherorhusband_name,
                            "MappingName" => "FatherOrHusband_Name"
                        ],
                        [
                            "Key" => "Nationality",
                            "Value" => "PK",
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
                        ],
                        [
                            "Key" => "Address",
                            "Value" => $pwdpinfos->address,
                            "MappingName" => "Address"
                        ],
                        [
                  "Key" => "IssuanceDate",
                     "Value" => date("d/m/Y", strtotime($pwdpinfos->cnicissue_date)),
                  "MappingName" => "IssuanceDate"
              ],
                 [
                  "Key" => "BirthYear",
                     "Value" => date("Y", strtotime($pwdpinfos->dob)),
                  "MappingName" => "BirthYear"
              ],
                 [
                  "Key" => "Gender",
                     "Value" => $pwdpinfos->gender,
                  "MappingName" => "Gender"
              ]
              // , [
              //     "Key" => "SPED",
              //        "Value" => "Yes",
              //     "MappingName" => "SPED"
              // ]
                    ]
                ];
                $startTime = microtime(true);
                $START = now();
                $response1 = $client->post('http://172.16.112.109:10002/api/BB/REGISTRATION', [
                    'headers' => $headers,
                    'json' => $body
                ]);
                $registration = json_decode($response1->getBody());
                 $endTime = microtime(true);
                 $END = now();

// Calculate the total response time (in seconds)
$responseTime = $endTime - $startTime;

  // Display the details
// echo "Request Time: " .$START. "<br>";
echo "Request:<br>";
print_r($body);
echo "<br>";
echo "Response:<br>";
echo $response1->getBody(). "<br>";
// echo "Response Time: " .$END."<br>";

echo "Response Time diff: " . $responseTime . " seconds<br>";
                $userDataStatusCode = $response1->getStatusCode();
// usleep(500000);
usleep(5000000);

                  $hcresp = HcbopResponse::updateOrCreate(
    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id], // 👈 condition (unique)
    [
        'cnic'                       => $pwdpinfos->cnic,
        'responseCode'               => $registration->responseCode,
        'responseMessage'            => $registration->responseMessage,
        'retrieval_Reference_Number' => $registration->retrieval_Reference_Number,
        'processed' => 1
    ]
);
                    if ($registration->responseCode == '200') {
                        # code...
                        $registration_retrieval_Reference_Number = $registration->retrieval_Reference_Number;
                        $accountNo = $registration->data->accountNo;
                        $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'retrieval_ref_no'      => $registration_retrieval_Reference_Number,
                                'account_no'            => $accountNo,
                                'apicheck' => '1',
                            ]
                        );


                        $HcbopStats = HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'  => $pwdpinfos->cnic,
                                'registration'      => 1
                            ]
                        );

                    }
                    else if ($registration->responseCode  == '400' && $registration->responseMessage == 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '1',
                            ]
                        );
                    }
                     else if ($registration->responseCode  == '400' && $registration->responseMessage != 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '400',
                            ]
                        );
                    }
                    else if ($registration->responseCode == '64') {
                        $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '64',
                            ]
                        );

                    } else {
                        # code...

                    }


            }
             return view('jodilkrtahai');
    }

public function hcbopregistrationsupdatesped(Request $request)
    {
        // dd('za');
//    $sql = "
//     SELECT hcbop_registrations.*
//     FROM hcbop_registrations
//     JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
//     WHERE hcbop_registrations.pwdpinfos_id NOT IN (
//         SELECT pwdpinfos_id
//         FROM pwd.hcbop_responses
//     )
//     -- AND hcbop_registrations.id = '36104'
//     AND hcbop_registrations.soft_del IS NULL and bop_n_check is not null
//     ORDER BY hcbop_registrations.id ASC
//  limit 1
// ";
        $sql = "SELECT h.*
FROM hcbop_registrations h
INNER JOIN hcbop_responsesupdate ru 
    ON ru.pwdpinfos_id = h.pwdpinfos_id
WHERE h.soft_del IS NULL

AND EXISTS (
    SELECT 1
    FROM himmatcards hc
    WHERE hc.pwdpinfos_id = h.pwdpinfos_id
    AND hc.sed = '2'
)

AND NOT EXISTS (
    SELECT 1
    FROM hcbop_responses r
    WHERE r.pwdpinfos_id = h.pwdpinfos_id
    AND r.processed = 1
)

AND CHAR_LENGTH(h.cnic) = 13
AND CHAR_LENGTH(h.phone) = 11
AND h.name IS NOT NULL
AND h.name NOT IN ('null', 'nill')
AND h.cnicissue_date IS NOT NULL
AND h.cnicissue_date != ''

ORDER BY rand() 
--         SELECT hcbop_registrations.*
-- FROM hcbop_registrations
-- JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
-- LEFT JOIN pwd.hcbop_responses ON pwd.hcbop_responses.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
--   join pwdpinfos on hcbop_registrations.pwdpinfos_id = pwdpinfos.id
-- WHERE pwd.hcbop_responses.pwdpinfos_id IS NULL
--   AND hcbop_registrations.soft_del IS NULL
-- -- and (hcbop_registrations.id in ('91642'))
--   and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
--   and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
--   and hcbop_registrations.pwdpinfos_id in (select pwdpinfos_id from himmatcards where sed is null)
--  and temp_block is null

-- ORDER BY hcbop_registrations.id ASC
        LIMIT 1
;";
$pwdpinfos = DB::select($sql);
         // dd($pwdpinfos);

$tokenData = $this->getHcbopRegistrationToken();
$access_token = $tokenData['access_token'];
$issued_time = $tokenData['issued_time'];
$expires_time = $tokenData['expires_time'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = $issued_time ? Carbon::parse($issued_time) : null;
            $expires_carbon = $expires_time ? Carbon::parse($expires_time) : null;


            // Calculate the time difference in seconds between issued and expires times

            foreach ($pwdpinfos as $pwdpinfos) {
                 $current_time = Carbon::now('GMT');
        // Convert the expiration time to a Carbon instance
        // $expires_time = Carbon::createFromFormat('D, d M Y H:i:s \G\M\T', 'Mon, 04 Sep 2024 16:31:45 GMT', 'GMT');
        // dd($current_time, $expires_time);

        // Check if the current time is greater than or equal to the expiration time
        if ($expires_carbon && $current_time->greaterThanOrEqualTo($expires_carbon->copy()->subSeconds(2))) {
            // Token has expired, regenerate the token
            Cache::forget('hcbop_registration_token');
            $tokenData = $this->getHcbopRegistrationToken();

            $access_token = $tokenData['access_token'];
            $issued_time = $tokenData['issued_time'];
            $expires_time = $tokenData['expires_time'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = $issued_time ? Carbon::parse($issued_time) : null;
            $expires_carbon = $expires_time ? Carbon::parse($expires_time) : null;

        }


                $client = new Client();
                $headers = [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $access_token
                ];
                $date       = Carbon::now()->format('d/m/Y');
                $dateTime   = Carbon::now()->format('YmdHis');
                $retrieval_ref_no = $this->generateUniqueRetrievalRefNo();
                Hctopup::create([
                    'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                    'cnic'         => $pwdpinfos->cnic,
                    'phone'        => $pwdpinfos->phone,
                    'r_retrieval_Reference_Number' => $retrieval_ref_no,
                ]);

                $stan = $this->generateUniqueStan();
                Hctopup::create([
                    'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                    'cnic'         => $pwdpinfos->cnic,
                    'phone'        => $pwdpinfos->phone,
                    'stan'         => $stan,
                ]);
                $url_type       = 'REGISTRATION';
                $body = [
                    "Channel"       => "BLB",
                    "RequestDate"   => $date,
                    "Stan"          => $stan,
                    "Prefix"        => "0214",
                    "Product"       => "SWHC",
                    "URLType"       => $url_type,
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
                            "Value" => "$retrieval_ref_no",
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
                            "Value" => $pwdpinfos->fatherorhusband_name,
                            "MappingName" => "FatherOrHusband_Name"
                        ],
                        [
                            "Key" => "Nationality",
                            "Value" => "PK",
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
                        ],
                        [
                            "Key" => "Address",
                            "Value" => $pwdpinfos->address,
                            "MappingName" => "Address"
                        ],
                        [
                  "Key" => "IssuanceDate",
                     "Value" => date("d/m/Y", strtotime($pwdpinfos->cnicissue_date)),
                  "MappingName" => "IssuanceDate"
              ],
                 [
                  "Key" => "BirthYear",
                     "Value" => date("Y", strtotime($pwdpinfos->dob)),
                  "MappingName" => "BirthYear"
              ],
                 [
                  "Key" => "Gender",
                     "Value" => $pwdpinfos->gender,
                  "MappingName" => "Gender"
              ]
            //   , [
            //       "Key" => "SPED",
            //          "Value" => "Yes",
            //       "MappingName" => "SPED"
            //   ]
                    ]
                ];
                $startTime = microtime(true);
                $START = now();
                $response1 = $client->post('http://172.16.112.109:10002/api/BB/REGISTRATION', [
                    'headers' => $headers,
                    'json' => $body
                ]);
                $registration = json_decode($response1->getBody());
                 $endTime = microtime(true);
                 $END = now();

// Calculate the total response time (in seconds)
$responseTime = $endTime - $startTime;

  // Display the details
// echo "Request Time: " .$START. "<br>";
echo "Request:<br>";
print_r($body);
echo "<br>";
echo "Response:<br>";
echo $response1->getBody(). "<br>";
// echo "Response Time: " .$END."<br>";

echo "Response Time diff: " . $responseTime . " seconds<br>";
                $userDataStatusCode = $response1->getStatusCode();
// usleep(500000);
usleep(5000000);

                  $hcresp = HcbopResponse::updateOrCreate(
    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id], // 👈 condition (unique)
    [
        'cnic'                       => $pwdpinfos->cnic,
        'responseCode'               => $registration->responseCode,
        'responseMessage'            => $registration->responseMessage,
        'retrieval_Reference_Number' => $registration->retrieval_Reference_Number,
        'processed' => 1
    ]
);
                    if ($registration->responseCode == '200') {
                        # code...
                        $registration_retrieval_Reference_Number = $registration->retrieval_Reference_Number;
                        $accountNo = $registration->data->accountNo;
                        $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'retrieval_ref_no'      => $registration_retrieval_Reference_Number,
                                'account_no'            => $accountNo,
                                'apicheck' => '1',
                            ]
                        );


                        $HcbopStats = HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'  => $pwdpinfos->cnic,
                                'registration'      => 1
                            ]
                        );

                    }
                    else if ($registration->responseCode  == '400' && $registration->responseMessage == 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '1',
                            ]
                        );
                    }
                     else if ($registration->responseCode  == '400' && $registration->responseMessage != 'User data already exist.'){
                     $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '400',
                            ]
                        );
                    }
                    else if ($registration->responseCode == '64') {
                        $hc = HcAccounts::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [

                                'apicheck' => '64',
                            ]
                        );

                    } else {
                        # code...

                    }


            }
             return view('jodilkrtahai');
    }

    public function hcbopregistrationupdated(Request $request)
    {
        $pwdpinfos = DB::table('hcbop_registrations')
            ->leftJoin('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
            ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
            ->where('hc_accounts.apicheck', '=', '1')
            // ->where('hc_accounts.directorverification', '=', '1')
            ->where('hcbop_registrations.id', '<=', 20240)
            ->whereNull('hcbop_stats.registration')
            ->whereNull('hcbop_registrations.soft_del')
            ->select('hcbop_registrations.*')
            ->take(10)
            ->get();

        $accessTokenData = $this->fetchAccessToken();

        if (!$accessTokenData) {
            return response()->json(['error' => 'Unable to fetch access token'], 500);
        }

        foreach ($pwdpinfos as $info) {
            $retrievalRefNo = $this->generateUniqueRetrievalRefNo();
            $stan = $this->generateUniqueStan();

            $this->saveHctopupData($info, $retrievalRefNo, $stan);

            $registrationResponse = $this->sendRegistrationRequest($info, $retrievalRefNo, $stan, $accessTokenData['token']);

            if ($registrationResponse && $registrationResponse->responseCode == '200') {
                $this->saveSuccessfulRegistration($info, $registrationResponse);
            } else {
                $this->saveFailedRegistration($info, $registrationResponse->responseCode);
            }

            sleep(1); // Sleep between requests to avoid hitting the API too fast
        }

        return response()->json(["message" => "Process completed"], 200);
    }

    private function fetchAccessToken()
    {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'http://172.16.112.109:10002/Token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'grant_type=password&Username=VTBOYVR3PT0%3D&Password=G%2Fqbm8QCGpok9oNcjTjtAXfn5yzEe43EFo6qAhMkeqU%3D',
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $data = json_decode($response, true);
        if (isset($data['access_token'])) {
            return [
                'token' => $data['access_token'],
                'expires_in' => Carbon::parse($data['.expires'])->diffInSeconds(Carbon::parse($data['.issued']))
            ];
        }

        return null;
    }

    private function generateUniqueRetrievalRefNo()
    {
        do {
            $retrievalRefNo = "SWHC" . random_int(1000000000, 9999999999);
        } while (
            in_array($retrievalRefNo, $this->generatedRetrievalRefNos, true) ||
            Hctopup::where('r_retrieval_Reference_Number', $retrievalRefNo)->exists()
        );

        $this->generatedRetrievalRefNos[] = $retrievalRefNo;

        return $retrievalRefNo;
    }

    private function generateUniqueStan()
    {
        do {
            $stan = random_int(100000, 999999);
        } while (
            in_array($stan, $this->generatedStans, true) ||
            Hctopup::where('stan', $stan)->exists()
        );

        $this->generatedStans[] = $stan;

        return $stan;
    }

    private function saveHctopupData($info, $retrievalRefNo, $stan)
    {
        Hctopup::create([
            'pwdpinfos_id' => $info->pwdpinfos_id,
            'cnic' => $info->cnic,
            'phone' => $info->phone,
            'r_retrieval_Reference_Number' => $retrievalRefNo,
            'stan' => $stan,
        ]);
    }

    private function sendRegistrationRequest($info, $retrievalRefNo, $stan, $accessToken)
    {
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $accessToken,
        ];
        $date       = Carbon::now()->format('d/m/Y');
        $dateTime   = Carbon::now()->format('YmdHis');
        $body = [
            "Channel" => "BLB",
            "RequestDate" => Carbon::now()->format('d/m/Y'),
            "Stan" => $stan,
            "Prefix" => "0214",
            "Product" => "SWHC",
            "URLType" => "REGISTRATION",
            "RequestParams" => [
                [
                    "Key" => "Mobile Number",
                    "Value" => $info->phone,
                    "MappingName" => "Mobile Number"
                ],
                [
                    "Key" => "CNIC",
                    "Value" => $info->cnic,
                    "MappingName" => "CNIC"
                ],
                [
                    "Key" => "Date Time",
                    "Value" => $dateTime,
                    "MappingName" => "Date Time"
                ],
                [
                    "Key" => "Retrieval Reference Number",
                    "Value" => "$retrievalRefNo",
                    "MappingName" => "Retrieval Reference Number"
                ],
                [
                    "Key" => "Name",
                    "Value" => $info->name,
                    "MappingName" => "Name"
                ],
                [
                    "Key" => "DOB",
                    "Value" => $info->dob,
                    "MappingName" => "DOB"
                ],
                [
                    "Key" => "FatherOrHusband_Name",
                    "Value" => $info->fatherorhusband_name,
                    "MappingName" => "FatherOrHusband_Name"
                ],
                [
                    "Key" => "Nationality",
                    "Value" => "PK",
                    "MappingName" => "Nationality"
                ],
                [
                    "Key" => "PlaceOfBirth",
                    "Value" => $info->district,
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
                    "Value" => $info->district,
                    "MappingName" => "District"
                ],
                [
                    "Key" => "Tehsil",
                    "Value" => $info->tehsil,
                    "MappingName" => "Tehsil"
                ],
                [
                    "Key" => "Address",
                    "Value" => $info->address,
                    "MappingName" => "Address"
                ]
            ]
        ];

        $response = $client->post('http://172.16.112.109:10002/api/BB/REGISTRATION', [
            'headers' => $headers,
            'json' => $body
        ]);

        return json_decode($response->getBody());
    }

    private function saveSuccessfulRegistration($info, $registrationResponse)
    {
        HcbopResponse::create([
            'pwdpinfos_id' => $info->pwdpinfos_id,
            'cnic' => $info->cnic,
            'responseCode' => $registrationResponse->responseCode,
            'responseMessage' => $registrationResponse->responseMessage,
            'retrieval_Reference_Number' => $registrationResponse->retrieval_Reference_Number
        ]);

        HcAccounts::updateOrCreate(
            ['pwdpinfos_id' => $info->pwdpinfos_id],
            [
                'retrieval_ref_no' => $registrationResponse->retrieval_Reference_Number,
                'account_no' => $registrationResponse->data->accountNo,
                'apicheck' => '1',
            ]
        );

        HcbopStats::updateOrCreate(
            ['pwdpinfos_id' => $info->pwdpinfos_id],
            [
                'cnic' => $info->cnic,
                'registration' => 1,
            ]
        );
    }

    private function saveFailedRegistration($info, $responseCode)
    {
        // Initialize the status variable
        $status = null;

        // Fetch the current registration status from the database
        $currentStatus = HcbopStats::where('pwdpinfos_id', $info->pwdpinfos_id)->value('registration');

        // Determine the new status based on the response code and current status
        if ($responseCode == '200' || $responseCode == '400') {
            $status = 1;
        } elseif ($responseCode == '500' && $currentStatus != 1) {
            $status = 5;
        } elseif ($responseCode == '64' && $currentStatus != 1) {
            $status = 6;
        } else {
            // If none of the above conditions match, retain the current status
            $status = $currentStatus;
        }

        // Update the HcbopStats table with the new status
        HcbopStats::updateOrCreate(
            ['pwdpinfos_id' => $info->pwdpinfos_id],
            [
                'cnic'          => $info->cnic,
                'registration'  => $status,
            ]
        );
    }
    public function hcbopregistrationsinquiry(Request $request)
{
    $sql = "SELECT hr.*
FROM hcbop_registrations hr
LEFT JOIN hcbop_responses hres ON hres.pwdpinfos_id = hr.pwdpinfos_id
LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
WHERE hres.responseMessage = 'User data already exist.' and account_no is null
   and hr.temp_block is null 
   and hr.block_unblock is null 
   and ha.soft_del is null
   and hr.soft_del is null and hr.pwdpinfos_id not in ('235789')
   limit 1
    ";

    $pwdpinfos = DB::select($sql);
 // dd($pwdpinfos);
    // Token retrieval
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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

    // Handle missing access token or other errors
    if (!isset($data['access_token'])) {
        return response()->json(['error' => 'Unable to retrieve access token'], 500);
    }

    $access_token = $data['access_token'];
    $expires_time = Carbon::parse($data['.expires']);

    foreach ($pwdpinfos as $pwdpinfo) {
        $current_time = Carbon::now('GMT');

        // Check if token has expired and regenerate if needed
        if ($current_time->greaterThanOrEqualTo($expires_time)) {
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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
            echo $access_token;
            $expires_time = Carbon::parse($data['.expires']);
        }

        // Generate retrieval reference number
        do {
            $retrieval_ref_no = "SWHC" . rand(1000000000, 9999999999); // 10-digit reference number
            $retrieval_ref_no_check = Hctopup::where('r_retrieval_Reference_Number', $retrieval_ref_no)->exists();
        } while ($retrieval_ref_no_check);

        // Insert into Hctopup
        Hctopup::create([
            'pwdpinfos_id' => $pwdpinfo->pwdpinfos_id,
            'cnic'         => $pwdpinfo->cnic,
            'phone'        => $pwdpinfo->phone,
            'r_retrieval_Reference_Number' => $retrieval_ref_no,
        ]);

        // Generate stan (system trace audit number)
        do {
            $stan = rand(100000, 999999);
            $stan_check = Hctopup::where('stan', $stan)->exists();
        } while ($stan_check);

        // Prepare request body
        $date = Carbon::now()->format('d/m/Y');
        $dateTime = Carbon::now()->format('YmdHis');

        $body = [
            "Channel" => "BLB",
            "RequestDate" => $date,
            "Stan" => $stan,
            "Prefix" => "0214",
            "Product" => "SWHC",
            "URLType" => "REGISTRATION_INQUIRY",
            "RequestParams" => [
                ["Key" => "Mobile Number", "Value" => $pwdpinfo->phone, "MappingName" => "Mobile Number"],
                ["Key" => "CNIC", "Value" => $pwdpinfo->cnic, "MappingName" => "CNIC"],
                ["Key" => "Date Time", "Value" => $dateTime, "MappingName" => "Date Time"],
                ["Key" => "Retrieval Reference Number", "Value" => $retrieval_ref_no, "MappingName" => "Retrieval Reference Number"],
                ["Key" => "Transaction Type", "Value" => "RWCR", "MappingName" => "Transaction Type"],
                ["Key" => "IsOriginalCnicSeen", "Value" => "True", "MappingName" => "IsOriginalCnicSeen"],
                ["Key" => "Segment ID", "Value" => "SWHC", "MappingName" => "Segment ID"],
            ]
        ];

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $access_token,
        ];

        // Send the request to the API
        $response1 = $client->post('http://172.16.112.109:10002/api/BB/Inquiry', [
            'headers' => $headers,
            'json' => $body
        ]);

        // Handle the API response
        $responseBody = json_decode($response1->getBody()->getContents(), true);

        $responseCode = $responseBody['responseCode'] ?? null;
        $responseMessage = $responseBody['responseMessage'] ?? '';
echo $responseMessage;
        if ($responseCode == '200') {
            // Process successful response
            $accountNo = $responseBody['data']['account'];
            HcAccounts::updateOrCreate(
                ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                [
                    'retrieval_ref_no' => $retrieval_ref_no,
                    'account_no' => $accountNo,
                    'apicheck' => '1',
                ]
            );

            HcbopStats::updateOrCreate(
                ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                ['cnic' => $pwdpinfo->cnic, 'registration' => 1]
            );

        } else if ($responseCode == '400' && $responseMessage == 'User data already exist.') {
            // Handle existing user case
            HcAccounts::updateOrCreate(
                ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                ['apicheck' => '1']
            );

        } else if ($responseCode == '400') {
            // Other 400 error handling
            HcAccounts::updateOrCreate(
                ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                ['apicheck' => '400']
            );

        } else if ($responseCode == '64') {
            // Handle specific error 64
            HcAccounts::updateOrCreate(
                ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                ['apicheck' => '64']
            );
        }
        echo "queue";
    }
    echo "done";

    return view('jodilkrtahai');
}
public function wasifac(){
	 $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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

            $access_token   = $data['access_token'];
            $issued_time    = $data['.issued'];
            $expires_time   = $data['.expires'];
             // Convert issued and expires times to Carbon instances
            $issued_carbon  = Carbon::parse($issued_time);
            $expires_carbon = Carbon::parse($expires_time);


            // Calculate the time difference in seconds between issued and expires times


                 $current_time = Carbon::now('GMT');
        // Convert the expiration time to a Carbon instance
        // $expires_time = Carbon::createFromFormat('D, d M Y H:i:s \G\M\T', 'Mon, 04 Sep 2024 16:31:45 GMT', 'GMT');
        // dd($current_time, $expires_time);

        // Check if the current time is greater than or equal to the expiration time


                $client = new Client();
                $headers = [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $access_token
                ];
                $date       = Carbon::now()->format('d/m/Y');
                $dateTime   = Carbon::now()->format('YmdHis');

                    $length               = rand(10, 10);
                    $retrieval_ref_no     = rand(1 * pow(10, $length - 1), (pow(10, $length) - 1));
                    $retrieval_ref_no     = "SWHC".$retrieval_ref_no;
        $stan = rand(100000, 999999);

                $url_type       = 'REGISTRATION';
                $body = [
                    "Channel"       => "BLB",
                    "RequestDate"   => $date,
                    "Stan"          => $stan,
                    "Prefix"        => "0214",
                    "Product"       => "SWHC",
                    "URLType"       => $url_type,
                    "RequestParams" => [
                        [
                            "Key" => "Mobile Number",
                            "Value" => "03018480204",
                            "MappingName" => "Mobile Number"
                        ],
                        [
                            "Key" => "CNIC",
                            "Value" => "3520133266807",
                            "MappingName" => "CNIC"
                        ],
                        [
                            "Key" => "Date Time",
                            "Value" => $dateTime,
                            "MappingName" => "Date Time"
                        ],
                        [
                            "Key" => "Retrieval Reference Number",
                            "Value" => "$retrieval_ref_no",
                            "MappingName" => "Retrieval Reference Number"
                        ],
                        [
                            "Key" => "Name",
                            "Value" => "Wasif Saeed Siddiqui",
                            "MappingName" => "Name"
                        ],
                        [
                            "Key" => "DOB",
                            "Value" => "1984-01-16",
                            "MappingName" => "DOB"
                        ],
                        [
                            "Key" => "FatherOrHusband_Name",
                            "Value" => "Shahid Saeed Siddiqui",
                            "MappingName" => "FatherOrHusband_Name"
                        ],
                        [
                            "Key" => "Nationality",
                            "Value" => "PK",
                            "MappingName" => "Nationality"
                        ],
                        [
                            "Key" => "PlaceOfBirth",
                            "Value" =>"Lahore",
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
                            "Value" => "Lahore",
                            "MappingName" => "District"
                        ],
                        [
                            "Key" => "Tehsil",
                            "Value" => "Lahore City",
                            "MappingName" => "Tehsil"
                        ],
                        [
                            "Key" => "Address",
                            "Value" => "Tricon Tower Gulberg",
                            "MappingName" => "Address"
                        ]
                    ]
                ];
                $startTime = microtime(true);
                $START = now();
                $response1 = $client->post('http://172.16.112.109:10002/api/BB/REGISTRATION', [
                    'headers' => $headers,
                    'json' => $body
                ]);
                $registration = json_decode($response1->getBody());
                 $endTime = microtime(true);
                 $END = now();

// Calculate the total response time (in seconds)
$responseTime = $endTime - $startTime;

  // Display the details
// echo "Request Time: " .$START. "<br>";
echo "Request:<br>";
print_r($body);
echo "<br>";
echo "Response:<br>";
echo $response1->getBody(). "<br>";
// echo "Response Time: " .$END."<br>";

echo "Response Time diff: " . $responseTime . " seconds<br>";
                $userDataStatusCode = $response1->getStatusCode();
}













    public function hcbopregistrationstopups(Request $request)
    {
        $sql = "SELECT hcbop_registrations.pwdpinfos_id, hcbop_registrations.cnic, hcbop_registrations.phone, hc_accounts.account_no, fund_transactions.transfer_amount, fund_transactions.transaction_no
            FROM hcbop_registrations
            JOIN hcbop_topups ON hcbop_topups.registrations_id = hcbop_registrations.id
            JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
            JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
            WHERE fund_transactions.pwdpinfos_id not in (select pwdpinfos_id from hcbopinquiry_responses)
            AND hcbop_registrations.soft_del IS NULL
            AND hc_accounts.account_no IS NOT NULL and hcbop_topups.soft_del is null
            and hcbop_topups.director_verification = '1'
            and hcbop_topups.verification_date = '2024-10-07'
            ORDER BY hcbop_registrations.id ASC
            ";

        $pwdpinfos = DB::select($sql);

        // dd($pwdpinfos);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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

        $access_token   = $data['access_token'];
        $issued_time    = $data['.issued'];
        $expires_time   = $data['.expires'];

        foreach ($pwdpinfos as $pwdpinfos) {


            $current_time = Carbon::now('GMT');
            if ($current_time->greaterThanOrEqualTo($expires_time)) {
                // Token has expired, regenerate the token
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'http://172.16.112.109:10002/Token',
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

                $access_token   = $data['access_token'];
                $issued_time    = $data['.issued'];
                $expires_time   = $data['.expires'];
                // Convert issued and expires times to Carbon instances
                $issued_carbon  = Carbon::parse($issued_time);
                $expires_carbon = Carbon::parse($expires_time);
            }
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

            // Send the request to the API
            $responseInquiry = $clientInquiry->post('http://172.16.112.109:10002/api/BB/Inquiry', [
                'headers' => $headers,
                'json' => $bodyInQuiry
            ]);

            // Handle the API response
            $responseBodyInquiry = json_decode($responseInquiry->getBody()->getContents(), true);
            print_r($responseBodyInquiry);
            echo "<br>";
            $responseCode                  = $responseBodyInquiry['responseCode'] ?? null;
            $responseMessage               = $responseBodyInquiry['responseMessage'] ?? '';
            $retrieval_Reference_Number    = $responseBodyInquiry['retrieval_Reference_Number'] ?? '';
            $InQuiryAccount                = $responseBodyInquiry['data']['account'] ?? NULL;

            if ($responseCode == '200') {
                // Process successful response
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                    [
                        'apicheck' => '1',
                    ]
                );
                $in_resp = new HcbopinquiryResponses();
                $in_resp->pwdpinfos_id                  = $pwdpinfos->pwdpinfos_id;
                $in_resp->cnic                          = $pwdpinfos->cnic;
                $in_resp->responseCode                  = $responseCode;
                $in_resp->responseMessage               = $responseMessage;
                $in_resp->retrieval_Reference_Number    = $retrieval_Reference_Number;
                $in_resp->account_no                    = $InQuiryAccount;
                $in_resp->save();
                HcbopStats::updateOrCreate(
                    [
                        'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id
                    ],
                    [
                        'cnic'      => $pwdpinfos->cnic,
                        'inquiry'   => 1
                    ]
                );
                $HcBopStats = HcbopStats::where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)->first();
                if ($pwdpinfos->transaction_no == $HcBopStats->topup) {
                } else {
                    // dd($pwdpinfos);
                    if ($responseBodyInquiry['data']['account'] == $pwdpinfos->account_no) {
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
                       $cnic =  $pwdpinfos->cnic;
              $cnicExists = DB::select("SELECT COUNT(*) as count FROM hcboptrans_responses WHERE cnic = $cnic ");
                       if($cnicExists[0]->count == 0){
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
                        $clientTopUp = new Client();
                        $headers = [
                            'Content-Type' => 'application/json',
                            'Authorization' => 'Bearer ' . $access_token,
                        ];
                        $responseTopUp = $clientTopUp->post('http://172.16.112.109:10002/api/BB/TopUp', [
                            'headers' => $headers,
                            'json' => $bodyTopup
                        ]);
                        $TopUpResponse  = json_decode($responseTopUp->getBody());
                        $endTime        = microtime(true);
                        $END            = now();

                        // Calculate the total response time (in seconds)
                        $responseTime = $endTime - $startTime;

                        // Display the details
                        // echo "Request Time: " .$START. "<br>";
                        echo "TopUp Request:<br>";
                        print_r($bodyTopup);
                        echo "<br>";
                        echo "TopUp Response:<br>";
                        echo $responseTopUp->getBody() ."<br>";
                        // echo "Response Time: " .$END."<br>";

                        echo "TopUp Response Time diff: " . $responseTime . " seconds<br>";
                        $userDataStatusCode = $responseTopUp->getStatusCode();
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
                                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                                    [
                                        'cnic'  => $pwdpinfos->cnic,
                                        'topup' => 1
                                    ]
                                );
                        }
                    }
                    }
                }

                // End TopUp
            }
            // End InQuiry

            echo 'done1';
        }

        echo 'done2';
        return view('jodilkrtahai');
    }





public function replacefile(){
	$directory = 'assets/hc/verifier/test/'; // Specify the directory path

if ($handle = opendir($directory)) {

    // Loop through all files in the directory
    while (false !== ($file = readdir($handle))) {
        // Check if it's not a directory and ends with 'png' but does not have a dot before it
        if (!is_dir($file) && preg_match('/png$/', $file) && !preg_match('/\.png$/', $file)) {
            // Insert a dot before 'png'
            $new_name = preg_replace('/png$/', '.png', $file);
            rename($directory . $file, $directory . $new_name);
            echo "Renamed $file to $new_name\n";
        }
    }
    closedir($handle);
} else {
    echo "Could not open directory.";
}
}
// public function hcbopsms(){
// $data = DB::select("SELECT
//     hc.id AS id,
//     b.Office_Address AS tehsil,
//     hc.phone AS phone,
//     date
// FROM
//     HC_sms hc
// INNER JOIN
//     hcbop_branches b ON hc.tehsil = b.Tehsil where date = '2024-12-06'and soft_del is null and smscheck is null limit 20;
// ");

// foreach($data as $da){
//     $securityKey    = config('services.messagepitb.securityKey');
//         $dataNumber     = $da->phone;
//         $of = $da->tehsil;
//         $date = $da->date;

//         $smsText = 'معزز صارف! آپ کا وزیر اعلیٰ پنجاب مریم نواز شریف ہمت کارڈ جاری ہو گیا ہے۔ اپنا کارڈ سوشل ویلفیئر تحصیل آفس '.$of.' سے '.$date.' کو حاصل کریں۔ اپنا شناختی کارڈ اور رجسٹرڈ موبائیل نمبر ساتھ مزید معلومات کیلئے ہیلپ لائن 1312 پر رابطہ کریں۔ شکریہ۔
// لائیں۔';
//         // dd($smsText);
//         $model  = array(
//           'phone_no'  => $dataNumber,
//           'sms_text'  => $smsText,
//           'sec_key' => $securityKey,
//           'sms_language'  => 'urdu'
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
//        print_r($res_txt);
//         DB::table('HC_sms')
//           ->where('id', $da->id)
//           ->update([
//             'smscheck' => '1',
//           ]);
//       }
//       return view('jodilkrtahai');
// }


public function hcbopsms()
{
    $data = DB::select("SELECT
        hc.id AS id,
        b.Office_Address AS tehsil,
        hc.phone AS phone,
        date
    FROM
        HC_sms hc
    INNER JOIN
        hcbop_branches b ON hc.tehsil = b.Tehsil
    WHERE
        date = '2024-12-06'
        AND soft_del IS NULL
        AND smscheck IS NULL
    LIMIT 20;");

    foreach ($data as $da) {
        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $da->phone;
        $of = $da->tehsil;
        $date = $da->date;

        $smsText = 'معزز صارف! آپ کا وزیر اعلیٰ پنجاب مریم نواز شریف ہمت کارڈ جاری ہو گیا ہے۔ اپنا کارڈ سوشل ویلفیئر تحصیل آفس ' . $of . ' سے ' . $date . ' کو حاصل کریں۔ اپنا شناختی کارڈ اور رجسٹرڈ موبائیل نمبر ساتھ لائیں۔ مزید معلومات کیلئے ہیلپ لائن 1312 پر رابطہ کریں۔ شکریہ۔';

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
            'sms_language' => 'urdu'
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

        DB::table('HC_sms')
            ->where('id', $da->id)
            ->update([
                'smscheck' => '1',
            ]);
    }

    return view('jodilkrtahai');
}



// public function hcbopsmst2(){
// $data = DB::select("SELECT HC_sms.id, HC_sms.phone from pwd.hc_accounts
// inner join hcbop_stats on hcbop_stats.pwdpinfos_id = hc_accounts.pwdpinfos_id
// left join HC_sms on HC_sms.pwdpinfos_id = hc_accounts.pwdpinfos_id
// where topup = '2' and hc_accounts.account_no not in (select Accountnumber from account_transactions  WHERE transactiontype like 'D%' and
// STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') >= '2025-01-01 00:00:00'
// AND
// STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') <= '2025-04-01 00:00:00' ) and
//       smscheckt2 is null limit 1;
// ");

// foreach($data as $da){
//     $securityKey    = config('services.messagepitb.securityKey');
//         $dataNumber     = $da->phone;


//         $smsText = 'اسلام علیکم، ہمّت کارڈ کی دوسری سہ ماہی قسط  آپ کے اکاؤنٹ میں منتقل کر دی گئی ہے۔ آپ کسی بھی نزدیکی برانچ سے میں جا کر اپنی رقم حاصل کر سکتے ہیں۔';
//         // dd($smsText);
//         $model  = array(
//           'phone_no'  => $dataNumber,
//           'sms_text'  => $smsText,
//           'sec_key' => $securityKey,
//           'sms_language'  => 'urdu'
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

//        print_r($res_txt);
//         DB::table('HC_sms')
//           ->where('id', $da->id)
//           ->update([
//             'smscheckt2' => '1',
//           ]);

//       }
//       return view('jodilkrtahai');
// }




public function hcbopsmst2()
{
    $data = DB::select("SELECT
        HC_sms.id,
        HC_sms.phone
    FROM
        pwd.hc_accounts
    INNER JOIN
        hcbop_stats ON hcbop_stats.pwdpinfos_id = hc_accounts.pwdpinfos_id
    LEFT JOIN
        HC_sms ON HC_sms.pwdpinfos_id = hc_accounts.pwdpinfos_id
    WHERE
        topup = '2'
        AND hc_accounts.account_no NOT IN (
            SELECT
                Accountnumber
            FROM
                account_transactions
            WHERE
                transactiontype LIKE 'D%'
                AND STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') >= '2025-01-01 00:00:00'
                AND STR_TO_DATE(adate, '%m/%d/%Y %l:%i:%s %p') <= '2025-04-01 00:00:00'
        )
        AND smscheckt2 IS NULL
    LIMIT 1;");

    foreach ($data as $da) {
        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $da->phone;

        $smsText = 'اسلام علیکم، ہمّت کارڈ کی دوسری سہ ماہی قسط آپ کے اکاؤنٹ میں منتقل کر دی گئی ہے۔ آپ کسی بھی نزدیکی برانچ سے جا کر اپنی رقم حاصل کر سکتے ہیں۔';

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
            'sms_language' => 'urdu'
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

        DB::table('HC_sms')
            ->where('id', $da->id)
            ->update([
                'smscheckt2' => '1',
            ]);
    }

    return view('jodilkrtahai');
}
// public function hcbopsmsab(){
// $data = ['03170079997',
// '03416269600',
// '03224821145',
// '03133198816',
// '03341069144',
// '03326267377',
// '03044436262',
// '03017405974',
// '03359403582',
// '03009590348',
// '03356193596',
// '03271622106',
// '03136593531',
// '03026246617',
// '03101588673',
// '03277927405',
// '03216624212',
// '03451925585',
// '03105420911',
// '03275278257',
// '03478787819',
// '03007785816',
// '03266699610',
// '03026950696',
// '03364758454',
// '03022812814',
// '03266998725',
// '03021153949',
// '03357839696',
// '03074655306',
// '03327366931',
// '03354773638',
// '03366052946',
// '03441593638',
// '03064781656',
// '03061051206',
// '03027234020',
// '03017157126',
// '03453510069',
// '03266132712',
// '03358440763',
// '03457640521',
// '03017972094',
// '03099239295',
// '03018442639',
// '03064036021',
// '03013484031',
// '03416114722',
// '03344097950',
// '03356364709',
// '03317324871',
// '03447103703',
// '03415328776',
// '03288697341',
// '03155331816',
// '03256900205',
// '03130589084',
// '03077918495',
// '03214842886',
// '03364240054',
// '03004651051',
// '03008102078',
// '03006328734',
// '03148803280',
// '03086773824',
// '03081418866',
// '03175724818',
// '03008194177',
// '03459760187',
// '03165012961',
// '03339073857',
// '03705035429',
// '03033285460',
// '03239639060',
// '03217838011',
// '03156129617',
// '03413661949',
// '03252630818',
// '03030521681',
// '03052939417',
// '03024411297',
// '03709359820',
// '03276429227',
// '03429971726',
// '03120057366',
// '03160783401',
// '03045235451',
// '03351061244',
// '03046799553',
// '03469341366',
// '03345114840',
// '03221879748',
// '03014845526',
// '03445074526',
// '03365394719',
// '03078977564',
// '03314309266',
// '03155951110',
// '03039503034',
// '03047056183',
// '03062279894',
// '03328836720',
// '03061524402',
// '03281998268',
// '03087721130',
// '03142614686',
// '03036799439',
// '03125282970',
// '03122203466',
// '03315314833',
// '03056372430',
// '03155053141',
// '03096183755',
// '03135340129',
// '03295741872',
// '03021828395',
// '03126441545',
// '03497430312',
// '03405805559',
// '03265365212',
// '03361787464',
// '03480401871',
// '03365123510',
// '03045807157',
// '03105896537',
// '03140695025',
// '03452228940',
// '03331564365',
// '03115950947',
// '03285135028',
// '03203613528',
// '03345180289',
// '03129739285',
// '03325065217',
// '03228014642',
// '03204813438',
// '03034366708',
// '03358604101',
// '03457030188',
// '03086816126',
// '03328832963',
// '03070140455',
// '03455075056',
// '03335831960',
// '03224918578',
// '03224112548',
// '03444511347',
// '03256263327',
// '03211421753',
// '03074477278',
// '03023502329',
// '03323683781',
// '03371661171',
// '03021855771',
// '03074689187',
// '03017431893',
// '03366573567',
// '03463977527',
// '03361917576',
// '03046682422',
// '03429406910',
// '03034091916',
// '03347427082',
// '03096326582',
// '03450062948',
// '03439130138',
// '03111311761',
// '03019258146',
// '03425060241',
// '03007900603',
// '03129405841',
// '03267162853',
// '03017667576',
// '03415756385',
// '03458971141',
// '03037679409',
// '03118742753',
// '03271928965',
// '03065524572',
// '03062517812',
// '03072886769',
// '03328529349',
// '03114164828',
// '03325024895',
// '03120720736',
// '03270033528',
// '03464547054',
// '03429440910',
// '03137910618',
// '03298867511',
// '03360393000',
// '03071576330',
// '03249578454'];

// foreach($data as $da){
//     $securityKey    = config('services.messagepitb.securityKey');
//      $dataNumber = $da;
//     echo $dataNumber . "<br>";

//         $smsText ='اسلام علیکم،
// آپ کےہمّت کارڈ کی رقم آپ کے اکاؤنٹ میں موجود ہے۔ آپ کسی بھی نزدیکی برانچ لیس بینکنگ میں جا کر اپنی رقم حاصل کر سکتے ہیں اور کیمپ آفس سے اپنا ہمّت کارڈ بھی حاصل کر سکتے ہیں۔';
//         // dd($smsText);
//         $model  = array(
//           'phone_no'  => $dataNumber,
//           'sms_text'  => $smsText,
//           'sec_key' => $securityKey,
//           'sms_language'  => 'urdu'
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

//        print_r($res_txt). "<br>";
//         // DB::table('HC_sms')
//         //   ->where('id', $da->id)
//         //   ->update([
//         //     'smscheckt2' => '1',
//         //   ]);

//       }
//       // return view('jodilkrtahai');
// }
public function hcbopsmsab()
{
    $data = [
        '03170079997', '03416269600', '03224821145', '03133198816', '03341069144', '03326267377', '03044436262',
        '03017405974', '03359403582', '03009590348', '03356193596', '03271622106', '03136593531', '03026246617',
        '03101588673', '03277927405', '03216624212', '03451925585', '03105420911', '03275278257', '03478787819',
        '03007785816', '03266699610', '03026950696', '03364758454', '03022812814', '03266998725', '03021153949',
        '03357839696', '03074655306', '03327366931', '03354773638', '03366052946', '03441593638', '03064781656',
        '03061051206', '03027234020', '03017157126', '03453510069', '03266132712', '03358440763', '03457640521',
        '03017972094', '03099239295', '03018442639', '03064036021', '03013484031', '03416114722', '03344097950',
        '03356364709', '03317324871', '03447103703', '03415328776', '03288697341', '03155331816', '03256900205',
        '03130589084', '03077918495', '03214842886', '03364240054', '03004651051', '03008102078', '03006328734',
        '03148803280', '03086773824', '03081418866', '03175724818', '03008194177', '03459760187', '03165012961',
        '03339073857', '03705035429', '03033285460', '03239639060', '03217838011', '03156129617', '03413661949',
        '03252630818', '03030521681', '03052939417', '03024411297', '03709359820', '03276429227', '03429971726',
        '03120057366', '03160783401', '03045235451', '03351061244', '03046799553', '03469341366', '03345114840',
        '03221879748', '03014845526', '03445074526', '03365394719', '03078977564', '03314309266', '03155951110',
        '03039503034', '03047056183', '03062279894', '03328836720', '03061524402', '03281998268', '03087721130',
        '03142614686', '03036799439', '03125282970', '03122203466', '03315314833', '03056372430', '03155053141',
        '03096183755', '03135340129', '03295741872', '03021828395', '03126441545', '03497430312', '03405805559',
        '03265365212', '03361787464', '03480401871', '03365123510', '03045807157', '03105896537', '03140695025',
        '03452228940', '03331564365', '03115950947', '03285135028', '03203613528', '03345180289', '03129739285',
        '03325065217', '03228014642', '03204813438', '03034366708', '03358604101', '03457030188', '03086816126',
        '03328832963', '03070140455', '03455075056', '03335831960', '03224918578', '03224112548', '03444511347',
        '03256263327', '03211421753', '03074477278', '03023502329', '03323683781', '03371661171', '03021855771',
        '03074689187', '03017431893', '03366573567', '03463977527', '03361917576', '03046682422', '03429406910',
        '03034091916', '03347427082', '03096326582', '03450062948', '03439130138', '03111311761', '03019258146',
        '03425060241', '03007900603', '03129405841', '03267162853', '03017667576', '03415756385', '03458971141',
        '03037679409', '03118742753', '03271928965', '03065524572', '03062517812', '03072886769', '03328529349',
        '03114164828', '03325024895', '03120720736', '03270033528', '03464547054', '03429440910', '03137910618',
        '03298867511', '03360393000', '03071576330', '03249578454'
    ];

    foreach ($data as $da) {
        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $da;

        $smsText = 'اسلام علیکم، آپ کے ہمّت کارڈ کی رقم آپ کے اکاؤنٹ میں موجود ہے۔ آپ کسی بھی نزدیکی برانچ لیس بینکنگ میں جا کر اپنی رقم حاصل کر سکتے ہیں اور کیمپ آفس سے اپنا ہمّت کارڈ بھی حاصل کر سکتے ہیں۔';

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
            'sms_language' => 'urdu'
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
    }

    // return view('jodilkrtahai');
}
public function eligibleApplicants(HcBopEligibleApplicantService $service)
{
    $applicants = $service->getEligibleApplicants();

    return view(
        'Himmatcard.HCBOP.hc_eligible_applicants',
        compact('applicants')
    );
}
}
