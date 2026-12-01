<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentChangeHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {Schema::create('appointment_change_histories', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('appointment_id'); // pwdpinfos.id (or schedules id, per your appointment record)
    $table->string('change_type'); // 'board' or 'district'
    $table->unsignedBigInteger('previous_district_id')->nullable();
    $table->unsignedBigInteger('previous_board_id')->nullable();
    $table->unsignedBigInteger('new_district_id')->nullable();
    $table->unsignedBigInteger('new_board_id')->nullable();
    $table->unsignedBigInteger('changed_by');
    $table->text('remarks')->nullable();
    $table->timestamp('changed_at')->useCurrent();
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
        Schema::dropIfExists('appointment_change_histories');
    }
}
