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

                    function gtag() {
                        dataLayer.push(arguments);
                    }
                    gtag('js', new Date());
                    gtag('config', 'G-MEJMNHHFKH');
                </script>
            </head>


            <!-- <button> registration css -->
            </header>



            <div class="mt-4">


                <div class="card">

                    <div class="card-body">
                        @auth
                            @if (auth()->user()->hasRole('Directorpcrdp'))
                                <div class="row">

                                    <!-- Grid column -->

                                    <div class="col-md-12">

                                        <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                            SPECIAL PWD's HIMMAT CARD
                                        </h1>

                                    </div>

                                    <!-- Grid column -->

                                </div>
                                @if (session('status'))
                                    <div class="alert alert-info">
                                        {{ session('status') }}
                                    </div>
                                @endif
                                <!-- Grid row -->
                                <div class="dx-viewport demo-container ">
                                    <div class="table-responsive mx-auto" id="gridContainer">
                                    </div>
                                </div>
                            @else
                                <div class="col-md-12">

                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                        YOU HAVE NO RIGHTS TO VIEW THIS PAGE
                                    </h1>
                                </div>
                            @endif
                        @endauth
                        <!-- Grid row -->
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
                // Passing the $id from the server-side to JavaScript
                const id = '{{ $id }}'; // This will contain the value of $id

                let columns = [{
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
                        dataField: 'district',
                        caption: 'District',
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
                        dataField: 'total_sp_pwds',
                        caption: 'Total Special',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'total'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/total')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'registered_sp_pwds',
                        caption: 'PWD`s in System',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'insystem'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/insystem')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'notregistered_sp_pwds',
                        caption: 'PWD`s Not in System',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'notinsystem'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/notinsystem')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'certified_sp_pwds',
                        caption: 'Certified PWDs',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'certified'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/certified')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'himmat_sp_pwds',
                        caption: 'Total PWD`s in HimmatCard',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'enrolled'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/enrolled')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'himmat_notass_pwds',
                        caption: 'Eligible for HimmatCard (Not Assigned)',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'notassigned'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/notassigned')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'himmat_done_pwds',
                        caption: 'Total Himmat Card Success',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'success'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/success')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        dataField: 'himmat_incon_pwds',
                        caption: 'PWD`s Enrolled in Other Programs',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'inotherconcessions'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/inotherconcessions')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },{
                        dataField: 'himmat_pmt45_pwds',
                        caption: 'Total PWD`s PMTSCORE is greater than 45',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'pmtgreater'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/pmtgreater')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },{
                        dataField: 'himmat_pmtnot_pwds',
                        caption: 'Total PWD`s don`t have PMTSCORE',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'nopmt'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/nopmt')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    },{
                        dataField: 'fityes_pwds',
                        caption: 'Total PWD`s are Fit to Work (YES)',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 180,
                        visible: (id === 'fityes'),
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .text(options.value)
                                .attr('href', '/director/himmatcard/pwd/fityes')
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                })
                                .appendTo(container);
                        }
                    }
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

                    columns: columns, // Pass the conditional columns array here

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
