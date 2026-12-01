@extends('frontside.layouts.app')
@section('content')
    <!DOCTYPE html>
    <html>

    <head>
        <title>PWD's PMT Score</title>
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

            .filter-container input,
            .filter-container button {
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
            <div class="col-12">
                <div style=" align-items: center; justify-content: space-between;">
                    <h4 id="report-heading">
                        BISP PMT SCORE AFTER 24-06-2024
                    </h4>
                </div>
                <div class="row">

                    <div class="col-xl-6 col-lg-6">
                        <div id="pmtscore_summary" class="card card-stats m-1" style="">
                            <div class="card-body">
                                <div class="row mt-2">
                                    <div class="col-auto" >
                                        <div class="icon icon-shape bg-primary text-white rounded-circle shadow p-3"
                                            style="border: 1px solid black; ">
                                            <img src="{{ asset('assets/img/social_care.png') }}" style="height: 80px;  text-align: center;"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div style=" align-items: center; justify-content: space-between;">
                                            <h5 style=" text-align: center;">BISP PMT Score </h5>
                                            <h6 style=" text-align: center;">NOT FIT TO WORK (NFTW)</h6>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-secondary"><i class="fa fa-arrow-right"></i> WITH PMT SCORE:
                                    <b id="pmtscore_fit_no">{{ $pmt[0]->withPMTNFTW }}</b>
                                </span>
                                <br>
                                <span class="text-primary"><i class="fa fa-arrow-right"></i> WITH OUT PMT SCORE:
                                    <b id="pmtscore_fit_null">{{ $pmt[0]->withoutPMTNFTW }}</b>
                                </span>
                            </div>
                        </div>
    
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div id="pmtscore_summary" class="card card-stats m-1" style="">
                            <div class="card-body">
                                <div class="row mt-2">
                                    <div class="col-auto" >
                                        <div class="icon icon-shape bg-primary text-white rounded-circle shadow p-3"
                                            style="border: 1px solid black; ">
                                            <img src="{{ asset('assets/img/social_care.png') }}" style="height: 80px;  text-align: center;"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div style=" align-items: center; justify-content: space-between;">
                                            <h5 style=" text-align: center;">BISP PMT Score </h5>
                                            <h6 style=" text-align: center;">FIT TO WORK (FTW)</h6>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-secondary"><i class="fa fa-arrow-right"></i> WITH PMT SCORE:
                                    <b id="pmtscore_fit_no">{{ $pmt[0]->withPMTYFTW }}</b>
                                </span>
                                <br>
                                <span class="text-primary"><i class="fa fa-arrow-right"></i> WITH OUT PMT SCORE:
                                    <b id="pmtscore_fit_null">{{ $pmt[0]->withoutPMTYFTW }}</b>
                                </span>
                            </div>
                        </div>
    
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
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
                    <h4 style=" align-items: center; justify-content: space-between;">
                        <b>{{ now()->format('d-m-Y') }}</b><br><b>Total PWD`s with PMT Score</b>
                    </h4>
                <div class="btn-container mb-4">
                    {{-- <button id="download-pdf" class="btn btn-danger">Download PDF</button> --}}
                    <button id="export-excel" class="btn btn-success">Export Excel</button>
                </div>
                <table id="report-table">
                    <tr>
                        <th colspan="2" class="week-column">PMT Score</th>
                        <th colspan="2">Total PWD`s Certified</th>
                        <th colspan="2">Total Fittowork = Yes</th>
                        <th colspan="2">Total Fittowork = No</th>
                        <th colspan="2">Total Fittowork = Not Defined</th>
                    </tr>
                    <tr>
                        <td colspan="2" class="week-column"><b>Less Than 0</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->negative_scores }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->yestfit_negative_scores }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notfit_negative_scores }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notdefine_fit_negative_scores }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="week-column"><b>0-26</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->score_between_0_and_26_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->yestfit_score_between_0_and_26_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notfit_score_between_0_and_26_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notdefine_fit_score_between_0_and_26_99 }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="week-column"><b>27-32</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->score_between_27_and_32_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->yestfit_score_between_27_and_32_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notfit_score_between_27_and_32_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notdefine_fit_score_between_27_and_32_99 }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="week-column"><b>33-37</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->score_between_33_and_37_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->yestfit_score_between_33_and_37_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notfit_score_between_33_and_37_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notdefine_fit_score_between_33_and_37_99 }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="week-column"><b>38-44</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->score_between_38_and_44_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->yestfit_score_between_38_and_44_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notfit_score_between_38_and_44_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notdefine_fit_score_between_38_and_44_99 }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="week-column"><b>45 and above</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->score_greater_than_44_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->yestfit_score_greater_than_44_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notfit_score_greater_than_44_99 }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notdefine_fit_score_greater_than_44_99 }}</b></td>
                    </tr>
                    <tr>
                        @php
                            $total_pmt = $pmthold[0]->negative_scores+$pmthold[0]->score_between_0_and_26_99+$pmthold[0]->score_between_27_and_32_99+$pmthold[0]->score_between_33_and_37_99+$pmthold[0]->score_between_38_and_44_99+$pmthold[0]->score_greater_than_44_99;
                            $total_yestfit_pmt = $pmthold[0]->yestfit_negative_scores+$pmthold[0]->yestfit_score_between_0_and_26_99+$pmthold[0]->yestfit_score_between_27_and_32_99+$pmthold[0]->yestfit_score_between_33_and_37_99+$pmthold[0]->yestfit_score_between_38_and_44_99+$pmthold[0]->yestfit_score_greater_than_44_99;
                            $total_notfit_pmt = $pmthold[0]->notfit_negative_scores+$pmthold[0]->notfit_score_between_0_and_26_99+$pmthold[0]->notfit_score_between_27_and_32_99+$pmthold[0]->notfit_score_between_33_and_37_99+$pmthold[0]->notfit_score_between_38_and_44_99+$pmthold[0]->notfit_score_greater_than_44_99;
                            $total_notdefined_pmt = $pmthold[0]->notdefine_fit_negative_scores+$pmthold[0]->notdefine_fit_score_between_0_and_26_99+$pmthold[0]->notdefine_fit_score_between_27_and_32_99+$pmthold[0]->notdefine_fit_score_between_33_and_37_99+$pmthold[0]->notdefine_fit_score_between_38_and_44_99+$pmthold[0]->notdefine_fit_score_greater_than_44_99;
                        @endphp
                        <td colspan="2" class="week-column"><b>Total Certified PWD`s with PMT</b></td>
                        <td colspan="2"><b>{{ $total_pmt }}</b></td>
                        <td colspan="2"><b>{{ $total_yestfit_pmt }}</b></td>
                        <td colspan="2"><b>{{ $total_notfit_pmt }}</b></td>
                        <td colspan="2"><b>{{ $total_notdefined_pmt }}</b></td>
                    </tr>
                    <tr>
                        @php
                            $notexist = $pmthold[0]->yestfit_cnic_does_not_exist+$pmthold[0]->notfit_cnic_does_not_exist+$pmthold[0]->notdefine_fit_cnic_does_not_exist;
                        @endphp
                        <td colspan="2" class="week-column"><b>PWD`s not registered in BISP (Not Found)</b></td>
                        <td colspan="2"><b>{{ $notexist }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->yestfit_cnic_does_not_exist }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notfit_cnic_does_not_exist }}</b></td>
                        <td colspan="2"><b>{{ $pmthold[0]->notdefine_fit_cnic_does_not_exist }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="week-column"><b>Total Certified PWD's</b></td>
                        @php
                            $total = $pmthold[0]->cnic_does_not_exist+ $total_pmt;
                        @endphp
                        <td colspan="8"><b>{{ $total }}</b></td>
                    </tr>
                </table>
                
                        <script>
                            $(document).ready(function() {
                                $('#reportTable').DataTable();
                            });
                        </script>
                           
                           <script>
                            $('#export-excel').on('click', function() {
                                const workbook = new ExcelJS.Workbook();
                                const worksheet = workbook.addWorksheet('PMT Score Report');
            
                                // Fetching headers and rows from the table
                                const table = document.getElementById('report-table');
                                const headers = table.querySelectorAll('th');
                                const rows = table.querySelectorAll('tr');
            
                                // Adding headers to the Excel sheet
                                let headerRow = [];
                                headers.forEach(header => {
                                    headerRow.push(header.textContent.trim());
                                });
                                worksheet.addRow(headerRow);
            
                                // Adding rows to the Excel sheet
                                rows.forEach(row => {
                                    let rowData = [];
                                    row.querySelectorAll('td').forEach(cell => {
                                        rowData.push(cell.textContent.trim());
                                    });
                                    worksheet.addRow(rowData);
                                });
            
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
            
                                // Save the workbook as Excel file
                                workbook.xlsx.writeBuffer().then(buffer => {
                                    saveAs(new Blob([buffer]), 'Progress_Report.xlsx');
                                });
                            });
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
                    </div>
                </div>
                
            </div>
        </div>
    </body>

    </html>
@endsection
