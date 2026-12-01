<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasheman extends Model
{
    use HasFactory;
    protected $table = 'nashemans';
    protected $fillable = [
        'pwdpinfo_id',
        'district_id',
        'center_id',
        'qualification_id',
        'course_id',
        'duration',
        'registrationdate',
        'residence',
        'residence',
        'residence',
        'residence',
    ];
}
