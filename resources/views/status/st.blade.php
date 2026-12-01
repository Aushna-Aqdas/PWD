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
               <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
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
                            background: url("images/track/mso-verification.png") no-repeat 0 0;
                            background-size: 105%;
                        }

                        .progress-meter .progress-point.step-6:before {
                            /* content:"\f09d"!important; */
                            content: "";
                            background: url("images/track/TEVTA.png") no-repeat 0 0;
                            background-size: 105%;
                        }

                        .progress-meter .progress-point.step-7:before {
                            /* content:"\f14b"!important; */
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
                            /* content:"\f7e6"!important; */
                            content: "";
                            background: url("images/track/dd.png") no-repeat 0 0;
                            background-size: 105%;
                            padding: 4px;
                            background-origin: content-box, padding-box;
                        }

                        .progress-meter .progress-point.step-phone:before {
                            /* content:"\f0f0 "!important; */
                            content: "";
                            background: url("images/track/Issuance-of-certificate.png") no-repeat 0 0;
                            background-size: 105%;
                            padding: 4px;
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

                                                        .progress-meter .progress-point.no_success:before {
                                                            background-color: #259bdb;
                                                        }

                                                        .success {
                                                            color: none;
                                                        }
                                                        
                                                        #fi { display: none; }
                                                        @media screen  and (max-width: 959px){
                                                        #fi { display: inline-block;}
                                                        }
                                                        #fir_hide { display: none; }
                                                        @media screen  and (min-width: 960px){
                                                        #fir_hide { display: inline-block;}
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
                                                    <li class="progress-point step-contact successer"
                                                        style="left:0%">
                                                        <a href="{{route('status.registered')}}">
                                                            <span id="fir_hide" class="fir" >
                                                                {{$in}}
                                                            </span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{route('status.registered')}}">
                                                                    <span id="fi" class="fi" >{{$in}}</span>
                                                                </a>
                                                                <br>
                                                                Pwds
                                                                <br>Registration</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-offer successer"
                                                        style="left:12%">
                                                        <a href="{{route('status.bookapp')}}">
                                                            <span id="fir_hide" class="fir">{{$appoint}}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">
                                                                <a href="{{route('status.bookapp')}}">
                                                                    <span id="fi" class="fi" >{{$appoint}}</span>
                                                                </a>
                                                                <br>
                                                                Appointment<br>
                                                                Book</div>
                                                        </div>
                                                    </li>


                                                    <li class="progress-point step-4 successer"
                                                        style="left:24%">
                                                        <div class="progress-step-meta ">
                                                            <a href="{{route('status.medass')}}">
                                                                <span id="fir_hide" class="fir">{{$doc}}</span>
                                                             </a>
                                                            <div class="step-title ph12">
                                                                <a href="{{route('status.medass')}}">
                                                                    <span id="fi" class="fi" >{{$doc}}</span>
                                                                </a>
                                                                <br>
                                                                Medical<br>
                                                                Assessment</div>
                                                        </div>
                                                    </li>

                                                    <li class="progress-point step-5 successer" style="left:36%">
                                                        <a href="{{route('status.mso')}}">
                                                            <span id="fir_hide" class="fir">{{$sw}}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12">
                                                                <a href="{{route('status.mso')}}">
                                                                    <span id="fi" class="fi" >{{$sw}}</span>
                                                                </a>
                                                                <br>
                                                                MSO
                                                                <br>Verification</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-6 successer" style="left:48%">
                                                        <a href="{{route('status.tevta')}}">
                                                            <span id="fir_hide" class="fir">{{$tech}}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{route('status.tevta')}}">
                                                                    <span id="fi" class="fi" >{{$tech}}</span>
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
                                                        <a href="{{route('status.labor')}}">
                                                            <span id="fir_hide" class="fir">{{$vocation}}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{route('status.labor')}}">
                                                                    <span id="fi" class="fi" >{{$vocation}}</span>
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
                                                        <a href="{{route('status.approval')}}">
                                                            <span id="fir_hide" class="fir">{{$cmd}}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{route('status.approval')}}">
                                                                
                                                                    <span id="fi" class="fi" >{{$cmd}}</span>
                                                                </a>
                                                                <br>
                                                                MS<br>
                                                                Approval</div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point mb-5 step-9 successer"
                                                        style="left:84% ">
                                                        <a href="{{route('status.ddCertificate')}}">
                                                            <span id="fir_hide" class="fir">{{$regn}}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{route('status.ddCertificate')}}">
                                                                    <span id="fi" class="fi" >{{$regn}}</span>
                                                                </a>
                                                                <br>
                                                                Deputy
                                                                Director
                                                                <br>
                                                                Issuance of <br> Certificate
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="progress-point step-phone successer"
                                                        style="left:96%">
                                                        <a href="{{route('status.ddCertificate')}}">
                                                            <span id="fir_hide" class="fir">{{$regn}}</span>
                                                        </a>
                                                        <div class="progress-step-meta">
                                                            <div class="step-title ph12 ">
                                                                <a href="{{route('status.ddCertificate')}}">
                                                                    <span id="fi" class="fi" >{{$regn}}</span>
                                                                </a>
                                                                <br>
                                                                View
                                                                <br>Certificate</div>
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
                                            .tb{
                                                border: 1px solid black;
                                            }
                                        </style>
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
                                                                       min="1999-01" >

                                                                <button type="submit" class="btn btn-primary">
                                                                    SEARCH
                                                                </button>
                                                        </div>
                                                    </form>
                                                    {{$date_query}}
                                                </th>
                                                {{-- <th class="tb" rowspan="2">Date & Day</th> --}}
                                                    @foreach ($boards as $item)
                                                    @if ($item->title == 'Board 0')
                                                    @else
                                                    <th class="tb" colspan="3">{{$item->title}}
                                                    </th>
                                                    @endif
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    @for ($i = 1; $i < $boardscount; $i++)
                                                        <th class="tb">Date/Day</th>
                                                        <th class="tb">Booked</th>
                                                        <th class="tb">Limit</th>
                                                    @endfor
                                                </tr>
                                                <?php $a = 0; ?>
                                                @while($a<count($types))
                                                    <tr>
                                                       <?php  $j = 0;?>
                                                        <th>{{$types[$a]->name}}</th>
                                                        @while ($j<$boardscount-1)
                                                            <?php

                                                            try{
                                                                // date
                                                                $ddd = $date_query;
                                                                $date = DB::table('schedules')
                                                                ->distinct()->select('start_datetime')
                                                                ->where('schedules.type',$types[$a]->id)
                                                                ->where('schedules.title', 'like', '%' . $boards[$j]->title  . '%')
                                                                ->where('schedules.start_datetime', 'like', '%' . $ddd  . '%')
                                                                ->get();
                                                                // dd($date); die;
                                                                $ddate = date('Y-m-d', strtotime($date[0]->start_datetime));

                                                                }catch (\Exception $e) {
                                                                    $date = '0';
                                                                    $ddate = '0000-00-00';
                                                                }
                                                            ?>
                                                                <?php
                                                                try{
                                                                    $d = '0';
                                                                    // limit 
                                                                    $limit = DB::table('schedules')
                                                                    ->select('*')
                                                                    ->where('schedules.type',$types[$a]->id)
                                                                    ->where('schedules.title', 'like', '%' . $boards[$j]->title  . '%')
                                                                    ->get();
                                                                    }catch (\Exception $e) {
                                                                        $limit = '0';
                                                                    }
                                                                ?>
                                                                <?php
                                                                try {
                                                                    // booked
                                                                    $d = date('Y-m-d', strtotime($date[0]->start_datetime));            
                                                                    $b = $boards[$j]->title;
                                                                    $ty = $types[$a]->id;
                                                                    $book = DB::select("SELECT users.id, pwdpinfos.typeofd, appointments.id, schedules.*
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
                                                                    and  appointments.ddate LIKE '%$d%'
                                                                    ");
                                                                }catch (\Exception $e) {
                                                                        $book = '0';
                                                                    }
                                                                ?>
                                                                    
                                                                        @if($limit=='[]')
                                                                            <td>00-00-00</td>
                                                                            <td>0</td>
                                                                            <td>0</td>
                                                                        @else
                                                                            <td>
                                                                                {{date('l',strtotime($ddate))}}
                                                                                <br>
                                                                                {{$ddate}}
                                                                            </td>
                                                                            <td>
                                                                                {{count($book)}}
                                                                            </td>
                                                                            <td>
                                                                                {{$limit[0]->limit}}
                                                                            </td>
                                                                        @endif
                                                            <?php 
                                                            $j++;
                                                            ?>                                              
                                                        @endwhile
                                                        <?php 
                                                            $a++;
                                                        ?>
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
                {{--bootstrap  --}}
                <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
                <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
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
