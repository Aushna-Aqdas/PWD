<x-app-layout>

    <style>
        .info-box-link {
          text-decoration: none;
          /* Remove the default underline for links */
      }

      .info-box-link:hover .info-box {
          background-color: #eeddc6;
          /* Change the background color on hover */
          color: #fff;
          /* Change the text color on hover */
      }

      .info-box-icon {
          background-color: #6286c2;
          color: white;
          /* Optional: change the icon color to contrast with the background */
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

      /* Add more spacing between the words, set the same font family, and remove the default underline */
      .breadcrumb li a {
          padding: 0 20px;
          /* You can adjust the padding as needed */
          text-decoration: none;
          /* Remove the default underline */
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
      }
      #barChartCanvas1 {
            min-height: 250px;
            height: 250px;
            max-height: 250px;
            max-width: 100%;
            display: block;
            width: 334px;
        }
        .info-box-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px; /* Adjust the margin as needed */
            color: #6286c2;}
         .card-orange {
        background-color: #6286c2;
        color: white; }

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
                        background: #dd6325;
                        margin-left: -20px;
                        top: 50px;
                        /* width: 100%; */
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
                        left: 935px;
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
                        position: absolute;
                        width: 2px;
                        height: 60px;
                        left: 964px;
                        background: #fff;
                        top: -46px;
                        /* margin-left: 20px; */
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
                    .progress-meter .sms_track1 {
                        position: relative;
                        width: 2px;
                        height: 70px;
                        left: 137px;
                        top: -150px;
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
                        left: 40px;

                        width: 60px;
                        height: 60px;
                        border: 2px solid #fff;
                        border-radius: 100%;
                    }
                    .sms4:after {
                        background: url("images/track/sms1.png") no-repeat 0 0;
                        background-size: 86%;
                        padding-left: 13px;
                        padding-top: 9px;
                        background-origin: content-box, padding-box;
                        content: '';
                        position: absolute;
                        top: -100px;
                        left: 128px;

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
                         background-color: #6286c2;
                    }

                    /* 1 */
                    .progress-meter .progress-point.step-contact:before {
                        content: "" !important;
                        background: url("images/track/enabled icons reg-01.png") no-repeat 0 0  ;
                        background-size: 100%;
                        background-origin: content-box, padding-box;
                        padding: 10px;

                        background-color: #6286c2;
                    }

                    .progress-meter .progress-point.step-ii:before{
                        content: "" !important;
                        background: url("images/track/mso_verification.png") no-repeat 0 0  ;
                        background-size: 90%;
                        background-origin: content-box, padding-box;
                        padding: 10px;
                        background-color: #6286c2;
                    }
                    /* 2 */
                    .progress-meter .progress-point.step-offer:before {
                        content: "" !important;
                        background: url("images/track/ddvery.png") no-repeat 0 0  ;
                        background-size: 100%;
                        background-origin: content-box, padding-box;
                        padding: 0%;
                        background-color: #6286c2;
                    }

                    /* 3 */
                    .progress-meter .progress-point.step-configure:before {
                        /* content: "\f085" !important; */

                    }


                    .progress-meter .progress-point.step-4:before {
                        content: "" !important;
                        background: url("images/track/rejected.png") no-repeat 0 0  ;
                        background-size: 100%;
                        background-origin: content-box, padding-box;
                        padding: 10px;
                        background-color: #6286c2 ;

                    }

                    .progress-meter .progress-point.step-5:before {
                        /* content:"\f016"!important; */
                        content: "!important";
                        background: url("images/track/rejected.png") no-repeat 0 0 ;
                        background-size: 100%;
                        background-origin: content-box, padding-box;
                        padding: 10px;
                        background-color: #6286c2 ;
                    }

                    .progress-meter .progress-point.step-6:before {
                        /* content:"\f09d"!important; */
                        content: "";
                        background: url("images/track/rejected.png") no-repeat 0 0;
                        background-size: 100%;
                        background-origin: content-box, padding-box;
                        padding: 10px;

                        background-color: #6286c2;
                     }


                    .progress-meter .progress-point.step-phone:before {
                        content: "";
                        background: url("images/track/.png") no-repeat 0 0 ;
                        background-size: 70%;
                        padding-left: 13px;
                        padding-top: 13px;
                        background-origin: content-box, padding-box;
                        background-color: #6286c2 !important;
                    }

                    /* icon style */

                    .progress-meter .progress-point:before {
                        display: block;
                        margin: -16px auto 0;
                        content: " ";
                        font-size: 26px;
                        font-family: FontAwesome;
                        color: #fff !important;
                        background-color: #6286c2;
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
                        color: rgb(1, 39, 1);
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

        background-color: #6286c2;
    }

    .progress-meter .progress-point[data-query-type="aa"]:after {
    counter-reset: stepaa;
        content: counter(stepaa);
        counter-increment: stepaa {{$applicount}}

}

  .progress-meter .progress-point[data-query-type="ii"]:after {
        counter-reset: stepii;
        content: counter(stepii);
        counter-increment: stepii {{ $assigncount }};
    }

    .progress-meter .progress-point[data-query-type="bb"]:after {

    counter-reset: stepbb;
        content: counter(stepbb);
        counter-increment: stepbb {{ $tvccount }};
}

