<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EditUserRequest extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'editusersrequests';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phoneno',
        'cnic',
        'password',
        'district_id',
        'board_id',
        'tehsil_id',
        'role_ids',
        'role_names',
        'approval',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user associated with this edit request.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the district associated with this edit request.
     */
    public function district()
    {
        return $this->belongsTo(BDistrict::class, 'district_id');
    }

    /**
     * Get the board associated with this edit request.
     */
    public function board()
    {
        return $this->belongsTo(MBoard::class, 'board_id');
    }

    /**
     * Get the tehsil associated with this edit request.
     */
    public function tehsil()
    {
        return $this->belongsTo(BTehsil::class, 'tehsil_id');
    }

    /**
     * Scope a query to only include pending requests.
     */
    public function scopePending($query)
    {
        return $query->whereNull('approval');
    }

    /**
     * Scope a query to only include approved requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('approval', 1);
    }

    /**
     * Scope a query to only include rejected requests.
     */
    public function scopeRejected($query)
    {
        return $query->where('approval', 2);
    }

    /**
     * Check if the request is pending.
     */
    public function isPending(): bool
    {
        return $this->approval === null;
    }

    /**
     * Check if the request is approved.
     */
    public function isApproved(): bool
    {
        return $this->approval === 1;
    }

    /**
     * Check if the request is rejected.
     */
    public function isRejected(): bool
    {
        return $this->approval === 2;
    }

    /**
     * Get role IDs as array.
     */
    public function getRoleIdsArrayAttribute(): array
    {
        return $this->role_ids ? explode(',', $this->role_ids) : [];
    }

    /**
     * Get role names as array.
     */
    public function getRoleNamesArrayAttribute(): array
    {
        return $this->role_names ? explode(', ', $this->role_names) : [];
    }
}