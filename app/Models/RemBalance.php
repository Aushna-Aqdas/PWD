<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RemBalance extends Model
{
    use HasFactory;
    protected $fillable = [
        'currentbalance','district'
    ];
}
