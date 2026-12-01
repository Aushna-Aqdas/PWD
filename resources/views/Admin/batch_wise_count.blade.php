<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HC Batch Wise Counts - Social Welfare & Bait-ul-Maal Department</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons & Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-navy: #0E3E65;
            --primary-navy-dark: #092C48;
            --accent-gold: #F59E0B;
            --bg-canvas: #EEF2F6;
            --text-main: #1E293B;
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
            background: linear-gradient(135deg, var(--primary-navy) 0%, #154C78 50%, #1E6091 100%);
            color: #FFFFFF;
            padding: 30px 0 26px;
            text-align: center;
            border-bottom: 4px solid var(--accent-gold);
            box-shadow: 0 4px 15px rgba(14, 62, 101, 0.12);
        }

        .hero-title {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .hero-subtitle {
            font-size: 0.95rem;
            color: #E2E8F0;
            margin-bottom: 0;
            max-width: 780px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Controls bar */
        .controls-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .badge-read-only {
            background: #EFF6FF;
            color: #1D4ED8;
            border: 1px solid #BFDBFE;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-interactive {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-expand-all {
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: var(--primary-navy);
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-expand-all:hover {
            background: #F1F5F9;
            border-color: #94A3B8;
        }

        /* ===== Tranche card (current + expandable) ===== */
        .tr-card {
            border: 2px solid #1c2b38;
            background: linear-gradient(180deg, #f7f9fb, #eef2f5);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            overflow: hidden;
            transition: var(--transition-smooth);
        }

        .tr-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .tr-card .tr-head {
            background: #0e3e66;
            color: #fff;
            padding: 14px 20px;
            font-family: inherit;
            text-transform: uppercase;
            font-weight: 800;
            text-align: center;
            letter-spacing: .5px;
            font-size: 1.05rem;
        }

        .tr-card .card-body {
            padding: 1.5rem 2rem;
        }

        .tr-current-label {
            font-size: 12px;
            color: #5a6b78;
            text-transform: uppercase;
            letter-spacing: .6px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .tr-current-number {
            font-size: 22px;
            font-weight: 800;
            color: #0e3e66;
        }

        .tr-stat-box {
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            background: #fff;
            border: 1px solid #E2E8F0;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 80px;
            height: 100%;
        }

        .tr-stat-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
        }

        .tr-stat-label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 2px;
            line-height: 1.3;
        }

        .tr-stat-value {
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
            user-select: all;
        }

        /* Clickable Stat Box (Current Processing) */
        a.tr-stat-box.tr-stat-clickable {
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: var(--transition-smooth);
            position: relative;
        }

        a.tr-stat-box.tr-stat-clickable:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(14, 62, 101, 0.12);
            border-color: #3B82F6;
            background: #FFFFFF;
        }

        a.tr-stat-box.tr-stat-clickable:hover .tr-stat-label {
            color: #1D4ED8;
        }

        a.tr-stat-box.tr-stat-clickable:hover .count-span {
            text-decoration: underline;
        }

        .ext-indicator {
            font-size: 0.70rem;
            opacity: 0.45;
            margin-left: 4px;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        a.tr-stat-box.tr-stat-clickable:hover .ext-indicator {
            opacity: 1;
            transform: translate(1px, -1px);
        }

        /* Clickable Table Links (ALL Tranches) */
        .tr-table-link {
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 6px;
            border-radius: 4px;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }

        .tr-table-link:hover {
            text-decoration: underline;
            background-color: #E2E8F0;
            transform: scale(1.05);
        }

        .text-warning-dark {
            color: #B45309 !important;
        }

        .tr-expand-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            user-select: none;
            padding: 11px 18px;
            margin-top: 18px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: #fff;
            font-size: 13px;
            font-weight: 700;
            color: #0e3e66;
            transition: var(--transition-smooth);
        }

        .tr-expand-toggle:hover {
            background: #F8FAFC;
            border-color: #94A3B8;
        }

        .tr-expand-toggle .bi {
            transition: transform .25s ease;
            font-size: 1.1rem;
        }

        .tr-expand-toggle.open .bi {
            transform: rotate(180deg);
        }

        .tr-expand-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height .35s ease;
        }

        .tr-expand-body.open {
            max-height: 2500px;
        }

        .tr-table-wrap {
            margin-top: 12px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .tr-table-wrap table {
            margin-bottom: 0;
            font-size: 13.5px;
        }

        .tr-table-wrap thead {
            background: #0e3e66;
            color: #fff;
        }

        .tr-table-wrap thead th {
            padding: 10px 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            border: none;
        }

        .tr-table-wrap tbody td {
            padding: 9px 14px;
            vertical-align: middle;
            border-color: #E2E8F0;
        }

        .tr-table-wrap tbody tr.tr-row-current {
            background: #FFFBEB;
            font-weight: 800;
            border-left: 4px solid var(--accent-gold);
        }

        .tr-table-wrap tbody tr:hover:not(.tr-row-current) {
            background-color: #F8FAFC;
        }

        .count-span {
            font-variant-numeric: tabular-nums;
            font-weight: 700;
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
        <div class="container px-4">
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
            <h2 class="hero-title">HC Batch Wise Count</h2>
            <p class="hero-subtitle">
                Social Welfare & Bait-ul-Maal Department - Himmat Card Batch & Tranche Transaction Summaries
            </p>
        </div>
    </section>

    <!-- Main Container -->
    <main class="py-4 my-2 flex-grow-1">
        <div class="container px-4" style="max-width: 1140px;">

            <!-- Toolbar -->
            <div class="controls-toolbar">
                <div class="badge-interactive">
                    <i class="fas fa-mouse-pointer"></i>
                    <span>Live Batch Summary &bull; Click Any Stat to View Records</span>
                </div>
                <div>
                    <button type="button" class="btn-expand-all" id="btnToggleAll">
                        <i class="fas fa-chevron-down" id="toggleAllIcon"></i>
                        <span id="toggleAllText">Expand All Tranches</span>
                    </button>
                </div>
            </div>

            <!-- 4 BATCH CARDS -->
            @foreach($batches as $batchKey => $b)
                <div class="tr-card" id="{{ $b['id'] }}-card">
                    <!-- Head -->
                    <div class="tr-head">
                        {{ $b['title'] }}
                    </div>

                    <!-- Body -->
                    <div class="card-body">

                        <!-- CURRENT TRANCHE SUMMARY -->
                        <div class="row mb-3">
                            <div class="col-12 text-center">
                                <div class="tr-current-label">Currently Processing</div>
                                <div class="tr-current-number">{{ $b['current_tranche'] }}</div>
                            </div>
                        </div>

                        <!-- 4 Stat Boxes (Current Tranche) -->
                        <div class="row g-3">
                            <!-- Successful TopUP -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                                @if(!empty($b['current_stats']['urls']['topup']))
                                    <a href="{{ $b['current_stats']['urls']['topup'] }}" target="_blank" class="tr-stat-box tr-stat-clickable" title="Click to view Successful TopUP records">
                                        <span class="tr-stat-icon" style="background:#28a745;">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div class="flex-grow-1">
                                            <div class="tr-stat-label">Successful TopUP <i class="fas fa-external-link-alt ext-indicator"></i></div>
                                            <div class="tr-stat-value text-success">
                                                <span class="count-span">{{ number_format($b['current_stats']['topup']) }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#28a745;">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Successful TopUP</div>
                                            <div class="tr-stat-value">
                                                <span class="count-span">{{ number_format($b['current_stats']['topup']) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Debit -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                                @if(!empty($b['current_stats']['urls']['debit']))
                                    <a href="{{ $b['current_stats']['urls']['debit'] }}" target="_blank" class="tr-stat-box tr-stat-clickable" title="Click to view Debit records">
                                        <span class="tr-stat-icon" style="background:#fd7e14;">
                                            <i class="fas fa-arrow-up"></i>
                                        </span>
                                        <div class="flex-grow-1">
                                            <div class="tr-stat-label">Debit <i class="fas fa-external-link-alt ext-indicator"></i></div>
                                            <div class="tr-stat-value text-primary">
                                                <span class="count-span">{{ number_format($b['current_stats']['debit']) }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#fd7e14;">
                                            <i class="fas fa-arrow-up"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Debit</div>
                                            <div class="tr-stat-value">
                                                <span class="count-span">{{ number_format($b['current_stats']['debit']) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Rejected -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                                @if(!empty($b['current_stats']['urls']['rejected']))
                                    <a href="{{ $b['current_stats']['urls']['rejected'] }}" target="_blank" class="tr-stat-box tr-stat-clickable" title="Click to view Rejected records">
                                        <span class="tr-stat-icon" style="background:#dc3545;">
                                            <i class="fas fa-times-circle"></i>
                                        </span>
                                        <div class="flex-grow-1">
                                            <div class="tr-stat-label">Rejected (Need to Replace) <i class="fas fa-external-link-alt ext-indicator"></i></div>
                                            <div class="tr-stat-value text-danger">
                                                <span class="count-span">{{ number_format($b['current_stats']['rejected']) }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#dc3545;">
                                            <i class="fas fa-times-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                            <div class="tr-stat-value">
                                                <span class="count-span">{{ number_format($b['current_stats']['rejected']) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Pending in Reconcile -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                                @if(!empty($b['current_stats']['urls']['pending']))
                                    <a href="{{ $b['current_stats']['urls']['pending'] }}" target="_blank" class="tr-stat-box tr-stat-clickable" title="Click to view Pending in Reconcile records">
                                        <span class="tr-stat-icon" style="background:#ffc107;">
                                            <i class="fas fa-clock"></i>
                                        </span>
                                        <div class="flex-grow-1">
                                            <div class="tr-stat-label">Pending in Reconcile <i class="fas fa-external-link-alt ext-indicator"></i></div>
                                            <div class="tr-stat-value text-warning-dark">
                                                <span class="count-span">{{ number_format($b['current_stats']['pending']) }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#ffc107;">
                                            <i class="fas fa-clock"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Pending in Reconcile</div>
                                            <div class="tr-stat-value">
                                                <span class="count-span">{{ number_format($b['current_stats']['pending']) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- EXPAND TOGGLE -->
                        <div class="tr-expand-toggle" onclick="trToggle(this, '{{ $b['id'] }}-expand')">
                            <span>ALL Tranches</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>

                        <!-- EXPAND BODY / TABLE -->
                        <div class="tr-expand-body" id="{{ $b['id'] }}-expand">
                            <div class="tr-table-wrap table-responsive">
                                <table class="table table-sm table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tranche</th>
                                            <th>Successful TopUP</th>
                                            <th>Debit</th>
                                            <th>Rejected</th>
                                            <th>Pending</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($b['tranches'] as $tKey => $t)
                                            <tr class="{{ !empty($t['is_current']) ? 'tr-row-current' : '' }}">
                                                <td>
                                                    <strong>{{ $t['label'] }}{{ !empty($t['is_current']) ? ' (current)' : '' }}</strong>
                                                </td>
                                                <td>
                                                    @if(!empty($t['urls']['topup']))
                                                        <a href="{{ $t['urls']['topup'] }}" target="_blank" class="tr-table-link text-success" title="View TopUP records">
                                                            <span class="count-span">{{ number_format($t['topup']) }}</span>
                                                            <i class="fas fa-external-link-alt ext-indicator"></i>
                                                        </a>
                                                    @else
                                                        <span class="count-span text-muted">{{ number_format($t['topup']) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($t['urls']['debit']))
                                                        <a href="{{ $t['urls']['debit'] }}" target="_blank" class="tr-table-link text-primary" title="View Debit records">
                                                            <span class="count-span">{{ number_format($t['debit']) }}</span>
                                                            <i class="fas fa-external-link-alt ext-indicator"></i>
                                                        </a>
                                                    @else
                                                        <span class="count-span text-muted">{{ number_format($t['debit']) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($t['urls']['rejected']))
                                                        <a href="{{ $t['urls']['rejected'] }}" target="_blank" class="tr-table-link text-danger" title="View Rejected records">
                                                            <span class="count-span">{{ number_format($t['rejected']) }}</span>
                                                            <i class="fas fa-external-link-alt ext-indicator"></i>
                                                        </a>
                                                    @else
                                                        <span class="count-span text-muted">{{ number_format($t['rejected']) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($t['urls']['pending']))
                                                        <a href="{{ $t['urls']['pending'] }}" target="_blank" class="tr-table-link text-warning-dark" title="View Pending records">
                                                            <span class="count-span">{{ number_format($t['pending']) }}</span>
                                                            <i class="fas fa-external-link-alt ext-indicator"></i>
                                                        </a>
                                                    @else
                                                        <span class="count-span text-muted">{{ number_format($t['pending']) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach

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

    <script>
        function trToggle(el, bodyId) {
            el.classList.toggle('open');
            const body = document.getElementById(bodyId);
            if (body) {
                body.classList.toggle('open');
            }
        }

        // Global Expand / Collapse All
        document.getElementById('btnToggleAll').addEventListener('click', function () {
            const toggles = document.querySelectorAll('.tr-expand-toggle');
            const bodies = document.querySelectorAll('.tr-expand-body');
            const icon = document.getElementById('toggleAllIcon');
            const text = document.getElementById('toggleAllText');

            const isAnyClosed = Array.from(bodies).some(b => !b.classList.contains('open'));

            if (isAnyClosed) {
                toggles.forEach(t => t.classList.add('open'));
                bodies.forEach(b => b.classList.add('open'));
                text.textContent = 'Collapse All Tranches';
                icon.className = 'fas fa-chevron-up';
            } else {
                toggles.forEach(t => t.classList.remove('open'));
                bodies.forEach(b => b.classList.remove('open'));
                text.textContent = 'Expand All Tranches';
                icon.className = 'fas fa-chevron-down';
            }
        });
    </script>
</body>
</html>
