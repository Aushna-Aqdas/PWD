<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pwdpinfo;
use App\Models\Appointment;
use App\Models\Nadradata;
use App\Models\Assessmentreport;
use App\Models\User;
use App\Services\BispPmtService;
use DB;

class NadraController extends Controller
{

  // blade file is not exist for this function
  public function nadradata(Request $request)
  {
    $board = $request->board;
    $date = $request->date;
    $new = $request->validate([
      'new_cnic' => '',
      'user_id' => '',
      'pwdpinfos_id' => '',
      'prev_cnic' => '',
    ]);

    Nadradata::insert([
      'user_id' =>  $request['user_id'],
      'pwdpinfos_id' => $request['pwdpinfos_id'],
      'prev_cnic' => $request['prev_cnic'],
      'new_cnic' =>  $request['new_cnic'],
    ]);

    $newcnic = Pwdpinfo::updateOrCreate(['user_id' => $request->user_id], [
      'cnic' => $request['new_cnic'],
    ]);
    app(BispPmtService::class)->refreshPwdpinfoPmtScore($newcnic, (string) $request['new_cnic']);

    $email = $request->new_cnic . '@gmail.com';
    $usercnic = User::updateOrCreate(['id' => $request->user_id], [
      'cnic' => $request['new_cnic'],
      'email' => $email,
    ]);

    return redirect()->route('nda.show', compact('board', 'date', 'new', 'newcnic', 'usercnic', 'email', 'nadra'));
  }

  public function index()
  {
    return  view('nadra/yearnadra');
  }

  public function nda($date, $board)
  {
    $jsonDecodepwdpinfos = DB::select("SELECT appointments.pwdpinfos_id as id, pwdpinfos.dob as birth, pwdpinfos.user_id as uid, pwdpinfos.firstname as fa,pwdpinfos.cnic as cnic,pwdpinfos.gender as gen,pwdpinfos.lastname as la, assessmentreports.regnum as pcrdp  from assessmentreports left join pwdpinfos on pwdpinfos.id=assessmentreports.pwdpinfos_id left join appointments on pwdpinfos.id=appointments.pwdpinfos_id 
      WHERE appointments.ddate = '$date' and appointments.aboard = '$board'
      and pwdpinfos.dob <= CURDATE() - INTERVAL 18 YEAR and  appointments.pwdpinfos_id not in (SELECT pwdpinfos_id FROM nadradatas)");

    foreach ($jsonDecodepwdpinfos as $data) {
      $data->DDate = $date;
    }
    return  view('nadra.yearnadra', compact('jsonDecodepwdpinfos'));
  }

  public function getAge(Request $request)
  {
    $user_district = auth()->user()->district;
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $count = DB::select("SELECT Count(DISTINCT appointments.ddate) as c, mboards.name as board,mboards.id as aboard FROM `appointments` RIGHT join mboards on mboards.id = appointments.aboard WHERE '$user_district' = appointments.adistrict and (ddate >= '2022-04-01 08:00:00' or ddate >= '2022-04-01 08:00 AM') GROUP by mboards.id");
    } else {
      $count = DB::select("SELECT Count(DISTINCT appointments.ddate) as c, mboards.name as board,mboards.id as aboard FROM `appointments` RIGHT join mboards on mboards.id = appointments.aboard WHERE  ddate >= '2022-04-01 08:00:00' or ddate >= '2022-04-01 08:00 AM' GROUP by mboards.id");
    }
    $month = $request->month;
    return  view('nadra/nadradata', compact('count', 'month'));
  }

  public function getAge1(Request $request)
  {
    $month = $request->month;
    $count = DB::select("SELECT Count(DISTINCT appointments.ddate) as c,mboards.name as board,mboards.id as aboard FROM `appointments` RIGHT join mboards on mboards.id = appointments.aboard WHERE  ddate like '$month%'  GROUP by mboards.id");

    return  view('nadra/nadradata', compact('count', 'month'));
  }

