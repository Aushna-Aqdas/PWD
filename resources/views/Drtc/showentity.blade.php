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
	 <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
      <!-- {{ url('css/app.css') }} -->
	<!-- Main Style Css -->
	<link rel="stylesheet" href="/css/style.css"/>
	<!-- webcame link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
	<link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/layout.css" />
    <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
    <link rel="stylesheet" href="cam/cropper/cropper.css" />
<meta name="csrf-token" content="content">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >


{{-- dependent dropdown --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
{{-- Links for pagination --}}
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
{{-- End Links for pagination --}}
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
</head>
<style>
    .ui-w-80 {
    width: 100px !important;
    height: auto;
}
.ui-w-100 {
    width:150px !important;
    height: auto;
}
</style>

<body>




    <form class="edit" id="edit" action ="/edit/{{$data->id}}"  method="get">
@csrf



    <div class="container" style="">
<div class="row justify-content-center" >
<div class="col-md-10" style = "margin-top:30px; margin-bottom:50px; padding:5px;">
<div class="card" style = "">
<div class="card-header" style="background-color:#2d3748; text-align:center;">
<h2 class="text-success text-light">PRIVATE ENTITY FORM</h2>
</div>


<div style = "padding:10px; font-size:18px;">
<h3><b>Profile Detail: </b></h3>
<div class="row">
<div class="col-md-3">

Name of Business Entity:</div>
<div class="col-md-2"> {{$data->name}}</div>
<div class="col-md-4" style = "margin-left:20px;">
Location of Business Entity:</div>
<div class="col-md-2">
{{$data->location}}</div>
</div>

<div class="row">
<div class="col-md-3">
Principal Officer Name:</div>
<div class="col-md-2">
{{$data->poname}}</div>

<div class="col-md-4" style = "margin-left:20px;">
Address of Principal Officer:</div>
<div class="col-md-2">
{{$data->polocation}}</div>
</div>

<div class="row">
<div class="col-md-3">
Division:</div>
<div class="col-md-2">
@foreach ($bdivisions as $bdivisions)
                  @if($data->city ==$bdivisions->id)
                  {{$bdivisions->name}}</div>
                  @endif
                 @endforeach
<div class="col-md-4" style = "margin-left:20px;">
District:</div>
<div class="col-md-2">
@foreach ($bdistricts as $bdistricts)
                  @if($data->dad == $bdistricts->id)
       <td>{{$bdistricts->name}}</a></td>
       @endif
                 @endforeach
</div>
</div>
<div class="row">
<div class="col-md-3">
Tehsil:</div>
<div class="col-md-2">
@foreach ($btehsils as $btehsils)
                  @if($data->btehsil ==$btehsils->id)
                  {{$btehsils->name}}
                  @endif
                 @endforeach
                 </div>
<div class="col-md-4" style = "margin-left:20px;">
Phone No/Contact No:</div>
<div class="col-md-2">

       <td>{{$data->phone}}</a></td>

</div>
</div>
<div class="row">
<div class="col-md-3">
Payment for the quarter:</div>
<div class="col-md-2">
{{$data->pquarter}}</div>

<div class="col-md-4"style = "margin-left:20px;">
Email Address (If Any):</div>
<div class="col-md-2">
{{$data->email}}</div>
</div>

<h3><b>Bank Detail: </b></h3>
<div class="row" >
<div class="col-md-3" >
Cheque No: </div>
<div class="col-md-3">
{{$data->trans_no}}</div>
<div class="col-md-3" >
Transaction Date: </div>
<div class="col-md-2">
{{$data->trans_date}}</div>
</div>

<div class="row" style = "">
<div class="col-md-4">
Total Amount (In Rs): </div>
<div class="col-md-3">
{{$data->amount}}</div>

</div>




<div class="row" style = "">
<div class="col-md-4">
Please Attach File (If Any):</div>
<div class="col-md-4">
<img src="{{asset('/uploads/photo/'.$data->photo)}}" alt="Image {{$data->photo}}" class="d-block ui-w-100"style="item-align:center;border:1px solid"></div>

</div>


<button type="submit" style = "margin-left:50%; margin-bottom:5%; margin-top:20px;">Edit</button>


</form>

</div>
</div>
</div>
</div>
</div>
</body>
@endsection
</x-app-layout>





