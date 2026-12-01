{{-- <x-app-layout>
    <x-slot name="header">
        <!-- Header content if any -->
    </x-slot>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')
                    <head>
                        <meta charset="UTF-8" />
                        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <title>Deputy Director - NAC Approved</title>
                        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                            integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                            crossorigin="anonymous" />
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                        <link rel='stylesheet'
                            href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                        <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                        <!-- Google tag (gtag.js) -->
                        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                        <script>
                            window.dataLayer = window.dataLayer || [];
                            function gtag() {
                                dataLayer.push(arguments);
                            }
                            gtag('js', new Date());
                            gtag('config', 'G-MEJMNHHFKH');
                        </script>
                    </head>

                    <body>
                        <div class="app-layout-container d-flex flex-column min-vh-100">
                            <!-- Main Content -->
                            <div class="main-content flex-grow-1 d-flex justify-content-center align-items-center">
                                <div class="row custom-row justify-content-center align-items-center">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <h2 class="card-title mb-4" style="font-weight: 600;">
                                                    NAC Approved Applicants
                                                </h2>

                                                @if (session('message'))
                                                    <div class="alert alert-success">
                                                        {{ session('message') }}
                                                    </div>
                                                @endif

                                                <div class="dx-viewport demo-container"
                                                    style="display: flex; justify-content: center; align-items: center;">
                                                    <div class="table-responsive p-0 m-4" id="dataGridContainer"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Row with Government Logos -->
                            <div class="footer box d-flex justify-content-center align-items-center">
                                <img style="width: 50px;" src="{{ asset('images/images/PITBLOGO.png') }}" />
                                <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                                <img style="width: 60px;" src="{{ asset('images/images/swd.png') }}" />
                            </div>
                        </div>

                        <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

                        <style>
                            /* Your existing CSS styles from dd_approved.blade.php */
                        </style>

                        <script>
                            $(document).ready(function() {
                                const nacApproved = @json($nacApproved);

                                const dataGrid = $('#dataGridContainer').dxDataGrid({
                                    dataSource: nacApproved,
                                    paging: {
                                        pageSize: 10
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
                                        autoExpandAll: false
                                    },
                                    allowColumnReordering: true,
                                    rowAlternationEnabled: true,
                                    showBorders: true,
                                    columns: [
                                        {
                                            caption: '#',
                                            alignment: 'center',
                                            width: 30,
                                            cellTemplate: function(container, options) {
                                                const pageIndex = dataGrid.pageIndex();
                                                const pageSize = dataGrid.pageSize();
                                                const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                                $('<div>').text(rowIndex).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'name',
                                            caption: 'Name',
                                            alignment: 'center',
                                            width: '100',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'father_name',
                                            caption: 'Father/Spouse Name',
                                            alignment: 'center',
                                            width: '150',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            alignment: 'center',
                                            width: '110',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'phone',
                                            caption: 'Phone',
                                            alignment: 'center',
                                            width: '100',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'District/Tehsil',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 150,
                                            calculateCellValue: (rowData) =>
                                                `${rowData.tehsil_name || 'N/A'}, ${rowData.district_name || 'N/A'}`
                                        },
                                        {
                                            dataField: 'device_name',
                                            caption: 'Device Applied',
                                            alignment: 'center',
                                            width: '150',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value || 'N/A')
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    }).appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'Details',
                                            alignment: 'center',
                                            cellTemplate: function(container, options) {
                                                $('<a>')
                                                    .addClass('btn btn-primary btn-sm view-btn')
                                                    .text('View')
                                                    .attr('href', '{{ route('nac.assessment', '') }}/' + options.data
                                                        .applicant_id)
                                                    .attr('target', '_blank')
                                                    .appendTo(container);
                                            },
                                            width: 100
                                        }
                                    ],
                                    headerFilter: {
                                        visible: true,
                                        allowSearch: true,
                                        showRelevantValues: true,
                                    },
                                    onContentReady: function(e) {
                                        $(e.element).find('.dx-datagrid-headers .dx-header-row').css('background-color', '#F0F8FF');
                                    },
                                    export: {
                                        enabled: false
                                    }
                                }).dxDataGrid('instance');
                            });
                        </script>
                    </body>
                @endsection
            </div>
        </div>
    </div>
</x-app-layout> --}}

