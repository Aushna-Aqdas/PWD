<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntityformsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('entityforms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->string('name')->nullable();
            $table->string('location')->nullable();
            $table->string('poname')->nullable();
            $table->string('polocation')->nullable();
            $table->string('city')->nullable();
            $table->string('dad')->nullable();
            $table->string('btehsil')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('pquarter')->nullable();
            $table->string('trans_no')->nullable();
            $table->string('trans_date')->nullable();
            $table->string('amount')->nullable();
            $table->mediumText('photo')->nullable();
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
        Schema::dropIfExists('entityforms');
    }
}
