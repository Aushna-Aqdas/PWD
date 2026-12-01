<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pwdpfile extends Model
{
    use HasFactory;
    protected $guarded = [];
    
    
    protected $table = 'pwdpfiles';
  
    
    public function pwdpinfos()
    {
        return $this->belongsTo(Pwdpinfo::class,'pwdpinfos_id');
    }
}