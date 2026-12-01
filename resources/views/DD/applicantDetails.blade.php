<x-app-layout>
    <x-slot name="header">
    </x-slot>

    @section('content')
        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Deputy Director</title>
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
                integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" />
            <!-- Animate.css CDN -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag() { dataLayer.push(arguments); }
                gtag('js', new Date());
                gtag('config', 'G-MEJMNHHFKH');
            </script>
        </head>

        <body>
            <div class="container mt-4 animate__animated animate__zoomIn" style="animation-delay: 0.1s;">
                <h1 class="mb-4 text-center text-dark animate__animated animate__bounceInDown animate__pulse" style="animation-delay: 0.2s;">
                    <i class="fas fa-user-circle mr-2 animate__animated animate__swing"></i>Applicant Details
                </h1>

                <!-- Two-Column Layout -->
                <div class="row">
                    <!-- Column 1: Personal Information -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-lg rounded-lg border-0 animate__animated animate__flipInX" style="animation-delay: 0.3s;">
                            <div class="card-header text-white rounded-top animate__animated animate__fadeIn" style="animation-delay: 0.4s; background: linear-gradient(135deg, #0E3E65, #1A73E8);">
                                <h2 class="card-title m-0"><i class="fas fa-info-circle mr-2 animate__animated animate__rotateIn"></i>Personal Info</h2>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    @foreach ($combined as $key => $value)
                                        @if (
                                            $key == 'name' ||
                                            $key == 'father_spouse_name' ||
                                            $key == 'gender' ||
                                            $key == 'cnic' ||
                                            $key == 'phone' ||
                                            $key == 'email' ||
                                            $key == 'dob' ||
                                            $key == 'age' ||
                                            $key == 'residential_address' ||
                                            $key == 'province' ||
                                            $key == 'district' ||
                                            $key == 'tehsil' ||
                                            $key == 'division')
                                            <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: {{ $loop->index * 0.05 + 0.5 }}s;">
                                                <strong><i class="fas fa-caret-right mr-2 text-primary animate__animated animate__swing"></i>{{ ucwords(str_replace('_', ' ', $key)) }}</strong>
                                                <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: {{ $loop->index * 0.05 + 0.55 }}s;">{{ $value ?? 'N/A' }}</p>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Disability Info and AD Verification -->
                    <div class="col-md-6 mb-4">
                        <!-- Disability Information -->
                        <div class="card mb-4 shadow-lg rounded-lg border-0 animate__animated animate__flipInX" style="animation-delay: 0.6s;">
                            <div class="card-header text-white rounded-top animate__animated animate__fadeIn" style="animation-delay: 0.7s; background: linear-gradient(135deg, #0E3E65, #1A73E8);">
                                <h2 class="card-title m-0"><i class="fas fa-wheelchair mr-2 animate__animated animate__rotateIn"></i>Disability Info</h2>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    @foreach ($combined as $key => $value)
                                        @if ($key == 'typeofd' || $key == 'causeofd' || $key == 'pcrdp_no' || $key == 'delivery')
                                            <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: {{ $loop->index * 0.05 + 0.8 }}s;">
                                                <strong>
                                                    <i class="fas fa-caret-right mr-2 text-primary animate__animated animate__swing"></i>
                                                    @if ($key == 'typeofd')
                                                        Type of Disability
                                                    @elseif ($key == 'causeofd')
                                                        Cause of Disability
                                                    @else
                                                        {{ ucwords(str_replace('_', ' ', $key)) }}
                                                    @endif
                                                </strong>
                                                <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: {{ $loop->index * 0.05 + 0.85 }}s;">{{ $value }}</p>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- AD Verification Information -->
                        <div class="card shadow-lg rounded-lg border-0 animate__animated animate__flipInX" style="animation-delay: 0.9s;">
                            <div class="card-header text-white rounded-top animate__animated animate__fadeIn" style="animation-delay: 1s; background: linear-gradient(135deg, #0E3E65, #1A73E8);">
                                <h2 class="card-title m-0"><i class="fas fa-check-circle mr-2 animate__animated animate__rotateIn"></i>AD Verification</h2>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    @if ($combined['age'] < 18)
                                        <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: 1.1s;">
                                            <strong><i class="fas fa-user-shield mr-2 text-primary animate__animated animate__swing"></i>Guardian Name</strong>
                                            <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: 1.15s;">{{ $combined['guardian_name'] ?? 'N/A' }}</p>
                                        </li>
                                        <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: 1.2s;">
                                            <strong><i class="fas fa-id-card mr-2 text-primary animate__animated animate__swing"></i>Guardian CNIC</strong>
                                            <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: 1.25s;">{{ $combined['guardian_cnic'] ?? 'N/A' }}</p>
                                        </li>
                                        <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: 1.3s;">
                                            <strong><i class="fas fa-phone mr-2 text-primary animate__animated animate__swing"></i>Guardian Phone No</strong>
                                            <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: 1.35s;">{{ $combined['guardian_phone_no'] ?? 'N/A' }}</p>
                                        </li>
                                        <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: 1.4s;">
                                            <strong><i class="fas fa-map-marker-alt mr-2 text-primary animate__animated animate__swing"></i>Guardian Tehsil</strong>
                                            <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: 1.45s;">{{ $combined['guardian_tehsil'] ?? 'N/A' }}</p>
                                        </li>
                                        <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: 1.5s;">
                                            <strong><i class="fas fa-city mr-2 text-primary animate__animated animate__swing"></i>Guardian District</strong>
                                            <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: 1.55s;">{{ $combined['guardian_district'] ?? 'N/A' }}</p>
                                        </li>
                                    @else
                                        <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: 1.1s;">
                                            <p class="text-muted mb-0"><i class="fas fa-info-circle mr-2 animate__animated animate__swing"></i>The applicant is 18 years or older. Guardian information is not applicable.</p>
                                        </li>
                                    @endif
                                    <li class="mb-3 animate__animated animate__fadeInUp" style="animation-delay: 1.6s;">
                                        <strong><i class="fas fa-user-check mr-2 text-primary animate__animated animate__swing"></i>Verified By AD</strong>
                                        <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: 1.65s;">{{ $combined['verification_status'] ?? 'N/A' }}</p>
                                        <strong><i class="fas fa-user-check mr-2 text-primary animate__animated animate__swing"></i>Remarks By AD</strong>
                                        <p class="text-muted mb-0 animate__animated animate__pulse" style="animation-delay: 1.65s;">{{ $combined['remarks'] ?? 'N/A' }}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions Card in Next Row -->
                {{-- <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card shadow-lg rounded-lg border-0 animate__animated animate__flipInX" style="animation-delay: 1.8s;">
                            <div class="card-header text-white rounded-top animate__animated animate__fadeIn" style="animation-delay: 1.9s; background: linear-gradient(135deg, #0E3E65, #1A73E8);">
                                <h2 class="card-title m-0"><i class="fas fa-cogs mr-2 animate__animated animate__rotateIn"></i>Actions</h2>
                            </div>
                            <div class="card-body">
                                <form id="actionForm" method="POST" action="{{ route('applicant.action', $combined['id']) }}">
                                    @csrf
                                    <input type="hidden" name="applicant_id" value="{{ $combined['id'] }}">

                                    <div class="form-group">
                                        <label for="remarks"><strong><i class="fas fa-comment-dots mr-2 text-primary animate__animated animate__swing"></i>Remarks</strong></label>
                                        <textarea class="form-control animate__animated animate__pulse" id="remarks" name="application_remarks" rows="3"
                                            placeholder="Enter your remarks..." style="animation-delay: 2s;"></textarea>
                                    </div>

                                    <div class="d-flex justify-content-start mt-3">
                                        <button type="submit" name="action" value="accept"
                                            class="btn btn-success mr-2 btn-animated animate__animated animate__fadeInUp" style="animation-delay: 2.1s;"><i class="fas fa-check mr-2"></i>Accept</button>
                                        <button type="submit" name="action" value="reject"
                                            class="btn btn-danger btn-animated animate__animated animate__fadeInUp" style="animation-delay: 2.2s;"><i class="fas fa-times mr-2"></i>Reject</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- Footer Row with Government Logos -->
                <div class="footer box d-flex justify-content-center align-items-center animate__animated animate__lightSpeedInRight" style="animation-delay: 2.3s;">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" class="mr-3 animate__animated animate__bounce" style="animation-delay: 2.4s;" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" class="ml-3 animate__animated animate__bounce" style="animation-delay: 2.4s;" />
                </div>
            </div>
        </body>
    @endsection

    @push('styles')
        <style>
            /* Layout container */
            .app-layout-container {
                background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            /* Card styling */
            .card {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 20px;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
                transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
            }

            .card:hover {
                transform: translateY(-10px) scale(1.02);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
                filter: brightness(1.05);
                animation: animate__tada 0.8s;
            }

            .card-header {
                color: white;
                font-weight: bold;
                padding: 15px;
                border-radius: 20px 20px 0 0;
                background: linear-gradient(135deg, #0E3E65, #1A73E8);
                transition: background 0.3s ease;
            }

            .card-header:hover {
                background: linear-gradient(135deg, #1A73E8, #0E3E65);
            }

            .card-body {
                text-align: left;
                padding: 25px;
                background: #fafafa;
                border-radius: 0 0 20px 20px;
                max-height: 500px;
                overflow-y: auto;
                transition: background 0.3s ease;
            }

            .card-body:hover {
                background: #f5f8ff;
            }

            .h-100 {
                height: 100%;
            }

            .text-muted {
                color: #5a6268 !important;
                font-size: 0.95rem;
                transition: color 0.3s ease;
            }

            .text-muted:hover {
                color: #1A73E8 !important;
            }

            /* Remarks Textarea */
            #remarks {
                background: linear-gradient(145deg, #ffffff, #f8f9fa);
                border: 2px solid #ced4da;
                border-radius: 10px;
                transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
            }

            #remarks:focus {
                border-color: #1A73E8;
                box-shadow: 0 0 10px rgba(26, 115, 232, 0.5);
                transform: scale(1.01);
            }

            /* Button styling */
            .btn-animated {
                transition: all 0.3s ease;
                border-radius: 10px;
                padding: 10px 20px;
                font-weight: bold;
            }

            .btn-animated:hover {
                transform: scale(1.1) rotate(2deg);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
                animation: animate__jello 0.8s;
            }

            .btn-success {
                background: linear-gradient(to right, #28a745, #34c759);
                border: none;
            }

            .btn-success:hover {
                background: linear-gradient(to right, #34c759, #28a745);
            }

            .btn-danger {
                background: linear-gradient(to right, #dc3545, #ff4757);
                border: none;
            }

            .btn-danger:hover {
                background: linear-gradient(to right, #ff4757, #dc3545);
            }

            /* Footer styling */
            .footer {
                background: linear-gradient(to right, #e9ecef, #f8f9fa);
                padding: 25px;
                border-top: 3px solid #1A73E8;
                box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1);
            }

            .footer img {
                transition: transform 0.3s ease, filter 0.3s ease;
            }

            .footer img:hover {
                transform: scale(1.2) rotate(5deg);
                filter: brightness(1.1);
                animation: animate__rubberBand 0.8s;
            }

            /* List styling */
            .list-unstyled li {
                padding: 8px 0;
                transition: background 0.3s ease;
            }

            .list-unstyled li:hover {
                background: rgba(26, 115, 232, 0.05);
                border-radius: 5px;
            }

            /* Adjust column spacing */
            .row {
                display: flex;
                flex-wrap: wrap;
            }

            .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }

            /* Header styling */
            h1.text-dark {
                color: #0E3E65 !important;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
                font-size: 2.5rem;
                font-weight: 700;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Ensure equal height for the two-column cards dynamically
            document.addEventListener('DOMContentLoaded', function () {
                const cards = document.querySelectorAll('.col-md-6 .card');
                let maxHeight = 0;
                cards.forEach(card => {
                    const cardBody = card.querySelector('.card-body');
                    maxHeight = Math.max(maxHeight, cardBody.scrollHeight);
                });
                cards.forEach(card => {
                    card.querySelector('.card-body').style.height = `${maxHeight}px`;
                });
            });
        </script>
    @endpush
</x-app-layout>
