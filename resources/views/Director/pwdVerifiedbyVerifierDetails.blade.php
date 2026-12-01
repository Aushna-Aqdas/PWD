<x-app-layout>
    <x-slot name="header">
        <!-- Add your header content here, if any -->
    </x-slot>

    @section('content')

    <head>
        <link type="text/css" href="http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600" rel='stylesheet'>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="icon" type="image/x-icon" href="/images/BM/64.png" />

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- JSZip -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.6.0/jszip.min.js"></script>

        <!-- DevExtreme -->
        <link rel="stylesheet" type="text/css" href="https://cdn3.devexpress.com/jslib/21.2.6/css/dx.light.css" />
        <script src="https://cdn3.devexpress.com/jslib/21.2.6/js/dx.all.js"></script>


        <!-- Bootstrap Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

        <!-- Other Libraries -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


        <!-- Your Custom Scripts -->
        <!-- Add any custom scripts here -->

    </head>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #397a87;
            color: white;
        }

        .arrow {
            font-size: 10px;
        }

        #loader {
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid rgb(0, 145, 255);
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            display: none;
            margin: auto;
        }

        table th {
            padding: 8px !important;
            font-size: 12px !important;
            font-family: 'Roboto', sans-serif !important;
        }

        table td {
            font-size: 12px !important;
            padding: 5px !important;
            margin: 0;
            font-family: 'Roboto', sans-serif !important;
        }
    </style>

    <body>
        <div class="container">
            <div class="row mt-2" style="margin-left:5px;display:flex;justify-content:flex-end;">

                <button id="export-button" style="float: right; background:#395787; color: white; border: none; margin-right: 16px;padding:5px;float: right;">
                    Export to Excel
                </button>

                <button id="download-pdf" style="float: right;background:#395787 !important;color:white;border:none;margin-right:32px !important;padding:5px;">Download PDF</button>
            </div>

            <div class="dx-viewport demo-container">
                <div class="table-responsive p-0 m-4" id="gridContainer">
                </div>
            </div>


        </div>
        </div>


        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
        <script src="https://cdn3.devexpress.com/jslib/20.2.6/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.17/jspdf.plugin.autotable.min.js"></script>




        <script>
            //window.jsPDF = window.jspdf.jsPDF;
            $(document).ready(function() {
                const dataGrid = $('#gridContainer').dxDataGrid({
                    dataSource: @json($data),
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
                            dataField: 'Pwdname',
                            caption: 'PWD Name',
                            dataType: 'string',
                            alignment: 'left',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'cnic',
                            caption: 'CNIC',
                            dataType: 'string',
                            alignment: 'left',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'regnum',
                            caption: 'PCRDP#',
                            dataType: 'string',
                            alignment: 'left',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'phone',
                            caption: 'Phone',
                            dataType: 'string',
                            alignment: 'left',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'verification_status',
                            caption: 'Status',
                            alignment: 'left',
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'district_name',
                            caption: 'District',
                            alignment: 'left',
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'name',
                            caption: 'Verified By',
                            alignment: 'left',
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                    ],
                    headerFilter: {
                        visible: true,
                        allowSearch: true,
                        showRelevantValues: true,
                    },
                    export: {
                        enabled: false,
                    },

                }).dxDataGrid('instance');

                const district = @json($district);

                $('#export-button').prop('disabled', true); 

                
                const rows = dataGrid.option('dataSource');
                if (rows.length > 0) {
                    $('#export-button').prop('disabled', false); 
                }

                $('#export-button').on('click', function() {
                    console.log('Clicked');
                    const workbook = new ExcelJS.Workbook();
                    const worksheet = workbook.addWorksheet(`${district}VerifiedPwd's`);


                    const headers = dataGrid.option('columns').map(col => col.caption);

                    const keyMapping = {
                        'PWD Name': 'Pwdname',
                        'CNIC': 'cnic',
                        'PCRDP#': 'regnum',
                        'Phone': 'phone',
                        'Status': 'verification_status',
                        'District': 'district_name',
                        'Verified By': 'name'

                    };


                    function getDataValue(row, header) {
                        const key = keyMapping[header];
                        return key ? row[key] : '';
                    }

                    worksheet.addRow(headers);


                    const rows = dataGrid.option('dataSource');

                    rows.forEach((row, rowIndex) => {

                        const rowData = headers.map(header => {
                            if (header === 'Sr. No.') {
                                return rowIndex + 1;
                            } else {

                                return getDataValue(row, header);
                            }
                        });
                        worksheet.addRow(rowData);
                    });

                    worksheet.columns.forEach(column => {
                        let maxLength = 0;
                        column.eachCell({
                            includeEmpty: true
                        }, cell => {
                            const columnLength = cell.value ? cell.value.toString().length : 10;
                            if (columnLength > maxLength) {
                                maxLength = columnLength;
                            }
                        });
                        column.width = maxLength < 10 ? 10 : maxLength + 2;
                    });


                    workbook.xlsx.writeBuffer().then((buffer) => {
                        saveAs(new Blob([buffer], {
                            type: 'application/octet-stream'
                        }), `${district}VerifiedPwd's.xlsx`);
                    });
                });



                $('#download-pdf').prop('disabled', true); 

                
                if (rows.length > 0) {
                    $('#download-pdf').prop('disabled', false); 
                }

                $('#download-pdf').on('click', function() {
                    console.log('Clicked');
                    window.jsPDF = window.jspdf.jsPDF;
                    const doc = new jsPDF({
                        format: 'a3',
                    });


                    const headers = dataGrid.option('columns').map(col => col.caption);


                    const rows = dataGrid.option('dataSource');

                    // Prepare data with serial numbers
                    const preparedRows = rows.map((row, index) => {
                        const rowData = headers.map(header => {
                            if (header === 'Sr. No.') {
                                return index + 1; // Serial number
                            } else {
                                const keyMapping = {
                                    'PWD Name': 'Pwdname',
                                    'CNIC': 'cnic',
                                    'PCRDP#': 'regnum',
                                    'Phone': 'phone',
                                    'Status': 'verification_status',
                                    'District': 'district_name',
                                    'Verified By': 'name'
                                };
                                const key = keyMapping[header] || header;
                                return row[key] || '';
                            }
                        });
                        return rowData;
                    });

                    // Add headers to the PDF
                    doc.autoTable({
                        head: [headers],
                        body: preparedRows,
                        styles: {
                            cellPadding: 2,
                            fontSize: 8,
                            font: "helvetica",
                            lineColor: 200,
                            lineWidth: 0.1,
                        },
                        headStyles: {
                            fillColor: [0, 0, 0],
                            textColor: [255, 255, 255],
                            fontStyle: 'bold',
                        },
                    });


                    doc.save(`${district}VerifiedPwd's.pdf`);
                });




            }).dxDataGrid('instance');
        </script>
        </div>
    </body>

    @endsection


</x-app-layout>