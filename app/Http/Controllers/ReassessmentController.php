<?php

namespace App\Http\Controllers;

use App\Models\Reassessment;
use App\Http\Requests\StoreReassessmentRequest;
use App\Http\Requests\UpdateReassessmentRequest;
use Auth;
use DB;
use App\Models\Mboard;
use App\Models\Bdistrict;
use App\Models\Typeofd;
use App\Models\Province;
use App\Models\Pwdpinfo;
use App\Models\Pcrdpno;
use App\Models\RDocform;
use App\Models\Docprofile;
use App\Models\Appointment;
use App\Models\Assessmentreport;
use App\Models\Docform;
use App\Models\RAssessmentreports;
use Illuminate\Http\Request;

class ReassessmentController extends Controller
{
  public function status()
  {
    $id = Auth::user()->id;
    $formrequest = DB::table('reassessments')->where('user_id', '=', $id)->count();

    $ddapproval = DB::table('reassessments')->where('user_id', '=', $id)->get('ddarequest');

    if (count($ddapproval) === 0) {

      $dd = 2;
    } else {

      $dd = $ddapproval[0]->ddarequest;

      if ($ddapproval[0]->ddarequest == '') {
        $dd = 2;
      } elseif ($ddapproval[0]->ddarequest == '1') {

        $dd = 1;
      } elseif ($ddapproval[0]->ddarequest == '0') {
        $dd = 0;
      } else {
        $dd = 2;
      }
    }


    $appoint = DB::table('reassessments')->where('user_id', '=', $id)->get('appoint');

    $mdfillform = DB::table('reassessments')->where('user_id', '=', $id)->get('mdfillform');

    $ddv = DB::table('reassessments')->where('user_id', '=', $id)->get('ddv');

    if (count($appoint) === 0) {
      $dd1 = 5;
    } else {

      $dd1 = $appoint[0]->appoint;
    }

    if (count($mdfillform) === 0) {

      $dd2 = 4;
    } else {
      if ($mdfillform[0]->mdfillform == '') {
        $dd2 = 2;
      } elseif ($mdfillform[0]->mdfillform == '1') {

        $dd2 = 1;
      } elseif ($mdfillform[0]->mdfillform == '0') {
        $dd2 = 0;
      } else {
        $dd2 = 2;
      }
    }

    if (count($ddv) === 0) {

      $dd3 = 6;
    } else {
      if ($ddv[0]->ddv == '') {
        $dd3 = 2;
      } elseif ($ddv[0]->ddv == '1') {

        $dd3 = 1;
      } elseif ($ddv[0]->ddv == '0') {
        $dd3 = 0;
      } else {
        $dd3 = 2;
      }
    }

    $pwdpinfo_id = DB::select("SELECT id from pwdpinfos where user_id = '$id'");
    $nasheman =  DB::table('pwdpinfos')

      ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')

      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->select('pwdpinfos.*')

      ->where('assessmentreports.fittowork', '=', 'yes')

      ->where('user_id', '=', $id)->count();
    $appointment = DB::select("SELECT * from pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id where pwdpinfos.user_id = $id and regn is not null ");
    return view('reassess.statusre', compact('formrequest', 'dd', 'dd1', 'dd2', 'dd3', 'nasheman', 'pwdpinfo_id'));
  }
  public function requestass(Request $request)
  {
    $user = Auth::user()->id;
    $data = DB::select("SELECT id from pwdpinfos where user_id = $user")[0]->id;
    if ($request->hasFile('reassessfile')) {
      $fileName = time() . $request->file('reassessfile')->getClientOriginalName();
      $datapinfo['reassessfile'] = $fileName;
      $request->file('reassessfile')->move(public_path('uploadfiles/reassessmentfile/'), $fileName);
    } else {
      $fileName = '';
    }
    $newdata = Reassessment::updateOrCreate(['user_id' => $user], [

      'user_id' => $user,
      'pwdpinfos_id' => $data,
      'reassess' => DB::raw('reassess + 1'),
      'reassessreason' => $request->reassessreason,
      'reassessremarks' => $request->reassessremarks,
      'reassessfile' => $fileName,
      'ddarequest' => '',
      'appoint' => '',
      'mdfillform' => '',
      'ddv' => '',

    ]);
    return redirect()->route('reassessstatus');
  }

  public function index()

