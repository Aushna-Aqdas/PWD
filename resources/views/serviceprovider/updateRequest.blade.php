@extends('frontside.layouts.app')
@section('content')
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.1/css/all.min.css" rel="stylesheet">

    <style>
        h2,
        h5,
        .h2,
        .h5 {
            font-family: inherit;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: .5rem;
            color: #32325d;
        }

        h5,
        .h5 {
            font-size: .8125rem;
        }

        @media (min-width: 992px) {

            .col-lg-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }

        @media (min-width: 1200px) {

            .col-xl-6 {
                max-width: 25%;
                flex: 0 0 25%;
            }

            .col-xl-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }

        .bg-danger {
            background-color: #f5365c !important;
        }



        @media (min-width: 1200px) {

            .justify-content-xl-between {
                justify-content: space-between !important;
            }
        }

        .pt-5 {
            padding-top: 3rem !important;
        }

        .pb-8 {
            padding-bottom: 8rem !important;
        }

        @media (min-width: 768px) {

            .pt-md-8 {
                padding-top: 8rem !important;
            }
        }

        @media (min-width: 1200px) {

            .mb-xl-0 {
                margin-bottom: 0 !important;
            }
        }

        .font-weight-bold {
            font-weight: 600 !important;
        }


        a.text-success:hover,
        a.text-success:focus {
            color: #24a46d !important;
        }

        .text-warning {
            color: #fb6340 !important;
        }

        a.text-warning:hover,
        a.text-warning:focus {
            color: #fa3a0e !important;
        }

        .text-danger {
            color: #f5365c !important;
        }

        a.text-danger:hover,
        a.text-danger:focus {
            color: #ec0c38 !important;
        }

        .text-white {
            color: #fff !important;
        }

        a.text-white:hover,
        a.text-white:focus {
            color: #e6e6e6 !important;
        }

        .text-muted {
            color: #8898aa !important;
        }

        @media print {

            *,
            *::before,
            *::after {
                box-shadow: none !important;
                text-shadow: none !important;
            }

            a:not(.btn) {
                text-decoration: underline;
            }

            p,
            h2 {
                orphans: 3;
                widows: 3;
            }

            h2 {
                page-break-after: avoid;
            }

            @ page {
                size: a3;
            }

            body {
                min-width: 992px !important;
            }
        }

        figcaption,
        main {
            display: block;
        }

        main {
            overflow: hidden;
        }

        .bg-yellow {
            background-color: #ffd600 !important;
        }

        .icon {
            width: 5rem;
            height: 5rem;
        }

        .icon i {
            font-size: 3.25rem;
        }

        .icon-shape {
            display: inline-flex;
            padding: 5px;
            text-align: center;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }

        .status-container {
            display: inline-block;
            height: 60px;
        }

        .status-text {
            color: #76182b;
            font-size: 16px;
            margin-left: 8px;
        }

        .text-success,
        .text-secondary,
        .text-primary {
            color: #28a745 !important;
            text-decoration: underline;
            cursor: pointer;
        }

        .text-secondary {
            color: #6c757d !important;
        }

        .text-primary {
            color: #007bff !important;
        }

        .card-stats {
            width: 460px;
        }
    </style>

    <div class="container">
        <div class="" style="margin-left:17%;">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h4 class="card-title text-muted mb-0">
                                        <div style="display: flex; align-items: center;">
                                            <a href="/serviceprovider/updateRequest/updateCnic" class="text-muted"
                                                style="margin-right: 5px">Update CNIC</a>

                                        </div>
                                    </h4>
                                    <div class="status-container mt-3 p-3"
                                        style="background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                        <p class="text-muted text-sm">

                                            <a href="{{ route('serviceprovider.cnicUserList', 'pending') }}"
                                                class="text-success">
                                                <span>{{ $pendingCount }}</span>
                                            </a>
                                            <span class="status-text">Pending</span>

                                            <span style="border-left: 1px solid #ddd; height: 24px; margin: 0 10px;"></span>

                                            <a href="{{ route('serviceprovider.cnicUserList', 'rejected') }}"
                                                class="text-secondary">
                                                <span>{{ $rejectedCount }}</span>
                                            </a>
                                            <span class="status-text">Rejected</span>

                                            <span style="border-left: 1px solid #ddd; height: 24px; margin: 0 10px;"></span>

                                            <a href="{{ route('serviceprovider.cnicUserList', 'approved') }}"
                                                class="text-primary">
                                                <span>{{ $approvedCount }}</span>
                                            </a>
                                            <span class="status-text">Approved</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h4 class="card-title text-muted mb-0">
                                        <div style="display: flex; align-items: center;">
                                            <a href="/serviceprovider/updateRequest/updatePcrdp" class="text-muted"
                                                style="margin-right: 5px">Update PCRDP</a>
                                        </div>
                                    </h4>
                                    <div class="status-container mt-3 p-3"
                                        style="background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                        <p class="text-muted text-sm">
                                            <span class="text-success ml-1">{{ $pendingCount }}</span>
                                            <span class="status-text">Pending</span>
                                            <span style="border-left: 1px solid #ddd; height: 24px; margin: 0 10px;"></span>
                                            <span class="text-secondary ml-1">{{ $rejectedCount }}</span>
                                            <span class="status-text">Rejected</span>
                                            <span style="border-left: 1px solid #ddd; height: 24px; margin: 0 10px;"></span>
                                            <span class="text-primary ml-1">{{ $approvedCount }}</span>
                                            <span class="status-text">Approved</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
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
    <script>
    @endsection
