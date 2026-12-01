<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePwdEstablishmentsTable extends Migration
{
    public function up()
    {
        Schema::create('pwd_establishments', function (Blueprint $table) {
            $table->id();

            // ===== SECTION 1: BASIC INFO =====
            $table->enum('establishment_type', ['public', 'private'])->default('private');

            // ===== SECTION 2: LOCATION  =====
            $table->unsignedBigInteger('division_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('tehsil_id')->nullable();

            // ===== SECTION 3: ESTABLISHMENT =====
            $table->string('name');
            $table->string('google_map')->nullable();
            $table->text('address')->nullable();

            // ===== SECTION 4: OWNER / HR =====
            $table->string('owner_name')->nullable();
            $table->string('manager_hr_name')->nullable();
            $table->string('hr_cnic', 13)->nullable();       
            $table->string('contact_number', 11)->nullable();

            // ===== SECTION 5: INSPECTION =====
            $table->integer('number_of_visits')->default(0);
            $table->dateTime('inspection_date')->nullable();
            $table->string('ad_supervisor')->nullable();

            // Geographical Picture + GPS
            $table->string('geographical_picture')->nullable();
            $table->string('gps_location')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('capture_type')->nullable();

            // ===== SECTION 6: CRPD FORMS =====
            $table->date('crpd_form1_date')->nullable();
            $table->date('crpd_form2_date')->nullable();
            $table->date('crpd_form3_date')->nullable();

            // ===== SECTION 7: EMPLOYEE DETAILS =====
            $table->integer('total_employees')->default(0);
            $table->integer('quota_3_percent')->default(0);

            // ===== SECTION 8: PWDs EMPLOYED =====
            $table->integer('physical_impaired')->default(0);
            $table->integer('hearing_impaired')->default(0);
            $table->integer('visual_impaired')->default(0);
            $table->integer('intellectual_impaired')->default(0);
            $table->integer('deaf_dumb')->default(0);
            $table->integer('total_pwds')->default(0);

            // ===== SECTION 9: COMPLIANCE =====
            $table->integer('deficiency')->default(0);
            $table->decimal('total_wage', 15, 2)->default(0);

            // ===== SECTION 10: PERIOD =====
            $table->string('month')->nullable();
            $table->string('quarter')->nullable();
            $table->string('year')->nullable();

            // ===== SECTION 11: NOTICES =====
            $table->string('notice_1')->nullable();
            $table->string('notice_2')->nullable();
            $table->string('notice_3')->nullable();
            $table->string('notice_4')->nullable();

            // ===== SECTION 12: PAYMENT / CHALLAN =====
            $table->string('psid_number')->nullable();
            $table->date('generated_date')->nullable();
            $table->decimal('deposited_amount', 15, 2)->default(0);
            $table->string('cheque_number')->nullable();
            $table->decimal('remaining_amount', 15, 2)->default(0);

            // ===== SECTION 13: REMARKS =====
            $table->text('private_complaint')->nullable();
            $table->text('recommendations_cro')->nullable();
            $table->text('remarks')->nullable();

            // ===== SECTION 14: STATUS =====
            $table->enum('status', ['green', 'yellow', 'red', 'pending'])->default('pending');

            // Tracking
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pwd_establishments');
    }
}