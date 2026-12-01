<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePwdpinfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        Schema::dropIfExists('pwdpinfos');
        Schema::create('pwdpinfos', function (Blueprint $table) {
         $table->id();
         $table->unsignedBigInteger('user_id');    
         $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->mediumText('image')->nullable();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('relationship');
            $table->string('father_spouse_name');
            $table->string('gender');
            $table->string('cnic');
            $table->string('agegroup')->nullable();
            $table->date('dob');
            $table->string('qualification');
            $table->string('maritalstatus');
            $table->string('depfamily');
            $table->string('religion');
            $table->string('typeofd');
            $table->string('causeofd');
            $table->string('paddress');
            $table->string('ppaddress');
            $table->string('nationality');
            $table->string('district');
            $table->string('phone');
            $table->date('regdate');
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
        Schema::dropIfExists('pwdpinfos');
    }
}
