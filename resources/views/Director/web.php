<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PwdpinfoController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalboardController;
use App\Http\Controllers\DocregController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserControlller;
use App\Http\Controllers\Auth\UserregControlller;
use App\Http\Controllers\PWDSTATController;
use App\Http\Controllers\AssessmentreportboardController;
use App\Http\Controllers\MaindashboardController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DcertificateController;
use App\Http\Controllers\VerificationcertificateController;
use App\Http\Controllers\DrtcController;
use App\Http\Controllers\DdController;
use App\Http\Controllers\DdenableController;
use App\Http\Controllers\PACController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\AssessmentRecheckController;
use App\Http\Controllers\Hash;
use App\Http\Controllers\PacUsersController;
use App\Http\Controllers\Recontroller;
use App\Http\Controllers\THQController;
use App\Http\Controllers\PcrdpdrtcController;
use App\Http\Controllers\EntityformController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\NashemanController;
// use App\Http\Controllers\PwdeduController;
// use App\Http\Controllers\CountryStateCityController;
use App\Http\Controllers\PSPAController;
use App\Http\Controllers\NadraController;
use App\Http\Controllers\ReassessmentController;
use App\Http\Controllers\FocalPersonController;
use Spatie\Analytics\Period;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/Analyticsd', function () {

  $popular = Analytics::fetchMostVisitedPages(Period::days(7), 5);
dd($popular);
    return view('welcome', ['analyticsData' => $analyticsData]);
}); 
Route::get('/', function () {
    return view('newdashboard2');
});
Route::get('/dummy', function () {
    return view('dpregformviews.dcertificate.copycertificate');
});
Route::get('/inauguration', function () {
    return view('inauguration');
});
Route::get('/newdashboard', function () {
    return view('newdashboard');
});
Route::get('/newdashboard2', function () {
    return view('newdashboard2');
});
Route::get('/ngo', function () {
    return view('ngo');
});
Route::get('/privacy_policy', function () {
    return view('privacy_policy');
});
Route::get('/TaggingApp', function () {
    return view('Taggingpost');
});
Route::get('/Tagg', function () {
    return view('tagg');
});
//password
Route::get('/news', function () {
    return view('auth.forgetpass');
});


Route::get('/GetDpmisSOP',
[HomeController::class, 'GetDpmisSOP']);
Route::get('/otps', [App\Http\Controllers\Auth\RegisterController::class, 'sendotp']);
Route::get('/votp', [App\Http\Controllers\Auth\RegisterController::class, 'verifyotp']);
Route::get('/newpass', [App\Http\Controllers\Auth\RegisterController::class, 'newpass']);
// enable
Route::get('/enable', function () {
    return view('DD/enable');
});
Route::get('/enableassigntask',[DdenableController::class, 'assigntask']);

Route::post('/enableupdateswoname/{id}',[DdenableController::class, 'updateswoname'])->name('enable.storeswoname');

Route::get('/apk', [App\Http\Controllers\PWDSTATController::class, 'getDownload'])->name('apk');
Route::get('/video', [App\Http\Controllers\PWDSTATController::class, 'getDownloadv'])->name('video');
// Route::get('/we', function () {
//     return view('welcome');
// });
Route::get('/stat', [App\Http\Controllers\PWDSTATController::class, 'statDrtc'])->name('statdrtc');
Route::get('/we', [PWDSTATController::class,'index'])->name('we');
// Verification routes
Route::get('/verification', function () {
    return view('verification.verificationcertificate');
});
Route::get('/analytics', [VerificationcertificateController::class, 'analytics']);
Route::post('/verificationresult', [VerificationcertificateController::class, 'show']);
Route::get('/certificateresult/{id}', [VerificationcertificateController::class, 'certificateresult']);
Route::get('/verificationresult1', [VerificationcertificateController::class, 'index']);
Route::get('/olddataverification', function () {
    return view('verification.verificationcertificateold');
});
Route::get('/olddataverification2015', function () {
    return view('verification.verificationcertificateold2015');
});
Route::post('/verificationresultold', [VerificationcertificateController::class, 'oldshow']);
Route::post('/verificationresultold2015', [VerificationcertificateController::class, 'oldshow2015']);
Route::get('/PCRDP/{regdt}/{regd}/{regb}-PB-{regn}', [VerificationcertificateController::class, 'newshow'])->name('ver');
Route::get('/PCRDP/{regdt}/{regd1}/{regd2}/{regb}-PB-{regn}', [VerificationcertificateController::class, 'newshow1'])->name('ver1');
// register province dropdown
Route::get('/province-distric-board', [App\Http\Controllers\Auth\RegisterController::class, 'regprovince']);
Route::post ('/get-bdistrict-by-province', [App\Http\Controllers\Auth\RegisterController::class, 'regbdistrict']);
Route::post ('/get-mboard-by-bdistrict', [App\Http\Controllers\Auth\RegisterController::class, 'regmboard']);
// data before 2015 archieve routes for certificates only
Route::get('/archive', function () {
    return view('qavendor.olddata');
});
Route::get('/bd', function () {
    return view('qavendor.bds');
});
Route::get ('/binfo', [App\Http\Controllers\OlddataController::class, 'indexinfo']);
Route::post ('/bds', [App\Http\Controllers\OlddataController::class, 'storebd'])->name('olddata.bd');
Route::post ('/archivesave', [App\Http\Controllers\OlddataController::class, 'store']);
Route::get ('/update/{id}', [App\Http\Controllers\OlddataController::class, 'edit'])->name('updateolddata.edit');
Route::get ('/updatebd/{id}', [App\Http\Controllers\OlddataController::class, 'editbd'])->name('updatebd.edit');
Route::post ('/updatebds/{id}', [App\Http\Controllers\OlddataController::class, 'updatebd'])->name('updatebd.update');

Route::get ('/detail/{id}', [App\Http\Controllers\OlddataController::class, 'show'])->name('olddata.show');
Route::get ('/alldata', [App\Http\Controllers\OlddataController::class, 'index']);
Route::get('/archive2008', function () {
    return view('qavendor.olddata2008');
});
Route::post ('/archivesave2008', [App\Http\Controllers\OldestdataController::class, 'store']);
Route::get ('/alldata2008', [App\Http\Controllers\OldestdataController::class, 'index']);
Route::get ('/detail2008/{id}', [App\Http\Controllers\OldestdataController::class, 'show'])->name('oldestdata.show');
Route::get ('/update2008/{id}', [App\Http\Controllers\OldestdataController::class, 'edit'])->name('updateolddata2008.edit');
// Main dashboard

Route::middleware(['auth:sanctum', 'verified'])->get('/pwddashboard', [MaindashboardController::class, 'index'])->name('director.maindashboard');
Route::get('/director/maindashboard', [MaindashboardController::class, 'index'])->name('director.maindashboard');
Route::match(['get','post'],'director/calendar',[MaindashboardController::class, 'calendar'])->name('director.board.calendar');
Route::get('/director/district-detail/{id?}', [MaindashboardController::class, 'districtDetails'])->name('district.board.details');
Route::get('/director/maindashboard', [MaindashboardController::class, 'index'])->name('director.maindashboard');
Route::get('/director/dabsdashboard', [MaindashboardController::class, 'dabsdashboard'])->name('director.dabsdashboard');
Route::get('/statuspwd', [MaindashboardController::class, 'statuspwd']);

