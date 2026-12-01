<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\APIController;
use App\Http\Controllers\PwdApiController;
use App\Http\Controllers\AllbatchController;
use App\Http\Controllers\DdenableController;
use App\Http\Controllers\DdController;
use App\Http\Controllers\API\CmStatsController;
use App\Http\Controllers\API\LoginController;
use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\API\ComponentController;
use App\Http\Controllers\API\ApidrtcController;
use App\Http\Controllers\API\ReassessmentController;
use App\Http\Controllers\API\ConcessionController;
use App\Http\Controllers\API\NashemanController;
use App\Http\Controllers\API\THQController;
use App\Http\Controllers\API\AppointmentController;
use App\Http\Controllers\API\BISPController;
use App\Http\Controllers\API\DocregController;
use App\Http\Controllers\API\ComplainController;
use App\Http\Controllers\API\MedicalboardController;
use App\Http\Controllers\API\ServiceProviderUsersController;
use App\Http\Controllers\API\AssessmentreportboardController;
use App\Http\Controllers\API\PACController;
use App\Http\Controllers\API\PwdpinfoController;
use App\Http\Controllers\API\VerifierController;
use App\Http\Controllers\HCAccountController;
use App\Http\Controllers\UatHCAccountController;
use App\Http\Controllers\API\BiometricController;
use App\Http\Controllers\API\CampofficerController;
use App\Http\Controllers\API\CaptchaController;
use App\Http\Controllers\API\DastakController;
use App\Http\Controllers\API\LabourController;
use App\Http\Controllers\HC\HimmatCardCM;
use App\Http\Controllers\API\WCCMController;
use App\Http\Controllers\HC\HcBopController;
use App\Http\Controllers\HC\UatHcBopController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\HC\allquery;
use App\Http\Controllers\HC\allquery1;
use App\Http\Controllers\HC\TestController;
use App\Http\Controllers\AMMController;
use App\Http\Middleware\BuildingPayments;
use App\Http\Controllers\SedDashboardController;

Route::get('/get-sed-dashboard-data', [SedDashboardController::class, 'getSedDashboardData']);
Route::get('/sed-transaction1-data', [SedDashboardController::class, 'getSedTransaction1Data']);






/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/Test/Data', [App\Http\Controllers\HC\TestController::class, 'CardStats']);
Route::get('/sendPendingSMS', [APIController::class, 'sendPendingSMS']);
Route::get('/pmt/updatepwdpinfo', [APIController::class, 'pmtupdate']);
Route::get('/pmt/updatepwdpinfos', [APIController::class, 'pmtupdates']);
Route::get('/notexistpmt/updatepwdpinfos', [APIController::class, 'notexistpmt']);
Route::get('/pmte/updatepwdpinfo', [APIController::class, 'pmteupdate']);
Route::get('/bop/hcbopregistrations', [HcBopController::class, 'hcbopregistrations']);
Route::get('/uat/bop/hcbopregistrations', [UatHcBopController::class, 'hcbopregistrations']);
Route::get('/bop/hcbopregistrationsd', [HcBopController::class, 'hcbopregistrationsd']);
Route::get('/bop/hcbopregistrationswa', [HcBopController::class, 'wasifac']);
Route::get('/bop/msg', [HcBopController::class, 'hcbopsms']);
Route::get('/bop/msg/t2', [HcBopController::class, 'hcbopsmst2']);
Route::get('/bop/hcbopregistrationsinquiry', [HcBopController::class, 'hcbopregistrationsinquiry']);
Route::get('/bop/hcbopregistrationsupdate', [HcBopController::class, 'hcbopregistrationsupdate']);
Route::get('/bop/hcbopregistrationsupdatesped', [HcBopController::class, 'hcbopregistrationsupdatesped']);
Route::get('/bop/hcbopregistrationupdated', [HcBopController::class, 'hcbopregistrationupdated']);
Route::get('/bop/hcboptopups', [HcBopController::class, 'hcbopregistrationstopups']);
Route::get('/uat/bop/hcboptopups', [UatHcBopController::class, 'hcbopregistrationstopups']);
Route::get('/hc/topup-successful', [AllbatchController::class, 'getTopUpSummary']);
Route::get('/get-batch1-data', [AllbatchController::class, 'Batch1']);
Route::get('/get3-batch3-data3', [AllbatchController::class, 'Batch3']);
Route::get('/get3B-batch3B-data3B', [AllbatchController::class, 'Batch3B']);
Route::get('/hc/year', [AllbatchController::class, 'Year']);
Route::get('/bop/pwddatastore', [HCAccountController::class, 'pwddatastore']);
Route::get('/bop/pwddatainquiry', [HCAccountController::class, 'pwddatainquiry']);
Route::get('/bop/pwddatatopup', [HCAccountController::class, 'pwddatatopup']);


Route::get('/himmatcard/cm-stats', [allquery::class, 'CardStats']);
Route::get('/himmatcard/cm', [allquery1::class, 'HimmatCardStats']);


Route::get('/bop/token', [HCAccountController::class, 'getToken']);
Route::get('/bop/token/data', [HCAccountController::class, 'getdata']);
Route::get('/bop/token/topup', [HCAccountController::class, 'boptoptest']);
Route::get('/bop/hcbopregistrationstopups', [HCAccountController::class, 'hcbopregistrationstopups']);

