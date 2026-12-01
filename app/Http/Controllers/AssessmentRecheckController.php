<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator, Redirect, Response, File;
use App\Models\Type;
use App\Models\Docform;
use DB;

class AssessmentRecheckController extends Controller
{
    public function assessmentRecheckingDashboard()
    {
        return view('AssessmentRecheck.assessmentrecheckingdashboard');
    }

    public function assessmentRecheckingDistrict()
    {
        return view('AssessmentRecheck.assessmentrecheckDistrict');
    }
    // otp
    public function assessmentRecheckingShowCert(Request $request)
    {
        $query = DB::table('pwdpinfos')
            ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('docforms.id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2')
            ->where('docforms.causeofd', 'like', '%' . 'not' . '%')
            ->where('docforms.board_id', '=', $request->aboard)
            ->where('docforms.doclname', '=', 'vendor')
            ->paginate(10)->appends(request()->query());
        $aboard = $request->aboard;
        return view('AssessmentRecheck.ass_recheck_list_certificate', compact('query', 'aboard'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    // otp
    public function assessmentRecheckingformCert(Request $request, $id)
    {
        $formquery = DB::table('pwdpinfos')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->select('assessmentreports.regnum',  'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'docforms.reportfile', 'docforms.reportfile2', 'docforms.doclname', 'docforms.typeofd', 'docforms.causeofd', 'docforms.natureofd')
            ->where('docforms.id', '=', $id)
            ->get();
        $types = Type::select('id', 'name')->get();
        $query = DB::table('pwdpinfos')->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')->select('docforms.*')->where('docforms.id', '=', $id)->get();
        return view('AssessmentRecheck.ass_recheck_form_certificate', compact('query', 'formquery', 'types', 'id'));
    }
    // otp 
    public function assessmentRecheckUpdate(Request $request, $id)
    {
        $request->validate([
            'typeofd' => '',
            'causeofd' => '',
            'natureofd' => '',
        ]);
        $user = auth()->user()->id;
        $doc = Docform::find($id);
        $doc->update([
            'docprofile_id' => $user,
            'typeofd' => $request['typeofd'],
            'causeofd' => $request['causeofd'],
            'natureofd' => $request['natureofd'],
        ]);
        return redirect()->route('assessmentRecheckingDistrict')->with('message', 'User record successfully updated!');
    }
    // otp
    public function search(Request $request)
    {
        $aboard = $request->aboard;
        $search = $request->input('q');
        $query = DB::table('pwdpinfos')
            ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('docforms.id', 'pwdpinfos.image', 'pwdpinfos.cnic', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'docforms.board_id', 'docforms.reportfile', 'docforms.reportfile2')
            ->where('docforms.causeofd', 'like', '%' . 'not' . '%')
            ->where('docforms.board_id', '=', $request->aboard)
            ->where('docforms.doclname', '=', 'vendor')
            ->where('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->paginate(10)->appends(request()->query());
        return view('AssessmentRecheck.ass_recheck_list_certificate', compact('query', 'aboard'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
}
