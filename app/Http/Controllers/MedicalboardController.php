<?php
namespace App\Http\Controllers;
use Validator, Redirect, Response, File, DB, Auth;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Assessmentreport;
use App\Models\Docform;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Docprofile;
use Illuminate\Http\Request;
use App\Models\Natureofd;
use App\Models\Typeofd;
use App\Models\Causeofd;
use App\Models\Type;
use App\Models\Cause;
use App\Models\Nature;
use Carbon\Carbon;
use App\Models\Pcrdpno;
use App\Models\Vendor;
use App\Models\RDocform;
use App\Models\Reassessment;
use App\Models\Olddataflag;
use Illuminate\Support\Facades\Redirect as LaravelRedirect;

class MedicalboardController extends Controller
{
  function __construct()
  {
    $this->middleware('permission:medicalreport-list|medicalreport-create|medicalreport-edit|medicalreport-delete', ['only' => ['index', 'store', 'show']]);
    $this->middleware('permission:medicalreport-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:medicalreport-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:medicalreport-delete', ['only' => ['destroy']]);
  }

  public function consultanteditqabefore()
  {  
    return view('consultantdoc.consultanteditqabefore');
  }

  public function oldfileshoweditqabefore(Request $request)
  {
    $appointments = DB::table('pwdpinfos')
      ->rightjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->rightjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')

      ->select('docforms.id', 'docforms.pwdpinfos_id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2',)
      ->where('docforms.board_id', '=', $request->aboard)
      ->whereIn('assessmentreports.regnum', function ($query) {
        $query->select('certificate_no')
          ->from('olddatas');
      })->paginate(10)->appends(request()->query());

    $aboard     = $request->aboard;
    $boards     = Mboard::select('id', 'name')->get();
    return view('consultantdoc.consultantindexeditqabefore', compact('aboard', 'appointments', 'boards'));
  }