Route::post('/biometrics/data', [BiometricController::class, 'store']);
Route::middleware('account')->get('/bop/accountcreate', [HCAccountController::class, 'accountcreation']);
Route::middleware('account')->get('/bop/accountcreated', [HCAccountController::class, 'accountcreated']);
Route::middleware('account')->post('/bop/account/creations', [HCAccountController::class, 'accountstore']);
Route::middleware('account')->post('/bop/account/transactions', [HCAccountController::class, 'accounttransactions']);
Route::middleware('account')->post('/account-status-log', [HCAccountController::class, 'createAccountStatusLog']);
Route::middleware('account')->post('/bop/account/expiry-dormancy', [HCAccountController::class, 'createExpiryDormancyLog']);

Route::post('/uat/bop/updatedphonenos', [UatHCAccountController::class, 'getUpdatedphonenos']);
Route::post('/uat/bop/account/transactions', [UatHCAccountController::class, 'accounttransactions']);
Route::post('/uat/account-status-log', [UatHCAccountController::class, 'createAccountStatusLog']);
Route::post('/uat/bop/account/expiry-dormancy', [UatHCAccountController::class, 'createExpiryDormancyLog']);

Route::middleware('account')->post('/bop/updatedphonenos', [HCAccountController::class, 'getUpdatedphonenos']);

Route::get('/bop/pwddatastore/{id?}', [HCAccountController::class, 'pwddatastore']);
Route::get('/bop/pwddatainquiry/{id?}', [HCAccountController::class, 'pwddatainquiry']);

Route::get('/PMTscore', [BISPController::class, 'PMTscore']);
Route::get('/bisp-pmt/test', [BISPController::class, 'testPmt']);
Route::get('/apiforallconcessions', [BISPController::class, 'apiforallconcessions']);
Route::get('/apiforzakat/{f?}/{l?}', [BISPController::class, 'apiforzakat']);
Route::get('/apiforpspa/{f?}/{l?}', [BISPController::class, 'apiforpspa']);
Route::get('/refreshPage', [BISPController::class, 'refreshPage']);
Route::get('/concession/BISP/storeConcessionInBISP/{start_index?}/{end_index?}', [BISPController::class, 'storeConcessionInBISP']);
// /{start_index?}/{end_index?}
Route::get('/allconcession', [ConcessionController::class, 'allconcession']);


Route::get('/pwd_inauguration_board_district', [AssessmentreportboardController::class, 'pwd_inauguration_reg_up_board_district']);
Route::get('/pwd_himmatcard_stats_board_district', [AssessmentreportboardController::class, 'pwd_himmatcard_stats_board_district']);
Route::get('/pwd_himmatcard_verification_stats_board_district', [AssessmentreportboardController::class, 'pwd_himmatcard_verification_stats_board_district']);
Route::get('/pwd_himmatcard_verification_stats_board_district_date', [AssessmentreportboardController::class, 'pwd_himmatcard_verification_stats_board_district_date']);
Route::get('/pwd_himmatcard_verification_stats_board_district_daywise', [AssessmentreportboardController::class, 'pwd_himmatcard_verification_stats_board_district_daywise']);
Route::get('/pwd_hc', [AssessmentreportboardController::class, 'pwd_hc']);
Route::get('/pmt_certified_stats', [AssessmentreportboardController::class, 'pmt_certified_stats']);
Route::get('/verifierstats/{id}', [AssessmentreportboardController::class, 'verifierstats']);
//  FOR CMS
Route::get('/userDetails/{cnic}', [APIController::class, 'userDetails']);
Route::post('/pwduserDetails/{cnic}', [APIController::class, 'pwduserDetails']);
Route::get('/provision', [APIController::class, 'pwdProvision']);
Route::get('/division/{id?}', [APIController::class, 'pwdDivisions']);
Route::get('/districts/{id?}', [APIController::class, 'pwdgetDistricts']);
Route::get('/mboards/{id?}', [APIController::class, 'pwdgetmboard']);
Route::get('/status/{cnic}', [APIController::class, 'status']);
Route::get('/districts', [APIController::class, 'pwdDistricts']);
Route::get('/pwdviewdetails/{cnic}', [APIController::class, 'pwdviewdetails']);
Route::post('/updatepwdviewdetails/{cnic?}', [APIController::class, 'updatepwdviewdetails']);
Route::get('/tehsils/{id?}', [APIController::class, 'pwdTehsils']);
Route::get('/count-verification-status/{cnic}', [APIController::class, 'countVerificationStatus']);
Route::get('/himmatcard_tracking/{cnic}', [APIController::class, 'himmatcardtracking']);
Route::get('/app/himmatcard_tracking/{cnic}', [APIController::class, 'himmatcardtrackingApp']);
Route::get('/app/himmatcard_transactions/{id}', [APIController::class, 'transactionHistory']);
// END FOR CMS


Route::get('/enable/getpwddataforenable/{id}', [PwdApiController::class, 'getpwddataforenable']);
Route::get('/bispapi', [APIController::class, 'testapi']);
// concession Route:
Route::get('/concessions/concessiondata/{uid?}', [ConcessionController::class, 'concessiondata']);

// route for benazir pmt code
Route::get('/enable/pmtcode/{cnic}', [PwdApiController::class, 'pmtcode']);
// end
Route::get('/enable/getuserdataforenablecheck/{id}', [PwdApiController::class, 'getuserdataforenablecheck']);
Route::get('/enable/getproductshipment/{cn}', [PwdApiController::class, 'productshipment']);

