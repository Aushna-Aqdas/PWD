@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- CreatePWD user --}}

            <head>
                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                {{-- /Table --}}

                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                  <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
            </head>


            <!-- <button> registration css -->
            </header>
           

            <div class="mt-4">
                <div class="card">
                    <div class="card-body">
                        <div class="col-md-12">

                            <h3><b>{{ $type }} Live Certificates</h3>
            
                        </div>

                        <!-- Grid row -->

                        <div class="row">

                            <!-- Grid column -->

                           
                            <div class="col-md-12">
                                <style>
                                    .stats-row {
                                        display: flex;
                                        justify-content: center;
                                        /* Centers items horizontally */
                                        align-items: center;
                                        /* Centers items vertically */
                                        text-align: center;
                                        /* Ensures text alignment within items */
                                        margin: 20px 0;
                                        flex-wrap: wrap;
                                    }

                                    .stats-row h6 {
                                        margin: 0 10px;
                                        /* Add space between items */
                                    }
                                </style>

                            </div>
                            <!-- Grid column -->

                        </div>
                        @if (session('message'))
                            <div class="alert alert-info">
                                {{ session('message') }}
                            </div>
                        @endif

                        <!-- Grid row -->
                        <div class="dx-viewport demo-container ">
                            <div class="table-responsive mx-auto" id="gridContainer">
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
                    dataSource: @json($data),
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
                            dataField: 'profilepic',
                            caption: 'Profile',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<img>')
                                    .attr('src', options.value)
                                    .attr('alt', 'Profile Picture')
                                    .css({
                                        width: '50px', // Adjust the width as needed
                                        height: '50px', // Adjust the height as needed
                                        borderRadius: '50%', // Make it circular if needed
                                        objectFit: 'cover' // Ensure the image covers the specified width and height
                                    })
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
                                    .attr('href', '/appointment_not_schedule/')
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
                                    .attr('href', '/appointment_not_schedule/')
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
                                    .attr('href', '/appointment_not_schedule/')
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },

                        {
                            dataField: 'mboard_id',
                            caption: 'Board',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',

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
                                    .attr('href', '/appointment_not_schedule/')
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'regnum',
                            caption: 'PCRDP',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',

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
                                    .attr('href', '/appointment_not_schedule/')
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
                    export: {
                        enabled: false
                    },
                }).dxDataGrid('instance');
            </script>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
@endsection
