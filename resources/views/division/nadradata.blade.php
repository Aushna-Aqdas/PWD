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
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/layout.css" />
    <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
    <link rel="stylesheet" href="cam/cropper/cropper.css" />
    <meta name="csrf-token" content="content">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>



    {{-- dependent dropdown --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    {{-- Links for pagination --}}
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
    {{-- End Links for pagination --}}

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css"
        rel="stylesheet">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>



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


    <form action="nadra" method="get">
        @csrf
        <div class="container mt-4" style="margin-left:250px;">
            <div class="card" style="width:700px;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">LIST OF DISTRICT-WISE BOARD

                            </h2>
                        </div>
                        <table id="myTable" class="table table-bordered red-border text-center"
                            style="margin-left:20px; margin-right:20px; margin-top:20px;">

                            <b style="padding:10px;"> Select Month </b>
                            <input onchange="this.form.submit()" type="text" name="month" id="month"
                                style="width:100px; height:30px;" />

    </form>
    <thead>
        <tr>
            <th style="text-align:center; width:50px"><strong>Sr#</strong></th>
            <th style="text-align:center;"><strong>District DAB</strong></th>
            <th style="text-align:center;"><strong>Total No. of Applications</strong></th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <?php
            $i = 0;
            $a = 1;
            ?>
            @while ($i < count($count))


                <th style="text-align:center;">{{ $a }}</th>
                <td style="text-align:left; width:200px;">{{ $count[$i]->board }} </td>
                <td style="text-align:center; width:200px;">

                    <?php
                    $date = DB::Table('appointments')
                        ->select('ddate')
                        ->distinct()
                        ->where('aboard', $count[$i]->aboard)
                        ->where('ddate', 'like', $month . '%')
                        ->get();
                    
                    $flag = 0;
                    $j = '0';
                    ?>
                    @if (count($date) > 0)
                        <div class="dropdown">
                            <button class="mb-4 btn-danger12 dropdown-toggle text-left"
                                style="cursor:pointer; border:none" id="dropdownMenuButton" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">{{ $count[$i]->c }}</button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">





                                @while ($j < count($date))
                                    <?php $flag = 1;
                                    ?>
                                    <a href="/nda/{{ $date[$j]->ddate }}/{{ $count[$i]->aboard }}" class='dropdown-item'
                                        style='cursor:pointer'>{{ $date[$j]->ddate }}</a>
                                    <?php $j++; ?>
                                @endwhile

                            </div>
                        </div>
                    @else
                        <?php $flag = 0; ?>
                        <a href=""><button class=' btn-danger12 text-left'
                                style='margin-bottom:20px;cursor:pointer'>
                                {{ $count[$i]->c }}</button></a><br />
                    @endif

                    </div>
                    </div>

                </td>
        </tr>

        <?php $i++;
        $a++;
        ?>


        @endwhile
    </tbody>
    </table>

    <script type="text/javascript">
        $("#month").datepicker({
            format: "yyyy-mm",
            startView: "months",
            minViewMode: "months"
        });
    </script>
