<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDuplicateToHcboptransResponsesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('hcboptrans_responses', 'duplicate')) {
            Schema::table('hcboptrans_responses', function (Blueprint $table) {
                $table->tinyInteger('duplicate')->default(0)->after('retrieval_Reference_Number');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('hcboptrans_responses', 'duplicate')) {
            Schema::table('hcboptrans_responses', function (Blueprint $table) {
                $table->dropColumn('duplicate');
            });
        }
    }
}
