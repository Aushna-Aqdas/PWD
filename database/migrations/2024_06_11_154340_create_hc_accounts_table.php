<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hc_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');    
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            $table->string('name');
            $table->string('relationship');
            $table->string('father_spouse_name');
            $table->string('gender');
            $table->string('cnic');
            $table->date('dob');
            $table->string('district');
            $table->string('tehsil');
            $table->string('segment_id');
            $table->string('segment_name');
            $table->string('batch_no');
            $table->string('beneficiary_status');
            $table->string('account_no');
            $table->string('account_status');
            $table->string('adate');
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
        Schema::dropIfExists('hc_accounts');
    }
}
