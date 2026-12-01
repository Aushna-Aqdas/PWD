<?php

namespace App\Http\Controllers;

use Validator, Redirect, Response, File, DB, Auth, Hash;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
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
use App\Models\RDocform;
use App\Models\Reassessment;
use App\Models\RAssessmentreports;
use App\Models\Pcrdpno;
use App\Models\Mequipment;
use App\Models\Mtreatment;
use App\Models\Nature;
use App\Models\Prosthesis;
use App\Models\Type;
use App\Models\Cause;
use App\Models\User;
use App\Models\Tevta_training;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class AssessmentreportboardController extends Controller
{
  public function __construct()
  {
    $this->middleware('permission:assessmentreport-list|assessmentreport-create|assessmentreport-edit|assessmentreport-delete', ['only' => ['index', 'store', 'show']]);
    $this->middleware('permission:assessmentreport-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:assessmentreport-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:assessmentreport-delete', ['only' => ['destroy']]);
    $this->middleware('permission:verifyassessment-edit', ['only' => ['editverify']]);
  }
  // otp
  public function arindexcopy(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT docforms.id as pid,pwdpinfos.id , assessmentreports.swofficerverified ,assessmentreports.technicalmverified,assessmentreports.cmdhqverified,assessmentreports.vocationalmverified, assessmentreports.pwdpinfos_id,docforms.pwdpinfos_id,assessmentreports.regdep,assessmentreports.regn,pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork,pwdpinfos.cnic, pwdpinfos.firstname , pwdpinfos.lastname, assessmentreports.aboard, docforms.created_at,docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd , assessmentreports.created_at as aid
        FROM  pwdpinfos LEFT JOIN reassessments ON pwdpinfos.id = reassessments.pwdpinfos_id
        left join docforms on docforms.pwdpinfos_id = pwdpinfos.id left join assessmentreports on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
        WHERE assessmentreports.aboard = $user1   and assessmentreports.regdep != 'Not Disabled' and reassessments.mdfillform = '1' and reassessments.reassessreason = '2'  ORDER BY docforms.created_at desc
        ");
    $boards = Mboard::select('id', 'name')->get();
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindexcopy', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'));
  }
  // otp
  public function ddstatincopy(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->district;
    $pwdpinfos = DB::select(" SELECT docforms.id as pid,pwdpinfos.id, assessmentreports.swofficerverified,assessmentreports.cmdhqverified,assessmentreports.regn, assessmentreports.adistrict, assessmentreports.pwdpinfos_id,docforms.created_at,docforms.pwdpinfos_id,pwdpinfos.image, assessmentreports.regnum, assessmentreports.regdep, docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd ,
            assessmentreports.fittowork,pwdpinfos.cnic, pwdpinfos.firstname , pwdpinfos.lastname, assessmentreports.aboard,reassessments.ddv
            FROM assessmentreports LEFT JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join  docforms on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id left join reassessments on pwdpinfos.id = reassessments.pwdpinfos_id
        WHERE  reassessments.mdfillform = '1'  and reassessments.reassessreason = '2' and assessmentreports.adistrict = $user1");
    $boards = Mboard::select('id', 'name')->get();
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindexcopies', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'));
  }

  // otp
  public function rshow($id, Request $request)
  {
    $pwdpinfos = DB::select("SELECT *
    FROM pwdpinfos left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id  LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
    WHERE pwdpinfos.id='$id'
    ");
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();
    $degreenames = Degreename::select('id', 'name')->get();
    $majorsubs = Majorsub::select('id', 'name')->get();
    $grades = Grade::select('id', 'name')->get();
    $prosthesiss = Prothesis::select('id', 'name')->get();
    $mequips = Mequip::select('id', 'name')->get();
    $provinces = Province::select('id', 'name')->get();
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    $assessmentreports = Assessmentreport::where('pwdpinfos_id', $id)->get();
    return view('dpregformviews.MedicalBoard.show', compact('pwdpinfos', 'grades', 'majorsubs', 'types', 'degreenames', 'prosthesiss', 'mequips', 'causes', 'natures', 'assessmentreports', 'provinces', 'districts', 'boards'));
  }

  // opt
  public function reditverify($pwdpinfo)
  {
    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $degreenames  = Degreename::select('id', 'name')->get();
    $majorsubs    = Majorsub::select('id', 'name')->get();
    $grades       = Grade::select('id', 'name')->get();
    $prosthesiss  = Prothesis::select('id', 'name')->get();
    $mequips      = Mequip::select('id', 'name')->get();
    $provinces    = Province::select('id', 'name')->get();
    $districts    = Bdistrict::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $pwdpinfos =
      DB::select("SELECT *
       FROM pwdpinfos left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id  LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id left join assessmentreports on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
             WHERE assessmentreports.pwdpinfos_id = $pwdpinfo group by assessmentreports.pwdpinfos_id order by docforms.created_at desc ,assessmentreports.created_at desc LIMIT 1
        ");
         $regdep = DB::select("SELECT regdep FROM assessmentreports WHERE pwdpinfos_id = $pwdpinfo");
    if (!empty($regdep) && $regdep[0]->regdep === 'Not Disabled') {
       return redirect("/assessmentreport/{$pwdpinfo}");
    }
    if (auth()->user()->hasrole('DD')) {
      $board = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$pwdpinfo'");
      if (empty($board)) {
        $board1 = DB::select("SELECT * from rassessmentreports where pwdpinfos_id = '$pwdpinfo'");
        $board = DB::select("SELECT aboard from assessmentreports where pwdpinfos_id = '$pwdpinfo'")[0]->aboard;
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
        $regdt = $board[0]->dabtab;
        $regbs = $board[0]->board;
        $regds = $board[0]->distteh;
        $regn = $board[0]->regn;
        $copy = '0';
      }
      if (!empty($board1)) {

        $regn = $board1[0]->regn;
      }
    } else {
      $regbs = null;
      $regds = null;
      $regn = null;
      $regdt = null;
      $copy = '0';
    }
    $assessmentreports = DB::select("SELECT * FROM assessmentreports WHERE assessmentreports.pwdpinfos_id = '$pwdpinfo' order by assessmentreports.created_at desc limit 1");
    return view('/dpregformviews.MedicalBoard.raverify', compact('regn', 'regds', 'regbs', 'pwdpinfos', 'types', 'degreenames', 'prosthesiss', 'regdt', 'mequips', 'majorsubs', 'grades', 'causes', 'natures',  'assessmentreports', 'provinces', 'districts', 'boards'));
  }
  // opt


//   public function update1(Request $request, $id)
//   {
//     if (auth()->user()->hasrole('DD')) {
//       if ($request->copy == '1') {
//         $saveasses = Assessmentreport::updateOrCreate(['pwdpinfos_id' => $request->pwdpinfos_id], [
//           'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
//           'regb' => $request['regb'],
//           'regn' => $request['regn'],
//         ]);
//       }

//       Reassessment::updateOrCreate(
//         ['pwdpinfos_id' => $request->pwdpinfos_id],
//         [
//           'ddv' => $request->ddv,
//         ]
//       );

//       $za = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
//       $ch = DB::select("SELECT * from assessmentreports where regnum = '$za'");

//       $z = url('/');
//       $hr = $z . '/' . $za;

//       $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;

//       $securityKey    = config('services.messagepitb.securityKey');

//       $dataNumber     = $datanum;
//       $smsText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';

//       $model  = array(
//         'phone_no'  => $dataNumber,
//         'sms_text'  => $smsText,
//         'sec_key' => $securityKey,
//         'sms_language'  => 'urdu'
//       );

//       $post_string    = http_build_query($model);

//       $url    = config('services.messagepitb.url');

//       $ch     = curl_init(); // or die("Cannot init");
//       curl_setopt($ch, CURLOPT_URL, $url);
//       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//       curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
//       curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//       curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
//       curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
//       curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));

//       $curl_response = curl_exec($ch);
//       $gr = $curl_response;
//       $res_txt = json_decode($gr);
//       DB::table('smscount')
//         ->where('id', 1)
//         ->update([
//           'certi_count' => DB::raw('certi_count + 1'),

//         ]);
//     }
//     $this->validate($request, [
//       'aprovince' => '',
//       'adistrict' => '',
//       'aboard' => '',
//       'adate' => '',
//       'regnum' => '',
//       'regdt' => '',
//       'regd' => '',
//       'regb' => '',
//       'regn' => '',
//       'regdep' => '',
//       'fittowork' => '',
//       'fitjob' => '',
//       'prosthesis' => '',
//       'dtraining' => '',
//       'equipment' => '',
//       'mtreatment' => '',
//       'cmdhq' => '',
//       'cmdhqverified' => '',
//       'reasoncmdhq' => '',
//       'vocationalm' => '',
//       'vocationalmverified' => '',
//       'reasonvocationalm' => '',
//       'technicalm' => '',
//       'technicalmverified' => '',
//       'reasontechnicalm' => '',
//       'swofficer' => '',
//       'swofficerverified' => '',
//       'reasonswofficer' => '',

//     ]);
//     $user = Assessmentreport::find($id);

//     $newDate = date('Y-m-d', strtotime($request['adate'] . ' + 5 years'));
//     // {{{dnt uncomment because after update its empty the value, for update please use another function update2 or correct its get method}}
//     $user->update([
//       'adate' => $request['adate'],
//       'expdate' => $newDate,
//       'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
//       'regb' => $request['regb'],
//       'regn' => $request['regn'],
//       'regdep' => $request['regdep'],
//       'fitjob' => $request['fitjob'],
//       'dtraining' => $request['dtraining'],
//       'cmdhq' => $request['cmdhq'],
//       'cmdhqverified' => $request['cmdhqverified'],
//       'reasoncmdhq' => $request['reasoncmdhq'],
//       'vocationalm' => $request['vocationalm'],
//       'vocationalmverified' => $request['vocationalmverified'],
//       'reasonvocationalm' => $request['reasonvocationalm'],
//       'technicalm' => $request['technicalm'],
//       'technicalmverified' => $request['technicalmverified'],
//       'reasontechnicalm' => $request['reasontechnicalm'],
//       'swofficer' => $request['swofficer'],
//       'swofficerverified' => $request['swofficerverified'],
//       'reasonswofficer' => $request['reasonswofficer'],
//       'swofficerdate' => $request['swofficerDate'],
//       'technicalmdate' => $request['technicalmDate'],
//       'vocationalmdate' => $request['vocationalmDate'],
//       'cmdhqdate' => $request['cmdhqDate'],
//     ]);

//     return redirect()->route('assessmentreport.arindexcopy')
//       ->with('success', ' successfully');
//   }
public function update1(Request $request, $id)
{
    if (auth()->user()->hasrole('DD')) {
        if ($request->copy == '1') {
            $saveasses = Assessmentreport::updateOrCreate(['pwdpinfos_id' => $request->pwdpinfos_id], [
                'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
                'regb' => $request['regb'],
                'regn' => $request['regn'],
            ]);
        }

        Reassessment::updateOrCreate(
            ['pwdpinfos_id' => $request->pwdpinfos_id],
            [
                'ddv' => $request->ddv,
            ]
        );

        $za = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        $ch = DB::select("SELECT * FROM assessmentreports WHERE regnum = '$za'");

        $z = url('/');
        $hr = $z . '/' . $za;

        $datanum = DB::select("SELECT phone FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->phone;

        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $datanum;
        $smsText = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';

        // Insert SMS log with 'pending' status
        $createdAt = now();
        DB::table('sms_logs')->insert([
            'phone_no' => $dataNumber,
            'message' => $smsText,
            'status' => 'pending',
            'error' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $model = [
            'phone_no' => $dataNumber,
            'sms_text' => $smsText,
            'sec_key' => $securityKey,
            'sms_language' => 'urdu'
        ];

        $post_string = http_build_query($model);
        $url = config('services.messagepitb.url');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

        $curl_response = curl_exec($ch);

        // Identify the record to update
        $recordIdentifier = [
            'phone_no' => $dataNumber,
            'created_at' => $createdAt,
        ];

        if ($curl_response === false) {
            // Handle cURL error
            $error = curl_error($ch);
            DB::table('sms_logs')->where($recordIdentifier)->update([
                'status' => 'failed',
                'error' => $error,
                'updated_at' => now(),
            ]);
        } else {
            // Decode the response
            $res_txt = json_decode($curl_response, true);
            if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'sent',
                    'error' => null,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('sms_logs')->where($recordIdentifier)->update([
                    'status' => 'failed',
                    'error' => $res_txt['message'] ?? 'Unknown error',
                    'updated_at' => now(),
                ]);
            }
        }

        curl_close($ch);

        DB::table('smscount')
            ->where('id', 1)
            ->update([
                'certi_count' => DB::raw('certi_count + 1'),
            ]);
    }

    $this->validate($request, [
        'aprovince' => '',
        'adistrict' => '',
        'aboard' => '',
        'adate' => '',
        'regnum' => '',
        'regdt' => '',
        'regd' => '',
        'regb' => '',
        'regn' => '',
        'regdep' => '',
        'fittowork' => '',
        'fitjob' => '',
        'prosthesis' => '',
        'dtraining' => '',
        'equipment' => '',
        'mtreatment' => '',
        'cmdhq' => '',
        'cmdhqverified' => '',
        'reasoncmdhq' => '',
        'vocationalm' => '',
        'vocationalmverified' => '',
        'reasonvocationalm' => '',
        'technicalm' => '',
        'technicalmverified' => '',
        'reasontechnicalm' => '',
        'swofficer' => '',
        'swofficerverified' => '',
        'reasonswofficer' => '',
    ]);

    $user = Assessmentreport::find($id);

    $newDate = date('Y-m-d', strtotime($request['adate'] . ' + 5 years'));
    $user->update([
        'adate' => $request['adate'],
        'expdate' => $newDate,
        'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
        'regb' => $request['regb'],
        'regn' => $request['regn'],
        'regdep' => $request['regdep'],
        'fitjob' => $request['fitjob'],
        'dtraining' => $request['dtraining'],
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
        'swofficerdate' => $request['swofficerDate'],
        'technicalmdate' => $request['technicalmDate'],
        'vocationalmdate' => $request['vocationalmDate'],
        'cmdhqdate' => $request['cmdhqDate'],
    ]);

    return redirect()->route('assessmentreport.arindexcopy')
        ->with('success', ' successfully');
}
public function exportCSV()
{
    $filename = 'assessment_report.csv';

    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $user = Auth::user()->id;
$user1 = Auth::user()->district;
    $pwdpinfos = DB::select("
        SELECT
            bdistricts.name AS district_name,
            assessmentreports.regnum,
            assessmentreports.regdep,
            natureofds.name AS natureofd,
            types.name AS typeofd,
            causeofds.name AS causeofd,
            assessmentreports.fittowork,
            pwdpinfos.cnic,
            pwdpinfos.firstname,
            pwdpinfos.lastname
        FROM assessmentreports
        LEFT JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
        LEFT JOIN docforms ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN natureofds ON natureofds.id = docforms.natureofd
        LEFT JOIN types ON types.id = docforms.typeofd
        LEFT JOIN causeofds ON causeofds.id = docforms.causeofd
        LEFT JOIN reassessments ON pwdpinfos.id = reassessments.pwdpinfos_id
        LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
        WHERE reassessments.mdfillform = '1'
          AND reassessments.reassessreason = '2'
          AND assessmentreports.adistrict = '$user1'
    ");

    $callback = function() use ($pwdpinfos) {
        $file = fopen('php://output', 'w');

        // Header row
        fputcsv($file, [
            '#', 'Name','CNIC','Registration #', 'Fit to Work',
            'Status', 'Type of Disability', 'Cause', 'Nature', 'District'
        ]);

        $i = 1;
        foreach ($pwdpinfos as $info) {
            fputcsv($file, [
                $i++,
                $info->firstname . ' ' . $info->lastname,
                $info->cnic,
                $info->regnum,
                $info->fittowork,
                $info->regdep,
                $info->typeofd ?? 'N/A',
                $info->causeofd ?? 'N/A',
                $info->natureofd ?? 'N/A',
                $info->district_name ?? 'N/A',
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
public function exportAssessmentExcel()
{
     $user = Auth::user()->id;
$user1 = Auth::user()->district;

    $data = DB::select("
        SELECT
            assessmentreports.regnum,
            assessmentreports.fittowork,
            pwdpinfos.cnic,
            pwdpinfos.firstname,
            pwdpinfos.lastname,
            natureofds.name as natureofd,
            types.name as typeofd,
            causeofds.name as causeofd
        FROM assessmentreports
        LEFT JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
        LEFT JOIN docforms ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN causeofds ON causeofds.id = docforms.causeofd
        LEFT JOIN natureofds ON natureofds.id = docforms.natureofd
        LEFT JOIN types ON types.id = docforms.typeofd
        WHERE assessmentreports.adistrict = $user1
          AND pwdpinfos.regdate > '2021-10-01'
          AND assessmentreports.regn IS NOT NULL
        ORDER BY assessmentreports.regn ASC"
);

    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=assessment_export.csv",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function () use ($data) {
        $file = fopen('php://output', 'w');

        // Header row
        fputcsv($file, [
            '# Sr.No','Name','CNIC',  'Registration No', 'Fit to Work',
            'Type of Disability', 'Cause of Disability', 'Nature of Disability'
        ]);

        $i = 1;
        foreach ($data as $row) {
            fputcsv($file, [
                $i++,
                $row->firstname . ' ' . $row->lastname,
                 $row->cnic,
                $row->regnum,
                $row->fittowork,
                $row->typeofd ?? 'N/A',
                $row->causeofd ?? 'N/A',
                $row->natureofd ?? 'N/A'
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}


  // opt
  public function index(Request $request)
  {
    $user = Auth::user()->id;

    $pwdpinfos =   DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.aboard',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard'
      )
      ->where('pwdpinfos.user_id', '=', $user)
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();

    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt mso password reset option
  public function passwrdpwdindex(Request $request)
  {
    $data = User::where('board', auth()->user()->board)
              ->whereHas('roles', function ($query) {
                  $query->where('name', 'user');
              })
              ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
              ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
              ->select('users.*', 'assessmentreports.regnum', 'users.cnic', 'users.crms')
              ->orderBy('id', 'DESC')
              ->paginate(5);
      return view('AssessmentB.pswrdreset.accountrest', compact('data'))
          ->with('i', ($request->input('page', 1) - 1) * 5);
  }
  // opt
  public function pwdresetshow($id)
  {
    $user = User::find($id);
    return view('AssessmentB.pswrdreset.show', compact('user'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  // opt
  public function pwdresetedit($id)
  {
    $user = User::find($id);
    $roles = Role::pluck('name', 'name')->all();
    $userRole = $user->roles->pluck('name', 'name')->all();
    return view('AssessmentB.pswrdreset.edit', compact('user', 'roles', 'userRole'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  // opt
  public function pwdresetupdate(Request $request, $id)
  {
    $this->validate($request, [
      'name' => 'required',
      'cnic' => '',
      'crms' => '',
      'province' => '',
      'district' => '',
      'board' => '',
      'email' => 'required|email|unique:users,email,' . $id,
      'password' => 'same:confirm-password',
      'roles' => ''
    ]);

    $input = $request->all();
    if (!empty($input['password'])) {
      $input['password'] = Hash::make($input['password']);
    } else {
      $input = Arr::except($input, array('password'));
    }

    $user = User::find($id);
    $user->update($input);
    DB::table('model_has_roles')->where('model_id', $id)->delete();

    $user->assignRole($request->input('roles'));

    return redirect()->route('passwrdpwdindex')
      ->with('success', 'User updated successfully');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  // opt
  public function pwdresetdelete($id)
  {
    User::find($id)->delete();
    return redirect()->route('passwrdpwdindex')
      ->with('success', 'User deleted successfully');
  }
  // end password reset
  // opt
  public function sarindex(Request $request)
  {
    $user     = Auth::user()->id;
    $user1    = Auth::user()->board;
    $search   = $request->input('q');
    $nul      = NULL;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->where(
        function ($query) use ($nul) {
          $query->wherenull('remarks')
            ->orWhere([
              ['remarks', '!=', $nul],
              ['pac_approval', '=', '1'],
            ]);
        }
      )
      ->whereNull('assessmentreports.swofficerverified')
      ->whereNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  // opt
  public function arindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $nul = NULL;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('rassessmentreports');
      })

      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->where(
        function ($query) use ($nul) {
          $query->wherenull('remarks')
            ->orWhere([
              ['remarks', '!=', $nul],
              ['pac_approval', '=', '1'],
            ]);
        }
      )
      ->whereNull('assessmentreports.swofficerverified')
      ->whereNull('assessmentreports.regn')
      ->paginate(10)->appends(request()->query());
    $boards   = Mboard::select('id', 'name')->get();
    $types    = Type::select('id', 'name')->get();
    $natures  = Nature::select('id', 'name')->get();
    $causes   = Cause::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function backToMSO(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $nul = NULL;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('rassessmentreports');
      })
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'assessmentreports.backtomsoremarks')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->where('assessmentreports.swofficerverified', '=', 'backToMSO')
      ->whereNotNull('assessmentreports.backtomsoremarks')
      ->whereNull('assessmentreports.regn')
      ->paginate(10)->appends(request()->query());
    $boards       = Mboard::get();
    $types        = Type::get();
    $natures      = Nature::get();
    $causes       = Cause::get();
    return view('dpregformviews.MedicalBoard.DDbackreports', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function darindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.cmdhqverified', '=', 'Yes')
      ->paginate(10)->appends(request()->query());
    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $check = '1';
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function tindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.technicalmverified')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.regnum', '=', 'PCRDP///-PB-')
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();

    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function stindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $search = $request->input('q');
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.technicalmverified')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.regnum', '=', 'PCRDP///-PB-')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();

    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function lindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.vocationalmverified')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.regnum', '=', 'PCRDP///-PB-')
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();

    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function slindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $search = $request->input('q');
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.vocationalmverified')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.regnum', '=', 'PCRDP///-PB-')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());
    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function msindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.cmdhqverified')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.vocationalmverified', '=', 'Yes')
      ->where('assessmentreports.technicalmverified', '=', 'Yes')
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();

    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function smsindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $search = $request->input('q');
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.cmdhqverified')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.vocationalmverified', '=', 'Yes')
      ->where('assessmentreports.technicalmverified', '=', 'Yes')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();

    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt for not disabled data
  public function notdisabledindex()
  {
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select('pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.phone', 'pwdpinfos.gender',  'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.regdep',  'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'types.name as typeName', 'causes.name as causeName', 'natures.name as natureName', 'mboards.name as boardName')
      ->where('assessmentreports.regdep', '=', 'Not Disabled')
      ->where('assessmentreports.aboard', '=', $user1)
      ->orderBy('assessmentreports.regn', 'ASC')
      ->get();
    $jsonDecodepwdpinfos = json_decode($pwdpinfos);
    return view('dpregformviews.MedicalBoard.notdisabledindex', compact('jsonDecodepwdpinfos'));
  }
  // opt Ditrector not disabled  list
  public function notdisabledindexdirector()
  {
    $user_district = auth()->user()->district;
    $pwdpinfos = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select('pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.phone', 'pwdpinfos.gender', 'assessmentreports.regn', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.regdep', 'assessmentreports.pwdpinfos_id', 'docforms.created_at', 'docforms.prosthisis', 'docforms.mequip', 'docforms.mtreat', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'types.name as typeName', 'causes.name as causeName', 'natures.name as natureName', 'mboards.name as boardName')
      ->where('assessmentreports.regdep', '=', 'Not Disabled');

    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $pwdpinfos->where('assessmentreports.adistrict', $user_district);
    }
    $pwdpinfos->orderBy('assessmentreports.regn', 'ASC');
    $jsonDecodepwdpinfos = $pwdpinfos->get();

    return view('dpregformviews.MedicalBoard.notdisabledindex', compact('jsonDecodepwdpinfos'));
  }
  // opt
  public function notdisabled(Request $request, $id)
  {
    $pwdpinfo = DB::table('pwdpinfos')
      ->leftjoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftjoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->where('pwdpinfos.user_id', '=', $id)
      ->where('assessmentreports.regdep', '=', 'Not Disabled')
      ->first();
    $districts = Bdistrict::select('id', 'name')->get();
    $boards    = Mboard::select('id', 'name')->get();
    return view('status.notdisabledletter', compact('pwdpinfo', 'districts', 'boards'));
  }
  // opt
  public function ddcertiindex(Request $request)
  {
    $user   = Auth::user()->id;
    $user1  = Auth::user()->district;
    $pwdpinfos = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.aboard',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('assessmentreports.adistrict', '=', $user1)
      ->where('pwdpinfos.regdate', '>', '2021-10-01')
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'asc')
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $check        = 0;
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function sddcertiindex(Request $request)
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->district;
    $search = $request->input('q');
    $pwdpinfos = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.aboard',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('assessmentreports.adistrict', '=', $user1)
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $check        = 0;
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function tabcertiindex($aboard, Request $request)
  {
    $pwdpinfos = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.aboard',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('assessmentreports.aboard', '=', $aboard)
      ->whereNotNull('assessmentreports.regn')
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $check        = 0;
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function MSstatindex()
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->district;
    $pwdpinfos = DB::select("SELECT * FROM msstatassessment left join msstatdoc on msstatassessment.boardid = msstatdoc.boardid where msstatdoc.bdistrict_id = $user1 AND msstatassessment.cmdhqverified='Yes' order by msstatdoc.docdate desc");
    return view('DD.MSstatindex', compact('pwdpinfos'));
  }
  // opt
  public function Docstatindex()
  {
    $user = Auth::user()->id;
    $user1 = Auth::user()->district;
    $pwdpinfos = DB::select(
      " SELECT * from msstatdoc
        where msstatdoc.bdistrict_id = $user1 and msstatdoc.pmdc is not null and msstatdoc.pmdc != 'Not Fill' GROUP by msstatdoc.boardname, msstatdoc.docdate
       ORDER BY msstatdoc.docdate  DESC;  "
    );

    return view('DD.Docstatindex', compact('pwdpinfos'));
  }
  // opt For Director PCRDP
  public function dpcrdpdistrict()
  {
    return view('Director.districtforstat');
  }

  // opt
  public function msdocstat(Request $request)
  {
    $boardDate = $request->input('boarddate');
    $aboard = $request->input('aboard');
    $pwdpinfos = DB::table('docforms')
      ->select(
        DB::raw('COUNT(DISTINCT docforms.pwdpinfos_id) as docpwd'),
        DB::raw('COUNT(assessmentreports.cmdhq) as mspwd'),
        'docforms.docfname',
        'docforms.doclname',
        'docforms.pmdc',
        'docforms.docdate',
        'assessmentreports.cmdhq',
        'assessmentreports.aboard'
      )
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->where('docforms.boarddate', $boardDate)
      ->where('assessmentreports.aboard', $aboard)
      ->groupBy('docforms.docfname', 'assessmentreports.cmdhq')
      ->get();
    $jsonDecodepwdpinfos = json_decode($pwdpinfos);
    return view('Director.pcrdpMSstatindex', compact('jsonDecodepwdpinfos'));
  }
  // opt
  public function directorcertiindex(Request $request)
  {
    $user       = Auth::user()->id;
    $user1      = Auth::user()->board;
    $pwdpinfos  = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.aboard',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'docforms.causeofd',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function ddstatindex(Request $request)
  {
    $user       = Auth::user()->id;
    $user1      = Auth::user()->district;
    $pwdpinfos  = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regn',
        'assessmentreports.adistrict',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.regdep',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('assessmentreports.adistrict', '=', $user1)
      ->whereNull('assessmentreports.regn')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.cmdhqverified', '=', 'Yes')
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $check        = 1;
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function msobackstatindex(Request $request)
  {
    $user       = Auth::user()->id;
    $user1      = Auth::user()->district;

    $pwdpinfos  = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regn',
        'assessmentreports.adistrict',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.regdep',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('assessmentreports.adistrict', '=', $user1)
      ->whereNull('assessmentreports.regn')
      ->where('assessmentreports.swofficerverified', '=', 'backToMSO')
      ->whereNotNull('assessmentreports.backtomsoremarks')
      ->where('assessmentreports.cmdhqverified', '=', 'Yes')

      ->paginate(10)->appends(request()->query());



    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $check        = 1;
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function armsoindex(Request $request)
  {
    $user = Auth::user()->id;
    $search     = $request->input('q');
    $user1 = Auth::user()->board;
    $nul = NULL;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('rassessmentreports');
      })
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'assessmentreports.backtomsoremarks')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->where('assessmentreports.swofficerverified', '=', 'backToMSO')
      ->whereNotNull('assessmentreports.backtomsoremarks')
      ->whereNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());
    $boards       = Mboard::get();
    $types        = Type::get();
    $natures      = Nature::get();
    $causes       = Cause::get();
    return view('dpregformviews.MedicalBoard.DDbackreports', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  // opt
  public function sddstatindex(Request $request)
  {

    $user       = Auth::user()->id;
    $user1      = Auth::user()->district;
    $search     = $request->input('q');
    $pwdpinfos  = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('reassessments', function ($join) {
        $join->on('pwdpinfos.id', '=', 'reassessments.pwdpinfos_id');
      })
      ->select(
        'pwdpinfos.id',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regn',
        'assessmentreports.adistrict',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.regdep',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )

      ->where('assessmentreports.adistrict', '=', $user1)
      ->whereNull('assessmentreports.regn')
      ->where('assessmentreports.swofficerverified', '=', 'Yes')
      ->where('assessmentreports.cmdhqverified', '=', 'Yes')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('reassessments');
      })
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $check        = 1;
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // for director pcrdp dashboard
  // opt
  public function directorstatindex(Request $request)
  {
    $user       = Auth::user()->id;
    $user1      = Auth::user()->district;
    $pwdpinfos  =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select(
        'pwdpinfos.id',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regn',
        'assessmentreports.adistrict',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.pwdpinfos_id',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.regdep',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->paginate(10)->appends(request()->query());

    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindex', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function create($docform)
  {
    $id     = Auth::user()->id;
    $board  = Auth::user()->board;
    $tl     = DB::select("SELECT * from tldatas where user_id='$id' and board_id= '$board'");
    if (!$tl) {
      $tevta = '';
      $labor = '';
    } else {
      $tevta = DB::select("SELECT tevta from tldatas where user_id='$id' and board_id= '$board'")[0]->tevta;
      $labor = DB::select("SELECT labor from tldatas where user_id='$id' and board_id= '$board'")[0]->labor;
    }
    $board = DB::select("SELECT aboard from appointments where pwdpinfos_id = '$docform'");
    if (!$board) {
      $board = '';
    } else {
      $board = $board[0]->aboard;
    }
    $check  = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$docform'  order by pwdpinfos_id desc limit 1");
    $check1 = DB::select("SELECT * from assessmentreports where pwdpinfos_id  = '$docform' and regn is not null order by id desc limit 1");
    $check2 = DB::select("SELECT * from rassessmentreports where pwdpinfos_id = '$docform' and regn is not null order by id desc limit 1");

    if (empty($check) || empty($check1) || empty($check2)) {
      $regb = DB::select("SELECT * from regbs where id = '$board'");
      if (!$regb) {
        $regbs = '';
        $regds = '';
      } else {
        $regbs = $regb[0]->name;
        $regds = $regb[0]->regd_id;
      }
      $regd = DB::select("SELECT regd_id from regbs where id = '$board'");
      if (!$regd) {
        $regd = '';
        $regdt = '';
      } else {
        if (isset($regd[0]->regdt_id)) {
          $regdt = $regd[0]->regdt_id;
        } else {
          $regdt = '';
        }

        $regd = $regd[0]->regd_id;
      }
      $name = DB::select("SELECT name from regbs where id = '$board'");
      if (!$name) {
        $name = '';
      } else {
        $name = $name[0]->name;
      }
      $car  = mb_substr($name, 0, 1);
      if ($car == 'T') {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
      } else {
        $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
      }

      $regn = 0;
      if (!empty($check2)) {
        $regn = $check2[0]->regn;
      } elseif (!empty($check1)) {
        $regn =  $check1[0]->regn;
      } elseif (!empty($check)) {
        $regn =  $check[0]->regn;
      }
    } else {

      $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' order by id desc limit 1");

      if (empty($che)) {
        try {
          $regno = DB::select("SELECT regn from rassessmentreports where regn like '______%'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;

          $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
        } catch (\Exception $ex) {
          $regn0 = '000001';
        }
        try {

          $regno1 = DB::select("SELECT regn from assessmentreports where regn like '______%'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;

          $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
        } catch (\Exception $ex) {
          $regn1 = '000001';
        }

        if ($regn0 > $regn1) {
          $regn = $regn0;
        } else {
          $regn = $regn1;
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

        $regdt = $regd[0]->regdt_id;
        $regbs = $regb[0]->name;
        $regds = $regb[0]->regd_id;
      } else {
        $regdt = $che[0]->dabtab;
        $regbs = $che[0]->board;
        $regds = $che[0]->distteh;
        $regn = $che[0]->regn;
      }
    }

    $pwdpinfos = DB::select("SELECT pwdpinfos.firstname , pwdpinfos.lastname,pwdpedus.degreename,pwdpedus.majorsub,pwdpedus.grade,pwdpinfos.phone, pwdpinfos.relationship, pwdpinfos.father_spouse_name, pwdpinfos.cnic,pwdpinfos.dob, pwdpinfos.qualification, pwdpinfos.paddress,docforms.created_at, docforms.pwdpinfos_id ,docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd,assessmentreports.aboard,assessmentreports.adistrict,assessmentreports.aprovince FROM pwdpinfos left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id left join docforms on pwdpinfos.id = docforms.pwdpinfos_id left join assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
    where pwdpinfos.id=$docform");


    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $degreenames  = Degreename::select('id', 'name')->get();
    $majorsubs    = Majorsub::select('id', 'name')->get();
    $grades       = Grade::select('id', 'name')->get();


    return view('dpregformviews.MedicalBoard.boardreport', compact('tevta', 'labor', 'types', 'causes', 'natures', 'degreenames', 'majorsubs', 'grades', 'pwdpinfos', 'regn', 'regdt', 'regds', 'regbs'));
  }
  // opt
  public function store(Request $request)
  {
    $data = $request->validate([
      'aprovince' => '',
      'adistrict' => '',
      'aboard' => '',
      'adate' => '',
      'regnum' => '',
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
      'regdep' => '',
      'fittowork' => '',
      'fitjob' => '',
      'prosthesis' => '',
      'dtraining' => '',
      'equipment' => '',
      'mtreatment' => '',
      'cmdhq' => '',
      'cmdhqverified' => '',
      'reasoncmdhq' => '',
      'vocationalm' => '',
      'vocationalmverified' => '',
      'reasonvocationalm' => '',
      'technicalm' => '',
      'technicalmverified' => '',
      'reasontechnicalm' => '',
      'swofficer' => '',
      'swofficerverified' => '',
      'reasonswofficer' => '',

    ]);
    $id = $request->id;

    $id = DB::select("SELECT id from assessmentreports where pwdpinfos_id = $id")[0]->id;

    $mdfilform = DB::select("SELECT * from reassessments where pwdpinfos_id = $request->id and mdfillform = ''");

    if ($request->regdep == 'Disabled') {
      Pcrdpno::updateOrCreate(['pwdpinfos_id' => $request->id], [
        'pwdpinfos_id' => $request['pwdpinfos_id'],
        'board_id' => $request['aboard'],
        'pcrdpno' => 'PCRDP' . '/' . $request['dabtab'] . '/' . $request['distteh'] . '/' . $request['iboard'] . '-PB-' . $request['regn'],
        'dabtab' => $request['dabtab'],
        'distteh' => $request['distteh'],
        'board' => $request['iboard'],
        'regn' => $request['regn'],

      ]);
    }
    if ($mdfilform == []) {
    } else {
      Reassessment::updateOrCreate(['id' => $mdfilform[0]->id], [
        'mdfillform' => '1',
      ]);
    }

    Assessmentreport::updateOrCreate(['id' => $id], [
      'pwdpinfos_id' => $request['pwdpinfos_id'],
      'aprovince' => $request['aprovince'],
      'adistrict' => $request['adistrict'],
      'aboard' => $request['aboard'],
      'adate' => $request['adate'],
      'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-',
      'regb' => $request['regb'],
      'regn' => null,
      'regdep' => $request['regdep'],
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
    return redirect()->route('medicalreport.mbindex');
  }
  // opt
  public function edit($docform)
  {
    $pwdpinfos = Pwdpinfo::where('id', $docform)->get();
    return view('/dpregformviews.MedicalBoard.boardreportedit', compact('pwdpinfos'));
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Pwdpinfo  $pwdpinfo
   * @return \Illuminate\Http\Response
   */

  // opt
  public function show($id)
  {
    $pwdpinfos          = DB::select("SELECT *
                          FROM pwdpinfos left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id  LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
                          WHERE pwdpinfos.id='$id'
                          ");
    $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->get();
    if (empty($assessmentreports)) {
      abort(404); // Resource not found, return 404 error
    }
    $types              = Type::select('id', 'name')->get();
    $natures            = Nature::select('id', 'name')->get();
    $causes             = Cause::select('id', 'name')->get();
    $degreenames        = Degreename::select('id', 'name')->get();
    $majorsubs          = Majorsub::select('id', 'name')->get();
    $grades             = Grade::select('id', 'name')->get();
    $prosthesiss        = Prothesis::select('id', 'name')->get();
    $mequips            = Mequip::select('id', 'name')->get();
    $provinces          = Province::select('id', 'name')->get();
    $districts          = Bdistrict::select('id', 'name')->get();
    $boards             = Mboard::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportshow', compact('pwdpinfos', 'grades', 'majorsubs', 'types', 'degreenames', 'prosthesiss', 'mequips', 'causes', 'natures', 'assessmentreports', 'provinces', 'districts', 'boards'));
  }

  // opt for  consultant
  public function oldfileassessshow($id, Request $request)
  {
    $appointments = DB::select("SELECT pwdpinfos.id as pwdpinfos_id, docforms.id ,pwdpinfos.image,pwdpinfos.cnic,pwdpinfos.firstname,pwdpinfos.lastname,docforms.board_id,docforms.reportfile,docforms.reportfile2
      from pwdpinfos left join docforms on pwdpinfos.id = docforms.pwdpinfos_id where docforms.board_id = '$id' and  docforms.doclname = 'Vendor'  and pwdpinfos.id not in (SELECT pwdpinfos_id from assessmentreports)
      ");
    $boards = Mboard::select('id', 'name')->get();
    return view('consultantdoc.consulassessmentindex', compact('appointments', 'boards'));
  }

  // opt
  public function createconsultantar($docform)
  {
    $pwdpinfos = DB::select("SELECT pwdpinfos.firstname ,pwdpinfos.phone , pwdpinfos.lastname,pwdpedus.degreename,pwdpedus.majorsub,pwdpedus.grade,pwdpinfos.phone, pwdpinfos.relationship, pwdpinfos.father_spouse_name, pwdpinfos.cnic,pwdpinfos.dob, pwdpinfos.qualification, pwdpinfos.paddress,docforms.created_at, docforms.pwdpinfos_id ,docforms.docdate,docforms.reportfile2, docforms.natureofd,docforms.typeofd ,docforms.causeofd FROM pwdpinfos left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
    where pwdpinfos.id=$docform");

    $aboard = DB::select("SELECT board_id from docforms where pwdpinfos_id='$docform'")[0]->board_id;
    $adistrict = DB::select("SELECT bdistrict_id from mboards where id='$aboard'")[0]->bdistrict_id;

    $aprovince = DB::select("SELECT province_id from bdistricts where id='$adistrict'")[0]->province_id;
    $regbs = DB::select("SELECT * from regbs where id = '$aboard'");
    $regdt = DB::select("SELECT regd_id from regbs where id = '$aboard'")[0]->regd_id;
    $name = DB::select("SELECT name from regbs where id = '$aboard'")[0]->name;
    $car  = mb_substr($name, 0, 1);
    if ($car == 'T') {
      $regds = DB::select("SELECT * from regds where name= '$regdt' and regdt_id like 'T%'");
    } else {
      $regds = DB::select("SELECT * from regds where name= '$regdt' and regdt_id like 'D%'");
    }
    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $degreenames  = Degreename::select('id', 'name')->get();
    $majorsubs    = Majorsub::select('id', 'name')->get();
    $grades       = Grade::select('id', 'name')->get();
    $typeofds     = Typeofd::select('id', 'name')->get();
    $natureofds   = Natureofd::select('id', 'name')->get();
    $causeofds    = Causeofd::select('id', 'name')->get();
    return view('consultantdoc.consultantar', compact('aprovince', 'adistrict', 'aboard', 'regbs', 'regds', 'types', 'causes', 'natures', 'causeofds', 'degreenames', 'majorsubs', 'grades', 'natureofds', 'typeofds', 'pwdpinfos'));
  }
  // opt
  public function storeconsultantar(Request $request)
  {
    $aboard = $request['aboard'];

    $data = $request->validate([
      'aprovince' => '',
      'adistrict' => '',
      'aboard' => '',
      'adate' => '',
      'regnum' => '',
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
      'regdep' => '',
      'fittowork' => '',
      'fitjob' => '',
      'prosthesis' => '',
      'dtraining' => '',
      'equipment' => '',
      'mtreatment' => '',
      'cmdhq' => '',
      'cmdhqverified' => '',
      'reasoncmdhq' => '',
      'vocationalm' => '',
      'vocationalmverified' => '',
      'reasonvocationalm' => '',
      'technicalm' => '',
      'technicalmverified' => '',
      'reasontechnicalm' => '',
      'swofficer' => '',
      'swofficerverified' => '',
      'reasonswofficer' => '',

    ]);
    $board = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = $request->pwdpinfos_id");

    if (empty($board)) {
      $board = $request['aboard'];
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
    Assessmentreport::insert([
      'pwdpinfos_id' => $request['pwdpinfos_id'],
      'aprovince' => $request['aprovince'],
      'adistrict' => $request['adistrict'],
      'aboard' => $request['aboard'],
      'adate' => $request['adate'],
      'regnum' => 'PCRDP' . '/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn,
      'regb' => $regbs,
      'regn' => $regn,
      'regdep' => $request['regdep'],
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
    return redirect()->route('consultantdoc.consultantassessmentindex', [$aboard]);
  }

  // opt
  public function bookingindex1(Pwdpinfo $pwdpinfo)
  {
    $data['regdts'] = Regdt::get(["name", "id"]);
    return view('dpregformviews.MedicalBoard.boardreport', $data, compact('pwdpinfo'));
  }
  // opt
  public function getRDT(Request $request)
  {
    $data['regds'] = Regd::where("regdt_id", $request->regdt_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function getRD(Request $request)
  {
    $data['regbs'] = Regb::where("regd_id", $request->regd_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function editverifythq($pwdpinfo)
  {
    $provinces    = Province::select('id', 'name')->get();
    $districts    = Bdistrict::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $prosthesiss  = Prothesis::select('id', 'name')->get();
    $mequips      = Mequip::select('id', 'name')->get();
    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $degreenames  = Degreename::select('id', 'name')->get();
    $majorsubs    = Majorsub::select('id', 'name')->get();
    $grades       = Grade::select('id', 'name')->get();

    $pwdpinfos =
      DB::select("SELECT *
      FROM pwdpinfos left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id  LEFT JOIN docforms ON    pwdpinfos.id = docforms.pwdpinfos_id
      WHERE pwdpinfos.id = $pwdpinfo");

    if (auth()->user()->hasrole('thqswo')) {
      $board = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$pwdpinfo'");

      if (empty($board)) {
        $board = DB::select("SELECT aboard from assessmentreports where pwdpinfos_id = '$pwdpinfo'")[0]->aboard;
        try {
          $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not    like '%-%' and regn not like '%/%' order by regn desc limit 1")[0]->regn;
          $pn = str_pad($che + 1, 6, 0, STR_PAD_LEFT);
        } catch (\Exception $ex) {
          $pn = '000001';
        }
        try {
          $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-   %' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
          $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
        } catch (\Exception $ex) {
          $regn0 = '000001';
        }
        try {
          $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like   '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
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
        $regdt = $board[0]->dabtab;
        $regbs = $board[0]->board;
        $regds = $board[0]->distteh;
        $regn  = $board[0]->regn;
      }
    } else {
      $regbs = null;
      $regds = null;
      $regn  = null;
      $regdt = null;
    }
    $assessmentreports = Assessmentreport::where('pwdpinfos_id', $pwdpinfo)->get();
    return view('/dpregformviews.MedicalBoard.arverifythq', compact('regdt', 'regn', 'regds', 'regbs',    'pwdpinfos', 'types', 'degreenames', 'prosthesiss', 'mequips', 'majorsubs', 'grades', 'causes', 'natures', 'assessmentreports', 'provinces', 'districts', 'boards'));
  }
  // opt


//   public function updatethq(Request $request, $id)
//   {
//     if (auth()->user()->hasrole('DD')) {

//       $za = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' .   $request['regn'];
//       $ch = DB::select("SELECT * from assessmentreports where regnum = '$za'");

//       if (!empty($ch)) {
//         return Redirect::back()->withErrors(['msg' => 'Certificate number already taken refresh the page']);
//       } else {
//         $z = url('/');
//         $hr = $z . '/' . $za;
//         $regdate = DB::select("SELECT regdate from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->regdate;

//         if ($regdate > "2021-10-01") {
//           $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;
//           $securityKey    = config('services.messagepitb.securityKey');
//           $dataNumber     = $datanum;
//           $smsText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';

//           $model  = array(
//             'phone_no'  => $dataNumber,
//             'sms_text'  => $smsText,
//             'sec_key' => $securityKey,
//             'sms_language'  => 'urdu'
//           );

//           $post_string    = http_build_query($model);
//           $url    = config('services.messagepitb.url');
//           $ch     = curl_init(); // or die("Cannot init");
//           curl_setopt($ch, CURLOPT_URL, $url);
//           curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//           curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
//           curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//           curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
//           curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
//           curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
//           $curl_response = curl_exec($ch);
//           $gr = $curl_response;
//           $res_txt = json_decode($gr);
//           DB::table('smscount')
//             ->where('id', 1)
//             ->update([
//               'certi_count' => DB::raw('certi_count + 1'),

//             ]);
//         }
//       }
//     }
//     $this->validate($request, [

//       'aprovince' => '',
//       'adistrict' => '',
//       'aboard' => '',
//       'adate' => '',
//       'regnum' => '',
//       'regdt' => '',
//       'regd' => '',
//       'regb' => '',
//       'regn' => '',
//       'regdep' => '',
//       'fittowork' => '',
//       'fitjob' => '',
//       'prosthesis' => '',
//       'dtraining' => '',
//       'equipment' => '',
//       'mtreatment' => '',
//       'cmdhq' => '',
//       'cmdhqverified' => '',
//       'reasoncmdhq' => '',
//       'vocationalm' => '',
//       'vocationalmverified' => '',
//       'reasonvocationalm' => '',
//       'technicalm' => '',
//       'technicalmverified' => '',
//       'reasontechnicalm' => '',
//       'swofficer' => '',
//       'swofficerverified' => '',
//       'reasonswofficer' => '',

//     ]);

//     $user = Assessmentreport::find($id);
//     $newDate = date('Y-m-d', strtotime($request['adate'] . ' + 5 years'));
//     if ($request->swofficerverified == 'No') {
//       $user->update([
//         'expdate' => $newDate,
//         'swofficer' => $request['swofficer'],
//         'swofficerverified' => $request['swofficerverified'],
//         'reasonswofficer' => $request['reasonswofficer'],
//         'swofficerdate' => $request['swofficerDate'],
//       ]);
//     } else {
//       $user->update([
//         'adate' => $request['adate'],
//         'expdate' => $newDate,
//         'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' .    $request['regn'],
//         'regb' => $request['regb'],
//         'regn' => $request['regn'],
//         'regdep' => $request['regdep'],
//         'fitjob' => $request['fitjob'],
//         'dtraining' => $request['dtraining'],
//         'cmdhq' => $request['swofficer'],
//         'cmdhqverified' => $request['swofficerverified'],
//         'reasoncmdhq' => $request['reasoncmdhq'],
//         'vocationalm' => $request['swofficer'],
//         'vocationalmverified' => $request['swofficerverified'],
//         'reasonvocationalm' => $request['reasonvocationalm'],
//         'technicalm' => $request['swofficer'],
//         'technicalmverified' => $request['swofficerverified'],
//         'reasontechnicalm' => $request['reasontechnicalm'],
//         'swofficer' => $request['swofficer'],
//         'swofficerverified' => $request['swofficerverified'],
//         'reasonswofficer' => $request['reasonswofficer'],
//         'swofficerdate' => $request['swofficerDate'],
//         'technicalmdate' => $request['swofficerDate'],
//         'vocationalmdate' => $request['swofficerDate'],
//         'cmdhqdate' => $request['swofficerDate'],
//       ]);
//     }
//     if ($request->secure()) {
//       try {
//         $client = new Client();

//         $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
//           'headers' => [

//             'Accept' => 'application/json',

//             'Content-Type' => 'application/json',

//           ],

//         ]);

//         $da = json_decode($response->getBody(), true);
//         $autho = $da['token'];
//         $pwd                        = Pwdpinfo::where('id', $request->pwdpinfos_id)->first();
//         $client1 = new Client();
//         $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
//         $headers = [
//           'Authorization' => 'Bearer ' . $autho,
//           'Content-Type' => 'application/json',
//         ];
//         $response1 = $client1->post($url, [
//           'headers' => $headers,
//         ]);
//         $userDataStatusCode = $response1->getStatusCode();

//         if ($userDataStatusCode == 200) {
//           $pmt                        = json_decode($response1->getBody(), true);
//           $pmtcode                    = $pmt['pmT_SCALED'];
//           $assment                    = Assessmentreport::where('pwdpinfos_id', $pwd->id)->first();
//           $assessmentreport           = Assessmentreport::find($assment->id);
//           $assessmentreport->pmtscore = $pmtcode;
//           $assessmentreport->update();
//         }
//       } catch (ClientException $e) {
//         $response = $e->getResponse();
//         $statusCode = $response->getStatusCode();
//       }
//       usleep(10000);
//     }
//     if (auth()->user()->hasrole('DD')) {
//       return redirect()->route('assessmentreport.darindex')
//         ->with('success', ' successfully');
//     } elseif (auth()->user()->hasrole('thqswo')) {
//       return redirect()->route('thqassessmentreport.arindexthq')
//         ->with('success', ' successfully');
//     }
//   }

public function updatethq(Request $request, $id)
{
    if (auth()->user()->hasrole('DD')) {
        $za = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        $ch = DB::select("SELECT * FROM assessmentreports WHERE regnum = '$za'");

        if (!empty($ch)) {
            return Redirect::back()->withErrors(['msg' => 'Certificate number already taken refresh the page']);
        } else {
            $z = url('/');
            $hr = $z . '/' . $za;
            $regdate = DB::select("SELECT regdate FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->regdate;

            if ($regdate > "2021-10-01") {
                $datanum = DB::select("SELECT phone FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->phone;
                $securityKey = config('services.messagepitb.securityKey');
                $dataNumber = $datanum;
                $smsText = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';

                // Insert SMS log with 'pending' status
                $createdAt = now();
                DB::table('sms_logs')->insert([
                    'phone_no' => $dataNumber,
                    'message' => $smsText,
                    'status' => 'pending',
                    'error' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $model = [
                    'phone_no' => $dataNumber,
                    'sms_text' => $smsText,
                    'sec_key' => $securityKey,
                    'sms_language' => 'urdu'
                ];

                $post_string = http_build_query($model);
                $url = config('services.messagepitb.url');

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

                $curl_response = curl_exec($ch);

                // Identify the record to update
                $recordIdentifier = [
                    'phone_no' => $dataNumber,
                    'created_at' => $createdAt,
                ];

                if ($curl_response === false) {
                    // Handle cURL error
                    $error = curl_error($ch);
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $error,
                        'updated_at' => now(),
                    ]);
                } else {
                    // Decode the response
                    $res_txt = json_decode($curl_response, true);
                    if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'sent',
                            'error' => null,
                            'updated_at' => now(),
                        ]);
                    } else {
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'failed',
                            'error' => $res_txt['message'] ?? 'Unknown error',
                            'updated_at' => now(),
                        ]);
                    }
                }

                curl_close($ch);

                DB::table('smscount')
                    ->where('id', 1)
                    ->update([
                        'certi_count' => DB::raw('certi_count + 1'),
                    ]);
            }
        }
    }

    $this->validate($request, [
        'aprovince' => '',
        'adistrict' => '',
        'aboard' => '',
        'adate' => '',
        'regnum' => '',
        'regdt' => '',
        'regd' => '',
        'regb' => '',
        'regn' => '',
        'regdep' => '',
        'fittowork' => '',
        'fitjob' => '',
        'prosthesis' => '',
        'dtraining' => '',
        'equipment' => '',
        'mtreatment' => '',
        'cmdhq' => '',
        'cmdhqverified' => '',
        'reasoncmdhq' => '',
        'vocationalm' => '',
        'vocationalmverified' => '',
        'reasonvocationalm' => '',
        'technicalm' => '',
        'technicalmverified' => '',
        'reasontechnicalm' => '',
        'swofficer' => '',
        'swofficerverified' => '',
        'reasonswofficer' => '',
    ]);

    $user = Assessmentreport::find($id);
    $newDate = date('Y-m-d', strtotime($request['adate'] . ' + 5 years'));
    if ($request->swofficerverified == 'No') {
        $user->update([
            'expdate' => $newDate,
            'swofficer' => $request['swofficer'],
            'swofficerverified' => $request['swofficerverified'],
            'reasonswofficer' => $request['reasonswofficer'],
            'swofficerdate' => $request['swofficerDate'],
        ]);
    } else {
        $user->update([
            'adate' => $request['adate'],
            'expdate' => $newDate,
            'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
            'regb' => $request['regb'],
            'regn' => $request['regn'],
            'regdep' => $request['regdep'],
            'fitjob' => $request['fitjob'],
            'dtraining' => $request['dtraining'],
            'cmdhq' => $request['swofficer'],
            'cmdhqverified' => $request['swofficerverified'],
            'reasoncmdhq' => $request['reasoncmdhq'],
            'vocationalm' => $request['swofficer'],
            'vocationalmverified' => $request['swofficerverified'],
            'reasonvocationalm' => $request['reasonvocationalm'],
            'technicalm' => $request['swofficer'],
            'technicalmverified' => $request['swofficerverified'],
            'reasontechnicalm' => $request['reasontechnicalm'],
            'swofficer' => $request['swofficer'],
            'swofficerverified' => $request['swofficerverified'],
            'reasonswofficer' => $request['reasonswofficer'],
            'swofficerdate' => $request['swofficerDate'],
            'technicalmdate' => $request['swofficerDate'],
            'vocationalmdate' => $request['swofficerDate'],
            'cmdhqdate' => $request['swofficerDate'],
        ]);
    }

    // if ($request->secure()) {
    //     try {
    //         $client = new Client();
    //         $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Content-Type' => 'application/json',
    //             ],
    //         ]);

    //         $da = json_decode($response->getBody(), true);
    //         $autho = $da['token'];
    //         $pwd = Pwdpinfo::where('id', $request->pwdpinfos_id)->first();
    //         $client1 = new Client();
    //         $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
    //         $headers = [
    //             'Authorization' => 'Bearer ' . $autho,
    //             'Content-Type' => 'application/json',
    //         ];
    //         $response1 = $client1->post($url, [
    //             'headers' => $headers,
    //         ]);
    //         $userDataStatusCode = $response1->getStatusCode();

    //         if ($userDataStatusCode == 200) {
    //             $pmt = json_decode($response1->getBody(), true);
    //             $pmtcode = $pmt['pmT_SCALED'];
    //             $assment = Assessmentreport::where('pwdpinfos_id', $pwd->id)->first();
    //             $assessmentreport = Assessmentreport::find($assment->id);
    //             $assessmentreport->pmtscore = $pmtcode;
    //             $assessmentreport->update();
    //         }
    //     } catch (ClientException $e) {
    //         $response = $e->getResponse();
    //         $statusCode = $response->getStatusCode();
    //     }
    //     usleep(10000);
    // }

    if (auth()->user()->hasrole('DD')) {
        return redirect()->route('assessmentreport.darindex')
            ->with('success', ' successfully');
    } elseif (auth()->user()->hasrole('thqswo')) {
        return redirect()->route('thqassessmentreport.arindexthq')
            ->with('success', ' successfully');
    }
}

  public function thqBackToMSO(Request $request)
  {
    $user1 = Auth::user()->board;
    $nul = NULL;
    $pwdpinfos = DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('rassessmentreports');
      })
      ->select(
        'pwdpinfos.id',
        'assessmentreports.swofficerverified',
        'assessmentreports.technicalmverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.vocationalmverified',
        'assessmentreports.pwdpinfos_id',
        'docforms.pwdpinfos_id',
        'assessmentreports.regdep',
        'assessmentreports.regn',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.created_at',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'assessmentreports.backtomsoremarks'
      )
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->where('assessmentreports.swofficerverified', '=', 'backToMSO')
      ->whereNotNull('assessmentreports.backtomsoremarks')
      ->whereNull('assessmentreports.regn')
      ->paginate(10)->appends(request()->query());

    $boards = Mboard::get();
    $types = Type::get();
    $natures = Nature::get();
    $causes = Cause::get();

    return view('dpregformviews.MedicalBoard.thqbackreports', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))
      ->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function arindexthq(Request $request)
  {

    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $nul = NULL;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('rassessmentreports');
      })
      ->select(
        'pwdpinfos.id',
        'assessmentreports.swofficerverified',
        'assessmentreports.technicalmverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.vocationalmverified',
        'assessmentreports.pwdpinfos_id',
        'docforms.pwdpinfos_id',
        'assessmentreports.regdep',
        'assessmentreports.regn',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.created_at',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )

      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.swofficerverified')
      ->whereNull('assessmentreports.regn')
      ->paginate(10)->appends(request()->query());

    $boards   = Mboard::select('id', 'name')->get();
    $types    = Type::select('id', 'name')->get();
    $natures  = Nature::select('id', 'name')->get();
    $causes   = Cause::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.boardreportindexthq', compact('pwdpinfos', 'types', 'causes', 'natures',  'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // opt
  public function rearindexthq(Request $request)
  {
    $user   = Auth::user()->id;
    $user1  = Auth::user()->board;
    $nul    = NULL;
    $pwdpinfos =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->whereIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('rassessmentreports');
      })
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified',     'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id',     'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image',     'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname',     'pwdpinfos.lastname', 'assessmentreports.aboard', 'docforms.created_at', 'docforms.docdate',     'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('assessmentreports.aboard', '=', $user1)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.swofficerverified')
      ->whereNull('assessmentreports.regn')
      ->paginate(10)->appends(request()->query());
    $boards   = Mboard::select('id', 'name')->get();
    $types    = Type::select('id', 'name')->get();
    $natures  = Nature::select('id', 'name')->get();
    $causes   = Cause::select('id', 'name')->get();
    return view('dpregformviews.MedicalBoard.reboardreportindexthq', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  // opt for verification members
  public function editverify($pwdpinfo, Request $request)
  {
    $provinces    = Province::select('id', 'name')->get();
    $districts    = Bdistrict::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $types        = Type::select('id', 'name')->get();
    $natures      = Nature::select('id', 'name')->get();
    $causes       = Cause::select('id', 'name')->get();
    $degreenames  = Degreename::select('id', 'name')->get();
    $majorsubs    = Majorsub::select('id', 'name')->get();
    $grades       = Grade::select('id', 'name')->get();
    $prosthesiss  = Prothesis::select('id', 'name')->get();
    $mequips      = Mequip::select('id', 'name')->get();
    $pwdpinfos    = DB::select("SELECT *
       FROM pwdpinfos
       left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id
       LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
        WHERE pwdpinfos.id = $pwdpinfo
      ");
 $regdep = DB::select("SELECT regdep FROM assessmentreports WHERE pwdpinfos_id = $pwdpinfo");
    if (!empty($regdep) && $regdep[0]->regdep === 'Not Disabled') {
       return redirect("/assessmentreport/{$pwdpinfo}");
    }


    if (auth()->user()->hasrole('DD')) {
      $board = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$pwdpinfo'");

      if (empty($board)) {
        $board = DB::select("SELECT aboard from assessmentreports where pwdpinfos_id = '$pwdpinfo'")[0]->aboard;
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
        $regdt = $board[0]->dabtab;
        $regbs = $board[0]->board;
        $regds = $board[0]->distteh;
        $regn = $board[0]->regn;
      }
    } else {
      $regbs = null;
      $regds = null;
      $regn = null;
      $regdt = null;
    }
    $assessmentreports = Assessmentreport::where('pwdpinfos_id', $pwdpinfo)->get();
    return view('/dpregformviews.MedicalBoard.arverify', compact('regdt', 'regn', 'regds', 'regbs', 'pwdpinfos', 'types', 'degreenames', 'prosthesiss', 'mequips', 'majorsubs', 'grades', 'causes', 'natures',  'assessmentreports', 'provinces', 'districts', 'boards'));
  }

  // opt


//   public function update(Request $request, $id)
//   {
//     if (auth()->user()->hasrole('DD')) {

//       $za = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
//       $ch = DB::select("SELECT * from assessmentreports where regnum = '$za'");

//       if (!empty($ch)) {
//         return Redirect::back()->withErrors(['msg' => 'Certificate number already taken refresh the page']);
//       } else {
//         $z = url('/');
//         $hr = $z . '/' . $za;
//         $regdate = DB::select("SELECT regdate from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->regdate;

//         if ($regdate > "2021-10-01") {
//           $datanum = DB::select("SELECT phone from pwdpinfos where id = '$request->pwdpinfos_id' ")[0]->phone;
//           $securityKey    = config('services.messagepitb.securityKey');
//           $dataNumber     = $datanum;
//           $smsText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';
//           $model  = array(
//             'phone_no'  => $dataNumber,
//             'sms_text'  => $smsText,
//             'sec_key' => $securityKey,
//             'sms_language'  => 'urdu'
//           );
//           $post_string    = http_build_query($model);
//           $url    = config('services.messagepitb.url');
//           $ch     = curl_init();
//           curl_setopt($ch, CURLOPT_URL, $url);
//           curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//           curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
//           curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//           curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
//           curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
//           curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
//           $curl_response = curl_exec($ch);
//           $gr = $curl_response;
//           $res_txt = json_decode($gr);
//           DB::table('smscount')
//             ->where('id', 1)
//             ->update([
//               'certi_count' => DB::raw('certi_count + 1'),

//             ]);
//         }
//       }
//     }
//     $this->validate($request, [

//       'aprovince' => '',
//       'adistrict' => '',
//       'aboard' => '',
//       'adate' => '',
//       'regnum' => '',
//       'regdt' => '',
//       'regd' => '',
//       'regb' => '',
//       'regn' => '',
//       'regdep' => '',
//       'fittowork' => '',
//       'fitjob' => '',
//       'prosthesis' => '',
//       'dtraining' => '',
//       'equipment' => '',
//       'mtreatment' => '',
//       'cmdhq' => '',
//       'cmdhqverified' => '',
//       'reasoncmdhq' => '',
//       'vocationalm' => '',
//       'vocationalmverified' => '',
//       'reasonvocationalm' => '',
//       'technicalm' => '',
//       'technicalmverified' => '',
//       'reasontechnicalm' => '',
//       'swofficer' => '',
//       'swofficerverified' => '',
//       'reasonswofficer' => '',

//     ]);




//     $user = Assessmentreport::find($id);
//     $newDate = date('Y-m-d', strtotime($request['adate'] . ' + 5 years'));
//     $user->update([
//       'adate' => $request['adate'],
//       'expdate' => $newDate,
//       'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
//       'regb' => $request['regb'],
//       'regn' => $request['regn'],
//       'regdep' => $request['regdep'],
//       'fitjob' => $request['fitjob'],
//       'dtraining' => $request['dtraining'],
//       'cmdhq' => $request['cmdhq'],
//       'cmdhqverified' => $request['cmdhqverified'],
//       'reasoncmdhq' => $request['reasoncmdhq'],
//       'vocationalm' => $request['vocationalm'],
//       'vocationalmverified' => $request['vocationalmverified'],
//       'reasonvocationalm' => $request['reasonvocationalm'],
//       'technicalm' => $request['technicalm'],
//       'technicalmverified' => $request['technicalmverified'],
//       'reasontechnicalm' => $request['reasontechnicalm'],
//       'swofficer' => $request['swofficer'],
//       'swofficerverified' => $request['swofficerverified'],
//       'reasonswofficer' => $request['reasonswofficer'],
//       'swofficerdate' => $request['swofficerDate'],
//       'technicalmdate' => $request['technicalmDate'],
//       'vocationalmdate' => $request['vocationalmDate'],
//       'cmdhqdate' => $request['cmdhqDate'],
//     ]);
//     if ($request->secure()) {
//       try {
//         $client = new Client();

//         $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
//           'headers' => [

//             'Accept' => 'application/json',

//             'Content-Type' => 'application/json',

//           ],

//         ]);

//         $da = json_decode($response->getBody(), true);
//         $autho = $da['token'];
//         $pwd                        = Pwdpinfo::where('id', $request->pwdpinfos_id)->first();
//         $client1 = new Client();
//         $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
//         $headers = [
//           'Authorization' => 'Bearer ' . $autho,
//           'Content-Type' => 'application/json',
//         ];
//         $response1 = $client1->post($url, [
//           'headers' => $headers,
//         ]);
//         $userDataStatusCode = $response1->getStatusCode();

//         if ($userDataStatusCode == 200) {
//           $pmt                        = json_decode($response1->getBody(), true);
//           $pmtcode                    = $pmt['pmT_SCALED'];
//           $assment                    = Assessmentreport::where('pwdpinfos_id', $pwd->id)->first();
//           $assessmentreport           = Assessmentreport::find($assment->id);
//           $assessmentreport->pmtscore = $pmtcode;
//           $assessmentreport->update();
//         }
//       } catch (ClientException $e) {
//         $response = $e->getResponse();
//         $statusCode = $response->getStatusCode();
//       }
//       usleep(10000);
//     }
//     if (auth()->user()->hasrole('DD')) {
//       return redirect()->route('assessmentreport.ddstatindex')
//         ->with('success', ' successfully');
//     } elseif (auth()->user()->hasrole('Assessment Board')) {
//       return redirect()->route('assessmentreport.arindex')
//         ->with('success', ' successfully');
//     } elseif (auth()->user()->hasrole('MS DHQ')) {
//       return redirect()->route('assessmentreport.msindex')
//         ->with('success', ' successfully');
//     } elseif (auth()->user()->hasrole('Vocational Trainer')) {
//       return redirect()->route('assessmentreport.lindex')
//         ->with('success', ' successfully');
//     } elseif (auth()->user()->hasrole('tevta')) {
//       return redirect()->route('assessmentreport.tindex')
//         ->with('success', ' successfully');
//     }
//   }
public function update(Request $request, $id)
{
    if (auth()->user()->hasrole('DD')) {
        $za = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        $ch = DB::select("SELECT * FROM assessmentreports WHERE regnum = '$za'");

        if (!empty($ch)) {
            return Redirect::back()->withErrors(['msg' => 'Certificate number already taken refresh the page']);
        } else {
            $z = url('/');
            $hr = $z . '/' . $za;
            $regdate = DB::select("SELECT regdate FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->regdate;

            if ($regdate > "2021-10-01") {
                $datanum = DB::select("SELECT phone FROM pwdpinfos WHERE id = '$request->pwdpinfos_id'")[0]->phone;
                $securityKey = config('services.messagepitb.securityKey');
                $dataNumber = $datanum;
                $smsText = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';

                // Insert SMS log with 'pending' status
                $createdAt = now();
                DB::table('sms_logs')->insert([
                    'phone_no' => $dataNumber,
                    'message' => $smsText,
                    'status' => 'pending',
                    'error' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $model = [
                    'phone_no' => $dataNumber,
                    'sms_text' => $smsText,
                    'sec_key' => $securityKey,
                    'sms_language' => 'urdu'
                ];

                $post_string = http_build_query($model);
                $url = config('services.messagepitb.url');

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

                $curl_response = curl_exec($ch);

                // Identify the record to update
                $recordIdentifier = [
                    'phone_no' => $dataNumber,
                    'created_at' => $createdAt,
                ];

                if ($curl_response === false) {
                    // Handle cURL error
                    $error = curl_error($ch);
                    DB::table('sms_logs')->where($recordIdentifier)->update([
                        'status' => 'failed',
                        'error' => $error,
                        'updated_at' => now(),
                    ]);
                } else {
                    // Decode the response
                    $res_txt = json_decode($curl_response, true);
                    if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'sent',
                            'error' => null,
                            'updated_at' => now(),
                        ]);
                    } else {
                        DB::table('sms_logs')->where($recordIdentifier)->update([
                            'status' => 'failed',
                            'error' => $res_txt['message'] ?? 'Unknown error',
                            'updated_at' => now(),
                        ]);
                    }
                }

                curl_close($ch);

                DB::table('smscount')
                    ->where('id', 1)
                    ->update([
                        'certi_count' => DB::raw('certi_count + 1'),
                    ]);
            }
        }
    }

    $this->validate($request, [
        'aprovince' => '',
        'adistrict' => '',
        'aboard' => '',
        'adate' => '',
        'regnum' => '',
        'regdt' => '',
        'regd' => '',
        'regb' => '',
        'regn' => '',
        'regdep' => '',
        'fittowork' => '',
        'fitjob' => '',
        'prosthesis' => '',
        'dtraining' => '',
        'equipment' => '',
        'mtreatment' => '',
        'cmdhq' => '',
        'cmdhqverified' => '',
        'reasoncmdhq' => '',
        'vocationalm' => '',
        'vocationalmverified' => '',
        'reasonvocationalm' => '',
        'technicalm' => '',
        'technicalmverified' => '',
        'reasontechnicalm' => '',
        'swofficer' => '',
        'swofficerverified' => '',
        'reasonswofficer' => '',
    ]);

    $user = Assessmentreport::find($id);
    $newDate = date('Y-m-d', strtotime($request['adate'] . ' + 5 years'));
    $user->update([
        'adate' => $request['adate'],
        'expdate' => $newDate,
        'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
        'regb' => $request['regb'],
        'regn' => $request['regn'],
        'regdep' => $request['regdep'],
        'fitjob' => $request['fitjob'],
        'dtraining' => $request['dtraining'],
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
        'swofficerdate' => $request['swofficerDate'],
        'technicalmdate' => $request['technicalmDate'],
        'vocationalmdate' => $request['vocationalmDate'],
        'cmdhqdate' => $request['cmdhqDate'],
    ]);

    // if ($request->secure()) {
    //     try {
    //         $client = new Client();
    //         $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Content-Type' => 'application/json',
    //             ],
    //         ]);

    //         $da = json_decode($response->getBody(), true);
    //         $autho = $da['token'];
    //         $pwd = Pwdpinfo::where('id', $request->pwdpinfos_id)->first();
    //         $client1 = new Client();
    //         $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
    //         $headers = [
    //             'Authorization' => 'Bearer ' . $autho,
    //             'Content-Type' => 'application/json',
    //         ];
    //         $response1 = $client1->post($url, [
    //             'headers' => $headers,
    //         ]);
    //         $userDataStatusCode = $response1->getStatusCode();

    //         if ($userDataStatusCode == 200) {
    //             $pmt = json_decode($response1->getBody(), true);
    //             $pmtcode = $pmt['pmT_SCALED'];
    //             $assment = Assessmentreport::where('pwdpinfos_id', $pwd->id)->first();
    //             $assessmentreport = Assessmentreport::find($assment->id);
    //             $assessmentreport->pmtscore = $pmtcode;
    //             $assessmentreport->update();
    //         }
    //     } catch (ClientException $e) {
    //         $response = $e->getResponse();
    //         $statusCode = $response->getStatusCode();
    //     }
    //     usleep(10000);
    // }

    if (auth()->user()->hasrole('DD')) {
        return redirect()->route('assessmentreport.ddstatindex')
            ->with('success', ' successfully');
    } elseif (auth()->user()->hasrole('Assessment Board')) {
        return redirect()->route('assessmentreport.arindex')
            ->with('success', ' successfully');
    } elseif (auth()->user()->hasrole('MS DHQ')) {
        return redirect()->route('assessmentreport.msindex')
            ->with('success', ' successfully');
    } elseif (auth()->user()->hasrole('Vocational Trainer')) {
        return redirect()->route('assessmentreport.lindex')
            ->with('success', ' successfully');
    } elseif (auth()->user()->hasrole('tevta')) {
        return redirect()->route('assessmentreport.tindex')
            ->with('success', ' successfully');
    }
}


  // opt for medical reports sample just for doctors
  public function bookingdisability(Pwdpinfo $pwdpinfo)
  {
    $data['types'] = Type::get(["name", "id"]);
    return view('dpregformviews.doctor.docform', $data);
  }
  // opt
  public function getsd(Request $request)
  {
    $data['causes'] = Cause::where("type_id", $request->type_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function getTrainingByType(Request $request)
  {
    $data['training'] = Tevta_training::where("type_id", $request->type_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function gettype(Request $request)
  {
    $data['natures'] = Nature::where("type_id", $request->type_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function getcause(Request $request)
  {
    $data['prothesiss'] = Prosthesis::where("type_id", $request->type_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function getnature(Request $request)
  {
    $data['mtreatments'] = Mtreatment::where("type_id", $request->type_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  public function getequip(Request $request)
  {
    $data['mequipments'] = Mequipment::where("type_id", $request->type_id)
      ->get(["name", "id"]);
    return response()->json($data);
  }
  // opt
  // opt
  public function social()
  {
    $user = Auth::user()->district;
    $user1 = DB::select("Select name from bdistricts where id = $user");
    foreach ($user1 as $user1) {
      $districts = DB::connection('mysql3')->select("SELECT  districts.admitted as districtsname, count(distinct name1) as child, Count(distinct incharges.rname) as pending, incharges.user_district, Count(distinct admissions.name) as Resident ,count(DISTINCT case when visitors.meetingdate = CURRENT_DATE then visitors.id end)as 'visi' , count(DISTINCT case when Month(visitors.meetingdate) = Month(Now()) and year(visitors.meetingdate) = year(Now()) then visitors.id end)as visia
               FROM districts
               left join incharges on  districts.admitted  = incharges.user_district  and incharges.rname not in (SELECT name FROM admissions)
                LEFT JOIN admissions  ON districts.admitted = admissions.admitted and admissions.id NOt IN (SELECT admissions_id FROM discharges)
             Left join kids on admissions.id=kids.admissions_id
             Left JOin visitors on visitors.admitted = admissions.admitted

             where districts.admitted = '$user1->name'
               GROUP BY districts.admitted ORDER By districts.admitted");
    }
    $admissions = DB::connection('mysql3')->select('SELECT Count(DISTINCT admissions.admitted) as total FROM admissions');
    return view('DD.dua', compact('districts', 'admissions'));
  }
  // opt
  public function Vindex($id, $mch)
  {
    $user = Auth::user()->district;
    $user1 = DB::select("Select name from bdistricts where id = $id");
    $visitors = DB::connection('mysql2')->select("SELECT * FROM visitors where user_district=$id and user_Gender = '$mch' and property='No' and  indate is not null and outdate is null AND orphan_bnumber Not IN(SELECT orphan_bnumber FROM discharges)
             ");
    return view('/DD.vdetail', compact('visitors', 'user'));
  }
  // opt
  public function mch()
  {
    $user = Auth::user()->district;
    $user1 = DB::select("Select name from bdistricts where id = $user");
    foreach ($user1 as $user1) {
      $user2 = DB::connection('mysql2')->select("Select * from qprovinces where name = '$user1->name'");
      foreach ($user2 as $user2) {
        $orphansm = DB::connection('mysql2')->select("SELECT Count(DISTINCT orphans.d_admission) as totalm FROM orphans WHERE orphans.Gender='male' and orphans.d_admission='$user2->d_admission'");

        $orphansf = DB::connection('mysql2')->select("SELECT Count(DISTINCT orphans.d_admission) as totalf  FROM orphans WHERE orphans.Gender='female' and orphans.d_admission='$user2->d_admission'");

        $female = DB::connection('mysql2')->select("SELECT Count( orphans.Gender) as totalf FROM orphans
                     WHERE Gender= 'Female' and orphans.d_admission='$user2->d_admission'");
        $male = DB::connection('mysql2')->select("SELECT Count( orphans.Gender) as totalm FROM orphans
                     WHERE Gender= 'Male' and orphans.d_admission='$user2->d_admission'");
        $provinces = DB::connection('mysql2')->select("SELECT count(distinct incharges.bnumber) as pending, orphans.user_district,qprovinces.id as ID,qprovinces.d_admission as d_admission, qprovinces.name as districtsname, qprovinces.Gender as Model_Children_Home,Count(distinct orphans.bnumber) as Resi, Count(DISTINCT case when  visitors.indate is null or visitors.outdate is not null then  orphans.bnumber end)  as Resident,Count(DISTINCT case when visitors.property =  'No' and visitors.outdate is  null and visitors.indate is not null then  orphan_bnumber end)  as lResident, count(DISTINCT case when visitors.meetingdate = CURRENT_DATE then visitors.id end) as visi , count(DISTINCT case when Month(visitors.meetingdate) = Month(Now()) and year(visitors.meetingdate) = year(Now()) then visitors.id end)as visia
        FROM orphans Right JOIN qprovinces ON qprovinces.d_admission = orphans.d_admission And qprovinces.Gender= orphans.Gender AND orphans.bnumber Not IN(SELECT orphan_bnumber FROM discharges)
        left join incharges on  qprovinces.d_admission  = incharges.user_district  and incharges.bnumber not in (SELECT bnumber FROM orphans)
        Left JOin visitors on visitors.orphan_bnumber = orphans.bnumber where qprovinces.name = '$user2->name'
        Group By qprovinces.id ORDER By qprovinces.id");
      }
    }
    return view('DD.mch', compact('orphansm', 'orphansf', 'provinces', 'female', 'male'));
  }
  // opt
  public function getbdate(Request $request)
  {
    $dar = DB::select("SELECT DISTINCT boarddate, boardnum from docforms where boarddate like '$request->date%' and board_id = '$request->mboard_id'order by boarddate ASC ");
    $dat = DB::select("SELECT * from boardmonths where id = EXTRACT(MONTH FROM '$request->date-25')");
    $da = DB::select("SELECT (EXTRACT(YEAR FROM '$request->date-25') % 100 ) as year ");
    $result = [];
    foreach ($dar as $za1) {
      foreach ($dat as $user) {
        foreach ($da as $user1) {

          $result[] = (object) array_merge((array) $za1, (array) $user, (array) $user1);
        }
      }
    }
    return response()->json($result);
  }
  // opt
  public function assessmentreject(Request $request)
  {
    $user_id       = Auth::user()->id;
    $user_board    = Auth::user()->board;
    $user_district = Auth::user()->district;

    $queryBuilder  =  DB::table('assessmentreports')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->whereNotIn('pwdpinfos.id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('rassessmentreports');
      })
      ->select('pwdpinfos.id', 'assessmentreports.swofficerverified', 'assessmentreports.technicalmverified', 'assessmentreports.cmdhqverified', 'assessmentreports.vocationalmverified', 'assessmentreports.pwdpinfos_id', 'docforms.pwdpinfos_id', 'assessmentreports.regdep', 'assessmentreports.regn', 'pwdpinfos.image', 'assessmentreports.regnum', 'assessmentreports.fittowork', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'assessmentreports.aboard', 'assessmentreports.adistrict', 'docforms.created_at', 'docforms.docdate', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd', 'assessmentreports.reasoncmdhq', 'assessmentreports.reasontechnicalm', 'assessmentreports.reasonvocationalm', 'assessmentreports.reasonswofficer')
      ->where('assessmentreports.aboard', '=', $user_board)
      ->where('assessmentreports.regdep', '!=', 'Not Disabled')
      ->whereNull('assessmentreports.regn');
    $queryBuilder =  $queryBuilder->where(function ($query) {
      $query->where('assessmentreports.swofficerverified', '=', 'SNo')->orwhere('assessmentreports.technicalmverified', '=', 'TNo')->orwhere('assessmentreports.vocationalmverified', '=', 'VNo')->orwhere('assessmentreports.cmdhqverified', '=', 'CNo');
    });
    $TotalCases          = $queryBuilder->get();
    $jsonDecodepwdpinfos = json_decode($TotalCases);
    $dis                 = bdistrict::select('id', 'name')->get();
    $board               = Mboard::select('id', 'name')->get();
    $types               = Type::select('id', 'name')->get();
    $natures             = Nature::select('id', 'name')->get();
    $causes              = Cause::select('id', 'name')->get();
    foreach ($jsonDecodepwdpinfos as $dat) {
      foreach ($board as $b) {
        if ($b->id == $dat->aboard) {
          $dat->aboard = $b->name;
        }
      }
      foreach ($dis as $b) {
        if ($b->id == $dat->adistrict) {
          $dat->adistrict = $b->name;
        }
      }
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
      foreach ($causes as $b) {
        if ($b->id == $dat->causeofd) {
          $dat->causeofd = $b->name;
        }
      }
      foreach ($natures as $b) {
        if ($b->id == $dat->natureofd) {
          $dat->natureofd = $b->name;
        }
      }
    }
    return view('dpregformviews.MedicalBoard.onVerficationReject', compact('jsonDecodepwdpinfos'));
  }
  // dabdashboard View
  public function totalbyBoardList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

    $prosthesiss  = Prothesis::all();
    $mequips      = Mequip::all();
    $provinces    = Province::all();
    $appointments = Appointment::all();
    $districts = Bdistrict::all();
    $boards = Mboard::all();

    $types = Type::all();
    $natures = Nature::all();
    $causes = Cause::all();
    $typeofds = Typeofd::all();
    $natureofds = Natureofd::all();
    $causeofds = Causeofd::all();
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function phyList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function phymaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Male')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function phyfemaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Female')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function phytransList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function visualList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function visualmaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Male')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function visualfemaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Female')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function visualtransList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function hearingList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function hearingmaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Male')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function hearingfemaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Female')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function hearingtransList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function intelList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function intelmaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Male')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function intelfemaleList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Female')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function inteltransList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function fittoworkList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->where('assessmentreports.fittowork', '=', 'Yes')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function notfittoworkList($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('assessmentreports.fittowork', '=', 'No')
      ->where('mboards.id', '=', $id)
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('id', 'pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // UsamaUmer
  public function sDirtList(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListPhy(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListPhyMale(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->where('pwdpinfos.gender', '=', 'Male')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListPhyFemale(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->where('pwdpinfos.gender', '=', 'Female')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListPhyTrans(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // vs
  public function sDirtListVis(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListVisMale(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [9])
      ->where('pwdpinfos.gender', '=', 'Male')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListVisFemale(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [9])
      ->where('pwdpinfos.gender', '=', 'Female')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListVisTrans(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [9])
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // hearing
  public function sDirtListhearingAll(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListhearingMales(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [1, 2])
      ->where('pwdpinfos.gender', '=', 'Male')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListhearingFemales(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [1, 2])
      ->where('pwdpinfos.gender', '=', 'Female')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListhearingTransgenders(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [1, 2])
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  // intel
  public function sDirtListintellectualAll(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListintellectualMales(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [4])
      ->where('pwdpinfos.gender', '=', 'Male')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function sDirtListintellectualFemales(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [4])
      ->where('pwdpinfos.gender', '=', 'Female')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sDirtListintellectualTransgenders(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {

    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->whereIn('docforms.typeofd', [4])
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sDirtListfittoworkAll(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('assessmentreports.fittowork', '=', 'Yes')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function sDirtListnotfittoworkAll(Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'appointments.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('assessmentreports.fittowork', '=', 'No')
      ->whereNotNull('assessmentreports.regn')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)->appends(request()->query());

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
    return view('Director.pwdDabDashboard', compact('pwdpinfos', 'prosthesiss', 'mequips', 'appointments', 'types', 'causes', 'natures', 'causeofds', 'natureofds', 'typeofds', 'districts', 'boards', 'assessmentreports'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function unresolvedCasesFitToWork()
  {
        ini_set('max_execution_time', '2000');

    $district_id = Auth()->user()->district;
    $UnresolvedCases = DB::select("SELECT pwdpinfos.id as pwd_id, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, pwdpinfos.phone,  SUBSTRING(docforms.boarddate, 1, 10) as adate , assessmentreports.regnum, pwdpinfos.district, pwdpinfos.typeofd, COALESCE((SELECT name FROM causes WHERE causes.id = pwdpinfos.causeofd), 'Not Defined') AS causeofd, assessmentreports.fittowork
    FROM `assessmentreports`
    left join pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
    left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
    where assessmentreports.fittowork is null and assessmentreports.adistrict = '$district_id'
    ;");
    $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
    $typeofd  = DB::select('SELECT types.id, types.name FROM types');

    $pending = count($UnresolvedCases);
    $resolvedCount = AssessmentReport::leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->where('pwdpinfos.district', $district_id)
      ->whereNotNull('assessmentreports.fittowork')
      ->count();
    foreach ($UnresolvedCases as $info) {
      foreach ($district as $dis) {
        if ($info->district == $dis->id) {
          $info->district = $dis->name;
        }
      }
      foreach ($typeofd as $type) {
        if ($info->typeofd == $type->id) {
          $info->typeofd = $type->name;
        }
      }
      if ($info->fittowork == null) {
        $info->fittowork = 'Not Defined';
      }
      if ($info->lastname == null) {
        $info->lastname = '';
      }
    }



    return view('DD.FitToWorkUnresolved', compact('UnresolvedCases', 'pending', 'resolvedCount'));
  }


  public function ResolvedCases(Request $request)
  {
    $district_id = Auth()->user()->district;
    $Resolved = DB::select("SELECT pwdpinfos.id as pwd_id, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, assessmentreports.regnum, pwdpinfos.district, pwdpinfos.typeofd, assessmentreports.fittowork
    FROM `assessmentreports`
    left join pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
    where assessmentreports.fittowork is not null and assessmentreports.adistrict = '$district_id' and  assessmentreports.fittowork is not null ;");
    $resolvedCount = count($Resolved);
    $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
    $typeofd  = DB::select('SELECT types.id, types.name FROM types');
    foreach ($Resolved as $info) {
      foreach ($district as $dis) {
        if ($info->district == $dis->id) {
          $info->district = $dis->name;
        }
      }
      foreach ($typeofd as $type) {
        if ($info->typeofd == $type->id) {
          $info->typeofd = $type->name;
        }
      }
      if ($info->fittowork == null) {
        $info->fittowork = 'Not Defined';
      }
      if ($info->lastname == null) {
        $info->lastname = '';
      }
    }
    return view('DD.ResolvedFitToWorks', compact('Resolved', 'resolvedCount'));
  }
  public function UpdateFitToWork(Request $request)
  {
    $assessmentReport = AssessmentReport::where('pwdpinfos_id', $request->id)->first();
    if ($assessmentReport) {
      $assessmentReport->fittowork = $request->value;
      $assessmentReport->save();

      return response()->json(['success' => 'Fit to Work Updated Successfully...!', 'status' => 200], 200);
    } else {
    }
  }

  //mso comaplints section

  public function msoComplaints(Request $request)
  {
    $client = new \GuzzleHttp\Client();
    $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category',  [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $pwds = json_decode($cat->getBody());
    $category = $pwds->category;
    $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory',  [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $pwds2 = json_decode($subcat->getBody());
    $subcategory = $pwds2->subcategory;
    $districts = Bdistrict::select('id', 'name')->get();
    return view('AssessmentB.msoComplaints', compact('category', 'subcategory', 'districts'));
  }

  public function msoStoreComplaint(Request $request)
  {
    $validatedData = $request->validate([
      'category' => 'required',
      'subcategory' => 'required',
      'districts' => 'required',
      'cnic' => 'required',
      'phoneno' => 'required',
      'complaint_details' => 'required',
      'complaint_audio' => '',
      'complain_pic' => '',
      'complaint_video' => 'image|mimes:jpeg,jpg,png,gif',
    ]);
    $date = Carbon::now()->format('Y-m-d');
    if ($request->file('complaint_video')) {
      $file = $request->file('complaint_video');
      $base64Data = base64_encode(File::get($file));
    } else {
      $base64Data = null;
    }

    $dataForAPI = [
      'user_id'           => auth()->user()->id,
      'category'          => $validatedData['category'],
      'subcategory'       => $validatedData['subcategory'],
      'districts'         => $validatedData['districts'],
      'cnic'              => $validatedData['cnic'],
      'phoneno'           => $validatedData['phoneno'],
      'complaint_details' => $validatedData['complaint_details'],
      'complaint_audio'   => $validatedData['complaint_audio'],
      'complaint_pic'     => $validatedData['complain_pic'],
      'complaint_video'   => $base64Data,
      'complaint_type'    => 'Complaint',
      'noc'               => null,
      'system'            => '1',
      'source'            =>  '1',
      'req_date'          => $date,
      'status'            => null,
      'app_source'        => '1',
      'app_data'          => 'PWD Web MSO',
    ];
    $response = Http::withoutVerifying()->post('https://complaint-swbm-mis.punjab.gov.pk/api/webcomplains', $dataForAPI);
    if ($response->successful()) {
      $response = $response->body();
      if (auth()->user()->hasRole('Assessment Board')) {
        return redirect('/mso/mso-complain-stats');
      }
    } else {
      return back()->with('error', 'API request failed');
    }
  }

  public function msoComplaintStats(Request $request)
  {
    ini_set('max_execution_time', '300');
    $user_id = auth()->user()->id;
    //   dd('l',$user_id);
    $user_district = auth()->user()->district;
    // $appdata   = Http::withoutVerifying()->get('https://complaint-swbm-mis.punjab.gov.pk/api/pwd/serviceprovider/dailycomplaintstats/' . $user_id);
    // $appdata   = json_decode($appdata->body());

    $client = new Client();
    $response = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/pwd/serviceprovider/dailycomplaintstats/' . $user_id, [
      'verify' => false
    ]);
    // dd($response);
    $appdata = json_decode($response->getBody()->getContents());
    // dd($appdata);

    if (isset($appdata->appdata)) {
      $appdata = $appdata->appdata;
      $labels = array_column($appdata, 'CombinedDates');
      $data = array_column($appdata, 'total');
    } else {
      $appdata = NULL;
      $labels = NULL;
      $data = NULL;
    }

    $system   = Http::withoutVerifying()->get('https://complaint-swbm-mis.punjab.gov.pk/api/pwd/serviceprovider/complaintstats/' . $user_id . '/' . $user_district);
    $system   = json_decode($system->body());

    return view('AssessmentB.msoComplaintstats', compact('appdata', 'labels', 'data', 'system'));
  }

  public function msoShowComplaintData($type, $userId)
  {
    try {
      $data = $this->fetchDataFromApi($type, $userId);
      $districts = DB::select("SELECT * FROM bdistricts");
      $districtMap = [];

      foreach ($districts as $district) {
        $districtMap[$district->id] = $district->name;
      }

      if (array_key_exists('serviceprovidertotal', $data)) {
        foreach ($data['serviceprovidertotal'] as &$dat) {
          if (isset($districtMap[$dat['district']])) {
            $dat['district'] = $districtMap[$dat['district']];
          }
        }
      }

      if (array_key_exists('serviceproviderpending', $data)) {
        foreach ($data['serviceproviderpending'] as &$dat) {
          if (isset($districtMap[$dat['district']])) {
            $dat['district'] = $districtMap[$dat['district']];
          }
        }
      }

      if (array_key_exists('serviceproviderresolved', $data)) {
        foreach ($data['serviceproviderresolved'] as &$dat) {
          if (isset($districtMap[$dat['district']])) {
            $dat['district'] = $districtMap[$dat['district']];
          }
        }
      }

      return view('AssessmentB.complaintShow', compact('type', 'data'));
    } catch (\Exception $e) {
      return redirect()->back()->with('error', $e->getMessage());
    }
  }

  private function fetchDataFromApi($type, $userId)
  {
    $client = new Client();
    $apiUrl = '';
    switch ($type) {
      case 'total':
        $apiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/serviceprovidertotal/{$userId}";
        break;
      case 'pending':
        $apiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/serviceproviderpending/{$userId}";
        break;
      case 'resolved':
        $apiUrl = "https://complaint-swbm-mis.punjab.gov.pk/api/serviceproviderresolved/{$userId}";
        break;
      default:
        throw new \Exception('Invalid complaint type.');
    }
    $response = $client->request('GET', $apiUrl, [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
      'verify' => false,
    ]);
    $data = json_decode($response->getBody()->getContents(), true);
    return $data;
  }


}
