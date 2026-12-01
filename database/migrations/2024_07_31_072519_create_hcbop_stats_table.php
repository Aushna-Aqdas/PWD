<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcbopStatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hcbop_stats', function (Blueprint $table) {
            $table->id();
            $table->string('pwdpinfos_id');
            $table->string('cnic');
            $table->string('inquiry')->nullable();
            $table->string('registration')->nullable();
            $table->string('topup')->nullable();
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
        Schema::dropIfExists('hcbop_stats');
    }
}
