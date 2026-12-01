<?php

namespace App\Http\Controllers;

use App\Models\MonthlyReport;
use App\Models\Bdistrict;
use App\Models\Mboard;
use Illuminate\Http\Request;
use DB;
use Auth;

class MonthlyReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $district = bdistrict::all();
        return  view('mform',compact('district'));
    }

    public function directorindex(Request $request)
    {
        
        $district = bdistrict::all()->where('district', '=', $request->district);
        $data = DB::select("SELECT * from monthly_reports where dab = '$request->dab' and  date = '$request->date' and district_id = '$request->dist'");
        $dab = DB::select("SELECT * from mboards ");
        
        return  view('Director/districtmonthlyReport',compact('district','dab','data'));
    }

    
    public function directorcreate(Request $request)
    {
  
        $district = bdistrict::all();
        $dab = DB::select("SELECT * from mboards ");

        return  view('Director/districtforreport',compact('district','dab'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       
                $user = Auth::user()->id;
                $district = Auth::user()->district;
                $alldistrict = Bdistrict::all();
                $board = Mboard::all();
                $district_name = DB::select("SELECT name as na from bdistricts where id = '$district' ");
                $dab = DB::select("SELECT * from mboards where bdistrict_id = '$district' ");
          
     
        return  view('Reports/monthlyReportForm',compact('district','user','district_name','alldistrict','dab','board'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreMonthlyReportRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        
        $user_id = '1';
        $district_id = '1';
       
        $data = $request->validate([
            'user_id' => '',
            'district_id'=> '',
            'date' => '',
            'dab' => '',
           'Complaints_Filed'=> '',
            'Complaints_Received'=> '',
            'Pending_Complaints'=> '',
            'Referred_PCRDP'=> '',
           'Establishment_Visited'=> '',
            'Applying_Job_Private'=> '',
            'Placed_Private'=> '',
          'Employed_Sector'=> '',
           'Meetings'=> '',
           'Funds'=> '',
           'Disability_Certificate'=> '',
            'DFC'=> '',
            'Applying_Job'=> '',
            'Vacancies'=> '',
           'Regular_Employment'=> '',
            'Visited_DMC'=> '',
            'Placed_job'=> '',
            'Database'=> '',
            
        ]);
        
       
 
        MonthlyReport::insert([
            'user_id' => $user_id,              
            'district_id'=> $district_id,
            'date'=>  $request['date'],
            'dab'=>  $request['dab'],
            'Complaints_Received'=>  $request['Complaints_Received'],
            'Complaints_Filed'=>  $request['Complaints_Filed'],
            'Complaints_Received'=>  $request['Complaints_Received'],
            'Pending_Complaints'=>  $request['Pending_Complaints'],
            'Referred_PCRDP'=>  $request['Referred_PCRDP'],
           'Establishment_Visited'=>  $request['Establishment_Visited'],
            'Applying_Job_Private'=>  $request['Applying_Job_Private'],
            'Placed_Private'=>  $request['Placed_Private'],
          'Employed_Sector'=> $request['Employed_Sector'], 
           'Meetings'=> $request['Meetings'],
           'Funds'=> $request['Funds'],
           'Disability_Certificate'=> $request['Disability_Certificate'],
            'DFC'=> $request['DFC'],
            'Applying_Job'=> $request['Applying_Job'],
            'Vacancies'=> $request['Vacancies'],
           'Regular_Employment'=> $request['Regular_Employment'],
            'Visited_DMC'=> $request['Visited_DMC'],
            'Placed_job'=> $request['Placed_job'],
            'Database'=> $request['Database'],
            
            
        ]);

        return redirect()->route('formsave.show');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MonthlyReport  $monthlyReport
     * @return \Illuminate\Http\Response
     */
    public function show(MonthlyReport $monthlyReport, Request $request)

    {
        $userdistrict = Auth::user()->district ;
        $monthlyr = MonthlyReport::orderBy('id','desc')->where('district_id',  $userdistrict)->first();
       
        $district = Bdistrict::all();
        $board = Mboard::all();
        $dab = DB::select("SELECT * from mboards where bdistrict_id = '$userdistrict' ");
    

        return  view('Reports/showreport', compact('monthlyr','district','userdistrict','board','dab'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MonthlyReport  $monthlyReport
     * @return \Illuminate\Http\Response
     */
    public function edit(MonthlyReport $monthlyReport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateMonthlyReportRequest  $request
     * @param  \App\Models\MonthlyReport  $monthlyReport
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMonthlyReportRequest $request, MonthlyReport $monthlyReport)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MonthlyReport  $monthlyReport
     * @return \Illuminate\Http\Response
     */
    public function destroy(MonthlyReport $monthlyReport)
    {
        //
    }
}
