@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    {{-- Header --}}
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.1/css/all.min.css" rel="stylesheet">
    {{-- End Header --}}

    {{-- Style --}}
    <style>
        h2,
        h5,
        .h2,
        .h5 {
            font-family: inherit;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: .5rem;
            color: #32325d;
        }

        h5,
        .h5 {
            font-size: .8125rem;
        }

        @media (min-width: 992px) {

            .col-lg-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }

        @media (min-width: 1200px) {

            .col-xl-6 {
                max-width: 25%;
                flex: 0 0 25%;
            }

            .col-xl-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }


        .bg-danger {
            background-color: #f5365c !important;
        }



        @media (min-width: 1200px) {

            .justify-content-xl-between {
                justify-content: space-between !important;
            }
        }


        .pt-5 {
            padding-top: 3rem !important;
        }

        .pb-8 {
            padding-bottom: 8rem !important;
        }

        @media (min-width: 768px) {

            .pt-md-8 {
                padding-top: 8rem !important;
            }
        }

        @media (min-width: 1200px) {

            .mb-xl-0 {
                margin-bottom: 0 !important;
            }
        }




        .font-weight-bold {
            font-weight: 600 !important;
        }


        a.text-success:hover,
        a.text-success:focus {
            color: #24a46d !important;
        }

        .text-warning {
            color: #fb6340 !important;
        }

        a.text-warning:hover,
        a.text-warning:focus {
            color: #fa3a0e !important;
        }

        .text-danger {
            color: #f5365c !important;
        }

        a.text-danger:hover,
        a.text-danger:focus {
            color: #ec0c38 !important;
        }

        .text-white {
            color: #fff !important;
        }

        a.text-white:hover,
        a.text-white:focus {
            color: #e6e6e6 !important;
        }

        .text-muted {
            color: #8898aa !important;
        }

        @media print {

            *,
            *::before,
            *::after {
                box-shadow: none !important;
                text-shadow: none !important;
            }

            a:not(.btn) {
                text-decoration: underline;
            }

            p,
            h2 {
                orphans: 3;
                widows: 3;
            }

            h2 {
                page-break-after: avoid;
            }

            @ page {
                size: a3;
            }

            body {
                min-width: 992px !important;
            }
        }

        figcaption,
        main {
            display: block;
        }

        main {
            overflow: hidden;
        }

        .bg-yellow {
            background-color: #ffd600 !important;
        }






        .icon {
            width: 5rem;
            height: 5rem;
        }

        .icon i {
            font-size: 3.25rem;
        }

        .icon-shape {
            display: inline-flex;
            padding: 12px;
            text-align: center;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }
    </style>
    {{-- End Style --}}
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt=""> --}}
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3" >
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0"><a href="/serviceprovider/baitulmaalfiller" class="text-muted">Bait-ul-Maal</a><!-- Button trigger modal -->
                                      
                                    
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Bait-ul-Maal Demo Video</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe id="bmdemovideo" class="embed-responsive-item" width="80%" frameborder="0" allowscriptaccess="always" allowfullscreen></iframe>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    function playDemoVideo() {
        var iframe = $('#bmdemovideo');
        var videoSrc = '{{ asset("assets/video/bmserviceproviderdemo.mp4") }}';
        iframe.attr('src', videoSrc);
    }
    $(document).ready(function() {
        var iframe = $('#bmdemovideo');
            iframe.attr('src', '');
    });
