<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyReport;
use App\Models\Bdistrict;
use App\Models\Mboard;
use DB;
use Auth;


class DfcController extends Controller
{
    // not in use
    public function show(MonthlyReport $monthlyreport,Request $request){    
        $userdistrict = Auth::user()->district ;
        $monthlyr = MonthlyReport::all()->where('date', '=', $request->date)->where('district_id',  $userdistrict);
        $district = Bdistrict::all();
        
        return  view('Reports/DFCreport',compact('monthlyr','district','userdistrict'));
    }
    // not in use
    public function showq(Request $request){

        $district = bdistrict::all();
        $districtwise = $request->district;
        $date = $request->date;
        $user_district = auth()->user()->district;
        
        if ($request->date != NULL && $request->district == NULL) {

            $dfcs = DB::table('monthly_reports')->where('date', '=', $request->date)->select('*')->paginate(10)->appends(request()->query());

        } elseif ($request->date != NULL && $request->district != NULL) {

            $dfcs = DB::table('monthly_reports')->where('date', '=', $request->date)->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());

        } elseif ($request->date == NULL && $request->district != NULL) {

            $dfcs = DB::table('monthly_reports')->where('district_id', '=', $request->district)->select('*')->paginate(10)->appends(request()->query());

        } else {

            $dfcs = DB::table('monthly_reports')->select('*')->paginate(10)->appends(request()->query());

        }

        return view('Reports.DFCreport', compact('dfcs', 'district', 'date', 'districtwise', 'user_district'))->with('i',($request->input('page',1) - 1) *10);

    }
}
