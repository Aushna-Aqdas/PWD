@extends('frontside.layouts.app')

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/3.3.7/paper/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


@section('style')

<style>
body {
  padding: 15px;
}

.table-hideable td,
.table-hideable th {
  width: auto;
  transition: width .5s, margin .5s;
}

.btn-condensed.btn-condensed {
  padding: 0 5px;
  box-shadow: none;
}

/* use class to have a little animation */
.hide-col {
  width: 0px !important;
  height: 0px !important;
  display: block !important;
  overflow: hidden !important;
  margin: 0 !important;
  padding: 0 !important;
  border: none !important;
}
    .sidbarContainer{
        
        /* height: 160% !important; */
        position:absolute !important;
        top:0px;
    }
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
   /* .margin-left{
      margin-left:17.8%;
   } */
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
     width:400%;
     height:50%;
   }
   .card-img-top {
      width: 200%;
      height: 15vw;
      object-fit: cover;
   }
   .custom-card{
      
      width:200%;
      height:40%;
      border-radius: 05%;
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
#header{
   display:none;
}
#sidebar{
   display: none;
}
              .table-wrapper-2  {
            display: block;
            max-height: 600px;
            overflow-y: auto;
            overflow-x:  auto;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            width: 100%;
          }
          </style>


@endsection
@section('content')

