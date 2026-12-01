
@extends('division.app')

@php
    $routeName = request()->route()->getName();
@endphp

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Pass the route name from Blade to JS
        let currentRoute = "{{ $routeName }}";

        // ✅ Check: if inside iframe AND route is divisiondashboard
        if (window.self !== window.top && currentRoute === "divisiondashboard") {
            let sidebar = document.querySelector(".sidbarContainer");
            let navbar = document.querySelector("nav.navbar");

            if (sidebar) sidebar.style.display = "none";
            if (navbar) navbar.style.display = "none";
        }
    });
</script>

<script>
    function sendHeight() {
        setTimeout(() => {
            const height = document.documentElement.scrollHeight;
            window.parent.postMessage({
                iframeHeight: height
            }, "https://dpmis.punjab.gov.pk/");
        }, 100);
    }

    window.onload = sendHeight;
    window.onresize = sendHeight;
    setInterval(sendHeight, 500);
</script>

@section('style')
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

        .info-box {
            height: auto;
            min-height: 120px;
        }

        .info-box-text {
            font: 12px;
            margin-bottom: 0;
        }

        .info-box {
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.2);
            border-radius: 0.25rem;
            background-color: #fff;
            display: -ms-flexbox;
            display: flex;
            margin-bottom: 1rem;
            min-height: 80px;
            padding: .5rem;
            position: relative;
            width: 100%;
        }

        .info-box .progress {
            background-color: rgba(0, 0, 0, 0.125);
            height: 2px;
            margin: 5px 0;
        }

        .info-box .progress .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box-icon {
            border-radius: 0.25rem;
            -ms-flex-align: center;
            align-items: center;
            display: -ms-flexbox;
            display: flex;
            font-size: 1.875rem;
            -ms-flex-pack: center;
            justify-content: center;
            text-align: center;
            width: 70px;
        }

        .info-box .info-box-icon>img {
            max-width: 100%;
        }

        .info-box .info-box-content {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-direction: column;
            flex-direction: column;
            -ms-flex-pack: start;
            justify-content: flex-start;
            line-height: 1.8;
            -ms-flex: 1;
            flex: 1;
            padding: 0 10px;
            overflow: visible;
        }

        .info-box .info-box-number {
            display: block;
            margin-top: .25rem;
            font-weight: 400;
        }

        .info-box .progress-description,
        .info-box .info-box-text {
            display: block;
            overflow: visible;
            white-space: normal;
        }

        .info-box .info-box .bg-primary,
        .info-box .info-box .bg-gradient-primary {
            color: #fff;
        }

        .info-box .info-box .bg-primary .progress-bar,
        .info-box .info-box .bg-gradient-primary .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-secondary,
        .info-box .info-box .bg-gradient-secondary {
            color: #fff;
        }

        .info-box .info-box .bg-secondary .progress-bar,
        .info-box .info-box .bg-gradient-secondary .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-success,
        .info-box .info-box .bg-gradient-success {
            color: #fff;
        }

        .info-box .info-box .bg-success .progress-bar,
        .info-box .info-box .bg-gradient-success .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-info,
        .info-box .info-box .bg-gradient-info {
            color: #fff;
        }

        .info-box .info-box .bg-info .progress-bar,
        .info-box .info-box .bg-gradient-info .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-warning,
        .info-box .info-box .bg-gradient-warning {
            color: #1f2d3d;
        }

        .info-box .info-box .bg-warning .progress-bar,
        .info-box .info-box .bg-gradient-warning .progress-bar {
            background-color: #1f2d3d;
        }

        .info-box .info-box .bg-danger,
        .info-box .info-box .bg-gradient-danger {
            color: #fff;
        }

        .info-box .info-box .bg-danger .progress-bar,
        .info-box .info-box .bg-gradient-danger .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-light,
        .info-box .info-box .bg-gradient-light {
            color: #1f2d3d;
        }

        .info-box .info-box .bg-light .progress-bar,
        .info-box .info-box .bg-gradient-light .progress-bar {
            background-color: #1f2d3d;
        }

        .info-box .info-box .bg-dark,
        .info-box .info-box .bg-gradient-dark {
            color: #fff;
        }

        .info-box .info-box .bg-dark .progress-bar,
        .info-box .info-box .bg-gradient-dark .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box-more {
            display: block;
        }

        .info-box .progress-description {
            margin: 0;
        }
    </style>
    <style>
         html, body {
            margin: 0;
            padding: 0;
            background-color: #8da7fe; 
            height: 100%;  
        }
        .processing {
            display: none;
            margin-left: 10px;
        }

        .processing.active {
            display: inline-block;
        }

        .loader {
            border: 4px solid #f3f3f3;
            border-radius: 50%;
            border-top: 4px solid #3498db;
            width: 14px;
            height: 14px;
            animation: spin 1s linear infinite;
            display: inline-block;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        #sloader,
        #sloader1,
        #sloader2,
        #sloader3,
        #sloader4,
        #sloader5 {
            border: 12px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid rgb(0, 145, 255);
            width: 60px;
            height: 60px;
            animation: spin 2s linear infinite;
            display: none;
            margin: auto;
        }

        #loader,
        #loader2,
        #loader3,
        #loader4,
        #loader5,
        #loader6,
        #loader7,
        #loader8,
        #loader9,
        #loader10,
        #loader11,
        #loader12,
        #loader121,
        #loaderhc10 {
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid rgb(0, 145, 255);
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            display: none;
            margin: auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* ===== Tranche card (current + expandable) ===== */
        .tr-card {
            border: 2px solid #1c2b38;
            background: linear-gradient(180deg, #f7f9fb, #eef2f5);
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,.15);
            margin-right: -150px;
            margin-bottom: 25px;
        }
        @media only screen and (max-width : 700px) {
            .tr-card {
                margin-right: 0 !important;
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
@php
    $dhc = fn ($mode, $batch, $t, $s) => route('division.hc.tranche', [
        'mode' => $mode, 'batch' => $batch, 't' => $t, 'start_date' => $s,
    ]);
@endphp
    @if (Route::has('login'))
        @auth
            @if (auth()->user()->hasrole('divisionaldirector'))
                <div class="container">

                    {{-- hc --}}
                    <div>
                        <div id="loaderhc10"></div>
                        <div class="card rounded-0 top mt-5" id="driveframehc"
                            style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f; display:none;">
                            <div class="card-body" style="padding: 2.5rem;">
                                <div class="row no-gutters mx-0">
                                    <div class="col-md-2 col-lg-2 col-sm-2">
                                        <a href="{{ url('/alldivision') }}" class="btn btn-primary"  target="_blank">
                                        Hc Distributed 
                                    </a>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-sm-8">
                                        <div class="">
                                            <div class="card"
                                                style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; 
                                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                                <h4 class="text-center"
                                                    style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                                    <b> Himmat Card Data Finalization from Field </b>
                                                </h4>
                                            </div>

                                            <h5 class="text-center mt-5 mb-5 text-uppercase" id="drivebox1totalhc"
                                                style="display: none;">
                                                Total <b>Short-listed</b> PWD`s
                                                <br>
                                                (<a style="#" id="drivebox1valuetotalhc">
                                                </a>)
                                            </h5>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-2 col-lg-2 col-sm-2">
                                        <a href="/director/himmatcardverificationstats"
                                            style= "margin-left:70px; margin-top:125px;" class="btn btn-primary">DAB/TAB
                                            Stats</a>
                                    </div> --}}
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <div class="" id="sloaderhc"></div>
                                        <div class="info-box" id="drivebox1hc" style="display: none;">
                                            <span class="info-box-icon bg-success"><i class="fas fa-user"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Total Assigned <br> PWD`s</strong></span>
                                                <div style="font-size: 16px; margin-top: -5px; font-weight:400;">
                                                    <a style="#" id="drivebox1valuehc">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <div class="" id="sloader1hc"></div>
                                        <div class="info-box" id="drivebox2hc" style="display: none;">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Total Verification <br>
                                                        Done</strong></span>
                                                <div style="font-size: 16px; margin-top: -5px;  font-weight:400">
                                                    <a style=" font-weight:400;" id="drivebox1value2hc">

                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <div class="info-box" id="drivebox3hc" style="position:relative;display: none;">
                                            <span class="info-box-icon bg-primary"><i class="fas fa-solid fa-square-check"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">
                                                    <strong>
                                                        Verification Stats
                                                    </strong>
                                                </span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <div class="row ml-1">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            V :
                                                            <a style="font-weight:400" id="ddtotal_pwdhc">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            N.V :
                                                            <a style=" font-weight:400" id="ddapproved_pwdhc">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            I.P :
                                                            <a style=" font-weight:400" id="ddrejected_pwdhc">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            N.F :
                                                            <a style=" font-weight:400" id="ddpending_pwdhc">
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="position:absolute; top:125px; left:0px;">
                                            <span style="font-size:13px;  font-weight:400">V:Verified, N.V:Not Verified, <br>
                                                I.P:In Progress, N.F:Not Found</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <!-- Card 5 -->
                                        <div class="info-box" id="drivebox4hc" style="position:relative;display: none;">
                                            <span class="info-box-icon bg-danger"><i class="fas fa-solid fa-certificate"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Dead PWD`s<strong></span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <a style="font-weight:400" id="drivebox1value4hc">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--  --}}
                    {{-- done --}}            <script>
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
                <div id="loaderhcAssDivB1" style="display: none; text-align: center; margin-top: 50px;">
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
                                            <div class="tr-stat-value"><a id="topup-curr-b1" style="color:inherit; text-decoration:none;" href="{{ $dhc('topup','1',9,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><a id="debit-curr-b1" style="color:inherit; text-decoration:none;" href="{{ $dhc('debit','1',9,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><a id="rej-curr-b1" style="color:inherit; text-decoration:none;" href="{{ $dhc('rejected','1',9,'2026-09-01') }}" target="_blank"></a></div>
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
                                                <td><a id="cr1b1" href="{{ route('clickcrtr1b1') }}" target="_blank"></a></td>
                                                <td><a id="batch1" target="_blank"></a></td>
                                                <td>0</td>
                                            </tr>
                                           <tr>
                                                <td>Tranche 2</td>
                                                <td><a id="cr2b1" href="{{ $dhc('topup','1',2,'2025-01-01') }}" target="_blank"></a></td>
                                                <td><a id="deb2b1" href="{{ $dhc('debit','1',2,'2025-01-01') }}" target="_blank"></a></td>
                                                <td><a id="rej2b1" href="{{ $dhc('rejected','1',2,'2025-01-01') }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a id="cr3b1" href="{{ $dhc('topup','1',3,'2025-03-24') }}" target="_blank"></a></td>
                                                <td><a id="deb3b1" href="{{ $dhc('debit','1',3,'2025-03-24') }}" target="_blank"></a></td>
                                                <td><a id="rej3b1" href="{{ $dhc('rejected','1',3,'2025-03-24') }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 4</td>
                                                <td><a id="cr4b1" href="{{ $dhc('topup','1',4,'2025-05-15') }}" target="_blank"></a></td>
                                                <td><a id="deb4b1" href="{{ $dhc('debit','1',4,'2025-05-15') }}" target="_blank"></a></td>
                                                <td><a id="rej4b1" href="{{ $dhc('rejected','1',4,'2025-05-15') }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 5</td>
                                                <td><a id="cr5b1" href="{{ $dhc('topup','1',5,'2025-10-09') }}" target="_blank"></a></td>
                                                <td><a id="deb5b1" href="{{ $dhc('debit','1',5,'2025-10-09') }}" target="_blank"></a></td>
                                                <td><a id="rej5b1" href="{{ $dhc('rejected','1',5,'2025-10-09') }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 6</td>
                                                <td><a id="cr6b1" href="{{ $dhc('topup','1',6,'2026-01-01') }}" target="_blank"></a></td>
                                                <td><a id="deb6b1" href="{{ $dhc('debit','1',6,'2026-01-01') }}" target="_blank"></a></td>
                                                <td><a id="rej6b1" href="{{ $dhc('rejected','1',6,'2026-01-01') }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 7</td>
                                                <td><a id="cr7b1" href="{{ $dhc('topup','1',7,'2026-04-28') }}" target="_blank"></a></td>
                                                <td><a id="deb7b1" href="{{ $dhc('debit','1',7,'2026-04-28') }}" target="_blank"></a></td>
                                                <td><a id="rej7b1" href="{{ $dhc('rejected','1',7,'2026-04-28') }}" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 8</td>
                                                <td><a id="cr8b1" href="{{ $dhc('topup','1',8,'2026-06-18') }}" target="_blank"></a></td>
                                                <td><a id="deb8b1" href="{{ $dhc('debit','1',8,'2026-06-18') }}" target="_blank"></a></td>
                                                <td><a id="rej8b1" href="{{ $dhc('rejected','1',8,'2026-06-18') }}" target="_blank"></a></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 9 (current)</td>
                                                <td id="cr9b1-dup"></td>
                                                <td id="deb9b1-dup"></td>
                                                <td id="rej9b1-dup"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const loader = document.getElementById('loaderhcAssDivB1');
                        const container = document.getElementById('batch2-container');

                        loader.style.display = 'block';

                        fetch('/get-batch1tranc1-data')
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
                <div id="loaderhcAssDivB2" style="display: none; text-align: center; margin-top: 50px;">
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
                                            <div class="tr-stat-value"><a id="topup-curr-b2" style="color:inherit; text-decoration:none;" href="{{ $dhc('topup','2',8,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><a id="debit-curr-b2" style="color:inherit; text-decoration:none;" href="{{ $dhc('debit','2',8,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><a id="rej-curr-b2" style="color:inherit; text-decoration:none;" href="{{ $dhc('rejected','2',8,'2026-09-01') }}" target="_blank"></a></div>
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
                                                <td><a href="{{ $dhc('topup','2',1,'2024-08-01') }}" id="cr1b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','2',1,'2024-08-01') }}" id="batch2" target="_blank"></a></td>
                                                <td>0</td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 2</td>
                                                <td><a href="{{ $dhc('topup','2',2,'2025-03-28') }}" id="cr2b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','2',2,'2025-03-28') }}" id="deb2b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('rejected','2',2,'2025-03-28') }}" id="rej2b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a href="{{ $dhc('topup','2',3,'2025-05-19') }}" id="cr3b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','2',3,'2025-05-19') }}" id="deb3b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('rejected','2',3,'2025-05-19') }}" id="rej3b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 4</td>
                                                <td><a href="{{ $dhc('topup','2',4,'2025-10-09') }}" id="cr4b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','2',4,'2025-10-09') }}" id="deb4b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('rejected','2',4,'2025-10-09') }}" id="rej4b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 5</td>
                                                <td><a href="{{ $dhc('topup','2',5,'2026-01-01') }}" id="cr5b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','2',5,'2026-01-01') }}" id="deb5b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('rejected','2',5,'2026-01-01') }}" id="rej5b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 6</td>
                                                <td><a href="{{ $dhc('topup','2',6,'2026-04-28') }}" id="cr6b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','2',6,'2026-04-28') }}" id="deb6b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('rejected','2',6,'2026-04-28') }}" id="rej6b2" target="_blank"></a></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 7</td>
                                                <td><a href="{{ $dhc('topup','2',7,'2026-06-18') }}" id="cr7b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','2',7,'2026-06-18') }}" id="deb7b2" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('rejected','2',7,'2026-06-18') }}" id="rej7b2" target="_blank"></a></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 8 (current)</td>
                                                <td id="cr8b2-dup"></td>
                                                <td id="deb8b2-dup"></td>
                                                <td id="rej8b2-dup"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const loader = document.getElementById('loaderhcAssDivB2');
                        const container = document.getElementById('batch3-container');

                        loader.style.display = 'block';

                        fetch('/get-batch1tranc2-data')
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
                <div id="loaderhcAssDivB3" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div id="batch4-container" style="display: none;">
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
                                            <div class="tr-stat-value"><a id="topup-curr-b3" style="color:inherit; text-decoration:none;" href="{{ $dhc('topup','3A',5,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><a id="debit-curr-b3" style="color:inherit; text-decoration:none;" href="{{ $dhc('debit','3A',5,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><span id="rej-curr-b3" style="color:inherit; text-decoration:none;">0</span></div>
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
                                                <td><a href="{{ $dhc('topup','3A',1,'2024-10-07') }}" id="cr1b3" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','3A',1,'2024-09-30') }}" id="batch3" target="_blank"></a></td>
                                                <td><span id="rej1b3">0</span></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 2</td>
                                                <td><a href="{{ $dhc('topup','3A',2,'2026-01-01') }}" id="cr2b3" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','3A',2,'2026-01-01') }}" id="debit2b3" target="_blank"></a></td>
                                                <td><span id="rej2b3">0</span></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a href="{{ $dhc('topup','3A',3,'2026-04-28') }}" id="cr3b3" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','3A',3,'2026-04-28') }}" id="debit3b3" target="_blank"></a></td>
                                                <td><span id="rej3b3">0</span></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 4</td>
                                                <td><a href="{{ $dhc('topup','3A',4,'2026-06-18') }}" id="cr4b3" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','3A',4,'2026-06-18') }}" id="debit4b3" target="_blank"></a></td>
                                                <td><span id="rej4b3">0</span></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 5 (current)</td>
                                                <td id="cr5b3-dup"></td>
                                                <td id="deb5b3-dup"></td>
                                                <td id="rej5b3-dup">0</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const loader = document.getElementById('loaderhcAssDivB3');
                        const container = document.getElementById('batch4-container');

                        loader.style.display = 'block';

                        fetch('/get-batch3tranc3-data')
                            .then(response => response.json())
                            .then(data => {
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                fillDashboardFromApi(data);

                                const cr5 = Number(data.cr5b3 || 0);
                                const deb5 = Number(data.debit5b3 || 0);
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
                <div id="loaderhcAssDivB4" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div id="batch4B-container" style="display: none;">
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
                                            <div class="tr-stat-value"><a id="topup-curr-b3B" style="color:inherit; text-decoration:none;" href="{{ $dhc('topup','3B',4,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><a id="debit-curr-b3B" style="color:inherit; text-decoration:none;" href="{{ $dhc('debit','3B',4,'2026-09-01') }}" target="_blank"></a></div>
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
                                            <div class="tr-stat-value"><span id="rej-curr-b3B" style="color:inherit; text-decoration:none;">0</span></div>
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
                                                <td><a href="{{ $dhc('topup','3B',1,'2025-01-01') }}" id="cr1b3B" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','3B',1,'2025-01-01') }}" id="batch3B" target="_blank"></a></td>
                                                <td><span id="rej1b3B">0</span></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 2</td>
                                                <td><a href="{{ $dhc('topup','3B',2,'2026-04-28') }}" id="cr2b3B" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','3B',2,'2026-04-28') }}" id="batch3B2" target="_blank"></a></td>
                                                <td><span id="rej2b3B">0</span></td>
                                            </tr>
                                            <tr>
                                                <td>Tranche 3</td>
                                                <td><a href="{{ $dhc('topup','3B',3,'2026-01-11') }}" id="cr3b3B" target="_blank"></a></td>
                                                <td><a href="{{ $dhc('debit','3B',3,'2026-01-11') }}" id="batch3B3" target="_blank"></a></td>
                                                <td><span id="rej3b3B">0</span></td>
                                            </tr>
                                            <tr class="tr-row-current">
                                                <td>Tranche 4 (current)</td>
                                                <td id="cr4b3B-dup"></td>
                                                <td id="deb4b3B-dup"></td>
                                                <td id="rej4b3B-dup">0</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const loader = document.getElementById('loaderhcAssDivB4');
                        const container = document.getElementById('batch4B-container');

                        loader.style.display = 'block';

                        fetch('/getB-batch3Btranc3-dataB')
                            .then(response => response.json())
                            .then(data => {
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                fillDashboardFromApi(data);

                                const cr4 = Number(data.cr4b3B || 0);
                                const deb4 = Number(data.batch3B4 || 0);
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
                    <div>
                        <div id="loader10"></div>
                        <div class="card rounded-0 top mt-5" id="driveframe"
                            style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f; display:none;">
                            <div class="card-body">
                                <div class="row no-gutters mx-0">
                                    <div class="col-md-2 col-lg-2 col-sm-2">
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-sm-8">
                                        <div class="">
                                            <div class="card"
                                                style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; 
                                                      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                                <h4 class="text-center"
                                                    style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                                    <b> PWD's REGISTRATION / DATA UPDATION DRIVE </b>
                                                </h4>
                                            </div>

                                            <h5 class="text-center mt-5 mb-5 text-uppercase">
                                                Inauguration by Honorable <b>Minister Sohail Shaukat Butt</b>
                                                <br>
                                                (02-05-24)
                                            </h5>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-2 col-lg-2 col-sm-2">
                                        <a href="/director/disteh/processreport" style= "margin-left:70px; margin-top:125px;"
                                            class="btn btn-primary">DAB/TAB Stats</a>
                                    </div> --}}
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <div class="" id="sloader"></div>
                                        <div class="info-box" id="drivebox1" style="display: none;">
                                            <span class="info-box-icon bg-success"><i class="fas fa-user"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>PWD`s Registration</strong></span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <strong>
                                                        <a style="#" id="drivebox1value">
                                                        </a>
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">
                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon" style="background: #007bff">
                                                <i class="fas fa-users" style="width: 44px; height: 44px; color: white;"></i>
                                            </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">
                                                    <strong>Beneficiary of Data
                                                    </strong>
                                                </span>
                                                <div style="margin-top: 10px; font-size: 14px; text-align: left;">
                                                    <!-- Clickable total count of issues that redirects to the URL -->
                                                    <a  href="{{ url('/division/total-beneficiary') }}" style="font-weight:400" target="_blank" >
                                                       View Detail
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                   
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <div class="" id="sloader1"></div>
                                        <div class="info-box" id="drivebox2" style="display: none;">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Update Request</strong></span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <strong>
                                                        <a style="#" id="drivebox1value2">

                                                        </a>
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <div class="info-box" id="drivebox3" style="position:relative;display: none;">
                                            <span class="info-box-icon bg-primary"><i class="fas fa-solid fa-square-check"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">
                                                    <strong>
                                                        DD
                                                        (Update Request)
                                                    </strong>
                                                </span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <div class="row ml-1">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            T :
                                                            <strong>
                                                                <a style="#" id="ddtotal_pwd">
                                                                </a>
                                                            </strong>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            A :
                                                            <strong>
                                                                <a style="#" id="ddapproved_pwd">
                                                                </a>
                                                            </strong>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            R :
                                                            <strong>
                                                                <a style="#" id="ddrejected_pwd">
                                                                </a>
                                                            </strong>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                            P :
                                                            <strong>
                                                                <a style="#" id="ddpending_pwd">
                                                                </a>
                                                            </strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="position:absolute; top:125px; left:0px;">
                                            <span style="font-size:13px;">T:Total, A:Accepted, R:Rejected, P:Pending</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                        <!-- Card 5 -->
                                        <div class="info-box" id="drivebox3" style="">
                                            <span class="info-box-icon bg-danger"><i class="fas fa-solid fa-certificate"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Certified PWD`s<strong></span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <strong>
                                                        <a style="#" id="certified_pwd2">
                                                        </a>
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- done --}}
                    <div class="card margin-left rounded-0 top" id="piecards"
                        style="margin-left:0px; margin-right:-150px; display:none;">
                        <div class="card-body">
                            <div class="row no-gutters mx-0">
                                <div class="col-md-3 col-sm-12 col-lg-3 " style="margin: 0 auto">
                                </div>
                                <div class="col-md-6 col-sm-12 col-lg-6"
                                    style="padding-left: 30px; padding-right: 30px; position: relative;">
                                    <h5 id="inProcessValue" style="position: absolute; top:80px; left:40px"></h5>
                                    <div class="" style="padding-top:-100px; margin-top:-100px;">
                                        <canvas id="maincontainer"></canvas>
                                    </div>
                                    <div id="loader"></div>
                                </div>

                                <div class="col-md-3 col-sm-12 col-lg-3 " style="margin: 0 auto">
                                </div>
                                <div class="col-md-12 col-sm-12 col-lg-12" style="margin-top:-200px;">
                                    <div id="noteforidle">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 col-lg-6"
                                    style="padding-left: 25px; padding-right:55px;  position: relative;">
                                    <h5 id="inProcessValue1" style="position: absolute; top:-40px; left:40px"></h5>
                                    <div class="" style="padding-top:-200px; margin-top:-200px;">
                                        <canvas id="container"></canvas>
                                    </div>
                                    <div id="loader2"></div>
                                </div>
                                <div class="col-md-6 col-sm-12 col-lg-6"
                                    style="padding-left: 55px; padding-right:20px; position: relative;">
                                    <h5 id="fitToWork" style="position: absolute; top:0px; left:60px"></h5>
                                    <div class=""
                                        style="padding-top:-200px; margin-top:-200px; padding-bottom:-100px; margin-bottom:-100px;">
                                        <canvas id="container2"></canvas>
                                    </div>
                                    <div id="loader3"></div>
                                </div>
                                <div class="col-md-6 col-sm-12 col-lg-6"
                                    style="padding-left: 55px; padding-right:55px;position: relative;">
                                    <h5 id="inProcessValue2" style="position: absolute; top:0px; left:60px"></h5>
                                    <div class=""
                                        style="padding-top:-200px; margin-top:-180px; padding-bottom:-100px; margin-bottom:-100px;">
                                        <canvas id="container3"></canvas>
                                    </div>
                                    <div id="loader4"></div>
                                </div>
                                <div class="col-md-6 col-sm-12 col-lg-6"
                                    style="padding-left: 20px; padding-right:20px;position: relative;">
                                    <h5 id="inProcessValue3" style="position: absolute; top:20px; left:40px"></h5>
                                    <div class="" style="padding-top:-200px; margin-top:-180px;">
                                        <canvas id="Pieusers"></canvas>
                                    </div>
                                    <div id="loader5"></div>
                                </div>
                            </div>
                            <div class="row no-gutters mx-0">
                                <div class="col-md-12 col-sm-12 col-lg-12 mx-auto" id="container4"
                                    style="margin: 0 auto; display: none;">
                                    <h2>
                                        <a href="/director/Appusers" target="_blank">APP PWD`s</a>
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- done --}}
                    <div class="margin-left mt-5" style="margin-left:0px; margin-right:-150px;">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3">
                                <div id="loader6"></div>
                                <div id="app_summary" class="card card-stats m-1" style="height:175px; display: none;">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-danger text-white rounded-circle shadow p-2"
                                                    style="border: 1px solid black;">
                                                    <img src="{{ asset('assets/img/health.png') }}"
                                                        style="height: 35px; width:35px;" alt="">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <h5 class="font-weight-bold card-title text-uppercase pt-3">APP PWD`s</h5>
                                            </div>
                                        </div>
                                        <span class="text-success" id="toggleChartButton" onclick="handleChartAPP()"
                                            style="cursor: pointer; color: steelblue;">
                                            <i class="fa fa-arrow-right"></i> Total App PWD`s :
                                            <b id="app_total_loggedin"></b>
                                        </span>
                                        <br>
                                        <span class="text-secondary">
                                            {{-- <a href="/director/Appusers" target="_blank"> --}}
                                                <i class="fa fa-arrow-right"></i>
                                                View
                                                App
                                                Stats</a>
                                        </span>
                                        <br>
                                        <span class="text-primary">
                                            {{-- <a href="/director/updateinfostats" target="_blank"> --}}
                                                <i
                                                    class="fa fa-arrow-right"></i> View
                                                Update Stats</a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3">
                                <div id="loader121"></div>
                                <div id="registration_summary" class="card card-stats m-1"
                                    style="height:175px; display: none;">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto" style="">
                                                <div class="icon icon-shape bg-success text-white rounded-circle shadow p-2"
                                                    style="border: 1px solid black;">
                                                    <img src="{{ asset('assets/img/oldrecord.png') }}" style="height: 35px;"
                                                        alt="">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <h5 class="font-weight-bold card-title text-uppercase pt-3"
                                                    style="margin-left:-10px;">
                                                    Registration
                                                </h5>
                                            </div>
                                        </div>
                                        <span class="text-success"><i class="fa fa-arrow-right"></i> Registration Record
                                        </span>
                                        <br>
                                        <span class="text-secondary"><i class="fa fa-arrow-right"></i> Since April-22:
                                            <b id="registration_newcerti"></b>
                                        </span>
                                        <br>
                                        <span class="text-primary"><i class="fa fa-arrow-right"></i> Old PWD`s:
                                            <b id="registration_old_count"></b>
                                        </span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-3 col-lg-3">
                                <div id="loader8"></div>

                                <div id="pmtscore_summary" class="card card-stats m-1" style="height:175px; display: none;">
                                    <div class="card-body">
                                        <div class="row mt-2">
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-primary text-white rounded-circle shadow p-2"
                                                    style="border: 1px solid black; margin-top:-4px;">
                                                    <img src="{{ asset('assets/img/social_care.png') }}" style="height: 35px;"
                                                        alt="">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <h5 class="font-weight-bold card-title text-uppercase mb-0 pt-2"
                                                    style="margin-left:-10px;">BISP PMT Score</h5>
                                            </div>
                                        </div>
                                        <span class="text-success"><i class="fa fa-arrow-right"></i> Total:
                                            {{-- <a href="/director/stats/fittowork/pmtscore/total"> --}}
                                                <b id="pmtscore_total"></b>
                                            {{-- </a> --}}
                                        </span>
                                        <br>
                                        <span class="text-success"><i class="fa fa-arrow-right"></i> Fit To Work:
                                            {{-- <a href="/director/stats/fittowork/pmtscore/yes"> --}}
                                                <b id="pmtscore_fit_yes"></b>
                                            {{-- </a> --}}
                                        </span>
                                        <br>
                                        <span class="text-secondary"><i class="fa fa-arrow-right"></i> Not Fit To Work:
                                            {{-- <a href="/director/stats/fittowork/pmtscore/no"> --}}
                                                <b id="pmtscore_fit_no"></b>
                                            {{-- </a> --}}
                                        </span>
                                        <br>
                                        <span class="text-primary"><i class="fa fa-arrow-right"></i> Not Defined:
                                            {{-- <a href="/director/stats/fittowork/pmtscore/notdefined"> --}}
                                                <b id="pmtscore_fit_null"></b>
                                            {{-- </a> --}}
                                        </span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-3 col-lg-3">
                                <div id="loader9"></div>
                                <div id="complaint_summary" class="card card-stats m-1" style="height:175px; display: none;">
                                    <div class="card-body">
                                        <div class="row" style="margin-bottom:-3px;">
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-warning text-white rounded-circle shadow p-2"
                                                    style="border: 1px solid black;">
                                                    <img src="{{ asset('assets/img/complaint.png') }}" style="height: 40px;"
                                                        alt="">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <h5 class="font-weight-bold card-title text-uppercase pt-2">PWD`s <br>
                                                    Complaints</h5>
                                            </div>
                                        </div>
                                        <span class="text-success"><i class="fa fa-arrow-right"></i> Total:
                                            <b id="complaint_total"></b>
                                        </span>
                                        <br>
                                        <span class="text-secondary"><i class="fa fa-arrow-right"></i> Resolved:
                                            <b id="complaint_resolved"></b>
                                        </span>
                                        <br>
                                        <span class="text-primary"><i class="fa fa-arrow-right"></i> Pending:
                                            <b id="complaint_pending"></b> L1:
                                            <b id="complaint_l1"></b> L2:
                                            <b id="complaint_l2"></b>
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div>
                        <div id="typebox1" class="grid margin-left mt-5"
                            style="margin-left:0px; margin-right:-150px; display:none;">
                            <div class="grid-item m-0 padding-0 px-0 intellect" id="typecard1" style="display:none;">
                                <div class="card rounded h-75 w-75 m-0 p-0">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/visualization.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Visually Impaired</p>
                                    {{-- <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank"> --}}
                                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                            id="typevalue1" style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    {{-- </a> --}}
                                    <span class="tooltiptext">
                                        <span id="typename1">Visual Impaired</span>: <span id="typevalue111"></span>
                                    </span>
                                    <div class="card-body">
                                    </div>
                                </div>
                            </div>
                            <div class="grid-item m-0 padding-0 px-0 intellect" id="typecard2" style="display:none;">
                                <div class="card rounded h-75 w-75 m-0 p-0">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/hearing-aid.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Hearing Impaired</p>
                                    {{-- <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank"> --}}
                                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge ml-1"
                                            id="typevalue2total" style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    {{-- </a> --}}
                                    <div class="card-body">
                                    </div>

                                    <span class="tooltiptext">Hearing Impaired (Deaf & Dumb): <span
                                            id="typevalue2new"></span>,
                                        Hearing Impaired: <span id="typevalue2new2"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="grid-item m-0 padding-0 px-0 intellect" id="typecard3" style="display: none;">
                                <div class="card rounded h-75 w-75 m-0 p-0">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/physical-therapy.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Physically Impaired</p>
                                    {{-- <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank"> --}}
                                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                            id="typevalue3total" style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    {{-- </a> --}}
                                    <span class="tooltiptext">Musculoskeletal: <span id="typevalue3new"></span>,
                                        Neuromuscular: <span id="typevalue3new1"></span>
                                    </span>
                                    <div class="card-body">
                                    </div>

                                </div>
                            </div>

                            <div class="grid-item" id="typecard4" style="display:none;">
                                <div class="" id="sloader5"></div>
                                <div class="card rounded h-75 w-75 m-0 p-0 intellect">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/idea.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Intellectual Impaired</p>
                                    {{-- <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank"> --}}
                                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                            id="typevalue4total" style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    {{-- </a> --}}

                                    <span class="tooltiptext">Intellectual Disability: <span id="typevalue4total2"></span>

                                    </span>


                                    <div class="card-body">
                                    </div>
                                </div>
                            </div>
                            <div class="grid-item" id="typecard5" style="display:none;">
                                <div class="card rounded h-75 w-75 m-0 p-0 intellect" style="position: relative;">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/dna.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Von-Willebrand Disease
                                    </p>
                                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                        id="pwd_totalhemophilia" style="background-color:#0e3e66;width:50%;color:white;">

                                    </p>
                                    <span class="tooltiptext">
                                        Von-Willebrand Disease: <span id="pwd_totalhemophilia2"></span>

                                    </span>
                                    <div class="card-body">
                                    </div>
                                    <p class="card-title d-flex justify-content-center fontsize"
                                        style="position:absolute; margin-left:80px; margin-top:77px; margin-right:10px;"
                                        id="">Others <span id="total_types_other"
                                            class="card-title justify-content-center badge badge-light"
                                            style="background-color:#1e5f95;width:50%;color:white; padding-left:5px; padding-right:5px; margin-top:3px;">
                                        </span></p>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            @else
                <h3 class="text-center">
                    You have no access for this dashboard
                </h3>
            @endif
        @endauth
    @endif
@endsection
@section('script')
    <script src="{{ asset('assets/Highcharts/code/highcharts.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/modules/export-data.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/highcharts-more.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/modules/exporting.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/modules/accessibility.js') }}"></script>
    {{-- 
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#loaderhc10').show();
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_hcdiv',
                method: 'GET',
                success: function(response) {
                    var total_eligible = response.total_eligible;
                    var total_assigned = response.total_assigned;
                    var Total = response.Total;
                    var Verified = response.Verified;
                    var Not_Verified = response.Not_Verified;
                    var Not_Found = response.Not_Found;
                    var In_Progress = response.In_Progress;
                    var Died = response.Died;
                    // Update the content
                    $('#drivebox1valuetotalhc').text(new Intl.NumberFormat().format(total_eligible));
                    $('#drivebox1valuehc').text(new Intl.NumberFormat().format(total_assigned));
                    $('#drivebox1value2hc').text(new Intl.NumberFormat().format(Total));
                    $('#ddtotal_pwdhc').text(new Intl.NumberFormat().format(Verified));
                    $('#ddapproved_pwdhc').text(new Intl.NumberFormat().format(Not_Verified));
                    $('#ddrejected_pwdhc').text(new Intl.NumberFormat().format(Not_Found));
                    $('#ddpending_pwdhc').text(new Intl.NumberFormat().format(In_Progress));
                    $('#drivebox1value4hc').text(new Intl.NumberFormat().format(Died));
                    $('#loaderhc10').hide();
                    $('#sloaderhc').hide();
                    $('#sloader1hc').show();
                    $('#driveframehc').show();
                    $('#drivebox1totalhc').show();
                    $('#drivebox1hc').show();
                    $('#drivebox2hc').show();
                    $('#drivebox3hc').show();
                    $('#drivebox4hc').show();
                    $('#sloader2').show();
                    $('#piecards').show();
                    $('#loader').show();
                    $('#loader121').show();
                    // executeFirstAjax();
                    $('#loader6').show();
                    app_summary();
                },
                error: function(error) {
                    $('#sloaderhc').hide();
                    alert('Failed to fetch HC data');
                }
            });
        });

        function executeFirstAjax() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/livedbytypediv',
                method: 'GET',
                success: function(response) {
                    var future_appointment = response.future_appointment;
                    var pending_not_certifired = response.pending_not_certifired;
                    var expire_appointment = response.expire_appointment;
                    var only_in_infos = response.only_in_infos;
                    var Total_infos = response.Total_infos;

                    $.ajax({
                        url: 'https://dpmis.punjab.gov.pk/pwd_regndiv',
                        method: 'GET',
                        success: function(response) {
                            var certified_pwd = response.total_pwd_users;
                            var district = response.district;
                            var total_yes = response.total_yes;
                            var total_no = response.total_no;
                            var total_null = response.total_null;
                            var total_male = response.total_male;
                            var total_female = response.total_female;
                            var total_transgender = response.total_transgender;
                            var total_visual_impaired = response.total_visual_impaired;
                            var hearing_new = response.hearing_new;
                            var hearing_new_2 = response.hearing_new_2;
                            var physical_new = response.physical_new;
                            var physical_new_1 = response.physical_new_1;
                            var physical_new_2 = response.physical_new_2;
                            var oldfile = response.oldfile;
                            var certinew = response.certinew;
                            var total_intellectual = response.total_intellectual;
                            var total_hemophilia = response.total_hemophilia;
                            var total_types_other = response.total_types_other;
                            var total_hearing = hearing_new + hearing_new_2;
                            var total_physical = physical_new + physical_new_1;
                            $('#registration_newcerti').text(new Intl.NumberFormat().format(
                                certinew));
                            $('#registration_old_count').text(new Intl.NumberFormat()
                                .format(oldfile));
                            $('#registration_summary').show();

                            var pwd_inprocess = future_appointment + pending_not_certifired;
                            var pwd_pending = expire_appointment + only_in_infos;
                            var totalsystem = future_appointment + pending_not_certifired +
                                expire_appointment + only_in_infos + certified_pwd;

                            console.log('totalsystem', totalsystem);

                            $('#typebox1').show();
                            $('#typevalue111').text(new Intl.NumberFormat().format(
                                total_visual_impaired));
                            $('#typevalue1').text(new Intl.NumberFormat().format(
                                total_visual_impaired));
                            $('#typecard1').show();
                            $('#typevalue2total').text(new Intl.NumberFormat().format(
                                total_hearing));
                            $('#typevalue2new').text(new Intl.NumberFormat().format(
                                hearing_new));
                            $('#typevalue2new2').text(new Intl.NumberFormat().format(
                                hearing_new_2));
                            $('#typecard2').show();

                            $('#typevalue3total').text(new Intl.NumberFormat().format(
                                total_physical));
                            $('#typevalue3new').text(new Intl.NumberFormat().format(
                                physical_new));
                            $('#typevalue3new1').text(new Intl.NumberFormat().format(
                                physical_new_1));
                            $('#typecard3').show();

                            $('#typevalue4total').text(new Intl.NumberFormat().format(
                                total_intellectual));
                            $('#typevalue4total2').text(new Intl.NumberFormat().format(
                                total_intellectual));
                            $('#typecard4').show();

                            $('#total_types_other').text(new Intl.NumberFormat().format(
                                total_types_other));
                            pwd_totalhemophilia();
                            $('#inProcessValue').text('Total in System: (' + new Intl
                                .NumberFormat().format(totalsystem) + ')');
                            $('#noteforidle').html(
                                '<span><b>Note:</b></span><ul><li>In-Process PWD`s are in process of issuance of disability certificate.</li><li>Idle/In-Active PWDs have applied for registration but have not completed the process.\</li></ul>'
                        );
                        $('#fitToWork').text('Fit To Work:');
                        var labels2 = ["Certified PWD`s", "In-Process PWD`s",
                            "Idle/In-Active PWD`s"
                            ];
                            var counts2 = [
                                certified_pwd,
                                pwd_inprocess,
                                pwd_pending
                            ];

                            var labeledData2 = labels2.map(function(label, index) {
                                var formattedCount2 = counts2[index].toString()
                                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                                return label + " (" + formattedCount2 + ")";
                            });

                            var pieData2 = {
                                labels: labeledData2,
                                datasets: [{
                                    label: "Number of PWD`s",
                                data: counts2,
                                backgroundColor: [
                                    "lightgreen",
                                    "orange",
                                    "lightcoral"
                                ],
                            }],
                        };

                        var pieCtx2 = document.getElementById("maincontainer")
                            .getContext("2d");
                        var myPieChart2 = new Chart(pieCtx2, {
                            type: "pie",
                            data: pieData2,
                            options: {
                                plugins: {
                                    tooltip: {
                                        callbacks: {
                                            label: function(tooltipItem, data) {
                                                var label = data.labels[
                                                    tooltipItem
                                                    .dataIndex];
                                                return label;
                                            },
                                            afterLabel: function(tooltipItem,
                                                data) {
                                                var dataset = data.datasets[
                                                    tooltipItem
                                                    .datasetIndex];
                                                var count = dataset.data[
                                                    tooltipItem
                                                    .dataIndex];
                                                return "Count: " + count;
                                            },
                                        },
                                        titleFont: {
                                            size: 16,
                                        },
                                        bodyFont: {
                                            size: 16,
                                        },
                                    },
                                    legend: {
                                        position: 'left',
                                        align: 'middle',
                                        labels: {
                                            font: {
                                                size: 16
                                            }
                                        }
                                    }
                                }
                            }
                        });
                        var labels4 = ["Visual: ", "Hearing: ", "Physical: ",
                            "Intellectual: ",
                            "Von-Willebrand: ", "Others: "
                        ];
                        var counts4 = [
                            total_visual_impaired,
                            total_hearing,
                            total_physical,
                            total_intellectual,
                            total_hemophilia,
                            total_types_other,
                        ];

                        var labeledData4 = labels4.map(function(label, index) {
                            var formattedCount = counts4[index].toString()
                                .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            return label + " (" + formattedCount + ")";
                        });

                        var pieData4 = {
                            labels: labeledData4,
                            datasets: [{
                                label: "Number of PWD`s",
                                    data: counts4,
                                    backgroundColor: [
                                        "#fced37", "#61e66f",
                                        "#FF69B4", "#24685d",
                                        "#000000", "#FF0000"
                                    ],
                                }],
                            };
                            $('#inProcessValue1').text('Type of Disabilities:');
                            var pieCtx4 = document.getElementById("container").getContext(
                                "2d");
                            var myPieChart4 = new Chart(pieCtx4, {
                                type: "pie",
                                data: pieData4,
                                options: {
                                    tooltips: {
                                        bodyFontSize: 22,
                                        callbacks: {
                                            label: function(tooltipItem, data) {
                                                var label = data.labels[
                                                    tooltipItem.index];
                                                return label;
                                            },
                                            afterLabel: function(tooltipItem,
                                                data) {
                                                var dataset = data.datasets[
                                                    tooltipItem.datasetIndex
                                                ];
                                                var count = dataset.data[
                                                    tooltipItem.index];
                                                return "Count: " + count;
                                            },
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            position: 'left',
                                            align: 'middle',
                                            labels: {
                                                font: {
                                                    size: 16
                                                }
                                            }
                                        }
                                    }

                                }
                            });
                            var labels5 = ["Yes: ", "No: ",
                                "Not Defined: "
                            ];
                            var counts5 = [
                                total_yes,
                                total_no,
                                total_null,
                            ];

                            var labeledData5 = labels5.map(function(label, index) {
                                var formattedCount = counts5[index].toString()
                                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                                return label + " (" + formattedCount + ")";
                            });

                            var pieData5 = {
                                labels: labeledData5,
                                datasets: [{
                                    label: "Number of PWD`s",
                                data: counts5,
                                backgroundColor: [
                                    "#d1461b", "#e0dc56", "pink"
                                ],
                            }],
                        };

                        var pieCtx5 = document.getElementById("container2").getContext(
                            "2d");
                        var myPieChart5 = new Chart(pieCtx5, {
                            type: "pie",
                            data: pieData5,
                            options: {
                                tooltips: {
                                    bodyFontSize: 22,
                                    callbacks: {
                                        label: function(tooltipItem, data) {
                                            var label = data.labels[
                                                tooltipItem.index];
                                            return label;
                                        },
                                        afterLabel: function(tooltipItem,
                                            data) {
                                            var dataset = data.datasets[
                                                tooltipItem.datasetIndex
                                            ];
                                            var count = dataset.data[
                                                tooltipItem.index];
                                            return "Count: " + count;
                                        },
                                    }
                                },
                                plugins: {
                                    legend: {
                                        position: 'left',
                                        align: 'middle',
                                        labels: {
                                            font: {
                                                size: 16
                                            }
                                        }
                                    }
                                }

                            }
                        });
                        $('#inProcessValue2').text('Gender:');

                        var labels3 = ["Male: ", "Female: ", "Transgender: "];
                        var counts3 = [
                            total_male,
                            total_female,
                            total_transgender,
                        ];

                        var labeledData3 = labels3.map(function(label, index) {
                            var formattedCount = counts3[index].toString()
                                .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            return label + " (" + formattedCount + ")";
                        });

                        var pieData3 = {
                            labels: labeledData3,
                            datasets: [{
                                label: "Number of PWD`s",
                                    data: counts3,
                                    backgroundColor: [
                                        "#525298",
                                        "pink",
                                        "red",
                                    ],
                                }],
                            };
                            $('#inProcessValue3').text('Application Source:');

                            var pieCtx3 = document.getElementById("container3").getContext(
                                "2d");
                            var myPieChart3 = new Chart(pieCtx3, {
                                type: "pie",
                                data: pieData3,
                                options: {
                                    tooltips: {
                                        bodyFontSize: 22,
                                        callbacks: {
                                            label: function(tooltipItem, data) {
                                                var label = data.labels[
                                                    tooltipItem.index];
                                                return label;
                                            },
                                            afterLabel: function(tooltipItem,
                                                data) {
                                                var dataset = data.datasets[
                                                    tooltipItem.datasetIndex
                                                ];
                                                var count = dataset.data[
                                                    tooltipItem.index];
                                                return "Count: " + count;
                                            },
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            position: 'left',
                                            align: 'middle',
                                            labels: {
                                                font: {
                                                    size: 16
                                                }
                                            }
                                        }
                                    }
                                }
                            });

                            $('#loader').hide();
                            $('#loader121').hide();
                            $('#loader5').show();
                            executeSecondAjax();
                        },
                        error: function(error) {
                            $('#loader').hide();
                            alert('Failed to fetch certified_pwd data');
                        }
                    });
                },
                error: function(error) {
                    $('#loader').hide();
                    $('#loader121').hide();
                    alert('Failed to fetch livedbytype data');
                }
            });
        }

        function executeSecondAjax() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_totalregndiv',
                method: 'GET',
                success: function(response) {
                    var totalpwd = response.totalpwd;
                    var totalpwdapp = response.totalpwdapp;
                    var totalpwdweb = response.totalpwdweb;
                    var totalpwdsp = response.totalpwdsp;
                    var labels = ["WEB: ", "APP: ", "Service Provider: "];
                    var counts = [
                        totalpwdweb,
                        totalpwdapp,
                        totalpwdsp,
                    ];

                    var labeledData = labels.map(function(label, index) {
                        var formattedCount = counts[index].toString().replace(
                            /\B(?=(\d{3})+(?!\d))/g, ",");
                        return label + " (" + formattedCount + ")";
                    });

                    var pieData = {
                        labels: labeledData,
                        datasets: [{
                            label: "Number of PWD`s",
                            data: counts,
                            backgroundColor: [
                                "orange",
                                "skyblue",
                                "purple",
                            ],
                        }],
                    };

                    var pieCtx = document.getElementById("Pieusers").getContext("2d");
                    var myPieChart = new Chart(pieCtx, {
                        type: "pie",
                        data: pieData,
                        options: {
                            tooltips: {
                                bodyFontSize: 22,
                                callbacks: {
                                    label: function(tooltipItem, data) {
                                        var label = data.labels[tooltipItem.index];
                                        return label;
                                    },
                                    afterLabel: function(tooltipItem, data) {
                                        var dataset = data.datasets[tooltipItem
                                            .datasetIndex];
                                        var count = dataset.data[tooltipItem.index];
                                        return "Count: " + count;
                                    },
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'left',
                                    align: 'middle',
                                    labels: {
                                        font: {
                                            size: 16
                                        }
                                    }
                                }
                            }
                        }
                    });

                    $('#loader5').hide();
                },
                error: function(error) {
                    $('#loader5').hide();
                    alert('Failed to fetch livedbytype data');
                }
            });
        }

        function app_summary() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_appsummarydiv',
                method: 'GET',
                success: function(response) {
                    var totalLoggedIn = response.Loggedin;
                    $('#app_total_loggedin').text(new Intl.NumberFormat().format(totalLoggedIn));
                    $('#app_summary').show();
                    $('#loader6').hide();
                    $('#loader8').show();
                    pwd_pmt();
                },
                error: function(error) {
                    $('#loader6').hide();
                    alert('Failed to fetch livedbytype data');
                }
            });
        }

        function pwd_pmt() {
            // thired 
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_pmtdiv',
                method: 'GET',
                success: function(response) {
                    var pmtscoreFitYes = response.pmtscorefityes;
                    var pmtscoreFitNo = response.pmtscorefitno;
                    var pmtscoreFitNull = response.pmtscorefitnull;
                    var pmtscoreTotal = pmtscoreFitYes + pmtscoreFitNo + pmtscoreFitNull;

                    $('#pmtscore_total').text(new Intl.NumberFormat().format(pmtscoreTotal));
                    $('#pmtscore_fit_yes').text(new Intl.NumberFormat().format(pmtscoreFitYes));
                    $('#pmtscore_fit_no').text(new Intl.NumberFormat().format(pmtscoreFitNo));
                    $('#pmtscore_fit_null').text(new Intl.NumberFormat().format(pmtscoreFitNull));
                    $('#pmtscore_summary').show();
                    $('#loader8').hide();
                    $('#loader9').show();
                    pwd_complaint();
                },
                error: function(error) {
                    $('#loader8').hide();
                    alert('Failed to fetch livedbytype data');
                }
            });
        }

        function pwd_complaint() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_complaintdiv',
                method: 'GET',
                success: function(response) {
                    var complaintTotal = response.complaint_total;
                    var complaintResolved = response
                        .complaint_resolved;
                    var complaintPending = response
                        .complaint_pending;
                    var complaintL1 = response.complaint_l1;
                    var complaintL2 = response.complaint_l2;

                    $('#complaint_total').text(new Intl.NumberFormat().format(complaintTotal));
                    $('#complaint_resolved').text(new Intl.NumberFormat().format(complaintResolved));
                    $('#complaint_pending').text(new Intl.NumberFormat().format(complaintPending));
                    $('#complaint_l1').text(new Intl.NumberFormat().format(complaintL1));
                    $('#complaint_l2').text(new Intl.NumberFormat().format(complaintL2));
                    $('#complaint_summary').show();
                    $('#loader9').hide();
                    $('#loader10').show();
                    show_driveframe();
                },
                error: function(error) {
                    $('#loader9').hide();
                    alert('Failed to fetch livedbytype data');
                }
            });
        }

        function show_driveframe() {
            $('#driveframe').show();
            $('#loader10').hide();
            $('#sloader').show();
            pwd_signup();
            show_driveframehc();
        }

        function show_driveframehc() {
            $('#driveframehc').show();
            $('#loader10hc').hide();
            $('#sloaderhc').show();
            executeFirstAjax();
        }

        function pwd_signup() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_signupdiv',
                method: 'GET',
                success: function(response) {
                    var signup_pwd = response.signup_pwd;
                    $('#drivebox1value').text(new Intl.NumberFormat().format(signup_pwd));
                    $('#drivebox1').show();
                    $('#sloader').hide();
                    $('#sloader1').show();
                    pwd_update();
                },
                error: function(error) {
                    $('#sloader').hide();
                    alert('Failed to fetch drive1 data');
                }
            });
        }

        function pwd_update() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_updatediv',
                method: 'GET',
                success: function(response) {
                    var update_pwd1 = response.update_pwd1;
                    var update_pwd2 = response.update_pwd2;
                    var updatereq = update_pwd1 + update_pwd2;
                    var ddapproved_pwd = response.ddapproved_pwd;
                    var ddrejected_pwd = response.ddrejected_pwd;
                    var ddpending_pwd = response.ddpending_pwd;
                    var ddtotal_pwd = response.ddtotal_pwd;
                    $('#drivebox1value2').text(new Intl.NumberFormat().format(updatereq));
                    $('#ddtotal_pwd').text(new Intl.NumberFormat().format(ddtotal_pwd));
                    $('#ddapproved_pwd').text(new Intl.NumberFormat().format(ddapproved_pwd));
                    $('#ddrejected_pwd').text(new Intl.NumberFormat().format(ddrejected_pwd));
                    $('#ddpending_pwd').text(new Intl.NumberFormat().format(ddpending_pwd));
                    $('#drivebox2').show();
                    $('#drivebox3').show();
                    $('#sloader1').hide();
                    $('#sloader2').show();
                    pwd_certified();
                },
                error: function(error) {
                    $('#sloader1').hide();
                    alert('Failed to fetch drive23 data');
                }
            });
        }

        function pwd_certified() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_certifieddiv',
                method: 'GET',
                success: function(response) {
                    var certified_pwd = response.certified_pwd;
                    $('#certified_pwd2').text(new Intl.NumberFormat().format(certified_pwd));
                    $('#drivebox3').show();
                    $('#sloader2').hide();
                    $('#sloader3').show();
                },
                error: function(error) {
                    $('#sloader2').hide();
                    alert('Failed to fetch drive4 data');
                }
            });
        }

        function pwd_totalhemophilia() {
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_totalhemophiliadiv',
                method: 'GET',
                success: function(response) {
                    var pwd_totalhemophilia = response.pwd_totalhemophilia;
                    $('#pwd_totalhemophilia').text(new Intl.NumberFormat().format(pwd_totalhemophilia));
                    $('#pwd_totalhemophilia2').text(new Intl.NumberFormat().format(pwd_totalhemophilia2));
                    $('#typecard5').show();
                },
                error: function(error) {
                    alert('Failed to fetch drive5 data');
                }
            });
        }
    </script>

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
