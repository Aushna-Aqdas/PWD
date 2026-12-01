<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use Validator, Redirect, Response, File, DB, Auth;
use Illuminate\Support\Facades\Input;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Docform;
use App\Models\Docprofile;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Pwdpjob;
use App\Models\Pwdpfile;
use App\Models\Degreename;
use App\Models\Uniname;
use App\Models\Majorsub;
use App\Models\Grade;
use App\Models\Regdt;
use App\Models\Regd;
use App\Models\Regb;
use App\Models\Typeofd;
use App\Models\Natureofd;
use App\Models\Causeofd;
use App\Models\Assessmentreport;
use App\Models\Prothesis;
use App\Models\Mequip;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use App\Models\RDocform;
use App\Models\Reassessment;
use App\Models\RAssessmentreports;
// use App\Models\Role;
use Hash;
use App\Models\Pcrdpno;

use App\Models\Maindisability;
use App\Models\Disability;
use App\Models\Mequipment;
use App\Models\Mtreatment;
use App\Models\Nature;
use App\Models\Prosthesis;
use App\Models\Type;
use App\Models\Cause;
use App\Models\User;
use App\Models\Tevta_training;

use Illuminate\Http\Request;

class AssessmentreportboardController extends Controller
{
  public function pmt_certified_stats(Request $request)
  {
    $query1 = DB::table('pmt_certified_stats')->get();
    $districts = [];
    foreach ($query1 as $index => $district) {
      $districts[$index] = [
        'negative_scores' => $district->negative_scores,
        'score_between_0_and_26_99' => $district->score_between_0_and_26_99,
        'score_between_27_and_32_99' => $district->score_between_27_and_32_99,
        'score_between_33_and_37_99' => $district->score_between_33_and_37_99,
        'score_between_38_and_44_99' => $district->score_between_38_and_44_99,
        'score_greater_than_44_99' => $district->score_greater_than_44_99,
        'cnic_does_not_exist' => $district->cnic_does_not_exist,

        'notfit_negative_scores' => $district->notfit_negative_scores,
        'notfit_score_between_0_and_26_99' => $district->notfit_score_between_0_and_26_99,
        'notfit_score_between_27_and_32_99' => $district->notfit_score_between_27_and_32_99,
        'notfit_score_between_33_and_37_99' => $district->notfit_score_between_33_and_37_99,
        'notfit_score_between_38_and_44_99' => $district->notfit_score_between_38_and_44_99,
        'notfit_score_greater_than_44_99' => $district->notfit_score_greater_than_44_99,
        'notfit_cnic_does_not_exist' => $district->notfit_cnic_does_not_exist,


        'update_negative_scores' => $district->update_negative_scores,
        'update_score_between_0_and_26_99' => $district->update_score_between_0_and_26_99,
        'update_score_between_27_and_32_99' => $district->update_score_between_27_and_32_99,
        'update_score_between_33_and_37_99' => $district->update_score_between_33_and_37_99,
        'update_score_between_38_and_44_99' => $district->update_score_between_38_and_44_99,
        'update_score_greater_than_44_99' => $district->update_score_greater_than_44_99,
        'update_cnic_does_not_exist' => $district->update_cnic_does_not_exist,

        'DRTC_negative_scores' => $district->DRTC_negative_scores,
        'DRTC_score_between_0_and_26_99' => $district->DRTC_score_between_0_and_26_99,
        'DRTC_score_between_27_and_32_99' => $district->DRTC_score_between_27_and_32_99,
        'DRTC_score_between_33_and_37_99' => $district->DRTC_score_between_33_and_37_99,
        'DRTC_score_between_38_and_44_99' => $district->DRTC_score_between_38_and_44_99,
        'DRTC_score_greater_than_44_99' => $district->DRTC_score_greater_than_44_99,
        'DRTC_cnic_does_not_exist' => $district->DRTC_cnic_does_not_exist,

        'Bait_ul_Maal_negative_scores' => $district->Bait_ul_Maal_negative_scores,
        'Bait_ul_Maal_score_between_0_and_26_99' => $district->Bait_ul_Maal_score_between_0_and_26_99,
        'Bait_ul_Maal_score_between_27_and_32_99' => $district->Bait_ul_Maal_score_between_27_and_32_99,
        'Bait_ul_Maal_score_between_33_and_37_99' => $district->Bait_ul_Maal_score_between_33_and_37_99,
        'Bait_ul_Maal_score_between_38_and_44_99' => $district->Bait_ul_Maal_score_between_38_and_44_99,
        'Bait_ul_Maal_score_greater_than_44_99' => $district->Bait_ul_Maal_score_greater_than_44_99,
        'Bait_ul_Maal_cnic_does_not_exist' => $district->Bait_ul_Maal_cnic_does_not_exist,

        'HamQadam_negative_scores' => $district->HamQadam_negative_scores,
        'HamQadam_score_between_0_and_26_99' => $district->HamQadam_score_between_0_and_26_99,
        'HamQadam_score_between_27_and_32_99' => $district->HamQadam_score_between_27_and_32_99,
        'HamQadam_score_between_33_and_37_99' => $district->HamQadam_score_between_33_and_37_99,
        'HamQadam_score_between_38_and_44_99' => $district->HamQadam_score_between_38_and_44_99,
        'HamQadam_score_greater_than_44_99' => $district->HamQadam_score_greater_than_44_99,
        'HamQadam_cnic_does_not_exist' => $district->HamQadam_cnic_does_not_exist,

        'Zakat_negative_scores' => $district->Zakat_negative_scores,
        'Zakat_score_between_0_and_26_99' => $district->Zakat_score_between_0_and_26_99,
        'Zakat_score_between_27_and_32_99' => $district->Zakat_score_between_27_and_32_99,
        'Zakat_score_between_33_and_37_99' => $district->Zakat_score_between_33_and_37_99,
        'Zakat_score_between_38_and_44_99' => $district->Zakat_score_between_38_and_44_99,
        'Zakat_score_greater_than_44_99' => $district->Zakat_score_greater_than_44_99,
        'Zakat_cnic_does_not_exist' => $district->Zakat_cnic_does_not_exist,

        'kafalatprograme_negative_scores' => $district->kafalatprograme_negative_scores,
        'kafalatprograme_score_between_0_and_26_99' => $district->kafalatprograme_score_between_0_and_26_99,
        'kafalatprograme_score_between_27_and_32_99' => $district->kafalatprograme_score_between_27_and_32_99,
        'kafalatprograme_score_between_33_and_37_99' => $district->kafalatprograme_score_between_33_and_37_99,
        'kafalatprograme_score_between_38_and_44_99' => $district->kafalatprograme_score_between_38_and_44_99,
        'kafalatprograme_score_greater_than_44_99' => $district->kafalatprograme_score_greater_than_44_99,
        'kafalatprograme_cnic_does_not_exist' => $district->kafalatprograme_cnic_does_not_exist,

        'job_negative_scores' => $district->job_negative_scores,
        'job_score_between_0_and_26_99' => $district->job_score_between_0_and_26_99,
        'Job_score_between_27_and_32_99' => $district->Job_score_between_27_and_32_99,
        'Job_score_between_33_and_37_99' => $district->Job_score_between_33_and_37_99,
        'job_score_between_38_and_44_99' => $district->job_score_between_38_and_44_99,
        'job_score_greater_than_44_99' => $district->job_score_greater_than_44_99,
        'job_cnic_does_not_exist' => $district->job_cnic_does_not_exist,

        'elig_negative_scores' => $district->elig_negative_scores,
        'elig_score_between_0_and_26_99' => $district->elig_score_between_0_and_26_99,
        'elig_score_between_27_and_32_99' => $district->elig_score_between_27_and_32_99,
        'elig_score_between_33_and_37_99' => $district->elig_score_between_33_and_37_99,
        'elig_score_between_38_and_44_99' => $district->elig_score_between_38_and_44_99,
        'elig_score_greater_than_44_99' => $district->elig_score_greater_than_44_99,
        'elig_cnic_does_not_exist' => $district->elig_cnic_does_not_exist,

        'PWD_beneficiary_negative_scores' => $district->PWD_beneficiary_negative_scores,
        'PWD_beneficiary_score_between_0_and_26_99' => $district->PWD_beneficiary_score_between_0_and_26_99,
        'PWD_beneficiary_score_between_27_and_32_99' => $district->PWD_beneficiary_score_between_27_and_32_99,
        'PWD_beneficiary_score_between_33_and_37_99' => $district->PWD_beneficiary_score_between_33_and_37_99,
        'PWD_beneficiary_score_between_38_and_44_99' => $district->PWD_beneficiary_score_between_38_and_44_99,
        'PWD_beneficiary_score_greater_than_44_99' => $district->PWD_beneficiary_score_greater_than_44_99,

        'female_elig_negative_scores' => $district->Female_elig_negative_scores,
        'female_elig_score_between_0_and_26_99' => $district->Female_elig_score_between_0_and_26_99,
        'female_elig_score_between_27_and_32_99' => $district->Female_elig_score_between_27_and_32_99,
        'female_elig_score_between_33_and_37_99' => $district->Female_elig_score_between_33_and_37_99,
        'female_elig_score_between_38_and_44_99' => $district->Female_elig_score_between_38_and_44_99,
        'female_elig_score_greater_than_44_99' => $district->Female_elig_score_greater_than_44_99,
        'female_elig_cnic_does_not_exist' => $district->Female_elig_cnic_does_not_exist,

        'verification_negative_scores' => $district->verification_negative_scores,
        'verification_score_between_0_and_26_99' => $district->verification_score_between_0_and_26_99,
        'verification_score_between_27_and_32_99' => $district->verification_score_between_27_and_32_99,
        'verification_score_between_33_and_37_99' => $district->verification_score_between_33_and_37_99,
        'verification_score_between_38_and_44_99' => $district->verification_score_between_38_and_44_99,
        'verification_score_greater_than_44_99' => $district->verification_score_greater_than_44_99,
        'verification_score_less_than_37_99' => $district->verification_score_less_than_37_99,
      ];
    }
    return response()->json(array_values($districts));
  }
  public function pwd_inauguration_reg_up_board_district(Request $request)
  {
    $query1 = DB::table('inauguration_reg_up_district')->get();
    $query2 = DB::table('inauguration_reg_up_board')->get();
    $districts = [];

    foreach ($query1 as $district) {
      $districts[$district->district_id] = [
        'dis_district_name' => $district->district_name,
        'dis_district_id' => $district->district_id,
        'dis_public_application' => $district->public_application,
        'dis_serviceprovider_application' => $district->serviceprovider_application,
        'dis_inprocess_pwd' => $district->inprocess_pwd,
        'dis_certified_pwd' => $district->certified_pwd,
        'dis_t_update' => $district->t_update,
        'dis_a_update' => $district->a_update,
        'dis_r_update' => $district->r_update,
        'dis_n_update' => $district->n_update,
        'boards' => []
      ];
    }
    foreach ($query2 as $board) {
      if (isset($districts[$board->district_id])) {
        $districts[$board->district_id]['boards'][] = [
          'mboard_name' => $board->mboard_name,
          'public_application' => $board->public_application,
          'serviceprovider_application' => $board->serviceprovider_application,
          'inprocess_pwd' => $board->inprocess_pwd,
          'certified_pwd' => $board->certified_pwd,
          't_update' => $board->t_update,
          'a_update' => $board->a_update,
          'r_update' => $board->r_update,
          'n_update' => $board->n_update
        ];
      }
    }

    return response()->json(array_values($districts));
  }
  public function pwd_himmatcard_stats_percent(Request $request) {}
  public function pwd_himmatcard_stats_board_district(Request $request)
  {

    $query1 = DB::table('pmt_certified_stats_district')->get();
    $query2 = DB::table('pmt_certified_stats_board')->get();
    $districts = [];

    foreach ($query1 as $district) {
      $districts[$district->district_id] = [

        'dis_district_id'               => $district->district_id,
        'dis_district_name'             => $district->district_name,
        'dis_negative_scores'           => $district->negative_scores,
        'dis_score_between_0_and_26_99' => $district->score_between_0_and_26_99,
        'dis_score_between_27_and_32_99' => $district->score_between_27_and_32_99,
        'dis_score_between_33_and_37_99' => $district->score_between_33_and_37_99,
        'dis_score_between_38_and_44_99' => $district->score_between_38_and_44_99,
        'dis_score_greater_than_44_99' => $district->score_greater_than_44_99,
        'dis_score_less_than_37_99' => $district->score_less_than_37_99,
        'dis_cnic_does_not_exist' => $district->cnic_does_not_exist,
        'dis_notfit_negative_scores' => $district->notfit_negative_scores,
        'dis_notfit_score_between_0_and_26_99' => $district->notfit_score_between_0_and_26_99,
        'dis_notfit_score_between_27_and_32_99' => $district->notfit_score_between_27_and_32_99,
        'dis_notfit_score_between_33_and_37_99' => $district->notfit_score_between_33_and_37_99,
        'dis_notfit_score_between_38_and_44_99' => $district->notfit_score_between_38_and_44_99,
        'dis_notfit_score_greater_than_44_99' => $district->notfit_score_greater_than_44_99,
        'dis_notfit_score_less_than_37_99' => $district->notfit_score_less_than_37_99,
        'dis_notfit_cnic_does_not_exist' => $district->notfit_cnic_does_not_exist,
        'dis_update_negative_scores' => $district->update_negative_scores,
        'dis_update_score_between_0_and_26_99' => $district->update_score_between_0_and_26_99,
        'dis_update_score_between_27_and_32_99' => $district->update_score_between_27_and_32_99,
        'dis_update_score_between_33_and_37_99' => $district->update_score_between_33_and_37_99,
        'dis_update_score_between_38_and_44_99' => $district->update_score_between_38_and_44_99,
        'dis_update_score_greater_than_44_99' => $district->update_score_greater_than_44_99,
        'dis_update_score_less_than_37_99' => $district->update_score_less_than_37_99,
        'dis_update_cnic_does_not_exist' => $district->update_cnic_does_not_exist,
        'dis_DRTC_negative_scores' => $district->DRTC_negative_scores,
        'dis_DRTC_score_between_0_and_26_99' => $district->DRTC_score_between_0_and_26_99,
        'dis_DRTC_score_between_27_and_32_99' => $district->DRTC_score_between_27_and_32_99,
        'dis_DRTC_score_between_33_and_37_99' => $district->DRTC_score_between_33_and_37_99,
        'dis_DRTC_score_between_38_and_44_99' => $district->DRTC_score_between_38_and_44_99,
        'dis_DRTC_score_greater_than_44_99' => $district->DRTC_score_greater_than_44_99,
        'dis_DRTC_cnic_does_not_exist' => $district->DRTC_cnic_does_not_exist,
        'dis_Bait_ul_Maal_negative_scores' => $district->Bait_ul_Maal_negative_scores,
        'dis_Bait_ul_Maal_score_between_0_and_26_99' => $district->Bait_ul_Maal_score_between_0_and_26_99,
        'dis_Bait_ul_Maal_score_between_27_and_32_99' => $district->Bait_ul_Maal_score_between_27_and_32_99,
        'dis_Bait_ul_Maal_score_between_33_and_37_99' => $district->Bait_ul_Maal_score_between_33_and_37_99,
        'dis_Bait_ul_Maal_score_between_38_and_44_99' => $district->Bait_ul_Maal_score_between_38_and_44_99,
        'dis_Bait_ul_Maal_score_greater_than_44_99' => $district->Bait_ul_Maal_score_greater_than_44_99,
        'dis_Bait_ul_Maal_score_greater_than_44_99' => $district->Bait_ul_Maal_score_greater_than_44_99,
        'dis_Bait_ul_Maal_cnic_does_not_exist' => $district->Bait_ul_Maal_cnic_does_not_exist,
        'dis_HamQadam_negative_scores' => $district->HamQadam_negative_scores,
        'dis_HamQadam_score_between_0_and_26_99' => $district->HamQadam_score_between_0_and_26_99,
        'dis_HamQadam_score_between_27_and_32_99' => $district->HamQadam_score_between_27_and_32_99,
        'dis_HamQadam_score_between_33_and_37_99' => $district->HamQadam_score_between_33_and_37_99,
        'dis_HamQadam_score_between_38_and_44_99' => $district->HamQadam_score_between_38_and_44_99,
        'dis_HamQadam_score_greater_than_44_99' => $district->HamQadam_score_greater_than_44_99,
        'dis_HamQadam_score_less_than_37_99' => $district->HamQadam_score_less_than_37_99,
        'dis_HamQadam_cnic_does_not_exist' => $district->HamQadam_cnic_does_not_exist,
        'dis_Zakat_negative_scores' => $district->Zakat_negative_scores,
        'dis_Zakat_score_between_0_and_26_99' => $district->Zakat_score_between_0_and_26_99,
        'dis_Zakat_score_between_27_and_32_99' => $district->Zakat_score_between_27_and_32_99,
        'dis_Zakat_score_between_33_and_37_99' => $district->Zakat_score_between_33_and_37_99,
        'dis_Zakat_score_between_38_and_44_99' => $district->Zakat_score_between_38_and_44_99,
        'dis_Zakat_score_greater_than_44_99' => $district->Zakat_score_greater_than_44_99,
        'dis_Zakat_score_less_than_37_99' => $district->Zakat_score_less_than_37_99,
        'dis_Zakat_cnic_does_not_exist' => $district->Zakat_cnic_does_not_exist,
        'dis_kafalatprograme_negative_scores' => $district->kafalatprograme_negative_scores,
        'dis_kafalatprograme_score_between_0_and_26_99' => $district->kafalatprograme_score_between_0_and_26_99,
        'dis_kafalatprograme_score_between_27_and_32_99' => $district->kafalatprograme_score_between_27_and_32_99,
        'dis_kafalatprograme_score_between_33_and_37_99' => $district->kafalatprograme_score_between_33_and_37_99,
        'dis_kafalatprograme_score_between_38_and_44_99' => $district->kafalatprograme_score_between_38_and_44_99,
        'dis_kafalatprograme_score_greater_than_44_99' => $district->kafalatprograme_score_greater_than_44_99,
        'dis_kafalatprograme_score_less_than_37_99' => $district->kafalatprograme_score_less_than_37_99,
        'dis_kafalatprograme_cnic_does_not_exist' => $district->kafalatprograme_cnic_does_not_exist,
        'dis_job_negative_scores' => $district->job_negative_scores,
        'dis_job_score_between_0_and_26_99' => $district->job_score_between_0_and_26_99,
        'dis_Job_score_between_27_and_32_99' => $district->Job_score_between_27_and_32_99,
        'dis_Job_score_between_33_and_37_99' => $district->Job_score_between_33_and_37_99,
        'dis_job_score_between_38_and_44_99' => $district->job_score_between_38_and_44_99,
        'dis_job_score_greater_than_44_99' => $district->job_score_greater_than_44_99,
        'dis_job_score_less_than_37_99' => $district->job_score_less_than_37_99,
        'dis_job_cnic_does_not_exist' => $district->job_cnic_does_not_exist,
        'dis_elig_negative_scores' => $district->elig_negative_scores,
        'dis_elig_score_between_0_and_26_99' => $district->elig_score_between_0_and_26_99,
        'dis_elig_score_between_27_and_32_99' => $district->elig_score_between_27_and_32_99,
        'dis_elig_score_between_33_and_37_99' => $district->elig_score_between_33_and_37_99,
        'dis_elig_score_between_38_and_44_99' => $district->elig_score_between_38_and_44_99,
        'dis_elig_score_greater_than_44_99' => $district->elig_score_greater_than_44_99,
        'dis_elig_score_less_than_37_99' => $district->elig_score_less_than_37_99,
        'dis_elig_cnic_does_not_exist' => $district->elig_cnic_does_not_exist,
        'dis_verify_negative_scores' => $district->verify_negative_scores,
        'dis_female_elig_negative_scores' => $district->Female_elig_negative_scores,
        'dis_female_elig_score_between_0_and_26_99' => $district->Female_elig_score_between_0_and_26_99,
        'dis_female_elig_score_between_27_and_32_99' => $district->Female_elig_score_between_27_and_32_99,
        'dis_female_elig_score_between_33_and_37_99' => $district->Female_elig_score_between_33_and_37_99,
        'dis_female_elig_score_between_38_and_44_99' => $district->Female_elig_score_between_38_and_44_99,
        'dis_female_elig_score_greater_than_44_99' => $district->Female_elig_score_greater_than_44_99,
        'dis_female_elig_score_less_than_37_99' => $district->Female_elig_score_less_than_37_99,
        'dis_female_elig_cnic_does_not_exist' => $district->Female_elig_cnic_does_not_exist,
        'dis_verify_negative_scores' => $district->verification_negative_scores,
        'dis_verify_score_between_0_and_26_99' => $district->verification_score_between_0_and_26_99,
        'dis_verify_score_between_27_and_32_99' => $district->verification_score_between_27_and_32_99,
        'dis_verify_score_between_33_and_37_99' => $district->verification_score_between_33_and_37_99,
        'dis_verify_score_between_38_and_44_99' => $district->verification_score_between_38_and_44_99,
        'dis_verify_score_greater_than_44_99' => $district->verification_score_greater_than_44_99,
        'dis_verify_score_less_than_37_99' => $district->verification_score_less_than_37_99,

        'dis_beneficiary_negative_scores' => $district->PWD_beneficiary_negative_scores,
        'dis_beneficiary_score_between_0_and_26_99' => $district->PWD_beneficiary_score_between_0_and_26_99,
        'dis_beneficiary_score_between_27_and_32_99' => $district->PWD_beneficiary_score_between_27_and_32_99,
        'dis_beneficiary_score_between_33_and_37_99' => $district->PWD_beneficiary_score_between_33_and_37_99,
        'dis_beneficiary_score_between_38_and_44_99' => $district->PWD_beneficiary_score_between_38_and_44_99,
        'dis_beneficiary_score_greater_than_44_99' => $district->PWD_beneficiary_score_greater_than_44_99,
        'dis_beneficiary_score_less_than_37_99' => $district->PWD_beneficiary_score_less_than_37_99,
        // 'dis_beneficiary_cnic_does_not_exist' => $district->PWD_beneficiary_cnic_does_not_exist,
        'boards' => []
      ];
    }
    foreach ($query2 as $board) {
      if (isset($districts[$board->district_id])) {
        $districts[$board->district_id]['boards'][] = [
          'mboard_name'           => $board->mboard_name,
          'negative_scores'           => $board->negative_scores,
          'score_between_0_and_26_99' => $board->score_between_0_and_26_99,
          'score_between_27_and_32_99' => $board->score_between_27_and_32_99,
          'score_between_33_and_37_99' => $board->score_between_33_and_37_99,
          'score_between_38_and_44_99' => $board->score_between_38_and_44_99,
          'score_greater_than_44_99' => $board->score_greater_than_44_99,
          'score_less_than_37_99' => $board->score_less_than_37_99,
          'cnic_does_not_exist' => $board->cnic_does_not_exist,
          'notfit_negative_scores' => $board->notfit_negative_scores,
          'notfit_score_between_0_and_26_99' => $board->notfit_score_between_0_and_26_99,
          'notfit_score_between_27_and_32_99' => $board->notfit_score_between_27_and_32_99,
          'notfit_score_between_33_and_37_99' => $board->notfit_score_between_33_and_37_99,
          'notfit_score_between_38_and_44_99' => $board->notfit_score_between_38_and_44_99,
          'notfit_score_greater_than_44_99' => $board->notfit_score_greater_than_44_99,
          'notfit_score_less_than_37_99' => $board->notfit_score_less_than_37_99,
          'notfit_cnic_does_not_exist' => $board->notfit_cnic_does_not_exist,
          'update_negative_scores' => $board->update_negative_scores,
          'update_score_between_0_and_26_99' => $board->update_score_between_0_and_26_99,
          'update_score_between_27_and_32_99' => $board->update_score_between_27_and_32_99,
          'update_score_between_33_and_37_99' => $board->update_score_between_33_and_37_99,
          'update_score_between_38_and_44_99' => $board->update_score_between_38_and_44_99,
          'update_score_greater_than_44_99' => $board->update_score_greater_than_44_99,
          'update_score_less_than_37_99' => $board->update_score_less_than_37_99,
          'update_cnic_does_not_exist' => $board->update_cnic_does_not_exist,
          'DRTC_negative_scores' => $board->DRTC_negative_scores,
          'DRTC_score_between_0_and_26_99' => $board->DRTC_score_between_0_and_26_99,
          'DRTC_score_between_27_and_32_99' => $board->DRTC_score_between_27_and_32_99,
          'DRTC_score_between_33_and_37_99' => $board->DRTC_score_between_33_and_37_99,
          'DRTC_score_between_38_and_44_99' => $board->DRTC_score_between_38_and_44_99,
          'DRTC_score_greater_than_44_99' => $board->DRTC_score_greater_than_44_99,
          'DRTC_cnic_does_not_exist' => $board->DRTC_cnic_does_not_exist,
          'Bait_ul_Maal_negative_scores' => $board->Bait_ul_Maal_negative_scores,
          'Bait_ul_Maal_score_between_0_and_26_99' => $board->Bait_ul_Maal_score_between_0_and_26_99,
          'Bait_ul_Maal_score_between_27_and_32_99' => $board->Bait_ul_Maal_score_between_27_and_32_99,
          'Bait_ul_Maal_score_between_33_and_37_99' => $board->Bait_ul_Maal_score_between_33_and_37_99,
          'Bait_ul_Maal_score_between_38_and_44_99' => $board->Bait_ul_Maal_score_between_38_and_44_99,
          'Bait_ul_Maal_score_greater_than_44_99' => $board->Bait_ul_Maal_score_greater_than_44_99,
          'Bait_ul_Maal_score_greater_than_44_99' => $board->Bait_ul_Maal_score_greater_than_44_99,
          'Bait_ul_Maal_cnic_does_not_exist' => $board->Bait_ul_Maal_cnic_does_not_exist,
          'HamQadam_negative_scores' => $board->HamQadam_negative_scores,
          'HamQadam_score_between_0_and_26_99' => $board->HamQadam_score_between_0_and_26_99,
          'HamQadam_score_between_27_and_32_99' => $board->HamQadam_score_between_27_and_32_99,
          'HamQadam_score_between_33_and_37_99' => $board->HamQadam_score_between_33_and_37_99,
          'HamQadam_score_between_38_and_44_99' => $board->HamQadam_score_between_38_and_44_99,
          'HamQadam_score_greater_than_44_99' => $board->HamQadam_score_greater_than_44_99,
          'HamQadam_score_less_than_37_99' => $board->HamQadam_score_less_than_37_99,
          'HamQadam_cnic_does_not_exist' => $board->HamQadam_cnic_does_not_exist,
          'Zakat_negative_scores' => $board->Zakat_negative_scores,
          'Zakat_score_between_0_and_26_99' => $board->Zakat_score_between_0_and_26_99,
          'Zakat_score_between_27_and_32_99' => $board->Zakat_score_between_27_and_32_99,
          'Zakat_score_between_33_and_37_99' => $board->Zakat_score_between_33_and_37_99,
          'Zakat_score_between_38_and_44_99' => $board->Zakat_score_between_38_and_44_99,
          'Zakat_score_greater_than_44_99' => $board->Zakat_score_greater_than_44_99,
          'Zakat_score_less_than_37_99' => $board->Zakat_score_less_than_37_99,
          'Zakat_cnic_does_not_exist' => $board->Zakat_cnic_does_not_exist,
          'kafalatprograme_negative_scores' => $board->kafalatprograme_negative_scores,
          'kafalatprograme_score_between_0_and_26_99' => $board->kafalatprograme_score_between_0_and_26_99,
          'kafalatprograme_score_between_27_and_32_99' => $board->kafalatprograme_score_between_27_and_32_99,
          'kafalatprograme_score_between_33_and_37_99' => $board->kafalatprograme_score_between_33_and_37_99,
          'kafalatprograme_score_between_38_and_44_99' => $board->kafalatprograme_score_between_38_and_44_99,
          'kafalatprograme_score_greater_than_44_99' => $board->kafalatprograme_score_greater_than_44_99,
          'kafalatprograme_score_less_than_37_99' => $board->kafalatprograme_score_less_than_37_99,
          'kafalatprograme_cnic_does_not_exist' => $board->kafalatprograme_cnic_does_not_exist,
          'job_negative_scores' => $board->job_negative_scores,
          'job_score_between_0_and_26_99' => $board->job_score_between_0_and_26_99,
          'Job_score_between_27_and_32_99' => $board->Job_score_between_27_and_32_99,
          'Job_score_between_33_and_37_99' => $board->Job_score_between_33_and_37_99,
          'job_score_between_38_and_44_99' => $board->job_score_between_38_and_44_99,
          'job_score_greater_than_44_99' => $board->job_score_greater_than_44_99,
          'job_score_less_than_37_99' => $board->job_score_less_than_37_99,
          'job_cnic_does_not_exist' => $board->job_cnic_does_not_exist,
          'elig_negative_scores' => $board->elig_negative_scores,
          'elig_score_between_0_and_26_99' => $board->elig_score_between_0_and_26_99,
          'elig_score_between_27_and_32_99' => $board->elig_score_between_27_and_32_99,
          'elig_score_between_33_and_37_99' => $board->elig_score_between_33_and_37_99,
          'elig_score_between_38_and_44_99' => $board->elig_score_between_38_and_44_99,
          'elig_score_greater_than_44_99' => $board->elig_score_greater_than_44_99,
          'elig_score_less_than_37_99' => $board->elig_score_less_than_37_99,
          'elig_cnic_does_not_exist' => $district->elig_cnic_does_not_exist,
          'female_elig_negative_scores' => $board->Female_elig_negative_scores,
          'female_elig_score_between_0_and_26_99' => $board->Female_elig_score_between_0_and_26_99,
          'female_elig_score_between_27_and_32_99' => $board->Female_elig_score_between_27_and_32_99,
          'female_elig_score_between_33_and_37_99' => $board->Female_elig_score_between_33_and_37_99,
          'female_elig_score_between_38_and_44_99' => $board->Female_elig_score_between_38_and_44_99,
          'female_elig_score_greater_than_44_99' => $board->Female_elig_score_greater_than_44_99,
          'female_elig_score_less_than_37_99' => $board->Female_elig_score_less_than_37_99,
          'female_elig_cnic_does_not_exist' => $district->Female_elig_cnic_does_not_exist,
          'verify_negative_scores' => $board->verification_negative_scores,
          'verify_score_between_0_and_26_99' => $board->verification_score_between_0_and_26_99,
          'verify_score_between_27_and_32_99' => $board->verification_score_between_27_and_32_99,
          'verify_score_between_33_and_37_99' => $board->verification_score_between_33_and_37_99,
          'verify_score_between_38_and_44_99' => $board->verification_score_between_38_and_44_99,
          'verify_score_greater_than_44_99' => $board->verification_score_greater_than_44_99,
          'verify_score_less_than_37_99' => $board->verification_score_less_than_37_99,
          'beneficiary_negative_scores' => $board->PWD_beneficiary_negative_scores,
          'beneficiary_score_between_0_and_26_99' => $board->PWD_beneficiary_score_between_0_and_26_99,
          'beneficiary_score_between_27_and_32_99' => $board->PWD_beneficiary_score_between_27_and_32_99,
          'beneficiary_score_between_33_and_37_99' => $board->PWD_beneficiary_score_between_33_and_37_99,
          'beneficiary_score_between_38_and_44_99' => $board->PWD_beneficiary_score_between_38_and_44_99,
          'beneficiary_score_greater_than_44_99' => $board->PWD_beneficiary_score_greater_than_44_99,
          'beneficiary_score_less_than_37_99' => $board->PWD_beneficiary_score_less_than_37_99,
          // 'beneficiary_cnic_does_not_exist' => $board->PWD_beneficiary_cnic_does_not_exist,
        ];
      }
    }

    return response()->json(array_values($districts));
  }

