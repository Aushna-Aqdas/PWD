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

class UatHcBopController extends Controller
{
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
        // $sql = "SELECT uat_hcbop_registrations.*
        // FROM uat_hcbop_registrations
        // JOIN uat_fund_transactions ON uat_fund_transactions.pwdpinfos_id = uat_hcbop_registrations.pwdpinfos_id
        // LEFT JOIN pwd.uat_hcbop_responses ON pwd.uat_hcbop_responses.pwdpinfos_id = uat_hcbop_registrations.pwdpinfos_id
        //
        // WHERE pwd.uat_hcbop_responses.pwdpinfos_id IS NULL
        //   AND uat_hcbop_registrations.soft_del IS NULL
        //   AND temp_block IS NULL
        // ORDER BY uat_hcbop_registrations.id ASC
        // LIMIT 1;";
        // $pwdpinfos = DB::select($sql);

        // Yahan sirf aik record bhejna hai. Jis array ko test karna ho usay active rakhein.
        // $pwdpinfo = (object) [
        //     'pwdpinfos_id' => 1,
        //     'cnic' => '3210245783635',
        //     'phone' => '03318617194',
        //     'name' => 'MUHAMMAD HASSAN',
        //     'dob' => '2016-02-03',
        //     'fatherorhusband_name' => 'WAJID HUSSAIN',
        //     'cnicissue_date' => '2023-03-10',
        //     'gender' => 'M',
        //     'nationality' => 'PK',
        //     'placeofbirth' => 'Dera Ghazi Khan',
        //     'address' => 'MOHALA MASTOI COLONY P O KHAS DERA GHAZI KHAN',
        //     'province' => 'Punjab',
        //     'district' => 'Dera Ghazi Khan',
        //     'tehsil' => 'Dera Ghazi Khan',
        // ];

        // $pwdpinfo = (object) [
        //     'pwdpinfos_id' => 2,
        //     'cnic' => '3410203142254',
        //     'phone' => '03417233318',
        //     'name' => 'Robina Kishwar',
        //     'dob' => '1979-12-31',
        //     'fatherorhusband_name' => 'Muhammad malik',
        //     'cnicissue_date' => '2023-04-18',
        //     'gender' => 'F',
        //     'nationality' => 'PK',
        //     'placeofbirth' => 'Sialkot',
        //     'address' => 'Dhoda tehsil pasrur',
        //     'province' => 'Punjab',
        //     'district' => 'Sialkot',
        //     'tehsil' => 'Pasrur',
        // ];

        // $pwdpinfo = (object) [
        //     'pwdpinfos_id' => 3,
        //     'cnic' => '3610479466680',
        //     'phone' => '03276785055',
        //     'name' => 'Ribina Habib',
        //     'dob' => '1996-03-14',
        //     'fatherorhusband_name' => 'Muhammad ilyas',
        //     'cnicissue_date' => '2015-09-15',
        //     'gender' => 'F',
        //     'nationality' => 'PK',
        //     'placeofbirth' => 'Khanewal',
        //     'address' => '02,muhallah saudabad mian chan',
        //     'province' => 'Punjab',
        //     'district' => 'Khanewal',
        //     'tehsil' => 'Mian Channu',
        // ];

        // $pwdpinfo = (object) [
        //     'pwdpinfos_id' => 4,
        //     'cnic' => '3460252467426',
        //     'phone' => '03456811052',
        //     'name' => 'Mafia Bibi',
        //     'dob' => '1993-12-31',
        //     'fatherorhusband_name' => 'Ajaz',
        //     'cnicissue_date' => '2023-04-05',
        //     'gender' => 'F',
        //     'nationality' => 'PK',
        //     'placeofbirth' => 'Sialkot',
        //     'address' => 'Liaqat Abad Post office khas tehsil pasrur',
        //     'province' => 'Punjab',
        //     'district' => 'Sialkot',
        //     'tehsil' => 'Pasrur',
        // ];

        // $pwdpinfo = (object) [
        //     'pwdpinfos_id' => 5,
        //     'cnic' => '3660367180228',
        //     'phone' => '03072323833',
        //     'name' => 'Shamshad Bibi',
        //     'dob' => '1974-01-01',
        //     'fatherorhusband_name' => 'Muhammad Ramzan khan',
        //     'cnicissue_date' => '2021-08-25',
        //     'gender' => 'F',
        //     'nationality' => 'PK',
        //     'placeofbirth' => 'Vehari',
        //     'address' => 'Chak No 36 WB Vehari',
        //     'province' => 'Punjab',
        //     'district' => 'Vehari',
        //     'tehsil' => 'Vehari',
        // ];

