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
        #loader12 {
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
    </style>
    
@endsection
@section('content')
    <div class="container">
        {{-- done --}}
        <div class="card margin-left rounded-0 top" style="margin-left:0px; margin-right:-150px;">
            <div class="card-body">
                <div class="row no-gutters mx-0">
                    <div class="col-md-3 col-sm-12 col-lg-3 " style="margin: 0 auto">
                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6"
                        style="padding-left: 30px; padding-right: 30px; position: relative;">
                        <h5 id="inProcessValue" style="position: absolute; top:80px; left:40px"></h5>
                        <div class="" style="padding-top:-100px; margin-top:-100px;">
                            <canvas id="maincontainer" ></canvas>
                        </div>
                        <div id="loader"></div>
                    </div>

                    <div class="col-md-3 col-sm-12 col-lg-3 " style="margin: 0 auto">
                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6" style="padding-left: 25px; padding-right:55px;  position: relative;">
                        <h5 id="inProcessValue1" style="position: absolute; top:-40px; left:40px"></h5>
                        <div class="" style="padding-top:-200px; margin-top:-200px;">
                        <canvas id="container"></canvas>
                        </div>
                        <div id="loader2"></div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6"
                        style="padding-left: 55px; padding-right:20px; position: relative;">
                        <h5 id="fitToWork" style="position: absolute; top:0px; left:60px"></h5>
                        <div class="" style="padding-top:-200px; margin-top:-200px; padding-bottom:-100px; margin-bottom:-100px;">
                        <canvas id="container2"></canvas>
                        </div>
                        <div id="loader3"></div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6" style="padding-left: 55px; padding-right:55px;position: relative;">
                        <h5 id="inProcessValue2" style="position: absolute; top:0px; left:60px"></h5>
                        <div class="" style="padding-top:-200px; margin-top:-180px; padding-bottom:-100px; margin-bottom:-100px;">
                        <canvas id="container3"></canvas>
                        </div>
                        <div id="loader4"></div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6" style="padding-left: 20px; padding-right:20px;position: relative;">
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
                                        <img src="{{ asset('assets/img/health.png') }}" style="height: 35px; width:35px;"
                                            alt="">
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
                                <a href="/director/Appusers" target="_blank"><i class="fa fa-arrow-right"></i> View App
                                    Stats</a>
                            </span>
                            <br>
                            <span class="text-primary">
                                <a href="/director/updateinfostats" target="_blank"><i class="fa fa-arrow-right"></i> View
                                    Update Stats</a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3">
                    <div id="registration_summary" class="card card-stats m-1" style="height:175px; display: none;">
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
                                    <h5 class="font-weight-bold card-title text-uppercase pt-3" style="margin-left:-10px;">
                                        Registration
                                    </h5>
                                </div>
                            </div>
                            <span class="text-success"><i class="fa fa-arrow-right"></i> Registration Record </span>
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
                                <a href="/director/stats/fittowork/pmtscore/total">
                                    <b id="pmtscore_total"></b>
                                </a>
                            </span>
                            <br>
                            <span class="text-success"><i class="fa fa-arrow-right"></i> Fit To Work:
                                <a href="/director/stats/fittowork/pmtscore/yes">
                                    <b id="pmtscore_fit_yes"></b>
                                </a>
                            </span>
                            <br>
                            <span class="text-secondary"><i class="fa fa-arrow-right"></i> Not Fit To Work:
                                <a href="/director/stats/fittowork/pmtscore/no">
                                    <b id="pmtscore_fit_no"></b>
                                </a>
                            </span>
                            <br>
                            <span class="text-primary"><i class="fa fa-arrow-right"></i> Not Defined:
                                <a href="/director/stats/fittowork/pmtscore/notdefined">
                                    <b id="pmtscore_fit_null"></b>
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
                                    <h5 class="font-weight-bold card-title text-uppercase pt-2">PWD`s <br> Complaints</h5>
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
        {{-- done --}}
        <div >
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
                        <div class="col-md-2 col-lg-2 col-sm-2">
                            <a href="/director/disteh/processreport" style= "margin-left:70px; margin-top:125px;" class="btn btn-primary">DAB/TAB Stats</a>
                        </div>
                         <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                            <!-- Card 5 -->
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
                        <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                            <div class="" id="sloader1"></div>
                            <div class="info-box" id="drivebox2" style="display: none;">
                                <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><strong>Update Request</strong></span>
                                    <div style="font-size: 16px; margin-top: -5px;">
                                        <strong>
                                            <a style="#"  id="drivebox1value2">
                                               
                                            </a>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                            <div class="info-box"  id="drivebox3" style="position:relative;display: none;">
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
                            <div style="position:absolute; top:110px; left:0px;">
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
        {{--  --}}
        <div>
            <div id="typebox1" class="grid margin-left mt-5" style="margin-left:0px; margin-right:-150px; display:none;">
                <div class="grid-item m-0 padding-0 px-0 intellect" id="typecard1" style="display:none;">
                    <div class="card rounded h-75 w-75 m-0 p-0">
                        <div class="d-flex justify-content-center mt-2">
                            <img class="card-image-top" width="40%" height="72px;" src="{{ asset('frontside/dist/img/visualization.png') }}" alt="">
                        </div>
                        <p class="card-title d-flex justify-content-center mt-3 fontsize">Visually Impaired</p>
                        <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge" id="typevalue1" style="background-color:#0e3e66;width:50%;color:white;">
                            </p>
                        </a>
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
                        <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge ml-1" id="typevalue2total"
                                style="background-color:#0e3e66;width:50%;color:white;">
                            </p>
                        </a>
                        <div class="card-body">
                        </div>
    
                        <span class="tooltiptext">Hearing Impaired (Deaf & Dumb): <span id="typevalue2new"></span>,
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
                        <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge" id="typevalue3total"
                                style="background-color:#0e3e66;width:50%;color:white;">
                            </p>
                        </a>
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
                        <a href="https://dpmis.punjab.gov.pk/director/dabsdashboard" target="_blank">
                            <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge" id="typevalue4total"
                                style="background-color:#0e3e66;width:50%;color:white;">
                            </p>
                        </a>
    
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
                        <p class="card-title d-flex justify-content-center mt-3 fontsize">Von-Willebrand Disease</p>
                        <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge" id="pwd_totalhemophilia"
                            style="background-color:#0e3e66;width:50%;color:white;">
                            
                        </p>
                        <span class="tooltiptext">
                            Von-Willebrand Disease: <span id="pwd_totalhemophilia2"></span>
    
                        </span>
                        <div class="card-body">
                        </div>
                        <p class="card-title d-flex justify-content-center fontsize"
                            style="position:absolute; margin-left:80px; margin-top:77px; margin-right:10px;" id="">Others <span id="total_types_other"
                                class="card-title justify-content-center badge badge-light"
                                style="background-color:#1e5f95;width:50%;color:white; padding-left:5px; padding-right:5px; margin-top:3px;">
                            </span></p>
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
    {{-- 
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Show the loader
            $('#loader').show();
            // Perform the first API call
            $.ajax({
                url: 'https://dpmis.punjab.gov.pk/livedbytype',
                method: 'GET',
                success: function(response) {
                    // Extract data from the first response
                    var future_appointment = response.future_appointment;
                    var pending_not_certifired = response.pending_not_certifired;
                    var expire_appointment = response.expire_appointment;
                    var only_in_infos = response.only_in_infos;
                    var Total_infos = response.Total_infos;

                    // Perform the second API call
                    $.ajax({
                        url: 'https://dpmis.punjab.gov.pk/pwd_regn', // Replace with the actual API URL
                        method: 'GET',
                        success: function(response) {
                            // Extract certified_pwd from the second response
                            var certified_pwd   = response.total_pwd_users;
                            var total_yes       = response.total_yes;
                            var total_no        = response.total_no;
                            var total_null      = response.total_null;
                            var total_male      = response.total_male;
                            var total_female    = response.total_female;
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
                            $('#inProcessValue').text('Total in System: (' + totalsystem +
                                ')');
                            $('#fitToWork').text('Fit To Work:');
                            var labels2 = ["Certified PWD`s", "In-Process PWD`s",
                                "Idle PWD`s"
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
                                                size: 16, // Adjust tooltip title font size
                                            },
                                            bodyFont: {
                                                size: 16, // Adjust tooltip body font size
                                            },
                                        },
                                        legend: {
                                            position: 'left', // Move labels to the left side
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

                            var pieData4 = {
                                labels: labeledData4,
                                datasets: [{
                                    label: "Number of PWD`s",
                                data: counts4,
                                backgroundColor: [
                                    "#61e66f", "#f9d304", "#24685d",
                                    "#fdec3a", "#000000", "#fced37"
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
                                        position: 'left', // Move labels to the left side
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
                                            position: 'left', // Move labels to the left side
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
                                        position: 'left', // Move labels to the left side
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
                alert('Failed to fetch livedbytype data');
            }
        });
    });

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
                var labels = ["WEB: ", "APP: ", "Service Provider: "];
                    var counts = [
                        totalpwdweb,
                        totalpwdapp,
                        totalpwdsp,
                    ];

                    // Combine labels with counts
                    var labeledData = labels.map(function(label, index) {
                        // Format count as numeric value with commas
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
                                    position: 'left', // Move labels to the left side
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
                    $('#loader5').hide();
                    $('#loader6').show();
                    app_summary();
                },
                error: function(error) {
                    $('#loader5').hide();
                    alert('Failed to fetch livedbytype data');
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
                    alert('Failed to fetch livedbytype data');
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
                    alert('Failed to fetch livedbytype data');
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
                    alert('Failed to fetch livedbytype data');
                }
            });
        }
        function show_driveframe() {
            $('#driveframe').show();
            $('#loader10').hide();
            $('#sloader').show();
            pwd_signup();
        }
        function pwd_signup(){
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
                    alert('Failed to fetch drive1 data');
                }
            });
        }
        function pwd_update(){
             $.ajax({
                url: 'https://dpmis.punjab.gov.pk/pwd_update',
                method: 'GET',
                success: function(response) {
                    var update_pwd1     = response.update_pwd1; 
                    var update_pwd2     = response.update_pwd2; 
                    var updatereq       = update_pwd1+update_pwd2; 
                    var ddapproved_pwd  = response.ddapproved_pwd; 
                    var ddrejected_pwd  = response.ddrejected_pwd; 
                    var ddpending_pwd   = response.ddpending_pwd; 
                    var ddtotal_pwd     = response.ddtotal_pwd; 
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
                    alert('Failed to fetch drive23 data');
                }
            });
        }
        function pwd_certified(){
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
                    alert('Failed to fetch drive4 data');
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
                    alert('Failed to fetch drive5 data');
                }
            });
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
@endsection
