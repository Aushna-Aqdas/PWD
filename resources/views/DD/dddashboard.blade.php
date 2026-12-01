@extends('frontside.layouts.app')
@php
    $trancheUrl = function ($mode, $batch, $tranche, $startDate = null) {
        $parameters = ['mode' => $mode, 'batch' => $batch, 't' => $tranche];
        if ($startDate !== null) {
            $parameters['start_date'] = $startDate;
        }
        return route('dd.hc.tranche', $parameters);
    };
@endphp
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

        /* ===== Tranche card (current + expandable) ===== */
        .tr-card {
            border: 2px solid #1c2b38;
            background: linear-gradient(180deg, #f7f9fb, #eef2f5);
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,.15);
            margin-left: 160px;
            margin-bottom: 25px;
        }
        @media only screen and (max-width : 700px) {
            .tr-card {
                margin-left: 0 !important;
            }
        }
        .tr-card .tr-head {
            background: #0e3e66;
            color: #fff;
            border-radius: 10px 10px 0 0;
            padding: 14px 20px;
            font-family: Arial, sans-serif;
            text-transform: uppercase;
            font-weight: 700;
            text-align: center;
            letter-spacing: .3px;
        }
        .tr-current-label {
            font-size: 12px;
            color: #5a6b78;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 2px;
        }
        .tr-current-number {
            font-size: 20px;
            font-weight: 700;
            color: #0e3e66;
        }
        .tr-stat-box {
            border-radius: .3rem;
            box-shadow: 0 0 1px rgba(0,0,0,.15), 0 1px 3px rgba(0,0,0,.15);
            background: #fff;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 78px;
        }
        .tr-stat-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
        }
        .tr-stat-label {
            font-size: 12px;
            font-weight: 700;
            color: #333;
            margin-bottom: 2px;
        }
        .tr-stat-value {
            font-size: 17px;
            font-weight: 700;
            color: #111;
        }
        .tr-expand-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            user-select: none;
            padding: 10px 16px;
            margin-top: 14px;
            border: 1px solid #cfd8e0;
            border-radius: 8px;
            background: #fff;
            font-size: 13px;
            font-weight: 600;
            color: #0e3e66;
        }
        .tr-expand-toggle i, .tr-expand-toggle .bi {
            transition: transform .2s ease;
        }
        .tr-expand-toggle.open i, .tr-expand-toggle.open .bi {
            transform: rotate(180deg);
        }
        .tr-expand-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s ease;
        }
        .tr-expand-body.open {
            max-height: 2000px;
        }
        .tr-table-wrap {
            margin-top: 10px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }
        .tr-table-wrap table {
            margin-bottom: 0;
            font-size: 13px;
        }
        .tr-table-wrap thead {
            background: #0e3e66;
            color: #fff;
        }
        .tr-table-wrap tbody tr.tr-row-current {
            background: #fff3cd;
            font-weight: 700;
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
                    grid-template-columns: repeat(3, 1fr);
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
                        <a href="/cmp">
                            <div style="text-align: center;"> <button class="icon-btn icon-btn--red" type="button"
                                    style="border: none;"> <span class="icon-btn__back"></span> <span
                                        class="icon-btn__front"> <img class="icon-btn__icon" width="100px" height="auto"
                                            src="{{ asset('assets/dheerani/lo.png') }}" alt="Icon"> </span> </button>
                                <span class="icon-btn__title card p-2"
                                    style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; solid #1f2d3d;">
                                    Dhee Rani<br> Programme</span>
                            </div>
                        </a>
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
                        <!-- 3% job quota -->
                       <a href="{{ route('DD.jobquota.dashboard') }}">
                            <div style="text-align: center;">
                                <button class="icon-btn icon-btn--green" type="button" style="border: none;">
                                    <span class="icon-btn__back"></span>
                                    <span class="icon-btn__front">
                                        <img class="icon-btn__icon" width="100px" src="{{ asset('images/CRPDLOGO.png') }}" alt="Icon">
                                    </span>
                                </button>
                                <span class="icon-btn__title card p-2"
                                    style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; solid #1f3d33;">3% Job Quota
                                </span>
                            </div>
                        </a>
                        <!-- Button 5 - CCRS -->
                        <a href="/ccrs/dashboard">
                            <div style="text-align: center;">
                                <button class="icon-btn icon-btn--purple" type="button" style="border: none;">
                                    <span class="icon-btn__back"></span>
                                    <span class="icon-btn__front">
                                        <svg class="icon-btn__icon" width="100px" height="54px" viewBox="0 0 100 60"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="30" cy="12" r="8" fill="#fff" opacity="0.9" />
                                            <path d="M18 35 Q30 25 42 35 L40 55 H20 Z" fill="#fff" opacity="0.9" />
                                            <rect x="50" y="20" width="35" height="28" rx="3" fill="#fff"
                                                opacity="0.85" />
                                            <line x1="67" y1="20" x2="67" y2="48"
                                                stroke="#a78bfa" stroke-width="2" />
                                            <line x1="55" y1="28" x2="65" y2="28"
                                                stroke="#a78bfa" stroke-width="1.5" />
                                            <line x1="55" y1="34" x2="65" y2="34"
                                                stroke="#a78bfa" stroke-width="1.5" />
                                            <line x1="55" y1="40" x2="65" y2="40"
                                                stroke="#a78bfa" stroke-width="1.5" />
                                            <line x1="69" y1="28" x2="80" y2="28"
                                                stroke="#a78bfa" stroke-width="1.5" />
                                            <line x1="69" y1="34" x2="80" y2="34"
                                                stroke="#a78bfa" stroke-width="1.5" />
                                            <line x1="69" y1="40" x2="80" y2="40"
                                                stroke="#a78bfa" stroke-width="1.5" />
                                            <!-- Arrow (refer/redirect) -->
                                            <path d="M28 38 L28 50" stroke="#7c3aed" stroke-width="2"
                                                stroke-dasharray="3,2" />
                                            <polygon points="24,48 28,56 32,48" fill="#7c3aed" opacity="0.7" />
                                        </svg>
                                    </span>
                                </button>
                                <span class="icon-btn__title card p-2"
                                    style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; solid #1f2d3d;">
                                    CCRS
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <script>
                function trToggle(el, bodyId) {
                    el.classList.toggle('open');
                    var body = document.getElementById(bodyId);
                    if (body) {
                        body.classList.toggle('open');
                    }
                }

                // Auto-fill any element whose id matches an API key (cr3b1, deb7b2, etc.)
                function fillDashboardFromApi(data) {
                    if (!data || typeof data !== 'object') return;
                    Object.keys(data).forEach(function(key) {
                        var el = document.getElementById(key);
                        if (!el) return;
                        var val = data[key];
                        if (val === null || val === undefined) return;
                        el.textContent = new Intl.NumberFormat().format(val);
                    });
                }
            </script>

            {{-- HC Transaction Batch 1 --}}
            <div>
                <div id="loaderhcAssB1" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div id="batch2-container" style="display: none;">
                    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss">
                        <div class="tr-head">
                            Transaction Batch 1 (40,000)
                        </div>
                        <div class="card-body" style="padding: 1.5rem 2rem;">

                            <!-- CURRENT TRANCHE SUMMARY -->
                            <div class="row mb-2">
                                <div class="col-12 text-center mb-3">
                                    <div class="tr-current-label">Currently Processing</div>
                                    <div class="tr-current-number" id="b1-current-label">Tranche 9</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#28a745;">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Successful TopUP</div>
                                            <div class="tr-stat-value"><a id="topup-curr-b1" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('topup', '1', 9, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#fd7e14;">
                                            <i class="fas fa-arrow-up"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Debit</div>
                                            <div class="tr-stat-value"><a id="debit-curr-b1" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('debit', '1', 9, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#dc3545;">
                                            <i class="fas fa-times-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                            <div class="tr-stat-value"><a id="rej-curr-b1" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('rejected', '1', 9) }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- EXPAND TOGGLE -->
                            <div class="tr-expand-toggle" onclick="trToggle(this,'b1-expand')">
                                <span>ALL Tranches</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="tr-expand-body" id="b1-expand">
                                <div class="tr-table-wrap">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tranche</th>
                                                <th>Successful TopUP</th>
                                                <th>Debit</th>
                                                <th>Rejected</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Tranche 1</td>
                                                <td><a id="cr1b1" href="{{ route('dd.crtr1b1') }}" target="_blank"></a></td>
                                                <td><a id="batch1" href="{{ $trancheUrl('debit', '1', 1) }}" target="_blank"></a></td>
                                                <td>0</td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 2</td>
                                                <td><a id="cr2b1" href="{{ $trancheUrl('topup', '1', 2, '2025-01-01') }}" target="_blank"></a></td>
                                                <td><a id="deb2b1" href="{{ $trancheUrl('debit', '1', 2, '2025-01-01') }}" target="_blank"></a></td>
                                                <td><a id="rej2b1" href="{{ $trancheUrl('rejected', '1', 2) }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a id="cr3b1" href="{{ $trancheUrl('topup', '1', 3, '2025-03-24') }}" target="_blank"></a></td>
                                                <td><a id="deb3b1" href="{{ $trancheUrl('debit', '1', 3, '2025-03-24') }}" target="_blank"></a></td>
                                                <td><a id="rej3b1" href="{{ $trancheUrl('rejected', '1', 3) }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 4</td>
                                                <td><a id="cr4b1" href="{{ $trancheUrl('topup', '1', 4, '2025-05-15') }}" target="_blank"></a></td>
                                                <td><a id="deb4b1" href="{{ $trancheUrl('debit', '1', 4, '2025-05-15') }}" target="_blank"></a></td>
                                                <td><a id="rej4b1" href="{{ $trancheUrl('rejected', '1', 4) }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 5</td>
                                                <td><a id="cr5b1" href="{{ $trancheUrl('topup', '1', 5, '2025-10-09') }}" target="_blank"></a></td>
                                                <td><a id="deb5b1" href="{{ $trancheUrl('debit', '1', 5, '2025-10-09') }}" target="_blank"></a></td>
                                                <td><a id="rej5b1" href="{{ $trancheUrl('rejected', '1', 5) }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 6</td>
                                                <td><a id="cr6b1" href="{{ $trancheUrl('topup', '1', 6, '2026-01-01') }}" target="_blank"></a></td>
                                                <td><a id="deb6b1" href="{{ $trancheUrl('debit', '1', 6, '2026-01-01') }}" target="_blank"></a></td>
                                                <td><a id="rej6b1" href="{{ $trancheUrl('rejected', '1', 6) }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 7</td>
                                                <td><a id="cr7b1" href="{{ $trancheUrl('topup', '1', 7, '2026-04-28') }}" target="_blank"></a></td>
                                                <td><a id="deb7b1" href="{{ $trancheUrl('debit', '1', 7, '2026-04-28') }}" target="_blank"></a></td>
                                                <td><a id="rej7b1" href="{{ $trancheUrl('rejected', '1', 7) }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 8</td>
                                                <td><a id="cr8b1" href="{{ $trancheUrl('topup', '1', 8, '2026-06-18') }}" target="_blank"></a></td>
                                                <td><a id="deb8b1" href="{{ $trancheUrl('debit', '1', 8, '2026-06-18') }}" target="_blank"></a></td>
                                                <td><a id="rej8b1" href="{{ $trancheUrl('rejected', '1', 8) }}" target="_blank"></a></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 9 (current)</td>
                                                <td><a id="cr9b1-dup" href="{{ $trancheUrl('topup', '1', 9, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="deb9b1-dup" href="{{ $trancheUrl('debit', '1', 9, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="rej9b1-dup" href="{{ $trancheUrl('rejected', '1', 9) }}" target="_blank"></a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const loader = document.getElementById('loaderhcAssB1');
                        const container = document.getElementById('batch2-container');

                        loader.style.display = 'block';

                        fetch('/get-batch2-data')
                            .then(response => response.json())
                            .then(data => {
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                fillDashboardFromApi(data);

                                const cr9 = Number(data.cr9b1 || 0);
                                const deb9 = Number(data.deb9b1 || 0);
                                const rej9 = Number(data.rej9b1 || 0);

                                const topupCurr = document.getElementById('topup-curr-b1');
                                if (topupCurr) topupCurr.textContent = new Intl.NumberFormat().format(cr9);
                                const debCurr = document.getElementById('debit-curr-b1');
                                if (debCurr) debCurr.textContent = new Intl.NumberFormat().format(deb9);
                                const rejCurr = document.getElementById('rej-curr-b1');
                                if (rejCurr) rejCurr.textContent = new Intl.NumberFormat().format(rej9);
                                const cr9Dup = document.getElementById('cr9b1-dup');
                                if (cr9Dup) cr9Dup.textContent = new Intl.NumberFormat().format(cr9);
                                const deb9Dup = document.getElementById('deb9b1-dup');
                                if (deb9Dup) deb9Dup.textContent = new Intl.NumberFormat().format(deb9);
                                const rej9Dup = document.getElementById('rej9b1-dup');
                                if (rej9Dup) rej9Dup.textContent = new Intl.NumberFormat().format(rej9);
                            })
                            .catch(error => {
                                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                                console.error('Error fetching batch 1 data:', error);
                            });
                    });
                </script>
            </div>

            {{-- HC Transaction Batch 2 --}}
            <div>
                <div id="loaderhcAssB2" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div id="batch3-container" style="display: none;">
                    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss">
                        <div class="tr-head">
                            Transaction Batch 2 (25,000)
                        </div>
                        <div class="card-body" style="padding: 1.5rem 2rem;">

                            <!-- CURRENT TRANCHE SUMMARY -->
                            <div class="row mb-2">
                                <div class="col-12 text-center mb-3">
                                    <div class="tr-current-label">Currently Processing</div>
                                    <div class="tr-current-number">Tranche 8</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#28a745;">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Successful TopUP</div>
                                            <div class="tr-stat-value"><a id="topup-curr-b2" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('topup', '2', 8, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#fd7e14;">
                                            <i class="fas fa-arrow-up"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Debit</div>
                                            <div class="tr-stat-value"><a id="debit-curr-b2" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('debit', '2', 8, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#dc3545;">
                                            <i class="fas fa-times-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                            <div class="tr-stat-value"><a id="rej-curr-b2" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('rejected', '2', 8) }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- EXPAND TOGGLE -->
                            <div class="tr-expand-toggle" onclick="trToggle(this,'b2-expand')">
                                <span>ALL Tranches</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="tr-expand-body" id="b2-expand">
                                <div class="tr-table-wrap">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tranche</th>
                                                <th>Successful TopUP</th>
                                                <th>Debit</th>
                                                <th>Rejected</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Tranche 1</td>
                                                <td><a href="{{ $trancheUrl('topup', '2', 1) }}" id="cr1b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '2', 1) }}" id="batch2" target="_blank"></a></td>
                                                <td>0</td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 2</td>
                                                <td><a href="{{ $trancheUrl('topup', '2', 2, '2025-03-28') }}" id="cr2b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '2', 2, '2025-03-28') }}" id="deb2b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '2', 2) }}" id="rej2b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a href="{{ $trancheUrl('topup', '2', 3, '2025-05-19') }}" id="cr3b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '2', 3, '2025-05-19') }}" id="deb3b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '2', 3) }}" id="rej3b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 4</td>
                                                <td><a href="{{ $trancheUrl('topup', '2', 4, '2025-10-09') }}" id="cr4b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '2', 4, '2025-10-09') }}" id="deb4b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '2', 4) }}" id="rej4b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 5</td>
                                                <td><a href="{{ $trancheUrl('topup', '2', 5, '2026-01-01') }}" id="cr5b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '2', 5, '2026-01-01') }}" id="deb5b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '2', 5) }}" id="rej5b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 6</td>
                                                <td><a href="{{ $trancheUrl('topup', '2', 6, '2026-04-28') }}" id="cr6b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '2', 6, '2026-04-28') }}" id="deb6b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '2', 6) }}" id="rej6b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 7</td>
                                                <td><a href="{{ $trancheUrl('topup', '2', 7, '2026-06-18') }}" id="cr7b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '2', 7, '2026-06-18') }}" id="deb7b2" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '2', 7) }}" id="rej7b2" target="_blank"></a></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 8 (current)</td>
                                                <td><a id="cr8b2-dup" href="{{ $trancheUrl('topup', '2', 8, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="deb8b2-dup" href="{{ $trancheUrl('debit', '2', 8, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="rej8b2-dup" href="{{ $trancheUrl('rejected', '2', 8) }}" target="_blank"></a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const loader = document.getElementById('loaderhcAssB2');
                        const container = document.getElementById('batch3-container');

                        loader.style.display = 'block';

                        fetch('/get-Batch3-Data')
                            .then(response => response.json())
                            .then(data => {
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                fillDashboardFromApi(data);

                                const cr8 = Number(data.cr8b2 || 0);
                                const deb8 = Number(data.deb8b2 || 0);
                                const rej8 = Number(data.rej8b2 || 0);

                                const topupCurr = document.getElementById('topup-curr-b2');
                                if (topupCurr) topupCurr.textContent = new Intl.NumberFormat().format(cr8);
                                const debCurr = document.getElementById('debit-curr-b2');
                                if (debCurr) debCurr.textContent = new Intl.NumberFormat().format(deb8);
                                const rejCurr = document.getElementById('rej-curr-b2');
                                if (rejCurr) rejCurr.textContent = new Intl.NumberFormat().format(rej8);
                                const cr8Dup = document.getElementById('cr8b2-dup');
                                if (cr8Dup) cr8Dup.textContent = new Intl.NumberFormat().format(cr8);
                                const deb8Dup = document.getElementById('deb8b2-dup');
                                if (deb8Dup) deb8Dup.textContent = new Intl.NumberFormat().format(deb8);
                                const rej8Dup = document.getElementById('rej8b2-dup');
                                if (rej8Dup) rej8Dup.textContent = new Intl.NumberFormat().format(rej8);
                            })
                            .catch(error => {
                                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                                console.error('Error fetching batch 2 data:', error);
                            });
                    });
                </script>
            </div>

            {{-- HC Transaction Batch 3-A --}}
            <div>
                <div id="loaderhcAssB3" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div id="bat-container" style="display: none;">
                    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss">
                        <div class="tr-head">
                            Transaction Batch 3-A (20,000)
                        </div>
                        <div class="card-body" style="padding: 1.5rem 2rem;">

                            <!-- CURRENT TRANCHE SUMMARY -->
                            <div class="row mb-2">
                                <div class="col-12 text-center mb-3">
                                    <div class="tr-current-label">Currently Processing</div>
                                    <div class="tr-current-number">Tranche 5</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#28a745;">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Successful TopUP</div>
                                            <div class="tr-stat-value"><a id="topup-curr-b3" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('topup', '3A', 5, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#fd7e14;">
                                            <i class="fas fa-arrow-up"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Debit</div>
                                            <div class="tr-stat-value"><a id="debit-curr-b3" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('debit', '3A', 5, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#dc3545;">
                                            <i class="fas fa-times-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                            <div class="tr-stat-value"><a id="rej-curr-b3" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('rejected', '3A', 5) }}" target="_blank">0</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- EXPAND TOGGLE -->
                            <div class="tr-expand-toggle" onclick="trToggle(this,'b3-expand')">
                                <span>ALL Tranches</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="tr-expand-body" id="b3-expand">
                                <div class="tr-table-wrap">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tranche</th>
                                                <th>Successful TopUP</th>
                                                <th>Debit</th>
                                                <th>Rejected</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Tranche 1</td>
                                                <td><a href="{{ $trancheUrl('topup', '3A', 1, '2024-10-07') }}" id="cr1b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '3A', 1, '2024-09-30') }}" id="deb1b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '3A', 1) }}" id="rej1b3" target="_blank">0</a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 2</td>
                                                <td><a href="{{ $trancheUrl('topup', '3A', 2, '2026-01-01') }}" id="cr2b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '3A', 2, '2026-01-01') }}" id="deb2b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '3A', 2) }}" id="rej2b3" target="_blank">0</a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a href="{{ $trancheUrl('topup', '3A', 3, '2026-04-28') }}" id="cr3b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '3A', 3, '2026-04-28') }}" id="deb3b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '3A', 3) }}" id="rej3b3" target="_blank">0</a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 4</td>
                                                <td><a href="{{ $trancheUrl('topup', '3A', 4, '2026-06-18') }}" id="cr4b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '3A', 4, '2026-06-18') }}" id="deb4b3" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '3A', 4) }}" id="rej4b3" target="_blank">0</a></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 5 (current)</td>
                                                <td><a id="cr5b3-dup" href="{{ $trancheUrl('topup', '3A', 5, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="deb5b3-dup" href="{{ $trancheUrl('debit', '3A', 5, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="rej5b3-dup" href="{{ $trancheUrl('rejected', '3A', 5) }}" target="_blank">0</a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const loader = document.getElementById('loaderhcAssB3');
                        const container = document.getElementById('bat-container');

                        loader.style.display = 'block';

                        fetch('/get-Data-Batch3')
                            .then(response => response.json())
                            .then(data => {
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                fillDashboardFromApi(data);

                                const cr5 = Number(data.cr5b3 || 0);
                                const deb5 = Number(data.deb5b3 || 0);
                                const rej5 = Number(data.rej5b3 || 0);

                                const topupCurr = document.getElementById('topup-curr-b3');
                                if (topupCurr) topupCurr.textContent = new Intl.NumberFormat().format(cr5);
                                const debCurr = document.getElementById('debit-curr-b3');
                                if (debCurr) debCurr.textContent = new Intl.NumberFormat().format(deb5);
                                const rejCurr = document.getElementById('rej-curr-b3');
                                if (rejCurr) rejCurr.textContent = new Intl.NumberFormat().format(rej5);
                                const cr5Dup = document.getElementById('cr5b3-dup');
                                if (cr5Dup) cr5Dup.textContent = new Intl.NumberFormat().format(cr5);
                                const deb5Dup = document.getElementById('deb5b3-dup');
                                if (deb5Dup) deb5Dup.textContent = new Intl.NumberFormat().format(deb5);
                                const rej5Dup = document.getElementById('rej5b3-dup');
                                if (rej5Dup) rej5Dup.textContent = new Intl.NumberFormat().format(rej5);
                            })
                            .catch(error => {
                                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                                console.error('Error fetching batch 3 data:', error);
                            });
                    });
                </script>
            </div>

            {{-- HC Transaction Batch 3-B --}}
            <div>
                <div id="loaderhcAssB4" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div id="batB-containerB" style="display: none;">
                    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss">
                        <div class="tr-head">
                            Transaction Batch 3-B (15,000)
                        </div>
                        <div class="card-body" style="padding: 1.5rem 2rem;">

                            <!-- CURRENT TRANCHE SUMMARY -->
                            <div class="row mb-2">
                                <div class="col-12 text-center mb-3">
                                    <div class="tr-current-label">Currently Processing</div>
                                    <div class="tr-current-number">Tranche 4</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#28a745;">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Successful TopUP</div>
                                            <div class="tr-stat-value"><a id="topup-curr-b3B" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('topup', '3B', 4, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#fd7e14;">
                                            <i class="fas fa-arrow-up"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Debit</div>
                                            <div class="tr-stat-value"><a id="debit-curr-b3B" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('debit', '3B', 4, '2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 col-sm-6 p-2">
                                    <div class="tr-stat-box">
                                        <span class="tr-stat-icon" style="background:#dc3545;">
                                            <i class="fas fa-times-circle"></i>
                                        </span>
                                        <div>
                                            <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                            <div class="tr-stat-value"><a id="rej-curr-b3B" style="color:inherit; text-decoration:none;" href="{{ $trancheUrl('rejected', '3B', 4) }}" target="_blank">0</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- EXPAND TOGGLE -->
                            <div class="tr-expand-toggle" onclick="trToggle(this,'b3B-expand')">
                                <span>ALL Tranches</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="tr-expand-body" id="b3B-expand">
                                <div class="tr-table-wrap">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tranche</th>
                                                <th>Successful TopUP</th>
                                                <th>Debit</th>
                                                <th>Rejected</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Tranche 1</td>
                                                <td><a href="{{ $trancheUrl('topup', '3B', 1, '2025-01-01') }}" id="cr1b3B" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '3B', 1, '2026-01-01') }}" id="deb1b3B" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '3B', 1) }}" id="rej1b3B" target="_blank">0</a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 2</td>
                                                <td><a href="{{ $trancheUrl('topup', '3B', 2, '2025-04-28') }}" id="cr2b3B" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '3B', 2, '2026-04-28') }}" id="deb2b3B" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '3B', 2) }}" id="rej2b3B" target="_blank">0</a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a href="{{ $trancheUrl('topup', '3B', 3, '2026-01-11') }}" id="cr3b3B" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('debit', '3B', 3, '2026-01-11') }}" id="deb3b3B" target="_blank"></a></td>
                                                <td><a href="{{ $trancheUrl('rejected', '3B', 3) }}" id="rej3b3B" target="_blank">0</a></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 4 (current)</td>
                                                <td><a id="cr4b3B-dup" href="{{ $trancheUrl('topup', '3B', 4, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="deb4b3B-dup" href="{{ $trancheUrl('debit', '3B', 4, '2026-09-01') }}" target="_blank"></a></td>
                                                <td><a id="rej4b3B-dup" href="{{ $trancheUrl('rejected', '3B', 4) }}" target="_blank">0</a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const loader = document.getElementById('loaderhcAssB4');
                        const container = document.getElementById('batB-containerB');

                        loader.style.display = 'block';

                        fetch('/getB-DataB-Batch3B')
                            .then(response => response.json())
                            .then(data => {
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                fillDashboardFromApi(data);

                                const cr4 = Number(data.cr4b3B || 0);
                                const deb4 = Number(data.deb4b3B || 0);
                                const rej4 = Number(data.rej4b3B || 0);

                                const topupCurr = document.getElementById('topup-curr-b3B');
                                if (topupCurr) topupCurr.textContent = new Intl.NumberFormat().format(cr4);
                                const debCurr = document.getElementById('debit-curr-b3B');
                                if (debCurr) debCurr.textContent = new Intl.NumberFormat().format(deb4);
                                const rejCurr = document.getElementById('rej-curr-b3B');
                                if (rejCurr) rejCurr.textContent = new Intl.NumberFormat().format(rej4);
                                const cr4Dup = document.getElementById('cr4b3B-dup');
                                if (cr4Dup) cr4Dup.textContent = new Intl.NumberFormat().format(cr4);
                                const deb4Dup = document.getElementById('deb4b3B-dup');
                                if (deb4Dup) deb4Dup.textContent = new Intl.NumberFormat().format(deb4);
                                const rej4Dup = document.getElementById('rej4b3B-dup');
                                if (rej4Dup) rej4Dup.textContent = new Intl.NumberFormat().format(rej4);
                            })
                            .catch(error => {
                                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                                console.error('Error fetching batch 3-B data:', error);
                            });
                    });
                </script>
            </div>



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
                                                    <a href="/director/disteh/processreport"
                                                        class="btn btn-primary">DAB/TAB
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
                                            <div class="info-box"
                                                style="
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
                                                <span class="info-box-icon bg-primary"
                                                    style="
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
                                                    <span class="info-box-text"
                                                        style="
                                        font-size: 16px;
                                        color: #333;
                                        line-height: 1.5;">
                                                        <strong>DD (Update Request)</strong>
                                                    </span>
                                                    <div style="font-size: 16px; margin-top: 5px; color: black;">
                                                        <div class="row" style="margin-left: 0;">
                                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                                T: <strong><a href="#"
                                                                        style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddtotal_pwd) }}</a></strong>
                                                            </div>
                                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                                A: <strong><a href="#"
                                                                        style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddapproved_pwd) }}</a></strong>
                                                            </div>
                                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                                R: <strong><a href="#"
                                                                        style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddrejected_pwd) }}</a></strong>
                                                            </div>
                                                            <div class="col-6" style="text-align: left; padding: 5px;">
                                                                P: <strong><a href="#"
                                                                        style="text-decoration: none; color: #007bff;">{{ number_format($pwd[0]->ddpending_pwd) }}</a></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Third Column: Legend -->
                                                <div
                                                    style="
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
