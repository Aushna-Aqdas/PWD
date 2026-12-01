<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUpdatedphonenosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('updatedphonenos', function (Blueprint $table) {
            $table->id();
            $table->string('cnic');
            $table->string('account_number');
            $table->string('prev_phone_number');
            $table->string('updated_phoneno');
            $table->string('description');
            $table->string('refnumber');
            $table->string('branchcode');
            $table->string('datetime');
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
        Schema::dropIfExists('updatedphonenos');
    }
}
