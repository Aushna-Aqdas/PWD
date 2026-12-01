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
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
{{-- End Links for pagination --}}
</head>  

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

.button1 {
  background-color: white; 
  color: black; 
  border: 2px solid #4CAF50;
  border-radius: 6px;
}

.button1:hover {
  background-color: #4CAF50;
  color: white;
  border-radius: 6px;
}


</style>
<!-- <button> registration css -->
</header>
<?php

 $i = 1;

?> 






<div class="container mt-4">


<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">

            <!-- Grid column -->

            <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">PWD'S REQUEST FOR UPDATE INFORMATION</h1>

            </div>

            <!-- Grid column -->

        </div>

        <!-- Grid row -->

            

        <table id="myTable" class="table table-bordered red-border text-center">

            <thead>

                <tr>

                    <th><strong>id</strong></th>

                    <th><strong>First Name</strong></th>

                    <th><strong>Last Name</strong></th>

                    <th><strong>Cnic</strong></th>

                    
                     <th><strong>Phone</strong></th>
                     <th><strong>View</strong></th>

                </tr>

            </thead>

<tbody>


<tr>
        @forelse ($pwdpinfos as $pwdpinfo)
            
        
        <td>{{$i}}</td>

     
        <td>{{$pwdpinfo->firstname}}</td>
        <td>{{$pwdpinfo->lastname}}</td>
        <td>{{$pwdpinfo->cnic}}</td>

        <td>{{$pwdpinfo->phone}} </td>
        
        
        
        {{-- @if ($appointment->appointments_id == $appointment->id) --}}
       
      
        
    
     <td>
        
           
               
           
            <div>
                <a class="text-white" href="/changing/{{$pwdpinfo->pwdpinfo_id}}" ><button class="btn  btn-primary text-white "> View</button></a>
            </div>
                
            
       
        <?php $i++; ?>

        </td>
</tr>
        @empty
            <tr> No results found</tr>
        @endforelse

         

    

    

    

                        </tbody>



                    </table>

                    

                </div>

            </div>
</p> 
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
<script>
    $(document).ready(function(){
        $('#logoutDivId').removeClass('hidden');
    });
</script>
@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>