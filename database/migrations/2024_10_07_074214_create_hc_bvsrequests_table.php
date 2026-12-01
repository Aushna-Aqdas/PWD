<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcBvsrequestsTable extends Migration
{
    public function up()
    {
        Schema::create('hc_bvsrequests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pwdpinfos_id')->constrained('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('campofficer_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->enum('card_no', ['yes', 'no']);
            $table->enum('bvs', ['yes', 'no']);
            $table->string('bvs_status');
            $table->string('remarks');
            $table->string('account_no');
            $table->string('camp_center');
            $table->date('date');
            $table->dateTime('datetime');
            $table->timestamps(); 
        });
    }

    public function down()
    {
        Schema::dropIfExists('hc_bvsrequests');
    }
}
