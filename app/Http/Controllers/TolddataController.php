<?php

namespace App\Http\Controllers;

use App\Models\Tolddata;
use App\Models\Boardtype;
use App\Models\ThqCertificate;
use Illuminate\Http\Request;

use App\Http\Requests\UpdateTolddataRequest;
use Auth;
use DB;

class TolddataController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $olddata = Olddata::all();
        $bdistrict = Bdistrict::all();
        return  view('totaldata',compact('olddata','bdistrict'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        
        $user_id = Auth::user()->id;
        $province_id = Auth::user()->province;
        $district_id = Auth::user()->district;

        $mboards = DB::select("SELECT  * FROM   mboards  where  bdistrict_id = '$district_id'");
        $tolddata = Tolddata::all()->where('district_id',$district_id);
        return  view('DD.totaldata',compact('mboards', 'user_id', 'province_id', 'district_id','tolddata'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
       'user_id' => '',
        'province_id'=> '',
        'district_id'=> '',
        'month' => '',
        'year' => '',
        'board_tab' => '',
        'registered_certificate' => '',
        ]);
       
        Tolddata::insert([
            'user_id' => $request['user_id'],
            'province_id'=> $request['province_id'],
            'district_id'=> $request['district_id'],
            'month'=> $request['month'],
            'year'=> $request['year'],
            'board_tab'=> $request['board_tab'],
            'registered_certificate'=> $request['registered_certificate'],
           
        ]);
        return redirect()->route('tdata');
   
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tolddata  $tolddata
     * @return \Illuminate\Http\Response
     */
    public function show(Tolddata $tolddata)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tolddata  $tolddata
     * @return \Illuminate\Http\Response
     */
    public function edit(Tolddata $tolddata)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTolddataRequest  $request
     * @param  \App\Models\Tolddata  $tolddata
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTolddataRequest $request, Tolddata $tolddata)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tolddata  $tolddata
     * @return \Illuminate\Http\Response
     */
    public function createCertificate()
    {
        $user_id = Auth::user()->id;
        $province_id = Auth::user()->province;
        $district_id = Auth::user()->district;
        $mboards = DB::select ("SELECT * FROM `mboards` WHERE  `name` like 'THQ%' and bdistrict_id = $district_id"); 
        $tolddata = ThqCertificate::all()->where('district_id',$district_id);
        $thqCertificates = ThqCertificate::all()->where('district_id',$district_id);

        return  view('DD.tabCertificate',compact('mboards', 'user_id', 'province_id', 'district_id','tolddata', 'thqCertificates'));

    }

    public function storeCertificate(Request $request)
    {
        $data = $request->validate([
        'user_id' => '',
        'province_id'=> '',
        'district_id'=> '',
        'board_tab' => '',
        'to_date' => '',
        'form_date' => '',
        'registered_certificate' => '',
    
        ]);
       
        ThqCertificate::insert([
            'user_id' => $request['user_id'],
            'province_id'=> $request['province_id'],
            'district_id'=> $request['district_id'],
            'board_tab'=> $request['board_tab'],
            'to_date'=> $request['to_date'],
            'from_date'=> $request['from_date'],
            'registered_certificate'=> $request['registered_certificate'],
            
        ]);
        return redirect()->route('tabcertificate');
    }
    public function addBoardType()

    {

        $user_id = Auth::user()->id;

        $province_id = Auth::user()->province;

        $district_id = Auth::user()->district;

        $mboards = DB::table('mboards')->where('bdistrict_id', $district_id)->get();

        $types=  DB::table('mso_types')->get();

        $tolddata = Tolddata::all()->where('district_id',$district_id);

        $boardtypes = DB::select("SELECT * from boardtypes left join mboards on boardtypes.board_tab = mboards.id where boardtypes.district_id = $district_id");

        // dd($ii); 

        return  view('DD.addBoardType',compact('mboards', 'user_id', 'province_id', 'district_id','tolddata', 'types','boardtypes'));

    }



    public function BoardTypeSave(Request $request)

    {

        $data = $request->validate([

        'user_id' => '',

        'province_id'=> '',

        'district_id'=> '',

        'board_tab' => '',

        'typeofd' => ''

        ]);

        $ty = array($request->typeofd);

        $types = json_encode($ty);

        Boardtype::insert([

            'user_id' => $request['user_id'],

            'province_id'=> $request['province_id'],

            'district_id'=> $request['district_id'],

            'board_tab'=> $request['board_tab'],

            'typeofd'=> $types,

        ]);

        return redirect()->route('addBoardType');

    }
}