// Main dashboard links
Route::get('/director/totalpwd', [MaindashboardController::class, 'totalpwd'])->name('director.totalpwd');
Route::get('/director/pwddab/{id}', [MaindashboardController::class, 'pwddab'])->name('director.pwddab');
//  Main dashboard  physical links
Route::get('/director/phy/{id}', [MaindashboardController::class, 'phy'])->name('director.phy');
Route::get('/director/absphy/{id}', [MaindashboardController::class, 'absphy'])->name('director.absphy');
Route::get('/director/phymale/{id}', [MaindashboardController::class, 'phymale'])->name('director.phymale');
Route::get('/director/phyfemale/{id}', [MaindashboardController::class, 'phyfemale'])->name('director.phyfemale');
Route::get('/director/phytrans/{id}', [MaindashboardController::class, 'phytrans'])->name('director.phytrans');
//  Main dashboard visual links
Route::get('/director/visual/{id}', [MaindashboardController::class, 'visual'])->name('director.visual');
Route::get('/director/absvisual/{id}', [MaindashboardController::class, 'absvisual'])->name('director.absvisual');
Route::get('/director/visualmale/{id}', [MaindashboardController::class, 'visualmale'])->name('director.visualmale');
Route::get('/director/visualmale/{id}', [MaindashboardController::class, 'visualmale'])->name('director.visualmale');
Route::get('/director/visualfemale/{id}', [MaindashboardController::class, 'visualfemale'])->name('director.visualfemale');
Route::get('/director/visualtrans/{id}', [MaindashboardController::class, 'visualtrans'])->name('director.visualtrans');
//  Main dashboard hearning & Deaf & dumb links
Route::get('/director/hearing/{id}', [MaindashboardController::class, 'hearing'])->name('director.hearing');
Route::get('/director/hearingabs/{id}', [MaindashboardController::class, 'hearingabs'])->name('director.hearingabs');
Route::get('/director/hearmale/{id}', [MaindashboardController::class, 'hearmale'])->name('director.hearmale');
Route::get('/director/hearfemale/{id}', [MaindashboardController::class, 'hearfemale'])->name('director.hearfemale');
Route::get('/director/heartrans/{id}', [MaindashboardController::class, 'heartrans'])->name('director.heartrans');
Route::get('/director/inte/{id}', [MaindashboardController::class, 'inte'])->name('director.inte');
Route::get('/director/absint/{id}', [MaindashboardController::class, 'absint'])->name('director.absint');
Route::get('/director/intmale/{id}', [MaindashboardController::class, 'intmale'])->name('director.intmale');
Route::get('/director/intfemale/{id}', [MaindashboardController::class, 'intfemale'])->name('director.intfemale');
Route::get('/director/inttrans/{id}', [MaindashboardController::class, 'inttrans'])->name('director.inttrans');
// Consultant dashboard and Route
Route::get('/assessmentRecheckingDashboard', [AssessmentRecheckController::class, 'assessmentRecheckingDashboard'])->name('assessmentRecheckingDashboard');
Route::get('/assessmentRecheckingDistrict', [AssessmentRecheckController::class, 'assessmentRecheckingDistrict'])->name('assessmentRecheckingDistrict');
Route::get ('/assessmentRecheckingShowCert', [AssessmentRecheckController::class,
'assessmentRecheckingShowCert'])->name('assessmentRecheckingShowCert');
Route::get ('/assessmentRecheckingformCert/{id}', [AssessmentRecheckController::class,
'assessmentRecheckingformCert'])->name('assessmentRecheckingformCert');
Route::post ('/assessmentRecheckUpdate/{id}', [AssessmentRecheckController::class,
'assessmentRecheckUpdate'])->name('assessmentRecheckUpdate');
Route::get('/certirechecksearch', [AssessmentRecheckController::class, 'search'])->name('certirechecksearch');
// end
//  Main dashboard fit/notfit links
Route::get('/director/fitpwd/{id}', [MaindashboardController::class, 'fitpwd'])->name('director.fitpwd');
Route::get('/director/notfitpwd/{id}', [MaindashboardController::class, 'notfitpwd'])->name('director.notfitpwd');
// Drtc routes
Route::get('/drtcreport', [App\Http\Controllers\PcrdpdrtcController::class, 'index']);
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServicesold', [DrtcController::class, 'oldindex1'])->name('drtc.old');;
Route::middleware(['auth:sanctum', 'verified'])->post('/DrtcServicesold', [DrtcController::class, 'oldshow'])->name('drtc.oldcertificate');
Route::middleware(['auth:sanctum', 'verified'])->post('/Applicationdrtcdetailold', [DrtcController::class, 'oldstore'])->name('olddrtc.dd');
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtcdetailold', [DrtcController::class, 'oldindex2'])->name('olddd');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServices/{pwdpinfo}/editold',[DrtcController::class,'editold']);
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServices', [DrtcController::class, 'index1']);
Route::middleware(['auth:sanctum', 'verified'])->match(['get','post'],'/DrtcDD', [DrtcController::class, 'index2'])->name('dd');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcMD', [DrtcController::class, 'index9'])->name('md');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcAccepted', [DrtcController::class, 'index3'])->name('DrtcAccepted');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcAcceptedfinal', [DrtcController::class, 'update5'])->name('DrtcAcceptedfinal');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcRejected', [DrtcController::class, 'index4'])->name('DrtcRejected');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcAcceptedApplicant', [DrtcController::class, 'index6'])->name('DrtcAAccepted');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcRejectedApplicant', [DrtcController::class, 'index7'])->name('DrtcARejected');
// Route::get('/DrtcApplicationForm', [DrtcController::class, 'certificate']);
Route::middleware(['auth:sanctum', 'verified'])->post('/DrtcServices', [DrtcController::class, 'show'])->name('drtc.certificate');
Route::middleware(['auth:sanctum', 'verified'])->post('/Applicationdrtcdetail', [DrtcController::class, 'store'])->name('drtc.dd');
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtc', [DrtcController::class, 'index'])->name('swo');
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtcddswo', [DrtcController::class, 'index8'])->name('ddswo');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcAcceptedfinal', [DrtcController::class, 'indexf'])->name('finalaccepted');
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtcdetail', [DrtcController::class, 'index5']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.swo/{pwdpinfo}',[DrtcController::class,'detail']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.dd/{pwdpinfo}',[DrtcController::class,'detail1']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.final/{pwdpinfo}',[DrtcController::class,'detail2']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.applicant/{pwdpinfo}',[DrtcController::class,'adetail']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.ddreport',[DrtcController::class,'ddcountindex'])->name('ddreport');
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.pcrdpreport',[DrtcController::class,'pcrdpcountindex']);
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.swo/{formdrtc}',[DrtcController::class,'update1'])->name('drtc.update');
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.dd/{formdrtc}',[DrtcController::class,'update2'])->name('drtc.update2');
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.ddmom/{formdrtc}',[DrtcController::class,'update4'])->name('drtc.update4');
Route::middleware(['auth:sanctum', 'verified'])->patch('/DrtcAccepted/{formdrtc}',[DrtcController::class,'update5'])->name('drtc.update5');
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.ddswo/{formdrtc}',[DrtcController::class,'update3'])->name('drtc.update3');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServices/{pwdpinfo}/edit',[DrtcController::class,'edit']);
Route::middleware(['auth:sanctum', 'verified'])->patch('/DrtcServices/{formdrtc}',[DrtcController::class,'update']);
Route::middleware(['auth:sanctum', 'verified'])->delete('/DrtcServices/{formdrtc}',[DrtcController::class,'destroy']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtcfilter',[DrtcController::class,'filter'])->name('filter');
Route::middleware(['auth:sanctum', 'verified'])->post('/visession',[DrtcController::class, 'session'])->name('visession');

Route::middleware(['auth:sanctum', 'verified'])->get('/drtcverification',[DrtcController::class, 'dsession'])->name('dsession');
Route::middleware(['auth:sanctum', 'verified'])->match(['get','post'],'/visession1',[DrtcController::class, 'session1'])->name('visession1');
Route::middleware(['auth:sanctum', 'verified'])->get('/divmch', [DrtcController::class, 'divmch'])->name('divmch');
// Private entity form
Route::get("/districts/{id}",[EntityformController::class,'loadCities'])->name('loadCities');
Route::get("/tehsils/{id}",[EntityformController::class,'loadCities1'])->name('loadCities1');
Route::get ('/entityform', [App\Http\Controllers\EntityformController::class, 'index'])->name('entityform');

Route::get ('/edit/{id}', [App\Http\Controllers\EntityformController::class, 'edit'])->name('entityform.edit');

Route::post ('/outputentity', [App\Http\Controllers\EntityformController::class, 'store']);

Route::patch('/updateform/{id}', [EntityformController::class,'update'])->name('update');
Route::patch('/Drtc.pcrdp/{id}', [EntityformController::class,'updatepcrdp'])->name('updatepcrdp');
Route::get ('/outputentity', [App\Http\Controllers\EntityformController::class, 'oindex'])->name('form.output');
Route::get ('/pcrdpentity', [App\Http\Controllers\EntityformController::class, 'pindex'])->name('form.poutput');
Route::get ('/Applicationconfirm', [App\Http\Controllers\EntityformController::class, 'cindex'])->name('form.coutput');
Route::get ('/showform/{id}', [App\Http\Controllers\EntityformController::class, 'show'])->name('form.show');
//Muzamil code
Route::get('/directdposit',[EntityformController::class , 'directdeposit'])->name('form.direct');

Route::post('/directdpositstore',[EntityformController::class , 'directdepositstore']);

Route::post('/directdpositupdate/{id}',[EntityformController::class , 'directdepositupdate']);

Route::get('/directdpositedit/{id}',[EntityformController::class , 'directdepositedit']);

Route::get('/directdpositall',[EntityformController::class , 'directdepositall'])->name('form.directall');

Route::get('/directdepostviewdetail/{id}',[EntityformController::class ,'directdepositviewdetail']);
// Tracking
Route::get('/status',[DrtcController::class, 'status'])->name('status');

Route::get('/home', [PcrdpdrtcController::class, 'index'])->name('home');
Route::get('/fundallocation',[PcrdpdrtcController::class, 'create']);
Route::post('fundsave',[PcrdpdrtcController::class, 'store']);
Route::get('fundedit/{id}',[PcrdpdrtcController::class, 'edit']);
Route::post('fundupdate/{id}',[PcrdpdrtcController::class, 'update']);
Route::get('funddetail/{id}',[PcrdpdrtcController::class, 'funddetail']);
Route::get('fundlist',[PcrdpdrtcController::class, 'fundlist']);
Route::get('/fundutilization',[PcrdpdrtcController::class, 'create1']);
Route::post('fundutilisave',[PcrdpdrtcController::class, 'store1']);
Route::get('fundutiliedit/{id}',[PcrdpdrtcController::class, 'edit1']);
Route::post('fundutiliupdate/{id}',[PcrdpdrtcController::class, 'update1']);
Route::get('fundutilidetail/{id}',[PcrdpdrtcController::class, 'funddetail1']);
Route::get('fundutililist',[PcrdpdrtcController::class, 'fundlist1']);
// Route::get('drtcreport',[PcrdpdrtcController::class, 'report']);
 Route::post('drtcreportfilter/{da?}/{dad?}/{div?}/{dis?}',[DrtcController::class, 'filters']);
Route::get('pdf/{da?}/{dad?}/{div?}/{dis?}',[DrtcController::class, 'filters']);
Route::post('submitdata',[DrtcController::class, 'formdata']);

Route::get('/sworejected', [DrtcController::class, 'rejected']);
Route::get('/charts',  [DrtcController::class, 'some']);

Route::post('/ddreport', [DrtcController::class, 'ddreport']);
Route::post('/status-save', [DrtcController::class, 'statussave']);
Route::get('testform', [DrtcController::class, 'formrow']);
Route::get('/test', function(){
    return view('test');
});
//nadra
Route::middleware(['auth:sanctum', 'verified'])->get ('/nadra', [App\Http\Controllers\NadraController::class, 'getAge'])->name('naddra.getAge');
Route::middleware(['auth:sanctum', 'verified'])->get ('/nadra1', [App\Http\Controllers\NadraController::class, 'getAge1'])->name('naddra.getAge1');


 Route::middleware(['auth:sanctum', 'verified'])->get ('/nda/{date}/{board}', [App\Http\Controllers\NadraController::class, 'nda']);

 Route::post ('/nadrasave', [App\Http\Controllers\NadraController::class, 'nadradata'])->name('nda.show');
Route::middleware(['auth:sanctum', 'verified'])->get('/dashnadra', function () {

    return view('/nadra/nadradashboard');

});
// consultant doctor page
Route::get('/consultantdashboard', [HomeController::class, 'consultantdashboard'])->name('consultantdashboard');
Route::get('consultantdoc/consultantindex', [MedicalboardController::class, 'oldfileshow'])->name('consultantdoc.consultantindex');
Route::get('/searchconsul', [MedicalboardController::class, 'oldfileshowsearch']);

Route::get('consultantdoc/consultantassessmentindex/{id}', [AssessmentreportboardController::class, 'oldfileassessshow'])->name('consultantdoc.consultantassessmentindex');
Route::Post('consultantdoc/storeconsultantar', [AssessmentreportboardController::class, 'storeconsultantar'])->name('consultantdoc.storeconsultantar');
Route::get('consultantdoc/createconsultantar/{docform}', [AssessmentreportboardController::class, 'createconsultantar'])->name('consultantdoc.consultantar');
Route::get('consultantdoc/consultantdistrict', [MedicalboardController::class, 'consultantdistrict']);
Route::get('consultantmr/{appointment}', [MedicalboardController::class, 'oldfileedit'])->name('consultantmr');

Route::post('consultantmrupdate/{appointment}', [MedicalboardController::class, 'oldfileupdate'])->name('consultantmrupdate');
Route::middleware(['auth:sanctum', 'verified'])->get('consultantdoc/consultantdistrictcause', function () {

    return view('/consultantdoc/consultantdistrictcause');

});
Route::get('consultantdoc/consultantcause', [MedicalboardController::class, 'oldfilecause'])->name('consultantdoc.consultantcause');
Route::get('consultantdoc/consultantstatus', [MedicalboardController::class, 'consultantstatus'])->name('consultantdoc.consultantstatus');
Route::get('consultantmrcause/{appointment}', [MedicalboardController::class, 'oldfileeditcause'])->name('consultantmrcause');
Route::get('consultantmrar/{appointment}', [MedicalboardController::class, 'oldfileeditmrar'])->name('consultantmrar');
Route::get('consultantmrarudetails/{appointment}', [MedicalboardController::class, 'oldfileeditumrar'])->name('consultantmrarudetails');
Route::post('consultantmrarupdate/{appointment}', [MedicalboardController::class, 'oldfileupdatemrar'])->name('consultantmrarupdate');
Route::post('consultantmrarupdates/{appointment}', [MedicalboardController::class, 'oldfileupdatemrars'])->name('consultantmrarupdates');
Route::post('consultantmrareditupdate/{appointment}', [MedicalboardController::class, 'oldfileeditupdatemrar'])->name('consultantmrareditupdate');

Route::get('consultantdoc/consultantdata', [MedicalBoardController::class, 'consultantdate'])->name('consultantdate');
Route::get('consultanteddate/{appointment}', [MedicalboardController::class, 'oldfileeditdate'])->name('consultantodate');
Route::post('consultantudate/{if}', [MedicalboardController::class, 'oldfileupdatedate'])->name('consultantudate');
// Registration number table routes
Route::get('/Regdt-d-b', [VerificationcertificateController::class, 'bookingindex1']);
Route::post ('/Regd-b', [VerificationcertificateController::class, 'getRDT']);
Route::post ('/Regb', [VerificationcertificateController::class, 'getRD']);

// role and permession
// Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');
// Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [StatusController::class, 'status'])->name('dashboard');
Route::get('/home1', [HomeController::class, 'aindex'])->name('home1');
Route::get('/dddashboard', [HomeController::class, 'ddindex'])->name('dddashboard');
// PAC for doctors
Route::get('/pacdashboard', [HomeController::class, 'pacdashboard'])->name('pacdashboard');
Route::get('/pacindex', [PACController::class, 'pacindex'])->name('pacindex');
Route::get('/completepac', [PACController::class, 'completepac'])->name('completepac');
Route::get('/pacbackindex/{aboard}', [PACController::class, 'completepac'])->name('pacbackindex');
Route::get('/editpacmr/{pwdpinfo}', [PACController::class, 'editpacmr'])->name('editpacmr');
Route::post('/updatecause/{id}',  [PACController::class, 'updatecause'])->name('updatecause');
Route::post('/storecauserefer',  [PACController::class, 'storecauserefer'])->name('storecauserefer');
Route::post('/storecause',  [PACController::class, 'storecause'])->name('storecause');
Route::get('/director/directordistrict', [MaindashboardController::class, 'directorbydistrict'])->name('director.directordistrict');
Route::get('/director/qa', [MaindashboardController::class, 'pacqa'])->name('director.qa');
//pac end

 Route::resource('pacusers', PacUsersController::class);
 Route::get('appointment/checkreferralcase/{id}', [AppointmentController::class, 'checkreferralcase'])->name('appointment.checkreferralcase');
Route::get('/medicalreport/refercases', [MedicalboardController::class, 'refercases'])->name('medicalreport.refercases');
Route::get('/medicalreport/referCAgain', [MedicalboardController::class, 'referCaseAgain'])->name('medicalreport.referCaseAgain');
Route::post('checkreferralcase/{id}', [MedicalboardController::class, 'referralcaseupdate'])->name('checkreferralcase');;
Route::put('referralcase/{id}', [MedicalboardController::class, 'saverefferal']);
Route::get('medicalreport/pacsolvedcases', [MedicalboardController::class, 'pacsolvedcases'])->name('medicalreport.pacsolvedcases');
Route::get('/pac_approval_update/{id}', [MedicalboardController::class, 'pac_approval_update']);
Route::get('pacform', [PACController::class, 'pacform']);
Route::post('store-pacform', [PACController::class, 'store_pacform']);
Route::get('pactype/{id}', [PacUsersController::class, 'pactype']);
Route::post('store_pactype', [PacUsersController::class, 'store_pactype']);
// mso password reset
Route::get('assessmentreport/passwrdpwdindex', [AssessmentreportboardController::class, 'passwrdpwdindex'])->name('passwrdpwdindex');
Route::get('assessmentreport/pwdresetshow/{id}', [AssessmentreportboardController::class, 'pwdresetshow'])->name('passwrdpwdshow');
Route::get('assessmentreport/pwdresetedit/{id}', [AssessmentreportboardController::class, 'pwdresetedit'])->name('pwdresetedit');
Route::patch('assessmentreport/pwdresetupdate/{id}', [AssessmentreportboardController::class, 'pwdresetupdate'])->name('pwdresetupdate');
Route::delete('assessmentreport/pwdresetdelete/{id}', [AssessmentreportboardController::class, 'pwdresetdelete'])->name('pwdresetdelete');

// mso password reset end

// / /nasheman user
 Route::get ('/nasheman/create', [App\Http\Controllers\NashemanController::class, 'create'])->name('nasheman.create');
Route::post ('/nasheman/store', [App\Http\Controllers\NashemanController::class, 'store'])->name('nasheman.store');
Route::get ('/nasheman/list', [App\Http\Controllers\NashemanController::class, 'list'])->name('nasheman.list');
Route::get('/nasheman/{id}',[App\Http\Controllers\NashemanController::class,'destroy']);
Route::get ('/nasheman/edit/{id}', [App\Http\Controllers\NashemanController::class, 'edit'])->name('nasheman.edit');
Route::post ('/nasheman/update/{id}', [App\Http\Controllers\NashemanController::class, 'update']);
Route::post ('/get-center-by-district', [AppointmentController::class, 'getbdistrictcenter']);

 Route::post ('/get-duration-by-course', [AppointmentController::class, 'getdurationbycourse']);
Route::post ('/get-course-by-center', [NashemanController::class, 'getcoursebycenter']);
//  nasheman -user

// nasheman

Route::get ('/snasheman/create/{id}', [App\Http\Controllers\NashemanController::class, 'snashemancreate'])->name('snasheman.create');
Route::post ('/snasheman/store/{id}', [App\Http\Controllers\NashemanController::class, 'snashemanstore'])->name('snasheman.store');
Route::get('/SNASHEMANdashboard', [NashemanController::class, 'dashboard'])->name('SNASHEMANdashboard');
Route::get('/SNASHEMANlist', [NashemanController::class, 'SNASHEMANlist'])->name('SNASHEMANlist');
Route::post ('/nasheman/check/{id}', [NashemanController::class, 'check'])->name('nasheman.check');
Route::get('/SNASHEMANlistapproved', [NashemanController::class, 'SNASHEMANlistapproved'])->name('SNASHEMANlistapproved');
Route::get ('/nashemanlist/search', [NashemanController::class, 'search'])->name('nashemanlist.search');
Route::get('/SNASHEMANcertified', [NashemanController::class, 'SNASHEMANcertified'])->name('SNASHEMANcertified');
Route::get('/nashemancerti', [NashemanController::class, 'certi'])->name('nashemancerti');
Route::get('/nashemancerticate/{id}', [NashemanController::class, 'certificate'])->name('nashemancerticate');
Route::get('/nashemantracking', [NashemanController::class, 'tracking'])->name('nashemantracking');
// End nasheman

Route::get('/DSdashboard', [HomeController::class, 'dsindex'])->name('dsdashboard');
Route::get('/MBdashboard', [HomeController::class, 'mbindex'])->name('MBdashboard');
Route::get('/amisdashboard', [HomeController::class, 'amisindex'])->name('amisdashboard');
// Route::get('/abdashboard', [HomeController::class, 'abindex'])->name('abdashboard');
Route::get('/abdashboard', [HomeController::class, 'abindex'])->name('abdashboard');
Route::get('/abIndexDash', [HomeController::class, 'abIndexDash'])->name('abIndexDash');

Route::middleware(['auth:sanctum', 'verified'])->get('/abdashboard', [HomeController::class, 'abindex'])->name('abdashboard');

Route::get('/admindashboard', [HomeController::class, 'adminindex'])->middleware('role:Admin')->name('admindashboard');
Route::get('/vendordashboard', [HomeController::class, 'vendorindex'])->name('vendordashboard');
Route::get('/filesentrydashboard', [HomeController::class, 'filesentryindex'])->name('filesentrydashboard');
Route::middleware(['auth:sanctum', 'verified'])->get('/directordashboard', [HomeController::class, 'directorindex'])->name('directordashboard');
// assign different name Route for Medical report/Assessment board index
Route::get('medicalreport/mbindex', [MedicalboardController::class, 'mbindex'])->name('medicalreport.mbindex');
Route::get('appointment/aindex', [AppointmentController::class, 'aindex'])->name('appointment.aindex');
Route::get('assessmentreport/arindex', [AssessmentreportboardController::class, 'arindex'])->name('assessmentreport.arindex');
Route::get('assessmentreport/sarindex', [AssessmentreportboardController::class, 'sarindex'])->name('assessmentreport.sarindex');
Route::get('assessmentreport/tindex', [AssessmentreportboardController::class, 'tindex'])->name('assessmentreport.tindex');
Route::get('assessmentreport/stindex', [AssessmentreportboardController::class, 'stindex'])->name('assessmentreport.stindex');
Route::get('assessmentreport/lindex', [AssessmentreportboardController::class, 'lindex'])->name('assessmentreport.lindex');
Route::get('assessmentreport/slindex', [AssessmentreportboardController::class, 'slindex'])->name('assessmentreport.slindex');
Route::get('assessmentreport/msindex', [AssessmentreportboardController::class, 'msindex'])->name('assessmentreport.msindex');
Route::get('assessmentreport/smsindex', [AssessmentreportboardController::class, 'smsindex'])->name('assessmentreport.smsindex');
Route::get('assessmentreport/darindex', [AssessmentreportboardController::class, 'darindex'])->name('assessmentreport.darindex');



Route::get('assessmentreport/notdisabledindex', [AssessmentreportboardController::class, 'notdisabledindex'])->name('assessmentreport.notdisabledindex');
Route::get('assessmentreport/notdisableddirector', [AssessmentreportboardController::class, 'notdisabledindexdirector'])->name('director.assessmentreport.notdisabledindex');
Route::get('assessmentreport/ddstatindex', [AssessmentreportboardController::class, 'ddstatindex'])->name('assessmentreport.ddstatindex');
Route::get('assessmentreport/sddstatindex', [AssessmentreportboardController::class, 'sddstatindex'])->name('assessmentreport.sddstatindex');

Route::get('assessmentreport/directorstatindex', [AssessmentreportboardController::class, 'directorstatindex'])->name('assessmentreport.directorstatindex');
Route::get('assessmentreport/ddcertiindex', [AssessmentreportboardController::class, 'ddcertiindex'])->name('assessmentreport.ddcertiindex');
Route::get('assessmentreport/sddcertiindex', [AssessmentreportboardController::class, 'sddcertiindex'])->name('assessmentreport.sddcertiindex');
Route::get('assessmentreport/tabcertiindex/{aboard}', [AssessmentreportboardController::class, 'tabcertiindex'])->name('assessmentreport.tabcertiindex');

Route::get('assessmentreport/directorcertiindex', [AssessmentreportboardController::class, 'directorcertiindex'])->name('assessmentreport.directorcertiindex');
Route::get('assessmentreport/dpcrdpdistrict', [AssessmentreportboardController::class, 'dpcrdpdistrict'])->name('assessmentreport.dpcrdpdistrict');

Route::get('assessmentreport/MSstatindex', [AssessmentreportboardController::class, 'MSstatindex'])->name('assessmentreport.MSstatindex');
Route::get('assessmentreport/Docstatindex', [AssessmentreportboardController::class, 'Docstatindex'])->name('assessmentreport.Docstatindex');
Route::get('assessmentreport/editverify/{pwdpinfo}', [AssessmentreportboardController::class, 'editverify'])->name('assessmentreport.editverify');
Route::get('assessmentreport/updateverify', [AssessmentreportboardController::class, 'updateverify'])->name('assessmentreport.updateverify');
Route::get('user-registration/pindex', [PwdpinfoController::class, 'pindex'])->name('user-registration.pindex');

// Route::middleware(['auth:sanctum', 'verified'])->get('/pwdboard', function () {
//     return view('dpregformviews.pwdboard');})->name('pwdboard');

// link for camera option
Route::post('/pwddoc',[PwdpinfoController::class, 'session'])->name('pwddoc');
Route::post('/pwddocimg',[PwdpinfoController::class, 'sessionimg'])->name('pwddocimg');
Route::post('/pwddoccnicf',[PwdpinfoController::class, 'sessioncnicf'])->name('pwddoccnicf');
Route::post('/pwddoccnicb',[PwdpinfoController::class, 'sessioncnicb'])->name('pwddoccnicb');
Route::post('/pwddocedu',[PwdpinfoController::class, 'sessionedu'])->name('pwddocedu');
Route::post('/pwddocexp',[PwdpinfoController::class, 'sessionexp'])->name('pwddocexp');
// for documents
Route::post('/pwdbrowse',[PwdpinfoController::class, 'sessionbrowse'])->name('pwdbrowse');

// vendor vendor edit page
Route::get('/vendordashboard/qavendorprofileedit/{pwdpinfo}', [PWDSTATController::class, 'edit'])->name('vendordashboard.profileedit');
Route::patch('/vendordashboard/qavendorprofileupdate/{docform}',[PWDSTATController::class,'update'])->name('vendordashboard.update');

// vendor qa stat page
Route::get('vendordashboard/vendorstat', [PWDSTATController::class, 'vendorshow'])->name('vendordashboard.vendorstat');
Route::get('vendordashboard/qavendordistrict', [PWDSTATController::class, 'vendordistrictshow'])->name('vendordashboard.qavendordistrict');
Route::Post('vendordashboard/qavendordstat', [PWDSTATController::class, 'vendordistrictstat'])->name('vendordashboard.qavendordstat');
// for qa missing data routs
Route::get('vendordashboard/missingdatadistrict', [PWDSTATController::class, 'missingdatadistrict'])->name('vendordashboard.missingdatadistrict');
// Route::Post('vendordashboard/missingdataoption', [PWDSTATController::class, 'missingdataoption'])->name('vendordashboard.missingdataoption');
Route::get('vendordashboard/missingdataprofileview/{board}/{ty}', [PWDSTATController::class, 'missingdataprofile']);
// for detail view for qa
Route::get('vendordashboard/profiledistrict', [PWDSTATController::class, 'profiledistrictshow'])->name('vendordashboard.profiledistrict');
Route::get('/vendordashboard/qavendorprofile/{board}', [PWDSTATController::class, 'qavendorprofile'])->name('vendordashboard.profile');
Route::get('/qasearch', [PWDSTATController::class, 'search'])->name('qasearch');
Route::get('/veqasearch', [Recontroller::class, 'search'])->name('veqasearch');

// vendor data entery page
Route::get('/oldfilesentry', [AppointmentController::class, 'oldfilesentry'])->name('appointment.oldfilesentry');

// Route to upload old record ( upload medicalreport and old certificate)
Route::Post('medicalreport/oldrecord', [MedicalboardController::class, 'oldfilestore'])->name('medicalreport.oldfilestore');
Route::get('medicalreport/oldcreate/{id}', [MedicalboardController::class, 'oldfilecreate'])->name('medicalreport.oldfilecreate');
// end Route to upload old record ( upload medicalreport and old certificate)

// special create route for show old data and create new form
Route::get('medicalreport/create/{id}', [MedicalboardController::class, 'create'])->name('medicalreport.create');
Route::get('assessmentreport/create/{id}', [AssessmentreportboardController::class, 'create'])->name('assessmentreport.create');
// show file for manuall view
Route::get('user-registration/show1/{pwdpinfo}', [PwdpinfoController::class, 'show1'])->name('user-registration.show1');
//Routes for Role and permissions
    Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', RoleController::class);
    Route::resource('PWDSTAT', PWDSTATController::class);
    Route::resource('users', UserControlller::class);
    Route::resource('usersreg', UserregControlller::class);
    Route::resource('user-registration', PwdpinfoController::class);
    Route::resource('appointment', AppointmentController::class);
    Route::resource('doctor-profile', DocregController::class);
    Route::resource('medicalreport', MedicalboardController::class , ['except' => 'create']);
    Route::resource('assessmentreport', AssessmentreportboardController::class, ['except' => 'create']);
    Route::resource('certificate', DcertificateController::class);
    Route::resource('dds', DdenableController::class);

});


    Route::get('/search', [UserControlller::class, 'search'])->name('search');
    Route::get('/msosearch', [UserControlller::class, 'msosearch'])->name('msosearch');
    Route::middleware(['auth:sanctum', 'verified'])->get('/index/', [PwdpinfoController::class, 'index'])->name('appointment');
    Route::middleware(['auth:sanctum', 'verified'])->get('/index/createregform', [PwdpinfoController::class, 'create'])->name('pwdboard');
    Route::middleware(['auth:sanctum', 'verified'])->post('/index/', [PwdpinfoController::class, 'store']);
    Route::middleware(['auth:sanctum', 'verified'])->get('/index/{pwdpinfo}', [PwdpinfoController::class, 'show']);
    Route::middleware(['auth:sanctum', 'verified'])->get('/index/{pwdpinfo}/edit', [PwdpinfoController::class, 'edit']);
    Route::middleware(['auth:sanctum', 'verified'])->patch('/index/{pwdpinfo}', [PwdpinfoController::class, 'update']);
    Route::middleware(['auth:sanctum', 'verified'])->delete('/index/{pwdpinfo}', [PwdpinfoController::class, 'destroy']);

    // Appointment Routes
    Route::middleware(['auth:sanctum', 'verified'])->get('/aindex', [AppointmentController::class, 'index'])->name('appointmentdetail');
    Route::middleware(['auth:sanctum', 'verified'])->get('/astore/{pwdpinfo}', [AppointmentController::class, 'create']);
    Route::middleware(['auth:sanctum', 'verified'])->post('/astore/', [AppointmentController::class, 'store']);
    Route::middleware(['auth:sanctum', 'verified'])->get('/ashow/{appointment}', [AppointmentController::class, 'show']);
    Route::middleware(['auth:sanctum', 'verified'])->get('/aindex/{pwdpinfo}/aedit', [AppointmentController::class, 'edit']);
    Route::middleware(['auth:sanctum', 'verified'])->delete('/aindex/{pwdpinfo}', [AppointmentController::class, 'destroy']);

    // medical report  Routes

    Route::middleware(['auth:sanctum', 'verified'])->get('/docstore/{pwdpinfo}', [MedicalboardController::class, 'create']);
    Route::middleware(['auth:sanctum', 'verified'])->post('/docstore/', [MedicalboardController::class, 'store']);
    Route::middleware(['auth:sanctum', 'verified'])->get('/medre', [MedicalboardController::class, 'index'])->name('medre');
    Route::middleware(['auth:sanctum', 'verified'])->get('/medshow/{docprofile}', [MedicalboardController::class, 'show']);
    Route::middleware(['auth:sanctum', 'verified'])->delete('/medre/{docform}', [MedicalboardController::class, 'destroy']);

    // Doctor Profile  Routes
     Route::middleware(['auth:sanctum', 'verified'])->get('/tldata', [DocregController::class, 'createtl'])->name('tldata');
    Route::middleware(['auth:sanctum', 'verified'])->post('/tldatastore', [DocregController::class, 'tlstore']);
    Route::middleware(['auth:sanctum', 'verified'])->get('/docprofileindex', [DocregController::class, 'index'])->name('docprofiledetail');
    Route::middleware(['auth:sanctum', 'verified'])->get('/docprofilestore/', [DocregController::class, 'create'])->name('docp');
    Route::middleware(['auth:sanctum', 'verified'])->post('/docprofilestor/', [DocregController::class, 'store']);
    Route::middleware(['auth:sanctum', 'verified'])->get('/doshow/{docprofile}', [DocregController::class, 'show']);
    Route::middleware(['auth:sanctum', 'verified'])->delete('/docprofileindex/{docprofile}', [DocregController::class, 'destroy']);

    // Board Assessment Report  Routes
   Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepindex', [AssessmentreportboardController::class, 'index'])->name('assessmentreports');
   Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepstore/{docform}', [AssessmentreportboardController::class, 'create']);
   Route::middleware(['auth:sanctum', 'verified'])->post('/assessmentrepstor', [AssessmentreportboardController::class, 'store']);
   Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepshow/{pwdpinfo}', [AssessmentreportboardController::class, 'show']);
   Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepshow/{pwdpinfo}/edit', [AssessmentreportboardController::class, 'edit']);
   Route::middleware(['auth:sanctum', 'verified'])->delete('/assessmentrepindex/{pwdpinfo}', [AssessmentreportboardController::class, 'destroy']);

   //Certificate
   Route::middleware(['auth:sanctum', 'verified'])->get('/disabilitycertificate/{pwdpin}', [DcertificateController::class, 'show']);

