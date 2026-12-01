<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessmentreport extends Model
{
    use HasFactory;
    protected $guarded = [];
    public $timestamps = false;
    
    protected $table = 'assessmentreports';
  
    
    public function pwdpinfos()
    {
        return $this->belongsTo(Pwdpinfo::class,'pwdpinfos_id');
    }
}
