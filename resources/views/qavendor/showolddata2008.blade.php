<x-app-layout>

  <x-slot name="header" >
 
      <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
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


<div class="container mt-4">


<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">

            <!-- Grid column -->

            <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">DETAIL INFORMATION</h1>

            </div>

        </div>
</div>
</div>
                </div>
</header>
<body>             
<div class = "col">
                <h4 style = "text-align:center" > <b> District: </b> 
                @foreach($olddata as $oldda)
{{$oldda->bdistrict}}
@foreach($bdistrict as $bd)
    @if($oldda->district == $bd->id)
    <td> {{$bd->name}} </td>
    @endif
    @endforeach
@endforeach 
                </h4>
                <div>
<div> <h4 style = "text-align:center"> <b>PCRDP:</b> 
                     @foreach($olddata as $oldda)
{{$oldda->certificate_no}}
@endforeach 
</h4>
</div>
</div>
</div>
<div style = "text-align:center">
     <img src="{{asset('/olddata2008/'.$oldda->certificate_image)}}" style="margin-left:20%; width:50%;height:50% ;">

</div>

@endsection
</x-app-layout>





