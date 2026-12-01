<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pwdpjob extends Model
{
    use HasFactory;
    protected $guarded = [];
    // protected $primaryKey = 'id';
    protected $table = 'pwdpjobs';
    public function pwdpinfos()
    {
        return $this->belongsTo(Pwdpinfo::class,'pwdpinfos_id');
    }
}