Route::get('/enable/getpcrdpcheck/PCRDP/{regdt}/{regd}/{regb}-PB-{regn}', [PwdApiController::class, 'pcrdpcheck']);

Route::get('/enable/getregdt', [PwdApiController::class, 'regdt']);

Route::get('/enable/getregd/{regdt}', [PwdApiController::class, 'regd']);

Route::get('/enable/getregb/{regd}', [PwdApiController::class, 'regb']);

Route::get('/enable/getddscontact', [DdenableController::class, 'ddcontacts']);

Route::get('/enable/getswocontact', [DdenableController::class, 'swocontacts']);

Route::get('/hc/registrations-by-district/verificationDataByDistrict', [HimmatCardCM:: class, 'verificationDataByDistrict']);



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/msg/test', [APIController::class, 'index']);
Route::middleware('authapi')->get('/{pcrdp}', [APIController::class, 'pcrdp']);
Route::middleware('authapi')->get('/psp/{pspa}', [APIController::class, 'pspa']);
Route::middleware('authapi')->get('/ps/pspada', [APIController::class, 'pspada']);
Route::get('/ps/pspada/{f}/{t}', [APIController::class, 'pspadata']);
Route::get('/cnics/role/{f}/{t}', [APIController::class, 'cnicrole']);
Route::middleware('authapi')->get('/nadra/{id}', [APIController::class, 'nadra']);

// For BISP third-party
Route::get('/SWBMconcession/{cnic}', [ConcessionController::class, 'SWBMconcession']);

Route::middleware('formdrtcAuth')->post('/pwdapp/drtcapplication', [
    ApidrtcController::class,
    'apiformdrtc'
]);
Route::middleware('authapi')->get('/cnic/role', [APIController::class, 'role']);
Route::middleware('formdrtcAuth')->get('/app/tehsil/{id?}', [ApidrtcController::class, 'tehsil']);
Route::middleware('formdrtcAuth')->get('/app/formdrtc/{id?}', [ApidrtcController::class, 'apiformdrtcshow']);
Route::middleware('formdrtcAuth')->get('/app/tehsilid/{id?}', [ApidrtcController::class, 'tehsilid']);

Route::get('/getenabledata/{id}', [PwdApiController::class, 'getenabledata']);
Route::get('/getuserdata/{id}', [PwdApiController::class, 'getuserdata']);

Route::get('/getpwdpinfosdata/{id}', [PwdApiController::class, 'getpwdpinfosdata']);

Route::get('/enable/typeofddata', [PwdApiController::class, 'typeofddata']);

Route::get('/enable/enabledistrict', [PwdApiController::class, 'enabledistrict']);

Route::get('/getuploadcerti/PCRDP/{regdt}/{regd}/{regb}-PB-{regn}', [PwdApiController::class, 'uploadcerti']);

Route::get('/getpwdpinfoid/PCRDP/{regdt}/{regd}/{regb}-PB-{regn}', [PwdApiController::class, 'getpwdpinfid']);


