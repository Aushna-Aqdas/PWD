<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Vendor extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('board_id');
            $table->string('all_doc_s');
            $table->string('pwdinfo_id');
            $table->string('DC');
            $table->string('AR');
            $table->string('Scan');
            $table->string('Index');
            $table->string('Pic');
            $table->string('CNIC_front');
            $table->string('CNIC_back');
            $table->string('Bform');
            $table->string('Bcertificate');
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
        //
    }
}
