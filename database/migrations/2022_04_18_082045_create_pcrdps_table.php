<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePcrdpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pcrdps', function (Blueprint $table) {
            $table->id();
            $table->string('pname');
            $table->string('paddress');
            $table->string('ppno');
            $table->string('peaddress');
            $table->integer('te');
            $table->integer('tpe');
            $table->integer('prate');
            $table->integer('tamount');
            $table->date('pdate');
            $table->string('cheque');
            $table->string('cfile');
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
        Schema::dropIfExists('pcrdps');
    }
}
