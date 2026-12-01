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
                <script src="{{ asset('js/jquery.slim.min.js') }}"></script>
                <script src="{{ asset('js/popper.min.js') }}"></script>
                <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
                <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                <script>
                    window.dataLayer = window.dataLayer || [];

                    function gtag() {
                        dataLayer.push(arguments);
                    }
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

                    /* Feedback Modal Styles */
                    .questions-section .form-check-input {
                        transform: scale(1.1);
                    }

                    .questions-section .form-check-label {
                        font-size: 14px;
                        padding: 5px 0;
                    }

                    .answers-container {
                        margin-left: 10px;
                    }

                    #remarksCounter {
                        font-weight: bold;
                    }

                    .border {
                        border: 1px solid #dee2e6 !important;
                    }

                    .bg-light {
                        background-color: #f8f9fa !important;
                    }

                    .question-text {
                        font-weight: 600;
                        color: #2c3e50;
                    }

                    .answer-text {
                        color: #34495e;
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
                            min-width: 950px;
                            left: -10%;
                        }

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

                        .res1:after {
                            background: url("images/reassessment.jpg") no-repeat 0 0;
                            background-size: 70%;
                            padding-left: 13px;
                            padding-top: 13px;
                            background-origin: content-box, padding-box;
                            content: '';
                            position: absolute;
                            top: 106px;
                            left: -20px;
                            width: 60px;
                            height: 60px;
                            border: 2px solid #fff;
                            border-radius: 100%;
                        }

                        .res1txt {
                            padding-left: 13px;
                            padding-top: 9px;
                            position: absolute;
                            top: 166px;
                            left: -30px;
                        }

                        .res2:after {
                            background: url("images/DD.png") no-repeat 0 0;
                            background-size: 70%;
                            padding-top: 13px;
                            padding-left: 13px;
                            background-origin: content-box, padding-box;
                            content: '';
                            position: absolute;
                            top: 106px;
                            left: 62px;
                            width: 60px;
                            height: 60px;
                            border: 2px solid #fff;
                            border-radius: 100%;
                        }

                        .res2txt {
                            padding-left: 13px;
                            padding-top: 9px;
                            position: absolute;
                            top: 166px;
                            left: 70px;
                        }

                        .progress-meter .res_track {
                            position: absolute;
                            width: 2px;
                            height: 90px;
                            left: -10px;
                            top: 112px;
                            background: #fff;
                            margin-left: 20px;
                        }

                        .progress-meter .res_track2 {
                            position: absolute;
                            width: 2px;
                            height: 90px;
                            left: 70px;
                            top: 112px;
                            background: #fff;
                            margin-left: 20px;
                        }

                        .progress-meter .restrack {
                            position: absolute;
                            width: 93px;
                            height: 2px;
                            left: -50px;
                            top: 146px;
                            display: none;
                            background: #fff;
                            margin-left: 20px;
                        }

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
                        }

                        @media (max-width: 960px) {

                            .progress-meter .sms_track,
                            .sms:after,
                            .sms a,
                            .sms2:after,
                            .sms2 a,
                            .sms3:after,
                            .sms3 a,
                            .sms4:after,
                            .sms4_txt:after,
                            .sms4 a,
                            .progress-meter .sms2_track,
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

                        .progress-meter .progress-points {
                            position: relative;
                            margin: -15px 0 0;
                            padding: ;
                            list-style: none;
                        }

                        .progress-meter .progress-point.step-list:before {
                            content: "\f129" !important;
                        }

                        .progress-meter .progress-point.step-contact:before {
                            content: "\f234" !important;
                        }

                        .progress-meter .progress-point.step-offer:before {
                            content: "\f274" !important;
                        }

                        .progress-meter .progress-point.step-configure:before {
                            content: "\f085" !important;
                        }

                        .progress-meter .progress-point.step-4:before {
                            content: "\f0fa" !important;
                        }

                        .progress-meter .progress-point.step-5:before {
                            content: "";
                            background: url("images/track/Mso-verification.png") no-repeat 0 0;
                            background-size: 70%;
                            padding-left: 13px;
                            padding-top: 13px;
                            background-origin: content-box, padding-box;
                        }

                        .progress-meter .progress-point.step-6:before {
                            content: "";
                            background: url("images/track/TEVTA.png") no-repeat 0 0;
                            background-size: 85%;
                            background-origin: content-box, padding-box;
                            padding: 10px;
                        }

                        .progress-meter .progress-point.step-7:before {
                            content: "";
                            background: url("images/track/labor.png") no-repeat 0 0;
                            background-size: 106%;
                        }

                        .progress-meter .progress-point.step-8:before {
                            content: "";
                            background: url("images/track/ms-approval.png") no-repeat 0 0;
                            background-size: 106%;
                        }

                        .progress-meter .progress-point.bg-track:before {
                            background-color: #00FF7F;
                        }

                        .progress-meter .progress-point.step-9:before {
                            content: "";
                            background: url("images/track/dd.png") no-repeat 0 0;
                            background-size: 80%;
                            padding-left: 9px;
                            padding-top: 9px;
                            background-origin: content-box, padding-box;
                        }

                        .progress-meter .progress-point.step-phone:before {
                            content: "";
                            background: url("images/track/View-certificate.png") no-repeat 0 0;
                            background-size: 70%;
                            padding-left: 13px;
                            padding-top: 13px;
                            background-origin: content-box, padding-box;
                        }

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

                            .progress-meter .track,
                            .progress-meter .track1 {
                                width: 2px;
                                position: absolute;
                            }

                            .progress-meter .progress-point {
                                position: static;
                                width: 100%;
                                margin-left: 60px;
                                text-align: left;
                            }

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

                        .progress-meter .track1 {
                            position: relative;
                            height: 2px;
                            width: 300px;
                            background: #fff;
                            margin-left: 0px;
                            justify-content: center;
                            top: 0px;
                            left: 250px;
                        }

                        @media (max-width: 1200px) and (min-width: 992px) {
                            .progress-meter .track1 {
                                width: 255px;
                                left: 200px;
                            }
                        }

                        @media (max-width: 991px) and (min-width: 961px) {
                            .progress-meter .track1 {
                                width: 200px;
                                left: 170px;
                            }
                        }

                        @media (max-width: 768px) and (min-width: 620px) {
                            .progress-meter .track1 {
                                width: 200px;
                                left: 0px;
                            }
                        }

                        @media (max-width: 960px) and (min-width: 769px) {
                            .progress-meter .track1 {
                                width: 2px;
                                height: 250px;
                                left: 12px;
                                margin-left: 95px;
                                top: 150px;
                                position: absolute;
                            }
                        }

                        @media (max-width: 619px) {
                            .progress-meter .track1 {
                                width: 2px;
                                height: 250px;
                                left: 12px;
                                margin-left: 108px;
                                top: 150px;
                                position: absolute;
                            }
                        }

                        @media (max-width: 768px) and (min-width: 620px) {
                            .progress-meter .track1 {
                                width: 2px;
                                height: 250px;
                                left: 12px;
                                margin-left: 75px;
                                top: 150px;
                                position: absolute;
                            }
                        }

                        .progress-meter .progress-point.step-11:before {
                            content: "\f0f6" !important;
                        }

                        .progress-meter .progress-point.step-21:before {
                            content: "\f046" !important;
                        }

                        .progress-meter .progress-point.step-31:before {
                            content: "\f022" !important;
                        }

                        .updateinfo {
                            position: absolute;
                        }

                        .some {
                            .margin-top: 200px !important;
                        }

                        @media (min-width:968px) {
                            .updateinfo {
                                position: relative !important;
                                padding-bottom: 50px;
                            }
                        }
                    </style>
                    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css">
                    <section class="section" style="">
                        <div class="sidebar" id="sidebar">
                            <div class="container">
                                <div class="icon">
                                    <div class="row1 text-white" id="cancel" type="button">✖</div>
                                </div>
                                <ul>
                                    <br><br>
                                    <li><a href="/status">PWD Tracking</a></li>
                                    @if ($nasheman == 1)
                                        <li><a href="/nashemantracking">Skill Development Center For (PWD)</a></li>
                                    @endif
                                    @foreach ($pwdpinfo_id as $pwdpid)
                                        @if ($reg != null || $dist1 != '')
                                            <li>
                                                <div class="dropdown-show" id="dropdown">
                                                    <a class="btn dropdown-toggle text-white ml-n2" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Update Information</a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                        <a class="dropdown-item" href="/basicInformationUpdate/{{ $pwdpid->id }}">Basic Information</a>
                                                        <a class="dropdown-item" href="/userUpdate/{{ $pwdpid->id }}">Personal Information</a>
                                                        <a class="dropdown-item" href="/educationupdate/{{ $pwdpid->id }}">Education Information</a>
                                                        <a class="dropdown-item" href="/experienceupdate/{{ $pwdpid->id }}">Experience Information</a>
                                                        @php
                                                            $assrpt = DB::select("SELECT * FROM assessmentreports WHERE pwdpinfos_id = $pwdpid->id");
                                                        @endphp
                                                        @if (strtotime($pwdpid->regdate) < strtotime('2021-10-01') && $assrpt[0]->regb != 'THQ')
                                                            <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">Medical Information</a>
                                                        @elseif (strtotime($pwdpid->regdate) < strtotime('2023-07-01') && $assrpt[0]->regb == 'THQ')
                                                            <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">Medical Information</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                        @endif
                                    @endforeach
                                    <li><a href="/requestDetails">Track Update <br> Request</a></li>
                                    <li>
                                        <div class="dropdown-show" id="dropdown">
                                            <a class="btn dropdown-toggle text-white ml-n2" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">DRTC Services</a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                <a class="dropdown-item" href="{{ route('drtc.certificate') }}">Application Form</a>
                                                <a class="dropdown-item" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>
                                                <a class="dropdown-item" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li><a href="/concessions">Concessions</a></li>
                                    <li>
                                        <div class="dropdown-show" id="dropdown">
                                            <a class="btn dropdown-toggle text-white ml-n2" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Complaint</a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                <a class="dropdown-item" href="/complaintfrom">Complaint Form</a>
                                                <a class="dropdown-item" href="{{ route('complaintStatus', ['userId' => auth()->user()->id]) }}">Complaint Status</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li><a href="/himmatcard-verification" target="_blank">Himmat Card Tracking</a></li>
                                    @php
                                        $user_id = Auth::user()->id;
                                        $pwdpinfo = DB::table('pwdpinfos')->where('user_id', $user_id)->first();
                                        $show_feedback = false;
                                        $feedback_exists = false;
                                        $submitted_feedback = null;
                                        if ($pwdpinfo) {
                                            $hc_account = DB::table('hc_accounts')
                                                ->where('pwdpinfos_id', $pwdpinfo->id)
                                                ->where('bvs_status', 4)
                                                ->whereNotNull('trans_send')
                                                ->exists();
                                            $show_feedback = $hc_account;
                                            $feedback_exists = DB::table('hc_feedback')
                                                ->where('pwdpinfo_id', $pwdpinfo->id)
                                                ->exists();
                                            if ($feedback_exists) {
                                                $submitted_feedback = DB::table('hc_feedback')
                                                    ->where('pwdpinfo_id', $pwdpinfo->id)
                                                    ->first();
                                            }
                                        }
                                        $questions = DB::table('hc_questions')
                                            ->leftJoin('hc_answers', 'hc_questions.id', '=', 'hc_answers.question_id')
                                            ->select(
                                                'hc_questions.id as question_id',
                                                'hc_questions.name as question_name',
                                                'hc_answers.id as answer_id',
                                                'hc_answers.name as answer_name',
                                            )
                                            ->get()
                                            ->groupBy('question_id');
                                    @endphp
                                    @if ($show_feedback)
                                        <li><a href="#" data-toggle="modal" data-target="#feedbackModal">Feedback</a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <!-- Feedback Modal -->
                        <div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title" id="feedbackModalLabel">
                                            <i class="fas fa-comment-dots"></i> Feedback Form
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>

                                    @if ($feedback_exists)
                                        <!-- Read-only view for submitted feedback -->
                                        <div class="modal-body">
                                            <div class="alert alert-success">
                                                <i class="fas fa-check-circle"></i> Your feedback has already been submitted. Below are your responses:
                                            </div>

                                            <!-- Show status -->
                                            <div class="mb-4 p-3 border rounded">
                                                <h6 class="question-text font-weight-bold text-primary">
                                                    Status
                                                </h6>
                                                <div class="mt-2">
                                                    <span class="badge {{ $submitted_feedback->dead ? 'badge-secondary' : 'badge-success' }} p-2">
                                                        {{ $submitted_feedback->dead ? 'Deceased' : 'Alive' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Only show questions if status is alive -->
                                            @if (!$submitted_feedback->dead)
                                                @foreach ($questions as $question_id => $items)
                                                    <div class="mb-4 p-3 border rounded">
                                                        <h6 class="question-text font-weight-bold text-primary" data-question-id="{{ $question_id }}">
                                                            {{ $items[0]->question_name }}
                                                        </h6>
                                                        @php
                                                            $answer_column = 'A' . (array_search($question_id, array_keys($questions->toArray())) + 1);
                                                            $selected_answer_id = $submitted_feedback->$answer_column;
                                                            $selected_answer = DB::table('hc_answers')
                                                                ->where('id', $selected_answer_id)
                                                                ->value('name');
                                                        @endphp
                                                        <div class="mt-2">
                                                            <span class="badge badge-success p-2 answer-text" data-answer-id="{{ $selected_answer_id }}">
                                                                {{ $selected_answer ?? 'No answer selected' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                            <!-- Display Remarks if exists -->
                                            @if ($submitted_feedback->remarks)
                                                <div class="mb-4 p-3 border rounded">
                                                    <h6 class="question-text font-weight-bold text-primary" data-question-id="remarks">
                                                        Additional Remarks
                                                    </h6>
                                                    <div class="mt-2 p-3 bg-light rounded">
                                                        <p class="mb-0 text-dark" style="font-style: normal;">{{ $submitted_feedback->remarks }}</p>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="text-center mt-4">
                                                <button type="button" class="btn btn-info translate-btn" data-lang="ur">
                                                    <i class="fas fa-language"></i> Translate to Urdu
                                                </button>
                                                <button type="button" class="btn btn-info translate-btn" data-lang="en" style="display: none;">
                                                    <i class="fas fa-language"></i> Translate to English
                                                </button>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                <i class="fas fa-times"></i> Close
                                            </button>
                                        </div>
                                    @else
                                        <!-- Feedback submission form -->
                                        <form action="{{ route('feedback.store') }}" method="POST" id="feedbackForm">
                                            @csrf
                                            <input type="hidden" name="pwdpinfo_id" value="{{ $pwdpinfo ? $pwdpinfo->id : '' }}">

                                            <div class="modal-body">
                                                @if (session('error'))
                                                    <div class="alert alert-danger">
                                                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                                                    </div>
                                                @endif

                                                @if (session('success'))
                                                    <div class="alert alert-success">
                                                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                                                    </div>
                                                @endif

                                                <div class="alert alert-info">
                                                    <i class="fas fa-info-circle"></i> Please provide your valuable feedback to help us improve our services.
                                                </div>

                                                <!-- Status Section -->
                                                <div class="mb-4 p-3 border rounded bg-light">
                                                    <h6 class="question-text font-weight-bold text-dark mb-3">
                                                        Are you submitting feedback for a person who is:
                                                    </h6>
                                                    <div class="answers-container">
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="radio" name="status" id="status_alive" value="alive" required>
                                                            <label class="form-check-label ml-2" for="status_alive" style="cursor: pointer;">
                                                                Alive
                                                            </label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="radio" name="status" id="status_dead" value="dead" required>
                                                            <label class="form-check-label ml-2" for="status_dead" style="cursor: pointer;">
                                                                Deceased
                                                            </label>
                                                        </div>
                                                    </div>
                                                    @error('status')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Questions Section (wrap in a div with ID for toggling) -->
                                                <div id="questionsSection">
                                                    <div class="questions-section">
                                                        @foreach ($questions as $question_id => $items)
                                                            <div class="mb-4 p-3 border rounded bg-light">
                                                                <h6 class="question-text font-weight-bold text-dark mb-3" data-question-id="{{ $question_id }}">
                                                                    {{ $items[0]->question_name }}
                                                                </h6>
                                                                <div class="answers-container">
                                                                    @foreach ($items as $item)
                                                                        @if (!is_null($item->answer_id))
                                                                            <div class="form-check mb-2">
                                                                                <input class="form-check-input" type="radio"
                                                                                       name="answers[{{ $question_id }}]"
                                                                                       id="answer_{{ $item->answer_id }}"
                                                                                       value="{{ $item->answer_id }}">
                                                                                <label class="form-check-label answer-text ml-2"
                                                                                       for="answer_{{ $item->answer_id }}"
                                                                                       data-answer-id="{{ $item->answer_id }}"
                                                                                       style="cursor: pointer;">
                                                                                    {{ $item->answer_name }}
                                                                                </label>
                                                                            </div>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                                @error('answers.' . $question_id)
                                                                    <span class="text-danger small">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <!-- Remarks Section -->
                                                <div class="remarks-section mt-4">
                                                    <div class="p-3 border rounded bg-light">
                                                        <label for="remarks" class="form-label question-text font-weight-bold text-dark" data-question-id="remarks">
                                                            <i class="fas fa-comment"></i> Additional Remarks (Optional)
                                                        </label>
                                                        <textarea class="form-control mt-2" id="remarks" name="remarks"
                                                                  rows="4" placeholder="Enter any additional comments, suggestions, or concerns..."
                                                                  maxlength="1000"></textarea>
                                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                                            <div class="form-text text-muted">
                                                                Maximum 1000 characters
                                                            </div>
                                                            <div class="form-text text-muted" id="remarksCounter">
                                                                0/1000 characters
                                                            </div>
                                                        </div>
                                                        @error('remarks')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Translation Buttons -->
                                                <div class="text-center mt-4">
                                                    <button type="button" class="btn btn-outline-info translate-btn" data-lang="ur">
                                                        <i class="fas fa-language"></i> Translate to Urdu
                                                    </button>
                                                    <button type="button" class="btn btn-outline-info translate-btn" data-lang="en" style="display: none;">
                                                        <i class="fas fa-language"></i> Translate to English
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                    <i class="fas fa-times"></i> Cancel
                                                </button>
                                                <button type="submit" class="btn btn-primary" id="submitFeedback">
                                                    <i class="fas fa-paper-plane"></i> Submit Feedback
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="container pt-5 mb-4">
                            <div class="row mt-n3" id="show">
                                <div class="col">
                                    <button id="SideBar" class="btn btn-primary" type="button">Show Side Bar</button>
                                </div>
                            </div>
                            <div class="row" style="margin-top:-100px;">
                                <div class="col-md-12">
                                    <div>
                                        <div class="progress-meter " style="position: relative;">
                                            <div class="sms_track "></div>
                                            <div class="track "></div>
                                            <div class="res_track "></div>
                                            <div class="res_track2 "></div>
                                            <div>
                                                <ol class="progress-points mb-5 ">
                                                    <style>
                                                        .progress-meter .progress-point.successer:before {
                                                            background-color: green;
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
                                                            <li class="progress-point step-list <?php if ($a == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            } ?>"
                                                                style="left: -10%">
                                                                <div class="progress-step-meta">
                                                                    <div class="step-title ph12 <?php if ($a == 1) {
                                                                        echo 'success';
                                                                    } ?>">PWD
                                                                        <br> Information <br>for Certificate</div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    @else
                                                        <a href="{{ route('user-registration.create') }}" target="blank">
                                                            <li class="progress-point step-contact <?php if ($a == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            } ?>"
                                                                style="left:-10%">
                                                                <div class="progress-step-meta">
                                                                    <div class="step-title ph12 <?php if ($a == 1) {
                                                                        echo 'success';
                                                                    } ?>">PWD
                                                                        <br>Registration</div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    @endif
                                                    <style>
                                                        .succ:after {
                                                            background-color: green;
                                                        }

                                                        .no_succ:after {
                                                            background-color: #259bdb;
                                                        }
                                                    </style>
                                                    <a href="#popup2">
                                                        <div class="sms <?php
                                                        if ($reassessment == '[]') {
                                                            if ($b == 1) {
                                                                echo 'succ';
                                                            } elseif ($b == 0) {
                                                                echo 'no_succ';
                                                            }
                                                        } else {
                                                            if ($dd == 0) {
                                                                if ($b == 1) {
                                                                    echo 'succ';
                                                                } elseif ($b == 0) {
                                                                    echo 'no_succ';
                                                                }
                                                            } else {
                                                                if ($appoint == 1) {
                                                                    echo 'succ';
                                                                } else {
                                                                    echo 'no_succ';
                                                                }
                                                            }
                                                        }
                                                        ?>"></div>
                                                    </a>
                                                    <div id="popup2" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <p class="text-light">{{ $smsText }}</p>
                                                            <p>
                                                                <?php
                                                                try {
                                                                    $txt = htmlspecialchars($smsTxt);
                                                                    $txt = rawurlencode($smsTxt);
                                                                    $context = stream_context_create(['http' => ['timeout' => 3]]);
                                                                    $html = @file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=ur-IN', false, $context);
                                                                    if ($html !== false) {
                                                                        $player = "<audio controls='controls'><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
                                                                        echo $player;
                                                                    }
                                                                } catch (Exception $e) {
                                                                }
                                                                ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="res1"></div>
                                                    <div class="res2"></div>
                                                    <div class="restrack"></div>
                                                    <div class="res1txt ph12 step-title">
                                                        @if ($reassessment == '[]')
                                                            <a href="/reassessmentrequest"
                                                                class="text-white"><span>Request for <br>
                                                                    Re-Assessment</span></a>
                                                        @else
                                                            @if ($d == 1 || $regdep == 'Not Disabled')
                                                                <a href="/reassessmentrequest" class="text-white">Request
                                                                    for <br> Re-Assessment</a>
                                                            @else
                                                                Request for <br> Re-Assessment
                                                            @endif
                                                            <style>
                                                                .res1:after {
                                                                    background-color: green;
                                                                }
                                                            </style>
                                                        @endif
                                                    </div>
                                                    <div class="res2txt ph12 step-title">DD
                                                        @if ($reassessment == '[]')
                                                        @else
                                                            @if ($dd == 1)
                                                                <style>
                                                                    .res2:after {
                                                                        background-color: green;
                                                                    }
                                                                </style>
                                                            @elseif ($dd == 0)
                                                                <style>
                                                                    .res2:after {
                                                                        background-color: red;
                                                                    }
                                                                </style>
                                                            @endif
                                                        @endif
                                                    </div>
                                                    <li class="progress-point step-offer <?php
                                                    if ($reassessment == '[]') {
                                                        if ($b == 1) {
                                                            echo 'successer';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($dd == 0) {
                                                            if ($b == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        } else {
                                                            if ($appoint == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:12%">
                                                        <div class="progress-step-meta">
                                                            <div
                                                                class="step-title ph12 <?php
                                                                if($reassessment == '[]') {
                                                                    if ($b == 1) { echo 'success'; ?>
                                                                        ">
                                                                <a style="color: white" href=""
                                                                    target="blank">Appointment<br> Book </a>
                                                                <p class="sms_mobile" style="height: 30px; width:30px;">
                                                                    <span><a href="#popup2"><img
                                                                                src="images/track/sms.png"
                                                                                style="width: 30px; height:30px;"
                                                                                alt=""></a></span></p>
                                                                <?php } else { echo 'no_success'; ?>
                                                                "><a style="color: white"
                                                                    href="{{ route('user-registration.index') }}"
                                                                    target="blank">Appointment<br> Book </a>
                                                                <p class="sms_mobile" style="height: 30px; width:30px;">
                                                                    <span><a href="#popup2"><img
                                                                                src="images/track/sms.png"
                                                                                style="width: 30px; height:30px;"
                                                                                alt=""></a></span></p>
                                                                <?php }
                                                                } else {
                                                                    if ($appoint == 1) { echo 'success'; ?>
                                                                "><a style="color: white" href="">Appointment<br>
                                                                    Book </a>
                                                                <p class="sms_mobile" style="height: 30px; width:30px;">
                                                                    <span><a href="#popup2"><img
                                                                                src="images/track/sms.png"
                                                                                style="width: 30px; height:30px;"
                                                                                alt=""></a></span></p>
                                                                <?php } else { echo 'no_success'; ?>
                                                                "><a style="color: white" href="<?php if ($dd == 0) {
                                                                } elseif ($dd == 1) {
                                                                    echo '/reassessappoint';
                                                                } ?>"
                                                                    target="blank">Appointment<br> Book </a>
                                                                <p class="sms_mobile" style="height: 30px; width:30px;">
                                                                    <span><a href="#popup2"><img
                                                                                src="images/track/sms.png"
                                                                                style="width: 30px; height:30px;"
                                                                                alt=""></a></span></p>
                                                                <?php }
                                                                } ?>
                                                                <style>
                                                                    .succ:after {
                                                                        background-color: green;
                                                                    }

                                                                    .no_succ:after {
                                                                        background-color: ;
                                                                    }
                                                                </style>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-4 <?php
                                                    if ($reassessment == '[]') {
                                                        if ($c == 1 || $sms3 == 1) {
                                                            echo 'successer';
                                                        } elseif ($assessmentnotdis == 1) {
                                                            echo 'danger';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($dd == 0) {
                                                            if ($c == 1 || $sms3 == 1) {
                                                                echo 'successer';
                                                            } elseif ($assessmentnotdis == 1) {
                                                                echo 'danger';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        } else {
                                                            if ($dist == 'Not Disabled' && $mso == 1) {
                                                                echo 'danger';
                                                            } elseif ($mso == 1 || $sms3 == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:24%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($c == 1) {
                                                                echo 'success';
                                                            } ?>">Medical<br>
                                                                Assessment</div>
                                                        </div>
                                                    </li>
                                                    <style>
                                                        .progress-meter .progress-point.danger:before {
                                                            background-color: red;
                                                        }
                                                    </style>
                                                    @if ($reassessment == '[]')
                                                        @if ($assessmentnotdis == 1)
                                                            <p
                                                                style="top:-50px; left:215px; position:absolute; font-size:10px;">
                                                                <strong><a href="/notdisabled"
                                                                        style=" overflow-anchor: none; color:red;">Not
                                                                        Disabled</a></strong></p>
                                                        @endif
                                                        @if ($pcrdpno != null)
                                                            <p
                                                                style="top:-35px; left:215px; position:absolute; font-size:10px; color:white;">
                                                                <strong>{{ $pcrdpno }}</strong></p>
                                                        @endif
                                                    @else
                                                        @if ($dist != 'Disabled')
                                                            <p
                                                                style="top:-35px; left:215px; position:absolute; font-size:10px;">
                                                                <strong><a href="/notdisabled"
                                                                        style=" overflow-anchor: none; color:red;">Not
                                                                        Disabled</a></strong></p>
                                                        @endif
                                                    @endif
                                                    <a href="#popup3">
                                                        <div class="sms3 <?php if ($sms3 == 1) {
                                                            echo 'succ';
                                                        } elseif ($sms3 == 0) {
                                                            echo 'no_succ';
                                                        } ?>"
                                                            style="<?php if ($sms3 == 0) {
                                                                echo 'display: none;';
                                                            } ?>">
                                                            <div class="sms3_track"></div>
                                                        </div>
                                                    </a>
                                                    <div class="sms4 <?php if ($sms4 == 1) {
                                                        echo 'succ';
                                                    } elseif ($sms4 == 0) {
                                                        echo 'no_succ';
                                                    } ?>" style="<?php if ($sms4 == 0) {
                                                        echo 'display: none;';
                                                    } ?>">
                                                        <div class="sms4_track"></div>
                                                    </div>
                                                    <div class="sms4_txt " style="<?php if ($sms4 == 0) {
                                                        echo 'display: none;';
                                                    } ?>"></div>
                                                    <div id="popup3" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <p class="text-light">آپ کی میڈ یکل رپوٹ مزید معائنہ کے لیے
                                                                ایکسپرٹ کے پینل کو بھیجی جا رہی ہے، انتظار فرمائیں</p>
                                                            <?php
                                                            $report = 'آپ کی میڈیکل رپوٹ مزید معائنہ کے لیے ایکسپرٹ کے پینل کو بھیجی جا رہی ہے، انتظار فرمائیں';
                                                            $text = htmlspecialchars($report, ENT_QUOTES, 'UTF-8');
                                                            $text = rawurlencode($text);
                                                            $url = "https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q={$text}&tl=ur-IN";
                                                            $ch = curl_init();
                                                            curl_setopt($ch, CURLOPT_URL, $url);
                                                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                                                            curl_setopt($ch, CURLOPT_HTTPHEADER, ['User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.3']);
                                                            $audio = curl_exec($ch);
                                                            if (curl_errno($ch)) {
                                                                echo 'Error:' . curl_error($ch);
                                                                curl_close($ch);
                                                                exit();
                                                            }
                                                            curl_close($ch);
                                                            $audioBase64 = base64_encode($audio);
                                                            $play = "<audio controls='controls'><source src='data:audio/mpeg;base64,{$audioBase64}'></audio>";
                                                            echo $play;
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <li class="progress-point step-5 <?php
                                                    if ($reassessment == '[]') {
                                                        if ($e == 'Yes') {
                                                            echo 'successer';
                                                        } elseif ($e == 'SNo') {
                                                            echo 'rejected';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($dd == 0) {
                                                            if ($e == 'Yes') {
                                                                echo 'successer';
                                                            } elseif ($e == 'SNo') {
                                                                echo 'rejected';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        } else {
                                                            if ($msso == 'Yes') {
                                                                echo 'successer';
                                                            } elseif ($msso == 'No') {
                                                                echo 'danger';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:36%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($e == 'Yes') {
                                                                echo 'success';
                                                            } ?>">MSO
                                                                <br>Verification</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-6 <?php
                                                    if ($reassessment == '[]') {
                                                        if ($f == 1) {
                                                            echo 'successer';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($dd == 0) {
                                                            if ($f == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        } else {
                                                            if ($tevta == 'Yes') {
                                                                echo 'successer';
                                                            } elseif ($tevta == 'No') {
                                                                echo 'danger';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:48%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($f == 1) {
                                                                echo 'success';
                                                            } ?>">TEVTA
                                                                <br>(Training)<br>Recommendation</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-7 <?php
                                                    if ($reassessment == '[]') {
                                                        if ($g == 1) {
                                                            echo 'successer';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($labor == 'Yes') {
                                                            echo 'successer';
                                                        } elseif ($labor == 'No') {
                                                            echo 'danger';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:60%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($g == 1) {
                                                                echo 'success';
                                                            } ?>">Labor's
                                                                <br>(Job) <br>Recommendation</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-8 <?php
                                                    if ($reassessment == '[]') {
                                                        if ($h == 1) {
                                                            echo 'successer';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($dd == 0) {
                                                            if ($h == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        } else {
                                                            if ($ms == 'Yes') {
                                                                echo 'successer';
                                                            } elseif ($ms == 'No') {
                                                                echo 'danger';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:72%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($h == 1) {
                                                                echo 'success';
                                                            } ?>">
                                                                MS<br>Approval</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point mb-5 step-9 <?php
                                                    if ($reassessment == '[]') {
                                                        if ($all == 1) {
                                                            echo 'successer';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($dd == 0) {
                                                            if ($all == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        } else {
                                                            if ($ddv == 1) {
                                                                echo 'successer';
                                                            } elseif ($ddv == '0') {
                                                                echo 'danger';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:84%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($all == 1) {
                                                                echo 'success';
                                                            } ?>">
                                                                <a style="color: white"
                                                                    href="{{ route('assessmentreport.index') }}"
                                                                    target="blank">Deputy Director<br>Issuance of <br>
                                                                    Certificate</a>
                                                                <p class="sms2_mobile"
                                                                    style="height: 30px; width:30px; border-radius:100% background-color:green;">
                                                                    <a href="#popup1"><span><img
                                                                                src="images/track/sms.png"
                                                                                style="width: 30px; height:30px;"
                                                                                alt=""></span></a>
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
                                                        <div class="sms2 <?php
                                                        if ($reassessment == '[]') {
                                                            if ($all == 1) {
                                                                echo 'succ';
                                                            } elseif ($all == 0) {
                                                                echo 'no_succ';
                                                            }
                                                        } else {
                                                            if ($dd == 0) {
                                                                if ($all == 1) {
                                                                    echo 'succ';
                                                                } elseif ($all == 0) {
                                                                    echo 'no_succ';
                                                                }
                                                            } else {
                                                                if ($ddv == 1) {
                                                                    echo 'succ';
                                                                } elseif ($ddv == 0) {
                                                                    echo 'no_succ';
                                                                }
                                                            }
                                                        }
                                                        ?>">
                                                            <div class="sms2_track"></div>
                                                        </div>
                                                    </a>
                                                    <div id="popup1" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <p class="text-light">{{ $regnText }}</p>
                                                            <?php
                                                            $text = htmlspecialchars($regnText, ENT_QUOTES, 'UTF-8');
                                                            $text = rawurlencode($text);
                                                            $url = "https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q={$text}&tl=ur-IN";
                                                            $ch = curl_init();
                                                            curl_setopt($ch, CURLOPT_URL, $url);
                                                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                                                            curl_setopt($ch, CURLOPT_HTTPHEADER, ['User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.3']);
                                                            $audio = curl_exec($ch);
                                                            if (curl_errno($ch)) {
                                                                echo 'Error:' . curl_error($ch);
                                                                curl_close($ch);
                                                                exit();
                                                            }
                                                            curl_close($ch);
                                                            $audioBase64 = base64_encode($audio);
                                                            $play = "<audio controls='controls'><source src='data:audio/mpeg;base64,{$audioBase64}'></audio>";
                                                            echo $play;
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <li class="progress-point step-phone <?php
                                                    if ($reassessment == '[]') {
                                                        if ($d == 1) {
                                                            echo 'successer';
                                                        } else {
                                                            echo 'no_success';
                                                        }
                                                    } else {
                                                        if ($dd == 0) {
                                                            if ($d == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        } else {
                                                            if ($ddv == 1) {
                                                                echo 'successer';
                                                            } else {
                                                                echo 'no_success';
                                                            }
                                                        }
                                                    }
                                                    ?>"
                                                        style="left:96%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($d == 1) {
                                                                echo 'success';
                                                            } else {
                                                                echo 'no_success';
                                                            } ?>">
                                                                <?php
                                                                if ($d == 0) {
                                                                    echo '<a style="color: white" href="/verification" target="blank"><br>Re Assessment <br> Request Generated.<br> Please Wait</a>';
                                                                } elseif ($d == 2) {
                                                                    echo '<a style="color: white" href="/verification" target="blank">View<br>Certificate ';
                                                                } else {
                                                                    echo '<a style="color: white" href="/verification" target="blank">View<br>Certificate ';
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ($reg != null || $dist1 != '')
                                <div class="row pt-5 mb-5" style="margin-top:30px;">
                                    <div class="col-md-12" style="margin-top:130px;">
                                        <div style="position:relative;">
                                            <h6 class="updateinfo">Update Information Tracking:</h6>
                                            <div class="progress-meter mb-5">
                                                <div class="track1"></div>
                                                <ol class="progress-points">
                                                    <style>
                                                        .progress-meter .progress-point.successer:before {
                                                            background-color: green;
                                                        }

                                                        .progress-meter .progress-point.danger:before {
                                                            background-color: red;
                                                        }

                                                        .progress-meter .progress-point:before {
                                                            background-color: #259bdb;
                                                        }
                                                    </style>
                                                    <li class="progress-point step-11 <?php if ($updateinfo == '') {
                                                    } else {
                                                        echo 'successer';
                                                    } ?>"
                                                        style="left:25%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">Update Info <br>Request</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-21 <?php if ($updateinfo == '') {
                                                    } else {
                                                        if ($signal == 1) {
                                                            echo 'successer';
                                                        } elseif ($signal == 2) {
                                                            echo 'danger';
                                                        } else {
                                                        }
                                                    } ?>"
                                                        style="left:40%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">Deputy Director <br> Approval
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <a href=""></a>
                                                    <li class="progress-point step-31 <?php if ($updateinfo == '') {
                                                    } else {
                                                        if ($signal == 1) {
                                                            echo 'successer';
                                                        }
                                                    } ?>"
                                                        style="left:55%">
                                                        <div class="progress-step-meta1">
                                                            <div class="step-title ph12 mt-2">Updated Successfully <br>
                                                                View Certificate</div>
                                                        </div>
                                                    </li>
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="modal hide fade" id="mysuper" tabindex="0" role="dialog"
                            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLongTitle" style="color:green;">SUCCESS!!
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        UPDATE INFORMATION REQUEST HAS BEEN SUBMITTED.
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php $message = Session::get('success'); ?>
                    </section>
                    <div class="box" style="background-color: white">
                        <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                        <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
                        <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    </div>
                </div>
            </body>

            <!-- JavaScript for Feedback Modal -->
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Toggle questions based on alive/dead status
                const statusAlive = document.getElementById('status_alive');
                const statusDead = document.getElementById('status_dead');
                const questionsSection = document.getElementById('questionsSection');
                const questionInputs = document.querySelectorAll('input[name^="answers"]');

                // Initially hide questions
                if (questionsSection) {
                    questionsSection.style.display = 'none';
                }

                // Add event listeners to status radio buttons
                if (statusAlive) {
                    statusAlive.addEventListener('change', function() {
                        if (this.checked && questionsSection) {
                            questionsSection.style.display = 'block';
                            // Make questions required
                            questionInputs.forEach(input => {
                                input.required = true;
                            });
                        }
                    });
                }

                if (statusDead) {
                    statusDead.addEventListener('change', function() {
                        if (this.checked && questionsSection) {
                            questionsSection.style.display = 'none';
                            // Remove required attribute from questions
                            questionInputs.forEach(input => {
                                input.required = false;
                                input.checked = false; // Uncheck any selected answers
                            });
                        }
                    });
                }

                // Character counter for remarks
                const remarksTextarea = document.getElementById('remarks');
                const remarksCounter = document.getElementById('remarksCounter');

                if (remarksTextarea && remarksCounter) {
                    remarksTextarea.addEventListener('input', function() {
                        const length = this.value.length;
                        remarksCounter.textContent = `${length}/1000 characters`;

                        if (length > 900) {
                            remarksCounter.className = 'form-text text-warning';
                        } else if (length > 990) {
                            remarksCounter.className = 'form-text text-danger';
                        } else {
                            remarksCounter.className = 'form-text text-muted';
                        }
                    });
                }

                // Translation functionality
                const translateButtons = document.querySelectorAll('.translate-btn');
                const questions = document.querySelectorAll('.question-text');
                const answers = document.querySelectorAll('.answer-text');
                const originalQuestions = {};
                const originalAnswers = {};
                const originalRemarksLabel = 'Additional Remarks (Optional)';

                // Store original English questions and answers
                questions.forEach(question => {
                    if (question.dataset.questionId !== 'remarks') {
                        originalQuestions[question.dataset.questionId] = question.textContent;
                    }
                });

                answers.forEach(answer => {
                    originalAnswers[answer.dataset.answerId] = answer.textContent;
                });

                // Translation override dictionary for common terms
                const translationOverrides = {
                    'on time': 'بروقت',
                    'excellent': 'شاندار',
                    'good': 'اچھا',
                    'average': 'اوسط',
                    'poor': 'غریب',
                    'very poor': 'بہت غریب'
                };

                translateButtons.forEach(button => {
                    button.addEventListener('click', async function() {
                        const targetLang = this.dataset.lang;
                        const otherButton = document.querySelector(`.translate-btn[data-lang="${targetLang === 'ur' ? 'en' : 'ur'}"]`);

                        // Toggle button visibility
                        this.style.display = 'none';
                        otherButton.style.display = 'inline-block';

                        if (targetLang === 'en') {
                            // Restore original English
                            questions.forEach(question => {
                                if (question.dataset.questionId !== 'remarks') {
                                    question.textContent = originalQuestions[question.dataset.questionId];
                                } else {
                                    question.textContent = originalRemarksLabel;
                                }
                            });
                            answers.forEach(answer => {
                                answer.textContent = originalAnswers[answer.dataset.answerId];
                            });
                        } else {
                            // Translate to Urdu
                            for (const question of questions) {
                                const text = question.textContent;
                                try {
                                    const response = await fetch(
                                        `https://api.mymemory.translated.net/get?q=${encodeURIComponent(text)}&langpair=en|ur`
                                    );
                                    const data = await response.json();
                                    if (data.responseStatus === 200) {
                                        question.textContent = data.responseData.translatedText;
                                    } else {
                                        console.error('Translation error:', data);
                                    }
                                } catch (error) {
                                    console.error('Translation fetch error:', error);
                                }
                            }

                            for (const answer of answers) {
                                const text = answer.textContent;
                                if (text !== 'No answer selected') {
                                    // Check for override first
                                    if (translationOverrides[text.toLowerCase()]) {
                                        answer.textContent = translationOverrides[text.toLowerCase()];
                                    } else {
                                        try {
                                            const response = await fetch(
                                                `https://api.mymemory.translated.net/get?q=${encodeURIComponent(text)}&langpair=en|ur`
                                            );
                                            const data = await response.json();
                                            if (data.responseStatus === 200) {
                                                answer.textContent = data.responseData.translatedText;
                                            } else {
                                                console.error('Answer translation error:', data);
                                            }
                                        } catch (error) {
                                            console.error('Answer translation fetch error:', error);
                                        }
                                    }
                                }
                            }
                        }
                    });
                });

                // Form validation
                const feedbackForm = document.getElementById('feedbackForm');
                if (feedbackForm) {
                    feedbackForm.addEventListener('submit', function(event) {
                        const statusSelected = document.querySelector('input[name="status"]:checked');
                        if (!statusSelected) {
                            event.preventDefault();
                            alert('Please select whether the person is alive or deceased.');
                            return;
                        }

                        if (statusSelected.value === 'alive') {
                            // Check if all questions are answered when alive is selected
                            const questionGroups = document.querySelectorAll('input[type="radio"][name^="answers"]');
                            const questionIds = new Set();

                            questionGroups.forEach(input => {
                                const name = input.name.match(/answers\[(\d+)\]/)[1];
                                questionIds.add(name);
                            });

                            let allAnswered = true;
                            questionIds.forEach(id => {
                                const checked = document.querySelector(`input[name="answers[${id}]"]:checked`);
                                if (!checked) {
                                    allAnswered = false;
                                    const questionElement = document.querySelector(`.question-text[data-question-id="${id}"]`);
                                    if (questionElement) {
                                        questionElement.parentElement.style.border = '2px solid #dc3545';
                                    }
                                }
                            });

                            if (!allAnswered) {
                                event.preventDefault();
                                alert('Please answer all questions before submitting.');
                            }
                        }
                    });
                }

                // Reset border colors when user interacts with radio buttons
                document.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (this.name.startsWith('answers')) {
                            const questionId = this.name.match(/answers\[(\d+)\]/)[1];
                            const questionElement = document.querySelector(`.question-text[data-question-id="${questionId}"]`);
                            if (questionElement) {
                                questionElement.parentElement.style.border = '1px solid #dee2e6';
                            }
                        }
                    });
                });
            });

            // Existing scripts for sidebar and other functionality
            $(document).ready(function() {
                var success = '<?php echo $message; ?>';
                console.log(success, 'some thing is me');
                if (success == 'true') {
                    $('#mysuper').modal('show');
                } else {
                    $('#mysuper').modal('hide');
                }
            });

            const sidebar = document.getElementById('sidebar');
            const SideBar = document.getElementById('SideBar');
            const cancel = document.getElementById('cancel');
            SideBar.addEventListener("click", myFunction);

            function myFunction() {
                console.log('clicked');
                sidebar.classList.remove('hide');
                sidebar.classList.add('show');
            }
            cancel.addEventListener('click', abc);

            function abc() {
                console.log('cancel button is clicked');
                sidebar.classList.remove('show');
                sidebar.classList.add('hide');
            }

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
                        e(this).parent().fadeOut();
                    });
                }
                e(".dropdown-toggle").click(function() {
                    var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
                    e(".button-dropdown .dropdown-menu").hide();
                    e(".button-dropdown .dropdown-toggle").removeClass("active");
                    if (t) {
                        e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(
                            ".button-dropdown").children(".dropdown-toggle").addClass("active");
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
                });
            });
            </script>
        @endsection
</x-app-layout>