// Components Get
Route::namespace('App\Http\Controllers')->group(function () {

    Route::middleware('pwdregapi')->group(function () {
        Route::post('/pwdapp/pwdpinfos/{id?}', 'PwdApiController@update');

        Route::get('/pwdapp/pwdpinfouser/{id?}', 'PwdApiController@pwdpinfouser');

        Route::get('/pwdapp/get-adates-by-aboard/{id?}', 'PwdApiController@getadate');

        Route::get('/pwdapp/get-ddates-by-aboard', 'PwdApiController@getddate');

        Route::get('/pwdapp/qualification', 'PwdApiController@qualification');

        Route::post('/pwdapp/appointstore', 'PwdApiController@appointstore');

         Route::post('/dastak/appointstore', 'PwdApiController@appointStoreTest');

        Route::get('/pwdapp/docformbypwd/{id?}', 'PwdApiController@getdocformpwd');
        // not using
        Route::post('/pwdapp/docformstore', 'PwdApiController@docformstore');
        // docform update
        Route::post('/pwdapp/docformupdate/{id?}', 'PwdApiController@docformupdate');

        Route::get('/pwdapp/getpwdbydistrict/{id?}', 'PwdApiController@getpwdbydistrict');

        Route::get('/pwdapp/getdocformtypes', 'PwdApiController@getdocformtypes');
        Route::get('/pwdapp/getdoccasues', 'PwdApiController@getdoccasues');
        Route::get('/pwdapp/getdocnatures', 'PwdApiController@getdocnatures');

        Route::get('/pwdapp/getdocformcauses/{id?}', 'PwdApiController@getdocformcauses');

        Route::get('/pwdapp/getdocformnatures/{id?}', 'PwdApiController@getdocformnatures');
        // Reassessment routes
        Route::post('/requestass', 'API\ReassessmentController@requestass');
        Route::get('/CheckUserAssessmentReq/{id?}', 'API\ReassessmentController@CheckUserAssessmentReq');
        Route::post('/reassessment/appointstore', 'API\ReassessmentController@appointupdate');
        Route::get('/reassessment/get-ddates-by-aboard', 'API\ReassessmentController@reassessappointDate');

        Route::get('/docprofileindex/index/{bid?}', [DocregController::class, 'index'])->name('docprofiledetail');
        Route::post('/docprofile/update/{uid?}', [DocregController::class, 'update'])->name('updatedocprofile');
        Route::get('/docprofile/searchProfile/{bid?}/{key?}', [DocregController::class, 'searchProfile'])->name('search');

        //Appointment Controlller Routes
        Route::get('appointment/aindex/{board?}/{role?}/{offset?}', [AppointmentController::class, 'aindex'])->name('appointment.aindex');
        Route::get('appointment/searchAppointment/{board?}/{key?}', [AppointmentController::class, 'searchAppointment']);
        Route::post('appointment/update/{pwdpinfo_id?}', [AppointmentController::class, 'update']);

        //Medical Controller
        Route::get('medicalreport/create/{uid?}/{bid?}/{id?}', [MedicalboardController::class, 'create']);
        Route::post('medicalreport/storereport/', [MedicalboardController::class, 'store']);
        Route::get('medicalreport/searchAssessmentReports/{bid?}/{key?}', [MedicalboardController::class, 'searchAssessmentReports']);
        Route::get('medicalreport/mbindex/{bid?}/{offset?}', [MedicalboardController::class, 'mbindex']);
        Route::get('medicalreport/pacsolvedcases/{bid?}/{offset?}', [MedicalboardController::class, 'pacsolvedcases'])->name('medicalreport.pacsolvedcases');
        //Assessment Report Controller
        Route::get('assessmentreport/create/{docform?}/{uid?}/{bid?}', [AssessmentreportboardController::class, 'create']);
        Route::post('assessmentreport/store', [AssessmentreportboardController::class, 'store']);
        //Reassessment Controller
        Route::get('reassa/indexcopy/{bid?}/{offset?}', [ReassessmentController::class, 'indexcopy']);
        Route::get('reassa/searchAppointment/{bid?}/{key?}', [ReassessmentController::class, 'searchAppointment']);

        //PAC Controller
        Route::get('solvedbypac/pacsolcs/{bid?}/{offset?}', [PACController::class, 'pacsolcs'])->name('pacsolcs');
        //Service Provider APIs BM
        Route::get('/serviceprovider/baitulmaalfiller/{uid?}/{bid?}', [ServiceProviderUsersController::class, 'baitulmaalfiller']);
        Route::get('/serviceprovider/serviceproviderdashboard/{uid?}', [ServiceProviderUsersController::class, 'serviceproviderdashboard']);
        Route::get('/serviceprovider/getCategories', [ServiceProviderUsersController::class, 'getCategories']);
        Route::post('/serviceprovider/regstore/{uid?}', [ServiceProviderUsersController::class, 'serviceprovider_regstore']);
        Route::get('/serviceprovider/otplistbm/{uid?}/{districtId?}/{offset?}', [ServiceProviderUsersController::class, 'baitulmaalotplist']);
        Route::get('/serviceprovider/searchotplistbm/{uid?}/{districtId?}/{key?}', [ServiceProviderUsersController::class, 'searchBaitulmaalotpList']);
        Route::post('/serviceprovider/bmuserstore/{uid?}/{source?}', [ServiceProviderUsersController::class, 'bmuserstore']);
        Route::post('/serviceprovider/bm-store-complain/{uid?}', [ServiceProviderUsersController::class, 'bmstorecomplaint']);
        Route::get('/serviceprovider/bm-complain-stats/{uid?}/{did?}', [ServiceProviderUsersController::class, 'bmcomplaintstats'])->name('serviceprovider.bmcomplaintstats');
        Route::get('/serviceprovider/bm-complain', [ServiceProviderUsersController::class, 'bmcomplaint'])->name('serviceprovider.bmcomplaint');
        Route::get('/serviceprovider/searchBMUser/{uid?}/{bid?}/{key?}', [ServiceProviderUsersController::class, 'searchBMUser']);
        Route::get('/serviceprovider/service-termination/checkCategoryFundsStatus/{tid?}', [ServiceProviderUsersController::class, 'checkCategoryFundsStatus']);
        Route::get('/serviceprovider/oldbmregistered/{uid?}/{bid?}/{did?}/{offset?}', [ServiceProviderUsersController::class, 'oldbmregistered'])->name('serviceprovider.api.oldbmregistered');
        Route::get('/serviceprovider/searchOldbmregistered/{uid?}/{bid?}/{did?}/{key?}', [ServiceProviderUsersController::class, 'searchOldbmregistered'])->name('serviceprovider.api.searchOldbmregistered');
        Route::get('/serviceprovider/oldregbmuser/{uid?}/{bid?}/{did?}/{offset?}', [ServiceProviderUsersController::class, 'oldregbmuser']);
        Route::get('/serviceprovider/searchOldregbmuser/{uid?}/{bid?}/{did?}/{key?}', [ServiceProviderUsersController::class, 'searchOldregbmuser']);

        //Service provider API DPMIS
        Route::get('/serviceprovider/pwdfiller/{uid?}', [ServiceProviderUsersController::class, 'pwdfiller']);
        Route::post('/serviceprovider/storepwdpinfos/{id?}', [ServiceProviderUsersController::class, 'storepwdpinfos']);
        Route::post('/serviceprovider/storepwduser/{uid?}', [ServiceProviderUsersController::class, 'storepwduser']);
        Route::get('/serviceprovider/pwdpinfoslist/{uid?}', [ServiceProviderUsersController::class, 'pwdpinfoslist']);

        //Service provider API DRTC
        Route::get('/serviceprovider/drtcrequestfiller', [ServiceProviderUsersController::class, 'drtcrequestfiller'])->name('serviceprovider.drtcrequestfiller');
        Route::get('/serviceprovider/createdrtcrequest', [ServiceProviderUsersController::class, 'createdrtcrequest'])->name('serviceprovider.createdrtcrequest');
        Route::post('/serviceprovider/DrtcServices', [ServiceProviderUsersController::class, 'drtcshow'])->name('serviceprovider.drtc.certificate');
        Route::get('/vehicles/getVehicles', [PwdApiController::class, 'getVehicles']);
        //DD Dashboard
        Route::get('/director/stats/DailyStatsUser/{role}', [DdController::class, 'DailyStats'])->name('DailyStatsUser');
        Route::get('director/approvedRequests/{district}',[PwdpinfoController::class, 'approved'])->name('appovedRequests');
        Route::get('director/basicChanges/{district}',[PwdpinfoController::class, 'changingRequests'])->name('basicChanges');
        Route::get('director/changing/{id}',[PwdpinfoController::class, 'changing'])->name('changing');
        Route::get('director/changings/{id}/{role}',[PwdpinfoController::class, 'changings']);
        Route::get('director/approved/{id}/{flag}',[PwdpinfoController::class, 'approval']);

        Route::get('/director/updatedInfoPwd/{district}/{role}', [PwdpinfoController::class, 'updatedInfoPwd'])->name('director.updatedInfoPwd');
        Route::get('/prothesisbytypeofd/{id}', [VerifierController::class, 'prothesisbytypeofd']);
        Route::post('/guardian-registration/fillGuardian', [VerifierController::class, 'fillGuardian']);
        Route::post('/himmat-verifications/registerVerifier', [VerifierController::class, 'registerVerifier']);
        Route::get('/dd/assignedApplicants/{district?}/{uid}', [VerifierController::class, 'assignedApplicants']);
        Route::post('/hc/saveHCDraft', [VerifierController::class, 'saveHCDraft']);
        Route::get('/hc/verified-applicants/verifiedApplicantsByDD/{uid}', [VerifierController::class, 'verifiedApplicantsByDD']);
        Route::get('/hc/approved-applicants/approvedApplicantsByDD/{uid}', [VerifierController::class, 'approvedApplicantsByDD']);
        Route::get('/hc/duplicate-numbers/getDuplicatePhoneNumbers/{id?}', [VerifierController::class, 'getDuplicatePhoneNumbers']);
        Route::get('/hc/dataFormatIssues/{vid?}/{tid?}', [VerifierController::class, 'dataFormatIssues']);
        Route::get('/hc/dataFormatIssuesTotal/{vid?}', [VerifierController::class, 'dataFormatIssuesTotal']);
        Route::get('/hc/issuesAfterAccountOpening/{vid?}/{tid?}', [VerifierController::class, 'issuesAfterAccountOpening']);
        Route::get('/hc/dataFormatIssuesResolved/{vid?}', [VerifierController::class, 'dataFormatIssuesResolved']);
        Route::post('/hc/update/updateTehsil', [VerifierController::class, 'updateTehsil']);
        Route::post('/hc/update/updateDistrict', [VerifierController::class, 'updateDistrict']);
        Route::post('/himmat-verifications/registerVerifierFinal', [VerifierController::class, 'registerVerifierFinal']);
        Route::post('/himmat-verifications/registerVerifierTest', [VerifierController::class, 'registerVerifierTest']);
        Route::post('/himmat-verifications/editVerifier', [VerifierController::class, 'editVerifier']);
        Route::get('/hc/verificationInfo/{id}', [VerifierController::class, 'verificationInfo']);
        Route::post('/hc/handle-deceased', [VerifierController::class, 'handleDeceasedCase']);
        Route::get('/hc/guardian-missing/guardiansMissingData/{id}', [VerifierController::class, 'guardiansMissingData']);
        Route::get('/hc/beneficiary-missing/beneficiariesMissingData/{id}', [VerifierController::class, 'beneficiariesMissingData']);
        Route::post('/guardian-store/storeGuardian/{id}', [VerifierController::class, 'storeGuardian']);
        Route::post('/fingerprint-store/storeFingerprint', [VerifierController::class, 'storeFingerprint']);
        Route::post('/switch-beneficiary/switchBeneficiary', [VerifierController::class, 'switchBeneficiary']);

        Route::get('/hc/getIssuePWDs/{vid?}', [VerifierController::class, 'getAccountIssuePWDs']);
        Route::post('/hc/updateBeneficiaryInfo/{vid?}', [VerifierController::class, 'updateBeneficiaryInfo']);

        Route::get('/hc/guardianDeceasedCases/{id?}', [VerifierController::class, 'guardianDeceasedCases']);

        //Camp Officer API Routes

        Route::get('hc/verifier-stats/VerifierStats/{vid}/{start?}/{end?}', [VerifierController::class, 'VerifierStats']);
        Route::get('/campofficer/himmatcard/bvs/hc_accounts/{tehsil?}', [CampofficerController::class, 'campofficer_hc_bvs_accounts'])->name('campofficer.campofficer_hc_bvs_accounts');
        Route::get('/campofficer/himmatcard/bvs/hc_accounts/success/{id?}', [CampofficerController::class, 'campofficer_hc_bvs_accounts_submitted'])->name('campofficer.campofficer_hc_bvs_accounts_submitted');
        Route::get('/campofficer/himmatcard/bvs/hc_accounts/issues/{id?}', [CampofficerController::class, 'campofficer_hc_bvs_accounts_issues'])->name('campofficer.campofficer_hc_bvs_accounts_issues');
        Route::get('/campofficer/himmatcard/bvs/hc_accounts/died/{id?}', [CampofficerController::class, 'campofficer_hc_bvs_accounts_died'])->name('campofficer.campofficer_hc_bvs_accounts_died');
        Route::post('/campofficer/himmatcard/bvs/hc_accounts/updatebvsfordied' , [CampofficerController::class, 'updateBVSForDied'])->name('verifier.updateBVSForDied');
        Route::post('/verifier/dashboard/hc_accounts/save-account-details/{id?}/{tehsil_id?}' , [CampofficerController::class, 'saveAccountDetails'])->name('verifier.saveAccountDetails');
        Route::post('/verifier/dashboard/hc_accounts/save-account-edit/{id?}/{tehsil_id?}' , [CampofficerController::class, 'saveAccountInfo'])->name('verifier.saveAccountInfo');

        Route::get('/hc/getHCIssues', [CampofficerController::class, 'getHCIssues']);
        Route::get('/hc/getBlockReasons', [VerifierController::class, 'getBlockReasons']);
        //WCCM Routes
        Route::post('/wccm/verification', [WCCMController::class, 'show']);

        // Captcha
        Route::get('/app/generateCaptcha', [CaptchaController::class, 'generateCaptcha']);
        Route::post('/app/captchaValidate', [CaptchaController::class, 'validateCaptcha']);

        Route::get('/executive/labour/list/{district?}', [LabourController::class, 'labour']);

        //Feedback for HC

        Route::get('/hc/qna', [VerifierController::class, 'getQuestions']);
        Route::get('/hc/surveylist/{vid?}', [VerifierController::class, 'getFeedbackPWD']);
        Route::get('/hc/eligibilitysurvey/{vid?}', [VerifierController::class, 'checkFeedbackEligibility']);
        Route::post('/hc/survey/store', [VerifierController::class, 'storeSurvey']);
        Route::get('/hc/feedback/results', [VerifierController::class, 'feedbackResults']);
        Route::get('/accessibility/categories', [VerifierController::class, 'categoriesForAccessibility']);
        Route::post('/accessibility/store', [VerifierController::class, 'storeBuildingAssessment']);
        Route::get('/accessibility/reports/{id?}', [VerifierController::class, 'getBuildingAssessmentReports']);
    });
    Route::get('/himmatcard-cm', [HimmatCardCM::class, 'HimmatCardStats']);
    Route::get('/hc/HCStats', [HimmatCardCM::class, 'HCStats']);
    Route::middleware('HimmatStatsCM') -> group(function (){
        Route::get('/hc/HimmatCardStats', [allquery::class, 'CardStats']);
        Route::get('/hc/HimmatCardBatch', [HimmatCardCM::class, 'getFyData1']);
        Route::get('/month-data/{month}', [HimmatCardCM::class, 'getMonthData']);

        Route::get('/hc/HimmatCarddetails', [HimmatCardCM::class, 'carddetails']);
    });
    Route::middleware('Dastak')->group(function () {

        Route::get('/dastak/app/province', [DastakController::class, 'province']);
        Route::get('/dastak/app/getdivisions/{province_id}', [DastakController::class, 'getdivisions']);
        Route::get('/dastak/app/getdistricts/{division_id}', [DastakController::class, 'getdistricts']);

        Route::get('/dastak/app/getboards/{bdistrict_id}', [DastakController::class, 'getboards']);

        Route::get('/dastak/app/getGenders', [DastakController::class, 'getGenders']);
        Route::get('/dastak/app/getAgeGroups', [DastakController::class, 'getAgeGroups']);
        Route::get('/dastak/app/getMaritalStatus', [DastakController::class, 'getMaritalStatus']);
        Route::get('/dastak/app/typeofd', [DastakController::class, 'typeofd']);
        Route::get('/dastak/app/causeofd', [DastakController::class, 'causeofd']);
        Route::get('/dastak/app/getRegDep', [DastakController::class, 'getRegDep']);
        Route::get('/dastak/app/getReligions', [DastakController::class, 'getReligions']);
        Route::get('/dastak/app/getNationalities', [DastakController::class, 'getNationalities']);
        Route::get('/dastak/app/getVehicles', [DastakController::class, 'getVehicles']);

        Route::get('/dastak/app/tehsil/{id}', [DastakController::class, 'tehsil']);
        Route::get('/dastak/app/getQualifications', [DastakController::class, 'getQualifications']);
        Route::get('/dastak/app/getQualificationLevels', [DastakController::class, 'getQualificationLevels']);
        Route::get('/dastak/app/Degreename', [DastakController::class, 'Degreename']);

        Route::get('/dastak/app/uninames', [DastakController::class, 'uninames']);
        Route::get('/dastak/app/majorsub', [DastakController::class, 'majorsub']);
        Route::get('/dastak/app/grades', [DastakController::class, 'grades']);
        Route::get('/dastak/app/getdistrictsbyprovince/{province_id}', [DastakController::class, 'getdistrictsbyprovince']);
        Route::post('/dastak/app/getddate', [DastakController::class, 'getddate']);

        Route::post('/dastak/app/storepwdpinfos', [DastakController::class, 'storepwdpinfos']);
        Route::post('/dastak/app/appointstore', [DastakController::class, 'appointstore']);

        Route::get('/dastak/dpmis/data-for-api',[DastakController::class, 'dataForAPI']);




    });
});



