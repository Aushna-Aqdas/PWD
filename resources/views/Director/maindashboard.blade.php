<?php
// header('X-Frame-Options: ALLOW-FROM https://swbm-mis.punjab.gov.pk/');
// header("Content-Security-Policy: frame-ancestors 'self' https://swbm-mis.punjab.gov.pk/;");
?>
@extends('frontside.layouts.app')
{{-- <script>
        if (window.self !== window.top) {
            // If the page is inside an iframe, hide the navbar
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelector(".sidbarContainer").style.display = "none"; // Hide the navbar
                   document.querySelector("nav.navbar").style.display = "none";
            });
        }
    </script> --}}
    {{-- <script>
        function sendHeight() {
            setTimeout(() => {
                const height = document.documentElement.scrollHeight;
                window.parent.postMessage({
                    iframeHeight: height
                }, " https://swbm-mis.punjab.gov.pk/");
            }, 100);
        }

        window.onload = sendHeight;
        window.onresize = sendHeight; // Adjust on window resize
        setInterval(sendHeight, 500); // Adjust height dynamically
    </script> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
@section('style')
    <style>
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

        .dashboard-section-header {
            background-color: #2f5f89 !important;
        }

        .dashboard-section-header .card-title {
            color: #102331 !important;
            font-size: 1.6rem;
            font-weight: 700;
        }

        .total-system-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px 18px;
            margin-bottom: 14px;
        }

        .total-system-legend-item {
            display: inline-flex;
            align-items: center;
            color: #000000;
            font-family: "Arial Black", "Segoe UI Black", Arial, sans-serif;
            font-size: 24px;
            font-weight: 900;
            line-height: 1.15;
        }

        .total-system-legend-swatch {
            width: 44px;
            height: 14px;
            margin-right: 10px;
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.15);
            flex-shrink: 0;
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


        .info-box {
            height: 120px
        }

        .info-box-text {
            font: 12px;
            margin-bottom: 0;
            /* Remove space between lines */
        }

        .info-box {
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.2);
            border-radius: 0.25rem;
            background-color: #fff;
            display: -ms-flexbox;
            display: flex;
            margin-bottom: 1rem;
            min-height: 133px;
            padding: .0.1rem;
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

        /* .info-box .info-box-icon>img {
            max-width: 100%;
        } */

        .info-box .info-box-content {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-direction: column;
            flex-direction: column;
            -ms-flex-pack: center;
            justify-content: center;
            line-height: 1;
            -ms-flex: 1;
            flex: 1;
            padding: 0 5px;
            overflow: hidden;
        }

        .info-box .info-box-number {
            display: block;
            margin-top: .25rem;
            font-weight: 400;
        }

        .info-box .progress-description,
        .info-box .info-box-text {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
        }

        .info-box-value {
            font-size: 16px;
            margin-top: 0.35rem;
            line-height: 1.2;
            font-weight: 400;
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
        /* Main Tile */
        .tile {
            
            padding: .75rem 1.25rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            font-weight: 500;
            cursor: pointer;
            min-height: 58px;
            transition: all .2s ease;
            background: #ffffff9f;
            border: 1px solid #000000;
        }
        .tile i { font-size: 1.4rem; }
        .tile.active {
            background: #e9ecef;
            border-color: #000000;
        }

        /* Arrow */
        .tile .arrow {
            margin-left: auto;
            transition: transform .2s;
            font-size: 1.1rem;
        }
        .tile.active .arrow {
            transform: rotate(180deg);
        }

        /* Expandable */
        .expandable {
            transition: max-height .3s ease, opacity .2s ease;
            overflow: hidden;
            opacity: 0;
        }
        .expandable.show { opacity: 1; }
        .expandable.collapsed { max-height: 0; }
        .expandable:not(.collapsed) { max-height: 3000px; }

        /* Subtile – Arrow on RIGHT + Left Padding */
        .fy-subtile {
            background: #ffffff;
            border: 1px solid #ced4da;
            border-radius: 1.2rem;
            margin: .5rem 0;
            padding: .6rem 1.5rem .6rem 2.5rem; /* ← LEFT PADDING */
            align-items: center;
            cursor: pointer;
            position: relative;
            transition: all .2s ease;
        }
        .fy-subtile.active {
            background: #f0f0f0;
            border-color: #adb5bd;
        }

        /* Arrow inside subtile (on right) */
        .fy-subtile .arrow {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }
        .fy-subtile.active .arrow {
            transform: translateY(-50%) rotate(180deg);
        }

        /* Table */
        .year-table {
            margin-top: .75rem;
            border-radius: .75rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
        }
    </style>
    <style>
        /* ===== Tranche card (current + expandable) ===== */
        .tr-card {
            border: 2px solid #1c2b38;
            background: linear-gradient(180deg, #f7f9fb, #eef2f5);
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,.15);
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
        .tr-expand-toggle .bi {
            transition: transform .2s ease;
        }
        .tr-expand-toggle.open .bi {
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
    <style>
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
        #loaderhc10,
        #loaderhcAss10 {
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

        @media (max-width: 1496px) and (min-width: 1060px) {
            .container {
                margin-left: 200px;
                margin-top: 20px;

            }

            #driveframehc {
                margin-right: 0px !important;
            }

            #driveframehcAss {
                margin-right: 0px !important;
            }

            #piecards {
                margin-right: 0px !important;
            }

            #driveframe {
                margin-right: 0px !important;
            }

            #appSum {
                margin-right: 0px !important;
            }

            #typebox1 {
                margin-right: 0px !important;
            }
        }

        @media (max-width: 1060px) and (min-width:701px) {
            .container {
                margin-left: 160px;
                margin-top: 20px;

            }

            #driveframehc {
                margin-right: 0px !important;
            }

            #driveframehcAss {
                margin-right: 0px !important;
            }

            #piecards {
                margin-right: 0px !important;
            }

            #driveframe {
                margin-right: 0px !important;
            }

            #appSum {
                margin-right: 0px !important;
            }

            #typebox1 {
                margin-right: 0px !important;
            }
        }

        @media (max-width: 700px) and (min-width:559px) {
            .container {
                margin-left: 16px;
                margin-top: 220px;
            }

            #driveframehc {
                margin-right: 0px !important;
            }

            #driveframehcAss {
                margin-right: 0px !important;
            }

            #piecards {
                margin-right: 0px !important;
            }

            #driveframe {
                margin-right: 0px !important;
            }

            #appSum {
                margin-right: 0px !important;
            }

            #typebox1 {
                margin-right: 0px !important;
            }
        }

        @media (max-width: 559px) and (min-width:421px) {
            .container {
                margin-left: 4px;
                margin-top: 294px;
                margin-right: 0px;

            }

            #driveframehc {
                margin-right: 0px !important;
            }

            #driveframehcAss {
                margin-right: 0px !important;
            }

            #piecards {
                margin-right: 0px !important;
            }

            #driveframe {
                margin-right: 0px !important;
            }

            #appSum {
                margin-right: 0px !important;
            }

            #typebox1 {
                margin-right: 0px !important;
            }
        }

        @media (max-width: 421px) and (min-width:400px) {
            .container {
                margin-left: 4px;
                margin-top: 335px;
                margin-right: 0px;
            }

            #driveframehc {
                margin-right: 0px !important;
            }

            #driveframehcAss {
                margin-right: 0px !important;
            }

            #piecards {
                margin-right: 0px !important;
            }

            #driveframe {
                margin-right: 0px !important;
            }

            #appSum {
                margin-right: 0px !important;
            }

            #typebox1 {
                margin-right: 0px !important;
            }
        }

        @media (max-width: 400px) {
            .container {
                margin-right: 0px;
                margin-left: 4px;
                margin-top: 935px;
            }

            #driveframehc {
                margin-right: 0px !important;
            }

            #driveframehcAss {
                margin-right: 0px !important;
            }

            #piecards {
                margin-right: 0px !important;
            }

            #driveframe {
                margin-right: 0px !important;
            }

            #appSum {
                margin-right: 0px !important;
            }

            #typebox1 {
                margin-right: 0px !important;
            }
        }
    </style>
@endsection
@section('content')
@php
    $hc = fn ($mode, $batch, $t, $s, $e = null) => route('hc.tranche', array_filter([
        'mode' => $mode, 'batch' => $batch, 't' => $t, 'start_date' => $s, 'end_date' => $e,
    ], fn ($v) => !is_null($v)));
