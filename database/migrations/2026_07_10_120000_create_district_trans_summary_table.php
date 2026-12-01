<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateDistrictTransSummaryTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('district_trans_summary')) {
            DB::statement("
                CREATE TABLE district_trans_summary (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    district VARCHAR(20) NOT NULL,
                    batch_no VARCHAR(20) NOT NULL,
                    trans_tag VARCHAR(10) NOT NULL,
                    side ENUM('credit', 'debit') NOT NULL,
                    total_count INT UNSIGNED NOT NULL DEFAULT 0,
                    execution_time TIME NULL,
                    updated_by VARCHAR(50) NULL,
                    last_updated TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_district_batch_trans_side (district, batch_no, trans_tag, side),
                    KEY idx_district_batch (district, batch_no),
                    KEY idx_batch_trans_side (batch_no, trans_tag, side)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        if (!Schema::hasTable('district_trans_summary_stg')) {
            DB::statement("
                CREATE TABLE district_trans_summary_stg (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    district VARCHAR(20) NOT NULL,
                    batch_no VARCHAR(20) NOT NULL,
                    trans_tag VARCHAR(10) NOT NULL,
                    side ENUM('credit', 'debit') NOT NULL,
                    total_count INT UNSIGNED NOT NULL DEFAULT 0,
                    execution_time TIME NULL,
                    updated_by VARCHAR(50) NULL,
                    last_updated TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_stg_district_batch_trans_side (district, batch_no, trans_tag, side),
                    KEY idx_stg_side (side)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }
    }

    public function down()
    {
        Schema::dropIfExists('district_trans_summary_stg');
        Schema::dropIfExists('district_trans_summary');
    }
}
