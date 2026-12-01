<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditUsersRequest extends Model
{
    protected $table = 'editusersrequests';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phoneno',
        'cnic',
        'password',
        'district_id',
        'board_id',
        'tehsil_id',
        'role_ids',
        'role_names',
        'approval',
    ];

    // Ye optional hai – agar date format change karna ho to
    protected $dates = ['updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}