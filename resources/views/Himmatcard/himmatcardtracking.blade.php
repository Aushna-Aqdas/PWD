<!DOCTYPE html>
<html lang="en" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="google" content="notranslate" />
    <meta name="googlebot" content="notranslate" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <title>Himmat Card Status</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    .goog-te-banner-frame, .skiptranslate, #goog-gt-, .goog-te-balloon-frame { display: none !important; }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        top: 0px !important;
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #259bdb 100%);
        min-height: 100vh;
        position: relative;
        padding-bottom: 80px;
    }

    /* Animated background pattern */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image:
            radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    /* NEW: Fixed CNIC Expiry Bar - Always visible */
    .cnic-expiry-bar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, #ffd966 0%, #e2b632 80%);
        color: #a61111;
        padding: 10px 20px;
        z-index: 9999;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 20px rgba(255, 86, 34, 0.18);
        border-bottom: 2px solid #dc3545;
        direction: rtl; /* For Urdu text alignment */
    }

    .cnic-expiry-bar .urgent-text {
        font-weight: 700;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cnic-expiry-bar .urgent-text i {
        font-size: 18px;
        animation: pulse 2s infinite;
    }

    .cnic-expiry-bar .days-count {
        background: rgba(255, 255, 255, 0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: 600;
        backdrop-filter: blur(5px);
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    .main-container {
        position: relative;
        z-index: 1;
        margin-top: 50px; /* Adjust for fixed bar */
    }

    /* Header Section with Integrated User Info */
    .status-header {
        padding: 25px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        margin: 20px auto 30px;
        max-width: 1400px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .header-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .header-title h1 {
        color: #1e3c72;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .header-title p {
        color: #6b7280;
        font-size: 1rem;
        font-weight: 400;
        margin: 0;
    }

    .header-status {
        text-align: right;
    }

    .status-badge {
        display: inline-block;
        padding: 10px 20px;
        background: linear-gradient(135deg, #00c853 0%, #00e676 100%);
        color: white;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(0, 200, 83, 0.3);
    }

    .status-badge.rejected {
        background: linear-gradient(135deg, #d32f2f 0%, #ef5350 100%);
        box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3);
    }

    .status-badge.processing {
        background: linear-gradient(135deg, #ff6f00 0%, #ff8f00 100%);
        box-shadow: 0 4px 15px rgba(255, 111, 0, 0.3);
    }

    .status-badge.shortlisted {
        background: linear-gradient(135deg, #0277bd 0%, #0288d1 100%);
        box-shadow: 0 4px 15px rgba(2, 119, 189, 0.3);
    }
/* User Info Grid */
.user-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); 
    gap: 15px;
    background: rgba(30, 60, 114, 0.05);
    padding: 18px 22px;
    border-radius: 12px;
    border-left: 4px solid #259bdb;
    width: 100%;
}

.user-info-item {
    display: flex;
    flex-direction: column;
}
    .user-info-label {
        color: #6b7280;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 5px;
    }

    .user-info-value {
        color: #1e3c72;
        font-size: 1rem;
        font-weight: 600;
    }

    /* Layout Container */
    .content-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Sidebar Stats */
    .stats-sidebar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: sticky;
        top: 70px; /* Adjusted for fixed bar */
    }

    .stats-title {
        color: #1e3c72;
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #259bdb;
        display: flex;
        align-items: center;
    }

    .stats-title i {
        margin-right: 10px;
        color: #259bdb;
    }

    /* Compact Stat Tiles */
    .stat-item {
        padding: 15px;
        margin-bottom: 12px;
        border-radius: 10px;
        background: #ffffff;
        border-left: 4px solid var(--tile-color);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-item:last-child {
        margin-bottom: 0;
    }

    .stat-item.credited { --tile-color: #00c853; }
    .stat-item.debited { --tile-color: #d32f2f; }
    .stat-item.balance { --tile-color: #ff6f00; }
    .stat-item.complaints { --tile-color: #7b1fa2; }
    .stat-item.card-status { --tile-color: #0277bd; }
    .stat-item.quarters { --tile-color: #1565c0; }

    .stat-item-header {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }

    .stat-item-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #ffffff;
        background: var(--tile-color);
        margin-right: 12px;
        flex-shrink: 0;
    }

    .stat-item-label {
        color: #6b7280;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .stat-item-value {
        color: #1e3c72;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1;
        margin-left: 48px;
    }

    .stat-item-description {
        color: #9ca3af;
        font-size: 11px;
        margin-left: 48px;
        margin-top: 4px;
    }

    /* Main Content Area */
    .main-content {
        padding-left: 20px;
    }

    /* Progress Tracker - Desktop */
    .progress-tracker {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 30px 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
    }

    .progress-line {
        position: absolute;
        top: 60px;
        left: 10%;
        right: 10%;
        height: 4px;
        background: rgba(30, 60, 114, 0.2);
        z-index: 1;
    }

    .progress-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        z-index: 2;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .progress-step {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    .step-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #259bdb;
        border: 4px solid #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        position: relative;
        z-index: 2;
    }

    .step-circle i {
        font-size: 28px;
        color: #ffffff;
    }

    .step-circle.completed {
        background: linear-gradient(135deg, #00c853 0%, #00e676 100%);
        animation: pulse 2s infinite;
    }

    .step-circle.rejected {
        background: linear-gradient(135deg, #d32f2f 0%, #ef5350 100%);
    }

    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 4px 15px rgba(0, 200, 83, 0.4);
        }
        50% {
            box-shadow: 0 4px 25px rgba(0, 200, 83, 0.8);
        }
    }

    .step-number {
        position: absolute;
        top: -8px;
        right: -8px;
        width: 24px;
        height: 24px;
        background: #ffffff;
        color: #1e3c72;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .step-title {
        color: #1e3c72;
        font-weight: 600;
        font-size: 13px;
        text-align: center;
        line-height: 1.4;
        max-width: 120px;
    }

    /* Cards */
    .info-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .card-header-custom {
        border-bottom: 2px solid #259bdb;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }

    .card-header-custom h3 {
        color: #1e3c72;
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .card-header-custom h3 i {
        margin-right: 10px;
        color: #259bdb;
    }

    /* Alert Boxes */
    .alert-custom {
        border-radius: 12px;
        padding: 18px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
    }

    .alert-custom i {
        font-size: 22px;
        margin-right: 15px;
    }

    .alert-info-custom {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        color: #0d47a1;
    }

    .alert-danger-custom {
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
        color: #b71c1c;
    }

    /* Table Styling */
    .table-custom {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .table-custom thead {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: #ffffff;
    }

    .table-custom thead th {
        border: none;
        padding: 16px 12px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    .table-custom tbody tr {
        transition: background-color 0.2s ease;
    }

    .table-custom tbody tr:hover {
        background-color: #f5f9ff;
    }

    .table-custom tbody td {
        padding: 14px 12px;
        color: #1e3c72;
        font-weight: 500;
        border-bottom: 1px solid #e8eef5;
    }

    .table-custom.payment-credited thead {
        background: linear-gradient(135deg, #d32f2f 0%, #ef5350 100%);
    }

    .table-custom.payment-debited thead {
        background: linear-gradient(135deg, #00c853 0%, #00e676 100%);
    }

    /* Footer */
    .footer-custom {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        padding: 12px 0;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .footer-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }

    .footer-content img {
        height: 45px;
        width: auto;
    }

    .footer-content span {
        color: #1e3c72;
        font-weight: 600;
        font-size: 13px;
    }
    
    /* CNIC Expiry Modal Styles */
    #cnicExpiryModal .modal-content {
        animation: slideInDown 0.5s ease;
        box-shadow: 0 20px 60px rgba(255, 152, 0, 0.3);
        border: none;
    }

    @keyframes slideInDown {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    #cnicExpiryModal .modal-header {
        padding: 20px 30px;
    }

    #cnicExpiryModal .modal-body {
        padding: 30px;
    }

    #cnicExpiryModal .btn-primary {
        background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
        border: none;
        border-radius: 8px;
        padding: 10px 25px;
        font-weight: 600;
    }

    #cnicExpiryModal .btn-secondary {
        background: #757575;
        border: none;
        border-radius: 8px;
        padding: 10px 25px;
        font-weight: 600;
    }

    /* Mobile Responsive */
    @media (max-width: 991px) {
        .main-content {
            padding-left: 0;
            margin-top: 20px;
        }

        .stats-sidebar {
            position: static;
            margin-bottom: 20px;
        }

        .stat-item-value {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 768px) {
        .cnic-expiry-bar {
            flex-direction: column;
            text-align: center;
            padding: 8px 15px;
        }
        
        .cnic-expiry-bar .urgent-text {
            font-size: 14px;
        }
        
        .cnic-expiry-bar .days-count {
            margin-top: 5px;
            font-size: 14px;
        }

        .main-container {
            margin-top: 80px; /* More space for stacked fixed bar */
        }

        .header-main {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }

        .header-status {
            text-align: center;
        }

        .user-info-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .progress-line {
            display: none;
        }

        .progress-steps {
            flex-direction: column;
            gap: 25px;
        }

        .progress-step {
            flex-direction: row;
            align-items: center;
            text-align: left;
            position: relative;
        }

        .progress-step::before {
            content: '';
            position: absolute;
            left: 35px;
            top: 70px;
            width: 4px;
            height: calc(100% + 25px);
            background: rgba(30, 60, 114, 0.2);
            z-index: 1;
        }

        .progress-step:last-child::before {
            display: none;
        }

        .step-circle {
            margin-bottom: 0;
            margin-right: 15px;
            flex-shrink: 0;
            width: 60px;
            height: 60px;
        }

        .step-circle i {
            font-size: 24px;
        }

        .step-title {
            text-align: left;
            max-width: none;
        }

        .header-title h1 {
            font-size: 1.6rem;
        }

        .info-card {
            padding: 20px;
        }

        .table-custom {
            font-size: 13px;
        }

        .footer-content {
            flex-wrap: wrap;
            gap: 10px;
        }

        .footer-content img {
            height: 40px;
        }
    }

    @media (max-width: 576px) {
        .header-title h1 {
            font-size: 1.4rem;
        }

        .step-circle {
            width: 50px;
            height: 50px;
        }

        .step-circle i {
            font-size: 20px;
        }

        .table-custom thead th {
            font-size: 11px;
            padding: 12px 8px;
        }

        .table-custom tbody td {
            font-size: 12px;
            padding: 12px 8px;
        }

        .stat-item {
            padding: 12px;
        }

        .stat-item-icon {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }

        .stat-item-value {
            font-size: 1.2rem;
            margin-left: 44px;
        }

        .stat-item-description {
            margin-left: 44px;
        }
    }
</style>
</head>

<body>


  <div class="main-container">
    <div class="container-fluid">
        <!-- UPDATED: CNIC Expiry Bar (Only shows when CNIC expires in 3 months or less) -->
        @if(isset($daysToExpiry) && $daysToExpiry <= 90 && $daysToExpiry > 0)
            <div class="cnic-expiry-bar">
                <div class="urgent-text">
                    <i class="fas fa-exclamation-triangle"></i> 
                    تنبیہ: آپ کے قومی شناختی کارڈ کی میعاد ختم ہونے والی ہے۔
                </div>
                <div class="days-count">
                    <i class="fas fa-clock"></i>
                    @if($daysToExpiry <= 7)
                        <span class="text-danger fw-bold">فوری: </span>
                    @elseif($daysToExpiry <= 30)
                        <span class="text-warning fw-bold">ہوشیار: </span>
                        <span class="text-warning fw-bold">WARNING: </span>
                    @endif
                    
                    {{ $daysToExpiry }} دن باقی | {{ $daysToExpiry }} days left
                    
                    @if(isset($cnicExpiryDate))
                        <small class="text-muted ms-2">
                            ({{ \Carbon\Carbon::parse($cnicExpiryDate)->format('d-m-Y') }})
                        </small>
                    @endif
                </div>
            </div>
        @endif
            <!-- Header with Integrated User Info -->
            <div class="status-header">
                <div class="header-main">
                    <div class="header-title">
                        <h1><i class="fas fa-id-card-alt"></i> STATUS OF HIMMAT CARD</h1>
                        <p>Track your application progress</p>
                    </div>
                    <div class="header-status">
                        @php
                            $statusClass = 'processing';
                            $statusText = 'Processing';

                            if(!empty($isPermanentBlocked) || ($currentTrackingStage ?? '') === 'permanent_blocked') {
                                $statusClass = 'rejected';
                                $statusText = 'Blocked';
                            } elseif(($currentTrackingStage ?? '') === 'pwd_died') {
                                $statusClass = 'rejected';
                                $statusText = 'Deceased';
                            } elseif(($currentTrackingStage ?? '') === 'guardian_died') {
                                $statusClass = 'rejected';
                                $statusText = 'Guardian Deceased';
                            } elseif(($currentTrackingStage ?? '') === 'cnic_expired' || !empty($cnicExpired)) {
                                $statusClass = 'rejected';
                                $statusText = 'CNIC Expired';
                            } elseif($cardIssued != null) {
                                $statusClass = '';
                                $statusText = 'Issued';
                            } elseif($isRejected) {
                                $statusClass = 'rejected';
                                $statusText = 'Rejected';
                            } elseif($notinbatch) {
                                $statusClass = 'shortlisted';
                                $statusText = 'Shortlisted';
                            }
                        @endphp
                        <div class="d-flex align-items-center">
                            <div class="status-badge {{ $statusClass }}">
                                {{ $statusText }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Information Grid: PWD CNIC & Credit Trans -->
                <div class="user-info-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                    <div class="user-info-item">
                        <span class="user-info-label"><i class="fas fa-id-card mr-1 text-primary"></i> PWD CNIC</span>
                        <span class="user-info-value" style="font-size: 1.15rem; font-weight: 700; color: #1e3c72;">
                            {{ $topTiles['pwd_cnic'] ?? $cnic }}
                        </span>
                    </div>
                    <div class="user-info-item">
                        <span class="user-info-label"><i class="fas fa-exchange-alt mr-1 text-success"></i> Credit Trans / کریڈٹ ٹرانزیکشنز</span>
                        <span class="user-info-value" style="font-size: 1.15rem; font-weight: 700; color: #00c853;">
                            <span class="badge badge-success px-3 py-1" style="font-size: 1.05rem;">
                                <i class="fas fa-check mr-1"></i> {{ $successTransCount ?? ($quarterlyPayments ? $quarterlyPayments->count() : 0) }}
                            </span>
                            <span class="text-muted ml-2" style="font-size: 0.95rem; font-weight: 500;">
                                ({{ ($successTransCount ?? ($quarterlyPayments ? $quarterlyPayments->count() : 0)) == 1 ? '1 Transaction' : ($successTransCount ?? ($quarterlyPayments ? $quarterlyPayments->count() : 0)) . ' Transactions' }})
                            </span>
                        </span>
                    </div>
                </div>
           
            </div>

            <!-- Content Wrapper -->
            <div class="content-wrapper">
                <div class="row">
                    <!-- Sidebar Stats - Left Side -->
                    <div class="col-lg-3 col-md-4">
                        <div class="stats-sidebar">
                            <h4 class="stats-title">
                                <i class="fas fa-chart-bar"></i>
                                Quick Stats
                            </h4>

                            <!-- Net Balance -->
                            <div class="stat-item balance">
                                <div class="stat-item-header">
                                    <div class="stat-item-icon">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                    <div class="stat-item-label">Balance</div>
                                </div>
                                <div class="stat-item-value">
                                    @php
                                        $totalCredited = $quarterlyPayments->sum('amount') ?? 0;
                                        $totalDebited = $quarterlyDebits->sum('amount') ?? 0;
                                        if ($totalCredited == $totalDebited || $totalDebited >= $totalCredited) {
                                            $netBalance = 0;
                                        } else {
                                            $netBalance = $totalCredited - $totalDebited;
                                        }
                                        if ($netBalance < 0) {
                                            $netBalance = 0;
                                        }
                                    @endphp
                                    Rs {{ number_format($netBalance) }}
                                </div>
                                <div class="stat-item-description">Available</div>
                            </div>

                            <!-- Total Credited -->
                            <div class="stat-item credited">
                                <div class="stat-item-header">
                                    <div class="stat-item-icon">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                    <div class="stat-item-label">Credit Trans</div>
                                </div>
                                <div class="stat-item-value">{{ $successTransCount ?? ($quarterlyPayments ? $quarterlyPayments->count() : 0) }}</div>
                                <div class="stat-item-description">Rs {{ number_format($totalCredited) }} ({{ $quarterlyPayments->count() }} quarters)</div>
                            </div>

                            <!-- Total Debited -->
                            <div class="stat-item debited">
                                <div class="stat-item-header">
                                    <div class="stat-item-icon">
                                        <i class="fas fa-arrow-up"></i>
                                    </div>
                                    <div class="stat-item-label">Debited</div>
                                </div>
                                <div class="stat-item-value">Rs {{ number_format($totalDebited) }}</div>
                                <div class="stat-item-description">{{ $quarterlyDebits->count() }} transactions</div>
                            </div>

                            <!-- Total Complaints -->
                            <div class="stat-item complaints">
                                <div class="stat-item-header">
                                    <div class="stat-item-icon">
                                        <i class="fas fa-comments"></i>
                                    </div>
                                    <div class="stat-item-label">Complaints</div>
                                </div>
                                <div class="stat-item-value">{{ count($complains) }}</div>
                                <div class="stat-item-description">
                                    @php
                                        $resolvedComplaints = collect($complains)->where('status', 'Resolved')->count();
                                    @endphp
                                    {{ $resolvedComplaints }} resolved
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content - Right Side -->
                    <div class="col-lg-9 col-md-8">
                        <div class="main-content">
                            <!-- Progress Tracker -->
                            <div class="progress-tracker">
                                <div class="progress-line"></div>
                                <ul class="progress-steps">
                                    <!-- Step 1: DD Assigned -->
                                    <li class="progress-step">
                                        <div class="step-circle <?php if ($dd == true) echo 'completed'; ?>">
                                            <i class="fas fa-user-check"></i>
                                            <span class="step-number">1</span>
                                        </div>
                                        <div class="step-title">Deputy Director Assigned</div>
                                    </li>

                                    <!-- Step 2: Field Verification -->
                                    <li class="progress-step">
                                        <div class="step-circle <?php
                                            if ($verifier != null) {
                                                $vs = strtolower(trim($verifier->verification_status ?? ''));
                                                echo $vs == 'verified' ? 'completed' : ($vs == 'in progress' ? 'active' : 'rejected');
                                            }
                                        ?>">
                                            <i class="fas fa-search-location"></i>
                                            <span class="step-number">2</span>
                                        </div>
                                        <div class="step-title">Field Verification</div>
                                    </li>

                                    <!-- Step 3: DD Verification -->
                                    <li class="progress-step">
                                        <div class="step-circle <?php
                                            if ($ddverify != null) {
                                                $ddv = strtolower(trim($ddverify->verified ?? ''));
                                                if ($ddv == 'approved' || $ddv == '1') {
                                                    echo 'completed';
                                                } elseif ($ddv == 'rejected') {
                                                    echo 'rejected';
                                                } else {
                                                    echo ($verifier != null && strtolower(trim($verifier->verification_status ?? '')) == 'verified') ? 'active' : '';
                                                }
                                            }
                                        ?>">
                                            <i class="fas fa-clipboard-check"></i>
                                            <span class="step-number">3</span>
                                        </div>
                                        <div class="step-title">Deputy Director Verification</div>
                                    </li>

                                    <!-- Step 4: BOP Process -->
                                    <li class="progress-step">
                                        <div class="step-circle <?php if (empty($isRejected) && (($bop_responses != null && $bop_responses->responseCode == '200') || !empty($hcAccount->account_no))) echo 'completed'; ?>">
                                            <i class="fas fa-file-invoice"></i>
                                            <span class="step-number">4</span>
                                        </div>
                                        <div class="step-title">BOP Process</div>
                                    </li>

                                    <!-- Step 5: Director CRDP Verification -->
                                    <li class="progress-step">
                                        <div class="step-circle <?php
                                            if (empty($isRejected) && $pcrdpverify != null && $pcrdpverify->directorverification == 1) echo 'completed';
                                        ?>">
                                            <i class="fas fa-user-tie"></i>
                                            <span class="step-number">5</span>
                                        </div>
                                        <div class="step-title">Director CRDP Verification</div>
                                    </li>

                                    <!-- Step 6: Card Issued -->
                                    <li class="progress-step">
                                        <div class="step-circle <?php if (empty($isRejected) && $cardIssued != null) echo 'completed'; ?>">
                                            <i class="fas fa-credit-card"></i>
                                            <span class="step-number">6</span>
                                        </div>
                                        <div class="step-title">Card Issued</div>
                                    </li>
                                </ul>
                            </div>

                            <!-- Current Tracking Stage Status Card -->
                            <!-- Current Tracking Stage Status Card (Only shown for in-progress applications before card issuance, or if previous account was blocked and pushed for new account) -->
                            @php
                                $isPushedNewAcc = (!empty($isOldAccountBlocked) && !empty($isPushedForNewAccount) && empty($isAccountOpenAndActive));
                                $isStageRejected = ($isRejected || in_array($currentTrackingStage ?? '', ['dd_rejected', 'field_issue', 'pwd_died', 'guardian_died', 'cnic_expired', 'permanent_blocked']) || !empty($isPermanentBlocked));
                                $bopHasActiveIssue = (isset($bop_responses) && $bop_responses && (string)$bop_responses->responseCode !== '200') || (isset($accountOpeningStatus) && $accountOpeningStatus === 'failed');
                                $isGenericAccountPending = (($currentTrackingStage ?? '') === 'batch4_pending' || ($isPushedNewAcc && empty($bopHasActiveIssue)));
                                $showTrackingCard = isset($trackingStatusMessage) && !empty($trackingStatusMessage) 
                                    && (!empty($isPermanentBlocked) || (!$bopHasActiveIssue
                                        && empty($activeTransError)
                                        && !$isGenericAccountPending
                                        && (($cardIssued == null && (empty($successTransCount) || $successTransCount == 0)) || $isStageRejected)));
                            @endphp
                            @if($showTrackingCard)
                                <div class="info-card">
                                    <div class="alert-custom {{ $isStageRejected ? 'alert-danger-custom' : 'alert-info-custom' }}" style="border-left: 6px solid {{ $isStageRejected ? '#ef4444' : '#1e3c72' }}; background: {{ $isStageRejected ? 'linear-gradient(135deg, #fef2f2 0%, #fff1f2 100%)' : 'linear-gradient(135deg, #e8f0fe 0%, #f8fafc 100%)' }};">
                                        <i class="fas {{ $isStageRejected ? 'fa-times-circle text-danger' : 'fa-tasks' }}" style="color: {{ $isStageRejected ? '#dc2626' : '#1e3c72' }}; font-size: 1.5rem;"></i>
                                        <div style="width: 100%;">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong style="color: {{ $isStageRejected ? '#dc2626' : '#1e3c72' }}; font-size: 1.05rem;">
                                                    Application Progress / درخواست کی موجودہ صورتحال
                                                </strong>
                                                <span class="badge {{ $isStageRejected ? 'badge-danger' : 'badge-primary' }} px-3 py-1" style="font-size: 0.85rem; background-color: {{ $isStageRejected ? '#dc2626' : '#1e3c72' }};">
                                                    @if(!empty($isPermanentBlocked) || ($currentTrackingStage ?? '') === 'permanent_blocked')
                                                        Account Blocked / اکاؤنٹ بلاک
                                                    @elseif(($currentTrackingStage ?? '') === 'pwd_died')
                                                        PWD Deceased / معذور فرد انتقال
                                                    @elseif(($currentTrackingStage ?? '') === 'guardian_died')
                                                        Guardian Deceased / سرپرست انتقال
                                                    @elseif(($currentTrackingStage ?? '') === 'cnic_expired')
                                                        CNIC Expired / شناختی کارڈ زائد المیعاد
                                                    @elseif($isStageRejected)
                                                        Rejected / مسترد
                                                    @else
                                                        Current Status
                                                    @endif
                                                </span>
                                            </div>
                                            @php
                                                $trackParts = preg_split('/\s*\/\s*/u', $trackingStatusMessage, 2);
                                            @endphp
                                            <div class="mt-2">
                                                <div style="font-size: 1.05rem; font-weight: 600; color: #1e293b; line-height: 1.5;">
                                                    {{ $trackParts[0] }}
                                                </div>
                                                @if(isset($trackParts[1]) && !empty(trim($trackParts[1])))
                                                    <div class="mt-2 pt-2" style="font-size: 1.1rem; font-weight: 500; color: #334155; line-height: 1.8; direction: rtl; text-align: right; border-top: 1px dashed rgba(0,0,0,0.12);">
                                                        {{ $trackParts[1] }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif



<!-- Bank Account Opening Message & Solution from hcbop_responses (Only show if at BOP stage or if there is an active BOP issue) -->
                            @php
                                $isPastBopStage = ($cardIssued != null || (isset($successTransCount) && $successTransCount > 0));
                                $bopHasActiveIssue = (isset($bop_responses) && $bop_responses && $bop_responses->responseCode != '200');
                                $isPushedNewAcc = (!empty($isOldAccountBlocked) && !empty($isPushedForNewAccount) && empty($isAccountOpenAndActive));
                                $showAccountOpeningCard = isset($accountOpeningMessage) && !empty($accountOpeningMessage) && empty($activeTransError) && (!$isPastBopStage || $bopHasActiveIssue) && empty($isRejected) && ($ddverify == null || $ddverify->verified != 'rejected') && empty($isPermanentBlocked) && !(!$isAccountOpenAndActive && !$bopHasActiveIssue && $isPushedNewAcc);
                            @endphp
                            @if($showAccountOpeningCard)
                                <div class="info-card">
                                    @php
                                        $accStatus = $accountOpeningStatus ?? (($bop_responses && $bop_responses->responseCode == '200') ? 'success' : 'failed');
                                        $accAlertClass = ($accStatus == 'success') ? 'alert-info-custom' : (($accStatus == 'pending') ? 'alert-warning-custom' : 'alert-danger-custom');
                                        $accIcon = ($accStatus == 'success') ? 'fa-check-circle' : (($accStatus == 'pending') ? 'fa-hourglass-half' : 'fa-exclamation-circle');
                                        $borderColor = ($accStatus == 'success') ? '#00c853' : (($accStatus == 'pending') ? '#f59e0b' : '#d32f2f');
                                        $badgeLabel = ($accStatus == 'success') ? 'Account Opened' : (($accStatus == 'pending') ? ($isPushedNewAcc ? 'Pushed for New Account' : 'In Progress') : 'Action Required');
                                        $badgeClass = ($accStatus == 'success') ? 'badge-success' : (($accStatus == 'pending') ? ($isPushedNewAcc ? 'badge-info' : 'badge-warning') : 'badge-danger');
                                    @endphp
                                    <div class="alert-custom {{ $accAlertClass }}" style="border-left: 6px solid {{ $borderColor }};">
                                        <i class="fas {{ $accIcon }}"></i>
                                        <div style="width: 100%;">
                                             <div class="d-flex justify-content-between align-items-center">
                                                <strong>{{ $bopHasActiveIssue ? 'Bank Account Remarks / بینک اکاؤنٹ ریمارکس' : 'Bank Account Status (BOP) / بینک اکاؤنٹ اسٹیٹس' }}</strong>
                                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                                    {{ $badgeLabel }}
                                                </span>
                                            </div>
                                            @php
                                                $accMsgParts = preg_split('/\s*\/\s*/u', $accountOpeningMessage, 2);
                                            @endphp
                                            <div class="mt-2">
                                                <div style="font-size: 1.05rem; font-weight: 600; color: #1e293b; line-height: 1.5;">
                                                    {{ $accMsgParts[0] }}
                                                </div>
                                                @if(isset($accMsgParts[1]) && !empty(trim($accMsgParts[1])))
                                                    <div class="mt-2 pt-2" style="font-size: 1.1rem; font-weight: 500; color: #334155; line-height: 1.8; direction: rtl; text-align: right; border-top: 1px dashed rgba(0,0,0,0.12);">
                                                        {{ $accMsgParts[1] }}
                                                    </div>
                                                @endif
                                            </div>
                                            @if(isset($accountOpeningSolution) && !empty($accountOpeningSolution))
                                                @php
                                                    $solParts = preg_split('/\s*\/\s*/u', $accountOpeningSolution, 2);
                                                @endphp
                                                <div class="mt-3 p-3 rounded" style="background: rgba(0,0,0,0.04); border-left: 4px solid {{ $borderColor }}; font-size: 0.95rem;">
                                                    <i class="fas fa-tools mr-1"></i> <strong>Recommended Action:</strong>
                                                    <p class="mb-0 mt-1" style="font-size: 1rem; font-weight: 600; color: #1e293b;">{{ $solParts[0] }}</p>
                                                    @if(isset($solParts[1]) && !empty(trim($solParts[1])))
                                                        <p class="mb-0 mt-2 pt-2" style="font-size: 1.05rem; color: #334155; line-height: 1.7; direction: rtl; text-align: right; border-top: 1px dashed rgba(0,0,0,0.12);">{{ $solParts[1] }}</p>
                                                    @endif
                                                </div>
                                            @endif
                                            @if(isset($bopRemarks) && !empty($bopRemarks) && stripos($accountOpeningMessage, $bopRemarks) === false)
                                                <small class="text-muted d-block mt-2">
                                                    <i class="fas fa-clipboard-list mr-1"></i> <strong>Bank Remark / بینک ریمارکس:</strong> {{ $bopRemarks }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif


                            <!-- Transaction Status from hcboptrans_responses -->
                            @if(isset($transactionStatusMessage) && !empty($transactionStatusMessage) && !(isset($notinbatch) && $notinbatch && (!isset($successTransCount) || $successTransCount == 0)) && empty($isPermanentBlocked))
                                <div class="info-card">
                                    @if(isset($activeTransError) && $activeTransError)
                                        <!-- Active Transaction Error Display (responseCode != 200) -->
                                        <div class="alert-custom alert-danger-custom" style="border-left: 6px solid #e53e3e; background: #fff5f5;">
                                            <i class="fas fa-exclamation-circle text-danger" style="font-size: 1.4rem;"></i>
                                            <div style="width: 100%;">
                                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                                    <strong style="color: #c53030; font-size: 1.05rem;">
                                                        Transaction Status / ٹرانزیکشن اسٹیٹس
                                                    </strong>
                                                    <div class="d-flex align-items-center flex-wrap">
                                                        @if(!empty($activeTransError->date))
                                                            <span class="badge badge-secondary px-2 py-1 mr-2" style="font-size: 0.85rem; background-color: #718096;">
                                                                <i class="fas fa-calendar-alt"></i> Date: {{ $activeTransError->date }}
                                                            </span>
                                                        @endif
                                                        @if(isset($successTransCount) && $successTransCount > 0)
                                                            <span class="badge badge-success px-2 py-1 mr-2" style="font-size: 0.9rem;">
                                                                <i class="fas fa-check"></i> {{ $successTransCount }} Credited
                                                            </span>
                                                        @endif
                                                        <span class="badge badge-danger px-2 py-1" style="font-size: 0.85rem;">
                                                            Action Required / کارروائی درکار ہے
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="mt-2">
                                                    <div style="font-size: 1.05rem; font-weight: 700; color: #c53030; line-height: 1.5;">
                                                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ $activeTransError->meaning_en ?? $activeTransError->message }}
                                                    </div>
                                                    @if(!empty($activeTransError->meaning_ur))
                                                        <div class="mt-2 pt-2" style="font-size: 1.1rem; font-weight: 500; color: #9b2c2c; line-height: 1.8; direction: rtl; text-align: right; border-top: 1px dashed rgba(229, 62, 62, 0.25);">
                                                            {{ $activeTransError->meaning_ur }}
                                                        </div>
                                                    @endif
                                                </div>

                                                @if(!empty($activeTransError->solution))
                                                    @php
                                                        $tSolParts = preg_split('/\s*\/\s*/u', $activeTransError->solution, 2);
                                                    @endphp
                                                    <div class="mt-3 p-3 rounded" style="background: rgba(229, 62, 62, 0.05); border-left: 4px solid #e53e3e; font-size: 0.95rem;">
                                                        <i class="fas fa-tools mr-1 text-danger"></i> <strong>Recommended Action / طریقہ کار:</strong>
                                                        <p class="mb-0 mt-1" style="font-size: 1rem; font-weight: 600; color: #1e293b;">{{ $tSolParts[0] }}</p>
                                                        @if(isset($tSolParts[1]) && !empty(trim($tSolParts[1])))
                                                            <p class="mb-0 mt-2 pt-2" style="font-size: 1.05rem; color: #334155; line-height: 1.7; direction: rtl; text-align: right; border-top: 1px dashed rgba(229, 62, 62, 0.15);">{{ $tSolParts[1] }}</p>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <!-- Successful / Blocked / Default Transaction Display -->
                                        @php
                                            $isAccountBlockedStatus = (!empty($isPermanentBlocked) || !empty($isBopBlocked) || in_array($currentTrackingStage ?? '', ['permanent_blocked', 'pwd_died', 'guardian_died', 'cnic_expired']));
                                        @endphp
                                        <div class="alert-custom {{ $isAccountBlockedStatus ? 'alert-danger-custom' : (isset($cardIssued) && $cardIssued ? 'alert-info-custom' : 'alert-warning-custom') }}" style="{{ $isAccountBlockedStatus ? 'border-left: 6px solid #e53e3e; background: #fff5f5;' : '' }}">
                                            <i class="fas {{ $isAccountBlockedStatus ? 'fa-ban text-danger' : (isset($cardIssued) && $cardIssued ? 'fa-check-circle' : 'fa-info-circle') }}"></i>
                                            <div style="width: 100%;">
                                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                                    <strong style="{{ $isAccountBlockedStatus ? 'color: #c53030;' : '' }}">Transaction Status / ٹرانزیکشن اسٹیٹس</strong>
                                                    <div class="d-flex align-items-center flex-wrap">
                                                        @if(!empty($latestSuccessDate))
                                                            <span class="badge badge-light px-2 py-1 mr-2" style="font-size: 0.9rem; border: 1px solid #cbd5e1; color: #334155;">
                                                                <i class="fas fa-calendar-alt text-primary"></i> Date: {{ $latestSuccessDate }}
                                                            </span>
                                                        @endif
                                                        @if(isset($successTransCount) && $successTransCount > 0)
                                                            <span class="badge badge-success px-2 py-1 mr-2" style="font-size: 0.9rem;">
                                                                <i class="fas fa-check"></i> {{ $successTransCount }} Credited
                                                            </span>
                                                        @endif
                                                        @if($isAccountBlockedStatus)
                                                            <span class="badge badge-danger px-2 py-1" style="font-size: 0.85rem; background-color: #dc2626;">
                                                                Blocked / بلاک
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                @php
                                                    $transParts = preg_split('/\s*\/\s*/u', $transactionStatusMessage, 2);
                                                @endphp
                                                <div class="mt-2">
                                                    <div style="font-size: 1.05rem; font-weight: 600; color: #1e293b; line-height: 1.5;">
                                                        {{ $transParts[0] }}
                                                    </div>
                                                    @if(isset($transParts[1]) && !empty(trim($transParts[1])))
                                                        <div class="mt-2 pt-2" style="font-size: 1.1rem; font-weight: 500; color: #334155; line-height: 1.8; direction: rtl; text-align: right; border-top: 1px dashed rgba(0,0,0,0.12);">
                                                            {{ $transParts[1] }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif



                            <!-- Status Information -->
                            @if ($notinbatch && (isset($successTransCount) && $successTransCount > 0))
                                <div class="info-card">
                                    <div class="alert-custom alert-info-custom" style="border-left: 6px solid #0288d1;">
                                        <i class="fas fa-university"></i>
                                        <div>
                                            <strong>Upcoming Phase / اگلے مرحلے کی معلومات</strong>
                                            @if(isset($batch4AccountOpen) && $batch4AccountOpen)
                                                <p class="mb-0 mt-1" style="font-size: 1.05rem; font-weight: 500;">
                                                    Eligible for the Himmat Card; however, the applicant cannot be included in the current phase as the allocated quota for previous phases has been completed, as per departmental instructions. The case will be considered for inclusion once further instructions are received from the department. / آپ ہمت کارڈ کے لیے اہل ہیں؛ تاہم محکمانہ ہدایات کے مطابق سابقہ مراحل کا مختص کوٹہ مکمل ہونے کی وجہ سے سائل کو موجودہ مرحلے میں شامل نہیں کیا جا سکتا۔ محکمہ کی جانب سے مزید ہدایات موصول ہونے پر اس کیس پر غور کیا جائے گا۔
                                                </p>
                                            @else
                                                <p class="mb-0 mt-1" style="font-size: 1.05rem;">
                                                    You have been shortlisted for the upcoming phase of the Himmat Card program. Please wait for the next phase. / آپ ہمت کارڈ کے اگلے مرحلے کے لیے شارٹ لسٹ ہیں۔ برائے مہربانی اگلے مرحلے کا انتظار کریں۔
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @else


                                <!-- Quarterly Payment Credited -->
                                @if ($quarterlyPayments->isNotEmpty())
                                    <div class="info-card">
                                        <div class="card-header-custom">
                                            <h3><i class="fas fa-money-bill-wave"></i> Quarterly Payment Credited</h3>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-custom payment-credited mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Quarter No</th>
                                                        <th>Amount</th>
                                                        <th>Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($quarterlyPayments as $payment)
                                                        <tr>
                                                            <td><i class="fas fa-calendar-alt mr-2" style="color: #259bdb;"></i>{{ $payment->quarter_no }}</td>
                                                            <td><i class="fas fa-rupee-sign mr-2" style="color: #00c853;"></i>{{ $payment->amount }}</td>
                                                            <td>{{ $payment->transaction_date }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center">No transactions found.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                <!-- Quarterly Payment Debited -->
                                @if ($quarterlyDebits->isNotEmpty())
                                    <div class="info-card">
                                        <div class="card-header-custom">
                                            <h3><i class="fas fa-hand-holding-usd"></i> Quarterly Payment Debited</h3>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-custom payment-debited mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Quarter No</th>
                                                        <th>Amount</th>
                                                        <th>Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($quarterlyDebits as $payment)
                                                        <tr>
                                                            <td><i class="fas fa-calendar-alt mr-2" style="color: #259bdb;"></i>{{ $payment->quarter_no }}</td>
                                                            <td><i class="fas fa-rupee-sign mr-2" style="color: #d32f2f;"></i>{{ $payment->amount }}</td>
                                                            <td>{{ $payment->transaction_date }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center">No transactions found.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <!-- Complaints Section -->
                            <div class="info-card">
                                <div class="card-header-custom">
                                    <h3><i class="fas fa-comments"></i> Complaints</h3>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-custom mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>System</th>
                                                <th>Description</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Resolved Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($complains as $key => $value)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $value['name'] }}</td>
                                                    <td>{{ $value['complaint_details'] }}</td>
                                                    <td>{{ $value['reg_date'] }}</td>
                                                    <td>
                                                        @if($value['status'] == 'Resolved')
                                                            <span class="badge badge-success">{{ $value['status'] }}</span>
                                                        @else
                                                            <span class="badge badge-warning">{{ $value['status'] }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $value['resolved_date'] ?? '-' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">No complaints registered.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <!-- Footer -->
    <div class="footer-custom">
        <div class="footer-content">
            <img src="{{ asset('images/images/swd.png') }}" alt="SWD Logo" />
            <span>A Project of Government of Punjab</span>
            <img src="{{ asset('images/images/PITBLOGO.png') }}" alt="PITB Logo" />
        </div>
    </div>

  <script>
    $(document).ready(() => {
        // Card click handler
        $(document.body).on("click", ".card[data-clickable=true]", (e) => {
            var href = $(e.currentTarget).data("href");
            window.location = href;
        });

        // Smooth scroll animations
        $('.info-card, .stat-item, .progress-tracker').each(function(i) {
            $(this).css('animation', `fadeInUp 0.6s ease ${i * 0.1}s forwards`);
            $(this).css('opacity', '0');
        });

        // Add fadeInUp animation
        $('<style>').text(`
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
        `).appendTo('head');

        // Counter animation for stat values
        $('.stat-item-value').each(function() {
            const $this = $(this);
            const text = $this.text();
            const hasNumber = /\d/.test(text);

            if (hasNumber) {
                const numberMatch = text.match(/[\d,]+/);
                if (numberMatch) {
                    const number = parseInt(numberMatch[0].replace(/,/g, ''));
                    const prefix = text.substring(0, text.indexOf(numberMatch[0]));
                    const suffix = text.substring(text.indexOf(numberMatch[0]) + numberMatch[0].length);

                    $({ countNum: 0 }).animate({ countNum: number }, {
                        duration: 2000,
                        easing: 'swing',
                        step: function() {
                            $this.text(prefix + Math.floor(this.countNum).toLocaleString() + suffix);
                        },
                        complete: function() {
                            $this.text(prefix + number.toLocaleString() + suffix);
                        }
                    });
                }
            }
        });
    });

    // Dropdown functionality
    jQuery(document).ready(function(e) {
        e(".dropdown-toggle").click(function() {
            var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
            e(".button-dropdown .dropdown-menu").hide();
            e(".button-dropdown .dropdown-toggle").removeClass("active");
            if (t) {
                e(this).parents(".button-dropdown").children(".dropdown-menu").toggle()
                    .parents(".button-dropdown").children(".dropdown-toggle").addClass("active");
            }
        });

        e(document).bind("click", function(t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) {
                e(".button-dropdown .dropdown-menu").hide();
                e(".button-dropdown .dropdown-toggle").removeClass("active");
            }
        });
    });

    // CNIC Expiry Modal - Check PHP variable in JavaScript
    var cnicExpiryAlert = <?php echo json_encode($cnicExpiryAlert ?? false); ?>;
    
    if (cnicExpiryAlert) {
        $(document).ready(function() {
            setTimeout(function() {
                $('#cnicExpiryModal').modal({
                    backdrop: 'static',
                    keyboard: false,
                    show: true
                });
            }, 500);
        });
    }
</script>
    <!-- CNIC Expiry Alert Modal -->
<div class="modal fade" id="cnicExpiryModal" tabindex="-1" role="dialog" aria-labelledby="cnicExpiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #ff9800 0%, #ff5722 100%); color: white; border-bottom: none;">
                <h5 class="modal-title" id="cnicExpiryModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i> CNIC Expiry Alert 
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 30px;">
                <div class="text-center mb-4">
                    <i class="fas fa-id-card fa-4x mb-3" style="color: #ff9800;"></i>
                    <h4 style="color: #d84315; font-weight: 700;">Your CNIC Will Expire Soon! | آپ کے شناختی کارڈ کی میعاد ختم ہونے والی ہے۔</h4>
                </div>
                
                <div class="alert alert-warning" style="border-left: 6px solid #ff9800; background-color: #fff3e0;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar-exclamation fa-2x mr-3" style="color: #ff9800;"></i>
                        <div>
                            <h6 class="mb-1" style="color: #e65100;">Important Notice | اہم نوٹس</h6>
                            <p class="mb-0">Your CNIC is approaching expiry. Please renew it to avoid disruption in Himmat Card services.</p>
                            <p class="mb-0">آپ کا قومی شناختی کارڈ کی میعاد ختم ہونے والی ہے۔ براہ کرم ہمت کارڈ کی خدمات میں رکاوٹ سے بچنے کے لیے اسے تجدید کریں۔</p>
                        </div>
                    </div>
                </div>

                <div class="info-card" style="background: #f5f5f5; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                    <div class="row text-center">
                        <div class="col-md-6 mb-3">
                            <div class="text-muted small mb-2">CNIC Issue Date</div>
                            <div class="h5 font-weight-bold text-primary">
                                @if($cnicIssueDate)
                                    {{ $cnicIssueDate->format('d-m-Y') }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted small mb-2">Expiry Date</div>
                            <div class="h5 font-weight-bold text-danger">
                                @if($cnicExpiryDate)
                                    {{ $cnicExpiryDate->format('d-m-Y') }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <div class="badge badge-warning p-2" style="font-size: 1rem;">
                            <i class="fas fa-clock mr-1"></i>
                            Expires in: {{ $daysToExpiry }} days 
                        </div>
                    </div>
                </div>

                <div class="alert alert-info" style="border-left: 6px solid #2196f3;">
                    <h6><i class="fas fa-info-circle mr-2"></i> Action Required | ضروری اقدامات:</h6>
                    <ol class="mb-0 pl-3">
                        <li>Visit your nearest <strong>NADRA Registration Center</strong></li>
                        <li>اپنے قریب ترین <strong>نادرا رجسٹریشن سینٹر</strong> پر جائیں</li>
                        <li>Apply for CNIC renewal at least <strong>1 month before expiry</strong></li>
                        <li>کارڈ کی میعاد ختم ہونے سے کم از کم <strong>1 ماہ پہلے</strong> اس کی تجدید کے لیے درخواست دیں</li>
                        <li>After renewal, update your new CNIC details with Social Welfare Department</li>
                        <li>تجدید کے بعد، اپنی نئی قومی شناختی کارڈ کی تفصیلات سماجی بہبود کے محکمے کو اپ ڈیٹ کریں</li>
                    </ol>
                </div>
            </div>
            <div class="modal-footer" style="border-top: none; background: #f8f9fa; border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
                <a href="https://www.nadra.gov.pk/" target="_blank" class="btn btn-primary">
                    <i class="fas fa-external-link-alt mr-1"></i> Visit NADRA Website
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
