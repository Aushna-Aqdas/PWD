<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingApproval extends Model
{
    use HasFactory;

    protected $table = 'building_approvals';

    protected $fillable = [
        'building_id',
        'approval_type',
        'status',
        'tier1_compliant',
        'tier2_compliant',
        'approved_by',
        'approved_at',
        'director_remarks',
        'rejection_reason',
        'previous_rejection_reason',
        'approval_round',
        're_inspection_requested_at',
    ];

    protected $casts = [
        'tier1_compliant' => 'boolean',
        'tier2_compliant' => 'boolean',
        'approved_at' => 'datetime',
        're_inspection_requested_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function logs()
    {
        return $this->hasMany(BuildingApprovalLog::class, 'approval_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCertificate($query)
    {
        return $query->where('approval_type', 'certificate');
    }

    public function scopeChallan($query)
    {
        return $query->where('approval_type', 'challan');
    }

    public function scopeReInspection($query)
    {
        return $query->where('status', 'rejected_re_inspection');
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isCertificateApproved()
    {
        return $this->status === 'certificate_approved';
    }

    public function isChallanApproved()
    {
        return $this->status === 'challan_approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected_re_inspection';
    }
}