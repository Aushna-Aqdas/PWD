<?php

namespace App\Services;

use App\Models\BispPmtLog;
use App\Models\BispPmtToken;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BispPmtService
{
    protected string $baseUrl;
    protected string $username;
    protected string $password;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config(
            'services.bisp_ndep.url',
            'https://ndep-apig.bisp.gov.pk'
        ), '/');
        $this->username = (string) config('services.bisp_ndep.username', 'pitb');
        $this->password = (string) config('services.bisp_ndep.password', 'pitb!@#$%^&*()');
    }

    public function mockEnabled(): bool
    {
        $v = config('services.bisp_ndep.mock', false);
        if (is_bool($v)) {
            return $v;
        }
        return filter_var((string) $v, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get a valid Bearer token (reuse from DB until near expiry).
     */
    public function getToken(bool $forceRefresh = false): string
    {
        if ($this->mockEnabled()) {
            return 'mock-bisp-ndep-token';
        }

        if (!$forceRefresh) {
            $cached = BispPmtToken::query()->latest('id')->first();
            if ($cached && $cached->token && $cached->token_expiry) {
                // refresh 5 minutes early
                if (Carbon::now()->lt(Carbon::parse($cached->token_expiry)->subMinutes(5))) {
                    return $cached->token;
                }
            }
        }

        $endpoint = '/api/Users/authenticate';
        $url = $this->baseUrl . $endpoint;
        $payload = [
            'username' => $this->username,
            'password' => $this->password,
        ];

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($url, $payload);

            $body = $response->json() ?? [];
            $this->writeLog([
                'cnic' => null,
                'endpoint' => $endpoint,
                'method' => 'POST',
                'request_payload' => json_encode(['username' => $this->username]),
                'response_status' => $response->status(),
                'response_body' => json_encode($body),
                'error_message' => $response->failed() ? 'Authenticate failed' : null,
            ]);

            if ($response->failed() || empty($body['token'])) {
                throw new \RuntimeException('BISP NDEP authenticate failed');
            }

            $expiry = !empty($body['tokenExpiry'])
                ? Carbon::parse($body['tokenExpiry'])
                : Carbon::now()->addHours(20);

            BispPmtToken::query()->create([
                'username' => $body['username'] ?? $this->username,
                'token' => $body['token'],
                'token_expiry' => $expiry,
            ]);

            return $body['token'];
        } catch (\Throwable $e) {
            $this->writeLog([
                'cnic' => null,
                'endpoint' => $endpoint,
                'method' => 'POST',
                'request_payload' => json_encode(['username' => $this->username]),
                'response_status' => null,
                'response_body' => null,
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Resolve mock scenario.
     * Priority: BISP_NDEP_MOCK_SCENARIO env → CNIC last digit map.
     *
     * CNIC last digit map (when mock=true and no forced scenario):
     * 0 → not_found (Cnic does not exits / pmt NA)
     * 1 → zero (0)
     * 2 → lt45 (e.g. 30.42)
     * 3 → gt45 (e.g. 50.25)
     * 4 → random (1.00–99.99)
     * 5 → error
     * 6–9 → lt45
     */
    protected function resolveMockScenario(string $cnic): string
    {
        $forced = config('services.bisp_ndep.mock_scenario');
        if (!empty($forced)) {
            return strtolower(trim((string) $forced));
        }

        $last = substr($cnic, -1);
        return match ($last) {
            '0' => 'not_found',
            '1' => 'zero',
            '2' => 'lt45',
            '3' => 'gt45',
            '4' => 'random',
            '5' => 'error',
            default => 'lt45',
        };
    }

    /**
     * Build mock GetPMT response for local testing.
     */
    protected function mockGetPmt(string $cnic): array
    {
        $scenario = $this->resolveMockScenario($cnic);
        $endpoint = '/api/Beneficiary/GetPMT';

        if ($scenario === 'error') {
            $this->writeLog([
                'cnic' => $cnic,
                'endpoint' => $endpoint,
                'method' => 'GET',
                'request_payload' => json_encode(['cnic' => $cnic, 'mock' => true, 'scenario' => $scenario]),
                'response_status' => 500,
                'response_body' => json_encode(['error' => 'Mock BISP GetPMT error']),
                'error_message' => 'Mock BISP GetPMT error',
                'record_found' => false,
                'pmt_score' => null,
                'household_id' => null,
            ]);

            return [
                'success' => false,
                'status_code' => 500,
                'record_found' => false,
                'pmt_score' => null,
                'household_id' => null,
                'raw' => ['error' => 'Mock BISP GetPMT error'],
                'error' => 'Mock BISP GetPMT error',
                'scenario' => $scenario,
            ];
        }

        if ($scenario === 'not_found') {
            $body = [
                'recordFound' => false,
                'cnic' => $cnic,
                'pmt' => 'NA',
                'householdId' => null,
                'mock' => true,
                'note' => 'Dummy PMT (MOCK)',
            ];
            $pmtScore = 'Cnic does not exits';
            $recordFound = false;
            $householdId = null;
        } else {
            $pmtValue = match ($scenario) {
                'zero' => '0',
                'gt45' => '50.25',
                'lt45' => '30.42',
                'random' => number_format(mt_rand(100, 9999) / 100, 2, '.', ''),
                default => '30.42',
            };

            $body = [
                'recordFound' => true,
                'cnic' => $cnic,
                'pmt' => $pmtValue,
                'householdId' => 40000003217186,
                'mock' => true,
                'note' => 'Dummy PMT (MOCK)',
            ];
            $pmtScore = $pmtValue;
            $recordFound = true;
            $householdId = '40000003217186';
        }

        $this->writeLog([
            'cnic' => $cnic,
            'endpoint' => $endpoint,
            'method' => 'GET',
            'request_payload' => json_encode([
                'cnic' => $cnic,
                'mock' => true,
                'scenario' => $scenario,
                'note' => 'Dummy PMT (MOCK) — live BISP not called',
            ]),
            'response_status' => 200,
            'response_body' => json_encode($body),
            'error_message' => null,
            'record_found' => $recordFound,
            'pmt_score' => $pmtScore,
            'household_id' => $householdId,
        ]);

        return [
            'success' => true,
            'status_code' => 200,
            'record_found' => $recordFound,
            'pmt_score' => $pmtScore,
            'household_id' => $householdId,
            'raw' => $body,
            'error' => null,
            'scenario' => $scenario,
        ];
    }

    /**
     * Fetch PMT for a CNIC from BISP NDEP API.
     *
     * @return array{
     *   success: bool,
     *   status_code: int|null,
     *   record_found: bool,
     *   pmt_score: string|null,
     *   household_id: string|null,
     *   raw: array|null,
     *   error: string|null
     * }
     */
    public function getPmtScore(string $cnic, bool $retryOnUnauthorized = true): array
    {
        $cnic = preg_replace('/[^0-9]/', '', $cnic ?? '');
        $endpoint = '/api/Beneficiary/GetPMT';
        $url = $this->baseUrl . $endpoint . '?cnic=' . urlencode($cnic);

        if ($this->mockEnabled()) {
            return $this->mockGetPmt($cnic);
        }

        try {
            $token = $this->getToken();
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ])->timeout(30)->get($url);

            // token expired / invalid → refresh once
            if ($retryOnUnauthorized && in_array($response->status(), [401, 403], true)) {
                $token = $this->getToken(true);
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                ])->timeout(30)->get($url);
            }

            $body = $response->json() ?? [];
            $recordFound = (bool) ($body['recordFound'] ?? false);
            $rawPmt = $body['pmt'] ?? null;
            $householdId = isset($body['householdId']) ? (string) $body['householdId'] : null;

            // Keep old column semantics used across the app
            // recordFound=false OR pmt=NA → "Cnic does not exits"
            if ($recordFound && $rawPmt !== null && strtoupper((string) $rawPmt) !== 'NA') {
                $pmtScore = (string) $rawPmt;
            } else {
                $pmtScore = 'Cnic does not exits';
            }

            $this->writeLog([
                'cnic' => $cnic,
                'endpoint' => $endpoint,
                'method' => 'GET',
                'request_payload' => json_encode(['cnic' => $cnic]),
                'response_status' => $response->status(),
                'response_body' => json_encode($body),
                'error_message' => $response->failed() ? 'GetPMT failed' : null,
                'record_found' => $recordFound,
                'pmt_score' => $pmtScore,
                'household_id' => $householdId,
            ]);

            return [
                'success' => $response->ok(),
                'status_code' => $response->status(),
                'record_found' => $recordFound,
                'pmt_score' => $pmtScore,
                'household_id' => $householdId,
                'raw' => $body,
                'error' => $response->failed() ? 'GetPMT failed' : null,
            ];
        } catch (\Throwable $e) {
            Log::error('BISP GetPMT error', [
                'cnic' => $cnic,
                'error' => $e->getMessage(),
            ]);

            $this->writeLog([
                'cnic' => $cnic,
                'endpoint' => $endpoint,
                'method' => 'GET',
                'request_payload' => json_encode(['cnic' => $cnic]),
                'response_status' => null,
                'response_body' => null,
                'error_message' => $e->getMessage(),
                'record_found' => false,
                'pmt_score' => null,
                'household_id' => null,
            ]);

            return [
                'success' => false,
                'status_code' => null,
                'record_found' => false,
                'pmt_score' => null,
                'household_id' => null,
                'raw' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Re-fetch PMT after pwdpinfos.cnic changes and save on pwdpinfos.pmtscore.
     * Also mirrors score onto himmatcards.pmt_score when that row exists.
     */
    public function refreshPwdpinfoPmtScore($pwdpinfoIdOrModel, ?string $cnic = null): ?array
    {
        try {
            $pwd = is_object($pwdpinfoIdOrModel)
                ? $pwdpinfoIdOrModel
                : \App\Models\Pwdpinfo::find($pwdpinfoIdOrModel);

            if (!$pwd) {
                return null;
            }

            $cnic = preg_replace('/[^0-9]/', '', $cnic ?? (string) $pwd->cnic);
            if ($cnic === '') {
                return null;
            }

            $result = $this->getPmtScore($cnic);
            if (!empty($result['success'])) {
                $pwd->pmtscore = $result['pmt_score'];
                $pwd->save();

                try {
                    \Illuminate\Support\Facades\DB::table('himmatcards')
                        ->where('pwdpinfos_id', $pwd->id)
                        ->update(['pmt_score' => $result['pmt_score'], 'updated_at' => now()]);
                } catch (\Throwable $e) {
                    // himmatcards row may not exist
                }
            }

            return $result;
        } catch (\Throwable $e) {
            Log::error('PMT refresh after CNIC update failed', [
                'pwdpinfos_id' => is_object($pwdpinfoIdOrModel) ? ($pwdpinfoIdOrModel->id ?? null) : $pwdpinfoIdOrModel,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    protected function writeLog(array $data): void
    {
        try {
            BispPmtLog::query()->create($data);
        } catch (\Throwable $e) {
            Log::error('Failed to write bisp_pmt_logs', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
