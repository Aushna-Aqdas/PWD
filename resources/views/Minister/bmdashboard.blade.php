
@extends('frontside.layouts.app')
@section('content')
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bmadmin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    <!-- Bootstrap JS and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
     <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


    <style>
        html {
            overflow-x: hidden;
        }
        
        .chart-container {
            display: flex;
        }

        .chart {
            width: 50%;
            height: 350px;
            float: right;
        }

        #zagzchart {
            width: 90%;
            height: 300px;
        }

        .breadcrumb li a {
            padding: 0 20px;

            font-family: 'Your Preferred Font', sans-serif;
            /* Replace 'Your Preferred Font' with the desired font family */
            font-style: normal;
            position: relative;
            /* Position relative to handle the border */
        }

        /* On hover, change the text color and add an underline */
        .breadcrumb li a:hover {
            color: darkgrey;
            /* You can choose a different color for the hover state */
            border-bottom: 2px solid darkgrey;
            /* Add an underline on hover */
        }

        /* On focus/active (when selected), add an underline */
        .breadcrumb li a:focus,
        .breadcrumb li a:active {
            border-bottom: 2px solid darkgrey;
            /* Add an underline when selected */

            /* starting of the progress-meter*/
        }
        .mt12 {
            position: relative;
        }

        .progress-meter {
            width: 80%;
            margin: auto;
        }

        .progress-meter {
            width: 80%;
            margin: 150px auto 0 auto;

        }

        .progress-meter .track {
            position: relative;
            height: 2px;
            background: #89cff0;
            margin-left: -20px;
            top: -135px;
        }

        /* ================= */

        .sms2:after {
            background: url({{ asset('images/track/sms1.png') }}) no-repeat 0 0;
            background-size: 86%;
            padding-left: 13px;
            padding-top: 9px;
            background-origin: content-box, padding-box;
            content: '';
            position: absolute;
            top: -90px;
            left: 640px;
            width: 60px;
            height: 60px;
            border: 2px solid #fff;
            border-radius: 100%;
        }



        .sms2 a {
            position: absolute;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
            color: rgb(248, 250, 248);
            background-color: none;
            line-height: 23px;
            top: -130px;
            left: 950px;
        }

        .progress-meter .sms2_track {
            position: relative;
            width: 2px;
            height: 60px;
            top: -135px;
            background: #89cff0;
            margin-left: 20px;
            left: 650px;
        }

        .progress-meter .sms_track {
            position: relative;
            width: 2px;
            height: 60px;
            top: -75px;
            left: 45px;
            background: #89cff0;
            margin-left: 20px;
        }

        .sms:after {
            background: url("{{ asset('images/track/sms1.png') }}") no-repeat 0 0;
            background-size: 86%;
            padding-left: 13px;
            padding-top: 9px;
            background-origin: content-box, padding-box;
            content: '';
            position: absolute;
            top: -100px;
            left: 36px;
            /* background-color: #259bdb; */
            width: 60px;
            height: 60px;
            border: 2px solid #fff;
            border-radius: 100%;
        }

        .sms a {
            position: absolute;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
            color: rgb(248, 250, 248);
            background-color: none;
            line-height: 23px;
            top: -130px;
            left: 99px;
        }

        @media (max-width: 1023px) and (min-width: 961px) {
            .progress-meter .sms_track {
                height: 60px;
                left: 30px;
            }

            .sms:after {
                position: absolute;
                top: -100px;
                left: 22px;
            }

            .sms a {
                top: -130px;
                left: 42px;
            }

            .sms2:after {
                position: absolute;
                top: -100px;
                left: 600px;
            }

            .sms2 a {
                top: -130px;
                left: 600px;
            }

            .progress-meter .sms2_track {
                height: 60px;
                left: 600px;
            }
        }

        @media (max-width: 1279px) and (min-width: 1024px) {
            .progress-meter .sms_track {
                height: 60px;
                left: 50px;
            }

            .sms:after {
                position: absolute;
                top: -100px;
                left: 43px;
            }

            .sms a {
                top: -130px;
                left: 65px;
            }

            .sms2:after {
                position: absolute;
                top: -100px;
                left: 730px;
            }

            .sms2 a {
                top: -130px;
                left: 750px;
            }

            .progress-meter .sms2_track {
                left: 760px;
            }
        }

        @media (max-width: 960px) {
    .progress-meter .sms_track,
    .sms:after,
    .sms a,
    .sms2:after,
    .sms2 a,
    .progress-meter .sms2_track,
    .progress-meter .track {
        display: none;
    }

    .progress-meter .progress-point {
            margin-bottom: 10px;
        padding-top: 210px;
        padding-left: 40px;
        font-size: 8px !important; 
    }
}





        @media (min-width: 961px) {

            .sms_mobile,
            .sms2_mobile {
                display: none;
            }
        }

        /* =========== */
        .progress-meter .progress-points {
            position: relative;
            margin: -15px 0 0;
            padding: auto;
            list-style: none;
            top:-190px;
        }

 /* 1 */
        .progress-meter .progress-point.step-contact:before {
            content: " {{ $totalapplication }}";
            background: none;
            font-size: 16px;
            padding-top: 14px;
        }

        /* 2 */
        .progress-meter .progress-point.step-offer:before {
            content: " {{ $data['totalapplicationassigned'] }}";
            background: none;
            font-size: 16px;
            padding-top: 14px;

        }

        .progress-meter .progress-point.step-4:before {
            content: " {{ $verified[0]->verify_users }}";
            background: none;
            font-size: 16px;
            padding-top: 14px;

        }

        .progress-meter .progress-point.step-5:before {

            content: "{{ $comverify[0]->verify_users }}";
            background: none;
            font-size: 16px;
            padding-top: 14px;

        }

        .progress-meter .progress-point.step-6:before {
            /* content:"\f09d"!important; */
            content: "";
            /* background: url("images/track/TEVTA.png") no-repeat 0 0; */
            background: url({{ asset('images/track/fd1.png') }} ) no-repeat 0 0;
            background-size: 100%;
            background-origin: content-box, padding-box;
            padding: 10px;
        }

        .progress-meter .progress-point.step-7:before {
            content: "{{ $checkcopy[0]->verify_users }}";
            background: none;
            font-size: 16px;
            padding-top: 14px;
        }

        .progress-meter .progress-point.step-8:before {
            content: "";
            background: url({{ asset('images/track/ms-aproval.png') }} ) no-repeat 0 0;
            background-size: 106%;
        }

        .progress-meter .progress-point.bg-track:before {
            background-color: #00FF7F;
        }

        /* icon style */

        .progress-meter .progress-point:before {
            display: block;
            margin: -16px auto 0;
            content: " ";
            font-size: 26px;
            font-family: FontAwesome;
            color: #fff;
            background-color: #259bdb;
            height: 60px;
            padding: 11px 0 0 0;
            width: 60px;
            border: 2px solid white;
            border-radius: 55px;
        }

        .progress-step-meta {
            margin-top: 15px;
            min-height: 100px;
        }

        /* display all icon desktop */
        .progress-meter .progress-point {
            position: absolute;
            display: block;
            width: 20%;
            margin-left: -60px;
            text-align: center;
            cursor: pointer;
            color: #999;
        }

        #green {
            color: green;
        }

        /* icon text */
        .step-title {
            font-weight: bold;
            color: white;
        }

        .ph12 {
            font-size: 14px;
            line-height: 150%;
            font-family: 'museo500', Verdana, sans-serif;
            margin: 0 0 6px 0;
        }

        /* icon numbers */
        ol.progress-points {
            list-style: none;
            counter-reset: numList;
        }

        .progress-meter .progress-point:after {
            position: absolute;
            top: -20px;
            right: 50px;
            font-size: 16px;
            text-align: center;
            color: #fff;
            background-color: #259bdb;
            line-height: 23px;
            width: 25px;
            height: 25px;
            border: 1px solid #fff;
            border-radius: 100%;
        }

        .footer {
            position: fixed;
            top: auto;
            right: 0;
            left: 0;
            bottom: 0;
            background-color: #efefef;
            text-align: center;
        }

        (min-width: 1024px) {
            .progress-meter {
                width: 80%;
                margin-left: 150px;
            }
        }
 

        @media (max-width: 960px) {
            .progress-meter .track {
                width: 2px;
                height: 950px;
                margin-left: 0px;
                position: absolute;
            }
        }

        @media (max-width: 1023px) and (min-width: 961px) {
            .progress-meter .track {
                height: 2px;
                width: 650px;
            }
        }

        @media (max-width: 1279px) and (min-width: 1024px) {
            .progress-meter .track {
                height: 2px;
                width: 770px;
            }
        }

        @media (min-width: 7000px) and (min-width: 1280px) {
            .progress-meter .track {
                height: 2px;
                width: 1000px;
            }
        }

        /* font size */
        @media screen and (min-width: 960px) {

            .box {
                position: fixed;
                top: auto;
                right: 0;
                bottom: 0;
                left: 0;
                background-color: #efefef;
                text-align: center;
            }

            .ph12 {
                font-size: 11px;
                line-height: 150%;
                font-family: 'museo500', Verdana, sans-serif;
                margin: 0 0 6px 0;
            }

        }

        @media screen and (min-width: 992px) {
            .ph12 {
                font-size: 9px;
            }

        }

        @media screen and (min-width: 1200px) {

            /* icon text */
            .ph12 {
                font-size: 10px;
            }
        }

        .progress-meter.successer::before {
            background-color: green;
        }

        .progress-meter .progress-point.successer:before {
            background-color: green;
        }

        .progress-meter .progress-point.no_success:before {
            background-color: #259bdb;
        }

        .success {
            color: none;
        }

        /* Styling for Success and No Success */
        .sms_mobile::after {
            background-color: #259bdb;
        }

        .sms_mobile::after {
            background-color: #259bdb;
        }


       
        #chartdiv {
            width: 50%;
            height: 350px;
            position: center;

        }

        .barchart {
            min-height: 300px;
            max-height: 300px;
            max-width: 100%;
            margin-left: 19px;
        }

        .barchart .card {
            height: 100%;
        }

        .barchart .card-header {
            background-color: #ee6c4d;
        }

        .barchart .card-body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        .barchart canvas {
            max-width: 100%;
            max-height: 100%;
        }
        .district-table-content {
    display: none;
    position: absolute;
    z-index: 2;
    border: 1px solid #e0e0e0;
    border-radius: 6px; /* Adjusted border-radius */
    max-height: 300px;
    overflow-y: auto;
    overflow-x: hidden;
    background-color: #ffffff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.district-table-content table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: collapse;
}

