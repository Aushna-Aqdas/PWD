<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHimmatCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('himmat_cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade');
            $table->integer('district');
            $table->integer('tehsil');
            $table->integer('board');
            $table->integer('assigned_to');
            $table->string('assign_date');
            $table->integer('batch_no');
            $table->string('verified')->nullable();
            $table->string('verified_date')->nullable();
            $table->unsignedBigInteger('concession_id');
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
        Schema::dropIfExists('himmat_cards');
    }
}
