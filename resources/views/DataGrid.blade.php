<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Export</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha384-vtXRMe3mGCbOeY7l30aIg8H9p3GdeSe4IFlP6G8JMa7o7lXvnz3GFKzPxzJdPfGK" crossorigin="anonymous"></script>
    <!-- DevExtreme CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn3.devexpress.com/jslib/21.2.6/css/dx.light.css" />

    <!-- JSZip -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.6.0/jszip.min.js"></script>

    <!-- DevExtreme JS -->
    <script src="https://cdn3.devexpress.com/jslib/21.2.6/js/dx.all.js"></script>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Other Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.17/jspdf.plugin.autotable.min.js"></script>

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
</head>

<body>
    <div class="container">
        <div class="row mt-2" style="margin-left:5px;display:flex;justify-content:flex-end;">
            <button id="export-button" style="background:#395787; color: white; border: none; margin-right: 16px; padding: 5px;">
                Export to Excel
            </button>

            <button id="download-pdf" style="background:#395787; color:white; border:none; margin-right:32px; padding: 5px;">
                Download PDF
            </button>
        </div>

        <div class="dx-viewport demo-container">
            <div class="table-responsive p-0 m-4" id="gridContainer"></div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            function createColumns(data) {
                if (data.length === 0) return [];

                const keys = Object.keys(data[0]);

                return keys.map(key => ({
                    dataField: key,
                    caption: key.charAt(0).toUpperCase() + key.slice(1), // Capitalize the first letter of each header
                    dataType: 'string',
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
                }));
            }

            // Example usage
            var data = @json($data); // Replace with your actual data
            var columns = createColumns(data);
            

            const dataGrid = $('#gridContainer').dxDataGrid({
                dataSource: @json($data),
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
                    highlightCaseSensitive: true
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
                columns: columns,
                headerFilter: {
                    visible: true,
                    allowSearch: true,
                    showRelevantValues: true
                },
                export: {
                    enabled: false
                }
            }).dxDataGrid('instance');

            $('#export-button').on('click', function() {
                // Create a new workbook and add a worksheet
                const workbook = new ExcelJS.Workbook();
                const worksheet = workbook.addWorksheet('Exported Data');

                // Access the dxDataGrid instance
                const dataGrid = $('#gridContainer').dxDataGrid('instance');

                // Get columns and data source from the grid
                const columns = dataGrid.option('columns');
                const dataSource = dataGrid.option('dataSource');

                // Add header row to the worksheet
                const headers = columns.map(col => col.caption || col.dataField);
                worksheet.addRow(headers);

                // Add data rows to the worksheet
                dataSource.forEach(row => {
                    // Add each row of data
                    const rowData = columns.map(col => row[col.dataField] || '');
                    worksheet.addRow(rowData);
                });

                // Auto-size columns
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

                // Export to Excels
                workbook.xlsx.writeBuffer().then(buffer => {
                    saveAs(new Blob([buffer], {
                        type: 'application/octet-stream'
                    }), 'exported_data.xlsx');
                }).catch(error => {
                    console.error('Error generating the Excel file:', error);
                });
            });

            $('#download-pdf').on('click', function() {
                // Initialize jsPDF and set the format
                const {
                    jsPDF
                } = window.jspdf;
                const doc = new jsPDF({
                    format: 'a3'
                });

                // Access the dxDataGrid instance
                const dataGrid = $('#gridContainer').dxDataGrid('instance');

                // Get columns and data source from the grid
                const columns = dataGrid.option('columns');
                const dataSource = dataGrid.option('dataSource');

                // Add header row to the PDF
                const headers = columns.map(col => col.caption || col.dataField);

                // Prepare data rows
                const preparedRows = dataSource.map(row => {
                    return columns.map(col => row[col.dataField] || '');
                });

                // Generate PDF with autoTable
                doc.autoTable({
                    head: [headers],
                    body: preparedRows,
                    styles: {
                        cellPadding: 2,
                        fontSize: 8,
                        font: "helvetica",
                        lineColor: 200,
                        lineWidth: 0.1
                    },
                    headStyles: {
                        fillColor: [0, 0, 0],
                        textColor: [255, 255, 255],
                        fontStyle: 'bold'
                    }
                });

                // Save the generated PDF
                doc.save('exported_data.pdf');
            });
        });
    </script>
</body>

</html>