  public function oldfileeditumrarbefore(Request $request, $id)
  {
    $doc = DB::select("SELECT certificate_image, board_id, pwdpinfos_id, docdate, typeofd, causeofd, natureofd from docforms 
    right join assessmentreports on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id 
    right join olddatas on olddatas.certificate_no = assessmentreports.regnum 
    where docforms.pwdpinfos_id = '$id'");

    $asses = DB::select("SELECT fittowork, regn from assessmentreports where pwdpinfos_id = '$id'");
    $board = DB::select("SELECT board_id from docforms where pwdpinfos_id = '$id'")[0]->board_id;
    $regbs = DB::select("SELECT regd_id, name from regbs where id = '$board'");
    $regdt = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
    $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
    $car  = mb_substr($name, 0, 1);

    if ($car == 'T') {
      $regds = DB::select("SELECT regdt_id from regds where name= '$regdt' and regdt_id like 'T%'");
    } else {
      $regds = DB::select("SELECT regdt_id from regds where name= '$regdt' and regdt_id like 'D%'");
    }

    return view('consultantdoc.consultantmrareditbefore', compact('id', 'doc', 'regbs', 'regds', 'asses'));
  }
  
  public function oldfileeditupdatemrarbefore(Request $request, $id)
  {
    $newDate = date('Y-m-d', strtotime($request['docdate'] . ' + 5 years'));
    Docform::updateOrCreate(['pwdpinfos_id' => $id], [
      'docfname'  => $request['docfname'],
      'doclname'  => $request['doclname'],
      'pmdc'      => $request['pmdc'],
      'docdate'   => $request['docdate'],
      'natureofd' => $request['natureofd'],
      'typeofd'   => $request['typeofd'],
      'causeofd'  => $request['causeofd'],

    ]);

    $aboard = $request->board_id;
    $board  = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = $id");

    if (empty($board)) {
      $board = $aboard;
      try {
        $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1")[0]->regn;
        $pn = str_pad($che + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $pn = '000001';
      }

      try {
        $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn0 = '000001';
      }

      try {
        $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn1 = '000001';
      }

      $regn = max($regn1, $regn0, $pn);
      $regb = DB::select("SELECT * from regbs where id = '$board'");
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
      $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
      $car  = mb_substr($name, 0, 1);

      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }
      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
    } else {
      $regdt = $request['regdt'];
      $regbs = $request['regb'];
      $regds = $request['regd'];
      $regn  = $request['regn'];
    }
    Assessmentreport::updateOrCreate(['pwdpinfos_id' => $id], [
      'adate'     => $request['docdate'],
      'expdate'   => $newDate,
      'regnum'    => 'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn,
      'regb'      => $regbs,
      'regn'      => $regn,
      'regdep'    => $request['regdep'],
      'fittowork' => $request['fittowork'],
    ]);
    return redirect()->route('consultantdoc.consultantindexeditqabefore', compact('aboard'));
  }
   public function spoldfileshow(Request $request)
  {  
    // dd($request->all());
    $appointments = DB::table('sp_olddata')
    ->select('id', 'profilepic', 'cnic', 'name', 'mboard_id', 'attachment_dc')
    ->where('mboard_id', '=', $request->aboard)
    ->whereNotIn('regnum', function($query) {
        $query->select('regnum')->from('assessmentreports');
    })
    ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards = Mboard::select('id', 'name')->get();
    // dd($appointments);

    return view('consultantdoc.spconsultantindex', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

 public function spconsultantdistrict()
  {
    return view('consultantdoc.spconsultantdistrict');
  }

 public function spconsultantmrar(Request $request, $id)
  {
    $doc   = DB::select("SELECT * from sp_olddata where id = '$id'");
    return view('consultantdoc.spconsultantmrar', compact('id', 'doc'));
  }

public function spoldfileupdatemrar(Request $request, $id)
  {

    $this->validate($request, [
      'docfname' => '',
      'doclname' => '',
      'pmdc' => '',
      'docdate' => '',
      'natureofd' => '',
      'typeofd' => '',
      'causeofd' => '',
    ]);

    $aboard = $request->board_id;
    $adistrict = DB::select("SELECT bdistrict_id from mboards where id='$aboard'")[0]->bdistrict_id;
    $aprovince = DB::select("SELECT province_id from bdistricts where id='$adistrict'")[0]->province_id;
    $newDate = date('Y-m-d', strtotime($request['docdate'] . ' + 5 years'));
    $board = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = $request->pwdpinfos_id");

    if (is_null($request['regn']) ) {

      $board = $request->board_id;
      try {
        $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1")[0]->regn;
        $pn = str_pad($che + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $pn = '000001';
      }
      try {
        $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn0 = '000001';
      }
      try {
        $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn1 = '000001';
      }

      $regn = max($regn1, $regn0, $pn);
      $regb = DB::select("SELECT * from regbs where id = '$board'");
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
      $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
      $car  = mb_substr($name, 0, 1);

      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }
      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
    } else {
      $regdt = $request['regdt'];
      $regbs = $request['regb'];
      $regds = $request['regd'];
      $regn = $request['regn'];
    }

    $na =  'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn;
    $checkPcrdp = Assessmentreport::where('regnum', '=', $na)->where('regnum', '!=', 'PCRDP///-PB-')->count();
    if ($checkPcrdp >= 1) {
        return redirect()->back()->with('status', 'PCRDP already exist in system, Contact to your coordinate team.');
    } else {
    $user = Docform::find($id);

    $user->update([
      'docfname' => $request['docfname'],
      'doclname' => $request['doclname'],
      'pmdc' => $request['pmdc'],
      'docdate' => $request['docdate'],
      'natureofd' => $request['natureofd'],
      'typeofd' => $request['typeofd'],
      'causeofd' => $request['causeofd'],
      'prosthisis' => NUll,
      'mequip' => NUll,
      'mtreat' => NUll,
      'updated_at' => Carbon::now(),
    ]);
    
    Assessmentreport::insert([
      'pwdpinfos_id' => $request['pwdpinfos_id'],
      'aprovince' => $aprovince,
      'adistrict' => $adistrict,
      'aboard' => $aboard,
      'adate' => $request['docdate'],
      'expdate' => $newDate,
      'regnum' => 'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn,
      'regb' => $regbs,
      'regn' => $regn,
      'regdep' => $request['regdep'],
      'fittowork' => $request['fittowork'],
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

    }
    return redirect()->route('consultantdoc.consultantindexqa', compact('aboard'));
  }



  public function createcopy($id)
  {
    $user        = Auth::user()->board;
    $uid         = Auth::user()->id;
    $pwdpinfo    = Pwdpinfo::where('id', $id)->get();
    $some        = DB::select("SELECT docfname, doclname, pmdc, docdate, typeofd, fittowork, natureofd, causeofd, prosthisis, mequip, regdep from docforms Left join assessmentreports on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id where docforms.pwdpinfos_id = '$id' ");

    $docprofiles = Docprofile::where('aboard', $user)->get();
    $adate       = Appointment::where('pwdpinfos_id', $id)->get();
    $tl          = DB::select("SELECT * from tldatas where user_id='$uid' and board_id= '$user'");

    if (!$tl) {
      $tevta = '';
      $labor = '';
    } else {
      $tevta = DB::select("SELECT tevta from tldatas where user_id='$uid' and board_id= '$user'")[0]->tevta;
      $labor = DB::select("SELECT labor from tldatas where user_id='$uid' and board_id= '$user'")[0]->labor;
    }

    $board  = DB::select("SELECT aboard from appointments where pwdpinfos_id = '$id'")[0]->aboard;
    $check  = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$id'  order by pwdpinfos_id desc limit 1");
    $check1 = DB::select("SELECT * from assessmentreports where pwdpinfos_id  = '$id' and regn is not null order by id desc limit 1");
    $check2 = DB::select("SELECT * from rassessmentreports where pwdpinfos_id = '$id' and regn is not null order by id desc limit 1");

    if (!empty($check) || !empty($check1) || !empty($check2)) {
      $regb = DB::select("SELECT * from regbs where id = '$board'");
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
      $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
      $car  = mb_substr($name, 0, 1);
      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }

      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
      if (!empty($check)) {
        $regn = $check[0]->regn;
      } elseif (!empty($check1)) {
        $regn =  $check1[0]->regn;
      } elseif (!empty($check2)) {
        $regn =  $check2[0]->regn;
      }
    } else {
      $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1");

      try {
        $regno = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn0 = '000001';
      }
      try {

        $regno1 = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;

        $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn1 = '000001';
      }

      $regb = DB::select("SELECT * from regbs where id = '$board'");
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
      $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
      $car  = mb_substr($name, 0, 1);
      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }
      if (empty($che)) {
        $regdt = $regd[0]->regdt_id;
        $regbs = $regb[0]->name;
        $regds = $regb[0]->regd_id;
        $regn = max($regn0, $regn1);
      } else {
        $regdt = $che[0]->dabtab;
        $regbs = $che[0]->board;
        $regds = $che[0]->distteh;
        $regn2 = str_pad($che[0]->regn + 1, 6, 0, STR_PAD_LEFT);
        $regn = max($regn0, $regn1, $regn2);
      }
    }

    return view('dpregformviews.doctor.docformcopy', compact('pwdpinfo', 'adate', 'docprofiles', 'tevta', 'labor', 'id', 'some', 'regn', 'regds', 'regbs', 'regdt'));
  }

  public function mbindexcopy()
  {
    $user = Auth::user()->board;
    $docforms = DB::select("SELECT pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd ,docforms.causeofd,docprofiles.id
       FROM docforms   LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
     join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN reassessments ON pwdpinfos.id = reassessments.pwdpinfos_id 
      WHERE docprofiles.aboard = $user and docforms.doclname != 'vendor' and reassessments.mdfillform = '1' and reassessments.reassessreason = '2' GROUP BY docforms.pwdpinfos_id ORDER BY docforms.created_at DESC 
      ");

    $types = Type::select('id','name')->get();
    $natures = Nature::select('id','name')->get();
    $causes = Cause::select('id','name')->get();

    return view('dpregformviews.doctor.medre', compact('types', 'causes', 'natures', 'docforms'));
  }

  public function storecopy(Request $request)
  {
    $iid   = $request->pwdpinfos_id;
    $doc   = DB::select("SELECT id from docforms where pwdpinfos_id = '$iid'")[0]->id;
    $assid = DB::select("SELECT id from assessmentreports where pwdpinfos_id = '$iid'")[0]->id;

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
      'pwdpinfos_id' => '',
      'docprofile_id' => '',
      'boardnum' => '',
      'boarddate' => '',
      'board_id' => '',
    ]);
    
    $datafiles['reportimage'] = $request['reportimage'];
    $datafiles['reportfile']  = $request['reportfile'];
    $datafiles['reportfile2'] = $request['reportfile2'];
    $datafiles['attachment']  = $request['attachment'];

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
    if ($request->regdep == 'Not Disabled') {
      $datafiles['prosthisis'] = Null;
      $datafiles['typeofd']    = '10';
      $datafiles['natureofd']  = '72';
      $datafiles['causeofd']   = '174';
      $datafiles['mequip']     = NUll;
      if ($request->notDisRemarks == NULL) {
        return redirect()->back();
      } else {
        $notdisableRemark = $request['notDisRemarks'];
      }
    } else {
      $notdisableRemark = NULL;
    }

    $id = $doc;
    Docform::where('id', $id)->first()->update($datafiles);

    if ($request->remarks == null) {
      if ($request->regdep == 'Disabled') {
        Pcrdpno::updateOrCreate(['pwdpinfos_id' => $request['pwdpinfos_id']], [
          'pwdpinfos_id' => $request['pwdpinfos_id'],
          'board_id'     => $request['board_id'],
          'pcrdpno'      => 'PCRDP' . '/' . $request['dabtab'] . '/' . $request['distteh'] . '/' . $request['board'] . '-PB-' . $request['regn'],
          'dabtab'       => $request['dabtab'],
          'distteh'      => $request['distteh'],
          'board'        => $request['board'],
          'regn'         => $request['regn'],
        ]);
      }
      Reassessment::updateOrCreate(['pwdpinfos_id' => $request['pwdpinfos_id']], [
        'mdremarks'  => $request['reremarks'],
        'mdfillform' => $request['radiobutton'],
      ]);
    } 
    Assessmentreport::updateOrCreate(['id' => $assid], [
      'pwdpinfos_id' => $request['pwdpinfos_id'],
      'aprovince' => $request['province'],
      'adistrict' => $request['district'],
      'aboard' => $request['board_id'],
      'adate' => $request['adate'],
      'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-',
      'regb' => $request['regb'],
      'regn' => NULL,
      'regdep' => $request['regdep'],
      'regdepremarks' => $notdisableRemark,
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
      'cmdhqdate' => NULL,
      'vocationalmdate' => NULL,
      'technicalmdate' => NULL,
      'swofficerdate' => NULL,
    ]);

    return redirect()->route('reassessappoint.indexcopy');
  }

  public function create($id)
  {
    
    $user        = Auth::user()->board;
    $uid         = Auth::user()->id;
    $pwdpinfo    = Pwdpinfo::where('id', $id)->get();
    $docprofiles = Docprofile::where('aboard', $user)->get();
    $adate       = Appointment::where('pwdpinfos_id', $id)->get();
    $tl          = DB::select("SELECT * from tldatas where user_id='$uid' and board_id= '$user'");

    if (!$tl) {
      $tevta = '';
      $labor = '';
    } else {
      $tevta = DB::select("SELECT tevta from tldatas where user_id='$uid' and board_id= '$user'")[0]->tevta;
      $labor = DB::select("SELECT labor from tldatas where user_id='$uid' and board_id= '$user'")[0]->labor;
    }

    $board = DB::select("SELECT aboard from appointments where pwdpinfos_id = '$id'")[0]->aboard;
    $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1");
    
    try {
      $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
      $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
    } catch (\Exception $ex) {
      $regn0 = '000001';
    }

    try {
      $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
      $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
    } catch (\Exception $ex) {
      $regn1 = '000001';
    }

    $regb = DB::select("SELECT * from regbs where id = '$board'");
    $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
    $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
    $car  = mb_substr($name, 0, 1);
    
    if ($car == 'T') {
      $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
    } else {
      $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
    }

    if (empty($che)) {
      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
      $regn = max($regn0, $regn1);
    } else {
      $regdt = $che[0]->dabtab;
      $regbs = $che[0]->board;
      $regds = $che[0]->distteh;
      $regn2 = str_pad($che[0]->regn + 1, 6, 0, STR_PAD_LEFT);
      $regn = max($regn0, $regn1, $regn2);
    }

    return view('dpregformviews.doctor.docform', compact('regdt', 'regn', 'regds', 'regbs', 'pwdpinfo', 'adate', 'docprofiles', 'tevta', 'labor', 'id'));
  }

  public function oldfilecreate($id)
  {
    $user        = Auth::user()->board;
    $pwdpinfo    = Pwdpinfo::where('id', $id)->get();
    $adate       = Appointment::where('pwdpinfos_id', $id)->get();
    $docprofiles = Docprofile::where('aboard', $user)->get();

    return view('dpregformviews.doctor.docformvendor', compact('pwdpinfo', 'adate', 'docprofiles'));
  }
  
  public function oldfilestore(Request $request)
  {
    $data = $request->validate([
      'docfname' => '',
      'doclname' => '',
      'pmdc' => '',
      'docdate' => '',
      'prosthisis' => '',
      'mequip' => '',
      'mtreat' => '',
      'natureofd' => '',
      'natureofd' => '',
      'typeofd' => '',
      'causeofd' => '',
      'reportimage' => '',
      'reportfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
      'reportfile2' => 'file|mimes:pdf|max:2048',
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
    ]);

    $na = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';

    try {
      $check = DB::select("SELECT reportfile2 from docforms where reportfile2 = '$na'")[0]->reportfile2;
      return Redirect::back()->withErrors(['msg' => 'Certificate number duplicate']);
    } catch (\Exception $e) {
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
        $fileName2 = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';
        $datafiles['reportfile2'] = $fileName2;
        $request->file('reportfile2')->move(public_path('/verificationc/certificate/'), $fileName2);
      }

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
        'prosthisis' => $request['prosthisis'],
        'mequip' => $request['mequip'],
        'mtreat' => $request['mtreat'],
        'natureofd' => json_encode($request['natureofd']),
        'typeofd' => json_encode($request['typeofd']),
        'causeofd' => json_encode($request['causeofd']),
        'reportimage' => $request['reportimage'],
        'reportfile' => $datafiles['reportfile'],
        'reportfile2' => $datafiles['reportfile2'],
      ]);

      Vendor::insert([
        'pwdinfo_id' => $request['pwdpinfos_id'],
        'user_id' => Auth::user()->id,
        'board_id' => $request['board_id'],
        'all_doc_s' => $request['all_doc_s'],
        'DC' => $request['DC'],
        'AR' => $request['AR'],
        'Scan' => $request['Scan'],
        'Index' => $request['Index'],
        'Pic' => $request['Pic'],
        'CNIC_front' => $request['CNIC_front'],
        'CNIC_back' => $request['CNIC_back'],
        'Bcertificate' => $request['Bcerificate'],
        'pendingatdept' => $request['pendingatdept'],
        'remarks' => $request['remarks'],
      ]);

      return redirect()->route('appointment.oldfilesentry');
    }
  }

  public function oldfileedit(Request $request, $id)
  {
    $doc = DB::select("SELECT reportfile2, board_id from docforms where id = '$id'");
    return view('consultantdoc.consultantmr', compact('id', 'doc'));
  }

  public function oldfileeditcause(Request $request, $id)
  {
    $doc   = DB::select("SELECT * from docforms where id = '$id'");
    return view('consultantdoc.consultantmrcause', compact('id', 'doc'));
  }
  public function oldfileeditcausesform(Request $request, $id)
  {
    $doc   = DB::select("SELECT * from olddatas left join assessmentreports on assessmentreports.regnum = olddatas.certificate_no join docforms on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id where docforms.id = '$id'");
    return view('consultantdoc.consultantmrcausesform', compact('id', 'doc'));
  }

  public function oldfileupdate(Request $request, $id)
  {
    $this->validate($request, [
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
      'edit_vendordn' => '',
    ]);

    $input = $request->all();
    // dd($input);
    $input['edit_vendordn'] = Auth::user()->name;
    $user = Docform::find($id);
    $user->update($input);
    $aboard = $request->board_id;
    $new = Olddataflag::updateOrCreate(['pwdinfo_id'
      => $user->pwdpinfos_id], [
        'pwdinfo_id' => $user->pwdpinfos_id,
        'consultant' => DB::raw('consultant
      + 1'),
        'consultantdate' => date('Y-m-d'),
    ]);
    return redirect()->route('consultantdoc.consultantindex', compact('aboard'));
  }

  public function oldfilecause(Request $request)
  {
    $appointments = DB::table('pwdpinfos')
      
      ->leftjoin('qas', 'qas.pwdinfo_id', '=', 'pwdpinfos.id')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('docforms.board_id', '=', $request->aboard)
      ->Where(function ($query) {
        $query->where('docforms.causeofd', 'like', '%Not%')
          ->orwhere('docforms.causeofd', '=', '')
          ->orwhereNull('docforms.causeofd');
      })
      ->Where(function ($query) {
        $query->where('qas.DC', '=', 'Yes')
          ->orwhere('qas.all_doc_s', '=', 'Yes');
      })
      ->where('regdate', '<', '2021-10-01')
      ->where('docforms.docfname', '!=', 'Not Fill')
      ->paginate(10)->appends(request()->query());
    $aboard     = $request->aboard;
    $boards     = Mboard::select('id', 'name')->get();
    return view('consultantdoc.consultantcause', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function oldfilecausesform(Request $request)
  {
    $appointments = DB::table('pwdpinfos')
        ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
         ->join('olddatas', 'olddatas.certificate_no', '=', 'assessmentreports.regnum')
    ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
    ->where('docforms.board_id', '=', $request->aboard)
    ->where(function ($query) {
        $query->where('docforms.causeofd', 'like', '%Not%')
              ->orWhere('docforms.causeofd', '=', '')
              ->orWhereNull('docforms.causeofd');
    })
    ->whereNotIn('pwdpinfos.id', function($query) {
        $query->select('pwdinfo_id')
              ->from('qas');
    })
    ->where('docforms.docfname', '!=', 'Not Fill')
      ->paginate(10)->appends(request()->query());
      
    $aboard     = $request->aboard;
    $boards     = Mboard::select('id', 'name')->get();
    return view('consultantdoc.consultantcausesform', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function oldfileshowcausesearch(Request $request)
  {
    $search = $request->input('q');
    $appointments  = DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.causeofd', '=', 'Not Fill')
      ->where('docforms.docfname', '!=', 'Not Fill')
      ->where('pwdpinfos.cnic', '=', $search)
      ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards     = Mboard::select('id', 'name')->get();

    return view('consultantdoc.consultantcause', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function oldfileshowcasuetype(Request $request)
  {
    $search = $request->input('myselect');
    $appointments  = DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.causeofd', '=', 'Not Fill')
      ->where('docforms.docfname', '!=', 'Not Fill')
      ->where('docforms.typeofd', '=', $search)
      ->paginate(10)->appends(request()->query());

    $aboard     = $request->aboard;
    $boards     = Mboard::select('id', 'name')->get();

    return view('consultantdoc.consultantcause', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function oldfileshow(Request $request)
  { 
    $appointments = DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('docforms.id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2')
      ->where('docforms.board_id', '=', $request->aboard)
      ->Where('doclname', 'Not Fill')
      ->whereNotIn('pwdpinfos_id', function ($subquery) {
        $subquery->select('pwdpinfos_id')->from('assessmentreports');
      })
      ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards = Mboard::select('id', 'name')->get();

    return view('consultantdoc.consultantindex', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function oldfileshowsearch(Request $request)
  {
    $search = $request->input('q');
    $appointments = DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('docforms.id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.doclname', '=', 'Not Fill')
      ->whereNotIn('pwdpinfos_id', function ($subquery) {
        $subquery->select('pwdpinfos_id')->from('assessmentreports');
      })
      ->where('pwdpinfos.cnic', '=', $search)
      ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards = Mboard::select('id', 'name')->get();

    return view('consultantdoc.consultantindex', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function consultantdistrict()
  {
    return view('consultantdoc.consultantdistrict');
  }

  public function show()
  {
    $docforms    = Docform::select('docfname','doclname','pmdc', 'natureofd', 'typeofd', 'causeofd')->get();
    $typeofds    = Typeofd::select('id','name')->get();
    $natureofds  = Natureofd::select('id','name')->get();
    $causeofds   = Causeofd::select('id','name')->get();
    $provinces   = Province::select('id','name')->get();
    $districts   = Bdistrict::select('id','name')->get();
    $boards      = Mboard::select('id','name')->get();

    return view('dpregformviews.doctor.medreshow', compact('causeofds', 'natureofds', 'typeofds', 'docforms', 'provinces', 'districts', 'boards'));
  }

  public function index()
  {
    $user     = Auth::user()->id;
    $docforms = DB::select(DB::raw("SELECT * 
      FROM   docforms
      join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
      WHERE  
      pwdpinfos.user_id = '$user' 
      "));

    return view('dpregformviews.doctor.medre', compact('docforms'));
  }

  public function mbindex()
  {
    $user     = Auth::user()->board;
    // dd(auth()->user()->hasRole('Medical Board'));
    $docforms = DB::select("SELECT pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, 
          docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd ,docforms.causeofd,docprofiles.id
          FROM docforms   LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
          join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
          WHERE docprofiles.aboard = $user and docforms.doclname != 'vendor' and docforms.pwdpinfos_id not in (SELECT pwdpinfos_id FROM assessmentreports) ");
    // dd($docforms);

    $types    = Type::select('id','name')->get();
    $natures  = Nature::select('id','name')->get();
    $causes   = Cause::select('id','name')->get();
    return view('dpregformviews.doctor.medre', compact('types', 'causes', 'natures', 'docforms'));
  }

  public function oldfileeditmrar(Request $request, $id)
  {
    $doc   = DB::select("SELECT reportfile2, board_id, pwdpinfos_id from docforms where id = '$id'");
    $board = DB::select("SELECT board_id from docforms where id = '$id'")[0]->board_id;
    $regbs = DB::select("SELECT regd_id, name from regbs where id = '$board'");
    $regdt = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
    $name  = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
    $car   = mb_substr($name, 0, 1);
    if ($car == 'T') {
      $regds = DB::select("SELECT * from regds where name= '$regdt' and regdt_id like 'T%'");
    } else {
      $regds = DB::select("SELECT * from regds where name= '$regdt' and regdt_id like 'D%'");
    }

    return view('consultantdoc.consultantmrar', compact('id', 'doc', 'regbs', 'regds'));
  }

  public function oldfileeditumrar(Request $request, $id)
  {
    $doc   = DB::select("SELECT reportfile2, board_id, pwdpinfos_id, docdate, typeofd, causeofd, natureofd from docforms where pwdpinfos_id = '$id'");
    $asses = DB::select("SELECT fittowork, regn from assessmentreports where pwdpinfos_id = '$id'");
    $board = DB::select("SELECT board_id from docforms where pwdpinfos_id = '$id'")[0]->board_id;
    $regbs = DB::select("SELECT regd_id, name from regbs where id = '$board'");
    $regdt = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
    $name  = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
    $car   = mb_substr($name, 0, 1);
    if ($car == 'T') {
      $regds = DB::select("SELECT regdt_id from regds where name= '$regdt' and regdt_id like 'T%'");
    } else {
      $regds = DB::select("SELECT * from regds where name= '$regdt' and regdt_id like 'D%'");
    }

    return view('consultantdoc.consultantmraredit', compact('id', 'doc', 'regbs', 'regds', 'asses'));
  }

  public function oldfileupdatemrar(Request $request, $id)
  {

    $this->validate($request, [
      'docfname' => '',
      'doclname' => '',
      'pmdc' => '',
      'docdate' => '',
      'natureofd' => '',
      'typeofd' => '',
      'causeofd' => '',
    ]);

    $aboard = $request->board_id;
    $adistrict = DB::select("SELECT bdistrict_id from mboards where id='$aboard'")[0]->bdistrict_id;
    $aprovince = DB::select("SELECT province_id from bdistricts where id='$adistrict'")[0]->province_id;
    $newDate = date('Y-m-d', strtotime($request['docdate'] . ' + 5 years'));
    $board = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = $request->pwdpinfos_id");

    if (is_null($request['regn']) ) {

      $board = $request->board_id;
      try {
        $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1")[0]->regn;
        $pn = str_pad($che + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $pn = '000001';
      }
      try {
        $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn0 = '000001';
      }
      try {
        $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn1 = '000001';
      }

      $regn = max($regn1, $regn0, $pn);
      $regb = DB::select("SELECT * from regbs where id = '$board'");
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
      $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
      $car  = mb_substr($name, 0, 1);

      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }
      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
    } else {
      $regdt = $request['regdt'];
      $regbs = $request['regb'];
      $regds = $request['regd'];
      $regn = $request['regn'];
    }

    $na =  'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn;
    $checkPcrdp = Assessmentreport::where('regnum', '=', $na)->where('regnum', '!=', 'PCRDP///-PB-')->count();
    if ($checkPcrdp >= 1) {
        return redirect()->back()->with('status', 'PCRDP already exist in system, Contact to your coordinate team.');
    } else {
    $user = Docform::find($id);

    $user->update([
      'docfname' => $request['docfname'],
      'doclname' => $request['doclname'],
      'pmdc' => $request['pmdc'],
      'docdate' => $request['docdate'],
      'natureofd' => $request['natureofd'],
      'typeofd' => $request['typeofd'],
      'causeofd' => $request['causeofd'],
      'prosthisis' => NUll,
      'mequip' => NUll,
      'mtreat' => NUll,
      'updated_at' => Carbon::now(),
    ]);
    
    Assessmentreport::insert([
      'pwdpinfos_id' => $request['pwdpinfos_id'],
      'aprovince' => $aprovince,
      'adistrict' => $adistrict,
      'aboard' => $aboard,
      'adate' => $request['docdate'],
      'expdate' => $newDate,
      'regnum' => 'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn,
      'regb' => $regbs,
      'regn' => $regn,
      'regdep' => $request['regdep'],
      'fittowork' => $request['fittowork'],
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

    }
    return redirect()->route('consultantdoc.consultantindexqa', compact('aboard'));
  }
  
  public function oldfileupdatemrars(Request $request, $id)
  {
    $this->validate($request, [
      'docfname' => '',
      'doclname' => '',
      'pmdc' => '',
      'docdate' => '',
      'natureofd' => '',
      'typeofd' => '',
      'causeofd' => '',
    ]);

    if ($request->nsreason == '0') {
      $user = Docform::find($id);

      $user->update([
        'docfname' => $request['docfname'],
        'doclname' => $request['doclname'],
        'pmdc' => $request['pmdc'],
        'docdate' => $request['docdate'],
        'nsreason' => NULL,
        'natureofd' => $request['natureofd'],
        'typeofd' => $request['typeofd'],
        'causeofd' => $request['causeofd'],
        'prosthisis' => NUll,
        'mequip' => NUll,
        'mtreat' => NUll,
        'updated_at' => Carbon::now(),
      ]);

      $aboard    = $request->board_id;
      $adistrict = DB::select("SELECT bdistrict_id from mboards where id='$aboard'")[0]->bdistrict_id;
      $aprovince = DB::select("SELECT province_id from bdistricts where id='$adistrict'")[0]->province_id;
      $newDate   = date('Y-m-d', strtotime($request['docdate'] . ' + 5 years')); 
      $board     = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = $request->pwdpinfos_id");

      if (is_null($request['regn'])) {
        $board = $aboard;
        try {
          $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1")[0]->regn;
          $pn = str_pad($che + 1, 6, 0, STR_PAD_LEFT);
        } catch (\Exception $ex) {
          $pn = '000001';
        }
        try {
          $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
          $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
        } catch (\Exception $ex) {
          $regn0 = '000001';
        }

        try {
        $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn1 = '000001';
      }

      $regn = max($regn1, $regn0, $pn);
      $regb = DB::select("SELECT * from regbs where id = '$board'");
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
      $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
      $car  = mb_substr($name, 0, 1);
      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }
      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
    } else {
      $regdt = $request['regdt'];
      $regbs = $request['regb'];
      $regds = $request['regd'];
      $regn  = $request['regn'];
    }
      Assessmentreport::insert([
        'pwdpinfos_id' => $request['pwdpinfos_id'],
        'aprovince' => $aprovince,
        'adistrict' => $adistrict,
        'aboard' => $aboard,
        'adate' => $request['docdate'],
        'expdate' => $newDate,
        'regnum' => 'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn,
        'regb' => $regbs,
        'regn' => $regn,
        'regdep' => $request['regdep'],
        'fittowork' => $request['fittowork'],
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
    } else {
      $user = Docform::find($id);
      $user->update([
        'docfname' => $request['docfname'],
        'doclname' => $request['doclname'],
        'pmdc' => $request['pmdc'],
        'docdate' => $request['docdate'],
        'nsreason' => $request['nsreason'],
        'natureofd' => $request['natureofd'],
        'typeofd' => $request['typeofd'],
        'causeofd' => $request['causeofd'],
        'prosthisis' => NUll,
        'mequip' => NUll,
        'mtreat' => NUll,
        'updated_at' => Carbon::now(),
      ]);
    }

    $new = Olddataflag::updateOrCreate(['pwdinfo_id'
    => $request['pwdpinfos_id']], [
      'pwdinfo_id' => $request['pwdpinfos_id'],
      'consultant' => DB::raw('vendor + 1'),
      'consultantdate' => date('Y-m-d'),
    ]);

    if ($request->current < $request->last) {
      $cu =  $request->current + '1';
      $c  = '&page=' . $cu;
      $p  = '&page=' . $request->current;
      $re = str_replace($p, $c, $request->url);

      return redirect($re);
    } else {
      return redirect('consultantdoc/consultantdistrictqas');
    }
  }

  public function oldfileeditupdatemrar(Request $request, $id)
  {
    $newDate = date('Y-m-d', strtotime($request['docdate'] . ' + 5 years'));
    Docform::updateOrCreate(['pwdpinfos_id' => $id], [
      'docfname' => $request['docfname'],
      'doclname' => $request['doclname'],
      'pmdc' => $request['pmdc'],
      'docdate' => $request['docdate'],
      'natureofd' => $request['natureofd'],
      'typeofd' => $request['typeofd'],
      'causeofd' => $request['causeofd'],
    ]);
    $board = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = $id");

    if (empty($board)) {
      $use = auth()->user()->id;
      $olddata = DB::table('bdolds')->where('user_id', $use)->first();
      $board = $olddata->board;
      try {
        $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1")[0]->regn;
        $pn = str_pad($che + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $pn = '000001';
      }
      try {
        $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn0 = '000001';
      }
      try {

        $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
        $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
      } catch (\Exception $ex) {
        $regn1 = '000001';
      }

      $regn = max($regn1, $regn0, $pn);
      $regb = DB::select("SELECT * from regbs where id = '$board'");
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
      $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
      $car  = mb_substr($name, 0, 1);
      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }
      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
    } else {
      $regdt = $request['regdt'];
      $regbs = $request['regb'];
      $regds = $request['regd'];
      $regn = $request['regn'];
    }
    Assessmentreport::updateOrCreate(['pwdpinfos_id' => $id], [
      'adate' => $request['docdate'],
      'expdate' => $newDate,
      'regnum' => 'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn,
      'regb' => $regbs,
      'regn' => $regn,
      'regdep' => $request['regdep'],
      'fittowork' => $request['fittowork'],
    ]);

    $new = Olddataflag::updateOrCreate(['pwdinfo_id'
    => $id], [
      'pwdinfo_id' => $id,
      'consultant' => DB::raw('consultant
   + 1'),
      'consultantdate' => date('Y-m-d'),
    ]);

    return redirect()->route('consultantdoc.consultantindexeditqa', compact('aboard'));
  }

  public function consultantdate()
  {
    $appointments = DB::select("SELECT docforms.id ,pwdpinfos.image,pwdpinfos.cnic,pwdpinfos.firstname,pwdpinfos.lastname,docforms.board_id,docforms.reportfile,docforms.reportfile2
      from pwdpinfos left join docforms on pwdpinfos.id = docforms.pwdpinfos_id where docforms.docfname = 'Kareema Zulfiqar' and  docforms.doclname = 'vendor'
      ");
    $boards = Mboard::select('id', 'name')->get();
    return view('consultantdoc.consultantdate', compact('appointments', 'boards'));
  }

  public function oldfileeditdate($id)
  {
    $doc = DB::select("SELECT reportfile2, board_id, docdate from docforms where id = '$id'");
    return view('consultantdoc.consultantedit', compact('id', 'doc'));
  }

  public function oldfileupdatedate($id, Request $request)
  {
    $user = Docform::find($id);
    $user->update([
      'docdate' => $request['docdate'],
    ]);

    return redirect()->route('consultantdate');
  }

  public function store(Request $request)
  {
    try {
      // Start the transaction
      DB::beginTransaction();
      
      // Validate the input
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
              'causeofdreason' => '',
              'suggestcause' => '',
              'remarks' => '',
              'attachment' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
              'reportimage' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
              'reportfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
              'reportfile2' => '',
          ]);
  // dd($datafiles);
          // Handle optional fields
          $datafiles['causeofdreason'] = $request->causeofdreason ?? NULL;
          $datafiles['reportimage'] = $request['reportimage'];
          $datafiles['reportfile'] = $request['reportfile'];
          $datafiles['reportfile2'] = $request['reportfile2'];
          $datafiles['attachment'] = $request['attachment'];
          
          // Generate PCRDP number and check for uniqueness
          $numPcrdp = 'PCRDP' . '/' . $request['dabtab'] . '/' . $request['distteh'] . '/' . $request['board'] . '-PB-' . $request['regn'];
          $checkPcrdpNo = Pcrdpno::where('pcrdpno', $numPcrdp)->count();
          // dd($checkPcrdpNo);
          if ($checkPcrdpNo > 0) {
              return redirect()->back();
          } else {
              // Handle file uploads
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
          // dd($request->all());
  
              if ($request->hasfile('attachment')) {
                  $filename = time() . $request->file('attachment')->getClientOriginalName();
                  $datafiles['attachment'] = $filename;
                  $request->file('attachment')->move('referralcases/', $filename);
              }
  
              // Insert into Pcrdpno if regdep is 'Disabled'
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
              // Handle 'Not Disabled' case
              if ($request->regdep == 'Not Disabled') {
                  if ($request->notDisRemarks == NULL) {
                      return redirect()->back();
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
              // Insert into Docform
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
                  'causeofdreason' => $datafiles['causeofdreason'],
                  'suggestcause' => $request['suggestcause'],
                  'remarks' => $request['remarks'],
                  'attachment' => $datafiles['attachment'],
                  'reportimage' => $datafiles['reportimage'],
                  'reportfile' => $datafiles['reportfile'],
                  'reportfile2' => $datafiles['reportfile2'],
              ]);
  
              // Insert into Assessmentreport
              Assessmentreport::insert([
                  'pwdpinfos_id' => $request['pwdpinfos_id'],
                  'aprovince' => $request['province'],
                  'adistrict' => $request['district'],
                  'aboard' => $request['board_id'],
                  'adate' => $request['adate'],
                  'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-',
                  'regb' => $request['regb'],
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
              DB::commit();
              $id = $request['pwdpinfos_id'];

              if (auth()->user()->hasRole('thqswo')) {
                if ($request->regdep == 'Not Disabled') {
                  return redirect()->back()->with('success', 'Your data is successfully submitted and user is not disabled.');
                }
                $redirectUrl = "/thqassessmentreport/editverifythq/{$id}";
                return LaravelRedirect::to($redirectUrl);
              }
  
              return redirect()->route('appointment.aindex');
          }
      } catch (\Exception $e) {
          DB::rollBack();
          \Log::error('Error inserting data: ' . $e->getMessage());
          return redirect()->back()->withErrors(['error' => 'There was an error processing your request. Please try again.'.$e->getMessage()]);
      }
  }
  
  public function refercases()
  {
    $user = Auth::user()->board;
    $i    = auth()->user()->id;
    $typ  = DB::table('pacs')->where('user_id', '=', $i)->select('typeofd')->first();
    $ty   = json_decode($typ->typeofd);
    $doc  = DB::table('pwdpinfos')->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('docprofiles', 'docprofiles.id', '=', 'docforms.docprofile_id')
      ->wherein('docforms.typeofd', $ty[0])
      ->where('docforms.remarks', '!=', '')
      ->where('docforms.pac_id', '=', NULL)
      ->get();

    $types      = Type::select('id','name')->get();
    $natures    = Nature::select('id','name')->get();
    $causes     = Cause::select('id','name')->get();
  
    return view('dpregformviews.doctor.referralform', compact('types', 'causes', 'natures', 'doc', 'user'));
  }

  public function referCaseAgain()
  {
    $id = auth()->user()->id;
    $z = DB::select("SELECT typeofd FROM pacs WHERE user_id= $id");
    $ii = json_decode($z[0]->typeofd);
    $arra = implode("','", $ii[0]);
    $doc = DB::select("SELECT docforms.id, docforms.pac_approval, docforms.pacremarks,docforms.remarks, pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd , docforms.causeofd
       FROM docforms   LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
       join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
       WHERE docforms.typeofd IN ('" . $arra . "') and (docforms.pac_approval = '0')
      ");
    $types = Type::select('id','name')->get();
    $natures = Nature::select('id','name')->get();
    $causes = Cause::select('id','name')->get();
    return view('dpregformviews.doctor.referralform', compact('types', 'causes', 'natures', 'doc'));
  }

  public function referralcaseupdate(Request $request, $id)
  {
    $current_date_time = \Carbon\Carbon::now()->toDateTimeString();
    if ($request->checkdisable == 'notdisabled') {
      $null = NULL;
      $user = Docform::find($id);
      $user->update([
        'typeofd' => 10,
        'causeofd' => 174,
        'natureofd' => 72,
        'mequip' => 44,
        'prosthisis' => 13,
        'mtreat' => 'Not Disabled',
        'pac_id' => auth()->user()->id,
        'pac_approval' => 1,
        'updated_at' => $current_date_time,
      ]);
      $as[0] = Assessmentreport::where('pwdpinfos_id', $user->pwdpinfos_id)->select('id')->first();
      $assessmentreports = Assessmentreport::find($as[0]->id);
      $assessmentreports->adate = $null;
      $assessmentreports->regnum = 'PCRDP///-PB-';
      $assessmentreports->regb = $null;
      $assessmentreports->regn = $null;
      $assessmentreports->regdep = 'Not Disabled';
      $assessmentreports->regdepremarks = $request->notdisableRemark;
      $assessmentreports->fittowork = 'Yes';
      $assessmentreports->prosthesis = $null;
      $assessmentreports->dtraining = $null;
      $assessmentreports->equipment = $null;
      $assessmentreports->mtreatment = $null;
      $assessmentreports->cmdhq = $null;
      $assessmentreports->cmdhqverified = $null;
      $assessmentreports->reasoncmdhq = $null;
      $assessmentreports->technicalm = $null;
      $assessmentreports->technicalmverified = $null;
      $assessmentreports->reasontechnicalm = $null;
      $assessmentreports->vocationalm = $null;
      $assessmentreports->vocationalmverified = $null;
      $assessmentreports->reasonvocationalm = $null;
      $assessmentreports->swofficer = $null;
      $assessmentreports->swofficerverified = $null;
      $assessmentreports->reasonswofficer = $null;
      $assessmentreports->updatestatus = 'Not Disabled';
      $assessmentreports->updated_at = $current_date_time;
      $assessmentreports->update();
      return redirect()->route('pacdashboard');
    } else {
      $this->validate($request, [
        'docfname' => '',
        'doclname' => '',
        'pmdc' => '',
        'docdate' => '',
        'suggestcause' => '',
        'prosthisis' => '',
        'mequip' => 'required',
        'mtreat' => 'required',
        'natureofd' => 'required',
        'typeofd' => '',
        'causeofd' => 'required',
        'pacremarks' => 'required',
        'attachment' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
      ]);
      $cases = Docform::find($id);
      $cases->docfname = $request->input('docfname');
      $cases->doclname = '';
      $cases->pac_id = auth()->user()->id;
      $cases->pac_approval = '1';
      $cases->pmdc = $request->input('pmdc');
      $cases->docdate = $request->input('docdate');
      $cases->natureofd = $request->input('natureofd');
      $cases->typeofd = $request->input('typeofd');
      $cases->causeofd = $request->input('causeofd');
      $cases->suggestcause = $request->input('suggestcause');
      $cases->pacremarks = $request->input('pacremarks');
      $cases->prosthisis = $request->input('prosthisis');
      $cases->mequip = $request->input('mequip');
      $cases->mtreat = $request->input('mtreat');
      $cases->updated_at = $current_date_time;
      $cases->update();
      return redirect()->route('pacdashboard');
    }
  }

  public function saverefferal(Request $request, $id)
  {
    $refer = Docform::find($id);
    $refer->remark = $request->input('remark');
    $refer->attachment = $request->input('attachment');
    $refer->update();
    return redirect()->back()->with('status', 'Referral Case Forwarded Successfully');
  }

  public function sortforcause(Request $request)
  {
    $sort = $request->input('typesort');
    $user = Auth::user()->board;
    $docforms = DB::select("SELECT docforms.id, docforms.pac_approval, docforms.pacremarks,docforms.remarks,
      pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd , docforms.causeofd , appointments.aboard, docforms.pactyperemarks
      ,docforms.board_id, docforms.causeofd,docforms.suggestcause

      FROM docforms   
      LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
      LEft join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
      LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id 
      WHERE (appointments.aboard = $user and docforms.typeofd = '$sort' and docforms.causeofd not in ('229','230','231','232','233','234','235','236','237') 
      and pac_id IS NOT NULL )
      ");

    $types = Type::select('id','name')->get();
    $natures = Nature::select('id','name')->get();
    $causes = Cause::select('id','name')->get();
  
    return view('dpregformviews.doctor.sortcausesolved', compact(
      'sort',
      'types',
      'causes',
      'natures',
      'docforms',
      'user'
    ));
  }

  public function sort(Request $request)
  {
    $sort = $request->input('typesort');
    $user = Auth::user()->board;
    $docforms = DB::select("SELECT docforms.id, docforms.pac_approval, docforms.pacremarks,docforms.remarks, pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd , docforms.causeofd
       FROM docforms   LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
       join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
       WHERE  docforms.pacremarks != ''
      ");

    $types = Type::select('id','name')->get();
    $natures = Nature::select('id','name')->get();
    $causes = Cause::select('id','name')->get();

    return view('dpregformviews.doctor.pacsolved', compact('sort', 'types', 'causes', 'natures', 'docforms', 'user'));
  }

  public function pacsolvedcases(Request $request)
  {
    $user = Auth::user()->board;
    $docforms = DB::select("SELECT docforms.id, docforms.pac_approval, docforms.pacremarks,docforms.remarks, pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd, docforms.causeofd , appointments.aboard

      FROM docforms   
      LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
      LEft join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
      LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id 

      WHERE  docforms.pacremarks != ''
      And appointments.aboard = $user
      ");

    $types = Type::select('id','name')->get();
    $natures = Nature::select('id','name')->get();
    $causes = Cause::select('id','name')->get();

    return view('dpregformviews.doctor.pacsolvedreport', compact('types', 'causes', 'natures', 'docforms', 'user'));
  }

  public function pac_approval_update($id)
  {
    $product = DB::table('docforms')->select('pac_approval')->where('id', '=', $id)->first();
    if ($product->pac_approval == '1') {
      $pac_approval = '0';
    } else {
      $pac_approval = '1';
    }
    $values = array('pac_approval' => $pac_approval);
    DB::table('docforms')->where('id', $id)->update($values);
    return redirect()->back();
  }

  public function consultantdistrictqa()
  {
    return view('consultantdoc.consultantdistrictqa');
  }

  public function consultantdistrictqas()
  {  
    return view('consultantdoc.consultantdistrictqas');
  }

  public function consultanteditqa()
  {
    return view('consultantdoc.consultanteditqa');
  }

  public function oldfileshowqa(Request $request)
  {
    $appointments =  DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->rightjoin('qas', 'pwdpinfos.id', '=', 'pwdinfo_id')

      ->select('docforms.id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2', 'qas.DC', 'qas.all_doc_S', 'qas.AR', 'qas.Scan')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.typeofd', 'like', '%Not%')
      ->whereNotIn('pwdpinfos_id', function ($subquery) {
        $subquery->select('pwdpinfos_id')->from('assessmentreports');
      })
      ->Where(function ($query) {
        $query->where('qas.all_doc_S', '=', 'YES')
          ->orwhere([['qas.DC', '=', 'Yes'], ['qas.AR', '=', 'Yes'], ['qas.Scan', '=', 'Yes']]);
      })

      ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards = Mboard::select('id','name')->get();

    return view('consultantdoc.consultantindexqa', compact('aboard', 'appointments', 'boards'));
  }

  public function oldfileshowqas(Request $request)
  {
    $docforms =  DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->rightjoin('qas', 'pwdpinfos.id', '=', 'pwdinfo_id')
      ->rightjoin('regbs', 'regbs.id', '=', 'docforms.board_id')
      ->rightjoin('regds', 'regbs.regd_id', 'regds.name')

      ->select('docforms.id', 'docforms.pwdpinfos_id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2', 'qas.DC', 'qas.all_doc_S', 'qas.AR', 'qas.Scan', 'regbs.id as bsid', 'regbs.name as bsname', 'regbs.regd_id', 'regds.name as dsna', 'regds.regdt_id as dsdt')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.doclname', '=', 'Not Fill')
      ->wherenull('docforms.nsreason')
      ->Where(function ($query) {
        $query->where('qas.all_doc_S', '=', 'YES')
          ->orwhere([['qas.DC', '=', 'Yes'], ['qas.AR', '=', 'Yes'], ['qas.Scan', '=', 'Yes']]);
      })

      ->paginate(1)->appends(request()->query());

    $lasr = $docforms->lastPage();
    $url = url()->full();
    $cpage = $docforms->currentPage();

    $aboard = $request->aboard;
    return view('consultantdoc.consultantmrars', compact('aboard', 'docforms', 'lasr', 'url', 'cpage'));
  }

  public function oldfileshoweditqa(Request $request)
  {
    $user = Auth::user()->name;
    $appointments =  DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->rightjoin('qas', 'pwdpinfos.id', '=', 'pwdinfo_id')

      ->select('docforms.id', 'docforms.pwdpinfos_id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2', 'qas.DC', 'qas.all_doc_S', 'qas.AR', 'qas.Scan')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.docfname', '=', $user)
      ->Where(function ($query) {
        $query->where('qas.all_doc_S', '=', 'YES')
          ->orwhere([['qas.DC', '=', 'Yes'], ['qas.AR', '=', 'Yes'], ['qas.Scan', '=', 'Yes']]);
      })->orderBy('docforms.updated_at', 'DESC')

      ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards = Mboard::select('id','name')->get();
    return view('consultantdoc.consultantindexeditqa', compact('aboard', 'appointments', 'docforms', 'boards'));
  }

  public function oldfileshowqasearch(Request $request)
  {
    $search = $request->input('q');
    $appointments =  DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->rightjoin('qas', 'pwdpinfos.id', '=', 'pwdinfo_id')
      ->select('docforms.id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2', 'qas.DC', 'qas.all_doc_S', 'qas.AR', 'qas.Scan')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.doclname', '=', 'Not Fill')
      ->whereNotIn('pwdpinfos_id', function ($subquery) {
        $subquery->select('pwdpinfos_id')->from('assessmentreports');
      })
      ->where('pwdpinfos.cnic', '=', $search)
      ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards = Mboard::select('id','name')->get();
    return view('consultantdoc.consultantindexqa', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function oldfileshowqaeditsearch(Request $request)
  {
    $search = $request->input('q');
    $user = Auth::user()->name;
    $appointments =  DB::table('pwdpinfos')
      ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->rightjoin('qas', 'pwdpinfos.id', '=', 'pwdinfo_id')

      ->select('docforms.id', 'docforms.pwdpinfos_id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2', 'qas.DC', 'qas.all_doc_S', 'qas.AR', 'qas.Scan')
      ->where('docforms.board_id', '=', $request->aboard)
      ->where('docforms.docfname', '=', $user)
      ->where('pwdpinfos.cnic', '=', $search)
      ->Where(function ($query) {
        $query->where('qas.all_doc_S', '=', 'YES')
          ->orwhere([['qas.DC', '=', 'Yes'], ['qas.AR', '=', 'Yes'], ['qas.Scan', '=', 'Yes']]);
      })

      ->paginate(10)->appends(request()->query());

    $aboard = $request->aboard;
    $boards = Mboard::select('id','name')->get();
    return view('consultantdoc.consultantindexeditqa', compact('aboard', 'appointments', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function referralcreate($id)
  {
    $user = Auth::user()->board;
    $pwdpinfo = Pwdpinfo::where('id', $id)->get();
    $docprofiles = Docprofile::where('aboard', $user)->get();
    $adate = Appointment::where('pwdpinfos_id', $id)->get();
    $docformCheck = docform::where('pwdpinfos_id', $id)->count();

    return view('dpregformviews.doctor.refarral', compact('pwdpinfo', 'adate', 'docprofiles', 'id', 'docformCheck'));
  }

  public function referralstorecopy(Request $request)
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
      'attachment' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf',
    ]);

    $datafiles['attachment'] = $request['attachment'];

    if ($request->hasfile('attachment')) {
      $filename = time() . $request->file('attachment')->getClientOriginalName();
      $datafiles['attachment'] = $filename;
      $request->file('attachment')->move('referralcases/', $filename);
    }

    RDocform::insert([
      'pwdpinfos_id' => $request['pwdpinfos_id'],
      'docprofile_id' => $request['docprofile_id'],
      'boardnum' => $request['boardnum'],
      'boarddate' => $request['boarddate'],
      'board_id' => $request['board_id'],
      'docfname' => $request['docfname'],
      'doclname' => $request['doclname'],
      'pmdc' => $request['pmdc'],
      'docdate' => $request['docdate'],
      'prosthisis' => $request['prosthisis'],
      'mequip' => $request['mequip'],
      'mtreat' => $request['mtreat'],
      'natureofd' => $request['natureofd'],
      'typeofd' => $request['typeofd'],
      'causeofd' => $request['causeofd'],
      'suggestcause' => $request['suggestcause'],
      'remarks' => $request['remarks'],
      'attachment' => $datafiles['attachment'],
    ]);

    return redirect('/reassa/indexcopy');
  }

  public function referralstore(Request $request)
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
      'attachment' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf',
    ]);

    $datafiles['attachment'] = $request['attachment'];
    if ($request->hasfile('attachment')) {
      $filename = time() . $request->file('attachment')->getClientOriginalName();
      $datafiles['attachment'] = $filename;
      $request->file('attachment')->move('referralcases/', $filename);
    }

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
      'prosthisis' => $request['prosthisis'],
      'mequip' => $request['mequip'],
      'mtreat' => $request['mtreat'],
      'natureofd' => $request['natureofd'],
      'typeofd' => $request['typeofd'],
      'causeofd' => $request['causeofd'],
      'suggestcause' => $request['suggestcause'],
      'remarks' => $request['remarks'],
      'attachment' => $datafiles['attachment'],
    ]);

    return redirect()->route('appointment.aindex');
  }

  public function consultantstatus()
  {
    $curr = date('Y-m-d');
    $name = Auth::user()->name;
    $total = DB::select("SELECT count(distinct pwdpinfos_id) as cid  from docforms where docfname = '$name'")[0]->cid;
    $today = DB::select("SELECT count(distinct pwdpinfos_id) as cid  from docforms where docfname = '$name' and updated_at like '$curr%'")[0]->cid;
    $edid = DB::select("SELECT count(distinct pwdpinfos_id) as cid  from docforms where edit_vendordn = '$name'")[0]->cid;

    return view('consultantdoc.consultantstatus', compact('total', 'today', 'edid'));
  }

  public function listmedrep(Request $request)
  {
    $i = 0;
    $board = $request->board;
    $userDistrict = auth()->user()->district;
    $data = Assessmentreport::orderBy('assessmentreports.id', 'DESC')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('users', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('assessmentreports.aboard', '=',  auth()->user()->board)
      ->where('assessmentreports.regdep', '=', 'Disabled')
      ->where('assessmentreports.regn', NULL)
      ->where('assessmentreports.updatestatus', NULL)
      ->select('assessmentreports.*', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.typeofd as ty', 'docforms.causeofd as cd', 'docforms.natureofd as nd', 'assessmentreports.fittowork as fit', 'docforms.id as doc_id', 'pwdpinfos.id as pwdp_id')

      ->paginate(10);

    return view('MedicalBoard.updateMB', compact('data', 'i', 'userDistrict', 'board'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sortlistMBbyboard(Request $request)
  {
    $i = 0;
    $board = $request->board;
    $userDistrict = auth()->user()->district;
    $data = Assessmentreport::orderBy('assessmentreports.id', 'DESC')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('assessmentreports.adistrict', '=', $userDistrict)
      ->where('assessmentreports.aboard', '=', $board)
      ->where('assessmentreports.regn', NULL)
      ->where('assessmentreports.regdep', '=', 'Disabled')
      ->where('assessmentreports.vocationalmverified', '=', 'Yes')
      ->where('assessmentreports.technicalmverified', '=', 'Yes')
      ->where('assessmentreports.updatestatus', NULL)
      ->select('assessmentreports.*', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.typeofd as ty', 'docforms.causeofd as cd', 'docforms.natureofd as nd', 'assessmentreports.fittowork as fit', 'docforms.id as doc_id', 'pwdpinfos.id as pwdp_id')
      ->paginate(10);

    return view('MedicalBoard.updateMB', compact('data', 'i', 'userDistrict', 'board'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sortMBbycnic(Request $request)
  {
    $i = 0;
    $board = $request->board;
    $userDistrict = auth()->user()->district;
    $data = Assessmentreport::orderBy('assessmentreports.id', 'DESC')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('users', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('assessmentreports.aboard', '=',  auth()->user()->board)
      ->where('assessmentreports.regdep', '=', 'Disabled')
      ->where('assessmentreports.regn', NULL)
      ->where('assessmentreports.updatestatus', NULL)
      ->where('pwdpinfos.cnic', '=', $request->q)
      ->select('assessmentreports.*', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.typeofd as ty', 'docforms.causeofd as cd', 'docforms.natureofd as nd', 'assessmentreports.fittowork as fit', 'docforms.id as doc_id', 'pwdpinfos.id as pwdp_id')

      ->paginate(10);

    return view('MedicalBoard.updateMB', compact('data', 'i', 'board', 'userDistrict'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function updatembstatus($id)
  {
    $doc = Docform::where('pwdpinfos_id', $id)->select('*')->get();
    $assessmentreports = Assessmentreport::where('pwdpinfos_id', $id)->select('*')->get();

    return view('MedicalBoard.updateuserMB', compact('id', 'doc', 'assessmentreports'));
  }

  public function oldfilecausesingle(Request $request)
  {
    $appointments = DB::table('pwdpinfos')
   
      ->leftjoin('qas', 'qas.pwdinfo_id', '=', 'pwdpinfos.id')
         ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('docforms.board_id', '=', $request->aboard)
      ->Where(function ($query) {
        $query->where('docforms.causeofd', 'like', '%Not%')
          ->orwhere('docforms.causeofd', '=', '')
          ->orwhereNull('docforms.causeofd');
      })
      ->where('docforms.docfname', '!=', 'Not Fill')
      ->Where(function ($query) {
        $query->where('qas.DC', '=', 'Yes')
          ->orwhere('qas.all_doc_s', '=', 'Yes');
      })
      ->where('regdate', '<', '2021-10-01')
    ->Where(function ($query) {
        $query->where('nsreason', '=', '0')
          ->orwhere('nsreason', NULL);
      })
      ->paginate(1)->appends(request()->query());
 
    $lasr = $appointments->lastPage();
    $url = url()->full();
    $cpage = $appointments->currentPage();
    $aboard = $request->aboard;

    return view('consultantdoc.consultantmrcausesingle', compact('aboard', 'appointments', 'lasr', 'url', 'cpage'));
  }
  
  public function oldfileupdatesingle(Request $request, $id)
  {
    $this->validate($request, [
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
      'edit_vendordn' => '',
      'nsreason' => '',
    ]);

    $user = Docform::find($id);
    $user->update([
      'edit_vendordn' => Auth::user()->name,
      'nsreason' => $request['nsreason'],
      'causeofd' => $request['causeofd'],
      'updated_at' => Carbon::now(),
    ]);

    $new = Olddataflag::updateOrCreate(['pwdinfo_id'
    => $user->pwdpinfos_id], [
      'pwdinfo_id' => $user->pwdpinfos_id,
      'consultant' => DB::raw('consultant
    + 1'),
      'consultantdate' => date('Y-m-d'),
    ]);

    $aboard = $request->board_id;
    if ($request->current < $request->last) {
      $cu =  $request->current + '1';
      $c = '&page=' . $cu;
      $p = '&page=' . $request->current;
      $re = str_replace($p, $c, $request->url);

      return redirect($re);
    } else {
      return redirect('consultantdoc/consultantcausesingle');
    }
  }

  public function completemedrep(Request $request)
  {
    $i = 0;
    $board = $request->board;
    $userDistrict = auth()->user()->district;

    $data = Assessmentreport::orderBy('assessmentreports.id', 'DESC')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('users', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('assessmentreports.aboard', '=',  auth()->user()->board)
      ->where('assessmentreports.regn', NULL)
      ->where('assessmentreports.updatestatus', '!=', NULL)
      ->select('assessmentreports.*', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.typeofd as ty', 'docforms.causeofd as cd', 'docforms.natureofd as nd', 'assessmentreports.fittowork as fit', 'docforms.id as doc_id', 'pwdpinfos.id as pwdp_id', 'assessmentreports.updatestatus as status')

      ->paginate(10);

    return view('MedicalBoard.complistMB', compact('data', 'i', 'userDistrict', 'board'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sortcomplistMBbyboard(Request $request)
  {
    $i = 0;
    $board = $request->board;
    $userDistrict = auth()->user()->district;

    $data = Assessmentreport::orderBy('assessmentreports.id', 'DESC')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('assessmentreports.adistrict', '=', $userDistrict)
      ->where('assessmentreports.aboard', '=', $board)
      ->where('assessmentreports.regn', NULL)
      ->where('assessmentreports.updatestatus', '!=', NULL)
      ->select('assessmentreports.*', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.typeofd as ty', 'docforms.causeofd as cd', 'docforms.natureofd as nd', 'assessmentreports.fittowork as fit', 'docforms.id as doc_id', 'pwdpinfos.id as pwdp_id')

      ->paginate(10);

    return view('MedicalBoard.complistMB', compact('data', 'i', 'userDistrict', 'board'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sortcompMBbycnic(Request $request)
  {
    $i = 0;
    $board = $request->board;
    $userDistrict = auth()->user()->district;

    $data = Assessmentreport::orderBy('assessmentreports.id', 'DESC')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('users', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->where('assessmentreports.aboard', '=',  auth()->user()->board)
      ->where('assessmentreports.regn', NULL)
      ->where('assessmentreports.updatestatus', '!=', NULL)
      ->where('pwdpinfos.cnic', '=', $request->q)

      ->select('assessmentreports.*', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.typeofd as ty', 'docforms.causeofd as cd', 'docforms.natureofd as nd', 'assessmentreports.fittowork as fit', 'docforms.id as doc_id', 'pwdpinfos.id as pwdp_id', 'assessmentreports.updatestatus as status')

      ->paginate(10);

    return view('MedicalBoard.complistMB', compact('data', 'i', 'board', 'userDistrict'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function saveuserMB(Request $request)
  {
    $data = request()->validate([
      'id' => 'required',
      'updatestatus' => 'required',
      'typeofd' => 'required',
      'causeofd' => 'required',
      'natureofd' => 'required',
      'reportimage' => '',
      'reportfile' => '',
      'fittowork' => '',
      'notdisabled' => '',
      'notdisableRemark' => ''
    ]);

    if ($request->notdisabled == 'Not Disabled') {
      $data = request()->validate([
        'notdisableRemark' => 'required'
      ]);

      $null = NULL;
      $doc[0] = Docform::where('pwdpinfos_id', $request->id)->select('id')->first();
      $docforms = Docform::find($doc[0]->id);
      $docforms->typeofd   = 10;
      $docforms->causeofd  = 174;
      $docforms->natureofd = 72;
      $docforms->reportimage = $null;
      $docforms->reportfile = $null;
      $docforms->update();
      $as[0] = Assessmentreport::where('pwdpinfos_id', $request->id)->select('id')->first();
      $assessmentreports = Assessmentreport::find($as[0]->id);
      $assessmentreports->adate = $null;
      $assessmentreports->regnum = 'PCRDP///-PB-';
      $assessmentreports->regb = $null;
      $assessmentreports->regn = $null;
      $assessmentreports->regdep = 'Not Disabled';
      $assessmentreports->regdepremarks = $request->notdisableRemark;
      $assessmentreports->fittowork = 'Yes';
      $assessmentreports->prosthesis = $null;
      $assessmentreports->dtraining = $null;
      $assessmentreports->equipment = $null;
      $assessmentreports->mtreatment = $null;
      $assessmentreports->cmdhq = $null;
      $assessmentreports->cmdhqverified = $null;
      $assessmentreports->reasoncmdhq = $null;
      $assessmentreports->technicalm = $null;
      $assessmentreports->technicalmverified = $null;
      $assessmentreports->reasontechnicalm = $null;
      $assessmentreports->vocationalm = $null;
      $assessmentreports->vocationalmverified = $null;
      $assessmentreports->reasonvocationalm = $null;
      $assessmentreports->swofficer = $null;
      $assessmentreports->swofficerverified = $null;
      $assessmentreports->reasonswofficer = $null;
      $assessmentreports->updatestatus = 'Not Disabled';
      $assessmentreports->update();
    } else {
      $doc[0] = Docform::where('pwdpinfos_id', $request->id)->select('id', 'reportimage', 'reportfile')->first();
      $docforms = Docform::find($doc[0]->id);
      $docforms->typeofd = $request->typeofd;
      $docforms->causeofd = $request->causeofd;
      $docforms->natureofd = $request->natureofd;
      if (!empty($request->reportimage)) {
        if ($request->hasFile('reportimage')) {
          $fileName = time() . $request->file('reportimage')->getClientOriginalName();
          $request->file('reportimage')->move(public_path('/uploadreports/'), $fileName);
          $docforms->reportimage = $fileName;
          if (File::exists(public_path('/uploadreports/'), $doc[0]->reportimage)) {
            $reportimg = $doc[0]->reportimage;
            $deleted = File::delete(public_path('/uploadreports/' . $reportimg));
          }
        }
      } else {
      }

      if (!empty($request->reportfile)) {
        if ($request->hasFile('reportfile')) {
          $fileName1 = time() . $request->file('reportfile')->getClientOriginalName();
          $request->file('reportfile')->move(public_path('/uploadreports/'), $fileName1);
          $docforms->reportfile = $fileName1;

          if (File::exists(public_path('/uploadreports/'), $doc[0]->reportfile)) {
            $reportfile = $doc[0]->reportfile;
            $filedeleted = File::delete(public_path('/uploadreports/' . $reportfile));
          }
        }
      } else {
      }

      $docforms->update();
      $as[0] = Assessmentreport::where('pwdpinfos_id', $request->id)->select('id')->first();
      $assessmentreports = Assessmentreport::find($as[0]->id);
      $assessmentreports->updatestatus = $request->updatestatus;
      $assessmentreports->fittowork = $request->fittowork;
      $assessmentreports->update();
    }

    return redirect('/abdashboard');
  }

  public function reassessReffer()
  {
    $id = auth()->user()->id;
    $type = DB::select("SELECT pacs.typeofd from users left join pacs on users.id = pacs.user_id where users.id = $id")[0]->typeofd;
    preg_match_all('!\d+!', $type, $matches);
    $arraySingle = call_user_func_array('array_merge', $matches);
    $arrtypes = [];
    for ($i = 0; $i < count($arraySingle); $i++) {
      $d = $arraySingle[$i];
      $arrtypes[$i] = "'$d'";
    }
    $rowtypes = implode(', ', $arrtypes);
    $typeofd = "($rowtypes)";

    $doc = DB::select("SELECT docforms.id, docforms.pac_approval, docforms.pacremarks,docforms.remarks, pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd , docforms.causeofd from docforms left join reassessments on docforms.pwdpinfos_id = reassessments.pwdpinfos_id left join pwdpinfos on docforms.pwdpinfos_id = pwdpinfos.id where docforms.remarks is not null and reassessments.mdfillform = ''  and docforms.pac_id is null and   docforms.typeofd in $typeofd");

    $types = Type::select('id','name')->get();
    $natures = Nature::select('id','name')->get();
    $causes = Cause::select('id','name')->get();

    return view('dpregformviews.doctor.reassessreferalform', compact('types', 'causes', 'natures', 'doc'));
  }
}
