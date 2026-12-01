<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>PWD's</title>
        <!-- Security Headers -->
    <?php
    header('X-Frame-Options: ALLOW-FROM https://swbm-mis.punjab.gov.pk/');
    header("Content-Security-Policy: frame-ancestors 'self' https://swbm-mis.punjab.gov.pk/;");
    ?>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css\Bootstrap1.css">

  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous"></head>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
   <!-- Google tag (gtag.js) -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
   <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
     gtag('js', new Date());
     gtag('config', 'G-MEJMNHHFKH');
   </script>
   
   <script>
    if (window.self !== window.top) {
      document.addEventListener("DOMContentLoaded", function () {
            // document.querySelector("div.d-flex.flex-row.justify-content-between.flex-wrap.text-white.bg-dark").style.display = "none"; // Hide the navbar
       let targetDiv = document.querySelector('.d-flex.flex-row.justify-content-between.flex-wrap.text-white.bg-dark');
    if (targetDiv) {
        targetDiv.setAttribute("style", "display: none !important;");
    }
    let targetFooter = document.querySelector('.row[style*="background-color:white"]'); // Targeting div with white background
        if (targetFooter) {
            targetFooter.setAttribute("style", "display: none !important;");
        }
          });
    }
</script>
<script>
  	    function sendHeight() {
  	        setTimeout(() => {
  	                const height = document.documentElement.scrollHeight;
  	                window.parent.postMessage({ iframeHeight: height }, "https://swbm-mis.punjab.gov.pk/");
  	            }, 100);
  	    }
  	
  	    window.onload = sendHeight;
  	    window.onresize = sendHeight; // Adjust on window resize
        setInterval(sendHeight, 500); // Adjust height dynamically
	
</script>

  


        <!-- Styles -->


        <style>

            body {
                font-family: 'Nunito';
            }
            #dataGrid {
    height: 700px;
}
        </style>

    </head>
    <style>
            img {
                width: 30px;
                height: 30px;
                color:orange;


            }
        </style>

    <body class="anitialised" >
    <header>





    <div class="d-flex  flex-row justify-content-between flex-wrap text-white bg-dark  " style ="   height :30px; font-size:130%;padding-bottom:30px;padding-top:10px">
    <div  class="d-flex"style="color:white">
      <a  class="align-left-end" href="https://dpmis.punjab.gov.pk/">
      <i class="fa fa-home" style="content:left;color: white;"></i>
      </a>
      </div>
    <div  class="d-flex"style="color:white">
    <a  class="align-left-end" href="/">
    <div class="align-self-end"style="color:white"><U>Disabled Person Management Information System</U></div>
          </a>
      </div>




   </div>








            <?php

$i = 1;

?>
            {{-- <table class="table table-bordered center" style="background-color:#cef7c0;">
  <thead>

 <tr class="table-primary sticky-top">
      <th rowspan="2" style="color:black;background-color:#ebb434; width:5px" scope="">#</th>
      <th rowspan="2" class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:5px"  scope="">District</th>
      <th rowspan="2" class="text-left"style="color:black;background-color:#ebb434;width:5px"  scope="">Total DRTC Applications(New + Old)</th>
      <th rowspan="2" class="text-left"style="color:black;background-color:#ebb434;width:20px" scope="">New DRTC Applications</th>
      <th rowspan="2" class="text-left"style="color:black;background-color:#ebb434;width:5px"  scope="">Old DRTC Applications</th>
      <th  colspan="5" class="text-center"style="color:black;background-color:#ebb434;width:5px"  scope="">Allocation Of Funds  According To Type Of Diablilities</th>


    </tr>
    <tr style="position:sticky !important">
        <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:5px"  scope="">Physical Impaired</th>
        <th  class="text-left"style="color:black;background-color:#ebb434;width:5px"  scope="">Visual Impaired</th>
        <th  class="text-left"style="color:black;background-color:#ebb434;width:20px" scope="">Hearing Impaired</th>
        <th  class="text-left"style="color:black;background-color:#ebb434;width:5px"  scope="">Intelectual Imapired</th>
        <th   class="text-left"style="color:black;background-color:#ebb434;width:5px"  scope="">Physical Impaired <br>(Neuromuscular Disorder)</th>
  
  
    </tr>
  </thead>
  <tbody> --}}
    <?php
      $array = [];
      $object = [];
      ?>
    @foreach ($dist as $d)
        <?php 
        $app = 0;
        $new = 0;
        $old = 0;
        $phyn = 0;
        $vis = 0;
        $hear = 0;
        $phyd = 0;
        $intl = 0;
        ?>
    
    @foreach($qprovinces as $province)
   
    @if ($d->id == $province->ID)
    <?php 
            $app += 1;
            if($province->appdate > '2022-12-31'){
                $new +=1;
            }
            if($province->appdate < '2022-12-31'){
                $old +=1;
            }
    



    ?>

@endif
@endforeach
@foreach ($userData as $user)
    <?php
            if($user->district == $d->id){

                $phyd += $user->sphyd;
                $hear += $user->shear;
                $vis += $user->svis;
                $intl += $user->sintl;
                $phyn += $user->sphyn;          
            
            }
