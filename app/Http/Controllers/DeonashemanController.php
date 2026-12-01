<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pwdpinfo;
use App\Models\Nasheman;
use App\Models\Type;
use App\Models\Bdistrict;
use App\Models\Nashemancenter;
use App\Models\NashemanCourse;
use App\Models\Degreename;
use App\Models\User;
use App\Models\NashemanEvent;
use DB;
use PDF;

class DeonashemanController extends Controller
{
 public function index()
{
    return view('Nasheman.allcreate', [
        'pwdpinfos' => session('pwdpinfos'),
        'nashemans' => session('nashemans')
    ]);
}
public function checkCnic(Request $request)
{
    if ($request->isMethod('get')) {
        return redirect()->route('nasheman.index');
    }

    // Your POST logic
    $cnic = $request->cnic;
    $pwdpinfos = Pwdpinfo::where('cnic', $cnic)->first();

    if (!$pwdpinfos) {
        return redirect()->back()->with('error', 'CNIC not found.');
    }

    $nashemans = Nasheman::where('pwdpinfo_id', $pwdpinfos->id)->get();
        $fittowork = DB::table('assessmentreports')
        ->where('pwdpinfos_id', $pwdpinfos->id)
        ->where('fittowork', 'yes')
        ->exists();
       $residence = DB::table('pwdpinfos')
    ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
    ->where('assessmentreports.fittowork', 'yes')
    ->where('pwdpinfos.gender', 'male')
    ->where('pwdpinfos.cnic', $cnic)
    ->where('pwdpinfos.district', '!=', '1')
    ->exists() ? 1 : 0;

    return view('Nasheman.allcreate', [
    'pwdpinfos' => $pwdpinfos,
    'nashemans' => $nashemans,
    'residence' => $residence ?? 0,
    'fittowork'  => $fittowork
]);
}
    public function create(Request $request)
    {
        $user = auth()->user()->id;

        $pwdpinfos = Pwdpinfo::select('pwdpinfos.*', 'pwdpinfos.maritalstatus', 'docforms.typeofd')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user)->first();

        $residence = DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('pwdpinfos.gender', '=', 'male')
            ->where('pwdpinfos.user_id', '=', $user)
            ->where('pwdpinfos.district', '!=', '1')
            ->count();

        return view('Nasheman.create', compact('pwdpinfos', 'residence'));
    }
    public function store(Request $request)
    {
        $ce = $request->get('center');
        $district = DB::select("SELECT bdistrict_id from nashemancenters where id = '$ce'  ")[0]->bdistrict_id;


        $request->validate([
            'pcrdp' => 'required',
            'adistrict' => '',
            'center' => 'required',
            'qualification' => 'required',
            'courses' => 'required',
            'duration' => 'required',
            'registrationdate' => 'required',
            'residence  ' => '',
        ]);
        $nasheman = new Nasheman([
            'pwdpinfo_id' => $request->get('pcrdp'),
            'district_id' => $district,
            'center_id' => $request->get('center'),
            'qualification_id' => $request->get('qualification'),
            'course_id' => $request->get('courses'),
            'duration' => $request->get('duration'),
            'registrationdate' => $request->get('registrationdate'),
            'residence' => $request->get('residence'),
        ]);
        $nasheman->save();
        return redirect('/nasheman/list')->with('success', 'Nasheman form data submitted.');
    }
public function list(Request $request)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $pwdpinfo = Pwdpinfo::where('user_id', auth()->id())->first();

    if (!$pwdpinfo) {
        return back()->with('error', 'No PWD info found.');
    }

    $nashemans = Nasheman::where('pwdpinfo_id', $pwdpinfo->id)->get();

    return view("Nasheman.list", compact('nashemans'));
}
        // $pwdpinfos = Pwdpinfo::where('user_id', '=', $user)->select('id')->first();
        // $nashemans = Nasheman::where('pwdpinfo_id', '=', $pwdpinfos->id)->get();

    //     return view("Nasheman.list", compact('nashemans'));
    // }
    public function edit($id, Request $request)
    {
        $user = auth()->user()->id;

        $residence = DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('pwdpinfos.gender', '=', 'male')
            ->where('pwdpinfos.user_id', '=', $user)
            ->where('pwdpinfos.district', '!=', '1')
            ->count();

        $pwdpinfos = Pwdpinfo::select('pwdpinfos.*', 'pwdpinfos.maritalstatus', 'docforms.typeofd')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user)->first();

        $nashemans = Nasheman::where('id', $id)->first();

        return  view('Nasheman.edit', compact('nashemans', 'pwdpinfos', 'residence', 'id'));
    }
    public function update(Request $request, $id)
    {
        $nasheman = Nasheman::find($id);
        $nasheman->update([
            'pwdpinfo_id' => $request->get('pcrdp'),
            'district_id' => $request->get('adistrict'),
            'center_id' => $request->get('center'),
            'qualification_id' => $request->get('qualification'),
            'course_id' => $request->get('courses'),
            'duration' => $request->get('duration'),
            'residence' => $request->get('residence'),
        ]);
        return redirect('/nasheman/list');
    }
    public function getbdistrictcenter(Request $request)
    {
        $data['centers'] = Nashemancenter::where("bdistrict_id", $request->bdistrict_id)->get(["name", "id"]);
        return response()->json($data);
    }
}