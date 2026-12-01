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

                                function gtag() {
                                    dataLayer.push(arguments);
                                }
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

                        <div class="container mt-4">

                            <div class="row">
                                <div class="col-md-12">
                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">

                                        @foreach (App\Models\Bdistrict::all() as $key => $value)
                                            @if ($value->id == $id)
                                                {{ $value->name }}
                                            @endif
                                        @endforeach
                                        @if ($type == '9')
                                            Visual Impaired
                                        @elseif($type == '12')
                                            Hearing Impaired
                                        @elseif($type == '67')
                                            Physically Impaired
                                        @elseif($type == '4')
                                            Intellectual Impaired
                                        @elseif($type == '3')
                                            Von-Willebrand Disease
                                        @elseif($type == '1234679')
                                            Others
                                        @endif
                                        Certified PWD's
                                    </h1>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div style="width: 380px; margin-left:auto; margin-right:auto; border-radius: 20px; padding: 20px; border: solid 3px rgba(54, 162, 235, 1);"
                                        id="gridContainer">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="chartCard">
                                        <div class="chartBox">
                                            <canvas id="myChart"></canvas>
                                            <input type="month" min="2000-01" onChange="filterChart(this)">
                                            <button onclick="reset()">Reset</button>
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
                                                column: 'Dates',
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
                                            caption: 'Date',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            wordWrapEnabled: true,
                                            width: 160,
                                            calculateCellValue: function(data) {
                                                const dateValue = new Date(data.Dates);
                                                return dateValue.toLocaleDateString();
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
                                            caption: 'Certified PWD`s ',
                                            alignment: 'center',
                                            cssClass: 'bullet',

                                            allowFiltering: true,
                                            wordWrapEnabled: true,
                                            width: 160,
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
                                const data = {
                                    labels: @json($labels),
                                    datasets: [{
                                        label: 'Certified PWDs by Dates',
                                        data: @json($data),
                                        backgroundColor: [
                                            'rgba(54, 162, 235, 0.2)',
                                            'rgba(70, 130, 180, 0.2)',
                                            'rgba(100, 149, 237, 0.2)',
                                            'rgba(135, 206, 250, 0.2)',
                                            'rgba(0, 0, 128, 0.2)',
                                            'rgba(30, 144, 255, 0.2)',
                                            'rgba(25, 25, 112, 0.2)',
                                            'rgba(70, 130, 180, 0.2)',
                                            'rgba(0, 0, 205, 0.2)',
                                            'rgba(0, 0, 139, 0.2)',
                                            'rgba(0, 0, 255, 0.2)',
                                            'rgba(65, 105, 225, 0.2)',
                                            'rgba(0, 0, 128, 0.2)',
                                            'rgba(0, 191, 255, 0.2)',
                                            'rgba(0, 0, 205, 0.2)',
                                            'rgba(70, 130, 180, 0.2)',
                                            'rgba(100, 149, 237, 0.2)',
                                            'rgba(25, 25, 112, 0.2)',
                                            'rgba(0, 0, 128, 0.2)',
                                            'rgba(135, 206, 250, 0.2)',
                                            'rgba(0, 0, 255, 0.2)',
                                            'rgba(65, 105, 225, 0.2)',
                                            'rgba(0, 191, 255, 0.2)',
                                            'rgba(30, 144, 255, 0.2)',
                                            'rgba(0, 0, 139, 0.2)',
                                            'rgba(0, 0, 205, 0.2)',
                                            'rgba(0, 0, 128, 0.2)',
                                            'rgba(100, 149, 237, 0.2)',
                                            'rgba(70, 130, 180, 0.2)',
                                        ],
                                        borderColor: [
                                            'rgba(54, 162, 235, 1)',
                                            'rgba(70, 130, 180, 1)',
                                            'rgba(100, 149, 237, 1)',
                                            'rgba(135, 206, 250, 1)',
                                            'rgba(0, 0, 128, 1)',
                                            'rgba(30, 144, 255, 1)',
                                            'rgba(25, 25, 112, 1)',
                                            'rgba(70, 130, 180, 1)',
                                            'rgba(0, 0, 205, 1)',
                                            'rgba(0, 0, 139, 1)',
                                            'rgba(0, 0, 255, 1)',
                                            'rgba(65, 105, 225, 1)',
                                            'rgba(0, 0, 128, 1)',
                                            'rgba(0, 191, 255, 1)',
                                            'rgba(0, 0, 205, 1)',
                                            'rgba(70, 130, 180, 1)',
                                            'rgba(100, 149, 237, 1)',
                                            'rgba(25, 25, 112, 1)',
                                            'rgba(0, 0, 128, 1)',
                                            'rgba(135, 206, 250, 1)',
                                            'rgba(0, 0, 255, 1)',
                                            'rgba(65, 105, 225, 1)',
                                            'rgba(0, 191, 255, 1)',
                                            'rgba(30, 144, 255, 1)',
                                            'rgba(0, 0, 139, 1)',
                                            'rgba(0, 0, 205, 1)',
                                            'rgba(0, 0, 128, 1)',
                                            'rgba(100, 149, 237, 1)',
                                            'rgba(70, 130, 180, 1)',
                                        ],
                                        borderWidth: 1
                                    }]
                                };
                                const currentDate = new Date();
                                const currentMonth = currentDate.getMonth() + 1;
                                const currentYear = currentDate.getFullYear();
                                const config = {
                                    type: 'bar',
                                    data,
                                    options: {
                                        scales: {
                                            x: {
                                                min: `${currentYear}-${currentMonth}-01`,
                                                max: `${currentYear}-${currentMonth}-31`,
                                                type: 'time',
                                                time: {
                                                    unit: 'day'
                                                }
                                            },
                                            y: {
                                                beginAtZero: true
                                            }
                                        }
                                    }
                                };

                                const myChart = new Chart(
                                    document.getElementById('myChart'),
                                    config
                                );

                                function filterChart(date) {
                                    const minDate = '2000-01';
                                    const selectedDate = date.value;

                                    if (selectedDate < minDate) {
                                        alert('Please select a date on or after January 2000.');
                                        date.value = ''; 
                                        return;
                                    }

                                    const year = selectedDate.substring(0, 4);
                                    const month = selectedDate.substring(5, 7);

                                    const lastDay = (y, m) => {
                                        return new Date(y, m, 0).getDate();
                                    };

                                    const startDate = `${selectedDate}-01`;
                                    const endDate = `${selectedDate}-${lastDay(year, month)}`;

                                    myChart.config.options.scales.x.min = startDate;
                                    myChart.config.options.scales.x.max = endDate;
                                    myChart.update();
                                }

                                function reset() {
                                    const currentDate = new Date();
                                    const currentMonth = String(currentDate.getMonth() + 1).padStart(2, '0');
                                    const currentYear = currentDate.getFullYear();

                                    const startDate = `${currentYear}-${currentMonth}-01`;
                                    const endDate = `${currentYear}-${currentMonth}-${new Date(currentYear, currentMonth, 0).getDate()}`;

                                    myChart.config.options.scales.x.min = startDate;
                                    myChart.config.options.scales.x.max = endDate;
                                    myChart.update();
                                }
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
