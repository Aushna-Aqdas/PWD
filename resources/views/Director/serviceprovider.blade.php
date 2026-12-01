@extends('frontside.layouts.app')

@section('style')
    <style>
    </style>
@endsection
@section('content')
    {{-- Header --}}
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.1/css/all.min.css" rel="stylesheet">
    {{-- End Header --}}

    {{-- Style --}}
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
            padding: 12px;
            text-align: center;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }
    </style>
    {{-- End Style --}}
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt=""> --}}
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Bait-ul-Maal
                                    </h5>
                                    <a href="/director/detaileserviceprovider/bmtotal">
                                        <span class="h2 font-weight-bold mb-0">{{ $bmtotal }}</span>
                                    </a>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-green text-white rounded-circle shadow">
                                        <i class="fas fa-solid fa-hospital-user"></i>

                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-3"><i class="fa fa-arrow-up"></i> {{ $bmtoday }}</span>
                                <span>Today</span>
                                <span class="text-secondary ml-3"><i class="fa fa-arrow-right"></i>
                                    {{ $bmmonth }}</span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-3"><i class="fa fa-arrow-right"></i> {{ $bmyear }}</span>
                                <span class="text-nowrap">Yearly</span>
                            </p>

                        </div>
                    </div>
                </div>
                <script>
                    function comingsoon() {
                        alert("COMING SOON...!");
                    }
                </script>
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">DPMIS
                                </h5>
                                 <a href="/director/detaileserviceprovider/dpmistotal" class="text-muted">
                                    <span class="h2 font-weight-bold mb-0">

                                        @if ($pwdtillappointment == [])
                                            0
                                        @else
                                            {{ $pwdtillappointment[0]->total }}
                                        @endif
                                    </span>
                                </a>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-primary text-white rounded-circle shadow">
                                        <i class="fas fa-solid fa-hospital"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-3"><i class="fa fa-arrow-up"></i>
                                    @if ($pwdtillappointment == [])
                                        0
                                    @else
                                        {{ $pwdtillappointment[0]->today }}
                                    @endif
                                </span>
                                <span>Today</span>
                                <span class="text-secondary ml-3"><i class="fa fa-arrow-right"></i>
                                    @if ($pwdtillappointment == [])
                                        0
                                    @else
                                        {{ $pwdtillappointment[0]->monthly }}
                                    @endif
                                </span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-3"><i class="fa fa-arrow-right"></i>
                                    @if ($pwdtillappointment == [])
                                        0
                                    @else
                                        {{ $pwdtillappointment[0]->yearly }}
                                    @endif
                                </span>
                                <span class="text-nowrap">Yearly</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3" onclick="comingsoon()">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">#Enabled</h5>
                                    <span class="h2 font-weight-bold mb-0">0</span>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                        {{-- <i class="fas fa-users"></i> --}}
                                        <i class="fas fa-solid fa-person-military-to-person"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-3"><i class="fa fa-arrow-up"></i> 0</span>
                                <span>Today</span>
                                <span class="text-secondary ml-3"><i class="fa fa-arrow-right"></i> 0</span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-3"><i class="fa fa-arrow-right"></i> 0</span>
                                <span class="text-nowrap">Yearly</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">DRTC</h5>
                                    <a href="/director/detaileserviceprovider/drtctotal"><span
                                            class="h2 font-weight-bold mb-0">{{ $drtc[0]->total }}</span></a>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                        <i class="fas fa-solid fa-people-roof"></i>

                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-3"><i class="fa fa-arrow-up"></i>
                                    {{ $drtc[0]->current_day }}</span>
                                <span>Today</span>
                                <span class="text-secondary ml-3"><i class="fa fa-arrow-right"></i>
                                    {{ $drtc[0]->current_month }}</span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-3"><i class="fa fa-arrow-right"></i>
                                    {{ $drtc[0]->current_year }}</span>
                                <span class="text-nowrap">Yearly</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
@endsection
<style>
    .grid-item {
        margin-left: .5%;
        height: 200px;
    }

    .margin-left-bottom {
        margin-left: 4.8%;
    }

    .card-img-top {
        width: 100%;
        height: 15vw;
        object-fit: cover;
    }

    .custom-card {
        width: 70%;
        height: 40%;
        border-radius: 10%;
        background-color: #fff;
    }

    .rounded {
        border-radius: 1.25rem !important;
    }

    .px-4 {
        padding-right: 5.5rem !important;
    }

    .w-75 {
        width: 75% !important;
    }

    .card-image-top {
        display: flex;
        justify-content: center;
        height: 65%;
        width: 37%;
    }

    .fontsize {
        font-size: 20px !important;
        font-weight: 600
    }

    #logo {
        display: none !important;
    }

    .margin-left-badge {
        margin-left: 2.9rem;
    }
