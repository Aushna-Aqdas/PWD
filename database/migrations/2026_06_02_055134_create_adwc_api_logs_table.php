<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::connection('mysql11')->create('adwc_api_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->unsignedBigInteger('adwc_application_id')->nullable();
            $table->string('stage', 50)->nullable();
            $table->json('request_payload')->nullable();
            $table->integer('response_status')->nullable();
            $table->json('response_body')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('created_at')->nullable();
            
            $table->index('applicant_id');
            $table->index('stage');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::connection('mysql11')->dropIfExists('adwc_api_logs');
    }
};