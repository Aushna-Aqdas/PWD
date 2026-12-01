<?php

namespace App\Http\Controllers;

use App\Console\Commands\HCBOP_topup;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Validator;
use App\Models\HcAccounts;
use App\Models\AccountTransactions;
use App\Models\HcbopinquiryResponses;
use App\Models\HcbopResponse;
use App\Models\HcbopStats;
use App\Models\HcboptransResponses;
use App\Models\Hctopup;
use App\Models\HimmatVerification;
use App\Models\Pwdpinfo;
use App\Models\Updatedphoneno;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Carbon\Carbon;

class HCAccountController extends Controller
{
    public function getToken(Request $request)
    {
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
  // dd($data);
       $expires_time   = $data['.expires'];
  $datac = [
    [
       
        "CNIC"=> "4210178888909",
        "Mobile"=> "03320299884"
    ],
    [
        
        "CNIC"=> "3630277645357",
        "Mobile"=> "03037470889"
    ],
    [
            "CNIC"=> "4520367248795",
        "Mobile"=> "03153239261"
    ],
    [
      
        "CNIC"=> "4250199638753",
        "Mobile"=> "03112352148"
    ]
];
  $cn = "3830218621758";
  $ph = "03170078887";
  $r = "2732831172";
  $s = "225219";
  // Extract the access token
  $access_token = $data['access_token'];
   $datan = [
    ["name" => "Muhammad Taimoor Butt", "cnic" => "3520244376709", "phone" => "03008407111","dob"=>"1993-03-02","fname"=>"Nadeem Butt"],
    ["name" => "Mujahid Hussain", "cnic" => "3330224682233", "phone" => "03008851311","dob"=>"1985-10-06","fname"=>"Allah Yar"]

];
$datane = [
    ["name" => "Nimra", "cnic" => "3520273081766", "phone" => "03215623344","dob"=>"1993-03-02","fname"=>"Nadeem Butt"],
    ["name" => "Zaigham", "cnic" => "3520278653433", "phone" => "03018407997","dob"=>"1985-10-06","fname"=>"Allah Yar"],
    ["name" => "Kamran", "cnic" => "3310553422965", "phone" => "03226400700","dob"=>"1985-10-06","fname"=>"Allah Yar"],
    ["name" => "Rehan", "cnic" => "3520123570273", "phone" => "03214001467","dob"=>"1985-10-06","fname"=>"Allah Yar"]



];

  foreach ($datane as $d) {
    # code...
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
  # code...
$minLength = 10;
$maxLength = 10;

// Generate a random number with a random length between 9 and 14 digits
$randomLength = rand($minLength, $maxLength);
$rn = rand(pow(10, $randomLength-1), pow(10, $randomLength) - 1);


$r = $rn;
 
    $s = $s + 1;
  
    $client = new Client();

  $headers = [
      'Content-Type' => 'application/json',
      'Authorization' => 'Bearer '.$access_token
  ];

  $body = [
     "Channel" => "BLB",
          "RequestDate" => "06/09/2024",
          "Stan" => $s,
          "Prefix" => "0214",
          "Product" => "SWHC",
          "URLType" => "REGISTRATION",
          "RequestParams" => [
              [
                  "Key" => "Mobile Number",
                  "Value" => $d['phone'],
                  "MappingName" => "Mobile Number"
              ],
              [
                  "Key" => "CNIC",
                  "Value" => $d['cnic'],
                  "MappingName" => "CNIC"
              ],
              [
                  "Key" => "Date Time",
                  "Value" => "20240904152355",
                  "MappingName" => "Date Time"
              ],
              [
                  "Key" => "Retrieval Reference Number",
                  "Value" => "$r",
                  "MappingName" => "Retrieval Reference Number"
              ],
              [
                  "Key" => "Name",
                  "Value" => $d['name'],
                  "MappingName" => "Name"
              ],
              [
                  "Key" => "DOB",
                  "Value" => $d['dob'],
                  "MappingName" => "DOB"
              ],
              [
                  "Key" => "FatherOrHusband_Name",
                  "Value" => $d['fname'],
                  "MappingName" => "FatherOrHusband_Name"
              ],
              [
                  "Key" => "Nationality",
                  "Value" => "PK",
                  "MappingName" => "Nationality"
              ],
              [
                  "Key" => "PlaceOfBirth",
                  "Value" => "Lahore",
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
                  "Value" => "Lahore Cantt",
                  "MappingName" => "Tehsil"
              ],
               [
                  "Key" => "Address",
                  "Value" => "H no 28 st no 48 dharampura",
                  "MappingName" => "Address"
              ]
          ]
  ];

  $response = $client->post('http://192.168.74.43:9741/api/BB/REGISTRATION', [
      'headers' => $headers,
      'json' => $body
  ]);
echo "Request<br>";
print_r($body)."<br>";
  echo $response->getBody()->getContents()."<br>";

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
//    dd($access_token);
  $client = new Client();

  $headers = [
      'Content-Type' => 'application/json',
      'Authorization' => 'Bearer '.$access_token
  ];

  $body = [
     "Channel" => "BLB",
          "RequestDate" => "5/10/2022",
          "Stan" => $s,
          "Prefix" => "0214",
          "Product" => "SWHC",
          "URLType" => "REGISTRATION_INQUIRY",
          "RequestParams" => [
              [
                  "Key" => "Mobile Number",
                  "Value" => $d['phone'],
                  "MappingName" => "Mobile Number"
              ],
              [
                  "Key" => "CNIC",
                  "Value" =>$d['cnic'],
                  "MappingName" => "CNIC"
              ],
              [
                  "Key" => "Date Time",
                  "Value" => "20240911152355",
                  "MappingName" => "Date Time"
              ],
              [
                  "Key" => "Retrieval Reference Number",
                  "Value" => "$r",
                  "MappingName" => " Retrieval Reference Number "
              ],
              [
                  "Key" => "Transaction Type",
                  "Value" => "RWCR",
                  "MappingName" => " Transaction Type "
              ],
              // [
              //     "Key" => "Debit Card",
              //     "Value" => "456464",
              //     "MappingName" => "Debit Card "
              // ],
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

  $response1 = $client->post('http://192.168.74.43:9741/api/BB/Inquiry', [
      'headers' => $headers,
      'json' => $body
  ]);
$responseBody = $response1->getBody()->getContents();

// Decode the JSON string into an associative array
$responseArray = json_decode($responseBody, true);
  // echo $response->getBody()->getContents();
print_r($responseArray);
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
      'Authorization' => 'Bearer '.$access_token
  ];
  $minLengt = 16;
$maxLengt = 16;

// Generate a random number with a random length between 9 and 14 digits
$randomLengt = rand($minLengt, $maxLengt);
$st = rand(pow(10, $randomLengt-1), pow(10, $randomLengt) - 1);

  $body = [

          "Channel" => "BLB",
          "RequestDate" => "5/10/2022",
          "Stan" => $st,
          "Prefix" => "0214",
          "Product" => "SWHC",
          "URLType" => "TopUp",
          "RequestParams" => [
              [
                  "Key" => "Mobile Number",
                  "Value" => $d['phone'],
                  "MappingName" => "Mobile Number"
              ],
              [
                  "Key" => "CNIC",
                  "Value" => $d['cnic'],
                  "MappingName" => "CNIC"
              ],
              [
                  "Key" => "Date Time",
                  "Value" => "20240923152355",
                  "MappingName" => "Date Time"
              ],
              [
                  "Key" => "Segment ID",
                  "Value" => "SWHC",
                  "MappingName" => "Segment ID"
              ],
              [
                  "Key" => "AccountNo",
                  "Value" => $responseArray['data']['account'],
                  "MappingName" => "AccountNo"
              ],
              [
                  "Key" => "Amount",
                  "Value" => "10000",
                  "MappingName" => "Amount"
              ]
          ]
  ];

  $response2 = $client->post('http://192.168.74.43:9741/api/BB/TopUp', [
      'headers' => $headers,
      'json' => $body
  ]);


   // echo $response->getBody()->getContents()."<br>";
  echo $responseBody."<br>";
   echo $response2->getBody()->getContents()."<br>";


}

      }



  // public function getToken()
  //   {
  //       $response = Http::post('http://192.168.74.43:9741/Token', [
  //           'Grant_type' => 'password',
  //           'Username' => 'VTBOYVR3PT0=',
  //           'Password' => 'G/qbm8QCGpok9oNcjTjtAXfn5yzEe43EFo6qAhMkeqU=',
  //       ]);
  //      return $response;
  //       if ($response->successful()) {
  //           $data = $response->json();
  //           // Handle the response data as needed
  //           return response()->json($data);
  //       } else {
  //           // Handle the error
  //           return response()->json(['error' => 'Unable to fetch token'], $response->status());
  //       }
  //   }
public function accountcreation(Request $request)
    {

        $account = DB::select("SELECT hc_accounts.id as account_ID,hc_accounts.name as fullname,father_spouse_name as FHname,relationship as relation,gender as Gender,cnic as CNIC,dob as DOB, bdistricts.name as District , btehsils.name as Tehsil, address as Address, beneficiary_status as Accountowner,cnic_issuedate as issuedate from hc_accounts left join bdistricts on bdistricts.id = district left join btehsils on tehsil = btehsils.id where account_status is null and directorverification = '1' ") ;



        return response()->json(['success'=>'PWDs data',
        'PWD info'=> $account,

        ]
         , 200);
    }

    public function accountcreated(Request $request)
    {

        $account = DB::select("SELECT hc_accounts.id as account_ID,hc_accounts.name as fullname,father_spouse_name as FHname,relationship as relation,gender as Gender,cnic as CNIC,dob as DOB, bdistricts.name as District , btehsils.name as Tehsil, address as Address, beneficiary_status as Accountowner, account_no as Accountnumber, account_status as Accountstatus,adate as openingdate,segment_id as Segmentid , segment_name as Segmentname,cnic_issuedate as issuedate , cardstatus as CardStatus from hc_accounts left join bdistricts on bdistricts.id = district left join btehsils on tehsil = btehsils.id where account_status is not null ") ;



        return response()->json(['success'=>'PWDs data',
        'PWD info'=> $account,

        ]
         , 200);
    }

    public function createAccountStatusLog(Request $request)
{
    $validator = Validator::make($request->all(), [
        'account_no' => [
        'required',
        'string',
        'regex:/^908/'
    ],
        'cnic' => 'required|string',
        'status' => 'required|string',
        'datetime' => 'required|date',
    ])->stopOnFirstFailure(true);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'status' => 400,
            'errors' => $validator->errors(),
        ], 400);
    }

    $data = DB::table('account_status_logs')->insertGetId([
        'account_no' => $request->account_no,
        'cnic' => $request->cnic,
        'status' => $request->status,
        'datetime' => $request->datetime,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    

    return response()->json([
        'success' => true,
        'status' => 200,
        'message' => 'Account status log created successfully',
     
    ], 200);
}

    /** BOP expiry / dormancy webhook (live). */
    public function createExpiryDormancyLog(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'account_no' => ['required', 'string', 'regex:/^908/'],
            'cnic' => 'required|string',
            'phone_no' => 'required|string',
            'state_code' => 'required|string',
            'datetime' => 'required|date',
            'description' => 'required|string',
        ])->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'status' => 400,
                'errors' => $validator->errors(),
            ], 400);
        }

        DB::table('account_expiry_dormancy_logs')->insertGetId([
            'cnic' => $request->cnic,
            'account_no' => $request->account_no,
            'phone_no' => $request->phone_no,
            'state_code' => $request->state_code,
            'datetime' => $request->datetime,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'status' => 200,
            'message' => 'Expiry/dormancy log created successfully',
        ], 200);
    }


   public function accountstore(Request $request)
    {


       $validatorc = Validator::make($request->all(), [


          'account_ID' =>'required|numeric',
          'Accountnumber'=> 'required',
            'Accountstatus'=> 'required',
            'openingdate'=>'required',
            'Segmentid'=>'required',
            'Segmentname'=> 'required',
            'CardStatus'=>'',
        ])->stopOnFirstFailure(true);
        if ($validatorc->fails()) {
          return response()->json([
            'success'=>'Getting error',

            'status' => 400,
              'errors' => $validatorc->errors(),
          ], 400);
      }

     else{
             $dataregform =HcAccounts::updateOrCreate(['id' => $request->account_ID], [

             'account_no'=> $request->Accountnumber,
            'account_status'=> $request->Accountstatus,
            'adate'=>$request->openingdate,
            'segment_id'=>$request->Segmentid,
            'segment_name'=> $request->Segmentname,
            'cardstatus'=>$request->CardStatus,

'updated_at' => date('Y-m-d H:i:s')
             ]);
      $account = DB::select("SELECT hc_accounts.id as account_ID,hc_accounts.name as fullname,father_spouse_name as FHname,relationship as relation,gender as Gender,cnic as CNIC,dob as DOB, bdistricts.name as District , btehsils.name as Tehsil, address as Address, beneficiary_status as Accountowner, account_no as Accountnumber, account_status as Accountstatus,adate as openingdate,segment_id as Segmentid , segment_name as Segmentname,cnic_issuedate as issuedate , cardstatus as CardStatus from hc_accounts left join bdistricts on bdistricts.id = district left join btehsils on tehsil = btehsils.id where hc_accounts.id = '$dataregform->id'") ;

                 return response()->json([
            'success'=>'Account info updated',

            'status' => 200,
              'PWD Account Create' => $account,
          ], 200);

      }
}
 public function accounttransactions(Request $request)
    {

    	
        // if(isset($request->CNIC)){
        //         $validatorc = Validator::make($request->all(), [



        //   'CNIC'=>'required',
        //     'TransactionType'=> 'required',
        //     'Description'=>'required',
        //     'RemaingBalance'=>'required',
        //          'Transferamount'=>'required',
        //     'Transactiondate'=> 'required',
        // ])->stopOnFirstFailure(true);
        // }
         if(isset($request->Accountnumber)){
            $validatorc = Validator::make($request->all(), [


              'CNIC' => '',
          'Accountnumber'=> 'required',
               'Referenceno'=>'required',
            'TransactionType'=> 'required|in:credit,debit,mobilenumberupdated',
            'Description'=>'required',
            'RemaingBalance'=>'',
                 'Transferamount'=>'',
            'Transactiondate'=> 'required',
            'Transactioncode'=>'',
            'Previousmobileno' =>'',
            'Updatedmobileno'  => '',
            'Branchcode'=> '',
        ])->stopOnFirstFailure(true);
        }
        else{
        return response()->json([
            'success'=>'Getting error',

            'status' => 400,
              'errors' => 'Accountnumber one Field is mandatory',
          ], 400);
        }



        if ($validatorc->fails()) {
          return response()->json([
            'success'=>'Getting error',

            'status' => 400,
              'errors' => $validatorc->errors(),
          ], 400);
      }

     else{
         
try{

    $accountid = DB::select("SELECT id from hc_accounts where cnic = '$request->CNIC' or account_no = '$request->Accountnumber'")[0]->id;
  } catch(\Exception $ex) {
    // return response()->json([
      $accountid = NULL;
          //   'success'=>'Getting error',

          //   'status' => 400,
          //     'errors' => 'CNIC or Accountnumber is invalid',
          // ], 400);

}
        $checkAccTrans = AccountTransactions::where('Accountnumber', $request->Accountnumber)->count();
        if ($checkAccTrans > 1) {
            $lastAccTrans   = AccountTransactions::where('Accountnumber', $request->Accountnumber) ->orderBy('id', 'desc')  // Order by `id` or `created_at`
    ->first(); 
            if ($request->TransactionType == 'credit') {
                $newRemainingBalance = $lastAccTrans->remainingamount + $request->Transferamount;
            } else if ($request->TransactionType == 'debit') {
                $newRemainingBalance = $lastAccTrans->remainingamount - $request->Transferamount;
            }else{
            	
            	  $newRemainingBalance = $lastAccTrans->remainingamount ;
            }
            $dataregform    = AccountTransactions::insert( [
                'hc_account_id'     => $accountid,
                  'cnic'     => empty($request->CNIC) ? null : $request->CNIC,
                      'previousmobileno' =>empty($request->Previousmobileno) ? null : $request->Previousmobileno,
            'updatemobileno'  => empty($request->Updatedmobileno) ? null : $request->Updatedmobileno,
            'branchcode'=>  empty($request->Branchcode) ? null : $request->Branchcode,
                'Accountnumber'     => $request->Accountnumber,
                'Referenceno'       => $request->Referenceno,
                'transactiontype'   => $request->TransactionType,
                'description'       => $request->Description,
                'transferamount'    => empty($request->Transferamount) ? null : $request->Transferamount,
                'remainingamount'   => $newRemainingBalance,
                'transaction_code'  => $request->Transactioncode,
                'adate'             => $request->Transactiondate,
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s')
                 ]);
        } else {
            if ($request->TransactionType == 'credit') {
                $newRemainingBalance =  $request->Transferamount;
            } else if ($request->TransactionType == 'debit') {
                $newRemainingBalance =  $request->Transferamount;
            }else{
            	
            	  $newRemainingBalance = $lastAccTrans->remainingamount ;
            }
            $dataregform = AccountTransactions::insert( [
                'hc_account_id'     => $accountid,
             'cnic'     => empty($request->CNIC) ? null : $request->CNIC,
                      'previousmobileno' =>empty($request->Previousmobileno) ? null : $request->Previousmobileno,
            'updatemobileno'  => empty($request->Updatedmobileno) ? null : $request->Updatedmobileno,
            'branchcode'=>  empty($request->Branchcode) ? null : $request->Branchcode,
                'Accountnumber'     => $request->Accountnumber,
                'Referenceno'       => $request->Referenceno,
                'transactiontype'   => $request->TransactionType,
                'description'       => $request->Description,
                'transaction_code'  => $request->Transactioncode,
                  'transferamount'    => empty($request->Transferamount) ? null : $request->Transferamount,
                'remainingamount'   => $newRemainingBalance,
                'adate'             => $request->Transactiondate,
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s')
                 ]);
        }
        
        


      $account = DB::select("SELECT Accountnumber,Referenceno, transactiontype as TransactionType ,description as Description, transferamount as Transferamount, remainingamount as  RemaingBalance,adate as Transactiondate  from account_transactions  where hc_account_id= '$accountid'") ;

                 return response()->json([
            'success'=>'Account transactions inserted',

            'status' => 200,
              'Account transaction ' => $dataregform,
          ], 200);

      }

}

