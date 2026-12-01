@extends('frontside.layouts.app')
@section('style')
    <style>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    </style>
    <style>
        @media only screen and (max-width : 700px) {
            .top {
                margin-top: 20% !important;
            }

            .margin-left {
                margin-left: 0% !important
            }

            .px-4 {
                padding-right: 0 !important;
            }

            .grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                grid-auto-rows: minmax(50px, auto);
                align-items: center;
            }
        }

        .col-md-3 {
            padding-left: 0px !important;
        }

        .margin-left {
            margin-left: 17.8%;
        }

        .margin-left-bottom {
            margin-left: 18.8%;
        }

        .top {
            margin-top: 2%;
        }

        .circle {
            width: 100%;
            height: 200px;
            border-radius: 50%;
            background: blue;
        }

        #container {
            width: 100%;
            height: 50%;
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

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
            grid-auto-rows: minmax(100px, auto);
            grid-gap: 10px;
        }

        .w-75 {
            width: 90% !important;
        }

        .card-image-top {
            display: flex;
            justify-content: center;
        }

        .fontsize {
            font-size: 12px !important;
        }

        #logo {
            display: none !important;
        }

        .margin-left-badge {
            margin-left: 3.5rem !important;
        }

        .intellect .tooltiptext {
            visibility: hidden;
            width: 180px;
            background-color: black;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .intellect:hover .tooltiptext {
            visibility: visible;
        }

        #Pieusers {
            width: 100%;
            height: 50%;
        }

        /* Updated Info-Box Styling */
        /* Container for the info boxes */
        .info-box-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            margin: 20px auto;
            max-width: 1200px;
        }

        /* Info box styling */
        .info-box {
            display: flex;
            align-items: center;
            background-color: #f4f6f9;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 15px;
            width: 270px;
            text-align: center;
        }

        /* Icon container */
        .info-box-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 15px;
            color: white;
        }

        /* Content styling */
        .info-box-content {
            align-items: start;
            flex: 1;
        }

        .info-box-text {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            line-height: 1.5;
        }

        .info-box-content div {
            font-size: 14px;
            margin-top: 5px;
            color: black;
        }

        .info-box-content a {
            text-decoration: none;
            color: #007bff;
        }

        .info-box-content a:hover {
            text-decoration: underline;
        }

        /* Background color options */
        .bg-success {
            background-color: #28a745;
        }

        .bg-primary {
            background-color: #007bff;
        }

        .bg-warning {
            background-color: #ffc107;
        }

        .bg-danger {
            background-color: #dc3545;
        }
    </style>
