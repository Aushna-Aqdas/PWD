@extends('frontside.layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
@section('style')
<style>

    /*.sidbarContainer{*/
        
        /* height: 160% !important; */
        /*position:absolute !important;
        top:0px;
    }*/
   @media only screen and (max-width : 700px){
    .sidbarContainer{
        /* height:0% !important; */
        position:relative !important;
        top:0%;
    }
    #logo{
      display:none !important;
   }
    .right-float{
        float:right !important;
    }
      .top{

         margin-top:20% !important;
      }
      .margin-left{
         margin-left:0% !important
      }
      .px-4{

         padding-right: 0!important;

      }
      
      .grid {
         display: grid !important;
         grid-template-columns: 1fr 1fr  !important;
         grid-auto-rows: minmax(50px, auto);
        /*  margin-left:15px !important; */ /* grid-gap: 10px; */
         align-items:center;
      }


   }
   .col-md-3{
      padding-left: 0px !important;
   }
   .margin-left{
      margin-left:17.8%;
   }
   .margin-left-bottom{
      margin-left:18.8%;
   }
   .top{
      margin-top:2%;
   }

   .circle{
      width:100%;
      height:200px;
      border-radius:50%;
      background: blue;
   }
  #container{
     width:100%;
     height:50%;
   }
   .card-img-top {
      width: 100%;
      height: 15vw;
      object-fit: cover;
   }
   .custom-card{
      
      width:70%;
      height:40%;
      border-radius: 10%;
      background-color:#fff;
   }
   .rounded{
      border-radius: 1.25rem!important;
   }
   .px-4 {
    padding-right: 5.5rem!important;
   }
   .grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
      grid-auto-rows: minmax(100px, auto);
      grid-gap: 10px;
   }
   .w-75{
      width:90% !important;
   }
   .card-image-top{
      display:flex;
      justify-content:center;
   }
   .fontsize{
      font-size:12px !important;
   }
   #sub_header{
       display:none;
   }
   #calendar{
       width:100% !important;
       height:70% !important;
   }

   .fc-view{
       height:400px;
       overflow-x:auto;
   }
   .fc-view-container{
       height:400px;
       overflow-x:auto;
   }
   .fc-left h2{
       color:#0e3e66 !important;
   }
   .btn {
      width: 100%!important;
      font-size: 18px;
      background-color: white;
      outline-color: white;
      color: #0e3e66;
      border-radius:0%;
   }
   .btn:hover{
      background-color: #0e3e66;
      outline-color: white;
      color: white;
   }
   .fc-row .fc-week .fc-widget-content{
      height:20px !important;
   }
   .color{
      background-color:#b4583b;
      color:white;
   }
   .subcol{
      background-color:#2a377b;
      color:white;
   }
</style>

@endsection
@section('content')
<div class="container">
   <div class="card margin-left rounded-0 top">
      <div class="card-header d-flex justify-content-center text-white" style="background-color:#832f2c;">
         Disability Assessment Board
      </div>
         <?php 
            $total_pwds          = $boardDetail_withregn[0]->total_pwd + $boardDetail_withregn[1]->total_pwd;
            $total_appointments  = $boardDetail_withregn[0]->total_appointments + $boardDetail_withregn[1]->total_appointments;
            $total_tev           =  $boardDetail_withregn[0]->tev + $boardDetail_withregn[1]->tev;
            $total_labor         =  $boardDetail_withregn[0]->total_labor + $boardDetail_withregn[1]->total_labor;

            $total_intellectual_neuro_pwd    = $total_neuro_pwd + $total_intellectual_pwd;
            $total_intellectual_neuro_absent = $total_intellectual_absent + $total_neuro_absent;
            
         ?>
      <div class="card-header" style="background-color:#eac193;">
         <h6>District:{{$boardDetail_withregn[0]->district_name ?? 'No Data'}}</h6>
         <h6>Board Name:{{$boardDetail_withregn[0]->board_name ?? 'No Data'}}</h6>
      </div>
      <div class="card-header">
         <div class="row">
            <div class="col-md-6">
               <p>Total Appointments:{{$total_appointments ?? '0'}}</p>
            </div>
            <div class="col-md-6">
               <p>Fit to Work:{{$boardDetail_withregn[0]->total_fittowork ?? '0'}}</p>
            </div> 
         </div>
         <div class="row">
            <div class="col-md-6">
               <p>Total PWDs:{{$total_pwds ?? '0'}}</p>
            </div>
            <div class="col-md-6">
               <p>Not Fit to Work:{{$boardDetail_withregn[1]->total_fittowork ?? '0'}}</p>
            </div> 
         </div>
         <div class="row">
            <div class="col-md-6">
               <p>Total Absent:{{$boardDetail_absent_pwd[0]->total_pwd ?? '0'}}</p>
            </div>
            <div class="col-md-6">
               <p>TEVTA representative attended:{{$total_tev ?? '0'}}</p>
            </div> 
         </div>
         <div class="row">
            <div class="col-md-6">
               <!-- <p>Total Absent:4</p> -->
            </div>
            <div class="col-md-6">
               <p>Labor representative attended:{{$total_labor ?? ''}}</p>
            </div> 
         </div>
      </div>
      <div class="card-body">
         <table id="district" class="table table-striped table-bordered" style="width:100%">
            <thead>
               <tr>
                  <th colspan="2" class="color">Physical Impaired</th>
                  <th colspan="2" class="color">Visual Impaired</th>
                  <th colspan="2" class="color">Hearing Impaired</th>
                  <th colspan="2" class="color">Intellectual Impaired</th>
               </tr>
            </thead>
            <tbody>
              
               <tr>
                  <th class="subcol">PWDs</th>
                  <th class="subcol">Absent</th>
                  <th class="subcol">PWDs</th>
                  <th class="subcol">Absent</th>
                  <th class="subcol">PWDs</th>
                  <th class="subcol">Absent</th>
                  <th class="subcol">PWDs</th>
                  <th class="subcol">Absent</th>
               </tr>
               <tr>
               
                  <td>{{$total_physical_pwd ?? 'No'}}</td>
                  <td>{{$total_physical_absent ?? 'No'}}</td>
                  <td>{{$total_visual_pwd ?? 'No'}}</td>
                  <td>{{$total_visual_absent ?? 'No'}}</td>
                  <td>{{$total_hearing_pwd ?? 'No'}}</td>
                  <td>{{$total_hearing_absent??'No'}}</td>
                  <td>{{$total_intellectual_neuro_pwd??''}}</td>
                  <td>{{$total_intellectual_neuro_absent??''}}</td>
               </tr>
            </tbody>
         </table>
      </div>
   </div>
</div>
@endsection
@section('script')

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script>
   $(document).ready(function () {
      $('#district').DataTable();
   });
</script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

@endsection