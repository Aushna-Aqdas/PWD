<x-app-layout>
    <x-slot name="header">
    </x-slot>

    @section('content')

    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Deputy Director Dashboard - MKB Cases</title>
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
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            <!-- Modern Header with Gradient - Compact Version -->
            <div class="dashboard-header">
                <div class="header-pattern"></div>
                <div class="container">
                    <div class="header-content">
                        <!-- Compact Main Title -->
                        <div class="title-wrapper">
                            <h1 class="header-title">Deputy Director Dashboard</h1>
                            <div class="title-subline">
                                <span class="subline-dot"></span>
                                <span class="subline-dot"></span>
                                <span class="subline-dot"></span>
                            </div>
                        </div>
                        
                        <!-- Compact APP Name with Icon -->
                        <div class="app-highlight">
                            <div class="app-icon-wrapper">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="app-text-content">
                                <span class="app-prefix">Cases from</span>
                                <h2 class="app-name">
                                    <span class="app-name-gradient">Maryam Ko Batayn</span>
                                    <span class="app-label">MKB APP</span>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="main-content">
                <div class="container-fluid px-4">

                    <!-- Enhanced Search Bar -->
                    <div class="search-section">
                        <div class="search-wrapper">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" id="dashboardSearch" class="search-input"
                                    placeholder="Search dashboard tiles (e.g., Verified, Vendor, Committee, Devices...)"
                                    aria-label="Search dashboard">
                                <div class="search-glow"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Applications Overview Section -->
                    <div class="section-wrapper">
                        <div class="section-header">
                            <div class="section-header-content">
                                <div class="section-icon-wrapper">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="section-text">
                                    <h2 class="section-title">Applications Overview</h2>
                                    <p class="section-description">Manage and track all application processes</p>
                                </div>
                            </div>
                            <div class="section-line"></div>
                        </div>

                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                            <div class="col">
                                <div class="modern-card card-gradient-blue">
                                    <div class="card-shine"></div>
                                    <div class="card-pattern"></div>
                                    <div class="card-content">
                                        <div class="card-icon-wrapper">
                                            <div class="icon-circle">
                                                <i class="fas fa-user-check"></i>
                                            </div>
                                        </div>
                                        <h3 class="card-title">MKB Applications</h3>
                                        <p class="card-description">Assign MKB applications to SWD Officers</p>
                                        <a href="{{ route('mkb.viewUsers') }}" class="card-btn">
                                            <span>View Applications</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="modern-card card-gradient-green">
                                    <div class="card-shine"></div>
                                    <div class="card-pattern"></div>
                                    <div class="card-content">
                                        <div class="card-icon-wrapper">
                                            <div class="icon-circle">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        </div>
                                        <h3 class="card-title">Verified by AD</h3>
                                        <p class="card-description">Applications verified by AD</p>
                                        <a href="{{ route('mkb.verified.cases') }}" class="card-btn" target="_blank">
                                            <span>View Details</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Modern Footer -->
            <div class="dashboard-footer">
                <div class="footer-wave"></div>
                <div class="container">
                    <div class="footer-content">
                        <div class="footer-logo-item">
                            <div class="logo-container">
                                <img src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" class="footer-logo" />
                            </div>
                        </div>
                        <div class="footer-info">
                            <p class="footer-main-text">A Project of Government of Punjab</p>
                            <p class="footer-sub-text">Social Welfare Department</p>
                        </div>
                        <div class="footer-logo-item">
                            <div class="logo-container">
                                <img src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" class="footer-logo" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Functionality Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                    const searchInput = document.getElementById('dashboardSearch');
                    const cards = document.querySelectorAll('.modern-card');
                    const sections = document.querySelectorAll('.section-wrapper');

                    searchInput.addEventListener('input', function () {
                        const query = this.value.trim().toLowerCase();

                        let anyVisible = false;

                        cards.forEach(card => {
                            const title = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
                            const description = card.querySelector('.card-description')?.textContent.toLowerCase() || '';

                            const col = card.closest('.col');

                            if (title.includes(query) || description.includes(query)) {
                                col.style.display = '';
                                anyVisible = true;
                            } else {
                                col.style.display = 'none';
                            }
                        });

                        sections.forEach(section => {
                            const sectionWrapper = section.closest('.section-wrapper');
                            const row = sectionWrapper.querySelector('.row');
                            if (row && row.querySelectorAll('.col:not([style*="display: none"])').length > 0) {
                                sectionWrapper.style.display = '';
                            } else {
                                sectionWrapper.style.display = 'none';
                            }
                        });
                    });
                });
        </script>
    </body>

    <style>
        :root {
            --primary-color: #0E3E65;
            --primary-light: #1a5490;
            --primary-dark: #0a2d4a;
            --secondary-color: #4A90E2;
            --success-color: #10b981;
            --background-light: #f8fafc;
            --background-white: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-light: #94a3b8;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 20px 50px rgba(0, 0, 0, 0.15);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--background-light);
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .dashboard-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Modern Header Design - COMPACT VERSION */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 50%, var(--secondary-color) 100%);
            padding: 40px 0 60px; /* Reduced padding */
            position: relative;
            overflow: hidden;
        }

        .header-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.1) 100%);
            opacity: 0.6;
        }

        .header-content {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: fadeInDown 0.8s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Compact Title Wrapper */
        .title-wrapper {
            margin-bottom: 20px; /* Reduced margin */
        }

        .header-title {
            color: #ffffff;
            font-size: 2.5rem; /* Reduced from 3.5rem */
            font-weight: 800;
            margin: 0 0 6px 0; /* Reduced margin */
            letter-spacing: -0.8px; /* Reduced letter spacing */
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.25); /* Reduced shadow */
            background: linear-gradient(to right, #ffffff 0%, #e6f7ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
        }

        .title-subline {
            display: flex;
            justify-content: center;
            gap: 8px; /* Reduced gap */
            margin-top: 8px; /* Reduced margin */
        }

        .subline-dot {
            width: 5px; /* Slightly smaller */
            height: 5px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            animation: bounce 2s infinite ease-in-out;
        }

        .subline-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .subline-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
                opacity: 0.6;
            }
            50% {
                transform: translateY(-3px); /* Reduced bounce */
                opacity: 1;
            }
        }

        /* Compact APP Highlight Section */
        .app-highlight {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px; /* Reduced gap */
            margin: 20px auto; /* Reduced margin */
            padding: 16px 28px; /* Reduced padding */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px); /* Reduced blur */
            border-radius: var(--radius-lg); /* Slightly smaller radius */
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.15); /* Reduced shadow */
            position: relative;
            overflow: hidden;
            max-width: 500px; /* Reduced max width */
            animation: slideInUp 0.6s ease-out 0.2s both;
        }

        .app-highlight::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.1) 0%, 
                rgba(255, 255, 255, 0.05) 50%, 
                transparent 100%);
            z-index: 1;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .app-icon-wrapper {
            width: 56px; /* Reduced size */
            height: 56px;
            background: linear-gradient(135deg, #4A90E2, #357ABD);
            border-radius: var(--radius-md); /* Smaller radius */
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            box-shadow: 0 6px 18px rgba(74, 144, 226, 0.3); /* Reduced shadow */
            animation: pulse-glow 3s infinite;
        }

        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 6px 18px rgba(74, 144, 226, 0.3);
            }
            50% {
                box-shadow: 0 6px 24px rgba(74, 144, 226, 0.5);
            }
        }

        .app-icon-wrapper i {
            color: #ffffff;
            font-size: 24px; /* Reduced icon size */
        }

        .app-text-content {
            position: relative;
            z-index: 2;
            text-align: left;
        }

        .app-prefix {
            display: block;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.85rem; /* Smaller font */
            font-weight: 500;
            letter-spacing: 0.8px; /* Reduced spacing */
            text-transform: uppercase;
            margin-bottom: 2px; /* Reduced margin */
        }

        .app-name {
            display: flex;
            align-items: baseline;
            gap: 8px; /* Reduced gap */
            margin: 0;
        }

        .app-name-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #a6d8ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.75rem; /* Reduced from 2.5rem */
            font-weight: 700; /* Reduced weight */
            letter-spacing: -0.3px; /* Reduced spacing */
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.15); /* Reduced shadow */
            line-height: 1.5;
        }

        .app-label {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 0.9rem; /* Reduced font */
            font-weight: 600; /* Reduced weight */
            padding: 3px 12px; /* Reduced padding */
            border-radius: var(--radius-sm); /* Smaller radius */
            border: 1px solid rgba(255, 255, 255, 0.3);
            letter-spacing: 1.5px; /* Reduced spacing */
            text-transform: uppercase;
        }

        /* Main Content - Adjusted for compact header */
        .main-content {
            flex: 1;
            padding: 0 0 60px 0; /* Reduced padding */
            margin-top: -30px; /* Reduced negative margin */
            position: relative;
            z-index: 3;
        }

        /* Enhanced Search Section */
        .search-section {
            margin-bottom: 40px; /* Reduced margin */
        }

        .search-wrapper {
            max-width: 700px;
            margin: 0 auto;
        }

        .search-box {
            position: relative;
            background: var(--background-white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
        }

        .search-box:hover {
            box-shadow: var(--shadow-xl);
        }

        .search-box:focus-within {
            box-shadow: 0 15px 40px rgba(14, 62, 101, 0.12); /* Reduced shadow */
        }

        .search-box:focus-within .search-glow {
            opacity: 1;
        }

        .search-glow {
            position: absolute;
            inset: -2px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: var(--radius-xl);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s ease;
        }

        .search-icon {
            position: absolute;
            left: 24px; /* Reduced padding */
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 1.1rem; /* Slightly smaller */
            z-index: 2;
        }

        .search-input {
            width: 100%;
            padding: 18px 24px 18px 60px; /* Reduced padding */
            border: 2px solid transparent;
            border-radius: var(--radius-xl);
            font-size: 0.95rem; /* Slightly smaller */
            background: transparent;
            transition: all 0.3s ease;
            font-weight: 500;
            color: var(--text-primary);
        }

        .search-input::placeholder {
            color: var(--text-light);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        /* Section Styling */
        .section-wrapper {
            margin-bottom: 60px; /* Reduced margin */
        }

        .section-header {
            margin-bottom: 30px; /* Reduced margin */
        }

        .section-header-content {
            display: flex;
            align-items: center;
            gap: 16px; /* Reduced gap */
            margin-bottom: 12px; /* Reduced margin */
        }

        .section-icon-wrapper {
            width: 48px; /* Reduced size */
            height: 48px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(14, 62, 101, 0.2); /* Reduced shadow */
        }

        .section-icon-wrapper i {
            color: #ffffff;
            font-size: 20px; /* Reduced icon */
        }

        .section-text h2 {
            margin: 0;
        }

        .section-title {
            color: var(--text-primary);
            font-size: 1.75rem; /* Reduced from 2rem */
            font-weight: 700;
            letter-spacing: -0.4px; /* Reduced spacing */
            margin: 0;
        }

        .section-description {
            color: var(--text-secondary);
            font-size: 0.95rem; /* Slightly smaller */
            margin: 4px 0 0 0;
            font-weight: 500;
        }

        .section-line {
            height: 2px; /* Thinner line */
            background: linear-gradient(90deg, var(--primary-color) 0%, transparent 100%);
            border-radius: 1px;
        }

        /* Modern Card Design */
        .modern-card {
            background: var(--background-white);
            border-radius: var(--radius-xl);
            padding: 28px; /* Reduced padding */
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid var(--border-color);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .modern-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px; /* Thinner top border */
            background: linear-gradient(90deg, var(--card-gradient-1), var(--card-gradient-2));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modern-card:hover {
            transform: translateY(-8px); /* Reduced hover lift */
            box-shadow: var(--shadow-lg); /* Reduced shadow */
            border-color: transparent;
        }

        .modern-card:hover::before {
            opacity: 1;
        }

        .card-shine {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
            opacity: 0;
        }

        .modern-card:hover .card-shine {
            opacity: 1;
            left: 100%;
        }

        .card-pattern {
            position: absolute;
            top: 0;
            right: 0;
            width: 120px; /* Reduced size */
            height: 120px;
            background: radial-gradient(circle, var(--card-gradient-1) 0%, transparent 70%);
            opacity: 0.05;
            pointer-events: none;
        }

        .card-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-icon-wrapper {
            margin-bottom: 20px; /* Reduced margin */
        }

        .icon-circle {
            width: 56px; /* Reduced size */
            height: 56px;
            background: linear-gradient(135deg, var(--card-gradient-1), var(--card-gradient-2));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12); /* Reduced shadow */
        }

        .icon-circle i {
            color: #ffffff;
            font-size: 24px; /* Reduced icon */
        }

        .card-title {
            color: var(--text-primary);
            font-size: 1.35rem; /* Reduced from 1.5rem */
            font-weight: 700;
            margin: 0 0 10px 0; /* Reduced margin */
            letter-spacing: -0.2px; /* Reduced spacing */
        }

        .card-description {
            color: var(--text-secondary);
            font-size: 0.95rem; /* Slightly smaller */
            line-height: 1.5; /* Reduced line height */
            margin-bottom: auto;
            padding-bottom: 20px; /* Reduced padding */
        }

        .card-btn {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px; /* Reduced gap */
            background: linear-gradient(135deg, var(--card-gradient-1), var(--card-gradient-2));
            color: #ffffff;
            padding: 14px 20px; /* Reduced padding */
            border-radius: var(--radius-md);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem; /* Slightly smaller */
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12); /* Reduced shadow */
            margin-top: auto;
        }

        .card-btn:hover {
            transform: translateX(3px); /* Reduced hover movement */
            color: #ffffff;
            text-decoration: none;
            box-shadow: 0 5px 16px rgba(0, 0, 0, 0.15); /* Reduced shadow */
        }

        .card-btn i {
            transition: transform 0.3s ease;
        }

        .card-btn:hover i {
            transform: translateX(3px); /* Reduced movement */
        }

        /* Card Color Variants */
        .card-gradient-blue {
            --card-gradient-1: #4A90E2;
            --card-gradient-2: #357ABD;
        }

        .card-gradient-green {
            --card-gradient-1: #10b981;
            --card-gradient-2: #059669;
        }

        /* Grid Spacing */
        .row.g-4 {
            --bs-gutter-x: 1.5rem; /* Reduced gutter */
            --bs-gutter-y: 1.5rem;
        }

        /* Modern Footer */
        .dashboard-footer {
            background: var(--background-white);
            padding: 40px 0; /* Reduced padding */
            border-top: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .footer-wave {
            position: absolute;
            top: -40px; /* Reduced wave */
            left: 0;
            width: 100%;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            clip-path: ellipse(100% 100% at 50% 100%);
            opacity: 0.05;
        }

        .footer-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px; /* Reduced gap */
            position: relative;
            z-index: 2;
        }

        .logo-container {
            background: var(--background-light);
            padding: 12px; /* Reduced padding */
            border-radius: var(--radius-sm); /* Smaller radius */
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .logo-container:hover {
            transform: translateY(-3px); /* Reduced hover */
            box-shadow: var(--shadow-md);
        }

        .footer-logo {
            width: 50px; /* Reduced size */
            height: auto;
            display: block;
        }

        .footer-info {
            text-align: center;
        }

        .footer-main-text {
            color: var(--text-primary);
            font-size: 1rem; /* Reduced font */
            font-weight: 700;
            margin: 0 0 4px 0; /* Reduced margin */
        }

        .footer-sub-text {
            color: var(--text-secondary);
            font-size: 0.9rem; /* Reduced font */
            margin: 0;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .dashboard-header {
                padding: 35px 0 50px;
            }

            .header-title {
                font-size: 2rem;
            }
            
            .app-name-gradient {
                font-size: 1.5rem;
            }
            
            .app-label {
                font-size: 0.85rem;
                padding: 2px 10px;
            }
            
            .app-highlight {
                padding: 14px 24px;
                gap: 14px;
            }
            
            .app-icon-wrapper {
                width: 50px;
                height: 50px;
            }
            
            .app-icon-wrapper i {
                font-size: 22px;
            }
            
            .section-title {
                font-size: 1.5rem;
            }

            .row.g-4 {
                --bs-gutter-x: 1.25rem;
                --bs-gutter-y: 1.25rem;
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                padding: 30px 0 45px;
            }

            .header-title {
                font-size: 1.75rem;
            }

            .app-highlight {
                flex-direction: column;
                text-align: center;
                gap: 12px;
                padding: 18px;
                margin: 18px auto;
                max-width: 90%;
            }
            
            .app-text-content {
                text-align: center;
            }
            
            .app-name {
                justify-content: center;
            }
            
            .app-name-gradient {
                font-size: 1.4rem;
            }
            
            .app-label {
                font-size: 0.8rem;
                padding: 2px 8px;
            }
            
            .app-prefix {
                font-size: 0.8rem;
            }

            .main-content {
                padding: 0 0 50px 0;
                margin-top: -25px;
            }

            .search-wrapper {
                padding: 0 16px;
            }

            .search-input {
                padding: 16px 20px 16px 50px;
            }

            .search-icon {
                left: 20px;
                font-size: 1rem;
            }

            .section-header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .section-icon-wrapper {
                width: 44px;
                height: 44px;
            }

            .section-icon-wrapper i {
                font-size: 18px;
            }

            .section-title {
                font-size: 1.35rem;
            }

            .section-description {
                font-size: 0.9rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 25px;
            }

            .modern-card {
                padding: 24px;
            }

            .container-fluid {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        @media (max-width: 576px) {
            .dashboard-header {
                padding: 25px 0 40px;
            }

            .header-title {
                font-size: 1.5rem;
            }

            .title-subline {
                gap: 6px;
            }

            .subline-dot {
                width: 4px;
                height: 4px;
            }
            
            .app-name-gradient {
                font-size: 1.25rem;
            }
            
            .app-highlight {
                padding: 16px;
                margin: 16px auto;
            }
            
            .app-icon-wrapper {
                width: 44px;
                height: 44px;
            }
            
            .app-icon-wrapper i {
                font-size: 20px;
            }

            .search-input {
                padding: 14px 18px 14px 46px;
                font-size: 0.9rem;
            }

            .search-icon {
                left: 18px;
                font-size: 0.95rem;
            }

            .section-icon-wrapper {
                width: 40px;
                height: 40px;
            }

            .section-icon-wrapper i {
                font-size: 16px;
            }

            .section-title {
                font-size: 1.2rem;
            }

            .section-description {
                font-size: 0.85rem;
            }

            .icon-circle {
                width: 48px;
                height: 48px;
            }

            .icon-circle i {
                font-size: 20px;
            }

            .card-title {
                font-size: 1.2rem;
            }

            .card-description {
                font-size: 0.9rem;
            }

            .card-btn {
                padding: 12px 16px;
                font-size: 0.9rem;
            }

            .footer-logo {
                width: 40px;
            }

            .footer-main-text {
                font-size: 0.9rem;
            }

            .footer-sub-text {
                font-size: 0.8rem;
            }

            .footer-content {
                gap: 20px;
            }
        }
    </style>
    @endsection
</x-app-layout>