public function getUpdatedphonenos(Request $request)
{
    // Define validation rules
    $validator = Validator::make($request->all(), [
        'National_Identity_Card' => 'required|string|max:255',
        'Account_Number' => 'required|string|max:255',
        'Phone_Number' => 'required|string|max:255',
        'Updated_Phoneno' => 'required|string|max:255',
        'Description' => 'required|string|max:255',
        'Reference_Number' => 'required|string|max:255',
        'Branch_Code' => 'required|string|max:255',
        'Date_with_Time' => 'required|string|max:255',
    ]);

    // Check if validation fails
    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);
    }

    try {
        // Save the validated data into the Updatedphoneno model
        $updatedphoneno = new Updatedphoneno();
        $updatedphoneno->cnic = $request->input('National_Identity_Card');
        $updatedphoneno->account_number = $request->input('Account_Number');
        $updatedphoneno->prev_phone_number = $request->input('Phone_Number');
        $updatedphoneno->updated_phoneno = $request->input('Updated_Phoneno');
        $updatedphoneno->description = $request->input('Description');
        $updatedphoneno->refnumber = $request->input('Reference_Number');
        $updatedphoneno->branchcode = $request->input('Branch_Code');
        $updatedphoneno->datetime = $request->input('Date_with_Time');
        $updatedphoneno->save();

        // Return success response
        return response()->json([
            'status' => true,
            'message' => 'Phone numbers updated and saved successfully',
            'data' => [
                'National_Identity_Card' => $updatedphoneno->cnic,
                'Account_Number' => $updatedphoneno->account_number,
                'Phone_Number' => $updatedphoneno->prev_phone_number,
                'Updated_Phoneno' => $updatedphoneno->updated_phoneno,
                'Description' => $updatedphoneno->description,
                'Reference_Number' => $updatedphoneno->refnumber,
                'Branch_Code' => $updatedphoneno->branchcode,
                'Date_with_Time' => $updatedphoneno->datetime,
            ],
        ], 200);

    } catch (\Exception $e) {
        // Handle any errors and return failure response
        return response()->json([
            'status' => false,
            'message' => 'An error occurred while updating and saving phone numbers',
            'error' => $e->getMessage(),
        ], 500);
    }
}


