<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use App\Models\Funds;
use App\Models\FundTransactions;
use App\Models\HcAccounts;
use Illuminate\Http\Request;
use DB, Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

class FundController extends Controller
{
    protected function fund(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
            $hcfundlist  = DB::table('funds')->orderBy('id', 'desc')->get();
            foreach ($hcfundlist as $dat) {
                if (auth()->user()->id == $dat->user_id) {
                    $dat->user_id = auth()->user()->name;
                }
            }
            return view('Himmatcard.Director.fund', compact('hcfundlist'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
    protected function addfund(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
            $checkfund                      = DB::table('funds')->count();
            if ($checkfund == 0) {
                $addfund                        = new Funds();
                $addfund->user_id               = auth()->user()->id;
                $addfund->approved_amount       = $request->approved_amount;
                $addfund->total_amount       = $request->approved_amount;
                $addfund->remaining_amount      = $request->approved_amount;
                $addfund->balance_amount        = $request->approved_amount;
                $addfund->distributed_amount    = 0;
                $addfund->adate                 = $request->adate;
                $addfund->save();
            } else {
                $lastFund                       = Funds::orderBy('id', 'desc')->first();
                $balance_amount                 = $lastFund->balance_amount;
                $total_amount                   = $lastFund->total_amount;
                $approved_amount                = $request->approved_amount;
                $new_remaining_amount           = $balance_amount + $approved_amount;
                $new_total_amount               = $total_amount + $approved_amount;
                $addfund                        = new Funds();
                $addfund->user_id               = auth()->user()->id;
                $addfund->approved_amount       = $request->approved_amount;
                $addfund->total_amount          = $new_total_amount;
                $addfund->remaining_amount      = $new_remaining_amount;
                $addfund->balance_amount        = $new_remaining_amount;
                $addfund->distributed_amount    = 0;
                $addfund->adate                 = $request->adate;
                $addfund->save();
            }
            return redirect()->back()->with('status', 'HIMMAT CARD FUND`s is added successfully...!');
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
    protected function assignverifier()
    {
        if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
            $data = DB::select("SELECT pwdpinfos.id,himmatcards.id as hid,pwdpinfos.gender,paddress,aboard,adistrict,firstname,lastname,pwdpinfos.cnic,regnum,himmatcards.pmt_score, pwdpinfos.phone,  btehsils.name as tehsil_name,  bdistricts.name as district_name
            from himmatcards 
            inner join hc_verifier on hc_verifier.himmat_id = himmatcards.id
            inner join hc_accounts on hc_accounts.pwdpinfos_id = himmatcards.pwdpinfos_id
            left join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id 
            left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id 
            left join btehsils on btehsils.id = hc_accounts.tehsil  
            left join bdistricts on bdistricts.id = hc_accounts.district  
                where himmatcards.verified = 'approved' 
                and himmatcards.soft_del is null
                and assessmentreports.regdep like 'D%' 
                and assessmentreports.fittowork = 'No' 
                and pwdpinfos.id not in (select pwdpinfos_id from fund_transactions)
            ORDER BY himmatcards.pmt_score");
            $fund = Funds::orderBy('id', 'desc')->first();
            return view('Himmatcard.Director.assignverifiers', compact('data', 'fund'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
    protected function directorApprovedFundPwds(Request $req)
    {

        if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
            $req->validate([
                'approved_amount' => 'required',
                'batchno' => 'required',
                'selectedUsers' => 'required',
                'selectedPWDs' => 'required',
            ]);
            $applicants     = json_decode($req->selectedUsers);
            $selectedPWDs   = json_decode($req->selectedPWDs);
            $c              = $req->selectedUsers;
            $string         = trim($c, "[]");
            $array          = explode(",", $string);
            $count          = count($array);
            $currentDate    = Carbon::now();
            $date           =  $currentDate->toDateString();
            $old_fund1      = Funds::latest()->first();
            $total_allocate = $count * $req->approved_amount;
            $batchno        = $req->batchno;
            if ($total_allocate > $old_fund1->remaining_amount) {
                return redirect()->back()->with('danger', 'We do not have this much Fund as allocated to selected PWD`s. The total remaining Fund is ' . $old_fund1->remaining_amount . ' and you`re allocation this much fund to selected PWD`s (' . $count . ') is ' . $total_allocate . '.');
            }
            foreach ($applicants as $index => $user) {
                $pwdpinfos_id                               = $selectedPWDs[$index];
                $hc_accounts_count                    = HcAccounts::where('pwdpinfos_id', $pwdpinfos_id)->count();
                if ($hc_accounts_count == 0) {
                } else {
                    $update_fund                      = Funds::latest()->first();
                    $old_fund                         = Funds::latest()->first();
                    $update_fund->balance_amount            = $old_fund->balance_amount - $req->approved_amount;
                    $update_fund->distributed_amount        = $old_fund->distributed_amount + $req->approved_amount;
                    $update_fund->update();
                    $fundTransferPwd                  = new FundTransactions();
                    $fundTransferPwd->pwdpinfos_id          = $pwdpinfos_id;
                    $hc_accounts                      = HcAccounts::where('pwdpinfos_id', $pwdpinfos_id)->first();
                    $fundTransferPwd->hc_acc_id             = $hc_accounts->id;
                    $fundTransferPwd->transfer_amount       = $req->approved_amount;
                    $countFundAvail                   = FundTransactions::where('pwdpinfos_id', $pwdpinfos_id)->count();
                    if ($countFundAvail > 0) {
                        $fundTransferPwd->transaction_no    = 0 + 1;
                    } else {
                        $fundTransferPwd->transaction_no    = $countFundAvail + 1;
                    }
                    $fundTransferPwd->adate                 = $date;
                    $fundTransferPwd->save();

                    $hc_batch                         = HcAccounts::where('pwdpinfos_id', $pwdpinfos_id)->first();
                    $hc_batch->batch_no                 = 'Batch-' . $batchno;
                    $hc_batch->directorverification     = '1';
                    do {
                        $length = rand(9, 14);
                    
                        
                        $min = pow(10, $length - 1);
                        $max = pow(10, $length) - 1;
                    
                       
                        $retrivalRef = mt_rand($min, $max);
                    
                        
                        $hc_retrival = HcAccounts::where('retrieval_ref_no', $retrivalRef)->first();
                        
                    } while ($hc_retrival); 

                    $hc_batch->retrieval_ref_no = $retrivalRef;

                    $hc_batch->save();
                   
                }
            }
            return redirect()->back()->with("message", "Fund Approved to selected PWD`s...!");
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
}
