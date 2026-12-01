<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class HcBopController extends Controller
{
    //
    public function showDashboard()
    {
        return view('Himmatcard.HCBOP.HcBopDashboard');
    }


    
    public function accountStats(){

        $accountStatus =  DB::select('Select COUNT(*) as AccountStatus , account_status from hc_accounts group by account_status;');

        $cardStatus = DB::select('Select COUNT(*) as CardStatus  , cardstatus from hc_accounts group by cardstatus');

        $accountStatusDistrictWise = DB::select("SELECT COUNT(*) as count , bdistricts.name FROM `hc_accounts` join bdistricts on bdistricts.id = hc_accounts.district where hc_accounts.account_status = 'active' group by bdistricts.name;");

        $cardStatusDistrictWise = DB::select("SELECT COUNT(*) as count , bdistricts.name FROM `hc_accounts` join bdistricts on bdistricts.id = hc_accounts.district where hc_accounts.account_status = 'active' group by bdistricts.name;");

        $batch = DB::select("SELECT COUNT(*) as BatchCount , batch_no FROM `hc_accounts` group by batch_no;");


        return compact('accountStatus' , 'cardStatus' , 'accountStatusDistrictWise' , 'cardStatusDistrictWise' , 'batch');
    }


    public function districtStats()
    {
        $data = DB::select("SELECT COUNT(hc_accounts.account_status) as NumberOfActive, COUNT(hc_accounts.cardstatus) as NumberOfGenerated , bdistricts.name FROM `hc_accounts` join bdistricts on bdistricts.id = hc_accounts.district where hc_accounts.cardstatus = 'generated' AND hc_accounts.account_status='active' group by bdistricts.name");
        
        return view('HimmatCard.HCBOP.DistrictWiseStats' , compact('data'));
    }
   
}
