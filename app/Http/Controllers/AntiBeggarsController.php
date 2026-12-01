<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class AntiBeggarsController extends Controller
{
    private $apiBase      = 'https://antibeggary.punjab.gov.pk/api/ddstore';
    private $apiCapture   = '';
    private $apiHandover  = '';
    private $apiUniversal = '';
    private $apiDischarge = '';
    private $apiActivities;

    public function __construct()
    {
        $base = env('VMIS_API_URL', env('ANTI_BEGGARY_API_URL', 'http://127.0.0.1:8001/api'));
        $this->apiCapture    = $base . '/captures';
        $this->apiHandover   = $base . '/handovers';
        $this->apiUniversal  = $base . '/universal-form';
        $this->apiDischarge  = $base . '/discharge';
        $this->apiActivities = env('ANTI_BEGGARY_ACTIVITIES_URL', $base . '/rehab-activities');
    }

    // ─── Common DD fields ──────────────────────────────────
    private function ddFields(): array
    {
        return [
            'username'    => Auth::user()->email,
            'dd_id'       => Auth::user()->id,
            'dd_name'     => Auth::user()->name,
            'dd_district' => Auth::user()->district ?? '',
            'source'      => 'DPMIS',
        ];
    }

    // ─── Get Bearer Token (session-based, 24hr expiry) ─────
    private function getApiToken(): ?string
    {
        if (session()->has('vmis_api_token') && session()->has('vmis_token_expiry')) {
            if (now()->lt(session('vmis_token_expiry'))) {
                return session('vmis_api_token');
            }
        }

        try {
            $response = Http::timeout(10)->post(
                env('VMIS_API_URL', env('ANTI_BEGGARY_API_URL')) . '/auth/login',
                [
                    'username'   => env('VMIS_API_USERNAME', env('ANTI_BEGGARY_USERNAME')),
                    'api_key'    => env('VMIS_API_KEY', env('ANTI_BEGGARY_API_KEY')),
                    'secret_key' => env('VMIS_API_SECRET', env('ANTI_BEGGARY_SECRET_KEY')),
                ]
            );

            if ($response->successful() && ($response->json()['success'] ?? false)) {
                $token = $response->json()['access_token'] ?? null;
                if ($token) {
                    session([
                        'vmis_api_token'    => $token,
                        'vmis_token_expiry' => now()->addHours(23),
                    ]);
                    cache()->put('anti_beggary_api_token', $token, now()->addHours(23));
                    return $token;
                }
            }
            \Log::error('VMIS login failed', ['status' => $response->status(), 'body' => $response->body()]);
        } catch (\Exception $e) {
            \Log::error('VMIS API login exception: ' . $e->getMessage());
        }

        return null;
    }

    // ─── Show Registration Form ────────────────────────────
    public function create()
    {
        try {
            $response  = Http::timeout(10)->get('https://antibeggary.punjab.gov.pk/api/districts');
            $raw       = $response->successful() ? $response->json() : [];
            $districts = collect($raw)->map(function ($d) {
                if (!is_array($d)) return ['id' => $d, 'name' => $d];
                return [
                    'id'   => is_array($d['id']   ?? null) ? ($d['id'][0]   ?? '') : ($d['id']   ?? ''),
                    'name' => is_array($d['name'] ?? null) ? ($d['name'][0] ?? '') : ($d['name'] ?? ''),
                ];
            })->filter(fn($d) => !empty($d['name']))->values();

            $userDistrict   = Auth::user()->district ?? '';
            $matched        = $districts->first(fn($d) => strtolower($d['name']) === strtolower($userDistrict));
            $userDistrictId = $matched ? $matched['id'] : '';
        } catch (\Exception $e) {
            $userDistrictId = '';
        }

        return view('DD.registration-form', compact('userDistrictId'));
    }

    // ─── Submit Registration Form → API ───────────────────
    public function store(Request $request)
    {
        set_time_limit(120);
        $request->validate([
            'fname'               => 'required|string|max:255',
            'lname'               => 'required|string|max:255',
            'father_name'         => 'required|string|max:255',
            'residential_address' => 'required|string',
            'permanent_address'   => 'required|string',
            'cnic'                => 'nullable|string|size:13',
            'age'                 => 'nullable|integer|min:0',
            'gender'              => 'nullable|in:Male,Female,Transgender',
        ]);

        try {
            $multipart = [];
            $fields = [
                'fname'               => $request->fname,
                'lname'               => $request->lname,
                'father_name'         => $request->father_name,
                'cnic'                => $request->cnic,
                'age'                 => $request->age,
                'gender'              => $request->gender,
                'area_capture'        => $request->area_capture,
                'residential_address' => $request->residential_address,
                'permanent_address'   => $request->permanent_address,
                'district_id'         => $request->district_id,
                'type_of_beggary'     => $request->type_of_beggary,
                'link_to_gang'        => $request->link_to_gang,
                'gang_details'        => $request->gang_details,
                'captured_by'         => $request->captured_by,
                'check_in'            => $request->check_in,
                'previous_visit'      => $request->previous_visit ?? 0,
                'beggar_home'         => $request->beggar_home,
                'rehab_type'          => $request->rehab_type,
                'disease'             => $request->disease,
                'disease_description' => $request->disease_description,
                'marital_status'      => $request->marital_status,
                'children'            => $request->children ?? 0,
                'siblings'            => $request->siblings ?? 0,
                'belonging_item'      => json_encode($request->belonging_item ?? []),
                'source'              => 'DPMIS',
                'capturesource'       => 'DD',
                'dd_id'               => Auth::user()->id,
                'dd_name'             => Auth::user()->name,
                'dd_district'         => Auth::user()->district ?? null,
            ];

            foreach ($fields as $key => $value) {
                $multipart[] = ['name' => $key, 'contents' => $value ?? ''];
            }

            if ($request->has('child_name')) {
                $children = [];
                foreach ($request->child_name as $i => $name) {
                    if (!empty(trim($name ?? ''))) {
                        $children[] = [
                            'name'   => $name,
                            'age'    => $request->child_age[$i] ?? '',
                            'gender' => $request->child_gender[$i] ?? '',
                        ];
                    }
                }
                $multipart[] = ['name' => 'children_details', 'contents' => json_encode($children)];
            }

            foreach (['face', 'left', 'front', 'right', 'iris', 'bv'] as $field) {
                $inputName = $field . '_image_file';
                if ($request->hasFile($inputName)) {
                    $file        = $request->file($inputName);
                    $multipart[] = [
                        'name'     => $inputName,
                        'contents' => fopen($file->getRealPath(), 'r'),
                        'filename' => $file->getClientOriginalName(),
                    ];
                }
            }

            $response = Http::timeout(60)->asMultipart()->post($this->apiBase, $multipart);

            if ($response->successful()) {
                return redirect('dd/anti-beggars/registration-form')->with('success', 'Beggar registered successfully!');
            }
            return back()->withInput()->with('error', 'API Error ' . $response->status() . ': ' . $response->body());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    // ─── CNIC Check ────────────────────────────────────────
    public function checkCnic(Request $request)
    {
        try {
            $response = Http::timeout(10)->post($this->apiBase . '/check-cnic', ['cnic' => $request->cnic]);
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    // ════════════════════════════════════════════════════════
    // VOLUNTARY CASES — DD APPROVAL
    // ════════════════════════════════════════════════════════

    public function voluntaryPending()
    {
        $cases = []; // Will be replaced with API call
        return view('DD.voluntary-pending', compact('cases'));
    }

    public function voluntaryApproved()
    {
        $cases = []; // Will be replaced with API call
        return view('DD.voluntary-approved', compact('cases'));
    }

    public function voluntaryRejected()
    {
        $cases = []; // Will be replaced with API call
        return view('DD.voluntary-rejected', compact('cases'));
    }

    public function voluntaryDischarge()
    {
        $cases = []; // Will be replaced with API call
        return view('DD.voluntary-discharge', compact('cases'));
    }

    // ════════════════════════════════════════════════════════
    // PUBLIC REPORTS
    // ════════════════════════════════════════════════════════

    public function publicReportsList()
    {
        try {
            $token    = $this->getApiToken();
            $response = Http::timeout(15)
                ->withToken($token ?? '')
                ->accept('application/json')
                ->get(env('VMIS_API_URL', env('ANTI_BEGGARY_API_URL')) . '/public-reports', [
                    'district' => Auth::user()->district ?? '',
                    'username' => Auth::user()->email,
                ]);
            $reports = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
        } catch (\Exception $e) {
            $reports = [];
            \Log::error('Public reports list failed: ' . $e->getMessage());
        }
        return view('DD.public-reports-list', compact('reports'));
    }

    public function publicReportClaim(Request $request, $id)
    {
        try {
            $token    = $this->getApiToken();
            $response = Http::timeout(15)
                ->withToken($token ?? '')
                ->accept('application/json')
                ->post(env('VMIS_API_URL', env('ANTI_BEGGARY_API_URL')) . '/public-reports/' . $id . '/claim',
                    array_merge($request->except(['_token']), $this->ddFields())
                );
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function publicReportFieldResponse(Request $request, $id)
    {
        try {
            $token    = $this->getApiToken();
            $response = Http::timeout(15)
                ->withToken($token ?? '')
                ->accept('application/json')
                ->post(env('VMIS_API_URL', env('ANTI_BEGGARY_API_URL')) . '/public-reports/' . $id . '/field-response',
                    array_merge($request->except(['_token']), $this->ddFields())
                );
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ════════════════════════════════════════════════════════
    // STEP 2 — CAPTURE
    // ════════════════════════════════════════════════════════

    public function captureIndex()
    {
        try {
            $token    = $this->getApiToken();
            $response = Http::timeout(15)
                ->withToken($token ?? '')
                ->accept('application/json')
                ->get($this->apiCapture, ['username' => Auth::user()->email]);
            $captures = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
        } catch (\Exception $e) {
            $captures = [];
        }
        return view('DD.capture-list', compact('captures'));
    }

    public function captureCreate()
    {
        try {
            $response  = Http::timeout(10)->get(env('VMIS_API_URL', env('ANTI_BEGGARY_API_URL')) . '/districts');
            $raw       = $response->successful() ? $response->json() : [];
            $districts = collect($raw)->map(function ($d) {
                if (!is_array($d)) return ['id' => $d, 'name' => $d];
                return [
                    'id'   => is_array($d['id']   ?? null) ? ($d['id'][0]   ?? '') : ($d['id']   ?? ''),
                    'name' => is_array($d['name'] ?? null) ? ($d['name'][0] ?? '') : ($d['name'] ?? ''),
                ];
            })->filter(fn($d) => !empty($d['name']))->values()->toArray();
        } catch (\Exception $e) {
            $districts = [];
        }
        return view('DD.capture-form', compact('districts'));
    }

    public function captureStore(Request $request)
    {
        set_time_limit(120);
        try {
            $token     = $this->getApiToken();
            $multipart = [];
            foreach ($request->except(['_token']) as $key => $value) {
                if ($request->hasFile($key)) {
                    $file        = $request->file($key);
                    $multipart[] = ['name' => $key, 'contents' => fopen($file->getRealPath(), 'r'), 'filename' => $file->getClientOriginalName()];
                } else {
                    $multipart[] = ['name' => $key, 'contents' => is_array($value) ? json_encode($value) : ($value ?? '')];
                }
            }

            // Field mapping fixes
            // 1. district: send district name (string) not district_id
            $multipart[] = ['name' => 'district',     'contents' => Auth::user()->district ?? ''];
            // 2. nationality: default to Pakistani if not in form
            $multipart[] = ['name' => 'nationality',  'contents' => $request->input('nationality', 'Pakistani')];
            // 3. cnic: ensure it exists even if empty
            if (!$request->has('cnic')) {
                $multipart[] = ['name' => 'cnic', 'contents' => ''];
            }
            // 4. vulnerability: send as individual array items
            $vulnRaw = $request->input('vulnerability', '');
            $vulnArr = $vulnRaw ? array_values(array_filter(array_map('trim', explode(',', $vulnRaw)))) : [];
            if (empty($vulnArr)) {
                $multipart[] = ['name' => 'vulnerability[]', 'contents' => ''];
            } else {
                foreach ($vulnArr as $v) {
                    $multipart[] = ['name' => 'vulnerability[]', 'contents' => $v];
                }
            }

            foreach ($this->ddFields() as $key => $value) {
                $multipart[] = ['name' => $key, 'contents' => $value ?? ''];
            }

            $response = Http::timeout(60)->withToken($token ?? '')->asMultipart()->post($this->apiCapture, $multipart);

            if ($response->successful()) {
                return redirect()->route('dd.antiBeggars.capture.index')->with('success', 'Capture record submitted successfully!');
            }
            return back()->withInput()->with('error', 'API Error ' . $response->status() . ': ' . $response->body());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    public function captureShow($id)
    {
        try {
            $token    = $this->getApiToken();
            $response = Http::timeout(15)->withToken($token ?? '')->accept('application/json')->get($this->apiCapture . '/' . $id);
            $capture  = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
        } catch (\Exception $e) {
            $capture = [];
        }
        return view('DD.capture-list', compact('capture'));
    }

    // ════════════════════════════════════════════════════════
    // STEP 5 — HANDOVER
    // ════════════════════════════════════════════════════════

    public function handoverCreate()
    {
        return view('DD.handover-form');
    }

    public function handoverStore(Request $request)
    {
        set_time_limit(120);
        try {
            $token = $this->getApiToken();
            $data  = $request->except(['_token']);

            $data['capture_id'] = $request->input('capture_id') ?? $request->query('capture_id');
            if (!empty($data['receipt_datetime'])) {
                $data['receipt_datetime'] = \Carbon\Carbon::parse($data['receipt_datetime'])
                    ->utc()
                    ->addMinutes(5)
                    ->format('Y-m-d H:i:s');
            } else {
                $data['receipt_datetime'] = \Carbon\Carbon::now()->utc()->addMinutes(5)->format('Y-m-d H:i:s');
            }

            $data = array_merge($data, $this->ddFields());
            $response = Http::timeout(60)->withToken($token ?? '')->accept('application/json')->post($this->apiHandover, $data);

            if ($response->successful()) {
                return redirect()->route('dd.antiBeggars.capture.index')->with('success', 'Handover submitted successfully!');
            }
            return back()->withInput()->with('error', 'API Error ' . $response->status() . ': ' . $response->body());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    public function handoverShow($id)
    {
        try {
            $token    = $this->getApiToken();
            $response = Http::timeout(15)->withToken($token ?? '')->accept('application/json')->get($this->apiHandover . '/' . $id);
            $handover = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
        } catch (\Exception $e) {
            $handover = [];
        }
        return view('DD.handover-detail', compact('handover'));
    }

    // ════════════════════════════════════════════════════════
    // STEP 6 — UNIVERSAL FORM
    // ════════════════════════════════════════════════════════

    public function universalFormIndex(Request $request)
    {
        try {
            $token    = $this->getApiToken();
            $params   = array_filter([
                'search'      => $request->search,
                'department'  => $request->department,
                'district_id' => $request->district_id,
                'per_page'    => $request->per_page ?? 25,
                'username'    => Auth::user()->email,
            ]);
            $response = Http::timeout(15)
                ->withToken($token ?? '')
                ->accept('application/json')
                ->get($this->apiUniversal, $params);
            $records = $response->successful() ? ($response->json()['data'] ?? []) : [];
        } catch (\Exception $e) {
            $records = [];
            \Log::error('Universal form list failed: ' . $e->getMessage());
        }
        return view('DD.universal-form-list', compact('records'));
    }

    public function universalFormCreate()
    {
        try {
            $response  = Http::timeout(10)->get(env('VMIS_API_URL') . '/districts');
            $raw       = $response->successful() ? $response->json() : [];
            $districts = collect($raw)->map(function ($d) {
                if (!is_array($d)) return ['id' => $d, 'name' => $d];
                return [
                    'id'   => is_array($d['id']   ?? null) ? ($d['id'][0]   ?? '') : ($d['id']   ?? ''),
                    'name' => is_array($d['name'] ?? null) ? ($d['name'][0] ?? '') : ($d['name'] ?? ''),
                ];
            })->filter(fn($d) => !empty($d['name']))->values()->toArray();
        } catch (\Exception $e) {
            $districts = [];
        }
        return view('DD.universal-form', compact('districts'));
    }

    public function universalFormStore(Request $request)
    {
        set_time_limit(120);
        try {
            $token     = $this->getApiToken();
            $multipart = [];
            foreach ($request->except(['_token']) as $key => $value) {
                if ($request->hasFile($key)) {
                    $file        = $request->file($key);
                    $multipart[] = ['name' => $key, 'contents' => fopen($file->getRealPath(), 'r'), 'filename' => $file->getClientOriginalName()];
                } else {
                    $multipart[] = ['name' => $key, 'contents' => is_array($value) ? json_encode($value) : ($value ?? '')];
                }
            }
            foreach ($this->ddFields() as $key => $value) {
                $multipart[] = ['name' => $key, 'contents' => $value ?? ''];
            }

            $response = Http::timeout(60)->withToken($token ?? '')->asMultipart()->post($this->apiUniversal, $multipart);

            if ($response->successful()) {
                return redirect()->route('dd.antiBeggars.universalForm.create')->with('success', 'Registration submitted successfully!');
            }
            return back()->withInput()->with('error', 'API Error ' . $response->status() . ': ' . $response->body());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    public function universalFormShow($id)
    {
        try {
            $token         = $this->getApiToken();
            $response      = Http::timeout(15)->withToken($token ?? '')->accept('application/json')->get($this->apiUniversal . '/' . $id);
            $universalForm = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
        } catch (\Exception $e) {
            $universalForm = [];
        }
        return view('DD.universal-form-detail', compact('universalForm'));
    }

    // ════════════════════════════════════════════════════════
    // STEP 7 — ACTIVITIES
    // ════════════════════════════════════════════════════════

    public function activitiesIndex()
    {
        try {
            $token      = $this->getApiToken();
            $response   = Http::timeout(15)
                ->withToken($token ?? '')
                ->accept('application/json')
                ->get($this->apiActivities, ['username' => Auth::user()->email]);
            $activities = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
            if (!$response->successful()) {
                \Log::error('Activities API failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                    'token'  => $token ? 'present' : 'null',
                    'url'    => $this->apiActivities,
                ]);
            }
        } catch (\Exception $e) {
            $activities = [];
            \Log::error('Activities API exception: ' . $e->getMessage());
        }
        return view('DD.activities-list', compact('activities'));
    }

    public function activitiesCreate()
    {
        return view('DD.activities-form');
    }

    public function activitiesStore(Request $request)
    {
        set_time_limit(120);
        try {
            $token    = $this->getApiToken();
            $data     = array_merge($request->except(['_token']), $this->ddFields());
            $response = Http::timeout(60)->withToken($token ?? '')->accept('application/json')->post($this->apiActivities, $data);

            if ($response->successful()) {
                return redirect()->route('dd.antiBeggars.activities.index')->with('success', 'Activity record submitted successfully!');
            }
            \Log::error('Activities store failed', ['status' => $response->status(), 'body' => $response->body()]);
            return back()->withInput()->with('error', 'API Error ' . $response->status() . ': ' . $response->body());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    public function activitiesShow($id)
    {
        try {
            $token    = $this->getApiToken();
            $response = Http::timeout(15)->withToken($token ?? '')->accept('application/json')->get($this->apiActivities . '/' . $id);
            $activity = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
        } catch (\Exception $e) {
            $activity = [];
        }
        return view('DD.activities-detail', compact('activity'));
    }

    // ════════════════════════════════════════════════════════
    // STEP 9 — DISCHARGE
    // ════════════════════════════════════════════════════════

    public function dischargeCreate()
    {
        return view('DD.discharge-form');
    }

    public function dischargeStore(Request $request)
    {
        set_time_limit(120);
        try {
            $token    = $this->getApiToken();
            $data     = array_merge($request->except(['_token']), $this->ddFields());
            $response = Http::timeout(60)->withToken($token ?? '')->accept('application/json')->post($this->apiDischarge, $data);

            if ($response->successful()) {
                return redirect()->route('dd.antiBeggars.discharge.create')->with('success', 'Discharge record submitted successfully!');
            }
            return back()->withInput()->with('error', 'API Error ' . $response->status() . ': ' . $response->body());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    public function dischargeShow($id)
    {
        try {
            $token     = $this->getApiToken();
            $response  = Http::timeout(15)->withToken($token ?? '')->accept('application/json')->get($this->apiDischarge . '/' . $id);
            $discharge = $response->successful() ? ($response->json()['data'] ?? $response->json()) : [];
        } catch (\Exception $e) {
            $discharge = [];
        }
        return view('DD.discharge-detail', compact('discharge'));
    }
}
