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
	
<meta name="csrf-token" content="content">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >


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
	
  <div class="wizard-v5-content" style = "width:900px;">
  
    <div class="wizard-form">
    
                  <div class="alert alert-success alert-block">
                      <button type="button" class="close" data-dismiss="alert"></button>
                          
                  </div>
                          


<?php
 $i = 1;
?> 

<div class="container mt-5">
<div class="card mb-4" style="width:870px;">
    <div class="card-body">
        <div class="row">
                 <div class="col-md-12">
                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Bait-Ul-Maal Old Data Files </h1>
                 </div>
        </div>

   <table  class="table table-bordered red-border text-center">

            <thead>
                <tr>
                    <th style=" text-align:center;"><strong>#</strong></th>
                    <th style=" text-align:center;"><strong>District</strong></th>
                     <th style=" text-align:center;"><strong>Tehsil</strong></th>
                    <th style=" text-align:center;"><strong >Year</strong></th>
                     <th style=" text-align:center;"><strong>Old Files</strong></th>
    
                 </tr>
            </thead>

<tbody>   		

@foreach($baitulmaal as $bm)
<tr>
    <td> {{$i}}</td>
    <td>
            @foreach($district as $dist)
        @if($bm->district_id == $dist->id)
     {{$dist->name}} 
     @endif
     @endforeach</td>

    
@if($bm->tehsil_id == '')
  <td></td>
@else
 @foreach($tehsil as $teh)
        @if($bm->tehsil_id == $teh->id)

        <td>{{$teh->tname}} </td>

     @endif

     @endforeach
@endif
    <td> {{$bm->fromyear}} -  {{$bm->toyear}}  </td>

    <td><a href="{{asset('/baitulmaal/'.$bm->oldfile)}}"  target="blank" alt="" >Old Data File</a><br> </td>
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