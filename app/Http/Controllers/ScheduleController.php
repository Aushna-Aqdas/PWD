<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Validator,Redirect,Response,File,DB,Auth;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use Illuminate\Http\Request;


class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()

    {
        $user_id = Auth::user()->id;

        $aboard = Auth::user()->board;
        
        $type =  DB::select("SELECT * FROM mso_types");
        $schedules = DB::select("SELECT * FROM schedules where user_id = $user_id");
       
        $board = DB::select("SELECT boardnum FROM docprofiles
WHERE aboard = $aboard  order by boardnum asc");
        return view('AssessmentB.app',compact('schedules','type','user_id','board'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreScheduleRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $user_id = Auth::user()->id;
    $board_id = Auth::user()->board ;

    $type =  DB::select("SELECT * FROM mso_types");
    $schedules = DB::select("SELECT * FROM schedules");

 $date = date_create($request->start_datetime);
   $da = date_format($date,"Y-m-d");
   
    if(count($request->type) > 0){
        foreach($request->type as $pwdpjob=>$v){
            $t = $request->type[$pwdpjob];
            foreach($type as $key => $value){
                if($value->id == $t){
                    $ty = $value->name;
                }
            }

              $check = DB::select("SELECT * FROM schedules where board_id = $board_id and 
            type = '$t' and start_datetime like '$da%'");
      
           if(!empty($check) && is_null($request['id'])){
            return Redirect::back()->withErrors(['msg' => $ty.' Already selected for '.$da]);
           }
       
        }
    }

     if($request['start_datetime'] >= $request['end_datetime']){
            return Redirect::back()->withErrors(['msg' => 'Ending date of board have to be after starting date']);
           }

        
        $data = $request->validate([
            'user_id' => '',
            'board_id'=> '',
            'title' => '',
           'description'=> '',
            'type'=> '',
            'limit'=> '',
            'start_datetime'=> '',
           'end_datetime'=> '',
        
            
        ]);
         if(count($request->type) > 0){
            foreach($request->type as $pwdpjob=>$v){

        $newdata = Schedule::updateOrCreate(['id' => $request->id], [ 

            'user_id'=>$user_id,
            'board_id'=>$board_id,
    
            'title' => $request['title'],
            'description'=> $request['description'],
            'type'=> $request->type[$pwdpjob],
            'limit'=> $request['limit'],
            'start_datetime'=> $request['start_datetime'],
            'end_datetime'=> $request['end_datetime'],


    
        ]);
    }
}
    
        return redirect()->route('schedule.index');
      
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function edit(Schedule $schedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateScheduleRequest  $request
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
        $del = Schedule::where('id',$id)->delete();

        return redirect()->route('schedule.index');

    }
}
