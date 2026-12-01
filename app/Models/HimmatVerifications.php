<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HimmatVerifications extends Model
{
    use HasFactory;
    protected $fillable = [
    'verifier_id',
    'himmat_id',
    'district',
    'tehsil',
    'board',
    'picture',
    'verification_status',
    'verified_date',
    'status_remarks',
    'employment_status',
    'designation',
    'govt_employe',
    'longitude',
    'latitude',
    'beneficiary_info',
    'cnic_issuedate',
    ];
    protected $table = 'hc_verifier';
}
