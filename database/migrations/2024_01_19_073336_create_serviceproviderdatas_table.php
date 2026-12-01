<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceproviderdatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('serviceproviderdatas', function (Blueprint $table) {
            $table->id();
            $table->string('provider_id');
            $table->string('user_id');
            $table->string('cnic')->nullable();
            $table->string('phoneno')->nullable();
            $table->string('province')->nullable();
            $table->string('division')->nullable();
            $table->string('tehsil')->nullable();
            $table->string('board')->nullable();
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
        Schema::dropIfExists('serviceproviderdatas');
    }
}
