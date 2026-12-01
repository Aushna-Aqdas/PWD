<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BTehsil extends Model
{
    use HasFactory;
    protected $table = 'btehsils';

    protected $fillable = ['id', 'name','bdistricts_id', 'created_at', 'updated_at'];
}
