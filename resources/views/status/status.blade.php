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
                {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"> --}}
                {{-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script> --}}
                <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
                <script src="{{asset('js/jquery.slim.min.js')}}"></script>
                {{-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script> --}}
                {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script> --}}
                <script src="{{asset('js/popper.min.js')}}"></script>
                <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
                  <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

                <title>Status</title>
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
                <div class="flex-1 h-full min-h-screen" style="background-color: #259bdb;">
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

                        .progress-meter .track {
                            position: relative;
                            height: 2px;
                            background: rgb(255, 255, 255);
                            margin-left: 20px;
                            top: 50px;

                        }

                        /* ================= */

                        .sms2:after {
                            background: url("images/track/SMS.png") no-repeat 0 0;
                            background-size: 86%;
                            padding-left: 13px;
                            padding-top: 9px;
                            background-origin: content-box, padding-box;
                            content: '';
                            position: absolute;
                            top: -100px;
                            left: 802px;
                            width: 60px;
                            height: 60px;
                            border: 2px solid #fff;
                            border-radius: 100%;
                        }

                        .progress-meter .sms2_track {
                            position: absolute;
                            width: 2px;
                            height: 60px;
                            left: 830px;
                            background: #fff;
                            top: -44px;
                        }

                        /* ok */
                        .sms3:after {
                            background: url("images/track/SMS.png") no-repeat 0 0;
                            background-size: 86%;
                            padding-left: 13px;
                            padding-top: 9px;
                            background-origin: content-box, padding-box;
                            content: '';
                            position: absolute;
                            top: -100px;
                            left: 272px;
                            width: 60px;
                            height: 60px;
                            border: 2px solid #fff;
                            border-radius: 100%;
                        }

                        .progress-meter .sms3_track {
                            position: absolute;
                            width: 2px;
                            height: 60px;
                            left: 300px;
                            background: #fff;
                            top: -44px;
                        }

                        .sms4:after {
                            background: url("images/track/pac.png") no-repeat 0 0;
                            background-size: 86%;
                            padding-left: 7px;
                            padding-top: 9px;
                            background-origin: content-box, padding-box;
                            content: '';
                            position: absolute;
                            top: 100px;
                            left: 272px;
                            width: 60px;
                            height: 60px;
                            border: 2px solid #fff;
                            border-radius: 100%;
                        }

                        .sms4_txt:after {
                            content: 'PAC';
                            position: absolute;
                            top: 160px;
                            left: 287px;
                            font-weight: 900;
                            font-size: 12px;
                            color: white;
                        }

                        .progress-meter .sms4_track {
                            position: absolute;
                            width: 2px;
                            height: 120px;
                            left: 300px;
                            background: #fff;
                            top: 0px;
                        }

                        /* ok */

                        .progress-meter .sms_track {
                            position: relative;
                            width: 2px;
                            height: 60px;
                            left: 170px;
                            top: 50px;
                            background: #fff;
                            margin-left: 20px;
                        }

                        .sms:after {
                            background: url("images/track/SMS.png") no-repeat 0 0;
                            background-size: 86%;
                            padding-left: 13px;
                            padding-top: 9px;
                            background-origin: content-box, padding-box;
                            content: '';
                            position: absolute;
                            top: -100px;
                            left: 162px;
                            /* background-color: #259bdb; */
                            width: 60px;
                            height: 60px;
                            border: 2px solid #fff;
                            border-radius: 100%;
                        }

                        @media (max-width: 1199px) and (min-width: 1024px) {
                            .progress-meter .sms_track {
                                height: 60px;
                                left: 128px;
                            }

                            .sms:after {
                                position: absolute;
                                top: -100px;
                                left: 120px;
                            }

                            .sms2:after {
                                position: absolute;
                                top: -100px;
                                left: 650px;
                            }

                            .progress-meter .sms2_track {
                                left: 680px;
                            }

                            .sms3:after {
                                position: absolute;
                                top: -100px;
                                left: 210px;
                            }

                            .progress-meter .sms3_track {
                                left: 240px;
                            }

                            .sms4:after {
                                position: absolute;
                                top: 100px;
                                left: 210px;
                            }

                            .sms4_txt:after {
                                top: 160px;
                                left: 227px;
                                font-size: 12px;
                            }

                            .progress-meter .sms4_track {
                                left: 240px;
                            }
                        }

                        @media (max-width: 1023px) and (min-width: 991px) {
                            .progress-meter .sms_track {
                                height: 60px;
                                left: 153px;
                            }

                            .sms:after {
                                position: absolute;
                                top: -100px;
                                left: 145px;
                            }

                            .sms2:after {
                                position: absolute;
                                top: -100px;
                                left: 750px;
                            }

                            .progress-meter .sms2_track {
                                left: 780px;
                            }

                            .sms3:after {
                                position: absolute;
                                top: -100px;
                                left: 250px;
                            }

                            .progress-meter .sms3_track {
                                left: 280px;
                            }

                            .sms4:after {
                                position: absolute;
                                top: 100px;
                                left: 250px;
                            }

                            .sms4_txt:after {
                                top: 160px;
                                left: 267px;
                                font-size: 12px;
                            }

                            .progress-meter .sms4_track {
                                left: 280px;
                            }
                        }

                        @media (max-width: 990px) and (min-width: 961px) {
                            .progress-meter .sms_track {
                                height: 60px;
                                left: 18px;
                            }

                            .sms:after {
                                position: absolute;
                                top: -100px;
                                left: 10px;
                            }

                            .sms2:after {
                                position: absolute;
                                top: -100px;
                                left: 530px;
                            }

                            .progress-meter .sms2_track {
                                left: 560px;
                            }

                            /* .sms3:after {
                                    position: absolute;
                                    top: -100px;
                                    left: 530px;
                                }
                                .progress-meter .sms3_track{
                                    left: 360px;
                                } */
                        }

                        /* @media (max-width: 1279px) and (min-width: 1024px) {
                                .progress-meter .sms_track {
                                height: 60px;
                                left: 50px;
                                }
                                .sms:after {
                                    position: absolute;
                                    top: -100px;
                                    left: 43px;
                                }
                                .sms a{
                                    top: -130px;
                                    left: 65px;
                                }
                                .sms2:after {
                                    position: absolute;
                                    top: -100px;
                                    left: 730px;
                                }
                                .sms2 a{
                                    top: -130px;
                                    left: 750px;
                                }
                                .progress-meter .sms2_track{
                                    left: 760px;
                                }
                            } */
                        @media (max-width: 960px) {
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

                            .sms3:after {
                                display: none;

                            }

                            .sms3 a {
                                display: none;

                            }

                            .sms4:after {
                                display: none;

                            }

                            .sms4_txt:after {
                                display: none;
                            }

                            .sms4 a {
                                display: none;
                            }

                            .progress-meter .sms2_track {
                                display: none;
                            }

                            .progress-meter .sms3_track,
                            .progress-meter .sms4_track {
                                display: none;
                            }

                        }

                        @media (min-width: 961px) {

                            .sms_mobile,
                            .sms2_mobile,
                            .sms3_mobile {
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

                        /* for list */

                        .progress-meter .progress-point.step-list:before {
                            content: "\f129" !important;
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
                            color: rgb(255, 255, 255);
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
                            counter-increment: numList;
                            content: counter(numList);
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

                        @media (max-width: 960px) {
                            .progress-meter .track {
                                width: 2px;
                                height: 950px;
                                margin-left: 0px;
                                top: 150px;
                                position: absolute;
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

                        #sidebar {

                            min-width: 250px;
                            max-width: 250px;
                            height: 100vh;
                            transition: 0.5s;
                            background: #1e4d72;


                        }

                        .sidebar .container ul {
                            list-style: none;

                        }

                        .sidebar .container ul li {
                            font-size: 20px;
                            font-weight: 600;
                            color: white;

                            padding: 15px;

                        }

                        .sidebar .container ul li a {
                            color: white;
                            text-decoration: none;

                        }

                        .sidebar .container ul li:hover {
                            background: #286899;
                        }

                        #show {
                            display: none;
                        }

                        .icon {
                            position: absolute;
                            right: 20px;
                            top: 20px;
                        }

                        #cancel {
                            display: none;
                        }

                        #dropdown a {
                            font-size: 20px;
                            font-weight: 600;
                            color: rgb(139, 134, 134);

                        }

                        .section {
                            display: flex !important;
                            flex-direction: row !important;
                        }

                        @media screen and (max-width: 668px) {

                            .sidebar .container ul li {
                                font-size: 15px;
                                font-weight: 600;

                            }

                            #dropdown a {
                                font-size: 16px;
                                font-weight: 600;
                                color: rgb(139, 134, 134);

                            }

                            #cancel {
                                display: block;
                            }

                            .section {

                                flex-direction: column !important;
                            }

                            #sidebar.show {
                                margin-left: 0px;
                            }

                            #sidebar.hide {
                                margin-left: -250px;
                            }

                            #sidebar {
                                position: fixed;
                                min-height: 75vh;
                                z-index: 999;
                                margin-left: -250px;
                            }

                            #show {
                                display: block;
                            }


                        }
                    </style>
                    <link rel="stylesheet"
                        href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css">
                    <section class="section" style="">

                        <div class="sidebar" id="sidebar">

                            <div class="container">
                                <div class="icon">
                                    <div class="row1 text-white" id="cancel" type="button">&#10006;</div>

                                </div>
                                <ul>
                                    <br>
                                    <br>
                                    <li><a href="/status">PWD Tracking</a></li>
                                    @if ($nasheman == 1)
                                        <li><a href="/nashemantracking">Skill Development Center For (PWD)</a></li>
                                    @endif

                                    @foreach ($pwdpinfo_id as $pwdpid)
                                        @if ($reg != null)
                                            <li>

                                                <div class="dropdown-show" id="dropdown">
                                                    <a class="btn  dropdown-toggle text-white ml-n2" href="#"
                                                        role="button" id="dropdownMenuLink" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">Update Information
                                                    </a>

                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                        <a class="dropdown-item"
                                                            href="/basicInformationUpdate/{{ $pwdpid->id }}">Basic
                                                            Information</a>
                                                        <a class="dropdown-item"
                                                            href="/userUpdate/{{ $pwdpid->id }}">Personal Information</a>
                                                        <a class="dropdown-item"
                                                            href="/educationupdate/{{ $pwdpid->id }}">Education
                                                            information</a>
                                                        <a class="dropdown-item"
                                                            href="/experienceupdate/{{ $pwdpid->id }}">Experience
                                                            Education</a>

                                                        @php
                                                            $assrpt = DB::select(
                                                                "SELECT * FROM assessmentreports WHERE pwdpinfos_id = $pwdpid->id",
                                                            );
                                                        @endphp

                                                        @if (strtotime($pwdpid->regdate) < strtotime('2021-10-01') && $assrpt[0]->regb != 'THQ')
                                                            <a class="dropdown-item"
                                                                href="/medicalupdate/{{ $pwdpid->id }}">
                                                                Medical Information
                                                            </a>
                                                        @elseif (strtotime($pwdpid->regdate) < strtotime('2023-07-01') && $assrpt[0]->regb == 'THQ')
                                                            <a class="dropdown-item"
                                                                href="/medicalupdate/{{ $pwdpid->id }}">
                                                                Medical Information
                                                            </a>
                                                        @endif
                                                    </div>

                                            </li>
                                            @if ($PwdNotInPwdpinfos == 1)
                                                <li>
                                                    <a href="/requestDetails">Track Update <br> Request</a>
                                                </li>
                                            @endif
                                        @endif
                                    @endforeach

                                    <li>
                                        <div class="dropdown-show" id="dropdown">
                                            <a class="btn  dropdown-toggle text-white ml-n2" href="#" role="button"
                                                id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                DRTC Services

                                            </a>

                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                <a class="dropdown-item" href="{{ route('drtc.certificate') }}">Application
                                                    Form</a>
                                                <a class="dropdown-item" href="{{ route('DrtcAAccepted') }}">Accepted
                                                    Applicant</a>
                                                <a class="dropdown-item" href="{{ route('DrtcARejected') }}">Rejected
                                                    Applicant</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li><a href="/concessions">Concessions</a></li>
                                    {{-- <li><a href="/complaintfrom">Complaint</a></li> --}}
                                    <li>
                                        <div class="dropdown-show" id="dropdown">
                                            <a class="btn  dropdown-toggle text-white ml-n2" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Complaint

                                            </a>
                                            
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                <a class="dropdown-item" href="/complaintfrom">Complaint Form</a>
                                                <a class="dropdown-item" href="{{ route('complaintStatus', ['userId' => auth()->user()->id]) }}">Complaint Status</a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                        </div>

                        <div class="container pt-5 mb-4">
                            <div class="row mt-n3" id="show">
                                <div class="col">
                                    <button id="SideBar" class="btn btn-primary" type="button">Show Side Bar</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">

                                    <div>
                                        <div class="progress-meter ">
                                            {{-- progress line --}}
                                            <div class="sms_track "></div>
                                            <div class="track "></div>
                                            {{-- <div class="sms_track2"></div> --}}
                                            <div>
                                                <ol class="progress-points mb-5 ">
                                                    <style>
                                                        .progress-meter .progress-point.successer:before {
                                                            background-color: green;
                                                        }
                                                        .progress-meter .progress-point.deactivated:before {
                                                            background-color: rgb(170, 179, 0);
                                                        }
                                                        .progress-meter .progress-point.rejected:before {
                                                            background-color: red;
                                                        }

                                                        .progress-meter .progress-point.no_success:before {
                                                            background-color: #259bdb;
                                                        }

                                                        .success {
                                                            color: none;
                                                        }
                                                    </style>
                                                    @if ($pwdp_id == 1)
                                                        <a href="/userCertificate" target="blank">
                                                            <li class="progress-point step-list <?php
                                                            if ($a == '1') {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                            ?>"
                                                                style="left: 0%">
                                                                <div class="progress-step-meta">
                                                                    <div class="step-title ph12 <?php if ($a == 1) {
                                                                        echo 'success';
                                                                    }
                                                                    ?>">PWD
                                                                        <br> Information
                                                                        <br>for Certificate
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    @else
                                                        <a href="{{ route('user-registration.create') }}" target="blank">
                                                            <li class="progress-point step-contact  
                                                                    <?php
                                                                    if ($a == 1) {
                                                                        echo 'successer';
                                                                    } else {
                                                                        echo 'no_success';
                                                                    }
                                                                    ?>"
                                                                style="left:0%">
                                                                <div class="progress-step-meta">
                                                                    <div class="step-title ph12 <?php if ($a == 1) {
                                                                        echo 'success';
                                                                    }
                                                                    ?>">PWD
                                                                        <br>Registration
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    @endif
                                                    <style>
                                                        .succ:after{
                                                            background-color: green;
                                                        }
                                                        .no_succ:after{
                                                            background-color: #259bdb;
                                                        }
                                                        .deactive:after{
                                                            background-color: rgb(182, 70, 38);;
                                                        }
                                                    </style>
                                                    
                                                    <a href="#popup2">
                                                        <div class="sms 
                                                            <?php 
                                                                if($b == 1){
                                                                    if ($apre == 1) {
                                                                            echo 'succ';
                                                                        } else {
                                                                            echo 'succ';
                                                                        }
                                                                }
                                                                elseif ($b == 0) {
                                                                    echo 'no_succ';
                                                                }
                                                            ?>">
                                                        </div>
                                                    </a>
                                                    <!--popup2-->
                                                    <div id="popup2" class="popup-container">
                                                        <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <p class="text-light">{{$smsText}}</p>
                                                        <p>
                                                            <?php
                                                            $repor = $smsTxt;
                                                           $text=htmlspecialchars($repor);
                                                              $text=rawurlencode($repor);
                                                              $audio=file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q='.$text.'&tl=ur-IN');
                                                              $playe="<audio controls='controls'><source src='data:audio/mpeg;base64,".base64_encode($audio)."'></audio>";
                                                              echo $playe;
                                                            ?>
                                                        </p>
                                                            @if ($apre == 1)
                                                                <a href="/reassessappoint" class="btn btn-primary ml-5">Re-Schedule Appointment</a>
                                                            @endif
                                                      
                                                        </div>
                                                    </div>
                                                    {{-- ======= --}}
                                                    
                                                    <li class="progress-point step-offer <?php 
                                                        if ($b == 1) {
                                                            if ($apre == 1) {
                                                                echo 'deactivated';
                                                            } else {
                                                                echo 'successer';
                                                            }
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                     ?>" style="left:12%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">
                                                                @if ($b == 1)
                                                                    @if ($apre == 1)
                                                                        <a style="color: white" href="/reassessappoint" target="blank">Re-Schedule <br> Appointment<br></a>
                                                                        <p class="sms_mobile" style="height: 30px; width:30px; "><span><a href="#popup2"><img src="images/track/sms.png" style="width: 30px; height:30px;" alt=""></a></span></p>
                                                                    @else
                                                                        <a style="color: white" href="" target="blank">Appointment<br>Book </a>
                                                                        <p class="sms_mobile" style="height: 30px; width:30px; "><span><a href="#popup2"><img src="images/track/sms.png" style="width: 30px; height:30px;" alt=""></a></span></p>
                                                                    @endif
                                                                @else
                                                                    <a style="color: white" href="{{ route('user-registration.index') }}" target="blank">Appointment<br>Book</a>
                                                                    <p class="sms_mobile" style="height: 30px; width:30px; "><span><a href="#popup2"><img src="images/track/sms.png" style="width: 30px; height:30px;" alt=""></a></span></p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </li>
                                                    {{-- ======= --}}



                                                    <li class="progress-point step-4 
                                                                <?php
                                                                if ($assessment == 1 || $sms3 == 1) {
                                                                    echo 'successer';
                                                                } elseif ($assessmentnotdis == 1) {
                                                                    echo 'danger';
                                                                } else {
                                                                    echo 'no_success';
                                                                }
                                                                ?>
                                                             "
                                                        style="left:24%">
                                                        <div class="progress-step-meta ">
                                                            <div class="step-title ph12 <?php
                                                            if ($c == 1) {
                                                                echo 'success';
                                                            }
                                                            ?>">
                                                                Medical<br>
                                                                Assessment</div>
                                                        </div>

                                                    </li>
                                                    <style>
                                                        .progress-meter .progress-point.danger:before {
                                                            background-color: red;
                                                        }
                                                    </style>
                                                    @if ($assessmentnotdis == 1)
                                                        <p
                                                            style="top:-35px; left:215px; position:absolute; font-size:10px;">
                                                            <strong>

                                                                <a href="/notdisabled"
                                                                    style=" overflow-anchor: none; color:red;">Not
                                                                    Disabled</a> </strong></p>
                                                    @endif
                                                    @if ($pcrdpno != null)
                                                        <p
                                                            style="top:-35px; left:215px; position:absolute; font-size:10px;color:white;">
                                                            <strong>

                                                                {{ $pcrdpno }} </strong></p>
                                                    @endif
                                                    <a href="#popup3">
                                                        <div class="sms3
                                                        <?php
                                                        if ($sms3 == 1) {
                                                            echo 'succ';
                                                        } elseif ($sms3 == 0) {
                                                            echo 'no_succ';
                                                        }
                                                        ?>
                                                        "
                                                            style="<?php if ($sms3 == 0) {
                                                                echo 'display: none;';
                                                            } ?>">
                                                            <div class="sms3_track"></div>
                                                        </div>
                                                    </a>
                                                    <div class="sms4
                                                        <?php
                                                        if ($sms4 == 1) {
                                                            echo 'succ';
                                                        } elseif ($sms4 == 0) {
                                                            echo 'no_succ';
                                                        }
                                                        ?>
                                                        "
                                                        style="<?php if ($sms4 == 0) {
                                                            echo 'display: none;';
                                                        } ?>">
                                                        <div class="sms4_track"></div>
                                                    </div>
                                                    <div class="sms4_txt " style="<?php if ($sms4 == 0) {
                                                        echo 'display: none;';
                                                    } ?>"></div>


                                                    <!--popup3-->
                                                    <div id="popup3" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <p class="text-light">آپ کی میڈ یکل رپوٹ مزید معائنہ کے لیے
                                                                ایکسپرٹ کے پینل کو بھیجی جا رہی ہے، انتظار فرمائیں</p>
                                                            <?php
                                                            $report = 'آپ کی میڈیکل رپوٹ مزید معائنہ کے لیے ایکسپرٹ کے پینل کو بھیجی جا رہی ہے
                                                            انتظار فرمائیں';
                                                            $text = htmlspecialchars($report);
                                                            $text = rawurlencode($report);
                                                            $audio = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $text . '&tl=ur-IN');
                                                            $play = "<audio controls='controls'><source src='data:audio/mpeg;base64," . base64_encode($audio) . "'></audio>";
                                                            echo $play;
                                                            ?>
                                                        </div>
                                                    </div>

                                                    <li class="progress-point step-5 <?php
                                                    if ($e == 'Yes') {
                                                        echo 'successer';
                                                    } elseif ($e == 'SNo') {
                                                        echo 'rejected';
                                                    } else {
                                                        echo 'no_success';
                                                    } ?>"
                                                        style="left:36%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($e == 'Yes') {
                                                                echo 'success';
                                                            }
                                                            ?>">MSO
                                                                <br>Verification
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-6 <?php
                                                    if ($f == 1) {
                                                        echo 'successer';
                                                    } else {
                                                        echo 'no_success';
                                                    }
                                                    ?>"
                                                        style="left:48%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($f == 1) {
                                                                echo 'success';
                                                            }
                                                            ?>">TEVTA
                                                                <br>
                                                                (Training)
                                                                <br>
                                                                Recommendation
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-7 <?php
                                                    if ($g == 1) {
                                                        echo 'successer';
                                                    } else {
                                                        echo 'no_success';
                                                    }
                                                    ?>"
                                                        style="left:60%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($g == 1) {
                                                                echo 'success';
                                                            }
                                                            ?>">Labor's
                                                                <br>
                                                                (Job) <br>
                                                                Recommendation
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-8 <?php
                                                    if ($h == 1) {
                                                        echo 'successer';
                                                    } else {
                                                        echo 'no_success';
                                                    }
                                                    ?>"
                                                        style="left:72%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($h == 1) {
                                                                echo 'success';
                                                            }
                                                            ?>">MS<br>
                                                                Approval</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point mb-5 step-9 <?php
                                                    if ($all == 1) {
                                                        echo 'successer';
                                                    } else {
                                                        echo 'no_success';
                                                    }
                                                    ?>"
                                                        style="left:84% ">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($all == 1) {
                                                                echo 'success';
                                                            }
                                                            ?>"><a
                                                                    style="color: white"
                                                                    href="{{ route('assessmentreport.index') }}"
                                                                    target="blank">Deputy
                                                                    Director
                                                                    <br>
                                                                    Issuance of <br> Certificate
                                                                </a>

                                                                <p class="sms2_mobile"
                                                                    style="height: 30px; width:30px; border-radius:100% background-color:green;">
                                                                    <a href="#popup1">
                                                                        <span>
                                                                            <img src="images/track/sms.png"
                                                                                style="width: 30px; height:30px;"
                                                                                alt="">
                                                                        </span>
                                                                    </a>
                                                                </p>
                                                                <style>
                                                                    .sms2_mobile {
                                                                        position: relative;
                                                                    }

                                                                    .sms2_mobile:after {
                                                                        position: absolute;
                                                                        content: '';
                                                                        font-size: 8px;
                                                                        top: 0px;
                                                                        left: 30px;
                                                                    }

                                                                    .popup-link {
                                                                        display: flex;
                                                                        flex-wrap: wrap;
                                                                    }

                                                                    .popup-container {
                                                                        visibility: hidden;
                                                                        opacity: 0;
                                                                        transition: all 0.3s ease-in-out;
                                                                        transform: scale(1.3);
                                                                        position: fixed;
                                                                        z-index: 1;
                                                                        left: 0;
                                                                        top: 0;
                                                                        width: 100%;
                                                                        height: 100%;
                                                                        background-color: rgba(21, 17, 17, 0.61);
                                                                        display: flex;
                                                                        align-items: center;
                                                                    }

                                                                    .popup-content {
                                                                        background-color: green;
                                                                        margin: auto;
                                                                        padding: 20px;
                                                                        border: 1px solid rgb(0, 0, 0);
                                                                        width: 50%;
                                                                    }

                                                                    .popup-content p {
                                                                        font-size: 17px;
                                                                        padding: 10px;
                                                                        line-height: 20px;
                                                                    }

                                                                    .popup-content a.close {
                                                                        color: #aaaaaa;
                                                                        float: right;
                                                                        font-size: 28px;
                                                                        font-weight: bold;
                                                                        background: none;
                                                                        padding: 0;
                                                                        margin: 0;
                                                                        text-decoration: none;
                                                                    }

                                                                    .popup-content a.close:hover {
                                                                        color: #333;
                                                                    }

                                                                    .popup-content span:hover,
                                                                    .popup-content span:focus {
                                                                        color: #000;
                                                                        text-decoration: none;
                                                                        cursor: pointer;
                                                                    }

                                                                    .popup-container:target {
                                                                        visibility: visible;
                                                                        opacity: 1;
                                                                        transform: scale(1);
                                                                    }
                                                                </style>

                                                            </div>
                                                        </div>
                                                    </li>

                                                    <a href="#popup1">
                                                        <div
                                                            class="sms2
                                                            <?php
                                                            if ($all == 1) {
                                                                echo 'succ';
                                                            } elseif ($all == 0) {
                                                                echo 'no_succ';
                                                            }
                                                            ?>
                                                            ">
                                                            <div class="sms2_track"></div>
                                                        </div>
                                                    </a>
                                                    <!--popup1-->
                                                    <div id="popup1" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <p class="text-light">{{ $regnText }}</p>
                                                            <?php
                                                            $text = htmlspecialchars($regnText);
                                                            $text = rawurlencode($regnText);
                                                            $audio = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $text . '&tl=ur-IN');
                                                            $play = "<audio controls='controls'><source src='data:audio/mpeg;base64," . base64_encode($audio) . "'></audio>";
                                                            echo $play;
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <li class="progress-point step-phone <?php
                                                    if ($d == 1) {
                                                        echo 'successer';
                                                    } else {
                                                        echo 'no_success';
                                                    }
                                                    ?>"
                                                        style="left:96%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php
                                                            if ($d == 1) {
                                                                echo 'success';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                            ?>">
                                                                <?php
                                                                if ($d == 0) {
                                                                    echo '<a style="color: white" href="/verification" target="blank">
                                                                                                                                <br>Re Assessment <br> Request Generated.<br> Please Wait</a>';
                                                                } elseif ($d == 2) {
                                                                    echo '<a style="color: white" href="/verification" target="blank">View
                                                                                                                                <br>Certificate ';
                                                                } else {
                                                                    echo '<a style="color: white" href="/verification" target="blank">View
                                                                                                                                <br>Certificate ';
                                                                }
                                                                
                                                                ?></div>
                                                        </div>
                                                    </li>
                                                    {{-- =========== --}}
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
            </body>
            <script>
                const sidebar = document.getElementById('sidebar');
                const SideBar = document.getElementById('SideBar');
                const cancel = document.getElementById('cancel');

                SideBar.addEventListener("click", myFunction)

                function myFunction() {
                    console.log('clicked')
                    sidebar.classList.remove('hide');
                    sidebar.classList.add('show');
                }
                cancel.addEventListener('click', abc)

                function abc() {
                    console.log('cancel button is clicked')

                    sidebar.classList.remove('show');
                    sidebar.classList.add('hide');
                }
            </script>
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
        @endsection
</x-app-layout>
