<?php

namespace App\Http\Controllers;

use App\Models\MonthlyReport;
use App\Models\Bdistrict;
use Illuminate\Http\Request;
use DB;
use Auth;

class MonthlyReportController extends Controller
{

    public function index()
    {
        $district = bdistrict::get();
        return  view('mform', compact('district'));
    }

    public function directorindex(Request $request)
    {
        $district = bdistrict::where('district', '=', $request->bdistrict)->get();
        $data = DB::select("SELECT district_id, dab, DFC, Applying_Job, Vacancies, Regular_Employment, Visited_DMC, Placed_job, Database 
        FROM monthly_reports where dab = '$request->aboard' and date = '$request->date' and district_id = '$request->adistrict'");
        $dab = DB::select("SELECT mboards.id, mboards.name from mboards ");

        return  view('Director/districtmonthlyReport', compact('district', 'dab', 'data'));
    }

    public function directorcreate(Request $request)
    {
        return  view('Director/districtforreport');
    }

    public function create()
    {
        $user = Auth::user()->id;
        $district = Auth::user()->district;
        $boards = Auth::user()->board;
        $district_name = DB::select("SELECT name as na from bdistricts where id = '$district' ");
        $dab = DB::select("SELECT id from mboards where id = $boards ")[0]->id;

        return  view('Reports/monthlyReportForm', compact('district', 'user', 'district_name', 'dab'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => '',
            'district_id' => '',
            'date' => '',
            'dab' => '',
            'Complaints_Filed' => '',
            'Complaints_Received' => '',
            'Pending_Complaints' => '',
            'Referred_PCRDP' => '',
            'momfile' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:10000',
            'Establishment_Visited' => '',
            'Applying_Job_Private' => '',
            'Placed_Private' => '',
            'Employed_Sector' => '',
            'Meetings' => '',
            'Funds' => '',
            'Disability_Certificate' => '',
            'DFC' => '',
            'Applying_Job' => '',
            'Vacancies' => '',
            'Regular_Employment' => '',
            'Visited_DMC' => '',
            'Placed_job' => '',
            'Database' => '',
        ]);

        $fileName = time() . '.' . $request->file('momfile')->extension();
        $data['momfile'] = $fileName;
        $request->file('momfile')->move(public_path('/images/monthlyreports/'), $fileName);

        MonthlyReport::insert([
            'user_id' => auth()->user()->id,
            'district_id' => auth()->user()->district,
            'date' =>  $request['date'],
            'dab' =>  $request['dab'],
            'Complaints_Received' =>  $request['Complaints_Received'],
            'Complaints_Filed' =>  $request['Complaints_Filed'],
            'Complaints_Received' =>  $request['Complaints_Received'],
            'Pending_Complaints' =>  $request['Pending_Complaints'],
            'Referred_PCRDP' =>  $request['Referred_PCRDP'],
            'momfile' =>  $fileName,
            'Establishment_Visited' =>  $request['Establishment_Visited'],
            'Applying_Job_Private' =>  $request['Applying_Job_Private'],
            'Placed_Private' =>  $request['Placed_Private'],
            'Employed_Sector' => $request['Employed_Sector'],
            'Meetings' => $request['Meetings'],
            'Funds' => $request['Funds'],
            'Disability_Certificate' => $request['Disability_Certificate'],
            'DFC' => $request['DFC'],
            'Applying_Job' => $request['Applying_Job'],
            'Vacancies' => $request['Vacancies'],
            'Regular_Employment' => $request['Regular_Employment'],
            'Visited_DMC' => $request['Visited_DMC'],
            'Placed_job' => $request['Placed_job'],
            'Database' => $request['Database'],
        ]);

        return redirect()->route('formsave.show');
    }


    public function show(Request $request)
    {
        $userdistrict = Auth::user()->district;
        $monthlyr = MonthlyReport::orderBy('id', 'desc')->where('district_id', $userdistrict)->first();
        $district = Bdistrict::select('id','name')->get();
        $dab = DB::select("SELECT * from mboards where bdistrict_id = '$userdistrict' ");

        return  view('Reports/showreport', compact('monthlyr', 'district', 'userdistrict', 'dab'));
    }

    public function search(Request $request)
    {
        $userdistrict = Auth::user()->district;
        if ($request->date != NULL) {
            $monthlyr = MonthlyReport::where('user_id',  auth()->user()->id)->where('date', '=', $request->date)->paginate(5)->appends(request()->query());
        } else {
            $monthlyr = MonthlyReport::where('user_id',  auth()->user()->id)->paginate(5)->appends(request()->query());
        }

        $monthlyr = MonthlyReport::where('user_id',  auth()->user()->id)->where('date', '=', $request->date)->paginate(5)->appends(request()->query());
        $district = Bdistrict::select('id','name')->get();
        $dab = DB::select("SELECT * from mboards where bdistrict_id = '$userdistrict'");

        return  view('Reports/searchreports', compact('monthlyr', 'district', 'userdistrict', 'dab'))->with('i', ($request->input('page', 1) - 1) * 5);
    }
}
