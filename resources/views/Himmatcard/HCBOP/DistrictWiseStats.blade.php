<x-app-layout>
    <x-slot name="header">
        <!-- Your header content goes here -->
    </x-slot>

    @section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">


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

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://cdn3.devexpress.com/jslib/22.1.4/css/dx.light.css" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/22.1.4/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
        <script src="https://cdn3.devexpress.com/jslib/20.2.6/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.17/jspdf.plugin.autotable.min.js"></script>


        <script>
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
                        visible: false,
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
                                const pageIndex = dataGrid.pageIndex();
                                const pageSize = dataGrid.pageSize();
                                const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                $('<div>')
                                    .text(rowIndex)
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'name',
                            caption: 'District',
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
                            dataField: 'NumberOfActive',
                            caption: 'Number Of Active Accounts',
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
                            dataField: 'NumberOfGenerated',
                            caption: 'Number Of Cards Generated',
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

                $('#export-button').on('click', function() {
                    console.log('Clicked');
                    const workbook = new ExcelJS.Workbook();
                    const worksheet = workbook.addWorksheet('District_Stats');

                    const headers = dataGrid.option('columns').map(col => col.caption);

                    const keyMapping = {
                        'District': 'name',
                        'Number Of Active Accounts': 'NumberOfActive',
                        'Number Of Cards Generated': 'NumberOfGenerated',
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
                        }), 'District_Stats.xlsx');
                    });
                });

                $('#download-pdf').on('click', function() {
                    console.log('Clicked');
                    window.jsPDF = window.jspdf.jsPDF;
                    const doc = new jsPDF('p', 'mm', 'a4');
                    

                    const headers = dataGrid.option('columns').map(col => col.caption);

                    const rows = dataGrid.option('dataSource');

                    const preparedRows = rows.map((row, index) => {
                        const rowData = headers.map(header => {
                            if (header === 'Sr. No.') {
                                return index + 1;
                            } else {
                                const keyMapping = {
                                    'District': 'name',
                                    'Number Of Active Accounts': 'NumberOfActive',
                                    'Number Of Cards Generated': 'NumberOfGenerated',
                                };
                                const key = keyMapping[header] || header;
                                return row[key] || '';
                            }
                        });
                        return rowData;
                    });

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

                    doc.save('District_Stats.pdf');
                });
            });
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script>
        </div>
    </body>
    @endsection

    <!-- Your main content goes here -->
</x-app-layout>