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


        </style>
            </head>
        

            <div class="" style="display: flex; justify-content:center !important;">
                <div class="card b-0" >
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card" style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; margin:20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                    <h4 class="text-center" style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                        <b>HIMMAT CARD Verification  Stats</b>
                                    </h4>
                                </div>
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
            //    document.getElementById('submit').addEventListener('click',()=>{
            //         alert('clicked');
            //    })
            //     function updateSelectedUsers() {
            //         var selectedUserIds = [];
            //         $(".select-checkbox:checked").each(function() {
            //             var rowData = $(this).closest("tr").data("options").data;
            //             selectedUserIds.push(rowData.hid);
            //         });
            //         document.getElementById('selectedUsers').value = JSON.stringify(selectedUserIds);
                  
            //     }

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
                dataField: 'name',
                caption: 'District',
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
                                .text(options.data.name)
                                .attr('href', '/user-registration/'+options.data.id)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                   
                }
            },
            {
                dataField: 'verifiers',
                caption: 'Verifers',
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
                    $('<a href="/director/himmatcard-verifiers/'+options.data.id+'" class="">')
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
                dataField: 'total_assigned',
                caption: 'Total Assigned',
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
                    $('<div class="">')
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
                dataField: 'pending',
                caption: 'Pending',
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
                    $('<div class="">')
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
                dataField: 'verified',
                caption: 'Verifieds',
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
                    $('<div class="">')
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
                dataField: 'notverified',
                caption: 'Not Verified',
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
                    $('<a class="p-1 px-3">')
                        .text(options.data.notverified)
                        .attr('href','/DD/verify-detail/'+options.data.hid)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },
            {
                dataField: 'notfound',
                caption: 'Not Found',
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
                    $('<a class="p-1 px-3">')
                        .text(options.data.notfound)
                        .attr('href','/DD/verify-detail/'+options.data.hid)
                        .css({
                            whiteSpace: 'normal',
                            overflow: 'visible',
                            textOverflow: 'unset'
                        })
                        .appendTo(container);
                }
            },
           
    
        ],
        headerFilter: {
            visible: true,
            allowSearch: true,
            showRelevantValues: true,
        },
        onContentReady: function(e) {
            $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
        },
        export: {
            enabled: false
        },
    }).dxDataGrid('instance');
            </script>
        
    </div>
    @endsection
</x-app-layout>
