<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Pwdpinfo;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Assessmentreport;
use App\Models\Pcrdpno;
use App\Models\Type;
use Carbon\Carbon;
//
class StatusController extends Controller
{
    // opt
    public function directtracking(Request $request)
    {
        try {
            $in         = DB::table('pwdpinfos')->where('district', $request->adistrict)->count();
            $appoint    = DB::table('appointments')->count();
            $assessment = DB::table('assessmentreports')->count();
            $doc        = DB::table('docforms')->count();
            $sw         = DB::table('assessmentreports')->where('swofficerverified', '=', 'Yes')->count();
            $tech       = DB::table('assessmentreports')->where('technicalmverified', '=', 'Yes')->count();
            $vocation   = DB::table('assessmentreports')->where('vocationalmverified', '=', 'Yes')->count();
            $cmd        = DB::table('assessmentreports')->where('cmdhqverified', '=', 'Yes')->count();
            $regn       = DB::table('assessmentreports')->where('regn', '>', 0)->count();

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
            if (empty($sw)) {
                $e = 0;
            } else {
                $e = 1;
            }
            if (empty($tech)) {
                $f = 0;
            } else {
                $f = 1;
            }
            if (empty($vocation)) {
                $g = 0;
            } else {
                $g = 1;
            }
            if (empty($cmd)) {
                $h = 0;
            } else {
                $h = 1;
            }
            if (empty($regn)) {
                $all = 0;
            } else {
                $all = 1;
            }
            $i = 9;
        } catch (\Exception $exception) {
            return redirect()->back();
        }

        return view('status.directorStatus')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'in', 'appoint', 'assessment', 'doc', 'sw', 'tech', 'vocation', 'cmd', 'regn'));
    }

    // opt draft certificate
    public function userCertificate()
    {
        $id = auth()->user()->id;
        $pwdpinfos = DB::select("SELECT *
        FROM pwdpinfos
            left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
        where pwdpinfos.user_id = $id
        ");
        $districts  = Bdistrict::select('id', 'name')->get();
        $boards     = Mboard::select('id', 'name')->get();

        return view('status.userCertificate', compact(
            'pwdpinfos',
            'districts',
            'boards'
        ));
    }
    // opt
    public function suserCertificate($id)
    {
        $pwdpinfos = DB::select("SELECT *
        FROM pwdpinfos
         left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
         left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
         where pwdpinfos.id = $id
        ");
        $districts = Bdistrict::select('id', 'name')->get();
        $boards = Mboard::select('id', 'name')->get();
        return view('status.userCertificate', compact(
            'pwdpinfos',
            'districts',
            'boards'
        ));
    }
    // opt
    public function status()
    {
        if (Auth::check() && (Auth::user()->email === 'maryam@pwd.local' || Auth::user()->email === 'admin@pwd.local')) {
            return redirect()->route('admin.new.dashboard');
        }

        $red    = date('Y-m-d h:m:s');
        $user1  = Auth::user()->id;
        $id     = $user1;
        // and ddate < '$red'
        $user   =  Pwdpinfo::where('user_id', $user1)->first();
        if (!empty($user)) {
            $pwdpinfos_id   = $user->id;
            $checka         = DB::select("SELECT * from appointments where pwdpinfos_id    = '$pwdpinfos_id' and pwdpinfos_id not in (SELECT pwdpinfos_id from docforms) ");
            $re = DB::select("SELECT * from reassessments where pwdpinfos_id    = '$pwdpinfos_id' and appoint = '1'");
            $user = $user->user_id;
            if (!empty($re)) {
                $checkar    = DB::select("SELECT * from appointments where pwdpinfos_id = '$pwdpinfos_id' and pwdpinfos_id not in (SELECT pwdpinfos_id from rdocforms) ");
            }
            if (!empty($checka) || !empty($checkar)) {
                $apre = '1';
            } else {
                $apre = '0';
            }
        } else {
            $user = "";
            $apre = '0';
        }

        $nasheman =  DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user1)->count();

        $appointment = DB::select("SELECT *
        from pwdpinfos
        left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
        where pwdpinfos.user_id = $user1 and regn is not null ");


        try {

            $in = DB::select("SELECT id from pwdpinfos where user_id = '$id'")[0]->id;
        } catch (\Exception $exception) {

            $in = '0';
        }

        $sms3 = DB::select("SELECT * from docforms where pwdpinfos_id = $in and remarks is not null");

        if ($sms3 == true) {

            $sms3 = 1;
        } else {

            $sms3 = 0;
        }

        $pac_sms = DB::select("SELECT * from docforms where pwdpinfos_id = $in and pac_approval = '1'");

        if ($pac_sms == true) {

            $sms4 = 1;
        } else {

            $sms4 = 0;
        }

         try {

            $appoint_sms = DB::select("SELECT ddate from appointments where pwdpinfos_id = $in ")[0]->ddate;

            $n = str_split($appoint_sms, 10);

            $na = str_split($n['1'], 6);
            // dd($n[1]);
            $time = $n['1'];
            // dd($time,$n,$appoint_sms);
          $carbon = Carbon::parse($appoint_sms);
$isEvening = $carbon->hour < 12;
            // dd($isEvening);

            $am = 'صبح';

            $pm = 'دوپہر';



           // Part 1: First fragment of the sentence
// Static text parts




            if ($isEvening) {
$part1 = 'آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔ آپ میڈیکل معائنے کے لیے ';
$part2 = 'کو';
$part3 = ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

// Dynamic variables
$date = $n[0];       // e.g. '2024-10-26'
$time = $na[0];      // e.g. '09:00'
$am_pm = $am;        // e.g. 'AM'

// Combine time and AM with two spaces between
$timeWithAm = $time . '  ' . $am_pm;

// Final message assembling
$message = $part1 . $date .$part2.$am.$time.$part3;

                // $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

                // $smsTxt = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
                $smsText = $message;
                $smsTxt = $message;;
            } else {
$part1 = 'آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔ آپ میڈیکل معائنے کے لیے ';
$part2 = 'کو';
$part3 = ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

// Dynamic variables
$date = $n[0];       // e.g. '2024-10-26'
$time = $na[0];      // e.g. '09:00'
$am_pm = $am;        // e.g. 'AM'

// Combine time and AM with two spaces between
$timeWithAm = $time . '  ' . $am_pm;

// Final message assembling
$message = $part1 . $date .$part2.$pm.$time.$part3;

                $smsText = $message;

                $smsTxt = $message;
            }
        } catch (\Exception $exception) {

            $smsText = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';

            $smsTxt = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
        }

        if ($apre == '1') {
            $smsText = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
            $smsTxt = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
        }

        $reg = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();

        if ($reg == '[]') {
            $regnText = 'آپ سرٹیفیکیٹ کے لیے قابل اطلاق نہیں ہیں۔';
        } else {

            $regn_sms = DB::select("SELECT regnum from assessmentreports where pwdpinfos_id = $in and  regn > '0'")[0]->regnum;

            $z = url('/');

            $hr = $z . '/' . $regn_sms;

            $regnText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';
        }



        try {

            $view1 = DB::select("SELECT reassessments.ddarequest from reassessments  where reassessments.pwdpinfos_id = '$in'")[0]->ddarequest;

            $view2 = DB::select("SELECT reassessments.ddv from reassessments  where reassessments.pwdpinfos_id = '$in'")[0]->ddv;
        } catch (\Exception $exception) {

            $view1 = '';

            $view2 = '';
        }

        try {

            $appoint = DB::select("SELECT id from appointments where pwdpinfos_id = ' $in'");

            // for not disabled

            $assessment = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Disabled')->count();

            $assessmentnotdis = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Not Disabled')->count();

            $sw = DB::table('assessmentreports')
                ->select('id', 'swofficerverified')
                ->where('pwdpinfos_id', '=',  $in)
                ->get();

            $tech = DB::table('assessmentreports')->select('id', 'technicalmverified')->where('pwdpinfos_id', '=',  $in)->where('technicalmverified', '=', 'Yes')->get();

            $vocation = DB::table('assessmentreports')->select('id', 'vocationalmverified')->where('pwdpinfos_id', '=',  $in)->where('vocationalmverified', '=', 'Yes')->get();

            $cmd = DB::table('assessmentreports')->select('id', 'cmdhqverified')->where('pwdpinfos_id', '=',  $in)->where('cmdhqverified', '=', 'Yes')->get();

            $regn = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();

            $view = DB::table('assessmentreports')->select('regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();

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



            if ($sw[0]->swofficerverified == 'SNo') {
                $e = $sw[0]->swofficerverified;
            } else if ($sw[0]->swofficerverified == 'Yes') {
                $e = $sw[0]->swofficerverified;
            } else {
                $e = $sw[0]->swofficerverified;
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

            if ($view->isEmpty()) {

                $d = 2;
            } else if ($view && $view1 == '') {

                $d = 1;
            } else if ($view && $view1 && $view2) {

                $d = 1;
            } else if ($view && $view1) {

                $d = 0;
            } else if ($view && $view1 == '0') {
                $d = 1;
            }
            $i = 9;
        } catch (\Exception $exception) {
            $d = '';
            $e = '';
            $f = '';
            $g = '';
            $h = '';
            $i = '';
            $all = '';
        }
        $pwdp_id = DB::table('pwdpinfos')->where('user_id', $id)->count();

        $pwdpinfo_id = DB::select("SELECT * from pwdpinfos where user_id = $id");

        if (empty($pwdpinfo_id)) {

            $reassessment = [];

        } else {

            $reassessment = DB::table('reassessments')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get();
        }
        $msso = '';

        $tevta = '';

        $labor = '';

        $ms = '';

        if ($reassessment == []) {

            $dd = '';

            $appoint = '';

            $mso = '';

            $ddv = '';
        } else {

            $z = $pwdpinfo_id[0]->id;

            $DD = DB::select("SELECT ddarequest from reassessments where pwdpinfos_id = $z");
            if (empty($DD)) {
                $dd = '';
            } else {
                $dd = $DD[0]->ddarequest;
            }


            $DA = DB::select("SELECT appoint from reassessments where pwdpinfos_id = $z");
            if (empty($DA)) {
                $appoint = '';
            } else {
                $appoint = $DA[0]->appoint;
            }

            $DB = DB::select("SELECT mdfillform from reassessments where pwdpinfos_id = $z");
            if (empty($DB)) {
                $mso = '';
            } else {
                $mso = $DB[0]->mdfillform;
            }

            if ($mso == 1) {

                $DF = DB::select("SELECT swofficerverified from assessmentreports  where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

                $msso = $DF[0]->swofficerverified;

                $DG = DB::select("SELECT vocationalmverified from assessmentreports where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

                $labor = $DG[0]->vocationalmverified;

                $DH = DB::select("SELECT technicalmverified from assessmentreports where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

                $tevta = $DH[0]->technicalmverified;

                $DI = DB::select("SELECT cmdhqverified from assessmentreports where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

                $ms = $DI[0]->cmdhqverified;
            }

            $DC = DB::select("SELECT ddv from reassessments where pwdpinfos_id = $z");
            if (empty($DC)) {
                $ddv = '';
            } else {
                $ddv = $DC[0]->ddv;
            }
        }


        $iid = DB::table('pwdpinfos')->where('user_id', $id)->get('id');

        if ($iid->isEmpty()) {

            $reg = '';
            $regdep = '';
        } else {
            $m = $iid[0]->id;
            try {
                $dist = DB::select("SELECT regdep from  assessmentreports where pwdpinfos_id = $m")[0]->regdep;
            } catch (\Exception $exception) {
                $dist = 'Disabled';
            }
            try {
                $dist1 = DB::select("SELECT regn from  assessmentreports where pwdpinfos_id = $m")[0]->regn;
            } catch (\Exception $exception) {
                $dist1 = '';
            }

            $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $m)->get('regn');
            if ($regn->isEmpty()) {
                $regdep = '';
            } else {
                $regdep = DB::table('assessmentreports')->where('pwdpinfos_id', $m)->get('regdep')[0]->regdep;
            }
            if ($reg->isEmpty()) {
                $reg = '';
            } else {
                $reg = $regn[0]->regn;
            }
        }


        $green = 0;
        $red = 0;
        $pending = 0;

        $updateinfo = DB::select("SELECT approval from updateddetails where pwdpinfo_id = $in ");

        if ($updateinfo != []) {

            foreach ($updateinfo as $info) {
                if ($info->approval == '0') {
                    $red++;
                }
                if ($info->approval == '1') {
                    $green++;
                }
                if ($info->approval == '') {
                    $pending++;
                }
            }
            if ($pending > 0) {
                $signal = 0;
            } else if ($green == 0 && $red > 0) {
                $signal = 2;
            } else if ($green > 0 && $red == 0) {
                $signal = 1;
            } else if ($green > 0 && $red > 0) {
                $signal = 1;
            }
        } else {
            $signal = 0;
            $updateinfo = "";
        }

        if ($iid->isEmpty()) {
            $pcrdpno = '';
        } else {

            $pcrdpno = Pcrdpno::where('pwdpinfos_id', $iid[0]->id)->get();
            if ($pcrdpno == '[]') {
                $pcrdpno = Assessmentreport::where('pwdpinfos_id', $iid[0]->id)->get();

                if ($pcrdpno == '[]') {

                    $pcrdpno = '';
                } else {
                    $pcrdpno = $pcrdpno[0]->regnum;
                }
            } else {
                $pcrdpno = $pcrdpno[0]->pcrdpno;
            }
        }
        if ($view->isEmpty() && $regdep == 'Not Disabled') {

            $PwdNotInPwdpinfos = DB::table('users')
                ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
                ->select('*')
                ->where('users.id', auth()->user()->id)
                ->whereNotNull('pwdpinfos.user_id')
                ->count();
            return view('status.statusre')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4', 'assessment', 'assessmentnotdis', 'user', 'nasheman', 'appointment', 'pwdpinfo_id', 'reg', 'reassessment', 'dd', 'ddv', 'appoint', 'mso', 'msso', 'tevta', 'ms', 'labor', 'regdep', 'dist', 'dist1', 'apre', 'signal', 'updateinfo', 'pcrdpno', 'PwdNotInPwdpinfos'));
        } elseif ($view->isEmpty() && $view1 == '') {

            $PwdNotInPwdpinfos = DB::table('users')
                ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
                ->select('*')
                ->where('users.id', auth()->user()->id)
                ->whereNotNull('pwdpinfos.user_id')
                ->count();
            return view('status.status')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4', 'assessment', 'assessmentnotdis', 'user', 'nasheman', 'appointment', 'apre', 'pwdpinfo_id', 'reg', 'regdep', 'pcrdpno', 'PwdNotInPwdpinfos'));
        } else {

            $PwdNotInPwdpinfos = DB::table('users')
                ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
                ->select('*')
                ->where('users.id', auth()->user()->id)
                ->whereNotNull('pwdpinfos.user_id')
                ->count();
            return view('status.statusre')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4', 'assessment', 'assessmentnotdis', 'user', 'nasheman', 'appointment', 'pwdpinfo_id', 'reg', 'reassessment', 'dd', 'ddv', 'appoint', 'mso', 'msso', 'tevta', 'ms', 'labor', 'regdep', 'dist', 'dist1', 'apre', 'signal', 'updateinfo', 'pcrdpno', 'PwdNotInPwdpinfos'));
        }
    }
public function store(Request $request)
{
    $pwdpinfo_id = $request->input('pwdpinfo_id');

    if (DB::table('hc_feedback')->where('pwdpinfo_id', $pwdpinfo_id)->exists()) {
        return redirect()->back()->with('error', 'Feedback has already been submitted.');
    }

    $request->validate([
        'pwdpinfo_id' => 'required|integer|exists:pwdpinfos,id',
        'status' => 'required|in:alive,dead',
        'answers' => 'sometimes|required_if:status,alive|array',
        'answers.*' => 'sometimes|required_if:status,alive|integer|exists:hc_answers,id',
        'remarks' => 'nullable|string|max:1000',
    ]);

    $totalQuestions = DB::table('hc_questions')->count();

    // Validate that all questions are answered if status is alive
    if ($request->status === 'alive') {
        if (!$request->has('answers') || count($request->answers) !== $totalQuestions) {
            return redirect()->back()->with('error', 'All questions must be answered when status is "Alive".');
        }
    }

    $feedbackData = [
        'pwdpinfo_id' => $pwdpinfo_id,
        'dead' => $request->status === 'dead' ? 1 : 0, // 1 for dead, 0 for alive
        'A1' => null,
        'A2' => null,
        'A3' => null,
        'A4' => null,
        'A5' => null,
        'remarks' => $request->input('remarks', ''),
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
        'source' => 'web',
    ];

    // Only populate answers if status is alive
    if ($request->status === 'alive') {
        $questionIds = DB::table('hc_questions')->pluck('id')->toArray();
        foreach ($request->input('answers') as $question_id => $answer_id) {
            $index = array_search($question_id, $questionIds) + 1;
            if ($index <= 5) {
                $feedbackData['A' . $index] = $answer_id;
            }
        }
    }

    DB::table('hc_feedback')->insert($feedbackData);

    $statusMessage = $request->status === 'alive'
        ? 'Thank you! Your feedback has been submitted successfully.'
        : 'Thank you! The status has been recorded.';

    return redirect()->back()->with('success', $statusMessage);
}



    // opt
    public function st(Request $request)
    {
        $curr       = date('Y-m');
        $ad_user    = auth()->user()->board;
        $boardscount = DB::table('schedules')->distinct()->count('title');
        $boards = DB::table('schedules')->distinct()->select('title')->get();
        $start_date = DB::table('schedules')->distinct()->select('start_datetime')->get();
        try {
            $in = DB::select("SELECT count(users.id) as id from users  where users.board = '$ad_user' and users.id not in (SELECT pwdpinfos.users_id from pwdpinfos) and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $in = '0';
        }
        try {
            $appoint = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board = '$ad_user' and  pwdpinfos.id not in (SELECT appointments.pwdpinfos_id from appointments) and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $appoint = '0';
        }
        try {
            $doc = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board= '$ad_user' and pwdpinfos.id not in (SELECT docforms.pwdpinfos_id from docforms) and pwdpinfos.id not in (SELECT assessmentreports.pwdpinfos_id from assessmentreports) and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $doc = '0';
        }
        try {
            $sw = DB::select("SELECT count(pwdpinfos.id) as id from pwdpinfos left join assessmentreports on assessmentreports.pwdpinfos_id=pwdpinfos.id where assessmentreports.aboard= '$ad_user' and assessmentreports.regdep != 'Not Disabled'  and assessmentreports.cmdhqverified is null and assessmentreports.swofficerverified is null and assessmentreports.technicalmverified is null
            and assessmentreports.regn is null and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $sw = '0';
        }

        try {
            $tech = DB::select("SELECT count(pwdpinfos.id) as id from pwdpinfos left join assessmentreports on assessmentreports.pwdpinfos_id=pwdpinfos.id where assessmentreports.aboard= '$ad_user'  and assessmentreports.cmdhqverified is null and assessmentreports.swofficerverified= 'Yes' and assessmentreports.technicalmverified is null
            and assessmentreports.regn is null and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $tech = '0';
        }
        try {
            $vocation = DB::select("SELECT count(pwdpinfos.id) as id from pwdpinfos left join assessmentreports on assessmentreports.pwdpinfos_id=pwdpinfos.id where assessmentreports.aboard= '$ad_user'  and assessmentreports.cmdhqverified is null and assessmentreports.swofficerverified= 'Yes' and assessmentreports.vocationalmverified is null
            and assessmentreports.regn is null and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $vocation = '0';
        }

        try {
            $cmd = DB::select("SELECT count(pwdpinfos.id) as id from pwdpinfos left join assessmentreports on assessmentreports.pwdpinfos_id=pwdpinfos.id where assessmentreports.aboard= '$ad_user'  and assessmentreports.cmdhqverified is null and assessmentreports.technicalmverified = 'Yes' and assessmentreports.vocationalmverified = 'Yes'
            and assessmentreports.regn is null and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $cmd = '0';
        }

        try {
            $dd = DB::select("SELECT count(pwdpinfos.id) as id from pwdpinfos left join assessmentreports on assessmentreports.pwdpinfos_id=pwdpinfos.id where assessmentreports.aboard= '$ad_user'  and assessmentreports.cmdhqverified = 'Yes'
            and assessmentreports.regn is null and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $dd = '0';
        }
        $regn = DB::select("SELECT count(pwdpinfos.id) as id from pwdpinfos left join assessmentreports on pwdpinfos.id=assessmentreports.pwdpinfos_id where assessmentreports.aboard= '$ad_user' and assessmentreports.regn is not null and pwdpinfos.regdate > '2021-10-01'")[0]->id;

        $types = DB::table('mso_types')->get();
        $a = '1';
        $filterDate = 0;
        return view('status.abstat')->with(compact('filterDate', 'a', 'in', 'appoint', 'doc', 'sw', 'tech', 'vocation', 'cmd', 'regn', 'types', 'boardscount', 'boards', 'start_date', 'dd'));
    }
    // opt
    public function searchbydate(Request $request)
    {
        $date_query = $request->input('searchbydate');
        $filterDate = $request->input('searchbydate');

        $ad_user = auth()->user()->board;

        $boardscount = DB::table('schedules')->distinct()->count('title');

        $boards = DB::table('schedules')->distinct()->select('title')->get();

        $start_date = DB::table('schedules')->distinct()->select('start_datetime')->get();

        $in = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board = '$ad_user' and pwdpinfos.id not in (SELECT appointments.pwdpinfos_id from appointments) and pwdpinfos.id not in (SELECT docforms.pwdpinfos_id from docforms);")[0]->id;

        $appoint = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board = '$ad_user' and pwdpinfos.id in (SELECT appointments.pwdpinfos_id from appointments) and pwdpinfos.id not in (SELECT docforms.pwdpinfos_id from docforms);")[0]->id;
        $doc = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board= '$ad_user' and pwdpinfos.id in (SELECT docforms.pwdpinfos_id from docforms) and pwdpinfos.id in (SELECT assessmentreports.pwdpinfos_id from assessmentreports);")[0]->id;

        $sw = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board ='$ad_user'  and pwdpinfos.id in (SELECT assessmentreports.pwdpinfos_id from assessmentreports where assessmentreports.swofficerverified = 'Yes');")[0]->id;

        $tech = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board= '$ad_user'  and pwdpinfos.id in (SELECT assessmentreports.pwdpinfos_id from assessmentreports where assessmentreports.technicalmverified = 'Yes')")[0]->id;
        $vocation = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board = '$ad_user'  and pwdpinfos.id in (SELECT assessmentreports.pwdpinfos_id from assessmentreports where assessmentreports.vocationalmverified = 'Yes');")[0]->id;
        $cmd = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board= '$ad_user'  and pwdpinfos.id in (SELECT assessmentreports.pwdpinfos_id from assessmentreports where assessmentreports.cmdhqverified = 'Yes');")[0]->id;
 try {
            $dd = DB::select("SELECT count(pwdpinfos.id) as id from pwdpinfos left join assessmentreports on assessmentreports.pwdpinfos_id=pwdpinfos.id where assessmentreports.aboard= '$ad_user'  and assessmentreports.cmdhqverified = 'Yes'
            and assessmentreports.regn is null and regdate > '2021-10-01'")[0]->id;
        } catch (\Exception $exception) {
            $dd = '0';
        }
        $regn = DB::select("SELECT count(pwdpinfos.id) as id from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board= '$ad_user'  and pwdpinfos.id in (SELECT assessmentreports.pwdpinfos_id from assessmentreports where assessmentreports.regn > '0')")[0]->id;

        $types = DB::table('mso_types')->get();
        $a = '1';
        return view('status.abstat')->with(compact('filterDate','a', 'in', 'appoint', 'doc', 'sw', 'tech', 'vocation', 'cmd', 'regn', 'types', 'boardscount', 'boards', 'start_date', 'date_query' , 'dd'));
    }
    // opt
    public function pwdRegSearch(Request $request)
    {
        $search = $request->input('qq');
        $data = Pwdpinfo::query()
            ->where('cnic', 'LIKE', "%{$search}%")
            ->orwhere('firstname', 'LIKE', "%{$search}%")
            ->orwhere('lastname', 'LIKE', "%{$search}%")
            ->paginate(5);
        return view('status.searchreg', compact('data'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function paginate($items, $perPage = 5, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage('') ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
    // opt
    public function pwdReg(Request $request)
    {
        $ad_user = auth()->user()->board;
        $data = DB::select("SELECT pwdpinfos.* from users left join pwdpinfos on users.id=pwdpinfos.user_id where users.board = '$ad_user' and pwdpinfos.id not in (SELECT appointments.pwdpinfos_id from appointments) and pwdpinfos.id not in (SELECT docforms.pwdpinfos_id from docforms);");
        $in = DB::table('pwdpinfos')
            ->leftJoin('users AS user', 'pwdpinfos.user_id', '=', 'user.id')
            ->where('user.board', '=', auth()->user()->board)
            ->paginate(5);
        return view('status.pwdRegistrationStatus', compact('in'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function bookSearch(Request $request)
    {
        $search = $request->input('qq');
        $appoint = DB::table('appointments')
            ->leftJoin('pwdpinfos', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderby('appointments.id', 'DESC')->distinct('appointments.pwdpinfos_id')->paginate(5);
        return view('status.searchBook', compact('appoint'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function bookapp(Request $request)
    {
        $ad_user = auth()->user()->board;
        $appoint = DB::table('appointments')
            ->leftJoin('pwdpinfos', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderby('appointments.id', 'DESC')->distinct('appointments.pwdpinfos_id')->paginate(5);
        return view('status.bookAppointmentStatus', compact('appoint'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function docsearch(Request $request)
    {
        $search = $request->input('qq');
        $assessment = DB::table('docforms')
            ->leftJoin('pwdpinfos', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderBy('docforms.id', 'DESC')->distinct('docforms.pwdpinfos_id')->paginate(5);
        return view('status.searchDocAss', compact('assessment'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function docass(Request $request)
    {
        $assessment = DB::table('docforms')
            ->leftJoin('pwdpinfos', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderBy('docforms.id', 'DESC')->distinct('docforms.pwdpinfos_id')->paginate(5);
        return view('status.doctorAssessmentStatus', compact('assessment'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function searchapproval(Request $request)
    {
        $search = $request->input('qq');
        $approval = DB::table('assessmentreports')->where('cmdhqverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.searchapproval', compact('approval'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function approval(Request $request)
    {
        $approval = DB::table('assessmentreports')->where('cmdhqverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.msApprovalStatus', compact('approval'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function searchlabor(Request $request)
    {
        $search = $request->input('qq');
        $vocation = DB::table('assessmentreports')->where('vocationalmverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.searchLabor', compact('vocation'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function labor(Request $request)
    {
        $vocation = DB::table('assessmentreports')->where('vocationalmverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.laborAssessmentStatus', compact('vocation'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function searchtevta(Request $request)
    {
        $search = $request->input('qq');
        $tech = DB::table('assessmentreports')->where('technicalmverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.searchtevta', compact('tech'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function tevta(Request $request)
    {
        $tech = DB::table('assessmentreports')->where('technicalmverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.tevtaAssessmentStatus', compact('tech'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function MSOsearch(Request $request)
    {
        $search = $request->input('qq');
        $sw = DB::table('assessmentreports')->where('swofficerverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.searchMS', compact('sw'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function mso(Request $request)
    {
        $sw = DB::table('assessmentreports')->where('swofficerverified', '=', 'Yes')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.msoVerificationStatus', compact('sw'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function searchmedass(Request $request)
    {
        $search = $request->input('qq');
        $med = DB::table('assessmentreports')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);

        return view('status.searchMedAss', compact('med'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function medass(Request $request)
    {
        $med = DB::table('assessmentreports')
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.medicalAssessmentStatus', compact('med'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function certiSearch(Request $request)
    {
        $search = $request->input('qq');
        $regn = DB::table('assessmentreports')->where('regn', '>', 0)
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('users.email', 'LIKE', "%{$search}%")
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.searchCertificate', compact('regn'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function ddCertificate(Request $request)
    {
        $regn = DB::table('assessmentreports')->where('regn', '>', 0)
            ->leftJoin('pwdpinfos', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->orderBy('assessmentreports.id', 'DESC')->distinct('assessmentreports.pwdpinfos_id')->paginate(5);
        return view('status.ddCertificateStatus', compact('regn'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
    // opt
    public function abstat(Request $request)
    {
        $ad_user = auth()->user()->board;
        $boardscount = DB::table('schedules')->distinct()->count('title');
        $boards = DB::table('schedules')->distinct()->select('title')->get();
        $start_date = DB::table('schedules')->distinct()->select('start_datetime')->get();
        $in = 0;
        $appoint = 0;
        $assessment = 0;
        $doc = 0;
        $sw = 0;
        $tech = 0;
        $vocation = 0;
        $cmd = 0;
        $regn = 0;
        $types = DB::table('mso_types')->get();
        return view('status.abstat')->with(compact('in', 'appoint', 'assessment', 'doc', 'sw', 'tech', 'vocation', 'cmd', 'regn', 'types', 'boardscount', 'boards', 'start_date'));
    }
    // opt
    public function disableindex(Request $request)
    {
        $date = DB::select("SELECT DISTINCT  ddate as board FROM `appointments` WHERE  ddate like '2022-06%' and aboard = '1'");
        $types =  Type::all();
        return view('AssessmentB.disabilitydata', compact('types', 'date'));
    }
    // opt
    public function ABdashboard()
    {
        $user       = Auth::user()->id;
        $user1      = Auth::user()->board;
        $pwdpinfos  = DB::select("SELECT pwdpinfos.id, assessmentreports.swofficerverified ,assessmentreports.technicalmverified,assessmentreports.cmdhqverified,assessmentreports.vocationalmverified, assessmentreports.pwdpinfos_id,docforms.pwdpinfos_id,assessmentreports.regdep,assessmentreports.regn,pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork,pwdpinfos.cnic, pwdpinfos.firstname , pwdpinfos.lastname, assessmentreports.aboard, docforms.created_at,docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd
        FROM assessmentreports LEFT JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
        left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
        WHERE assessmentreports.aboard = $user1
        ");
        return view('status.Abdashstatus', compact(
            'pwdpinfos'
        ));
    }
    // opt
    public function abstatus($id)
    {
        try {
            $user1      = Auth::user()->board;
            $pwdpinfos  = DB::select("SELECT pwdpinfos.id, assessmentreports.swofficerverified ,assessmentreports.technicalmverified,assessmentreports.cmdhqverified,assessmentreports.vocationalmverified, assessmentreports.pwdpinfos_id,docforms.pwdpinfos_id,assessmentreports.regdep,assessmentreports.regn,pwdpinfos.image, assessmentreports.regnum, assessmentreports.fittowork,pwdpinfos.cnic, pwdpinfos.firstname , pwdpinfos.lastname, assessmentreports.aboard, docforms.created_at,docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd
            FROM assessmentreports LEFT JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
            WHERE assessmentreports.aboard = $user1
            ");
            $in     = DB::select("SELECT id from pwdpinfos where user_id = '$id'")[0]->id;
            $appoint = DB::select("SELECT id from appointments where pwdpinfos_id = ' $in'");
            $assessment = DB::select("SELECT id from assessmentreports where pwdpinfos_id = ' $in'");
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
        } catch (\Exception $exception) {
            return redirect()->back();
        }
        return view('status.abstatus')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all'));
    }
}
