<?php

namespace App\Http\Controllers;

use Validator, Redirect, Response, File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Entityform;
use App\Models\BDivision;
use App\Models\DirectDeposit;
use App\Models\Bdistrict;
use App\Models\BTehsil;
use Illuminate\Http\Request;

class EntityformController extends Controller
{
    public function loadCities($id)
    {
        $data['bdistricts'] = Bdistrict::where('division_id', $id)
        ->select('id', 'name')
        ->get();

        return response()->json($data);
    }

    public function loadCities1($id)
    {
        $data['btehsils'] = BTehsil::where('bdistricts_id', $id)
        ->select('id', 'name')
        ->get();
        return response()->json($data);
    }

    public function index()
    {
        return  view('Drtc.entityform');
    }

    public function oindex()
    {
        $entityforms = Entityform::select('user_id', 'name', 'poname', 'pquarter', 'amount', 'trans_date', 'id')->get();
        return  view('Drtc.outputentity', compact('entityforms'));
    }

    public function pindex()
    {
        $user1 = Auth::user()->district;
        $bdistricts = Bdistrict::select('id', 'name')->get();
        $entityforms  = DB::select("SELECT id, name, dad, pquarter, amount FROM entityforms where entityforms.confirm is null and entityforms.dad=$user1 ");
        return view('Drtc.pcrdpentityform', compact('entityforms', 'bdistricts'));
    }

    public function cindex()
    {
        $user1 = Auth::user()->district;
        $bdistricts = Bdistrict::select('id', 'name')->get();
        $entityforms  = DB::select("SELECT id, name, dad, pquarter, amount, confirm FROM entityforms where entityforms.confirm = 'Confirmed' and entityforms.dad=$user1");
        return  view('Drtc.confirmentity', compact('entityforms', 'bdistricts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => '',
            'location' => '',
            'poname' => '',
            'polocation' => '',
            'city' => '',
            'dad' => '',
            'btehsil' => '',
            'pquarter' => '',
            'email' => '',
            'phone' => '',
            'trans_no' => '',
            'trans_date' => '',
            'amount' => '',
            'photo' => '',
        ]);

        if ($request->hasFile('photo')) {
            $fileName = time() . '.' . $request->file('photo')->getClientOriginalName();
            $data['photo'] = $fileName;
            $request->file('photo')->move(public_path('uploads/photo'), $fileName);
        }
        Entityform::create([
            'user_id' =>  $request['user_id'],
            'name' =>  $request['name'],
            'location' =>  $request['location'],
            'poname' =>  $request['poname'],
            'polocation' =>  $request['polocation'],
            'city' =>  $request['city'],
            'dad' =>  $request['dad'],
            'btehsil' =>  $request['btehsil'],
            'phone' =>  $request['phone'],
            'email' =>  $request['email'],
            'pquarter' =>  $request['pquarter'],
            'trans_no' =>  $request['trans_no'],
            'trans_date' => $request['trans_date'],
            'amount' => $request['amount'],
            'photo' => $data['photo'],
        ]);

        $id = Entityform::orderBy('id', 'desc')->select('id')->first();

        return redirect()->route('form.output');
    }

    public function show($id)
    {
        $data =  Entityform::select('id', 'name', 'location', 'poname', 'polocation', 'city', 'dad', 'btehsil', 'phone', 'pquarter', 'email', 'trans_no', 'trans_date', 'amount', 'photo')->find($id);
        $bdivisions = BDivision::select('id', 'name')->get();
        $bdistricts = Bdistrict::select('id', 'name')->get();
        $btehsils = BTehsil::select('id', 'name')->get();
        return  view('Drtc.showentity', compact('data', 'bdivisions', 'bdistricts', 'btehsils'));
    }

    public function edit($id)
    {
        $formdata =  Entityform::select('id', 'name', 'location', 'poname', 'polocation', 'city', 'dad', 'btehsil', 'phone', 'pquarter', 'email', 'trans_no', 'trans_date', 'amount', 'photo')->find($id);
        return  view('Drtc.editentityform', compact('formdata'));
    }

    public function update(Request $request, Entityform $entityform, $id)
    {
        $input = $this->validate($request, [
            'name' => '',
            'location' => '',
            'poname' => '',
            'polocation' => '',
            'city' => '',
            'dad' => '',
            'btehsil' => '',
            'pquarter' => '',
            'email' => '',
            'phone' => '',
            'trans_no' => '',
            'trans_date' => '',
            'amount' => '',
            'photo' => '',
        ]);

        $entityform = Entityform::find($id);


        if (request()->hasFile('photo') && request('photo') != '') {
            $imagePath = public_path('entityformfiles/' . $entityform->photo);
            if (File::exists($imagePath)) {
                unlink($imagePath);
            }

            $fileName = time() . '.' . $request->file('photo')->getClientOriginalName();
            $input['photo'] = $fileName;


            $request->file('photo')->move(public_path('uploads/photo'), $fileName);
        }

        $entityform->update($input);
        return redirect('showform/' . $id);
    }

    public function updatepcrdp(Request $request, $id)
    {
        $input = request()->validate([
            'confirm' => 'required',
        ]);

        $entityform = Entityform::find($id);
        $entityform->update($input);
        return redirect('/Applicationconfirm');
    }

    public function directdeposit()
    {
        return view('Drtc.directdeposit');
    }

    public function directdepositstore(Request $request)
    {
        $dd = new DirectDeposit;
        $dd->instrumentORmemo = $request->iom;
        $dd->ammount  = $request->ammount;
        $dd->date = $request->date;
        $dd->save();

        return redirect('/directdpositall');
    }

    public function directdepositedit($id)
    {
        $directdeposit = DB::select("SELECT id, instrumentORmemo, ammount, date from directdeposits where id = $id");
        return view('Drtc.directdepositedit', compact('directdeposit'));
    }

    public function directdepositupdate(Request $request, $id)
    {
        DirectDeposit::updateOrCreate(['id' => $id], [
            "instrumentORmemo" => $request->iom,
            "ammount" =>  $request->ammount,
            "date" => $request->date,
        ]);

        return redirect('/directdpositall');
    }

    public function directdepositall()
    {
        $directdeposit = DirectDeposit::select('id', 'instrumentORmemo', 'ammount', 'date')->get();
        return view('Drtc.directdepositall', compact('directdeposit'));
    }

    public function directdepositviewdetail($id)
    {
        $directdeposit = DB::select("SELECT instrumentORmemo, ammount, date from directdeposits where id = $id");
        return view('Drtc.depositviewdetails', compact('directdeposit'));
    }
}
