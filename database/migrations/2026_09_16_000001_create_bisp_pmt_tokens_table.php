<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bisp_pmt_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->text('token');
            $table->timestamp('token_expiry')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bisp_pmt_tokens');
    }
};
