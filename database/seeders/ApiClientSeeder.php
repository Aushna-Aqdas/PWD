<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApiClient;
use Illuminate\Support\Facades\Hash;

class ApiClientSeeder extends Seeder
{
    public function run()
    {
        // Create test clients
        ApiClient::create([
            'username' => 'test_client',
            'secret_key' => Hash::make('Test@123'),
        ]);

        ApiClient::create([
            'username' => 'pitb_official',
            'secret_key' => Hash::make('PITB@2026#Secret'),
        ]);

        ApiClient::create([
            'username' => 'nadra_integration',
            'secret_key' => Hash::make('NADRA@2026#Secret'),
        ]);

        $this->command->info('✓ API Clients seeded successfully!');
        $this->command->info('Test Client - Username: test_client, Secret: Test@123');
    }
}