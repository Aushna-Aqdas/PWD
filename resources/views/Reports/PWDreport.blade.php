@extends('frontside.layouts.app')
@section('content')
    <!DOCTYPE html>
    <html>

    <head>
        <title>PWD Reports</title>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.css">
        <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

        <style>
            table {
                width: 100%;
                border-collapse: collapse;
                text-align: center;
            }

            th,
            td {
                border: 1px solid rgb(255, 255, 255);
                padding: 8px;
                background-color: #e4e1e1;
            }

            th {
                background-color: #f2f2f2;
            }

            .week-column {
            width: 450px; 
            }
            
            h4 {
            background-color: brown; 
            color: white; 
            text-align: center;
           
            border-radius: 10px; 
            padding: 10px;
            }

            .filter-container {
            display: flex; 
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            padding: 10px;  
            border-radius: 10px;
            width: 360px;
            background-color: rgb(134, 121, 121);
            color: white;
            border: 2px solid white; 
            }

            .filter-container label {
                margin-right: 10px;
            }

            .filter-container input, .filter-container button {
                background-color: rgb(255, 255, 255);
                color: black;
                border-radius: 5px;
                padding: 5px;
                margin-left: 5px;
                height: 30px;
            }
          
        </style>
    </head>

    <body>
        <div class="container justify-content-center mt-4 ">

            @php
                $total_applied = 0;
                $total_disabled = 0;
                $total_physically = 0;
                $total_hearing = 0;
                $total_visually = 0;
                $total_intellectually = 0;
                $total_hemophilia = 0;
                $total_not_disabled = 0;
                $first_week_type_total = 0;
                $second_week_type_total = 0;
                $third_week_type_total = 0;
                $fourth_week_type_total = 0;
                $fifth_week_type_total = 0;
                $all_weeks_total = 0;
            @endphp

            @php
                $total_applied =
                    $results[0]->count_01_07 +
                    $results[0]->count_08_14 +
                    $results[0]->count_15_21 +
                    $results[0]->count_22_28 +
                    $results[0]->count_29_31;
                $total_physically =
                    $results[0]->docform_6_7_01_07 +
                    $results[0]->docform_6_7_08_14 +
                    $results[0]->docform_6_7_15_21 +
                    $results[0]->docform_6_7_22_28 +
                    $results[0]->docform_6_7_29_31;
                $total_hearing =
                    $results[0]->docform_1_2_01_07 +
                    $results[0]->docform_1_2_08_14 +
                    $results[0]->docform_1_2_15_21 +
                    $results[0]->docform_1_2_22_28 +
                    $results[0]->docform_1_2_29_31;
                $total_visually =
                    $results[0]->docform_9_01_07 +
                    $results[0]->docform_9_08_14 +
                    $results[0]->docform_9_15_21 +
                    $results[0]->docform_9_22_28 +
                    $results[0]->docform_9_29_31;
                $total_intellectually =
                    $results[0]->docform_4_01_07 +
                    $results[0]->docform_4_08_14 +
                    $results[0]->docform_4_15_21 +
                    $results[0]->docform_4_22_28 +
                    $results[0]->docform_4_29_31;
                $total_hemophilia =
                    $results[0]->docform_3_01_07 +
                    $results[0]->docform_3_08_14 +
                    $results[0]->docform_3_15_21 +
                    $results[0]->docform_3_22_28 +
                    $results[0]->docform_3_29_31;
                $total_not_disabled =
                    $results[0]->assessmentreport_N_01_07 +
                    $results[0]->assessmentreport_N_08_14 +
                    $results[0]->assessmentreport_N_15_21 +
                    $results[0]->assessmentreport_N_22_28 +
                    $results[0]->assessmentreport_N_29_31;

                $first_week_type_total =
                    $results[0]->docform_6_7_01_07 +
                    $results[0]->docform_1_2_01_07 +
                    $results[0]->docform_9_01_07 +
                    $results[0]->docform_4_01_07 +
                    $results[0]->docform_3_01_07;
                $second_week_type_total =
                    $results[0]->docform_6_7_08_14 +
                    $results[0]->docform_1_2_08_14 +
                    $results[0]->docform_9_08_14 +
                    $results[0]->docform_4_08_14 +
                    $results[0]->docform_3_08_14;
                $third_week_type_total =
                    $results[0]->docform_6_7_15_21 +
                    $results[0]->docform_1_2_15_21 +
                    $results[0]->docform_9_15_21 +
                    $results[0]->docform_4_15_21 +
                    $results[0]->docform_3_15_21;
                $fourth_week_type_total =
                    $results[0]->docform_6_7_22_28 +
                    $results[0]->docform_1_2_22_28 +
                    $results[0]->docform_9_22_28 +
                    $results[0]->docform_4_22_28 +
                    $results[0]->docform_3_22_28;
                $fifth_week_type_total =
                    $results[0]->docform_6_7_29_31 +
                    $results[0]->docform_1_2_29_31 +
                    $results[0]->docform_9_29_31 +
                    $results[0]->docform_4_29_31 +
                    $results[0]->docform_3_29_31;

                $all_weeks_total =
                    $first_week_type_total +
                    $second_week_type_total +
                    $third_week_type_total +
                    $fourth_week_type_total +
                    $fifth_week_type_total;
            @endphp

                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <h4 id="report-heading">
                        Progress Report of DPMIS Portal For The Month
                        {{ $formattedDate }}
                    </h4>

                    <div class="filter-container">
                        <form action="{{ route('pwdreports') }}" method="GET">
                            <div class="row">
                                <div >
                                    <label for="month-year">Select Month:</label>
                                </div>
                                <div>
                                    <input type="month" id="month-year" name="month_year" class="form-control">
                                </div>
                                <div style="margin-left: 10px">
                                    <button type="submit" class="btn btn-primary">Set</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="btn-container mb-4">
                    <button id="download-pdf" class="btn btn-danger">Download PDF</button>
                    <button id="export-excel" class="btn btn-success">Export Excel</button>
                    
                </div>
                

                <table id="report-table">
                    <tr>
                        <th rowspan="2" colspan="2" class="week-column">Weeks No.</th>
                        <th rowspan="2" colspan="2">No. of Persons with Disabilities (PWDs) applied for disability
                            assessment</th>
                        <th colspan="6" rowspan="1">Declared as Disabled</th>
                        <th rowspan="2" colspan="2">Declared as Not Disabled</th>
                    </tr>
                    <tr>
                        <th>Physically Impaired Persons</th>
                        <th>Hearing Impaired Persons</th>
                        <th>Visually Impaired Persons</th>
                        <th>Intellectually Disabled Persons</th>
                        <th>Hemophilia / Non-Will brand</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td rowspan="1" colspan="2" class="week-column">1<sup>st</sup> Week</td>
                        <td colspan="2">{{ $results[0]->count_01_07 }}</td>
                        <td>{{ $results[0]->docform_6_7_01_07 }}</td>
                        <td>{{ $results[0]->docform_1_2_01_07 }}</td>
                        <td>{{ $results[0]->docform_9_01_07 }}</td>
                        <td>{{ $results[0]->docform_4_01_07 }}</td>
                        <td>{{ $results[0]->docform_3_01_07 }}</td>
                        <td><b>{{ $first_week_type_total }}</b></td>
                        <td>{{ $results[0]->assessmentreport_N_01_07 }}</td>
                    </tr>
                    <tr>
                        <td rowspan="1" colspan="2" class="week-column">2<sup>nd</sup> Week</td>
                        <td colspan="2">{{ $results[0]->count_08_14 }}</td>
                        <td>{{ $results[0]->docform_6_7_08_14 }}</td>
                        <td>{{ $results[0]->docform_1_2_08_14 }}</td>
                        <td>{{ $results[0]->docform_9_08_14 }}</td>
                        <td>{{ $results[0]->docform_4_08_14 }}</td>
                        <td>{{ $results[0]->docform_3_08_14 }}</td>
                        <td><b>{{ $second_week_type_total }}</b></td>
                        <td>{{ $results[0]->assessmentreport_N_08_14 }}</td>
                    </tr>
                    <tr>
                        <td rowspan="1" colspan="2" class="week-column">3<sup>rd</sup> Week</td>
                        <td colspan="2">{{ $results[0]->count_15_21 }}</td>
                        <td>{{ $results[0]->docform_6_7_15_21 }}</td>
                        <td>{{ $results[0]->docform_1_2_15_21 }}</td>
                        <td>{{ $results[0]->docform_9_15_21 }}</td>
                        <td>{{ $results[0]->docform_4_15_21 }}</td>
                        <td>{{ $results[0]->docform_3_15_21 }}</td>
                        <td><b>{{ $third_week_type_total }}</b></td>
                        <td>{{ $results[0]->assessmentreport_N_15_21 }}</td>
                    </tr>
                    <tr>
                        <td rowspan="1" colspan="2" class="week-column">4<sup>th</sup> Week</td>
                        <td colspan="2">{{ $results[0]->count_22_28 }}</td>
                        <td>{{ $results[0]->docform_6_7_22_28 }}</td>
                        <td>{{ $results[0]->docform_1_2_22_28 }}</td>
                        <td>{{ $results[0]->docform_9_22_28 }}</td>
                        <td>{{ $results[0]->docform_4_22_28 }}</td>
                        <td>{{ $results[0]->docform_3_22_28 }}</td>
                        <td><b>{{ $fourth_week_type_total }}</b></td>
                        <td>{{ $results[0]->assessmentreport_N_22_28 }}</td>
                    </tr>
                    <tr>
                        <td rowspan="1" colspan="2" class="week-column">5<sup>th</sup> Week (29,30,31)</td>
                        <td colspan="2">{{ $results[0]->count_29_31 }}</td>
                        <td>{{ $results[0]->docform_6_7_29_31 }}</td>
                        <td>{{ $results[0]->docform_1_2_29_31 }}</td>
                        <td>{{ $results[0]->docform_9_29_31 }}</td>
                        <td>{{ $results[0]->docform_4_29_31 }}</td>
                        <td>{{ $results[0]->docform_3_29_31 }}</td>
                        <td><b>{{ $fifth_week_type_total }}</b></td>
                        <td>{{ $results[0]->assessmentreport_N_29_31 }}</td>
                    </tr>
                    <tr>
                        <td rowspan="1" colspan="2" class="week-column"><b>Total</b></td>
                        <td colspan="2"><b>{{ $total_applied }}</b></td>
                        <td><b>{{ $total_physically }}</b></td>
                        <td><b>{{ $total_hearing }}</b></td>
                        <td><b>{{ $total_visually }}</b></td>
                        <td><b>{{ $total_intellectually }}</b></td>
                        <td><b>{{ $total_hemophilia }}</b></td>
                        <td><b>{{ $all_weeks_total }}</b></td>
                        <td><b>{{ $total_not_disabled }}</b></td>
                    </tr>
                </table>
        </div>

        <script>
            $(document).ready(function() {
                $('#reportTable').DataTable();
            });
        </script>
       
       <script>
        // Function to export table data to Excel
        $('#export-excel').on('click', function() {
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet('Progress Report');

            // Example: Fetching headers and rows from a table with id 'report-table'
            const headers = Array.from(document.querySelectorAll('#report-table th')).map(th => th.textContent.trim());
            const rows = Array.from(document.querySelectorAll('#report-table tbody tr')).map(tr => Array.from(tr.querySelectorAll('td')).map(td => td.textContent.trim()));

            // Adding headers and rows to Excel worksheet
            worksheet.addRow(headers);
            rows.forEach(row => worksheet.addRow(row));

            // Auto-sizing columns for better visibility
            worksheet.columns.forEach(column => {
                let maxLength = 0;
                column.eachCell({ includeEmpty: true }, cell => {
                    const columnLength = cell.value ? cell.value.toString().length : 10;
                    if (columnLength > maxLength) {
                        maxLength = columnLength;
                    }
                });
                column.width = maxLength < 10 ? 10 : maxLength + 2;
            });

            // Saving the workbook as Excel file
            workbook.xlsx.writeBuffer().then(buffer => {
                saveAs(new Blob([buffer]), 'Progress_Report.xlsx');
            });
        });

        // // Function to download table as PDF
        // $('#download-pdf').on('click', function() {
        //     const doc = new jsPDF({
        //         orientation: 'landscape'
        //     });

        //     // Example: Fetching headers and rows from a table with id 'report-table'
        //     const headers = Array.from(document.querySelectorAll('#report-table th')).map(th => th.textContent.trim());
        //     const rows = Array.from(document.querySelectorAll('#report-table tbody tr')).map(tr => Array.from(tr.querySelectorAll('td')).map(td => td.textContent.trim()));

        //     // Adding headers and rows to PDF document
        //     doc.autoTable({
        //         head: [headers],
        //         body: rows,
        //         styles: {
        //             cellPadding: 2,
        //             fontSize: 8,
        //             font: "helvetica",
        //             lineColor: 200,
        //             lineWidth: 0.1,
        //         },
        //         headStyles: {
        //             fillColor: [0, 0, 0],
        //             textColor: [255, 255, 255],
        //             fontStyle: 'bold',
        //         },
        //     });

        //     // Saving the PDF with a filename
        //     doc.save('Progress_Report.pdf');
        // });
    </script>

<script> 
    document.getElementById('download-pdf').addEventListener('click', () => { 
        const element = document.getElementById('report-table'); 
        const options = { 
            margin: [0.3, 0, 0, 0], // top, left, bottom, right (5px top margin)
            padding: [15, 5, 10, 5], // top, left, bottom, right (5px top margin)
            filename: 'Progress_Report.pdf', 
            image: { type: 'jpeg', quality: 1 }, 
            html2canvas: { scale: 1.5 }, 
            jsPDF: { 
                unit: 'in', 
                format: 'a4', 
                orientation: 'portrait'
            } 
        }; 
        
        const tdElements = element.querySelectorAll('td');
        const headElements =document.querySelectorAll('.heading');
        tdElements.forEach(td => {
            td.style.color = 'white';
        });
        
        
        setTimeout(() => {
            html2pdf().set(options).from(element).save();   
            
            // Reset text color to default (optional)
            tdElements.forEach(td => {
                td.style.color = 'black';
            });
         
        }, 1000); 
       
    }); 
</script>
    
    </body>

    </html>
@endsection
