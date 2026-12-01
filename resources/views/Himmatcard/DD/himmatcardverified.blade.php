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
#grid{
    margin-top:-30px;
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
                            @if($type == 1)
                            <div class="col-md-4" id="form">
                            
                                <form id="myForm" action="/DD/verify" method="POST">
                                    <!-- CSRF Token -->
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                
                                    <!-- Hidden input for selected users -->
                                    <input type="hidden" id="selectedUsers" name="selectedUsers">
                
                                    <!-- Select element -->
                                    <div class="row px-3">
                                        <div class="col-md-2" style="position: relative;">
                                            <button type="submit" id="submit" style="position: absolute;z-index:200;" class="btn btn-primary ml-3">Verify</button>
                                        </div>
                                    </div>
                                        
                                    <!-- Submit button -->
                                </form>
                    </div>
                    @endif
                            
                            <div class="col-md-12 " >

                                <h1 id="h1">{{strtoupper($status[$type])}} APPLICATIONS FROM VERIFIERS</h1>
                                
                            </div>
                        </div>

                        <!-- Grid row -->

                        <div class="row">

                        </div>
                        

                        <!-- Grid row -->
                    
                        <div class="col-md-12 " id="grid" style="background:transparent;">
                            @if($type == 1)
                            <h6 class="mt-5">Note: Completed Data Verification will be shown over here</h6>
                            @endif
                            <div class="table-responsive mx-auto" id="gridContainer">
                            </div>
                        </div>
                        @if($type == 1)
                            
                        <div class="col-md-12 " id="grid" style="background:transparent;">
                            <h6 class="mt-5">Note: In-complete Data Verification will be shown over here</h6>
                            <div class="table-responsive mx-auto" id="gridContainer1">
                            </div>
                        </div>
                        @endif
                            
                      
                  
                    
            </div>
            <div class="mt-4 " style="display: flex; justify-content:center !important;">
                <div class="card" style="width:90%;">
                    <div class="card-body">
                        <div class="modal fade" id="districtModal" tabindex="-1" role="dialog" aria-labelledby="districModal" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalLongTitle">Migrate To </h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                    <form id="districtForm" action="/DD/himmatcard-migrate" method="POST">
                                        @csrf
                                        <input type="hidden" id="rowId" name="hid">
                                        <input type="hidden" name="hc_verifier" value="hc_verifier">
                                        <div class="form-group">
                                            <label for="districtSelect">Select Migrate To District</label>
                                            <select class="form-control" id="districtSelect" name="migratedistrict">
                                                <option value="">select district</option>
                                                @foreach(\App\Models\Bdistrict::all() as $value)
                                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endforeach
                                                </select>
                                        </div>
                                        
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Migrate</button>
                                    </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        <div class="row">
                            
                           
                           <div class="modal fade" id="districtModal" tabindex="-1" role="dialog" aria-labelledby="districModal" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalLongTitle">Migrate To </h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                    <form id="districtForm" action="/DD/himmatcard-migrate" method="POST">
                                        @csrf
                                        <input type="hidden" id="rowId" name="hid">
                                        <div class="form-group">
                                            <label for="districtSelect">Select Migrate To District</label>
                                            <select class="form-control" id="districtSelect" name="migratedistrict">
                                                <option value="">select district</option>
                                                @foreach(\App\Models\Bdistrict::all() as $value)
                                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endforeach
                                                </select>
                                        </div>
                                        
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Migrate</button>
                                    </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        
                            
                       
                    </div>

                </div>
                </p>
                &nbsp;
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

                var type = {{$type}};
                var hideColumn = true;
                if(type == 1){
                    hideColumn = !hideColumn;
                }
              
            function updateSelectedUsers() {
                    var selectedUserIds = [];
                    $(".select-checkbox:checked").each(function() {
                        var rowData = $(this).closest("tr").data("options").data;
                        selectedUserIds.push(rowData.hid);
                    });

                    if (selectedUserIds.length > 0) {
                        document.getElementById('selectedUsers').value = JSON.stringify(selectedUserIds);
                    }
                    else{
                        document.getElementById('selectedUsers').value = '';
                    }
                }

                const dataGrid = $('#gridContainer').dxDataGrid({
        dataSource: @json($type == 1 ? $data : $data1),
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
         summary: {
                                        totalItems: [
                                            
                                            {
                                                column: 'Action',
                                                summaryType: 'count',
                                            },

                                        ],
                                    },
        columns: [{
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
                    caption: 'Select',
                    width: 70,
                    alignment: 'center',
                    cssClass: 'bullet',
                    cellTemplate: function(container, options) {
                        $('<input type="checkbox" class="select-checkbox">')
                            .appendTo(container)
                            .change(function() {
                                options.data.selected = $(this).is(':checked');
                                updateSelectedUsers();
                            });
                    },
                    headerCellTemplate: function(header, info) {
                        $('<input type="checkbox" id="select-all-checkbox">')
                            .appendTo(header)
                            .change(function() {
                                var isChecked = $(this).is(':checked');
                                $(".select-checkbox").prop('checked', isChecked).change();
                            });
                    }
                },
            {
                dataField: 'firstname',
                caption: 'Name',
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
                                .text(options.data.firstname + ' ' + options.data.lastname)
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
                dataField: 'cnic',
                caption: 'CNIC',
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
                dataField: 'name',
                caption: 'Board',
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
                dataField: 'uname',
                caption: 'Verifer',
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
                dataField: 'verification_status',
                caption: 'Verification Status',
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
                dataField: 'verified_date',
                caption: 'Verification Date',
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
                dataField: 'assistive_device',
                caption: 'Assisstive Device',
                dataType: 'string',
                visible: !hideColumn,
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
                dataField: 'status_remarks',
                caption: 'Remarks',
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
                dataField: '',
                caption: 'Action',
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
                    if(type == 1){

                        $('<a class="p-1 px-3">')
                            .text('Verification Detail')
                            .attr('href','/DD/verify-detail/'+options.data.hid)
                            .css({
                                whiteSpace: 'normal',
                                overflow: 'visible',
                                textOverflow: 'unset'
                            })
                            .appendTo(container);
                        }
                    if(type == 3){
                        var button = $('<button class="btn btn-large  btn-primary" >')
                            .text('migrate')
                            .css({
                                whiteSpace: 'normal',
                                overflow: 'visible',
                                textOverflow: 'unset'
                            })
                            .appendTo(container);
                         
                            button.on('click', function() {
                                var rowId = options.data.hid; 
                                document.getElementById('rowId').value = rowId;
                                $('#districtModal').modal('show');
                            });
                    }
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
            @if($type == 1)
                
            <script>
            var type = {{$type}};
            var hideColumn = true;
                if(type == 1){
                    hideColumn = !hideColumn;
                }
              
            function updateSelectedUsers() {
                    var selectedUserIds = [];
                    $(".select-checkbox:checked").each(function() {
                        var rowData = $(this).closest("tr").data("options").data;
                        selectedUserIds.push(rowData.hid);
                    });

                    if (selectedUserIds.length > 0) {
                        document.getElementById('selectedUsers').value = JSON.stringify(selectedUserIds);
                    }
                    else{
                        document.getElementById('selectedUsers').value = '';
                    }
                }

                const dataGrid1 = $('#gridContainer1').dxDataGrid({
        dataSource: @json($data1),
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
        summary: {
            totalItems: [
                
                {
                    column: 'Action',
                                                summaryType: 'count',
                                            },

                                        ],
                                    },
        columns: [{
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
            // {
            //         caption: 'Select',
            //         width: 70,
            //         alignment: 'center',
            //         cssClass: 'bullet',
            //         cellTemplate: function(container, options) {
            //             $('<input type="checkbox" class="select-checkbox">')
            //                 .appendTo(container)
            //                 .change(function() {
            //                     options.data.selected = $(this).is(':checked');
            //                     updateSelectedUsers();
            //                 });
            //         },
            //         headerCellTemplate: function(header, info) {
            //             $('<input type="checkbox" id="select-all-checkbox">')
            //                 .appendTo(header)
            //                 .change(function() {
            //                     var isChecked = $(this).is(':checked');
            //                     $(".select-checkbox").prop('checked', isChecked).change();
            //                 });
            //         }
            //     },
            {
                dataField: 'firstname',
                caption: 'Name',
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
                                .text(options.data.firstname + ' ' + options.data.lastname)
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
                dataField: 'cnic',
                caption: 'CNIC',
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
                dataField: 'name',
                caption: 'Board',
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
                dataField: 'uname',
                caption: 'Verifer',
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
                dataField: 'verification_status',
                caption: 'Verification Status',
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
                dataField: 'verified_date',
                caption: 'Verification Date',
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
                dataField: 'assistive_device',
                caption: 'Assisstive Device',
                dataType: 'string',
                visible: !hideColumn,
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
                dataField: 'status_remarks',
                caption: 'Remarks',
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
                dataField: '',
                caption: 'Action',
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
                    // if(type == 1){

                    //     $('<a class="p-1 px-3">')
                    //         .text('Verification Detail')
                    //         .attr('href','/DD/verify-detail/'+options.data.hid)
                    //         .css({
                    //             whiteSpace: 'normal',
                    //             overflow: 'visible',
                    //             textOverflow: 'unset'
                    //         })
                    //         .appendTo(container);
                    //     }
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
            @endif

        
    </div>
    @endsection
</x-app-layout>
