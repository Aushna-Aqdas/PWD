<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegdtRegdRegbTables extends Migration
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
        Schema::create('regdts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('regds', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');  
            $table->string('regdt_id');          
            $table->timestamps();
        });
        Schema::create('regbs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');  
            $table->string('regd_id');          
            $table->timestamps();
        });
        
       
    }

    public function down()
    {
        
        Schema::dropIfExists('regdts');
       Schema::dropIfExists('regds');
       Schema::dropIfExists('regbs');
       
       
    }
}
