<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CnicRecord extends Model
{
    protected $fillable = [
    'cnic',
    'user_remarks',
    'admin_remarks',
    'is_verified',
    'status',
    'district',
    'user_id',
    'submitted',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function history()
{
    return $this->hasMany(OldDataIssue::class, 'record_id');
}
}