<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ApplicationService
{
    public const DD_CONN = 'mysql11';

    public const SOURCE_GENERAL = 'general';

    public const SOURCE_MKB = 'mkb_adwc';

    protected $adwcApiService;

    public function __construct()
    {
        $this->adwcApiService = new AdwcApiService();
    }

    public function resolveDdType(Request $request): string
    {
        return $request->get('type', 'general') === 'mkb' ? 'mkb' : 'general';
    }

    /**
     * @param  Builder|\Illuminate\Database\Eloquent\Builder  $query
     */
    public function scopeApplicantsByDdType($query, string $type): void
    {
        if ($type === 'mkb') {
            $query->where('applicants.source', self::SOURCE_MKB);
        } else {
            $query->where(function($q) {
                $q->whereNull('applicants.source')
                  ->orWhere('applicants.source', '')
                  ->orWhere('applicants.source', '!=', self::SOURCE_MKB);
            });
        }
    }

    /**
     * Hydrate verifier names from the PWD connection after fetching ADWC rows.
     *
     * @param Collection<int, object> $rows
     */
    public function attachVerifierNames(Collection $rows, string $idField = 'swoid', string $nameField = 'verifier_name'): Collection
    {
        $verifierIds = $rows->pluck($idField)
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->unique()
            ->values();

        if ($verifierIds->isEmpty()) {
            return $rows->map(function ($row) use ($nameField) {
                if (is_object($row)) {
                    $row->{$nameField} = null;
                    return $row;
                }

                if (is_array($row)) {
                    $row[$nameField] = null;
                }

                return $row;
            });
        }

        $verifierNames = DB::connection('mysql')
            ->table('users')
            ->whereIn('id', $verifierIds->all())
            ->pluck('name', 'id');

        return $rows->map(function ($row) use ($idField, $nameField, $verifierNames) {
            $verifierId = is_object($row)
                ? ($row->{$idField} ?? null)
                : (is_array($row) ? ($row[$idField] ?? null) : null);

            $verifierName = ($verifierId !== null && $verifierId !== '')
                ? ($verifierNames->get($verifierId) ?? $verifierNames->get((string) $verifierId))
                : null;

            if (is_object($row)) {
                $row->{$nameField} = $verifierName;
                return $row;
            }

            if (is_array($row)) {
                $row[$nameField] = $verifierName;
            }

            return $row;
        });
    }

    public function attachVerifierNameToRow($row, string $idField = 'swoid', string $nameField = 'verifier_name')
    {
        if (! $row) {
            return $row;
        }

        return $this->attachVerifierNames(collect([$row]), $idField, $nameField)->first();
    }

    public function normalizedApplicantSource(?string $raw): string
    {
        $s = strtolower(trim((string) ($raw ?? '')));
        
        // If it's exactly 'mkb_adwc', it's MKB
        if ($s === self::SOURCE_MKB) {
            return self::SOURCE_MKB;
        }
        
        // Everything else (null, '', 'ADWC', 'DPMIS Survey', etc.) is GENERAL
        return self::SOURCE_GENERAL;
    }

    public function getDashboardStats(string $type, int $districtId): array
    {
        $base = DB::connection(self::DD_CONN)->table('assessments')
            ->join('applicants', 'assessments.application_id', '=', 'applicants.id')
            ->where('assessments.device_received_status', 'Received')
            ->where('applicants.district', $districtId);

        $this->scopeApplicantsByDdType($base, $type);

        $shortlistedReceivedCount = (clone $base)
            ->where(function ($query) {
                $query->where('assessments.vendor_device_flag', 0)
                    ->orWhereNull('assessments.vendor_device_flag');
            })
            ->count();

        $vendorReceivedCount = (clone $base)
            ->where('assessments.vendor_device_flag', 1)
            ->count();

        return compact('shortlistedReceivedCount', 'vendorReceivedCount');
    }

    /**
     * Data for deputy director assignment grid
     */
    public function getViewUsersPayload(Request $request, string $type): array
    {
        $districtId = (int) auth()->user()->district;
        $districtName = DB::table('bdistricts')->where('id', $districtId)->value('name') ?? 'Unknown District';

        $roles = ['vwc'];
        $swds = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->whereIn('roles.name', $roles)
            ->where('users.district', $districtId)
            ->select('users.id', 'users.name')
            ->get();

        if ($type === 'mkb') {
            // 1. Get unassigned from adwc_applications (no matching applicant exists yet)
            // JOIN with devices table using sub_category = devices.id for MKB
            $adwcApps = DB::connection(self::DD_CONN)->table('adwc_applications')
                ->leftJoin('devices', 'adwc_applications.sub_category', '=', 'devices.id')
                ->select(
                    'adwc_applications.id',
                    'adwc_applications.name',
                    'adwc_applications.cnic',
                    'adwc_applications.phone',
                    'adwc_applications.district_id',
                    'adwc_applications.tehsil_id',
                    'adwc_applications.address',
                    'adwc_applications.category',
                    'adwc_applications.sub_category',
                    'adwc_applications.source',
                    'adwc_applications.created_at',
                    'adwc_applications.updated_at',
                    'adwc_applications.email',
                    'adwc_applications.province_id',
                    'adwc_applications.division_id',
                    'adwc_applications.gender',
                    'adwc_applications.date_of_birth',
                    'adwc_applications.complaint_number',
                    'devices.name as device_name'
                )
                ->where('adwc_applications.district_id', $districtId)
                ->where('adwc_applications.source', self::SOURCE_MKB)
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('applicants')
                        ->whereRaw('CONVERT(REPLACE(REPLACE(applicants.cnic, "-", ""), " ", "") USING utf8mb4) = CONVERT(REPLACE(REPLACE(adwc_applications.cnic, "-", ""), " ", "") USING utf8mb4)')
                        ->where('applicants.source', self::SOURCE_MKB);
                })
                ->orderBy('adwc_applications.created_at', 'desc')
                ->get();

            // 2. Get unassigned from applicants table (source = mkb_adwc AND swoid IS NULL)
            $applicantApps = DB::connection(self::DD_CONN)->table('applicants')
                ->join('users', 'users.id', '=', 'applicants.user_id')
                ->join('districts', 'users.district', '=', 'districts.id')
                ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
                ->leftJoin('users as swd_users', 'applicants.swoid', '=', 'swd_users.id')
                ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
                ->select(
                    'users.id as user_id',
                    'users.source as user_source',
                    'applicants.name',
                    'applicants.cnic',
                    'applicants.phone',
                    'districts.name as district_name',
                    'applicants.permanent_address as address',
                    'tehsils.name as tehsil_name',
                    'applicants.id as applicant_id',
                    'applicants.swoid',
                    'applicants.softdel',
                    'applicants.parent_device',
                    'swd_users.name as swd_name',
                    'applicants.source as applicant_source',
                    'applicants.created_at',
                    'applicants.updated_at',
                    'applicants.email',
                    'applicants.mkb_id',
                    'devices.name as device_name'
                )
                ->where('applicants.district', $districtId)
                ->where('applicants.source', self::SOURCE_MKB)
                ->whereNull('applicants.swoid')
                ->whereNull('applicants.softdel')
                ->whereNotNull('applicants.parent_device')
                ->orderBy('applicants.created_at', 'desc')
                ->get();

            // 3. Combine both sets
            $combined = collect();

            // Add adwc applications (with device from sub_category)
            $adwcApps->each(function ($app) use (&$combined) {
                $dName = DB::table('bdistricts')->where('id', $app->district_id)->value('name') ?? 'Unknown District';
                $tName = DB::table('btehsils')->where('id', $app->tehsil_id)->value('name') ?? 'Unknown Tehsil';

                $combined->push((object) [
                    'id'                => $app->id,
                    'applicant_id'      => $app->id,
                    'name'              => $app->name,
                    'cnic'              => $app->cnic,
                    'phone'             => $app->phone,
                    'districtName'      => $dName,
                    'tehsilName'        => $tName,
                    'address'           => $app->address,
                    'swoid'             => null,
                    'swdName'           => null,
                    'source'            => $app->source ?? self::SOURCE_MKB,
                    'created_at'        => $app->created_at,
                    'email'             => $app->email,
                    'complaint_number'  => $app->complaint_number ?? null,
                    'mkb_id'            => null,
                    'from_adwc'         => true,
                    'device_name'       => $app->device_name ?? 'Not Assigned',
                    'sub_category'      => $app->sub_category,
                    'category'          => $app->category,
                ]);
            });

            // Add applicant table applications (these may have devices)
            $applicantApps->each(function ($app) use (&$combined) {
                $combined->push((object) [
                    'id'                => $app->user_id,
                    'applicant_id'      => $app->applicant_id,
                    'name'              => $app->name,
                    'cnic'              => $app->cnic,
                    'phone'             => $app->phone,
                    'districtName'      => $app->district_name,
                    'tehsilName'        => $app->tehsil_name,
                    'address'           => $app->address,
                    'swoid'             => $app->swoid,
                    'swdName'           => $app->swd_name,
                    'source'            => $app->applicant_source ?? $app->user_source ?? self::SOURCE_MKB,
                    'created_at'        => $app->created_at,
                    'email'             => $app->email,
                    'complaint_number'  => null,
                    'mkb_id'            => $app->mkb_id,
                    'from_adwc'         => false,
                    'device_name'       => $app->device_name ?? 'Not Assigned',
                    'sub_category'      => null,
                    'category'          => null,
                ]);
            });

            // Sort combined collection by created_at descending
            $combined = $combined->sortByDesc('created_at')->values();

            return [
                'districtName' => $districtName,
                'applications' => $combined,
                'combined'     => $combined,
                'swds'         => $swds,
                'totalCount'   => $combined->count(),
                'type'         => $type,
            ];
        }

        // General cases - EXCLUDE MKB sources
        $users = DB::connection(self::DD_CONN)->table('applicants')
            ->join('users', 'users.id', '=', 'applicants.user_id')
            ->join('districts', 'users.district', '=', 'districts.id')
            ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
            ->leftJoin('users as swd_users', 'applicants.swoid', '=', 'swd_users.id')
            ->leftJoin('devices', 'applicants.device', '=', 'devices.id')
            ->select(
                'users.id',
                'users.source as user_source',
                'applicants.name',
                'applicants.cnic',
                'applicants.phone',
                'districts.name as district_name',
                'applicants.permanent_address',
                'tehsils.name as tehsil_name',
                'applicants.id as applicant_id',
                'applicants.swoid',
                'applicants.softdel',
                'applicants.parent_device',
                'swd_users.name as swd_name',
                'applicants.source as applicant_source',
                'applicants.created_at',
                'applicants.email',
                'devices.name as device_name'
            )
            ->where('applicants.district', $districtId)
            ->whereNull('applicants.swoid')
            ->whereNull('applicants.softdel')
            ->whereNotNull('applicants.parent_device')
            ->where(function($q) {
                $q->whereNull('applicants.source')
                  ->orWhere('applicants.source', '')
                  ->orWhere('applicants.source', '!=', self::SOURCE_MKB);
            })
            ->orderBy('applicants.created_at', 'desc')
            ->get();

        $combined = $users->map(function ($user) {
            return (object) [
                'id'                => $user->id,
                'applicant_id'      => $user->applicant_id,
                'name'              => $user->name,
                'cnic'              => $user->cnic,
                'phone'             => $user->phone,
                'districtName'      => $user->district_name,
                'tehsilName'        => $user->tehsil_name,
                'address'           => $user->permanent_address,
                'swoid'             => $user->swoid,
                'swdName'           => $user->swd_name,
                'source'            => $user->applicant_source ?? $user->user_source ?? 'ADWC',
                'created_at'        => $user->created_at ?? null,
                'email'             => $user->email ?? null,
                'complaint_number'  => null,
                'mkb_id'            => null,
                'from_adwc'         => false,
                'device_name'       => $user->device_name ?? 'Not Assigned',
                'sub_category'      => null,
                'category'          => null,
            ];
        });

        return [
            'districtName' => $districtName,
            'applications' => $users,
            'combined'     => $combined,
            'swds'         => $swds,
            'totalCount'   => $users->count(),
            'type'         => $type,
        ];
    }

    public function assignSWO(Request $request, string $type): array
    {
        $request->validate([
            'swd_id' => 'required',
        ]);

        $ids = $request->input('ids', $request->input('id'));
        $ids = is_array($ids) ? $ids : [$ids];

        if ($type === 'mkb') {
            return $this->assignSWOFromAdwc($ids, (int) $request->input('swd_id'));
        }

        $allowedIds = [];
        $pmtErrors = [];
        foreach ($ids as $id) {
            $gate = $this->gateApplicantPmt((int) $id);
            if (! ($gate['allowed'] ?? false)) {
                $pmtErrors[] = "ID {$id}: " . ($gate['message'] ?? 'PMT not exist');
                continue;
            }
            $allowedIds[] = $id;
        }

        if (empty($allowedIds)) {
            return [
                'success' => false,
                'message' => '✗ PMT gate blocked assignment. ' . implode(' | ', $pmtErrors),
            ];
        }

        $updatedCount = DB::connection(self::DD_CONN)->table('applicants')
            ->whereIn('id', $allowedIds)
            ->update([
                'swoid' => $request->input('swd_id'),
                'assigndate' => now(),
                'updated_at' => now(),
            ]);

        if ($updatedCount > 0) {
            $message = "✓ Successfully assigned {$updatedCount} applicant(s) to SWO.";
            if (! empty($pmtErrors)) {
                $message .= ' Skipped: ' . implode(' | ', $pmtErrors);
            }
            return [
                'success' => true,
                'updated_count' => $updatedCount,
                'message' => $message,
            ];
        }

        return [
            'success' => false, 
            'message' => '✗ Failed to assign SWD. No applicants were updated.'
        ];
    }

    /**
     * @param  array<int, int|string>  $adwcIds
     */
    protected function assignSWOFromAdwc(array $adwcIds, int $swdId): array
    {
        $errors = [];
        $successCount = 0;
        $duplicateCnicCount = 0;
        $reassignCount = 0;
        $newAssignCount = 0;
        $failedIds = [];

        $adwcIds = array_slice($adwcIds, 0, 50);

        DB::connection(self::DD_CONN)->beginTransaction();

        try {
            foreach ($adwcIds as $id) {
                try {
                    // Check if this is an existing applicant (re-assignment case)
                    $existingApplicant = DB::connection(self::DD_CONN)->table('applicants')
                        ->where('id', $id)
                        ->where('source', self::SOURCE_MKB)
                        ->first();

                    if ($existingApplicant) {
                        $gate = $this->gateApplicantPmt((int) $id);
                        if (! ($gate['allowed'] ?? false)) {
                            $cnic = $existingApplicant->cnic ?? ($gate['cnic'] ?? null);
                            $ident = !empty($cnic) ? "CNIC {$cnic}" : "applicant ID {$id}";
                            $errors[] = "PMT blocked applicant {$ident}: " . ($gate['message'] ?? 'PMT not exist');
                            $failedIds[] = $id;
                            continue;
                        }

                        // Re-assignment case - Just update swoid
                        $updated = DB::connection(self::DD_CONN)->table('applicants')
                            ->where('id', $id)
                            ->update([
                                'swoid' => $swdId,
                                'assigndate' => now(),
                                'updated_at' => now(),
                            ]);

                        if ($updated) {
                            $successCount++;
                            $reassignCount++;
                            $this->sendMkbStageStatus($id, 'assign');
                        } else {
                            $errors[] = "Failed to re-assign applicant ID {$id}";
                            $failedIds[] = $id;
                        }
                        continue;
                    }

                    // New applicant from ADWC
                    $adwcApp = DB::connection(self::DD_CONN)->table('adwc_applications')
                        ->where('id', $id)
                        ->first();

                    if (! $adwcApp) {
                        $errors[] = "ADWC application with ID {$id} not found.";
                        $failedIds[] = $id;
                        continue;
                    }

                    $cleanCnic = preg_replace('/[^0-9]/', '', $adwcApp->cnic ?? '');
                    if (empty($cleanCnic) || strlen($cleanCnic) < 13) {
                        $errors[] = "Invalid CNIC for applicant ID {$id}: {$adwcApp->cnic}";
                        $failedIds[] = $id;
                        continue;
                    }

                    $gate = app(AdwcPmtGateService::class)->ensureEligibleForCnic(
                        $cleanCnic,
                        null,
                        self::SOURCE_MKB
                    );
                    if (! ($gate['allowed'] ?? false)) {
                        $errors[] = "PMT blocked CNIC {$cleanCnic}: " . ($gate['message'] ?? 'PMT not exist');
                        $failedIds[] = $id;
                        continue;
                    }

                    $cleanCnic = str_pad($cleanCnic, 13, '0', STR_PAD_LEFT);
                    
                    // Check for duplicate CNIC
                    $existingUser = DB::connection(self::DD_CONN)->table('users')
                        ->where('cnic', $cleanCnic)
                        ->first();

                    if ($existingUser) {
                        $existingMkbApplicant = DB::connection(self::DD_CONN)->table('applicants')
                            ->where('user_id', $existingUser->id)
                            ->where('source', self::SOURCE_MKB)
                            ->first();
                        
                        if ($existingMkbApplicant) {
                            $duplicateCnicCount++;
                            $errors[] = "Duplicate CNIC: User with CNIC {$adwcApp->cnic} already exists as MKB applicant.";
                            $failedIds[] = $id;
                            continue;
                        }
                        
                        Log::warning('User with CNIC exists but not as MKB applicant', [
                            'cnic' => $cleanCnic,
                            'existing_user_id' => $existingUser->id,
                            'name' => $adwcApp->name
                        ]);
                    }

                    // Generate unique email
                    $originalEmail = $adwcApp->email ?? '';
                    $email = $this->generateUniqueEmailForMkb($cleanCnic, $originalEmail);

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $email = $cleanCnic . '@mkbgmail.com';
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $email = $cleanCnic . '_' . time() . '@mkbgmail.com';
                        }
                    }

                    $phone = preg_replace('/[^0-9]/', '', $adwcApp->phone ?? '');
                    if (empty($phone)) {
                        $phone = '00000000000';
                    }
                    if (strlen($phone) > 15) {
                        $phone = substr($phone, 0, 15);
                    }

                    $name = substr(trim($adwcApp->name ?? 'Unknown'), 0, 255);
                    
                    $provinceId = $this->validateForeignKey('provinces', $adwcApp->province_id ?? null);
                    $divisionId = $this->validateForeignKey('divisions', $adwcApp->division_id ?? null);
                    $districtId = $this->validateForeignKey('districts', $adwcApp->district_id ?? null);
                    $tehsilId = $this->validateForeignKey('tehsils', $adwcApp->tehsil_id ?? null);

                    $districtName = null;
                    if ($districtId) {
                        $district = DB::connection(self::DD_CONN)->table('districts')
                            ->where('id', $districtId)
                            ->first();
                        $districtName = $district ? substr($district->name, 0, 255) : '';
                    }

                    $dob = null;
                    if (!empty($adwcApp->date_of_birth)) {
                        try {
                            $dob = Carbon::parse($adwcApp->date_of_birth)->format('Y-m-d');
                        } catch (\Exception $e) {
                            $dob = null;
                        }
                    }

                    // Create or update user
                    $existingUserFinal = DB::connection(self::DD_CONN)->table('users')
                        ->where('cnic', $cleanCnic)
                        ->first();

                    if ($existingUserFinal) {
                        $userId = $existingUserFinal->id;
                        DB::connection(self::DD_CONN)->table('users')
                            ->where('id', $userId)
                            ->update([
                                'phone' => $phone,
                                'updated_at' => now(),
                            ]);
                    } else {
                        $userId = DB::connection(self::DD_CONN)->table('users')->insertGetId([
                            'name'       => $name,
                            'cnic'       => $cleanCnic,
                            'email'      => $email,
                            'phone'      => $phone,
                            'password'   => bcrypt($email),
                            'province'   => $provinceId,
                            'division'   => $divisionId,
                            'district'   => $districtId,
                            'tehsil'     => $tehsilId,
                            'dob'        => $dob,
                            'role'       => 2,
                            'source'     => self::SOURCE_MKB,
                            'verified'   => 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Check if applicant already exists for this user
                    $existingApplicantFinal = DB::connection(self::DD_CONN)->table('applicants')
                        ->where('user_id', $userId)
                        ->where('source', self::SOURCE_MKB)
                        ->first();

                    if ($existingApplicantFinal) {
                        $gateExisting = $this->gateApplicantPmt((int) $existingApplicantFinal->id);
                        if (! ($gateExisting['allowed'] ?? false)) {
                            $cnic = $existingApplicantFinal->cnic ?? ($gateExisting['cnic'] ?? null);
                            $ident = !empty($cnic) ? "CNIC {$cnic}" : "applicant ID {$existingApplicantFinal->id}";
                            $errors[] = "PMT blocked applicant {$ident}: " . ($gateExisting['message'] ?? 'PMT not exist');
                            $failedIds[] = $id;
                            continue;
                        }

                        // Update existing applicant
                        $updated = DB::connection(self::DD_CONN)->table('applicants')
                            ->where('id', $existingApplicantFinal->id)
                            ->update([
                                'swoid' => $swdId,
                                'assigndate' => now(),
                                'updated_at' => now(),
                            ]);
                        
                        if ($updated) {
                            $successCount++;
                            $reassignCount++;
                            $this->sendMkbStageStatus($existingApplicantFinal->id, 'assign');
                        } else {
                            $errors[] = "Failed to update existing applicant for CNIC {$adwcApp->cnic}";
                            $failedIds[] = $id;
                        }
                        continue;
                    }

                    // Create new applicant (PMT already cleared above for this CNIC)
                    $applicantPayload = [
                        'user_id'             => $userId,
                        'name'                => $name,
                        'cnic'                => $cleanCnic,
                        'phone'               => $phone,
                        'email'               => $email,
                        'gender'              => substr($adwcApp->gender ?? '', 0, 10),
                        'dob'                 => $dob,
                        'province'            => $provinceId,
                        'division'            => $divisionId,
                        'district'            => $districtId,
                        'tehsil'              => $tehsilId,
                        'residential_address' => substr($adwcApp->address ?? '', 0, 500),
                        'permanent_address'   => $districtName,
                        'father_spouse_name'  => '',
                        'pcrdp_no'            => '',
                        'typeofd'             => '',
                        'causeofd'            => '',
                        'natureofd'           => '',
                        'mobility'            => '',
                        'parent_device'       => '1',
                        'device'              => '',
                        'occupationStatus'    => '',
                        'firmName'            => '',
                        'jobDesignation'      => '',
                        'uniName'             => '',
                        'degreeName'          => '',
                        'delivery'            => '',
                        'height'              => null,
                        'weight'              => '',
                        'applicant_pic'       => '',
                        'experienceLetter'    => '',
                        'attestedAttachment'  => '',
                        'cnicfront'           => '',
                        'cnicback'            => '',
                        'bform'               => '',
                        'appdata'             => '',
                        'otp'                 => '',
                        'verified'            => '',
                        'swoid'               => $swdId,
                        'assigndate'          => now()->toDateTimeString(),
                        'source'              => self::SOURCE_MKB,
                        'mkb_id'              => $adwcApp->id,
                        'created_at'          => now(),
                        'updated_at'          => now(),
                        'applicant_type'      => 'MKB',
                        'beneficiary_status'  => '',
                        'softdel'             => null,
                        'device_attachment'   => '',
                        'remarks'             => '',
                        'suggestion'          => '',
                    ];

                    if (isset($gate['pmt_score']) && is_numeric($gate['pmt_score'])) {
                        $applicantPayload['pmt_score'] = $gate['pmt_score'];
                        $applicantPayload['pmt_status'] = $gate['pmt_status'] ?? AdwcPmtGateService::STATUS_CLEARED;
                        $applicantPayload['pmt_checked_at'] = now();
                    }

                    $applicantId = DB::connection(self::DD_CONN)->table('applicants')->insertGetId($applicantPayload);

                    // ============================================
                    // FIX: Removed the mkb_applicant_id update
                    // This column doesn't exist in the database
                    // The applicant already has mkb_id reference
                    // ============================================

                    $this->sendMkbStageStatus($applicantId, 'assign');
                    
                    $successCount++;
                    $newAssignCount++;
                    
                } catch (\Exception $e) {
                    \Log::warning('Failed to assign individual MKB applicant', [
                        'id' => $id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    $errors[] = "Error: " . $e->getMessage() . " (Applicant ID: {$id})";
                    $failedIds[] = $id;
                    continue;
                }
            }

            DB::connection(self::DD_CONN)->commit();

            $message = '';
            
            if ($successCount > 0) {
                $parts = [];
                if ($newAssignCount > 0) {
                    $parts[] = "{$newAssignCount} new applicant(s) assigned";
                }
                if ($reassignCount > 0) {
                    $parts[] = "{$reassignCount} applicant(s) re-assigned";
                }
                $message = "✓ Successfully " . implode(' and ', $parts) . " to SWO.";
                
                if ($duplicateCnicCount > 0) {
                    $message .= " ⚠️ Skipped {$duplicateCnicCount} duplicate CNIC(s).";
                }
                
                if (!empty($errors)) {
                    $message .= " ⚠️ " . count($errors) . " applicant(s) failed: ";
                    $errorMessages = [];
                    foreach (array_slice($errors, 0, 3) as $error) {
                        $errorMessages[] = $error;
                    }
                    $message .= implode('; ', $errorMessages);
                    if (count($errors) > 3) {
                        $message .= " and " . (count($errors) - 3) . " more...";
                    }
                }
                
                return [
                    'success' => true,
                    'message' => $message,
                    'updated_count' => $successCount,
                    'new_assignments' => $newAssignCount,
                    're_assignments' => $reassignCount,
                    'duplicate_cnics' => $duplicateCnicCount,
                    'total_processed' => count($adwcIds),
                    'total_succeeded' => $successCount,
                    'total_failed' => count($errors),
                    'failed_ids' => $failedIds,
                    'errors' => $errors
                ];
            }

            $message = "✗ Failed to assign any applicants. ";
            if (!empty($errors)) {
                $message .= implode('; ', array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= " and " . (count($errors) - 5) . " more...";
                }
            } else {
                $message .= "Unknown error occurred.";
            }
            
            return [
                'success' => false,
                'message' => $message,
                'errors' => $errors,
                'failed_ids' => $failedIds
            ];

        } catch (\Exception $e) {
            DB::connection(self::DD_CONN)->rollBack();
            
            \Log::error('assignSWOFromAdwc critical error: ' . $e->getMessage(), [
                'trace'   => $e->getTraceAsString(),
                'adwcIds' => $adwcIds,
                'swdId'   => $swdId,
            ]);

            return [
                'success' => false,
                'message' => 'System error: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate unique email for MKB applicant
     */
    protected function generateUniqueEmailForMkb(string $cnic, ?string $originalEmail): string
    {
        $baseEmail = $cnic . '@mkbgmail.com';
        
        if (!$this->emailExistsInUsers($baseEmail)) {
            return $baseEmail;
        }
        
        $counter = 1;
        $finalEmail = $baseEmail;
        $maxAttempts = 100;
        
        while ($this->emailExistsInUsers($finalEmail) && $counter <= $maxAttempts) {
            $finalEmail = $cnic . '_' . $counter . '@mkbgmail.com';
            $counter++;
        }
        
        if ($counter > $maxAttempts) {
            Log::warning('Could not generate unique email for CNIC after ' . $maxAttempts . ' attempts', ['cnic' => $cnic]);
            $finalEmail = $cnic . '_' . time() . '@mkbgmail.com';
        }
        
        return $finalEmail;
    }

    protected function emailExistsInUsers(string $email): bool
    {
        return DB::connection(self::DD_CONN)->table('users')
            ->where('email', $email)
            ->exists();
    }

    protected function validateForeignKey(string $table, $id): ?int
    {
        if (empty($id)) {
            return null;
        }
        
        $exists = DB::connection(self::DD_CONN)->table($table)
            ->where('id', $id)
            ->exists();
        
        return $exists ? (int) $id : null;
    }

    /**
     * Format CNIC to remove dashes and spaces
     */
    protected function formatCnic(?string $cnic): string
    {
        if (empty($cnic)) {
            return '';
        }
        return preg_replace('/[^0-9]/', '', $cnic);
    }

    /**
     * Send MKB stage status to ADWC API
     */
    public function sendMkbStageStatus(int $applicantId, ?string $stage = null): void
    {
        Log::info('ADWC status API called', [
            'applicant_id' => $applicantId,
            'stage' => $stage,
        ]);

        try {
            $result = $this->adwcApiService->sendStatusUpdate($applicantId, $stage);
            
            if ($result['success'] ?? false) {
                Log::info('ADWC status update successful', [
                    'applicant_id' => $applicantId,
                    'stage' => $stage,
                    'response' => $result['response'] ?? null
                ]);
            } else {
                Log::warning('ADWC status update failed', [
                    'applicant_id' => $applicantId,
                    'stage' => $stage,
                    'error' => $result['error'] ?? $result['message'] ?? 'Unknown error'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send MKB stage status', [
                'applicant_id' => $applicantId,
                'stage' => $stage,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Migrate general applicant to another district
     */
    public function migrateGeneralApplicant(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'applicant_id' => 'required|exists:mysql11.applicants,id',
            'migratedistrict' => 'required|exists:mysql11.districts,id',
        ]);

        $currentDate = Carbon::now()->toDateString();
        
        $applicant = DB::connection(self::DD_CONN)->table('applicants')
            ->where('id', $request->applicant_id)
            ->first();

        if (!$applicant) {
            return redirect()->back()->with('error', 'Applicant not found.');
        }

        $src = $this->normalizedApplicantSource($applicant->source ?? null);
        if ($src === self::SOURCE_MKB) {
            return redirect()->back()->with('error', 'MKB applicants cannot be migrated here.');
        }

        if ((int)$applicant->district === (int)$request->migratedistrict) {
            return redirect()->back()->with('warning', 'Applicant is already in this district.');
        }

        DB::connection(self::DD_CONN)->beginTransaction();

        try {
            $applicantUpdated = DB::connection(self::DD_CONN)->table('applicants')
                ->where('id', $request->applicant_id)
                ->where(function($q) {
                    $q->whereNull('applicants.source')
                      ->orWhere('applicants.source', '')
                      ->orWhere('applicants.source', '!=', self::SOURCE_MKB);
                })
                ->update([
                    'district' => $request->migratedistrict,
                    'swoid' => null,
                    'assigndate' => null,
                    'migfrom_district' => $applicant->district,
                    'migrated_date' => $currentDate,
                    'updated_at' => now(),
                ]);

            $userUpdated = DB::connection(self::DD_CONN)->table('users')
                ->where('id', $applicant->user_id)
                ->update([
                    'district' => $request->migratedistrict,
                    'updated_at' => now(),
                ]);

            if ($applicantUpdated === false || $userUpdated === false) {
                throw new \RuntimeException('Database update failed.');
            }

            DB::connection(self::DD_CONN)->commit();

            $sourceDisplay = $applicant->source ?? 'NULL';
            return redirect()->route('viewUsers', ['type' => 'general'])
                ->with('message', "Applicant (Source: {$sourceDisplay}) migrated from district {$applicant->district} to {$request->migratedistrict} successfully.");

        } catch (\Exception $e) {
            DB::connection(self::DD_CONN)->rollBack();
            return redirect()->back()
                ->with('error', 'Failed to migrate applicant: ' . $e->getMessage());
        }
    }

    public function migrateMkbAdwcDistrict(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'applicant_id' => 'required|integer',
            'migratedistrict' => 'required|integer',
        ]);

        $applicant = DB::connection(self::DD_CONN)->table('adwc_applications')
            ->where('id', $request->applicant_id)
            ->where('source', self::SOURCE_MKB)
            ->first();

        if (!$applicant) {
            return redirect()->back()->with('error', 'Applicant not found.');
        }

        $updated = DB::connection(self::DD_CONN)->table('adwc_applications')
            ->where('id', $request->applicant_id)
            ->update([
                'district_id' => $request->migratedistrict,
                'updated_at' => now(),
            ]);

        if ($updated) {
            return redirect()->route('viewUsers', ['type' => 'mkb'])->with('message', 'Applicant migrated successfully.');
        }

        return redirect()->back()->with('error', 'Failed to migrate applicant.');
    }

    /**
     * @param  array{action: string, application_remarks?: string|null}|array<string,mixed>  $data
     */
    public function handleDdAction(array $data, string $type): array    {
        $validatedApplicantId = $data['applicant_id'];

        $applicant = DB::connection(self::DD_CONN)->table('applicants')
            ->where('id', $validatedApplicantId)
            ->first();

        if (!$applicant) {
            return ['success' => false, 'message' => 'Applicant not found.'];
        }

        if ($type === 'mkb' && $this->normalizedApplicantSource($applicant->source ?? null) !== self::SOURCE_MKB) {
            return ['success' => false, 'message' => 'Applicant type mismatch for this dashboard.'];
        }

        if (($data['action'] ?? '') === 'accept') {
            $gate = $this->gateApplicantPmt((int) $validatedApplicantId);
            if (! ($gate['allowed'] ?? false)) {
                return ['success' => false, 'message' => $gate['message'] ?? 'PMT not exist'];
            }
        }

        $status = $data['action'] === 'accept' ? 'Accepted' : 'Rejected';

        $inserted = DB::connection(self::DD_CONN)->table('assessments')->insert([
            'application_id' => $validatedApplicantId,
            'dd_approval' => $status,
            'application_remarks' => $data['application_remarks'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted) {
            $this->sendMkbStageStatus($validatedApplicantId, 'dd');
            return ['success' => true, 'message' => "Applicant {$status} successfully."];
        }

        return ['success' => false, 'message' => 'Failed to insert assessment.'];
    }

    /**
     * @param  array{applicant_ids: array<int>, action: string, application_remarks?: string|null}  $data
     */
    public function handleBulkDdAction(array $data, string $type): array
    {
        $isAccept = ($data['action'] ?? '') === 'accept';
        $eligibleIds = [];

        foreach ($data['applicant_ids'] as $aid) {
            $applicant = DB::connection(self::DD_CONN)->table('applicants')->where('id', $aid)->first();
            if (!$applicant) {
                return ['success' => false, 'message' => 'Applicant not found: ' . $aid];
            }
            if ($type === 'mkb' && $this->normalizedApplicantSource($applicant->source ?? null) !== self::SOURCE_MKB) {
                return ['success' => false, 'message' => 'Applicant type mismatch for ID ' . $aid];
            }
            if ($isAccept) {
                $gate = $this->gateApplicantPmt((int) $aid);
                if (! ($gate['allowed'] ?? false)) {
                    $cnic = $applicant->cnic ?? ($gate['cnic'] ?? null);
                    $ident = !empty($cnic) ? "CNIC {$cnic}" : "ID {$aid}";
                    return ['success' => false, 'message' => "PMT blocked applicant {$ident}: " . ($gate['message'] ?? 'PMT not exist')];
                }
            }
            $eligibleIds[] = $aid;
        }

        $status = $isAccept ? 'Accepted' : 'Rejected';
        $successIds = [];
        $rows = [];

        foreach ($eligibleIds as $id) {
            $successIds[] = $id;
            $rows[] = [
                'application_id' => $id,
                'dd_approval' => $status,
                'application_remarks' => $data['application_remarks'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::connection(self::DD_CONN)->table('assessments')->insert($rows);

        foreach ($successIds as $id) {
            $this->sendMkbStageStatus($id, 'dd');
        }
        
        return ['success' => true, 'updated_count' => count($rows), 'message' => "Successfully {$status} applicants."];
    }

    /**
     * Update NAC status and trigger API call
     */
    public function updateNacStatus(int $applicantId, string $status, ?string $remarks = null): array
    {
        if ($this->isForwardingStageStatus($status)) {
            $gate = $this->gateApplicantPmt($applicantId);
            if (! ($gate['allowed'] ?? false)) {
                return ['success' => false, 'message' => $gate['message'] ?? 'PMT not exist'];
            }
        }

        $exists = DB::connection(self::DD_CONN)->table('assessments')
            ->where('application_id', $applicantId)
            ->exists();

        if ($exists) {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->where('application_id', $applicantId)
                ->update([
                    'nac_status' => $status,
                    'nac_assessment_remarks' => $remarks,
                    'nac_submitted_at' => now(),
                    'nac_submitted_by' => Auth::id(),
                    'updated_at' => now(),
                ]);
        } else {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->insert([
                    'application_id' => $applicantId,
                    'nac_status' => $status,
                    'nac_assessment_remarks' => $remarks,
                    'nac_submitted_at' => now(),
                    'nac_submitted_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        if ($updated) {
            $this->sendMkbStageStatus($applicantId, 'nac');
            return ['success' => true, 'message' => "NAC status updated to {$status}"];
        }

        return ['success' => false, 'message' => 'Failed to update NAC status'];
    }

    /**
     * Update Scrutiny status and trigger API call
     */
    public function updateScrutinyStatus(int $applicantId, string $status, ?string $remarks = null): array
    {
        if ($this->isForwardingStageStatus($status)) {
            $gate = $this->gateApplicantPmt($applicantId);
            if (! ($gate['allowed'] ?? false)) {
                return ['success' => false, 'message' => $gate['message'] ?? 'PMT not exist'];
            }
        }

        $exists = DB::connection(self::DD_CONN)->table('assessments')
            ->where('application_id', $applicantId)
            ->exists();

        if ($exists) {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->where('application_id', $applicantId)
                ->update([
                    'scrty_status' => $status,
                    'scrty_assessment_remarks' => $remarks,
                    'scrty_submitted_at' => now(),
                    'scrty_submitted_by' => Auth::id(),
                    'updated_at' => now(),
                ]);
        } else {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->insert([
                    'application_id' => $applicantId,
                    'scrty_status' => $status,
                    'scrty_assessment_remarks' => $remarks,
                    'scrty_submitted_at' => now(),
                    'scrty_submitted_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        if ($updated) {
            $this->sendMkbStageStatus($applicantId, 'scrutiny');
            return ['success' => true, 'message' => "Scrutiny status updated to {$status}"];
        }

        return ['success' => false, 'message' => 'Failed to update Scrutiny status'];
    }

    /**
     * Update DWRU status and trigger API call
     */
    public function updateDwruStatus(int $applicantId, string $status, ?string $remarks = null): array
    {
        if ($this->isForwardingStageStatus($status)) {
            $gate = $this->gateApplicantPmt($applicantId);
            if (! ($gate['allowed'] ?? false)) {
                return ['success' => false, 'message' => $gate['message'] ?? 'PMT not exist'];
            }
        }

        $exists = DB::connection(self::DD_CONN)->table('assessments')
            ->where('application_id', $applicantId)
            ->exists();

        if ($exists) {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->where('application_id', $applicantId)
                ->update([
                    'dwru_status' => $status,
                    'dwru_assessment_remarks' => $remarks,
                    'dwru_submitted_at' => now(),
                    'dwru_submitted_by' => Auth::id(),
                    'updated_at' => now(),
                ]);
        } else {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->insert([
                    'application_id' => $applicantId,
                    'dwru_status' => $status,
                    'dwru_assessment_remarks' => $remarks,
                    'dwru_submitted_at' => now(),
                    'dwru_submitted_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        if ($updated) {
            $this->sendMkbStageStatus($applicantId, 'dwru');
            return ['success' => true, 'message' => "DWRU status updated to {$status}"];
        }

        return ['success' => false, 'message' => 'Failed to update DWRU status'];
    }

    /**
     * Forward case to Director and trigger API call
     */
    public function forwardCaseToDirector(int $applicantId, int $districtId): array
    {
        $gate = $this->gateApplicantPmt($applicantId);
        if (! ($gate['allowed'] ?? false)) {
            return ['success' => false, 'message' => $gate['message'] ?? 'PMT not exist'];
        }

        $exists = DB::connection(self::DD_CONN)->table('assessments')
            ->where('application_id', $applicantId)
            ->exists();

        if ($exists) {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->where('application_id', $applicantId)
                ->whereNull('forwarded_by_director')
                ->update([
                    'forwarded_by_director' => 1,
                    'forwarded_to_district' => $districtId,
                    'forwarded_at' => now(),
                    'updated_at' => now(),
                ]);
        } else {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->insert([
                    'application_id' => $applicantId,
                    'forwarded_by_director' => 1,
                    'forwarded_to_district' => $districtId,
                    'forwarded_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        if ($updated) {
            $this->sendMkbStageStatus($applicantId, 'director');
            return ['success' => true, 'message' => 'Case forwarded to Director'];
        }

        return ['success' => false, 'message' => 'Failed to forward case'];
    }

    /**
     * PMT gate for ADWC stages (uses WCCM ADWC DB columns via mysql11).
     * Device handover must NOT call this.
     *
     * @return array{allowed:bool,message:string,pmt_score:mixed,pmt_status:?string}
     */
    public function checkApplicantPmtGate(int $applicantId): array
    {
        return app(AdwcPmtGateService::class)->ensureEligibleForApplicant($applicantId);
    }

    /**
     * @return array{allowed:bool,message:string,pmt_score:mixed,pmt_status:?string}
     */
    protected function gateApplicantPmt(int $applicantId): array
    {
        return $this->checkApplicantPmtGate($applicantId);
    }

    /**
     * Only block forward/accept paths; rejections can still be recorded.
     */
    protected function isForwardingStageStatus(string $status): bool
    {
        $normalized = strtolower(trim($status));
        return in_array($normalized, [
            'accept',
            'accepted',
            'approve',
            'approved',
            'pass',
            'passed',
            'forward',
            'forwarded',
            'shortlist',
            'shortlisted',
        ], true);
    }

    /**
     * Update device handover status and trigger API call
     */
    public function updateDeviceHandoverStatus(int $applicantId, string $status, ?string $remarks = null): array
    {
        $exists = DB::connection(self::DD_CONN)->table('assessments')
            ->where('application_id', $applicantId)
            ->exists();

        if ($exists) {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->where('application_id', $applicantId)
                ->update([
                    'device_received_status' => $status,
                    'deviceremarks' => $remarks,
                    'device_received_date' => now(),
                    'updated_at' => now(),
                ]);
        } else {
            $updated = DB::connection(self::DD_CONN)->table('assessments')
                ->insert([
                    'application_id' => $applicantId,
                    'device_received_status' => $status,
                    'deviceremarks' => $remarks,
                    'device_received_date' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        if ($updated) {
            $this->sendMkbStageStatus($applicantId, 'device');
            return ['success' => true, 'message' => 'Device handover status updated'];
        }

        return ['success' => false, 'message' => 'Failed to update device status'];
    }

    /** MKB-only fast-path after verification */
    public function markReceivedCompleteWorkflow(Request $request): array
    {
        $validated = $request->validate([
            'applicant_id' => 'required|exists:mysql11.applicants,id',
            'action_type' => 'required|in:mark_received',
            'remarks' => 'nullable|string|max:500',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:5120',
        ]);

        $applicantId = (int) $validated['applicant_id'];
        $applicant = DB::connection(self::DD_CONN)->table('applicants')->where('id', $applicantId)->first();
        if (!$applicant || $this->normalizedApplicantSource($applicant->source ?? null) !== self::SOURCE_MKB) {
            return ['success' => false, 'message' => 'Invalid applicant for MKB action.'];
        }

        // Fast-path still advances DD/NAC/setup — PMT must clear (device handover alone is ungated elsewhere)
        $gate = $this->gateApplicantPmt($applicantId);
        if (! ($gate['allowed'] ?? false)) {
            return ['success' => false, 'message' => $gate['message'] ?? 'PMT not exist'];
        }

        $userId = Auth::id();
        $now = now();

        $updateData = [
            'dd_approval' => 'Accepted',
            'nac_status' => 'Accept',
            'nac_submitted_by' => $userId,
            'nac_submitted_at' => $now,
            'scrty_status' => 'Accept',
            'scrty_submitted_by' => $userId,
            'scrty_submitted_at' => $now,
            'dwru_status' => 'Accept',
            'drwc_submitted_by' => $userId,
            'drwc_submitted_at' => $now,
            'forwarded_by_director' => 'shortlist',
            'forwarded_at' => $now,
            'device_received_status' => 'Received',
            'device_received_date' => $now->toDateString(),
            'meeting_date' => $now->toDateString(),
            'drwc_meeting_date' => $now->toDateString(),
            'scrty_meeting_date' => $now->toDateString(),
            'updated_at' => $now,
            'general_pwd_suggestions' => $validated['remarks'] ?? null,
        ];

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $index => $file) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileName = 'applicant_'.$applicantId.'_'.time().'_'.$index.'.'.$extension;

                Storage::disk('public')->putFileAs('attachments/applicant_'.$applicantId, $file, $fileName);

                $filePath = 'attachments/applicant_'.$applicantId.'/'.$fileName;
                $lowerName = strtolower($originalName);
                if (str_contains($lowerName, 'device') || str_contains($lowerName, 'picture') || str_contains($lowerName, 'image')) {
                    $updateData['device_picture'] = $filePath;
                } elseif (str_contains($lowerName, 'thumb') || str_contains($lowerName, 'impression')) {
                    $updateData['thumb_impression'] = $filePath;
                } else {
                    $updateData['deviceremarks'] = $filePath;
                }
            }
        }

        $assessment = DB::connection(self::DD_CONN)->table('assessments')
            ->where('application_id', $applicantId)
            ->first();

        if ($assessment) {
            DB::connection(self::DD_CONN)->table('assessments')
                ->where('application_id', $applicantId)
                ->update($updateData);
        } else {
            $updateData['application_id'] = $applicantId;
            $updateData['created_at'] = $now;
            DB::connection(self::DD_CONN)->table('assessments')->insert($updateData);
        }

        $this->sendMkbStageStatus($applicantId, 'fastpath');

        return [
            'success' => true,
            'message' => 'Applicant marked as received with all approvals completed successfully',
        ];
    }
}
