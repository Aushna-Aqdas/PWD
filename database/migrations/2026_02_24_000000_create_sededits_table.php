<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sededits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->string('fieldname', 255);
            $table->string('changein_fields', 255);
            $table->timestamps(6);

            // add foreign key if desired
            // $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sededits');
    }
};