<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HcBvsrequest extends Model
{
    use HasFactory;

   
    protected $table = 'hc_bvsrequests';


    protected $fillable = [
        'pwdpinfos_id',
        'campofficer_id',
        'card_no',
        'bvs',
        'bvs_status',
        'remarks',
        'account_no',
        'camp_center',
        'date',
        'datetime',
    ];

    
    public function pwdpinfo()
    {
        return $this->belongsTo(Pwdpinfo::class, 'pwdpinfos_id');
    }

    public function campofficer()
    {
        return $this->belongsTo(User::class, 'campofficer_id');
    }
}
