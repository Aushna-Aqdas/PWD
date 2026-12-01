<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BDivision;      
use App\Models\Bdistrict;     
use App\Models\BTehsil; 

class Establishment extends Model
{
    use HasFactory;

    protected $table = 'pwd_establishments';

    protected $fillable = [
        // Section 1
        'establishment_type',

        // Section 2
        'division_id', 'district_id', 'tehsil_id',

        // Section 3
        'name', 'google_map', 'address',

        // Section 4
        'owner_name', 'manager_hr_name', 'hr_cnic','contact_number',

        // Section 5
        'number_of_visits', 'inspection_date', 'ad_supervisor',
        'geographical_picture', 'gps_location', 'latitude', 'longitude', 'capture_type',

        // Section 6
        'crpd_form1_date', 'crpd_form2_date', 'crpd_form3_date',

        // Section 7
        'total_employees', 'quota_3_percent',

        // Section 8
        'physical_impaired', 'hearing_impaired', 'visual_impaired',
        'intellectual_impaired', 'deaf_dumb', 'total_pwds',

        // Section 9
        'deficiency', 'total_wage',

        // Section 10
        'month', 'quarter', 'year',

        // Section 11
        'notice_1', 'notice_2', 'notice_3', 'notice_4',

        // Section 12
        'psid_number', 'generated_date', 'deposited_amount',
        'cheque_number', 'remaining_amount',

        // Section 13
        'private_complaint', 'recommendations_cro', 'remarks',

        // Section 14
        'status',

        // Tracking
        'created_by',
    ];

    protected $casts = [
        'inspection_date' => 'datetime',
        'crpd_form1_date' => 'date',
        'crpd_form2_date' => 'date',
        'crpd_form3_date' => 'date',
        'generated_date' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'total_wage' => 'decimal:2',
        'deposited_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];
 public function division()
    {
        return $this->belongsTo(BDivision::class, 'division_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(Bdistrict::class, 'district_id', 'id');
    }

    public function tehsil()
    {
        return $this->belongsTo(BTehsil::class, 'tehsil_id', 'id');
    }
}