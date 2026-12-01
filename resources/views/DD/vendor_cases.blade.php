<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"></div>
        </div>
    </div>

    @section('content')

        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>DD Dashboard - Vendor Cases</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                crossorigin="anonymous" />
            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
            <link rel='stylesheet'
                href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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
                <div class="main-content flex-grow-1">
                    <div class="container-fluid px-2 px-md-4">
                        <div class="row justify-content-center">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h2 class="card-title mb-3 mb-md-4">
                                            Vendor Cases in
                                            {{ auth()->user()->district_name ?? ($district_name ?? 'N/A') }} (Total:
                                            {{ $totalCases }})
                                        </h2>

                                        @if (session('message'))
                                            <div class="alert alert-success">
                                                {{ session('message') }}
                                            </div>
                                        @endif

                                        <div class="dx-viewport demo-container">
                                            <div class="table-responsive" id="dataGridContainer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer box d-flex justify-content-center align-items-center flex-wrap">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>

            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

            <style>
                * {
                    box-sizing: border-box;
                }

                body {
                    margin: 0;
                    padding: 0;
                    overflow-x: hidden;
                }

                .bullet {
                    background-color: #cfdaf5;
                }

                .app-layout-container {
                    background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                    min-height: 100vh;
                    display: flex;
                    flex-direction: column;
                    width: 100%;
                    margin: 0;
                }

                .main-content {
                    padding: 15px 0;
                    width: 100%;
                }

                .card {
                    background: linear-gradient(145deg, #ffffff, #e6f0fa);
                    border-radius: 15px;
                    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                    margin: 0 auto;
                }

                .card-body {
                    padding: 1rem;
                }

                .card-title {
                    color: #0E3E65;
                    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
                    font-size: 1.3rem;
                    text-align: center;
                    word-wrap: break-word;
                }

                .footer {
                    background: linear-gradient(to right, #e9ecef, #f8f9fa);
                    padding: 15px 10px;
                    width: 100%;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 10px;
                    direction: rtl;
                    margin-top: auto;
                    box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.1);
                }

                #dataGridContainer {
                    background: #fff;
                    border-radius: 10px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                    margin: 10px 0;
                    padding: 10px;
                    width: 100%;
                    overflow-x: auto;
                }

                .table-responsive {
                    margin: 0;
                    padding: 0;
                    width: 100%;
                }

                .dx-datagrid {
                    padding: 8px;
                    width: 100% !important;
                }

                .dx-datagrid-rowsview .dx-row {
                    padding: 8px 0;
                }

                .dx-datagrid .dx-data-row>td {
                    padding: 8px 10px;
                    vertical-align: middle;
                    word-wrap: break-word;
                    white-space: normal;
                }

                .dx-datagrid-headers .dx-header-row {
                    background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                    color: white !important;
                    font-weight: bold;
                    padding: 8px;
                }

                .dx-datagrid-headers .dx-header-row>th {
                    padding: 8px 10px;
                    font-size: 0.85rem;
                    white-space: normal;
                    word-wrap: break-word;
                }

                .alert-success {
                    background-color: #d4edda;
                    border-color: #c3e6cb;
                    color: #155724;
                    border-radius: 5px;
                    margin-bottom: 10px;
                }

                .btn-sm {
                    padding: 0.3rem 0.6rem;
                    font-size: 0.8rem;
                    margin: 2px;
                    line-height: 1.2;
                }

                .device-status-container {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 6px;
                    padding: 6px 0;
                }

                .device-status-container .btn-group {
                    display: flex;
                    justify-content: center;
                    gap: 5px;
                    flex-wrap: wrap;
                }

                .remarks-input {
                    width: 100%;
                    margin-top: 6px;
                    padding: 5px;
                    border-radius: 5px;
                    border: 1px solid #ccc;
                    font-size: 0.8rem;
                }

                /* Responsive adjustments */
                @media (max-width: 768px) {
                    .card-title {
                        font-size: 1.1rem;
                    }

                    .main-content {
                        padding: 10px 0;
                    }

                    .card-body {
                        padding: 0.75rem;
                    }

                    #dataGridContainer {
                        padding: 5px;
                    }

                    .dx-datagrid {
                        padding: 4px;
                        font-size: 0.85rem;
                    }

                    .dx-datagrid-headers .dx-header-row>th {
                        font-size: 0.75rem;
                        padding: 6px 5px;
                    }

                    .dx-datagrid .dx-data-row>td {
                        padding: 6px 5px;
                        font-size: 0.8rem;
                    }

                    .footer {c
                        padding: 10px 5px;
                        gap: 8px;
                    }

                    .footer img {
                        width: 40px !important;
                    }

                    .footer small {
                        font-size: 0.75rem;
                    }
                }

                @media (max-width: 576px) {
                    .card-title {
                        font-size: 1rem;
                    }

                    .dx-datagrid {
                        font-size: 0.75rem;
                    }

                    .dx-datagrid-headers .dx-header-row>th {
                        font-size: 0.7rem;
                        padding: 5px 3px;
                    }

                    .dx-datagrid .dx-data-row>td {
                        padding: 5px 3px;
                        font-size: 0.75rem;
                    }
                }
            </style>

            <script>
                $(document).ready(function() {
                    const vendor_cases = @json($vendor_cases, JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

                    const dataGrid = $('#dataGridContainer').dxDataGrid({
                        dataSource: vendor_cases,
                        paging: {
                            pageSize: 10
                        },
                        pager: {
                            showPageSizeSelector: true,
                            allowedPageSizes: [10, 25, 50, 100]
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
                        columnAutoWidth: true,
                        wordWrapEnabled: true,
                        columns: [{
                                caption: '#',
                                alignment: 'center',
                                width: 50,
                                minWidth: 40,
                                cellTemplate: function(container, options) {
                                    const pageIndex = dataGrid.pageIndex();
                                    const pageSize = dataGrid.pageSize();
                                    const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                    $('<div>').text(rowIndex).appendTo(container);
                                }
                            },
                            {
                                dataField: 'applicant_id',
                                caption: 'ID',
                                alignment: 'center',
                                width: 70,
                                visible: false
                            },
                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                minWidth: 120,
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
                                minWidth: 120,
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
                                minWidth: 110,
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
                                minWidth: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'tehsil_name',
                                caption: 'Tehsil',
                                alignment: 'center',
                                minWidth: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'device_name',
                                caption: 'Device Applied',
                                alignment: 'center',
                                minWidth: 110,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                caption: 'Device Status',
                                alignment: 'center',
                                width: 200,
                                cellTemplate: function(container, options) {
                                    const status = options.data.device_received_status;
                                    const receivedDate = options.data.device_received_date;

                                    const $container = $('<div>').addClass(
                                        'device-status-container text-center');

                                    if (status === 'Received') {
                                        // Already Handed Over
                                        $('<div>')
                                            .text('Handed Over')
                                            .addClass('text-success font-weight-bold')
                                            .appendTo($container);

                                        if (receivedDate) {
                                            const date = new Date(receivedDate);
                                            const formattedDate = date.toLocaleDateString(
                                                'en-GB'); // DD-MM-YYYY
                                            $('<div>')
                                                .text('on ' + formattedDate)
                                                .css({
                                                    'font-size': '0.85rem',
                                                    'color': '#28a745',
                                                    'margin-top': '4px'
                                                })
                                                .appendTo($container);
                                        }
                                    } else {
                                        // Show Approved button
                                        $('<button>')
                                            .addClass('btn btn-sm btn-success px-4')
                                            .text('Hand over')
                                            .on('click', function() {
                                                if (confirm(
                                                        'Are you sure you want to mark this device as handover device?'
                                                    )) {
                                                    updateDeviceStatus(options.data.applicant_id,
                                                        'Received');
                                                }
                                            })
                                            .appendTo($container);
                                    }

                                    $container.appendTo(container);
                                }
                            },
                            {
                                caption: 'Actions',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    const applicantId = options.data.applicant_id;
                                    const url = "{{ route('vendor.case.details', '') }}/" + applicantId;

                                    $('<a>')
                                        .addClass('btn btn-sm btn-info')
                                        .attr('href', url)
                                        .attr('target', '_blank')
                                        .html('<i class="fa fa-eye"></i> View Details')
                                        .css({
                                            'font-size': '0.75rem',
                                            'padding': '3px 8px',
                                            'margin': '2px'
                                        })
                                        .appendTo(container);
                                }
                            }
                        ],
                        headerFilter: {
                            visible: true,
                            allowSearch: true,
                            showRelevantValues: true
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
                                    const worksheet = workbook.addWorksheet('Vendor Cases');
                                    DevExpress.excelExporter.exportDataGrid({
                                        component: e.component,
                                        worksheet: worksheet,
                                        autoFilterEnabled: true,
                                        customizeCell: function(options) {
                                            const {
                                                gridCell,
                                                excelCell
                                            } = options;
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
                                            saveAs(new Blob([buffer], {
                                                type: 'application/octet-stream'
                                            }), 'Vendor_Cases.xlsx');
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
                            $(e.element).find('.dx-datagrid-headers .dx-header-row')
                                .css('background', 'linear-gradient(to right, #4a7bcb, #2a498a)')
                                .css('color', 'white')
                                .css('font-weight', 'bold')
                                .css('padding', '8px');
                            $(e.element).find('.dx-datagrid-rowsview').css('margin', '0');
                        }
                    }).dxDataGrid('instance');

                    function updateDeviceStatus(applicantId, status) {
                        $.ajax({
                            url: "{{ route('update_device_status') }}",
                            method: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                applicant_id: applicantId,
                                status: status,
                                remarks: '' // No remarks
                            },
                            success: function(response) {
                                if (response.success) {
                                    alert('Device marked as Handed over successfully!');
                                    location.reload();
                                } else {
                                    alert('Failed: ' + response.message);
                                }
                            },
                            error: function(xhr) {
                                alert('An error occurred. Please try again.');
                            }
                        });
                    }
                });
            </script>
        </body>
    @endsection
</x-app-layout>
