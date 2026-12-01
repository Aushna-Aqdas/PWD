<?php
header('X-Frame-Options: ALLOW-FROM https://swd.punjab.gov.pk');
header("Content-Security-Policy: frame-ancestors 'self' https://swd.punjab.gov.pk;");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Social Welfare Department</title>
    <link rel="shortcut icon" href="{{ asset('images/Logo png-01.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/Bootstrap.min.css') }}">

    <style>
        .bg-red,
        .bg-yellow,
        .bg-aqua,
        .bg-blue,
        .bg-light-blue,
        .bg-green,
        .bg-navy,
        .bg-teal,
        .bg-olive,
        .bg-lime,
        .bg-orange,
        .bg-fuchsia,
        .bg-purple,
        .bg-maroon,
        .bg-black,
        .bg-red-active,
        .bg-yellow-active,
        .bg-aqua-active,
        .bg-blue-active,
        .bg-light-blue-active,
        .bg-green-active,
        .bg-navy-active,
        .bg-teal-active,
        .bg-olive-active,
        .bg-lime-active,
        .bg-orange-active,
        .bg-fuchsia-active,
        .bg-purple-active,
        .bg-maroon-active,
        .bg-black-active,
        .callout.callout-danger,
        .callout.callout-warning,
        .callout.callout-info,
        .callout.callout-success,
        .alert-success,
        .alert-danger,
        .alert-error,
        .alert-warning,
        .alert-info,
        .label-danger,
        .label-info,
        .label-warning,
        .label-primary,
        .label-success,
        .modal-primary .modal-body,
        .modal-primary .modal-header,
        .modal-primary .modal-footer,
        .modal-warning .modal-body,
        .modal-warning .modal-header,
        .modal-warning .modal-footer,
        .modal-info .modal-body,
        .modal-info .modal-header,
        .modal-info .modal-footer,
        .modal-success .modal-body,
        .modal-success .modal-header,
        .modal-success .modal-footer,
        .modal-danger .modal-body,
        .modal-danger .modal-header,
        .modal-danger .modal-footer {
            color: #fff !important
        }

        .bg-gray {
            color: #000;
            background-color: #d2d6de !important
        }

        .bg-gray-light {
            background-color: #f7f7f7
        }

        .bg-black {
            background-color: #111 !important
        }

        .bg-red,
        .callout.callout-danger,
        .alert-danger,
        .alert-error,
        .label-danger,
        .modal-danger .modal-body {
            background-color: #dd4b39 !important
        }

        .bg-yellow,
        .callout.callout-warning,
        .alert-warning,
        .label-warning,
        .modal-warning .modal-body {
            background-color: #f39c12 !important
        }

        .bg-aqua,
        .callout.callout-info,
        .alert-info,
        .label-info,
        .modal-info .modal-body {
            background-color: #00c0ef !important
        }

        .bg-blue {
            background-color: #0073b7 !important
        }

        .bg-light-blue,
        .label-primary,
        .modal-primary .modal-body {
            background-color: #3c8dbc !important
        }

        .bg-green,
        .callout.callout-success,
        .alert-success,
        .label-success,
        .modal-success .modal-body {
            background-color: #009a71 !important
        }

        .bg-navy {
            background-color: #001f3f !important
        }

        .bg-teal {
            background-color: #39cccc !important
        }

        .bg-olive {
            background-color: #3d9970 !important
        }

        .bg-lime {
            background-color: #01ff70 !important
        }

        .bg-orange {
            background-color: #ff851b !important
        }

        .bg-fuchsia {
            background-color: #f012be !important
        }

        .bg-purple {
            background-color: #605ca8 !important
        }

        .bg-maroon {
            background-color: #d81b60 !important
        }

        .bg-gray-active {
            color: #000;
            background-color: #b5bbc8 !important
        }

        .bg-black-active {
            background-color: #000 !important
        }

        .bg-red-active,
        .modal-danger .modal-header,
        .modal-danger .modal-footer {
            background-color: #d33724 !important
        }

        .bg-yellow-active,
        .modal-warning .modal-header,
        .modal-warning .modal-footer {
            background-color: #db8b0b !important
        }

        .bg-aqua-active,
        .modal-info .modal-header,
        .modal-info .modal-footer {
            background-color: #00a7d0 !important
        }

        .bg-blue-active {
            background-color: #005384 !important
        }

        .bg-light-blue-active,
        .modal-primary .modal-header,
        .modal-primary .modal-footer {
            background-color: #357ca5 !important
        }

        .bg-green-active,
        .modal-success .modal-header,
        .modal-success .modal-footer {
            background-color: #009A71 !important
        }

        .bg-navy-active {
            background-color: #001a35 !important
        }

        .bg-teal-active {
            background-color: #30bbbb !important
        }

        .bg-olive-active {
            background-color: #368763 !important
        }

        .bg-lime-active {
            background-color: #00e765 !important
        }

        .bg-orange-active {
            background-color: #ff7701 !important
        }

        .bg-fuchsia-active {
            background-color: #db0ead !important
        }

        .bg-purple-active {
            background-color: #555299 !important
        }

        .bg-maroon-active {
            background-color: #ca195a !important
        }

        .login-box-body,
        .register-box-body {
            background: #efe;
            padding: 20px;
            border-top: 0;
            color: #666;
        }

        .login-logo,
        .register-logo {
            font-size: 35px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 300;
        }

        .login-box-msg,
        .register-box-msg {
            margin: 0;
            text-align: center;
            padding: 0 20px 20px 20px;
        }

        .pagination>li>a,
        .pagination>li>span {
            color: #009a71;
        }

        .pagination>.active>a,
        .pagination>.active>a:focus,
        .pagination>.active>a:hover,
        .pagination>.active>span,
        .pagination>.active>span:focus,
        .pagination>.active>span:hover {
            background-color: #009a71;
            border-color: #009a71;

        }

        .copy-right {
            padding: 0px;
        }

        .copy-right .col-md-6.text-left {
            margin-top: 10px;
        }

        .copyright {
            background: #fff;
            padding: 12px 15px 12px 15px;
            margin-top: 80px;
        }

        .copyright p {
            font-size: 14px;
            color: #000;
            margin: 0;
            font-weight: 400;
        }

        .footer .right-img {
            position: absolute;
            right: 0;
            bottom: 0;
        }

        .footer-logo-text {
            font-size: 14px;
            color: #fff;
            margin: 0;
            font-weight: 400;
        }

        @media(max-width:991px) {
            .footer .right-img {
                background: #fff;
                text-align: center;
                position: relative;
            }

            .footer .right-img a {
                display: inline-block;
                position: absolute;
                right: 0;
                top: 0;
            }

            .copyright p {
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .copyright {
                padding: 12px 0px 5px 0px;
            }

            .copyright p {
                font-size: 16px;
                text-align: center;
            }
        }

        .footer-heading {
            color: #009a71;
            text-align: left;
            text-transform: important;
        }

        .footer-ul {
            list-style: none;
            text-align: left;
            padding: 0px;
        }

        .footer-ul li {
            padding: 4px 0px;
            font-size: 16px;
        }
    </style>
    @yield('style')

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
            background-color: #ffffffc3;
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
            font-size: 2rem;
            -ms-flex-pack: center;
            justify-content: center;
            text-align: center;
            width: 100px;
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

        canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
    </style>

    <style>
        canvas {
            position: relative;

        }

        #inaugurationButton {
            position: absolute;
            top: 100px;
            left: auto;
            right: 100px;
            z-index: 1;
        }

        .container-fluid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        body {
            overflow: hidden;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="text-center mt-5" style="height: 100vh; margin-top:auto; margin-bottom:auto;">
            <div class="card rounded-0 top mt-5"
                style="border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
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

                                <h5 class="text-center mt-3 text-uppercase">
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
                                                {{ $data['pwdsignin'][0]->signup_pwd }}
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
                                                $upbasic = $data['pwd'][0]->update_pwd1;
                                                $updd = $data['pwd'][0]->update_pwd2;
                                                $updatereq = $upbasic + $updd;
                                            @endphp
                                            <a style="#">
                                                {{ $updatereq }}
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
                                                {{ number_format( $data['pwd'][0]->ddtotal_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                         A :
                                        <strong>
                                            <a style="#">
                                                {{ number_format( $data['pwd'][0]->ddapproved_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                         R :
                                        <strong>
                                            <a style="#">
                                                {{ number_format( $data['pwd'][0]->ddrejected_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                         P :
                                        <strong>
                                            <a style="#">
                                                {{ number_format( $data['pwd'][0]->ddpending_pwd) }}
                                            </a>
                                        </strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="position:absolute; top:110px; left:-100px;">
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
                                                {{ $data['pwdcertified'][0]->certified_pwd }}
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
    </div>
    <script>
        var c = document.getElementById("Canvas");
        var ctx = c.getContext("2d");

        function fireworksAnimation() {
            var cwidth, cheight;
            var shells = [];
            var pass = [];

            var colors = ['#FF5252', '#FF4081', '#E040FB', '#7C4DFF', '#536DFE', '#448AFF', '#40C4FF', '#18FFFF', '#64FFDA',
                '#69F0AE', '#B2FF59', '#EEFF41', '#FFFF00', '#FFD740', '#FFAB40', '#FF6E40'
            ];

            window.onresize = function() {
                reset();
            }
            reset();

            function reset() {
                cwidth = window.innerWidth;
                cheight = window.innerHeight;
                c.width = cwidth;
                c.height = cheight;
            }

            function newShell() {
                var left = Math.random() > 0.5;
                var shell = {};
                shell.x = (1 * left);
                shell.y = 1;
                shell.xoff = (0.01 + Math.random() * 0.007) * (left ? 1 : -1);
                shell.yoff = 0.01 + Math.random() * 0.007;
                shell.size = Math.random() * 6 + 3;
                shell.color = colors[Math.floor(Math.random() * colors.length)];

                shells.push(shell);
            }

            function newPass(shell) {
                var passCount = Math.ceil(Math.pow(shell.size, 2) * Math.PI);

                for (var i = 0; i < passCount; i++) {
                    var pas = {};
                    pas.x = shell.x * cwidth;
                    pas.y = shell.y * cheight;

                    var a = Math.random() * 4;
                    var s = Math.random() * 10;

                    pas.xoff = s * Math.sin((5 - a) * (Math.PI / 2));
                    pas.yoff = s * Math.sin(a * (Math.PI / 2));

                    pas.color = shell.color;
                    pas.size = Math.sqrt(shell.size);

                    if (pass.length < 1000) {
                        pass.push(pas);
                    }
                }
            }

            var lastRun = 0;
            Run();

            function Run() {
                var dt = 1;
                if (lastRun != 0) {
                    dt = Math.min(50, (performance.now() - lastRun));
                }
                lastRun = performance.now();

                ctx.fillStyle = "rgba(0,0,0,0.10)";
                ctx.fillRect(0, 0, cwidth, cheight);

                if (shells.length < 10 && Math.random() > 0.96) {
                    newShell();
                }

                for (var i = 0; i < shells.length; i++) {
                    var shell = shells[i];

                    ctx.beginPath();
                    ctx.arc(shell.x * cwidth, shell.y * cheight, shell.size, 0, 2 * Math.PI);
                    ctx.fillStyle = shell.color;
                    ctx.fill();

                    shell.x -= shell.xoff * dt / 20;
                    shell.y -= shell.yoff * dt / 20;
                    shell.xoff -= shell.xoff * dt * 0.001;
                    shell.yoff -= (shell.yoff + 0.2) * dt * 0.00005;

                    if (shell.yoff < -0.005) {
                        newPass(shell);
                        shells.splice(i, 1);
                    }
                }

                for (var j = 0; j < pass.length; j++) {
                    var pas = pass[j];

                    ctx.beginPath();
                    ctx.arc(pas.x, pas.y, pas.size, 0, 2 * Math.PI);
                    ctx.fillStyle = pas.color;
                    ctx.fill();

                    pas.x -= pas.xoff * dt / 20;
                    pas.y -= pas.yoff * dt / 20;
                    pas.xoff -= pas.xoff * dt * 0.001;
                    pas.yoff -= (pas.yoff + 5) * dt * 0.0005;
                    pas.size -= dt * 0.002 * Math.random();

                    if (pas.y > cheight || pas.y < -50 || pas.size <= 0) {
                        pass.splice(j, 1);
                    }
                }
                requestAnimationFrame(Run);
            }
        }

        document.getElementById("inaugurationButton").addEventListener("click", function() {
            fireworksAnimation();
        });
    </script>

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
</body>

</html>
