<x-assigned-app-layout>
    <x-slot name="header"></x-slot>
    <x-slot name="head">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Deputy Director</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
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
    </x-slot>

    <div class="assigned-applicants-shell">
        <main class="assigned-applicants-page">
            <section class="assigned-applicants-card card">
                <div class="card-body">
                    <div class="page-heading">
                        <div>
                            <p class="page-kicker">Deputy Director Dashboard</p>
                            <h2 class="page-title">
                                Total Assigned Applications in {{ $ddDistrict }}: {{ $totalCount }}
                                @if(($type ?? request('type')) === 'mkb')
                                    <span class="badge badge-info ml-2">MKB</span>
                                @endif
                            </h2>
                        </div>
                    </div>

                    <div class="toolbar">
                        <div class="toolbar-group toolbar-group-assign">
                            <select id="selectedSWDSelect" class="form-control bulk-select">
                                <option value="">Select SWD Officer</option>
                                @foreach ($swds as $swd)
                                    <option value="{{ $swd->id }}">{{ $swd->name }}</option>
                                @endforeach
                            </select>
                            <button id="assignSelectedBtn" class="btn bulk-btn">
                                Reassign Selected
                            </button>
                        </div>

                        <div class="toolbar-group toolbar-group-filters">
                            <a href="{{ route('assigned.applicants', ['type' => 'general']) }}"
                               class="btn filter-btn {{ ($type ?? '') !== 'mkb' ? 'btn-primary' : 'btn-outline-primary' }}">
                                General Cases
                            </a>
                            <a href="{{ route('assigned.applicants', ['type' => 'mkb']) }}"
                               class="btn filter-btn {{ ($type ?? '') === 'mkb' ? 'btn-primary' : 'btn-outline-primary' }}">
                                MKB Cases
                            </a>
                        </div>

                        <div class="toolbar-group toolbar-group-export">
                            <button type="button" id="exportExcelBtn" class="btn export-btn">
                                <i class="fa fa-file-excel mr-2"></i>Export Excel
                            </button>
                        </div>
                    </div>

                    <div class="datagrid-panel">
                        <div id="dataGridContainer"></div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="assigned-applicants-footer box">
            <img class="footer-logo footer-logo-pitb" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB" />
            <small><b>A Project of Government of Punjab</b></small>
            <img class="footer-logo footer-logo-swd" src="{!! asset('images/images/swd.png') !!}" alt="SWD" />
        </footer>

        <style>
            .assigned-applicants-shell {
                background: #f3f6fb;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                width: 100%;
                overflow-x: hidden;
            }

            .assigned-applicants-page {
                flex: 1 0 auto;
                width: 100%;
                margin: 0;
                padding: 0;
                overflow-x: hidden;
            }

            .assigned-applicants-card {
                width: 100%;
                max-width: 100%;
                margin: 0;
                border: 1px solid #dfe7f1;
                border-radius: 10px;
                box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            }

            .assigned-applicants-card .card-body {
                padding: 22px;
                overflow-x: hidden;
            }

            .page-heading {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 16px;
                margin-bottom: 18px;
            }

            .page-kicker {
                margin-bottom: 4px;
                color: #64748b;
                font-size: 0.82rem;
                font-weight: 700;
                letter-spacing: 0;
                text-transform: uppercase;
            }

            .page-title {
                margin: 0;
                color: #0f3458;
                font-size: 1.45rem;
                font-weight: 700;
                line-height: 1.35;
            }

            .toolbar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 14px;
                margin-bottom: 16px;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
            }

            .toolbar-group {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 10px;
            }

            .toolbar-group-assign {
                flex: 1 1 380px;
            }

            .toolbar-group-filters,
            .toolbar-group-export {
                flex: 0 1 auto;
            }

            .bulk-select,
            .swoid-select {
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                color: #334155;
                font-size: 0.94rem;
            }

            .bulk-select {
                width: min(100%, 320px);
                height: 40px;
            }

            .bulk-select:focus,
            .swoid-select:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 0.15rem rgba(37, 99, 235, 0.18);
            }

            .bulk-btn,
            .export-btn,
            .filter-btn {
                min-height: 40px;
                border-radius: 6px;
                font-size: 0.92rem;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                white-space: nowrap;
                box-shadow: none;
            }

            .bulk-btn,
            .export-btn {
                color: #fff;
                border: 0;
                padding: 0 18px;
            }

            .bulk-btn {
                background: #2563eb;
            }

            .export-btn {
                background: #15803d;
                text-decoration: none;
            }

            .bulk-btn:hover,
            .bulk-btn:focus {
                background: #1d4ed8;
                color: #fff;
            }

            .export-btn:hover,
            .export-btn:focus {
                background: #166534;
                color: #fff;
                text-decoration: none;
            }

            .bulk-btn:disabled {
                background: #94a3b8;
                cursor: not-allowed;
            }

            .filter-btn {
                padding: 0 14px;
            }

            /* ===== DATAGRID PANEL - IMPROVED SCROLLING ===== */
            .datagrid-panel {
                width: 100%;
                max-width: 100%;
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                overflow-x: auto;
                overflow-y: visible;
                -webkit-overflow-scrolling: touch;
                position: relative;
            }

            /* Custom scrollbar styling */
            .datagrid-panel::-webkit-scrollbar {
                height: 10px;
                width: 10px;
            }

            .datagrid-panel::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 5px;
            }

            .datagrid-panel::-webkit-scrollbar-thumb {
                background: #c1c7cd;
                border-radius: 5px;
                transition: background 0.3s ease;
            }

            .datagrid-panel::-webkit-scrollbar-thumb:hover {
                background: #a0a8b0;
            }

            /* Firefox scrollbar */
            .datagrid-panel {
                scrollbar-width: thin;
                scrollbar-color: #c1c7cd #f1f1f1;
            }

            #dataGridContainer {
                width: 100%;
                min-width: 0;
                position: relative;
            }

            /* Grid minimum width - ensures all columns are visible when scrolling */
            .datagrid-panel .dx-datagrid {
                min-width: 1450px;
                max-width: 100%;
                border-radius: 8px;
            }

            /* Ensure grid content doesn't break layout */
            .datagrid-panel .dx-datagrid .dx-row > td {
                vertical-align: middle;
                white-space: normal;
                word-wrap: break-word;
            }

            /* Header styling */
            .dx-datagrid-headers .dx-header-row {
                background: #0f4f86;
                color: #fff;
                font-weight: 700;
            }

            .dx-datagrid .dx-data-row td {
                padding: 8px 10px;
            }

            /* Button styling inside grid */
            .datagrid-panel .dx-datagrid .btn {
                min-width: 0;
                min-height: 34px;
                margin: 0;
                padding: 0 10px;
                border-radius: 6px;
                box-shadow: none;
                font-size: 0.78rem;
                font-weight: 700;
                letter-spacing: 0;
                line-height: 1;
                white-space: nowrap;
            }

            .datagrid-panel .dx-datagrid .btn-danger {
                width: 78px;
            }

            .swoid-select {
                width: 180px;
                height: 40px;
                padding: 8px;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* Footer styling */
            .assigned-applicants-footer {
                flex-shrink: 0;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 18px;
                padding: 14px 18px;
                background: #fff;
                border-top: 1px solid #dfe7f1;
                color: #334155;
                box-shadow: 0 -6px 18px rgba(15, 23, 42, 0.05);
            }

            .assigned-applicants-footer small {
                display: block;
                margin: 0;
                text-align: center;
            }

            .footer-logo {
                object-fit: contain;
                flex: 0 0 auto;
            }

            .footer-logo-pitb {
                width: 50px;
            }

            .footer-logo-swd {
                width: 60px;
            }

            /* ===== RESPONSIVE STYLES ===== */
            @media (max-width: 1200px) {
                .datagrid-panel .dx-datagrid {
                    min-width: 1300px;
                }
            }

            @media (max-width: 991.98px) {
                .assigned-applicants-page {
                    width: 100%;
                }

                .assigned-applicants-card .card-body {
                    padding: 18px;
                }

                .toolbar {
                    align-items: stretch;
                }

                .toolbar-group,
                .toolbar-group-assign,
                .toolbar-group-filters,
                .toolbar-group-export {
                    width: 100%;
                    flex: 1 1 100%;
                }

                .toolbar-group-export {
                    justify-content: flex-start;
                }

                .datagrid-panel .dx-datagrid {
                    min-width: 1100px;
                }
            }

            @media (max-width: 768px) {
                .datagrid-panel .dx-datagrid {
                    min-width: 900px;
                }
            }

            @media (max-width: 575.98px) {
                .assigned-applicants-page {
                    width: 100%;
                }

                .assigned-applicants-card {
                    border-radius: 8px;
                }

                .assigned-applicants-card .card-body {
                    padding: 14px;
                }

                .page-title {
                    font-size: 1.15rem;
                }

                .bulk-select,
                .bulk-btn,
                .export-btn,
                .filter-btn {
                    width: 100%;
                }

                .assigned-applicants-footer {
                    flex-wrap: wrap;
                    gap: 10px;
                }

                .datagrid-panel .dx-datagrid {
                    min-width: 750px;
                }

                .swoid-select {
                    width: 120px;
                }
            }
        </style>

        <x-slot name="scripts">
            <script>
                $(document).ready(function() {
                    const assignedApplicants = @json($assignedApplicants);
                    console.log('Assigned Applicants Data:', assignedApplicants);
                    const exportFileName = 'Assigned_Applicants_{{ $type ?? request('type', 'general') }}.xlsx';

                    const dataGrid = $('#dataGridContainer').dxDataGrid({
                        dataSource: assignedApplicants,
                        paging: { pageSize: 10 },
                        pager: { showPageSizeSelector: true, allowedPageSizes: [10, 25, 50, 100] },
                        remoteOperations: false,
                        searchPanel: { visible: true, highlightCaseSensitive: true },
                        groupPanel: { visible: false },
                        grouping: { autoExpandAll: false },
                        allowColumnReordering: true,
                        rowAlternationEnabled: true,
                        showBorders: true,
                        selection: { mode: 'multiple', showCheckBoxesMode: 'always' },
                        columnAutoWidth: false,
                        width: '100%',
                        scrolling: {
                            mode: 'horizontal',
                            showScrollbar: true,
                            useNative: true,
                            scrollByContent: true,
                            scrollByThumb: true
                        },
                        columns: [{
                            caption: '#',
                            alignment: 'center',
                            width: 30,
                            cellTemplate: function(container, options) {
                                const pageIndex = dataGrid.pageIndex();
                                const pageSize = dataGrid.pageSize();
                                const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                $('<div>').text(rowIndex).appendTo(container);
                            }
                        }, {
                            dataField: 'name',
                            caption: 'Name',
                            alignment: 'center',
                            width: 100,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'cnic',
                            caption: 'CNIC',
                            alignment: 'center',
                            width: 120,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'phone',
                            caption: 'Phone',
                            alignment: 'center',
                            width: 100,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'verifier_name',
                            caption: 'Verifier',
                            alignment: 'center',
                            width: 140,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || 'Unassigned').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'district_name',
                            caption: 'District',
                            alignment: 'center',
                            width: 100,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'tehsil_name',
                            caption: 'Tehsil',
                            alignment: 'center',
                            width: 100,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'device_name',
                            caption: 'Device',
                            alignment: 'center',
                            width: 130,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || 'N/A').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'permanent_address',
                            caption: 'Address',
                            alignment: 'center',
                            width: 160,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({ 
                                    whiteSpace: 'normal', 
                                    overflow: 'visible', 
                                    textOverflow: 'unset' 
                                }).appendTo(container);
                            }
                        }, {
                            dataField: 'verification_status',
                            caption: 'Verification Status',
                            alignment: 'center',
                            width: 150,
                            cellTemplate: function(container, options) {
                                const status = options.value;
                                const verificationDate = options.data.verification_date;
                                
                                if (!status) {
                                    $('<span>')
                                        .addClass('badge badge-secondary')
                                        .css({ fontSize: '12px', padding: '5px 10px', borderRadius: '20px' })
                                        .text('Pending')
                                        .appendTo(container);
                                } else {
                                    $('<span>')
                                        .addClass(`badge badge-status-${status.replace(/\s+/g, '-').toLowerCase()}`)
                                        .css({ 
                                            fontSize: '12px', 
                                            padding: '5px 10px', 
                                            borderRadius: '20px',
                                            backgroundColor: status === 'Verified' ? '#28a745' : 
                                                         status === 'Rejected' ? '#dc3545' : 
                                                         status === 'Pending' ? '#ffc107' : '#6c757d'
                                        })
                                        .text(status)
                                        .attr('title', verificationDate ? `Verified: ${new Date(verificationDate).toLocaleString()}` : '')
                                        .appendTo(container);
                                }
                            }
                        }, {
                            caption: 'Re-Assign Task To',
                            alignment: 'center',
                            width: 260,
                            cellTemplate: function(container, options) {
                                const itemId = options.data.applicant_id;
                                const swoid = options.data.swoid;

                                const wrapper = $('<div>').css({ 
                                    display: 'flex', 
                                    alignItems: 'center', 
                                    justifyContent: 'center', 
                                    gap: '8px', 
                                    width: '100%' 
                                });
                                
                                const select = $('<select>')
                                    .addClass('swoid-select')
                                    .css({ 
                                        padding: '8px', 
                                        height: '40px', 
                                        borderRadius: '5px', 
                                        border: '1px solid #ccc',
                                        maxWidth: '180px',
                                        width: '60%',
                                        overflow: 'hidden',
                                        textOverflow: 'ellipsis',
                                        whiteSpace: 'nowrap'
                                    });
                                
                                select.append($('<option>').val('').text('Select SWD Officer'));
                                @foreach ($swds as $swd)
                                    select.append($('<option>')
                                        .val('{{ $swd->id }}')
                                        .text('{{ $swd->name }}')
                                        .prop('selected', swoid === {{ $swd->id }})
                                        .attr('title', '{{ $swd->name }}')
                                    );
                                @endforeach

                                const button = $('<button>')
                                    .text('Assign')
                                    .css({ 
                                        height: '40px', 
                                        padding: '8px 12px', 
                                        backgroundColor: '#007bff', 
                                        color: 'white', 
                                        border: 'none', 
                                        borderRadius: '5px', 
                                        cursor: 'pointer', 
                                        flexShrink: '0',
                                        fontSize: '12px'
                                    })
                                    .on('click', function() {
                                        const selectedSWD = select.val();
                                        if (!selectedSWD) {
                                            alert('Please select an SWD Officer before assigning.');
                                            return;
                                        }

                                        $.ajax({
                                            url: "{{ route('saveSWD') }}",
                                            method: 'POST',
                                            data: {
                                                _token: "{{ csrf_token() }}",
                                                swd_id: selectedSWD,
                                                id: itemId,
                                                type: "{{ $type ?? request('type', 'general') }}"
                                            },
                                            success: function(response) {
                                                if (response.success) {
                                                    alert('SWD assigned successfully!');
                                                    location.reload();
                                                } else {
                                                    alert('Failed to assign SWD.');
                                                }
                                            },
                                            error: function(xhr, status, error) {
                                                console.log('Error:', error);
                                                alert('An error occurred while assigning the SWD.');
                                            }
                                        });
                                    });

                                wrapper.append(select).append(button);
                                container.append(wrapper);
                            }
                        }, {
                            caption: 'Action',
                            alignment: 'center',
                            width: 110,
                            cellTemplate: function(container, options) {
                                var button = $('<button class="btn btn-danger">')
                                    .text('Revert')
                                    .css({
                                        minHeight: '34px',
                                        padding: '0 10px'
                                    })
                                    .appendTo(container);
                                
                                button.on('click', function() {
                                    if (confirm('Are you sure you want to revert this assignment?')) {
                                        $.ajax({
                                            url: "{{ route('revertSWD') }}",
                                            method: 'POST',
                                            data: {
                                                _token: "{{ csrf_token() }}",
                                                applicant_id: options.data.applicant_id,
                                                type: "{{ $type ?? request('type', 'general') }}"
                                            },
                                            success: function(response) {
                                                if (response.success) {
                                                    alert('Assignment reverted successfully!');
                                                    location.reload();
                                                } else {
                                                    alert('Failed to revert assignment.');
                                                }
                                            },
                                            error: function(xhr, status, error) {
                                                console.log('Error:', error);
                                                alert('An error occurred while reverting the assignment.');
                                            }
                                        });
                                    }
                                });
                            }
                        }],
                        headerFilter: { visible: true, allowSearch: true, showRelevantValues: true },
                        onContentReady: function(e) {
                            // Ensure the grid is properly rendered
                            $(e.element).find('.dx-datagrid-headers .dx-header-row').css('background-color', '#F0F8FF');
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
                                    const worksheet = workbook.addWorksheet('Assigned Applicants');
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
                                            saveAs(new Blob([buffer], { type: 'application/octet-stream' }), exportFileName);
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
                        }
                    }).dxDataGrid('instance');

                    $('#exportExcelBtn').on('click', function() {
                        if (dataGrid) {
                            dataGrid.exportToExcel(false);
                        }
                    });

                    // Fix: Ensure horizontal scrolling works properly after render
                    setTimeout(function() {
                        if (dataGrid) {
                            dataGrid.repaint();
                            // Scroll to the rightmost position if needed
                            const container = document.querySelector('.datagrid-panel');
                            if (container) {
                                container.scrollLeft = 0;
                            }
                        }
                    }, 200);

                    // ===== BULK ASSIGN FUNCTIONALITY =====
                    $('#assignSelectedBtn').on('click', function() {
                        const selectedSWD = $('#selectedSWDSelect').val();
                        const selectedRows = dataGrid.getSelectedRowsData();

                        if (!selectedSWD) {
                            alert('Please select an SWD Officer.');
                            return;
                        }

                        if (selectedRows.length === 0) {
                            alert('Please select at least one applicant.');
                            return;
                        }

                        const selectedIds = selectedRows.map(row => row.applicant_id);

                        if (confirm(`Are you sure you want to reassign ${selectedIds.length} selected applicants to the selected SWO?`)) {
                            $('#assignSelectedBtn').prop('disabled', true).text('Reassigning...');

                            $.ajax({
                                url: "{{ route('saveSWD') }}",
                                method: 'POST',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    swd_id: selectedSWD,
                                    ids: selectedIds,
                                    bulk: true,
                                    type: "{{ $type ?? request('type', 'general') }}"
                                },
                                success: function(response) {
                                    if (response.success) {
                                        alert(`Successfully reassigned ${response.updated_count} applicants to SWO!`);
                                        location.reload();
                                    } else {
                                        alert('Failed to reassign applicants.');
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.log('Error:', error);
                                    alert('An error occurred while reassigning applicants.');
                                },
                                complete: function() {
                                    $('#assignSelectedBtn').prop('disabled', false).text('Reassign Selected');
                                }
                            });
                        }
                    });

                    // ===== KEYBOARD SHORTCUT FOR BULK ASSIGN =====
                    $(document).on('keydown', function(e) {
                        if (e.ctrlKey && e.key === 'Enter') {
                            $('#assignSelectedBtn').click();
                        }
                    });
                });
            </script>
        </x-slot>
    </div>
</x-assigned-app-layout>
