<x-app-layout>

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

                <style>
                    .hovertexta {
                        position: relative;

                    }

                    .hovertexta:before {
                        content: attr(data-hover);
                        visibility: hidden;
                        opacity: 0;
                        width: max-content;
                        background-color: black;
                        color: #fff;
                        text-align: center;
                        border-radius: 5px;
                        padding: 5px 5px;
                        transition: opacity 1s;
                        position: absolute;
                        right: 0%;
                        top: 110%;
                    }

                    .hovertexta:hover:before {
                        opacity: 1;
                        visibility: visible;
                    }




                    .hovertext {
                        position: relative;
                        float: right;
                    }

                    .hovertext:before {
                        content: attr(data-hover);
                        visibility: hidden;
                        opacity: 0;
                        width: max-content;
                        background-color: black;
                        color: #fff;
                        text-align: center;
                        border-radius: 5px;
                        padding: 5px 5px;
                        transition: opacity 1s ease-in-out;

                        position: absolute;
                        z-index: 1;
                        right: 0;
                        left: 0%;
                        top: 110%;
                    }

                    .hovertext:hover:before {
                        opacity: 1;
                        visibility: visible;
                    }

                    .footerlogo {
                        text-align: center;
                        height: 30px;
                        width: 30px;
                        margin: 20px;
                    }


                    .box {
                        direction: rtl;
                        display: flex;
                        justify-content: center;
                    }
                </style>
            <head>

                <meta http-equiv="Content-Type" content="text/html; charset=utf-8">


                <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
                <!-- Font-->
                <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
                <link rel="stylesheet" type="text/css"
                    href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
                <!-- {{ url('css/app.css') }} -->
                <!-- Main Style Css -->
                <link rel="stylesheet" href="/css/style.css" />
                <!-- webcame link -->

                <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
                <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
                <link rel="stylesheet"
                    href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
                <link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
                <link rel="stylesheet" href="cam/assets/css/layout.css" />
                <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
                <link rel="stylesheet" href="cam/cropper/cropper.css" />
                <meta name="csrf-token" content="content">


                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >
                {{-- dropdown yr-month --}}
                <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
                <script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>
                {{-- dropdown yr-month --}}
                  <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
            </head>


            <body>
                <div class="wizard">

                    <div class="wizard-form">

                        <div class="alert alert-success alert-block" style="">
                            <button type="button" class="close" data-dismiss="alert"></button>

                        </div>
                        <?php
                        $i = 1;
                        $ii = 1;
                        $iii = 1;
                        ?>

                        <div class="container mt-5" style="margin-left:80px;">
                            <div class="">
                                <form action="allreportsearch" method="get">
                                  @csrf
                                  <div class="col-md-12">
                                      <h4 class="dis pt-3 pb-4 text-center font-bold font-up danger-text">
                                        Search By Month/Year 
                                        <input type="text" name="date" id="date" style="background-color:rgb(180, 180, 180); border: 1px solid black;" />
                                        <button type="submit" class="btn btn-success">Search</button>
                                      </h4>
                                  </div>
                                </form>
                            </div>
                            <div class="card mb-4" style="width:1100px;">
                                <div class="card-body" style="width:1080px">
                                    <div class="row">
                                        <form action="msave" method="post">
                                            @csrf
                                            <div class="col-md-12">
                                                <h4 class="pt-3 pb-4 text-center font-bold font-up danger-text"
                                                    style="margin-left:400px;"><b>DISTRICT FACILITATION CELLS</b>

                                                </h4>

                                            </div>
                                        </form>

                                        <table id="myTable" class="table table-bordered red-border text-center"
                                            style="margin-left:20px;">

                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;"><strong>Sr#</strong></th>
                                                    <th style="text-align:center;"><strong>District</strong></th>
                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="District Facilitation Cells established (Yes/No)">
                                                            <strong>District FC</strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="Number of PWDs guided and facilitated for applying job in public and private sector">
                                                            <strong>Guided For Job</strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="Number of PWDs who were given information of available vacancies/job advertisements against 3% quota">
                                                            <strong># of Info against 3% </strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="Number of PWDs who were provided regular employment in the district">
                                                            <strong># of Regular Employment</strong></span></th>


                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="Number of private establishment visited in coordination with DMCs">
                                                            <strong># of Private Visitors</strong></span></th>


                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="Number of PWDs placed for job in private establishment">
                                                            <strong># of PWD Placed for Job</strong></span></th>


                                                    <th style="text-align:center;"> <span class="hovertexta"
                                                            data-hover="Database of PWDs employed in public or private sector maintained (Yes/No)">
                                                            <strong>Database Maintained</strong></span></th>

                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($monthlyr as $month)
                                                    <tr>
                                                        <td style="text-align:center;"> {{ $i }}</td>
                                                        <?php
                                                        $i++;
                                                        ?>
                                                        @foreach ($district as $distric)
                                                            @if ($month->district_id == $distric->id)
                                                                <td style="text-align:center;">{{ $distric->name }}</td>
                                                            @endif
                                                        @endforeach


                                                        <!-- @foreach ($dab as $dabs)
                                                            @if ($month->dab == $dabs->id)
                                                                <td style="text-align:center;">{{ $dabs->name }}</td>
                                                            @endif
                                                        @endforeach -->

                                                       <!--  @foreach ($dab as $dabs)
                                                            @if ($month->dab == $dabs->id)
                                                                <td style="text-align:center;">{{ $dabs->name }}</td>
                                                            @endif
                                                        @endforeach -->
                                                        <td style="text-align:center;">{{ $month->DFC }}</td>
                                                        <td style="text-align:center;">{{ $month->Applying_Job }}</td>
                                                        <td style="text-align:center;">{{ $month->Vacancies }}</td>
                                                        <td style="text-align:center;">{{ $month->Regular_Employment }}</td>
                                                        <td style="text-align:center;">{{ $month->Visited_DMC }}</td>
                                                        <td style="text-align:center;">{{ $month->Placed_job }}</td>
                                                        <td style="text-align:center;">{{ $month->Database }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        {{ $monthlyr->appends(request()->query())->links() }}


                                        <div class="col-md-12">
                                            <h4 class="pt-2 pb-3 text-center font-bold font-up danger-text"
                                                style="text-align:center;"><b>PROGRESS REPORT OF DISTRICT COMPLAINTS AND
                                                    REDRESSAL COMMITTEES</b>

                                            </h4>
                                        </div>


                                        <table id="myTable" class="table table-bordered red-border text-center"
                                            style="margin-left:20px;">

                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;"><strong>Sr#</strong></th>
                                                    <th style="text-align:center;"><strong>District</strong></th>
                                                    {{-- <th style= "text-align:center;"><strong>Board</strong></th> --}}
                                                    <th style="text-align:center;"><strong># of Complaints Filed to
                                                            DCRC</strong></th>
                                                    <th style="text-align:center;"><strong> # of Complaints
                                                            Received</strong></th>
                                                    <th style="text-align:center;"><strong> Pending Complaints</strong></th>
                                                    <th style="text-align:center;"><strong>Complaints Referred to
                                                            PCRDP</strong></th>
                                                    <th style="text-align:center;"><strong>Attached Report</strong></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($monthlyr as $month)
                                                    
                                                
                                                <tr>

                                                    <td style="text-align:center;"> {{ $ii }}</td>
                                                    @foreach ($district as $distric)
                                                        @if ($month->district_id == $distric->id)
                                                            <td style="text-align:center;">{{ $distric->name }}</td>
                                                        @endif
                                                    @endforeach
                                                   <!--  @foreach ($dab as $dabs)
                                                        @if ($month->dab == $dabs->id)
                                                            <td style="text-align:center;">{{ $dabs->name }}</td>
                                                        @endif
                                                    @endforeach -->

                                                    <td style="text-align:center;">{{ $month->Complaints_Filed }}</td>
                                                    <td style="text-align:center;">{{ $month->Complaints_Received }}
                                                    </td>
                                                    <td style="text-align:center;">{{ $month->Pending_Complaints }}</td>
                                                    <td style="text-align:center;">{{ $month->Referred_PCRDP }}</td>
                                                    <td style="text-align:center;">
                                                        <img class="modal-target" alt="Img 1"
                                                            src="images/monthlyreports/{{ $month->momfile }}"
                                                             style="width:100%; height:70px;"  />
                                                        <!-- The Modal -->
                                                        <div id="modal" class="modal">
                                                            <span id="modal-close" class="modal-close">&times;</span>
                                                            <img id="modal-content" class="modal-content">
                                                            <div id="modal-caption" class="modal-caption"></div>
                                                        </div>
                                                        {{-- end --}}
                                                        <style>
                                                            .modal-target {
                                                                width: 300px;
                                                                border-radius: 5px;
                                                                cursor: pointer;
                                                                transition: 0.3s;
                                                            }

                                                            .modal-target:hover {
                                                                opacity: 0.7;
                                                            }

                                                            /* The Modal (background) */
                                                            .modal {
                                                                display: none;
                                                                /* Hidden by default */
                                                                position: fixed;
                                                                /* Stay in place */
                                                                z-index: 1;
                                                                /* Sit on top */
                                                                padding-top: 100px;
                                                                /* Location of the box */
                                                                left: 0;
                                                                top: 0;
                                                                width: 100%;
                                                                /* Full width */
                                                                height: 100%;
                                                                /* Full height */
                                                                overflow: auto;
                                                                /* Enable scroll if needed */
                                                                background-color: rgb(0, 0, 0);
                                                                /* Fallback color */
                                                                background-color: rgba(0, 0, 0, 0.8);
                                                                /* Black w/ opacity */
                                                            }

                                                            /* Modal Content (image) */
                                                            .modal-content {
                                                                margin: auto;
                                                                display: block;
                                                                width: 80%;
                                                                opacity: 1 !important;
                                                                max-width: 1200px;
                                                            }

                                                            /* Caption of Modal Image */
                                                            .modal-caption {
                                                                margin: auto;
                                                                display: block;
                                                                width: 80%;
                                                                max-width: 1200px;
                                                                text-align: center;
                                                                color: white;
                                                                font-weight: 700;
                                                                font-size: 1em;
                                                                margin-top: 32px;
                                                            }

                                                            /* Add Animation */
                                                            .modal-content,
                                                            .modal-caption {
                                                                -webkit-animation-name: zoom;
                                                                -webkit-animation-duration: 0.6s;
                                                                animation-name: zoom;
                                                                animation-duration: 0.6s;
                                                            }

                                                            @-webkit-keyframes zoom {
                                                                from {
                                                                    -webkit-atransform: scale(0)
                                                                }

                                                                to {
                                                                    -webkit-transform: scale(1)
                                                                }
                                                            }

                                                            @keyframes zoom {
                                                                from {
                                                                    transform: scale(0)
                                                                }

                                                                to {
                                                                    transform: scale(1)
                                                                }
                                                            }

                                                            /* The Close Button */
                                                            .modal-close {
                                                                position: absolute;
                                                                top: 15px;
                                                                right: 35px;
                                                                color: #f1f1f1;
                                                                font-size: 40px;
                                                                font-weight: bold;
                                                                transition: 0.3s;
                                                            }

                                                            .modal-close:hover,
                                                            .modal-close:focus {
                                                                color: #bbb;
                                                                text-decoration: none;
                                                                cursor: pointer;
                                                            }
                                                        </style>
                                                        <script>
                                                          // Modal Setup
                                                          var modal = document.getElementById('modal');

                                                          var modalClose = document.getElementById('modal-close');
                                                          modalClose.addEventListener('click', function() { 
                                                            modal.style.display = "none";
                                                          });

                                                          // global handler
                                                          document.addEventListener('click', function (e) { 
                                                            if (e.target.className.indexOf('modal-target') !== -1) {
                                                                var img = e.target;
                                                                var modalImg = document.getElementById("modal-content");
                                                                var captionText = document.getElementById("modal-caption");
                                                                modal.style.display = "block";
                                                                modalImg.src = img.src;
                                                                captionText.innerHTML = img.alt;
                                                            }
                                                          });

                                                        </script>
                                                    </td>


                                                    <?php $ii++; ?>




                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        {{ $monthlyr->appends(request()->query())->links() }}

                                        <div class="col-md-12">
                                            <h4 class="pt-3 pb-4 text-center font-bold font-up danger-text"
                                                style="text-align:center;"><b>DISTRICT MONITORING COMMITTEES</b>
                                        </div>
                                        </h4>

                                        <table id="myTable" class="table table-bordered red-border text-center"
                                            style="margin-left:20px;">

                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;"><strong>Sr#</strong></th>
                                                    <th style="text-align:center;"><strong>District</strong></th>
                                                    {{-- <th style= "text-align:center;"><strong>Board</strong></th> --}}

                                                    <th class="my" style="text-align:center;">
                                                        <span class="hovertext"
                                                            data-hover="No. of Private Establishment Visited">
                                                            <strong># of Visitors</strong></span>
                                                    </th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="No. of PWDs Guided & Facilitated for applying job in Private Establishment">
                                                            <strong>PWDs guided for Private Job </strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover=" No. of PWDs who were placed in Private Establishments ">
                                                            <strong># of PWD Placed</strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="Database of PWDs employed in Private Sector maintained (Yes/No)">
                                                            <strong>Database Maintained for Private</strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="No. of meetings held with Chamber of Commerce & Industries">
                                                            <strong># of Meetings with Chamber</strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertext"
                                                            data-hover="Total Funds Collected / Deposited">
                                                            <strong>Funds Collected</strong></span></th>

                                                    <th style="text-align:center;"> <span class="hovertexta"
                                                            data-hover="How many Disability Certificate of PWDs employed in Private Establishment verified?"
                                                            style="">
                                                            <strong># of PWDs In Private</strong></span></th>


                                                </tr>
                                            </thead>



                                            <tbody>
                                                @foreach ($monthlyr as $month)
                                                <tr>
                                                    <td style="text-align:center;"> {{ $iii }}</td>
                                                    @foreach ($district as $distric)
                                                        @if ($month->district_id == $distric->id)
                                                            <td style="text-align:center;">{{ $distric->name }}</td>
                                                        @endif
                                                    @endforeach

                                                   <!--  @foreach ($dab as $dabs)
                                                        @if ($month->dab == $dabs->id)
                                                            <td style="text-align:center;">{{ $dabs->name }}</td>
                                                        @endif
                                                    @endforeach -->
                                                    <td style="text-align:center;">{{ $month->Establishment_Visited }}</td>
                                                    <td style="text-align:center;">{{ $month->Applying_Job_Private }}</td>
                                                    <td style="text-align:center;">{{ $month->Placed_Private }}</td>
                                                    <td style="text-align:center;">{{ $month->Employed_Sector }}</td>
                                                    <td style="text-align:center;">{{ $month->Meetings }}</td>
                                                    <td style="text-align:center;">{{ $month->Funds }}</td>
                                                    <td style="text-align:center;">{{ $month->Disability_Certificate }}
                                                    </td>
                                                </tr>
                                                <?php $iii++; ?>
                                                @endforeach
                                            </tbody>


                                        </table>
                                        {{ $monthlyr->appends(request()->query())->links() }}

                                    </div>
                                </div>
                            </div>
                        </div>

                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('#example').dataTable({
                                    "columnDefs": [{
                                        type: "phoneNumber",
                                        targets: 0
                                    }]
                                });
                            });

                            $("#date").datepicker({
                                format: "mm-yyyy",
                                startView: "months",
                                minViewMode: "months"
                            });
                        </script>

                        <div class="box col-sm-12 pb-0px margin-bottom:0px" style="">
                            <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                            <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
                            <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                        </div>

                    </div>
            </body>
            <script>
                $(document).ready(() => {
                    $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                        var href = $(e.currentTarget).data("href");
                        window.location = href;
                    });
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
