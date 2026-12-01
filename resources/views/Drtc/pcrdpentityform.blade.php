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
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
</head>
<body>
<?php

$i = 1;

?>

<div style="background-color:#0E3E65" class="container mt-4">









<div class="card mb-4">

   <div class="card-body">

       <!-- Grid row -->

       <div class="row">

           <!-- Grid column -->

           <div class="col-md-12">

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Funds Detail By DD DRTC </h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->


       <div  class="table-responsive">
       <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr>

                   <th  style="color:white;background-color:#0E3E65;">#</th>

                   <th  style="color:white;background-color:#0E3E65;">Name</th>

                   <th  style="color:white;background-color:#0E3E65;">District</th>



                   <th  style="color:white;background-color:#0E3E65;">Quarter</th>
                   <th  style="color:white;background-color:#0E3E65;">Amount</th>


               <th  style="color:white;background-color:#0E3E65;">Action</th>

               <th  style="color:white;background-color:#0E3E65;">Confirmed-By-PCRDP</th>
               </tr>

           </thead>





<tbody>



@forelse($entityforms as $entityforms)

<tr>



       <th >{{$i}}</th>

       <td>{{$entityforms->name}}</a></td>
     <div>  @foreach ($bdistricts as $bdistrict)
                  @if($entityforms->dad == $bdistrict->id)
       <td>{{$bdistrict->name}}</a></td>
@endif
       @endforeach</div>
       <td>{{$entityforms->pquarter}}</a></td>
       <td>{{$entityforms->amount}}</a></td>

       <td> <a href="/showform/{{$entityforms->id}}">

<button class="button" style="background-color:#6cc3d5;width:100%;" ><B>View_Details</B></button></a>

       </td>
       <td>  <form action="/Drtc.pcrdp/{{$entityforms->id}}"method="post">
       @method('patch')
        @csrf

                                    <select  id = "myListf" name="confirm" onchange = ""
                                           aria-describedby="" required>
                                          <option  disabled selected value>Verification Status</option>

                                          <option  value="Confirmed">
                                          Confirmed </option>
                                             <option  value="Not-Confirmed">
                                             Not-Confirmed </option>



                                        </select></a>
                                        <button type="submitt"style="width:100%;"  class="btn btn-success"><i class="fas fa-check-circle"></i></button>

</form></td>
       <div>
       <?php $i++; ?>

   </tr>



   @empty



<li>No data found</li>

@endforelse

                       </tbody>



                   </table>
                   </div>
</body>
@endsection
</x-app-layout>