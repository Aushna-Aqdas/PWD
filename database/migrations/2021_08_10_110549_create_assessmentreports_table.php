<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssessmentreportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessmentreports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pwdpinfos_id');
            $table->foreign('pwdpinfos_id')->references('id')->on('pwdpinfos')->onDelete('cascade')->onUpdate('cascade');
            $table->string('aprovince'); 
            $table->string('adistrict'); 
            $table->string('aboard'); 
            $table->date('adate'); 
            $table->string('regnum')->nullable(); 
            $table->string('regb')->nullable(); 
            $table->string('regn')->nullable();
            $table->string('regdep')->nullable(); 
            $table->string('fittowork')->nullable();  
            $table->string('fitjob')->nullable(); 
            $table->string('prosthesis')->nullable();
            $table->string('dtraining')->nullable(); 
            $table->string('equipment')->nullable(); 
            $table->string('mtreatment')->nullable();
            $table->string('cmdhq')->nullable();
            $table->string('cmdhqverified')->nullable();
            $table->string('reasoncmdhq')->nullable();
            $table->string('vocationalm')->nullable();
            $table->string('vocationalmverified')->nullable();
            $table->string('reasonvocationalm')->nullable();
            $table->string('technicalm')->nullable();
            $table->string('technicalmverified')->nullable();
            $table->string('reasontechnicalm')->nullable();
            $table->string('swofficer')->nullable();
            $table->string('swofficerverified')->nullable();
            $table->string('reasonswofficer')->nullable();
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
        Schema::dropIfExists('assessmentreports');
    }
}
