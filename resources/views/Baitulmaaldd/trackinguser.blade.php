

   <!-- zakat -->

  <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            @if ($message = Session::get('status'))
                <div class="card alert ">
                    <div class="card-body" style="text-align:right;">
                        <button type="button" class="close" data-dismiss="alert" style="margin-top:-30px;margin-right:-20px;">×</button>
                        <strong  style="font-family: 'Jameel Noori', serif;color:black;">{{ $message }}</strong>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-3"></div>
    </div>


    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            @if ($comment = Session::get('bmstatus'))
                <div class="card alert ">
                    <div class="card-body" style="text-align:right;">
                        <button type="button" class="close" data-dismiss="alert" style="margin-top:-30px;margin-right:-20px;">×</button>
                        <strong  style="font-family: 'Jameel Noori', serif;color:black;">{{ $comment }}</strong>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-3"></div>
    </div>
    <!-- <div class="container mt-4">
                <div class="card mb-4">
                    <div class= "card-body"> -->
<!--  -->
    <div class="row">
<div class="col-md-2 pt-3">
    <a href="/dddashboard1" style=""><button class="btn ml-3" id="back" style="background:green;color:white;padding:5px;">Back</button></a>

</div>
        <div class="col-md-10 text-center">
            <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text" style="color:#fff">Tracking Of Application</h2>
        </div>
        <div class="col-md-12">
            @foreach ($regform as $k => $v)
                @if ($v->ddverify == 'No')
                    <div class="alert">
                        <p style="text-align:center;">DD Remarks &nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;<span
                                style="color:red;">{{ $v->ddremarks }}</span></p>
                    </div>
                @elseif($v->deoverify == 'No')
                    <div class="alert">
                        <p style="text-align:center;">Member Remarks &nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;<span
                                style="color:red;">{{ $v->deoremarks }}</span></p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <!------->
    <!-- <div class="row">
                        <div class="col-lg-12 margin-tb">
                           
                            <div class="pull-right">
                                <a class="btn btn-primary" href=""> Back</a>
                            </div>
                        </div>
                    </div> -->


    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <title>Bait-ul-Maal</title>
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
          <style>
            .bd-bg {
                          /* font-family: 'Nunito', sans-serif; */
                         
                          background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url("https://bm.punjab.gov.pk/images/track/abc1.png");
                          /* background-repeat: no-repeat, repeat; */
                          background-size: cover;
                          /* height: 50vh; */
                         /* Resize the background image to cover the entire container */  
                      }
          
          </style>
    </head>



    <body class="bd-bg">
        <!--  <div class="flex-1 h-full min-h-screen" style="background-color:rgba(88,134, 57, 0.6);"> -->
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
                background: #fff;
                margin-left: -20px;
                top: 50px;
            }

            /* ================= */

            .sms2:after {
                background: url("https://bm.punjab.gov.pk/images/track/sms1.png") no-repeat 0 0;
                background-size: 86%;
                padding-left: 13px;
                padding-top: 9px;
                background-origin: content-box, padding-box;
                content: '';
                position: absolute;
                top: -100px;
                left: 580px;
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
                left: 955px;
            }

            .progress-meter .sms_track2 {
                position: absolute;
                width: 2px;
                height: 60px;
                left: 964px;
                background: #fff;
                top: 200px;
                margin-left: -192px;
            }

            .progress-meter .sms_track {
                position: relative;
                width: 2px;
                height: 60px;
                left: 45px;
                top: 50px;
                background: #fff;
                margin-left: 20px;
            }

            .sms:after {
                background: url("https://bm.punjab.gov.pk/images/track/sms1.png") no-repeat 0 0;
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
                    left: 630px;
                }
            }

            @media (max-width: 1279px) and (min-width: 1024px) {
                .progress-meter .sms_track {
                    height: 60px;
                    left: 30px;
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
                content: "" !important;
                background: url("https://bm.punjab.gov.pk/images/track/ddd.png") no-repeat 0 0;
                background-size: 90%;
                /* padding-left: 13px;
                                padding-top: 13px; */
                background-origin: content-box, padding-box;
                padding: 10px;
            }

            /* 3 */
            .progress-meter .progress-point.step-configure:before {
                content: "\f085" !important;

            }

            /*field verify*/

            .progress-meter .progress-point.step-3:before {
                content: "" !important;
                background: url("https://bm.punjab.gov.pk/images/track/DD.png") no-repeat 0 0;
                background-size: 90%;
                /* padding-left: 13px;
                                padding-top: 13px; */
                background-origin: content-box, padding-box;
                padding: 10px;

            }

            .progress-meter .progress-point.step-4:before {
                content: "" !important;
                background: url("https://bm.punjab.gov.pk/images/track/cometti.png") no-repeat 0 0;
                background-size: 90%;
                /* padding-left: 13px;
                                padding-top: 13px; */
                background-origin: content-box, padding-box;
                padding: 10px;

            }

            .progress-meter .progress-point.step-5:before {
                /* content:"\f016"!important; */
                content: "";
                background: url("https://bm.punjab.gov.pk/images/track/fd1.png") no-repeat 0 0;
                background-size: 110%;
                /* padding-left: 13px;
                                padding-top: 13px;
                                background-origin: content-box, padding-box; */
                background-origin: content-box, padding-box;
                padding: 10px;
            }

            .progress-meter .progress-point.step-6:before {
                /* content:"\f09d"!important; */
                content: "";
                /* background: url("images/track/TEVTA.png") no-repeat 0 0; */
                background: url("https://bm.punjab.gov.pk/images/track/payment.png") no-repeat 0 0;
                background-size: 100%;
                background-origin: content-box, padding-box;
                padding: 10px;
            }

            .progress-meter .progress-point.step-7:before {
                /* content:"\f14b"!important; */
                content: "";
                background: url("https://bm.punjab.gov.pk/images/track/shipment.png") no-repeat 0 0;
                background-size: 100%;
                /* padding-right: 13px; */
                /* background-size: 60px;
                                            padding: 0px;
                                            background-origin: content-box, padding-box; */
                /* background-origin: content-box, padding-box; */
                background-origin: content-box, padding-box;
                padding: 10px;
            }

            .progress-meter .progress-point.step-8:before {
                /* content:"\f080"!important; */
                /* content: url(images/approval.png)!important; */
                /* display: inline-block; */
                content: "";
                background: url("https://bm.punjab.gov.pk/images/track/ms-approval.png") no-repeat 0 0;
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
                background: url("https://bm.punjab.gov.pk/images/track/dd.png") no-repeat 0 0;
                background-size: 80%;
                padding-left: 9px;
                padding-top: 9px;
                background-origin: content-box, padding-box;
            }

            .progress-meter .progress-point.step-phone:before {
                /* content:"\f0f0 "!important; */
                content: "";
                background: url("https://bm.punjab.gov.pk/images/track/view_certificate.png") no-repeat 0 0;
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
                font-size: 16px !important;
                line-height: 150%;
                font-family: 'Jameel Noori Nastaleeq Regular', sans-serif;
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
        </style>
      

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css">
        <section class="" style="height: 70vh;">
            <div class="container pt-8 mb-4">

                <div class="row">
                    <div class="col-md-12">
                        <div>

                            <div class="progress-meter ">

                                {{-- progress line --}}
                                <div class="sms_track "></div>
                                <div class="track "></div>
                                <div class="sms_track2"></div>
                                <div>
                                    <ol class="progress-points mb-5 ">
                                        <style>
                                            .progress-meter.successer::before {
                                                /* background-color: green; */
                                                /* background-image: url("images/approval.png") no-repeat 0 0; */
                                                /* background-image: url('images/checked.png'); */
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
                                        </style>
                                        <!-- BM Applicant---->

                                        <?php
                                        if($a == 1){
                                        ?>
                                        <style>
                                            .progress-meter .progress-point.step-contact:before {
                                                content: "\f06e" !important;
                                            }
                                        </style>



                                        <a>
                                            <li class="progress-point step-contact  
                                              <?php
                                              if ($a == 1) {
                                                  echo 'successer';
                                              } else {
                                                  echo 'no_success';
                                              }
                                              ?>"
                                                style="left:-8%">
                                                <div class="progress-step-meta">
                                                    <div class="step-title ph12 <?php if ($a == 1) {
                                                        echo 'success';
                                                    }
                                                    ?>">جمع کردہ درخواست
                                                    </div>
                                                </div>
                                            </li>
                                        </a>


                                            <?php    
                                        }else{
                                        ?>
                                            <a href="{{ route('regform') }}">
                                                <li class="progress-point step-contact" style="left:-8%">
                                                    <div class="progress-step-meta">
                                                        <div class="step-title ph12">درخواست کا
                                                            <br>اندراج
                                                        </div>
                                                    </div>
                                                </li>
                                            </a>

                                            <?php
                                        }
                                            ?>
                                            <style>
                                                .succ:after {
                                                    background-color: green;
                                                }

                                                .no_succ:after {
                                                    background-color: #259bdb;
                                                }
                                            </style>
                                            <a href="#popup2">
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
                                            </a>
                                            <!--popup2-->
                                            <div id="popup2" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close"></a>
                                                    <p></p>
                                                </div>
                                            </div>



                                            <!-- pwd end -->
                                            <!--DD start -->
                                            <li class="progress-point step-offer <?php

                                            if ($b == 1) {
                                                echo 'successer';
                                            }
                                            else {
                                                echo 'no_success ';
                                                foreach($regform as $value){
                                                    if($value->ddverify == 'No'){
                                                        echo 'no_verify';
                                                    }
                                                }
                                            }
                                            ?>" style="left:15%">
                                                <div class="progress-step-meta">
                                                    <div class="step-title ph12 <?php if ($b == 1) {
                                                        echo 'success';
                                                    }
                                                    ?>">چیئرمین/سیکرٹری<br>
                                                        اجازت برائے ضلعی تصدیق

                                                        <style>
                                                            .succ:after {
                                                                background-color: green;
                                                            }

                                                            .no_succ:after {
                                                                background-color: #259bdb;
                                                            }

                                                            .no_verify:before {
                                                                background-color: red !important;
                                                            }
                                                        </style>
                                                    </div>
                                                </div>
                                            </li>


                                            <!--field member start -->
                                            <li class="progress-point step-3 
                                                                <?php
                                                                if ($c == '1') {
                                                                    echo 'successer';
                                                                }
                                                                 else {
                                                                    echo 'no_success';
                                                                }
                                                                ?>
                                                             "
                                                style="left:35%">
                                                <div class="progress-step-meta ">

                                                    <div class="step-title ph12 <?php if ($c == 1) {
                                                        echo 'success';
                                                    }
                                                    ?>">ضلعی تصدیق

                                                </div>
                                                </div>
                                            </li>


                                            <!--dd start -->
                                            <li class="progress-point step-4 
                                                                <?php
                                                                if ($c == '1') {
                                                                    echo 'successer';
                                                                } else {
                                                                    echo 'no_success';
                                                                }
                                                                ?>
                                                             "
                                                style="left:55%">
                                                <div class="progress-step-meta ">

                                                    <div class="step-title ph12 <?php if ($c == 1) {
                                                        echo 'success';
                                                    }
                                                    ?>">کمیٹی کی کاروائی</div>
                                                </div>
                                            </li>


                                            <!--------------- before payment sms --------->
                                            <style>
                                                .succ:after {
                                                    background-color: green;
                                                }

                                                .no_succ:after {
                                                    background-color: #259bdb;
                                                }
                                            </style>
                                            <a href="#popup2">
                                                <div
                                                    class="sms2 
                                                            <?php
                                                            if ($c == 1) {
                                                                echo 'succ';
                                                            } elseif ($c == 0) {
                                                                echo 'no_succ';
                                                            }
                                                            ?>">
                                                </div>
                                            </a>
                                            <!--------- before payment sms end ----------------->


                                            <li class="progress-point step-5 <?php
                                            if ($d == 1) {
                                                echo 'successer';
                                            } else {
                                                echo 'no_success';
                                            }
                                            ?>" style="left:75%">
                                                <div class="progress-step-meta">
                                                    <div class="step-title ph12 <?php if ($d == 1) {
                                                        echo 'success';
                                                    }
                                                    ?>">رقوم کی
                                                        تقسیم
                                                    </div>
                                                </div>
                                            </li>


                                            <li class="progress-point step-6
                                         <?php
                                         if ($e == 1) {
                                             echo 'successer';
                                         } else {
                                             echo 'no_success';
                                         }
                                         ?>"
                                                style="left:95%">
                                                <div class="progress-step-meta">
                                                    <div
                                                        class="step-title ph12 
                                                <?php if ($e == 1) {
                                                    echo 'success';
                                                }
                                                ?>">
                                                        ادائیگی
                                                        <br>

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


        </section>
        <!-- </div>
                                    </div> -->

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


