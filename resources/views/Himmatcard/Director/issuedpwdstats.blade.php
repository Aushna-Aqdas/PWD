@extends('frontside.layouts.app')
@section('content')
    <div class="container">
        <div class="" style="margin-left:17%;">

            <head>
                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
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

            <div class="mt-4">
                <div class="card">
                    <div class="card-body">
                        @auth
                            @if (auth()->user()->hasRole('Directorpcrdp'))
                                <div class="row">
                                    <div class="col-md-12">
                                        <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                            PWD's HIMMAT CARD (with data issues)
                                        </h1>
                                    </div>
                                </div>
                                <a href="{{ route('director.issuesPwdSheet') }}" class="btn btn-success">Download PWD Issues Excel Sheet</a>
                                <br>

                                @if (session('status'))
                                    <div class="alert alert-info">
                                        {{ session('status') }}
                                    </div>
                                @endif
                                <div class="dx-viewport demo-container" style="position: relative;">
                                    <div class="table-responsive mx-auto" id="gridContainer" style="position: relative;">
                                        <!-- Your table content here -->
                                    </div>

                                    <span style="position: absolute; top: 10px; right: 220px; background-color: white; padding: 5px; z-index: 1;">
                                        <b>EXCEL:</b>
                                    </span>
                                    
                                </div>                                
                            @else
                                <div class="col-md-12">
                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                        YOU HAVE NO RIGHTS TO VIEW THIS PAGE
                                    </h1>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
                </p>
                &nbsp;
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
                
            </style>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
            <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.7.1/jszip.min.js"></script> <!-- Move this line up -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            
            <script>
                let columns = [
                    {
                        caption: '#',
                        alignment: 'center',
                        cssClass: 'bullet',
                        width: 70,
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
                        dataField: 'Issue',
                        caption: 'Himmatcard Issued',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        cellTemplate: function(container, options) {
                            let displayValue = options.value ? options.value : 'Not in system';
                            $('<div>')
                                .text(displayValue)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'Not_Resolved_Cases',
                        caption: 'Total Cases',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        cellTemplate: function(container, options) {
                            let displayValue = options.value;
                            $('<div>')
                                .text(displayValue)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'Resolved_Cases',
                        caption: 'Total Resolved Cases',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        cellTemplate: function(container, options) {
                            let displayValue = options.value;
                            if(options.data.Issue == 'Incorrect Phone No' && options.value == 470){
                                $('<div>')
                                .text(options.data.Not_Resolved_Cases)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);    
                            }
                            else if((options.data.Issue == 'BOP OTP Issue' || options.data.Issue == 'Finger Print Issue') && options.value == 0){
                                $('<div>')
                                .text(options.data.CAMPOFFICER_not_updated_But_Resolved)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);    
                            }
                            else{

                                $('<div>')
                                    .text(displayValue)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                                }
                        }
                    },
                    {
                        dataField: 'CAMPOFFICER_not_updated_But_Resolved',
                        caption: 'Total Card Distribution',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        cellTemplate: function(container, options) {
                            let displayValue = options.value;
                            $('<div>')
                                .text(displayValue)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                ];
            
                const dataGrid = $('#gridContainer').dxDataGrid({
                    dataSource: @json($hcfundlist),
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
                    columns: columns,
                    headerFilter: {
                        visible: true,
                        allowSearch: true,
                        showRelevantValues: true,
                    },
                    summary: {
                        totalItems: [
                            {
                                column: 'Not_Resolved_Cases',
                                summaryType: 'sum',
                                displayFormat: 'Total: {0}'
                            },
                            {
                                column: 'Resolved_Cases',
                                summaryType: 'sum',
                                displayFormat: 'Total: {0}'
                            },
                            {
                                column: 'CAMPOFFICER_not_updated_But_Resolved',
                                summaryType: 'sum',
                                displayFormat: 'Total: {0}'
                            }
                        ]
                    },
                    onContentReady: function(e) {
                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                        $(e.element).find('.dx-button').css('background-color', 'green'); 
                    },
                    export: {
                        enabled: true,
                        fileName: 'PWDs_HIMMAT_CARD_Issues_Stats',
                        allowExportSelectedData: false,
                    },
                    
                }).dxDataGrid('instance');
            </script>
            
        </div>
    </div>
@endsection
