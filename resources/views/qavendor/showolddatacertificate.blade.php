<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('')}}
        </h2>
        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />
                @section('content')
<head>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'><link rel="stylesheet" href="/css/style1.css">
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

<header style="background-color:#2d3748;;  padding : 5px;" >


<nav aria-label="breadcrumb" class="main-breadcrumb">
           
<!-- <img src="{{asset('/images/logo.jpg')}}" style="width:45px;height:45px;"> -->
              
              {{-- <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a> --}}
              
            
          </nav>  
<!-- registration <button> css -->
<style>
.button {
  border: none;
  color: white;
  padding: 5px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 14px;
  margin: 2px 1.5px;
  transition-duration: 0.4s;
  cursor: pointer;
}


</style>
<!-- <button> registration css -->
</header>
<?php

 $i = 1;

?> 




<div class="container mt-4" style="width:700px;">


<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">

            <!-- Grid column -->

            <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Certificates Of  Old Data </h1>

            </div>

            <!-- Grid column -->

        </div>

        <!-- Grid row -->

        <?php
 $i = 1;
?>            

        <table id="myTable" class="table table-bordered red-border text-center"  style="width:600px;">

            <thead>

                <tr>

                    <th  style="width:20px;"><strong>Sr#</strong></th>

                    <th><strong>Certificate No.</strong></th>
                    <th><strong>Certificate Image</strong></th>
                    <th><strong>CNIC</strong></th>

                    

                </tr>

            </thead>
            <tbody>
            @foreach($olddata as $oldda)
            <td style= "text-align:center;"> {{$i}}
  
        </td> 
           



                <td> {{$oldda->certificate_no}}</td>
                <td>
    <a href="{{ route('oldentry.show',$oldda->id) }}" alt="Profile Image" style="max-width:100px; margin-top:10px;">{{$oldda->certificate_image}}</a></td> 


     <td>   <a href="/olddata/{{$oldda->certificate_image}}" alt="Profile Image" style="max-width:100px; margin-top:10px;">{{$oldda->certificate_image}}</a>
<form method="post" action="/olddata/cnic/{{$oldda->id}}">
  @csrf
     <input type="text" name="cnic" id="cnic" value="{{$oldda->cnic}}"> 
     <input type="submit" style="display: none" />
      </form>
      </td>
 
</tbody>

<?php $i++; ?>
@endforeach


       



@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>