<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExceptionLog extends Model
{
    protected $fillable = [
        'exception_class',
        'message',
        'route',
        'url',
        'method',
        'file',
        'line',
        'trace',
        'user_id',
        'ip_address',
        'input',
    ];
}
