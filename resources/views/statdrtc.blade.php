<!doctype html>
<html lang="en">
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
    <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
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

</head>
	

<body>
<nav style="background:#0E3E65" class="nav">
  <a style="text-align:center;" class="navbar-brand" href="">
  <i class="fa fa-home" style="color: white;"></i>

  </a>
            <div class="" id="navbarSupportedContent">
            <span class="navcenter mt-4" style="color: white; font-size: 2vw; text-align: center; padding: 30px; border: 1px;">PWD's</span>
                </ul>
            </div>
        </div>
    </nav>
                        

<?php
 $i = 1;
?> 

<div class="container mt-5" style="margin-left:200px;">
<div class="card mb-4" style="width:870px;">
    <div class="card-body" >
        <div class="row">
                 <div class="col-md-12">
                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">DRTC Old & Current Number of Files</h1>
                 </div>
        </div>

   <table id="myTable" class="table table-bordered red-border text-center">

            <thead>
                <tr >
                    <th style= "text-align:center;"><strong>#</strong></th>
                    <th style= "text-align:center;"><strong >Districts</strong></th>
                    <th style= "text-align:center;"><strong>Current Files</strong></th>
                     <th style= "text-align:center;"><strong>Old Files</strong></th>
                 </tr>
            </thead>
            
<tbody>   		
@foreach($drtcdata as $drtcda)
<tr>

    <td> {{$i}}</td> 
     @foreach ($district as $distric)
      @if($drtcda->district_id == $distric->id)
      <td >{{$distric->name}}</td>
       @endif
       @endforeach
       
    <td> {{$drtcda->current_data}} </td>
    <td> {{$drtcda->old_data}} </td>
    <?php $i++; ?>
    @endforeach   
</tr>
</tbody>


{{-- script for pagination --}}

    {{-- End script for pagination --}}

<script type="text/javascript">
    $(document).ready(function() {
        $('#example').dataTable( {
            "columnDefs": [
                { type: "phoneNumber", targets: 0 }
            ]
        } );
    } );
</script>
