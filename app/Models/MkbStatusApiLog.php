<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MkbStatusApiLog extends Model
{
    protected $connection = 'mysql10';

    protected $table = 'mkb_status_api_logs';

    protected $fillable = [
        'endpoint',
        'cnic',
        'application_id',
        'marriage_grant_remote_id',
        'status_code',
        'api_user_id',
        'success',
        'message',
        'request_data',
        'response_data',
        'updated_fields',
    ];
}
