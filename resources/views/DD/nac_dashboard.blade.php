<x-app-layout>
    <x-slot name="header">
    </x-slot>

    @section('content')

        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Need Assessment Committee Dashboard</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
            <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
                integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
            </script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
                integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
            </script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
                integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
            </script>
            <!-- Font Awesome CDN for Icons -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
                integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
                crossorigin="anonymous" />
            <!-- Google tag (gtag.js) -->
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
            <div class="app-layout-container">
                <!-- Main Content -->
                <div class="main-content">
                    @php
                        $ddType = isset($type) ? $type : request('type', 'general');
                    @endphp
                    <h1 class="text-center text-white mb-5" style="font-size: 2.5rem;">
                        <i class="fas fa-users mr-2"></i>Need Assessment Committee Dashboard
                        @if($ddType === 'mkb')
                            <span class="badge badge-warning ml-3" style="font-size: 1rem;">MKB Cases</span>
                        @else
                            <span class="badge badge-info ml-3" style="font-size: 1rem;">General Cases</span>
                        @endif
                    </h1>
                    <div class="container">
                        <div class="row justify-content-center align-items-center">

                            {{-- Case Switch Buttons --}}
                            <div class="col-md-12 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('nac_dashboard', ['type' => 'general']) }}" 
                                               class="btn {{ $ddType !== 'mkb' ? 'btn-primary' : 'btn-outline-primary' }} btn-lg">
                                                <i class="fas fa-layer-group mr-2"></i> General Cases
                                            </a>
                                            <a href="{{ route('nac_dashboard', ['type' => 'mkb']) }}" 
                                               class="btn {{ $ddType === 'mkb' ? 'btn-warning' : 'btn-outline-warning' }} btn-lg">
                                                <i class="fas fa-wheelchair mr-2"></i> MKB Cases
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- DD Approved --}}
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-calendar-check committee-icon icon-verified"></i>
                                        <h5 class="card-title mt-3">DD Approved</h5>
                                        <a href="{{ route('dd_approved', ['type' => $ddType]) }}" target="_blank" class="btn-1">
                                            <i class="fas fa-eye mr-2"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- NAC Meeting -->
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-calendar-check committee-icon icon-verified"></i>
                                        <h5 class="card-title mt-3">NAC Meeting</h5>
                                        <a href="{{ route('nac', ['type' => $ddType]) }}" target="_blank" class="btn-1">
                                            <i class="fas fa-eye mr-2"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Rejected by Criteria -->
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-times-circle committee-icon icon-rejected-criteria"></i>
                                        <h5 class="card-title mt-3">Rejected by Criteria</h5>
                                        <a href="{{ route('nac.rejected_by_criteria', ['type' => $ddType]) }}" target="_blank" class="btn-1">
                                            <i class="fas fa-eye mr-2"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Correction Required -->
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-edit committee-icon icon-data-correction"></i>
                                        <h5 class="card-title mt-3">Data Correction Required</h5>
                                        <a href="{{ route('nac.correctionrequired', ['type' => $ddType]) }}" target="_blank" class="btn-1">
                                            <i class="fas fa-eye mr-2"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Referred for Therapy -->
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-hands-helping committee-icon icon-therapy"></i>
                                        <h5 class="card-title mt-3">Referred for Therapy</h5>
                                        <a href="{{ route('nac.referedTherapy', ['type' => $ddType]) }}" target="_blank" class="btn-1">
                                            <i class="fas fa-eye mr-2"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Absent Applicants --}}
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-clock committee-icon icon-therapy"></i>
                                        <h5 class="card-title mt-3">Absent Applicants</h5>
                                        <a href="{{ route('nac.absentNAC', ['type' => $ddType]) }}" target="_blank" class="btn-1">
                                            <i class="fas fa-eye mr-2"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- NAC Approved -->
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-check-circle committee-icon icon-verified"></i>
                                        <h5 class="card-title mt-3">NAC Approved</h5>
                                        <a href="{{ route('nacApproved', ['type' => $ddType]) }}" target="_blank" class="btn-1">
                                            <i class="fas fa-eye mr-2"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Meeting Dropdown -->
                            <div class="col-md-4 mb-4">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-users committee-icon icon-meeting"></i>
                                        <h5 class="card-title mt-3">Meetings</h5>
                                        <div class="dropdown">
                                            <button class="btn-1 dropdown-toggle" type="button" id="meetingsDropdown"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Select Meeting
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="meetingsDropdown">
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 1, 'type' => $ddType]) }}" target="_blank">Meeting 1</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 2, 'type' => $ddType]) }}" target="_blank">Meeting 2</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 3, 'type' => $ddType]) }}" target="_blank">Meeting 3</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 4, 'type' => $ddType]) }}" target="_blank">Meeting 4</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 5, 'type' => $ddType]) }}" target="_blank">Meeting 5</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 6, 'type' => $ddType]) }}" target="_blank">Meeting 6</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 7, 'type' => $ddType]) }}" target="_blank">Meeting 7</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 8, 'type' => $ddType]) }}" target="_blank">Meeting 8</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 9, 'type' => $ddType]) }}" target="_blank">Meeting 9</a>
                                                <a class="dropdown-item" href="{{ route('nac.meeting', ['meetingNumber' => 10, 'type' => $ddType]) }}" target="_blank">Meeting 10</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Row with Government Logos -->
                <div class="footer box">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" class="footer-logo" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" class="footer-logo" />
                </div>
            </div>
        </body>

        <style>
            /* Layout container with gradient background */
            .app-layout-container {
                background: linear-gradient(135deg, #6286c2 0%, #3b5998 100%);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .main-content {
                padding: 40px 0;
                flex-grow: 1;
                width: 100%;
            }

            /* Card styling */
            .committee-card {
                background: linear-gradient(145deg, #ffffff, #f0f4f7);
                border: none;
                border-radius: 20px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                position: relative;
            }

            .committee-card:hover {
                transform: translateY(-10px) scale(1.05);
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
            }

            .card-body {
                padding: 25px;
                text-align: center;
                position: relative;
            }

            .card-title {
                font-size: 1.5rem;
                font-weight: 600;
                color: #0E3E65;
                margin-bottom: 15px;
            }

            /* Icon styling */
            .committee-icon {
                font-size: 3.5rem;
                margin-bottom: 20px;
                transition: transform 0.3s ease;
            }

            .committee-card:hover .committee-icon {
                transform: scale(1.2);
            }

            .icon-verified {
                color: #28a745;
            }

            .icon-rejected-criteria {
                color: #dc3545;
            }

            .icon-data-correction {
                color: #fd7e14;
            }

            .icon-therapy {
                color: #6f42c1;
            }

            .icon-meeting {
                color: #17a2b8;
            }

            /* Button styling */
            .btn-1 {
                background: linear-gradient(to right, #0E3E65, #1A4C73);
                padding: 12px 25px;
                border-radius: 25px;
                color: white;
                text-decoration: none;
                font-weight: bold;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                border: none;
            }

            .btn-1:hover {
                background: linear-gradient(to right, #1A4C73, #0E3E65);
                transform: scale(1.1);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                color: white;
                text-decoration: none;
            }

            /* Dropdown styling adjustments */
            .dropdown {
                position: relative;
            }

            .dropdown-toggle::after {
                margin-left: 10px;
            }

            .dropdown-menu {
                background: linear-gradient(145deg, #ffffff, #f0f4f7);
                border: none;
                border-radius: 15px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
                margin-top: 10px;
                min-width: 150px;
                z-index: 1000;
            }

            .dropdown-item {
                color: #0E3E65;
                padding: 8px 20px;
                transition: background 0.3s ease;
            }

            .dropdown-item:hover {
                background: linear-gradient(to right, #1A4C73, #0E3E65);
                color: white;
            }

            /* Footer styling */
            .footer {
                background: linear-gradient(to right, #f8f9fa, #e9ecef);
                padding: 25px;
                text-align: center;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 20px;
                border-top: 3px solid #dee2e6;
                margin-top: auto;
            }

            .footer-logo {
                transition: transform 0.3s ease;
            }

            .footer-logo:hover {
                transform: scale(1.2);
            }

            /* Case Switch Buttons */
            .btn-group .btn {
                padding: 12px 30px;
                font-size: 1.1rem;
                border-radius: 30px;
                margin: 0 5px;
            }

            .btn-outline-primary {
                border: 2px solid #0E3E65;
                color: #0E3E65;
                background: white;
            }

            .btn-outline-primary:hover {
                background: #0E3E65;
                color: white;
            }

            .btn-outline-warning {
                border: 2px solid #ffc107;
                color: #856404;
                background: white;
            }

            .btn-outline-warning:hover {
                background: #ffc107;
                color: #856404;
            }

            .btn-warning {
                background: linear-gradient(135deg, #ffb02e 0%, #ff8a00 100%);
                border: none;
                color: #1f1f1f;
            }

            .btn-primary {
                background: linear-gradient(135deg, #2b7fff 0%, #1f4fbf 100%);
                border: none;
                color: white;
            }

            /* Responsive adjustments */
            @media (max-width: 768px) {
                .committee-card {
                    margin-bottom: 25px;
                }

                .card-title {
                    font-size: 1.3rem;
                }

                .committee-icon {
                    font-size: 3rem;
                }

                .dropdown-menu {
                    min-width: 120px;
                }

                .btn-group .btn {
                    padding: 8px 20px;
                    font-size: 0.9rem;
                }
            }
        </style>
    @endsection
</x-app-layout>