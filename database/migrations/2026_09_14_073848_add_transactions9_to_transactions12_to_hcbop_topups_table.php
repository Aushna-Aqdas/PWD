<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hcbop_topups', function (Blueprint $table) {

            $table->string('transactions9', 45)
                ->nullable()
                ->after('transactions8');

            $table->string('transactions10', 45)
                ->nullable()
                ->after('transactions9');

            $table->string('transactions11', 45)
                ->nullable()
                ->after('transactions10');

            $table->string('transactions12', 45)
                ->nullable()
                ->after('transactions11');

        });
    }

    public function down(): void
    {
        Schema::table('hcbop_topups', function (Blueprint $table) {

            $table->dropColumn([
                'transactions9',
                'transactions10',
                'transactions11',
                'transactions12',
            ]);

        });
    }
};