// React native app pwds code
Route::namespace('App\Http\Controllers\API')->group(function () {
    Route::get('/app/getdistrictsbyprovince/{id?}', 'RegisterController@getdistrictsbyprovince');
    Route::get('/app/typeofd', 'ComponentController@typeofd');

    Route::get('/app/causeofd/{id?}', 'ComponentController@causeofd');

    // Forget Password

    Route::get('/app/dabtab', 'ComponentController@dabtab');

    Route::get('/app/disteh/{name?}', 'ComponentController@disteh');

    Route::get('/app/disboard/{name?}', 'ComponentController@disboard')->where(['name' => "[\w\\/]+"]);

    Route::post('/app/forgetpassword', 'ComponentController@forgetpassword');

    Route::get('/app/mequipments', 'ComponentController@mequipments');

    Route::get('/app/mtreatments', 'ComponentController@mtreatments');

    Route::get('/app/prothisis', 'ComponentController@prothisis');


    // auth

    Route::post('/app/login', 'LoginController@login');

    Route::post('/app/register', 'RegisterController@register');

    // Get All

    Route::get('/app/province', 'RegisterController@province');

    Route::get('/app/tehsils', 'RegisterController@tehsil');

    Route::get('/app/division', 'RegisterController@division');

    Route::get('/app/district', 'RegisterController@district');

    Route::get('/app/board', 'RegisterController@board');

    // End Get All

    // Dependent dropdown


    Route::get('/app/getdivisions/{id?}', 'RegisterController@getdivisions');
    Route::get('/app/getdistricts/{id?}', 'RegisterController@getdistricts');
    Route::get('/app/getboards/{id?}', 'RegisterController@getboards');


    // End Dependent dropdown

    /// Route PwdRegistration api

    Route::middleware('pwdregapi')->post('/pwdapp/pwdreg', [PwdApiController::class, 'apipwdreg']);
    // end

    // Route PwdRegistration api show data

    Route::middleware('pwdregapi')->get('/pwdapp/pwdregshow/{id?}', [PwdApiController::class, 'apipwdregshow']);
    // end
    // Route PwdRegistration api dropdown show data
    Route::middleware('pwdregapi')->get('/pwdapp/degreename', [PwdApiController::class, 'Degreename']);
    Route::middleware('pwdregapi')->get('/pwdapp/uninames', [PwdApiController::class, 'uninames']);
    Route::middleware('pwdregapi')->get('/pwdapp/majorsub', [PwdApiController::class, 'majorsub']);
    Route::middleware('pwdregapi')->get('/pwdapp/grades', [PwdApiController::class, 'grades']);
    Route::middleware('pwdregapi')->get('/pwdapp/Districtofd', [PwdApiController::class, 'Districtofd']);
    Route::middleware('pwdregapi')->get('/pwdapp/causeofd', [PwdApiController::class, 'causeofd']);
    Route::middleware('pwdregapi')->get('/pwdapp/msotypesofd', [PwdApiController::class, 'msotypesofd']);
    Route::middleware('pwdregapi')->get('/pwdapp/apiassessment/{id}', [PwdApiController::class, 'apiassessment']);
    Route::middleware('pwdregapi')->post('/pwdapp/changing/{id}', [PwdApiController::class, 'updatecopy']);
    Route::middleware('pwdregapi')->post('/pwdapp/changing', [PwdApiController::class, 'updatecopych']);
    // Route::middleware('pwdregapi')->get('/pwdapp/pwdedu', [PwdAPIController::class, 'pwdedu']);
    // Route::middleware('pwdregapi')->get('/pwdapp/pwdjob1', [PwdAPIController::class, 'pwdjob1']);
    // Route PwdRegistration api dropdown show data end

    Route::middleware('pwdregapi')->get('/pwdapp/doctypes', [PwdApiController::class, 'doctypes']);
    Route::middleware('pwdregapi')->get('/pwdapp/docnatures/{id}', [PwdApiController::class, 'docnatures']);

    Route::middleware('pwdregapi')->post('/pwdapp/updateEdu', [PwdApiController::class, 'updateEdu']);

    Route::middleware('pwdregapi')->post('/pwdapp/updateJob', [PwdApiController::class, 'updateJob']);

    Route::middleware('pwdregapi')->post('/pwdapp/updateMed', [PwdApiController::class, 'updateMed']);

    // basic Information
    Route::middleware('pwdregapi')->post('/pwdapp/updateBasicInfo', [PwdApiController::class, 'updateBasicInfo']);
    Route::middleware('pwdregapi')->post('/pwdapp/generateGuardianOTP', [PwdApiController::class, 'generateOTPForGuardian']);
    Route::middleware('pwdregapi')->post('/pwdapp/verifyOtp', [PwdApiController::class, 'verifyOtp']);
    Route::middleware('pwdregapi')->post('/pwdapp/resentOtp', [PwdApiController::class, 'resentOtp']);
    Route::middleware('pwdregapi')->post('/pwdapp/GetOtp', [PwdApiController::class, 'GetOtp']);
    Route::middleware('pwdregapi')->post('/pwdapp/verifyRegisterOtp', [PwdApiController::class, 'verifyRegisterOtp']);
});




