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

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Application Received For DRTC Fund </h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->

           
       <div  class="table-responsive">
       <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr>

                   <th  style="color:black;background-color:#ebb434;"><strong>#</strong></th>

                   <th  style="color:black;background-color:#ebb434;"><strong>Name</strong></th>

                   <th  style="color:black;background-color:#ebb434;"><strong>Father/Spouse Name</strong></th>

                   <th  style="color:black;background-color:#ebb434;"><strong>PCRDP#</strong></th>
                   <th  style="color:black;background-color:#ebb434;"><strong>Fit-To-Work(Yes/No)</strong></th>

               <th  style="color:black;background-color:#ebb434;"><strong>Action</strong></th>

               </tr>

           </thead>





<tbody>



@forelse($pwdpinfos as $pwdpinfo)

<tr>

       

       <th >{{$i}}</th>

       <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</a></td>

       <td>{{$pwdpinfo->father_spouse_name}}</a></td>

       <td>{{$pwdpinfo->regnum}}</a></td>

       <td>{{$pwdpinfo->fittowork}}</a></td>
     

       <td>

       <a href="/Drtc.applicant/{{$pwdpinfo->pwdpinfos_id}}">

<button class="button" style="background-color:#6cc3d5;width:100%;" ><B>View_Details</B></button></a>
<!-- <a href="/Applicationdrtc/{{$pwdpinfo->id}}/edit" ><button class="button" style="background-color:#dd451b;width:40%;" ><B>Edit</B></button></a> -->
<a href="/DrtcServices/{{$pwdpinfo->pwdpinfos_id}}/edit">

<button class="button" style="background-color:#6cc3d5;width:100%;" ><B>Edit</B></button></a>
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
                   @endsection
</x-app-layout>