</style>
@section('content')
<div class="">
    <header style="background-color:#2d3748;;  padding : 5px;">
</div>
<div>

    <head>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

        <link rel='stylesheet'
            href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
        <link rel="stylesheet" href="/css/style1.css">

        {{-- /Table --}}

        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
    </head>

    <style>
        .dxcaption {
            font-weight: 900;
        }

        .button {
            border: none;
            color: white;
            padding: 5px 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin: 2px 1.5px;
            transition-duration: 0.4s;
            cursor: pointer;
        }

        .button1 {
            background-color: white;
            color: black;
            border: 2px solid #4CAF50;
            border-radius: 6px;
        }

        .button1:hover {
            background-color: #4CAF50;
            color: white;
            border-radius: 6px;
        }
    </style>
    <!-- <button> registration css -->
    </header>



    <div class="container mt-4" style="width:75%;float:right; background-color:#fff;">
        <div class="card mb-4" style="background-color: transparent;border:none;box-shadow:none;">
            <div class="card-body">

                <!-- Grid row -->

                <div class="row">

                    <!-- Grid column -->

                    <div class="col-md-12">

                        <h1 class="pt-3 pb-4 text-center font-bold font-up">
                            serviceprovider PWD`S CASES
                        </h1>

                    </div>
                    <div class="col-md-12 mt-8">
                        <div class="row ">

                            <div class="col-md-3">
                                <div class="grid-item">
                                    <div class="card rounded  m-0 p-0 intellect">
                                        <div class="d-flex justify-content-center mt-2">
                                            <img class="card-image-top" src="images\services.png" alt="">
                                        </div>
                                        <p class="card-title d-flex justify-content-center mt-3 fontsize">
                                            DRTC</p>
                                        <a href="" target="_blank">
                                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                style="background-color: #0e3e66;width:50%;color:white;">
                                                123
                                            </p>
                                        </a>


                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="grid-item">
                                    <div class="card rounded  m-0 p-0 intellect">
                                        <div class="d-flex justify-content-center mt-2">
                                            <img class="card-image-top" width="40%" height="72px;"
                                                src="images\pspa.png" alt="">
                                        </div>
                                        <p class="card-title d-flex justify-content-center mt-3 fontsize">
                                            DPMIS</p>
                                        <a href="" target="_blank">
                                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                style="background-color: #0e3e66;width:50%;color:white;">
                                                231
                                            </p>
                                        </a>


                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="grid-item">
                                    <div class="card rounded m-0 p-0 intellect">
                                        <div class="d-flex justify-content-center mt-2">
                                            <img class="card-image-top" width="40%" height="72px;"
                                                src="images\bisp.png" alt="">
                                        </div>
                                        <p class="card-title d-flex justify-content-center mt-3 fontsize">
                                            #Enabled</p>
                                        <a href="" target="_blank">
                                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                style="background-color: #0e3e66;width:50%;color:white;">
                                                123
                                            </p>
                                        </a>


                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="grid-item">
                                    <div class="card rounded  m-0 p-0 intellect">
                                        <div class="d-flex justify-content-center mt-2">
                                            <img class="card-image-top" width="40%" height="72px;"
                                                src="images\2918116.png" alt="">
                                        </div>
                                        <p class="card-title d-flex justify-content-center mt-3 fontsize">
                                            Bait-UL-Maal</p>
                                        <a href="" target="_blank">
                                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                style="background-color: #0e3e66;width:50%;color:white;">
                                                111
                                            </p>
                                        </a>


                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Grid column -->

                </div>

                {{-- <!-- Grid row -->
                                        <div class="dx-viewport demo-container">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
                                            </div>
                                        </div> --}}


            </div>

        </div>
        </p>
        &nbsp;
    </div>
    <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

    <script>
        window.onresize = function() {
            window.location.reload()
        }
    </script>
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
    <style>
        .bullet {
            background-color: #cfdaf5;
        }

        .profileImage {
            max-width: 70px;
            height: auto;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
    </style>

@endsection
