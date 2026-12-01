<?php

namespace App\Http\Controllers;

use Validator, Redirect, Response, File, DB, Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Docform;
use App\Models\Docprofile;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Pwdpjob;
use App\Models\Pwdpfile;
use App\Models\Degreename;
use App\Models\Uniname;
use App\Models\Majorsub;
use App\Models\Grade;
use App\Models\Regdt;
use App\Models\Regd;
use App\Models\Regb;
use App\Models\Typeofd;
use App\Models\Natureofd;
use App\Models\Causeofd;
use App\Models\Assessmentreport;
use App\Models\Prothesis;
use App\Models\Mequip;
use App\Models\Maindisability;
use App\Models\Disability;
use App\Models\Mequipment;
use App\Models\Mtreatment;
use App\Models\Nature;
use App\Models\Prosthesis;
use App\Models\Type;
use App\Models\Cause;
use App\Models\Adate;

use Illuminate\Http\Request;
use PDF;
use Excel;
use  App\Exports\UsersExport;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class DivisionController extends Controller
{
  // Update Done
  public function dabsdashboard()
  {
    ini_set('memory_limit', '-1');
    $user = Auth::user()->id;
    $pwdpinfo = Pwdpinfo::all();
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts

    $pwds = DB::select("SELECT SUM(totalpwd) as pwd
        from dirp
        LEFT join dirabs on dirp.bid = dirabs.bid
        where dirp.did in $divisiondistricts");

    $totaldabs = DB::select("SELECT *
        from dirp
        LEFT join dirabs on dirp.bid = dirabs.bid
        where dirp.did in $divisiondistricts
        ");
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $docprofiles = Docprofile::all();
    $adate = Appointment::all();
    return view('division.dabsdashboard', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate'));
  }
  // - update search Done
  public function dabdashboardquery(Request $request)
  {
    $user = Auth::user()->id;
    $pwdpinfo = Pwdpinfo::all();
    $pwds = DB::select("SELECT COUNT(id) as pwd from assessmentreports where regn is not null ");
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts
    // D - done-d
    if ($request->adistrict != NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    and bdistricts.division_id = $userdivision
                    and bdistricts.id = '$request->adistrict'
                    GROUP by mboards.name order by mboards.id"
      );
    }
    // DB - done-d
    elseif ($request->adistrict != NULL && $request->aboard != NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    and bdistricts.division_id = $userdivision
                    and bdistricts.id = '$request->adistrict'
                    and mboards.id = '$request->aboard'
                    GROUP by mboards.name order by mboards.id"
      );
    }
    // date_to_from - done-d
    elseif ($request->adistrict == NULL && $request->from_date != NULL && $request->to_date != NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    AND bdistricts.division_id = $userdivision
                    AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                    GROUP by mboards.name order by mboards.id"
      );
    }

    // DB-Date - done-d
    elseif ($request->adistrict != NULL && $request->aboard != NULL && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {

      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    AND bdistricts.division_id = $userdivision
                    AND (users.district = '$request->adistrict')
                    AND (users.board = '$request->aboard')
                    AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                    GROUP by mboards.name order by mboards.id"
      );
    }

    // D-Date - done-d
    elseif ($request->adistrict != NULL && $request->aboard == '' && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {

      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    AND bdistricts.division_id = $userdivision
                    AND (users.district = '$request->adistrict')
                    AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                    GROUP by mboards.name order by mboards.id"
      );
    }

    // new file view
    // gen-Male // done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == 'Male' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as absphy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and assessmentreports.adistrict  in $divisiondistricts  and docforms.typeofd in ('7','6','8') and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,

          COUNT(DISTINCT CASE WHEN   docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,

          COUNT(DISTINCT Case when pwdpinfos.gender='Male' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when  pwdpinfos.gender='Male' and assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");

      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->gender;
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
      // $a = '8-Gen_Male';
      // dd($a);
    }
    // gen-FeMale // done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == 'Female' && $request->fit == NULL) {
      // dd($request->all());
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as absphy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and assessmentreports.adistrict  in $divisiondistricts and docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,

          COUNT(DISTINCT Case when pwdpinfos.gender='Female' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when pwdpinfos.gender='Female' and assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");

      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->gender;
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
      // $a = '9-Gen_FEMale';
      // dd($a);
    }
    // gen-trans // done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == 'Transgender' && $request->fit == NULL) {
      // dd($request->all());
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and pwdpinfos.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as visab,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when pwdpinfos.gender='Transgender' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when pwdpinfos.gender='Transgender' and assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          WHERE pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");
      // dd($totaldabs);

      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->gender;
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
      // $a = '10-Transgender';
      // dd($a);
    }
    // Fit -yes // done
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == 'Yes') {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          and bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id"
      );

      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->fit;
      // $a = '11-FitYEs';
      // dd($a);
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
    }
    // Fit -no // done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == 'No') {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and assessmentreports.fittowork = 'Yes'
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          and bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id"
      );


      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->fit;
      // $a = '12-FitNo';
      // dd($a);
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
    }
    // Yearwise -- done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise != NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          AND pwdpinfos.regdate LIKE '$request->yearwise%'
          GROUP by mboards.name order by mboards.id");
    }
    // Age - done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage != NULL && $request->fromage != NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          AND DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$request->fromage' AND '$request->toage'
          GROUP by mboards.name order by mboards.id");
    }
    // type 1 -done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type1' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          -- absent
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          -- 8 remove at end
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT Case when docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");
      // dd($totaldabs);
      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->type;
      // dd($req);
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
    }
    // type 2 - done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type2' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,
          COUNT(DISTINCT Case when docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id  ");
      // dd($totaldabs);
      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->type;
      // dd($req);
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
    }
    // type 3 - done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type3' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,
          COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id ");
      // dd($totaldabs);
      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->type;
      // dd($req);
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
    }
    // type 4 - done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type4' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,
          COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id ");
      // dd($totaldabs);
      $boards = Mboard::all();
      $docprofiles = Docprofile::all();
      $adate = Appointment::all();
      $districts = Bdistrict::all();
      $req = $request->type;
      // dd($req);
      return  view('frontside.layouts.divisionRAC', compact('totaldabs', 'pwds', 'districts', 'boards', 'docprofiles', 'adate', 'req'));
    } else {
      return redirect()->back()->with('message', 'Kindly select the right search option, those are given on the below button Instructions !');
    }

    $aprovince   = $request->aprovince;
    $adistrict   = $request->adistrict;
    $aboard      = $request->aboard;
    $from_date   = $request->from_date;
    $to_date     = $request->to_date;
    $quatered    = $request->quatered;
    $yearwise    = $request->yearwise;
    $toage      = $request->toage;
    $fromage    = $request->fromage;
    $type       = $request->type;
    $gender     = $request->gender;
    $fit        = $request->type;

    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $docprofiles = Docprofile::all();
    $adate = Appointment::all();

    return  view('frontside.DAB.pdfquery', compact(
      'totaldabs',
      'pwds',
      'districts',
      'boards',
      'docprofiles',
      'adate',
      'aprovince',
      'adistrict',
      'aboard',
      'from_date',
      'to_date',
      'quatered',
      'yearwise',
      'toage',
      'fromage',
      'type',
      'gender',
      'fit'
    ));
  }

  // update PDF - done
  public function pdfdab(Request $request)
  {
    $user = Auth::user()->id;
    $pwdpinfo = Pwdpinfo::all();

    $pwds = DB::select("SELECT COUNT(Distinct id) as pwd from assessmentreports where regn is not null ");
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts
    // D - done-d
    if ($request->adistrict != NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                  COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                  COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN pwdpinfos.id END) as absphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '9'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as visab,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd in ('2','1')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as hearningabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '4'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as intellectualabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                  FROM bdistricts
                  LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                  LEFT JOIN users on mboards.id = users.board
                  LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                  LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                  LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                  LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                  where pwdpinfos.regdate>'2021-10-01'
                  and bdistricts.division_id = $userdivision
                  and bdistricts.id = '$request->adistrict'
                  GROUP by mboards.name order by mboards.id"
      );
    }
    // DB - done-d
    elseif ($request->adistrict != NULL && $request->aboard != NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                  COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                  COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN pwdpinfos.id END) as absphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '9'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as visab,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd in ('2','1')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as hearningabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '4'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as intellectualabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                  FROM bdistricts
                  LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                  LEFT JOIN users on mboards.id = users.board
                  LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                  LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                  LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                  LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                  where pwdpinfos.regdate>'2021-10-01'
                  and bdistricts.division_id = $userdivision
                  and bdistricts.id = '$request->adistrict'
                  and mboards.id = '$request->aboard'
                  GROUP by mboards.name order by mboards.id"
      );
    }
    // date_to_from - done-d
    elseif ($request->adistrict == NULL && $request->from_date != NULL && $request->to_date != NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                  COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                  COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN pwdpinfos.id END) as absphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '9'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as visab,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd in ('2','1')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as hearningabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '4'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as intellectualabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                  FROM bdistricts
                  LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                  LEFT JOIN users on mboards.id = users.board
                  LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                  LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                  LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                  LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                  where pwdpinfos.regdate>'2021-10-01'
                  AND bdistricts.division_id = $userdivision
                  AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                  GROUP by mboards.name order by mboards.id"
      );
    }
    // DB-Date - done-d
    elseif ($request->adistrict != NULL && $request->aboard != NULL && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {

      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                  COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                  COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN pwdpinfos.id END) as absphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '9'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as visab,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd in ('2','1')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as hearningabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '4'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as intellectualabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                  FROM bdistricts
                  LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                  LEFT JOIN users on mboards.id = users.board
                  LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                  LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                  LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                  LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                  where pwdpinfos.regdate>'2021-10-01'
                  AND bdistricts.division_id = $userdivision
                  AND (users.district = '$request->adistrict')
                  AND (users.board = '$request->aboard')
                  AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                  GROUP by mboards.name order by mboards.id"
      );
    }
    // D-Date - done-d
    elseif ($request->adistrict != NULL && $request->aboard == '' && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {

      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                  COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                  COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN pwdpinfos.id END) as absphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '9'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as visab,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd in ('2','1')
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as hearningabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                  COUNT(DISTINCT CASE WHEN
                  pwdpinfos.typeofd = '4'
                  and assessmentreports.adistrict  in $divisiondistricts
                  and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                  and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                  and appointments.ddate < CURDATE()
                  THEN  appointments.pwdpinfos_id END) as intellectualabs,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                  FROM bdistricts
                  LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                  LEFT JOIN users on mboards.id = users.board
                  LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                  LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                  LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                  LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                  where pwdpinfos.regdate>'2021-10-01'
                  AND bdistricts.division_id = $userdivision
                  AND (users.district = '$request->adistrict')
                  AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                  GROUP by mboards.name order by mboards.id"
      );
    }
    // Yearwise -- done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise != NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as absphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '9'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as visab,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd in ('2','1')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as hearningabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '4'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as intellectualabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
        LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where pwdpinfos.regdate>'2021-10-01'
        AND bdistricts.division_id = $userdivision
        AND pwdpinfos.regdate LIKE '$request->yearwise%'
        GROUP by mboards.name order by mboards.id");
    }
    // Age - done-d
    elseif ($request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage != NULL && $request->fromage != NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as absphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '9'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as visab,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd in ('2','1')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as hearningabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '4'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as intellectualabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
        LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where pwdpinfos.regdate>'2021-10-01'
        AND bdistricts.division_id = $userdivision
        AND DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$request->fromage' AND '$request->toage'
        GROUP by mboards.name order by mboards.id");
    } else {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as absphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '9'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as visab,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd in ('2','1')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as hearningabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '4'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as intellectualabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
        LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where pwdpinfos.regdate>'2021-10-01'
        and bdistricts.division_id = $userdivision
        GROUP by mboards.name order by mboards.id"
      );
    }
    // else{
    //   return redirect()->back();
    // }
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $docprofiles = Docprofile::all();
    $adate = Appointment::all();

    $pdf = PDF::loadView('frontside.layouts.pdfdab', array('totaldabs' => $totaldabs, 'pwds' => $pwds, 'districts' => $districts, 'boards' => $boards, 'docprofiles' => $docprofiles, 'adate' => $adate))->setOptions(['defaultFont' => 'sans-serif'])->setPaper('a4', 'landscape');
    return $pdf->download('report.pdf');
  }
  // update PDF - done

  public function pdfquery(Request $request)
  {
    $req = $request->req;
    $user = Auth::user()->id;
    $pwdpinfo = Pwdpinfo::all();
    $pwds = DB::select("SELECT COUNT(Distinct id) as pwd from assessmentreports where regn is not null ");
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts

    // type 1 - done-d0
    if ($req == 'type1') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          -- absent
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          -- 8 remove at end
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT Case when docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");
    }
    // type 2 - done-d0
    elseif ($req == 'type2') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,
          COUNT(DISTINCT Case when docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id  ");
    }
    // type 3- done-d0
    elseif ($req == 'type3') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,
          COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id ");
    }
    // type 4- done-d0
    elseif ($req == 'type4') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,
          COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id ");
    }
    // Yes - done-d0
    elseif ($req == 'Yes') {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and assessmentreports.fittowork = 'Yes'
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and assessmentreports.fittowork = 'Yes'
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and assessmentreports.fittowork = 'Yes'
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and assessmentreports.fittowork = 'Yes'
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    and bdistricts.division_id = $userdivision
                    GROUP by mboards.name order by mboards.id"
      );
    }
    //  NO - done-d0
    elseif ($req == 'No') {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    and bdistricts.division_id = $userdivision
                    GROUP by mboards.name order by mboards.id"
      );
    }
    // Male - done-do
    elseif ($req == 'Male') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");
    }
    // Female - done-do
    elseif ($req == 'Female') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as absphy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and assessmentreports.adistrict  in $divisiondistricts and docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,

          COUNT(DISTINCT Case when pwdpinfos.gender='Female' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when pwdpinfos.gender='Female' and assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");
    }
    // Trans - done-do
    elseif ($req == 'Transgender') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and pwdpinfos.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as visab,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when pwdpinfos.gender='Transgender' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts  and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when pwdpinfos.gender='Transgender' and assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          WHERE pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          GROUP by mboards.name order by mboards.id");
    }
    // year - done
    elseif ($req >= '2021') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          AND pwdpinfos.regdate LIKE '$req%'
          GROUP by mboards.name order by mboards.id");
    }
    // age - done-
    elseif ($age == 'age') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN pwdpinfos.id END) as absphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '9'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as visab,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd in ('2','1')
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as hearningabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN
          pwdpinfos.typeofd = '4'
          and assessmentreports.adistrict  in $divisiondistricts
          and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
          and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
          and appointments.ddate < CURDATE()
          THEN  appointments.pwdpinfos_id END) as intellectualabs,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
          FROM bdistricts
          LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users on mboards.id = users.board
          LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
          LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
          LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
          where pwdpinfos.regdate>'2021-10-01'
          AND bdistricts.division_id = $userdivision
          AND DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$fromage' AND '$toage'
          GROUP by mboards.name order by mboards.id");
    }
    // , 'fromage'=> $fromage, 'toage'=> $toage
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $docprofiles = Docprofile::all();
    $adate = Appointment::all();
    $pdf = PDF::loadView('frontside.DAB.divisionreportpdf', array('totaldabs' => $totaldabs, 'pwds' => $pwds, 'districts' => $districts, 'boards' => $boards, 'docprofiles' => $docprofiles, 'adate' => $adate, 'req' => $req))->setOptions(['defaultFont' => 'sans-serif'])->setPaper('a4', 'landscape');
    return $pdf->download('report.pdf');
  }

  // update start main excel -perfectly work
  public function exportexcel($ext)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts
    $totaldabs = DB::select(
      "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as absphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '9'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as visab,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd in ('2','1')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as hearningabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '4'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as intellectualabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
        LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where pwdpinfos.regdate>'2021-10-01'
        and bdistricts.division_id = $userdivision
        GROUP by mboards.name order by mboards.id"
    );

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'District Name');
    $sheet->setCellValue('B1', 'Board Name');
    $sheet->setCellValue('C1', 'Total PWD');

    $sheet->setCellValue('D1', 'Total Physical Impaird');
    $sheet->setCellValue('E1', 'Absent Physical Impaird');
    $sheet->setCellValue('F1', 'Female Physical Impaird');
    $sheet->setCellValue('G1', 'Male Physical Impaird');
    $sheet->setCellValue('H1', 'Trans* Physical Impaird');

    $sheet->setCellValue('I1', 'Total Visual Impaired');
    $sheet->setCellValue('J1', 'Absent Visual Impaired');
    $sheet->setCellValue('K1', 'Female Visual Impaired');
    $sheet->setCellValue('L1', 'Male Visual Impaired');
    $sheet->setCellValue('M1', 'Trans* Visual Impaired');

    $sheet->setCellValue('N1', 'Total Hearing Impaired');
    $sheet->setCellValue('O1', 'Absent Hearing Impaired');
    $sheet->setCellValue('P1', 'Female Hearing Impaired');
    $sheet->setCellValue('Q1', 'Male Hearing Impaired');
    $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

    $sheet->setCellValue('S1', 'Total Intellectual Impaired');
    $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
    $sheet->setCellValue('U1', 'Female Intellectual Impaired');
    $sheet->setCellValue('V1', 'Male Intellectual Impaired');
    $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

    $sheet->setCellValue('X1', 'FIt');
    $sheet->setCellValue('Y1', 'Not Fit');
    $rows = 2;
    foreach ($totaldabs as $type) {
      $sheet->setCellValue('A' . $rows, $type->dname);
      $sheet->setCellValue('B' . $rows, $type->bname);
      $sheet->setCellValue('c' . $rows, $type->totalpwd);
      $sheet->setCellValue('D' . $rows, $type->phy);
      $sheet->setCellValue('E' . $rows, $type->absphy);
      $sheet->setCellValue('F' . $rows, $type->mphy);
      $sheet->setCellValue('G' . $rows, $type->fphy);
      $sheet->setCellValue('H' . $rows, $type->tphy);
      $sheet->setCellValue('I' . $rows, $type->vis);
      $sheet->setCellValue('J' . $rows, $type->visab);
      $sheet->setCellValue('K' . $rows, $type->mvis);
      $sheet->setCellValue('L' . $rows, $type->fvis);
      $sheet->setCellValue('M' . $rows, $type->tvis);
      $sheet->setCellValue('N' . $rows, $type->hearning);
      $sheet->setCellValue('O' . $rows, $type->hearningabs);
      $sheet->setCellValue('P' . $rows, $type->mhearning);
      $sheet->setCellValue('Q' . $rows, $type->fhearning);
      $sheet->setCellValue('R' . $rows, $type->thearning);
      $sheet->setCellValue('S' . $rows, $type->intellectual);
      $sheet->setCellValue('T' . $rows, $type->intellectualabs);
      $sheet->setCellValue('U' . $rows, $type->mintellectual);
      $sheet->setCellValue('V' . $rows, $type->fintellectual);
      $sheet->setCellValue('W' . $rows, $type->tintellectual);
      $sheet->setCellValue('X' . $rows, $type->fittowork);
      $sheet->setCellValue('Y' . $rows, $type->notfittowork);
      $rows++;
    }
    $fileName = "report." . $ext;

    if ($ext == 'xlsx') {
      $writer = new Xlsx($spreadsheet);
    } else if ($ext == 'xls') {
      $writer = new Xls($spreadsheet);
    }
    $writer->save("export/" . $fileName);
    header("Content-Type: application/vnd.ms-excel");
    return redirect(url('/') . "/export/" . $fileName);
  }
  // end main excel

  // update EXCEL QUERY  -perfectly work
  public function exceldab(Request $request, $ext)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts
    // D -d
    if ($request->adistrict != NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    and bdistricts.division_id = $userdivision
                    and bdistricts.id = '$request->adistrict'
                    GROUP by mboards.name order by mboards.id"
      );
    }
    // DB -d
    elseif ($request->adistrict != NULL && $request->aboard != NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    and bdistricts.division_id = $userdivision
                    and bdistricts.id = '$request->adistrict'
                    and mboards.id = '$request->aboard'
                    GROUP by mboards.name order by mboards.id"
      );
    }
    //date_to_from -d
    elseif ($request->adistrict == NULL && $request->from_date != NULL && $request->to_date != NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    AND bdistricts.division_id = $userdivision
                    AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                    GROUP by mboards.name order by mboards.id"
      );
    }
    // DB-Date -d
    elseif ($request->adistrict != NULL && $request->aboard != NULL && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    AND bdistricts.division_id = $userdivision
                    AND (users.district = '$request->adistrict')
                    AND (users.board = '$request->aboard')
                    AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                    GROUP by mboards.name order by mboards.id"
      );
    }
    //D-Date -d
    elseif ($request->adistrict != NULL && $request->aboard == '' && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                    COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
                    COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN pwdpinfos.id END) as absphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '9'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as visab,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd in ('2','1')
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as hearningabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

                    COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
                    COUNT(DISTINCT CASE WHEN
                    pwdpinfos.typeofd = '4'
                    and assessmentreports.adistrict  in $divisiondistricts
                    and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                    and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                    and appointments.ddate < CURDATE()
                    THEN  appointments.pwdpinfos_id END) as intellectualabs,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
                    COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
                    COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
                    FROM bdistricts
                    LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                    LEFT JOIN users on mboards.id = users.board
                    LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                    LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                    LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                    LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                    where pwdpinfos.regdate>'2021-10-01'
                    AND bdistricts.division_id = $userdivision
                    AND (users.district = '$request->adistrict')
                    AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
                    GROUP by mboards.name order by mboards.id"
      );
    }
    // Age - d
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage != NULL && $request->fromage != NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as absphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '9'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as visab,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd in ('2','1')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as hearningabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '4'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as intellectualabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
        LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where pwdpinfos.regdate>'2021-10-01'
        AND bdistricts.division_id = $userdivision
        AND DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$request->fromage' AND '$request->toage'
        GROUP by mboards.name order by mboards.id");
    }
    // Yearwise -- d
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise != NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as absphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '9'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as visab,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd in ('2','1')
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as hearningabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '4'
        and assessmentreports.adistrict  in $divisiondistricts
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as intellectualabs,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict  in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'  and assessmentreports.adistrict  in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
        LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where pwdpinfos.regdate>'2021-10-01'
        AND bdistricts.division_id = $userdivision
        AND pwdpinfos.regdate LIKE '$request->yearwise%'
        GROUP by mboards.name order by mboards.id");
    }
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'District Name');
    $sheet->setCellValue('B1', 'Board Name');
    $sheet->setCellValue('C1', 'Total PWD');

    $sheet->setCellValue('D1', 'Total Physical Impaird');
    $sheet->setCellValue('E1', 'Absent Physical Impaird');
    $sheet->setCellValue('F1', 'Male Physical Impaird');
    $sheet->setCellValue('G1', 'Female Physical Impaird');
    $sheet->setCellValue('H1', 'Trans* Physical Impaird');

    $sheet->setCellValue('I1', 'Total Visual Impaired');
    $sheet->setCellValue('J1', 'Absent Visual Impaired');
    $sheet->setCellValue('K1', 'Male Visual Impaired');
    $sheet->setCellValue('L1', 'Female Visual Impaired');
    $sheet->setCellValue('M1', 'Trans* Visual Impaired');

    $sheet->setCellValue('N1', 'Total Hearing Impaired');
    $sheet->setCellValue('O1', 'Absent Hearing Impaired');
    $sheet->setCellValue('P1', 'Male Hearing Impaired');
    $sheet->setCellValue('Q1', 'Female Hearing Impaired');
    $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

    $sheet->setCellValue('S1', 'Total Intellectual Impaired');
    $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
    $sheet->setCellValue('U1', 'Male Intellectual Impaired');
    $sheet->setCellValue('V1', 'Female Intellectual Impaired');
    $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

    $sheet->setCellValue('X1', 'Fit');
    $sheet->setCellValue('Y1', 'Not Fit');
    $rows = 2;
    foreach ($totaldabs as $type) {
      $sheet->setCellValue('A' . $rows, $type->dname);
      $sheet->setCellValue('B' . $rows, $type->bname);
      $sheet->setCellValue('c' . $rows, $type->totalpwd);
      $sheet->setCellValue('D' . $rows, $type->phy);
      $sheet->setCellValue('E' . $rows, $type->absphy);
      $sheet->setCellValue('F' . $rows, $type->mphy);
      $sheet->setCellValue('G' . $rows, $type->fphy);
      $sheet->setCellValue('H' . $rows, $type->tphy);
      $sheet->setCellValue('I' . $rows, $type->vis);
      $sheet->setCellValue('J' . $rows, $type->visab);
      $sheet->setCellValue('K' . $rows, $type->mvis);
      $sheet->setCellValue('L' . $rows, $type->fvis);
      $sheet->setCellValue('M' . $rows, $type->tvis);
      $sheet->setCellValue('N' . $rows, $type->hearning);
      $sheet->setCellValue('O' . $rows, $type->hearningabs);
      $sheet->setCellValue('P' . $rows, $type->mhearning);
      $sheet->setCellValue('Q' . $rows, $type->fhearning);
      $sheet->setCellValue('R' . $rows, $type->thearning);
      $sheet->setCellValue('S' . $rows, $type->intellectual);
      $sheet->setCellValue('T' . $rows, $type->intellectualabs);
      $sheet->setCellValue('U' . $rows, $type->mintellectual);
      $sheet->setCellValue('V' . $rows, $type->fintellectual);
      $sheet->setCellValue('W' . $rows, $type->tintellectual);
      $sheet->setCellValue('X' . $rows, $type->fittowork);
      $sheet->setCellValue('Y' . $rows, $type->notfittowork);
      $rows++;
    }
    $fileName = "report." . $ext;
    $writer = new Xlsx($spreadsheet);
    $writer->save("export/" . $fileName);
    header("Content-Type: application/vnd.ms-excel");
    return redirect(url('/') . "/export/" . $fileName);
  }
  // end
  // update excel director start
  public function excelquery(Request $request)
  {
    $req = $request->req;

    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts
    // type 1 - EXCEL QUERY done
    if ($req == 'type1') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            -- absent
            COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN pwdpinfos.id END) as absphy,
            -- 8 remove at end
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT Case when docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            AND bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id");

      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total Physical Impaird');
      $sheet->setCellValue('D1', 'Absent Physical Impaird');
      $sheet->setCellValue('F1', 'Male Physical Impaird');
      $sheet->setCellValue('E1', 'Female Physical Impaird');
      $sheet->setCellValue('G1', 'Trans* Physical Impaird');
      $sheet->setCellValue('H1', 'Fit');
      $sheet->setCellValue('I1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);
        $sheet->setCellValue('C' . $rows, $type->phy);
        $sheet->setCellValue('D' . $rows, $type->absphy);
        $sheet->setCellValue('E' . $rows, $type->mphy);
        $sheet->setCellValue('F' . $rows, $type->fphy);
        $sheet->setCellValue('G' . $rows, $type->tphy);
        $sheet->setCellValue('H' . $rows, $type->fittowork);
        $sheet->setCellValue('I' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    // type 2 -  EXCEL QUERY done
    elseif ($req == 'type2') {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd = '9'
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as visab,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,
            COUNT(DISTINCT Case when docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            AND bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id  ");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total Visual Impaired');
      $sheet->setCellValue('D1', 'Absent Visual Impaired');
      $sheet->setCellValue('E1', 'Male Visual Impaired');
      $sheet->setCellValue('F1', 'Female Visual Impaired');
      $sheet->setCellValue('G1', 'Trans* Visual Impaired');
      $sheet->setCellValue('H1', 'Fit');
      $sheet->setCellValue('I1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);
        $sheet->setCellValue('C' . $rows, $type->vis);
        $sheet->setCellValue('D' . $rows, $type->visab);
        $sheet->setCellValue('E' . $rows, $type->mvis);
        $sheet->setCellValue('F' . $rows, $type->fvis);
        $sheet->setCellValue('G' . $rows, $type->tvis);
        $sheet->setCellValue('H' . $rows, $type->fittowork);
        $sheet->setCellValue('I' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    // type 3- EXCEL QUERY done
    elseif ($req == 'type3') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd in ('2','1')
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as hearningabs,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,
            COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            AND bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id ");

      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Hearing Impaired');
      $sheet->setCellValue('D1', 'Absent Hearing Impaired');
      $sheet->setCellValue('E1', 'Male Hearing Impaired');
      $sheet->setCellValue('F1', 'Female Hearing Impaired');
      $sheet->setCellValue('G1', 'Trans* Hearing Impaired');
      $sheet->setCellValue('H1', 'FIt');
      $sheet->setCellValue('I1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);
        $sheet->setCellValue('C' . $rows, $type->hearning);
        $sheet->setCellValue('D' . $rows, $type->hearningabs);
        $sheet->setCellValue('E' . $rows, $type->mhearning);
        $sheet->setCellValue('F' . $rows, $type->fhearning);
        $sheet->setCellValue('G' . $rows, $type->thearning);
        $sheet->setCellValue('H' . $rows, $type->fittowork);
        $sheet->setCellValue('I' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    // type 4- EXCEL QUERY done
    elseif ($req == 'type4') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd = '4'
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as intellectualabs,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,
            COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            AND bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id ");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Intellectual Impaired');
      $sheet->setCellValue('D1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('E1', 'Male Intellectual Impaired');
      $sheet->setCellValue('F1', 'Female Intellectual Impaired');
      $sheet->setCellValue('G1', 'Trans* Intellectual Impaired');
      $sheet->setCellValue('H1', 'FIt');
      $sheet->setCellValue('I1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);
        $sheet->setCellValue('C' . $rows, $type->intellectual);
        $sheet->setCellValue('D' . $rows, $type->intellectualabs);
        $sheet->setCellValue('E' . $rows, $type->mintellectual);
        $sheet->setCellValue('F' . $rows, $type->fintellectual);
        $sheet->setCellValue('G' . $rows, $type->tintellectual);
        $sheet->setCellValue('H' . $rows, $type->fittowork);
        $sheet->setCellValue('I' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    // Yes - EXCEL QUERY done
    elseif ($req == 'Yes') {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN pwdpinfos.id END) as absphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd = '9'
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as visab,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd in ('2','1')
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as hearningabs,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict in $divisiondistricts  and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd = '4'
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as intellectualabs,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

            COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork
            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            and bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id"
      );
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total PWD');

      $sheet->setCellValue('D1', 'Total Physical Impaird');
      $sheet->setCellValue('E1', 'Absent Physical Impaird');
      $sheet->setCellValue('F1', 'Male Physical Impaird');
      $sheet->setCellValue('G1', 'Female Physical Impaird');
      $sheet->setCellValue('H1', 'Trans* Physical Impaird');

      $sheet->setCellValue('I1', 'Total Visual Impaired');
      $sheet->setCellValue('J1', 'Absent Visual Impaired');
      $sheet->setCellValue('K1', 'Male Visual Impaired');
      $sheet->setCellValue('L1', 'Female Visual Impaired');
      $sheet->setCellValue('M1', 'Trans* Visual Impaired');

      $sheet->setCellValue('N1', 'Total Hearing Impaired');
      $sheet->setCellValue('O1', 'Absent Hearing Impaired');
      $sheet->setCellValue('P1', 'Male Hearing Impaired');
      $sheet->setCellValue('Q1', 'Female Hearing Impaired');
      $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

      $sheet->setCellValue('S1', 'Total Intellectual Impaired');
      $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('U1', 'Male Intellectual Impaired');
      $sheet->setCellValue('V1', 'Female Intellectual Impaired');
      $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

      $sheet->setCellValue('X1', 'Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);
        $sheet->setCellValue('c' . $rows, $type->totalpwd);
        $sheet->setCellValue('D' . $rows, $type->phy);
        $sheet->setCellValue('E' . $rows, $type->absphy);
        $sheet->setCellValue('F' . $rows, $type->mphy);
        $sheet->setCellValue('G' . $rows, $type->fphy);
        $sheet->setCellValue('H' . $rows, $type->tphy);
        $sheet->setCellValue('I' . $rows, $type->vis);
        $sheet->setCellValue('J' . $rows, $type->visab);
        $sheet->setCellValue('K' . $rows, $type->mvis);
        $sheet->setCellValue('L' . $rows, $type->fvis);
        $sheet->setCellValue('M' . $rows, $type->tvis);
        $sheet->setCellValue('N' . $rows, $type->hearning);
        $sheet->setCellValue('O' . $rows, $type->hearningabs);
        $sheet->setCellValue('P' . $rows, $type->mhearning);
        $sheet->setCellValue('Q' . $rows, $type->fhearning);
        $sheet->setCellValue('R' . $rows, $type->thearning);
        $sheet->setCellValue('S' . $rows, $type->intellectual);
        $sheet->setCellValue('T' . $rows, $type->intellectualabs);
        $sheet->setCellValue('U' . $rows, $type->mintellectual);
        $sheet->setCellValue('V' . $rows, $type->fintellectual);
        $sheet->setCellValue('W' . $rows, $type->tintellectual);
        $sheet->setCellValue('X' . $rows, $type->fittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    //  NO -EXCEL QUERY done
    elseif ($req == 'No') {
      $totaldabs = DB::select(
        "SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN pwdpinfos.id END) as absphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd = '9'
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as visab,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd in ('2','1')
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as hearningabs,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.adistrict in $divisiondistricts  and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN
            pwdpinfos.typeofd = '4'
            and assessmentreports.adistrict in $divisiondistricts
            and assessmentreports.fittowork = 'Yes'
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as intellectualabs,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,
            COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            and bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id"
      );
      // dd($totaldabs);
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total PWD');

      $sheet->setCellValue('D1', 'Total Physical Impaird');
      $sheet->setCellValue('E1', 'Absent Physical Impaird');
      $sheet->setCellValue('F1', 'Male Physical Impaird');
      $sheet->setCellValue('G1', 'Female Physical Impaird');
      $sheet->setCellValue('H1', 'Trans* Physical Impaird');

      $sheet->setCellValue('I1', 'Total Visual Impaired');
      $sheet->setCellValue('J1', 'Absent Visual Impaired');
      $sheet->setCellValue('K1', 'Male Visual Impaired');
      $sheet->setCellValue('L1', 'Female Visual Impaired');
      $sheet->setCellValue('M1', 'Trans* Visual Impaired');

      $sheet->setCellValue('N1', 'Total Hearing Impaired');
      $sheet->setCellValue('O1', 'Absent Hearing Impaired');
      $sheet->setCellValue('P1', 'Male Hearing Impaired');
      $sheet->setCellValue('Q1', 'Female Hearing Impaired');
      $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

      $sheet->setCellValue('S1', 'Total Intellectual Impaired');
      $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('U1', 'Male Intellectual Impaired');
      $sheet->setCellValue('V1', 'Female Intellectual Impaired');
      $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

      $sheet->setCellValue('X1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);
        $sheet->setCellValue('c' . $rows, $type->totalpwd);

        $sheet->setCellValue('D' . $rows, $type->phy);
        $sheet->setCellValue('E' . $rows, $type->absphy);
        $sheet->setCellValue('F' . $rows, $type->mphy);
        $sheet->setCellValue('G' . $rows, $type->fphy);
        $sheet->setCellValue('H' . $rows, $type->tphy);

        $sheet->setCellValue('I' . $rows, $type->vis);
        $sheet->setCellValue('J' . $rows, $type->visab);
        $sheet->setCellValue('K' . $rows, $type->mvis);
        $sheet->setCellValue('L' . $rows, $type->fvis);
        $sheet->setCellValue('M' . $rows, $type->tvis);

        $sheet->setCellValue('N' . $rows, $type->hearning);
        $sheet->setCellValue('O' . $rows, $type->hearningabs);
        $sheet->setCellValue('P' . $rows, $type->mhearning);
        $sheet->setCellValue('Q' . $rows, $type->fhearning);
        $sheet->setCellValue('R' . $rows, $type->thearning);

        $sheet->setCellValue('S' . $rows, $type->intellectual);
        $sheet->setCellValue('T' . $rows, $type->intellectualabs);
        $sheet->setCellValue('U' . $rows, $type->mintellectual);
        $sheet->setCellValue('V' . $rows, $type->fintellectual);
        $sheet->setCellValue('W' . $rows, $type->tintellectual);

        $sheet->setCellValue('X' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    // Male -EXCEL QUERY done
    elseif ($req == 'Male') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts  and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd in ('7','6','8')
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as absphy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and assessmentreports.adistrict in $divisiondistricts  and docforms.typeofd in ('7','6','8') and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mphy,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd = '9'
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as visab,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd in ('2','1')
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as hearningabs,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,

            COUNT(DISTINCT CASE WHEN   docforms.typeofd= '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and pwdpinfos.typeofd = '4'
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as intellectualabs,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Male' and docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,

            COUNT(DISTINCT Case when pwdpinfos.gender='Male' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when  pwdpinfos.gender='Male' and assessmentreports.fittowork = 'No' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            AND bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Physical Impaird');
      $sheet->setCellValue('D1', 'Absent Physical Impaird');
      $sheet->setCellValue('E1', 'Male Physical Impaird');
      $sheet->setCellValue('F1', 'Total Visual Impaired');
      $sheet->setCellValue('G1', 'Absent Visual Impaired');
      $sheet->setCellValue('H1', 'Male Visual Impaired');
      $sheet->setCellValue('I1', 'Total Hearing Impaired');
      $sheet->setCellValue('J1', 'Absent Hearing Impaired');
      $sheet->setCellValue('K1', 'Male Hearing Impaired');
      $sheet->setCellValue('L1', 'Total Intellectual Impaired');
      $sheet->setCellValue('M1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('N1', 'Male Intellectual Impaired');
      $sheet->setCellValue('O1', 'FIt');
      $sheet->setCellValue('P1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);
        $sheet->setCellValue('C' . $rows, $type->phy);
        $sheet->setCellValue('D' . $rows, $type->absphy);
        $sheet->setCellValue('E' . $rows, $type->mphy);
        $sheet->setCellValue('F' . $rows, $type->vis);
        $sheet->setCellValue('G' . $rows, $type->visab);
        $sheet->setCellValue('H' . $rows, $type->mvis);
        $sheet->setCellValue('I' . $rows, $type->hearning);
        $sheet->setCellValue('J' . $rows, $type->hearningabs);
        $sheet->setCellValue('K' . $rows, $type->mhearning);
        $sheet->setCellValue('L' . $rows, $type->intellectual);
        $sheet->setCellValue('M' . $rows, $type->intellectualabs);
        $sheet->setCellValue('N' . $rows, $type->mintellectual);
        $sheet->setCellValue('O' . $rows, $type->fittowork);
        $sheet->setCellValue('P' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    // Female - EXCEL QUERY done
    elseif ($req == 'Female') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd in ('7','6','8')
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as absphy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fphy,

            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd = '9'
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as visab,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,

            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and assessmentreports.adistrict in $divisiondistricts and docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd in ('2','1')
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as hearningabs,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,

            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and  docforms.typeofd= '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and pwdpinfos.typeofd = '4'
            and assessmentreports.adistrict in $divisiondistricts
            and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
            and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
            and appointments.ddate < CURDATE()
            THEN  appointments.pwdpinfos_id END) as intellectualabs,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Female' and docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,

            COUNT(DISTINCT Case when pwdpinfos.gender='Female' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when pwdpinfos.gender='Female' and assessmentreports.fittowork = 'No' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork

            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            where pwdpinfos.regdate>'2021-10-01'
            AND bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Physical Impaird');
      $sheet->setCellValue('D1', 'Absent Physical Impaird');
      $sheet->setCellValue('E1', 'Female Physical Impaird');

      $sheet->setCellValue('F1', 'Total Visual Impaired');
      $sheet->setCellValue('G1', 'Absent Visual Impaired');
      $sheet->setCellValue('H1', 'Female Visual Impaired');

      $sheet->setCellValue('I1', 'Total Hearing Impaired');
      $sheet->setCellValue('J1', 'Absent Hearing Impaired');
      $sheet->setCellValue('K1', 'Female Hearing Impaired');

      $sheet->setCellValue('L1', 'Total Intellectual Impaired');
      $sheet->setCellValue('M1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('N1', 'Female Intellectual Impaired');

      $sheet->setCellValue('O1', 'FIt');
      $sheet->setCellValue('P1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);

        $sheet->setCellValue('C' . $rows, $type->phy);
        $sheet->setCellValue('D' . $rows, $type->absphy);
        $sheet->setCellValue('E' . $rows, $type->fphy);

        $sheet->setCellValue('F' . $rows, $type->vis);
        $sheet->setCellValue('G' . $rows, $type->visab);
        $sheet->setCellValue('H' . $rows, $type->fvis);

        $sheet->setCellValue('I' . $rows, $type->hearning);
        $sheet->setCellValue('J' . $rows, $type->hearningabs);
        $sheet->setCellValue('K' . $rows, $type->fhearning);

        $sheet->setCellValue('L' . $rows, $type->intellectual);
        $sheet->setCellValue('M' . $rows, $type->intellectualabs);
        $sheet->setCellValue('N' . $rows, $type->fintellectual);

        $sheet->setCellValue('O' . $rows, $type->fittowork);
        $sheet->setCellValue('P' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    }
    // Trans - EXCEL QUERY done
    elseif ($req == 'Transgender') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and pwdpinfos.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as absphy,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('7','6','8') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as visab,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '9' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in  ('2','1') and assessmentreports.adistrict in $divisiondistricts  and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as hearningabs,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd in ('2','1') and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and  docforms.typeofd= '4' and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and  docforms.typeofd= '4' and assessmentreports.adistrict in $divisiondistricts and appointments.pwdpinfos_id not in ('docforms') THEN pwdpinfos.id END) as intellectualabs,
            COUNT(DISTINCT CASE WHEN pwdpinfos.gender='Transgender' and docforms.typeofd = '4' and assessmentreports.adistrict in $divisiondistricts and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,

            COUNT(DISTINCT Case when pwdpinfos.gender='Transgender' and assessmentreports.fittowork = 'Yes' and assessmentreports.adistrict in $divisiondistricts  and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when pwdpinfos.gender='Transgender' and assessmentreports.fittowork = 'No'  and assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null then assessmentreports.pwdpinfos_id end) as notfittowork
            FROM bdistricts
            LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
            LEFT JOIN users on mboards.id = users.board
            LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
            LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            WHERE pwdpinfos.regdate>'2021-10-01'
            AND bdistricts.division_id = $userdivision
            GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Physical Impaird');
      $sheet->setCellValue('D1', 'Absent Physical Impaird');
      $sheet->setCellValue('E1', 'Trans* Physical Impaird');

      $sheet->setCellValue('F1', 'Total Visual Impaired');
      $sheet->setCellValue('G1', 'Absent Visual Impaired');
      $sheet->setCellValue('H1', 'Trans* Visual Impaired');

      $sheet->setCellValue('I1', 'Total Hearing Impaired');
      $sheet->setCellValue('J1', 'Absent Hearing Impaired');
      $sheet->setCellValue('K1', 'Trans* Hearing Impaired');

      $sheet->setCellValue('L1', 'Total Intellectual Impaired');
      $sheet->setCellValue('M1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('N1', 'Trans* Intellectual Impaired');

      $sheet->setCellValue('O1', 'FIt');
      $sheet->setCellValue('P1', 'Not Fit');
      $rows = 2;
      foreach ($totaldabs as $type) {
        $sheet->setCellValue('A' . $rows, $type->dname);
        $sheet->setCellValue('B' . $rows, $type->bname);

        $sheet->setCellValue('C' . $rows, $type->phy);
        $sheet->setCellValue('D' . $rows, $type->absphy);
        $sheet->setCellValue('E' . $rows, $type->tphy);

        $sheet->setCellValue('F' . $rows, $type->vis);
        $sheet->setCellValue('G' . $rows, $type->visab);
        $sheet->setCellValue('H' . $rows, $type->tvis);

        $sheet->setCellValue('I' . $rows, $type->hearning);
        $sheet->setCellValue('J' . $rows, $type->hearningabs);
        $sheet->setCellValue('K' . $rows, $type->thearning);

        $sheet->setCellValue('L' . $rows, $type->intellectual);
        $sheet->setCellValue('M' . $rows, $type->intellectualabs);
        $sheet->setCellValue('N' . $rows, $type->tintellectual);

        $sheet->setCellValue('O' . $rows, $type->fittowork);
        $sheet->setCellValue('P' . $rows, $type->notfittowork);
        $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/" . $fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/') . "/export/" . $fileName);
    } else {
      return redirect()->back();
    }
  }
  // excel director end

  // updated dashboard
  public function dashboard1(Request $request, Bdistrict $districts, Mboard $boards, Pwdpinfo $pwdpinfo, Assessmentreport $assessmentreports)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts

    // new division Boards
    $md = DB::select("SELECT mboards.id FROM `mboards` where bdistrict_id in $divisiondistricts");
    $arrboards = [];
    for ($i = 0; $i < count($md); $i++) {
      $md[$i]->id;
      $m = $md[$i]->id;
      $arrboards[$i] = "'$m'";
    }
    $dboards = implode(', ', $arrboards);
    $divisionboards = "($dboards)";
    // new division Boards

    $old1 = DB::select("SELECT COUNT( DISTINCT certificate_no) as olddata FROM olddatas where district in $divisiondistricts");
    $old2 = DB::select("SELECT COUNT( DISTINCT certificate_no) as oldstdata FROM oldestdatas where district in $divisiondistricts");
    $finalold = ($old1[0]->olddata) + ($old2[0]->oldstdata);
    //
    $qa = DB::select("SELECT COUNT( DISTINCT pwdinfo_id) as qa FROM qas where board_id in $divisionboards");
    $qas = $qa[0]->qa;

    $pwd = DB::select("SELECT * from pwdd
        left join appoc on appoc.id = pwdd.id
        left join assesmentstatc on pwdd.id = assesmentstatc.id
        left join docstatc on pwdd.id = docstatc.id
        left join pred on pwdd.id = pred.id
        where appoc.aboard in $divisionboards
        order by certi desc
     ");
    $oldvendordata = 0;
    for ($i = 0; $i < count($pwd); $i++) {
      $oldvendordata += $pwd[$i]->totalf;
    }

    $pwdpinfos = DB::select(DB::raw("SELECT  pwdpinfos.id, assessmentreports.regn,assessmentreports.swofficerverified,assessmentreports.cmdhqverified,assessmentreports.regdep, assessmentreports.aboard, assessmentreports.pwdpinfos_id,docforms.created_at, docforms.pwdpinfos_id,pwdpinfos.image, assessmentreports.regnum ,docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd,
      assessmentreports.fittowork,pwdpinfos.cnic, pwdpinfos.firstname , pwdpinfos.lastname, assessmentreports.aboard
      FROM assessmentreports LEFT JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
      left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
      "));

    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();

    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();

    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    $data = [];

    /* Graph Data Queries */
    /* PWD Users Disabled Users and Not Disabled Users */
    $pwd_users                        = DB::select('SELECT pwd_total_user FROM `pwd_users`');
    $users_with_disability            = DB::select('SELECT user_with_disablity FROM `user_with_disability`;');
    // ok
    // total PWD divisions

    $data['total_pwd_users'] = DB::select("SELECT COUNT(assessmentreports.regn) As total_pwd_users
          FROM `assessmentreports` LEFT JOIN pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
          WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null")[0]->total_pwd_users;
    $data['total_disable_user']       = $users_with_disability[0]->user_with_disablity ?? '';
    $data['total_not_disable_user']   = $users_with_disability[1]->user_with_disablity ?? '';
    /* End */

    /* Fit to work, Total Yes, Total No */
    $fittowork                    = DB::select('SELECT total_fittowork FROM `fittowork`');
    $Yes_No_fittowork             = DB::select('SELECT yes_no_fittowork FROM `yes_no_fittowork`');

    $data['total_fittowork']      = $fittowork[0]->total_fittowork ?? '';
    $data['total_yes']            = DB::select("SELECT count(distinct pwdpinfos_id) as total FROM `assessmentreports` where assessmentreports.adistrict in $divisiondistricts and fittowork= 'Yes' and regn is not null")[0]->total;
    $data['total_no']             = DB::select("SELECT count(distinct pwdpinfos_id) as total FROM `assessmentreports` where assessmentreports.adistrict in $divisiondistricts and fittowork= 'No' and regn is not null")[0]->total;
    /* End */

    /* Total Gender, Total Male, Total Female */

    $gender                       = DB::select('SELECT * FROM `total_gender`');
    $male_female                  = DB::select('SELECT total_gender FROM `total_male_female`');
    $data['total_genders']        = $gender[0]->total_gender;
    $data['total_male']           =  DB::select("SELECT count(DISTINCT( case when assessmentreports.adistrict in $divisiondistricts and  assessmentreports.regn is not null and pwdpinfos.gender = 'Male' then assessmentreports.pwdpinfos_id end))  as male FROM `assessmentreports` left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id")[0]->male;
    $data['total_female']         =  DB::select("SELECT count(DISTINCT( case when assessmentreports.adistrict in $divisiondistricts and  assessmentreports.regn is not null and pwdpinfos.gender = 'Female' then assessmentreports.pwdpinfos_id end))  as male FROM `assessmentreports` left join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id")[0]->male;
    /* End */
    $data['docforms'] = Type::select('name')->get();
    $data['province'] = Province::get();

    $data['visual_new']           = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE  assessmentreports.regn !="" AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 1');

    $data['visual_old']           = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE assessmentreports.regn !="" AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 9');

    $data['visual_old_2']         = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE assessmentreports.regn !="" AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 21');
    // ok
    $data['total_visual_impaired'] = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null AND docforms.typeofd = 9")[0]->total_visual;

    $data['hearing_new']          = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null AND docforms.typeofd = 1")[0]->total_visual;

    $data['hearing_new_2']        = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null AND docforms.typeofd = 2")[0]->total_visual;


    $data['hearing_old_1']        = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE assessmentreports.regn !="" AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 2');
    $data['hearing_old_2']        = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE assessmentreports.regn !="" AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 10');

    $data['total_hearing'] = $data['hearing_new'] + $data['hearing_new_2'];


    $data['physical_new']         = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null AND docforms.typeofd = 6")[0]->total_visual;
    $data['physical_new_1']       = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null AND docforms.typeofd = 7")[0]->total_visual;
    $data['physical_new_2']       = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null AND docforms.typeofd = 8")[0]->total_visual;
    $data['physical_old_1']       = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE  assessmentreports.regn !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 8');
    $data['physical_old_2']       = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 7');

    $data['total_physical']       = $data['physical_new'] + $data['physical_new_1'] + $data['physical_new_2'];

    $data['intellectual_new']     = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn !=""  AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 4');

    $data['intellectual_old']     = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 3');
    $data['intellectual_old']     = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 5');

    $data['total_intellectual'] = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
      WHERE assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null AND docforms.typeofd = 4")[0]->total_visual;

    $data['neurological_new']     = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn !=""  AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 6');

    $data['neurological_old']       = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn   !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 12');
    $data['neurological_old_1']     = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn   !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 13');
    $data['neurological_old_2']     = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn    !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 7');
    $data['neurological_old_3']     = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE assessmentreports.regn    !=""  AND docforms.created_at < 2022-02-25 AND docforms.typeofd = 9');

    $data['total_neurological']   = $data['neurological_new'][0]->total_visual + $data['neurological_old'][0]->total_visual + $data['neurological_old_1'][0]->total_visual + $data['neurological_old_2'][0]->total_visual + $data['neurological_old_3'][0]->total_visual;

    $data['total_others_skin']          = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd WHERE assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 8');


    $data['total_others_hemophilia']       = DB::select("SELECT COUNT(typeofd) As total_visual FROM `docforms`
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
      LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
      WHERE  assessmentreports.regn is not null AND docforms.typeofd = 3 and assessmentreports.adistrict in $divisiondistricts");
    // dd($data['total_others_hemophilia']);


    $data['total_other_medical']        = DB::select('SELECT COUNT(typeofd) As total_visual FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd WHERE  assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 5');

    $data['total_others'] =  $data['total_others_skin'][0]->total_visual + $data['total_others_hemophilia'][0]->total_visual  + $data['total_other_medical'][0]->total_visual;

    $data['oldfile'] = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) as oldfile FROM assessmentreports LEFT join pwdpinfos on assessmentreports.pwdpinfos_id = pwdpinfos.id WHERE  assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null and pwdpinfos.regdate <= '2021-10-01'")[0]->oldfile;

    $data['certinew'] = DB::select("SELECT COUNT(DISTINCT assessmentreports.pwdpinfos_id) as certi FROM assessmentreports LEFT join pwdpinfos on assessmentreports.pwdpinfos_id = pwdpinfos.id WHERE  assessmentreports.adistrict in $divisiondistricts and assessmentreports.regn is not null and pwdpinfos.regdate > '2021-09-30'")[0]->certi;
    /* End */
    return view('division.dashboard', compact('pwdpinfos', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports', 'finalold', 'qas', 'oldvendordata'), $data);
  }


  // depended dropdown
  public function regbdivision(Request $request)
  {
    $provinceId = $request->input('province_id');

    $data['bdivisions'] = DB::table('divisions')
      ->when($provinceId, function ($query, $provinceId) {
        return $query->where('province_id', $provinceId);
      })
      ->select('id', 'name')
      ->distinct()
      ->orderBy('name')
      ->get();

    return response()->json($data);
  }

  public function registerbdistrict(Request $request)
  {
    $data['bdistricts'] = Bdistrict::where("division_id", $request->division_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }

  public function regmboard(Request $request)
  {
    $data['mboards'] = Mboard::where("bdistrict_id", $request->bdistrict_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }

  public function getadate(Request $request)
  {
    $data['adates'] = Adate::where("mboard_id", $request->mboard_id)
      ->get(["name", "id", "requestfor", "boardnum"]);
    return response()->json($data);
  }
  public function authdivision(Request $request)
  {

    $data['bdivisions'] = DB::table('divisions')->where("id", auth()->user()->division)
      ->get(["name", "id"]);
    return response()->json($data);
  }

  // depended dropdown

  // Doctor route -done
  public function dpcrdpdivision()
  {
    return view('division.divisionforstat');
  }
  public function msdocstat(Request $request)
  {
    $msdoc = DB::select("SELECT count(Distinct docforms.pwdpinfos_id) as docpwd,
  COUNT(assessmentreports.cmdhq) as mspwd, docforms.docfname, docforms.doclname, docforms.pmdc, docforms.docdate,
  assessmentreports.cmdhq , assessmentreports.aboard FROM docforms left join assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
  WHERE docforms.boarddate = '$request->boarddate' and assessmentreports.aboard='$request->aboard'   group by docforms.docfname, assessmentreports.cmdhq");
    // dd($msdoc);
    return view('division.pcrdpMSstatindex', compact('msdoc'));
  }
  // update We - Done
  public function divisionwe(Mboard $mboards, User $users, Request $request)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts

    // new division Boards
    $md = DB::select("SELECT mboards.id FROM `mboards` where bdistrict_id in $divisiondistricts");
    $arrboards = [];
    for ($i = 0; $i < count($md); $i++) {
      $md[$i]->id;
      $m = $md[$i]->id;
      $arrboards[$i] = "'$m'";
    }
    $dboards = implode(', ', $arrboards);
    $divisionboards = "($dboards)";
    // new division Boards
    $users = DB::select("SELECT count(pwdform) as dabtab FROM `pwdd` where pwdform != 0 and pwdd.name NOT LIKE 'THQ%' ");
    $pwd = DB::select("SELECT * from pwdd
        left join appoc on appoc.id = pwdd.id
        left join assesmentstatc on pwdd.id = assesmentstatc.id
        left join docstatc on pwdd.id = docstatc.id
        left join pred on pwdd.id = pred.id
        where appoc.aboard in $divisionboards
        order by certi desc
      ");
    return view('division.divisionwe', ['pwd' => $pwd,], ['users' => $users,]);
  }

  // PAC - Related
  public function divisionbydistrict()
  {
    $types = Type::all();
    return view('division.divisionDistrict', compact('types'));
  }
  public function pacqa(Request $request)
  {
    $provinces = Province::where('id', $request->aprovince)->get();
    $district = DB::table('bdistricts')->where('id', $request->adistrict)->get();
    $division = DB::table('divisions')->where('id', $request->adivision)->get();
    $board =  DB::table('mboards')->where('id', $request->aboard)->get();
    $b = DB::table('mboards')->select('*')->where('id', $request->aboard)->where('bdistrict_id', $request->adistrict)->get();
    $data = json_decode(json_encode($b), true);
    $types = Type::all();
    return view('division.divisionRF', compact('types',  'data', 'provinces', 'district', 'board', 'division'));
  }
  //update Nadra
  public function getAge(Request $request)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts

    // new division Boards
    $md = DB::select("SELECT mboards.id FROM `mboards` where bdistrict_id in $divisiondistricts");
    $arrboards = [];
    for ($i = 0; $i < count($md); $i++) {
      $md[$i]->id;
      $m = $md[$i]->id;
      $arrboards[$i] = "'$m'";
    }
    $dboards = implode(', ', $arrboards);
    $divisionboards = "($dboards)";
    // new division Boards
    $count = DB::select("SELECT Count(DISTINCT appointments.ddate) as c, mboards.name as board, mboards.id as aboard
    FROM `appointments`
    RIGHT join mboards on mboards.id = appointments.aboard
    WHERE appointments.aboard in $divisionboards
    and ddate like '$request->month%'
    GROUP by mboards.id
    ");
    $month = $request->month;
    return  view('division.nadradata', compact('count', 'month'));
  }

  //update  Monthly Reports
  public function dcrcreports(Request $request)
  {
    $userdivision = Auth::user()->division;
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $divisiondistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $divisiondistricts[$i] = "$d";
    }
    // new division Districts
    $district = bdistrict::where('division_id', auth()->user()->division)->get();
    $dcrcs = DB::table('monthly_reports')->whereIn('district_id', $divisiondistricts)->select('*')->paginate(10)->appends(request()->query());
    return view('division.DCRCreport', compact('dcrcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  //update
  public function dcrcshow(Request $request)
  {
    $district = bdistrict::where('division_id', auth()->user()->division)->get();
    if ($request->date != NULL && $request->district == NULL) {
      $dcrcs = DB::table('monthly_reports')->where('date', '=', $request->date)->select('*')->paginate(10)->appends(request()->query());
    } elseif ($request->date != NULL && $request->district != NULL) {
      $dcrcs = DB::table('monthly_reports')->where('date', '=', $request->date)->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());
    } elseif ($request->date == NULL && $request->district != NULL) {
      $dcrcs = DB::table('monthly_reports')->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());
    } else {
      $dcrcs = DB::table('monthly_reports')->select('*')->paginate(10)->appends(request()->query());
    }
    return view('division.DCRCreport', compact('dcrcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // update done
  public function dmcreports(Request $request)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $divisiondistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $divisiondistricts[$i] = "$d";
    }
    // new division Districts
    $district = bdistrict::where('division_id', auth()->user()->division)->get();
    $dmcs = DB::table('monthly_reports')->whereIn('district_id', $divisiondistricts)->select('*')->paginate(10)->appends(request()->query());
    // dd($dmcs);
    return view('division.DMCreport', compact('dmcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // update
  public function showdmcr(Request $request)
  {
    $district = bdistrict::where('division_id', auth()->user()->division)->get();
    if ($request->date != NULL && $request->district == NULL) {
      $dmcs = DB::table('monthly_reports')->where('date', '=', $request->date)->select('*')->paginate(10)->appends(request()->query());
    } elseif ($request->date != NULL && $request->district != NULL) {
      $dmcs = DB::table('monthly_reports')->where('date', '=', $request->date)->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());
    } elseif ($request->date == NULL && $request->district != NULL) {
      $dmcs = DB::table('monthly_reports')->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());
    } else {
      $dmcs = DB::table('monthly_reports')->select('*')->paginate(10)->appends(request()->query());
    }
    return view('division.DMCreport', compact('dmcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // update
  public function dfcreports(Request $request)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $divisiondistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $divisiondistricts[$i] = "$d";
    }
    // new division Districts
    $district = bdistrict::where('division_id', auth()->user()->division)->get();
    $dfcs = DB::table('monthly_reports')->whereIn('district_id', $divisiondistricts)->select('*')->paginate(10)->appends(request()->query());
    return view('division.DFCreport', compact('dfcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // update
  public function showdfc(Request $request)
  {
    $district = bdistrict::where('division_id', auth()->user()->division)->get();
    if ($request->date != NULL && $request->district == NULL) {
      $dfcs = DB::table('monthly_reports')->where('date', '=', $request->date)->select('*')->paginate(10)->appends(request()->query());
    } elseif ($request->date != NULL && $request->district != NULL) {
      $dfcs = DB::table('monthly_reports')->where('date', '=', $request->date)->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());
    } elseif ($request->date == NULL && $request->district != NULL) {
      $dfcs = DB::table('monthly_reports')->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());
    } else {
      $dfcs = DB::table('monthly_reports')->select('*')->paginate(10)->appends(request()->query());
    }
    return view('division.DFCreport', compact('dfcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  //update not use yet this function
  public function allreportsearch(Request $request)
  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $divisiondistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $divisiondistricts[$i] = "$d";
    }
    // new division Districts
    $district = bdistrict::all();
    $dcrcs = DB::table('monthly_reports')->whereIn('district_id', $divisiondistricts)->where('date', '=', $request->date)->select('*')->paginate(10)->appends(request()->query());
    return view('Reports.DCRCreport', compact('dcrcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  //update Verification
  public function verificationform()
  {
    return view('division.verification');
  }
  // update
  public function verificationshow(Request $request, Causeofd $causeofds, Typeofd $typeofds, Natureofd $natureofds, Docform $docforms, Assessmentreport $assessmentreports, Pwdpjob $pwdpjob, Pwdpfile $pwdpfiles, Pwdpinfo $pwdpinfos, Appointment $appointments, Province $provinces, Bdistrict $districts, Mboard $boards)

  {
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $appointments = Appointment::all();
    $provinces = Province::all();
    $districts = bdistrict::where('division_id', auth()->user()->division)->get();
    $boards = Mboard::all();
    $pwdpfiles = Pwdpfile::all();
    $degrees = Degreename::all();
    $uninames = Uniname::all();
    $majorsubs = Majorsub::all();
    $grades = Grade::all();
    $assessmentreports = Assessmentreport::get();
    $docforms = Docform::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();

    $data = $request->validate([
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
    ]);

    $regnum = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];

    $oldregnum = $request['regn'] . '-' . 'DC' . '-' . $request['regb'] . '-' . $request['regd'] . '.' . 'pdf';

    if ($request['cnic'] != '') {

      try {
        $pwdp = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                where pwdpinfos.cnic = '$request->cnic' and assessmentreports.regdep = 'Not Disabled' and assessmentreports.regn is null
              ");
        if (count($pwdp) == 1) {
          $pwdpinfo = DB::table('pwdpinfos')
            ->leftjoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftjoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->where('pwdpinfos.cnic', '=', $request->cnic)
            ->first();
          $districts = Bdistrict::all();
          $boards = Mboard::all();
          return view('status.notdisabledletter', compact('pwdpinfo', 'districts', 'boards'));
        } else {
          $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                  where pwdpinfos.cnic = '$request->cnic' and assessmentreports.regn is not null
                ");
          return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'docforms', 'assessmentreports', 'pwdpfiles', 'appointments', 'provinces', 'districts', 'boards'));
        }
      } catch (\Exception $e) {
        return Redirect::back()->withErrors(['msg' => 'Certificate is not issued']);
      }
    } else {
      $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              where assessmentreports.regnum = '$regnum'
              ");

      return view('dpregformviews.dcertificate.certificate', compact('pwdpinfos', 'types', 'mequips', 'prosthesiss', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'docforms', 'assessmentreports', 'pwdpfiles', 'appointments', 'provinces', 'districts', 'boards'));
    }
  }

  //update for not disabled data
  public function notdisabledindex(Bdistrict $districts, Mboard $boards, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $userdivision = Auth::user()->division;
    // new division Districts
    $dd = Bdistrict::where('division_id', '=', $userdivision)->select('id')->get();
    $arrdistricts = [];
    for ($i = 0; $i < count($dd); $i++) {
      $dd[$i]->id;
      $d = $dd[$i]->id;
      $arrdistricts[$i] = "'$d'";
    }
    $ddistricts = implode(', ', $arrdistricts);
    $divisiondistricts = "($ddistricts)";
    // new division Districts

    // new division Boards
    $md = DB::select("SELECT mboards.id FROM `mboards` where bdistrict_id in $divisiondistricts");
    $arrboards = [];
    for ($i = 0; $i < count($md); $i++) {
      $md[$i]->id;
      $m = $md[$i]->id;
      $arrboards[$i] = "'$m'";
    }
    $dboards = implode(', ', $arrboards);
    $divisionboards = "($dboards)";
    // new division Boards
    $pwdpinfos = DB::select("SELECT pwdpinfos.id, assessmentreports.swofficerverified ,assessmentreports.technicalmverified,assessmentreports.cmdhqverified,assessmentreports.vocationalmverified, assessmentreports.pwdpinfos_id,docforms.pwdpinfos_id,assessmentreports.regdep,assessmentreports.regn,pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork,pwdpinfos.cnic, pwdpinfos.firstname , pwdpinfos.lastname, assessmentreports.aboard, docforms.created_at,docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd
    -- FROM assessmentreports
    -- LEFT JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
    -- left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
    -- WHERE assessmentreports.adistrict in $divisiondistricts
    -- and assessmentreports.aboard = $user1
    -- and assessmentreports.regdep = 'Not Disabled'
    from pwdpinfos
    inner join assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
    inner join docforms on pwdpinfos.id = docforms.pwdpinfos_id
    inner join users on pwdpinfos.user_id = users.id
    WHERE users.division = $userdivision
     and assessmentreports.regdep like 'N%'
    ");
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();

    return view('division.notdisabledindex', compact('pwdpinfos', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  //update Tracking
  public function statuspwd(Request $request)
  {
    // code...
    try {
      $in = DB::select("SELECT id from pwdpinfos where cnic = '$request->q'")[0]->id;

      $appoint = DB::select("SELECT id from appointments where pwdpinfos_id = ' $in'");

      $assessment = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Disabled')->count();

      $doc = DB::select("SELECT id from docforms where pwdpinfos_id = ' $in'");

      $sw = DB::table('assessmentreports')->select('id', 'swofficerverified')->where('pwdpinfos_id', '=',  $in)->where('swofficerverified', '=', 'Yes')->get();

      $tech = DB::table('assessmentreports')->select('id', 'technicalmverified')->where('pwdpinfos_id', '=',  $in)->where('technicalmverified', '=', 'Yes')->get();

      $vocation = DB::table('assessmentreports')->select('id', 'vocationalmverified')->where('pwdpinfos_id', '=',  $in)->where('vocationalmverified', '=', 'Yes')->get();

      $cmd = DB::table('assessmentreports')->select('id', 'cmdhqverified')->where('pwdpinfos_id', '=',  $in)->where('cmdhqverified', '=', 'Yes')->get();

      $regn = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();


      if (empty($in)) {
        $a = 0;
      } else {
        $a = 1;
      }
      if (empty($appoint)) {
        $b = 0;
      } else {
        $b = 1;
      }
      if (empty($assessment)) {
        $c = 0;
      } else {
        $c = 1;
      }
      if (empty($doc)) {
        $d = 0;
      } else {
        $d = 1;
      }
      if ($sw->isEmpty()) {
        $e = 0;
      } else {
        $e = 1;
      }

      if ($tech->isEmpty()) {
        $f = 0;
      } else {
        $f = 1;
      }
      if ($vocation->isEmpty()) {
        $g = 0;
      } else {
        $g = 1;
      }
      if ($cmd->isEmpty()) {
        $h = 0;
      } else {
        $h = 1;
      }
      if ($regn->isEmpty()) {
        $all = 0;
      } else {
        $all = 1;
      }
      $i = 9;
    } catch (\Exception $e) {

      return Redirect::back()->withErrors(['msg' => 'Kindly Enter Correct CNIC/Data Not Found']);
    }
    $pwdp_id = DB::table('pwdpinfos')->where('user_id', $id)->count();

    return view('status.status')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'pwdp_id'));
  }
  // 09-01-23 || Count || PWD Counts || Done
  public function dabstotal(Request $request, Assessmentreport $assessmentreports)
  {
    $userdivision = Auth::user()->division;
    if ($userdivision == 1) {
      $divisiondistricts = "('3','4','28')";
    }
    if ($userdivision == 2) {
      $divisiondistricts = "('10','11','12','20','24','34')";
    }
    if ($userdivision == 3) {
      $divisiondistricts = "('30','14','6','2')";
    }
    if ($userdivision == 4) {
      $divisiondistricts = "('8','18','23','29')";
    }
    if ($userdivision == 5) {
      $divisiondistricts = "('1','15','25','33')";
    }
    if ($userdivision == 6) {
      $divisiondistricts = "('31','27','26')";
    }
    if ($userdivision == 7) {
      $divisiondistricts = "('9','7','35','13')";
    }
    if ($userdivision == 8) {
      $divisiondistricts = "('22','19','16','36')";
    }
    if ($userdivision == 9) {
      $divisiondistricts = "('32','17','21','5')";
    }
    $pwdpinfos = DB::select("SELECT Distinct pwdpinfos.id,assessmentreports.regn, pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork, users.cnic, pwdpinfos.firstname, pwdpinfos.lastname, assessmentreports.aboard, assessmentreports.regdep, docforms.typeofd, docforms.causeofd, docforms.natureofd, assessmentreports.swofficerverified, assessmentreports.technicalmverified, assessmentreports.vocationalmverified, assessmentreports.cmdhqverified
        FROM `bdistricts`
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT join assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        Where assessmentreports.adistrict in $divisiondistricts
        and pwdpinfos.regdate>'2021-10-01'
        and assessmentreports.regn IS NOT NULL");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // -- Physical Impaired Total $phy
  public function phydabstotal(Request $request, Assessmentreport $assessmentreports)
  {
    $userdivision = Auth::user()->division;
    if ($userdivision == 1) {
      $divisiondistricts = "('3','4','28')";
    }
    if ($userdivision == 2) {
      $divisiondistricts = "('10','11','12','20','24','34')";
    }
    if ($userdivision == 3) {
      $divisiondistricts = "('30','14','6','2')";
    }
    if ($userdivision == 4) {
      $divisiondistricts = "('8','18','23','29')";
    }
    if ($userdivision == 5) {
      $divisiondistricts = "('1','15','25','33')";
    }
    if ($userdivision == 6) {
      $divisiondistricts = "('31','27','26')";
    }
    if ($userdivision == 7) {
      $divisiondistricts = "('9','7','35','13')";
    }
    if ($userdivision == 8) {
      $divisiondistricts = "('22','19','16','36')";
    }
    if ($userdivision == 9) {
      $divisiondistricts = "('32','17','21','5')";
    }
    $pwdpinfos = DB::select("SELECT Distinct pwdpinfos.id,assessmentreports.regn, pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork, users.cnic, pwdpinfos.firstname, pwdpinfos.lastname, assessmentreports.aboard, assessmentreports.regdep, docforms.typeofd, docforms.causeofd, docforms.natureofd, assessmentreports.swofficerverified, assessmentreports.technicalmverified, assessmentreports.vocationalmverified, assessmentreports.cmdhqverified
        FROM `bdistricts`
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT join assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        Where assessmentreports.adistrict in $divisiondistricts
        and pwdpinfos.regdate>'2021-10-01'
        and docforms.typeofd in ('7','6','8')
        and assessmentreports.regn IS NOT NULL");
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // -- Physical Impaired Male $mphy
  public function mphydabstotal(Request $request, Assessmentreport $assessmentreports)
  {
    $userdivision = Auth::user()->division;
    if ($userdivision == 1) {
      $divisiondistricts = "('3','4','28')";
    }
    if ($userdivision == 2) {
      $divisiondistricts = "('10','11','12','20','24','34')";
    }
    if ($userdivision == 3) {
      $divisiondistricts = "('30','14','6','2')";
    }
    if ($userdivision == 4) {
      $divisiondistricts = "('8','18','23','29')";
    }
    if ($userdivision == 5) {
      $divisiondistricts = "('1','15','25','33')";
    }
    if ($userdivision == 6) {
      $divisiondistricts = "('31','27','26')";
    }
    if ($userdivision == 7) {
      $divisiondistricts = "('9','7','35','13')";
    }
    if ($userdivision == 8) {
      $divisiondistricts = "('22','19','16','36')";
    }
    if ($userdivision == 9) {
      $divisiondistricts = "('32','17','21','5')";
    }
    $pwdpinfos = DB::select("SELECT Distinct pwdpinfos.id,assessmentreports.regn, pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork, users.cnic, pwdpinfos.firstname, pwdpinfos.lastname, assessmentreports.aboard, assessmentreports.regdep, docforms.typeofd, docforms.causeofd, docforms.natureofd, assessmentreports.swofficerverified, assessmentreports.technicalmverified, assessmentreports.vocationalmverified, assessmentreports.cmdhqverified
        FROM `bdistricts`
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT join assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        Where assessmentreports.adistrict in $divisiondistricts
        and pwdpinfos.regdate>'2021-10-01'
        and docforms.typeofd in ('7','6','8')
        and pwdpinfos.gender = 'Male'
        and assessmentreports.regn IS NOT NULL");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // -- Physical Impaired Female $fphy
  public function fphydabstotal(Request $request, Assessmentreport $assessmentreports)
  {
    $userdivision = Auth::user()->division;
    if ($userdivision == 1) {
      $divisiondistricts = "('3','4','28')";
    }
    if ($userdivision == 2) {
      $divisiondistricts = "('10','11','12','20','24','34')";
    }
    if ($userdivision == 3) {
      $divisiondistricts = "('30','14','6','2')";
    }
    if ($userdivision == 4) {
      $divisiondistricts = "('8','18','23','29')";
    }
    if ($userdivision == 5) {
      $divisiondistricts = "('1','15','25','33')";
    }
    if ($userdivision == 6) {
      $divisiondistricts = "('31','27','26')";
    }
    if ($userdivision == 7) {
      $divisiondistricts = "('9','7','35','13')";
    }
    if ($userdivision == 8) {
      $divisiondistricts = "('22','19','16','36')";
    }
    if ($userdivision == 9) {
      $divisiondistricts = "('32','17','21','5')";
    }
    $pwdpinfos = DB::select("SELECT Distinct pwdpinfos.id,assessmentreports.regn, pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork, users.cnic, pwdpinfos.firstname, pwdpinfos.lastname, assessmentreports.aboard, assessmentreports.regdep, docforms.typeofd, docforms.causeofd, docforms.natureofd, assessmentreports.swofficerverified, assessmentreports.technicalmverified, assessmentreports.vocationalmverified, assessmentreports.cmdhqverified
        FROM `bdistricts`
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT join assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        Where assessmentreports.adistrict in $divisiondistricts
        and pwdpinfos.regdate>'2021-10-01'
        and docforms.typeofd in ('7','6','8')
        and pwdpinfos.gender = 'Female'
        and assessmentreports.regn IS NOT NULL");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // -- Physical Impaired transgender $tphy
  public function tphydabstotal(Request $request, Assessmentreport $assessmentreports)
  {
    $userdivision = Auth::user()->division;
    if ($userdivision == 1) {
      $divisiondistricts = "('3','4','28')";
    }
    if ($userdivision == 2) {
      $divisiondistricts = "('10','11','12','20','24','34')";
    }
    if ($userdivision == 3) {
      $divisiondistricts = "('30','14','6','2')";
    }
    if ($userdivision == 4) {
      $divisiondistricts = "('8','18','23','29')";
    }
    if ($userdivision == 5) {
      $divisiondistricts = "('1','15','25','33')";
    }
    if ($userdivision == 6) {
      $divisiondistricts = "('31','27','26')";
    }
    if ($userdivision == 7) {
      $divisiondistricts = "('9','7','35','13')";
    }
    if ($userdivision == 8) {
      $divisiondistricts = "('22','19','16','36')";
    }
    if ($userdivision == 9) {
      $divisiondistricts = "('32','17','21','5')";
    }
    $pwdpinfos = DB::select("SELECT Distinct pwdpinfos.id,assessmentreports.regn, pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork, users.cnic, pwdpinfos.firstname, pwdpinfos.lastname, assessmentreports.aboard, assessmentreports.regdep, docforms.typeofd, docforms.causeofd, docforms.natureofd, assessmentreports.swofficerverified, assessmentreports.technicalmverified, assessmentreports.vocationalmverified, assessmentreports.cmdhqverified
        FROM `bdistricts`
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT join assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        Where assessmentreports.adistrict in $divisiondistricts
        and pwdpinfos.regdate>'2021-10-01'
        and docforms.typeofd in ('7','6','8')
        and pwdpinfos.gender = 'Transgender'
        and assessmentreports.regn IS NOT NULL");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // -- Physical Impaired abs $phyabs
  public function phyabsdabstotal(Request $request, Assessmentreport $assessmentreports)
  {
    $userdivision = Auth::user()->division;
    if ($userdivision == 1) {
      $divisiondistricts = "('3','4','28')";
    }
    if ($userdivision == 2) {
      $divisiondistricts = "('10','11','12','20','24','34')";
    }
    if ($userdivision == 3) {
      $divisiondistricts = "('30','14','6','2')";
    }
    if ($userdivision == 4) {
      $divisiondistricts = "('8','18','23','29')";
    }
    if ($userdivision == 5) {
      $divisiondistricts = "('1','15','25','33')";
    }
    if ($userdivision == 6) {
      $divisiondistricts = "('31','27','26')";
    }
    if ($userdivision == 7) {
      $divisiondistricts = "('9','7','35','13')";
    }
    if ($userdivision == 8) {
      $divisiondistricts = "('22','19','16','36')";
    }
    if ($userdivision == 9) {
      $divisiondistricts = "('32','17','21','5')";
    }
    $pwdpinfos = DB::select("SELECT Distinct pwdpinfos.id,assessmentreports.regn, pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork, users.cnic, pwdpinfos.firstname, pwdpinfos.lastname, assessmentreports.aboard, assessmentreports.regdep, docforms.typeofd, docforms.causeofd, docforms.natureofd, assessmentreports.swofficerverified, assessmentreports.technicalmverified, assessmentreports.vocationalmverified, assessmentreports.cmdhqverified
        FROM `bdistricts`
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT join assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        Where
        appointments.pwdpinfos_id not in (SELECT docforms.pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT assessmentreports.pwdpinfos_id from assessmentreports)
        and bdistricts.division_id in $divisiondistricts
        and pwdpinfos.regdate>'2021-10-01'
        and docforms.typeofd in ('7','6','8')
        and assessmentreports.regn IS NOT NULL");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  // ddone
  public function pwddab($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and pwdpinfos.regdate > '2021-10-01'
        ");
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function phy($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd in ('7','6','8')
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function phymale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd in ('7','6','8')
        and pwdpinfos.gender = 'Male'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function phyfemale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd in ('7','6','8')
        and pwdpinfos.gender = 'Female'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function phytrans($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd in ('7','6','8')
        and pwdpinfos.gender = 'Transgender'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  //
  public function absphy($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN appointments  on appointments.aboard = mboards.id
        LEFT JOIN pwdpinfos on appointments.pwdpinfos_id= pwdpinfos.id
        where pwdpinfos.regdate>'2021-10-01'
        and mboards.id = $id
        and  pwdpinfos.typeofd in ('7','6','8')
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        ");

    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwdabsentdetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  // ddone
  public function visual($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
        LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd = '9'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function visualmale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
         FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd = '9'
        and pwdpinfos.gender = 'Male'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function visualfemale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
         FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd = '9'
        and pwdpinfos.gender = 'Female'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function visualtrans($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
       left join mboards on mboards.bdistrict_id = bdistricts.id
       left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
       left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
       LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
       where mboards.id = $id
       and assessmentreports.regn IS NOT NULL
       and docforms.typeofd = '9'
       and pwdpinfos.gender = 'Transgender'
       and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone

  public function absvisual($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN appointments  on appointments.aboard = mboards.id
        LEFT JOIN pwdpinfos on appointments.pwdpinfos_id= pwdpinfos.id
        where pwdpinfos.regdate>'2021-10-01'
        and mboards.id = $id
        and  pwdpinfos.typeofd = '9'
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        ");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwdabsentdetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  // ddone
  public function hearing($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd in ('2','1')
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  //  done
  public function hearingabs($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN appointments  on appointments.aboard = mboards.id
        LEFT JOIN pwdpinfos on appointments.pwdpinfos_id= pwdpinfos.id
        where pwdpinfos.regdate>'2021-10-01'
        and mboards.id = $id
        and  pwdpinfos.typeofd in ('2','1')
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwdabsentdetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function hearmale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and pwdpinfos.gender = 'Male'
        and docforms.typeofd in ('2','1')
        and pwdpinfos.regdate > '2021-10-01';");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function hearfemale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and pwdpinfos.gender = 'Female'
        and docforms.typeofd in ('2','1')
        and pwdpinfos.regdate > '2021-10-01';");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function heartrans($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and pwdpinfos.gender = 'Transgender'
        and docforms.typeofd in ('2','1')
        and pwdpinfos.regdate > '2021-10-01';");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  // ddone
  public function inte($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd = '4'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }

  // ddone
  public function intmale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd = '4'
        and pwdpinfos.gender = 'Male'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function intfemale($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd = '4'
        and pwdpinfos.gender = 'Female'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function inttrans($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and docforms.typeofd = '4'
        and pwdpinfos.gender = 'transgender'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  //
  public function absint($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN appointments  on appointments.aboard = mboards.id
        LEFT JOIN pwdpinfos on appointments.pwdpinfos_id= pwdpinfos.id
        where pwdpinfos.regdate>'2021-10-01'
        and mboards.id = $id
        and  pwdpinfos.typeofd = '4'
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwdabsentdetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function fitpwd($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and assessmentreports.fittowork = 'Yes'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // ddone
  public function notfitpwd($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;

    $pwdpinfos = DB::select("SELECT *
        FROM bdistricts
        left join mboards on mboards.bdistrict_id = bdistricts.id
        left join users on mboards.id = users.board
       LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
       LEFT JOIN appointments on appointments.pwdpinfos_id = pwdpinfos.id
        left join docforms on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        where mboards.id = $id
        and assessmentreports.regn IS NOT NULL
        and assessmentreports.fittowork = 'No'
        and pwdpinfos.regdate > '2021-10-01'");
    // dd($pwdpinfos);
    $prosthesiss = Prothesis::all();
    $mequips = Mequip::all();
    $provinces = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();
    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('division.pwddetails', compact('pwdpinfos', 'mequips', 'prosthesiss', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'));
  }
  // 16-jan-23
  // public function
 public function dashboard(Request $request)
{
    if ($request->ajax()) {
        // Agar AJAX se aaya hai to sirf partial HTML return karo
        return view('division.dashboard')->render();
    }

    // Agar normal request hai to puri page render ho
    return view('division.dashboard');
}

  public function showTotalBeneficiary()
{
    // Fetch total beneficiaries data from the `CombinedView`
    $beneficiaries = DB::table('CombinedView')->get(); // Add `->get()` to retrieve data

    return view('division.totalbeneficiary', [
        'beneficiaries' => $beneficiaries,
        'header' => ''
    ]);
}


  public function indexdiv()
  {
    $user = Auth::user()->division;


    $districts = DB::connection('mysql3')->select("SELECT * FROM `duadiv` left join duavis on duavis.districtsname = duadiv.districtsname where divid='$user'

      ");


    return view('division.welcomediv', ['districts' => $districts]);
  }

  protected function pwd_regndiv(Request $request)
  {
    $data = [];
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);

    $query = DB::select("
        SELECT *
        FROM pwd_regndiv
        WHERE district IN $divisiondistricts
    ");

    $data = array_merge($data, (array) reset($query));
    return response()->json($data);
  }


  protected function pwd_totalregndiv(Request $request)
  {
    $data  = [];
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);
    $query = DB::select(" SELECT
        COUNT((CASE
            WHEN users.id THEN users.id
        END)) AS totalpwd,
        COUNT((CASE
            WHEN
                ((users.loggedinfrom = 1)
                    AND (users.source IS NULL))
            THEN
                users.id
        END)) AS totalpwdapp,
        COUNT((CASE
            WHEN
                (((users.loggedinfrom IS NULL)
                    OR (users.loggedinfrom = ''))
                    AND (users.created_at >= '2023-05-24 00:00:00')
                    AND (users.source IS NULL))
            THEN
                users.id
        END)) AS totalpwdweb,
        COUNT((CASE
            WHEN
                ((users.source LIKE '%serviceprovider%')
                    AND (users.created_at >= '2023-05-24 00:00:00'))
            THEN
                users.id
        END)) AS totalpwdsp
    FROM
        users
    WHERE
        district IN $divisiondistricts");
    $data  = array_merge($data, (array) reset($query));
    return response()->json($data);
  }

  protected function pwd_appsummarydiv(Request $request)
  {
    $data  = [];
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);
    $query = DB::select("
                  SELECT
        COUNT(DISTINCT (CASE
                WHEN (users.loggedinfrom = 1) THEN users.id
            END)) AS Loggedin
    FROM
        users
        where district in $divisiondistricts
               ");
    $data  = array_merge($data, (array) reset($query));
    return response()->json($data);
  }

  protected function pwd_pmtdiv()
  {
    $data  = [];
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);
    $query = DB::select("SELECT
      COUNT(DISTINCT CASE
              WHEN assessmentreports.fittowork = 'Yes'
                  THEN assessmentreports.id
              END) AS pmtscorefityes,

      COUNT(DISTINCT CASE
              WHEN  assessmentreports.fittowork = 'No'
                  THEN assessmentreports.id
              END) AS pmtscorefitno,

      COUNT(DISTINCT CASE
              WHEN ((assessmentreports.fittowork IS NULL) OR (assessmentreports.fittowork NOT IN ('Yes', 'No')))
                  THEN assessmentreports.id
              END) AS pmtscorefitnull
      FROM pwdpinfos
      inner JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id

      WHERE regn IS NOT NULL and  (assessmentreports.pmtscore IS NOT NULL AND assessmentreports.pmtscore != '0'
      AND assessmentreports.pmtscore != 'Cnic does not exits' AND
        assessmentreports.adistrict IN $divisiondistricts);
    ");
    $data = array_merge($data, (array) reset($query));
    return response()->json($data);
  }

  protected function pwd_signupdiv(Request $request)
  {
    $data = [];
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);

    $query = DB::select("
          SELECT
              COUNT(CASE
                  WHEN DATE(users.created_at) >= '2024-05-02' THEN users.id
              END) AS signup_pwd
          FROM users
          WHERE district IN $divisiondistricts
      ");

    $data = array_merge($data, (array) reset($query));
    return response()->json($data);
  }

  protected function pwd_updatediv()
  {
    $data              = [];
    $userdivision      = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);
    $query                   = DB::select("SELECT
                                COUNT(DISTINCT CASE
                                  WHEN
                                    (appphone is not null OR appimage IS NOT NULL OR apptaddress IS NOT NULL)
                                    AND DATE(users.created_at) >= '2024-05-02'
                                  THEN updateddetails.id
                                END) AS update_pwd1,

                                COUNT(CASE
                                  WHEN
                                  DATE(updateddetails.created_at) >=  '2024-05-02'
                                  THEN updateddetails.id
                                END) AS update_pwd2,

                                COUNT(CASE
                                  WHEN approval = '1'
                                  AND DATE(updateddetails.created_at) >=  '2024-05-02'
                                  THEN updateddetails.id
                                END) AS ddapproved_pwd,

                                COUNT(CASE
                                  WHEN approval = '0'
                                  AND DATE(updateddetails.created_at) >=  '2024-05-02'
                                  THEN updateddetails.id
                                END) AS ddrejected_pwd,

                                COUNT(CASE
                                  WHEN approval IS NULL
                                  AND DATE(updateddetails.created_at) >=  '2024-05-02'
                                  THEN updateddetails.id
                                END) AS ddpending_pwd,

                                COUNT(CASE
                                  WHEN
                                  DATE(updateddetails.created_at) >=  '2024-05-02'
                                  THEN updateddetails.id
                                END) AS ddtotal_pwd

                              FROM updateddetails
                              LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
                              LEFT JOIN users ON pwdpinfos.user_id = users.id
                              WHERE users.district IN $divisiondistricts;
                            ");

    $data = array_merge($data, (array) reset($query));
    return response()->json($data);
  }

  protected function pwd_certifieddiv()
  {
    $data  = [];
    $userdivision      = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);
    $query        = DB::select("SELECT
      COUNT(DISTINCT CASE
      WHEN DATE(users.created_at) >=  '2024-05-02'
        AND  assessmentreports.regn IS NOT NULL
        AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
        THEN assessmentreports.id
      END) AS certified_pwd
      FROM docforms
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
      LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id
      LEFT JOIN users ON pwdpinfos.user_id = users.id
      WHERE users.district IN $divisiondistricts");
    $data = array_merge($data, (array) reset($query));
    return response()->json($data);
  }

  protected function pwd_totalhemophiliadiv()
  {
    $data              = [];
    $userdivision      = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);
    $query        = DB::select("
    SELECT COUNT(typeofd) AS pwd_totalhemophilia
    FROM docforms
    LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
    LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
    WHERE assessmentreports.regn != ''
    AND docforms.typeofd = 3
    AND assessmentreports.adistrict IN $divisiondistricts
    ");
    $data = array_merge($data, (array) reset($query));
    return response()->json($data);
  }

  protected function pwd_complaintdiv()
  {
    $data       = [];
    $divisionid = auth()->user()->division;
    $districtid = DB::SELECT("SELECT * FROM bdistricts where division_id = $divisionid");

    try {
      $response = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/districtcomplaints/' . $divisionid);

      if ($response->successful()) {
        $complaint = $response->json();

        $data['complaint_total']    = $complaint['total'];
        $data['complaint_pending']  = $complaint['pending'];
        $data['complaint_resolved'] = $complaint['resolved'];
      } else {
        $data['complaint_total']    = '0';
        $data['complaint_pending']  = '0';
        $data['complaint_resolved'] = '0';
      }
    } catch (\Exception $e) {
      $data['complaint_total']    = '0';
      $data['complaint_pending']  = '0';
      $data['complaint_resolved'] = '0';
    }
    return response()->json($data);
  }

  protected function livedbytypediv()
  {
    $data = [];
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);

    $queryregtocerti = DB::select("
    SELECT
        COUNT((CASE
            WHEN
                (appointments.pwdpinfos_id NOT IN (SELECT
                        assessmentreports.pwdpinfos_id
                    FROM
                        assessmentreports)
                    AND (appointments.ddate > NOW())
                    AND (users.softdel IS NULL))
            THEN
                pwdpinfos.id
        END)) AS future_appointment,
        COUNT((CASE
            WHEN
                ((assessmentreports.regn IS NULL)
                    AND (users.softdel IS NULL))
            THEN
                assessmentreports.pwdpinfos_id
        END)) AS pending_not_certifired,
        COUNT((CASE
            WHEN
                (appointments.pwdpinfos_id NOT IN (SELECT
                        assessmentreports.pwdpinfos_id
                    FROM
                        assessmentreports)
                    AND (appointments.ddate < NOW())
                    AND (users.softdel IS NULL))
            THEN
                pwdpinfos.id
        END)) AS expire_appointment,
        COUNT((CASE
            WHEN
                (pwdpinfos.id NOT IN (SELECT
                        appointments.pwdpinfos_id
                    FROM
                        appointments)
                    AND pwdpinfos.id NOT IN (SELECT
                        docforms.pwdpinfos_id
                    FROM
                        docforms)
                    AND pwdpinfos.id NOT IN (SELECT
                        assessmentreports.pwdpinfos_id
                    FROM
                        assessmentreports)
                    AND (users.softdel IS NULL)
                    AND (pwdpinfos.created_at < (CURDATE() - INTERVAL 3 MONTH)))
            THEN
                pwdpinfos.id
        END)) AS only_in_infos,
        COUNT((CASE
            WHEN
                (pwdpinfos.id NOT IN (SELECT
                        appointments.pwdpinfos_id
                    FROM
                        appointments)
                    AND pwdpinfos.id NOT IN (SELECT
                        docforms.pwdpinfos_id
                    FROM
                        docforms)
                    AND pwdpinfos.id NOT IN (SELECT
                        assessmentreports.pwdpinfos_id
                    FROM
                        assessmentreports)
                    AND (users.softdel IS NULL))
            THEN
                pwdpinfos.id
        END)) AS onlyApplicants,
        COUNT(pwdpinfos.id) AS Total_infos
    FROM
        (((pwdpinfos
        LEFT JOIN appointments ON ((appointments.pwdpinfos_id = pwdpinfos.id)))
        LEFT JOIN assessmentreports ON ((assessmentreports.pwdpinfos_id = pwdpinfos.id)))
        JOIN users ON ((users.id = pwdpinfos.user_id)))
         WHERE
            users.district IN $divisiondistricts
        ");

    $data = array_merge($data, (array) reset($queryregtocerti));
    return response()->json($data);
  }


  protected function pwd_hcdiv(Request $request)
  {
    $data = [];
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';

    switch ($userdivision) {
      case 1:
        $divisiondistricts = "('3','4','28')";
        break;
      case 2:
        $divisiondistricts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $divisiondistricts = "('30','14','6','2')";
        break;
      case 4:
        $divisiondistricts = "('8','18','23','29')";
        break;
      case 5:
        $divisiondistricts = "('1','15','25','33')";
        break;
      case 6:
        $divisiondistricts = "('31','27','26')";
        break;
      case 7:
        $divisiondistricts = "('9','7','35','13')";
        break;
      case 8:
        $divisiondistricts = "('22','19','16','36')";
        break;
      case 9:
        $divisiondistricts = "('32','17','21','5')";
        break;
      default:
        $divisiondistricts = "('0')";
        break;
    }

    $userdistrict = DB::select("SELECT id FROM bdistricts WHERE division_id = ?", [$userdivision]);

    $query = DB::select("select
      count(distinct case when himmatcards.pwdpinfos_id then himmatcards.pwdpinfos_id end) as total_eligible,
      count(distinct case when assigned_to is not null then himmatcards.pwdpinfos_id end) as total_assigned,
      count(distinct CASE WHEN verification_status IS NOT NULL THEN hc_verifier.pwdpinfos_id END) as Total,
      count(distinct CASE WHEN verification_status = 'Verified' THEN hc_verifier.pwdpinfos_id END) as Verified,
      count(distinct CASE WHEN verification_status = 'Not Verified' THEN hc_verifier.pwdpinfos_id END) as Not_Verified,
      count(distinct CASE WHEN verification_status = 'Not Found' THEN hc_verifier.pwdpinfos_id END) as Not_Found,
      count(distinct CASE WHEN verification_status = 'In Progress' THEN hc_verifier.pwdpinfos_id END) as In_Progress,
      count(distinct CASE WHEN verification_status = 'Died' THEN hc_verifier.pwdpinfos_id END) as Died
    from himmatcards
    left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
    WHERE himmatcards.soft_del IS NULL AND
    himmatcards.district IN $divisiondistricts");

    $data = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  // new function of pmt_certified_stats_div
  public function pmt_certified_stats_div(Request $request)
  {
    $userdivision = auth()->user()->division;
    $divisiondistricts = '';
    switch ($userdivision) {
        case 1:
            $divisiondistricts = ['3','4','28'];
            break;
        case 2:
            $divisiondistricts = ['10','11','12','20','24','34'];
            break;
        case 3:
            $divisiondistricts = ['30','14','6','2'];
            break;
        case 4:
            $divisiondistricts = ['8','18','23','29'];
            break;
        case 5:
            $divisiondistricts = ['1','15','25','33'];
            break;
        case 6:
            $divisiondistricts = ['31','27','26'];
            break;
        case 7:
            $divisiondistricts = ['9','7','35','13'];
            break;
        case 8:
            $divisiondistricts = ['22','19','16','36'];
            break;
        case 9:
            $divisiondistricts = ['32','17','21','5'];
            break;
        default:
            $divisiondistricts = ['0'];
            break;
    }
    $query1 = DB::table('pmt_certified_stats_district')->whereIn('district_id', $divisiondistricts)->get();
    $districts = [];
    foreach ($query1 as $index => $district) {
        $districts[$index] = [
            'negative_scores' => $district->negative_scores,
            'score_between_0_and_26_99' => $district->score_between_0_and_26_99,
            'score_between_27_and_32_99' => $district->score_between_27_and_32_99,
            'score_between_33_and_37_99' => $district->score_between_33_and_37_99,
            'score_between_38_and_44_99' => $district->score_between_38_and_44_99,
            'score_greater_than_44_99' => $district->score_greater_than_44_99,
            'cnic_does_not_exist' => $district->cnic_does_not_exist,

            'notfit_negative_scores' => $district->notfit_negative_scores,
            'notfit_score_between_0_and_26_99' => $district->notfit_score_between_0_and_26_99,
            'notfit_score_between_27_and_32_99' => $district->notfit_score_between_27_and_32_99,
            'notfit_score_between_33_and_37_99' => $district->notfit_score_between_33_and_37_99,
            'notfit_score_between_38_and_44_99' => $district->notfit_score_between_38_and_44_99,
            'notfit_score_greater_than_44_99' => $district->notfit_score_greater_than_44_99,
            'notfit_cnic_does_not_exist' => $district->notfit_cnic_does_not_exist,


            'update_negative_scores' => $district->update_negative_scores,
            'update_score_between_0_and_26_99' => $district->update_score_between_0_and_26_99,
            'update_score_between_27_and_32_99' => $district->update_score_between_27_and_32_99,
            'update_score_between_33_and_37_99' => $district->update_score_between_33_and_37_99,
            'update_score_between_38_and_44_99' => $district->update_score_between_38_and_44_99,
            'update_score_greater_than_44_99' => $district->update_score_greater_than_44_99,
            'update_cnic_does_not_exist' => $district->update_cnic_does_not_exist,

            'DRTC_negative_scores' => $district->DRTC_negative_scores,
            'DRTC_score_between_0_and_26_99' => $district->DRTC_score_between_0_and_26_99,
            'DRTC_score_between_27_and_32_99' => $district->DRTC_score_between_27_and_32_99,
            'DRTC_score_between_33_and_37_99' => $district->DRTC_score_between_33_and_37_99,
            'DRTC_score_between_38_and_44_99' => $district->DRTC_score_between_38_and_44_99,
            'DRTC_score_greater_than_44_99' => $district->DRTC_score_greater_than_44_99,
            'DRTC_cnic_does_not_exist' => $district->DRTC_cnic_does_not_exist,

            'Bait_ul_Maal_negative_scores' => $district->Bait_ul_Maal_negative_scores,
            'Bait_ul_Maal_score_between_0_and_26_99' => $district->Bait_ul_Maal_score_between_0_and_26_99,
            'Bait_ul_Maal_score_between_27_and_32_99' => $district->Bait_ul_Maal_score_between_27_and_32_99,
            'Bait_ul_Maal_score_between_33_and_37_99' => $district->Bait_ul_Maal_score_between_33_and_37_99,
            'Bait_ul_Maal_score_between_38_and_44_99' => $district->Bait_ul_Maal_score_between_38_and_44_99,
            'Bait_ul_Maal_score_greater_than_44_99' => $district->Bait_ul_Maal_score_greater_than_44_99,
            'Bait_ul_Maal_cnic_does_not_exist' => $district->Bait_ul_Maal_cnic_does_not_exist,

            'HamQadam_negative_scores' => $district->HamQadam_negative_scores,
            'HamQadam_score_between_0_and_26_99' => $district->HamQadam_score_between_0_and_26_99,
            'HamQadam_score_between_27_and_32_99' => $district->HamQadam_score_between_27_and_32_99,
            'HamQadam_score_between_33_and_37_99' => $district->HamQadam_score_between_33_and_37_99,
            'HamQadam_score_between_38_and_44_99' => $district->HamQadam_score_between_38_and_44_99,
            'HamQadam_score_greater_than_44_99' => $district->HamQadam_score_greater_than_44_99,
            'HamQadam_cnic_does_not_exist' => $district->HamQadam_cnic_does_not_exist,

            'Zakat_negative_scores' => $district->Zakat_negative_scores,
            'Zakat_score_between_0_and_26_99' => $district->Zakat_score_between_0_and_26_99,
            'Zakat_score_between_27_and_32_99' => $district->Zakat_score_between_27_and_32_99,
            'Zakat_score_between_33_and_37_99' => $district->Zakat_score_between_33_and_37_99,
            'Zakat_score_between_38_and_44_99' => $district->Zakat_score_between_38_and_44_99,
            'Zakat_score_greater_than_44_99' => $district->Zakat_score_greater_than_44_99,
            'Zakat_cnic_does_not_exist' => $district->Zakat_cnic_does_not_exist,

            'kafalatprograme_negative_scores' => $district->kafalatprograme_negative_scores,
            'kafalatprograme_score_between_0_and_26_99' => $district->kafalatprograme_score_between_0_and_26_99,
            'kafalatprograme_score_between_27_and_32_99' => $district->kafalatprograme_score_between_27_and_32_99,
            'kafalatprograme_score_between_33_and_37_99' => $district->kafalatprograme_score_between_33_and_37_99,
            'kafalatprograme_score_between_38_and_44_99' => $district->kafalatprograme_score_between_38_and_44_99,
            'kafalatprograme_score_greater_than_44_99' => $district->kafalatprograme_score_greater_than_44_99,
            'kafalatprograme_cnic_does_not_exist' => $district->kafalatprograme_cnic_does_not_exist,

            'job_negative_scores' => $district->job_negative_scores,
            'job_score_between_0_and_26_99' => $district->job_score_between_0_and_26_99,
            'Job_score_between_27_and_32_99' => $district->Job_score_between_27_and_32_99,
            'Job_score_between_33_and_37_99' => $district->Job_score_between_33_and_37_99,
            'job_score_between_38_and_44_99' => $district->job_score_between_38_and_44_99,
            'job_score_greater_than_44_99' => $district->job_score_greater_than_44_99,
            'job_cnic_does_not_exist' => $district->job_cnic_does_not_exist,

            'elig_negative_scores' => $district->elig_negative_scores,
            'elig_score_between_0_and_26_99' => $district->elig_score_between_0_and_26_99,
            'elig_score_between_27_and_32_99' => $district->elig_score_between_27_and_32_99,
            'elig_score_between_33_and_37_99' => $district->elig_score_between_33_and_37_99,
            'elig_score_between_38_and_44_99' => $district->elig_score_between_38_and_44_99,
            'elig_score_greater_than_44_99' => $district->elig_score_greater_than_44_99,
            'elig_cnic_does_not_exist' => $district->elig_cnic_does_not_exist,

            'PWD_beneficiary_negative_scores' => $district->PWD_beneficiary_negative_scores,
            'PWD_beneficiary_score_between_0_and_26_99' => $district->PWD_beneficiary_score_between_0_and_26_99,
            'PWD_beneficiary_score_between_27_and_32_99' => $district->PWD_beneficiary_score_between_27_and_32_99,
            'PWD_beneficiary_score_between_33_and_37_99' => $district->PWD_beneficiary_score_between_33_and_37_99,
            'PWD_beneficiary_score_between_38_and_44_99' => $district->PWD_beneficiary_score_between_38_and_44_99,
            'PWD_beneficiary_score_greater_than_44_99' => $district->PWD_beneficiary_score_greater_than_44_99,

            'female_elig_negative_scores' => $district->Female_elig_negative_scores,
            'female_elig_score_between_0_and_26_99' => $district->Female_elig_score_between_0_and_26_99,
            'female_elig_score_between_27_and_32_99' => $district->Female_elig_score_between_27_and_32_99,
            'female_elig_score_between_33_and_37_99' => $district->Female_elig_score_between_33_and_37_99,
            'female_elig_score_between_38_and_44_99' => $district->Female_elig_score_between_38_and_44_99,
            'female_elig_score_greater_than_44_99' => $district->Female_elig_score_greater_than_44_99,
            'female_elig_cnic_does_not_exist' => $district->Female_elig_cnic_does_not_exist,

            'verification_negative_scores' => $district->verification_negative_scores,
            'verification_score_between_0_and_26_99' => $district->verification_score_between_0_and_26_99,
            'verification_score_between_27_and_32_99' => $district->verification_score_between_27_and_32_99,
            'verification_score_between_33_and_37_99' => $district->verification_score_between_33_and_37_99,
            'verification_score_between_38_and_44_99' => $district->verification_score_between_38_and_44_99,
            'verification_score_greater_than_44_99' => $district->verification_score_greater_than_44_99,
            'verification_score_less_than_37_99' => $district->verification_score_less_than_37_99,
        ];
    }
    return response()->json(array_values($districts));
  }


  public function divassistiveDevicesCount(Request $request)
  {
    $user = auth()->user()->division;
    $userDivision = DB::table('divisions')->where('id', $user)->first();

    $assistiveDevicesCount = DB::select("
        SELECT
            divisions.id AS division_id,
            divisions.name AS division_name,
            bdistricts.name AS district_name,
            COUNT(CASE WHEN hc_verifier.verification_status = 'Verified' THEN pwdpinfos_id END) AS verified_count,
            COUNT(CASE WHEN hc_verifier.verification_status = 'In Progress' THEN pwdpinfos_id END) AS in_progress_count
        FROM hc_verifier
        LEFT JOIN bdistricts ON bdistricts.id = hc_verifier.district
        LEFT JOIN divisions ON divisions.id = bdistricts.division_id
        WHERE divisions.id = '$userDivision->id'
        and hc_verifier.assistive_device IS NOT NULL
        AND hc_verifier.assistive_device NOT IN (84,85,86,87,88,89,90)
        GROUP BY divisions.id, divisions.name,bdistricts.id
    ");

    $totalVerified = 0;
    $totalNotVerified = 0;
    $totalInProgress = 0;

    foreach ($assistiveDevicesCount as $stat) {
      $totalVerified += $stat->verified_count;
      $totalNotVerified += 0;
      $totalInProgress += $stat->in_progress_count;
    }

    $totalAssistiveDevices = $totalVerified + $totalNotVerified + $totalInProgress;

    $assistiveDevicesStats = DB::select("
        SELECT
            hc_protheses.name,
            COUNT(DISTINCT hc_verifier.id) AS assistive_device_count
        FROM hc_verifier
        LEFT JOIN hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
        LEFT JOIN bdistricts ON bdistricts.id = hc_verifier.district
        LEFT JOIN divisions ON divisions.id = bdistricts.division_id
        WHERE divisions.id = '$userDivision->id'
        AND hc_verifier.verification_status IN ('Verified', 'In Progress')
        AND hc_verifier.assistive_device IS NOT NULL
        AND hc_verifier.assistive_device NOT IN (84,85,86,87,88,89,90)
        GROUP BY hc_protheses.name
    ");

    $totalDevices = array_sum(array_column($assistiveDevicesStats, 'assistive_device_count'));

    return view('division.divassistiveDevicesCount', [
      'assistiveDevicesCount' => $assistiveDevicesCount,
      'totalVerified' => $totalVerified,
      'totalNotVerified' => $totalNotVerified,
      'totalInProgress' => $totalInProgress,
      'totalAssistiveDevices' => $totalAssistiveDevices,
      'assistiveDevicesStats' => $assistiveDevicesStats,
      'totalDevices' => $totalDevices,
    ]);
  }

  public function divassistiveDevicesStats($district, $status)
  {
    $assistiveDevicesStats = DB::select("
        SELECT
           hc_protheses.name,
           COUNT(DISTINCT hc_verifier.id) AS assistive_device_count
           FROM hc_verifier
          LEFT JOIN bdistricts ON bdistricts.id = hc_verifier.district
          LEFT JOIN hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
          WHERE hc_verifier.verification_status = ?
          AND hc_verifier.district = ?
          AND hc_verifier.assistive_device IS NOT NULL
          GROUP BY hc_protheses.name
    ", [$status, $district]);

    $districtName = DB::table('bdistricts')->where('id', $district)->value('name');

    $totalDevices = array_sum(array_column($assistiveDevicesStats, 'assistive_device_count'));

    return view('division.divassistiveDevicesStats', ['assistiveDevicesStats' => $assistiveDevicesStats, 'districtName' => $districtName, 'status' => $status, 'totalDevices' => $totalDevices]);
  }




//   complaint

    public function divisionComplaint(Request $request)
    {
        $division = $request->input('division', 1);
        $complaintsApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccompainthistory?district={$district}";
        $categoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccategory?system_id=156";
        $subcategoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwcsubcategory?category_id=317";

        $headers = [
            'Accept' => 'application/json',
            'secret' => env('API_SECRET', 'UJBJgvHTFCfwBKgeelfscRWeB77RKlABekYgyY0FYpki6mGk8Y8iTPkiK0DgFUOm'),
            'Content-Type' => 'application/json',
        ];

        try {
            $categoriesResponse = Http::withHeaders($headers)->get($categoriesApiUrl);
            $categories = [];
            if ($categoriesResponse->successful()) {
                $categoryData = $categoriesResponse->json();
                if (isset($categoryData['category']) && is_array($categoryData['category'])) {
                    $categories = array_map(function ($cat) {
                        return ['value' => $cat['id'], 'label' => $cat['name']];
                    }, $categoryData['category']);
                }
            } else {
                Log::warning('Categories API request failed', [
                    'status' => $categoriesResponse->status(),
                    'body' => $categoriesResponse->body(),
                ]);
            }

            $subcategoriesResponse = Http::withHeaders($headers)->get($subcategoriesApiUrl);
            $subcategories = [];
            if ($subcategoriesResponse->successful()) {
                $subcategoryData = $subcategoriesResponse->json();
                if (isset($subcategoryData['subcategory']) && is_array($subcategoryData['subcategory'])) {
                    $subcategories = array_map(function ($sub) {
                        return ['value' => $sub['id'], 'label' => $sub['name']];
                    }, $subcategoryData['subcategory']);
                }
            } else {
                Log::warning('Subcategories API request failed', [
                    'status' => $subcategoriesResponse->status(),
                    'body' => $subcategoriesResponse->body(),
                ]);
            }

            $categoryLookup = collect($categories)->keyBy('value')->toArray();
            $subcategoryLookup = collect($subcategories)->keyBy('value')->toArray();

            $complaintsResponse = Http::withHeaders($headers)->get($complaintsApiUrl);
            $complaints = [];

            if ($complaintsResponse->successful()) {
                $data = $complaintsResponse->json();
                if (isset($data['status']) && $data['status'] === 200 && isset($data['complaint']) && is_array($data['complaint'])) {
                    $complaints = array_filter($data['complaint'], function ($item) {
                        return ($item['status'] ?? '') === 'inprocess' && ($item['transfer'] ?? '') === 'L2';
                    });

                    $complaints = array_map(function ($item) use ($categoryLookup, $subcategoryLookup) {
                        $categoryValue = $item['category'] ?? null;
                        $subcategoryValue = $item['subcategory'] ?? null;
                        return [
                            'id' => $item['id'] ?? null,
                            'name' => $item['name'] ?? 'N/A',
                            'cnic' => $item['cnic'] ?? 'N/A',
                            'phoneno' => $item['phoneno'] ?? 'N/A',
                            'complaint_type' => $item['complaint_type'] ?? 'N/A',
                            'complaint_details' => $item['complaint_details'] ?? 'N/A',
                            'reg_date' => $item['reg_date'] ?? 'N/A',
                            'complaint_file' => $item['complaint_file'] ? "https://complaint-swbm-mis.punjab.gov.pk/pics/{$item['complaint_file']}" : null,
                            'complaint_audio' => $item['complaint_audio'] ? "https://complaint-swbm-mis.punjab.gov.pk/audio/{$item['complaint_audio']}" : null,
                            'category' => $categoryValue,
                            'subcategory' => $subcategoryValue,
                            'category_name' => $categoryLookup[$categoryValue]['label'] ?? 'Unknown Category',
                            'subcategory_name' => $subcategoryLookup[$subcategoryValue]['label'] ?? 'Unknown Subcategory',
                            'division_name' => $item['division_name'] ?? 'N/A',
                            'district_name' => $item['district_name'] ?? 'N/A',
                            'status' => $item['status'] ?? 'N/A',
                            'transfer' => $item['transfer'] ?? 'N/A',
                            'l1_remark' => $item['l1_remark'] ?? 'N/A',
                            'l2_remark' => $item['l2_remark'] ?? 'N/A',
                            'l3_remark' => $item['l3_remark'] ?? 'N/A',
                            'l4_remark' => $item['l4_remark'] ?? 'N/A',
                            'l5_remark' => $item['l5_remark'] ?? 'N/A',
                        ];
                    }, array_values($complaints));
                } else {
                    session()->flash('message', 'No complaints found or invalid API response.');
                }
            } else {
                Log::warning('Complaints API request failed', [
                    'status' => $complaintsResponse->status(),
                    'body' => $complaintsResponse->body(),
                ]);
                session()->flash('message', 'Failed to fetch complaints from API.');
            }

            return view('complaintDivision', compact('complaints', 'division', 'categories', 'subcategories'));
        } catch (\Exception $e) {
            Log::error('Error processing complaints', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'An error occurred while loading complaints.');
            return view('complaintDivision', [
                'complaints' => [],
                'division' => $division,
                'categories' => $categories,
                'subcategories' => $subcategories,
            ]);
        }
    }

    public function getComplaintDetails($id, Request $request)
    {
        $division = $request->input('division', 1);
        $complaintsApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccompainthistory?district={$district}";
        $categoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccategory?system_id=156";
        $subcategoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwcsubcategory?category_id=317";

        $headers = [
            'Accept' => 'application/json',
            'secret' => env('API_SECRET', 'UJBJgvHTFCfwBKgeelfscRWeB77RKlABekYgyY0FYpki6mGk8Y8iTPkiK0DgFUOm'),
            'Content-Type' => 'application/json',
        ];

        try {
            $categories = Cache::remember('categories', now()->addHour(), function () use ($headers, $categoriesApiUrl) {
                $response = Http::withHeaders($headers)->get($categoriesApiUrl);
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['category']) && is_array($data['category'])) {
                        return array_map(function ($cat) {
                            return ['value' => $cat['id'], 'label' => $cat['name']];
                        }, $data['category']);
                    }
                }
                return [];
            });

            $subcategories = Cache::remember('subcategories', now()->addHour(), function () use ($headers, $subcategoriesApiUrl) {
                $response = Http::withHeaders($headers)->get($subcategoriesApiUrl);
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['subcategory']) && is_array($data['subcategory'])) {
                        return array_map(function ($sub) {
                            return ['value' => $sub['id'], 'label' => $sub['name']];
                        }, $data['subcategory']);
                    }
                }
                return [];
            });

            $categoryLookup = collect($categories)->keyBy('value')->toArray();
            $subcategoryLookup = collect($subcategories)->keyBy('value')->toArray();

            $complaintsResponse = Http::withHeaders($headers)->get($complaintsApiUrl);
            if ($complaintsResponse->successful()) {
                $data = $complaintsResponse->json();
                if (isset($data['status']) && $data['status'] === 200 && is_array($data['complaint'])) {
                    $complaint = collect($data['complaint'])->firstWhere('id', $id);
                    if ($complaint && ($complaint['status'] ?? '') === 'inprocess' && ($complaint['transfer'] ?? '') === 'L2') {
                        $complaint = [
                            'id' => $complaint['id'] ?? null,
                            'name' => $complaint['name'] ?? 'N/A',
                            'cnic' => $complaint['cnic'] ?? 'N/A',
                            'phoneno' => $complaint['phoneno'] ?? 'N/A',
                            'complaint_type' => $complaint['complaint_type'] ?? 'N/A',
                            'complaint_details' => $complaint['complaint_details'] ?? 'N/A',
                            'reg_date' => $complaint['reg_date'] ?? 'N/A',
                            'complaint_file' => $complaint['complaint_file'] ? "https://complaint-swbm-mis.punjab.gov.pk/pics/{$complaint['complaint_file']}" : null,
                            'complaint_audio' => $complaint['complaint_audio'] ? "https://complaint-swbm-mis.punjab.gov.pk/audio/{$complaint['complaint_audio']}" : null,
                            'category_name' => $categoryLookup[$complaint['category']]['label'] ?? 'Unknown Category',
                            'subcategory_name' => $subcategoryLookup[$complaint['subcategory']]['label'] ?? 'Unknown Subcategory',
                            'division_name' => $complaint['division_name'] ?? 'N/A',
                            'status' => $complaint['status'] ?? 'N/A',
                            'transfer' => $complaint['transfer'] ?? 'N/A',
                            'l1_remark' => $complaint['l1_remark'] ?? 'N/A',
                        ];
                        return response()->json(['complaint' => $complaint], 200);
                    }
                    return response()->json(['message' => 'Complaint not found or does not meet criteria'], 404);
                }
                return response()->json(['message' => 'Invalid API response'], 400);
            }
            Log::warning('Complaint details API request failed', [
                'status' => $complaintsResponse->status(),
                'body' => $complaintsResponse->body(),
            ]);
            return response()->json(['message' => 'Failed to fetch complaint data'], 500);
        } catch (\Exception $e) {
            Log::error('Error fetching complaint details', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['message' => 'Server error'], 500);
        }
    }

    public function refreshComplaints(Request $request)
    {
        $division = $request->input('division', 1);
        $complaintsApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccompainthistory?district={$district}";
        $categoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwccategory?system_id=156";
        $subcategoriesApiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/adwcsubcategory?category_id=317";

        $headers = [
            'Accept' => 'application/json',
            'secret' => env('API_SECRET', 'UJBJgvHTFCfwBKgeelfscRWeB77RKlABekYgyY0FYpki6mGk8Y8iTPkiK0DgFUOm'),
            'Content-Type' => 'application/json',
        ];

        try {
            $categoriesResponse = Http::withHeaders($headers)->get($categoriesApiUrl);
            $categories = [];
            if ($categoriesResponse->successful()) {
                $categoryData = $categoriesResponse->json();
                if (isset($categoryData['category']) && is_array($categoryData['category'])) {
                    $categories = array_map(function ($cat) {
                        return ['value' => $cat['id'], 'label' => $cat['name']];
                    }, $categoryData['category']);
                }
            }

            $subcategoriesResponse = Http::withHeaders($headers)->get($subcategoriesApiUrl);
            $subcategories = [];
            if ($subcategoriesResponse->successful()) {
                $subcategoryData = $subcategoriesResponse->json();
                if (isset($subcategoryData['subcategory']) && is_array($subcategoryData['subcategory'])) {
                    $subcategories = array_map(function ($sub) {
                        return ['value' => $sub['id'], 'label' => $sub['name']];
                    }, $subcategoryData['subcategory']);
                }
            }

            $categoryLookup = collect($categories)->keyBy('value')->toArray();
            $subcategoryLookup = collect($subcategories)->keyBy('value')->toArray();

            $complaintsResponse = Http::withHeaders($headers)->get($complaintsApiUrl);
            $complaints = [];

            if ($complaintsResponse->successful()) {
                $data = $complaintsResponse->json();
                if (isset($data['status']) && $data['status'] === 200 && isset($data['complaint']) && is_array($data['complaint'])) {
                    $complaints = array_filter($data['complaint'], function ($item) {
                        return ($item['status'] ?? '') === 'inprocess' && ($item['transfer'] ?? '') === 'L2';
                    });

                    $complaints = array_map(function ($item) use ($categoryLookup, $subcategoryLookup) {
                        $categoryValue = $item['category'] ?? null;
                        $subcategoryValue = $item['subcategory'] ?? null;
                        return [
                            'id' => $item['id'] ?? null,
                            'name' => $item['name'] ?? 'N/A',
                            'cnic' => $item['cnic'] ?? 'N/A',
                            'phoneno' => $item['phoneno'] ?? 'N/A',
                            'complaint_type' => $item['complaint_type'] ?? 'N/A',
                            'complaint_details' => $item['complaint_details'] ?? 'N/A',
                            'reg_date' => $item['reg_date'] ?? 'N/A',
                            'complaint_file' => $item['complaint_file'] ? "https://complaint-swbm-mis.punjab.gov.pk/pics/{$item['complaint_file']}" : null,
                            'complaint_audio' => $item['complaint_audio'] ? "https://complaint-swbm-mis.punjab.gov.pk/audio/{$item['complaint_audio']}" : null,
                            'category' => $categoryValue,
                            'subcategory' => $subcategoryValue,
                            'category_name' => $categoryLookup[$categoryValue]['label'] ?? 'Unknown Category',
                            'subcategory_name' => $subcategoryLookup[$subcategoryValue]['label'] ?? 'Unknown Subcategory',
                            'division_name' => $item['division_name'] ?? 'N/A',
                            'district_name' => $item['district_name'] ?? 'N/A',
                            'status' => $item['status'] ?? 'N/A',
                            'transfer' => $item['transfer'] ?? 'N/A',
                            'l1_remark' => $item['l1_remark'] ?? 'N/A',
                            'l2_remark' => $item['l2_remark'] ?? 'N/A',
                            'l3_remark' => $item['l3_remark'] ?? 'N/A',
                            'l4_remark' => $item['l4_remark'] ?? 'N/A',
                            'l5_remark' => $item['l5_remark'] ?? 'N/A',
                        ];
                    }, array_values($complaints));
                }
            }

            return response()->json(['complaints' => $complaints], 200);
        } catch (\Exception $e) {
            Log::error('Error refreshing complaints', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['message' => 'Failed to refresh complaints'], 500);
        }
    }

}
