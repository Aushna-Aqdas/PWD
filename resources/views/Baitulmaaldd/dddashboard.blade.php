@extends('frontside.layouts.app')
@section('content')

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
</head>



<body>
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    <div class="flex-1 h-full min-h-screen" style="background-color: #259bdb;width:100%;">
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
                margin-left: -100px;
                width:1020px;
                top: 60px;
            }

            /* ================= */

            .sms2:after {
                background: url("images/track/sms1.png") no-repeat 0 0;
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
                left: 664px;
                background: #fff;
                top: 325px;
                margin-left: -192px;
            }
            .progress-meter .sms_track3 {
                position: absolute;
                width: 2px;
                height: 60px;
                left: 955px;
                background: #fff;
                top: 325px;
                margin-left: -192px;
            }

            .progress-meter .sms_track {
                position: relative;
                width: 2px;
                height: 60px;
                left: -2px;
                top: 120px;
                background: #fff;
                margin-left: 20px;
            }

            .sms:after {
                background: url("images/track/sms1.png") no-repeat 0 0;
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
            @media (max-width:1292px){
                .progress-point.step-contact{
                    left:-5% !important;
                }
                .progress-point.step-3{
                    left:45% !important;
                }
                .progress-point.step-4{
                    left:69% !important;
                }
                .progress-point.step-8{
                    left:90% !important;
                }
                .progress-meter .track{
                    width:760px !important;
                    margin-left:-50px !important;
                }
                .progress-meter .sms_track{
                    left:60px !important;
                }
                .progress-point.step-5{
                    left:7% !important;
                }
                .progress-meter .sms_track2{
                    left:640px !important;
                }
                .progress-point.step-6{
                    left:34% !important;

                }
                .progress-meter .sms_track3{
                  left:830px !important;  
                }
                .progress-point.step-7{
                    left:57% !important;
                }
                

            }
            @media (max-width:1199px){
                .progress-point.step-contact{
                    left:-5% !important;
                }
                .progress-point.step-3{
                    left:45% !important;
                }
                .progress-point.step-4{
                    left:69% !important;
                }
                .progress-point.step-8{
                    left:90% !important;
                }
                .progress-meter .track{
                    width:680px !important;
                    margin-left:-50px !important;
                }
                .progress-meter .sms_track{
                    left:40px !important;
                }
                .progress-point.step-5{
                    left:10% !important;
                }
                .progress-meter .sms_track2{
                    left:580px !important;
                }
                .progress-point.step-6{
                    left:36% !important;

                }
                .progress-meter .sms_track3{
                  left:740px !important;  
                }
                .progress-point.step-7{
                    left:57% !important;
                }
                

            }

            @media (max-width: 1023px){
                .row{
                    margin-left:60px !important;
                }
                .progress-point.step-contact{
                    left:-5% !important;
                }
                .progress-point.step-3{
                    left:45% !important;
                }
                .progress-point.step-4{
                    left:69% !important;
                }
                .progress-point.step-8{
                    left:85% !important;
                }
                .progress-meter .track{
                    width:680px !important;
                    margin-left:-50px !important;
                }
                .progress-meter .sms_track{
                    left:40px !important;
                }
                .progress-point.step-5{
                    left:6% !important;
                }
                .progress-meter .sms_track2{
                    left:620px !important;
                }
                .progress-point.step-6{
                    left:32% !important;

                }
                .progress-meter .sms_track3{
                  left:820px !important;  
                }
                .progress-point.step-7{
                    left:57% !important;
                }
             
            }
            @media (max-width: 991px){
                .row{
                    margin-left:30px !important;
                }
                .progress-point.step-contact{
                    left:-20% !important;
                }
                .progress-point.step-offer{
                    left:10% !important;
                }
                .progress-point.step-3{
                    left:40% !important;
                }
                .progress-point.step-4{
                    left:69% !important;
                }
                .progress-point.step-8{
                    left:95% !important;
                }
                .progress-meter .track{
                    width:650px !important;
                    margin-left:-80px !important;
                }
                .progress-meter .sms_track{
                    left:-50px !important;
                }
                .progress-point.step-5{
                    left:-2% !important;
                }
                .progress-meter .sms_track2{
                    left:510px !important;
                }
                .progress-point.step-6{
                    left:28% !important;

                }
                .progress-meter .sms_track3{
                  left:680px !important;  
                }
                .progress-point.step-7{
                    left:55% !important;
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
                content: attr(data-count);            }

            /* 2 */
            .progress-meter .progress-point.step-offer:before {
                content: attr(data-count);

            }

            /* 3 */
            .progress-meter .progress-point.step-configure:before {
                content: "\f085" !important;

            }
            /*field verify*/

           .progress-meter .progress-point.step-3:before {
                content: attr(data-count);


            }

            .progress-meter .progress-point.step-4:before {
                content: attr(data-count);


            }

            .progress-meter .progress-point.step-5:before {
                /* content:"\f016"!important; */
                content: "";
                content: attr(data-count);
                background:red;
                margin-right:40px !important;
            }

            .progress-meter .progress-point.step-6:before {
                /* content:"\f09d"!important; */
                content: "";
                content: attr(data-count);
                background:red;
                margin-right: 48px !important;
            }

            .progress-meter .progress-point.step-7:before {
                /* content:"\f14b"!important; */
                content: "";
                content: attr(data-count);
                background:red;

            }

            .progress-meter .progress-point.step-8:before {
                content: attr(data-count);
                /* margin-left:-10px !important;   */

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
                background: url("images/track/view_certificate.png") no-repeat 0 0;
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
                font-size: 25px !important;
                font-family: FontAwesome;
                color: #fff;
                background-color: #259bdb;
                height: 80px;
                padding: 18px 0 0 0;
                width: 80px;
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
                    font-size: 12px;
                }
            }
        </style>

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css">
        <section class="" style="height: 100vh;overflow-x:hidden;">
            <div class="container pt-8 mb-4">
                <div class="row" style="margin-left:90px;">
                    <div class="col-md-12">
                         <h2 class="pt-3  text-center font-bold font-up danger-text" style="color:white;margin-right:40px;"> BAIT-UL-MAAL DASHBOARD</h2>

                        <div>
                            <div class="progress-meter ">
                                {{-- progress line --}}
                                <div class="sms_track"></div>
                                <div class="track "></div>
                                <div class="sms_track2"></div>
                                <div class="sms_track3"></div>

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

                                       <a href="/ddentries"> <li class="progress-point step-contact" data-count="{{ $regformcount }}" style="left:-18%">
                                            <div class="progress-step-meta">
                                                <div class="step-title ph12">Assignment
                                                </div>
                                            </div>
                                        </li></a>

                                        <style>
                                            .succ:after {
                                                background-color: green;
                                            }

                                            .no_succ:after {
                                                background-color: #259bdb;
                                            }
                                        </style>
                                          <a href="/ddrejectentries"><li class="progress-point step-5"  data-count="{{ $ddrejected ?? '' }}" style="left:0%;top:100px;">
                                            <div class="progress-step-meta ">

                                                <div class="step-title ph12">Rejected by<br>
                                                   DD</div>
                                            </div>
                                        </li>
                                     </a>

                                        <!-- pwd end -->
                                        <!--DD start -->
                                        <a href="/ddverifyentries"><li class="progress-point step-offer " data-count="{{ $count }}" style="left:20%">
                                            <div class="progress-step-meta">
                                                <div class="step-title ph12">Verified<br>
                                                 Applications

                                                    <!-- <p class="sms_mobile" style="height: 30px; width:30px; ">
                                                        <span>
                                                            <a href="#popup2">
                                                                <img src="images/track/sms.png" style="width: 30px; height:30px; " alt="">
                                                            </a>
                                                        </span>
                                                    </p> -->
                                                    <style>
                                                        .succ:after {
                                                            background-color: green;
                                                        }

                                                        .no_succ:after {
                                                            background-color: #259bdb;
                                                        }
                                                    </style>
                                                </div>
                                            </div>
                                        </li>
                                        </a>
                                        <a href="/deorejectentries"><li class="progress-point step-6"  data-count="{{ $deorejected }}" style="left:37%;top:100px;">
                                            <div class="progress-step-meta ">

                                                <div class="step-title ph12">Rejected by<br>
                                                   Member</div>
                                            </div>
                                        </li>
                                     </a>


                                        <!--field member start -->
                                     <a href="/ddcomitteshow"><li class="progress-point step-3"  data-count="{{ $countddcomittee }}" style="left:55%">
                                            <div class="progress-step-meta ">

                                                <div class="step-title ph12">Committee<br>
                                                   Selection</div>
                                            </div>
                                        </li>
                                     </a>
                                     <a href="/comrejectentries"><li class="progress-point step-7"  data-count="{{ $comrejected }}" style="left:72%;top:100px;">
                                        <div class="progress-step-meta ">

                                            <div class="step-title ph12">Rejected by<br>
                                               Comittee</div>
                                        </div>
                                    </li>
                                 </a>

                                        <!--dd start -->
                                        <a href="/committeeverify"><li class="progress-point step-4"  data-count="{{ $countResult }}" style="left:89%">
                                            <div class="progress-step-meta ">

                                                <div class="step-title ph12">Committee Verified</div>
                                            </div>
                                        </li>
                                        </a>
                                        <a href="/payment"><li class="progress-point step-8"  data-count="{{ $countcheck }}" style="left:110%">
                                            <div class="progress-step-meta ">

                                                <div class="step-title ph12">payment</div>
                                            </div>
                                        </li>
                                        </a>


                                        <!--------------- before payment sms --------->
                                        <style>
                                            .succ:after {
                                                background-color: green;
                                            }

                                            .no_succ:after {
                                                background-color: #259bdb;
                                            }
                                        </style>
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

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>




@endsection
