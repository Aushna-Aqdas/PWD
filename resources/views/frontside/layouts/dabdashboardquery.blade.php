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
        <div class="row">
            <div class="col-md-4">
                <a href="/director/dabsdashboard" class="btn btn-success">
                    RETURN BACK
                </a>
            </div>
            <div class="col-md-4">
                <form action="/director/pdfdab" method="get">
                    @csrf
                    <input type="hidden" name="aprovince" value="{{$aprovince}}">
                    <input type="hidden" name="adistrict" value="{{$adistrict}}">
                    <input type="hidden" name="aboard" value="{{$aboard}}">
                    <input type="hidden" name="from_date" value="{{$from_date}}">
                    <input type="hidden" name="to_date" value="{{$to_date}}">
                    <input type="hidden" name="quatered" value="{{$quatered}}">
                    <input type="hidden" name="yearwise" value="{{$yearwise}}">
                    <input type="hidden" name="toage" value="{{$toage}}">
                    <input type="hidden" name="fromage" value="{{$fromage}}">
                    <input type="hidden" name="type" value="{{$type}}">
                    <input type="hidden" name="gender" value="{{$gender}}">
                    <input type="hidden" name="fit" value="{{$fit}}">
                    <input type="hidden" name="religion" value="{{$religion}}">
                    <button type="submit" class="btn btn-primary">
                        PDF GENERATE
                    </button>
                </form>
            </div>
            <div class="col-md-4">
                <form action="/exceldab/xlsx" method="get">
                    @csrf
                    <input type="hidden" name="aprovince" value="{{$aprovince}}">
                    <input type="hidden" name="adistrict" value="{{$adistrict}}">
                    <input type="hidden" name="aboard" value="{{$aboard}}">
                    <input type="hidden" name="from_date" value="{{$from_date}}">
                    <input type="hidden" name="to_date" value="{{$to_date}}">
                    <input type="hidden" name="quatered" value="{{$quatered}}">
                    <input type="hidden" name="yearwise" value="{{$yearwise}}">
                    <input type="hidden" name="toage" value="{{$toage}}">
                    <input type="hidden" name="fromage" value="{{$fromage}}">
                    <input type="hidden" name="type" value="{{$type}}">
                    <input type="hidden" name="gender" value="{{$gender}}">
                    <input type="hidden" name="fit" value="{{$fit}}">
                    <input type="hidden" name="religion" value="{{$religion}}">
                    <button type="submit" class="btn btn-primary">
                        EXCEL GENERATE
                    </button>
                </form>
            </div>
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

            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead class="sticky-top">
                        <tr class="">
                            <th colspan="1" class="color" style="text-align: center; font-size: 14px; ">District</th>
                            <th colspan="1" class="color" style="text-align: center; font-size: 14px; ">DAB</th>
                            <th colspan="1" class="color" style="text-align: center; font-size: 14px; ">Total PWDs</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 14px; ">Physical Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 14px; ">Visual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 14px; ">Hearing Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 14px; ">Intellectual Impaired</th>
                            <th colspan="4" class="color" style="text-align: center; font-size: 14px; ">Von-Willebrand</th>
                            <th colspan="3" class="color" style="text-align: center; font-size: 14px; ">Fit to Work</th>
                        </tr>
                        <tr class="">
                        <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol"></th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Total</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Male</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Female</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Trans*</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Yes</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">No</th>
                            <th class="subcol" style="text-align: center; font-size: 12px; ">Not Define</th> 
                        </tr>
                    </thead>

                    <tbody>
                        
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
                            $notfittowork +=    $totaldab->notfittowork;
                            $notdefinefittowork +=    $totaldab->notdefinefittowork;
                        }
                        @endphp
                        <tr>
                            <td style="font-size: 14px; " colspan="2">Total Count:</td>
                            <td style="font-size: 12px; "><a>{{ $totalpwd }}</a></td>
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
                            <td style="font-size: 12px; "><a >{{ $notfittowork }}</a></td>
                            <td style="font-size: 12px; "><a >{{ $notdefinefittowork }}</a></td>
                        </tr>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                            <tr>
                                <td  style="font-size: 12px; ">{{ $totaldab->dname }}</td>
                                <td  style="font-size: 12px; ">{{ $totaldab->bname }}</td>
                                <td  style="font-size: 12px; "><a>{{ $totaldab->totalpwd }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->phy }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->mphy }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->fphy }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->tphy }}</a> </td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->vis }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->mvis }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->fvis }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->tvis }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->hearning }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->mhearning }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->fhearning }}</a></td>
                                <td  style="font-size: 12px; "><a>{{ $totaldab->thearning }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->intellectual }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->mintellectual }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->fintellectual }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->tintellectual }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->willibrand }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->mwillibrand }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->fwillibrand }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->twillibrand }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->fittowork }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->notfittowork }}</a></td>
                                <td  style="font-size: 12px; "><a >{{ $totaldab->notdefinefittowork }}</a></td> 
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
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