  protected function pwd_hc(Request $request)
  {
      $data                    = [];
      $query = DB::select("
     SELECT * FROM consolidate_summary

  ");
      $data = array_merge($data, (array) reset($query));
      return response()->json($data);
  }

  public function pwd_himmatcard_verification_stats_board_district(Request $request)
  {
    $query1 = DB::table('district_hc_verificationstats')->get();
    $query2 = DB::table('tehsil_hc_verificationstats')->get();
    $dis_assigned = DB::table('himmatcards')
      ->select('bdistricts.id', 'bdistricts.name', DB::raw('count(himmatcards.id) as assigned_district'))
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'himmatcards.district')
      ->whereNotNull('himmatcards.assigned_to')
      ->whereNull('himmatcards.soft_del')
      ->groupBy('bdistricts.id', 'bdistricts.name')
      ->get();
      $dis_total = DB::table('himmatcards')
      ->select('bdistricts.id', 'bdistricts.name', DB::raw('count(himmatcards.id) as assigned_district'))
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'himmatcards.district')
      ->whereNull('himmatcards.soft_del')
      ->groupBy('bdistricts.id', 'bdistricts.name')
      ->get();
  
    $districts = [];

    foreach ($query1 as $district) {
      foreach ($dis_assigned as $d) {
        if ($d->id == $district->district) {
          $dis_ass = $d->assigned_district;
          }
        }

          foreach($dis_total as $dist)
          {
            if ($dist->id == $district->district) {
              $dis_tot = $dist->assigned_district;
          }
        }
      $districts[$district->district] = [
        'dis_id'                => $district->district,
        'dis_name'              => $district->District_Name,
        'dis_total'           => $district->Total,
        'dis_verified'        => $district->Verified,
        'dis_not_verified'    => $district->Not_Verified,
        'dis_not_found'       => $district->Not_Found,
        'dis_in_progress'     => $district->In_Progress,
        'dis_died'            => $district->Died,
        'dis_ass'            => $dis_ass,
            'dis_pwds'            => $dis_tot,

        'onedayback'           => $district->onedayback,
        'twodayback'           => $district->twodayback,
        'threedayback'           => $district->threedayback,
        'fourdayback'           => $district->fourdayback,
        'fivedayback'           => $district->fivedayback,
        'today'           => $district->today,
        'tehsils' => []
      ];
    }
    foreach ($query2 as $teh) {
      if (isset($districts[$teh->district])) {
         
        $districts[$teh->district]['tehsils'][] = [
          'teh_name'           => $teh->Tehsil_Name,
          'teh_total'             => $teh->Total,
          'teh_verified'           => $teh->Verified,
          'teh_not_verified'           => $teh->Not_Verified,
          'teh_not_found'           => $teh->Not_Found,
          'teh_in_progress'           => $teh->In_Progress,
          'teh_died'           => $teh->Died,

          'onedayback'           => $teh->onedayback,
          'twodayback'           => $teh->twodayback,
          'threedayback'           => $teh->threedayback,
          'fourdayback'           => $teh->fourdayback,
          'fivedayback'           => $teh->fivedayback,
          'today'           => $teh->today,
        ];
      }
    }

