@ -0,0 +1,37 @@
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('hc_guardian_updates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id')->nullable();
            $table->unsignedBigInteger('registrations_id')->nullable();
            $table->string('account_no')->nullable();
            $table->string('name')->nullable();
            $table->string('relationship')->nullable();
            $table->string('father_spouse_name')->nullable();
            $table->string('cnic')->nullable();
            $table->string('phone')->nullable();
            $table->date('dob')->nullable();
            $table->date('cnic_issuedate')->nullable();
            $table->string('gender')->nullable();
            $table->string('district')->nullable();
            $table->string('tehsil')->nullable();
            $table->string('batch_no')->nullable();
            $table->text('address')->nullable();
            $table->boolean('trans_send')->default(false);
            $table->unsignedBigInteger('campofficer_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hc_guardian_updates');
    }
};