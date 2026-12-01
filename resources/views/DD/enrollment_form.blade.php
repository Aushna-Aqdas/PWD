@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e0e7ff 0%, #c3dafe 100%);
        min-height: 100vh;
    }
    @media print {
        /* Hide unnecessary elements */
        .no-print, 
        .btn, 
        .modal,
        .invalid-feedback,
        small.text-muted, 
        .section-heading .urdu-label {
            display: none !important;
        }
        @page {
            margin: 0.5cm 1cm; 
        }
        body {
            margin: 0 !important; 
            padding-top: 20px !important;
            padding: 0 !important;
            background: white !important;
            font-size: 12px;
            color: black !important;
        }
       .card-header {
        display: block !important;
        background-color: #2cb5a0 !important; /* Green color */
        color: white !important;
        text-align: center !important;
        padding: 15px !important;
        margin-bottom: 20px;
        border-bottom: 2px solid #000 !important;
        -webkit-print-color-adjust: exact; 
        print-color-adjust: exact;
    }

    .card-header .urdu-label {
        color: white !important;
        font-size: 14px !important;
    } 
        .container, .card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }

        .card-body {
            padding: 0 !important;
        }

        .form-control, .form-select {
            border: none !important;
            border-bottom: 1px solid #000 !important;
            border-radius: 0 !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            font-weight: bold;
            color: black !important;
            font-size: 12px;
            appearance: none;
            -webkit-appearance: none;
        }

        .form-control::placeholder {
            color: transparent !important;
        }
        
        select:invalid, 
        select option[value=""] {
            color: transparent !important;
        }

        .form-section {
            page-break-inside: avoid;
            margin-bottom: 15px !important;
            padding-bottom: 10px !important;
            border-bottom: 1px solid #ccc !important;
        }

        .status-options {
            display: block !important;
        }
        .status-option {
            border: 1px solid #ccc !important;
            padding: 5px !important;
            margin-bottom: 5px !important;
            display: block !important;
        }
        .status-option input {
            display: inline-block !important;
            margin-right: 5px;
        }
        
        .form-label {
            font-size: 11px !important;
            color: #555 !important;
            margin-bottom: 2px !important;
        }
    }
    .urdu-label {
        font-family: 'Noto Nastaliq Urdu', serif;
        direction: rtl;
        font-size: 0.85rem;
        color: #495057;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2cb5a0;
        box-shadow: 0 0 0 0.25rem rgba(44, 181, 160, 0.25);
    }

    .btn-success {
        background-color: #2cb5a0;
        border: none;
    }

    .btn-success:hover {
        background-color: #239b88;
    }

    /* Section Heading */
    .form-section {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px dashed #dee2e6;
    }

    .form-section:last-of-type {
        border-bottom: none;
    }

    .section-heading {
        color: #2cb5a0;
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .section-heading .heading-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-number {
        background: #2cb5a0;
        color: #fff;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
    }

    /* Status Options */
    .status-options {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .status-option {
        flex: 1;
        min-width: 200px;
        padding: 15px;
        border: 2px solid #dee2e6;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 5px;
        transition: all 0.2s;
    }

    .status-option:hover {
        border-color: #2cb5a0;
    }

    .status-option input[type="radio"] {
        display: none;
    }

    .status-green:has(input:checked) {
        border-color: #28a745;
        background: #d4edda;
    }

    .status-yellow:has(input:checked) {
        border-color: #ffc107;
        background: #fff3cd;
    }

    .status-red:has(input:checked) {
        border-color: #dc3545;
        background: #f8d7da;
    }

    .status-badge {
        font-weight: 600;
        font-size: 15px;
    }

    .status-desc {
        font-size: 12px;
        color: #6c757d;
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-11 col-lg-10">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white text-center py-4">
                    <h4 class="fw-bold mb-1"><i class="fas fa-building"></i> Private Department Enrollment Form</h4>
                    <small class="urdu-label text-white">پرائیویٹ ڈیپارٹمنٹ انرولمنٹ فارم</small>
                </div>

                <div class="card-body p-4">

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                   @php
    $isJobQuotaEdit = request()->routeIs('JobQuota.establishment.edit');
    
    if ($isJobQuotaEdit) {
        $actionUrl = route('JobQuota.establishment.update', $establishment->id);
    } elseif (isset($establishment)) {
        $actionUrl = route('DD.establishment.update', $establishment->id);
    } else {
        $actionUrl = route('DD.enrollment.store');
    }
@endphp
<div class="d-flex justify-content-end mb-3 no-print">
    <button type="button" onclick="window.print()" class="btn btn-outline-primary fw-semibold" style="border-radius: 8px;">
        <i class="fas fa-print"></i> Print Form
    </button>
</div>
                    <form method="POST"
                        action="{{ $actionUrl }}"
                        id="enrollmentForm"
                        enctype="multipart/form-data"
                        novalidate>
                        @csrf
                        @if(isset($establishment))
                        @method('PUT')
                        @endif
                        {{-- SECTION 1: BASIC INFORMATION --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">1</span> Basic Information
                                </span>
                                <small class="urdu-label">بنیادی معلومات</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Establishment Type</label>
                                    <input type="text" class="form-control bg-light" value="Private" readonly>
                                    <input type="hidden" name="establishment_type" value="private">
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 2: LOCATION DETAILS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">2</span> Location Details
                                </span>
                                <small class="urdu-label">مقام کی تفصیلات</small>
                            </h5>
                            <div class="row">
                                {{-- Division Dropdown --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Division <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(ڈویژن)</small>
                                    </label>
                                    <select class="form-select" name="division" id="division" required>
                                        <option value="">Select Division</option>
                                        @foreach($divisions as $division)
                                        <option value="{{ $division->id }}"
                                            {{ old('division', $establishment->division_id ?? '') == $division->id ? 'selected' : '' }}>
                                            {{ $division->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                {{-- District Dropdown --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>District <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(ضلع)</small>
                                    </label>
                                    <select class="form-select" name="district" id="district" required>
                                        @if(isset($establishment) && $establishment->district_id)
                                        <option value="{{ $establishment->district_id }}" selected>
                                            {{ $establishment->district->name ?? 'Saved District' }}
                                        </option>
                                        @else
                                        <option value="">Select District</option>
                                        @endif
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                {{-- Tehsil Dropdown --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Tehsil <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(تحصیل)</small>
                                    </label>
                                    <select class="form-select" name="tehsil" id="tehsil" required>
                                        @if(isset($establishment) && $establishment->tehsil_id)
                                        <option value="{{ $establishment->tehsil_id }}" selected>
                                            {{ $establishment->tehsil->name ?? 'Saved Tehsil' }}
                                        </option>
                                        @else
                                        <option value="">Select Tehsil</option>
                                        @endif
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 3: ESTABLISHMENT DETAILS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">3</span> Establishment Details
                                </span>
                                <small class="urdu-label">ادارے کی تفصیلات</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Name of Establishment <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(ادارے کا نام)</small>
                                    </label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ old('name', $establishment->name ?? '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Google Map Link</span>
                                        <small class="urdu-label">(گوگل میپ لنک)</small>
                                    </label>
                                    <input type="url" class="form-control" name="google_map" id="google_map"
                                        value="{{ old('google_map', $establishment->google_map ?? '') }}"
                                        maxlength="500" placeholder="https://maps.google.com/..."
                                        title="Please enter a valid Google Maps link (max 500 characters)">
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">Max 500 characters only</small>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Establishment Address</span>
                                        <small class="urdu-label">(ادارے کا پتہ)</small>
                                    </label>
                                    <textarea class="form-control" name="address" rows="2">{{ old('address', $establishment->address ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 4: OWNER / HR DETAILS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">4</span> Owner / HR Details
                                </span>
                                <small class="urdu-label">اونر / ایچ آر کی تفصیلات</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Owner Name <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(اونر کا نام)</small>
                                    </label>
                                    <input type="text" class="form-control" name="owner_name"
                                        value="{{ old('owner_name', $establishment->owner_name ?? '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Manager / HR Name <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(منیجر / ایچ آر کا نام)</small>
                                    </label>
                                    <input type="text" class="form-control" name="manager_hr_name"
                                        value="{{ old('manager_hr_name', $establishment->manager_hr_name ?? '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                {{-- HR CNIC --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>HR CNIC <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(ایچ آر کا شناختی کارڈ نمبر)</small>
                                    </label>
                                    <input type="text" class="form-control" name="hr_cnic" id="hr_cnic"
                                        value="{{ old('hr_cnic', $establishment->hr_cnic ?? '') }}"
                                        maxlength="13" minlength="13" pattern="\d{13}"
                                        placeholder="1234512345671" title="HR CNIC must be exactly 13 digits" required>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">13 digits only (no dashes)</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Contact Number of Concerned Official <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(رابطہ نمبر)</small>
                                    </label>
                                    <input type="text" class="form-control" name="contact_number"
                                        value="{{ old('contact_number', $establishment->contact_number ?? '') }}"
                                        maxlength="11" minlength="11" pattern="\d{11}"
                                        placeholder="03001234567" title="Contact number must be 11 digits" required>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">11 digits only</small>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 5: INSPECTION DETAILS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">5</span> Inspection / Visit Details
                                </span>
                                <small class="urdu-label">معائنہ کی تفصیلات</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Number of Establishment Visits <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(دوروں کی تعداد)</small>
                                    </label>
                                    <input type="number" class="form-control" name="number_of_visits"
                                        value="{{ old('number_of_visits', $establishment->number_of_visits ?? '') }}"
                                        min="0" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Inspection / Visit Time & Date <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(معائنہ کی تاریخ)</small>
                                    </label>
                                    <input type="datetime-local" class="form-control" name="inspection_date"
                                        value="{{ old('inspection_date', isset($establishment) && $establishment->inspection_date ? $establishment->inspection_date->format('Y-m-d\TH:i') : '') }}"
                                        required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>AD / Supervisor Name & Number <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(اے ڈی / سپروائزر)</small>
                                    </label>
                                    <input type="text" class="form-control" name="ad_supervisor"
                                        value="{{ old('ad_supervisor', $establishment->ad_supervisor ?? '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Geographical Picture / Location</span>
                                        <small class="urdu-label">(جغرافیائی تصویر / مقام)</small>
                                    </label>

                                    <button type="button" class="btn btn-outline-success w-100 py-3" data-bs-toggle="modal" data-bs-target="#geoPictureModal">
                                        <i class="fas fa-camera"></i> Capture / Upload Geographical Picture
                                    </button>

                                    <input type="file" name="geographical_picture" id="geographicalPicture" accept="image/*" style="display:none;">
                                    <input type="hidden" name="gps_location" id="gpsLocation" value="{{ $establishment->gps_location ?? '' }}">
                                    <input type="hidden" name="latitude" id="latitude" value="{{ $establishment->latitude ?? '' }}">
                                    <input type="hidden" name="longitude" id="longitude" value="{{ $establishment->longitude ?? '' }}">
                                    <input type="hidden" name="capture_type" id="captureType" value="{{ $establishment->capture_type ?? '' }}">

                                    {{-- Preview Area --}}
                                    <div class="mt-3" id="previewArea" style="{{ isset($establishment) && $establishment->geographical_picture ? '' : 'display:none;' }}"> <label class="form-label small text-muted">Preview:</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <img id="imagePreview" src="{{ isset($establishment) && $establishment->geographical_picture ? asset($establishment->geographical_picture) : '' }}" alt="Preview" style="max-width: 150px; max-height: 150px; border: 2px solid #2cb5a0; border-radius: 8px; padding: 5px;">                                            
                                            <div>
                                                <p class="mb-1"><strong>Type:</strong> <span id="previewType">-</span></p>
                                                <p class="mb-1"><strong>GPS:</strong> <span id="previewGps">Capturing location...</span></p>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearGeoPicture()">
                                                    <i class="fas fa-times"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- MODALS --}}
                        <div class="modal fade" id="geoPictureModal" tabindex="-1" aria-labelledby="geoPictureModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="geoPictureModalLabel">
                                            <i class="fas fa-map-marked-alt"></i> Geographical Picture
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <p class="text-muted mb-4">Choose how you want to provide the geographical image:</p>
                                        <button type="button" class="btn btn-success btn-lg w-100 mb-3" onclick="openCamera()">
                                            <i class="fas fa-camera"></i> Open Camera
                                            <br>
                                        </button>
                                        <button type="button" class="btn btn-outline-success btn-lg w-100 mb-3" onclick="openFileUpload()">
                                            <i class="fas fa-upload"></i> Upload from Device
                                            <br>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-dark text-white">
                                        <h5 class="modal-title"><i class="fas fa-camera"></i> Live Camera</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="stopCamera()"></button>
                                    </div>
                                    <div class="modal-body text-center bg-dark">
                                        <video id="cameraVideo" autoplay playsinline style="width: 100%; max-height: 400px; border-radius: 8px;"></video>
                                        <canvas id="cameraCanvas" style="display:none;"></canvas>
                                    </div>
                                    <div class="modal-footer bg-dark">
                                        <button type="button" class="btn btn-secondary" onclick="stopCamera()" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-success" onclick="capturePhoto()">
                                            <i class="fas fa-camera"></i> Capture Photo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 6: CRPD FORMS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">6</span> CRPD Forms
                                </span>
                                <small class="urdu-label">سی آر پی ڈی فارمز</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>CRPD Form I Receiving Date <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(فارم I وصولی)</small>
                                    </label>
                                    <!-- ← CHANGE 11: $establishment check for CRPD Form 1 -->
                                    <input type="date" class="form-control" name="crpd_form1_date"
                                        value="{{ old('crpd_form1_date', isset($establishment) && $establishment->crpd_form1_date ? $establishment->crpd_form1_date->format('Y-m-d') : '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>CRPD Form II Issue Date <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(فارم II جاری)</small>
                                    </label>
                                    <input type="date" class="form-control" name="crpd_form2_date"
                                        value="{{ old('crpd_form2_date', isset($establishment) && $establishment->crpd_form2_date ? $establishment->crpd_form2_date->format('Y-m-d') : '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>CRPD Form III Received Date <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(فارم III وصولی)</small>
                                    </label>
                                    <input type="date" class="form-control" name="crpd_form3_date"
                                        value="{{ old('crpd_form3_date', isset($establishment) && $establishment->crpd_form3_date ? $establishment->crpd_form3_date->format('Y-m-d') : '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 7: EMPLOYEE DETAILS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">7</span> Employee Details
                                </span>
                                <small class="urdu-label">ملازمین کی تفصیلات</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Total Number of Employees <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(کل ملازمین)</small>
                                    </label>
                                    <input type="number" class="form-control" name="total_employees" id="total_employees"
                                        value="{{ old('total_employees', $establishment->total_employees ?? '') }}"
                                        min="0" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>3% Quota (Auto-Calculated)</span>
                                        <small class="urdu-label">(3% کوٹہ)</small>
                                    </label>
                                    <input type="number" class="form-control bg-light" name="quota_3_percent" id="quota_3_percent"
                                        value="{{ old('quota_3_percent', $establishment->quota_3_percent ?? '') }}" readonly>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 8: PWDs EMPLOYED --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">8</span> PWDs Employed
                                </span>
                                <small class="urdu-label">معذور افراد کی تعداد</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Physical Impaired</span>
                                        <small class="urdu-label">(جسمانی معذور)</small>
                                    </label>
                                    <input type="number" class="form-control pwd-count" name="physical_impaired"
                                        value="{{ old('physical_impaired', $establishment->physical_impaired ?? 0) }}" min="0">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Hearing Impaired</span>
                                        <small class="urdu-label">(سماعت سے معذور)</small>
                                    </label>
                                    <input type="number" class="form-control pwd-count" name="hearing_impaired"
                                        value="{{ old('hearing_impaired', $establishment->hearing_impaired ?? 0) }}" min="0">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Visual Impaired</span>
                                        <small class="urdu-label">(بصارت سے معذور)</small>
                                    </label>
                                    <input type="number" class="form-control pwd-count" name="visual_impaired"
                                        value="{{ old('visual_impaired', $establishment->visual_impaired ?? 0) }}" min="0">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Intellectual Impaired</span>
                                        <small class="urdu-label">(ذہنی معذور)</small>
                                    </label>
                                    <input type="number" class="form-control pwd-count" name="intellectual_impaired"
                                        value="{{ old('intellectual_impaired', $establishment->intellectual_impaired ?? 0) }}" min="0">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Total PWDs (Auto)</span>
                                        <small class="urdu-label">(کل معذور)</small>
                                    </label>
                                    <input type="number" class="form-control bg-light" name="total_pwds" id="total_pwds"
                                        value="{{ old('total_pwds', $establishment->total_pwds ?? '') }}" readonly>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 9: COMPLIANCE --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">9</span> Compliance
                                </span>
                                <small class="urdu-label">تعمیل</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Deficiency Against 3% Quota (Auto)</span>
                                        <small class="urdu-label">(کمی)</small>
                                    </label>
                                    <input type="number" class="form-control bg-light" name="deficiency" id="deficiency"
                                        value="{{ old('deficiency', $establishment->deficiency ?? '') }}" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Total Estimated Wage (Rs.) <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(کل تخمینہ اجرت)</small>
                                    </label>
                                    <input type="number" class="form-control" name="total_wage"
                                        value="{{ old('total_wage', $establishment->total_wage ?? '') }}"
                                        step="0.01" min="0" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 10: REPORTING PERIOD --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">10</span> Reporting Period
                                </span>
                                <small class="urdu-label">رپورٹنگ کی مدت</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Month <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(مہینہ)</small>
                                    </label>
                                    <select class="form-select" name="month" required>
                                        <option value="">Select Month</option>
                                        @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)
                                        <option value="{{ $m }}" {{ old('month', $establishment->month ?? '') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Quarter <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(سہ ماہی)</small>
                                    </label>
                                    <select class="form-select" name="quarter" required>
                                        <option value="">Select Quarter</option>
                                        <option value="Q1" {{ old('quarter', $establishment->quarter ?? '') == 'Q1' ? 'selected' : '' }}>Q1 (July, August, September)</option>
                                        <option value="Q2" {{ old('quarter', $establishment->quarter ?? '') == 'Q2' ? 'selected' : '' }}>Q2 (October, November, December)</option>
                                        <option value="Q3" {{ old('quarter', $establishment->quarter ?? '') == 'Q3' ? 'selected' : '' }}>Q3 (January, February, March)</option>
                                        <option value="Q4" {{ old('quarter', $establishment->quarter ?? '') == 'Q4' ? 'selected' : '' }}>Q4 (April, May, June)</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Year <span class="text-danger">*</span></span>
                                        <small class="urdu-label">(سال)</small>
                                    </label>
                                    <input type="text" class="form-control" name="year" placeholder="2026"
                                        value="{{ old('year', $establishment->year ?? '') }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 11: NOTICES --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">11</span> Notices
                                </span>
                                <small class="urdu-label">نوٹسز</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>1st Notice Number & Date</span>
                                        <small class="urdu-label">(پہلا نوٹس)</small>
                                    </label>
                                    <input type="text" class="form-control notice-input" name="notice_1"
                                        value="{{ old('notice_1', $establishment->notice_1 ?? '') }}"
                                        maxlength="30" pattern="[A-Z]{3}[0-9]+/[0-9]{2}/[0-9]{2}/[0-9]{4}"
                                        placeholder="LHR345/10/12/2026" title="Format: (City Code + Serial / DD / MM / YYYY)">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>2nd Notice Number & Date</span>
                                        <small class="urdu-label">(دوسرا نوٹس)</small>
                                    </label>
                                    <input type="text" class="form-control notice-input" name="notice_2"
                                        value="{{ old('notice_2', $establishment->notice_2 ?? '') }}"
                                        maxlength="30" pattern="[A-Z]{3}[0-9]+/[0-9]{2}/[0-9]{2}/[0-9]{4}"
                                        placeholder="LHR345/10/12/2026" title="Format: (City Code + Serial / DD / MM / YYYY)">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>3rd Notice Number & Date</span>
                                        <small class="urdu-label">(تیسرا نوٹس)</small>
                                    </label>
                                    <input type="text" class="form-control notice-input" name="notice_3"
                                        value="{{ old('notice_3', $establishment->notice_3 ?? '') }}"
                                        maxlength="30" pattern="[A-Z]{3}[0-9]+/[0-9]{2}/[0-9]{2}/[0-9]{4}"
                                        placeholder="LHR345/10/12/2026" title="Format: (City Code + Serial / DD / MM / YYYY)">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>4th Notice Number & Date</span>
                                        <small class="urdu-label">(چوتھا نوٹس)</small>
                                    </label>
                                    <input type="text" class="form-control notice-input" name="notice_4"
                                        value="{{ old('notice_4', $establishment->notice_4 ?? '') }}"
                                        maxlength="30" pattern="[A-Z]{3}[0-9]+/[0-9]{2}/[0-9]{2}/[0-9]{4}"
                                        placeholder="LHR345/10/12/2026" title="Format: (City Code + Serial / DD / MM / YYYY)">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 12: PAYMENT / CHALLAN DETAILS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">12</span> Payment / Challan Details
                                </span>
                                <small class="urdu-label">ادائیگی / چالان کی تفصیلات</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>PSID Number</span>
                                        <small class="urdu-label">(پی ایس آئی ڈی نمبر)</small>
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        name="psid_number"
                                        id="psid_number"
                                        value="{{ old('psid_number', $establishment->psid_number ?? '') }}"
                                        maxlength="17"
                                        pattern="\d*"
                                        placeholder="Max 17 digits"
                                        title="PSID Number cannot exceed 17 digits">
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">Max 17 digits only</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Generated Date</span>
                                        <small class="urdu-label">(تاریخ اجراء)</small>
                                    </label>
                                    <input type="date" class="form-control" name="generated_date"
                                        value="{{ old('generated_date', isset($establishment) && $establishment->generated_date ? $establishment->generated_date->format('Y-m-d') : '') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Deposited Amount CRPD Fund</span>
                                        <small class="urdu-label">(جمع رقم)</small>
                                    </label>
                                    <input type="number" class="form-control" name="deposited_amount"
                                        value="{{ old('deposited_amount', $establishment->deposited_amount ?? '') }}" step="0.01">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Cheque Number & Date</span>
                                        <small class="urdu-label">(چیک نمبر و تاریخ)</small>
                                    </label>
                                    <input type="text" class="form-control" name="cheque_number"
                                        value="{{ old('cheque_number', $establishment->cheque_number ?? '') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Remaining Amount</span>
                                        <small class="urdu-label">(باقی رقم)</small>
                                    </label>
                                    <input type="number" class="form-control" name="remaining_amount"
                                        value="{{ old('remaining_amount', $establishment->remaining_amount ?? '') }}" step="0.01">
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 13: REMARKS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">13</span> Remarks
                                </span>
                                <small class="urdu-label">تبصرے</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Private Complaint (if any)</span>
                                        <small class="urdu-label">(نجی شکایت)</small>
                                    </label>
                                    <textarea class="form-control" name="private_complaint" rows="2">{{ old('private_complaint', $establishment->private_complaint ?? '') }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Recommendations for CRO (if any)</span>
                                        <small class="urdu-label">(سفارشات برائے سی آر او)</small>
                                    </label>
                                    <textarea class="form-control" name="recommendations_cro" rows="2">{{ old('recommendations_cro', $establishment->recommendations_cro ?? '') }}</textarea>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Remarks</span>
                                        <small class="urdu-label">(تبصرے)</small>
                                    </label>
                                    <textarea class="form-control" name="remarks" rows="2">{{ old('remarks', $establishment->remarks ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 14: STATUS --}}
                        <div class="form-section">
                            <h5 class="section-heading">
                                <span class="heading-left">
                                    <span class="section-number">14</span> Status
                                </span>
                                <small class="urdu-label">حالت</small>
                            </h5>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-semibold d-flex justify-content-between">
                                        <span>Select Status</span>
                                        <small class="urdu-label">(حالت منتخب کریں)</small>
                                    </label>
                                    <div class="status-options">
                                        <!-- ← CHANGE 27: Status check for Green -->
                                        <label class="status-option status-green">
                                            <input type="radio" name="status" value="green"
                                                {{ old('status', $establishment->status ?? '') == 'green' ? 'checked' : '' }}>
                                            <span class="status-badge">Compliant</span>
                                            <span class="status-desc">On-time payment & proper compliance</span>
                                        </label>
                                        <!-- ← CHANGE 28: Status check for Yellow -->
                                        <label class="status-option status-yellow">
                                            <input type="radio" name="status" value="yellow"
                                                {{ old('status', $establishment->status ?? '') == 'yellow' ? 'checked' : '' }}>
                                            <span class="status-badge">Partially Compliant</span>
                                            <span class="status-desc">Moderate / Average performance</span>
                                        </label>
                                        <!-- ← CHANGE 29: Status check for Red -->
                                        <label class="status-option status-red">
                                            <input type="radio" name="status" value="red"
                                                {{ old('status', $establishment->status ?? '') == 'red' ? 'checked' : '' }}>
                                            <span class="status-badge">Non-Compliant</span>
                                            <span class="status-desc">Not implementing & no payment</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SUBMIT BUTTONS --}}
                        <div class="d-grid gap-3 mt-4">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill fw-semibold">
                                <i class="fas fa-paper-plane"></i>
                                {{ isset($establishment) ? 'UPDATE FORM' : 'SUBMIT FORM' }}
                            </button>
                             <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-lg rounded-pill no-print">
                                <i class="fas fa-print"></i> Print Form
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg rounded-pill">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cameraStream = null;
    let isGpsLoading = false;
    // ================================================================
    // GPS LOCATION CAPTURE
    // ================================================================
    function getCurrentLocation(callback) {
        document.getElementById('previewGps').textContent = "Capturing GPS location... Please wait.";
         isGpsLoading = true; 
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by this browser.');
            callback(null);
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const accuracy = position.coords.accuracy;

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                document.getElementById('gpsLocation').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                document.getElementById('previewGps').textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)} (Acc: ${accuracy.toFixed(0)}m)`;
                isGpsLoading = false;
                callback({
                    lat,
                    lng,
                    accuracy
                });
            },
            function(error) {
                isGpsLoading = false; 
                let errorMessage = '';
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = 'Permission denied. Please allow location access.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = 'Location unavailable.';
                        break;
                    case error.TIMEOUT:
                        errorMessage = 'Location request timed out.';
                        break;
                    default:
                        errorMessage = 'Unknown error.';
                }
                alert('GPS Error: ' + errorMessage);
                callback(null);
            }, {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }

    // ================================================================
    // CAMERA
    // ================================================================

    async function openCamera() {
        const optionsModal = bootstrap.Modal.getInstance(document.getElementById('geoPictureModal'));
        if (optionsModal) optionsModal.hide();

        try {
            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'environment'
                },
                audio: false
            });

            const cameraModal = new bootstrap.Modal(document.getElementById('cameraModal'));
            cameraModal.show();

            const video = document.getElementById('cameraVideo');
            video.srcObject = cameraStream;

            document.getElementById('captureType').value = 'camera';
        } catch (error) {
            console.error('Camera error:', error);
            if (error.name === 'NotAllowedError') {
                alert('Camera permission denied. Please allow camera access.');
            } else if (error.name === 'NotFoundError') {
                alert('No camera found on this device.');
            } else {
                alert('Camera error: ' + error.message);
            }
        }
    }

    function capturePhoto() {
        const video = document.getElementById('cameraVideo');
        const canvas = document.getElementById('cameraCanvas');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(function(blob) {
            const file = new File([blob], 'camera_capture_' + Date.now() + '.jpg', {
                type: 'image/jpeg'
            });

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            document.getElementById('geographicalPicture').files = dataTransfer.files;

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('previewArea').style.display = 'block';
                document.getElementById('previewType').textContent = 'Live Camera Capture';

                getCurrentLocation(function(location) {
                    if (location) console.log('GPS captured with photo:', location);
                });
            };
            reader.readAsDataURL(file);

            stopCamera();

            const cameraModal = bootstrap.Modal.getInstance(document.getElementById('cameraModal'));
            if (cameraModal) cameraModal.hide();

        }, 'image/jpeg', 0.9);
    }

    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
        }
    }

    function openFileUpload() {
        const modalEl = document.getElementById('geoPictureModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        document.getElementById('captureType').value = 'upload';
        document.getElementById('geographicalPicture').click();
    }

    function clearGeoPicture() {
         isGpsLoading = false;
        document.getElementById('geographicalPicture').value = '';
        document.getElementById('gpsLocation').value = '';
        document.getElementById('latitude').value = '';
        document.getElementById('longitude').value = '';
        document.getElementById('captureType').value = '';
        document.getElementById('previewArea').style.display = 'none';
        document.getElementById('previewGps').textContent = 'Not captured';
    }

    function scrollToFirstError() {
        const firstError = document.querySelector('.is-invalid');

        if (firstError) {
            firstError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            setTimeout(() => {
                firstError.focus();
                firstError.style.transition = 'box-shadow 0.3s ease';
                firstError.style.boxShadow = '0 0 0 0.5rem rgba(220, 53, 69, 0.5)';
                setTimeout(() => {
                    firstError.style.boxShadow = '';
                }, 2500);
            }, 400);
        }
    }

    // ================================================================
    // DOM READY
    // ================================================================
    document.addEventListener('DOMContentLoaded', function() {
               @if(isset($establishment) && $establishment->geographical_picture)
        document.getElementById('previewType').textContent = 'Saved Picture';
            @if($establishment->gps_location)
                document.getElementById('previewGps').textContent = "{{ $establishment->gps_location }}";
            @else
                document.getElementById('previewGps').textContent = "GPS Not Captured";
            @endif
        @endif
        @if($errors -> any())
        scrollToFirstError();
        @endif

        // ===== Division → District → Tehsil Dependent Dropdowns =====
        const divisionSelect = document.getElementById('division');
        const districtSelect = document.getElementById('district');
        const tehsilSelect = document.getElementById('tehsil');

        async function fetchDistricts(divisionId, selectedDistrictId = null, selectedTehsilId = null) {
            if (!divisionId) return;
            districtSelect.innerHTML = '<option value="">Loading...</option>';
            tehsilSelect.innerHTML = '<option value="">Select Tehsil</option>';
            
            try {
                const response = await fetch(`/get-districts/${divisionId}`);
                const data = await response.json();
                
                districtSelect.innerHTML = '<option value="">Select District</option>';
                data.forEach(district => {
                    const option = document.createElement('option');
                    option.value = district.id;
                    option.textContent = district.name;
                    if (selectedDistrictId && district.id == selectedDistrictId) {
                        option.selected = true;
                    }
                    districtSelect.appendChild(option);
                });

                if (selectedDistrictId) {
                    await fetchTehsils(selectedDistrictId, selectedTehsilId);
                }
            } catch (error) {
                console.error('Error:', error);
                districtSelect.innerHTML = '<option value="">Error loading</option>';
            }
        }

        async function fetchTehsils(districtId, selectedTehsilId = null) {
            if (!districtId) return;
            tehsilSelect.innerHTML = '<option value="">Loading...</option>';

            try {
                const response = await fetch(`/get-tehsils/${districtId}`);
                const data = await response.json();

                tehsilSelect.innerHTML = '<option value="">Select Tehsil</option>';
                data.forEach(tehsil => {
                    const option = document.createElement('option');
                    option.value = tehsil.id;
                    option.textContent = tehsil.name;
                    if (selectedTehsilId && tehsil.id == selectedTehsilId) {
                        option.selected = true;
                    }
                    tehsilSelect.appendChild(option);
                });
            } catch (error) {
                console.error('Error:', error);
                tehsilSelect.innerHTML = '<option value="">Error loading</option>';
            }
        }        
             // Division change → Load Districts 
        if (divisionSelect) {
            divisionSelect.addEventListener('change', function() {
                fetchDistricts(this.value); 
            });
        }

        // District change → Load Tehsils 
        if (districtSelect) {
            districtSelect.addEventListener('change', function() {
                fetchTehsils(this.value);
            });
        }
        // ===== AUTO RESTORE ON EDIT MODE =====
        @if(isset($establishment) || old('division'))
            let initialDiv = "{{ old('division', $establishment->division_id ?? '') }}";
            let initialDist = "{{ old('district', $establishment->district_id ?? '') }}";
            let initialTeh = "{{ old('tehsil', $establishment->tehsil_id ?? '') }}";

            if (initialDiv) {
                divisionSelect.value = initialDiv;
                fetchDistricts(initialDiv, initialDist, initialTeh); 
            }
        @endif

        // ===== Auto Calculation =====
        const totalEmployeesInput = document.getElementById('total_employees');
        const quota3PercentInput = document.getElementById('quota_3_percent');
        const totalPwdsInput = document.getElementById('total_pwds');
        const deficiencyInput = document.getElementById('deficiency');

        if (totalEmployeesInput) {
            totalEmployeesInput.addEventListener('input', function() {
                let total = parseInt(this.value) || 0;
                let quota = Math.round(total * 0.03);
                quota3PercentInput.value = quota;
                calculateDeficiency();
            });
            if (totalEmployeesInput.value) {
                totalEmployeesInput.dispatchEvent(new Event('input'));
            }
        }

        document.querySelectorAll('.pwd-count').forEach(input => {
            input.addEventListener('input', function() {
                let total = 0;
                document.querySelectorAll('.pwd-count').forEach(i => {
                    total += parseInt(i.value) || 0;
                });
                totalPwdsInput.value = total;
                calculateDeficiency();
            });
            if (input.value) {
                input.dispatchEvent(new Event('input'));
            }
        });

        function calculateDeficiency() {
            let quota = parseInt(quota3PercentInput.value) || 0;
            let totalPwds = parseInt(totalPwdsInput.value) || 0;
            deficiencyInput.value = Math.max(0, quota - totalPwds);
        }

        // ===== Live Validation =====
        const form = document.getElementById('enrollmentForm');

        form.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('input', function() {
                validateField(this);
            });
            el.addEventListener('change', function() {
                validateField(this);
            });
        });

        function validateField(field) {
            let valid = true;
            let val = field.value.trim();
            let error = '';
            const feedbackDiv = field.closest('.mb-3, .mb-4')?.querySelector('.invalid-feedback');

            if (field.name === 'contact_number') {
                if (val && !/^\d{11}$/.test(val)) {
                    valid = false;
                    error = 'Contact number must be exactly 11 digits';
                }
            } else if (field.name === 'hr_cnic') {
                if (val && !/^\d{13}$/.test(val)) {
                    valid = false;
                    error = 'HR CNIC must be exactly 13 digits';
                }
            } else if (field.name === 'google_map') {
                if (val) {
                    if (val.length > 500) {
                        valid = false;
                        error = 'Google Map link cannot exceed 500 characters';
                    } else if (!/^https?:\/\/.+/i.test(val)) {
                        valid = false;
                        error = 'Please enter a valid URL';
                    } else if (!/(google\.com\/maps|maps\.google\.com|goo\.gl\/maps|maps\.app\.goo\.gl)/i.test(val)) {
                        valid = false;
                        error = 'Only Google Maps links are allowed';
                    }
                }
            } else if (field.name === 'notice_1' || field.name === 'notice_2' || field.name === 'notice_3' || field.name === 'notice_4') {
                if (val) {
                    const noticePattern = /^[A-Z]{3}[0-9]+\/[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/;
                    if (!noticePattern.test(val)) {
                        valid = false;
                        error = 'Format must be: LHR345/10/12/2026';
                    }
                }
            } else if (field.hasAttribute('required') && val === '') {
                valid = false;
                error = 'This field is required';
            }

            if (!valid) {
                field.classList.add('is-invalid');
                if (feedbackDiv) feedbackDiv.textContent = error;
            } else {
                field.classList.remove('is-invalid');
                if (feedbackDiv) feedbackDiv.textContent = '';
            }
            return valid;
        }

        // ===== Form Submit =====
        form.addEventListener('submit', function(e) {
             if (isGpsLoading) {
                e.preventDefault();
                alert('Please wait... Capturing GPS location. The form will submit automatically in a moment.');
                return;
            }
            let allValid = true;

            form.querySelectorAll('input[required], select[required], textarea[required]').forEach(field => {
                if (!validateField(field)) {
                    allValid = false;
                }
            });

            if (!allValid) {
                e.preventDefault();
                scrollToFirstError();
            }
        });

        // ===== File Upload Preview =====
        const geographicPicture = document.getElementById('geographicalPicture');
        geographicPicture.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').src = e.target.result;
                    document.getElementById('previewArea').style.display = 'block';
                    document.getElementById('previewType').textContent = 'Uploaded from Device';
                    getCurrentLocation(function(location) {
                        if (location) console.log('GPS captured with upload:', location);
                    });
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
</script>
@endsection