<x-app-layout>
    <x-slot name="header">
    </x-slot>

    @section('content')

    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Deputy Director Dashboard</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
            integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
            crossorigin="anonymous" />
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
            integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
            integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
        </script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
            integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
        </script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
            integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
            crossorigin="anonymous" />
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
                function gtag() {
                    dataLayer.push(arguments);
                }
                gtag('js', new Date());
                gtag('config', 'G-MEJMNHHFKH');
        </script>
    </head>

    <body>
        <div class="dashboard-wrapper">
            <!-- Header Section -->
            <div class="dashboard-header">
                <div class="container">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <div class="header-text">
                            <h1>Deputy Director Dashboard</h1>
                            <p>Centralized Management & Oversight Portal</p>
                        </div>
                        @php
                            $ddType = isset($type) ? $type : request('type', 'general');
                            $isMkb = $ddType === 'mkb';
                        @endphp
                        <div class="case-switch ml-3">
                            <a href="{{ route('wheelchairdashboard', ['type' => 'general']) }}"
                                class="case-switch-btn {{ !$isMkb ? 'active-general' : '' }}">
                                <i class="fas fa-layer-group mr-1"></i> General Cases
                            </a>
                            <a href="{{ route('wheelchairdashboard', ['type' => 'mkb']) }}"
                                class="case-switch-btn {{ $isMkb ? 'active-mkb' : '' }}">
                                <i class="fas fa-wheelchair mr-1"></i> MKB Cases
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="container">

                    <!-- Search Bar -->
                    <div class="search-bar-wrapper mb-5">
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>
                            <input type="text" id="dashboardSearch" class="form-control border-left-0"
                                placeholder="Search dashboard tiles (e.g., Verified, Vendor, Committee, Devices...)"
                                aria-label="Search dashboard">
                        </div>
                    </div>

                    <!-- Applications Overview Section -->
                    <div class="section-header">
                        <!-- Heading changes based on which button is selected -->
                        <h2><i class="fas fa-file-alt mr-2"></i>{{ $isMkb ? 'MKB Application Overview' : 'Applications Overview' }}</h2>
                        <div class="section-line"></div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-blue">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Total Applications</h3>
                                    <p>Assign applications to AD</p>
                                    <a href="{{ route('viewUsers', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>View Details</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-cyan">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-tasks"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Assigned Applications</h3>
                                    <p>View all assigned applications</p>
                                    <a href="{{ route('assigned.applicants', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>View Details</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-green">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Verified by AD</h3>
                                    <p>Applications verified by AD</p>
                                    <a href="{{ route('verified_User', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>View Details</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Committees Section -->
                    <div class="section-header mt-5">
                        <h2><i class="fas fa-users-cog mr-2"></i>Committee Dashboards</h2>
                        <div class="section-line"></div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-yellow">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Need Assessment Committee</h3>
                                    <p>NAC Dashboard</p>
                                    <a href="{{ route('nac_dashboard', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>Open Dashboard</span>
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-red">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-search-plus"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Scrutiny Committee</h3>
                                    <p>SC Dashboard</p>
                                    <a href="{{ route('scrtyDashboard', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>Open Dashboard</span>
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-purple">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-hand-holding-heart"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>DWRU</h3>
                                    <p>District Welfare & Rehabilitation Unit</p>
                                    <a href="{{ route('dwruDashboard', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>Open Dashboard</span>
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Case Management Section -->
                    <div class="section-header mt-5">
                        <h2><i class="fas fa-briefcase mr-2"></i>Case Management</h2>
                        <div class="section-line"></div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-indigo">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                    <span class="badge-count">{{ $shortlistedReceivedCount }}</span>
                                </div>
                                <div class="card-content">
                                    <h3>Short-Listed Applicants</h3>
                                    <p>Received: {{ $shortlistedReceivedCount }} cases</p>
                                    <a href="{{ route('forwarded_cases', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>View Cases</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-orange">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-store"></i>
                                    </div>
                                    <span class="badge-count">{{ $vendorReceivedCount }}</span>
                                </div>
                                <div class="card-content">
                                    <h3>Vendor Cases for prosthetics</h3>
                                    <p>Received: {{ $vendorReceivedCount }} cases</p>
                                    <a href="{{ route('vendor_cases', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>View Cases</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-teal">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-user-edit"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Update Details</h3>
                                    <p>Modify applicant information</p>
                                    <a href="{{ route('uptDetails', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>Update Now</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-emerald">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-check-double"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>DD-Verified Cases</h3>
                                    <p>View approved and rejected cases</p>
                                    <div class="dropdown">
                                        <button class="card-btn dropdown-toggle" type="button" id="verifiedDropdown"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span>View Options</span>
                                            <i class="fas fa-chevron-down ml-2"></i>
                                        </button>
                                        <div class="dropdown-menu modern-dropdown" aria-labelledby="verifiedDropdown">
                                            <a class="dropdown-item" href="{{ route('dd_approved', ['type' => $ddType]) }}" target="_blank">
                                                <i class="fas fa-check-circle text-success mr-2"></i>DD Approved
                                            </a>
                                            <a class="dropdown-item" href="{{ route('dd_rejected', ['type' => $ddType]) }}" target="_blank">
                                                <i class="fas fa-times-circle text-danger mr-2"></i>DD Rejected
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="dashboard-card card-pink">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Devices Handovered</h3>
                                    <p>View device handover details</p>
                                    <a href="{{ route('device_handover', ['type' => $ddType]) }}" class="card-btn" target="_blank">
                                        <span>View Cases</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="dashboard-footer">
                <div class="container">
                    <div class="footer-content">
                        <div class="footer-logo-section">
                            <img src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo"
                                class="footer-logo" />
                        </div>
                        <div class="footer-text">
                            <p><strong>A Project of Government of Punjab</strong></p>
                            <p class="footer-subtitle">Social Welfare Department</p>
                        </div>
                        <div class="footer-logo-section">
                            <img src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" class="footer-logo" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Functionality Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('dashboardSearch');
                const cards = document.querySelectorAll('.dashboard-card');
                const sections = document.querySelectorAll('.section-header');

                searchInput.addEventListener('input', function () {
                    const query = this.value.trim().toLowerCase();

                    cards.forEach(card => {
                        const title = card.querySelector('.card-content h3')?.textContent.toLowerCase() || '';
                        const description = card.querySelector('.card-content p')?.textContent.toLowerCase() || '';

                        const col = card.closest('.col-lg-4, .col-md-6');

                        if (title.includes(query) || description.includes(query)) {
                            col.style.display = '';
                        } else {
                            col.style.display = 'none';
                        }
                    });

                    sections.forEach(section => {
                        const row = section.nextElementSibling;
                        if (row && row.querySelectorAll('.col-lg-4:not([style*="display: none"]), .col-md-6:not([style*="display: none"])').length > 0) {
                            section.style.display = '';
                        } else {
                            section.style.display = 'none';
                        }
                    });
                });

                // Add click effect for buttons
                const allButtons = document.querySelectorAll('.card-btn, .case-switch-btn');
                allButtons.forEach(button => {
                    button.addEventListener('click', function(e) {
                        if (this.classList.contains('dropdown-toggle')) return;
                        this.style.transform = 'scale(0.97)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 150);
                    });
                });
            });
        </script>
    </body>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }

        .dashboard-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
        .dashboard-header {
            background: linear-gradient(135deg, #0E3E65 0%, #1a5490 100%);
            padding: 40px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.03)"/></svg>');
            opacity: 0.5;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            position: relative;
            z-index: 1;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            flex-shrink: 0;
        }

        .header-icon i {
            font-size: 40px;
            color: #fff;
        }

        .header-text {
            flex-grow: 1;
        }

        .header-text h1 {
            color: #fff;
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .header-text p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            margin: 5px 0 0 0;
            font-weight: 300;
        }

        .case-switch {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            flex-shrink: 0;
        }

        .case-switch-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            color: #fff !important;
            font-weight: 600;
            font-size: 0.92rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.45);
            white-space: nowrap;
            background: transparent;
            cursor: pointer;
        }

        .case-switch-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
            text-decoration: none;
        }

        /* Color for General Cases button when selected */
        .case-switch-btn.active-general {
            background: linear-gradient(135deg, #2b7fff 0%, #1f4fbf 100%);
            border-color: #1f4fbf;
            color: #fff !important;
            box-shadow: 0 8px 18px rgba(43, 127, 255, 0.35);
        }

        /* Color for MKB Cases button when selected */
        .case-switch-btn.active-mkb {
            background: linear-gradient(135deg, #ffb02e 0%, #ff8a00 100%);
            border-color: #ff8a00;
            color: #1f1f1f !important;
            box-shadow: 0 8px 18px rgba(255, 138, 0, 0.35);
        }

        .case-switch-btn i {
            font-size: 0.9rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 50px 0;
        }

        /* Search Bar Styles */
        .search-bar-wrapper {
            max-width: 700px;
            margin: 0 auto;
        }

        .search-bar-wrapper .input-group-text {
            background: transparent;
            border-color: #dee2e6;
        }

        .search-bar-wrapper .form-control {
            border-color: #dee2e6;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            font-size: 1.1rem;
            padding: 0.75rem 1rem;
        }

        .search-bar-wrapper .form-control:focus {
            border-color: #0E3E65;
            box-shadow: 0 0 0 0.2rem rgba(14, 62, 101, 0.25);
        }

        .search-bar-wrapper .input-group-text i {
            font-size: 1.2rem;
        }

        /* Section Headers */
        .section-header {
            margin-bottom: 35px;
        }

        .section-header h2 {
            color: #2c3e50;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .section-line {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #0E3E65, #1a5490);
            border-radius: 2px;
        }

        /* Dashboard Cards */
        .dashboard-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            height: 100%;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--card-color-1), var(--card-color-2));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }

        .dashboard-card:hover::before {
            transform: scaleX(1);
        }

        .card-icon-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .card-icon {
            width: 70px;
            height: 70px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--card-color-1), var(--card-color-2));
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .card-icon i {
            font-size: 32px;
            color: #fff;
        }

        .badge-count {
            background: #ff4757;
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(255, 71, 87, 0.3);
        }

        .card-content h3 {
            color: #2c3e50;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .card-content p {
            color: #7f8c8d;
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .card-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--card-color-1), var(--card-color-2));
            color: #fff;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .card-btn:hover {
            transform: translateX(5px);
            color: #fff;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .card-btn i {
            transition: transform 0.3s ease;
        }

        .card-btn:hover i {
            transform: translateX(3px);
        }

        /* Card Color Schemes */
        .card-blue {
            --card-color-1: #4A90E2;
            --card-color-2: #357ABD;
        }

        .card-cyan {
            --card-color-1: #17a2b8;
            --card-color-2: #138496;
        }

        .card-green {
            --card-color-1: #28a745;
            --card-color-2: #218838;
        }

        .card-yellow {
            --card-color-1: #ffc107;
            --card-color-2: #e0a800;
        }

        .card-red {
            --card-color-1: #dc3545;
            --card-color-2: #bd2130;
        }

        .card-purple {
            --card-color-1: #6f42c1;
            --card-color-2: #5a32a3;
        }

        .card-indigo {
            --card-color-1: #6610f2;
            --card-color-2: #560bd0;
        }

        .card-orange {
            --card-color-1: #fd7e14;
            --card-color-2: #e8590c;
        }

        .card-teal {
            --card-color-1: #20c997;
            --card-color-2: #1aa179;
        }

        .card-emerald {
            --card-color-1: #10b981;
            --card-color-2: #059669;
        }

        .card-pink {
            --card-color-1: #EC4899;
            --card-color-2: #DB2777;
        }

        /* Dropdown Styles */
        .modern-dropdown {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            padding: 8px;
            margin-top: 8px;
        }

        .modern-dropdown .dropdown-item {
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-weight: 500;
            cursor: pointer;
        }

        .modern-dropdown .dropdown-item:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }

        /* Footer Styles */
        .dashboard-footer {
            background: #fff;
            padding: 30px 0;
            border-top: 1px solid #e9ecef;
            margin-top: 50px;
        }

        .footer-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
        }

        .footer-logo {
            width: 60px;
            height: auto;
            transition: transform 0.3s ease;
        }

        .footer-logo:hover {
            transform: scale(1.1);
        }

        .footer-text {
            text-align: center;
        }

        .footer-text p {
            margin: 0;
            color: #2c3e50;
            font-size: 1rem;
        }

        .footer-subtitle {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-top: 5px !important;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .header-content {
                flex-wrap: wrap;
            }

            .header-text h1 {
                font-size: 2rem;
            }

            .case-switch {
                margin-top: 15px;
                order: 3;
                width: 100%;
                justify-content: stretch;
            }

            .case-switch-btn {
                flex: 1;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .header-text h1 {
                font-size: 1.8rem;
            }

            .search-bar-wrapper {
                padding: 0 15px;
            }

            .section-header h2 {
                font-size: 1.5rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 20px;
            }

            .main-content {
                padding: 30px 0;
            }

            .header-icon {
                width: 70px;
                height: 70px;
            }

            .header-icon i {
                font-size: 35px;
            }

            .case-switch-btn {
                padding: 10px 20px;
                font-size: 0.95rem;
            }
        }

        @media (max-width: 576px) {
            .header-icon {
                width: 60px;
                height: 60px;
            }

            .header-icon i {
                font-size: 30px;
            }

            .card-icon {
                width: 60px;
                height: 60px;
            }

            .card-icon i {
                font-size: 28px;
            }

            .case-switch-btn {
                padding: 8px 16px;
                font-size: 0.9rem;
            }

            .header-text h1 {
                font-size: 1.6rem;
            }

            .header-text p {
                font-size: 1rem;
            }
        }
    </style>
    @endsection
</x-app-layout>