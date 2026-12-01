<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingFactor extends Model
{
    use HasFactory;

    protected $table = 'building_factors';

    protected $fillable = [
        'building_id',
        'factor',
        'assessment',
        'fine',
        'picture',
        'updatedpicture',
        'created_at',
        'updated_at',
    ];

    // Each factor belongs to a Building
    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}
