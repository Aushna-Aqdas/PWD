<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DDutilization extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','division','district','balance','profit', 'date'
    ];
}
