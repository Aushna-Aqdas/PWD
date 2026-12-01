<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capture extends Model
{
    protected $connection = 'beggars';
    protected $table      = 'captures';

    protected $fillable = [
        'source_flag',
        'capturing_status',
        'dd_remarks',
        'dd_decided_at',
        'dd_decided_by',
    ];

    protected $casts = [
        'dd_decided_at' => 'datetime',
        'captured_at'   => 'datetime',
    ];

    public function scopeVoluntaryPending($query)
    {
        return $query->where('source_flag', 'volunteer')
                     ->where('status', 'pending_dd_approval');
    }

    public function scopeVoluntaryApproved($query)
    {
        return $query->where('source_flag', 'volunteer')
                     ->where('status', 'approved');
    }

    public function scopeVoluntaryRejected($query)
    {
        return $query->where('source_flag', 'volunteer')
                     ->where('status', 'rejected');
    }
}
