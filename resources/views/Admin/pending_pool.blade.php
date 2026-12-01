<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HC Pending POL (Proof of Life) - Social Welfare & Bait-ul-Maal Department</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-navy: #0E3E65;
            --primary-navy-dark: #092C48;
            --primary-blue-light: #EBF4FC;
            --accent-gold: #F59E0B;
            --bg-canvas: #F8FAFC;
            --text-main: #1E293B;
            --text-muted-custom: #64748B;
            --border-card: #E2E8F0;
            --transition-smooth: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 0;
        }

        /* Top Sticky Header Bar */
        .admin-navbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .brand-logo {
            height: 48px;
            width: auto;
            object-fit: contain;
        }

        .brand-text h1 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary-navy);
            margin: 0;
            line-height: 1.2;
        }

        .brand-text span {
            font-size: 0.76rem;
            color: #64748B;
            font-weight: 600;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .user-pill {
            background: #F1F5F9;
            color: var(--primary-navy);
            padding: 7px 18px;
            border-radius: 50rem;
            font-size: 0.90rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }

        .btn-nav-dashboard {
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            color: var(--primary-navy);
            font-weight: 600;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .btn-nav-dashboard:hover {
            background: var(--primary-navy);
            color: #FFFFFF;
            border-color: var(--primary-navy);
        }

        .btn-logout {
            background: #DC2626;
            border: 1px solid #DC2626;
            color: #FFFFFF;
            font-weight: 600;
            padding: 7px 16px;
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
        }

        /* Hero Greeting Section */
        .dashboard-hero {
            background: linear-gradient(135deg, #7C2D12 0%, #9A3412 50%, #C2410C 100%);
            color: #FFFFFF;
            padding: 28px 0 24px;
            text-align: center;
            border-bottom: 4px solid var(--accent-gold);
            box-shadow: 0 4px 15px rgba(124, 45, 18, 0.15);
        }

        .hero-title {
            font-size: 1.85rem;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .hero-subtitle {
            font-size: 0.95rem;
            color: #FED7AA;
            margin-bottom: 0;
            max-width: 820px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Stat Summary Cards */
        .stat-card {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid #E2E8F0;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            height: 100%;
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
        }

        .stat-card-total::before { background: #0E3E65; }
        .stat-card-deceased::before { background: #DC2626; }
        .stat-card-invalid::before { background: #EA580C; }
        .stat-card-negative::before { background: #7E22CE; }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .stat-val {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.15;
            margin-bottom: 2px;
            font-variant-numeric: tabular-nums;
        }

        .stat-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }

        /* Filter Box */
        .filter-card {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid #E2E8F0;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .filter-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-select-custom, .form-input-custom {
            border: 1.5px solid #CBD5E1;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #1E293B;
            padding: 8px 12px;
            transition: var(--transition-smooth);
        }

        .form-select-custom:focus, .form-input-custom:focus {
            border-color: var(--primary-navy);
            box-shadow: 0 0 0 3px rgba(14, 62, 101, 0.12);
            outline: none;
        }

        .btn-filter {
            background: linear-gradient(135deg, var(--primary-navy) 0%, #154C78 100%);
            color: #FFFFFF;
            border: none;
            padding: 9px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition-smooth);
        }

        .btn-filter:hover {
            background: linear-gradient(135deg, var(--primary-navy-dark) 0%, #0E3E65 100%);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(14, 62, 101, 0.25);
        }

        .btn-reset {
            background: #F8FAFC;
            border: 1.5px solid #CBD5E1;
            color: #475569;
            padding: 9px 14px;
            border-radius: 8px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition-smooth);
        }

        .btn-reset:hover {
            background: #E2E8F0;
            color: #1E293B;
        }

        .btn-export {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: #FFFFFF;
            border: none;
            padding: 9px 22px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .btn-export:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        /* ===== Main Sheet Card ===== */
        .sheet-card {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid #E2E8F0;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
        }

        .sheet-card-header {
            background: linear-gradient(135deg, #0E3E65 0%, #154C78 100%);
            color: #FFFFFF;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .sheet-title-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sheet-icon-pill {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .sheet-title {
            font-size: 1.1rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.2px;
        }

        .count-pill {
            background: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
            border-radius: 50rem;
            padding: 4px 14px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        /* Sheet Table */
        .sheet-table {
            margin-bottom: 0;
            font-size: 0.875rem;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .sheet-table thead {
            background: #0E3E65;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .sheet-table thead th {
            padding: 13px 16px;
            font-weight: 800;
            color: #FFFFFF;
            text-transform: uppercase;
            font-size: 0.74rem;
            letter-spacing: 0.6px;
            border: none;
            white-space: nowrap;
        }

        .sheet-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .sheet-table tbody tr:nth-child(even) {
            background-color: #FAFBFC;
        }

        .sheet-table tbody tr:hover {
            background-color: #F1F5F9 !important;
        }

        .sheet-table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #EDF2F7;
            color: #334155;
        }

        .cell-index {
            color: #94A3B8;
            font-size: 0.8rem;
            font-weight: 700;
            text-align: center;
            width: 45px;
        }

        .cell-division {
            font-weight: 800;
            color: var(--primary-navy);
            white-space: nowrap;
        }

        .cell-name {
            font-weight: 700;
            color: #0F172A;
            white-space: nowrap;
        }

        .cell-cnic {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 0.90rem;
            font-weight: 700;
            color: var(--primary-navy);
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            padding: 3px 8px;
            border-radius: 6px;
            white-space: nowrap;
            letter-spacing: 0.5px;
            user-select: all;
            display: inline-block;
        }

        .cell-phone {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
            user-select: all;
        }

        /* Batch Badges */
        .badge-batch-tag {
            font-size: 0.76rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
            display: inline-block;
        }

        .badge-batch-1 { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
        .badge-batch-2 { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
        .badge-batch-3 { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
        .badge-batch-3b { background: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA; }
        .badge-batch-sped { background: #FAF5FF; color: #7E22CE; border: 1px solid #E9D5FF; }

        /* Issue Badges */
        .badge-issue {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            line-height: 1.35;
            white-space: normal;
            max-width: 320px;
        }

        .badge-deceased {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .badge-invalid {
            background: #FFFBEB;
            color: #92400E;
            border: 1px solid #FDE68A;
        }

        .badge-negative {
            background: #FAF5FF;
            color: #6B21A8;
            border: 1px solid #E9D5FF;
        }

        .cell-address {
            max-width: 260px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 0.82rem;
            color: #64748B;
        }

        /* ===== Sheet Footer / Pagination Styling ===== */
        .sheet-footer {
            background: #FFFFFF;
            padding: 16px 24px;
            border-top: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .pagination-info-box {
            font-size: 0.88rem;
            color: #475569;
            font-weight: 500;
        }

        .pagination-info-box strong {
            color: #0F172A;
        }

        /* STRICT Bootstrap Pagination Styling (NO HUGE SVGS) */
        .pagination {
            margin: 0 !important;
            padding: 0 !important;
            display: flex !important;
            list-style: none !important;
            gap: 4px !important;
            align-items: center !important;
        }

        .pagination svg,
        .pagination img {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        .page-item .page-link {
            border-radius: 8px !important;
            border: 1.5px solid #CBD5E1 !important;
            color: var(--primary-navy) !important;
            font-weight: 700 !important;
            font-size: 0.85rem !important;
            padding: 6px 14px !important;
            transition: var(--transition-smooth) !important;
            background: #FFFFFF !important;
            text-decoration: none !important;
            min-width: 36px !important;
            text-align: center !important;
        }

        .page-item.active .page-link {
            background: var(--primary-navy) !important;
            border-color: var(--primary-navy) !important;
            color: #FFFFFF !important;
            box-shadow: 0 2px 8px rgba(14, 62, 101, 0.28) !important;
        }

        .page-item .page-link:hover:not(.active) {
            background: #E2E8F0 !important;
            border-color: #94A3B8 !important;
            color: var(--primary-navy-dark) !important;
        }

        .page-item.disabled .page-link {
            color: #94A3B8 !important;
            background: #F8FAFC !important;
            border-color: #E2E8F0 !important;
            cursor: not-allowed !important;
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

    <!-- Top Sticky Header Bar -->
    <header class="admin-navbar">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <a href="{{ route('admin.new.dashboard') }}" class="brand-link">
                    <img src="{{ asset('images/Logo png-01.png') }}" alt="Logo" class="brand-logo" onerror="this.style.display='none'">
                    <div class="brand-text">
                        <h1>SW&BM Portal</h1>
                        <span>Government of Punjab</span>
                    </div>
                </a>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @auth
                        <div class="user-pill">
                            <i class="fas fa-user-circle text-primary"></i>
                            <span>{{ auth()->user()->name ?? 'User' }}</span>
                        </div>
                    @endauth

                    <a href="{{ route('admin.new.dashboard') }}" class="btn-nav-dashboard">
                        <i class="fas fa-arrow-left"></i>
                        <span>Dashboard</span>
                    </a>

                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn-logout" title="Sign out">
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
            <h2 class="hero-title"><i class="fas fa-user-slash me-2"></i>HC Pending POL (Proof of Life)</h2>
            <p class="hero-subtitle">
                Social Welfare & Bait-ul-Maal Department - BOP Transaction Rejections & Pending Action Beneficiaries
            </p>
        </div>
    </section>

    <!-- Main Container -->
    <main class="py-4 my-2 flex-grow-1">
        <div class="container-fluid px-4" style="max-width: 1480px;">

            <!-- Stat Summary Cards Row -->
            <div class="row g-3 mb-4">
                <!-- Total -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="stat-card stat-card-total">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #0E3E65 0%, #1E6091 100%);">
                            <i class="fas fa-users-slash"></i>
                        </div>
                        <div>
                            <div class="stat-val">{{ number_format($totalCount) }}</div>
                            <div class="stat-title">Total In Pending POL</div>
                        </div>
                    </div>
                </div>

                <!-- Deceased -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="stat-card stat-card-deceased">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);">
                            <i class="fas fa-heart-crack"></i>
                        </div>
                        <div>
                            <div class="stat-val text-danger">{{ number_format($deceasedCount) }}</div>
                            <div class="stat-title">Deceased Customers</div>
                        </div>
                    </div>
                </div>

                <!-- Invalid Customer Data -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="stat-card stat-card-invalid">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                            <i class="fas fa-id-card-clip"></i>
                        </div>
                        <div>
                            <div class="stat-val text-warning">{{ number_format($invalidDataCount) }}</div>
                            <div class="stat-title">Invalid Customer Data</div>
                        </div>
                    </div>
                </div>

                <!-- Negative List -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <div class="stat-card stat-card-negative">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #9333EA 0%, #7E22CE 100%);">
                            <i class="fas fa-ban"></i>
                        </div>
                        <div>
                            <div class="stat-val" style="color: #9333EA;">{{ number_format($negativeListCount) }}</div>
                            <div class="stat-title">Negative List CNICs</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="filter-card">
                <form method="GET" action="{{ route('admin.pending.pool') }}" class="row g-3 align-items-end">
                    <!-- Batch -->
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12">
                        <label class="filter-label"><i class="fas fa-layer-group text-primary"></i> Batch</label>
                        <select name="batch" class="form-select form-select-custom w-100">
                            <option value="">All Batches</option>
                            @foreach($batches as $b)
                                <option value="{{ $b }}" {{ request('batch') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Division -->
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12">
                        <label class="filter-label"><i class="fas fa-map-location-dot text-primary"></i> Division</label>
                        <select name="division" class="form-select form-select-custom w-100">
                            <option value="">All Divisions</option>
                            @foreach($divisions as $div)
                                <option value="{{ $div }}" {{ request('division') == $div ? 'selected' : '' }}>{{ $div }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Issue -->
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                        <label class="filter-label"><i class="fas fa-circle-exclamation text-primary"></i> Issue / Reason</label>
                        <select name="issue" class="form-select form-select-custom w-100">
                            <option value="">All Issues</option>
                            @foreach($issues as $iss)
                                <option value="{{ $iss }}" {{ request('issue') == $iss ? 'selected' : '' }}>{{ $iss }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search -->
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                        <label class="filter-label"><i class="fas fa-magnifying-glass text-primary"></i> Search</label>
                        <input type="text" name="search" class="form-control form-input-custom" placeholder="Search CNIC, Name or Phone..." value="{{ request('search') }}">
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-xl-2 col-lg-12 col-md-6 col-sm-6 col-12 d-flex gap-2 justify-content-xl-end">
                        <button type="submit" class="btn-filter" title="Apply Filters">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('admin.pending.pool') }}" class="btn-reset" title="Reset Filters">
                            <i class="fas fa-rotate-left"></i>
                        </a>
                        <a href="{{ route('admin.pending.pool.export', request()->query()) }}" class="btn-export" title="Export Full Result to CSV/Excel">
                            <i class="fas fa-file-excel"></i> Export
                        </a>
                    </div>
                </form>
            </div>

            <!-- ===== Master Sheet Card ===== -->
            <div class="sheet-card">
                <div class="sheet-card-header">
                    <div class="sheet-title-wrapper">
                        <span class="sheet-icon-pill">
                            <i class="fas fa-table-list"></i>
                        </span>
                        <div>
                            <h3 class="sheet-title">Pending POL Beneficiaries Master Sheet</h3>
                            <span class="small text-white-50">Filtered or full transaction discrepancy records</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="count-pill">
                            <i class="fas fa-list-check me-1"></i> {{ number_format($records->total()) }} Records
                        </span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="sheet-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th>Division</th>
                                <th>District</th>
                                <th>Tehsil</th>
                                <th>Beneficiary Name</th>
                                <th>CNIC</th>
                                <th>Phone</th>
                                <th>Batch</th>
                                <th>CNIC Issue Date</th>
                                <th>BOP Issue / Reason</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $index => $row)
                                <tr>
                                    <td class="cell-index">
                                        {{ ($records->currentPage() - 1) * $records->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="cell-division">{{ $row->Divisions ?? '-' }}</td>
                                    <td>{{ $row->District ?? '-' }}</td>
                                    <td>{{ $row->Tehsil ?? '-' }}</td>
                                    <td class="cell-name">
                                        <i class="fas fa-user-circle text-muted me-1"></i> {{ $row->name ?? '-' }}
                                    </td>
                                    <td>
                                        <span class="cell-cnic">{{ $row->cnic ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="cell-phone">{{ $row->phone ?? '-' }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $bClass = 'badge-batch-1';
                                            if (stripos($row->batch_no, '2') !== false) $bClass = 'badge-batch-2';
                                            elseif (stripos($row->batch_no, '3-B') !== false) $bClass = 'badge-batch-3b';
                                            elseif (stripos($row->batch_no, '3') !== false) $bClass = 'badge-batch-3';
                                            elseif (stripos($row->batch_no, 'sped') !== false) $bClass = 'badge-batch-sped';
                                        @endphp
                                        <span class="badge-batch-tag {{ $bClass }}">{{ $row->batch_no ?? '-' }}</span>
                                    </td>
                                    <td class="small text-muted">{{ $row->cnic_issuedate ?? '-' }}</td>
                                    <td>
                                        @if(stripos($row->Issue, 'deceased') !== false)
                                            <span class="badge-issue badge-deceased">
                                                <i class="fas fa-heart-crack"></i> {{ $row->Issue }}
                                            </span>
                                        @elseif(stripos($row->Issue, 'negative') !== false)
                                            <span class="badge-issue badge-negative">
                                                <i class="fas fa-ban"></i> {{ $row->Issue }}
                                            </span>
                                        @else
                                            <span class="badge-issue badge-invalid">
                                                <i class="fas fa-triangle-exclamation"></i> {{ $row->Issue }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="cell-address" title="{{ $row->address }}">
                                        {{ $row->address ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-5 text-muted">
                                        <i class="fas fa-check-circle text-success fa-3x mb-3 d-block"></i>
                                        <h5>No Records Found in Pending POL</h5>
                                        <p class="small text-muted mb-0">No beneficiaries match the current filter criteria.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer with Clean Bootstrap 4 Pagination (NO GIANT SVGS) -->
                @if($records->hasPages())
                    <div class="sheet-footer">
                        <div class="pagination-info-box">
                            <i class="fas fa-list-ol text-primary me-1"></i>
                            Showing <strong>{{ $records->firstItem() ?? 0 }}</strong> to <strong>{{ $records->lastItem() ?? 0 }}</strong> of <strong>{{ number_format($records->total()) }}</strong> total beneficiaries
                        </div>
                        <div>
                            {{ $records->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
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

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
