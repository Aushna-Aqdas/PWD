<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HcAccounts;
use Validator, Redirect, Response, File, DB, Auth;


class VerifierController extends Controller
{
    protected function dashboard(Request $request)
    {
        return view('Verifier.dashboard');
    }

    public function verifier_hc_accounts()
    {
        $hc_accounts = DB::table('hc_accounts')
            ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'bdistricts.name as district'
            )
            ->whereNotNull('account_no')
            ->get();


        return view('Verifier.verifier_hc_accounts_list',  [
            'hc_accounts' => $hc_accounts
        ]);
    }

    public function saveAccountDetails(Request $request)
    {
        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'required|nullable',
            'remarks' => 'nullable|string',
            'account_no' => 'required|string',
            'pwdpinfos_id' => 'required|integer',
            // 'selfie' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        $campofficer_id = auth()->user()->id;
        $user_tehsil = auth()->user()->tehsil;

        $camp_center = DB::table('hcbop_branches')
            ->where('Tehsil', $user_tehsil)
            ->value('Office_Address');
    
        // $selfiePath = null;
        // if ($request->hasFile('selfie')) {
        //     $selfie = $request->file('selfie');
        //     $selfieName = time() . '_' . $request->pwdpinfos_id . '_' . $selfie->getClientOriginalName();
        //     $selfiePath = $selfie->move(public_path('assets/hc/campofficer'), $selfieName);
        // }

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'campofficer_id' => $campofficer_id,
                'card_no' => $request->card_no,
                'bvs' => $request->bvs,
                'bvs_status' => $request->bvs_status,
                'remarks' => $request->remarks,
                'camp_date' => now(),
                // 'camp_photo' => $selfieName ?? null,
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
            'date' => now()->format('Y-m-d'),
            'datetime' => now()->format('Y-m-d H:i:s'),
            // 'camp_photo' => $selfieName ?? null,
            'app_data' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Details updated successfully!',
            'account_no' => $request->account_no
        ]);
    }

    public function saveAccountInfo(Request $request)
    {
        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'required|nullable',
            'remarks' => 'nullable|string',
            'account_no' => 'required|string',
            'pwdpinfos_id' => 'required|integer',
            // 'selfie' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        $campofficer_id = auth()->user()->id;
        $user_tehsil = auth()->user()->tehsil;

        $camp_center = DB::table('hcbop_branches')
            ->where('Tehsil', $user_tehsil)
            ->value('Office_Address');

        // $selfiePath = null;
        // if ($request->hasFile('selfie')) {
        //     $selfie = $request->file('selfie');
        //     $selfieName = time() . '_' . $request->pwdpinfos_id . '_' . $selfie->getClientOriginalName();
        //     $selfiePath = $selfie->move(public_path('assets/hc/campofficer'), $selfieName);
        // }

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
                // 'camp_photo' => $selfieName ?? null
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
            // 'camp_photo' => $selfieName ?? null,
            'app_data' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Details updated successfully!',
            'account_no' => $request->account_no
        ]);
    }
}