<div class="container">
  
   <div class="card margin-left rounded-0 top">
      
      <div class="card-header d-flex justify-content-center text-white" style="background-color:#832f2c;" >
       <h4> Disability Assessment Board(DAB) Report After Completion </h4>
      </div>
      <div class="card-header" style="background-color:#eac193;">
      
      </div>
      <div class="card-header">
       
         <div class="row">
            <div class="col-md-20">
               @foreach($pwds as $pwd)
              <b> <h1>Total PWDs:<a href="{{ route('director.totalpwd') }}" >{{$pwd->pwd}}</a></h1></b>
               @endforeach
            </div>
         </div>
      </div>
     
      <div class="table-wrapper-2">
         <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
            <thead>
               <tr class="sticky-top">
                  <th colspan="1" class="color" style="text-align: center">District</th>
                  <th colspan="1" class="color" style="text-align: center">DAB</th>
                  <th colspan="1" class="color" style="text-align: center">Total PWDs</th>
                  
                  <th colspan="5"  class="color" style="text-align: center">Physical Impaired</th>
             
                  <th colspan="5" class="color" style="text-align: center">Visual Impaired</th>
           
                  <th colspan="5" class="color" style="text-align: center">Hearing Impaired</th>
        
                  <th colspan="5" class="color" style="text-align: center">Intellectual Impaired</th>
                  <th colspan="2" class="color" style="text-align: center">Fit to Work</th>

                  {{-- <th colspan="2" class="color" style="text-align: center">TEVTA Member</th>
                  <th colspan="2" class="color" style="text-align: center">Labor Member</th> --}}
               </tr>
               
            </thead>
            
            <tbody>
              
               <tr class="sticky-top">
                  <th class="subcol"></th>
                  <th class="subcol"></th>
                  <th class="subcol"></th>
                  <th   class="subcol"  style="text-align: center">Total</th>
                  <th   class="subcol" style="text-align: center">Absent</th>
                  <th class="subcol" style="text-align: center">Male
                  </th>
                  <th class="subcol" style="text-align: center">Female</th>
                  <th class="subcol" style="text-align: center">Transgender</th>
                  <th class="subcol" style="text-align: center" >Total</th>
                  <th class="subcol" style="text-align: center" >Absent</th>
                  <th class="subcol" style="text-align: center">Male</th>
                  <th class="subcol" style="text-align: center">Female</th>
                  <th class="subcol" style="text-align: center">Transgender</th>
                  <th class="subcol" style="text-align: center" >Total</th>
                  <th class="subcol" style="text-align: center" >Absent</th>
                  <th class="subcol" style="text-align: center">Male</th>
                  <th class="subcol" style="text-align: center">Female</th>
                  <th class="subcol" style="text-align: center">Transgender</th>
                  <th class="subcol" style="text-align: center">Total</th>
                  <th class="subcol" style="text-align: center">Absent</th>
                  <th class="subcol" style="text-align: center">Male</th>
                  <th class="subcol" style="text-align: center">Female</th>
                  <th class="subcol" style="text-align: center">Transgender</th>
                  <th class="subcol" style="text-align: center" >Yes</th>
                  <th class="subcol" style="text-align: center">No</th>
                  {{-- <th class="subcol" style="text-align: center">Total</th>
                  <th class="subcol" style="text-align: center">Absent</th>
                  <th class="subcol" style="text-align: center">Total</th>
                  <th class="subcol" style="text-align: center">Absent</th> --}}
               </tr>
               @foreach($totaldabs as $totaldab)
               @if($totaldab->totalpwd == '0')
               @else
               <tr>
               
                  <td >{{$totaldab->dname}}</td>
                  <td>{{$totaldab->bname}}</td>
                  <td><a href="{{ route('director.pwddab',$totaldab->bid) }}" >{{$totaldab->totalpwd}}</a></td>
                  <td>{{$totaldab->phy}}</td>
                  <td>{{$totaldab->absphy}}</td>
                  <td><a href="{{ route('director.phymale',$totaldab->bid) }}" >{{$totaldab->mphy}}</a></td>
                  <td><a href="{{ route('director.phyfemale',$totaldab->bid)}}" >{{$totaldab->fphy}}</a></td>
                  <td><a href="{{ route('director.phytrans',$totaldab->bid)}}" >{{$totaldab->tphy}}</a></td>
                  <td>{{$totaldab->vis}}</td>
                  <td>{{$totaldab->visab}}</td>
                  <td><a href="{{ route('director.visualmale',$totaldab->bid) }}" >{{$totaldab->mvis}}</a></td>
                  <td><a href="{{ route('director.visualfemale',$totaldab->bid)}}" >{{$totaldab->fvis}}</a></td>
                  <td><a href="{{ route('director.visualtrans',$totaldab->bid)}}" >{{$totaldab->tvis}}</a></td>
                  <?php 
                  $hear = 0;
                  $hearabs = 0;
                  $fhear = 0;
                  $mhear = 0;
                  $thear = 0;

                  $intelec = 0;
                  $intelecabs = 0;
                  $fintelec = 0;
                  $mintelec = 0;
                  $tintelec = 0;

                  $hear += $totaldab->hearning +$totaldab->dd ;
                  $hearabs += $totaldab->hearningabs +$totaldab->ddabs ;
                  $fhear += $totaldab->fhearning +$totaldab->fdd ;
                  $mhear += $totaldab->mhearning +$totaldab->mdd ;
                  $thear += $totaldab->thearning +$totaldab->tdd ;

                  $intelec += $totaldab->neuro +$totaldab->intellectual ;
                  $intelecabs += $totaldab->neuroabs +$totaldab->intellectualabs ;
                  $fintelec += $totaldab->fneuro +$totaldab->fintellectual ;
                  $mintelec += $totaldab->mneuro +$totaldab->mintellectual ;
                  $tintelec += $totaldab->tneuro +$totaldab->tintellectual ;
                  ?>
                  <td>{{$hear}}</td>
                  <td>{{$hearabs}}</td>
                  <td><a href="{{ route('director.hearmale',$totaldab->bid) }}" >{{$mhear}}</a></td>
                  <td><a href="{{ route('director.hearfemale',$totaldab->bid)}}" >{{$fhear}}</a></td>
                  <td><a href="{{ route('director.heartrans',$totaldab->bid)}}" >{{$thear}}</a></td>
                 
                  <td>{{$intelec}}</td>
                  <td>{{$intelecabs}}</td>
                  <td>{{$mintelec}}</td>
                  <td>{{$fintelec}}</td>
                  <td>{{$tintelec}}</td>
                  <td><a href="{{ route('director.fitpwd',$totaldab->bid) }}" >{{$totaldab->fittowork}}</a></td>
                  <td><a href="{{ route('director.notfitpwd',$totaldab->bid) }}" >{{$totaldab->notfittowork}}</a></td>
                  
                  {{-- <td>{{$totaldab->tevta}}</td>
                  <td>{{$totaldab->tevtaabs}}</td>
                  <td>{{$totaldab->labor}}</td>
                  <td>{{$totaldab->laborabs}}</td> --}}
                 
               
               </tr>
               @endif
               @endforeach
            </tbody>
           
         </table>
      </div>
   </div>
</div>
</div>
@endsection


{{-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script> --}}
{{-- <script>
   $(document).ready(function () {
      $('#district').DataTable();
   });
   $(function() {
  // on init
  $(".table-hideable .hide-col").each(HideColumnIndex);

  // on click
  $('.hide-column').click(HideColumnIndex)

  function HideColumnIndex() {
    var $el = $(this);
    var $cell = $el.closest('th,td')
    var $table = $cell.closest('table')

    // get cell location - https://stackoverflow.com/a/4999018/1366033
    var colIndex = $cell[0].cellIndex + 1;

    // find and hide col index
    $table.find("tbody tr, thead tr")
      .children(":nth-child(" + colIndex + ")")
      .addClass('hide-col');
      
    // show restore footer
    $table.find(".footer-restore-columns").show()
  }

  // restore columns footer
  $(".restore-columns").click(function(e) {
    var $table = $(this).closest('table')
    $table.find(".footer-restore-columns").hide()
    $table.find("th, td")
      .removeClass('hide-col');
  })

  $('[data-toggle="tooltip"]').tooltip({
    trigger: 'hover'
  })

})
</script> --}}

