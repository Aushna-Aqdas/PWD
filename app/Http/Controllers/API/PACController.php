<?php

namespace App\Http\Controllers\API;
use Validator,Redirect,Response,File,DB,Auth, App\Http\Controllers\Controller;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Docform;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Docprofile;
use Illuminate\Http\Request;
use App\Models\Natureofd;
use App\Models\Type;
use App\Models\Typeofd;
use App\Models\Causeofd;
use App\Models\Causes;
use App\Models\Disability;
use App\Models\Maindisability;
use App\Models\Cause;
use App\Models\User;
use App\Models\Nature;
use App\Models\Regd;
use App\Models\Regb;
use App\Models\Assessmentreport;
class PACController extends Controller
{
    public function pacsolcs(Request $request, $bid, $offset)

    {
     
      $user = $bid;

      $docforms= DB::select("SELECT docforms.id, docforms.pac_approval, docforms.pacremarks,docforms.remarks, pwdpinfos.firstname ,docforms.pwdpinfos_id,
      docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,
      docforms.typeofd , docforms.causeofd , appointments.aboard, docforms.pactyperemarks

      FROM docforms   
      LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
      LEft join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
      LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id 
      WHERE (appointments.aboard = $user and docforms.causeofd not in ('229','230','231','232','233','234','235','236','237') 
      and pac_id IS NOT NULL )
      ");
        
        $types=Type::all();
        $natures=Nature::all();
        $causes=Cause::all();
        $typeofds=Typeofd::all();
        $natureofds=Natureofd::all();
        $causeofds=Causeofd::all();

        return response() -> json([
            'success' => 'Doctor-profile',
            'types' => $types,
            'causes' => $causes,
            'natures' => $natures,
            'causeofds' => $causeofds,
            'natureofds' => $natureofds,
            'typeofds' => $typeofds,
            'docforms' => $docforms,
            'user' => $user,
            'status' => 200,
        ], 200);
       
    }
}