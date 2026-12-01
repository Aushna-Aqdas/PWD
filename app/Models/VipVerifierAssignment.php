<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipVerifierAssignment extends Model
{
    protected $table = 'vip_verifier_assignments';

    protected $fillable = [
        'pwdpinfos_id',
        'verifier_id',
        'status',
    ];

    public function applicant()
    {
        return $this->belongsTo(Pwdpinfo::class, 'pwdpinfos_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verifier_id');
    }
}