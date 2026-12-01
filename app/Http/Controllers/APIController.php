<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Services\AdwcApiService;
use App\Services\ApplicationService;
use App\Services\BispPmtService;
use Illuminate\Support\Facades\Log;
// use DB;
use Auth;
use App\Models\Pwdpinfo;
use App\Models\ApiClient;
use App\Models\Pwdpfile;
use App\Models\Type;
use App\Models\District;
use App\Models\User;
use App\Models\Concession;
use GuzzleHttp\Client;
use App\Models\Pcrdpno;
use App\Models\Assessmentreport;
use \DateTime;
use Illuminate\Support\Facades\Redirect;
class APIController extends Controller
{
protected $adwcApiService;

    public function __construct()
    {
        $this->adwcApiService = new AdwcApiService();
    }

    public function testapi()
    {

         $client = new Client();
         $response = $client->request('POST','http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [

            'headers' => [
              'Accept' => 'application/json',
              'Content-Type' => 'application/json',
            ],
          ]);
      $da =json_decode($response->getBody(), true);

      $dateString = $da['tokenExpiry'];
      $dateTime = new DateTime($dateString);

      // Format the date and time as per your requirement
      $dateex = $dateTime->format('Y-m-d H:i:s');
    //   $time = $dateTime->format('H:i:s');
        //   dd($date);



        $autho = $da['token'];

        $client1 = new Client();

        $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC=3340104958611';

        // $autho = $da['token'];

        $headers = [
          'Authorization' => 'Bearer '.$autho,
          'Content-Type' => 'application/json',
        ];


        $response1 = $client1->post($url, [
            'headers' => $headers,
         ]);
         $pmt =json_decode($response1->getBody(), true);
         dd($pmt);
    }
//     public function index()
//     {
//         //
//       $securityKey    = config('services.messagepitb.securityKey');
//        $data_number = '03170079997';
//        $date = '2024-10-08';
//        $of = 'Community Development Office 3-MPA Road Abasia Khairpur Tamewali';
//      $msg = 'معزز صارف! آپ کا وزیر اعلیٰ پنجاب مریم نواز شریف ہمت کارڈ جاری ہو گیا ہے۔ اپنا کارڈ سوشل ویلفیئر تحصیل آفس '.$of.' سے '.$date.' کو حاصل کریں۔ اپنا شناختی کارڈ اور رجسٹرڈ موبائیل نمبر ساتھ مزید معلومات کیلئے ہیلپ لائن 1312 پر رابطہ کریں۔ شکریہ۔
// لائیں۔';
//       $model  = array(
//                 'phone_no'  => $data_number,
//                 'sms_text'  => $msg,
//                 'sec_key'   => $securityKey,
//                 'sms_language'  =>'english'
//             );


//            $post_string    = http_build_query($model);

//       $url    = config('services.messagepitb.url');

//       $ch     = curl_init();// or die("Cannot init");
//       curl_setopt($ch, CURLOPT_URL, $url);
//       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//       curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
//       curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//       curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
//       curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
//       curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: '.strlen($post_string)) );

//       $curl_response= curl_exec($ch);
//       $gr =$curl_response;
//       // dd($gr);
//       $res_txt = json_decode($gr);
//             dd($url,$res_txt,$securityKey);
//        return response()->json([



//                     'data' =>$curl_response,

//                 ], 200);

//     }


