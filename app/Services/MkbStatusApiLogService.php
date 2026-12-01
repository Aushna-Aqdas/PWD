<?php

namespace App\Services;

use App\Models\MkbStatusApiLog;

class MkbStatusApiLogService
{
    /**
     * Persist an MKB status API audit log entry (CMP DB / mysql10).
     */
    public function log(array $data): void
    {
        MkbStatusApiLog::create([
            'endpoint' => $data['endpoint'] ?? 'mkb/update-status',
            'cnic' => isset($data['cnic']) ? str_replace('-', '', (string) $data['cnic']) : null,
            'application_id' => isset($data['application_id']) ? (string) $data['application_id'] : null,
            'marriage_grant_remote_id' => isset($data['marriage_grant_remote_id'])
                ? (string) $data['marriage_grant_remote_id']
                : null,
            'status_code' => $data['status_code'] ?? null,
            'api_user_id' => $data['api_user_id'] ?? null,
            'success' => (bool) ($data['success'] ?? false),
            'message' => $data['message'] ?? null,
            'request_data' => $this->encode($data['request_data'] ?? null),
            'response_data' => $this->encode($data['response_data'] ?? null),
            'updated_fields' => $this->encode($data['updated_fields'] ?? null),
        ]);
    }

    private function encode($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            return $value;
        }

        return json_encode($value);
    }
}
