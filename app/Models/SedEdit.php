<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SedEdit extends Model
{
    use HasFactory;

    protected $table = 'sededits';

    protected $fillable = [
        'pwdpinfos_id',
        'fieldname',
        'changein_fields',
    ];
}
