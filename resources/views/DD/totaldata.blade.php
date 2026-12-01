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

	<style type="text/css">
    
		body {
       
       font-family: Helvetica, sans-serif; }
		h1, h2, h3 { margin-top:0; margin-bottom:0; }
    form {  
        
        margin-top: 15px; }
		form input { margin-right: 15px; }
		#results { display:inline-block; margin:0px; padding:0px; border:1px solid;  }
		.hide {
  display: none;
}

	</style>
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
	




	<div class="page-content" style = "background-color:white;">
	
  <div class="wizard-v5-content" style = "height:400px; width:900px;">
  
    <div class="wizard-form">
    
                  <div class="alert alert-success alert-block">
                      <button type="button" class="close" data-dismiss="alert"></button>
                          
                  </div>
                        
                
                  <div id="form-total">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-7" style = "margin-right:220px; margin-top:30px; margin-bottom:50px;">
<div class="card">
<div class="card-header "style="background-color:#2d3748;  ">
<h2 class="text-success text-light">April To June Data</h2>
</div>
 
  
<div class="card-body"> 
  
<form class="form-register" id="form-register" action="/tabsave" method="post" enctype="multipart/form-data">
@csrf
<div class="form-group">
<input type="hidden" id="user_id" name="user_id" value = "{{$user_id}}">
<input type="hidden" id="province_id" name="province_id" value = "{{$province_id}}">
<input type="hidden" id="district_id" name="district_id" value = "{{$district_id}}">
  
  <div class= "row">
  <div class = "col-md-2"></div>
<p> Month </p> 
<div class="col-md-4">
    <select class="form-control" id="month" name="month" style="height: 30px;">
            <option value="January">January</option>
            <option value="February">February</option>
            <option value="March">March</option>
            <option value="April">April</option>
            <option value="May">May</option>
            <option value="June">June</option>
            <option value="July">July</option>
            <option value="August">August</option>
            <option value="September">September</option>
            <option value="October">October</option>
            <option value="November">November</option>
            <option value="December">December</option>
</select>
</div>

<p> Year </p> 
<div class="col-md-3">
    <select class="form-control" id="year" name="year" style="height: 30px;">
        <option value="2010">2010</option>
        <option value="2011">2011</option>
        <option value="2012">2012</option>
        <option value="2013">2013</option>
        <option value="2014">2014</option>
        <option value="2015">2015</option>
        <option value="2016">2016</option>
        <option value="2017">2017</option>
        <option value="2018">2018</option>
        <option value="2019">2019</option>
        <option value="2020">2020</option>
        <option value="2021">2021</option>
        <option value="2022">2022</option>
        </select>
</div> 
</div>

<div class= "row">
<div class = "col-md-2"></div>
<p> TAB </p>
<div class="col-md-3" style = "margin-left:17px ;">
    <select class="tab form-control" id="board_tab" name="board_tab" style="height: 30px;">
    @foreach($mboards as $mboard)
    <option value="{{$mboard->id}}">{{$mboard->name}}</option>
                    @endforeach
</select>
<div class="col-md-3"></div>
</div>
</div>

<div class = "row">
    <div class = "col-md-7" style = "">
    <p> How Many Certificates are Registered? </p></div>
    <div class = "col-md-2">
    <input type="number" id="registered_certificate" class="form-control" name="registered_certificate" size = "10" style = "margin-right:40px;"></div>
  
</div>
<input type="submit" value="Submit"  style = "margin-left:40%; text-align:center;">

</div>
</div>
</div>
</form>
</div>   


<?php
 $i = 1;
?> 

<div class="container mt-5">
<div class="card mb-4" style="width:870px;">
    <div class="card-body">
        <div class="row">
                 <div class="col-md-12">
                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">List Of Data </h1>
                 </div>
        </div>

   <table id="myTable" class="table table-bordered red-border text-center">

            <thead>
                <tr>
                    <th><strong>#</strong></th>
                    <th><strong style="margin-top:0%">Month</strong></th>
                    <th><strong>Year</strong></th>
                     <th><strong>TAB</strong></th>
                     <th><strong>Certificates</strong></th>
                 </tr>
            </thead>

<tbody>   		
@foreach($tolddata as $toldda)
<tr>
    <td> {{$i}}</td>
    <td> {{$toldda->month}} </td>
    <td> {{$toldda->year}} </td>

    <td>
        @foreach($mboards as $mboard)
        @if($toldda->board_tab == $mboard->id)
     {{$mboard->name}} 
     @endif
     @endforeach
 </td>
    <td> {{$toldda->registered_certificate}} </td>
    <?php $i++; ?>
    @endforeach   
</tr>
</tbody>

{{-- script for pagination --}}
<script>
    $(document).ready(function(){
        $('#myTable').dataTable();
    });
    </script>
    {{-- End script for pagination --}}
<script type="text/javascript" src="jquery.dataTables.js"></script>
<script type="text/javascript" src="dataTables.filter.html.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#example').dataTable( {
            "columnDefs": [
                { type: "phoneNumber", targets: 0 }
            ]
        } );
    } );
</script>
 @endsection
</x-app-layout>