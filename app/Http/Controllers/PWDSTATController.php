<?php

namespace App\Http\Controllers;

use Validator, Redirect, Response, File, DB, Auth;
use App\Models\Mboard;
use App\Models\Pwdpinfo;
use App\Models\Pwdpedu;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Pwdpfile;
use App\Models\Docform;
use App\Models\Bdistrict;
use App\Models\Docprofile;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Drtcdata;
use App\Models\Type;
use App\Models\Assessmentreport;
use App\Models\Vendor;
use App\Models\Olddataflag;
use Illuminate\Http\Request;

class PWDSTATController extends Controller
{

  public function statDrtc(Request $request)

  {



    $drtcdata = Drtcdata::select('district_id', 'current_data', 'old_data');

    $district = Bdistrict::select('id', 'name')->get();



    return view('statdrtc', compact('drtcdata', 'district'));
  }
  public function getDownloadv()
  {
    //PDF file is stored under project/public/download/form.pdf
    $file = public_path() . "/taggingpostcss/1.mp4";

    return response()->file($file, [
      'Content-Type' => 'application/mp4',
      'Content-Disposition' => 'attachment; filename="1.mp4"',
    ]);
  }
  public function getDownload()
  {


    $file = public_path() . "/taggingpostcss/android.apk";

    return response()->file($file, [
      'Content-Type' => 'application/vnd.android.package-archive',
      'Content-Disposition' => 'attachment; filename="android.apk"',
    ]);
  }



