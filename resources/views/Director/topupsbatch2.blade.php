@php
    $isDebit = ($mode ?? 'topup') === 'debit';
    $title   = $isDebit ? 'Debit' : 'Successful TOPUP';
    $fileKey = $isDebit ? 'Debit' : 'Successful_Topup';
@endphp

<x-app-layout>
    <x-slot name="header">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')
                        <div class="">
                            <header style="background-color:#2d3748;;  padding : 5px;">
                        </div>
                        <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">

                            <head>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />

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

                            </header>

                            <div class="container-fluid mt-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h1 class="pt-3 text-center font-bold font-up danger-text">
                                                    {{ $title }}
                                                </h1>
                                            </div>
                                        </div>
                                        <div class="dx-viewport demo-container"
                                            style="display: flex; justify-content: center; align-items: center;">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                </p>
                                &nbsp;
                            </div>

                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
                            <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }
                            </style>
                            <script>
                                // Common cell template (wrap text, no truncation)
                                function wrapCell(container, options) {
                                    $('<div>')
                                        .text(options.value)
                                        .css({
                                            whiteSpace: 'normal',
                                            overflow: 'visible',
                                            textOverflow: 'unset'
                                        })
                                        .appendTo(container);
                                }

                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($topups),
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

                                    columns: [{
                                            caption: 'Sr. No.',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            width: 60,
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
                                            alignment: 'center',
                                            caption: 'Name',
                                            calculateCellValue: function(data) {
                                                return data.name;
                                            },
                                            cssClass: 'bullet',
                                            cellTemplate: wrapCell
                                        },
                                        {
                                            caption: 'Father Spouse Name',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            calculateCellValue: function(data) {
                                                return data.father_spouse_name;
                                            },
                                            cellTemplate: wrapCell
                                        },
                                        {
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            cellTemplate: wrapCell
                                        },
                                        {
                                            dataField: 'phone',
                                            caption: 'Phone',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            cellTemplate: wrapCell
                                        },
                                        {
                                            dataField: 'debit',
                                            caption: 'Debit Status',
                                            // Debit report mein sab "Yes" hote hain, isliye hide
                                            visible: {{ $isDebit ? 'false' : 'true' }},
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            cellTemplate: wrapCell
                                        },
                                        {
                                            dataField: 'date',
                                            caption: 'Date',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            cellTemplate: wrapCell
                                        },
                                        {
                                            dataField: 'tehsil',
                                            caption: 'Tehsil',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            cellTemplate: wrapCell
                                        },
                                        {
                                            dataField: 'district',
                                            caption: 'District',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            cellTemplate: wrapCell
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
                                        allowExportSelectedData: true,
                                    },
                                    onExporting: function(e) {
                                        var workbook = new ExcelJS.Workbook();
                                        var worksheet = workbook.addWorksheet('Data');

                                        DevExpress.excelExporter.exportDataGrid({
                                            component: e.component,
                                            worksheet: worksheet,
                                            autoFilterEnabled: true
                                        }).then(function() {
                                            workbook.xlsx.writeBuffer().then(function(buffer) {
                                                saveAs(new Blob([buffer], { type: 'application/octet-stream' }), '{{ $fileKey }}.xlsx');
                                            });
                                        });
                                        e.cancel = true;
                                    },
                                    toolbar: {
                                        items: [
                                            'exportButton',
                                            {
                                                widget: 'dxButton',
                                                options: {
                                                    icon: 'exportpdf',
                                                    text: 'Export to PDF',
                                                    onClick: function() {
                                                        const { jsPDF } = window.jspdf;
                                                        const doc = new jsPDF();
                                                        DevExpress.pdfExporter.exportDataGrid({
                                                            jsPDFDocument: doc,
                                                            component: dataGrid
                                                        }).then(() => {
                                                            doc.save('{{ $fileKey }}.pdf');
                                                        });
                                                    }
                                                }
                                            }
                                        ]
                                    }
                                }).dxDataGrid('instance');
                            </script>

                        </div>
                    @endsection
                </div>
            </div>
</x-app-layout>