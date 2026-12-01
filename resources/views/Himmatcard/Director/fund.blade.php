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
                        @auth
                            @if (auth()->user()->hasRole('Directorpcrdp'))
                            <div class="row">

                                <!-- Grid column -->
    
                                <div class="col-md-12">
    
                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                        HIMMAT CARD FUND`s
                                    </h1>
    
                                </div>
    
                                <!-- Grid column -->
    
                            </div>
                            @if(session('status'))
                                <div class="alert alert-info">
                                    {{ session('status') }}
                                </div>
                            @endif
                            <!-- Grid row -->
                            <div class="dx-viewport demo-container ">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#approvalModal">
                                    ADD HC Fund`s
                                </button>
                                <div class="modal fade" id="approvalModal" tabindex="-1" role="dialog" aria-labelledby="approvalModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="approvalModalLabel">HC FUND`s APPROVAL FORM</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="approvalForm" method="POST" action="/director/himmatcard/addfund" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="approvedAmount"><b>Amount Approved By:</b></label>
                                                        <input type="text" class="form-control" value="{{ auth()->user()->name }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="approvedAmount"><b>Approved Amount:</b></label>
                                                        <input type="number" class="form-control" id="approvedAmount" name="approved_amount" min="0" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="approvedDate"><b>Approved Date:</b></label>
                                                        <input type="date" class="form-control" id="approvedDate" name="adate" required>
                                                    </div>
                                                    <button type="submit" class="btn btn-success">SUBMIT</button>
                                                </form>
                                                <script>
                                                    document.getElementById('approvedAmount').addEventListener('input', function () {
                                                        if (this.value < 0) {
                                                            this.value = 0;
                                                        }
                                                    });
                                                </script>                                            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive mx-auto" id="gridContainer" >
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

                    columns: [{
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
                            dataField: 'user_id',
                            caption: 'FUND`s ADDED BY',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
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
                            dataField: 'adate',
                            caption: 'APPROVED DATE',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
                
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
                            dataField: 'approved_amount',
                            caption: 'APPROVED FUND`s',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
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
                            
                            dataField: 'remaining_amount',
                            caption: 'NEW BALANCE',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
                            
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
                            
                            dataField: 'balance_amount',
                            caption: 'REMAINING AMOUNT',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
                            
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
                            
                            dataField: 'distributed_amount',
                            caption: 'DISTRIBUTED AMOUNT',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
                            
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
                            
                            dataField: 'topup_remaining_amount',
                            caption: 'REMAINING TOPUP FUND`s',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
                            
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
                            
                            dataField: 'topup_distributed_amount',
                            caption: 'DISTRIBUTED TOPUP FUND`s',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 180,
                            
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
