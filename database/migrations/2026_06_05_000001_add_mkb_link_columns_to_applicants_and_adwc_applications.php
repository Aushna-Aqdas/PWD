<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected function connection(): string
    {
        return 'mysql11';
    }

    public function up(): void
    {
        $schema = Schema::connection($this->connection());

        if ($schema->hasTable('applicants')) {
            $schema->table('applicants', function (Blueprint $table) use ($schema) {
                if (! $schema->hasColumn('applicants', 'mkb_id')) {
                    $table->unsignedBigInteger('mkb_id')->nullable()->after('source');
                }
            });
        }

        if ($schema->hasTable('adwc_applications')) {
            $schema->table('adwc_applications', function (Blueprint $table) use ($schema) {
                if (! $schema->hasColumn('adwc_applications', 'mkb_applicant_id')) {
                    $table->unsignedBigInteger('mkb_applicant_id')->nullable()->after('mkb_user_id');
                }
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection($this->connection());

        if ($schema->hasTable('applicants') && $schema->hasColumn('applicants', 'mkb_id')) {
            $schema->table('applicants', function (Blueprint $table) {
                $table->dropColumn('mkb_id');
            });
        }

        if ($schema->hasTable('adwc_applications') && $schema->hasColumn('adwc_applications', 'mkb_applicant_id')) {
            $schema->table('adwc_applications', function (Blueprint $table) {
                $table->dropColumn('mkb_applicant_id');
            });
        }
    }
};
