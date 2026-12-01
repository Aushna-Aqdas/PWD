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
    <link rel="stylesheet" href="css\Bootstrap1.css">
        
    <title>Document</title>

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

   <div  class="card-body">

       <!-- Grid row -->

       <div class="row">

           <!-- Grid column -->

           <div class="col-md-12">

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Application_Received_For_DRTC</h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->

       <div  class="table-responsive">   

       <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr class="table-primary sticky-top" >

                 
              
               <th style="color:white;background-color:#0E3E65; width:5px" scope="">#</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Types_Of_Disability</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Applicant</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Accepted By SWO</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Accepted By DRTC Committee</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Rejected By SWO</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Rejected By DRTC Committee</th>



                 
               </tr>

           </thead>





<tbody>




<tr>
@foreach($typeofds as $type)
       
<th style="border: solid rgb(86, 155, 211);"scope="row">{{$type->ID}}</th>
      
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Types}}</td>

      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Applicant}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Approvedswo}}</td>  
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Approved}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Rejectedswo}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Rejected}}</td>

      </tr>
     
       <?php $i++; ?>
       @endforeach 
   

                       </tbody>



                   </table>
                  
                   @endsection
</x-app-layout>