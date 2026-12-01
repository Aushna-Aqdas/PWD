<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TopUpUserSeeder extends Seeder
{
    public function run()
    {
        $role = Role::firstOrCreate([
            'name' => 'TopUp',
            'guard_name' => 'web',
        ]);

        $email = 'topup@dpmis.local';
        $password = 'TopUp@123';

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'TopUp Operator',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        if (!$user->hasRole('TopUp')) {
            $user->assignRole($role);
        }

        if ($this->command) {
            $this->command->info('TopUp user ready.');
            $this->command->info("Email: {$email}");
            $this->command->info("Password: {$password}");
            $this->command->info('Role: TopUp');
        }
    }
}
