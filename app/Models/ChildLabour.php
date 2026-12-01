<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildLabour extends Model
{
    use HasFactory;

    protected $connection = 'ccrs';
    protected $table = 'child_labour';

    protected $fillable = [
        'child_worker_name',
        'child_worker_age',
        'gender',
        'has_cnic',
        'cnic_b_form',
        'mobile',
        'going_to_school',
        'nature_of_work',
        'start_working_hours',
        'end_working_hours',
        'total_hours',
        'statement_summary',
        'worker_environment_picture',
        'district',
        'tehsil',
        'address',
        'inspection_id',
        'type',
        'ad_id',
        'forwarded'
    ];

    public function formBRecord()
    {
        return $this->hasOne(FormBRecord::class, 'child_labour_id');
    }

    public function ad()
    {
        return $this->belongsTo(User::class, 'ad_id');
    }
}