<?php

use App\Http\Controllers\AdministratorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\SEDVerifierController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\PwdpinfoController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalboardController;
use App\Http\Controllers\DocregController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserControlller;
if (!class_exists('App\Http\Controllers\UserregController', false) && file_exists(app_path('Http/Controllers/Auth/UserregController.php'))) {
    require_once app_path('Http/Controllers/Auth/UserregController.php');
}
if (!class_exists('App\Http\Controllers\Auth\UserregController', false)) {
    class_alias('App\Http\Controllers\UserregController', 'App\Http\Controllers\Auth\UserregController');
}
use App\Http\Controllers\Auth\UserregController;
use App\Http\Controllers\PWDSTATController;
use App\Http\Controllers\AssessmentreportboardController;
use App\Http\Controllers\ExceptionLogController;
use App\Http\Controllers\MaindashboardController;
use App\Http\Controllers\DpmisheatmapController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DcertificateController;
use App\Http\Controllers\VerificationcertificateController;
use App\Http\Controllers\Speddivision\Seddivisiondashboardcontroller;
use App\Http\Controllers\DrtcController;
use App\Http\Controllers\DdController;
use App\Http\Controllers\DdenableController;
use App\Http\Controllers\CMPController;
use App\Http\Controllers\PACController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\AssessmentRecheckController;
use App\Http\Controllers\DeonashemanController;
use App\Http\Controllers\Hash;
use App\Http\Controllers\PacUsersController;
use App\Http\Controllers\Recontroller;
use App\Http\Controllers\THQController;
use App\Http\Controllers\PcrdpdrtcController;
use App\Http\Controllers\EntityformController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\NashemanController;
use App\Http\Controllers\DirectorHimmatController;
// use App\Http\Controllers\PwdeduController;
// use App\Http\Controllers\CountryStateCityController;
use App\Http\Controllers\BaitulmaalddController;
use App\Http\Controllers\PSPAController;
use App\Http\Controllers\NadraController;
use App\Http\Controllers\ReassessmentController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\FocalPersonController;
use App\Http\Controllers\ThreePercentController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\HC\FundController;
use App\Http\Controllers\ServiceProviderUsersController;
use App\Http\Controllers\BispController;
use App\Http\Controllers\CampofficerController;
use App\Http\Controllers\SPEDcampController;
use App\Http\Controllers\ADWCController;
use App\Http\Controllers\DataGridController;
use App\Http\Controllers\HimmatCardController;
use App\Http\Controllers\HC\VerifierController;
use App\Http\Controllers\HcBopController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\viewUserController;
use Illuminate\Support\Facades\DB;
use App\Models\Serviceprovider;
use Spatie\Analytics\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\clickDdController;
use App\Http\Controllers\HeatmapController;
use App\Http\Controllers\DivisionalHcController;
use App\Http\Controllers\AMMController;
use App\Http\Controllers\DpmisController;
use App\Http\Controllers\SedDashboardController;
use App\Http\Controllers\IframesController;
// use App\Http\Controllers\HC\TestController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\DistrictStatsController;
use App\Http\Controllers\AwarenessFormController;
use App\Http\Controllers\AntiBeggarsController;
use App\Http\Controllers\Auth\UserDeletionssController;
use App\Http\Controllers\Auth\Dbqueryviewercontroller;
use App\Http\Controllers\Auth\DbQueryViewerReadOnlyController;
use App\Http\Controllers\CCRSDDController;
use App\Http\Controllers\HcbopTopUpScheduleController;
use App\Http\Controllers\HcbopTopUpInquiryController;
use App\Http\Controllers\EnrollmentController;
use App\Services\HcBopEligibleApplicantService;


Route::middleware(['auth'])->group(function () {

    // Page
    Route::get('/admin/delete-users', [UserDeletionssController::class, 'index'])
        ->name('admin.delete-users.page');

    Route::middleware(['auth', 'role:DD'])->prefix('ccrs')->group(function () {
        Route::get('/dashboard', [CCRSDDController::class, 'index'])->name('ccrs.DD.dashboard');
        Route::post('/workers/{worker}/approve', [CCRSDDController::class, 'approve'])->name('ccrs.workers.approve');
        Route::post('/workers/approve/{id}', [CCRSDDController::class, 'updateForwardedAD'])->name('ccrs.workers.updateForwardedAD');
    });

    // DELETE procedures
    Route::post('/admin/delete-users/execute',      [UserDeletionssController::class, 'executeDeleteUsers'])->name('admin.delete-users.execute');
    Route::post('/admin/delete-users/hcboptrans',   [UserDeletionssController::class, 'executeDeleteHcboptrans'])->name('admin.delete-users.hcboptrans');
    Route::post('/admin/delete-users/hcbopinquiry', [UserDeletionssController::class, 'executeDeleteHcbopinquiry'])->name('admin.delete-users.hcbopinquiry');
    Route::post('/admin/delete/hcbop-responses',    [UserDeletionssController::class, 'executeDeleteHcbopResponses'])->name('admin.delete-users.hcbop-responses');
    Route::post('/admin/delete/hcbop-registrations', [UserDeletionssController::class, 'executeDeleteHcbopRegistrations'])->name('admin.delete-users.hcbop-registrations');
    Route::post('/admin/delete-users/himmatcards',    [UserDeletionssController::class, 'executeDeleteHimmatcards'])->name('admin.delete-users.himmatcards');
    Route::post('/admin/delete-users/hc-verifier',    [UserDeletionssController::class, 'executeDeleteHcVerifier'])->name('admin.delete-users.hc-verifier');
    Route::post('/admin/delete-users/guardians',       [UserDeletionssController::class, 'executeDeleteGuardians'])->name('admin.delete-users.guardians');
    Route::post('/admin/delete-users/hc-accounts',    [UserDeletionssController::class, 'executeDeleteHcAccounts'])->name('admin.delete-users.hc-accounts');
    Route::post('/admin/delete-users/sp-olddata',     [UserDeletionssController::class, 'executeDeleteSpOlddata'])->name('admin.delete-users.sp-olddata');


    // UPDATE procedures
    Route::post('/admin/update/topups',            [UserDeletionssController::class, 'executeUpdateTopups'])->name('admin.update.topups');
    Route::post('/admin/update/fund-transactions', [UserDeletionssController::class, 'executeUpdateFundTransactions'])->name('admin.update.fund-transactions');
    Route::post('/admin/update/hcbop-stats',       [UserDeletionssController::class, 'executeUpdateHcbopStats'])->name('admin.update.hcbop-stats');
    Route::post('/admin/update/hcbop-registrations', [UserDeletionssController::class, 'executeUpdateHcbopRegistrations'])->name('admin.update.hcbop-registrations');
    Route::post('/admin/update/hc-accounts', [UserDeletionssController::class, 'executeUpdateHcAccounts'])->name('admin.update.hc-accounts');
    Route::post('/admin/update/hc-verifier',   [UserDeletionssController::class, 'executeUpdateHcVerifier'])->name('admin.update.hc-verifier');
    Route::post('/admin/update/hcbop-responses-multi', [UserDeletionssController::class, 'executeUpdateHcbopResponsesMulti'])->name('admin.update.hcbop-responses-multi');
    Route::post('/admin/update/hcbop-registrations-case', [UserDeletionssController::class, 'executeUpdateHcbopRegistrationsCase'])->name('admin.update.hcbop-registrations-case');
    Route::post('/admin/update/assessmentreports',    [UserDeletionssController::class, 'executeUpdateAssessmentreports'])->name('admin.update.assessmentreports');
    Route::post('/admin/update/himmatcards',   [UserDeletionssController::class, 'executeUpdateHimmatcards'])->name('admin.update.himmatcards');
    Route::post('/admin/update/hcboptrans-responses',    [UserDeletionssController::class, 'executeUpdateHcboptransResponses'])->name('admin.update.hcboptrans-responses');
    Route::post('/admin/update/pwdpinfos',              [UserDeletionssController::class, 'executeUpdatePwdpinfos'])->name('admin.update.pwdpinfos');
    Route::post('/admin/update/assessmentreports-full', [UserDeletionssController::class, 'executeUpdateAssessmentreportsFull'])->name('admin.update.assessmentreports-full');
    Route::post('/admin/update/docforms',               [UserDeletionssController::class, 'executeUpdateDocforms'])->name('admin.update.docforms');
    Route::post('/admin/update/appointments',           [UserDeletionssController::class, 'executeUpdateAppointments'])->name('admin.update.appointments');
    Route::post('/admin/update/users',                  [UserDeletionssController::class, 'executeUpdateUsers'])->name('admin.update.users');
    Route::post('/admin/update/pwdconcessioncnic', [UserDeletionssController::class, 'executeUpdatePwdconcessioncnic'])->name('admin.update.pwdconcessioncnic');
    Route::post('/admin/update/hcbopinquiry-responses', [UserDeletionssController::class, 'executeUpdateHcbopinquiryResponses'])->name('admin.update.hcbopinquiry-responses');
    // INSERT procedures
    Route::post('/admin/insert/hc-accounts', [UserDeletionssController::class, 'executeInsertHcAccounts'])->name('admin.insert.hc-accounts');
    Route::post('/admin/insert/hcbop-registrations', [UserDeletionssController::class, 'executeInsertHcbopRegistrations'])->name('admin.insert.hcbop-registrations');
    Route::post('/admin/insert/himmatcards',  [UserDeletionssController::class, 'executeInsertHimmatcards'])->name('admin.insert.himmatcards');
    Route::post('/admin/insert/hc-verifier',   [UserDeletionssController::class, 'executeInsertHcVerifier'])->name('admin.insert.hc-verifier');
    Route::post('/admin/insert/guardians',     [UserDeletionssController::class, 'executeInsertGuardians'])->name('admin.insert.guardians');
    Route::post('/admin/insert/hcbop-tempblock', [UserDeletionssController::class, 'executeInsertHcbopTempblock'])->name('admin.insert.hcbop-tempblock');
    Route::post('/admin/insert/hcbop-topups',          [UserDeletionssController::class, 'executeInsertHcbopTopups'])->name('admin.insert.hcbop-topups');
    Route::post('/admin/insert/hcboptrans-responses',    [UserDeletionssController::class, 'executeInsertHcboptransResponses'])->name('admin.insert.hcboptrans-responses');
    Route::post('/admin/insert/hcbopinquiry-responses',  [UserDeletionssController::class, 'executeInsertHcbopinquiryResponses'])->name('admin.insert.hcbopinquiry-responses');
    Route::post('/admin/insert/hcbop-stats',             [UserDeletionssController::class, 'executeInsertHcbopStats'])            ->name('admin.insert.hcbop-stats');
    Route::post('/admin/insert/hc-guardian-topup',       [UserDeletionssController::class, 'executeInsertHcGuardianTopup'])        ->name('admin.insert.hc-guardian-topup');
    Route::post('/admin/insert/hcbop-registrations-old', [UserDeletionssController::class, 'executeInsertHcbopRegistrationsOld']) ->name('admin.insert.hcbop-registrations-old');
    Route::post('/admin/insert/pwdconcessioncnic', [UserDeletionssController::class, 'executeInsertPwdconcessioncnic'])->name('admin.insert.pwdconcessioncnic');
    Route::post('/admin/insert/pwdconcessions', [UserDeletionssController::class, 'executeInsertPwdconcessions'])->name('admin.insert.pwdconcessions');
    Route::post('/admin/insert/himmatcards-from-assessment', [UserDeletionssController::class, 'executeInsertHimmatcardsFromAssessment'])->name('admin.insert.himmatcards-from-assessment');
    Route::post('/admin/update/pcrdpnos', [UserDeletionssController::class, 'executeUpdatePcrdpnos'])->name('admin.update.pcrdpnos');
    Route::post('/admin/insert/fund-transactions', [UserDeletionssController::class, 'executeInsertFundTransactions'])->name('admin.insert.fund-transactions');
    Route::post('/admin/insert/docprofiles', [UserDeletionssController::class, 'executeInsertDocprofiles'])->name('admin.insert.docprofiles');
    Route::post('/admin/insert/regds',       [UserDeletionssController::class, 'executeInsertRegds'])->name('admin.insert.regds');
    Route::post('/admin/insert/regbs',       [UserDeletionssController::class, 'executeInsertRegbs'])->name('admin.insert.regbs');
});

Route::middleware(['auth', 'role:TopUp'])->group(function () {
    Route::get('/admin/hcbop-topup-schedule', [HcbopTopUpScheduleController::class, 'index'])
        ->name('hcbop.topup-schedule.index');
    Route::post('/admin/hcbop-topup-schedule/start', [HcbopTopUpScheduleController::class, 'start'])
        ->name('hcbop.topup-schedule.start');
    Route::post('/admin/hcbop-topup-schedule/stop', [HcbopTopUpScheduleController::class, 'stop'])
        ->name('hcbop.topup-schedule.stop');
        Route::post('/admin/hcbop-topup-schedule/resume', [HcbopTopUpScheduleController::class, 'resume'])
        ->name('hcbop.topup-schedule.resume');
    Route::post('/admin/hcbop-topup-schedule/preview-count', [HcbopTopUpScheduleController::class, 'previewCount'])
        ->name('hcbop.topup-schedule.preview-count');
    Route::get('/admin/hcbop-topup-schedule/logs', [HcbopTopUpScheduleController::class, 'logs'])
        ->name('hcbop.topup-schedule.logs');

    Route::get('/admin/hcbop-topup-inquiry', [HcbopTopUpInquiryController::class, 'index'])
        ->name('hcbop.topup-inquiry.index');
    Route::post('/admin/hcbop-topup-inquiry', [HcbopTopUpInquiryController::class, 'inquire'])
        ->name('hcbop.topup-inquiry.inquire');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/db-query-viewer', [Dbqueryviewercontroller::class, 'index'])
        ->name('db-query-viewer.index');

    Route::post('/admin/db-query-viewer/run', [Dbqueryviewercontroller::class, 'run'])
        ->name('db-query-viewer.run');

    Route::post('/admin/db-query-viewer/export', [Dbqueryviewercontroller::class, 'export'])
        ->name('db-query-viewer.export');
    Route::post('/db-query-viewer/export-sql', [Dbqueryviewercontroller::class, 'exportSql'])
    ->name('db-query-viewer.export-sql');
});
Route::middleware('auth')->group(function () {
    Route::get('/admin/db-query-viewer-readonly', [DbQueryViewerReadOnlyController::class, 'index'])
        ->name('db-query-viewer-readonly.index');
 
    Route::post('/admin/db-query-viewer-readonly/run', [DbQueryViewerReadOnlyController::class, 'run'])
        ->name('db-query-viewer-readonly.run');
 
    Route::post('/admin/db-query-viewer-readonly/export', [DbQueryViewerReadOnlyController::class, 'export'])
        ->name('db-query-viewer-readonly.export');
 
    Route::post('/admin/db-query-viewer-readonly/export-sql', [DbQueryViewerReadOnlyController::class, 'exportSql'])
        ->name('db-query-viewer-readonly.export-sql');
});
Route::get('/sed-dashboard', [SedDashboardController::class, 'index'])
    ->name('sed.dashboard');