.progress-meter .progress-point[data-query-type="cc"]:after {
    counter-reset: stepcc;
        content: counter(stepcc);
        counter-increment: stepcc {{ $notinterested }}
;
}

.progress-meter .progress-point[data-query-type="dd"]:after {
    counter-reset: stepdd;
        content: counter(stepdd);
        counter-increment: stepdd {{ $nikkah }};
}

.progress-meter .progress-point[data-query-type="ee"]:after {
    counter-reset: stepee;
        content: counter(stepee);
        counter-increment: stepee {{ $noteligible }};
}

.progress-meter .progress-point[data-query-type="ff"]:after {
    counter-reset: stepee;
        content: counter(stepee);
        counter-increment: stepee {{ $selectedcount }};
}

    /* Add the rest of your styles as needed */


                    .progress-meter .progress-point:after {


                        position: absolute;
                        top: -20px;
                        right: 65px;
                        font-size: 16px;
                        text-align: center;
                        color: #fff;
                        background-color: #6286c2;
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

                    @media (m-width: 1024px) {
                        .progress-meter {
                            width: 80%;
                        }


                    }

                    @media (max-width: 1023px) and (min-width: 961px) {
                        .progress-meter {
                            width: 80%;
                        }

                        .ph12 {
                            font-size: 10px;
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
                            background-color: #6286c2;
                        }

                        /* position of icons */
                        .progress-meter .progress-point:before {
                            margin: 0;
                            position: absolute;
                            margin-left: -86px;
                            padding: 8px 0 0 13px;
                            background-color: #6286c2;
                        }

                        .ph12 {
                            font-size: 14px;
                            line-height: 110%;
                            font-family: 'museo500', Verdana, sans-serif;
                            margin: 0 0 6px 0;

                        }
                    }

                    @media (max-width: 1110px) and (min-width: 965px) {
                        .container {
                            width: 80%;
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
                            margin-top: 100px;
                            width: 2px;
                            height: 850px;
                            margin-left: 0px;
                            position: absolute;
                        }

                        .container {
                            margin: 20 auto;
                            height: 1120px !important;
                        }
                        .ph12{
                            padding-top: 15px !important;
                        }
                        .progress-meter .progress-point:after{

                            display: none;
                        }
                        .col-md-12{
                            padding-left: 300px !important;
                        }
                        .text-center{
                            margin-right: auto;
                        }
                        .sms4:after{
                            display: none !important;
                        }
                        .sms_track1{
                            display: none;
                        }
                    }
                    @media (max-width:768px){
                        .col-md-12{
                            padding-left: 200px !important;
                        }
                        h2 span{
                            margin-left: 120px !important;
                        }
                    }
                    @media (max-width:425px){
                        .col-md-12{
                            padding-left: 50px !important;
                        }
                        h2 span{
                            margin-left: 2px !important;
                        }
                    }
                    @media (max-width:375px){
                        h2 span{
                            /* margin-left: 50px !important; */
                        }
                    }
                    @media (max-width:320px){
                        .col-md-12{
                            padding-left: 30px !important;
                        }
                        h2 span{
                            font-size: 16px !important;
                            /* margin-left:64px !important; */
                        }
                    }
                    @media (max-width:575px){
                        .container{
                            width: 80%;
                        }
                    }

                    @media (max-width: 1023px) and (min-width: 961px) {
                        .progress-meter .track {
                            height: 2px;
                            width: 537px;
                        }
                    }

                    @media (max-width: 1279px) and (min-width: 1024px) {
                        .progress-meter .track {
                            height: 2px;
                            width: 577px;
                        }
                    }

                    /* @media (min-width: 7000px) and (min-width: 1280px) {
                        .progress-meter .track {
                            height: 10px;
                            width: 1000px;
                        }
                    } */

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


                    @media screen and (min-width: 1200px) {

                        /* icon text */
                        .ph12 {
                            font-size: 10px;
                        }
                    }

                    /* @media screen and (min-width: 320px) {

                        /* icon text */
                        .ph12 {
                            margin-top: 20px;
                        }


                    @media screen and (max-width: 1440px) and(min-width:1098px) {
                        .progress-meter .track {
                            width: 800px;
                        }
                        h2 span{
                            margin:0 auto !important;
                        }
                    }
    </style>



    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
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
    <title>Deputy Director</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
      integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
      crossorigin="anonymous"
    />
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
      integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
      integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
      integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
      crossorigin="anonymous"
    ></script>

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>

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
        .var {
          font-size: 13px;
        }

      }
      .box {
        direction: rtl;
        display: flex;
        justify-content: center;
}
    </style>
  </head>
  <body>
    <div class="container-fluid">
