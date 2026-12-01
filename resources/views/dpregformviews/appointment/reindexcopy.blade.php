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

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Information Of Re-Appointments</h1>

            </div>

            <!-- Grid column -->

        </div>

        <!-- Grid row -->

        <table id="myTable" class="table table-bordered red-border text-center">

            <thead>
                <tr>
                    <th><strong>#</strong></th>
                    <th><strong>Picture</strong></th>
                    <th><strong>CNIC Number</strong></th>
                    <th><strong>Full Name</strong></th>
                    <th><strong>Appointment For</strong></th>
                    <th><strong>Medical Board</strong></th>
                    <th><strong>Appointment date</strong></th>
                     <th><strong>Action</strong></th>
                </tr>
            </thead>

<tbody>

@forelse ($appointments as $appointment)
<tr>

        <td>{{$i}}</td>

     
        <td><img src="{{asset('/uploads/profileimg/'.$appointment->image)}}" alt="Image {{$appointment->image}}" style="max-width:100px;" /></td>
        <td>{{$appointment->cnic}}</a></td>

        <td>{{$appointment->firstname}} {{$appointment->lastname}}</td>
        
        
        
        {{-- @if ($appointment->appointments_id == $appointment->id) --}}
        @forelse (App\Models\Type::all() as $key => $typeofd)
        @if($appointment->typeofd == $typeofd->id)
      <td >{{$typeofd->name}}</td>
       @endif
       
       @empty

      

    <li>No data found</li>
    
    @endforelse
        
       @forelse ($boards as $board)
      @if($appointment->aboard == $board->id)
      <td >{{$board->name}}</td>
       @endif
       @empty


    
    <li>No data found</li>
    
    @endforelse
        <td>{{$appointment->ddate}}</td>
        
    
     <td>

        <div>



            @if (Route::has('login'))
                
            @auth

             {{-- <!-- <li class="nav-item mx-0 mx-lg-1"> <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a></li> --> --}}
              
                  
                {{-- <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"> --}}
             @if(auth()->user()->hasrole('vendor'))
              <a
                                                                            href="{{ route('user-registration.show', $appointment->pwdpinfos_id) }}">
                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">View
                                                                                Details</button></a>
             @can('medicalreport-create') 
             <a href="{{ route('medicalreport.oldfilecreate',$appointment->id) }}"><button class="button" style="background-color:#008CBA; border-radius: 10px">Old Record Medical Report/Certificate</button></a>
              @endcan 
                 @elseif(auth()->user()->hasrole('Assessment Board'))
                
 @can('appointment-list')
 <a href="{{ route('appointment.show',$appointment->pwdpinfos_id) }}">
 <button class="button" style="background-color:#008CBA; border-radius: 10px" >View Appointment Details</button></a>
 @endcan
 
 <!-- @can('appointment-edit')
 <a href="{{ route('appointment.edit',$appointment->pwdpinfos_id) }}"><button class="button" style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
 @endcan -->
 
  @can('medicalreport-create') 
 <a href="{{ route('medicalreport.recreatecopy',$appointment->pwdpinfos_id) }}"><button class="button" style="background-color:#008CBA; border-radius: 10px"></button></a>
  @endcan 
 
<!--  @can('appointment-delete')
 {!! Form::open(['method' => 'Delete','route' => ['appointment.destroy', $appointment->pwdpinfos_id],'style'=>'display:inline']) !!}
 {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
 {!! Form::close() !!}
 
 @endcan -->
                
                 @else(auth()->user()->hasrole('user'))
                
 @can('appointment-list')
 <a href="{{ route('appointment.show',$appointment->pwdpinfos_id) }}">
 <button class="button" style="background-color:#008CBA; border-radius: 10px" >View Appointment Details</button></a>
 @endcan
 
<!--  @can('appointment-edit')
 <a href="{{ route('appointment.edit',$appointment->pwdpinfos_id) }}"><button class="button" style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
 @endcan -->
 
  @can('medicalreport-create') 
 <a href="{{ route('medicalreport.recreatecopy',$appointment->pwdpinfos_id) }}"><button class="button" style="background-color:#008CBA; border-radius: 10px">Medical Report</button></a>
  @endcan 
 
 <!-- @can('appointment-delete')
 {!! Form::open(['method' => 'Delete','route' => ['appointment.destroy', $appointment->pwdpinfos_id],'style'=>'display:inline']) !!}
 {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
 {!! Form::close() !!}
 
 @endcan -->
                 @endif
             
             </li>    
             @else
        <li class="nav-item mx-0 mx-lg-1"><a  class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a></li>

            @if (Route::has('register'))
            <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Register</a></li>
            @endif
        @endauth
    
    
@endif












</div>

        </td>

         <?php $i++; ?>

    </tr>

    

    @empty



<li>No data found</li>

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
@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>