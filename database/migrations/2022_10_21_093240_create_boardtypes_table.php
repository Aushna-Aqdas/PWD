<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoardtypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boardtypes', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('district_id');
            $table->string('province_id');
            $table->string('board_tab');
            $table->string('typeofd');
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
        Schema::dropIfExists('boardtypes');
    }
}
