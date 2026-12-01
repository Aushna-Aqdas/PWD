<?php
header('X-Frame-Options: ALLOW-FROM https://swd.punjab.gov.pk/');
header("Content-Security-Policy: frame-ancestors 'self' https://swd.punjab.gov.pk/;");
?>
<!DOCTYPE html>
<html lang="en" class="notranslate" translate="no">

<head>
    <meta charset="UTF-8">
    <title>SW&BM</title>
    <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <meta name="googlebot" content="notranslate">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <style type="text/css">
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7fc;
            background-image: url('https://dpmis.punjab.gov.pk/images/okk.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.79);
            z-index: -1;
        }

        header.main-header {
            background-color: #1a2a44;
            padding: 8px 0;
            border-bottom: 1px solid #2d3a5a;
        }

        .navbar {
            background-color: transparent !important;
        }

        #navbar-logo {
            width: 75px;
            height: auto;
            border-radius: 8px;
        }

        .navbar h1 {
            font-size: 28px;
            font-weight: 600;
            color: #ffffff;
            margin: 0;
            line-height: 1.2;
        }

        .navbar .btn {
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        .btn-info {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #fff;
        }

        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
            color: #fff;
        }

        .eye-catching-container {
            margin-top: 3rem;
            padding: 0 15px;
        }

        .stunning-card {
            border: none;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: #1a2a44;
            padding: 20px;
            border-bottom: none;
        }

        .card-header h2 {
            font-size: 24px;
            font-weight: 600;
            color: #ffffff;
            margin: 0;
        }

        .card-body {
            padding: 2rem;
            background: #ffffff;
        }

        .form-text {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 12px;
        }

        .form-group p {
            font-size: 16px;
            font-weight: 500;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 12px;
            font-size: 16px;
            background-color: #f9fafb;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .btn-pulse {
            background: #1a2a44;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 16px;
            font-weight: 500;
            color: #ffffff;
            transition: background-color 0.3s ease;
        }

        .btn-pulse:hover {
            background: #3b82f6;
        }

        .text-danger {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 16px;
        }

        .modal-content {
            border-radius: 12px;
            border: none;
        }

        .modal-header {
            background: #1a2a44;
            color: #ffffff;
            border-bottom: none;
            padding: 16px 24px;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        .modal-body {
            padding: 24px;
            font-size: 16px;
            color: #1f2937;
        }

        .modal-footer {
            border-top: none;
            padding: 16px 24px;
        }

        .modal-footer .btn {
            border-radius: 6px;
            font-weight: 500;
        }

        .switch-field {
            padding: 20px 0;
            overflow: hidden;
        }

        .switch-field label {
            width: 80px;
            background-color: #e5e7eb;
            color: #1f2937;
            font-size: 14px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        .switch-field input:checked+label {
            background-color: #3b82f6;
            color: #ffffff;
            border-color: #3b82f6;
        }

        .switch-field label:first-of-type {
            border-radius: 6px 0 0 6px;
        }

        .switch-field label:last-of-type {
            border-radius: 0 6px 6px 0;
        }

        .mobile-menu-btn {
            display: none;
            font-size: 20px;
            color: #ffffff;
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            line-height: 1;
        }

        .mobile-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #1a2a44;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            min-width: 200px;
        }

        .mobile-menu .nav-link {
            display: block;
            padding: 8px 16px;
            color: #ffffff;
            text-align: left;
            font-weight: 500;
            border-bottom: 1px solid #2d3a5a;
            text-decoration: none;
        }

        .mobile-menu .nav-link:last-child {
            border-bottom: none;
        }

        .mobile-menu .nav-link:hover {
            background-color: #3b82f6;
        }

        /* CNIC Expiry Notice Styles */
        .cnic-notice-card {
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
            overflow: hidden;
            margin-top: 2rem;
            margin-bottom: 2rem;
            border-left: 5px solid #f59e0b;
        }

        .notice-header {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            padding: 16px 20px;
            border-bottom: none;
        }

        .notice-header h3 {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .notice-icon {
            font-size: 24px;
            margin-right: 10px;
        }

        .notice-body {
            padding: 20px;
            background: #fffbeb;
        }

        .notice-title {
            font-size: 16px;
            font-weight: 600;
            color: #92400e;
            margin-bottom: 12px;
        }

        .notice-body p {
            font-size: 14px;
            color: #78350f;
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .notice-steps {
            background: #ffffff;
            border-radius: 8px;
            padding: 16px;
            margin-top: 16px;
            border: 1px solid #fde68a;
        }

        .notice-steps h4 {
            font-size: 15px;
            font-weight: 600;
            color: #92400e;
            margin-bottom: 12px;
        }

        .notice-steps ol {
            margin: 0;
            padding-left: 20px;
        }

        .notice-steps li {
            font-size: 14px;
            color: #78350f;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .notice-steps li:last-child {
            margin-bottom: 0;
        }

        /* Bilingual Notice Styles */
        .bilingual-notice {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .language-section {
            flex: 1;
            min-width: 300px;
        }

        .urdu-text {
            direction: rtl;
            text-align: right;
            font-family: 'Jameel Noori Nastaleeq', 'Alvi Lahori Nastaleeq', 'Urdu Typesetting', 'Noto Nastaliq Urdu', serif;
            font-size: 15px;
            line-height: 1.8;
        }

        .urdu-title {
            direction: rtl;
            text-align: right;
            font-family: 'Jameel Noori Nastaleeq', 'Alvi Lahori Nastaleeq', 'Urdu Typesetting', 'Noto Nastaliq Urdu', serif;
            font-weight: 600;
        }

        .urdu-steps {
            direction: rtl;
            text-align: right;
            font-family: 'Jameel Noori Nastaleeq', 'Alvi Lahori Nastaleeq', 'Urdu Typesetting', 'Noto Nastaliq Urdu', serif;
        }

        .urdu-steps ol {
            padding-right: 20px;
            padding-left: 0;
        }

        @media (max-width: 767px) {
            .navbar .ml-auto {
                display: none;
            }

            .mobile-menu-btn {
                display: inline-block;
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
            }

            .mobile-menu.active {
                display: block;
                top: calc(100% + 2px);
            }

            .navbar h1 {
                font-size: 16px;
                margin: 0 10px;
            }

            .navbar .navbar-brand {
                position: absolute;
                align-items: center;
                top: 5%;
            }

            #navbar-logo {
                width: 35px;
                height: auto;
                border-radius: 8px;
            }

            body {
                background-size: cover;
            }

            .eye-catching-container {
                margin-top: 2rem;
                padding: 0 10px;
            }

            .stunning-card {
                margin: 0 10px;
            }

            .card-header h2 {
                font-size: 20px;
            }

            .card-body {
                padding: 1.5rem;
            }

            .form-text {
                font-size: 12px;
            }

            .form-group p {
                font-size: 14px;
            }

            .form-control {
                padding: 10px;
                font-size: 14px;
            }

            .btn-pulse {
                padding: 10px;
                font-size: 14px;
            }

            .col-md-8 {
                max-width: 100%;
            }

            .col-md-6 {
                max-width: 87%;
            }

            .font-weight-bold {
                margin-left: 45px;
                font-size: 14px;
            }

            .modal-body {
                padding: 16px;
                font-size: 14px;
            }

            .modal-header {
                padding: 12px 16px;
            }

            .modal-title {
                font-size: 16px;
            }

            .modal-footer {
                padding: 12px 16px;
            }

            .modal-footer .btn {
                padding: 6px 12px;
                font-size: 14px;
            }

            .navbar {
                display: flex;
                align-items: center;
                min-height: 48px;
                padding: 0 10px;
            }

            .navbar-collapse {
                display: flex !important;
                justify-content: center;
                align-items: center;
                flex-grow: 1;
                min-height: unset;
            }

            /* Mobile styles for notice */
            .cnic-notice-card {
                margin: 1.5rem 10px 0 10px;
            }

            .notice-header h3 {
                font-size: 16px;
            }

            .notice-icon {
                font-size: 20px;
                margin-right: 8px;
            }

            .notice-body {
                padding: 16px;
            }

            .notice-title {
                font-size: 14px;
            }

            .notice-body p {
                font-size: 13px;
            }

            .notice-steps {
                padding: 12px;
            }

            .notice-steps h4 {
                font-size: 14px;
            }

            .notice-steps li {
                font-size: 13px;
            }

            /* Mobile styles for bilingual notice */
            .bilingual-notice {
                flex-direction: column;
                gap: 15px;
            }

            .language-section {
                min-width: 100%;
            }

            .urdu-text {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <header class="main-header">
        <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand" href="https://dpmis.punjab.gov.pk/">
                <img src="https://dpmis.punjab.gov.pk/frontside/dist/img/favicon.jpeg" id="navbar-logo">
            </a>
            <div class="collapse navbar-collapse justify-content-center">
                <h1><b class="desktop-heading">Himmat Card Verification</b><b class="mobile-heading d-none">HC
                        Verification</b></h1>
            </div>
            <div class="ml-auto">
                <a href="{{ url('/faqs') }}" class="btn btn-info mx-2">FAQs</a>
                <a href="{{ url('/disclaimer') }}" class="btn btn-warning mx-2">Disclaimer</a>
                <a href="{{ url('/public-complaint') }}" class="btn btn-danger mx-2">Complaint</a>
            </div>
            <button class="mobile-menu-btn" aria-label="Toggle mobile menu">
                <span>☰</span>
            </button>
            <div class="mobile-menu">
                <a href="{{ url('/faqs') }}" class="nav-link">FAQs</a>
                <a href="{{ url('/disclaimer') }}" class="nav-link">Disclaimer</a>
                <a href="{{ url('/public-complaint') }}" class="nav-link">Complaint</a>
            </div>
        </nav>
    </header>

    <div class="container mt-5 eye-catching-container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Main Card -->
                <div class="card stunning-card">
                    <div class="card-header">
                        <h2>Check Himmat Card Status</h2>
                    </div>
                    <div class="card-body">
                        <h5 class="text-muted mb-3">CNIC Number</h5>
                        <form action="/himmatcardverifycheck" method="POST" id="himmatcard">
                            @csrf
                            <div id="CNIC" class="form-group mt-3">
                                <small class="form-text text-muted mb-2">Please Enter PWD CNIC (13 digits) to check your
                                    eligibility for Himmat Card and Camp Office</small>
                                <div class="row pl-4">
                                    <p class="font-weight-bold">Enter PWD CNIC</p>
                                    <div class="col-12 col-md-6">
                                        <input type="number" placeholder="CNIC Number" class="form-control input-glow"
                                            id="cnic" name="cnic" maxlength="13" style="text-align: center"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pulse btn-lg btn-block">Submit</button>
                        </form>

                        @if ($errors->any())
                            <div class="alert alert-danger text-center mt-4 p-3 shadow-sm rounded">
                                <h5 class="font-weight-bold mb-0">{{ $errors->first() }}</h5>
                            </div>
                        @endif

                        @if (Session::has('error'))
                            @php
                                $errorMsg = Session::get('error');
                                $isInfoNotice = str_contains($errorMsg, 'eligible but not shortlisted') || 
                                                str_contains($errorMsg, 'pending') || 
                                                str_contains($errorMsg, 'assigned') || 
                                                str_contains($errorMsg, 'pushed for new account opening') || 
                                                str_contains($errorMsg, 'progress');
                            @endphp
                            <div class="alert {{ $isInfoNotice ? 'alert-info' : 'alert-danger' }} text-center mt-4 p-3 shadow-sm rounded session-error" data-error="{{ $errorMsg }}" style="{{ $isInfoNotice ? 'background: #eff6ff; border: 1px solid #bfdbfe; border-left: 6px solid #2563eb;' : 'background: #fff5f5; border: 1px solid #feb2b2; border-left: 6px solid #e53e3e;' }}">
                                <h5 class="{{ $isInfoNotice ? 'text-primary' : 'text-danger' }} font-weight-bold mb-1" style="font-size: 1.15rem;">
                                    <i class="fas {{ $isInfoNotice ? 'fa-info-circle' : 'fa-exclamation-circle' }} mr-1"></i> {{ $errorMsg }}
                                </h5>
                                @if (Session::has('desc'))
                                    <p class="mb-0 mt-2 font-weight-bold" style="color: {{ $isInfoNotice ? '#1e40af' : '#c53030' }}; font-size: 1.05rem; direction: rtl;">
                                        {{ Session::get('desc') }}
                                    </p>
                                @endif
                            </div>
                        @endif

                        @if (Session::has('status') || Session::has('success'))
                            @php
                                $statusMsg = Session::get('status') ?? Session::get('success');
                            @endphp
                            <div class="alert alert-success text-center mt-4 p-3 shadow-sm rounded" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 6px solid #16a34a;">
                                <h5 class="font-weight-bold mb-1 text-success" style="font-size: 1.15rem;">
                                    <i class="fas fa-check-circle mr-1"></i> {{ $statusMsg }}
                                </h5>
                                @if (Session::has('desc'))
                                    <p class="mb-0 mt-2 font-weight-bold" style="color: #15803d; font-size: 1.05rem; direction: rtl;">
                                        {{ Session::get('desc') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- CNIC Expiry Notice - Bilingual Version -->
            <div class="card cnic-notice-card">
                <div class="notice-header">
                    <h3>
                        Important Notice - Expired CNIC Issue
                    </h3>
                </div>
                <div class="notice-body">
                    <div class="bilingual-notice">
                        <!-- English Section -->
                        <div class="language-section">
                            <p class="notice-title">Payment Disbursement Error: Invalid Customer Data</p>
                            <p>
                                During the top-up process, some payments could not be disbursed due to expired CNICs.
                                If you are affected by this issue, your CNIC has expired and needs to be renewed.
                            </p>
                            <div class="notice-steps">
                                <h4>Resolution Steps:</h4>
                                <ol>
                                    <li>Renew your CNIC from NADRA immediately</li>
                                    <li>Visit the nearest Bank of Punjab (BOP) Agent</li>
                                    <li>Complete biometric verification (Proof of Life)</li>
                                    <li>Contact the relevant department with your renewed CNIC number</li>
                                </ol>
                                <p style="margin-top: 12px; margin-bottom: 0; font-weight: 600;">
                                    After completing these steps, your payment will be processed in the next top-up cycle.
                                </p>
                            </div>
                        </div>

                        <!-- Urdu Section -->
                        <div class="language-section">
                            <p class="notice-title urdu-title">ادائیگی میں رکاوٹ: صارف کے کوائف کی تصدیق درکار ہے (Invalid Customer Data)</p>
                            <p class="urdu-text">
                                ٹاپ اپ کے عمل کے دوران کچھ ادائیگیاں شناختی کارڈ کی میعاد ختم ہونے کی وجہ سے جاری نہیں کی جا سکیں۔
                                اگر آپ اس مسئلے کا شکار ہیں تو نادرا ریکارڈ میں آپ کے شناختی کارڈ کی میعاد ختم ہو چکی ہے، جس کی فوری تجدید ضروری ہے۔
                            </p>
                            <div class="notice-steps urdu-steps" style="padding: 27px 16px !important; margin-top: 39px !important;">
                                <h4 class="urdu-title">حل کے لیے طریقہ کار:</h4>
                                <ol>
                                    <li>فوری طور پر نادرا سے اپنے شناختی کارڈ کی تجدید کروائیں</li>
                                    <li>قریبی بینک آف پنجاب (BOP) برانچ یا ایجنٹ سے رجوع کریں</li>
                                    <li>بائیومیٹرک تصدیق یعنی ثبوتِ حیات (Proof of Life / POL) مکمل کروائیں</li>
                                    <li>اپنے تجدید شدہ شناختی کارڈ کے ساتھ متعلقہ سوشل ویلفیئر دفتر کو مطلع کریں</li>
                                </ol>
                                <p style="margin-top: 12px; margin-bottom: 0; font-weight: 600;" class="urdu-text">
                                    یہ تصدیق مکمل ہونے کے بعد آپ کی ادائیگی آئندہ ٹاپ اپ شیڈول میں کامیابی سے جاری کر دی جائے گی۔
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cnicModal" tabindex="-1" role="dialog" aria-labelledby="cnicModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cnicModalLabel">CNIC Validation Error</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>The CNIC entered must be exactly 13 digits and belong to a Person with Disability (PWD), not a
                        guardian.</p>
                    <p>شناختی کارڈ نمبر 13 ہندسوں کا ہونا چاہیے اور معذور فرد کا ہونا چاہیے، سرپرست کا نہیں۔</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            // Check for server-side PWD registration error
            var sessionError = $('.session-error').data('error');
            if (sessionError === 'You are not registered as PWD.') {
                $('#cnicModal').modal('show');
            }

            // Form submission validation
            $('#himmatcard').on('submit', function(e) {
                var cnicValue = $('#cnic').val().trim();
                // CNIC must be exactly 13 digits
                var cnicRegex = /^\d{13}$/;
                if (!cnicValue || !cnicRegex.test(cnicValue)) {
                    e.preventDefault();
                    $('#cnicModal').modal('show');
                }
            });

            // Prevent typing non-numeric characters and enforce 13-digit limit
            $('#cnic').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, ''); // Allow only numbers
                if (this.value.length > 13) {
                    this.value = this.value.slice(0, 13); // Truncate to 13 digits
                }
            });

            $('#regdt').on('change', function() {
                var regdt_id = this.value;
                $("#regd").html('');
                $.ajax({
                    url: "{{ url('Regd-b') }}",
                    type: "POST",
                    data: {
                        regdt_id: regdt_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#regd').html('<option value="">Select District</option>');
                        $.each(result.regds, function(key, value) {
                            $("#regd").append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                        $('#regb').html('<option value="">Select District First</option>');
                    }
                });
            });

            $('#regd').on('change', function() {
                var regd_id = this.value;
                $("#regb").html('');
                $.ajax({
                    url: "{{ url('Regb') }}",
                    type: "POST",
                    data: {
                        regd_id: regd_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#regb').html('<option value="">Select Medical Board</option>');
                        $.each(result.regbs, function(key, value) {
                            $("#regb").append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                    }
                });
            });

            // Mobile menu toggle
            $('.mobile-menu-btn').on('click', function() {
                $('.mobile-menu').toggleClass('active');
            });

            // Close mobile menu when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.mobile-menu, .mobile-menu-btn').length) {
                    $('.mobile-menu').removeClass('active');
                }
            });

            // Toggle heading text based on screen size
            if ($(window).width() <= 767) {
                $('.desktop-heading').addClass('d-none');
                $('.mobile-heading').removeClass('d-none');
            } else {
                $('.desktop-heading').removeClass('d-none');
                $('.mobile-heading').addClass('d-none');
            }

            // Handle window resize
            $(window).resize(function() {
                if ($(window).width() <= 767) {
                    $('.desktop-heading').addClass('d-none');
                    $('.mobile-heading').removeClass('d-none');
                } else {
                    $('.desktop-heading').removeClass('d-none');
                    $('.mobile-heading').addClass('d-none');
                }
            });
        });
    </script>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-MEJMNHHFKH');
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-259002773-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-259002773-1');
    </script>
</body>

</html>
