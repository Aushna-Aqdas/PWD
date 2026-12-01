<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Change Beneficiary Status | SWD Portal</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@600;700;800&family=Noto+Nastaliq+Urdu:wght@400;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #1a3c5e;
            --navy-dark:  #0f2035;
            --green:      #22c55e;
            --green-d:    #16a34a;
            --red:        #f87171;
            --red-d:      #ef4444;
            --border:     rgba(255,255,255,.1);
            --text:       #ffffff;
            --text-sub:   rgba(255,255,255,.6);
            --ff-head: 'Sora', sans-serif;
            --ff-body: 'DM Sans', sans-serif;
        }

        html { font-size: 15px; }

        body {
            background: var(--navy-dark);
            font-family: var(--ff-body);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none; z-index: 0;
        }

        .topbar {
            width: 100%;
            background: rgba(15,32,53,.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 0 clamp(18px,4vw,56px);
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 200;
        }
        .topbar::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, #c9973a, #22c55e, #c9973a, transparent);
        }
        .topbar-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo { width: 38px; height: 38px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; flex-shrink: 0; }
        .brand-name { font-family: var(--ff-head); font-size: .9rem; font-weight: 800; color: #fff; line-height: 1.2; }
        .brand-sub  { font-size: .67rem; color: rgba(255,255,255,.38); font-weight: 400; letter-spacing: .04em; text-transform: uppercase; }
        .topbar-center {
            position: absolute; left: 50%; transform: translateX(-50%);
            display: flex; align-items: center; gap: 6px;
            font-size: .74rem; color: rgba(255,255,255,.38);
            font-weight: 500; letter-spacing: .05em; text-transform: uppercase;
        }
        .topbar-center .sep { color: rgba(255,255,255,.15); }
        .topbar-center .active { color: rgba(255,255,255,.88); font-weight: 700; }

        .page { width: 100%; max-width: 860px; padding: clamp(28px,4vw,52px) clamp(16px,3vw,40px) 60px; flex: 1; position: relative; z-index: 1; }

        .hero { margin-bottom: 28px; }
        .hero-eyebrow { display: inline-flex; align-items: center; gap: 7px; background: rgba(34,197,94,.12); color: rgba(255,255,255,.7); border: 1px solid rgba(34,197,94,.25); border-radius: 20px; padding: 5px 15px; font-size: .68rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 14px; font-family: var(--ff-head); }
        .hero-eyebrow .dot { width: 5px; height: 5px; border-radius: 50%; background: #22c55e; }
        .hero-title { font-family: var(--ff-head); font-size: clamp(1.6rem,4vw,2.4rem); font-weight: 800; color: #fff; line-height: 1.1; letter-spacing: -.03em; }
        .hero-title .accent { background: linear-gradient(135deg, #86efac, #22c55e); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero-desc { margin-top: 8px; font-size: .88rem; color: var(--text-sub); line-height: 1.65; }

        .alert-sped { padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: .85rem; font-weight: 600; display: flex; align-items: flex-start; gap: 10px; }
        .alert-sped.success { background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.3); color: #86efac; }
        .alert-sped.error   { background: rgba(239,68,68,.12);  border: 1px solid rgba(239,68,68,.3);  color: #fca5a5; }
        .alert-sped ul { margin: 6px 0 0 14px; font-weight: 400; }

        .form-card { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; backdrop-filter: blur(12px); overflow: hidden; }
        .form-card-head { background: linear-gradient(135deg, rgba(15,32,53,.9) 0%, rgba(20,60,20,.6) 55%, rgba(34,197,94,.25) 100%); border-bottom: 1px solid rgba(255,255,255,.1); padding: 20px 28px; display: flex; align-items: center; gap: 14px; }
        .form-card-head-icon { width: 42px; height: 42px; border-radius: 10px; background: rgba(34,197,94,.15); border: 1px solid rgba(34,197,94,.3); display: flex; align-items: center; justify-content: center; color: #86efac; font-size: 17px; flex-shrink: 0; }
        .form-card-head-title { font-family: var(--ff-head); font-size: 1rem; font-weight: 700; color: #fff; }
        .form-card-head-sub { font-size: .7rem; color: rgba(255,255,255,.38); margin-top: 2px; }
        .form-card-body { padding: 30px 32px 36px; }

        .section-label { font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: rgba(255,255,255,.35); margin-bottom: 16px; margin-top: 24px; border-bottom: 1px solid rgba(255,255,255,.07); padding-bottom: 6px; }
        .section-label:first-of-type { margin-top: 0; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-row.single { grid-template-columns: 1fr; }

        .field-wrap { display: flex; flex-direction: column; gap: 5px; }
        .field-label { font-size: .8rem; font-weight: 600; color: rgba(255,255,255,.7); display: flex; justify-content: space-between; align-items: center; }
        .field-label .urdu { font-family: 'Noto Nastaliq Urdu', serif; direction: rtl; font-size: .78rem; color: rgba(255,255,255,.4); font-weight: 400; }

        .field-control { width: 100%; padding: 9px 13px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); border-radius: 9px; color: #fff; font-size: .875rem; font-family: var(--ff-body); outline: none; transition: border-color .2s, box-shadow .2s; }
        .field-control::placeholder { color: rgba(255,255,255,.28); }
        .field-control:focus { border-color: rgba(34,197,94,.5); box-shadow: 0 0 0 3px rgba(34,197,94,.12); }
        .field-control.is-invalid { border-color: rgba(239,68,68,.6); box-shadow: 0 0 0 3px rgba(239,68,68,.12); }
        .field-control option { background: #1a2d45; color: #fff; }
        textarea.field-control { resize: vertical; min-height: 80px; }

        .invalid-msg { font-size: .73rem; color: #fca5a5; min-height: 16px; }

        .form-actions { display: flex; gap: 12px; margin-top: 28px; flex-wrap: wrap; }
        .btn-submit { flex: 1; min-width: 160px; padding: 11px 24px; background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; border: none; border-radius: 10px; font-size: .9rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; transition: opacity .2s, transform .12s; display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
        .btn-submit:hover { opacity: .88; transform: translateY(-1px); }
        .btn-cancel { padding: 11px 24px; background: rgba(255,255,255,.07); color: rgba(255,255,255,.65); border: 1px solid rgba(255,255,255,.14); border-radius: 10px; font-size: .9rem; font-weight: 600; font-family: var(--ff-body); text-decoration: none; cursor: pointer; transition: background .2s, transform .12s; display: inline-flex; align-items: center; gap: 6px; }
        .btn-cancel:hover { background: rgba(255,255,255,.13); color: #fff; transform: translateY(-1px); }

        @keyframes fadeSlide { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .form-card { animation: fadeSlide .35s ease both; }

        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; }
            .topbar-center { display: none; }
        }
    </style>
</head>
<body>

    <header class="topbar">
        <a class="topbar-brand" href="{{ route('sed.dashboard') }}">
            <div class="brand-logo"><i class="fa fa-institution"></i></div>
            <div>
                <div class="brand-name">SWD Portal</div>
                <div class="brand-sub">Government of Punjab</div>
            </div>
        </a>
        <div class="topbar-center">
            <span>SPED BVS Issues</span>
            <span class="sep">/</span>
            <span class="active">Change Beneficiary Status</span>
        </div>
    </header>

    <main class="page">

        <div class="hero">
            <div class="hero-eyebrow"><span class="dot"></span> SPED Module</div>
            <h1 class="hero-title">Change <span class="accent">Beneficiary Status</span></h1>
            <p class="hero-desc">Enter the new guardian details to transition this beneficiary from self to guardian status. All fields marked * are required.</p>
        </div>

        @if(session('success'))
            <div class="alert-sped success">
                <i class="fa fa-check-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-sped error">
                <i class="fa fa-exclamation-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-sped error">
                <i class="fa fa-exclamation-triangle" style="margin-top:2px;flex-shrink:0;"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="form-card">
            <div class="form-card-head">
                <div class="form-card-head-icon"><i class="fa fa-refresh"></i></div>
                <div>
                    <div class="form-card-head-title">Change Beneficiary Status to Guardian</div>
                    <div class="form-card-head-sub">
                        PWD ID: {{ $pwdpinfos_id }}
                        @if($beneficiaryInfo && isset($beneficiaryInfo->firstname))
                            &nbsp;|&nbsp; {{ $beneficiaryInfo->firstname }} {{ $beneficiaryInfo->lastname ?? '' }}
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-card-body">
                <form method="POST"
                      action="{{ route('sed.verifier.sped.save.beneficiary.info.self') }}"
                      id="changeSelfForm" novalidate>
                    @csrf
                    
                    <input type="hidden" name="pwdpinfos_id" value="{{ $pwdpinfos_id }}">
                    <input type="hidden" name="beneficiary_status" value="guardian">

                    {{-- ── Reason for Change ──────────────────────────────── --}}
                    <div class="section-label">Reason for Change</div>
                    
                    <div class="form-row single">
                        <div class="field-wrap">
                            <label class="field-label">
                                Reason to Change Beneficiary Status *
                                <span class="urdu">(حیثیت تبدیل کرنے کی وجہ)</span>
                            </label>
                            @php
                                $blockAcc = DB::table('hcbop_blockacc')->get();
                            @endphp
                            <select name="block_reason" class="field-control @error('block_reason') is-invalid @enderror" required>
                                <option value="">Select Reason</option>
                                @foreach($blockAcc as $reason)
                                    <option value="{{ $reason->id }}"
                                        {{ old('block_reason') == $reason->id ? 'selected' : '' }}>
                                        {{ $reason->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-msg">@error('block_reason'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    {{-- ── Guardian Personal Information ────────────────── --}}
                    <div class="section-label">Guardian Personal Information</div>

                    <div class="form-row">
                        <div class="field-wrap">
                            <label class="field-label">
                                Guardian First Name *
                                <span class="urdu">(سرپرست کا پہلا نام)</span>
                            </label>
                            <input type="text" name="fname"
                                   class="field-control @error('fname') is-invalid @enderror"
                                   value="{{ old('fname') }}"
                                   placeholder="e.g. Muhammad" required>
                            <div class="invalid-msg">@error('fname'){{ $message }}@enderror</div>
                        </div>
                        <div class="field-wrap">
                            <label class="field-label">
                                Guardian Last Name *
                                <span class="urdu">(سرپرست کا آخری نام)</span>
                            </label>
                            <input type="text" name="lname"
                                   class="field-control @error('lname') is-invalid @enderror"
                                   value="{{ old('lname') }}"
                                   placeholder="e.g. Ali" required>
                            <div class="invalid-msg">@error('lname'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="field-wrap">
                            <label class="field-label">
                                Father / Spouse Name (Guardian) *
                                <span class="urdu">(سرپرست کے والد / شوہر کا نام)</span>
                            </label>
                            <input type="text" name="fsname"
                                   class="field-control @error('fsname') is-invalid @enderror"
                                   value="{{ old('fsname') }}"
                                   placeholder="Enter father or spouse name" required>
                            <div class="invalid-msg">@error('fsname'){{ $message }}@enderror</div>
                        </div>
                        <div class="field-wrap">
                            <label class="field-label">
                                Relationship (Guardian) *
                                <span class="urdu">(رشتہ)</span>
                            </label>
                            <select name="relationship"
                                    class="field-control @error('relationship') is-invalid @enderror" required>
                                <option value="">Select Relationship</option>
                                @foreach(['Father','Mother','Son','Daughter','Husband','Wife','Close Relative','Guardian'] as $rel)
                                    <option value="{{ $rel }}"
                                        {{ old('relationship') == $rel ? 'selected' : '' }}>
                                        {{ $rel }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-msg">@error('relationship'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="field-wrap">
                            <label class="field-label">
                                Gender (Guardian) *
                                <span class="urdu">(سرپرست کی جنس)</span>
                            </label>
                            <select name="gender"
                                    class="field-control @error('gender') is-invalid @enderror" required>
                                <option value="">Select Gender</option>
                                @foreach(['Male','Female','Transgender'] as $g)
                                    <option value="{{ $g }}"
                                        {{ old('gender') == $g ? 'selected' : '' }}>
                                        {{ $g }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-msg">@error('gender'){{ $message }}@enderror</div>
                        </div>
                        <div class="field-wrap">
                            <label class="field-label">
                                Date of Birth (Guardian) *
                                <span class="urdu">(سرپرست کی تاریخ پیدائش)</span>
                            </label>
                            <input type="date" name="dob"
                                   class="field-control @error('dob') is-invalid @enderror"
                                   value="{{ old('dob') }}"
                                   required>
                            <div class="invalid-msg">@error('dob'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    {{-- ── Identity & Contact ─────────────────────────────── --}}
                    <div class="section-label">Identity &amp; Contact</div>

                    <div class="form-row">
                        <div class="field-wrap">
                            <label class="field-label">
                                Guardian CNIC *
                                <span class="urdu">(سرپرست کا شناختی کارڈ نمبر)</span>
                            </label>
                            <input type="text" name="cnic"
                                   class="field-control @error('cnic') is-invalid @enderror"
                                   value="{{ old('cnic') }}"
                                   pattern="\d{13}" maxlength="13"
                                   placeholder="1234512345671" required>
                            <div class="invalid-msg">@error('cnic'){{ $message }}@enderror</div>
                        </div>
                        <div class="field-wrap">
                            <label class="field-label">
                                CNIC Issue Date (Guardian) *
                                <span class="urdu">(جاری ہونے کی تاریخ)</span>
                            </label>
                            <input type="date" name="idate"
                                   class="field-control @error('idate') is-invalid @enderror"
                                   value="{{ old('idate') }}"
                                   required>
                            <div class="invalid-msg">@error('idate'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="field-wrap">
                            <label class="field-label">
                                Guardian Phone *
                                <span class="urdu">(موبائل نمبر)</span>
                            </label>
                            <input type="tel" name="phone"
                                   class="field-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}"
                                   pattern="03[0-9]{9}" maxlength="11"
                                   placeholder="03001234567" required>
                            <div class="invalid-msg">@error('phone'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    {{-- ── Residential Information ─────────────────────────── --}}
                    <div class="section-label">Residential Information</div>

                    <div class="form-row">
                        <div class="field-wrap">
                            <label class="field-label">
                                District *
                                <span class="urdu">(ضلع)</span>
                            </label>
                            <select name="district" id="districtSelect"
                                    class="field-control @error('district') is-invalid @enderror" required>
                                <option value="">Loading districts…</option>
                            </select>
                            <div class="invalid-msg">@error('district'){{ $message }}@enderror</div>
                        </div>
                        <div class="field-wrap">
                            <label class="field-label">
                                Tehsil *
                                <span class="urdu">(تحصیل)</span>
                            </label>
                            <select name="tehsil" id="tehsilSelect"
                                    class="field-control @error('tehsil') is-invalid @enderror" required>
                                <option value="">Select District first</option>
                            </select>
                            <div class="invalid-msg">@error('tehsil'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="form-row single">
                        <div class="field-wrap">
                            <label class="field-label">
                                Guardian Address *
                                <span class="urdu">(پتہ)</span>
                            </label>
                            <textarea name="address"
                                      class="field-control @error('address') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Enter full address…" required>{{ old('address') }}</textarea>
                            <div class="invalid-msg">@error('address'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    {{-- ── Actions ─────────────────────────────────────────── --}}
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fa fa-refresh"></i> Change Status to Guardian
                        </button>
                        <a href="{{ route('sed.verifier.sped.bvs.issues') }}" class="btn-cancel">
                            <i class="fa fa-arrow-left"></i> Back to Issues List
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </main>

    <script>
    (function () {
        var savedDistrict = @json(old('district'));
        var savedTehsil   = @json(old('tehsil'));

        var districtSelect = document.getElementById('districtSelect');
        var tehsilSelect   = document.getElementById('tehsilSelect');

        /* ── Load Districts ─────────────────────────────────────────────── */
        fetch('/get-districts')
            .then(function (r) { return r.json(); })
            .then(function (data) {
                districtSelect.innerHTML = '<option value="">Select District</option>';
                (data.districts || []).forEach(function (d) {
                    var o = document.createElement('option');
                    o.value = d.id;
                    o.textContent = d.name;
                    if (String(d.id) === String(savedDistrict) || d.name === savedDistrict) {
                        o.selected = true;
                    }
                    districtSelect.appendChild(o);
                });
                if (districtSelect.value) {
                    loadTehsils(districtSelect.value, savedTehsil);
                }
            })
            .catch(function () {
                districtSelect.innerHTML = '<option value="">Error loading districts</option>';
            });

        /* ── Load Tehsils ───────────────────────────────────────────────── */
        function loadTehsils(districtId, preSelect) {
            tehsilSelect.innerHTML = '<option value="">Loading…</option>';
            if (!districtId) {
                tehsilSelect.innerHTML = '<option value="">Select District first</option>';
                return;
            }
            fetch('/get-tehsils/' + districtId)
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    tehsilSelect.innerHTML = '<option value="">Select Tehsil</option>';
                    (data.tehsils || []).forEach(function (t) {
                        var o = document.createElement('option');
                        o.value = t.id;
                        o.textContent = t.name;
                        if (preSelect && (String(t.id) === String(preSelect) || t.name === preSelect)) {
                            o.selected = true;
                        }
                        tehsilSelect.appendChild(o);
                    });
                })
                .catch(function () {
                    tehsilSelect.innerHTML = '<option value="">Error loading tehsils</option>';
                });
        }

        districtSelect.addEventListener('change', function () {
            loadTehsils(this.value, null);
        });

        /* ── Live Client-Side Validation ────────────────────────────────── */
        var form = document.getElementById('changeSelfForm');

        function validateField(field) {
            if (field.type === 'hidden' || field.name === '_token' || field.name === '_method') {
                return true;
            }
            var val  = field.value.trim();
            var wrap = field.closest('.field-wrap');
            if (!wrap) return true;
            var msg   = wrap.querySelector('.invalid-msg');
            var error = '';

            if (field.hasAttribute('required') && val === '') {
                error = 'This field is required.';
            } else if (val !== '') {
                switch (field.name) {
                    case 'fname':
                    case 'lname':
                    case 'fsname':
                        if (!/^[\p{L}\s]+$/u.test(val)) {
                            error = 'Only letters and spaces are allowed.';
                        }
                        break;
                    case 'cnic':
                        if (!/^\d{13}$/.test(val)) {
                            error = 'CNIC must be exactly 13 digits (no dashes).';
                        }
                        break;
                    case 'phone':
                        if (!/^03\d{9}$/.test(val)) {
                            error = 'Phone must be 11 digits starting with 03.';
                        }
                        break;
                    case 'dob':
                        var minDate = new Date();
                        minDate.setFullYear(minDate.getFullYear() - 18);
                        if (new Date(val) > minDate) {
                            error = 'Guardian must be at least 18 years old.';
                        }
                        break;
                    case 'idate':
                        if (new Date(val) > new Date()) {
                            error = 'CNIC issue date cannot be in the future.';
                        }
                        break;
                }
            }

            if (error) {
                field.classList.add('is-invalid');
                if (msg) msg.textContent = error;
                return false;
            } else {
                field.classList.remove('is-invalid');
                if (msg) msg.textContent = '';
                return true;
            }
        }

        form.querySelectorAll('input, select, textarea').forEach(function (el) {
            el.addEventListener('input',  function () { validateField(this); });
            el.addEventListener('change', function () { validateField(this); });
        });

        form.addEventListener('submit', function (e) {
            var allValid = true;
            form.querySelectorAll('input, select, textarea').forEach(function (el) {
                if (!validateField(el)) allValid = false;
            });
            if (!allValid) {
                e.preventDefault();
                form.querySelector('.is-invalid').focus();
            }
        });

    })();
    </script>

</body>
</html>
