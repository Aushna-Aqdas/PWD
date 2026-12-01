<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTotalapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('totalaps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('province_id');
            $table->string('Deaf_Dumb')->nullable();
            $table->string('Hearing_Impaired')->nullable();
            $table->string('Hemophilia_and_Non-Willebrand_Disease')->nullable();
            $table->string('Intellectual_Impaired')->nullable();
            $table->string('Medicine_Treatment')->nullable();
            $table->string('Neurological_Disorder')->nullable();
            $table->string('Physical_Impaired')->nullable();
            $table->string('Skin')->nullable();
            $table->string('Visually_Impaired')->nullable();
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
        Schema::dropIfExists('totalaps');
    }
}