@endphp
    @if (Route::has('login'))
        @auth
            @if (auth()->user()->hasrole('Directorpcrdp') || auth()->user()->hasrole('Secretary'))
                <div class="container">
                    {{-- hc --}}
                    <div>
                        <!-- Loader -->
                        <div id="loaderhc10"></div>

                        <!-- Main Card -->
                        <div id="driveframehc" class="card rounded-0 top mt-5"
                            style="margin-right: -150px; border: 1px solid black; box-shadow: 0 0 8px rgba(0, 0, 0, 0.5); border-radius: 10px; background: #ffffff9f; display: none;">
                            <div class="card-body" style="padding: 2.5rem;">
                                <div class="row no-gutters mx-0">
                                    <!-- Empty Column for Spacing -->
                                  <div class="col-md-2 col-lg-2 col-sm-2 text-left mt-4">
                                        <a href="/heatmap" target="_blank" class="btn btn-success mb-2">HC Heatmap</a>
                                        <a href="{{ route('feedback.stats') }}" target="_blank" class="btn btn-primary">FeedBack Stats</a>
                                    </div>


                                    <!-- Main Content Column -->
                                    <div class="col-md-7 col-lg-7 col-sm-7">
                                        <div>
                                            <!-- Title Card -->
                                            <div class="card"
                                                style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                                <h4 class="text-center"
                                                    style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                                    <b>Himmat Card Data Finalization from Field</b>
                                                </h4>
                                            </div>
                                        
            
                                            <!-- Short-listed PWDs -->
                                            <h5 id="drivebox1totalhc" class="text-center mt-5 mb-5 text-uppercase"
                                                style="display: none;">
                                                Total <b>Short-listed</b> PWDs<br>
                                                (<a id="drivebox1valuetotalhc"></a>)
                                            </h5>
                                        </div>
                                    </div>

                                    <!-- Button for Stats -->
                                    <div class="col-md-12 col-lg-2 col-sm-12 mt-4 ml-lg-0 ml-xl-0 ml-md-2 ml-sm-2 ml-xs-2">
                                        <a href="/director/himmatcardverificationstats" class="btn btn-primary ml-5 mb-2">DAB/TAB
                                            Stats</a>
                                        {{-- <a href="{{ route('cnic.record.page') }}" class="btn btn-primary">HC SPECIAL</a> --}}
                                        
                                          <a href="{{ route('sed.dashboard') }}" class="btn btn-success ml-5">SPED Dashboard</a>
                                    </div>

                                    <!-- Info Boxes -->
                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div id="sloaderhc"></div>
                                        <div id="drivebox1hc" class="info-box" style="display: none;">
                                            <span class="info-box-icon bg-success"><i class="fas fa-user"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Total Assigned <br> PWDs</strong></span>
                                                <div class="info-box-value">
                                                    <a id="drivebox1valuehc"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div id="sloader1hc"></div>
                                        <div id="drivebox2hc" class="info-box" style="display: none;">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Total Verification <br> Done</strong></span>
                                                <div class="info-box-value">
                                                    <a id="drivebox1value2hc" style="font-weight: 400;"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div id="drivebox3hc" class="info-box" style="position: relative; display: none;">
                                            <span class="info-box-icon bg-primary"><i class="fas fa-solid fa-square-check"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Verification Stats</strong></span>
                                                <div class="info-box-value">
                                                    <div class="row ml-1">
                                                        {{-- href="/director/verified-Vertification-Stats" target="_blank" --}}
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>V:</b> <a id="ddtotal_pwdhc" style="font-weight: 400;"></a>
                                                            <!-- <b>D.p:</b> <a id="dp" style="font-weight: 400;"></a> -->
                                                        </div>
                                                        <div style="display: flex; align-items: center; gap: 6px;">
                                                            <b>N.V:</b> <a id="ddapproved_pwdhc" style="font-weight: 400;"></a>
                                                            <b>I.P:</b> <a id="ddrejected_pwdhc" style="font-weight: 400;"></a>

                                                        </div>
                                                        <div style="display: flex; align-items: center; gap: 6px;">
                                                            <b>N.F:</b> <a id="ddpending_pwdhc" style="font-weight: 400;"></a>
                                                            <b>R:</b> <a id="rejected" style="font-weight: 400;"></a>
                                                        </div>
                                                        <!--     <div style="display: flex; align-items: center; gap: 6px;">
                                                                            <b>E:</b> <a id="er" style="font-weight: 400;"></a>
                                                                            <b>P.B:</b> <a id="pbop" style="font-weight: 400;"></a>
                                                                        </div> -->

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <span style="font-size: 13px; font-weight: 400;">
                                                V: Verified, N.V: Not Verified, <br>
                                                I.P: In Progress, N.F: Not Found, R: Rejected,
                                                <!-- D.P: DD pending approval,E: Error in data,P.B: Pending for BOP Account push -->
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div id="drivebox4hc" class="info-box" style="position: relative; display: none;">
                                            <span class="info-box-icon" style="background: red">
                                                <img src="{{ asset('assets/hc/icon/dead.png') }}" alt="Icon"
                                                    style="width: 30px; height: 34px;"></span>

                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Dead PWDs</strong></span>
                                                <div class="info-box-value">
                                                    <a id="drivebox1value4hc" style="font-weight: 400;"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Additional Info Boxes (Empty) -->
                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div id="sloaderhcbop"></div>
                                        <div class="info-box" style="">
                                            <span class="info-box-icon" style="background: #5dca2b">
                                                <img src="{{ asset('assets/hc/icon/pushedtobop.svg') }}" alt="Icon"
                                                    style="width: 44px; height: 44px;"></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>BOP PUSHED<br> PWDs</strong></span>
                                                <div class="info-box-value">
                                                    <a>{{ number_format($hcbop[0]->BOP_ForwardPWDs) }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div id="sloader1hcbop"></div>
                                        <div class="info-box" style="">
                                            <span class="info-box-icon" style="background: #e7e5e8">
                                                <img src="{{ asset('assets/hc/icon/accountcreated.png') }}" alt="Icon"
                                                    style="width: 66px; height: 66px;">
                                            </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>BOP Account <br> Created</strong></span>
                                                <div style="font-size: 16px;  font-weight: 400;">
                                                    <a>{{ number_format($hcbop[0]->BOP_AccountCreatedPWDs) }}</a>
                                                </div>
                                                <div style="font-size: 11px; color: rgb(74, 74, 247);">
                                                    <strong>Batch 01:</strong> {{ $batch1Acc }}
                                                    <strong>Batch 02:</strong> {{ $batch2Acc }}
                                                    <strong>Batch 03:</strong> {{ $batch3Acc }}
                                                    <strong>Batch 3-B:</strong> {{ $batch3BAcc }}

                                                    <strong>Blocked:</strong> {{ $blockedAcc }}
                                                      <strong>Batch 02(Guardians' multi-fund disbursement):</strong>{{$Batch2gCount[0]->bvs}}
                                                    </li>
                                                </div>
                                            </div>
                                        </div>

                                            <canvas id="bopAccountsChart"></canvas>
                                       
                                    </div>

                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">

                                        <div class="info-box" style="position: relative;">
                                            <span class="info-box-icon" style="background: #6d9472">
                                                <img src="{{ asset('assets/hc/icon/card.jpg') }}" alt="Icon"
                                                    style="width: 62px; height: 40px;">
                                            </span>
                                            <div class="info-box-content">
                                                <strong style="line-height: 1.5;">HimmatCard
                                                    Distribution</strong></span>
                                                <div class="info-box-value" style="font-size: 14px; position:relative;">
                                                    <div class="row ">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <a style="font-weight: 400; line-height: 1.2;"
                                                                        href="/director/himmatcard/card_distribution">
                                                                        {{ number_format($hcbop[0]->BOP_CardPWDs) ?? 0 }} /
                                                                        {{ number_format($hcbop[0]->BOP_AccountCreatedPWDs) }}
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12"
                                                    style="position: absolute; margin-top:25%; margin-left:-13px; margin-top:70px;">
                                                    <a style="line-height: 1.1; font-size: 14px; "
                                                        href="/himmatcard/distributedcards">
                                                        ({{ number_format(($hcbop[0]->BOP_CardPWDs / $hcbop[0]->BOP_AccountCreatedPWDs) * 100, 2) }}%)
                                                        &nbsp; &nbsp; Breakdown
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div class="info-box" style="position: relative;">
                                            <span class="info-box-icon " style="background: #ca682b">
                                                <img src="{{ asset('assets/hc/icon/amounttopup.svg') }}" alt="Icon"
                                                    style="width: 44px; height: 44px; color: white;"></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>HimmatCard<br>Cash
                                                        Transaction</strong></span>
                                                <div style="font-size: 15px;">
                                                    <a href="{{ route('hc.division') }}" style="font-weight: 400;">
                                                        {{ number_format($hcbop[0]->totalCount) ?? 0 }} / 
                                                        <span style="text-decoration: underline; cursor: pointer;">
                                                            100,000
                                                        </span>
                                                    </a>
                                                </div>
                                                <div style="font-size: 14px; color: rgb(74, 74, 247);">
                                                    <strong>Batch 01:</strong>
                                                    {{ number_format($hcbop[0]->Batch1Count) ?? 0 }}  / 40,000<br>
                                                    <strong>Batch 02:</strong>
                                                    {{ number_format($hcbop[0]->Batch2Count) ?? 0 }} / 25,000<br>
                                                    <strong>Batch 03-A:</strong>
                                                    {{ number_format($hcbop[0]->Batch3Count) ?? 0 }} / 20,000
                                                    <strong>Batch 03-B:</strong>
                                                    {{ number_format($hcbop[0]->Batch3BCount) ?? 0 }} / 15,000
                                                </div>

                                            </div>

                                        </div>
                                            <canvas id="himmatTransactionsChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        // Data for BOP Accounts Created
                        const bopAccountsData = @json($genderStatsBOPAccounts);
                        const bopLabels = bopAccountsData.map(item => item.gender);
                        const bopCounts = bopAccountsData.map(item => item.count);

                        const bopAccountsChart = new Chart(document.getElementById('bopAccountsChart'), {
                            type: 'pie',
                            data: {
                                labels: bopLabels,
                                datasets: [{
                                    data: bopCounts,
                                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
                                }]
                            }
                        });

                        // Data for Himmat Card Transactions
                        const himmatTransactionsData = @json($genderStatsTransactions);
                        const himmatLabels = himmatTransactionsData.map(item => item.gender);
                        const himmatCounts = himmatTransactionsData.map(item => item.count);

                        const himmatTransactionsChart = new Chart(document.getElementById('himmatTransactionsChart'), {
                            type: 'pie',
                            data: {
                                labels: himmatLabels,
                                datasets: [{
                                    data: himmatCounts,
                                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
                                }]
                            }
                        });
                    </script>

<div class="container mt-4" style="margin-left: -20px; ">

    <div class="row g-3" style="margin-right: -200px">

        <!-- FISCAL YEAR -->
        <div class="col-12" style="margin-right: -150px;">
            <div class="tile" data-bs-toggle="collapse" data-bs-target="#fyMainContent" id="mainFiscalTile">
                <i class="bi bi-calendar3 text-primary"></i>
                <span>HimmatCard Year Wise Data</span>
                <i class="bi bi-chevron-down arrow"></i>
            </div>

            <!-- Subtiles Container -->
            <div class="collapse expandable" id="fyMainContent">
                <div class="mt-3">

                    <!-- FY 2024-2025 -->
                    <div class="fy-subtile" data-bs-toggle="collapse" data-bs-target="#fy2024Table">
                        <i class="bi bi-calendar-week text-primary"></i>
                        <span>FY 2024-2025</span>
                        <i class="bi bi-chevron-down arrow"></i>
                    </div>

                    <div class="collapse expandable" id="fy2024Table">
                        <div class="year-table">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr><th>Month</th><th>Total Target</th><th>Successful Top-upped Cash</th><th>Rectify at BOP</th></tr>
                                </thead>
                                <tbody id="fy2024Data"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- FY 2025-2026 -->
                    <div class="fy-subtile" data-bs-toggle="collapse" data-bs-target="#fy2025Table">
                        <i class="bi bi-calendar-week text-primary"></i>
                        <span>FY 2025-2026</span>
                        <i class="bi bi-chevron-down arrow"></i>
                    </div>

                    <div class="collapse expandable" id="fy2025Table">
                        <div class="year-table">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr><th>Month</th><th>Total Target</th><th>Successful Top-upped Cash</th><th>Rectify at BOP</th></tr>
                                </thead>
                                <tbody id="fy2025Data"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- FY 2026-2027 -->
                    <div class="fy-subtile" data-bs-toggle="collapse" data-bs-target="#fy2026Table">
                        <i class="bi bi-calendar-week text-primary"></i>
                        <span>FY 2026-2027</span>
                        <i class="bi bi-chevron-down arrow"></i>
                    </div>

                    <div class="collapse expandable" id="fy2026Table">
                        <div class="year-table">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr><th>Month</th><th>Total Target</th><th>Successful Top-upped Cash</th><th>Rectify at BOP</th></tr>
                                </thead>
                                <tbody id="fy2026Data"></tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- ALL TRANCHES -->
        <div class="col-12" style="margin-right: -150px;">
            <div class="tile" data-bs-toggle="collapse" data-bs-target="#allTranchesContent">
                <i class="bi bi-list-check text-success"></i>
                <span>HimmatCard All Tranches Data</span>
                <i class="bi bi-chevron-down arrow"></i>
            </div>

            <div class="collapse expandable" id="allTranchesContent">
                <div class="card border-0 shadow-sm mt-2">
                    <div class="card-body">
                        <h5>All Tranches content goes here…</h5>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Handle all collapse tiles
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(tile => {
        const targetId = tile.getAttribute('data-bs-target');
        const target = document.querySelector(targetId);

        // Prevent subtile click from bubbling to main tile
        if (tile.classList.contains('fy-subtile')) {
            tile.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }

        target.addEventListener('shown.bs.collapse', () => {
            tile.classList.add('active');
            target.classList.add('show');
        });

        target.addEventListener('hidden.bs.collapse', () => {
            tile.classList.remove('active');
            target.classList.remove('show');
        });
    });

    // Load API
    fetch('/api/hc/year')
        .then(r => r.json())
        .then(data => renderFiscalYears(data.batchdata))
        .catch(err => console.error('API error:', err));
});

