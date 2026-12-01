@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    {{-- Header --}}
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.1/css/all.min.css" rel="stylesheet">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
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
    {{-- End Header --}}

    {{-- Style --}}
    <style>
        h2,
        h5,
        .h2,
        .h5 {
            font-family: inherit;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: .5rem;
            color: #32325d;
        }

        h5,
        .h5 {
            font-size: .8125rem;
        }

        @media (min-width: 992px) {

            .col-lg-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }

        @media (min-width: 1200px) {

            .col-xl-6 {
                max-width: 25%;
                flex: 0 0 25%;
            }

            .col-xl-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }


        .bg-danger {
            background-color: #f5365c !important;
        }



        @media (min-width: 1200px) {

            .justify-content-xl-between {
                justify-content: space-between !important;
            }
        }


        .pt-5 {
            padding-top: 3rem !important;
        }

        .pb-8 {
            padding-bottom: 8rem !important;
        }

        @media (min-width: 768px) {

            .pt-md-8 {
                padding-top: 8rem !important;
            }
        }

        @media (min-width: 1200px) {

            .mb-xl-0 {
                margin-bottom: 0 !important;
            }
        }




        .font-weight-bold {
            font-weight: 600 !important;
        }


        a.text-success:hover,
        a.text-success:focus {
            color: #24a46d !important;
        }

        .text-warning {
            color: #fb6340 !important;
        }

        a.text-warning:hover,
        a.text-warning:focus {
            color: #fa3a0e !important;
        }

        .text-danger {
            color: #f5365c !important;
        }

        a.text-danger:hover,
        a.text-danger:focus {
            color: #ec0c38 !important;
        }

        .text-white {
            color: #fff !important;
        }

        a.text-white:hover,
        a.text-white:focus {
            color: #e6e6e6 !important;
        }

        .text-muted {
            color: #8898aa !important;
        }

        @media print {

            *,
            *::before,
            *::after {
                box-shadow: none !important;
                text-shadow: none !important;
            }

            a:not(.btn) {
                text-decoration: underline;
            }

            p,
            h2 {
                orphans: 3;
                widows: 3;
            }

            h2 {
                page-break-after: avoid;
            }

            @ page {
                size: a3;
            }

            body {
                min-width: 992px !important;
            }
        }

        figcaption,
        main {
            display: block;
        }

        main {
            overflow: hidden;
        }

        .bg-yellow {
            background-color: #ffd600 !important;
        }

        .icon {
            width: 5rem;
            height: 5rem;
        }

        .icon i {
            font-size: 3.25rem;
        }

        .icon-shape {
            display: inline-flex;
            padding: 12px;
            text-align: center;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }

        .clickable {
        cursor: pointer;
        text-decoration: underline;
        }
    </style>
    {{-- End Style --}}
    <div class="container">
        <div class="" style="margin-left:10%;">
            {{-- <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt=""> --}}
            <div class="card mt-3">
                <h1 class="text-center m-3 p-2" style=" border: 1px solid black; background: white;">PWD's Statistics</h1>
                <div class="row">

                    <div class="col-md-2 col-lg-2 col-xl-2"></div>
                    <div class="col-md-2 col-xl-8 col-lg-8">
                        <div class="card card-stats m-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">PWD's Complaint</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                            @if (isset($system[0]->total))
                                                {{ $system[0]->total }}
                                            @else
                                                0
                                            @endif
                                        </span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-primary text-white rounded-circle shadow">
                                            <i class="fa-solid fa-compact-disc"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-muted text-sm">
                                    <span class="text-success ml-3"><i class="fa fa-arrow-up"></i>
                                        @if (isset($system[0]->total))
                                            {{ $system[0]->total }}
                                        @else
                                            0
                                        @endif
                                    </span>
                                    <span id="total" class="clickable">Total</span>
                                    <span  class="text-secondary ml-3 "><i class="fa fa-arrow-right"></i>
                                        @if (isset($system[0]->pending))
                                            {{ $system[0]->pending }}
                                        @else
                                            0
                                        @endif
                                    </span>
                                    <span id="pending" class="text-nowrap clickable">Pending</span>
                                    <span  class="text-primary ml-3 "><i class="fa fa-arrow-right"></i>
                                        @if (isset($system[0]->resolved))
                                            {{ $system[0]->resolved }}
                                        @else
                                            0
                                        @endif
                                    </span>
                                    <span id="resolved" class="text-nowrap clickable">Resolved</span>
                                </p>
                                {{-- <table id="data-table" border="1" style="width:100%; margin-top:20px; display:none;">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table> --}}
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-lg-2 col-xl-2"></div>
                </div>

                <div class="container mt-4">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Daily Complaints Stats</h1>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div style="width: 385px; margin-left:auto; margin-right:auto; border-radius: 20px; padding: 20px; border: solid 3px rgba(54, 162, 235, 1);"
                                id="gridContainer">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="chartCard">
                                <div class="chartBox">
                                    <canvas id="myChart"></canvas>
                                    <input type="month" onChange="filterChart(this)">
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
                            padding: 20px;
                        }

                        .chartBox {
                            padding: 20px;
                            border-radius: 20px;
                            border: solid 3px rgba(54, 162, 235, 1);
                            background: white;
                        }
                    </style>
                    <script>
                        console.log(@json($appdata));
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
                                        column: 'CombinedDates',
                                        summaryType: 'count',
                                        customizeText: function(data) {
                                            return 'Total Count';
                                        },
                                    },
                                    {
                                        column: 'total',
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
                                        const dateValue = new Date(data.CombinedDates);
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
                                    dataField: 'total',
                                    caption: 'Request Submitted',
                                    alignment: 'center',
                                    cssClass: 'bullet',
                                    allowFiltering: true,
                                    wordWrapEnabled: true,
                                    width: 160,
                                    calculateCellValue: function(data) {
                                        var checktotalin = data.total;
                                        if (checktotalin == null) {
                                            return '0';
                                        } else {
                                            return data.total;
                                        }
                                    },
                                    headerCellTemplate: function(header, info) {
                                        $('<div>')
                                            .text(info.column.caption)
                                            .css({
                                                fontWeight: 'bold'
                                            })
                                            .appendTo(header);
                                    },
                                    cellTemplate: function(container, options) {
                                        $('<a style="" class="">')
                                            .text(options.value)
                                            .attr('href', '#')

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
                        const data = {
                            labels: @json($labels),
                            datasets: [{
                                label: 'Request Of Complaint for PWD',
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
                            const year = date.value.substring(0, 4);
                            const month = date.value.substring(5, 7);

                            const lastDay = (y, m) => {
                                return new Date(y, m, 0).getDate()
                            };
                            lastDay(year, month);

                            const startDate = `${date.value}-01`;
                            const endDate = `${date.value}-${lastDay(year,month)}`;

                            myChart.config.options.scales.x.min = startDate;
                            myChart.config.options.scales.x.max = endDate;
                            myChart.update();
                        }

                        function reset() {
                            const currentDate = new Date();
                            const currentMonth = currentDate.getMonth() + 1;
                            const currentYear = currentDate.getFullYear();
                            myChart.config.options.scales.x.min = `${currentYear}-${currentMonth}-01`;
                            myChart.config.options.scales.x.max = `${currentYear}-${currentMonth}-31`;
                            myChart.update();
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
    <script src="app.js"></script>

    <script>
        $(document).ready(function() {
            const userId = '{{ auth()->user()->id }}';

            function redirectToServiceProvider(type) {
                window.location.href = `/serviceprovider/pwd-complain-stats/complaintShow/${type}/${userId}`;
            }

            $('#total').on('click', function() {
                redirectToServiceProvider('total');
            });

            $('#pending').on('click', function() {
                redirectToServiceProvider('pending');
            });

            $('#resolved').on('click', function() {
                redirectToServiceProvider('resolved');
            });
        });
    </script>
@endsection
