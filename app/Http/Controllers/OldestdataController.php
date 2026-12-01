<?php

namespace App\Http\Controllers;

use App\Models\Oldestdata;
use App\Models\Bdold;
use App\Models\Bdistrict;
use App\Models\Province;
use App\Models\Mboard;
use Illuminate\Http\Request;
use App\Models\Qa;
use App\Models\Vendor;
use App\Models\Olddataflag;

use Illuminate\Support\Facades\Input;
use Auth;
use DB;


class OldestdataController extends Controller
{

    public function index()
    {
        $use = Auth::user()->id;

        $olddata = Oldestdata::where('user_id', $use)->select('id', 'certificate_no', 'district', 'board')->get();
        $bdistrict = Bdistrict::select('id', 'name')->get();
        $board = Mboard::select('id', 'name')->get();
        return  view('qavendor.alloldfiles2008', compact('olddata', 'bdistrict', 'board'));
    }




    public function store(Request $request)
    {


        $use = Auth::user()->id;


        $olddata = DB::select("SELECT * from bdolds where user_id = '$use'");
        $data = $request->validate([
            'certificate_no' => '',
            'certificate_image' => '',

        ]);

        if ($request->hasFile('certifile')) {


            $destinationPath = 'olddate2008/';

            $file = $request->hasFile('certifile');

            $fileName = $request['regnum'] . '(' . $request['regd'] . ')' . $request['regy'] . '-' . $request['regn']  . '.png';

            $request->file('certifile')->move(public_path('/olddata2008'), $fileName);
            $data['certificate-image'] =  $fileName;
        } elseif (request()->image != '') {
            $myimg = $request->image;

            $destinationPath = "olddata2008/";

            $web_capture_part = explode(";base64,", $myimg);
            $image_type_aux = explode("image/", $web_capture_part[0]);
            $image_type = $image_type_aux[1];
            $image_base643 = base64_decode($web_capture_part[1]);
            $myimgName = uniqid() . '.png';

            $image_base64 = base64_decode($web_capture_part[1]);
            $myimgName = $request['regnum'] . '(' . $request['regd'] . ')' . $request['regy'] . '-' . $request['regn'] . '.png';

            $file = $destinationPath . $myimgName;
            file_put_contents($file, $image_base64);
            $data['certificate-image'] = $myimgName;
        }

        foreach ($olddata as $old) {
            $provice = $old->province;
            $district = $old->district;
            $board = $old->board;
        }

        Oldestdata::insert([
            'certificate_no' => $request['regnum'] . '(' . $request['regd'] . ')' . $request['regy'] . '-' . $request['regn'],
            'certificate_image' => $data['certificate-image'],

            'user_id' => $use,
            'province' => $provice,
            'board' => $board,
            'district' => $district,

        ]);
        return redirect('/alldata2008');
    }


    public function show(Oldestdata $oldestdata, $id)
    {


        $olddata = Oldestdata::where('id', $id)->select('certificate_image', 'certificate_no', 'district', 'bdistrict')->get();

        $bdistrict = Bdistrict::select('id', 'name')->get();
        return  view('qavendor.showolddata2008', compact('olddata', 'bdistrict'));
    }


    public function edit($id, Oldestdata $oldestdata)
    {
        
        $olddata = Oldestdata::where('id', $id)->select('certificate_image', 'certificate_no')->get();


        return  view('qavendor.updateolddata2008', compact('olddata'));
    }


    public function update($id, Request $request)
    {
        //
        $data = $request->validate([
            'certificate_no' => '',
            'certificate_image' => '',
            'district' => '',
        ]);

        if ($request->hasFile('certifile')) {

            $destinationPath = 'olddata2008/';

            $file = $request->hasFile('certifile');

            $fileName = $request['regnum'] . '(' . $request['regd'] . ')' . $request['regy'] . '-' . $request['regn']  . '.png';

            $request->file('certifile')->move(public_path('/olddata2008'), $fileName);
            $data['certificate-image'] =  $fileName;
        } elseif (request()->image != '') {
            $myimg = $request->image;

            $destinationPath = "olddata2008/";

            $web_capture_part = explode(";base64,", $myimg);
            $image_type_aux = explode("image/", $web_capture_part[0]);
            $image_type = $image_type_aux[1];
            $image_base643 = base64_decode($web_capture_part[1]);
            $myimgName = uniqid() . '.png';

            $image_base64 = base64_decode($web_capture_part[1]);
            $myimgName = $request['regnum'] . '(' . $request['regd'] . ')' . $request['regy'] . '-' . $request['regn'] . '.png';

            $file = $destinationPath . $myimgName;
            file_put_contents($file, $image_base64);
            $data['certificate-image'] = $myimgName;
        }
        Oldestdata::insert([
            'certificate_no' => $request['regnum'] . '(' . $request['regd'] . ')' . $request['regy'] . '-' . $request['regn'],
            'certificate_image' => $data['certificate-image'],
            'district' => $data['district'],

        ]);
    }

