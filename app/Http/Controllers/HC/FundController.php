<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use App\Models\Funds;
use App\Models\FundTransactions;
use App\Models\HcAccounts;
use App\Models\Pwdpinfo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);
            $data = DB::select("SELECT hcbop_registrations.id as hcbop_rid, pwdpinfos.id,himmatcards.id as hid,pwdpinfos.gender,paddress,aboard,adistrict,firstname,lastname,pwdpinfos.cnic,regnum,himmatcards.pmt_score, pwdpinfos.phone,  btehsils.name as tehsil_name,  bdistricts.name as district_name, hc_verifier.beneficiary_info
            from hcbop_registrations
            inner join himmatcards on himmatcards.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
            inner join hc_verifier on hc_verifier.himmat_id = himmatcards.id
            inner join hc_accounts on hc_accounts.pwdpinfos_id = himmatcards.pwdpinfos_id
            left join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id 
            left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id 
            left join btehsils on btehsils.id = hc_accounts.tehsil  
            left join bdistricts on bdistricts.id = hc_accounts.district  
                where 
                 himmatcards.verified = 'approved' 
                and hcbop_registrations.soft_del is null
                -- and assessmentreports.regdep like 'D%' 
                -- and assessmentreports.fittowork = 'No' 
                 --  and himmatcards.pmt_score  <= '45'
                and sed='2'
				 -- and (hcbop_registrations.pwdpinfos_id in ('289993','289995'))
                and pwdpinfos.id not in (select pwdpinfos_id from fund_transactions)
  --                and pwdpinfos.cnic in (Select cnic from pwdconcessioncnic)
  -- and pwdpinfos.cnic not in (Select cnic from pwdconcessions where servicename in ('Ham Qadam','Zakat','Job','kafalat programe'))
            ORDER BY himmatcards.pmt_score");
            $fund = Funds::orderBy('id', 'desc')->first();
            $data2 = DB::select("SELECT 
                count(CASE WHEN pwdpinfos.id not in (select pwdpinfos_id from fund_transactions) THEN himmatcards.pwdpinfos_id END) pending_pwd, 
                count(CASE WHEN pwdpinfos.id  in (select pwdpinfos_id from fund_transactions) THEN himmatcards.pwdpinfos_id END) selected_pwd, 
                count(hc_verifier.pwdpinfos_id) total_pwd
            from himmatcards
            inner join hc_verifier on hc_verifier.himmat_id = himmatcards.id
            left join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id 
            left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id  
                where assessmentreports.regdep like 'D%' 
                and assessmentreports.fittowork = 'No' 
            ");
            return view('Himmatcard.Director.assignverifiers', compact('data', 'data2', 'fund'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
    
    protected function directorApprovedFundPwds(Request $req)
    {
        set_time_limit(360);
        if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
            $req->validate([
                'approved_amount' => 'required',
                'batchno' => 'required',
                'selectedUsers' => 'required',
                'selectedPWDs' => 'required',
            ]);
            $applicants     = json_decode($req->selectedUsers);
            $selectedPWDs   = json_decode($req->selectedPWDs);
            // dd($applicants, $selectedPWDs);
            $c              = $req->selectedUsers;
            $string         = trim($c, "[]");
            $array          = explode(",", $string);
            $count          = count($array);
            $currentDate    = Carbon::now();
            $date           =  $currentDate->toDateString();
            $old_fund1      = Funds::latest()->first();
            $total_allocate = $count * $req->approved_amount;
            $batchno        = $req->batchno;
           
            // if ($total_allocate > $old_fund1->remaining_amount) {
            //     return redirect()->back()->with('danger', 'We do not have this much Fund as allocated to selected PWD`s. The total remaining Fund is ' . $old_fund1->remaining_amount . ' and you`re allocation this much fund to selected PWD`s (' . $count . ') is ' . $total_allocate . '.');
            // }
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
                    // $fundTransferPwd->adate                 = '2024-09-04';
                    $fundTransferPwd->save();
                    $hc_batch                         = HcAccounts::where('pwdpinfos_id', $pwdpinfos_id)->first();
                    $hc_batch->batch_no                 = 'Batch-' . $batchno;
                    $hc_batch->directorverification     = '1';
                    $hc_batch->save();
                }
                if (($index + 1) % 100 == 0) {
                    sleep(1); // Pause execution for 1 second
                }
            }
            return redirect()->back()->with("message", "Fund Approved to selected PWD`s...!");
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
    // protected function pwdtopup()
    // {
    //     if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
    //         ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
    //         set_time_limit(3600);
    //         $data = DB::select("SELECT hcbop_registrations.id as hcbop_rid, pwdpinfos.id,himmatcards.id as hid,hc_accounts.account_no, fund_transactions.transfer_amount, fund_transactions.transaction_no, hc_accounts.batch_no, pwdpinfos.gender,paddress,aboard,adistrict,firstname,lastname,pwdpinfos.cnic,himmatcards.pmt_score, pwdpinfos.phone, hc_verifier.beneficiary_info
    //         from hcbop_registrations
    //         inner join hcbop_topups on hcbop_registrations.id = hcbop_topups.registrations_id
    //         inner join himmatcards on himmatcards.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
    //         inner join hc_verifier on hc_verifier.himmat_id = himmatcards.id
    //         inner join hc_accounts on hc_accounts.pwdpinfos_id = himmatcards.pwdpinfos_id
    //         inner join fund_transactions on fund_transactions.pwdpinfos_id = himmatcards.pwdpinfos_id
    //         left join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id 
    //         left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id 
    //         left join btehsils on btehsils.id = hc_accounts.tehsil  
    //         left join bdistricts on bdistricts.id = hc_accounts.district  
    //             where himmatcards.verified = 'approved' 
    //             and assessmentreports.regdep like 'D%' 
    //             and assessmentreports.fittowork = 'No'
    //             and hc_accounts.account_no is not null 
    //             and hcbop_registrations.soft_del IS NULL
    //             and hcbop_topups.soft_del IS NULL
	// 			and hcbop_topups.director_verification IS NULL
    //         ORDER BY himmatcards.pmt_score");
    //         $fund = Funds::orderBy('id', 'desc')->first();
    //         $data2 = DB::select("SELECT 
    //             count(CASE WHEN hcbop_topups.soft_del IS NULL 
    //                             AND hcbop_topups.director_verification IS NULL THEN himmatcards.pwdpinfos_id END) pending_pwd, 
    //             count(CASE WHEN hcbop_topups.soft_del IS NULL 
    //                             AND hcbop_topups.director_verification IS NOT NULL
    //                         THEN himmatcards.pwdpinfos_id END) selected_pwd, 
    //             count(CASE WHEN hcbop_topups.soft_del IS NULL THEN hcbop_topups.pwdpinfos_id END ) total_pwd
    //          from hcbop_registrations
    //         inner join hcbop_topups on hcbop_registrations.id = hcbop_topups.registrations_id
    //         inner join himmatcards on himmatcards.pwdpinfos_id = hcbop_registrations.pwdpinfos_id
    //         inner join hc_verifier on hc_verifier.himmat_id = himmatcards.id
    //         inner join hc_accounts on hc_accounts.pwdpinfos_id = himmatcards.pwdpinfos_id
    //         inner join fund_transactions on fund_transactions.pwdpinfos_id = himmatcards.pwdpinfos_id
    //         left join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id 
    //         left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id 
    //         left join btehsils on btehsils.id = hc_accounts.tehsil  
    //         left join bdistricts on bdistricts.id = hc_accounts.district  
    //             where himmatcards.verified = 'approved' 
    //             and assessmentreports.regdep like 'D%' 
    //             and assessmentreports.fittowork = 'No'
    //             and hc_accounts.account_no is not null 
    //             and hcbop_registrations.soft_del IS NULL
    //         ORDER BY himmatcards.pmt_score
    //         ");
    //         return view('Himmatcard.Director.pwdtopuplist', compact('data', 'data2', 'fund'));
    //     } else {
    //         abort(403, 'Unauthorized action.');
    //     }
    // }
    protected function pwdtopup() {
        return view('Himmatcard.Director.pwdtopuplist');
    }
    protected function directorApprovedTopUpPwds(Request $request)
    {
        dd($request->all());
    }
    public function getHcbopRegistrations(Request $request)
    {
        $columns = [
        'pwdpinfos.id',
        'pwdpinfos.firstname', 
        'pwdpinfos.lastname', 
        'pwdpinfos.cnic', 
        'pwdpinfos.phone',
        'hc_accounts.account_no'
        ];

        $Ordercolumns  = [
            'pwdpinfos.firstname', 
            'pwdpinfos.lastname', 
            'pwdpinfos.cnic', 
            'pwdpinfos.phone',
            'hc_accounts.account_no'
            ];
        $id = Auth::user()->district;
        // Build the query with joins
        $query = DB::table('hcbop_registrations')
        ->join('hcbop_topups', 'hcbop_registrations.id', '=', 'hcbop_topups.registrations_id')
        ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
        ->join('hc_verifier', 'hc_verifier.himmat_id', '=', 'himmatcards.id')
        ->join('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
        ->join('fund_transactions', 'fund_transactions.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
        ->leftJoin('pwdpinfos', 'himmatcards.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
        ->leftJoin('btehsils', 'btehsils.id', '=', 'hc_accounts.tehsil')
        ->leftJoin('bdistricts', 'bdistricts.id', '=', 'hc_accounts.district')
        ->select($columns)
        ->where('himmatcards.verified', '=', 'approved')
        ->where('assessmentreports.regdep', 'like', 'D%')
        ->where('assessmentreports.fittowork', '=', 'No')
        ->whereNotNull('hc_accounts.account_no')
        ->whereNull('hcbop_registrations.soft_del')
        ->whereNull('hcbop_topups.soft_del')
        ->whereNull('hcbop_topups.director_verification');


        // Apply column-specific search if provided
        $searchInputs = $request->input('columns');
        foreach ($searchInputs as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                switch ($index) {
                    case 1: // First Name
                        $query->where('pwdpinfos.firstname', 'like', "%{$searchValue}%");
                        break;
                    case 2: // Last Name
                        $query->where('pwdpinfos.lastname', 'like', "%{$searchValue}%");
                        break;
                    case 3: // CNIC
                        $query->where('pwdpinfos.cnic', 'like', "%{$searchValue}%");
                        break;
                    case 4: // Phone
                        $query->where('users.phoneno', 'like', "%{$searchValue}%");
                        break;
                }
            }
        }

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('pwdpinfos.firstname', 'like', "%{$search}%")
                  ->orWhere('pwdpinfos.lastname', 'like', "%{$search}%")
                  ->orWhere('pwdpinfos.cnic', 'like', "%{$search}%")
                  ->orWhere('users.phoneno', 'like', "%{$search}%");
            });
        }

        // Count the total number of filtered results
        $totalFiltered = $query->count();

        // Apply sorting
        $orderColumnIndex = $request->input('order.0.column', 0); // Default to the first column if not set
        $orderDirection = $request->input('order.0.dir', 'asc'); // Default to ascending if not set

        // Ensure the column index is within bounds and correct column is used for sorting
        if (isset($Ordercolumns[$orderColumnIndex])) {
            $query->orderBy($Ordercolumns[$orderColumnIndex], $orderDirection);
        }

        // Apply pagination
        $users = $query->skip($request->input('start', 0))->take($request->input('length', 10))->get();

        // Return the data in JSON format
        return response()->json([
            'draw' => $request->input('draw'),
            'recordsTotal' => User::count(), // Total records without filtering
            'recordsFiltered' => $totalFiltered, // Total records after filtering
            'data' => $users
        ]);
    }
    public function verifier_hc_accounts()
    {
    
      $hc_accounts = DB::table('hcbop_registrations')->select(
              'pwdpinfos.cnic',
              'hc_accounts.pwdpinfos_id',
              'pwdpinfos.id as pwdpinfos_id',
              'hc_accounts.account_no',
              'pwdpinfos.firstname as name',
              'pwdpinfos.relationship',
              'pwdpinfos.father_spouse_name',
              'bdistricts.name as district'
          )
          ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
          ->join('hc_verifier', 'hc_verifier.himmat_id', '=', 'himmatcards.id')
          ->join('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
          ->join('fund_transactions', 'fund_transactions.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
          ->join('HC_sms', 'HC_sms.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
          ->leftjoin('hcbop_topups', 'hcbop_registrations.id', '=', 'hcbop_topups.registrations_id')
          ->leftJoin('pwdpinfos', 'himmatcards.pwdpinfos_id', '=', 'pwdpinfos.id')
          ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
          ->leftJoin('btehsils', 'btehsils.id', '=', 'hc_accounts.tehsil')
          ->leftJoin('bdistricts', 'bdistricts.id', '=', 'hc_accounts.district')
          ->where('himmatcards.verified', 'approved')
          ->where('assessmentreports.regdep', 'like', 'D%')
          ->where('assessmentreports.fittowork', 'No')
          ->whereNotNull('hc_accounts.account_no')
          ->whereNull('hcbop_registrations.soft_del')
          ->where('HC_sms.smscheck', '=', '1')
          ->whereNull('hcbop_topups.soft_del')
          ->whereNull('hcbop_topups.director_verification')
          ->orderBy('himmatcards.pmt_score')
          ->get();
          
          // ->whereNOTNULL('hc_accounts.card_no')
          // ->where('hc_accounts.bvs', '=', 'yes')
  
      return view('Himmatcard.Director.verifier_hc_accounts_list',  [
        'hc_accounts' => $hc_accounts
      ]);
    }
  
    public function saveAccountDetails(Request $request)
    {
      $request->validate([
        'pwdpinfos_id'          => 'required'
      ]);
      
      $users = json_decode($request->pwdpinfos_id);

      foreach($users as $key => $value){
        DB::table('hcbop_topups')
        ->where('pwdpinfos_id', $key)
        ->update([
          'director_verification'   => $value,
          'verification_date'       => now(),
          'updated_at'              => now(),
        ]);
      }
     
  
      return response()->json([
        'message' => 'Details updated successfully!',
      ]);
    }

    public function verifier_hc_bvs_accounts()
    {
        $cnics = [
            '3410128956359', '3410164830626', '3510161604973', '3510125057133',
            '3520194984874', '3450120015701', '3310254379019', '3460124133375',
            '3310229527422', '3410222195601', '3110416915475', '3630358154446',
            '3520279816184', '3520192539219', '3520117527101', '3520183642830',
            '3520235912196', '3520209789331', '3520243793262', '3610466617820',
            '3520114150604', '3530187235682', '3520187165531', '3620105332307',
            '3520145577879', '3520277958495', '3520113483633', '3520292553309',
            '3520248856285', '3520159531175', '3520138894369', '3520226641935',
            '3520242775511', '3520298397224', '3520193635259', '3520162748501',
            '3520245955133', '3520296251088', '3520112664397', '3540118429005',
            '3520113447859', '3520116420739', '3450216045445', '3310418594856',
            '3450119149723', '3410108600499', '3520122598605', '3520188725561',
            '3520173731179', '3510106627254'
        ];
        
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district'
            )
            ->whereNULL('hcbop_registrations.soft_del')
            ->whereNULL('hcbop_registrations.block_bop')
            ->whereNULL('hcbop_registrations.update_bop')
            ->whereNULL('hc_accounts.card_no')
            ->whereNotNull('account_no')
            ->whereIn('hcbop_registrations.cnic', $cnics)->get();
            // ->get();
        // dd($hc_accounts);

        return view('Himmatcard.Director.verifier_hc_bvs_accounts_list',  [
            'hc_accounts' => $hc_accounts
        ]);
    }
    public function block_update()
    {
  
      $hc_accounts = DB::table('hcbop_registrations')->select(
              'pwdpinfos.cnic',
              'hc_accounts.pwdpinfos_id',
              'hc_accounts.account_no',
              'pwdpinfos.firstname as name',
              'pwdpinfos.relationship',
              'pwdpinfos.father_spouse_name',
              'bdistricts.name as district'
          )
          ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
          ->join('hc_verifier', 'hc_verifier.himmat_id', '=', 'himmatcards.id')
          ->join('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
          ->join('fund_transactions', 'fund_transactions.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
          ->leftjoin('hcbop_topups', 'hcbop_registrations.id', '=', 'hcbop_topups.registrations_id')
          ->leftJoin('pwdpinfos', 'himmatcards.pwdpinfos_id', '=', 'pwdpinfos.id')
          ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
          ->leftJoin('btehsils', 'btehsils.id', '=', 'hc_accounts.tehsil')
          ->leftJoin('bdistricts', 'bdistricts.id', '=', 'hc_accounts.district')
            //  eligible checks  
          ->where('himmatcards.verified', 'approved')
          ->where('assessmentreports.regdep', 'like', 'D%')
          ->where('assessmentreports.fittowork', 'No')
          ->whereNotNull('hc_accounts.account_no')
          ->whereNull('hcbop_registrations.soft_del')
            // BVS not done checks
          ->whereNULL('hc_accounts.card_no')
          ->whereNULL('hc_accounts.bvs')
            // Director not verify for topup
          ->whereNull('hcbop_topups.soft_del')
          ->whereNull('hcbop_topups.director_verification')
            // Pwd not block and not in update request before 
            ->whereNULL('hcbop_registrations.block_bop')
            ->whereNULL('hcbop_registrations.update_bop')
          ->orderBy('himmatcards.pmt_score')
          ->get();
  
  
      return view('Himmatcard.Director.hc_block_update_list',  [
        'hc_accounts' => $hc_accounts
      ]);
    }
    protected function block_account(Request $request)
    {
      $request->validate([
        'director_verification' => 'required|in:yes,no',
        'pwdpinfos_id'          => 'required|integer'
      ]);
  
      DB::table('hcbop_registrations')
        ->where('pwdpinfos_id', $request->pwdpinfos_id)
        ->update([
          'block_bop'   => $request->director_verification,
          'updated_at'              => now(),
        ]);
  
      return response()->json([
        'message' => 'PWD Account Block successfully!',
        'director_verification' => $request->director_verification
      ]);
    }
    protected function update_account(Request $request)
    {
      $request->validate([
        'director_verification' => 'required|in:yes,no',
        'pwdpinfos_id'          => 'required|integer'
      ]);

      DB::table('hcbop_registrations')
        ->where('pwdpinfos_id', $request->pwdpinfos_id)
        ->update([
          'update_bop'          => $request->director_verification,
          'updated_at'          => now(),
        ]);
  
      return response()->json([
        'message' => 'PWD Account Information Update successfully!',
        'director_verification' => $request->director_verification
      ]);
    }
    protected function update_pwd_account(Request $request)
    {
        return 'Coming Soon...!';
        dd($request->all());
        $user = Pwdpinfo::where('id', $request->pwdpinfos_id)->first();
        $hcbop_registrations = DB::table('hcbop_registrations')->where('pwdpinfos_id', $request->pwdpinfos_id)->first();
        return view('Himmatcard.Director.hc_account_update_form', compact('user', 'hcbop_registrations'));
    }
    public function bvs_check_list()
    {
    
      $hc_accounts = DB::table('hcbop_registrations')->select(
              'pwdpinfos.cnic',
              'hc_accounts.pwdpinfos_id',
              'hc_accounts.account_no',
              'pwdpinfos.firstname as name',
              'pwdpinfos.relationship',
              'pwdpinfos.father_spouse_name',
              'bdistricts.name as district',
              'hc_accounts.card_no',
              'hc_accounts.bvs',
              'hc_accounts.bvs_status',
              'hc_accounts.remarks'
          )
          ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
          ->join('hc_verifier', 'hc_verifier.himmat_id', '=', 'himmatcards.id')
          ->join('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
          ->join('fund_transactions', 'fund_transactions.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
          ->leftjoin('hcbop_topups', 'hcbop_registrations.id', '=', 'hcbop_topups.registrations_id')
          ->leftJoin('pwdpinfos', 'himmatcards.pwdpinfos_id', '=', 'pwdpinfos.id')
          ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
          ->leftJoin('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'pwdpinfos.id')
          ->leftJoin('btehsils', 'btehsils.id', '=', 'hc_accounts.tehsil')
          ->leftJoin('bdistricts', 'bdistricts.id', '=', 'hc_accounts.district')
          ->where('himmatcards.verified', 'approved')
          ->where('assessmentreports.regdep', 'like', 'D%')
          ->where('assessmentreports.fittowork', 'No')
          ->whereNotNull('hc_accounts.account_no')
        //   ->whereNull('hcbop_registrations.soft_del')
        //   ->whereNull('hcbop_topups.soft_del')
        //   ->whereNull('hcbop_topups.director_verification')
          ->whereNotNull('hc_accounts.bvs')
          ->orderBy('himmatcards.pmt_score')
          ->get();
  
  
      return view('Himmatcard.Director.bvs_check_list',  [
        'hc_accounts' => $hc_accounts
      ]);
    }

    // account opening himmat cards
//     public function accountOpening()
// {
//     if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {

//         $accounts = DB::table('hc_accounts as a')
//             // Add joins for district and tehsil
//             ->leftJoin('bdistricts as bd', 'bd.id', '=', 'a.district')
//             ->leftJoin('btehsils as bt', 'bt.id', '=', 'a.tehsil')
//             ->select(
//         'a.pwdpinfos_id',
//                 'a.cnic',
//                 'a.phone',
//                 'a.name',
//                 'a.father_spouse_name',
//                 'a.dob',
//                 'a.cnic_issuedate',
//                 'a.gender',
//                 'a.address',
//                 'bd.name as district',  // District name from join
//                 'bt.name as tehsil'     // Tehsil name from join
//             )
//             // Not yet assigned an account number
//             ->whereNull('a.account_no')
//             // Not soft deleted
//             ->whereNull('a.soft_del')
//             // Not already registered in BOP (by pwdpinfos_id)
//             ->whereNotIn('a.pwdpinfos_id', function($query) {
//                 $query->select('pwdpinfos_id')->from('hcbop_registrations');
//             })
//             // Not already registered in BOP (by CNIC)
//             ->whereNotIn('a.cnic', function($query) {
//                 $query->select('cnic')->from('hcbop_registrations');
//             })
//             // Not already registered in BOP (by Phone)
//             ->whereNotIn('a.phone', function($query) {
//                 $query->select('phone')->from('hcbop_registrations');
//             })
//             // Verified by verifier
//             ->whereIn('a.pwdpinfos_id', function($query) {
//                 $query->select('pwdpinfos_id')
//                     ->from('hc_verifier')
//                     ->where('verification_status', 'like', 'v%');
//             })
//             // Approved Himmat Card
//             ->whereIn('a.pwdpinfos_id', function($query) {
//                 $query->select('pwdpinfos_id')
//                     ->from('himmatcards')
//                     ->whereNull('soft_del')
//                     ->where('verified', 'like', 'ap%');
//             })
//             // Assessment report approved
//             ->whereIn('a.pwdpinfos_id', function($query) {
//                 $query->select('pwdpinfos_id')
//                     ->from('assessmentreports')
//                     ->where('fittowork', 'no')
//                     ->where('regdep', 'like', 'd%');
//             })
//             // PMT Score and eligibility criteria
//             ->whereIn('a.pwdpinfos_id', function($query) {
//                 $query->select('p.id')
//                     ->from('pwdpinfos as p')
//                     ->where('p.pmtscore', '<=', 45)
//                     ->where('p.pmtscore', 'NOT LIKE', 'cnic%')
//                     // BISP enrolled, not receiving other benefits
//                     ->whereIn('p.cnic', function($q) {
//                         $q->select('cnic')
//                           ->from('pwdconcessioncnic')
//                           ->where('zakat', '2')
//                           ->where('pespa', '2')
//                           ->where('bisp', '1')
//                           ->where('job', '1');
//                     })
//                     // Not receiving other major concessions
//                     ->whereNotIn('p.cnic', function($q) {
//                         $q->select('cnic')
//                           ->from('pwdconcessions')
//                           ->whereIn('servicename', ['Ham Qadam', 'Zakat', 'Job', 'kafalat programe']);
//                     });
//             })
//             ->get();

//         return view('Himmatcard.Director.account_opening', compact('accounts'));
//     } else {
//         abort(403, 'Unauthorized action.');
//     }
// }


// public function registerAccounts(Request $request)
// {
//     $ids = $request->ids; // array of pwdpinfos_id

//     if (empty($ids)) {
//         return response()->json(['success' => false, 'message' => 'No records selected']);
//     }

//     $accounts = DB::table('hc_accounts as a')
//         ->leftJoin('bdistricts', 'bdistricts.id', '=', 'a.district')
//         ->leftJoin('btehsils', 'btehsils.id', '=', 'a.tehsil')
//         ->whereIn('a.pwdpinfos_id', $ids)
//         ->select(
//             'a.pwdpinfos_id',
//             'a.cnic',
//             'a.phone',
//             'a.name',
//             'a.father_spouse_name as fatherorhusband_name',
//             'a.dob',
//             'a.cnic_issuedate as cnicissue_date',
//             DB::raw("
//                 CASE 
//                     WHEN a.gender = 'Male' THEN 'M'
//                     WHEN a.gender = 'Female' THEN 'F'
//                     ELSE NULL
//                 END as gender
//             "),
//             DB::raw("'PK' as nationality"),
//             DB::raw("bdistricts.name as placeofbirth"),
//             'a.address',
//             DB::raw("'Punjab' as province"),
//             'bdistricts.name as district',
//             DB::raw("
//     CASE 
//         WHEN btehsils.name = '18Hazari' THEN 'Eighteen Hazari'
//         ELSE btehsils.name
//     END as tehsil
// "),

// DB::raw("CURDATE() as eligible_date")
//         )
//         ->get()
//         ->keyBy('cnic'); // ← very important — we'll match by CNIC later

//     if ($accounts->isEmpty()) {
//         return response()->json(['success' => false, 'message' => 'No valid accounts found']);
//     }

//     // Prepare clean array for bulk insert
//     $insertData = $accounts->map(function ($row) {
//         return (array) $row;
//     })->values()->all();

   
//     DB::transaction(function () use ($insertData, $accounts) {

//         // Bulk insert → much faster
//         DB::table('hcbop_registrations')->insert($insertData);

//         // Get just-inserted records (match by CNIC + possibly other unique fields)
//         $registered = DB::table('hcbop_registrations')
//             ->whereIn('cnic', $accounts->keys()->all())
//             ->select('id', 'cnic')
//             ->get()
//             ->keyBy('cnic');

//         // Now update hc_accounts with the new registration IDs
//         foreach ($accounts as $cnic => $acc) {
//             if (isset($registered[$cnic])) {
//                 DB::table('hc_accounts')
//                     ->where('cnic', $cnic)
//                     ->update([
//                         'registrations_id' => $registered[$cnic]->id,
//                        'updated_at' => now(),
//                     ]);
//             }
//         }
//     });

//     return response()->json([
//         'success' => true,
//         'registered_count' => count($insertData),
//     ]);
// }

 public function accountOpening()
{
    ini_set('max_execution_time', 900);
    if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {

        $accounts = DB::table('hc_accounts as a')
            ->leftJoin('bdistricts', 'bdistricts.id', '=', 'a.district')
            ->leftJoin('btehsils', 'btehsils.id', '=', 'a.tehsil')
            ->select(
                'a.pwdpinfos_id',
                'a.cnic',
                'a.phone',
                'a.name',
                'a.father_spouse_name',
                'a.dob',
                'a.cnic_issuedate',
                'a.gender',
                'a.address',
                'bdistricts.name as district',
                DB::raw("
                    CASE 
                        WHEN btehsils.name = '18Hazari' THEN 'Eighteen Hazari'
                        ELSE btehsils.name
                    END as tehsil
                ")
            )
            // Aapki di hui WHERE conditions exactly
            ->whereNull('a.account_no')
            ->whereNull('a.soft_del')
            
            // Not in registrations
            ->whereNotIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')->from('hcbop_registrations');
            })
            ->whereNotIn('a.cnic', function($q) {
                $q->select('cnic')->from('hcbop_registrations');
            })
            
            // Verification status
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')
                  ->from('hc_verifier')
                  ->where('verification_status', 'like', 'v%');
            })
            
            // Himmat cards approved
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')
                  ->from('himmatcards')
                  ->whereNull('soft_del')
                  ->where('verified', 'like', 'ap%');
            })
            
            // Assessment reports
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')
                  ->from('assessmentreports')
                  ->where('fittowork', 'no')
                  ->where('regdep', 'like', 'd%');
            })
            
            // PMT Score and concessions
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('p.id')
                  ->from('pwdpinfos as p')
                  ->where('p.pmtscore', '<=', 45)
                  ->where('p.pmtscore', 'NOT LIKE', 'cnic%')
                  ->whereIn('p.cnic', function($sub) {
                      $sub->select('cnic')
                        ->from('pwdconcessioncnic')
                        ->where('zakat', '2')
                        ->where('pespa', '2')
                        ->where('bisp', '1')
                        ->where('job', '1');
                  })
                  ->whereNotIn('p.cnic', function($sub) {
                      $sub->select('cnic')
                        ->from('pwdconcessions')
                        ->whereIn('servicename', ['Ham Qadam', 'Zakat', 'Job', 'kafalat programe']);
                  });
            })
            
            // Basic validations
            ->whereRaw('LENGTH(a.cnic) = 13')
            ->whereNotNull('a.dob')
            ->whereRaw("a.father_spouse_name REGEXP '^[a-zA-Z .]+$'")
            ->whereRaw("a.name REGEXP '^[a-zA-Z .]+$'")
            ->whereRaw("a.address REGEXP '^[a-zA-Z/, .0-9]+$'")
            ->where('a.address', 'NOT LIKE', 'as above')
            ->whereNotNull('a.cnic_issuedate')
            ->where('a.cnic_issuedate', '<', DB::raw('NOW()'))
            
            // Invalid DOBs
            ->whereNotIn('a.dob', [
                '0197-01-01',
                '0951-07-01',
                '0995-01-01',
                '098001-01',
                '0000-00-00',
                '1199-07-10',
                '1559-12-21'
            ])
            ->where('a.dob', '<', '2007-05-30')
            
            // Phone validations
            ->whereRaw('LENGTH(a.phone) = 11')
            ->whereNotNull('a.phone')
            ->whereNotIn('a.phone', [
                '03000000000',
                '80302578263',
                '32302297778',
                '06027575722'
            ])
            
            // Address validations
            ->whereNotIn('a.address', [
                '03229270536',
                'As above.',
                'Boota'
            ])
            
            // Phone not in registrations
            ->whereNotIn('a.phone', function($q) {
                $q->select('phone')->from('hcbop_registrations');
            })
            
            ->distinct()
            ->orderBy('a.pwdpinfos_id', 'desc')
            ->get()
            ->unique('cnic')
            ->values();

        return view('Himmatcard.Director.account_opening', compact('accounts'));
    } else {
        abort(403, 'Unauthorized action.');
    }
}


