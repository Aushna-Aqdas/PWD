<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $table = 'pwddepartments';
    protected $fillable = [
        'id','name', 'created_at', 'updated_at'
    ];
}