  public function index(Mboard $mboards, User $users, Request $request)
  {
    
    $users = DB::select("SELECT count(pwdform) as dabtab FROM `pwdd` where pwdform != 0 and pwdd.name NOT LIKE 'THQ%' ");
    $pwd = DB::select("SELECT * from pwdd left join appoc on appoc.id = pwdd.id left join assesmentstatc on pwdd.id = assesmentstatc.id
                          left join docstatc on pwdd.id = docstatc.id
                          left join pred on pwdd.id = pred.id order by certi desc
                          ");
    // }
    return view('welcome', ['pwd' => $pwd,], ['users' => $users,]);
  }
 
 
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */

  //  for dd stat of pwd only related data shoe

  public function show(Mboard $mboards, User $users, $id)
  {

    $user = Auth::user()->district;
    $users = DB::select("SELECT COUNT(Distinct users.board) as dabtab FROM users where users.district = '$user' ");
    $us = DB::select("SELECT COUNT(Distinct mboards.name) as dabtab FROM mboards where mboards.bdistrict_id = '$user' ");
    $mboards = DB::select("SELECT * from pwdd left join appoc on appoc.id = pwdd.id left join assesmentstatc on pwdd.id = assesmentstatc.id
     left join docstatc on pwdd.id = docstatc.id
      left join pred on pwdd.id = pred.id 
            where pwdd.dis = '$user'
            order by certi desc");


    return view('DD.ddstat', compact('users', 'us', 'mboards'));
  }
 

  public function vendorshow(Mboard $mboards, User $users)
  {
    

    $mboards = DB::select("SELECT count(DISTINCT case when pwdpinfos.regdate <'2021-10-01' then pwdpinfos.id end)- '642' as total
          from pwdpinfos");
    $totalpp = DB::select("SELECT count(DISTINCT case when pwdpinfos.regdate <'2021-10-01' then isnull(pwdpinfos.image) end) as pp
          from pwdpinfos");
    $totalcnicf = DB::select("SELECT count(Distinct pwdpinfos.id)-'5'as cnicf,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id 
           from pwdpinfos left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.imagecnicf)");
    $totalcnicb = DB::select("SELECT count(Distinct pwdpinfos.id)-'5'as cnicb,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id 
         from pwdpinfos left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.imagecnicb)");
    $totalbform = DB::select("SELECT count(Distinct pwdpinfos.id)-'50'as bform,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id 
         from pwdpinfos left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.certifile)");
    $totalmr = DB::select("SELECT count(Distinct pwdpinfos.id)-'16'as mr,  pwdpinfos.regdate , pwdpinfos.id, docforms.pwdpinfos_id 
          from pwdpinfos right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(docforms.reportfile)");
    $totaldc = DB::select("SELECT count(Distinct pwdpinfos.id)-'19'as dc,  pwdpinfos.regdate , pwdpinfos.id, docforms.pwdpinfos_id 
          from pwdpinfos right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(docforms.reportfile2)");

    return view('qavendor.totalvendorstat', compact('mboards', 'totalpp', 'totalcnicf', 'totalcnicb', 'totalbform', 'totalmr', 'totaldc'));
  }

  // for stat selection
  public function vendordistrictshow(Mboard $mboards, User $users)
  {
    // 	 

    return view('qavendor.qavendordistrict');
  }

  public function profiledistrictshow(Mboard $mboards, User $users)
  {
    // 	 

    return view('qavendor.profiledistrict');
  }
  
  public function missingdatadistrict(Mboard $mboards, User $users)
  {
    // 	 

    return view('qavendor.missingdatadistrict');
  }
 

  public function missingdataprofile($ty, $board, Request $request, Mboard $mboards, User $users)
  {
    // dd($request->ms);
    if ($ty == 'Certificate') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf,pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile 
      from users left join pwdpinfos on pwdpinfos.user_id = users.id
      left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
      left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
            where users.board = $board  and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and docforms.reportfile2 is null
       ");
    } elseif ($ty == 'Assessment(Medical Report)') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf, pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile  
      from users left join pwdpinfos on pwdpinfos.user_id = users.id
      left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
      left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
      where users.board = $board and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and docforms.reportfile is null
       ");
    } elseif ($ty == 'Profile Picture') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf, pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile  
        from users left join pwdpinfos on pwdpinfos.user_id = users.id
        left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
        left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
        where users.board = $board  and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and pwdpinfos.image is null
         ");
    } elseif ($ty == 'CNIC(Front)') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf, pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile  
          from users left join pwdpinfos on pwdpinfos.user_id = users.id
          left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
          left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
          where users.board = $board  and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and pwdpfiles.imagecnicf is null
           ");
    } elseif ($ty == 'CNIC(Back)') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf, pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile  
           from users left join pwdpinfos on pwdpinfos.user_id = users.id
           left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
           left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
           where users.board = $board  and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and pwdpfiles.imagecnicb is null
            ");
    } elseif ($ty == 'B-Form') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf,pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile  
           from users left join pwdpinfos on pwdpinfos.user_id = users.id
           left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
           left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
           where users.board = $board  and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and pwdpfiles.certifile is null
            ");
    } elseif ($ty == 'Education Doc') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf,pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile  
           from users left join pwdpinfos on pwdpinfos.user_id = users.id
           left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
           left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
           where users.board = $board  and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and pwdpfiles.degreefile is null
            ");
    } elseif ($ty == 'Experience Doc') {
      $pwdpinfos = DB::select("Select users.board, users.district, users.id,pwdpinfos.id, pwdpinfos.user_id,pwdpinfos.regdate, pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, docforms.pwdpinfos_id, docforms.reportfile, docforms.reportfile2, pwdpfiles.imagecnicf,pwdpfiles.imagecnicb,pwdpfiles.certifile,pwdpfiles.expfile, pwdpfiles.degreefile  
              from users left join pwdpinfos on pwdpinfos.user_id = users.id
              left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
              left join pwdpfiles on pwdpinfos.id = pwdpfiles.pwdpinfos_id
              where users.board = $board  and pwdpinfos.regdate <'2021-10-01' and docforms.pmdc = 'Not Fill' and pwdpfiles.expfile is null
               ");
    }
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    
    return view('qavendor.missingdataprofileview', compact('pwdpinfos', 'districts', 'boards'));
  }
  public function qavendorprofile($board, Request $request, Mboard $mboards, User $users)