@php
    $isCmp = request()->is('cmp');
    $isMkb = request()->is('mkbcmp');
@endphp

<div class="row" style="background-color:#f2f2f2;border-radius:6px;overflow:hidden;">

    {{-- CMP 2024-2025 --}}
    <div class="col-sm-3 p-0">
        <a href="{{ url('cmp') }}?year=2024-2025"
           style="
               display:block;
               text-align:center;
               padding:12px;
               font-size:16px;
               font-weight:bold;
               text-decoration:none;
               background-color: {{ ($isCmp && request('year') == '2024-2025') ? '#059C5D' : '#f2f2f2' }} !important;
               color: {{ ($isCmp && request('year') == '2024-2025') ? '#fff' : '#4a1c1c' }} !important;
               border-right:1px solid #fff;
           ">
            Year 2024-2025
        </a>
    </div>

    {{-- CMP 2025-2026 --}}
    <div class="col-sm-3 p-0">
        <a href="{{ url('cmp') }}?year=2025-2026"
           style="
               display:block;
               text-align:center;
               padding:12px;
               font-size:16px;
               font-weight:bold;
               text-decoration:none;
               background-color: {{ ($isCmp && request('year') == '2025-2026') ? '#059C5D' : '#f2f2f2' }} !important;
               color: {{ ($isCmp && request('year') == '2025-2026') ? '#fff' : '#4a1c1c' }} !important;
               border-right:1px solid #fff;
           ">
            Year 2025-2026
        </a>
    </div>

     <div class="col-sm-3 p-0">
        <a href="{{ url('cmp') }}?year=2026-2027"
           style="
               display:block;
               text-align:center;
               padding:12px;
               font-size:16px;
               font-weight:bold;
               text-decoration:none;
               background-color: {{ ($isCmp && request('year') == '2026-2027') ? '#059C5D' : '#f2f2f2' }} !important;
               color: {{ ($isCmp && request('year') == '2026-2027') ? '#fff' : '#4a1c1c' }} !important;
               border-right:1px solid #fff;
           ">
            Year 2026-2027
        </a>
    </div>

    {{-- MKB Dashboard --}}
    <div class="col-sm-3 p-0">
    <a href="{{ url('mkbcmp') }}"
       style="
           display:block;
           text-align:center;
           padding:12px;
           font-size:16px;
           font-weight:bold;
           text-decoration:none;
         background-color: {{ request()->is('mkbcmp') ? '#059C5D' : '#f2f2f2' }} !important;
color: {{ request()->is('mkbcmp') ? '#fff' : '#4a1c1c' }} !important;
       ">
        MKB Dashboard
    </a>
</div>

