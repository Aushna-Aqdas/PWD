<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDegreenameUninameMajorsubGradeTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('degreenames', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('uninames', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            // $table->integer('degreename_id');            
            $table->timestamps();
        });
        Schema::create('majorsubs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            // $table->integer('uniname_id');            
            $table->timestamps();
        });
        Schema::create('grades', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            // $table->integer('majorsub_id');            
            $table->timestamps();
        });
    }

    public function down()
    {
        
        Schema::dropIfExists('degreenames');
       Schema::dropIfExists('uninames');
       Schema::dropIfExists('majorsubs');
       Schema::dropIfExists('grades');
    }
}