// $pwdpinfos = DB::table('hc_accounts')
        //                 ->leftJoin('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
        //                 ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        //                 ->leftJoin('btehsils', 'hc_accounts.tehsil', '=', 'btehsils.id')
        //                 ->where('directorverification', '1')
        //                 ->whereNotIn('hc_accounts.pwdpinfos_id', function($query) {
        //                     $query->select('pwdpinfos_id')
        //                           ->from('hcbop_stats');
        //                 })
        //                 ->select('hc_accounts.cnic', 'pwdpinfos.phone', 'hc_accounts.name', 'hc_accounts.dob', 'hc_accounts.father_spouse_name','pwdpinfos.nationality', 'hc_accounts.segment_id', 'bdistricts.name as district','btehsils.name as tehsil')
        //                 ->take(5)
        //                 ->get();
    // 1st BOP Registration
    public function pwddatastore(Request $request)
    {
        
        // $pwdpinfos = DB::table('hc_accounts')
        //                 ->leftJoin('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
        //                 ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
        //                 ->leftJoin('btehsils', 'hc_accounts.tehsil', '=', 'btehsils.id')
        //                 // ->where('directorverification', '1')
        //                 ->whereIN('hc_accounts.id', [1,2,3,4])
        //                 ->whereNotIn('hc_accounts.pwdpinfos_id', function($query) {
        //                     $query->select('pwdpinfos_id')
        //                           ->from('hcbop_stats');
        //                 })
        //                 ->select('hc_accounts.cnic', 'pwdpinfos.phone', 'hc_accounts.name', 'hc_accounts.dob', 
        //                 'hc_accounts.father_spouse_name','pwdpinfos.nationality', 'hc_accounts.segment_id', 'bdistricts.name as district','btehsils.name as tehsil', 'hc_accounts.pwdpinfos_id')
        //                 // ->take(5)
        //                 ->get();
        $pwdpinfos = DB::table('hcbop_temp_registrations')->get();

            
        foreach ($pwdpinfos as $pwdpinfos) {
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
                $date       = Carbon::now()->format('d/m/Y');
                $dateTime   = Carbon::now()->format('YmdHis');
                while (true) {
                    $length               = rand(9, 14);
                    $retrieval_ref_no     = rand(1 * pow(10, $length - 1), (pow(10, $length) - 1));
                    $retrieval_ref_no_check = Hctopup::where('r_retrieval_Reference_Number', $retrieval_ref_no)->exists();
                    if ($retrieval_ref_no_check) {
                        continue; 
                    } else {
                        break; 
                    }
                }
                while (true) {
                    $stan = rand(100000, 999999);
                    $stan_check = Hctopup::where('stan', $stan)->exists();
                    if ($stan_check) {
                        continue; 
                    } else {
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
                            ],
                            [
                                "Key" => "Address",
                                "Value" => $pwdpinfos->address,
                                "MappingName" => "Address"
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
                    $hcresp = HcbopResponse::create([
                        'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                        'cnic' => $pwdpinfos->cnic,
                        'responseCode' => $registration->responseCode,
                        'responseMessage' => $registration->responseMessage,
                        'retrieval_Reference_Number' => $registration->retrieval_Reference_Number
                    ]);
                     
                    if ($registration->responseCode == 200) {
                        # code...
                    $registration_retrieval_Reference_Number = $registration->retrieval_Reference_Number;
                    $accountNo = $registration->data->accountNo;
                    $hc = HcAccounts::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'retrieval_ref_no' => $registration_retrieval_Reference_Number,
                            'account_no' => $accountNo,
                        ]
                    );
                   
                    sleep(1);
                    $HcbopStats = HcbopStats::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'cnic'  => $pwdpinfos->cnic,
                            'registration'      => 1
                        ]
                    );
                    sleep(1);
                    $Hctopup = Hctopup::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                        [
                            'stan'                              => $stan,
                            'r_retrieval_Reference_Number'      => $retrieval_ref_no,
                        ]
                    );
                    sleep(1);
                    }
                }
                // else if (4)
                else
                {
                    $Hctopup = 0;
                    $hc = 0;
                    $HcbopStats = HcbopStats::updateOrCreate(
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
        return response()->json([
            "HcbopStats" => $HcbopStats,
            "HC" => $hc
        ], 200);
        
    }
    public function pwddatainquiry(Request $request)
    {
            $pwdpinfos = DB::table('hc_accounts')
                            ->leftJoin('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
                            ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
                            ->leftJoin('btehsils', 'hc_accounts.tehsil', '=', 'btehsils.id')
                            ->where('directorverification', '1')
                            ->whereNotIn('hc_accounts.pwdpinfos_id', function($query) {
                                $query->select('pwdpinfos_id')
                                      ->from('hcbop_stats')->where('registration', '=', '1')->whereNull('inquiry')->whereNull('topup');
                            })
                            ->select('hc_accounts.pwdpinfos_id','hc_accounts.cnic', 'pwdpinfos.phone', 'hc_accounts.name', 'hc_accounts.dob', 'hc_accounts.retrieval_ref_no', 'hc_accounts.father_spouse_name','pwdpinfos.nationality', 'hc_accounts.segment_id', 'bdistricts.name as district','btehsils.name as tehsil')
                            ->get();
            foreach ($pwdpinfos as $pwdpinfos) {
             
            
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
                             "Channel"      => "BLB",
                             "RequestDate"  => $date,
                             "Stan"         => "220033",
                             "Prefix"       => "0214",
                             "Product"      => "SWHC",
                             "URLType"      => "REGISTRATION_INQUIRY",
                             "RequestParams" => [
                                 [
                                     "Key"          => "Mobile Number",
                                     "Value"        => $pwdpinfos->phone,
                                     "MappingName"  => "Mobile Number"
                                 ],
                                 [
                                     "Key"          => "CNIC",
                                     "Value"        => $pwdpinfos->cnic,
                                     "MappingName"  => "CNIC"
                                 ],
                                 [
                                     "Key"          => "Date Time",
                                     "Value"        => $dateTime,
                                     "MappingName"  => "Date Time"
                                 ],
                                 [
                                     "Key"          => "Retrieval Reference Number",
                                     "Value"        => $pwdpinfos->retrieval_ref_no,
                                     "MappingName"  => " Retrieval Reference Number "
                                 ],
                                 [
                                     "Key"          => "Transaction Type",
                                     "Value"        => "RWCR",
                                     "MappingName"  => " Transaction Type "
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

                     $response = $client->post('http://192.168.74.43:9741/api/BB/Inquiry', [
                         'headers' => $headers,
                         'json' => $body
                     ]);

                    $inquiry = json_decode($response->getBody());
                    $userDataStatusCode = $response->getStatusCode();
                    if ($userDataStatusCode == 200)
                    {
                        $c = HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'  => $pwdpinfos->cnic,
                                'inquiry'      => 1
                            ]
                        );
                        return response()->json([
                            'message'   => 'BOP PWD INQUIRY Successfully...!',
                            'data'      => $inquiry,
                            'status'    => 200
                        ], 200);
                    }
                    else
                    {
                        $c = HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'  => $pwdpinfos->cnic,
                                'inquiry'      => 0
                            ]
                        );
                        return response()->json([
                            'message'   => 'NO DATA...!',
                            'data'      => [],
                            'status'    => 404
                        ], 404);
                    }
                }
                return 'Inquiry Of BOP PWD`s Done...!';
    }

    public function pwddatatopup(Request $request)
    {
            $pwdpinfos = DB::table('hc_accounts')
                            ->leftJoin('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
                            ->leftJoin('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
                            ->leftJoin('btehsils', 'hc_accounts.tehsil', '=', 'btehsils.id')
                            ->where('directorverification', '1')
                            ->whereNotIn('hc_accounts.pwdpinfos_id', function($query) {
                                $query->select('pwdpinfos_id')
                                      ->from('hcbop_stats')->where('registration', '=', '1')->where('inquiry', '=', '1')->whereNull('topup');
                            })
                            ->select('hc_accounts.pwdpinfos_id','hc_accounts.cnic', 'pwdpinfos.phone', 'hc_accounts.name', 'hc_accounts.dob', 'hc_accounts.father_spouse_name','pwdpinfos.nationality', 'hc_accounts.segment_id', 'bdistricts.name as district','btehsils.name as tehsil')
                            ->get();
                    // PUSH TO BOP FOR Account TOPUP !
            foreach($pwdpinfos as $pwdpinfos){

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
                    while (true) {
                         $stan = rand(100000, 999999);
                         $stan_check = Hctopup::where('stan', $stan)->exists();
                         if ($stan_check) {
                             continue; 
                         } else {
                             break; 
                         }
                     }
                     
                    $account_no     = '9080194515300028';
                    $amount         = '5000';
                    $segment_id     = 'SWHC';
                    $url_type       = 'TopUp';
                    $body = [

                        "Channel"       => "BLB",
                        "RequestDate"   => $date,
                        "Stan"          => $stan,
                        "Prefix"        => "0214",
                        "Product"       => "SWHC",
                        "URLType"       => $url_type,
                        "RequestParams" => [
                            [
                                "Key"           => "Mobile Number",
                                "Value"         => $pwdpinfos->phone,
                                "MappingName"   => "Mobile Number"
                            ],
                            [
                                "Key"           => "CNIC",
                                "Value"         => $pwdpinfos->cnic,
                                "MappingName"   => "CNIC"
                            ],
                            [
                                "Key"           => "Date Time",
                                "Value"         => $dateTime,
                                "MappingName"   => "Date Time"
                            ],
                            [
                                "Key"           => "Segment ID",
                                "Value"         => $segment_id,
                                "MappingName"   => "Segment ID"
                            ],
                            [
                                "Key"           => "AccountNo",
                                "Value"         => $account_no,
                                "MappingName"   => "AccountNo"
                            ],
                            [
                                "Key"           => "Amount",
                                "Value"         => $amount,
                                "MappingName"   => "Amount"
                            ]
                        ]
                    ];
                    $response       = $client->post('http://192.168.74.43:9741/api/BB/TopUp', [
                        'headers'   => $headers,
                        'json'      => $body
                    ]);
                    $top = json_decode($response->getBody());
                    $userDataStatusCode = $response->getStatusCode();
                    if ($userDataStatusCode == 200)
                    {
                         HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'          => $pwdpinfos->cnic,
                               'topup'          => DB::raw('topup + 1')
                            ]
                         );
                         $retrieval_Reference_Number = $top['retrieval_Reference_Number'];
                        $hctopuprequest = Hctopup::Create(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'          => $pwdpinfos->cnic,
                                'phone'         => $pwdpinfos->phone,
                                'account_no'    => $account_no,
                                'amount'        => $amount,
                                'request_date'  => $date,
                                'date_time'     => $dateTime,
                                'segment_id'    => $segment_id,
                                'stan'          => $stan,
                                'url_type'      => $url_type,
                                'retrieval_Reference_Number'      => $retrieval_Reference_Number,
                            ]
                        );
                        return response()->json([
                            'message'   => 'BOP PWD Topup Successfully...!',
                            'data'      => $top,
                            'status'    => 200
                        ], 200);
                    }
                    else
                    {
                        $c = HcbopStats::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                            [
                                'cnic'          => $pwdpinfos->cnic,
                                'topup'         => 0
                            ]
                        );
                        return response()->json([
                            'message'   => 'NO DATA...!',
                            'data'      => [],
                            'status'    => 404
                        ], 404);
                    }
                }
            return 'TOPUP For All PWD`s Is Done...!';
    }

    public function getdata(Request $request)
    {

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


  $cn = "3520116791817";
  $ph = "03170979917";

  // Extract the access token
  $access_token = $data['access_token'];
$data = [
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Asim Nazir", "cnic"=> "3520285813143", "fname"=> "Nazir", "Nationality"=> "Pakistan", "phone"=> "03238849494", "DOB"=> "1998-06-12", "POB"=> "Lahore", "Province"=> "Punjab", "District"=> "Lahore", "Tehsil"=> "Tehsil", "Address"=> "House no 4564 street 232 raza block allama iqbal town lahore"],
    ["n"=> "Zain Mirza", "cnic"=> "3520116791816", "fname"=> "Arif", "Nationality"=> "Pakistan", "phone"=> "03238849494", "DOB"=> "1998-06-12", "POB"=> "Lahore", "Province"=> "Punjab", "District"=> "Lahore", "Tehsil"=> "Tehsil", "Address"=> "House no 4564 street 232 raza block allama iqbal town lahore"],
    ["n"=> "Abdul Islam", "cnic"=> "3520285813145", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "000000", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520285813145", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "AFDSAFS", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520285813145", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "000000", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "sfdsdfdsf", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "1212", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "***", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "A", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "sfsdf", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "1212", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-128", "POB"=> "L", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "12121", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "@", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> ""],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "Malir", "Tehsil"=> "Mandi", "Address"=> "A"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "", "Tehsil"=> "Mandi", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Abdul Islam", "cnic"=> "3520228414323", "fname"=> "Abdul", "Nationality"=> "India", "phone"=> "03164626364", "DOB"=> "1998-06-12", "POB"=> "Karachi", "Province"=> "Sindh", "District"=> "12", "Tehsil"=> "12", "Address"=> "Joherabad, H# 1, St # 2 karachi"],
    ["n"=> "Wasif", "cnic"=> "3520133266807", "fname"=> "Mahmood", "Nationality"=> "Pakpattan", "phone"=> "03004845565", "DOB"=> "1998-06-12", "POB"=> "Lahore", "Province"=> "Sindh", "District"=> "Johertown", "Tehsil"=> "Faislabale", "Address"=> "Fasla townl lahore"],
    ["n"=> "Ata", "cnic"=> "3520274945567", "fname"=> "Rasool", "Nationality"=> "Lahore", "phone"=> "03401989399", "DOB"=> "1998-06@a12", "POB"=> "Lahore", "Province"=> "Punjab", "District"=> "Chungi", "Tehsil"=> "Amar sdh", "Address"=> "Fasla townl lahore"]
];
$na = [
    [
        "n"=> "Abdul Islam",
        "cnic"=> "3520228414323",
        "fname"=> "Abdul",
        "Nationality"=> "India",
        "phone"=> "03164626364",
        "DOB"=> "1998-06-12",
        "POB"=> "Karachi",
        "Province"=> "Sindh",
        "District"=> "Malir",
        "Tehsil"=> "Mandi",
        "Address"=> "Joherabad, H# 1, St # 2 karachi"
    ],
    [
        "n"=> "Asim Nazir",
        "cnic"=> "3520285813143",
        "fname"=> "Nazir",
        "Nationality"=> "Pakistan",
        "phone"=> "03238849494",
        "DOB"=> "1995-11-15",
        "POB"=> "Lahore",
        "Province"=> "Punjab",
        "District"=> "Lahore",
        "Tehsil"=> "Tehsil",
        "Address"=> "House no 4564 street 232 raza block allama iqbal town lahore"
    ]
]
;
$data2 = [
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "123", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "@", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "@", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "5656556", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "1233", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "@", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "121212", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "@", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "1111111111", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "aaaa", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "12121", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "@", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "12121", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "@", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "12121", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "@", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "12121", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "@", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "12121", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "@", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC1", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "352001456365", "fname"=> "Father name 1", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "@", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"]
]

