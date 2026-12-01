<?php


namespace App\Http\Controllers;

use Validator, Redirect, Response, File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Pwdpinfo;
use App\Models\THQ;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use App\Models\Type;
use App\Models\Bdistrict;
use App\Models\Mboard;

use App\Models\User;
use App\Models\Docform;

use App\Models\Cause;
use App\Models\Nature;

use App\Models\Assessmentreport;
use App\Models\Olddataflag;
use Illuminate\Support\Facades\Hash;
use DB;


class THQController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // opt


    // public function thqverify($id)
    // {
    //     $data = Assessmentreport::find($id);
    //     $paymentDate = date('Y-m-d', strtotime($data['adate']));
    //     $paymentDate1 = date('Y-m-d', strtotime("2023-07-01"));

    //     if ($paymentDate < $paymentDate1) {
    //         $cdate = $data['adate'];
    //     } else {
    //         $cdate = date('Y-m-d');
    //     }
    //     if ($cdate == null || $cdate == '') {
    //         $cdate = date('Y-m-d');
    //     }
    //     $pwd = $data['pwdpinfos_id'];
    //     $board = $data['aboard'];

    //     $data2 = DB::select("SELECT pwdpinfos.cnic,certificate_no,regn from pwdpinfos left join thqs on pwdpinfos.cnic = thqs.cnic where pwdpinfos.id = '$pwd'");
    //     $regb = DB::select("SELECT * from regbs where id = '$board'");
    //     $za = $data2[0]->certificate_no;
    //     $regbs = $regb[0]->name;
    //     $regn = $data2[0]->regn;
    //     $board2 = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$pwd'");
    //     if (empty($board2)) {
    //         if ($za == null || $za == '') {
    //             try {
    //                 $regno = DB::select("SELECT regn from thqs where regn like '______'  and regn not like '%-%' and regn not like '%/%' and board = '$board' order by regn desc limit 1")[0]->regn;
    //                 $regn = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
    //             } catch (\Exception $ex) {
    //                 try {
    //                     $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
    //                     $regn = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
    //                 } catch (\Exception $ex) {
    //                     $regn = '000001';
    //                 }
    //             }
    //             $regb = DB::select("SELECT * from regbs where id = '$board'");
    //             $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
    //             $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
    //             $car  = mb_substr($name, 0, 1);
    //             if ($car == 'T') {
    //                 $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
    //             } else {
    //                 $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
    //             }
    //             $regdt = $regd[0]->regdt_id;
    //             $regbs = $regb[0]->name;
    //             $regds = $regb[0]->regd_id;
    //             $pcrdpno = 'PCRDP/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn;
    //             $za = $pcrdpno;
    //         }
    //     } else {
    //         $regdt = $board2[0]->dabtab;
    //         $regbs = $board2[0]->board;
    //         $regds = $board2[0]->distteh;
    //         $regn = $board2[0]->regn;
    //         $za = $board2[0]->pcrdpno;
    //         $copy = '0';
    //     }
    //     // end

    //     $ch = DB::select("SELECT * from assessmentreports where regnum = '$za'");
    //     $z = url('/');
    //     $hr = $z . '/' . $za;
    //     $datanum = DB::select("SELECT phone from pwdpinfos where id = '$pwd' ")[0]->phone;
    //     $securityKey    = config('services.messagepitb.securityKey');
    //     $dataNumber     = $datanum;
    //     $smsText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';
    //     $model  = array(
    //         'phone_no'  => $dataNumber,
    //         'sms_text'  => $smsText,
    //         'sec_key' => $securityKey,
    //         'sms_language'  => 'urdu'
    //     );
    //     $post_string    = http_build_query($model);
    //     $url    = config('services.messagepitb.url');
    //     $ch     = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //     curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));
    //     $curl_response = curl_exec($ch);
    //     $gr = $curl_response;
    //     $res_txt = json_decode($gr);

    //     Assessmentreport::updateOrCreate(['id' => $id], [
    //         'regnum' => $za,
    //         'regb' => $regbs,
    //         'regn' => $regn,
    //         'adate' => $cdate,
    //     ]);

    //     return redirect()->to('tabcerti/' . $board);
    // }