  {
    $district = Auth::user()->board;
    $pwdpinfos =  DB::table('users')
      ->rightjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->rightjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->rightjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')
      ->where('users.district', '=', auth()->user()->district)
      ->where('reassessments.ddarequest', '=', '')
      ->whereIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('reassessments');
      })
      ->orderBy('docforms.created_at', 'desc')
      ->groupBy('docforms.pwdpinfos_id')
      ->paginate(10)->appends(request()->query());
    $aboard = $district;
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('reassess.ddaallview', compact('pwdpinfos', 'aboard', 'boards', 'districts'));
  }

  public function search(Request $request)
  {
    $search = $request->input('q');

    $district = Auth::user()->district;
    $pwdpinfos =  DB::table('users')

      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')

      ->where('users.district', '=', $district)
      ->where('reassessments.ddarequest', '=', '')
      ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")

      ->whereIn('pwdpinfos.id', function ($query) {

        $query->select('pwdpinfos_id')->from('reassessments');
      })

      ->paginate(10)->appends(request()->query());

    $aboard = $district;
    $districts = Bdistrict::select('id', 'name')->get();

    $boards = Mboard::select('id', 'name')->get();

    return view('reassess.ddaallview', compact('pwdpinfos', 'aboard', 'boards', 'districts'))->with('i', 'aboard');
  }

  public function show($id, $flag)
  {
    $data = DB::select("SELECT pwdpinfos_id from reassessments where id  = $id")[0]->pwdpinfos_id;

    if ($flag == 1) {
      $doc = DB::select("SELECT * from docforms where pwdpinfos_id = $data");
      $assesment = DB::select("SELECT * from assessmentreports where pwdpinfos_id = $data");

      $datapinfo =    ([
        'pwdpinfos_id' => $doc[0]->pwdpinfos_id,
        'docprofile_id' => $doc[0]->docprofile_id,
        'boardnum' => $doc[0]->boardnum,
        'board_id' => $doc[0]->board_id,
        'pac_id' => $doc[0]->pac_id,
        'boarddate' => $doc[0]->boarddate,
        'docfname' => $doc[0]->docfname,
        'doclname' => $doc[0]->doclname,
        'edit_vendordn' => $doc[0]->edit_vendordn,
        'pmdc' => $doc[0]->pmdc,
        'docdate' => $doc[0]->docdate,
        'natureofd' => $doc[0]->natureofd,
        'typeofd' => $doc[0]->typeofd,
        'causeofd' => $doc[0]->causeofd,
        'pactyperemarks' => $doc[0]->pactyperemarks,
        'suggestcause' => $doc[0]->suggestcause,
        'remarks' => $doc[0]->remarks,
        'pacremarks' => $doc[0]->pacremarks,
        'pac_approval' => $doc[0]->pac_approval,
        'attachment' => $doc[0]->attachment,
        'prosthisis' => $doc[0]->prosthisis,
        'mequip' => $doc[0]->mequip,
        'mtreat' => $doc[0]->mtreat,
        'nsreason' => $doc[0]->nsreason,
        'reportimage' => $doc[0]->reportimage,
        'reportfile' => $doc[0]->reportfile,
        'reportfile2' => $doc[0]->reportfile2,
        'created_at' => $doc[0]->created_at,
        'updated_at' => $doc[0]->updated_at,


      ]);
      $rdoc = RDocform::create($datapinfo);
      RAssessmentreports::insert([
        'pwdpinfos_id' => $assesment[0]->pwdpinfos_id,
        'rdocform_id' => $rdoc->id,
        'aprovince' => $assesment[0]->aprovince,
        'adistrict' => $assesment[0]->adistrict,
        'aboard' => $assesment[0]->aboard,
        'adate' => $assesment[0]->adate,
        'expdate' => $assesment[0]->expdate,
        'regnum' => $assesment[0]->regnum,
        'regb' => $assesment[0]->regb,
        'regn' => $assesment[0]->regn,
        'regdep' => $assesment[0]->regdep,
        'fittowork' => $assesment[0]->fittowork,

        'fitjob' => $assesment[0]->fitjob,
        'prosthesis' => $assesment[0]->prosthesis,
        'dtraining' => $assesment[0]->dtraining,
        'equipment' => $assesment[0]->equipment,
        'mtreatment' => $assesment[0]->mtreatment,
        'cmdhq' => $assesment[0]->cmdhq,
        'cmdhqverified' => $assesment[0]->cmdhqverified,
        'reasoncmdhq' => $assesment[0]->reasoncmdhq,
        'vocationalm' => $assesment[0]->vocationalm,
        'vocationalmverified' => $assesment[0]->vocationalmverified,
        'reasonvocationalm' => $assesment[0]->reasonvocationalm,
        'technicalm' => $assesment[0]->technicalm,
        'technicalmverified' => $assesment[0]->technicalmverified,
        'reasontechnicalm' => $assesment[0]->reasontechnicalm,
        'swofficer' => $assesment[0]->swofficer,
        'swofficerverified' => $assesment[0]->swofficerverified,
        'reasonswofficer' => $assesment[0]->reasonswofficer,
        'cmdhqdate' => $assesment[0]->cmdhqdate,
        'vocationalmdate' => $assesment[0]->vocationalmdate,
        'technicalmdate' => $assesment[0]->technicalmdate,
        'swofficerdate' => $assesment[0]->swofficerdate,
        'created_at' => $assesment[0]->created_at,
        'updated_at' => $assesment[0]->updated_at,
      ]);
      $input['ddarequest'] = $flag;
      $docforms = Reassessment::find($id);
      $docforms->update($input);
      return redirect()->route('ddindex');
    } else if ($flag == 0) {
      $input['ddarequest'] = $flag;
      $docforms = Reassessment::find($id);
      $docforms->update($input);
      return redirect()->route('ddindex');
    }
    $input['ddarequest'] = $flag;
    $docforms = Reassessment::find($id);
    $docforms->update($input);
    return redirect()->route('ddindex');
  }
  public function show1(Request $req, $id)
  {

    $input['mdfillform'] = $req['radiobutton'];
    $input1['mdremarks'] = $req['remarks'];
    $docforms = Reassessment::find($id);
    $docforms->update($input);
    $docforms->update($input1);
    return redirect()->route('reassessmentall1');
  }
  public function show5($id, $flag)
  {

    $input['ddv'] = $flag;
    $docforms = Reassessment::find($id);
    $docforms->update($input);

    return redirect()->route('reassessall');
  }
  public function aindex()
  {
    $user = Auth::user()->board;
    $appointments = DB::select("SELECT * FROM appointments LEFT JOIN pwdpinfos ON pwdpinfos.id = appointments.pwdpinfos_id
      left join reassessments on reassessments.pwdpinfos_id = pwdpinfos.id  WHERE appointments.aboard = $user  and reassessments.reassessreason='2' and  reassessments.ddarequest ='1'");
    $pwdpinfo = DB::select('SELECT * 
      FROM   pwdpinfos
      WHERE  ID  IN (SELECT pwdpinfos_id FROM appointments)');
    $provinces  = Province::select('id', 'name')->get();
    $districts  = Bdistrict::select('id', 'name')->get();
    $boards     = Mboard::select('id', 'name')->get();
    $typeofds   = Typeofd::select('id', 'name')->get();
    return view('dpregformviews.appointment.aindex', compact('pwdpinfo', 'typeofds', 'appointments', 'districts', 'boards'));
  }
  public function indexcopy()
  {
    $board = Auth::user()->board;
    $appointments = DB::select("SELECT pwdpinfos.image, cnic, firstname, lastname, docforms.typeofd, aboard, ddate, pwdpinfos.id as pwdpinfos_id  
        FROM appointments  
        Right JOIN pwdpinfos ON pwdpinfos.id = appointments.pwdpinfos_id
        Right join reassessments on reassessments.pwdpinfos_id = pwdpinfos.id 
        Right JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id   
        WHERE appointments.aboard = $board  and reassessments.reassessreason='2' and  reassessments.ddarequest ='1' 
        and  reassessments.appoint ='1' and (docforms.remarks is null or docforms.pac_id is not null) and reassessments.mdfillform = ''  
        group by docforms.pwdpinfos_id ORDER BY docforms.created_at DESC  ");
    $boards = Mboard::select('id', 'name')->get();
    return view('dpregformviews.appointment.indexcopy', compact('appointments', 'boards'));
  }

  public function recreatecopy($id)
  {
    $user     = Auth::user()->board;
    $uid      = Auth::user()->id;
    $pwdpinfo = Pwdpinfo::find($id);
    $some     = DB::select("SELECT * 
                from docforms 
                Left join assessmentreports on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id 
                where docforms.pwdpinfos_id = '$id' ");
    $docprofiles = Docprofile::where('aboard', $user)->get();

    $adate = Appointment::where('pwdpinfos_id', $id)->get();
    $tl = DB::select("SELECT * from tldatas where user_id='$uid' and board_id= '$user'");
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

  
    return view('dpregformviews.doctor.redocformcopy', compact('pwdpinfo', 'adate', 'docprofiles', 'tevta', 'labor', 'id', 'some', 'regn', 'regds', 'regbs', 'regdt'));
  }

  public function restorecopy(Request $request)
  {
    $iid    = $request->pwdpinfos_id;
    $doc    = DB::select("SELECT id from docforms where pwdpinfos_id = '$iid'")[0]->id;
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
    $datafiles['reportfile'] = $request['reportfile'];
    $datafiles['reportfile2'] = $request['reportfile2'];
    $datafiles['attachment'] = $request['attachment'];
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
    //   uuh
    if ($request->regdep == 'Not Disabled') {
      $datafiles['prosthisis'] = Null;
      $datafiles['typeofd'] = '10';
      $datafiles['natureofd'] = '72';
      $datafiles['causeofd'] = '174';
      $datafiles['mequip'] = NUll;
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

          'board_id' => $request['board_id'],
          'pcrdpno' => 'PCRDP' . '/' . $request['dabtab'] . '/' . $request['distteh'] . '/' . $request['board'] . '-PB-' . $request['regn'],
          'dabtab' => $request['dabtab'],
          'distteh' => $request['distteh'],
          'board' => $request['board'],
          'regn' => $request['regn'],

        ]);
      }
      Reassessment::updateOrCreate(['pwdpinfos_id' => $request['pwdpinfos_id']], [
        'mdremarks' => $request['reremarks'],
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
      'cmdhqdate'       => NULL,
      'vocationalmdate' => NULL,
      'technicalmdate'  => NULL,
      'swofficerdate'   => NULL,
    ]);
    return redirect()->route('reappointment.reaindex');
  }

  public function reassessmentall()
  {
    $district = Auth::user()->district;
    $pwdpinfos =  DB::table('users')

      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')

      ->where('users.district', '=', $district)
      ->where('reassessments.reassessreason', '=', '2')
      ->where('reassessments.mdfillform', '=', '')
      ->whereIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('reassessments');
      })
      ->paginate(10)->appends(request()->query());
    $aboard = $district;
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('reassess.reassessmentall', compact('pwdpinfos', 'aboard', 'boards', 'districts'));
  }

  public function reassessmentall1()
  {
    $district = Auth::user()->district;
    $pwdpinfos =  DB::table('users')

      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')

      ->where('users.district', '=', $district)
      ->where('reassessments.reassessreason', '=', '1')
      ->where('reassessments.mdfillform', '=', '')
      ->whereIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('reassessments');
      })
      ->paginate(10)->appends(request()->query());
    $aboard = $district;
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('reassess.reassessmentall1', compact('pwdpinfos', 'aboard', 'boards', 'districts'));
  }
  public function reassessall()
  {
    $district = Auth::user()->district;
    $pwdpinfos =  DB::table('users')

      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')

      ->where('users.district', '=', $district)
      ->where('reassessments.ddv', '=', '')
      ->where('reassessments.mdfillform', '=', '1')
      ->whereIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('reassessments');
      })
      ->orderBy('docforms.created_at', 'desc')
      ->groupBy('docforms.pwdpinfos_id')
      ->paginate(10)->appends(request()->query());
    $aboard = $district;
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('reassess.reassesmentcmplt', compact('pwdpinfos', 'aboard', 'boards', 'districts'));
  }
  public function reassessall1()
  {
    $district = Auth::user()->district;
    $pwdpinfos =  DB::table('users')

      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')

      ->where('users.district', '=', $district)
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.reassessreason', '=', '2')
      ->where('reassessments.mdfillform', '=', '1')
      ->whereIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')->from('reassessments');
      })
      ->orderBy('docforms.created_at', 'desc')
      ->groupBy('docforms.pwdpinfos_id')
      ->paginate(10)->appends(request()->query());
    $aboard = $district;
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('reassess.reassesmentcomplete', compact('pwdpinfos', 'aboard', 'boards', 'districts'));
  }
}
