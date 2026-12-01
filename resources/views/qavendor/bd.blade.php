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


<?php

 $i = 1;

?> 
<body>
<div class="container mt-4">


<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">

            <!-- Grid column -->

            <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Board Details</h1>

            </div>

            <!-- Grid column -->

        </div>
        @if(empty($olddata))
        <a href="/bd"> <button type="submit" style="background-color:royalblue"  class="btn" >Add Board Detail</button>
    @else
        <!-- Grid row -->

               <table id="myTable" class="table table-bordered red-border text-center">

            <thead>

                <tr>

                    <th><strong>#</strong></th>

                    <th><strong style="margin-top:0%">Province</strong></th>

                    <th><strong>District</strong></th>
                    <th><strong>Board</strong></th>

                     <th><strong>Action</strong></th>
                    

                     

                </tr>

            </thead>

<tbody>
   
@foreach($olddata as $oldda)

<tr>
    <td> {{$i}}</td>
    @foreach($province as $province)
    @if($oldda->province == $province->id)
    <td> {{$province->name}} </td>
    @endif
    @endforeach
    @foreach($bdistrict as $bd)
    @if($oldda->district == $bd->id)
    <td> {{$bd->name}} </td>
    @endif
    @endforeach
    @foreach($board as $board)
    @if($oldda->board == $board->id)
    <td> {{$board->name}} </td>
    @endif
    @endforeach
    <td> 
    <a href="{{ route('updatebd.edit',$oldda->id) }}">  <button type="submit" style="background-color:royalblue"  class="btn">Edit</button>
</td>
</tr>
</div>
<?php $i++; ?>
@endforeach
@endif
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

            </div>
          
        </div>
    </div>
</body>
    @endsection
</x-app-layout>



