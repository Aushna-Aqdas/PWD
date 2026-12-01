<?php

namespace App\Http\Controllers;

use App\Models\Regdt;
use App\Models\Regd;
use App\Models\Regb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Bdistrict;
use App\Models\Mboard;
use Validator, Redirect, Response;
use Illuminate\Support\Facades\DB;
use App\Models\Cause;
use App\Models\Nature;
use App\Models\Type;
use App\Models\Prothesis;
use App\Models\Mequip;
use Spatie\Analytics\Period;
use Carbon\Carbon;
use Spatie\Analytics\Analytics;

class VerificationcertificateController extends Controller
{
  public function analytics()
  {
    echo date_default_timezone_get();
    $startDate3 = Carbon::now()->subDays(7)->startOfDay();
    $endDate3   = Carbon::now();
    $analytics1 = app(Analytics::class);
    $result = $analytics1->performQuery(
      Period::create($startDate3, $endDate3),
      'ga:users',
      ['metrics' => 'ga:users']
    );
    $weeklyVisitorsCount = collect($result['rows'] ?? [])->sum(function ($row) {
      return (int) $row[0];
    });
    $popular    = \Analytics::fetchMostVisitedPages(Period::days(7), 5);
    $startDate2 = Carbon::create(2023, 3, 21)->startOfDay(); 
    $endDate2   = Carbon::now();
    $analytics  = app(Analytics::class);
    $result     = $analytics->performQuery(
                    Period::create($startDate2, $endDate2),
                    'ga:users',
                    ['metrics' => 'ga:users']
                  );

    $visitorsCount = collect($result['rows'] ?? [])->sum(function ($row) {
      return (int) $row[0];
    });

    $startDate      = Carbon::now()->subDays(6)->startOfDay();
    $endDate        = Carbon::now()->endOfDay();
    $period         = Period::create($startDate, $endDate);
    $analyticsData  = \Analytics::fetchVisitorsAndPageViews($period);
    $data           = \Analytics::performQuery(
                        $period,
                        'ga:sessions,ga:users,ga:pageviews', 
                        ['dimensions' => 'ga:date'] 
                      );
    $AnalyticsByDays = [];
    foreach ($data->getRows() as $row) {
      $date         = Carbon::parse($row[0]);
      $dayOfWeek    = $date->format('l');
      $sessions     = $row[1];
      $users        = $row[2];
      $pageviews    = $row[3];
      $AnalyticsByDays[$dayOfWeek] = [
        'user' => $users,
      ];
    }
    $startDate1 = Carbon::today();
    $endDate1   = Carbon::now();
    $analytics  = app(Analytics::class);
    if (Cache::has('analytics_data')) {
      $analyticsData1     = Cache::get('analytics_data');
      $lastRecord         = $analyticsData1->last();
      $lastRecordDateTime = Carbon::createFromFormat('M j, Y g:i A', $lastRecord['date'] . ' ' . $lastRecord['hour']);
      $presentHourDateTime = Carbon::now()->startOfHour();
      if ($lastRecordDateTime->eq($presentHourDateTime)) {
      }
    }
    $query = $analytics->performQuery(
      Period::create($startDate1, $endDate1),
      'ga:users',
      [
        'metrics' => 'ga:users, ga:sessions, ga:pageviews',
        'dimensions' => 'ga:dateHour'
      ]
    );
    $analyticsData1 = collect();
    for ($i = 0; $i < 24; $i++) {
      $hour = str_pad($i, 2, '0', STR_PAD_LEFT);
      $dateHour = $startDate1->format('Ymd') . $hour;
      $row = collect($query['rows'] ?? [])->first(function ($row) use ($dateHour) {
        return $row[0] === $dateHour;
      });
      if (!$row) {
        $analyticsData1->push([
          'date' => $startDate1->format('M j, Y'),
          'hour' => Carbon::createFromFormat('H', $hour)->format('g:i A'),
          'visitors' => 0,
          'sessions' => 0,
          'pageviews' => 0,
        ]);
      }
      else {
        $analyticsData1->push([
          'date' => Carbon::createFromFormat('YmdH', $row[0])->format('M j, Y'),
          'hour' => Carbon::createFromFormat('YmdH', $row[0])->format('g:i A'),
          'visitors' => (int) $row[1],
          'sessions' => (int) $row[2],
          'pageviews' => (int) $row[3],
        ]);
      }
    }

    Cache::put('analytics_data', $analyticsData1, 15);

    $analyticsByCity = \Analytics::performQuery(
      Period::days(7),
      'ga:users',
      [
        'dimensions' => 'ga:city',
        'metrics' => 'ga:users',
        'filters' => 'ga:country==Pakistan'
      ]
    );

    if ($analyticsByCity->rows) {
      foreach ($analyticsByCity->rows as $rows) {
        "City: {$rows[0]}<br>";
        "User: {$rows[1]}<br>";
      }
    } else {
      echo 'No data available for the selected period.';
    }
    $analyticsByCityByMonth = \Analytics::performQuery(
      Period::days(30),
      'ga:users',
      [
        'dimensions' => 'ga:city',
        'metrics' => 'ga:users',
        'filters' => 'ga:country==Pakistan'
      ]
    );

    if ($analyticsByCityByMonth->rows) {
      foreach ($analyticsByCityByMonth->rows as $rows) {
        "City: {$rows[0]}<br>";
        "User: {$rows[1]}<br>";
      }
    } else {
      echo 'No data available for the selected period.';
    }

    $endDate2   = Carbon::now()->endOfMonth();
    $startDate2 = Carbon::now()->subMonths(11)->startOfMonth();
    $period2    = Period::create($startDate2, $endDate2);
    $analytics2 = app(Analytics::class);
    $response2  = $analytics2->performQuery(
                    $period2,
                    'ga:users',
                    [
                      'dimensions' => 'ga:Month',
                      'sort' => 'ga:Month',
                    ]
                  );

    $monthlyVisitors = collect([]);
    foreach ($response2->rows as $row) {
      $date2            = Carbon::createFromFormat('m', $row[0])->format('m');
      $monthlyVisitors->put($date2, $row[1]);
    }
    return view('verification.dpmisdashboard', compact('popular', 'AnalyticsByDays', 'analyticsData1', 'monthlyVisitors', 'analyticsByCity', 'analyticsByCityByMonth', 'visitorsCount', 'weeklyVisitorsCount'));
  }
  public function index()
  {
    return view('verification.verificationcertificate');
  }
  public function show(Request $request)
  {
 
    $prosthesiss       = Prothesis::select('id', 'name')->get();
    $mequips           = Mequip::select('id', 'name')->get();
    $districts         = Bdistrict::select('id', 'name')->get();
    $boards            = Mboard::select('id', 'name')->get();
    $types             = Type::select('id', 'name')->get();
    $natures           = Nature::select('id', 'name')->get();
    $causes            = Cause::select('id', 'name')->get();

    $data = $request->validate([
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
    ]);

    $regnum = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];