Route::get('/sed1-dashboard1', [SedDashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('sed.dashboard.alt');
Route::get('/sed-institute-stats', [SedDashboardController::class, 'instituteStats'])
    ->middleware(['auth'])
    ->name('sed.institute.stats');
Route::get('/SPEDISSUESCNIC', [SedDashboardController::class, 'SPEDissuse'])
    ->name('sped.cnic');
Route::get('/seddashboard', [SEDVerifierController::class, 'index'])
    ->name('sed.verifier.dashboard');
Route::get('/sed-verifier/status/{type}', [SEDVerifierController::class, 'verifierStatusPage'])
    ->middleware('auth')
    ->name('sed.verifier.status');
Route::get('/sed-verifier/debit-card-status', [SEDVerifierController::class, 'debitCardStatus'])
    ->middleware('auth')
    ->name('sed.verifier.debit.card.status');
Route::post('/sed-verifier/update-school', [SEDVerifierController::class, 'updateVerifierSchoolFromVerifier'])
    ->middleware('auth')
    ->name('sed.verifier.school.update.own');
Route::post('/sed-verifier/update-status', [SEDVerifierController::class, 'updateVerifierStatusFromQueue'])
    ->middleware('auth')
    ->name('sed.verifier.status.update');

Route::get('/sed-issues/new', [SEDVerifierController::class, 'create'])
    ->name('sed.verifier.create');
Route::post('/sed-issues/new', [SEDVerifierController::class, 'store'])
    ->name('sed.verifier.store');
Route::get('/sed-issues/lists', [SEDVerifierController::class, 'studentListsdashboard'])
    ->name('sed.verifier.studentlistsdashboard');
Route::get('/sed-issues/students', [SEDVerifierController::class, 'studentLists'])->name('sed.verifier.studentlists');

Route::post('/sed-issues/check-cnic', [SEDVerifierController::class, 'checkCnic'])
    ->name('sed.verifier.check.cnic');
// Route::post('/sed-issues/check-cnic', [SEDVerifierController::class, 'checkCnic'])->name('sed.verifier.check.cnic');

Route::get('/sed-issues', [SEDVerifierController::class, 'issues'])
    ->name('sed.verifier.issues');

// show details / edit page for a specific PWD using pwdpinfos_id
Route::get('/sed-issues/{pwdpinfos_id}', [SEDVerifierController::class, 'edit'])
    ->name('sed.verifier.edit');

Route::post('/sed-issues/{pwdpinfos_id}', [SEDVerifierController::class, 'update'])
    ->name('sed.verifier.update');
Route::get('/sed-verifier/data-correct', [SEDVerifierController::class, 'dataCorrectSped'])->name('sed.verifier.datacorrect');
Route::post('/sed-verifier/data-correct/action', [SEDVerifierController::class, 'dataCorrectSpedAction'])->name('sed.verifier.datacorrect.action');
Route::post('/sed-verifier/tranche-approval/action', [SEDVerifierController::class, 'trancheApprovalAction'])
    ->middleware('auth')
    ->name('sed.verifier.tranche.approval');
Route::post('/sed-verifier/accounts-opened/action', [SEDVerifierController::class, 'accountsOpenedAction'])->name('sed.verifier.accounts.action');
Route::get('/sed-verifier/approved-accounts', [SEDVerifierController::class, 'approvedAccounts'])->name('sed.verifier.approved.accounts');
Route::post('/sed-verifier/approved-accounts/topup-action', [SEDVerifierController::class, 'approvedAccountsTopupAction'])->name('sed.verifier.approved.topup.action');
Route::get('/SPEDISSuesdash', [SedDashboardController::class, 'bopIssuesdashboard'])
    ->name('bop.SPED.issues');
// DEO
Route::get('/deo/datacorrect', [Seddivisiondashboardcontroller::class, 'dataCorrectDeo'])->name('deo.datacorrect');
Route::post('/deo/datacorrect/action', [Seddivisiondashboardcontroller::class, 'dataCorrectDeoAction'])->name('deo.datacorrect.action');

// Administrator
Route::get('/sed/datacorrect', [SedDashboardController::class, 'dataCorrectAdmin'])->name('sed.datacorrect.admin');
Route::post('/sed/datacorrect/action', [SedDashboardController::class, 'dataCorrectAdminAction'])->name('sed.datacorrect.admin.action');
// Verifier
Route::get('/sedverifier/account-rejected',  [SEDVerifierController::class, 'accountRejected'])->name('sed.verifier.account.rejected');
Route::post('/sedverifier/account-approval', [SEDVerifierController::class, 'accountApprovalAction'])
    ->name('sed.verifier.account.approval');

// DEO
Route::get('/deo/account-approvals', [Seddivisiondashboardcontroller::class, 'accountApprovalsDeo'])
    ->name('deo.account.approvals');
Route::post('/deo/account-approvals/action', [Seddivisiondashboardcontroller::class, 'accountApprovalDeoAction'])
    ->name('deo.account.approval.action');
    Route::get('/sed/approvals', [SedDashboardController::class, 'approvalOverview'])
    ->name('sed.approvals.overview');
Route::get('/sed/approval/{stage}', [SedDashboardController::class, 'approvalList'])
    ->where('stage', 'verifier_approved|verifier_rejected|pending_deo|deo_approved|deo_rejected|pending_admin|admin_approved|admin_rejected|all_rejected')
    ->name('sed.approval.list');
// Administrator
Route::get('/sed/account-rejected', [SedDashboardController::class, 'accountRejectedAdmin'])
    ->name('sed.account.rejected');
Route::get('/bop-issues', [SEDVerifierController::class, 'bopIssues'])
    ->name('bop.verifier.issues');
Route::get('/director/topup-t2-list', [SedDashboardController::class, 'topupT2List'])->name('director.topup.t2.list');
// accounts opened
Route::get('/sedaccountsopened', [SEDVerifierController::class, 'accountsOpened'])
    ->name('sed.verifier.accounts.opened');
// pending cases
Route::get('/sedpendingcases', [SEDVerifierController::class, 'pendingCases'])
    ->name('sed.verifier.pending.cases');
// transactions without card (opened accounts)
Route::get('/sed-transactions-without-card', [SEDVerifierController::class, 'transactionsWithoutCard'])
    ->name('sed.verifier.transactions.without.card');
Route::post('/sed-transactions-without-card/save-details', [SEDVerifierController::class, 'saveTransactionWithoutCardDetails'])
    ->name('sed.verifier.transactions.without.card.save');
    // SPED Successful Transactions Phase-1
Route::get('/sped-successful-transactions-phase1', [SEDVerifierController::class, 'spedsuccessfultransphase1'])
    ->name('sed.verifier.transactions.successful.phase1');
// SPED BVS Routes
Route::get('/sped-bvs-accounts', [SEDVerifierController::class, 'spedBvsAccounts'])
    ->name('sed.verifier.sped.bvs.accounts.list');

Route::post('/sped-bvs-save-details', [SEDVerifierController::class, 'saveSpedAccountDetails'])
    ->name('sed.verifier.sped.bvs.save');

Route::get('/sped-bvs-accounts-submitted', [SEDVerifierController::class, 'spedBvsAccountsSubmitted'])
    ->name('sed.verifier.sped.bvs.accounts');

Route::post('/sped-bvs-update-status', [SEDVerifierController::class, 'updateSpedBvsStatus'])
    ->name('sed.verifier.sped.bvs.update');

Route::get('/sped-guardian-update-form/{type}/{id}', [SEDVerifierController::class, 'spedGuardianUpdateForm'])
    ->name('sed.verifier.sped.guardian.update.form');

Route::put('/sped-guardian-update/{id}', [SEDVerifierController::class, 'spedGuardianUpdate'])
    ->name('sed.verifier.sped.guardian.update');

Route::get('/sped-change-self-beneficiary/{type}/{id}', [SEDVerifierController::class, 'spedChangeSelfBeneficiary'])
    ->name('sed.verifier.sped.change.self.beneficiary');

Route::post('/sped-save-beneficiary-info', [SEDVerifierController::class, 'saveSpedBeneficiaryInfo'])
    ->name('sed.verifier.sped.save.beneficiary.info');

Route::post('/sped-save-beneficiary-info-self', [SEDVerifierController::class, 'saveSpedSelfBeneficiaryInfo'])
    ->name('sed.verifier.sped.save.beneficiary.info.self');

    // SPED BVS Issues Routes
Route::get('/sped-bvs-issues', [SEDVerifierController::class, 'spedBvsAccountsIssues'])
    ->name('sed.verifier.sped.bvs.issues');

Route::get('/sped-bvs-issues-submitted', [SEDVerifierController::class, 'spedBvsAccountsIssuesSubmitted'])
    ->name('sed.verifier.sped.bvs.issues.submitted');

Route::get('/sped-beneficiary-issues-submitted', [SEDVerifierController::class, 'spedBeneficiaryIssuesSubmitted'])
    ->name('sed.verifier.sped.beneficiary.issues.submitted');

Route::post('/sped-bvs-save-info', [SEDVerifierController::class, 'saveSpedAccountInfo'])
    ->name('sed.verifier.sped.bvs.save.info');

Route::get('/sped-blocked-students', [SEDVerifierController::class, 'blockedSpedStudents'])
    ->name('sed.verifier.sped.blocked.students');
Route::post('/sped-update-card-received', [SEDVerifierController::class, 'updateCardReceived'])
    ->name('sed.update.card.received');
Route::get('/reports/district-wise-count', [SedDashboardController::class, 'districtWiseCount'])->name('reports.district_wise_count');
Route::get('/SedAlreadyHc', [SedDashboardController::class, 'alreadyHC'])->name('AlreadyHc');
Route::get('/SedNewissues', [SedDashboardController::class, 'issuseSed'])->name('newissues');
Route::get('/SPEDcarddistribute', [SedDashboardController::class, 'SPEDCard'])->name('SPEDcards');
Route::get('/reports/sed-stats', [SedDashboardController::class, 'sedStats'])->name('reports.sed');
Route::get('/reports/sed-stats/export', [SedDashboardController::class, 'sedStatsExport'])
    ->name('reports.sed.export');
Route::get('/SPEDbreakdown', [SedDashboardController::class, 'distributedcardsSPED'])->name('sped.breakdown');
Route::get('/SPeddivision', [SedDashboardController::class, 'divisionwise'])->name('sped.division');
Route::get('/newSPeddivision', [SedDashboardController::class, 'newdivisionwise'])->name('sped.newdivision');
Route::get('/issuesspdivision', [SedDashboardController::class, 'issuesspdivisionwise'])->name('sped.issuesspdivision');
Route::get('/bopdivisionstats', [SedDashboardController::class, 'bopcreate'])->name('bop.create');
Route::get('/speddivisionstats', [SedDashboardController::class, 'divisionwisestats'])->name('bop.stats');
Route::post('/director/verify', [SedDashboardController::class, 'directorVerify'])
    ->middleware(['auth', 'role:admin|SED'])
    ->name('director.verify');
Route::get('/sped/verified-accounts', [SedDashboardController::class, 'verifiedAccounts'])->name('sped.verified.accounts');
Route::get('/CardStats', [App\Http\Controllers\HC\allquery::class, 'CardStats']);
Route::get('/sped/verifier-stat/{type}', [SedDashboardController::class, 'verifierStatPage'])->name('sped.verifier.stat');
Route::get('/director/accounts',   [SedDashboardController::class, 'accountstats'])->name('director.accounts');
Route::get('/sped/verifier-stat/schools/search', [SedDashboardController::class, 'searchSchools'])->name('sped.verifier.schools.search');
Route::post('/sped/verifier-stat/update-school', [SedDashboardController::class, 'updateVerifierSchool'])->name('sped.verifier.school.update');
Route::get('/director/topup-list', [SedDashboardController::class, 'topupList'])->name('director.topup.list');
Route::get('/director/topup-t2-list', [SedDashboardController::class, 'topupT2List'])->name('director.topup.t2.list');
Route::post('/director/approve-tranche', [SedDashboardController::class, 'directorApproveTranche'])
    ->middleware(['auth', 'role:admin|SED'])
    ->name('director.approve.tranche');
Route::get('/spedbatch1', [SedDashboardController::class, 'spedt1'])->name('sped.successfult1b1');
Route::get('/spedbatch/debit', [SedDashboardController::class, 'SPEDDebit1b3'])->name('sped.debit');
Route::get('/sed/in-himmat-card', [SedDashboardController::class, 'inHimmatCardList'])->name('sed.in_himmat_card');
Route::get('/without-card-debit', [SedDashboardController::class, 'withoutCardDebit'])->name('without.card.debit');
Route::get('/auto-refresh-background', [App\Http\Controllers\HC\allquery::class, 'autoRefreshBackground']);
Route::get('/har-2min-auto', [App\Http\Controllers\HC\allquery::class, 'har2MinAuto']);
Route::get('/export-csv', [AssessmentreportboardController::class, 'exportCSV'])->name('export.csv');
Route::get('/assessment-export', [AssessmentreportboardController::class, 'exportAssessmentExcel'])->name('assessment.export');
// Route::get('/TestData', [App\Http\Controllers\HC\TestController::class, 'CardStats']);
// Route::get('/test/auto-refresh-background', [App\Http\Controllers\HC\TestController::class, 'autoRefreshBackground']);
// Route::get('/test/har-2min-auto', [App\Http\Controllers\HC\TestController::class, 'har2MinAuto']);
Route::get('/heatmap', [HeatmapController::class, 'index']);
Route::get('/heatmap/data', [HeatmapController::class, 'getDistrictCounts'])
    ->name('heatmap.data');

Route::get('/district/{districtName}/tehsils', [HeatmapController::class, 'getTehsilData']);
Route::get('/district/{name}', [HeatmapController::class, 'districtView']);
Route::get('/fullmap', function () {
    return view('Fullmap');
});
Route::get('/heatmap/data1', [HeatmapController::class, 'getPunjabDistrictData']);

Route::get('/dpmis-heatmap', [DpmisheatmapController::class, 'index']);
Route::get('/dpmis-heatmap/data', [DpmisheatmapController::class, 'getDistrictCounts']);
Route::get('/dpmis-district/{name}', [DpmisheatmapController::class, 'districtView']);
Route::get('/dpmis-district/{name}/tehsils', [DpmisheatmapController::class, 'getTehsilCounts']);
// Dashboard / All Batch Issues
// Dashboard View Page
Route::get('/bvs-report', [DirectorHimmatController::class, 'index'])->name('bvs.report');
Route::get('/bvs-report/{batch}/{tranche}', [DirectorHimmatController::class, 'show'])
    ->where(['batch' => 'Batch-[1-3](-B)?', 'tranche' => 't[1-9]'])
    ->name('bvs.report.show');
Route::get('/bvs-report/{batch}/{tranche}/details', [DirectorHimmatController::class, 'details'])
    ->name('bvs.report.details');

Route::get('/bvs-report/{batch}/{tranche}/details/{bvs_status}', [DirectorHimmatController::class, 'details'])
    ->name('bvs.report.details.status');
Route::get('/director/himmatcard/bvs-chart-data/{batch?}/{tranche?}', [DirectorHimmatController::class, 'chartData'])->name('bvs.report.chart');
Route::get('/director/himmatcard-combined', [DirectorHimmatController::class, 'combined'])->name('bvs.combined');
Route::get('/director/himmatcard-combined/chart', [DirectorHimmatController::class, 'combinedChartData'])->name('bvs.combined.chart');
Route::get('/director/himmatcard-combined/details/{bvs_id?}', [DirectorHimmatController::class, 'combinedDetails'])->name('bvs.combined.details');
Route::get('/director/himmatcard-combined/export/{bvs_id?}', [DirectorHimmatController::class, 'combinedExport'])->name('bvs.combined.export');
Route::prefix('hcbop/stats')->name('hcbop.stats')->group(function () {
    // dono (T1 + T2)
    Route::get('/', [SedDashboardController::class, 'stats']);

    // sirf t1 ya sirf t2
    Route::get('/{type}', [SedDashboardController::class, 'stats'])
        ->where('type', 't1|t2')
        ->name('.type');
});
Route::post('/verificationresult', [VerificationcertificateController::class, 'show']);
//clickable routes
Route::get('/batch/{id}/paidusers', [BatchController::class, 'paidUsers'])->name('batch.paidUsers');
Route::get('/batch/2/topups', [BatchController::class, 'topupsBatch2'])->name('batch2.topups');
Route::get('/succesfultopup', [BatchController::class, 'succesfultopup'])->name('succesfultopup');
Route::get('/batch3t1successful', [BatchController::class, 'batch3t1'])->name('batch3t1topup');
Route::get('/batch3t2successful', [BatchController::class, 'batch3t2'])->name('batch3t2topup');
Route::get('/batch3Bt1BsuccessfulB', [BatchController::class, 'batch3t1B'])->name('batch3Bt1topupB');
Route::get('/succesfultopup23', [BatchController::class, 'succesfultopup3'])->name('succesfultopup3');
Route::get('/succesfultopup24', [BatchController::class, 'succesfultopup4'])->name('succesfultopup4');
Route::get('/succesful5topup5', [BatchController::class, 'succesfultopup5'])->name('succesfultopup5');
Route::get('/succesful5topup6', [BatchController::class, 'succesfultopup6'])->name('succesfultopup6');
Route::get('/succesfultopup2', [BatchController::class, 'succesfultopup2'])->name('succesfultopup2');
Route::get('/succesfultopupb2', [BatchController::class, 'succesfultopupb2t3'])->name('succesfultopupb2t3');
Route::get('/succesfultopupT4b2', [BatchController::class, 'succesfultopupb2t4'])->name('succesfultopupb2t4');
Route::get('/succesfultopupT5b2', [BatchController::class, 'succesfultopupb2t5'])->name('succesfultopupb2t5');
Route::get('/batch/debit', [BatchController::class, 'showDebitb1t2'])->name('batch.debit');
Route::get('/batch3/debit1', [BatchController::class, 'showDebit1b3'])->name('batch3.debit1');
Route::get('/batch3/debit2', [BatchController::class, 'showDebit2b3'])->name('batch3.debit2');
Route::get('/batch3B/debit1B', [BatchController::class, 'showDebit1b3B'])->name('batch3B.debit1');
Route::get('/batch/debitb1t3', [BatchController::class, 'showDebitb1t3'])->name('batch.debitb1t3');
Route::get('/batch/debitb1t4', [BatchController::class, 'showDebitb1t4'])->name('batch.debitb1t4');
Route::get('/batch1/debitb1t5', [BatchController::class, 'showDebitb1t5'])->name('batch.debitb1t5');
Route::get('/batch1/debitb1t6', [BatchController::class, 'showDebitb1t6'])->name('batch.debitb1t6');
// Route::get('/cnic-record-page', [BatchController::class, 'cnicRecordPage'])->name('cnic.record.page');
Route::get('/director/hc/tranche/{mode}', [BatchController::class, 'trancheReport'])->name('hc.tranche');
Route::get('/batch/debit2', [BatchController::class, 'showDebit2'])->name('batch.debit2');
Route::get('/batch2/debit1', [BatchController::class, 'showb2Debit1'])->name('batch2.Debit2');
Route::get('/pending2', [BatchController::class, 'pend2'])->name('batch1.pend2');
Route::get('/pending3', [BatchController::class, 'pend3'])->name('batch1.pend3');
Route::get('/pending4', [BatchController::class, 'pend4'])->name('batch1.pend4');
Route::get('/pending5', [BatchController::class, 'pend5'])->name('batch1.pend5');
Route::get('/pending6', [BatchController::class, 'pend6'])->name('batch1.pend6');
Route::get('/batch/debitb2', [BatchController::class, 'showDebitb2'])->name('batch.debitb2');
Route::get('/batch/debitb3', [BatchController::class, 'showDebit4b2'])->name('batch.debit4b2');
Route::get('/batch/debitb4', [BatchController::class, 'showDebit5b2'])->name('batch.debit5b2');
Route::get('/allbatchdivsion', [BatchController::class, 'hcdivisionwise'])->name('hc.division');
// DD dashboard
Route::get('/dd-dashboard/paid-users', [clickDdController::class, 'crtr1b1'])->name('dd.crtr1b1');
Route::get('/dd-dashboard/successful-topup', [clickDdController::class, 'crtr3b1'])->name('dd.crtr3b1');
Route::get('/dd2/successful-topup2', [clickDdController::class, 'crtr4b1'])->name('dd.crtr4b1');
Route::get('/dd5/successful-topup5', [clickDdController::class, 'crtr5b1'])->name('dd.crtr5b1');
Route::get('/dd6/successful-topup6', [clickDdController::class, 'crtr6b1'])->name('dd.crtr6b1');
Route::get('/dd2-dashboard2/successful2-topup2', [clickDdController::class, 'cr2tr2b1'])->name('dd2.cr2tr2b1');
Route::get('/dd/cnic-expiry-counts', [clickDdController::class, 'cnicExpiryCounts'])->name('dd.cnic.expiry.counts');
Route::get('/dd/cnic-expiry', [clickDdController::class, 'cnicExpiryList'])->name('dd.cnic.expiry');
Route::get('/dd/cnic-expiry/export', [clickDdController::class, 'cnicExpiryExport'])->name('dd.cnic.expiry.export');
Route::get('/dd-dashboard/debit-users', [clickDdController::class, 'debit'])->name('dd.debit');
Route::get('/debit3-users', [clickDdController::class, 'Debitb1t3'])->name('dd.debit3');
Route::get('/debit4-users', [clickDdController::class, 'Debitb1t4'])->name('dd.debit4');
Route::get('/debit5-users', [clickDdController::class, 'Debitb1t5'])->name('dd.debit5');
Route::get('/debit6-users', [clickDdController::class, 'Debitb1t6'])->name('dd.debit6');
Route::get('/ddt1b3', [clickDdController::class, 'cr1tr1b3'])->name('dd.cr1b3');
Route::get('/ddd1b3', [clickDdController::class, 'Debitb1t1b3'])->name('dd.db3');
Route::get('/ddt2b3', [clickDdController::class, 'cr2tr2b3'])->name('dd.cr2b3');
Route::get('/ddd2b3', [clickDdController::class, 'Debitb2t2b3'])->name('dd.db4');
Route::get('/ddd5b3', [clickDdController::class, 'Debitb5t5b3'])->name('dd.db5b3');
Route::get('/ddt1b3B', [clickDdController::class, 'cr1tr1b3B'])->name('dd.cr1b3B');
Route::get('/ddd1b3B', [clickDdController::class, 'Debitb1t1b3B'])->name('dd.db3B');
Route::get('/ddd4b3B', [clickDdController::class, 'Debitb4t4b3B'])->name('dd.db4b3B');
Route::get('/dd-dashboard/rejected-transactions', [clickDdController::class, 'getRejected'])->name('dd.getrejected');
Route::get('/himmatcard-status/{cnic}', [HimmatCardController::class, 'showStatus'])->where('cnic', '[0-9\-]+')->name('himmatcard.status');
Route::get('/himmatcard-status', function () {
    return redirect('/himmatcard-verification');
});

Route::get('/cnic-dashboard', [clickDdController::class, 'index'])->name('cnic.dashboard');
Route::post('/cnic-store', [clickDdController::class, 'store'])->name('cnic.store');
Route::get('/cnic-history/{id}', [clickDdController::class, 'showHistory'])
    ->name('cnic.history');
Route::middleware(['auth'])->group(function () {
    Route::get('/cnicdashboard', [clickDdController::class, 'index'])->name('cnicdashboard');

    // Director کے لیے نیا ریکارڈ
    Route::post('/himmat/store', [clickDdController::class, 'store'])->name('himmat.store');
    Route::put('/himmat/{id}', [clickDdController::class, 'update'])->name('himmat.update');

    // AJAX کے لیے
    Route::get('/check-cnic/{cnic}', [clickDdController::class, 'checkCnic']);
    Route::get('/pwd-info/{cnic}', [clickDdController::class, 'pwdInfo']);
});
Route::middleware(['auth'])->group(function () {
    Route::get('/exception-log', [ExceptionLogController::class, 'index'])->name('exception.log');
});
// Add this route anywhere in web.php (preferably near other Himmat Card routes)
Route::get('/division/hc/tranche/{mode}', [DivisionalHcController::class, 'trancheReport'])->name('division.hc.tranche');
Route::middleware('auth')->get('/dd/hc/tranche/{mode}', [clickDdController::class, 'trancheReport'])->name('dd.hc.tranche');
Route::get('/get-batch2-data', [clickDdController::class, 'getBatch2Data']);
Route::get('/get-batch1tranc1-data', [DivisionalHcController::class, 'Batch1']);
Route::get('/get-batch1tranc2-data', [DivisionalHcController::class, 'Batch2']);
Route::get('/get-batch3tranc3-data', [DivisionalHcController::class, 'Batch3']);
Route::get('/getB-batch3Btranc3-dataB', [DivisionalHcController::class, 'Batch3B']);
Route::get('/rejected1-transactions', [DivisionalHcController::class, 'clickRejected'])->name('clickrejected');
Route::get('/successful1-topup', [DivisionalHcController::class, 'click2cr2tr2b1'])->name('click2cr2tr2b1');
Route::get('/successful2-topup', [DivisionalHcController::class, 'click3cr3tr3b1'])->name('click3cr3tr3b1');
Route::get('/successfult4-topup', [DivisionalHcController::class, 'click4cr4tr4b1'])->name('click4cr4tr4b1');
Route::get('/successfult5-topup', [DivisionalHcController::class, 'click5cr5tr5b1'])->name('click5cr5tr5b1');
Route::get('/successfult6-topup', [DivisionalHcController::class, 'click6cr6tr6b1'])->name('click6cr6tr6b1');
Route::get('/t1batch3topupB', [DivisionalHcController::class, 'clicktr1b3B'])->name('clicktr1b3B');
Route::get('/t2batch3topup', [DivisionalHcController::class, 'clicktr2b3'])->name('clicktr2b3');
Route::get('/batch3debt1B', [DivisionalHcController::class, 'Batch3Debit1B'])->name('Batch3Debit1B');
Route::get('/t1batch3topup', [DivisionalHcController::class, 'clicktr1b3'])->name('clicktr1b3');
Route::get('/batch3debt1', [DivisionalHcController::class, 'Batch3Debit1'])->name('Batch3Debit1');
Route::get('/batch3debt2', [DivisionalHcController::class, 'Batch3Debit2'])->name('Batch3Debit2');
Route::get('/paid1-users', [DivisionalHcController::class, 'clickcrtr1b1'])->name('clickcrtr1b1');
Route::get('/debit1-users', [DivisionalHcController::class, 'clickDebit'])->name('clickdebit');
Route::get('/debit2-users2', [DivisionalHcController::class, 'clickDebit3'])->name('clickdebit3');
Route::get('/debit3-users3', [DivisionalHcController::class, 'clickDebit4'])->name('clickdebit4');
Route::get('/debit4-users4', [DivisionalHcController::class, 'clickDebit5'])->name('clickdebit5');
Route::get('/debit5-users5', [DivisionalHcController::class, 'clickDebit6'])->name('clickdebit6');
Route::get('/succesfultopup13', [DivisionalHcController::class, 'cr2b2'])->name('cr2b2');
Route::get('/succesfulcr3', [DivisionalHcController::class, 'clickcr3b2'])->name('clickcr3b2');
Route::get('/succesfulcr4', [DivisionalHcController::class, 'clickcr4b2'])->name('clickcr4b2');
Route::get('/succesfulcr5', [DivisionalHcController::class, 'clickcr5b2'])->name('clickcr5b2');
Route::get('/succesfulb2', [DivisionalHcController::class, 'cr3b2'])->name('cr3b2');

Route::get('/debit12', [DivisionalHcController::class, 'Batch2Debit2'])->name('Batch2Debit2');
Route::get('/debitb2t3', [DivisionalHcController::class, 'Batch2Debit3'])->name('Batch2Debit3');
Route::get('/debitb2t4', [DivisionalHcController::class, 'Batch2Debit4'])->name('Batch2Debit4');
Route::get('/debitb2t5', [DivisionalHcController::class, 'Batch2Debit5'])->name('Batch2Debit5');
Route::get('/Batch13-Data', [DivisionalHcController::class, 'clickreject2'])->name('clickreject2');
Route::get('/topups9', [DivisionalHcController::class, 'clickcr1b2'])->name('clickcr1b2');

Route::get('/get-Batch3-Data', [clickDdController::class, 'getBatch3Data']);
Route::get('/get-Data-Batch3', [clickDdController::class, 'getBatch4Data']);
Route::get('/getB-DataB-Batch3B', [clickDdController::class, 'getBatch4DataB']);
Route::get('/dd/debit2', [clickDdController::class, 'Debit2'])->name('dd.Debit2');
Route::get('/debitt3', [clickDdController::class, 'Debitb2t3'])->name('dd.Debitt3');
Route::get('/debitt4', [clickDdController::class, 'Debitb2t4'])->name('dd.Debitt4');
Route::get('/debitt5', [clickDdController::class, 'Debitb2t5'])->name('dd.Debitt5');

Route::get('/succesfultopup12', [clickDdController::class, 'succestopup2'])->name('succestopup2');
Route::get('/dd/rejected2', [clickDdController::class, 'getRejectTransactions2'])->name('dd.getRejectTransactions2');
Route::get('/batch/12/topups', [clickDdController::class, 'Batch2'])->name('dd.Batch2');
Route::get('/batch/13/topups', [clickDdController::class, 'Batcht3'])->name('dd.Batcht3');
Route::get('/batch3/14/topups', [clickDdController::class, 'Batcht4'])->name('dd.Batcht4');
Route::get('/batch3/15/topups', [clickDdController::class, 'Batcht5'])->name('dd.Batcht5');


Route::get('/batch/rejected', [BatchController::class, 'getRejectedTransactions'])->name('batch.rejected');
Route::get('/batch/rejected2', [BatchController::class, 'getRejectedTransactions2'])->name('batch.rejected2');


//disclaimer route
Route::get('/disclaimer', function () {
    return view('disclaimer');
})->name('disclaimer');
// faqs route
Route::get('/faqs', function () {
    return view('faqs');
})->name('faqs');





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
// URL::forceScheme('https');

Route::get('/district-data', [DpmisController::class, 'DpmisData']);

Route::get('/export-bvs-status', [HimmatCardController::class, 'exportBVSStatusExcel'])->name('issues.export');

Route::get('/financialinput', [App\Http\Controllers\DdController::class, 'financialinput'])->name('financialinput');
Route::get('/financialview', [App\Http\Controllers\DdController::class, 'financialview'])->name('financialview');
Route::post('/recoveryupdate', [App\Http\Controllers\DdController::class, 'recoveryupdate'])->name('recovery.update');

Route::get('/alldivision', [DivisionalHcController::class, 'Himmatcard']);

// ============================================================
// Himmat Card Verification, Status, and Tracking Routes
// ============================================================
Route::get('/himmatcard-verification', function () {
    return view('Himmatcard.himmatcardverification');
})->name('Himmatcard.himmatcardverification');

// Helpful aliases & redirects for user navigation
Route::get('/himmatcardverification', function () {
    return redirect('/himmatcard-verification');
});

Route::get('/himmat-card', function () {
    return redirect('/himmatcard-verification');
});

Route::get('/himmatcard-tracking', function () {
    return redirect('/himmatcard-verification');
})->name('himmatcard.tracking');

// POST route for verification check
Route::post('/himmatcardverifycheck', [HimmatCardController::class, 'himmatcardverification'])
    ->name('himmatcardverifycheck');

// GET fallback for /himmatcardverifycheck to prevent 405 error when page is refreshed
Route::get('/himmatcardverifycheck', function () {
    return redirect('/himmatcard-verification');
});

// Route for concession details
Route::get('/himmatcard-concession-details/{cnic}', [HimmatCardController::class, 'showConcessionDetails'])
    ->where('cnic', '[0-9\-]+')
    ->name('himmatcard.concessions');

// Direct Live Route to preview Concessions Blade with Government Disabled Quota Notice
Route::get('/concession-blade', function () {
    $pwdname = (object)['firstname' => 'MUHAMMAD', 'lastname' => 'BASIT ASLAM'];
    $concessionReason = 'You are currently employed. Under government policy, you cannot avail the facility of Himmat Card currently. / آپ ملازمت کر رہے ہیں اس لیے حکومتی پالیسی کے مطابق آپ ہمت کارڈ کے اہل نہیں ہیں۔';
    $concession = collect();
    $departmentBenefits = [
        [
            'servicename' => 'Govt Disabled Quota Employment (ملازمت کوٹہ)',
            'department'  => 'Government of Punjab',
            'fund'        => 'Monthly Salary',
            'applied_date'=> '-'
        ]
    ];
    return view('Himmatcard.concessions', compact('pwdname', 'concession', 'departmentBenefits', 'concessionReason'));
})->name('concession.blade.live');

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

Route::get('/dashboardtwo', function () {
    if (auth()->check()) {
        $u = auth()->user();
        if ($u->email === 'maryam@gmail.com' || $u->email === 'maryam@pwd.local' || $u->email === 'admin@pwd.local' || ($u->hasRole('Admin') && strtolower(trim($u->name)) === 'maryam')) {
            return redirect()->route('admin.new.dashboard');
        }
    }
    Session::forget('selected_role');
    $user = auth()->user();
    $userRoles = $user->roles->pluck('name')->toArray();
    return view('auth/dashboardtwo')->with('userRoles', $userRoles);
})->name('dashboardtwo');
Route::post('/set-role-session', function (Illuminate\Http\Request $request) {
    Session::put('selected_role', $request->role);
    return response()->json(['status' => 'success']);
});
Route::get('/GetDpmisSOP', [HomeController::class, 'GetDpmisSOP']);
Route::get('/otps', [App\Http\Controllers\Auth\RegisterController::class, 'sendotp']);
Route::get('/votp', [App\Http\Controllers\Auth\RegisterController::class, 'verifyotp']);
Route::get('/newpass', [App\Http\Controllers\Auth\RegisterController::class, 'newpass']);
// enable
// Route::get('/enable', function () {
//     return view('DD/enable');
// });

Route::get('/enable', [DdenableController::class, 'enabledash']);

//MKB CMP DD Dashboard
Route::get('/mkbcmp', [CMPController::class, 'mkbcmpdash']);
Route::get('/mkballcmp', [CMPController::class, 'mkballregcmp'])->name('cmp.mkballreg');
Route::get('/mkbcmpassigntask', [CMPController::class, 'mkbcmpassigntask']);
Route::post('/updatemkbdata', [CMPController::class, 'updatemkbdata'])->name('cmp.updatemkbdata');
Route::get('/mkbcmpreassigntask', [CMPController::class, 'mkbcmpreassigntask']);
Route::get('/mkbshiftdistrict', [CMPController::class, 'mkbshiftdistrict']);
Route::get('/mkbinverifycmp', [CMPController::class, 'mkbverify']);
Route::get('/mkbrevertverify', [CMPController::class, 'mkbrevertverify'])->name('mkbrevert.verify');
Route::get('/mkbinrejectcmp', [CMPController::class, 'mkbnotinterested']);
Route::get('/mkbrejectalreadynikkah', [CMPController::class, 'mkbalreadynikkah']);
Route::get('/mkbrejectnoteligible', [CMPController::class, 'mkbnoteligible']);
Route::get('/mkbselectedappli', [CMPController::class, 'mkbselectedappli']);
Route::get('/mkbrejectedappli', [CMPController::class, 'mkbrejectedappli']);
Route::get('/mkbverifiedbydd', [CMPController::class, 'mkbverifybydd']);
Route::get('/mkbrejectedbydd', [CMPController::class, 'mkbrejectedbydd']);
Route::get('/mkbpscapproved', [CMPController::class, 'mkbpscapproved']);
Route::get('/mkbpscrejected', [CMPController::class, 'mkbpscrejected']);
Route::get('/mkbbopresponse', [CMPController::class, 'mkbbopresponse']);
Route::get('/mkbbopsuccessresponse', [CMPController::class, 'mkbbopsuccessresponse']);
Route::get('/mkbupdatedbopresponse', [CMPController::class, 'mkbupdatedbopresponse']);

//MKB Camp Officer

Route::get('/campofficer/mkbcampofficer', [CampofficerController::class, 'mkbcampofficer']);
Route::get('/mkbcampofficer/cmp/tvc', [CampofficerController::class, 'mkbtvcCommitee']);
Route::post('/mkbcampofficer/cmp/storetvcmeeting/{source}', [CampofficerController::class, 'mkbtvcmeetingstore'])->name('mkbstore.tvcmeeting');
Route::get('/mkbcampofficer/cmp/appliverify/{id}/{mid}', [CampofficerController::class, 'mkbcmpappliverify']);

Route::post('/mkbcampofficer/cmp/storetvccommiteeverifi/{source}', [CampofficerController::class, 'mkbstoretvccommiteeverifi'])->name('mkbstore.tvccommiteeverifi');






Route::get('/cmp', [CMPController::class, 'cmpdash']);
Route::get('/cmpassigntask', [CMPController::class, 'cmpassigntask']);
Route::get('/cmpreassigntask', [CMPController::class, 'cmpreassigntask']);


Route::post('/updatecmpswoname/{id}', [CMPController::class, 'cmpupdateswoname'])->name('cmp.storeswoname');
Route::get('/allcmp', [CMPController::class, 'allregcmp'])->name('cmp.allreg');
Route::get('/allcmpdetail/{id}', [CMPController::class, 'allcmpdetail']);
Route::get('/cmpapplidetail/{id}', [CMPController::class, 'cmpapplidetail']);

Route::post('/updatecmpddverify/{id}', [CMPController::class, 'updatecmpddverify'])->name('cmp.storeddverify');

Route::get('/shiftdistrict', [CMPController::class, 'shiftdistrict']);
Route::get('/shiftapplidetail/{id}', [CMPController::class, 'shiftapplidetail']);

Route::POST('/get-bdivisions-by-tehsil', [CMPController::class, 'regtehsils']);
Route::post('/updateshiftdistrict/{id}', [CMPController::class, 'updateshiftdistrict'])->name('cmp.updateshiftdistrict');





Route::get('/inverifycmp', [CMPController::class, 'verify']);
Route::get('/revertverify', [CMPController::class, 'revertverify'])->name('revert.verify');

Route::get('/reverttvc', [CMPController::class, 'reverttvc']);
Route::get('/reverttvcdetail/{id}', [CMPController::class, 'reverttvcdetail']);
Route::get('/updatereverttvccase/{id}', [CMPController::class, 'updatereverttvccase']);

Route::get('/mkbreverttvc', [CMPController::class, 'mkbreverttvc']);





Route::get('/tehsilverifydetail/{id}', [CMPController::class, 'tehsilverifydetail']);

Route::get('/revertcase/{id}', [CMPController::class, 'revertcase']);
Route::get('/updaterevertcase/{id}', [CMPController::class, 'updaterevertcase']);



Route::get('/inrejectcmp', [CMPController::class, 'notinterested']);
Route::get('/rejectalreadynikkah', [CMPController::class, 'alreadynikkah']);
Route::get('/rejectnoteligible', [CMPController::class, 'noteligible']);


Route::get('/selectedappli', [CMPController::class, 'selectedappli']);
Route::get('/rejectedappli', [CMPController::class, 'rejectedappli']);

Route::get('/verifiedbydd', [CMPController::class, 'verifybydd']);
Route::get('/rejectedbydd', [CMPController::class, 'rejectedbydd']);

Route::get('/pscapproved', [CMPController::class, 'pscapproved']);
Route::get('/pscapplidetail/{id}', [CMPController::class, 'pscapplidetail']);

Route::get('/pscrejected', [CMPController::class, 'pscrejected']);


Route::get('/bopresponse', [CMPController::class, 'bopresponse']);

Route::get('/bopsuccessresponse', [CMPController::class, 'bopsuccessresponse']);

Route::get('/updatedbopresponse', [CMPController::class, 'updatedbopresponse']);



// Edit basic info pwds - DD Role
Route::get('editBasicInfo', [DdController::class, 'editBasicInfo'])->name('editBasicInfo');
Route::get('seditBasicInfo', [DdController::class, 'seditBasicInfo'])->name('seditBasicInfo');
Route::get('/editBasicInfoForm/{id}', [PwdpinfoController::class, 'editBasicInfoForm']);
Route::get('/PwdsHimmatCardStatus', [DdController::class, 'verifiedPwds']);
Route::get('/enableassigntask', [DdenableController::class, 'assigntask']);
Route::get('/all-reg-enable', [DdenableController::class, 'allregenable']);
Route::get('/swdpenddata', [DdenableController::class, 'swdpenddata']);



Route::get('/dlist', [DdenableController::class, 'donorlist']);
Route::get('/enablevendorlist', [DdenableController::class, 'vendorlist']);

Route::get('/enablevendordetail/{id}', [DdenableController::class, 'vendordetail']);
Route::get('/donatedapp', [DdenableController::class, 'donatedapplicants']);





// Route::post('/enableupdateswoname/{id}',[DdenableController::class, 'updateswoname'])->name('enable.storeswoname');

Route::get('/apk', [App\Http\Controllers\PWDSTATController::class, 'getDownload'])->name('apk');
Route::get('/video', [App\Http\Controllers\PWDSTATController::class, 'getDownloadv'])->name('video');
// Route::get('/we', function () {
//     return view('welcome');
// });
Route::get('/stat', [App\Http\Controllers\PWDSTATController::class, 'statDrtc'])->name('statdrtc');
Route::get('/we', [PWDSTATController::class, 'index'])->name('we');
// Verification routes
Route::get('/verification', function () {
    return view('verification.verificationcertificate');
});
Route::get('/analytics', [VerificationcertificateController::class, 'analytics']);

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
Route::post('/get-bdistrict-by-province', [App\Http\Controllers\Auth\RegisterController::class, 'regbdistrict']);
Route::post('/get-mboard-by-bdistrict', [App\Http\Controllers\Auth\RegisterController::class, 'regmboard']);
// data before 2015 archieve routes for certificates only
Route::get('/archive', function () {
    return view('qavendor.olddata');
});
Route::get('/bd', function () {
    return view('qavendor.bds');
});
Route::get('/binfo', [App\Http\Controllers\OlddataController::class, 'indexinfo']);
Route::post('/bds', [App\Http\Controllers\OlddataController::class, 'storebd'])->name('olddata.bd');
Route::post('/archivesave', [App\Http\Controllers\OlddataController::class, 'store']);
Route::post('/archivecnic', [App\Http\Controllers\OlddataController::class, 'cniccheck']);
Route::post('/archivepcrdp', [App\Http\Controllers\OlddataController::class, 'pcrdpcheck']);
Route::get('/update/{id}', [App\Http\Controllers\OlddataController::class, 'edit'])->name('updateolddata.edit');
Route::get('/updatebd/{id}', [App\Http\Controllers\OlddataController::class, 'editbd'])->name('updatebd.edit');
Route::post('/updatebds/{id}', [App\Http\Controllers\OlddataController::class, 'updatebd'])->name('updatebd.update');

Route::get('/detail/{id}', [App\Http\Controllers\OlddataController::class, 'show'])->name('olddata.show');
Route::get('/alldata', [App\Http\Controllers\OlddataController::class, 'index']);
Route::get('/archive2008', function () {
    return view('qavendor.olddata2008');
});
Route::post('/archivesave2008', [App\Http\Controllers\OldestdataController::class, 'store']);
Route::get('/alldata2008', [App\Http\Controllers\OldestdataController::class, 'index']);
Route::get('/detail2008/{id}', [App\Http\Controllers\OldestdataController::class, 'show'])->name('oldestdata.show');
Route::get('/update2008/{id}', [App\Http\Controllers\OldestdataController::class, 'edit'])->name('updateolddata2008.edit');

Route::get('/inaugurationframe', [MaindashboardController::class, 'inaugurationframe'])->name('inaugurationframe');
// Main dashboard

Route::middleware(['allow.iframe.noauth'])->group(function () {

    Route::get('/director/pwdstats', [MaindashboardController::class, 'pwdstats'])->name('director.pwdstats');
    Route::get('/director/pwdstatsprogressloading', [MaindashboardController::class, 'pwdstatsprogressloading'])->name('director.pwdstatsprogressloading');
    Route::get('/director/pwdstatsdashboard', [MaindashboardController::class, 'pwdstatsdashboard'])->name('director.pwdstatsdashboard');
    Route::get('/director/disteh/processreport', [MaindashboardController::class, 'processreport'])->name('director.disteh.processreport');
    Route::get('/director/disteh/processreport/stats', [MaindashboardController::class, 'processreportstats'])->name('director.disteh.processreportstats');
    Route::get('/director/himmatcard-verified', [MaindashboardController::class, 'himmatcard_verified'])->name('district.himmatcard');
    Route::get('/director/himmatcard-verifiers/{district}', [MaindashboardController::class, 'himmatcard_verifer'])->name('district.himmatcard.verifiers');
    // service
    Route::get('/spold', function () {
        return view('serviceprovider.oldcertificatesentry');
    });
    // ajax for director dashboard
    Route::get('/livedbytypediv', [DivisionController::class, 'livedbytypediv'])->name('livedbytypediv');
    Route::get('/pwd_regndiv', [DivisionController::class, 'pwd_regndiv'])->name('pwd_regndiv');
    Route::get('/pwd_totalregndiv', [DivisionController::class, 'pwd_totalregndiv'])->name('pwd_totalregndiv');
    Route::get('/pwd_complaintdiv', [DivisionController::class, 'pwd_complaintdiv'])->name('pwd_complaintdiv');
    Route::get('/pwd_pmtdiv', [DivisionController::class, 'pwd_pmtdiv'])->name('pwd_pmtdiv');
    Route::get('/pwd_appsummarydiv', [DivisionController::class, 'pwd_appsummarydiv'])->name('pwd_appsummarydiv');
    Route::get('/pwd_signupdiv', [DivisionController::class, 'pwd_signupdiv'])->name('pwd_signupdiv');
    Route::get('/pwd_certifieddiv', [DivisionController::class, 'pwd_certifieddiv'])->name('pwd_certifieddiv');
    Route::get('/pwd_updatediv', [DivisionController::class, 'pwd_updatediv'])->name('pwd_updatediv');
    Route::get('/pwd_totalhemophiliadiv', [DivisionController::class, 'pwd_totalhemophiliadiv'])->name('pwd_totalhemophiliadiv');

    // divisional director / 3% job qouta
    // Director - 3% job qouta routes
    Route::get('/divisional/jobqouta', [DivisionController::class, 'divjobqouta'])->name('divjobqouta');
    Route::get('/divisional/totaljobqoutarequests/{id}', [DivisionController::class, 'divtotaljobqoutarequests'])->name('divtotaljobqoutarequests');
    Route::get('/divisional/approvedjobqoutarequests/{id}', [DivisionController::class, 'divapprovedjobqoutarequests'])->name('divapprovedjobqoutarequests');
    Route::get('/divisional/rejectedjobqoutarequests/{id}', [DivisionController::class, 'divrejectedjobqoutarequests'])->name('divrejectedjobqoutarequests');
    Route::get('/divisional/pendingjobqoutarequests/{id}', [DivisionController::class, 'divpendingjobqoutarequests'])->name('divpendingjobqoutarequests');


    // ajax for director dashboard
    Route::get('/livedbytype', [MaindashboardController::class, 'livedbytype'])->name('livedbytype');
    Route::get('/pwd_regn', [MaindashboardController::class, 'pwd_regn'])->name('pwd_regn');
    Route::get('/pwd_totalregn', [MaindashboardController::class, 'pwd_totalregn'])->name('pwd_totalregn');
    Route::get('/pwd_complaint', [MaindashboardController::class, 'pwd_complaint'])->name('pwd_complaint');
    Route::get('/pwd_pmt', [MaindashboardController::class, 'pwd_pmt'])->name('pwd_pmt');
    Route::get('/pwd_appsummary', [MaindashboardController::class, 'pwd_appsummary'])->name('pwd_appsummary');
    Route::get('/pwd_signup', [MaindashboardController::class, 'pwd_signup'])->name('pwd_signup');
    Route::get('/pwd_signup', [MaindashboardController::class, 'pwd_signup'])->name('pwd_signup');
    Route::get('/pwd_certified', [MaindashboardController::class, 'pwd_certified'])->name('pwd_certified');
    Route::get('/pwd_update', [MaindashboardController::class, 'pwd_update'])->name('pwd_update');
    Route::get('/pwd_totalhemophilia', [MaindashboardController::class, 'pwd_totalhemophilia'])->name('pwd_totalhemophilia');
    // ===========
    Route::get('/director/daily/stats', [DdController::class, 'daily_stats'])->name('director.daily_stats');
    // serviceProvider in director
    Route::get('/director/serviceprovider', [MaindashboardController::class, 'serviceprovider'])->name('serviceprovider');
    Route::get('/director/detaileserviceprovider/{type}', [MaindashboardController::class, 'detaileServiceprovider'])->name('detaileserviceprovider');
    // Director - concession routes
    Route::get('/concession', [MaindashboardController::class, 'concession'])->name('concession');
    // Route::get('/concessionservices/{dist}/{board}/{type}', [MaindashboardController::class, 'concessionservices'])->name('concessionservices');
    Route::get('/concessionservices/{type}', [MaindashboardController::class, 'concessionservices'])->name('concessionservices');

    Route::get('/director/pwddetaileserviceprovider/{type}', [MaindashboardController::class, 'pwddetaileServiceprovider'])->name('pwddetaileserviceprovider');
    // Director
    Route::get('/pwddashboard123', [MaindashboardController::class, 'index123'])->name('director.maindashboard123');


    Route::get('/pwddashboard', [MaindashboardController::class, 'index'])->name('director.maindashboard');
    Route::get('/director/himmatcard/feedback/stats', [MaindashboardController::class, 'feedbackStats'])->name('feedback.stats');


    Route::get('/newpwddashboard', [MaindashboardController::class, 'newpwddashboard'])->name('director.newpwddashboard');
    Route::get('/director/maindashboard', [MaindashboardController::class, 'index'])->name('director.maindashboard');
    Route::get('/director/dabsdashboard', [MaindashboardController::class, 'dabsdashboard'])->name('director.dabsdashboard');
    Route::match(['get', 'post'], 'director/calendar', [MaindashboardController::class, 'calendar'])->name('director.board.calendar');
    // Director Main dashboard links
    Route::get('/director/totalpwd', [MaindashboardController::class, 'totalpwd'])->name('director.totalpwd');
    Route::get('/director/pwddab/{id}', [MaindashboardController::class, 'pwddab'])->name('director.pwddab');
    // Director Main dashboard  physical links
    Route::get('/director/phy/{id}', [MaindashboardController::class, 'phy'])->name('director.phy');
    Route::get('/director/absphy/{id}', [MaindashboardController::class, 'absphy'])->name('director.absphy');
    Route::get('/director/phymale/{id}', [MaindashboardController::class, 'phymale'])->name('director.phymale');
    Route::get('/director/phyfemale/{id}', [MaindashboardController::class, 'phyfemale'])->name('director.phyfemale');
    Route::get('/director/phytrans/{id}', [MaindashboardController::class, 'phytrans'])->name('director.phytrans');
    // Director Main dashboard visual links
    Route::get('/director/visual/{id}', [MaindashboardController::class, 'visual'])->name('director.visual');
    Route::get('/director/absvisual/{id}', [MaindashboardController::class, 'absvisual'])->name('director.absvisual');
    Route::get('/director/visualmale/{id}', [MaindashboardController::class, 'visualmale'])->name('director.visualmale');
    Route::get('/director/visualmale/{id}', [MaindashboardController::class, 'visualmale'])->name('director.visualmale');
    Route::get('/director/visualfemale/{id}', [MaindashboardController::class, 'visualfemale'])->name('director.visualfemale');
    Route::get('/director/visualtrans/{id}', [MaindashboardController::class, 'visualtrans'])->name('director.visualtrans');
    // Director Main dashboard hearning & Deaf & dumb links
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
    // Director Main dashboard fit/notfit links
    Route::get('/director/fitpwd/{id}', [MaindashboardController::class, 'fitpwd'])->name('director.fitpwd');
    Route::get('/director/notfitpwd/{id}', [MaindashboardController::class, 'notfitpwd'])->name('director.notfitpwd');
    // Director doctor
    Route::get('assessmentreport/dpcrdpdistrict', [AssessmentreportboardController::class, 'dpcrdpdistrict'])->name('assessmentreport.dpcrdpdistrict');
    Route::post('/msdocstat', [AssessmentreportboardController::class, 'msdocstat']);
    // Director pcrdp labour routes
    Route::get('/labour', [MaindashboardController::class, 'labour'])->name('labour');
    Route::get('/totallabour/{id}', [MaindashboardController::class, 'totallabour'])->name('totallabour');
    Route::get('/verifiedlabour/{id}', [MaindashboardController::class, 'verifiedlabour'])->name('verifiedlabour');
    Route::get('/pendinglabour/{id}', [MaindashboardController::class, 'pendinglabour'])->name('pendinglabour');
    // Director pcrdp Tevta routes
    Route::get('/Tevta', [MaindashboardController::class, 'Tevta'])->name('Tevta');
    Route::get('/tevtatotal/{id}', [MaindashboardController::class, 'tevtatotal'])->name('tevtatotal');
    Route::get('/tevtaverified/{id}', [MaindashboardController::class, 'tevtaverified'])->name('tevtaverified');
    Route::get('/tevtapending/{id}', [MaindashboardController::class, 'tevtapending'])->name('tevtapending');

    Route::get('/tevtanotdefined/{id}', [MaindashboardController::class, 'tevtanotdefined'])->name('tevtanotdefined');
    Route::get('/tevtafilled/{id}', [MaindashboardController::class, 'tevtafilled'])->name('tevtafilled');
    Route::get('/tevtanull/{id}', [MaindashboardController::class, 'tevtanull'])->name('tevtanull');


    Route::get('/director/totalCertifiedPwds', [DdController::class, 'totalCertifiedPwds'])->name('totalCertifiedPwds');
    Route::get('/director/totalCertifiedPwdsDetail/{id}', [DdController::class, 'totalCertifiedPwdsDetail'])->name('totalCertifiedPwdsDetail');

    Route::get('/director/typeCertifiedPwds/{id}', [DdController::class, 'typeCertifiedPwds'])->name('typeCertifiedPwds');
    Route::get('/director/typeCertifiedPwdsDetail/{id}/{type}', [DdController::class, 'typeCertifiedPwdsDetail'])->name('typeCertifiedPwdsDetail');
    Route::get('/updatedData/{offset}', [DdController::class, 'showUpdatedData'])->name('updatedData');
    Route::get('/director/totalapplications', [MaindashboardController::class, 'totalapplications'])->name('totalapplications');


    // Director PAC
    Route::get('/director/directordistrict', [MaindashboardController::class, 'directorbydistrict'])->name('director.directordistrict');
    Route::get('/director/qa', [MaindashboardController::class, 'pacqa'])->name('director.qa');
    Route::get('/refcase/{id}', [PACController::class, 'refcase']);
    Route::get('/refcausecase/{id}', [PACController::class, 'refcausecase']);
    Route::get('/pendcase/{id}', [PACController::class, 'pendcase']);
    Route::get('/pendcausecase/{id}', [PACController::class, 'pendcausecase']);
    Route::get('/resolvedcausecase/{id}', [PACController::class, 'resolvedcausecase']);
    Route::get('/resolvedcase/{id}', [PACController::class, 'resolvedcase']);

    //Director bvs status
    Route::get('/director/pwdsBvsStatus', [MaindashboardController::class, 'pwdsBvsStatus'])->name('director.pwdsBvsStatus');
    Route::get('/director/pwdsBvsStatus/{district_id}/status/{type}', [MaindashboardController::class, 'showPwdsByStatus'])->name('district.showPwdsByStatus');


    // Director Re-assessment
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

    Route::get('/director/districtwiseHcdataIssues', [MaindashboardController::class, 'districtwiseHcdataIssues']);
    Route::get('/director/pendingdataIssues/{district_id}', [MaindashboardController::class, 'pendingdataIssues']);
    Route::get('/director/hcDDNotApproved', [MaindashboardController::class, 'hcDDNotApproved']);
    Route::get('/director/hcDDNotApprovedPending', [MaindashboardController::class, 'hcDDNotApprovedPending']);

    // Director updateinfo module
    Route::get('/director/updatedInfoPwd', [PwdpinfoController::class, 'updatedInfoPwd'])->name('director.updatedInfoPwd');
    Route::get('/director/totalUpdatedInfoPwd', [PwdpinfoController::class, 'totalUpdatedInfoPwd'])->name('director.totalUpdatedInfoPwd');
    Route::get('/director/searchUpdatedInfoPwd', [PwdpinfoController::class, 'searchUpdatedInfoPwd']);
    Route::get('/director/boardUpdatedInfoPwd/{id}', [PwdpinfoController::class, 'boardUpdatedInfoPwd']);
    Route::get('/director/searchboardUpdatedInfoPwd/{id}', [PwdpinfoController::class, 'searchboardUpdatedInfoPwd']);
    // Director Monthly Reports
    Route::get('/dcrcreports', [MaindashboardController::class, 'dcrcreports'])->name('dcrcreports');
    Route::get('/dmcreports', [MaindashboardController::class, 'dmcreports'])->name('dmcreports');
    Route::get('/dfcreports', [MaindashboardController::class, 'dfcreports'])->name('dfcreports');
    Route::get('/pwdreports', [MaindashboardController::class, 'pwdreports'])->name('pwdreports');
    // Director pcrdp absenrt cases
    Route::get('/pwdAbsentCases', [MaindashboardController::class, 'pwdAbsentCases'])->name('pwdAbsentCases');
    Route::get('/director/abstotal/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('abstotal');
    Route::get('/director/absphycase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('absphycase');
    Route::get('/director/visabcase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('visabcase');
    Route::get('/director/hearningabscase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('hearningabscase');
    Route::get('/director/intellectualabscase/{id}', [MaindashboardController::class, 'abscasesbyboard'])->name('intellectualabscase');
    // Director Not Disabled
    Route::get('assessmentreport/notdisableddirector', [AssessmentreportboardController::class, 'notdisabledindexdirector'])->name('director.assessmentreport.notdisabledindex');
    // Tracking Status
    Route::get('/statuspwd', [MaindashboardController::class, 'statuspwd']);
    Route::get('/director/district-detail/{id?}', [MaindashboardController::class, 'districtDetails'])->name('district.board.details');
    // Director Himmat Card
    Route::get('/director/himmatcard', [MaindashboardController::class, 'himmatcard'])->name('director.himmatcard');
    Route::get('/director/himmatcardverificationstats', [MaindashboardController::class, 'himmatcardverification'])->name('district.himmatcardverification');
    Route::get('/director/himmatcard/card_distribution', [MaindashboardController::class, 'card_distribution'])->name('director.himmatcard.card_distribution');
    Route::get('/director/daywise/himmatcardverificationstats', [MaindashboardController::class, 'daywise_himmatcardverification'])->name('district.daywise_himmatcardverification');
});

// Consultant dashboard and Route
Route::get('/assessmentRecheckingDashboard', [AssessmentRecheckController::class, 'assessmentRecheckingDashboard'])->name('assessmentRecheckingDashboard');
Route::get('/assessmentRecheckingDistrict', [AssessmentRecheckController::class, 'assessmentRecheckingDistrict'])->name('assessmentRecheckingDistrict');
Route::get('/assessmentRecheckingShowCert', [AssessmentRecheckController::class, 'assessmentRecheckingShowCert'])->name('assessmentRecheckingShowCert');
Route::get('/assessmentRecheckingformCert/{id}', [AssessmentRecheckController::class, 'assessmentRecheckingformCert'])->name('assessmentRecheckingformCert');
Route::post('/assessmentRecheckUpdate/{id}', [AssessmentRecheckController::class, 'assessmentRecheckUpdate'])->name('assessmentRecheckUpdate');
Route::get('/certirechecksearch', [AssessmentRecheckController::class, 'search'])->name('certirechecksearch');
// end
// Drtc routes
Route::get('/drtcreport', [App\Http\Controllers\PcrdpdrtcController::class, 'index']);
Route::post('/filter-report', [App\Http\Controllers\PcrdpdrtcController::class, 'filterreport']);
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServicesold', [DrtcController::class, 'oldindex1'])->name('drtc.old');;
Route::middleware(['auth:sanctum', 'verified'])->post('/DrtcServicesold', [DrtcController::class, 'oldshow'])->name('drtc.oldcertificate');
Route::middleware(['auth:sanctum', 'verified'])->post('/Applicationdrtcdetailold', [DrtcController::class, 'oldstore'])->name('olddrtc.dd');
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtcdetailold', [DrtcController::class, 'oldindex2'])->name('olddd');
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtcdetailold/{formdrtc}', [DrtcController::class, 'olddetail']);
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServices/{pwdpinfo}/editold', [DrtcController::class, 'editold']);
Route::middleware(['auth:sanctum', 'verified'])->post('/DrtcServicesold/{formdrtc}', [DrtcController::class, 'updateold']);
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServices', [DrtcController::class, 'index1']);
Route::middleware(['auth:sanctum', 'verified'])->match(['get', 'post'], '/DrtcDD', [DrtcController::class, 'index2'])->name('dd');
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
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.swo/{pwdpinfo}', [DrtcController::class, 'detail']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.dd/{pwdpinfo}', [DrtcController::class, 'detail1']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.final/{pwdpinfo}', [DrtcController::class, 'detail2']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.applicant/{pwdpinfo}', [DrtcController::class, 'adetail']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.ddreport', [DrtcController::class, 'ddcountindex'])->name('ddreport');
Route::middleware(['auth:sanctum', 'verified'])->get('/Drtc.pcrdpreport', [DrtcController::class, 'pcrdpcountindex']);
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.swo/{formdrtc}', [DrtcController::class, 'update1'])->name('drtc.update');
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.dd/{formdrtc}', [DrtcController::class, 'update2'])->name('drtc.update2');
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.ddmom/{formdrtc}', [DrtcController::class, 'update4'])->name('drtc.update4');
Route::middleware(['auth:sanctum', 'verified'])->patch('/DrtcAccepted/{formdrtc}', [DrtcController::class, 'update5'])->name('drtc.update5');
Route::middleware(['auth:sanctum', 'verified'])->patch('/Drtc.ddswo/{formdrtc}', [DrtcController::class, 'update3'])->name('drtc.update3');
Route::middleware(['auth:sanctum', 'verified'])->get('/DrtcServices/{pwdpinfo}/edit', [DrtcController::class, 'edit']);
Route::middleware(['auth:sanctum', 'verified'])->patch('/DrtcServices/{formdrtc}', [DrtcController::class, 'update']);
Route::middleware(['auth:sanctum', 'verified'])->get('/Applicationdrtcfilter', [DrtcController::class, 'filter'])->name('filter');
Route::middleware(['auth:sanctum', 'verified'])->post('/visession', [DrtcController::class, 'session'])->name('visession');

Route::middleware(['auth:sanctum', 'verified'])->get('/drtcverification', [DrtcController::class, 'dsession'])->name('dsession');
Route::middleware(['auth:sanctum', 'verified'])->match(['get', 'post'], '/visession1', [DrtcController::class, 'session1'])->name('visession1');
Route::middleware(['auth:sanctum', 'verified'])->get('/divmch', [DrtcController::class, 'divmch'])->name('divmch');
// Private entity form
Route::get("/districts/{id}", [EntityformController::class, 'loadCities'])->name('loadCities');
Route::get("/tehsils/{id}", [EntityformController::class, 'loadCities1'])->name('loadCities1');
Route::get('/entityform', [App\Http\Controllers\EntityformController::class, 'index'])->name('entityform');

Route::get('/edit/{id}', [App\Http\Controllers\EntityformController::class, 'edit'])->name('entityform.edit');

Route::post('/outputentity', [App\Http\Controllers\EntityformController::class, 'store']);

Route::patch('/updateform/{id}', [EntityformController::class, 'update'])->name('update');
Route::patch('/Drtc.pcrdp/{id}', [EntityformController::class, 'updatepcrdp'])->name('updatepcrdp');
Route::get('/outputentity', [App\Http\Controllers\EntityformController::class, 'oindex'])->name('form.output');
Route::get('/pcrdpentity', [App\Http\Controllers\EntityformController::class, 'pindex'])->name('form.poutput');
Route::get('/Applicationconfirm', [App\Http\Controllers\EntityformController::class, 'cindex'])->name('form.coutput');
Route::get('/showform/{id}', [App\Http\Controllers\EntityformController::class, 'show'])->name('form.show');
//Muzamil code
Route::get('/directdposit', [EntityformController::class, 'directdeposit'])->name('form.direct');

Route::post('/directdpositstore', [EntityformController::class, 'directdepositstore']);

Route::post('/directdpositupdate/{id}', [EntityformController::class, 'directdepositupdate']);

Route::get('/directdpositedit/{id}', [EntityformController::class, 'directdepositedit']);

Route::get('/directdpositall', [EntityformController::class, 'directdepositall'])->name('form.directall');

Route::get('/directdepostviewdetail/{id}', [EntityformController::class, 'directdepositviewdetail']);
// Tracking
Route::get('/status', [DrtcController::class, 'status'])->name('status');

Route::get('/home', [PcrdpdrtcController::class, 'index'])->name('home');
Route::get('/fundallocation', [PcrdpdrtcController::class, 'create']);
Route::post('fundsave', [PcrdpdrtcController::class, 'store']);
Route::get('fundedit/{id}', [PcrdpdrtcController::class, 'edit']);
Route::post('fundupdate/{id}', [PcrdpdrtcController::class, 'update']);
Route::get('funddetail/{id}', [PcrdpdrtcController::class, 'funddetail']);
Route::get('fundlist', [PcrdpdrtcController::class, 'fundlist']);
Route::get('/fundutilization', [PcrdpdrtcController::class, 'create1']);
Route::post('fundutilisave', [PcrdpdrtcController::class, 'store1']);
Route::get('fundutiliedit/{id}', [PcrdpdrtcController::class, 'edit1']);
Route::post('fundutiliupdate/{id}', [PcrdpdrtcController::class, 'update1']);
Route::get('fundutilidetail/{id}', [PcrdpdrtcController::class, 'funddetail1']);
Route::get('fundutililist', [PcrdpdrtcController::class, 'fundlist1']);
// Route::get('drtcreport',[PcrdpdrtcController::class, 'report']);
Route::post('drtcreportfilter/{z?}/{dad?}/{div?}/{dis?}', [DrtcController::class, 'filters']);
Route::get('pdf/{da?}/{dad?}/{div?}/{dis?}', [DrtcController::class, 'filters']);
Route::post('submitdata', [DrtcController::class, 'formdata']);

Route::get('/sworejected', [DrtcController::class, 'rejected']);
Route::get('/charts', [DrtcController::class, 'some']);

Route::post('/ddreport', [DrtcController::class, 'ddreport']);
Route::post('/status-save', [DrtcController::class, 'statussave']);
Route::get('testform', [DrtcController::class, 'formrow']);
Route::get('/test', function () {
    return view('test');
});
//nadra
Route::middleware(['auth:sanctum', 'verified'])->get('/nadra', [App\Http\Controllers\NadraController::class, 'getAge'])->name('naddra.getAge');
Route::middleware(['auth:sanctum', 'verified'])->get('/nadra1', [App\Http\Controllers\NadraController::class, 'getAge1'])->name('naddra.getAge1');


Route::middleware(['auth:sanctum', 'verified'])->get('/nda/{date}/{board}', [App\Http\Controllers\NadraController::class, 'nda']);

Route::post('/nadrasave', [App\Http\Controllers\NadraController::class, 'nadradata'])->name('nda.show');
Route::middleware(['auth:sanctum', 'verified'])->get('/dashnadra', function () {

    return view('/nadra/nadradashboard');
});
// consultant doctor page
Route::get('/consultantdashboard', [HomeController::class, 'consultantdashboard'])->name('consultantdashboard');
Route::get('consultantdoc/consultantindex', [MedicalboardController::class, 'oldfileshow'])->name('consultantdoc.consultantindex');
Route::get('/searchconsul', [MedicalboardController::class, 'oldfileshowsearch']);
// verification link
Route::get('/consultant/verification', [HomeController::class, 'indexverification'])->name('consultant.verification');
Route::post('/consultant/verification/search', [HomeController::class, 'search'])->name('consultant.verification.search');

Route::get('consultantdoc/consultantassessmentindex/{id}', [AssessmentreportboardController::class, 'oldfileassessshow'])->name('consultantdoc.consultantassessmentindex');
Route::Post('consultantdoc/storeconsultantar', [AssessmentreportboardController::class, 'storeconsultantar'])->name('consultantdoc.storeconsultantar');
Route::get('consultantdoc/createconsultantar/{docform}', [AssessmentreportboardController::class, 'createconsultantar'])->name('consultantdoc.consultantar');
Route::get('consultantdoc/consultantdistrict', [MedicalboardController::class, 'consultantdistrict']);
Route::get('consultantmr/{appointment}', [MedicalboardController::class, 'oldfileedit'])->name('consultantmr');

Route::post('consultantmrupdate/{appointment}', [MedicalboardController::class, 'oldfileupdate'])->name('consultantmrupdate');
Route::middleware(['auth:sanctum', 'verified'])->get('consultantdoc/consultantdistrictcause', function () {

    return view('/consultantdoc/consultantdistrictcause');
});
Route::middleware(['auth:sanctum', 'verified'])->get('consultantdoc/consultantdistrictcausesform', function () {

    return view('/consultantdoc/consultantdistrictcausesform');
});
Route::get('consultantdoc/consultantcause', [MedicalboardController::class, 'oldfilecause'])->name('consultantdoc.consultantcause');
Route::get('consultantdoc/consultantcausesform', [MedicalboardController::class, 'oldfilecausesform'])->name('consultantdoc.consultantcausesform');
Route::get('consultantdoc/consultantstatus', [MedicalboardController::class, 'consultantstatus'])->name('consultantdoc.consultantstatus');
Route::get('consultantmrcause/{appointment}', [MedicalboardController::class, 'oldfileeditcause'])->name('consultantmrcause');
Route::get('consultantmrcausesform/{appointment}', [MedicalboardController::class, 'oldfileeditcausesform'])->name('consultantmrcausesform');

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
Route::post('/Regd-b', [VerificationcertificateController::class, 'getRDT']);
Route::post('/Regb', [VerificationcertificateController::class, 'getRD']);

// role and permession
// Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');
// Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');



// user-specific routes
Route::get('/himmatcard', [HomeController::class, 'himmatcard']);
Route::get('/dashboard', [StatusController::class, 'status'])->middleware('auth')->name('dashboard');
Route::post('/feedback/store', [StatusController::class, 'store'])->name('feedback.store');

Route::get('/home1', [HomeController::class, 'aindex'])->name('home1');
Route::get('/dddashboard', [HomeController::class, 'ddindex'])->name('dddashboard');
Route::get('get-all-schools', [UserController::class, 'getAllSchools']);
// PAC for doctors
Route::get('/pacdashboard', [HomeController::class, 'pacdashboard'])->name('pacdashboard');
Route::get('/pacindex', [PACController::class, 'pacindex'])->name('pacindex');
Route::get('/completepac', [PACController::class, 'completepac'])->name('completepac');
Route::get('/pacbackindex/{aboard}', [PACController::class, 'completepac'])->name('pacbackindex');
Route::get('/editpacmr/{pwdpinfo}', [PACController::class, 'editpacmr'])->name('editpacmr');
Route::post('/updatecause/{id}', [PACController::class, 'updatecause'])->name('updatecause');
Route::post('/storecauserefer', [PACController::class, 'storecauserefer'])->name('storecauserefer');
Route::post('/storecause', [PACController::class, 'storecause'])->name('storecause');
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
Route::get('/deo/dashboard', [NashemanController::class, 'deoDashboard'])->name('deo.dashboard');
Route::get('/ALLnasheman', [DeonashemanController::class, 'index'])->name('nasheman.index');
Route::get('/check2-cnic2', function () {
    return redirect()->route('nasheman.index');
});
Route::get('/pwd-dashboard', function () {
    return view('Nasheman.deodashbaord');
});
Route::post('/check2-cnic2', [DeonashemanController::class, 'checkCnic'])->name('check.cnic');
// mso password reset end
// / /nasheman user
Route::get('/nasheman/create', [App\Http\Controllers\NashemanController::class, 'create'])->name('nasheman.create');
Route::post('/nasheman/store', [App\Http\Controllers\NashemanController::class, 'store'])->name('nasheman.store');
Route::get('/nasheman/list', [App\Http\Controllers\NashemanController::class, 'list'])->name('nasheman.list');
Route::get('/nasheman/edit/{id}', [App\Http\Controllers\NashemanController::class, 'edit'])->name('nasheman.edit');
Route::post('/nasheman/update/{id}', [App\Http\Controllers\NashemanController::class, 'update']);
Route::post('/get-center-by-district', [AppointmentController::class, 'getbdistrictcenter']);

Route::post('/get-duration-by-course', [AppointmentController::class, 'getdurationbycourse']);
Route::post('/get-course-by-center', [NashemanController::class, 'getcoursebycenter']);
//  nasheman -user
Route::get('/nasheeman/SEDdashboard', [NashemanController::class, 'SDCdashboard'])->name('nasheeman.SEDdashboard');
// nasheman
Route::get('nasheman-course-status-list', [NashemanController::class, 'CourseStatusList'])
    ->name('nasheman.course.status.list');
Route::post('nasheman-course-status-save', [NashemanController::class, 'saveCourseStatus'])
    ->name('nasheman.course.status.save');
Route::get('/nasheman/events', [NashemanController::class, 'eventsForm'])->name('nasheman.events.form');

// Save Event
Route::post('/nasheman/events/store', [NashemanController::class, 'storeEvent'])->name('nasheman.storeEvent');

// Show All Events List (DevExtreme Grid)
Route::get('/nasheman/events/list', [NashemanController::class, 'eventsList'])->name('nasheman.eventslist');

// Show Participants of Event
Route::get('/nasheman/events/{id}/participants', [NashemanController::class, 'eventParticipants'])->name('nasheman.events.participants');
Route::get('/snasheman/create/{id}', [App\Http\Controllers\NashemanController::class, 'snashemancreate'])->name('snasheman.create');
Route::post('/snasheman/store/{id}', [App\Http\Controllers\NashemanController::class, 'snashemanstore'])->name('snasheman.store');
Route::get('/SNASHEMANdashboard', [NashemanController::class, 'dashboard'])->name('SNASHEMANdashboard');
Route::get('/SNASHEMANlist', [NashemanController::class, 'SNASHEMANlist'])->name('SNASHEMANlist');
Route::post('/nasheman/check/{id}', [NashemanController::class, 'check'])->name('nasheman.check');
Route::get('/SNASHEMANlistapproved', [NashemanController::class, 'SNASHEMANlistapproved'])->name('SNASHEMANlistapproved');
Route::post('/snasheman/update-status/{id}', [NashemanController::class, 'updateTraineeStatus']);
Route::post('/snasheman/update-status/{id}', [NashemanController::class, 'updateStatus']);
Route::post('/snasheman/update-residence/{id}', [NashemanController::class, 'updateResidence']);
Route::get('/snasheman/approved', [NashemanController::class, 'approved'])->name('snashemanapproved');
Route::get('/nashemanlist/search', [NashemanController::class, 'search'])->name('nashemanlist.search');
Route::get('/SNASHEMANcertified', [NashemanController::class, 'SNASHEMANcertified'])->name('SNASHEMANcertified');
Route::get('/nashemancerti', [NashemanController::class, 'certi'])->name('nashemancerti');
Route::get('/nashemancerticate/{id}', [NashemanController::class, 'certificate'])->name('nashemancerticate');
Route::get('/nashemantracking', [NashemanController::class, 'tracking'])->name('nashemantracking');
// End nasheman
// Add this route in your routes/web.php file

// Add this route in your routes/web.php file

Route::get('/nasheman/monthly-report', [NashemanController::class, 'monthlyReport'])
    ->name('nasheman.monthly.report');

// Optional: Route for PDF export (you'll need to create this function separately)
Route::get('/nasheman/report/pdf', [NashemanController::class, 'generateReportPDF'])
    ->name('report.pdf');
Route::get('/DSdashboard', [HomeController::class, 'dsindex'])->name('dsdashboard');
Route::get('/MBdashboard', [HomeController::class, 'mbindex'])->name('MBdashboard');
Route::get('/amisdashboard', [HomeController::class, 'amisindex'])->name('amisdashboard');
// Route::get('/abdashboard', [HomeController::class, 'abindex'])->name('abdashboard');
Route::get('/abdashboard', [HomeController::class, 'abindex'])->name('abdashboard');
Route::get('/abIndexDash', [HomeController::class, 'abIndexDash'])->name('abIndexDash');


Route::post('/board-room/store', [HomeController::class, 'storeBoardRoom'])->name('board-room.store');
Route::get('/get-boards/{districtId}', [HomeController::class, 'getBoardsByDistrict'])->name('get.boards');

Route::middleware(['auth:sanctum', 'verified'])->get('/abdashboard', [HomeController::class, 'abindex'])->name('abdashboard');

Route::get('/admindashboard', [HomeController::class, 'adminindex'])->middleware(['auth'])->name('admindashboard');
Route::get('/admin/dashboard', [HomeController::class, 'newAdminDashboard'])->middleware(['auth'])->name('admin.new.dashboard');
Route::get('/admin/batch-wise-count', [DirectorHimmatController::class, 'batchWiseCount'])->middleware(['auth'])->name('admin.batch.wise.count');
Route::get('/admin/pending-pool', [DirectorHimmatController::class, 'pendingPool'])->middleware(['auth'])->name('admin.pending.pool');
Route::get('/admin/pending-pool/export', [DirectorHimmatController::class, 'pendingPoolExport'])->middleware(['auth'])->name('admin.pending.pool.export');
Route::get('/new-dashboard', function () {
    return redirect()->route('admin.new.dashboard');
})->name('new.dashboard.redirect');
Route::get('/vendordashboard', [HomeController::class, 'vendorindex'])->name('vendordashboard');
Route::get('/filesentrydashboard', [HomeController::class, 'filesentryindex'])->name('filesentrydashboard');
Route::middleware(['auth:sanctum', 'verified'])->get('/directordashboard', [HomeController::class, 'directorindex'])->name('directordashboard');
// assign different name Route for Medical report/Assessment board index
Route::get('medicalreport/mbindex', [MedicalboardController::class, 'mbindex'])->name('medicalreport.mbindex');
Route::get('appointment/aindex', [AppointmentController::class, 'aindex'])->name('appointment.aindex');
Route::get('assessmentreport/arindex', [AssessmentreportboardController::class, 'arindex'])->name('assessmentreport.arindex');
Route::get('assessmentreport/sarindex', [AssessmentreportboardController::class, 'sarindex'])->name('assessmentreport.sarindex');
Route::get('assessmentreport/armsoindex', [AssessmentreportboardController::class, 'armsoindex'])->name('assessmentreport.armsoindex');
Route::get('assessmentreport/tindex', [AssessmentreportboardController::class, 'tindex'])->name('assessmentreport.tindex');
Route::get('assessmentreport/stindex', [AssessmentreportboardController::class, 'stindex'])->name('assessmentreport.stindex');
Route::get('assessmentreport/lindex', [AssessmentreportboardController::class, 'lindex'])->name('assessmentreport.lindex');
Route::get('assessmentreport/slindex', [AssessmentreportboardController::class, 'slindex'])->name('assessmentreport.slindex');
Route::get('assessmentreport/msindex', [AssessmentreportboardController::class, 'msindex'])->name('assessmentreport.msindex');
Route::get('assessmentreport/smsindex', [AssessmentreportboardController::class, 'smsindex'])->name('assessmentreport.smsindex');
Route::get('assessmentreport/darindex', [AssessmentreportboardController::class, 'darindex'])->name('assessmentreport.darindex');
Route::get('assessmentreports/reject', [AssessmentreportboardController::class, 'assessmentreject'])->name('assessmentreport.assessmentreject');



Route::get('assessmentreport/notdisabledindex', [AssessmentreportboardController::class, 'notdisabledindex'])->name('assessmentreport.notdisabledindex');

Route::get('assessmentreport/ddstatindex', [AssessmentreportboardController::class, 'ddstatindex'])->name('assessmentreport.ddstatindex');
Route::get('assessmentreport/sddstatindex', [AssessmentreportboardController::class, 'sddstatindex'])->name('assessmentreport.sddstatindex');

Route::get('assessmentreport/directorstatindex', [AssessmentreportboardController::class, 'directorstatindex'])->name('assessmentreport.directorstatindex');
Route::get('assessmentreport/ddcertiindex', [AssessmentreportboardController::class, 'ddcertiindex'])->name('assessmentreport.ddcertiindex');
Route::get('assessmentreport/sddcertiindex', [AssessmentreportboardController::class, 'sddcertiindex'])->name('assessmentreport.sddcertiindex');
Route::get('assessmentreport/tabcertiindex/{aboard}', [AssessmentreportboardController::class, 'tabcertiindex'])->name('assessmentreport.tabcertiindex');

Route::get('dd/pwds-without-pmt', [DdController::class, 'pwdsWithoutPMTScore'])->name('dd.pwdsWithoutPMTScore');

Route::get('assessmentreport/MSstatindex', [AssessmentreportboardController::class, 'MSstatindex'])->name('assessmentreport.MSstatindex');
Route::get('assessmentreport/Docstatindex', [AssessmentreportboardController::class, 'Docstatindex'])->name('assessmentreport.Docstatindex');
Route::get('assessmentreport/editverify/{pwdpinfo}', [AssessmentreportboardController::class, 'editverify'])->name('assessmentreport.editverify');
Route::get('assessmentreport/updateverify', [AssessmentreportboardController::class, 'updateverify'])->name('assessmentreport.updateverify');
Route::get('user-registration/pindex', [PwdpinfoController::class, 'pindex'])->name('user-registration.pindex');

// Route::middleware(['auth:sanctum', 'verified'])->get('/pwdboard', function () {
//     return view('dpregformviews.pwdboard');})->name('pwdboard');

// link for camera option
Route::post('/pwddoc', [PwdpinfoController::class, 'session'])->name('pwddoc');
Route::post('/pwddocimg', [PwdpinfoController::class, 'sessionimg'])->name('pwddocimg');
Route::post('/pwddoccnicf', [PwdpinfoController::class, 'sessioncnicf'])->name('pwddoccnicf');
Route::post('/pwddoccnicb', [PwdpinfoController::class, 'sessioncnicb'])->name('pwddoccnicb');
Route::post('/pwddocedu', [PwdpinfoController::class, 'sessionedu'])->name('pwddocedu');
Route::post('/pwddocexp', [PwdpinfoController::class, 'sessionexp'])->name('pwddocexp');
// for documents
Route::post('/pwdbrowse', [PwdpinfoController::class, 'sessionbrowse'])->name('pwdbrowse');

// vendor vendor edit page
Route::get('/vendordashboard/qavendorprofileedit/{pwdpinfo}', [PWDSTATController::class, 'edit'])->name('vendordashboard.profileedit');
Route::patch('/vendordashboard/qavendorprofileupdate/{docform}', [PWDSTATController::class, 'update'])->name('vendordashboard.update');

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



Route::get('/search', [UserControlller::class, 'search'])->name('search');
Route::get('/serviceprovider/search', [UserControlller::class, 'serviceprovider_search'])->name('serviceprovider_search');
Route::get('/msosearch', [UserControlller::class, 'msosearch'])->name('msosearch');
Route::middleware(['auth:sanctum', 'verified'])->get('/index/', [PwdpinfoController::class, 'index'])->name('appointment');
Route::middleware(['auth:sanctum', 'verified'])->get('/index/createregform', [PwdpinfoController::class, 'create'])->name('pwdboard');
Route::middleware(['auth:sanctum', 'verified'])->post('/index/', [PwdpinfoController::class, 'store']);
Route::middleware(['auth:sanctum', 'verified'])->get('/index/{pwdpinfo}', [PwdpinfoController::class, 'show']);
Route::middleware(['auth:sanctum', 'verified'])->get('/index/{pwdpinfo}/edit', [PwdpinfoController::class, 'edit']);
Route::middleware(['auth:sanctum', 'verified'])->patch('/index/{pwdpinfo}', [PwdpinfoController::class, 'update']);

// Appointment Routes
Route::middleware(['auth:sanctum', 'verified'])->get('/aindex', [AppointmentController::class, 'index'])->name('appointmentdetail');
Route::middleware(['auth:sanctum', 'verified'])->get('/astore/{pwdpinfo}', [AppointmentController::class, 'create']);
Route::middleware(['auth:sanctum', 'verified'])->post('/astore/', [AppointmentController::class, 'store']);
Route::middleware(['auth:sanctum', 'verified'])->get('/ashow/{appointment}', [AppointmentController::class, 'show']);
Route::middleware(['auth:sanctum', 'verified'])->get('/aindex/{pwdpinfo}/aedit', [AppointmentController::class, 'edit']);

// medical report  Routes

Route::middleware(['auth:sanctum', 'verified'])->get('/docstore/{pwdpinfo}', [MedicalboardController::class, 'create']);
Route::middleware(['auth:sanctum', 'verified'])->post('/docstore/', [MedicalboardController::class, 'store']);
Route::middleware(['auth:sanctum', 'verified'])->get('/medre', [MedicalboardController::class, 'index'])->name('medre');
Route::middleware(['auth:sanctum', 'verified'])->get('/medshow/{docprofile}', [MedicalboardController::class, 'show']);

// Doctor Profile  Routes
Route::middleware(['auth:sanctum', 'verified'])->get('/tldata', [DocregController::class, 'createtl'])->name('tldata');
Route::middleware(['auth:sanctum', 'verified'])->post('/tldatastore', [DocregController::class, 'tlstore']);
Route::middleware(['auth:sanctum', 'verified'])->get('/docprofileindex', [DocregController::class, 'index'])->name('docprofiledetail');
Route::middleware(['auth:sanctum', 'verified'])->get('/docprofilestore/', [DocregController::class, 'create'])->name('docp');
Route::middleware(['auth:sanctum', 'verified'])->post('/docprofilestor/', [DocregController::class, 'store']);
Route::middleware(['auth:sanctum', 'verified'])->get('/doshow/{docprofile}', [DocregController::class, 'show']);

// Board Assessment Report  Routes
Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepindex', [AssessmentreportboardController::class, 'index'])->name('assessmentreports');
Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepstore/{docform}', [AssessmentreportboardController::class, 'create']);
Route::middleware(['auth:sanctum', 'verified'])->post('/assessmentrepstor', [AssessmentreportboardController::class, 'store']);
Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepshow/{pwdpinfo}', [AssessmentreportboardController::class, 'show']);
Route::middleware(['auth:sanctum', 'verified'])->get('/assessmentrepshow/{pwdpinfo}/edit', [AssessmentreportboardController::class, 'edit']);

//Certificate
Route::middleware(['auth:sanctum', 'verified'])->get('/disabilitycertificate/{pwdpin}', [DcertificateController::class, 'show']);



// Province/district/board/date routes
Route::middleware(['auth:sanctum', 'verified'])->get('/province-district-board', [AppointmentController::class, 'bookingindex']);
Route::post('/get-bdistricts-by-province', [AppointmentController::class, 'getbdistrict']);
Route::post('/get-mboards-by-bdistrict', [AppointmentController::class, 'getmboard']);
Route::post('/get-boardnum', [AppointmentController::class, 'getboardnum']);
Route::post('/get-adates-by-aboard', [AppointmentController::class, 'getadate']);
Route::post('/get-ddates-by-aboard', [AppointmentController::class, 'getddate']);
Route::post('/get-boarddate-by-date', [AssessmentreportboardController::class, 'getbdate']);
// enable
Route::get('/inverify', [DdenableController::class, 'index2']);
Route::get('/inreject', [DdenableController::class, 'index3']);
Route::get('/index/{users_id}/detail', [DdenableController::class, 'index1']);
Route::get('/index/{id}/vorrdetail', [DdenableController::class, 'index4']);

Route::get('/index/{id}/rejectenabledetail', [DdenableController::class, 'index4r']);

// medicalreport
// medicalreport testing sample routes
Route::get('/disability-type-cause-nature', [AssessmentreportboardController::class, 'bookingdisability']);
Route::post('/get-sdisability-by-mdisability', [AssessmentreportboardController::class, 'getsd']);
Route::post('/get-training-by-typeofd', [AssessmentreportboardController::class, 'getTrainingByType']);

Route::post('/get-type-by-disability', [AssessmentreportboardController::class, 'gettype']);
Route::post('/get-causes-by-type', [AssessmentreportboardController::class, 'getcause']);
Route::post('/get-natures-by-type', [AssessmentreportboardController::class, 'getnature']);
Route::post('/get-equip-by-type', [AssessmentreportboardController::class, 'getequip']);

Route::post('/get-sdisabilityt-by-mdisability', [THQController::class, 'getsd']);
Route::post('/get-typet-by-disability', [THQController::class, 'gettype']);

// Education table routes
Route::middleware(['auth:sanctum', 'verified'])->get('/degreename-uniname-majorsub', [PwdpinfoController::class, 'educationindex']);
Route::middleware(['auth:sanctum', 'verified'])->post('/get-uninames-by-degreename', [PwdpinfoController::class, 'getuniname']);
Route::middleware(['auth:sanctum', 'verified'])->post('/get-majorsubs-by-uniname', [PwdpinfoController::class, 'getmajorsub']);


// Registration number table routes
Route::middleware(['auth:sanctum', 'verified'])->get('/REGDT-D-B', [AssessmentreportboardController::class, 'bookingindex1']);
Route::middleware(['auth:sanctum', 'verified'])->post('/REGD-B', [AssessmentreportboardController::class, 'getRDT']);
Route::middleware(['auth:sanctum', 'verified'])->post('/REGB', [AssessmentreportboardController::class, 'getRD']);


// Verification routes
Route::get('/verification', [VerificationcertificateController::class, 'index']);
Route::get('/verification1', [VerificationcertificateController::class, 'show']);

Route::middleware(['auth:sanctum', 'verified'])->get('/social', [AssessmentreportboardController::class, 'social']);
Route::middleware(['auth:sanctum', 'verified'])->get('/mch', [AssessmentreportboardController::class, 'mch']);
Route::middleware(['auth:sanctum', 'verified'])->get('/orphan.vdetail/{province}/{provinces}', [AssessmentreportboardController::class, 'Vindex']);



Route::get('/welcomepwd', function () {
    return view('welcomepwdlanding');
});

Route::get('/tdata', [App\Http\Controllers\TolddataController::class, 'create'])->name('tdata');
Route::post('/tabsave', [App\Http\Controllers\TolddataController::class, 'store']);

Route::get('/drtcdata', [App\Http\Controllers\DrtcdataController::class, 'create'])->name('drtcdata');
Route::post('/drtcsave', [App\Http\Controllers\DrtcdataController::class, 'store']);
Route::get('/drtcdashboard', [App\Http\Controllers\DrtcdataController::class, 'index'])->name('drtcdashboard');
// Status All Routes here
Route::get('/status', [StatusController::class, 'status'])->name('status');

Route::get('/assessmentreport/status/{id}', [StatusController::class, 'abstatus']);

Route::get('/ABdashstatus', [StatusController::class, 'arindex'])->name('ABdashstatus');
Route::get('/userCertificate', [StatusController::class, 'userCertificate'])->name('userCertificate');
//dapp
Route::get('/dt', [App\Http\Controllers\PWDSTATController::class, 'disableindex'])->name('dt');
Route::get('/dusd/{type}/{date}', [App\Http\Controllers\PWDSTATController::class, 'disabledd'])->name('dusd');
// qa and vendor file
Route::get('/qa/{id}/{board}', [App\Http\Controllers\OldestdataController::class, 'qacreate'])->name('qa');
Route::post('/qa/{id}', [App\Http\Controllers\OldestdataController::class, 'storeq'])->name('qa.qastore');
Route::get('/reqa/{id}/{board}', [App\Http\Controllers\OldestdataController::class, 'reqacreate'])->name('reqa');
Route::post('/reqa/{id}', [App\Http\Controllers\OldestdataController::class, 'restoreq'])->name('reqa.qastore');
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

Route::get('/sch', [App\Http\Controllers\ScheduleController::class, 'index'])->name('schedule.index');

Route::post('/schsave', [App\Http\Controllers\ScheduleController::class, 'store']);

Route::get('/delsch/{id}', [App\Http\Controllers\ScheduleController::class, 'destroy'])->name('delsch.destroy');

// status record

Route::get('/st', [StatusController::class, 'st'])->name('st');

Route::post('/searchbydate', [StatusController::class, 'searchbydate'])->name('searchbydate');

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
Route::get('/monthdata', [App\Http\Controllers\MonthlyReportController::class, 'create'])->name('monthlyform.create');
Route::post('/mformsave', [App\Http\Controllers\MonthlyReportController::class, 'store']);
Route::get('/msave', [App\Http\Controllers\MonthlyReportController::class, 'show'])->name('formsave.show');

Route::get('/dmreport', [App\Http\Controllers\MonthlyReportController::class, 'directorindex']);
Route::get('/dm', [App\Http\Controllers\MonthlyReportController::class, 'directorcreate'])->name('dmform.create');
Route::get('/dcrc', [App\Http\Controllers\DcrcController::class, 'show'])->name('dc.show');
Route::post('/dcrcq', [App\Http\Controllers\DcrcController::class, 'showq'])->name('dc.showq');


Route::get('/dfc', [App\Http\Controllers\DfcController::class, 'show'])->name('dfc.show');
Route::post('/dfcr', [App\Http\Controllers\DfcController::class, 'showq'])->name('dfc.showq');


Route::get('/dmc', [App\Http\Controllers\DmcController::class, 'show'])->name('dmc.show');
Route::post('/dmcr', [App\Http\Controllers\DmcController::class, 'showq'])->name('dmc.showq');


Route::get('/oldcert', [App\Http\Controllers\HomeController::class, 'oldcertificateindex'])->name('oldcert.index');

Route::get('/showoldcert', [App\Http\Controllers\HomeController::class, 'oldcertificateshow'])->name('oldcert.show');

Route::get('/oldentry/{id}', [App\Http\Controllers\HomeController::class, 'oldcertificatesentry'])->name('oldentry.show');

Route::post('/oldsave', [App\Http\Controllers\HomeController::class, 'oldentrysave'])->name('oldsave.show');



Route::get('/oldestcert', [App\Http\Controllers\HomeController::class, 'oldestcertificate'])->name('oldest.index');

Route::get('/oldestshow', [App\Http\Controllers\HomeController::class, 'oldestshow'])->name('oldestshow.show');

Route::get('/oldestentry/{id}', [App\Http\Controllers\HomeController::class, 'oldestentry'])->name('oldestentry.show');

Route::post('/oldestsave', [App\Http\Controllers\HomeController::class, 'oldestsave'])->name('oldestsave.show');

Route::get('/tabcertificate', [App\Http\Controllers\TolddataController::class, 'createCertificate'])->name('tabcertificate');
Route::post('/tabcertificatesave', [App\Http\Controllers\TolddataController::class, 'storeCertificate'])->name('tabcertificatesave');

Route::get('medicalreport/referralcreate/{id}', [MedicalboardController::class, 'referralcreate'])->name('medicalreport.referralcreate');

Route::post('medicalreport/referralstore', [MedicalboardController::class, 'referralstore'])->name('medicalreport.refarralstore');

Route::get('/sort', [MedicalboardController::class, 'sort'])->name('sort');


Route::get('/addBoardType', [App\Http\Controllers\TolddataController::class, 'addBoardType'])->name('addBoardType');




Route::post('/BoardTypeSave', [App\Http\Controllers\TolddataController::class, 'BoardTypeSave'])->name('BoardTypeSave');

Route::get('/revendordis', [App\Http\Controllers\Recontroller::class, 'revendordistrict'])->name('venodr.district');
Route::get('/qavenprofiler', [App\Http\Controllers\Recontroller::class, 'qavendorprofile'])->name('qavenprofiler');
Route::get('/qavenprofilerd/{board}', [App\Http\Controllers\Recontroller::class, 'qavendorprofiled'])->name('qavenprofilerd');

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/dabdashboardquery', [MaindashboardController::class, 'dabdashboardquery'])->name('dabdashboardquery');
    Route::get('/director/pdfdab', [MaindashboardController::class, 'pdfdab'])->name('director.pdfdab');
    Route::post('/director/pdfquery', [MaindashboardController::class, 'pdfquery'])->name('director.pdfquery');
    Route::get('/exportexcel/{type}', [UserControlller::class, 'exportexcel'])->name('exportexcel');
    Route::get('/exceldab/{type}', [UserControlller::class, 'exceldab'])->name('exceldab');
    Route::post('/excelquery', [UserControlller::class, 'excelquery'])->name('excelquery');

    Route::get('/pwd_himmatcard_verification_stats_board_district_sort', [MaindashboardController::class, 'pwd_himmatcard_verification_stats_board_district_sort'])->name('pwd_himmatcard_verification_stats_board_district_sort');
});

Route::post('/get-btehsils-by-bdistrict', [AppointmentController::class, 'getbtehsil']);
Route::get('/PSPAdashboard', [PSPAController::class, 'dashboard'])->name('PSPAdashboard');

Route::get('/PSPAlist', [PSPAController::class, 'list'])->name('PSPAlist');

Route::post('/pspa/store', [PSPAController::class, 'store'])->name('PSPA.store');

Route::get('/pspa/search', [PSPAController::class, 'search'])->name('PSPA.search');

Route::get('/pspa/excel', [PSPAController::class, 'excel'])->name('pspaexcel');

Route::get('/notdisabled', [MaindashboardController::class, 'notdisabled'])->name('notdisabled');


Route::get('/allreportsearch', [App\Http\Controllers\MonthlyReportController::class, 'search'])->name('allreportsearch');


Route::middleware(['auth:sanctum', 'verified'])->get('/division/nadra', [DivisionController::class, 'getAge'])->name('division.nadra.getAge');


Route::post('/get-divisions-by-province', [DivisionController::class, 'regbdivision']);

Route::post('/get-districts-by-division', [DivisionController::class, 'registerbdistrict']);

Route::post('/get-board-by-bdistrict', [DivisionController::class, 'regmboard']);

Route::post('/get-dates-by-aboard', [DivisionController::class, 'getadate']);

Route::post('/get-division-by-auth', [DivisionController::class, 'authdivision']);



Route::get('/divisiondashboard', [DivisionController::class, 'dashboard'])->name('divisiondashboard');
// Register changes =yes

Route::post('/get-bdivisions-by-province', [App\Http\Controllers\Auth\RegisterController::class, 'regbdivision']);

Route::post('/get-bdistricts-by-divisions', [App\Http\Controllers\Auth\RegisterController::class, 'registerbdistrict']);
Route::middleware(['newframe'])->group(function () {

    Route::get('/divisiondashboard', [DivisionController::class, 'dashboard'])->name('divisiondashboard');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    // divisional director all routes
    // w
    Route::get('/division/labour', [MaindashboardController::class, 'labourDivision'])->name('labour');
    Route::get('/division/Tevta', [MaindashboardController::class, 'tevtaDivision'])->name('tevta');
    Route::get('/division/reassessment', [MaindashboardController::class, 'reassessmentDivision'])->name('director.reassessment');
    Route::get('/division/updatedInfoPwd', [PwdpinfoController::class, 'DivisionupdatedInfoPwd'])->name('director.updatedInfoPwd');
    Route::get('/division/nasheman', [MaindashboardController::class, 'nashemanDivision'])->name('nasheman');
    Route::get('/division/concession', [MaindashboardController::class, 'concessionDivision'])->name('concession');
    Route::get('/division/thqshow', [App\Http\Controllers\THQController::class, 'Divisionthqdata']);
    //pmt_certified_stats_div
    Route::get('/pmt_certified_stats_div', [DivisionController::class, 'pmt_certified_stats_div']);
    Route::get('/pwd_hcdiv', [DivisionController::class, 'pwd_hcdiv'])->name('pwd_hcdiv');
    Route::get('/divisionaldirector/himmatcard', [MaindashboardController::class, 'divisionhimmatcard'])->name('director.divisionhimmatcard');
    // w end
    // Route::get('/division/total-beneficiary', [DivisionController::class, 'showTotalBeneficiary']);
    // Route::get('/division/{id}/districts', [DivisionController::class, 'showDistricts'])->name('division.districts');

    Route::get('/divassistiveDevicesCount', [DivisionController::class, 'divassistiveDevicesCount'])->name('division.divassistiveDevicesCount');
    Route::get('/divassistiveDevicesStats/{division}/{status}', [DivisionController::class, 'divassistiveDevicesStats'])->name('division.divassistiveDevicesStats');

    Route::get('/pwd_hcdiv', [DivisionController::class, 'pwd_hcdiv'])->name('pwd_hcdiv');


    Route::get('/division/dabsdashboard', [DivisionController::class, 'dabsdashboard'])->name('division.dabsdashboard');

    Route::get('/division/dabdashboardquery', [DivisionController::class, 'dabdashboardquery'])->name('division.dabdashboardquery');

    Route::get('/division/pdfdab', [DivisionController::class, 'pdfdab'])->name('division.pdfdab');

    Route::post('/division/pdfquery', [DivisionController::class, 'pdfquery'])->name('division.pdfquery');

    Route::get('/division/exportexcel/{type}', [DivisionController::class, 'exportexcel'])->name('division.exportexcel');

    Route::get('/division/exceldab/{type}', [DivisionController::class, 'exceldab'])->name('division.exceldab');

    Route::post('/division/excelquery', [DivisionController::class, 'excelquery'])->name('division.excelquery');



    Route::get('/division/we', [DivisionController::class, 'divisionwe'])->name('division.we');



    // division doctor

    Route::get('/division/dpcrdpdivision', [DivisionController::class, 'dpcrdpdivision'])->name('division.dpcrdpdivision');

    Route::middleware(['auth:sanctum', 'verified'])->post('/division/msdocstat', [DivisionController::class, 'msdocstat']);

    // Division PAC

    Route::get('/division/divisiondistrict', [DivisionController::class, 'divisionbydistrict'])->name('division.divisiondistrict');

    Route::get('/division/qa', [DivisionController::class, 'pacqa'])->name('division.qa');



    // division Nadra


    // division Monthly report -

    Route::get('/division/dcrcreports', [DivisionController::class, 'dcrcreports'])->name('dcrcreports');

    Route::post('/division/dcrcshow', [DivisionController::class, 'dcrcshow'])->name('dcrcshow');

    Route::get('/division/dmcreports', [DivisionController::class, 'dmcreports'])->name('dmcreports');

    Route::post('/division/dmcr', [DivisionController::class, 'showdmcr'])->name('showdmcr');

    Route::get('/division/dfcreports', [DivisionController::class, 'dfcreports'])->name('dfcreports');

    Route::post('/division/dfcr', [DivisionController::class, 'showdfc'])->name('showdfc');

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



    // admintest required

    Route::get('/reassessmentrequest', function () {
        return view('reassess.request');
    });
    Route::get('/reassessstatus', [ReassessmentController::class, 'status'])->name('reassessstatus');
    Route::post('/requestass', [ReassessmentController::class, 'requestass'])->name('requestass');
    Route::get('/ddindex', [ReassessmentController::class, 'index'])->name('ddindex');
    Route::get('/ddvreassess/{id}/{flag}', [ReassessmentController::class, 'show']);
    Route::get('/ddindexsearch', [ReassessmentController::class, 'search'])->name('ddindexsearch');
    Route::get('/reassessappoint', [AppointmentController::class, 'reassessappoint'])->name('reassessappoint');
    Route::get('reassessappoint/aindex', [ReassessmentController::class, 'aindex'])->name('reassessappoint.aindex');
Route::post('change-board/{pwdpinfo}', [AppointmentController::class, 'changeBoard'])->name('appointment.changeBoard');
Route::post('change-district/{pwdpinfo}', [AppointmentController::class, 'changeDistrict'])->name('appointment.changeDistrict');
Route::post('get-boards-by-district-only', [AppointmentController::class, 'getBoardsByDistrictOnly']);
Route::post('get-divisions-by-province', [AppointmentController::class, 'getDivisionsByProvince']);
Route::post('get-bdistricts-by-division', [AppointmentController::class, 'getBdistrictsByDivision']);
    Route::get('reassa/indexcopy', [ReassessmentController::class, 'indexcopy'])->name('reassessappoint.indexcopy');

    // Usama Umer -
    Route::get('/reassessmentall', [ReassessmentController::class, 'reassessmentall'])->name('reassessmentall');
    Route::get('/reassessmentall1', [ReassessmentController::class, 'reassessmentall1'])->name('reassessmentall1');
    Route::get('/ddreassess/{id}/{flag}', [ReassessmentController::class, 'show5']);
    Route::get('/reassessall', [ReassessmentController::class, 'reassessall'])->name('reassessall');
    Route::get('/reassessall1', [ReassessmentController::class, 'reassessall1'])->name('reassessall1');
    Route::get('/ddreassessall/{id}/{flag}', [ReassessmentController::class, 'show2']);
    Route::post('/msoreassess/{id}', [ReassessmentController::class, 'show1']);
    // Route::get('/userUpdate/{id}',[PwdpinfoController::class, 'editcopy']);

    Route::patch('/indexcopy/{pwdpinfo}', [PwdpinfoController::class, 'updatecopy']);

    Route::post('/medicalreport/storecopy', [MedicalboardController::class, 'storecopy'])->name('medicalreport.storecopy');
    Route::get('medicalreport/mbindexcopy', [MedicalboardController::class, 'mbindexcopy'])->name('medicalreport.mbindexcopy');
    Route::get('assess/arindexcopy', [AssessmentreportboardController::class, 'arindexcopy'])->name('assessmentreport.arindexcopy');
    Route::get('/assess/ddstatincopy', [AssessmentreportboardController::class, 'ddstatincopy'])->name('assessreport.ddstatincopy');
    Route::post('/medicalreport/storecopy', [MedicalboardController::class, 'storecopy'])->name('medicalreport.storecopy');
    Route::get('medicalreport/mbindexcopy', [MedicalboardController::class, 'mbindexcopy'])->name('medicalreport.mbindexcopy');


    Route::get('assessmentreport/rshow/{id}', [AssessmentreportboardController::class, 'rshow'])->name('assessmentreport.rshow');
    Route::get('assessmentreport/reditverify/{pwdpinfo}', [AssessmentreportboardController::class, 'reditverify'])->name('assessmentreport.reditverify');
    Route::patch('assessmentreport/update1/{id}', [AssessmentreportboardController::class, 'update1'])->name('assessmentreport.update1');
    Route::get('medicalreport/create/{id}', [MedicalboardController::class, 'create'])->name('medicalreport.create');
    Route::get('medicalreport/createcopy/{id}', [MedicalboardController::class, 'createcopy'])->name('medicalreport.createcopy');


    Route::get('/editpacmrtype/{pwdpinfo}', [PACController::class, 'editpacmrtype'])->name('editpacmrtype');
    Route::post('/referotherpac', [PACController::class, 'referotherpac'])->name('referotherpac');
    Route::get('pacsolcs', [PACController::class, 'pacsolcs'])->name('pacsolcs');
    Route::get('/sortforcause', [MedicalboardController::class, 'sortforcause'])->name('sortforcause');
    Route::get('/ddpending', [DdController::class, 'showpending'])->name('ddpending');
});

Route::get('/ddoldl', [DdController::class, 'ddoldl'])->name('ddoldl');
Route::get('/sddoldl', [DdController::class, 'sddoldl'])->name('sddoldl');
Route::get('/bddoldl', [DdController::class, 'bddoldl'])->name('bddoldl');
Route::get('/ddold', [DdController::class, 'ddold'])->name('ddold');
Route::get('/sddold', [DdController::class, 'sddold'])->name('sddold');
Route::get('/bddold', [DdController::class, 'bddold'])->name('bddold');

Route::get('/notdisabledverification/{cnic}', [MaindashboardController::class, 'notdisabledverification'])->name('notdisabledverification');

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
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
    // Route::get('/clear-dashboard-cache', [DdController::class, 'clearDashboardCache'])->name('clear.dashboard.cache');

    Route::get('/divisiondashboard1', [DivisionController::class, 'dashboard1'])->name('divisiondashboard1');


    Route::get('/basicChanges', [HomeController::class, 'changingRequests'])->name('basicChanges');

    Route::get('/changings/{id}', [HomeController::class, 'changings']);

    Route::get('/approved/{id}/{flag}', [HomeController::class, 'approval']);
    Route::get('/updaterequest/print/{id}', [HomeController::class, 'updaterequestprint'])->name('updaterequestprint');


    Route::get('/userUpdate/{id}', [PwdpinfoController::class, 'editcopy'])->name('userUpdate');

    Route::patch('/indexcopy/{pwdpinfo}', [PwdpinfoController::class, 'updatecopy']);

    Route::get('/changing/{id}', [HomeController::class, 'changing'])->name('changing');

    Route::get('/appovedRequests', [PwdpinfoController::class, 'approved1'])->name('appovedRequests');
    Route::post('/getApprovedRequests', [PwdpinfoController::class, 'getApprovedRequests']);


    Route::get('/archivethq', function () {
        return view('THQ.olddata');
    });
    Route::post('/archivesavethq', [App\Http\Controllers\THQController::class, 'store']);
    Route::get('/thqcert', [THQController::class, 'thqindex']);
    Route::get('/archivethqs', [THQController::class, 'archivethqs']);
    Route::get('/thqentrye/{id}', [THQController::class, 'thqcertificatesentrye'])->name('thqentrye.show');
    Route::get('/showthqcert', [THQController::class, 'thqcertificateshow']);
    Route::get('/showthqcertmso', [THQController::class, 'thqcertificateshowmso'])->name('showthqcertmso');
    Route::get('/showthqbcert/{board}', [THQController::class, 'thqbcertificateshow'])->name('thqb.show');
    Route::get('/thqentry/{id}', [THQController::class, 'thqcertificatesentry'])->name('thqentry.show');
    Route::get('/thqentrymso/{id}', [THQController::class, 'thqcertificatesentrymso'])->name('thqentrymso.show');
    Route::post('/thqupdate/{id}', [THQController::class, 'update'])->name('thqupdate');
    Route::post('/thqsave', [THQController::class, 'thqentrysave'])->name('thqsave.show');
    Route::post('/thqsavemso', [THQController::class, 'thqentrysavemso'])->name('thqsavemso.show');
    Route::post('/archivesave1/{id}', [App\Http\Controllers\OlddataController::class, 'store1']);
    Route::get('/fetch-data', [THQController::class, 'fetchData']);

    Route::get('consultantdoc/spconsultantindex', [MedicalboardController::class, 'spoldfileshow'])->name('consultantdoc.spconsultantindex');

    Route::get('consultantdoc/spconsultantdistrict', [MedicalboardController::class, 'spconsultantdistrict'])->name('consultantdoc.spconsultantdistrict');

    Route::get('spconsultantmrar/{appointment}', [MedicalboardController::class, 'spconsultantmrar'])->name('spconsultantmrar');

    Route::post('spconsultantmrarupdate/{appointment}', [MedicalboardController::class, 'spoldfileupdatemrar'])->name('spconsultantmrarupdate');

    Route::post('/spoldsave/{id}', [App\Http\Controllers\ServiceProviderUsersController::class, 'spoldentrysave'])->name('spoldsave.show');

    Route::get('/serviceprovider/oldCertificateLive', [ServiceProviderUsersController::class, 'oldCertificateLive']);
    Route::get('/serviceprovider/livedCertificates', [ServiceProviderUsersController::class, 'livedCertificates']);
    Route::get('/serviceprovider/livedCertificatesList/{type}', [ServiceProviderUsersController::class, 'livedCertificatesList']);
    Route::post('/serviceprovider/check-pcrdp', [ServiceProviderUsersController::class, 'checkPCRDP'])->name('check-pcrdp');
    Route::post('/serviceprovider/check-Duplicate-pcrdp', [ServiceProviderUsersController::class, 'checkDuplicatePCRDP'])->name('check-Duplicate-pcrdp');

    Route::post('/serviceprovider/saveOldCertiData', [ServiceProviderUsersController::class, 'saveOldCertiData'])->name('saveOldCertiData');
    // uu
    Route::post('/updateOTPverify/{id}', [PwdpinfoController::class, 'updateOTPverify']);
    Route::post('/basicInformationChanges/{id}', [PwdpinfoController::class, 'basicInformationChanges']);
    Route::get('/basicInformationUpdate/{id}', [PwdpinfoController::class, 'basicInformationUpdate']);


    // Route::get('/userUpdate/{id}',[PwdpinfoController::class, 'editcopy']);

    Route::get('/educationupdate/{id}', [PwdpinfoController::class, 'eduupdate']);

    Route::get('/experienceupdate/{id}', [PwdpinfoController::class, 'expupdate']);

    Route::get('/medicalupdate/{id}', [PwdpinfoController::class, 'Medicalupdate']);

    Route::post('/updateeducation/{id}', [PwdpinfoController::class, 'updateeducation']);

    Route::post('/updatemedical/{id}', [PwdpinfoController::class, 'updatemedical']);

    Route::post('/updateexperience/{id}', [PwdpinfoController::class, 'updateexperience']);

    // Route::patch('/indexcopy/{pwdpinfo}', [PwdpinfoController::class, 'updatecopy']);


    Route::get('/requestDetails', [HomeController::class, 'requestsDetails']);



    Route::get('/bm', [App\Http\Controllers\BaitulmaalController::class, 'create'])->name('bm.create');
    Route::post('/bmsave', [App\Http\Controllers\BaitulmaalController::class, 'store']);
    Route::get('/bmshow', [App\Http\Controllers\BaitulmaalController::class, 'show']);
});

Route::namespace('App\Http\Controllers')->group(function () {
        Route::middleware(['auth:sanctum', 'verified'])->group(function () {
            Route::get('/nadra/future/sort', 'NadraController@sortfuturenadra');
            Route::get('/nadra/futuredata', 'NadraController@futurenadra');
            Route::get('/nadra/futureadate', 'NadraController@futureadate');
            Route::get('/nadra/old/sort', 'NadraController@sortoldnadra');
            Route::get('/nadra/olddata', 'NadraController@oldnadra');
            Route::get('/nadra/oldadate', 'NadraController@oldadate');
            Route::post('/get-adates-by-nadraboard', 'NadraController@adatebyboard');
            Route::post('/get-oldadates-by-nadraboard', 'NadraController@oldadatesbyboard');
            Route::get('/nadra/adatedata', 'NadraController@futureadatedata');
        });
    });

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    // muzamil
    Route::get('consultantdoc/consultanteditqabefore', [MedicalboardController::class, 'consultanteditqabefore']);
    Route::get('consultantdoc/consultantindexeditqabefore', [MedicalboardController::class, 'oldfileshoweditqabefore'])->name('consultantdoc.consultantindexeditqabefore');
    Route::get('consultantmrarudetailsbefore/{appointment}', [MedicalboardController::class, 'oldfileeditumrarbefore'])->name('consultantmrarudetailsbefore');
    Route::post('consultantmrareditupdatebefore/{appointment}', [MedicalboardController::class, 'oldfileeditupdatemrarbefore'])->name('consultantmrareditupdatebefore');

    Route::get('/tracking/{id}', [PwdpinfoController::class, 'tracking']);
    Route::get('/reassessreferalcase', [MedicalboardController::class, 'reassessReffer'])->name('medicalreport.reassesscase');
});