// nasheman
Route::namespace('App\Http\Controllers\API')->group(function () {
    Route::middleware('pwdregapi')->group(function () {



        Route::get('/nasheman/whoapplied/{id?}', 'NashemanController@whoapplied');
        Route::get('/nasheman/residence/{id?}', 'NashemanController@residence');
        Route::post('/nasheman/store', 'NashemanController@store');
        Route::get('/nasheman/list/{id?}', 'NashemanController@list');
        Route::post('/nasheman/update/{id?}', 'NashemanController@update');
        Route::get('/nasheman/edit/{id?}', 'NashemanController@edit');
        Route::get('/nasheman/allcourses', 'NashemanController@allcourses');
        Route::get('/nasheman/getdistrictbycenter/{id?}', 'NashemanController@getdistrictbycenter');
        Route::get('/nasheman/getbdistrictcenter/{id?}', 'NashemanController@getbdistrictcenter');
        Route::get('/nasheman/getallcenter', 'NashemanController@getNashemanCenter');
        Route::get('/nasheman/getcoursebycenter/{qualification?}/{center?}', 'NashemanController@getcoursebycenter');
        Route::get('/nasheman/getcoursedurationbycourse/{course_id?}', 'NashemanController@getcoursedurationbycourse');
        Route::get('/nasheman/certificate/{id?}', 'NashemanController@getCertificatebyUSerId');

        // thq routes
        Route::get('/thq/msogetpcrdp/{id?}/{board?}', 'THQController@msogetpcrdp');
        Route::post('/thq/storemso', 'THQController@storemso');
        Route::get('/thq/archivethqs/{id?}/{offset?}', 'THQController@archivethqs');
        Route::get('/thq/searchThqEntry/{id?}/{key?}', 'THQController@searchThqEntry')->where('key', '[\/\w\-]+');
        Route::post('/thq/thqentrysavemso', 'THQController@thqentrysavemso');
        Route::post('/thq/update/{userID?}/{id?}', 'THQController@update');
        Route::get('/thq/updateArchiveThqs/{id?}/{offset?}', 'THQController@updateArchiveThqs');
    });
});
// end nasheman

