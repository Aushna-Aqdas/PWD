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
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Deputy Director</title>
    

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >

<link href="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/css/bootstrap.min.css" rel="">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>

</head>
<style>
     
      .footerlogo {
        text-align: center;
        height: 30px;
        width: 30px;
        margin: 20px;
      }
     
     
      .box {
        direction: rtl;
        display: flex;
        justify-content: center;
}
@media screen and (max-width: 2000px){

  .contain{
    width:1000px;
    margin-left:60px;

}
}
@media screen and (max-width: 500px){

  .contain{
    width:400px;
    margin-left:0px;

  }
 
}
         .hovertexta {
            position: relative;
  
}
.hovertexta:before {
  content: attr(data-hover);
  visibility: hidden;
  opacity: 0;
  width: max-content;
  background-color: black;
  color: #fff;
  text-align: center;
  border-radius: 5px;
  padding: 5px 5px;
  transition: opacity 1s;
  position: absolute;
  right:0%;
  top: 110%;
}

.hovertexta:hover:before {
  opacity: 1;
  visibility: visible;
}




    .hovertext {
  position: relative;
  float:right;
}

.hovertext:before {
  content: attr(data-hover);
  visibility: hidden;
  opacity: 0;
  width: max-content;
  background-color: black;
  color: #fff;
  text-align: center;
  border-radius: 5px;
  padding: 5px 5px;
  transition: opacity 1s ease-in-out;

  position: absolute;
  z-index: 1;
  right: 0;
  left:0%;
  top: 110%;
}

.hovertext:hover:before {
  opacity: 1;
  visibility: visible;
}
.print-button {
  text-align: center;
  
  display: inline-block;
    cursor: pointer;
    margin-top: 1em;
    padding: .5em 1em;
    color: white;
    text-decoration: none;
    font-size: 20px;
    border-radius: 3px;
    transition: .3s;
    background: #0e3e65;
    margin-left:45%;
    width:150px;
    }
   
</style>

	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<!-- Font-->
	<link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
	 <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css"> 
      <!-- {{ url('css/app.css') }} -->
	<!-- Main Style Css -->
	<link rel="stylesheet" href="/css/style.css"/>
	<!-- webcame link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
	<link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/layout.css" />
    <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
    <link rel="stylesheet" href="cam/cropper/cropper.css" />
<meta name="csrf-token" content="content">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >


