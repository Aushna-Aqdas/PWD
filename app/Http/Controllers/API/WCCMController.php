<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Assessmentreport;
use App\Models\Bdistrict;
use App\Models\Biometric;
use App\Models\BTehsil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Guardian;
use App\Models\Mso_type;
use App\Models\Causeofd;

use App\Models\Tehsil;
use Illuminate\Support\Facades\Storage;
use App\Models\HimmatVerifications;
use App\Models\Type;
use App\Models\Cause;
use App\Models\Degreename;
use App\Models\Docform;
use App\Models\Grade;
use App\Models\HcAccounts;
use App\Models\HcDraftinfos;
use App\Models\HcProthesis;
use App\Models\HimmatVerification;
use App\Models\Majorsub;
use App\Models\Mboard;
use App\Models\Mequip;
use App\Models\Nature;
use App\Models\Prothesis;
use App\Models\Province;
use App\Models\Pwdpedu;
use App\Models\Pwdpfile;
use App\Models\Pwdpinfo;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Schedule;
use App\Models\Typeofd;
use App\Models\Uniname;
use App\Models\User;
use Hash;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;

class WCCMController extends Controller
{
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
                    if ($request['cnic'] != '') {

                        $s = $request->cnic;
                    } else {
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
                if ($request['cnic'] != '') {
                    $ss = $request->cnic;
                } else {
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
                    return response()->json([
                        'pwdpinfos' => $pwdpinfos,
                        'types' => $types,
                        'mequips' => $mequips,
                        'prosthesiss' => $prosthesiss,
                        'causes' => $causes,
                        'natures' => $natures,
                        'districts' => $districts,
                        'boards' => $boards,
                        'date' => $date,
                        'status' => 200
                    ], 200);
                } else if (!empty($check)  && !empty($newdata)) {
                    try {
                        $pwdpinfos = DB::select("SELECT assessmentreports.*, pwdpinfos.*,users.id ,users.name, users.crms, users.province, users.division, users.district, users.tehsil, users.board, users.email, users.phoneno, docforms.* 
                FROM assessmentreports 
                join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
                  left join users on users.id = pwdpinfos.user_id
              left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              where pwdpinfos.cnic = $ss and assessmentreports.regn is not null
              ");
                        $adate = DB::select("SELECT adate FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id  
              where pwdpinfos.cnic = $ss and assessmentreports.regn is not null
              ")[0]->adate;
                        return response()->json([
                            'pwdpinfos' => $pwdpinfos,
                            'types' => $types,
                            'mequips' => $mequips,
                            'prosthesiss' => $prosthesiss,
                            'causes' => $causes,
                            'natures' => $natures,
                            'districts' => $districts,
                            'boards' => $boards,
                            'date' => $date,
                            'adate' => $adate,
                            'status' => 200
                        ], 200);
                    } catch (\Exception $e) {

                        return response()->json([
                            'msg' => 'Certificate is not issued',
                            'status' => '404'
                        ], 404);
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

                            return response()->json([
                                'pwdpinfos' => $pwdpinfos,
                                'types' => $types,
                                'mequips' => $mequips,
                                'prosthesiss' => $prosthesiss,
                                'causes' => $causes,
                                'natures' => $natures,
                                'districts' => $districts,
                                'boards' => $boards,
                                'date' => $date,
                                'adate' => $adate,
                                'status' => 200
                            ], 200);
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


                        return response()->json([
                            'pwdpinfos' => $pwdpinfos,
                            'types' => $types,
                            'mequips' => $mequips,
                            'prosthesiss' => $prosthesiss,
                            'causes' => $causes,
                            'natures' => $natures,
                            'districts' => $districts,
                            'boards' => $boards,
                            'date' => $date,
                            'adate' => $adate,
                            'status' => 200
                        ], 200);
                    } catch (\Exception $e) {
                        return response()->json([
                            'msg' => 'Certificate is not issued',
                            'status' => '404'
                        ], 404);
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

                    return response()->json([
                        'pwdpinfos' => $pwdpinfos,
                        'types' => $types,
                        'mequips' => $mequips,
                        'prosthesiss' => $prosthesiss,
                        'causes' => $causes,
                        'natures' => $natures,
                        'districts' => $districts,
                        'boards' => $boards,
                        'date' => $date,
                        'status' => 200
                    ], 200);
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

                        return response()->json([
                            'pwdpinfos' => $pwdpinfos,
                            'types' => $types,
                            'mequips' => $mequips,
                            'prosthesiss' => $prosthesiss,
                            'causes' => $causes,
                            'natures' => $natures,
                            'districts' => $districts,
                            'boards' => $boards,
                            'date' => $date,
                            'adate' => $adate,
                            'status' => 200
                        ], 200);
                    } catch (\Exception $e) {
                        return response()->json([
                            'msg' => 'Certificate is not issued',
                            'status' => '404'
                        ], 404);
                    }
                }
            }
        
    }
}
