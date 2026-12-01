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
            </head>
            <style>
                @media screen and (max-width: 2000px) {

                    .card {
                        width: 1000px;
                        margin-left: 60px;

                    }

                    .dis {
                        margin-left: 30px;
                        font-size: 20px;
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
                        font-size: 18px;
                    }

                    #myTable {

                        font-size: 7px;
                        margin-left: 0px;
                        margin-right: 10px;
                    }

                    #date {

                        width: 80px;
                        height: 20px;
                    }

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

            <body>
                <div class="wizard">

                    <div class="wizard-form">

                        <div class="alert alert-success alert-block" style="">
                            <button type="button" class="close" data-dismiss="alert"></button>

                        </div>


                        <?php
                        $i = 1;
                        ?>

                        <div class="container">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                      <form action="dcrcshow" method="post">
                                        @csrf
                                        <div class="col-md-12">
                                            <h4 class="dis pt-3 pb-4 text-center font-bold font-up danger-text">
                                              DISTRICT WISE CONSOLIDATED PROGRESS REPORT OF DCRC FOR THE MONTH OF <br>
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

                                        <table id="myTable" class="table table-bordered text-center">

                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;"><strong>Sr#</strong></th>
                                                    <th style="text-align:center;"><strong>District</strong></th>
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
                                                @foreach ($dcrcs as $dcrc)
                                                    <tr>
                                                        <td style="text-align:center;"> {{ $i }}</td>
                                                        @foreach ($district as $distric)
                                                            @if ($dcrc->district_id == $distric->id)
                                                                <td style="text-align:center;">{{ $distric->name }}</td>
                                                            @endif
                                                        @endforeach
                                                        <td style="text-align:center;">{{ $dcrc->Complaints_Filed }}</td>
                                                        <td style="text-align:center;">{{ $dcrc->Complaints_Received }}</td>
                                                        <td style="text-align:center;">{{ $dcrc->Pending_Complaints }}</td>
                                                        <td style="text-align:center;">{{ $dcrc->Referred_PCRDP }}</td>
                                                        <td style="text-align:center;">
                                                          <img class="modal-target" alt="missing"
                                                              src="images/monthlyreports/{{$dcrc->momfile}}" style="width:100%; height:70px;"  />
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
                                                        <?php $i++; ?>
                                                @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                        {{ $dcrcs->appends(request()->query())->links() }}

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
