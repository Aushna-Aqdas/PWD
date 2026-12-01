<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Local-only seeder to exercise the full SPED tranche flow:
 * Account admin final → T1 verifier → DEO → SED admin → T2 …
 *
 * Run:  php artisan db:seed --class=DummySpedTrancheApprovalSeeder
 * Clean: php artisan tinker --execute="(new \\Database\\Seeders\\DummySpedTrancheApprovalSeeder)->cleanup();"
 *
 * Optional .env:
 *   DUMMY_SPED_TRANCHE_EMIS=xxxx
 *   DUMMY_SPED_TRANCHE_VERIFIER_ID=123
 *   DUMMY_SPED_TRANCHE_DEO_ID=456
 *   DUMMY_SPED_TRANCHE_ADMIN_ID=1
 */
class DummySpedTrancheApprovalSeeder extends Seeder
{
    private const MARKER = 'LOCAL TEST DATA: SPED TRANCHE APPROVAL';
    private const SOURCE = 'TEST-SPED-TRANCHE-APPROVAL';

    public function run(): void
    {
        $this->guardLocalDatabase();

        foreach (['pwdpinfos', 'hc_accounts', 'himmatcards', 'sped_topup_approvals', 'sped_tranche_approvals', 'hcbop_topups', 'schools', 'users'] as $table) {
            if (! Schema::hasTable($table)) {
                throw new RuntimeException("Required table [{$table}] does not exist. Run migrations first.");
            }
        }

        $school = $this->resolveSchool();
        $actors = $this->resolveActors($school);
        $location = $this->resolveLocation($school->emis_code);
        $now = now();
        $testDate = $now->copy()->subDays(3)->toDateString();

        // Scenarios cover every stage the DEO / verifier / admin UIs filter on.
        $scenarios = [
            [
                'label' => 'T1 READY (account done, no T1 yet)',
                'account' => 'admin_approved',
                'priors' => [],
                'current' => null, // no sped_tranche_approvals row → verifier T1 queue
            ],
            [
                'label' => 'T1 PENDING DEO',
                'account' => 'admin_approved',
                'priors' => [],
                'current' => ['tranche' => 't1', 'stage' => 'verifier_approved'],
            ],
            [
                'label' => 'T1 PENDING SED ADMIN',
                'account' => 'admin_approved',
                'priors' => [],
                'current' => ['tranche' => 't1', 'stage' => 'deo_approved'],
            ],
            [
                'label' => 'T1 FINAL + T2 READY',
                'account' => 'admin_approved',
                'priors' => [['tranche' => 't1', 'stage' => 'admin_approved']],
                'current' => null,
            ],
            [
                'label' => 'T2 PENDING DEO',
                'account' => 'admin_approved',
                'priors' => [['tranche' => 't1', 'stage' => 'admin_approved']],
                'current' => ['tranche' => 't2', 'stage' => 'verifier_approved'],
            ],
            [
                'label' => 'T2 PENDING SED ADMIN',
                'account' => 'admin_approved',
                'priors' => [['tranche' => 't1', 'stage' => 'admin_approved']],
                'current' => ['tranche' => 't2', 'stage' => 'deo_approved'],
            ],
            [
                'label' => 'T2 FINAL APPROVED',
                'account' => 'admin_approved',
                'priors' => [
                    ['tranche' => 't1', 'stage' => 'admin_approved'],
                    ['tranche' => 't2', 'stage' => 'admin_approved'],
                ],
                'current' => null,
            ],
            [
                'label' => 'T1 REJECTED BY DEO',
                'account' => 'admin_approved',
                'priors' => [],
                'current' => ['tranche' => 't1', 'stage' => 'deo_rejected'],
            ],
        ];

        DB::transaction(function () use ($scenarios, $school, $actors, $location, $now, $testDate): void {
            $this->cleanup();

            foreach ($scenarios as $index => $scenario) {
                $sequence = $index + 1;
                $cnic = sprintf('88888-%07d-%d', 9100000 + $sequence, $sequence % 9);
                $phone = sprintf('03008880%03d', $sequence);

                $pwdpinfosId = $this->insert('pwdpinfos', [
                    'user_id' => $actors['spare_user_ids'][$index] ?? null,
                    'firstname' => $scenario['label'],
                    'lastname' => 'LOCAL ONLY',
                    'relationship' => 'Self',
                    'father_spouse_name' => 'TEST RECORD',
                    'gender' => 'Male',
                    'cnic' => $cnic,
                    'dob' => '2000-01-01',
                    'qualification' => 'N/A',
                    'maritalstatus' => 'Single',
                    'depfamily' => '0',
                    'religion' => 'N/A',
                    'typeofd' => 'N/A',
                    'causeofd' => 'N/A',
                    'paddress' => self::MARKER,
                    'ppaddress' => self::MARKER,
                    'nationality' => 'Pakistani',
                    'district' => (string) ($location->district ?? '0'),
                    'phone' => $phone,
                    'source' => self::SOURCE,
                    'regdate' => $now->toDateString(),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $accountId = $this->insert('hc_accounts', [
                    'pwdpinfos_id' => $pwdpinfosId,
                    'name' => 'TEST ACC ' . $sequence,
                    'relationship' => 'Self',
                    'father_spouse_name' => 'TEST RECORD',
                    'gender' => 'Male',
                    'cnic' => $cnic,
                    'dob' => '2000-01-01',
                    'district' => (string) ($location->district ?? '0'),
                    'tehsil' => (string) ($location->tehsil ?? '0'),
                    'segment_id' => 'LOCAL-TEST',
                    'segment_name' => 'LOCAL TEST',
                    'batch_no' => 'LOCAL-TEST',
                    'beneficiary_status' => 'self',
                    'account_no' => 'TEST-SPED-T-' . $now->format('YmdHis') . '-' . $sequence,
                    'account_status' => 'active',
                    'adate' => $testDate,
                    'phone' => $phone,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $himmatcardId = $this->insert('himmatcards', [
                    'pwdpinfos_id' => $pwdpinfosId,
                    'district' => (string) ($location->district ?? '0'),
                    'tehsil' => (string) ($location->tehsil ?? '0'),
                    'sed' => 2,
                    'school' => $school->school_name,
                    'emis_code' => $school->emis_code,
                    'batch_no' => 'LOCAL-TEST',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $this->insert('sped_topup_approvals', [
                    'pwdpinfos_id' => $pwdpinfosId,
                    'hc_account_id' => $accountId,
                    'stage' => $scenario['account'],
                    'verifier_by' => $actors['verifier_id'],
                    'verifier_date' => $testDate,
                    'verifier_remarks' => self::MARKER,
                    'deo_by' => $actors['deo_id'],
                    'deo_date' => $testDate,
                    'deo_remarks' => self::MARKER,
                    'admin_by' => $actors['admin_id'],
                    'admin_date' => $testDate,
                    'admin_remarks' => self::MARKER,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $hasT1Final = collect($scenario['priors'])
                    ->contains(fn ($p) => $p['tranche'] === 't1' && $p['stage'] === 'admin_approved');
                if ($scenario['current'] && $scenario['current']['tranche'] === 't1' && $scenario['current']['stage'] === 'admin_approved') {
                    $hasT1Final = true;
                }

                $topup = [
                    'registrations_id' => (string) $himmatcardId,
                    'pwdpinfos_id' => (string) $pwdpinfosId,
                    'cnic' => $cnic,
                    'phone' => $phone,
                    'director_verification' => 1,
                    'verification_date' => $testDate,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if ($hasT1Final || ($scenario['current']['tranche'] ?? null) === 't2' || collect($scenario['priors'])->contains(fn ($p) => $p['tranche'] === 't2')) {
                    // keep verification_date as T1 top-up marker
                }
                if (collect($scenario['priors'])->contains(fn ($p) => $p['tranche'] === 't2' && $p['stage'] === 'admin_approved')
                    || (($scenario['current']['tranche'] ?? null) === 't2' && ($scenario['current']['stage'] ?? null) === 'admin_approved')) {
                    $topup['transactions2'] = $testDate;
                }
                $this->insert('hcbop_topups', $topup);

                foreach ($scenario['priors'] as $prior) {
                    $this->insertTranche($pwdpinfosId, $prior['tranche'], $prior['stage'], $actors, $testDate, $now);
                }
                if ($scenario['current']) {
                    $this->insertTranche($pwdpinfosId, $scenario['current']['tranche'], $scenario['current']['stage'], $actors, $testDate, $now);
                }
            }
        });

        $this->command?->info('Seeded ' . count($scenarios) . ' local SPED tranche test students.');
        $this->command?->line('School EMIS: ' . $school->emis_code . ' (' . ($school->school_name ?? '') . ')');
        $this->command?->line('Verifier school board id: ' . $school->id . ' | verifier_user=' . $actors['verifier_id'] . ' | deo_user=' . $actors['deo_id']);
        $this->command?->line('Check:');
        $this->command?->line('  - Verifier → /sedaccountsopened?tranche=t1  (T1 READY case)');
        $this->command?->line('  - DEO → /deo/tranche-approvals?tranche=t1&stage=pending');
        $this->command?->line('  - DEO → /deo/tranche-approvals?tranche=t1&stage=deo_approved');
        $this->command?->line('  - DEO → /deo/tranche-approvals?tranche=t1&stage=admin_approved');
        $this->command?->line('Cleanup: php artisan tinker --execute="(new \\Database\\Seeders\\DummySpedTrancheApprovalSeeder)->cleanup();"');
    }

    public function cleanup(): void
    {
        $this->guardLocalDatabase();

        if (! Schema::hasTable('pwdpinfos')) {
            return;
        }

        $ids = DB::table('pwdpinfos')->where('source', self::SOURCE)->pluck('id');
        if ($ids->isEmpty()) {
            return;
        }

        foreach (['hcbop_topups', 'sped_tranche_approvals', 'sped_topup_approvals', 'hc_accounts', 'himmatcards'] as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->whereIn('pwdpinfos_id', $ids)->delete();
            }
        }
        DB::table('pwdpinfos')->whereIn('id', $ids)->delete();
    }

    private function insertTranche(int $pwdpinfosId, string $tranche, string $stage, array $actors, string $testDate, $now): void
    {
        $data = [
            'pwdpinfos_id' => $pwdpinfosId,
            'tranche' => $tranche,
            'stage' => $stage,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        // Fill actors according to how far the stage has progressed.
        if (in_array($stage, ['verifier_approved', 'verifier_rejected', 'deo_approved', 'deo_rejected', 'admin_approved', 'admin_rejected'], true)) {
            $data['verifier_by'] = $actors['verifier_id'];
            $data['verifier_date'] = $testDate;
            $data['verifier_remarks'] = self::MARKER;
        }
        if (in_array($stage, ['deo_approved', 'deo_rejected', 'admin_approved', 'admin_rejected'], true)) {
            $data['deo_by'] = $actors['deo_id'];
            $data['deo_date'] = $testDate;
            $data['deo_remarks'] = self::MARKER;
        }
        if (in_array($stage, ['admin_approved', 'admin_rejected'], true)) {
            $data['admin_by'] = $actors['admin_id'];
            $data['admin_date'] = $testDate;
            $data['admin_remarks'] = self::MARKER;
        }

        $this->insert('sped_tranche_approvals', $data);
    }

    private function resolveSchool()
    {
        $emis = env('DUMMY_SPED_TRANCHE_EMIS');
        $query = DB::table('schools')->whereNotNull('emis_code')->where('emis_code', '<>', '');

        // Prefer a school that already has a verifier user (users.board = schools.id)
        $query->whereExists(function ($q) {
            $q->select(DB::raw(1))
                ->from('users')
                ->whereColumn('users.board', 'schools.id');
        });

        if ($emis) {
            $query->where('emis_code', $emis);
        }

        $school = $query->orderBy('id')->first(['id', 'emis_code', 'school_name', 'deo_code', 'district_id']);
        if (! $school) {
            throw new RuntimeException('No school with EMIS + verifier user found. Set DUMMY_SPED_TRANCHE_EMIS or create a verifier with board=school.id.');
        }

        return $school;
    }

    private function resolveActors($school): array
    {
        $verifierId = (int) (env('DUMMY_SPED_TRANCHE_VERIFIER_ID') ?: DB::table('users')->where('board', $school->id)->orderBy('id')->value('id'));
        $deoId = (int) (env('DUMMY_SPED_TRANCHE_DEO_ID') ?: DB::table('users')->where('district', $school->district_id)->orderBy('id')->value('id'));
        $adminId = (int) (env('DUMMY_SPED_TRANCHE_ADMIN_ID') ?: DB::table('users')->orderBy('id')->value('id'));

        if ($verifierId < 1) {
            throw new RuntimeException('No verifier user found for school board=' . $school->id);
        }
        if ($deoId < 1) {
            $deoId = $verifierId;
        }
        if ($adminId < 1) {
            $adminId = $verifierId;
        }

        // Prefer users that are NOT already linked as pwdpinfos.user_id (unique-ish).
        $spare = DB::table('users')
            ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->whereNull('pwdpinfos.id')
            ->orderBy('users.id')
            ->limit(12)
            ->pluck('users.id')
            ->all();

        return [
            'verifier_id' => $verifierId,
            'deo_id' => $deoId,
            'admin_id' => $adminId,
            'spare_user_ids' => $spare,
        ];
    }

    private function resolveLocation(string $emis)
    {
        $location = DB::table('hc_accounts as a')
            ->join('himmatcards as h', 'h.pwdpinfos_id', '=', 'a.pwdpinfos_id')
            ->where('h.emis_code', $emis)
            ->first(['a.district', 'a.tehsil']);

        return $location ?: (object) ['district' => '0', 'tehsil' => '0'];
    }

    private function guardLocalDatabase(): void
    {
        $host = DB::connection()->getConfig('host');
        if (! app()->environment('local') || ! in_array($host, ['localhost', '127.0.0.1', '::1', 'mysql'], true)) {
            throw new RuntimeException('Dummy tranche data may only be seeded into a local database.');
        }
    }

    private function insert(string $table, array $data): int
    {
        $columns = Schema::getColumnListing($table);
        $data = array_intersect_key($data, array_flip($columns));
        // Drop null user_id if column is non-nullable quirks — only keep keys present.
        return (int) DB::table($table)->insertGetId($data);
    }
}