.district-table-content th,
.district-table-content td {
    padding: 8px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
    font-size: 12px; /* Adjusted font size */
}

.district-table-content th {
    background-color: #f5f5f5;
    font-weight: bold;
    font-size: 11px; /* Further adjusted font size */
}

.district-table-content tr:hover {
    background-color: #f8f8f8;
    transition: background-color 0.3s ease;
}

.district-table-content tr:not(:last-child) {
    margin-bottom: 8px;
}

.district-table-content th,
.district-table-content td {
    border-radius: 4px;
}

/* Responsive styling for small screens */
@media (max-width: 768px) {
    .district-table-content {
        max-height: 100%;
        width: 90%;
        left: 5%;
    }
}
.info-box {
    height:80px}
.info-box-text {
      font:12px;
        margin-bottom: 0; /* Remove space between lines */
    }
    </style>
    <section class="container mt-2">
        <div class="">
            <div class="container-fluid">
                <div class="container mb-3">
                    <div class="card">

                        <h4 class="text-center"><b>Bait-ul-Maal Dashboard</b> </h4>
                    </div>
                    {{-- <p>(Shelter Home/Dar-ul-Aman)</p> --}}
                 </div>
                @php
                    $dataArray = json_decode(json_encode($data), true);
                    // echo '<pre>'; print_r($dataArray['bmweb']); die;
                @endphp
            </div><!-- /.container-fluid -->
            <div class="container-fluid">
                <div class="row">

                  <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 7 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fa fa-file-text-o"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text"><strong>Total Application </strong></span>
                                <span class="info-box-number" style="cursor: pointer;">
                                  <a href='/statistics' style="text-decoration: none; color: inherit;"> {{ $totalapplicationFormatted }} </a>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 2 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="far fa-flag"></i></span>
                            <div class="info-box-content">
                            <div class="" style="margin-top: -3px;">
                                <span class="info-box-text"><strong> Secretary</strong></span>
                            </div>
                             <div style="font-size: 12px; margin-top:-5px;">
                                Verified: <strong><a href='/dgverify' style="text-decoration: none; color: inherit;">{{ $verified[0]->verify_users }}</a></strong>
                                &nbsp;&nbsp;
                                Rejected: <strong><a href='/ddrejected' style="text-decoration: none; color: inherit;">{{ $ddrej[0]->rej_users }}</a></strong>
                            </div>
                            
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 3 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-info"> <img src="{{ asset('images/track/cometti.png') }}"
                                    style="width: 44px; height: 44px;"></span>
                            <div class="info-box-content">
                                <div  style="margin-top: -3px;">

                                    <span class="info-box-text"><strong> Committee</strong></span>
                                </div>
                            <div style="font-size: 12px; margin-top:-5px;">
                                Recomended:<strong><a href='/comVerify' style="text-decoration: none; color: inherit;">{{ $comverify[0]->verify_users }}</a></strong>
                                &nbsp;
                                Rejected:<strong><a href='/comVerifyrejected' style="text-decoration: none; color: inherit;">{{ $comrej[0]->rej_users }}</a></strong>
                            </div>
                            
                            </div>
                        </div>
                    </div>
            <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 6 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-exchange-alt"></i></span>
                        
                            <div class="info-box-content">
                                <span class="info-box-text"><strong>Admin Committee</strong></span>
                                <div style="font-size: 12px; margin-top:-5px;">
                                    Submitted:<strong><a href='/adminsubmitted' style="text-decoration: none; color: inherit;"> {{ $adminSubmitted[0]->admin_submitted }}</a></strong>

                                </div>
                            </div>
                        </div>
                        
                            
                            
                        </div>
                    </div>

                <div class="row">
                    
                  
                    <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 5 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fa fa-users"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text"><strong>Complaints</strong></span>
                                <div style="font-size: 12px; margin-top: -5px;">
                                    Pending: <strong><a href="#" onclick="redirectToRoute('/pendingComplaintsdistrict')" style="text-decoration: none; color: inherit;" id="pendingLink"></a> </strong>  &nbsp;&nbsp; 
                                    Resolved: <strong><a href="#" onclick="redirectToRoute('/resolvedComplaintsdistrict')" style="text-decoration: none; color: inherit;" id="resolvedLink"></a></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                        // Function to redirect to a new route
                        function redirectToRoute(route) {
                            window.location.href = route; // Redirect to the specified route
                        }
                    
                        // Make an AJAX request to fetch data from the API
                        var xhr = new XMLHttpRequest();
                        xhr.open('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/sourcecomplaints/7', true);
                        xhr.onreadystatechange = function () {
                            if (xhr.readyState === 4 && xhr.status === 200) {
                                var responseData = JSON.parse(xhr.responseText);
                                // Calculate the pending complaints count
                                var pendingCount = responseData.total - responseData.resolved;
                                // Update the DOM with the pending complaints count
                                document.getElementById('pendingLink').innerText = pendingCount;
                                document.getElementById('resolvedLink').innerText = responseData.resolved;
                            }
                        };
                        xhr.send();
                    </script>
                    
                    
                  







                
                
                    <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 7 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-coins"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">
                                    <b style="font-size: 12px;">Committee Recommended Fund </b>
                                      <!-- <span class="info-box-text"><strong>Committee Recommended<br> Fund</strong></span> -->
                                </span>
                                

                                <span class="info-box-number" style="cursor: pointer;">
                                  <a href='/fundutilization' style="text-decoration: none; color: inherit;"> {{ $totalfundutilization[0]->totalfundutilization }}</a>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 5 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-exchange-alt"></i></span>
                            <div class="info-box-content">
                                <a href='/paidfund' style="text-decoration: none; color: inherit;">
                                <span class="info-box-text"><strong>Fund Utilization</strong></span>
                                
                                
                                <span class="info-box-number" style="cursor: pointer;">
                                    <a href='/paidfund' style="text-decoration: none; color: inherit;"><strong>{{ $funduutilization[0]->funduutilization }}</strong></a>
                                  </span>
                                   
                                    
                                
                            </div>
                        </div>
                        
                    </div>
                 



                  
                    <div class="col-md-3 col-sm-6 col-12">
                        <!-- Card 4 -->
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="far fa-copy"></i></span>
                            <div class="info-box-content">
                            <a href='/paid' style="text-decoration: none; color: inherit;">
                                <span class="info-box-text"><strong># of Payments</strong></span>
                                <span class="info-box-number">{{ $checkcopy[0]->verify_users }}</span></a>
                            </div>
                        </div>
                    </div>
                </div>

