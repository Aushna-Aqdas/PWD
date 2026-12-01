<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesForDdDashboard extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Add indexes for updateddetails table
        if (Schema::hasTable('updateddetails')) {
            Schema::table('updateddetails', function (Blueprint $table) {
                $table->index('pwdpinfo_id');
                $table->index(['created_at', 'approval']);
            });
        }

        // Add indexes for users table
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index('district');
            });
        }

        // Add indexes for docforms table
        if (Schema::hasTable('docforms')) {
            Schema::table('docforms', function (Blueprint $table) {
                $table->index(['pwdpinfos_id', 'typeofd']);
                $table->index('created_at');
            });
        }

        // Add indexes for assessmentreports table
        if (Schema::hasTable('assessmentreports')) {
            Schema::table('assessmentreports', function (Blueprint $table) {
                $table->index(['pwdpinfos_id', 'adistrict']);
                $table->index('regn');
            });
        }

        // Add indexes for pwdpinfos table
        if (Schema::hasTable('pwdpinfos')) {
            Schema::table('pwdpinfos', function (Blueprint $table) {
                $table->index('user_id');
                $table->index('regdate');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop indexes from updateddetails table
        if (Schema::hasTable('updateddetails')) {
            Schema::table('updateddetails', function (Blueprint $table) {
                $table->dropIndex(['pwdpinfo_id']);
                $table->dropIndex(['created_at', 'approval']);
            });
        }

        // Drop indexes from users table
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex(['district']);
            });
        }

        // Drop indexes from docforms table
        if (Schema::hasTable('docforms')) {
            Schema::table('docforms', function (Blueprint $table) {
                $table->dropIndex(['pwdpinfos_id', 'typeofd']);
                $table->dropIndex(['created_at']);
            });
        }

        // Drop indexes from assessmentreports table
        if (Schema::hasTable('assessmentreports')) {
            Schema::table('assessmentreports', function (Blueprint $table) {
                $table->dropIndex(['pwdpinfos_id', 'adistrict']);
                $table->dropIndex(['regn']);
            });
        }

        // Drop indexes from pwdpinfos table
        if (Schema::hasTable('pwdpinfos')) {
            Schema::table('pwdpinfos', function (Blueprint $table) {
                $table->dropIndex(['user_id']);
                $table->dropIndex(['regdate']);
            });
        }
    }
}
