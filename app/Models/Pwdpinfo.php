<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pwdpinfo extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'pwdpinfos';
    
    public function users()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function pwdpedus() {
        return $this->hasMany(Pwdpedu::class,'pwdpinfos_id');
    }

    public function pwdpjobs() {
        return $this->hasMany(Pwdpjob::class,'pwdpinfos_id');
    }
    public function pwdpjob2s() {
        return $this->hasOne(Pwdpjob2::class,'pwdpinfos_id');
    }
    public function pwdpfiles(){
        return $this->hasMany(Pwdpfile::class,'pwdpinfos_id');
    }
    
    public function appointments(){
        return $this->hasOne(Appointment::class,'pwdpinfos_id');

    }
    public function docforms(){
        return $this->hasOne(Docform::class,'pwdpinfos_id');

    }
    
    public function  assessmentreports(){
        return $this->hasOne(Assessmentreport::class,'pwdpinfos_id');

    }
  
}