</div>


      <div class="row" style="background-color: #6286c2">

        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/allcmp?year={{ request('year') }}"
            >
              <img
                src="images/worker.png"
                class="card-img-top cardimages mx-auto logo3"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="mch"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                Registered Applicants
                </p>
              </div>
            </div>
          </div>

        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/cmpassigntask?year={{ request('year') }}"
            >
              <img
                src="images/ab.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="dua"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                 Assign Task
                </p>
              </div>
            </div>
          </div>

        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/cmpreassigntask?year={{ request('year') }}"
          >
            <img
              src="images/ab.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="pwd"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
               Re-Assign Applicant
              </p>
            </div>
          </div>
        </div>

         <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/shiftdistrict?year={{ request('year') }}"
          >
            <img
              src="images/lor.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="pwd"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
           Shift District Applicants
              </p>
            </div>
          </div>
        </div>
    </div>

    <div class="row" style="background-color: #6286c2">

        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/inverifycmp?year={{ request('year') }}"
          >
            <img
              src="images/lor.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="pwd"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
           Tehsil Verified Applicants
              </p>
            </div>
          </div>
        </div>



        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/revertverify?year={{ request('year') }}"
            >
              <img
                src="images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                         Revert Tehsil Verified Applicants
                </p>
              </div>
            </div>
          </div>


        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/inrejectcmp?year={{ request('year') }}"
            >
              <img
                src="/images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="dua"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                Not Interested Applicants
                </p>
              </div>
            </div>
        </div>


        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/rejectalreadynikkah?year={{ request('year') }}"
          >
            <img
              src="/images/lor.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="pwd"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
               Married/Rukshati Done Applicants
              </p>
            </div>
          </div>
        </div>
    </div>


      <div class="row" style="background-color: #6286c2">
        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/rejectnoteligible?year={{ request('year') }}"
            >
              <img
                src="images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                 Not Eligible Applicants
                </p>
              </div>
            </div>
          </div>




          <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/selectedappli?year={{ request('year') }}"
            >
              <img
                src="images/solvedpac.jpg"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                 Committee Verified Applicants
                </p>
              </div>
            </div>
          </div>





        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/rejectedappli?year={{ request('year') }}"
            >
              <img
                src="/images/ab.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="dua"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                        Committee Rejected Applicants
                </p>
              </div>
            </div>
          </div>

        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/reverttvc?year={{ request('year') }}"
            >
              <img
                src="images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                Revert TVC Committee Applicants 
                </p>
              </div>
            </div>
          </div>

        </div>


              <div class="row" style="background-color: #6286c2">

                  <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/verifiedbydd?year={{ request('year') }}"
            >
              <img
                src="images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                Verified By DD
                </p>
              </div>
            </div>
          </div>



          <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/rejectedbydd?year={{ request('year') }}"
            >
              <img
                src="images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                Applicants Not Interested After TVC
                </p>
              </div>
            </div>
          </div>



             <div class="col-sm-12 col-md-3">
                <div
                  class="card mx-auto"
                  data-clickable="true"
                  data-href="/bopsuccessresponse?year={{ request('year') }}"
                >
                  <img
                    src="images/lor.png"
                    class="card-img-top cardimages mx-auto"
                    alt="..."
                  />
                  <div class="card-body">
                    <p
                      id="pwd"
                      class="card-text"
                      style="
                        text-align: center;
                        margin-top: -10px;
                        font-family: 'Segoe UI';
                      "
                    >
                    Nadra (Successfull Response)
                    </p>
                  </div>
                </div>
              </div>

            <div class="col-sm-12 col-md-3">
                <div
                  class="card mx-auto"
                  data-clickable="true"
                  data-href="/bopresponse?year={{ request('year') }}"
                >
                  <img
                    src="images/lor.png"
                    class="card-img-top cardimages mx-auto"
                    alt="..."
                  />
                  <div class="card-body">
                    <p
                      id="pwd"
                      class="card-text"
                      style="
                        text-align: center;
                        margin-top: -10px;
                        font-family: 'Segoe UI';
                      "
                    >
                    Nadra (Unsuccessfull Response)
                    </p>
                  </div>
                </div>
              </div>
            </div>


      <div class="row" style="background-color: #6286c2">

              <div class="col-sm-12 col-md-3">
                <div
                  class="card mx-auto"
                  data-clickable="true"
                  data-href="/updatedbopresponse?year={{ request('year') }}"
                >
                  <img
                    src="images/lor.png"
                    class="card-img-top cardimages mx-auto"
                    alt="..."
                  />
                  <div class="card-body">
                    <p
                      id="pwd"
                      class="card-text"
                      style="
                        text-align: center;
                        margin-top: -10px;
                        font-family: 'Segoe UI';
                      "
                    >
                    Nadra Updated Data
                    </p>
                  </div>
                </div>
              </div>



          <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/pscapproved?year={{ request('year') }}"
            >
              <img
                src="images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                PSC Approved Applicants
                </p>
              </div>
            </div>
          </div>

        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/pscrejected?year={{ request('year') }}"
            >
              <img
                src="images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="pwd"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                PSC Rejected Applicants
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Your content goes here -->

                    <div class="text-center" style="margin-left:80px; margin-top:-12%">
                        <div class="progress-meter" style="height: 30vh;">
                            <div class="sms_track"></div>
                            <div class="track" style="width:950px; background-color:#6286c2"></div>
                            <div>
                                <ol class="progress-points mb-5">
                                    <!-- Your existing tracking bar code goes here -->
                                    <style>
                                                .progress-meter.successer::before {
                                                     background-color: green; */
                                                     background-image: url("images/approval.png") no-repeat 0 0;
                                                     background-image: url('images/checked.png');
                                                }

                                                .progress-meter .progress-point.successer:before {
                                                    background-color: green;
                                                }

                                                .progress-meter .progress-point.no_success:before {
                                                    background-color: #6286c2;
                                                }
                                                .progress-point.step-4:before  {
                                                    background-color: #6286c2;
                                                }
                                           .progress-point .step-offer::before {
                                                    background-color: #6286c2;
                                                }


                                                .success {
                                                    background-color: #6286c2;
                                                }
                                            </style>
                                            <!-- pwd---->
                                            <li class="progress-point step-contact" data-query-type="aa"

        style="left:-4%">
        <div class="progress-step-meta">
            <div class="step-title ph12 " style="color:black; font-weight: bold"> Applicant's <br>
                Registered

            </div>


        </div>
    </li>
    <li class="progress-point step-ii" data-query-type="ii"
        style="left:10%; color: #6286c2">
        <div class="progress-step-meta">
            <div class="step-title ph12 " style="color: black; font-weight: bold">Assigned
            <br>
            Task
      </div>

        </div>
    </li>


                                            <!-- pwd end -->
                                            <!--SWO start -->
                                            <li class="progress-point step-offer" data-query-type="bb"
        style="left:25% ">
        <div class="progress-step-meta">
            <div class="step-title ph12 " style="color: black; font-weight: bold">TVC
            <br>
            Tehsil Verfication Data  </div>

        </div>
    </li>



                                            <!--dd start -->
                                            <li class="progress-point step-offer step-4" data-query-type="cc"


                                                style="left:40%">
                                                <div class="progress-step-meta ">

                                                    <div class="step-title ph12" style="color: black; font-weight: bold">Not Interested
                                                    <br>
                                                   Applicants </div>

    </div>

                                            </li>

                                            <li class="progress-point step-offer step-5" data-query-type="dd" style="left:55%">
                                                <div class="progress-step-meta">
                                                    <div class="step-title ph12" style="color: black; font-weight: bold">Already Nikkah Applicants
                                                    </div>



                                                </div>
                                            </li>


                                            <li class="progress-point step-offer step-6" data-query-type="ee"
                                            style="left:70%">
                                                <div class="progress-step-meta">
                                                    <div class="step-title ph12" style="color: black; font-weight: bold">Not Eligible Applicants
                                                    </div>



                                                </div>
                                            </li>

                                            <li class="progress-point step-offer step-7" data-query-type="ff"
                                            style="left:86%">
                                                <div class="progress-step-meta">
                                                    <div class="step-title ph12" style="color: black; font-weight: bold">Selected <br>
                                                        Applicants
                                                    </div>



                                                </div>
                                            </li>

                                </ol>
                            </div>
                        </div>
                    </div>


      <div class="box" style="background-color: white">
        <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
        <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
        <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
      </div>
    </div>
  </body>

  <script> $(document).ready(function () {
    $(".progress-point").on("click", function () {
        var queryType = $(this).data("query-type");

        switch (queryType) {
            case 'aa':
                window.location.href = "";
                break;
            case 'bb':
                window.location.href = "";
                break;
            case 'cc':
                window.location.href = "";
                break;
            case 'dd':
                window.location.href = "/inverifycmp";
                break;
            case 'ee':
                window.location.href = "/inrejectcmp";
                break;
            case 'ff':
                window.location.href = "/selectedappli";
                break;
            case 'ii':
                window.location.href = "";
                break;
            default:
                // Handle default case or do nothing
                break;
        }
    });
});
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

  <script>
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>


@endsection
</x-app-layout>

