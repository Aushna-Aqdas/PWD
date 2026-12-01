<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Assessment Details - Digital Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2a498a;
            --secondary-color: #4a7bcb;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-bg: #f8fafc;
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: #333;
            min-height: 100vh;
            padding: 20px;
        }

        .container-fluid {
            max-width: 1400px;
        }

        /* Header Section */
        .header-section {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border-radius: 15px;
            padding: 25px 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(100px, -100px);
        }

        .header-section h1 {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 1.8rem;
        }

        .header-section .subtitle {
            opacity: 0.9;
            font-size: 1rem;
        }

        /* Back Button */
        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Cards */
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .card-header-custom {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 18px 25px;
            border-bottom: none;
            font-weight: 600;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header-custom i {
            font-size: 1.3rem;
        }

        .card-body {
            padding: 25px;
        }

        /* Info Cards */
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--primary-color);
            height: 100%;
        }

        .info-card h6 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-card p {
            font-size: 1.1rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 0;
        }

        .info-card .value {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--secondary-color);
        }

        /* Status Badges */
        .status-badge {
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge-delivered {
            background: rgba(40, 167, 69, 0.15);
            color: var(--success-color);
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .badge-pending {
            background: rgba(255, 193, 7, 0.15);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        /* Device Card */
        .device-card {
            border-radius: 12px;
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #e9ecef;
            height: 100%;
        }

        .device-card.primary {
            border-top: 4px solid var(--primary-color);
        }

        .device-card.secondary {
            border-top: 4px solid var(--info-color);
        }

        .device-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Table Styling */
        .detail-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .detail-table tr {
            transition: background-color 0.2s ease;
        }

        .detail-table tr:hover {
            background-color: rgba(74, 123, 203, 0.05);
        }

        .detail-table th {
            font-weight: 600;
            color: #555;
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            width: 40%;
            background-color: #f8fafc;
        }

        .detail-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            font-weight: 500;
            color: #333;
        }

        .detail-table tr:last-child th,
        .detail-table tr:last-child td {
            border-bottom: none;
        }

        /* Alert Styling */
        .alert-custom {
            border-radius: 12px;
            border: none;
            box-shadow: var(--card-shadow);
            padding: 20px 25px;
        }

        /* Document Cards */
        .document-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
            height: 100%;
            transition: all 0.3s ease;
        }

        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .document-icon {
            margin-bottom: 15px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .document-info h6 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }

        .document-info .small {
            font-size: 0.75rem;
            margin-bottom: 10px;
        }

        .document-info .btn {
            margin: 0 3px;
            font-size: 0.8rem;
            padding: 5px 10px;
        }

        /* Photo Gallery */
        .photo-item {
            position: relative;
            width: 100%;
            height: 180px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            margin-bottom: 15px;
        }

        .photo-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .photo-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
        }

        .photo-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.7rem;
        }

        .photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px;
            font-size: 0.8rem;
        }

        /* Debug Panel */
        .debug-panel {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            border-left: 4px solid #6c757d;
            margin-bottom: 20px;
        }

        .debug-panel h6 {
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .debug-panel p {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-section {
                padding: 20px;
            }

            .header-section h1 {
                font-size: 1.5rem;
            }

            .card-body {
                padding: 20px;
            }

            .detail-table th,
            .detail-table td {
                padding: 10px;
                font-size: 0.9rem;
            }

            .photo-item {
                height: 150px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }

            .header-section {
                padding: 15px;
            }

            .card-body {
                padding: 15px;
            }

            .photo-item {
                height: 120px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        /* Print Styles */
        @media print {
            .back-btn, .debug-panel, .btn {
                display: none !important;
            }

            .card-custom {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="header-section">
            <a href="{{ url('/DD/vendor_cases') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Vendor Cases
            </a>
            <h1>Applicant Details</h1>
        </div>

        <!-- Error Message -->
        @if(isset($error))
            <div class="alert alert-danger alert-custom fade-in">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Error Loading Data</h5>
                        <p class="mb-0">{{ $error }}</p>
                    </div>
                </div>
            </div>
        @endif


        <!-- Main Content -->
        @if($vendorData)
        <div class="row fade-in">
            <!-- Applicant Information Card -->
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header card-header-custom">
                        <i class="fas fa-user-circle"></i> Applicant Information
                    </div>
                    <div class="card-body">
                        @if($applicantInfo)
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="info-card">
                                    <h6><i class="fas fa-user me-2"></i>Full Name</h6>
                                    <p class="value">{{ $applicantInfo->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="info-card">
                                    <h6><i class="fas fa-id-card me-2"></i>CNIC Number</h6>
                                    <p class="value">{{ $applicantInfo->cnic ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="info-card">
                                    <h6><i class="fas fa-phone me-2"></i>Phone Number</h6>
                                    <p class="value">{{ $applicantInfo->phone ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-warning alert-custom">
                            <i class="fas fa-exclamation-circle me-2"></i> No applicant information found for this record.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Patient Measurements -->
        <div class="row fade-in">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header card-header-custom">
                        <i class="fas fa-heartbeat"></i> Patient Measurements
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h6><i class="fas fa-ruler-vertical me-2"></i>Height</h6>
                                    <p class="value">
                                        @if(isset($vendorData->patient_height) && $vendorData->patient_height)
                                            {{ $vendorData->patient_height }} cm
                                        @else
                                            <span class="text-muted">Not Provided</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h6><i class="fas fa-weight me-2"></i>Weight</h6>
                                    <p class="value">
                                        @if(isset($vendorData->patient_weight) && $vendorData->patient_weight)
                                            {{ $vendorData->patient_weight }} kg
                                        @else
                                            <span class="text-muted">Not Provided</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Devices Section -->
        <div class="row fade-in">
            <!-- Primary Device -->
            <div class="col-lg-6 mb-4">
                <div class="card card-custom h-100">
                    <div class="card-header card-header-custom">
                        <i class="fas fa-award"></i> Primary Device
                    </div>
                    <div class="card-body">
                        <div class="device-card primary">
                            <h5 class="device-title"><i class="fas fa-prosthetic-leg me-2"></i> Device Details</h5>

                            <table class="detail-table">
                                <tr>
                                    <th>Laterality</th>
                                    <td>{{ $vendorData->laterality ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Amputation Type</th>
                                    <td>{{ $vendorData->amputation_type ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Prosthetic Side</th>
                                    <td>{{ $vendorData->prosthetic_side ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Model Name</th>
                                    <td>{{ $vendorData->model_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Serial Number</th>
                                    <td>
                                        @if($vendorData->serial_number)
                                            <code>{{ $vendorData->serial_number }}</code>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Device Status</th>
                                    <td>
                                        @if($vendorData->device_status)
                                            <span class="status-badge {{ $vendorData->device_status == 'Delivered' ? 'badge-delivered' : 'badge-pending' }}">
                                                {{ $vendorData->device_status }}
                                            </span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Delivery Date</th>
                                    <td>
                                        @if($vendorData->delivery_date)
                                            <i class="fas fa-calendar-check me-2 text-success"></i>
                                            {{ date('d M Y', strtotime($vendorData->delivery_date)) }}
                                        @else
                                            <span class="text-muted">Not Delivered</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Device (Conditional) -->
            @if($vendorData->second_model_name || $vendorData->second_serial_number)
            <div class="col-lg-6 mb-4">
                <div class="card card-custom h-100">
                    <div class="card-header card-header-custom">
                        <i class="fas fa-plus-square"></i> Second Device
                    </div>
                    <div class="card-body">
                        <div class="device-card secondary">
                            <h5 class="device-title"><i class="fas fa-prosthetic-leg me-2"></i> Additional Device</h5>

                            <table class="detail-table">
                                <tr>
                                    <th>Laterality</th>
                                    <td>{{ $vendorData->second_laterality ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Amputation Type</th>
                                    <td>{{ $vendorData->second_amputation_type ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Prosthetic Side</th>
                                    <td>{{ $vendorData->second_prosthetic_side ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Model Name</th>
                                    <td>{{ $vendorData->second_model_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Serial Number</th>
                                    <td>
                                        @if($vendorData->second_serial_number)
                                            <code>{{ $vendorData->second_serial_number }}</code>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Device Status</th>
                                    <td>
                                        @if($vendorData->second_device_status)
                                            <span class="status-badge {{ $vendorData->second_device_status == 'Delivered' ? 'badge-delivered' : 'badge-pending' }}">
                                                {{ $vendorData->second_device_status }}
                                            </span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Delivery Date</th>
                                    <td>
                                        @if($vendorData->second_delivery_date)
                                            <i class="fas fa-calendar-check me-2 text-success"></i>
                                            {{ date('d M Y', strtotime($vendorData->second_delivery_date)) }}
                                        @else
                                            <span class="text-muted">Not Delivered</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Attachments Section -->
        <div class="row fade-in">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header card-header-custom">
                        <i class="fas fa-paperclip"></i> Assessment Attachments & Documents
                    </div>
                    <div class="card-body">

                        <!-- Assessment Photos -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3"><i class="fas fa-images text-primary me-2"></i> Assessment Photos</h5>

                                <!-- Before Assessment Photos -->
                                @if($vendorData->before_assessment_pics)
                                <div class="mb-4">
                                    <h6 class="mb-2"><i class="fas fa-camera me-2"></i>Before Assessment Photos (before_pictures)</h6>
                                    <div class="row" id="beforePhotos">
                                        <!-- Photos will be loaded here via JavaScript -->
                                    </div>
                                </div>
                                @endif

                                <!-- During Assessment Photos -->
                                @if($vendorData->during_assessment_pics)
                                <div class="mb-4">
                                    <h6 class="mb-2"><i class="fas fa-camera me-2"></i>During Assessment Photos (during_pictures)</h6>
                                    <div class="row" id="duringPhotos">
                                        <!-- Photos will be loaded here via JavaScript -->
                                    </div>
                                </div>
                                @endif

                                <!-- After Assessment Photos -->
                                @if($vendorData->after_assessment_pics)
                                <div class="mb-4">
                                    <h6 class="mb-2"><i class="fas fa-camera me-2"></i>After Assessment Photos (after_pictures)</h6>
                                    <div class="row" id="afterPhotos">
                                        <!-- Photos will be loaded here via JavaScript -->
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- PDF Documents -->
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3"><i class="fas fa-file-pdf text-danger me-2"></i> Required Documents</h5>
                                <div class="row">

                                    <!-- Medical Consent Form -->
                                    @if($vendorData->medical_form_pdf)
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-card">
                                            <div class="document-icon">
                                                <i class="fas fa-file-medical fa-3x text-danger"></i>
                                            </div>
                                            <div class="document-info">
                                                <h6>Medical Consent PDF</h6>
                                                <p class="small text-muted mb-2">medical_consent_pdf</p>
                                                <div class="btn-group-sm">
                                                    <a href="{{ Storage::url($vendorData->medical_form_pdf) }}"
                                                       target="_blank"
                                                       class="btn btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </a>
                                                    <a href="{{ Storage::url($vendorData->medical_form_pdf) }}"
                                                       download
                                                       class="btn btn-outline-success">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Media Consent Form -->
                                    @if($vendorData->media_form_pdf)
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-card">
                                            <div class="document-icon">
                                                <i class="fas fa-video fa-3x text-info"></i>
                                            </div>
                                            <div class="document-info">
                                                <h6>Media Consent PDF</h6>
                                                <p class="small text-muted mb-2">media_consent_pdf</p>
                                                <div class="btn-group-sm">
                                                    <a href="{{ Storage::url($vendorData->media_form_pdf) }}"
                                                       target="_blank"
                                                       class="btn btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </a>
                                                    <a href="{{ Storage::url($vendorData->media_form_pdf) }}"
                                                       download
                                                       class="btn btn-outline-success">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Satisfactory Note -->
                                    @if($vendorData->satisfactory_form_pdf)
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-card">
                                            <div class="document-icon">
                                                <i class="fas fa-thumbs-up fa-3x text-success"></i>
                                            </div>
                                            <div class="document-info">
                                                <h6>Satisfactory Note PDF</h6>
                                                <p class="small text-muted mb-2">satisfactory_note_pdf</p>
                                                <div class="btn-group-sm">
                                                    <a href="{{ Storage::url($vendorData->satisfactory_form_pdf) }}"
                                                       target="_blank"
                                                       class="btn btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </a>
                                                    <a href="{{ Storage::url($vendorData->satisfactory_form_pdf) }}"
                                                       download
                                                       class="btn btn-outline-success">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Non-Disclosure Agreement -->
                                    @if($vendorData->non_disclosure_form_pdf)
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-card">
                                            <div class="document-icon">
                                                <i class="fas fa-file-contract fa-3x text-warning"></i>
                                            </div>
                                            <div class="document-info">
                                                <h6>NDA PDF</h6>
                                                <p class="small text-muted mb-2">nda_pdf</p>
                                                <div class="btn-group-sm">
                                                    <a href="{{ Storage::url($vendorData->non_disclosure_form_pdf) }}"
                                                       target="_blank"
                                                       class="btn btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </a>
                                                    <a href="{{ Storage::url($vendorData->non_disclosure_form_pdf) }}"
                                                       download
                                                       class="btn btn-outline-success">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                        <!-- No Attachments Message -->
                        @if(!$vendorData->before_assessment_pics && !$vendorData->during_assessment_pics &&
                            !$vendorData->after_assessment_pics && !$vendorData->medical_form_pdf &&
                            !$vendorData->media_form_pdf && !$vendorData->satisfactory_form_pdf &&
                            !$vendorData->non_disclosure_form_pdf)
                        <div class="alert alert-info alert-custom text-center">
                            <i class="fas fa-info-circle me-2"></i> No attachments or documents have been uploaded for this assessment.
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

        @else
        <!-- No Data Found -->
        <div class="row fade-in">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-search fa-4x text-muted mb-4"></i>
                            <h3 class="text-muted mb-3">No Vendor Data Found</h3>
                            <p class="text-muted mb-4">No vendor assessment record exists for applicant ID: <strong>{{ request()->segment(3) }}</strong></p>
                            <a href="{{ url('/DD/vendor_cases') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-2"></i> Return to Vendor Cases
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Add animation class to elements on load
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to all cards with delay
            const cards = document.querySelectorAll('.card-custom');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });

            // Add hover effect to info cards
            const infoCards = document.querySelectorAll('.info-card');
            infoCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.boxShadow = '0 8px 20px rgba(0, 0, 0, 0.1)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.05)';
                });
            });

            // Load assessment photos
            loadAssessmentPhotos();
        });

        // Function to load and display assessment photos
        function loadAssessmentPhotos() {
            // Function to parse and display photos for a specific section
            function displayPhotos(containerId, photosData, sectionName) {
                const container = document.getElementById(containerId);
                if (!container || !photosData) return;

                try {
                    // Clear container
                    container.innerHTML = '';

                    // Parse the photos data
                    let photos = [];

                    // Try different parsing methods
                    if (typeof photosData === 'string') {
                        photosData = photosData.trim();

                        // Check if it's JSON
                        if (photosData.startsWith('[') || photosData.startsWith('{')) {
                            try {
                                const parsed = JSON.parse(photosData);
                                if (Array.isArray(parsed)) {
                                    photos = parsed;
                                } else if (typeof parsed === 'object') {
                                    // Convert object to array
                                    photos = Object.values(parsed);
                                }
                            } catch (e) {
                                console.warn('JSON parsing failed:', e);
                                // Try comma separation as fallback
                                photos = photosData.split(',').map(p => p.trim()).filter(p => p);
                            }
                        } else {
                            // Assume comma-separated string
                            photos = photosData.split(',').map(p => p.trim()).filter(p => p);
                        }
                    }

                    // Display photos
                    photos.forEach((photoPath, index) => {
                        const col = document.createElement('div');
                        col.className = 'col-md-4 col-lg-3 mb-3';

                        // Clean the path
                        photoPath = cleanFilePath(photoPath);
                        const fullPath = getStorageUrl(photoPath);

                        col.innerHTML = `
                            <div class="photo-item">
                                <img src="${fullPath}"
                                     alt="${sectionName} Photo ${index + 1}"
                                     data-full="${fullPath}"
                                     onclick="openPhotoModal('${sectionName} Photo ${index + 1}', '${fullPath}')"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/300x200?text=Image+Not+Found'">
                                <div class="photo-badge">${index + 1}</div>
                                <div class="photo-overlay">
                                    ${sectionName} - Image ${index + 1}
                                </div>
                            </div>
                        `;

                        container.appendChild(col);
                    });

                    // If no photos were displayed
                    if (photos.length === 0) {
                        container.innerHTML = `
                            <div class="col-12">
                                <div class="alert alert-warning py-2">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    No valid photos found in this section
                                </div>
                            </div>
                        `;
                    }

                } catch (error) {
                    console.error('Error loading photos for ' + sectionName + ':', error);
                    container.innerHTML = `
                        <div class="col-12">
                            <div class="alert alert-danger py-2">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                Error loading photos: ${error.message}
                            </div>
                        </div>
                    `;
                }
            }

            // Clean file path
            function cleanFilePath(path) {
                if (!path) return '';
                // Remove quotes, brackets, and extra spaces
                return path.replace(/['"\[\]{}]/g, '').trim();
            }

            // Get storage URL
            function getStorageUrl(path) {
                if (!path) return '';
                path = cleanFilePath(path);

                // Check if it's already a full URL
                if (path.startsWith('http://') || path.startsWith('https://')) {
                    return path;
                }

                // Check if it starts with storage path
                if (path.startsWith('storage/')) {
                    return '/' + path;
                }

                // Default: assume it's in storage/app/public
                return '/storage/' + path;
            }

            // Load photos for each section if data exists
            @if($vendorData)
                // Before assessment photos
                @if($vendorData->before_assessment_pics)
                    displayPhotos('beforePhotos', `{!! $vendorData->before_assessment_pics !!}`, 'Before');
                @endif

                // During assessment photos
                @if($vendorData->during_assessment_pics)
                    displayPhotos('duringPhotos', `{!! $vendorData->during_assessment_pics !!}`, 'During');
                @endif

                // After assessment photos
                @if($vendorData->after_assessment_pics)
                    displayPhotos('afterPhotos', `{!! $vendorData->after_assessment_pics !!}`, 'After');
                @endif
            @endif
        }

        // Photo modal function
        function openPhotoModal(title, imageUrl) {
            // Remove existing modal if any
            const existingModal = document.getElementById('photoModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Create new modal
            const modalHtml = `
                <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">${title}</h5>
                                <div class="btn-group">
                                    <a href="${imageUrl}" download class="btn btn-success btn-sm">
                                        <i class="fas fa-download me-1"></i> Download
                                    </a>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                            </div>
                            <div class="modal-body text-center p-0">
                                <img src="${imageUrl}"
                                     class="img-fluid"
                                     style="max-height: 75vh; object-fit: contain;"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/800x600?text=Image+Not+Found';">
                            </div>
                            <div class="modal-footer justify-content-between">
                                <small class="text-muted">Click outside or press ESC to close</small>
                                <div>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        <i class="fas fa-times me-1"></i> Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show modal
            const photoModal = new bootstrap.Modal(document.getElementById('photoModal'));
            photoModal.show();

            // Clean up on close
            document.getElementById('photoModal').addEventListener('hidden.bs.modal', function () {
                this.remove();
            });
        }

        // Print functionality (optional)
        function printPage() {
            window.print();
        }
    </script>
</body>
</html>
