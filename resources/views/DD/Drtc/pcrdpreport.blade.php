<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\Bootstrap1.css">
        
    <title>Document</title>
    <style>
table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
</style>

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

                 
              
             
      <th colspan="11" class="text-center"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Types_Of_Disability</th>
     



                 
               </tr>
               <tr>
               <th style="color:black;background-color:#ebb434; width:5px" scope="">#</th>
               <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">District</th>
                   <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Deaf & Dumb</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Hearing Impaired</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Hemophilia and Von-Willebrand Disease</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Intellectual Impaired</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Medicine Treatment</th> 
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Neurological Disorder</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Physical Impaired</th>  
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Skin</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:10px"  scope="">Visually Impaired</th></tr>       
    </thead>





<tbody>




<tr>
@foreach($totalaps as $type)
       
<th style="border: solid rgb(86, 155, 211);"scope="row">{{$type->id}}</th>
<th style="border: solid rgb(86, 155, 211);"scope="row">{{$type->name}}</th>
      
    
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Deaf_Dumb}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Hearing_Impaired}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Hemophilia_and_Non_Willebrand_Disease}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Intellectual_Impaired}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Medicine_Treatment}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Neurological_Disorder}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Physical_Impaired}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Skin}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Visually_Impaired}}</td> 

      </tr>
     
       <?php $i++; ?>
       @endforeach 
   

                       </tbody>



                   </table>
                  
</body>
</html>