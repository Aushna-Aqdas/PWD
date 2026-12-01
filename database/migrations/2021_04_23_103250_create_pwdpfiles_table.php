<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePwdpfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pwdpfiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            $table->mediumText('imagecnicf')->nullable();
            $table->mediumText('imagecnicb')->nullable();
            $table->string('degreefile')->nullable();
            $table->string('certifile')->nullable();
            $table->string('expfile')->nullable();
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
        Schema::dropIfExists('pwdpfiles');
    }
}
