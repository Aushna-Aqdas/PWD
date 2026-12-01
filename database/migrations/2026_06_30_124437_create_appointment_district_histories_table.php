<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentDistrictHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('appointment_district_histories', function (Blueprint $table) {
        $table->id();
        $table->string('pwdpin')->nullable();
        $table->unsignedBigInteger('appointment_id');
        $table->unsignedBigInteger('previous_district')->nullable();
        $table->unsignedBigInteger('previous_board')->nullable();
        $table->unsignedBigInteger('new_district')->nullable();
        $table->unsignedBigInteger('new_board')->nullable();
        $table->unsignedBigInteger('changed_by')->nullable();
        $table->timestamp('changed_at')->nullable();
        $table->string('remarks')->nullable();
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
        Schema::dropIfExists('appointment_district_histories');
    }
}