?>
    @endforeach
    {{-- @if($app>0)
    <tr style="color:#fff;background-color:#0E3E65">
    @elseif ($app=0)
    <tr style="background-color:#fff;color:#6286C2">
  @endif
   --}}
  {{-- <th style="border: solid rgb(86, 155, 211);"scope="row">{{$d->id}}</th>
  
  <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$d->name}}</td>
  
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$app}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$new}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$old}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$phyd}}</td>
      
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$vis}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$hear}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$intl}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$phyn}}</td> --}}
      
      <?php 
      $obj['ID'] = $d->id;
      $obj['District'] = $d->name;
      $obj['Total Applications'] = $app;
      $obj['New Applications'] = $new;
      $obj['Old Applications'] = $old;
      $obj['Physical Impaired'] = $phyd;
      $obj['Visual Impaired'] = $vis;
      $obj['Hearing Impaired'] = $hear;
      $obj['Intelectual Impaired'] = $intl;
      $obj['Pyhsical Impaired (Neuromuscular Disorder)'] = $phyn;
  
        array_push($array,$obj);
      ?>
      
    {{-- </tr> --}}
    
    {{-- @else
    @if($app>0)
    <tr style="color:#fff;background-color:#0E3E65">
    @elseif ($app=0)
    <tr style="background-color:#fff;color:#6286C2">
  @endif
  
  <th style="border: solid rgb(86, 155, 211);"scope="row">{{$d->id}}</th>
  
  <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$d->name}}</td>
  
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$app}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$new}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$old}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$userData[0]->sphyd}}</td>
      
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$userData[0]->svis}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$userData[0]->shear}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$userData[0]->sintl}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$userData[0]->sphyn}}</td>
      
      
      
    </tr> --}}
    
    @endforeach
{{-- </tbody>
</table> --}}
<div class="row mt-2 px-2">
  
    <div class="col offset-md-9">
      <label for="" style="font-weight: bold;margin-top:9px;">Filter : </label>
    </div>
  <div class="col-1 ">
    <form action="filter-report" method="POST">
      @csrf
      <input type="number" name="year" class="" style="border-radius:5px;" placeholder="YYYY" min="1990" value="{{$year}}" >
      <script>
        document.querySelector("input[type=number]")
        .oninput = e => console.log(new Date(e.target.valueAsNumber, 0, 1))
      </script>
  </div>
  <div class="col-1">
    <button type="submit" class="btn btn-small btn-primary ">Search</button>
  </form>
  </div>
</div>

<div id="dataGrid"></div>

<div class="row" style="background-color:white;">
        <div
          class="col-sm-0 col-md-4"
          style="text-align: center; margin-top: 40px"
        ></div>
        <div
          class="col-sm-12 col-md-4"
          style="text-align: center; margin-top: 40px"
        >
          <img style="width: 60px" src="{!! asset('assets/images/PITBLOGO.png') !!}" />
          <small><b>A project of Government of the Punjab</b></small>
          <img style="width: 40px" src="{!! asset('assets/images/swd.png') !!}" />
        </div>
        <div
          class="col-sm-0 col-md-4"
          style="text-align: center; margin-top: 40px"
        ></div>
      </div>


      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
      <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.3/css/dx.light.css">
{{-- <link rel="stylesheet" href="index.css"> --}}

<script type="text/javascript" src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.0.1/exceljs.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
  window.jsPDF = window.jspdf.jsPDF;
  var dat = '<?php echo json_encode($array) ?>';
  console.log(dat);
  var data =  JSON.parse(dat);
  console.log(data)
 
  $(function() {
$("#dataGrid").dxDataGrid({
dataSource: data,
paging: {
pageSize: 26,
},
// keyExpr: "EmployeeID",

columns: [{
dataField: "ID", // provides actual values
cssClass: "bullet",
alignment:'center',
},{
  dataField: "District", // provides actual values
cssClass: "bullet",alignment:'center',

 
},{
  dataField: "Total Applications", // provides actual values
cssClass: "bullet",
alignment:'center',
 
},{
  dataField: "New Applications", // provides actual values
cssClass: "bullet",
alignment:'center',
 
},{
  dataField: "Old Applications", // provides actual value
cssClass: "bullet", 
},{
  caption:"Funds Allocation According to Disability",
  cssClass:"bullet",
  columns:[{dataField: 'Physical Impaired',
cssClass: "bullet",alignment:'center',},{dataField: 'Visual Impaired',cssClass: "bullet",alignment:'center',},{dataField:'Hearing Impaired',cssClass: "bullet",alignment:'center',},{dataField:'Intelectual Impaired',cssClass: "bullet",alignment:'center',},{dataField:'Pyhsical Impaired (Neuromuscular Disorder)',cssClass: "bullet",alignment:'center',}],
}],
onContentReady: function (e) {
                $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#ebb434').css('color','white').css('font-weight','bold').css('font','25px').css('padding','10px').css('text-align','center');

                $(e.element).find('.dx-datagrid-content').css('padding','10px').css('text-align','center');
            },

allowColumnReordering: true,
allowColumnResizing: true,
rowAlternationEnabled:true,
columnAutoWidth: true,  
width: "100%" ,
}).dxDataGrid("instance");;
});

</script>

    </body>


</html>
