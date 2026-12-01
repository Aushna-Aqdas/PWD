<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTolddatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tolddatas', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('district_id');
            $table->string('province_id');
            $table->string('board_tab');
            $table->string('month');
            $table->string('year');
            $table->string('registered_certificate');
            $table->timestamps();
        });
    }

    /*
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tolddatas');
    }
}
