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

                            width: 670px;

                            background: #fff;

                            margin-left: 20px;

                            justify-content: center;

                            top: 50px;

                            left: 200px;

                           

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

                            content: "";

                            background: url("images/reassessment.jpg") no-repeat 0 0;

                           

                            background-size: 70%;

                            padding-left: 13px;

                            padding-top: 13px;

                            background-origin: content-box, padding-box;

 

                        }

                        .progress-meter .progress-point.step-2:before {

                            content: "\f14a" !important;

                            font-size: 28px;

                         

                           

 

                        }

                        .progress-meter .progress-point.step-3:before {

                            content: "\f274" !important;

 

                        }

                        .progress-meter .progress-point.step-4:before {

                            content: "\f0fa" !important;

 

                        }

                        .progress-meter .progress-point.step-5:before {

                            content: "";

                            background: url("images/track/ms-approval.png") no-repeat 0 0;

                            background-color: #259bdb;

                            background-size: 106%;

                        }

                        .progress-meter .progress-point.step-6:before {

                        content: "";

                            background: url("images/track/View-certificate.png") no-repeat 0 0;

                            background-color: #259bdb;

                            background-size: 90%;

                            padding-left: 11px;

                            padding-top: 11px;

                            background-origin: content-box, padding-box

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

                            color: rgb(207, 17, 17);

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

                                width: 560px;

                                left: 150px;

                            }

                        }

                        @media (max-width: 991px) and (min-width: 961px) {

                            .progress-meter .track {

                                width: 400px;

                                left: 130px;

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

 

                        @media (max-width: 960px) and (min-width: 751px) {

                            .progress-meter .track {

                                width: 2px;

                                height: 570px;

                                left: 85px;

                                margin-left: 0px;

                                top: 150px;

                                position: absolute;

                            }

                        }

 

                        @media (max-width: 750px) and (min-width: 620px) {

                            .progress-meter .track {

                                width: 2px;

                                height: 570px;

                                left: 68px;

                                margin-left: 0px;

                                top: 150px;

                                position: absolute;

                            }

                        }

                        @media (max-width: 619px) and (min-width: 0px) {

                            ol{

                                left: 100px;

                            }

                            .progress-meter .track {

                                width: 2px;

                                height: 570px;

                                left: 118px;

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

                        #sidebar{

                           

                            min-width:250px;

                            max-width:250px;

                            height:100vh;

                            transition:0.5s;

                            background:#1e4d72;

                           

 

                        }

                        .sidebar .container ul{

                            list-style: none;

                       

                        }

                        .sidebar .container ul li {

                            font-size: 20px;

                            font-weight:600;

                            color:white;

                   

                            padding: 15px;  

                   

                        }

                        .sidebar .container ul li a{

                            color:white;

                            text-decoration:none;

 

                        }

                       

                        .sidebar .container ul li:hover{

                            background: #286899;

                        }

                       

                        #show{

                            display: none;

                        }

                        .icon{

                            position:absolute;

                            right:20px;

                            top:20px;

                        }

                       

                        #cancel{

                                display: none;

                            }

                        #dropdown a{

                            font-size: 20px;

                            font-weight: 600;

                            color:rgb(139, 134, 134);

 

                        }

                        .section{

                            display: flex !important;

                            flex-direction: row !important;

                        }

                       

                        @media screen and (max-width: 668px) {

 

                            .sidebar .container ul li{

                                font-size: 15px;

                                font-weight: 600;

 

                            }

                            .section{

                                flex-direction: column;

                            }

                            #dropdown a{

                            font-size: 16px;

                            font-weight: 600;

                            color:rgb(139, 134, 134);

 

                        }

                            #cancel{

                                display: block;

                            }

                            #sidebar.show{

                            margin-left:0px;

                            }

                            #sidebar.hide{

                            margin-left:-250px;

                            }

                            #sidebar{

                             position:fixed;

                             min-height:75vh;

                            z-index:999;

                            margin-left:-250px;

                             }

                            #show{

                                display: block;

                            }

                           

                           

                        }

 

                    </style>

                    <link rel="stylesheet"

                        href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css">

                    <section class="section" id=" " >

 

                        <div class="sidebar" id="sidebar">

                           

                            <div class="container">

                                <div class="icon" >

                                    <div class="row1 text-white" id="cancel" type="button" >&#10006;</div>

                                   

                                </div>

                                <ul>

                                    <br>

                                    <br>

                                    <li><a href="/status">PWD Tracking</a></li>

                                    @if($nasheman == 1)

                                    <li><a href="/nashemantracking">Skill Development Center For (PWD)</a></li>

                                    @endif

                                    <li><a href="/reassessstatus">Re-Assessment</a></li>

                                    @foreach ($pwdpinfo_id as $pwdpid)

                                       

                                   

                                   

                                    <li><a href="/userUpdate/{{$pwdpid->id}}">Update Personal Information</a></li>

                                    @endforeach

                                    <li>

                                        <div class="dropdown-show" id="dropdown">

                                            <a class="btn  dropdown-toggle text-white ml-n2" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                                             DRTC Services

                                             

                                            </a>

                                         

                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">

                                              <a class="dropdown-item" href="{{ route('drtc.certificate') }}">Application Form</a>

                                              <a class="dropdown-item" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>

                                              <a class="dropdown-item" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>

                                            </div>

                                          </div>

                                    </li>
