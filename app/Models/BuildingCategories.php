<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BuildingCategories extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'building_categories';

    protected $fillable = [
        'name',
        'tier_id',
        'created_at',
        'updated_at'
    ];

    public function tier()
    {
        return $this->belongsTo(BuildingTiers::class, 'tier_id');
    }

    public function subcategories()
    {
        return $this->hasMany(BuildingSubCategories::class, 'category_id');
    }

    public static function getMandatoryTiers()
    {
        return BuildingTiers::where('is_mandatory', 1)
            ->orderBy('display_order')
            ->get();
    }
}