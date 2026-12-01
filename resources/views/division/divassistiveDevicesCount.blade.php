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
                             <link type="text/css"
                                 href="{{ asset('http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600') }}"
                                 rel='stylesheet'>
                             <link rel="stylesheet"
                                 href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
                                 integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh"
                                 crossorigin="anonymous">
                             <link rel="stylesheet"
                                 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                             <link rel="icon" type="image/x-icon" href="/images/BM/64.png" />
                             <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

                             <!-- Google tag (gtag.js) -->
                             <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                             <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                             <link rel="stylesheet"
                                 href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
                             <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
                             <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0/dist/chartjs-plugin-datalabels.min.js">
                             </script>
                             <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                             <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
                             <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

                             <script>
                                 window.dataLayer = window.dataLayer || [];

                                 function gtag() {
                                     dataLayer.push(arguments);
                                 }
                                 gtag('js', new Date());
                                 gtag('config', 'G-MEJMNHHFKH');
                             </script>
                             <style>
                                 .heading {
                                     background-color: #0066af;
                                     padding: 20px;
                                     border-radius: 8px;
                                     color: white;
                                 }

                                 .total-count {
                                     background-color: #fff;
                                     color: #000;
                                     border-radius: 5px;
                                     padding: 1px 7px;
                                     box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
                                 }

                                 .search-container {
                                     margin-bottom: 10px;
                                 }

                                 .search-container input {
                                     padding: 5px;
                                     width: 100%;
                                     box-sizing: border-box;
                                 }

                                 .total-count {
                                     font-weight: bold;
                                     color: rgb(0, 156, 0);
                                 }

                                 .countbg {
                                     background-color: #fff;
                                     border-radius: 8px;
                                     box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                     box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                     height: 60px;
                                     transition: background-color 0.3s, box-shadow 0.3s, transform 0.3s, opacity 0.3s;
                                     transform: translateY(0);
                                     opacity: 1;
                                     align-content: center
                                 }

                                 .text-center .verified {
                                     color: blueviolet;
                                 }

                                 .text-center .notverified {
                                     color: red;
                                 }

                                 .text-center .inprogress {
                                     color: grey;
                                 }

                                 .chart {
                                     display: flex;
                                     text-align: center;
                                     height: 500px;
                                     width: 100%;
                                     margin-bottom: 60px;
                                     align-items: center;
                                 }

                                 .dataTables_wrapper .dataTables_paginate .paginate_button {
                                     padding: 0.5em 1em;
                                     margin: 0.2em;
                                     border-radius: 0.25em;
                                     border: 1px solid #ddd;
                                     color: #333;
                                 }

                                 .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                                     background-color: #007bff;
                                     color: #fff;
                                     border: 1px solid #007bff;
                                 }

                                 .dataTables_wrapper .dataTables_length select {
                                     margin: 0.5em;
                                     padding: 0.5em;
                                     border-radius: 0.25em;
                                 }

                                 .dataTables_wrapper .dataTables_info {
                                     margin-top: 1em;
                                     font-size: 0.9em;
                                 }

                                 .search-container input {
                                     padding: 10px;
                                     width: 100%;
                                     box-sizing: border-box;
                                     border: 2px solid rgb(32, 59, 102);
                                     border-radius: 5px;
                                     background-color: #ffffff;
                                     color: #333;
                                     font-size: 16px;
                                 }

                                 .search-container input:focus {
                                     outline: none;
                                     border-color: rgb(0, 156, 0);
                                     box-shadow: 0 0 5px rgba(0, 156, 0, 0.3);
                                 }
                             </style>
                         </head>

                         <body>
                             <div class="container mt-4">
                                 <div class="header d-flex justify-content-center align-items-center mb-4">
                                     <h2 class="heading text-center">
                                         Total Assistive Devices / Divisional Wise:
                                         <span class="total-count">{{ $totalAssistiveDevices }}</span>
                                     </h2>
                                 </div>

                                 <div class="row">
                                     <div class="col-md-12">
                                         <div class="chart-container"
                                             style="border-radius: 10px; border: 3px solid rgb(32, 59, 102); padding:5px;">
                                             <canvas id="assistiveDevicesChart"></canvas>
                                         </div>
                                     </div>
                                 </div>
                                 @php
                                            function truncateWords($string, $limit = 2, $end = '...')
                                            {
                                                $words = explode(' ', $string);
                                                if (count($words) <= $limit) {
                                                    return $string;
                                                }
                                                return implode(' ', array_slice($words, 0, $limit)) . $end;
                                            }

                                            $labels = collect($assistiveDevicesStats)->pluck('name')->map(function ($name) {
                                                return truncateWords($name, 2);
                                            });
                                @endphp
                                <script>
                                     document.addEventListener('DOMContentLoaded', function() {
                                         const ctx = document.getElementById('assistiveDevicesChart').getContext('2d');
                                         const data = {
                                             labels: {!! json_encode($labels) !!},
                                             datasets: [{
                                                 label: 'Assistive Devices',
                                                 data: {!! json_encode(collect($assistiveDevicesStats)->pluck('assistive_device_count')) !!},
                                                 backgroundColor: '#36A2EB',
                                                 borderColor: '#1E3A8A',
                                                 borderWidth: 1
                                             }]
                                         };
                                         const config = {
                                             type: 'bar',
                                             data: data,
                                             options: {
                                                 responsive: true,
                                                 plugins: {
                                                     legend: {
                                                         position: 'top',
                                                         align: 'start',
                                                         labels: {
                                                             font: {
                                                                 size: 16
                                                             }
                                                         }
                                                     },
                                                     tooltip: {
                                                            callbacks: {
                                                                title: function(tooltipItems) {
                                                                    const index = tooltipItems[0].dataIndex;
                                                                    return {!! json_encode(collect($assistiveDevicesStats)->pluck('name')) !!}[index];
                                                                }
                                                            }
                                                        },
                                                     datalabels: {
                                                         anchor: 'end',
                                                         align: 'top',
                                                         formatter: (value) => value,
                                                         color: '#000',
                                                         font: {
                                                             weight: 'bold'
                                                         }
                                                     }
                                                 },
                                                 scales: {
                                                     x: {
                                                         beginAtZero: true,
                                                         title: {
                                                             display: true,
                                                             text: 'Assistive Devices',
                                                         }
                                                         
                                                     },
                                                     y: {
                                                         beginAtZero: true,
                                                         title: {
                                                             display: true,
                                                             text: 'Count'
                                                         }
                                                     }
                                                 }
                                             },
                                             plugins: [ChartDataLabels]
                                         };
                                         new Chart(ctx, config);
                                     });
                                </script>

                                 <div class="container mb-4 mt-4"
                                     style="border-radius: 10px; border: 3px solid rgb(32, 59, 102); padding:5px;">
                                     <div class="search-container">
                                         <input type="text" id="searchInput" placeholder="Search by Division Name">
                                     </div>
                                     <table class="table table-striped table-bordered" id="dataTable">
                                         <thead>
                                             <tr>
                                                 <th>Division</th>
                                                 <th>District</th>
                                                 <th>Total Assistive Devices</th>
                                             </tr>
                                         </thead>
                                         <tbody>
                                             @php
                                                 $collection = collect($assistiveDevicesCount);
                                                 $sortedCollection = $collection
                                                     ->sortByDesc(function ($stat) {
                                                         return $stat->verified_count + $stat->in_progress_count;
                                                     })
                                                     ->values();
                                             @endphp
                                             @foreach ($sortedCollection as $index => $stat)
                                                 <tr data-district-name="{{ $stat->division_name }}">
                                                     <td>{{ $stat->division_name }}</td>
                                                     <td>{{ $stat->district_name }}</td>
                                                     <td>
                                                         <span
                                                             style="background-color: rgb(0, 156, 0); padding: 0 10px; border-radius: 5px; color: #ffffff;">
                                                             {{ $stat->verified_count + $stat->in_progress_count }}
                                                         </span>
                                                     </td>
                                                 </tr>
                                             @endforeach
                                         </tbody>
                                     </table>
                                     <div class="total-count">
                                         Total Assistive Devices: {{ $totalDevices }}
                                     </div>
                                 </div>

                                 <script>
                                     $(document).ready(function() {

                                         $('#dataTable').DataTable({
                                             "paging": false,
                                             "info": false,
                                             "searching": true
                                         });
                                     });
                                 </script>

                                 <script>
                                     $(document).ready(function() {
                                         $("#searchInput").on("keyup", function() {
                                             var value = $(this).val().toLowerCase();
                                             $("#dataTable tbody tr").filter(function() {
                                                 $(this).toggle($(this).find("td:first").text().toLowerCase().indexOf(value) > -
                                                     1);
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
