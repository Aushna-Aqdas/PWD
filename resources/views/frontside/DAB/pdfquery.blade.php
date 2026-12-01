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
                <a href="/division/dabsdashboard" class="btn btn-success">
                    RETURN BACK
                </a>
            </div>
            <div class="col-md-4">
                <form action="/division/pdfdab" method="get">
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
                    <button type="submit" class="btn btn-primary">
                        PDF GENERATE
                    </button>
                </form>
            </div>
            <div class="col-md-4">
                <form action="/division/exceldab/xlsx" method="get">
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
            

            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <thead>
                        <tr class="sticky-top">
                            <th colspan="1" class="color" style="text-align: center">District</th>
                            <th colspan="1" class="color" style="text-align: center">DAB</th>
                            <th colspan="1" class="color" style="text-align: center">Total PWDs</th>
                            <th colspan="5" class="color" style="text-align: center">Physical Impaired</th>
                            <th colspan="5" class="color" style="text-align: center">Visual Impaired</th>
                            <th colspan="5" class="color" style="text-align: center">Hearing Impaired</th>
                            <th colspan="5" class="color" style="text-align: center">Intellectual Impaired</th>
                            <th colspan="2" class="color" style="text-align: center">Fit to Work</th>
                        </tr>

                    </thead>

                    <tbody>
                        <tr class="sticky-top">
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
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    <td>
                                        
                                       <a href="#">{{ $totaldab->totalpwd }}</a>
                                    </td>
                                    <td><a href="#">{{ $totaldab->phy }}</a></td>
                                    <td><a href="#">{{ $totaldab->absphy }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->mphy }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->fphy }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->tphy }}</a>
                                    </td>
                                    <td><a href="#">{{ $totaldab->vis }}</a>
                                    </td>
                                    <td><a href="#">{{ $totaldab->visab }}</a></td>
                                    <td><a
                                            href="#">{{ $totaldab->mvis }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->fvis }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->tvis }}</a>
                                    </td>
                                    <?php
                                    $hear = 0;
                                    $hearabs = 0;
                                    $fhear = 0;
                                    $mhear = 0;
                                    $thear = 0;
                                    ?>
                                    <td><a
                                            href="#">{{ $totaldab->hearning }}</a>
                                    </td>
                                    <td><a href="#">{{ $totaldab->hearningabs }}</a></td>
                                    <td><a
                                            href="#">{{ $totaldab->mhearning }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->fhearning }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->thearning }}</a>
                                    </td>

                                    <td><a
                                            href="#">{{ $totaldab->intellectual }}</a>
                                    </td>
                                    <td><a href="#">{{ $totaldab->intellectualabs }}</a></td>
                                    <td><a
                                            href="#">{{ $totaldab->mintellectual }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->fintellectual }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->tintellectual }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->fittowork }}</a>
                                    </td>
                                    <td><a
                                            href="#">{{ $totaldab->notfittowork }}</a>
                                    </td>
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

