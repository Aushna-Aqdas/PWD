<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcbopinquiryResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hcbopinquiry_responses', function (Blueprint $table) {
            $table->id();
            $table->string('pwdpinfos_id');
            $table->string('cnic');
            $table->string('responseCode')->nullable();
            $table->string('responseMessage')->nullable();
            $table->string('retrieval_Reference_Number')->nullable();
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
        Schema::dropIfExists('hcbopinquiry_responses');
    }
}
