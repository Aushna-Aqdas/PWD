<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePwdpedusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('pwdpedus');
        Schema::create('pwdpedus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            
            $table->string('uniname')->nullable();
            $table->string('degreename')->nullable();
            $table->string('majorsub')->nullable();
            $table->string('grade')->nullable();
            $table->date('passingyear')->nullable();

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
        Schema::dropIfExists('pwdpedus');
    }
}