<x-app-layout>
    <x-slot name="header">
        <!-- Header content if any -->
    </x-slot>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')
                    <head>
                        <meta charset="UTF-8" />
                        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <title>Deputy Director - NAC Approved</title>
                        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                            integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                            crossorigin="anonymous" />
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
                        <!-- Google tag (gtag.js) -->
                        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                        <script>
                            window.dataLayer = window.dataLayer || [];
                            function gtag() { dataLayer.push(arguments); }
                            gtag('js', new Date());
                            gtag('config', 'G-MEJMNHHFKH');
                        </script>
                    </head>

                    <body>
                        <div class="app-layout-container d-flex flex-column min-vh-100">
                            <div class="main-content flex-grow-1 d-flex justify-content-center align-items-center">
                                <div class="row custom-row justify-content-center align-items-center">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <h2 class="card-title mb-4" style="font-weight: 600; text-align: center;">
                                                    NAC Approved Applicants : {{ $total_count }}
                                                </h2>

                                                @if (session('message'))
                                                    <div class="alert alert-success">
                                                        {{ session('message') }}
                                                    </div>
                                                @endif

                                                <div class="dx-viewport demo-container"
                                                    style="display: flex; justify-content: center; align-items: center;">
                                                    <div class="table-responsive p-0 m-4" id="dataGridContainer"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="footer box d-flex justify-content-center align-items-center">
                                <img style="width: 50px;" src="{{ asset('images/images/PITBLOGO.png') }}" />
                                <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                                <img style="width: 60px;" src="{{ asset('images/images/swd.png') }}" />
                            </div>
                        </div>

                        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

                        <script>
                            $(document).ready(function() {
                                const nacApproved = @json($nacApproved);

                                const dataGrid = $('#dataGridContainer').dxDataGrid({
                                    dataSource: nacApproved,
                                    paging: {
                                        pageSize: 10
                                    },
                                    pager: {
                                        showPageSizeSelector: true,
                                        allowedPageSizes: [10, 25, 50, 100],
                                    },
                                    remoteOperations: false,
                                    searchPanel: {
                                        visible: true,
                                        highlightCaseSensitive: true,
                                        placeholder: 'Search...'
                                    },
                                    groupPanel: {
                                        visible: false
                                    },
                                    grouping: {
                                        autoExpandAll: false
                                    },
                                    allowColumnReordering: true,
                                    rowAlternationEnabled: true,
                                    showBorders: true,
                                    columns: [
                                        {
                                            caption: '#',
                                            alignment: 'center',
                                            width: 30,
                                            cellTemplate: function(container, options) {
                                                const pageIndex = dataGrid.pageIndex();
                                                const pageSize = dataGrid.pageSize();
                                                const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                                $('<div>').text(rowIndex).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'name',
                                            caption: 'Name',
                                            alignment: 'center',
                                            width: '100',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'father_name',
                                            caption: 'Father/Spouse Name',
                                            alignment: 'center',
                                            width: '150',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            alignment: 'center',
                                            width: '110',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'phone',
                                            caption: 'Phone',
                                            alignment: 'center',
                                            width: '100',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'District/Tehsil',
                                            alignment: 'center',
                                            allowFiltering: true,
                                            allowSorting: true,
                                            width: 150,
                                            calculateCellValue: (rowData) =>
                                                `${rowData.tehsil_name || 'N/A'}, ${rowData.district_name || 'N/A'}`
                                        },
                                        {
                                            dataField: 'device_name',
                                            caption: 'Device Applied',
                                            alignment: 'center',
                                            width: '150',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value || 'N/A').css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'meeting_date',
                                            caption: 'Meetign Dates',
                                            alignment: 'center',
                                            width: '150',
                                            cellTemplate: function(container, options) {
                                                $('<div>').text(options.value || 'N/A').css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'Details',
                                            alignment: 'center',
                                            cellTemplate: function(container, options) {
                                                $('<a>')
                                                    .addClass('btn btn-primary btn-sm view-btn')
                                                    .text('View')
                                                    .attr('href', '{{ route('nac.assessment', '') }}/' + options.data.applicant_id)
                                                    .attr('target', '_blank')
                                                    .appendTo(container);
                                            },
                                            width: 100
                                        }
                                    ],
                                    headerFilter: {
                                        visible: true,
                                        allowSearch: true,
                                        showRelevantValues: true,
                                    },
                                    export: {
                                        enabled: true,
                                        formats: ['excel'],
                                        allowExportSelectedData: true,
                                        texts: {
                                            exportAll: 'Export all data',
                                            exportSelectedRows: 'Export selected rows'
                                        }
                                    },
                                    onExporting: function(e) {
                                        try {
                                            if (e.format === 'excel') {
                                                const workbook = new ExcelJS.Workbook();
                                                const worksheet = workbook.addWorksheet('NAC Approved Applicants');
                                                DevExpress.excelExporter.exportDataGrid({
                                                    component: e.component,
                                                    worksheet: worksheet,
                                                    autoFilterEnabled: true,
                                                    customizeCell: function(options) {
                                                        const { gridCell, excelCell } = options;
                                                        if (gridCell.rowType === 'data') {
                                                            excelCell.alignment = {
                                                                horizontal: 'center',
                                                                vertical: 'middle',
                                                                wrapText: true
                                                            };
                                                        }
                                                    }
                                                }).then(function() {
                                                    workbook.xlsx.writeBuffer().then(function(buffer) {
                                                        saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'NAC_Approved_Applicants.xlsx');
                                                    });
                                                }).catch(function(error) {
                                                    console.error('Excel Export Error:', error);
                                                    alert('Failed to export to Excel: ' + error.message);
                                                });
                                                e.cancel = true;
                                            }
                                        } catch (error) {
                                            console.error('Export Error:', error);
                                            alert('An error occurred during export: ' + error.message);
                                        }
                                    },
                                    onContentReady: function(e) {
                                        $(e.element).find('.dx-datagrid-headers .dx-header-row').css('background-color', '#F0F8FF');
                                    }
                                }).dxDataGrid('instance');
                            });
                        </script>
                    </body>
                @endsection
            </div>
        </div>
    </div>
</x-app-layout>
