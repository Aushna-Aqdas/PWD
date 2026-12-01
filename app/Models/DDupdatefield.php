<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DDupdatefield extends Model
{
    use HasFactory;

    protected $table = 'ddupdatefields';
    protected $fillable = ['dd_id','pwdpinfos_id','pwdp_firstname','pwdp_cnic','pwdp_qualification','pwdp_phone','ass_regnum','ass_fittowork','doc_typeofd', 'doc_causeofd', 'doc_natureofd', 'doc_reportfile2'];
    
}
