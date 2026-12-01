<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountStatusLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_status_logs', function (Blueprint $table) {
    $table->id();
    $table->string('account_no');
    $table->string('cnic');
    $table->string('status');
    $table->timestamp('datetime');
    $table->timestamps(); // includes created_at and updated_at
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('account_status_logs');
    }
}
