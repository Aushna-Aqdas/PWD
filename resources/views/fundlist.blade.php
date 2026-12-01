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

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Funds Detail By PCRDP DRTC </h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->


       <div  class="table-responsive">
       <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr>

                   <th  style="color:white;background-color:#0E3E65;">#</th>

                   <th  style="color:white;background-color:#0E3E65;">Division</th>

                   <th  style="color:white;background-color:#0E3E65;">District</th>



                   <th  style="color:white;background-color:#0E3E65;">Amount</th>


               <th  style="color:white;background-color:#0E3E65;">Action</th>

               </tr>

           </thead>





<tbody>



@forelse($utilized as $entityforms)

<tr>



       <th >{{$i}}</th>

       <td>
        <?php
        $division  = App\Models\BDivision::all();

            ?>
            @foreach ($division as $div)
                @if($div->id == $entityforms->Division)
                {{$div->name}}
                @endif
                @endforeach
            
       </td>
     
       <td> <?php
        $district  = App\Models\Bdistrict::all();

            ?>
            @foreach ($district as $dis)
                @if($dis->id == $entityforms->District)
                {{$dis->name}}
                @endif
                @endforeach</td>
       <td>{{$entityforms->amount}}</a></td>

       <td> 
        <div class="d-flex ">
            <a class="w-50 px-2" href="/funddetail/{{$entityforms->id}}">

                <button class="button" style="background-color:#6cc3d5;width:100%;" ><B>View_Details</B></button></a>
                <a class="w-50 px-2"  href="/fundedit/{{$entityforms->id}}">
                
                    <button class="button" style="background-color:#ee952e;width:100%;" ><B>EDIT</B></button></a>
        </div>
       </td>
       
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