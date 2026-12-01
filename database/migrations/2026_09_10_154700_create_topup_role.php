<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

class CreateTopupRole extends Migration
{
    public function up()
    {
        Role::firstOrCreate([
            'name' => 'TopUp',
            'guard_name' => 'web',
        ]);
    }

    public function down()
    {
        Role::where('name', 'TopUp')->where('guard_name', 'web')->delete();
    }
}
