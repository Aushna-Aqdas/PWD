<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocformsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    // it is Medical Board Migrations
    public function up()
    {
        Schema::create('docforms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger('docprofile_id');    
            $table->foreign('docprofile_id')->references('id')->on('docprofiles')->onDelete('cascade')->onUpdate('cascade');
            $table->string('docfname');
            $table->string('doclname');
            $table->string('pmdc');
            $table->date('docdate');
            $table->string('natureofd');
            $table->string('typeofd');
            $table->string('causeofd');
            $table->mediumText('reportimage')->nullable();
            $table->string('reportfile')->nullable();
            $table->string('reportfile2')->nullable();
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
        Schema::dropIfExists('docforms');
    }
}
