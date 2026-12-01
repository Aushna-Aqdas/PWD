<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProvinceBdistrictMboardAdateTables extends Migration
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
        Schema::create('provinces', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('bdistricts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('province_id');            
            $table->timestamps();
        });
        Schema::create('mboards', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('bdistrict_id');            
            $table->timestamps();
        });
        Schema::create('adates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('requestfor');
            $table->integer('mboard_id');            
            $table->timestamps();
        });
    }

    public function down()
    {
        
        Schema::dropIfExists('provinces');
       Schema::dropIfExists('bdistricts');
       Schema::dropIfExists('mboards');
       Schema::dropIfExists('adates');
    }
}
