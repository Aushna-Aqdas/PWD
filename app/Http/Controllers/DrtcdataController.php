<?php

namespace App\Http\Controllers;
use App\Models\Drtcdata;
use Illuminate\Http\Request;
use Auth;
use DB;


class DrtcdataController extends Controller
{
    public function index()
    {
        $district = DB::select("SELECT  id,bdistricts.name FROM   bdistricts");
        $drtcdata = Drtcdata::select('id','district_id','current_data', 'old_data')->get();
        return  view('Director.drtcdashboard',compact('district','drtcdata'));
    }

    public function create()
    {
        $user_id        = Auth::user()->id;
        $district_id    = Auth::user()->district;
        $mboards        = DB::select("SELECT  * 
                            FROM   bdistricts  
                            where id = '$district_id'");
        $tolddata       = Drtcdata::where('district_id',$district_id)->get();
        return  view('DD.drtcdata',compact('mboards', 'user_id','district_id','tolddata'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
                    'user_id'        => '',
                    'district_id'   => '',
                    'old_data'      => '',
                    'current_data'  => '',
                    ]);
       
        Drtcdata::insert([
            'user_id'       => $request['user_id'],
            'district_id'   => $request['district_id'],
            'current_data'  => $request['old_data'],
            'old_data'      => $request['current_data'],
        ]);
        return redirect()->route('drtcdata');
    }
}
