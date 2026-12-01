<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyReport;
use App\Models\Bdistrict;
use DB;
use Auth;

class DcrcController extends Controller
{
    // Not in use
    public function show(Request $request)
    {   
        $userdistrict   = Auth::user()->district ;
        $monthlyr       = MonthlyReport::where('date', '=', $request->date)->where('district_id',  $userdistrict)->get();
        $district       = Bdistrict::all();
        return  view('Reports/DCRCreport',compact('monthlyr','district','userdistrict'));    
    } 
    // Not in use
    public function showq(Request $request)
    {
        $districtwise   = $request->district;
        $date           = $request->date;
        $district       = Bdistrict::all();
        $user_district  = auth()->user()->district;
        if ($request->date != NULL && $request->district == NULL) 
        {
            $dcrcs      = DB::table('monthly_reports')->where('date', '=', $request->date)->select('*')->paginate(10)->appends(request()->query());
        } elseif ($request->date != NULL && $request->district != NULL) 
        {
            $dcrcs      = DB::table('monthly_reports')->where('date', '=', $request->date)->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());

        } elseif ($request->date == NULL && $request->district != NULL) {
            $dcrcs      = DB::table('monthly_reports')->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());
        } else {

            $dcrcs = DB::table('monthly_reports')->select('*')->paginate(10)->appends(request()->query());
        }

        return view('Reports.DCRCreport', compact('dcrcs', 'district', 'districtwise', 'date', 'user_district'))->with('i',($request->input('page',1) - 1) *10);

    }
}
