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

        <div class="card margin-left rounded-0 top">

            <div class="card-header d-flex justify-content-center text-white" style="background-color:#832f2c;">
                <h4> Disability Assessment Board(DAB) Report After Completion </h4>
            </div>
            <h3 class="text-danger">
                @if(session()->has('message'))
                    <div class="alert alert-danger">
                        {{ session()->get('message') }}
                    </div>
                @endif
            </h3>
            <div class="card-header" style="background-color:#eac193;">

            </div>
            <div class="card-header">
                <form action="/division/dabdashboardquery" method="get">
                    @csrf
               <div class="col-12">
                  <div class="row">
                         <div class="col-6">
                            <div class="col-3"></div>
                            <div class="form-group">
                                <h2 for="adistrict" class="required">Select District</h2>
                                <select class="form-control" id="adistrict" name="adistrict" style="padding: 0%; margin:2px;">
                                    <option value="">Select District</option>
                                    @foreach (App\Models\Bdistrict::all() as $key => $value)
                                        @if ($value->division_id == auth()->user()->division)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3"></div>
                         </div>
                         <div class="col-6">
                            <div class="col-3"></div>
                            <div class="form-group">
                                <h2 for="aboard" class="required">Select DAB/TAB </h2>
                                <select class="form-control p-0" id="aboard" name="aboard" style="padding: 0%; margin:2px;">
                                </select>
                            </div>
                            <div class="col-3"></div>
                         </div>
               </div>
               <div class="col-md-12">
                    <div class="row">
                        <div class="col-3">
                            <h2 for="">From: <input type="date" name="from_date" id="from_date" class="form-control"></h2>
                         </div>
                         <div class="col-3">
                            <h2 for="">To:<input type="date" name="to_date" id="to_date" class="form-control"></h2>
                         </div>
                         <div class="col-6">
                            <h2> Year Wise: 
                                <input type="number" placeholder="YYYY" min="2021" max="2200" name="yearwise" class="form-control">
                            </h2>
                         </div>
                         <div class="col-6">
                            <h2> Age:</h2>
                            <div class="row">
                                <div class="col-6">
                                    <h6> From: 
                                        <input type="number" placeholder="From Age" min="0" max="100" name="fromage" class="form-control">
                                    </h6>
                                </div>
                                <div class="col-6">
                                    <h6> To: 
                                        <input type="number" placeholder="To Age" min="0" max="100" name="toage" class="form-control">
                                    </h6>
                                </div>
                            </div>
                         </div>
                         <div class="col-2">
                            <h2>Type:
                                <select class="form-control" id="type" name="type" style="padding: 0%; margin:2px;">
                                    <option value="">Select Type</option>
                                    <option value="type1">Physical Impaired</option>
                                    <option value="type2">Visual Impaired</option>
                                    <option value="type3">Hearing Impaired</option>
                                    <option value="type4">Intellectual Impaired</option>
                                </select>   
                            </h2>
                         </div>
                         <div class="col-2">
                            <h2>Gender:
                                <select class="form-control" id="gender" name="gender" style="padding: 0%; margin:2px;">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Transgender">Transgender</option>
                                </select>   
                            </h2>
                         </div>
                         <div class="col-2">
                            <h2>Fit To Work:
                                <select class="form-control" id="fit" name="fit" style="padding: 0%; margin:2px;">
                                    <option value="">Select Fitness</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>   
                            </h2>
                         </div>
                         <div class="col-3"><!-- Button trigger modal -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModalLong">
                              Instructions
                            </button>
                            
                            <!-- Modal -->
                            <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Search Instructions</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <h4>Search your data with given query insert</h4>
                                    <ol>
                                        <li><h6>Select Province</h6></li>
                                        <li><h6>Select Province / District</h6></li>
                                        <li><h6>Select Province / District / Board</h6></li>
                                        <li><h6>Select Province / Date from / Date to</h6></li>
                                        <li><h6>Select Province / District / Date from / Date to</h6></li>
                                        <li><h6>Select Province / District / Board / Date from / Date to</h6></li>
                                        <li><h6>Select Date from / Date to</h6></li>
                                        <li><h6>Select Gender Just</h6></li>
                                        <li><h6>Select Fitness Just</h6></li>
                                        <li><h6>Select Yearwise Just</h6></li>
                                        <li><h6>Select Age To/From Just</h6></li>
                                        <li><h6>Select Types</h6></li>
                                    </ol>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                  </div>
                                </div>
                              </div>
                            </div></div>
                         <div class="col-3">
                             <button type="submit" class="btn btn-success">Submit</button>
                         </div>
                        </form>
                        <div class="col-2">
                            <a href="/division/pdfdab" class="btn btn-primary form-control">PDF FILE</a>
                         </div>
                         <div class="col-2">
                            <a href="/division/exportexcel/xlsx" class="btn btn-success"> Excel.xlsx</a>
                         </div>
                         <div class="col-2">
                            <a href="/division/exportexcel/xls" class="btn btn-primary">Excel.xls</a>
                         </div>
                         
                      </div>
                    </div>
                  
               </div>
               
                <div class="row">
                    <div class="col-md-12">
                            <b>
                                <h1>Total PWDs:<a href="{{ route('division.totalpwd') }}">{{ $pwds[0]->pwd }}</a></h1>
                            </b>
                    </div>
                </div>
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

                            <th colspan="5" class="color" style="text-align: center">Physical Impaired</th>

                            <th colspan="5" class="color" style="text-align: center">Visual Impaired</th>

                            <th colspan="5" class="color" style="text-align: center">Hearing Impaired</th>

                            <th colspan="5" class="color" style="text-align: center">Intellectual Impaired</th>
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
                            <th class="subcol" style="text-align: center">
                                    {{$totalpwd}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$phy}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$absphy}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$mphy}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$fphy}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$tphy}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$vis}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$visab}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$mvis}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$fvis}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$tvis}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$hearning}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$hearningabs}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$mhearning}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$fhearning}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$thearning}}
                            </th>

                            <th class="subcol" style="text-align: center">
                                    {{$intellectual}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$intellectualabs}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$mintellectual}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$fintellectual}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$tintellectual}}
                            </th>

                            <th class="subcol" style="text-align: center">
                                    {{$fittowork}}
                            </th>
                            <th class="subcol" style="text-align: center">
                                    {{$notfittowork}}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($totaldabs as $totaldab)
                            @if ($totaldab->totalpwd == '0')
                            @else
                                <tr>
                                    
                                    <td>{{ $totaldab->dname }}</td>
                                    <td>{{ $totaldab->bname }}</td>
                                    {{-- {{ route('division.pwddab', $totaldab->bid) }} --}}
                                    <td>
                                       <a href="#">{{ $totaldab->totalpwd }}</a>
                                    </td>
                                    {{-- {{ route('division.phy', $totaldab->bid) }} --}}
                                    <td><a href="#">{{ $totaldab->phy }}</a></td>
                                    {{-- {{ route('division.absphy', $totaldab->bid) }} --}}
                                    <td><a href="#">{{ $totaldab->absphy }}</a>
                                    </td>
                                    {{-- {{ route('division.phymale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->mphy }}</a>
                                    </td>
                                    {{-- {{ route('division.phyfemale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->fphy }}</a>
                                    </td>
                                    {{-- {{ route('division.phytrans', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->tphy }}
                                        </a>
                                    </td>
                                    
                                    {{-- {{ route('division.visual', $totaldab->bid) }} --}}
                                    <td><a href="#">{{ $totaldab->vis }}</a>
                                    </td>
                                    {{-- {{ route('division.absvisual', $totaldab->bid) }} --}}
                                    <td><a href="#">{{ $totaldab->visab }}</a></td>
                                    {{-- {{ route('division.visualmale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->mvis }}</a>
                                    </td>
                                    {{-- {{ route('division.visualfemale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->fvis }}</a>
                                    </td>
                                    {{-- {{ route('division.visualtrans', $totaldab->bid) }} --}}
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
                                    {{-- {{ route('division.hearing', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->hearning }}</a>
                                    </td>
                                    {{-- {{ route('division.hearingabs', $totaldab->bid) }} --}}
                                    <td><a href="#">{{ $totaldab->hearningabs }}</a></td>
                                    {{-- {{ route('division.hearmale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->mhearning }}</a>
                                    </td>
                                    {{-- {{ route('division.hearfemale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->fhearning }}</a>
                                    </td>
                                    {{-- {{ route('division.heartrans', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->thearning }}</a>
                                    </td>
                                    {{-- {{ route('division.inte', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->intellectual }}</a>
                                    </td>
                                    {{-- {{ route('division.absint', $totaldab->bid) }} --}}
                                    <td><a href="#">{{ $totaldab->intellectualabs }}</a></td>
                                    {{-- {{ route('division.intmale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->mintellectual }}</a>
                                    </td>
                                    {{-- {{ route('division.intfemale', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->fintellectual }}</a>
                                    </td>
                                    {{-- {{ route('division.inttrans', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->tintellectual }}</a>
                                    </td>
                                    {{-- {{ route('division.fitpwd', $totaldab->bid) }} --}}
                                    <td><a
                                            href="#">{{ $totaldab->fittowork }}</a>
                                    </td>
                                    {{-- {{ route('division.notfitpwd', $totaldab->bid) }} --}}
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
    
    // district wise board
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

