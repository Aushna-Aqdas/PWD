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

class UatHCAccountController extends Controller
{
    

  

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

    $data = DB::table('uat_account_status_logs')->insertGetId([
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

    /** BOP expiry / dormancy webhook (UAT). */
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

        DB::table('uat_account_expiry_dormancy_logs')->insertGetId([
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
             $dataregform =DB::table('uat_hc_accounts')->updateOrCreate(['id' => $request->account_ID], [

             'account_no'=> $request->Accountnumber,
            'account_status'=> $request->Accountstatus,
            'adate'=>$request->openingdate,
            'segment_id'=>$request->Segmentid,
            'segment_name'=> $request->Segmentname,
            'cardstatus'=>$request->CardStatus,

'updated_at' => date('Y-m-d H:i:s')
             ]);
      $account = DB::select("SELECT hc_accounts.id as account_ID,hc_accounts.name as fullname,father_spouse_name as FHname,relationship as relation,gender as Gender,cnic as CNIC,dob as DOB, bdistricts.name as District , btehsils.name as Tehsil, address as Address, beneficiary_status as Accountowner, account_no as Accountnumber, account_status as Accountstatus,adate as openingdate,segment_id as Segmentid , segment_name as Segmentname,cnic_issuedate as issuedate , cardstatus as CardStatus from uat_hc_accounts left join bdistricts on bdistricts.id = district left join btehsils on tehsil = btehsils.id where hc_accounts.id = '$dataregform->id'") ;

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

    $accountid = DB::select("SELECT id from uat_hc_accounts where cnic = '$request->CNIC' or account_no = '$request->Accountnumber'")[0]->id;
  } catch(\Exception $ex) {
    // return response()->json([
      $accountid = NULL;
          //   'success'=>'Getting error',

          //   'status' => 400,
          //     'errors' => 'CNIC or Accountnumber is invalid',
          // ], 400);

}
        $checkAccTrans = DB::table('uat_account_transactions')->where('Accountnumber', $request->Accountnumber)->count();
        if ($checkAccTrans > 1) {
            $lastAccTrans   = DB::table('uat_account_transactions')->where('Accountnumber', $request->Accountnumber) ->orderBy('id', 'desc')  // Order by `id` or `created_at`
    ->first(); 
            if ($request->TransactionType == 'credit') {
                $newRemainingBalance = $lastAccTrans->remainingamount + $request->Transferamount;
            } else if ($request->TransactionType == 'debit') {
                $newRemainingBalance = $lastAccTrans->remainingamount - $request->Transferamount;
            }else{
            	
            	  $newRemainingBalance = $lastAccTrans->remainingamount ;
            }
            $dataregform    = DB::table('uat_account_transactions')->insert( [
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
            $dataregform = DB::table('uat_account_transactions')->insert( [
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
        
        


      $account = DB::select("SELECT Accountnumber,Referenceno, transactiontype as TransactionType ,description as Description, transferamount as Transferamount, remainingamount as  RemaingBalance,adate as Transactiondate  from uat_account_transactions  where hc_account_id= '$accountid'") ;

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
     DB::table('uat_updatedphonenos')->insert([
    'cnic'              => $request->input('National_Identity_Card'),
    'account_number'    => $request->input('Account_Number'),
    'prev_phone_number' => $request->input('Phone_Number'),
    'updated_phoneno'   => $request->input('Updated_Phoneno'),
    'description'       => $request->input('Description'),
    'refnumber'         => $request->input('Reference_Number'),
    'branchcode'        => $request->input('Branch_Code'),
    'datetime'          => $request->input('Date_with_Time'),
    'created_at'        => now(),
    'updated_at'        => now(),
]);

return response()->json([
    'status'  => true,
    'message' => 'Phone numbers updated and saved successfully',
    'data'    => [
        'National_Identity_Card' => $request->input('National_Identity_Card'),
        'Account_Number'         => $request->input('Account_Number'),
        'Phone_Number'           => $request->input('Phone_Number'),
        'Updated_Phoneno'        => $request->input('Updated_Phoneno'),
        'Description'            => $request->input('Description'),
        'Reference_Number'       => $request->input('Reference_Number'),
        'Branch_Code'            => $request->input('Branch_Code'),
        'Date_with_Time'         => $request->input('Date_with_Time'),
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
   
    

}

