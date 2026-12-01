<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTypeofdCauseofdNatureofdDistrictofdTables extends Migration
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
        Schema::create('typeofds', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('causeofds', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');            
            $table->timestamps();
        });
        Schema::create('natureofds', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');            
            $table->timestamps();
        });
        Schema::create('districtofds', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');            
            $table->timestamps();
        });
       
    }

    public function down()
    {
        
        Schema::dropIfExists('typeofds');
       Schema::dropIfExists('causeofds');
       Schema::dropIfExists('natureofds');
       Schema::dropIfExists('districtofds');
       
    }
}