        // $pwdpinfo = (object) [
        //     'pwdpinfos_id' => 6,
        //     'cnic' => '3210251480561',
        //     'phone' => '03116382040',
        //     'name' => 'AMEER BAKSH',
        //     'dob' => '1984-12-15',
        //     'fatherorhusband_name' => 'QADIR BAKSH',
        //     'cnicissue_date' => '2016-01-26',
        //     'gender' => 'M',
        //     'nationality' => 'PK',
        //     'placeofbirth' => 'Dera Ghazi Khan',
        //     'address' => 'CHAH MANJHI WALA GADAHYI GARBI TEHSIL DIST DGK',
        //     'province' => 'Punjab',
        //     'district' => 'Dera Ghazi Khan',
        //     'tehsil' => 'Dera Ghazi Khan',
        // ];
// dd($pwdpinfo);
// $pwdpinfo = (object) [
//             'pwdpinfos_id' => 747649,
//             'cnic' => '3630408773517',
//             'phone' => '03072400756',
//             'name' => 'Muhammad Naveed',
//             'dob' => '1989-10-18',
//             'fatherorhusband_name' => 'SadarudDin',
//             'cnicissue_date' => '10-09-2018',
//             'gender' => 'M',
//             'nationality' => 'PK',
//             'placeofbirth' => 'Multan',
//             'address' => 'SPED-Govt. Special Education Centre, Shujabad.',
//             'province' => 'Punjab',
//             'district' => 'Multan',
//             'tehsil' => 'Shujabad',
//         ];
        // $pwdpinfo = (object) [
        //     'pwdpinfos_id' => '281402',
        //     'cnic' => '3660297967805',
        //     'phone' => '03324245187',
        //     'name' => 'Zeeshan Haider',
        //     'dob' => '1963-01-01',
        //     'fatherorhusband_name' => 'Faiz Muhammad',
        //     'cnicissue_date' => '22-06-2023',
        //     'gender' => 'M',
        //     'nationality' => 'PK',
        //     'placeofbirth' => 'Dera Ghazi Khan',
        //     'address' => 'SPED-Govt. Special Education Centre, D.G. Khan.',
        //     'province' => 'Punjab',
        //     'district' => 'Dera Ghazi Khan',
        //     'tehsil' => 'Dera Ghazi Khan',
        // ];
        $pwdpinfo = (object) [
            'pwdpinfos_id' => '125743',
            'cnic' => '3650258167559',
            'phone' => '03016134688',
            'name' => 'Awais',
            'dob' => '1985-01-01',
            'fatherorhusband_name' => 'rasheed ali',
            'cnicissue_date' => '24-09-2021',
            'gender' => 'M',
            'nationality' => 'PK',
            'placeofbirth' => 'Okara',
            'address' => 'SPED-Govt. (COE) National Special Education Complex, Okara.(Dev)',
            'province' => 'Punjab',
            'district' => 'Okara',
            'tehsil' => 'Okara',
        ];

