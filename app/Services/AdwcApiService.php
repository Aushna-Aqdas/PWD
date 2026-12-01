<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdwcApiService
{
    protected $baseUrl;
    protected $headers;
    protected $connection;

    public function __construct()
    {
        $this->connection = 'mysql11';
        
        // LIVE ENDPOINT
        $this->baseUrl = config(
            'services.adwc.api_url',
            'https://mkbapi.punjab.gov.pk/api/MaryumKoBtao/ADWCStatus'
        );

        $this->headers = [
            'APP_VERSION_NO' => config('services.adwc.app_version', '1.6.0'),
            'SystemName'     => config('services.adwc.system_name', 'CM1000-ADWC'),
            'Username'       => config('services.adwc.username', 'WCMNd7dOT6'),
            'Password'       => config('services.adwc.password', 'UYGzxoKRu9'),
            'Content-Type'   => 'application/json',
            'Accept'         => 'application/json',
        ];
    }

    /**
     * Sync all pending MKB applications
     */
    public function syncAll(): array
    {
        $applications = $this->getApplications();

        $success = 0;
        $failed = 0;
        $skipped = 0;
        $details = [];

        foreach ($applications as $app) {
            // Build current payload
            $currentPayload = $this->buildPayload($app);

            // Get last successful sync - matching friend's approach exactly
            $lastLog = DB::connection($this->connection)
                ->table('adwc_api_logs')
                ->where('adwc_application_id', $app->adwc_application_id)
                ->where('stage', 'MKB_SYNC')
                ->where('response_status', 200)
                ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(response_body,'$.status')) IN ('Success','success')")
                ->orderByDesc('id')
                ->first();

            if ($lastLog) {
                $lastPayload = json_decode($lastLog->request_payload, true);
                
                // Sort both payloads for comparison - matching friend's approach
                ksort($lastPayload);
                ksort($currentPayload);

                // Skip if payload is identical - matching friend's approach
                if ($lastPayload === $currentPayload) {
                    Log::info('MKB SYNC SKIPPED', [
                        'application_id' => $app->adwc_application_id,
                        'status_code' => $currentPayload['statusCode'] ?? null
                    ]);

                    $skipped++;
                    $details[] = [
                        'adwc_application_id' => $app->adwc_application_id,
                        'status' => 'skipped',
                        'reason' => 'Payload unchanged since last sync'
                    ];
                    continue;
                }
            }

            // Send status to API
            $result = $this->sendStatus($app, $currentPayload);

            if ($result['success'] ?? false) {
                $success++;
                $details[] = [
                    'adwc_application_id' => $app->adwc_application_id,
                    'status' => 'success',
                    'response' => $result['response'] ?? null
                ];
            } else {
                $failed++;
                $details[] = [
                    'adwc_application_id' => $app->adwc_application_id,
                    'status' => 'failed',
                    'error' => $result['error'] ?? 'Unknown error'
                ];
            }
        }

        return [
            'success' => $success,
            'failed'  => $failed,
            'skipped' => $skipped,
            'total'   => $success + $failed + $skipped,
            'details' => $details
        ];
    }

    /**
     * Get applications to sync
     */
    protected function getApplications()
    {
        return DB::connection($this->connection)
            ->table('adwc_applications as aa')
            ->leftJoin('applicants as ap', 'aa.id', '=', 'ap.mkb_id')  // ✅ CHANGED: using mkb_id
            ->leftJoin('ad_verifies as adv', 'ap.id', '=', 'adv.applicant_id')
            ->leftJoin('assessments as ass', 'ap.id', '=', 'ass.application_id')
            ->leftJoin('devices', DB::raw('CAST(aa.sub_category AS UNSIGNED)'), '=', 'devices.id')
            ->where('devices.cm', 1)
            ->where('aa.source', ApplicationService::SOURCE_MKB)
            ->select(
                'aa.id as adwc_application_id',
                'aa.complaint_number',
                'ap.id as applicant_id',
                'aa.cnic',
                'ap.swoid',
                'ap.assigndate',
                'adv.verification_status',
                'ass.nac_status',
                'ass.scrty_status',
                'ass.dwru_status',
                'ass.forwarded_by_director',
                'ass.forwarded_at',
                'ass.device_received_status'
            )
            ->orderBy('aa.id')
            ->get();
    }

    /**
     * Send status to ADWC API - matching friend's approach exactly
     */
    protected function sendStatus($app, array $payload): array
    {
        try {
            $response = Http::withHeaders($this->headers)
                ->timeout(30)
                ->post($this->baseUrl . '?api-version=1', $payload);

            $body = $response->json();

            Log::info('MKB RESPONSE', [
                'status' => $response->status(),
                'body'   => $body
            ]);

            $this->logApi($app, $payload, $response, $body);

            // Matching friend's success check exactly
            return [
                'success' => $response->ok() && strtolower($body['status'] ?? '') === 'success',
                'response' => $body
            ];
        } catch (\Exception $e) {
            Log::error('MKB SYNC ERROR', [
                'app_id' => $app->adwc_application_id ?? null,
                'error'  => $e->getMessage()
            ]);

            $this->logError($app, $payload ?? [], $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage()
            ];
        }
    }

    /**
     * Get status code based on current application state
     * Cleaner approach - uses already fetched data
     */
    protected function getStatusCode($app): int
    {
        // 1. Device Handed Over (FINAL STAGE) → Code 38
        if ($app->device_received_status === 'Received') {
            return 38;
        }

        // 2. Forwarded by Director → Code 34
        if (!empty($app->forwarded_by_director)) {
            return 34;
        }

        // 3. DWRU → Codes 28-33
        if (!empty($app->dwru_status)) {
            return match ($app->dwru_status) {
                'Accept' => 28,
                'Rejected (Criteria)' => 29,
                'Rejected (Correction)' => 30,
                'Referred for Therapy' => 31,
                'Absent' => 32,
                default => 33,
            };
        }

        // 4. Scrutiny → Codes 22-27
        if (!empty($app->scrty_status)) {
            return match ($app->scrty_status) {
                'Accept' => 22,
                'Rejected (Criteria)' => 23,
                'Rejected (Correction)' => 24,
                'Referred for Therapy' => 25,
                'Absent' => 26,
                default => 27,
            };
        }

        // 5. NAC → Codes 16-21
        if (!empty($app->nac_status)) {
            return match ($app->nac_status) {
                'Accept' => 16,
                'Rejected (Criteria)' => 17,
                'Rejected (Correction)' => 18,
                'Referred for Therapy' => 19,
                'Absent' => 20,
                default => 21,
            };
        }

        // 6. AD Field Verification → Codes 8-15
        if (!empty($app->verification_status)) {
            return match ($app->verification_status) {
                'Data verified' => 8,
                'Rejected' => 9,
                'Not relevant' => 10,
                'Not eligible' => 9,
                'Died' => 9,
                'Not found' => 9,
                'InProcess' => 9,
                default => 15,
            };
        }

        // 7. DD Assigned to AD → Code 6
        if (!empty($app->swoid) && !empty($app->assigndate)) {
            return 6;
        }

        // 8. Application Submitted → Code 5
        return 5;
    }

    /**
     * Build API payload - Direct mapping approach (friend's style)
     * Simple, clean, and less error-prone
     */
    protected function buildPayload($app): array
    {
        $statusCode = $this->getStatusCode($app);

        // Set flags based on actual status from database
        // Using direct data instead of complex flag logic
        return [
            'applicationid' => (int) ($app->complaint_number ?? $app->adwc_application_id),
            'cnic' => $this->formatCnic($app->cnic),
            'nac' => strtolower($app->nac_status ?? '') === 'accept' ? 1 : 0,
            'scrutiny' => strtolower($app->scrty_status ?? '') === 'accept' ? 1 : 0,
            'dwru' => strtolower($app->dwru_status ?? '') === 'accept' ? 1 : 0,
            'directorcrpd' => !empty($app->forwarded_by_director) ? 1 : 0,
            'devicehandover' => $app->device_received_status === 'Received' ? 1 : 0,
            'statusCode' => $statusCode,
            'remarks' => $this->getRemarks($statusCode),
            'adwcremotid' => (int) $app->adwc_application_id,
        ];
    }

    /**
     * Get remarks for status code from response_codes table
     */
    protected function getRemarks(int $statusCode): string
    {
        $result = DB::connection($this->connection)
            ->table('response_codes')
            ->where('code', $statusCode)
            ->first();

        return $result ? ($result->description ?? $result->label ?? 'No description found') : 'No description found';
    }

    /**
     * Format CNIC (remove non-numeric characters)
     */
    protected function formatCnic($cnic): string
    {
        return preg_replace('/[^0-9]/', '', $cnic ?? '');
    }

    /**
     * Log successful API call to adwc_api_logs table
     */
    protected function logApi($app, $payload, $response, $body)
    {
        try {
            DB::connection($this->connection)
                ->table('adwc_api_logs')
                ->insert([
                    'applicant_id'        => $app->applicant_id,
                    'adwc_application_id' => $app->adwc_application_id,
                    'stage'               => 'MKB_SYNC',
                    'request_payload'     => json_encode($payload),
                    'response_status'     => $response->status(),
                    'response_body'       => json_encode($body),
                    'error_message'       => $response->failed() ? json_encode($body) : null,
                    'created_at'          => now(),
                ]);

            Log::info('ADWC API log saved successfully', [
                'applicant_id' => $app->applicant_id,
                'adwc_application_id' => $app->adwc_application_id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log ADWC API call', [
                'applicant_id' => $app->applicant_id,
                'adwc_application_id' => $app->adwc_application_id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Log failed API call to adwc_api_logs table
     */
    protected function logError($app, $payload, $error)
    {
        try {
            DB::connection($this->connection)
                ->table('adwc_api_logs')
                ->insert([
                    'applicant_id'        => $app->applicant_id ?? null,
                    'adwc_application_id' => $app->adwc_application_id ?? null,
                    'stage'               => 'MKB_SYNC_ERROR',
                    'request_payload'     => json_encode($payload),
                    'response_status'     => null,
                    'response_body'       => null,
                    'error_message'       => $error,
                    'created_at'          => now(),
                ]);

            Log::info('ADWC API error log saved', [
                'applicant_id' => $app->applicant_id ?? null,
                'adwc_application_id' => $app->adwc_application_id ?? null
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log ADWC API error', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send single status update (for real-time updates from forms)
     */
    public function sendStatusUpdate(int $applicantId, ?string $stage = null): array
    {
        try {
            // Get application data
            $app = DB::connection($this->connection)
                ->table('adwc_applications as aa')
                ->leftJoin('applicants as ap', 'aa.id', '=', 'ap.mkb_id')  // ✅ CHANGED: using mkb_id
                ->leftJoin('ad_verifies as adv', 'ap.id', '=', 'adv.applicant_id')
                ->leftJoin('assessments as ass', 'ap.id', '=', 'ass.application_id')
                ->leftJoin('devices', DB::raw('CAST(aa.sub_category AS UNSIGNED)'), '=', 'devices.id')
                ->where('aa.source', ApplicationService::SOURCE_MKB)
                ->where('ap.id', $applicantId)
                ->where('devices.cm', 1)
                ->select(
                    'aa.id as adwc_application_id',
                    'aa.complaint_number',
                    'ap.id as applicant_id',
                    'aa.cnic',
                    'ap.swoid',
                    'ap.assigndate',
                    'adv.verification_status',
                    'ass.nac_status',
                    'ass.scrty_status',
                    'ass.dwru_status',
                    'ass.forwarded_by_director',
                    'ass.forwarded_at',
                    'ass.device_received_status'
                )
                ->first();

            if (!$app) {
                return [
                    'success' => false,
                    'message' => 'Application not found or not an MKB device type'
                ];
            }

            $payload = $this->buildPayload($app);
            return $this->sendStatus($app, $payload);
        } catch (\Exception $e) {
            Log::error('Send status update error', [
                'applicant_id' => $applicantId,
                'stage' => $stage,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}