<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pwdpedu extends Model



    {
        use HasFactory;
        protected $guarded = [];
        public $timestamps = false;
        
        protected $table = 'pwdpedus';
      
        
        public function pwdpinfos()
        {
            return $this->belongsTo(Pwdpinfo::class,'pwdpinfos_id');
        }
    }


    