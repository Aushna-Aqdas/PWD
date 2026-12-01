<?php

namespace App\Http\Controllers;

use Validator, Redirect, Response, File, DB, Auth;

use App\Models\Province;
use App\Models\Docform;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Docprofile;
use Illuminate\Http\Request;
use App\Models\Natureofd;
use App\Models\Type;
use App\Models\Typeofd;
use App\Models\Causeofd;

use App\Models\Cause;

use App\Models\Nature;

use App\Models\Assessmentreport;
use Doctrine\DBAL\Types\Types;

class PACController extends Controller
{
  function __construct()
  {
    $this->middleware('permission:medicalreport-list|medicalreport-create|medicalreport-edit|medicalreport-delete', ['only' => ['index', 'store', 'show']]);
    $this->middleware('permission:medicalreport-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:medicalreport-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:medicalreport-delete', ['only' => ['destroy']]);
  }


  // PAC controller
  public function pacindex(Request $request)
  {
    $board = Auth::user()->board;
    $usertype = DB::table('pacs')->where('user_id', '=', auth()->user()->id)->select('typeofd')->first();
    $arrayMult = $usertype->typeofd;
    preg_match_all('!\d+!', $arrayMult, $matches);
    $arraySingle = call_user_func_array('array_merge', $matches);
    $arrtypes = [];
    for ($i = 0; $i < count($arraySingle); $i++) {
      $d = $arraySingle[$i];
      $arrtypes[$i] = "'$d'";
    }
    $rowtypes = implode(', ', $arrtypes);
    $typeofd = "($rowtypes)";
    $docprofiles = DB::select("SELECT pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,docforms.board_id,docforms.id,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks
        from pwdpinfos  
        right join users on pwdpinfos.user_id = users.id
        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        where  (
        docforms.typeofd in $typeofd 
        -- and docforms.causeofd in ('229','230','231','232','233','234','235','236','237') 
        and docforms.suggestcause IS NOT NULL
        and pac_id IS NULL
        )
      ");
    // --and docforms.remarks IS NULL
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();


    $boards = Mboard::select('id', 'name')->get();
    return view(
      'dpregformviews.pac.pwdsdetailcause',
      compact(

        'natures',
        'types',
        'docprofiles',
        'boards'
      )
    );
  }
  public function pacsolcs(Request $request)

  {

    $user = Auth::user()->board;


    $docforms = DB::select("SELECT docforms.id, docforms.pac_approval, docforms.pacremarks,docforms.remarks, pwdpinfos.firstname ,docforms.pwdpinfos_id,docforms.created_at, pwdpinfos.lastname ,docforms.docdate, pwdpinfos.cnic, docforms.docfname ,docforms.doclname, docforms.pmdc, docforms.natureofd,docforms.typeofd , docforms.causeofd , appointments.aboard, docforms.pactyperemarks

    FROM docforms   
    LEFT JOIN docprofiles ON docprofiles.id = docforms.docprofile_id
    LEft join pwdpinfos on pwdpinfos.id = docforms.pwdpinfos_id
    LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id 
    WHERE (appointments.aboard = $user and docforms.causeofd not in ('229','230','231','232','233','234','235','236','237') 
    and pac_id IS NOT NULL )
    ");

    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();

    return view('dpregformviews.doctor.pacsolvedcauses', compact('types', 'causes', 'natures', 'docforms'));
  }



  public function completepac(Request $request)
  {
    $board = Auth::user()->board;
    $usertype = DB::table('pacs')->where('user_id', '=', auth()->user()->id)->select('typeofd')->first();
    $arrayMult = $usertype->typeofd;
    preg_match_all('!\d+!', $arrayMult, $matches);
    $arraySingle = call_user_func_array('array_merge', $matches);
    $arrtypes = [];
    for ($i = 0; $i < count($arraySingle); $i++) {
      $d = $arraySingle[$i];
      $arrtypes[$i] = "'$d'";
    }
    $rowtypes = implode(', ', $arrtypes);
    $typeofd = "($rowtypes)";
    $docprofiles = DB::select("SELECT pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,docforms.board_id,docforms.id,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks
    from pwdpinfos   
    right join docforms on docforms.pwdpinfos_id = pwdpinfos.id     
    where docforms.typeofd in $typeofd
    and docforms.suggestcause IS NOT NULL
    and docforms.pac_approval = '1' ");
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('dpregformviews.pac.pwdsdetailcause',
    compact(
    
      'natures',
      'types',
      'docprofiles',
      'boards'
    ));
  }




  public function storecause(Request $request)
  {
    $currentNameId = Cause::where('type_id', $request['lasttypeofd'])->max('name_id');
    $newNameId = $currentNameId + 1;
    Cause::insert([
      'name' => $request['suggestcause'],
      'name_id' => $newNameId,
      'type_id' => $request['lasttypeofd'],
    ]);
    return Redirect::back()->withErrors(['msg' => 'Your Cause is added to the system check at below dropdown...!']);
  }

  public function storecauserefer(Request $request)
  {
    $currentNameId = Cause::where('type_id', $request['lasttypeofd'])->max('name_id');
    $newNameId = $currentNameId + 1;
    Cause::insert([
      'name' => $request['suggestcause'],
      'name_id' => $newNameId,
      'type_id' => $request['lasttypeofd'],
    ]);
    return redirect()->back()->withErrors(['msg' => 'Your Cause is added to the system check at below dropdown...!']);;
  }

  //medical Edit & Update
  public function editpacmr($pwdpinfo)
  {
    $pwdpinfos    = DB::select("SELECT *
                    FROM pwdpinfos
                    LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id 
                    WHERE docforms.id = '$pwdpinfo';
                    ");
    $type         = DB::select("SELECT typeofd from docforms where docforms.id = '$pwdpinfo'")[0]->typeofd;
    $causeofds    = Cause::where('type_id', $type)->select('id', 'name')->get();
    return view('dpregformviews.pac.pacmr', compact('pwdpinfos', 'causeofds'));
  }


  public function updatecause(Request $request, $id)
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
      return redirect('/pacindex');
    } else {
      $datafiles = $request->validate([
        'causeofd' => '',
      ]);
      $user = Docform::find($id);
      $user->update([
        'causeofd' => $request['newcause'],
        'pac_id' => auth()->user()->id,
        'pac_approval' => 1,
        'updated_at' => $current_date_time,
      ]);
      $aboard = $request->board_id;
      return redirect('/pacindex');
    }
  }

  // Medical Board index

  public function pacform(Request $request)
  {

    $types = Type::select('id', 'name')->get();
    return view('dpregformviews.doctor.pacform', compact('types'));
  }

  public function store_pacform(Request $request)
  {
    DB::insert('insert into pacs ( user_id,name,pmdc,typeofd) values (?, ?,?,?)', [auth()->user()->id, $request->name, $request->pmdc, $request->typeofd]);
    return redirect('/pacdashboard');
  }


  public function pendcase(Request $request, $typeid)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.phone, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.updated_at, docforms.created_at
        from pwdpinfos
        right join users on pwdpinfos.user_id = users.id
        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        where  (
        docforms.typeofd = $typeid
        and docforms.pac_id IS NULL
        and (docforms.remarks IS NOT NULL)
        and users.district = $user_district)
      ");

      $provinces = Province::select('id', 'name')->where('id', '=', auth()->user()->province)->get();
      $districts = Bdistrict::select('id', 'name')->where('id', '=', $user_district)->get();
      $boards = Mboard::select('id', 'name')->where('bdistrict_id', '=', $user_district)->get();
    } else {
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.phone, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.updated_at, docforms.created_at
                    from pwdpinfos
                    right join users on pwdpinfos.user_id = users.id
                    right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
                    where  (
                    docforms.typeofd = $typeid
                    and docforms.pac_id IS NULL
                    and (docforms.remarks IS NOT NULL))
                  ");

      // $provinces = Province::select('id', 'name')->get();
      // $districts = Bdistrict::select('id', 'name')->get();
      // $boards = Mboard::select('id', 'name')->get();
    }
    // $types = Type::select('id', 'name')->get();
    // $natures = Nature::select('id', 'name')->get();
    // $causes = Cause::select('id', 'name')->get();


    if ($docprofiles == '') {
      $docprofiles = 0;
    } else {

      foreach ($docprofiles as $docprofile) {
        foreach ($boards as $b) {
          if ($b->id == $docprofile->board_id) {
            $docprofile->board_id = $b->name;
          }
          // }
          // foreach ($causes as $b) {
          //   if ($b->id == $docprofile->causeofd) {
          //     $docprofile->causeofd = $b->name;
          //   }
          // }
          // foreach ($natures as $b) {
          //   if ($b->id == $docprofile->natureofd) {
          //     $docprofile->natureofd = $b->name;
          //   }
          // }
          // foreach ($types as $b) {
          //   if ($b->id == $docprofile->typeofd) {
          //     $docprofile->typeofd = $b->name;
          //   }
          // }
          // foreach ($causes as $b) {
          //   if ($b->id == $docprofile->pac_approval) {
          //     $docprofile->pac_approval = $b->name;
          //   }

        }
      }
    }
    return view(
      'dpregformviews.pac.pendcase',
      compact(

        'docprofiles'

      )
    );
  }

