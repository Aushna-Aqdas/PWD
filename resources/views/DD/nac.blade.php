<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('') }}</h2>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')

                    <head>
                        <meta charset="UTF-8" />
                        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <title>Need Assessment Committee</title>
                        <link rel="stylesheet"
                            href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                            rel="stylesheet" />
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
                        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                        <link rel="stylesheet" href="/css/style1.css">
                    </head>

                    <body>
                        <div class="app-layout-container d-flex flex-column min-vh-100">
                            <div class="main-content flex-grow-1 d-flex justify-content-center align-items-center"
                                style="margin: 20px">
                                <div class="row custom-row justify-content-center align-items-center" style="width: 100%;">
                                    <div class="col-md-12">
                                        <div class="card" style="margin: 0 15px;">
                                            <div class="card-body" style="padding: 20px;">
                                                <h2 class="card-title mb-4 text-center" style="font-weight: 600;">Need
                                                    Assessment Committee</h2>

                                                @if (session('error'))
                                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                                @endif

                                                <!-- Step 1: Committee Members -->
                                                <div id="step-1" class="step">
                                                    <div class="mb-4 p-4 border rounded bg-light shadow-sm">
                                                        <h5 class="text-center mb-3">Committee Members</h5>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <ul class="list-group list-group-flush">
                                                                    <li class="list-group-item">Medical Superintendent DHQ /
                                                                        Teaching Hospital : <strong>Convener</strong></li>
                                                                    <li class="list-group-item">ENT Specialist:
                                                                        <strong>Member</strong></li>
                                                                    <li class="list-group-item">Orthopedic Consultant:
                                                                        <strong>Member</strong></li>
                                                                    <li class="list-group-item">Audiologist:
                                                                        <strong>Member</strong></li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <ul class="list-group list-group-flush">
                                                                    <li class="list-group-item">Pediatrics Consultant:
                                                                        <strong>Member</strong></li>
                                                                    <li class="list-group-item">Behavioral Therapist /
                                                                        Psychologist: <strong>Member</strong></li>
                                                                    <li class="list-group-item">Speech Language Pathologist:
                                                                        <strong>Member</strong></li>
                                                                    <li class="list-group-item">Deputy Director, SW & BM:
                                                                        <strong>Secretary/Member</strong></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-end mt-3">
                                                        <button class="btn bulk-btn" id="next-step-1">Next</button>
                                                    </div>
                                                </div>

                                                <!-- Step 2: Applicants Grid -->
                                                <div id="step-2" class="step" style="display: none;">
                                                    <h5 class="text-center mb-3">Approved Applicants <span
                                                            id="total-applicants" class="badge badge-secondary"></span></h5>
                                                    <div class="dx-viewport demo-container"
                                                        style="display: flex; justify-content-center; align-items: center;">
                                                        <div class="table-responsive p-0 m-0" id="dataGridContainer"
                                                            style="width: 100%; max-width: 1200px;">
                                                            <div id="dataGrid"></div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between mt-4">
                                                        <button class="btn bulk-btn" id="prev-step-2">Previous</button>
                                                        <button class="btn bulk-btn" id="next-step-2">Next</button>
                                                    </div>
                                                </div>

                                                <!-- Step 3: Summary, Remarks, and Reviews -->
                                                <div id="step-3" class="step" style="display: none;">
                                                    <div class="row g-3 mb-4">
                                                        <div class="col-12">
                                                            <div class="row justify-content-center">
                                                                <div class="col-md-3">
                                                                    <div class="card p-3 status-tile text-center"
                                                                        style="background: linear-gradient(135deg, #28a745, #34c759); color: white; cursor: pointer;"
                                                                        id="accept-tile">
                                                                        <h6>Accepted</h6>
                                                                        <p id="accept-count" class="mb-0">0</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="card p-3 status-tile text-center"
                                                                        style="background: linear-gradient(135deg, #dc3545, #ff6b6b); color: white; cursor: pointer;"
                                                                        id="reject-tile">
                                                                        <h6>Rejected</h6>
                                                                        <p id="reject-count" class="mb-0">0</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="card p-3 status-tile text-center"
                                                                        style="background: linear-gradient(135deg, #007bff, #00c6ff); color: white; cursor: pointer;"
                                                                        id="referred-tile">
                                                                        <h6>Referred for Therapy</h6>
                                                                        <p id="referred-count" class="mb-0">0</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="card p-3 status-tile text-center"
                                                                        style="background: linear-gradient(135deg, #ffc107, #ffca2c); color: white; cursor: pointer;"
                                                                        id="absent-tile">
                                                                        <h6>Absent</h6>
                                                                        <p id="absent-count" class="mb-0">0</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="table-responsive mt-4" id="applicant-table-container"
                                                        style="display: none;">
                                                        <table class="table table-bordered">
                                                            <thead
                                                                style="background: linear-gradient(to right, #4a7bcb, #2a498a); color: white;">
                                                                <tr>
                                                                    <th>Name</th>
                                                                    <th>Father's Name</th>
                                                                    <th>CNIC</th>
                                                                    <th>Phone</th>
                                                                    <th>Tehsil</th>
                                                                    <th>District</th>
                                                                    <th>Assessment Status</th>
                                                                    <th id="applicant-note-heading">Assessment Note</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="applicant-details-table"></tbody>
                                                        </table>
                                                    </div>
                                                    <form id="step-3-form" method="POST"
                                                        action="{{ route('nac.submit') }}" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="applicants" id="applicants-input">
                                                        <input type="hidden" name="type" value="{{ request('type') }}">
                                                        <div class="mt-4">
                                                            <div class="row">
                                                                <div class="col-md-4 offset-md-8">
                                                                    <h5 class="form-section-title">Meeting Date</h5>
                                                                    <div class="form-group">
                                                                        <input type="date" name="meeting_date"
                                                                            class="form-control uniform-input" required>
                                                                        <small class="text-danger" id="meeting-date-error"
                                                                            style="display: none;">Meeting Date is
                                                                            required.</small>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h5 class="form-section-title mt-4">NAC Committee Remarks</h5>
                                                            <div class="form-group">
                                                                <textarea name="special_remarks" class="form-control uniform-textarea" rows="4" placeholder="Special Remarks"
                                                                    required></textarea>
                                                                <small class="text-danger" id="special-remarks-error"
                                                                    style="display: none;">Special Remarks is
                                                                    required.</small>
                                                            </div>
                                                            <h5 class="form-section-title mt-4">Minutes of Meeting
                                                                Attachment</h5>
                                                            <div class="form-group">
                                                                <input type="file" name="minutes_of_meeting"
                                                                    class="form-control" accept=".pdf" required>
                                                                <small class="text-danger" id="minutes-of-meeting-error"
                                                                    style="display: none;">Minutes of Meeting file is
                                                                    required.</small>
                                                            </div>
                                                            <h5 class="form-section-title mt-4">Member Reviews</h5>
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered uniform-table">
                                                                    <thead
                                                                        style="background: linear-gradient(to right, #4a7bcb, #2a498a); color: white;">
                                                                        <tr>
                                                                            <th>Member</th>
                                                                            <th>Name</th>
                                                                            <th>CNIC</th>
                                                                            <th>Remark</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>ENT Specialist</td>
                                                                            <td><input type="text"
                                                                                    name="ent_specialist_name"
                                                                                    class="form-control uniform-input alpha-only"
                                                                                    placeholder="Name"></td>
                                                                            <td><input type="text"
                                                                                    name="ent_specialist_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                            <td>
                                                                                <textarea name="ent_specialist_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Orthopedic Consultant</td>
                                                                            <td><input type="text"
                                                                                    name="orthopedic_consultant_name"
                                                                                    class="form-control uniform-input alpha-only"
                                                                                    placeholder="Name"></td>
                                                                            <td><input type="text"
                                                                                    name="orthopedic_consultant_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                            <td>
                                                                                <textarea name="orthopedic_consultant_remark" class="form-control uniform-textarea" rows="2"
                                                                                    placeholder="Remark"></textarea>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Audiologist</td>
                                                                            <td><input type="text"
                                                                                    name="secretary_nac_name"
                                                                                    class="form-control uniform-input alpha-only"
                                                                                    placeholder="Name"></td>
                                                                            <td><input type="text"
                                                                                    name="secretary_nac_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                            <td>
                                                                                <textarea name="secretary_nac_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Pediatrics Consultant</td>
                                                                            <td><input type="text"
                                                                                    name="pediatrics_consultant_name"
                                                                                    class="form-control uniform-input alpha-only"
                                                                                    placeholder="Name"></td>
                                                                            <td><input type="text"
                                                                                    name="pediatrics_consultant_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                            <td>
                                                                                <textarea name="pediatrics_consultant_remark" class="form-control uniform-textarea" rows="2"
                                                                                    placeholder="Remark"></textarea>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Behavioral Therapist / Psychologist</td>
                                                                            <td><input type="text"
                                                                                    name="behavioral_therapist_name"
                                                                                    class="form-control uniform-input alpha-only"
                                                                                    placeholder="Name"></td>
                                                                            <td><input type="text"
                                                                                    name="behavioral_therapist_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                            <td>
                                                                                <textarea name="behavioral_therapist_remark" class="form-control uniform-textarea" rows="2"
                                                                                    placeholder="Remark"></textarea>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Speech Language Pathologist</td>
                                                                            <td><input type="text"
                                                                                    name="speech_pathologist_name"
                                                                                    class="form-control uniform-input alpha-only"
                                                                                    placeholder="Name"></td>
                                                                            <td><input type="text"
                                                                                    name="speech_pathologist_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                            <td>
                                                                                <textarea name="speech_pathologist_remark" class="form-control uniform-textarea" rows="2"
                                                                                    placeholder="Remark"></textarea>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                <small class="text-danger" id="member-table-error"
                                                                    style="display: none;">All required fields in the table
                                                                    must be filled.</small>
                                                            </div>
                                                        </div>
                                                        <div class="row mt greenery text-center">
                                                            <div class="col-md-6">
                                                                <div class="profile-card">
                                                                    <h6 class="fw-bold gradient-text">Convener</h6>
                                                                    <p class="text-muted">Medical Superintendent DHQ /
                                                                        Teaching Hospital</p>
                                                                    <div class="info-box">
                                                                        <label for="convener-name"
                                                                            class="input-label">Name:</label>
                                                                        <input type="text" id="convener-name"
                                                                            name="convener-name"
                                                                            class="form-control uniform-input"
                                                                            placeholder="Enter Name" required>
                                                                        <label for="convener-cnic"
                                                                            class="input-label">CNIC:</label>
                                                                        <input type="text" id="convener-cnic"
                                                                            name="convener-cnic"
                                                                            class="form-control uniform-input number-only"
                                                                            placeholder="1234567890123" maxlength="13"
                                                                            required>
                                                                        <h5 class="form-section-title mt-4">General PWD
                                                                            Suggestions</h5>
                                                                        <div class="form-group">
                                                                            <textarea name="general_pwd_suggestions" class="form-control uniform-textarea" rows="4"
                                                                                placeholder="General PWD Suggestions" required></textarea>
                                                                            <small class="text-danger"
                                                                                id="general-pwd-suggestions-error"
                                                                                style="display: none;">General PWD
                                                                                Suggestions is required.</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="profile-card">
                                                                    <h6 class="fw-bold gradient-text">Secretary</h6>
                                                                    <p class="text-muted">Deputy Director, SW &
                                                                        BM<br>Social Welfare & Bait-ul-Maal</p>
                                                                    <div class="info-box">
                                                                        <label for="secretary-name"
                                                                            class="input-label">Name:</label>
                                                                        <input type="text" id="secretary-name"
                                                                            name="secretary-name"
                                                                            class="form-control uniform-input"
                                                                            placeholder="Enter Name" required>
                                                                        <label for="secretary-cnic"
                                                                            class="input-label">CNIC:</label>
                                                                        <input type="text" id="secretary-cnic"
                                                                            name="secretary-cnic"
                                                                            class="form-control uniform-input number-only"
                                                                            placeholder="1234567890123" maxlength="13"
                                                                            required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-4">
                                                            <button type="button" class="btn bulk-btn"
                                                                id="prev-step-3">Previous</button>
                                                            <button type="submit" class="btn bulk-btn">Submit</button>
                                                        </div>
                                                        <div id="message-container" class="mt-3">
                                                            <div id="success-message"
                                                                class="alert alert-success alert-dismissible fade"
                                                                role="alert" style="display: none;">
                                                                <span id="success-text"></span>
                                                                <button type="button" class="close"
                                                                    data-dismiss="alert" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div id="error-message"
                                                                class="alert alert-danger alert-dismissible fade"
                                                                role="alert" style="display: none;">
                                                                <span id="error-text"></span>
                                                                <button type="button" class="close"
                                                                    data-dismiss="alert" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="footer box d-flex justify-content-center align-items-center">
                                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                                <small style="margin-top: 15px; display: block;"><b>A Project of Government of
                                        Punjab</b></small>
                                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                            </div>
                        </div>

                        <style>
                            .app-layout-container {
                                background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                                min-height: 100vh;
                                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                            }

                            .card {
                                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                                border-radius: 15px;
                                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                                border: none;
                            }

                            .card-body {
                                padding: 30px;
                                text-align: center;
                            }

                            h2.card-title {
                                font-size: 2rem;
                                color: #2a498a;
                                margin-bottom: 20px;
                            }

                            h5.form-section-title {
                                color: #0c5e65;
                                font-weight: 600;
                                margin-bottom: 15px;
                                padding-bottom: 5px;
                                border-bottom: 2px solid #35a8b2;
                                display: inline-block;
                            }

                            .uniform-input {
                                border: 1px solid #35a8b2;
                                border-radius: 8px;
                                padding: 12px 15px;
                                font-size: 14px;
                                background: #f7f7f7;
                                transition: all 0.3s ease;
                                box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
                            }

                            .uniform-input:focus {
                                border-color: #0c5e65;
                                box-shadow: 0 0 8px rgba(12, 94, 101, 0.3);
                                background: #fff;
                                outline: none;
                            }

                            .uniform-textarea {
                                border: 1px solid #35a8b2;
                                border-radius: 8px;
                                padding: 12px 15px;
                                font-size: 14px;
                                background: #f7f7f7;
                                resize: vertical;
                                min-height: 80px;
                                transition: all 0.3s ease;
                                box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
                            }

                            .uniform-textarea:focus {
                                border-color: #0c5e65;
                                box-shadow: 0 0 8px rgba(12, 94, 101, 0.3);
                                background: #fff;
                                outline: none;
                            }

                            .bulk-btn {
                                height: 45px;
                                background: linear-gradient(to right, #007bff, #0056b3);
                                color: white;
                                border: none;
                                border-radius: 8px;
                                padding: 0 25px;
                                font-size: 14px;
                                font-weight: 600;
                                text-transform: uppercase;
                                transition: all 0.3s ease;
                            }

                            .bulk-btn:hover {
                                background: linear-gradient(to right, #0056b3, #003d82);
                                transform: translateY(-2px);
                                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
                            }

                            .status-tile {
                                border-radius: 10px;
                                padding: 20px;
                                transition: all 0.3s ease;
                            }

                            .status-tile:hover {
                                transform: scale(1.05);
                                box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
                            }

                            .status-tile.active-tile {
                                box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
                            }

                            .alert {
                                border-radius: 8px;
                                padding: 15px;
                                font-size: 14px;
                                margin-bottom: 0;
                                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                            }

                            .footer {
                                background: linear-gradient(to right, #e9ecef, #f8f9fa);
                                padding: 20px;
                                border-top: 1px solid #dee2e6;
                            }

                            .profile-card {
                                background: #f7f7f7;
                                border-radius: 15px;
                                padding: 20px;
                                margin: 10px;
                                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                                transition: all 0.3s ease;
                            }

                            .gradient-text {
                                background: linear-gradient(45deg, #35a8b2, #0c5e65);
                                -webkit-background-clip: text;
                                background-clip: text;
                                color: transparent;
                                font-size: 1.25rem;
                            }

                            .dx-datagrid-headers .dx-header-row {
                                background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                                color: white !important;
                                font-weight: 600;
                            }

                            .is-invalid {
                                border-color: #dc3545;
                                box-shadow: 0 0 5px rgba(220, 53, 69, 0.5);
                            }

                            .view-btn {
                                color: white !important;
                            }
                        </style>

                      
                        <script>
                            $(document).ready(function() {
                                let members = [];
                                let selectedApplicants = []; // Only rows the user checked
                                let dataGridInstance = null;
                                const manualSelectedIds = new Set();
                                let selectAllClick = false;
                                let ignoreSelectionEvents = false;
                                const approvedApplicants = @json($approvedApplicants);

                                // Initialize an object to store statuses and remarks for all applicants
                                let applicantStatuses = {};

                                function selectionKey(key) {
                                    if (key && typeof key === 'object') {
                                        return key.applicant_id == null ? '' : String(key.applicant_id);
                                    }
                                    return key == null ? '' : String(key);
                                }

                                function isHeaderSelectAllChecked() {
                                    try {
                                        const checkbox = $('#dataGrid .dx-header-row .dx-select-checkbox').dxCheckBox('instance');
                                        return !!(checkbox && checkbox.option('value') === true);
                                    } catch (err) {
                                        return false;
                                    }
                                }

                                function normalizeAssessmentStatus(status) {
                                    const value = status == null ? '' : String(status).trim();
                                    const lower = value.toLowerCase();
                                    if (lower === 'absent') return 'Absent';
                                    if (lower === 'accept' || lower === 'accepted') return 'Accept';
                                    return value || 'Accept';
                                }

                                function readAssessment(id) {
                                    return applicantStatuses[selectionKey(id)] || null;
                                }

                                function writeAssessment(id, status, remarks) {
                                    const key = selectionKey(id);
                                    if (!key) return;
                                    const previous = applicantStatuses[key] || {};
                                    applicantStatuses[key] = {
                                        status: normalizeAssessmentStatus(status == null ? previous.status : status),
                                        remarks: remarks == null ? (previous.remarks || '') : remarks
                                    };
                                }

                                function rememberVisibleAssessments() {
                                    $('select.assessment-status').each(function() {
                                        const appId = $(this).attr('data-id');
                                        const val = $(this).val();
                                        const rem = $(`textarea.remarks-input[data-id="${appId}"]`).val() || '';
                                        if (appId && val) {
                                            writeAssessment(appId, val, rem);
                                        }
                                    });
                                }

                                function buildApplicantsFromIds(idSet) {
                                    rememberVisibleAssessments();
                                    const previous = selectedApplicants;
                                    const seen = new Set();
                                    const result = [];

                                    approvedApplicants.forEach(row => {
                                        const key = selectionKey(row.applicant_id);
                                        if (!key || !idSet.has(key) || seen.has(key)) return;
                                        seen.add(key);

                                        const existing = previous.find(app => selectionKey(app.id) === key);
                                        const statusData = readAssessment(row.applicant_id) || {};
                                        const domSelect = $(`select.assessment-status[data-id="${row.applicant_id}"]`);
                                        const domRemarks = $(`textarea.remarks-input[data-id="${row.applicant_id}"]`);

                                        let currentStatus = (domSelect.length && domSelect.val()) ?
                                            domSelect.val() :
                                            ((existing && existing.status) || statusData.status || row.nac_status || 'Accept');
                                        currentStatus = normalizeAssessmentStatus(currentStatus);

                                        let currentRemarks = '';
                                        if (domRemarks.length) {
                                            currentRemarks = domRemarks.val() || '';
                                        } else if (existing) {
                                            currentRemarks = existing.remarks || '';
                                        } else {
                                            currentRemarks = statusData.remarks || '';
                                        }

                                        result.push({
                                            id: row.applicant_id,
                                            name: row.name,
                                            father_name: row.father_name || 'N/A',
                                            cnic: row.cnic,
                                            phone: row.phone,
                                            district_name: row.district_name,
                                            tehsil_name: row.tehsil_name,
                                            status: currentStatus,
                                            remarks: currentRemarks
                                        });
                                    });

                                    return result;
                                }

                                function applyManualSelection(e) {
                                    if (ignoreSelectionEvents) return;

                                    const removed = Array.isArray(e.currentDeselectedRowKeys) ? e.currentDeselectedRowKeys : [];
                                    let added = Array.isArray(e.currentSelectedRowKeys) ? e.currentSelectedRowKeys : null;
                                    if (!added) {
                                        added = (e.selectedRowKeys || []).filter(key => !manualSelectedIds.has(selectionKey(key)));
                                    }

                                    removed.forEach(key => manualSelectedIds.delete(selectionKey(key)));

                                    const knownIds = new Set(approvedApplicants.map(row => selectionKey(row.applicant_id)).filter(Boolean));
                                    const pending = new Set(manualSelectedIds);
                                    added.forEach(key => {
                                        const id = selectionKey(key);
                                        if (id) pending.add(id);
                                    });

                                    const userAskedSelectAll = selectAllClick || isHeaderSelectAllChecked();
                                    selectAllClick = false;
                                    const bulkSelectsEveryone = added.length > 1 && pending.size >= knownIds.size && knownIds.size > 0;

                                    if (bulkSelectsEveryone && !userAskedSelectAll) {
                                        const extras = (e.selectedRowKeys || added).filter(key => !manualSelectedIds.has(selectionKey(key)));
                                        if (extras.length && dataGridInstance) {
                                            ignoreSelectionEvents = true;
                                            const request = dataGridInstance.deselectRows(extras);
                                            const finish = () => {
                                                ignoreSelectionEvents = false;
                                            };
                                            if (request && typeof request.always === 'function') request.always(finish);
                                            else finish();
                                        }
                                        selectedApplicants = buildApplicantsFromIds(manualSelectedIds);
                                        return;
                                    }

                                    added.forEach(key => {
                                        const id = selectionKey(key);
                                        if (id) manualSelectedIds.add(id);
                                    });
                                    selectedApplicants = buildApplicantsFromIds(manualSelectedIds);
                                }

                                function resetMessages() {
                                    $('#success-message').removeClass('show').hide();
                                    $('#error-message').removeClass('show').hide();
                                    $('#success-text').text('');
                                    $('#error-text').text('');
                                }

                                function showMessage(type, message, step = 1) {
                                    resetMessages();
                                    const messageElement = type === 'success' ? '#success-message' : '#error-message';
                                    const textElement = type === 'success' ? '#success-text' : '#error-text';
                                    $(textElement).text(message);
                                    $(messageElement).addClass('show').show();
                                    if (step !== 3) {
                                        $('.step').hide();
                                        $(`#step-${step}`).show();
                                    }
                                    setTimeout(() => $(messageElement).removeClass('show').fadeOut('slow'), 5000);
                                }

                                $('.alpha-only').on('input', function() {
                                    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                                });

                                $('.number-only').on('input', function() {
                                    this.value = this.value.replace(/[^0-9]/g, '');
                                    if (this.value.length > 13) this.value = this.value.slice(0, 13);
                                    $(this).toggleClass('is-invalid', this.value.length !== 13 && this.value.length > 0);
                                });

                                $('#next-step-1').on('click', function() {
                                    members = [{
                                            name: 'ENT Specialist',
                                            designation: 'Member',
                                            department: 'ENT'
                                        },
                                        {
                                            name: 'Orthopedic Consultant',
                                            designation: 'Member',
                                            department: 'Orthopedics'
                                        },
                                        {
                                            name: 'Secretary NAC',
                                            designation: 'Member',
                                            department: 'Administration'
                                        },
                                        {
                                            name: 'Medical Superintendent',
                                            designation: 'Member',
                                            department: 'Hospital'
                                        },
                                        {
                                            name: 'Pediatrics Consultant',
                                            designation: 'Member',
                                            department: 'Pediatrics'
                                        },
                                        {
                                            name: 'Behavioral Therapist',
                                            designation: 'Member',
                                            department: 'Psychology'
                                        },
                                        {
                                            name: 'Speech Pathologist',
                                            designation: 'Member',
                                            department: 'Speech Therapy'
                                        },
                                        {
                                            name: 'Deputy Director, SW & BM',
                                            designation: 'Member',
                                            department: 'Social Welfare'
                                        }
                                    ];
                                    $('#step-1').hide();
                                    $('#step-2').show();
                                    if (dataGridInstance) {
                                        dataGridInstance.updateDimensions();
                                    }
                                });

                                dataGridInstance = $('#dataGrid').dxDataGrid({
                                    dataSource: approvedApplicants,
                                    keyExpr: 'applicant_id',
                                    paging: {
                                        enabled: true,
                                        pageSize: 10
                                    },
                                    pager: {
                                        showPageSizeSelector: true,
                                        allowedPageSizes: [5, 10, 20],
                                        showInfo: true
                                    },
                                    filterRow: {
                                        visible: true,
                                        applyFilter: 'auto'
                                    },
                                    searchPanel: {
                                        visible: true,
                                        width: 240,
                                        placeholder: "Search..."
                                    },
                                    sorting: {
                                        mode: 'multiple'
                                    },
                                    grouping: {
                                        contextMenuEnabled: true
                                    },
                                    allowColumnReordering: true,
                                    allowColumnResizing: true,
                                    columnMinWidth: 50,
                                    columnAutoWidth: true,
                                    selection: {
                                        mode: 'multiple',
                                        showCheckBoxesMode: 'always',
                                        selectAllMode: 'allPages'
                                    },
                                    onRowPrepared: (e) => {
                                        if (e.rowType === 'data') e.rowElement.css('cursor', 'pointer');
                                    },
                                    onContentReady: (e) => {
                                        $('#total-applicants').text(`(Total Applicants: ${approvedApplicants.length})`);
                                        const items = e.component.getDataSource()?.items() || [];
                                        items.forEach(item => {
                                            const applicantId = item.applicant_id;
                                            // Safely restore dropdown and remarks values if rendered
                                            const statusData = readAssessment(applicantId);
                                            if (statusData) {
                                                const select = $(`select.assessment-status[data-id="${applicantId}"]`);
                                                const remarksInput = $(`textarea.remarks-input[data-id="${applicantId}"]`);
                                                if (select.length && statusData.status) {
                                                    select.val(statusData.status);
                                                }
                                                if (remarksInput.length && statusData.remarks) {
                                                    remarksInput.val(statusData.remarks);
                                                }
                                                const sVal = select.val() || '';
                                                const remarksContainer = remarksInput.closest('.remarks-container');
                                                if (remarksContainer.length) {
                                                    if (sVal.includes('Rejected') || sVal === 'Referred for Therapy') {
                                                        remarksContainer.show();
                                                    } else {
                                                        remarksContainer.hide();
                                                    }
                                                }
                                            }
                                        });
                                    },
                                    onSelectionChanged: (e) => {
                                        applyManualSelection(e);
                                    },
                                    columns: [{
                                            dataField: 'name',
                                            caption: 'Name',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 140
                                        },
                                        {
                                            dataField: 'father_name',
                                            caption: "Father's Name",
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 100
                                        },
                                        {
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 90
                                        },
                                        {
                                            dataField: 'phone',
                                            caption: 'Phone',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 90
                                        },
                                        {
                                            caption: 'District/Tehsil',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 90,
                                            calculateCellValue: (rowData) =>
                                                `${rowData.tehsil_name || 'N/A'}, ${rowData.district_name || 'N/A'}`
                                        },
                                        {
                                            dataField: 'device_name',
                                            caption: 'Type of Device',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 150,
                                            calculateCellValue: (rowData) => rowData.device_name || 'Not Specified'
                                        },
                                        {
                                            dataField: 'pmt_score',
                                            caption: 'PMT Score',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 90,
                                            calculateCellValue: (rowData) =>
                                                rowData.pmt_score !== null && rowData.pmt_score !== undefined && rowData.pmt_score !== ''
                                                    ? Number(rowData.pmt_score).toFixed(2)
                                                    : 'N/A'
                                        },
                                        {
                                            caption: 'Assessment',
                                            alignment: 'center',
                                            cellTemplate: (container, options) => {
                                                const applicantId = options.data.applicant_id;
                                                const storedAssessment = readAssessment(applicantId);
                                                const currentStatus = storedAssessment ?
                                                    storedAssessment.status :
                                                    normalizeAssessmentStatus(options.data.nac_status || 'Accept');
                                                const currentRemarks = storedAssessment ? (storedAssessment.remarks || '') : '';

                                                if (!storedAssessment) {
                                                    writeAssessment(applicantId, currentStatus, currentRemarks);
                                                }

                                                const select = $('<select>')
                                                    .addClass('form-control uniform-input assessment-status')
                                                    .attr('data-id', applicantId)
                                                    .css({
                                                        'width': '100%',
                                                        'min-width': '120px',
                                                        'padding': '6px'
                                                    })
                                                    .append(
                                                        '<option value="Accept">Accept</option>' +
                                                        '<option value="Rejected (Criteria)">Rejected (Due to Criteria)</option>' +
                                                        '<option value="Rejected (Correction)">Rejected (Data Correction required)</option>' +
                                                        '<option value="Referred for Therapy">Referred for Therapy</option>' +
                                                        '<option value="Absent">Absent</option>'
                                                    )
                                                    .val(currentStatus);

                                                const isRejectedOrReferred = (currentStatus && (currentStatus.includes('Rejected') || currentStatus === 'Referred for Therapy'));
                                                const remarksContainer = $('<div>')
                                                    .addClass('remarks-container')
                                                    .css({
                                                        'margin-top': '5px',
                                                        'display': isRejectedOrReferred ? 'block' : 'none'
                                                    });

                                                const placeholderText = currentStatus.includes('Rejected') ? 'Enter rejection reason' :
                                                    (currentStatus === 'Referred for Therapy' ? 'Enter referral remarks' : 'Enter note/reason/remarks');

                                                const remarksInput = $('<textarea>')
                                                    .addClass('form-control uniform-textarea remarks-input')
                                                    .attr('data-id', applicantId)
                                                    .attr('placeholder', placeholderText)
                                                    .css({
                                                        'width': '100%',
                                                        'min-height': '50px',
                                                        'resize': 'vertical'
                                                    })
                                                    .val(currentRemarks);

                                                remarksContainer.append(remarksInput);
                                                container.append(select).append(remarksContainer);

                                                select.on('change', function() {
                                                    const value = $(this).val();
                                                    const appId = $(this).attr('data-id');
                                                    if (value && value.includes('Rejected')) {
                                                        remarksContainer.show();
                                                        remarksInput.attr('placeholder', 'Enter rejection reason');
                                                    } else if (value === 'Referred for Therapy') {
                                                        remarksContainer.show();
                                                        remarksInput.attr('placeholder', 'Enter referral remarks');
                                                    } else {
                                                        remarksContainer.hide();
                                                        remarksInput.val('');
                                                    }

                                                    writeAssessment(appId, value, remarksInput.val() || '');

                                                    // Update selectedApplicants
                                                    const applicantIndex = selectedApplicants.findIndex(app => String(app.id) === String(appId));
                                                    if (applicantIndex !== -1) {
                                                        selectedApplicants[applicantIndex].status = value;
                                                        selectedApplicants[applicantIndex].remarks = remarksInput.val() || '';
                                                    }
                                                });

                                                remarksInput.on('input', function() {
                                                    const appId = $(this).attr('data-id');
                                                    writeAssessment(appId, select.val() || 'Accept', $(this).val());

                                                    // Update selectedApplicants
                                                    const applicantIndex = selectedApplicants.findIndex(app => String(app.id) === String(appId));
                                                    if (applicantIndex !== -1) {
                                                        selectedApplicants[applicantIndex].remarks = $(this).val();
                                                    }
                                                });
                                            },
                                            width: 150
                                        },
                                        {
                                            caption: 'Details',
                                            alignment: 'center',
                                            cellTemplate: function(container, options) {
                                                $('<a>')
                                                    .addClass('btn btn-primary btn-sm view-btn')
                                                    .text('View')
                                                    .attr('href', '{{ route("nac.assessment", "") }}/' + options.data.applicant_id)
                                                    .attr('target', '_blank')
                                                    .appendTo(container);
                                            },
                                            width: 100
                                        }
                                    ],
                                    showBorders: true
                                }).dxDataGrid('instance');

                                ignoreSelectionEvents = true;
                                const initialClear = dataGridInstance.clearSelection();
                                const finishInitialClear = () => {
                                    manualSelectedIds.clear();
                                    selectedApplicants = [];
                                    ignoreSelectionEvents = false;
                                };
                                if (initialClear && typeof initialClear.always === 'function') {
                                    initialClear.always(finishInitialClear);
                                } else {
                                    finishInitialClear();
                                }

                                document.getElementById('dataGrid').addEventListener('mousedown', function(event) {
                                    const target = event.target;
                                    if (target && target.closest && target.closest('.dx-header-row .dx-command-select')) {
                                        selectAllClick = true;
                                    }
                                }, true);

                                $('#prev-step-2').on('click', () => {
                                    $('#step-2').hide();
                                    $('#step-1').show();
                                });

                                $('#next-step-2').on('click', function() {
                                    selectedApplicants = buildApplicantsFromIds(manualSelectedIds);

                                    if (!selectedApplicants || selectedApplicants.length === 0) {
                                        selectedApplicants = [];
                                        showMessage('error', 'Please select at least one applicant to proceed.', 2);
                                        return;
                                    }

                                    const acceptCount = selectedApplicants.filter(a => a.status === 'Accept' || a.status === 'Accepted').length;
                                    const totalRejectCount = selectedApplicants.filter(a => a.status && a.status.includes('Reject')).length;
                                    const referredCount = selectedApplicants.filter(a => a.status && a.status.includes('Referred')).length;
                                    const absentCount = selectedApplicants.filter(a => a.status && (a.status === 'Absent' || a.status.toLowerCase() === 'absent')).length;

                                    $('#accept-count').text(acceptCount);
                                    $('#reject-count').text(totalRejectCount);
                                    $('#referred-count').text(referredCount);
                                    $('#absent-count').text(absentCount);
                                    $('#applicants-input').val(JSON.stringify(selectedApplicants));

                                    $('#step-2').hide();
                                    $('#step-3').show();
                                });

                                $('#prev-step-3').on('click', () => {
                                    $('#step-3').hide();
                                    $('#step-2').show();
                                    $('#applicant-table-container').hide();
                                });

                                function showTable(status) {
                                    const tableContainer = $('#applicant-table-container');
                                    const applicantTable = $('#applicant-details-table');
                                    let filteredApplicants;

                                    if (status === 'Reject') {
                                        filteredApplicants = selectedApplicants.filter(a =>
                                            a.status && a.status.includes('Reject')
                                        );
                                    } else if (status === 'Referred') {
                                        filteredApplicants = selectedApplicants.filter(a => a.status && a.status.includes('Referred'));
                                    } else if (status === 'Absent') {
                                        filteredApplicants = selectedApplicants.filter(a => a.status && (a.status === 'Absent' || a.status.toLowerCase() === 'absent'));
                                    } else {
                                        filteredApplicants = selectedApplicants.filter(a => a.status === 'Accept' || a.status === 'Accepted' || a.status === status);
                                    }

                                    if (tableContainer.is(':visible') && $('.status-tile.active-tile').attr('id') === `${status.toLowerCase()}-tile`) {
                                        tableContainer.hide();
                                        $('.status-tile').removeClass('active-tile');
                                    } else {
                                        $('.status-tile').removeClass('active-tile');
                                        $(`#${status.toLowerCase()}-tile`).addClass('active-tile');
                                        applicantTable.empty();
                                        $('#applicant-note-heading').text(status === 'Accept' ? 'Acceptance Note' : status === 'Reject' ? 'Rejection Reason' : status === 'Referred' ? 'Referral Remarks' : 'Reason for Absence');

                                        if (filteredApplicants.length > 0) {
                                            filteredApplicants.forEach(applicant => {
                                                applicantTable.append(`
                                                    <tr>
                                                        <td>${applicant.name}</td>
                                                        <td>${applicant.father_name}</td>
                                                        <td>${applicant.cnic}</td>
                                                        <td>${applicant.phone}</td>
                                                        <td>${applicant.tehsil_name}</td>
                                                        <td>${applicant.district_name}</td>
                                                        <td>${applicant.status}</td>
                                                        <td>${applicant.remarks || 'N/A'}</td>
                                                    </tr>
                                                `);
                                            });
                                        } else {
                                            applicantTable.append(
                                                `<tr><td colspan="8" class="text-center">No applicants found for ${status === 'Referred' ? 'Referred for Therapy' : status === 'Absent' ? 'Absent' : status}</td></tr>`
                                            );
                                        }
                                        tableContainer.show();
                                    }
                                }

                                $('#accept-tile').on('click', () => showTable('Accept'));
                                $('#reject-tile').on('click', () => showTable('Reject'));
                                $('#referred-tile').on('click', () => showTable('Referred'));
                                $('#absent-tile').on('click', () => showTable('Absent'));

                                $('#step-3-form').on('submit', function(event) {
                                    event.preventDefault();
                                    const form = $(this);
                                    const formData = new FormData(form[0]);
                                    const requiredInputs = form.find('input[required], textarea[required]');
                                    let allFilled = true;

                                    requiredInputs.each(function() {
                                        const $input = $(this);
                                        const id = $input.attr('name') + '-error';
                                        if (!$input.val().trim()) {
                                            allFilled = false;
                                            $input.addClass('is-invalid');
                                            $('#' + id).show();
                                        } else if ($input.hasClass('number-only') && $input.val().length !== 13) {
                                            allFilled = false;
                                            $input.addClass('is-invalid');
                                        } else {
                                            $input.removeClass('is-invalid');
                                            $('#' + id).hide();
                                        }
                                    });

                                    if (!allFilled) {
                                        showMessage('error', 'Please fill out all required fields correctly. CNIC must be 13 digits.', 3);
                                        return;
                                    }

                                    formData.append('applicants', JSON.stringify(selectedApplicants));

                                    $.ajax({
                                        url: form.attr('action'),
                                        method: 'POST',
                                        data: formData,
                                        processData: false,
                                        contentType: false,
                                        beforeSend: resetMessages,
                                        success: (response) => {
                                            if (response.success) {
                                                showMessage('success', response.message || 'Form submitted successfully!', 1);
                                                const grid = $('#dataGrid').dxDataGrid('instance');
                                                const currentData = grid.option('dataSource');
                                                const updatedData = currentData.filter(item => !selectedApplicants
                                                    .some(selected => selected.id === item.applicant_id));
                                                ignoreSelectionEvents = true;
                                                manualSelectedIds.clear();
                                                const cleared = grid.clearSelection();
                                                grid.option('dataSource', updatedData);
                                                const finishClear = () => {
                                                    ignoreSelectionEvents = false;
                                                };
                                                if (cleared && typeof cleared.always === 'function') {
                                                    cleared.always(finishClear);
                                                } else {
                                                    finishClear();
                                                }
                                                selectedApplicants = [];
                                                applicantStatuses = {};
                                                $('#accept-count').text(0);
                                                $('#reject-count').text(0);
                                                $('#referred-count').text(0);
                                                $('#absent-count').text(0);
                                                form[0].reset();
                                            } else {
                                                showMessage('error', response.message || 'Submission failed.', 3);
                                            }
                                        },
                                        error: (xhr) => {
                                            let errorMsg = 'An error occurred.';
                                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                                const errors = xhr.responseJSON.errors;
                                                for (let key in errors) {
                                                    if (key.includes('cnic')) {
                                                        errorMsg = `CNIC error in ${key}: ${errors[key][0]}`;
                                                        break;
                                                    } else {
                                                        errorMsg = errors[key][0];
                                                    }
                                                }
                                            } else {
                                                errorMsg += ' ' + (xhr.responseJSON?.message || 'Unknown error');
                                            }
                                            showMessage('error', errorMsg, 3);
                                        }
                                    });
                                });
                            });
                            </script>

                    </body>
                @endsection
            </div>
        </div>
    </div>
</x-app-layout>
