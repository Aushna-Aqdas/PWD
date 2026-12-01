<?php

namespace App\Http\Controllers;

use App\Models\Brideinfo;
use App\Http\Requests\StoreBrideinfoRequest;
use App\Http\Requests\UpdateBrideinfoRequest;
use App\Models\Groominfo;
use App\Models\Brideparent;
use App\Models\Groomparent;
use App\Models\Attachment;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;



class BrideinfoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function addguest()
    {
        return view('user.addguest');

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

     public function showform()
    {

        $id = Auth::user()->id;

        $data = DB::SELECT("SELECT * from brideinfos
        left join brideparents on brideinfos.user_id = brideparents.user_id
        left join groominfos on brideinfos.user_id = groominfos.user_id
        left join groomparents on brideinfos.user_id = groomparents.user_id
        left join attachments on brideinfos.user_id = attachments.user_id

        where brideinfos.user_id = $id;


        ");

        return view('user.showform',compact('data'));

    }


    public function form()
    {

        $id = AUTH::USER()->id;

        $Brideinfo = Brideinfo::where('user_id', $id)->exists();
        $Brideparent = Brideparent::where('user_id', $id)->exists();
        $Groominfo = Groominfo::where('user_id', $id)->exists();
        $Groomparent = Groomparent::where('user_id', $id)->exists();
        $Attachment = Attachment::where('user_id', $id)->exists();
        $check = DB::SELECT("SELECT confirmation from brideinfos where confirmation is not NULL and user_id = '$id'");


        // if ($Brideinfo && $Brideparent && $Groominfo && $Groomparent && $Attachment  && $check) {


        //     return redirect()->route('user.showform');
        // }

        // else {
            return view('registrationform');
        // }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBrideinfoRequest  $request
     * @return \Illuminate\Http\Response
     */

     public function tracking()
     {

     $id = Auth::user()->id;

     try{

     $in = DB::select("SELECT confirmation from brideinfos where user_id = '$id' and confirmation is not NULL")[0]->confirmation;

         $gotoswd = DB::select("SELECT concern from tvc_committees where user_id = '$id' and concern = 'Verified'");

        //  $d = '';

        $gotodd = DB::select("SELECT concern from psc_meetings where user_id = '$id' and concern = 'Verified'");

        // $gotodd = '';

  $gotodonor= '';

  $gotopayment= '';
 //  dd($gotopayment);

 $orderplace= '';

  $outfordelivery= '';

 // dd($orderplace);

 //  $op = $orderplace[0]->pickup;

 //  $delivery = $orderplace[0]->delivery;

 //   dd($delivery);

  $delivery= '';






 }catch (\Exception $ex) {
        $in = 0;


   }
   if (empty($in) ){

     $a = 0;
     $gotoswd = '';

 }

 else {

     $a = 1;

 }

 if (empty($gotoswd )){

     $b = 0;
     $gotodd = '';
 }

 else {

     $b = 1;

 }

 if (empty($gotodd )){

     $c = 0;
     $gotodonor='';
 }

 else {

     $c = 1;

 }

 if (empty($gotodonor)){

     $d = 0;
     $gotopayment ='';

 }

 else {

     $d = 1;

 }


 if (empty($gotopayment)){

     $e = 0;
     $orderplace ='';

 }

 else {

     $e = 1;

 }

 if (empty($orderplace)){

     $f = 0;
     $outfordelivery ='';
 }

 else {

     $f = 1;

 }

 if (empty($outfordelivery)){

     $g = 0;
     $delivery ='';
 }

 else {

     $g = 1;

 }


 if (empty($delivery)){

     $h = 0;

 }

 else {

     $h = 1;

 }


     return view('user.tracking')->with(compact('a','b','c','d','e','f','g','h','in','gotoswd','gotodonor','gotopayment','orderplace'));


 }


public function storecheck(Request $request)

{

    // dd($request->length, $request->width);

    $check = $request->validate([

        'confirmation' => '',
        'user_id' => '',
        'length' => '',
        'width' => '',
        'source' => '',



    ]);

    $check ['user_id'] = Auth::user()->id;

    $check ['length'] = $request->length;
    $check ['width'] = $request->width;

    if($request->width <= '415'){

        $check ['source'] = 'App';
    }
    else{
        $check ['source'] = 'Web';
    }


    // dd($check);

    $currentBrideInfo = Brideinfo::where('user_id', $check['user_id'])->first();
if ($currentBrideInfo && $currentBrideInfo->confirmation == 1) {
    $check['confirmation'] = $currentBrideInfo->confirmation + 1;
}
$att =  Attachment::where('user_id', $check['user_id'])->first();
if (empty($att)) {

        return redirect()->back()->with('error', 'No attachment found for the given user ID.');
    }


    Brideinfo::updateOrCreate(
        ['user_id' => $check['user_id']],
        $check
    );


    $role = Auth::user()->role;
    $user = Auth::user()->id;


    if(Auth::user()->role == 'User'){
       $datanum = DB::select("SELECT phoneno from users where id = $user ")[0]->phoneno;



     $securityKey    = config('services.messagepitb.securityKey');

     $dataNumber     = $datanum;


 $smsText = 'آپ کی درخواست پنجاب دِهـى رانى پروگرام میں جمع ہو چکی ہے۔ مزید معلومات کے لیے cmp.punjab.gov.pk اس لنک پر کلک کر کے آپ اپنے قومی شناختی کارڈ اور پاسورڈ کے ذریعے اپنی درخواست کو ٹریک کر سکتے ہیں۔';

 // Your Account SID and Auth Token from twilio.com/console
     $model  = array(
         'phone_no'	=> $dataNumber,
         'sms_text'	=> $smsText,
         'sec_key'	=> $securityKey,
         'sms_language'	=>'urdu'
     );


     $post_string    = http_build_query($model);

     $url    = config('services.messagepitb.url');

     $ch     = curl_init();// or die("Cannot init");
     curl_setopt($ch, CURLOPT_URL, $url);
     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
     curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
     curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
     curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: '.strlen($post_string)) );

     $curl_response= curl_exec($ch);
     $gr =$curl_response;
     $res_txt = json_decode($gr);


   }


    return redirect()->route('user.showform');


}

     public function storeinfo(Request $request)
{

    $step = $request->input('step');

    switch ($step) {
        case 1:
            // Validate and process data for step 1
            $bride = $request->validate([
                'user_id' => '',
                'bride_name' => 'required|string|max:255',
                'bride_cnic' => 'required|string|size:13',
                'bridedob' => 'required',
                'religion' => 'required',
                'bage' => 'required',
                'bqualification'=>'',
                'selectone'=>'required',
                'place'=>'required',
                'nationality'=>'required',

            ]);

            Brideinfo::updateOrCreate(
                ['user_id' => $bride['user_id']],
                $bride
            );
            break;

        case 2:
            // Validate and process data for step 2
            $brideparent = $request->validate([
                'user_id' => '',
                'guardian_type' => 'required',
                'bride_father_name' => '',
                'bride_father_cnic' => '',
                'bride_mother_name'=>'',
                'bride_guardian_name'=>'',
                'bride_mother_cnic'=> '',
                'bride_guardian_cnic'=> '',
                'brelation'=> '',
                'bcontact'=> 'required',
                'bsource'=> '',
                'bincome'=> '',
                'braddress'=> 'required',
                'bpaddress'=> 'required',
            ]);

            Brideparent::updateOrCreate(
                ['user_id' => $brideparent['user_id']],
                $brideparent
            );

            break;

            case 3:
                // Validate and process data for step 2
                $groom = $request->validate([
                    'user_id' => '',
                    'groom_name' => 'required|string|max:255',
                    'groom_cnic' => 'required|string|max:15',
                    'groomdob'=>'required',
                    'gage'=>'required',
                    'gqualification'=> 'required',
                ]);

                Groominfo::updateOrCreate(
                    ['user_id' => $groom['user_id']],
                    $groom
                );

                break;

                case 4:
                    // Validate and process data for step 2
                    $groomparent = $request->validate([
                        'user_id' => '',
                        'groom_guardian_type' => '',
                        'groom_father_name' => '',
                        'groom_father_cnic' => '',
                        'groom_mother_name'=>'',
                        'groom_guardian_name'=>'',
                        'groom_mother_cnic'=> '',
                        'groom_guardian_cnic'=> '',
                        'grelation'=> '',
                        'gcontact'=> 'required',
                        'gsource'=> '',
                        'gincome'=> '',
                        'graddress'=> 'required',
                        'gpaddress'=> 'required',
                    ]);

                    Groomparent::updateOrCreate(
                        ['user_id' => $groomparent['user_id']],
                        $groomparent
                    );


                    break;

                    case 5:
                              $groomGuardianType = Groomparent::where('user_id', $request->user_id)
                                    ->pluck('groom_guardian_type')
                                    ->first();

                                if ($groomGuardianType == 'Father') {
                                    $attach = $request->validate([
              'groomfathercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:groomfathercnic1',
                                'groomfathercnic1' => 'nullable|required_without:groomfathercnic',
                                  'groomfathercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:groomfathercnicback1',
                                'groomfathercnicback1' => 'nullable|required_without:groomfathercnicback',
                                   ]);
        } elseif ($groomGuardianType == 'Mother') {
            $attach = $request->validate([
             'groommothercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:groommothercnic1',
                                'groommothercnic1' => 'nullable|required_without:groommothercnic',
                                  'groommothercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:groommothercnicback1',
                                'groommothercnicback1' => 'nullable|required_without:groommothercnicback',
                                   ]);
        } elseif($groomGuardianType == 'Guardian') {
            $attach = $request->validate([
            // Logic for other types or default case
              'groomguardiancnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:groomguardiancnic1',
                                'groomguardiancnic1' => 'nullable|required_without:groomguardiancnic',
                                  'groomguardiancnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:groomguardiancnicback1',
                                'groomguardiancnicback1' => 'nullable|required_without:groomguardiancnicback',
                                   ]);
        }
        $GuardianType =  Brideparent::where('user_id', $request->user_id)
                                    ->pluck('guardian_type')
                                    ->first();

                                if ($GuardianType == 'Father') {
                                    $attach = $request->validate([
              'bridefathercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:bridefathercnic1',
                                'bridefathercnic1' => 'nullable|required_without:bridefathercnic',
                                  'bridefathercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:bridefathercnicback1',
                                'bridefathercnicback1' => 'nullable|required_without:bridefathercnicback',
                                   ]);
        } elseif ($GuardianType == 'Mother') {
            $attach = $request->validate([
             'bridemothercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:bridemothercnic1',
                                'bridemothercnic1' => 'nullable|required_without:bridemothercnic',
                                  'bridemothercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:bridemothercnicback1',
                                'bridemothercnicback1' => 'nullable|required_without:bridemothercnicback',
                                   ]);
        } elseif($GuardianType == 'Guardian') {
            $attach = $request->validate([
            // Logic for other types or default case
              'brideguardiancnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:brideguardiancnic1',
                                'brideguardiancnic1' => 'nullable|required_without:brideguardiancnic',
                                  'brideguardiancnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048|required_without:brideguardiancnicback1',
                                'brideguardiancnicback1' => 'nullable|required_without:brideguardiancnicback',
                                   ]);
        }
                        // Validate and process data for step 2
                        $attach = $request->validate([
                            'user_id' => 'required|integer', // Ensure user_id is required and an integer
                            'bride_profile' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'bridecnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'bridecnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'bridefathercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'bridemothercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'brideguardiancnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'bridefathercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'bridemothercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'brideguardiancnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groom_profile' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groomcnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groomfathercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groommothercnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groomguardiancnic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groomcnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groomfathercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groommothercnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'groomguardiancnicback' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'disable' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'deathcerti' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                            'nikkah' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
                        ]);

                        // Define an array of fields that need file handling
                        $fields = [
                            'bride_profile',
                            'bridecnic',
                            'bridecnicback',
                            'bridefathercnic',
                            'bridemothercnic',
                            'brideguardiancnic',
                            'bridefathercnicback',
                            'bridemothercnicback',
                            'brideguardiancnicback',
                            'groom_profile',
                            'groomcnic',
                            'groomfathercnic',
                            'groommothercnic',
                            'groomguardiancnic',
                            'groomcnicback',
                            'groomfathercnicback',
                            'groommothercnicback',
                            'groomguardiancnicback',
                            'disable',
                            'deathcerti',
                            'nikkah',
                        ];

                        $uId = $attach['user_id'];

                        // Handle file uploads
                        foreach ($fields as $field) {
                            if ($request->hasFile($field)) {
                                // Get the uploaded file
                                $file = $request->file($field);

                                // Generate a unique file name with timestamp, user ID, and field name
                                $fileName = time() . '_' . $uId . '_' . $field . '.' . $file->getClientOriginalExtension();

                                // Move the file to the public directory under 'pics'
                                $file->move(public_path('/pics/'), $fileName);

                                // Store the file name in the $attach array
                                $attach[$field] = $fileName;
                            } else {
                                // If no file is uploaded, check for a fallback input with a '1' suffix
                                // Use 'null' as a default value if no fallback is provided
                                $attach[$field] = $request->input($field . '1', null);
                            }
                        }

                        // Return a response

                        Attachment::updateOrCreate(
                            ['user_id' => $attach['user_id']],
                            $attach
                        );

                        break;


        default:
            return response()->json(['message' => 'Invalid step'], 400);
    }

    // Store or update the data in the database for each step as needed


    return response()->json(['message' => 'Data for step ' . $step . ' saved successfully'], 200);


}


    public function viewlodgecomplaint(Request $request)
    {
        // dd('working');
        $district = DB::SELECT("SELECT * from districts");
        $user = Auth::user()->id;
        $userId = DB::select("SELECT * from users where id = $user");
        // dd($userId);

        $client = new \GuzzleHttp\Client();
        $system = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/systems',  [
            'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            ],
        ]);
        $pwds3 = json_decode($system->getBody());
        $system = $pwds3->systems;

        return view('user.viewlodgecomplaint', compact('district', 'userId','system'));
    }
    public function faq(Request $request)
    {

        return view('user.faq');
    }

    public function storeComplain(Request $request)
   {

       $data = $request->validate([
               'users_id' => '',
               'name' => '',
               'phoneno' => '',
               'complaint_type' => '',
               'cnic'=>'',
               'category'=>'',
               'subcategory'=>'',
               'district'=>'',
               'system' => '',
               'source' => '',
               'app_source' => '',
               'app_data' => '',
               'noc'=>'',
               'complaint_details'=>'',
               'complaint_audio' => '',
               'complaint_video' => '',
               'complain_pic' => '',
               'complaint_file' => '',
               'reg_date'=> '',
               'status'=>'',
       ]);

       if ($request->has('complaint_file')) {
           $fileName = rand().time(). '_complaint_file' . '.png';
           $data['complaint_file'] = $fileName;
           $uploadedFile = $request->file('complaint_file')[0]; // Access the first element of the array
                       // Check if a file was uploaded
           if ($uploadedFile) {
               $base64image = 'data:' . $uploadedFile->getMimeType() . ';base64,' . base64_encode(file_get_contents($uploadedFile->getPathname()));
               // dd($base64image);
           } else {
               // Handle the case where no file was uploaded
               $base64image = null;
           }
           // $base64image = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
           $data['complaint_file'] = $fileName;
           $data['base64complaint_file'] = $base64image;
       }
       else{
           $data['complaint_file'] = null;
           $data['base64complaint_file'] = null;
       }

       // Create an array with the complaint data
       $complainData = [
           'users_id' => $request->users_id,
           'name' => $request->name,
           'cnic' => $request->cnic,
           'phoneno' => $request->phoneno,
           'complaint_type' => $request->complaint_type,
           'category' => $request->category,
           'subcategory' => $request->subcategory,
           'district' => $request->district,
           'system' => $request->system,
           'source' => $request->source,
           'app_source' => $request->app_source,
           'app_data' => $request->app_data,
           'complaint_details' => $request->complaint_details,
           'complaint_audio' => $request->complaint_audio,
           'complaint_video' => $request->complaint_video,
           'complain_pic' => $request->complain_pic,
           'complaint_file' => $data['complaint_file'],
           'base64complaint_file' => $data['base64complaint_file'],
           'reg_date' => $request->reg_date,
           'status' => $request->status
       ];

       // Make an HTTP POST request to the API endpoint
       $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/cmp-complains', $complainData);
       // Check if the request was successful
       if ($response->successful()) {
           // Redirect or return a response, depending on your needs
           return redirect('/lodgecomplaint')->with('success','Complaint Submitted Successfully.');
       } else {
            // If API request failed, retrieve error message from API response body
            $errorMessage = $response->body(); // Directly accessing the response body
            return redirect()->back()->with('error',$errorMessage);
       }

   }

        public function cmpcomplainthistory()
        {
            $data['cnic'] = Auth::user()->cnic;
            // dd($data);
            $data = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/complaint-history',$data);
            $data = json_decode($data->body())->complaint;
            // dd($data);
            return view('user.cmpcomplainthistory', compact('data'));
        }

        public function cmpcomplainviewdetails($id)
        {
            $district = DB::SELECT("SELECT * from districts");
            $data = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/view-complaints/'.$id,);
            $data = json_decode($data->body())->complaint;
            // dd($data);
            $client = new \GuzzleHttp\Client();
              $system = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/systems',  [
                'headers' => [
                  'Accept' => 'application/json',
                  'Content-Type' => 'application/json',
                ],
              ]);
              $pwds5 = json_decode($system->getBody());
            //   dd($pwds5);
              $system = $pwds5->systems;

            return view('user.cmpcomplainviewdetails', compact('district','data','system'));
        }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Brideinfo  $brideinfo
     * @return \Illuminate\Http\Response
     */
    public function show(Brideinfo $brideinfo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Brideinfo  $brideinfo
     * @return \Illuminate\Http\Response
     */
    public function edit(Brideinfo $brideinfo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBrideinfoRequest  $request
     * @param  \App\Models\Brideinfo  $brideinfo
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBrideinfoRequest $request, Brideinfo $brideinfo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Brideinfo  $brideinfo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brideinfo $brideinfo)
    {
        //
    }
}
