<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
            {{ __('Dashboard') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                    <x-jet-welcome />
                </div>
            </div>
        </div>
        @section('content')

            <head>
                <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                <style>
                    .dx-datagrid .dx-toolbar .dx-datagrid-search-panel {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }
                    .dx-datagrid {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }
                    .dx-datagrid-headers .dx-datagrid-filter-row {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }
                    .dx-datagrid-search-panel input {
                        background-color: rgba(0, 0, 0, 0) !important;
                        color: inherit;
                    }
                    .dx-widget .dx-visibility-change-handler {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }
                    #h1 {
                        font-size: 30px;
                        font-weight: bold;
                        text-align: center;
                    }
                    #grid {
                        margin-top: -30px;
                    }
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
            </head>

            <div class="mt-4" style="display: flex; justify-content: center !important;">
                <div class="card" style="width: 90%;">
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
                            <div class="col-md-12">
                                <h1 id="h1">APPLICATIONS VERIFIED BY DD</h1>
                            </div>
                        </div>

                        <div class="col-md-12" id="grid" style="background: transparent;">
                            <div class="table-responsive mx-auto" id="gridContainer">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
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
                            caption: '#',
                            alignment: 'center',
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({ fontWeight: 'bold' })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                var pageIndex = dataGrid.pageIndex();
                                var pageSize = dataGrid.pageSize();
                                var rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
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
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({ fontWeight: 'bold' })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<a class="">')
                                    .text(options.data.firstname + ' ' + options.data.lastname)
                                    .attr('href', '/user-registration/' + options.data.id)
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
                                    .css({ fontWeight: 'bold' })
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
                                    .css({ fontWeight: 'bold' })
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
                            dataField: 'uname',
                            caption: 'Verifier',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({ fontWeight: 'bold' })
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
                                    .css({ fontWeight: 'bold' })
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
                                    .css({ fontWeight: 'bold' })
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
                            caption: 'DD Verify',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({ fontWeight: 'bold' })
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
                            caption: 'Verified Date',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({ fontWeight: 'bold' })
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
                    onContentReady: function(e) {
                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                    },
                    export: {
                        enabled: true,
                        allowExportSelectedData: false,
                        fileName: 'VerifiedApplications'
                    },
                    onExporting: function(e) {
                        const workbook = new ExcelJS.Workbook();
                        const worksheet = workbook.addWorksheet('Applications');

                        // Define columns for export
                        worksheet.columns = [
                            { header: 'Name', key: 'name', width: 30 },
                            { header: 'CNIC', key: 'cnic', width: 20 },
                            { header: 'Board', key: 'board', width: 20 },
                            { header: 'District', key: 'district_name', width: 20 },
                            { header: 'Tehsil', key: 'tehsil_name', width: 20 },
                        ];

                        // Add data
                        e.component.getDataSource().store().load().then((data) => {
                            data.forEach((item) => {
                                worksheet.addRow({
                                    name: item.firstname + ' ' + item.lastname,
                                    cnic: item.cnic,
                                    board: item.name,
                                    district_name: item.district_name,
                                    tehsil_name: item.tehsil_name,
                                });
                            });

                            // Style header
                            worksheet.getRow(1).eachCell((cell) => {
                                cell.font = { bold: true };
                                cell.fill = {
                                    type: 'pattern',
                                    pattern: 'solid',
                                    fgColor: { argb: 'FFDDDDDD' }
                                };
                            });

                            // Export to file
                            workbook.xlsx.writeBuffer().then((buffer) => {
                                saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'VerifiedApplications.xlsx');
                            });
                        });

                        e.cancel = true; // Prevent default export behavior
                    }
                }).dxDataGrid('instance');
            </script>
        @endsection
</x-app-layout>
