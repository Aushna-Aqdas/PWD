<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thqusers extends Model
{
    use HasFactory;

    protected $table = 'thqusers';
    protected $fillable = ['user_id','pwdpinfos_id','province','district','division','division','board'];
}