            $tokenUrl = 'http://172.16.112.108:9741/Token';
            $tokenBody = 'grant_type=password&Username=VTBOYVR3PT0%3D&Password=G%2Fqbm8QCGpok9oNcjTjtAXfn5yzEe43EFo6qAhMkeqU%3D';
            $tokenHeaders = [
                'Content-Type: application/x-www-form-urlencoded',
            ];
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $tokenUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $tokenBody,
                CURLOPT_HTTPHEADER => $tokenHeaders,
            ));
            $response = curl_exec($curl);
            $curlErr = curl_error($curl);
            $curlInfo = curl_getinfo($curl);
            curl_close($curl);
            $data = json_decode($response, true);
            // DEBUG: token curl — request + response
            // dd([
            //     'request' => [
            //         'method' => 'POST',
            //         'url' => $tokenUrl,
            //         'headers' => $tokenHeaders,
            //         'body' => $tokenBody,
            //         'body_parsed' => [
            //             'grant_type' => 'password',
            //             'Username' => 'VTBOYVR3PT0=',
            //             'Password' => 'G/qbm8QCGpok9oNcjTjtAXfn5yzEe43EFo6qAhMkeqU=',
            //         ],
            //     ],
            //     'response' => [
            //         'raw' => $response,
            //         'decoded' => $data,
            //         'http_code' => $curlInfo['http_code'] ?? null,
            //         'curl_error' => $curlErr ?: null,
            //         'access_token' => is_array($data) ? ($data['access_token'] ?? null) : null,
            //     ],
            // ]);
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
        if ($current_time->greaterThanOrEqualTo($expires_time)) {
            // Token has expired, regenerate the token
             $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'http://172.16.112.108:9741/Token',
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
               
                    $length               = rand(10, 10);
                    $retrieval_ref_no     = rand(1 * pow(10, $length - 1), (pow(10, $length) - 1));
                    $retrieval_ref_no     = "SWHC".$retrieval_ref_no;
                    $retrieval_ref_no_check = Hctopup::where('r_retrieval_Reference_Number', $retrieval_ref_no)->exists();
              
                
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
                            "Value" => $pwdpinfo->phone,
                            "MappingName" => "Mobile Number"
                        ],
                        [
                            "Key" => "CNIC",
                            "Value" => $pwdpinfo->cnic,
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
                            "Value" => $pwdpinfo->name,
                            "MappingName" => "Name"
                        ],
                        [
                            "Key" => "DOB",
                            "Value" => $pwdpinfo->dob,
                            "MappingName" => "DOB"
                        ],
                        [
                            "Key" => "FatherOrHusband_Name",
                            "Value" => $pwdpinfo->fatherorhusband_name,
                            "MappingName" => "FatherOrHusband_Name"
                        ],
                        [
                            "Key" => "Nationality",
                            "Value" => "PK",
                            "MappingName" => "Nationality"
                        ],
                        [
                            "Key" => "PlaceOfBirth",
                            "Value" => $pwdpinfo->district,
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
                            "Value" => $pwdpinfo->district,
                            "MappingName" => "District"
                        ],
                        [
                            "Key" => "Tehsil",
                            "Value" => $pwdpinfo->tehsil,
                            "MappingName" => "Tehsil"
                        ],
                        [
                            "Key" => "Address",
                            "Value" => $pwdpinfo->address,
                            "MappingName" => "Address"
                        ],
                        [
                  "Key" => "IssuanceDate",
                     "Value" => date("d/m/Y", strtotime($pwdpinfo->cnicissue_date)),
                  "MappingName" => "IssuanceDate"
              ],
                 [
                  "Key" => "BirthYear",
                     "Value" => date("Y", strtotime($pwdpinfo->dob)),
                  "MappingName" => "BirthYear"
              ],
                 [
                  "Key" => "Gender",
                     "Value" => $pwdpinfo->gender,
                  "MappingName" => "Gender"
              ]
            //   ,
            //   [
            //        "Key"=> "SPED",
            // "Value"=> "Yes",
            // "MappingName"=> "SPED"
            //   ]
                    ]
                ];
                // dd($body);
                $startTime = microtime(true);
                $START = now();
                $response1 = $client->post('http://172.16.112.108:9741/api/BB/REGISTRATION', [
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
                dd([
                    'request' => $body,
                    'response' => json_decode((string) $response1->getBody(), true),
                    'status_code' => $userDataStatusCode,
                    'response_time_seconds' => $responseTime,
                ]);
// usleep(500000);
usleep(5000000);
dd('za');
                    $hcresp = DB::table('uat_hcbop_responses')->insert([
    'pwdpinfos_id'               => $pwdpinfos->pwdpinfos_id,
    'cnic'                       => $pwdpinfos->cnic,
    'responseCode'               => $registration->responseCode,
    'responseMessage'            => $registration->responseMessage,
    'retrieval_Reference_Number' => $registration->retrieval_Reference_Number,
    'created_at'                 => now(),   // if table has timestamps
    'updated_at'                 => now(),   // if table has timestamps
]);

                    if ($registration->responseCode == '200') {
                        # code...
                        $registration_retrieval_Reference_Number = $registration->retrieval_Reference_Number;
                        $accountNo = $registration->data->accountNo;
                        $hc = DB::table('uat_hc_accounts')
        ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
        ->update([
            'retrieval_ref_no' => $registration_retrieval_Reference_Number,
            'account_no'       => $accountNo,
            'apicheck'         => '1',
            'updated_at'       => now(), // only if your table has timestamps
        ]);


                        $exists = DB::table('uat_hcbop_stats')
    ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
    ->exists();

if ($exists) {
    // Update
    DB::table('uat_hcbop_stats')
        ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
        ->update([
            'cnic'        => $pwdpinfos->cnic,
            'registration'=> 1,
            'updated_at'  => now(), // only if timestamps exist
        ]);
} else {
    // Insert
    DB::table('uat_hcbop_stats')->insert([
        'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
        'cnic'         => $pwdpinfos->cnic,
        'registration' => 1,
        'created_at'   => now(),   // only if timestamps exist
        'updated_at'   => now(),
    ]);
}


                    }
                    else if ($registration->responseCode  == '400' && $registration->responseMessage == 'User data already exist.'){
                     $hc = DB::table('uat_hc_accounts')
        ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
        ->update([
          
            'apicheck'         => '1',
            'updated_at'       => now(), // only if your table has timestamps
        ]);
                    }
                     else if ($registration->responseCode  == '400' && $registration->responseMessage != 'User data already exist.'){
                     $hc = DB::table('uat_hc_accounts')
        ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
        ->update([
           
            'apicheck'         => '400',
            'updated_at'       => now(), // only if your table has timestamps
        ]);
                    }
                    else if ($registration->responseCode == '64') {
                    	$hc =DB::table('uat_hc_accounts')
        ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
        ->update([
           
            'apicheck'         => '64',
            'updated_at'       => now(), // only if your table has timestamps
        ]);

                    } else {
                        # code...

                    }
            // return view('jodilkrtahai');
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
  AND hcbop_registrations.soft_del IS NULL
  and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
  and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
 and temp_block is null

ORDER BY hcbop_registrations.id desc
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
                $response1 = $client->post('http://192.168.74.43:9741/api/BB/REGISTRATION', [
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
            CURLOPT_URL => 'http://192.168.74.43:9741/Token',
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
            $retrievalRefNo = "SWHC" . rand(1000000000, 9999999999);
        } while (Hctopup::where('r_retrieval_Reference_Number', $retrievalRefNo)->exists());

        return $retrievalRefNo;
    }

    private function generateUniqueStan()
    {
        do {
            $stan = rand(100000, 999999);
        } while (Hctopup::where('stan', $stan)->exists());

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

        $response = $client->post('http://192.168.74.43:9741/api/BB/REGISTRATION', [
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
    $sql = "
    SELECT hcbop_registrations.*
    FROM hcbop_registrations
    WHERE pwdpinfos_id IN ('185131',
'185139',
'336891',
'337082',
'169654',
'170111',
'170060',
'265511',
'288953',
'288943',
'500002',
'106259',
'306559',
'348832',
'291580',
'425836',
'425769',
'257253',
'325010',
'329721',
'329544',
'442844',
'71195',
'423696',
'227671',
'180630',
'482619',
'465013')
    ";

    $pwdpinfos = DB::select($sql);
 dd($pwdpinfos);
    // Token retrieval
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
        $response1 = $client->post('http://192.168.74.43:9741/api/BB/Inquiry', [
            'headers' => $headers,
            'json' => $body
        ]);

        // Handle the API response
        $responseBody = json_decode($response1->getBody()->getContents(), true);

        $responseCode = $responseBody['responseCode'] ?? null;
        $responseMessage = $responseBody['responseMessage'] ?? '';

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
    }

    return view('jodilkrtahai');
}
public function wasifac(){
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
                $response1 = $client->post('http://192.168.74.43:9741/api/BB/REGISTRATION', [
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
        $sql = "SELECT uat_hcbop_registrations.pwdpinfos_id, uat_hcbop_registrations.cnic, uat_hcbop_registrations.phone, uat_hc_accounts.account_no, uat_fund_transactions.transfer_amount, uat_fund_transactions.transaction_no
            FROM uat_hcbop_registrations
           
            JOIN uat_fund_transactions ON uat_fund_transactions.pwdpinfos_id = uat_hcbop_registrations.pwdpinfos_id
            JOIN uat_hc_accounts ON uat_hc_accounts.pwdpinfos_id = uat_hcbop_registrations.pwdpinfos_id
            WHERE uat_fund_transactions.pwdpinfos_id not in (select pwdpinfos_id from uat_hcbopinquiry_responses)
            AND uat_hcbop_registrations.soft_del IS NULL and uat_fund_transactions.pwdpinfos_id  in (select pwdpinfos_id from uat_hcbop_responses where responseCode = '200')
            AND uat_hc_accounts.account_no IS NOT NULL 
            ORDER BY uat_hcbop_registrations.id ASC
            ";

        $pwdpinfos = DB::select($sql);
         $pwdpinfos = [
    0 => (object) [
        "pwdpinfos_id"    => 2000,
        "cnic"            => "3520299461404",
        "phone"           => "03096102535",
        "account_no"      => "9080857246700013",
        "transfer_amount" => "1000",
        "transaction_no"  => "1",
    ],
    1 => (object) [
        "pwdpinfos_id"    => 2001,
        "cnic"            => "3520278653433",
        "phone"           => "03018407997",
        "account_no"      => "9080857251500017",
        "transfer_amount" => "1000",
        "transaction_no"  => "1",
    ],
    2 => (object) [
        "pwdpinfos_id"    => 2002,
        "cnic"            => "3520280574137",
        "phone"           => "03154480403",
        "account_no"      => "9080857246000011",
        "transfer_amount" => "1000",
        "transaction_no"  => "1",
    ],
];

          // dd($pwdpinfos);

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

        $access_token   = $data['access_token'];
        $issued_time    = $data['.issued'];
        $expires_time   = $data['.expires'];

        foreach ($pwdpinfos as $pwdpinfos) {


            $current_time = Carbon::now('GMT');
            if ($current_time->greaterThanOrEqualTo($expires_time)) {
                // Token has expired, regenerate the token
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
             $minLengt = 16;
                            $maxLengt = 16;
              $randomLengt = rand($minLengt, $maxLengt);
                            $stan = rand(pow(10, $randomLengt - 1), pow(10, $randomLengt) - 1);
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
                        $responseTopUp = $clientTopUp->post('http://192.168.74.43:9741/api/BB/TopUp', [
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
                $minLengt = 6;
                $maxLengt = 6;
                $randomLengt = rand($minLengt, $maxLengt);
                $stanInquiry = rand(pow(10, $randomLengt - 1), pow(10, $randomLengt) - 1);
              
            // Generate retrieval reference number
           
                $in_retrieval_ref_no = "SWHC" . rand(1000000000, 9999999999); // 10-digit reference number
                // $in_retrieval_ref_no_check = Hctopup::where('inquiry_retrieval_Reference_Number', $in_retrieval_ref_no)->exists();
          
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
            $responseInquiry = $clientInquiry->post('http://192.168.74.43:9741/api/BB/Inquiry', [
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
                DB::table('uat_hc_accounts')
        ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
        ->update([
           
            'apicheck'         => '1',
            'updated_at'       => now(), // only if your table has timestamps
        ]);
                DB::table('uat_hcbopinquiry_responses')->insert([
    'pwdpinfos_id'               => $pwdpinfos->pwdpinfos_id,
    'cnic'                       => $pwdpinfos->cnic,
    'responseCode'               => $responseCode,
    'responseMessage'            => $responseMessage,
    'retrieval_Reference_Number' => $retrieval_Reference_Number,
    'account_no'                 => $InQuiryAccount,
    'created_at'                 => now(),   // if your table has timestamps
    'updated_at'                 => now(),
]);

               DB::table('uat_hcbop_stats')
        ->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)
        ->update([
            'cnic'        => $pwdpinfos->cnic,
            'inquiry'=> 1,
            'updated_at'  => now(), // only if timestamps exist
        ]);
                // $HcBopStats = DB::table('uat_hcbop_stats')->where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)->first();
                if ($pwdpinfos->transaction_no == '0') {
                } else {
                    // dd($pwdpinfos);
                    if ($responseBodyInquiry['data']['account'] == $pwdpinfos->account_no) {
                        // Topup Start

                     
                            $minLengt = 16;
                            $maxLengt = 16;
                            $randomLengt = rand($minLengt, $maxLengt);
                            $stan = rand(pow(10, $randomLengt - 1), pow(10, $randomLengt) - 1);
                            // $stan_check = Hctopup::where('topup_stan', $stan)->exists();
                         
                        
                       $cnic =  $pwdpinfos->cnic;
              $cnicExists = DB::select("SELECT COUNT(*) as count FROM uat_hcboptrans_responses WHERE cnic = $cnic ");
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
                        $responseTopUp = $clientTopUp->post('http://192.168.74.43:9741/api/BB/TopUp', [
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
                        DB::table('uat_hcboptrans_responses')->insert([
    'pwdpinfos_id'               => $pwdpinfos->pwdpinfos_id,
    'cnic'                       => $pwdpinfos->cnic,
    'responseCode'               => $responseCode1,
    'responseMessage'            => $responseMessage1,
    'retrieval_Reference_Number' => $retrieval_Reference_Number1,
    'created_at'                 => now(),   // only if table has timestamps
    'updated_at'                 => now(),
]);


                        if ($TopUpResponse->responseCode == '200') {
                            $HcbopStats = DB::table('uat_hcbop_stats')->insert([
        'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
        'cnic'         => $pwdpinfos->cnic,
        'topup' => 1,
        'created_at'   => now(),   // only if timestamps exist
        'updated_at'   => now(),
    ]);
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
        // return view('jodilkrtahai');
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
}
