<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcDraftinfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hc_draftinfos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('verifier_id');
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->unsignedBigInteger('himmat_id');
            $table->integer('district');
            $table->integer('tehsil');
            $table->integer('board');
            $table->string('hcv_picture', 245);
            $table->string('hcv_verification_status', 255);
            $table->string('hcv_verified_date', 255);
            $table->string('hcv_status_remarks', 255);
            $table->string('hcv_employment_status', 255);
            $table->string('hcv_designation', 255);
            $table->string('hcv_govt_employe', 255);
            $table->string('hcv_longitude', 255);
            $table->string('hcv_latitude', 255);
            $table->string('hcv_beneficiary_info', 45);
            $table->string('hcv_cnic_issuedate', 55);

            $table->string('hca_name', 255);
            $table->string('hca_relationship', 255);
            $table->string('hca_father_spouse_name', 255);
            $table->string('hca_gender', 255);
            $table->string('hca_cnic', 255);
              $table->date('hca_dob');
            $table->string('hca_district', 255);
            $table->string('hca_tehsil', 255);
            $table->string('hca_address', 255);
            $table->string('hca_cnic_issuedate', 55);
            $table->string('hca_directorverification', 45);
            $table->string('hca_batch_no', 255);
            $table->string('hca_beneficiary_status', 255);

            $table->string('hcg_cnic', 255);
            $table->string('hcg_firstname', 255);
            $table->string('hcg_lastname', 255);
            $table->string('hcg_gender', 255);
            $table->string('hcg_phoneno', 255);
            $table->string('hcg_relation', 45);
            $table->string('hcg_cnic_issuedate', 55);
            $table->string('hcg_father_spouse_name', 255);
            $table->string('hcg_dob', 50);
            $table->string('hcg_district', 50);
            $table->string('hcg_tehsil', 255);
            $table->string('hcg_address', 255);

              $table->string('hcb_signature', 255);
                $table->text('hcb_publickey');
                $table->text('hcb_payload');
                $table->text('hcb_image');
              $table->string('hcb_relation', 45);
              $table->string('hcb_remarks', 255);
              $table->string('hcb_biometric_belongs', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hc_draftinfos');
    }
}
