<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Challan - {{ $building->buildingname }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap');

        :root {
            --govt-primary: #1a5f23;
            --govt-secondary: #2e7d32;
            --govt-accent: #4caf50;
            --govt-light: #e8f5e9;
            --govt-dark: #0d3b13;
            --success-color: #2e7d32;
            --danger-color: #c62828;
            --warning-color: #f57c00;
            --info-color: #0288d1;
            --bg-gradient: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 50%, #a5d6a7 100%);
            --card-shadow: 0 8px 32px rgba(26, 95, 35, 0.12);
            --hover-shadow: 0 12px 48px rgba(26, 95, 35, 0.18);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-gradient);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 2rem 0;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 10% 20%, rgba(255, 255, 255, 0.3) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(255, 255, 255, 0.2) 0%, transparent 40%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .challan-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 0;
            margin: 0 auto;
            max-width: 1200px;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
            border: 3px solid var(--govt-primary);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);
            color: white;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
            border-bottom: 4px solid #ffd700;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -10%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .header-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
        }

        .logo-section {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .govt-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 0.5rem;
        }

        .govt-logo i {
            font-size: 2.5rem;
            color: var(--govt-primary);
        }

        .header-text {
            text-align: center;
        }

        .govt-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .dept-name {
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 1.5px;
            opacity: 0.95;
            margin-bottom: 0.25rem;
        }

        .challan-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 2px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .reference-number {
            background: rgba(255, 255, 255, 0.15);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            display: inline-block;
            margin-top: 0.75rem;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .content-wrapper {
            padding: 2.5rem;
        }

        .building-info {
            background: linear-gradient(135deg, var(--govt-light) 0%, #c8e6c9 100%);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 5px solid var(--govt-primary);
            box-shadow: 0 4px 15px rgba(26, 95, 35, 0.08);
            position: relative;
        }

        .building-info::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(26, 95, 35, 0.05) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .building-info h5 {
            color: var(--govt-primary);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1.25rem;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .building-info p {
            margin-bottom: 0.9rem;
            display: flex;
            align-items: flex-start;
            color: var(--govt-dark);
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        .building-info p:last-child {
            margin-bottom: 0;
        }

        .building-info i {
            color: var(--govt-primary);
            width: 24px;
            font-size: 1rem;
            margin-right: 0.75rem;
            margin-top: 0.2rem;
        }

        .section-header {
            background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 3px 10px rgba(26, 95, 35, 0.15);
        }

        .table-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(26, 95, 35, 0.1);
            margin-bottom: 2.5rem;
            border: 2px solid #c8e6c9;
        }

        .table {
            margin: 0;
            font-size: 0.92rem;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--govt-secondary) 0%, var(--govt-primary) 100%);
            color: white;
            border: none;
            padding: 1.1rem 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.8px;
            white-space: nowrap;
            font-family: 'Poppins', sans-serif;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--govt-light);
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background: linear-gradient(to right, #f1f8e9 0%, var(--govt-light) 100%);
            transform: translateX(3px);
            box-shadow: -3px 0 0 var(--govt-accent);
        }

        .table td {
            padding: 1.1rem 1rem;
            vertical-align: middle;
            border-color: transparent;
            color: var(--govt-dark);
        }

        .factor-image {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(26, 95, 35, 0.15);
            border: 2px solid #c8e6c9;
        }

        .factor-image:hover {
            transform: scale(1.12);
            box-shadow: 0 6px 20px rgba(26, 95, 35, 0.3);
            border-color: var(--govt-accent);
        }

        .badge-assessment {
            padding: 0.55rem 1.1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .bg-success {
            background: linear-gradient(135deg, var(--success-color) 0%, var(--govt-accent) 100%) !important;
            color: white !important;
        }

        .bg-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, #d32f2f 100%) !important;
            color: white !important;
        }

        .bg-warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #fb8c00 100%) !important;
            color: white !important;
        }

        .timer {
            font-family: 'Courier New', monospace;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--govt-dark);
            padding: 0.7rem 1rem;
            background: linear-gradient(135deg, var(--govt-light) 0%, #c8e6c9 100%);
            border-radius: 8px;
            display: inline-block;
            min-width: 115px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(26, 95, 35, 0.15);
            border: 2px solid var(--govt-accent);
        }

        .timer-warning {
            color: var(--warning-color);
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            border-color: var(--warning-color);
        }

        .timer-danger {
            color: var(--danger-color);
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            border-color: var(--danger-color);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }

        .total-row {
            background: linear-gradient(135deg, var(--govt-light) 0%, #c8e6c9 100%);
            font-weight: 700;
            border-top: 3px solid var(--govt-primary);
        }

        .total-row td {
            padding: 1.4rem 1rem;
            font-size: 1.12rem;
            color: var(--govt-primary);
        }

        /* Payment Section Styles */
        .payment-row {
            background: linear-gradient(135deg, #f1f8e9 0%, #e8f5e8 100%) !important;
        }

        .payment-section {
            border-left: 5px solid var(--govt-accent) !important;
            background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
            border-radius: 12px;
            border: 2px solid var(--govt-accent);
        }

        .payment-btn {
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--govt-accent) 0%, var(--govt-secondary) 100%);
            border: none;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .payment-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
            color: white;
            background: linear-gradient(135deg, var(--govt-secondary) 0%, var(--govt-accent) 100%);
        }

        .payment-status {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .info-card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(26, 95, 35, 0.1);
            transition: all 0.3s ease;
            border: 2px solid #c8e6c9;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
            border-color: var(--govt-accent);
        }

        .info-card .card-header {
            background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);
            color: white;
            border: none;
            padding: 1.25rem 1.5rem;
        }

        .info-card .card-title {
            color: white;
            font-weight: 600;
            font-size: 1.05rem;
            margin: 0;
            display: flex;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .info-card .card-title i {
            margin-right: 0.75rem;
            font-size: 1.2rem;
        }

        .info-card .card-body {
            padding: 1.5rem;
            background: #fafafa;
        }

        .info-card p {
            margin-bottom: 1rem;
            color: var(--govt-dark);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .info-card p:last-child {
            margin-bottom: 0;
        }

        .info-card strong {
            color: var(--govt-primary);
            font-weight: 600;
        }

        .upload-btn {
            font-size: 0.88rem;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 2px solid var(--govt-primary);
            background: white;
            color: var(--govt-primary);
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(26, 95, 35, 0.15);
        }

        .upload-btn:hover {
            background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(26, 95, 35, 0.3);
        }

        .submit-btn {
            font-size: 0.88rem;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            margin-left: 0.75rem;
            background: linear-gradient(135deg, var(--govt-secondary) 0%, var(--govt-accent) 100%);
            border: none;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(26, 95, 35, 0.2);
            transition: all 0.3s ease;
            color: white;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(26, 95, 35, 0.35);
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .badge.bg-info {
            background: linear-gradient(135deg, var(--info-color) 0%, #03a9f4 100%) !important;
        }

        .modal-content {
            border-radius: 16px;
            border: 3px solid var(--govt-primary);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);
            color: white;
            padding: 1.5rem;
            border: none;
        }

        .modal-header .modal-title {
            font-weight: 600;
            font-size: 1.3rem;
            font-family: 'Poppins', sans-serif;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-body img {
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(26, 95, 35, 0.2);
            border: 2px solid #c8e6c9;
        }

        .upload-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 95, 35, 0.92);
            backdrop-filter: blur(8px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .upload-overlay.active {
            display: flex;
        }

        .upload-loader {
            background: white;
            padding: 3rem 2.5rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: scaleIn 0.3s ease;
            border: 3px solid var(--govt-primary);
        }

        @keyframes scaleIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .upload-loader .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid var(--govt-light);
            border-top: 5px solid var(--govt-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .upload-loader h5 {
            font-weight: 700;
            color: var(--govt-primary);
            margin-bottom: 0.5rem;
            font-family: 'Poppins', sans-serif;
        }

        @media (max-width: 992px) {
            .content-wrapper { padding: 2rem; }
            .info-cards { grid-template-columns: 1fr; }
            .header-content { flex-direction: column; gap: 1rem; }
        }

        @media (max-width: 768px) {
            body { padding: 1rem 0.5rem; }
            .content-wrapper { padding: 1.5rem; }
            .header { padding: 2rem 1.5rem; }
            .challan-title { font-size: 1.5rem; }
            .govt-title { font-size: 1.1rem; }
            .table-container { overflow-x: auto; }
            .table { font-size: 0.82rem; }
            .table thead th { padding: 0.9rem 0.75rem; font-size: 0.72rem; }
            .table td { padding: 0.9rem 0.75rem; }
            .factor-image { width: 85px; height: 68px; }
            .timer { font-size: 1rem; padding: 0.6rem 0.8rem; min-width: 100px; }
            .payment-btn { padding: 0.7rem 1.5rem; font-size: 1rem; }
        }
    </style>
</head>

<body>
    <!-- Upload Loading Overlay -->
    <div class="upload-overlay" id="uploadOverlay">
        <div class="upload-loader">
            <div class="spinner"></div>
            <h5>Capturing Location & Uploading...</h5>
            <p class="text-muted mb-0">Please wait while we process your image</p>
        </div>
    </div>

    <div class="container">
        <div class="challan-container">
            <div class="header">
                <div class="header-content">
                    <div class="logo-section">
                        <div class="govt-logo">
                            <i class="fas fa-building-circle-check"></i>
                        </div>
                    </div>
                    <div class="challan-title">OFFICIAL CHALLAN</div>
                </div>
            </div>

            <div class="content-wrapper">
                <!-- Building Information -->
                <div class="building-info">
                    <h5><i class="fas fa-building"></i>Building Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><i class="fas fa-signature"></i><strong>Building Name:</strong>
                                {{ $building->buildingname }}</p>
                            <p><i class="fas fa-location-dot"></i><strong>Address:</strong>
                                {{ $building->buildingaddress }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><i class="fas fa-home"></i><strong>Type:</strong> {{ $building->buildingtype }}</p>
                            <p><i class="fas fa-key"></i><strong>Ownership:</strong> {{ $building->buildingownership }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Violations Section -->
                <div class="section-header">
                    <i class="fas fa-exclamation-triangle"></i>
                    Violations & Compliance Status
                </div>

                <!-- Factors Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Factor / Violation</th>
                                    <th>Assessment</th>
                                    <th>Current Picture</th>
                                    <th>Updated Picture</th>
                                    <th>Resolution Time</th>
                                    <th>Fine (PKR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($factorsWithTime as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $item['factor']->factor }}</strong></td>
                                        <td>
                                            @if ($item['factor']->assessment === 'yes')
                                                <span class="badge-assessment bg-success text-white">
                                                    <i class="fas fa-check-circle"></i> Compliant
                                                </span>
                                            @elseif($item['factor']->assessment === 'no')
                                                <span class="badge-assessment bg-danger text-white">
                                                    <i class="fas fa-times-circle"></i> Non-Compliant
                                                </span>
                                            @elseif($item['factor']->assessment === 'Needs Improvement')
                                                <span class="badge-assessment bg-warning text-white">
                                                    <i class="fas fa-exclamation-triangle"></i> Needs Action
                                                </span>
                                            @else
                                                <span class="badge-assessment bg-secondary text-white">
                                                    <i class="fas fa-question-circle"></i>
                                                    {{ $item['factor']->assessment ?? 'Unknown' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item['factor']->picture)
                                                <img src="{{ asset('assets/buildingassessment/pictures/' . $item['factor']->picture) }}"
                                                    alt="Violation Evidence" class="factor-image" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal"
                                                    data-bs-image="{{ asset('assets/buildingassessment/pictures/' . $item['factor']->picture) }}"
                                                    data-bs-factor="{{ $item['factor']->factor }}">
                                            @else
                                                <span class="text-muted"><i class="fas fa-image me-1"></i>No
                                                    image</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item['factor']->updatedpicture)
                                                <div class="uploaded-image-container">
                                                    <img src="{{ asset('assets/buildingassessment/updatedpictures/' . $item['factor']->updatedpicture) }}"
                                                        alt="Updated Evidence" class="factor-image"
                                                        data-bs-toggle="modal" data-bs-target="#imageModal"
                                                        data-bs-image="{{ asset('assets/buildingassessment/updatedpictures/' . $item['factor']->updatedpicture) }}"
                                                        data-bs-factor="{{ $item['factor']->factor }} (Updated)">
                                                </div>
                                            @else
                                                <form class="update-picture-form" enctype="multipart/form-data"
                                                    data-factor-id="{{ $item['factor']->id }}">
                                                    @csrf
                                                    <input type="hidden" name="factor_id"
                                                        value="{{ $item['factor']->id }}">
                                                    <input type="file" name="updatedpicture"
                                                        id="updatedpicture_{{ $item['factor']->id }}" class="d-none"
                                                        accept="image/*">
                                                    <label for="updatedpicture_{{ $item['factor']->id }}"
                                                        class="btn btn-outline-primary upload-btn">
                                                        <i class="fas fa-upload me-1"></i> Upload
                                                    </label>
                                                    <button type="submit" class="btn btn-success submit-btn d-none">
                                                        <i class="fas fa-check me-1"></i> Submit
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="timer" id="timer-{{ $item['factor']->id }}"
                                                data-hours="{{ $item['resolution_time'] * 24 }}"
                                                data-first-viewed="{{ $building->first_viewed_at ? \Carbon\Carbon::parse($building->first_viewed_at)->timestamp : now()->timestamp }}">
                                                {{ $item['resolution_time'] * 24 }}:00:00
                                            </div>
                                            <small class="text-muted d-block mt-1">{{ $item['resolution_time'] }}
                                                days</small>
                                        </td>
                                        <td class="fw-bold">{{ number_format($item['factor']->fine, 2) }}</td>
                                    </tr>
                                @endforeach

                                <!-- Total Row -->
                                <tr class="total-row">
                                    <td colspan="6" class="text-end"><strong><i
                                                class="fas fa-calculator me-2"></i>Total Fine Amount:</strong></td>
                                    <td class="text-danger"><strong>PKR {{ number_format($totalFine, 2) }}</strong>
                                    </td>
                                </tr>

                                <!-- Payment Section -->
                                <tr class="payment-row">
                                    <td colspan="7" class="text-center">
                                        <div class="payment-section p-4">
                                            <h5 class="mb-3" style="color: var(--govt-secondary);">
                                                <i class="fas fa-credit-card me-2"></i>Pay Your Challan Online
                                            </h5>

                                            @php
                                                $existingPayment = \App\Models\BuildingPayment::where('building_id', $building->id)
                                                    ->where('status', 'PAID')
                                                    ->first();
                                            @endphp

                                            @if($existingPayment)
                                                <div class="alert alert-success mb-3">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    <strong>Payment Already Processed</strong><br>
                                                    <div class="mt-2">
                                                        <strong>Challan No:</strong> {{ $existingPayment->vouchernumber }}<br>
                                                        <strong>Amount Paid:</strong> PKR {{ number_format($existingPayment->amountPaid, 2) }}<br>
                                                        <strong>Paid Date:</strong> {{ \Carbon\Carbon::parse($existingPayment->paidDate)->format('F j, Y') }}<br>
                                                        <strong>Status:</strong> <span class="badge bg-success">PAID</span>
                                                    </div>
                                                </div>
                                                <button class="btn btn-outline-success btn-lg" disabled>
                                                    <i class="fas fa-check me-2"></i>Payment Completed
                                                </button>
                                            @else
                                                <p class="mb-3" style="color: var(--govt-secondary);">
                                                    Total Amount Due: <strong>PKR {{ number_format($totalFine, 2) }}</strong>
                                                </p>
                                                <a href="{{ route('challan.payment', $building->id) }}" class="btn btn-success btn-lg payment-btn">
                                                    <i class="fas fa-lock me-2"></i>Pay Now Securely
                                                </a>
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-shield-alt me-1"></i>Secure payment processed by Government Payment Gateway
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="section-header">
                    <i class="fas fa-info-circle"></i>
                    Challan Details & Contact Information
                </div>

                <div class="info-cards">
                    <div class="info-card card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-file-invoice"></i>Challan Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Issue Date:</strong> {{ date('F j, Y, g:i a') }}</p>
                            <p><strong>Reference ID:</strong> CH-{{ $building->id }}-{{ date('YmdHis') }}</p>
                            <p><strong>Status:</strong>
                                @if($existingPayment)
                                    <span class="badge bg-success">PAID</span>
                                @else
                                    <span class="badge bg-warning">AWAITING PAYMENT</span>
                                @endif
                            </p>
                            <p class="mb-0"><strong>Authority:</strong> Building Control Authority, Punjab</p>
                        </div>
                    </div>

                    <div class="info-card card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-address-card"></i>Contact Details</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Focal Person:</strong> {{ $building->focalperson ?: 'Not specified' }}</p>
                            <p><strong>Contact Phone:</strong> {{ $building->phoneno ?: 'Not provided' }}</p>
                            <p><strong>Remarks:</strong> {{ $building->remarks ?: 'No remarks provided' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Instructions -->
                @if(!$existingPayment)
                <div class="building-info mt-4" style="background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); border-left-color: var(--warning-color);">
                    <h5 style="color: var(--warning-color);"><i class="fas fa-credit-card me-2"></i>Payment Instructions</h5>
                    <p style="color: #bf360c; margin-bottom: 0.5rem;">To complete your payment:</p>
                    <ul style="color: #bf360c; margin-left: 1.5rem; margin-bottom: 0;">
                        <li>Click the "Pay Now Securely" button above</li>
                        <li>Enter your 19-digit Consumer Number</li>
                        <li>Select your preferred payment method</li>
                        <li>Complete the payment through our secure gateway</li>
                        <li>Keep the transaction receipt for your records</li>
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel"><i class="fas fa-image me-2"></i>Evidence Photo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Evidence Photo" class="img-fluid">
                    <p id="modalFactor" class="mt-3 fw-bold" style="color: var(--govt-primary);"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize image modal
            const imageModal = document.getElementById('imageModal');
            if (imageModal) {
                imageModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const imageUrl = button.getAttribute('data-bs-image');
                    const factorName = button.getAttribute('data-bs-factor');

                    document.getElementById('modalImage').src = imageUrl;
                    document.getElementById('modalFactor').textContent = factorName;
                });
            }

            // Initialize all timers
            const timers = document.querySelectorAll('[id^="timer-"]');
            timers.forEach(timerElement => {
                const hours = parseInt(timerElement.getAttribute('data-hours'));
                const firstViewedTimestamp = parseInt(timerElement.getAttribute('data-first-viewed')) *
                1000;
                const resolutionTimeSeconds = hours * 3600;
                const startTime = new Date(firstViewedTimestamp);
                const endTime = new Date(startTime.getTime() + resolutionTimeSeconds * 1000);
                let totalSeconds = Math.max(0, Math.floor((endTime - Date.now()) / 1000));

                function updateTimer() {
                    if (totalSeconds <= 0) {
                        timerElement.innerHTML = "00:00:00";
                        timerElement.classList.add('timer-danger');
                        return;
                    }

                    totalSeconds--;

                    const hoursLeft = Math.floor(totalSeconds / 3600);
                    const minutesLeft = Math.floor((totalSeconds % 3600) / 60);
                    const secondsLeft = totalSeconds % 60;

                    timerElement.innerHTML =
                        `${String(hoursLeft).padStart(2, '0')}:${String(minutesLeft).padStart(2, '0')}:${String(secondsLeft).padStart(2, '0')}`;

                    if (hoursLeft < 24) {
                        timerElement.classList.remove('timer-warning');
                        timerElement.classList.add('timer-danger');
                    } else if (hoursLeft < 72) {
                        timerElement.classList.remove('timer-danger');
                        timerElement.classList.add('timer-warning');
                    }

                    setTimeout(updateTimer, 1000);
                }

                if (totalSeconds > 0) {
                    updateTimer();
                } else {
                    timerElement.innerHTML = "00:00:00";
                    timerElement.classList.add('timer-danger');
                }
            });

            // Handle file input change to show submit button
            $('input[type="file"]').on('change', function() {
                const form = $(this).closest('form');
                if (this.files && this.files[0]) {
                    const fileSize = this.files[0].size / 1024 / 1024;
                    if (fileSize > 2) {
                        alert('File size must be less than 2MB');
                        this.value = '';
                        return;
                    }
                    form.find('.submit-btn').removeClass('d-none');
                } else {
                    form.find('.submit-btn').addClass('d-none');
                }
            });

            // Handle form submission via AJAX with Geolocation
            $('.update-picture-form').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const fileInput = form.find('input[type="file"]')[0];

                if (!fileInput.files || !fileInput.files[0]) {
                    alert('Please select an image file');
                    return;
                }

                const formData = new FormData(this);
                const factorId = form.find('input[name="factor_id"]').val();
                const submitBtn = form.find('.submit-btn');
                const uploadBtn = form.find('.upload-btn');

                $('#uploadOverlay').addClass('active');
                submitBtn.prop('disabled', true);
                uploadBtn.addClass('disabled');

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            formData.append('latitude', position.coords.latitude);
                            formData.append('longitude', position.coords.longitude);
                            // formData.append('accuracy', position.coords.accuracy);

                            submitFormWithData(form, formData, submitBtn, uploadBtn);
                        },
                        function(error) {
                            console.error('Geolocation error:', error);
                            $('#uploadOverlay').removeClass('active');

                            let errorMessage =
                                'Location access is required to watermark the image with GPS coordinates.\n\n';

                            switch (error.code) {
                                case error.PERMISSION_DENIED:
                                    errorMessage +=
                                        'You denied location access. Please enable location permissions in your browser settings.';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    errorMessage +=
                                        'Location information is unavailable. Please check your device settings.';
                                    break;
                                case error.TIMEOUT:
                                    errorMessage += 'Location request timed out. Please try again.';
                                    break;
                                default:
                                    errorMessage += 'An unknown error occurred.';
                            }

                            if (confirm(errorMessage + '\n\nDo you want to try again?')) {
                                form.trigger('submit');
                            } else {
                                submitBtn.prop('disabled', false);
                                uploadBtn.removeClass('disabled');
                            }
                        }, {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                } else {
                    $('#uploadOverlay').removeClass('active');
                    alert(
                        'Geolocation is not supported by your browser. Please use a modern browser with GPS support.');
                    submitBtn.prop('disabled', false);
                    uploadBtn.removeClass('disabled');
                }
            });

            function submitFormWithData(form, formData, submitBtn, uploadBtn) {
                $.ajax({
                    url: '{{ route('factors.updatePicture') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#uploadOverlay').removeClass('active');

                        if (response.success) {
                            alert('✓ Picture uploaded successfully with GPS location!');
                            location.reload();
                        } else {
                            alert('Error uploading image: ' + response.message);
                            submitBtn.prop('disabled', false);
                            uploadBtn.removeClass('disabled');
                        }
                    },
                    error: function(xhr) {
                        $('#uploadOverlay').removeClass('active');

                        let errorMessage = 'Error uploading image. ';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage += xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage += Object.values(xhr.responseJSON.errors).flat().join(', ');
                        } else {
                            errorMessage += 'Please try again.';
                        }

                        alert(errorMessage);
                        submitBtn.prop('disabled', false);
                        uploadBtn.removeClass('disabled');
                    }
                });
            }
        });
    </script>
</body>

</html>
