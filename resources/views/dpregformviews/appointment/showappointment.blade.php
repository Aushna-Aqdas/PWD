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
<title>DP Details</title>
<meta charset="utf-8">
<meta name="csrf-token" content="content">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Appointment Booking</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
 
</head>
<div>
  
  
{{-- <nav aria-label="breadcrumb" class="main-breadcrumb">
           
<!-- <img src="{{asset('/images/logo.jpg')}}" style="width:45px;height:45px;"> -->
<a href="/aindex"><button class="btn btn-outline-primary">back</button></a>
              <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a>
              
            
          </nav>   --}}

</div>
<body>
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header"style="background-color:#2d3748;">
<h2 class="text-success text-light">PWD's Appointment Booking </h2>
</div>
<div class="card-body">
<table class="table table-bordered">
  <thead>
    <tr>
      @foreach ($pwdpinfo as $pwdpinfo)
      <th scope="col">Full Name: </th>
      <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</td>
      <th scope="col">{{$pwdpinfo->relationship}}</th>
      <td>{{$pwdpinfo->father_spouse_name}}</td>
      <th>Gender:</th>
      <td>{{$pwdpinfo->gender}}</td>
      
    </tr>
  </thead>
  <tbody>
    <tr>
      
      
      <th>CNIC:</th>
      <td>{{$pwdpinfo->cnic}}</td>
      <th>Age Group:</th>
      <td>{{$pwdpinfo->agegroup}}</td>
      <th >Type of Disability:</th>
      <td>{{$pwdpinfo->typeofd}}</td>
    </tr>
    
    <tr>
      
      <th>Cause of Disability:</th>
      <td>{{$pwdpinfo->causeofd}}</td>
      <th >Phone no:</th>
      <td >{{$pwdpinfo->phone}}</td>
    </tr>
    <tr>
     
      
    </tr>
    @endforeach
    @foreach ($appointments as $appointment)
    <tr>
      <th >Province:</th>
      @foreach ($provinces as $province)
      @if($appointment->aprovince == $province->id  )
      <td >{{$province->name}}</td>
       @endif
       @endforeach
      <th>District:</th>
      @foreach ($districts as $district)
      @if($appointment->adistrict == $district->id)
      <td >{{$district->name}}</td>
       @endif
       @endforeach
      <th>Medical Board:</th>
      @foreach ($boards as $board)
      @if($appointment->aboard == $board->id)
      <td >{{$board->name}}</td>
       @endif
       @endforeach
</tr>
<tr>
      <th>Appointment Date:</th>
      <td>{{$appointment->ddate}}</td>
      @endforeach
    </tr>
  </tbody>
</table>


</body>
@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>