@endsection
@section('content')
    <div class="container">
        @if (session('seconderror'))
            <div class="alert alert-success">
                {{ session('seconderror') }}
            </div>
        @endif
        @if (auth()->user()->hasRole('DD'))
            <style>
                :root {
                    --hue: 223;
                    --bg: hsl(var(--hue), 10%, 90%);
                    --fg: hsl(var(--hue), 10%, 10%);
                    --trans-dur: 0.3s;
                    font-size: calc(16px + (24 - 16) * (100vw - 320px) / (2560 - 320));
                }

                body,
                button {
                    color: var(--fg);
                    font: 1em/1.5 Nunito, sans-serif;
                }

                .icon-btns {
                    display: grid;
                    grid-gap: 3em;
                    grid-template-columns: repeat(2, 1fr);
                    margin: auto;
                    padding: 3em 0;
                }

                .icon-btn {
                    background-color: transparent;
                    outline: transparent;
                    position: relative;
                    width: 5.5em;
                    height: 5.5em;
                    perspective: 24em;
                    transform-style: preserve-3d;
                    -webkit-tap-highlight-color: transparent;
                }

                .icon-btn__back,
                .icon-btn__front,
                .icon-btn__label {
                    transition:
                        opacity var(--trans-dur) cubic-bezier(0.83, 0, 0.17, 1),
                        transform var(--trans-dur) cubic-bezier(0.83, 0, 0.17, 1);
                }

                .icon-btn__back,
                .icon-btn__front {
                    border-radius: 1.25em;
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                }

                .icon-btn__back {
                    background: linear-gradient(hsl(var(--hue), 10%, 50%), hsl(208, 10%, 50%));
                    box-shadow: 0.5em -0.5em 0.75em hsla(var(--hue), 10%, 10%, 0.15);
                    display: block;
                    transform: rotate(15deg);
                    transform-origin: 100% 100%;
                }

                .icon-btn__front {
                    background-color: hsla(0, 0%, 100%, 0.3);
                    box-shadow: 0 0 0 0.125em hsla(0, 0%, 100%, 0.3) inset;
                    backdrop-filter: blur(0.75em);
                    -webkit-backdrop-filter: blur(0.75em);
                    display: flex;
                    transform-origin: 80% 50%;
                }

                .icon-btn--blue .icon-btn__back {
                    background: linear-gradient(hsl(var(--hue), 90%, 50%), hsl(208, 90%, 50%));
                }

                .icon-btn--green .icon-btn__back {
                    background: linear-gradient(hsl(123, 90%, 40%), hsl(108, 90%, 40%));
                }

                .icon-btn--indigo .icon-btn__back {
                    background: linear-gradient(hsl(253, 90%, 50%), hsl(238, 90%, 50%));
                }

                .icon-btn--purple .icon-btn__back {
                    background: linear-gradient(hsl(283, 90%, 50%), hsl(268, 90%, 50%));
                }

                .icon-btn--red .icon-btn__back {
                    background: linear-gradient(hsl(3, 90%, 50%), hsl(348, 90%, 50%));
                }

                .icon-btn--orange .icon-btn__back {
                    background: linear-gradient(hsl(43, 90%, 50%), hsl(28, 90%, 50%));
                }

                .icon-btn__icon {
                    margin: auto;
                }

                .icon-btn__label {
                    font-size: 0.75em;
                    line-height: 2;
                    opacity: 0;
                    position: absolute;
                    top: 100%;
                    right: 0;
                    left: 0;
                    transform: translateY(0);
                }

                .icon-btn:focus-visible .icon-btn__back,
                .icon-btn:hover .icon-btn__back {
                    transform: rotate(22.5deg);
                }

                .icon-btn:focus-visible .icon-btn__front,
                .icon-btn:hover .icon-btn__front {
                    transform: translateZ(3em) rotateX(20deg) rotateY(20deg);
                }

                .icon-btn:focus-visible .icon-btn__label,
                .icon-btn:hover .icon-btn__label {
                    opacity: 1;
                    transform: translateY(20%);
                }

                .sprites {
                    display: block;
                    position: fixed;
                    transform: translateY(-100%);
                }

                .icon-btn__title {
                    color: black;
                }

                /* Dark theme */
                @media (prefers-color-scheme: dark) {
                    :root {
                        --bg: hsl(var(--hue), 10%, 30%);
                        --fg: hsl(var(--hue), 10%, 90%);
                    }
                }

                /* Beyond mobile */
                @media (min-width: 768px) {
                    .icon-btns {
                        grid-template-columns: repeat(3, 1fr);
                    }
                }
            </style>
            <div class="card rounded-0 top mt-5"
                style=" margin-left:160px; margin-bottom:20px; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
                <div class="card-body">
                    <svg class="sprites" display="none">
                        <defs>
                            <linearGradient id="icon-grad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#fff" />
                                <stop offset="100%" stop-color="#222" />
                            </linearGradient>
                            <mask id="icon-mask">
                                <rect x="0" y="0" width="24" height="24" fill="url(#icon-grad)" />
                            </mask>
                        </defs>
                    </svg>
                    <div class="icon-btns"
                        style="display: flex; justify-content: space-around; align-items: center; gap: 30px; margin-top: 20px;">
                        <!-- Button 1 -->
                        <a href="/DD/himmatcard-stats">
                            <div style="text-align: center;">
                                <button class="icon-btn icon-btn--green" type="button" style="border: none;">
                                    <span class="icon-btn__back"></span>
                                    <span class="icon-btn__front">
                                        <img class="icon-btn__icon" width="100px" height="54px"
                                            src="{{ asset('assets/hc/icon/card.jpg') }}" alt="Icon">
                                    </span>
                                </button>
                                <span class="icon-btn__title card p-2"
                                    style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; solid #1f2d3d;">HimmatCard</span>
                            </div>
                        </a>

                        <!-- Button 2 -->
     <a href="/cmp"> <div style="text-align: center;"> <button class="icon-btn icon-btn--red" type="button" style="border: none;"> <span class="icon-btn__back"></span> <span class="icon-btn__front"> <img class="icon-btn__icon" width="100px" height="auto" src="{{ asset('assets/dheerani/lo.png') }}" alt="Icon"> </span> </button> <span class="icon-btn__title card p-2" style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; solid #1f2d3d;"> Dhee Rani<br> Programme</span> </div> </a>




                        <!-- Button 3 -->
                        <a href="/DD/wheelchairdashboard">
                            <div style="text-align: center;">
                                <button class="icon-btn icon-btn--blue" type="button" style="border: none;">
                                    <span class="icon-btn__back"></span>
                                    <span class="icon-btn__front">
                                        <img class="icon-btn__icon" width="100px"
                                            src="{{ asset('assets/wc/logo-wc.jpeg') }}" alt="Icon">
                                    </span>
                                </button>
                                <span class="icon-btn__title card p-2"
                                    style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; solid #1f2d3d;">ADWC
                                </span>
                            </div>
                        </a>

                        <!-- Button 4 -->
                        <a href="/ddbmdashboard">
                            <div style="text-align: center;">
                                <button class="icon-btn icon-btn--orange" type="button" style="border: none;">
                                    <span class="icon-btn__back"></span>
                                    <span class="icon-btn__front">
                                        <img class="icon-btn__icon" width="100px" src="{{ asset('images/2918116.png') }}"
                                            alt="Icon">
                                    </span>
                                </button>
                                <span class="icon-btn__title card p-2"
                                    style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; solid #1f2d3d;">Bait-ul-Maal
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- HC Tranaction 2 --}}
            <div>
                <div id="loaderhcAss10" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span> <!-- for Bootstrap 5 -->
                    </div>
                  </div>


                <div id="batch2-container" style="display: none;">
                    <div class="card rounded-0 top mt-5" id="driveframehcAss"
                    style=" margin-left:160px; margin-bottom:20px; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
                    <div class="card-body" style="padding: 2.5rem;">
                            <div class="row no-gutters mx-0">
                                <div class="col-md-2"></div>
                                <div class="col-md-7">
                                    <div class="card"
                                        style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px;  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                        <h4 class="text-center text-uppercase"><b>Transaction Batch 1</b></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-5">
                                <!-- Successful Topup -->
                                <div class="col-xl-4 p-2">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle text-white" style="font-size: 44px;"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text"><strong>Successful TopUP</strong></span>
                                            <div style="font-size: 14px;">
                                                <strong>Tranche 1:</strong> <a href="{{ route('dd.crtr1b1') }}" id="cr1b1" style="font-weight:400" target="_blank"></a><br>
                                                <strong>Tranche 2:</strong> <a href="{{ route('dd2.cr2tr2b1') }}?start_date={{ urlencode('2025-01-01 00:00:00') }}" id="cr2b1" style="font-weight:400" target="_blank"></a><br>
                                                <strong>Tranche 3:</strong> <a href="{{ route('dd.crtr3b1') }}?start_date={{ urlencode('2025-03-24 00:00:00') }}" id="cr3b1" style="font-weight:400" target="_blank"></a><br>
                                                <strong>Tranche 4:</strong> <a href="{{ route('dd.crtr4b1') }}?start_date={{ urlencode('2025-05-15 00:00:00') }}" id="cr4b1" style="font-weight:400" target="_blank"></a><br>
                                                <strong>Tranche 5:</strong> <a href="{{ route('dd.crtr5b1') }}?start_date={{ urlencode('2025-10-09 00:00:00') }}" id="cr5b1" style="font-weight:400" target="_blank"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Debit -->
                                <div class="col-xl-4 p-2">
                                    <div class="info-box">
                                        <span class="info-box-icon" style="background: #fd7e14;">
                                            <i class="fas fa-arrow-up text-white" style="font-size: 44px;"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text"><strong>Debit</strong></span>
                                            <div style="font-size: 14px;">
                                                <strong>Tranche 1:</strong> <a id="batch1" style="font-weight:400" target="_blank"></a><br>

                                                <strong>Tranche 2:</strong> <a href="{{ route('dd.debit') }}?start_date={{ urlencode('2025-01-01 00:00:00') }}" id="deb2b1" style="font-weight:400" target="_blank"></a><br>
                                                <strong>Tranche 3:</strong> <a href="{{ route('dd.debit3') }}?start_date={{ urlencode('2025-03-24 00:00:00') }}" id="deb3b1" style="font-weight:400" target="_blank"></a><br>
                                                <strong>Tranche 4:</strong> <a href="{{ route('dd.debit4') }}?start_date={{ urlencode('2025-05-15 00:00:00') }}" id="deb4b1" style="font-weight:400" target="_blank"></a><br>
                                                <strong>Tranche 5:</strong> <a href="{{ route('dd.debit5') }}?start_date={{ urlencode('2025-10-09 00:00:00') }}" id="deb5b1" style="font-weight:400" target="_blank"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rejected -->
                                <div class="col-md-12 col-sm-12 col-lg-12 col-xl-4 p-2">
                                    <div class="info-box" style="position: relative;padding: 10px;">
                                        <span class="info-box-icon" style="background: red;">
                                            <i class="fas fa-times-circle" style="font-size: 44px; color: white;"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text"><strong>Rejected</strong></span>
                                            <div style="font-size: 12px; color: #666; margin-top: -5px; margin-bottom: 5px;">
                                                (Due to HC Criteria)
                                            </div>
                                            <div style="font-size: 14px;">
                                                <strong>Tranche 1:</strong>
                                                <a style="font-weight: 400;">0</a>
                                                <br>
                                                <strong>Tranche 2:</strong> <a  href="{{ route('dd.getrejected', ['type' => 't2']) }}" id="rej2b1" style="font-weight:400;" target="_blank"></a><br>
                                                <strong>Tranche 3:</strong> <a  href="{{ route('dd.getrejected', ['type' => 't3']) }}" id="rej3b1" style="font-weight:400;" target="_blank"></a><br>
                                                <strong>Tranche 4:</strong> <a  href="{{ route('dd.getrejected', ['type' => 't4']) }}" id="rej4b1" style="font-weight:400;" target="_blank"></a><br>
                                                 <strong>Tranche 5:</strong> <a  href="{{ route('dd.getrejected', ['type' => 't5']) }}" id="rej5b1" style="font-weight:400;" target="_blank"></a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- .row -->
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const loader = document.getElementById('loaderhcAss10');
                        const container = document.getElementById('batch2-container');

                        loader.style.display = 'block';

                        fetch('/get-batch2-data')
                            .then(response => response.json())
                            .then(data => {
                                console
                                loader.style.display = 'none';
                                container.style.display = 'block';

                                document.getElementById('cr1b1').textContent = new Intl.NumberFormat().format(data.cr1b1);
                                document.getElementById('batch1').textContent = new Intl.NumberFormat().format(data.batch1);

                                document.getElementById('cr2b1').textContent = new Intl.NumberFormat().format(data.cr2b1);
                                document.getElementById('cr3b1').textContent = new Intl.NumberFormat().format(data.cr3b1);
                                document.getElementById('cr4b1').textContent = new Intl.NumberFormat().format(data.cr4b1);
                                document.getElementById('cr5b1').textContent = new Intl.NumberFormat().format(data.cr5b1);


                                document.getElementById('deb2b1').textContent = new Intl.NumberFormat().format(data.deb2b1);
                                document.getElementById('deb3b1').textContent = new Intl.NumberFormat().format(data.deb3b1);
                                document.getElementById('deb4b1').textContent = new Intl.NumberFormat().format(data.deb4b1);
                                document.getElementById('deb5b1').textContent = new Intl.NumberFormat().format(data.deb5b1);


                                document.getElementById('rej2b1').textContent = new Intl.NumberFormat().format(data.rej2b1);
                                document.getElementById('rej3b1').textContent = new Intl.NumberFormat().format(data.rej3b1);
                                document.getElementById('rej4b1').textContent = new Intl.NumberFormat().format(data.rej4b1);
                                document.getElementById('rej5b1').textContent = new Intl.NumberFormat().format(data.rej5b1);



                                // Optional: set `href`s if needed
                                // document.getElementById('cr1b2').href = '/some-link';
                            })
                            .catch(error => {
                                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                                console.error('Error fetching batch 2 data:', error);
                            });
                    });
                </script>


