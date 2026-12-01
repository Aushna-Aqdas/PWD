<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BuildingSubCategories extends Model

{
    use HasFactory, SoftDeletes;

    protected $table = 'building_subcategories';

    protected $fillable = [
        'category_id',
        'name',
        'standard',
        'tier_id',
        'initial_fine',
        'improv_fine',
        'extra_fine',
        'resolution_time',
        'created_at',
        'updated_at'
    ];

    public function category()
    {
        return $this->belongsTo(BuildingCategories::class, 'category_id');
    }

    public static function getByTier($tierId)
    {
        return self::where('tier_id', $tierId)
            ->whereNull('deleted_at')
            ->get();
    }

    public static function getTier1()
    {
        return self::where('tier_id', 1)->whereNull('deleted_at')->get();
    }

    public static function getTier2()
    {
        return self::where('tier_id', 2)->whereNull('deleted_at')->get();
    }

    public static function getTier3()
    {
        return self::where('tier_id', 3)->whereNull('deleted_at')->get();
    }

    public static function getTier4()
    {
        return self::where('tier_id', 4)->whereNull('deleted_at')->get();
    }
}