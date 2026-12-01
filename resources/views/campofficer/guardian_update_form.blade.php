@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-7">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white text-center py-4 border-bottom">
                    <h4 class="fw-bold mb-1">Update Guardian Information</h4>
                    <small class="text-muted">سرپرست کی معلومات اپڈیٹ کریں</small>
                </div>

                <div class="card-body p-4 p-md-5">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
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

                    <form method="POST" action="{{ route('campofficer.guardian.update.store') }}" id="guardianForm" novalidate>
                        @csrf

                        <input type="hidden" name="pwdpinfos_id" value="{{ $applicant->pwdpinfos_id }}">
                        <input type="hidden" name="registrations_id" value="{{ $applicant->registrations_id ?? '' }}">
                        <input type="hidden" name="account_no" value="{{ $applicant->account_no }}">
                        <input type="hidden" name="batch_no" value="{{ $applicant->batch_no ?? '' }}">
                        <!-- server-side returned OTP (kept hidden) -->
                        <input type="hidden" name="guardian_otp_server" id="guardianOtpHidden">

                        <!-- Full Name -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Full Name</span>
                                <small class="urdu-label">(مکمل نام)</small>
                            </label>
                            <input type="text" class="form-control" name="name"
                                   value="{{ old('name', $applicant->guardian_name ?? '') }}" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Relationship -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Relationship with PWD</span>
                                <small class="urdu-label">(معذور فرد سے رشتہ)</small>
                            </label>
                            <select class="form-select" name="relationship" required>
                                <option value="">Select Relationship</option>
                                @foreach(['father','mother','son','daughter','husband','wife','Close Relative','Guardian'] as $rel)
                                    <option value="{{ $rel }}" {{ old('relationship', $applicant->relationship ?? '') == $rel ? 'selected' : '' }}>
                                        {{ ucfirst($rel) }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Father/Spouse Name -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Father / Spouse Name</span>
                                <small class="urdu-label">(والد / شوہر کا نام)</small>
                            </label>
                            <input type="text" class="form-control" name="father_spouse_name"
                                   value="{{ old('father_spouse_name', $applicant->father_spouse_name ?? '') }}" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- CNIC -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>CNIC</span>
                                <small class="urdu-label">(شناختی کارڈ نمبر)</small>
                            </label>
                            <input type="text" class="form-control" name="cnic"
                                   value="{{ old('cnic', $applicant->cnic ?? '') }}"
                                   pattern="\d{13}" maxlength="13" placeholder="1234512345671" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Phone + OTP -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Phone Number</span>
                                <small class="urdu-label">(موبائل نمبر)</small>
                            </label>
                            <div class="input-group">
                                <input type="tel" class="form-control" name="phone"
                                       value="{{ old('phone', $applicant->phone ?? '') }}"
                                       pattern="03[0-9]{9}" maxlength="11" required>
                                <button type="button" class="btn btn-primary" id="sendOtpBtn">Send OTP</button>
                            </div>
                            <div class="invalid-feedback"></div>

                            <!-- Visible OTP input (hidden until OTP sent) -->
                            <div class="mt-2" id="otpContainer" style="display:none;">
                                <label class="form-label mb-1">Enter OTP</label>
                                <input type="text" class="form-control" name="guardian_otp" id="guardianOtpInput" maxlength="5" pattern="\d{5}">
                                <div class="invalid-feedback">Enter the 5-digit OTP sent to the guardian's phone</div>
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Gender</span>
                                <small class="urdu-label">(جنس)</small>
                            </label>
                            <select class="form-select" name="gender" required>
                                <option value="">Select</option>
                                @foreach(['Male','Female','Other'] as $g)
                                    <option value="{{ $g }}" {{ old('gender', $applicant->gender ?? '') == $g ? 'selected' : '' }}>
                                        {{ $g }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- DOB -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Date of Birth</span>
                                <small class="urdu-label">(تاریخ پیدائش)</small>
                            </label>
                            <input type="date" class="form-control" name="dob"
                                   value="{{ old('dob', $applicant->dob ?? '') }}" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- CNIC Issue Date -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>CNIC Issue Date</span>
                                <small class="urdu-label">(شناختی کارڈ جاری ہونے کی تاریخ)</small>
                            </label>
                            <input type="date" class="form-control" name="cnic_issuedate"
                                   value="{{ old('cnic_issuedate', $applicant->cnic_issuedate ?? '') }}" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- District -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>District</span>
                                <small class="urdu-label">(ضلع)</small>
                            </label>
                            <select name="district" id="district" class="form-select" required>
                                <option value="">Select District</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Tehsil -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Tehsil</span>
                                <small class="urdu-label">(تحصیل)</small>
                            </label>
                            <select name="tehsil" id="tehsil" class="form-select" required>
                                <option value="">Select Tehsil</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Address -->
                        <div class="mb-5">
                            <label class="form-label fw-semibold d-flex justify-content-between">
                                <span>Permanent Address</span>
                                <small class="urdu-label">(مستقل پتہ)</small>
                            </label>
                            <textarea class="form-control" name="address" rows="3" required>{{ old('address', $applicant->address ?? '') }}</textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill fw-semibold">
                                Save Guardian Information
                            </button>
                            <a href="{{ route('campofficer.campofficer_hc_bvs_accounts_submitted') }}"
                               class="btn btn-outline-secondary btn-lg rounded-pill">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;600&family=Poppins:wght@400;500;600&display=swap');
body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #e0e7ff 0%, #c3dafe 100%); min-height: 100vh; }
.urdu-label { font-family: 'Noto Nastaliq Urdu', serif; direction: rtl; font-size: 0.85rem; }
.form-control:focus, .form-select:focus { border-color: #2cb5a0; box-shadow: 0 0 0 0.25rem rgba(44, 181, 160, 0.25); }
.btn-success { background-color: #2cb5a0; border: none; }
.btn-success:hover { background-color: #239b88; }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('guardianForm');
    const districtSelect = document.getElementById('district');
    const tehsilSelect = document.getElementById('tehsil');
    const sendOtpBtn = document.getElementById('sendOtpBtn');
    const guardianOtpHidden = document.getElementById('guardianOtpHidden');

    // Show Bootstrap alert
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        form.prepend(alertDiv);
    }

    // Send OTP
    sendOtpBtn.addEventListener('click', function() {
        const phoneField = form.querySelector('input[name="phone"]');
        const phone = phoneField.value.trim();
        const pwd_id = form.querySelector('input[name="pwdpinfos_id"]').value;

        if(!/^03\d{9}$/.test(phone)) {
            phoneField.classList.add('is-invalid');
            phoneField.closest('.mb-4').querySelector('.invalid-feedback').textContent = 'Enter a valid phone number first';
            return;
        }

        sendOtpBtn.disabled = true;
        sendOtpBtn.textContent = 'Sending...';

        fetch("{{ route('campofficer.sendGuardianOTP') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                phone: phone,
                pwd_id: pwd_id
            })
        })
        .then(res => res.json().then(data => ({status: res.status, body: data})))
        .then(({status, body}) => {
            sendOtpBtn.disabled = false;
            sendOtpBtn.textContent = 'Send OTP';

            if(status === 200 && body.success) {
                guardianOtpHidden.value = body.OTP || '';
                const otpContainer = document.getElementById('otpContainer');
                const otpInput = document.getElementById('guardianOtpInput');
                if(otpContainer) { otpContainer.style.display = 'block'; }
                if(otpInput) { otpInput.focus(); }
                showAlert('success', body.success);
            } else {
                let errorMsg = body.error || body.message || 'Unknown error occurred while sending OTP';
                showAlert('danger', `OTP sending failed! ${errorMsg}`);
            }
        })
        .catch(err => {
            sendOtpBtn.disabled = false;
            sendOtpBtn.textContent = 'Send OTP';
            console.error(err);
            showAlert('danger', 'Network error: Unable to send OTP.');
        });
    });

    // Load districts
    function loadDistricts() {
        fetch("{{ route('guardian.get-districts') }}")
        .then(res => res.json())
        .then(data => {
            districtSelect.innerHTML = '<option value="">Select District</option>';
            data.districts.forEach(d => {
                let opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.name;
                districtSelect.appendChild(opt);
            });
        });
    }

    // Load tehsils
    function loadTehsils(districtId) {
        if(!districtId) { 
            tehsilSelect.innerHTML = '<option value="">Select Tehsil</option>'; 
            return; 
        }
        fetch("{{ url('/guardian/get-tehsils') }}/" + encodeURIComponent(districtId))
        .then(res => res.json())
        .then(data => {
            tehsilSelect.innerHTML = '<option value="">Select Tehsil</option>';
            data.tehsils.forEach(t => {
                let opt = document.createElement('option');
                opt.value = t.id;
                opt.textContent = t.name;
                tehsilSelect.appendChild(opt);
            });
        });
    }

    districtSelect.addEventListener('change', () => loadTehsils(districtSelect.value));
    loadDistricts();

    // Live validation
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
        const feedbackDiv = field.closest('.mb-4, .mb-5')?.querySelector('.invalid-feedback');

        switch(field.name) {
            case 'name':
            case 'father_spouse_name':
                if(!/^[\p{L}\s]+$/u.test(val)) { valid = false; error='Only letters and spaces allowed'; }
                break;
            case 'cnic':
                if(!/^\d{13}$/.test(val)) { valid = false; error='CNIC format must be 1234512345671'; }
                break;
            case 'phone':
                if(!/^03\d{9}$/.test(val)) { valid = false; error='Phone must be 11 digits starting with 03'; }
                break;
            case 'dob':
                let minDob = new Date();
                minDob.setFullYear(minDob.getFullYear() - 18);
                if(new Date(val) > minDob) { valid=false; error='Must be at least 18 years old'; }
                break;
            case 'cnic_issuedate':
                if(new Date(val) > new Date()) { valid=false; error='Cannot be a future date'; }
                break;
            default:
                if(val==='') { valid=false; error='This field is required'; }
        }

        if(!valid) {
            field.classList.add('is-invalid');
            if(feedbackDiv) feedbackDiv.textContent = error;
        } else {
            field.classList.remove('is-invalid');
            if(feedbackDiv) feedbackDiv.textContent = '';
        }

        return valid;
    }

    form.addEventListener('submit', function(e){
        let allValid = true;
        form.querySelectorAll('input, select, textarea').forEach(field => {
            if(!validateField(field)) allValid=false;
        });
        if(!allValid) e.preventDefault();
    });

});
</script>
@endsection
