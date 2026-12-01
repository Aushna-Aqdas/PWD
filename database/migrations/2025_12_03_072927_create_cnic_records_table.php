<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCnicRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('cnic_records', function (Blueprint $table) {
            $table->id();
            $table->string('cnic', 15)->unique();
            $table->text('remarks')->nullable();
            $table->boolean('submitted')->default(0); // 1=Yes, 0=No
            $table->enum('status', ['active', 'inactive', 'pending'])->default('pending');
            $table->string('district'); // Added district field
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); // Added user_id with foreign key
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cnic_records');
    }
}