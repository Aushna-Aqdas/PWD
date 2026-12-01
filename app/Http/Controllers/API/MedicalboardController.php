<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use DB;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Docprofile;
use App\Models\Pcrdpno;
use App\Models\Assessmentreport;
use App\Models\Docform;
use App\Models\Cause;
use App\Models\Causeofd;
use App\Models\Nature;
use App\Models\Natureofd;
use App\Models\Type;
use App\Models\Typeofd;
use Symfony\Component\HttpFoundation\Request;

class MedicalboardController extends Controller{
    public function create($uid, $bid, $id){
        $pwdpinfo =Pwdpinfo::all()->where('id',$id);
      
        $docprofiles =Docprofile::all()->where('aboard',$bid);
       
        $adate =Appointment::all()->where('pwdpinfos_id',$id);
      
        $tl = DB::select("SELECT * from tldatas where user_id='$uid' and board_id= '$bid'");
     
        if(!$tl){
           $tevta= '';
           $labor='';
        }else{
          $tevta = DB::select("SELECT tevta from tldatas where user_id='$uid' and board_id= '$bid'")[0]->tevta;
          $labor = DB::select("SELECT labor from tldatas where user_id='$uid' and board_id= '$bid'")[0]->labor;
        }
 
 
 // code for pcrdp #{
   $board = DB::select("SELECT aboard from appointments where pwdpinfos_id = '$id'")[0]->aboard;
       $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1");
      
       try {
         $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
          // $regno = '1000000';
         $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
              } catch(\Exception $ex){
        $regn0 = '000001';
        // Note any method of class PDOException can be called on $ex.
      }
      try { 
      
        $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
       
        
         // $regno = '1000000';
        $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
             } catch(\Exception $ex){ 
       $regn1 = '000001';
       // Note any method of class PDOException can be called on $ex.
       
      }
      
    
      
         $regb = DB::select("SELECT * from regbs where id = '$board'");
         $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
         $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
         $car  = mb_substr($name, 0, 1);
         if($car == 'T'){
         $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
         }
         else{
          $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
         }
         if(empty($che)){
         $regdt=$regd[0]->regdt_id;
         $regbs = $regb[0]->name;
         $regds = $regb[0]->regd_id;
          $regn= max($regn0,$regn1);
       }else{
         $regdt=$che[0]->dabtab;
         $regbs = $che[0]->board;
         $regds = $che[0]->distteh;
         $regn2 = str_pad($che[0]->regn + 1, 6, 0, STR_PAD_LEFT);
         $regn= max($regn0,$regn1,$regn2);
       }
   
       return response()->json([
        'msg' => 'Doctor Profile Registration Form',
        'id' => $id,
        'regdt' =>  $regdt,
        'regn' =>  $regn,
        'regds' =>  $regds,
        'regbs' =>  $regbs,
        'pwdpinfo' =>  $pwdpinfo,
        'adate' =>  $adate,
        'docprofiles' =>  $docprofiles,
        'tevta' =>  $tevta,
        'labor' =>  $labor,
        'status' => 200
        ], 200
    );
   }
   public function store(Request $request)
  {
  
    $datafiles = $request->validate([
      'docfname' => '',
      'doclname' => '',
      'pmdc' => '',
      'docdate' => '',
      'prosthisis' => '',
      'mequip' => '',
      'mtreat' => '',
      'natureofd' => '',
      'typeofd' => '',
      'causeofd' => '',
      'suggestcause' => '',
      'remarks' => '',
      'attachment' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
      'reportimage' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
      'reportfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
      'reportfile2' => '',

    ]);
    $datafiles['reportimage'] = $request['reportimage'];
    $datafiles['reportfile'] = $request['reportfile'];
    $datafiles['reportfile2'] = $request['reportfile2'];
    $datafiles['attachment'] = $request['attachment'];
    $numPcrdp = 'PCRDP' . '/' . $request['dabtab'] . '/' . $request['distteh'] . '/' . $request['board'] . '-PB-' . $request['regn'];
    $checkPcrdpNo = Pcrdpno::where('pcrdpno', $numPcrdp)->count();
    if ($checkPcrdpNo > 0) {
      # code...
      return response()->json([
        'success' => 'Redirecting...',
        'status' => 200
        ], 200
    );
    } else {

      if ($request->hasFile('reportimage')) {
        $fileName = time() . $request->file('reportimage')->getClientOriginalName();
        $datafiles['reportimage'] = $fileName;
        $request->file('reportimage')->move(public_path('/uploadreports/'), $fileName);
      }
      if ($request->hasFile('reportfile')) {
        $fileName1 = time() . $request->file('reportfile')->getClientOriginalName();
        $datafiles['reportfile'] = $fileName1;
        $request->file('reportfile')->move(public_path('/uploadreports/'), $fileName1);
      }
      if ($request->hasFile('reportfile2')) {
        $fileName2 = time() . $request->file('reportfile2')->getClientOriginalName();
        $datafiles['reportfile2'] = $fileName2;
        $request->file('reportfile2')->move(public_path('/uploadreports/'), $fileName2);
      }
      if ($request->hasfile('attachment')) {
        $filename = time() . $request->file('attachment')->getClientOriginalName();
        $datafiles['attachment'] = $filename;
        $request->file('attachment')->move('referralcases/', $filename);
      }
      if ($request->regdep == 'Disabled') {
        Pcrdpno::insert([
          'pwdpinfos_id' => $request['pwdpinfos_id'],
          'board_id' => $request['board_id'],
          'pcrdpno' => 'PCRDP' . '/' . $request['dabtab'] . '/' . $request['distteh'] . '/' . $request['board'] . '-PB-' . $request['regn'],
          'dabtab' => $request['dabtab'],
          'distteh' => $request['distteh'],
          'board' => $request['board'],
          'regn' => $request['regn'],

        ]);
      }
      if ($request->regdep == 'Not Disabled') {
        if ($request->notDisRemarks == NULL) {
          return response()->json([
            'success' => 'Redirecting...',
            'status' => 200
            ], 200
        );
        } else {
          $datafiles['prosthisis'] = '13';
          $datafiles['typeofd'] = '10';
          $datafiles['natureofd'] = '72';
          $datafiles['causeofd'] = '174';
          $datafiles['mequip'] = '44';
          $datafiles['notdisableRemark'] = $request['notDisRemarks'];
        }
      } else {
        $datafiles['notdisableRemark'] = NULL;
      }
      //  dd($request->all());
      Docform::insert([
        'pwdpinfos_id' => $request['pwdpinfos_id'],
        'docprofile_id' => $request['docprofile_id'],
        'boardnum' => $request['boardnum'],
        'boarddate' => $request['boarddate'],
        'board_id' => $request['board_id'],
        'docfname' => $request['docfname'],
        'doclname' => $request['doclname'],
        'pmdc' => $request['pmdc'],
        'docdate' => $request['docdate'],
        'prosthisis' => $datafiles['prosthisis'],
        'mequip' => $datafiles['mequip'],
        'mtreat' => $request['mtreat'],
        'natureofd' => $datafiles['natureofd'],
        'typeofd' => $datafiles['typeofd'],
        'causeofd' => $datafiles['causeofd'],
        'suggestcause' => $request['suggestcause'],
        'remarks' => $request['remarks'],
        'attachment' => $datafiles['attachment'],
        'reportimage' => $datafiles['reportimage'],
        'reportfile' => $datafiles['reportfile'],
        'reportfile2' => $datafiles['reportfile2'],
      ]);
      Assessmentreport::insert([
        'pwdpinfos_id' => $request['pwdpinfos_id'],

        'aprovince' => $request['province'],
        'adistrict' => $request['district'],
        'aboard' => $request['board_id'],
        'adate' => $request['adate'],
        //    Comment temporary
        // 'regnum' => $request['regnum'].'/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'-PB-'.$last1,
        'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-',
        // 'regnum' => $request['regnum'].'/'.$request['regdt'].'/'.$request['regd'].'/'.$request['regb'].'/'.$request['regn'].'-PB-',
        'regb' => $request['regb'],
        //    Comment temporary
        // 'regn'=> $last1,
        'regn' => NULL,
        'regdep' => $request['regdep'],
        'regdepremarks' => $datafiles['notdisableRemark'],
        'fittowork' => $request['fittowork'],

        'fitjob' => $request['fitjob'],
        'prosthesis' => $request['prosthesis'],
        'dtraining' => $request['dtraining'],
        'equipment' => $request['equipment'],
        'mtreatment' => $request['mtreatment'],
        'cmdhq' => $request['cmdhq'],
        'cmdhqverified' => $request['cmdhqverified'],
        'reasoncmdhq' => $request['reasoncmdhq'],
        'vocationalm' => $request['vocationalm'],
        'vocationalmverified' => $request['vocationalmverified'],
        'reasonvocationalm' => $request['reasonvocationalm'],
        'technicalm' => $request['technicalm'],
        'technicalmverified' => $request['technicalmverified'],
        'reasontechnicalm' => $request['reasontechnicalm'],
        'swofficer' => $request['swofficer'],
        'swofficerverified' => $request['swofficerverified'],
        'reasonswofficer' => $request['reasonswofficer'],
      ]);
      $id = $request['pwdpinfos_id'];
      
      return response()->json([
        'success' => 'Report Submitted Successfully...!',
        'data' => $request->all(),
        'status' => 200
        ], 200
    );
    }
  }
  public function searchAssessmentReports(Request $request, $bid, $key){
    $docforms = DocForm::select(DB::raw("CONCAT(pwdpinfos.firstname, ' ', pwdpinfos.lastname) AS fullpwdname"),
    'docforms.pwdpinfos_id', 'docforms.created_at', 'docforms.docdate', 'pwdpinfos.cnic',
    DB::raw("CONCAT(docforms.docfname, ' ', docforms.doclname) AS fulldocname"),
    'docforms.pmdc', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd',
    'docprofiles.id', 'docforms.remarks')
    ->leftJoin('docprofiles', 'docprofiles.id', '=', 'docforms.docprofile_id')
    ->join('pwdpinfos', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
    ->where('docprofiles.aboard', $bid)
    ->where('docforms.doclname', '!=', 'vendor')
    ->where(function ($query) use ($key){
      $query->where(DB::raw("CONCAT(pwdpinfos.firstname, ' ', pwdpinfos.lastname)"), 'LIKE', '%' . $key . '%')
            ->orWhere('pwdpinfos.cnic', 'LIKE', '%' . $key . '%')
            ->orWhere( DB::raw("CONCAT(docforms.docfname, ' ', docforms.doclname)"), 'LIKE', '%' . $key . '%')
            ->orWhere('docforms.pmdc', 'LIKE', '%' . $key . '%');
    })
    ->whereNotIn('docforms.pwdpinfos_id', function($query) {
        $query->select('pwdpinfos_id')->from('assessmentreports');
    })
    ->get();
    if(count($docforms) < 1){
      return response()->json([
        'success' => `No data found agaist search key $key...!`,
        'searchresults' => '',
        'status' => 404
        ], 404
      );
    }
    else{
      return response()->json([
        'success' => `Record against: $key`,
        'searchresults' => $docforms,
        'status' => 200
        ], 200
      );
    }
  }
  public function mbindex(Cause $causes, Nature $natures, Type $types, Causeofd $causeofds, Natureofd $natureofds, Typeofd $typeofds, Pwdpinfo $pwdpinfos, Docform $docforms, $bid, $offset)
  {
    $user = $bid;
    $docforms = DocForm::select('pwdpinfos.firstname', 'docforms.pwdpinfos_id', 'docforms.created_at', 'pwdpinfos.lastname', 'docforms.docdate', 'pwdpinfos.cnic', 'docforms.docfname', 'docforms.doclname', 'docforms.pmdc', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'docprofiles.id', 'docforms.remarks')
    ->leftJoin('docprofiles', 'docprofiles.id', '=', 'docforms.docprofile_id')
    ->join('pwdpinfos', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
    ->where('docprofiles.aboard', $bid)
    ->where('docforms.doclname', '!=', 'vendor')
    ->whereNotIn('docforms.pwdpinfos_id', function($query) {
        $query->select('pwdpinfos_id')->from('assessmentreports');
    })
    ->limit(10)
    ->offset($offset)
    ->get();


    $docprofiles = DocProfile::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();

    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return response()->json([
      'success' => 'Assessment report creation',
      'types' => $types,
      'causes' => $causes,
      'natures' => $natures,
      'natureofds' => $natureofds,
      'typeofds' => $typeofds,
      'causeofds' => $causeofds,
      'docforms' => $docforms,
      'docprofiles' => $docprofiles,
      'status' => 200
      ], 200
    );
  }

}
?>