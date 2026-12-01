<x-app-layout>
    <x-slot name="header">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')

                    <head>
                        <meta charset="UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <title>Technical Committee (TC)</title>
                        <link rel="stylesheet"
                            href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
                        <link rel="stylesheet" href="/css/style1.css">
                    </head>

                    <body>
                        <div class="app-layout-container d-flex flex-column min-vh-100">
                            <div class="main-content flex-grow-1" style="margin: 20px">
                                @php
                                    $ddType = isset($type) ? $type : request('type', 'general');
                                    $isMkb = $ddType === 'mkb';
                                @endphp

                                {{-- Case Switch Buttons --}}
                                <div class="row justify-content-center mb-4">
                                    <div class="col-md-6">
                                        <div class="card" style="margin: 0 15px;">
                                            <div class="card-body text-center" style="padding: 20px;">
                                                <div class="btn-group w-100" role="group">
                                                    <a href="{{ route('tech.committee', ['type' => 'general']) }}" 
                                                       class="btn {{ !$isMkb ? 'btn-primary' : 'btn-outline-primary' }} btn-lg w-50">
                                                        <i class="fas fa-layer-group mr-2"></i> General Cases
                                                    </a>
                                                    <a href="{{ route('tech.committee', ['type' => 'mkb']) }}" 
                                                       class="btn {{ $isMkb ? 'btn-warning' : 'btn-outline-warning' }} btn-lg w-50">
                                                        <i class="fas fa-wheelchair mr-2"></i> MKB Cases
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row custom-row justify-content-center align-items-center" style="width: 100%;">
                                    <div class="col-md-12">
                                        <div class="card" style="margin: 0 15px;">
                                            <div class="card-body" style="padding: 20px;">
                                                <h2 class="card-title mb-4 text-center" style="font-weight: 600;">
                                                    Technical Committee (TC)
                                                    @if($isMkb)
                                                        <span class="badge badge-warning ml-3" style="font-size: 0.8rem;">MKB Cases</span>
                                                    @else
                                                        <span class="badge badge-info ml-3" style="font-size: 0.8rem;">General Cases</span>
                                                    @endif
                                                </h2>

                                                @if (session('error'))
                                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                                @endif

                                                <!-- Committee Members -->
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
                                                                        <td>DGSW&BM Punjab</td>
                                                                        <td><strong>Convener</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>2</td>
                                                                        <td>Professor Dr. Faisal Masood, Professor of
                                                                            Orthopedic, KEU, Mayo Hospital Lhr</td>
                                                                        <td><strong>Member</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>3</td>
                                                                        <td>Professor Muhammad Iqbal, Professor of
                                                                            Orthopedic Surgery, KEU, Mayo Hospital Lhr</td>
                                                                        <td><strong>Member</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>4</td>
                                                                        <td>Dr. Wajahat Kamal, Assistant Professor
                                                                            Orthopedic, Mayo Hospital Lhr</td>
                                                                        <td><strong>Member</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>5</td>
                                                                        <td>Professor Dr. Khalid Mehmood, Ex-Chief ENT, Mayo
                                                                            Hospital Lhr</td>
                                                                        <td><strong>Member</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>6</td>
                                                                        <td>Dr. Imran Saeed, Professor of Paediatrics ENT,
                                                                            CH&UCHS, Lhr</td>
                                                                        <td><strong>Member</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>7</td>
                                                                        <td>Dr. Rabia Zaman, Assistant Professor of ENT,
                                                                            FJMU/Sir Ganga Ram Hospital, Lhr</td>
                                                                        <td><strong>Member</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>8</td>
                                                                        <td>Ms. Amna Asghra, Audiologist, Sir Ganga Ram
                                                                            Hospital, Lahore</td>
                                                                        <td><strong>Member</strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>9</td>
                                                                        <td>Director (CRPD) SW&BM, Punjab</td>
                                                                        <td><strong>Secretary</strong></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-end mt-3">
                                                        <button class="btn bulk-btn" id="next-step-1">Next</button>
                                                    </div>
                                                </div>

                                                <!-- Form for Remarks and Grievances -->
                                                <div id="step-2" class="step" style="display: none;">
                                                    <form id="tech-committee-form" method="POST"
                                                        action="{{ route('tech.submit') }}">
                                                        @csrf
                                                        <input type="hidden" name="type" value="{{ $ddType }}">
                                                        
                                                        <div class="mt-4">
                                                            <div class="row">
                                                                <div class="col-md-4 offset-md-8">
                                                                    <h5 class="form-section-title">Meeting Date</h5>
                                                                    <div class="form-group">
                                                                        <input type="date" name="tech_meeting_date"
                                                                            class="form-control uniform-input" required>
                                                                        <small class="text-danger"
                                                                            id="tech-meeting-date-error"
                                                                            style="display: none;">Meeting Date is
                                                                            required.</small>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h5 class="form-section-title mt-4">TC Committee Remarks</h5>
                                                            <div class="form-group">
                                                                <textarea name="tech_special_remarks" class="form-control uniform-textarea" rows="4" placeholder="Special Remarks"
                                                                    required></textarea>
                                                                <small class="text-danger" id="tech-special-remarks-error"
                                                                    style="display: none;">Special Remarks is
                                                                    required.</small>
                                                            </div>

                                                            <!-- Grievances Management Section -->
                                                            <h5 class="form-section-title mt-4">Grievances Management</h5>
                                                            <div class="form-group">
                                                                <label for="tech_grievances_received">Total No. of
                                                                    Grievances Received</label>
                                                                <input type="number" name="tech_grievances_received"
                                                                    id="tech_grievances_received"
                                                                    class="form-control uniform-input" min="0"
                                                                    required>
                                                                <small class="text-danger"
                                                                    id="tech-grievances-received-error"
                                                                    style="display: none;">Total grievances received is
                                                                    required and must be non-negative.</small>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="tech_grievances_addressed">Total No. of
                                                                    Grievances Addressed</label>
                                                                <input type="number" name="tech_grievances_addressed"
                                                                    id="tech_grievances_addressed"
                                                                    class="form-control uniform-input" min="0"
                                                                    required>
                                                                <small class="text-danger"
                                                                    id="tech-grievances-addressed-error"
                                                                    style="display: none;">Total grievances addressed is
                                                                    required and must be non-negative.</small>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="tech_grievances_remarks">Remarks</label>
                                                                <textarea name="tech_grievances_remarks" id="tech_grievances_remarks" class="form-control uniform-textarea"
                                                                    rows="4" placeholder="Remarks on grievances"></textarea>
                                                                <small class="text-danger"
                                                                    id="tech-grievances-remarks-error"
                                                                    style="display: none;">Remarks are optional.</small>
                                                            </div>


                                                            <!-- Member Reviews -->
                                                            <h5 class="form-section-title mt-4">Member Reviews</h5>
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered uniform-table">
                                                                    <thead
                                                                        style="background: linear-gradient(to right, #4a7bcb, #2a498a); color: white;">
                                                                        <tr>
                                                                            <th>Member</th>
                                                                            <th>CNIC</th>
                                                                            <th>Remark</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>Professor Dr. Faisal Masood</td>
                                                                            <td><input type="text"
                                                                                    name="ortho_prof_faisal_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                            <td>
                                                                                <textarea name="ortho_prof_faisal_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                             </td>
                                                                         </tr>
                                                                         <tr>
                                                                             <td>Professor Muhammad Iqbal</td>
                                                                             <td><input type="text"
                                                                                    name="ortho_prof_iqbal_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                             <td>
                                                                                <textarea name="ortho_prof_iqbal_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                             </td>
                                                                         </tr>
                                                                         <tr>
                                                                             <td>Dr. Wajahat Kamal</td>
                                                                             <td><input type="text"
                                                                                    name="ortho_asst_wajahat_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                             <td>
                                                                                <textarea name="ortho_asst_wajahat_remark" class="form-control uniform-textarea" rows="2"
                                                                                    placeholder="Remark"></textarea>
                                                                             </td>
                                                                         </tr>
                                                                         <tr>
                                                                             <td>Professor Dr. Khalid Mehmood</td>
                                                                             <td><input type="text"
                                                                                    name="ent_prof_khalid_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                             <td>
                                                                                <textarea name="ent_prof_khalid_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                             </td>
                                                                         </tr>
                                                                         <tr>
                                                                             <td>Dr. Imran Saeed</td>
                                                                             <td><input type="text"
                                                                                    name="ent_paed_imran_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                             <td>
                                                                                <textarea name="ent_paed_imran_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                             </td>
                                                                         </tr>
                                                                         <tr>
                                                                             <td>Dr. Rabia Zaman</td>
                                                                             <td><input type="text"
                                                                                    name="ent_asst_rabia_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                             <td>
                                                                                <textarea name="ent_asst_rabia_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                             </td>
                                                                         </tr>
                                                                         <tr>
                                                                             <td>Ms. Amna Asghra</td>
                                                                             <td><input type="text"
                                                                                    name="audiologist_amna_cnic"
                                                                                    class="form-control uniform-input number-only"
                                                                                    placeholder="1234567890123"
                                                                                    maxlength="13"></td>
                                                                             <td>
                                                                                <textarea name="audiologist_amna_remark" class="form-control uniform-textarea" rows="2" placeholder="Remark"></textarea>
                                                                             </td>
                                                                         </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <!-- Convener and Secretary -->
                                                            <div class="row mt-4 text-center">
                                                                <div class="col-md-6">
                                                                    <div class="profile-card">
                                                                        <h6 class="fw-bold gradient-text">Convener</h6>
                                                                        <p class="text-muted">Director General Social
                                                                            Welfare & Bait-ul-Maal</p>
                                                                        <div class="info-box">
                                                                            <label for="convener-name"
                                                                                class="input-label">Name:</label>
                                                                            <input type="text" id="convener-name"
                                                                                name="convener_name"
                                                                                class="form-control uniform-input"
                                                                                placeholder="Enter Name" required>
                                                                            <label for="convener-cnic"
                                                                                class="input-label">CNIC:</label>
                                                                            <input type="text" id="convener-cnic"
                                                                                name="convener_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123" maxlength="13"
                                                                                required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="profile-card">
                                                                        <h6 class="fw-bold gradient-text">Secretary</h6>
                                                                        <p class="text-muted">Director (CRPD) Social
                                                                            Welfare & Bait-ul-Maal, Punjab</p>
                                                                        <div class="info-box">
                                                                            <label for="secretary-name"
                                                                                class="input-label">Name:</label>
                                                                            <input type="text" id="secretary-name"
                                                                                name="secretary_name"
                                                                                class="form-control uniform-input"
                                                                                placeholder="Enter Name" required>
                                                                            <label for="secretary-cnic"
                                                                                class="input-label">CNIC:</label>
                                                                            <input type="text" id="secretary-cnic"
                                                                                name="secretary_cnic"
                                                                                class="form-control uniform-input number-only"
                                                                                placeholder="1234567890123" maxlength="13"
                                                                                required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex justify-content-between mt-4">
                                                                <button type="button" class="btn bulk-btn"
                                                                    id="prev-step-2">Previous</button>
                                                                <button type="submit"
                                                                    class="btn bulk-btn">Submit</button>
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
                            /* Reuse styles from your DWRU Blade */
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
                                font-weight: 500;
                            }

                            .committee-members-table td:nth-child(2) {
                                text-align: left;
                            }

                            .committee-members-table td:nth-child(3) {
                                text-align: right;
                                padding-right: 20px;
                            }

                            .committee-members-table strong {
                                font-weight: 600;
                                color: #2a498a;
                            }

                            /* Case Switch Buttons */
                            .btn-group .btn {
                                padding: 12px 30px;
                                font-size: 1.1rem;
                                border-radius: 30px;
                                margin: 0 5px;
                            }

                            .btn-outline-primary {
                                border: 2px solid #0E3E65;
                                color: #0E3E65;
                                background: white;
                            }

                            .btn-outline-primary:hover {
                                background: #0E3E65;
                                color: white;
                            }

                            .btn-outline-warning {
                                border: 2px solid #ffc107;
                                color: #856404;
                                background: white;
                            }

                            .btn-outline-warning:hover {
                                background: #ffc107;
                                color: #856404;
                            }

                            .btn-warning {
                                background: linear-gradient(135deg, #ffb02e 0%, #ff8a00 100%);
                                border: none;
                                color: #1f1f1f;
                            }

                            .btn-primary {
                                background: linear-gradient(135deg, #2b7fff 0%, #1f4fbf 100%);
                                border: none;
                                color: white;
                            }
                        </style>

                        <script>
                            $(document).ready(function() {
                                $('.alpha-only').on('input', function() {
                                    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                                });

                                $('.number-only').on('input', function() {
                                    this.value = this.value.replace(/[^0-9]/g, '');
                                    if (this.value.length > 13) this.value = this.value.slice(0, 13);
                                    $(this).toggleClass('is-invalid', this.value.length !== 13 && this.value.length > 0);
                                });

                                $('#next-step-1').on('click', function() {
                                    $('#step-1').hide();
                                    $('#step-2').show();
                                });

                                $('#prev-step-2').on('click', function() {
                                    $('#step-2').hide();
                                    $('#step-1').show();
                                });

                                $('#tech-committee-form').on('submit', function(event) {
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
                                        alert('Please fill out all required fields correctly. CNIC must be 13 digits.');
                                        return;
                                    }

                                    $.ajax({
                                        url: form.attr('action'),
                                        method: 'POST',
                                        data: formData,
                                        processData: false,
                                        contentType: false,
                                        success: (response) => {
                                            if (response.success) {
                                                alert(response.message || 'Form submitted successfully!');
                                                form[0].reset();
                                                $('#step-2').hide();
                                                $('#step-1').show();
                                            } else {
                                                alert(response.message || 'Submission failed.');
                                            }
                                        },
                                        error: (xhr) => {
                                            let errorMsg = 'An error occurred.';
                                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                                const errors = xhr.responseJSON.errors;
                                                errorMsg = Object.values(errors)[0][0];
                                            }
                                            alert(errorMsg);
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