  {
    $nu = NUll;

    $pwdpinfos =  DB::table('users')

      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->leftjoin('vendors', 'pwdpinfos.id', '=', 'vendors.pwdinfo_id')

      ->leftjoin('qas', 'pwdpinfos.id', '=', 'qas.pwdinfo_id')

      ->select('qas.all_doc_s as qad', 'qas.DC as qdc', 'qas.AR as qar', 'qas.Scan as qs', 'qas.Index as qi', 'qas.Pic as qp', 'qas.CNIC_front as qcf', 'qas.CNIC_back as qcb', 'qas.Bform as qbfo', 'qas.Bcertificate as qbcerti', 'vendors.all_doc_s', 'vendors.DC', 'vendors.AR', 'vendors.Scan', 'vendors.Index', 'vendors.Pic', 'vendors.remarks as re', 'vendors.CNIC_front', 'vendors.CNIC_back', 'vendors.Bform', 'vendors.Bcertificate', 'users.board', 'users.district', 'users.id', 'pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.regdate', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'docforms.pwdpinfos_id', 'docforms.reportfile', 'docforms.reportfile2')

    

      ->where([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['docforms.pmdc', '=', 'Not Fill'],
        ['docforms.doclname', '=', 'Not Fill'],
        ['qas.all_doc_s', '=', $nu],
        ['vendors.pendingatdept', '=', $nu]

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'NO'],
        ['vendors.remarks', '=', '1'],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['qas.pendingatdept', '!=', 'Yes']
      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'NO'],
        ['vendors.remarks', '=', '1'],
        ['vendors.pendingatdept', NULL],
        ['qas.pendingatdept', NULL]
      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['docforms.doclname', '=', 'Not Fill'],
        ['docforms.nsreason', NUll],

      ])
      ->paginate(10)->appends(request()->query());

    $aboard = $board;

    $districts = Bdistrict::select('id', 'name')->get();

    $boards = Mboard::select('id', 'name')->get();

    return view('qavendor.profileview', compact('pwdpinfos', 'districts', 'boards', 'aboard'));
  }

  public function search(Request $request)

  {


    $nu = NUll;
    $search = $request->input('q');

    $pwdpinfos =  DB::table('users')

      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->leftjoin('vendors', 'pwdpinfos.id', '=', 'vendors.pwdinfo_id')

      ->leftjoin('qas', 'pwdpinfos.id', '=', 'qas.pwdinfo_id')

      ->select('qas.all_doc_s as qad', 'qas.DC as qdc', 'qas.AR as qar', 'qas.Scan as qs', 'qas.Index as qi', 'qas.Pic as qp', 'qas.CNIC_front as qcf', 'qas.CNIC_back as qcb', 'qas.Bform as qbfo', 'qas.Bcertificate as qbcerti', 'vendors.all_doc_s', 'vendors.DC', 'vendors.AR', 'vendors.Scan', 'vendors.Index', 'vendors.Pic', 'vendors.remarks as re', 'vendors.CNIC_front', 'vendors.CNIC_back', 'vendors.Bform', 'vendors.Bcertificate', 'users.board', 'users.district', 'users.id', 'pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.regdate', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'docforms.pwdpinfos_id', 'docforms.reportfile', 'docforms.reportfile2')

      
      ->where([
        ['users.board', '=', $request->aboard],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['docforms.pmdc', '=', 'Not Fill'],
        ['docforms.doclname', '=', 'Not Fill'],
        ['qas.all_doc_s', '=', $nu],
        ['vendors.pendingatdept', '=', $nu],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],



      ])
      ->orwhere([
        ['users.board', '=', $request->aboard],
        ['pwdpinfos.regdate', '<', '2021-10-01'],

        ['qas.all_doc_s', '!=', 'YES'],
        ['vendors.remarks', '=', '1'],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['qas.pendingatdept', '!=', 'Yes'],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],

      ])
      ->orwhere([
        ['users.board', '=', $request->aboard],
        ['pwdpinfos.regdate', '<', '2021-10-01'],

        ['qas.all_doc_s', '!=', 'YES'],
        ['vendors.remarks', '=', '1'],
        ['vendors.pendingatdept', NULL],
        ['qas.pendingatdept', NULL],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],

      ])

      ->paginate(10)->appends(request()->query());

    $districts = Bdistrict::select('id', 'name')->get();

    $boards = Mboard::select('id', 'name')->get();

    $aboard = $request->aboard;

    return view('qavendor.profileview', compact('pwdpinfos', 'districts', 'boards', 'aboard'))->with('i', 'aboard');
  }

  public function vendordistrictstat(Request $request, Mboard $mboards, User $users)
  {

   
    if ($request->aboard == '1') {
      $mboards = DB::select("SELECT users.board, count(DISTINCT case when pwdpinfos.regdate <'2021-10-01' then pwdpinfos.id end) - '639' as total
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id
            
              where users.board = $request->aboard 
          
          ");

      $totalpp = DB::select("SELECT count(DISTINCT case when pwdpinfos.regdate <'2021-10-01' then isnull(docforms.reportimage) end) as pp
        FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id 
            right join docforms on pwdpinfos.id=docforms.pwdpinfos_id
             where users.board = $request->aboard 
          
          ");

      $totalcnicf = DB::select("SELECT count(Distinct pwdpinfos.id)-'5'as cnicf,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id ,docforms.pmdc
           FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  
           
           left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id
           right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.imagecnicf) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");

      $totalcnicb = DB::select("SELECT count(Distinct pwdpinfos.id)-'5'as cnicb,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id ,docforms.pmdc
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id   left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id
            right join docforms on pwdpinfos.id=docforms.pwdpinfos_id
             where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.imagecnicb) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");

      $totalbform = DB::select("SELECT count(Distinct pwdpinfos.id)-'50'as bform,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id ,docforms.pmdc
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id
            right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.certifile) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");

      $totalmr = DB::select("SELECT count(Distinct pwdpinfos.id) as mr,  pwdpinfos.regdate , pwdpinfos.id, docforms.pwdpinfos_id ,docforms.pmdc
           FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(docforms.reportfile) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");
      $totaldc = DB::select("SELECT count(Distinct pwdpinfos.id) as dc,  pwdpinfos.regdate , pwdpinfos.id, docforms.pwdpinfos_id ,docforms.pmdc
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(docforms.reportfile2) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");
    } else {
      $mboards = DB::select("SELECT users.board, count(DISTINCT case when pwdpinfos.regdate <'2021-10-01' then pwdpinfos.id end)  as total ,docforms.pmdc
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  
            left join docforms on pwdpinfos.id=docforms.pwdpinfos_id
            where users.board = $request->aboard and docforms.reportimage is null 
          
          ");

      $totalpp = DB::select("SELECT count(DISTINCT case when pwdpinfos.regdate <'2021-10-01' and isnull(pwdpinfos.image) then pwdpinfos.id end)  as pp ,docforms.pmdc,docforms.pwdpinfos_id
        FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id 
            left join docforms on pwdpinfos.id=docforms.pwdpinfos_id
             where users.board = $request->aboard and docforms.pmdc = 'Not Fill'
          
          ");

      $totalcnicf = DB::select("SELECT count(Distinct pwdpinfos.id) as cnicf,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id ,docforms.pmdc,docforms.pwdpinfos_id
           FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  
           
           left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id
           right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.imagecnicf) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");

      $totalcnicb = DB::select("SELECT count(Distinct pwdpinfos.id) as cnicb,  pwdpinfos.regdate , pwdpinfos.id, pwdpfiles.pwdpinfos_id ,docforms.pmdc,docforms.pwdpinfos_id
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id
               left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id 
               right join docforms on pwdpinfos.id=docforms.pwdpinfos_id
               where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.imagecnicb) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");

      $totalbform = DB::select("SELECT count(Distinct pwdpinfos.id) as bform,  pwdpinfos.regdate , pwdpinfos.id,docforms.pmdc, pwdpfiles.pwdpinfos_id 
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  left join pwdpfiles on pwdpinfos.id=pwdpfiles.pwdpinfos_id 
            left join docforms on pwdpinfos.id=docforms.pwdpinfos_id
            where  pwdpinfos.regdate< '2021-10-01' and isnull(pwdpfiles.certifile) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");

      $totalmr = DB::select("SELECT count(Distinct pwdpinfos.id) as mr,  pwdpinfos.regdate , pwdpinfos.id,docforms.pmdc, docforms.pwdpinfos_id 
           FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(docforms.reportfile) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");
      $totaldc = DB::select("SELECT count(Distinct pwdpinfos.id) as dc, docforms.pmdc,  pwdpinfos.regdate , pwdpinfos.id, docforms.pwdpinfos_id 
          FROM users 
            left join pwdpinfos on pwdpinfos.user_id = users.id  right join docforms on pwdpinfos.id=docforms.pwdpinfos_id where  pwdpinfos.regdate< '2021-10-01' and isnull(docforms.reportfile2) and users.board = $request->aboard and docforms.pmdc = 'Not Fill'");
    }

    return view('qavendor.vendorstat', compact('mboards', 'totalpp', 'totalcnicf', 'totalcnicb', 'totalbform', 'totalmr', 'totaldc'));
  }
 
  public function edit($id)
  {
    
    $docforms = DB::select("SELECT * from docforms where pwdpinfos_id = '$id'");
    
    return view('qavendor.profileeditview',
    compact('docforms')
  );
  }
  
  public function update(Request $request, $id)
  {

    $input = request()->validate([
      'reportfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
      'reportfile2' => 'file|mimes:pdf|max:2048',
    ]);

    $board = Mboard::select('id', 'name')->get();
    $docforms = Docform::find($id);
    //delete image
    $board = $docforms->board_id;
    if (request()->hasFile('reportfile')) {
      $imagePath = public_path('/uploadreports/' . $docforms->reportfile);

      if (File::exists($imagePath)) {

        unlink($imagePath);
      }

      $fileName1 = time() . $request->file('reportfile')->getClientOriginalName();
      $input['reportfile'] = $fileName1;

      $request->file('reportfile')->move(public_path('/uploadreports/'), $fileName1);
    } else {
      $input['reportfile'] = $docforms->reportfile;
    }



    if (request()->hasFile('reportfile2')) {
      $imagePath = public_path('/verificationc/certificate/' . $docforms->reportfile2);
      if (File::exists($imagePath)) {
        unlink($imagePath);
      }
      $fileName2 = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';
      $input['reportfile2'] = $fileName2;

      $request->file('reportfile2')->move(public_path('/verificationc/certificate/'), $fileName2);
    } else {
      $input['reportfile2'] = $docforms->reportfile2;
    }




    $docforms->update($input);

    Vendor::updateOrCreate(['pwdinfo_id' => $docforms->pwdpinfos_id], [
      'pwdinfo_id' => $docforms->pwdpinfos_id,

      'user_id' => Auth::user()->id,
      'board_id' => $docforms->board_id,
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
      'remarks' => '1',

    ]);

    if (auth()->user()->hasrole('vendor')) {

      $new = Olddataflag::updateOrCreate(['pwdinfo_id' => $docforms->pwdpinfos_id], [

        'pwdinfo_id' => $docforms->pwdpinfos_id,

        'vendor' => DB::raw('vendor + 1'),

        'vendordate' => date('Y-m-d'),

      ]);
    } elseif (auth()->user()->hasrole('QA role')) {

      $new = Olddataflag::updateOrCreate(['pwdinfo_id' => $docforms->pwdpinfos_id], [

        'pwdinfo_id' => $docforms->pwdpinfos_id,

        'qa' => DB::raw('vendor + 1'),

        'qadate' => date('Y-m-d'),

      ]);
    }

    return redirect()->route('qavenprofilerd', compact('board'));
  }


  
  public function disableindex(Request $request)

  {

    $date = DB::select("SELECT DISTINCT  ddate as board FROM `appointments` WHERE  ddate like '2022-09%' and aboard = '1'");

    $types =  Type::select('id', 'name')->get();
    return view('AssessmentB.disabilitydata', compact('types', 'date'));
  }
  public function disabledd($type, $date)

  {

    $date = DB::table('pwdpinfos')

      ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
      ->where('pwdpinfos.typeofd', $type)
      ->where('appointments.ddate', $date)
      ->get();
    $types =  Type::select('id', 'name')->get();
    return view('AssessmentB.data', compact('date', 'types'));
  }
}