Route::middleware(['auth:sanctum', 'verified'])->get('consultantdoc/consultantdistrictcausesingle', function () {

    return view('/consultantdoc/consultantdistrictcausesingle');
});
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::post('consultantmrupdatesinlge/{appointment}', [MedicalboardController::class, 'oldfileupdatesingle'])->name('consultantmrupdatesingle');
    Route::get('consultantdoc/consultantcausesingle', [MedicalboardController::class, 'oldfilecausesingle'])->name('consultantdoc.consultantcausesingle');


    //updateinfo tracking
    //  Route

    Route::get('/tracking/{id}', [PwdpinfoController::class, 'tracking']);
    Route::post('medicalreport/referralstorecopy', [MedicalboardController::class, 'referralstorecopy'])->name('medicalreport.refarralstorecopy');

    Route::get('/thqdashboard', [App\Http\Controllers\THQController::class, 'thqswo'])->name('thqdashboard');



    Route::get('/thq', function () {

        return view('THQ.thqolddata');
    });
    Route::get('/thqmso', [App\Http\Controllers\THQController::class, 'create']);

    Route::post('/savethq', [App\Http\Controllers\THQController::class, 'storethq']);
    Route::post('/savethqmso', [App\Http\Controllers\THQController::class, 'storemso']);

    Route::get('/thqshow', [App\Http\Controllers\THQController::class, 'thqdata']);

    Route::get('/thqshow', [App\Http\Controllers\THQController::class, 'thqdata']);
    Route::get('/tabcerti/{id}', [App\Http\Controllers\THQController::class, 'tabcertiverify'])->name('tabcerti');
    Route::get('/thqverify/{id}', [App\Http\Controllers\THQController::class, 'thqverify'])->name('thqverify');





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
    Route::get('/districtstats', [MaindashboardController::class, 'districtstats'])->name('district.districtstats');
    Route::get('/assistiveDevicesCount', [MaindashboardController::class, 'assistiveDevicesCount'])->name('director.assistiveDevicesCount');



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
    Route::post('/enableupdateswoname/{id}', [DdenableController::class, 'updateswoname'])->name('enable.storeswoname');

    Route::get('/enableswo', [DdenableController::class, 'registeredapp'])->name('enable.registeredapp');
    Route::get('/enableswoverify/{id}', [DdenableController::class, 'swdenableverify']);
    Route::post('/storeswddata', [DdenableController::class, 'storeswddata'])->name('enable.storeswddata');
    Route::get('/enableswdverifiedlist', [DdenableController::class, 'swdverifylist']);
    Route::get('/enableswdrejectedlist', [DdenableController::class, 'swdrejectedlist']);
    Route::get('/swdverifieddetail/{id}', [DdenableController::class, 'swdverifieddetail']);
});

