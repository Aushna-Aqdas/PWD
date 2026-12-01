<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg" style="overflow-x: hidden">
                    <x-jet-welcome />
                    @section('content')

                        <head>
                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>

                            <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                rel="stylesheet" />
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

                            <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.umd.min.js"></script>
                            <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js">
                            </script>
                             <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
                        </head>

                        <style>
                            .dxcaption {
                                font-weight: 900;
                            }

                            .button {
                                border: none;
                                color: white;
                                padding: 5px 10px;
                                text-align: center;
                                text-decoration: none;
                                display: inline-block;
                                font-size: 14px;
                                margin: 2px 1.5px;
                                transition-duration: 0.4s;
                                cursor: pointer;
                            }

                            .button1 {
                                background-color: white;
                                color: black;
                                border: 2px solid #4CAF50;
                                border-radius: 6px;
                            }

                            .button1:hover {
                                background-color: #4CAF50;
                                color: white;
                                border-radius: 6px;
                            }
                        </style>
                        </header>

                        <div class="container-fluid mt-4 m-0 p-0" style="overflow-x: hidden">

                            <div class="row">
                                <div class="col-md-12">
                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                        Total 
                                        @if ($id == '9')
                                        Visual Impaired 
                                        @elseif($id == '12')
                                        Hearing Impaired 
                                        @elseif($id == '67')
                                        Physically Impaired
                                        @elseif($id == '4')
                                        Intellectual Impaired
                                        @elseif($id == '3')
                                        Von-Willebrand Disease 
                                        @elseif($id == '1234679')
                                        Others 
                                        @endif 
                                        Certified PWD's
                                    </h1>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3">
                                    <div style="width: 100%; margin-left:5px; border-radius: 20px; padding: 20px; border: solid 3px rgba(54, 162, 235, 1);"
                                        id="gridContainer">
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="chartCard">
                                        <div class="chartBox" style="height: 650px">
                                            <canvas id="barChart" style="max-width: 110%; height:650px;"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }

                                .profileImage {
                                    max-width: 70px;
                                    height: auto;
                                    display: block;
                                    margin-left: auto;
                                    margin-right: auto;
                                }

                                .chartCard {
                                    padding: 10px;
                                }

                                .chartBox {
                                    padding: 20px;
                                    border-radius: 20px;
                                    border: solid 3px rgba(54, 162, 235, 1);
                                    background: white;
                                }
                            </style>
                            <script>
                                var type = @json($id);
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($appdata),
                                    paging: {
                                        pageSize: 10,
                                    },
                                    pager: {
                                        showPageSizeSelector: true,
                                        allowedPageSizes: [25, 50, 100],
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
                                    filterRow: {
                                        visible: true,
                                    },
                                    summary: {
                                        totalItems: [{

                                                summaryType: 'count',
                                                customizeText: function(data) {
                                                    return 'Total Count';
                                                },
                                            },
                                            {
                                                column: 'total_pwds',
                                                summaryType: 'sum',
                                            },

                                        ],
                                    },
                                    columns: [{
                                            caption: 'District',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            wordWrapEnabled: true,
                                            width: 120,
                                            calculateCellValue: function(data) {

                                                return data.district_name;
                                            },
                                            headerCellTemplate: function(header, info) {
                                                $('<div>')
                                                    .text(info.column.caption)
                                                    .css({
                                                        fontWeight: 'bold',

                                                    })
                                                    .appendTo(header);
                                            },
                                            cellTemplate: function(container, options) {
                                                $('<div>')
                                                    .text(options.value)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset',
                                                        fontSize: '16px'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'total_pwds',
                                            caption: 'PWD`s ',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            wordWrapEnabled: true,
                                            width: 50,
                                            calculateCellValue: function(data) {
                                                return data.total_pwds;
                                            },
                                            headerCellTemplate: function(header, info) {
                                                $('<div>')
                                                    .text(info.column.caption)
                                                    .css({
                                                        fontWeight: 'bold'
                                                    })
                                                    .appendTo(header);
                                            },
                                            cellTemplate: function(container, options, data) {
                                                $('<a style="" class="">')
                                                    .text(options.value)
                                                    .attr('href', '/director/typeCertifiedPwdsDetail/' + options.data.district_id +'/' +type)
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
                                    onContentReady: function(e) {
                                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                                    },

                                }).dxDataGrid('instance');
                            </script>

                            <script>
                                var barAll = <?php echo json_encode($appdata); ?>;

                                // Extract district names from the response
                                var labels = barAll.map(function(district) {
                                    return district.district_name;
                                });
                                var datatotal = barAll.map(function(t) {
                                    return t.total_pwds;
                                });

                                var barChartData = {
                                    labels: labels,
                                    datasets: [{
                                            label: 'Total Certified PWDs',
                                            backgroundColor: '#fcbf49',
                                            borderColor: '#5C5EDA',
                                            borderWidth: 2,
                                            data: datatotal,
                                        },

                                    ]
                                };

                                // Get the canvas element for the grouped bar chart
                                var ctxBar = document.getElementById('barChart').getContext('2d');

                                // Create the grouped bar chart
                                var myBarChart = new Chart(ctxBar, {
                                    type: 'bar', // bar is for grouped bar chart
                                    data: barChartData,
                                    options: {
                                        scales: {

                                            x: [{
                                                stacked: false, // Change to false for grouped bar chart
                                                ticks: {
                                                    autoSkip: false, // Prevent automatic label skipping
                                                    maxRotation: 90, // Rotate labels by 90 degrees
                                                    minRotation: 90, // Rotate labels by 90 degrees
                                                },
                                            }, ],
                                            y: {
                                                stacked: false // Change to false for grouped bar chart
                                            }
                                        }
                                    }
                                });
                            </script>
                        </div>
                    </div>
                    </p>
                </div>
            @endsection
        </div>
        </div>
        </div>
</x-app-layout>
