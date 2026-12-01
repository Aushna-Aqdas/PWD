<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BispPmtLog extends Model
{
    protected $table = 'bisp_pmt_logs';

    protected $fillable = [
        'cnic',
        'endpoint',
        'method',
        'request_payload',
        'response_status',
        'response_body',
        'error_message',
        'record_found',
        'pmt_score',
        'household_id',
    ];

    protected $casts = [
        'record_found' => 'boolean',
    ];
}
