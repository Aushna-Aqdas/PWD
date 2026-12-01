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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
        <style>
            #dataGrid {
    height: 400px;
}
.ui-datepicker-calendar {
   display: none;
}
        </style>
        
    <title>Document</title>
</head>
<body>
<?php

$i = 1;

?> 

<div style="background-color:#0E3E65" class="container mt-4">



      



   

<div class="card mb-4">

   <div  class="card-body">

       <!-- Grid row -->
       <form id="form" method="POST" action="/ddreport" >
       <div class="row">

           <!-- Grid column -->

           <div class="col-md-12">

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Application_Received_For_DRTC</h1>

           </div>
           <?php 
           $year1 = now()->format('Y');   
          ?>
        
            @csrf
              <div class="col-md-2 col-sm-4 mb-4 ml-3">
                <label for="">Select Year</label>
               <input type="text" class="yearpicker form-control" value="{{$year}}" name="year">
              </div>
          </form>

           <!-- Grid column -->

       </div>

       <div class="row">
        <div id="dataGrid"></div>
       </div>


       <!-- Grid row -->

       {{-- <div  class="table-responsive">    --}}

       {{-- <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr class="table-primary sticky-top" >

                 
              
               <th style="color:white;background-color:#0E3E65; width:5px" scope="">#</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Types_Of_Disability</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope="">Total Applicant</th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope=""><a href="/Applicationdrtc">Pending Application by SWO</a></th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope=""><a href="/DrtcDD">Recommended By SWO</a></th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope=""><a href="sworejected">Not Recommended By SWO</a></th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope=""><a href="/DrtcDD">Pending By DRTC Committee</a></th>
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope=""><a href="/DrtcAcceptedfinal">Recommended By DRTC Committee</a></th>
      
      <th class="text-left"style="text-align:left;color:white;background-color:#0E3E65;width:10px"  scope=""><a href="/DrtcRejected">Not Recommended By DRTC Committee</a></th>



                 
               </tr>

           </thead>





<tbody id="#table"> --}}


<?php 
    $array = [];
    $obj1 = [];
    ?>

    @foreach($typeofds as $type)
{{-- <tr >
       
<th style="border: solid rgb(86, 155, 211);"scope="row">{{$i}}</th>
      
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Types}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Applicant}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->pendingswo}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Approvedswo}}</td>  
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Rejectedswo}}</td> 
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->pending}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Approved}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$type->Rejected}}</td>

      </tr> --}}
      <?php
      $obj1["ID"] = $i;
       $obj1['TYPE OF Disability'] = $type->Types;
       $obj1['Total Applicants'] = $type->Applicant;
       $obj1['Pending Application By SWO'] = $type->pendingswo;
       $obj1['Recommended Application By SWO'] = $type->Approvedswo;
       $obj1['Not Recommended Application By SWO'] = $type->Rejectedswo;
       $obj1['Pending Application By DRTC Committee'] = $type->pending;
       $obj1['Recommended Application By DRTC Committee'] = $type->Approved;
       $obj1['Not Recommended Application By DRTC Committee'] = $type->Rejected;
      array_push($array,$obj1);
      ?>
       <?php $i++; ?>
       @endforeach 
   

                       {{-- </tbody>



                   </table> --}}
                   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
                   <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
 
        <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.3/css/dx.light.css">
        {{-- <link rel="stylesheet" href="index.css"> --}}
 
        <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.0.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>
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
          dataField: "ID",
          caption: "this is me", // provides actual values
          cssClass: "bullet",
          alignment:'center',
          },{
            dataField: "TYPE OF Disability", // provides actual values
          cssClass: "bullet",alignment:'center',
          
           
          },{
            dataField: "Total Applicants",
            cssClass: "bullet",
            alignment:'center',
            
        },{
            dataField: "Pending Application By SWO", // provides actual values
            cssClass: "bullet",
            alignment:'center',
            
        },{
            dataField: "Recommended Application By SWO",
            caption: "Recommended  Application\r\n By SWO",
            headerCellTemplate: function (header, info) {  
    $("<div>").html(info.column.caption.replace(/\r\n/g, "<br/>")).appendTo(header);  
}, // provides actual value
            cssClass: "bullet", 
        },{
            dataField: "Not Recommended Application By SWO",
            caption: "Not Recommended \r\n Application\r\n By SWO",
            headerCellTemplate: function (header, info) {  
    $("<div>").html(info.column.caption.replace(/\r\n/g, "<br/>")).appendTo(header);  
}, // provides actual values
            cssClass: 'bullet',
          },{
            dataField: "Pending Application By DRTC Committee",
            caption: "Pending Application By \r\n DRTC Committee",
            headerCellTemplate: function (header, info) {  
    $("<div>").html(info.column.caption.replace(/\r\n/g, "<br/>")).appendTo(header);  
},
            cssClass: 'bullet',
          },{
            dataField: "Recommended Application By DRTC Committee",
            
            caption: "Recommended Application By \r\n DRTC Committee",
            headerCellTemplate: function (header, info) {  
    $("<div>").html(info.column.caption.replace(/\r\n/g, "<br/>")).appendTo(header);  
},
            cssClass: 'bullet',
          },{
            dataField: "Not Recommended Application By DRTC Committee",
            
            caption: "Not Recomended \r\n Application By \r\n DRTC Committee",
            headerCellTemplate: function (header, info) {  
    $("<div>").html(info.column.caption.replace(/\r\n/g, "<br/>")).appendTo(header);  
},
            cssClass: 'bullet',
          }],
          onContentReady: function (e) {
                          $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', 'lightblue').css('color','white').css('font-weight','bold').css('font','25px').css('padding','10px').css('text-align','center').css('word-wrap','break-word');
          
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
<script>
    $(document).ready(function(){
        $(".yearpicker").datepicker({
     format: "yyyy",
     viewMode: "years", 
     minViewMode: "years",
     autoclose:true
  }); 
        console.log($('.yearpicker').val());
        $('.yearpicker').change(function(e){
            $('#form').submit();
            
           
            });
    });
    </script>
                   
                  
                   @endsection
</x-app-layout>