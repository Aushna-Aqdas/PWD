<?php

namespace App\Services;

use Carbon\Carbon;
use GuzzleHttp\Client;

/**
 * BOP API wrapper for schedule top-ups.
 * Local: HCBOP_BOP_MOCK=true → no real API, hardcode 200 inquiry/topup, DB updates still run.
 * Live:  HCBOP_BOP_MOCK=false → real Token / Inquiry / TopUp.
 * Token is fetched once and reused until expiry, then refreshed.
 * Every request/response is appended to storage/logs/hcbop_bop_api/YYYY-MM-DD.log
 */
class HcbopBopApiClient
{
    /** @deprecated single file — kept for old reads only */
    public const API_LOG_PATH = 'logs/hcbop_bop_api.log';
    public const API_LOG_DIR = 'logs/hcbop_bop_api';
    public const API_COMBO_LOG_DIR = 'logs/hcbop_bop_api/combo';

    private static ?string $accessToken = null;
    private static ?Carbon $expiresAt = null;

    public static function mockEnabled(): bool
    {
        // Prefer explicit config; if missing, local ≠ production → mock ON
        $v = config('services.hcbop_bop.mock');
        if ($v === null) {
            return config('app.env', 'local') !== 'production';
        }
        if (is_bool($v)) {
            return $v;
        }
        if (is_int($v) || is_float($v)) {
            return (bool) $v;
        }
        return filter_var((string) $v, FILTER_VALIDATE_BOOLEAN);
    }

    public static function driveFromUi(): bool
    {
        $v = config('services.hcbop_bop.drive_from_ui');
        if ($v === null) {
            return self::mockEnabled() || config('app.env', 'local') !== 'production';
        }
        if (is_bool($v)) {
            return $v;
        }
        return filter_var((string) $v, FILTER_VALIDATE_BOOLEAN);
    }

    /** Hardcoded Success — DB updates still happen in schedule commands */
    public static function mockInquiryResponse(string $accountNo): array
    {
        $account = $accountNo !== '' ? $accountNo : ('MOCKACC' . substr((string) time(), -8));
        return [
            'responseCode' => '200',
            'responseMessage' => 'Success (MOCK LOCAL)',
            'retrieval_Reference_Number' => 'MOCKINQ' . substr((string) time(), -8),
            'data' => [
                'account' => $account,
            ],
        ];
    }

    /** Hardcoded Success — DB updates still happen in schedule commands */
    public static function mockTopUpResponse(): array
    {
        $obj = (object) [
            'responseCode' => '200',
            'responseMessage' => 'Success (MOCK LOCAL)',
            'retrieval_Reference_Number' => 'MOCKTOP' . substr((string) time(), -8),
        ];
        return [
            'body' => $obj,
            'status' => 200,
        ];
    }

    public static function baseUrl(): string
    {
        return rtrim((string) config('services.hcbop_bop.base_url', 'http://172.16.112.109:10002'), '/');
    }

    public static function apiLogFilePath(?string $date = null): string
    {
        $date = HcbopTopUpControl::normalizeLogDate($date);
        return storage_path(self::API_LOG_DIR . '/' . $date . '.log');
    }

    public static function apiComboLogFilePath(string $comboKey): string
    {
        $comboKey = preg_replace('/[^A-Za-z0-9._-]+/', '', $comboKey);
        return storage_path(self::API_COMBO_LOG_DIR . '/' . $comboKey . '.log');
    }

