<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePwdpjobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pwdpjobs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            $table->string('companyname')->nullable();
            $table->string('jobtype')->nullable();
            $table->string('designation')->nullable();
            $table->date('jobfrom')->nullable();
            $table->date('jobto')->nullable();
          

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
        Schema::dropIfExists('pwdpjobs');
    }
}
