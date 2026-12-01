<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formdrtc extends Model
{
    use HasFactory;
        protected $guarded = [];
       
        
        protected $table = 'formdrtcs';
      
        
        public function pwdpinfos()
        {
            return $this->belongsTo(Pwdpinfo::class,'pwdpinfos_id');
        }
        public function  drtcfamilies(){
            return $this->hasOne(drtcfamily::class,'formdrtcs_id');
    
        }
        
        public function setgcAttribute($value)
        {
            $this->attributes['gc'] = json_encode($value);
        }
        public function getgcAttribute($value)
        {
            return   $this->attributes['gc'] = json_encode($value);
        }
}
