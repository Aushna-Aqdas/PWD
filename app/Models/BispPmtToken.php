<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BispPmtToken extends Model
{
    protected $table = 'bisp_pmt_tokens';

    protected $fillable = [
        'username',
        'token',
        'token_expiry',
    ];

    protected $casts = [
        'token_expiry' => 'datetime',
    ];
}
