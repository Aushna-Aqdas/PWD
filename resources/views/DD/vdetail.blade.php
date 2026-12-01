<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}

        </h2>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />
                @section('content')
                <head>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'><link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">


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

<div style="background-color:#0E3E65" class="container mt-4">









<div class="card mb-4">

   <div class="card-body">

       <!-- Grid row -->

       <div class="row">

           <!-- Grid column -->

           <div class="col-md-12">

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Detail Of Leaving Candidate</h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->


       <div  class="table-responsive">
       <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr>

                   <th style="color:black;background-color:#ebb434;"><strong>#</strong></th>

                   <th style="color:black;background-color:#ebb434;"><strong>First Name</strong></th>

                   <th style="color:black;background-color:#ebb434;"><strong>Birth Certificate#</strong></th>

                   <th style="color:black;background-color:#ebb434;"><strong>Visitor Name</strong></th>
                   <th style="color:black;background-color:#ebb434;"><strong>Leaving Date</strong></th>


               </tr>

           </thead>





<tbody>



@forelse($visitors as $visitor)

<tr>



       <th>{{$i}}</th>

       <td>{{$visitor->name}}</a></td>

       <td>{{$visitor->orphan_bnumber}}</a></td>

       <td>{{$visitor->visitorname}}</td>

       <td>{{$visitor->indate}}</td>





       <div>
       <?php $i++; ?>

   </tr>



   @empty



<li>No data found</li>

@endforelse

                       </tbody>



                   </table>
                   </div>

                @endsection
            </div>

        </div>
    </div>




</x-app-layout>