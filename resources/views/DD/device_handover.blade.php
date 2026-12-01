{{--  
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
            <title>DD Dashboard - Device Handover</title>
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
                    <div class="container-fluid px-4 py-4">
                        <div class="content-wrapper">
                            <div class="card main-card">
                                <div class="card-body">
                                    <div class="page-header mb-4">
                                        <h2 class="card-title">
                                            <i class="fa fa-tablet mr-2"></i>Device Handover Dashboard
                                        </h2>
                                        <p class="subtitle">{{ $district_name ?? 'N/A' }}</p>
                                    </div>

                                    <!-- Device Summary Cards -->
                                    <div class="row stats-row mb-4">
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="card stat-card stat-card-primary h-100">
                                                <div class="card-body">
                                                    <div class="stat-icon">
                                                        <i class="fa fa-check-circle"></i>
                                                    </div>
                                                    <div class="stat-content">
                                                        <h5 class="stat-title">Total Devices Handed Over</h5>
                                                        <h1 class="stat-number">{{ $deviceHandoverCount ?? 0 }}</h1>
                                                        <p class="stat-description">Devices distributed to applicants</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="card stat-card stat-card-success h-100">
                                                <div class="card-body">
                                                    <div class="stat-icon">
                                                        <i class="fa fa-bar-chart"></i>
                                                    </div>
                                                    <div class="stat-content">
                                                        <h5 class="stat-title">Device Types Distribution</h5>
                                                        <div class="device-distribution mt-3">
                                                            @foreach($deviceData as $device)
                                                                <div class="device-item">
                                                                    <span class="device-name">{{ $device->device_name }}</span>
                                                                    <span class="device-count badge badge-light">{{ $device->device_count }}</span>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if (session('message'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fa fa-check-circle mr-2"></i>{{ session('message') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    <div class="data-grid-section">
                                        <div class="section-header mb-3">
                                            <h5 class="section-title">
                                                <i class="fa fa-table mr-2"></i>Handover Records
                                            </h5>
                                        </div>
                                        <div class="dx-viewport demo-container">
                                            <div class="table-responsive" id="dataGridContainer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer">
                    <div class="footer-content">
                        <img class="footer-logo" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" />
                        <div class="footer-text">
                            <strong>A Project of Government of Punjab</strong>
                        </div>
                        <img class="footer-logo" src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" />
                    </div>
                </div>
            </div>

            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                    font-size: 14px;
                    line-height: 1.5;
                }

                .app-layout-container {
                    background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                    min-height: 100vh;
                    display: flex;
                    flex-direction: column;
                }

                .main-content {
                    padding: 0;
                    width: 100%;
                    flex: 1;
                }

                .content-wrapper {
                    max-width: 1400px;
                    margin: 0 auto;
                }

                .main-card {
                    background: #ffffff;
                    border-radius: 12px;
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                    border: none;
                    overflow: hidden;
                }

                .card-body {
                    padding: 2rem;
                }

                .page-header {
                    text-align: left;
                    border-bottom: 2px solid #e9ecef;
                    padding-bottom: 1rem;
                }

                .card-title {
                    color: #0E3E65;
                    font-size: 1.75rem;
                    font-weight: 700;
                    margin: 0;
                    display: flex;
                    align-items: center;
                }

                .subtitle {
                    color: #6c757d;
                    font-size: 1rem;
                    margin: 0.5rem 0 0 0;
                    font-weight: 500;
                }

                .stats-row {
                    margin-left: -10px;
                    margin-right: -10px;
                }

                .stats-row > [class*='col-'] {
                    padding-left: 10px;
                    padding-right: 10px;
                }

                .stat-card {
                    border: none;
                    border-radius: 10px;
                    overflow: hidden;
                    transition: transform 0.2s ease, box-shadow 0.2s ease;
                }

                .stat-card:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                }

                .stat-card-primary {
                    background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                    color: white;
                }

                .stat-card-success {
                    background: linear-gradient(135deg, #28a745 0%, #20803a 100%);
                    color: white;
                }

                .stat-card .card-body {
                    padding: 1.25rem;
                    display: flex;
                    align-items: center;
                }

                .stat-icon {
                    font-size: 2.5rem;
                    opacity: 0.3;
                    margin-right: 1.25rem;
                    min-width: 50px;
                    text-align: center;
                }

                .stat-content {
                    flex: 1;
                }

                .stat-title {
                    font-size: 0.9rem;
                    font-weight: 600;
                    margin-bottom: 0.4rem;
                    opacity: 0.95;
                }

                .stat-number {
                    font-size: 2rem;
                    font-weight: 700;
                    margin: 0.4rem 0;
                    line-height: 1;
                }

                .stat-description {
                    font-size: 0.8rem;
                    margin: 0.4rem 0 0 0;
                    opacity: 0.9;
                }

                .device-distribution {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 6px;
                    margin-top: 0.5rem;
                }

                .device-item {
                    background: rgba(255, 255, 255, 0.25);
                    padding: 4px 10px;
                    border-radius: 16px;
                    display: inline-flex;
                    align-items: center;
                    gap: 5px;
                    font-size: 0.85rem;
                    backdrop-filter: blur(10px);
                }

                .device-name {
                    font-weight: 600;
                }

                .device-count {
                    background: rgba(255, 255, 255, 0.9);
                    color: #28a745;
                    font-weight: 700;
                    padding: 2px 6px;
                    border-radius: 10px;
                    font-size: 0.85rem;
                    min-width: 24px;
                    text-align: center;
                }

                .alert-success {
                    background-color: #d4edda;
                    border-color: #c3e6cb;
                    color: #155724;
                    border-radius: 8px;
                    border-left: 4px solid #28a745;
                }

                .data-grid-section {
                    margin-top: 1.5rem;
                }

                .section-header {
                    border-bottom: 2px solid #e9ecef;
                    padding-bottom: 0.75rem;
                }

                .section-title {
                    color: #0E3E65;
                    font-size: 1.25rem;
                    font-weight: 600;
                    margin: 0;
                    display: flex;
                    align-items: center;
                }

                #dataGridContainer {
                    background: #fff;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                    overflow: hidden;
                }

                .dx-datagrid {
                    border: 1px solid #e9ecef;
                    border-radius: 8px;
                    overflow: hidden;
                }

                .dx-datagrid-headers .dx-header-row {
                    background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                    color: white !important;
                    font-weight: 600;
                }

                .dx-datagrid-headers .dx-header-row > th {
                    padding: 12px 10px;
                    font-size: 0.9rem;
                    border-right: 1px solid rgba(255, 255, 255, 0.1);
                }

                .dx-datagrid .dx-data-row > td {
                    padding: 10px;
                    vertical-align: middle;
                    border-bottom: 1px solid #f0f0f0;
                }

                .dx-datagrid .dx-row-alt {
                    background-color: #f8f9fa;
                }

                .dx-datagrid .dx-row:hover {
                    background-color: #e9ecef;
                }

                .footer {
                    background: linear-gradient(to right, #ffffff, #f8f9fa);
                    padding: 1.5rem;
                    width: 100%;
                    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
                    margin-top: auto;
                }

                .footer-content {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 20px;
                    max-width: 1400px;
                    margin: 0 auto;
                    flex-wrap: wrap;
                }

                .footer-logo {
                    height: 50px;
                    width: auto;
                }

                .footer-text {
                    color: #0E3E65;
                    font-size: 0.95rem;
                    text-align: center;
                }

                @media (max-width: 768px) {
                    .card-body {
                        padding: 1.5rem;
                    }

                    .card-title {
                        font-size: 1.4rem;
                    }

                    .stat-card .card-body {
                        flex-direction: column;
                        text-align: center;
                    }

                    .stat-icon {
                        margin-right: 0;
                        margin-bottom: 1rem;
                    }

                    .stat-number {
                        font-size: 2rem;
                    }

                    .device-distribution {
                        justify-content: center;
                    }

                    .footer-content {
                        gap: 10px;
                    }

                    .footer-logo {
                        height: 40px;
                    }
                }

                @media (max-width: 576px) {
                    .card-title {
                        font-size: 1.2rem;
                    }

                    .stat-number {
                        font-size: 1.75rem;
                    }

                    .dx-datagrid-headers .dx-header-row > th {
                        font-size: 0.8rem;
                        padding: 8px 6px;
                    }

                    .dx-datagrid .dx-data-row > td {
                        padding: 8px 6px;
                        font-size: 0.85rem;
                    }
                }
            </style>

            <script>
                $(document).ready(function() {
                    const handoverData = @json($handoverApplicants, JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

                    const dataGrid = $('#dataGridContainer').dxDataGrid({
                        dataSource: handoverData,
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
                        columns: [{
                                caption: '#',
                                alignment: 'center',
                                width: 60,
                                allowFiltering: false,
                                allowSorting: false,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.rowIndex + 1).appendTo(container);
                                }
                            },

                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                width: 150,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'father_spouse_name',
                                caption: 'Father/Spouse Name',
                                alignment: 'center',
                                width: 150,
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
                                width: 130,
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
                                width: 120,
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
                                width: 120,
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
                                caption: 'Device Received',
                                alignment: 'center',
                                width: 150,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'device_received_date',
                                caption: 'Handover Date',
                                alignment: 'center',
                                width: 130,
                                cellTemplate: function(container, options) {
                                    if (options.value) {
                                        const date = new Date(options.value);
                                        const formattedDate = date.toLocaleDateString('en-GB');
                                        $('<div>').text(formattedDate).appendTo(container);
                                    } else {
                                        $('<div>').text('N/A').css('color', '#6c757d').appendTo(container);
                                    }
                                }
                            },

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
                                    const worksheet = workbook.addWorksheet('Device Handover');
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
                                            }), 'Device_Handover_Report.xlsx');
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
                                .css('font-weight', 'bold');
                        }
                    }).dxDataGrid('instance');
                });
            </script>
        </body>
    @endsection