// route for appdata records
Route::middleware(['auth:sanctum', 'verified'])->group(function () {

    Route::get('/director/Appusers', [DdController::class, 'Appusers'])->name('Appusers');
    Route::get('/director/Appuserstest', [DdController::class, 'Appuserstest'])->name('Appuserstest');
    Route::get('/director/Appuserstats/{num}/{id}', [DdController::class, 'Appuserstats'])->name('director.Appuserstats');
    Route::post('/get-activity-by-appuser', [DdController::class, 'getappuseractivity']);

    Route::get('/director/AppPwdstats', [DdController::class, 'AppPwdstats'])->name('AppPwdstats');
    Route::get('/director/appdatapwdstats/{name}/{id}', [DdController::class, 'appdatapwdstats'])->name('director.appdatapwdstats');

    Route::get('/director/AppPwds', [DdController::class, 'AppPwds'])->name('AppPwds');
    Route::get('/director/appdatapwd/{name}/{id}', [DdController::class, 'appdatapwd'])->name('director.appdatapwd');

    Route::get('/director/updateinfostats', [DdController::class, 'updateinfostats'])->name('director.updateinfostats');
    Route::get('/director/updateinfofield/{name}/{id}', [DdController::class, 'updateinfofield'])->name('director.updateinfofield');
    Route::get('/director/updateinfofieldpwd/{type}/{name}/{id}', [DdController::class, 'updateinfofieldpwd'])->name('director.updateinfofieldpwd');
    // PMTScore in director stats
    Route::get('/director/stats/fittowork/pmtscore/{id}', [DdController::class, 'pmtScoreFitstats'])->name('pmtScoreFitstats');
    Route::get('/director/fittowork/pmtscore', [DdController::class, 'fitpmtscore'])->name('fitpmtscore');

    Route::get('director/pwds-without-pmt', [MaindashboardController::class, 'pwdsWithoutPMTScore'])->name('director.pwdsWithoutPMTScore');

    // Missing Fields Filled By DD
    Route::get('/dd/missingdata', [DdController::class, 'missingdata'])->name('dd.missingdata');
    Route::get('/dd/missingPriorityOne/{id?}', [DdController::class, 'missingPriorityOneData'])->name('dd.missingPriorityOne');
    Route::get('/dd/updateAllMissingData/{id?}/{board?}', [DdController::class, 'updateAllMissingFields'])->name('dd.updateAllMissingData');
    Route::post('/dd/updateAllMissingData/saveAllMissingData/{id?}', [DdController::class, 'saveAllMissingData'])->name('dd.updateAllMissingData');
    Route::get('/dd/idlepwdlist', [DdController::class, 'idlepwdlist'])->name('dd.idlepwdlist');

    Route::get('/dd/missingPriorityTwo/{id?}', [DdController::class, 'missingPriorityTwoData'])->name('dd.missingPriorityTwo');
    Route::get('/dd/updateAllMissingDataTwo/{id?}/{board?}', [DdController::class, 'updateAllMissingFieldsTwo'])->name('dd.updateAllMissingDataTwo');
    Route::post('/dd/updateAllMissingData/saveAllMissingDataTwo/{id?}', [DdController::class, 'saveAllMissingDataTwo'])->name('dd.updateAllMissingDataTwo');
    Route::get('assessmentreport/backToMSO', [AssessmentreportboardController::class, 'backToMSO'])->name('assessmentreport.backToMSO');
    Route::get('assessmentreport/thqbackToMSO', [AssessmentreportboardController::class, 'thqBackToMSO'])->name('assessmentreport.thqbackToMSO');
    Route::post('mso/file_forward_to_dd/{id}', [DdController::class, 'file_forward_to_dd'])->name('mso.file_forward_to_dd');
    Route::get('assessmentreport/msobackstatindex', [AssessmentreportboardController::class, 'msobackstatindex'])->name('assessmentreport.msobackstatindex');
    Route::post('dd/revert_back_to_mso/{id?}', [DdController::class, 'revert_back_to_mso'])->name('dd.revert_back_to_mso');
    // focal person
    Route::get('/focalperson/dashboard', [FocalPersonController::class, 'index'])->name('focalpersondashboard');
});
Route::get('/complaintfrom', [FocalPersonController::class, 'complaint'])->name('complaintfrom');
Route::post('/complaintStore', [FocalPersonController::class, 'complaintStore'])->name('complaintStore');
Route::get('/complaintStatus/{userId}', [FocalPersonController::class, 'complaintStatus'])->name('complaintStatus');


