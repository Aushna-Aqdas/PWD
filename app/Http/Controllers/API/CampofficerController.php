<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\HcAccounts;
use App\Models\HcbopBvsissue;
use Illuminate\Http\Request;
use DB;

class CampofficerController extends Controller
{
    public function campofficer_hc_bvs_accounts(Request $request, $tehsil)
    {


        $hc_accounts    = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->leftjoin('himmatcards', 'pwdpinfos.id', '=', 'himmatcards.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->whereNull('hcbop_registrations.block_bop')
            ->whereNull('hcbop_registrations.update_bop')
            ->whereNull('hc_accounts.card_no')
            ->where(function ($query) {
                $query->whereNull('himmatcards.sed')
                    ->orWhere('himmatcards.sed', '1');
            })
            ->whereNotNull('account_no')
            // ->whereIn('hc_accounts.tehsil', $cleanedTehsilIds) // Use cleaned tehsil IDs
            ->where('hc_accounts.district', $tehsil)
            // ->where('date', '>=','2024-10-08')
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();


        return response()->json([
            'message' => 'Camp officers data',
            'hc_accounts' => $hc_accounts,
            'status' => 200
        ], 200);
    }
    public function campofficer_hc_bvs_accounts_submitted(Request $request, $id)
    {
        $user_id = $id;
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->leftjoin('himmatcards', 'pwdpinfos.id', '=', 'himmatcards.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.camp_date',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date'
            )
            ->whereNULL('hcbop_registrations.soft_del')
            ->whereNULL('hcbop_registrations.block_bop')
            ->whereNULL('hcbop_registrations.update_bop')
            ->where('hc_accounts.bvs_status', '4')
            ->where('hc_accounts.bvs', 'yes')
            ->whereNotNull('account_no')
            ->where('hc_accounts.campofficer_id', $user_id)
            ->where(function ($query) {
                $query->whereNull('himmatcards.sed')
                    ->orWhere('himmatcards.sed', '1');
            })
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->orderBy('hc_accounts.camp_date', 'desc')
            ->get();


        return response()->json([
            'message' => 'Camp officers submitted data',
            'hc_accounts' => $hc_accounts,
            'status' => 200
        ], 200);
    }
    public function campofficer_hc_bvs_accounts_issues(Request $request, $id)
    {
        $user_id = $id;
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('users', 'users.id', '=', 'pwdpinfos.user_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->leftjoin('himmatcards', 'pwdpinfos.id', '=', 'himmatcards.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'hc_accounts.camp_photo as camp_photo',
                'hc_accounts.card_no as card_no',
                'hc_accounts.bvs as bvs',
                'hc_accounts.camp_date as camp_date',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'pwdpinfos.regdate as regdate',
                'users.id as user_id',
                'HC_sms.date as sms_date'
            )
            ->whereNULL('hcbop_registrations.soft_del')
            ->whereNULL('hcbop_registrations.block_bop')
            ->whereNULL('hcbop_registrations.update_bop')
            ->whereNotNull('hc_accounts.card_no')
            ->where(function ($query) {
                $query->whereNull('himmatcards.sed')
                    ->orWhere('himmatcards.sed', '1');
            })
            ->where(function ($query) {
                // Combine both 'where' and 'orWhere' conditions inside this function
                $query->where(function ($subQuery) {
                    $subQuery->where('hc_accounts.bvs_status', '!=', '4')
                        ->whereNotNull('hc_accounts.bvs_status');
                })
                ->orWhere(function ($subQuery) {
                    $subQuery->where('hc_accounts.bvs_status', '4')
                        ->where('hc_accounts.bvs', 'no');
                });
            })
            ->whereNotNull('account_no')
            ->where('hc_accounts.campofficer_id', $user_id)
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->orderBy('hc_accounts.camp_date', 'desc')
            ->get();

        return response()->json([
            'message' => 'BVS Issues',
            'hc_accounts' => $hc_accounts,
            'status' => 200
        ], 200);
    }
    public function getHCIssues(Request $request)
    {
        $HCIssues = HcbopBvsissue::get();
        return response()->json(
            [
                'HCIssues' => $HCIssues,
                'status' => 200
            ],
            200
        );
    }
    public function saveAccountDetails(Request $request, $id, $tehsil_id)
    {

        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'nullable|string',
            'remarks' => 'nullable|string',
            'account_no' => 'required|string',
            'pwdpinfos_id' => 'required|integer'
        ]);

        $campofficer_id = $id;
        $user_tehsil = $tehsil_id;

        $camp_center = DB::table('hcbop_branches')
            ->where('Tehsil', $user_tehsil)
            ->value('Office_Address');

