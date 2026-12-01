<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountExpiryDormancyLogsTable extends Migration
{
    public function up()
    {
        Schema::create('account_expiry_dormancy_logs', function (Blueprint $table) {
            $table->id();
            $table->string('cnic');
            $table->string('account_no');
            $table->string('phone_no')->nullable();
            $table->string('state_code');
            $table->timestamp('datetime');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['account_no', 'datetime']);
            $table->index(['cnic', 'datetime']);
        });

        Schema::create('uat_account_expiry_dormancy_logs', function (Blueprint $table) {
            $table->id();
            $table->string('cnic');
            $table->string('account_no');
            $table->string('phone_no')->nullable();
            $table->string('state_code');
            $table->timestamp('datetime');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['account_no', 'datetime']);
            $table->index(['cnic', 'datetime']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('uat_account_expiry_dormancy_logs');
        Schema::dropIfExists('account_expiry_dormancy_logs');
    }
}
