<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReassessmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reassessments', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('pwdpinfos_id');
            $table->string('reassess');
            $table->string('reassessreason');
            $table->string('reassessremarks');
            $table->string('reassessfile');
            $table->string('ddarequest');
            $table->string('appoint');
            $table->string('ddv');
            $table->string('mdfillform');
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
        Schema::dropIfExists('reassessments');
    }
}
