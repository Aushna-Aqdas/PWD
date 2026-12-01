<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pwdpjob2 extends Model
{
    use HasFactory;
    protected $guarded = [];
    // protected $primaryKey = 'id';
    protected $table = 'pwdpjob2s';
    public function pwdpinfos()
    {
        return $this->belongsTo(Pwdpinfo::class,'pwdpinfos_id');
    }
}
