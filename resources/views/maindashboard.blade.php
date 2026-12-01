<?php
header('X-Frame-Options: ALLOW-FROM https://swbm-mis.punjab.gov.pk/');
header("Content-Security-Policy: frame-ancestors 'self' https://swbm-mis.punjab.gov.pk/;");
?>
@extends('frontside.layouts.app')
<script>
        if (window.self !== window.top) {
            // If the page is inside an iframe, hide the navbar
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelector(".sidbarContainer").style.display = "none"; // Hide the navbar
                   document.querySelector("nav.navbar").style.display = "none";
            });
        }
    </script>
    <script>
        function sendHeight() {
            setTimeout(() => {
                const height = document.documentElement.scrollHeight;
                window.parent.postMessage({
                    iframeHeight: height
                }, "https://swbm-mis.punjab.gov.pk/");
            }, 100);
        }

        window.onload = sendHeight;
        window.onresize = sendHeight; // Adjust on window resize
        setInterval(sendHeight, 500); // Adjust height dynamically
    </script>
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
            min-height: 80px;
            padding: .1rem;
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
            -ms-flex-pack: center;
            justify-content: center;
            line-height: 1.3;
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
            white-space: nowrap;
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
                                        <a href="/director/himmatcardverificationstats" class="btn btn-primary ml-5">DAB/TAB
                                            Stats</a>
                                    </div>

                                    <!-- Info Boxes -->
                                    <div class="col-md-12 col-lg-6 col-xl-3 p-2">
                                        <div id="sloaderhc"></div>
                                        <div id="drivebox1hc" class="info-box" style="display: none;">
                                            <span class="info-box-icon bg-success"><i class="fas fa-user"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Total Assigned <br> PWDs</strong></span>
                                                <div style="font-size: 16px; margin-top: -5px; font-weight: 400;">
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
                                                <div style="font-size: 16px; margin-top: -5px; font-weight: 400;">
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
                                                <div style="font-size: 16px; margin-top: -5px;">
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
                                                <div style="font-size: 16px; margin-top: -5px;">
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
                                                <div style="font-size: 16px; margin-top: -5px; font-weight: 400;">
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
                                                <div style="font-size: 14px; margin-top: -5px; position:relative;">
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
                                                    <a style="font-weight: 400;">
                                                        {{ number_format($hcbop[0]->totalCount) ?? 0 }} / 85,000</a>
                                                </div>
                                                <div style="font-size: 14px; color: rgb(74, 74, 247);">
                                                    <strong>Batch 01:</strong>
                                                    {{ number_format($hcbop[0]->Batch1Count) ?? 0 }}  / 40,000<br>
                                                    <strong>Batch 02:</strong>
                                                    {{ number_format($hcbop[0]->Batch2Count) ?? 0 }} / 25,000<br>
                                                    <strong>Batch 03-A:</strong>
                                                    {{ number_format($hcbop[0]->Batch3Count) ?? 0 }} / 20,000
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
                    {{--creat--}}