</script></h5>
                                    <a href="/serviceprovider/bmuserstats">
                                        <span class="h2 font-weight-bold mb-0">{{ $bmtotal }}</span>
                                    </a>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-green text-white rounded-circle shadow">
                                        <i class="fas fa-solid fa-hospital-user"></i>

                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-1"><i class="fa fa-arrow-up"></i> {{ $bmtoday }}</span>
                                <span>Today</span>
                                <span class="text-secondary ml-1"><i class="fa fa-arrow-right"></i> {{ $bmmonth }}</span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-1"><i class="fa fa-arrow-right"></i> {{ $bmyear }}</span>
                                <span class="text-nowrap">Yearly</span>
                                <style>
                                    .text-nowrap-demo {
                                        text-decoration: underline; /* Add underline to the text */
                                        cursor: pointer; /* Change cursor to pointer */
                                        color: #76182b; /* Change text color */
                                        font-size: 16px; /* Change font size */
                                    }
                                </style>
                                <span class="text-nowrap text-nowrap-demo" type="button" data-toggle="modal" data-target="#staticBackdrop" onclick="playDemoVideo()">Demo Video</span>
                             
                            </p>

                        </div>
                    </div>
                </div>
                <script>
                    function comingsoon() {
                      alert("COMING SOON...!");
                    }
                </script>
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">DPMIS</h5>
                                    <span class="h2 font-weight-bold mb-0"> @if($pwdtillappointment == []) 0
                                    @else {{$pwdtillappointment[0]->total}} @endif</span>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-primary text-white rounded-circle shadow">
                                        <i class="fas fa-solid fa-hospital"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-3"><i class="fa fa-arrow-up"></i> @if($pwdtillappointment == []) 0
                                    @else {{$pwdtillappointment[0]->today}} @endif
                             </span>
                                <span>Today</span>
                                <span class="text-secondary ml-3"><i class="fa fa-arrow-right"></i>  @if($pwdtillappointment == []) 0
                                    @else {{$pwdtillappointment[0]->monthly}} @endif                       </span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-3"><i class="fa fa-arrow-right"></i> @if($pwdtillappointment == []) 0
                                    @else {{$pwdtillappointment[0]->yearly}} @endif                                </span>
                                <span class="text-nowrap">Yearly</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">#Enabled</h5>
                                    <span class="h2 font-weight-bold mb-0"> @if($enabledlived == []) 0
                                        @else {{$enabledlived[0]['total']}} @endif</span>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                        <i class="fas fa-solid fa-person-military-to-person"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-3"><i class="fa fa-arrow-up"></i> @if($enabledlived == []) 0
                                    @else {{$enabledlived[0]['today']}} @endif</span>
                                <span>Today</span>
                                <span class="text-secondary ml-3"><i class="fa fa-arrow-right"></i> @if($enabledlived == []) 0
                                    @else {{$enabledlived[0]['monthly']}} @endif</span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-3"><i class="fa fa-arrow-right"></i> @if($enabledlived == []) 0
                                    @else {{$enabledlived[0]['yearly']}} @endif</span>
                                <span class="text-nowrap">Yearly</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="card card-stats m-3" >
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">DRTC</h5>
                                    <a href="/serviceprovider/drtcstats"><span class="h2 font-weight-bold mb-0">{{$drtc[0]->total}}</span></a>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                        <i class="fas fa-solid fa-people-roof"></i>

                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-muted text-sm">
                                <span class="text-success ml-3"><i class="fa fa-arrow-up"></i> {{$drtc[0]->current_day}}</span>
                                <span>Today</span>
                                <span class="text-secondary ml-3"><i class="fa fa-arrow-right"></i> {{$drtc[0]->current_month}}</span>
                                <span class="text-nowrap">Monthly</span>
                                <span class="text-primary ml-3"><i class="fa fa-arrow-right"></i> {{$drtc[0]->current_year}}</span>
                                <span class="text-nowrap">Yearly</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12">
                    <div class="card card-stats m-3" >
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h4 class="text-uppercase mb-0 mb-4" style="font-size: 20px; font-weight:600">PWD’s Registration / Data Updation Drive
                                        Service provider facilitates</h4>
                                    <ul>
                                        <li>PWD`s Registation/Appointment booking</li>
                                        <li>Old Data Issues handling/Profile completion</li>
                                        <li>Data Updation</li>
                                        <li>Verification of PWD`s</li>
                                        <li>Status of PWD`s (Tracking search by CNIC)</li>
                                        <li>Complaint Submission</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
      <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
    <script>


@endsection
