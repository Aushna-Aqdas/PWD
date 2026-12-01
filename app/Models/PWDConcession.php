<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PWDConcession extends Model
{
    use HasFactory;
    protected $table = 'pwdconcessions';
    protected $fillable = [
        'pwdpinfos_id', 
    ];
}
