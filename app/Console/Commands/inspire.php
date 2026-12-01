<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RemBalance;
use DB;
class inspire extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:inspire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $year = now()->format('Y');
        $prevyear = $year - 1;
         $remaining = DB::select("SELECT * from rem_balances where created_at LIKE '$prevyear%'");

        $division = DB::select("select * from divisions");
        $district = DB::select("select * from bdistricts ");
        $funds = DB::select("SELECT * from utilizations where created_at LIKE '$year%'");
        $profitt = DB::select("SELECT * from d_dutilizations where created_at LIKE '$year%'");
        $balancee = DB::select("SELECT * from d_dutilizations where created_at LIKE '$year%'");
        
        
        $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status = 'verified' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status = 'verified' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status = 'verified' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status = 'verified' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status = 'verified' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        if($remaining == []){
      
        }
        else{
          $remaining = $remaining[0]->rembalance;
        }
        $array = [];
        $some = 0;
        $a = 0;
            if(!empty($remaining)){
                
    $some =  json_decode($remaining,true);
    }
        foreach($division as $div){
            foreach($district as $dis){
                $hean = 0;
                $heaf = 0;
                $heaa = 0;
                $intn = 0;
                $intf = 0;
                $inta = 0;
                $phy1n = 0;
                $phy1f = 0;
                $phy1a = 0;
                $phyn = 0;
                $phyf = 0;
                $phya = 0;
                $visn = 0;
                $visf = 0;
                $visa = 0;
                $fund = 0;
                $profit = 0;
                $balance = 0;
                $sum1 = 0;
                $sum2 = 0;
                $sum3 = 0;
                if($div->id == $dis->division_id){
                    if(!empty($phyisicald)){
                        foreach ($physicald as $key => $value) {
                            if($value->district == $dis->id){

                                $phyn++;
                                if($value->aid == 'Financial'){
                                    $phyf = $phyf + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive_Device'){
                                    $phya = $phya + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($physicaln)){
                        foreach ($physicaln as $key => $value) {
                            if($value->district == $dis->id){

                                $phy1n++;
                                if($value->aid == 'Financial'){
                                    $phy1f = $phy1f + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive_Device'){
                                    $phy1a = $phy1a + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($visual)){
                        foreach ($visual as $key => $value) {
                            if($value->district == $dis->id){

                                $visn++;
                                if($value->aid == 'Financial'){
                                    $visf = $visf + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive_Device'){
                                    $visa = $visa + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($intlectual)){
                        foreach ($intlectual as $key => $value) {
                            if($value->district == $dis->id){

                                $intn++;
                                if($value->aid == 'Financial'){
                                    $intf = $intf + $value->remarkd;
                                    
                                }
                                
                                if($value->aid == 'Assistive_Device'){
                                    $inta = $inta + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($hearing)){
                        foreach ($hearing as $key => $value) {
                            if($value->district == $dis->id){

                                $hean++;
                                if($value->aid == 'Financial'){
                                    $heaf = $heaf + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive_Device'){
                                    $heaa = $heaa + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($funds)){
                        foreach ($funds as $key => $value) {
                            if($value->District == $dis->id){

                                $fund = $fund + $value->amount;
                                
                                
                            }
                        }
                    }
                        if(!empty($profitt)){
                    
                            foreach ($profitt as $key => $value) {

                                if($value->district == $dis->id){
                                    
                                    $profit = $profit + $value->profit;
                                    
                                    
                                }
                            }
                        }
                        if(!empty($balancee)){
                            
foreach ($balancee as $key => $value) {
  
if($value->district == $dis->id){
if($some != 0){

    if($a == 0){

        $balance = $balance + $value->balance + $some[$dis->id];
        $a++;
    }else{
    $balance = $balance + $value->balance;
}

}
else{
    $balance = $balance + $value->balance;

}



}


}}
$sum1 = $intn + $phyn + $phy1n + $visn + $hean;
                        $sum2 = $intf + $phyf + $phy1f + $visf + $heaf;
                        $sum3 = $inta + $phya + $phy1a + $visa + $heaa;
$array[$dis->id] = ($fund + $balance + $profit) - ($sum2 + $sum3);;
                }
            }
        }

        $data = new RemBalance;
        $data->rembalance = json_encode($array);
        $data->save();
    }
}
