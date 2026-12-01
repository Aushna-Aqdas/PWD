<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use DB;
use App\Models\Type;
class APIController extends Controller
{
    //

  public function pspada(){


return Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [
    
"Security_Key" => "5b32061159b30e12aa309052ae870e11",
"CNIC" => "3820267670311"
])->json();

  }




    public function pcrdp($pcrdp){
     
        $myArray = explode('-', $pcrdp);
         if(empty($myArray[1]) || empty($myArray[2]) || empty($myArray[3]) || empty($myArray[5])){
            $pwdpinfos = '';
             return response()->json(['pwddata' => $pwdpinfos, 'status' => '200', 'verified' => 'No']);
       
    }else{
           $regnum=$myArray[0].'/'.$myArray[1].'/'.$myArray[2].'/'.$myArray[3].'-'.$myArray[4].'-'.$myArray[5];
        $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
        left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
        
         where assessmentreports.regnum = '$regnum'
   
          ");
        if(empty($pwdpinfos)){
           return response()->json(['pwddata' => $pwdpinfos, 'status' => '200', 'verified' => 'No']);
        }else{
             return response()->json(['pwddata' => $pwdpinfos, 'status' => '200', 'verified' => 'Yes']);
        }  
        }

    }  
    function check_diff_multi($array1, $array2){
        $result = array();
        foreach($array1 as $key => $val) {
             if(isset($array2[$key])){
               if(is_array($val) && $array2[$key]){
                   $result[$key] = check_diff_multi($val, $array2[$key]);
               }
           } else {
               $result[$key] = $val;
           }
        }
    
        return $result;
    }
    public function pspa($pspa){
        $types = DB::table('types')->get();
        
        $myArray = explode(',', $pspa);
        
        $data = DB::select("SELECT firstname as PWDFirstname,lastname as PWDLastname,dob as DOB,cnic as PWDCNIC,paddress as PermanentAddress, ppaddress as PresentAddress, regnum as DisabledPCRDP,fittowork as FITTOWORK ,
            docforms.typeofd as Disablitytype from pwdpinfos right join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id right join docforms on pwdpinfos.id = docforms.pwdpinfos_id where cnic in ($pspa) and regn is not null and regdep='Disabled'");
        $data1 = DB::select("SELECT firstname as PWDFirstname,lastname as PWDLastname,dob as DOB,cnic as PWDCNIC,regnum as DisabledPCRDP,fittowork as FITTOWORK ,docforms.typeofd as Disablitytype from pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id left join docforms on pwdpinfos.id = docforms.pwdpinfos_id where cnic in ($pspa) and regn is  null ");
        $co = count($data1);
        $co1 = count($data);
         for($x = 0; $x < $co1; $x++){
        
        foreach($types as $type){
            if($data[$x]->Disablitytype == $type->id){
              $data[$x]->Disablitytype= $type->name;
            }
        }
        }
       
        for($x = 0; $x < $co; $x++){
        $data1[$x]->DisabledPCRDP = 'IN Progress';

        foreach($types as $type){
            if($data1[$x]->Disablitytype == $type->id){
              $data1[$x]->Disablitytype= $type->name;
            }
        }
        }
        $data2 = DB::select("SELECT cnic from pwdpinfos where cnic in ($pspa) ");
        $result = APIController::check_diff_multi($myArray, $data2);
        $C = array_merge($data, $data1,$result);
        return response()->json(['pwddata' => $C, 'status' => '200', 'verified' => 'Yes']);  
      
    }


    // PWD show data get api
public function apipwdregshow($id) 
    {
        
        $pwdpinfos = Pwdpinfo::where('id', $id)->get();
 
        $pwdpedus = Pwdpedu::all()->where('pwdpinfos_id',$id);
        $pwdpjobs = Pwdpjob::all()->where('pwdpinfos_id',$id);
        $pwdpjob2s = Pwdpjob2::all()->where('pwdpinfos_id',$id);
        $pwdpfiles = Pwdpfile::all()->where('pwdpinfos_id',$id);
      
        
        return response()->json(['success'=>'PWDs data', 
        'PWD basic info'=> $pwdpinfos,
        'PWD experience1'=> $pwdpjobs,
        'PWD experience2'=> $pwdpjob2s,
        'PWD education'=> $pwdpedus,
        'PWD File'=> $pwdpfiles,
       
        ]
         , 200); 
    }
// end  
// dropdown selection APIs start

    public function Degreename() 
    {
        
        $degrees= Degreename::all();
        return response()->json(['success'=>'PWDs data', 
        'PWD degree'=> $degrees,
        ]
         , 200); 
    }

    public function uninames() 
    {
        
        $uninames= Uniname::all();
        return response()->json(['success'=>'PWDs data', 
        'PWD unis'=> $uninames,
        ]
         , 200);
    }
    public function majorsub() 
    {
        $majorsubs= Majorsub::all();
        return response()->json(['success'=>'PWDs data', 
        'PWD major subjects'=> $majorsubs,
        ]
         , 200); 
    }
    
    public function grades() 
    {
        
        $grades= Grade::all();
        return response()->json(['success'=>'PWDs data', 
        'PWD grades'=> $grades,
        ]
         , 200); 
    }

    public function Districtofd() 
    {
        $districtofds=Districtofd::all();
        return response()->json(['success'=>'PWDs data', 
        'PWD district'=> $districtofds,
        ]
         , 200); 
    }


    public function causeofd() 
    {
        $causeofds=Causeofd::all();
        return response()->json(['success'=>'PWDs data', 
        'PWD cause of d'=> $causeofds,
        ]
         , 200); 
    }

    public function msotypesofd() 
    {
        $typeofds=Mso_type::all();
        return response()->json(['success'=>'PWDs data', 
        'PWD types of d'=> $typeofds,
        ]
         , 200); 
    }

    // end dropdown api 
    
}