// Complaints-login
Route::get('/OpenComplaint', [ComplaintController::class, 'OpenComplaint'])->name('OpenComplaint');
Route::post('/StoreOpenComplaint', [ComplaintController::class, 'StoreOpenComplaint'])->name('StoreOpenComplaint');

// OTP
Route::get('/otp-dashboard', [OTPController::class, 'Otp']);
Route::get('/otp', [OTPController::class, 'openotp']);
Route::get('/otpsearch', [OTPController::class, 'otpsearch']);



// Employer
Route::get('/employer/signup', [EmployerController::class, 'signup']);
Route::post('/employer/signup/create', [EmployerController::class, 'create'])->name('employer.create');
Route::post('/get-subdepartment-by-department', [EmployerController::class, 'getsubdepartment']);
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    // Employer
    Route::get('/employer/dashboard', [EmployerController::class, 'dashboard'])->name('employer.dashboard');

    Route::get('/employer/complaint', [EmployerController::class, 'complaint'])->name('employer.complaint');
    Route::post('/employer/StoreComplaint', [EmployerController::class, 'StoreComplaint'])->name('employer.StoreComplaint');
    // 3%-Qouta
    Route::get('/ThreePercent', [ThreePercentController::class, 'ThreePercent']);
    Route::post('/get-pwdsubdepartments-by-pwddepartments', [ThreePercentController::class, 'getsubdepbydep']);
    Route::post('/JobQouta/store', [ThreePercentController::class, 'storejobquotas'])->name('JobQouta.store');
    Route::get('/ListThreePercent', [ThreePercentController::class, 'ListThreePercent']);
    Route::get('/threePercentPost/{id}', [ThreePercentController::class, 'threePercentPost']);
    Route::post('/get-pwds-by-cnic_pcrdp', [ThreePercentController::class, 'getpwdbycnicpcrdp']);
    Route::post('/qoutaFormPwd/store', [ThreePercentController::class, 'qoutaFormPwdStore'])->name('qoutaFormPwd.store');
    Route::get('/pwdqoutalist', [ThreePercentController::class, 'pwdqoutalist']);
    Route::get('/get-postnames', [ThreePercentController::class, 'getpostnames'])->name('get-postnames');
    Route::get('/editThreePercent/{id}', [ThreePercentController::class, 'editThreePercent'])->name('EditThreePercent');
    Route::put('/updateThreePercent/{id}', [ThreePercentController::class, 'updateThreePercent'])->name('updateThreePercent');
  

    Route::middleware(['auth'])->group(function () {
    // Enrollment Form
    Route::get('/DD/enrollment-form', [EnrollmentController::class, 'showForm'])->name('DD.enrollment.form');
    Route::post('/DD/enrollment-form/store', [EnrollmentController::class, 'store'])->name('DD.enrollment.store');
    Route::get('/DD/establishments', [EnrollmentController::class, 'index'])->name('DD.establishments.index');
    Route::get('/DD/establishment/{id}/edit', [EnrollmentController::class, 'edit'])->name('DD.establishment.edit');
    Route::put('/DD/establishment/{id}/update', [EnrollmentController::class, 'update'])->name('DD.establishment.update');
    Route::get('/DD/job-quota-dashboard', [EnrollmentController::class, 'ddJobQuotaDashboard'])->name('DD.jobquota.dashboard');
    Route::get('/DD/vip-pwd-applications', [EnrollmentController::class, 'vipPwdApplicationsList'])->name('DD.vip.applications.list');
    Route::post('/vip/assign-verifier', [EnrollmentController::class,'assignVerifier'])->name('vip.assignVerifier');   
    Route::get('/get-districts/{division_id}', [EnrollmentController::class, 'getDistricts'])->name('get.districts');
    Route::get('/get-tehsils/{district_id}', [EnrollmentController::class, 'getTehsils'])->name('get.tehsils');
    Route::get('/DD/vip-assigned-applications',[EnrollmentController::class, 'vipAssignedApplications'])->name('DD.vipAssignedApplications');

    });
    ////////////////////////////////////////////Baitulmaal Applications//DD/secretary routes///////////////////////////////////////////////////////////////

    Route::get('/bmindex', [
        BaitulmaalddController::class,
        'bmindex'
    ])->name('bmindex');

    Route::get('/showall', [
        App\Http\Controllers\BaitulmaalddController::class,
        'showall'
    ])->name('showform');

    Route::get('/ddverify/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'ddverify'
    ])->name('ddverify');
    Route::get('/ddverifymkb/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'ddverifymkb'
    ])->name('ddverifymkb');




    // Route::get ('/ddverifyforms', [App\Http\Controllers\BaitulmaalddController::class, 'ddverifyforms'])->name('ddverifyforms');

    // Route::get ('/ddnotverify', [App\Http\Controllers\BaitulmaalddController::class, 'ddnotverify'])->name('ddnotverify');

    Route::get('/saveddverify/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'saveddverify'
    ]);

    Route::get('/afterdeo', [
        App\Http\Controllers\BaitulmaalddController::class,
        'afterdeoverify'
    ])->name('afterdeo');




    //DEO routes




    Route::get('/deoshowall', [
        App\Http\Controllers\BaitulmaalddController::class,
        'deoshowall'
    ])->name('deoshowform');




    Route::post('/savedeoverify/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savedeoverify'
    ]);

    Route::get('/deoverify/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'deoverify'
    ])->name('deoverify');

    Route::get('cancellchecque/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'cancellchecque'
    ])->name('cancellchecque');

    Route::get('/printedforms', [
        App\Http\Controllers\BaitulmaalddController::class,
        'printedforms'
    ])->name('printedforms');

    Route::get('/uploadforms/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'uploadforms'
    ])->name('uploadforms');

    Route::get('/saveuploadforms/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'saveuploadforms'
    ])->name('saveuploadforms');

    Route::get('/deoreject', [
        App\Http\Controllers\BaitulmaalddController::class,
        'deoreject'
    ])->name('deoreject');

    Route::get('/deoaccept', [
        App\Http\Controllers\BaitulmaalddController::class,
        'deoaccept'
    ])->name('deoaccept');
    //ddshow details
    Route::get('/dddetail/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'dddetail'
    ])->name('dddetail');

    //Meeting Minutes

    Route::get('/addmeeting', [
        App\Http\Controllers\BaitulmaalddController::class,
        'addmeeting'
    ])->name('addmeeting');

    Route::get('/showmeeting/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'showmeeting'
    ])->name('showmeeting');

    Route::get('/uploadmeeting/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'uploadmeeting'
    ])->name('uploadmeeting');

    Route::post('/saveuploadmeeting/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'saveuploadmeeting'
    ]);




    Route::get('/meeting', [
        App\Http\Controllers\BaitulmaalddController::class,
        'cmeeting'
    ])->name('meeting');

    Route::post('/savemeeting', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savemeeting'
    ]);

    Route::post('/meetingprint', [
        App\Http\Controllers\BaitulmaalddController::class,
        'meetingprint'
    ])->name('meetingprint');
    Route::get('/ddbmdashboard', [BaitulmaalddController::class, 'ddview'])->name('ddapplicants');
    Route::get('/mkbapplications', [BaitulmaalddController::class, 'mkbview'])->name('mkbapplicants');
    Route::get('/mkbentries', [BaitulmaalddController::class, 'mkbshow'])->name('mkbshow');
    Route::get('/ddentries', [BaitulmaalddController::class, 'ddshow'])->name('ddshow');
    Route::get('/ddverifyentriesmkb', [BaitulmaalddController::class, 'ddverifyshowmkb'])->name('ddverifyshowmkb');
        Route::get('/ddverifyentries', [BaitulmaalddController::class, 'ddverifyshow'])->name('ddverifyshow');

    Route::get('/ddcomitteshow', [BaitulmaalddController::class, 'ddcomitteshow'])->name('ddcomitteshow');

    Route::get('/committeeverify', [BaitulmaalddController::class, 'ddpayment'])->name('committeeverify');
    Route::get('/payment', [BaitulmaalddController::class, 'checkcopy'])->name('payment');

    Route::get('/ddpayment', [BaitulmaalddController::class, 'ddpayment'])->name('ddpayment');
    Route::get('/savemember/{id}/{member}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savemember'
    ]);
    Route::get('/savemembermkb/{id}/{member}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savemembermkb'
    ]);
    Route::post('/savedeoddverify/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savedeoddverify'
    ]);
    Route::post('/saveuploadformsdd/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'saveuploadformsdd'
    ])->name('saveuploadformsdd');
    Route::get('/updatemember/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'updatemember'
    ])->name('updatemember');

    Route::get('/savetransfer/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savetransfer'
    ])->name('savetransfer');

    Route::get('/savedeletion/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savedeletion'
    ])->name('savedeletion');

    Route::delete('/deleteregform', [BaitulmaalddController::class, 'destroyregform'])->name('regform.destroy');


    Route::get('/saverejected/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'saverejected'
    ])->name('saverejected');

    Route::get('/savedeorejected/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savedeorejected'
    ])->name('savedeorejected');

    Route::get('/savecomrejected/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'savecomrejected'
    ])->name('savecomrejected');


    //Rejection routs
    Route::get('/ddrejectentriesmkb', [BaitulmaalddController::class, 'ddrejectshowmkb'])->name('ddrejectshowmkb');
    Route::get('/deorejectentries', [BaitulmaalddController::class, 'deorejectshow'])->name('deorejectshow');
    Route::get('/comrejectentries', [BaitulmaalddController::class, 'comrejectshow'])->name('comrejectshow');

    //DD role edit routes by fahad
    Route::get('/applicantinformation/{id}', [
        App\Http\Controllers\BaitulmaalddController::class,
        'applicantinformation'
    ])->name('applicantinformation');

    Route::get('/regform/{id}', [App\Http\Controllers\BaitulmaalddController::class, 'Edit'])->name('Edit');
    Route::post('/registration-form-update/{id}', [App\Http\Controllers\BaitulmaalddController::class, 'regformupdatecopy']);

    //DD fund reappropriation
    Route::get('/fundreappropriation', [BaitulmaalddController::class, 'fundreappropriation'])->name('fundreappropriation');
    Route::get('/acfundshowdetail/{id}', [App\Http\Controllers\BaitulmaalddController::class, 'acfundshowdetail'])->name('acfundshowdetail');
    Route::post('/storefundappropriation/{id}', [App\Http\Controllers\BaitulmaalddController::class, 'fundstore'])->name('store.fundappropriation');
    Route::get('/reappropriationlist', [BaitulmaalddController::class, 'reappropriationlist'])->name('reappropriationlist');
    // user tracking by cnic
    Route::post('/trackinguser', [BaitulmaalddController::class, 'trackingstatus'])->name('trackinguser');
    //ubl paymentshow
    Route::get('/ublpayment/{id}', [App\Http\Controllers\BaitulmaalddController::class, 'ublpaymentshow'])->name('ublpaymentshow');
});

