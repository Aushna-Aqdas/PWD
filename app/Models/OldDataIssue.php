<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OldDataIssue extends Model
{
    protected $table = 'olddataissuse';

    protected $fillable = [
        'cnic',
        'old_name',
        'old_phone',
        'old_district',
        'old_user_remarks',
        'old_admin_remarks',
        'record_id',
        'edited_by',
    ];

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }

    public function record()
    {
        return $this->belongsTo(CnicRecord::class, 'record_id');
    }
}