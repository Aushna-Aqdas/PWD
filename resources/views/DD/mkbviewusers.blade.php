<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('') }}</h2>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')
                    <head>
                        <meta charset="UTF-8" />
                        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <title>Deputy Director - MKB Applications</title>
                        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                        <link rel="stylesheet" href="/css/style1.css">
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                        <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                        <script>
                            window.dataLayer = window.dataLayer || [];
                            function gtag() { dataLayer.push(arguments); }
                            gtag('js', new Date());
                            gtag('config', 'G-MEJMNHHFKH');
                        </script>
                        <style>
                            /* Status badges */
                            .status-success {
                                background-color: #28a745;
                                color: white;
                                padding: 5px 12px;
                                border-radius: 6px;
                                font-size: 12px;
                                font-weight: 600;
                                display: inline-block;
                            }
                            .status-pending {
                                background-color: #ffc107;
                                color: #000;
                                padding: 5px 12px;
                                border-radius: 6px;
                                font-size: 12px;
                                font-weight: 600;
                                display: inline-block;
                            }

                            /* Layout */
                            .app-layout-container {
                                background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                                min-height: 100vh;
                                display: flex;
                                flex-direction: column;
                            }

                            .main-content {
                                padding: 30px 15px;
                                width: 100%;
                                flex-grow: 1;
                            }

                            /* Card styling */
                            .card {
                                background: linear-gradient(145deg, #ffffff, #f8fbff);
                                border-radius: 20px;
                                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                                width: 100%;
                                max-width: 1600px;
                                margin: 0 auto;
                                border: none;
                            }

                            .card-body {
                                padding: 35px;
                            }

                            .card-title {
                                color: #0E3E65;
                                font-size: 1.75rem;
                                font-weight: 600;
                                margin-bottom: 30px;
                                text-align: left;
                                border-bottom: 3px solid #4a7bcb;
                                padding-bottom: 15px;
                                display: inline-block;
                            }

                            /* Bulk action controls */
                            .bulk-actions-container {
                                background: linear-gradient(to right, #f0f4f8, #e6f0fa);
                                padding: 20px 25px;
                                border-radius: 12px;
                                margin-bottom: 30px;
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                                border: 1px solid #d1e0f0;
                            }

                            .bulk-actions-label {
                                font-size: 14px;
                                font-weight: 600;
                                color: #0E3E65;
                                margin-bottom: 12px;
                                display: block;
                            }

                            .bulk-controls-wrapper {
                                display: flex;
                                align-items: center;
                                gap: 15px;
                                flex-wrap: wrap;
                            }

                            .bulk-select {
                                flex: 1;
                                min-width: 250px;
                                max-width: 400px;
                                height: 45px;
                                padding: 0 15px;
                                border: 2px solid #d1e0f0;
                                border-radius: 8px;
                                background-color: #fff;
                                color: #495057;
                                font-size: 15px;
                                font-weight: 500;
                                transition: all 0.3s ease;
                                cursor: pointer;
                            }

                            .bulk-select:focus {
                                border-color: #4a7bcb;
                                outline: none;
                                box-shadow: 0 0 0 3px rgba(74, 123, 203, 0.1);
                            }

                            .bulk-select:hover {
                                border-color: #4a7bcb;
                            }

                            .bulk-btn {
                                height: 45px;
                                background: linear-gradient(to right, #4a7bcb, #2a498a);
                                color: white;
                                padding: 0 30px;
                                border: none;
                                border-radius: 8px;
                                font-weight: 600;
                                font-size: 15px;
                                cursor: pointer;
                                transition: all 0.3s ease;
                                box-shadow: 0 4px 12px rgba(74, 123, 203, 0.3);
                                white-space: nowrap;
                            }

                            .bulk-btn:hover:not(:disabled) {
                                background: linear-gradient(to right, #2a498a, #1a3461);
                                transform: translateY(-2px);
                                box-shadow: 0 6px 16px rgba(74, 123, 203, 0.4);
                            }

                            .bulk-btn:active:not(:disabled) {
                                transform: translateY(0);
                            }

                            .bulk-btn:disabled {
                                background: #9db4d0;
                                cursor: not-allowed;
                                box-shadow: none;
                            }

                            /* DataGrid container */
                            .dx-viewport.demo-container {
                                display: flex;
                                justify-content: center;
                                align-items: flex-start;
                            }

                            #dataGridContainer {
                                background: #fff;
                                border-radius: 12px;
                                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                                width: 100%;
                                overflow: hidden;
                                border: 1px solid #e6f0fa;
                            }

                            /* DataGrid headers */
                            .dx-datagrid-headers .dx-header-row {
                                background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                                color: white !important;
                                font-weight: 600 !important;
                                font-size: 14px !important;
                            }

                            .dx-datagrid-headers .dx-datagrid-table .dx-row > td {
                                border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
                                padding: 15px 10px !important;
                            }

                            /* DataGrid rows */
                            .dx-datagrid .dx-data-row td {
                                padding: 12px 10px !important;
                                vertical-align: middle !important;
                                overflow: visible !important;
                            }

                            .dx-datagrid-rowsview .dx-row {
                                min-height: 60px;
                            }

                            .dx-datagrid .dx-row-alt {
                                background-color: #f8fbff !important;
                            }

                            .dx-datagrid .dx-row:hover {
                                background-color: #e6f0fa !important;
                            }

                            .dx-datagrid .dx-selection.dx-row:not(.dx-row-focused) > td {
                                background-color: #d1e0f0 !important;
                            }

                            /* Individual assign controls */
                            .assign-controls-wrapper {
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                gap: 10px;
                                width: 100%;
                            }

                            .swoid-select {
                                flex: 1;
                                max-width: 180px;
                                padding: 8px 10px;
                                height: 38px;
                                border-radius: 6px;
                                border: 1px solid #d1e0f0;
                                background-color: #fff;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                                font-size: 13px;
                                transition: all 0.3s ease;
                            }

                            .swoid-select:focus {
                                border-color: #4a7bcb;
                                outline: none;
                                box-shadow: 0 0 0 2px rgba(74, 123, 203, 0.1);
                            }

                            .swoid-select option {
                                overflow: hidden;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                            }

                            .assign-btn {
                                height: 38px;
                                padding: 8px 18px;
                                background: linear-gradient(to right, #4a7bcb, #2a498a);
                                color: white;
                                border: none;
                                border-radius: 6px;
                                cursor: pointer;
                                font-size: 13px;
                                font-weight: 600;
                                flex-shrink: 0;
                                transition: all 0.3s ease;
                                box-shadow: 0 2px 6px rgba(74, 123, 203, 0.3);
                            }

                            .assign-btn:hover:not(:disabled) {
                                background: linear-gradient(to right, #2a498a, #1a3461);
                                transform: translateY(-1px);
                                box-shadow: 0 4px 8px rgba(74, 123, 203, 0.4);
                            }

                            .assign-btn:disabled {
                                background: #9db4d0;
                                cursor: not-allowed;
                                box-shadow: none;
                            }

                            /* Migrate button */
                            .migrate-btn {
                                padding: 8px 16px;
                                font-size: 13px;
                                font-weight: 600;
                                background: linear-gradient(to right, #4a7bcb, #2a498a);
                                border: none;
                                border-radius: 6px;
                                transition: all 0.3s ease;
                                box-shadow: 0 2px 6px rgba(74, 123, 203, 0.3);
                            }

                            .migrate-btn:hover {
                                background: linear-gradient(to right, #2a498a, #1a3461);
                                transform: translateY(-1px);
                                box-shadow: 0 4px 8px rgba(74, 123, 203, 0.4);
                            }

                            /* Modal styling */
                            .modal-header {
                                background: linear-gradient(to right, #4a7bcb, #2a498a);
                                color: white;
                                border-radius: 6px 6px 0 0;
                                padding: 20px 25px;
                            }

                            .modal-header .modal-title {
                                font-weight: 600;
                                font-size: 1.25rem;
                            }

                            .modal-header .close {
                                color: white;
                                opacity: 0.9;
                                text-shadow: none;
                            }

                            .modal-header .close:hover {
                                opacity: 1;
                            }

                            .modal-body {
                                padding: 30px 25px;
                            }

                            .modal-body .form-group label {
                                font-weight: 600;
                                color: #0E3E65;
                                margin-bottom: 10px;
                            }

                            .modal-body .form-control {
                                border: 2px solid #d1e0f0;
                                border-radius: 6px;
                                padding: 10px 15px;
                                font-size: 15px;
                                transition: all 0.3s ease;
                            }

                            .modal-body .form-control:focus {
                                border-color: #4a7bcb;
                                box-shadow: 0 0 0 3px rgba(74, 123, 203, 0.1);
                            }

                            .modal-footer {
                                border-top: 1px solid #e6f0fa;
                                padding: 20px 25px;
                            }

                            .modal-footer .btn-primary {
                                background: linear-gradient(to right, #4a7bcb, #2a498a);
                                border: none;
                                padding: 10px 25px;
                                font-weight: 600;
                                border-radius: 6px;
                                transition: all 0.3s ease;
                            }

                            .modal-footer .btn-primary:hover {
                                background: linear-gradient(to right, #2a498a, #1a3461);
                                transform: translateY(-1px);
                            }

                            /* Footer */
                            .footer {
                                background: linear-gradient(to right, #f0f4f8, #e6f0fa);
                                padding: 25px 20px;
                                text-align: center;
                                width: 100%;
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                gap: 20px;
                                direction: rtl;
                                margin-top: auto;
                                box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.08);
                                border-top: 2px solid #d1e0f0;
                            }

                            .footer img {
                                filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
                            }

                            .footer small {
                                color: #0E3E65;
                                font-weight: 600;
                                font-size: 14px;
                            }

                            /* Responsive adjustments */
                            @media (max-width: 768px) {
                                .card-body {
                                    padding: 20px;
                                }

                                .bulk-controls-wrapper {
                                    flex-direction: column;
                                    align-items: stretch;
                                }

                                .bulk-select,
                                .bulk-btn {
                                    width: 100%;
                                    max-width: none;
                                }

                                .assign-controls-wrapper {
                                    flex-direction: column;
                                    gap: 8px;
                                }

                                .swoid-select {
                                    max-width: none;
                                    width: 100%;
                                }
                            }

                            /* Search panel styling */
                            .dx-datagrid .dx-toolbar {
                                padding: 15px 10px;
                                background: #f8fbff;
                                border-bottom: 1px solid #e6f0fa;
                            }

                            /* Pager styling */
                            .dx-datagrid .dx-pager {
                                padding: 15px 10px;
                                background: #f8fbff;
                                border-top: 1px solid #e6f0fa;
                            }

                            /* Custom scrollbar for better UX */
                            .dx-scrollable-content::-webkit-scrollbar {
                                width: 8px;
                                height: 8px;
                            }

                            .dx-scrollable-content::-webkit-scrollbar-track {
                                background: #f1f1f1;
                            }

                            .dx-scrollable-content::-webkit-scrollbar-thumb {
                                background: #4a7bcb;
                                border-radius: 4px;
                            }

                            .dx-scrollable-content::-webkit-scrollbar-thumb:hover {
                                background: #2a498a;
                            }
                        </style>
                    </head>

                    <body>
                        <!-- Migrate Modal -->
                        <div class="modal fade" id="districtModal" tabindex="-1" role="dialog" aria-labelledby="districtModal" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Migrate Application</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="districtForm" action="{{ route('mkb.migrateApplicant') }}" method="POST">
                                            @csrf
                                            <input type="hidden" id="rowId" name="applicant_id">
                                            <div class="form-group">
                                                <label for="districtSelect">Select Destination District</label>
                                                <select class="form-control" id="districtSelect" name="migratedistrict" required>
                                                    <option value="">Choose a district...</option>
                                                    @foreach(\App\Models\Bdistrict::all() as $district)
                                                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Confirm Migration</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="app-layout-container d-flex flex-column min-vh-100">
                            <div class="main-content flex-grow-1">
                                <div class="row justify-content-center" style="margin: 0;">
                                    <div class="col-12" style="max-width: 1600px;">
                                        <div class="card">
                                            <div class="card-body">
                                                <h2 class="card-title">
                                                    <i class="fa fa-list-alt" style="margin-right: 10px;"></i>
                                                    MKB Applications in {{ $districtName }}
                                                    <span style="font-size: 1.5rem; color: #4a7bcb; margin-left: 15px;">({{ $totalCount }})</span>
                                                </h2>

                                                <!-- Bulk Assignment Section -->
                                                <div class="bulk-actions-container">
                                                    <label class="bulk-actions-label">
                                                        <i class="fa fa-users" style="margin-right: 8px;"></i>
                                                        Bulk Assignment
                                                    </label>
                                                    <div class="bulk-controls-wrapper">
                                                        <select id="selectedSWDSelect" class="bulk-select">
                                                            <option value="">Select SWD Officer...</option>
                                                            @foreach ($swds as $swd)
                                                                <option value="{{ $swd->id }}">{{ $swd->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button id="assignSelectedBtn" class="bulk-btn" disabled>
                                                            <i class="fa fa-check-circle" style="margin-right: 8px;"></i>
                                                            Assign Selected
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- DataGrid -->
                                                <div class="dx-viewport demo-container">
                                                    <div class="table-responsive p-0 m-0" id="dataGridContainer"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="footer">
                                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" />
                                <small><b>A Project of Government of Punjab</b></small>
                                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" />
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                const combinedData = @json($applications);
                                console.log('MKB Applications Data:', combinedData);

                                const dataGrid = $('#dataGridContainer').dxDataGrid({
                                    dataSource: combinedData,
                                    paging: { pageSize: 20 },
                                    pager: { 
                                        showPageSizeSelector: true, 
                                        allowedPageSizes: [10, 20, 50, 100],
                                        showInfo: true,
                                        showNavigationButtons: true
                                    },
                                    remoteOperations: false,
                                    searchPanel: { 
                                        visible: true, 
                                        width: 300,
                                        placeholder: 'Search...'
                                    },
                                    groupPanel: { visible: false },
                                    grouping: { autoExpandAll: false },
                                    allowColumnReordering: true,
                                    rowAlternationEnabled: true,
                                    showBorders: true,
                                    selection: { 
                                        mode: 'multiple', 
                                        showCheckBoxesMode: 'always' 
                                    },
                                    hoverStateEnabled: true,
                                    columnAutoWidth: true,
                                    columns: [{
                                        caption: '#',
                                        alignment: 'center',
                                        width: 50,
                                        cellTemplate: function(container, options) {
                                            const pageIndex = dataGrid.pageIndex();
                                            const pageSize = dataGrid.pageSize();
                                            const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                            $('<div>')
                                                .text(rowIndex)
                                                .css({ 
                                                    fontWeight: '600',
                                                    color: '#495057'
                                                })
                                                .appendTo(container);
                                        }
                                    }, {
                                        dataField: 'name',
                                        caption: 'Name',
                                        alignment: 'left',
                                        width: 140,
                                        cellTemplate: function(container, options) {
                                            $('<div>')
                                                .text(options.value || 'N/A')
                                                .css({ 
                                                    whiteSpace: 'normal', 
                                                    overflow: 'visible', 
                                                    textOverflow: 'unset',
                                                    fontWeight: '600',
                                                    color: '#0E3E65'
                                                })
                                                .appendTo(container);
                                        }
                                    }, {
                                        dataField: 'cnic',
                                        caption: 'CNIC',
                                        alignment: 'center',
                                        width: 140,
                                        cellTemplate: function(container, options) {
                                            $('<div>')
                                                .text(options.value || 'N/A')
                                                .css({ 
                                                    whiteSpace: 'normal', 
                                                    overflow: 'visible', 
                                                    textOverflow: 'unset',
                                                    fontFamily: 'monospace',
                                                    fontSize: '13px',
                                                    color: '#495057'
                                                })
                                                .appendTo(container);
                                        }
                                    }, {
                                        dataField: 'phone',
                                        caption: 'Phone',
                                        alignment: 'center',
                                        width: 120,
                                        cellTemplate: function(container, options) {
                                            $('<div>')
                                                .text(options.value || 'N/A')
                                                .css({ 
                                                    whiteSpace: 'normal', 
                                                    overflow: 'visible', 
                                                    textOverflow: 'unset',
                                                    fontFamily: 'monospace',
                                                    fontSize: '13px',
                                                    color: '#495057'
                                                })
                                                .appendTo(container);
                                        }
                                    }, {
                                        dataField: 'districtName',
                                        caption: 'District',
                                        alignment: 'center',
                                        width: 110,
                                        cellTemplate: function(container, options) {
                                            $('<div>')
                                                .text(options.value || 'N/A')
                                                .css({ 
                                                    whiteSpace: 'normal', 
                                                    overflow: 'visible', 
                                                    textOverflow: 'unset',
                                                    color: '#495057'
                                                })
                                                .appendTo(container);
                                        }
                                    }, {
                                        dataField: 'tehsilName',
                                        caption: 'Tehsil',
                                        alignment: 'center',
                                        width: 110,
                                        cellTemplate: function(container, options) {
                                            $('<div>')
                                                .text(options.value || 'N/A')
                                                .css({ 
                                                    whiteSpace: 'normal', 
                                                    overflow: 'visible', 
                                                    textOverflow: 'unset',
                                                    color: '#495057'
                                                })
                                                .appendTo(container);
                                        }
                                    }, {
                                        caption: 'Assign Task To',
                                        alignment: 'center',
                                        width: 280,
                                        cellTemplate: function(container, options) {
                                            const itemId = options.data.applicant_id;
                                            const swoid = options.data.swoid;

                                            const wrapper = $('<div>').addClass('assign-controls-wrapper');
                                            
                                            const select = $('<select>')
                                                .addClass('swoid-select form-control');
                                                
                                            select.append($('<option>').val('').text('Select SWO...'));
                                            
                                            @foreach ($swds as $swd)
                                                select.append($('<option>')
                                                    .val('{{ $swd->id }}')
                                                    .text('{{ $swd->name }}')
                                                    .prop('selected', swoid == {{ $swd->id }})
                                                    .attr('title', '{{ $swd->name }}')
                                                );
                                            @endforeach

                                            const button = $('<button>')
                                                .addClass('assign-btn')
                                                .html('<i class="fa fa-check" style="margin-right: 5px;"></i>Assign')
                                                .on('click', function() {
                                                    const selectedSWD = select.val();
                                                    if (!selectedSWD) {
                                                        alert('Please select a Social Welfare Officer before assigning.');
                                                        return;
                                                    }

                                                    if (confirm('Are you sure you want to assign this applicant to the selected Social Welfare Officer?')) {
                                                        $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin" style="margin-right: 5px;"></i>Assigning...');
                                                        
                                                        $.ajax({
                                                            url: "{{ route('mkb.saveSWD') }}",
                                                            method: 'POST',
                                                            data: {
                                                                _token: "{{ csrf_token() }}",
                                                                swd_id: selectedSWD,
                                                                id: itemId
                                                            },
                                                            success: function(response) {
                                                                if (response.success) {
                                                                    alert('Social Welfare Officer assigned successfully!');
                                                                    location.reload();
                                                                } else {
                                                                    alert('Failed to assign Social Welfare Officer: ' + (response.message || 'Unknown error'));
                                                                }
                                                            },
                                                            error: function(xhr, status, error) {
                                                                console.log('Error:', error);
                                                                alert('An error occurred while assigning the Social Welfare Officer.');
                                                            },
                                                            complete: function() {
                                                                $(button).prop('disabled', false).html('<i class="fa fa-check" style="margin-right: 5px;"></i>Assign');
                                                            }
                                                        });
                                                    }
                                                });

                                            wrapper.append(select).append(button);
                                            container.append(wrapper);
                                        }
                                    }, {
                                        caption: 'Action',
                                        alignment: 'center',
                                        width: 100,
                                        cellTemplate: function(container, options) {
                                            var button = $('<button>')
                                                .addClass('btn btn-primary btn-sm migrate-btn')
                                                .html('<i class="fa fa-exchange" style="margin-right: 5px;"></i>Migrate')
                                                .on('click', function() {
                                                    var rowId = options.data.applicant_id;
                                                    document.getElementById('rowId').value = rowId;
                                                    $('#districtModal').modal('show');
                                                });
                                                
                                            container.append(button);
                                        }
                                    }],
                                    headerFilter: { 
                                        visible: true, 
                                        allowSearch: true, 
                                        showRelevantValues: true 
                                    },
                                    filterRow: { visible: true },
                                    onContentReady: function(e) {
                                        // Additional customization if needed
                                    },
                                    export: { enabled: false },
                                    height: 'auto'
                                }).dxDataGrid('instance');

                                // Bulk assign functionality
                                $('#assignSelectedBtn').on('click', function() {
                                    const selectedSWD = $('#selectedSWDSelect').val();
                                    const selectedRows = dataGrid.getSelectedRowsData();

                                    if (!selectedSWD) {
                                        alert('Please select a Social Welfare Officer.');
                                        return;
                                    }

                                    if (selectedRows.length === 0) {
                                        alert('Please select at least one applicant from the table.');
                                        return;
                                    }

                                    const selectedIds = selectedRows.map(row => row.applicant_id);

                                    if (confirm(`Are you sure you want to assign ${selectedIds.length} selected applicant(s) to the selected Social Welfare Officer?`)) {
                                        $('#assignSelectedBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin" style="margin-right: 8px;"></i>Assigning...');

                                        $.ajax({
                                            url: "{{ route('mkb.saveSWD') }}",
                                            method: 'POST',
                                            data: {
                                                _token: "{{ csrf_token() }}",
                                                swd_id: selectedSWD,
                                                ids: selectedIds,
                                                bulk: true
                                            },
                                            success: function(response) {
                                                if (response.success) {
                                                    alert(`Successfully assigned ${response.updated_count} applicant(s) to Social Welfare Officer!`);
                                                    location.reload();
                                                } else {
                                                    alert('Failed to assign applicants: ' + (response.message || 'Unknown error'));
                                                }
                                            },
                                            error: function(xhr, status, error) {
                                                console.log('Error:', error);
                                                alert('An error occurred while assigning applicants.');
                                            },
                                            complete: function() {
                                                $('#assignSelectedBtn').prop('disabled', false).html('<i class="fa fa-check-circle" style="margin-right: 8px;"></i>Assign Selected');
                                            }
                                        });
                                    }
                                });

                                // Update bulk button state based on selections
                                function updateBulkButtonState() {
                                    const hasSelectedRows = dataGrid.getSelectedRowsData().length > 0;
                                    const hasSWDSelection = $('#selectedSWDSelect').val() !== '';
                                    $('#assignSelectedBtn').prop('disabled', !hasSelectedRows || !hasSWDSelection);
                                }

                                $('#selectedSWDSelect').on('change', updateBulkButtonState);
                                dataGrid.on('selectionChanged', updateBulkButtonState);
                            });
                        </script>
                    </body>
                @endsection
            </div>
        </div>
    </div>
</x-app-layout>