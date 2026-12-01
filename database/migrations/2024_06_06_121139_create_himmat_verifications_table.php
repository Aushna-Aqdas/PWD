<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHimmatVerificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('himmat_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade');
            $table->unsignedBigInteger('himmat_id');
            $table->foreign('himmat_id')->references('id')->on('himmatcards')->onDelete('cascade');
            $table->integer('district');
            $table->integer('tehsil');
            $table->integer('board');
            $table->integer('picture');
            $table->string('verification_status');
            $table->integer('verified_date');
            $table->string('status_remarks');
            $table->string('employment_status');
            $table->string('designation');
            $table->string('govt_employe');
            $table->string('longitude');
            $table->string('latitude');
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
        Schema::dropIfExists('himmat_verifications');
    }
}
