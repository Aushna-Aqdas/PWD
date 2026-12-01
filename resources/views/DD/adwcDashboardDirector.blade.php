<x-app-layout>
    <x-slot name="header">
    </x-slot>

    @section('content')

        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>ADWC Dashboard</title>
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
            <!-- Animate.css CDN -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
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
            <div class="app-layout-container animate__animated animate__fadeIn animate__shakeX">
                <!-- Main Content -->
                <div class="main-content">
                    @php
                        $ddType = isset($type) ? $type : request('type', 'general');
                        $isMkb = $ddType === 'mkb';
                    @endphp
                    
                    <h1 class="text-center text-white mb-5 animate__animated animate__bounceInDown animate__rubberBand"
                        style="font-size: 2.5rem; animation-delay: 0.5s;">
                        <i class="fas fa-chart-line mr-2 animate__animated animate__swing"></i>ADWC Dashboard
                        @if($isMkb)
                            <span class="badge badge-warning ml-3" style="font-size: 1rem;">MKB Cases</span>
                        @else
                            <span class="badge badge-info ml-3" style="font-size: 1rem;">General Cases</span>
                        @endif
                    </h1>
                    
                    <div class="container">
                        {{-- Case Switch Buttons --}}
                        <div class="row justify-content-center mb-4">
                            <div class="col-md-6">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <div class="btn-group w-100" role="group">
                                            <a href="{{ route('adwc.dashboard.director', ['type' => 'general']) }}" 
                                               class="btn {{ !$isMkb ? 'btn-primary' : 'btn-outline-primary' }} btn-lg w-50">
                                                <i class="fas fa-layer-group mr-2"></i> General Cases
                                            </a>
                                            <a href="{{ route('adwc.dashboard.director', ['type' => 'mkb']) }}" 
                                               class="btn {{ $isMkb ? 'btn-warning' : 'btn-outline-warning' }} btn-lg w-50">
                                                <i class="fas fa-wheelchair mr-2"></i> MKB Cases
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Committees Section -->
                        <div class="row justify-content-center align-items-center mt-4">

                            {{-- Cases Accepted by DWRU --}}
                            <div class="col-md-4 mb-4 animate__animated animate__flipInX" style="animation-delay: 1.4s;">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i
                                            class="fas fa-check-circle committee-icon icon-dwru animate__animated animate__swing"></i>
                                        <h5 class="card-title mt-3 animate__animated animate__rubberBand"
                                            style="animation-delay: 1.6s;">Accepted by DWRU</h5>
                                        <a href="{{ route('director_dwru', ['type' => $ddType]) }}" class="btn-1" target="_blank">
                                            <i class="fas fa-arrow-right mr-2"></i>Go to Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- forward cases to dd --}}
                            <div class="col-md-4 mb-4 animate__animated animate__flipInX" style="animation-delay: 1.4s;">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i
                                            class="fas fa-arrow-alt-circle-right committee-icon icon-dwru animate__animated animate__swing"></i>
                                        <h5 class="card-title mt-3 animate__animated animate__rubberBand"
                                            style="animation-delay: 1.6s;">Forwarded to DD's</h5>
                                        <a href="{{ route('forwardedCases', ['type' => $ddType]) }}" class="btn-1" target="_blank">
                                            <i class="fas fa-arrow-right mr-2"></i>Go to Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- pending cases to be forwarded --}}
                            <div class="col-md-4 mb-4 animate__animated animate__flipInX" style="animation-delay: 1.2s;">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i
                                            class="fas fa-clock committee-icon icon-dwru animate__animated animate__swing"></i>
                                        <h5 class="card-title mt-3 animate__animated animate__rubberBand"
                                            style="animation-delay: 1.4s;">Pending Cases</h5>
                                        <a href="{{ route('pending_cases', ['type' => $ddType]) }}" class="btn-1" target="_blank">
                                            <i class="fas fa-arrow-right mr-2"></i>Go to Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Technical Committee (TC) --}}
                            <div class="col-md-4 mb-4 animate__animated animate__flipInX" style="animation-delay: 1.4s;">
                                <div class="card committee-card">
                                    <div class="card-body text-center">
                                        <i
                                            class="fas fa-tools committee-icon icon-technical animate__animated animate__swing"></i>
                                        <h5 class="card-title mt-3 animate__animated animate__rubberBand"
                                            style="animation-delay: 1.6s;">Technical Committee (TC)</h5>
                                        <a href="{{ route('tech.committee', ['type' => $ddType]) }}" class="btn-1" target="_blank">
                                            <i class="fas fa-arrow-right mr-2"></i>Go to Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Row with Government Logos -->
                <div class="footer box animate__animated animate__lightSpeedInRight" style="animation-delay: 1.6s;">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}"
                        class="footer-logo animate__animated animate__bounce" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}"
                        class="footer-logo animate__animated animate__bounce" />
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
                overflow: hidden;
            }

            .committee-card:hover {
                transform: translateY(-10px) scale(1.05);
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
                animation: animate__tada 0.8s;
            }

            .card-body {
                padding: 25px;
                text-align: center;
            }

            .card-title {
                font-size: 1.5rem;
                font-weight: 600;
                color: #0E3E65;
                margin-bottom: 15px;
            }

            .card-text {
                font-size: 1rem;
                color: #555;
                margin-bottom: 20px;
            }

            /* Icon styling */
            .committee-icon {
                font-size: 3.5rem;
                margin-bottom: 20px;
                transition: transform 0.3s ease;
            }

            .committee-card:hover .committee-icon {
                transform: scale(1.2);
                animation: animate__heartBeat 0.8s;
            }

            .icon-assigned {
                color: #007bff;
            }

            .icon-total {
                color: #17a2b8;
            }

            .icon-verified {
                color: #28a745;
            }

            .icon-need-assessment {
                color: #ffc107;
            }

            .icon-scrutiny {
                color: #dc3545;
            }

            .icon-dwru {
                color: #6f42c1;
            }

            .icon-technical {
                color: #fd7e14;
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
            }

            .btn-1:hover {
                background: linear-gradient(to right, #1A4C73, #0E3E65);
                transform: scale(1.1);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                color: white;
                text-decoration: none;
                animation: animate__jello 0.8s;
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
                animation: animate__rubberBand 0.8s;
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
                
                .btn-group .btn {
                    padding: 8px 20px;
                    font-size: 0.9rem;
                }
            }
        </style>
    @endsection
</x-app-layout>