{{-- dependent dropdown --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
{{-- Links for pagination --}}
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">   
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
{{-- End Links for pagination --}}

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>
</head>
	


<body>
	
    <div class="wizard">
    
      <div class="wizard-form">
      
                    <div class="alert alert-success alert-block" style = "">
                        <button type="button" class="close" data-dismiss="alert"></button>
                            
                    </div>
        

    <?php
 $i = 1;
?> 
<div class="print-button">
  
  <button><span style="background-color:#0e3e65;" class="print-button__content  js__action--print" title="Print this page">
    Print Button
</button></span>
  
</div>
<div class="container mt-5" style="">
<div class="card mb-4" style="">
    <div class="card-body" style = "" >
        <div class="row">
        <form action="" method="get">
@csrf
                 <div class="col-md-12">
                <h4 class="pt-3 pb-4 text-center font-bold font-up danger-text" style="margin-left:400px;"><b>DISTRICT FACILITATION CELLS</b>
            
            </h4>
                
        </div>
</div>
</form>
   <table id="myTable" class="table table-bordered red-border text-center" style="">

            <thead>
                <tr >
                <th style= "text-align:center;"><strong>Sr#</strong></th>
                    <th style= "text-align:center;"><strong>District</strong></th>
                    <th style= "text-align:center;"><strong>Board</strong></th>
                
                    <th style= "text-align:center;"> <span class="hovertext" data-hover="District Facilitation Cells established (Yes/No)"> 
                        <strong>District FC</strong></span></th>
                    
                    <th style= "text-align:center;"> <span class="hovertext" data-hover="Number of PWDs guided and facilitated for applying job in public and private sector"> 
                        <strong>Guided For Job</strong></span></th>

                     <th style= "text-align:center;"> <span class="hovertext" data-hover="Number of PWDs who were given information of available vacancies/job advertisements against 3% quota"> 
                        <strong># of Info against 3% </strong></span></th>

                     <th style= "text-align:center;"> <span class="hovertext" data-hover="Number of PWDs who were provided regular employment in the district"> 
                        <strong># of Regular Emp</strong></span></th>

                     
                     <th style= "text-align:center;"> <span class="hovertext" data-hover="Number of private establishment visited in coordination with DMCs"> 
                        <strong># of Private Visitors</strong></span></th>

            
                     <th style= "text-align:center;"> <span class="hovertext" data-hover="Number of PWDs placed for job in private establishment"> 
                        <strong># of PWD Placed for Job</strong></span></th>

                    
                     <th style= "text-align:center;"> <span class="hovertexta" data-hover="Database of PWDs employed in public or private sector maintained (Yes/No)"> 
                        <strong>Database Maintained</strong></span></th>
                   
                 </tr>
                 </thead>
               
                 <tbody> 
                 @foreach ($data as $monthlyr)            
                 <tr >
                    
    <td style= "text-align:center;"> {{$i}}</td> 
    @foreach ($district as $distric)
    @if($monthlyr->district_id == $distric->id)
      <td style= "text-align:center;" >{{$distric->name}}</td>
      @endif
       @endforeach
        

       @foreach ($dab as $dabs)
    @if($monthlyr->dab == $dabs->id)
      <td style = "text-align:center;" >{{$dabs->name}}</td>
      @endif
       @endforeach
       <td style= "text-align:center;">{{$monthlyr->DFC}}</td>
       <td style= "text-align:center;">{{$monthlyr->Applying_Job}}</td>
       <td style= "text-align:center;">{{$monthlyr->Vacancies}}</td>
       <td style= "text-align:center;">{{$monthlyr->Regular_Employment}}</td>   
       <td style= "text-align:center;">{{$monthlyr->Visited_DMC}}</td>
       <td style= "text-align:center;">{{$monthlyr->Placed_job}}</td>
       <td style= "text-align:center;">{{$monthlyr->Database}}</td>                 
                      
            
     


</tbody>

</table>


<div class="col-md-12">
                <h4 class="pt-2 pb-3 text-center font-bold font-up danger-text" style="text-align:center;"><b>PROGRESS REPORT OF DISTRICT COMPLAINTS AND READRESSAL COMMITTEES</b>
 
</h4></div>
 

   <table id="myTable" class="table table-bordered red-border text-center"  style="">

            <thead>
                <tr >
                <th style= "text-align:center;"><strong>Sr#</strong></th>
                    <th style= "text-align:center;"><strong>District</strong></th>
                    <th style= "text-align:center;"><strong>Board</strong></th>
                    <th style= "text-align:center;"><strong ># of Complaints Filed to DCRC</strong></th>
                    <th style= "text-align:center;"><strong> # of Complaints Received</strong></th>
                     <th style= "text-align:center;"><strong> Pending Complaints</strong></th>
                     <th style= "text-align:center;"><strong >Complaints Referred to PCRDP</strong></th>
                   
                 </tr>
                 </thead>
               
                 <tbody>  
               
                 <tr>
              
    <td style = "text-align:center;"> {{$i}}</td> 
    @foreach ($district as $distric)
    @if($monthlyr->district_id == $distric->id)
      <td style = "text-align:center;" >{{$distric->name}}</td>
      @endif
       @endforeach
       @foreach ($dab as $dabs)
    @if($monthlyr->dab == $dabs->id)
      <td style = "text-align:center;" >{{$dabs->name}}</td>
      @endif
       @endforeach
       
       <td style = "text-align:center;" >{{$monthlyr->Complaints_Filed}}</td>
       <td style = "text-align:center;">{{$monthlyr->Complaints_Received}}</td>
       <td style = "text-align:center;">{{$monthlyr->Pending_Complaints}}</td>
       <td style = "text-align:center;">{{$monthlyr->Referred_PCRDP}}</td>
       
    
    <?php $i++; ?>
   
     
 		


</tbody>
</table>
<div class="col-md-12">
                <h4 class="pt-3 pb-4 text-center font-bold font-up danger-text" style = "text-align:center;"><b>DISTRICT MONITORING COMMITTEES</b>


                 </div></h4>

   <table id="myTable" class="table table-bordered red-border text-center"  style="">

            <thead>
                <tr >
                <th style= "text-align:center;"><strong>Sr#</strong></th>
                    <th style= "text-align:center;"><strong>District</strong></th>
                    <th style= "text-align:center;"><strong>Board</strong></th>

                  <th class="my" style= "text-align:center;">
                  <span class="hovertext" data-hover="No. of Private Establishment Visited"> 
                    <strong ># of Visitors</strong></span></th>
            
                <th style= "text-align:center;"> <span class="hovertext" data-hover="No. of PWDs Guided & Facilitated for applying job in Private Establishment"> 
                    <strong>PWDs guided for Private Job </strong></span></th>
                    
                     <th style= "text-align:center;"> <span class="hovertext" data-hover=" No. of PWDs who were placed in Private Establishments "> 
                        <strong># of PWD Placed</strong></span></th>

                        <th style= "text-align:center;"> <span class="hovertext" data-hover="Database of PWDs employed in Private Sector maintained (Yes/No)"> 
                        <strong>Database Maintainied for Private</strong></span></th>

                        <th style= "text-align:center;"> <span class="hovertext" data-hover="No. of meetings held with Chamber of Commerce & Industries"> 
                        <strong># of Meetings with Chamber</strong></span></th>

                        <th style= "text-align:center;"> <span class="hovertext" data-hover="Total Funds Collected / Deposited"> 
                        <strong>Funds Collected</strong></span></th>
                     
                        <th style= "text-align:center;"> <span class="hovertexta" data-hover="How many Disability Certificate of PWDs employed in Private Establishment verified?" style=""> 
                        <strong># of PWDs In Private</strong></span></th>
                    
                   
                 </tr>
                 </thead>


               
                 <tbody>  
              
                 <tr>
                    
    <td  style= "text-align:center;"> {{$i}}</td> 
    @foreach ($district as $distric)
    @if($monthlyr->district_id == $distric->id)
      <td  style= "text-align:center;" >{{$distric->name}}</td>
      @endif
       @endforeach
      
       @foreach ($dab as $dabs)
    @if($monthlyr->dab == $dabs->id)
      <td style = "text-align:center;" >{{$dabs->name}}</td>
      @endif
       @endforeach
       <td  style= "text-align:center;">{{$monthlyr->Establishment_Visited}}</td>
       <td  style= "text-align:center;">{{$monthlyr->Applying_Job_Private}}</td>
       <td  style= "text-align:center;">{{$monthlyr->Placed_Private}}</td>
       <td  style= "text-align:center;">{{$monthlyr->Employed_Sector}}</td>   
       <td  style= "text-align:center;">{{$monthlyr->Meetings}}</td>
       <td  style= "text-align:center;">{{$monthlyr->Funds}}</td>
       <td  style= "text-align:center;">{{$monthlyr->Disability_Certificate}}</td>
       @endforeach      
</tr>   
</tbody>


</table>
<script type="text/javascript">
    $(document).ready(function() {
        $('#example').dataTable( {
            "columnDefs": [
                { type: "phoneNumber", targets: 0 }
            ]
        } );
    } );

    $("#date").datepicker( {
    format: "mm-yyyy",
    startView: "months", 
    minViewMode: "months"
});


</script>

<div class="box col-sm-12 pb-0px margin-bottom:0px" style="">
        <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
        <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
        <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
      </div>

    </div>
  </body>
  <script>
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>
<script>
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>

<script>
        $(document).ready(() => {
          $(document.body).on("click", ".card[data-clickable=true]", (e) => {
            var href = $(e.currentTarget).data("href");
            window.location = href;
          });
        });
        jQuery(document).ready(function (e) {
        function t(t) {
            e(t).bind("click", function (t) {
                t.preventDefault();
                e(this).parent().fadeOut()
            })
        }
        e(".dropdown-toggle").click(function () {
            var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
            e(".button-dropdown .dropdown-menu").hide();
            e(".button-dropdown .dropdown-toggle").removeClass("active");
            if (t) {
                e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(".button-dropdown").children(".dropdown-toggle").addClass("active")
            }
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle").removeClass("active");
        })
    });
      </script>
<script>
$('.js__action--print').click(function() {
    window.print();
    return false;
});
</script>

@endsection
</x-app-layout>

