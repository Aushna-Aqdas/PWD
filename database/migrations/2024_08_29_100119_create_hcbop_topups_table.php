<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcbopTopupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hcbop_topups', function (Blueprint $table) {
            $table->id();
            $table->string('registrations_id');
            $table->string('pwdpinfos_id');
            $table->string('cnic');
            $table->string('phone');
            $table->string('account_no')->nullable();
            $table->string('amount')->nullable();
            $table->string('request_date')->nullable();
            $table->string('date_time')->nullable();
            $table->string('segment_id')->nullable();
            $table->string('stan')->nullable();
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
        Schema::dropIfExists('hcbop_topups');
    }
}
