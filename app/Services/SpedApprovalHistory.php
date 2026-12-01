<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SpedApprovalHistory
{
    public static function log(array $data): void
    {
        $user = Auth::user();
        DB::table('sped_approval_history')->insert([
            'approval_type' => $data['approval_type'],
            'pwdpinfos_id' => (int) $data['pwdpinfos_id'],
            'tranche' => $data['tranche'] ?? null,
            'emis_code' => $data['emis_code'] ?? null,
            'level' => $data['level'],
            'action' => $data['action'],
            'stage' => $data['stage'],
            'acted_by' => $data['acted_by'] ?? ($user->id ?? null),
            'acted_by_name' => $data['acted_by_name'] ?? ($user->name ?? null),
            'remarks' => $data['remarks'] ?? null,
            'acted_at' => $data['acted_at'] ?? now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function priorTranche(?string $tranche): ?string
    {
        return [
            't1' => null,
            't2' => 't1',
            't3' => 't2',
            't4' => 't3',
            't5' => 't4',
        ][$tranche] ?? null;
    }

    /** Active tranches for the sequential workflow (filhal T1–T3). */
    public static function activeTranches(): array
    {
        return ['t1', 't2', 't3'];
    }
}
