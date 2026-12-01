<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docform extends Model
{
    
    use HasFactory;
    protected $guarded = [];
    public $timestamps = false;
    protected $table = 'docforms';
    public function pwdpinfos()
    {
        return $this->belongsTo(Pwdpinfo::class,'pwdpinfos_id');
    }
    public function docprofiles()
    {
        return $this->belongsTo(Docprofile::class,'docprofile_id');
    }
}