////////////////////////////////////////Baitulmaal END////////////////////////////////////////////

// >=( Service Provider )=<
Route::middleware(['auth:sanctum', 'verified'])->group(function () {

    Route::resource('serviceproviderusers', ServiceProviderUsersController::class);

    Route::get('serviceprovider/center/{id}', [
        ServiceProviderUsersController::class,
        'serviceprovidercenter'
    ]);

    Route::post('store_center_serviceprovider', [
        ServiceProviderUsersController::class,
        'store_center_serviceprovider'
    ]);

    Route::post(
        '/get-serprocenters-by-serprodepartment',
        [ServiceProviderUsersController::class, 'getcenterbydepartmentserviceprovider']
    );

    Route::get('/serviceprovider/dashboard', [
        HomeController::class,
        'serviceproviderdashboard'
    ])->name('serviceprovider.dashboard');

    Route::get('/serviceprovider/baitulmaalfiller', [
        ServiceProviderUsersController::class,
        'baitulmaalfiller'
    ])->name('serviceprovider.baitulmaalfiller');

    Route::get('/serviceprovider/createbmuser', [
        ServiceProviderUsersController::class,
        'createbmuser'
    ]);
    Route::get('/againregistration/{id}', [App\Http\Controllers\ServiceProviderUsersController::class, 'againregister'])->name('againregister');


    Route::post('/serviceprovider/bmuserstore', [
        ServiceProviderUsersController::class,
        'bmuserstore'
    ]);

    Route::get('/serviceprovider/regcreate/{id}', [
        ServiceProviderUsersController::class,
        'serviceprovider_regcreate'
    ])->name('serviceprovider.regcreate');

    Route::get('/serviceprovider/rregcreate/{id}', [
        ServiceProviderUsersController::class,
        'serviceprovider_rregcreate'
    ])->name('serviceprovider.rregcreate');

    // Route::post('/serviceprovider/regsave', [ServiceProviderUsersController::class, 'serviceprovider_regsave']);

    Route::post('/serviceprovider/regsave', [
        ServiceProviderUsersController::class,
        'serviceprovider_regstore'
    ]);

    Route::post(
        'serviceprovider/get-divisions-by-province',
        [ServiceProviderUsersController::class, 'getDivision']
    );

    Route::post(
        'serviceprovider/get-districts-by-division',
        [ServiceProviderUsersController::class, 'getDistrict']
    );

    Route::post(
        'serviceprovider/get-tehsils-by-district',
        [ServiceProviderUsersController::class, 'getTehsil']
    );

    Route::get('/serviceprovider/dheerani', [ServiceProviderUsersController::class, 'dheerani']);
    Route::get('/serviceprovider/viewapplilist', [ServiceProviderUsersController::class, 'viewapplicantslist'])->name('serviceprovider.viewapplilist');
    Route::get('/serviceprovider/viewapplidetail/{id}', [ServiceProviderUsersController::class, 'viewapplicantsdetail']);


    Route::post('/serviceprovider/storecheck', [ServiceProviderUsersController::class, 'dheeranistorecheck'])->name('serviceprovider.storecheck');

    Route::post('/serviceprovider/storedheerani', [ServiceProviderUsersController::class, 'storedheeraniform'])->name('store.dheeraniform');


    Route::get('/get-tehsils', [ServiceProviderUsersController::class, 'gettehsils']);


    Route::get('/serviceprovider/bmuserstats', [ServiceProviderUsersController::class, 'bmuserstats'])->name('bmuserstats');
    Route::get('/serviceprovider/baitulmaalotplist', [ServiceProviderUsersController::class, 'baitulmaalotplist'])->name('baitulmaalotplist');
    //   pwd
    Route::get('/serviceprovider/pwdfiller', [ServiceProviderUsersController::class, 'pwdfiller']);
    Route::get('/serviceprovider/createpwduser', [ServiceProviderUsersController::class, 'createpwduser']);
    Route::POST('/serviceprovider/storepwduser', [ServiceProviderUsersController::class, 'storepwduser'])->name('serviceprovider.storepwduser');
    Route::get('/serviceprovider/createpwdpinfos/{id?}',  [ServiceProviderUsersController::class, 'createpwdpinfos'])->name('serviceprovider.createpwdpinfos');

    // 09/04/2025


    Route::post('/servicepwdbrowse', [ServiceProviderUsersController::class, 'sessionbrowse'])->name('servicepwdbrowse');
    Route::post('/servicepwddocimg', [ServiceProviderUsersController::class, 'sessionimg'])->name('servicepwddocimg');
    Route::post('/servicepwddoccnicf', [ServiceProviderUsersController::class, 'sessioncnicf'])->name('servicepwddoccnicf');
    Route::get('/serviceprovider/pwd-complain-stats/complaintShow/{type}/{userId}', [ServiceProviderUsersController::class, 'showComplaintData'])->name('serviceprovider.complaintShow');
    Route::post('/servicepwddoc', [ServiceProviderUsersController::class, 'session'])->name('servicepwddoc');
    Route::post('/serviceprovider/storepwdpinfos', [ServiceProviderUsersController::class, 'storepwdpinfos'])->name('serviceprovider.storepwdpinfos');
    Route::get('/serviceprovider/pwdpinfoslist', [ServiceProviderUsersController::class, 'pwdpinfoslist']);
    Route::get('/suserCertificate/{id}', [StatusController::class, 'suserCertificate'])->name('suserCertificate');
    Route::get('/serviceprovider/pwdregistercopy', [ServiceProviderUsersController::class, 'pwdregistercopy'])->name('serviceprovider.pwdregistercopy');
    Route::get('/serviceprovider/updatepwdlist', [ServiceProviderUsersController::class, 'updatepwdlist']);
    Route::get('/getassessmentreport/{id}', [ServiceProviderUsersController::class, 'getassessmentreportbyid']);

    Route::get('/serviceprovider/duplicateCertificatePwds', [ServiceProviderUsersController::class, 'duplicateCertificatePwds'])->name('duplicateCertificatePwds');
    Route::get('/serviceprovider/pwdsWithPcrdpFlag', [ServiceProviderUsersController::class, 'pwdsWithPcrdpFlag'])->name('serviceprovider.pwdsWithPcrdpFlag');
    Route::get('/serviceprovider/updatedPcrdpList', [ServiceProviderUsersController::class, 'updatedPcrdpList'])->name('serviceprovider.updatedPcrdpList');
    Route::get('/serviceprovider/duplicateCertificate/edit/{id}', [ServiceProviderUsersController::class, 'editDuplicateCertificate'])
        ->where('id', '.*')
        ->name('certificate.edit');

    Route::put('/serviceprovider/duplicateCertificate/update/{id}', [ServiceProviderUsersController::class, 'updateDuplicateCertificate'])->name('certificate.update1');


    Route::post(
        'serviceprovider/get-pwddivisions-by-province',
        [ServiceProviderUsersController::class, 'getpwdDivision']
    );

    Route::post(
        'serviceprovider/get-pwddistricts-by-division',
        [ServiceProviderUsersController::class, 'getpwdDistrict']
    );

    Route::post(
        'serviceprovider/get-pwdboard-by-district',
        [ServiceProviderUsersController::class, 'getpwdBoard']
    );

    Route::post('/serviceprovider/pwd-store-complain', [ServiceProviderUsersController::class, 'pwdstorecomplaint'])->name('serviceprovider.pwdstorecomplaint');
    Route::get('/serviceprovider/certificate/{id}', [ServiceProviderUsersController::class, 'pwdDetailView'])->name('pwdDetailView');
    Route::get('/serviceprovider/oldpwdregistered', [ServiceProviderUsersController::class, 'oldpwdregistered']);
    Route::get('/serviceprovider/oldpwdappointmentlist', [ServiceProviderUsersController::class, 'oldpwdappointmentlist']);
    Route::get('/serviceprovider/pwd-complain', [ServiceProviderUsersController::class, 'pwdcomplaint'])->name('serviceprovider.pwdcomplaint');
    Route::get('/serviceprovider/pwd-complain-stats', [ServiceProviderUsersController::class, 'pwdcomplaintstats'])->name('serviceprovider.pwdcomplaintstats');
    Route::get('/serviceprovider/updatepwdlist', [ServiceProviderUsersController::class, 'updatepwdlist']);
    Route::get('/director/stats/fittowork/pwdcount/{id}/{slider}', [DdController::class, 'showPWDsWithRespectToPMT'])->name('showPWDsWithRespectToPMT');
    Route::get('/serviceprovider/pwdregistercopy', [ServiceProviderUsersController::class, 'pwdregistercopy'])->name('serviceprovider.pwdregistercopy');
    Route::get('/serviceprovider/idlepwdlist', [ServiceProviderUsersController::class, 'idlepwdlist']);
    Route::get('/expire_appointment/{id}', [ServiceProviderUsersController::class, 'expire_appointment']);
    Route::get('/appointment_not_schedule/{id}', [ServiceProviderUsersController::class, 'appointment_not_schedule']);
    Route::get('/serviceprovider/softdel/{id}', [ServiceProviderUsersController::class, 'softdel']);
    Route::get('/dd/reappointment/{id}', [ServiceProviderUsersController::class, 'reappointment']);
    Route::get('/serviceprovider/otp-list-by-district/getOTPofPWDs', [ServiceProviderUsersController::class, 'getOTPofPWDs']);
    // drtc

    // DRTC
    Route::get('/serviceprovider/drtcrequestfiller', [ServiceProviderUsersController::class, 'drtcrequestfiller'])->name('serviceprovider.drtcrequestfiller');
    Route::get('/serviceprovider/createdrtcrequest', [ServiceProviderUsersController::class, 'createdrtcrequest'])->name('serviceprovider.createdrtcrequest');
    Route::post('/serviceprovider/DrtcServices', [ServiceProviderUsersController::class, 'drtcshow'])->name('serviceprovider.drtc.certificate');
    // #Enabled
    Route::get('/serviceprovider/enabledrequestfiller', [ServiceProviderUsersController::class, 'enabledrequestfiller'])->name('serviceprovider.enabledrequestfiller');
    Route::get('/serviceprovider/pcrdpcheck', [ServiceProviderUsersController::class, 'pcrdpcheck'])->name('pcrdp.check');
    Route::get('/serviceprovider/enabledrequestcreate/{id}', [ServiceProviderUsersController::class, 'enabledrequestcreate'])->name('serviceprovider.enabledrequestcreate');
    Route::post('/serviceprovider/enabledrequeststore/{id}', [ServiceProviderUsersController::class, 'enabledrequeststore'])->name('serviceprovider.enabledrequeststore');
    Route::get('/serviceprovider/enabledrequestsubmitted', [ServiceProviderUsersController::class, 'enabledrequestsubmitted'])->name('serviceprovider.enabledrequestsubmitted');
    // Complaint

    Route::get('/serviceprovider/bm-complain', [ServiceProviderUsersController::class, 'bmcomplaint'])->name('serviceprovider.bmcomplaint');
    Route::get('/serviceprovider/bm-complain-stats', [ServiceProviderUsersController::class, 'bmcomplaintstats'])->name('serviceprovider.bmcomplaintstats');
    Route::get('/serviceprovider/bmarchivelist', [ServiceProviderUsersController::class, 'bmarchivelist'])->name('serviceprovider.bmarchivelist');
    Route::post('/serviceprovider/bm-store-complain', [ServiceProviderUsersController::class, 'bmstorecomplaint'])->name('serviceprovider.bmstorecomplaint');
    Route::get('/serviceprovider/oldbmregistered', [ServiceProviderUsersController::class, 'oldbmregistered'])->name('serviceprovider.oldbmregistered');
    Route::get('/serviceprovider/oldregbmuser', [ServiceProviderUsersController::class, 'oldregbmuser']);
    Route::get('/serviceprovider/registercopy', [ServiceProviderUsersController::class, 'registercopy'])->name('serviceprovider.registercopy');

    Route::get('/bmcomplaint', [BaitulmaalddController::class, 'bmcomplaint'])->name('bmcomplaint');
    Route::get('/monthlyreport', [BaitulmaalddController::class, 'monthlyreport'])->name('monthlyreport');

    // Update Request
    Route::get('/serviceprovider/updateRequest', [ServiceProviderUsersController::class, 'updateRequest'])->name('serviceprovider.updateRequest');
    Route::get('/serviceprovider/updateRequest/updateCnic', [ServiceProviderUsersController::class, 'updateCnic'])->name('serviceprovider.updateCnic');
    Route::get('/serviceprovider/updateRequest/updatePcrdp', [ServiceProviderUsersController::class, 'updatePcrdp'])->name('serviceprovider.updatePcrdp');
    Route::get('/serviceprovider/updateRequest/updateCnicForm/{id}', [ServiceProviderUsersController::class, 'updateCnicForm'])->name('serviceprovider.updateCnicForm');
    Route::post('/serviceprovider/updateRequest/updateCnicFormStore/{id}', [ServiceProviderUsersController::class, 'updateCnicFormStore'])->name('serviceprovider.updateCnicFormStore');
    Route::get('/serviceprovider/cnicUser-list/{type}', [ServiceProviderUsersController::class, 'cnicUserList'])->name('serviceprovider.cnicUserList');
    //Temporary store Regform
    Route::get('/serviceprovider/registration-form/{id}', [ServiceProviderUsersController::class, 'regformupdate']);
    Route::post('/serviceprovider/registration-form-update/{id}', [ServiceProviderUsersController::class, 'regformupdatecopy']);
    Route::post('/serviceprovider/regsavetemp', [ServiceProviderUsersController::class, 'regsavetemp']);
    //
    Route::get('/unresolved-fit-to-work', [AssessmentreportboardController::class, 'unresolvedCasesFitToWork'])->name('unresolved-fit-to-work');
    Route::get('/resolved-fit-to-work', [AssessmentreportboardController::class, 'ResolvedCases'])->name('resolved-fit-to-work');
    Route::post('/fitToWorkUpdate', [AssessmentreportboardController::class, 'UpdateFitToWork']);
});
Route::get('/sprecord', [ServiceProviderUsersController::class, 'sprecord'])->name('sprecord');

