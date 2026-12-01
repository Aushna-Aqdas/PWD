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
                <link rel='stylesheet'
                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                {{-- /Table --}}

                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                    rel="stylesheet"/>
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

                        <!-- Grid row -->

                        <div class="row">

                            <!-- Grid column -->

                            <div class="col-md-12">

                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                    Idle/In-Active PWD`s 
                                </h1>

                            </div>
                            <div class="col-md-12">
                                <style>
                                    .stats-row {
                                        display: flex;
                                        justify-content: center; /* Centers items horizontally */
                                        align-items: center;    /* Centers items vertically */
                                        text-align: center;     /* Ensures text alignment within items */
                                        margin: 20px 0;    
                                        flex-wrap: wrap;
                                    }
                                    .stats-row h6 {
                                        margin: 0 10px;    /* Add space between items */
                                    }
                                </style>
                                <div class="text-center">
                                    @php
                                        $total  = $overall[0]->softdel+$overall[0]->reappoint+$overall[0]->expire_appointment+$overall[0]->appointment_not_schedule;
                                        $remain = $overall[0]->expire_appointment+$overall[0]->appointment_not_schedule;
                                    @endphp
                                    <h3><b>Total: </b>({{$remain}}/{{$total}})</h3>
                                    <div class="stats-row">
                                        <h6><b>Deleted PWD's: </b> {{ $overall[0]->softdel }}</h6>
                                        <h6><b>Re-Appointment PWD's: </b> {{ $overall[0]->reappoint }}</h6>
                                    </div>
                                </div>
                            </div>
                            <!-- Grid column -->

                        </div>
                        @if(session('message'))
                            <div class="alert alert-info">
                                {{ session('message') }}
                            </div>
                        @endif

                        <!-- Grid row -->
                        <div class="dx-viewport demo-container ">
                            <div class="table-responsive mx-auto" id="gridContainer" >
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
                var user_district = <?php echo $user_district; ?>;

                const dataGrid = $('#gridContainer').dxDataGrid({
                    dataSource: @json($registerserviceprovider),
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

                    columns: [
                        {
                            dataField: 'District',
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
                            dataField: 'expire_appointment',
                            caption:    'Expire Appointment',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            calculateCellValue: function(data) {
                                return  data.expire_appointment;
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
                                    .attr('href', '/expire_appointment/' + user_district)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                            
                        },
                        {
                            dataField: 'appointment_not_schedule',
                            caption:    'Only Submitted Application',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            calculateCellValue: function(data) {
                                return  data.appointment_not_schedule;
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
                                    .attr('href', '/appointment_not_schedule/' + user_district)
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
