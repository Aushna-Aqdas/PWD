
{{-- <x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"></div>
        </div>
    </div>

    @section('content')
        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Director - Applicants Accepted or Approved by All Committees</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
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
                                    <h2 class="card-title mb-4" style="font-weight: 600;">
                                        Applicants Accepted or Approved by All Committees: {{ $totalApplicants }}
                                    </h2>

                                    <!-- Bulk Action Control -->
                                    <div class="mb-4 d-flex justify-content-center align-items-center">
                                        <button id="bulkForwardBtn" class="btn bulk-btn btn-success">Forward All Selected</button>
                                    </div>

                                    @if (session('message'))
                                        <div class="alert alert-success">
                                            {{ session('message') }}
                                        </div>
                                    @endif

                                    <div class="dx-viewport demo-container" style="display: flex; justify-content-center; align-items: center;">
                                        <div class="table-responsive p-0 m-0" id="dataGridContainer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer box d-flex justify-content-center align-items-center">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>

            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

            <style>
                .bullet { background-color: #cfdaf5; }
                .app-layout-container { background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%); min-height: 100vh; display: flex; flex-direction: column; width: 100%; margin: 0; }
                .main-content { padding: 30px 0; width: 100%; }
                .card { background: linear-gradient(145deg, #ffffff, #e6f0fa); border-radius: 15px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); }
                .card-body { text-align: center; padding: 1rem 0; }
                .card-title { color: #0E3E65; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); font-size: 1.8rem; }
                .custom-row { margin: 0; }
                .custom-row .col-md-12 { padding-left: 0; padding-right: 0; }
                .footer { background: linear-gradient(to right, #e9ecef, #f8f9fa); padding: 20px; width: 100%; display: flex; justify-content: center; align-items: center; gap: 15px; direction: rtl; margin-top: auto; box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.1); }
                #dataGridContainer { background: #fff |

; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin: 0; padding: 0; }
                .table-responsive { margin: 0; }
                .dx-datagrid-headers .dx-header-row { background: linear-gradient(to right, #4a7bcb, #2a498a) !important; color: white !important; font-weight: bold; }
                .alert-success { background-color: #d4edda; border-color: #c3e6cb; color: #155724; border-radius: 5px; }
                .bulk-btn { height: 40px; padding: 0 25px; border: none; border-radius: 5px; font-weight: bold; font-size: 16px; line-height: 38px; }
                .btn-success { background: linear-gradient(to right, #28a745, #34c759); }
                .bulk-btn:hover { filter: brightness(1.1); }
            </style>

            <script>
                $(document).ready(function() {
                    // Ensure director_dwru is properly JSON-encoded
                    const director_dwru = @json($director_dwru, JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                    const baseBulkForwardUrl = "{{ route('forward_bulk_cases') }}";

                    const dataGrid = $('#dataGridContainer').dxDataGrid({
                        dataSource: director_dwru,
                        paging: { pageSize: 10 },
                        pager: { showPageSizeSelector: true, allowedPageSizes: [10, 25, 50, 100] },
                        selection: { mode: 'multiple', showCheckBoxesMode: 'always' },
                        remoteOperations: false,
                        searchPanel: { visible: true, highlightCaseSensitive: true, placeholder: 'Search...' },
                        groupPanel: { visible: false },
                        grouping: { autoExpandAll: false },
                        allowColumnReordering: true,
                        rowAlternationEnabled: true,
                        showBorders: true,
                        columns: [
                            {
                                caption: '#',
                                alignment: 'center',
                                width: 50,
                                cellTemplate: function(container, options) {
                                    const pageIndex = dataGrid.pageIndex();
                                    const pageSize = dataGrid.pageSize();
                                    const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                    $('<div>').text(rowIndex).appendTo(container);
                                }
                            },
                            { dataField: 'applicant_id', caption: 'ID', alignment: 'center', width: 80, visible: false },
                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                width: 130,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'father_name',
                                caption: 'Father/Spouse Name',
                                alignment: 'center',
                                width: 150,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'cnic',
                                caption: 'CNIC',
                                alignment: 'center',
                                width: 116,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'phone',
                                caption: 'Phone',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'district_name',
                                caption: 'District',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'tehsil_name',
                                caption: 'Tehsil',
                                alignment: 'center',
                                width: 110,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'device_name',
                                caption: 'Device Applied',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'dwru_status',
                                caption: 'DWRU Status',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'forwarded_by_director',
                                caption: 'Forwarded',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value ? 'Yes' : 'No').appendTo(container);
                                }
                            },
                            {
                                caption: 'Action',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    if (!options.data.forwarded_by_director) {
                                        $('<button>')
                                            .addClass('btn btn-sm btn-primary forward-btn')
                                            .text('Forward')
                                            .attr('data-id', options.data.applicant_id)
                                            .attr('data-district', options.data.district_id)
                                            .appendTo(container);
                                    } else {
                                        $('<span>').text('Forwarded').addClass('text-success').appendTo(container);
                                    }
                                }
                            }
                        ],
                        headerFilter: { visible: true, allowSearch: true, showRelevantValues: true },
                        export: {
                            enabled: true,
                            formats: ['excel', 'pdf'],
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
                                    const worksheet = workbook.addWorksheet('Applicants');
                                    DevExpress.excelExporter.exportDataGrid({
                                        component: e.component,
                                        worksheet: worksheet,
                                        autoFilterEnabled: true,
                                        customizeCell: function(options) {
                                            const { gridCell, excelCell } = options;
                                            if (gridCell.rowType === 'data') {
                                                excelCell.alignment = { horizontal: 'center', vertical: 'middle', wrapText: true };
                                            }
                                        }
                                    }).then(function() {
                                        workbook.xlsx.writeBuffer().then(function(buffer) {
                                            saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'Applicants_Approved_by_All_Committees.xlsx');
                                        });
                                    }).catch(function(error) {
                                        console.error('Excel Export Error:', error);
                                        alert('Failed to export to Excel: ' + error.message);
                                    });
                                    e.cancel = true;
                                } else if (e.format === 'pdf') {
                                    const { jsPDF } = window.jspdf;
                                    if (!jsPDF) {
                                        console.error('jsPDF not loaded');
                                        alert('PDF export failed: jsPDF library not loaded.');
                                        return;
                                    }
                                    const doc = new jsPDF({
                                        orientation: 'landscape',
                                        unit: 'pt',
                                        format: 'a4'
                                    });
                                    DevExpress.pdfExporter.exportDataGrid({
                                        jsPDFDocument: doc,
                                        component: e.component,
                                        indent: 10,
                                        customizeCell: function({ gridCell, pdfCell }) {
                                            if (gridCell.rowType === 'data') {
                                                pdfCell.styles.halign = 'center';
                                                pdfCell.styles.valign = 'middle';
                                            }
                                        }
                                    }).then(() => {
                                        doc.save('Applicants_Approved_by_All_Committees.pdf');
                                    }).catch(function(error) {
                                        console.error('PDF Export Error:', error);
                                        alert('Failed to export to PDF: ' + error.message);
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
                                .css('padding', '0');
                            $(e.element).find('.dx-datagrid-rowsview').css('margin', '0');
                        }
                    }).dxDataGrid('instance');

                    // Event delegation for individual forward action
                    $('#dataGridContainer').on('click', '.forward-btn', function() {
                        const applicantId = $(this).attr('data-id');
                        const districtId = $(this).attr('data-district');
                        handleForward(applicantId, districtId);
                    });

                    // Individual forward handler
                    function handleForward(applicantId, districtId) {
                        if (confirm('Are you sure you want to forward this case?')) {
                            $.ajax({
                                url: "{{ route('forward_case') }}",
                                method: 'POST',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    applicant_id: applicantId,
                                    district_id: districtId
                                },
                                success: function(response) {
                                    if (response.success) {
                                        alert('Case forwarded successfully!');
                                        location.reload();
                                    } else {
                                        alert('Failed to forward case: ' + response.message);
                                    }
                                },
                                error: function(xhr) {
                                    alert('An error occurred: ' + xhr.responseText);
                                }
                            });
                        }
                    }

                    // Bulk forward handler
                    $('#bulkForwardBtn').on('click', function() {
                        handleBulkForward();
                    });

                    function handleBulkForward() {
                        const selectedRows = dataGrid.getSelectedRowsData();
                        if (selectedRows.length === 0) {
                            alert('Please select at least one case to forward.');
                            return;
                        }

                        // Filter out already forwarded cases
                        const cases = selectedRows
                            .filter(row => !row.forwarded_by_director) // Only include non-forwarded cases
                            .map(row => ({
                                applicant_id: row.applicant_id,
                                district_id: row.district_id
                            }));

                        if (cases.length === 0) {
                            alert('All selected cases have already been forwarded.');
                            return;
                        }

                        if (confirm(`Are you sure you want to forward ${cases.length} selected case(s)?`)) {
                            $.ajax({
                                url: baseBulkForwardUrl,
                                method: 'POST',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    cases: cases
                                },
                                success: function(response) {
                                    if (response.success) {
                                        alert(`Successfully forwarded ${response.updated_count} case(s)!`);
                                        location.reload();
                                    } else {
                                        alert('Failed to forward cases: ' + response.message);
                                    }
                                },
                                error: function(xhr) {
                                    alert('An error occurred during bulk forwarding: ' + xhr.responseText);
                                }
                            });
                        }
                    }
                });
            </script>
        </body>
    @endsection
</x-app-layout> --}}

<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"></div>
        </div>
    </div>

    @section('content')
        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Director - Applicants Accepted or Approved by All Committees</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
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
                                    <h2 class="card-title mb-4" style="font-weight: 600;">
                                        Applicants Accepted or Approved by All Committees: {{ $totalApplicants }}
                                    </h2>

                                    <!-- Bulk Action Control -->
                                    <div class="mb-4 d-flex justify-content-center align-items-center">
                                        <button id="bulkForwardBtn" class="btn bulk-btn btn-success">Forward All Selected</button>
                                    </div>

                                    @if (session('message'))
                                        <div class="alert alert-success">
                                            {{ session('message') }}
                                        </div>
                                    @endif

                                    <div class="dx-viewport demo-container" style="display: flex; justify-content-center; align-items: center;">
                                        <div class="table-responsive p-0 m-0" id="dataGridContainer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer box d-flex justify-content-center align-items-center">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>

            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

            <style>
                .bullet { background-color: #cfdaf5; }
                .app-layout-container { background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%); min-height: 100vh; display: flex; flex-direction: column; width: 100%; margin: 0; }
                .main-content { padding: 30px 0; width: 100%; }
                .card { background: linear-gradient(145deg, #ffffff, #e6f0fa); border-radius: 15px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); }
                .card-body { text-align: center; padding: 1rem 0; }
                .card-title { color: #0E3E65; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); font-size: 1.8rem; }
                .custom-row { margin: 0; }
                .custom-row .col-md-12 { padding-left: 0; padding-right: 0; }
                .footer { background: linear-gradient(to right, #e9ecef, #f8f9fa); padding: 20px; width: 100%; display: flex; justify-content: center; align-items: center; gap: 15px; direction: rtl; margin-top: auto; box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.1); }
                #dataGridContainer { background: #fff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin: 0; padding: 0; }
                .table-responsive { margin: 0; }
                .dx-datagrid-headers .dx-header-row { background: linear-gradient(to right, #4a7bcb, #2a498a) !important; color: white !important; font-weight: bold; }
                .alert-success { background-color: #d4edda; border-color: #c3e6cb; color: #155724; border-radius: 5px; }
                .bulk-btn { height: 40px; padding: 0 25px; border: none; border-radius: 5px; font-weight: bold; font-size: 16px; line-height: 38px; }
                .btn-success { background: linear-gradient(to right, #28a745, #34c759); }
                .bulk-btn:hover { filter: brightness(1.1); }
            </style>

            <script>
                $(document).ready(function() {
                    // Ensure director_dwru is properly JSON-encoded
                    const director_dwru = @json($director_dwru, JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                    const baseBulkForwardUrl = "{{ route('forward_bulk_cases') }}";

                    const dataGrid = $('#dataGridContainer').dxDataGrid({
                        dataSource: director_dwru,
                        paging: { pageSize: 10 },
                        pager: { showPageSizeSelector: true, allowedPageSizes: [10, 25, 50, 100] },
                        selection: { mode: 'multiple', showCheckBoxesMode: 'always' },
                        remoteOperations: false,
                        searchPanel: { visible: true, highlightCaseSensitive: true, placeholder: 'Search...' },
                        groupPanel: { visible: false },
                        grouping: { autoExpandAll: false },
                        allowColumnReordering: true,
                        rowAlternationEnabled: true,
                        showBorders: true,
                        columns: [
                            {
                                caption: '#',
                                alignment: 'center',
                                width: 50,
                                cellTemplate: function(container, options) {
                                    const pageIndex = dataGrid.pageIndex();
                                    const pageSize = dataGrid.pageSize();
                                    const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                    $('<div>').text(rowIndex).appendTo(container);
                                }
                            },
                            { dataField: 'applicant_id', caption: 'ID', alignment: 'center', width: 80, visible: false },
                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                width: 130,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'father_name',
                                caption: 'Father/Spouse Name',
                                alignment: 'center',
                                width: 150,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'cnic',
                                caption: 'CNIC',
                                alignment: 'center',
                                width: 116,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'phone',
                                caption: 'Phone',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'district_name',
                                caption: 'District',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'tehsil_name',
                                caption: 'Tehsil',
                                alignment: 'center',
                                width: 110,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'device_name',
                                caption: 'Device Applied',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'dwru_status',
                                caption: 'DWRU Status',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'forwarded_by_director',
                                caption: 'Forwarded',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value ? 'Yes' : 'No').appendTo(container);
                                }
                            },
                            {
                                caption: 'Action',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    if (!options.data.forwarded_by_director) {
                                        $('<button>')
                                            .addClass('btn btn-sm btn-primary forward-btn')
                                            .text('Forward')
                                            .attr('data-id', options.data.applicant_id)
                                            .attr('data-district', options.data.district)
                                            .appendTo(container);
                                    } else {
                                        $('<span>').text('Forwarded').addClass('text-success').appendTo(container);
                                    }
                                }
                            }
                        ],
                        headerFilter: { visible: true, allowSearch: true, showRelevantValues: true },
                        export: {
                            enabled: true,
                            formats: ['excel', 'pdf'],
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
                                    const worksheet = workbook.addWorksheet('Applicants');
                                    DevExpress.excelExporter.exportDataGrid({
                                        component: e.component,
                                        worksheet: worksheet,
                                        autoFilterEnabled: true,
                                        customizeCell: function(options) {
                                            const { gridCell, excelCell } = options;
                                            if (gridCell.rowType === 'data') {
                                                excelCell.alignment = { horizontal: 'center', vertical: 'middle', wrapText: true };
                                            }
                                        }
                                    }).then(function() {
                                        workbook.xlsx.writeBuffer().then(function(buffer) {
                                            saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'Applicants_Approved_by_All_Committees.xlsx');
                                        });
                                    }).catch(function(error) {
                                        console.error('Excel Export Error:', error);
                                        alert('Failed to export to Excel: ' + error.message);
                                    });
                                    e.cancel = true;
                                } else if (e.format === 'pdf') {
                                    const { jsPDF } = window.jspdf;
                                    if (!jsPDF) {
                                        console.error('jsPDF not loaded');
                                        alert('PDF export failed: jsPDF library not loaded.');
                                        return;
                                    }
                                    const doc = new jsPDF({
                                        orientation: 'landscape',
                                        unit: 'pt',
                                        format: 'a4'
                                    });
                                    DevExpress.pdfExporter.exportDataGrid({
                                        jsPDFDocument: doc,
                                        component: e.component,
                                        indent: 10,
                                        customizeCell: function({ gridCell, pdfCell }) {
                                            if (gridCell.rowType === 'data') {
                                                pdfCell.styles.halign = 'center';
                                                pdfCell.styles.valign = 'middle';
                                            }
                                        }
                                    }).then(() => {
                                        doc.save('Applicants_Approved_by_All_Committees.pdf');
                                    }).catch(function(error) {
                                        console.error('PDF Export Error:', error);
                                        alert('Failed to export to PDF: ' + error.message);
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
                                .css('padding', '0');
                            $(e.element).find('.dx-datagrid-rowsview').css('margin', '0');
                        }
                    }).dxDataGrid('instance');

                    // Event delegation for individual forward action
                    $('#dataGridContainer').on('click', '.forward-btn', function() {
                        const applicantId = $(this).attr('data-id');
                        const districtId = $(this).attr('data-district');
                        handleForward(applicantId, districtId);
                    });

                    // Individual forward handler
                    function handleForward(applicantId, districtId) {
                        if (confirm('Are you sure you want to forward this case?')) {
                            $.ajax({
                                url: "{{ route('forward_case') }}",
                                method: 'POST',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    applicant_id: applicantId,
                                    district_id: districtId
                                },
                                success: function(response) {
                                    if (response.success) {
                                        alert('Case forwarded successfully!');
                                        location.reload();
                                    } else {
                                        alert('Failed to forward case: ' + response.message);
                                    }
                                },
                                error: function(xhr) {
                                    alert('An error occurred: ' + xhr.responseText);
                                }
                            });
                        }
                    }

                    // Bulk forward handler
                    $('#bulkForwardBtn').on('click', function() {
                        handleBulkForward();
                    });

                    function handleBulkForward() {
                        const selectedRows = dataGrid.getSelectedRowsData();
                        if (selectedRows.length === 0) {
                            alert('Please select at least one case to forward.');
                            return;
                        }

                        // Filter out already forwarded cases
                        const cases = selectedRows
                            .filter(row => !row.forwarded_by_director) // Only include non-forwarded cases
                            .map(row => ({
                                applicant_id: row.applicant_id,
                                district_id: row.district // Use 'district' instead of 'district_id'
                            }));

                        if (cases.length === 0) {
                            alert('All selected cases have already been forwarded.');
                            return;
                        }

                        if (confirm(`Are you sure you want to forward ${cases.length} selected case(s)?`)) {
                            $.ajax({
                                url: baseBulkForwardUrl,
                                method: 'POST',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    cases: cases
                                },
                                success: function(response) {
                                    if (response.success) {
                                        alert(`Successfully forwarded ${response.updated_count} case(s)!`);
                                        location.reload();
                                    } else {
                                        alert('Failed to forward cases: ' + response.message);
                                    }
                                },
                                error: function(xhr) {
                                    alert('An error occurred during bulk forwarding: ' + xhr.responseText);
                                }
                            });
                        }
                    }
                });
            </script>
        </body>
    @endsection
</x-app-layout>