  public function pendcausecase(Request $request, $typeid)

  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.phone, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.updated_at, docforms.created_at
        from pwdpinfos
        right join users on pwdpinfos.user_id = users.id
        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        where  (
        docforms.typeofd = $typeid
        and docforms.pac_id IS NULL
        and (docforms.suggestcause IS NOT NULL)
        and users.district = $user_district)
      ");

      $provinces = Province::select('id', 'name')->where('id', '=', auth()->user()->province)->get();
      $districts = Bdistrict::select('id', 'name')->where('id', '=', $user_district)->get();
      $boards = Mboard::select('id', 'name')->where('bdistrict_id', '=', $user_district)->get();
    } else {
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.firstname, pwdpinfos.phone, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.updated_at, docforms.created_at

        from pwdpinfos

        right join users on pwdpinfos.user_id = users.id

        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id

        where  (

        docforms.typeofd = $typeid
        and docforms.pac_id IS NULL
        and (docforms.suggestcause IS NOT NULL))

      ");
    }



    if ($docprofiles == '') {
      $docprofiles = 0;
    } else {

      foreach ($docprofiles as $docprofile) {
        foreach ($boards as $b) {
          if ($b->id == $docprofile->board_id) {
            $docprofile->board_id = $b->name;
          }
        }
      }
    }
    return view(
      'dpregformviews.pac.pendcase',
      compact(

        'docprofiles',

      )
    );
  }

  public function resolvedcase(Request $request, $typeid)

  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.causeofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.pacremarks
        from pwdpinfos
        right join users on pwdpinfos.user_id = users.id
        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        where  (
        docforms.typeofd = $typeid
        and docforms.pac_id IS NOT NULL
        and (docforms.remarks IS NOT NULL)
        and users.district = $user_district
        )");

      $provinces = Province::select('id', 'name')->where('id', '=', auth()->user()->province)->get();
      $districts = Bdistrict::select('id', 'name')->where('id', '=', $user_district)->get();
      $boards = Mboard::select('id', 'name')->where('bdistrict_id', '=', $user_district)->get();
    } else {
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.causeofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.pacremarks

        from pwdpinfos

        right join users on pwdpinfos.user_id = users.id

        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id

        where  (
        docforms.typeofd = $typeid
        and docforms.pac_id IS NOT NULL
        and (docforms.remarks IS NOT NULL)
        )");
    }


    if ($docprofiles == '') {
      $docprofiles = 0;
    } else {

      foreach ($docprofiles as $docprofile) {
        foreach ($boards as $b) {
          if ($b->id == $docprofile->board_id) {
            $docprofile->board_id = $b->name;
          }
        }
      }
    }

    return view(
      'dpregformviews.pac.resolvedcase',
      compact(

        'docprofiles',

      )
    );
  }

  public function resolvedcausecase(Request $request, $typeid)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.causeofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.pacremarks
        from pwdpinfos
        right join users on pwdpinfos.user_id = users.id
        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        where  (
        docforms.typeofd = $typeid
        and docforms.pac_id IS NOT NULL
        and (docforms.suggestcause IS NOT NULL)
        and users.district = $user_district
        )");

      $provinces = Province::select('id', 'name')->where('id', '=', auth()->user()->province)->get();
      $districts = Bdistrict::select('id', 'name')->where('id', '=', $user_district)->get();
      $boards = Mboard::select('id', 'name')->where('bdistrict_id', '=', $user_district)->get();
    } else {
      $docprofiles = DB::select("SELECT pwdpinfos.id,pwdpinfos.image, pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,        docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.causeofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks, docforms.pacremarks

        from pwdpinfos

        right join users on pwdpinfos.user_id = users.id

        right join docforms on docforms.pwdpinfos_id = pwdpinfos.id

        where  (
        docforms.typeofd = $typeid
        and docforms.pac_id IS NOT NULL
        and (docforms.suggestcause IS NOT NULL)
        )");
    }


    if ($docprofiles == '') {
      $docprofiles = 0;
    } else {

      foreach ($docprofiles as $docprofile) {
        foreach ($boards as $b) {
          if ($b->id == $docprofile->board_id) {
            $docprofile->board_id = $b->name;
          }
        }
      }
    }

    return view(
      'dpregformviews.pac.resolvedcase',
      compact(

        'docprofiles',

      )
    );
  }
  public function refcase(Request $request, $typeid)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;

      $docprofiles = DB::select("SELECT pwdpinfos.id ,pwdpinfos.image,pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,   docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks
          from pwdpinfos
          right join users on pwdpinfos.user_id = users.id
          right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
          where  (docforms.typeofd = $typeid
            and (docforms.remarks IS NOT NULL)
            and users.district = $user_district)
        ");

      $provinces = Province::select('id', 'name')->where('id', '=', auth()->user()->province)->get();
      $districts = Bdistrict::select('id', 'name')->where('id', '=', $user_district)->get();
      $boards = Mboard::select('id', 'name')->where('bdistrict_id', '=', $user_district)->get();
    } else {
      $docprofiles = DB::select("SELECT pwdpinfos.id ,pwdpinfos.image,pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,   docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks

          from pwdpinfos

          right join users on pwdpinfos.user_id = users.id

          right join docforms on docforms.pwdpinfos_id = pwdpinfos.id

          where  (docforms.typeofd = $typeid
            and (docforms.remarks IS NOT NULL))

        ");
    }

    if ($docprofiles == '') {
      $docprofiles = 0;
    } else {
      foreach ($docprofiles as $docprofile) {
        foreach ($boards as $b) {
          if ($b->id == $docprofile->board_id) {
            $docprofile->board_id = $b->name;
          }
        }
      }
    }
    return view(
      'dpregformviews.pac.refcase',
      compact(
        'docprofiles',
      )
    );
  }

  public function refcausecase(Request $request, $typeid)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;

      $docprofiles = DB::select("SELECT pwdpinfos.id ,pwdpinfos.image,pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,   docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks
          from pwdpinfos
          right join users on pwdpinfos.user_id = users.id
          right join docforms on docforms.pwdpinfos_id = pwdpinfos.id
          where  (docforms.typeofd = $typeid
            and (docforms.suggestcause IS NOT NULL)
            and users.district = $user_district)
        ");

      $provinces = Province::select('id', 'name')->where('id', '=', auth()->user()->province)->get();
      $districts = Bdistrict::select('id', 'name')->where('id', '=', $user_district)->get();
      $boards = Mboard::select('id', 'name')->where('bdistrict_id', '=', $user_district)->get();
    } else {
      $docprofiles = DB::select("SELECT pwdpinfos.id ,pwdpinfos.image,pwdpinfos.phone, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,docforms.causeofd,   docforms.board_id,docforms.id as docid,docforms.typeofd,docforms.natureofd,docforms.suggestcause , docforms.pac_approval, docforms.pactyperemarks

          from pwdpinfos

          right join users on pwdpinfos.user_id = users.id

          right join docforms on docforms.pwdpinfos_id = pwdpinfos.id

          where  (docforms.typeofd = $typeid
            and (docforms.suggestcause IS NOT NULL))

        ");
    }

    if ($docprofiles == '') {
      $docprofiles = 0;
    } else {
      foreach ($docprofiles as $docprofile) {
        foreach ($boards as $b) {
          if ($b->id == $docprofile->board_id) {
            $docprofile->board_id = $b->name;
          }
        }
      }
    }
    return view(
      'dpregformviews.pac.refcase',
      compact('docprofiles')
    );
  }
}
