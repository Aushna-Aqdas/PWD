<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
            {{ __('Dashboard') }}

        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                    <x-jet-welcome />

                </div>

            </div>
        </div>
        @section('content')

            <head>

                <meta charset="UTF-8" />
                <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <link rel="stylesheet" href="{{ asset('css/Bootstrap.min.css') }}">
                <title>ABstatus</title>
                <style>
                    .card {
                        margin-top: 20px;
                        margin-bottom: 20px;
                        border-radius: 10px;
                        box-shadow: 3px 3px 6px;
                    }

                    .cardimages {
                        margin-top: 20px;
                        height: 80px;
                        width: 80px;
                    }

                    .colstyle {
                        text-align: center;
                        padding: 10px;
                    }

                    .footerlogo {
                        text-align: center;
                        height: 30px;
                        width: 30px;
                        margin: 20px;
                    }

                    .vl {
                        border-left: 4px solid white;
                        height: 50px;
                        position: absolute;
                        left: 50%;
                        top: 20px;
                    }

                    .card[data-clickable="true"] {
                        cursor: pointer;
                    }

                    @media (max-width: 576px) {
                        .card {
                            width: 195px;
                            font-size: 14px;
                        }
                    }

                    .nav {
                        margin-top: -20px;
                        display: block;
                        text-align: center;
                        font-family: 'Segoe UI';
                    }

                    .nav li {
                        display: inline-block;
                        list-style: none;
                    }

                    .nav .button-dropdown {
                        position: relative;
                    }

                    .nav li a {
                        display: block;
                        color: #333;
                        background-color: #fff;
                        padding: 10px 20px;
                        text-decoration: none;
                    }

                    .nav li a span {
                        display: inline-block;
                        margin-left: 5px;
                        font-size: 10px;
                        color: #999;
                    }

                    .nav li .dropdown-menu {
                        display: none;
                        position: absolute;
                        left: 0;
                        padding: 0;
                        margin: 0;
                        text-align: left;
                    }

                    .nav li .dropdown-menu.active {
                        display: block;
                    }

                    .nav li .dropdown-menu a {
                        width: 200px;
                    }

                    .box {
                        direction: rtl;
                        display: flex;
                        justify-content: center;
                    }
                </style>
            </head>

            <body>
                <div class="flex-1 h-full min-h-screen" style="background-color: #259bdb">
                    <style>
                        .middle {
                            text-align: center;
                            list-style-position: inside;
                        }

                        .box {
                            direction: rtl;
                            display: flex;
                            justify-content: center;
                        }

                        /* success class color change */
                        #success_cls {
                            color: green;
                        }

                        .progress-meter {
                            width: 80%;
                            margin: 150px auto 0 auto;
                        }

                        /* ================= */
                        .progress-meter .track {
                            position: relative;
                            height: 2px;
                            background: #fff;
                            margin-left: 20px;
                            top: 50px;
                        }

                        /* ================= */

                        .sms2:after {
                            background: url("images/track/SMS.png") no-repeat 0 0;
                            background-size: 106%;
                            content: '';
                            position: absolute;
                            top: -100px;
                            left: 800px;
                            background-color: #259bdb;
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
                            left: 820px;
                        }

                        .progress-meter .sms2_track {
                            position: absolute;
                            width: 2px;
                            height: 63px;
                            left: 827px;
                            background: #fff;
                            top: -46px;
                            /* margin-left: 20px; */
                        }

                        .progress-meter .sms_track {
                            position: relative;
                            width: 2px;
                            height: 60px;
                            left: 65px;
                            bottom: -50px;
                            background: #fff;
                            margin-left: 20px;
                        }

                        .sms:after {
                            background: url("images/track/SMS.png") no-repeat 0 0;
                            background-size: 106%;
                            content: '';
                            position: absolute;
                            top: -100px;
                            left: 58px;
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
                            left: 82px;
                        }

                        @media (max-width: 991px) and (min-width: 961px) {
                            .ph12 {
                                font-size: 4px;
                            }

                            .progress-meter .track {
                                height: 2px;
                                width: 600px;
                            }

                            .progress-meter .sms_track {
                                height: 60px;
                                left: 20px;
                            }

                            .sms:after {
                                position: absolute;
                                top: -100px;
                                left: 22px;
                            }

                            .sms a {
                                top: -130px;
                                left: 35px;
                            }

                            .sms2:after {
                                position: absolute;
                                top: -100px;
                                left: 533px;
                            }

                            .sms2 a {
                                top: -130px;
                                left: 555px;
                            }

                            .progress-meter .sms2_track {
                                left: 559px;
                            }
                        }

                        @media (max-width: 1023px) and (min-width: 992px) {
                            .progress-meter .track {
                                height: 2px;
                                width: 800px;
                            }

                            .progress-meter .sms_track {
                                height: 60px;
                                left: 50px;
                            }

                            .sms:after {
                                position: absolute;
                                top: -100px;
                                left: 42px;
                            }

                            .sms a {
                                top: -130px;
                                left: 65px;
                            }

                            .sms2:after {
                                position: absolute;
                                top: -100px;
                                left: 748px;
                            }

                            .sms2 a {
                                top: -130px;
                                left: 776px;
                            }

                            .progress-meter .sms2_track {
                                left: 776px;
                            }
                        }

                        @media (max-width: 1201px) and (min-width: 1024px) {
                            .progress-meter .track {
                                height: 2px;
                                width: 700px;
                            }

                            .progress-meter .sms_track {
                                height: 60px;
                                left: 40px;
                            }

                            .sms:after {
                                position: absolute;
                                top: -100px;
                                left: 34px;
                            }

                            .sms a {
                                top: -130px;
                                left: 55px;
                            }

                            .sms2:after {
                                position: absolute;
                                top: -100px;
                                left: 652px;
                            }

                            .sms2 a {
                                top: -130px;
                                left: 675px;
                            }

                            .progress-meter .sms2_track {
                                left: 680px;
                            }
                        }

                        @media (max-width: 1279px) and (min-width: 1200px) {
                            .progress-meter .track {
                                height: 2px;
                                width: 850px;
                            }

                            .progress-meter .sms_track {
                                height: 60px;
                                left: 60px;
                            }

                            .sms:after {
                                position: absolute;
                                top: -100px;
                                left: 54px;
                            }

                            .sms a {
                                top: -130px;
                                left: 75px;
                            }

                            .sms2:after {
                                position: absolute;
                                top: -100px;
                                left: 796px;
                            }

                            .sms2 a {
                                top: -130px;
                                left: 820px;
                            }

                            .progress-meter .sms2_track {
                                left: 825px;
                            }
                        }

                        @media (max-width: 960px) {
                            .progress-meter .track {
                                width: 2px;
                                height: 950px;
                                top: 150px;
                                margin-left: 0px;
                                position: absolute;
                            }

                            .progress-meter .sms_track {
                                display: none;
                            }

                            .sms:after {
                                display: none;

                            }

                            .sms a {
                                display: none;

                            }

                            .sms2:after {
                                display: none;

                            }

                            .sms2 a {
                                display: none;

                            }

                            .progress-meter .sms2_track {
                                display: none;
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
                        }

                        /* 1 */
                        .progress-meter .progress-point.step-contact:before {
                            content: "\f234" !important;
                        }

                        /* 2 */
                        .progress-meter .progress-point.step-offer:before {
                            content: "\f274" !important;
                        }

                        /* 3 */
                        .progress-meter .progress-point.step-configure:before {
                            content: "\f085" !important;
                        }


                        .progress-meter .progress-point.step-4:before {
                            content: "\f0fa" !important;

                        }

                        .progress-meter .progress-point.step-5:before {
                            /* content:"\f016"!important; */
                            content: "";
                            background: url("images/track/Mso-verification.png") no-repeat 0 0;
                            background-size: 70%;
                            padding-left: 13px;
                            padding-top: 13px;
                            background-origin: content-box, padding-box;
                        }

                        .progress-meter .progress-point.step-6:before {
                            /* content:"\f09d"!important; */
                            content: "";
                            /* background: url("images/track/TEVTA.png") no-repeat 0 0; */
                            background: url("images/track/TEVTA.png") no-repeat 0 0;
                            background-size: 85%;
                            background-origin: content-box, padding-box;
                            padding: 10px;
                        }

                        .progress-meter .progress-point.step-7:before {
                            /* content:"\f14b"!important; */
                            content: "";
                            background: url("images/track/labor.png") no-repeat 0 0;
                            background-size: 106%;

                            /* background-size: 60px;
                                padding: 0px;
                                background-origin: content-box, padding-box; */
                            /* background-origin: content-box, padding-box; */
                        }

                        .progress-meter .progress-point.step-8:before {
                            /* content:"\f080"!important; */
                            /* content: url(images/approval.png)!important; */
                            /* display: inline-block; */
                            content: "";
                            background: url("images/track/ms-approval.png") no-repeat 0 0;
                            background-size: 106%;
                            /* padding: 1px; */
                            /* background-origin: content-box, padding-box; */
                        }

                        .progress-meter .progress-point.bg-track:before {
                            background-color: #00FF7F;
                        }

                        .progress-meter .progress-point.step-9:before {
                            /* content:"\f7e6"!important; */
                            content: "";
                            background: url("images/track/dd.png") no-repeat 0 0;
                            background-size: 80%;
                            padding-left: 9px;
                            padding-top: 9px;
                            background-origin: content-box, padding-box;
                        }

                        .progress-meter .progress-point.step-phone:before {
                            /* content:"\f0f0 "!important; */
                            content: "";
                            background: url("images/track/View-certificate.png") no-repeat 0 0;
                            background-size: 70%;
                            padding-left: 13px;
                            padding-top: 13px;
                            background-origin: content-box, padding-box;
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


                        .footer {
                            position: fixed;
                            top: auto;
                            right: 0;
                            left: 0;
                            bottom: 0;
                            background-color: #efefef;
                            text-align: center;
                        }

                        @media (min-width: 1024px) {
                            .progress-meter {
                                width: 80%;
                                margin-left: 150px;
                            }

                        }

                        @media (max-width: 1023px) and (min-width: 961px) {
                            .progress-meter {
                                width: 90%;
                                margin-left: 160px;
                            }

                        }

                        @media (max-width: 960px) and (min-width: 620px) {

                            /* ======== */
                            /* mobile view line */
                            .progress-meter .track {
                                width: 2px;
                                position: absolute;
                            }

                            /* ===== */
                            /* icon align downward */
                            .progress-meter .progress-point {
                                position: static;
                                width: 100%;
                                margin-left: 60px;
                                text-align: left;
                            }

                            /* position of icons */
                            .progress-meter .progress-point:before {
                                margin: 0;
                                position: absolute;
                                margin-left: -86px;
                                padding: 8px 0 0 13px;
                            }

                            .ph12 {
                                font-size: 14px;
                                line-height: 110%;
                                font-family: 'museo500', Verdana, sans-serif;
                                margin: 0 0 6px 0;
                            }
                        }

                        @media (max-width: 619px) and (min-width: 0px) {

                            .progress-meter {
                                min-height: 350px;
                                width: 80%;
                            }

                            .progress-meter .progress-point {
                                position: static;
                                width: 90%;
                                margin-left: 60px;
                                text-align: left;
                            }

                            .progress-meter .progress-point:before {
                                margin: 0;
                                position: absolute;
                                margin-left: -86px;
                                padding: 8px 0 0 13px;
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
                                font-size: 10px;
                            }
                        }
                    </style>
                    <link rel="stylesheet"
                        href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css">
                    <section class="">
                        <div class="container pt-5 mb-4">
                            <div class="row">
                                <div class="col-md-12">

                                    <div>
                                        <div class="progress-meter ">
                                            {{-- progress line --}}
                                            <div class="sms_track "></div>
                                            <div class="track "></div>
                                            <div>
                                                <ol class="progress-points mb-5 ">
                                                    <style>
                                                        .progress-meter .progress-point.successer:before {
                                                            background-color: green;
                                                        }

                                                        .progress-meter .progress-point.no_success:before {
                                                            background-color: #259bdb;
                                                        }

                                                        .success {
                                                            color: none;
                                                        }

                                                        #fi {
                                                            display: none;
                                                        }

                                                        @media screen and (max-width: 959px) {
                                                            #fi {
                                                                display: inline-block;
                                                            }
                                                        }

                                                        #fir_hide {
                                                            display: none;
                                                        }

                                                        @media screen and (min-width: 960px) {
                                                            #fir_hide {
                                                                display: inline-block;
                                                            }
                                                        }

                                                        .fir {
                                                            position: absolute;
                                                            font-size: 12px;
                                                            font-weight: 500;
                                                            text-align: center;
                                                            color: rgb(248, 250, 248);
                                                            background-color: none;
                                                            line-height: 23px;
                                                            top: -50px;
                                                            left: 87px;
                                                        }

                                                        .fi {
                                                            font-size: 12px;
                                                            font-weight: 300;
                                                            text-align: center;
                                                            color: rgb(248, 250, 248);
                                                            background-color: none;
                                                        }
                                                    </style>
                                                    <li class="progress-point step-contact successer" style="left:0%">
                                                        <a href="{{ route('status.registered') }}">
                                                            <span id="fir_hide" class="fir">
                                                                {{ $in }}
                                                            </span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{ route('status.registered') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $in }}</span>
                                                                </a>
                                                                <br>
                                                                PWDs
                                                                <br>Registration
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <style>
                                                        .succ:after {
                                                            background-color: green;
                                                        }

                                                        .no_succ:after {
                                                            background-color: #259bdb;
                                                        }
                                                    </style>
                                                    <div
                                                        class="sms 
                                                    <?php
                                                    if ($a == 1) {
                                                        echo 'succ';
                                                    } elseif ($a == 0) {
                                                        echo 'no_succ';
                                                    }
                                                    ?>">
                                                    </div>
                                                    <li class="progress-point step-offer successer" style="left:12%">
                                                        <a href="{{ route('status.bookapp') }}">
                                                            <span id="fir_hide" class="fir">{{ $appoint }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">
                                                                <a href="{{ route('status.bookapp') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $appoint }}</span>
                                                                </a>
                                                                <br>
                                                                Appointment<br>
                                                                Book
                                                            </div>
                                                        </div>
                                                    </li>


                                                    <li class="progress-point step-4 successer" style="left:24%">
                                                        <div class="progress-step-meta ">
                                                            <a href="{{ route('status.medass') }}">
                                                                <span id="fir_hide"
                                                                    class="fir">{{ $doc }}</span>
                                                            </a>
                                                            <div class="step-title ph12">
                                                                <a href="{{ route('status.medass') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $doc }}</span>
                                                                </a>
                                                                <br>
                                                                Medical<br>
                                                                Assessment
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <li class="progress-point step-5 successer" style="left:36%">
                                                        <a href="{{ route('status.mso') }}">
                                                            <span id="fir_hide" class="fir">{{ $sw }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">
                                                                <a href="{{ route('status.mso') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $sw }}</span>
                                                                </a>
                                                                <br>
                                                                MSO
                                                                <br>Verification
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-6 successer" style="left:48%">
                                                        <a href="{{ route('status.tevta') }}">
                                                            <span id="fir_hide" class="fir">{{ $tech }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{ route('status.tevta') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $tech }}</span>
                                                                </a>
                                                                <br>
                                                                TEVTA
                                                                <br>
                                                                (Training)
                                                                <br>
                                                                Recommendation
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-7 successer" style="left:60%">
                                                        <a href="{{ route('status.labor') }}">
                                                            <span id="fir_hide" class="fir">{{ $vocation }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{ route('status.labor') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $vocation }}</span>
                                                                </a>
                                                                <br>
                                                                Labor's
                                                                <br>
                                                                (Job)
                                                                <br>
                                                                Recommendation
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-8 successer" style="left:72%">
                                                        <a href="{{ route('status.approval') }}">
                                                            <span id="fir_hide" class="fir">{{ $cmd }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{ route('status.approval') }}">

                                                                    <span id="fi"
                                                                        class="fi">{{ $cmd }}</span>
                                                                </a>
                                                                <br>
                                                                MS<br>
                                                                Approval
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point mb-5 step-9 successer" style="left:84% ">
                                                        <a href="{{ route('status.ddCertificate') }}">
                                                            <span id="fir_hide"
                                                                class="fir">{{ $dd }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{ route('status.ddCertificate') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $dd }}</span>
                                                                </a>
                                                                <br>
                                                                Deputy
                                                                Director
                                                                <br>
                                                                Issuance of <br> Certificate
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <div class="sms2 succ">
                                                        <div class="sms2_track"></div>
                                                    </div>
                                                    <li class="progress-point step-phone successer" style="left:96%">
                                                        <a href="{{ route('status.ddCertificate') }}">
                                                            <span id="fir_hide"
                                                                class="fir">{{ $regn }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{ route('status.ddCertificate') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $regn }}</span>
                                                                </a>
                                                                <br>
                                                                View
                                                                <br>Certificate
                                                            </div>
                                                        </div>
                                                    </li>
                                                    {{-- =========== --}}
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- 05-10-22 --}}
                            <div style="margin-top: 200px;">
                                <div class="col-md-12">
                                    <div class="row">
                                        <style>
                                            .tb {
                                                border: 1px solid black;
                                            }
                                        </style>
                                        @php
                                            if ($filterDate == 0) {
                                                $idate = date('Y-m');
                                            } else {
                                                $idate = $filterDate;
                                            }
                                            [$year, $month] = explode('-', $idate);
                                        @endphp
                                        <table class="table table-striped table-light table-hover mb-5">
                                            <tr>
                                                <th class="tb" rowspan="2">
                                                    <form action="/searchbydate" method="post">
                                                        @csrf
                                                        <div class="input-group">
                                                            {{-- <input type="date" class="form-control" name="searchbydate"
                                                                placeholder=""> --}}

                                                            <label for="start">SEARCH BY MONTH/YEAR:</label>
                                                            <input type="month" id="searchbydate" name="searchbydate"
                                                                min="1999-01">

                                                            <button type="submit" class="btn btn-primary">
                                                                SEARCH
                                                            </button>
                                                        </div>
                                                    </form>
                                                </th>
                                                {{-- <th class="tb" rowspan="2">Date & Day</th> --}}
                                                @foreach ($boards as $item)
                                                    @if ($item->title == 'Board 0')
                                                    @else
                                                        <th class="tb" colspan="3">{{ $item->title }}
                                                        </th>
                                                    @endif
                                                @endforeach
                                            </tr>
                                            <tr>
                                                @for ($i = 1; $i < $boardscount; $i++)
                                                    <th class="tb">Date</th>
                                                    <th class="tb">Booked</th>
                                                    <th class="tb">Limit</th>
                                                @endfor
                                            </tr>
                                            <?php $a = 0; ?>
                                            @while ($a < count($types))
                                                <tr>
                                                    <?php $j = 0; ?>
                                                    <th>{{ $types[$a]->name }}</th>
                                                    @while ($j < $boardscount - 1)
                                                        <?php
                                                        try {
                                                            // Initialize date variables
                                                            $date = 0;
                                                            $ddate = $idate; // Current year and month in 'YYYY-MM' format
                                                        } catch (\Exception $e) {
                                                            $date = '0';
                                                        }
                                                        ?>

                                                        <?php
                                                        try {
                                                            $d = '0';
                                                            // $ddate = date('Y-m'); // Keep using the same $ddate format
                                                            // Limit
                                                            $limit = DB::table('schedules')
                                                                ->where('schedules.type', $types[$a]->id)
                                                                ->where('schedules.title', 'like', '%' . $boards[$j]->title . '%')
                                                                ->whereYear('schedules.start_datetime', $year) // Filter by current year
                                                                ->whereMonth('schedules.start_datetime', $month) // Filter by current month
                                                                ->count();
                                                        } catch (\Exception $e) {
                                                            $limit = '0';
                                                        }
                                                        ?>

                                                        {{-- SELECT users.id, pwdpinfos.typeofd, appointments.id, schedules.*
                                                        FROM users
                                                        LEFT JOIN pwdpinfos ON users.id = pwdpinfos.user_id
                                                        LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id
                                                        LEFT JOIN schedules ON users.id = schedules.user_id
                                                        WHERE pwdpinfos.typeofd = ?
                                                        AND appointments.adate LIKE ?
                                                        AND appointments.ddate LIKE ?
                                                        AND MONTH(schedules.start_datetime) = ?
                                                        AND YEAR(schedules.start_datetime) = ?
                                                        [$ty, "%$b%", "%$d%", date('m'), date('Y')] --}}

                                                        <?php
                                                        try {
                                                            // Booked
                                                            $d = date('Y-m'); // Ensure $d is set to the current year and month
                                                            $b = $boards[$j]->title;
                                                            $ty = $types[$a]->id;
                                                        
                                                            // Update your query to filter by the current month
                                                            $book = DB::select("                       
                                                                SELECT users.id, pwdpinfos.typeofd, appointments.id, schedules.*
                                                                    FROM users 
                                                                    left join pwdpinfos 
                                                                    on users.id = pwdpinfos.user_id 
                                                                    left join appointments 
                                                                    on appointments.pwdpinfos_id = pwdpinfos.id
                                                                    left join schedules 
                                                                    on users.id = schedules.user_id 
                                                                    where 
                                                                    -- schedules.user_id = users.id
                                                                    -- and users.id = pwdpinfos.user_id 
                                                                    -- and appointments.pwdpinfos_id = pwdpinfos.id
                                                                    -- about all match users
                                                                    -- and 
                                                                    pwdpinfos.typeofd = $ty
                                                                    and  appointments.adate LIKE '%$b%'
                                                                    and  appointments.ddate LIKE '%$idate%'
                                                                ");
                                                        } catch (\Exception $e) {
                                                            $book = '0';
                                                        }
                                                        ?>

                                                        @if ($limit == '[]')
                                                            <td>00-00-00</td>
                                                            <td>0</td>
                                                            <td>0</td>
                                                        @else
                                                            <td>
                                                                {{-- {{date('l', strtotime($ddate))}} --}}
                                                                <br>
                                                                {{ $ddate }}
                                                                <!-- This will display the current month in YYYY-MM format -->
                                                            </td>
                                                            <td>
                                                                {{ count($book) }}
                                                            </td>
                                                            <td>
                                                                {{ $limit }}
                                                            </td>
                                                        @endif
                                                        <?php $j++; ?>
                                                    @endwhile
                                                    <?php $a++; ?>
                                                </tr>
                                            @endwhile

                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- 05-10-22 --}}


                        </div>


                    </section>
                    {{-- footer --}}
                    <div class="box" style="background-color: white">
                        <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                        <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
                        <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    </div>
                    {{-- end footer --}}
                    {{-- content end --}}

                </div>
                {{-- bootstrap  --}}
                <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
                    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
                </script>
                <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
                    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
                </script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
                    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
                </script>
            </body>
            <script>
                $(document).ready(() => {
                    $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                        var href = $(e.currentTarget).data("href");
                        window.location = href;
                    });
                });
                jQuery(document).ready(function(e) {
                    function t(t) {
                        e(t).bind("click", function(t) {
                            t.preventDefault();
                            e(this).parent().fadeOut()
                        })
                    }
                    e(".dropdown-toggle").click(function() {
                        var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
                        e(".button-dropdown .dropdown-menu").hide();
                        e(".button-dropdown .dropdown-toggle").removeClass("active");
                        if (t) {
                            e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(
                                ".button-dropdown").children(".dropdown-toggle").addClass("active")
                        }
                    });
                    e(document).bind("click", function(t) {
                        var n = e(t.target);
                        if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
                    });
                    e(document).bind("click", function(t) {
                        var n = e(t.target);
                        if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle")
                            .removeClass("active");
                    })
                });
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
</x-app-layout>
