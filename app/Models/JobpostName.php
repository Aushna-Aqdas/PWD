<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobpostName extends Model
{
    use HasFactory;
    protected $table = 'jobpostnames';
    protected $fillable = [
        'id','postname','subdepartment_id','created_id', 'updated_at'
    ];
}