;
$data1 = [
    ["n" => "Ali Abad", "cnic" => "3520014563653", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "", "cnic" => "3520014563650", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "123", "cnic" => "3520014563651", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "@", "cnic" => "3520014563652", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "@", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "5656556", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563654", "fname" => "", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563655", "fname" => "1233", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563656", "fname" => "@", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563657", "fname" => "Father name 1", "Nationality" => "", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563658", "fname" => "Father name 1", "Nationality" => "121212", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563659", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563660", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "@", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563661", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563662", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254565656", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563663", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "1111111111", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563681", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01","POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "@"],
    ["n" => "Ali Abad", "cnic" => "3520014563682", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563683", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC1", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563684", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "@", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563685", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563686", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Ali Abad", "cnic" => "3520014563687", "fname" => "Father name 1", "Nationality" => "Pakistan", "phone" => "03214655254", "DOB" => "1998-12-01", "POB" => "Islamabad", "SegmentId" => "SWHC", "Province" => "Punjab", "District" => "Vehari", "Tehsil" => "Multan", "Address" => "Faisal town, jinnah road, Multan"],
    ["n" => "Kamran", "cnic" => "3520176609681", "fname" => "Father name 1", "Nationality" => "United Kingdom", "phone" => "03228027947", "DOB" => "1999-12-01", "POB" => "Lahore", "SegmentId" => "SWHC", "Province" => "Balochistan", "District" => "Faislabale", "Tehsil" => "Sanfrancisco", "Address" => "Falcon road, karachi lahore pakistan"],
    ["n" => "Pascal", "cnic" => "4130650316745", "fname" => "Father name 1", "Nationality" => "United states of Sandha", "phone" => "03040322391", "DOB" => "1975-12-01", "POB" => "Lahore", "SegmentId" => "SWHC", "Province" => "Balochistan", "District" => "Faislabale", "Tehsil" => "Sanfrancisco", "Address" => "Falcon road, karachi lahore pakistan"],
    ["n" => "Zaeem", "cnic" => "3520280574137", "fname" => "Father name 1", "Nationality" => "UAE", "phone" => "03154480403", "DOB" => "1985-12-01", "POB" => "Lahore", "SegmentId" => "SWHC", "Province" => "Balochistan", "District" => "Faislabale", "Tehsil" => "Sanfrancisco", "Address" => "Falcon road, karachi lahore pakistan"],
    ["n" => "Shahid", "cnic" => "3520106581785", "fname" => "Father name 1", "Nationality" => "Bangladhesh", "phone" => "03234584046", "DOB" => "1962-12-01", "POB" => "Lahore", "SegmentId" => "SWHC", "Province" => "Balochistan", "District" => "Faislabale", "Tehsil" => "Sanfrancisco", "Address" => "Falcon road, karachi lahore pakistan"],
    ["n" => "Arslan", "cnic" => "3520115473977", "fname" => "Father name 1", "Nationality" => "Iran", "phone" => "03218444199", "DOB" => "1957-12-01", "POB" => "Lahore", "SegmentId" => "SWHC", "Province" => "Balochistan", "District" => "Faislabale", "Tehsil" => "Sanfrancisco", "Address" => "Falcon road, karachi lahore pakistan"]];

    $data3 = [
    ["n"=> "Ali Abad", "cnic"=> "3520014563653", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655254", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563650", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655255", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563651", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655256", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563652", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655257", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655258", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "@", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655259", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "5656556", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655260", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563654", "fname"=> "", "Nationality"=> "Pakistan", "phone"=> "03214755255", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563655", "fname"=> "233", "Nationality"=> "Pakistan", "phone"=> "03214755256", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563656", "fname"=> "@", "Nationality"=> "Pakistan", "phone"=> "03214755257", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563657", "fname"=> "Father name", "Nationality"=> "", "phone"=> "03214655000", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563658", "fname"=> "Father name", "Nationality"=> "121212", "phone"=> "03214655777", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563659", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563660", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "@", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563661", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563662", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655254565656", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563663", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "1111111111", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563664", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03114655254", "DOB"=> "", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563665", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03334655254", "DOB"=> "aaaa", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563666", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03444655254", "DOB"=> "1998", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563667", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655888", "DOB"=> "1998-12-01", "POB"=> "", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563668", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655555", "DOB"=> "1998-12-01", "POB"=> "12121", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563669", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655444", "DOB"=> "1998-12-01", "POB"=> "@", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563670", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03211111111", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563671", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03175454745", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563672", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03175454999", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "", "District"=> "Vehari", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563673", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214659874", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563674", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214659875", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563675", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214659876", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "", "Tehsil"=> "Multan", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563676", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655123", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563677", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655632", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563678", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655125", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "@", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563679", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655698", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563680", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655690", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563681", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655691", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563682", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655692", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563683", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655693", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC1", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563684", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655694", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "@", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563685", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655696", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563686", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655697", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Ali Abad", "cnic"=> "3520014563687", "fname"=> "Father name", "Nationality"=> "Pakistan", "phone"=> "03214655698", "DOB"=> "1998-12-01", "POB"=> "Islamabad", "SegmentId"=> "SWHC", "Province"=> "Punjab", "District"=> "Vehari", "Tehsil"=> "", "Address"=> "Faisal town, jinnah road, Multan"],
    ["n"=> "Kamran", "cnic"=> "3520176609681", "fname"=> "Father name", "Nationality"=> "United Kingdom", "phone"=> "03228027947", "DOB"=> "1999-12-01", "POB"=> "Lahore", "SegmentId"=> "SWHC", "Province"=> "Balochistan", "District"=> "Faislabale", "Tehsil"=> "Sanfrancisco", "Address"=> "Falcon road, karachi lahore pakistan"],
    ["n"=> "Pascal", "cnic"=> "4130650316745", "fname"=> "Father name", "Nationality"=> "United states of Sandha", "phone"=> "03040322391", "DOB"=> "1975-12-01", "POB"=> "Lahore", "SegmentId"=> "SWHC", "Province"=> "Balochistan", "District"=> "Faislabale", "Tehsil"=> "Sanfrancisco", "Address"=> "Falcon road, karachi lahore pakistan"],
    ["n"=> "Zaeem", "cnic"=> "3520280574137", "fname"=> "Father name", "Nationality"=> "UAE", "phone"=> "03154480403", "DOB"=> "1985-12-01", "POB"=> "Lahore", "SegmentId"=> "SWHC", "Province"=> "Balochistan", "District"=> "Faislabale", "Tehsil"=> "Sanfrancisco", "Address"=> "Falcon road, karachi lahore pakistan"],
    ["n"=> "Shahid", "cnic"=> "3520106581785", "fname"=> "Father name", "Nationality"=> "Bangladhesh", "phone"=> "03234584046", "DOB"=> "1962-12-01", "POB"=> "Lahore", "SegmentId"=> "SWHC", "Province"=> "Balochistan", "District"=> "Faislabale", "Tehsil"=> "Sanfrancisco", "Address"=> "Falcon road, karachi lahore pakistan"],
    ["n"=> "Arslan", "cnic"=> "3520115473977", "fname"=> "Father name", "Nationality"=> "Iran", "phone"=> "03218444199", "DOB"=> "1957-12-01", "POB"=> "Lahore", "SegmentId"=> "SWHC", "Province"=> "Balochistan", "District"=> "Faislabale", "Tehsil"=> "Sanfrancisco", "Address"=> "Falcon road, karachi lahore pakistan"]
];
$data4 = [
    [
      "n"=> "Ali Abad",
      "cnic"=> "3520010063682",
      "fname"=> "Father name",
      "Nationality"=> "Pakistan",
      "phone"=> "03214655547",
      "DOB"=> "1998-12-01",
      "POB"=> "Islamabad",
      "SegmentId"=> "",
      "Province"=> "Punjab",
      "District"=> "Vehari",
      "Tehsil"=> "Multan",
      "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
      "n"=> "Ali Abad",
      "cnic"=> "3520200563683",
      "fname"=> "Father name",
      "Nationality"=> "Pakistan",
      "phone"=> "03214610003",
      "DOB"=> "1998-12-01",
      "POB"=> "Islamabad",
      "SegmentId"=> "SWHC1",
      "Province"=> "Punjab",
      "District"=> "Vehari",
      "Tehsil"=> "Multan",
      "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
      "n"=> "Ali Abad",
      "cnic"=> "3520014700684",
      "fname"=> "Father name",
      "Nationality"=> "Pakistan",
      "phone"=> "03217535694",
      "DOB"=> "1998-12-01",
      "POB"=> "Islamabad",
      "SegmentId"=> "@",
      "Province"=> "Punjab",
      "District"=> "Vehari",
      "Tehsil"=> "Multan",
      "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
      "n"=> "Ali Abad",
      "cnic"=> "3520054863679",
      "fname"=> "Father name",
      "Nationality"=> "Pakistan",
      "phone"=> "03217465698",
      "DOB"=> "1998-12-01",
      "POB"=> "Islamabad",
      "SegmentId"=> "SWHC",
      "Province"=> "Punjab",
      "District"=> "Vehari",
      "Tehsil"=> "Multan",
      "Address"=> ""
    ],
    [
      "n"=> "Ali Abad",
      "cnic"=> "3520014600080",
      "fname"=> "Father name",
      "Nationality"=> "Pakistan",
      "phone"=> "03214125690",
      "DOB"=> "1998-12-01",
      "POB"=> "Islamabad",
      "SegmentId"=> "SWHC",
      "Province"=> "Punjab",
      "District"=> "Vehari",
      "Tehsil"=> "Multan",
      "Address"=> "1212121"
    ],
    [
      "n"=> "Ali Abad",
      "cnic"=> "3520514563681",
      "fname"=> "Father name",
      "Nationality"=> "Pakistan",
      "phone"=> "03211595691",
      "DOB"=> "1998-12-01",
      "POB"=> "Islamabad",
      "SegmentId"=> "SWHC",
      "Province"=> "Punjab",
      "District"=> "Vehari",
      "Tehsil"=> "Multan",
      "Address"=> "@"
    ],
    [
      "n"=> "123",
      "cnic"=> "3520517563681",
      "fname"=> "Father name",
      "Nationality"=> "Pakistan",
      "phone"=> "03219000691",
      "DOB"=> "1998-12-01",
      "POB"=> "Islamabad",
      "SegmentId"=> "SWHC",
      "Province"=> "Punjab",
      "District"=> "Vehari",
      "Tehsil"=> "Multan",
      "Address"=> "Faisal town, jinnah road,Multan"
    ]
  ];
  $data5 = [
    // [
    //     "Name"=> "Nouman Ali",
    //     "CNIC"=> "3520285813143",
    //     "Father/Husband"=> "Muntakhib ali",
    //     "Nationality"=> "Pakistan",
    //     "Mobile"=> "03214655999",
    //     "DOB"=> "1901-12-01",
    //     "POB"=> "Islamabad",
    //     "SegmentId"=> "SWHC",
    //     "Province"=> "Punjab",
    //     "District"=> "Vehari",
    //     "Tehsil"=> "Multan",
    //     "Address"=> "Faisal town, jinnah road,Multan"
    // ],
    // [
    //     "Name"=> "Abdul Qadir",
    //     "CNIC"=> "3520228421236",
    //     "Father/Husband"=> "Gulam rasool",
    //     "Nationality"=> "Singapore",
    //     "Mobile"=> "03464626364",
    //     "DOB"=> "1937-12-01",
    //     "POB"=> "Islamabad",
    //     "SegmentId"=> "SWHC",
    //     "Province"=> "Punjab",
    //     "District"=> "Vehari",
    //     "Tehsil"=> "Multan",
    //     "Address"=> "Faisal town, jinnah road,Multan"
    // ],
    // [
    //     "Name"=> "Mudassir",
    //     "CNIC"=> "3565221456985",
    //     "Father/Husband"=> "Ghulam murtaza",
    //     "Nationality"=> "Pakistan",
    //     "Mobile"=> "03238849494",
    //     "DOB"=> "1901-12-01",
    //     "POB"=> "Islamabad",
    //     "SegmentId"=> "SWHC",
    //     "Province"=> "Punjab",
    //     "District"=> "Vehari",
    //     "Tehsil"=> "Multan",
    //     "Address"=> "Faisal town, jinnah road,Multan"
    // ],
    [
        "Name"=> "Jahanzaib",
        "CNIC"=> "3540154565456",
        "Father/Husband"=> "Abdul Islam",
        "Nationality"=> "Pakistan",
        "Mobile"=> "03213744449",
        "DOB"=> "12-1-19999",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
        "Name"=> "Faheem",
        "CNIC"=> "3654012365478",
        "Father/Husband"=> "Sajid",
        "Nationality"=> "Pakistan",
        "Mobile"=> "03187225846",
        "DOB"=> "1999-12-01",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "1212121"
    ],
    [
        "Name"=> "Neemat",
        "CNIC"=> "3630156195829",
        "Father/Husband"=> "Abbas",
        "Nationality"=> "USA",
        "Mobile"=> "032115956916",
        "DOB"=> "1965-12-01",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
        "Name"=> "Jalil",
        "CNIC"=> "3521220122222",
        "Father/Husband"=> "Asif",
        "Nationality"=> "Pakistan",
        "Mobile"=> "03219000600",
        "DOB"=> "1992-12-01",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
        "Name"=> "Jahanzaib",
        "CNIC"=> "35401-5446545-6",
        "Father/Husband"=> "Abdul Islam",
        "Nationality"=> "Pakistan",
        "Mobile"=> "03213744449",
        "DOB"=> "1999-12-01",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
        "Name"=> "Jalil",
        "CNIC"=> "3521220122222",
        "Father/Husband"=> "Asif",
        "Nationality"=> "",
        "Mobile"=> "03219000600",
        "DOB"=> "1992-12-01",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "Faisal town, jinnah road,Multan"
    ],
    [
        "Name"=> "Jalil",
        "CNIC"=> "3521220122252",
        "Father/Husband"=> "Asif",
        "Nationality"=> "Pakistan",
        "Mobile"=> "03219000600",
        "DOB"=> "1992-12-01",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "sssssss"
    ],
    [
        "Name"=> "Abdul Islam",
        "CNIC"=> "3520228414323",
        "Father/Husband"=> "Abdul Saeed",
        "Nationality"=> "Pakistan",
        "Mobile"=> "03187225844",
        "DOB"=> "1984-12-01",
        "POB"=> "Islamabad",
        "SegmentId"=> "SWHC",
        "Province"=> "Punjab",
        "District"=> "Vehari",
        "Tehsil"=> "Multan",
        "Address"=> "Faisal town, jinnah road,Multan"
    ]
];
$minLength = 9;
$maxLength = 14;

// Generate a random number with a random length between 9 and 14 digits
$randomLength = rand($minLength, $maxLength);
$r = rand(pow(10, $randomLength-1), pow(10, $randomLength) - 1);

$s = "211825";
$zain = DB::select("SELECT * from PersonInfo where id between '2000' and '2005'");
  foreach ($zain as $d){

    // dd($d["phone"]);
    $client = new Client();
  

  $headers = [
      'Content-Type' => 'application/json',
      'Authorization' => 'Bearer '.$access_token
  ];
$minLength = 10;
$maxLength = 10;

// Generate a random number with a random length between 9 and 14 digits
$randomLength = rand($minLength, $maxLength);
$rn = rand(pow(10, $randomLength-1), pow(10, $randomLength) - 1);
$st = $s +1;
  $body = [
     "Channel" => "BLB",
          "RequestDate" => "29/07/2024",
          "Stan" => "$st",
          "Prefix" => "0214",
          "Product" => "SWHC",
          "URLType" => "REGISTRATION",
          "RequestParams" => [
              [
                  "Key" => "Mobile Number",
                  "Value" => $d->Mobile,
                  "MappingName" => "Mobile Number"
              ],
              [
                  "Key" => "CNIC",
                  "Value" => $d->CNIC,
                  "MappingName" => "CNIC"
              ],
              [
                  "Key" => "Date Time",
                  "Value" => "20240729152355",
                  "MappingName" => "Date Time"
              ],
              [
                  "Key" => "Retrieval Reference Number",
                  "Value" => "$rn",
                  "MappingName" => "Retrieval Reference Number"
              ],
              [
                  "Key" => "Name",
                   "Value" => $d->Name,
                  "MappingName" => "Name"
              ],
              [
                  "Key" => "DOB",
                "Value" => $d->DOB,
                  "MappingName" => "DOB"
              ],
              [
                  "Key" => "FatherOrHusband_Name",
                    "Value" => $d->Father,
                  "MappingName" => "FatherOrHusband_Name"
              ],
              [
                  "Key" => "Nationality",
                   "Value" => "PK",
                  "MappingName" => "Nationality"
              ],
              [
                  "Key" => "PlaceOfBirth",
                   "Value" => $d->POB,
                  "MappingName" => "PlaceOfBirth"
              ],
              [
                  "Key" => "Segment ID",
                  "Value" => $d->SegmentId,
                  "MappingName" => "Segment ID"
              ],
              [
                  "Key" => "Province",
                "Value" => $d->Province,
                  "MappingName" => "Province"
              ],
              [
                  "Key" => "District",
                     "Value" => $d->District,
                  "MappingName" => "District"
              ],
              [
                  "Key" => "Tehsil",
                     "Value" => $d->Tehsil,
                  "MappingName" => "Tehsil"
              ],
               [
                  "Key" => "Address",
                     "Value" => $d->Address,
                  "MappingName" => "Address"
              ]
          ]
  ];
$startTime = microtime(true);
  $response = $client->post('http://192.168.74.43:9741/api/BB/REGISTRATION', [
      'headers' => $headers,
      'json' => $body
  ]);
  $endTime = microtime(true);

// Calculate the total response time (in seconds)
$responseTime = $endTime - $startTime;

  // Display the details
echo "Request Time: " . $startTime  . "<br>";
echo "Request:<br>";
print_r($body);
echo "<br>";
echo "Response:<br>";
echo $response->getBody()->getContents() . "<br>";
echo "Response Time: " .   $endTime." <br>";

echo "Response Time diff: " . $responseTime . " seconds<br>";
}
}