public function registerAccounts(Request $request)
{
    $ids = $request->ids;

    if (empty($ids)) {
        return response()->json(['success' => false, 'message' => 'No records selected']);
    }

    try {
        DB::beginTransaction();

        // EXACT same query for insertion - aapki di hui INSERT query ke according
        $inserted = DB::table('hc_accounts as a')
            ->leftJoin('bdistricts', 'bdistricts.id', '=', 'a.district')
            ->leftJoin('btehsils', 'btehsils.id', '=', 'a.tehsil')
            ->whereIn('a.pwdpinfos_id', $ids)
            
            // ALL same conditions as show query
            ->whereNull('a.account_no')
            ->whereNull('a.soft_del')
            ->whereNotIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')->from('hcbop_registrations');
            })
            ->whereNotIn('a.cnic', function($q) {
                $q->select('cnic')->from('hcbop_registrations');
            })
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')->from('hc_verifier')->where('verification_status', 'like', 'v%');
            })
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')->from('himmatcards')->whereNull('soft_del')->where('verified', 'like', 'ap%');
            })
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('pwdpinfos_id')->from('assessmentreports')->where('fittowork', 'no')->where('regdep', 'like', 'd%');
            })
            ->whereIn('a.pwdpinfos_id', function($q) {
                $q->select('p.id')
                  ->from('pwdpinfos as p')
                  ->where('p.pmtscore', '<=', 45)
                  ->where('p.pmtscore', 'NOT LIKE', 'cnic%')
                  ->whereIn('p.cnic', function($sub) {
                      $sub->select('cnic')->from('pwdconcessioncnic')->where('zakat', '2')->where('pespa', '2')->where('bisp', '1')->where('job', '1');
                  })
                  ->whereNotIn('p.cnic', function($sub) {
                      $sub->select('cnic')->from('pwdconcessions')->whereIn('servicename', ['Ham Qadam', 'Zakat', 'Job', 'kafalat programe']);
                  });
            })
            ->whereRaw('LENGTH(a.cnic) = 13')
            ->whereNotNull('a.dob')
            ->whereRaw("a.father_spouse_name REGEXP '^[a-zA-Z .]+$'")
            ->whereRaw("a.name REGEXP '^[a-zA-Z .]+$'")
            ->whereRaw("a.address REGEXP '^[a-zA-Z/, .0-9]+$'")
            ->where('a.address', 'NOT LIKE', 'as above')
            ->whereNotNull('a.cnic_issuedate')
            ->where('a.cnic_issuedate', '<', DB::raw('NOW()'))
            ->whereNotIn('a.dob', ['0197-01-01','0951-07-01','0995-01-01','098001-01','0000-00-00','1199-07-10','1559-12-21'])
            ->where('a.dob', '<', '2007-05-30')
            ->whereRaw('LENGTH(a.phone) = 11')
            ->whereNotNull('a.phone')
            ->whereNotIn('a.phone', ['03000000000','80302578263','32302297778','06027575722'])
            ->whereNotIn('a.address', ['03229270536','As above.','Boota'])
            ->whereNotIn('a.phone', function($q) {
                $q->select('phone')->from('hcbop_registrations');
            })
            
            // Aapki di hui INSERT SELECT query
            ->select(
                'a.pwdpinfos_id',
                'a.cnic',
                'a.phone',
                'a.name',
                'a.dob',
                'a.father_spouse_name as fatherorhusband_name',
                'a.cnic_issuedate as cnicissue_date',
                'a.gender',
                DB::raw("'PK' as nationality"),
                'bdistricts.name as placeofbirth',
                'a.address',
                DB::raw("'Punjab' as province"),
                'bdistricts.name as district',
                'btehsils.name as tehsil',
                DB::raw("CURDATE() as eligible_date")  // Current date instead of fixed
            )
            ->distinct()
            ->get()
            ->unique('cnic')
            ->values()
            ->toArray();

        if (empty($inserted)) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'No valid records found to register'
            ]);
        }

        // Bulk insert in hcbop_registrations
        $registeredCount = 0;
        $registeredIds = [];
        
        foreach ($inserted as $record) {
            // Convert object to array for insertion
            $data = (array) $record;
            
            // Insert record
            $registrationId = DB::table('hcbop_registrations')->insertGetId($data);
            
            if ($registrationId) {
                // Update hc_accounts
                DB::table('hc_accounts')
                    ->where('pwdpinfos_id', $record->pwdpinfos_id)
                    ->update([
                        'registrations_id' => $registrationId,
                        'updated_at' => now()
                    ]);
                
                $registeredCount++;
                $registeredIds[] = $record->pwdpinfos_id;
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'registered_count' => $registeredCount,
            'registered_ids' => $registeredIds,
            'message' => "$registeredCount record(s) registered successfully!"
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Director: Expiry / Dormancy logs — Production + UAT tabs, CNIC search.
     */
    public function expiryDormancyLogs(Request $request)
    {
        if (!(Auth::check() && Auth::user()->hasRole('Directorpcrdp'))) {
            abort(403, 'Unauthorized action.');
        }

        $source = $request->get('source', 'production') === 'uat' ? 'uat' : 'production';
        $cnic = trim((string) $request->get('cnic', ''));
        $cnicDigits = preg_replace('/\D+/', '', $cnic);

        $table = $source === 'uat'
            ? 'uat_account_expiry_dormancy_logs'
            : 'account_expiry_dormancy_logs';

        $counts = [
            'production' => Schema::hasTable('account_expiry_dormancy_logs')
                ? (int) DB::table('account_expiry_dormancy_logs')->count()
                : 0,
            'uat' => Schema::hasTable('uat_account_expiry_dormancy_logs')
                ? (int) DB::table('uat_account_expiry_dormancy_logs')->count()
                : 0,
        ];

        if (!Schema::hasTable($table)) {
            $logs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 50);
            return view('Himmatcard.Director.expiry_dormancy_logs', compact('logs', 'source', 'cnic', 'counts'));
        }

        $query = DB::table($table)->orderBy('datetime', 'desc')->orderBy('id', 'desc');

        if ($cnicDigits !== '') {
            $query->where(function ($q) use ($cnicDigits, $cnic) {
                $q->where('cnic', 'like', '%' . $cnicDigits . '%');
                if ($cnic !== $cnicDigits) {
                    $q->orWhere('cnic', 'like', '%' . $cnic . '%');
                }
            });
        }

        $logs = $query->paginate(50)->appends([
            'source' => $source,
            'cnic' => $cnic,
        ]);

        return view('Himmatcard.Director.expiry_dormancy_logs', compact('logs', 'source', 'cnic', 'counts'));
    }

}
