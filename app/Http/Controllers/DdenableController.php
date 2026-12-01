<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\User;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Typeofd;
use App\Models\Natureofd;
use App\Models\Causeofd;
use Carbon\Carbon;



class DdenableController extends Controller
{
    public function ddcontacts(){

        $dds = User::role('DD')->get(['name', 'phoneno', 'email','district'])->toArray();


        // $ms = User::role('MS DHQ')->get(['name', 'phoneno', 'email','district'])->toArray();
        // $swo = User::role('Drtc Swo')->get(['name', 'phoneno', 'email','district'])->toArray();
        // $thqswo = User::role('thqswo')->get(['name', 'phoneno', 'email','district'])->toArray();

        // $contacts = collect($dds)
        //                 ->concat($ms)
        //                 ->concat($swo)
        //                 ->concat($thqswo)
        //                 ->toArray();

        if(count($dds) > 0){

            return response()->json([

                'success'=>'Getting Contacts of DDs',

                'status' => 200,

                'ddcontacts' =>$dds,

            ], 200);

        }

        return response()->json([

            'success'=>'No Data',

            'status' => 403,

            'ddcontacts' =>[],
        ], 200);

    }

    public function swocontacts(){


        $ms = User::role('Assessment Board')->get(['name', 'phoneno', 'email','district'])->toArray();
        $swo = User::role('Drtc Swo')->get(['name', 'phoneno', 'email','district'])->toArray();
        $thqswo = User::role('thqswo')->get(['name', 'phoneno', 'email','district'])->toArray();

        $contacts = collect($ms)
                        ->concat($swo)
                        ->concat($thqswo)
                        ->toArray();

        if(count($contacts) > 0){

            return response()->json([

                'success'=>'Getting Contacts of SWOs',

                'status' => 200,

                'swocontacts' =>$contacts,

            ], 200);

        }

        return response()->json([

            'success'=>'No Data',

            'status' => 403,

            'swocontacts' =>[],
        ], 200);

    }

    public function swdpenddata()
    {

      $district = Auth::user()->district;

      $client = new \GuzzleHttp\Client();

      $swo = $client->request('GET', 'https://enabled.punjab.gov.pk/api/swdpenddata/' . $district,  [

        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',

        ],
      ]);
      $pwds = json_decode($swo->getBody());


      $pwd = $pwds->district;




      //products

      $client = new \GuzzleHttp\Client();

      $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',

        ],
      ]);
      $products = json_decode($response->getBody());

      $product = $products->products;

      return view('DD.swdpenddata', compact('pwd', 'product'));
    }


    public function enabledash()
    {

      $district = Auth::user()->district;

      $client = new \GuzzleHttp\Client();

      $swo = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdsdata/' . $district,  [

        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',

        ],
      ]);
      $pwds = json_decode($swo->getBody());

      $pwd = $pwds->district;

    //   dd($pwd);

      $applicount = COUNT($pwd);

      $assigncount = count(array_filter($pwd, function($item) {
        return is_null($item->pwds_swoname);
    }));

       $swdcount = count(array_filter($pwd, function($item) {
        return !is_null($item->pwds_swoname) && is_null($item->swd_swoname);
    }));

    $ddcount = count(array_filter($pwd, function($item) {
        return is_null($item->ddverify) && !is_null($item->swd_swoname);
    }));

    $verifycount = count(array_filter($pwd, function($item) {
        return $item->ddverify === 'verified';
    }));

    $rejectedcount = count(array_filter($pwd, function($item) {
        return $item->ddverify === 'rejected';
    }));


