<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bisp_pmt_logs', function (Blueprint $table) {
            $table->id();
            $table->string('cnic', 20)->nullable()->index();
            $table->string('endpoint', 100)->nullable();
            $table->string('method', 10)->nullable();
            $table->text('request_payload')->nullable();
            $table->integer('response_status')->nullable();
            $table->longText('response_body')->nullable();
            $table->text('error_message')->nullable();
            $table->boolean('record_found')->nullable();
            $table->string('pmt_score', 50)->nullable();
            $table->string('household_id', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bisp_pmt_logs');
    }
};
