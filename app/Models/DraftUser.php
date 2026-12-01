<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DraftUser extends Model
{
    use HasFactory;

    protected $table = 'draft_users';
    protected $fillable =
    [
    'user_id', 'firstname', 'lastname', 'relationship', 'father_spouse_name', 'gender', 'agegroup',
    'dob', 'qualification', 'maritalstatus', 'depfamily', 'religion', 'typeofd', 'causeofd', 'paddress', 'ppaddress', 'nationality',
    'province','district','tehsil', 'phone', 'regdate', 'disabiltycnic', 'aboutcnic', 'uniname', 'degreename', 'majorsub', 'grade', 
    'passingyear', 'companyname', 'jobtype', 'designation', 'jobfrom', 'jobto', 'experience', 'achivements', 'suitablejob'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
