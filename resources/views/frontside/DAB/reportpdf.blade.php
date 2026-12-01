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
        element.style {
            background-color: #fe8d9c;
        }
        html,body{
            margin: 0px;
            background-color: #fff;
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
<style>
    table, td, th {
      border: 1px solid;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
    }
    .report_title{
        text-align: center;
        color: #fff;
        background-color:#832f2c;
    }
    .color {
            background-color: #b4583b;
            color: white;
        }

        .subcol {
            background-color: #2a377b;
            color: white;
            font-size: 13px;
            text-align: left;
        }
        .alignment{
            writing-mode: vertical-rl;
            text-orientation: mixed;
            text-align: center;
        }
    </style>
    </head>
    <body>  
    <div class="">
        <div class="" style="margin-left: 2px; margin-right:2px;">
                <h2 class="report_title">Disability Assessment Board(DAB) Report After Completion</h2>
                @foreach ($pwds as $pwd)
                            <b>
                                <h3>Total PWDs: {{ $pwd->pwd }}</h3>
                            </b>
                @endforeach
                @if ($req == 'type1')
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
                                        $totalpwd +=    $totaldab->totalpwd;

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
                                    <td>{{ $totaldab->mphy }} </td>
                                    <td>{{ $totaldab->fphy }} </td>
                                    <td>{{ $totaldab->tphy }} </td>
                                    <td>{{ $totaldab->fittowork }} </td>
                                    <td>{{ $totaldab->notfittowork }} </td>
                                    <td>{{ $totaldab->notdefinefittowork }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req == 'type2')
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
                        <?php
                                    $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;
                                        $vis +=         $totaldab->vis;
                                        $mvis +=        $totaldab->mvis;
                                        $fvis +=        $totaldab->fvis;
                                        $tvis +=        $totaldab->tvis;
                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                                    }

                        ?>
                        <tr>
                            <td colspan="2">Total Count</td>
                            <td>{{ $vis }} </td>
                            <td>{{ $mvis }} </td>
                            <td>{{ $fvis }} </td>
                            <td>{{ $tvis }} </td>
                            <td>{{ $fittowork }} </td>
                            <td>{{ $notfittowork }} </td>
                            <td>{{ $notdefinefittowork }} </td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    <td>{{ $totaldab->vis }} </td>
                                    <td>{{ $totaldab->mvis }} </td>
                                    <td>{{ $totaldab->fvis }} </td>
                                    <td>{{ $totaldab->tvis }} </td>
                                    <td>{{ $totaldab->fittowork }} </td>
                                    <td>{{ $totaldab->notfittowork }} </td>
                                    <td>{{ $totaldab->notdefinefittowork }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req == 'type3')
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Hearing Impaired</th>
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
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $hearning +=    $totaldab->hearning;
                                        $mhearning +=    $totaldab->mhearning;
                                        $fhearning +=    $totaldab->fhearning;
                                        $thearning +=    $totaldab->thearning;

                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                                    }

                        ?>
                        <tr>
                            <td colspan="2">Total Count</td>
                            <td>{{ $hearning }} </td>
                            <td>{{ $mhearning }} </td>
                            <td>{{ $fhearning }} </td>
                            <td>{{ $thearning }} </td>
                            <td>{{ $fittowork }} </td>
                            <td>{{ $notfittowork }} </td>
                            <td>{{ $notdefinefittowork }} </td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    <td>{{ $totaldab->hearning }} </td>
                                    <td>{{ $totaldab->mhearning }} </td>
                                    <td>{{ $totaldab->fhearning }} </td>
                                    <td>{{ $totaldab->thearning }} </td>
                                    <td>{{ $totaldab->fittowork }} </td>
                                    <td>{{ $totaldab->notfittowork }} </td>
                                    <td>{{ $totaldab->notdefinefittowork }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req == 'type4')
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Intellectual Impaired</th>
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
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $intellectual += $totaldab->intellectual;
                                        $mintellectual += $totaldab->mintellectual;
                                        $fintellectual += $totaldab->fintellectual;
                                        $tintellectual += $totaldab->tintellectual;

                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                                    }

                        ?>
                        <tr>
                            <td colspan="2">Total Count</td>
                            <td>{{ $intellectual }} </td>
                            <td>{{ $mintellectual }} </td>
                            <td>{{ $fintellectual }} </td>
                            <td>{{ $tintellectual }} </td>
                            <td>{{ $fittowork }} </td>
                            <td>{{ $notfittowork }} </td>
                            <td>{{ $notdefinefittowork }} </td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    

                                    <td>{{ $totaldab->intellectual }} </td>
                                    
                                    <td>{{ $totaldab->mintellectual }} </td>
                                    <td>{{ $totaldab->fintellectual }} </td>
                                    <td>{{ $totaldab->tintellectual }} </td>
                                    <td>{{ $totaldab->fittowork }} </td>
                                    <td>{{ $totaldab->notfittowork }} </td>
                                    <td>{{ $totaldab->notdefinefittowork }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req == 'type5')
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="4" class="color" style="text-align: center">Von-Willebrand</th>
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
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $willibrand +=    $totaldab->willibrand;
                                        $mwillibrand +=    $totaldab->mwillibrand;
                                        $fwillibrand +=    $totaldab->fwillibrand;
                                        $twillibrand +=    $totaldab->twillibrand;

                                        $fittowork +=    $totaldab->fittowork;
                                        $notfittowork +=    $totaldab->notfittowork;
                                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                                    }

                        ?>
                        <tr>
                            <td colspan="2">Total Count</td>
                            <td>{{ $willibrand }} </td>
                            <td>{{ $mwillibrand }} </td>
                            <td>{{ $fwillibrand }} </td>
                            <td>{{ $twillibrand }} </td>
                            <td>{{ $fittowork }} </td>
                            <td>{{ $notfittowork }} </td>
                            <td>{{ $notdefinefittowork }} </td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    <td><a >{{ $totaldab->willibrand }}</a></td>
                                    <td><a >{{ $totaldab->mwillibrand }}</a></td>
                                    <td><a >{{ $totaldab->fwillibrand }}</a></td>
                                    <td><a >{{ $totaldab->twillibrand }}</a></td>
                                    <td>{{ $totaldab->fittowork }}</td>
                                    <td>{{ $totaldab->notfittowork }}</td>
                                    <td>{{ $totaldab->notdefinefittowork }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                
                @elseif ($req == 'Yes')
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead class="sticky-top">
                        <tr class="">
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">District</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">DAB</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">Total PWDs</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Physical Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Visual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Hearing Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Von-Willebrand</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">Fit to Work</th>
                        </tr>
                        <tr class="">
                        <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Yes</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                                    $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $phy +=         $totaldab->phy;
                                        $mphy +=        $totaldab->mphy;
                                        $fphy +=        $totaldab->fphy;
                                        $tphy +=        $totaldab->tphy;

                                        $vis +=         $totaldab->vis;
                                        // $visab +=       $totaldab->visab;
                                        $mvis +=        $totaldab->mvis;
                                        $fvis +=        $totaldab->fvis;
                                        $tvis +=        $totaldab->tvis;

                                        $intellectual += $totaldab->intellectual;
                                        // $intellectualabs += $totaldab->intellectualabs;
                                        $mintellectual += $totaldab->mintellectual;
                                        $fintellectual += $totaldab->fintellectual;
                                        $tintellectual += $totaldab->tintellectual;

                                        $hearning +=    $totaldab->hearning;
                                        $mhearning +=    $totaldab->mhearning;
                                        $fhearning +=    $totaldab->fhearning;
                                        $thearning +=    $totaldab->thearning;
                                        // $hearningabs += $totaldab->hearningabs;

                                        $willibrand +=    $totaldab->willibrand;
                                        $mwillibrand +=    $totaldab->mwillibrand;
                                        $fwillibrand +=    $totaldab->fwillibrand;
                                        $twillibrand +=    $totaldab->twillibrand;

                                        $fittowork +=    $totaldab->fittowork;
                                    }

                        ?>
                        <tr>
                            <td style="font-size: 12px;" colspan="2">Total Count:</td>
                            <td style="font-size: 12px;"><a>{{ $totalpwd }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $phy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $vis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $hearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $thearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $intellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $willibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $twillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            
                            <tr>
                                <td style="font-size:12px;">{{ $totaldab->dname }}</td>
                                <td style="font-size:12px;">{{ $totaldab->bname }}</td>
                                <td style="font-size:12px;"><a>{{ $totaldab->totalpwd }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->phy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mphy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fphy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->tphy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->vis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mvis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fvis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->tvis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->hearning }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mhearning }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fhearning }}</a></td>
                                <td style="font-size:12px;"><a>{{ $totaldab->thearning }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->intellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mintellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fintellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->tintellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->willibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->twillibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req == 'No')
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead class="sticky-top">
                        <tr class="">
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">District</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">DAB</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">Total PWDs</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Physical Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Visual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Hearing Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Von-Willebrand</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">Fit to Work</th>
                        </tr>
                        <tr class="">
                        <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol"></th>

                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">No</th>
                        </tr>
                    </thead>

                    <tbody>
                        
                        <?php
                                    $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;

                                        $phy +=         $totaldab->phy;
                                        $mphy +=        $totaldab->mphy;
                                        $fphy +=        $totaldab->fphy;
                                        $tphy +=        $totaldab->tphy;

                                        $vis +=         $totaldab->vis;
                                        // $visab +=       $totaldab->visab;
                                        $mvis +=        $totaldab->mvis;
                                        $fvis +=        $totaldab->fvis;
                                        $tvis +=        $totaldab->tvis;

                                        $intellectual += $totaldab->intellectual;
                                        // $intellectualabs += $totaldab->intellectualabs;
                                        $mintellectual += $totaldab->mintellectual;
                                        $fintellectual += $totaldab->fintellectual;
                                        $tintellectual += $totaldab->tintellectual;

                                        $hearning +=    $totaldab->hearning;
                                        $mhearning +=    $totaldab->mhearning;
                                        $fhearning +=    $totaldab->fhearning;
                                        $thearning +=    $totaldab->thearning;
                                        // $hearningabs += $totaldab->hearningabs;

                                        $willibrand +=    $totaldab->willibrand;
                                        $mwillibrand +=    $totaldab->mwillibrand;
                                        $fwillibrand +=    $totaldab->fwillibrand;
                                        $twillibrand +=    $totaldab->twillibrand;

                                        $notfittowork +=    $totaldab->notfittowork;
                                    }

                        ?>
                        <tr>
                            <td style="font-size: 12px;" colspan="2">Total Count:</td>
                            <td style="font-size: 12px;"><a>{{ $totalpwd }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $phy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $vis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $hearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $thearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $intellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $willibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $twillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $notfittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            
                            <tr>
                                <td style="font-size: 12px;">{{ $totaldab->dname }}</td>
                                <td style="font-size: 12px;">{{ $totaldab->bname }}</td>
                                <td style="font-size: 12px;"><a>{{ $totaldab->totalpwd }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->phy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mphy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fphy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->tphy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->vis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mvis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fvis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->tvis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->hearning }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mhearning }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fhearning }}</a></td>
                                <td style="font-size: 12px;"><a>{{ $totaldab->thearning }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->intellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mintellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fintellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->tintellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->willibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->twillibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->notfittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req == 'Notdefined')
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead class="sticky-top">
                        <tr class="">
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">District</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">DAB</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">Total PWDs</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Physical Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Visual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Hearing Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:12px;">Von-Willebrand</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:12px;">Fit to Work</th>
                        </tr>
                        <tr class="">
                        <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Not Define</th>
                        </tr>
                    </thead>

                    <tbody>
                        
                        <?php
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

                        ?>
                        <tr>
                            <td style="font-size: 12px;" colspan="2">Total Count:</td>
                            <td style="font-size: 12px;"><a>{{ $totalpwd }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $phy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $vis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $hearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $thearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $intellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $willibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $twillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $notdefinefittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            
                            <tr>
                                <td style="font-size:12px;">{{ $totaldab->dname }}</td>
                                <td style="font-size:12px;">{{ $totaldab->bname }}</td>
                                <td style="font-size:12px;"><a>{{ $totaldab->totalpwd }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->phy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mphy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fphy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->tphy }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->vis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mvis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fvis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->tvis }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->hearning }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mhearning }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fhearning }}</a></td>
                                <td style="font-size:12px;"><a>{{ $totaldab->thearning }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->intellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mintellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fintellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->tintellectual }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->willibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->twillibrand }}</a></td>
                                <td style="font-size:12px;"><a >{{ $totaldab->notdefinefittowork }}</a></td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req === 'Male')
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
                    </thead>

                    <tbody>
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
                            <td colspan="2">Total Count</td>
                            <td>{{$phy}}</td>
                            <td>{{$mphy}}</td>
                            <td>{{$vis}}</td>
                            <td>{{$mvis}}</td>
                            <td>{{$hearning}}</td>
                            <td>{{$mhearning}}</td>
                            <td>{{$intellectual}}</td>
                            <td>{{$mintellectual}}</td>
                            <td>{{$willibrand}}</td>
                            <td>{{$mwillibrand}}</td>
                            <td>{{$fittowork}}</td>
                            <td>{{$notfittowork}}</td>
                            <td>{{$notdefinefittowork}}</td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                               
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    
                                    <td>{{ $totaldab->phy }}</td>
                                    
                                    <td>{{ $totaldab->mphy }} </td>
                                    <td>{{ $totaldab->vis }} </td>
                                    
                                    <td>{{ $totaldab->mvis}} </td>
                                    <td>{{ $totaldab->hearning }} </td>
                                    
                                    <td>{{ $totaldab->mhearning }} </td>
                                    <td>{{ $totaldab->intellectual }} </td>
                                    
                                    <td>{{ $totaldab->mintellectual }} </td>
                                    <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a >{{ $totaldab->mwillibrand }}</a></td>
                                    <td>{{ $totaldab->fittowork }} </td>
                                    <td>{{ $totaldab->notfittowork }} </td>
                                    <td>{{ $totaldab->notdefinefittowork }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req === 'Female')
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
                    </thead>

                    <tbody>
                        <?php
                                    $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;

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

                        ?>
                         <tr>
                            <td colspan="2">Total Count</td>
                            <td>{{$phy}}</td>
                            <td>{{$fphy}}</td>
                            <td>{{$vis}}</td>
                            <td>{{$fvis}}</td>
                            <td>{{$hearning}}</td>
                            <td>{{$fhearning}}</td>
                            <td>{{$intellectual}}</td>
                            <td>{{$fintellectual}}</td>
                            <td>{{$willibrand}}</td>
                            <td>{{$fwillibrand}}</td>
                            <td>{{$fittowork}}</td>
                            <td>{{$notfittowork}}</td>
                            <td>{{$notdefinefittowork}}</td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                        @if ($totaldab->totalpwd == '0')

                        @else
                           
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    
                                    <td>{{ $totaldab->phy }}</td>
                                    
                                    <td>{{ $totaldab->fphy }} </td>
                                    <td>{{ $totaldab->vis }} </td>
                                    
                                    <td>{{ $totaldab->fvis}} </td>
                                    <td>{{ $totaldab->hearning }} </td>
                                    
                                    <td>{{ $totaldab->fhearning }} </td>
                                    <td>{{ $totaldab->intellectual }} </td>
                                    
                                    <td>{{ $totaldab->fintellectual }} </td>

                                    <td><a >{{ $totaldab->willibrand }}</a></td>
                                    <td><a >{{ $totaldab->fwillibrand }}</a></td>

                                    <td>{{ $totaldab->fittowork }} </td>
                                    <td>{{ $totaldab->notfittowork }} </td>
                                    <td>{{ $totaldab->notdefinefittowork }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req === 'Transgender')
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
                    </thead>

                    <tbody>
                        <?php
                                    $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
                                    foreach($totaldabs as $totaldab)
                                    {
                                        $totalpwd +=    $totaldab->totalpwd;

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

                        ?>
                         <tr>
                            <td colspan="2">Total Count</td>
                            <td>{{$phy}}</td>
                            <td>{{$tphy}}</td>
                            <td>{{$vis}}</td>
                            <td>{{$tvis}}</td>
                            <td>{{$hearning}}</td>
                            <td>{{$thearning}}</td>
                            <td>{{$intellectual}}</td>
                            <td>{{$tintellectual}}</td>
                            <td>{{$willibrand}}</td>
                            <td>{{$twillibrand}}</td>
                            <td>{{$fittowork}}</td>
                            <td>{{$notfittowork}}</td>
                            <td>{{$notdefinefittowork}}</td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    
                                    <td>{{ $totaldab->phy }}</td>
                                    
                                    <td>{{ $totaldab->tphy }} </td>
                                    <td>{{ $totaldab->vis }} </td>
                                    
                                    <td>{{ $totaldab->tvis}} </td>
                                    <td>{{ $totaldab->hearning }} </td>
                                    
                                    <td>{{ $totaldab->thearning }} </td>
                                    <td>{{ $totaldab->intellectual }} </td>
                                    
                                    <td>{{ $totaldab->tintellectual }} </td>
                                    <td><a >{{ $totaldab->willibrand }}</a></td>
                                <td><a >{{ $totaldab->twillibrand }}</a></td>
                                    <td>{{ $totaldab->fittowork }} </td>
                                    <td>{{ $totaldab->notfittowork }} </td>
                                    <td>{{ $totaldab->notdefinefittowork }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @elseif ($req >= '2021')
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead class="sticky-top">
                        <tr class="">
                            <th colspan="1" class="color" style="text-align: center; font-size:14px;">District</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:14px;">DAB</th>
                            <th colspan="1" class="color" style="text-align: center; font-size:14px;">Total PWDs</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:14px;">Physical Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:14px;">Visual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:14px;">Hearing Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:14px;">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size:14px;">Von-Willebrand</th>
                            <th colspan="3" class="color" style="text-align: center; font-size:14px;">Fit to Work</th>
                        </tr>
                        <tr class="">
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol">PWD's Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Total</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Male</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Female</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Yes</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">No</th>
                            <th class="subcol" style="text-align: center; font-size:12px;">Not Define</th> 
                        </tr>
                    </thead>

                    <tbody>
                        <?php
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
                                        $notfittowork +=    $totaldab->notfittowork;
                                        $notdefinefittowork +=    $totaldab->notdefinefittowork;
                                    }

                        ?>
                        <tr>
                            <td style="font-size: 14px;">Total PWD's Count :</td>
                            <td style="font-size: 12px;"><a >{{ $totalpwd }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $phy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tphy }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $vis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tvis }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $hearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fhearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $thearning }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $intellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $tintellectual }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $willibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $mwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fwillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $twillibrand }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $fittowork }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $notfittowork }}</a></td>
                            <td style="font-size: 12px;"><a >{{ $notdefinefittowork }}</a></td> 
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td style="font-size: 12px;">{{ $totaldab->dname }}</td>
                                <td style="font-size: 12px;">{{ $totaldab->bname }}</td>
                                <td style="font-size: 12px;"><a>{{ $totaldab->totalpwd }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->phy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mphy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fphy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->tphy }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->vis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mvis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fvis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->tvis }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->hearning }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mhearning }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fhearning }}</a></td>
                                <td style="font-size: 12px;"><a>{{ $totaldab->thearning }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->intellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mintellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fintellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->tintellectual }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->willibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->twillibrand }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->fittowork }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->notfittowork }}</a></td>
                                <td style="font-size: 12px;"><a >{{ $totaldab->notdefinefittowork }}</a></td> 
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                @endif
        </div>
    </div>
    </div>
@endsection

