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

            <head>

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
                        left: 0;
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
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <meta name="csrf-token" content="{{ csrf_token() }}">

                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
                {{-- dropdown yr-month --}}
                <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css"
                    rel="stylesheet">
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
                <script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>
                {{-- dropdown yr-month --}}
            </head>
            <style>
                @media screen and (max-width: 2000px) {

                    .card {
                        width: 1100px;
                        margin-left: 20px;

                    }

                    .dis {
                        margin-left: 30px;
                        font-size: 17px;
                    }

                    #myTable {

                        margin-left: 20px;

                    }

                    #date {

                        width: 100px;
                        height: 30px;
                    }

                }

                @media screen and (max-width: 500px) {

                    .card {
                        width: 350px;
                        margin-left: 0px;

                    }

                    .card-body {
                        width: 350px;
                        margin-left: 0px;

                    }

                    .dis {
                        margin-left: 0px;
                        font-size: 14px;
                    }

                    #myTable {

                        font-size: 4px;
                        margin-left: 0px;
                        margin-right: 10px;
                    }

                    #date {

                        width: 80px;
                        height: 20px;
                    }

                }
            </style>


            <body>


                <div class="wizard">

                    <div class="wizard-form">

                        <div class="alert alert-success alert-block" style="">
                            <button type="button" class="close" data-dismiss="alert"></button>

                        </div>


                        <?php
                        $i = 1;
                        ?>

                        <div class="container mt-5">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <form action="dmcr" method="post">
                                          @csrf
                                          <div class="col-md-12">
                                              <h4 class="dis pt-3 pb-4 text-center font-bold font-up danger-text">
                                                DISTRICT WISE CONSOLIDATED REPORT OF DISTRICT MONITORING COMMITTEES
                                                        (DMCs) FOR THE MONTH OF
                                                        <br><br>
                                                <input type="text" placeholder="Month/Yr" name="date" id="date" style="color:black; border: 1px solid black;" />
                                              

                                              <select name="district" id="district" class=" mb-4" style="border:2px solid black; width: 200px;">
                                                <option value="">Select District</option>
                                                @foreach ($district as $item)
                                                  <option value="{{$item->id}}">{{$item->name}}</option>
                                                @endforeach
                                              </select>
                                              <button type="submit" class="btn btn-success">Search</button>
                                            </h4>
                                          </div>
                                      </form>
                                        <table id="myTable" class="table table-bordered red-border text-center">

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
                                                            <strong>Database Maintainied for Private</strong></span></th>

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
                                                @foreach ($dmcs as $monthlyrep)
                                                    <tr>

                                                        <td style="text-align:center;"> {{ $i }}</td>
                                                        <?php
                                                        $i++;
                                                        ?>
                                                        @foreach ($district as $distric)
                                                            @if ($monthlyrep->district_id == $distric->id)
                                                                <td style="text-align:center;">{{ $distric->name }}</td>
                                                            @endif
                                                        @endforeach

                                                        {{-- @foreach ($board as $boards)
    @if ($monthlyrep->dab == $boards->id)
      <td style = "text-align:center;" >{{$boards->name}}</td>
      @endif
       @endforeach --}}
                                                        <td style="text-align:center;">
                                                            {{ $monthlyrep->Establishment_Visited }}</td>
                                                        <td style="text-align:center;">
                                                            {{ $monthlyrep->Applying_Job_Private }}</td>
                                                        <td style="text-align:center;">{{ $monthlyrep->Placed_Private }}
                                                        </td>
                                                        <td style="text-align:center;">{{ $monthlyrep->Employed_Sector }}
                                                        </td>
                                                        <td style="text-align:center;">{{ $monthlyrep->Meetings }}</td>
                                                        <td style="text-align:center;">{{ $monthlyrep->Funds }}</td>
                                                        <td style="text-align:center;">
                                                            {{ $monthlyrep->Disability_Certificate }}</td>
                                                @endforeach
                                            </tbody>


                                        </table>
                                        </table>
                                        {{ $dmcs->appends(request()->query())->links() }}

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
