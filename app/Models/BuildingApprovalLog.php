<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingApprovalLog extends Model
{
    use HasFactory;

    protected $table = 'building_approval_logs';

    protected $fillable = [
        'building_id',
        'approval_id',
        'action',
        'performed_by',
        'remarks',
        'previous_status',
        'new_status',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function approval()
    {
        return $this->belongsTo(BuildingApproval::class, 'approval_id');
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}