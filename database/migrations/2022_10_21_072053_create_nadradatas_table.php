<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNadradatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nadradatas', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('pwdpinfos_id');
            $table->string('prev_cnic');
            $table->string('new_cnic');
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
        Schema::dropIfExists('nadradatas');
    }
}
