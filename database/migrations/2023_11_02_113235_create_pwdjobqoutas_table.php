<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePwdjobqoutasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pwdjobqoutas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id')->nullable();
            $table->mediumText('department_id')->nullable();
            $table->mediumText('post_id')->nullable();
            $table->string('pcrdp')->nullable();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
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
        Schema::dropIfExists('pwdjobqoutas');
    }
}
