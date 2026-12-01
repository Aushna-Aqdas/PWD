<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('building_approval_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')
                  ->constrained('buildings')
                  ->onDelete('cascade');
            $table->foreignId('approval_id')
                  ->constrained('building_approvals')
                  ->onDelete('cascade');

            $table->enum('action', [
                'submitted',
                'approved_certificate',
                'approved_challan',
                'rejected_re_inspection'
            ]);

            $table->foreignId('performed_by')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->text('remarks')->nullable();
            $table->string('previous_status', 50)->nullable();
            $table->string('new_status', 50)->nullable();

            $table->timestamps();

            // Indexes
            $table->index('building_id');
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_approval_logs');
    }
};