<li><a href="/complaintfrom">Complaint</a></li>
                                </ul>



                            </div>

                           

                            </div>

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
                                                        .progress-meter .progress-point.none:before {

                                                            background-color: #259bdb;

                                                        }

                                                    </style>

                                                    <a href="/reassessmentrequest">

                                                        <li class="progress-point step-1 <?php if ($formrequest == 1) {

                                                             echo 'successer';

                                                        } ?>" style="left:15%">

                                                            <div class="progress-step-meta ">

                                                                <div class="step-title ph12">

                                                                    Request <br> for Re-Assessment

                                                                </div>

                                                            </div>

                                                        </li>

                                                    </a>

                                                    <li class="progress-point step-2 <?php  

                                                        if ($dd == 1) {
                                                        echo 'successer';
                                                        }
                                                        else if($dd == 0) {
                                                        echo 'danger';
                                                        }else {
                                                        echo 'none';
                                                    }

                                                    ?>" style="left:27%">

                                                        <div class="progress-step-meta">

                                                            <div class="step-title ph12">DD</div>

                                                        </div>

                                                    </li>

                                                    <li class="progress-point step-3 <?php if ($dd1 == 1) {

                                                        echo "successer";

                                                    } ?>" style="left:39%">

                                                    <?php  

 

                                                    if($dd == '1'){

                                                        echo '<a href="/reassessappoint">

                                                        <div class="progress-step-meta">

                                                                <div class="step-title ph12">Appointment</div>

                                                           

                                                            </div></a>

                                                    ';

                                                    }

                                                    else if($dd == '0'){

                                                        echo '

                                                            <div class="progress-step-meta">

                                                                <div class="step-title ph12">Appointment</div>

                                                            </div>

                                                       

                                                    ';

                                                   

                                                   

                                                }

                                                if($dd == '2'){

                                                        echo '<a href="/reassessappoint">

                                                        <div class="progress-step-meta">

                                                                <div class="step-title ph12">Appointment</div>

                                                           

                                                            </div></a>

                                                    ';

                                                    }

                                                    if($dd == ""){

                                                        echo '<a href="/reassessappoint">

                                                        <div class="progress-step-meta">

                                                                <div class="step-title ph12">Appointment</div>

                                                           

                                                            </div></a>

                                                    ';

                                                    }

 

                                                    ?>

                                                    </li>

                                                    <li class="progress-point step-4 <?php 

                                                     if ($dd2 == 1) {
                                                        echo 'successer';
                                                        }
                                                        else if($dd2 == 0) {
                                                        echo 'danger';
                                                        }else {
                                                        echo 'none';
                                                    }

                                                     ?>"  style="left:51%">

                                                       

                                                        <div class="progress-step-meta">

                                                            <div class="step-title ph12">Medical

                                                                <br>Verification</div>

                                                        </div>

                                                    </li>

                                                    <li class="progress-point step-5 <?php 

                                                     if ($dd3 == 1) {
                                                        echo 'successer';
                                                        }
                                                        else if($dd3 == 0) {
                                                        echo 'danger';
                                                        }else {
                                                        echo 'none';
                                                    }?>" style="left:63%">

                                                        <div class="progress-step-meta">

                                                            <div class="step-title ph12">DD

                                                                <br>Verification</div>

                                                        </div>

                                                    </li>

                                                   

 

                                                    <li class="progress-point step-6 bgdark" style="left:75%">

                                                        <div class="progress-step-meta">

                                                            <div class="step-title ph12 ">

                                                                Certificate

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

                const sidebar =  document.getElementById('sidebar');

                const SideBar = document.getElementById('SideBar');

                const cancel = document.getElementById('cancel');

               

               SideBar.addEventListener("click",myFunction)

                function myFunction() {

                            console.log('clicked')

                            sidebar.classList.remove('hide');

                            sidebar.classList.add('show');

                    }

                cancel.addEventListener('click',abc)

                function abc(){

                    console.log('cancel button is clicked')

                   

                    sidebar.classList.remove('show');

                    sidebar.classList.add('hide');

                }

            </script>

        @endsection

</x-app-layout>