public function boptoptest(){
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
          // dd($response);

  $data = json_decode($response, true);

  $access_token = $data['access_token'];
//     $zain = DB::select("SELECT * from hcbop_test_disbursements where id between '37' and '39'");
  
// foreach ($zain as $d) {
  # code...
$minLength = 16;
$maxLength = 16;

// Generate a random number with a random length between 9 and 14 digits
$randomLength = rand($minLength, $maxLength);
$rn = rand(pow(10, $randomLength-1), pow(10, $randomLength) - 1);
$minLengt = 16;
$maxLengt = 16;

// Generate a random number with a random length between 9 and 14 digits
$randomLengt = rand($minLengt, $maxLengt);
$st = rand(pow(10, $randomLengt-1), pow(10, $randomLengt) - 1);

$r = "SWHC".$rn;

    $client = new Client();

  $headers = [
      'Content-Type' => 'application/json',
      'Authorization' => 'Bearer '.$access_token
  ];

  $body = [

          "Channel" => "BLB",
          "RequestDate" => "03/09/2024",
          "Stan" => "$st",
          "Prefix" => "0214",
          "Product" => "SWHC",
          "URLType" => "TopUp",
          "RequestParams" => [
              [
                  "Key" => "Mobile Number",
                  "Value" => "03228027947",
                  "MappingName" => "Mobile Number"
              ],
              [
                  "Key" => "CNIC",
                  "Value" => "3520176609681",
                  "MappingName" => "CNIC"
              ],
              [
                  "Key" => "Date Time",
                  "Value" => "20240905092355",
                  "MappingName" => "Date Time"
              ],
              [
                  "Key" => "Segment ID",
                  "Value" => "SWHC",
                  "MappingName" => "Segment ID"
              ],
              [
                  "Key" => "AccountNo",
                  "Value" => "9080194527800010",
                  "MappingName" => "AccountNo"
              ],
              [
                  "Key" => "Amount",
                  "Value" => "11500",
                  "MappingName" => "Amount"
              ]
          ]
  ];
  // Start tracking time before the API request
$startTime = microtime(true);
// dd($body);
  $response2 = $client->post('http://192.168.74.43:9741/api/BB/TopUp', [
      'headers' => $headers,
      'json' => $body
  ]);
  $endTime = microtime(true);

// Calculate the total response time (in seconds)
$responseTime = $endTime - $startTime;

  // Display the details
echo "Request Time: " . now() . "<br>";
echo "Request:<br>";
print_r($body);
echo "<br>";
echo "Response:<br>";
echo $response2->getBody()->getContents() . "<br>";
echo "Response Time: " . $responseTime . " seconds<br>";
}
// }
    public function hcbopregistrationstopups(Request $request)
    {
        // $sql = "SELECT hcbop_registrations.pwdpinfos_id, hcbop_registrations.cnic, hcbop_registrations.phone, hc_accounts.account_no, fund_transactions.transfer_amount, fund_transactions.transaction_no
        //     FROM hcbop_registrations
        //     JOIN hcbop_topups ON hcbop_topups.registrations_id = hcbop_registrations.id
        //     JOIN fund_transactions ON fund_transactions.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
        //     JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
        //     WHERE fund_transactions.transaction_no > (select count(pwdpinfos_id) from hcbopinquiry_responses)
        //     AND hcbop_registrations.soft_del IS NULL
        //     AND hc_accounts.account_no IS NOT NULL
        //     ORDER BY hcbop_registrations.id ASC
        //     limit 10";
        // $pwdpinfos = DB::select($sql);
        $pwdpinfos = [
            [
                'pwdpinfos_id' => 1234,
                'cnic' => '3520285319595',
                'phone' => '03211489185',
                'account_no' => '9080194553608888',
                'transfer_amount' => 10500,
                'transaction_no' => '1',
            ],
            [
                'pwdpinfos_id' => 1235,
                'cnic' => '3520285319594',
                'phone' => '03211489125',
                'account_no' => '9080194553700014',
                'transfer_amount' => 10500,
                'transaction_no' => '1',
            ],
            [
                'pwdpinfos_id' => 1236,
                'cnic' => '5430333854028',
                'phone' => '03098950175',
                'account_no' => '9080194552800013',
                'transfer_amount' => 10500,
                'transaction_no' => '1',
            ],
            [
                'pwdpinfos_id' => 1237,
                'cnic' => '5430341843832',
                'phone' => '03098950106',
                'account_no' => '9080194545900014',
                'transfer_amount' => 10500,
                'transaction_no' => '1',
            ],
            // Add more dummy rows as needed...
        ];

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
                while (true) {
                    $minLengt = 6;
                    $maxLengt = 6;
                    $randomLengt = rand($minLengt, $maxLengt);
                    $stanInquiry = rand(pow(10, $randomLengt-1), pow(10, $randomLengt) - 1);
                    $stan_check = Hctopup::where('inquiry_stan', $stanInquiry)->exists();
                    if ($stan_check) {
                        continue;
                    } else {

                        Hctopup::create([
                            'pwdpinfos_id' => $pwdpinfos['pwdpinfos_id'],
                            'cnic'         => $pwdpinfos['cnic'],
                            'phone'        => $pwdpinfos['phone'],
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
                                "Value" => $pwdpinfos['phone'],
                                "MappingName" => "Mobile Number"
                            ],
                            [
                                "Key" => "CNIC",
                                "Value" =>$pwdpinfos['cnic'],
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
                if ($responseCode == '200') 
                {
          
                    // Process successful response
                    HcAccounts::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos['pwdpinfos_id']],
                        [
                            'apicheck' => '1',
                        ]
                    );
                    $in_resp = new HcbopinquiryResponses();
                    $in_resp->pwdpinfos_id                  = $pwdpinfos['pwdpinfos_id'];
                    $in_resp->cnic                          = $pwdpinfos['cnic'];
                    $in_resp->responseCode                  = $responseCode;
                    $in_resp->responseMessage               = $responseMessage;
                    $in_resp->retrieval_Reference_Number    = $retrieval_Reference_Number;
                    $in_resp->account_no                    = $InQuiryAccount;
                    $in_resp->save();
                    HcbopStats::updateOrCreate(
                        [
                            'pwdpinfos_id' => $pwdpinfos['pwdpinfos_id']
                        ],
                        [   
                            'cnic'      => $pwdpinfos['cnic'], 
                            'inquiry'   => 1
                        ]
                    );
                    $HcBopStats = HcbopStats::where('pwdpinfos_id', $pwdpinfos['pwdpinfos_id'])->first();
                    if ($pwdpinfos['transaction_no'] == $HcBopStats->topup) {
                    }
                    else {
                        if ($responseBodyInquiry['data']['account'] == $pwdpinfos['account_no']) 
                        {
                            // Topup Start
                            while (true) {
                                $minLengt = 16;
                                $maxLengt = 16;
                                $randomLengt = rand($minLengt, $maxLengt);
                                $stan = rand(pow(10, $randomLengt-1), pow(10, $randomLengt) - 1);
                                $stan_check = Hctopup::where('topup_stan', $stan)->exists();
                                if ($stan_check) {
                                    continue;
                                } else {
                                    Hctopup::create([
                                        'pwdpinfos_id' => $pwdpinfos['pwdpinfos_id'],
                                        'cnic'         => $pwdpinfos['cnic'],
                                        'phone'        => $pwdpinfos['phone'],
                                        'topup_stan'   => $stan,
                                    ]);
                                    break;
                                }
                            }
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
                                        "Value" => $pwdpinfos['phone'],
                                        "MappingName" => "Mobile Number"
                                    ],
                                    [
                                        "Key" => "CNIC",
                                        "Value" => $pwdpinfos['cnic'],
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
                                        "Value" => $pwdpinfos['account_no'],
                                        "MappingName" => "AccountNo"
                                    ],
                                    [
                                        "Key" => "Amount",
                                        "Value" => $pwdpinfos['transfer_amount'],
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
                            echo $responseTopUp->getBody(). "<br>";
                            // echo "Response Time: " .$END."<br>";

                            echo "TopUp Response Time diff: " . $responseTime . " seconds<br>";
                                            $userDataStatusCode = $responseTopUp->getStatusCode();
                                            
                                               echo "<br>";
                            usleep(500000); 

                            $responseCode1                  = $TopUpResponse->responseCode ?? null;
                            $responseMessage1               = $TopUpResponse->responseMessage ?? '';
                            $retrieval_Reference_Number1    = $TopUpResponse->retrieval_Reference_Number ?? '';
                            $trans_resp = new HcboptransResponses();
                            $trans_resp->pwdpinfos_id                  = $pwdpinfos['pwdpinfos_id'];
                            $trans_resp->cnic                          = $pwdpinfos['cnic'];
                            $trans_resp->responseCode                  = $responseCode1;
                            $trans_resp->responseMessage               = $responseMessage1;
                            $trans_resp->retrieval_Reference_Number    = $retrieval_Reference_Number1;
                            $trans_resp->save();  

                            if ($TopUpResponse->responseCode == '200') {
                                $HcbopStats = HcbopStats::updateOrCreate(
                                    ['pwdpinfos_id' => $pwdpinfos['pwdpinfos_id']],
                                    [
                                        'cnic'  => $pwdpinfos['cnic'],
                                        'topup' => 1
                                    ]
                                );
                            }
                        }

                    }

                    // End TopUp
                }
                // End InQuiry                    
                
            }
     echo 'done';
    }

}