    return response()->json(array_values($districts));
  }

  public function pwd_himmatcard_verification_stats_board_district_date()
  {
    $startDate = request()->query('start_date');
    $endDate = request()->query('end_date');

    if (!$startDate || !$endDate) {
      return response()->json(['error' => 'Both start_date and end_date are required.'], 400);
    }

    $query1 = DB::select( 
      DB::raw("
      SELECT *
      FROM district_hc_verificationstats_date
      WHERE DATE(date) BETWEEN :startDate AND :endDate
      ORDER BY DATE(date) ASC, district ASC
    "),
      [
        'startDate' => $startDate,
        'endDate' => $endDate,
      ]
    );

    $query2 = DB::select(
      DB::raw("
      SELECT *
      FROM tehsil_hc_verificationstats_date
      WHERE DATE(date) BETWEEN :startDate AND :endDate
      ORDER BY DATE(date) ASC, district ASC
    "),
      [
        'startDate' => $startDate,
        'endDate' => $endDate,
      ]
    );

    $dis_assigned = DB::table('himmatcards')
      ->select('bdistricts.id', 'bdistricts.name', DB::raw('count(himmatcards.id) as assigned_district'))
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'himmatcards.district')
      ->whereNotNull('himmatcards.assigned_to')
      ->whereNull('himmatcards.soft_del')
      ->groupBy('bdistricts.id', 'bdistricts.name')
      ->get();

    $districts = [];

    foreach ($query1 as $district) {
      foreach ($dis_assigned as $d) {
        if ($d->id == $district->district) {
          $dis_ass = $d->assigned_district;
        }
      }

      $districts[$district->district]['district'] = $district->District_Name;
      $districts[$district->district][$district->date] = [
        'dis_id' => $district->district,
        'dis_name' => $district->District_Name,
        'dis_total' => $district->Total,
        'dis_verified' => $district->Verified,
        'dis_not_verified' => $district->Not_Verified,
        'dis_not_found' => $district->Not_Found,
        'dis_in_progress' => $district->In_Progress,
        'dis_died' => $district->Died,
        'dis_ass' => $dis_ass,
        'date' => $district->date,
        'tehsils' => []
      ];
    }

    $tehsils = [];
  
    foreach ($query2 as $teh) {
      if (isset($districts[$teh->district])) {
        $districts[$teh->district][$teh->date]['tehsils'][$teh->Tehsil_Name] = [
          'teh_total' => $teh->Total,
          'teh_verified' => $teh->Verified,
          'teh_not_verified' => $teh->Not_Verified,
          'teh_not_found' => $teh->Not_Found,
          'teh_in_progress' => $teh->In_Progress,
          'teh_died' => $teh->Died,
        ];
      }
    }
    return response()->json([
      'districts' => array_values($districts),
      'tehsils' => array_values($tehsils),
    ]);
  }

  public function pwd_himmatcard_verification_stats_board_district_daywise(Request $request)
  {
    $query1 = DB::table('bdistricts')
      ->leftJoin('hc_verifier', function ($join) {
        $join->on('hc_verifier.district', '=', 'bdistricts.id')
          ->where('hc_verifier.verifier_id', '<>', 1234812265);
      })
      ->select(
        'bdistricts.name as District_Name',
        'bdistricts.id as district',
        DB::raw('DATE(hc_verifier.created_at) as hc_date'),
        DB::raw('COUNT(DISTINCT CASE WHEN hc_verifier.verification_status IS NOT NULL THEN hc_verifier.pwdpinfos_id END) as Total')
      )
      ->groupBy('bdistricts.name', 'bdistricts.id', DB::raw('DATE(hc_verifier.created_at)'))
      ->having('Total', '>', 0)
      ->orderBy('Total', 'DESC')
      ->get();
    $query2 = DB::table('hc_verifier')->select([
      'btehsils.id AS id',
      'btehsils.bdistricts_id AS district',
      'btehsils.name AS Tehsil_Name',
      DB::raw('DATE(hc_verifier.created_at) AS hc_date'),
      DB::raw('COUNT(DISTINCT CASE WHEN hc_verifier.verification_status IS NOT NULL THEN hc_verifier.pwdpinfos_id END) AS Total')
    ])
      ->leftJoin('btehsils', function ($join) {
        $join->on('hc_verifier.tehsil', '=', 'btehsils.id')
          ->where('hc_verifier.verifier_id', '<>', 1234812265);
      })
      ->groupBy('btehsils.id', 'btehsils.bdistricts_id', 'btehsils.name', DB::raw('DATE(hc_verifier.created_at)'))
      ->having('Total', '>', 0)
      ->get();
    $districts = [];
    foreach ($query1 as $district) {
      $districts[$district->district] = [
        'dis_id'                => $district->district,
        'dis_name'              => $district->District_Name,
        'dis_date'              => $district->hc_date,
        'dis_total'             => $district->Total,
        'tehsils' => []
      ];
    }
    foreach ($query2 as $teh) {
      if (isset($districts[$teh->district])) {
        $districts[$teh->district]['tehsils'][] = [
          'teh_name'              => $teh->Tehsil_Name,
          'teh_date'              => $district->hc_date,
          'teh_total'             => $teh->Total,
        ];
      }
    }

    return response()->json(array_values($districts));
  }

  public function verifierstats($district)
  {
    $data = DB::select("SELECT 
  assigned_to,
  COUNT(himmatcards.assigned_to) AS total_assigned,
  SUM(CASE 
          WHEN himmatcards.assigned_to IS NOT NULL 
               AND himmatcards.id NOT IN (SELECT himmat_id FROM hc_verifier) 
          THEN 1 
          ELSE 0 
      END) AS pending,
  SUM(CASE 
          WHEN hc_verifier.verification_status = 'Verified' 
          THEN 1 
          ELSE 0 
      END) AS verified,
  SUM(CASE 
          WHEN hc_verifier.verification_status = 'Not Verified' 
          THEN 1 
          ELSE 0 
      END) AS notverified,
  SUM(CASE 
          WHEN hc_verifier.verification_status = 'Not Found' 
          THEN 1 
          ELSE 0 
      END) AS notfound
FROM 
  himmatcards
LEFT JOIN 
  hc_verifier ON himmatcards.id = hc_verifier.himmat_id
WHERE 
  himmatcards.district = '$district'
GROUP BY 
  assigned_to");

    $users = DB::select("SELECT users.id,users.name,users.phoneno,users.cnic from users where district = '$district' and id in (select model_id from model_has_roles where role_id = 33)");

    foreach ($users as $use) {
      $use->total_assigned = 0;
      $use->pending = 0;
      $use->verified = 0;
      $use->notverified = 0;
      $use->notfound = 0;
      foreach ($data as $dat) {
        if ($use->id == $dat->assigned_to) {
          $use->total_assigned = $dat->total_assigned;
          $use->pending = $dat->pending;
          $use->verified = $dat->verified;
          $use->notverified = $dat->notverified;
          $use->notfound = $dat->notfound;
        }
      }
    }
    $data = $users;
    return response()->json($data);
  }


  public function create($docform, $uid, $bid)
  {

    $id     = $uid;
    $board  = $bid;
    $tl     = DB::select("SELECT * from tldatas where user_id='$id' and board_id= '$board'");
    if (!$tl) {
      $tevta = '';
      $labor = '';
    } else {
      $tevta = DB::select("SELECT tevta from tldatas where user_id='$id' and board_id= '$board'")[0]->tevta;
      $labor = DB::select("SELECT labor from tldatas where user_id='$id' and board_id= '$board'")[0]->labor;
    }
    $board = DB::select("SELECT aboard from appointments where pwdpinfos_id = '$docform'");
    if (!$board) {
      $board = '';
    } else {
      $board = $board[0]->aboard;
    }
    // $check  = DB::select("SELECT * from pcrdpnos where pwdpinfos_id = '$docform'  order by pwdpinfos_id desc limit 1");
    // $check1 = DB::select("SELECT * from assessmentreports where pwdpinfos_id  = '$docform' and regn is not null order by id desc limit 1");
    // $check2 = DB::select("SELECT * from rassessmentreports where pwdpinfos_id = '$docform' and regn is not null order by id desc limit 1");

    // if (empty($check) || empty($check1) || empty($check2)) {
    //   $regb = DB::select("SELECT * from regbs where id = '$board'");
    //   if (!$regb) {
    //     $regbs = '';
    //     $regds = '';
    //   } else {
    //     $regbs = $regb[0]->name;
    //     $regds = $regb[0]->regd_id;
    //   }
    //   $regd = DB::select("SELECT regd_id from regbs where id = '$board'");
    //   if (!$regd) {
    //     $regd = '';
    //     $regdt = '';
    //   } else {
    //     if (isset($regd[0]->regdt_id)) {
    //       $regdt = $regd[0]->regdt_id;
    //     } else {
    //       $regdt = '';
    //     }

    //     $regd = $regd[0]->regd_id;
    //   }
    //   $name = DB::select("SELECT name from regbs where id = '$board'");
    //   if (!$name) {
    //     $name = '';
    //   } else {
    //     $name = $name[0]->name;
    //   }
    //   $car  = mb_substr($name, 0, 1);
    //   if ($car == 'T') {
    //     $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
    //   } else {
    //     $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
    //   }

    //   $regn = 0;
    //   if (!empty($check2)) {
    //     $regn = $check2[0]->regn;
    //   } elseif (!empty($check1)) {
    //     $regn =  $check1[0]->regn;
    //   } elseif (!empty($check)) {
    //     $regn =  $check[0]->regn;
    //   }
    // } else {

    //   $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' order by id desc limit 1");

    //   if (empty($che)) {
    //     try {
    //       $regno = DB::select("SELECT regn from rassessmentreports where regn like '______%'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;

    //       $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
    //     } catch (\Exception $ex) {
    //       $regn0 = '000001';
    //     }
    //     try {

    //       $regno1 = DB::select("SELECT regn from assessmentreports where regn like '______%'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;

    //       $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
    //     } catch (\Exception $ex) {
    //       $regn1 = '000001';
    //     }

    //     if ($regn0 > $regn1) {
    //       $regn = $regn0;
    //     } else {
    //       $regn = $regn1;
    //     }

    //     $regb = DB::select("SELECT * from regbs where id = '$board'");
    //     $regd = DB::select("SELECT regd_id from regbs where id = '$board'")[0]->regd_id;
    //     $name = DB::select("SELECT name from regbs where id = '$board'")[0]->name;
    //     $car  = mb_substr($name, 0, 1);
    //     if ($car == 'T') {
    //       $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'T%'");
    //     } else {
    //       $regd = DB::select("SELECT * from regds where name= '$regd' and regdt_id like 'D%'");
    //     }

    //     $regdt = $regd[0]->regdt_id;
    //     $regbs = $regb[0]->name;
    //     $regds = $regb[0]->regd_id;
    //   } else {
    //     $regdt = $che[0]->dabtab;
    //     $regbs = $che[0]->board;
    //     $regds = $che[0]->distteh;
    //     $regn = $che[0]->regn;
    //   }
    // }

    $che = DB::select("SELECT * from pcrdpnos where board_id = '$board' and regn like '______'  and regn not like '%-%' and regn not like '%/%' order by regn desc limit 1");

    try {
      $regno = DB::select("SELECT regn from assessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;
      // $regno = '1000000';
      $regn0 = str_pad($regno + 1, 6, 0, STR_PAD_LEFT);
    } catch (\Exception $ex) {
      $regn0 = '000001';
      // Note any method of class PDOException can be called on $ex.
    }
    try {

      $regno1 = DB::select("SELECT regn from rassessmentreports where regn like '______'  and regn not like '%-%' and regn not like '%/%' and aboard = '$board' order by regn desc limit 1")[0]->regn;


      // $regno = '1000000';
      $regn1 = str_pad($regno1 + 1, 6, 0, STR_PAD_LEFT);
    } catch (\Exception $ex) {
      $regn1 = '000001';
      // Note any method of class PDOException can be called on $ex.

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
    if (empty($che)) {
      $regdt = $regd[0]->regdt_id;
      $regbs = $regb[0]->name;
      $regds = $regb[0]->regd_id;
      $regn = max($regn0, $regn1);
    } else {
      $regdt = $che[0]->dabtab;
      $regbs = $che[0]->board;
      $regds = $che[0]->distteh;
      $regn2 = str_pad($che[0]->regn + 1, 6, 0, STR_PAD_LEFT);
      $regn = max($regn0, $regn1, $regn2);
    }

    $pwdpinfos = DB::select("SELECT pwdpinfos.firstname , pwdpinfos.lastname,pwdpedus.degreename,pwdpedus.majorsub,pwdpedus.grade,pwdpinfos.phone, pwdpinfos.relationship, pwdpinfos.father_spouse_name, pwdpinfos.cnic,pwdpinfos.dob, pwdpinfos.qualification, pwdpinfos.paddress,docforms.created_at,
    docforms.pwdpinfos_id ,docforms.docdate, docforms.natureofd,docforms.typeofd ,docforms.causeofd,assessmentreports.aboard,assessmentreports.adistrict,assessmentreports.aprovince
    FROM pwdpinfos left join pwdpedus on pwdpinfos.id = pwdpedus.pwdpinfos_id left join docforms on pwdpinfos.id = docforms.pwdpinfos_id left join assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
    where pwdpinfos.id=$docform");


    $types = Type::get();
    $natures = Nature::get();
    $causes = Cause::get();
    $degreenames = Degreename::get();
    $majorsubs = Majorsub::get();
    $grades = Grade::get();
    $typeofds = Typeofd::get();
    $natureofds = Natureofd::get();
    $causeofds = Causeofd::get();

    return response()->json(
      [
        'msg' => 'Create Assessment Report',
        'tevta' => $tevta,
        'labor' =>  $labor,
        'degreenames' =>  $degreenames,
        'majorsubs' =>  $majorsubs,
        'grades' =>  $grades,
        'pwdpinfos' =>  $pwdpinfos,
        'regn' =>  $regn,
        'regdt' =>  $regdt,
        'regds' =>  $regds,
        'regbs' =>  $regbs,
        'labor' =>  $labor,
        'status' => 200
      ],
      200
    );
  }

  public function store(Request $request)
  {
    //  dd($request->all());
    $data = $request->validate([

      'aprovince' => '',
      'adistrict' => '',
      'aboard' => '',
      'adate' => '',
      'regnum' => '',
      'regdt' => '',
      'regd' => '',
      'regb' => '',
      'regn' => '',
      'regdep' => '',
      'fittowork' => '',
      'fitjob' => '',
      'prosthesis' => '',
      'dtraining' => '',
      'equipment' => '',
      'mtreatment' => '',
      'cmdhq' => '',
      'cmdhqverified' => '',
      'reasoncmdhq' => '',
      'vocationalm' => '',
      'vocationalmverified' => '',
      'reasonvocationalm' => '',
      'technicalm' => '',
      'technicalmverified' => '',
      'reasontechnicalm' => '',
      'swofficer' => '',
      'swofficerverified' => '',
      'reasonswofficer' => '',

    ]);
    $id = $request->id;

    $assessmentreports = DB::select("SELECT id from assessmentreports where pwdpinfos_id = $id");
    if (!empty($assessmentreports)) {
      $assessmentID = $assessmentreports[0]->id;
    }
    $mdfilform = DB::select("SELECT * from reassessments where pwdpinfos_id = $request->id and mdfillform = ''");

    if ($request->regdep == 'Disabled') {
      Pcrdpno::updateOrCreate(['pwdpinfos_id' => $request->id], [
        'pwdpinfos_id' => $request['pwdpinfos_id'],
        'board_id' => $request['aboard'],
        'pcrdpno' => 'PCRDP' . '/' . $request['dabtab'] . '/' . $request['distteh'] . '/' . $request['iboard'] . '-PB-' . $request['regn'],
        'dabtab' => $request['dabtab'],
        'distteh' => $request['distteh'],
        'board' => $request['iboard'],
        'regn' => $request['regn'],

      ]);
    }

    if ($mdfilform == []) {
    } else {
      Reassessment::updateOrCreate(['id' => $mdfilform[0]->id], [
        'mdfillform' => '1',
      ]);
    }

    Assessmentreport::updateOrCreate(['id' => $assessmentID], [
      'pwdpinfos_id' => $request['pwdpinfos_id'],

      'aprovince' => $request['aprovince'],
      'adistrict' => $request['adistrict'],
      'aboard' => $request['aboard'],
      'adate' => $request['adate'],
      'regnum' => 'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-',
      'regb' => $request['regb'],
      'regn' => null,
      'regdep' => $request['regdep'],
      'fittowork' => $request['fittowork'],
      'fitjob' => $request['fitjob'],
      'prosthesis' => $request['prosthesis'],
      'dtraining' => $request['dtraining'],
      'equipment' => $request['equipment'],
      'mtreatment' => $request['mtreatment'],
      'cmdhq' => $request['cmdhq'],
      'cmdhqverified' => $request['cmdhqverified'],
      'reasoncmdhq' => $request['reasoncmdhq'],
      'vocationalm' => $request['vocationalm'],
      'vocationalmverified' => $request['vocationalmverified'],
      'reasonvocationalm' => $request['reasonvocationalm'],
      'technicalm' => $request['technicalm'],
      'technicalmverified' => $request['technicalmverified'],
      'reasontechnicalm' => $request['reasontechnicalm'],
      'swofficer' => $request['swofficer'],
      'swofficerverified' => $request['swofficerverified'],
      'reasonswofficer' => $request['reasonswofficer'],
    ]);

    return response()->json(
      [
        'success' => 'Data updated successfully...!',
        'status' => 200
      ],
      200
    );
  }
}
