<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdwcApiLog extends Model
{
    use HasFactory;

    /**
     * The connection name for the model.
     *
     * @var string
     */
    protected $connection = 'mysql11';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'adwc_api_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'applicant_id',
        'adwc_application_id',
        'stage',
        'request_payload',
        'response_status',
        'response_body',
        'error_message',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'request_payload' => 'array',
        'response_body' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the applicant associated with the log.
     */
    public function applicant()
    {
        return DB::connection('mysql11')->table('applicants')->where('id', $this->applicant_id)->first();
    }

    /**
     * Get adwc application ID
     */
    public function adwcApplication()
    {
        return DB::connection('mysql11')->table('adwc_applications')->where('id', $this->adwc_application_id)->first();
    }

    /**
     * Scope a query to get failed API calls
     */
    public function scopeFailed($query)
    {
        return $query->whereNotNull('error_message')
                     ->orWhere('response_status', '!=', 200);
    }

    /**
     * Scope a query to get successful API calls
     */
    public function scopeSuccessful($query)
    {
        return $query->whereNull('error_message')
                     ->where('response_status', 200);
    }

    /**
     * Scope a query by stage
     */
    public function scopeByStage($query, string $stage)
    {
        return $query->where('stage', $stage);
    }

    /**
     * Scope a query by applicant
     */
    public function scopeByApplicant($query, int $applicantId)
    {
        return $query->where('applicant_id', $applicantId);
    }
}