<x-assigned-app-layout>
    <x-slot name="header"></x-slot>
    <x-slot name="head">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Deputy Director</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', 'G-MEJMNHHFKH');
        </script>
    </x-slot>

    <div class="verified-user-shell">
        <main class="verified-user-page">
            <section class="verified-user-card card">
                <div class="card-body verified-user-card-body">
                    <div class="page-heading">
                        <div>
                            <p class="page-kicker">Deputy Director Dashboard</p>
                            <h2 class="page-title">
                                Verified Users in {{ $ddDistrict }}: {{ $totalApplicants }}
                                @if(($type ?? request('type')) === 'mkb')
                                    <span class="badge badge-info ml-2">MKB</span>
                                @endif
                            </h2>
                        </div>
                    </div>

                    <div class="toolbar">
                        <div class="toolbar-group toolbar-group-actions">
                            <button id="bulkAcceptBtn" class="btn action-btn action-btn-accept">Accept Selected</button>
                            <button id="bulkRejectBtn" class="btn action-btn action-btn-reject">Reject Selected</button>
                        </div>

                        <div class="toolbar-group toolbar-group-filters">
                            <a href="{{ route('verified_User', ['type' => 'general']) }}"
                               class="btn filter-btn {{ ($type ?? '') !== 'mkb' ? 'btn-primary' : 'btn-outline-primary' }}">
                                General Cases
                            </a>
                            <a href="{{ route('verified_User', ['type' => 'mkb']) }}"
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

                    @if (session('message'))
                        <div class="alert alert-success verified-alert">
                            {{ session('message') }}
                        </div>
                    @endif

                    <div class="datagrid-panel">
                        <div id="dataGridContainer"></div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="verified-user-footer box">
            <img class="footer-logo footer-logo-pitb" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB" />
            <small><b>A Project of Government of Punjab</b></small>
            <img class="footer-logo footer-logo-swd" src="{!! asset('images/images/swd.png') !!}" alt="SWD" />
        </footer>
    </div>

    <style>
        .verified-user-shell {
            background: #f3f6fb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            width: 100%;
            overflow-x: hidden;
        }

        .verified-user-page {
            flex: 1 0 auto;
            width: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .verified-user-card {
            width: 100%;
            max-width: 100%;
            margin: 0;
            border: 1px solid #dfe7f1;
            border-radius: 10px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        .verified-user-card-body {
            padding: 22px;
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

        .toolbar-group-actions {
            flex: 1 1 360px;
        }

        .toolbar-group-filters {
            flex: 0 1 auto;
        }

        .toolbar-group-export {
            flex: 0 1 auto;
        }

        .action-btn,
        .filter-btn,
        .export-btn {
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

        .action-btn {
            color: #fff;
            border: 0;
            padding: 0 18px;
        }

        .action-btn-accept {
            background: #2563eb;
        }

        .action-btn-reject {
            background: #dc2626;
        }

        .action-btn-accept:hover,
        .action-btn-accept:focus {
            background: #1d4ed8;
            color: #fff;
        }

        .action-btn-reject:hover,
        .action-btn-reject:focus {
            background: #b91c1c;
            color: #fff;
        }

        .filter-btn {
            padding: 0 14px;
        }

        .export-btn {
            background: #15803d;
            color: #fff;
            border: 0;
            padding: 0 18px;
            text-decoration: none;
        }

        .export-btn:hover,
        .export-btn:focus {
            background: #166534;
            color: #fff;
            text-decoration: none;
        }

        .verified-alert {
            border-radius: 8px;
            margin-bottom: 16px;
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
            min-width: 1480px;
            max-width: 100%;
            border-radius: 8px;
        }

        /* Ensure grid content doesn't break layout */
        .datagrid-panel .dx-datagrid .dx-row > td {
            vertical-align: middle;
            white-space: normal;
            word-wrap: break-word;
        }

        /* Header styling - FIXED to ensure visibility */
        .dx-datagrid-headers .dx-header-row {
            background: #0f4f86 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }

        .dx-datagrid-headers .dx-header-row td {
            background: #0f4f86 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            border-bottom: 2px solid #0a3a63 !important;
            padding: 10px 12px !important;
            font-size: 0.85rem !important;
        }

        .dx-datagrid-headers .dx-header-row .dx-datagrid-text-content {
            color: #ffffff !important;
            font-weight: 700 !important;
        }

        /* Header hover effect */
        .dx-datagrid-headers .dx-header-row td:hover {
            background: #1a5f9e !important;
        }

        .dx-datagrid .dx-data-row td {
            padding: 8px 10px;
        }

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

        .verified-user-footer {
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

        .verified-user-footer small {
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
                min-width: 1350px;
            }
        }

        @media (max-width: 991.98px) {
            .verified-user-card-body {
                padding: 18px;
            }

            .toolbar {
                align-items: stretch;
            }

            .toolbar-group,
            .toolbar-group-actions,
            .toolbar-group-filters,
            .toolbar-group-export {
                width: 100%;
                flex: 1 1 100%;
            }

            .datagrid-panel .dx-datagrid {
                min-width: 1200px;
            }
        }

        @media (max-width: 768px) {
            .datagrid-panel .dx-datagrid {
                min-width: 1050px;
            }
        }

        @media (max-width: 575.98px) {
            .verified-user-card-body {
                padding: 14px;
            }

            .page-title {
                font-size: 1.15rem;
            }

            .action-btn,
            .filter-btn,
            .export-btn {
                width: 100%;
            }

            .verified-user-footer {
                flex-wrap: wrap;
                gap: 10px;
            }

            .datagrid-panel .dx-datagrid {
                min-width: 920px;
            }
        }
    </style>

    <x-slot name="scripts">
        <script>
            $(document).ready(function() {
                const combinedData = @json($combined);
                const ddType = @json($type ?? request('type', 'general'));
                const baseActionUrl = "{{ route('applicant.action', ':id') }}";
                const baseBulkActionUrl = "{{ route('applicant.bulk.action') }}";
                const mkbActionUrl = "{{ route('applicant.mkb.action') }}";
                const exportFileName = 'Verified_Users_{{ $type ?? request('type', 'general') }}.xlsx';

                const allowedStatuses = ['Data verified', 'In process'];

                const dataGrid = $('#dataGridContainer').dxDataGrid({
                    dataSource: combinedData,
                    paging: { pageSize: 10 },
                    pager: {
                        showPageSizeSelector: true,
                        allowedPageSizes: [10, 25, 50, 100]
                    },
                    remoteOperations: false,
                    searchPanel: {
                        visible: true,
                        highlightCaseSensitive: true
                    },
                    groupPanel: { visible: false },
                    grouping: { autoExpandAll: false },
                    allowColumnReordering: true,
                    rowAlternationEnabled: true,
                    showBorders: true,
                    columnAutoWidth: false,
                    width: '100%',
                    scrolling: {
                        mode: 'horizontal',
                        showScrollbar: true,
                        useNative: true,
                        scrollByContent: true,
                        scrollByThumb: true
                    },
                    selection: {
                        mode: 'multiple',
                        showCheckBoxesMode: 'always',
                        allowSelectAll: true
                    },
                    columns: [
                        {
                            caption: '#',
                            alignment: 'center',
                            width: 40,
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
                            width: 130,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({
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
                            width: 120,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({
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
                            width: 110,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            caption: 'District/Tehsil',
                            alignment: 'center',
                            width: 140,
                            cellTemplate: function(container, options) {
                                const district = options.data.district_name || 'N/A';
                                const tehsil = options.data.tehsil_name || 'N/A';
                                $('<div>').text(`${district} - ${tehsil}`).css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            dataField: 'verification_status',
                            caption: 'Verification Status',
                            alignment: 'center',
                            width: 140,
                            cellTemplate: function(container, options) {
                                const status = options.value || 'Pending';
                                const badgeClass = status === 'Verified' ? 'badge-success' : 
                                                 status === 'Rejected' ? 'badge-danger' : 
                                                 status === 'Data verified' ? 'badge-info' :
                                                 status === 'In process' ? 'badge-warning' : 'badge-secondary';
                                $('<span>')
                                    .addClass(`badge ${badgeClass}`)
                                    .css({ fontSize: '12px', padding: '5px 10px', borderRadius: '20px' })
                                    .text(status)
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'verified_date',
                            caption: 'Verified Date',
                            alignment: 'center',
                            width: 130,
                            cellTemplate: function(container, options) {
                                const value = options.value;
                                const text = value ? new Date(value).toLocaleDateString() : 'N/A';
                                $('<div>').text(text).css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            dataField: 'verifier_name',
                            caption: 'Verifier Name',
                            alignment: 'center',
                            width: 140,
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
                            caption: 'Details',
                            alignment: 'center',
                            width: 120,
                            cellTemplate: function(container, options) {
                                const itemId = options.data.id;
                                const button = $('<a>')
                                    .addClass('btn btn-primary')
                                    .text('View Details')
                                    .attr('href', `{{ route('applicant.details', '') }}/${itemId}`)
                                    .css({
                                        padding: '5px 10px',
                                        borderRadius: '5px',
                                        textDecoration: 'none',
                                        color: 'white'
                                    });
                                container.append(button);
                            }
                        },
                        {
                            caption: 'Actions',
                            alignment: 'center',
                            width: 160,
                            cellTemplate: function(container, options) {
                                const itemId = options.data.id;
                                const verificationStatus = options.data.verification_status;
                                const isActionAllowed = allowedStatuses.includes(verificationStatus);

                                const wrapper = $('<div>').css({
                                    display: 'flex',
                                    justifyContent: 'center',
                                    gap: '10px'
                                });

                                const acceptBtn = $('<button>')
                                    .addClass('btn btn-success btn-sm accept-btn')
                                    .text('Accept')
                                    .css({ padding: '5px 10px' })
                                    .attr('data-id', itemId)
                                    .prop('disabled', !isActionAllowed)
                                    .attr('title', !isActionAllowed ? 'Action disabled: Verification status must be Data verified or In process' : '');

                                const rejectBtn = $('<button>')
                                    .addClass('btn btn-danger btn-sm reject-btn')
                                    .text('Reject')
                                    .css({ padding: '5px 10px' })
                                    .attr('data-id', itemId)
                                    .prop('disabled', !isActionAllowed)
                                    .attr('title', !isActionAllowed ? 'Action disabled: Verification status must be Data verified or In process' : '');

                                wrapper.append(acceptBtn).append(rejectBtn);
                                container.append(wrapper);
                            }
                        }
                        @if(($type ?? request('type')) === 'mkb')
                        ,{
                            caption: 'MKB Device',
                            alignment: 'center',
                            width: 130,
                            cellTemplate: function(container, options) {
                                const id = options.data.id;
                                $('<button>')
                                    .addClass('btn btn-info btn-sm')
                                    .text('Mark received')
                                    .css({ padding: '5px 8px' })
                                    .on('click', function() {
                                        if (!confirm('Complete workflow and mark device received for applicant ' + id + '?')) {
                                            return;
                                        }
                                        const fd = new FormData();
                                        fd.append('_token', "{{ csrf_token() }}");
                                        fd.append('applicant_id', id);
                                        fd.append('action_type', 'mark_received');
                                        $.ajax({
                                            url: mkbActionUrl,
                                            method: 'POST',
                                            data: fd,
                                            processData: false,
                                            contentType: false,
                                            success: function(response) {
                                                if (response.success) {
                                                    alert(response.message || 'Success');
                                                    location.reload();
                                                } else {
                                                    alert(response.message || 'Failed');
                                                }
                                            },
                                            error: function(xhr) {
                                                alert('Request failed');
                                            }
                                        });
                                    })
                                    .appendTo(container);
                            }
                        }
                        @endif
                    ],
                    headerFilter: {
                        visible: true,
                        allowSearch: true,
                        showRelevantValues: true
                    },
                    onContentReady: function(e) {
                        // Ensure header styling is applied
                        $(e.element).find('.dx-datagrid-headers .dx-header-row').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important'
                        });
                        $(e.element).find('.dx-datagrid-headers .dx-header-row td').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important',
                            'font-weight': '700 !important',
                            'border-bottom': '2px solid #0a3a63 !important'
                        });
                    },
                    onSelectionChanged: function(e) {
                        if (e.component.isSelectAll()) {
                            e.component.beginUpdate();
                            combinedData.forEach(function(item) {
                                const isSelectable = allowedStatuses.includes(item.verification_status);
                                if (!isSelectable) {
                                    e.component.deselectRows([item.id]);
                                }
                            });
                            e.component.endUpdate();
                        }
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
                                const worksheet = workbook.addWorksheet('Verified Users');
                                
                                // Ensure the exporter is available
                                if (typeof DevExpress.excelExporter === 'undefined') {
                                    throw new Error('DevExpress excelExporter not available');
                                }
                                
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
                                        if (gridCell.rowType === 'header') {
                                            excelCell.fill = {
                                                type: 'pattern',
                                                pattern: 'solid',
                                                fgColor: { argb: 'FF0F4F86' }
                                            };
                                            excelCell.font = { bold: true, color: { argb: 'FFFFFFFF' } };
                                            excelCell.alignment = {
                                                horizontal: 'center',
                                                vertical: 'middle'
                                            };
                                        }
                                    }
                                }).then(function() {
                                    return workbook.xlsx.writeBuffer();
                                }).then(function(buffer) {
                                    const blob = new Blob([buffer], { 
                                        type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' 
                                    });
                                    saveAs(blob, exportFileName);
                                }).catch(function(error) {
                                    console.error('Excel Export Error:', error);
                                    // Fallback to direct export if DevExpress exporter fails
                                    fallbackExport(e.component);
                                });
                                e.cancel = true;
                            }
                        } catch (error) {
                            console.error('Export Error:', error);
                            alert('An error occurred during export: ' + error.message);
                            // Try fallback
                            try {
                                fallbackExport(e.component);
                            } catch (fallbackError) {
                                console.error('Fallback Export Error:', fallbackError);
                                alert('Export failed. Please try again or contact support.');
                            }
                            e.cancel = true;
                        }
                    }
                }).dxDataGrid('instance');

                // Fallback export function using ExcelJS directly
                function fallbackExport(gridComponent) {
                    try {
                        const data = gridComponent.getDataSource().items();
                        if (!data || data.length === 0) {
                            alert('No data available to export.');
                            return;
                        }

                        const workbook = new ExcelJS.Workbook();
                        const worksheet = workbook.addWorksheet('Verified Users');
                        
                        // Add headers
                        const headers = [
                            '#', 'Name', 'CNIC', 'Phone', 'District/Tehsil', 
                            'Verification Status', 'Verified Date', 'Verifier Name', 'Device Applied'
                        ];
                        
                        const headerRow = worksheet.addRow(headers);
                        headerRow.eachCell(function(cell) {
                            cell.fill = {
                                type: 'pattern',
                                pattern: 'solid',
                                fgColor: { argb: 'FF0F4F86' }
                            };
                            cell.font = { bold: true, color: { argb: 'FFFFFFFF' } };
                            cell.alignment = {
                                horizontal: 'center',
                                vertical: 'middle'
                            };
                        });
                        
                        // Add data rows
                        data.forEach(function(item, index) {
                            const row = worksheet.addRow([
                                index + 1,
                                item.name || '',
                                item.cnic || '',
                                item.phone || '',
                                `${item.district_name || 'N/A'} - ${item.tehsil_name || 'N/A'}`,
                                item.verification_status || 'Pending',
                                item.verified_date ? new Date(item.verified_date).toLocaleDateString() : 'N/A',
                                item.verifier_name || 'N/A',
                                item.device_name || 'N/A'
                            ]);
                            
                            row.eachCell(function(cell) {
                                cell.alignment = {
                                    horizontal: 'center',
                                    vertical: 'middle',
                                    wrapText: true
                                };
                            });
                        });
                        
                        // Auto-size columns
                        worksheet.columns.forEach(function(column) {
                            column.width = 20;
                        });
                        
                        // Generate Excel file
                        workbook.xlsx.writeBuffer().then(function(buffer) {
                            const blob = new Blob([buffer], { 
                                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' 
                            });
                            saveAs(blob, exportFileName.replace('.xlsx', '_fallback.xlsx'));
                            alert('Export completed successfully!');
                        }).catch(function(error) {
                            console.error('Fallback export error:', error);
                            alert('Export failed: ' + error.message);
                        });
                        
                    } catch (error) {
                        console.error('Fallback error:', error);
                        alert('Export failed: ' + error.message);
                    }
                }

                // Export button handler with enhanced functionality
                $('#exportExcelBtn').on('click', function() {
                    try {
                        if (!dataGrid) {
                            alert('Data grid not initialized. Please refresh the page.');
                            return;
                        }
                        
                        // Get the grid data
                        const gridData = dataGrid.getDataSource().items();
                        
                        if (!gridData || gridData.length === 0) {
                            alert('No data available to export.');
                            return;
                        }
                        
                        // Show loading indicator
                        const btn = $(this);
                        const originalText = btn.html();
                        btn.html('<i class="fa fa-spinner fa-spin mr-2"></i> Exporting...').prop('disabled', true);
                        
                        // Try the built-in export
                        try {
                            dataGrid.exportToExcel(false);
                        } catch (e) {
                            console.error('Export error:', e);
                            // Fallback: use ExcelJS directly
                            fallbackExport(dataGrid);
                        }
                        
                        // Reset button after a delay
                        setTimeout(function() {
                            btn.html(originalText).prop('disabled', false);
                        }, 5000);
                        
                    } catch (error) {
                        console.error('Export button error:', error);
                        alert('Error exporting data: ' + error.message);
                        $(this).html('<i class="fa fa-file-excel mr-2"></i>Export Excel').prop('disabled', false);
                    }
                });

                // Force header visibility after render
                setTimeout(function() {
                    if (dataGrid) {
                        dataGrid.repaint();
                        // Ensure horizontal scrolling
                        const container = document.querySelector('.datagrid-panel');
                        if (container) {
                            container.scrollLeft = 0;
                        }
                        // Re-apply header styles
                        $('.dx-datagrid-headers .dx-header-row').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important'
                        });
                        $('.dx-datagrid-headers .dx-header-row td').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important',
                            'font-weight': '700 !important'
                        });
                    }
                }, 300);

                // Event handlers for accept/reject buttons
                $('#dataGridContainer').on('click', '.accept-btn', function() {
                    const applicantId = $(this).attr('data-id');
                    handleAction(applicantId, 'accept');
                });

                $('#dataGridContainer').on('click', '.reject-btn', function() {
                    const applicantId = $(this).attr('data-id');
                    handleAction(applicantId, 'reject');
                });

                function handleAction(applicantId, action) {
                    if (confirm(`Are you sure you want to ${action} this applicant?`)) {
                        $.ajax({
                            url: baseActionUrl.replace(':id', applicantId),
                            method: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                applicant_id: applicantId,
                                action: action,
                                application_remarks: prompt('Enter remarks (optional):', ''),
                                type: ddType
                            },
                            success: function(response) {
                                if (response.success) {
                                    alert(`Applicant ${action}ed successfully!`);
                                    location.reload();
                                } else {
                                    alert('Failed to process action: ' + response.message);
                                }
                            },
                            error: function(xhr) {
                                console.error('AJAX Error:', xhr);
                                alert('An error occurred: ' + xhr.responseText);
                            }
                        });
                    }
                }

                // Bulk action handlers
                $('#bulkAcceptBtn').on('click', function() {
                    handleBulkAction('accept');
                });

                $('#bulkRejectBtn').on('click', function() {
                    handleBulkAction('reject');
                });

                function handleBulkAction(action) {
                    const selectedRows = dataGrid.getSelectedRowsData();
                    if (selectedRows.length === 0) {
                        alert('Please select at least one applicant.');
                        return;
                    }

                    const validSelectedRows = selectedRows.filter(row =>
                        allowedStatuses.includes(row.verification_status)
                    );

                    if (validSelectedRows.length === 0) {
                        alert('No applicants with valid verification status selected.');
                        return;
                    }

                    const selectedIds = validSelectedRows.map(row => row.id);
                    if (confirm(`Are you sure you want to ${action} ${selectedIds.length} selected applicants?`)) {
                        const remarks = prompt('Enter remarks for all selected applicants (optional):', '');
                        $.ajax({
                            url: baseBulkActionUrl,
                            method: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                applicant_ids: selectedIds,
                                action: action,
                                application_remarks: remarks,
                                type: ddType
                            },
                            success: function(response) {
                                if (response.success) {
                                    alert(`Successfully ${action}ed ${response.updated_count} applicants!`);
                                    location.reload();
                                } else {
                                    alert('Failed to process bulk action: ' + response.message);
                                }
                            },
                            error: function(xhr) {
                                console.error('Bulk Action Error:', xhr);
                                alert('An error occurred during bulk action: ' + xhr.responseText);
                            }
                        });
                    }
                }

                // Keyboard shortcut for export (Ctrl+E)
                $(document).on('keydown', function(e) {
                    if (e.ctrlKey && e.key === 'e') {
                        e.preventDefault();
                        $('#exportExcelBtn').click();
                    }
                });

                // Check if required libraries are loaded
                console.log('ExcelJS loaded:', typeof ExcelJS !== 'undefined');
                console.log('FileSaver loaded:', typeof saveAs !== 'undefined');
                console.log('DataGrid initialized:', typeof dataGrid !== 'undefined');
            });
        </script>
    </x-slot>
</x-assigned-app-layout>