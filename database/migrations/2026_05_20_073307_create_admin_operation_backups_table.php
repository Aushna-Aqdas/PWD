<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminOperationBackupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up(): void
    {
        Schema::create('admin_operation_backups', function (Blueprint $table) {
            $table->id();
            $table->string('operation', 10);          // DELETE | UPDATE | INSERT
            $table->string('table_name', 100);         // which table was affected
            $table->string('record_id', 50)->nullable(); // id or pwdpinfos_id of the row
            $table->longText('backup_data');           // full row snapshot as JSON
            $table->string('operated_by', 100);        // admin email
            $table->timestamp('created_at')->useCurrent();
 
            // indexes for quick lookup
            $table->index('operation');
            $table->index('table_name');
            $table->index('record_id');
            $table->index('operated_by');
            $table->index('created_at');
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('admin_operation_backups');
    }
}
