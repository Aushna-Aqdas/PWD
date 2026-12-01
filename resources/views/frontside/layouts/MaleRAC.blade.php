@extends('frontside.layouts.app')

<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.css">
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/3.3.7/paper/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js">
</script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

@section('style')
    <style>
        body {
            padding: 15px;
        }

        .table-hideable td,
        .table-hideable th {
            width: auto;
            transition: width .5s, margin .5s;
        }

        .btn-condensed.btn-condensed {
            padding: 0 5px;
            box-shadow: none;
        }

        /* use class to have a little animation */
        .hide-col {
            width: 0px !important;
            height: 0px !important;
            display: block !important;
            overflow: hidden !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
        }

        .sidbarContainer {

            /* height: 160% !important; */
            position: absolute !important;
            top: 0px;
        }

        @media only screen and (max-width : 700px) {
            .sidbarContainer {
                /* height:0% !important; */
                position: relative !important;
                top: 0%;
            }

            #logo {
                display: none !important;
            }

            .right-float {
                float: right !important;
            }

            .top {

                margin-top: 20% !important;
            }

            .margin-left {
                margin-left: 0% !important
            }

            .px-4 {

                padding-right: 0 !important;

            }

            .grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                grid-auto-rows: minmax(50px, auto);
                /*  margin-left:15px !important; */
                /* grid-gap: 10px; */
                align-items: center;
            }


        }

        .col-md-3 {
            padding-left: 0px !important;
        }

        /* .margin-left{
          margin-left:17.8%;
       } */
        .margin-left-bottom {
            margin-left: 18.8%;
        }

        .top {
            margin-top: 2%;
        }

        .circle {
            width: 100%;
            height: 200px;
            border-radius: 50%;
            background: blue;
        }

        #container {
            width: 400%;
            height: 50%;
        }

        .card-img-top {
            width: 200%;
            height: 15vw;
            object-fit: cover;
        }

        .custom-card {

            width: 200%;
            height: 40%;
            border-radius: 05%;
            background-color: #fff;
        }

        .rounded {
            border-radius: 1.25rem !important;
        }

        .px-4 {
            padding-right: 5.5rem !important;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
            grid-auto-rows: minmax(100px, auto);
            grid-gap: 10px;
        }

        .w-75 {
            width: 90% !important;
        }

        .card-image-top {
            display: flex;
            justify-content: center;
        }

        .fontsize {
            font-size: 12px !important;
        }

        #sub_header {
            display: none;
        }

        #calendar {
            width: 100% !important;
            height: 70% !important;
        }

        .fc-view {
            height: 400px;
            overflow-x: auto;
        }

        .fc-view-container {
            height: 400px;
            overflow-x: auto;
        }

        .fc-left h2 {
            color: #0e3e66 !important;
        }

        .btn {
            width: 100% !important;
            font-size: 18px;
            background-color: white;


            color: #0e3e66;
            border-radius: 0%;
        }

        .btn:hover {
            background-color: #0e3e66;
            outline-color: white;
            color: white;
        }

        .fc-row .fc-week .fc-widget-content {
            height: 20px !important;
        }

        .color {
            background-color: #b4583b;
            color: white;
        }

        .subcol {
            background-color: #2a377b;
            color: white;
        }

        #header {
            display: none;
        }

        #sidebar {
            display: none;
        }

        .table-wrapper-2 {
            display: block;
            max-height: 600px;
            overflow-y: auto;
            overflow-x: auto;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            width: 100%;
        }
    </style>
