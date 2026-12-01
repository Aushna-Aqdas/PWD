@extends('frontside.layouts.app')
@section('content')
        
    {{-- <div class="container-fluid d-flex justify-center" > --}}
        

            <head>
                
                {{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> --}}
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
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


        </style>
            </head>
        

            <div class="mt-4 " style="display: flex; justify-content:end !important;margin-right:65px;">
                <div class="card" style="width:80%;">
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
                            
                            <div class="col-md-12 " >

                                <h1 id="h1">MISSING DATA STATS OF HC APPLICANTS</h1>
                                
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
            <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

            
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
            </style>
            <script>
                
                const dataGrid = $('#gridContainer').dxDataGrid({
        dataSource:@json($data),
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
            autoExpandAll: true,
        },
        allowColumnReordering: true,
        rowAlternationEnabled: true,
        showBorders: true,
        headerFilter:{
            visible:true,
        },
        summary: {
                                        totalItems: [
                                            
                                            {
                                                column: 'Guardian',
                                                summaryType: 'count',
                                            },

                                        ],
                                    },
        columns: [
            {
          dataField: '',
          caption: "#", // provides actual values
          cssClass: "bullet",
          alignment:'center',
          allowHeaderFiltering:false,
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
                dataField: '',
                caption: 'Name',
                dataType: 'string',
                alignment: 'center',
                allowGrouping: false,
                allowHeaderFiltering:false,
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
                                .text(options.data.firstname + options.data.lastname)
                                // .attr('href', '/DD/verified-applications/'+district+'/1/'+options.data.date+'/'+board)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                   
                }
            },
            {
                dataField: 'cnic',
                caption: 'CNIC',
                dataType: 'string',
                alignment: 'center',
                allowGrouping: false,
                allowHeaderFiltering:false,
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
                                // .attr('href', '/DD/verified-applications/'+district+'/2/'+board)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                }
            },
            {
                dataField: 'board',
                caption: 'Board',
                dataType: 'string',
                alignment: 'center',
                allowGrouping: false,
                allowHeaderFiltering:false,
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
                    $('<a class="">')
                        .text(options.value)
                        // .attr('href', '/DD/verified-applications/'+district+'/3/'+board)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },
            {
                dataField: 'paddress',
                caption: 'Address',
                dataType: 'string',
                alignment: 'center',
                allowHeaderFiltering:false,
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
                    $('<a class="">')
                        .text(options.value)
                        // .attr('href', '/DD/verified-applications/'+district+'/3/'+board)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },
            {
                dataField: 'verification_status',
                caption: 'Verification',
                dataType: 'string',
                alignment: 'center',
                allowGrouping: false,
                allowHeaderFiltering:false,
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
                    $('<a class="">')
                        .text(options.value)
                        // .attr('href', '/DD/verified-applications/'+district+'/4/'+board)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },
            {
                dataField: 'verifier_name',
                caption: 'Verifier',
                dataType: 'string',
                alignment: 'center',
                allowHeaderFiltering:false,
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
                    $('<a class="">')
                        .text(options.value)
                        // .attr('href', '/DD/verified-applications/'+district+'/5/'+board)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },
            {
                dataField: 'account_exists',
                caption: 'Accounts',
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
                    $('<a class="">')
                        .text(options.value)
                        // .attr('href', '/DD/verified-applications/'+district+'/5/'+board)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },

            {
                dataField: 'biometric_exists',
                caption: 'Biometric',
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
                    $('<a class="">')
                        .text(options.value)
                        // .attr('href', '/DD/verified-applications/'+district+'/5/'+board)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },
            {
                dataField: 'guardian_exists',
                caption: 'Guardian',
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
                    $('<a class="">')
                        .text(options.value)
                        // .attr('href', '/DD/verified-applications/'+district+'/5/'+board)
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
        export: {
                enabled: true,
                formats: ['pdf', 'xlsx'],
                // allowExportSelectedData: true,
            },
            onExporting(e) {
                if (e.format === 'xlsx') {
                    const workbook = new ExcelJS.Workbook();
                    const worksheet = workbook.addWorksheet('Members');
                    DevExpress.excelExporter.exportDataGrid({
                        component: e.component,
                        worksheet,
                        autoFilterEnabled: true,
                    }).then(() => {
                        workbook.xlsx.writeBuffer().then((buffer) => {
                            saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'ActiveMembers.xlsx');
                        });
                    });
                } else if (e.format === 'pdf') {
                    const doc = new jsPDF();
                    DevExpress.pdfExporter.exportDataGrid({
                        jsPDFDocument: doc,
                        component: e.component,
                        
                    }).then(() => {
                        doc.save('Otp-List.pdf');
                    });
                }
            },
    }).dxDataGrid('instance');
            </script>
        
    </div>
    @endsection

