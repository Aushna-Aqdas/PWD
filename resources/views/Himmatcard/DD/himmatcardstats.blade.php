@extends('frontside.layouts.app')
@section('content')
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                         {{-- <link type="text/css" href="{{ asset('http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600') }}" rel='stylesheet'> --}}
                        {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous"> --}}
                        {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> --}}
                        <link rel="icon" type="image/x-icon" href="/images/BM/64.png" /> 
                         <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
                         <!-- Google tag (gtag.js) -->
 {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>  --}}


                        <style>
                            table {
                                border-collapse: collapse;
                                width: 100%;
                            }

                            th, td {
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
                            #container{
                                width:80%;
                                margin-left:15%;
                            }

                            #loader{
                                border: 5px solid #f3f3f3;
                                border-radius: 50%;
                                border-top: 5px solid rgb(0, 145, 255);
                                width: 50px;
                                height: 50px;
                                animation: spin .5s linear infinite;
                                display: none;
                                margin: auto;
                                margin-bottom: 10px !important;
                            }
                            @keyframes spin {
                                0% { transform: rotate(0deg); }
                                100% { transform: rotate(360deg); }
                            }
                            table th {
        padding: 8px !important;
        font-size: 12px !important;
        font-family: 'Roboto', sans-serif !important;
    }
    table td {
        padding: 5px !important; 
        margin: 0;
        font-family: 'Roboto', sans-serif !important;
    }
                        </style>
                    </head>
                    <body>
                        <div class="container-fluid" id="container">
                            <div class="row mt-2" style="margin-left:5px;display:flex;justify-content:flex-end;">
                                
                                <button id="export-button" style="float: right; background:#395787; color: white; border: none; margin-right: 16px;padding:5px;float: right;">
                                    Export to Excel

                                  </button>
                    
                                <button  id="download-pdf" style="float: right;background:#395787 !important;color:white;border:none;margin-right:32px !important;padding:5px;">Download PDF</button>
                            </div>

                            <div class="card mt-2" style="margin-bottom:100px;" id="content">
                                <div style="width:100%;display:flex;flex-direction:row">
                                        <div class="col-md-12" style="margin:0;padding:0;">
                                            {{-- <div class="card">
                                            </div> --}}
                                            <div class="progresstable">
                                                <table class="table table-bordered text-center" id="table">
                                                    <thead class="text-white" style="background-color:#395787 !important; position: sticky; top: 0; z-index: 1; width:100%;">
                                                        <tr>
                                                            <th colspan="3" rowspan="2" style="text-align: center;">District/Tehsil</th>
                                                            <th colspan="2" rowspan="2" style="text-align: center;">Certified PWD`s</th>
                                                            <th colspan="6" rowspan="1" style="text-align: center;">PWD`s PMT Score</th>
                                                            <th colspan="2" rowspan="2" style="text-align: center;">Not Fit to Work</th>
                                                            <th colspan="2" rowspan="2" style="text-align: center;">PWD`s Updated Data</th>
                                                            <th colspan="10" rowspan="1" style="text-align: center;">PWD`s Availed Services</th>
                                                            <th colspan="4" rowspan="1" style="text-align: center;">Eligible PWD's</th>
                                                            
                                                            <th colspan="2" rowspan="2" style="text-align: center;">PWD`s Verification</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" style="text-align: center;">0 to 26</th>
                                                            <th colspan="2" style="text-align: center;">27 to 32</th>
                                                            <th colspan="2" style="text-align: center;">33 to 37</th>
                                                            <th colspan="2" style="text-align: center;">PSPA</th>
                                                            <th colspan="2" style="text-align: center;">BISP</th>
                                                            <th colspan="2" style="text-align: center;">ZAKAT</th>
                                                            <th colspan="2" style="text-align: center;">JOB</th>
                                                            <th scope="col" colspan="2" style="text-align: center;">PWD`s Beneficiary
                                                                <br>
                                                                <span style="font-size: 12px;">(Having Unique CNIC)</span>
                                                            </th>
                                                            <th colspan="2" style="text-align: center;">Women PWD's</th>
                                                            <th colspan="2" style="text-align: center;">Total PWD's</th>
                                                        </tr>
                                                    </thead>
                                                    
                                                    <tbody id="table-body">
                                                    </tbody>
                                                </table>
                                                <div id="loader"></div>
                                            </div>
                                        </div>
                                    
                                </div>
                            </div>
                        
                            {{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
                            <script>
                                var auth_district = {{auth()->user()->district}};
                                console.log(auth_district);
                                document.addEventListener("DOMContentLoaded", function() {
                                    $(document).ready(function() {
                                        $('#loader').show();
                                        $.ajax({
                                            url: 'https://dpmis.punjab.gov.pk/api/pwd_himmatcard_stats_board_district',
                                            method: 'GET',
                                            success: function(response) {
                                                console.log(response);
                                                $('#loader').hide();
                                                var tableBody = '';
                                                response.forEach(function(district) {
                                                    if(district.dis_district_id == auth_district){

                                                        tableBody += '<tr class="expandable-row" data-district-id="' + district.dis_district_id + '">';
                                                            tableBody += '<td class="toggle firstd" style="cursor: pointer;" colspan="3">' + district.dis_district_name + '<span class="arrow">▶</span></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_score_less_than_37_99 + '</td>'; //fix
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_score_between_0_and_26_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_score_between_27_and_32_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_score_between_33_and_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_notfit_score_less_than_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_update_score_less_than_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_HamQadam_score_less_than_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_kafalatprograme_score_less_than_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_Zakat_score_less_than_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_job_score_less_than_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_beneficiary_score_less_than_37_99 + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">'+district.dis_female_elig_score_less_than_37_99+'</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + district.dis_elig_score_less_than_37_99 + '</td>';
                                                    
                                                    tableBody += '<td colspan="2" style="text-align: center;"><a href="/DD/verifier-stats/'+district.dis_district_id+'">' + district.dis_verify_score_less_than_37_99 + '</a></td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + 0 + '</td>';
                                                    tableBody += '</tr>';

                                                    district.boards.forEach(function(board) {
                                                        tableBody += '<tr class="expanded-info mboard-row-' + district.dis_district_id + '" style="display: none; background:#dddddd;">';
                                                        tableBody += '<td colspan="3">' + board.mboard_name + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.score_less_than_37_99 + '</td>'; 
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.score_between_0_and_26_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.score_between_27_and_32_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.score_between_33_and_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.notfit_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.update_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.HamQadam_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.kafalatprograme_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.Zakat_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.job_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.beneficiary_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">'+board.female_elig_score_less_than_37_99+'</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;">' + board.elig_score_less_than_37_99 + '</td>';
                                                        tableBody += '<td colspan="2" style="text-align: center;"><a href="/DD/verifier-stats/'+district.dis_district_id+'/'+board.mboard_name+'">' + board.verify_score_less_than_37_99 + '</a></td>';
                                                        // tableBody += '<td colspan="2" style="text-align: center;">' + 0 + '</td>';
                                                        tableBody += '</tr>';
                                                    });
                                                }
                                                });

                                                $('#table-body').html(tableBody);

                                                $('.expandable-row').on('click', function() {
                                                    var districtId = $(this).data('district-id');
                                                    var mboardRows = $('.mboard-row-' + districtId);
                                                    mboardRows.toggle();

                                                    var arrow = $(this).find('.arrow');
                                                    arrow.text(arrow.text() == "▶" ? "▼" : "▶");
                                                });
                                            },
                                            error: function(error) {
                                                $('#loader').hide();
                                                alert('Failed to fetch data');
                                            }
                                        });
                                    });
                                });
                            </script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
                            <script>
                                document.getElementById('export-button').addEventListener('click', () => {
                                    // Get the content of the table
                                    const table = document.querySelector('#content table');
                                    const worksheet = XLSX.utils.table_to_sheet(table);
                        
                                    // Create a new workbook
                                    const workbook = XLSX.utils.book_new();
                                    XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
                        
                                    // Save the workbook as an Excel file
                                    XLSX.writeFile(workbook, 'current_page_content.xlsx');
                                });
                            </script>
                            <script> 
                                document.getElementById('download-pdf').addEventListener('click', () => { 
                                    const element = document.getElementById('content'); 
                                    const options = { 
                                        margin: [0.2, 0, 0, 0], // top, left, bottom, right (5px top margin)
                                        padding: [10, 5, 10, 5], // top, left, bottom, right (5px top margin)
                                        filename: 'GFG.pdf', 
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
                    </body>
                    </html>
                    @endsection
                </div>
            </div>
        </div>

    