<x-app-layout>

    <x-slot name="header">
        @section('content')

            <head>

                <meta charset="UTF-8" />
                <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
                <script src="{{asset('js/jquery.slim.min.js')}}"></script>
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
            </head>

            <body>
                <div class="flex-1 h-full min-h-screen" style="background-color: #259bdb;">
                    <style>
                        /* footer */
                        .box {
                        direction: rtl;
                        display: flex;
                        justify-content: center;
                        }
                        /* end footer */
                        
                        .progress-meter {
                            width: 80%;
                            margin: 150px auto 0 auto;
                        }
                        .progress-meter .track {
                            position: relative;
                            height: 2px;
                            width: 470px;
                            background: #fff;
                            margin-left: 20px;
                            justify-content: center;
                            top: 50px;
                            left: 300px;
                        }
                        /* =========== */
                        /* circle tracking */
                        .progress-meter .progress-points {
                            position: relative;
                            margin: -15px 0 0;
                            padding: auto;
                            list-style: none;
                        }
                        /* for list */
                        


                        .progress-meter .progress-point.step-1:before {
                            content: "\f0fe" !important;
                        }
                        .progress-meter .progress-point.step-2:before {
                            content: "\f0f0" !important;
                        }
                        .progress-meter .progress-point.step-3:before {
                            content: "\f0fa" !important;
                        }
                        .progress-meter .progress-point.step-4:before {
                            content: "\f0a3" !important;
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
                            /* imp for mobile view */
                            margin-top: 15px;
                            min-height: 100px;
                        }

                        /* display all icon desktop */
                        .progress-meter .progress-point {
                            position: absolute;
                            display: block;
                            /* width: 20%; */
                            /* margin-left: -60px; */
                            text-align: center;
                            cursor: pointer;
                            color: #999;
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
                        /* number on circle */
                        .progress-meter .progress-point:after {
                            counter-increment: numList;
                            content: counter(numList);
                            position: absolute;
                            top: -20px;
                            right: 0px;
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
                        

                        @media (min-width: 1024px) {
                            .progress-meter {
                                width: auto;
                                /* margin-left: 150px; */
                            }
                        }
                        @media (max-width: 1023px) and (min-width: 961px) {
                            .progress-meter {
                                width: auto;
                                /* margin-left: 160px; */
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
                        @media (max-width: 1200px) and (min-width: 992px) {
                            .progress-meter .track {
                                width: 410px;
                                left: 230px;
                            }
                        }
                        @media (max-width: 991px) and (min-width: 961px) {
                            .progress-meter .track {
                                width: 320px;
                                left: 170px;
                            }
                        }
                        @media (max-width: 619px) and (min-width: 0px) {

                            .progress-meter {
                                /* min-height: 350px; */
                                width: auto;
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
                                height: 350px;
                                left: 12px;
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
                                                    <a href="/nasheman/create">
                                                        <li class="progress-point step-1 
                                                        <?php if ($registered >= 1) {
                                                            echo 'successer';
                                                        }?>
                                                        " style="left:25%">
                                                            <div class="progress-step-meta ">
                                                                <div class="step-title ph12">
                                                                    Registration
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </a>
                                                    <a href="/nasheman/list">
                                                        <li class="progress-point step-2 <?php if ($accepted >= 1) {
                                                            echo 'successer';
                                                        }
                                                        if ($rejected >= 1) {
                                                            echo 'danger';
                                                        }?>" style="left:40%">
                                                            <div class="progress-step-meta">
                                                                <div class="step-title ph12">
                                                                    Approval
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </a>
                                                    <a href="">
                                                        
                                                    </a>
                                                    <li class="progress-point step-3 <?php if ($accepted >= 1) {
                                                        echo 'successer';
                                                    }?>" style="left:55%">
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">MSO
                                                                <br>Verification</div>
                                                        </div>
                                                    </li>
                                                    <a href="/nashemancerti">
                                                        <li class="progress-point step-4 <?php if ($certified >= 1) {
                                                        echo 'successer';
                                                    }?>" style="left:70%">
                                                            <div class="progress-step-meta">
                                                                <div class="step-title ph12">View
                                                                    <br>Certificate</div>
                                                            </div>
                                                        </li>
                                                    </a>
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
        @endsection
</x-app-layout>
