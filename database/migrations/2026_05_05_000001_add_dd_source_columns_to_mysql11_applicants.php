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

        if (!$schema->hasTable('applicants')) {
            return;
        }

        $schema->table('applicants', function (Blueprint $table) use ($schema) {
            if (!$schema->hasColumn('applicants', 'source')) {
                $table->string('source', 32)->default('general')->after('id');
            }
        });

        $conn = DB::connection($this->connection());
        $indexedCols = collect($conn->select('SHOW INDEX FROM applicants'))
            ->pluck('Column_name');

        foreach (['idx_applicants_dd_source' => 'source', 'idx_applicants_swoid' => 'swoid'] as $idx => $column) {
            if ($indexedCols->contains($column)) {
                continue;
            }
            try {
                $conn->statement("ALTER TABLE applicants ADD INDEX {$idx} ({$column})");
                $indexedCols->push($column);
            } catch (\Throwable $e) {
                // Duplicate or incompatible DB version
            }
        }

        DB::connection($this->connection())->statement(
            "UPDATE applicants SET source = COALESCE(NULLIF(TRIM(source), ''), 'general') WHERE source IS NULL OR TRIM(IFNULL(source, '')) = ''"
        );
        DB::connection($this->connection())->statement(
            "UPDATE applicants SET source = 'general' WHERE source NOT IN ('general', 'mkb_adwc')"
        );
    }

    public function down(): void
    {
        // Intentionally left no-op for source/index stabilization migration.
    }
};
