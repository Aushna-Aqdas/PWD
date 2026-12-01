<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model

{
    use HasFactory;

    protected $table = 'buildings';

    protected $fillable = [
        'buildingname',
        'buildingaddress',
        'longitude',
        'latitude',
        'buildingtype',
        'buildingcity',
        'buildingownership',
        'payableamount',
        'remarks',
        'focalperson',
        'phoneno',
        'cnicno',
        'submitted_by',
        'first_viewed_at',
        'certificate_number',
        'certificate_issued_at',
        'certificate_expiry_date'
    ];

    protected $casts = [
        'first_viewed_at' => 'datetime',
        'certificate_issued_at' => 'datetime',
        'certificate_expiry_date' => 'date',
    ];

    public function factors()
    {
        return $this->hasMany(BuildingFactor::class);
    }

    public function payments()
    {
        return $this->hasMany(BuildingPayment::class, 'building_id');
    }
 public function approvals()
    {
        return $this->hasMany(BuildingApproval::class);
    }

    public function latestApproval()
    {
        return $this->hasOne(BuildingApproval::class)->latestOfMany();
    }

    public function approvalLogs()
    {
        return $this->hasMany(BuildingApprovalLog::class);
    }
    public function hasValidCertificate()
    {
        return $this->certificate_number && 
               $this->certificate_expiry_date && 
               $this->certificate_expiry_date >= now();
    }
  public function isPending()
    {
        return $this->latestApproval?->status === 'pending';
    }

    public function isCertificateApproved()
    {
        return $this->latestApproval?->status === 'certificate_approved';
    }

    public function isChallanApproved()
    {
        return $this->latestApproval?->status === 'challan_approved';
    }

    public function isRejected()
    {
        return $this->latestApproval?->status === 'rejected_re_inspection';
    }
}