<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HimmatRecord extends Model
{
    protected $fillable = [
        'cnic', 'name',  'phone', 'district', 'remarks', 
        'director_remarks', 'status', 'is_verified', 'updated_by'
    ];

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function districtName()
    {
        return $this->belongsTo(Bdistrict::class, 'district', 'id');
    }
}