function formatValue(val) {
    if (val == null || typeof val === 'object') return '';
    return Number(val).toLocaleString();
}

function renderFiscalYears(batchData) {
    const fy24 = document.getElementById('fy2024Data'); fy24.innerHTML = '';
    (batchData.FY_2024_2025?.months || []).forEach(m => {
        fy24.innerHTML += `<tr>
            <td>${m.month}</td>
            <td>${formatValue(m.total)}</td>
            <td>${formatValue(m.successful)}</td>
            <td>${formatValue(m.Pending)}</td>
        </tr>`;
    });

    const fy25 = document.getElementById('fy2025Data'); fy25.innerHTML = '';
    (batchData.FY_2025_2026?.months || []).forEach(m => {
        fy25.innerHTML += `<tr>
            <td>${m.month}</td>
            <td>${formatValue(m.total)}</td>
            <td>${formatValue(m.successful)}</td>
            <td>${formatValue(m.Pending)}</td>
        </tr>`;
    });

    const fy26 = document.getElementById('fy2026Data'); fy26.innerHTML = '';
    (batchData.FY_2026_2027?.months || []).forEach(m => {
        fy26.innerHTML += `<tr>
            <td>${m.month}</td>
            <td>${formatValue(m.total)}</td>
            <td>${formatValue(m.successful)}</td>
            <td>${formatValue(m.Pending)}</td>
        </tr>`;
    });
}
</script>
    <!-- Bootstrap JS and Popper.js for the collapse functionality -->

  <div>
                    <div id="loaderhcAss" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span> <!-- for Bootstrap 5 -->
                    </div>
                  </div>


                <div id="topup-container" style="display: none;">
                    <div class="card rounded-0 top mt-5" 
                            style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
                            <div class="card-body" style="padding: 2.5rem;">
                                <div class="row no-gutters mx-0">
                                    <div class="col-md-2 col-lg-2 col-sm-2">
                                    </div>
                                    <div class="col-md-7 col-lg-7 col-sm-7">
                                        <div class="">
                                            <div class="card"
                                                style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px;  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                                <h4 class="text-center"
                                                    style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                                    <b> Top UP Successful Credit </b>
                                                </h4>
                                            </div>

                                           
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-sm-1"></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3  p-2">
 <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon " style="background: #28a745">
                                                <i class="fa fa-check-circle" style="width: 44px; height: 44px; color: white;"></i>
                                               
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                       Batch 1

                                                    </strong></span>
                                                <div class="info-box-value">
                                                    <a style="font-weight:400" href="{{ route('batch.paidUsers', ['id' => 1]) }}" id="cr1"  target="_blank">
                                                    </a>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: #007bff">
                                            <i class="fas fa-hourglass-half" style="width: 44px; height: 44px; color: white;"></i>
                                                
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                        Batch 2
                                                    </strong>
                                                </span>
                                                <div class="info-box-value">
                                                    <a href="{{ $hc('topup','2',1,'2024-08-06') }}" style="font-weight:400" id="cr1b2" target="_blank">
                                                    
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        
                                      <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: #ca682b">
                                            <i class="fas fa-cogs" style="width: 44px; height: 44px; color: white;"></i>
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                    Batches</strong>
                                                </span>
                                                <div style="font-size: 14px; color: rgb(74, 74, 247);">
                                                    <strong>Batch 1:</strong>
                                                   <a>40,000</a><br>
                                                    <strong>Batch 2:</strong>
                                                    <a>25,000</a><br>
                                                    <strong>Batch 3:</strong>
                                                    <a>20,000</a><br>
                                                     <strong>Batch 3-B:</strong>
                                                    <a>15,000</a>



                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">
                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon" style="background: #FF0000">
                                                <i class="fas fa-exclamation-triangle" style="width: 44px; height: 44px; color: white;"></i>
                                            </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">
                                                    <strong>Batch issues
                                                    </strong>
                                                </span>
                                                <div style="margin-top: 10px; font-size: 14px; text-align: left;">
                                                    <a href="{{ route('bvs.report') }}" style="font-weight:400" target="_blank">
                                                        HC ISSUES
                                                    </a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                               
                                </div>

                            </div>
                        </div>
                    </div>
                
                    
      <script>
