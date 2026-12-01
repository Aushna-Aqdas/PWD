<?php

namespace App\Http\Controllers;

use App\Models\Pwdpedu;
use Illuminate\Http\Request;

class PwdpeduController extends Controller
{
    //Blade not found
    public function index()
    {
        $pwdpedus= Pwdpedu::all();
        
        return view('dpregformedu.indexedu', compact('pwdpedus'));
       
    }
  
  
    public function create()
    {
        $pwdpedu = new Pwdpedu();
        
        return view('dpregformedu.createregformedu', compact('pwdpedu'));
    }

    
    public function store(Request $request)

    {

 
        $data= request()->validate
        ([
            
            'uniname'=> 'required',
            'degreename'=> 'required',
            'majorsub'=> 'required',
            'grade'=> 'required',
            'passingyear'=> 'required',
            
            
            
            ]);
           
            Pwdpedu::create($data);
     
        return redirect('/indexedu');
    }
    
    public function show(Pwdpedu $pwdpedu)
    
    {
        
       
        return view('/dpregformedu.showregformedu', compact('pwdpedu'));
    }
   
   

    
    public function edit(Pwdpedu $pwdpedu)
    
    {
        return view('/dpregformedu.editregformedu',compact('pwdpedu'));
    }
    


    
        public function update(Request $request)
        {
            $data=request()->validate([
                    
                'uniname'=> 'required',
                'degreename'=> 'required',
                'majorsub'=> 'required',
                'grade'=> 'required',
                'passingyear'=> 'required',
              
                
                ]);
                $pwdpedus = Pwdpedu::find($request->id);
               
                $pwdpedus->update($data);
              
            return redirect('/indexedu');
        }
    

   



    
}
