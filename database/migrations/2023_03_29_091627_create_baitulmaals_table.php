<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBaitulmaalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('baitulmaals', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('province_id');
            $table->string('district_id');
            $table->string('fromyear');
            $table->string('toyear');
            $table->string('oldfile');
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
        Schema::dropIfExists('baitulmaals');
    }
}
