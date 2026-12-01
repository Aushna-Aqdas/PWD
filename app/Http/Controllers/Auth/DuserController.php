<?php

namespace App\Http\Controllers;
use Validator,Redirect,Response,File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Pwdpinfo;
use App\Models\Pwdpedu;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Pwdpfile;
use App\Models\Degreename;
use App\Models\Uniname;
use App\Models\Majorsub;
use App\Models\Grade;
use App\Models\User;
use App\Services\BispPmtService;
use Illuminate\Http\Request;

class DuserController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
         $this->middleware('permission:user-registration-list|user-registration-create|user-registration-edit|user-registration-delete', ['only' => ['index','store','show']]);
         $this->middleware('permission:user-registration-create', ['only' => ['create','store']]);
         $this->middleware('permission:user-registration-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:user-registration-delete', ['only' => ['destroy']]);
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pwdpinfos= Pwdpinfo::all();
        $user = Auth::user();
        $users = User::all();
        return view('dpregformviews.index', compact('pwdpinfos'));
        // $orphan=DB::select('SELECT* FROM orphans where  bnumber NOT IN(SELECT orphan_bnumber FROM registrations)');
       
    }
  
    /**
     * Show the form for creating a new resource.
     *s
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pwdpinfos =new Pwdpinfo();
        
        return view('dpregformviews.createregform', compact('pwdpinfos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)

    {
 
        $datapinfo= request()->validate
        ([
            
            'image' =>'file|mimes:jpg,jpeg,bmp,png',
            'cnic' =>'required',
            'firstname'=>'required',
            'lastname'=>'required',
            'relationship'=>'required',
            'father_spouse_name'=>'required',
            'gender'=>'required',
            'agegroup'=>'required',
            'dob'=>'required',
            'qualification'=>'required',
            'maritalstatus'=>'required',
            'depfamily'=>'required',
            'religion'=>'required',
            'typeofd'=>'required',
            'causeofd'=>'required',
            'paddress'=>'required',
            'ppaddress'=>'required',
            'nationality'=>'required',
            'province'=>'required',
            'phone'=>'required',
            'regdate'=>'required',
            
            ]);

            $pwdpinfo =new Pwdpinfo();
            $user = auth()->user();
            $datapinfo['user_id']=$user->id;
         
            if($request->hasFile('image')) {
                $fileName = time() . '.' . $request->file('image')->extension();
                $datapinfo['image'] = $fileName;
                $request->file('image')->move(public_path('/uploads/'), $fileName);
            }
            $pwdpinfo = Pwdpinfo::create($datapinfo);


            $dataedu=request()->validate([
                
                'pwdpedus.*.uniname'=>'',
                'pwdpedus.*.degreename'=>'',
                'pwdpedus.*.majorsub'=>'',
                'pwdpedus.*.grade'=>'',
                'pwdpedus.*.passingyear'=>'',

                ]);

              

                if(count($request->uniname) > 0)

                {
                    
                foreach($request->uniname as $pwdpedu=>$v){

                    $dataedu=array(

                        'pwdpinfos_id'=>$pwdpinfo->id,

                        'uniname'=>$request->uniname[$pwdpedu],

                        'degreename'=>$request->degreename[$pwdpedu],

                        'majorsub'=>$request->majorsub[$pwdpedu],

                        'grade'=>$request->grade[$pwdpedu],

                        'passingyear'=>$request->passingyear[$pwdpedu]

                    );

                
                $d = array();

                array_push($d, $dataedu);

                $dataedu['pwdpinfos_id']=$pwdpinfo->id;

                Pwdpedu::Insert($d);

                } }




            //     $pwdpedus = $pwdpinfo->pwdpedus()->createMany($dataedu['pwdpedus']);
            //     // $pwdpedus->pwdpedus()->createMany($dataedu['pwdpedus']);

                $datajob=request()->validate([
                
                    'pwdpjobs.*.companyname'=>'',
                    'pwdpjobs.*.jobtype'=>'',
                    'pwdpjobs.*.designation'=>'',
                    'pwdpjobs.*.jobfrom'=>'',
                    'pwdpjobs.*.jobto'=>'',
                    
            
                    ]);
    

                    if(count($request->companyname) > 0)

                    {
                        
                    foreach($request->companyname as $pwdpjob=>$v){
    
                        $datajob=array(
    
                            'pwdpinfos_id'=>$pwdpinfo->id,

                            'companyname'=>$request->companyname[$pwdpjob],
    
                            'jobtype'=>$request->jobtype[$pwdpjob],
    
                            'designation'=>$request->designation[$pwdpjob],
    
                            'jobfrom'=>$request->jobfrom[$pwdpjob],
    
                            'jobto'=>$request->jobto[$pwdpjob],
        
                        );
    
                    
                    $d = array();
    
                    array_push($d, $datajob);
    
                    $datajob['pwdpinfos_id']=$pwdpinfo->id;
    
                    Pwdpjob::Insert($d);
    
                    } }


                    // $pwdpjobs=$pwdpinfo->pwdpjobs()->createMany($datajob['pwdpjobs']);

                    $datajob2=request()->validate([
                        
                        'pwdpjob2s.experience'=>'',
                        'pwdpjob2s.achivements'=>'',
                        'pwdpjob2s.suitablejob'=>'',
                        
                        ]);

   $d = array();

                        array_push($d, $dataedu);
        
                        $dataedu['pwdpinfos_id']=$pwdpinfo->id;
        
                        Pwdpedu::Insert($d);
        
                        $pwdpjob2s=$pwdpinfo->pwdpjob2s()->create($datajob2['pwdpjob2s']);


                        $datafiles= request()->validate
                        ([
                            
                            'imagecnicf' => 'file|mimes:jpg,jpeg,bmp,png',
                            'imagecnicb' => 'file|mimes:jpg,jpeg,bmp,png',
                            'degreefile' =>'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
                            'certifile' =>'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
                            'expfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
                            ]);
                
                            
                           

                            if($request->hasFile('imagecnicf')) {
                                $fileName = time() . $request->file('imagecnicf')->getClientOriginalName();
                                $datafiles['imagecnicf'] = $fileName;
                                $request->file('imagecnicf')->move(public_path('/uploadfiles/'), $fileName);
                                
                            }
                            
                            if($request->hasFile('imagecnicb')) {
                                $fileName = time() . $request->file('imagecnicb')->getClientOriginalName();
                                $datafiles['imagecnicb'] = $fileName;
                                $request->file('imagecnicb')->move(public_path('/uploadfiles/'), $fileName);
                                
                            }
                            

                            if($request->hasFile('degreefile')) {
                                $fileName = time() . $request->file('degreefile')->getClientOriginalName();
                                $datafiles['degreefile'] = $fileName;
                                $request->file('degreefile')->move(public_path('/uploadfiles/'), $fileName);
                               
                            }

                            if($request->hasFile('certifile')) {
                                $fileName = time() . $request->file('certifile')->getClientOriginalName();
                                $datafiles['certifile'] = $fileName;
                                $request->file('certifile')->move(public_path('/uploadfiles/'), $fileName);
                               
                            }

                            if($request->hasFile('expfile')) {
                                $fileName = time().$request->file('expfile')->getClientOriginalName();
                                $datafiles['expfile'] = $fileName;
                                $request->file('expfile')->move(public_path('/uploadfiles/'), $fileName);
                                
                            }

                            $pwdpfiles=$pwdpinfo->pwdpfiles()->create($datafiles);

                return redirect('/index/'.$pwdpinfo->id);
   
    }
    
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pwdpinfo  $pwdpinfo
     * @return \Illuminate\Http\Response
     */
  
   
   
    public function show(Pwdpinfo $pwdpinfo, Pwdpedu $pwdpedus, Degreename $degrees, Uniname $uninames,Majorsub $majorsubs,Grade $grades) 
    {
        
        $degrees= Degreename::all();
        $uninames= Uniname::all();
        $majorsubs= Majorsub::all();
        $grades= Grade::all();
        
        $pwdpinfo->load('pwdpedus')->load('pwdpjobs')->load('pwdpjob2s')->load('pwdpfiles');
        
        return view('/dpregformviews.showregform', compact('pwdpinfo','pwdpedus','degrees','uninames','majorsubs','grades'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pwdpinfo  $pwdpinfo
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    
    {
        $grades= Grade::all();
        $majorsubs= Majorsub::all();
        $degreenames=Degreename::all();
        $uninames=Uniname::all();
        
        $pwdpinfo= Pwdpinfo::find($id);
        $pwdpedus = Pwdpedu::where('pwdpinfos_id', '=', $id)->get();
        $pwdpjobs = Pwdpjob::where('pwdpinfos_id', '=', $id)->get();
        $pwdpjob2s = Pwdpjob2::where('pwdpinfos_id', '=', $id)->get();
        $pwdpfiles = Pwdpfile::where('pwdpinfos_id', '=', $id)->get();
 return view('/dpregformviews.editregform',compact('pwdpinfo','pwdpedus', 'pwdpjobs','pwdpjob2s', 'pwdpfiles','grades','majorsubs','degreenames','uninames'));
                }
    //
    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pwdpinfo  $pwdpinfo
     * * @param  \App\Models\Pwdpedu  $pwdpedu
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, Pwdpinfo $pwdpinfo)
    
        public function update(Request $request,$id, Pwdpedu $pwdpedu)
        {
            $data=request()->validate([
                'image'=>'file|mimes:jpg,jpeg,bmp,png',
                'cnic'=>'required',
                'firstname'=>'required',
                'lastname'=>'required',
                'relationship'=>'required',
                'father_spouse_name'=>'required',
                'gender'=>'required',
                'cnic'=>'required',
                'agegroup'=>'required',
                'dob'=>'required',
                'qualification'=>'required',
                'maritalstatus'=>'required',
                'depfamily'=>'required',
                'religion'=>'required',
                'typeofd'=>'required',
                'causeofd'=>'required',
                'paddress'=>'required',
                'ppaddress'=>'required',
                'nationality'=>'required',
                'province'=>'required',
                'phone'=>'required',
                'regdate'=>'required',
                
              
                ]);
              
                    $pwdpinfo = Pwdpinfo::find($id);      
                if($request->hasFile('image')) {
                    $fileName = time() . '.' . $request->file('image')->extension();
                    $data['image'] = $fileName;
                    $request->file('image')->move(public_path('/uploads/'), $fileName);
                }
                $oldCnic = (string) $pwdpinfo->cnic;
                $pwdpinfo->update($data);
                if (isset($data['cnic']) && (string) $data['cnic'] !== $oldCnic) {
                    app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfo, (string) $data['cnic']);
                }
               // idar sa second mai add
                $dataedu=request()->validate([
                    
                    'pwdpedus.*.uniname'=>'',
                    'pwdpedus.*.degreename'=>'',
                    'pwdpedus.*.majorsub'=>'',
                    'pwdpedus.*.grade'=>'',
                    'pwdpedus.*.passingyear'=>'',
    
                    ]);
                    
                    //dd($request->all());
                    // ruk
                    $sub_date = [];
                                        if (count($request->uniname) > 0) {
                        foreach ($request->uniname as $pwdpedu => $v) {
                            $dataedu2[] = [
                                'main_id' =>$request->main_id[$pwdpedu],
                                'uniname' => $request->uniname[$pwdpedu],
                                'degreename' => $request->degreename[$pwdpedu],
                                'majorsub' => $request->majorsub[$pwdpedu],
                                'grade' => $request->grade[$pwdpedu],
                                'passingyear' => $request->passingyear[$pwdpedu],
                            ];
                           
                              
                    //  $d = array();
    
                    // array_push($d, $dataedu2);
                }
                // dd($dataedu2);
             

            }

                    
                            // $pwdpedus = Pwdpedu::where('pwdpinfos_id', $id);
                        //   dd($dataedu);
                            
                        // Pwdpedu::Update($d); y
                    $i =0;
                    //  dd($request->all());
                    $new_array=[];
                    try{
                    foreach($dataedu2 as $check){
                       // dump($check);
                        $new_array=[
                            'uniname' => $check['uniname'],
                                'degreename' => $check['degreename'],
                                'majorsub' => $check['majorsub'],
                                'grade' => $check['grade'],
                                'passingyear' =>$check['passingyear']
                        ];

                       // dump("new array =>",$new_array);
                        $result  = Pwdpedu::where('id',$check['main_id'])->update($new_array);
                        //dump($result);
                    }        
                    // dump($dataedu2);
                }catch(Exception $e){
                   // dd($e);
                }

                $datajob=request()->validate([
                    
                    'pwdpjobs.*.companyname'=>'',
                    'pwdpjobs.*.jobtype'=>'',
                    'pwdpjobs.*.designation'=>'',
                    'pwdpjobs.*.jobfrom'=>'',
                    'pwdpjobs.*.jobto'=>'',
    
                    ]);
                    
                    //dd($request->all());
                    // ruk
                    $sub_date = [];
                                        if (count($request->companyname) > 0) {
                        foreach ($request->companyname as $pwdpjob => $v) {
                            $datajob2[] = [
                                'mainj_id' =>$request->mainj_id[$pwdpjob],
                                'companyname' => $request->companyname[$pwdpjob],
                                'jobtype' => $request->jobtype[$pwdpjob],
                                'designation' => $request->designation[$pwdpjob],
                                'jobfrom' => $request->jobfrom[$pwdpjob],
                                'jobto' => $request->jobto[$pwdpjob],
                            ];
                           
                              
                    //  $d = array();
    
                    // array_push($d, $dataedu2);
                }
                // dd($dataedu2);
                

            }

                    
                            // $pwdpedus = Pwdpedu::where('pwdpinfos_id', $id);
                        //   dd($dataedu);
                            
                        // Pwdpedu::Update($d); y
                    $i =0;
                    //  dd($request->all());
                    $new_array=[];
                    try{
                    foreach($datajob2 as $check){
                       // dump($check);
                        $new_array=[
                            'companyname' => $check['companyname'],
                                'jobtype' => $check['jobtype'],
                                'designation' => $check['designation'],
                                'jobto' => $check['jobto'],
                                'jobfrom' =>$check['jobfrom']
                        ];

                       // dump("new array =>",$new_array);
                        $result  = Pwdpjob::where('id',$check['mainj_id'])->update($new_array);
                       // dump($result);
                    }        
                    // dump($dataedu2);
                }catch(Exception $e){
                    dd($e);
                }

                $datajobs3= request()->validate
                ([
                    
                    'experience' =>'',
                    'achivements' =>'',
                    'suitablejob'=>'',
                ]);
                // dd($datajobs3);

 Pwdpjob2::where('pwdpinfos_id',$id)->update($datajobs3);
 $datafilesu= request()->validate
                        ([
                            
                            'imagecnicf' => 'file|mimes:jpg,jpeg,bmp,png',
                            'imagecnicb' => 'file|mimes:jpg,jpeg,bmp,png',
                            'degreefile' =>'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
                            'certifile' =>'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
                            'expfile' => 'file|mimes:jpg,jpeg,bmp,png,csv,txt,xlx,xls,pdf|max:2048',
                            ]);
                
                            
                           

                            if($request->hasFile('imagecnicf')) {
                                $fileName = time() . $request->file('imagecnicf')->getClientOriginalName();
                                $datafilesu['imagecnicf'] = $fileName;
                                $request->file('imagecnicf')->move(public_path('/uploadfiles/'), $fileName);
                                
                            }
                            
                            if($request->hasFile('imagecnicb')) {
                                $fileName = time() . $request->file('imagecnicb')->getClientOriginalName();
                                $datafilesu['imagecnicb'] = $fileName;
                                $request->file('imagecnicb')->move(public_path('/uploadfiles/'), $fileName);
                                
                            }
                            

                            if($request->hasFile('degreefile')) {
                                $fileName = time() . $request->file('degreefile')->getClientOriginalName();
                                $datafilesu['degreefile'] = $fileName;
                                $request->file('degreefile')->move(public_path('/uploadfiles/'), $fileName);
                               
                            }

                            if($request->hasFile('certifile')) {
                                $fileName = time() . $request->file('certifile')->getClientOriginalName();
                                $datafilesu['certifile'] = $fileName;
                                $request->file('certifile')->move(public_path('/uploadfiles/'), $fileName);
                               
                            }

                            if($request->hasFile('expfile')) {
                                $fileName = time().$request->file('expfile')->getClientOriginalName();
                                $datafilesu['expfile'] = $fileName;
                                $request->file('expfile')->move(public_path('/uploadfiles/'), $fileName);
                                
                            }
                            Pwdpfile::where('pwdpinfos_id',$id)->update($datafilesu);
                       
// $pwdpedus=Pwdpedu::find('pwdpinfos_id',$id);

// $pwdpedus->update($dataedu2);


                //     $pwdpedu = Models\Pwdpedu::find('id',$request->id);
                // //     dd($pwdpedu);
                //     foreach($pwdpinfo->pwdpedus as $pwdpedu){
                //     $updatepwdpedus = [
                //         'uniname'=>$request->input(uniname),
                //         'degreename'=>$request->input(degreename),
                //         'majorsub'=>$request->input(majorsub),
                //         'grade'=>$request->input(grade),
                //         'passingyear'=>$request->input(passingyear)
                //     ];
                  
                // $pwdpedu->update($updatepwdpedus);
                // }

                    // $pwdpedu = Models\Pwdpedu::where('id', $request->id)
                    // ->update(['uniname' => '',
                    // 'degreename' => '',
                    // 'majorsub' => '',
                    // 'grade' => '',
                    // 'passingyear' => '',]);
                
                    // $pwdpedus= Models\Pwdpedu::find($request->id);
                    // // $pwdpedus = new Models\Pwdpedu();
                    // for($i = 0; $i <$count; ++$i) {
                    // foreach($pwdpinfo->pwdpedus as $pwdedu){
                        
                    //     $pwdedu->pwdpinfos_id=$pwdpinfo->id;
                    // $pwdedu->uniname=$request->uniname[$i];
                    // $pwdedu->degreename=$request->degreename[$i];
                    // $pwdedu->majorsub=$request->majorsub[$i];
                    // $pwdedu->grade=$request->grade[$i];
                    // $pwdedu->passingyear=$request->passingyear[$i];
                    // $pwdedu->save();
                    // }}



                //     $count = count($request->input('uniname'));
                //     $uniname        = $request->input('uniname');
                //     $degreename  =   $request->input('degreename');
                //     $majorsub  =   $request->input('majorsub');
                //     $grade  =   $request->input('grade');
                //     $passingyear  =   $request->input('passingyear');
                //     $pwdpinfos_id        = $pwdpedu->id;
                //     $pwdpedu = Models\Pwdpedu::where('id',$request->id);
                 
                //     for($i = 0; $i <$count; ++$i) 
                //     {
                //     $pwdpedu->updateOrCreate([
                    
                //     'uniname' => $uniname[$i],
                //     'degreename' => $degreename[$i],
                //     'majorsub' => $majorsub[$i],
                //     'grade' => $grade[$i],
                //     'passingyear' => $passingyear[$i]
                //     ]);
                //   }


                // $pwdpedu = Models\Pwdpedu::find($request->id);
                // $pwdpedu=$pwdpinfo->pwdpedus()->update($dataedu);





                //      if(count($request->uniname) > 0)

                // {
                    
                    // foreach($request->uniname as $pwdpedu=>$v){
    
                    //     $dataedu=array(
    
                    //         'pwdpinfos_id'=>$pwdpinfo->id,
    
                    //         'uniname'=>$request->uniname[$pwdpedu],
    
                    //         'degreename'=>$request->degreename[$pwdpedu],
    
                    //         'majorsub'=>$request->majorsub[$pwdpedu],
    
                    //         'grade'=>$request->grade[$pwdpedu],
    
                    //         'passingyear'=>$request->passingyear[$pwdpedu]
    
                    //     );
    
                    
                    // $d = array();
    
                    // array_push($d, $dataedu);
    
                    // $dataedu['pwdpinfos_id']=$pwdpinfo->id;
    
                    // Models\Pwdpedu::updateOrCreate($d);
                    // } }
                    // Models\Pwdpedu::where('pwdpinfos_id',$request->id)->update($d);


                    //   $pwdpedu= Models\Pwdpedu::find($request->pwdpinfos_id); 
                    
                    // $pwdpedu=$pwdpinfo->pwdpedus()->update($dataedu['pwdpedus']);

//                     $datajob=request()->validate([
                
//                         'pwdpjobs.*.companyname'=>'',
//                         'pwdpjobs.*.jobtype'=>'',
//                         'pwdpjobs.*.designation'=>'',
//                         'pwdpjobs.*.jobfrom'=>'',
//                         'pwdpjobs.*.jobto'=>'',
                       
                
//                         ]);

//                         if (count($request->companyname) > 0) {
//                             foreach ($request->companyname as $item => $v) {
//                                 $datajob1 = array(
//                                     'companyname' => $request->companyname[$item],
//                                     'jobtype' => $request->jobtype[$item],
//                                     'designation' => $request->designation[$item],
//                                     'jobfrom' => $request->jobfrom[$item],
//                                     'jobto' => $request->jobto[$item],
                                   
//                                 );
//                                 $pwdpjobs = Pwdpjob::where('id', $request->id[$item])->first();
                               
//                                 $pwdpjobs->update($datajob1);
//                             }
//                         }


//                         // $pwdpjobs = Models\Pwdpjob::find($request->pwdpinfos_id);
//                         // $pwdpjobs=$pwdpinfo->pwdpjobs()->update($datajob);

// $datajob2=request()->validate([
                        
//     'pwdpjob2s.experience'=>'',
//     'pwdpjob2s.achivements'=>'',
//     'pwdpjob2s.suitablejob'=>'',
    
//     ]);
    
//             $datajobs2 = array(
//                 'experience' => $request->experience,
//                 'achivements' => $request->achivements,
//                 'suitablejob' => $request->suitablejob,
                
//             );
//             $pwdpjob2s = Pwdpjob2::where('id', $request->id[$item])->first();
           
//             $pwdpjob2s->update($datajobs2);
        
    // $pwdpjob2s = Models\Pwdpjob2::find($request->pwdpinfos_id);
    // $pwdpjob2s = $pwdpinfo->pwdpjob2s()->update($datajob2['pwdpjob2s']);
            // $client->update($this->validatedData());
            return redirect('/index/'.$pwdpinfo->id);
        }
    
        
    /**     
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pwdpinfo  $pwdpinfo
     * @return \Illuminate\Http\Response
     */

    public function educationindex(Pwdpinfo $pwdpinfo)
    {
      $degreenames=Degreename::all();
        $data['degreenames'] = Degreename::get(["name","id"]);
        return view('dpregformviews.createregform',$data,  compact('pwdpinfo'));
    }
    public function getuniname(Request $request)
    {
        $data['uninames'] = Uniname::where("degreename_id",$request->degreename_id)
                    ->get(["name","id"]);
        return response()->json($data);
    }
    public function getmajorsub(Request $request)
    {
        $data['majorsubs'] = Majorsub::where("uniname_id",$request->uniname_id)
                    ->get(["name","id"]);
        return response()->json($data);

      }
      public function getgrade(Request $request)
    {
        $data['majorsubs'] = Grade::where("uniname_id",$request->uniname_id)
                    ->get(["name","id"]);
        return response()->json($data);

      }

    public function destroy($id)
    {
        $pwdpinfos = Pwdpinfo::find($id);
        
        unlink(public_path('uploads').'/'.$pwdpinfos->image);
        
        $pwdpinfos->delete();
        
        return redirect('/index');
    }
   

    public function pwdpedus($id)
    {
        $pwdpedus = Pwdpedu::where('pwdpinfos_id', '=', $id)->get();
        return view('/index/'. $pwdpinfo->id, compact('pwdpedus'));
    }

    
}