{{-- HC Tranaction 2 --}}
<div>
    <div id="loaderhcAss10" style="display: none; text-align: center; margin-top: 50px;">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span> <!-- for Bootstrap 5 -->
        </div>
      </div>


    <div id="batch3-container" style="display: none;">
        <div class="card rounded-0 top mt-5" id="driveframehcAss"
        style=" margin-left:160px; margin-bottom:20px; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
        <div class="card-body" style="padding: 2.5rem;">
                <div class="row no-gutters mx-0">
                    <div class="col-md-2"></div>
                    <div class="col-md-7">
                        <div class="card"
                            style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                            <h4 class="text-center" style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                <b> Transaction Batch 2 </b>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body pt-0 pb-4 px-4">
                <div class="row">
                    <!-- Successful Topup -->
                    <div class="col-xl-4 col-md-6 col-sm-12 p-2">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle text-white" style="font-size: 44px;"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>Successful TopUP</strong></span>
                            <div style="font-size: 14px;">
                                <strong>Tranche 1:</strong>
                                <a href="{{ route('succestopup2') }}" style="font-weight: 400" id="cr1b2"  target="_blank"></a><br>
                                <strong>Tranche 2:</strong>
                                <a href="{{ route('dd.Batch2') }}?start_date={{ urlencode('2025-03-28 00:00:00') }}" style="font-weight: 400;" id="cr2b2" target="_blank"></a><br>
                                <strong>Tranche 3:</strong>
                                <a href="{{ route('dd.Batcht3') }}?start_date={{ urlencode('2025-05-19 00:00:00') }}" style="font-weight: 400;" id="cr3b2" target="_blank"></a><br>
                                <strong>Tranche 4:</strong>
                                <a href="{{ route('dd.Batcht4') }}?start_date={{ urlencode('2025-10-09 00:00:00') }}" style="font-weight: 400;" id="cr4b2" target="_blank"></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Debit -->
                <div class="col-xl-4 col-md-6 col-sm-12 p-2">
                    <div class="info-box" style="position: relative;">
                        <span class="info-box-icon" style="background: #fd7e14;">
                            <i class="fas fa-arrow-up" style="font-size: 44px; color: white;"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>Debit</strong></span>
                            <div style="font-size: 14px; color: #000;">
                                <strong>Tranche 1:</strong>
                                <a style="font-weight: 400;" id="batch2"></a><br>
                                <strong>Tranche 2:</strong>
                                <a href="{{ route('dd.Debit2') }}?start_date={{ urlencode('2025-03-28 00:00:00') }}" style="font-weight: 400;" id="deb2b2" target="_blank"></a><br>
                                <strong>Tranche 3:</strong>
                                <a href="{{ route('dd.Debitt3') }}?start_date={{ urlencode('2025-05-19 00:00:00') }}" style="font-weight: 400;" id="deb3b2" target="_blank"></a><br>
                                <strong>Tranche 4:</strong>
                                <a href="{{ route('dd.Debitt4') }}?start_date={{ urlencode('2025-10-09 00:00:00') }}" style="font-weight: 400;" id="deb4b2" target="_blank"></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rejected -->
                <div class="col-xl-4 col-md-6 col-sm-12 p-2">
                    <div class="info-box" style="position: relative;padding: 10px;">
                        <span class="info-box-icon" style="background: red;">
                            <i class="fas fa-times-circle" style="font-size: 44px; color: white;"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>Rejected</strong></span>
                            <div style="font-size: 12px; color: #666; margin-top: -5px; margin-bottom: 5px;">
                                (Due to HC Criteria)
                            </div>
                            <div style="font-size: 14px; color: #000;">
                                <strong>Tranche 1:</strong>
                                <a style="font-weight: 400;">0</a><br>
                                <strong>Tranche 2:</strong>
                                <a  href="{{ route('dd.getRejectTransactions2', ['type' => 't2']) }}" style="font-weight: 400;" id="rej2b2" target="_blank"></a><br>
                                <strong>Tranche 3:</strong>
                                <a  href="{{ route('dd.getRejectTransactions2', ['type' => 't3'])  }}" style="font-weight: 400;" id="rej3b2" target="_blank"></a><br>
                                <strong>Tranche 4:</strong>
                                <a  href="{{ route('dd.getRejectTransactions2', ['type' => 't4'])  }}" style="font-weight: 400;" id="rej4b2" target="_blank"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loader = document.getElementById('loaderhcAss10');
        const container = document.getElementById('batch3-container');

        loader.style.display = 'block';

        fetch('/get-Batch3-Data')
            .then(response => response.json())
            .then(data => {
                loader.style.display = 'none';
                container.style.display = 'block';

                // Update the HTML with the data received from the server
                document.getElementById('deb2b2').textContent = new Intl.NumberFormat().format(data.deb2b2);
                document.getElementById('deb3b2').textContent = new Intl.NumberFormat().format(data.deb3b2);
                document.getElementById('deb4b2').textContent = new Intl.NumberFormat().format(data.deb4b2);

                document.getElementById('cr2b2').textContent = new Intl.NumberFormat().format(data.cr2b2);
                document.getElementById('cr3b2').textContent = new Intl.NumberFormat().format(data.cr3b2);
                document.getElementById('cr4b2').textContent = new Intl.NumberFormat().format(data.cr4b2);

                document.getElementById('cr1b2').textContent = new Intl.NumberFormat().format(data.cr1b2);
                document.getElementById('rej2b2').textContent = new Intl.NumberFormat().format(data.rej2b2);
                document.getElementById('rej3b2').textContent = new Intl.NumberFormat().format(data.rej3b2);
                 document.getElementById('rej4b2').textContent = new Intl.NumberFormat().format(data.rej4b2);

                document.getElementById('batch2').textContent = new Intl.NumberFormat().format(data.batch2);
            })
            .catch(error => {
                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                console.error('Error fetching batch 2 data:', error);
            });
    });
