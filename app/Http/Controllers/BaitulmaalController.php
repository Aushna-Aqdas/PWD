<?php

namespace App\Http\Controllers;

use App\Models\Baitulmaal;
use App\Models\Bdistrict;
use App\Models\Tehsil;
use Illuminate\Http\Request;
use Auth;

class BaitulmaalController extends Controller
{
    public function index()
    {
        return  view('bm.baitulmaal');
    }
    public function create()
    {
        $user_id        = Auth::user()->id;
        $province_id    = Auth::user()->province;
        $district_id    = Auth::user()->district;
        $district       = Bdistrict::select('id','name')->get();
        return  view('bm.baitulmaal',compact('user_id', 'province_id', 'district_id','district'));
    }
    public function store(Request $request)
    {
        $user_id        = Auth::user()->id;
        $province_id    = Auth::user()->province;
        $district_id    = Auth::user()->district;
        $data           = $request->validate([
                            'user_id' => '',
                            'province_id'=> '',
                            'district_id'=> '',
                            'tehsil_id'=> '',
                            'fromyear' => '',
                            'toyear' => '',
                            'oldfile' => '',
                            ]);
        $data['oldfile']=$request['oldfile'];
        if($request->hasFile('oldfile')) {
               $fileName = $user_id.'_baitulmaaloldfile' . '.xlsx';
               $data['oldfile'] = $fileName;
               $request->file('oldfile')->move(public_path('/baitulmaal/'), $fileName);
        }
        Baitulmaal::insert([
            'user_id' => $user_id,
            'province_id'=>  $province_id,
            'district_id'=> $district_id,
            'tehsil_id'=> $data['tehsil_id'],
            'fromyear'=>$data['fromyear'],
            'toyear'=> $data['toyear'],
            'oldfile'=> $data['oldfile'],
        ]);
        
        return redirect('/bm');

    }
    public function show(Baitulmaal $baitulmaal)
    {
        $baitulmaal = Baitulmaal::select('oldfile','toyear','fromyear','tehsil_id','district_id')->get(); 
        $district   = Bdistrict::select('id','name')->get(); 
        $tehsil     = Tehsil::select('id','tname')->get(); 
        return  view('bm.baitulmaalshowall',compact('baitulmaal','district','tehsil'));
    }
}
