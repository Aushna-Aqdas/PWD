@extends('frontside.layouts.app')

@section('content')
    <div class="container">
        <div class="" style="margin-left:17%;">
            <head>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css">
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet">

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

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
            </head>

            <div class="mt-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                    PWDs without PMTscore: {{$count}}
                                </h1>
                            </div>
                            <div class="col-md-12">
                                <div id="gridContainer"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <script>
                $(function() {
                    const dataGrid = $('#gridContainer').dxDataGrid({
                        dataSource: @json($results),
                        paging: {
                            pageSize: 10,
                        },
                        pager: {
                            showPageSizeSelector: true,
                            allowedPageSizes: [10, 25, 50, 100],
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
                                caption: '#',
                                alignment: 'center',
                                cssClass: 'bullet',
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
                                dataField: 'name',
                                caption: 'Name',
                                dataType: 'string',
                                alignment: 'center',
                                allowGrouping: false,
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
                            },
                            {
                                dataField: 'cnic',
                                caption: 'CNIC',
                                dataType: 'string',
                                alignment: 'center',
                                allowGrouping: false,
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
                            },
                            {
                                dataField: 'district',
                                caption: 'District',
                                dataType: 'string',
                                alignment: 'center',
                                allowGrouping: false,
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
                            },
                            {
                                dataField: 'phone',
                                caption: 'Phone',
                                dataType: 'string',
                                alignment: 'center',
                                allowGrouping: false,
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
                            },
                            {
                                caption: 'Actions',
                                alignment: 'center',
                                cssClass: 'bullet',
                                cellTemplate: function(container, options) {
                                    var isServiceProvider = {{ auth()->user()->hasRole('bisp') ? 'true' : 'false' }};
                                    if (isServiceProvider) {
                                        var regButton = $('<a>', {
                                            text: 'Registration',
                                            class: 'btn btn-sm btn-warning',
                                            href: '/serviceprovider/regcreate/' + options.data.id
                                        });
                                        container.append(regButton);
                                    } else {
                                        container.text('');
                                    }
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
                        export: {
                            enabled: false
                        },
                    }).dxDataGrid('instance');
                });
            </script> --}}
        </div>
    </div>
@endsection
