<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    use HasFactory;
    protected $table = 'guardians';
    protected $primaryKey = 'id';
    protected $fillable = ['pwdpinfos_id', 'firstname', 'lastname', 'cnic', 'phoneno', 'created_at', 'updated_at'];
    public $timestamps = false;
}
