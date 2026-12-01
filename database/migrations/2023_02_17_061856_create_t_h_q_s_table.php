<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTHQSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('thqs', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('phone');
            $table->string('cnic');
            $table->string('certificate_no');
            $table->string('certificate_image');
            $table->string('province');
            $table->string('district');
            $table->string('board');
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
        Schema::dropIfExists('t_h_q_s');
    }
}