public function index()
{
    $securityKey = config('services.messagepitb.securityKey');
    $data_number = '03170079997';
    $date = '2024-10-08';
    $of = 'Community Development Office 3-MPA Road Abasia Khairpur Tamewali';
    $msg = 'معزز صارف! آپ کا وزیر اعلیٰ پنجاب مریم نواز شریف ہمت کارڈ جاری ہو گیا ہے۔ اپنا کارڈ سوشل ویلفیئر تحصیل آفس ' . $of . ' سے ' . $date . ' کو حاصل کریں۔ اپنا شناختی کارڈ اور رجسٹرڈ موبائیل نمبر ساتھ لائیں۔ مزید معلومات کیلئے ہیلپ لائن 1312 پر رابطہ کریں۔ شکریہ۔';

    $model = [
        'phone_no' => $data_number,
        'sms_text' => $msg,
        'sec_key' => $securityKey,
        'sms_language' => 'english'
    ];

    // Insert the SMS log with 'pending' status
    DB::table('sms_logs')->insert([
        'phone_no' => $data_number,
        'message' => $msg,
        'status' => 'pending',
        'error' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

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

    // Identify the record to update using phone_no and created_at
    $recordIdentifier = [
        'phone_no' => $data_number,
        'created_at' => DB::table('sms_logs')
            ->where('phone_no', $data_number)
            ->where('message', $msg)
            ->orderBy('created_at', 'desc')
            ->value('created_at'),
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
 dd($url,$res_txt,$securityKey);
    return response()->json([
        'data' => $curl_response,
    ], 200);
}

    //
    public function cnicrole($ageFrom,$ageTo){
    	ini_set('max_execution_time', 380);
  $data =  User::
  // whereBetween('id', [$ageFrom, $ageTo])

 // ->
 whereNotIn('cnic',function($query) {

   $query->select('cnic')->from('new_table');

})
 ->get();
 dd($data,$ageFrom,$ageTo);
   foreach($data as $key => $user){
    if(!empty($user->getRoleNames())){

 foreach($user->getRoleNames() as  $v){

      $arr=[
                "cnic"=>$user->cnic,
                "role"=>$v,

            ];

      $d =  DB::table('new_table')->insert($arr);

     print_r($d);
}}
 }



    }

    public function pspadata ($f,$t){
           ini_set('max_execution_time', 380);
  $data =  DB::select("SELECT cnic from new_table where id between '$f' and '$t' and role = 'user'");
 foreach($data as $key => $user){
$da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [

"Security_Key" => "5b32061159b30e12aa309052ae870e11",
"CNIC" =>  $user->cnic
])->json();
echo "<pre>";
print_r($da);
// var_dump($da,$user->cnic);
            if($da['StatusCode'] == '002'){





                $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard from pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id where cnic ='$user->cnic'");
                // dd($pwd[0]->id);

                if(empty($pwd) || $pwd == '[]'){
                  $concession = new Concession();




                  $concession->pwdpinfos_id='1';

                 $concession->pcrdp='';

                  $concession->cnic=$da['Details']['CNIC'];

                  $concession->servicename=$da['Details']['ServiceName'];

                 $concession->status='Active';

                 $concession->fundtype=$da['Details']['BenefitType'];

                 $concession->fund=$da['Details']['BenefitAmount'];

                 $concession->applied_date=$da['Details']['RegistrationDate'];

                 $concession->validtill_date=$da['Details']['ServiceValidTillDate'];

                 $concession->frequency=$da['Details']['ServiceValidTillDate'];

                 $concession->adistrict=$da['Details']['District'];
 $concession->aboard='';



               $concession->save();
                }else{
                 $concession = new Concession();




                 $concession->pwdpinfos_id=$pwd[0]->id;

                $concession->pcrdp=$pwd[0]->regnum;

                 $concession->cnic=$da['Details']['CNIC'];

                 $concession->servicename=$da['Details']['ServiceName'];

                $concession->status='Active';

                $concession->fundtype=$da['Details']['BenefitType'];

                $concession->fund=$da['Details']['BenefitAmount'];

                $concession->applied_date=$da['Details']['RegistrationDate'];

                $concession->validtill_date=$da['Details']['ServiceValidTillDate'];

                $concession->frequency=$da['Details']['ServiceValidTillDate'];

                $concession->adistrict=$da['Details']['District'];
$concession->aboard=$pwd[0]->aboard;



              $concession->save();
                }
// dd($concession);
            }



sleep(1);
 }
   dd($data);
    }

  public function pspada(){

// $da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [

// "Security_Key" => "5b32061159b30e12aa309052ae870e11",
// "CNIC" => "3820267670311"
// ])->json();

//     dd($da);

ini_set('max_execution_time', 380);
    $data =  User::

    whereNotIn('cnic',function($query) {

   $query->select('cnic')->from('concessions');

})->get();


 foreach($data as $key => $user){
    if(!empty($user->getRoleNames())){

 foreach($user->getRoleNames() as  $v){


    if($v == 'user'){

$da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [

"Security_Key" => "5b32061159b30e12aa309052ae870e11",
"CNIC" =>  $user->cnic
])->json();
print_r($da,$user->cnic);
            if($da['StatusCode'] == '002'){





                $pwd = DB::select("SELECT pwdpinfos.id, regnum,aboard from pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id where cnic ='$user->cnic'");
                // dd($pwd[0]->id);

                if(empty($pwd) || $pwd == '[]'){
                  $concession = new Concession();




                  $concession->pwdpinfos_id='1';

                 $concession->pcrdp='';

                  $concession->cnic=$da['Details']['CNIC'];

                  $concession->servicename=$da['Details']['ServiceName'];

                 $concession->status='Active';

                 $concession->fundtype=$da['Details']['BenefitType'];

                 $concession->fund=$da['Details']['BenefitAmount'];

                 $concession->applied_date=$da['Details']['RegistrationDate'];

                 $concession->validtill_date=$da['Details']['ServiceValidTillDate'];

                 $concession->frequency=$da['Details']['ServiceValidTillDate'];

                 $concession->adistrict=$da['Details']['District'];
 $concession->aboard='';



               $concession->save();
                }else{
                 $concession = new Concession();




                 $concession->pwdpinfos_id=$pwd[0]->id;

                $concession->pcrdp=$pwd[0]->regnum;

                 $concession->cnic=$da['Details']['CNIC'];

                 $concession->servicename=$da['Details']['ServiceName'];

                $concession->status='Active';

                $concession->fundtype=$da['Details']['BenefitType'];

                $concession->fund=$da['Details']['BenefitAmount'];

                $concession->applied_date=$da['Details']['RegistrationDate'];

                $concession->validtill_date=$da['Details']['ServiceValidTillDate'];

                $concession->frequency=$da['Details']['ServiceValidTillDate'];

                $concession->adistrict=$da['Details']['District'];
$concession->aboard=$pwd[0]->aboard;



              $concession->save();
                }
// dd($concession);
            }


    }

 }


    }
    elseif(empty($user->getRoleNames())){
         $da = Http::post('http://192.168.50.14/CallCenterAPI/api/swbm', [

"Security_Key" => "5b32061159b30e12aa309052ae870e11",
"CNIC" => $user->cnic
])->json();



            if($da['StatusCode'] == '002'){
                 $concession = new Concession();




                 $concession->pwdpinfos_id='212';

                $concession->pcrdp='21';

                 $concession->cnic=$da['Details']['CNIC'];

                 $concession->servicename=$da['Details']['CNIC'];

                $concession->status='';

                $concession->fundtype=$da['Details']['BenefitType'];

                $concession->fund=$da['Details']['BenefitAmount'];

                $concession->applied_date=$da['Details']['RegistrationDate'];

                $concession->validtill_date=$da['Details']['ServiceValidTillDate'];

                $concession->frequency=$da['Details']['ServiceValidTillDate'];

                $concession->adistrict=$da['Details']['District'];




              $concession->save();


            }

}

}


dd('complete');



  }
   public function role(){
        $cnicid = ['27',
        '29',
        '30',
        '31',
        '32',
        '33',
        '35',
        '36',
        '37',
        '38',
        '40',
        '41',
        '42',
        '44',
        '45',
      '46',
        '47',
        '48',
        '49',
        '50',
        '51',
        '53',
        '54',
        '55',
        '56',
        '57',
        '58',
        '59',
        '61',
        '62',
        '63',
        '66',
        '67',
        '68',
        '69',
        '70',
        '71',
        '72',
        '74',
        '75',
        '76',
        '77',
        '78',
        '79',
        '80',
        '81',
        '83',
        '84',
        '85',
        '86',
        '87',
        '88',
        '89',
        '91',
        '92',
        '93',
        '94',
        '95',
        '96',
        '97',
        '98',
        '99',
        '100',
        '101',
        '102',
        '103',
        '104',
        '105',
        '106',
        '108',
        '109',
        '110',
        '111',
        '112',
        '113',
        '114',
        '115',
        '116',
        '117',
        '118',
        '119',
        '120',
        '121',
        '122',
        '123',
        '126',
        '127',
        '129',
        '131',
        '132',
        '133',
        '134',
        '135',
        '137',
        '138',
        '139',
        '140',
        '141',
        '142',
        '143',
        '144',
        '145',
        '146',
        '147',
        '149',
        '150',
        '151',
        '152',
        '153',
        '154',
        '155',
        '156',
        '158',
        '159',
        '160',
        '161',
        '162',
        '163',
        '164',
        '165',
        '167',
        '170',
        '171',
        '172',
        '174',
        '175',
        '176',
        '177',
        '178',
        '179',
        '181',
        '183',
        '184',
        '185',
        '186',
        '187',
        '188',
        '190',
        '191',
        '192',
        '193',
        '194',
        '195',
        '196',
        '197',
        '198',
        '199',
        '200',
        '201',
        '202',
        '203',
        '205',
        '207',
        '208',
        '209',
        '210',
        '211',
        '212',
        '213',
        '214',
        '215',
        '216',
        '217',
        '218',
        '219',
        '220',
        '221',
        '222',
        '223',
        '224',
        '225',
        '226',
        '234',
        '235',
        '236',
        '237',
        '242',
        '243',
        '244',
        '245',
        '246',
        '247',
        '249',
        '250',
        '251',
        '252',
        '255',
        '257',
        '258',
        '259',
        '260',
        '261',
        '262',
        '263',
        '264',
        '265',
        '267',
        '268',
        '269',
        '270',
        '271',
        '273',
        '274',
        '275',
        '276',
        '277',
        '278',
        '279',
        '280',
        '282',
        '283',
        '284',
        '285',
        '286',
        '287',
        '288',
        '289',
        '290',
        '291',
        '292',
        '293',
        '294',
        '295',
        '296',
        '297',
        '310',
        '311',
        '313',
        '314',
        '316',
        '317',
        '318',
        '319',
        '321',
        '322',
        '323',
        '324',
        '325',
        '326',
        '328',
        '332',
        '333',
        '334',
        '335',
        '336',
        '337',
        '338',
        '340',
        '342',
        '343',
        '344',
        '346',
        '347',
        '348',
        '349',
        '351',
        '352',
        '353',
        '354',
        '356',
        '357',
        '358',
        '359',
        '360',
        '364',
        '366',
        '367',
        '370',
        '375',
        '377',
        '378',
        '379',
        '382',
        '383',
        '384',
        '386',
        '389',
        '390',
        '391',
        '392',
        '395',
        '396',
        '398',
        '400',
        '401',
        '402',
        '403',
        '404',
        '406',
        '407',
        '408',
        '409',
        '410',
        '411',
        '412',
        '413',
        '414',
        '415',
        '416',
        '417',
        '418',
        '420',
        '421',
        '422',
        '423',
        '424',
        '425',
        '426',
        '427',
        '428',
        '429',
        '430',
        '431',
        '432',
        '433',
        '434',
        '435',
        '436',
        '437',
        '438',
        '439',
        '440',
        '441',
        '442',
        '443',
        '444',
        '445',
        '446',
        '447',
        '448',
        '449',
        '450',
        '451',
        '452',
        '453',
        '454',
        '455',
        '456',
        '457',
        '458',
        '459',
        '460',
        '461',
        '462',
        '463',
        '464',
        '465',
        '466',
        '467',
        '468',
        '469',
        '476',
        '478',
        '480',
        '482',
        '483',
        '484',
        '485',
        '486',
        '488',
        '489',
        '490',
        '491',
        '493',
        '494',
        '495',
        '496',
        '497',
        '498',
        '499',
        '500',
        '501',
        '502',
        '503',
        '504',
        '505',
        '506',
        '507',
        '508',
        '509',
        '510',
        '511',
        '512',
        '513',
        '514',
        '515',
        '516',
        '517',
        '518',
        '519',
        '520',
        '521',
        '522',
        '523',
        '524',
        '525',
        '526',
        '527',
        '528',
        '529',
        '530',
        '531',
        '532',
        '533',
        '534',
        '535',
        '536',
        '537',
        '539',
        '540',
        '541',
        '542',
        '543',
        '544',
        '545',
        '547',
        '548',
        '549',
        '550',
        '551',
        '552',
        '553',
        '554',
        '555',
        '556',
        '557',
        '559',
        '560',
        '561',
        '562',
        '563',
        '565',
        '566',
        '567',
        '568',
        '569',
        '570',
        '574',
        '595',
        '603',
        '606',
        '622',
        '623',
        '624',
        '625',
        '626',
        '628',
        '629',
        '634',
        '675',
        '10033',
        '17486',
        '21409',
        '21478',
        '22401',
        '22415',
        '24032',
        '24405',
        '24415',
        '24590',
        '24642',
        '25432',
        '587',
        '25703',
        '30502',
        '33755',
        '44393',
        '50970',
        '50991',
        '51081',
        '52405',
        '52855',
        '52927',
        '52979',
        '59228',
        '73632',
        '90954',
        '92283',
        '93808',
        '107857',
        '1234608594',
        '1234653984',
        ];
        foreach($cnicid as $id){
        $user = User::find($id);
        $user->assignRole('user');
        print_r($user);
        }
    }

public function nadra($id){



        $data = DB::select("SELECT firstname as FirstName,lastname as LastName,dob as DOB,cnic as CNICCRMS,phone as Phoneno,pcrdpno as Certificateno,regnum as Status,regdep as Disabledstatus,fittowork as Abiltitytowork,
          docforms.typeofd as Type,docforms.natureofd as Nature,docforms.causeofd as Cause
         from pwdpinfos
        left join pcrdpnos on pwdpinfos.id = pcrdpnos.pwdpinfos_id
        left join assessmentreports on  pwdpinfos.id = assessmentreports.pwdpinfos_id
        left join docforms on pwdpinfos.id = docforms.pwdpinfos_id
         where pwdpinfos.cnic in ($id)");
         if(empty($data)){
            return response()->json(['pwddata' => $data,'code'=>'99', 'status' => '401', 'message' => 'INVALID CREDENTIALS']);
         }else{
             $types = DB::table('types')->get();
             $natures = DB::table('natures')->get();
             $causes = DB::table('causes')->get();
              foreach($types as $type){
            if($data[0]->Type == $type->id){
              $data[0]->Type= $type->name;
            }
        }
         foreach($causes as $type){
            if($data[0]->Cause == $type->id){
              $data[0]->Cause= $type->name;
            }
        }
         foreach($natures as $type){
            if($data[0]->Nature == $type->id){
              $data[0]->Nature = $type->name;
            }
        }

       if(is_null($data[0]->Certificateno)){
            if(is_null($data[0]->Status)){
                $data[0]->Certificateno = 'PCRDP not generate';
                $data[0]->Status = 'Not examine Yet';
            }else{
                $st = 'File is complete';
                $data[0]->Certificateno =  $data[0]->Status;
                $data[0]->Status = $st;
            }
       }  elseif(is_null($data[0]->Status) || $data[0]->Status == 'PCRDP///-PB-'){

        $st = 'File is incomplete and medical examine complete';
        $data[0]->Status = $st;
  }else{
     $st = 'File is complete';
        $data[0]->Status = $st;
  }
    // dd($data);

          return response()->json(['pwddata' => $data, 'code'=>'00', 'status' => '200', 'message' => 'Success']);
     }
      }


    public function pcrdp($pcrdp){

        $myArray = explode('-', $pcrdp);
         if(empty($myArray[1]) || empty($myArray[2]) || empty($myArray[3]) || empty($myArray[5])){
            $pwdpinfos = '';
             return response()->json(['pwddata' => $pwdpinfos, 'status' => '200', 'verified' => 'No']);

    }else{
           $regnum=$myArray[0].'/'.$myArray[1].'/'.$myArray[2].'/'.$myArray[3].'-'.$myArray[4].'-'.$myArray[5];
        $pwdpinfos = DB::select("SELECT * FROM assessmentreports join pwdpinfos on pwdpinfos.id = assessmentreports.pwdpinfos_id
        left join docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id

         where assessmentreports.regnum = '$regnum'

          ");
        if(empty($pwdpinfos)){
           return response()->json(['pwddata' => $pwdpinfos, 'status' => '200', 'verified' => 'No']);
        }else{
             return response()->json(['pwddata' => $pwdpinfos, 'status' => '200', 'verified' => 'Yes']);
        }
        }

    }
    function check_diff_multi($array1, $array2){
        $result = array();
        foreach($array1 as $key => $val) {
             if(isset($array2[$key])){
               if(is_array($val) && $array2[$key]){
                   $result[$key] = check_diff_multi($val, $array2[$key]);
               }
           } else {
               $result[$key] = $val;
           }
        }

        return $result;
    }
    public function pspa($pspa){
        $types = DB::table('types')->get();

        $myArray = explode(',', $pspa);

        $data = DB::select("SELECT firstname as PWDFirstname,lastname as PWDLastname,dob as DOB,cnic as PWDCNIC,paddress as PermanentAddress, ppaddress as PresentAddress, regnum as DisabledPCRDP,fittowork as FITTOWORK ,
            docforms.typeofd as Disablitytype from pwdpinfos right join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id right join docforms on pwdpinfos.id = docforms.pwdpinfos_id where cnic in ($pspa) and regn is not null and regdep='Disabled'");
        $data1 = DB::select("SELECT firstname as PWDFirstname,lastname as PWDLastname,dob as DOB,cnic as PWDCNIC,regnum as DisabledPCRDP,fittowork as FITTOWORK ,docforms.typeofd as Disablitytype from pwdpinfos left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id left join docforms on pwdpinfos.id = docforms.pwdpinfos_id where cnic in ($pspa) and regn is  null ");
        $co = count($data1);
        $co1 = count($data);
         for($x = 0; $x < $co1; $x++){

        foreach($types as $type){
            if($data[$x]->Disablitytype == $type->id){
              $data[$x]->Disablitytype= $type->name;
            }
        }
        }

        for($x = 0; $x < $co; $x++){
        $data1[$x]->DisabledPCRDP = 'IN Progress';

        foreach($types as $type){
            if($data1[$x]->Disablitytype == $type->id){
              $data1[$x]->Disablitytype= $type->name;
            }
        }
        }
        $data2 = DB::select("SELECT cnic from pwdpinfos where cnic in ($pspa) ");
        $result = APIController::check_diff_multi($myArray, $data2);
        $C = array_merge($data, $data1,$result);
        return response()->json(['pwddata' => $C, 'status' => '200', 'verified' => 'Yes']);

    }


    // PWD show data get api
public function apipwdregshow($id)
    {

        $pwdpinfos = Pwdpinfo::where('id', $id)->get();

        $pwdpedus = Pwdpedu::all()->where('pwdpinfos_id',$id);
        $pwdpjobs = Pwdpjob::all()->where('pwdpinfos_id',$id);
        $pwdpjob2s = Pwdpjob2::all()->where('pwdpinfos_id',$id);
        $pwdpfiles = Pwdpfile::all()->where('pwdpinfos_id',$id);


        return response()->json(['success'=>'PWDs data',
        'PWD basic info'=> $pwdpinfos,
        'PWD experience1'=> $pwdpjobs,
        'PWD experience2'=> $pwdpjob2s,
        'PWD education'=> $pwdpedus,
        'PWD File'=> $pwdpfiles,

        ]
         , 200);
    }
// end
// dropdown selection APIs start

    public function Degreename()
    {

        $degrees= Degreename::all();
        return response()->json(['success'=>'PWDs data',
        'PWD degree'=> $degrees,
        ]
         , 200);
    }

    public function uninames()
    {

        $uninames= Uniname::all();
        return response()->json(['success'=>'PWDs data',
        'PWD unis'=> $uninames,
        ]
         , 200);
    }
    public function majorsub()
    {
        $majorsubs= Majorsub::all();
        return response()->json(['success'=>'PWDs data',
        'PWD major subjects'=> $majorsubs,
        ]
         , 200);
    }

    public function grades()
    {

        $grades= Grade::all();
        return response()->json(['success'=>'PWDs data',
        'PWD grades'=> $grades,
        ]
         , 200);
    }

    public function Districtofd()
    {
        $districtofds=Districtofd::all();
        return response()->json(['success'=>'PWDs data',
        'PWD district'=> $districtofds,
        ]
         , 200);
    }


    public function causeofd()
    {
        $causeofds=Causeofd::all();
        return response()->json(['success'=>'PWDs data',
        'PWD cause of d'=> $causeofds,
        ]
         , 200);
    }

    public function msotypesofd()
    {
        $typeofds=Mso_type::all();
        return response()->json(['success'=>'PWDs data',
        'PWD types of d'=> $typeofds,
        ]
         , 200);
    }

    // end dropdown api


    // FOR CMS
    public function userDetails($cnic)
    {
        $cnic = $cnic;
        // dd($cnic);
        // Query the 'systems' table and select the 'id' and 'name' columns
        $user = DB::select("SELECT * from users where cnic = '$cnic'");
        // dd($user);
        // Check if there are any records
        if (count($user) > 0) {
            // Return a SON response with the retrieved data and success status
            return response()->json([
                'success' => 'Getting Users Details',
                'status' => 200,
                'User' => $user,
            ], 200);
        }

        // If no records are found, return a JSON response with a "No Data" message and a 403 status code
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
        ], 403);
    }

    public function pwduserDetails(Request $request, $cnic)
    {
        $all = $request->all();
        // return $all;

        $cnic = $request->cnic;
        // return $cnic;
        // Query the 'systems' table and select the 'id' and 'name' columns
        $user = DB::select("SELECT * from users where cnic = '$cnic'");
        // return $user;

        $userData = $request->validate([
            'name' => '',
            'crms' => '',
            'cnic' => '',
            'email' => '',
            'phoneno' => '',
            'province' => '',
            'division' => '',
            'district' => '',
            'board' => '',
            'otp' => '',
            'password' => '',
          ]);
        //   return $userData;

          $userdetail = [];
          if (!empty($request->name)) {
            $userdetail['name'] = $userData['name'];
            } else {
            unset($userdetail['name']);
            }
          if (!empty($request->crms)) {
            $userdetail['crms'] = $userData['crms'];
            } else {
            unset($userdetail['crms']);
            }
            if (!empty($request->cnic)) {
                $userdetail['cnic'] = $userData['cnic'];
                } else {
                unset($userdetail['cnic']);
                }
                if (!empty($request->email)) {
                    $userdetail['email'] = $userData['email'];
                    } else {
                    unset($userdetail['email']);
                    }
                    if (!empty($request->phoneno)) {
                        $userdetail['phoneno'] = $userData['phoneno'];
                        } else {
                        unset($userdetail['phoneno']);
                        }
                        if (!empty($request->province)) {
                            $userdetail['province'] = $userData['province'];
                            } else {
                            unset($userdetail['province']);
                            }
                            if (!empty($request->division)) {
                                $userdetail['division'] = $userData['division'];
                                } else {
                                unset($userdetail['division']);
                                }
                                if (!empty($request->district)) {
                                    $userdetail['district'] = $userData['district'];
                                    } else {
                                    unset($userdetail['district']);
                                    }
                                    if (!empty($request->board)) {
                                        $userdetail['board'] = $userData['board'];
                                        } else {
                                        unset($userdetail['board']);
                                        }
                                        if (!empty($request->otp)) {
                                            $userdetail['otp'] = $userData['otp'];
                                            } else {
                                            unset($userdetail['otp']);
                                            }
          if (!empty($request->password)) {
            $userdetail['password'] = Hash::make($request->password);
            } else {
            unset($userdetail['password']);
            }
            $user = User::where('cnic', $cnic)->firstOrFail();
            $user->update($userdetail);
            // return $user;


        // Assuming everything processes successfully, you can return a success response
        return response()->json(['success' => 'Data updated successfully','user'=>$user], 200);
    }

    public function pwdviewdetails(Request $req)
    {
        $cnic = $req->cnic;

        $user = DB::select("SELECT * from users where cnic = ?", [$cnic]);
        $pwdpinfos = DB::select("SELECT * from pwdpinfos where cnic = ?", [$cnic]);
        // dd($pwdpinfos);
        $id = $pwdpinfos[0]->id;
        // dd($id);

        $pwdpfiles = DB::select("SELECT * from pwdpfiles where pwdpinfos_id = '$id'");
        $typeofd   = DB::select("SELECT * from mso_types");
        // dd($typeofd);
        $causeofd  = DB::select("SELECT * from causeofds");

        if ($user) {
            // User found, return user data and pwdpinfos
            return response()->json(['user' => $user, 'pwdpinfos' => $pwdpinfos, 'pwdpfiles' => $pwdpfiles, 'typeofd' => $typeofd, 'causeofd' => $causeofd], 200);
        } else {
            // User not found, return appropriate message and status code
            return response()->json(['message' => 'User not found'], 404);
        }
    }

    public function updatepwdviewdetails(Request $request, $cnic)
    {
        $all = $request->all();
        // return $all;
        $pwdpinfos = DB::select("SELECT * from pwdpinfos where cnic = ?", [$cnic]);
        // return $pwdpinfos[0]->id;
        $id = $pwdpinfos[0]->id;
        // return $id;
        $pwdpfiles = DB::select("SELECT * from pwdpfiles where pwdpinfos_id = '$id'");
        // return $pwdpfiles;

        $userData = $request->validate([
            'name' => '',
            'crms' => '',
            'cnic' => '',
            'email' => '',
            'phoneno' => '',
            'province' => '',
            'division' => '',
            'district' => '',
            'tehsil' => '',
            'board' => '',
            'otp' => '',
            'password' => '',
          ]);

          $userdetail = [];
          if (!empty($request->name)) {
            $userdetail['name'] = $userData['name'];
            } else {
            unset($userdetail['name']);
            }
          if (!empty($request->crms)) {
            $userdetail['crms'] = $userData['crms'];
            } else {
            unset($userdetail['crms']);
            }
            if (!empty($request->cnic)) {
                $userdetail['cnic'] = $userData['cnic'];
                } else {
                unset($userdetail['cnic']);
                }
                if (!empty($request->email)) {
                    $userdetail['email'] = $userData['email'];
                    } else {
                    unset($userdetail['email']);
                    }
                    if (!empty($request->phoneno)) {
                        $userdetail['phoneno'] = $userData['phoneno'];
                        } else {
                        unset($userdetail['phoneno']);
                        }
                        if (!empty($request->province)) {
                            $userdetail['province'] = $userData['province'];
                            } else {
                            unset($userdetail['province']);
                            }
                            if (!empty($request->division)) {
                                $userdetail['division'] = $userData['division'];
                                } else {
                                unset($userdetail['division']);
                                }
                                if (!empty($request->district)) {
                                    $userdetail['district'] = $userData['district'];
                                    } else {
                                    unset($userdetail['district']);
                                    }
                                    if (!empty($request->tehsil)) {
                                        $userdetail['tehsil'] = $userData['tehsil'];
                                        } else {
                                        unset($userdetail['tehsil']);
                                        }
                                    if (!empty($request->board)) {
                                        $userdetail['board'] = $userData['board'];
                                        } else {
                                        unset($userdetail['board']);
                                        }
                                        if (!empty($request->otp)) {
                                            $userdetail['otp'] = $userData['otp'];
                                            } else {
                                            unset($userdetail['otp']);
                                            }
          if (!empty($request->password)) {
            $userdetail['password'] = Hash::make($request->password);
            } else {
            unset($userdetail['password']);
            }
          $user = User::where('cnic', $cnic)->firstOrFail();
          $user->update($userdetail);
        //   return $user;

        $data = $request->validate([
            'profile' => '',
            'firstname' => '',
            'lastname' => '',
            'phone' => '',
            'cnic' => '',
            'gender' => '',
            'relationship' => '',
            'father_spouse_name' => '',
            'agegroup' => '',
            'dob' => '',
            'regdate' => '',
            'qualification' => '',
            'maritalstatus' => '',
            'depfamily' => '',
            'religion' => '',
            'typeofd' => '',
            'causeofd' => '',
            'paddress' => '',
            'ppaddress' => '',
            'nationality' => '',
          ]);
        //   return $data;
            $currentTimestamp       = date("Y-m-d H:i:s");
            $data['created_at']     = $currentTimestamp;
            $data['updated_at']     = $currentTimestamp;
            // return $request->all();

            if ($request->has('base64profile') && $request->base64profile !== null)
                {
                    $myimg                       = $request->base64profile;
                    $destinationPath             = "uploads/profileimg/";
                    $web_capture_part            = explode(";base64,", $myimg);
                    $image_base64                = base64_decode($web_capture_part[1]);
                    $myimgName                   = $request->profile;
                    $file                        = $destinationPath . $myimgName;
                    file_put_contents($file, $image_base64);
                }
                    $datareg = [];
                    $datareg['image'] = $data['profile'];
                    $datareg['firstname'] = $data['firstname'];
                    $datareg['lastname'] = $data['lastname'];
                    $datareg['phone'] =  $userData['phoneno'];
                    $datareg['cnic'] =  $userData['cnic'];
                    $datareg['gender'] = $data['gender'];
                    $datareg['relationship'] = $data['relationship'];
                    $datareg['father_spouse_name'] = $data['father_spouse_name'];
                    $datareg['agegroup'] = $data['agegroup'];
                    $datareg['dob'] = $data['dob'];
                    $datareg['regdate'] = $data['regdate'];
                    $datareg['maritalstatus'] = $data['maritalstatus'];
                    $datareg['depfamily'] = $data['depfamily'];
                    $datareg['religion'] = $data['religion'];
                    $datareg['typeofd'] = $data['typeofd'];
                    $datareg['causeofd'] = $data['causeofd'];
                    if (!empty($request->province)) {
                        $datareg['province'] = $userData['province'];
                        } else {
                        unset($datareg['province']);
                        }

                            if (!empty($request->district)) {
                                $datareg['district'] = $userData['district'];
                                } else {
                                unset($datareg['district']);
                                }
                                if (!empty($request->tehsil)) {
                                    $datareg['tehsil'] = $userData['tehsil'];
                                    } else {
                                    unset($datareg['tehsil']);
                                    }
                    $datareg['paddress'] = $data['paddress'];
                    $datareg['ppaddress'] = $data['ppaddress'];
                    $datareg['nationality'] = $data['nationality'];


            $pwdpinfo = Pwdpinfo::where('cnic', $cnic)->firstOrFail();
            $oldCnic = (string) $pwdpinfo->cnic;
            $pwdpinfo->update($datareg);
            if (isset($datareg['cnic']) && (string) $datareg['cnic'] !== $oldCnic) {
                app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfo, (string) $datareg['cnic']);
            }
            // return $pwdpinfo;


            $pwdpfilesData = $request->validate([
                'imagecnicf' => '',
                'imagecnicb' => '',
              ]);

              if ($request->has('base64imagecnicf') && $request->base64imagecnicf !== null)
                {
                            $myimg                       = $request->base64imagecnicf;
                            $destinationPath             = "uploadfiles/cnic/";
                            $web_capture_part            = explode(";base64,", $myimg);
                            $image_base64                = base64_decode($web_capture_part[1]);
                            $myimgName                   = $request->imagecnicf;
                            $file                        = $destinationPath . $myimgName;
                            file_put_contents($file, $image_base64);
                }
                if ($request->has('base64imagecnicb') && $request->base64imagecnicb !== null)
                {
                            $myimg                       = $request->base64imagecnicb;
                            $destinationPath             = "uploadfiles/cnic/";
                            $web_capture_part            = explode(";base64,", $myimg);
                            $image_base64                = base64_decode($web_capture_part[1]);
                            $myimgName                   = $request->imagecnicb;
                            $file                        = $destinationPath . $myimgName;
                            file_put_contents($file, $image_base64);
                }

              $filedetail = [];
              $filedetail['imagecnicf'] = $pwdpfilesData['imagecnicf'];
              $filedetail['imagecnicb'] = $pwdpfilesData['imagecnicb'];

              $files = Pwdpfile::where('pwdpinfos_id', $id)->firstOrFail();
              $files->update($filedetail);
            //   return $files;


        // Assuming everything processes successfully, you can return a success response
        return response()->json(['success' => 'Data updated successfully', 'user'=>$user, 'pwdpinfo'=>$pwdpinfo, 'files'=>$files], 200);
    }

    public function pwdProvision()
    {
        // Query the 'systems' table and select the 'id' and 'name' columns
        $provision = DB::table('provinces')->select('id', 'name')->get();
        // dd($provision);
        // Check if there are any records
        if (count($provision) > 0) {
            // Return a JSON response with the retrieved data and success status
            return response()->json([
                'success' => 'Getting Provision',
                'status' => 200,
                'provision' => $provision,
            ], 200);
        }

        // If no records are found, return a JSON response with a "No Data" message and a 403 status code
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
        ], 403);
    }

    public function pwdDivisions(Request $req, $province_id)
    {
        $divisions = DB::table('divisions')
        ->where('province_id', $province_id)
        ->select('id','province_id', 'name')
        ->get();
        // dd($divisions);
        // Check if there are any records
        if (count($divisions) > 0) {
            // Return a JSON response with the retrieved data and success status
            return response()->json([
                'success' => 'Getting Divisions',
                'status' => 200,
                'divisions' => $divisions,
            ], 200);
        }

        // If no records are found, return a JSON response with a "No Data" message and a 403 status code
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
        ], 403);
    }

    public function pwdgetDistricts(Request $req, $division_id)
    {
        $district = DB::table('bdistricts')
        ->where('division_id',$division_id)
        ->select('id','name','province_id','division_id')
        ->get();
        // dd($district);
        // Check if there are any records
        if (count($district) > 0) {
            // Return a JSON response with the retrieved data and success status
            return response()->json([
                'success' => 'Getting Districts',
                'status' => 200,
                'district' => $district,
            ], 200);
        }

        // If no records are found, return a JSON response with a "No Data" message and a 403 status code
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
        ], 403);
    }

    public function pwdgetmboard(Request $req, $bdistrict_id)
    {
        $mboards = DB::table('mboards')
        ->where('bdistrict_id',$bdistrict_id)
        ->select('id','name','btehsil_id','bdistrict_id')
        ->get();
        // dd($mboards);
        // Check if there are any records
        if (count($mboards) > 0) {
            // Return a JSON response with the retrieved data and success status
            return response()->json([
                'success' => 'Getting mBorads',
                'status' => 200,
                'mboards' => $mboards,
            ], 200);
        }

        // If no records are found, return a JSON response with a "No Data" message and a 403 status code
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
        ], 403);
    }

    public function pwdDistricts()
    {
        // Query the 'systems' table and select the 'id' and 'name' columns
        $districts = DB::table('districts')->select('id', 'name')->get();
        // dd($districts);
        // Check if there are any records
        if (count($districts) > 0) {
            // Return a JSON response with the retrieved data and success status
            return response()->json([
                'success' => 'Getting Districts',
                'status' => 200,
                'districts' => $districts,
            ], 200);
        }

        // If no records are found, return a JSON response with a "No Data" message and a 403 status code
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
        ], 403);
    }

    public function pwdTehsils(Request $req, $bdistricts_id)
    {
        $tehsils = DB::table('btehsils')
        ->where('bdistricts_id', $bdistricts_id)
        ->select('id', 'name', 'bdistricts_id')
        ->get();
        // dd($tehsils);
        // Check if there are any records
        if (count($tehsils) > 0) {
            // Return a JSON response with the retrieved data and success status
            return response()->json([
                'success' => 'Getting Tehsils',
                'status' => 200,
                'tehsils' => $tehsils,
            ], 200);
        }

        // If no records are found, return a JSON response with a "No Data" message and a 403 status code
        return response()->json([
            'success' => 'No Data',
            'status' => 403,
        ], 403);
    }

        public function countVerificationStatus(Request $request)
        {
            ini_set('max_execution_time', 300);
            // Execute the SQL query

            $cnic = $request->cnic;
            // return $cnic;

            $results = DB::select("SELECT
        bdistricts.id AS district_id,
        bdistricts.name AS district_name,
        mboards.id AS mboard_id,
        mboards.name AS mboard_name,
        pwdpinfos.firstname AS FirstName,
        pwdpinfos.lastname AS LastName,
        users.name AS Verifier_Name,
        hc_verifier.verified_date AS Verified_Date,
        hc_verifier.verification_status AS Verification_Status,
        hc_verifier.status_remarks AS Verification_Remarks,
        hc_verifier.employment_status AS Employment_Status,
        hc_verifier.designation AS Designation,
        hc_verifier.govt_employe AS Government_Employee,
        hc_verifier.beneficiary_info AS Beneficiary,

        COUNT(DISTINCT (CASE
                WHEN (pwdpinfos.pmtscore < 0.00) THEN pwdpinfos.id
            END)) AS negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%'))))
                THEN
                    pwdpinfos.id
            END)) AS score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99))
                THEN
                    pwdpinfos.id
            END)) AS score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99))
                THEN
                    pwdpinfos.id
            END)) AS score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99))
                THEN
                    pwdpinfos.id
            END)) AS score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN (pwdpinfos.pmtscore > 44.99) THEN pwdpinfos.id
            END)) AS score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN (pwdpinfos.pmtscore <= 37.99) THEN pwdpinfos.id
            END)) AS score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN (pwdpinfos.pmtscore LIKE 'Cnic does not exits') THEN pwdpinfos.id
            END)) AS cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS notfit_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND ((pwdpinfos.updated_status = '1')
                        OR (users.appphone IS NOT NULL)
                        OR (users.apptaddress IS NOT NULL)
                        OR (users.appimage IS NOT NULL))
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS update_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (pwdconcessions.servicename LIKE 'DRTC')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS DRTC_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (pwdconcessions.servicename LIKE 'Bait%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Bait_ul_Maal_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (pwdconcessions.servicename LIKE 'Ham Qadam')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS HamQadam_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (pwdconcessions.servicename LIKE 'Zakat')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Zakat_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (pwdconcessions.servicename LIKE 'kafalat%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS kafalatprograme_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS job_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS job_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Job_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS Job_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS job_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS job_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS job_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (pwdconcessions.servicename LIKE 'Job%')
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS job_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions))
                THEN
                    pwdpinfos.id
            END)) AS elig_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions))
                THEN
                    pwdpinfos.id
            END)) AS elig_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions))
                THEN
                    pwdpinfos.id
            END)) AS elig_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions))
                THEN
                    pwdpinfos.id
            END)) AS elig_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions))
                THEN
                    pwdpinfos.id
            END)) AS elig_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions))
                THEN
                    pwdpinfos.id
            END)) AS elig_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (assessmentreports.fittowork LIKE 'NO'))
                THEN
                    pwdpinfos.id
            END)) AS elig_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions))
                THEN
                    pwdpinfos.id
            END)) AS elig_cnic_does_not_exist,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (assessmentreports.fittowork LIKE 'NO')
                        AND pwdpinfos.cnic NOT IN (SELECT
                            pwdconcessions.cnic
                        FROM
                            pwdconcessions)
                        AND (hc_verifier.verification_status = 'Verified'))
                THEN
                    pwdpinfos.id
            END)) AS verify_cnic_does_not_exist
    FROM
        ((((((((pwdpinfos
        JOIN assessmentreports ON ((assessmentreports.pwdpinfos_id = pwdpinfos.id)))
        JOIN docforms ON ((docforms.pwdpinfos_id = pwdpinfos.id)))
        JOIN users ON ((users.id = pwdpinfos.user_id)))
        JOIN bdistricts ON ((bdistricts.id = assessmentreports.adistrict)))
        JOIN mboards ON ((mboards.id = assessmentreports.aboard)))
        JOIN hc_verifier ON ((hc_verifier.pwdpinfos_id = pwdpinfos.id)))
        LEFT JOIN himmatcards ON ((himmatcards.pwdpinfos_id = pwdpinfos.id)))

        LEFT JOIN pwdconcessions ON ((pwdconcessions.cnic = pwdpinfos.cnic)))
    WHERE
        ((assessmentreports.regn IS NOT NULL)
            AND (pwdpinfos.pmtscore IS NOT NULL)
            AND (pwdpinfos.pmtscore <> '0')
            AND (mboards.id = assessmentreports.aboard)
            AND (pwdpinfos.cnic = ?))

    GROUP BY bdistricts.name , bdistricts.id , mboards.name , mboards.id
    ORDER BY mboards.name", [$cnic]);

         // Check if results are found
    if ($results) {
        // Transform the results into a more structured array if needed
        $formattedResults = [];

        foreach ($results as $result) {
            // Build each row with desired keys
            $formattedResults[] = [
                'district_id' => $result->district_id,
                'district_name' => $result->district_name,
                'mboard_id' => $result->mboard_id,
                'mboard_name' => $result->mboard_name,
                'FirstName' => $result->FirstName,
                'LastName' => $result->LastName,
                'Verifier_Name' => $result->Verifier_Name,
                'Verified_Date' => $result->Verified_Date,
                'Verification_Status' => $result->Verification_Status,
                'Verification_Remarks' => $result->Verification_Remarks,
                'Employment_Status' => $result->Employment_Status,
                'Designation' => $result->Designation,
                'Government_Employee' => $result->Government_Employee,
                'Beneficiary' => $result->Beneficiary,
            ];
        }

        // Return JSON response with formatted results
        return response()->json(['results' => $formattedResults], 200);
    } else {
        // Return JSON response indicating no results found
        return response()->json(['message' => 'Results not found'], 404);
    }

        }

    public function status($cnic)
    {
      ini_set('max_execution_time', 120);
      $cn = User::where('cnic',$cnic)->first();
      $red    = date('Y-m-d h:m:s');
      $user1  = $cn->id;
      // dd($user1);

      $id     = $user1;

      $user   =  Pwdpinfo::where('user_id', $user1)->first();

      if (!empty($user)) {
          $pwdpinfos_id   = $user->id;
          $checka         = DB::select("SELECT * from appointments where pwdpinfos_id    = '$pwdpinfos_id' and pwdpinfos_id not in (SELECT pwdpinfos_id from docforms) and ddate < '$red'");
          $re = DB::select("SELECT * from reassessments where pwdpinfos_id    = '$pwdpinfos_id' and appoint = '1'");
          $user = $user->user_id;

          if (!empty($re)) {
              $checkar    = DB::select("SELECT * from appointments where pwdpinfos_id = '$pwdpinfos_id' and pwdpinfos_id not in (SELECT pwdpinfos_id from rdocforms) and ddate < '$red'");
          }
          if (!empty($checka) || !empty($checkar)) {
              $apre = '1';
          } else {
              $apre = '0';
          }
      } else {
          $user = "";
          $apre = '0';
      }

      $nasheman =  DB::table('pwdpinfos')
          ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
          ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
          ->where('assessmentreports.fittowork', '=', 'yes')
          ->where('user_id', '=', $user1)->count();

      $appointment = DB::select("SELECT *
      from pwdpinfos
      left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
      where pwdpinfos.user_id = $user1 and regn is not null ");


      try {

          $in = DB::select("SELECT id from pwdpinfos where user_id = '$id'")[0]->id;
      } catch (\Exception $exception) {

          $in = '0';
      }

      $sms3 = DB::select("SELECT * from docforms where pwdpinfos_id = $in and remarks is not null");

      if ($sms3 == true) {

          $sms3 = 1;
      } else {

          $sms3 = 0;
      }

      $pac_sms = DB::select("SELECT * from docforms where pwdpinfos_id = $in and pac_approval = '1'");

      if ($pac_sms == true) {

          $sms4 = 1;
      } else {

          $sms4 = 0;
      }

      try {

          $appoint_sms = DB::select("SELECT ddate from appointments where pwdpinfos_id = $in ")[0]->ddate;

          $n = str_split($appoint_sms, 10);

          $na = str_split($n['1'], 6);

          $am = 'قبل ازدوپہر ';

          $pm = 'بعدازدوپہر';

          if ($na['1'] == " AM") {

              $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

              $smsTxt = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
          } else {

              $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $pm . '' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';

              $smsTxt = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
          }
      } catch (\Exception $exception) {

          $smsText = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';

          $smsTxt = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
      }

      if ($apre == '1') {
          $smsText = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
          $smsTxt = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
      }

      $reg = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();

      if ($reg == '[]') {
          $regnText = 'آپ سرٹیفیکیٹ کے لیے قابل اطلاق نہیں ہیں۔';
      } else {

          $regn_sms = DB::select("SELECT regnum from assessmentreports where pwdpinfos_id = $in and  regn > '0'")[0]->regnum;

          $z = url('/');

          $hr = $z . '/' . $regn_sms;

          $regnText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';
      }



      try {

          $view1 = DB::select("SELECT reassessments.ddarequest from reassessments  where reassessments.pwdpinfos_id = '$in'")[0]->ddarequest;

          $view2 = DB::select("SELECT reassessments.ddv from reassessments  where reassessments.pwdpinfos_id = '$in'")[0]->ddv;
      } catch (\Exception $exception) {

          $view1 = '';

          $view2 = '';
      }

      try {

          $appoint = DB::select("SELECT id from appointments where pwdpinfos_id = ' $in'");

          // for not disabled

          $assessment = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Disabled')->count();

          $assessmentnotdis = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Not Disabled')->count();

          $sw = DB::table('assessmentreports')
              ->select('id', 'swofficerverified')
              ->where('pwdpinfos_id', '=',  $in)
              ->get();

          $tech = DB::table('assessmentreports')->select('id', 'technicalmverified')->where('pwdpinfos_id', '=',  $in)->where('technicalmverified', '=', 'Yes')->get();

          $vocation = DB::table('assessmentreports')->select('id', 'vocationalmverified')->where('pwdpinfos_id', '=',  $in)->where('vocationalmverified', '=', 'Yes')->get();

          $cmd = DB::table('assessmentreports')->select('id', 'cmdhqverified')->where('pwdpinfos_id', '=',  $in)->where('cmdhqverified', '=', 'Yes')->get();

          $regn = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();

          $view = DB::table('assessmentreports')->select('regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();

          if (empty($in)) {

              $a = 0;
          } else {

              $a = 1;
          }

          if (empty($appoint)) {

              $b = 0;
          } else {

              $b = 1;
          }

          if (empty($assessment)) {

              $c = 0;
          } else {

              $c = 1;
          }



          if ($sw[0]->swofficerverified == 'SNo') {
              $e = $sw[0]->swofficerverified;
          } else if ($sw[0]->swofficerverified == 'Yes') {
              $e = $sw[0]->swofficerverified;
          } else {
              $e = $sw[0]->swofficerverified;
          }


          if ($tech->isEmpty()) {

              $f = 0;
          } else {

              $f = 1;
          }

          if ($vocation->isEmpty()) {

              $g = 0;
          } else {

              $g = 1;
          }

          if ($cmd->isEmpty()) {

              $h = 0;
          } else {

              $h = 1;
          }

          if ($regn->isEmpty()) {

              $all = 0;
          } else {

              $all = 1;
          }

          if ($view->isEmpty()) {

              $d = 2;
          } else if ($view && $view1 == '') {

              $d = 1;
          } else if ($view && $view1 && $view2) {

              $d = 1;
          } else if ($view && $view1) {

              $d = 0;
          } else if ($view && $view1 == '0') {
              $d = 1;
          }
          $i = 9;
      } catch (\Exception $exception) {
          $d = '';
          $e = '';
          $f = '';
          $g = '';
          $h = '';
          $i = '';
          $all = '';
      }
      $pwdp_id = DB::table('pwdpinfos')->where('user_id', $id)->count();

      $pwdpinfo_id = DB::select("SELECT * from pwdpinfos where user_id = $id");

      if (empty($pwdpinfo_id)) {

          $reassessment = [];
      } else {

          $reassessment = DB::table('reassessments')->where('pwdpinfos_id', $pwdpinfo_id[0]->id)->get();
      }
      $msso = '';

      $tevta = '';

      $labor = '';

      $ms = '';

      if ($reassessment == []) {

          $dd = '';

          $appoint = '';

          $mso = '';

          $ddv = '';
      } else {

          $z = $pwdpinfo_id[0]->id;

          $DD = DB::select("SELECT ddarequest from reassessments where pwdpinfos_id = $z");
          if (empty($DD)) {
              $dd = '';
          } else {
              $dd = $DD[0]->ddarequest;
          }


          $DA = DB::select("SELECT appoint from reassessments where pwdpinfos_id = $z");
          if (empty($DA)) {
              $appoint = '';
          } else {
              $appoint = $DA[0]->appoint;
          }

          $DB = DB::select("SELECT mdfillform from reassessments where pwdpinfos_id = $z");
          if (empty($DB)) {
              $mso = '';
          } else {
              $mso = $DB[0]->mdfillform;
          }

          if ($mso == 1) {

              $DF = DB::select("SELECT swofficerverified from assessmentreports  where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

              $msso = $DF[0]->swofficerverified;

              $DG = DB::select("SELECT vocationalmverified from assessmentreports where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

              $labor = $DG[0]->vocationalmverified;

              $DH = DB::select("SELECT technicalmverified from assessmentreports where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

              $tevta = $DH[0]->technicalmverified;

              $DI = DB::select("SELECT cmdhqverified from assessmentreports where pwdpinfos_id = $z ORDER BY pwdpinfos_id DESC LIMIT 1");

              $ms = $DI[0]->cmdhqverified;
          }

          $DC = DB::select("SELECT ddv from reassessments where pwdpinfos_id = $z");
          if (empty($DC)) {
              $ddv = '';
          } else {
              $ddv = $DC[0]->ddv;
          }
      }


      $iid = DB::table('pwdpinfos')->where('user_id', $id)->get('id');

      if ($iid->isEmpty()) {

          $reg = '';
          $regdep = '';
      } else {
          $m = $iid[0]->id;
          try {
              $dist = DB::select("SELECT regdep from  assessmentreports where pwdpinfos_id = $m")[0]->regdep;
          } catch (\Exception $exception) {
              $dist = 'Disabled';
          }
          try {
              $dist1 = DB::select("SELECT regn from  assessmentreports where pwdpinfos_id = $m")[0]->regn;
          } catch (\Exception $exception) {
              $dist1 = '';
          }

          $regn = DB::table('assessmentreports')->where('pwdpinfos_id', $m)->get('regn');
          if ($regn->isEmpty()) {
              $regdep = '';
          } else {
              $regdep = DB::table('assessmentreports')->where('pwdpinfos_id', $m)->get('regdep')[0]->regdep;
          }
          if ($reg->isEmpty()) {
              $reg = '';
          } else {
              $reg = $regn[0]->regn;
          }
      }


      $green = 0;
      $red = 0;
      $pending = 0;

      $updateinfo = DB::select("SELECT approval from updateddetails where pwdpinfo_id = $in ");

      if ($updateinfo != []) {

          foreach ($updateinfo as $info) {
              if ($info->approval == '0') {
                  $red++;
              }
              if ($info->approval == '1') {
                  $green++;
              }
              if ($info->approval == '') {
                  $pending++;
              }
          }
          if ($pending > 0) {
              $signal = 0;
          } else if ($green == 0 && $red > 0) {
              $signal = 2;
          } else if ($green > 0 && $red == 0) {
              $signal = 1;
          } else if ($green > 0 && $red > 0) {
              $signal = 1;
          }
      } else {
          $signal = 0;
          $updateinfo = "";
      }

      if ($iid->isEmpty()) {
          $pcrdpno = '';
      } else {

          $pcrdpno = Pcrdpno::where('pwdpinfos_id', $iid[0]->id)->get();
          if ($pcrdpno == '[]') {
              $pcrdpno = Assessmentreport::where('pwdpinfos_id', $iid[0]->id)->get();

              if ($pcrdpno == '[]') {

                  $pcrdpno = '';
              } else {
                  $pcrdpno = $pcrdpno[0]->regnum;
              }
          } else {
              $pcrdpno = $pcrdpno[0]->pcrdpno;
          }
      }
      if ($view->isEmpty() && $regdep == 'Not Disabled') {

          $PwdNotInPwdpinfos = DB::table('users')
              ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
              ->select('*')
              ->where('users.id', $id)
              ->whereNotNull('pwdpinfos.user_id')
              ->count();
              $data = compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4', 'assessment', 'assessmentnotdis', 'user', 'nasheman', 'appointment', 'pwdpinfo_id', 'reg', 'reassessment', 'dd', 'ddv', 'appoint', 'mso', 'msso', 'tevta', 'ms', 'labor', 'regdep', 'dist', 'dist1', 'apre', 'signal', 'updateinfo', 'pcrdpno', 'PwdNotInPwdpinfos');

              // Return the data as JSON response
              return response()->json($data, 200);
      } elseif ($view->isEmpty() && $view1 == '') {

          $PwdNotInPwdpinfos = DB::table('users')
              ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
              ->select('*')
              ->where('users.id', $id)
              ->whereNotNull('pwdpinfos.user_id')
              ->count();
        // Prepare the data to be sent as JSON
$data1 = compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4', 'assessment', 'assessmentnotdis', 'user', 'nasheman', 'appointment', 'apre', 'pwdpinfo_id', 'reg', 'regdep', 'pcrdpno', 'PwdNotInPwdpinfos');

// Return the data as JSON response
return response()->json($data1, 200);

      } else {

          $PwdNotInPwdpinfos = DB::table('users')
              ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
              ->select('*')
              ->where('users.id',$id)
              ->whereNotNull('pwdpinfos.user_id')
              ->count();
              // dd($a, $b, $c, $e, $f, $h, $i, $all, $appointment);
         // Prepare the data to be sent as JSON
$data2 = compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4', 'assessment', 'assessmentnotdis', 'user', 'nasheman', 'appointment', 'pwdpinfo_id', 'reg', 'reassessment', 'dd', 'ddv', 'appoint', 'mso', 'msso', 'tevta', 'ms', 'labor', 'regdep', 'dist', 'dist1', 'apre', 'signal', 'updateinfo', 'pcrdpno', 'PwdNotInPwdpinfos');

// Return the data as JSON response
return response()->json($data2, 200);

      }
    }

    public function himmatcardtracking(Request $req, $cnic)
    {
        if ($cnic != null) {
            // Retrieve PWD ID
            $pwdid = DB::table('pwdpinfos')->where('cnic', $cnic)->value('id');

            if ($pwdid == null) {
                return response()->json(['error' => 'This CNIC is not registered'], 404);
            }

            // Retrieve assessment report, PMT score, and Himmat card existence
            $himmatid = DB::table("assessmentreports")->where('pwdpinfos_id', $pwdid)->first();
            $pmtscore = DB::table("pwdpinfos")->where('id', $pwdid)->value('pmtscore');
            $himmatcard = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->exists();

            // Eligibility checks
            if ($himmatid == null) {
                return redirect()->back()->with('error', 'You are not eligible.Your certificate is in progress.');
            }
            else if ($himmatid->adate > '2024-08-14') {
                return redirect()->back()->with('error', 'You are not elgible for current batch. ');
            } else if ($himmatid->fittowork != 'No') {
                return redirect()->back()->with('error', 'Himmat Card is only for people who are Not Fit to Work.');
            } else if ($pmtscore == null || $pmtscore == 'Cnic does not exits') {
                return redirect()->back()->with('error', 'Your PMT score is not registered ');
            } else if ($pmtscore >= '45') {
                return redirect()->back()->with('error', 'Your PMT score is more than 45 you are not eligible for Himmat Card.');
            }

            // Check for concessions
            $concession = DB::table("pwdconcessions")
                ->where('pwdpinfos_id', $pwdid)
                ->whereNotIn('servicename', ['DRTC', 'Bait-ul-Maal'])
                ->get();

            if ($concession->isNotEmpty()) {
                $pwdname = DB::table('pwdpinfos')->where('id', $concession[0]->pwdpinfos_id)->first();
                return response()->json(['pwdname' => $pwdname, 'concession' => $concession], 200);
            }

            // Additional checks and details for Himmat card
            if ($himmatcard) {
                $dd = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->whereNotNull('assigned_to')->exists();
                $verifier = DB::table('hc_verifier')->where('pwdpinfos_id', $pwdid)->select('verification_status')->first();
                $ddverify = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->select('verified')->first();
                $pcrdpverify = DB::table('hc_accounts')->where('pwdpinfos_id', $pwdid)->select('directorverification', 'id', 'cardstatus')->first();

                $amount = null;
                if ($pcrdpverify != null) {
                    $amount = DB::table('fund_transactions')->where('hc_acc_id', $pcrdpverify->id)->select('transfer_amount')->first();
                }

                // Retrieve complaints from external API
                // $response = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/complaintdetails/' . $cnic);

                // $complains = $response->successful() ? $response->json() : [];

                return response()->json([
                    'dd' => $dd,
                    'verifier' => $verifier,
                    'ddverify' => $ddverify,
                    'pcrdpverify' => $pcrdpverify,
                    'amount' => $amount,
                    // 'complains' => $complains
                ], 200);
            }

            return response()->json(['error' => 'You are not eligible for the current batch.'], 400);
        }

        return response()->json(['error' => 'CNIC is required'], 400);

    }
    public function himmatcardtrackingApp(Request $req, $cnic){
        if ($cnic != null) {

        $guardianExists = DB::table('guardians')
            ->where('cnic', $cnic)
            ->exists();

        if ($guardianExists) {
            return response()->json([
                'error' => 'Kindly enter PWD CNIC only, you have entered Guardian CNIC.'
            ], 404);
        }

        $pwdid = DB::table('pwdpinfos')
            ->where('cnic', $cnic)
            ->value('id');

        if ($pwdid === null) {
            return response()->json([
                'error' => 'This CNIC is not registered as PWD.'
            ], 404);
        }



            $himmatid = DB::table("assessmentreports")->where('pwdpinfos_id', $pwdid)->first();

            $pmtscore = DB::table("pwdpinfos")->where('id', $pwdid)->value('pmtscore');
            $himmatcard = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->first();
            $pcrdpverify = DB::table('hc_accounts')->where('pwdpinfos_id', $pwdid)->first();
            $isBatch3 = ($pcrdpverify && $pcrdpverify->batch_no == 'Batch-4');
            $rejectedTransIssues = ['t1', 't2', 't3', 't4']; 
            $isRejected = ($pcrdpverify && in_array($pcrdpverify->trans_issues, $rejectedTransIssues)) ||
                        ($pmtscore == 'Cnic does not exits' && $himmatcard && $pcrdpverify && in_array($pcrdpverify->trans_issues, $rejectedTransIssues));


            $rejectionReason = null;
            if ($pcrdpverify && in_array($pcrdpverify->trans_issues, $rejectedTransIssues)) {
                $rejectionReason = $pcrdpverify->soft_del ?? 'No reason provided.';
            } elseif ($pmtscore == 'Cnic does not exits') {
                $rejectionReason = 'CNIC not found in PMT score database.';
            }
            if ($himmatid == null) {
                return response()->json(['error' => 'You are not eligible. Your certificate is in progress.'], 400);
            }
            else if (is_null($himmatcard) || !is_null($himmatcard->soft_del)) {
                return response()->json(['error' => 'You are not eligible for the current batch.'], 400);
            } else if ($himmatid->fittowork != 'No') {
                return response()->json(['error' => 'Himmat Card is only for people who are Not Fit to Work.'], 400);
            } else if ($pmtscore == null || $pmtscore == 'Cnic does not exits') {
                return response()->json(['error' => 'Your PMT score is not registered.'], 400);
            } else if ($pmtscore >= '45') {
                return response()->json(['error' => 'Your PMT score is more than 45. You are not eligible for Himmat Card.'], 400);
            }
            else if($isBatch3){
                return response()->json(['error' => 'You are shortlisted for the upcoming phase of the Himmat Card program.'], 400);
            }
            else if($isRejected){
                return response()->json([
                    'error' => 'Your Himmat Card application has been rejected. Reason: ' . ($rejectionReason ? $rejectionReason : 'Unspecified')
                ], 400);
            }
            

            // Check for concessions
            $concession = DB::table("pwdconcessions")
                ->where('pwdpinfos_id', $pwdid)
                ->whereNotIn('servicename', ['DRTC', 'Bait-ul-Maal'])
                ->get();

            if ($concession->isNotEmpty()) {
                $pwdname = DB::table('pwdpinfos')->where('id', $concession[0]->pwdpinfos_id)->first();
                return response()->json(['pwdname' => $pwdname, 'concession' => $concession], 200);
            }

            if (!is_null($himmatcard)) {
                $dd = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->where('assigned_to', '!=', null)->exists();
                $verifier = DB::table('hc_verifier')->where('pwdpinfos_id', $pwdid)->select('verification_status')->first();
                $ddverify = DB::table('himmatcards')->select('verified')->where('pwdpinfos_id', $pwdid)->first();
                $bop_responses = DB::table('hcbop_responses')->where('hcbop_responses.responseCode', 200)->where('pwdpinfos_id', $pwdid)->first();
                $cardIssued = DB::table('hcboptrans_responses')->where('hcboptrans_responses.responseCode', 200)->where('pwdpinfos_id', $pwdid)->first();
               
               



                return response()->json([
                    'pwdpinfos_id' => $pwdid,
                    'dd' => $dd,
                    'verifier' => $verifier,
                    'ddverify' => $ddverify,
                    'pcrdpverify' => $pcrdpverify,
                    'bop' => $bop_responses,
                    'cardissue' => $cardIssued

                ], 200);
            }

            return response()->json(['error' => 'You are not eligible for the current batch.'], 400);
        }

        return response()->json(['error' => 'CNIC is required'], 400);
    }
    public function transactionHistory(Request $req, $id){

        $transactions = DB::select("
            SELECT 
                hcboptrans_responses.id,
                hcboptrans_responses.pwdpinfos_id,
                CASE
                    WHEN hcboptrans_responses.responseMessage = 'GW-SAV-03-Transaction completed Succesfully' THEN 'credit'
                    ELSE hcboptrans_responses.responseMessage
                END AS transactiontype,
                CASE
                    WHEN hcboptrans_responses.responseMessage = 'GW-SAV-03-Transaction completed Succesfully' THEN 10500
                    ELSE 0
                END AS transferamount,
                DATE_FORMAT(hcboptrans_responses.created_at, '%m/%d/%Y %h:%i:%s %p') AS adate
            FROM hcboptrans_responses
            INNER JOIN fund_transactions 
                ON hcboptrans_responses.pwdpinfos_id = fund_transactions.pwdpinfos_id
            INNER JOIN hc_accounts 
                ON hcboptrans_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
            WHERE 
                hcboptrans_responses.responseCode = '200'
                AND hcboptrans_responses.pwdpinfos_id = $id
                AND hc_accounts.batch_no IN ('Batch-1', 'Batch-2', 'Batch-3', 'Batch-3-B')
                AND hc_accounts.batch_no NOT IN ('Batch-4')
            ORDER BY hcboptrans_responses.created_at ASC
        ");


        $accounts = DB::select("select name, cnic from hc_accounts where pwdpinfos_id = '$id'");
        return response()  -> json([
            'transactions' => $transactions,
            'accounts' => $accounts,
            'status' => true
        ], 200);
    }


public function pmtupdate(){

    $bispPmt = app(BispPmtService::class);
    $pwdi = Pwdpinfo::where('pmtcheck', NULL)->take(10)->get();
foreach($pwdi as $pwd){
try{
                    $pmtResult = $bispPmt->getPmtScore($pwd->cnic);
                    echo $pmtResult['status_code'];
                    if ($pmtResult['success']) {
                        $pmtcode                    = $pmtResult['pmt_score'];

                        $assessmentreport           = Pwdpinfo::find($pwd->id);
                        $assessmentreport->pmtscore = $pmtcode;
                        $assessmentreport->pmtcheck = "1";
                        $assessmentreport->update();
                         sleep(1);
                    }
                    else{
                        $assessmentreport           = Pwdpinfo::find($pwd->id);
                        $assessmentreport->pmtcheck = "0";
                    }
                }
                catch(\Exception $ex) {
 $assessmentreport           = Pwdpinfo::find($pwd->id);
                        $assessmentreport->pmtscore = "Cnic does not exits";
                        $assessmentreport->pmtcheck = "2";
                        $assessmentreport->update();
                }
                }
sleep(1);
return view('jodilkrtahai');
                return Redirect::to('/api/pmt/updatepwdpinfo');
}
public function notexistpmt(Request $request)
{
    $cnicParam = $request->query('cnic');   

 
    $cnics = json_decode($cnicParam, true);

    if (!is_array($cnics)) {
        return response()->json([
            'error' => 'Invalid CNIC array format'
        ], 400);
    }

    $pwdi = Pwdpinfo::whereIn('cnic', $cnics)->get();
     ;
     // dd($pwdi);
    $bispPmt = app(BispPmtService::class);
    foreach ($pwdi as $pwd) {
        try {
            $pmtResult = $bispPmt->getPmtScore($pwd->cnic);
echo $pmtResult['status_code'];
            if ($pmtResult['success']) {
                $pmtcode                    = $pmtResult['pmt_score'];

                $assessmentreport           = Pwdpinfo::find($pwd->id);
                $assessmentreport->pmtscore = $pmtcode;
                $assessmentreport->pmtcheck = "3";
                $assessmentreport->update();
                sleep(1);
            } else {
                $assessmentreport           = Pwdpinfo::find($pwd->id);
                $assessmentreport->pmtscore = "Cnic does not exits";
                $assessmentreport->pmtcheck = "3";
                $assessmentreport->update();
            }
        } catch (\Exception $ex) {
            $assessmentreport           = Pwdpinfo::find($pwd->id);
            $assessmentreport->pmtscore = "Cnic does not exits";
            $assessmentreport->pmtcheck = "22";
            $assessmentreport->update();
        }
    }
    sleep(1);
    return view('jodilkrtahai');
    return Redirect::to('/api/notexistpmt/updatepwdpinfos');
}
    public function pmtupdates()
    {
        $bispPmt = app(BispPmtService::class);
        $pwdi = Pwdpinfo::where('pmtcheck','!=', 3)
          ->whereIn('id', ['277692',
'343312',
'275829',
'159679',
'84405',
'160055',
'340419',
'4984',
'11125',
'260195',
'306264',
'315420',
'322501',
'180973',
'8278',
'238756',
'206220',
'56404',
'277518',
'252786',
'229425',
'278052',
'250386',
'294101',
'128692',
'240963',
'348536',
'118179',
'232346',
'337993',
'70379',
'122602',
'91808',
'176030',
'214992',
'112086',
'83222',
'129025',
'253215',
'116470',
'354284',
'291928',
'148612',
'232874',
'29497',
'369491',
'51583',
'144069',
'303700',
'126966',
'168943',
'105875',
'201701',
'53182',
'154707',
'314234',
'60903',
'307792',
'96242',
'244520',
'227386',
'293876',
'79215',
'327017',
'57573',
'204176',
'307529',
'302915',
'62869',
'19139',
'365926',
'361091',
'269258',
'243548',
'197139',
'190909',
'318888',
'112808',
'254609',
'288842',
'168925',
'141550',
'251186',
'266155',
'53359',
'172923',
'231105',
'292676',
'102364',
'177906',
'19695',
'67012',
'185751',
'207487',
'37918',
'168374',
'167008',
'198540',
'89413',
'128280',
'339990',
'290264',
'319018',
'181479',
'208604',
'311736',
'287395',
'396385',
'118505',
'177901',
'224132',
'35004',
'178017',
'220998',
'171461',
'179994',
'158635',
'225196',
'138733',
'85678',
'164575',
'49839',
'91247',
'119774',
'373803',
'55417',
'83395',
'178770',
'162523',
'189038',
'199544',
'320126',
'232515',
'293145',
'141148',
'223432',
'53075',
'169489',
'189561',
'151021',
'114093',
'149048',
'307099',
'145587',
'230642',
'144483',
'307762',
'317999',
'306493',
'113235',
'300185',
'154041',
'268165',
'171851',
'212619',
'182311',
'104696',
'76230',
'154506',
'111353',
'182658',
'291999',
'139906',
'95999',
'201873',
'60178',
'277633',
'155469',
'211296',
'103344',
'209428',
'178004',
'318817',
'203741',
'156951',
'156707',
'46139',
'235258',
'75730',
'277499',
'306953',
'339054',
'44047',
'232169',
'250289',
'276924',
'109724',
'228161',
'270430',
'152758',
'40279',
'78585',
'158383',
'304490',
'330617',
'314076',
'37107',
'30005',
'243405',
'167711',
'224647',
'311722',
'315072',
'59561',
'299100',
'133823',
'208226',
'236286',
'63904',
'23902',
'243574',
'172814',
'171419',
'167757',
'126132',
'271827',
'339049',
'322472',
'277418',
'307258',
'204718',
'206146',
'304992',
'23402',
'28358',
'291531',
'93859',
'205176',
'144235',
'178207',
'142703',
'127051',
'126635',
'268524',
'307708',
'28318',
'125674',
'181543',
'140957',
'82915',
'30198',
'207305',
'319402',
'281386',
'325761',
'262821',
'172763',
'240239',
'194084',
'2589',
'149439',
'180729',
'190257',
'26339',
'183929',
'243656',
'315333',
'260898',
'31667',
'173355',
'124617',
'27914',
'269012',
'324077',
'221822',
'123163',
'104009',
'173354',
'102375',
'77654',
'79359',
'216399',
'97093',
'132375',
'275350',
'195522',
'140825',
'277020',
'300739',
'10243',
'157912',
'125958',
'301211',
'129836',
'125827',
'228906',
'225337',
'218560',
'325148',
'66333',
'272779',
'92687',
'297264',
'275348',
'155672',
'135744',
'402166',
'420505',
'374102',
'213594',
'302190',
'189068',
'377305',
'361412',
'206809',
'206580',
'1704',
'234179',
'258326',
'149738',
'315483',
'115943',
'377455',
'272903',
'198107',
'322387',
'315914',
'346315',
'284680',
'315594',
'421911',
'357477',
'188635',
'215877',
'408896',
'422726',
'54737',
'130799',
'209913',
'362825',
'310634',
'179052',
'311484',
'221034',
'214880',
'12423',
'190361',
'271898',
'365339',
'391468',
'421592',
'210960',
'179200',
'387561',
'68369',
'243666',
'417119',
'180239',
'409534',
'421928',
'305109',
'139753',
'207571',
'187816',
'188753',
'222167',
'146835',
'125571',
'141914',
'73347',
'190142',
'110485',
'190685',
'230381',
'213649',
'128989',
'186962',
'224822',
'201299',
'263782',
'202444',
'292924',
'184413',
'191353',
'284688',
'191361',
'60356',
'255630',
'18674',
'209978',
'262192',
'204536',
'173719',
'97862',
'245227',
'290325',
'254708',
'163916',
'267004',
'387136',
'226063',
'279946',
'400309',
'400305',
'352967',
'74235',
'288870',
'358535',
'343380',
'119194',
'18531',
'91191',
'7208',
'213662',
'228825',
'40306',
'180835',
'228854',
'202603',
'294008',
'59774',
'268291',
'303196',
'367673',
'281699',
'181226',
'185787',
'78178',
'144173',
'254797',
'321456',
'284430',
'391784',
'385999',
'183856',
'309368',
'289409',
'410949',
'173647',
'317274',
'413672',
'104825',
'410614',
'116181',
'156537',
'408978',
'248935',
'39399',
'281836',
'408970',
'140379',
'298728',
'174655',
'328641',
'204206',
'189513',
'95678',
'251701',
'208263',
'255971',
'174240',
'204907',
'16100',
'338441',
'324899',
'301955',
'129350',
'285173',
'173940',
'194558',
'25119',
'135755',
'331321',
'94290',
'227668',
'109443',
'182895',
'94224',
'80981',
'313504',
'137600',
'91465',
'93173',
'38099',
'233780',
'191363',
'285990',
'205587',
'107214',
'225636',
'82087',
'116179',
'220413',
'132103',
'395740',
'200189',
'152003',
'430703',
'378516',
'169416',
'222551',
'263598',
'223058',
'318461',
'222508',
'303562',
'386726',
'361839',
'152451',
'174901',
'220133',
'168314',
'166587',
'79668']) // Replace with your actual IDs
        ->take(10)->get();
        $bispPmt = app(BispPmtService::class);
        foreach ($pwdi as $pwd) {
            try {
                $pmtResult = $bispPmt->getPmtScore($pwd->cnic);
                    echo $pmtResult['status_code'];
                if ($pmtResult['success']) {
                    $pmtcode                    = $pmtResult['pmt_score'];

                    $assessmentreport           = Pwdpinfo::find($pwd->id);
                    $assessmentreport->pmtscore = $pmtcode;
                    $assessmentreport->pmtcheck = "3";
                    $assessmentreport->update();
                    sleep(1);
                } else {
                    $assessmentreport           = Pwdpinfo::find($pwd->id);
                    $assessmentreport->pmtcheck = "0";
                }
            } catch (\Exception $ex) {
                $assessmentreport           = Pwdpinfo::find($pwd->id);
                $assessmentreport->pmtscore = "Cnic does not exits";
                $assessmentreport->pmtcheck = "22";
                $assessmentreport->update();
            }
        }
        sleep(1);
        return view('jodilkrtahai');
        return Redirect::to('/api/pmt/updatepwdpinfos');
    }


public function pmteupdate(){

    $bispPmt = app(BispPmtService::class);
    $pwdi = Pwdpinfo::where('pmtcheck', NULL)
    ->orderBy('id', 'desc') // or 'created_at' or another relevant column
    ->take(100)
    ->get();

foreach($pwdi as $pwd){
try{
                    $pmtResult = $bispPmt->getPmtScore($pwd->cnic);
              echo $pmtResult['status_code'];
                    if ($pmtResult['success']) {
                        $pmtcode                    = $pmtResult['pmt_score'];

                        $assessmentreport           = Pwdpinfo::find($pwd->id);
                        $assessmentreport->pmtscore = $pmtcode;
                        $assessmentreport->pmtcheck = "1";
                        $assessmentreport->update();
                         sleep(1);
                    }
                    else{
                        $assessmentreport           = Pwdpinfo::find($pwd->id);
                        $assessmentreport->pmtcheck = "0";
                    }
                }
                catch(\Exception $ex) {
 $assessmentreport           = Pwdpinfo::find($pwd->id);
                        $assessmentreport->pmtscore = "Cnic does not exits";
                        $assessmentreport->pmtcheck = "2";
                        $assessmentreport->update();
                }
                }
sleep(1);
return view('jodilkrtahai');
                return Redirect::to('/api/pmte/updatepwdpinfo');
}





public function status_cnic(Request $request)
{
    ini_set('max_execution_time', 1000);

    // Validate request parameters
    $validator = Validator::make($request->all(), [
        'from' => 'required',
        'to' => 'required',
        'sms' => 'required',
        'ts' => 'required',
        'smsc' => 'required',
        'coding' => 'required',
        'charset' => 'required',
        'type' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'failed',
            'message' => $validator->errors()->first()
        ]);
    }
      $fromNumber = $request->input('from');
   $fromNumber = preg_replace('/\D/', '', $fromNumber);

            if (strpos($fromNumber, '92') === 0) {
                $fromNumber = '0' . substr($fromNumber, 2);
            }
    // Extract parameters

    $toNumber = $request->input('to');
    $sms = $request->input('sms');
    $ts = $request->input('ts');
    $smsc = $request->input('smsc');
    $coding = $request->input('coding');
    $charset = $request->input('charset');
    $type = $request->input('type');
    $parts = explode(' ', $sms);

    // Default to empty CNIC if not provided
    $cnic = isset($parts[1]) ? $parts[1] : '';

    // Validate CNIC: must be exactly 13 digits and numeric, or handle missing CNIC
    if ($cnic === '' || !preg_match('/^\d{13}$/', $cnic)) {
        $responseMessage =   'غلط SMS فارمیٹ۔ براہ کرم "HC" کے بعد 13 ہندسوں کا درست  نمبر درج کریں۔'   ;

        // Log invalid CNIC attempt in msgtwoways
        DB::table('msgtwoways')->insert([
            'cnic' => $cnic ?: null,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    // Check if user exists
    $userExists = DB::table('users')->where('cnic', $cnic)->exists();
    $pwdpinfo = DB::table('pwdpinfos')->where('cnic', $cnic)->first();

    if (!$pwdpinfo) {
        $responseMessage = $userExists
            ? 'آپ "ہمت کارڈ" کے لیے اہل نہیں ہیں کیونکہ آپ کا قومی شناختی کارڈ ڈی پی ایم آئی ایس میں رجسٹرڈ نہیں ہے۔ براہِ کرم پہلے خود کو ڈی پی ایم آئی ایس میں رجسٹر کروائیں۔'
            : 'آپ اس پروگرام کے لیے اہل نہیں ہیں، کیونکہ آپ کا سی این آئی سی رجسٹرڈ نہیں ہے۔ مزید معلومات کے لیے ویب سائٹ وزٹ کریں۔';

        // Log message in msgtwoways
        DB::table('msgtwoways')->insert([
            'cnic' => $cnic,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    $pwdpinfos_id = $pwdpinfo->id;

    // Pre-fetch all related data
    $transactionNumbers = DB::table('fund_transactions')
        ->where('pwdpinfos_id', $pwdpinfos_id)
        ->pluck('transaction_no')
        ->toArray();

    $hasResponse200 = DB::table('hcboptrans_responses')
        ->where('pwdpinfos_id', $pwdpinfos_id)
        ->where('responseCode', '200')
        ->exists();

    $hcAccount = DB::table('hc_accounts')
        ->where('pwdpinfos_id', $pwdpinfos_id)
        ->first();

    // Deceased check
    $isDeceased = DB::table('hc_verifier')
        ->where('pwdpinfos_id', $pwdpinfos_id)
        ->where('verification_status', 'like', '%died%')
        ->exists();

    if ($isDeceased || (
        $hcAccount && $hasResponse200 &&
        (in_array($hcAccount->soft_del, ['customer is deceased']) || $hcAccount->bvs_status == '9')
    )) {
        if (in_array(3, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی تین قسطیں کامیابی سے موصول ہو چکی ہیں، تاہم چوتھی قسط اس لیے مسترد کر دی گئی ہے کیونکہ رجسٹرڈ شناختی کارڈ کے حامل شخص کا انتقال ہو چکا ہے۔';
        } elseif (in_array(2, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی دو قسطیں موصول ہو چکی ہیں، تاہم تیسری قسط اس لیے مسترد کر دی گئی ہے کیونکہ رجسٹرڈ شناختی کارڈ کے حامل شخص کا انتقال ہو چکا ہے۔';
        } else {
            $responseMessage = 'آپ کی "ہمت کارڈ" کی ٹرانزیکشن مسترد کر دی گئی ہے کیونکہ درج ذیل رجسٹرڈ شناختی کارڈ کے حامل شخص کا انتقال ہو چکا ہے۔';
        }

        DB::table('msgtwoways')->insert([
            'cnic' => $cnic,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    // PMT Score exceeded check
    if ($hcAccount && $hasResponse200 && in_array($hcAccount->soft_del, ['pmt updated'])) {
        if (in_array(3, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی تین قسطیں کامیابی سے موصول ہو چکی ہیں، تاہم چوتھی قسط اس لیے مسترد کر دی گئی ہے کیونکہ آپ کا پی ایم ٹی اسکور مقررہ حد 45 سے زیادہ ہے۔';
        } elseif (in_array(2, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی دو قسطیں موصول ہو چکی ہیں، تاہم تیسری قسط اس لیے مسترد کر دی گئی ہے کیونکہ آپ کا پی ایم ٹی اسکور 45 کی مقررہ حد سے زیادہ ہے۔';
        } else {
            $responseMessage = 'آپ کی ٹرانزیکشن مسترد کر دی گئی ہے کیونکہ رجسٹرڈ فرد کا پی ایم ٹی اسکور 45 کی حد سے تجاوز کر چکا ہے۔';
        }

        DB::table('msgtwoways')->insert([
            'cnic' => $cnic,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    // CNIC Updated check
    if ($hcAccount && $hasResponse200 && $hcAccount->soft_del === 'cnic updated') {
        if (in_array(3, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی تین قسطیں کامیابی سے موصول ہو چکی ہیں، تاہم چوتھی قسط اس لیے مسترد کر دی گئی ہے کیونکہ رجسٹرڈ شناختی کارڈ کی معلومات اپ ڈیٹ ہو چکی ہیں۔';
        } elseif (in_array(2, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی دو قسطیں موصول ہو چکی ہیں، تاہم آپ کی اگلی ٹرانزیکشن مسترد کر دی گئی ہے کیونکہ رجسٹرڈ شناختی کارڈ کی معلومات اپ ڈیٹ ہو چکی ہیں۔';
        } else {
            $responseMessage = 'آپ کی ٹرانزیکشن مسترد کر دی گئی ہے کیونکہ رجسٹرڈ شناختی کارڈ کی معلومات اپ ڈیٹ ہو چکی ہیں۔';
        }

        DB::table('msgtwoways')->insert([
            'cnic' => $cnic,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    // Fit to work updated
    if ($hcAccount && $hasResponse200 && $hcAccount->soft_del === 'fittowork updated') {
        if (in_array(3, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی تین قسطیں کامیابی سے موصول ہو چکی ہیں، تاہم چوتھی قسط اس لیے مسترد کر دی گئی ہے کیونکہ آپ کام کرنے کے قابل ہیں۔';
        } elseif (in_array(2, $transactionNumbers)) {
            $responseMessage = 'آپ کو "ہمت کارڈ" کی پہلی دو قسطیں موصول ہو چکی ہیں، تاہم تیسری قسط اس لیے مسترد کر دی گئی ہے کیونکہ آپ کام کرنے کے قابل ہیں۔';
        } else {
            $responseMessage = 'آپ کی ٹرانزیکشن مسترد کر دی گئی ہے کیونکہ رجسٹرڈ شناختی کارڈ کے حامل فرد کام کرنے کے قابل ہیں۔';
        }

        DB::table('msgtwoways')->insert([
            'cnic' => $cnic,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    // Concessions check
    if (DB::table('concessions')->where('pwdpinfos_id', $pwdpinfos_id)->exists()) {
        $responseMessage = 'آپ "ہمت کارڈ" کے لیے اہل نہیں ہیں کیونکہ آپ کا قومی شناختی کارڈ حکومت کے دیگر فلاحی پروگراموں میں رجسٹرڈ ہے۔';

        DB::table('msgtwoways')->insert([
            'cnic' => $cnic,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    // Fit to work checks
    $assessment = DB::table('assessmentreports')
        ->where('pwdpinfos_id', $pwdpinfos_id)
        ->first();

    if ($assessment) {
        if (strtolower($assessment->fittowork) === 'yes') {
            $responseMessage = 'آپ "ہمت کارڈ" کے لیے اہل نہیں ہیں کیونکہ آپ کام کرنے کے قابل ہیں۔';

            DB::table('msgtwoways')->insert([
                'cnic' => $cnic,
                'from' => $fromNumber,
                'to' => $toNumber,
                'sms' => $sms,
                'ts' => $ts,
                'smsc' => $smsc,
                'coding' => $coding,
                'charset' => $charset,
                'type' => $type,
                'message' => $responseMessage,
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Send SMS
            $this->sendStatusSMS($fromNumber, $responseMessage);

            return response()->json([
                'status' => 'success',
                'message' => 'message received successfully'
            ], 200);
        } elseif (strtolower($assessment->fittowork) === 'no' && is_null($assessment->regn)) {
            $responseMessage = 'آپ "ہمت کارڈ" کے لیے اہل نہیں ہیں کیونکہ آپ کے پاس باقاعدہ جاری کردہ معذوری سرٹیفکیٹ موجود نہیں ہے۔';

            DB::table('msgtwoways')->insert([
                'cnic' => $cnic,
                'from' => $fromNumber,
                'to' => $toNumber,
                'sms' => $sms,
                'ts' => $ts,
                'smsc' => $smsc,
                'coding' => $coding,
                'charset' => $charset,
                'type' => $type,
                'message' => $responseMessage,
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Send SMS
            $this->sendStatusSMS($fromNumber, $responseMessage);

            return response()->json([
                'status' => 'success',
                'message' => 'message received successfully'
            ], 200);
        }
    }

    // Final approved response
    if ($userExists) {
        $responseMessage = 'آپ کا شناختی کارڈ رجسٹرڈ ہے، آپ کی درخواست آگے بھیج دی گئی ہے۔ تصدیق کے بعد آپ کو ہمت کارڈ جاری کیا جائے گا۔';

        DB::table('msgtwoways')->insert([
            'cnic' => $cnic,
            'from' => $fromNumber,
            'to' => $toNumber,
            'sms' => $sms,
            'ts' => $ts,
            'smsc' => $smsc,
            'coding' => $coding,
            'charset' => $charset,
            'type' => $type,
            'message' => $responseMessage,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    // Default fallback
    $responseMessage = 'آپ اس پروگرام کے لیے اہل نہیں ہیں، کیونکہ آپ کا سی این آئی سی رجسٹرڈ نہیں ہے۔';

    DB::table('msgtwoways')->insert([
        'cnic' => $cnic,
        'from' => $fromNumber,
        'to' => $toNumber,
        'sms' => $sms,
        'ts' => $ts,
        'smsc' => $smsc,
        'coding' => $coding,
        'charset' => $charset,
        'type' => $type,
        'message' => $responseMessage,
        'status' => 0,
        'created_at' => now(),
        'updated_at' => now(),
        ]);

        // Send SMS
        $this->sendStatusSMS($fromNumber, $responseMessage);

        return response()->json([
            'status' => 'success',
            'message' => 'message received successfully'
        ], 200);
    }

    /**
     * Send status SMS to the provided phone number
     *
     * @param string $phoneNumber
     * @param string $message
     * @return void
     */
    private function sendStatusSMS($phoneNumber, $message)
    {
        // Prepare SMS data
        $securityKey = config('services.messagepitb.securityKey2');
        $smsText = $message; // Use the status message directly
        $smsLanguage = 'urdu'; // Set to Urdu since messages are in Urdu

        $model = [
            'phone_no' => $phoneNumber,
            'sms_text' => $smsText,
            'sec_key' => $securityKey,
            'sms_language' => $smsLanguage
        ];

        // Build POST data
        $post_string = http_build_query($model);

        // Get SMS service URL from config
        $url = config('services.messagepitb.url');

        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($post_string)]);

        // Execute cURL request
        $curl_response = curl_exec($ch);
        curl_close($ch);

        // Optional: Log the SMS sending response for debugging
        // Log::info('SMS Response', ['response' => $curl_response]);
    }



public function sendPendingSMS(Request $request)
{
    // Default: pehla message. ?msg=1 pe doosra (BOP branch) message.
    if ((int) $request->query('msg', $request->input('msg', 0)) === 1) {
        $messageText = "محکمہ اسپیشل ایجوکیشن پنجاب اور محکمہ سوشل ویلفیئر و بیت المال پنجاب کی جانب سے جاری کردہ ہمت کارڈ کےتحت آپ کے اکاؤنٹ میں رقم موجود ہے۔ براہِ کرم اپنی رقم نکلوانے کے لیے قریبی بینک آف پنجاب (BOP) برانچ سے رجوع کریں";
    } else {
        $messageText = "براہ کرم مطلع کیا جاتا ہے کہ آپ کے اکاؤنٹ میں رقم موجود ہے، مہربانی فرما کر اسے نکال لیں۔";
    }
    $phoneNumbers = DB::table('hc_transpending_sms')
        ->select('phone')
        ->wherenull('check')
        ->distinct()
         ->limit(50)
        ->get();



    foreach ($phoneNumbers as $row) {
        $phone = $row->phone;
        $securityKey = config('services.messagepitb.securityKey');
        $dataNumber = $phone;

        $smsText = $messageText;
        // Insert SMS log with 'pending' status
        DB::table('hc_transpending_sms')
                ->where('phone', $phone)
                ->update([
                    'check' => 1
                ]);
$createdAt = now();
        $model = array(
            'phone_no' => $dataNumber,
            'sms_text' => $smsText,
            'sec_key' => $securityKey,
            'sms_language' => 'urdu'
        );

        $post_string = http_build_query($model);
        $url = config('services.messagepitb.url');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));

        $curl_response = curl_exec($ch);


       $gr = $curl_response;
        $res_txt = json_decode($gr);

       print_r($res_txt). "<br>";
        $curl_error = curl_error($ch);
        // Identify the record to update

        //  dd($curl_error,$curl_response);
        // Update SMS log based on response
        if ($curl_error || !$curl_response) {
            DB::table('sms_logs')->insert([
                'status' => 'failed',
                 'phone_no' => $dataNumber,
            'message' => $smsText,
                'error' => $curl_error ?: 'No response from API',
                'updated_at' => now(),
            ]);
        } else {
            $res_txt = json_decode($curl_response, true);
            if ($res_txt && isset($res_txt['status']) && $res_txt['status'] === 'success') {
                DB::table('sms_logs')->insert([
                    'status' => 'sent',
                     'phone_no' => $dataNumber,
            'message' => $smsText,
                    'error' => null,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('sms_logs')->insert([
                    'status' => 'failed',
                    'error' => $res_txt['message'] ?? 'Unknown error',
                     'phone_no' => $dataNumber,
            'message' => $smsText,
                    'updated_at' => now(),
                ]);
            }
        }

        curl_close($ch);
    }

        return view('jodilkrtahai');
    }

// nadra api working


  public function generateToken(Request $request)
    {
        // Step 1: Validate input
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'secret_key' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Step 2: Find client by username
        $apiClient = ApiClient::where('username', $request->username)->first();

        // Step 3: Verify credentials
        if (!$apiClient || !Hash::check($request->secret_key, $apiClient->secret_key)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid username or secret key'
            ], 401);
        }

        // NEW: if an unexpired token already exists, do not generate another
        if ($apiClient->isTokenValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Existing token still valid, please use the previous token',
            ], 200);
        }

        // Step 4: Generate new token (20‑min expiry)
        $token = $apiClient->generateToken();

        // Step 5: Return response with token
        return response()->json([
            'success' => true,
            'message' => 'Token generated successfully',
        ]);
    }

 
 public function getCitizenData(Request $request)
{
    // ========== STEP 1: INPUT VALIDATION ==========
    $validator = Validator::make($request->all(), [
        'cnic_bform' => 'required|string|size:13'
    ]);

    if ($validator->fails()) {
        $errors = $validator->errors();
        $message = 'Validation failed.';

        if ($errors->has('cnic_bform')) {
            $message = 'Invalid CNIC/BFORM. It must be exactly 13 characters long. Please rewrite and try again.';
        }

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors
        ], 422);
    }

    $identifier = $request->cnic_bform;

    // ========== STEP 2: FETCH DATA ==========
    try {
        // Find citizen by CNIC/BFORM with disability name from typeofds
        $citizen = DB::table('pwdpinfos')
            ->leftJoin('typeofds', 'pwdpinfos.typeofd', '=', 'typeofds.id')
            ->where('pwdpinfos.cnic', $identifier)
            ->select(
                'pwdpinfos.*',
                'typeofds.name as disability_name'
            )
            ->first();

        if (!$citizen) {
            return response()->json([
                'success' => false,
                'message' => 'No record found for the provided CNIC/BFORM'
            ], 404);
        }

        // Fetch latest assessment report for certificate number
        $assessment = DB::table('assessmentreports')
            ->where('pwdpinfos_id', $citizen->id)
            ->latest('created_at')
            ->first();

        // ========== STEP 3: RETURN COMBINED RESPONSE ==========
        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => [
                'cnic_bform'                    => $citizen->cnic,
                'name'                          => trim($citizen->firstname . ' ' . $citizen->lastname),
                'father_name'                   => $citizen->father_spouse_name,
                'marital_status'                => $citizen->maritalstatus,
                'date_of_birth'                 => $citizen->dob,
                'disability_certificate_number' => $assessment->regnum ?? null,
                'disability_name'               => $citizen->disability_name,
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error fetching data',
            'error'   => $e->getMessage()
        ], 500);
    }
}

 
    public function refreshToken(Request $request)
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'No token provided'
            ], 401);
        }

        $apiClient = ApiClient::where('api_token', $token)->first();
        
        if (!$apiClient) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token'
            ], 401);
        }

        // Generate new token (20-min expiry)
        $newToken = $apiClient->generateToken();

        return response()->json([
            'success' => true,
            'message' => 'Token refreshed successfully',
            'token' => $newToken,
            'expires_at' => $apiClient->token_expires_at->format('Y-m-d H:i:s')
        ]);
    }

  
    public function revokeToken(Request $request)
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'No token provided'
            ], 401);
        }

        $apiClient = ApiClient::where('api_token', $token)->first();
        
        if ($apiClient) {
            $apiClient->api_token = null;
            $apiClient->token_expires_at = null;
            $apiClient->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Token revoked successfully'
        ]);
    }


    private function fetchFromNADRA($identifier)
    {
        // MOCK DATA - Replace with actual NADRA API
        $mockNADRAData = [
            '12345-6789012-3' => [
                'name' => 'Muhammad Ali',
                'father_name' => 'Muhammad Khan',
                'marital_status' => 'Married',
                'date_of_birth' => '1985-06-15'
            ],
            '12345-6789012-4' => [
                'name' => 'Fatima Bibi',
                'father_name' => 'Ahmed Hassan',
                'marital_status' => 'Single',
                'date_of_birth' => '1992-03-22'
            ]
        ];

        return $mockNADRAData[$identifier] ?? [
            'name' => 'Demo User',
            'father_name' => 'Demo Father',
            'marital_status' => 'Unknown',
            'date_of_birth' => '1990-01-01'
        ];

      
    }

   
    private function fetchFromPITB($identifier)
    {
        // MOCK DATA - Replace with actual PITB API
        $mockPITBData = [
            '12345-6789012-3' => [
                'certificate_number' => 'DISC-2024-00123',
                'disability_name' => 'Physical Disability'
            ],
            '12345-6789012-5' => [
                'certificate_number' => 'DISC-2024-00456',
                'disability_name' => 'Visual Impairment'
            ]
        ];

        return $mockPITBData[$identifier] ?? [];

        
    }
 public function sync(Request $request)
    {
        try {
            $applicantId = $request->input('applicant_id');

            // If applicant_id provided, sync single
            if ($applicantId) {
                $request->validate([
                    'applicant_id' => 'required|integer'
                ]);

                Log::info('MKB single sync triggered via API', [
                    'applicant_id' => $applicantId,
                    'user_id' => auth()->id(),
                    'ip' => $request->ip()
                ]);

                $result = $this->adwcApiService->sendStatusUpdate($applicantId, null);

                if ($result['success'] ?? false) {
                    return response()->json([
                        'success' => true,
                        'message' => 'MKB status synced successfully',
                        'data' => $result
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => $result['error'] ?? $result['message'] ?? 'Failed to sync status',
                        'data' => $result
                    ], 400);
                }
            }

            // Otherwise, sync all
            Log::info('MKB bulk sync triggered via API', [
                'user_id' => auth()->id(),
                'ip' => $request->ip()
            ]);

            $result = $this->adwcApiService->syncAll();

            return response()->json([
                'success' => true,
                'message' => 'MKB sync completed successfully',
                'data' => [
                    'total' => $result['total'] ?? 0,
                    'success' => $result['success'] ?? 0,
                    'failed' => $result['failed'] ?? 0,
                    'skipped' => $result['skipped'] ?? 0,
                    'details' => $result['details'] ?? []
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('MKB sync API error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to sync MKB: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get MKB sync status summary from ADWC database
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSyncStatus()
    {
        try {
            $stats = DB::connection('mysql11')
                ->table('adwc_api_logs')
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('COUNT(CASE WHEN response_status = 200 THEN 1 END) as successful'),
                    DB::raw('COUNT(CASE WHEN response_status != 200 OR response_status IS NULL THEN 1 END) as failed'),
                    DB::raw('MAX(created_at) as last_sync')
                )
                ->where('stage', 'MKB_SYNC')
                ->first();

            $pending = DB::connection('mysql11')
                ->table('adwc_applications as aa')
                ->leftJoin('devices', DB::raw('CAST(aa.sub_category AS UNSIGNED)'), '=', 'devices.id')
                ->where('devices.cm', 1)
                ->where('aa.source', ApplicationService::SOURCE_MKB)
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_syncs' => $stats->total ?? 0,
                    'successful' => $stats->successful ?? 0,
                    'failed' => $stats->failed ?? 0,
                    'last_sync' => $stats->last_sync,
                    'pending_applications' => $pending
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Get MKB sync status error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get sync status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sync logs for a specific application from ADWC database
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSyncLogs(Request $request)
    {
        $request->validate([
            'applicant_id' => 'required|integer',
            'limit' => 'nullable|integer|min:1|max:100'
        ]);

        try {
            $applicantId = $request->input('applicant_id');
            $limit = $request->input('limit', 20);

            $logs = DB::connection('mysql11')
                ->table('adwc_api_logs')
                ->where('applicant_id', $applicantId)
                ->whereIn('stage', ['MKB_SYNC', 'MKB_SYNC_ERROR'])
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'applicant_id' => $applicantId,
                    'total' => $logs->count(),
                    'logs' => $logs->map(function ($log) {
                        return [
                            'id' => $log->id,
                            'stage' => $log->stage,
                            'response_status' => $log->response_status,
                            'error_message' => $log->error_message,
                            'created_at' => $log->created_at,
                            'request_payload' => json_decode($log->request_payload, true),
                            'response_body' => json_decode($log->response_body, true)
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Get MKB sync logs error', [
                'applicant_id' => $applicantId ?? null,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get sync logs: ' . $e->getMessage()
            ], 500);
        }
    }
  
}
