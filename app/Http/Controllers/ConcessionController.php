<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pwdpinfo;
use App\Models\Concession;
use DB;
class ConcessionController extends Controller
{
    public function concessions(Request $request)
    {
        $id   = auth()->user()->id;
        $idd  = DB::select("SELECT id from pwdpinfos where user_id = '$id'");
        $i    = $idd[0]->id;
         $reqdetails = DB::select("SELECT *,updateddetails.id,users.cnic as ucnic
         from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id left join pwdpfiles on pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjob2s on pwdpjob2s.pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjobs on pwdpjobs.pwdpinfos_id = updateddetails.pwdpinfo_id left join users on users.id = pwdpinfos.user_id
         where pwdpinfo_id = $i  ");
         $pwdpinfo_id = DB::select("SELECT * from pwdpinfos where user_id = '$id'");

         $nasheman =  DB::table('pwdpinfos')
         ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
         ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
         ->where('assessmentreports.fittowork', '=', 'yes') 
         ->where('user_id', '=', $id)->count();

         $appointment = DB::select("SELECT * from pwdpinfos left join appointments on pwdpinfos.id = appointments.pwdpinfos_id where pwdpinfos.user_id = '$id' ");
         $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get('regn');
        try {
          $dist1 = 0;
          $reg = $regn[0]->regn;
        } catch (\Throwable $th) {
          $dist1 = 0;
          $reg = 0;
        }
        $pwd = Pwdpinfo::leftJoin('assessmentreports', function($join) {
            $join->on('pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id');
          })
          ->where('pwdpinfos.user_id', '=', auth()->user()->id)->select('pwdpinfos.id','pwdpinfos.cnic','assessmentreports.regnum')->get();
        $pwdpinfo_id_id   = $pwd[0]->id;
        $cnic             = $pwd[0]->cnic;
        $pcrdp            = $pwd[0]->regnum;

        $drtcService = Pwdpinfo::leftJoin('assessmentreports', function($join) {
            $join->on('pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id');
          })
          ->rightJoin('formdrtcs', function($join) {
            $join->on('pwdpinfos.id', '=', 'formdrtcs.pwdpinfos_id');
          })
          ->where('pwdpinfos.user_id', '=', auth()->user()->id)
          ->select('formdrtcs.*', 'assessmentreports.regnum')
          ->get();

        // Enabled
        $enabled  = DB::connection('mysql4')->select("SELECT * FROM users
        LEFT JOIN orders ON orders.user_id = users.id
        where users.mention = '$pcrdp'
         ");
        // concession
        $concessions = Concession::where('cnic', $cnic)->get();
        // 'baitulMaal',
        return view('concession.concession', compact('drtcService', 'enabled', 'concessions','reqdetails','reg','nasheman','pwdpinfo_id','dist1'));
    }
}
