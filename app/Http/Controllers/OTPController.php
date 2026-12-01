<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use DB;

class OTPController extends Controller
{
    public function otp(Request $request){
        $listOtp = DB::select("SELECT id, name, cnic, appdata,otp,otpVerified,phoneno,created_at,updated_at FROM pwd.users where otp!='' and date(created_at)=CURRENT_DATE;");
        $arrayOtp = [];
        foreach($listOtp as $otpVerify){
            $data= [];
            if($otpVerify->otpVerified !=1){
                $data['id'] = $otpVerify->id;
                $data['name'] = $otpVerify->name;
                $data['cnic'] = $otpVerify->cnic;
                $data['appdata'] = $otpVerify->appdata;
                $data['otp'] = $otpVerify->otp;
                $data['otpVerified'] = $otpVerify->otpVerified;
                $data['phoneno'] = $otpVerify->phoneno;
                $data['created_at'] = $otpVerify->created_at;
                $data['updated_at'] = $otpVerify->updated_at;
            }
            array_push($arrayOtp, $data);
        }
        return view('otp', compact('arrayOtp'));
    }
    public function openotp(Request $request)
    {
        $search = $request->q;
        $query = User::select(
            'users.id',
            'users.name',
            'users.cnic',
            'users.appdata',
            'users.otp',
            'users.otpVerified',
            DB::raw("COALESCE(guardians.phoneno, users.phoneno) as phoneno"),
            'users.created_at',
            'users.updated_at',
            DB::raw("COALESCE(guardians.guardian_otp, 'N/A') as guardian_otp")
        )
        ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
        ->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->where(function ($query) {
            $query->where(function ($q) {
                $q->whereNotNull('users.otp')
                ->where('users.otp', '!=', '');
            })
            ->orWhere(function ($q) {
                $q->whereNotNull('guardians.guardian_otp')
                ->where('guardians.guardian_otp', '!=', '');
            });
        })

        ->paginate(10)
        ->appends(request()->query());

        return view('openotp', compact('query'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function otpsearch(Request $request)
    {
        $search = $request->q;

        $query = User::select(
                'users.id',
                'users.name',
                'users.cnic',
                'users.appdata',
                'users.otp',
                'users.otpVerified',
                DB::raw("COALESCE(guardians.phoneno, users.phoneno) as phoneno"),
                'users.created_at',
                'users.updated_at',
                DB::raw("COALESCE(guardians.guardian_otp, 'N/A') as guardian_otp")
            )
            ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereNotNull('users.otp')
                    ->where('users.otp', '!=', '');
                })
                ->orWhere(function ($q) {
                    $q->whereNotNull('guardians.guardian_otp')
                    ->where('guardians.guardian_otp', '!=', '');
                });
            })

            ->where(function ($query) use ($search) {
                $query->where('users.name', 'LIKE', "%{$search}%")
                    ->orWhere('users.cnic', 'LIKE', "%{$search}%")
                    ->orWhere('users.phoneno', 'LIKE', "%{$search}%")
                    ->orWhere('guardians.phoneno', 'LIKE', "%{$search}%");
            })

            ->paginate(10)
            ->appends(request()->query());
            //return response()->json($query);
        return view('openotp', compact('query'))
                ->with('i', ($request->input('page', 1) - 1) * 10);
    }

}