    public static function listApiLogDates(): array
    {
        $dates = [];
        $dir = storage_path(self::API_LOG_DIR);
        if (is_dir($dir)) {
            foreach (glob($dir . '/*.log') ?: [] as $file) {
                $base = basename($file, '.log');
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $base)) {
                    $dates[] = $base;
                }
            }
        }
        rsort($dates);
        if (is_file(storage_path(self::API_LOG_PATH))) {
            $dates[] = 'legacy';
        }
        return array_values(array_unique($dates));
    }

    public static function logApi(string $type, $request, $response, array $meta = []): void
    {
        $combo = HcbopTopUpControl::comboFromControl(HcbopTopUpControl::get());
        $comboKey = $combo
            ? HcbopTopUpControl::comboKey(
                (int) $combo['transaction_no'],
                (string) $combo['date'],
                (string) $combo['batch_no'],
                (string) $combo['date_column']
            )
            : null;

        $payload = [
            'time' => now()->toDateTimeString(),
            'type' => $type,
            'mock' => self::mockEnabled(),
            'combo' => $combo,
            'meta' => $meta,
            'request' => $request,
            'response' => $response,
        ];

        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        if (!self::mockEnabled()) {
            $flags |= JSON_PRETTY_PRINT;
            $line = str_repeat('=', 80) . PHP_EOL . json_encode($payload, $flags) . PHP_EOL;
        } else {
            $line = json_encode($payload, $flags) . PHP_EOL;
        }

        // day file
        $path = self::apiLogFilePath(now()->toDateString());
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        @file_put_contents($path, $line, FILE_APPEND | LOCK_EX);

        // same combination file
        if ($comboKey) {
            $comboPath = self::apiComboLogFilePath($comboKey);
            $comboDir = dirname($comboPath);
            if (!is_dir($comboDir)) {
                @mkdir($comboDir, 0755, true);
            }
            @file_put_contents($comboPath, $line, FILE_APPEND | LOCK_EX);
        }

        HcbopTopUpControl::log(sprintf(
            'API %s | mock=%s | req_keys=%s | resp=%s',
            $type,
            self::mockEnabled() ? '1' : '0',
            is_array($request) ? implode(',', array_keys($request)) : gettype($request),
            is_array($response)
                ? (($response['responseCode'] ?? $response['responseMessage'] ?? 'ok'))
                : (is_object($response) ? (($response->responseCode ?? $response->responseMessage ?? 'ok')) : 'ok')
        ), $combo);
    }

    public static function readApiLog(int $lines = 300, ?string $date = null, ?string $comboKey = null): string
    {
        $comboKey = trim((string) $comboKey);
        if ($comboKey !== '') {
            return HcbopTopUpControl::tailFile(self::apiComboLogFilePath($comboKey), $lines);
        }

        $raw = trim((string) $date);
        if ($raw === 'legacy') {
            return HcbopTopUpControl::tailFile(storage_path(self::API_LOG_PATH), $lines);
        }

        $day = HcbopTopUpControl::normalizeLogDate($raw !== '' ? $raw : null);
        $path = self::apiLogFilePath($day);

        if (!is_file($path) && ($raw === '' || $day === now()->toDateString()) && is_file(storage_path(self::API_LOG_PATH))) {
            return HcbopTopUpControl::tailFile(storage_path(self::API_LOG_PATH), $lines);
        }

        return HcbopTopUpControl::tailFile($path, $lines);
    }

    public static function getToken(): string
    {
        // Local mock: real Token URL kabhi hit nahi hoti
        if (self::mockEnabled()) {
            $now = Carbon::now('GMT');
            if (self::$accessToken && self::$expiresAt && $now->lt(self::$expiresAt)) {
                return self::$accessToken;
            }
            self::$accessToken = 'MOCK_TOKEN_NO_BOP';
            self::$expiresAt = Carbon::now('GMT')->addHours(12);
            self::logApi('TOKEN', [
                'url' => '[SKIPPED — mock, no BOP]',
                'body' => '[none]',
            ], [
                'ok' => true,
                'access_token' => 'MOCK_TOKEN_NO_BOP',
                'note' => 'Hardcoded — BOP Token API not called',
            ], ['mock' => true]);
            return self::$accessToken;
        }

        $now = Carbon::now('GMT');
        if (self::$accessToken && self::$expiresAt && $now->lt(self::$expiresAt)) {
            return self::$accessToken;
        }

        self::fetchToken();
        return (string) self::$accessToken;
    }

    public static function tokenExpiresAt(): ?Carbon
    {
        return self::$expiresAt;
    }

    private static function fetchToken(): void
    {
        $url = self::baseUrl() . '/Token';
        $body = (string) config('services.hcbop_bop.token_body');

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
            ],
        ]);
        $response = curl_exec($curl);
        $curlErr = curl_error($curl);
        curl_close($curl);
        $data = json_decode((string) $response, true);

        self::logApi('TOKEN', [
            'url' => $url,
            'body' => '[redacted]',
        ], [
            'ok' => is_array($data) && !empty($data['access_token']),
            'expires' => $data['.expires'] ?? null,
            'error' => $curlErr ?: null,
        ]);

        if (!is_array($data) || empty($data['access_token'])) {
            throw new \RuntimeException('BOP token fetch failed.');
        }

        self::$accessToken = $data['access_token'];
        self::$expiresAt = Carbon::parse($data['.expires'] ?? now()->addHour())->timezone('GMT');
    }

    /**
     * @return array inquiry response as associative array
     */
    public static function inquiry(array $body, string $accountNo): array
    {
        if (self::mockEnabled()) {
            $response = self::mockInquiryResponse($accountNo);
            self::logApi('INQUIRY', $body, $response, [
                'account_no' => $response['data']['account'] ?? $accountNo,
                'note' => 'Hardcoded Success — BOP Inquiry not called',
            ]);
            return $response;
        }

        try {
            $token = self::getToken();
            $client = new Client(['timeout' => 30, 'connect_timeout' => 10]);
            $url = self::baseUrl() . '/api/BB/Inquiry';
            $http = $client->post($url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => $body,
            ]);
            $raw = $http->getBody()->getContents();
            $response = json_decode($raw, true) ?: [];

            self::logApi('INQUIRY', $body, $response, [
                'url' => $url,
                'http_status' => $http->getStatusCode(),
                'account_no' => $accountNo,
            ]);

            return $response;
        } catch (\Throwable $e) {
            // Local/dev: BOP down → dummy Success so dashboard process complete + DB update
            if (config('app.env', 'local') !== 'production') {
                $response = self::mockInquiryResponse($accountNo);
                $response['responseMessage'] = 'Success (MOCK FALLBACK — BOP down: ' . $e->getMessage() . ')';
                self::logApi('INQUIRY', $body, $response, [
                    'account_no' => $accountNo,
                    'note' => 'Fallback mock after BOP error',
                    'error' => $e->getMessage(),
                ]);
                return $response;
            }
            throw $e;
        }
    }

    /**
     * @return array{body: object, status: int}
     */
    public static function topUp(array $body): array
    {
        if (self::mockEnabled()) {
            $result = self::mockTopUpResponse();
            self::logApi('TOPUP', $body, $result['body'], [
                'note' => 'Hardcoded Success — BOP TopUp not called',
            ]);
            return $result;
        }

        try {
            $token = self::getToken();
            $client = new Client(['timeout' => 30, 'connect_timeout' => 10]);
            $url = self::baseUrl() . '/api/BB/TopUp';
            $http = $client->post($url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => $body,
            ]);
            $raw = (string) $http->getBody();
            $obj = json_decode($raw);

            self::logApi('TOPUP', $body, $obj ?: ['raw' => $raw], [
                'url' => $url,
                'http_status' => $http->getStatusCode(),
            ]);

            return [
                'body' => $obj,
                'status' => $http->getStatusCode(),
            ];
        } catch (\Throwable $e) {
            if (config('app.env', 'local') !== 'production') {
                $result = self::mockTopUpResponse();
                $result['body']->responseMessage = 'Success (MOCK FALLBACK — BOP down: ' . $e->getMessage() . ')';
                self::logApi('TOPUP', $body, $result['body'], [
                    'note' => 'Fallback mock after BOP error',
                    'error' => $e->getMessage(),
                ]);
                return $result;
            }
            throw $e;
        }
    }
}
