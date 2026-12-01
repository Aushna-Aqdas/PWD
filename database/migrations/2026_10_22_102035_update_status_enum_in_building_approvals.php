<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `building_approvals` MODIFY `status` ENUM('pending', 'certificate_approved', 'challan_approved', 'rejected_re_inspection', 'report_generated') DEFAULT 'pending'");

        DB::statement("ALTER TABLE `building_approval_logs` MODIFY `action` ENUM('submitted', 'approved_certificate', 'approved_challan', 'rejected_re_inspection', 'report_generated') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `building_approvals` MODIFY `status` ENUM('pending', 'certificate_approved', 'challan_approved', 'rejected_re_inspection') DEFAULT 'pending'");
        
        DB::statement("ALTER TABLE `building_approval_logs` MODIFY `action` ENUM('submitted', 'approved_certificate', 'approved_challan', 'rejected_re_inspection') NOT NULL");
    }
};