  public function futurenadra(Request $request)
  {
    $date = $request->adate;
    $data = DB::select("SELECT appointments.pwdpinfos_id as id, pwdpinfos.dob as birth, pwdpinfos.user_id as uid, pwdpinfos.firstname as fa,pwdpinfos.cnic as cnic,pwdpinfos.gender as gen,pwdpinfos.lastname as la, assessmentreports.regnum as pcrdp  
        from assessmentreports 
        left join pwdpinfos on pwdpinfos.id=assessmentreports.pwdpinfos_id 
        left join appointments on pwdpinfos.id=appointments.pwdpinfos_id 
          WHERE appointments.ddate = '$request->adate' 
          and appointments.aboard = '$request->aboard'
          and pwdpinfos.dob <= CURDATE() - INTERVAL 18 YEAR 
          and  appointments.pwdpinfos_id not in (SELECT pwdpinfos_id FROM nadradatas)
      ");
    $count = count($data);
    return  view('nadra.futurenadra', compact('data', 'date','count'));
  }

  public function futureadate(Request $request)
  {
    $i = 0;
    $board = $request->aboard;
    $data = Assessmentreport::leftJoin('pwdpinfos', function ($join) {
        $join->on('pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id');
      })
      ->leftJoin('appointments', function ($join) {
        $join->on('pwdpinfos.id', '=', 'appointments.pwdpinfos_id');
      })
      ->where('appointments.aboard', '=', $request->aboard, 'and')
      ->where('appointments.ddate', '>=', date("Y-m-d"))
      ->select('appointments.ddate as adate')
      ->distinct()
      ->groupBy('appointments.ddate')
      ->paginate(10)->appends(request()->query());

    return view('nadra.futureadate', compact('data', 'i', 'board'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
 
  public function futureadatedata(Request $request)
  {
    $i = 0;
    $d = date('Y-m-d', strtotime('18 years ago'));
    $date = $request->adate;
    $data = Assessmentreport::leftJoin('pwdpinfos', function ($join) {
        $join->on('pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id');
      })
      ->leftJoin('appointments', function ($join) {
        $join->on('pwdpinfos.id', '=', 'appointments.pwdpinfos_id');
      })
      ->leftJoin('pcrdpnos', function ($join) {
        $join->on('pwdpinfos.id', '=', 'pcrdpnos.pwdpinfos_id');
      })
      ->select('pcrdpnos.pcrdpno', 'appointments.pwdpinfos_id as id', 'pwdpinfos.dob as birth', 'pwdpinfos.user_id as uid', 'pwdpinfos.firstname as fa', 'pwdpinfos.cnic as cnic', 'pwdpinfos.gender as gen', 'pwdpinfos.lastname as la', 'assessmentreports.regnum as pcrdp')
      ->where('appointments.aboard', $request->board)
      ->where('ddate', $request->adate)
      ->where('pwdpinfos.dob', '<=', $d)
      ->whereNotIn('appointments.pwdpinfos_id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('nadradatas');
      })
      ->paginate(10)->appends(request()->query());
    $count = count($data);

    return  view('nadra.futurenadra', compact('data', 'date', 'count'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function oldnadra(Request $request)
  {
    $date = $request->adate;
    $board = $request->aboard;
    $data = DB::select("SELECT appointments.pwdpinfos_id as id, pwdpinfos.dob as birth, pwdpinfos.user_id as uid, pwdpinfos.firstname as fa,pwdpinfos.cnic as cnic,pwdpinfos.gender as gen,pwdpinfos.lastname as la, assessmentreports.regnum as pcrdp  
        from assessmentreports 
        left join pwdpinfos on pwdpinfos.id=assessmentreports.pwdpinfos_id 
        left join appointments on pwdpinfos.id=appointments.pwdpinfos_id 
          WHERE appointments.ddate = '$request->adate' 
          and appointments.aboard = '$request->aboard'
          and pwdpinfos.dob <= CURDATE() - INTERVAL 18 YEAR 
          and  appointments.pwdpinfos_id not in (SELECT pwdpinfos_id FROM nadradatas)
      ");
    $count = count($data);

    return  view('nadra.oldnadra', compact('data', 'date', 'board', 'count'));
  }

  public function oldadate(Request $request)
  {
    $i = 0;
    $board = $request->aboard;
    $data = Assessmentreport::leftJoin('pwdpinfos', function ($join) {
        $join->on('pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id');
      })
      ->leftJoin('appointments', function ($join) {
        $join->on('pwdpinfos.id', '=', 'appointments.pwdpinfos_id');
      })
      ->where('appointments.aboard', '=', $request->aboard, 'and')
      ->where('appointments.ddate', '<=', date("Y-m-d"))
      ->select('appointments.ddate as adate')
      ->distinct()
      ->groupBy('appointments.ddate')
      ->paginate(10)->appends(request()->query());
    return view('nadra.oldadate', compact('data', 'i', 'board'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sortfuturenadra(Request $request)
  {
    return view('nadra.sortfuturenadra');
  }

  public function sortoldnadra(Request $request)
  {
    return view('nadra.sortoldnadra');
  }

  public function adatebyboard(Request $request)
  {
    $current_date = date("Y-m-d");
    $data['adates'] = Appointment::where("aboard", $request->adate_id)
      ->where('ddate', '>=', $current_date . ' 08:00:00')
      ->orwhere('ddate', '>=', $current_date . ' 08:00:00 AM')
      ->distinct()
      ->groupBy('ddate')
      ->get(["ddate", "id"]);
    return response()->json($data);
  }
  
  public function oldadatesbyboard(Request $request)
  {
    $current_date = date("Y-m-d");
    $data['adates'] = Appointment::where("aboard", $request->adate_id)
      ->where('ddate', '<=', $current_date . ' 08:00:00')
      ->orwhere('ddate', '<=', $current_date . ' 08:00:00 AM')
      ->distinct()
      ->groupBy('ddate')
      ->get(["ddate", "id"]);
    return response()->json($data);
  }
}
