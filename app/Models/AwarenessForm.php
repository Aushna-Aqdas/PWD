<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwarenessForm extends Model
{
    use HasFactory;

    protected $table = 'awarenessform';

    // Updated to match your actual database columns
    protected $fillable = [
        'title_of_awareness',
        'date_time',
        'no_of_participants',
        'agenda',
        'objectives',
        'departments',      // Your database has 'departments' column (not department_id)
        'walk_away',        // Your database has this as VARCHAR
        'attachment',
        'district',
    ];

    protected $casts = [
        'date_time' => 'datetime',
        'no_of_participants' => 'integer',
        'walk_away' => 'string', // Your DB column is VARCHAR, so cast to string
        'district' => 'integer',
        'departments' => 'string',
    ];

    public $timestamps = true;
}