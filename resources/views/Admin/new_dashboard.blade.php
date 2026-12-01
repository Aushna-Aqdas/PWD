<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SW&BM - Management Dashboard</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/Logo png-01.png') }}" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-navy: #0E3E65;
            --primary-navy-dark: #082842;
            --secondary-blue: #1E6091;
            --accent-gold: #F59E0B;
            --accent-gold-dark: #D97706;
            --light-bg: #F0F4F8;
            --card-border: rgba(226, 232, 240, 0.95);
            --card-shadow: 0 10px 30px rgba(14, 62, 101, 0.08);
            --hover-shadow: 0 20px 45px rgba(14, 62, 101, 0.16);
            --transition-smooth: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light-bg);
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navigation Bar */
        .admin-navbar {
            background: linear-gradient(135deg, var(--primary-navy) 0%, #124B78 100%);
            padding: 0.85rem 0;
            box-shadow: 0 4px 18px rgba(14, 62, 101, 0.2);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #FFFFFF;
        }

        .brand-link:hover {
            color: #FFFFFF;
        }

        .brand-logo {
            height: 42px;
            width: auto;
            border-radius: 8px;
            background: #FFFFFF;
            padding: 3px;
        }

        .brand-text h1 {
            font-size: 1.25rem;
            font-weight: 800;
            line-height: 1.2;
            margin: 0;
            letter-spacing: -0.3px;
        }

        .brand-text span {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.82);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 600;
        }

        /* User Profile Pill - Clean Dynamic Design (No hardcoded role) */
        .user-pill {
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            padding: 7px 18px;
            border-radius: 50rem;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            letter-spacing: -0.2px;
        }

        .user-pill i {
            color: var(--accent-gold);
            font-size: 1.1rem;
        }

        .btn-logout {
            background: #DC2626;
            border: 1px solid #DC2626;
            color: #FFFFFF;
            font-weight: 600;
            padding: 7px 18px;
            border-radius: 8px;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition-smooth);
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #B91C1C;
            border-color: #B91C1C;
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
        }

        /* Hero / Header Greeting Section */
        .dashboard-hero {
            background: linear-gradient(135deg, var(--primary-navy) 0%, #154C78 50%, #1E6091 100%);
            color: #FFFFFF;
            padding: 36px 0 32px;
            position: relative;
            text-align: center;
            border-bottom: 4px solid var(--accent-gold);
            box-shadow: 0 4px 15px rgba(14, 62, 101, 0.12);
        }

        .hero-title {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .hero-title .user-highlight {
            color: #FDE047;
            text-decoration: underline;
            text-decoration-color: rgba(253, 224, 71, 0.4);
            text-underline-offset: 4px;
        }

        .hero-subtitle {
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.95rem;
            margin-bottom: 0;
            font-weight: 500;
        }

        /* Main Section Container for the 2 Cards - Completely BELOW the Blue Banner */
        .main-container {
            margin-top: 42px;
            margin-bottom: 35px;
            position: relative;
            flex: 1;
            display: flex;
            align-items: center;
        }

        /* The 2 Clickable Feature Cards (Compact & Elegant) */
        .feature-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1.5px solid var(--card-border);
            box-shadow: 0 6px 20px rgba(14, 62, 101, 0.07);
            padding: 28px 24px 22px;
            text-decoration: none !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: var(--transition-smooth);
            height: 100%;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            max-width: 380px;
            margin: 0 auto;
        }

        .card-pill-tag {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 3px 12px;
            border-radius: 20px;
            margin-bottom: 16px;
            display: inline-block;
        }

        /* Verification Card Theme */
        .card-verification {
            border-top: 5px solid var(--accent-gold);
        }

        .card-verification .card-pill-tag {
            background: #FEF3C7;
            color: #92400E;
        }

        .card-verification:hover {
            border-color: var(--accent-gold);
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(245, 158, 11, 0.2);
        }

        /* Users Card Theme */
        .card-users {
            border-top: 5px solid var(--primary-navy);
        }

        .card-users .card-pill-tag {
            background: #E0E7FF;
            color: #3730A3;
        }

        .card-users:hover {
            border-color: var(--primary-navy);
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(14, 62, 101, 0.2);
        }

        /* Issues Card Theme (Red / Warning - Director Batch Issues) */
        .card-issues {
            border-top: 5px solid #DC2626;
        }

        .card-issues .card-pill-tag {
            background: #FEE2E2;
            color: #991B1B;
        }

        .card-issues:hover {
            border-color: #DC2626;
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(220, 38, 38, 0.22);
        }

        /* Batch Wise Count Card Theme (Teal/Emerald) */
        .card-batch-count {
            border-top: 5px solid #0D9488;
        }

        .card-batch-count .card-pill-tag {
            background: #CCFBF1;
            color: #0F766E;
        }

        .card-batch-count:hover {
            border-color: #0D9488;
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(13, 148, 136, 0.22);
        }

        /* Compact Icon Circle */
        .card-icon-wrapper {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 16px;
            transition: var(--transition-smooth);
        }

        .card-verification .card-icon-wrapper {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
            color: #B45309;
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.18);
        }

        .card-users .card-icon-wrapper {
            background: linear-gradient(135deg, #E2E8F0 0%, #CFE2FE 100%);
            color: var(--primary-navy);
            box-shadow: 0 6px 16px rgba(14, 62, 101, 0.14);
        }

        .card-issues .card-icon-wrapper {
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            color: #DC2626;
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.18);
        }

        .card-batch-count .card-icon-wrapper {
            background: linear-gradient(135deg, #CCFBF1 0%, #99F6E4 100%);
            color: #0F766E;
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.18);
        }

        /* Pending Pool Card Theme (Deep Orange/Rust) */
        .card-pending-pool {
            border-top: 5px solid #EA580C;
        }

        .card-pending-pool .card-pill-tag {
            background: #FFEDD5;
            color: #9A3412;
        }

        .card-pending-pool:hover {
            border-color: #EA580C;
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(234, 88, 12, 0.22);
        }

        .card-pending-pool .card-icon-wrapper {
            background: linear-gradient(135deg, #FFEDD5 0%, #FED7AA 100%);
            color: #EA580C;
            box-shadow: 0 6px 16px rgba(234, 88, 12, 0.18);
        }

        .btn-orange {
            background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(234, 88, 12, 0.28);
        }

        .card-pending-pool:hover .btn-orange {
            background: linear-gradient(135deg, #C2410C 0%, #9A3412 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(234, 88, 12, 0.4);
        }

        .feature-card:hover .card-icon-wrapper {
            transform: scale(1.08);
        }

        .card-title-text {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--primary-navy);
            margin-bottom: 8px;
            letter-spacing: -0.3px;
        }

        .card-desc-text {
            color: #64748B;
            font-size: 0.88rem;
            line-height: 1.55;
            margin-bottom: 20px;
            max-width: 320px;
        }

        /* Action Buttons Inside Cards */
        .card-action-btn {
            padding: 10px 22px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.92rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition-smooth);
            border: none;
            width: 100%;
            max-width: 240px;
            justify-content: center;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--accent-gold) 0%, #E89E00 100%);
            color: #0E3E65;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
        }

        .card-verification:hover .btn-gold {
            background: linear-gradient(135deg, #E89E00 0%, #C98800 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
        }

        .btn-navy {
            background: linear-gradient(135deg, var(--primary-navy) 0%, #1A5487 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(14, 62, 101, 0.25);
        }

        .card-users:hover .btn-navy {
            background: linear-gradient(135deg, var(--primary-navy-dark) 0%, #123C62 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(14, 62, 101, 0.35);
        }

        .btn-red {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.28);
        }

        .card-issues:hover .btn-red {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(220, 38, 38, 0.4);
        }

        .btn-teal {
            background: linear-gradient(135deg, #0D9488 0%, #0F766E 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.28);
        }

        .card-batch-count:hover .btn-teal {
            background: linear-gradient(135deg, #0F766E 0%, #115E59 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(13, 148, 136, 0.4);
        }

        /* Footer */
        .admin-footer {
            background: #FFFFFF;
            border-top: 1px solid #E2E8F0;
            padding: 18px 0;
            margin-top: auto;
        }

        .footer-logo {
            height: 36px;
            width: auto;
        }
    </style>
</head>
<body>

    <!-- Top Sticky Header Bar with Logout -->
    <header class="admin-navbar">
        <div class="container px-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <a href="{{ route('admin.new.dashboard') }}" class="brand-link">
                    <img src="{{ asset('images/Logo png-01.png') }}" alt="Logo" class="brand-logo" onerror="this.style.display='none'">
                    <div class="brand-text">
                        <h1>SW&BM Portal</h1>
                        <span>Government of Punjab</span>
                    </div>
                </a>

                <div class="d-flex align-items-center gap-3">
                    @auth
                        <!-- Dynamic User Name Display (No hardcoded Admin) -->
                        <div class="user-pill">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ auth()->user()->name ?? 'User' }}</span>
                        </div>

                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn-logout" title="Sign out of account">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Welcome Greeting Section -->
    <section class="dashboard-hero">
        <div class="container px-4">
            <!-- Dynamic Welcome Name -->
            <h2 class="hero-title">Welcome, <span class="user-highlight">{{ auth()->user()->name ?? 'User' }}</span>!</h2>
            <p class="hero-subtitle">
                Social Welfare & Bait-ul-Maal Department - Central Management Portal
            </p>
        </div>
    </section>

    <!-- Main Section: Five Clickable Feature Cards (Compact & Balanced) -->
    <main class="main-container">
        <div class="container px-4" style="max-width: 1400px;">
            <div class="row g-4 justify-content-center">

                <!-- 1. Himmat Card Verification -->
                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-10 col-12">
                    <a href="{{ route('Himmatcard.himmatcardverification') }}" class="feature-card card-verification">
                        <span class="card-pill-tag"><i class="fas fa-check-circle me-1"></i> Verification Portal</span>
                        <div class="card-icon-wrapper">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h3 class="card-title-text">Himmat Card Verification</h3>
                        <p class="card-desc-text">
                            Search by CNIC to verify PWD registration, Himmat Card issuance status, biometric verification, and tranche disbursement records.
                        </p>
                        <div class="card-action-btn btn-gold">
                            <i class="fas fa-search me-1"></i> Open Verification Link
                            <i class="fas fa-arrow-right ms-auto"></i>
                        </div>
                    </a>
                </div>

                <!-- 2. Manage Users -->
                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-10 col-12">
                    <a href="{{ route('users.index') }}" class="feature-card card-users">
                        <span class="card-pill-tag"><i class="fas fa-shield-alt me-1"></i> User Management</span>
                        <div class="card-icon-wrapper">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h3 class="card-title-text">Manage Users</h3>
                        <p class="card-desc-text">
                            Full user administration. View registered users, create new accounts, edit credentials, assign roles, and manage access with pagination.
                        </p>
                        <div class="card-action-btn btn-navy">
                            <i class="fas fa-user-edit me-1"></i> Manage Users
                            <i class="fas fa-arrow-right ms-auto"></i>
                        </div>
                    </a>
                </div>

                <!-- 3. Himmat Card Issues (Director Batch Issues) -->
                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-10 col-12">
                    <a href="{{ route('bvs.report') }}" class="feature-card card-issues">
                        <span class="card-pill-tag"><i class="fas fa-exclamation-triangle me-1"></i> Batch Issues</span>
                        <div class="card-icon-wrapper">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h3 class="card-title-text">Himmat Card Issues</h3>
                        <p class="card-desc-text">
                            Track and analyze Himmat Card batch issues, biometric verification (BVS) errors, tranche disbursement problems, and combined reports.
                        </p>
                        <div class="card-action-btn btn-red">
                            <i class="fas fa-exclamation-circle me-1"></i> Open HC Issues
                            <i class="fas fa-arrow-right ms-auto"></i>
                        </div>
                    </a>
                </div>

                <!-- 4. HC Batch Wise Count -->
                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-10 col-12">
                    <a href="{{ route('admin.batch.wise.count') }}" class="feature-card card-batch-count">
                        <span class="card-pill-tag"><i class="fas fa-layer-group me-1"></i> Batch Counts</span>
                        <div class="card-icon-wrapper">
                            <i class="fas fa-list-ol"></i>
                        </div>
                        <h3 class="card-title-text">HC Batch Wise Count</h3>
                        <p class="card-desc-text">
                            Tranche transaction summaries for Batch 1, 2, 3-A, and 3-B. Monitor active tranches, top-ups, debits, and reconciliation counts.
                        </p>
                        <div class="card-action-btn btn-teal">
                            <i class="fas fa-table me-1"></i> View Batch Counts
                            <i class="fas fa-arrow-right ms-auto"></i>
                        </div>
                    </a>
                </div>

                <!-- 5. Pending POL (Proof of Life) -->
                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-10 col-12">
                    <a href="{{ route('admin.pending.pool') }}" class="feature-card card-pending-pool">
                        <span class="card-pill-tag"><i class="fas fa-hourglass-half me-1"></i> PENDING POL</span>
                        <div class="card-icon-wrapper">
                            <i class="fas fa-user-slash"></i>
                        </div>
                        <h3 class="card-title-text">Pending POL (Proof of Life)</h3>
                        <p class="card-desc-text">
                            Deceased, negative list, and invalid customer data cases across batches. Filter by division/issue and export report.
                        </p>
                        <div class="card-action-btn btn-orange">
                            <i class="fas fa-list-check me-1"></i> Open Pending POL
                            <i class="fas fa-arrow-right ms-auto"></i>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="admin-footer">
        <div class="container px-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('images/PITBLOGO.png') }}" alt="PITB" class="footer-logo" onerror="this.style.display='none'">
                    <span class="text-muted small"><b>A Project of Government of Punjab</b> &bull; Developed by PITB</span>
                    <img src="{{ asset('images/swd.png') }}" alt="SWD" class="footer-logo" onerror="this.style.display='none'">
                </div>
                <div class="text-muted small">
                    &copy; {{ date('Y') }} Social Welfare & Bait-ul-Maal Department. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