        $camp_photo = null;
        if ($request->camp_photo) {

            $image = $request->camp_photo;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $data['camp_photo'] = time() . '_' . $request['pwdpinfos_id'] . '.png';
            $filePath = public_path('assets/hc/campofficer/' . $data['camp_photo']);
            file_put_contents($filePath, base64_decode($image));
            $camp_photo = $data['camp_photo'];
        }

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'campofficer_id' => $campofficer_id,
                'card_no' => $request->card_no,
                'bvs' => $request->bvs,
                'bvs_status' => $request->bvs_status,
                'remarks' => $request->remarks,
                'camp_photo' => $camp_photo,
                'camp_date' => now(),
                'updated_at' => now(),
            ]);


        DB::table('hc_bvsrequests')->insert([
            'campofficer_id' => $campofficer_id,
            'card_no' => $request->card_no,
            'bvs' => $request->bvs,
            'bvs_status' => $request->bvs_status,
            'remarks' => $request->remarks,
            'account_no' => $request->account_no,
            'pwdpinfos_id' => $request->pwdpinfos_id,
            'camp_center' => $camp_center,
            'camp_photo' => $camp_photo,
            'app_data' => 1,
            'date' => now()->format('Y-m-d'),
            'datetime' => now()->format('Y-m-d H:i:s'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Details updated successfully!',
            'status' => 200,
            'account_no' => $request->account_no
        ]);
    }

    public function saveAccountInfo(Request $request, $id, $tehsil_id)
    {
        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'required|nullable',
            'remarks' => 'nullable|string',
            'account_no' => 'required|string',
            'pwdpinfos_id' => 'required|integer',
            // 'selfie' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $campofficer_id = $id;
        $user_tehsil = $tehsil_id;

        $camp_center = DB::table('hcbop_branches')
            ->where('Tehsil', $user_tehsil)
            ->value('Office_Address');

        $exists = DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->whereNotNull('camp_photo')
            ->exists();

        $camp_photo = null;


        if ($exists) {
            $record = DB::table('hc_accounts')
                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                ->whereNotNull('camp_photo')
                ->first();

            if ($record) {
                $camp_photo = $record->camp_photo;
            }
        } else {
            if ($request->camp_photo) {
                $image = str_replace('data:image/png;base64,', '', $request->camp_photo);
                $image = str_replace(' ', '+', $image);
                $data['camp_photo'] = time() . '_' . $request['pwdpinfos_id'] . '.png';
                $filePath = public_path('assets/hc/campofficer/' . $data['camp_photo']);

                try {
                    file_put_contents($filePath, base64_decode($image));
                    $camp_photo = $data['camp_photo'];
                } catch (\Exception $e) {
                    return response()->json([
                        'error' => 'Failed to save image. Please check file permissions.',
                        'status' => 500,
                    ], 500);
                }
            } 
        }

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'campofficer_id' => $campofficer_id,
                'card_no' => $request->card_no,
                'bvs' => $request->bvs,
                'bvs_status' => $request->bvs_status,
                'remarks' => $request->remarks,
                'camp_date' => now(),
                'updated_at' => now(),
                'camp_photo' => $camp_photo
            ]);


        DB::table('hc_bvsrequests')->insert([
            'campofficer_id' => $campofficer_id,
            'card_no' => $request->card_no,
            'bvs' => $request->bvs,
            'bvs_status' => $request->bvs_status,
            'remarks' => $request->remarks,
            'account_no' => $request->account_no,
            'pwdpinfos_id' => $request->pwdpinfos_id,
            'camp_center' => $camp_center,
            'date' => now()->format('Y-m-d'),
            'datetime' => now()->format('Y-m-d H:i:s'),
            'camp_photo' => $camp_photo,
            'app_data' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Details updated successfully!',
            'account_no' => $request->account_no,
            'status' => 200
        ], 200);
    }
    public function updateBVSForDied(Request $request)
    {
        $request->validate([
            'pwdpinfos_id' => 'required',
            'beneficiary_status' => 'required|string',
            'updated_bvs_status' => 'required|integer|in:9,10',
            'campofficer_id' => 'required',
        ]);
       
        if($request -> beneficiary_status == 'guardian'){
            $hc_accounts = DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->first();
            if($hc_accounts -> cnic == $request -> cnic || $hc_accounts -> phone == $request -> phone){
                return response()->json([
                    'message' => 'Beneficiary is already registered with this CNIC or Phone Number.',
                    'status' => true
                ], 200);
            } 
            $data = [
                'name' => $request->name,
                'relationship' => $request->relationship,
                'father_spouse_name' => $request->father_spouse_name,
                'cnic' => $request->cnic,
                'phone' => $request->phone,
                'dob' => $request->dob,
                'cnic_issuedate' => $request->cnic_issuedate,
                'gender' => $request->gender,
                'address' => $request->address,
                'district' => $request->district,
                'tehsil' => $request->tehsil,
                'registrations_id' => $hc_accounts->registrations_id,
                'account_no' => $hc_accounts->account_no,
                'batch_no' => $hc_accounts->batch_no,
                'trans_send' => $hc_accounts->trans_send,
                'campofficer_id' => $request->campofficer_id,
                'source' => 'app',
                'updated_at' => now(),
            ];
             DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'updated_bvs_status' => $request -> updated_bvs_status,
                'updated_at' => now(),
            ]);
            $existing = DB::table('hc_guardian_updates')
                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                ->first();

            if ($existing) {
                DB::table('hc_guardian_updates')
                    ->where('pwdpinfos_id', $request->pwdpinfos_id)
                    ->update($data);
            } else {
                $data['pwdpinfos_id'] = $request->pwdpinfos_id;
                $data['created_at'] = now();

                DB::table('hc_guardian_updates')->insert($data);
            }
             $HCAccounts = null;
             $HcCount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
            if ($HcCount == 0) {
                $HCAccounts = new HcAccounts();
                $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                $HCAccounts->beneficiary_status = 'guardian';
                $HCAccounts->directorverification = '0';
                $HCAccounts->dob = $request->dob;
                $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                $HCAccounts->father_spouse_name = $request->father_spouse_name;
                $HCAccounts->relationship = $request->relation;
                $HCAccounts->gender = $request->gender;
                $HCAccounts->phone = $request->phoneno;
                $HCAccounts->cnic = $request->cnic;
                $HCAccounts->address = $request->address;
                $HCAccounts->district = $request->district;
                $HCAccounts->tehsil = $request->tehsil;
                $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
                $HCAccounts->directorverification = '0';
                $currentTimestamp = date("Y-m-d H:i:s");
                $HCAccounts->created_at = $currentTimestamp;
                $HCAccounts->updated_at = $currentTimestamp;
                $HCAccounts->save();
            } else {
                $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
                $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                $HCAccounts->beneficiary_status = 'guardian';
                $HCAccounts->directorverification = '0';
                $HCAccounts->dob = $request->dob;
                $HCAccounts->phone = $request->phoneno;
                $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                $HCAccounts->father_spouse_name = $request->father_spouse_name;
                $HCAccounts->relationship = $request->relation;
                $HCAccounts->gender = $request->gender;
                $HCAccounts->cnic = $request->cnic;
                $HCAccounts->address = $request->address;
                $HCAccounts->district = $request->district;
                $HCAccounts->tehsil = $request->tehsil;
                $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
                $HCAccounts->directorverification = '0';
                $currentTimestamp = date("Y-m-d H:i:s");
                $HCAccounts->created_at = $currentTimestamp;
                $HCAccounts->updated_at = $currentTimestamp;
                $HCAccounts->save();
            }

        }
        else{
             DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'updated_bvs_status' => $request -> updated_bvs_status,
                'updated_at' => now(),
            ]);
        }
        return response()->json([
            'message' => 'BVS status updated successfully!',
            'status' => true
        ], 200);
    }
    public function campofficer_hc_bvs_accounts_died(Request $request, $id)
    {
        $user_id = $id;
        $hc_accounts = DB::table('hc_accounts')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                    DB::raw("
                CASE 
                    WHEN hc_accounts.updated_bvs_status = 10 THEN CONCAT_WS(' ', guardians.firstname, guardians.lastname)
                    WHEN hc_accounts.updated_bvs_status = 9 THEN CONCAT_WS(' ', pwdpinfos.firstname, pwdpinfos.lastname)
                    ELSE NULL
                END as name
            "),

            DB::raw("
                CASE 
                    WHEN hc_accounts.updated_bvs_status = 10 THEN guardians.relation
                    WHEN hc_accounts.updated_bvs_status = 9 THEN pwdpinfos.relationship
                    ELSE NULL
                END as relationship
            "),

            DB::raw("
                CASE 
                    WHEN hc_accounts.updated_bvs_status = 10 THEN guardians.father_spouse_name
                    WHEN hc_accounts.updated_bvs_status = 9 THEN pwdpinfos.father_spouse_name  
                    ELSE NULL
                END as father_spouse_name
            "),
            DB::raw("
                CASE 
                    WHEN hc_accounts.updated_bvs_status = 10 THEN guardians.cnic
                    WHEN hc_accounts.updated_bvs_status = 9 THEN pwdpinfos.cnic
                    ELSE NULL
                END as cnic
            "),
                'hc_accounts.account_no',
                'hc_accounts.camp_date',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic'
            )
            ->where('hc_accounts.bvs_status', '4')
            ->whereIn('hc_accounts.updated_bvs_status', [9,10])
            ->where('hc_accounts.bvs', 'yes')
            ->whereNotNull('account_no')
            ->where('hc_accounts.campofficer_id', $user_id)
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->orderBy('hc_accounts.camp_date', 'desc')
            ->get();


        return response()->json([
            'message' => 'Camp officers submitted data',
            'hc_accounts' => $hc_accounts,
            'status' => 200
        ], 200);
    }
}
