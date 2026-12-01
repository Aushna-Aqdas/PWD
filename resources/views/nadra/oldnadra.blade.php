<!doctype html>
<html lang="en">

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

     <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/layout.css" />
    <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
    <link rel="stylesheet" href="cam/cropper/cropper.css" />
    <meta name="csrf-token" content="content">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">



    {{-- dependent dropdown --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    {{-- Links for pagination --}}
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
    {{-- End Links for pagination --}}



</head>


<body>
    <nav style="background:#0E3E65" class="nav">
        <a style="text-align:center;" class="navbar-brand" href="">
            <i class="fa fa-home" style="color: white;"></i>

        </a>
        <div class="" id="navbarSupportedContent">
            <span class="navcenter mt-4"
                style="color: white; font-size: 2vw; text-align: center; padding: 30px; border: 1px;">PWD's</span>
            </ul>
        </div>
        </div>
    </nav>


    <?php
    $i = 1;
    ?>

    <div class="container mt-4" style="margin-left:20px;">
        <div class="card" style="width:1340px;">
            <div class="card-body">
                <div class="row">




                    <div class="col-md-12">
                        <h2 class="pt-2 pb-1 text-center font-bold font-up danger-text">LIST OF OLD PWD's DATA
                        </h2>
                        <h4 class="pt-2 pb-3 text-center font-bold font-up ">NUMBER OF OLD PWD's DATA : <b>{{$count}}</b>
                        </h4>
                    </div>

                    <table id="Btable" class="table table-bordered red-border text-center"
                        style="margin-left:20px; margin-right:20px; margin-top:20px;">
                        <thead>
                            <tr>
                                <th style="text-align:center;"><strong>Sr#</strong></th>
                                <th style="text-align:center;"><strong>Date</strong></th>
                                <th style="text-align:center;"><strong>CNIC</strong></th>
                                <th style="text-align:center;"><strong>First Name</strong></th>
                                <th style="text-align:center;"><strong> Last Name</strong></th>
                                <th style="text-align:center;"><strong>Date Of Birth </strong></th>
                                <th style="text-align:center;"><strong>Gender</strong></th>
                                <th style="text-align:center;"><strong>PCRDP No.</strong></th>
                                <th style="text-align:center;"><strong>New CNIC by Nadra</strong></th>
                                <th style="text-align:center;"><strong>Action</strong></th>
                            </tr>
                        </thead>


                        <tbody>
                            <?php
                            $i = 1;
                            ?>

                            <tr>
                                @foreach ($data as $dat)
                                    <form class="form-register" id="form-register" action="/nadrasave" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" value="{{ $board }}" id="board" name="board">
                                        <input type="hidden" value="{{ $date }}" id="date" name="date">


                                        <input type="hidden" value="{{ $dat->id }}" id="pwdpinfos_id"
                                            name="pwdpinfos_id">
                                        <input type="hidden" value="{{ $dat->uid }}" id="user_id" name="user_id">
                                        <input type="hidden" value="{{ $dat->cnic }}" id="prev_cnic"
                                            name="prev_cnic">
                                        <td style="text-align:center;"> {{ $i }}</td>

                                        <td style="text-align:center;"> {{ $date }}</td>

                                        <td style="text-align:center;">{{ $dat->cnic }}</td>

                                        <td style="text-align:center;">{{ $dat->fa }}</td>
                                        <td style="text-align:center;"> {{ $dat->la }}</td>
                                        <td style="text-align:center;"> {{ $dat->birth }}</td>
                                        <td style="text-align:center;"> {{ $dat->gen }}</td>
                                        <td style="text-align:center;">{{ $dat->pcrdp }} </td>
                                        <td style="text-align:center;"> <input type="number" id="new_cnic"
                                                name="new_cnic"></td>
                                        <td style="text-align:center;"><input type="submit" value="Submit"></td>


                            </tr>
                            <?php
                            
                            $i++; ?>
                        </tbody>
                        </form>
                        @endforeach


                    </table>
