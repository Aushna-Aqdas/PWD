<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PSPA extends Model
{
    use HasFactory;
    protected $table = 'pspas';
    protected $fillable = ['id', 'pwdpinfo_id','service', 'todate', 'fromdate', 'organization', 'created_at', 'updated_at'];
}