// >=( Minister )=<

Route::get('/pwddashboard1', [AdministratorController::class, 'index1'])->name('director.maindashboard1');
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/minister/dashboard', [AdministratorController::class, 'ministerdashboard'])->name('minister.dashboard');

    Route::get('/minister/bmdashboard', [AdministratorController::class, 'bmdashboard'])->name('minister.bmdashboard');

    Route::get('/minister/mchdashboard', [AdministratorController::class, 'mchdashboard'])->name('minister.mchdashboard');

    Route::get('/minister/duadashboard', [AdministratorController::class, 'duadashboard'])->name('minister.duadashboard');

    Route::get('/minister/nashemandashboard', [AdministratorController::class, 'nashemandashboard'])->name('minister.nashemandashboard');

    Route::get('/minister/wccdashboard', [AdministratorController::class, 'wccdashboard'])->name('minister.wccdashboard');

    Route::get('/minister/drtcdashboard', [AdministratorController::class, 'drtcdashboard'])->name('minister.drtcdashboard');

    Route::get('/minister/sanatzardashboard', [AdministratorController::class, 'sanatzardashboard'])->name('minister.sanatzardashboard');

    Route::get('/minister/aafiatdashboard', [AdministratorController::class, 'aafiatdashboard'])->name('minister.aafiatdashboard');
});

// >=( CMS )=<
// Route::middleware(['auth:sanctum', 'verified'])->group(function () {
//     Route::post('/get-cms-subcategory-by-category', [FocalPersonController::class, 'get_cms_subcategory_by_category']);
// });


Route::post('/get-cms-subcategory-by-category', [FocalPersonController::class, 'get_cms_subcategory_by_category']);

// >=( Draft pwdpinfos )=<
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/draftuser', [PwdpinfoController::class, 'showDraft'])->name('showDraft');
    Route::post('/saveTodraft', [PwdpinfoController::class, 'saveTodraft'])->name('saveTodraft');
    Route::post('/draftedu', [PwdpinfoController::class, 'draftedu'])->name('draftedu');
    Route::post('/draftpwdpinfos', [PwdpinfoController::class, 'draftpwdpinfos'])->name('draftpwdpinfos');
});
Route::middleware(['allow.iframe.noauth'])->group(function () {
    // =( THQ )=<
    Route::get('thqassessmentreport/arindexthq', [AssessmentreportboardController::class, 'arindexthq'])->name('thqassessmentreport.arindexthq');
    Route::get('thqassessmentreport/editverifythq/{pwdpinfo}', [AssessmentreportboardController::class, 'editverifythq'])->name('thqassessmentreport.editverifythq');
    Route::patch('thqassessmentreport/updatethq/{id}', [AssessmentreportboardController::class, 'updatethq'])->name('thqassessmentreport.updatethq');
    Route::get('reappointment/reaindex', [AppointmentController::class, 'reaindex'])->name('reappointment.reaindex');
    Route::get('reassa/recreatecopy', [ReassessmentController::class, 'recreatecopy'])->name('reassessappoint.recreatecopy');
    Route::get('medicalreport/recreatecopy/{id}', [Reassessmentcontroller::class, 'recreatecopy'])->name('medicalreport.recreatecopy');
    Route::post('/medicalreport/restorecopy', [Reassessmentcontroller::class, 'restorecopy'])->name('medicalreport.restorecopy');
    Route::get('thqreassessmentreport/rearindexthq', [AssessmentreportboardController::class, 'rearindexthq'])->name('thqreassessmentreport.rearindexthq');

    // // Director - nasheman routes
    Route::get('/nasheman', [MaindashboardController::class, 'nasheman'])->name('nasheman');
    Route::get('/nasheman/details', [MaindashboardController::class, 'nashemanDetails'])->name('nasheman.details');
    Route::get('/totalrequests/{id}', [MaindashboardController::class, 'totalrequests'])->name('totalrequests');
    Route::get('/approvedrequests/{id}', [MaindashboardController::class, 'approvedrequests'])->name('approvedrequests');
    Route::get('/rejectedrequests/{id}', [MaindashboardController::class, 'rejectedrequests'])->name('rejectedrequests');
    Route::get('/pendingrequests/{id}', [MaindashboardController::class, 'pendingrequests'])->name('pendingrequests');
    Route::get('/certifiedrequests/{id}', [MaindashboardController::class, 'certifiedrequests'])->name('certifiedrequests');
    Route::get('/nashemancertificate/{id}', [MaindashboardController::class, 'nashemancerti'])->name('nashemancertificate');

    // Route::get('/inprocessrequests/{id}', [MaindashboardController::class, 'inprocessrequests'])->name('inprocessrequests');
    // Route::get('/certifiedrequests/{id}', [MaindashboardController::class, 'certifiedrequests'])->name('certifiedrequests');

    // Director - #enabled routes
    Route::get('/enabled', [MaindashboardController::class, 'enabled'])->name('enabled');
    Route::get('/totalenabledrequests/{id}', [MaindashboardController::class, 'totalenabledrequests'])->name('totalenabledrequests');
    Route::get('/approvedenabledrequests/{id}', [MaindashboardController::class, 'approvedenabledrequests'])->name('approvedenabledrequests');
    Route::get('/rejectedenabledrequests/{id}', [MaindashboardController::class, 'rejectedenabledrequests'])->name('rejectedenabledrequests');
    Route::get('/pendingenabledrequests/{id}', [MaindashboardController::class, 'pendingenabledrequests'])->name('pendingenabledrequests');

   // ==========================================
// DIRECTOR DASHBOARD ROUTES 
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Director - 3% job quota routes
    Route::get('/jobqouta-selection', function () {return view('frontside.jobqouta');})->name('jobqouta.selection');
    Route::get('/jobqouta', [MaindashboardController::class, 'jobqouta'])->name('jobqouta');
    Route::get('/totaljobqoutarequests/{id}', [MaindashboardController::class, 'totaljobqoutarequests'])->name('totaljobqoutarequests');
    Route::get('/approvedjobqoutarequests/{id}', [MaindashboardController::class, 'approvedjobqoutarequests'])->name('approvedjobqoutarequests');
    Route::get('/rejectedjobqoutarequests/{id}', [MaindashboardController::class, 'rejectedjobqoutarequests'])->name('rejectedjobqoutarequests');
    Route::get('/pendingjobqoutarequests/{id}', [MaindashboardController::class, 'pendingjobqoutarequests'])->name('pendingjobqoutarequests');
    // Director - 3% job quota PWDs list
    Route::get('/director/pwdsjobqouta/{depart}/{subdepart}', [MaindashboardController::class, 'pwdsjobqouta'])->name('director.pwdsjobqouta');

});
Route::middleware(['auth','role:JobQuotaAdmin|Directorpcrdp'])->group(function () {
        
      Route::get('/JobQuota/dashboard', [EnrollmentController::class, 'jobQuotaOverview'])->name('JobQuota.dashboard');
      
        Route::get('/JobQuota/all-establishments', [EnrollmentController::class, 'jobQuotaDashboardIndex'])->name('JobQuota.establishments.all');
        
        Route::get('/JobQuota/all-establishment/{id}/edit', [EnrollmentController::class, 'jobQuotaDashboardEdit'])->name('JobQuota.establishment.edit');
        
        Route::put('/JobQuota/all-establishment/{id}/update', [EnrollmentController::class, 'jobQuotaDashboardUpdate'])->name('JobQuota.establishment.update');
        
    });
    //dd complaints
    Route::get('/dd/dd-complain', [HomeController::class, 'ddComplaints'])->name('dd.ddcomplaint');
    Route::get('/dd/dd-complain-stats', [HomeController::class, 'ddComplaintStats'])->name('dd.ddcomplaintstats');
    Route::get('/dd/dd-complain-stats/complaintShow/{type}/{userId}', [HomeController::class, 'ddShowComplaintData'])->name('dd.complaintShow');
    Route::post('/dd/dd-store-complain', [HomeController::class, 'ddStoreComplaint'])->name('dd.ddstorecomplaint');

    //mso complaints
    Route::get('/mso/mso-complain', [AssessmentreportboardController::class, 'msoComplaints'])->name('mso.msocomplaint');
    Route::get('/mso/mso-complain-stats', [AssessmentreportboardController::class, 'msoComplaintStats'])->name('mso.msocomplaintstats');
    Route::get('/mso/mso-complain-stats/complaintShow/{type}/{userId}', [AssessmentreportboardController::class, 'msoShowComplaintData'])->name('mso.complaintShow');
    Route::post('/mso/mso-store-complain', [AssessmentreportboardController::class, 'msoStoreComplaint'])->name('mso.msostorecomplaint');
});

Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', RoleController::class);
    Route::resource('PWDSTAT', PWDSTATController::class);
    Route::resource('users', UserControlller::class);
    Route::get('get-all-schools', [UserControlller::class, 'getAllSchools']);
    Route::resource('usersreg', UserregController::class);
    Route::resource('user-registration', PwdpinfoController::class);
    Route::resource('appointment', AppointmentController::class);
    Route::resource('doctor-profile', DocregController::class);
    Route::resource('medicalreport', MedicalboardController::class, ['except' => 'create']);
    Route::resource('assessmentreport', AssessmentreportboardController::class, ['except' => 'create']);
    Route::resource('certificate', DcertificateController::class);
    Route::resource('dds', DdenableController::class);

    // BISP
    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        Route::get('/bisp/dashboard', [BispController::class, 'bispDashboard'])->name('bisp.dashboard');
        Route::get('/bisp/dashboard/pwdsWithoutPMT', [BispController::class, 'pwdsWithoutPMT'])->name('bisp.pwdsWithoutPMT');
    });
    //himmat card
    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        // Director Himmat Card Start
        Route::get('/director/himmatcard/fund', [FundController::class, 'fund']);
        Route::post('/director/himmatcard/addfund', [FundController::class, 'addfund']);
        Route::get('/director/himmatcard/pwdverified', [FundController::class, 'addfund']);
        Route::get('/director/himmatcard/verifier-assigned', [FundController::class, 'assignverifier']);
        Route::get('/director/himmatcard/pwdtopup', [FundController::class, 'pwdtopup']);
        Route::post('/director/himmatcard/directorApprovedTopUpPwds', [FundController::class, 'directorApprovedTopUpPwds']);
        Route::GET('/director/himmatcard/getHcbopRegistrations', [FundController::class, 'getHcbopRegistrations']);
        Route::post('/director/himmatcard/directorApprovedFundPwds', [FundController::class, 'directorApprovedFundPwds']);
        Route::get('/director/himmatcard/top_up/hc_accounts', [FundController::class, 'verifier_hc_accounts'])->name('director.verifier_hc_accounts');
        Route::get('/director/himmatcard/bvs_check_list', [FundController::class, 'bvs_check_list'])->name('director.himmatcard.bvs_check_list');
        Route::get('/director/himmatcard/bvs/hc_accounts', [FundController::class, 'verifier_hc_bvs_accounts'])->name('director.verifier_hc_bvs_accounts');
        Route::get('/director/himmatcard/expiry-dormancy', [FundController::class, 'expiryDormancyLogs'])->name('director.himmatcard.expiry_dormancy');
        Route::get('/director/himmatcard/block_update', [FundController::class, 'block_update'])->name('director.himmatcard.block_update');
        Route::post('/director/himmatcard/block_account', [FundController::class, 'block_account'])->name('director.himmatcard.block_account');
        Route::post('/director/himmatcard/update_account', [FundController::class, 'update_account'])->name('director.himmatcard.update_account');
        Route::get('/director/himmatcard/update_pwd_account', [FundController::class, 'update_pwd_account'])->name('director.himmatcard.update_pwd_account');
        Route::post('/director/dashboard/hc_accounts/save-account-details', [FundController::class, 'saveAccountDetails'])->name('director.saveAccountDetails');
        Route::get('/director/himmatcard/account-opening', [FundController::class, 'accountOpening'])->name('himmatcard.accountOpening');

        Route::post('/director/himmatcard/register-accounts', [FundController::class, 'registerAccounts'])->name('himmatcard.registerAccounts');
        Route::get('/director/himmatcard/pwdVerifiedByVerifier', [HimmatCardController::class, 'verifiedByverifier']);
        Route::get('/director/himmatcard/BopPushedPwds', [HimmatCardController::class, 'BopPushedPwds']);
        Route::get('/director/himmatcard/BopTopUpPwds', [HimmatCardController::class, 'BopTopUpPwds']);
        Route::get('/himmatcard/distributedcards', [HimmatCardController::class, 'distributedcards']);
        Route::get('/director/himmatcard/pwdVerifiedByVerifier/viewVerifierProgress/{id}', [HimmatCardController::class, 'viewVerifierProgress']);
        Route::get('/director/himmatcard/pwdVerifiedByVerifier/details', [HimmatCardController::class, 'details']);
        Route::get('/director/himmatcard/specialpwds', [HimmatCardController::class, 'specialpwds']);
        Route::get('/director/himmatcard/issuedpwdstats', [HimmatCardController::class, 'issuedpwdstats']);
        Route::get('/director/himmatcard/specialpwdsorts/{id}', [HimmatCardController::class, 'specialpwdsorts']);
        Route::get('/himmatcard/CMDashboard', [HimmatCardController::class, 'CMDashboard']);
        Route::get('/director/himmatcard/data_issues', [HimmatCardController::class, 'dataIssues']);
        Route::prefix('director/himmatcard')->group(function () {
            Route::get('/data_issues', [HimmatCardController::class, 'dataIssues']);
            Route::get('/data-issues-chart', [HimmatCardController::class, 'getDataIssuesChart']);
        });

        Route::get('/director/himmatcard/issuedpwdstats/export-issues-pwd-sheet', [HimmatCardController::class, 'issuesPwdSheet'])->name('director.issuesPwdSheet');

        Route::get('/director/verified-Vertification-Stats', [HimmatCardController::class, 'verifiedVerificationStats'])->name('director.verifiedVerificationStats');


        // Director Himmat Card End
        Route::get('/DD/assign-verifiers', [HimmatCardController::class, 'assignverifier']);
        Route::get('/DD/reassign-verifiers', [HimmatCardController::class, 'reassignverifier']);
        Route::post('/DD/verifier-assigned', [HimmatCardController::class, 'verifier_assigned']);
        Route::post('/DD/verifier-reassigned', [HimmatCardController::class, 'verifier_reassigned']);
        Route::get('/DD/himmatcard-stats', [HimmatCardController::class, 'himmatcardstats']);

        // Route::get('/DD/verified-applications',[HimmatCardController::class,'himmatcardstats']);
        Route::get('/DD/verifier-stats/{district}/{board?}', [HimmatCardController::class, 'verifier_stats']);
        Route::get('/DD/verified-applications/{district}/{type}/{board?}', [HimmatCardController::class, 'himmatcard_verified']);
        Route::get('/DD/verified-applications/{district}/{type}/{date}/{board?}', [HimmatCardController::class, 'himmatcard_verified_datewise']);
        Route::get('/DD/verify-detail/{id}', [HimmatCardController::class, 'verified_detail']);
        Route::post('/DD/ddapprove/{id}', [HimmatCardController::class, 'ddapprove']);
        Route::post('/DD/himmatcard-migrate', [HimmatCardController::class, 'migratepwd']);
        Route::post('/DD/verify', [HimmatCardController::class, 'ddverify']);
        Route::get('/himmatcard/update-info/{id}', [HimmatCardController::class, 'loadupdateinfo']);
        Route::get('/himmatcard/updateinformation/{id}/{approval}', [HimmatCardController::class, 'updateinfo']);
        Route::post('/DD/verifier-status/{id}', [HimmatCardController::class, 'updateverifierstatus']);
        Route::get('/DD/verified-pwds', [HimmatCardController::class, 'ddverifiedapplications']);
        Route::get("/DD/assistive-devices", [HimmatCardController::class, 'devicescount']);
        Route::get("/DD/assistivedevice/{id}", [HimmatCardController::class, 'devicesuserlist']);
        Route::get("/DD/himmatcard-missing-data", [HimmatCardController::class, 'missing_data']);
        Route::get("/DD/himmatcard-dummy-phoneno", [HimmatCardController::class, 'duplicate_phone']);
        Route::get("/DD/himmatcard-verifier-stats", [HimmatCardController::class, 'verifier_wise_stats']);
    });
    // HC Verifier
    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        Route::get('/verifier/dashboard', [VerifierController::class, 'dashboard']);
        Route::get('/himmatcard/bvs/hc_accounts', [VerifierController::class, 'verifier_hc_accounts'])->name('verifier.verifier_hc_accounts');
        Route::post('/verifier/dashboard/hc_accounts/save-account-details', [VerifierController::class, 'saveAccountDetails'])->name('verifier.saveAccountDetails');
        Route::post('/verifier/dashboard/hc_accounts/save-account-info', [VerifierController::class, 'saveAccountInfo'])->name('verifier.saveAccountInfo');
    });
});

Route::get('/SPEDCOMP', function () {
    return view('campofficer.spedCampofficer');
})->name('SPED.campofficer');
Route::get('/campofficer/himmatcard/bvs/pwds_complaints', [CampofficerController::class, 'pwdcomplaints'])->name('campofficer.pwdcomplaints');

//Camp officerf
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/campofficer/dashboard', [CampofficerController::class, 'dashboard']);
    // Route::get('/campofficer/himmatcard/bvs/hc_accounts', [CampofficerController::class, 'campofficer_hc_bvshimmatcard-verification_accounts'])->name('campofficer.campofficer_hc_bvs_accounts');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts', [CampofficerController::class, 'campofficer_hc_bvs_accounts'])->name('campofficer.campofficer_hc_bvs_accounts');
    Route::get('/campofficer/himmatcard/bvs/hc_accountsSPED', [SPEDcampController::class, 'campofficer_hc_bvs_accountsSPED'])->name('campofficer.campofficer_hc_bvs_accountsSPED');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_submitted', [CampofficerController::class, 'campofficer_hc_bvs_accounts_submitted'])->name(name: 'campofficer.campofficer_hc_bvs_accounts_submitted');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_submittedSPED', [SPEDcampController::class, 'campofficer_hc_bvs_accounts_submittedSPED'])->name(name: 'campofficer.campofficer_hc_bvs_accounts_submittedSPED');

    // Guardian Update Routes
    Route::get('/campofficer/guardian-update/{id}', [CampofficerController::class, 'guardianUpdateForm'])
        ->name('campofficer.guardian.update.form');

    Route::post('/campofficer/guardian-update/store', [CampofficerController::class, 'storeGuardianUpdate'])
        ->name('campofficer.guardian.update.store');
    Route::post('/campofficer/send-guardian-otp', [CampofficerController::class, 'sendGuardianOTP'])
        ->name('campofficer.sendGuardianOTP');

    // Verify OTP for Guardian
    Route::post('/campofficer/verify-guardian-otp', [CampofficerController::class, 'verifyGuardianOTP'])
        ->name('campofficer.verifyGuardianOTP');

    Route::get('/campofficer/himmatcard/bvs/hc_accounts_submitted', [CampofficerController::class, 'campofficer_hc_bvs_accounts_submitted'])->name('campofficer.campofficer_hc_bvs_accounts_submitted');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_submittedSPED', [SPEDcampController::class, 'campofficer_hc_bvs_accounts_submittedSPED'])->name('campofficer.campofficer_hc_bvs_accounts_submittedSPED');
    Route::post('/campofficer/bvs/update_status', [CampofficerController::class, 'update_bvs_status'])->name('campofficer.bvs.update_status');
    Route::get('/campofficer/updateBeneficiaryInfo/{type}/{pwdpinfos_id}', [CampofficerController::class, 'updateBeneficiaryInfo'])->name('campofficer.updateBeneficiaryInfo');

    Route::get('/campofficer/himmatcard/bvs/hc_accounts_issues', [CampofficerController::class, 'campofficer_hc_bvs_accounts_issues'])->name('campofficer.campofficer_hc_bvs_accounts_issues');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_issuesSPED', [SPEDcampController::class, 'campofficer_hc_bvs_accounts_issuesSPED'])->name('campofficer.campofficer_hc_bvs_accounts_issuesSPED');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_issues_submitted', [CampofficerController::class, 'campofficer_hc_bvs_accounts_issues_submitted'])->name('campofficer.campofficer_hc_bvs_accounts_issues_submitted');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_issues_submittedSPED', [SPEDcampController::class, 'campofficer_hc_bvs_accounts_issues_submittedSPED'])->name('campofficer.campofficer_hc_bvs_accounts_issues_submittedSPED');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_beneficiary_issues_submitted', [CampofficerController::class, 'beneficiary_issues_submitted'])->name('campofficer.campofficer_hc_accounts_beneficiary_issues_submitted');
    Route::get('/campofficer/himmatcard/bvs/hc_accounts_beneficiary_issues_submittedSPED', [SPEDcampController::class, 'beneficiary_issues_submittedSPED'])->name('campofficer.campofficer_hc_accounts_beneficiary_issues_submittedSPED');


    Route::get('/campofficer/himmatcard/bvs/pwds_outside_campofficer', [CampofficerController::class, 'pwds_outside_campofficer'])->name('campofficer.pwds_outside_campofficer');
    Route::get('/campofficer/himmatcard/bvs/pwds_outside_campofficerSPED', [SPEDcampController::class, 'pwds_outside_campofficerSPED'])->name('campofficer.pwds_outside_campofficerSPED');
    Route::post('/campofficer/himmatcard/withoutcamp/save-account-details', [CampofficerController::class, 'saveAccountDetails'])->name('campofficer.saveAccountDetails');
    Route::post('/campofficer/himmatcard/hc_accounts/save-beneficary-info', [CampofficerController::class, 'saveBeneficiaryInfo'])->name('campofficer.saveBeneficiaryInfo');
    Route::post('/campofficer/himmatcard/hc_accounts/save-beneficary-info-self', [CampofficerController::class, 'saveSelfBeneficiaryInfo'])->name('campofficer.saveSelfBeneficiaryInfo');
    Route::get('/campofficer/himmatcard/bvs/updateBeneficiaryInfo/{type}/{pwdpinfos_id}', [CampofficerController::class, 'updateBeneficiaryInfo'])->name('campofficer.updateBeneficiaryInfo');
    Route::get('/campofficer/himmatcard/bvs/changeSelfBeneficiary/{type}/{pwdpinfos_id}', [CampofficerController::class, 'changeSelfBeneficiary'])->name('campofficer.changeSelfBeneficiary');

    Route::get('/campofficer/himmatcard-transaction/batch01', [CampofficerController::class, 'batch01'])->name('campofficer.himmatcard-transaction-batch01');
    Route::get('/campofficer/himmatcard-transaction/batch01SPED', [SPEDcampController::class, 'batch01SPED'])->name('campofficer.himmatcard-transaction-batch01SPED');
    Route::get('/campofficer/himmatcard-transaction/batch02SPED', [SPEDcampController::class, 'batch02SPED'])->name('campofficer.himmatcard-transaction-batch02SPED');
    Route::get('/campofficer/himmatcard-transaction/blocked_pwds', [CampofficerController::class, 'blocked_pwds'])->name('campofficer.himmatcard-transaction-blocked_pwds');
    Route::get('/campofficer/himmatcard-transaction/blocked_pwdsSPED', [SPEDcampController::class, 'blocked_pwdsSPED'])->name('campofficer.himmatcard-transaction-blocked_pwdsSPED');
});

// AJAX endpoints for Districts and Tehsils (using unified function)
// These routes don't need authentication as they return master data
Route::get('/get-districts', [CampofficerController::class, 'getTehsilsByDistrict']);
Route::get('/get-tehsils/{districtId}', [CampofficerController::class, 'getTehsilsByDistrict']);
Route::get('/guardian/get-districts', [CampofficerController::class, 'getTehsilsByDistrict'])
    ->name('guardian.get-districts');
Route::get('/guardian/get-tehsils/{districtId}', [CampofficerController::class, 'getTehsilsByDistrict'])
    ->name('guardian.get-tehsils');


// new work 16/6/2025
// bvs changed


//     Route::get('/campofficer/bvs_changed', [CampofficerController::class, 'bvs_changed'])->name('campofficer.bvs_changed');
// Route::post('/campofficer/bvs/update-status', [CampofficerController::class, 'update_bvs_status'])->middleware('auth')->name('campofficer.bvs.update_status');


// >=(HC BOP)=<
Route::middleware(['auth:sanctum', 'verified', 'role:HCBOP'])->group(function () {
    Route::get('/HCBOP/dashboard', [HcBopController::class, 'showDashboard'])->name('HCBOP.dashboard');
    Route::get('/accountStats', [HcBopController::class, 'accountStats'])->name('HCBOP.dashboard');
    Route::get('/districtWiseAccountStats', [HcBopController::class, 'districtStats'])->name('HCBOP.districtWiseStats');
});

// >= (DATA GRID)
Route::get('/dataGrid/View', [DataGridController::class, 'ShowDataGrid']);
Route::get('/pwdData/{pwdpinfos_id}', [PdfController::class, 'getView']);


Route::get('/campofficer/cmpdash', [CampofficerController::class, 'campofficerdash']);

Route::get('/campofficer/cmp/tvc', [CampofficerController::class, 'tvcCommitee']);

Route::get('/campofficer/cmp/viewappli/{id}', [CampofficerController::class, 'cmpviewappli'])->name('campofficer.cmp_viewapplicantslist');

Route::get('/campofficer/cmp/appliverify/{id}/{mid}', [CampofficerController::class, 'cmpappliverify']);

Route::post('/campofficer/cmp/storetvcmeeting', [CampofficerController::class, 'tvcmeetingstore'])->name('store.tvcmeeting');

Route::post('/campofficer/cmp/storetvccommiteeverifi', [CampofficerController::class, 'storetvccommiteeverifi'])->name('store.tvccommiteeverifi');

Route::get('/generatepdf/{id}', [CampofficerController::class, 'generatepdf']);



Route::get('/campofficer/cmp/tvc/viewappli', [CampofficerController::class, 'tvcviewapplilist'])->name('campofficer.tvcviewapplilist');

Route::get('/campofficer/cmp/tvc/verifiedappli', [CampofficerController::class, 'verifiedappli'])->name('campofficer.verifiedappli');

Route::get('/campofficer/cmp/tvc/verifiedappliaftertvc', [CampofficerController::class, 'verifiedappliaftertvc'])->name('campofficer.verifiedappliaftertvc');
Route::get('/campofficer/cmp/tvc/rejectedappliaftertvc', [CampofficerController::class, 'rejectedappliaftertvc'])->name('campofficer.rejectedappliaftertvc');


Route::get('/campofficer/cmp/tvc/alreadynikkahappli', [CampofficerController::class, 'alreadynikkah'])->name('campofficer.alreadynikkah');


Route::get('/campofficer/cmp/tvc/notinterested', [CampofficerController::class, 'notinterested'])->name('campofficer.notinterested');

Route::get('/campofficer/cmp/tvc/noteligible', [CampofficerController::class, 'noteligible'])->name('campofficer.noteligible');

Route::get('/campofficer/cmp/tvc/releventperson', [CampofficerController::class, 'releventperson'])->name('campofficer.releventperson');




