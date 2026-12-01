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
        <title>Director - Account Opening</title>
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
        <!-- Spinner -->
        <div id="spinnerOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
            <div style="background:white; padding:30px; border-radius:10px; text-align:center;">
                <div class="spinner-border text-primary" style="width:50px; height:50px;"></div>
                <p id="spinnerText" style="margin-top:15px; font-weight:bold;">Registering, please wait...</p>
                <p id="spinnerProgress" style="margin-top:5px; font-size:14px; color:#666;"></p>
            </div>
        </div>

        <div class="app-layout-container d-flex flex-column min-vh-100">
            <div class="main-content flex-grow-1 d-flex justify-content-center align-items-center">
                <div class="row custom-row justify-content-center align-items-center">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title mb-4" style="font-weight: 600;">
                                    Applicants Ready for Account Opening: <span id="totalCount">{{ count($accounts) }}</span>
                                </h2>

                                <!-- Bulk Action Control with Selection Info -->
                                <div class="mb-4 d-flex justify-content-center align-items-center gap-3">
                                    <button id="registerAllBtn" class="btn bulk-btn btn-success">Register ALL</button>
                                    <button id="clearSelectionBtn" class="btn bulk-btn btn-secondary" style="display:none;">Clear Selection</button>
                                    <span id="selectionInfo" class="badge badge-info p-2" style="display:none; font-size:14px;"></span>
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
            .bulk-btn { height: 40px; padding: 0 25px; border: none; border-radius: 5px; font-weight: bold; font-size: 16px; line-height: 38px; margin: 0 5px; }
            .btn-success { background: linear-gradient(to right, #28a745, #34c759); }
            .btn-secondary { background: linear-gradient(to right, #6c757d, #868e96); }
            .bulk-btn:hover { filter: brightness(1.1); }
            .gap-3 { gap: 1rem; }
            .badge-info { background-color: #17a2b8; color: white; font-size: 14px; padding: 8px 15px; border-radius: 20px; }
        </style>

     <script>
    $(document).ready(function() {
        const accountsData = @json($accounts);
        const totalRecords = accountsData.length;
        
        // Store all record IDs for reference
        const allRecordIds = accountsData.map(account => account.pwdpinfos_id);
        
        const dataGrid = $('#dataGridContainer').dxDataGrid({
            dataSource: accountsData,
            keyExpr: 'pwdpinfos_id',
            
            // Paging configuration
            paging: { 
                pageSize: 10 
            },
            pager: { 
                visible: true,
                showPageSizeSelector: true, 
                allowedPageSizes: [10, 25, 50, 100],
                showInfo: true,
                infoText: 'Page {0} of {1} ({2} items)'
            },
            
            // ============ FIXED: Select All Configuration ============
            selection: { 
                mode: 'multiple', 
                showCheckBoxesMode: 'always',
                allowSelectAll: true,
                selectAllMode: 'allPages', // This will select all records across pages
                deferred: false 
            },
            
            // Important: false means client-side processing
            remoteOperations: false,
            
            // Search panel
            searchPanel: { 
                visible: true, 
                highlightCaseSensitive: true, 
                placeholder: 'Search...',
                width: 300
            },
            
            // Grouping
            groupPanel: { visible: false },
            grouping: { autoExpandAll: false },
            
            // Other settings
            allowColumnReordering: true,
            rowAlternationEnabled: true,
            showBorders: true,
            
            // ============ FIXED: Selection Changed Handler ============
            onSelectionChanged: function(e) {
                const selectedRowKeys = e.selectedRowKeys;
                const selectedCount = selectedRowKeys.length;
                
                console.log('Selected count:', selectedCount, 'out of', totalRecords);
                
                // Update button text based on selection from checkboxes
                if (selectedCount > 0) {
                    if (selectedCount === totalRecords) {
                        $('#registerAllBtn').text(`Register ALL (${selectedCount})`);
                        $('#selectionInfo').text(`All ${selectedCount} records selected`).show();
                    } else {
                        $('#registerAllBtn').text(`Register Selected (${selectedCount})`);
                        $('#selectionInfo').text(`${selectedCount} record(s) selected`).show();
                    }
                    $('#clearSelectionBtn').show();
                } else {
                    $('#registerAllBtn').text('Register ALL');
                    $('#selectionInfo').hide();
                    $('#clearSelectionBtn').hide();
                }
            },
            
            // Columns definition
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
                { 
                    dataField: 'pwdpinfos_id', 
                    caption: 'ID', 
                    alignment: 'center', 
                    width: 80, 
                    visible: false 
                },
                {
                    dataField: 'name',
                    caption: 'Name',
                    alignment: 'center',
                    width: 150,
                    cellTemplate: function(container, options) {
                        $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                    }
                },
                {
                    dataField: 'father_spouse_name',
                    caption: 'Father/Spouse',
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
                    width: 130,
                    cellTemplate: function(container, options) {
                        $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                    }
                },
                {
                    dataField: 'phone',
                    caption: 'Phone',
                    alignment: 'center',
                    width: 110,
                    cellTemplate: function(container, options) {
                        $('<div>').text(options.value).css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                    }
                },
                {
                    dataField: 'district',
                    caption: 'District',
                    alignment: 'center',
                    width: 120,
                    cellTemplate: function(container, options) {
                        $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                    }
                },
                {
                    dataField: 'tehsil',
                    caption: 'Tehsil',
                    alignment: 'center',
                    width: 120,
                    calculateDisplayValue: function(data) {
                        return data.tehsil === '18Hazari' ? 'Eighteen Hazari' : data.tehsil;
                    },
                    cellTemplate: function(container, options) {
                        $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                    }
                },
                {
                    dataField: 'gender',
                    caption: 'Gender',
                    alignment: 'center',
                    width: 80,
                    cellTemplate: function(container, options) {
                        $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                    }
                },
               {
                    dataField: 'dob',
                    caption: 'DOB',
                    alignment: 'center',
                    width: 100,
                    dataType: 'date',
                    format: 'yyyy-MM-dd',
                    cellTemplate: function(container, options) {
                        $('<div>').text(options.value || 'N/A').css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' }).appendTo(container);
                    }
                },
                {
                    caption: 'Action',
                    alignment: 'center',
                    width: 100,
                    cellTemplate: function(container, options) {
                        $('<button>')
                            .addClass('btn btn-sm btn-success')
                            .text('Register')
                            .css({
                                'background': '#28a745',
                                'color': 'white',
                                'border': 'none',
                                'padding': '3px 10px',
                                'border-radius': '3px',
                                'cursor': 'pointer'
                            })
                            .attr('data-id', options.data.pwdpinfos_id)
                            .on('click', function(e) {
                                e.stopPropagation();
                                handleRegister([options.data.pwdpinfos_id]);
                            })
                            .appendTo(container);
                    }
                }
            ],
            
            // Header filter
            headerFilter: { 
                visible: true, 
                allowSearch: true, 
                showRelevantValues: true 
            },
            
            // Export configuration
            export: {
                enabled: true,
                formats: ['excel', 'pdf'],
                allowExportSelectedData: true,
                texts: {
                    exportAll: 'Export all data',
                    exportSelectedRows: 'Export selected rows'
                }
            },
            
            // Export handler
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
                                saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'Applicants_Ready_for_Account_Opening.xlsx');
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
                            doc.save('Applicants_Ready_for_Account_Opening.pdf');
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
            
            // Content ready handler
            onContentReady: function(e) {
                $(e.element).find('.dx-datagrid-headers .dx-header-row')
                    .css('background', 'linear-gradient(to right, #4a7bcb, #2a498a)')
                    .css('color', 'white')
                    .css('font-weight', 'bold')
                    .css('padding', '0');
                $(e.element).find('.dx-datagrid-rowsview').css('margin', '0');
            }
        }).dxDataGrid('instance');

        // Spinner functions
        function showSpinner(text, progress = '') {
            $('#spinnerText').text(text || 'Registering...');
            $('#spinnerProgress').text(progress);
            $('#spinnerOverlay').show();
        }

        function hideSpinner() {
            $('#spinnerOverlay').hide();
            $('#spinnerProgress').text('');
        }

        // Main register function
        function handleRegister(ids) {
            if (!ids || ids.length === 0) {
                alert('No records selected');
                return;
            }
            
            if (!confirm(`Register ${ids.length} applicant(s)?`)) {
                return;
            }
            
            showSpinner(`Registering ${ids.length} applicant(s)...`, 'Please wait...');
            
            $.ajax({
                url: '{{ route("himmatcard.registerAccounts") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: ids
                },
                success: function(response) {
                    if (response.success) {
                        // Remove registered records from grid
                        const store = dataGrid.getDataSource().store();
                        
                        response.registered_ids.forEach(id => {
                            store.remove(id);
                        });
                        
                        // Refresh grid
                        dataGrid.refresh().done(function() {
                            // Clear selection
                            dataGrid.clearSelection();
                            
                            // Update total count
                            const newTotal = dataGrid.totalCount();
                            $('#totalCount').text(newTotal);
                            
                            // Reset button text
                            $('#registerAllBtn').text('Register ALL');
                            $('#selectionInfo').hide();
                            $('#clearSelectionBtn').hide();
                            
                            alert('✅ ' + response.message);
                        });
                    } else {
                        alert('❌ ' + response.message);
                    }
                },
                error: function(xhr) {
                    alert('❌ Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
                },
                complete: hideSpinner
            });
        }

        // ============ FIXED: Register Button - Works with Header Checkbox ============
        $('#registerAllBtn').click(function() {
            const selectedKeys = dataGrid.getSelectedRowKeys(); // Get whatever is selected via checkboxes
            
            if (selectedKeys.length > 0) {
                // If records are selected via checkboxes (including header checkbox), register them
                handleRegister(selectedKeys);
            } else {
                // If no records selected, ask if they want to register ALL
                if (confirm('No records selected. Do you want to register ALL applicants?')) {
                    if (allRecordIds.length === 0) {
                        alert('No applicants to register');
                        return;
                    }
                    handleRegister(allRecordIds);
                }
            }
        });

        // Clear selection button
        $('#clearSelectionBtn').click(function() {
            dataGrid.clearSelection();
            $('#registerAllBtn').text('Register ALL');
            $('#selectionInfo').hide();
            $(this).hide();
        });

        // Manual select all function (for testing)
        window.selectAllRecords = function() {
            dataGrid.selectAll(); // This will use the header checkbox functionality
        };

        // Update total count on load
        $('#totalCount').text(totalRecords);
        
        // Debug info
        console.log('=================================');
        console.log('✅ DataGrid initialized successfully');
        console.log('📊 Total records:', totalRecords);
        console.log('🆔 All record IDs:', allRecordIds);
        console.log('🔘 Header checkbox will select ALL records across pages');
        console.log('=================================');
    });
</script>
    </body>
    @endsection
</x-app-layout>