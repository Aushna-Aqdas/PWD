<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ApiClient extends Model
{
    protected $fillable = [
        'username',
        'secret_key',
        'api_token',
        'token_expires_at',
        'is_active'
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
    ];

    // Generate a new 20-minute token
    public function generateToken(): string
    {
        $this->api_token      = Str::random(64);
        $this->token_expires_at = Carbon::now()->addMinutes(20);
        $this->save();

        return $this->api_token;
    }

    // Check if current token is still valid
    public function isTokenValid(): bool
    {
        if (!$this->api_token || !$this->token_expires_at) {
            return false;
        }

        return Carbon::now()->lessThan($this->token_expires_at);
    }
}