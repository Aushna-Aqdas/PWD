<html lang="en">
<head>
  <title>Certificate</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
  <script src="{{asset('js/jquery.slim.min.js')}}"></script>
  <script src="{{asset('js/popper.min.js')}}"></script>
  <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>

   <!-- Google tag (gtag.js) -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
   <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
     gtag('js', new Date());
     gtag('config', 'G-MEJMNHHFKH');
   </script>
 <style>
     @media print{@page {size: landscape}}

     @media (min-width:900px) {

.za { 
     margin-left:80px;
     max-width:100px; 
     margin-top:10px;
   }   
   .dab{
     margin-left:120px;
   } 
   
     }
  @media (max-width:500px) {

 
 
  
 }
</style>
  
</head>

  
<body style= "margin-left:20px; margin-right:20px; margin-top:20px; margin-bottom:20px;"> 
    
<div class = "container-fluid"  style="border: 1px solid black;">
<div class = "row">
  <div class="col-md-1">
  <img  src="{{asset('images/swd.png')}}" alt="SWD Image " style="max-width:100px;" /></div>
  <div class = "col-sm-9" style = " margin-top:20px; text-align:center; margin-left:10px;"><b>GOVERNMENT OF THE PUNJAB <br>
                      <div style = "line-height:1em;">SOCIAL WELFARE AND BAIT-UL-MAAL DEPARTMENT <br>
                      (PROVINCIAL COUNCIL FOR THE REHABILITATION OF DISABLE PERSONS)</b></div></div>

<div class = "col-sm-1">
<img class="za"  src="{{asset('images/gov.png')}}"  alt="GOP Image " style="max-width:100px;  margin-top:10px;" /></div>
</div>                
<?php
                     $za='PCRDP/';
                     $z = url('/');
                     $hr = $z.'/'.$za;
                     ?>
<div class = row>
<div class="col-sm-1"> 
{!! QrCode::size(100)->generate("$hr") !!} 
</div>
        <div class ="col-sm-9" style = "text-align:center; line-height:1.5em;">
        <h1 style = "font-size:50px;"><u>DISABILITY CERTIFICATE</u></h1><br>
                      <p style = "font-size:25px; margin-left:30px;"> Assessment Board for the Persons with Disabilities <br>
                       District 
              
                 
                    
                    
                        
              
                    </p>
                     </div>
                      <div class = " col-sm-1">
                        <img class="za"  src="{{asset('/uploads/profileimg/')}}" alt="Image" style="max-width:100px; margin-top:10px;"  />
</div>
</div>
<div class = "row">
<div class= "col-sm-3"></div>
<div class= "col-sm-4"></div>
        <div class= "col-sm-5" style="text-align: left; line-height:1em;  margin-bottom:20px;"><b><div class = "dab">Reg No. : <br>
                   
                    Date: <br>
               
                 

                   
                       </b></div></div> 
                
</div>
<div class = "content" style =  "line-height: 2">
<div class = "row">
<div class = "col-sm-3">
      <b> 1-Name:</b></div>
     <div class = "col-sm-2"><div class = "line" style = "border-bottom: 1px solid black;">     
</div></div>
<div class = "col-sm-3">

<b> 2-Father's/ Spouse's Name:</b>
</div>
<div class = "col-sm-3"  style="border-bottom: 1px solid black ;"> 
</div>
</div>

<div class = "row">
<div class = "col-sm-3">
      <b> 3-Marital Status:</b></div>
     <div class = "col-sm-2" style = "border-bottom: 1px solid black;">
</div>
<div

class = "col-sm-3" style =  "line-height: 1" >
<b> 4-NIC/CNIC/B-Form/<br>
  NICOP NO:</b></div>
  
       <div class = "col-sm-3"   style="border-bottom: 1px solid black; margin-right:10px"> CNIC NO IS AWAITED</div>
     
    
</div>
{{-- to covert date --}}
<div class = "row">
     <div class = "col-sm-3">
         <b>5-Date of Birth:</b></div>
          <div class = "col-sm-2" style = "border-bottom: 1px solid black;">    
     
    </div> 

<div class = "col-sm-3">
<b> 6-Type of Disability:</b></div>
     <div class = "col-sm-3"   style="border-bottom: 1px solid black;">
         
</div>
</div>

<div class = "row">
<div class = "col-sm-3">
    <b>7-Qualification:</b></div> 
     <div class = "col-sm-2" style = "border-bottom: 1px solid black;"> 
</div>
<div class = "col-sm-3">
    
<b>  8-Nature of Disability:</b></div>
     <div class = "col-sm-3"   style="border-bottom: 1px solid black;">
          
        
</div>
</div>

<div class = "row">
<div class = "col-sm-3">
  
    <b>9-Cause of Disability:</b></div>
     <div class = "col-sm-3" style = "border-bottom: 1px solid black;">  
          
           
</div>
</div>
<div class = "row">
<div class = "col-sm-3">
    <b>10-Permanent Address:</b></div>
     <div class = "col-sm-5" style = "border-bottom: 1px solid black;"> 
</div>
</div>
<div class = "row">
<div class = "col-sm-3">
    <b>11-Present Address:</b></div>
     <div class = "col-sm-5" style = "border-bottom: 1px solid black;"> 
</div>
</div>
<div class = "row">
<div class = "col-md-4">
    <b>12-Recommendation of the Board:</b></div>
         
    <div class = "col-md-4"><b>(I)-Fit To Work :</b>&nbsp&nbsp</div>
</div>
<div class = "row"  >
<div class = "col-md-4">
 <b>13-If Fit to Work: Specify; </b><br>
                           <div style = "line-height: 1.2em;">  <b> (I) Job:</b>&nbsp&nbsp <br>
                                
                    <b> (II) Training:</b>&nbsp&nbsp
       
          <b> (II) Training:</b>&nbsp&nbsp
       
                            


                            <br>
                               </div></div>

<div class = "col-md-4">
 <b> 14-Other Recommendations: </b><br>
                              
 <div style = "line-height: 1.2em;">      <b>(I) Prosthesis:</b>&nbsp&nbsp <br>   
      <b>(II) Protective Equipment:</b>&nbsp&nbsp <br>
                               <b> (III) Medical Treatment: </b>&nbsp&nbsp <br>  </p> </div>
</div>
</div>
<div class = "row">

<div class = "col-md-2" style = "border: 1px dotted rgba(0, 0, 0, .5); border-style: dotted;margin-left:10px; margin-bottom:5px; "> </div>
<div class = "col-md-7"></div>
<div class = "col-md-2" style = "border-style: dotted; border: 1px dotted rgba(0, 0, 0, .5);  text-align:right; margin-bottom:5px"> </div>
</div>

<div class = "row" style =  "line-height: 1em">
<div class = "col-sm-9">
<b>  Deputy Director Social Welfare/<br>
                    Secretary Disability Assessment Board<br>
                    District <br></div>
                   
             

                <div class = "col-sm-3" > Medical Superintendent
                    <td ></td>
                 
              
                 /<br>
                      Chairman Disability Assessment Board <br>
                      District </b><br></div>

</div>
<div style="text-align:center; font-size:12px;">
  </p>This Certificate has been Generated by MIS, therefore no signature is required & this certificate can be verified at (dpmis.punjab.gov.pk)</p>
</div>

</body>

     
           
    
</html>               