// Director pcrdp labour tevta routes 
   Route::get('/labour', [MaindashboardController::class, 'labour'])->name('labour');
    Route::get('/totallabour/{id}', [MaindashboardController::class, 'totallabour'])->name('totallabour');
    Route::get('/verifiedlabour/{id}', [MaindashboardController::class, 'verifiedlabour'])->name('verifiedlabour');
    Route::get('/pendinglabour/{id}', [MaindashboardController::class, 'pendinglabour'])->name('pendinglabour');
    Route::get('/Tevta', [MaindashboardController::class, 'Tevta'])->name('Tevta');
    Route::get('/tevtatotal/{id}', [MaindashboardController::class, 'tevtatotal'])->name('tevtatotal');
    Route::get('/tevtaverified/{id}', [MaindashboardController::class, 'tevtaverified'])->name('tevtaverified');
    Route::get('/tevtapending/{id}', [MaindashboardController::class, 'tevtapending'])->name('tevtapending');

//end Director pcrdp labour tevta routes 
// Director pcrdp absenrt cases
Route::get('/pwdAbsentCases', [MaindashboardController::class, 'pwdAbsentCases'])->name('pwdAbsentCases');
Route::get('/director/abstotal/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('abstotal');
Route::get('/director/absphycase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('absphycase');
Route::get('/director/visabcase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('visabcase');
Route::get('/director/hearningabscase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('hearningabscase');
Route::get('/director/intellectualabscase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('intellectualabscase');
// end 
    // Province/district/board/date routes
    Route::middleware(['auth:sanctum', 'verified'])->get('/province-district-board', [AppointmentController::class, 'bookingindex']);
    Route::post ('/get-bdistricts-by-province', [AppointmentController::class, 'getbdistrict']);
    Route::post ('/get-mboards-by-bdistrict', [AppointmentController::class, 'getmboard']);
    Route::post ('/get-boardnum', [AppointmentController::class, 'getboardnum']);
    Route::post ('/get-adates-by-aboard', [AppointmentController::class, 'getadate']);
    Route::post ('/get-ddates-by-aboard', [AppointmentController::class, 'getddate']);
    Route::post ('/get-boarddate-by-date', [AssessmentreportboardController::class, 'getbdate']);
    Route::middleware(['auth:sanctum', 'verified'])->post ('/msdocstat', [AssessmentreportboardController::class, 'msdocstat']);
// enable
    Route::get('/inverify',[DdenableController::class, 'index2']);
Route::get('/inreject',[DdenableController::class, 'index3']);
Route::get('/index/{users_id}/detail',[DdenableController::class, 'index1']);
Route::get('/index/{id}/vorrdetail',[DdenableController::class, 'index4']);

Route::get('/index/{id}/rejectenabledetail',[DdenableController::class, 'index4r']);

    // medicalreport
    // medicalreport testing sample routes
    Route::get('/disability-type-cause-nature', [AssessmentreportboardController::class,'bookingdisability']);
    Route::post('/get-sdisability-by-mdisability', [AssessmentreportboardController::class,'getsd']);
    Route::post('/get-type-by-disability', [AssessmentreportboardController::class,'gettype']);
    Route::post('/get-causes-by-type', [AssessmentreportboardController::class,'getcause']);
    Route::post('/get-natures-by-type', [AssessmentreportboardController::class,'getnature']);
    Route::post('/get-equip-by-type', [AssessmentreportboardController::class,'getequip']);

 Route::post('/get-sdisabilityt-by-mdisability', [THQController::class,'getsd']);
    Route::post('/get-typet-by-disability', [THQController::class,'gettype']);

    // Education table routes
    Route::middleware(['auth:sanctum', 'verified'])->get('/degreename-uniname-majorsub', [PwdpinfoController::class, 'educationindex']);
    Route::middleware(['auth:sanctum', 'verified'])->post ('/get-uninames-by-degreename', [PwdpinfoController::class, 'getuniname']);
    Route::middleware(['auth:sanctum', 'verified'])->post ('/get-majorsubs-by-uniname', [PwdpinfoController::class, 'getmajorsub']);


// Registration number table routes
    Route::middleware(['auth:sanctum', 'verified'])->get('/REGDT-D-B', [AssessmentreportboardController::class, 'bookingindex1']);
    Route::middleware(['auth:sanctum', 'verified'])->post ('/REGD-B', [AssessmentreportboardController::class, 'getRDT']);
    Route::middleware(['auth:sanctum', 'verified'])->post ('/REGB', [AssessmentreportboardController::class, 'getRD']);


// Verification routes
Route::get('/verification', [VerificationcertificateController::class, 'index']);
Route::get('/verification1', [VerificationcertificateController::class, 'show']);

Route::middleware(['auth:sanctum', 'verified'])->get('/social', [AssessmentreportboardController::class, 'social']);
Route::middleware(['auth:sanctum', 'verified'])->get('/mch', [AssessmentreportboardController::class, 'mch']);
Route::middleware(['auth:sanctum', 'verified'])->get('/orphan.vdetail/{province}/{provinces}', [AssessmentreportboardController::class, 'Vindex']);



Route::get('/welcomepwd', function () {
    return view('welcomepwdlanding');
});

Route::get ('/tdata', [App\Http\Controllers\TolddataController::class, 'create'])->name('tdata');
Route::post ('/tabsave', [App\Http\Controllers\TolddataController::class, 'store']);

Route::get ('/drtcdata', [App\Http\Controllers\DrtcdataController::class, 'create'])->name('drtcdata');
Route::post ('/drtcsave', [App\Http\Controllers\DrtcdataController::class, 'store']);
Route::get ('/drtcdashboard', [App\Http\Controllers\DrtcdataController::class, 'index'])->name('drtcdashboard');
// Status All Routes here
Route::get('/status',[StatusController::class, 'status'])->name('status');

Route::get('/assessmentreport/status/{id}',[StatusController::class, 'abstatus']);

Route::get('/ABdashstatus',[StatusController::class, 'arindex'])->name('ABdashstatus');
Route::get('/userCertificate',[StatusController::class, 'userCertificate'])->name('userCertificate');
//dapp
Route::get('/dt', [App\Http\Controllers\PWDSTATController::class, 'disableindex'])->name('dt');
Route::get('/dusd/{type}/{date}', [App\Http\Controllers\PWDSTATController::class, 'disabledd'])->name('dusd');
// qa and vendor file
Route::get ('/qa/{id}/{board}', [App\Http\Controllers\OldestdataController::class, 'qacreate'])->name('qa');
Route::post ('/qa/{id}', [App\Http\Controllers\OldestdataController::class, 'storeq'])->name('qa.qastore');
Route::get ('/reqa/{id}/{board}', [App\Http\Controllers\OldestdataController::class, 'reqacreate'])->name('reqa');
Route::post ('/reqa/{id}', [App\Http\Controllers\OldestdataController::class, 'restoreq'])->name('reqa.qastore');
Route::get('consultantdoc/consultantdistrictqa', [MedicalboardController::class, 'consultantdistrictqa']);
Route::get('consultantdoc/consultantdistrictqas', [MedicalboardController::class, 'consultantdistrictqas']);
Route::get('consultantdoc/consultanteditqa', [MedicalboardController::class, 'consultanteditqa']);
Route::get('consultantdoc/consultantindexqa', [MedicalboardController::class, 'oldfileshowqa'])->name('consultantdoc.consultantindexqa');
Route::get('consultantdoc/consultantindexqas', [MedicalboardController::class, 'oldfileshowqas'])->name('consultantdoc.consultantindexqas');
Route::get('consultantdoc/consultantindexeditqa', [MedicalboardController::class, 'oldfileshoweditqa'])->name('consultantdoc.consultantindexeditqa');
Route::get('/searchconsulqa', [MedicalboardController::class, 'oldfileshowqasearch']);
Route::get('/searchconsulcause', [MedicalboardController::class, 'oldfileshowcausesearch']);
Route::post('/causetype', [MedicalboardController::class, 'oldfileshowcasuetype']);
Route::get('/searchconsuleditqa', [MedicalboardController::class, 'oldfileshowqaeditsearch']);
//schedules

Route::get ('/sch', [App\Http\Controllers\ScheduleController::class, 'index'])->name('schedule.index');

Route::post ('/schsave', [App\Http\Controllers\ScheduleController::class, 'store']);

Route::get ('/delsch/{id}', [App\Http\Controllers\ScheduleController::class, 'destroy'])->name('delsch.destroy');

// status record

Route::get('/st',[StatusController::class, 'st'])->name('st');

Route::post('/searchbydate',[StatusController::class, 'searchbydate'])->name('searchbydate');

Route::get('/searchreg', [StatusController::class, 'pwdRegSearch'])->name('searchreg');

Route::get('/searchbook', [StatusController::class, 'bookSearch'])->name('searchbook');

Route::get('/searchdoc', [StatusController::class, 'docsearch'])->name('searchdoc');

Route::get('/searchmed', [StatusController::class, 'searchmed'])->name('searchmed');

Route::get('/searchmedass', [StatusController::class, 'searchmedass'])->name('searchmedass');

Route::get('/searchmso', [StatusController::class, 'MSOsearch'])->name('searchms');

Route::get('/searchtevta', [StatusController::class, 'searchtevta'])->name('searchtevta');

Route::get('/searchlabor', [StatusController::class, 'searchlabor'])->name('searchlabor');

Route::get('/searchapproval', [StatusController::class, 'searchapproval'])->name('searchapproval');

Route::get('/searchcertificate', [StatusController::class, 'certiSearch'])->name('searchcertificate');

Route::get('/status/registered', [StatusController::class, 'pwdReg'])->name('status.registered');

Route::get('/status/bookapp', [StatusController::class, 'bookapp'])->name('status.bookapp');

Route::get('/status/docass', [StatusController::class, 'docass'])->name('status.docass');

Route::get('/status/medass', [StatusController::class, 'medass'])->name('status.medass');

Route::get('/status/mso', [StatusController::class, 'mso'])->name('status.mso');

Route::get('/status/tevta', [StatusController::class, 'tevta'])->name('status.tevta');

Route::get('/status/labor', [StatusController::class, 'labor'])->name('status.labor');

Route::get('/status/approval', [StatusController::class, 'approval'])->name('status.approval');

Route::get('/status/ddCertificate', [StatusController::class, 'ddCertificate'])->name('status.ddCertificate');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//reports#
Route::get ('/monthdata', [App\Http\Controllers\MonthlyReportController::class, 'create'])->name('monthlyform.create');
Route::post ('/mformsave', [App\Http\Controllers\MonthlyReportController::class, 'store']);
Route::get ('/msave', [App\Http\Controllers\MonthlyReportController::class, 'show'])->name('formsave.show');

Route::get ('/dmreport', [App\Http\Controllers\MonthlyReportController::class, 'directorindex']);
Route::get ('/dm', [App\Http\Controllers\MonthlyReportController::class, 'directorcreate'])->name('dmform.create');
Route::get ('/dcrc', [App\Http\Controllers\DcrcController::class, 'show'])->name('dc.show');
Route::post ('/dcrcq', [App\Http\Controllers\DcrcController::class, 'showq'])->name('dc.showq');


Route::get ('/dfc', [App\Http\Controllers\DfcController::class, 'show'])->name('dfc.show');
Route::post ('/dfcr', [App\Http\Controllers\DfcController::class, 'showq'])->name('dfc.showq');


 Route::get ('/dmc', [App\Http\Controllers\DmcController::class, 'show'])->name('dmc.show');
 Route::post ('/dmcr', [App\Http\Controllers\DmcController::class, 'showq'])->name('dmc.showq');


 Route::get ('/oldcert', [App\Http\Controllers\HomeController::class, 'oldcertificateindex'])->name('oldcert.index');

Route::get ('/showoldcert', [App\Http\Controllers\HomeController::class, 'oldcertificateshow'])->name('oldcert.show');

Route::get ('/oldentry/{id}', [App\Http\Controllers\HomeController::class, 'oldcertificatesentry'])->name('oldentry.show');

Route::post ('/oldsave', [App\Http\Controllers\HomeController::class, 'oldentrysave'])->name('oldsave.show');



Route::get ('/oldestcert', [App\Http\Controllers\HomeController::class, 'oldestcertificate'])->name('oldest.index');

Route::get ('/oldestshow', [App\Http\Controllers\HomeController::class, 'oldestshow'])->name('oldestshow.show');

Route::get ('/oldestentry/{id}', [App\Http\Controllers\HomeController::class, 'oldestentry'])->name('oldestentry.show');

Route::post ('/oldestsave', [App\Http\Controllers\HomeController::class, 'oldestsave'])->name('oldestsave.show');

Route::get ('/tabcertificate', [App\Http\Controllers\TolddataController::class, 'createCertificate'])->name('tabcertificate');
Route::post ('/tabcertificatesave', [App\Http\Controllers\TolddataController::class, 'storeCertificate'])->name('tabcertificatesave');

Route::get('medicalreport/referralcreate/{id}', [MedicalboardController::class, 'referralcreate'])->name('medicalreport.referralcreate');

Route::post('medicalreport/referralstore', [MedicalboardController::class, 'referralstore'])->name('medicalreport.refarralstore');

Route::get('/sort', [MedicalboardController::class, 'sort'])->name('sort');


Route::get ('/addBoardType', [App\Http\Controllers\TolddataController::class, 'addBoardType'])->name('addBoardType');




Route::post ('/BoardTypeSave', [App\Http\Controllers\TolddataController::class, 'BoardTypeSave'])->name('BoardTypeSave');

Route::get ('/revendordis', [App\Http\Controllers\Recontroller::class, 'revendordistrict'])->name('venodr.district');
Route::get('/qavenprofiler', [App\Http\Controllers\Recontroller::class, 'qavendorprofile'])->name('qavenprofiler');
Route::get('/qavenprofilerd/{board}', [App\Http\Controllers\Recontroller::class, 'qavendorprofiled'])->name('qavenprofilerd');

Route::get('/dabdashboardquery', [MaindashboardController::class, 'dabdashboardquery'])->name('dabdashboardquery');

Route::get('/director/pdfdab', [MaindashboardController::class, 'pdfdab'])->name('director.pdfdab');

Route::post('/director/pdfquery', [MaindashboardController::class, 'pdfquery'])->name('director.pdfquery');

Route::get('/exportexcel/{type}', [UserControlller::class, 'exportexcel'])->name('exportexcel');
Route::get('/exceldab/{type}', [UserControlller::class, 'exceldab'])->name('exceldab');
Route::post('/excelquery', [UserControlller::class, 'excelquery'])->name('excelquery');
Route::post ('/get-btehsils-by-bdistrict', [AppointmentController::class, 'getbtehsil']);
Route::get('/PSPAdashboard', [PSPAController::class, 'dashboard'])->name('PSPAdashboard');

Route::get('/PSPAlist', [PSPAController::class, 'list'])->name('PSPAlist');

Route::post ('/pspa/store', [PSPAController::class, 'store'])->name('PSPA.store');

Route::get ('/pspa/search', [PSPAController::class, 'search'])->name('PSPA.search');

Route::get('/pspa/excel', [PSPAController::class, 'excel'])->name('pspaexcel');

Route::get('/notdisabled', [MaindashboardController::class, 'notdisabled'])->name('notdisabled');

Route::get('/dcrcreports', [MaindashboardController::class, 'dcrcreports'])->name('dcrcreports');

Route::get('/dmcreports', [MaindashboardController::class, 'dmcreports'])->name('dmcreports');

Route::get('/dfcreports', [MaindashboardController::class, 'dfcreports'])->name('dfcreports');

Route::get('/allreportsearch', [App\Http\Controllers\MonthlyReportController::class, 'search'])->name('allreportsearch');



// divisional director all routes


Route::get('/divisiondashboard', [DivisionController::class, 'dashboard'])->name('divisiondashboard');



Route::get('/division/dabsdashboard', [DivisionController::class, 'dabsdashboard'])->name('division.dabsdashboard');

Route::get('/division/dabdashboardquery', [DivisionController::class, 'dabdashboardquery'])->name('division.dabdashboardquery');

Route::get('/division/pdfdab', [DivisionController::class, 'pdfdab'])->name('division.pdfdab');

Route::post('/division/pdfquery', [DivisionController::class, 'pdfquery'])->name('division.pdfquery');

Route::get('/division/exportexcel/{type}', [DivisionController::class, 'exportexcel'])->name('division.exportexcel');

Route::get('/division/exceldab/{type}', [DivisionController::class, 'exceldab'])->name('division.exceldab');

Route::post('/division/excelquery', [DivisionController::class, 'excelquery'])->name('division.excelquery');



Route::get('/division/we', [DivisionController::class,'divisionwe'])->name('division.we');



// division doctor

Route::get('/division/dpcrdpdivision', [DivisionController::class, 'dpcrdpdivision'])->name('division.dpcrdpdivision');

Route::middleware(['auth:sanctum', 'verified'])->post ('/division/msdocstat', [DivisionController::class, 'msdocstat']);

// Division PAC

Route::get('/division/divisiondistrict', [DivisionController::class, 'divisionbydistrict'])->name('division.divisiondistrict');

Route::get('/division/qa', [DivisionController::class, 'pacqa'])->name('division.qa');



// division Nadra

Route::middleware(['auth:sanctum', 'verified'])->get ('/division/nadra', [DivisionController::class, 'getAge'])->name('division.nadra.getAge');

// division Monthly report -

Route::get('/division/dcrcreports', [DivisionController::class, 'dcrcreports'])->name('dcrcreports');

Route::post ('/division/dcrcshow', [DivisionController::class, 'dcrcshow'])->name('dcrcshow');

Route::get('/division/dmcreports', [DivisionController::class, 'dmcreports'])->name('dmcreports');

Route::post ('/division/dmcr', [DivisionController::class, 'showdmcr'])->name('showdmcr');

Route::get('/division/dfcreports', [DivisionController::class, 'dfcreports'])->name('dfcreports');

Route::post ('/division/dfcr', [DivisionController::class, 'showdfc'])->name('showdfc');

// division verification

Route::get('/division/verification', [DivisionController::class, 'verificationform']);

Route::post('/division/verificationresult', [DivisionController::class, 'verificationshow']);

// division Not disabled

Route::get('/division/notdisabledindex', [DivisionController::class, 'notdisabledindex'])->name('division.notdisabledindex');

//division tracking

Route::get('/division/statuspwd', [DivisionController::class, 'statuspwd']);


Route::get('/division/totalpwd', [DivisionController::class, 'totalpwd'])->name('division.totalpwd');

Route::get('/division/pwddab/{id}', [DivisionController::class, 'pwddab'])->name('division.pwddab');

//  Main dashboard  physical links 

Route::get('/division/phy/{id}', [DivisionController::class, 'phy'])->name('division.phy');

Route::get('/division/absphy/{id}', [DivisionController::class, 'absphy'])->name('division.absphy');

Route::get('/division/phymale/{id}', [DivisionController::class, 'phymale'])->name('division.phymale');

Route::get('/division/phyfemale/{id}', [DivisionController::class, 'phyfemale'])->name('division.phyfemale');

Route::get('/division/phytrans/{id}', [DivisionController::class, 'phytrans'])->name('division.phytrans');

//  Main dashboard visual links 

Route::get('/division/visual/{id}', [DivisionController::class, 'visual'])->name('division.visual');

Route::get('/division/absvisual/{id}', [DivisionController::class, 'absvisual'])->name('division.absvisual');

Route::get('/division/visualmale/{id}', [DivisionController::class, 'visualmale'])->name('division.visualmale');

Route::get('/division/visualfemale/{id}', [DivisionController::class, 'visualfemale'])->name('division.visualfemale');

Route::get('/division/visualtrans/{id}', [DivisionController::class, 'visualtrans'])->name('division.visualtrans');

//  Main dashboard hearning & Deaf & dumb links 

Route::get('/division/hearing/{id}', [DivisionController::class, 'hearing'])->name('division.hearing');

Route::get('/division/hearingabs/{id}', [DivisionController::class, 'hearingabs'])->name('division.hearingabs');

Route::get('/division/hearmale/{id}', [DivisionController::class, 'hearmale'])->name('division.hearmale');

Route::get('/division/hearfemale/{id}', [DivisionController::class, 'hearfemale'])->name('division.hearfemale');

Route::get('/division/heartrans/{id}', [DivisionController::class, 'heartrans'])->name('division.heartrans');

Route::get('/division/inte/{id}', [DivisionController::class, 'inte'])->name('division.inte');

Route::get('/division/absint/{id}', [DivisionController::class, 'absint'])->name('division.absint');

Route::get('/division/intmale/{id}', [DivisionController::class, 'intmale'])->name('division.intmale');

Route::get('/division/intfemale/{id}', [DivisionController::class, 'intfemale'])->name('division.intfemale');

Route::get('/division/inttrans/{id}', [DivisionController::class, 'inttrans'])->name('division.inttrans');

//  Main dashboard fit/notfit links 

Route::get('/division/fitpwd/{id}', [DivisionController::class, 'fitpwd'])->name('division.fitpwd');

Route::get('/division/notfitpwd/{id}', [DivisionController::class, 'notfitpwd'])->name('division.notfitpwd');



// Register changes =yes

Route::post ('/get-bdivisions-by-province', [App\Http\Controllers\Auth\RegisterController::class, 'regbdivision']);

Route::post ('/get-bdistricts-by-division', [App\Http\Controllers\Auth\RegisterController::class, 'registerbdistrict']);

// admintest required

Route::post ('/get-divisions-by-province', [DivisionController::class, 'regbdivision']);

Route::post ('/get-districts-by-division', [DivisionController::class, 'registerbdistrict']);

Route::post ('/get-board-by-bdistrict', [DivisionController::class, 'regmboard']);

Route::post ('/get-dates-by-aboard', [DivisionController::class, 'getadate']);

Route::post ('/get-division-by-auth', [DivisionController::class, 'authdivision']);

Route::get('/reassessmentrequest', function () {
    return view('reassess.request');
});
Route::get('/reassessstatus',[ReassessmentController::class, 'status'])->name('reassessstatus');
Route::post('/requestass',[ReassessmentController::class, 'requestass'])->name('requestass');
Route::get('/ddindex',[ReassessmentController::class, 'index'])->name('ddindex');
Route::get('/ddvreassess/{id}/{flag}',[ReassessmentController::class, 'show']);
Route::get('/ddindexsearch', [ReassessmentController::class, 'search'])->name('ddindexsearch');
Route::get('/reassessappoint', [AppointmentController::class, 'reassessappoint'])->name('reassessappoint');
Route::get('reassessappoint/aindex', [ReassessmentController::class, 'aindex'])->name('reassessappoint.aindex');
Route::get('reassa/indexcopy', [ReassessmentController::class, 'indexcopy'])->name('reassessappoint.indexcopy');

// Usama Umer -
Route::get('/reassessmentall',[ReassessmentController::class, 'reassessmentall'])->name('reassessmentall');
Route::get('/reassessmentall1',[ReassessmentController::class, 'reassessmentall1'])->name('reassessmentall1');
 Route::get('/ddreassess/{id}/{flag}',[ReassessmentController::class, 'show5']);
Route::get('/reassessall',[ReassessmentController::class, 'reassessall'])->name('reassessall');
Route::get('/reassessall1',[ReassessmentController::class, 'reassessall1'])->name('reassessall1');
Route::get('/ddreassessall/{id}/{flag}',[ReassessmentController::class,'show2']);
Route::post('/msoreassess/{id}',[ReassessmentController::class,'show1']);
// Route::get('/userUpdate/{id}',[PwdpinfoController::class, 'editcopy']);

Route::patch('/indexcopy/{pwdpinfo}', [PwdpinfoController::class, 'updatecopy']);

Route::post('/medicalreport/storecopy',[MedicalboardController::class, 'storecopy'])->name('medicalreport.storecopy');
Route::get('medicalreport/mbindexcopy', [MedicalboardController::class, 'mbindexcopy'])->name('medicalreport.mbindexcopy');
Route::get('assess/arindexcopy', [AssessmentreportboardController::class, 'arindexcopy'])->name('assessmentreport.arindexcopy');
Route::get('/assess/ddstatincopy', [AssessmentreportboardController::class, 'ddstatincopy'])->name('assessreport.ddstatincopy');
Route::post('/medicalreport/storecopy',[MedicalboardController::class, 'storecopy'])->name('medicalreport.storecopy');
Route::get('medicalreport/mbindexcopy', [MedicalboardController::class, 'mbindexcopy'])->name('medicalreport.mbindexcopy');


Route::get('assessmentreport/rshow/{id}', [AssessmentreportboardController::class, 'rshow'])->name('assessmentreport.rshow');
Route::get('assessmentreport/reditverify/{pwdpinfo}', [AssessmentreportboardController::class, 'reditverify'])->name('assessmentreport.reditverify');
Route::patch('assessmentreport/update1/{id}', [AssessmentreportboardController::class, 'update1'])->name('assessmentreport.update1');
 Route::get('medicalreport/create/{id}', [MedicalboardController::class, 'create'])->name('medicalreport.create');
 Route::get('medicalreport/createcopy/{id}', [MedicalboardController::class, 'createcopy'])->name('medicalreport.createcopy');



Route::get('/editpacmrtype/{pwdpinfo}', [PACController::class, 'editpacmrtype'])->name('editpacmrtype');
Route::post('/referotherpac',  [PACController::class, 'referotherpac'])->name('referotherpac');
Route::get('pacsolcs', [PACController::class, 'pacsolcs'])->name('pacsolcs');
Route::get('/sortforcause', [MedicalboardController::class, 'sortforcause'])->name('sortforcause');
Route::get('/ddpending', [DdController::class, 'showpending'])->name('ddpending');
Route::get('/ddoldl', [DdController::class, 'ddoldl'])->name('ddoldl');
Route::get('/sddoldl', [DdController::class, 'sddoldl'])->name('sddoldl');
Route::get('/bddoldl', [DdController::class, 'bddoldl'])->name('bddoldl');
Route::get('/ddold', [DdController::class, 'ddold'])->name('ddold');
Route::get('/sddold', [DdController::class, 'sddold'])->name('sddold');
Route::get('/bddold', [DdController::class, 'bddold'])->name('bddold');


Route::get('listmedrep', [MedicalboardController::class, 'listmedrep'])->name('listmedrep');

Route::post('sortlistMBbyboard', [MedicalboardController::class, 'sortlistMBbyboard']);

Route::get('sortMBbycnic', [MedicalboardController::class, 'sortMBbycnic']);

Route::get('updatembstatus/{id}', [MedicalboardController::class, 'updatembstatus'])->name('updatembstatus');

Route::post('saveuserMB', [MedicalboardController::class, 'saveuserMB']);

Route::get('completemedrep', [MedicalboardController::class, 'completemedrep'])->name('completemedrep');

Route::post('sortcomplistMBbyboard', [MedicalboardController::class, 'sortcomplistMBbyboard']);

Route::get('sortcompMBbycnic', [MedicalboardController::class, 'sortcompMBbycnic']);
// dd dashboard
Route::get('/exportexcelolddata', [DdController::class, 'ddoldexcel'])->name('ddoldexcel');
Route::get('/exportexceloldldata', [DdController::class, 'ddoldlexcel'])->name('ddoldlexcel');

// Route::get('/dddashboard1', [HomeController::class, 'ddindex1'])->name('dddashboard1');
Route::get('/dddashboard1', [DdController::class, 'ddindex1'])->name('dddashboard');
Route::middleware(['auth:sanctum', 'verified'])->get('/dddashboard1', [DdController::class, 'ddindex1'])->name('DD.dddashboard');
Route::get('/dddashboardStats', [DdController::class, 'dddashboard1'])->name('dddashboardStats');

Route::get('/divisiondashboard1', [DivisionController::class, 'dashboard1'])->name('divisiondashboard1');


Route::get('/basicChanges',[HomeController::class, 'changingRequests'])->name('basicChanges');

Route::get('/changings/{id}',[HomeController::class, 'changings']);

Route::get('/approved/{id}/{flag}',[HomeController::class, 'approval']);


Route::get('/userUpdate/{id}',[PwdpinfoController::class, 'editcopy'])->name('userUpdate');

// Route::patch('/indexcopy/{pwdpinfo}', [PwdpinfoController::class, 'updatecopy']);

Route::get('/changing/{id}',[HomeController::class, 'changing'])->name('changing');

Route::get('/appovedRequests',[PwdpinfoController::class, 'approved'])->name('appovedRequests');

Route::get('/archivethq', function () {
    return view('THQ.olddata');
});
Route::post ('/archivesavethq', [App\Http\Controllers\THQController::class, 'store']);
Route::get ('/thqcert', [THQController::class, 'thqindex']);
Route::get ('/archivethqs', [THQController::class, 'archivethqs']);
Route::get ('/thqentrye/{id}', [THQController::class, 'thqcertificatesentrye'])->name('thqentrye.show');
Route::get ('/showthqcert', [THQController::class, 'thqcertificateshow']);
Route::get ('/showthqcertmso', [THQController::class, 'thqcertificateshowmso'])->name('showthqcertmso');
Route::get ('/showthqbcert/{board}', [THQController::class, 'thqbcertificateshow'])->name('thqb.show');
Route::get ('/thqentry/{id}', [THQController::class, 'thqcertificatesentry'])->name('thqentry.show');
Route::get ('/thqentrymso/{id}', [THQController::class, 'thqcertificatesentrymso'])->name('thqentrymso.show');
Route::post ('/thqupdate/{id}', [THQController::class, 'update'])->name('thqupdate');
Route::post ('/thqsave', [THQController::class, 'thqentrysave'])->name('thqsave.show');
Route::post ('/thqsavemso', [THQController::class, 'thqentrysavemso'])->name('thqsavemso.show');
Route::post ('/archivesave1/{id}', [App\Http\Controllers\OlddataController::class, 'store1']);


// uu
Route::post('/updateOTPverify/{id}',[PwdpinfoController::class, 'updateOTPverify']);
Route::post('/basicInformationChanges/{id}',[PwdpinfoController::class, 'basicInformationChanges']);
Route::get('/basicInformationUpdate/{id}',[PwdpinfoController::class, 'basicInformationUpdate']);


// Route::get('/userUpdate/{id}',[PwdpinfoController::class, 'editcopy']);

Route::get('/educationupdate/{id}',[PwdpinfoController::class, 'eduupdate']);

Route::get('/experienceupdate/{id}',[PwdpinfoController::class, 'expupdate']);

Route::get('/medicalupdate/{id}',[PwdpinfoController::class, 'Medicalupdate']);

Route::post('/updateeducation/{id}',[PwdpinfoController::class, 'updateeducation']);

Route::post('/updatemedical/{id}',[PwdpinfoController::class, 'updatemedical']);

Route::post('/updateexperience/{id}',[PwdpinfoController::class, 'updateexperience']);

// Route::patch('/indexcopy/{pwdpinfo}', [PwdpinfoController::class, 'updatecopy']);


Route::get('/requestDetails',[HomeController::class,'requestsDetails']);

Route::get('/notdisabledverification/{cnic}', [MaindashboardController::class, 'notdisabledverification'])->name('notdisabledverification');


Route::get ('/bm', [App\Http\Controllers\BaitulmaalController::class, 'create'])->name('bm.create'); 
Route::post ('/bmsave', [App\Http\Controllers\BaitulmaalController::class, 'store']); 
Route::get ('/bmshow', [App\Http\Controllers\BaitulmaalController::class,'show']);

Route::namespace('App\Http\Controllers')->group(function(){
    Route::middleware(['auth:sanctum', 'verified'])->group(function(){
        Route::get('/nadra/future/sort', 'NadraController@sortfuturenadra');
        Route::get('/nadra/futuredata', 'NadraController@futurenadra');
        Route::get('/nadra/futureadate', 'NadraController@futureadate');
        Route::get('/nadra/old/sort', 'NadraController@sortoldnadra');
        Route::get('/nadra/olddata', 'NadraController@oldnadra');
        Route::get('/nadra/oldadate', 'NadraController@oldadate');
        Route::post ('/get-adates-by-nadraboard', 'NadraController@adatebyboard');
        Route::post ('/get-oldadates-by-nadraboard', 'NadraController@oldadatesbyboard');
        Route::get('/nadra/adatedata', 'NadraController@futureadatedata');
    });
});


// muzamil
Route::get('consultantdoc/consultanteditqabefore', [MedicalboardController::class, 'consultanteditqabefore']);
Route::get('consultantdoc/consultantindexeditqabefore', [MedicalboardController::class, 'oldfileshoweditqabefore'])->name('consultantdoc.consultantindexeditqabefore');;
Route::get('consultantmrarudetailsbefore/{appointment}', [MedicalboardController::class, 'oldfileeditumrarbefore'])->name('consultantmrarudetailsbefore');
Route::post('consultantmrareditupdatebefore/{appointment}', [MedicalboardController::class, 'oldfileeditupdatemrarbefore'])->name('consultantmrareditupdatebefore');

Route::get('/tracking/{id}',[PwdpinfoController::class, 'tracking']);
Route::get('/reassessreferalcase',[MedicalboardController::class,'reassessReffer'])->name('medicalreport.reassesscase');

Route::middleware(['auth:sanctum', 'verified'])->get('consultantdoc/consultantdistrictcausesingle', function () {

    return view('/consultantdoc/consultantdistrictcausesingle');

});
Route::post('consultantmrupdatesinlge/{appointment}', [MedicalboardController::class, 'oldfileupdatesingle'])->name('consultantmrupdatesingle');
Route::get('consultantdoc/consultantcausesingle', [MedicalboardController::class, 'oldfilecausesingle'])->name('consultantdoc.consultantcausesingle');


//updateinfo tracking
//  Route

Route::get('/tracking/{id}',[PwdpinfoController::class, 'tracking']);
Route::post('medicalreport/referralstorecopy', [MedicalboardController::class, 'referralstorecopy'])->name('medicalreport.refarralstorecopy');

Route::get('/thqdashboard', [App\Http\Controllers\THQController::class, 'thqswo'])->name('thqdashboard');

// Director dashboard reassessment module 
Route::get('/director/reassessment', [MaindashboardController::class, 'reassessment'])->name('director.reassessment');

Route::get('/director/reassessment/totalReassessCaseByBoard', [MaindashboardController::class, 'TotalReassessCaseByBoard']);
Route::get('/director/reassessment/totalPending', [MaindashboardController::class, 'total_reassess_pending']);
Route::get('/director/reassessment/totalRejected', [MaindashboardController::class, 'total_reassess_rejected']);
Route::get('/director/reassessment/totalApproved', [MaindashboardController::class, 'total_reassess_approved']);
Route::get('/director/reassessment/totalAppointment', [MaindashboardController::class, 'total_reassess_appointment']);
Route::get('/director/reassessment/totalMdboard', [MaindashboardController::class, 'total_reassess_mdboard']);
Route::get('/director/reassessment/TotalDDverified', [MaindashboardController::class, 'total_reassess_ddverified']);

Route::get('/director/reassessment/searchTotalReassessCaseByBoard', [MaindashboardController::class, 'SearchTotalReassessCaseByBoard']);
Route::get('/director/reassessment/searchTotalPending', [MaindashboardController::class, 'search_total_reassess_pending']);
Route::get('/director/reassessment/searchTotalRejected', [MaindashboardController::class, 'search_total_reassess_rejected']);
Route::get('/director/reassessment/searchTotalApproved', [MaindashboardController::class, 'search_total_reassess_approved']);
Route::get('/director/reassessment/searchTotalAppointment', [MaindashboardController::class, 'search_total_reassess_appointment']);
Route::get('/director/reassessment/searchTotalMdboard', [MaindashboardController::class, 'search_total_reassess_mdboard']);
Route::get('/director/reassessment/searchTotalDDverified', [MaindashboardController::class, 'search_total_reassess_ddverified']);


Route::get('/director/reassessment/reassessCaseByBoard/{id}', [MaindashboardController::class, 'reassessCaseByBoard']);
Route::get('/director/reassessment/pending/{id}', [MaindashboardController::class, 'reassess_pending']);
Route::get('/director/reassessment/rejected/{id}', [MaindashboardController::class, 'reassess_rejected']);
Route::get('/director/reassessment/approved/{id}', [MaindashboardController::class, 'reassess_approved']);
Route::get('/director/reassessment/appointment/{id}', [MaindashboardController::class, 'reassess_appointment']);
Route::get('/director/reassessment/mdboard/{id}', [MaindashboardController::class, 'reassess_mdboard']);
Route::get('/director/reassessment/ddverified/{id}', [MaindashboardController::class, 'reassess_ddverified']);

Route::get('/director/reassessment/reassessCaseByBoardSearch/{id}', [MaindashboardController::class, 'reassessCaseByBoardSearch']);
Route::get('/director/reassessment/search_pending/{id}', [MaindashboardController::class, 'reassess_pending_search']);
Route::get('/director/reassessment/search_rejected/{id}', [MaindashboardController::class, 'reassess_rejected_search']);
Route::get('/director/reassessment/search_approved/{id}', [MaindashboardController::class, 'reassess_approved_search']);
Route::get('/director/reassessment/search_appointment/{id}', [MaindashboardController::class, 'reassess_appointment_search']);
Route::get('/director/reassessment/search_mdboard/{id}', [MaindashboardController::class, 'reassess_mdboard_search']);
Route::get('/director/reassessment/search_ddverified/{id}', [MaindashboardController::class, 'reassess_ddverified_search']);

// end director reassessment module #

// start director updateinfo module 

Route::get('/director/updatedInfoPwd', [PwdpinfoController::class, 'updatedInfoPwd'])->name('director.updatedInfoPwd');
Route::get('/director/totalUpdatedInfoPwd', [PwdpinfoController::class, 'totalUpdatedInfoPwd'])->name('director.totalUpdatedInfoPwd');
Route::get('/director/searchUpdatedInfoPwd', [PwdpinfoController::class, 'searchUpdatedInfoPwd']);
Route::get('/director/boardUpdatedInfoPwd/{id}', [PwdpinfoController::class, 'boardUpdatedInfoPwd']);
Route::get('/director/searchboardUpdatedInfoPwd/{id}', [PwdpinfoController::class, 'searchboardUpdatedInfoPwd']);

// end 

Route::get('/thq', function () {

    return view('THQ.thqolddata');

});
Route::get('/thqmso', [App\Http\Controllers\THQController::class, 'create']);

Route::post ('/savethq', [App\Http\Controllers\THQController::class, 'storethq']);
Route::post ('/savethqmso', [App\Http\Controllers\THQController::class, 'storemso']);

Route::get ('/thqshow', [App\Http\Controllers\THQController::class, 'thqdata']);

Route::get ('/thqshow', [App\Http\Controllers\THQController::class, 'thqdata']);
Route::get ('/tabcerti/{id}', [App\Http\Controllers\THQController::class, 'tabcertiverify'])->name('tabcerti');
Route::get ('/thqverify/{id}', [App\Http\Controllers\THQController::class, 'thqverify'])->name('thqverify');

Route::get('/pendcase/{id}', [PACController::class, 'pendcase']);

Route::get('/resolvedcase/{id}', [PACController::class, 'resolvedcase']);

Route::get('/refcase/{id}', [PACController::class, 'refcase']);

Route::get('/pendcausecase/{id}', [PACController::class, 'pendcausecase']);
Route::get('/resolvedcausecase/{id}', [PACController::class, 'resolvedcausecase']);
Route::get('/refcausecase/{id}', [PACController::class, 'refcausecase']);

Route::get('/dmc_monthlyreport/exportexcel', [UserControlller::class, 'monthlyreport_DMC_exportexcel']);
Route::get('/dfc_monthlyreport/exportexcel', [UserControlller::class, 'monthlyreport_DFC_exportexcel']);
Route::get('/dcrc_monthlyreport/exportexcel', [UserControlller::class, 'monthlyreport_DCRC_exportexcel']);


// concessions
Route::get('/concessions', [App\Http\Controllers\ConcessionController::class, 'concessions']);

// Not-Disabled Letter => DirectorPCRDP-uu
Route::get('/director/notdisabled/{id}', [AssessmentreportboardController::class, 'notdisabled']);

// dabsdashboard = UsamaUmer
Route::get('/director/totalbyBoardList/{id}', [AssessmentreportboardController::class, 'totalbyBoardList'])->name('director.totalbyBoardList');
Route::get('/director/phyList/{id}', [AssessmentreportboardController::class, 'phyList'])->name('director.phyList');
Route::get('/director/absphyList/{id}', [AssessmentreportboardController::class, 'absphyList'])->name('director.absphyList');
Route::get('/director/phymaleList/{id}', [AssessmentreportboardController::class, 'phymaleList'])->name('director.phymaleList');
Route::get('/director/phyfemaleList/{id}', [AssessmentreportboardController::class, 'phyfemaleList'])->name('director.phyfemaleList');
Route::get('/director/phytransList/{id}', [AssessmentreportboardController::class, 'phytransList'])->name('director.phytransList');
Route::get('/director/visualList/{id}', [AssessmentreportboardController::class, 'visualList'])->name('director.visualList');
Route::get('/director/absvisualList/{id}', [AssessmentreportboardController::class, 'absvisualList'])->name('director.absvisualList');
Route::get('/director/visualmaleList/{id}', [AssessmentreportboardController::class, 'visualmaleList'])->name('director.visualmaleList');
Route::get('/director/visualfemaleList/{id}', [AssessmentreportboardController::class, 'visualfemaleList'])->name('director.visualfemaleList');
Route::get('/director/visualtransList/{id}', [AssessmentreportboardController::class, 'visualtransList'])->name('director.visualtransList');
Route::get('/director/hearingList/{id}', [AssessmentreportboardController::class, 'hearingList'])->name('director.hearingList');
Route::get('/director/abshearingList/{id}', [AssessmentreportboardController::class, 'abshearingList'])->name('director.abshearingList');
Route::get('/director/hearingmaleList/{id}', [AssessmentreportboardController::class, 'hearingmaleList'])->name('director.hearingmaleList');
Route::get('/director/hearingfemaleList/{id}', [AssessmentreportboardController::class, 'hearingfemaleList'])->name('director.hearingfemaleList');
Route::get('/director/hearingtransList/{id}', [AssessmentreportboardController::class, 'hearingtransList'])->name('director.hearingtransList');
Route::get('/director/intelList/{id}', [AssessmentreportboardController::class, 'intelList'])->name('director.intelList');
Route::get('/director/absintelList/{id}', [AssessmentreportboardController::class, 'absintelList'])->name('director.absintelList');
Route::get('/director/intelmaleList/{id}', [AssessmentreportboardController::class, 'intelmaleList'])->name('director.intelmaleList');
Route::get('/director/intelfemaleList/{id}', [AssessmentreportboardController::class, 'intelfemaleList'])->name('director.intelfemaleList');
Route::get('/director/inteltransList/{id}', [AssessmentreportboardController::class, 'inteltransList'])->name('director.inteltransList');
Route::get('/director/fittoworkList/{id}', [AssessmentreportboardController::class, 'fittoworkList'])->name('director.fittoworkList');
Route::get('/director/notfittoworkList/{id}', [AssessmentreportboardController::class, 'notfittoworkList'])->name('director.notfittoworkList');

Route::get('/director/sDirtList', [AssessmentreportboardController::class, 'sDirtList'])->name('assessmentreport.sDirtList');

Route::get('/director/physical', [MaindashboardController::class, 'physical'])->name('director.physical');
Route::get('/director/sDirtListPhy', [AssessmentreportboardController::class, 'sDirtListPhy'])->name('director.sDirtListPhy');

Route::get('/director/physicalAbsent', [MaindashboardController::class, 'physicalAbsent'])->name('director.physicalAbsent');
Route::get('/director/sDirtListPhyAbsent', [AssessmentreportboardController::class, 'sDirtListPhyAbsent'])->name('director.sDirtListPhyAbsent');

Route::get('/director/physicalMale', [MaindashboardController::class, 'physicalMale'])->name('director.physicalMale');
Route::get('/director/sDirtListPhyMale', [AssessmentreportboardController::class, 'sDirtListPhyMale'])->name('director.sDirtListPhyMale');

Route::get('/director/physicalFemale', [MaindashboardController::class, 'physicalFemale'])->name('director.physicalFemale');
Route::get('/director/sDirtListPhyFemale', [AssessmentreportboardController::class, 'sDirtListPhyFemale'])->name('director.sDirtListPhyFemale');

Route::get('/director/physicalTransgender', [MaindashboardController::class, 'physicalTransgender'])->name('director.physicalTransgender');
Route::get('/director/sDirtListPhyTransgender', [AssessmentreportboardController::class, 'sDirtListPhyTransgender'])->name('director.sDirtListPhyTransgender');
// vs again
Route::get('/director/visuals', [MaindashboardController::class, 'visuals'])->name('director.visuals');
Route::get('/director/sDirtListvisuals', [AssessmentreportboardController::class, 'sDirtListVis'])->name('director.sDirtListVis');

Route::get('/director/visualsAbsent', [MaindashboardController::class, 'visualsAbsent'])->name('director.visualsAbsent');
Route::get('/director/sDirtListVisAbsent', [AssessmentreportboardController::class, 'sDirtListVisAbsent'])->name('director.sDirtListVisAbsent');

Route::get('/director/visualsMale', [MaindashboardController::class, 'visualsMale'])->name('director.visualsMale');
Route::get('/director/sDirtListVisMale', [AssessmentreportboardController::class, 'sDirtListVisMale'])->name('director.sDirtListVisMale');

Route::get('/director/visualsFemale', [MaindashboardController::class, 'visualsFemale'])->name('director.visualsFemale');
Route::get('/director/sDirtListVisFemale', [AssessmentreportboardController::class, 'sDirtListVisFemale'])->name('director.sDirtListVisFemale');

Route::get('/director/visualsTransgender', [MaindashboardController::class, 'visualsTransgender'])->name('director.visualsTransgender');
Route::get('/director/sDirtListVisTransgender', [AssessmentreportboardController::class, 'sDirtListVisTransgender'])->name('director.sDirtListVisTransgender');
// hearning again
Route::get('/director/hearingAll', [MaindashboardController::class, 'hearingAll'])->name('director.hearingAll');
Route::get('/director/sDirtListhearingAll', [AssessmentreportboardController::class, 'sDirtListhearingAll'])->name('director.sDirtListhearingAll');

Route::get('/director/hearingAbsents', [MaindashboardController::class, 'hearingAbsents'])->name('director.hearingAbsents');
Route::get('/director/sDirtListhearingAbsents', [AssessmentreportboardController::class, 'sDirtListhearingAbsents'])->name('director.sDirtListhearingAbsents');

Route::get('/director/hearingMales', [MaindashboardController::class, 'hearingMales'])->name('director.hearingMales');
Route::get('/director/sDirtListhearingMales', [AssessmentreportboardController::class, 'sDirtListhearingMales'])->name('director.sDirtListhearingMales');

Route::get('/director/hearingFemales', [MaindashboardController::class, 'hearingFemales'])->name('director.hearingFemales');
Route::get('/director/sDirtListhearingFemales', [AssessmentreportboardController::class, 'sDirtListhearingFemales'])->name('director.sDirtListhearingFemales');

Route::get('/director/hearingTransgenders', [MaindashboardController::class, 'hearingTransgenders'])->name('director.hearingTransgenders');
Route::get('/director/sDirtListhearingTransgenders', [AssessmentreportboardController::class, 'sDirtListhearingTransgenders'])->name('director.sDirtListhearingTransgenders');
// intel again
Route::get('/director/intellectualAll', [MaindashboardController::class, 'intellectualAll'])->name('director.intellectualAll');
Route::get('/director/sDirtListintellectualAll', [AssessmentreportboardController::class, 'sDirtListintellectualAll'])->name('director.sDirtListintellectualAll');

Route::get('/director/intellectualAbsents', [MaindashboardController::class, 'intellectualAbsents'])->name('director.intellectualAbsents');
Route::get('/director/sDirtListintellectualAbsents', [AssessmentreportboardController::class, 'sDirtListintellectualAbsents'])->name('director.sDirtListintellectualAbsents');

Route::get('/director/intellectualMales', [MaindashboardController::class, 'intellectualMales'])->name('director.intellectualMales');
Route::get('/director/sDirtListintellectualMales', [AssessmentreportboardController::class, 'sDirtListintellectualMales'])->name('director.sDirtListintellectualMales');

Route::get('/director/intellectualFemales', [MaindashboardController::class, 'intellectualFemales'])->name('director.intellectualFemales');
Route::get('/director/sDirtListintellectualFemales', [AssessmentreportboardController::class, 'sDirtListintellectualFemales'])->name('director.sDirtListintellectualFemales');

Route::get('/director/intellectualTransgenders', [MaindashboardController::class, 'intellectualTransgenders'])->name('director.intellectualTransgenders');
Route::get('/director/sDirtListintellectualTransgenders', [AssessmentreportboardController::class, 'sDirtListintellectualTransgenders'])->name('director.sDirtListintellectualTransgenders');
// again fit to work or not
Route::get('/director/fittoworkAll', [MaindashboardController::class, 'fittoworkAll'])->name('director.fittoworkAll');
Route::get('/director/sDirtListfittoworkAll', [AssessmentreportboardController::class, 'sDirtListfittoworkAll'])->name('director.sDirtListfittoworkAll');
Route::get('/director/notfittoworkAll', [MaindashboardController::class, 'notfittoworkAll'])->name('director.notfittoworkAll');
Route::get('/director/sDirtListnotfittoworkAll', [AssessmentreportboardController::class, 'sDirtListnotfittoworkAll'])->name('director.sDirtListnotfittoworkAll');

// Willibrand Type-uu
Route::get('/director/willibrandAll', [MaindashboardController::class, 'dabsDataQuery']);
Route::get('/director/willibrandMales', [MaindashboardController::class, 'dabsDataQuery']);
Route::get('/director/willibrandFemales', [MaindashboardController::class, 'dabsDataQuery']);
Route::get('/director/willibrandTransgender', [MaindashboardController::class, 'dabsDataQuery']);
Route::get('/director/notDefinedfittoworkAll', [MaindashboardController::class, 'dabsDataQuery']);
Route::get('/director/willibrand/{id}', [MaindashboardController::class, 'dabsDataQueryParams']);
Route::get('/director/mwillibrand/{id}', [MaindashboardController::class, 'dabsDataQueryParams']);
Route::get('/director/fwillibrand/{id}', [MaindashboardController::class, 'dabsDataQueryParams']);
Route::get('/director/twillibrand/{id}', [MaindashboardController::class, 'dabsDataQueryParams']);
Route::get('/director/notdefinefittowork/{id}', [MaindashboardController::class, 'dabsDataQueryParams']);

// 1-9-23 
Route::post('/enableupdateswoname/{id}',[DdenableController::class, 'updateswoname'])->name('enable.storeswoname');

Route::get('/enableswo',[DdenableController::class, 'registeredapp'])->name('enable.registeredapp');
Route::get('/enableswoverify/{id}',[DdenableController::class, 'swdenableverify']);
Route::post('/storeswddata',[DdenableController::class, 'storeswddata'])->name('enable.storeswddata');
Route::get('/enableswdverifiedlist',[DdenableController::class, 'swdverifylist']);
Route::get('/enableswdrejectedlist',[DdenableController::class, 'swdrejectedlist']);
Route::get('/swdverifieddetail/{id}',[DdenableController::class, 'swdverifieddetail']);

// route for appdata records
Route::get('/director/AppPwds', [DdController::class, 'AppPwds'])->name('AppPwds');
Route::get('/director/appdatapwd/{name}/{id}', [DdController::class, 'appdatapwd'])->name('director.appdatapwd');

Route::get('/director/updateinfostats', [DdController::class, 'updateinfostats'])->name('director.updateinfostats');
Route::get('/director/updateinfofield/{name}/{id}', [DdController::class, 'updateinfofield'])->name('director.updateinfofield');
Route::get('/director/updateinfofieldpwd/{type}/{name}/{id}', [DdController::class, 'updateinfofieldpwd'])->name('director.updateinfofieldpwd');
// focal person
Route::get('/focalperson/dashboard', [FocalPersonController::class, 'index'])->name('focalpersondashboard');
