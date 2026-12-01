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
                        <div class="">
                            <header style="background-color:#2d3748;;  padding : 5px;">
                        </div>
                        <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">

                            <head>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">

                                {{-- /Table --}}

                                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />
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

                            </header>

                            <div class="container-fluid mt-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                                    HC Beneficiary Data Issues for {{$district}}: {{$total}}
                                                </h1>
                                            </div>
                                        </div>

                                        <div class="dx-viewport demo-container">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </p>
                                &nbsp;
                            </div>
                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

                            <script>
                                window.onresize = function() {
                                    window.location.reload()
                                }
                            </script>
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
                            </style>
                            <script>
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($filteredBeneficiaries),
                                    paging: {
                                        pageSize: 20,
                                    },
                                    pager: {
                                        showPageSizeSelector: true,
                                        allowedPageSizes: [50, 100],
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
                                    columns: [{
                                            caption: 'Sr. No.',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            width: 50,
                                            headerCellTemplate: function(header, info) {
                                                $('<div>')
                                                    .text(info.column.caption)
                                                    .css({
                                                        fontWeight: 'bold'
                                                    })
                                                    .appendTo(header);
                                            },
                                            cellTemplate: function(container, options) {
                                                var pageIndex = dataGrid.pageIndex();
                                                var pageSize = dataGrid.pageSize();
                                                var rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                                $('<div>')
                                                    .text(rowIndex)
                                                    .appendTo(container);
                                            }   
                                        },
                                        {
                                            caption: 'Name',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            calculateCellValue: function(data) {
                                                return data.name;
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
                                            caption: 'Father Spouse Name',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            width: 150,
                                            calculateCellValue: function(data) {
                                                return data.father_spouse_name ;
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
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'CNIC',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            calculateCellValue: function(data) {
                                                return data.cnic ;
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
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'Phone',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            calculateCellValue: function(data) {
                                                return data.self_phone ;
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
                                            caption: 'Date of Birth',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            calculateCellValue: function(data) {
                                                return data.dob;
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
                                            caption: 'Cnic Issue Date',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            calculateCellValue: function(data) {
                                                return data.cnic_issuedate;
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
                                            caption: 'Beneficiary Status',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            calculateCellValue: function(data) {
                                                return data.beneficiary_status;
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
                                            caption: 'Reason',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            calculateCellValue: function(data) {
                                                return data.remarks;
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
                                    onContentReady: function(e) {
                                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                                    },

                                }).dxDataGrid('instance');
                            </script>
                        @endsection
                    </div>
                </div>
            </div>
</x-app-layout>
