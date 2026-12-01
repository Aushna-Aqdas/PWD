<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sped_data_correct_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id')->index();
            $table->enum('action', ['approved', 'rejected']);
            $table->date('action_date');
            $table->unsignedBigInteger('action_by')->nullable();
            $table->string('remarks', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sped_data_correct_logs');
    }
};