    public function qacreate($id, $board)
    {
        $id = $id;
        $board = $board;
        return view('qavendor.qaform', compact('id', 'board'));
    }
    public function storeq(Request $request)
    {
        $user = Auth::user()->id;

        $data = $request->validate([

            'all_doc_s' => '',
            'pwdinfo_id' => '',
            'board_id' => '',
            'DC' => '',
            'AR' => '',
            'Scan' => '',
            'Index' => '',
            'Pic' => '',
            'CNIC_front' => '',
            'CNIC_back' => '',
            'Bform' => '',
            'Bcertificate' => '',
            'pendingatdept' => '',
            'remarks' => '',
        ]);
        Qa::insert([
            'user_id' => $user,
            'all_doc_s' => $request['all_doc_s'],
            'pwdinfo_id' => $request['pwdinfo_id'],
            'board_id' => $request['board_id'],
            'DC' => $request['DC'],
            'AR' => $request['AR'],
            'Scan' => $request['Scan'],
            'Index' => $request['Index'],
            'Pic' => $request['Pic'],
            'CNIC_front' => $request['CNIC_front'],
            'CNIC_back' => $request['CNIC_back'],
            'Bform' => $request['Bform'],
            'Bcertificate' => $request['Bcertificate'],
            'pendingatdept' => $request['pendingatdept'],
            'remarks' => $request['remarks'],

        ]);
        return redirect()->route('vendordashboard.profile', $request->board_id);
    }
    public function reqacreate($id, $board)
    {
        $id = $id;
        $board = $board;
        return view('qavendor.reqaform', compact('id', 'board'));
    }
    public function restoreq(Request $request)
    {
        $user = Auth::user()->id;

        $data = $request->validate([

            'all_doc_s' => '',
            'pwdinfo_id' => '',
            'board_id' => '',
            'DC' => '',
            'AR' => '',
            'Scan' => '',
            'Index' => '',
            'Pic' => '',
            'CNIC_front' => '',
            'CNIC_back' => '',
            'Bform' => '',
            'Bcertificate' => '',
            'pendingatdept' => '',
            'remarks' => '',
        ]);
        Qa::updateOrCreate(['pwdinfo_id' => $request['pwdinfo_id']], [
            'user_id' => $user,
            'all_doc_s' => $request['all_doc_s'],
            'pwdinfo_id' => $request['pwdinfo_id'],
            'board_id' => $request['board_id'],
            'DC' => $request['DC'],
            'AR' => $request['AR'],
            'Scan' => $request['Scan'],
            'Index' => $request['Index'],
            'Pic' => $request['Pic'],
            'CNIC_front' => $request['CNIC_front'],
            'CNIC_back' => $request['CNIC_back'],
            'Bform' => $request['Bform'],
            'Bcertificate' => $request['Bcertificate'],
            'pendingatdept' => $request['pendingatdept'],
            'remarks' => $request['remarks'],

        ]);
        Vendor::updateOrCreate(['pwdinfo_id' => $request['pwdinfo_id']], [

            'remarks' => '',
        ]);

        $new = Olddataflag::updateOrCreate(['pwdinfo_id'
        => $request['pwdinfo_id']], [

            'pwdinfo_id' => $request['pwdinfo_id'],

            'qa' => DB::raw('qa
        + 1'),

            'qadate' => date('Y-m-d'),

        ]);
        return redirect()->route('vendordashboard.profile', $request->board_id);
    }
}