</x-app-layout>  --}}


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
            <title>DD Dashboard - Device Handover</title>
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
                    <div class="container-fluid px-4 py-4">
                        <div class="content-wrapper">
                            <div class="card main-card">
                                <div class="card-body">
                                    <div class="page-header mb-4">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                                            <div>
                                                <h2 class="card-title">
                                                    <i class="fa fa-tablet mr-2"></i>Device Handover Dashboard
                                                    @if(isset($type) && $type === 'mkb')
                                                        <span class="badge badge-warning ml-3" style="font-size: 0.8rem; padding: 5px 12px;">
                                                            <i class="fa fa-building mr-1"></i>MKB
                                                        </span>
                                                    @else
                                                        <span class="badge badge-info ml-3" style="font-size: 0.8rem; padding: 5px 12px;">
                                                            <i class="fa fa-users mr-1"></i>General
                                                        </span>
                                                    @endif
                                                </h2>
                                                <p class="subtitle">{{ $district_name ?? 'N/A' }}</p>
                                            </div>
                                            <div class="type-switcher mt-2 mt-md-0">
                                                <div class="btn-group" role="group" aria-label="Dashboard Type">
                                                    <a href="{{ route('device_handover', ['type' => 'general']) }}" 
                                                       class="btn btn-sm {{ (!isset($type) || $type === 'general') ? 'btn-primary' : 'btn-outline-primary' }}">
                                                        <i class="fa fa-users mr-1"></i> General
                                                    </a>
                                                    <a href="{{ route('device_handover', ['type' => 'mkb']) }}" 
                                                       class="btn btn-sm {{ (isset($type) && $type === 'mkb') ? 'btn-primary' : 'btn-outline-primary' }}">
                                                        <i class="fa fa-building mr-1"></i> MKB
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Device Summary Cards -->
                                    <div class="row stats-row mb-4">
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="card stat-card stat-card-primary h-100">
                                                <div class="card-body">
                                                    <div class="stat-icon">
                                                        <i class="fa fa-check-circle"></i>
                                                    </div>
                                                    <div class="stat-content">
                                                        <h5 class="stat-title">
                                                            Total Devices Handed Over
                                                            @if(isset($type) && $type === 'mkb')
                                                                <span class="badge badge-light ml-2">MKB</span>
                                                            @endif
                                                        </h5>
                                                        <h1 class="stat-number">{{ $deviceHandoverCount ?? 0 }}</h1>
                                                        <p class="stat-description">Devices distributed to applicants</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="card stat-card stat-card-success h-100">
                                                <div class="card-body">
                                                    <div class="stat-icon">
                                                        <i class="fa fa-bar-chart"></i>
                                                    </div>
                                                    <div class="stat-content">
                                                        <h5 class="stat-title">Device Types Distribution</h5>
                                                        @if($deviceData->count() > 0)
                                                            <div class="device-distribution mt-3">
                                                                @foreach($deviceData as $device)
                                                                    <div class="device-item">
                                                                        <span class="device-name">{{ $device->device_name }}</span>
                                                                        <span class="device-count badge badge-light">{{ $device->device_count }}</span>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <p class="text-white-50 mt-2">No devices distributed yet</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if (session('message'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fa fa-check-circle mr-2"></i>{{ session('message') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    @if (session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fa fa-exclamation-circle mr-2"></i>{{ session('error') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    <div class="data-grid-section">
                                        <div class="section-header mb-3">
                                            <h5 class="section-title">
                                                <i class="fa fa-table mr-2"></i>Handover Records
                                                @if(isset($type) && $type === 'mkb')
                                                    <span class="badge badge-warning ml-2">MKB</span>
                                                @else
                                                    <span class="badge badge-info ml-2">General</span>
                                                @endif
                                                <span class="badge badge-secondary ml-2">{{ $handoverApplicants->count() }} records</span>
                                            </h5>
                                        </div>
                                        <div class="dx-viewport demo-container">
                                            <div class="table-responsive" id="dataGridContainer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer">
                    <div class="footer-content">
                        <img class="footer-logo" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" />
                        <div class="footer-text">
                            <strong>A Project of Government of Punjab</strong>
                        </div>
                        <img class="footer-logo" src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" />
                    </div>
                </div>
            </div>

            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                    font-size: 14px;
                    line-height: 1.5;
                    background: #f0f4f8;
                }

                .app-layout-container {
                    background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                    min-height: 100vh;
                    display: flex;
                    flex-direction: column;
                }

                .main-content {
                    padding: 0;
                    width: 100%;
                    flex: 1;
                }

                .content-wrapper {
                    max-width: 1400px;
                    margin: 0 auto;
                    padding: 1rem;
                }

                .main-card {
                    background: #ffffff;
                    border-radius: 12px;
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                    border: none;
                    overflow: hidden;
                }

                .card-body {
                    padding: 2rem;
                }

                .page-header {
                    border-bottom: 2px solid #e9ecef;
                    padding-bottom: 1rem;
                }

                .card-title {
                    color: #0E3E65;
                    font-size: 1.75rem;
                    font-weight: 700;
                    margin: 0;
                    display: flex;
                    align-items: center;
                    flex-wrap: wrap;
                }

                .subtitle {
                    color: #6c757d;
                    font-size: 1rem;
                    margin: 0.5rem 0 0 0;
                    font-weight: 500;
                }

                .type-switcher .btn-group {
                    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                }

                .type-switcher .btn {
                    border-radius: 0;
                    padding: 0.4rem 1.2rem;
                    font-weight: 500;
                }

                .type-switcher .btn:first-child {
                    border-radius: 4px 0 0 4px;
                }

                .type-switcher .btn:last-child {
                    border-radius: 0 4px 4px 0;
                }

                .stats-row {
                    margin-left: -10px;
                    margin-right: -10px;
                }

                .stats-row > [class*='col-'] {
                    padding-left: 10px;
                    padding-right: 10px;
                }

                .stat-card {
                    border: none;
                    border-radius: 10px;
                    overflow: hidden;
                    transition: transform 0.2s ease, box-shadow 0.2s ease;
                }

                .stat-card:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                }

                .stat-card-primary {
                    background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                    color: white;
                }

                .stat-card-success {
                    background: linear-gradient(135deg, #28a745 0%, #20803a 100%);
                    color: white;
                }

                .stat-card .card-body {
                    padding: 1.25rem;
                    display: flex;
                    align-items: center;
                }

                .stat-icon {
                    font-size: 2.5rem;
                    opacity: 0.3;
                    margin-right: 1.25rem;
                    min-width: 50px;
                    text-align: center;
                }

                .stat-content {
                    flex: 1;
                }

                .stat-title {
                    font-size: 0.9rem;
                    font-weight: 600;
                    margin-bottom: 0.4rem;
                    opacity: 0.95;
                }

                .stat-number {
                    font-size: 2rem;
                    font-weight: 700;
                    margin: 0.4rem 0;
                    line-height: 1;
                }

                .stat-description {
                    font-size: 0.8rem;
                    margin: 0.4rem 0 0 0;
                    opacity: 0.9;
                }

                .device-distribution {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 6px;
                    margin-top: 0.5rem;
                }

                .device-item {
                    background: rgba(255, 255, 255, 0.25);
                    padding: 4px 10px;
                    border-radius: 16px;
                    display: inline-flex;
                    align-items: center;
                    gap: 5px;
                    font-size: 0.85rem;
                    backdrop-filter: blur(10px);
                }

                .device-name {
                    font-weight: 600;
                }

                .device-count {
                    background: rgba(255, 255, 255, 0.9);
                    color: #28a745;
                    font-weight: 700;
                    padding: 2px 6px;
                    border-radius: 10px;
                    font-size: 0.85rem;
                    min-width: 24px;
                    text-align: center;
                }

                .alert-success {
                    background-color: #d4edda;
                    border-color: #c3e6cb;
                    color: #155724;
                    border-radius: 8px;
                    border-left: 4px solid #28a745;
                }

                .alert-danger {
                    background-color: #f8d7da;
                    border-color: #f5c6cb;
                    color: #721c24;
                    border-radius: 8px;
                    border-left: 4px solid #dc3545;
                }

                .data-grid-section {
                    margin-top: 1.5rem;
                }

                .section-header {
                    border-bottom: 2px solid #e9ecef;
                    padding-bottom: 0.75rem;
                }

                .section-title {
                    color: #0E3E65;
                    font-size: 1.25rem;
                    font-weight: 600;
                    margin: 0;
                    display: flex;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 8px;
                }

                #dataGridContainer {
                    background: #fff;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                    overflow: hidden;
                }

                .dx-datagrid {
                    border: 1px solid #e9ecef;
                    border-radius: 8px;
                    overflow: hidden;
                }

                .dx-datagrid-headers .dx-header-row {
                    background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                    color: white !important;
                    font-weight: 600;
                }

                .dx-datagrid-headers .dx-header-row > th {
                    padding: 12px 10px;
                    font-size: 0.9rem;
                    border-right: 1px solid rgba(255, 255, 255, 0.1);
                }

                .dx-datagrid .dx-data-row > td {
                    padding: 10px;
                    vertical-align: middle;
                    border-bottom: 1px solid #f0f0f0;
                }

                .dx-datagrid .dx-row-alt {
                    background-color: #f8f9fa;
                }

                .dx-datagrid .dx-row:hover {
                    background-color: #e9ecef;
                }

                .footer {
                    background: linear-gradient(to right, #ffffff, #f8f9fa);
                    padding: 1.5rem;
                    width: 100%;
                    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
                    margin-top: auto;
                }

                .footer-content {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 20px;
                    max-width: 1400px;
                    margin: 0 auto;
                    flex-wrap: wrap;
                }

                .footer-logo {
                    height: 50px;
                    width: auto;
                }

                .footer-text {
                    color: #0E3E65;
                    font-size: 0.95rem;
                    text-align: center;
                }

                /* Badge styles */
                .badge-warning {
                    background: linear-gradient(135deg, #ffc107, #e0a800);
                    color: #212529;
                }

                .badge-info {
                    background: linear-gradient(135deg, #17a2b8, #0d8a9e);
                    color: white;
                }

                .badge-secondary {
                    background: #6c757d;
                    color: white;
                }

                /* Loading state */
                .loading-spinner {
                    display: none;
                    text-align: center;
                    padding: 2rem;
                }

                @media (max-width: 768px) {
                    .card-body {
                        padding: 1.5rem;
                    }

                    .card-title {
                        font-size: 1.4rem;
                    }

                    .page-header .d-flex {
                        flex-direction: column;
                        align-items: flex-start !important;
                    }

                    .type-switcher {
                        width: 100%;
                        margin-top: 1rem;
                    }

                    .type-switcher .btn-group {
                        width: 100%;
                    }

                    .type-switcher .btn {
                        flex: 1;
                        text-align: center;
                    }

                    .stat-card .card-body {
                        flex-direction: column;
                        text-align: center;
                    }

                    .stat-icon {
                        margin-right: 0;
                        margin-bottom: 1rem;
                    }

                    .stat-number {
                        font-size: 2rem;
                    }

                    .device-distribution {
                        justify-content: center;
                    }

                    .footer-content {
                        gap: 10px;
                    }

                    .footer-logo {
                        height: 40px;
                    }
                }

                @media (max-width: 576px) {
                    .card-title {
                        font-size: 1.2rem;
                    }

                    .stat-number {
                        font-size: 1.75rem;
                    }

                    .dx-datagrid-headers .dx-header-row > th {
                        font-size: 0.8rem;
                        padding: 8px 6px;
                    }

                    .dx-datagrid .dx-data-row > td {
                        padding: 8px 6px;
                        font-size: 0.85rem;
                    }

                    .section-title {
                        font-size: 1rem;
                    }
                }

                /* Print styles */
                @media print {
                    .app-layout-container {
                        background: white !important;
                    }
                    
                    .stat-card {
                        box-shadow: none !important;
                        border: 1px solid #ddd !important;
                    }
                    
                    .footer {
                        position: fixed;
                        bottom: 0;
                        width: 100%;
                    }
                }
            </style>

            <script>
                $(document).ready(function() {
                    const handoverData = @json($handoverApplicants, JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

                    // Show loading state if data is empty
                    if (!handoverData || handoverData.length === 0) {
                        $('#dataGridContainer').html(`
                            <div class="text-center p-5">
                                <i class="fa fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No device handover records found</h5>
                                <p class="text-muted">Try switching between General and MKB views</p>
                            </div>
                        `);
                        return;
                    }

                    const dataGrid = $('#dataGridContainer').dxDataGrid({
                        dataSource: handoverData,
                        paging: {
                            pageSize: 10
                        },
                        pager: {
                            showPageSizeSelector: true,
                            allowedPageSizes: [10, 25, 50, 100],
                            showInfo: true,
                            showNavigationButtons: true
                        },
                        remoteOperations: false,
                        searchPanel: {
                            visible: true,
                            highlightCaseSensitive: true,
                            placeholder: 'Search by name, CNIC, phone...',
                            width: 250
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
                        columns: [{
                                caption: '#',
                                alignment: 'center',
                                width: 50,
                                allowFiltering: false,
                                allowSorting: false,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.rowIndex + 1).appendTo(container);
                                }
                            },
                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                width: 150,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'father_spouse_name',
                                caption: 'Father/Spouse',
                                alignment: 'center',
                                width: 150,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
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
                                width: 130,
                                cellTemplate: function(container, options) {
                                    // Format CNIC: 12345-1234567-1
                                    let cnic = options.value || '';
                                    if (cnic.length === 13) {
                                        cnic = cnic.substr(0, 5) + '-' + cnic.substr(5, 7) + '-' + cnic.substr(12);
                                    }
                                    $('<div>').text(cnic).css({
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
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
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
                                width: 120,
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
                                caption: 'Device Received',
                                alignment: 'center',
                                width: 150,
                                cellTemplate: function(container, options) {
                                    const deviceName = options.value || 'N/A';
                                    $('<div>')
                                        .html('<span class="badge badge-success">' + deviceName + '</span>')
                                        .appendTo(container);
                                }
                            },
                            {
                                dataField: 'device_received_date',
                                caption: 'Handover Date',
                                alignment: 'center',
                                width: 130,
                                dataType: 'date',
                                format: 'dd/MM/yyyy',
                                cellTemplate: function(container, options) {
                                    if (options.value) {
                                        const date = new Date(options.value);
                                        const formattedDate = date.toLocaleDateString('en-GB', {
                                            day: '2-digit',
                                            month: '2-digit',
                                            year: 'numeric'
                                        });
                                        $('<div>').text(formattedDate).appendTo(container);
                                    } else {
                                        $('<div>').text('N/A').css('color', '#6c757d').appendTo(container);
                                    }
                                }
                            },
                            {
                                dataField: 'verifier_name',
                                caption: 'Verified By',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            }
                        ],
                        headerFilter: {
                            visible: true,
                            allowSearch: true,
                            showRelevantValues: true
                        },
                        filterRow: {
                            visible: true,
                            applyFilter: 'auto'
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
                                    const worksheet = workbook.addWorksheet('Device Handover');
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
                                            }), 'Device_Handover_Report.xlsx');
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
                            // Style the header
                            $(e.element).find('.dx-datagrid-headers .dx-header-row')
                                .css('background', 'linear-gradient(to right, #4a7bcb, #2a498a)')
                                .css('color', 'white')
                                .css('font-weight', 'bold');
                                
                            // Add "No records" message if empty
                            const totalCount = e.component.totalCount();
                            if (totalCount === 0) {
                                $(e.element).find('.dx-datagrid-rowsview').html(`
                                    <div class="text-center p-5">
                                        <i class="fa fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No records available</h5>
                                    </div>
                                `);
                            }
                        }
                    }).dxDataGrid('instance');

                    // Refresh grid on window resize
                    $(window).resize(function() {
                        dataGrid.repaint();
                    });
                });
            </script>
        </body>
    @endsection
</x-app-layout>
