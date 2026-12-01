<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehiclesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $vehicles = [
            [
                'name' => 'Bicycle',
                'type' => 'own',
                'document' => ''
            ],
            [
                'name' => 'Handcycle',
                'type' => 'own',
                'document' => ''
            ],
            [
                'name' => 'Tricycle',
                'type' => 'own',
                'document' => ''
            ],
            [
                'name' => 'Tandem Bicycle',
                'type' => 'own',
                'document' => ''
            ],
            [
                'name' => 'Electric-Assist Bikes',
                'type' => 'own',
                'document' => 'required'
            ],
            [
                'name' => 'Motorbike',
                'type' => 'own',
                'document' => 'required'
            ],
            [
                'name' => 'Car',
                'type' => 'own',
                'document' => 'required'
            ],
            [
                'name' => 'Auto Rickshaw',
                'type' => 'own',
                'document' => 'required'
            ],
            [
                'name' => 'Van',
                'type' => 'own',
                'document' => 'required'
            ],
            [
                'name' => 'Motorbike',
                'type' => 'public',
                'document' => 'required'
            ],
            [
                'name' => 'Auto Rickshaw',
                'type' => 'public',
                'document' => 'required'
            ],
            [
                'name' => 'Taxi / Uber',
                'type' => 'public',
                'document' => 'required'
            ],
            [
                'name' => 'Van',
                'type' => 'public',
                'document' => 'required'
            ],
            [
                'name' => 'Bus Service',
                'type' => 'public',
                'document' => 'required'
            ],
            [
                'name' => 'Train Service',
                'type' => 'public',
                'document' => 'required'
            ],
            [
                'name' => 'More than one Vehicles',
                'type' => 'public',
                'document' => 'required'
            ],
        ];
        // method 1
        foreach ($vehicles as $item) {
            Vehicle::create($item);
        }
    }
}
