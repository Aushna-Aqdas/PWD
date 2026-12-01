@extends('frontside.layouts.app')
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

        .info-box {
            height: 100px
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
            width: 80px;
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
            line-height: 1.8;
            -ms-flex: 1;
            flex: 1;
            padding: 0 10px;
            overflow: hidden;
        }

        .info-box .info-box-number {
            display: block;
            margin-top: .25rem;
            font-weight: 700;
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
@endsection
@section('content')
    <div class="container">

        <div class="card margin-left rounded-0 top" style="margin-left:0px; margin-right:-150px;">
            <div class="card-body">

                <div class="row no-gutters mx-0">
                    <div class="col-md-6 col-sm-12 col-lg-6 mx-auto" id="container" style="margin: 0 auto">

                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6" id="container2">

                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6" id="container3" style=" width:100%;height:50%;">

                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6" style="padding-left: 150px; padding-right:150px;">
                        <canvas id="Pieusers"></canvas>
                    </div>
                </div>
                <div class="row no-gutters mx-0">
                    {{-- <div class="col-md-4">
                        <span id="toggleChartButton" onclick="handleChartAPP()" style="cursor: pointer; color: steelblue;">
                            Total App PWD`s : {{ $app_summary->Loggedin }} </span>
                        <br>
                        <a href="/director/Appusers" target="_blank">View App Stats</a>
                        <br>
                        <a href="/director/updateinfostats" target="_blank">View Update Stats</a>
                    </div>
                    <div class="col-md-4">
                        <p>New Registration since April 2022: {{ number_format($certinew ?? '') }}
                            <br>
                            Old Digitized Record: {{ number_format($oldfile ?? '') }}

                        </p>
                    </div>
                    <div class="col-md-4">
                        <p>
                            <!-- Old Data (scan): {{number_format($finalold  ?? '')}}
                            <br>
                            Old Data Entry (Vendor): {{number_format($oldvendordata ?? '')}}
                            <br>
                            Old Data (QA): {{number_format($qa  ?? '')}} -->
                            BISP PMT Score:
                            <br>
                            &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Fit To Work :
                            <a href="/director/stats/fittowork/pmtscore/yes"> {{ number_format($pmtscore[0]->pmtscorefityes) }}</a>
                            <br>
                            &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Not Fit To Work
                            :<a href="/director/stats/fittowork/pmtscore/no"> {{ number_format($pmtscore[0]->pmtscorefitno) }}</a>
                            <br>
                            &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Not Defined :<a
                                href="/director/stats/fittowork/pmtscore/notdefined">
                                {{ number_format($pmtscore[0]->pmtscorefitnull) }}</a>

                        </p>
                    </div> --}}
                    <div class="col-md-12 col-sm-12 col-lg-12 mx-auto" id="container4"
                        style="margin: 0 auto; display: none;">
                        <h2>
                            <a href="/director/Appusers" target="_blank">APP PWD`s</a>
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="margin-left mt-5" style="margin-left:0px; margin-right:-150px;">
            <div class="row">
                <div class="col-xl-3 col-lg-3">
                    <div class="card card-stats m-1" style="height:165px;">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-danger text-white rounded-circle shadow p-2"
                                        style="border: 1px solid black;">
                                        <img src="assets/img/health.png" style="height: 35px; weight:35px;" alt="">
                                    </div>
                                </div>
                                <div class="col">
                                    <h5 class="font-weight-bold  card-title text-uppercase pt-3">APP PWD`s</h5>
                                </div>
                            </div>

                            <span class= "text-success" id="toggleChartButton" onclick="handleChartAPP()"
                                style="cursor: pointer; color: steelblue;">
                                <i class="fa fa-arrow-right"></i> Total App PWD`s :
                                <b>{{ number_format($app_summary->Loggedin) }} </b></span>
                            <br>
                            <span class= "text-secondary">
                                <a href="/director/Appusers" target="_blank"><i class="fa fa-arrow-right"></i> View App
                                    Stats</a>
                            </span>
                            <br>
                            <span class= "text-primary">
                                <a href="/director/updateinfostats" target="_blank"><i class="fa fa-arrow-right"></i>
                                    View Update Stats</a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3">
                    <div class="card card-stats m-1" style="height:165px;">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto" style="">
                                    <div class="icon icon-shape bg-success text-white rounded-circle shadow p-2"
                                        style="border: 1px solid black; ">
                                        <img src="assets/img/oldrecord.png" style="height: 35px;" alt="">
                                    </div>
                                </div>
                                <div class="col">
                                    <h5 class="font-weight-bold  card-title text-uppercase pt-3" style="margin-left:-10px;">
                                        Registration </h5>
                                </div>
                            </div>

                            <span class= "text-success"><i class="fa fa-arrow-right"></i> Registeration Record </span>
                            <br>
                            <span class= "text-secondary"><i class="fa fa-arrow-right"></i> Since April-22:
                                <b>{{ number_format($certinew ?? '') }}</b>
                            </span>
                            <br>
                            <span class= "text-primary"><i class="fa fa-arrow-right"></i> Old PWD`s :
                                <b>{{ number_format($oldfile ?? '') }}</b>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3">
                    <div class="card card-stats m-1" style="height:165px;">
                        <div class="card-body">
                            <div class="row mt-2">
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-primary text-white rounded-circle shadow p-2"
                                        style="border: 1px solid black; margin-top:-4px;">
                                        <img src="assets/img/social_care.png" style="height: 35px;" alt="">
                                    </div>
                                </div>
                                <div class="col">
                                    <h5 class="font-weight-bold  card-title text-uppercase mb-0 pt-2"
                                        style="margin-left:-10px;">BISP PMT Score</h5>
                                </div>
                            </div>

                            <span class= "text-success"><i class="fa fa-arrow-right"></i>
                                Fit To Work :
                                <a href="/director/stats/fittowork/pmtscore/yes">
                                    <b>{{ number_format($pmtscore[0]->pmtscorefityes) }}</b>
                                </a>
                            </span>
                            <br>
                            <span class= "text-secondary"><i class="fa fa-arrow-right"></i>
                                Not Fit To Work :
                                <a href="/director/stats/fittowork/pmtscore/no">
                                    <b>{{ number_format($pmtscore[0]->pmtscorefitno) }}</b>
                                </a>
                            </span>
                            <br>
                            <span class= "text-primary"><i class="fa fa-arrow-right"></i>
                                Not Defined :
                                <a href="/director/stats/fittowork/pmtscore/notdefined">
                                    <b>{{ number_format($pmtscore[0]->pmtscorefitnull) }}</b>
                                </a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3">
                    <div class="card card-stats m-1" style="height:165px;">
                        <div class="card-body">
                            <div class="row" style="margin-bottom:-3px;">
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-warning text-white rounded-circle shadow p-2"
                                        style="border: 1px solid black;">
                                        <img src="assets/img/complaint.png" style="height: 40px;" alt="">
                                    </div>
                                </div>
                                <div class="col">
                                    <h5 class="font-weight-bold  card-title text-uppercase pt-2 ">PWD`s <br> Complaints
                                    </h5>
                                </div>

                            </div>
                            <span class= "text-success"><i class="fa fa-arrow-right"></i>
                                Total Complaints : <b>{{ number_format($complaintdata['complaint_total']) }}</b>
                            </span>
                            <br>
                            <span class= "text-secondary"><i class="fa fa-arrow-right"></i>
                                Resolved Complaints : <b>{{ number_format($complaintdata['complaint_resolved']) }}</b>
                            </span>
                            <br>
                            <span class= "text-primary"><i class="fa fa-arrow-right"></i>
                                Pending Complaints : <b>{{ number_format($complaintdata['complaint_pending']) }}</b>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card rounded-0 top mt-5"
            style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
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
                    <div class="col-md-2 col-lg-2 col-sm-2">

                    </div>
                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                        <!-- Card 5 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-user"
                                    style="color: white;"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text"><strong>PWD`s Registration</strong></span>
                                <div style="font-size: 16px; margin-top: -5px;">
                                    <strong>
                                        <a style="#">
                                            {{ number_format($pwdsignin[0]->signup_pwd) }}
                                        </a>
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text"><strong>Update Request</strong></span>
                                <div style="font-size: 16px; margin-top: -5px;">
                                    <strong>
                                        @php
                                            $upbasic = $pwd[0]->update_pwd1;
                                            $updd = $pwd[0]->update_pwd2;
                                            $updatereq = $upbasic + $updd;
                                        @endphp
                                        <a style="#">
                                            {{ number_format($updatereq) }}
                                        </a>
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                        <div class="info-box" style="position:relative;">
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
                                            <a style="#">
                                                {{ number_format($pwd[0]->ddtotal_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                         A :
                                        <strong>
                                            <a style="#">
                                                {{ number_format($pwd[0]->ddapproved_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                         R :
                                        <strong>
                                            <a style="#">
                                                {{ number_format($pwd[0]->ddrejected_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                         P :
                                        <strong>
                                            <a style="#">
                                                {{ number_format($pwd[0]->ddpending_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="position:absolute; top:110px; left:0px;">
                        <span style="font-size:13px;">T:Total, A:Accepted, R:Rejected, P:Pending</span>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                        <!-- Card 5 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-solid fa-certificate"
                                    style="color: white;"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text"><strong>Certified PWD`s<strong></span>
                                <div style="font-size: 16px; margin-top: -5px;">
                                    <strong>
                                        <a style="#">
                                            {{ number_format($pwdcertified[0]->certified_pwd) }}
                                        </a>
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="grid margin-left mt-5" style="margin-left:0px; margin-right:-150px;">

            <div class="grid-item m-0 padding-0 px-0 intellect">
                <div class="card rounded h-75 w-75 m-0 p-0">
                    <div class="d-flex justify-content-center mt-2">
                        <img class="card-image-top" width="40%" height="72px;"
                            src="{{ asset('frontside/dist/img/visualization.png') }}" alt="">
                    </div>
                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Visually Impaired</p>
                    <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                            style="background-color:#0e3e66;width:50%;color:white;">
                            {{ number_format($total_visual_impaired ?? '') }}</p>
                    </a>
                    <span class="tooltiptext">{{ $docforms[6]->name ?? '' }}:
                        {{ number_format($total_visual_impaired ?? '') }}

                    </span>
                    <div class="card-body">
                    </div>

                </div>
            </div>

            <div class="grid-item m-0 padding-0 px-0 intellect">
                <div class="card rounded h-75 w-75 m-0 p-0">
                    <div class="d-flex justify-content-center mt-2">
                        <img class="card-image-top" width="40%" height="72px;"
                            src="{{ asset('frontside/dist/img/hearing-aid.png') }}" alt="">
                    </div>
                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Hearing Impaired</p>
                    <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge ml-1"
                            style="background-color:#0e3e66;width:50%;color:white;">
                            {{ number_format($total_hearing ?? '') }}
                        </p>
                    </a>
                    <div class="card-body">
                    </div>

                    <span class="tooltiptext">{{ $docforms[0]->name ?? '' }}: {{ number_format($hearing_new ?? '') }},
                        {{ $docforms[1]->name ?? '' }}:{{ number_format($hearing_new_2 ?? '') }}

                    </span>
                </div>
            </div>
            <div class="grid-item m-0 padding-0 px-0 intellect">
                <div class="card rounded h-75 w-75 m-0 p-0">
                    <div class="d-flex justify-content-center mt-2">
                        <img class="card-image-top" width="40%" height="72px;"
                            src="{{ asset('frontside/dist/img/physical-therapy.png') }}" alt="">
                    </div>
                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Physically Impaired</p>
                    <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                            style="background-color:#0e3e66;width:50%;color:white;">
                            {{ number_format($total_physical ?? '') }}
                        </p>
                    </a>
                    <span class="tooltiptext">
                        {{ $docforms[5]->name ?? '' }}: {{ number_format($physical_new ?? '') }},
                        {{ $docforms[4]->name ?? '' }}:{{ number_format($physical_new_1 ?? '') }}

                    </span>
                    <div class="card-body">
                    </div>

                </div>
            </div>

            <div class="grid-item">
                <div class="card rounded h-75 w-75 m-0 p-0 intellect">
                    <div class="d-flex justify-content-center mt-2">
                        <img class="card-image-top" width="40%" height="72px;"
                            src="{{ asset('frontside/dist/img/idea.png') }}" alt="">
                    </div>
                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Intellectual Impaired</p>
                    <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                            style="background-color:#0e3e66;width:50%;color:white;">
                            {{ number_format($total_intellectual) }}

                        </p>
                    </a>

                    <span class="tooltiptext">{{ $docforms[3]->name ?? '' }}:{{ number_format($total_intellectual) }}

                    </span>


                    <div class="card-body">
                    </div>
                </div>
            </div>

            <div class="grid-item">
                <div class="card rounded h-75 w-75 m-0 p-0 intellect" style="position: relative;">
                    <div class="d-flex justify-content-center mt-2">
                        <img class="card-image-top" width="40%" height="72px;"
                            src="{{ asset('frontside/dist/img/dna.png') }}" alt="">
                    </div>
                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Von-Willebrand Disease</p>
                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                        style="background-color:#0e3e66;width:50%;color:white;">
                        {{ number_format($total_others_hemophilia[0]->total_visual ?? '') }}
                    </p>
                    <span class="tooltiptext">
                        Von-Willebrand Disease:{{ number_format($total_others_hemophilia[0]->total_visual) }}

                    </span>
                    <div class="card-body">
                    </div>
                    <p class="card-title d-flex justify-content-center fontsize"
                        style="position:absolute; margin-left:80px; margin-top:77px; margin-right:10px;">Others <span
                            class="card-title justify-content-center badge badge-light"
                            style="background-color:#1e5f95;width:50%;color:white; padding-left:5px; padding-right:5px; margin-top:3px;">
                            {{ number_format($total_types_other ?? '') }}
                        </span></p>
                </div>
            </div>
            <div class="grid-item">
                <div class="card rounded h-75 w-75 m-0 p-0 intellect d-none">
                    <div class="d-flex justify-content-center mt-2">
                        <img class="card-image-top" width="40%" height="72px;"
                            src="{{ asset('frontside/dist/img/idea.png') }}" alt="">
                    </div>
                    <p class="card-title d-flex justify-content-center mt-3 fontsize">Others Disability</p>
                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                        style="background-color:#0e3e66;width:50%;color:white;">{{ number_format($total_others ?? '') }}
                    </p>
                    <span class="tooltiptext">Skin: {{ number_format($total_others_skin[0]->total_visual) }}, Hemophilia
                        and
                        Von-Willebrand Disease:{{ number_format($total_others_hemophilia[0]->total_visual) }},
                        Medical Treatment: {{ number_format($total_other_medical[0]->total_visual) }}
                    </span>
                    <div class="card-body">
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/Highcharts/code/highcharts.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/modules/export-data.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/highcharts-more.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/modules/exporting.js') }}"></script>
    <script src="{{ asset('assets/Highcharts/code/modules/accessibility.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
    <?php
        $totalpwdweb_formatted = number_format($totalpwdweb);
        $totalpwdapp_formatted = number_format($totalpwdapp);
        $totalpwdsp_formatted = number_format($totalpwdsp);
    ?>
    <script>
        var labels = ["Web PWDs", "Mobile App PWDs", "Service Provider PWDs"];
        var counts = [
             {{ number_format($totalpwdweb) }},
            {{ number_format($totalpwdapp) }},
            {{ number_format($totalpwdsp) }},
        ];

        // Combine labels with counts
        var labeledData = labels.map(function(label, index) {
            return label + " (" + counts[index] + ")";
        });

        var pieData = {
            labels: labeledData,
            datasets: [{
                label: "Number of PWDs",
                data: counts,
                backgroundColor: [
                    "#68B3C8",
                    '#FF8C42',
                    "#E57B3D",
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
                            var dataset = data.datasets[tooltipItem.datasetIndex];
                            var count = dataset.data[tooltipItem.index];
                            return "Count: " + count;
                        },
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 16, // Adjust the font size of chart labels here
                                color: 'black' 
                            }
                        }
                    }
                }

            }
        });
    </script>
    <script>
        Highcharts.chart('container', {
            colors: ['#61e66f', '#f9d304', '#24685d', '#fdec3a', '#000000', '#fced37'],
            chart: {

                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie',
                marginTop: 30,
                marginRight: 10,
                marginLeft: 10,
                marginBottom: 40,
                spacingTop: 0,
                spacingBottom: 0,
                spacingLeft: 0,
                spacingRight: 0
            },
            tspan: {
                stroke: 'none',
            },
            credits: {
                enabled: false
            },
            title: {
                text: ' Total PWD',
            },
            subtitle: {
                text: new Intl.NumberFormat('en').format({{ $total_pwd_users }}),
                style: {
                    fontSize: '20px',
                    borderColor: '#0E3E66',
                    borderWidth: 2,

                },
                margin: 50

            },

            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            plotOptions: {
                pie: {
                    size: '70%',
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} %',

                    }
                }
            },

            series: [{
                name: 'PWD Users',
                colorByPoint: true,
                radius: '70%',
                center: ['50%', '50%'],
                itemStyle: {
                    normal: {
                        borderWidth: 1,
                        borderColor: '#fff'
                    }
                },
                data: [

                    {
                        name: 'Visual',
                        y: {{ $total_visual_impaired }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: 20,
                            marginTop: -4
                        }
                    },
                    {
                        name: 'Hearing',
                        y: {{ $total_hearing }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -1
                        }
                    },
                    {
                        name: 'Physical',
                        y: {{ $total_physical }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -4
                        }
                    },

                    {
                        name: 'Intellectual',
                        y: {{ $total_intellectual }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: 20,
                            marginTop: -4
                        }
                    },
                    {
                        name: 'Von-Willebrand',
                        y: {{ $total_hemophilia }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: 15,
                            marginTop: -4
                        }
                    },

                    {
                        name: 'Others',
                        y: {{ $total_types_other }},
                        sliced: true,
                        selected: true,
                    },
                ],
                dataLabels: {
                    formatter: function() {
                        const point = this.point;
                        return '<span style="color: ' + point.color + '">' +
                            point.name + ': ' + point.y + '%</span>';
                    }
                }

            }]
        });
        var tno = new Intl.NumberFormat('en').format({{ $total_no }});
        var tnd = new Intl.NumberFormat('en').format({{ $total_null }});

        const graphSubtitles = `
        <span class="subtitle1">Not Fit to Work: ` + tno + `</span><br>
        <span class="subtitle2">Not Defined: ` + tnd + `</span>
    `;
        Highcharts.chart('container2', {
            colors: ['#d1461b', '#e0dc56', 'pink'],
            chart: {
                inverted: true,
                polar: true,
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie',
                marginTop: 30,
                marginRight: 10,
                marginLeft: 10,
                marginBottom: 40,

            },
            credits: {
                enabled: false
            },
            title: {
                text: 'Fit to Work:' + ' ' + new Intl.NumberFormat('en').format({{ $total_yes }}),
            },
            subtitle: {
                text: graphSubtitles,
                style: {
                    fontSize: '16px',
                    color: 'rgb(51, 51, 51)',
                },
                margin: 50

            },
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            plotOptions: {
                pie: {
                    shadow: false,
                    size: '70%',
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                    }
                },

            },
            series: [{
                name: 'Fit To Work',
                colorByPoint: true,
                data: [{
                        name: 'Yes',
                        y: {{ $total_yes }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -4
                        }
                    },
                    {
                        name: 'No',
                        y: {{ $total_no }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -4
                        }
                    },
                    {
                        name: 'Not defined',
                        y: {{ $total_null }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -4
                        }
                    },

                ],
                dataLabels: {
                    formatter: function() {
                        const point = this.point;
                        return '<span style="color: ' + point.color + '">' +
                            point.name + ': ' + point.y + '%</span>';
                    }
                }
            }]
        });
        var ftno = new Intl.NumberFormat('en').format({{ $total_female }});
        var ttnd = new Intl.NumberFormat('en').format({{ $total_transgender }});

        const newSubtitles = `
        <span class="subtitle1">Females: ` + ftno + `</span><br>
        <span class="subtitle2">Transgender: ` + ttnd + `</span>
    `;
        Highcharts.chart('container3', {
            colors: ['#525298', 'pink', 'red'],
            chart: {
                type: 'column',
                inverted: true,
                polar: true,
                type: 'pie',
                marginTop: 30,
                marginRight: 10,
                marginLeft: 5,
                marginBottom: 40,
            },
            credits: {
                enabled: false
            },
            title: {
                text: 'Males:' + ' ' + new Intl.NumberFormat('en').format({{ $total_male }}),

            },
            subtitle: {
                text: newSubtitles,
                style: {
                    fontSize: '18px',
                    color: 'rgb(51, 51, 51)',
                },
                margin: 50

            },
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            plotOptions: {
                pie: {
                    size: '70%',
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                    }
                }
            },
            series: [{
                name: 'Gender',
                colorByPoint: true,
                data: [{
                        name: 'Males',
                        y: {{ $total_male }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -4
                        }
                    },
                    {
                        name: 'Females',
                        y: {{ $total_female }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -4
                        }
                    },
                    {
                        name: 'Transgender',
                        y: {{ $total_transgender }},
                        sliced: true,
                        selected: true,
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                            distance: -10,
                            marginTop: -4
                        }
                    },

                ]
            }]
        });

        var baseUrl = '/director/Appusers';
        Highcharts.chart('container4', {
            chart: {

                type: 'column',
                backgroundColor: 'transparent',
            },
            title: {
                text: 'Total APP PWD`s',
            style: {
                fontSize: '24px',
                color: 'black',
                backgroundColor: null,
            }
        },
        credits: {
            enabled: false,
        },
        xAxis: {
            categories: ['SIGNIN PWD`s', 'SIGNUP PWD`s', 'Info Form PWD`s', 'Appointments',
                    'Update Info Requests', 'Reassessment Requests', 'DRTC Requests', 'Nasheman Requests'
                ],
            },
            yAxis: {
                title: {
                    text: 'APP Requests',
                }
            },

            series: [{
                name: 'APP DATA',
                data: [{
                    y: {{ $app_summary->Loggedin }},
                    color: 'darkblue',
                    url: baseUrl,
                }, {
                    y: {{ $app_summary->Registered }},
                    color: 'steelblue',
                    url: baseUrl,
                }, {
                    y: {{ $app_summary->Pwdpinfos }},
                    color: 'tomato',
                    url: baseUrl,
                }, {
                    y: {{ $app_summary->Appointments }},
                    color: 'limegreen',
                    url: baseUrl,
                }, {
                    y: {{ $app_summary->UpdateInfos }},
                    color: 'yellow',
                    url: baseUrl,
                }, {
                    y: {{ $app_summary->Reassessments }},
                    color: 'gold',
                    url: baseUrl,
                }, {
                    y: {{ $app_summary->DRTCrequests }},
                    color: 'darkred',
                    url: baseUrl,
                }, {
                    y: {{ $app_summary->NashemanRequests }},
                    color: 'pink',
                    url: baseUrl,
                }],
                dataLabels: {
                    enabled: true,
                    color: 'white',
                    style: {
                        fontSize: '16px',
                    }
                }
            }],
            plotOptions: {
                series: {
                    point: {
                        events: {
                            click: function() {
                                if (this.options.url) {
                                    window.location.href = this.options.url;
                                }
                            }
                        }
                    }
                }
            },
        });

        function handleChartAPP() {
            document.getElementById('toggleChartButton').addEventListener('click', function() {
                var chartContainer = document.getElementById('container4');
                if (chartContainer.style.display === 'none') {
                    chartContainer.style.display = 'block';
                    createChart();
                } else {
                    chartContainer.style.display = 'none';
                }
            });
        }
    </script>
@endsection
