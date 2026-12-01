<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcbopRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hcbop_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('pwdpinfos_id');
            $table->string('cnic');
            $table->string('phone');
            $table->string('name')->nullable();
            $table->string('dob')->nullable();
            $table->string('fatherorhusband_name')->nullable();
            $table->string('nationality')->nullable();
            $table->string('placeofbirth')->nullable();
            $table->string('province')->nullable();
            $table->string('district')->nullable();
            $table->string('tehsil')->nullable();
            $table->string('request_date')->nullable();
            $table->string('date_time')->nullable();
            $table->string('segment_id')->nullable();
            $table->string('stan')->nullable();
            $table->string('retrieval_Reference_Number')->nullable();
            $table->string('url_type')->nullable();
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
        Schema::dropIfExists('hcbop_registrations');
    }
}
