<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormdrtcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('formdrtcs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->string('aid');
            $table->string('name');
            $table->string('tehsil_id');
            $table->string('district');
            $table->string('dname')->nullable();
            $table->string('dfile')->nullable();
            $table->string('dincome');
            $table->string('residence');

            $table->string('gc');
            $table->string('gcp');
            $table->string('afile')->nullable();
            $table->string('accountn')->nullable();
            $table->string('accounthn')->nullable();
            $table->string('accountr')->nullable();
            $table->string('status')->nullable();
            $table->string('swoname')->nullable();
            $table->string('swodesig')->nullable();
            $table->string('swocon')->nullable();
            $table->string('swonamev')->nullable();
            $table->string('swocnic')->nullable();
            $table->string('swofile')->nullable();
            $table->string('remarks')->nullable();
            $table->string('status1')->nullable();
            $table->string('remarkd')->nullable();
            $table->string('min')->nullable();
            $table->string('md')->nullable();
            $table->string('appdate')->nullable();
            $table->string('mindate')->nullable();
            $table->string('lat')->nullable();
            $table->string('lon')->nullable();
            $table->string('chk')->nullable();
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
        Schema::dropIfExists('formdrtcs');
    }
}
