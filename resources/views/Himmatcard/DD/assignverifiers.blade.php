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
        font-size: 30px; font-weight:bold; text-align:left;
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
                                <div class="col-md-4" id="form">
                            
                                    <form id="myForm" action="/DD/verifier-assigned" method="POST">
                                        <!-- CSRF Token -->
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    
                                        <!-- Hidden input for selected users -->
                                        <input type="hidden" id="selectedUsers" name="selectedUsers">
                    
                                        <!-- Select element -->
                                        <div class="row px-3">

                                            <div class="col-md-8"id="filter" >
                                                
                                                <div class="form-group" style="position: relative;">
                                                    {{-- <label for="selectVerifier">Select Verifier</label> --}}
                                                    <select class="form-control" id="selectVerifier" name="selectVerifier" style="position: absolute;z-index:100;">
                                                        <option value="">Select Verifier</option>
                                                    @foreach($verifiers as $key => $value)
                                                        <option value="{{$value->id}}">{{$value->name}}</option>
                                                    @endforeach
                                                        <!-- Add more options as needed -->
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2" style="position: relative;">
                                                <button type="submit" id="submit" style="position: absolute;z-index:200;" class="btn btn-primary ml-3">Submit</button>
                                            </div>
                                        </div>
                                            
                                        <!-- Submit button -->
                                    </form>
                        </div>
                                <div class="col-md-10 col-lg-8" id="heading">

                                    <h1 id="h1">ASSIGN APPLICATIONS TO VERIFIERS</h1>
                                    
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
            export: {
                enabled: true,
                formats: ['xlsx'],
            },
            onExporting(e) {
            if (e.format === 'xlsx') {
                const workbook = new ExcelJS.Workbook();
                const worksheet = workbook.addWorksheet('Members');
                DevExpress.excelExporter.exportDataGrid({
                    component: e.component,
                    worksheet,
                    autoFilterEnabled: true,
                    customizeCell(options) {
                        const gridCell = options.gridCell;
                        const excelCell = options.excelCell;
                        
                        if (gridCell.rowType === "data" && gridCell.column.caption === "Name") {
                            // Adjust the text to include the name icon
                            const name = gridCell.data.firstname + ' ' + gridCell.data.lastname;
                            excelCell.value = name;
                            excelCell.font = { bold: true };
                            // Optionally, you can adjust styles here
                        }
                    }
                }).then(() => {
                    workbook.xlsx.writeBuffer().then((buffer) => {
                        saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'AssignApplication.xlsx');
                    });
                });
                e.cancel = true;
            }
        },
            allowColumnReordering: true,
            rowAlternationEnabled: true,
            showBorders: true,
            columns: [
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
                    caption: 'Name',
                    dataField: 'firstname',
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
                    dataField: 'phone',
                    caption: 'Phone No',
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
                    dataField: 'paddress',
                    caption: 'Current Address',
                    dataType: 'string',
                    alignment: 'center',
                    allowGrouping: false,
                    cssClass: 'bullet',
                    headerCellTemplate: function(header, info) {
                        $('<div>')
                            .html('Current<br>Address')
                            .css({
                                fontWeight: 'bold'
                            })
                            .appendTo(header);
                    },
                    cellTemplate: function(container, options) {
                        const fullAddress = options.value;
                        const shortAddress = fullAddress.length > 30 ? fullAddress.substring(0, 30) + '...' : fullAddress;
            
                        const cellContent = $('<div>')
                        .text(shortAddress)
                        .css({
                            height: '20px', // Initial height
                            overflow: 'hidden',
                            textOverflow: 'ellipsis',
                            whiteSpace: 'nowrap',
                            cursoe: 'pointer',
                    
                        })
                        .appendTo(container);

        
                        cellContent.on('mouseenter', function() {
                        cellContent.text(fullAddress).css({
                            height: 'auto', // Expand to show all details
                            whiteSpace: 'normal'
                        });
                    });

                        // Handle mouse leave event to collapse and show truncated address
                        cellContent.on('mouseleave', function() {
                            cellContent.text(shortAddress).css({
                                height: '20px', // Collapse to fixed height
                                whiteSpace: 'nowrap'
                            });
                        });
                    }
                },
                {
                    dataField: 'ppaddress',
                    caption: 'Permanent Address',
                    dataType: 'string',
                    alignment: 'center',
                    allowGrouping: false,
                    cssClass: 'bullet',
                    headerCellTemplate: function(header, info) {
                        $('<div>')
                            .html('Permanent<br>Address')
                            .css({
                                fontWeight: 'bold'
                            })
                            .appendTo(header);
                    },
                    cellTemplate: function(container, options) {
                        const fullAddress = options.value;
                        const shortAddress = fullAddress.length > 30 ? fullAddress.substring(0, 30) + '...' : fullAddress;
            
                        const cellContent = $('<div>')
                        .text(shortAddress)
                        .css({
                            height: '20px', // Initial height
                            overflow: 'hidden',
                            textOverflow: 'ellipsis',
                            whiteSpace: 'nowrap',
                            cursoe: 'pointer',
                    
                        })
                        .appendTo(container);

        
                        cellContent.on('mouseenter', function() {
                        cellContent.text(fullAddress).css({
                            height: 'auto', // Expand to show all details
                            whiteSpace: 'normal'
                        });
                    });

                        // Handle mouse leave event to collapse and show truncated address
                        cellContent.on('mouseleave', function() {
                            cellContent.text(shortAddress).css({
                                height: '20px', // Collapse to fixed height
                                whiteSpace: 'nowrap'
                            });
                        });
                    }
                },
                {
                    dataField: 'tname',
                    caption: 'Teshil',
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
                    dataField: 'regnum',
                    caption: 'PCRDP',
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
                    dataField: 'gender',
                    caption: 'Gender',
                    dataType: 'string',
                    alignment: 'center',
                    width:100,
                    allowGrouping: false,
                    cssClass: 'bullet',
                    headerCellTemplate: function(header, info) {
                        $('<div>')
                            .text(info.column.caption)
                            .css({
                                fontWeight: 'bold',
                    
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
                    dataField: 'priority',
                    caption: 'Priority',
                    dataType: 'string',
                    alignment: 'center',
                    width:100,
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
                    dataField: 'pmtscore',
                    caption: 'PMT Score',
                    alignment: 'center',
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
               
                
            ],
            
            headerFilter: {
                visible: true,
                allowSearch: true,
                showRelevantValues: true,
            },
            filterRow: {
                                visible: true,
                                applyFilter: "auto"
                            },
            onEditorPreparing: function(e) {
                                if (e.parentType === "filterRow" && e.dataField === "pmtscore") {
                                    if (e.rowType === "filter") {
                                        e.editorElement.removeClass("dx-editor-cell");
                                        var $container = $("<div>").addClass("custom-range-filter");
                                        var $startInput = $("<input>").addClass("start-range");
                                        var $endInput = $("<input>").addClass("end-range");
            
                                        $container.append($startInput).append($endInput);
                                        e.editorElement.append($container);
            
                                        $startInput.dxTextBox({
                                            placeholder: "From",
                                            onValueChanged: function() {
                                                applyRangeFilter(e.component);
                                            }
                                        });
            
                                        $endInput.dxTextBox({
                                            placeholder: "To",
                                            onValueChanged: function() {
                                                applyRangeFilter(e.component);
                                            }
                                        });
            
                                        e.cancel = true;
                                    }
                                }
                            },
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
