<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')
                    <!DOCTYPE html>
                    <html lang="en">

                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <link type="text/css" href="{{ asset('http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600') }}" rel='stylesheet'>
                        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                        <link rel="icon" type="image/x-icon" href="/images/BM/64.png" />
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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

                            #loader2 {
                                border: 16px solid #f3f3f3;
                                border-radius: 50%;
                                border-top: 16px solid rgb(0, 145, 255);
                                width: 120px;
                                height: 120px;
                                animation: spin 2s linear infinite;
                                display: none;
                                margin: auto;
                            }

                            .chart-container {
                                position: relative;
                                margin: auto;
                                height: 300px;
                                /* Set explicit height */
                                width: 300px;
                                /* Set explicit width */
                            }

                            h5 {
                                display: none;
                            }

                            canvas {
                                display: block;
                            }

                            #charts {
                                display: none;
                            }
                        </style>
                    </head>

                    <body>
                        <div class="container-fluid">
                            <div class="card" style="margin-bottom:100px;">
                                <div style="width:100%;display:flex;flex-direction:row">
                                    <div class="row" style="width:100%" id="seconddiv">
                                        <div class="col-md-12">
                                            <div class="card" style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; margin:20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                                <h4 class="text-center" style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                                    <b> DIVISIONAL HIMMAT CARD Stats</b>
                                                </h4>
                                            </div>
                                            

                                            <!-- My Code -->
                                            <div id="loader2" class="mb-3 mt-3"></div>
                                            <div class="container" id="charts">

                                                {{--<div class="row mb-5 mt-5">

                                                    <div class="col-md-6 mb-5">
                                                        <h5 id="eligiblePwd" style="text-align:left">Eligible PWD`s</h5>

                                                        <div>
                                                            <canvas id="PieChart2"></canvas>
                                                        </div>


                                                    </div>

                                                    <div class="col-md-6">

                                                        <h5 style="text-align: left;" id="total-Applicants">Total Applicants: {{ number_format($data2, 0, '.', ',') }}</h5>


                                                        <div>
                                                            <canvas id="PieChart1"></canvas>
                                                        </div>


                                                    </div>

                                                </div>--}}

                                                <div class="row mb-3 mt-4">


                                                    
                                                    <div class="col-md-3 mb-5"></div>

                                                    <div class="col-md-6 mb-5">
                                                        <h5 id="heading" style="text-align:left">PWD`s Verification Status</h5>

                                                        <div>
                                                            <canvas id="PieChart3"></canvas>
                                                        </div>


                                                    </div>

                                                    <div class="col-md-3 mb-5"></div>


                                                    {{--<div class="col-md-6">

                                                        <h5 style="text-align: left;" id="total-Applicants">Pie chart 4</h5>


                                                        <div>
                                                            <canvas id="PieChart4"></canvas>
                                                        </div>


                                                    </div>--}}

                                                </div>



                                            </div>

                                            <div class="row" style="margin-left:5px;">
                                                <a href="/districtstats" class="btn mb-2" style="background-color:#395787;color:white;">District Wise Statistics</a>
                                                <a href="/divassistiveDevicesCount" class="btn mb-2" style="background-color:#a16a0a;color:white; margin-left:5px;">Assistive Devices DAB Stats</a>

                                            </div>

                                            <div class="progresstable">
                                                <table class="table table-bordered text-center" id="table">
                                                    <thead class="text-white" style="background-color:#395787 !important; position: sticky; top: 0; z-index: 1;">
                                                        <tr>
                                                            <th scope="colgroup" colspan="3" rowspan="3" style="text-align: center;">PMT Score</th>
                                                            <th scope="colgroup" colspan="2" rowspan="2" style="text-align: center;">Total Certified PWD`s</th>
                                                            <th scope="colgroup" colspan="2" rowspan="2" style="text-align: center;">Not Fit to Work</th>
                                                            <th scope="colgroup" colspan="2" rowspan="2" style="text-align: center;">PWD`s Updated Data</th>
                                                            <th scope="colgroup" colspan="10" style="text-align: center;">PWD`s Availed Services</th>
                                                            <th scope="colgroup" colspan="4" rowspan="1" style="text-align: center;">Eligible PWDs</th>
                                                            <th scope="colgroup" colspan="2" rowspan="2" style="text-align: center;">Verification</th>
                                                        </tr>
                                                        <tr>
                                                            <th scope="col" colspan="2" style="text-align: center;">PSPA</th>
                                                            <th scope="colgroup" colspan="2" style="text-align: center;">BISP</th>
                                                            <th scope="colgroup" colspan="2" style="text-align: center;">ZAKAT</th>
                                                            <th scope="col" colspan="2" style="text-align: center;">JOB</th>
                                                            <th scope="col" colspan="2" style="text-align: center;">PWD`s Beneficiary
                                                                <br>
                                                                <span style="font-size: 12px;">(Having Unique CNIC)</span>
                                                            </th>
                                                            <th scope="col" colspan="2" style="text-align: center;">Women PWD's</th>
                                                            <th scope="col" colspan="2" style="text-align: center;">Total PWD's</th>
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
                            </div>

                            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    $(document).ready(function() {
                                        $('#loader').show();
                                        $.ajax({
                                            url: 'https://dpmis.punjab.gov.pk/pmt_certified_stats_div',
                                            method: 'GET',
                                            success: function(response) {
                                                $('#loader').hide();
                                                var tableBody = '';
                                                response.forEach(function(data) {
                                                    tableBody += '<tr>';
                                                    tableBody += '<td colspan="3" style="text-align: center;">Less Than 0</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.notfit_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.update_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.HamQadam_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.kafalatprograme_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.Zakat_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.job_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.PWD_beneficiary_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.female_elig_negative_scores) + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.elig_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.verification_negative_scores).toLocaleString() + '</td>';
                                                    tableBody += '</tr>';

                                                    tableBody += '<tr>';
                                                    tableBody += '<td colspan="3" style="text-align: center;">0 to 26</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.notfit_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.update_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.HamQadam_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.kafalatprograme_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.Zakat_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.job_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.PWD_beneficiary_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.female_elig_score_between_0_and_26_99) + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.elig_score_between_0_and_26_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.verification_score_between_0_and_26_99).toLocaleString() + ' </td>';
                                                    tableBody += '</tr>';

                                                    tableBody += '<tr>';
                                                    tableBody += '<td colspan="3" style="text-align: center;">27 to 32</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.notfit_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.update_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.HamQadam_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.kafalatprograme_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.Zakat_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.Job_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.PWD_beneficiary_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.female_elig_score_between_27_and_32_99) + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.elig_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.verification_score_between_27_and_32_99).toLocaleString() + '</td>';
                                                    tableBody += '</tr>';

                                                    tableBody += '<tr>';
                                                    tableBody += '<td colspan="3" style="text-align: center;">33 to 37</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.notfit_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.update_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.HamQadam_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.kafalatprograme_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.Zakat_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.Job_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.PWD_beneficiary_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.female_elig_score_between_33_and_37_99) + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.elig_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;">' + (data.verification_score_between_33_and_37_99).toLocaleString() + '</td>';
                                                    tableBody += '</tr>';

                                                    tableBody += '<tr>';
                                                    tableBody += '<td colspan="3" style="text-align: center;"> <b>Total Count: </b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.score_between_33_and_37_99 + data.score_between_27_and_32_99 + data.score_between_0_and_26_99 + data.negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.notfit_score_between_33_and_37_99 + data.notfit_score_between_27_and_32_99 + data.notfit_score_between_0_and_26_99 + data.notfit_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.update_score_between_33_and_37_99 + data.update_score_between_27_and_32_99 + data.update_score_between_0_and_26_99 + data.update_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.HamQadam_score_between_33_and_37_99 + data.HamQadam_score_between_27_and_32_99 + data.HamQadam_score_between_0_and_26_99 + data.HamQadam_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.kafalatprograme_score_between_33_and_37_99 + data.kafalatprograme_score_between_27_and_32_99 + data.kafalatprograme_score_between_0_and_26_99 + data.kafalatprograme_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.Zakat_score_between_33_and_37_99 + data.Zakat_score_between_27_and_32_99 + data.Zakat_score_between_0_and_26_99 + data.Zakat_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.Job_score_between_33_and_37_99 + data.Job_score_between_27_and_32_99 + data.job_score_between_0_and_26_99 + data.job_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.PWD_beneficiary_score_between_33_and_37_99 + data.PWD_beneficiary_score_between_27_and_32_99 + data.PWD_beneficiary_score_between_0_and_26_99 + data.PWD_beneficiary_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.female_elig_score_between_33_and_37_99 + data.female_elig_score_between_27_and_32_99 + data.female_elig_score_between_0_and_26_99 + data.female_elig_negative_scores) + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.elig_score_between_33_and_37_99 + data.elig_score_between_27_and_32_99 + data.elig_score_between_0_and_26_99 + data.elig_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '<td colspan="2" style="text-align: center;"><b>' + (data.verification_score_between_33_and_37_99 + data.verification_score_between_27_and_32_99 + data.verification_score_between_0_and_26_99 + data.verification_negative_scores).toLocaleString() + '</b></td>';
                                                    tableBody += '</tr>';

                                                    // tableBody += '<tr>';
                                                    // tableBody += '<td colspan="3" style="text-align: center;">38 to 44</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.notfit_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.update_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.HamQadam_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.kafalatprograme_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.Zakat_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.job_score_between_38_and_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.PWD_beneficiary_score_between_38_and_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.elig_score_between_38_and_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">0</td>';
                                                    // tableBody += '</tr>';
                                                    // tableBody += '<tr>';
                                                    // tableBody += '<td colspan="3" style="text-align: center;">38 to 44</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.notfit_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.update_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.HamQadam_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.kafalatprograme_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.Zakat_score_between_38_and_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.job_score_between_38_and_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.PWD_beneficiary_score_between_38_and_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.elig_score_between_38_and_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">0</td>';
                                                    // tableBody += '</tr>';

                                                    // tableBody += '<tr>';
                                                    // tableBody += '<td colspan="3" style="text-align: center;">Greater Than 45</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.score_greater_than_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.notfit_score_greater_than_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.update_score_greater_than_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.HamQadam_score_greater_than_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.kafalatprograme_score_greater_than_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">' + data.Zakat_score_greater_than_44_99 + '</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.job_score_greater_than_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.PWD_beneficiary_score_between_38_and_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">'+data.elig_score_greater_than_44_99+'</td>';
                                                    // tableBody += '<td colspan="2" style="text-align: center;">0</td>';
                                                    // tableBody += '</tr>';

                                                });
                                                $('#table-body').html(tableBody);
                                            },
                                            error: function(error) {
                                                $('#loader').hide();
                                                alert('Failed to fetch data');
                                            }
                                        });
                                    });
                                });
                            </script>


                            <!-- <script>
                                var chartData = @json($data);

                                var labels = chartData.map(function(data) {
                                    return data.verified;
                                });

                                var dataPoints = chartData.map(function(data) {
                                    return data.Count;
                                });

                                var data = {
                                    labels: labels,
                                    datasets: [{
                                        data: dataPoints,
                                        backgroundColor: [
                                            '#D7263D',
                                            '#02182B',
                                            '#0197F6',
                                            '#448FA3',
                                            '#68C5DB'

                                        ],
                                        borderWidth: 1
                                    }]
                                };


                                var pieCtx = document.getElementById("PieChart").getContext("2d");


                                var myPieChart = new Chart(pieCtx, {
                                    type: "pie",
                                    data: data,
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        tooltips: {
                                            bodyFontSize: 14,
                                            callbacks: {
                                                label: function(tooltipItem, data) {
                                                    var dataset = data.datasets[tooltipItem.datasetIndex];
                                                    var currentValue = dataset.data[tooltipItem.index];
                                                    var label = data.labels[tooltipItem.index];
                                                    return label + ': ' + currentValue.toLocaleString('en-US');
                                                }
                                            }
                                        },
                                        plugins: {
                                            legend: {
                                                position: 'left',
                                                align: 'middle',
                                                labels: {
                                                    font: {
                                                        size: 12
                                                    },
                                                    filter: function(legendItem, data) {
                                                        var label = data.labels[legendItem.index];
                                                        var count = data.datasets[0].data[legendItem.index];
                                                        legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                                        return true;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                });
                            </script>



                            <script>
                                var genderStatistics = @json($genderData);

                                var genderLabels = genderStatistics.map(function(statistic) {
                                    return statistic.gender;
                                });

                                var genderCounts = genderStatistics.map(function(statistic) {
                                    return statistic.countOfGender;
                                });

                                var chartConfiguration = {
                                    labels: genderLabels,
                                    datasets: [{
                                        data: genderCounts,
                                        backgroundColor: [
                                            '#ed0c9e',
                                            '#0e69c9',
                                            'black'
                                        ],
                                        borderWidth: 1
                                    }]
                                };

                                var pieChartContext = document.getElementById("PieChar2").getContext("2d");

                                var genderPieChart = new Chart(pieChartContext, {
                                    type: "pie",
                                    data: chartConfiguration,
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        tooltips: {
                                            bodyFontSize: 14,
                                            callbacks: {
                                                label: function(tooltipItem, chartData) {
                                                    var dataSet = chartData.datasets[tooltipItem.datasetIndex];
                                                    var currentValue = dataSet.data[tooltipItem.index];
                                                    var label = chartData.labels[tooltipItem.index];
                                                    return label + ': ' + currentValue.toLocaleString('en-US');
                                                }
                                            }
                                        },
                                        plugins: {
                                            legend: {
                                                position: 'left',
                                                align: 'middle',
                                                labels: {
                                                    font: {
                                                        size: 12
                                                    },
                                                    filter: function(legendItem, chartData) {
                                                        var label = chartData.labels[legendItem.index];
                                                        var count = chartData.datasets[0].data[legendItem.index];
                                                        legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                                        return true;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                });
                            </script>


                            <script>
                                
                                var labels = chartData.map(function(data) {
                                    return data.verification_status;
                                });

                                var dataPoints = chartData.map(function(data) {
                                    return data.count;
                                });


                                var data = {
                                    labels: labels,
                                    datasets: [{
                                        data: dataPoints,
                                        backgroundColor: [
                                            '#2B4570',
                                            '#00BFB2',
                                            '#FFC857',
                                            '#90E39A',
                                            '#9FD356'

                                        ],
                                        borderWidth: 1
                                    }]
                                };


                                var pieCtx = document.getElementById("PieChar3").getContext("2d");


                                var myPieChart = new Chart(pieCtx, {
                                    type: "pie",
                                    data: data,
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        tooltips: {
                                            bodyFontSize: 14,
                                            callbacks: {
                                                label: function(tooltipItem, data) {
                                                    var dataset = data.datasets[tooltipItem.datasetIndex];
                                                    var currentValue = dataset.data[tooltipItem.index];
                                                    var label = data.labels[tooltipItem.index];
                                                    return label + ': ' + currentValue.toLocaleString('en-US');
                                                }
                                            }
                                        },
                                        plugins: {
                                            legend: {
                                                position: 'left',
                                                align: 'middle',
                                                labels: {
                                                    font: {
                                                        size: 12
                                                    },
                                                    filter: function(legendItem, data) {
                                                        var label = data.labels[legendItem.index];
                                                        var count = data.datasets[0].data[legendItem.index];
                                                        legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                                        return true;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                });
                            </script> -->

<!--current using function for making the pie chart-->
                                <!-- <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        $(document).ready(function() {
                                            $('#loader2').show();
                                            $.ajax({
                                                //updated url fetched from DivisionController.php from pwd_hcdiv function for divisional stats chart
                                                url: 'http://127.0.0.1:8000/pwd_hcdiv',
                                                method: 'GET',
                                                success: function(response) {

                                                    $('#charts').css('display' , 'block');
                                                    $('#loader2').hide();
                                                    var total_eligible = response.total_eligible;
                                                    var total_assigned = response.total_assigned;
                                                    var Total = response.Total;
                                                    var Verified = response.Verified;
                                                    var notFound = response.Not_Found;
                                                    var notVerified = response.Not_Verified
                                                    var In_Progress = response.In_Progress;
                                                    var Died = response.Died;

                                                    // console.log(response);
                                                    // console.log('Total Eligible: ' + total_eligible);
                                                    // console.log('Total assigned: ' + total_assigned);
                                                    // console.log('Total: ' +  Total);
                                                    // console.log('Total Verified: ' + Verified);
                                                    // console.log('In Progress: ' + In_Progress);
                                                    // console.log('Died: ' + Died);
                                                    // console.log('Not Found: ' + notFound);
                                                    // console.log('Not Verified: ' + notVerified);



                                                    $('#heading').css('display', 'block');
                                                    


                                                    $('#heading').html('PWD`s Verification Status (' + Total.toLocaleString('en-US') + ')');


                                                    
                                                    var verificationLabels = ['Verified', 'In Progress','Not Verified' , 'Not Found' , 'Died'];
                                                    var verificationCounts = [Verified, In_Progress, notVerified , notFound ,  Died];

                                                    var data = {
                                                        labels: verificationLabels,
                                                        datasets: [{
                                                            data: verificationCounts,
                                                            backgroundColor: [
                                                                '#00BFB2',
                                                                '#FFC857',
                                                                '#7D83FF',
                                                                '#70AE6E',
                                                                '#1D3557'
                                                            ],
                                                            borderWidth: 1
                                                        }]
                                                    };


                                                    var pieCtx = document.getElementById("PieChart3").getContext("2d");


                                                    var myPieChart = new Chart(pieCtx, {
                                                        type: "pie",
                                                        data: data,
                                                        options: {
                                                            responsive: true,
                                                            maintainAspectRatio: false,
                                                            tooltips: {
                                                                bodyFontSize: 14,
                                                                callbacks: {
                                                                    label: function(tooltipItem, data) {
                                                                        var dataset = data.datasets[tooltipItem.datasetIndex];
                                                                        var currentValue = dataset.data[tooltipItem.index];
                                                                        var label = data.labels[tooltipItem.index];
                                                                        return label + ': ' + currentValue.toLocaleString('en-US');
                                                                    }
                                                                }
                                                            },
                                                            plugins: {
                                                                legend: {
                                                                    position: 'left',
                                                                    align: 'middle',
                                                                    labels: {
                                                                        font: {
                                                                            size: 12
                                                                        },
                                                                        filter: function(legendItem, data) {
                                                                            var label = data.labels[legendItem.index];
                                                                            var count = data.datasets[0].data[legendItem.index];
                                                                            legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                                                            return true;
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    });


                                                    // //Gender PIE CHART
                                                    // var genderStatistics = response.genderData;

                                                    // console.log(genderStatistics);

                                                    // var genderLabels = genderStatistics.map(function(statistic) {
                                                    //     return statistic.gender;
                                                    // });

                                                    // var genderCounts = genderStatistics.map(function(statistic) {
                                                    //     return statistic.countOfGender;
                                                    // });

                                                    // var chartConfiguration = {
                                                    //     labels: genderLabels,
                                                    //     datasets: [{
                                                    //         data: genderCounts,
                                                    //         backgroundColor: [
                                                    //             '#ed0c9e',
                                                    //             '#0e69c9',
                                                    //             'black'
                                                    //         ],
                                                    //         borderWidth: 1
                                                    //     }]
                                                    // };

                                                    // var pieChartContext = document.getElementById("PieChart2").getContext("2d");

                                                    // var genderPieChart = new Chart(pieChartContext, {
                                                    //     type: "pie",
                                                    //     data: chartConfiguration,
                                                    //     options: {
                                                    //         responsive: true,
                                                    //         maintainAspectRatio: false,
                                                    //         tooltips: {
                                                    //             bodyFontSize: 14,
                                                    //             callbacks: {
                                                    //                 label: function(tooltipItem, chartData) {
                                                    //                     var dataSet = chartData.datasets[tooltipItem.datasetIndex];
                                                    //                     var currentValue = dataSet.data[tooltipItem.index];
                                                    //                     var label = chartData.labels[tooltipItem.index];
                                                    //                     return label + ': ' + currentValue.toLocaleString('en-US');
                                                    //                 }
                                                    //             }
                                                    //         },
                                                    //         plugins: {
                                                    //             legend: {
                                                    //                 position: 'left',
                                                    //                 align: 'middle',
                                                    //                 labels: {
                                                    //                     font: {
                                                    //                         size: 12
                                                    //                     },
                                                    //                     filter: function(legendItem, chartData) {
                                                    //                         var label = chartData.labels[legendItem.index];
                                                    //                         var count = chartData.datasets[0].data[legendItem.index];
                                                    //                         legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                                    //                         return true;
                                                    //                     }
                                                    //                 }
                                                    //             }
                                                    //         }
                                                    //     }
                                                    // });


                                                    // var statisticsData = response.data;

                                                    // var verificationLabels = statisticsData.map(function(stat) {
                                                    //     return stat.verified;
                                                    // });

                                                    // var verificationCounts = statisticsData.map(function(stat) {
                                                    //     return stat.Count;
                                                    // });

                                                    // var pieChartData = {
                                                    //     labels: verificationLabels,
                                                    //     datasets: [{
                                                    //         data: verificationCounts,
                                                    //         backgroundColor: [
                                                    //             '#D7263D',
                                                    //             '#02182B',
                                                    //             '#0197F6',
                                                    //             '#448FA3',
                                                    //             '#68C5DB'
                                                    //         ],
                                                    //         borderWidth: 1
                                                    //     }]
                                                    // };

                                                    // var pieChartContext = document.getElementById("PieChart1").getContext("2d");

                                                    // var verificationPieChart = new Chart(pieChartContext, {
                                                    //     type: "pie",
                                                    //     data: pieChartData,
                                                    //     options: {
                                                    //         responsive: true,
                                                    //         maintainAspectRatio: false,
                                                    //         tooltips: {
                                                    //             bodyFontSize: 14,
                                                    //             callbacks: {
                                                    //                 label: function(tooltipItem, chartData) {
                                                    //                     var dataSet = chartData.datasets[tooltipItem.datasetIndex];
                                                    //                     var currentValue = dataSet.data[tooltipItem.index];
                                                    //                     var label = chartData.labels[tooltipItem.index];
                                                    //                     return label + ': ' + currentValue.toLocaleString('en-US');
                                                    //                 }
                                                    //             }
                                                    //         },
                                                    //         plugins: {
                                                    //             legend: {
                                                    //                 position: 'left',
                                                    //                 align: 'middle',
                                                    //                 labels: {
                                                    //                     font: {
                                                    //                         size: 12
                                                    //                     },
                                                    //                     filter: function(legendItem, chartData) {
                                                    //                         var label = chartData.labels[legendItem.index];
                                                    //                         var count = chartData.datasets[0].data[legendItem.index];
                                                    //                         legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                                    //                         return true;
                                                    //                     }
                                                    //                 }
                                                    //             }
                                                    //         }
                                                    //     }
                                                    // });

                                                },
                                                error: function(error) {
                                                    $('#loader2').hide();
                                                    alert('Failed to fetch data');
                                                }
                                            })
                                        })
                                    })
                                </script> -->
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
    $(document).ready(function() {
        $('#loader2').show();
        $.ajax({
            url: 'https://dpmis.punjab.gov.pk/pwd_hcdiv',
            method: 'GET',
            success: function(response) {
                $('#charts').css('display', 'block');
                $('#loader2').hide();
                
                var total_eligible = response.total_eligible;
                var total_assigned = response.total_assigned;
                var Total = response.Total;
                var Verified = response.Verified;
                var notFound = response.Not_Found;
                var notVerified = response.Not_Verified;
                var In_Progress = response.In_Progress;
                var Died = response.Died;
                var divisionName = response.divisionName; // Add this line
                
                $('#heading').css('display', 'block');
                $('#heading').html('PWD`s Verification Status (' + Total.toLocaleString('en-US') + ')'); 
                // $('#heading').html('PWD`s Verification Status (' + Total.toLocaleString('en-US') + ') - ' + divisionName); // Modify this line
                
                var verificationLabels = ['Verified', 'In Progress', 'Not Verified', 'Not Found', 'Died'];
                var verificationCounts = [Verified, In_Progress, notVerified, notFound, Died];

                var data = {
                    labels: verificationLabels,
                    datasets: [{
                        data: verificationCounts,
                        backgroundColor: [
                            '#00BFB2',
                            '#FFC857',
                            '#7D83FF',
                            '#70AE6E',
                            '#1D3557'
                        ],
                        borderWidth: 1
                    }]
                };

                var pieCtx = document.getElementById("PieChart3").getContext("2d");

                var myPieChart = new Chart(pieCtx, {
                    type: "pie",
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        tooltips: {
                            bodyFontSize: 14,
                            callbacks: {
                                label: function(tooltipItem, data) {
                                    var dataset = data.datasets[tooltipItem.datasetIndex];
                                    var currentValue = dataset.data[tooltipItem.index];
                                    var label = data.labels[tooltipItem.index];
                                    return label + ': ' + currentValue.toLocaleString('en-US');
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'left',
                                align: 'middle',
                                labels: {
                                    font: {
                                        size: 12
                                    },
                                    filter: function(legendItem, data) {
                                        var label = data.labels[legendItem.index];
                                        var count = data.datasets[0].data[legendItem.index];
                                        legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                        return true;
                                    }
                                }
                            }
                        }
                    }
                });
            },
            error: function(error) {
                $('#loader2').hide();
                alert('Failed to fetch data');
            }
        });
    });
});

                                    </script>

                        </div>
                    </body>

                    </html>
                    @endsection
                </div>
            </div>
        </div>
</x-app-layout>