// update info
Route::middleware('pwdregapi')->get('/pwdapp/UpdateinfoTracking/{id?}', [ComponentController::class, 'UpdateinfoTracking']);
// WEB CONCESSION API
Route::get('/web/matchPwdUser/{name?}', [ConcessionController::class, 'match'])->where(['name' => '.*']);
Route::post('/web/conncession/store', [ConcessionController::class, 'store']);
Route::get('/concession/BISP/store/{start_index?}/{end_index?}', [BISPController::class, 'BISPstore']);
//himmar card verification
Route::get('/zakat/{cnic}', [BISPController::class,'zakatcheck']);
Route::get('/bisp/{cnic}', [BISPController::class,'bispcheck']);
Route::get('/drtc/{cnic}', [BISPController::class,'drtccheck']);
Route::get('/pspacheck/{cnic}', [BISPController::class, 'pspacheck']);
// BM old data save in concession
Route::get('/concession/bmpaidlived', [ConcessionController::class, 'bmpaidlived']);
// enabled
Route::middleware('pwdregapi')->get('/pwdapp/enablepwdregshow/{id?}', [PwdApiController::class, 'enableapipwdregshow']);


Route::get('/pwdData/{pwdpinfos_id}', function ($pwdpinfos_id) {
    $controller = new PdfController();
    $data = $controller->getData($pwdpinfos_id);

    if (empty($data['data'])) {
        return response()->json(['message' => 'No data found'], 404);
    }
    $pdf = PDF::loadView('PwdData', $data);
    return $pdf->stream('PWDs_Info.pdf');
});

