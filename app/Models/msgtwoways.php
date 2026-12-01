<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class msgtwoways extends Model
{
    use HasFactory;
     protected $table = 'msgtwoways'; // explicit table name

    protected $fillable = [
        'from', 'to', 'sms', 'ts', 'smsc', 'coding',
        'charset', 'type', 'cnic', 'message', 'status',
        'created_at', 'updated_at'
    ];

    public $timestamps = true;
}
