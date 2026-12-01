<?php

namespace Database\Seeders;

use App\Models\BuildingTiers;
use Illuminate\Database\Seeder;

class BuildingTiersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tiers = [
            [
                'tier_code' => 'tier1',
                'tier_name' => 'Tier 1: Basic Access',
                'is_mandatory' => 1,
                'display_order' => 1,
            ],
            [
                'tier_code' => 'tier2',
                'tier_name' => 'Tier 2: Functional Accessibility',
                'is_mandatory' => 1,
                'display_order' => 2,
            ],
            [
                'tier_code' => 'tier3',
                'tier_name' => 'Tier 3: Enhanced Accessibility',
                'is_mandatory' => 0,
                'display_order' => 3,
            ],
            [
                'tier_code' => 'tier4',
                'tier_name' => 'Tier 4: Advanced Accessibility',
                'is_mandatory' => 0,
                'display_order' => 4,
            ],
        ];

        foreach ($tiers as $tier) {
            BuildingTiers::updateOrCreate(
                ['tier_code' => $tier['tier_code']],
                $tier
            );
        }
    }
    
};
