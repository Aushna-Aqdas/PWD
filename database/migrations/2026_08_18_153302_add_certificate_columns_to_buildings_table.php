<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            if (!Schema::hasColumn('buildings', 'certificate_number')) {
                $table->string('certificate_number', 50)->nullable()->after('first_viewed_at');
            }

            if (!Schema::hasColumn('buildings', 'certificate_issued_at')) {
                $table->timestamp('certificate_issued_at')->nullable()->after('certificate_number');
            }

            if (!Schema::hasColumn('buildings', 'certificate_expiry_date')) {
                $table->date('certificate_expiry_date')->nullable()->after('certificate_issued_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('buildings', 'certificate_expiry_date')) {
                $columns[] = 'certificate_expiry_date';
            }
            if (Schema::hasColumn('buildings', 'certificate_issued_at')) {
                $columns[] = 'certificate_issued_at';
            }
            if (Schema::hasColumn('buildings', 'certificate_number')) {
                $columns[] = 'certificate_number';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
    
};
