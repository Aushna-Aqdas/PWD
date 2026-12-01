<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AppointmentChangeHistory extends Model
{
    protected $table = 'appointment_change_histories';
    protected $guarded = []; // history rows are never updated/deleted, only inserted
}