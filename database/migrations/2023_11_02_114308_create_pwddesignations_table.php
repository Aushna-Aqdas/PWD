<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePwddesignationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pwddesignations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('name')->nullable();
            $table->mediumText('department_id')->nullable();
            $table->mediumText('subdepartment_id')->nullable();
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
        Schema::dropIfExists('pwddesignations');
    }
}
