<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDC(PWD) Form</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal:      #154347;
            --teal-dark: #0d2c2f;
            --teal-mid:  #1e6068;
            --gold:      #c49a2a;
            --gold-lt:   #e8c46a;
        }

        body {
            background: #eef1f5;
            font-family: 'DM Sans', system-ui, sans-serif;
            color: #2d3748;
        }

        label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.88rem;
        }

        /* ════════════════════════════════
           HERO HEADER
        ════════════════════════════════ */
        .pwd-hero {
            background: linear-gradient(135deg, var(--teal-dark) 0%, var(--teal) 55%, var(--teal-mid) 100%);
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        .pwd-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg,   transparent, transparent 39px, rgba(255,255,255,0.025) 40px),
                repeating-linear-gradient(90deg,  transparent, transparent 39px, rgba(255,255,255,0.025) 40px);
            pointer-events: none;
        }
        @keyframes shimmer {
            from { background-position: 0% center; }
            to   { background-position: 200% center; }
        }
        .pwd-hero-inner {
            position: relative; z-index: 2;
            max-width: 1100px; margin: 0 auto;
            padding: 22px 21px 38px;
            display: flex; align-items: center; gap: 26px;
        }
        .hero-emblem {
            flex-shrink: 0;
            width: 82px; height: 82px; border-radius: 18px;
            background: rgba(255,255,255,0.07);
            border: 1.5px solid rgba(196,154,42,0.32);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 28px rgba(0,0,0,0.22), inset 0 1px 0 rgba(255,255,255,0.07);
            animation: fadeDown 0.6s cubic-bezier(.4,0,.2,1) both;
        }
        @keyframes fadeDown { from{opacity:0;transform:translateY(-14px);} to{opacity:1;transform:none;} }
        .hero-text { animation: fadeUp 0.6s 0.09s cubic-bezier(.4,0,.2,1) both; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(14px);} to{opacity:1;transform:none;} }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(196,154,42,0.13);
            border: 1px solid rgba(196,154,42,0.3);
            border-radius: 100px; padding: 3px 13px;
            font-size: 0.67rem; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--gold-lt);
            font-weight: 600; margin-bottom: 12px;
            font-family: 'DM Sans', sans-serif;
        }
        .hero-badge-dot {
            width: 5px; height: 5px; border-radius: 50%;
            background: var(--gold);
            animation: blink 2s ease-in-out infinite;
        }
        @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.35;} }
        .hero-h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.55rem, 3.5vw, 2.4rem);
            color: #ffffff; line-height: 1.18;
            font-weight: 700; letter-spacing: -0.01em; margin: 0 0 9px;
        }
        .hero-h1 em {
            font-style: normal; color: var(--gold-lt); position: relative;
        }
        .hero-h1 em::after {
            content: ''; position: absolute;
            bottom: 2px; left: 0; right: 0; height: 2px;
            background: var(--gold); opacity: 0.45; border-radius: 2px;
        }
        .hero-sub {
            font-size: 0.83rem; color: rgba(255,255,255,0.42);
            letter-spacing: 0.025em;
            display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
            font-family: 'DM Sans', sans-serif;
        }
        .hero-sub-sep { width: 1px; height: 12px; background: rgba(255,255,255,0.17); }

        /* ════════════════════════════════
           CARDS
        ════════════════════════════════ */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.07);
            overflow: hidden;
        }
        .card-header {
            font-family: 'DM Sans', sans-serif;
            font-weight: 600; letter-spacing: 0.02em;
            padding: 1.1rem 1.6rem;
        }
        .card-header.bg-dark   { background: var(--teal-dark) !important; }
        .card-header.bg-success { background: var(--teal) !important; }

        .form-control {
            border-radius: 8px;
            border: 1px solid #dde3ec;
            font-size: 0.88rem;
            transition: border-color 0.18s, box-shadow 0.18s;
        }
        .form-control:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 0.18rem rgba(21,67,71,0.13);
        }
        .btn-primary {
            background: var(--teal); border-color: var(--teal);
            border-radius: 8px; font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary:hover { background: var(--teal-mid); border-color: var(--teal-mid); transform: translateY(-1px); }
        .btn-success {
            background: linear-gradient(135deg, var(--teal) 0%, var(--teal-mid) 100%);
            border: none; border-radius: 9px;
            font-weight: 600; font-size: 1rem;
            padding: 0.7rem 2.4rem;
            box-shadow: 0 4px 14px rgba(21,67,71,0.25);
            transition: all 0.22s;
        }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(21,67,71,0.32); }

        /* ════════════════════════════════
           DOWNLOAD BUTTON
        ════════════════════════════════ */
        .btn-download {
            background: linear-gradient(135deg, var(--gold) 0%, #a87d1a 100%);
            color: #fff;
            border: none; border-radius: 9px;
            font-weight: 600; font-size: 1rem;
            padding: 0.7rem 2.4rem;
            box-shadow: 0 4px 14px rgba(196,154,42,0.35);
            transition: all 0.22s;
            cursor: pointer;
            display: inline-flex; align-items: center; gap: 9px;
        }
        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(196,154,42,0.45);
            color: #fff;
            text-decoration: none;
        }
        .btn-download svg { flex-shrink: 0; }

        .alert-danger { border-radius: 9px; font-size: 0.9rem; }

        /* ════════════════════════════════
           PRINT STYLES — sirf form card
        ════════════════════════════════ */
        @media print {
            .pwd-hero,
            .card.mb-4,
            .no-print          { display: none !important; }
            body               { background: #fff !important; margin: 0; padding: 0; }
            .container         { max-width: 100% !important; padding: 0 10px; }
            .card              { box-shadow: none !important; border: 1px solid #ccc !important; }
        }

        @media (max-width: 768px) {
            .pwd-hero-inner { flex-direction: column; gap: 16px; padding: 30px 18px 34px; }
            .hero-emblem { width: 66px; height: 66px; border-radius: 14px; }
        }
    </style>
</head>

<body>

<!-- ══ HERO HEADER ══ -->
<div class="pwd-hero">
    <div class="hero-ring-1"></div>
    <div class="hero-ring-2"></div>
    <div class="hero-ring-3"></div>
    <div class="hero-shimmer"></div>
    <div class="pwd-hero-inner">

        <div class="hero-emblem">
            <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Clipboard / form -->
                <rect x="5" y="9" width="24" height="30" rx="3.5" fill="rgba(196,154,42,0.15)" stroke="rgba(196,154,42,0.45)" stroke-width="1.6"/>
                <rect x="13" y="6" width="8" height="6" rx="2" fill="rgba(196,154,42,0.5)"/>
                <!-- Form lines -->
                <line x1="10" y1="18" x2="24" y2="18" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" stroke-linecap="round"/>
                <line x1="10" y1="23" x2="24" y2="23" stroke="rgba(255,255,255,0.4)" stroke-width="1.8" stroke-linecap="round"/>
                <line x1="10" y1="28" x2="18" y2="28" stroke="rgba(255,255,255,0.3)" stroke-width="1.8" stroke-linecap="round"/>
                <!-- Person icon -->
                <circle cx="35" cy="16" r="5" fill="rgba(192,41,62,0.9)"/>
                <line x1="35" y1="21" x2="35" y2="30" stroke="rgba(192,41,62,0.8)" stroke-width="2.2"/>
                <line x1="35" y1="24" x2="31" y2="27" stroke="rgba(192,41,62,0.7)" stroke-width="1.8"/>
                <line x1="35" y1="24" x2="39" y2="27" stroke="rgba(192,41,62,0.7)" stroke-width="1.8"/>
                <line x1="31.5" y1="30" x2="38.5" y2="30" stroke="rgba(192,41,62,0.8)" stroke-width="2.2"/>
            </svg>
        </div>

        <div class="hero-text">
            <h1 class="hero-h1">
                Skill Development Center For <em>(PWD)</em> — Registration
            </h1>
        </div>

    </div>
</div>
<!-- ══ END HERO ══ -->


<div class="container mt-4">

    <!-- ================= CNIC SEARCH ================= -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white text-center">
            <h4>Enter CNIC to Continue</h4>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('check.cnic') }}">
                @csrf
                <div class="form-row">
                    <div class="col-md-8">
                        <input type="text" name="cnic" class="form-control" placeholder="Enter CNIC" required>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary btn-block">Search</button>
                    </div>
                </div>
            </form>

            @if(session('error'))
                <div class="alert alert-danger mt-3">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>

    <!-- ================= MAIN FORM ================= -->
    @if(isset($pwdpinfos) && isset($fittowork) && $fittowork)

    <div id="printArea">
    <div class="card">
        <div class="card-header bg-success text-white text-center">
            <h3>Skill Development Center (PWD) Form</h3>
        </div>

        <div class="card-body">
            <form action="/nasheman/store" method="POST" id="mainForm">
                @csrf

                <input type="hidden" name="registrationdate" value="{{ date('Y-m-d') }}">
                <input type="hidden" name="pcrdp" value="{{ $pwdpinfos->id }}">

                <!-- ROW 1 -->
                <div class="form-group row">
                    <label class="col-lg-2">Trainee</label>
                    <div class="col-lg-4">
                        <input class="form-control" value="{{ $pwdpinfos->firstname }} {{ $pwdpinfos->lastname }}" readonly>
                    </div>

                    <label class="col-lg-2">District</label>
                    <div class="col-lg-4">
                        @foreach (App\Models\Bdistrict::all() as $value)
                            @if ($pwdpinfos->district == $value->id)
                                <input class="form-control" value="{{ $value->name }}" readonly>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- ROW 2 -->
                <div class="form-group row">
                    <label class="col-lg-2">Gender</label>
                    <div class="col-lg-4">
                        <input class="form-control" value="{{ $pwdpinfos->gender }}" readonly>
                    </div>

                    <label class="col-lg-2">DOB</label>
                    <div class="col-lg-4">
                        <input class="form-control" value="{{ $pwdpinfos->dob }}" readonly>
                    </div>
                </div>

                <!-- ROW 3 -->
                <div class="form-group row">
                    <label class="col-lg-2">Disability</label>
                    <div class="col-lg-4">
                        @foreach (App\Models\Type::all() as $value)
                            @if ($pwdpinfos->typeofd == $value->id)
                                <input class="form-control" value="{{ $value->name }}" readonly>
                            @endif
                        @endforeach
                    </div>

                    <label class="col-lg-2">Marital Status</label>
                    <div class="col-lg-4">
                        <input class="form-control" value="{{ $pwdpinfos->maritalstatus }}" readonly>
                    </div>
                </div>

                <!-- ROW 4 -->
                <div class="form-group row">
                    <label class="col-lg-2">Contact No</label>
                    <div class="col-lg-4">
                        <input class="form-control" name="contacttrainee" placeholder="Enter Phone Number" required>
                    </div>

                    <label class="col-lg-2">CNIC</label>
                    <div class="col-lg-4">
                        <input class="form-control" value="{{ $pwdpinfos->cnic }}" readonly>
                    </div>
                </div>
               <!-- ROW 5 - Father / Spouse Information -->
                    <div class="form-group row">

                        <label class="col-lg-2">
                            {{ $pwdpinfos->maritalstatus == 'Married' ? 'Spouse Name' : 'Father Name' }}
                        </label>

                        <div class="col-lg-4">
                            <input type="text"
                                class="form-control"
                                name="father_spouse_name"
                                value="{{ $pwdpinfos->father_spouse_name}}"
                                readonly>
                        </div>

                        <label class="col-lg-2">Phone Number</label>

                        <div class="col-lg-4">
                            <input type="text"
                                class="form-control"
                                name="father_phone"
                                value="{{ $pwdpinfos->phone }}"
                                readonly>
                        </div>

                    </div>

                    <!-- ROW 6 -->
                    <div class="form-group row">

                        <label class="col-lg-2">Father / Spouse CNIC</label>

                        <div class="col-lg-4">
                            <input type="text"
                                class="form-control"
                                name="father_cnic"
                                placeholder="Enter Father / Spouse CNIC"
                                required>
                        </div>

                        <label class="col-lg-2">Date</label>

                        <div class="col-lg-4">
                            <input type="date"
                                class="form-control"
                                name="form_date"
                                value="{{ date('Y-m-d') }}"
                                required>
                        </div>

                    </div>

                <!-- Qualification -->
                <div class="form-group row">
                    <label class="col-lg-2">Qualification</label>
                    <div class="col-lg-4">
                        <select class="form-control" id="qualification" name="qualification" required>
                            <option value="">Select</option>
                            @foreach (App\Models\Degreename::all() as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Center & Course -->
                <div class="form-group row">
                    <label class="col-lg-2">Center</label>
                    <div class="col-lg-4">
                        <select class="form-control" id="center" name="center" required>
                            <option value="">Select Center</option>
                            @foreach (App\Models\Nashemancenter::all() as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="col-lg-2">Course</label>
                    <div class="col-lg-4">
                        <select class="form-control" id="course" name="courses" required></select>
                    </div>
                </div>

                <!-- Duration & Residence -->
                <div class="form-group row">
                    <label class="col-lg-2">Duration</label>
                    <div class="col-lg-4">
                        <select class="form-control" id="duration" name="duration" required></select>
                    </div>

                    @if(isset($residence) && $residence == 1)
                        <label class="col-lg-2">Residence</label>
                        <div class="col-lg-4">
                            <input type="checkbox" name="residence" value="Yes"> YES
                        </div>
                    @endif
                </div>

                <!-- ── ACTION BUTTONS ── -->
                <div class="text-center no-print" style="display:flex; align-items:center; justify-content:center; gap:16px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-success btn-lg">Submit</button>

                    <button type="button" class="btn-download" onclick="downloadForm()">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Download / Print
                    </button>
                </div>

            </form>
        </div>
    </div>

    </div><!-- /#printArea -->

    @elseif(isset($pwdpinfos) && (!isset($fittowork) || !$fittowork))
    <div class="alert alert-warning mt-2" style="border-radius:10px; font-size:0.95rem;">
        <strong>⚠️ Fit to Work</strong>       نہیں ہے۔<em>Fit to Work: Yes</em>اس شخص کا فارم نہیں بھرا جا سکتا۔
    </div>

    @endif <!-- end fittowork / pwdpinfos -->

</div>

<!-- AJAX -->
<script>
$(document).ready(function() {

    $('#center').on('change', function() {
        var center_id = this.value;
        var qua = $('#qualification').val();

        $.post("{{ url('get-course-by-center') }}", {
            center_id: center_id,
            qua: qua,
            _token: '{{ csrf_token() }}'
        }, function(result) {
            $('#course').html('<option value="">Select Course</option>');
            $.each(result.courses, function(key, value) {
                $('#course').append('<option value="'+value.id+'">'+value.name+'</option>');
            });
        });
    });

    $('#course').on('change', function() {
        var course_id = this.value;

        $.post("{{ url('get-duration-by-course') }}", {
            course_id: course_id,
            _token: '{{ csrf_token() }}'
        }, function(result) {
            $('#duration').html('<option value="">Select Duration</option>');
            $.each(result.durations, function(key, value) {
                $('#duration').append('<option value="'+value.id+'">'+value.name+'</option>');
            });
        });
    });

});

/* ── Sirf form download karo ── */
function downloadForm() {
    window.print();
}
</script>

</body>
</html>