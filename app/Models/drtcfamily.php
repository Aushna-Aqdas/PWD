<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class drtcfamily extends Model
{
    use HasFactory;
    protected $guarded = [];
    // public $timestamps = false;
    
    protected $table = 'drtcfamilies';
  
    
    public function formdrtcs()
    {
        return $this->belongsTo(formdrtc::class,'formdrtcs_id');
    }
    
}