<div class="container mt-5">

    <!-- Button to toggle fiscal years -->
    <div class="d-flex justify-content-between mb-4">
        <button class="btn btn-success" id="toggleFiscalData">Fiscal Year</button>
    </div>

    <!-- Section for Fiscal Years -->
    <div id="fiscalYearsSection" class="collapse">
        <!-- FY 2024-2025 -->
        <div class="accordion" id="fy2024Accordion">
            <div class="card">
                <div class="card-header" id="heading2024">
                    <h2 class="mb-0">
                        <button class="btn btn-link w-100 text-left" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2024" aria-expanded="false" aria-controls="collapse2024">
                            FY 2024-2025
                        </button>
                    </h2>
                </div>

                <div id="collapse2024" class="collapse" aria-labelledby="heading2024" data-bs-parent="#fy2024Accordion">
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Total Target</th>
                                    <th>Successful Top-upped Cash</th>
                                    <th>Rectify at BOP</th>
                                </tr>
                            </thead>
                            <tbody id="fy2024Data"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- FY 2025-2026 -->
        <div class="accordion" id="fy2025Accordion">
            <div class="card">
                <div class="card-header" id="heading2025">
                    <h2 class="mb-0">
                        <button class="btn btn-link w-100 text-left" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2025" aria-expanded="false" aria-controls="collapse2025">
                            FY 2025-2026
                        </button>
                    </h2>
                </div>

                <div id="collapse2025" class="collapse" aria-labelledby="heading2025" data-bs-parent="#fy2025Accordion">
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Total Target</th>
                                    <th>Successful Top-upped Cash</th>
                                    <th>Batches</th>
                                    <th>Tranches</th>
                                    <th>Rectify at BOP</th>
                                </tr>
                            </thead>
                            <tbody id="fy2025Data"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Toggle button
    document.getElementById('toggleFiscalData').addEventListener('click', function() {
        const section = document.getElementById('fiscalYearsSection');
        new bootstrap.Collapse(section, { toggle: true });
    });

    // Fetch fiscal year data dynamically
    fetch("/api/hc/year")
        .then(response => response.json())
        .then(data => {
            renderFiscalYears(data.batchdata);
        })
        .catch(error => console.error('Error loading batch data:', error));
});

function renderFiscalYears(batchData) {
    // FY 2024–2025
    const fy2024Body = document.getElementById('fy2024Data');
    fy2024Body.innerHTML = '';
    batchData.FY_2024_2025.months.forEach(month => {
        fy2024Body.innerHTML += `
            <tr>
                <td>${month.month}</td>
                <td>${month.total.toLocaleString()}</td>
                <td>${month.successful.toLocaleString()}</td>
                <td>${month.Pending.toLocaleString()}</td>
            </tr>
        `;
    });

    // FY 2025–2026
    const fy2025Body = document.getElementById('fy2025Data');
    fy2025Body.innerHTML = '';
    batchData.FY_2025_2026.months.forEach(month => {
        let batchHtml = '';
        let trancheHtml = '';

        if (month.batches) {
            for (const [name, val] of Object.entries(month.batches)) {
                batchHtml += `<p>${name}: ${val.toLocaleString()}</p>`;
            }
        }

        if (month.tranches) {
            for (const [name, val] of Object.entries(month.tranches)) {
                trancheHtml += `<p>${name}: ${val}</p>`;
            }
        }

        fy2025Body.innerHTML += `
            <tr>
                <td>${month.month}</td>
                <td>${month.total.toLocaleString()}</td>
                <td>${formatValue(month.successful)}</td>
                <td>${formatValue(month.Pending)}</td>
                <td>${batchHtml}</td>
                <td>${trancheHtml}</td>
            </tr>
        `;
    });
}

