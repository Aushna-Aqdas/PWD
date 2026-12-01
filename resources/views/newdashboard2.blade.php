<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-TL3BWGF');
    </script>
    <!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SW&BM </title>
    <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #0e3e65;
            --secondary-blue: #6286c2;
            --accent-gold: #F6A901;
            --light-bg: #f8f9fa;
            --card-shadow: 0 10px 30px rgba(14, 62, 101, 0.1);
            --hover-shadow: 0 15px 40px rgba(14, 62, 101, 0.15);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--secondary-blue);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Modern Navbar Styling */
        .modern-navbar {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #1a508b 100%);
            padding: 0.8rem 0;
            box-shadow: 0 4px 20px rgba(14, 62, 101, 0.2);
            position: relative;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 0 15px;
        }

        .header-text {
            color: white;
            font-size: 1.6rem;
            font-weight: 600;
            text-align: center;
            margin: 0;
            flex-grow: 1;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        .dastak-logo {
            height: 45px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        /* Auth Links Styling */
        .auth-links {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .auth-link {
            color: white;
            text-decoration: none;
            padding: 6px 15px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
        }

        .auth-link:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.3);
            text-decoration: none;
        }

        .auth-link i {
            font-size: 0.9rem;
        }

        .login-link {
            background: rgba(255, 255, 255, 0.15);
        }

        .register-link {
            background: rgba(246, 169, 1, 0.2);
            border-color: rgba(246, 169, 1, 0.3);
        }

        .register-link:hover {
            background: rgba(246, 169, 1, 0.3);
            border-color: rgba(246, 169, 1, 0.4);
        }

        .logout-button .btn {
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-weight: 500;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .logout-button .btn:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        /* Hero Banner */
        .hero-banner {
            background: url('images/okk.jpg');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-gold), #ffc107);
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Modern Service Cards */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            box-shadow: var(--card-shadow);
            border: none;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--secondary-blue), var(--primary-blue));
            border-radius: 15px 15px 0 0;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--hover-shadow);
        }

        .service-card:hover .service-icon-wrapper {
            transform: scale(1.1) rotate(5deg);
            background: linear-gradient(135deg, var(--secondary-blue), var(--primary-blue));
        }

        .service-icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(14, 62, 101, 0.2);
        }

        .service-icon {
            font-size: 34px;
            color: white;
        }

        .service-title {
            color: var(--primary-blue);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        /* Modern Modal Redesign */
        .modern-modal .modal-dialog {
            margin: 0;
            max-width: 400px;
            height: 100vh;
        }

        .modern-modal .modal-content {
            height: 100%;
            border-radius: 1;
            border: none;
            box-shadow: 5px 0 30px rgba(0, 0, 0, 0.15);
        }

        .modern-modal .modal-header {
            background: linear-gradient(to right, var(--accent-gold), #ffc107);
            border: none;
            padding: 20px 25px;
        }

        .modern-modal .modal-title {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 1.3rem;
        }

        .modern-modal .close {
            color: var(--primary-blue);
            opacity: 0.8;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .modern-modal .close:hover {
            opacity: 1;
            transform: rotate(90deg);
        }

        .modern-modal .modal-body {
            padding: 0;
            overflow-y: auto;
        }

        .modal-list-group {
            display: flex;
            flex-direction: column;
            gap: 1px;
            background: #f8f9fa;
        }

        .modal-list-item {
            background: white;
            border: none;
            padding: 18px 25px;
            color: var(--primary-blue);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-list-item:hover {
            background: linear-gradient(to right, rgba(14, 62, 101, 0.05), rgba(14, 62, 101, 0.02));
            color: var(--primary-blue);
            border-left-color: var(--accent-gold);
            padding-left: 30px;
        }

        .modal-list-item i {
            width: 24px;
            color: var(--secondary-blue);
            font-size: 1.1rem;
        }

        /* Footer */
        .modern-footer {
            background: white;
            padding: 10px 0 0px;
            margin-top: 60px;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--accent-gold);
        }

        .footer-logos {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 20px;
        }

        .footer-logo {
            height: 50px;
            transition: transform 0.3s ease;
        }

        .footer-logo:hover {
            transform: translateY(-3px);
        }

        .footer-text {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
        }

        .footer-links {
            text-align: center;
            border-top: 1px solid #eee;
        }

        .footer-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 6px;
        }

        .footer-link:hover {
            color: var(--accent-gold);
            background: rgba(14, 62, 101, 0.05);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .header-text {
                font-size: 1.4rem;
            }

            .services-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .header-text {
                order: 1;
                font-size: 1.3rem;
            }

            .auth-links {
                order: 2;
                justify-content: center;
                width: 100%;
            }

            .dastak-logo {
                order: 3;
                height: 35px;
            }

            .logout-button {
                order: 4;
                width: 100%;
                text-align: center;
            }

            .hero-banner {
                height: 250px;
            }

            .service-card {
                padding: 15px 20px;
            }
        }

        @media (max-width: 576px) {
            .services-grid {
                grid-template-columns: 1fr;
            }

            .hero-banner {
                height: 200px;
            }

            .auth-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .auth-link {
                font-size: 0.9rem;
                padding: 5px 12px;
            }
        }
    </style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TL3BWGF" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Modern Navbar -->
    <nav class="modern-navbar">
        <div class="container">
            <div class="header-content">
                @if (Route::has('login'))
                    @auth
                        @if (auth()->user()->hasrole('DD') || auth()->user()->hasrole('divisionaldirector'))
                            <form method="POST" action="{{ route('logout') }}" class="w-100">
                                @csrf
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="auth-links">
                                        <span style="color: white; font-weight: 500; padding: 6px 15px; background: rgba(255, 255, 255, 0.1); border-radius: 6px;">
                                            <i class="fas fa-user-circle me-2"></i>{{ auth()->user()->name }}
                                        </span>
                                    </div>
                                    <span class="header-text">Social Welfare & Bait-ul-Maal (SW&BM) Dashboard</span>
                                    <div class="logout-button">
                                        <a href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            <button class="btn btn-secondary">
                                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        @else
                            <div class="auth-links">
                                <span style="color: white; font-weight: 500; padding: 6px 15px; background: rgba(255, 255, 255, 0.1); border-radius: 6px;">
                                    <i class="fas fa-user-circle me-2"></i>{{ auth()->user()->name }}
                                </span>
                            </div>
                            <span class="header-text">Social Welfare & Bait-ul-Maal (SW&BM) Dashboard</span>
                            <img src="{{ asset('assets/dl/dastak_logo.png') }}" class="dastak-logo" alt="dastak_logo">
                        @endif
                    @else
                        <!-- Login/Register Links for non-authenticated users -->
                        <div class="auth-links">
                            <a href="{{ route('login') }}" class="auth-link login-link">
                                <i class="fas fa-sign-in-alt"></i>Login
                            </a>
                            <a href="{{ route('register') }}" class="auth-link register-link">
                                <i class="fas fa-user-plus"></i>Register
                            </a>
                        </div>
                        <span class="header-text">Social Welfare & Bait-ul-Maal (SW&BM) Dashboard</span>
                        <img src="{{ asset('assets/dl/dastak_logo.png') }}" class="dastak-logo" alt="dastak_logo">
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <div class="hero-banner">
        <img src="images/okk.jpg" class="img-fluid w-100 h-100" alt="image" style="object-fit: cover;">
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="services-grid">
                <!-- PWD Services Card -->
                <div class="service-card modal-trigger" data-bs-toggle="modal" data-bs-target="#pwdModal">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-wheelchair-move service-icon"></i>
                    </div>
                    <h3 class="service-title">PWD Services</h3>
                </div>

                <!-- Himmat Card Verification Tile - Added after PWD Services -->
                <a href="{{ route('Himmatcard.himmatcardverification') }}" class="service-card text-decoration-none d-flex flex-column align-items-center">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-id-card service-icon"></i>
                    </div>
                    <h3 class="service-title">Himmat Card Verification</h3>
                </a>

                <!-- Institute Card -->
                <div class="service-card modal-trigger" data-bs-toggle="modal" data-bs-target="#instituteModal">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-university service-icon"></i>
                    </div>
                    <h3 class="service-title">Institutes</h3>
                </div>

                <!-- NGO's Card - Only show if NOT DD/divisionaldirector -->
                @if (Route::has('login'))
                    @auth
                        @if (auth()->user()->hasrole('DD') || auth()->user()->hasrole('divisionaldirector'))
                            <!-- Hide NGO card for DD users (as per Code #1) -->
                        @else
                            <a href="/ngo" class="service-card text-decoration-none d-flex flex-column align-items-center">
                                <div class="service-icon-wrapper">
                                    <i class="fas fa-hands-helping service-icon"></i>
                                </div>
                                <h3 class="service-title">NGO's</h3>
                            </a>
                        @endif
                    @else
                        <!-- Show for non-logged in users -->
                        <a href="/ngo" class="service-card text-decoration-none d-flex flex-column align-items-center">
                            <div class="service-icon-wrapper">
                                <i class="fas fa-hands-helping service-icon"></i>
                            </div>
                            <h3 class="service-title">NGO's</h3>
                        </a>
                    @endauth
                @endif

                <!-- Bait-UL-Maal Card - Only show if NOT DD/divisionaldirector -->
                @if (Route::has('login'))
                    @auth
                        @if (auth()->user()->hasrole('DD') || auth()->user()->hasrole('divisionaldirector'))
                            <!-- Hide Bait-UL-Maal card for DD users (as per Code #1) -->
                        @else
                            <a href="https://bm.punjab.gov.pk/" target="_blank" class="service-card text-decoration-none d-flex flex-column align-items-center">
                                <div class="service-icon-wrapper">
                                    <i class="fas fa-hand-holding-heart service-icon"></i>
                                </div>
                                <h3 class="service-title">Bait-UL-Maal</h3>
                            </a>
                        @endif
                    @else
                        <!-- Show for non-logged in users -->
                        <a href="https://bm.punjab.gov.pk/" target="_blank" class="service-card text-decoration-none d-flex flex-column align-items-center">
                            <div class="service-icon-wrapper">
                                <i class="fas fa-hand-holding-heart service-icon"></i>
                            </div>
                            <h3 class="service-title">Bait-UL-Maal</h3>
                        </a>
                    @endauth
                @endif

                <!-- Additional Service Cards for Non-logged in users -->
                @if (Route::has('login'))
                    @guest
                        <!-- Accessibility & Mobility Card -->
                        <a href="challan-verification" class="service-card text-decoration-none d-flex flex-column align-items-center">
                            <div class="service-icon-wrapper">
                                <i class="fas fa-universal-access service-icon"></i>
                            </div>
                            <h3 class="service-title">Accessibility & Mobility</h3>
                        </a>

                        <!-- Quick Registration Card -->
                        {{-- <a href="/register" class="service-card text-decoration-none d-flex flex-column align-items-center">
                            <div class="service-icon-wrapper">
                                <i class="fas fa-user-plus service-icon"></i>
                            </div>
                            <h3 class="service-title">Quick Registration</h3>
                        </a> --}}
                    @endguest
                @endif
            </div>
        </div>
    </div>

    <!-- Modern PWD Modal -->
    <div class="modal modern-modal fade" id="pwdModal" tabindex="-1" aria-labelledby="pwdModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pwdModalLabel">
                        <i class="fas fa-wheelchair-move me-2"></i>PWD Services
                    </h5>
                </div>
                <div class="modal-body">
                    <div class="modal-list-group">
                        <a href="/register" class="modal-list-item">
                            <i class="fas fa-user-plus"></i>
                            <span>Online Registration</span>
                        </a>
                        <a href="/verification" class="modal-list-item">
                            <i class="fas fa-certificate"></i>
                            <span>Certificate Verification</span>
                        </a>

                        <!-- EXACT DASHBOARD LOGIC FROM CODE #1 -->
                        @if (Route::has('login'))
                            @auth
                                @if (auth()->user()->hasrole('DD'))
                                    <a href="/dddashboard1" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>DD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('Admin'))
                                    <a href="{{ route('admindashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('serviceprovider'))
                                    <a href="/serviceprovider/dashboard" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>Service Provider Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('minister'))
                                    <a href="/minister/dashboard" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>Minister Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('employers'))
                                    <a href="/employer/signup" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('FocalPerson'))
                                    <a href="/focalperson/dashboard" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('NASHEMAN'))
                                    <a href="{{ route('SNASHEMANdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('Directorpcrdp'))
                                    <a href="/pwddashboard" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                 @elseif(auth()->user()->hasrole('minister'))
                                    <a href="/minister/dashboard" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                 @elseif(auth()->user()->hasrole('Secretary'))
                                    <a href="/pwddashboard" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('nadra'))
                                    <a href="/dashnadra" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('Medical Board'))
                                    <a href="{{ route('MBdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('AMIS'))
                                    <a href="{{ route('amisdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('PSPA'))
                                    <a href="{{ route('PSPAdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('thqswo'))
                                    <a href="{{ route('thqdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('Assessment Board'))
                                    <a href="{{ route('abdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('vendor'))
                                    <a href="{{ route('filesentrydashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('QA role'))
                                    <a href="{{ route('vendordashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('Vocational Trainer'))
                                    <a href="{{ route('abdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('consultantdoc'))
                                    <a href="{{ route('consultantdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('DO Welfare'))
                                    <a href="{{ route('abdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('Drtc Swo'))
                                    <a href="{{ route('dsdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('MS DHQ'))
                                    <a href="{{ route('abdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('PAC'))
                                    <a href="{{ route('pacdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('tevta'))
                                    <a href="{{ route('abdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @elseif (auth()->user()->hasrole('divisionaldirector'))
                                    <a href="{{ route('abdashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>Divisional Dashboard</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('user'))
                                    <a href="{{ route('dashboard') }}" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @else
                                    <a href="/login" class="modal-list-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>PWD Dashboard</span>
                                    </a>
                                @endif
                            @endauth
                        @else
                            <a href="/login" class="modal-list-item">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>PWD Dashboard</span>
                            </a>
                        @endif

                        <a href="/employer/signup" class="modal-list-item">
                            <i class="fas fa-briefcase"></i>
                            <span>Employer Dashboard</span>
                        </a>

                        <div class="modal-list-item" style="background: linear-gradient(to right, rgba(246, 169, 1, 0.1), rgba(246, 169, 1, 0.05)); color: #0e3e65; font-weight: 700;">
                            <i class="fas fa-tags"></i>
                            <span>Concession</span>
                        </div>

                        <!-- EXACT LOGIC FROM CODE #1 FOR DRTC AND ENABLED LINKS -->
                        @if (Route::has('login'))
                            @auth
                                @if (auth()->user()->hasrole('DD'))
                                    <a href="{{ route('drtcdata') }}" class="modal-list-item">
                                        <i class="fas fa-clinic-medical"></i>
                                        <span>District Rehabilitation and Training Committees (DRTCs)</span>
                                    </a>
                                    <a href="/enable" class="modal-list-item">
                                        <i class="fas fa-check-circle"></i>
                                        <span>#Enabled</span>
                                    </a>
                                @else
                                    <a href="/drtcreport" class="modal-list-item">
                                        <i class="fas fa-clinic-medical"></i>
                                        <span>District Rehabilitation and Training Committees (DRTCs)</span>
                                    </a>
                                    <a href="https://dpmis.punjab.gov.pk/enabled/" class="modal-list-item">
                                        <i class="fas fa-check-circle"></i>
                                        <span>#Enabled</span>
                                    </a>
                                @endif
                            @else
                                <a href="/drtcreport" class="modal-list-item">
                                    <i class="fas fa-clinic-medical"></i>
                                    <span>District Rehabilitation and Training Committees (DRTCs)</span>
                                </a>
                                <a href="https://dpmis.punjab.gov.pk/enabled/" class="modal-list-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>#Enabled</span>
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Institute Modal -->
    <div class="modal modern-modal fade" id="instituteModal" tabindex="-1" aria-labelledby="instituteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="instituteModalLabel">
                        <i class="fas fa-university me-2"></i>Institutes
                    </h5>
                </div>
                <div class="modal-body">
                    <div class="modal-list-group">
                        <!-- EXACT LOGIC FROM CODE #1 FOR INSTITUTE LINKS -->
                        @if (Route::has('login'))
                            @auth
                                @if (auth()->user()->hasrole('DD'))
                                    <a href="/social" class="modal-list-item">
                                        <i class="fas fa-home"></i>
                                        <span>Shelter Home (36)</span>
                                    </a>
                                    <a href="/mch" class="modal-list-item">
                                        <i class="fas fa-child"></i>
                                        <span>Model Children Home (12)</span>
                                    </a>
                                @elseif(auth()->user()->hasrole('divisionaldirector'))
                                    <a href="/statesdiv" class="modal-list-item">
                                        <i class="fas fa-home"></i>
                                        <span>Shelter Home(36)</span>
                                    </a>
                                    <a href="/divmch" class="modal-list-item">
                                        <i class="fas fa-child"></i>
                                        <span>Model Children Home (12)</span>
                                    </a>
                                @else
                                    <a href="https://sh.punjab.gov.pk/" class="modal-list-item">
                                        <i class="fas fa-home"></i>
                                        <span>Shelter Home (36)</span>
                                    </a>
                                    <a href="https://ch.punjab.gov.pk/" class="modal-list-item">
                                        <i class="fas fa-child"></i>
                                        <span>Children Home (18)</span>
                                    </a>
                                @endif
                            @else
                                <a href="https://sh.punjab.gov.pk/" class="modal-list-item">
                                    <i class="fas fa-home"></i>
                                    <span>Shelter Home (36)</span>
                                </a>
                                <a href="https://ch.punjab.gov.pk/" class="modal-list-item">
                                    <i class="fas fa-child"></i>
                                    <span>Children Home (18)</span>
                                </a>
                            @endif
                        @endif

                        <!-- Rest of the institute links exactly as in Code #1 -->
                        <a href="https://dpmis.punjab.gov.pk/sanatzar" class="modal-list-item">
                            <i class="fas fa-heart"></i>
                            <span>Sanatzar (39)</span>
                        </a>
                        <a href="https://wpc.punjab.gov.pk/" class="modal-list-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Women Protection Center (WPC) (12)</span>
                        </a>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-hands-helping"></i>
                            <span>Socio-economic Rehabilation Center <i>SERC</i> (21)</span>
                        </div>
                        <a href="https://oah.punjab.gov.pk/" class="modal-list-item">
                            <i class="fas fa-user-friends"></i>
                            <span>Old Age Home (7)</span>
                        </a>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-building"></i>
                            <span>Dar-Ul-Fallha (6)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-archway"></i>
                            <span>Qasar-e-Behbood (5)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-tools"></i>
                            <span>Skill Development Center For (PWD) (3)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-building"></i>
                            <span>Kashana (3)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-seedling"></i>
                            <span>Chaman (1)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-road"></i>
                            <span>Salai Markaz (1)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Training Institute (1)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-baby"></i>
                            <span>Gehwara (1)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-house-user"></i>
                            <span>Half Way Home (1)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-clinic-medical"></i>
                            <span>Drug Rehabilation Center<i>DRC</i> (1)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-hands"></i>
                            <span>Beggers Home (1)</span>
                        </div>
                        <div class="modal-list-item text-muted" style="pointer-events: none; cursor: default;">
                            <i class="fas fa-female"></i>
                            <span>Voilence Against women center <i>VAWC</i> (1)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Footer -->
    <footer class="modern-footer">
        <div class="container">
            <div class="footer-logos">
                <img src="images/PITBLOGO.png" alt="PITB Logo" class="footer-logo">
                <img src="images/swd.png" alt="SWD Logo" class="footer-logo">
            </div>

            <p class="footer-text">
                <b>A project of Government of the Punjab</b><br>
            </p>
            <div class="footer-links">
                <a href="/privacy_policy" class="footer-link">
                    <i class="fas fa-shield-alt me-2"></i>Privacy Policy
                </a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-MEJMNHHFKH');

        // Simple interaction without animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add click handlers for modal trigger cards
            const modalTriggers = document.querySelectorAll('.modal-trigger');
            modalTriggers.forEach(card => {
                card.addEventListener('click', function() {
                    const toggle = this.getAttribute('data-bs-toggle');
                    const target = this.getAttribute('data-bs-target');
                    if (toggle === 'modal' && target) {
                        const modal = new bootstrap.Modal(document.querySelector(target));
                        modal.show();
                    }
                });
            });
        });
    </script>
</body>
</html>
