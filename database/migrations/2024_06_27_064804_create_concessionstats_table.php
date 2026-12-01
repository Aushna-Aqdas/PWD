<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConcessionstatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('concessionstats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();    
            $table->unsignedBigInteger('pwdpinfos_id')->unique();    
            $table->integer('drtc')->default(0);
            $table->integer('bm')->default(0);
            $table->integer('enabled')->default(0);
            $table->integer('zakat')->default(0);
            $table->integer('pspa')->default(0);
            $table->integer('bisp')->default(0);
            $table->integer('job')->default(0);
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
        Schema::dropIfExists('concessionstats');
    }
}
