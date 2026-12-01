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
                    <title>District Welfare Rehabilitation Unit</title>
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
                                            <h2 class="card-title mb-4 text-center" style="font-weight: 600;">
                                                District
                                                Welfare Rehabilitation Unit</h2>

                                            @if (session('error'))
                                            <div class="alert alert-danger">{{ session('error') }}</div>
                                            @endif

                                            <!-- Step 1: Committee Members -->
                                            <div id="step-1" class="step">
                                                <div class="mb-4 p-4 border rounded bg-light shadow-sm">
                                                    <h5 class="text-center mb-3">Committee Members</h5>
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless committee-members-table">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width: 10%;">Sr. No.</th>
                                                                    <th style="width: 60%;">Member</th>
                                                                    <th style="width: 30%;">Designation</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>Deputy Commissioner concerned</td>
                                                                    <td><strong>Chairperson</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2</td>
                                                                    <td>District Head of Labour and Human Resource
                                                                        Department of the Government</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3</td>
                                                                    <td>District Zakat Officer</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4</td>
                                                                    <td>District Head of Special Education
                                                                        Department of
                                                                        the Government</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>5</td>
                                                                    <td>District Manager, Technical and Vocational
                                                                        Training Authority (TEVTA)</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>6</td>
                                                                    <td>One prominent social worker to be nominated
                                                                        by
                                                                        the Chairperson of a Unit</td>
                                                                    <td><strong>Non-Official Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>7</td>
                                                                    <td>District Head of Primary and Secondary
                                                                        Healthcare Department of the Government</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>8</td>
                                                                    <td>Four Persons with Disabilities including at
                                                                        least one each from the persons with visual
                                                                        impairment, hearing impairment, any physical
                                                                        disability and intellectual disability
                                                                        engaged
                                                                        in welfare of persons with disabilities</td>
                                                                    <td><strong>Non-Official Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>9</td>
                                                                    <td>District Head of School Education Department
                                                                        of
                                                                        the Government</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>10</td>
                                                                    <td>One person from amongst the parents of a
                                                                        Person
                                                                        with Disabilities to be nominated by the
                                                                        Chairperson of a Unit</td>
                                                                    <td><strong>Non-Official Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>11</td>
                                                                    <td>District Head of Sports</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>12</td>
                                                                    <td>One representative of the local government
                                                                        to be
                                                                        nominated by the Head of local government at
                                                                        the
                                                                        District concerned</td>
                                                                    <td><strong>Non-Official Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>13</td>
                                                                    <td>District Head of Industries Commerce,
                                                                        Investment
                                                                        and Skills Development Department of the
                                                                        Government</td>
                                                                    <td><strong>Member</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>14</td>
                                                                    <td>District Head of Department</td>
                                                                    <td><strong>Member/Secretary</strong></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-end mt-3">
                                                    <button class="btn bulk-btn" id="next-step-1">Next</button>
                                                </div>
                                            </div>

                                            <!-- Step 2: Applicants Grid -->
                                            <div id="step-2" class="step" style="display: none;">
                                                <h5 class="text-center mb-3">NAC Approved Applicants <span
                                                        id="total-applicants" class="badge badge-secondary"></span>
                                                </h5>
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
                                                                <th>Assessment Note</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="applicant-details-table"></tbody>
                                                    </table>
                                                </div>
                                                <form id="step-3-form" method="POST" action="{{ route('dwru.submit') }}"
                                                    enctype="multipart/form-data">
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

                                                        <h5 class="form-section-title mt-4">DWRU Committee Remarks
                                                        </h5>
                                                        <div class="form-group">
                                                            <textarea name="special_remarks"
                                                                class="form-control uniform-textarea" rows="4"
                                                                placeholder="Special Remarks" required></textarea>
                                                            <small class="text-danger" id="special-remarks-error"
                                                                style="display: none;">Special Remarks is
                                                                required.</small>
                                                        </div>

                                                        <!-- Appeals/Grievances Management Section -->
                                                        <h5 class="form-section-title mt-4">Appeals/Grievances
                                                            Management</h5>
                                                        <div class="form-group">
                                                            <label for="total_appeals_received">Total No. of
                                                                Appeals/Grievances Received from PWDs</label>
                                                            <input type="number" name="total_appeals_received"
                                                                id="total_appeals_received"
                                                                class="form-control uniform-input" min="0" required>
                                                            <small class="text-danger" id="total-appeals-error"
                                                                style="display: none;">Total appeals received is
                                                                required and must be non-negative.</small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="appeals_addressed_referred">Total No. of
                                                                Appeals/Grievances Addressed and Referred</label>
                                                            <input type="number" name="appeals_addressed_referred"
                                                                id="appeals_addressed_referred"
                                                                class="form-control uniform-input" min="0" required>
                                                            <small class="text-danger" id="appeals-addressed-error"
                                                                style="display: none;">Total appeals addressed is
                                                                required and must be non-negative.</small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="appeals_remarks">Remarks</label>
                                                            <textarea name="appeals_remarks" id="appeals_remarks"
                                                                class="form-control uniform-textarea" rows="4"
                                                                placeholder="Remarks on appeals/grievances"></textarea>
                                                            <small class="text-danger" id="appeals-remarks-error"
                                                                style="display: none;">Remarks are
                                                                optional.</small>
                                                        </div>

                                                        <h5 class="form-section-title mt-4">DWRU Minutes of Meeting
                                                            Attachment</h5>
                                                        <div class="form-group">
                                                            <input type="file" name="dwru_minutes_of_meeting"
                                                                class="form-control" accept=".pdf" required>
                                                            <small class="text-danger"
                                                                id="dwru-minutes-of-meeting-error"
                                                                style="display: none;">DWRU Minutes of Meeting file
                                                                is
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
                                                                        <td>District Zakat Officer</td>
                                                                        <td><input type="text" name="zakat_officer_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text" name="zakat_officer_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="zakat_officer_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>District Manager, TEVTA</td>
                                                                        <td><input type="text" name="tevta_manager_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text" name="tevta_manager_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="tevta_manager_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>District Head of Primary and Secondary
                                                                            Healthcare</td>
                                                                        <td><input type="text"
                                                                                name="healthcare_head_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text"
                                                                                name="healthcare_head_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="healthcare_head_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>District Head of School Education</td>
                                                                        <td><input type="text"
                                                                                name="school_education_head_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text"
                                                                                name="school_education_head_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea
                                                                                name="school_education_head_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>District Head of Sports</td>
                                                                        <td><input type="text" name="sports_head_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text" name="sports_head_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="sports_head_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>District Head of Industries Commerce,
                                                                            Investment and Skills Development</td>
                                                                        <td><input type="text"
                                                                                name="industries_head_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text"
                                                                                name="industries_head_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="industries_head_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>District Head of Labour and Human
                                                                            Resource
                                                                        </td>
                                                                        <td><input type="text" name="labour_head_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text" name="labour_head_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="labour_head_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>District Head of Special Education</td>
                                                                        <td><input type="text"
                                                                                name="special_education_head_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text"
                                                                                name="special_education_head_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea
                                                                                name="special_education_head_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Social Worker (Nominated)</td>
                                                                        <td><input type="text" name="social_worker_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text" name="social_worker_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="social_worker_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Parent Representative (Nominated)</td>
                                                                        <td><input type="text" name="parent_rep_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text" name="parent_rep_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="parent_rep_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Local Government Representative</td>
                                                                        <td><input type="text" name="local_gov_rep_name"
                                                                                class="form-control uniform-input alpha-only"
                                                                                placeholder="Name"></td>
                                                                        <td><input type="text" name="local_gov_rep_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123"
                                                                                maxlength="13"></td>
                                                                        <td>
                                                                            <textarea name="local_gov_rep_remark"
                                                                                class="form-control uniform-textarea"
                                                                                rows="2"
                                                                                placeholder="Remark"></textarea>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <small class="text-danger" id="member-table-error"
                                                                style="display: none;">All required fields in the
                                                                table
                                                                must be filled.</small>
                                                        </div>
                                                    </div>
                                                    <div class="row mt greenery text-center">
                                                        <div class="col-md-6">
                                                            <div class="profile-card">
                                                                <h6 class="fw-bold gradient-text">Convener</h6>
                                                                <p class="text-muted">Deputy Commissioner </p>
                                                                <div class="info-box">
                                                                    <label for="chairperson-name"
                                                                        class="input-label">Name:</label>
                                                                    <input type="text" id="chairperson-name"
                                                                        name="chairperson-name"
                                                                        class="form-control uniform-input"
                                                                        placeholder="Enter Name" required>
                                                                    <label for="chairperson-cnic"
                                                                        class="input-label">CNIC:</label>
                                                                    <input type="text" id="chairperson-cnic"
                                                                        name="chairperson-cnic"
                                                                        class="form-control uniform-input number-only"
                                                                        placeholder="1234567890123" maxlength="13"
                                                                        required>
                                                                    <h5 class="form-section-title mt-4">General PWD
                                                                        Suggestions</h5>
                                                                    <div class="form-group">
                                                                        <textarea name="general_pwd_suggestions"
                                                                            class="form-control uniform-textarea"
                                                                            rows="4"
                                                                            placeholder="General PWD Suggestions"
                                                                            required></textarea>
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
                                                                <p class="text-muted">Deputy Diector <br> Social
                                                                    Welfare & Bait-ul-Maal</p>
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
                                                            <button type="button" class="close" data-dismiss="alert"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <div id="error-message"
                                                            class="alert alert-danger alert-dismissible fade"
                                                            role="alert" style="display: none;">
                                                            <span id="error-text"></span>
                                                            <button type="button" class="close" data-dismiss="alert"
                                                                aria-label="Close">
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

                        .committee-members-table {
                            width: 100%;
                            border-collapse: collapse;
                        }

                        .committee-members-table th,
                        .committee-members-table td {
                            padding: 10px 15px;
                            vertical-align: middle;
                            font-size: 14px;
                        }

                        .committee-members-table th {
                            background: linear-gradient(to right, #4a7bcb, #2a498a);
                            color: white;
                            font-weight: 600;
                            text-align: left;
                        }

                        .committee-members-table td:nth-child(1) {
                            text-align: center;
                            /* Center-align serial numbers */
                            font-weight: 500;
                        }

                        .committee-members-table td:nth-child(2) {
                            text-align: left;
                            /* Left-align member names */
                        }

                        .committee-members-table td:nth-child(3) {
                            text-align: right;
                            /* Right-align designations */
                            padding-right: 20px;
                        }

                        .committee-members-table strong {
                            font-weight: 600;
                            color: #2a498a;
                        }
                    </style>

                    <script>
                        $(document).ready(function() {
                                    let members = [];
                                    let selectedApplicants = []; // To store selections, statuses, and remarks persistently
                                    let applicantStatuses = {}; // To store statuses and remarks for each applicant
                                    const approvedApplicants = @json($approvedApplicants);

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
                                                name: 'Deputy Commissioner concerned',
                                                designation: 'Chairperson',
                                                department: 'District Administration'
                                            },
                                            {
                                                name: 'District Head of Labour and Human Resource Department of the Government',
                                                designation: 'Member',
                                                department: 'Labour'
                                            },
                                            {
                                                name: 'District Zakat Officer',
                                                designation: 'Member',
                                                department: 'Zakat'
                                            },
                                            {
                                                name: 'District Head of Special Education Department of the Government',
                                                designation: 'Member',
                                                department: 'Special Education'
                                            },
                                            {
                                                name: 'District Manager, Technical and Vocational Training Authority (TEVTA)',
                                                designation: 'Member',
                                                department: 'TEVTA'
                                            },
                                            {
                                                name: 'One prominent social worker to be nominated by the Chairperson of a Unit',
                                                designation: 'Non-Official Member',
                                                department: 'Social Welfare'
                                            },
                                            {
                                                name: 'District Head of Primary and Secondary Healthcare Department of the Government',
                                                designation: 'Member',
                                                department: 'Healthcare'
                                            },
                                            {
                                                name: 'Four Persons with Disabilities',
                                                designation: 'Non-Official Member',
                                                department: 'Disability Welfare'
                                            },
                                            {
                                                name: 'District Head of School Education Department of the Government',
                                                designation: 'Member',
                                                department: 'School Education'
                                            },
                                            {
                                                name: 'One person from amongst the parents of a Person with Disabilities to be nominated by the Chairperson of a Unit',
                                                designation: 'Non-Official Member',
                                                department: 'Parent Representative'
                                            },
                                            {
                                                name: 'District Head of Sports',
                                                designation: 'Member',
                                                department: 'Sports'
                                            },
                                            {
                                                name: 'One representative of the local government to be nominated by the Head of local government at the District concerned',
                                                designation: 'Non-Official Member',
                                                department: 'Local Government'
                                            },
                                            {
                                                name: 'District Head of Industries Commerce, Investment and Skills Development Department of the Government',
                                                designation: 'Member',
                                                department: 'Industries'
                                            },
                                            {
                                                name: 'District Head of Department',
                                                designation: 'Member/Secretary',
                                                department: 'Social Welfare'
                                            }
                                        ];
                                        $('#step-1').hide();
                                        $('#step-2').show();
                                    });

                                    const dataGrid = $('#dataGrid').dxDataGrid({
                                        dataSource: approvedApplicants,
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
                                            showCheckBoxesMode: 'always'
                                        },
                                        onRowPrepared: (e) => {
                                            if (e.rowType === 'data') e.rowElement.css('cursor', 'pointer');
                                        },
                                        onContentReady: (e) => {
                                            $('#total-applicants').text(`(Total Applicants: ${approvedApplicants.length})`);
                                            const keys = e.component.getDataSource().items();
                                            keys.forEach(item => {
                                                const applicantId = item.applicant_id;
                                                if (selectedApplicants.some(app => app.id === applicantId)) {
                                                    e.component.selectRows([item], true);
                                                }
                                                const statusData = applicantStatuses[applicantId] || {};
                                                const select = $(`select.assessment-status[data-id="${applicantId}"]`);
                                                const remarksInput = $(
                                                    `textarea.remarks-input[data-id="${applicantId}"]`);
                                                if (statusData.status) {
                                                    select.val(statusData.status);
                                                }
                                                if (statusData.remarks) {
                                                    remarksInput.val(statusData.remarks);
                                                }
                                                const remarksContainer = remarksInput.closest('.remarks-container');
                                                if (select.val() && select.val().includes('Rejected')) {
                                                    remarksContainer.show();
                                                } else {
                                                    remarksContainer.hide();
                                                }
                                            });
                                        },
                                        onSelectionChanged: (e) => {
                                            const selectedRows = e.component.getSelectedRowsData();
                                            const deselectedRows = e.deselectedRowsData || [];
                                            selectedRows.forEach(row => {
                                                if (!selectedApplicants.some(app => app.id === row.applicant_id)) {
                                                    selectedApplicants.push({
                                                        id: row.applicant_id,
                                                        name: row.name,
                                                        father_name: row.father_name || 'N/A',
                                                        cnic: row.cnic,
                                                        phone: row.phone,
                                                        district_name: row.district_name,
                                                        tehsil_name: row.tehsil_name,
                                                        status: applicantStatuses[row.applicant_id]?.status ||
                                                            'Accept',
                                                        remarks: applicantStatuses[row.applicant_id]?.remarks ||
                                                            ''
                                                    });
                                                }
                                            });
                                            deselectedRows.forEach(row => {
                                                selectedApplicants = selectedApplicants.filter(app => app.id !== row
                                                    .applicant_id);
                                            });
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
                                                    const select = $('<select>')
                                                        .addClass('form-control uniform-input assessment-status')
                                                        .attr('data-id', options.data.applicant_id)
                                                        .css({
                                                            'width': '100%',
                                                            'min-width': '120px',
                                                            'padding': '6px'
                                                        })
                                                        .append(
                                                            '<option value="Accept">Accept</option>' +
                                                            '<option value="Rejected (Criteria)">Rejected (Due to Criteria)</option>' +
                                                            '<option value="Rejected (Correction)">Rejected (Data Correction required)</option>' +
                                                            '<option value="Absent">Absent</option>'
                                                        )
                                                        .val(applicantStatuses[options.data.applicant_id]?.status || options
                                                            .data.dwru_status || 'Accept');

                                                    const remarksContainer = $('<div>')
                                                        .addClass('remarks-container')
                                                        .css({
                                                            'margin-top': '5px',
                                                            'display': 'none'
                                                        });

                                                    const remarksInput = $('<textarea>')
                                                        .addClass('form-control uniform-textarea remarks-input')
                                                        .attr('data-id', options.data.applicant_id)
                                                        .attr('placeholder', 'Enter note/reason/remarks')
                                                        .css({
                                                            'width': '100%',
                                                            'min-height': '50px',
                                                            'resize': 'vertical'
                                                        })
                                                        .val(applicantStatuses[options.data.applicant_id]?.remarks || '');

                                                    remarksContainer.append(remarksInput);
                                                    container.append(select).append(remarksContainer);

                                                    if (select.val().includes('Rejected')) {
                                                        remarksContainer.show();
                                                        remarksInput.attr('placeholder', 'Enter rejection reason');
                                                    } else {
                                                        remarksContainer.hide();
                                                        remarksInput.val('');
                                                    }

                                                    select.on('change', function() {
                                                        const value = $(this).val();
                                                        const applicantId = $(this).attr('data-id');
                                                        if (value.includes('Rejected')) {
                                                            remarksContainer.show();
                                                            remarksInput.attr('placeholder',
                                                                'Enter rejection reason');
                                                        } else {
                                                            remarksContainer.hide();
                                                            remarksInput.val('');
                                                        }
                                                        applicantStatuses[applicantId] = {
                                                            status: value,
                                                            remarks: remarksInput.val() || ''
                                                        };
                                                        const applicantIndex = selectedApplicants.findIndex(app =>
                                                            app.id === applicantId);
                                                        if (applicantIndex !== -1) {
                                                            selectedApplicants[applicantIndex].status = value;
                                                            selectedApplicants[applicantIndex].remarks =
                                                                remarksInput.val() || '';
                                                        }
                                                    });

                                                    remarksInput.on('input', function() {
                                                        const applicantId = $(this).attr('data-id');
                                                        applicantStatuses[applicantId].remarks = $(this).val();
                                                        const applicantIndex = selectedApplicants.findIndex(app =>
                                                            app.id === applicantId);
                                                        if (applicantIndex !== -1) {
                                                            selectedApplicants[applicantIndex].remarks = $(this)
                                                                .val();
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
                                                        .attr('href', '{{ route('dwru.assessment', '') }}/' + options.data
                                                            .applicant_id)
                                                        .attr('target', '_blank')
                                                        .appendTo(container);
                                                },
                                                width: 100
                                            }
                                        ],
                                        showBorders: true
                                    }).dxDataGrid('instance');

                                    $('#prev-step-2').on('click', () => {
                                        $('#step-2').hide();
                                        $('#step-1').show();
                                    });

                                    $('#next-step-2').on('click', function() {
                                        if (selectedApplicants.length === 0) {
                                            showMessage('error', 'Please select at least one applicant to proceed.', 2);
                                            return;
                                        }

                                        selectedApplicants.forEach(applicant => {
                                            const applicantId = applicant.id;
                                            const statusData = applicantStatuses[applicantId] || {};
                                            applicant.status = statusData.status || 'Accept';
                                            applicant.remarks = statusData.remarks || '';
                                        });

                                        const acceptCount = selectedApplicants.filter(a => a.status === 'Accept').length;
                                        const rejectCriteriaCount = selectedApplicants.filter(a => a.status ===
                                            'Rejected (Criteria)').length;
                                        const rejectCorrectionCount = selectedApplicants.filter(a => a.status ===
                                            'Rejected (Correction)').length;
                                        const totalRejectCount = rejectCriteriaCount + rejectCorrectionCount;
                                        const referredCount = selectedApplicants.filter(a => a.status === 'Referred for Therapy')
                                            .length;
                                        const absentCount = selectedApplicants.filter(a => a.status === 'Absent').length;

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
                                            filteredApplicants = selectedApplicants.filter(a => a.status === 'Rejected (Criteria)' || a
                                                .status === 'Rejected (Correction)');
                                        } else if (status === 'Referred') {
                                            filteredApplicants = selectedApplicants.filter(a => a.status === 'Referred for Therapy');
                                        } else if (status === 'Absent') {
                                            filteredApplicants = selectedApplicants.filter(a => a.status === 'Absent');
                                        } else {
                                            filteredApplicants = selectedApplicants.filter(a => a.status === status);
                                        }

                                        if (tableContainer.is(':visible') && $('.status-tile.active-tile').attr('id') ===
                                            `${status.toLowerCase()}-tile`) {
                                            tableContainer.hide();
                                            $('.status-tile').removeClass('active-tile');
                                        } else {
                                            $('.status-tile').removeClass('active-tile');
                                            $(`#${status.toLowerCase()}-tile`).addClass('active-tile');
                                            applicantTable.empty();

                                            applicantTable.append(`
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Father's Name</th>
                                                    <th>CNIC</th>
                                                    <th>Phone</th>
                                                    <th>Tehsil</th>
                                                    <th>District</th>
                                                    <th>Assessment Status</th>
                                                    <th>${status === 'Accept' ? 'Acceptance Note' : status === 'Reject' ? 'Rejection Reason' : status === 'Referred' ? 'Referral Remarks' : 'Reason for Absence'}</th>
                                                </tr>
                                            `);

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
                                            } else if ($input.attr('type') === 'number' && $input.val() < 0) {
                                                allFilled = false;
                                                $input.addClass('is-invalid');
                                                $('#' + id).text('Value must be non-negative.').show();
                                            } else if ($input.hasClass('number-only') && $input.val().length !== 13) {
                                                allFilled = false;
                                                $input.addClass('is-invalid');
                                            } else {
                                                $input.removeClass('is-invalid');
                                                $('#' + id).hide();
                                            }
                                        });

                                        if (!allFilled) {
                                            showMessage('error',
                                                'Please fill out all required fields correctly. CNIC must be 13 digits.', 3);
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
                                                    showMessage('success', response.message ||
                                                        'Form submitted successfully!', 1);
                                                    const dataGridInstance = $('#dataGrid').dxDataGrid('instance');
                                                    const currentData = dataGridInstance.option('dataSource');
                                                    const updatedData = currentData.filter(item => !selectedApplicants
                                                        .some(selected => selected.id === item.applicant_id));
                                                    dataGridInstance.option('dataSource', updatedData);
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