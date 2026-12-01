<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonthlyReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monthly_reports', function (Blueprint $table) {
            $table->id();
             $table->string('user_id');
            $table->string('district_id');
            $table->string('date');
            $table->bigInteger('Complaints_Filed');
            $table->bigInteger('Complaints_Received');
            $table->bigInteger('Pending_Complaints');
            $table->bigInteger('Referred_PCRDP');
            $table->bigInteger('Establishment_Visited');
            $table->bigInteger('Applying_Job_Private');
            $table->bigInteger('Placed_Private');
            $table->string('Employed_Sector');
            $table->bigInteger('Meetings');
            $table->bigInteger('Funds');
            $table->bigInteger('Disability_Certificate');
            $table->string('DFC');
            $table->bigInteger('Applying_Job');
            $table->bigInteger('Vacancies');
            $table->bigInteger('Regular_Employment');
            $table->bigInteger('Visited_DMC');
            $table->bigInteger('Placed_job');
            $table->string('Database');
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
        Schema::dropIfExists('monthly_reports');
    }
}
