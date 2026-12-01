<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    use HasFactory;
    protected $table = 'employers';
    protected $fillable = [
        'user_id',
        'department_id',
        'subdepartment_id',
        'company',
        'created_at',
        'updated_at',
    ];
}