function formatValue(val) {
    if (typeof val === 'object') return '';
    return (val ?? 0).toLocaleString();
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
                                                <div style="font-size: 16px; margin-top: -5px;">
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
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <a href="{{ route('batch2.topups') }}" style="font-weight:400" id="cr1b2" target="_blank">
                                                    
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
                                                
                                                    Batch 1</strong>
                                                </span>
                                                <div style="font-size: 14px; color: rgb(74, 74, 247);">
                                                    <strong>Tranche 01:</strong>
                                                   <a style="font-weight:400" href="{{ route('batch.paidUsers', ['id' => 1]) }}" id="cr1b1"  target="_blank"></a><br>
                                                    <strong>Tranche 02:</strong>
                                                    <a href="{{ route('succesfultopup') }}?start_date={{ urlencode('2025-01-01 00:00:00') }}&end_date={{ urlencode('2025-03-23 00:00:00') }}" style="font-weight:400" id="cr2" target="_blank"> </a><br>
                                                    <strong>Tranche 03:</strong>
                                                    <a href="{{ route('succesfultopup') }}?start_date={{ urlencode('2025-03-24 00:00:00') }}&end_date={{ urlencode(now()->format('Y-m-d H:i:s')) }}" id="cr3" target="_blank"></a>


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
                                                    <strong>Batch 2
                                                    </strong>
                                                </span>
                                                <div style="margin-top: 10px; font-size: 14px; text-align: left;">
                                                    <!-- Clickable total count of issues that redirects to the URL -->
                                                    <a href="{{ url('/director/himmatcard/data_issues') }}" style="font-weight:400" target="_blank" >
                                                       HC Data Issues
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

    fetch('api/hc/topup-successful')
        .then(response => response.json())
        .then(data => {
            document.getElementById('cr1').textContent = new Intl.NumberFormat().format(data.cr1);
            document.getElementById('cr1b1').textContent = new Intl.NumberFormat().format(data.cr1b1);
            document.getElementById('cr1b2').textContent = new Intl.NumberFormat().format(data.cr1b2);
            document.getElementById('cr2').textContent = new Intl.NumberFormat().format(data.cr2);
            document.getElementById('cr3').textContent = new Intl.NumberFormat().format(data.cr3);

            loader.style.display = 'none';
            container.style.display = 'block';
        })
        .catch(error => {
            loader.innerHTML = '<p class="text-danger">Failed to load data.</p>';
            console.error('Error fetching data:', error);
        });
});
</script>
<div>
    <button id="toggleBatches" class="btn btn-primary" style="margin: 20px;">Toggle All Batches</button>

 {{-- HC Tranaction 2 --}}
                    <div>
                         <div id="loaderhcAss10" style="display: none; text-align: center; margin-top: 50px;">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span> <!-- for Bootstrap 5 -->
                    </div>
                  </div>


                <div id="tranch-container" style="display: none;">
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
                                                    <b> Transaction Batch 1 </b>
                                                </h4>
                                            </div>
                                            <h5  class="text-center mt-5 mb-5 text-uppercase"
                                                style="display: none;">
                                                (<a 400000></a>)
                                            </h5>


                                           
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-sm-1"></div>
                                 <!--    <div class="col-md-12 col-lg-2 col-sm-12 mt-4 ml-lg-0 ml-xl-0 ml-md-2 ml-sm-2 ml-xs-2">
                                        <a href="/assistiveDevicesCount" class="btn btn-primary ml-5">DAB/TAB
                                            Stats</a>
                                    </div> -->
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3  p-2">

                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon " style="background: #28a745">
                                                <i class="fas fa-check-circle" style="width: 44px; height: 44px; color: white;"></i>

                                                {{-- <img src="{{ asset('assets/hc/icon/amounttopup.svg') }}" alt="Icon" --}}
                                                    {{-- style="width: 44px; height: 44px; color: white;"> --}}
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                       Successful TopUP

                                                    </strong></span>
                                                    <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a style="font-weight:400" href="{{ route('batch.paidUsers', ['id' => 1]) }}" id="c1"  target="_blank">
                                                    
                                                    </a><br>
                                                    <strong>Tranche 2:</strong>
                                                    <a href="{{ route('succesfultopup') }}?start_date={{ urlencode('2025-01-01 00:00:00') }}" id="c2" target="_blank"> </a><br>
                                                    <strong>Tranche 3:</strong>
                                                    <a href="{{ route('succesfultopup3') }}?start_date={{ urlencode('2025-03-24 00:00:00') }}" id="c3"  target="_blank"></a><br>
                                                    <strong>Tranche 4:</strong>
                                                    <a href="{{ route('succesfultopup4') }}?start_date={{ urlencode('2025-05-15 00:00:00') }}" id="c4"  target="_blank"></a><br>
                                                    <strong>Tranche 5:</strong>
                                                    <a href="{{ route('succesfultopup5') }}?start_date={{ urlencode('2025-10-09 00:00:00') }}" id="c5"  target="_blank"></a>



                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: #fd7e14">
                                            <i class="fas fa-arrow-up" style="width: 44px; height: 44px; color: white;"></i>
                                                {{-- <img src="{{ asset('assets/hc/icon/amounttopup.svg') }}" alt="Icon" --}}
                                                {{-- style="width: 44px; height: 44px; color: white;"></i> --}}
                                            </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                        Debit
                                                    </strong>
                                                </span>
                                                <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a id="d1"   target="_blank">
                
                                                    </a><br>
                                                    <strong>Tranche 2:</strong>
                                                    <a href="{{ route('batch.debit') }}?start_date={{ urlencode('2025-01-01 00:00:00') }}" id="d2"  target="_blank">
                                                       
                                                    </a><br>
                                                    <strong>Tranche 3:</strong>
                                                  <a href="{{ route('batch.debitb1t3') }}?start_date={{ urlencode('2025-03-24 00:00:00')  }}" id="d3"  target="_blank">
                                                      
                                                    </a><br>
                                                    <strong>Tranche 4:</strong>
                                                  <a href="{{ route('batch.debitb1t4') }}?start_date={{ urlencode('2025-05-15 00:00:00')  }}" id="d4"  target="_blank"><a><br>
                                                     <strong>Tranche 5:</strong>
                                                  <a href="{{ route('batch.debitb1t5') }}?start_date={{ urlencode('2025-10-09 00:00:00')  }}" id="d5"  target="_blank">
                                                      
                                                    </a>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                      <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: red">
                                            <i class="fas fa-times-circle" style="color: white; font-size: 44px;"></i>
                                                {{-- <img src="{{ asset('assets/hc/icon/dead.png') }}" alt="Icon"
                                                    style="width: 44px; height: 44px; color: white;"> --}}
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                    Rejected(Need to Replace)</strong>
                                                </span>
                                                <a>(Due to HC Criteria)</a>
                                                <div style="font-size: 12px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a>
                                                    0</a><br>
                                                    <strong>Tranche 2:</strong>
                                                    <a
                                                     href="{{ route('batch.rejected', ['type' => 't2']) }}" id="r2"  target="_blank">
                                                        
                                                    </a><br>
                                                    <strong>Tranche 3:</strong>
                                                    <a
                                                     href="{{ route('batch.rejected', ['type' => 't3']) }}" id="r3"  target="_blank">
                                                        
                                                    </a><br>
                                                    <strong>Tranche 4:</strong>
                                                    <a
                                                     href="{{ route('batch.rejected', ['type' => 't4']) }}" id="r4"  target="_blank">
                                                        
                                                    </a><br>
                                                     <strong>Tranche 5:</strong>
                                                    <a
                                                     href="{{ route('batch.rejected', ['type' => 't5']) }}" id="r5"  target="_blank">
                                                        
                                                    </a>
                                                    {{-- <a
                                                    href="{{ route('batch.rejected') }}" style="font-weight:400" target="_blank">
                                                    {{$rejectedtrans2[0]->bvs}}
                                                    </a> --}}

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: #ffc107">
                                            <i class="fas fa-clock"style="width: 44px; height: 44px; color: white;"></i>

                                                {{-- <img src="{{ asset('assets/hc/icon/amounttopup.svg') }}" alt="Icon" --}}
                                                    {{-- style="width: 44px; height: 44px; color: white;"> --}}
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                        Pending in Reconcile
                                                    </strong>
                                                </span>
                                                <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a>
                                                        0</a><br>
                                                  <strong>Tranche 2:</strong>
                                                    <a style="font-weight:400" id="pending2">
                                                        
                                                    </a><br>

                                                    <strong>Tranche 3:</strong>
                                                    <a style="font-weight:400" id="pending3">
                                                    
                                                    </a><br>
                                                    <strong>Tranche 4:</strong>
                                                    <a style="font-weight:400" id="pending4">
                                                    
                                                    </a><br>
                                                    <strong>Tranche 5:</strong>
                                                    <a style="font-weight:400" id="pending5">
                                                    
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


                                document.getElementById('d2').textContent = new Intl.NumberFormat().format(data.d2);
                                document.getElementById('d3').textContent = new Intl.NumberFormat().format(data.d3);
                                document.getElementById('d4').textContent = new Intl.NumberFormat().format(data.d4);
                                document.getElementById('d5').textContent = new Intl.NumberFormat().format(data.d5);


                                document.getElementById('r2').textContent = new Intl.NumberFormat().format(data.r2);
                                document.getElementById('r3').textContent = new Intl.NumberFormat().format(data.r3);
                                document.getElementById('r4').textContent = new Intl.NumberFormat().format(data.r4);
                                document.getElementById('r5').textContent = new Intl.NumberFormat().format(data.r5);
                                document.getElementById('pending2').textContent = new Intl.NumberFormat().format(data.pending2);
                                document.getElementById('pending3').textContent = new Intl.NumberFormat().format(data.pending3);
                                document.getElementById('pending4').textContent = new Intl.NumberFormat().format(data.pending4);
                                document.getElementById('pending5').textContent = new Intl.NumberFormat().format(data.pending5);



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
                                <b> Transaction Batch 2 </b>
                            </h4>
                            <h5 class="text-center mt-2" style="color: #000; font-weight: bold;">25,000</h5>
                        </div>
                        {{-- <h5 class="text-center mt-5 mb-5 text-uppercase" style="display: none;">
                            (25000)
                        </h5> --}}

                       
                    </div>
                </div>
                <div class="col-md-1 col-lg-1 col-sm-1"></div>
             <!--    <div class="col-md-12 col-lg-2 col-sm-12 mt-4 ml-lg-0 ml-xl-0 ml-md-2 ml-sm-2 ml-xs-2">
                    <a href="/assistiveDevicesCount" class="btn btn-primary ml-5">DAB/TAB
                        Stats</a>
                </div> -->
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3  p-2">

                    <div class="info-box" style="position:relative;">
                        <span class="info-box-icon " style="background: #28a745">
                            <i class="fas fa-check-circle" style="width: 44px; height: 44px; color: white;"></i>

                            {{-- <img src="{{ asset('assets/hc/icon/amounttopup.svg') }}" alt="Icon" --}}
                                {{-- style="width: 44px; height: 44px; color: white;"> --}}
                            </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>
                                   Successful TopUP
                                </strong></span>
                                <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                <strong>Tranche 1:</strong>
                                <a href="{{ route('batch2.topups') }}" style="font-weight:400" target="_blank">
                                    {{-- <a style="font-weight:400" target="_blank"> --}}
                                        {{$creditb2trans1[0]->cr}}
                                </a><br>
                                <strong>Tranche 2:</strong>
                                <a href="{{ route('succesfultopup2') }}?start_date={{ urlencode('2025-03-28 00:00:00') }} " style="font-weight:400" target="_blank">
                                    {{$creditb2trans2[0]->cr}}
                                </a><br>
                                <strong>Tranche 3:</strong>
                                <a href="{{ route('succesfultopupb2t3') }}?start_date={{ urlencode('2025-05-19 00:00:00') }} " style="font-weight:400" target="_blank">
                                    {{$creditb2trans3[0]->cr}}
                                </a><br>
                                <strong>Tranche 4:</strong>
                                <a href="{{ route('succesfultopupb2t4') }}?start_date={{ urlencode('2025-10-09 00:00:00') }} " style="font-weight:400" target="_blank">
                                    {{$creditb2trans4[0]->cr}}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                    <div class="info-box" style="position:relative;">
                      <span class="info-box-icon " style="background: #fd7e14">
                        <i class="fas fa-arrow-up" style="width: 44px; height: 44px; color: white;"></i>
                            {{-- <img src="{{ asset('assets/hc/icon/amounttopup.svg') }}" alt="Icon" --}}
                            {{-- style="width: 44px; height: 44px; color: white;"></i> --}}
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>
                            
                                    Debit
                                </strong>
                            </span>
                            <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                <strong>Tranche 1:</strong>
                                <a href="{{ route('batch2.Debit2') }}?start_date={{ urlencode('2024-08-01 00:00:00') }}" style="font-weight:400" target="_blank">
                                    {{ number_format($hcbop[0]->Batch2Count) ?? 0 }} </a><br>
                                <strong>Tranche 2:</strong>
                                <a href="{{ route('batch.debit2') }}?start_date={{ urlencode('2025-03-28 00:00:00') }}" style="font-weight:400" target="_blank">
                                    {{$debit2trans2[0]->c}}
                                </a><br>
                                <strong>Tranche 3:</strong>
                                <a href="{{ route('batch.debitb2') }}?start_date={{ urlencode('2025-05-19 00:00:00') }}" style="font-weight:400" target="_blank">
                                    {{$debit2trans3[0]->c}}
                                </a><br>
                                <strong>Tranche 4:</strong>
                                <a href="{{ route('batch.debit4b2') }}?start_date={{ urlencode('2025-10-09 00:00:00') }}" style="font-weight:400" target="_blank">
                                    {{$debit2trans4[0]->c}}
                                </a>
                                
                            </div>
                        </div>
                    </div>
                </div>
                  <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                    <div class="info-box" style="position:relative;">
                      <span class="info-box-icon " style="background: red">
                        <i class="fas fa-times-circle" style="color: white; font-size: 44px;"></i>
                            {{-- <img src="{{ asset('assets/hc/icon/dead.png') }}" alt="Icon"
                                style="width: 44px; height: 44px; color: white;"> --}}
                            </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>
                            
                                Rejected(Need to Replace)</strong>
                            </span>
                            <a>(Due to HC Criteria)</a>
                            <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                <strong>Tranche 1:</strong>
                                <a>
                                    0</a><br>
                                <strong>Tranche 2:</strong>
                                <a
                                    href="{{ route('batch.rejected2',['type' => 't2'])}}"style="font-weight:400"   target="_blank">
                                    {{$rejectedtrans2b2[0]->c}}
                                </a><br>
                                <strong>Tranche 3:</strong>
                                <a
                                    href="{{ route('batch.rejected2', ['type' => 't3'])}}"style="font-weight:400"   target="_blank">
                                    {{$rejectedtrans3b2[0]->c}}
                                </a><br>
                                 <strong>Tranche 4:</strong>
                                <a
                                    href="{{ route('batch.rejected2', ['type' => 't4'])}}"style="font-weight:400"   target="_blank">
                                    {{$rejectedtrans4b2[0]->c}}
                                </a>
                                
                                {{-- <a --}}
                                {{-- href="{{ route('batch.rejected') }}" style="font-weight:400" target="_blank"> --}}
                                {{-- </a> --}}

                            </div>
                        </div>
                    </div>
                </div>
               <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                    <div class="info-box" style="position:relative;">
                      <span class="info-box-icon " style="background: #ffc107">
                        <i class="fas fa-clock"style="width: 44px; height: 44px; color: white;"></i>

                            {{-- <img src="{{ asset('assets/hc/icon/amounttopup.svg') }}" alt="Icon" --}}
                                {{-- style="width: 44px; height: 44px; color: white;"> --}}
                            </span>
                        <div class="info-box-content">
                            <span class="info-box-text"><strong>
                            
                                    Pending in Reconcile
                                </strong>
                            </span>
                            <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                <strong>Tranche 1:</strong>
                                <a>0</a><br>
                                <strong>Tranche 2:</strong>
                                <a
                                style="font-weight:400">{{ 25000 - $creditb2trans2[0]->cr  }}</a><br>
                                <strong>Tranche 3:</strong>
                                <a
                                style="font-weight:400">{{ 25000 - $creditb2trans3[0]->cr }}</a><br>
                                <strong>Tranche 4:</strong>
                                <a
                                style="font-weight:400">{{ 25000 - $creditb2trans4[0]->cr }}</a>
                            </div>
                        </div>
                    </div>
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
                                                    <b> Transaction Batch 3 </b>
                                                </h4>
                                            </div>
                                            <h5  class="text-center mt-5 mb-5 text-uppercase"
                                                style="display: none;">
                                                (<a 20,000></a>)
                                            </h5>


                                           
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-sm-1"></div>
            
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3  p-2">

                                        <div class="info-box" style="position:relative;">
                                            <span class="info-box-icon " style="background: #28a745">
                                                <i class="fas fa-check-circle" style="width: 44px; height: 44px; color: white;"></i>

                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                       Successful TopUP

                                                    </strong></span>
                                                    <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a style="font-weight:400"  id="cr3t1"  target="_blank">
                                                    
                                                    </a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: #fd7e14">
                                            <i class="fas fa-arrow-up" style="width: 44px; height: 44px; color: white;"></i>
                                               
                                            </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                        Debit
                                                    </strong>
                                                </span>
                                                <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a id="db3"   target="_blank">
                
                                                    </a>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                      <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: red">
                                            <i class="fas fa-times-circle" style="color: white; font-size: 44px;"></i>
                                                
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                    Rejected(Need to Replace)</strong>
                                                </span>
                                                <a>(Due to HC Criteria)</a>
                                                <div style="font-size: 12px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a>
                                                    0</a>
                                            

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   <div class="col-md-12 col-sm-12 col-xl-3 col-lg-6 p-2">

                                        <div class="info-box" style="position:relative;">
                                          <span class="info-box-icon " style="background: #ffc107">
                                            <i class="fas fa-clock"style="width: 44px; height: 44px; color: white;"></i>

                                               
                                                </span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>
                                                
                                                        Pending in Reconcile
                                                    </strong>
                                                </span>
                                                <div style="font-size: 14px; color: rgb(10, 10, 12);">
                                                    <strong>Tranche 1:</strong>
                                                    <a>
                                                        0</a>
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
                        const container = document.getElementById('tranch3container3');

                        loader.style.display = 'block';

                        fetch('/api/get3-batch3-data3')
                            .then(response => response.json())
                            .then(data => {
                                console
                                loader.style.display = 'none';
                                container.style.display = 'block';

                                document.getElementById('cr3t1').textContent = new Intl.NumberFormat().format(data.cr3t1);
                                document.getElementById('db3').textContent = new Intl.NumberFormat().format(data.db3);
                                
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
                                                <b>Assistive</b> Device Requests from (12-July-2024)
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
                                                <div style="font-size: 16px; margin-top: -5px;">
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
                                                <div style="font-size: 16px; margin-top: -5px;">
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
                                                <div style="font-size: 16px; margin-top: -5px;">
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
                                                <div style="font-size: 16px; margin-top: -5px;">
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
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">

                                        <div class="" id="sloader"></div>
                                        <div class="info-box" id="drivebox1" style="display:none;">
                                            <span class="info-box-icon bg-success"><i class="fas fa-user"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>PWD`s Registration</strong></span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <a style="#" id="drivebox1value">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">
                                        <div class="" id="sloader1"></div>
                                        <div class="info-box" id="drivebox2" style="display:none;">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Update Request</strong></span>
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <a style="#" id="drivebox1value2">

                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">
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
                                                <div style="font-size: 16px; margin-top: -5px;">
                                                    <div class="row ml-1">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                T :
                                                            </b>
                                                            <a style="#" id="ddtotal_pwd">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                A :
                                                            </b>
                                                            <a style="#" id="ddapproved_pwd">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                R :
                                                            </b>
                                                            <a style="#" id="ddrejected_pwd">
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                            <b>
                                                                P :
                                                            </b>
                                                            <a style="#" id="ddpending_pwd">
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="">
                                            <span style="font-size:13px;">T:Total, A:Accepted, R:Rejected, P:Pending</span>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">

                                        <div class="info-box" id="drivebox3" style="">
                                            <span class="info-box-icon bg-danger"><i class="fas fa-solid fa-certificate"
                                                    style="color: white;"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><strong>Certified PWD`s<strong></span>
                                                <div style="margin-top: -5px; font-weight:500;">
                                                    <a style="#" id="certified_pwd2">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                                        <div class="card-header" style="background-color: #548dbc;">
                                            <h3 class="card-title">Total in System</h3>
                                        </div>
                                        <div class="card-body">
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
                            <div class="col-md-12 col-sm-12 col-lg-1"></div>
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
                url: 'https://dpmis.punjab.gov.pk/api/pwd_hc',
                method: 'GET',
                success: function(response) {
                    var total_eligible = response.total_eligible;
                    var total_assigned = response.total_assigned;
                    var Total = response.total_verifications;
                    var Verified = response.verified; 
                    // - response.rejected + response.dp + response.v;
                    var Not_Verified = response.not_verified;
                    var Not_Found = response.not_found;
                    var In_Progress = response.in_progress;
                    var Died = response.died;
                    var rejected = response.rejected;
                    // - response.dp - response.v;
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
            var future_appointment = 0;
            var pending_not_certifired = 0;
            var expire_appointment = 0;
            var only_in_infos = 0;
            var Total_infos = 0;
            // Perform the first API call
            fetch('https://dpmis.punjab.gov.pk/livedbytype', {
                    method: 'GET',
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Extract data from the response
                    future_appointment = data.future_appointment;
                    pending_not_certifired = data.pending_not_certifired;
                    expire_appointment = data.expire_appointment;
                    only_in_infos = data.only_in_infos;
                    Total_infos = data.Total_infos;

                    // Now you can use these variables in your code
                })
                .catch(error => {
                    // Hide the loader and alert the user in case of an error
                    document.getElementById('loader').style.display = 'none';
                    document.getElementById('loader121').style.display = 'none';
                    // alert('Failed to fetch livedbytype data');
                });


            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_regn', // Replace with the actual API URL
                method: 'GET',
                success: function(response) {
                    // Extract certified_pwd from the second response
                    var certified_pwd = response.total_pwd_users;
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
                // var myPieChart2 = new Chart(pieCtx2, {
                //     type: "pie",
                //     data: pieData2,
                //     options: {
                //         maintainAspectRatio: false,
                //         plugins: {
                //             tooltip: {
                //                 callbacks: {
                //                     label: function(tooltipItem, data) {
                //                         var label = data.labels[
                //                             tooltipItem
                //                             .dataIndex];
                //                         return label;
                //                     },
                //                     afterLabel: function(tooltipItem,
                //                         data) {
                //                         var dataset = data.datasets[
                //                             tooltipItem
                //                             .datasetIndex];
                //                         var count = dataset.data[
                //                             tooltipItem
                //                             .dataIndex];
                //                         return "Count: " + count;
                //                     },
                //                 },
                //                 titleFont: {
                //                     size: 16, // Adjust tooltip title font size
                //                 },
                //                 bodyFont: {
                //                     size: 16, // Adjust tooltip body font size
                //                 },
                //             },
                //             legend: {
                //                 position: 'bottom', // Move labels to the bottom side
                //                 align: 'middle',
                //                 labels: {
                //                     font: {
                //                         size: 16 // Adjust the font size of chart labels here
                //                     }
                //                 }
                //             }
                //         }
                //     }
                // });
                var myPieChart2 = new Chart(pieCtx2, {
                    type: "pie",
                    data: pieData2,
                    options: {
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
        }

        function executeSecondAjax() {
            // second
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_totalregn',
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
                url: 'https://dpmis.punjab.gov.pk/pwd_appsummary',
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
                url: 'https://dpmis.punjab.gov.pk/pwd_pmt',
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
                url: 'https://dpmis.punjab.gov.pk/pwd_complaint',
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
                url: 'https://dpmis.punjab.gov.pk/pwd_signup',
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
                url: 'https://dpmis.punjab.gov.pk/pwd_update',
                method: 'GET',
                success: function(response) {
                    var update_pwd1 = response.update_pwd1;
                    var update_pwd2 = response.update_pwd2;
                    var updatereq = update_pwd1 + update_pwd2;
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
                url: 'https://dpmis.punjab.gov.pk/pwd_certified',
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
                url: 'https://dpmis.punjab.gov.pk/pwd_totalhemophilia',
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