</script>

{{-- HC Tranaction 3 --}}
<div>
    <div id="loaderhcAss10" style="display: none; text-align: center; margin-top: 50px;">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span> <!-- for Bootstrap 5 -->
        </div>
      </div>


    <div id="bat-container" style="display: none;">
        <div class="card rounded-0 top mt-5" id="driveframehcAss"
        style=" margin-left:160px; margin-bottom:20px; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
        <div class="card-body" style="padding: 2.5rem;">
                <div class="row no-gutters mx-0">
                    <div class="col-md-2"></div>
                    <div class="col-md-7">
                        <div class="card"
                            style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                            <h4 class="text-center" style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                <b> Transaction Batch 3 </b>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body pt-0 pb-4 px-4">
                <div class="row">
                    <!-- Successful Topup -->
                    <div class="col-xl-4 col-md-6 col-sm-12 p-2">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle text-white" style="font-size: 44px;"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>Successful TopUP</strong></span>
                            <div style="font-size: 14px;">
                                <strong>Tranche 1:</strong>
                                <a  style="font-weight: 400;" id="cr1b3" target="_blank"></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Debit -->
                <div class="col-xl-4 col-md-6 col-sm-12 p-2">
                    <div class="info-box" style="position: relative;">
                        <span class="info-box-icon" style="background: #fd7e14;">
                            <i class="fas fa-arrow-up" style="font-size: 44px; color: white;"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>Debit</strong></span>
                            <div style="font-size: 14px; color: #000;">
                                <strong>Tranche 1:</strong>
                                <a  style="font-weight: 400;" id="deb1b3" target="_blank"></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rejected -->
                <div class="col-xl-4 col-md-6 col-sm-12 p-2">
                    <div class="info-box" style="position: relative;padding: 10px;">
                        <span class="info-box-icon" style="background: red;">
                            <i class="fas fa-times-circle" style="font-size: 44px; color: white;"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>Rejected</strong></span>
                            <div style="font-size: 12px; color: #666; margin-top: -5px; margin-bottom: 5px;">
                                (Due to HC Criteria)
                            </div>
                            <div style="font-size: 14px; color: #000;">
                                <strong>Tranche 1:</strong>
                                <a   style="font-weight: 400;" id="rej1b3" target="_blank"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loader = document.getElementById('loaderhcAss10');
        const container = document.getElementById('bat-container');

        loader.style.display = 'block';

        fetch('/get-Data-Batch3')
            .then(response => response.json())
            .then(data => {
                loader.style.display = 'none';
                container.style.display = 'block';

                // Update the HTML with the data received from the server
                document.getElementById('deb1b3').textContent = new Intl.NumberFormat().format(data.deb1b3);
                document.getElementById('cr1b3').textContent = new Intl.NumberFormat().format(data.cr1b3);
                document.getElementById('rej1b3').textContent = new Intl.NumberFormat().format(data.rej1b3);
            })
            .catch(error => {
                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                console.error('Error fetching batch 3 data:', error);
            });
    });