// Route::get('/status_cnic/{cnic}', [APIController::class, 'status_cnic']);

Route::post('/status-cnic', [APIController::class, 'status_cnic']);


// challan api for the payment


Route::post('/payment-login', [AMMController::class, 'paymentLogin'])->name('payment.login');
Route::post('/payment/intimation', [AMMController::class, 'paymentIntimation'])
    ->middleware('auth:sanctum')
    ->name('payment.intimation');

// nadra api


    Route::prefix('v1')->group(function () {
    
    // ===== PUBLIC ROUTES (No Token Required) =====
    Route::post('/generate-token', [APIController::class, 'generateToken']);
    
    // ===== PROTECTED ROUTES (Token Required) =====
    // All routes in this group need valid Bearer token
    Route::middleware([])->group(function () {
        
        // MAIN ENDPOINT: Get citizen data
        Route::post('/get-citizen-data', [APIController::class, 'getCitizenData']);
        
        // OPTIONAL: Token management
        Route::post('/refresh-token', [APIController::class, 'refreshToken']);
        Route::post('/revoke-token', [APIController::class, 'revokeToken']);
    });
});

Route::prefix('mkb')->group(function () {
    // ONE API TO RULE THEM ALL - Sync single or bulk
    Route::post('/sync', [APIController::class, 'sync']);
    
    // Status and logs
    Route::get('/sync-status', [APIController::class, 'getSyncStatus']);
    Route::get('/sync-logs', [APIController::class, 'getSyncLogs']);
});
// Test route to check API is working
Route::get('/test', function() {
    return response()->json([
        'success' => true,
        'message' => 'API is working',
        'timestamp' => now()->toDateTimeString(),
        'laravel_version' => app()->version()
    ]);
});