    if ($request['cnic'] != '' || $request['crms'] != '') {
      try {
          if($request['cnic'] != ''){

      $s= $request->cnic;

}else{
    $s = $request->crms;

}

        $in = DB::select("SELECT id from pwdpinfos where cnic = '$s'")[0]->id;
        
           } catch (\Exception $exception) {
        $in = '0';
      }
      $reassessdate = DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in' ");
      if ($reassessdate != "") {
        $dar = DB::select("SELECT rassessmentreports.regn from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ");
        if ($dar == NULL) {
          $date = '';
        } else {
          $date = DB::select("SELECT rassessmentreports.adate from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' order by id desc ")[0]->adate;
        }
      }
      $newdata = DB::select("SELECT reassessments.ddv from reassessments where reassessments.pwdpinfos_id = '$in'");
      $check =  DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in'");

      $rgdep = '';
      $rreggdep = '';

      if (empty($check)) {
        try {
          $rgdep = DB::select("SELECT regdep from assessmentreports where pwdpinfos_id = '$in'")[0]->regdep;

        } catch (\Exception $exe) {
          $rgdep = '';
        }
      } else {
        try {
          $rreggdep = DB::select("SELECT regdep from assessmentreports where pwdpinfos_id = '$in'")[0]->regdep;
        } catch (\Exception $exe) {
          $rreggdep = '';
        }
      }
      if($request['cnic'] != ''){
      $ss = $request->cnic;
}else{
    $ss = $request->crms;
}

      if ($rgdep == 'Not Disabled' || $rreggdep == 'Not Disabled') {
        return redirect()->route('notdisabledverification', $ss);
      }

      if (!empty($check) && empty($newdata)) {
        $pwdpinfos = DB::select("SELECT assessmentreports.*, pwdpinfos.*,users.id ,users.name, users.crms, users.province, users.division, users.district, users.tehsil, users.board, users.email, users.phoneno, docforms.* 
                  FROM pwdpinfos
                  left join users on users.id = pwdpinfos.user_id
                  left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                  where pwdpinfos.cnic = $ss
                ");

        return view('status.userCertificatecopy', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
      } else if (!empty($check)  && !empty($newdata)) {
        try {

          $pwdpinfos = DB::select("SELECT assessmentreports.*, pwdpinfos.*,users.id ,users.name, users.crms, users.province, users.division, users.district, users.tehsil, users.board, users.email, users.phoneno, docforms.* 
                FROM assessmentreports 
                join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join users on users.id = pwdpinfos.user_id
              left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              where pwdpinfos.cnic = '$ss' and assessmentreports.regn is not null
              ");
        
          $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
              where pwdpinfos.cnic = '$ss' and assessmentreports.regn is not null
              ")[0]->adate;

          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));

        } catch (\Exception $e) {
          return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
        }
      } else {
        try {
          $checkCrms = DB::select("SELECT COUNT(*) from users where crms = '$request->cnic'");
               
          if ($checkCrms > 0) {
            $pwdpinfos = DB::select("SELECT assessmentreports.*, pwdpinfos.*,users.id ,users.name, users.crms, users.province, users.division, users.district, users.tehsil, users.board, users.email, users.phoneno, docforms.*  
                        FROM assessmentreports 
                        left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                          left join users on users.id = pwdpinfos.user_id
                                                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                                                where pwdpinfos.cnic = '$ss' and assessmentreports.regn is not null
                                              ");

              $adate = DB::select("SELECT adate FROM assessmentreports left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
                                            where pwdpinfos.cnic = '$ss' 
                                              ")[0]->adate;
            
        
          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));


          } else {
            $pwdpinfos = DB::select("SELECT assessmentreports.*, pwdpinfos.*,users.id ,users.name, users.crms, users.province, users.division, users.district, users.tehsil, users.board, users.email, users.phoneno, docforms.*  
                        FROM assessmentreports 
                          left join users on users.id = pwdpinfos.user_id
                        left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                                                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                                                where pwdpinfos.cnic = '$ss' and assessmentreports.regn is not null
                                              ");
          }
          $adate = DB::select("SELECT adate FROM assessmentreports left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
                                            where pwdpinfos.cnic = '$ss' 
                                              ")[0]->adate;

          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
        } catch (\Exception $e) {
          return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
        }
      }
    } else {
      try {
        $in = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$regnum'")[0]->pwdpinfos_id;
      } catch (\Exception $exception) {
        $in = '0';
      }
      $reassessdate = DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in' ");
      if ($reassessdate != "") {
        $dar = DB::select("SELECT rassessmentreports.regn from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ");

        if ($dar == NULL) {
          $date = '';
        } else {
          $date = DB::select("SELECT rassessmentreports.adate from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ")[0]->adate;
        }
      }

      $newdata = DB::select("SELECT reassessments.ddv from reassessments where reassessments.pwdpinfos_id = '$in'");

      $check =  DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in'");

      if (!empty($check) && empty($newdata)) {
        $pwdpinfos = DB::select("SELECT assessmentreports.*, pwdpinfos.*,users.id ,users.name, users.crms, users.province, users.division, users.district, users.tehsil, users.board, users.email, users.phoneno, docforms.* 
                FROM pwdpinfos
                  left join users on users.id = pwdpinfos.user_id
                left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                where assessmentreports.regnum = '$regnum'
                ");
        return view('status.userCertificatecopy', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
      } else {
        try {
          $pwdpinfos = DB::select("SELECT  assessmentreports.*, pwdpinfos.*,users.id ,users.name, users.crms, users.province, users.division, users.district, users.tehsil, users.board, users.email, users.phoneno, docforms.* FROM assessmentreports 
                  join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join users on users.id = pwdpinfos.user_id
                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                where assessmentreports.regnum = '$regnum'
                  ");
          $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
                where assessmentreports.regnum = '$regnum' and assessmentreports.regn is not null
                  ")[0]->adate;

          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
        } catch (\Exception $e) {
          return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
        }
      }
    }
  }
  // Done
  public function certificateresult($id, Request $request)
  {
    $prosthesiss       = Prothesis::select('id', 'name')->get();
    $mequips           = Mequip::select('id', 'name')->get();
    $districts         = Bdistrict::select('id', 'name')->get();
    $boards            = Mboard::select('id', 'name')->get();
    $types             = Type::select('id', 'name')->get();
    $natures           = Nature::select('id', 'name')->get();
    $causes            = Cause::select('id', 'name')->get();

    $data = $request->validate([
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
    ]);

    $regnum = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];


    if ($id != '') {
      try {
        $in = DB::select("SELECT id from pwdpinfos where cnic = '$id'")[0]->id;
      } catch (\Exception $exception) {
        $in = '0';
      }
      $reassessdate = DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in' ");
      if ($reassessdate != "") {
        $dar = DB::select("SELECT rassessmentreports.regn from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ");
        if ($dar == NULL) {
          $date = '';
        } else {
          $date = DB::select("SELECT rassessmentreports.adate from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' order by id desc ")[0]->adate;
        }
      }
      $newdata = DB::select("SELECT reassessments.ddv from reassessments where reassessments.pwdpinfos_id = '$in'");
      $check =  DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in'");

      $rgdep = '';
      $rreggdep = '';

      if (empty($check)) {
        try {
          $rgdep = DB::select("SELECT regdep from assessmentreports where pwdpinfos_id = '$in'")[0]->regdep;
        } catch (\Exception $exe) {
          $rgdep = '';
        }
      } else {
        try {
          $rreggdep = DB::select("SELECT regdep from assessmentreports where pwdpinfos_id = '$in'")[0]->regdep;
        } catch (\Exception $exe) {
          $rreggdep = '';
        }
      }
      $request->cnic = $id;
      $ss = $request->cnic;
      if ($rgdep == 'Not Disabled' || $rreggdep == 'Not Disabled') {
        return redirect()->route('notdisabledverification', $ss);
      }

      if (!empty($check) && empty($newdata)) {
        $pwdpinfos = DB::select("SELECT *
                  FROM pwdpinfos
                  left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                  where pwdpinfos.cnic = $id
                ");

        return view('status.userCertificatecopy', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
      } else if (!empty($check)  && !empty($newdata)) {
        try {
          $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
              left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              where pwdpinfos.cnic = $id and assessmentreports.regn is not null
              ");
          $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
              where pwdpinfos.cnic = $id and assessmentreports.regn is not null
              ")[0]->adate;

          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
        } catch (\Exception $e) {
          return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
        }
      } else {
        try {
          $checkCrms = DB::select("SELECT COUNT(*) from users where (crms = '$id' or cnic = '$id')");

          if ($checkCrms > 0) {

            $pwdpinfos = DB::select("SELECT * FROM assessmentreports left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                                                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                                                where pwdpinfos.cnic = '$id' and assessmentreports.regn is not null
                                              ");
          } else {
            $pwdpinfos = DB::select("SELECT * FROM assessmentreports left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                                                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                                                where pwdpinfos.cnic = '$id' and assessmentreports.regn is not null
                                              ");
          }

          $adate = DB::select("SELECT adate FROM assessmentreports left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
                                            where pwdpinfos.cnic = '$id'
                                              ")[0]->adate;
          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
        } catch (\Exception $e) {
          return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
        }
      }
    } else {
      try {
        $in = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$regnum'")[0]->pwdpinfos_id;
      } catch (\Exception $exception) {
        $in = '0';
      }

      $reassessdate = DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in' ");
      if ($reassessdate != "") {
        $dar = DB::select("SELECT rassessmentreports.regn from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ");

        if ($dar == NULL) {
          $date = '';
        } else {
          $date = DB::select("SELECT rassessmentreports.adate from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ")[0]->adate;
        }
      }

      $newdata = DB::select("SELECT reassessments.ddv from reassessments where reassessments.pwdpinfos_id = '$in'");

      $check =  DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in'");

      if (!empty($check) && empty($newdata)) {
        $pwdpinfos = DB::select("SELECT *
                FROM pwdpinfos
                left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                where assessmentreports.regnum = '$regnum'
                ");
        return view('status.userCertificatecopy', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
      } else {
        try {
          $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                where assessmentreports.regnum = '$regnum'
                  ");

          $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
                where assessmentreports.regnum = '$regnum' and assessmentreports.regn is not null
                  ")[0]->adate;

          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
        } catch (\Exception $e) {
          return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
        }
      }
    }
  }
  // Done
  public function oldshow(Request $request)
  {
    $data = $request->validate([
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
    ]);
    $regnum = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
    $oldregnum = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';
    return view("verification.showold", compact('oldregnum'));
  }
  // Done
  public function oldshow2015(Request $request)
  {
    $data = $request->validate([
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
    ]);
    $oldreg = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];

    $regnum = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';

    $oldregnum = DB::select("SELECT certificate_image FROM olddatas
     
      where certificate_no = '$oldreg'
       ")[0]->certificate_image;

    return view("verification.showold2015", compact('oldregnum'));
  }
  // Done
  public function newshow($regdt, $regd, $regb, $regn)
  {
    $regnum = 'PCRDP' . '/' . $regdt . '/' . $regd . '/' . $regb . '-PB-' . $regn;

    $prosthesiss       = Prothesis::select('id', 'name')->get();
    $mequips           = Mequip::select('id', 'name')->get();
    $districts         = Bdistrict::select('id', 'name')->get();
    $boards            = Mboard::select('id', 'name')->get();
    $types             = Type::select('id', 'name')->get();
    $natures           = Nature::select('id', 'name')->get();
    $causes            = Cause::select('id', 'name')->get();

    try {
      $in = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$regnum'")[0]->pwdpinfos_id;
    } catch (\Exception $exception) {
      $in = '0';
    }

    $reassessdate = DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in' ");
    if ($reassessdate != "") {
      $dar = DB::select("SELECT rassessmentreports.regn from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ");


      if ($dar == NULL) {
        $date = '';
      } else {

        $date = DB::select("SELECT rassessmentreports.adate from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ")[0]->adate;
      }
    }


    $newdata = DB::select("SELECT reassessments.ddv from reassessments where reassessments.pwdpinfos_id = '$in'");


    $check =  DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in'");


    if (!empty($check) && empty($newdata)) {
      $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
     left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
     
      where assessmentreports.regnum = '$regnum'

       ");
      $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_idwhere assessmentreports.regnum = $regnum and assessmentreports.regn is not null")[0]->adate;

      return view('status.userCertificatecopy', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
    } else if (!empty($check)  && !empty($newdata)) {

      try {
        $pwdpinfos = DB::select("SELECT * FROM rassessmentreports join pwdpinfos on pwdpinfos.id = rassessmentreports.pwdpinfos_id
    left join rdocforms on rdocforms.pwdpinfos_id = rassessmentreports.pwdpinfos_id
   
     where rassessmentreports.regnum = '$regnum' and rassessmentreports.regn is not null
      ");

        $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id where assessmentreports.regnum = '$regnum' ")[0]->adate;

        return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
      } catch (\Exception $e) {

        return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
      }
    } else {

      $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
     left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
     
      where assessmentreports.regnum = '$regnum'
       ");
      $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id where assessmentreports.regnum = '$regnum' ")[0]->adate;

      return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
    }
  }
  // Done
  public function newshow1($regdt, $regd1, $regd2, $regb, $regn)
  {
    $regnum = 'PCRDP' . '/' . $regdt . '/' . $regd1 . '/' . $regd2 . '/' . $regb . '-PB-' . $regn;

    $prosthesiss       = Prothesis::select('id', 'name')->get();
    $mequips           = Mequip::select('id', 'name')->get();
    $districts         = Bdistrict::select('id', 'name')->get();
    $boards            = Mboard::select('id', 'name')->get();
    $types             = Type::select('id', 'name')->get();
    $natures           = Nature::select('id', 'name')->get();
    $causes            = Cause::select('id', 'name')->get();
    try {
      $in = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$regnum'")[0]->pwdpinfos_id;
    } catch (\Exception $exception) {
      $in = '0';
    }

    $reassessdate = DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in' ");
    if ($reassessdate != "") {
      $dar = DB::select("SELECT rassessmentreports.regn from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ");


      if ($dar == NULL) {
        $date = '';
      } else {

        $date = DB::select("SELECT rassessmentreports.adate from rassessmentreports where rassessmentreports.pwdpinfos_id = '$in' ")[0]->adate;
      }
    }


    $newdata = DB::select("SELECT reassessments.ddv from reassessments where reassessments.pwdpinfos_id = '$in'");


    $check =  DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$in'");


    if (!empty($check) && empty($newdata)) {
      $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
     left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
     
      where assessmentreports.regnum = '$regnum'

       ");
      $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  where assessmentreports.regnum = $regnum and assessmentreports.regn is not null ")[0]->adate;

      return view('status.userCertificatecopy', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
    } else if (!empty($check)  && !empty($newdata)) {


      try {

        $pwdpinfos = DB::select("SELECT * FROM rassessmentreports join pwdpinfos on pwdpinfos.id = rassessmentreports.pwdpinfos_id left join rdocforms on rdocforms.pwdpinfos_id = rassessmentreports.pwdpinfos_id where rassessmentreports.regnum = '$regnum' and rassessmentreports.regn is not null ");

        $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id where assessmentreports.regnum = '$regnum'")[0]->adate;

        return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
      } catch (\Exception $e) {

        return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
      }
    } else {

      $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
     left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id where assessmentreports.regnum = '$regnum'");
      $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id where assessmentreports.regnum = '$regnum' ")[0]->adate;

      return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'districts', 'boards', 'date', 'adate'));
    }
  }
  public function bookingindex1(Request $request)
  {
    $data['regdts'] = Regdt::get(["name", "id"]);
    return view('verification.verificationcertificate', $data);
  }
  public function getRDT(Request $request)
  {
    $data['regds'] = Regd::where("regdt_id", $request->regdt_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  public function getRD(Request $request)
  {
    $data['regbs'] = Regb::where("regd_id", $request->regd_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
}
