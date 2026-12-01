@extends('campofficer.adwcnavbar')

@section('content')
    <body>
        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <style>
            .btn-primary {
                background-color: #388098;
                color: white;
            }
            .btn-primary:hover {
                background-color: #388098;
                color: white;
            }
            #heading {
                font-weight: bold;
            }
            
        </style>
 <!-- partial:index.partial.html -->
        <div class="container-fluid">
            <div id="loader-wrapper" class="loader-wrapper">
                <div class="loader"></div>
            </div>
            <div class="row justify-content-center" id="content-container-verification">
                <div class="col-11 col-sm-10 col-md-10 col-lg-6 col-xl-5 text-center mt-3 mb-2">
                    <div id="formCard" class="cardss mt-3 mb-3">
                        <h2 id="heading">Verification Form</h2>

                        <form action="{{ route('campofficer.adwcassessmentform', $id) }}" id="msform" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                            </div> <br>
                            <!-- fieldsets -->
                            <fieldset data-step="1">

                                <div class="container">
                                    <!-- Applicant Picture -->
                                    <div class="row">
                                        <div class="col">
                                            @if ($errors->any())
                                                <div class="alert alert-danger">
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                      @if(isset($user->applicant_pic))
                                          
                                
                                    <input type="hidden" name= "applicant_pic" value= "{{ $user->applicant_pic }}" />
                                     @endif
                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <label class="fieldlabels">Applicant Picture:
                                                <span> * </span>
                                            </label>
                                            <input type="file" id="applicant_pic" name="applicant_pic" accept="image/*" 
                                            onchange="previewImage(this)" style="margin-bottom: 0px" 
                                            {{ $user && $user->applicant_pic ? '' : 'required' }} />

                                            <span style="color: rgb(88, 88, 88); font-size: 12px; padding-top:-16px;">Attach
                                                your current image</span>
                                            <div class="row ml-1 mt-2 errorRow">
                                                <span id="imageError"></span>
                                            </div>
                                            @if(isset($user->applicant_pic))
                                            <img id="imagePreview" src="{{ asset('upload/AD/image/' . $user->applicant_pic) }}" alt="Applicant Picture Preview" style="max-width: 100%; height: auto;" />
                                        @endif
                                        
                                        </div>
                                    </div>
                                    <script>
                                        function previewImage(input) {
                                            const preview = document.getElementById('imagePreview');
                                            const file = input.files[0];

                                            if (file) {
                                                const reader = new FileReader();
                                                reader.onload = function(e) {
                                                    preview.src = e.target.result;
                                                    preview.style.display = 'block';
                                                };
                                                reader.readAsDataURL(file);
                                            } else {
                                                preview.src = '#';
                                                preview.style.display = 'none';
                                            }
                                        }
                                    </script>

                                   <!-- Certificate Number -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="fieldlabels">Certificate Number:
                                                <span> * </span>
                                            </label>
                                            <input type="text" id="certificate_number" name="certificate_number" style="margin-bottom: 0px" required
                                                value="{{ old('certificate_number', $user->pcrdp_no ?? '') }}" />
                                            <span style="color: rgb(88, 88, 88); font-size: 12px; padding-top:-16px;">Enter your certificate number</span>

                                            <!-- Conditional certificate link -->
                                            @if (isset($user->pcrdp_no))
                                                <div class="mt-2">
                                                    <a href="https://dpmis.punjab.gov.pk/{{ $user->pcrdp_no }}" target="_blank">
                                                        View your certificate
                                                    </a>
                                                </div>
                                            @endif

                                            <div class="row ml-1 mt-2 errorRow">
                                                <span id="certificateError"></span>
                                            </div>
                                        </div>
                                    </div>

                                <input type="hidden" name= "user_id" value= "{{ $user->id }}" />

                                <div class="form-cardss">
                                    <div class="row ">
                                        <div class="col-md-12">
                                            <label class="fieldlabels">Full Name:
                                                <span>*<span>
                                            </label>
                                            <input type="text" id="fullName" name="name"
                                                value="{{ old('name', $user->name) }}" placeholder="Enter Your Full Name">

                                            <div class="row ml-1  errorRow">
                                                <span id="fullNameError"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <label class="fieldlabels">CNIC: <span> * <span></label>
                                    <input type="text" name="cnic" id="cnic"
                                        value="{{ old('cnic', $user->cnic) }}"
                                        placeholder="Enter CNIC Number Without Dashes" class="form-control" maxlength="13"
                                        required>
                                    <div class="row ml-1  errorRow">
                                        <span id="cnicError"></span>
                                    </div>

                                    <label class="fieldlabels">CNIC Issue Date: <span> * <span></label>
                                    <input type="date" name="cnic_issue_date" id="cnic_issue_date" class="form-control"
                                        required>
                                    <div class="row ml-1 errorRow">
                                        <span id="issueDateError"></span>
                                    </div>

                                    <script>
                                        document.getElementById('cnic').addEventListener('input', function() {
                                            // Allow only numbers (digits 0-9)
                                            this.value = this.value.replace(/[^0-9]/g, '');
                                        });
                                    </script>


                                    <label class="fieldlabels">Phone No: <span> * <span></label>
                                    <input type="number" name="phone" id="contact" class="form-control"
                                        placeholder="Enter contact number" maxlength="11"
                                        value="{{ old('phone', $user->phone) }}" required>
                                    <div class="row ml-1  errorRow">
                                        <span id="phoneError"></span>
                                    </div>

                                    <label class="fieldlabels">Permanent Address:
                                        <span> * <span>
                                    </label>
                                    <input type="text" id="permanentAddress" name="permanent_address"
                                        value="{{ old('permanent_address', $user->permanent_address) }}"
                                        class="form-control" placeholder="Enter Permanent Address">
                                    <div class="row ml-1  errorRow">
                                        <span id="permanentAddressError"></span>
                                    </div>

                                    <label class="fieldlabels">Postal Address:
                                        <span> * <span>
                                    </label>
                                    <input type="text" id="residentialAddress" name="residential_address"
                                        value="{{ old('residential_address', $user->residential_address) }}"
                                        class="form-control" placeholder="Enter Postal Address">
                                    <div class="row ml-1  errorRow">
                                        <span id="residentialAddressError"></span>
                                    </div>

                                    <div class="row">
                                        <!-- Weight Field -->
                                        <div class="col-md-6">
                                            <label class="fieldlabels">Weight:
                                                <span> * </span>
                                            </label>
                                            <input type="number" id="weight" name="weight" class="form-control"
                                                value="{{ old('height', $user->height) }}"
                                                placeholder="Enter Weight (kg)" required>
                                            <div class="row ml-1 errorRow">
                                                <span id="weightError"></span>
                                            </div>
                                        </div>

                                        <!-- Height Field -->
                                        <div class="col-md-6">
                                            <label class="fieldlabels">Height:
                                                <span> * </span>
                                            </label>
                                            <input type="number" id="height" name="height" class="form-control"
                                                value="{{ old('weight', $user->weight) }}"
                                                placeholder="Enter Height (cm)" required>
                                            <div class="row ml-1 errorRow">
                                                <span id="heightError"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Radio Buttons for Accept and Reject -->
                                   <!-- Radio Buttons for Accept and Reject -->
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label class="fieldlabels">Status:
                                                <span> * </span>
                                            </label>
                                            <div class="form-check form-check-inline mr-4">
                                                <input type="radio" id="accept" name="status" value="Yes" class="form-check-input" required>
                                                <label for="accept" class="form-check-label">Accept</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input type="radio" id="reject" name="status" value="No" class="form-check-input" required>
                                                <label for="reject" class="form-check-label">Reject</label>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Guardian Selection -->
                                    <label class="fieldlabels">Want to add Guardian? <span>*</span></label>
                                    <select name="eligibility" id="eligibility" class="form-control" required>
                                        <option value="">Select </option>
                                        <option value="eligible">Yes</option>
                                        <option value="not_eligible">No</option>
                                    </select>
                                    <div class="row ml-1 errorRow">
                                        <span id="eligibilityError"></span>
                                    </div>
                                </div>
                                <!-- Guardian Details Section -->
                                <div id="guardianDetails" style="display: none; margin-top: 20px;">

                                    <label class="fieldlabels">Guardian Full Name: <span>*</span></label>
                                    <input type="text" name="guardian_name" id="guardian_name"
                                        placeholder="Enter Guardian's Full Name" class="form-control">
                                    <div class="row ml-1 errorRow">
                                        <span id="guardianNameError"></span>
                                    </div>

                                    <label class="fieldlabels"> CNIC: <span>*</span></label>
                                    <input type="text" name="guardian_cnic" id="guardian_cnic"
                                        placeholder="Enter Guardian's CNIC" class="form-control" maxlength="13">
                                    <div class="row ml-1 errorRow">
                                        <span id="guardianCnicError"></span>
                                    </div>

                                    <label class="fieldlabels"> CNIC Issue Date: <span>*</span></label>
                                    <input type="date" name="guardian_cnic_issue_date" id="guardian_cnic_issue_date"
                                        class="form-control">
                                    <div class="row ml-1 errorRow">
                                        <span id="guardianIssueDateError"></span>
                                    </div>

                                    <label class="fieldlabels">Phone No: <span>*</span></label>
                                    <input type="number" name="guardian_phone" id="guardian_phone" class="form-control"
                                        placeholder="Enter Guardian's Phone Number" maxlength="11">
                                    <div class="row ml-1 errorRow">
                                        <span id="guardianPhoneError"></span>
                                    </div>

                                    @php
                                        $districts = DB::connection('mysql11')->table('districts')->get();
                                    @endphp

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="fieldlabels">District: <span>*</span></label>
                                            <select class="form-control" id="district" name="district">
                                                <option value="">Select District</option>
                                                @foreach ($districts as $district)
                                                    <option value="{{ $district->id }}">
                                                        {{ $district->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="row ml-1">
                                                <span id="districtError"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="fieldlabels">Tehsil: <span>*</span></label>
                                            <select class="form-control" id="tehsil" name="tehsil">
                                                <option value="">Select Tehsil</option>
                                            </select>
                                            <div class="row ml-1">
                                                <span id="tehsilError"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row ml-1 errorRow">
                                        <span id="guardianTehsilError"></span>
                                    </div>
                                </div>

                                <input type="submit" class="btn btn-primary w-100" style="margin-top: 40px;"
                                    value="Submit">

                        </form>
                        </fieldset>

                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('eligibility').addEventListener('change', function() {
                    var guardianDetails = document.getElementById('guardianDetails');
                    if (this.value === 'eligible') {
                        guardianDetails.style.display = 'block'; // Show the guardian details section
                    } else {
                        guardianDetails.style.display = 'none'; // Hide the guardian details section
                    }
                });
            });
        </script>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#district').on('change', function() {
                    var districtId = $(this).val();
                    if (districtId) {
                        $.ajax({
                            url: '/get-tehsils/' + districtId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#tehsil').empty();
                                $('#tehsil').append('<option value="">Select Tehsil</option>');
                                $.each(data, function(key, value) {
                                    $('#tehsil').append('<option value="' + value.id +
                                        '">' + value.name + '</option>');
                                });
                            }
                        });
                    } else {
                        $('#tehsil').empty();
                        $('#tehsil').append('<option value="">Select Tehsil</option>');
                    }
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Handle eligibility change
                const eligibilitySelect = document.getElementById('eligibility');
                const guardianDetails = document.getElementById('guardianDetails');

                eligibilitySelect.addEventListener('change', function() {
                    if (eligibilitySelect.value === "eligible") {
                        guardianDetails.style.display = "block"; // Show guardian details if eligible
                    } else {
                        guardianDetails.style.display = "none"; // Hide guardian details if not eligible
                        resetGuardianFields(); // Reset fields when hidden
                    }
                });


                // Phone number validation
                const guardianPhone = document.getElementById('guardian_phone');
                const guardianPhoneError = document.getElementById('guardianPhoneError');

                guardianPhone.addEventListener('input', function() {
                    if (guardianPhone.value.length < 2) {
                        guardianPhone.value = "03"; // Ensure "03" remains at the start
                    } else if (guardianPhone.value.length > 11) {
                        guardianPhone.value = guardianPhone.value.slice(0, 11); // Limit to 11 digits
                    }

                    if (guardianPhone.value.length !== 11) {
                        guardianPhoneError.textContent = 'Please enter a valid 11-digit phone number.';
                    } else {
                        guardianPhoneError.textContent = ''; // Clear error if valid
                    }
                });

                // Validate form before submission
                const form = document.getElementById('msform');
                form.addEventListener('submit', function(event) {
                    let isValid = true;

                    // Check required fields in guardian details only if the guardian section is displayed
                    const guardianDetailsDisplayed = guardianDetails.style.display === 'block';

                    if (guardianDetailsDisplayed) {
                        const guardianName = document.getElementById('guardian_name').value;
                        const guardianCnic = document.getElementById('guardian_cnic').value;
                        const guardianCnicIssueDate = document.getElementById('guardian_cnic_issue_date').value;
                        const guardianPhoneValue = guardianPhone.value;
                        const guardianDistrict = document.getElementById('guardian_district').value;
                        const guardianTehsil = document.getElementById('guardian_tehsil').value;

                        // Clear previous error messages
                        document.getElementById('guardianNameError').textContent = '';
                        document.getElementById('guardianCnicError').textContent = '';
                        document.getElementById('guardianIssueDateError').textContent = '';
                        guardianPhoneError.textContent = '';
                        document.getElementById('guardianDistrictError').textContent = '';
                        document.getElementById('guardianTehsilError').textContent = '';

                        // Validate each field
                        if (guardianName.trim() === '') {
                            document.getElementById('guardianNameError').textContent =
                                'Guardian name is required.';
                            isValid = false;
                        }
                        if (guardianCnic.trim() === '') {
                            document.getElementById('guardianCnicError').textContent =
                                'Guardian CNIC is required.';
                            isValid = false;
                        }
                        if (guardianCnicIssueDate === '') {
                            document.getElementById('guardianIssueDateError').textContent =
                                'Guardian CNIC issue date is required.';
                            isValid = false;
                        }
                        if (guardianPhoneValue.length !== 11) {
                            guardianPhoneError.textContent = 'Please enter a valid 11-digit phone number.';
                            isValid = false;
                        }
                        if (guardianDistrict.trim() === '') {
                            document.getElementById('guardianDistrictError').textContent =
                                'Guardian district is required.';
                            isValid = false;
                        }
                        if (guardianTehsil.trim() === '') {
                            document.getElementById('guardianTehsilError').textContent =
                                'Guardian tehsil is required.';
                            isValid = false;
                        }
                    }

                    // Check other required fields
                    const fullName = document.getElementById('fullName').value;
                    const cnic = document.getElementById('cnic').value;
                    const cnicIssueDate = document.getElementById('cnic_issue_date').value;
                    const phone = document.getElementById('contact').value;

                    if (fullName.trim() === '') {
                        isValid = false;
                        // You can show an error message for first name
                    }

                    if (cnic.trim() === '') {
                        isValid = false;
                        // You can show an error message for CNIC
                    }
                    if (cnicIssueDate === '') {
                        isValid = false;
                        // You can show an error message for CNIC issue date
                    }
                    if (phone.length !== 11) {
                        isValid = false;
                        // You can show an error message for phone number
                    }

                    // If the form is not valid, prevent submission
                    if (!isValid) {
                        event.preventDefault();
                    }
                });


                // Reset guardian fields when hidden
                function resetGuardianFields() {
                    document.getElementById('guardian_name').value = '';
                    document.getElementById('guardian_cnic').value = '';
                    document.getElementById('guardian_cnic_issue_date').value = '';
                    guardianPhone.value = '';
                    document.getElementById('guardian_district').value = '';
                    document.getElementById('guardian_tehsil').value = '';
                }
            });
        </script>
    </body>
@endsection
