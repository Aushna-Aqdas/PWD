<x-app-layout>
    <x-slot name="header">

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
        
    {{-- <div class="container-fluid d-flex justify-center" > --}}
        

            <head>
                
                <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script> --}}
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script> --}}
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script> --}}
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script> --}}
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>

                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
            
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <style>
        
        .dx-datagrid .dx-toolbar .dx-datagrid-search-panel {
    background-color: rgba(0, 0, 0, 0) !important; /* Make the search panel transparent */
    /* border: none !important; Remove any borders */
}
/* .dx-datagrid .dx-gridbase-container .dx-datagrid-borders{
    background-color:rgba(0, 0, 0, 0) !important;
} */
.dx-datagrid {
    background-color: rgba(0, 0, 0, 0) !important;
}
/* Target the DataGrid header row containing the search panel */
.dx-datagrid-headers .dx-datagrid-filter-row {
    background-color: rgba(0, 0, 0, 0) !important; /* Make the header row transparent */
    /* border: none !impotant; Remove any borders */
}

/* Ensure the search input itself is transparent */
.dx-datagrid-search-panel input {
    background-color: rgba(0, 0, 0, 0) !important; /* Make the search input background transparent */
    /* border: none !important; Remove any borders */
    color: inherit; /* Ensure the text color is inherited */
}

/* Optional: Targeting the visibility change handler if necessary */
.dx-widget .dx-visibility-change-handler {
    background-color: rgba(0, 0, 0, 0) !important; /* Make any visibility change handlers transparent */
}

#h1{
    font-size: 30px; font-weight:bold; text-align:center;
}
#grid{
    margin-top:-30px;
}
@media screen and (max-width: 1240px) {
    #grid{
        margin-top: 0px;
    }
    #form{
        position: absolute;
        top:65px;

    }
    
}

@media screen and (min-width: 998px) and (max-width: 1240px) {
h1 {
    text-align: center !important;
    width: 1000px;
    overflow: hidden;
}
}
@media screen and (max-width: 1000px) {
    #h1{
        font-size: 25px;
        text-align:right;

    }
    #filter{
        position: relative;
    }
}
@media screen and (max-width: 767px) {
    #h1 {
        font-size: 20px !important;
        text-align: center;
        margin-top:-50px;
    }
    #grid{
        margin-top:50px;
    }
    #filter{
        margin-top:40px;
    }
    #submit{
        top:35px;
    }
}    
        </style>
            </head>
        

            <div class="mt-4 " style="display: flex; justify-content:center !important;">
                <div class="card" style="width:90%;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">

                                @if ($errors->any())
                                <div class="error alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if (session('message'))
                            <div class="alert alert-info">
                                {{ session('message') }}
                            </div>
                        @endif
                            </div>
                            
                            <div class="col-md-12 text-center " id="heading">

                                <h1 id="h1">Requested Assistive Devices Count</h1>
                                
                            </div>
                        </div>

                        <!-- Grid row -->

                        <div class="row">

                        </div>
                        

                        <!-- Grid row -->
                    
                        <div class="col-md-12 " id="grid" style="background:transparent;">
                            <div class="table-responsive mx-auto" id="gridContainer">
                            </div>
                        </div>
                            
                        
                    
                    </div>

                </div>
                </p>
                &nbsp;
            </div>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
        <script type="text/javascript" src="js/bootstrap.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
        
        <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script> -->
        <script src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
             <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-MEJMNHHFKH');
</script>

            <style>
                .bullet {
                    background-color: #cfdaf5;
                }

                .profileImage {
                    max-width: 70px;
                    height: auto;
                    display: block;
                    margin-left: auto;
                    margin-right: auto;
                }
                .custom-range-filter {
        display: flex;
        justify-content: space-between;
    }
    .custom-range-filter input {
        width: 45%;
    }
            </style>
            <script>
        
                const dataGrid = $('#gridContainer').dxDataGrid({
        dataSource: @json($data),
        paging: {
            pageSize: 10,
        },
        pager: {
            showPageSizeSelector: true,
            allowedPageSizes: [10, 25, 50, 100],
        },
        remoteOperations: false,
        searchPanel: {
            visible: true,
            highlightCaseSensitive: true,
        },
      
        groupPanel: {
            visible: false
        },
        grouping: {
            autoExpandAll: false,
        },
        allowColumnReordering: true,
        rowAlternationEnabled: true,
        showBorders: true,
        columns: [
            {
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
                
            },
            {
                caption: 'Assistive Device Name',
                dataField: 'name',
                dataType: 'string',
                alignment: 'center',
                allowGrouping: false,
                cssClass: 'bullet',
                headerCellTemplate: function(header, info) {
                    $('<div>')
                        .text(info.column.caption)
                        .css({
                            fontWeight: 'bold'
                        })
                        .appendTo(header);
                },
                cellTemplate: function(container, options) {
                    $('<div style="" class="">')
                                .text(options.value)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                   
                }
            },
            
            {
                dataField: "pwds",
                caption: "PWD's Applied",
                dataType: 'string',
                alignment: 'center',
                allowGrouping: false,
                cssClass: 'bullet',
                headerCellTemplate: function(header, info) {
                    $('<div>')
                        .text(info.column.caption)
                        .css({
                            fontWeight: 'bold'
                        })
                        .appendTo(header);
                },
                cellTemplate: function(container, options) {
                    $('<a style="" class="">')
                                .text(options.value)
                                .attr('href','/DD/assistivedevice/'+options.data.id)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                }
            },
            
        ],
        
        onContentReady: function(e) {
            $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
        },
        
        
    }).dxDataGrid('instance');
   
        function applyRangeFilter(grid) {
                var startValue = parseFloat($(".start-range").dxTextBox("instance").option("value"));
                var endValue = parseFloat($(".end-range").dxTextBox("instance").option("value"));

                if (!isNaN(startValue) && !isNaN(endValue)) {
                    grid.filter(["pmtscore", "between", startValue, endValue]);
                } else {
                    grid.filter(null);
                }
            }
            </script>
            
    </div>
    @endsection
</x-app-layout>
