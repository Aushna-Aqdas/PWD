<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scale extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get the posts for this scale.
     */
    public function jobquotas()
    {
        return $this->hasMany(Jobquota::class, 'scale', 'name');
    }
}