document.addEventListener("DOMContentLoaded", function () {
    const loader = document.getElementById('loaderhcAss');
    const container = document.getElementById('topup-container');

    loader.style.display = 'block';

    fetch('/api/hc/topup-successful')
        .then(response => response.json())
        .then(data => {
            document.getElementById('cr1').textContent = new Intl.NumberFormat().format(data.cr1);
            document.getElementById('cr1b2').textContent = new Intl.NumberFormat().format(data.cr1b2);
            loader.style.display = 'none';
            container.style.display = 'block';
        })
        .catch(error => {
            loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
            console.error('Error fetching data:', error);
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


                <div id="tranch-container" style="display: none;">
                    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss"
                            style="margin-right:-150px;">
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
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#28a745;">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Successful TopUP</div>
                                                <div class="tr-stat-value"><a id="c9" style="color:inherit; text-decoration:none;" href="{{ $hc('topup','1',9,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#fd7e14;">
                                                <i class="fas fa-arrow-up"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Debit</div>
                                                <div class="tr-stat-value"><a id="d9" style="color:inherit; text-decoration:none;" href="{{ $hc('debit','1',9,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#dc3545;">
                                                <i class="fas fa-times-circle"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                                <div class="tr-stat-value"><a id="r9" style="color:inherit; text-decoration:none;" href="{{ $hc('rejected','1',9,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#ffc107;">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Pending in Reconcile</div>
                                                <div class="tr-stat-value"><a id="pending9" style="color:inherit; text-decoration:none;" href="{{ $hc('pending','1',9,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- EXPAND TOGGLE -->
                                <div class="tr-expand-toggle" onclick="trToggle(this,'b1-expand')">
                                    <span>ALL Tranches</span>
                                    <i class="bi bi-chevron-down"></i>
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
                                                    <th>Pending</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Tranche 1</td>
                                                    <td><a id="c1" href="{{ route('batch.paidUsers', ['id' => 1]) }}" target="_blank"></a></td>
                                                    <td><a id="d1" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 2</td>
                                                    <td><a id="c2" href="{{ $hc('topup','1',2,'2025-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="d2" href="{{ $hc('debit','1',2,'2025-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="r2" href="{{ $hc('rejected','1',2,'2025-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="pending2" href="{{ $hc('pending','1',2,'2025-01-01') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 3</td>
                                                    <td><a id="c3" href="{{ $hc('topup','1',3,'2025-03-24') }}" target="_blank"></a></td>
                                                    <td><a id="d3" href="{{ $hc('debit','1',3,'2025-03-24') }}" target="_blank"></a></td>
                                                    <td><a id="r3" href="{{ $hc('rejected','1',3,'2025-03-24') }}" target="_blank"></a></td>
                                                    <td><a id="pending3" href="{{ $hc('pending','1',3,'2025-03-24') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 4</td>
                                                    <td><a id="c4" href="{{ $hc('topup','1',4,'2025-05-15') }}" target="_blank"></a></td>
                                                    <td><a id="d4" href="{{ $hc('debit','1',4,'2025-05-15') }}" target="_blank"></a></td>
                                                    <td><a id="r4" href="{{ $hc('rejected','1',4,'2025-05-15') }}" target="_blank"></a></td>
                                                    <td><a id="pending4" href="{{ $hc('pending','1',4,'2025-05-15') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 5</td>
                                                    <td><a id="c5" href="{{ $hc('topup','1',5,'2025-10-09') }}" target="_blank"></a></td>
                                                    <td><a id="d5" href="{{ $hc('debit','1',5,'2025-10-09') }}" target="_blank"></a></td>
                                                    <td><a id="r5" href="{{ $hc('rejected','1',5,'2025-10-09') }}" target="_blank"></a></td>
                                                    <td><a id="pending5" href="{{ $hc('pending','1',5,'2025-10-09') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 6</td>
                                                    <td><a id="c6" href="{{ $hc('topup','1',6,'2026-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="d6" href="{{ $hc('debit','1',6,'2026-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="r6" href="{{ $hc('rejected','1',6,'2026-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="pending6" href="{{ $hc('pending','1',6,'2026-01-01') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 7</td>
                                                    <td><a id="c7" href="{{ $hc('topup','1',7,'2026-04-28') }}" target="_blank"></a></td>
                                                    <td><a id="d7" href="{{ $hc('debit','1',7,'2026-04-28') }}" target="_blank"></a></td>
                                                    <td><a id="r7" href="{{ $hc('rejected','1',7,'2026-04-28') }}" target="_blank"></a></td>
                                                    <td><a id="pending7" href="{{ $hc('pending','1',7,'2026-04-28') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 8</td>
                                                    <td><a id="c8" href="{{ $hc('topup','1',8,'2026-06-18') }}" target="_blank"></a></td>
                                                    <td><a id="d8" href="{{ $hc('debit','1',8,'2026-06-18') }}" target="_blank"></a></td>
                                                    <td><a id="r8" href="{{ $hc('rejected','1',8,'2026-06-18') }}" target="_blank"></a></td>
                                                    <td><a id="pending8" href="{{ $hc('pending','1',8,'2026-06-18') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr class="tr-row-current">
                                                    <td>Tranche 9 (current)</td>
                                                    <td id="c9-dup"></td>
                                                    <td id="d9-dup"></td>
                                                    <td id="r9-dup"></td>
                                                    <td id="pending9-dup"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <script>
                    function trToggle(el, bodyId) {
                        el.classList.toggle('open');
                        document.getElementById(bodyId).classList.toggle('open');
                    }
                    document.addEventListener('DOMContentLoaded', function () {
                        const loader = document.getElementById('loaderhcAss10');
                        const container = document.getElementById('tranch-container');

                        loader.style.display = 'block';

                        fetch('/api/get-batch1-data')
                            .then(response => response.json())
                            .then(data => {
                                console
                                loader.style.display = 'none';
                                container.style.display = 'block';

                                document.getElementById('c1').textContent = new Intl.NumberFormat().format(data.c1);
                                document.getElementById('d1').textContent = new Intl.NumberFormat().format(data.d1);

                                document.getElementById('c2').textContent = new Intl.NumberFormat().format(data.c2);
                                document.getElementById('c3').textContent = new Intl.NumberFormat().format(data.c3);
                                document.getElementById('c4').textContent = new Intl.NumberFormat().format(data.c4);
                                document.getElementById('c5').textContent = new Intl.NumberFormat().format(data.c5);
                                 document.getElementById('c6').textContent = new Intl.NumberFormat().format(data.c6);
                                  document.getElementById('c7').textContent = new Intl.NumberFormat().format(data.c7);
                                  document.getElementById('c8').textContent = new Intl.NumberFormat().format(data.c8);
                                  document.getElementById('c9').textContent = new Intl.NumberFormat().format(data.c9);



                                document.getElementById('d2').textContent = new Intl.NumberFormat().format(data.d2);
                                document.getElementById('d3').textContent = new Intl.NumberFormat().format(data.d3);
                                document.getElementById('d4').textContent = new Intl.NumberFormat().format(data.d4);
                                document.getElementById('d5').textContent = new Intl.NumberFormat().format(data.d5);
                                document.getElementById('d6').textContent = new Intl.NumberFormat().format(data.d6);
                                document.getElementById('d7').textContent = new Intl.NumberFormat().format(data.d7);
                                document.getElementById('d8').textContent = new Intl.NumberFormat().format(data.d8);
                                document.getElementById('d9').textContent = new Intl.NumberFormat().format(data.d9);


                                document.getElementById('r2').textContent = new Intl.NumberFormat().format(data.r2);
                                document.getElementById('r3').textContent = new Intl.NumberFormat().format(data.r3);
                                document.getElementById('r4').textContent = new Intl.NumberFormat().format(data.r4);
                                document.getElementById('r5').textContent = new Intl.NumberFormat().format(data.r5);
                                document.getElementById('r6').textContent = new Intl.NumberFormat().format(data.r6);
                                    document.getElementById('r7').textContent = new Intl.NumberFormat().format(data.r7);
                                document.getElementById('r8').textContent = new Intl.NumberFormat().format(data.r8);
                                document.getElementById('r9').textContent = new Intl.NumberFormat().format(data.r9);
                                document.getElementById('pending2').textContent = new Intl.NumberFormat().format(data.pending2);
                                document.getElementById('pending3').textContent = new Intl.NumberFormat().format(data.pending3);
                                document.getElementById('pending4').textContent = new Intl.NumberFormat().format(data.pending4);
                                document.getElementById('pending5').textContent = new Intl.NumberFormat().format(data.pending5);
                                document.getElementById('pending6').textContent = new Intl.NumberFormat().format(data.pending6);
                                   document.getElementById('pending7').textContent = new Intl.NumberFormat().format(data.pending7);
                                document.getElementById('pending8').textContent = new Intl.NumberFormat().format(data.pending8);
                                document.getElementById('pending9').textContent = new Intl.NumberFormat().format(data.pending9);

                                // mirror current tranche (9) values into the summary row duplicates
                                document.getElementById('c9-dup').textContent = document.getElementById('c9').textContent;
                                document.getElementById('d9-dup').textContent = document.getElementById('d9').textContent;
                                document.getElementById('r9-dup').textContent = document.getElementById('r9').textContent;
                                document.getElementById('pending9-dup').textContent = document.getElementById('pending9').textContent;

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
    <div id="loaderhcAss10"></div>
    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss"
        style="margin-right:-150px;">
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
                <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                    <div class="tr-stat-box">
                        <span class="tr-stat-icon" style="background:#28a745;">
                            <i class="fas fa-check-circle"></i>
                        </span>
                        <div>
                            <div class="tr-stat-label">Successful TopUP</div>
                            <div class="tr-stat-value"><a id="b2c8" style="color:inherit; text-decoration:none;" href="	{{ $hc('topup','2',8,'2026-09-01') }}" target="_blank">{{$creditb2trans8}}</a></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                    <div class="tr-stat-box">
                        <span class="tr-stat-icon" style="background:#fd7e14;">
                            <i class="fas fa-arrow-up"></i>
                        </span>
                        <div>
                            <div class="tr-stat-label">Debit</div>
                            <div class="tr-stat-value"><a id="b2d8" style="color:inherit; text-decoration:none;" href="{{ $hc('debit','2',8,'2026-09-01') }}" target="_blank">{{$debit2trans8}}</a></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                    <div class="tr-stat-box">
                        <span class="tr-stat-icon" style="background:#dc3545;">
                            <i class="fas fa-times-circle"></i>
                        </span>
                        <div>
                            <div class="tr-stat-label">Rejected (Need to Replace)</div>
                            <div class="tr-stat-value"><a id="b2r8" style="color:inherit; text-decoration:none;" href="{{ $hc('rejected','2',8,'2026-09-01') }}" target="_blank">{{$rejectedtrans8b2[0]->c}}</a></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                    <div class="tr-stat-box">
                        <span class="tr-stat-icon" style="background:#ffc107;">
                            <i class="fas fa-clock"></i>
                        </span>
                        <div>
                            <div class="tr-stat-label">Pending in Reconcile</div>
                            <div class="tr-stat-value"><a style="color:inherit; text-decoration:none;" href="{{ $hc('pending','2',8,'2026-09-01') }}" target="_blank">{{ 25000 - $creditb2trans8 }}</a></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- EXPAND TOGGLE -->
            <div class="tr-expand-toggle" onclick="trToggle(this,'b2-expand')">
                <span>ALL Tranches</span>
                <i class="bi bi-chevron-down"></i>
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
                                <th>Pending</th>
                            </tr>
                        </thead>
                        <tbody>
                           <tr>
                                <td>Tranche 1</td>
                                <td><a href="{{ $hc('topup','2',1,'2024-08-06') }}" target="_blank">{{$creditb2trans1}}</a></td>
                                <td><a href="{{ $hc('debit','2',1,'2024-08-06') }}" target="_blank">{{ number_format($hcbop[0]->Batch2Count) ?? 0 }}</a></td>
                                <td>0</td>
                                <td>0</td>
                            </tr>
                            <tr>
                                <td>Tranche 2</td>
                                <td><a href="{{ $hc('topup','2',2,'2025-03-28') }}" target="_blank">{{$creditb2trans2}}</a></td>
                                <td><a href="{{ $hc('debit','2',2,'2025-03-28') }}" target="_blank">{{$debit2trans2}}</a></td>
                                <td><a href="{{ $hc('rejected','2',2,'2025-03-28') }}" target="_blank">{{$rejectedtrans2b2[0]->c}}</a></td>
                                <td><a href="{{ $hc('pending','2',2,'2025-03-28') }}" target="_blank">{{ 25000 - $creditb2trans2 }}</a></td>
                            </tr>
                            <tr>
                                <td>Tranche 3</td>
                                <td><a href="{{ $hc('topup','2',3,'2025-05-19') }}" target="_blank">{{$creditb2trans3}}</a></td>
                                <td><a href="{{ $hc('debit','2',3,'2025-05-19') }}" target="_blank">{{$debit2trans3}}</a></td>
                                <td><a href="{{ $hc('rejected','2',3,'2025-05-19') }}" target="_blank">{{$rejectedtrans3b2[0]->c}}</a></td>
                                <td><a href="{{ $hc('pending','2',3,'2025-05-19') }}" target="_blank">{{ 25000 - $creditb2trans3 }}</a></td>
                            </tr>
                            <tr>
                                <td>Tranche 4</td>
                                <td><a href="{{ $hc('topup','2',4,'2025-10-09') }}" target="_blank">{{$creditb2trans4}}</a></td>
                                <td><a href="{{ $hc('debit','2',4,'2025-10-09') }}" target="_blank">{{$debit2trans4}}</a></td>
                                <td><a href="{{ $hc('rejected','2',4,'2025-10-09') }}" target="_blank">{{$rejectedtrans4b2[0]->c}}</a></td>
                                <td><a href="{{ $hc('pending','2',4,'2025-10-09') }}" target="_blank">{{ 25000 - $creditb2trans4 }}</a></td>
                            </tr>
                            <tr>
                                <td>Tranche 5</td>
                                <td><a href="{{ $hc('topup','2',5,'2026-01-01') }}" target="_blank">{{$creditb2trans5}}</a></td>
                                <td><a href="{{ $hc('debit','2',5,'2026-01-01') }}" target="_blank">{{$debit2trans5}}</a></td>
                                <td><a href="{{ $hc('rejected','2',5,'2026-01-01') }}" target="_blank">{{$rejectedtrans5b2[0]->c}}</a></td>
                                <td><a href="{{ $hc('pending','2',5,'2026-01-01') }}" target="_blank">{{ 25000 - $creditb2trans5 }}</a></td>
                            </tr>
                            <tr>
                                <td>Tranche 6</td>
                                <td><a href="{{ $hc('topup','2',6,'2026-04-28') }}" target="_blank">{{$creditb2trans6}}</a></td>
                                <td><a href="{{ $hc('debit','2',6,'2026-04-28') }}" target="_blank">{{$debit2trans6}}</a></td>
                                <td><a href="{{ $hc('rejected','2',6,'2026-04-28') }}" target="_blank">{{$rejectedtrans6b2[0]->c}}</a></td>
                                <td><a href="{{ $hc('pending','2',6,'2026-04-28') }}" target="_blank">{{ 25000 - $creditb2trans6 }}</a></td>
                            </tr>
                            <tr>
                                <td>Tranche 7</td>
                                <td><a href="{{ $hc('topup','2',7,'2026-06-18') }}" target="_blank">{{$creditb2trans7}}</a></td>
                                <td><a href="{{ $hc('debit','2',7,'2026-06-18') }}" target="_blank">{{$debit2trans7}}</a></td>
                                <td><a href="{{ $hc('rejected','2',7,'2026-06-18') }}" target="_blank">{{$rejectedtrans7b2[0]->c}}</a></td>
                                <td><a href="{{ $hc('pending','2',7,'2026-06-18') }}" target="_blank">{{ 25000 - $creditb2trans7 }}</a></td>
                            </tr>
                            <tr class="tr-row-current">
                                <td>Tranche 8 (current)</td>
                                <td>{{$creditb2trans8}}</td>
                                <td>{{$debit2trans8}}</td>
                                <td>{{$rejectedtrans8b2[0]->c}}</td>
                                <td>{{ 25000 - $creditb2trans8 }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
                        <div>
                         <div id="loaderhcAss10" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span> 
                    </div>
                  </div>


                <div id="tranch3container3" style="display: none;">
                    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss"
                            style="margin-right:-150px;">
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
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#28a745;">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Successful TopUP</div>
                                                <div class="tr-stat-value"><a id="cr3t5" style="color:inherit; text-decoration:none;" href="{{ $hc('topup','3A',5,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#fd7e14;">
                                                <i class="fas fa-arrow-up"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Debit</div>
                                                <div class="tr-stat-value"><a id="d5b3" style="color:inherit; text-decoration:none;" href="{{ $hc('debit','3A',5,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#dc3545;">
                                                <i class="fas fa-times-circle"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                                <div class="tr-stat-value">0</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#ffc107;">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                            <div>
                                            <div class="tr-stat-label">Pending in Reconcile</div>
                                            <div class="tr-stat-value"><a id="pend3t5" style="color:inherit; text-decoration:none;" href="{{ $hc('pending','3A',5,'2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- EXPAND TOGGLE -->
                                <div class="tr-expand-toggle" onclick="trToggle(this,'b3-expand')">
                                    <span>ALL Tranches</span>
                                    <i class="bi bi-chevron-down"></i>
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
                                                    <th>Pending</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                               <tr>
                                                    <td>Tranche 1</td>
                                                    <td><a id="cr3t1" href="{{ $hc('topup','3A',1,'2024-09-30') }}" target="_blank"></a></td>
                                                    <td><a id="db3" href="{{ $hc('debit','3A',1,'2024-09-30') }}" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 2</td>
                                                    <td><a id="cr3t2" href="{{ $hc('topup','3A',2,'2026-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="d2b3" href="{{ $hc('debit','3A',2,'2026-01-01') }}" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td><a id="pend3t2" href="{{ $hc('pending','3A',2,'2026-01-01') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 3</td>
                                                    <td><a id="cr3t3" href="{{ $hc('topup','3A',3,'2026-04-28') }}" target="_blank"></a></td>
                                                    <td><a id="d3b3" href="{{ $hc('debit','3A',3,'2026-04-28') }}" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td><a id="pend3t3" href="{{ $hc('pending','3A',3,'2026-04-28') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 4</td>
                                                    <td><a id="cr3t4" href="{{ $hc('topup','3A',4,'2026-06-18') }}" target="_blank"></a></td>
                                                    <td><a id="d4b3" href="{{ $hc('debit','3A',4,'2026-06-18') }}" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td><a id="pend3t4" href="{{ $hc('pending','3A',4,'2026-06-18') }}" target="_blank"></a></td>

                                                </tr>
                                                <tr class="tr-row-current">
                                                    <td>Tranche 5 (current)</td>
                                                    <td id="cr3t5-dup"></td>
                                                    <td id="d5b3-dup"></td>
                                                    <td>0</td>
                                                    <td id="pend3t5-dup"></td>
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
                        const loader = document.getElementById('loaderhcAss10');
                        const container = document.getElementById('tranch3container3');

                        loader.style.display = 'block';

                        fetch('/api/get3-batch3-data3')
                            .then(response => response.json())
                            .then(data => {
                                console
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                const fmt = v => new Intl.NumberFormat().format(v ?? 0);

                                document.getElementById('cr3t1').textContent = new Intl.NumberFormat().format(data.cr3t1);
                                document.getElementById('cr3t2').textContent = new Intl.NumberFormat().format(data.cr3t2);
                                 document.getElementById('cr3t3').textContent = new Intl.NumberFormat().format(data.cr3t3);
                                document.getElementById('cr3t4').textContent = new Intl.NumberFormat().format(data.cr3t4);
                                document.getElementById('cr3t5').textContent = new Intl.NumberFormat().format(data.cr3t5);
                                document.getElementById('db3').textContent = new Intl.NumberFormat().format(data.db3);
                                document.getElementById('d2b3').textContent = new Intl.NumberFormat().format(data.d2b3);
                                document.getElementById('d3b3').textContent = new Intl.NumberFormat().format(data.d3b3);
                                document.getElementById('d4b3').textContent = new Intl.NumberFormat().format(data.d4b3);
                                document.getElementById('d5b3').textContent = new Intl.NumberFormat().format(data.d5b3);
                                document.getElementById('pend3t2').textContent = fmt(data.pend3t2);
                                document.getElementById('pend3t3').textContent = fmt(data.pend3t3);
                                document.getElementById('pend3t4').textContent = fmt(data.pend3t4);
                                document.getElementById('pend3t5').textContent = fmt(data.pend3t5);
                                document.getElementById('pend3t5-dup').textContent = document.getElementById('pend3t5').textContent;

                                // mirror current tranche (5) values into summary row duplicates
                                document.getElementById('cr3t5-dup').textContent = document.getElementById('cr3t5').textContent;
                                document.getElementById('d5b3-dup').textContent = document.getElementById('d5b3').textContent;
                            })
                            .catch(error => {
                                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                                console.error('Error fetching batch 3 data:', error);
                            });
                    });
                </script>
</div>
                        <div>
                         <div id="loaderhcAss10" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span> 
                    </div>
                  </div>


                <div id="tranch3container3B" style="display: none;">
                    <div class="tr-card rounded-0 top mt-5" id="driveframehcAss"
                            style="margin-right:-150px;">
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
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#28a745;">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Successful TopUP</div>
                                                <div class="tr-stat-value"><a id="cr3t4B" style="color:inherit; text-decoration:none;" href="{{ $hc('topup','3B',4,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#fd7e14;">
                                                <i class="fas fa-arrow-up"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Debit</div>
                                                <div class="tr-stat-value"><a id="d4b3B" style="color:inherit; text-decoration:none;" href="{{ $hc('debit','3B',4,'2026-09-01') }}" target="_blank"></a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#dc3545;">
                                                <i class="fas fa-times-circle"></i>
                                            </span>
                                            <div>
                                                <div class="tr-stat-label">Rejected (Need to Replace)</div>
                                                <div class="tr-stat-value">0</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 col-sm-6 p-2">
                                        <div class="tr-stat-box">
                                            <span class="tr-stat-icon" style="background:#ffc107;">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                          <div class="tr-stat-label">Pending in Reconcile</div>
                                            <div class="tr-stat-value"><a id="pend3Bt4" style="color:inherit; text-decoration:none;" href="{{ $hc('pending','3B',4,'2026-09-01') }}" target="_blank"></a></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- EXPAND TOGGLE -->
                                <div class="tr-expand-toggle" onclick="trToggle(this,'b3B-expand')">
                                    <span>ALL Tranches</span>
                                    <i class="bi bi-chevron-down"></i>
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
                                                    <th>Pending</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Tranche 1</td>
                                                    <td><a id="cr3t1B" href="{{ $hc('topup','3B',1,'2025-01-01') }}" target="_blank"></a></td>
                                                    <td><a id="db3B" href="{{ $hc('debit','3B',1,'2025-01-01') }}" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 2</td>
                                                    <td><a id="cr3t2B" href="{{ $hc('topup','3B',2,'2026-01-09') }}" target="_blank"></a></td>
                                                    <td><a id="d2b3B" href="{{ $hc('debit','3B',2,'2026-01-09') }}" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td><a id="pend3Bt2" href="{{ $hc('pending','3B',2,'2026-01-09') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr>
                                                    <td>Tranche 3</td>
                                                    <td><a id="cr3t3B" href="{{ $hc('topup','3B',3,'2026-04-28') }}" target="_blank"></a></td>
                                                    <td><a id="d3b3B" href="{{ $hc('debit','3B',3,'2026-04-28') }}" target="_blank"></a></td>
                                                    <td>0</td>
                                                    <td><a id="pend3Bt3" href="{{ $hc('pending','3B',3,'2026-04-28') }}" target="_blank"></a></td>
                                                </tr>
                                                <tr class="tr-row-current">
                                                    <td>Tranche 4 (current)</td>
                                                    <td id="cr3t4B-dup"></td>
                                                    <td id="d4b3B-dup"></td>
                                                    <td>0</td>
                                                    <td id="pend3Bt4-dup"></td>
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
                        const loader = document.getElementById('loaderhcAss10');
                        const container = document.getElementById('tranch3container3B');

                        loader.style.display = 'block';

                        fetch('/api/get3B-batch3B-data3B')
                            .then(response => response.json())
                            .then(data => {
                                console
                                loader.style.display = 'none';
                                container.style.display = 'block';
                                const fmt = v => new Intl.NumberFormat().format(v ?? 0);

                                document.getElementById('cr3t1B').textContent = new Intl.NumberFormat().format(data.cr3t1B);
                                document.getElementById('cr3t2B').textContent = new Intl.NumberFormat().format(data.cr3t2B);
                                document.getElementById('cr3t3B').textContent = new Intl.NumberFormat().format(data.cr3t3B);
                                document.getElementById('cr3t4B').textContent = new Intl.NumberFormat().format(data.cr3t4B);
                                document.getElementById('db3B').textContent = new Intl.NumberFormat().format(data.db3B);
                                document.getElementById('d2b3B').textContent = new Intl.NumberFormat().format(data.d2b3B);
                                document.getElementById('d3b3B').textContent = new Intl.NumberFormat().format(data.d3b3B);
                                document.getElementById('d4b3B').textContent = new Intl.NumberFormat().format(data.d4b3B);
                                document.getElementById('pend3Bt2').textContent = fmt(data.pend3Bt2);
                                document.getElementById('pend3Bt3').textContent = fmt(data.pend3Bt3);
                                document.getElementById('pend3Bt4').textContent = fmt(data.pend3Bt4);
                                document.getElementById('pend3Bt4-dup').textContent = document.getElementById('pend3Bt4').textContent;

                                // mirror current tranche (4) values into summary row duplicates
                                document.getElementById('cr3t4B-dup').textContent = document.getElementById('cr3t4B').textContent;
                                document.getElementById('d4b3B-dup').textContent = document.getElementById('d4b3B').textContent;
                            })
                            .catch(error => {
                                loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
                                console.error('Error fetching batch 3 data:', error);
                            });
                    });
                </script>
</div>
                    {{-- HC Assistive Devices --}}
                    <div>
                        <div id="loaderhcAss10"></div>
                        <div class="card rounded-0 top mt-5" id="driveframehcAss"
                            style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
                            <div class="card-body" style="padding: 2.5rem;">
                                <div class="row no-gutters mx-0">
                                    <div class="col-md-2 col-lg-2 col-sm-2">
                                    </div>
                                    <div class="col-md-7 col-lg-7 col-sm-7">
                                        <div class="">
                                            <div class="card"
                                                style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px;  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                                <h4 class="text-center"
                                                    style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                                    <b> Assistive Device for PWD </b>
                                                </h4>
                                            </div>

                                            <h5 class="text-center mt-5 mb-5 text-uppercase" id="drivebox1totalhcAss">
                                                <b>Assistive</b> Device Requests from (12-July-2024) Till Today
                                                <br>
                                                (<a style="#" id="drivebox1valuetotalhcAss">
                                                    <b><strong>{{ $assistiveDevicesCount[4]->device_count }}</strong></b>
                                                </a>)
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-sm-1"></div>
                                    <div class="col-md-12 col-lg-2 col-sm-12 mt-4 ml-lg-0 ml-xl-0 ml-md-2 ml-sm-2 ml-xs-2">
                                        <a href="/assistiveDevicesCount" class="btn btn-primary ml-5">DAB/TAB
                                            Stats</a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3  p-2">

                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon bg-success"><i class="fas fa-solid fa-wheelchair"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                        {{ $assistiveDevicesCount[0]->device_name }}

                                                    </strong></span>
                                                <div class="info-box-value">
                                                    <a
                                                        style="font-weight:400">{{ $assistiveDevicesCount[0]->device_count }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon bg-secondary"><i class="fa-solid fa-person-cane"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                        @php
                                                            $deviceName = explode(
                                                                ' ',
                                                                $assistiveDevicesCount[2]->device_name,
                                                            );
                                                            $limitedDeviceName =
                                                                implode(' ', array_slice($deviceName, 0, 2)) .
                                                                (count($deviceName) > 10 ? '...' : '');
                                                        @endphp
                                                        {{ $limitedDeviceName }}

                                                    </strong>
                                                </span>
                                                <div class="info-box-value">
                                                    <a
                                                        style="font-weight:400">{{ $assistiveDevicesCount[2]->device_count }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">

                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon bg-primary"><i
                                                    class="fas fa-solid fa-hand-holding-droplet"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                        {{ $assistiveDevicesCount[3]->device_name }}
                                                    </strong>
                                                </span>
                                                <div class="info-box-value">
                                                    <a
                                                        style="font-weight:400">{{ $assistiveDevicesCount[3]->device_count }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">
                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon bg-warning"><i class="fa-solid fa-people-roof"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                        {{ $assistiveDevicesCount[1]->device_name }}
                                                    </strong></span>
                                                <div class="info-box-value">
                                                    <a
                                                        style="font-weight:400">{{ $assistiveDevicesCount[1]->device_count }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Data Updation Drive --}}
                    <div>
                        <div id="loader10"></div>
                        <div class="card rounded-0 top mt-5" id="driveframe"
                            style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;display:none;">
                            <!--Display -->
                            <div class="card-body">
                                <div class="row no-gutters mx-0">
                                    <div class="col-md-2 col-lg-2 col-sm-2">
                                    </div>
                                    <div class="col-md-7 col-lg-7 col-sm-7">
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
                                    <div class="col-md-1 col-lg-1 col-sm-1"></div>
                                    <div class="col-md-12 col-lg-2 col-sm-12 mt-4">
                                        <a href="/director/disteh/processreport" style=""
                                            class="btn btn-primary">DAB/TAB Stats</a>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-lg-3 col-xl-4 p-2">

                                        <div class="" id="sloader"></div>
                                     <div class="info-box" id="drivebox1" style="display:none;">
                                        <span class="info-box-icon bg-success">
                                            <i class="fas fa-user" style="color: white;"></i>
                                        </span>

                                        <div class="info-box-content">
                                            <span class="info-box-text"><strong>PWD`s Registration</strong></span>
                                            <div>
                                                <a id="drivebox1value"></a>
                                            </div>
                                             <span class="info-box-text"><strong>Certified PWD`s</strong></span>
                                            <div>
                                                <a id="certified_pwd2"></a></div>
                                        </div>

                                        {{-- <div class="info-box-content">
                                            <span class="info-box-text"><strong>Certified PWD`s</strong></span>
                                            <div>
                                                <a id="certified_pwd2"></a>
                                            </div>
                                        </div> --}}
                                    </div>
                                                                        </div>
                                    <div class="col-md-12 col-sm-12 col-lg-3 col-xl-4 p-2">
                                        <div class="" id="sloader1"></div>
                                        <div class="info-box" id="drivebox2" style="display:none;">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Update Request</strong></span>
                                                <div class="info-box-value">
                                                    <a style="#" id="drivebox1value2">

                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-lg-3 col-xl-4 p-2">
                                        <div class="info-box" id="drivebox3" style="position:relative;display:none;">
                                            <span class="info-box-icon bg-primary"><i class="fas fa-solid fa-square-check"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">
                                                    <strong>
                                                        DD
                                                        (Update Request)
                                                    </strong>
                                                </span>
                                                <div class="info-box-value">
                                                    <div class="row ml-1">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                Total :
                                                            </b>
                                                            <a style="#" id="ddtotal_pwd">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                Accepted :
                                                            </b>
                                                            <a style="#" id="ddapproved_pwd">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                Rejected:
                                                            </b>
                                                            <a style="#" id="ddrejected_pwd">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                Pending:
                                                            </b>
                                                            <a style="#" id="ddpending_pwd">
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">

                                        <div class="info-box" id="drivebox3" style="">
                                            <span class="info-box-icon bg-danger"><i class="fas fa-solid fa-certificate"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Certified PWD`s<strong></span>
                                                <div class="info-box-value" style="font-weight:500;">
                                                    <a style="#" id="certified_pwd2">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- pies --}}
                    <div class="card margin-left rounded-0 top" id="piecards"
                        style="margin-left:0px; margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f; display:none">
                        <div class="card-body">
                            <div class="row no-gutters mx-0">
                                <div class="col-md-3 col-sm-12 col-lg-3 mb-3" style="margin: 0 auto;">
                                </div>
                                {{-- Total In System --}}
                                <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
                                    <div class="card card-success  m-1" id="container33" style="background: #edeeee;">
                                        <div class="card-header dashboard-section-header">
                                            <h3 class="card-title">Total in System</h3>
                                        </div>
                                        <div class="card-body">
                                            <div id="totalSystemLegend" class="total-system-legend"></div>
                                            <canvas id="maincontainer"
                                                style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                                            <div id="loader"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-12 col-lg-3 mb-3" style="margin: 0 auto">
                                </div>
                                <div class="col-md-12 col-sm-12 col-lg-12 mb-3" style="">
                                    <div id="noteforidle" style="font-weight: 500;">
                                    </div>
                                </div>
                                {{-- Gender --}}
                                <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
                                    <div class="card card-success  m-1" id="container33" style="background: #edeeee;">
                                        <div class="card-header" style="background-color: #bcb354;">
                                            <h3 class="card-title">Gender</h3>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="container3"
                                                style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                                            <div id="loader4"></div>
                                        </div>
                                    </div>
                                </div>
                                {{-- Fit --}}
                                <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
                                    <div class="card card-success  m-1" id="container22" style="background: #edeeee;">
                                        <div class="card-header" style="background-color: #548dbc;">
                                            <h3 class="card-title">Work Status</h3>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="container2"
                                                style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                                            <div id="loader3"></div>
                                        </div>
                                    </div>
                                </div>
                                {{-- types --}}
                                <div class="col-md-6 col-sm-12 col-lg-6 mb-3" style="">
                                    <div class="card card-success  m-1" id="container00" style="background: #edeeee;">
                                        <div class="card-header" style="background-color: #54bcab;">
                                            <h3 class="card-title">Type of Disabilities</h3>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="container"
                                                style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                                            <div id="loader2"></div>
                                        </div>
                                    </div>
                                </div>
                                {{-- App source --}}
                                <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
                                    <div class="card card-success  m-1" id="pieusers1" style="background: #edeeee;">
                                        <div class="card-header" style="background-color: #54bc7a;">
                                            <h3 class="card-title">Application Source</h3>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="Pieusers"
                                                style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                                            <div id="loader5"></div>
                                        </div>
                                    </div>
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

                    {{-- App Summary --}}
                    <div class="margin-left mt-5" style="margin-left:0px; margin-right:-150px;" id="appSum">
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
                                        <span class="text-secondary fontsize" id="toggleChartButton"
                                            onclick="handleChartAPP()" style="cursor: pointer; color: black;">
                                            <i class="fa fa-arrow-right"></i> Total App PWD`s :
                                            <b id="app_total_loggedin"></b>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize" style="cursor: pointer; ">
                                            <i class="fa fa-arrow-right"></i> <a href="/director/Appusers" target="_blank"
                                                style="border-bottom: 1px solid black;">
                                                View
                                                App
                                                Stats</a>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize" style="cursor: pointer;">
                                            <i class="fa fa-arrow-right"></i><a href="/director/updateinfostats"
                                                target="_blank" style="border-bottom: 1px solid black;"> View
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
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Registration
                                            Record
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Since
                                            April-22:
                                            <span id="registration_newcerti"></span>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Old PWD`s:
                                            <span id="registration_old_count"></span>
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
                                                    <img src="{{ asset('assets/img/social_care.png') }}"
                                                        style="height: 35px;" alt="">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <a href="/director/fittowork/pmtscore" style="color: black;">
                                                    <h5 class="font-weight-bold card-title text-uppercase mb-0 pt-2"
                                                        style="margin-left:-10px;">BISP PMT Score</h5>
                                                </a>
                                            </div>
                                        </div>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Total:
                                            <a href="/director/stats/fittowork/pmtscore/total" style="1px solid blue;">
                                                <span id="pmtscore_total"></span>
                                            </a>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Fit To Work:
                                            <a href="/director/stats/fittowork/pmtscore/yes" style="1px solid blue;">
                                                <span id="pmtscore_fit_yes"></span>
                                            </a>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Not Fit To
                                            Work:
                                            <a href="/director/stats/fittowork/pmtscore/no" style="1px solid blue;">
                                                <span id="pmtscore_fit_no"></span>
                                            </a>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Not Defined:
                                            <a href="/director/stats/fittowork/pmtscore/notdefined" style="1px solid blue;">
                                                <span id="pmtscore_fit_null"></span>
                                            </a>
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
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Total:
                                            <span id="complaint_total"></span>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Resolved:
                                            <span id="complaint_resolved"></span>
                                        </span>
                                        <br>
                                        <span class="text-secondary fontsize"><i class="fa fa-arrow-right"></i> Pending:
                                            <span id="complaint_pending"></span> L1:
                                            <span id="complaint_l1"></span> L2:
                                            <span id="complaint_l2"></span>
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Desases --}}
                    <div class="margin-left mt-5" style="margin-left:0px; margin-right:-150px;display:none" id="typebox1">
                        <div class="row gap-4 text-center mt-3">
                            <div class="col-md-6 col-sm-12 col-lg-2 mb-3 intellect">
                                <div class="card rounded h-80 w-80 m-0 p-0">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/visualization.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Visually Impaired</p>
                                    <a href="{{ url('/director/typeCertifiedPwds/' . 9) }}" target="_blank">
                                        <p class="card-title badge" id="typevalue1"
                                            style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    </a>
                                    <span class="tooltiptext">
                                        <span id="typename1">Visual Impaired</span>: <span id="typevalue111"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-lg-2 mb-3">
                                <div class="card rounded h-80 w-80 m-0 p-0 intellect">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/hearing-aid.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Hearing Impaired</p>
                                    <a href="{{ url('/director/typeCertifiedPwds/' . 12) }}" target="_blank">
                                        <p class="card-title badge" id="typevalue2total"
                                            style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    </a>
                                    <span class="tooltiptext">Hearing Impaired (Deaf & Dumb): <span
                                            id="typevalue2new"></span>,
                                        Hearing Impaired: <span id="typevalue2new2"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-lg-2 mb-3">
                                <div class="card rounded h-80 w-80 m-0 p-0 intellect">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/physical-therapy.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Physically Impaired</p>
                                    <a href="{{ url('/director/typeCertifiedPwds/' . 67) }}" target="_blank">
                                        <p class="card-title badge" id="typevalue3total"
                                            style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    </a>
                                    <span class="tooltiptext">Musculoskeletal: <span id="typevalue3new"></span>,
                                        Neuromuscular: <span id="typevalue3new1"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-lg-2 mb-3">
                                <div class="card rounded h-80 w-80 m-0 p-0 intellect">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/idea.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Intellectual Impaired</p>
                                    <a href="{{ url('/director/typeCertifiedPwds/' . 4) }}" target="_blank">
                                        <p class="card-title badge" id="typevalue4total"
                                            style="background-color:#0e3e66;width:50%;color:white;">
                                        </p>
                                    </a>

                                    <span class="tooltiptext">Intellectual Disability: <span id="typevalue4total2"></span>

                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-lg-2 mb-3">
                                <div class="card rounded h-80 w-80 m-0 p-0 intellect" style="position: relative;">
                                    <div class="d-flex justify-content-center mt-2">
                                        <img class="card-image-top" width="40%" height="72px;"
                                            src="{{ asset('frontside/dist/img/dna.png') }}" alt="">
                                    </div>
                                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Von-Willebrand Disease
                                    </p>
                                    <a href="{{ url('/director/typeCertifiedPwds/' . 3) }}">
                                        <p class="card-title badge" id="pwd_totalhemophilia"
                                            style="background-color:#0e3e66;width:50%;color:white;">

                                        </p>
                                    </a>
                                    <span class="tooltiptext">
                                        Von-Willebrand Disease: <span id="pwd_totalhemophilia2"></span>

                                    </span>
                                    <p class="card-title d-flex justify-content-center fontsize"
                                        style="position:absolute; margin-left:80px; margin-top:77px; margin-right:10px;"
                                        id="">Others
                                        <a href="{{ url('/director/typeCertifiedPwds/' . 1234679) }}"><span
                                                id="total_types_other"
                                                class="card-title justify-content-center badge badge-light"
                                                style="background-color:#1e5f95;width:50%; margin-left:5px; color:white; width:40px; padding-left:5px; padding-right:5px; margin-top:3px;">
                                            </span>
                                        </a>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-1 col-sm-1 col-lg-1"></div>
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

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
         $(document).ready(function() {
             $('#loaderhc10').show();
             $.ajax({
                 url: ' http://127.0.0.1:8000/api/pwd_hc',
                 method: 'GET',
                 success: function(response) {
                     var total_eligible = response.total_eligible;
                     var total_assigned = response.total_assigned;
                    var Total = response.total_verifications;
                    var Verified = response.verified; 
                    - response.rejected + response.dp + response.v;
                    var Not_Verified = response.not_verified;
                    var Not_Found = response.not_found;
                    var In_Progress = response.in_progress;
                    var Died = response.died;
                    var rejected = response.rejected;
                    - response.dp - response.v;
                    var dp = response.dp;
                    var er = response.v - response.pbop;
                    var pbop = response.pbop;
                    // Update the content
                    $('#drivebox1valuetotalhc').text(new Intl.NumberFormat().format(total_eligible));
                    $('#drivebox1valuehc').text(new Intl.NumberFormat().format(total_assigned));
                    $('#drivebox1value2hc').text(new Intl.NumberFormat().format(Total));
                    $('#ddtotal_pwdhc').text(new Intl.NumberFormat().format(Verified));
                    $('#ddapproved_pwdhc').text(new Intl.NumberFormat().format(Not_Verified));
                 $('#ddrejected_pwdhc').text(new Intl.NumberFormat().format(In_Progress));
                     $('#ddpending_pwdhc').text(new Intl.NumberFormat().format(Not_Found));
                     $('#drivebox1value4hc').text(new Intl.NumberFormat().format(Died));
                     $('#rejected').text(new Intl.NumberFormat().format(rejected));
                     $('#dp').text(new Intl.NumberFormat().format(dp));
                     $('#er').text(new Intl.NumberFormat().format(er));
                     $('#pbop').text(new Intl.NumberFormat().format(pbop));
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
                     executeFirstAjax();
                     $('#loader6').show();
                     app_summary();
                 },
                 error: function(error) {
                     $('#sloaderhc').hide();
                     // alert('Failed to fetch HC data');
             }
             });
         });

        function executeFirstAjax() {
            function toNumber(value) {
                return Number(value) || 0;
            }

            $.ajax({
                url: 'http://127.0.0.1:8000/livedbytype',
                method: 'GET',
                success: function(data) {
                    console.log('livedbytype response', data);

                    var future_appointment = toNumber(data.future_appointment);
                    var pending_not_certifired = toNumber(data.pending_not_certifired);
                    var expire_appointment = toNumber(data.expire_appointment);
                    var only_in_infos = toNumber(data.only_in_infos);
                    var Total_infos = toNumber(data.Total_infos);

                    $.ajax({
                        url: 'http://127.0.0.1:8000/pwd_regn', // Replace with the actual API URL
                        method: 'GET',
                        success: function(response) {
                    // Extract certified_pwd from the second response
                    var certified_pwd = toNumber(response.total_pwd_users);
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
                    // Calculate other values
                    var pwd_inprocess = future_appointment + pending_not_certifired;
                    console.log('typevalueza', pwd_inprocess);
                    var pwd_pending = expire_appointment + only_in_infos;
                    var totalsystem = future_appointment + pending_not_certifired +
                        expire_appointment + only_in_infos + certified_pwd;

                    console.log('typevalue1', total_visual_impaired);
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

                    // Combine labels with counts
                    var labeledData2 = labels2.map(function(label, index) {
                        // Format count as numeric value with commas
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
                            legend: {
                                display: false
                            }
                        },
                        tooltips: {
                            callbacks: {
                                label: function(tooltipItem, data) {
                                    var label = data.labels[tooltipItem.index];
                                    return label;
                                },
                                afterLabel: function(tooltipItem, data) {
                                    var dataset = data.datasets[tooltipItem.datasetIndex];
                                    var count = dataset.data[tooltipItem.index];
                                    return "Count: " + count;
                                },
                            }
                        },
                    }
                });

                var totalSystemLegend = document.getElementById('totalSystemLegend');
                if (totalSystemLegend) {
                    totalSystemLegend.innerHTML = labeledData2.map(function(label, index) {
                        return '<span class="total-system-legend-item">' +
                            '<span class="total-system-legend-swatch" style="background:' + pieData2.datasets[0].backgroundColor[index] + ';"></span>' +
                            label +
                            '</span>';
                    }).join('');
                }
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

                // Combine labels4 with counts
                var labeledData4 = labels4.map(function(label, index) {
                    // Format count as numeric value with commas
                    var formattedCount = counts4[index].toString()
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    return label + " (" + formattedCount + ")";
                });

                var barData4 = {
                    labels: labeledData4,
                    datasets: [{
                        label: "Number of PWD’s",
                        data: counts4,
                        backgroundColor: [
                            "#fced37", "#61e66f",
                            "#FF69B4", "#24685d",
                            "#000000", "#FF0000"
                        ],
                    }],
                };

                $('#inProcessValue1').text('Type of Disabilities:');
                var barCtx4 = document.getElementById("container").getContext("2d");
                var myBarChart4 = new Chart(barCtx4, {
                    type: "bar",
                    data: barData4,
                    options: {
                        maintainAspectRatio: false,
                        tooltips: {
                            bodyFontSize: 16,
                            callbacks: {
                                label: function(tooltipItem, data) {
                                    var label = data.labels[tooltipItem.index];
                                    return label;
                                },
                                afterLabel: function(tooltipItem, data) {
                                    var dataset = data.datasets[tooltipItem.datasetIndex];
                                    var count = dataset.data[tooltipItem.index];
                                    return "Count: " + count;
                                },
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'bottom', // Move labels to the bottom side
                                align: 'middle',
                                labels: {
                                    font: {
                                        size: 16 // Adjust the font size of chart labels here
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    maxRotation: 90, // Rotate x-axis labels to avoid overlap
                                    minRotation: 45
                                }
                            },
                            y: {
                                beginAtZero: true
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

                // Combine labels4 with counts
                var labeledData5 = labels5.map(function(label, index) {
                    // Format count as numeric value with commas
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
                            maintainAspectRatio: false,
                            tooltips: {
                                bodyFontSize: 16,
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
                                    position: 'bottom', // Move labels to the bottom side
                                    align: 'middle',
                                    labels: {
                                        font: {
                                            size: 16 // Adjust the font size of chart labels here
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

                    // Combine labels3 with counts
                    var labeledData3 = labels3.map(function(label, index) {
                        // Format count as numeric value with commas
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
                            maintainAspectRatio: false,
                            tooltips: {
                                bodyFontSize: 16,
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
                                    position: 'bottom', // Move labels to the bottom side
                                    align: 'middle',
                                    labels: {
                                        font: {
                                            size: 16 // Adjust the font size of chart labels here
                                        }
                                    }
                                }
                            }

                        }
                    });

                    // Hide the loader

                    $('#loader').hide();
                    $('#loader121').hide();
                    $('#loader5').show();
                    executeSecondAjax();
                },
                error: function(error) {
                    $('#loader').hide();
                    // alert('Failed to fetch certified_pwd data', error);
                }
            });
                },
                error: function(error) {
                    $('#loader').hide();
                    $('#loader121').hide();
                    console.error('Failed to fetch livedbytype data', error);
                    // alert('Failed to fetch livedbytype data');
                }
            });
        }

        function executeSecondAjax() {
            // second
            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_totalregn',
                method: 'GET',
                success: function(response) {
                    var totalpwd = response.totalpwd;
                    var totalpwdapp = response.totalpwdapp;
                    var totalpwdweb = response.totalpwdweb;
                    var totalpwdsp = response.totalpwdsp;
                    var totalpwddastak = response.totalpwddastak;
                    var labels = ["WEB: ", "APP: ", "Service Provider: ", "Dastak: "];
                    var counts = [
                        totalpwdweb,
                        totalpwdapp,
                        totalpwdsp,
                        totalpwddastak,
                    ];

                    // Combine labels with counts
                    var labeledData = labels.map(function(label, index) {
                        // Format count as numeric value with commas
                        var formattedCount = counts[index].toString().replace(
                            /\B(?=(\d{3})+(?!\d))/g, ",");
                        return label + " (" + formattedCount + ")";
                    });

                    var barData = {
                        labels: labeledData,
                        datasets: [{
                            label: "Number of PWD’s",
                            data: counts,
                            backgroundColor: [
                                "orange",
                                "skyblue",
                                "purple",
                                "red",
                            ],
                        }],
                    };

                    var barCtx = document.getElementById("Pieusers").getContext("2d");
                    var myBarChart = new Chart(barCtx, {
                        type: "bar",
                        data: barData,
                        options: {
                            maintainAspectRatio: false,
                            tooltips: {
                                bodyFontSize: 16,
                                callbacks: {
                                    label: function(tooltipItem, data) {
                                        var label = data.labels[tooltipItem.index];
                                        return label;
                                    },
                                    afterLabel: function(tooltipItem, data) {
                                        var dataset = data.datasets[tooltipItem.datasetIndex];
                                        var count = dataset.data[tooltipItem.index];
                                        return "Count: " + count;
                                    },
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom', // Move labels to the bottom side
                                    align: 'middle',
                                    labels: {
                                        font: {
                                            size: 16 // Adjust the font size of chart labels here
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    ticks: {
                                        maxRotation: 90, // Rotate x-axis labels to avoid overlap
                                        minRotation: 45
                                    }
                                },
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });


                    // Hide the loader
                    $('#loader5').hide();
                    app_summary();
                },
                error: function(error) {
                    $('#loader5').hide();
                    // alert('Failed to fetch livedbytype data');
                }
            });
        }

        function app_summary() {
            // thired
            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_appsummary',
                method: 'GET',
                success: function(response) {
                    var totalLoggedIn = response.Loggedin;
                    $('#app_total_loggedin').text(new Intl.NumberFormat().format(totalLoggedIn));

                    // Show the div
                    $('#app_summary').show();
                    // Hide the loader
                    $('#loader6').hide();
                    $('#loader8').show();
                    pwd_pmt();
                },
                error: function(error) {
                    $('#loader6').hide();
                    // alert('Failed to fetch livedbytype data');
                }
            });
        }

        function pwd_pmt() {
            // thired

            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_pmt',
                method: 'GET',
                success: function(response) {
                    var pmtscoreFitYes = response.pmtscorefityes; // Adjust the response key as per your API
                    var pmtscoreFitNo = response.pmtscorefitno; // Adjust the response key as per your API
                    var pmtscoreFitNull = response.pmtscorefitnull; // Adjust the response key as per your API
                    var pmtscoreTotal = pmtscoreFitYes + pmtscoreFitNo + pmtscoreFitNull;

                    // Update the content
                    $('#pmtscore_total').text(new Intl.NumberFormat().format(pmtscoreTotal));
                    $('#pmtscore_fit_yes').text(new Intl.NumberFormat().format(pmtscoreFitYes));
                    $('#pmtscore_fit_no').text(new Intl.NumberFormat().format(pmtscoreFitNo));
                    $('#pmtscore_fit_null').text(new Intl.NumberFormat().format(pmtscoreFitNull));
                    // Show the div
                    $('#pmtscore_summary').show();
                    // Hide the loader
                    $('#loader8').hide();
                    $('#loader9').show();
                    pwd_complaint();
                },
                error: function(error) {
                    $('#loader8').hide();
                    // alert('Failed to fetch livedbytype data');
                }
            });
        }

        function pwd_complaint() {
            // thired
            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_complaint',
                method: 'GET',
                success: function(response) {
                    var complaintTotal = response.complaint_total; // Adjust the response key as per your API
                    var complaintResolved = response
                        .complaint_resolved; // Adjust the response key as per your API
                    var complaintPending = response
                        .complaint_pending; // Adjust the response key as per your API
                    var complaintL1 = response.complaint_l1; // Adjust the response key as per your API
                    var complaintL2 = response.complaint_l2; // Adjust the response key as per your API

                    // Update the content
                    $('#complaint_total').text(new Intl.NumberFormat().format(complaintTotal));
                    $('#complaint_resolved').text(new Intl.NumberFormat().format(complaintResolved));
                    $('#complaint_pending').text(new Intl.NumberFormat().format(complaintPending));
                    $('#complaint_l1').text(new Intl.NumberFormat().format(complaintL1));
                    $('#complaint_l2').text(new Intl.NumberFormat().format(complaintL2));

                    // Show the div
                    $('#complaint_summary').show();
                    // Hide the loader
                    $('#loader9').hide();
                    $('#loader10').show();
                    show_driveframe();
                },
                error: function(error) {
                    $('#loader9').hide();
                    // alert('Failed to fetch livedbytype data');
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
            pwd_hc();
        }

        function pwd_signup() {
            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_signup',
                method: 'GET',
                success: function(response) {
                    var signup_pwd = response.signup_pwd;
                    // Update the content
                    $('#drivebox1value').text(new Intl.NumberFormat().format(signup_pwd));
                    // Show the div
                    $('#drivebox1').show();
                    // Hide the loader
                    $('#sloader').hide();
                    $('#sloader1').show();
                    pwd_update();
                },
                error: function(error) {
                    $('#sloader').hide();
                    // alert('Failed to fetch drive1 data');
                }
            });
        }



        function pwd_update() {
            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_update',
                method: 'GET',
                success: function(response) {
                    var update_pwd1 = response.update_pwd1;
                    var update_pwd2 = response.update_pwd2;
                    var asupdate_pwd = response.asupdate_pwd;
                    var updatereq = asupdate_pwd;
                    var ddapproved_pwd = response.ddapproved_pwd;
                    var ddrejected_pwd = response.ddrejected_pwd;
                    var ddpending_pwd = response.ddpending_pwd;
                    var ddtotal_pwd = response.ddtotal_pwd;
                    // Update the content
                    $('#drivebox1value2').text(new Intl.NumberFormat().format(updatereq));
                    $('#ddtotal_pwd').text(new Intl.NumberFormat().format(ddtotal_pwd));
                    $('#ddapproved_pwd').text(new Intl.NumberFormat().format(ddapproved_pwd));
                    $('#ddrejected_pwd').text(new Intl.NumberFormat().format(ddrejected_pwd));
                    $('#ddpending_pwd').text(new Intl.NumberFormat().format(ddpending_pwd));
                    // Show the div
                    $('#drivebox2').show();
                    $('#drivebox3').show();
                    // Hide the loader
                    $('#sloader1').hide();
                    $('#sloader2').show();
                    pwd_certified();
                },
                error: function(error) {
                    $('#sloader1').hide();
                    // alert('Failed to fetch drive23 data');
                }
            });
        }

        function pwd_certified() {
            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_certified',
                method: 'GET',
                success: function(response) {
                    var certified_pwd = response.certified_pwd;
                    // Update the content
                    $('#certified_pwd2').text(new Intl.NumberFormat().format(certified_pwd));
                    // Show the div
                    $('#drivebox3').show();
                    // Hide the loader
                    $('#sloader2').hide();
                    $('#sloader3').show();
                },
                error: function(error) {
                    $('#sloader2').hide();
                    // alert('Failed to fetch drive4 data');
                }
            });
        }

        function pwd_totalhemophilia() {
            $.ajax({
                url: ' http://127.0.0.1:8000/pwd_totalhemophilia',
                method: 'GET',
                success: function(response) {
                    var pwd_totalhemophilia = response.pwd_totalhemophilia;
                    // Update the content
                    $('#pwd_totalhemophilia').text(new Intl.NumberFormat().format(pwd_totalhemophilia));
                    $('#pwd_totalhemophilia2').text(new Intl.NumberFormat().format(pwd_totalhemophilia2));
                    $('#typecard5').show();
                },
                error: function(error) {
                    // alert('Failed to fetch drive5 data');
                }
            });
        }
    </script>

    {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-MEJMNHHFKH');
    </script> --}}
@endsection