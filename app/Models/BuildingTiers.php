<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingTiers extends Model

{
    use HasFactory;

    protected $table = 'building_tiers';

    protected $fillable = [
        'tier_code',
        'tier_name',
        'is_mandatory',
        'display_order'
    ];

    public static function getByCode($tierCode)
    {
        return self::where('tier_code', $tierCode)->first();
    }

    public static function getMandatoryTiers()
    {
        return self::where('is_mandatory', 1)
            ->orderBy('display_order')
            ->get();
    }

    public static function getAllTiers()
    {
        return self::orderBy('display_order')->get();
    }

    public static function getTierName($tierId)
    {
        $tier = self::find($tierId);
        return $tier ? $tier->tier_name : 'Unknown';
    }

    public function categories()
    {
        return $this->hasMany(BuildingCategories::class, 'tier_id');
    }
}