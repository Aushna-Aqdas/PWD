@extends('frontside.layouts.app_no_sidebar')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<style>
    /* ── PWD Theme Variables ── */
    :root {
        --pwd-primary:   #0e3e66;
        --pwd-secondary: #1a5a96;
        --pwd-light:     #e8f0f8;
        --pwd-accent:    #f0a500;
        --pwd-danger:    #dc3545;
        --pwd-success:   #0e3e66;
    }

    .ab-wrapper {
        background: #f4f7fc;
        min-height: 100vh;
        padding: 24px 0 40px;
        margin: 2% auto 0;
        width: 100%;
        box-sizing: border-box;
    }

    .row.g-3 {
        --bs-gutter-x: 1rem;
        --bs-gutter-y: 1rem;
    }

    .row.g-3 > * {
        padding-right: calc(var(--bs-gutter-x) * 0.5);
        padding-left: calc(var(--bs-gutter-x) * 0.5);
        margin-top: var(--bs-gutter-y);
    }

    /* ── Card ── */
    .ab-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(14,62,102,0.10);
        overflow: hidden;
    }

    .ab-card-header {
        background: var(--pwd-primary);
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ab-card-header h4 {
        color: #fff;
        margin: 0;
        font-size: 1.15rem;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .ab-card-header .header-icon {
        width: 38px;
        height: 38px;
        background: rgba(255,255,255,0.15);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
    }

    /* ── Section Titles ── */
    .section-title {
        color: var(--pwd-primary);
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--pwd-light);
        margin-bottom: 18px !important;
    }

    /* ── Form Controls ── */
    .form-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: block;
    }

    .form-control, .form-select {
        border: 1.5px solid #d1dbe8;
        border-radius: 7px;
        font-size: 0.875rem;
        padding: 10px 12px;
        transition: border-color 0.2s, box-shadow 0.2s;
        background-color: #fff;
        min-height: 38px;
        line-height: 1.5;
    }

    .form-control::placeholder {
        font-size: 0.875rem;
        color: #9ca3af;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--pwd-secondary);
        box-shadow: 0 0 0 3px rgba(14,62,102,0.10);
        outline: none;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }

    /* ── Camera / Biometrics Section ── */
    .camera-section {
        background: var(--pwd-light);
        border: 1.5px dashed #b0c4de;
        border-radius: 10px;
        padding: 18px;
    }

    .mode-toggle {
        display: inline-flex;
        border: 1.5px solid var(--pwd-primary);
        border-radius: 7px;
        overflow: hidden;
    }

    .mode-toggle-btn {
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        background: #fff;
        color: var(--pwd-primary);
        border: none;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
        flex: 1;
        white-space: nowrap;
        min-width: 120px;
    }

    .mode-toggle-btn.active,
    .mode-toggle-btn:hover {
        background: var(--pwd-primary);
        color: #fff;
    }

    .profile-pic {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid var(--pwd-secondary);
        display: block;
        margin: 0 auto;
    }

    .image-preview-container {
        position: relative;
        display: inline-block;
        margin: 0 auto;
    }

    .remove-image {
        position: absolute;
        top: -8px;
        right: -8px;
        background: var(--pwd-danger);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        font-size: 16px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: background 0.2s;
    }

    .remove-image:hover {
        background: #c82333;
    }

    .capture-btn, .upload-btn {
        background: var(--pwd-primary);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .capture-btn:hover, .upload-btn:hover {
        background: var(--pwd-secondary);
    }

    /* ── Validation Status ── */
    .validation-status {
        font-size: 0.75rem;
        margin-top: 4px;
        text-align: center;
        min-height: 16px;
    }

    .validation-success { color: var(--pwd-success); }
    .validation-error   { color: var(--pwd-danger); }
    .validation-warning { color: #856404; }

    /* ── Belonging Entry ── */
    .belonging-entry {
        background: var(--pwd-light);
        border-radius: 8px;
        border: 1px solid #d1dbe8;
    }

    /* ── Children Entry ── */
    .child-entry {
        background: #f8fafd;
        border-radius: 8px;
        border: 1px solid #d1dbe8;
    }

    /* ── Buttons ── */
    .btn-pwd {
        background: var(--pwd-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 28px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: background 0.2s, transform 0.1s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-pwd:hover {
        background: var(--pwd-secondary);
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-pwd-outline {
        background: transparent;
        color: var(--pwd-primary);
        border: 1.5px solid var(--pwd-primary);
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-pwd-outline:hover {
        background: var(--pwd-primary);
        color: #fff;
    }

    .btn-pwd-outline.btn-sm {
        padding: 6px 12px;
        font-size: 0.8rem;
    }

    .btn-pwd-sm {
        background: var(--pwd-primary);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 5px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-pwd-sm:hover { background: var(--pwd-secondary); color: #fff; }

    .submit-area .btn,
    .modal-footer .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-title {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* ── DD Info Badge ── */
    .dd-info-badge {
        background: var(--pwd-light);
        border: 1px solid #b0c4de;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 0.82rem;
        color: var(--pwd-primary);
        font-weight: 600;
    }

    .dd-info-badge i { margin-right: 6px; }

    /* ── Alerts ── */
    .alert { border-radius: 8px; font-size: 0.875rem; }

    /* ── Submit Area ── */
    .submit-area {
        background: var(--pwd-light);
        border-top: 2px solid #d1dbe8;
        padding: 20px 24px;
        text-align: center;
        border-radius: 0 0 12px 12px;
    }

    /* ── Modal header ── */
    .modal-header { background: var(--pwd-primary); color: #fff; }
    .modal-header .close, .modal-header .btn-close { color: #fff; opacity: 1; }
    .modal-title { color: #fff; }

    /* ── Video / Camera Feed ── */
    #video {
        background: #000;
        border-radius: 8px;
        width: 100%;
        max-height: 220px;
        object-fit: cover;
    }

    /* ── CNIC Check Section ── */
    #cnic_result { min-height: 20px; font-size: 0.82rem; }
</style>

<div class="ab-wrapper">
<div class="container">
<div class="row justify-content-center">
<div class="col-xl-10 col-lg-11">

    {{-- Breadcrumb --}}
    <nav class="mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb" style="font-size:0.82rem;">
            <li class="breadcrumb-item">
                <a href="{{ route('dd.antiBeggars.dashboard') }}" style="color:var(--pwd-primary);">Anti Beggars Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Registration Form</li>
        </ol>
    </nav>

    {{-- Back Button --}}
    <a href="{{ route('dd.antiBeggars.dashboard') }}" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

    <div class="ab-card card">

        {{-- Header --}}
        <div class="ab-card-header">
            <div class="header-icon"><i class="fas fa-user-plus"></i></div>
            <h4>Beggar Rehabilitation Registration Form</h4>
        </div>

        <div class="card-body p-4">

            {{-- Alerts --}}
            @if (session('success'))
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;box-shadow:0 8px 40px rgba(14,62,102,0.18);">
            <div style="background:var(--pwd-success);padding:32px 24px 20px;text-align:center;">
                <div style="width:70px;height:70px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="fas fa-check" style="color:#fff;font-size:2rem;"></i>
                </div>
                <h4 style="color:#fff;margin:0;font-weight:700;">Submitted Successfully!</h4>
            </div>
            <div class="modal-body" style="text-align:center;padding:24px;">
                <p style="color:#374151;font-size:0.95rem;margin-bottom:6px;">{{ session('success') }}</p>
                <p style="color:#9ca3af;font-size:0.82rem;margin:0;">Record has been saved in the system.</p>
            </div>
            <div class="modal-footer" style="justify-content:center;border:none;padding-bottom:24px;">
                <button type="button" class="btn-pwd btn" data-bs-dismiss="modal"
                    onclick="window.location='{{ route('dd.antiBeggars.dashboard') }}'">
                    <i class="fas fa-home me-2"></i>Go to Dashboard
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
    onclick="window.location='http://127.0.0.1:8000/dd/anti-beggars/registration-form'">
    Add Another
</button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('successModal')).show();
    });
</script>
@endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- DD Auto-Track Info --}}
            <div class="dd-info-badge mb-4">
                <i class="fas fa-user-shield"></i>
                Entered by: <strong>{{ Auth::user()->name }}</strong>
                &nbsp;|&nbsp;
                <i class="fas fa-map-marker-alt ms-2"></i>
                District: <strong>{{ Auth::user()->district ?? 'N/A' }}</strong>
            </div>

            <form method="POST"
                  action="{{ route('dd.antiBeggars.registrationForm.store') }}"
                  enctype="multipart/form-data"
                  class="needs-validation"
                  novalidate
                  id="rehabilitation-form">
                @csrf

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 1: CNIC CHECK                              --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">CNIC Verification</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Does the person have a CNIC?</label>
                        <div class="mt-1">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_cnic" id="cnic_yes" value="yes">
                                <label class="form-check-label" for="cnic_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_cnic" id="cnic_no" value="no">
                                <label class="form-check-label" for="cnic_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" id="cnic_section" style="display:none;">
                        <label for="cnic_check" class="form-label">Check CNIC Number</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="cnic_check_field" id="cnic_check"
                                   placeholder="Enter 13-digit CNIC" maxlength="13" pattern="[0-9]{13}"
                                   inputmode="numeric">
                            <button class="btn btn-pwd-outline" type="button" id="check_cnic_btn">Check CNIC</button>
                        </div>
                        <div id="cnic_result" class="mt-2 small"></div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 2: BIOMETRICS                              --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">Capture Biometrics</h5>
                <div class="camera-section mb-4">
                    {{-- Controls Row --}}
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-6">
                            <div class="mode-toggle">
                                <button type="button" class="mode-toggle-btn active" data-mode="camera">Live Camera</button>
                                <button type="button" class="mode-toggle-btn" data-mode="upload">Upload Images</button>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end mt-2 mt-md-0">
                            <button type="button" class="btn-pwd-outline btn-sm" data-bs-toggle="modal" data-bs-target="#sopsModal" data-toggle="modal" data-target="#sopsModal">
                                <i class="fas fa-info-circle" style="margin-right:6px;"></i>View SOPs
                            </button>
                        </div>
                    </div>

                    {{-- Camera/Upload Container --}}
                    <div class="row g-3 mb-3">
                        {{-- Left: Camera Feed --}}
                        <div class="col-md-5">
                            <label class="form-label" style="font-size:0.75rem;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Camera Feed</label>

                            {{-- Camera Mode UI --}}
                            <div id="camera-feed-wrapper">
                                <video id="video" autoplay playsinline style="display:none;"></video>
                                <div id="no-camera" class="p-3 border rounded bg-light text-muted text-center" style="min-height:200px;display:flex;align-items:center;justify-content:center;font-size:0.9rem;">
                                    <div>
                                        <i class="fas fa-camera fa-2x mb-2" style="color:#b0c4de;"></i>
                                        <p class="mb-0">Click "Start Camera" to begin</p>
                                    </div>
                                </div>
                                <div class="row g-2 mt-2 camera-mode">
                                    <div class="col-6">
                                        <button type="button" id="toggleCamera" class="capture-btn w-100 py-2">
                                           <i class="fas fa-video" style="margin-right:6px;"></i>Start Camera
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button type="button" id="captureCanvasBtn" class="capture-btn w-100 py-2" style="display:none;">
                                            <i class="fas fa-camera" style="margin-right:6px;"></i>Capture Photo
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Upload Mode placeholder --}}
                            <div id="upload-placeholder" class="upload-mode" style="display:none;">
                                <div class="p-3 border rounded bg-light text-muted text-center" style="min-height:200px;display:flex;align-items:center;justify-content:center;">
                                    <div>
                                        <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color:#b0c4de;"></i>
                                        <p class="mb-0 small">Use buttons on the right to upload each image</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Right: Biometric Buttons --}}
                        <div class="col-md-7">
                            <label class="form-label" style="font-size:0.75rem;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Biometric Types</label>
                            <div class="row g-2">
                                @foreach([
                                    ['left',  'Left'],
                                    ['front', 'Front'],
                                    ['right', 'Right'],
                                    ['face',  'Face'],
                                    ['iris',  'Iris'],
                                    ['bv',    'Biometric'],
                                ] as [$key, $label])
                                <div class="col-4 text-center">
                                    {{-- Camera capture button --}}
                                    <button type="button" id="capture_{{ $key }}"
                                            class="capture-btn camera-mode w-100 py-2" style="font-size:0.82rem;">
                                        {{ $label }}
                                    </button>
                                    {{-- Upload button --}}
                                    <input type="file" id="upload_{{ $key }}" accept="image/*" class="d-none">
                                    <button type="button" id="upload_btn_{{ $key }}"
                                            class="upload-btn upload-mode w-100 py-2" style="display:none;font-size:0.82rem;"
                                            onclick="document.getElementById('upload_{{ $key }}').click()">
                                        {{ $label }}
                                    </button>

                                    {{-- Preview --}}
                                    <div class="image-preview-container mt-2" style="display:inline-block;">
                                        <img id="{{ $key }}_preview" class="profile-pic" src="" style="display:none;">
                                        <button type="button" class="remove-image" onclick="removeImage('{{ $key }}')" style="display:none;">×</button>
                                    </div>

                                    {{-- Validation --}}
                                    <div id="{{ $key }}_validation" class="validation-status"></div>

                                    {{-- Hidden inputs --}}
                                    <input type="hidden" name="{{ $key }}_image" id="{{ $key }}_image">
                                    <input type="file" name="{{ $key }}_image_file" id="{{ $key }}_image_file" class="d-none" accept="image/*">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 3: PERSONAL INFORMATION                    --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">Personal Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="fname" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('fname') is-invalid @enderror"
                               name="fname" id="fname" value="{{ old('fname') }}"
                               pattern="[A-Za-z\s]+" required>
                        @error('fname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="lname" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('lname') is-invalid @enderror"
                               name="lname" id="lname" value="{{ old('lname') }}"
                               pattern="[A-Za-z\s]+" required>
                        @error('lname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="father_name" class="form-label">Father's Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('father_name') is-invalid @enderror"
                               name="father_name" id="father_name" value="{{ old('father_name') }}"
                               pattern="[A-Za-z\s]+" required>
                        @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="cnic" class="form-label">CNIC Number <small class="text-muted">(13 digits, no dashes)</small></label>
                        <input type="text" class="form-control @error('cnic') is-invalid @enderror"
                               id="cnic" name="cnic" placeholder="Enter 13-digit CNIC"
                               maxlength="13" pattern="[0-9]{13}" inputmode="numeric"
                               value="{{ old('cnic') }}">
                        @error('cnic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="age" class="form-label">Age</label>
                        <input type="number" min="0" max="120" class="form-control @error('age') is-invalid @enderror"
                               name="age" id="age" value="{{ old('age') }}">
                        @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror">
                            <option value="">Select Gender</option>
                            <option value="Male"        {{ old('gender')=='Male'        ? 'selected':'' }}>Male</option>
                            <option value="Female"      {{ old('gender')=='Female'      ? 'selected':'' }}>Female</option>
                            <option value="Transgender" {{ old('gender')=='Transgender' ? 'selected':'' }}>Transgender</option>
                        </select>
                        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- District: auto-filled from logged-in user, read-only --}}
                    <div class="col-md-6">
                        <label class="form-label">District</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->district ?? 'N/A' }}" readonly
                               style="background:#f0f4f8;color:#0e3e66;font-weight:600;">
                        <input type="hidden" name="district_id" value="{{ $userDistrictId }}">
                        <small class="text-success mt-1 d-block">
                            <i class="fas fa-check-circle"></i> District fetched from your login
                        </small>
                    </div>
                    <div class="col-md-6">
                        <label for="type_of_beggary" class="form-label">Type of Beggary</label>
                        <select name="type_of_beggary" id="type_of_beggary" class="form-select @error('type_of_beggary') is-invalid @enderror">
                            <option value="">Select Type</option>
                            <option value="Individual"     {{ old('type_of_beggary')=='Individual'     ? 'selected':'' }}>Individual</option>
                            <option value="Needy"          {{ old('type_of_beggary')=='Needy'          ? 'selected':'' }}>Needy</option>
                            <option value="Disabled"       {{ old('type_of_beggary')=='Disabled'       ? 'selected':'' }}>Disabled</option>
                            <option value="Organized Gang" {{ old('type_of_beggary')=='Organized Gang' ? 'selected':'' }}>Organized Gang</option>
                        </select>
                        @error('type_of_beggary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="area_capture" class="form-label">Capture Address (GPS)</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('area_capture') is-invalid @enderror"
                                   name="area_capture" id="area_capture"
                                   value="{{ old('area_capture') }}" placeholder="Fetching location...">
                            <button type="button" id="get_location" class="btn btn-pwd-outline" title="Get current GPS location">
                                <i class="fas fa-location-arrow"></i>
                            </button>
                            @error('area_capture')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <small id="location-status" class="text-muted d-block mt-1"></small>
                    </div>
                    <div class="col-md-6">
                        <label for="captured_by" class="form-label">Capturing Authority</label>
                        <select name="captured_by" id="captured_by" class="form-select @error('captured_by') is-invalid @enderror">
                            <option value="">Select Authority</option>
                            <option value="Police"         {{ old('captured_by')=='Police'         ? 'selected':'' }}>Police</option>
                            <option value="Social Welfare" {{ old('captured_by')=='Social Welfare' ? 'selected':'' }}>Social Welfare</option>
                            <option value="CPWB"           {{ old('captured_by')=='CPWB'           ? 'selected':'' }}>CPWB</option>
                            <option value="Traffic Police" {{ old('captured_by')=='Traffic Police' ? 'selected':'' }}>Traffic Police</option>
                            <option value="Intelligence"   {{ old('captured_by')=='Intelligence'   ? 'selected':'' }}>Intelligence</option>
                        </select>
                        @error('captured_by')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="residential_address" class="form-label">Residential Address <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('residential_address') is-invalid @enderror"
                                  name="residential_address" id="residential_address" rows="2" required>{{ old('residential_address') }}</textarea>
                        @error('residential_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="permanent_address" class="form-label">Permanent Address <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('permanent_address') is-invalid @enderror"
                                  name="permanent_address" id="permanent_address" rows="2" required>{{ old('permanent_address') }}</textarea>
                        @error('permanent_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="link_to_gang" class="form-label">Link to Gang?</label>
                        <select name="link_to_gang" id="link_to_gang" class="form-select @error('link_to_gang') is-invalid @enderror">
                            <option value="">Select</option>
                            <option value="Yes" {{ old('link_to_gang')=='Yes' ? 'selected':'' }}>Yes</option>
                            <option value="No"  {{ old('link_to_gang')=='No'  ? 'selected':'' }}>No</option>
                        </select>
                        @error('link_to_gang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" id="gang_details_div" style="display:none;">
                        <label for="gang_details" class="form-label">Gang Details</label>
                        <input type="text" name="gang_details" id="gang_details"
                               class="form-control @error('gang_details') is-invalid @enderror"
                               value="{{ old('gang_details') }}">
                        @error('gang_details')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 4: REHABILITATION TYPE (Extra Field)       --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">Rehabilitation Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="rehab_type" class="form-label">Rehabilitation Type <span class="text-danger">*</span></label>
                        <select name="rehab_type" id="rehab_type" class="form-select @error('rehab_type') is-invalid @enderror" required>
                            <option value="">Select Rehab Type</option>
                            <option value="Panagah" {{ old('rehab_type')=='Panagah' ? 'selected':'' }}>Panagah</option>
                            <option value="Private" {{ old('rehab_type')=='Private' ? 'selected':'' }}>Private</option>
                            <option value="Other"   {{ old('rehab_type')=='Other'   ? 'selected':'' }}>Other</option>
                        </select>
                        @error('rehab_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 5: HEALTH INFORMATION                      --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">Health Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="disease" class="form-label">Disease / Condition</label>
                        <select name="disease" id="disease" class="form-select @error('disease') is-invalid @enderror">
                            <option value="">Select Disease</option>
                            <option value="Blindness"           {{ old('disease')=='Blindness'           ? 'selected':'' }}>Blindness</option>
                            <option value="Deafness"            {{ old('disease')=='Deafness'            ? 'selected':'' }}>Deafness</option>
                            <option value="Physical Disability" {{ old('disease')=='Physical Disability' ? 'selected':'' }}>Physical Disability</option>
                            <option value="Mental Illness"      {{ old('disease')=='Mental Illness'      ? 'selected':'' }}>Mental Illness</option>
                            <option value="Leprosy"             {{ old('disease')=='Leprosy'             ? 'selected':'' }}>Leprosy</option>
                            <option value="Cancer"              {{ old('disease')=='Cancer'              ? 'selected':'' }}>Cancer</option>
                            <option value="Tuberculosis"        {{ old('disease')=='Tuberculosis'        ? 'selected':'' }}>Tuberculosis</option>
                            <option value="HIV/AIDS"            {{ old('disease')=='HIV/AIDS'            ? 'selected':'' }}>HIV/AIDS</option>
                            <option value="Other"               {{ old('disease')=='Other'               ? 'selected':'' }}>Other</option>
                        </select>
                        @error('disease')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" id="disease_desc_group" style="display:none;">
                        <label for="disease_description" class="form-label">Disease Description</label>
                        <textarea class="form-control @error('disease_description') is-invalid @enderror"
                                  name="disease_description" id="disease_description" rows="2">{{ old('disease_description') }}</textarea>
                        @error('disease_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 6: FAMILY INFORMATION                      --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">Family Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="marital_status" class="form-label">Marital Status</label>
                        <select name="marital_status" id="marital_status" class="form-select @error('marital_status') is-invalid @enderror">
                            <option value="">Select Status</option>
                            <option value="Single"   {{ old('marital_status')=='Single'   ? 'selected':'' }}>Single</option>
                            <option value="Married"  {{ old('marital_status')=='Married'  ? 'selected':'' }}>Married</option>
                            <option value="Divorced" {{ old('marital_status')=='Divorced' ? 'selected':'' }}>Divorced</option>
                            <option value="Widowed"  {{ old('marital_status')=='Widowed'  ? 'selected':'' }}>Widowed</option>
                        </select>
                        @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4" id="children_group" style="display:none;">
                        <label for="children" class="form-label">Number of Children</label>
                        <input type="number" min="0" class="form-control @error('children') is-invalid @enderror"
                               name="children" id="children" value="{{ old('children', 0) }}">
                        @error('children')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="siblings" class="form-label">Number of Siblings</label>
                        <input type="number" min="0" class="form-control @error('siblings') is-invalid @enderror"
                               name="siblings" id="siblings" value="{{ old('siblings') }}">
                        @error('siblings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Children Details --}}
                    <div class="col-12" id="children_details_group" style="display:none;">
                        <label class="form-label">Children Details</label>
                        <div id="children_fields" class="mb-3"></div>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 8px;">
    <button type="button" id="prev_child" class="btn-pwd-sm" style="display:none; padding: 6px 14px;">
        <i class="fas fa-chevron-left" style="margin-right: 6px;"></i>Previous
    </button>
    <button type="button" id="next_child" class="btn-pwd-sm" style="display:none; padding: 6px 14px;">
        Next <i class="fas fa-chevron-right" style="margin-left: 6px;"></i>
    </button>
    <button type="button" id="add_child" class="btn-pwd-sm" style="padding: 6px 14px;">
        <i class="fas fa-plus" style="margin-right: 6px;"></i>Add Child
    </button>
</div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 7: BELONGINGS                              --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">Belongings</h5>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <div id="belongings_fields">
                            <div class="belonging-entry mb-2 p-3" data-index="0">
                                <div class="row align-items-center">
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="belonging_item[]" placeholder="Enter item name">
                                    </div>
                                    <div class="col-2 text-end">
                                        <button type="button" class="btn btn-danger btn-sm remove_belonging">Remove</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="add_belonging" class="btn-pwd-sm mt-2">
                            <i class="fas fa-plus" style="margin-right:6px;"></i>Add Item
                        </button>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════ --}}
                {{-- SECTION 8: ADDITIONAL INFORMATION                  --}}
                {{-- ══════════════════════════════════════════════════ --}}
                <h5 class="section-title">Additional Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="check_in" class="form-label">Check In Date</label>
                        <input type="datetime-local" class="form-control @error('check_in') is-invalid @enderror"
                               name="check_in" id="check_in" readonly>
                        @error('check_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="previous_visit" class="form-label">Previous Visit</label>
                        <select name="previous_visit" id="previous_visit" class="form-select @error('previous_visit') is-invalid @enderror">
                            <option value="" disabled selected>Select Visit</option>
                            <option value="1" {{ old('previous_visit')=='1' ? 'selected':'' }}>1</option>
                            <option value="2" {{ old('previous_visit')=='2' ? 'selected':'' }}>2</option>
                            <option value="3" {{ old('previous_visit')=='3' ? 'selected':'' }}>3</option>
                        </select>
                        @error('previous_visit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Hidden DD tracking fields --}}
                <input type="hidden" name="dd_id"       value="{{ Auth::user()->id }}">
                <input type="hidden" name="dd_name"     value="{{ Auth::user()->name }}">
                <input type="hidden" name="dd_district" value="{{ Auth::user()->district ?? '' }}">

            </form>
        </div>{{-- .card-body --}}

        {{-- Submit Area --}}
        <div class="submit-area">
            <div class="row align-items-center">
                <div class="col-md-8 text-md-start text-center mb-3 mb-md-0">
                    <button type="button" class="btn-pwd btn" data-bs-toggle="modal" data-bs-target="#confirmationModal">
                        <i class="fas fa-paper-plane me-2"></i>Submit Registration
                    </button>
                </div>
                <div class="col-md-4 text-md-end text-center">
                    <a href="{{ route('dd.antiBeggars.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

    </div>{{-- .ab-card --}}
</div>
</div>
</div>
</div>

{{-- ══════════════════════════════════════════════════════ --}}
{{-- SOPs Modal                                             --}}
{{-- ══════════════════════════════════════════════════════ --}}
<div class="modal fade" id="sopsModal" tabindex="-1" aria-labelledby="sopsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sopsModalLabel">
<i class="fas fa-camera" style="margin-right:8px;"></i>Standard Operating Procedures &mdash; Image Capture
                </h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="background:none;border:none;color:#fff;font-size:1.5rem;line-height:1;opacity:0.9;padding:0 4px;">&times;</button>
            </div>
            <div class="modal-body">
                <div class="sops-content">
                    <!-- Step 1 -->
                    <div class="sop-step mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
      style="width:30px;height:30px;font-size:13px;font-weight:700;flex-shrink:0;margin-right:12px;">1</span>
<h6 class="mb-0 text-primary">Preparation</h6>
                        </div>
                        <ul class="ps-5 mb-0">
                            <li>Ensure the camera device is connected and functioning</li>
                            <li>Clean the camera lens</li>
                            <li>Confirm that the subject is ready and aware of the purpose of image capture</li>
                            <li>Obtain consent if required by policy or law</li>
                        </ul>
                    </div>
                    <!-- Step 2 -->
                    <div class="sop-step mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <span class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center"
      style="width:30px;height:30px;font-size:13px;font-weight:700;flex-shrink:0;margin-right:12px;">2</span>
<h6 class="mb-0 text-success">Positioning</h6>
                        </div>
                        <ul class="ps-5 mb-0">
                            <li>The subject should stand or sit facing the camera directly</li>
                            <li>Maintain a distance of approximately 2–3 feet</li>
                            <li>Ensure the entire face is visible, centered, and well-lit</li>
                            <li>Background must be plain and clutter-free</li>
                            <li>Remove any sunglasses, hats, or obstructions</li>
                        </ul>
                    </div>
                    <!-- Step 3 -->
                    <div class="sop-step mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <span class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center"
      style="width:30px;height:30px;font-size:13px;font-weight:700;flex-shrink:0;margin-right:12px;">3</span>
<h6 class="mb-0 text-warning">Image Capture</h6>
                        </div>
                        <ul class="ps-5 mb-0">
                            <li>Open the image capture module in the application</li>
                            <li>Align the face inside the capture frame (auto-guide shown on screen)</li>
                            <li>Click on "Capture" or allow auto-capture if available</li>
                            <li>Review the image preview:
                                <ul class="mt-1">
                                    <li>Clear face and eyes visible</li>
                                    <li>No blur or glare</li>
                                    <li>Proper alignment and background</li>
                                </ul>
                            </li>
                            <li>If not satisfactory, retake the image</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-pwd btn" data-bs-dismiss="modal" data-dismiss="modal">
                    <i class="fas fa-check" style="margin-right:6px;"></i>Understood
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════ --}}
{{-- Confirmation Modal                                     --}}
{{-- ══════════════════════════════════════════════════════ --}}
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">
                    <i class="fas fa-exclamation-circle me-2"></i>Confirm Submission
                </h5>
               <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="background:none;border:none;color:#fff;font-size:1.5rem;line-height:1;opacity:0.9;padding:0 4px;">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to submit this registration? Please review all information before proceeding.</p>
                <p class="text-muted small mb-0">Once submitted, you cannot make changes to this record.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn-pwd btn" id="confirmSubmit">
                    <i class="fas fa-paper-plane me-1"></i>Yes, Submit Form
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ══════════════════════════════════════════
       FACE API — load models (same as reference)
    ══════════════════════════════════════════ */
    let faceApiLoaded  = false;
    let faceApiLoading = false;

    async function loadFaceApiModels() {
        if (faceApiLoading) return;
        faceApiLoading = true;
        try {
            const CDN_URL = 'https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/weights/';
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(CDN_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(CDN_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(CDN_URL)
            ]);
            faceApiLoaded = true;
            console.log('✅ Face API models loaded');
        } catch (e) {
            console.warn('Face API CDN failed, trying local...', e);
            try {
                const paths = ['/models', './models', 'models', '/public/models'];
                for (const p of paths) {
                    try {
                        await Promise.all([
                            faceapi.nets.tinyFaceDetector.loadFromUri(p),
                            faceapi.nets.faceLandmark68Net.loadFromUri(p),
                            faceapi.nets.faceRecognitionNet.loadFromUri(p)
                        ]);
                        faceApiLoaded = true;
                        console.log('✅ Face API loaded from', p);
                        break;
                    } catch (_) {}
                }
            } catch (_) { faceApiLoaded = false; }
        } finally {
            faceApiLoading = false;
        }
    }

    // Delay load to avoid blocking DOM
    setTimeout(loadFaceApiModels, 1000);

    /* ══════════════════════════════════════════
       IMAGE VALIDATION (same logic as reference)
    ══════════════════════════════════════════ */
    async function isPlainBackground(image) {
        return new Promise(resolve => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const run = () => {
                canvas.width  = image.naturalWidth  || image.width  || 320;
                canvas.height = image.naturalHeight || image.height || 240;
                ctx.drawImage(image, 0, 0, canvas.width, canvas.height);
                const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
                const points = [0, Math.floor(data.length/4), Math.floor(data.length/2), data.length - 4];
                const colors = points.map(i => [data[i], data[i+1], data[i+2]]);
                let plain = true;
                for (let i = 1; i < colors.length; i++) {
                    const diff = Math.abs(colors[0][0]-colors[i][0])
                               + Math.abs(colors[0][1]-colors[i][1])
                               + Math.abs(colors[0][2]-colors[i][2]);
                    if (diff > 100) { plain = false; break; }
                }
                resolve(plain);
            };
            if (image.complete) run(); else image.onload = run;
        });
    }

    async function detectFace(image) {
        if (!faceApiLoaded) return null;
        try {
            return await faceapi.detectSingleFace(image, new faceapi.TinyFaceDetectorOptions());
        } catch (e) { return null; }
    }

    async function validateImage(imageElement, imageType) {
        const validationDiv = document.getElementById(imageType + '_validation');
        if (!validationDiv) return true;

        validationDiv.textContent  = 'Validating...';
        validationDiv.className    = 'validation-status validation-warning';
        validationDiv.style.display = 'block';

        try {
            if (!faceApiLoaded) {
                const isPlain = await isPlainBackground(imageElement);
                if (!isPlain) {
                    validationDiv.textContent = 'Background is not plain.';
                    validationDiv.className   = 'validation-status validation-error';
                    return false;
                }
                validationDiv.textContent = '✓ Image accepted (basic)';
                validationDiv.className   = 'validation-status validation-success';
                return true;
            }

            // Face & plain-bg validation for face/front
            if (imageType === 'face' || imageType === 'front') {
                const detection = await detectFace(imageElement);
                if (!detection) {
                    validationDiv.textContent = 'No face detected. Please use a clear front-face photo.';
                    validationDiv.className   = 'validation-status validation-error';
                    return false;
                }
                const isPlain = await isPlainBackground(imageElement);
                if (!isPlain) {
                    validationDiv.textContent = 'Background is not plain. Use a uniform background.';
                    validationDiv.className   = 'validation-status validation-error';
                    return false;
                }
            }

            validationDiv.textContent = '✓ Image validated successfully!';
            validationDiv.className   = 'validation-status validation-success';
            return true;
        } catch (e) {
            validationDiv.textContent = '✓ Image accepted (basic check).';
            validationDiv.className   = 'validation-status validation-success';
            return true;
        }
    }

    /* ══════════════════════════════════════════
       CSRF REFRESH (same as reference)
    ══════════════════════════════════════════ */
    function refreshCSRFToken() {
        fetch('/refresh-csrf', { method: 'GET', headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                if (data.token) {
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) meta.setAttribute('content', data.token);
                    const input = document.querySelector('input[name="_token"]');
                    if (input) input.value = data.token;
                }
            }).catch(() => {});
    }
    setInterval(refreshCSRFToken, 30 * 60 * 1000);
    window.addEventListener('focus', refreshCSRFToken);

    /* ══════════════════════════════════════════
       CHECK-IN datetime
    ══════════════════════════════════════════ */
    const checkInInput = document.getElementById('check_in');
    if (checkInInput) {
        const now    = new Date();
        const offset = 5 * 60; // PKT UTC+5
        const local  = new Date(now.getTime() + offset * 60 * 1000).toISOString().slice(0, 16);
        checkInInput.value = local;
    }

    /* ══════════════════════════════════════════
       CNIC TOGGLE
    ══════════════════════════════════════════ */
    const yesRadio    = document.getElementById('cnic_yes');
    const noRadio     = document.getElementById('cnic_no');
    const cnicSection = document.getElementById('cnic_section');

    function toggleCnicSection() {
        if (yesRadio && yesRadio.checked) {
            cnicSection.style.display = 'block';
        } else {
            cnicSection.style.display = 'none';
            const ci = document.getElementById('cnic_check');
            if (ci) ci.value = '';
        }
    }
    yesRadio && yesRadio.addEventListener('change', toggleCnicSection);
    noRadio  && noRadio.addEventListener('change', toggleCnicSection);
    toggleCnicSection();

    /* ══════════════════════════════════════════
       CNIC CHECK BUTTON (same as reference)
    ══════════════════════════════════════════ */
    const cnicInput = document.getElementById('cnic_check');
    const resultDiv = document.getElementById('cnic_result');

    // Allow only digits in CNIC check field
    cnicInput && cnicInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);
    });

    document.getElementById('check_cnic_btn')?.addEventListener('click', async function () {
        const cnic = cnicInput ? cnicInput.value.trim() : '';
        if (cnic.length !== 13 || !/^[0-9]{13}$/.test(cnic)) {
            resultDiv.innerHTML = "<span class='text-danger'>Please enter a valid 13-digit CNIC (numbers only).</span>";
            return;
        }
        resultDiv.innerHTML = "<span class='text-muted'>Checking...</span>";
        try {
            const response = await fetch(`/check-cnic/${cnic}`);
            const data     = await response.json();
            if (data.status === 'found') {
                resultDiv.innerHTML = "<span class='text-success'><i class='fas fa-check-circle me-1'></i>CNIC found in database.</span>";
                // Auto-fill personal fields if data returned
                if (data.data) {
                    const fields = ['fname','lname','father_name','residential_address','permanent_address','gender','age'];
                    fields.forEach(f => {
                        const el = document.getElementById(f);
                        if (el && data.data[f]) el.value = data.data[f];
                    });
                    // Also fill main CNIC field
                    const mainCnic = document.getElementById('cnic');
                    if (mainCnic && data.data.cnic) mainCnic.value = data.data.cnic;
                }
            } else {
                resultDiv.innerHTML = "<span class='text-danger'><i class='fas fa-times-circle me-1'></i>No record found. Please fill manually.</span>";
            }
        } catch (err) {
            resultDiv.innerHTML = "<span class='text-danger'>Error checking CNIC. Please try again.</span>";
        }
    });

    /* ══════════════════════════════════════════
       MAIN CNIC FIELD — digits only, 13 max
    ══════════════════════════════════════════ */
    const mainCnicInput = document.getElementById('cnic');
    mainCnicInput && mainCnicInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);
    });

    /* ══════════════════════════════════════════
       NAME INPUTS — letters + spaces only
    ══════════════════════════════════════════ */
    ['fname', 'lname', 'father_name'].forEach(id => {
        const el = document.getElementById(id);
        el && el.addEventListener('input', function () {
            this.value = this.value.replace(/[^A-Za-z\s]/g, '');
        });
    });

    /* ══════════════════════════════════════════
       GANG TOGGLE
    ══════════════════════════════════════════ */
    const gangSelect = document.getElementById('link_to_gang');
    const gangDiv    = document.getElementById('gang_details_div');
    function toggleGang() {
        if (gangSelect && gangDiv) {
            gangDiv.style.display = gangSelect.value === 'Yes' ? 'block' : 'none';
            if (gangSelect.value !== 'Yes') {
                const gd = document.getElementById('gang_details');
                if (gd) gd.value = '';
            }
        }
    }
    gangSelect && gangSelect.addEventListener('change', toggleGang);
    toggleGang();

    /* ══════════════════════════════════════════
       DISEASE TOGGLE
    ══════════════════════════════════════════ */
    const diseaseSelect   = document.getElementById('disease');
    const diseaseDescGrp  = document.getElementById('disease_desc_group');
    function toggleDisease() {
        if (diseaseSelect && diseaseDescGrp) {
            diseaseDescGrp.style.display = diseaseSelect.value === 'Other' ? 'block' : 'none';
        }
    }
    diseaseSelect && diseaseSelect.addEventListener('change', toggleDisease);
    toggleDisease();

    /* ══════════════════════════════════════════
       MODE TOGGLE (Camera / Upload)
    ══════════════════════════════════════════ */
    let currentMode = 'camera';

    document.querySelectorAll('.mode-toggle-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            currentMode = this.dataset.mode;
            document.querySelectorAll('.mode-toggle-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            if (currentMode === 'camera') {
                // Show camera elements
                document.querySelectorAll('.camera-mode').forEach(el => el.style.display = '');
                // Hide upload elements
                document.querySelectorAll('.upload-mode').forEach(el => el.style.display = 'none');
                document.querySelectorAll('.upload-btn').forEach(el => el.style.display = 'none');
                document.getElementById('upload-placeholder').style.display = 'none';
                startCamera();
            } else {
                // Hide camera elements
                document.querySelectorAll('.camera-mode').forEach(el => el.style.display = 'none');
                // Show upload elements
                document.querySelectorAll('.upload-mode').forEach(el => el.style.display = 'block');
                document.querySelectorAll('.upload-btn').forEach(el => el.style.display = 'block');
                document.getElementById('upload-placeholder').style.display = 'block';
                stopCamera();
            }
        });
    });

    /* ══════════════════════════════════════════
       CAMERA
    ══════════════════════════════════════════ */
    let stream          = null;
    const video         = document.getElementById('video');
    const noCameraDiv   = document.getElementById('no-camera');
    const toggleCamBtn  = document.getElementById('toggleCamera');
    const captureCanBtn = document.getElementById('captureCanvasBtn');
    let pendingCapture  = null; // which type is waiting for a capture

    toggleCamBtn && toggleCamBtn.addEventListener('click', function () {
        if (stream) stopCamera();
        else startCamera();
    });

    function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            if (noCameraDiv) noCameraDiv.innerHTML = '<div class="text-center"><i class="fas fa-exclamation-triangle fa-2x mb-2" style="color:#dc3545;"></i><p class="mb-0 small">Camera API not supported. Use Upload mode.</p></div>';
            return;
        }
        navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
            audio: false
        }).then(s => {
            stream = s;
            video.srcObject = stream;
            video.style.display = 'block';
            if (noCameraDiv) noCameraDiv.style.display = 'none';
            if (toggleCamBtn) { toggleCamBtn.innerHTML = '<i class="fas fa-stop" style="margin-right:6px;"></i>Stop Camera'; }
            if (captureCanBtn) captureCanBtn.style.display = 'block';
            console.log('✅ Camera started');
        }).catch(err => {
            console.error('Camera error:', err);
            if (noCameraDiv) noCameraDiv.innerHTML = `<div class="text-center"><i class="fas fa-exclamation-triangle fa-2x mb-2" style="color:#dc3545;"></i><p class="mb-0 small"><strong>Camera Unavailable</strong><br>${err.message}<br>Please check permissions or switch to Upload mode.</p></div>`;
        });
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(t => t.stop());
            stream = null;
        }
        if (video) { video.srcObject = null; video.style.display = 'none'; }
        if (noCameraDiv) {
            noCameraDiv.style.display = 'flex';
            noCameraDiv.innerHTML = '<div><i class="fas fa-camera fa-2x mb-2" style="color:#b0c4de;"></i><p class="mb-0">Click "Start Camera" to begin</p></div>';
        }
        if (toggleCamBtn) toggleCamBtn.innerHTML = '<i class="fas fa-video" style="margin-right:6px;"></i>Start Camera';
        if (captureCanBtn) captureCanBtn.style.display = 'none';
        pendingCapture = null;
        console.log('✅ Camera stopped');
    }

    // Capture buttons — set pending type and capture immediately
    ['left','front','right','face','iris','bv'].forEach(type => {
        const btn = document.getElementById('capture_' + type);
        btn && btn.addEventListener('click', function () {
            if (!stream) {
                alert('Camera is not started. Please click "Start Camera" first.');
                return;
            }
            if (!video || video.videoWidth === 0) {
                alert('Camera is not ready yet. Please wait a moment.');
                return;
            }
            captureFromVideo(type);
        });
    });

    // "Capture Photo" canvas button — capture for pending type
    captureCanBtn && captureCanBtn.addEventListener('click', function () {
        if (!stream || !video || video.videoWidth === 0) {
            alert('Camera is not ready. Please start the camera first.');
            return;
        }
        if (!pendingCapture) {
            alert('Please click a specific biometric button (Left, Front, Face, etc.) first.');
            return;
        }
        captureFromVideo(pendingCapture);
    });

    function captureFromVideo(type) {
        try {
            const canvas = document.createElement('canvas');
            canvas.width  = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            const imageData = canvas.toDataURL('image/jpeg', 0.85);
            if (imageData.length < 100) throw new Error('Empty image captured');
            handleImageData(type, imageData);
        } catch (err) {
            console.error('Capture error:', err);
            alert('Failed to capture image. Please try again.');
        }
    }

    /* ══════════════════════════════════════════
       FILE UPLOAD
    ══════════════════════════════════════════ */
    ['left','front','right','face','iris','bv'].forEach(type => {
        const fileInput = document.getElementById('upload_' + type);
        fileInput && fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            if (!file.type.match('image.*')) { alert('Please select a valid image file.'); return; }
            if (file.size > 5 * 1024 * 1024) { alert('File size too large. Please use an image under 5MB.'); return; }

            const reader = new FileReader();
            reader.onload = function (e) {
                // Also sync actual file to the _image_file input
                const fileInputTarget = document.getElementById(type + '_image_file');
                if (fileInputTarget) {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    fileInputTarget.files = dt.files;
                }
                handleImageData(type, e.target.result);
            };
            reader.onerror = function () { alert('Error reading file. Please try again.'); };
            reader.readAsDataURL(file);
        });
    });

    /* ══════════════════════════════════════════
       HANDLE IMAGE (store + validate)
    ══════════════════════════════════════════ */
    async function handleImageData(type, imageData) {
        // Store base64
        const hiddenInput = document.getElementById(type + '_image');
        if (hiddenInput) hiddenInput.value = imageData;

        // Store as file for camera captures
        const fileInput = document.getElementById(type + '_image_file');
        if (fileInput && !fileInput.files.length) {
            try {
                const arr  = imageData.split(',');
                const mime = arr[0].match(/:(.*?);/)[1];
                const bstr = atob(arr[1]);
                const u8   = new Uint8Array(bstr.length);
                for (let i = 0; i < bstr.length; i++) u8[i] = bstr.charCodeAt(i);
                const blob = new Blob([u8], { type: mime });
                const dt   = new DataTransfer();
                dt.items.add(new File([blob], type + '_capture.jpg', { type: mime }));
                fileInput.files = dt.files;
            } catch (_) {}
        }

        // Preview
        const preview = document.getElementById(type + '_preview');
        if (preview) { preview.src = imageData; preview.style.display = 'block'; }

        // Remove button
        const removeBtn = document.querySelector(`[onclick="removeImage('${type}')"]`);
        if (removeBtn) removeBtn.style.display = 'block';

        // Validate
        if (type === 'face' || type === 'front') {
            const tempImg = new Image();
            tempImg.src   = imageData;
            tempImg.onload = async () => {
                const isValid = await validateImage(tempImg, type);
                if (!isValid) {
                    alert('Image validation failed. Please capture/upload a clearer image.');
                    removeImage(type);
                }
            };
        } else {
            // Show simple success for other types
            const vDiv = document.getElementById(type + '_validation');
            if (vDiv) {
                vDiv.textContent = '✓ Image captured successfully!';
                vDiv.className   = 'validation-status validation-success';
                vDiv.style.display = 'block';
            }
        }
    }

    /* ══════════════════════════════════════════
       REMOVE IMAGE
    ══════════════════════════════════════════ */
    window.removeImage = function (type) {
        const preview = document.getElementById(type + '_preview');
        if (preview) { preview.src = ''; preview.style.display = 'none'; }

        const hiddenInput = document.getElementById(type + '_image');
        if (hiddenInput) hiddenInput.value = '';

        const fileInput = document.getElementById(type + '_image_file');
        if (fileInput) fileInput.value = '';

        const removeBtn = document.querySelector(`[onclick="removeImage('${type}')"]`);
        if (removeBtn) removeBtn.style.display = 'none';

        const vDiv = document.getElementById(type + '_validation');
        if (vDiv) { vDiv.textContent = ''; vDiv.style.display = 'none'; }

        const uploadInput = document.getElementById('upload_' + type);
        if (uploadInput) uploadInput.value = '';
    };

    /* ══════════════════════════════════════════
       GEOLOCATION (with reverse geocoding)
    ══════════════════════════════════════════ */
    const getLocationBtn = document.getElementById('get_location');
    const areaInput      = document.getElementById('area_capture');
    const statusDiv      = document.getElementById('location-status');

    async function fetchAddress(lat, lng) {
        const cacheKey = `addr_${lat}_${lng}`;
        const cached   = localStorage.getItem(cacheKey);
        if (cached) {
            areaInput.value = cached;
            if (statusDiv) statusDiv.textContent = '✓ Location obtained (cached)';
            areaInput.classList.add('is-valid');
            return;
        }
        try {
            const res  = await fetch(
                `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`,
                { headers: { 'User-Agent': 'BeggarRehabilitationApp/1.0' } }
            );
            const data = await res.json();
            if (data && data.display_name) {
                const addr = data.display_name.length > 255
                    ? data.display_name.substring(0, 252) + '...'
                    : data.display_name;
                areaInput.value = addr;
                localStorage.setItem(cacheKey, addr);
                areaInput.classList.remove('is-invalid');
                areaInput.classList.add('is-valid');
                if (statusDiv) statusDiv.textContent = '✓ Location obtained';
            } else {
                throw new Error('No address found');
            }
        } catch (e) {
            // Fallback: show coordinates
            areaInput.value = `${lat}, ${lng}`;
            if (statusDiv) statusDiv.textContent = '✓ Coordinates captured (address unavailable)';
            areaInput.classList.add('is-valid');
        }
    }

    function getLocation() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser.');
            if (areaInput) { areaInput.removeAttribute('readonly'); areaInput.placeholder = 'Enter address manually'; }
            return;
        }
        if (getLocationBtn) {
            getLocationBtn.disabled = true;
            getLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
        if (statusDiv) statusDiv.textContent = 'Fetching location...';

        navigator.geolocation.getCurrentPosition(
            async (pos) => {
    await fetchAddress(pos.coords.latitude, pos.coords.longitude);
    const locBtn = document.getElementById('get_location');
    if (locBtn) { locBtn.disabled = false; locBtn.innerHTML = '<i class="fas fa-location-arrow"></i>'; }
},
            (err) => {
                console.error('Geolocation error:', err);
                const msgs = {
                    1: 'Location access denied. Allow in browser settings.',
                    2: 'Location unavailable. Try again.',
                    3: 'Location request timed out. Try again.'
                };
                if (statusDiv) statusDiv.textContent = '✗ ' + (msgs[err.code] || 'Unable to retrieve location');
                if (areaInput) areaInput.removeAttribute('readonly');
                const locBtn2 = document.getElementById('get_location');
if (locBtn2) { locBtn2.disabled = false; locBtn2.innerHTML = '<i class="fas fa-location-arrow"></i>'; }
            },
            { timeout: 10000, maximumAge: 60000, enableHighAccuracy: true }
        );
    }

    getLocationBtn && getLocationBtn.addEventListener('click', getLocation);
    areaInput && areaInput.addEventListener('click', function () {
        this.removeAttribute('readonly');
        this.placeholder = 'Enter address manually';
        this.classList.remove('is-invalid', 'is-valid');
    });

    // Auto-get location on page load
    getLocation();

    /* ══════════════════════════════════════════
       MARITAL STATUS → CHILDREN
       Fixed: Married, Divorced, Widowed all show children
    ══════════════════════════════════════════ */
    const maritalSelect         = document.getElementById('marital_status');
    const childrenGroup         = document.getElementById('children_group');
    const childrenDetailsGroup  = document.getElementById('children_details_group');
    const childrenFields        = document.getElementById('children_fields');
    const addChildBtn           = document.getElementById('add_child');
    const prevChildBtn          = document.getElementById('prev_child');
    const nextChildBtn          = document.getElementById('next_child');
    const childrenCountInput    = document.getElementById('children');

    let childCount        = 0;
    let currentChildIndex = 0;
    let childrenData      = [];

    const MARITAL_WITH_CHILDREN = ['Married', 'Divorced', 'Widowed'];

    function toggleChildrenSection() {
        if (!maritalSelect) return;
        const show = MARITAL_WITH_CHILDREN.includes(maritalSelect.value);
        childrenGroup.style.display = show ? 'block' : 'none';
        if (!show) {
            childrenDetailsGroup.style.display = 'none';
            childrenFields.innerHTML = '';
            childCount = 0;
            currentChildIndex = 0;
            childrenData = [];
            if (childrenCountInput) childrenCountInput.value = 0;
            if (prevChildBtn) prevChildBtn.style.display = 'none';
            if (nextChildBtn) nextChildBtn.style.display = 'none';
        }
    }

    maritalSelect && maritalSelect.addEventListener('change', toggleChildrenSection);
    toggleChildrenSection();

    // Number of children input → generate forms
    childrenCountInput && childrenCountInput.addEventListener('change', function () {
        const num = parseInt(this.value) || 0;
        childrenDetailsGroup.style.display = num > 0 ? 'block' : 'none';

        if (num > childCount) {
            saveCurrentChildData();
            for (let i = childCount; i < num; i++) addChild(false);
        } else if (num < childCount) {
            saveCurrentChildData();
            childrenData   = childrenData.slice(0, num);
            childCount     = num;
            currentChildIndex = Math.min(currentChildIndex, Math.max(0, num - 1));
            renderAllChildren();
            if (num > 0) showChildForm(currentChildIndex);
        }
        updateChildNavigation();
    });

    addChildBtn && addChildBtn.addEventListener('click', function () {
        saveCurrentChildData();
        addChild(true);
        updateChildNavigation();
        if (childrenCountInput) childrenCountInput.value = childCount;
    });

    prevChildBtn && prevChildBtn.addEventListener('click', function () {
        if (currentChildIndex > 0) {
            saveCurrentChildData();
            currentChildIndex--;
            showChildForm(currentChildIndex);
            updateChildNavigation();
        }
    });

    nextChildBtn && nextChildBtn.addEventListener('click', function () {
        if (currentChildIndex < childCount - 1) {
            saveCurrentChildData();
            currentChildIndex++;
            showChildForm(currentChildIndex);
            updateChildNavigation();
        }
    });

    function addChild(showDetails = true) {
        childrenData.push({ name: '', age: '', gender: '' });
        childCount = childrenData.length;
        currentChildIndex = childCount - 1;
        if (showDetails) childrenDetailsGroup.style.display = 'block';
        renderAllChildren();
        showChildForm(currentChildIndex);
    }

    window.removeChild = function (index) {
        if (childCount <= 0) return;
        childrenData.splice(index, 1);
        childCount--;
        currentChildIndex = Math.min(currentChildIndex, Math.max(0, childCount - 1));
        renderAllChildren();
        if (childCount > 0) showChildForm(currentChildIndex);
        else childrenDetailsGroup.style.display = 'none';
        if (childrenCountInput) childrenCountInput.value = childCount;
        updateChildNavigation();
    };

    function saveCurrentChildData() {
        if (childCount <= 0) return;
        const form = document.getElementById('child_' + currentChildIndex);
        if (form) {
            childrenData[currentChildIndex] = {
                name:   form.querySelector('input[name="child_name[]"]')?.value   || '',
                age:    form.querySelector('input[name="child_age[]"]')?.value    || '',
                gender: form.querySelector('select[name="child_gender[]"]')?.value || ''
            };
        }
    }

    function renderAllChildren() {
        childrenFields.innerHTML = '';
        childrenData.forEach((child, i) => {
            const div = document.createElement('div');
            div.className = 'child-entry mb-2 p-3' + (i === currentChildIndex ? '' : ' d-none');
            div.id        = 'child_' + i;
            div.innerHTML = `
                <h6 class="mb-3" style="color:var(--pwd-primary);font-size:0.85rem;font-weight:700;">Child ${i + 1}</h6>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="child_name[]" value="${child.name || ''}" placeholder="Child's name">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Age</label>
                        <input type="number" min="0" max="50" class="form-control" name="child_age[]" value="${child.age || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="child_gender[]">
                            <option value="">Select</option>
                            <option value="Male"        ${child.gender === 'Male'        ? 'selected' : ''}>Male</option>
                            <option value="Female"      ${child.gender === 'Female'      ? 'selected' : ''}>Female</option>
                            <option value="Transgender" ${child.gender === 'Transgender' ? 'selected' : ''}>Transgender</option>
                        </select>
                    </div>
                    <div class="col-12 text-end mt-2">
                        <button type="button" class="btn btn-danger btn-sm" style="padding: 5px 12px;" onclick="removeChild(${i})">
    <i class="fas fa-times" style="margin-right: 5px;"></i>Remove Child
                        </button>
                    </div>
                </div>
            `;
            childrenFields.appendChild(div);
        });
    }

    function showChildForm(index) {
        document.querySelectorAll('.child-entry').forEach((el, i) => {
            el.classList.toggle('d-none', i !== index);
        });
        currentChildIndex = index;
        updateChildNavigation();
    }

    function updateChildNavigation() {
        if (prevChildBtn) prevChildBtn.style.display = (childCount > 1 && currentChildIndex > 0) ? 'inline-block' : 'none';
        if (nextChildBtn) nextChildBtn.style.display = (childCount > 1 && currentChildIndex < childCount - 1) ? 'inline-block' : 'none';
        if (childrenCountInput) childrenCountInput.value = childCount;
    }

    /* ══════════════════════════════════════════
       BELONGINGS
    ══════════════════════════════════════════ */
    let belongingCount = 1;
    const addBelongingBtn  = document.getElementById('add_belonging');
    const belongingsFields = document.getElementById('belongings_fields');

    addBelongingBtn && addBelongingBtn.addEventListener('click', function () {
        const div = document.createElement('div');
        div.className = 'belonging-entry mb-2 p-3';
        div.dataset.index = belongingCount;
        div.innerHTML = `
            <div class="row align-items-center">
                <div class="col-10">
                    <input type="text" class="form-control" name="belonging_item[]" placeholder="Enter item name">
                </div>
                <div class="col-2 text-end">
                    <button type="button" class="btn btn-danger btn-sm remove_belonging">Remove</button>
                </div>
            </div>
        `;
        belongingsFields && belongingsFields.appendChild(div);
        belongingCount++;
        attachRemoveListeners();
    });

    function attachRemoveListeners() {
        document.querySelectorAll('.remove_belonging').forEach(btn => {
            btn.removeEventListener('click', removeBelongingHandler);
            btn.addEventListener('click', removeBelongingHandler);
        });
    }

    function removeBelongingHandler() {
        const entries = document.querySelectorAll('.belonging-entry');
        if (entries.length > 1) {
            this.closest('.belonging-entry').remove();
            belongingCount--;
        } else {
            alert('At least one belonging entry is required.');
        }
    }

    attachRemoveListeners();

    /* ══════════════════════════════════════════
       FORM SUBMIT + VALIDATION (same as reference)
    ══════════════════════════════════════════ */
    const form              = document.getElementById('rehabilitation-form');
    const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));

    document.querySelector('[data-bs-target="#confirmationModal"]')?.addEventListener('click', function () {
        // Save child data before validation
        saveCurrentChildData();
        renderAllChildren();

        // Validation
        const fname   = document.getElementById('fname')?.value?.trim()   || '';
        const lname   = document.getElementById('lname')?.value?.trim()   || '';
        const fName   = document.getElementById('father_name')?.value?.trim() || '';
        const resAddr = document.getElementById('residential_address')?.value?.trim() || '';
        const permAddr= document.getElementById('permanent_address')?.value?.trim()   || '';
        const cnicVal = document.getElementById('cnic')?.value?.trim()    || '';
        const ageVal  = document.getElementById('age')?.value;
        const childNames   = document.getElementsByName('child_name[]');
        const childAges    = document.getElementsByName('child_age[]');
        const childGenders = document.getElementsByName('child_gender[]');
        const rehab_type   = document.getElementById('rehab_type')?.value || '';

        let isValid = true;
        let errorMsg = '';

        if (!fname)                                    { errorMsg = 'First Name is required.'; isValid = false; }
        else if (!lname)                               { errorMsg = 'Last Name is required.'; isValid = false; }
        else if (!fName)                               { errorMsg = "Father's Name is required."; isValid = false; }
        else if (!resAddr)                             { errorMsg = 'Residential Address is required.'; isValid = false; }
        else if (!permAddr)                            { errorMsg = 'Permanent Address is required.'; isValid = false; }
        else if (!rehab_type)                          { errorMsg = 'Please select a Rehabilitation Type.'; isValid = false; }
        else if (!/^[A-Za-z\s]+$/.test(fname))        { errorMsg = 'First Name must contain only letters and spaces.'; isValid = false; }
        else if (!/^[A-Za-z\s]+$/.test(lname))        { errorMsg = 'Last Name must contain only letters and spaces.'; isValid = false; }
        else if (!/^[A-Za-z\s]+$/.test(fName))        { errorMsg = "Father's Name must contain only letters and spaces."; isValid = false; }
        // else if (cnicVal && !/^[0-9]{13}$/.test(cnicVal)) { errorMsg = 'CNIC must be exactly 13 digits (no dashes).'; isValid = false; }
        else if (ageVal && Number(ageVal) < 0)         { errorMsg = 'Age must be a valid non-negative number.'; isValid = false; }
        else {
            // Validate children
            for (let i = 0; i < childNames.length; i++) {
                const n = childNames[i]?.value?.trim();
                const a = childAges[i]?.value;
                const g = childGenders[i]?.value;
                if (n || a || g) {
                    if (!n || !a || !g) {
                        errorMsg = `Please fill all details (Name, Age, Gender) for Child ${i + 1} or leave all fields empty.`;
                        isValid  = false;
                        break;
                    }
                    if (Number(a) < 0 || Number(a) > 50) {
                        errorMsg = `Child ${i + 1} age must be between 0 and 50.`;
                        isValid  = false;
                        break;
                    }
                }
            }
        }

        if (!isValid) { alert(errorMsg); return; }

        confirmationModal.show();
    });

    document.getElementById('confirmSubmit')?.addEventListener('click', function () {
        saveCurrentChildData();
        renderAllChildren();
        if (form) form.submit();
    });

    /* ══════════════════════════════════════════
       PAGE UNLOAD: STOP CAMERA
    ══════════════════════════════════════════ */
    window.addEventListener('beforeunload', stopCamera);

    // Start camera on page load (camera mode is default)
    startCamera();

}); // end DOMContentLoaded
</script>

@endsection