<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFundTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fund_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');    
            $table->unsignedBigInteger('hc_acc_id');    
            $table->string('transfer_amount');
            $table->string('transaction_no');
            $table->string('father_spouse_name');
            $table->string('gender');
            $table->string('cnic');
            $table->date('dob');
            $table->string('adate');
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
        Schema::dropIfExists('fund_transactions');
    }
}
