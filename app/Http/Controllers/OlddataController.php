<?php

namespace App\Http\Controllers;

use App\Models\Olddata;
use App\Models\Bdold;
use App\Models\Bdistrict;
use App\Models\Province;
use App\Models\Mboard;
use App\Models\User;
use App\Models\Pwdpinfo;
use App\Models\THQ;
use App\Models\Assessmentreport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Auth;
use DB;


class OlddataController extends Controller
{

    public function index()
    {
        $use = Auth::user()->id;
        $olddata = Olddata::where('user_id', $use)->select('certificate_no', 'district', 'board', 'id')->get();
        $bdistrict = Bdistrict::select('id', 'name')->get();
        $board = Mboard::select('id', 'name')->get();
        return  view('qavendor.alloldfiles', compact('olddata', 'bdistrict', 'board'));
    }
    public function cniccheck(Request $request)
    {
        $data['cnicp'] = Pwdpinfo::where("cnic", $request->cnic)
            ->get(["cnic"]);
        $data['cnicu'] = User::where("cnic", $request->cnic)
            ->get(["cnic"]);
        $data['cnico'] = Olddata::where("cnic", $request->cnic)
            ->get(["cnic"]);
        $data['cnict'] = THQ::where("cnic", $request->cnic)
            ->get(["cnic"]);
       

        return response()->json($data);
    }
    public function pcrdpcheck(Request $request)
    {


        $num =  'PCRDP/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        $data['pcrdp'] = Assessmentreport::where("regnum", $num)
            ->get(["id"]);

      

        return response()->json($data);
    }
    public function indexinfo()
    {
        $use = Auth::user()->id;

        $olddata = DB::select("SELECT bdolds.province, bdolds.district, bdolds.board, bdolds.id
                                from bdolds
                                where user_id = '$use'");

        $bdistrict = Bdistrict::select('id', 'name')->get();
        $province = Province::select('id', 'name')->get();
        $board = Mboard::select('id', 'name')->get();
        return  view('qavendor.bd', compact('olddata', 'bdistrict', 'board', 'province'));
    }
    public function store1(Request $request, $id)

    {

       

        $use = Auth::user()->id;

        $oldimage = $request->oldimage;



        $image_path = public_path('olddata/' . $oldimage);



        if (file_exists($image_path)) {

            unlink($image_path); // so you never get here

        }

        $olddata = DB::select("SELECT * from bdolds where user_id = '$use'");





        $data = $request->validate([

            'certificate_no' => '',

            'certificate_image' => '',



        ]);



        if ($request->hasFile('certifile')) {







            $file = time() . $request->file('certifile')->getClientOriginalName();

            $extension = pathinfo($file, PATHINFO_EXTENSION);

            





            $destinationPath = 'olddate/';



            $file = $request->hasFile('certifile');



            $fileName = 'PCRDP-' . $request['regdt'] . '-' . $request['regd'] . '-' . $request['regb'] . '-PB-' . $request->regn . '.' . $extension;



            $request->file('certifile')->move(public_path('/olddata'), $fileName);

            $data['certificate_image'] =  $fileName;
        } elseif (request()->image != '') {

            $myimg = $request->image;



            $destinationPath = "olddata/";



            $web_capture_part = explode(";base64,", $myimg);

            $image_type_aux = explode("image/", $web_capture_part[0]);

            $image_type = $image_type_aux[1];

            $image_base643 = base64_decode($web_capture_part[1]);

            $myimgName = uniqid() . '.png';



            $image_base64 = base64_decode($web_capture_part[1]);

            $myimgName = $request['regnum'] . '-' . $request['regdt'] . '-' . $request['regd'] . '-' . $request['regb'] . '-PB-' . $request['regn'] . '.png';



            $file = $destinationPath . $myimgName;

            file_put_contents($file, $image_base64);

            $data['certificate_image'] = $myimgName;
        }



        foreach ($olddata as $old) {

            $provice = $old->province;

            $district = $old->district;

            $board = $old->board;
        }



        Olddata::updateOrCreate(['id' => $id], [

            'certificate_no' => $request['regnum'] . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],

            'certificate_image' => $data['certificate_image'],

            'user_id' => $use,

            'province' => $provice,

            'board' => $board,

            'district' => $district,



        ]);

        return view('qavendor.filesentrydashboard');
    }


