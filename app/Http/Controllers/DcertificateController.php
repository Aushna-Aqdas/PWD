<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Bdistrict;
use App\Models\Mboard;
use Illuminate\Http\Request;
use App\Models\Cause;
use App\Models\Nature;
use App\Models\Type;
use App\Models\Prothesis;
use App\Models\Mequip;

class DcertificateController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:certificate-list|certificate-create|certificate-edit|certificate-delete', ['only' => ['index', 'store', 'show']]);
        $this->middleware('permission:certificate-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:certificate-edit', ['only' => ['edit', 'aupdate']]);
        $this->middleware('permission:certificate-delete', ['only' => ['destroy']]);
    }

    public function show($id, Request $request)
    {
        // dd($id);
        $reassessdate        = DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$id' ");
        if ($reassessdate != "") {
            $dar = DB::select("SELECT rassessmentreports.regn from rassessmentreports where rassessmentreports.pwdpinfos_id = '$id' ");
            if ($dar == NULL) {
                $date = '';
            } else {
                $date = DB::select("SELECT rassessmentreports.adate from rassessmentreports where rassessmentreports.pwdpinfos_id = '$id' ")[0]->adate;
            }
        }
        $newdata = DB::select("SELECT reassessments.ddv from reassessments where reassessments.pwdpinfos_id = '$id'");
        $check =  DB::select("SELECT reassessments.id from reassessments where reassessments.pwdpinfos_id = '$id'");
        $prosthesiss    = Prothesis::select('id', 'name')->get();
        $mequips        = Mequip::select('id', 'name')->get();
        $districts      = Bdistrict::select('id', 'name')->get();
        $boards         = Mboard::select('id', 'name')->get();
        $types          = Type::select('id', 'name')->get();
        $natures        = Nature::select('id', 'name')->get();
        $causes         = Cause::select('id', 'name')->get();

        if (!empty($check) && empty($newdata)) {
            $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            where pwdpinfos.id = '$id'   ");
            return view('status.userCertificatecopy', compact('adate', 'pwdpinfos', 'mequips', 'prosthesiss', 'types', 'causes', 'natures', 'districts', 'boards', 'date'));
        } else if (!empty($check)  && !empty($newdata)) {
            $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            where pwdpinfos.id = '$id'");
            $adate = DB::select("SELECT adate FROM  assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            where pwdpinfos.id = '$id'")[0]->adate;
            return view('dpregformviews.dcertificate.certificate', compact('adate', 'pwdpinfos', 'mequips', 'prosthesiss', 'types', 'causes', 'natures', 'districts', 'boards', 'date'));
        } else {
            $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            where pwdpinfos.id = '$id'   ");
                $adate = DB::select("SELECT adate FROM  assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
            left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            where pwdpinfos.id = '$id'")[0]->adate;
                return view('dpregformviews.dcertificate.certificate', compact('adate', 'pwdpinfos', 'mequips', 'prosthesiss', 'types', 'causes', 'natures', 'districts', 'boards', 'date'));
        }
    }
}