</div>



            <div class="row">
                <div class="col-lg-6 mt-6">
                    <div class="card card-success ">
                        <div class="card-header">
                            <h3 class="card-title">Web/App Submissions: ( {{ $totalapplication }})</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="Pieusers"
                                style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>

                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-6">
                    <div class="card card-success ">
                        <div class="card-header">
                            <h3 class="card-title">Categories In Bait-Ul-Maal</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="pieChart"
                                style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>

                        </div>
                    </div>
                </div>

            </div>
     
            <div class="row">
                                    <!-- Tracking Bar Section -->
                    <div class="col-lg-12 mt-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Overall Application Status</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <section class="tracking-section" style="height: 50vh;">
                                <!-- Progress Meter -->
                                <div class="progress-meter">
                                    <div class="sms_track"></div>
                                    <div class="sms2_track"></div>
                                    <div class="track"></div>
                                    <div>
                                        <!-- Progress Points List -->
                                        <ol class="progress-points mb-5">
                                        
                                            <li class="progress-point step-contact no_success" style="left:-5%" data-query-type="a">
                                                <div class="progress-step-meta">
                                                    <div class="table-container">
                                                        <div class="clickable-heading"
                                                            onclick="toggleDistrictTable('districtTableContent1')">
                                                            <div class="step-title ph12 text-dark">Total Applications
                                                            </div>
                                                        </div>
                                                        <div id="districtTableContent1"
                                                            class="district-table-content">

                                                            <table>
                                                                <thead>
                                                                    <tr>
                                                                        <th>District</th>
                                                                        <th>Total </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($districtApplications as $district)
                                                                        <tr>
                                                                            <td>{{ $district->district_name }}</td>
                                                                            <td>{{ $district->total_applications }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="progress-point step-offer no_success" data-query-type="b"
                                                style="left:15%;z-index: 2;">
                                                <div class="progress-step-meta">
                                                    <div class="table-container">
                                                        <div class="clickable-heading"
                                                            onclick="toggleDistrictTable('districtTableContent2')">
                                                            <div class="step-title ph12 text-dark">Assigned Applications</div>
                                                        </div>
                                                        <div id="districtTableContent2" class="district-table-content"
                                                            style="position: absolute;  display: none;">
                                                            <!-- Content here -->
                                                            <table>
                                                                <thead>
                                                                    <tr>
                                                                        <th>District</th>
                                                                        <th>Assigned</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($ddVerifyData as $data)
                                                                        <tr>
                                                                            <td>{{ $data->district_name, }}</td>
                                                                            <td>{{ $data->verify_users }}</td>
                                                                        </tr>
                                                                    @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>

                                            <!-- SMS Popup -->
                                            <a href="#popup2">
                                                <div class="sms no_succ"></div>
                                            </a>

                                            <!-- Popup Container -->
                                            <div id="popup2" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <p></p>
                                                </div>
                                            </div>

                                            <!-- Progress Point - SWD (Field Visit Officer) -->
                                            <li class="progress-point step-offer no_success" style="left:15%">
                                                <div class="progress-step-meta">
                                                    <div class="table-container">
                                                        <p class="sms_mobile" style="height: 30px; width:30px; ">
                                                            <span>
                                                                <a href="#popup2">
                                                                    <img src="images/track/sms.png"
                                                                        style="width: 30px; height:30px; "
                                                                        alt="">
                                                                </a>
                                                            </span>
                                                        </p>
                                                        <!-- Styling for Success and No Success -->
                                                        <style>
                                                            .no_succ:after {
                                                                background-color: #259bdb;
                                                            }
                                                        </style>
                                                    </div>
                                                </div>
                                            </li>
                                            <!-- Field Verification Completed Table -->
                                            <li class="progress-point step-4 no_success" data-query-type="c" style="left:35%">
                                                <div class="progress-step-meta">
                                                    <div class="table-container">
                                                        <div class="clickable-heading"
                                                            onclick="toggleDistrictTable('districtTableContent4')">
                                                            <div class="step-title ph12 text-dark">Field Verification
                                                                Completed</div>
                                                        </div>
                                                        <div id="districtTableContent4" class="district-table-content"
                                                            style="position: absolute;  display: none;">
                                                            <!-- Content here -->
                                                            <table>
                                                                <thead>
                                                                    <tr>
                                                                        <th>District</th>
                                                                        <th>DEO Verified</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($deoverifyData as $data)
                                                                        <tr>
                                                                            <td>{{ $data->district_name}}</td>
                                                                            <td>{{ $data->verify_users }}</td>

                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>

                                            <!-- Committee Selected Applications Table -->
                                            <li class="progress-point step-5 no_success" data-query-type="d" style="left:55%">
                                                <div class="progress-step-meta">
                                                    <div class="table-container">
                                                        <div class="clickable-heading"
                                                            onclick="toggleDistrictTable('districtTableContent5')">
                                                            <div class="step-title ph12 text-dark">Committee Selected
                                                                Applications</div>
                                                        </div>
                                                        <div id="districtTableContent5" class="district-table-content"
                                                            style="position: absolute; display: none;">
                                                            <!-- Content here -->
                                                            <table>
                                                                <thead>
                                                                    <tr>
                                                                        <th>District</th>
                                                                        <th>Selected</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($comverifyData as $data)
                                                                        <tr>
                                                                            <td>{{ $data->district_name }}</td>
                                                                            <td>{{ $data->verify_users }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>

                                            <!-- Progress Point - Payment-done -->
                                            <li class="progress-point step-6 no_success" data-query-type="e"  style="left:75%">
                                                <div class="progress-step-meta">
                                                <a href='/showfund' style="text-decoration: none; color: inherit;">
                                                  <div class="step-title ph12 text-dark">Total Funds<br>Distributed</a>
                                                    </div>
                                                </div>
                                            </li>


                                            <!-- SMS Popup -->
                                            <a href="sms2">
                                                <div class="sms2 no_succ"></div>
                                            </a>

                                            <!-- Popup Container -->
                                            <div id="popup2" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <p></p>
                                                </div>
                                            </div>


                                            <!-- Payment Confirmed Table -->
                                            <li class="progress-point step-7 no_success" data-query-type="f" style="left:95%">
                                                <div class="progress-step-meta">
                                                    <div class="table-container">
                                                        <div class="clickable-heading"
                                                            onclick="toggleDistrictTable('districtTableContent6')">
                                                            <div class="step-title ph12 text-dark">Payment Confirmed
                                                            </div>
                                                        </div>
                                                        <div id="districtTableContent6" class="district-table-content"
                                                            style="position: absolute; display: none;">

                                                            <table>
                                                                <thead>
                                                                    <tr>
                                                                        <th>District</th>
                                                                        <th>Confirmed</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($payconData as $data)
                                                                        <tr>
                                                                            <td>{{ $data->district_name }}</td>
                                                                            <td>{{ $data->verify_users }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ol>
                                    </div>
                                </div>
                            </section>
    </div>


    </div>
    </div>

    </div>


    <div class="row">
        <div class="col-lg-12 mt-12">
            <!-- Clustered Bar Chart Card -->
            <div class="card">
                <div class="card-header "style="background-color:#ee6c4d">
                    <h3 class="card-title text-white">District Wise Submitted Applications and Payments</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus text-white"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times text-white"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body"style=" display: flex; align-items: center; justify-content: center;">
                    <canvas id="barChart" style="max-width: 100%; height: auto;"></canvas>
                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
    </div>

    </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </section>
    </div>


    <script>
        // Data for the pie chart
        var categoryNames = <?php echo json_encode($categoryNames); ?>;
        var categoryCountsData = <?php echo json_encode($categoryCountsData); ?>;
        var labeledData = categoryNames.map(function(label, index) {
            return label + ' (' + categoryCountsData[index] + ')';
        });


        var pieData = {
            labels: labeledData,
            datasets: [{
                data: categoryCountsData,
                backgroundColor: [
                    "#E57B3D",
                    "#F3BB45",
                    "#68B3C8",
                    '#AA8C42',
                    '#AB8C42',
                    '#RC8C42',
                ],
            }],
        };

        // Create the pie chart
        var pieCtx = document.getElementById("pieChart").getContext("2d");
        var myPieChart = new Chart(pieCtx, {
            type: "pie",
            data: pieData,
        });
    </script>


    <script>
        var labels = ["BM Web Users", "BM App Users", "E-khidmat", "Service Provider"];
        var counts = [
            {{ $dataArray['bmweb'] }},
            {{ $dataArray['bmapp'] }},
            {{ $dataArray['eKhidmat'] }},
            {{ $dataArray['serviceprovider'] }}
        ];

        // Combine labels with counts
        var labeledData = labels.map(function(label, index) {
            return label + " (" + counts[index] + ")";
        });

        var pieData = {
            labels: labeledData,
            datasets: [{
                label: "Number of Users",
                data: counts,
                backgroundColor: [
                    "#F3BB45",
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
                onClick: function(e, elements) {
                    // console.log(e,elements);
                    if (elements && elements.length > 0) {
                        var clickedIndex = elements[0].index;
                        // console.log(clickedIndex);
                        var label = pieData.labels[clickedIndex];
                        console.log(label);
                        if (label.includes('App')) {
                            window.location.href = '/app-submission';
                        } else if (label.includes('Web')) {
                            window.location.href = '/webapp-submission';
                        } else if (label.includes('E-khidmat')) {
                            window.location.href = '/khidmat';
                        } else if (label.includes('Service Provider')) {
                            window.location.href = '/Provider';
                        }
                    }
                }
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".progress-point").forEach(function(point) {
                point.addEventListener("dblclick", function() {
                    var queryType = this.getAttribute("data-query-type");

                    switch (queryType) {
                        case 'a':
                            window.location.href = "/statistics";
                            break;
                        case 'b':
                            window.location.href = "";
                            break;
                        case 'c':
                            window.location.href = "/dgverify";
                            break;
                        case 'd':
                            window.location.href = "/comVerify";
                            break;
                        case 'e':
                            window.location.href = "/showfund";
                            break;
                        case 'f':
                            window.location.href = "/paid";
                            break;
                        default:

                            break;
                    }
                });
            });
        });
    </script>






    <!-- Bootstrap JS and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>



    <script>
        var barAll = <?php echo json_encode($barver); ?>;

        // Extract district names from the response
        var labels = barAll.map(function(district) {
            return district.dname;
        });
        var datatotal = barAll.map(function(t) {
            return t.total_submitted_forms;
        });
        var verified = barAll.map(function(t) {
            return t.verified;
        });
        var paid = barAll.map(function(t) {
            return t.paid;
        });
        var barChartData = {
            labels: labels,
            datasets: [{
                    label: 'Submitted Application',
                    backgroundColor: '#fcbf49',
                    borderColor: '#fcbf49',
                    borderWidth: 2,
                    data: datatotal,
                },
                @if (isset($barver[0]))
                    {
                        label: 'Verified Application',
                        backgroundColor: '#ee6c4d',
                        borderColor: '#ee6c4d',
                        borderWidth: 2,
                        data: verified,
                    },
                @endif
                @if (isset($barver[0]))
                    {
                        label: 'Paid',
                        backgroundColor: '#98c1d9',
                        borderColor: '#98c1d9',
                        borderWidth: 2,
                        data: paid,
                    },
                @endif
            ]
        };

        // Get the canvas element for the grouped bar chart
        var ctxBar = document.getElementById('barChart').getContext('2d');

        // Create the grouped bar chart
        var myBarChart = new Chart(ctxBar, {
            type: 'bar', // bar is for grouped bar chart
            data: barChartData,
            options: {
                scales: {

                    x: [{
                        stacked: false, // Change to false for grouped bar chart
                        ticks: {
                            autoSkip: false, // Prevent automatic label skipping
                            maxRotation: 90, // Rotate labels by 90 degrees
                            minRotation: 90, // Rotate labels by 90 degrees
                        },
                    }, ],
                    y: {
                        stacked: false // Change to false for grouped bar chart
                    }
                }
            }
        });
    </script>

    <script>
        var currentlyOpenTableId = null;

        function toggleDistrictTable(tableId) {
            if (tableId === currentlyOpenTableId) {
                var currentlyOpenTable = document.getElementById(currentlyOpenTableId);
                if (currentlyOpenTable) {
                    currentlyOpenTable.style.display = 'none';
                    currentlyOpenTableId = null;
                }
            } else {
                if (currentlyOpenTableId) {
                    var currentlyOpenTable = document.getElementById(currentlyOpenTableId);
                    if (currentlyOpenTable) {
                        currentlyOpenTable.style.display = 'none';
                    }
                }

                // Open the clicked table
                var districtTableContent = document.getElementById(tableId);
                if (districtTableContent) {
                    districtTableContent.style.display = (districtTableContent.style.display === 'none' ||
                        districtTableContent.style.display === '') ? 'block' : 'none';
                    currentlyOpenTableId = districtTableContent.style.display === 'none' ? null : tableId;
                }
            }
        }
    </script>
@endsection
