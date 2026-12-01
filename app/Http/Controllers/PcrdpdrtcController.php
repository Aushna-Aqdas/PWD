<?php

namespace App\Http\Controllers;
use App\Models\formdrtc;
use App\Models\Utilization;
use App\Models\DDutilization;
use App\Models\Bdistrict;
use App\Models\RemBalance;
use Illuminate\Http\Request;

use DB;
class PcrdpdrtcController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(formdrtc $formdrtcs, Bdistrict $districts)
    {
        $year = now()->format('Y');
        // $orphansm= DB::select('SELECT Count(DISTINCT orphans.d_admission) as totalm FROM orphans WHERE orphans.Gender="male"');
        // $orphansf= DB::select('SELECT Count(DISTINCT orphans.d_admission) as totalf  FROM orphans WHERE orphans.Gender="female"');

        // $female= DB::select('SELECT Count( orphans.Gender) as totalf FROM orphans
        //  WHERE Gender= "Female"');
        //  $male= DB::select('SELECT Count( orphans.Gender) as totalm FROM orphans
        //  WHERE Gender= "Male"');
        //   $provinces = DB::select("SELECT bdistricts.id as ID, bdistricts.name as districtsname, Count(formdrtcs.id) as Resident, count(DISTINCT case when formdrtcs.appdate > '2022-06-01' then formdrtcs.id end) as visi,count(DISTINCT case when formdrtcs.appdate < '2022-06-01' then formdrtcs.id end) as visia
        //   FROM formdrtcs right JOIN bdistricts ON bdistricts.id = formdrtcs.district 
        // --   Left JOin visitors on visitors.orphan_bnumber = orphans.bnumber
        //   Group By bdistricts.id ORDER By bdistricts.id");
        $provinces = DB::select("SELECT formdrtcs.*,bdistricts.id as ID from formdrtcs left join bdistricts on bdistricts.id = formdrtcs.district where formdrtcs.status1 = 'Recommended' and formdrtcs.created_at LIKE '$year%'");
          $dist = DB::select("SELECT * from bdistricts");
        //   dd($provinces);
          $userData = DB::select("SELECT formdrtcs.district,(case when docforms.typeofd in ('6') then formdrtcs.remarkd end) as sphyn,(case when docforms.typeofd in ('1','2') then formdrtcs.remarkd end) as shear,(case when docforms.typeofd in ('3','4') then formdrtcs.remarkd end) as sintl,(case when docforms.typeofd in ('7') then formdrtcs.remarkd end) as sphyd,(case when docforms.typeofd in ('9') then formdrtcs.remarkd end) as svis from formdrtcs left join docforms on docforms.pwdpinfos_id = formdrtcs.pwdpinfos_id where formdrtcs.status1 = 'Recommended' and formdrtcs.created_at LIKE '$year%' and formdrtcs.appdate > '2022-12-31'");
      
        //   dd($userData); 
        
        return view('Drtc.pcrdpdashboard',['qprovinces'=>$provinces,'userData'=>$userData,'dist'=>$dist ,'year'=>$year]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ddeposit = DB::select("select sum(ammount) as ammount from directdeposits")[0]->ammount;
        $entform = DB::select("select sum(amount) as amount from entityforms where confirm = 'confirmed'")[0]->amount;
        $utilized = DB::select("select sum(amount) as uamount from utilizations")[0]->uamount;
        $dist = auth()->user()->district;
        $current_balance = RemBalance::where('district',$dist)->first();
    
        return view('Drtc.fundsallocation',compact('current_balance'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
            
        $data = request()->validate([
            'District' => 'required',
            'Division' => 'required',
            'amount' => 'required',
            'date' => 'required',
        ]);
        
        $dist = $data['District'];
        $current_balance = DB::select("SELECT * from rem_balances where district= 
        $dist ");

        $total_amount = $current_balance[0]->currentbalance + $data['amount'];
        RemBalance::find($current_balance[0]->id)->update([
            'currentbalance' => $total_amount,
        ]); 
        Utilization::create($data);
        return redirect('/fundlist');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $utili = DB::select("SELECT * from utilizations where id = $id");
        $ddeposit = DB::select("select sum(ammount) as ammount from directdeposits")[0]->ammount;
        $entform = DB::select("select sum(amount) as amount from entityforms where confirm = 'confirmed'")[0]->amount;
        $utilized = DB::select("select sum(amount) as uamount from utilizations")[0]->uamount;
        return view('Drtc.fundedit',compact('entform','ddeposit','utilized','utili'));
    }
    public function edit1($id)
    {
        $dist = auth()->user()->district;
        $data = DB::select("select * from d_dutilizations where district = $dist");
        if($data == []){
            $data1 = null;
        }
        else{
            $data1 = $data[0]->balance;
            
        }
        $data = DB::select("select * from d_dutilizations where id = $id");
        $current_balance = RemBalance::where('district',$dist)->first();   
        
        return view('Drtc.fundutiliedit',compact('data1','current_balance','data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        $data = request()->validate([
            'District' => 'required',
            'Division' => 'required',
            'amount' => 'required',
            'date' => 'required',
        ]);
        $dist = $data['District'];
        $current_balance = DB::select("SELECT * from rem_balances where district= 
        $dist ");
        if($data['amount'] > $request->fund){
            $fund = $data['amount'] - $request->fund;
            $total_amount = $current_balance[0]->currentbalance + $fund;
          
        }
        else if($data['amount'] < $request->fund){
            $fund =  $request->fund - $data['amount'];
            $total_amount = $current_balance[0]->currentbalance - $fund;
            
        }
        else{
            $fund = 0;
            $total_amount = $current_balance[0]->currentbalance + $fund;
        }

        

       
        RemBalance::find($current_balance[0]->id)->update([
            'currentbalance' => $total_amount,
        ]); 
        Utilization::updateORCreate(['id' => $id],[
            'District' => $data['District'],
            'Division' => $data['Division'],
            'amount' => $data['amount'],
            'date' => $data['date'],
        ]);
        return redirect('/fundlist');
    }
    public function funddetail($id){
        $utili = DB::select("SELECT * from utilizations where id = $id");
        return view('Drtc.funddetail',compact('utili'));
    }
    public function funddetail1($id)
    {
        $dist = auth()->user()->district;
        $year = now()->format('Y');
        $fund = DB::select("select sum(amount) as amount from utilizations where District = $dist ")[0]->amount;
        
        $amount = DB::select("select sum(profit) as utamount from d_dutilizations where district = $dist ")[0]->utamount;
        
        $data = DB::select("select * from d_dutilizations where district = $dist");
        if($data == []){
            $data1 = null;
           
        }
        else{
            $data1 = $data[0]->balance;
            
        }
        $data = DB::select("select * from d_dutilizations where id = $id");
    
        $utilized = DB::select("select sum(remarkd) as damount from formdrtcs where district = $dist and status1 = 'Recommended'")[0]->damount;
        // dd($utilized);
        // dd($data1,$amount,$utilized,$fund);    
        
        return view('Drtc.fundutilidetail',compact('data1','fund','amount','utilized','amount','data'));
    }
    public function create1(){
        $dist = auth()->user()->district;
        $year = now()->format('Y');
        $fund = DB::select("select sum(amount) as amount from utilizations where District = $dist")[0]->amount;
        
        $amount = DB::select("select sum(profit) as utamount from d_dutilizations where district = $dist ")[0]->utamount;
        
        $data = DB::select("select * from d_dutilizations where district = $dist");
        if($data == []){
            $data1 = null;
            $data2 = null;
        }
        else{
            $data1 = $data[0]->balance;
            
        }
    
        $utilized = DB::select("select sum(remarkd) as damount from formdrtcs where district = '$dist' and appdate > '2022-12-31' and status1 =  'Recommended' and remarkd is not null")[0]->damount;
        // dd($data1,$utilized,$amount,$fund);
        $dist = auth()->user()->district;
        $current_balance = RemBalance::where('district',$dist)->first();

        return view('Drtc.fundsutilization',compact('data1','current_balance'));
    }


    public function store1(Request $request){
        $data = request()->validate([
            
            'profit' => 'required',
            'date' => 'required',
            'balance' => '',
            
        ]);
        $dist = auth()->user()->district;
        $data['user_id'] = auth()->user()->id;
        $data['district']  = $dist;
        $data['division'] = auth()->user()->division;
        $current_balance = DB::select("SELECT * from rem_balances where district= 
        $dist ");

        $total_amount = $current_balance[0]->currentbalance + $data['profit'] +$data['balance'];

        if($data['date'] < '2024-04-01'){

        }
        else{
            RemBalance::find($current_balance[0]->id)->update([
                'currentbalance' => $total_amount,
            ]);
        }
        
     
        DDutilization::create($data);
        
        return redirect('/fundutililist');
    }

    public function fundlist(){
        $utilized = DB::select("SELECT * from utilizations");
       
        return view('Drtc.fundlist',compact('utilized'));
    }
    public function fundlist1(){
        $dist = auth()->user()->district;
        $id = auth()->user()->id;
        // dd($id);
        $utilized = DB::select("SELECT * from d_dutilizations where district = $dist and user_id = $id");
        
        return view('Drtc.fundutililist',compact('utilized'));
    }
    public function report(){
        $year= now()->format('Y');
        $division = DB::select("select * from divisions");
        $district = DB::select("select * from bdistricts ");
        $funds = DB::select("SELECT * from utilizations where created_at LIKE '$year%'");
        $profit = DB::select("SELECT * from d_dutilizations where created_at LIKE '$year%'");
        $balance = DB::select("SELECT * from d_dutilizations where created_at LIKE '$year%'");

        
        $physicaln = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('6') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $hearing = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('1','2') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $intlectual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('3','4') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $physicald = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('7') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        $visual = DB::select("SELECT * from formdrtcs left join docforms on docforms.pwdpinfos_id =  formdrtcs.pwdpinfos_id where docforms.typeofd in ('9') and formdrtcs.status1 = 'Recommended' and formdrtcs.remarkd is  not null and formdrtcs.created_at LIKE '$year%'" );
        //  dd($visual,$physicald,$physicaln,$hearing,$intlectual);
        return view('Drtc.report',compact('division','district','hearing','physicald','physicaln','visual','intlectual','funds','profit','balance'));
    }
    public function update1(Request $request, $id)
    {
        $data = request()->validate([
            
            'profit' => 'required',
            'balance' => '',
            'date' => 'required',
            
        ]);
        
        // dd($data);
        DDutilization::updateORCreate(['id' => $id],[
            'profit' => $data['profit'],
            'balance' => $data['balance'],
            'date' => $data['date'],
        ]);

        $dist = auth()->user()->district;
        $current_balance = DB::select("SELECT * from rem_balances where district= 
        $dist ");

        $total_amount = $request->current_balance;
        if($data['date'] < '2024-04-01'){

        }
        else{
            RemBalance::find($current_balance[0]->id)->update([
                'currentbalance' => $total_amount,
            ]);
        }
       
        
        
        return redirect('/fundutililist');
    }
    public function filterreport(Request $req){
        if($req->year == 'null'){
            return redirect()->back()->with('message','No Year Selected');
        }
        $year = $req->year;
        $provinces = DB::select("SELECT formdrtcs.*,bdistricts.id as ID from formdrtcs left join bdistricts on bdistricts.id = formdrtcs.district where formdrtcs.status1 = 'Recommended' and formdrtcs.created_at LIKE '$year%'");
        $dist = DB::select("SELECT * from bdistricts");
      //   dd($provinces);
        $userData = DB::select("SELECT formdrtcs.district,(case when docforms.typeofd in ('6') then formdrtcs.remarkd end) as sphyn,(case when docforms.typeofd in ('1','2') then formdrtcs.remarkd end) as shear,(case when docforms.typeofd in ('3','4') then formdrtcs.remarkd end) as sintl,(case when docforms.typeofd in ('7') then formdrtcs.remarkd end) as sphyd,(case when docforms.typeofd in ('9') then formdrtcs.remarkd end) as svis from formdrtcs left join docforms on docforms.pwdpinfos_id = formdrtcs.pwdpinfos_id where formdrtcs.status1 = 'Recommended' and formdrtcs.created_at LIKE '$year%' and formdrtcs.appdate > '2022-12-31'");
    
        // dd($year);
      
      return view('Drtc.pcrdpdashboard',['qprovinces'=>$provinces,'userData'=>$userData,'dist'=>$dist,'year' =>$year]);
    }

}