Route::get('/campofficer/cmp/verifyapplidetail/{id}', [CampofficerController::class, 'verifyapplidetail']);



Route::get('/tvcapplipdf/{id}', [CampofficerController::class, 'tvcapplipdf']);



Route::get('/campofficer/adwcdash', [ADWCController::class, 'adwcdashboard'])->name('campofficer.adwcdashboard');
Route::get('/campofficer/adwcddapplications', [ADWCController::class, 'adwcddapplications'])->name('campofficer.adwcddapplications');
Route::get('/campofficer/adwcassessmentform/{id}', [ADWCController::class, 'Assessmentform']);
Route::post('/submit-assessment/{id}', [ADWCController::class, 'assessmentstore'])->name('campofficer.adwcassessmentform');
// Accepted Applications
Route::get('/campofficer/acceptedapplications', [ADWCController::class, 'acceptedApplications'])->name('campofficer.adwcAcceptedApplications');

// Rejected Applications
Route::get('/campofficer/rejectedapplications', [ADWCController::class, 'rejectedApplications'])->name('campofficer.adwcRejectedApplications');


// ==================== DEPUTY DIRECTOR DASHBOARD ROUTES ====================

Route::get('/DD/ddDevice', [viewUserController::class, 'deviceForm'])->name(name: 'ddDevice');
Route::post('/DD/ddDevice/save', [viewUserController::class, 'saveDeviceCounts'])->name('ddDevice.save');

Route::get('/DD/wheelchairdashboard', [viewUserController::class, 'wheelchairdashboard'])->name('wheelchairdashboard');
Route::get('/DD/applicantDetails/{id}', [ViewUserController::class, 'applicantDetails'])->name('applicant.details');
Route::get('/DD/verifiedUser', [viewUserController::class, 'verified_User'])->name('verified_User');
Route::post('/applicant/{id}/action', [viewUserController::class, 'handleAction'])->name('applicant.action');
Route::post('/applicant/bulk-action', [ViewUserController::class, 'handleBulkAction'])->name('applicant.bulk.action');
Route::post('/applicant/mkb-action', [viewUserController::class, 'handleMkbMarkReceived'])->name('applicant.mkb.action');
Route::get('/DD/view_users', [viewUserController::class, 'viewUsers'])->name('viewUsers');
Route::post('/save-swd', [viewUserController::class, 'saveSWD'])->name('saveSWD');
Route::post('/DD/migrate-applicant', [viewUserController::class, 'migrateApplicant'])->name('migrateApplicant');
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/DD/assigned_applicants', [viewUserController::class, 'viewAssignedApplicants'])->name('assigned.applicants');
    Route::get('/DD/assigned_applicants/export', [viewUserController::class, 'exportAssignedApplicantsExcel'])->name('assigned.applicants.export');
});
Route::post('/DD/revert-swd', [viewUserController::class, 'revertSWD'])->name('revertSWD');
Route::get('/DD/dd_rejecetd', [viewUserController::class, 'dd_rejected'])->name('dd_rejected');


// updated details


Route::get('/DD/uptDetails', [viewUserController::class, 'uptDetails'])->name('uptDetails');
Route::get('/DD/update/{id}', [viewUserController::class, 'uptApplicantsDetails'])->name('DD.update');
Route::put('/DD/update/{id}', [viewUserController::class, 'updateApplicant'])->name('applicant.update');


// nac

Route::middleware(['auth'])->group(function () {
    Route::get('/DD/nac_dashboard', [viewUserController::class, 'nac_dashboard'])->name('nac_dashboard');
    Route::get('/DD/nac', [viewUserController::class, 'nac'])->name('nac');
    Route::get('/DD/dd_approved', [viewUserController::class, 'dd_approved'])->name('dd_approved');
    Route::get('/DD/nac/assessment/{id}', [viewUserController::class, 'nacAssessment'])->name('nac.assessment');
    Route::post('/DD/nac/submit', [viewUserController::class, 'nacSubmit'])->name('nac.submit');
    Route::get('/DD/nac/rejected-by-criteria', [viewUserController::class, 'nacRejectedByCriteria'])->name('nac.rejected_by_criteria');
    Route::get('/DD/nac/correctionrequired', [viewUserController::class, 'correctionrequired'])->name('nac.correctionrequired');
    Route::get('/DD/nac/referedTherapy', [viewUserController::class, 'referedTherapy'])->name('nac.referedTherapy');
    Route::get('/DD/nac/absentNAC', [viewUserController::class, 'absentNAC'])->name('nac.absentNAC');
    Route::get('/nac/meeting/{meetingNumber}', [viewUserController::class, 'showMeeting'])->name('nac.meeting');
});

// dwru

Route::get('/DD/dwruDashboard', [viewUserController::class, 'dwruDashboard'])->name('dwruDashboard');
Route::get('/DD/dwru', [viewUserController::class, 'dwru'])->name('dwru');
Route::post('/DD/dwru/submit', [viewUserController::class, 'dwruSubmit'])->name('dwru.submit');
Route::get('/DD/dwru/assessment/{id}', [viewUserController::class, 'dwruAssessment'])->name('dwru.assessment');
Route::get('/DD/nacApproved', [viewUserController::class, 'nacApproved'])->name('nacApproved');
Route::get('/DD/dwruRejectedCorrection', [viewUserController::class, 'dwruRejectedCorrection'])->name('dwruRejectedCorrection');
Route::get('/DD/dwruRejectedCriteria', [viewUserController::class, 'dwruRejectedCriteria'])->name('dwruRejectedCriteria');
Route::get('/DD/dwruMeeting/{meetingNumber}', [ViewUserController::class, 'dwruMeeting'])->name('dwruMeeting');

// scrunity

Route::get('/DD/scrtyDashboard', [viewUserController::class, 'scrtyDashboard'])->name('scrtyDashboard');
Route::get('/DD/scrty', [viewUserController::class, 'scrty'])->name('scrty');
Route::post('/DD/scrty/submit', [viewUserController::class, 'scrtySubmit'])->name('scrty.submit');
Route::get('/DD/scrtyRejectedCriteria', [viewUserController::class, 'scrtyRejectedCriteria'])->name('scrtyRejectedCriteria');
Route::get('/DD/scrtyCorrection', [viewUserController::class, 'scrtyCorrection'])->name('scrtyCorrection');
Route::get('/DD/absentScrty', [viewUserController::class, 'absentScrty'])->name('absentScrty');
Route::get('/DD/scrtyMeeting/{meetingNumber}', [ViewUserController::class, 'scrtyMeeting'])->name('scrtyMeeting');
Route::get('/DD/scrtyApproved', [viewUserController::class, 'scrtyApproved'])->name('scrtyApproved');

// device handovered cases

Route::get('/DD/forwarded_cases', [viewUserController::class, 'forwarded_cases'])->name('forwarded_cases');
Route::post('/upload-device-picture', [viewUserController::class, 'uploadDevicePicture'])->name('upload_device_picture');
Route::post('/update-device-status', [viewUserController::class, 'updateDeviceStatus'])->name('update_device_status');
Route::post('/upload-thumb-impression', [viewUserController::class, 'uploadThumbImpression'])->name('upload_thumb_impression');
Route::get('/DD/device_handover', [viewUserController::class, 'deviceHandover'])->name('device_handover');

// Vendor cases specific route
Route::get('/DD/vendor_cases', [viewUserController::class, 'vendor_cases'])->name('vendor_cases');
Route::post('/upload-device-picture', [viewUserController::class, 'uploadvendorDevicePicture'])->name('upload_device_picture');
Route::post('/upload-thumb-impression', [viewUserController::class, 'uploadvenderThumbImpression'])->name('upload_thumb_impression');
Route::post('/update-device-status', [viewUserController::class, 'updatevendorDeviceStatus'])->name('update_device_status');
Route::get('/DD/vendor-case-details/{applicantId}', [viewUserController::class, 'vendorCaseDetails'])->name('vendor.case.details');


// director crpd
//adwc dashoard in the director login (technical forward cases)

Route::get('/DD/adwc-dashboard-director', [viewUserController::class, 'adwcDashboardDirector'])->name('adwc.dashboard.director');
Route::get('/DD/tech-committee', [viewUserController::class, 'techCommittee'])->name('tech.committee');
Route::post('/DD/tech/submit', [viewUserController::class, 'techSubmit'])->name('tech.submit');
Route::get('/DD/dwrdirector_dwruu', [viewUserController::class, 'director_dwru'])->name('director_dwru')->middleware('auth');
Route::post('/DD/forward-case', [viewUserController::class, 'forwardCase'])->name('forward_case')->middleware('auth');
Route::post('/DD/forward-bulk-cases', [viewUserController::class, 'forwardBulkCases'])->name('forward_bulk_cases')->middleware('auth');
// Route::get('/DD/forwardedCases', [viewUserController::class, 'forwardedCases'])->name('forwardedCases')->middleware('auth');
Route::get('/DD/forwardedCases', [viewUserController::class, 'forwardedCases'])->name('forwardedCases')->middleware('auth');
Route::get('/DD/pending-cases', [viewUserController::class, 'pendingCases'])->name('pending_cases')->middleware('auth');

// division stats dashboard and breakdown

Route::get('/division-stats-dashboard', [viewUserController::class, 'divisionStatsDashboard'])->name('division.stats.dashboard');
Route::get('/district-stats/{metric}', [viewUserController::class, 'districtStats'])->name('district.stats');
Route::get('/applicant-list/{metric}/{districtId}', [viewUserController::class, 'applicantList'])->name('applicant.list');
// Route::get('/division-stats-dashboard', [viewUserController::class, 'divisionStatsDashboard'])->name('division.stats.dashboard');
Route::get('/alldashboard', function () {

    $user_division_id = Auth::user()->division;
    $division = DB::table('divisions')
        ->where('id', $user_division_id)
        ->value('name');

    return view('division.alldashboard', [
        'header' => '',
        'currentDivision' => $division
    ]);
})->name('alldashboard.dashboard');


Route::get('/deputy-director-stats-dashboard', [viewUserController::class, 'deputyDirectorStatsDashboard'])->name('deputy_director.stats.dashboard');
Route::get('/director-stats-dashboard', [viewUserController::class, 'directorStatsDashboard'])->name('director.stats.dashboard');
Route::get('/dd/himmat-distribution-stats', [viewUserController::class, 'getHimmatStats'])->name('dd.HCstats');

// public complaints

Route::get('/public-complaint', [FocalPersonController::class, 'publicComplaint'])->name('public.complaint');
Route::post('/public-complaint-store', [FocalPersonController::class, 'publicComplaintStore'])->name('public.complaint.store');

// ADWC COMPLAINT IN DD DASHBOARDS

Route::get('/ddComplaintADWC', [viewUserController::class, 'adwcComplaint'])->name('ddComplaintADWC');
Route::get('/complaints/{id}', [viewUserController::class, 'getComplaintDetails'])->name('complaints.details');
Route::get('/complaints/refresh', [viewUserController::class, 'refreshComplaints'])->name('complaints.refresh');

// ADWC COMPLAINT IN DIVISION DASHBOARDS

Route::get('/complaints/division', [DivisionController::class, 'divisionComplaint']);
Route::get('/complaints/division/{id}', [DivisionController::class, 'getComplaintDetails']);
Route::get('/complaints/division/refresh', [DivisionController::class, 'refreshComplaints']);
// MKB DD (legacy URLs → unified wheelchair dashboard / view_users; POST aliases share ViewUserController)
Route::get('/DD/mkbwheelchairdashboard', function () {
    return redirect()->route('wheelchairdashboard', ['type' => 'mkb']);
})->name('mkbwheelchairdashboard');
Route::get('/DD/mkb/view_users', function () {
    return redirect()->route('viewUsers', ['type' => 'mkb']);
})->name('mkb.viewUsers');
Route::post('/mkb/save-swd', [viewUserController::class, 'saveSWD'])->name('mkb.saveSWD');
Route::post('/DD/mkb/migrate-applicant', [viewUserController::class, 'migrateApplicantMkb'])->name('mkb.migrateApplicant');
Route::get('/DD/mkb-verified-cases', function () {
    return redirect()->route('verified_User', ['type' => 'mkb']);
})->name('mkb.verified.cases');

// crpd edit credentials
Route::get('/Director/edit-credentials', [UserControlller::class, 'editCredentials'])->name('Director.editcredentials');
Route::get('/Director/edit-user-credentials/{id}', [UserControlller::class, 'editUserCredentials'])->name('Director.editusercredentials');
Route::post('/Director/update-user-credentials/{id}', [UserControlller::class, 'updateUserCredentials'])->name('Director.updateusercredentials');
Route::get('/Director/get-boards-by-district', [UserControlller::class, 'getBoardsByDistrict'])->name('Director.getBoardsByDistrict');



// VMIS → DPMIS voluntary case receive
Route::post('/api/voluntary/submit', [\App\Http\Controllers\VoluntaryController::class, 'receive']);

// VMIS -> DPMIS voluntary case receive
Route::post('/api/voluntary/submit', [\App\Http\Controllers\VoluntaryController::class, 'receive']);

// Awareness Form Routes
Route::get('/DD/awareness-form', [AwarenessFormController::class, 'showAwarenessForm'])->name('awareness.form');
Route::post('/DD/save-awareness-form', [AwarenessFormController::class, 'storeAwarenessForm'])->name('saveAwarenessForm');

Route::middleware(['auth'])->group(function () {
    Route::get('/DD/anti-beggars-dashboard', [AwarenessFormController::class, 'antiBeggarsDashboard'])->name('dd.antiBeggars.dashboard');
    Route::get('/DD/beggars-list', [AwarenessFormController::class, 'beggarsListPlaceholder'])->name('dd.antiBeggars.list');

    // ─── Anti Beggars Registration ─────────────────────
    Route::get(
        '/dd/anti-beggars/registration-form',
        [AntiBeggarsController::class, 'create']
    )
        ->name('dd.antiBeggars.registrationForm');

    Route::post(
        '/dd/anti-beggars/registration-form',
        [AntiBeggarsController::class, 'store']
    )
        ->name('dd.antiBeggars.registrationForm.store');

    // Public Reports
    Route::get('/dd/anti-beggars/public-reports',                        [AntiBeggarsController::class, 'publicReportsList'])->name('dd.antiBeggars.publicReports.list');
    Route::post('/dd/anti-beggars/public-reports/{id}/claim',            [AntiBeggarsController::class, 'publicReportClaim'])->name('dd.antiBeggars.publicReports.claim');
    Route::post('/dd/anti-beggars/public-reports/{id}/field-response',   [AntiBeggarsController::class, 'publicReportFieldResponse'])->name('dd.antiBeggars.publicReports.fieldResponse');

    // Voluntary Cases — DD Approval
    Route::get('/dd/voluntary/pending',            [\App\Http\Controllers\VoluntaryController::class, 'pending'])->name('dd.voluntary.pending');
    Route::get('/dd/voluntary/approved',           [\App\Http\Controllers\VoluntaryController::class, 'approved'])->name('dd.voluntary.approved');
    Route::get('/dd/voluntary/rejected',           [\App\Http\Controllers\VoluntaryController::class, 'rejected'])->name('dd.voluntary.rejected');
    Route::get('/dd/voluntary/discharge',          [\App\Http\Controllers\VoluntaryController::class, 'discharge'])->name('dd.voluntary.discharge');
    Route::post('/dd/voluntary/{id}/approve',      [\App\Http\Controllers\VoluntaryController::class, 'approve'])->name('dd.voluntary.approve');
    Route::post('/dd/voluntary/{id}/reject',       [\App\Http\Controllers\VoluntaryController::class, 'reject'])->name('dd.voluntary.reject');
    Route::post('/dd/voluntary/{id}/approve-discharge', [\App\Http\Controllers\VoluntaryController::class, 'approveDischarge'])->name('dd.voluntary.approveDischarge');
    Route::post('/dd/voluntary/{id}/reject-discharge',  [\App\Http\Controllers\VoluntaryController::class, 'rejectDischarge'])->name('dd.voluntary.rejectDischarge');

    // Step 2: Capture
    Route::get('/dd/anti-beggars/captures',        [AntiBeggarsController::class, 'captureIndex'])->name('dd.antiBeggars.capture.index');
    Route::get('/dd/anti-beggars/captures/create', [AntiBeggarsController::class, 'captureCreate'])->name('dd.antiBeggars.capture.create');
    Route::post('/dd/anti-beggars/captures',       [AntiBeggarsController::class, 'captureStore'])->name('dd.antiBeggars.capture.store');
    Route::get('/dd/anti-beggars/captures/{id}',   [AntiBeggarsController::class, 'captureShow'])->name('dd.antiBeggars.capture.show');

    // Step 5: Handover
    Route::get('/dd/anti-beggars/handover/create', [AntiBeggarsController::class, 'handoverCreate'])->name('dd.antiBeggars.handover.create');
    Route::post('/dd/anti-beggars/handover',       [AntiBeggarsController::class, 'handoverStore'])->name('dd.antiBeggars.handover.store');
    Route::get('/dd/anti-beggars/handover/{id}',   [AntiBeggarsController::class, 'handoverShow'])->name('dd.antiBeggars.handover.show');

    // Step 6: Universal Form
    Route::get('/dd/anti-beggars/universal-form',            [AntiBeggarsController::class, 'universalFormIndex'])->name('dd.antiBeggars.universalForm.index');
    Route::get('/dd/anti-beggars/universal-form/create', [AntiBeggarsController::class, 'universalFormCreate'])->name('dd.antiBeggars.universalForm.create');
    Route::post('/dd/anti-beggars/universal-form',       [AntiBeggarsController::class, 'universalFormStore'])->name('dd.antiBeggars.universalForm.store');
    Route::get('/dd/anti-beggars/universal-form/{id}',   [AntiBeggarsController::class, 'universalFormShow'])->name('dd.antiBeggars.universalForm.show');

    // Step 7: Activities
    Route::get('/dd/anti-beggars/activities',        [AntiBeggarsController::class, 'activitiesIndex'])->name('dd.antiBeggars.activities.index');
    Route::get('/dd/anti-beggars/activities/create', [AntiBeggarsController::class, 'activitiesCreate'])->name('dd.antiBeggars.activities.create');
    Route::post('/dd/anti-beggars/activities',       [AntiBeggarsController::class, 'activitiesStore'])->name('dd.antiBeggars.activities.store');
    Route::get('/dd/anti-beggars/activities/{id}',   [AntiBeggarsController::class, 'activitiesShow'])->name('dd.antiBeggars.activities.show');

    // Step 9: Discharge
    Route::get('/dd/anti-beggars/discharge/create', [AntiBeggarsController::class, 'dischargeCreate'])->name('dd.antiBeggars.discharge.create');
    Route::post('/dd/anti-beggars/discharge',       [AntiBeggarsController::class, 'dischargeStore'])->name('dd.antiBeggars.discharge.store');
    Route::get('/dd/anti-beggars/discharge/{id}',   [AntiBeggarsController::class, 'dischargeShow'])->name('dd.antiBeggars.discharge.show');
});

// External API route for departments
Route::get('/api/departments', [AwarenessFormController::class, 'getDepartments'])->name('api.departments');

// capthca

Route::get('/captcha', [CaptchaController::class, 'generateCaptcha'])->name('captcha.generate');
Route::post('/captcha/validate', [CaptchaController::class, 'validateCaptcha'])->name('captcha.validate');
Route::get('/captcha/code', [CaptchaController::class, 'getCaptchaCode'])->name('captcha.code');

// iframe routes

Route::get('/stats-pie', [IframesController::class, 'statsPie'])->name('stats.pie');

    // AMM routes
    Route::prefix('director')->group(function () {
    Route::get('/amm-dashboard', [AMMController::class, 'dashboard'])->name('director.amm.dashboard');
    //Category Management 
    Route::get('/categories', [AMMController::class, 'cat_index'])->name('director.categories.index');
    Route::post('/categories', [AMMController::class, 'cat_store'])->name('director.categories.store');
    Route::delete('/categories/{id}', [AMMController::class, 'cat_destroy'])->name('director.categories.destroy');
    //Subcategory Management
    Route::get('/subcategories', [AMMController::class, 'subcat_index'])->name('director.subcategories.index');
    Route::post('/subcategories', [AMMController::class, 'subcat_store'])->name('director.subcategories.store');
    Route::delete('/subcategories/{id}', [AMMController::class, 'subcat_destroy'])->name('director.subcategories.destroy');
    Route::put('/subcategories/{id}', [AMMController::class, 'subcat_update'])
        ->name('director.subcategories.update');
});
    // challan routes
    Route::get('/challan/{id}', [AMMController::class, 'showChallan'])->name('challan.show');
    Route::post('/factors/update-picture', [AMMController::class, 'updatePicture'])->name('factors.updatePicture');
    // Payment Routes
    Route::get('/challan/{id}/payment', [AMMController::class, 'showPayment'])->name('challan.payment');
    Route::post('/challan/{id}/process-payment', [AMMController::class, 'processPayment'])->name('challan.processPayment');
    //challan verification routes
    Route::get('/challan-verification', [AMMController::class, 'showForm'])
    ->name('challan.verification');
    Route::post('/challan-verification', [AMMController::class, 'verify'])
    ->name('challan.verify');
    // certificate routes
    Route::get('/accessibility-certificate/{id}', [AMMController::class, 'showCertificate'])->name('certificate.show');
    Route::get('/reports-list', [AMMController::class, 'generatedReports'])
    ->name('director.amm.reports-list');
Route::get('/public-report/{id}', [AMMController::class, 'viewReport'])->name('public.report.show');
Route::get('/view-report/{id}', [AMMController::class, 'viewReport'])->name('director.amm.view-report');
    //Director Approval Routes
    Route::prefix('director/amm')->group(function () {
    Route::get('/pending-approvals', [AMMController::class, 'pendingApprovals'])
        ->name('director.amm.pending-approvals');
    Route::get('/case-details/{id}', [AMMController::class, 'caseDetails'])
        ->name('director.amm.case-details');
    Route::post('/approve-certificate/{id}', [AMMController::class, 'approveCertificate'])
        ->name('director.amm.approve-certificate');
    Route::post('/approve-challan/{id}', [AMMController::class, 'approveChallan'])
        ->name('director.amm.approve-challan');
    Route::post('/reject-case/{id}', [AMMController::class, 'rejectCase'])
        ->name('director.amm.reject-case');
          Route::get('/approved-cases', [AMMController::class, 'approvedCases'])
        ->name('director.amm.approved-cases');
          Route::get('/rejected-cases', [AMMController::class, 'rejectedCases'])
        ->name('director.amm.rejected-cases');
});
Route::middleware(['auth'])->group(function () {

    // ---- Dashboard page + tiles API ----
    Route::get('/sed-district', [Seddivisiondashboardcontroller::class, 'index'])
        ->name('sed.district.dashboard');

    Route::get('/api/sed-district/dashboard-data', [Seddivisiondashboardcontroller::class, 'data'])
        ->name('sed.district.api.data');

    Route::get('/api/sed-district/transaction1-data', [Seddivisiondashboardcontroller::class, 'transaction1'])
        ->name('sed.district.api.transaction1');
    Route::get('/deo/tranche-approvals', [Seddivisiondashboardcontroller::class, 'trancheApprovals'])
        ->name('deo.tranche.approvals');
    Route::post('/deo/tranche-approvals/action', [Seddivisiondashboardcontroller::class, 'trancheApprovalDeoAction'])
        ->name('deo.tranche.approvals.action');

    // ---- Dashboard ke tiles ke links (blade mein yahi names use hue hain) ----
    Route::prefix('sed-district')->name('sed.district.')->group(function () {

        Route::get('/already-hc',        [Seddivisiondashboardcontroller::class, 'alreadyHC'])->name('already_hc');
        Route::get('/bop-accounts',      [Seddivisiondashboardcontroller::class, 'divisionwisestats'])->name('bop_accounts');
        Route::get('/bop-issues',        [Seddivisiondashboardcontroller::class, 'bopIssuesdashboard'])->name('bop_issues');
        Route::get('/cnic-issues',       [Seddivisiondashboardcontroller::class, 'SPEDissuse'])->name('cnic_issues');
        Route::get('/cards',             [Seddivisiondashboardcontroller::class, 'SPEDCard'])->name('cards');
        Route::get('/breakdown',         [Seddivisiondashboardcontroller::class, 'distributedcardsSPED'])->name('breakdown');
   Route::get('/verifier-stat/{type}', [Seddivisiondashboardcontroller::class, 'verifierStatPage'])
    ->where('type', 'not_in_my_school|itself_not_eligible|died')
    ->name('verifier_stat');

        Route::get('/director/accounts',       [Seddivisiondashboardcontroller::class, 'accountstats'])->name('director_accounts');
        Route::get('/director/topup-list',     [Seddivisiondashboardcontroller::class, 'topupList'])->name('topup_list');
        Route::get('/director/topup-t2-list',  [Seddivisiondashboardcontroller::class, 'topupT2List'])->name('topup_t2_list');

        Route::get('/without-card-debit', [Seddivisiondashboardcontroller::class, 'withoutCardDebit'])->name('without_card_debit');
        Route::get('/successful-topup',   [Seddivisiondashboardcontroller::class, 'spedt1'])->name('successful_topup');
        Route::get('/debit',              [Seddivisiondashboardcontroller::class, 'SPEDDebit1b3'])->name('debit');

        // ---- Baqi reports (controller mein hain, abhi dashboard par link nahi) ----
        Route::get('/new-issues',          [Seddivisiondashboardcontroller::class, 'issuseSed'])->name('new_issues');
        Route::get('/bop-create',          [Seddivisiondashboardcontroller::class, 'bopcreate'])->name('bop_create');
        Route::get('/division-wise',       [Seddivisiondashboardcontroller::class, 'divisionwise'])->name('division_wise');
        Route::get('/new-division-wise',   [Seddivisiondashboardcontroller::class, 'newdivisionwise'])->name('new_division_wise');
        Route::get('/issues-division-wise',[Seddivisiondashboardcontroller::class, 'issuesspdivisionwise'])->name('issues_division_wise');
        Route::get('/district-wise-count', [Seddivisiondashboardcontroller::class, 'districtWiseCount'])->name('district_wise_count');
        Route::get('/in-himmat-card',      [Seddivisiondashboardcontroller::class, 'inHimmatCardList'])->name('in_himmat_card');

        // ---- POST / AJAX (school change) ----
        Route::get('/verifier/schools/search',    [Seddivisiondashboardcontroller::class, 'searchSchools'])->name('schools_search');
        Route::post('/verifier/update-school',    [Seddivisiondashboardcontroller::class, 'updateVerifierSchool'])->name('school_update');
    });
});
Route::middleware(['auth'])->group(function () {

    Route::get('/hc-eligible-applicants', function () {

        $service = new \App\Services\HcBopEligibleApplicantService();

        $applicants = $service->getEligibleApplicants();

        return view(
            'Himmatcard.HCBOP.hc_eligible_applicants',
            compact('applicants')
        );

    })->name('hc.eligible.applicants');


    Route::post(
        '/hc-eligible-applicants/create-submit',
        [HcBopController::class, 'SubmitApplicants']
    )->name('hc.eligible.create.submit');

        });
