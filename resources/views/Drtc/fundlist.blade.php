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

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Funds Detail By PCRDP DRTC </h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->
       <div class="row mb-2">
        <div class="col">
            <div id="dataGrid">

            </div>
        </div>
    </div>
    <form method="GET" action="" id="form">
     
    </form>
    <?php 
    $division  = App\Models\BDivision::all();
   $district  = App\Models\Bdistrict::all();
    
    ?>

       
                   </div>
                </div>
            </div>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script> -->
<script src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.9/jspdf.plugin.autotable.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
<script>
      
    var i = 0;
    var district = @json($district);
    var division = @json($division);
    var datasource = @json($utilized);
    

     const dataGrid =  $("#dataGrid").dxDataGrid({
        
      dataSource: datasource,
    //   filterRow: { visible: true },
    paging: {
            pageSize: 36,
        },
    pager: {
            showPageSizeSelector: true,
            allowedPageSizes: [50, 100, 150],
},

    searchPanel: { visible: true },
    // filterRow:{visible:true},
      columns:[{
      dataField: '',
      caption: "#", // provides actual values
      cssClass: "bullet",
      alignment:'center',
      width:60,
      cellTemplate: function(container, options) {
                                            var pageIndex = dataGrid.pageIndex();
                                            var pageSize = dataGrid.pageSize();
                                            var rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                            console.log(rowIndex);

                                            $('<div>')
                                                .text(rowIndex)
                                                .appendTo(container);
                                        }

      },{
    dataField: "Division",
    caption: "Division", // provides actual values
    cssClass: "bullet",
    alignment:'center',
    allowHeaderFiltering: false,
    cellTemplate: function(container, options) {
                                            division.forEach(element => {
                                                if(element.id == options.data.Division){
                                                    
                                                    $('<div>')
                                                .text(element.name)
                                                .appendTo(container);
                                                }
                                            });

                                            
                                        }
    
},{
    dataField: "District",
    caption: "District", // provides actual values
    cssClass: "bullet",
    alignment:'center',
    allowHeaderFiltering: false,
    cellTemplate: function(container, options) {
                                            district.forEach(element => {
                                                if(element.id == options.data.District){
                                                    
                                                    $('<div>')
                                                .text(element.name)
                                                .appendTo(container);
                                                }
                                            });

                                            
                                        }
    
},{
      dataField: "amount",
      caption: "Allocated Amount", // provides actual values
      cssClass: "bullet",
      alignment:'center',
      
      allowHeaderFiltering: false,
    
    },{
    dataField: "date",
    caption: "Date", // provides actual values
    cssClass: "bullet",
    alignment:'center',
  
    // allowFiltering: true,
    // allowHeaderFiltering: true,

      },{
        dataField: '',
        caption: 'Action',
        cssClass: 'bullet',
        alignment: 'center',
       type: "buttons",
       cellTemplate: function(container, options) {
       
         var select = $("<select>")
                        .addClass("bullet")
                        .attr("required", "required")
                        .css("border-style", "none")
                        .appendTo(container);
                    $("<option>")
                        .val("")
                        .text("Action")
                        .appendTo(select);

                    $("<option>")
                        .val('/fundedit/'+options.data.id)
                        .text("Edit")

                        .appendTo(select);

                    $("<option>")
                        .val('/funddetail/'+options.data.id)
                        .text("View Detail")
                        .appendTo(select)

       
                 select.on('change',function(e){
                  if(e.target.value != ''){
                  window.open(e.target.value,'_blank');}
                 })              
                            
                        }

                        
      }],
      onContentReady: function (e) {
                      $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', 'lightblue').css('color','white').css('font-weight','bold').css('font','28px').css('text-align','center').css('word-wrap','break-word');
      
                      $(e.element).find('.dx-datagrid-content').css('text-align','center');
                    },
                  headerFilter: {
            visible: true,
            // allowSearch: true,
            showRelevantValues: true,
        },
      allowColumnReordering: true,
      allowColumnResizing: true,
      rowAlternationEnabled:true,
      columnAutoWidth: true, 
      showBorders:true,  
      width: "100%" ,
      
    }).dxDataGrid("instance");;
  
  </script>
@endsection
</x-app-layout>