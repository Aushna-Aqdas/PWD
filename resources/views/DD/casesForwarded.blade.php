<x-app-layout>
    <x-slot name="header">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Director - Forwarded Cases</title>
        @section('content')
        <head>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
            <link rel='stylesheet'
                href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
            <link rel='stylesheet'
                href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
            <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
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
        <style>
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
                padding: 30px 0;
                width: 100%;
            }

            .card {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            }

            .card-body {
                text-align: center;
                padding: 1rem 0;
            }

            .card-title {
                color: #0E3E65;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
                font-size: 1.8rem;
            }

            .custom-row {
                margin: 0;
            }

            .custom-row .col-md-12 {
                padding-left: 0;
                padding-right: 0;
            }

            .footer {
                background: linear-gradient(to right, #e9ecef, #f8f9fa);
                padding: 20px;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 15px;
                direction: rtl;
                margin-top: auto;
                box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.1);
            }

            #dataGridContainer {
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                margin: 0;
                padding: 0;
            }

            .table-responsive {
                margin: 0;
            }

            .dx-datagrid-headers .dx-header-row {
                background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                color: white !important;
                font-weight: bold;
            }

            .alert-success {
                background-color: #d4edda;
                border-color: #c3e6cb;
                color: #155724;
                border-radius: 5px;
            }
        </style>
    </x-slot>


        <div class="app-layout-container d-flex flex-column min-vh-100">
            <div class="main-content flex-grow-1 d-flex justify-content-center align-items-center">
                <div class="row custom-row justify-content-center align-items-center">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title mb-4" style="font-weight: 600;">
                                    Forwarded Cases: {{ $totalForwarded }}
                                </h2>

                                @if (session('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
                                @endif

                                {{-- @if ($forwardedCases->isEmpty())
                                    <p class="text-muted">No forwarded cases found.</p>
                                @else
                                    <div class="dx-viewport demo-container" style="display: flex; justify-content-center; align-items: center;">
                                        <div class="table-responsive p-0 m-0" id="dataGridContainer"></div>
                                    </div>
                                @endif --}}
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
    @endsection

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', 'G-MEJMNHHFKH');
        </script>
        <script>
            $(document).ready(function() {
                const forwardedCases = @json($totalForwarded, JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

                const dataGrid = $('#dataGridContainer').dxDataGrid({
                    dataSource: forwardedCases,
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
                            width: 30,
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
                            width: 80,
                            visible: false
                        },
                        {
                            dataField: 'name',
                            caption: 'Name',
                            alignment: 'center',
                            width: 180
                        },
                        {
                            dataField: 'father_name',
                            caption: 'Father/Spouse Name',
                            alignment: 'center',
                            width: 150
                        },
                        {
                            dataField: 'cnic',
                            caption: 'CNIC',
                            alignment: 'center',
                            width: 116
                        },
                        {
                            dataField: 'phone',
                            caption: 'Phone',
                            alignment: 'center',
                            width: 100
                        },
                        {
                            dataField: 'district_name',
                            caption: 'District',
                            alignment: 'center',
                            width: 120
                        },
                        {
                            dataField: 'tehsil_name',
                            caption: 'Tehsil',
                            alignment: 'center',
                            width: 120
                        },
                        {
                            dataField: 'device_name',
                            caption: 'Device Applied',
                            alignment: 'center',
                            width: 280
                        },
                        // { dataField: 'dwru_status', caption: 'DWRU Status', alignment: 'center', width: 120 },
                        {
                            dataField: 'forwarded_at',
                            caption: 'Forwarded At',
                            alignment: 'center',
                            width: 100
                        },
                        // { dataField: 'forwarded_to_district', caption: 'Forwarded To District ID', alignment: 'center', width: 120 }
                    ],
                    headerFilter: {
                        visible: true,
                        allowSearch: true,
                        showRelevantValues: true
                    },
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
                        if (e.format === 'excel') {
                            const workbook = new ExcelJS.Workbook();
                            const worksheet = workbook.addWorksheet('Forwarded_Cases');
                            DevExpress.excelExporter.exportDataGrid({
                                component: e.component,
                                worksheet: worksheet,
                                autoFilterEnabled: true
                            }).then(function() {
                                workbook.xlsx.writeBuffer().then(function(buffer) {
                                    saveAs(new Blob([buffer], {
                                        type: 'application/octet-stream'
                                    }), 'Forwarded_Cases.xlsx');
                                });
                            });
                            e.cancel = true;
                        } else if (e.format === 'pdf') {
                            const {
                                jsPDF
                            } = window.jspdf;
                            const doc = new jsPDF({
                                orientation: 'landscape',
                                unit: 'pt',
                                format: 'a4'
                            });
                            DevExpress.pdfExporter.exportDataGrid({
                                jsPDFDocument: doc,
                                component: e.component,
                                indent: 10
                            }).then(() => {
                                doc.save('Forwarded_Cases.pdf');
                            });
                            e.cancel = true;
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
            });
        </script>
    @endpush
</x-app-layout>