@endsection
@section('content')
    <div class="container">
        <div style="width:150px;">
            <a class="btn btn-success m-2" href="/director/dabsdashboard" >RETURN BACK </a>
        </div>
        <div class="card margin-left rounded-0 top">

            <div class="card-header d-flex justify-content-center text-white" style="background-color:#832f2c;">
                <h4> Disability Assessment Board(DAB) Report After Completion </h4>
            </div>
            <div class="card-header" style="background-color:#eac193;">

            </div>
            <div class="card-header">
                
                <div class="row">
                    <div class="col-md-20">
                        @foreach ($pwds as $pwd)
                            <b>
                                <h1>Total PWDs: {{ $pwd->pwd }}</h1>
                            </b>
                        @endforeach
                    </div>
                </div>
            </div>
            @if ($req == 'Male')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="2" class="color" style="text-align: center">Physical Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Visual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Hearing Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Von-Willebrand</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th>
                            <th class="subcol" style="text-align: center">Not Define</th>
                        </tr>
                        <?php
                                    $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $phy +=         $totaldab->phy;
                                        $mphy +=        $totaldab->mphy;

                                        $vis +=         $totaldab->vis;
                                        $mvis +=        $totaldab->mvis;

                                        $intellectual += $totaldab->intellectual;
                                        $mintellectual += $totaldab->mintellectual;

                                        $hearning +=    $totaldab->hearning;
                                        $mhearning +=    $totaldab->mhearning;

                                        $willibrand +=    $totaldab->willibrand;
                                        $mwillibrand +=    $totaldab->mwillibrand;

                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                                    }

                        ?>
                        <tr>
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">{{$phy}}</th>
                            <th class="subcol" style="text-align: center">{{$mphy}}</th>
                            <th class="subcol" style="text-align: center">{{$vis}}</th>
                            <th class="subcol" style="text-align: center">{{$mvis}}</th>
                            <th class="subcol" style="text-align: center">{{$hearning}}</th>
                            <th class="subcol" style="text-align: center">{{$mhearning}}</th>
                            <th class="subcol" style="text-align: center">{{$intellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$mintellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$willibrand}}</th>
                            <th class="subcol" style="text-align: center">{{$mwillibrand}}</th>
                            <th class="subcol" style="text-align: center">{{$fittowork}}</th>
                            <th class="subcol" style="text-align: center">{{$notfittowork}}</th>
                            <th class="subcol" style="text-align: center">{{$notdefinefittowork}}</th>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                <td><a >{{ $totaldab->phy }}</a></td>

                                <td><a >{{ $totaldab->mphy }}</a></td>


                                <td><a >{{ $totaldab->vis }}</a></td>
                                <td><a >{{ $totaldab->mvis }}</a></td>

                                <td><a >{{ $totaldab->hearning }}</a></td>
                                <td><a >{{ $totaldab->mhearning }}</a></td>

                                <td><a >{{ $totaldab->intellectual }}</a></td>
                                <td><a>{{ $totaldab->mintellectual }}</a></td>

                                <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a >{{ $totaldab->mwillibrand }}</a></td>

                                <td><a >{{ $totaldab->fittowork }}</a></td>
                                <td><a >{{ $totaldab->notfittowork }}</a></td>
                                <td><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>  
            @elseif ($req == 'Female')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="2" class="color" style="text-align: center">Physical Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Visual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Hearing Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Von-Willebrand</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th>
                            <th class="subcol" style="text-align: center">Not Define</th>
                        </tr>
                        
                        @php
                            $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                        foreach($totaldabs as $totaldab)
                        {
                            $phy +=         $totaldab->phy;
                            $fphy +=        $totaldab->fphy;
                            $vis +=         $totaldab->vis;
                            $fvis +=        $totaldab->fvis;
                            $intellectual += $totaldab->intellectual;
                            $fintellectual += $totaldab->fintellectual;
                            $hearning +=    $totaldab->hearning;
                            $fhearning +=    $totaldab->fhearning;
                            $willibrand +=    $totaldab->willibrand;
                            $fwillibrand +=    $totaldab->fwillibrand;
                            $fittowork +=    $totaldab->fittowork;
                            $notfittowork +=    $totaldab->notfittowork;
                            $notdefinefittowork +=    $totaldab->notdefinefittowork;
                        }
                        @endphp
                        <tr>
                            <td style=" " colspan="2">Total Count:</td>
                            <td style=" "><a >{{ $phy }}</a></td>
                            <td style=" "><a >{{ $fphy }}</a></td>
                            <td style=" "><a >{{ $vis }}</a></td>
                            <td style=" "><a >{{ $fvis }}</a></td>
                            <td style=" "><a >{{ $hearning }}</a></td>
                            <td style=" "><a >{{ $fhearning }}</a></td>
                            <td style=" "><a >{{ $intellectual }}</a></td>
                            <td style=" "><a >{{ $fintellectual }}</a></td>
                            <td style=" "><a >{{ $willibrand }}</a></td>
                            <td style=" "><a >{{ $fwillibrand }}</a></td>
                            <td style=" "><a >{{ $fittowork }}</a></td>
                            <td style=" "><a >{{ $notfittowork }}</a></td>
                            <td style=" "><a >{{ $notdefinefittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                <td><a >{{ $totaldab->phy }}</a></td>
                                <td><a >{{ $totaldab->fphy }}</a></td>


                                <td><a >{{ $totaldab->vis }}</a></td>
                                <td><a >{{ $totaldab->fvis }}</a></td>

                                <td><a >{{ $totaldab->hearning }}</a></td>
                                <td><a >{{ $totaldab->fhearning }}</a></td>

                                <td><a >{{ $totaldab->intellectual }}</a></td>
                                <td><a >{{ $totaldab->fintellectual }}</a></td>

                                <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a >{{ $totaldab->fwillibrand }}</a></td>

                                <td><a >{{ $totaldab->fittowork }}</a></td>
                                <td><a >{{ $totaldab->notfittowork }}</a></td>
                                <td><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @elseif ($req == 'Transgender')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="2" class="color" style="text-align: center">Physical Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Visual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Hearing Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Von-Willebrand</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th>
                            <th class="subcol" style="text-align: center">Not Define</th>
                        </tr>
                        
                        @php
                            $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                        foreach($totaldabs as $totaldab)
                        {
                            $phy +=         $totaldab->phy;
                            $tphy +=        $totaldab->tphy;
                            $vis +=         $totaldab->vis;
                            $tvis +=        $totaldab->tvis;
                            $intellectual += $totaldab->intellectual;
                            $tintellectual += $totaldab->tintellectual;
                            $hearning +=    $totaldab->hearning;
                            $thearning +=    $totaldab->thearning;
                            $willibrand +=    $totaldab->willibrand;
                            $twillibrand +=    $totaldab->twillibrand;
                            $fittowork +=    $totaldab->fittowork;
                            $notfittowork +=    $totaldab->notfittowork;
                            $notdefinefittowork +=    $totaldab->notdefinefittowork;
                        }
                        @endphp
                        <tr>
                            <td style=" " colspan="2">Total Count:</td>
                            <td style=" "><a >{{ $phy }}</a></td>
                            <td style=" "><a >{{ $tphy }}</a></td>
                            <td style=" "><a >{{ $vis }}</a></td>
                            <td style=" "><a >{{ $tvis }}</a></td>
                            <td style=" "><a >{{ $hearning }}</a></td>
                            <td style=" "><a >{{ $thearning }}</a></td>
                            <td style=" "><a >{{ $intellectual }}</a></td>
                            <td style=" "><a >{{ $tintellectual }}</a></td>
                            <td style=" "><a >{{ $willibrand }}</a></td>
                            <td style=" "><a >{{ $twillibrand }}</a></td>
                            <td style=" "><a >{{ $fittowork }}</a></td>
                            <td style=" "><a >{{ $notfittowork }}</a></td>
                            <td style=" "><a >{{ $notdefinefittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                <td><a >{{ $totaldab->phy }}</a></td>
                                <td><a >{{ $totaldab->tphy }}
                                    </a></td>


                                <td><a >{{ $totaldab->vis }}</a></td>
                                <td><a >{{ $totaldab->tvis }}</a></td>

                                <td><a >{{ $totaldab->hearning }}</a></td>
                                <td><a >{{ $totaldab->thearning }}</a></td>

                                <td><a >{{ $totaldab->intellectual }}</a></td>
                                <td><a >{{ $totaldab->tintellectual }}</a></td>

                                <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a >{{ $totaldab->twillibrand }}</a></td>

                                <td><a >{{ $totaldab->fittowork }}</a></td>
                                <td><a >{{ $totaldab->notfittowork }}</a></td>
                                <td><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Year --}}
            {{-- year --}}

            {{-- @elseif ($year == 'year')
            <div style="width:150px;">
                <form action="/director/pdfquery" method="POST">
                    @csrf
                    <input type="hidden" name="req" value="{{$req}}">
                    <button type="submit" class="btn btn-primary">
                        PDF FILE
                    </button>
                </form>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <style>
                        thead tr:nth-child(1) th { position: sticky; top: 0; }
                        thead tr:nth-child(2) th { position: sticky; top: 68px; }
                        thead tr:nth-child(3) th { position: sticky; top: 108px; }
                    </style>
                    <thead>
                        <tr class="sticky-top position-sticky">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="1" class="color" style="text-align: center">Total PWDs</th>

                            <th colspan="4" class="color" style="text-align: center">Physical Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Visual Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Hearing Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Fit to Work</th>
                        </tr>
                        <tr class="sticky-top position-sticky">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol"></th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th>
                        </tr>
                        <?php 
                                    $totalpwd = $phy = $absphy = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $phy +=         $totaldab->phy;
                                        $absphy +=      $totaldab->absphy;
                                        $mphy +=        $totaldab->mphy;
                                        $fphy +=        $totaldab->fphy;
                                        $tphy +=        $totaldab->tphy;
                                        $vis +=         $totaldab->vis;
                                        $visab +=       $totaldab->visab;
                                        $mvis +=        $totaldab->mvis;
                                        $fvis +=        $totaldab->fvis;
                                        $tvis +=        $totaldab->tvis;

                                        $intellectual += $totaldab->intellectual;
                                        $intellectualabs += $totaldab->intellectualabs;
                                        $mintellectual += $totaldab->mintellectual;
                                        $fintellectual += $totaldab->fintellectual;
                                        $tintellectual += $totaldab->tintellectual;

                                        $hearning +=    $totaldab->hearning;
                                        $mhearning +=    $totaldab->mhearning;
                                        $fhearning +=    $totaldab->fhearning;
                                        $thearning +=    $totaldab->thearning;
                                        $hearningabs += $totaldab->hearningabs;
                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                    }
                                    
                        ?>
                        <tr class="sticky-top position-sticky">
                            <th class="subcol" colspan="2" style="text-align: center">Total Count</th>
                            <th class="subcol" style="text-align: center">{{$totalpwd}}</th>

                            <th class="subcol" style="text-align: center">{{$phy}}</th>
                            <th class="subcol" style="text-align: center">{{$absphy}}</th>
                            <th class="subcol" style="text-align: center">{{$mphy}}</th>
                            <th class="subcol" style="text-align: center">{{$fphy}}</th>
                            <th class="subcol" style="text-align: center">{{$tphy}}</th>

                            <th class="subcol" style="text-align: center">{{$vis}}</th>
                            <th class="subcol" style="text-align: center">{{$visab}}</th>
                            <th class="subcol" style="text-align: center">{{$mvis}}</th>
                            <th class="subcol" style="text-align: center">{{$fvis}}</th>
                            <th class="subcol" style="text-align: center">{{$tvis}}</th>

                            <th class="subcol" style="text-align: center">{{$hearning}}</th>
                            <th class="subcol" style="text-align: center">{{$hearningabs}}</th>
                            <th class="subcol" style="text-align: center">{{$mhearning}}</th>
                            <th class="subcol" style="text-align: center">{{$fhearning}}</th>
                            <th class="subcol" style="text-align: center">{{$thearning}}</th>

                            <th class="subcol" style="text-align: center">{{$intellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$intellectualabs}}</th>
                            <th class="subcol" style="text-align: center">{{$mintellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$fintellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$tintellectual}}</th>

                            <th class="subcol" style="text-align: center">{{$fittowork}}</th>
                            <th class="subcol" style="text-align: center">{{$notfittowork}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    <td>
                                       <a href="{{ route('director.pwddab', $totaldab->bid) }}">{{ $totaldab->totalpwd }}
                                    </td>
                                    <td>{{ $totaldab->phy }}</td>
                                    <td>{{ $totaldab->absphy }}
                                    </td>
                                    <td>{{ $totaldab->mphy }}
                                    </td>
                                    <td>{{ $totaldab->fphy }}
                                    </td>
                                    <td>{{ $totaldab->tphy }}
                                        
                                    </td>
                                    
                                    
                                    <td>{{ $totaldab->vis }}
                                    </td>
                                    <td>{{ $totaldab->visab }}</td>
                                    <td>{{ $totaldab->mvis }}
                                    </td>
                                    <td>{{ $totaldab->fvis }}
                                    </td>
                                    <td>{{ $totaldab->tvis }}
                                    </td>
                                    <?php
                                    $hear = 0;
                                    $hearabs = 0;
                                    $fhear = 0;
                                    $mhear = 0;
                                    $thear = 0;
                                    ?>
                                    
                                    <td>{{ $totaldab->hearning }}
                                    </td>
                                    <td>{{ $totaldab->hearningabs }}</td>
                                    <td>{{ $totaldab->mhearning }}
                                    </td>
                                    <td>{{ $totaldab->fhearning }}
                                    </td>
                                    <td>{{ $totaldab->thearning }}
                                    </td>
                                    
                                    <td>{{ $totaldab->intellectual }}
                                    </td>
                                    <td>{{ $totaldab->intellectualabs }}</td>
                                    <td>{{ $totaldab->mintellectual }}
                                    </td>
                                    <td>{{ $totaldab->fintellectual }}
                                    </td>
                                    <td>{{ $totaldab->tintellectual }}
                                    </td>
                                    <td>{{ $totaldab->fittowork }}
                                    </td>
                                    <td>{{ $totaldab->notfittowork }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div> --}}

            {{-- year --}}
            {{-- @elseif ($age == 'age')
            <div style="width:150px;">
                <form action="/director/pdfquery" method="POST">
                    @csrf
                    <input type="hidden" name="req" value="{{$req}}">
                    <button type="submit" class="btn btn-primary">
                        PDF FILE
                    </button>
                </form>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <style>
                        thead tr:nth-child(1) th { position: sticky; top: 0; }
                        thead tr:nth-child(2) th { position: sticky; top: 68px; }
                        thead tr:nth-child(3) th { position: sticky; top: 108px; }
                    </style>
                    <thead>
                        <tr class="sticky-top position-sticky">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="1" class="color" style="text-align: center">Total PWDs</th>

                            <th colspan="4" class="color" style="text-align: center">Physical Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Visual Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Hearing Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Fit to Work</th>
                        </tr>
                        <tr class="sticky-top position-sticky">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol"></th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Absent</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>

                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th>
                        </tr>
                        <?php 
                                    $totalpwd = $phy = $absphy = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $phy +=         $totaldab->phy;
                                        $absphy +=      $totaldab->absphy;
                                        $mphy +=        $totaldab->mphy;
                                        $fphy +=        $totaldab->fphy;
                                        $tphy +=        $totaldab->tphy;
                                        $vis +=         $totaldab->vis;
                                        $visab +=       $totaldab->visab;
                                        $mvis +=        $totaldab->mvis;
                                        $fvis +=        $totaldab->fvis;
                                        $tvis +=        $totaldab->tvis;

                                        $intellectual += $totaldab->intellectual;
                                        $intellectualabs += $totaldab->intellectualabs;
                                        $mintellectual += $totaldab->mintellectual;
                                        $fintellectual += $totaldab->fintellectual;
                                        $tintellectual += $totaldab->tintellectual;

                                        $hearning +=    $totaldab->hearning;
                                        $mhearning +=    $totaldab->mhearning;
                                        $fhearning +=    $totaldab->fhearning;
                                        $thearning +=    $totaldab->thearning;
                                        $hearningabs += $totaldab->hearningabs;
                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                    }
                                    
                        ?>
                        <tr class="sticky-top position-sticky">
                            <th class="subcol" colspan="2" style="text-align: center">Total Count</th>
                            <th class="subcol" style="text-align: center">{{$totalpwd}}</th>

                            <th class="subcol" style="text-align: center">{{$phy}}</th>
                            <th class="subcol" style="text-align: center">{{$absphy}}</th>
                            <th class="subcol" style="text-align: center">{{$mphy}}</th>
                            <th class="subcol" style="text-align: center">{{$fphy}}</th>
                            <th class="subcol" style="text-align: center">{{$tphy}}</th>

                            <th class="subcol" style="text-align: center">{{$vis}}</th>
                            <th class="subcol" style="text-align: center">{{$visab}}</th>
                            <th class="subcol" style="text-align: center">{{$mvis}}</th>
                            <th class="subcol" style="text-align: center">{{$fvis}}</th>
                            <th class="subcol" style="text-align: center">{{$tvis}}</th>

                            <th class="subcol" style="text-align: center">{{$hearning}}</th>
                            <th class="subcol" style="text-align: center">{{$hearningabs}}</th>
                            <th class="subcol" style="text-align: center">{{$mhearning}}</th>
                            <th class="subcol" style="text-align: center">{{$fhearning}}</th>
                            <th class="subcol" style="text-align: center">{{$thearning}}</th>

                            <th class="subcol" style="text-align: center">{{$intellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$intellectualabs}}</th>
                            <th class="subcol" style="text-align: center">{{$mintellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$fintellectual}}</th>
                            <th class="subcol" style="text-align: center">{{$tintellectual}}</th>

                            <th class="subcol" style="text-align: center">{{$fittowork}}</th>
                            <th class="subcol" style="text-align: center">{{$notfittowork}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    <td>
                                       <a href="{{ route('director.pwddab', $totaldab->bid) }}">{{ $totaldab->totalpwd }}
                                    </td>
                                    <td>{{ $totaldab->phy }}</td>
                                    <td>{{ $totaldab->absphy }}
                                    </td>
                                    <td>{{ $totaldab->mphy }}
                                    </td>
                                    <td>{{ $totaldab->fphy }}
                                    </td>
                                    <td>{{ $totaldab->tphy }}
                                        
                                    </td>
                                    
                                    
                                    <td>{{ $totaldab->vis }}
                                    </td>
                                    <td>{{ $totaldab->visab }}</td>
                                    <td>{{ $totaldab->mvis }}
                                    </td>
                                    <td>{{ $totaldab->fvis }}
                                    </td>
                                    <td>{{ $totaldab->tvis }}
                                    </td>
                                    <?php
                                    $hear = 0;
                                    $hearabs = 0;
                                    $fhear = 0;
                                    $mhear = 0;
                                    $thear = 0;
                                    ?>
                                    
                                    <td>{{ $totaldab->hearning }}
                                    </td>
                                    <td>{{ $totaldab->hearningabs }}</td>
                                    <td>{{ $totaldab->mhearning }}
                                    </td>
                                    <td>{{ $totaldab->fhearning }}
                                    </td>
                                    <td>{{ $totaldab->thearning }}
                                    </td>
                                    
                                    <td>{{ $totaldab->intellectual }}
                                    </td>
                                    <td>{{ $totaldab->intellectualabs }}</td>
                                    <td>{{ $totaldab->mintellectual }}
                                    </td>
                                    <td>{{ $totaldab->fintellectual }}
                                    </td>
                                    <td>{{ $totaldab->tintellectual }}
                                    </td>
                                    <td>{{ $totaldab->fittowork }}
                                    </td>
                                    <td>{{ $totaldab->notfittowork }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div> --}}
            @elseif ($req == 'Notdefined')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Physical Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Visual Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Hearing Impaired</th>

                            <th colspan="4" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center">Von-Willebrand</th>
                            
                            <th colspan="1" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Not Define</th>
                        </tr>
                        @php
                            $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                        foreach($totaldabs as $totaldab)
                        {
                            $totalpwd +=    $totaldab->totalpwd;
                            $phy +=         $totaldab->phy;
                            $mphy +=        $totaldab->mphy;
                            $fphy +=        $totaldab->fphy;
                            $tphy +=        $totaldab->tphy;
                            $vis +=         $totaldab->vis;
                            $mvis +=        $totaldab->mvis;
                            $fvis +=        $totaldab->fvis;
                            $tvis +=        $totaldab->tvis;
                            $intellectual += $totaldab->intellectual;
                            $mintellectual += $totaldab->mintellectual;
                            $fintellectual += $totaldab->fintellectual;
                            $tintellectual += $totaldab->tintellectual;
                            $hearning +=    $totaldab->hearning;
                            $mhearning +=    $totaldab->mhearning;
                            $fhearning +=    $totaldab->fhearning;
                            $thearning +=    $totaldab->thearning;
                            $willibrand +=    $totaldab->willibrand;
                            $mwillibrand +=    $totaldab->mwillibrand;
                            $fwillibrand +=    $totaldab->fwillibrand;
                            $twillibrand +=    $totaldab->twillibrand;
                            $notdefinefittowork +=    $totaldab->notdefinefittowork;

                        }
                        @endphp
                        <tr>
                            <td style=" " colspan="2">Total Count:</td>
                            <td style=" "><a >{{ $phy }}</a></td>
                            <td style=" "><a >{{ $mphy }}</a></td>
                            <td style=" "><a >{{ $fphy }}</a></td>
                            <td style=" "><a >{{ $tphy }}</a></td>
                            <td style=" "><a >{{ $vis }}</a></td>
                            <td style=" "><a >{{ $mvis }}</a></td>
                            <td style=" "><a >{{ $fvis }}</a></td>
                            <td style=" "><a >{{ $tvis }}</a></td>
                            <td style=" "><a >{{ $hearning }}</a></td>
                            <td style=" "><a >{{ $mhearning }}</a></td>
                            <td style=" "><a >{{ $fhearning }}</a></td>
                            <td style=" "><a >{{ $thearning }}</a></td>
                            <td style=" "><a >{{ $intellectual }}</a></td>
                            <td style=" "><a >{{ $mintellectual }}</a></td>
                            <td style=" "><a >{{ $fintellectual }}</a></td>
                            <td style=" "><a >{{ $tintellectual }}</a></td>
                            <td style=" "><a >{{ $willibrand }}</a></td>
                            <td style=" "><a >{{ $mwillibrand }}</a></td>
                            <td style=" "><a >{{ $fwillibrand }}</a></td>
                            <td style=" "><a >{{ $twillibrand }}</a></td>
                            <td style=" "><a >{{ $notdefinefittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                <td><a >{{ $totaldab->phy }}</a></td>

                                <td><a >{{ $totaldab->mphy }}</a></td>
                                <td><a >{{ $totaldab->fphy }}</a></td>
                                <td><a >{{ $totaldab->tphy }}
                                    </a></td>


                                <td><a >{{ $totaldab->vis }}</a></td>
                                <td><a >{{ $totaldab->mvis }}</a></td>
                                <td><a >{{ $totaldab->fvis }}</a></td>
                                <td><a >{{ $totaldab->tvis }}</a></td>

                                <td><a >{{ $totaldab->hearning }}</a></td>
                                <td><a >{{ $totaldab->mhearning }}</a></td>
                                <td><a >{{ $totaldab->fhearning }}</a></td>
                                <td><a >{{ $totaldab->thearning }}</a></td>

                                <td><a >{{ $totaldab->intellectual }}</a></td>
                                <td><a>{{ $totaldab->mintellectual }}</a></td>
                                <td><a >{{ $totaldab->fintellectual }}</a></td>
                                <td><a >{{ $totaldab->tintellectual }}</a></td>

                                <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td><a >{{ $totaldab->twillibrand }}</a></td>

                                <td ><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @elseif ($req == 'Yes')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center; font-size:13px;">District</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:13px;">DAB</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:13px;">Physical Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:13px;">Visual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:13px;">Hearing Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:13px;">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:13px;">Von-Willebrand</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:13px;">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Transgender</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Transgender</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Transgender</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Transgender</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Transgender</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Yes</th>
                        </tr>
                        @php
                            $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                        foreach($totaldabs as $totaldab)
                        {
                            $totalpwd +=    $totaldab->totalpwd;
                            $phy +=         $totaldab->phy;
                            $mphy +=        $totaldab->mphy;
                            $fphy +=        $totaldab->fphy;
                            $tphy +=        $totaldab->tphy;
                            $vis +=         $totaldab->vis;
                            $mvis +=        $totaldab->mvis;
                            $fvis +=        $totaldab->fvis;
                            $tvis +=        $totaldab->tvis;
                            $intellectual += $totaldab->intellectual;
                            $mintellectual += $totaldab->mintellectual;
                            $fintellectual += $totaldab->fintellectual;
                            $tintellectual += $totaldab->tintellectual;
                            $hearning +=    $totaldab->hearning;
                            $mhearning +=    $totaldab->mhearning;
                            $fhearning +=    $totaldab->fhearning;
                            $thearning +=    $totaldab->thearning;
                            $willibrand +=    $totaldab->willibrand;
                            $mwillibrand +=    $totaldab->mwillibrand;
                            $fwillibrand +=    $totaldab->fwillibrand;
                            $twillibrand +=    $totaldab->twillibrand;
                            $fittowork +=    $totaldab->fittowork;
                        }
                        @endphp
                        <tr>
                            <td style="font-size: 12px; " colspan="2">Total Count:</td>
                            <td style="font-size: 12px; "><a >{{ $phy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mphy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fphy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $tphy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $vis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mvis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fvis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $tvis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $hearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mhearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fhearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $thearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $intellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mintellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fintellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $tintellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $willibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mwillibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fwillibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $twillibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                <td><a >{{ $totaldab->phy }}</a></td>

                                <td><a >{{ $totaldab->mphy }}</a></td>
                                <td><a >{{ $totaldab->fphy }}</a></td>
                                <td><a >{{ $totaldab->tphy }}
                                    </a></td>


                                <td><a >{{ $totaldab->vis }}</a></td>
                                <td><a >{{ $totaldab->mvis }}</a></td>
                                <td><a >{{ $totaldab->fvis }}</a></td>
                                <td><a >{{ $totaldab->tvis }}</a></td>

                                <td><a >{{ $totaldab->hearning }}</a></td>
                                <td><a >{{ $totaldab->mhearning }}</a></td>
                                <td><a >{{ $totaldab->fhearning }}</a></td>
                                <td><a >{{ $totaldab->thearning }}</a></td>

                                <td><a >{{ $totaldab->intellectual }}</a></td>
                                <td><a>{{ $totaldab->mintellectual }}</a></td>
                                <td><a >{{ $totaldab->fintellectual }}</a></td>
                                <td><a >{{ $totaldab->tintellectual }}</a></td>

                                <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td><a >{{ $totaldab->twillibrand }}</a></td>

                                <td ><a >{{ $totaldab->fittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Fit No --}}
            @elseif ($req == 'No')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center; font-size: 13px;">District</th>
                            <th colspan="1" class="color" style="text-align: center; font-size: 13px;">DAB</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 13px;">Physical Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 13px;">Visual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 13px;">Hearing Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 13px;">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 13px;">Von-Willebrand</th>
                            <th class="color"             style="text-align: center; font-size: 13px;">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px;">No</th>
                        </tr>
                        @php
                            $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                        foreach($totaldabs as $totaldab)
                        {
                            $totalpwd +=    $totaldab->totalpwd;
                            $phy +=         $totaldab->phy;
                            $mphy +=        $totaldab->mphy;
                            $fphy +=        $totaldab->fphy;
                            $tphy +=        $totaldab->tphy;
                            $vis +=         $totaldab->vis;
                            $mvis +=        $totaldab->mvis;
                            $fvis +=        $totaldab->fvis;
                            $tvis +=        $totaldab->tvis;
                            $intellectual += $totaldab->intellectual;
                            $mintellectual += $totaldab->mintellectual;
                            $fintellectual += $totaldab->fintellectual;
                            $tintellectual += $totaldab->tintellectual;
                            $hearning +=    $totaldab->hearning;
                            $mhearning +=    $totaldab->mhearning;
                            $fhearning +=    $totaldab->fhearning;
                            $thearning +=    $totaldab->thearning;
                            $willibrand +=    $totaldab->willibrand;
                            $mwillibrand +=    $totaldab->mwillibrand;
                            $fwillibrand +=    $totaldab->fwillibrand;
                            $twillibrand +=    $totaldab->twillibrand;
                            $notfittowork +=    $totaldab->notfittowork;
                        }
                        @endphp
                        <tr>
                            <td style="font-size: 12px; " colspan="2">Total Count:</td>
                            <td style="font-size: 12px; "><a >{{ $phy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mphy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fphy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $tphy }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $vis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mvis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fvis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $tvis }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $hearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mhearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fhearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $thearning }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $intellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mintellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fintellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $tintellectual }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $willibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $mwillibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $fwillibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $twillibrand }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $notfittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td style="font-size: 12px; ">{{ $totaldab->dname }}</td>
                                <td style="font-size: 12px; ">{{ $totaldab->bname }}</td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->phy }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->mphy }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->fphy }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->tphy }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->vis }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->mvis }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->fvis }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->tvis }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->hearning }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->mhearning }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->fhearning }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->thearning }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->intellectual }}</a></td>
                                <td style="font-size: 12px; "><a>{{ $totaldab->mintellectual }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->fintellectual }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->tintellectual }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->willibrand }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->twillibrand }}</a></td>
                                <td style="font-size: 12px; "><a >{{ $totaldab->notfittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- okay type view --}}
            @elseif ($req == 'type1')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Physical Impaired</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>
                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th> 
                            <th class="subcol" style="text-align: center">Not Define</th> 
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                                    $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $phy +=         $totaldab->phy;
                                        $mphy +=        $totaldab->mphy;
                                        $fphy +=        $totaldab->fphy;
                                        $tphy +=        $totaldab->tphy;

                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                                    }

                        ?>
                        <tr>
                            <td colspan="2">Total Count</td>
                            <td>{{ $phy }}</td>
                            <td>{{ $mphy }}
                            </td>
                            <td>{{ $fphy }}
                            </td>
                            <td>{{ $tphy }}
                            </td>
                            <td>{{ $fittowork }}
                            </td>
                            <td>{{ $notfittowork }}
                            </td>
                            <td>{{ $notdefinefittowork }}
                            </td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    <td>{{ $totaldab->phy }}</td>
                                    <td>{{ $totaldab->mphy }}
                                    </td>
                                    <td>{{ $totaldab->fphy }}
                                    </td>
                                    <td>{{ $totaldab->tphy }}
                                    </td>
                                    <td>{{ $totaldab->fittowork }}
                                    </td>
                                    <td>{{ $totaldab->notfittowork }}
                                    </td>
                                    <td>{{ $totaldab->notdefinefittowork }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @elseif ($req == 'type2')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Visual Impaired</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>
                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th> 
                            <th class="subcol" style="text-align: center">Not Define</th> 
                        </tr>
                    </thead>

                    <tbody>
                        @php
                        $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                    foreach($totaldabs as $totaldab)
                    {
                        $vis +=         $totaldab->vis;
                        $mvis +=        $totaldab->mvis;
                        $fvis +=        $totaldab->fvis;
                        $tvis +=        $totaldab->tvis;
                        $fittowork +=    $totaldab->fittowork;
                        $notfittowork +=    $totaldab->notfittowork;
                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                    }
                    @endphp
                    <tr>
                        <td style=" " colspan="2">Total Count:</td>
                        <td style=" "><a >{{ $vis }}</a></td>
                        <td style=" "><a >{{ $mvis }}</a></td>
                        <td style=" "><a >{{ $fvis }}</a></td>
                        <td style=" "><a >{{ $tvis }}</a></td>
                        <td style=" "><a >{{ $fittowork }}</a></td>
                        <td style=" "><a >{{ $notfittowork }}</a></td>
                        <td style=" "><a >{{ $notdefinefittowork }}</a></td>
                    </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>


                                <td><a >{{ $totaldab->vis }}</a></td>
                                <td><a >{{ $totaldab->mvis }}</a></td>
                                <td><a >{{ $totaldab->fvis }}</a></td>
                                <td><a >{{ $totaldab->tvis }}</a></td>

                                <td><a >{{ $totaldab->fittowork }}</a></td>
                                <td><a >{{ $totaldab->notfittowork }}</a></td>
                                <td><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @elseif ($req == 'type3')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>

                            <th colspan="4" class="color" style="text-align: center">Hearing Impaired</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th> 
                            <th class="subcol" style="text-align: center">Not Define</th> 
                        </tr>
                        @php
                        $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                    foreach($totaldabs as $totaldab)
                    {
                        $hearning +=    $totaldab->hearning;
                        $mhearning +=    $totaldab->mhearning;
                        $fhearning +=    $totaldab->fhearning;
                        $thearning +=    $totaldab->thearning;
                        $fittowork +=    $totaldab->fittowork;
                        $notfittowork +=    $totaldab->notfittowork;
                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                    }
                    @endphp
                    <tr>
                        <td style=" " colspan="2">Total Count:</td>
                        <td style=" "><a >{{ $hearning }}</a></td>
                        <td style=" "><a >{{ $mhearning }}</a></td>
                        <td style=" "><a >{{ $fhearning }}</a></td>
                        <td style=" "><a >{{ $thearning }}</a></td>
                        <td style=" "><a >{{ $fittowork }}</a></td>
                        <td style=" "><a >{{ $notfittowork }}</a></td>
                        <td style=" "><a >{{ $notdefinefittowork }}</a></td>
                    </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                
                                <td><a >{{ $totaldab->hearning }}</a></td>
                                <td><a >{{ $totaldab->mhearning }}</a></td>
                                <td><a >{{ $totaldab->fhearning }}</a></td>
                                <td><a >{{ $totaldab->thearning }}</a></td>

                                <td><a >{{ $totaldab->fittowork }}</a></td>
                                <td><a >{{ $totaldab->notfittowork }}</a></td>
                                <td><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @elseif ($req == 'type4')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th> 
                            <th class="subcol" style="text-align: center">Not Define</th> 
                        </tr>
                        @php
                        $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                    foreach($totaldabs as $totaldab)
                    {
                        $totalpwd +=    $totaldab->totalpwd;
                        $intellectual += $totaldab->intellectual;
                        $mintellectual += $totaldab->mintellectual;
                        $fintellectual += $totaldab->fintellectual;
                        $tintellectual += $totaldab->tintellectual;
                        $fittowork +=    $totaldab->fittowork;
                        $notfittowork +=    $totaldab->notfittowork;
                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                    }
                    @endphp
                    <tr>
                        <td style=" " colspan="2">Total Count:</td>
                        <td style=" "><a >{{ $intellectual }}</a></td>
                        <td style=" "><a >{{ $mintellectual }}</a></td>
                        <td style=" "><a >{{ $fintellectual }}</a></td>
                        <td style=" "><a >{{ $tintellectual }}</a></td>
                        <td style=" "><a >{{ $fittowork }}</a></td>
                        <td style=" "><a >{{ $notfittowork }}</a></td>
                        <td style=" "><a >{{ $notdefinefittowork }}</a></td>
                    </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                
                                <td><a >{{ $totaldab->intellectual }}</a></td>
                                <td><a>{{ $totaldab->mintellectual }}</a></td>
                                <td><a >{{ $totaldab->fintellectual }}</a></td>
                                <td><a >{{ $totaldab->tintellectual }}</a></td>

                                <td><a >{{ $totaldab->fittowork }}</a></td>
                                <td><a >{{ $totaldab->notfittowork }}</a></td>
                                <td><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @elseif ($req == 'type5')
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/director/pdfquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    PDF FILE
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="width:150px;">
                            <form action="/excelquery" method="POST">
                                @csrf
                                <input type="hidden" name="req" value="{{$req}}">
                                <button type="submit" class="btn btn-primary">
                                    EXCEL FILE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Von-Willibrand</th>
                            <th colspan="3" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="sticky-top">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center">Total</th>
                            <th class="subcol" style="text-align: center">Male</th>
                            <th class="subcol" style="text-align: center">Female</th>
                            <th class="subcol" style="text-align: center">Transgender</th>
                            <th class="subcol" style="text-align: center">Yes</th>
                            <th class="subcol" style="text-align: center">No</th> 
                            <th class="subcol" style="text-align: center">Not Define</th> 
                        </tr>
                        @php
                        $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                    foreach($totaldabs as $totaldab)
                    {
                        $totalpwd +=    $totaldab->totalpwd;
                        $willibrand +=    $totaldab->willibrand;
                        $mwillibrand +=    $totaldab->mwillibrand;
                        $fwillibrand +=    $totaldab->fwillibrand;
                        $twillibrand +=    $totaldab->twillibrand;
                        $fittowork +=    $totaldab->fittowork;
                        $notfittowork +=    $totaldab->notfittowork;
                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                    }
                    @endphp
                    <tr>
                        <td style=" " colspan="2">Total Count:</td>
                        <td style=" "><a >{{ $willibrand }}</a></td>
                        <td style=" "><a >{{ $mwillibrand }}</a></td>
                        <td style=" "><a >{{ $fwillibrand }}</a></td>
                        <td style=" "><a >{{ $twillibrand }}</a></td>
                        <td style=" "><a >{{ $fittowork }}</a></td>
                        <td style=" "><a >{{ $notfittowork }}</a></td>
                        <td style=" "><a >{{ $notdefinefittowork }}</a></td>
                    </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td>{{ $totaldab->dname }}</td>
                                <td>{{ $totaldab->bname }}</td>
                                
                                <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a>{{ $totaldab->mwillibrand }}</a></td>
                                <td><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td><a >{{ $totaldab->twillibrand }}</a></td>

                                <td><a >{{ $totaldab->fittowork }}</a></td>
                                <td><a >{{ $totaldab->notfittowork }}</a></td>
                                <td><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    </div>
    {{-- script for province --}}
<script>
    $(document).ready(function() {
    $('#aprovince').on('change', function() {
    var province_id = this.value;
    $("#adistrict").html('');
    $.ajax({
    url:"{{url('get-bdistricts-by-province')}}",
    type: "POST",
    data: {
    province_id: province_id,
    _token: '{{csrf_token()}}'
    },
    dataType : 'json',
    success: function(result){
    $('#adistrict').html('<option value="">Select District</option>');
    $.each(result.bdistricts,function(key,value){
    $("#adistrict").append('<option value="'+value.id+'">'+value.name+'</option>');
    });
    $('#aboard').html('<option value="">Select District First</option>');
    $('#adate').html('<option value="">Select board First</option>');
    }
    });
    });
    $('#adistrict').on('change', function() {
    var bdistrict_id = this.value;
    $("#aboard").html('');
    $.ajax({
    url:"{{url('get-mboards-by-bdistrict')}}",
    type: "POST",
    data: {
    bdistrict_id: bdistrict_id,
    _token: '{{csrf_token()}}'
    },
    dataType : 'json',
    success: function(result){
    $('#aboard').html('<option value="">Select Medical Board</option>');
    $.each(result.mboards,function(key,value){
    $("#aboard").append('<option value="'+value.id+'">'+value.name+'</option>');
    });
    }
    });
    });
    
    
    $('#aboard').on('change', function() {
    var mboard_id = this.value;
    $("#adate").html('');
    $.ajax({
    url:"{{url('get-adates-by-aboard')}}",
    type: "POST",
    data: {
    mboard_id: mboard_id,
    _token: '{{csrf_token()}}'
    },
    dataType : 'json',
    success: function(result){
     $('#adate').html('<option value="">Select date</option>');
    $.each(result.adates,function(key,value){
    $("#adate").append('<option value="'+value.name+'">'+value.requestfor+'</option>');
    });
    }
    });
    });
    
    });
</script>
@endsection

