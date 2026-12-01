<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHcbopResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hcbop_responses', function (Blueprint $table) {
            $table->id();
            $table->string('cnic');
            $table->string('responseCode')->nullable();
            $table->string('responseMessage')->nullable();
            $table->string('retrieval_Reference_Number')->nullable();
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
        Schema::dropIfExists('hcbop_responses');
    }
}