</script>



            <div class="card rounded-0 top mt-5"
            style=" margin-left:160px; margin-bottom:20px; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
            <div class="card-body">
                    <div class="row no-gutters mx-0">
                        <div class="col-md-2 col-lg-2 col-sm-2">
                        </div>
                        <div class="col-md-8 col-lg-8 col-sm-8">
                            <div class="">
                                <div class="card"
                                    style="background-color: #FFFFFFFF; padding: 20px; border-radius: 8px;
                              box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);">
                                    <h4 class="text-center"
                                        style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                        <b> PWD's REGISTRATION / DATA UPDATION DRIVE </b>
                                    </h4>
                                    <a href="/director/disteh/processreport" class="btn btn-primary">DAB/TAB
                                        Stats</a>
                                </div>

                                <h5 class="text-center mt-5 mb-5 text-uppercase" style="color: black">
                                    Inauguration by Honorable <b>Minister Sohail Shaukat Butt</b>
                                    <br>
                                    (02-05-24)
                                </h5>
                            </div>
                        </div>

                        <div class="info-box-container">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-user"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">PWD’s Registration</span>
                                    <div>
                                        <strong>
                                            <a href="#">
                                                {{ number_format($pwdsignin[0]->signup_pwd) }}
                                            </a>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-users"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Update Request</span>
                                    <div>
                                        <strong>
                                            @php
                                                $upbasic = $pwd[0]->update_pwd1;
                                                $updd = $pwd[0]->update_pwd2;
                                                $updatereq = $upbasic + $updd;
                                            @endphp
                                            <a href="#">
                                                {{ number_format($updatereq) }}
                                            </a>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-chart-line"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Certified PWD`s</span>
                                    <div>
                                        <strong>
                                            <a href="#">
                                                {{ number_format($pwdcertified[0]->certified_pwd) }}
                                            </a>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 p-2" style="display: flex; justify-content: center;">
                            <div class="info-box" style="
                                display: flex;
                                align-items: center;
                                background-color: #f4f6f9;
                                border-radius: 10px;
                                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                padding: 15px;
                                width: 100%;
                                max-width: 400px;
                                text-align: center;
                                position: relative;">

                                <!-- First Column: Icon -->
                                <span class="info-box-icon bg-primary" style="
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    width: 60px;
                                    height: 60px;
                                    border-radius: 50%;
                                    margin-right: 15px;
                                    color: white;">
                                    <i class="fas fa-solid fa-square-check"></i>
                                </span>

                                <!-- Second Column: Content -->
                                <div class="info-box-content" style="padding: 0; flex: 1;">
                                    <span class="info-box-text" style="
                                        font-size: 16px;
                                        color: #333;
                                        line-height: 1.5;">
                                        <strong>DD (Update Request)</strong>
                                    </span>
                                    <div style="font-size: 16px; margin-top: 5px; color: black;">
                                        <div class="row" style="margin-left: 0;">
                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                T: <strong><a href="#" style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddtotal_pwd) }}</a></strong>
                                            </div>
                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                A: <strong><a href="#" style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddapproved_pwd) }}</a></strong>
                                            </div>
                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                R: <strong><a href="#" style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddrejected_pwd) }}</a></strong>
                                            </div>
                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                P: <strong><a href="#" style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddpending_pwd) }}</a></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Third Column: Legend -->
                                <div style="
                                    font-size: 13px;
                                    margin-left: 15px;
                                    margin-top: 15px;
                                    text-align: left;
                                    display: flex;
                                    flex-direction: column;
                                    justify-content: center;">
                                    <div style="color: #333">T: Total</div>
                                    <div style="color: #333">A: Accepted</div>
                                    <div style="color: #333">R: Rejected</div>
                                    <div style="color: #333">P: Pending</div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        @endif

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
@endsection
