<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDrtcfamiliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('drtcfamilies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('formdrtc_id');
            $table->foreign('formdrtc_id')->references('id')->on('formdrtcs')->onDelete('cascade')->onUpdate('cascade');
            
            $table->string('name1')->nullable(); 
            $table->string('age1')->nullable(); 
            $table->string('disable1')->nullable(); 
            $table->string('monthly1')->nullable(); 
            $table->string('relation1')->nullable(); 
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
        Schema::dropIfExists('drtcfamilies');
    }
}
