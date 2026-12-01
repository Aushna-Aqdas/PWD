<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHctopupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hctopups', function (Blueprint $table) {
            $table->id();
            $table->string('pwdpinfos_id');
            $table->string('cnic');
            $table->string('phone');
            $table->string('stan')->nullable();
            
            $table->string('r_retrieval_Reference_Number')->nullable();
            $table->string('r_request_date')->nullable();
            $table->string('r_date_time')->nullable();


            $table->string('r_amount')->nullable();
            $table->string('r_segment_id')->nullable();
            $table->string('r_url_type')->nullable();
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
        Schema::dropIfExists('hctopups');
    }
}
