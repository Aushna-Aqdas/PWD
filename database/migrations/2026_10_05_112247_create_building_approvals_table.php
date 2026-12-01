<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('building_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')
                  ->constrained('buildings')
                  ->onDelete('cascade');

            // Approval Type & Status
            $table->enum('approval_type', ['certificate', 'challan']);
            $table->enum('status', [
                'pending',
                'certificate_approved',
                'challan_approved',
                'rejected_re_inspection'
            ])->default('pending');

            // Tier Compliance Snapshot
            $table->boolean('tier1_compliant')->default(false);
            $table->boolean('tier2_compliant')->default(false);

            // Director Approval Info
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('director_remarks')->nullable();

            // Rejection Info
            $table->text('rejection_reason')->nullable();
            $table->text('previous_rejection_reason')->nullable();

            // Round Tracking
            $table->integer('approval_round')->default(1);
            $table->timestamp('re_inspection_requested_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['building_id', 'status']);
            $table->index('status');
            $table->index('approval_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_approvals');
    }
};