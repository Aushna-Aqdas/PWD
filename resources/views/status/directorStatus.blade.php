<x-app-layout>

    <x-slot name="header">

        @section('content')

            <head>

                <meta charset="UTF-8" />
                <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
                    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm"
                    crossorigin="anonymous">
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
                            /* margin-top: 200px; */
                            margin-left: 20px;
                        }

                        /* =========== */
                        .progress-meter .progress-points {
                            position: relative;
                            margin: -65px 0 0;
                            padding: auto;
                            list-style: none;
                        }

                        .progress-meter .progress-point.step-contact:before {
                            content: "\f234" !important;
                        }

                        .progress-meter .progress-point.step-offer:before {
                            content: "\f040" !important;
                        }

                        .progress-meter .progress-point.step-configure:before {
                            content: "\f085" !important;
                        }

                        .progress-meter .progress-point.step-phone:before {
                            content: "\f0f0 " !important;
                        }

                        .progress-meter .progress-point.step-4:before {
                            content: "\f0fa" !important;
                        }

                        .progress-meter .progress-point.step-5:before {
                            content: "\f016" !important;
                        }

                        .progress-meter .progress-point.step-6:before {
                            content: "\f09d" !important;
                        }

                        .progress-meter .progress-point.step-7:before {
                            content: "\f14b" !important;
                        }

                        .progress-meter .progress-point.step-8:before {
                            content: "\f080" !important;
                        }

                        .progress-meter .progress-point.step-9:before {
                            content: "\f044" !important;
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
                            font-weight: 700;
                            color: white;
                        }

                        .ph12 {
                            font-size: 13px;
                            line-height: 150%;
                            font-family: 'museo500', Verdana, sans-serif;
                            margin: 0 0 6px 0;
                        }

                        /* icon numbers */
                        ol.progress-points {
                            list-style: none;
                            counter-reset: numList;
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

                            /* ====imp===== */
                            .progress-meter .track {
                            }

                            /* ======== */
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
                                height: 800px;
                                margin-left: 0px;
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
                                font-size: 12px;
                            }

                        }

                        @media screen and (min-width: 1200px) {

                            /* icon text */
                            .ph12 {
                                font-size: 12px;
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
                                            <div class="track "></div>
                                            <div>
                                                <ol class="progress-points mb-5 ">
                                                    <style>
                                                        .progress-meter .successer::before {
                                                            background-color: green;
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
                                                    </style>

                                                    <li class="progress-point step-contact  <?php if ($a == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>"
                                                        style="left:0%">
                                                        <a href="{{ route('status.registered') }}">
                                                            <span id="fir_hide" class="fir">
                                                                {{ $in }}
                                                            </span>
                                                        </a>

                                                        <div class="progress-step-meta ">
                                                            <div class="step-title ph12 <?php if ($a == 1) {
                                                                echo 'success';
                                                            } ?>"
                                                                style="margin-top:-20px;">
                                                                <a href="{{ route('status.registered') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $in }}</span>
                                                                </a>
                                                                <br>
                                                                PWDs <br>Registration
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-offer <?php if ($b == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>"
                                                        style="left:12%">
                                                        <a href="{{ route('status.bookapp') }}">
                                                            <span id="fir_hide" class="fir">{{ $appoint }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($b == 1) {
                                                                echo 'success';
                                                            }
                                                            ?>"
                                                                style="margin-top:-20px;">
                                                                <a href="{{ route('status.bookapp') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $appoint }}</span>
                                                                </a>
                                                                <br>
                                                                Book<br> Appointment
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-phone <?php if ($d == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>"
                                                        style="left:24%">
                                                        <a href="{{ route('status.docass') }}">
                                                            <span id="fir_hide" class="fir">{{ $assessment }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 <?php if ($d == 1) {
                                                                echo 'success';
                                                            }
                                                            ?>"
                                                                style="margin-top:-20px;">
                                                                <a href="{{ route('status.docass') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $assessment }}</span>
                                                                </a>
                                                                <br>
                                                                Doctor's <br>Assessment
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-4 <?php if ($c == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>" style="left:36%">
                                                        <a href="{{ route('status.medass') }}">
                                                            <span id="fir_hide" class="fir">{{ $doc }}</span>
                                                        </a>
                                                        <div class="progress-step-meta ">

                                                            <div
                                                                class="step-title ph12 <?php if ($c == 1) {
                                                                    echo 'success';
                                                                }
                                                                ?>"style="margin-top:-20px;">
                                                                <a href="{{ route('status.medass') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $doc }}</span>
                                                                </a>
                                                                <br>
                                                                Medical<br> Assessment
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-5 <?php if ($e == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>" style="left:48%">
                                                        <a href="{{ route('status.mso') }}">
                                                            <span id="fir_hide" class="fir">{{ $sw }}</span>
                                                        </a>

                                                        <div class="progress-step-meta">
                                                            <div
                                                                class="step-title ph12 <?php if ($e == 1) {
                                                                    echo 'success';
                                                                }
                                                                ?>"style="margin-top:-20px;">
                                                                <a href="{{ route('status.mso') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $sw }}</span>
                                                                </a>
                                                                <br>
                                                                MSO <br>Verification
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-6 <?php if ($f == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>" style="left:60%">
                                                        <a href="{{ route('status.tevta') }}">
                                                            <span id="fir_hide" class="fir">{{ $tech }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div
                                                                class="step-title ph12 <?php if ($f == 1) {
                                                                    echo 'success';
                                                                }
                                                                ?>"style="margin-top:-20px;">
                                                                <a href="{{ route('status.tevta') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $tech }}</span>
                                                                </a>
                                                                <br>
                                                                TEVTA<br> Assessment
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-7 <?php if ($g == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>" style="left:72%">
                                                        <a href="{{ route('status.labor') }}">
                                                            <span id="fir_hide" class="fir">{{ $vocation }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div
                                                                class="step-title ph12 <?php if ($g == 1) {
                                                                    echo 'success';
                                                                }
                                                                ?>"style="margin-top:-20px;">
                                                                <a href="{{ route('status.labor') }}">
                                                                    <span id="fi"
                                                                        class="fi">{{ $vocation }}</span>
                                                                </a>
                                                                <br>
                                                                Labor's<br> Assessment
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-8 <?php if ($h == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>"
                                                        style="left:84%">
                                                        <a href="{{ route('status.approval') }}">
                                                            <span id="fir_hide"
                                                                class="fir">{{ $cmd }}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div
                                                                class="step-title ph12 <?php if ($h == 1) {
                                                                    echo 'success';
                                                                }
                                                                ?>"style="margin-top:-20px;">
                                                                <a href="{{ route('status.approval') }}">

                                                                    <span id="fi"
                                                                        class="fi">{{ $cmd }}</span>
                                                                </a>
                                                                <br>

                                                                MS<br> Approval
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point mb-5 step-9 <?php if ($all == 1) {
                                                        echo 'successer';
                                                    }
                                                    ?>"
                                                        style="left:96% ">
                                                        <a href="{{ route('status.ddCertificate') }}">
                                                            <span id="fir_hide"
                                                                class="fir">{{ $regn }}</span>
                                                        </a>

                                                        <div class="progress-step-meta">
                                                            <div
                                                                class="step-title ph12 <?php if ($all == 1) {
                                                                    echo 'success';
                                                                }
                                                                ?>"style="margin-top:-20px;">
                                                                <a href="{{ route('status.ddCertificate') }}"><span
                                                                        id="fi"
                                                                        class="fi">{{ $regn }}</span></a>
                                                                <br>
                                                                Deputy Director<br> Issuance of <br> Certificate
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
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
        @endsection
</x-app-layout>
