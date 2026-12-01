<?php
// app/Models/BoardRoom.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoardRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'district_id',
        'board_id',
        'room_number',
        'room_name',
        'board_member_name',
        'reception',
        'contact_number',
        'department_name',     // Add this
        'hospital_full_name',  // Add this
        'direction_to_reach'
    ];

    public function district()
    {
        return $this->belongsTo(Bdistrict::class, 'district_id');
    }

    public function board()
    {
        return $this->belongsTo(Mboard::class, 'board_id');
    }
}