    public function storebd(Request $request)
    {
        //

        $use = Auth::user()->id;

        $data = $request->validate([
            'province' => '',
            'district' => '',
            'board' => '',
        ]);


        Bdold::insert([
            'province' => $data['province'],
            'board' => $data['board'],
            'district' => $data['district'],
            'user_id' => $use,

        ]);
        return redirect('/binfo');
    }
    public function store(Request $request)
    {
        //
        $use = Auth::user()->id;


        $olddata = DB::select("SELECT * from bdolds where user_id = '$use'");


        $data = $request->validate([
            'certificate_no' => '',
            'certificate_image' => '',
            'cnic' => '',
            'phone' => '',

        ]);

        if ($request->hasFile('certifile')) {



            $file = time() . $request->file('certifile')->getClientOriginalName();
            $extension = pathinfo($file, PATHINFO_EXTENSION);

            $destinationPath = 'olddate/';

            $file = $request->hasFile('certifile');

            $fileName = 'PCRDP-' . $request['regdt'] . '-' . $request['regd'] . '-' . $request['regb'] . '-PB-' . $request->regn . '.' . $extension;

            $request->file('certifile')->move(public_path('/olddata'), $fileName);
            $data['certificate_image'] =  $fileName;
        } elseif (request()->image != '') {
            $myimg = $request->image;

            $destinationPath = "olddata/";

            $web_capture_part = explode(";base64,", $myimg);
            $image_type_aux = explode("image/", $web_capture_part[0]);
            $image_type = $image_type_aux[1];
            $image_base643 = base64_decode($web_capture_part[1]);
            $myimgName = uniqid() . '.png';

            $image_base64 = base64_decode($web_capture_part[1]);
            $myimgName = $request['regnum'] . '-' . $request['regdt'] . '-' . $request['regd'] . '-' . $request['regb'] . '-PB-' . $request['regn'] . '.png';

            $file = $destinationPath . $myimgName;
            file_put_contents($file, $image_base64);
            $data['certificate_image'] = $myimgName;
        }

        foreach ($olddata as $old) {
            $provice = $old->province;
            $district = $old->district;
            $board = $old->board;
        }

        Olddata::insert([
            'certificate_no' => $request['regnum'] . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
            'certificate_image' => $data['certificate_image'],
            'user_id' => $use,
            'province' => $provice,
            'board' => $board,
            'district' => $district,
            'cnic' => $request->cnic,
            'phone' => $request->phone,

        ]);
        return view('qavendor.filesentrydashboard');
    }


    public function show(Olddata $olddata, $id)
    {
        $olddata = Olddata::where('id', $id)->select('bdistrict', 'district', 'certificate_no', 'certificate_image')->get();

        $bdistrict = Bdistrict::select('id', 'name')->get();
        return  view('qavendor.showolddata', compact('olddata', 'bdistrict'));
    }



    public function edit($id, Olddata $olddata)
    {
        //
        $olddata = Olddata::where('id', $id)->select('id', 'district', 'certificate_no', 'certificate_image');

        $bdistrict = Bdistrict::select('id', 'name')->get();

        return  view('qavendor.updateolddata', compact('olddata', 'bdistrict'));
    }



    public function editbd($id, Bdold $bdold)
    {
        $olddata = Bdold::where('id', $id)->select('id')->get();
        return  view('qavendor.ubds', compact('olddata'));
    }
    public function updatebd(Request $request, $id)
    {
        $use = Auth::user()->id;
        $data = $request->validate([
            'province' => '',
            'district' => '',
            'board' => '',
        ]);
        $user = Bdold::find($id);
        $user->update([
            'province' => $data['province'],
            'board' => $data['board'],
            'district' => $data['district'],


        ]);
        return redirect('/binfo');
    }
}