// dd($verifycount);

      return view('DD.enable', compact('pwd', 'applicount','assigncount','swdcount','ddcount','verifycount','rejectedcount'));
    }


    public function allregenable()
  {

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $swo = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enableallregapplicants/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwdps = json_decode($swo->getBody());


    $pwd = $pwdps->pwds;




    //products

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());

    $product = $products->products;

    return view('DD.allregapp', compact('pwd', 'product'));
  }


  public function index()
  {

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $swo = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdsdata/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwds = json_decode($swo->getBody());


    $pwd = $pwds->district;




    //products

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());

    $product = $products->products;

    return view('DD.allenable', compact('pwd', 'product'));
  }

  public function index1($id)
  {

    $client = new \GuzzleHttp\Client();

    $pwddata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enablepwdsdata/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwds = json_decode($pwddata->getBody());
    $pwd = $pwds->enabledata;


    //swd data

    $client = new \GuzzleHttp\Client();

    $swddata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getswddata/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $swds = json_decode($swddata->getBody());
    $swd = $swds->district;


    $client = new \GuzzleHttp\Client();

    $date = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdob/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dob = json_decode($date->getBody());
    $pw = $dob->dateofbirth;

    //products
    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;



    //pwdproducts

    $client = new \GuzzleHttp\Client();

    $pwdproduct = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdproduct/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);

    $pp = json_decode($pwdproduct->getBody());

    $productpwd = $pp->pwdproduct;

    // dd($productpwd);


    return view('DD.allenabledetail', compact('pwd', 'product', 'swd', 'pw', 'productpwd'));
  }

  public function index2()
  {
    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $verify = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getverifiedstatus/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);

    //   dd($verify);
    $pwds = json_decode($verify->getBody());


    $pwd = $pwds->verified;

    $count = COUNT($pwd);


    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }


    //products
    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;


    return view('DD.verifyenable', compact('pwd', 'product', 'ch', 'count'));
  }

  public function index3()
  {
    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $rejected = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getrejectedstatus/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwds = json_decode($rejected->getBody());


    $pwd = $pwds->rejecteddata;
    $count = COUNT($pwd);


    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }


    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;

    return view('DD.rejectenable', compact('pwd', 'product', 'count'));
  }
  public function index4($id)
  {

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;



    $district = Auth::user()->district;
    $client = new \GuzzleHttp\Client();

    $data = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdsdata/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwds = json_decode($data->getBody());
    $pwd = $pwds->district;


    $client = new \GuzzleHttp\Client();

    $data = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getswddata/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $swds = json_decode($data->getBody());

    $swd = $swds->district;

    //dateofbirth

    $client = new \GuzzleHttp\Client();

    $date = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdob/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dob = json_decode($date->getBody());
    $pw = $dob->dateofbirth;

    return view('DD.vorrenabledetail', compact('pwd', 'product', 'pw', 'swd'));
  }

  public function index4r($id)
  {

    //products
    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;



    $client = new \GuzzleHttp\Client();

    $swddata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getswddata/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $swds = json_decode($swddata->getBody());
    $swd = $swds->district;

    //pwd data

    $district = Auth::user()->district;
    $client = new \GuzzleHttp\Client();

    $data = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdsdata/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwddata = json_decode($data->getBody());

    $pwds = $pwddata->district;


    //dateofbirth

    $client = new \GuzzleHttp\Client();

    $date = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdob/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dob = json_decode($date->getBody());
    $pw = $dob->dateofbirth;

    return view('DD.rejectenabledetail', compact('pwds', 'product', 'pw', 'swd'));
  }


  public function index5($id)
  {

    $pwd = Pwd::all()->where('id', $id);

    //dateofbirth

    $client = new \GuzzleHttp\Client();

    $date = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdob/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dob = json_decode($date->getBody());
    $pw = $dob->dateofbirth;

    return view('dds.rejecteddetail', compact('pwd', 'pw'));
  }


  public function update(Request $request, $id)
  {
    $data =  request()->validate([

      'id' => '',
      'ddverify' => '',
      'comments' => '',

    ]);



    $client = new \GuzzleHttp\Client();

    $responseStore = $client->post('https://enabled.punjab.gov.pk/api/storeenablepwdproduct', [

      'headers' => [

        'Accept' => 'application/json',

        'Content-Type' => 'application/json',

      ],

      'json' => $data,

    ]);


    $pwdpstore = json_decode($responseStore->getBody());


    return redirect('/enable');
  }



  public function donorlist()
  {
    //pwddata from district

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $pwdsdata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabledonorlist/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwdps = json_decode($pwdsdata->getBody());



    $pwd = $pwdps->rejecteddata;
    // dd($pwd);

    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }

    $count = COUNT($pwd);

    //district

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dist = json_decode($response->getBody());


    $districts = $dist->district;



    return view('DD.donorlist', compact('pwd', 'districts', 'count'));
  }

  public function vendorlist()
  {
    //pwddata from district

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $pwdsdata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enablevendorlist/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwdps = json_decode($pwdsdata->getBody());

    $pwd = $pwdps->vendor;

    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }

    $count = COUNT($pwd);

    //district

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dist = json_decode($response->getBody());


    $districts = $dist->district;

    //tehsil

    $client = new \GuzzleHttp\Client();

    $tehsils = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $teh = json_decode($tehsils->getBody());


    $tehsil = $teh->tehsil;


    return view('DD.vendorlist', compact('pwd', 'districts', 'tehsil', 'count'));
  }

  public function vendordetail($id)
  {
    //pwddata from district

    $client = new \GuzzleHttp\Client();

    $pwdsdata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enablevendordetail/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwdps = json_decode($pwdsdata->getBody());

    $pwd = $pwdps->vendor;

    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }




    //district

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dist = json_decode($response->getBody());


    $districts = $dist->district;

    //tehsil

    $client = new \GuzzleHttp\Client();

    $tehsils = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $teh = json_decode($tehsils->getBody());


    $tehsil = $teh->tehsil;


    return view('DD.vendordetail', compact('pwd', 'districts', 'tehsil'));
  }

  public function donatedapplicants()
  {
    //pwddata from district

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $pwdsdata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enabledonatedapplicant/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwdps = json_decode($pwdsdata->getBody());

    $pwd = $pwdps->donated;

    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }

    $count = COUNT($pwd);



    //district

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dist = json_decode($response->getBody());


    $districts = $dist->district;

    //tehsil

    $client = new \GuzzleHttp\Client();

    $tehsils = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $teh = json_decode($tehsils->getBody());


    $tehsil = $teh->tehsil;


    return view('DD.donatedapplicants', compact('pwd', 'districts', 'tehsil', 'count'));
  }


  public function assigntask()
  {
    //pwddata from district

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $pwdsdata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enableallregapplicants/' . $district,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwdps = json_decode($pwdsdata->getBody());

    $pwd = $pwdps->pwds;

    // dd($pwd);

    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }


    //products

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;


    //district

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dist = json_decode($response->getBody());


    $districts = $dist->district;

    //tehsil

    $client = new \GuzzleHttp\Client();

    $tehsils = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $teh = json_decode($tehsils->getBody());


    $tehsil = $teh->tehsil;

    //swds

    $swds1 = User::role('Assessment Board')->where('district', $district)->get('name')->toArray();
    $swds2 = User::role('Drtc Swo')->where('district', $district)->get('name')->toArray();
    $swds3 = User::role('thqswo')->where('district', $district)->get('name')->toArray();



    $swds =  array_merge($swds1, $swds2, $swds3);



    return view('DD.enableddassigntask', compact('pwd', 'product', 'districts', 'tehsil', 'swds'));
  }

  public function updateswoname(Request $request, $id)
  {
    $date = Carbon::now()->format('Y-m-d');

    $data =  request()->validate([

      'id' => '',
      'swoname' => '',
      'assigndate' => '',

    ]);

    $data['assigndate'] = $date;

    // dd($data);

    $client = new \GuzzleHttp\Client();

    $swoname = $client->post('https://enabled.punjab.gov.pk/api/storeenableswoname/' . $id, [

      'headers' => [

        'Accept' => 'application/json',

        'Content-Type' => 'application/json',

      ],

      'json' => $data,

    ]);


    $swo = json_decode($swoname->getBody());


    return redirect('/enableassigntask');
  }
  //SWO CONTROLLER:

  public function registeredapp()
  {

    //pwddata from district

    $name = Auth::user()->name;

    $district = Auth::user()->district;


    $client = new \GuzzleHttp\Client();

    $swo = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdsdatabyname/' . $district . '/' . $name,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwds = json_decode($swo->getBody());


    $pwd = $pwds->district;



    //products

    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;


    return view('EnableSwo.enablesworegisteredapplicants', compact('pwd', 'product'));
  }

  public function swdenableverify($id)
  {

    $type = Typeofd::all();

    //district


    $client = new \GuzzleHttp\Client();

    $districtd = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dist = json_decode($districtd->getBody());
    $district = $dist->district;

    //tehsil


    $client = new \GuzzleHttp\Client();

    $tehsils = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $teh = json_decode($tehsils->getBody());
    $tehsil = $teh->tehsil;

    //pwd data
    $client = new \GuzzleHttp\Client();

    $pwddata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enablepwdsdata/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwds = json_decode($pwddata->getBody());
    $pwd = $pwds->enabledata;


    //dateofbirth

    $client = new \GuzzleHttp\Client();

    $date = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdob/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dob = json_decode($date->getBody());
    $pw = $dob->dateofbirth;

    //products
    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;


    //pwdproducts

    $client = new \GuzzleHttp\Client();

    $pwdproduct = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdproduct/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);

    $pp = json_decode($pwdproduct->getBody());

    $productpwd = $pp->pwdproduct;


    return view('EnableSwo.swdregistereddetail', compact('pwd', 'type', 'product', 'pw', 'productpwd', 'district', 'tehsil'));
  }

  public function storeswddata(Request $request)
  {

    $data =  request()->validate([

      'user_id' => '',
      'd_id' => '',
      'pwd_id' => '',
      'ip' => '',
      'longitude' => '',
      'latitude' => '',
      'city' => '',
      'a' => '',
      'b' => '',
      'c' => '',
      'd' => '',
      'e' => '',
      'swoname' => '',
      'swocomments' => '',
      'remarks' => '',


    ]);

    $ipadd =  request()->ip();

    $data['ip'] = $ipadd;

    $client = new \GuzzleHttp\Client();

    $responseStore = $client->post('https://enabled.punjab.gov.pk/api/storeenableswddata', [

      'headers' => [

        'Accept' => 'application/json',

        'Content-Type' => 'application/json',

      ],

      'json' => $data,

    ]);


    $swdstore = json_decode($responseStore->getBody());

    return redirect('/enableswo');
  }

  public function swdverifylist()
  {
    $name = Auth::user()->name;

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $verify = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getswdverifiedlist/' . $district . '/' . $name,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);

    //   dd($verify);
    $pwds = json_decode($verify->getBody());


    $pwd = $pwds->district;


    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }


    //products
    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;


    return view('EnableSwo.swdverifiedlist', compact('pwd', 'product', 'ch'));
  }

  public function swdrejectedlist()
  {
    $name = Auth::user()->name;

    $district = Auth::user()->district;

    $client = new \GuzzleHttp\Client();

    $verify = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getswdrejectedlist/' . $district . '/' . $name,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);

    //   dd($verify);
    $pwds = json_decode($verify->getBody());


    $pwd = $pwds->district;

    if ($pwd == 'nodata') {
      $ch = '1';
    } else {
      $ch = '0';
    }


    //products
    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;


    return view('EnableSwo.swdrejectedlist', compact('pwd', 'product', 'ch'));
  }

  public function swdverifieddetail($id)
  {

    $client = new \GuzzleHttp\Client();

    $districtd = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdistrict',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dist = json_decode($districtd->getBody());
    $district = $dist->district;

    //tehsil


    $client = new \GuzzleHttp\Client();

    $tehsils = $client->request('GET', 'https://enabled.punjab.gov.pk/api/gettehsildata',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $teh = json_decode($tehsils->getBody());
    $tehsil = $teh->tehsil;

    //pwd data
    $client = new \GuzzleHttp\Client();

    $pwddata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/enablepwdsdata/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $pwds = json_decode($pwddata->getBody());
    $pwd = $pwds->enabledata;


    //dateofbirth

    $client = new \GuzzleHttp\Client();

    $date = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getdob/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $dob = json_decode($date->getBody());
    $pw = $dob->dateofbirth;

    //products
    $client = new \GuzzleHttp\Client();

    $response = $client->request('GET', 'https://enabled.punjab.gov.pk/api/productdropdown',  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $products = json_decode($response->getBody());


    $product = $products->products;


    //pwdproducts

    $client = new \GuzzleHttp\Client();

    $pwdproduct = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getpwdproduct/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);

    $pp = json_decode($pwdproduct->getBody());

    $productpwd = $pp->pwdproduct;


    //swd data

    $client = new \GuzzleHttp\Client();

    $swddata = $client->request('GET', 'https://enabled.punjab.gov.pk/api/getswddata/' . $id,  [

      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',

      ],
    ]);
    $swds = json_decode($swddata->getBody());
    $swd = $swds->district;


    return view('EnableSwo.swdverifieddetail', compact('pwd', 'product', 'pw', 'productpwd', 'district', 'tehsil', 'swd'));
  }
}
