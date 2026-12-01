<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocprofilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // Medical Board Profile
    public function up()
    {
        Schema::create('docprofiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');    
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            // $table->string('docfname');
            // $table->string('doclname');
            // $table->string('pmdc');
            $table->string('aprovince');
            $table->string('adistrict');
            $table->string('aboard');
            $table->string('availabledate');
            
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
        Schema::dropIfExists('docprofiles');
    }
}