public function thqverify($id)
{
    $data = Assessmentreport::find($id);
    $paymentDate = date('Y-m-d', strtotime($data['adate']));
    $paymentDate1 = date('Y-m-d', strtotime("2023-07-01"));

    if ($paymentDate < $paymentDate1) {
        $cdate = $data['adate'];
    } else {
        $cdate = date('Y-m-d');
    }
    if ($cdate == null || $cdate == '') {
        $cdate = date('Y-m-d');
    }
    $pwd = $data['pwdpinfos_id'];
    $board = $data['aboard'];

    $data2 = DB::select("SELECT pwdpinfos.cnic,certificate_no,regn from pwdpinfos left join thqs on pwdpinfos.cnic = thqs.cnic where pwdpinfos.id = '$pwd'");
    $regb = DB::select("SELECT * from regbs where id = '$board'");
    $za = $data2[0]->certificate_no;
    $regbs = $regb[0]->name;
    $regn = $data2[0]->regn;
    $board2 = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$pwd'");
    if (empty($board2)) {
        if ($za == null || $za == '') {
            try {
                $regno = DB::select("SELECT regn from thqs where regn like '______'  and regn not like '%-%' and regn not like '%/%' and board = '$board' order by regn desc limit 1")[0]->regn;
                $regn = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
            } catch (\Exception $ex) {
                try {
                    $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
                    $regn = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
                } catch (\Exception $ex) {
                    $regn = '000001';
                }
            }
            $regb = DB::select("SELECT * from regbs where id = '$board'");
            $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
            $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
            $car  = mb_substr($name, 0, 1);
            if ($car == 'T') {
                $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
            } else {
                $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
            }
            $regdt = $regd[0]->regdt_id;
            $regbs = $regb[0]->name;
            $regds = $regb[0]->regd_id;
            $pcrdpno = 'PCRDP/' . $regdt . '/' . $regds . '/' . $regbs . '-PB-' . $regn;
            $za = $pcrdpno;
        }
    } else {
        $regdt = $board2[0]->dabtab;
        $regbs = $board2[0]->board;
        $regds = $board2[0]->distteh;
        $regn = $board2[0]->regn;
        $za = $board2[0]->pcrdpno;
        $copy = '0';
    }

    $ch = DB::select("SELECT * from assessmentreports where regnum = '$za'");
    $z = url('/');
    $hr = $z . '/' . $za;
    $datanum = DB::select("SELECT phone from pwdpinfos where id = '$pwd' ")[0]->phone;
    $securityKey = config('services.messagepitb.securityKey');
    $dataNumber = $datanum;
    $smsText = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';

    // Insert SMS log with 'pending' status
    $createdAt = now();
    DB::table('sms_logs')->insert([
        'phone_no' => $dataNumber,
        'message' => $smsText,
        'status' => 'pending',
        'error' => null,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    $model = [
        'phone_no' => $dataNumber,
        'sms_text' => $smsText,
        'sec_key' => $securityKey,
        'sms_language' => 'urdu'
    ];

    $post_string = http_build_query($model);
    $url = config('services.messagepitb.url');

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

    $curl_response = curl_exec($ch);

    // Identify the record to update
    $recordIdentifier = [
        'phone_no' => $dataNumber,
        'created_at' => $createdAt,
    ];

    if ($curl_response === false) {
        // Handle cURL error
        $error = curl_error($ch);
        DB::table('sms_logs')->where($recordIdentifier)->update([
            'status' => 'failed',
            'error' => $error,
            'updated_at' => now(),
        ]);
    } else {
        // Decode the response
        $res_txt = json_decode($curl_response, true);
        if (isset($res_txt['status']) && $res_txt['status'] === 'success') { // Adjust based on actual API response
            DB::table('sms_logs')->where($recordIdentifier)->update([
                'status' => 'sent',
                'error' => null,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('sms_logs')->where($recordIdentifier)->update([
                'status' => 'failed',
                'error' => $res_txt['message'] ?? 'Unknown error',
                'updated_at' => now(),
            ]);
        }
    }

    curl_close($ch);

    Assessmentreport::updateOrCreate(['id' => $id], [
        'regnum' => $za,
        'regb' => $regbs,
        'regn' => $regn,
        'adate' => $cdate,
    ]);

    return redirect()->to('tabcerti/' . $board);
}

    // opt
    public function tabcertiverify(Request $request, $aboard)
    {

        $pwdpinfos = DB::table('assessmentreports')
            ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')

            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftJoin('pcrdpnos', 'pwdpinfos.id', '=', 'pcrdpnos.pwdpinfos_id')
            ->select(
                'pwdpinfos.id',
                'assessmentreports.regn',
                'assessmentreports.swofficerverified',
                'assessmentreports.cmdhqverified',
                'assessmentreports.regdep',
                'assessmentreports.aboard',
                'assessmentreports.pwdpinfos_id',
                'docforms.created_at',
                'docforms.prosthisis',
                'docforms.mequip',
                'docforms.mtreat',
                'docforms.pwdpinfos_id',
                'pwdpinfos.image',
                'assessmentreports.regnum',
                'assessmentreports.fittowork',
                'pwdpinfos.cnic',
                'pwdpinfos.firstname',
                'pwdpinfos.lastname',
                'assessmentreports.aboard',
                'docforms.docdate',
                'docforms.natureofd',
                'docforms.typeofd',
                'docforms.causeofd',
                'pcrdpnos.pcrdpno as num',
                'assessmentreports.id as aid'
            )

            ->where('assessmentreports.aboard', '=', $aboard)
            ->whereNull('assessmentreports.regn')
            ->paginate(10)->appends(request()->query());

        $check = '0';
        $boards = Mboard::select('id', 'name');
        $types = Type::select('id', 'name');
        $natures = Nature::select('id', 'name');
        $causes = Cause::select('id', 'name');

        return view('THQ.boardreportindex', compact('check', 'pwdpinfos', 'types', 'causes', 'natures', 'boards'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    // opt
    public function index()
    {
        $use = Auth::user()->id;

        $olddata = THQ::where('user_id', $use)->get();
        $bdistrict = Bdistrict::select('id', 'name')->get();
        $board = Mboard::select('id', 'name')->get();
        return  view('THQ.alloldfiles', compact('olddata', 'bdistrict', 'board'));
    }
    // opt
    public function thqindex(Request $request)
    {

        return view('THQ.olddatacertificate');
    }
    // opt
    public function thqcertificateshow(Request $request)
    {
        $olddata =  DB::select("SELECT * from thqs where board = $request->aboard ");
        return view('THQ.showolddatacertificate', compact('olddata'));
    }
    // opt
    public function thqcertificateshowmso(Request $request)
    {
        $id = Auth::user()->id;
        $olddata =  DB::select("SELECT thqs.* from thqs left join pwdpinfos on thqs.cnic = pwdpinfos.cnic
        left join assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
        where thqs.user_id = $id and assessmentreports.regnum is null");
        return view('THQ.showolddatacertificatemso', compact('olddata'));
    }
    // opt
    public function archivethqs(Request $request)
    {
        $id =  Auth::user()->id;
        $olddata =  DB::select("SELECT * from thqs where user_id = $id ");
        return view('THQ.archivethqs', compact('olddata'));
    }
    // opt
    public function thqbcertificateshow(Request $request, $board)
    {
        $olddata =  DB::select("SELECT * from thqs where board = $board");
        return view('THQ.showolddatacertificate', compact('olddata'));
    }
    // opt
    public function thqcertificatesentry(Request $request, $id)
    {
        $olddata = DB::select("SELECT * from thqs where id = $id");
        return view('THQ.oldcertificatesentry', compact('olddata'));
    }
    // opt
    public function thqcertificatesentrymso(Request $request, $id)
    {
        $olddata = DB::select("SELECT * from thqs where id = $id");
        return view('THQ.oldcertificatesentrymso', compact('olddata'));
    }
    // opt
    public function thqcertificatesentrye(Request $request, $id)
    {
        $olddata = DB::select("SELECT * from thqs where id = $id");
        if (Str::contains($olddata[0]->certificate_image, ['notdisabled'])) {
            $regnum = '';
            $reg4 = '';
            $reb = '';
            $red = '';
            $num = '';
        } else {
            $regnum = explode("-", $olddata[0]->certificate_image);
            $reg4 = count($regnum);
            if ($reg4 == '6') {
                $reb = $regnum[2];
                $red = $regnum[3];
                $num = explode(".", $regnum[5]);
            } else {
                $reb = $regnum[2] . '/' . $regnum[3];

                $red = $regnum[4];
                $num = explode(".", $regnum[6]);
            }
        }
        return view('THQ.oldcertificatesentrye', compact('reb', 'red', 'olddata', 'regnum', 'num'));
    }
    // opt
    public function fetchData(Request $request)
    {
        $cnic = $request->query('cnic');

        // Assuming you have a model called UserData
        $data = DB::select("SELECT * from users left join pwdpinfos on users.id = pwdpinfos.user_id left join docforms on docforms.pwdpinfos_id = pwdpinfos.id  left join assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id  where users.cnic = '$cnic' ");
        // dd($data[0]->regdate);

        if ($data) {
            return response()->json([
                'date' => $data[0]->regdate,
                'name' => $data[0]->firstname,
                'lname' => $data[0]->lastname,
                'image' => $data[0]->image,
                'relationship' => $data[0]->relationship,
                'father_spouse_name' => $data[0]->father_spouse_name,
                'gender' => $data[0]->gender,
                'dob' => $data[0]->dob,
                'quali' => $data[0]->qualification,
                'mstatus' => $data[0]->maritalstatus,
                'religion' => $data[0]->religion,
                'nationality' => $data[0]->nationality,
                'aboutcnic' => $data[0]->aboutcnic,
                'mstatus' => $data[0]->maritalstatus,
                'typeofd' => $data[0]->typeofd,
                'causeofd' => $data[0]->causeofd,
                'natureofd' => $data[0]->natureofd,
                'prosthisis' => $data[0]->prosthisis,
                'mequip' => $data[0]->mequip,
                'pmaddress' => $data[0]->ppaddress,
                'praddress' => $data[0]->paddress,
                'regdep' => $data[0]->regdep,
                'fittowork' => $data[0]->fittowork,
                'job' => $data[0]->fitjob,
                'training' => $data[0]->dtraining

            ]);
        } else {
            return response()->json(null);
        }
    }

    public function thqentrysave(Request $request)
    {

        //dd($request->all());
        $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        try {
            $check = DB::select("SELECT regnum from assessmentreports where regnum = '$na'")[0]->regnum;
            return Redirect::back()->withErrors(['msg' => 'Certificate number duplicate']);
        } catch (\Exception $e) {
        }
        try {
            $checkcnic = DB::select("SELECT cnic from users where cnic = '$request->bform'")[0]->cnic;
            return Redirect::back()->withErrors(['msg' => 'CNIC number duplicate']);
        } catch (\Exception $e) {
        }
        $da = $request->bform . '@gmail.com';
        $user = User::create([
            'name' => $request['name'],
            'cnic' => $request['bform'],
            'email' => $da,
            'province' => $request['province'],
            'district' => $request['district'],
            'board' => $request['board'],
            'phoneno' => $request['phone'],
            'password' => Hash::make('12345678'),
        ]);

        $user->assignRole($request['roles']);

        $uid = DB::select("SELECT id from users where cnic = '$request->bform'")[0]->id;
        if ($request->hasFile('image')) {

            $fileName = time() . $request->file('image')->getClientOriginalName();

            $datapinfo['image'] = $fileName;

            $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
        }

        $liscenceimg = null;
        if ($request->hasFile('license')) {
            $fileName = time() . $request->file('license')->getClientOriginalName();
            $liscenceimg = $fileName;
            $request->file('license')->move(public_path('uploads/licenseimg/'), $fileName);
        }



        if (!is_null($request->vehicle_own)) {
            $vehicleId = $request->vehicle_own;
        } elseif (!is_null($request->vehicle_public)) {
            $vehicleId = $request->vehicle_public;
        } else {
            $vehicleId = null;
        }



        $pwdinfo = Pwdpinfo::create([

            'image' => $datapinfo['image'],
            'user_id' => $uid,
            'firstname' => $request['name'],
            'lastname' => $request['lname'],
            'father_spouse_name' => $request['father_spouse_name'],
            'relationship' => $request['relationship'],
            'religion' => $request['religion'],
            'nationality' => $request['nationality'],
            'cnic' => $request['bform'],
            'aboutcnic' => $request['aboutcnic'],
            'dob' => $request['dob'],
            'qualification' => $request['quali'],
            'gender' => $request['gender'],
            'maritalstatus' => $request['mstatus'],
            'typeofd' => $request['typeofd'],
            'causeofd' => $request['causeofd'],
            'paddress' => $request['pmaddress'],
            'ppaddress' => $request['praddress'],
            'district' => $request['district'],
            'phone' => $request['phone'],
            'regdate' => $request['date'],
            'vehicle' => $request['vehicle'],
            'vehicle_id' => $vehicleId,
            'vehicledocstatus' => $liscenceimg
        ]);

        // save PMTScore for new
        // if ($request->secure()) {
        //     try {
        //         $client     = new Client();
        //         $pwd        = Pwdpinfo::where('user_id', $uid)->first();
        //         $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
        //             'headers' => [
        //                 'Accept' => 'application/json',
        //                 'Content-Type' => 'application/json',
        //             ],
        //         ]);
        //         $da         = json_decode($response->getBody(), true);
        //         $autho      = $da['token'];
        //         $client1    = new Client();
        //         $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
        //         $headers    =   [
        //             'Authorization' => 'Bearer ' . $autho,
        //             'Content-Type' => 'application/json',
        //         ];
        //         $response1 = $client1->post($url, [
        //             'headers' => $headers,
        //         ]);
        //         $userDataStatusCode = $response1->getStatusCode();
        //         if ($userDataStatusCode == 200) {
        //             $pmt                        = json_decode($response1->getBody(), true);
        //             $pmtcode                    = $pmt['pmT_SCALED'];
        //             $assessmentreport           = Pwdpinfo::find($pwd->id);
        //             $assessmentreport->pmtscore = $pmtcode;
        //             $assessmentreport->update();
        //         }
        //     } catch (ClientException $e) {
        //         $response = $e->getResponse();
        //         $statusCode = $response->getStatusCode();
        //     }
        //     usleep(10000);
        // }
        $profile    = DB::select("SELECT id from adates where mboard_id = '$request->board' and boardnum = 'Board 0'")[0]->id;;
        $pwd        = DB::select("SELECT id from pwdpinfos where cnic = '$request->bform'")[0]->id;

        $docform = Docform::create([
            'pwdpinfos_id' => $pwd,
            'docprofile_id' => $profile,
            'boardnum' => 'Board 0',
            'board_id' => $request['board'],
            'boarddate' => $request['date'],
            'docdate' => $request['date'],
            'prosthisis' => $request['prosthisis'],
            'mequip' => $request['mequip'],
            'typeofd' => $request['typeofd'],
            'causeofd' => $request['causeofd'],
            'natureofd' => $request['natureofd'],
        ]);

        $assessment = Assessmentreport::create([
            'pwdpinfos_id' => $pwd,
            'aprovince' => $request['province'],
            'adistrict' => $request['district'],
            'aboard' => $request['board'],
            'adate' => $request['date'],
            'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
            'regb' => $request['regb'],
            'regn' => $request['regn'],
            'regdep' => $request['regdep'],
            'fittowork' => $request['fittowork'],
            'fitjob' =>  $request['job'],
            'prosthesis' =>  $request['prosthisis'],
            'dtraining' =>  $request['training'],
            'equipment' =>  $request['mequip'],
        ]);

        $new = Olddataflag::updateOrCreate(['pwdinfo_id'
        => $pwd], [
            'pwdinfo_id' => $pwd,
            'vendor' => DB::raw('vendor + 500'),
            'vendordate' => date('Y-m-d'),
        ]);
        $board = $request['board'];
        return redirect()->route('thqb.show', ['board' => $board]);
    }
    // opt
    public function thqentrysavemso(Request $request)
    {


        $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];

        $checkPcrdp = Assessmentreport::where('regnum', '=', $na)->where('regnum', '!=', 'PCRDP///-PB-')->count();
        if ($checkPcrdp >= 1) {
            return redirect()->back()->with('status', 'PCRDP already exist in system, Contact to your coordinate team.');
        } else {
            $da = $request->bform . '@gmail.com';

            $user = User::updateOrCreate(
                ['cnic' => $request->bform],
                [
                    'name' => $request['name'],
                    'cnic' => $request['bform'],
                    'email' => $da,
                    'province' => $request['province'],
                    'district' => $request['district'],
                    'board' => $request['board'],
                    'phoneno' => $request['phone'],
                    'password' => Hash::make('12345678'),
                ]
            );

            $user->assignRole($request['roles']);

            $uid = DB::select("SELECT id from users where cnic = '$request->bform'")[0]->id;
            if ($request->hasFile('image')) {

                $fileName = time() . $request->file('image')->getClientOriginalName();

                $datapinfo['image'] = $fileName;

                $request->file('image')->move(public_path('uploads/profileimg/'), $fileName);
            }
            $pwdtype = null;
            if ($request['typeofd'] == 1 || $request['typeofd'] == 2) {
                $pwdtype = 1;
            } elseif ($request['typeofd'] == 3) {
                $pwdtype = 6;
            } elseif ($request['typeofd'] == 4) {
                $pwdtype = 2;
            } elseif ($request['typeofd'] == 6) {
                $pwdtype = 3;
            } elseif ($request['typeofd'] == 7) {
                $pwdtype = 4;
            } elseif ($request['typeofd'] == 9) {
                $pwdtype = 5;
            }





            $liscenceimg = null;
            if ($request->hasFile('license')) {
                $fileName = time() . $request->file('license')->getClientOriginalName();
                $liscenceimg = $fileName;
                $request->file('license')->move(public_path('uploads/licenseimg/'), $fileName);
            }



            if (!is_null($request->vehicle_own)) {
                $vehicleId = $request->vehicle_own;
            } elseif (!is_null($request->vehicle_public)) {
                $vehicleId = $request->vehicle_public;
            } else {
                $vehicleId = null;
            }



            $pwdinfo = Pwdpinfo::updateOrCreate(
                ['cnic' => $request->bform],
                [
                    'image' => $datapinfo['image'],
                    'user_id' => $uid,
                    'firstname' => $request['name'],
                    'lastname' => $request['lname'],
                    'father_spouse_name' => $request['father_spouse_name'],
                    'relationship' => $request['relationship'],
                    'religion' => $request['religion'],
                    'nationality' => $request['nationality'],
                    'cnic' => $request['bform'],
                    'aboutcnic' => $request['aboutcnic'],
                    'dob' => $request['dob'],
                    'qualification' => $request['quali'],
                    'gender' => $request['gender'],
                    'maritalstatus' => $request['mstatus'],
                    'typeofd' => $pwdtype,
                    'causeofd' => $request['causeofd'],
                    'paddress' => $request['pmaddress'],
                    'ppaddress' => $request['praddress'],
                    'district' => $request['district'],
                    'phone' => $request['phone'],
                    'regdate' => $request['date'],
                    'vehicle' => $request['vehicle'],
                    'vehicle_id' => $vehicleId,
                    'vehicledocstatus' => $liscenceimg
                ]
            );
            // save PMTScore for new
            // if ($request->secure()) {
            //     try {
            //         $client     = new Client();
            //         $pwd        = Pwdpinfo::where('user_id', $uid)->first();
            //         $response   = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
            //             'headers' => [
            //                 'Accept' => 'application/json',
            //                 'Content-Type' => 'application/json',
            //             ],
            //         ]);
            //         $da         = json_decode($response->getBody(), true);
            //         $autho      = $da['token'];
            //         $client1    = new Client();
            //         $url        = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScoreV2?CNIC=' . $pwd->cnic;
            //         $headers    =   [
            //             'Authorization' => 'Bearer ' . $autho,
            //             'Content-Type' => 'application/json',
            //         ];
            //         $response1 = $client1->post($url, [
            //             'headers' => $headers,
            //         ]);
            //         $userDataStatusCode = $response1->getStatusCode();
            //         if ($userDataStatusCode == 200) {
            //             $pmt                        = json_decode($response1->getBody(), true);
            //             $pmtcode                    = $pmt['pmT_SCALED'];
            //             $assessmentreport           = Pwdpinfo::find($pwd->id);
            //             $assessmentreport->pmtscore = $pmtcode;
            //             $assessmentreport->update();
            //         }
            //     } catch (ClientException $e) {
            //         $response = $e->getResponse();
            //         $statusCode = $response->getStatusCode();
            //     }
            //     usleep(10000);
            // }

            $profile = DB::select("SELECT id from adates where mboard_id = '$request->board' and boardnum = 'Board 0'")[0]->id;;
            $pwd = DB::select("SELECT id from pwdpinfos where cnic = '$request->bform'")[0]->id;

            $docform = Docform::updateOrCreate(
                ['pwdpinfos_id' => $pwd],
                [

                    'pwdpinfos_id' => $pwd,
                    'docprofile_id' => $profile,
                    'boardnum' => 'Board 0',
                    'board_id' => $request['board'],
                    'boarddate' => $request['date'],
                    'docdate' => $request['date'],
                    'prosthisis' => $request['prosthisis'],
                    'mequip' => $request['mequip'],
                    'typeofd' => $request['typeofd'],
                    'causeofd' => $request['causeofd'],
                    'natureofd' => $request['natureofd'],

                ]
            );

            $assessment = Assessmentreport::updateOrCreate(
                ['pwdpinfos_id' => $pwd],
                [
                    'pwdpinfos_id' => $pwd,
                    'aprovince' => $request['province'],
                    'adistrict' => $request['district'],
                    'aboard' => $request['board'],
                    'adate' => $request['date'],
                    'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
                    'regb' => $request['regb'],
                    'regn' => $request['regn'],
                    'regdep' => $request['regdep'],
                    'fittowork' => $request['fittowork'],
                    'fitjob' =>  $request['job'],
                    'prosthesis' =>  $request['prosthisis'],
                    'dtraining' =>  $request['training'],
                    'equipment' =>  $request['mequip'],




                ]
            );

            $board = $request['board'];
            return redirect()->route('showthqcertmso');
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // opt
    public function create()
    {
        //
        $id = Auth::user()->id;
        $board = Auth::user()->board;
        try {
            $regno = DB::select("SELECT regn from thqs where regn like '______'  and regn not like '%-%' and regn not like '%/%' and board = '$board' order by regn desc limit 1")[0]->regn;
            $regn = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
        } catch (\Exception $ex) {
            $regn = '000001';
        }

        $regb = DB::select("SELECT * from regbs where id = '$board'");
        $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
        $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
        $car  = mb_substr($name, 0, 1);
        if ($car == 'T') {
            $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
        } else {
            $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
        }
        $regdt = $regd[0]->regdt_id;
        $regbs = $regb[0]->name;
        $regds = $regb[0]->regd_id;
        return view('THQ.thqdatamso', compact('regn', 'regdt', 'regbs', 'regds'));
    }
    // opt
    public function storemso(Request $request)
    {
        $checkCnicInUser = DB::table('users')->where('cnic', $request->cnic)->count();
        if ($checkCnicInUser == '0') {
            if ($request->radioButton == '1') {
                $request['regdt'] = $request['regdt1'];
                $request['regd'] = $request['regd1'];
                $request['regb'] = $request['regb1'];
                $request['regn'] = $request['regn1'];
            }
            $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
            try {
                $check = DB::select("SELECT certificate_no from thqs where certificate_no = '$na'")[0]->regnum;
                return Redirect::back()->withErrors(['msg' => 'Certificate number duplicate']);
            } catch (\Exception $e) {
            }
            try {
                $checkcnic = DB::select("SELECT cnic from thqs where cnic = '$request->cnic'")[0]->cnic;
                return Redirect::back()->withErrors(['msg' => 'CNIC number duplicate']);
            } catch (\Exception $e) {
            }
            $use = Auth::user()->id;
            $regdr =  str_replace("/", "-", "$request->regd");
            $data = $request->validate([
                'certificate_no' => '',
                'certificate_image' => '',
                'cnic' => '',
                'phone' => '',
                'remarks' => '',
            ]);
            if ($request->hasFile('certifile')) {
                $file = time() . $request->file('certifile')->getClientOriginalName();
                $extension = pathinfo($file, PATHINFO_EXTENSION);
                $destinationPath = 'thqdate/';
                $file = $request->hasFile('certifile');
                $fileName = 'PCRDP-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request->regn . '.' . $extension;
                $request->file('certifile')->move(public_path('/thqdata'), $fileName);
                $data['certificate_image'] =  $fileName;
            } elseif (request()->image != '') {
                $myimg              = $request->image;
                $destinationPath    = "thqdata/";
                $web_capture_part = explode(";base64,", $myimg);
                $image_type_aux = explode("image/", $web_capture_part[0]);
                $image_type = $image_type_aux[1];
                $image_base643 = base64_decode($web_capture_part[1]);
                $myimgName = uniqid() . '.png';
                $image_base64 = base64_decode($web_capture_part[1]);
                $myimgName = $request['regnum'] . '-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request['regn'] . '.png';
                $file = $destinationPath . $myimgName;
                file_put_contents($file, $image_base64);
                $data['certificate_image'] = $myimgName;
            }
            THQ::insert([
                'certificate_no' => $request['regnum'] . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
                'certificate_image' => $data['certificate_image'],
                'regn' => $request['regn'],
                'phone' => $data['phone'],
                'cnic' => $data['cnic'],
                'user_id' => $use,
                'province' => Auth::user()->province,
                'board' => Auth::user()->board,
                'district' => Auth::user()->district,
                'remarks' => $data['remarks'],
            ]);
            return view('THQ.thqdashboard');
        } else {
            return Redirect::back()->with('success', 'Form submitted successfully!');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTHQRequest  $request
     * @return \Illuminate\Http\Response
     */
    // opt
    public function store(Request $request)
    {
        if ($request->checkdisable == 'notdisabled') {
        } else {
            $na = 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
            try {
                $check = DB::select("SELECT certificate_no from thqs where certificate_no = '$na'")[0]->regnum;
                return Redirect::back()->withErrors(['msg' => 'Certificate number duplicate']);
            } catch (\Exception $e) {
            }
            try {
                $checkcnic = DB::select("SELECT cnic from thqs where cnic = '$request->cnic'")[0]->cnic;
                return Redirect::back()->withErrors(['msg' => 'CNIC number duplicate']);
            } catch (\Exception $e) {
            }
        }
        $use = Auth::user()->id;
        $olddata = DB::select("SELECT * from bdolds where user_id = '$use'");
        $regdr =  str_replace("/", "-", "$request->regd");
        $data = $request->validate([
            'certificate_no' => '',
            'certificate_image' => '',
            'cnic' => '',
            'phone' => '',
            'remarks' => '',
        ]);
        if ($request->checkdisable == 'notdisabled') {
            if ($request->hasFile('certifile')) {
                $file = time() . $request->file('certifile')->getClientOriginalName();
                $extension = pathinfo($file, PATHINFO_EXTENSION);
                $destinationPath = 'thqdate/';
                $file = $request->hasFile('certifile');
                $fileName = uniqid() . '_' . $request['cnic_notdis'] . '_notdisabled' . '.' . $extension;
                $request->file('certifile')->move(public_path('/thqdata'), $fileName);
                $data['certificate_image'] =  $fileName;
            } elseif (request()->image != '') {
                $myimg = $request->image;
                $destinationPath = "thqdata/";
                $web_capture_part = explode(";base64,", $myimg);
                $image_type_aux = explode("image/", $web_capture_part[0]);
                $image_type = $image_type_aux[1];
                $image_base643 = base64_decode($web_capture_part[1]);
                $myimgName = uniqid() . '_' . $request['cnic_notdis'] . '_notdisabled' . '.png';
                $image_base64 = base64_decode($web_capture_part[1]);
                $myimgName = uniqid() . '_' . $request['cnic_notdis'] . '_notdisabled' . '.png';
                $file = $destinationPath . $myimgName;
                file_put_contents($file, $image_base64);
                $data['certificate_image'] = $myimgName;
            }
        } else {
            if ($request->hasFile('certifile')) {
                $file = time() . $request->file('certifile')->getClientOriginalName();
                $extension = pathinfo($file, PATHINFO_EXTENSION);
                $destinationPath = 'thqdate/';
                $file = $request->hasFile('certifile');
                $fileName = 'PCRDP-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request->regn . '.' . $extension;
                $request->file('certifile')->move(public_path('/thqdata'), $fileName);
                $data['certificate_image'] =  $fileName;
            } elseif (request()->image != '') {
                $myimg = $request->image;
                $destinationPath = "thqdata/";
                $web_capture_part = explode(";base64,", $myimg);
                $image_type_aux = explode("image/", $web_capture_part[0]);
                $image_type = $image_type_aux[1];
                $image_base643 = base64_decode($web_capture_part[1]);
                $myimgName = uniqid() . '.png';
                $image_base64 = base64_decode($web_capture_part[1]);
                $myimgName = $request['regnum'] . '-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request['regn'] . '.png';
                $file = $destinationPath . $myimgName;
                file_put_contents($file, $image_base64);
                $data['certificate_image'] = $myimgName;
            }
        }
        foreach ($olddata as $old) {
            $provice = $old->province;
            $district = $old->district;
            $board = $old->board;
        }
        if ($request->checkdisable == 'notdisabled') {
            THQ::insert([
                'certificate_no' => '',
                'certificate_image' => $data['certificate_image'],
                'phone' => $request['phone_notdis'],
                'cnic' => $request['cnic_notdis'],
                'user_id' => $use,
                'province' => $provice,
                'board' => $board,
                'district' => $district,
                'remarks' => $request['remarks_notdis'],
            ]);
        } else {
            THQ::insert([
                'certificate_no' => $request['regnum'] . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
                'certificate_image' => $data['certificate_image'],
                'regn' => $request['regn'],
                'phone' => $data['phone'],
                'cnic' => $data['cnic'],
                'user_id' => $use,
                'province' => $provice,
                'board' => $board,
                'district' => $district,
                'remarks' => $data['remarks'],
            ]);
        }
        return view('qavendor.filesentrydashboard');
    }
    // opt
    public function getsd(Request $request)
    {
        $data['causes'] = Cause::where("type_id", $request->type_id)
            ->get(["name_id", "id"]);
        return response()->json($data);
    }
    // opt
    public function gettype(Request $request)
    {
        $data['natures'] = Nature::where("type_id", $request->type_id)
            ->get(["name_id", "id"]);
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\THQ  $tHQ
     * @return \Illuminate\Http\Response
     */
    public function show(THQ $tHQ)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\THQ  $tHQ
     * @return \Illuminate\Http\Response
     */
    public function edit(THQ $tHQ)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTHQRequest  $request
     * @param  \App\Models\THQ  $tHQ
     * @return \Illuminate\Http\Response
     */
    // opt
    public function update(Request $request, $id)
    {
        $use = Auth::user()->id;
        if (auth()->user()->hasrole('thqswo')) {
            $provice = Auth::user()->province;
            $district = Auth::user()->district;
            $board = Auth::user()->board;
        } else {
            $olddata = DB::select("SELECT * from bdolds where user_id = '$use'");
            foreach ($olddata as $old) {
                $provice = $old->province;
                $district = $old->district;
                $board = $old->board;
            }
        }
        if ($request->checkdisable == 'notdisabled') {
            $regdr =  str_replace("/", "-", "$request->regd");
            $data = $request->validate([
                'certificate_no' => '',
                'certificate_image' => '',
                'cnic' => '',
                'phone' => '',
                'remarks' => '',
            ]);
            if ($request->hasFile('certifile')) {
                $image_path = public_path('/thqdata/' . $request->oldcert);
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
                $file = time() . $request->file('certifile')->getClientOriginalName();
                $extension = pathinfo($file, PATHINFO_EXTENSION);
                $destinationPath = 'thqdate/';
                $file = $request->hasFile('certifile');
                $fileName = uniqid() . '_' . $request['cnic_notdis'] . '_notdisabled' . '.' . $extension;
                $request->file('certifile')->move(public_path('/thqdata'), $fileName);
                $data['certificate_image'] =  $fileName;
            } elseif (request()->image != '') {
                $image_path = public_path('/thqdata/' . $request->oldcert);
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
                $myimg = $request->image;
                $destinationPath = "thqdata/";
                $web_capture_part = explode(";base64,", $myimg);
                $image_type_aux = explode("image/", $web_capture_part[0]);
                $image_type = $image_type_aux[1];
                $image_base643 = base64_decode($web_capture_part[1]);
                $myimgName = uniqid() . '_' . $request['cnic_notdis'] . '_notdisabled' . '.png';
                $image_base64 = base64_decode($web_capture_part[1]);
                $myimgName = uniqid() . '_' . $request['cnic_notdis'] . '_notdisabled' . '.png';
                $file = $destinationPath . $myimgName;
                file_put_contents($file, $image_base64);
                $data['certificate_image'] = $myimgName;
            } else {
                $data['certificate_image'] = $request->oldcert;
            }
            THQ::updateOrCreate(['cnic'   => $request['cnic_notdis'],], [
                'certificate_no' => $request['cnic_notdis'] . '_notdisabled',
                'certificate_image' => $data['certificate_image'],
                'phone' => $request['phone_notdis'],
                'cnic' => $request['cnic_notdis'],
                'user_id' => $use,
                'province' => $provice,
                'board' => $board,
                'district' => $district,
                'remarks' => $request['remarks_notdis'],
            ]);
        } else {
            $regdr =  str_replace("/", "-", "$request->regd");
            $data = $request->validate([
                'certificate_no' => '',
                'certificate_image' => '',
                'cnic' => '',
                'phone' => '',
                'remarks' => '',
                'regdt' => 'required',
                'regb' => 'required',
                'regd' => 'required',
                'regn' => 'required',
            ]);

            if ($request->hasFile('certifile')) {
                $image_path = public_path('/thqdata/' . $request->oldcert);
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
                $file = time() . $request->file('certifile')->getClientOriginalName();
                $extension = pathinfo($file, PATHINFO_EXTENSION);
                $destinationPath = 'thqdata/';
                $file = $request->hasFile('certifile');
                $fileName = 'PCRDP-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request->regn . '.' . $extension;
                $request->file('certifile')->move(public_path('/thqdata'), $fileName);
                $data['certificate_image'] =  $fileName;
            } elseif (request()->image != '') {
                $image_path = public_path('/thqdata/' . $request->oldcert);
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
                $myimg = $request->image;
                $destinationPath = "thqdata/";
                $web_capture_part = explode(";base64,", $myimg);
                $image_type_aux = explode("image/", $web_capture_part[0]);
                $image_type = $image_type_aux[1];
                $image_base643 = base64_decode($web_capture_part[1]);
                $myimgName = uniqid() . '.png';
                $image_base64 = base64_decode($web_capture_part[1]);
                $myimgName = $request['regnum'] . '-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request['regn'] . '.png';
                $file = $destinationPath . $myimgName;
                file_put_contents($file, $image_base64);
                $data['certificate_image'] = $myimgName;
            } else {
                $data['certificate_image'] = $request->oldcert;
            }
            THQ::updateOrCreate(['cnic'   => $data['cnic'],], [
                'certificate_no' => $request['regnum'] . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],
                'certificate_image' => $data['certificate_image'],
                'phone' => $data['phone'],
                'cnic' => $data['cnic'],
                'user_id' => $use,
                'province' => $provice,
                'board' => $board,
                'district' => $district,
                'remarks' => $data['remarks'],
            ]);
        }
        return redirect('/archivethqs');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\THQ  $tHQ
     * @return \Illuminate\Http\Response
     */
    // opt
    public function thqswo()
    {
        return view('THQ.thqdashboard');
    }
    // opt
    public function storethq(Request $request)

    {
        $use = Auth::user()->id;
        $olddata = DB::select("SELECT * from bdolds where user_id = '$use'");
        $regdr =  str_replace("/", "-", "$request->regd");
        $data = $request->validate([
            'certificate_no' => '',
            'certificate_image' => '',
            'cnic' => '',
            'phone' => '',
            'remarks' => '',
        ]);

        if ($request->hasFile('certifile')) {
            $file = time() . $request->file('certifile')->getClientOriginalName();
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            $destinationPath = 'thqdate/';
            $file = $request->hasFile('certifile');
            $fileName = 'PCRDP-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request->regn . '.' . $extension;
            $request->file('certifile')->move(public_path('/thqdata'), $fileName);
            $data['certificate_image'] =  $fileName;
        } elseif (request()->image != '') {
            $myimg = $request->image;

            $destinationPath = "thqdata/";

            $web_capture_part = explode(";base64,", $myimg);

            $image_type_aux = explode("image/", $web_capture_part[0]);

            $image_type = $image_type_aux[1];

            $image_base643 = base64_decode($web_capture_part[1]);

            $myimgName = uniqid() . '.png';

            $image_base64 = base64_decode($web_capture_part[1]);

            $myimgName = $request['regnum'] . '-' . $request['regdt'] . '-' . $regdr . '-' . $request['regb'] . '-PB-' . $request['regn'] . '.png';

            $file = $destinationPath . $myimgName;

            file_put_contents($file, $image_base64);

            $data['certificate_image'] = $myimgName;
        }

        foreach ($olddata as $old) {

            $provice = $old->province;

            $district = $old->district;

            $board = $old->board;
        }

        THQ::insert([

            'certificate_no' => $request['regnum'] . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'],

            'certificate_image' => $data['certificate_image'],

            'phone' => $data['phone'],

            'cnic' => $data['cnic'],

            'user_id' => $use,

            'province' => $provice,

            'board' => $board,

            'district' => $district,

            'remarks' => $data['remarks'],
        ]);

        return view('THQ.thqdashboard', compact('use', 'olddata', 'regdr'));
    }
    // opt
    public function thqdata()

    {
        $thq = DB::SELECT("SELECT * FROM pthq_files");
        $district = Bdistrict::select('id', 'name')->get();
        $tehsil = Mboard::select('id', 'name')->get();
        return view('THQ.thqshowdashboard', compact('thq', 'district', 'tehsil'));
    }
     // nw function for  divisional thq data
     public function Divisionthqdata()
     {
         // Retrieve the user's division and map it to associated district IDs
         $user_division = Auth::user()->division;
         $division_districts = '';

         // Map the user's division to its associated district IDs
         switch ($user_division) {
             case 1:
                 $division_districts = "('3','4','28')";
                 break;
             case 2:
                 $division_districts = "('10','11','12','20','24','34')";
                 break;
             case 3:
                 $division_districts = "('30','14','6','2')";
                 break;
             case 4:
                 $division_districts = "('8','18','23','29')";
                 break;
             case 5:
                 $division_districts = "('1','15','25','33')";
                 break;
             case 6:
                 $division_districts = "('31','27','26')";
                 break;
             case 7:
                 $division_districts = "('9','7','35','13')";
                 break;
             case 8:
                 $division_districts = "('22','19','16','36')";
                 break;
             case 9:
                 $division_districts = "('32','17','21','5')";
                 break;
             default:
                 $division_districts = "('0')";
                 break;
         }

         // Fetch THQ files filtered by the user's districts
         $thq = DB::select("
             SELECT *
             FROM pthq_files
             WHERE district IN $division_districts
         ");

         // Fetch all districts and tehsils for display
         $district = Bdistrict::select('id', 'name')->get();
         $tehsil = Mboard::select('id', 'name')->get();

         return view('THQ.thqshowdashboard', compact('thq', 'district', 'tehsil'));
     }
}
