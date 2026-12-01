@extends('frontside.layouts.app')
@section('content')
    <div class="container" style="margin-top: 5%; margin-left:20%">
        <div class="d-flex justify-content-center">
            <div class="container">
                <div class="card margin-left rounded-0 top">
                    <div class="card-header d-flex justify-content-center text-white" style="background-color:#832f2c;">
                        <h4>Disability Assessment Board(DAB) Having Missing Data</h4>
                    </div>
                    <h3 class="text-danger">
                        @if (session()->has('message'))
                            <div class="alert alert-danger">
                                {{ session()->get('message') }}
                            </div>
                        @endif

                    </h3>
                    <div class="card-header" style="background-color:#eac193;">
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-4">
            <div class="card mb-4">
                <div class="row mt-4" style="display: flex; align-items: flex-start;">
                    <div class="container" style="background-color: white; border: 2px solid #832f2c; border-radius: 8px;  width:240px; ">
                        <div style="display: flex; align-items: center;">
                            <h5 style="margin-right: 10px;">Certified TAB: <strong style="color: #832f2c; margin: 0;">{{$regbcheck[0]->totaltab}}</strong></h5>
                        </div>
                    </div>
                    <div class="container" style="background-color: white; border: 2px solid #832f2c; border-radius: 8px;  width:240px; ">
                        <div style="display: flex; align-items: center;">
                            <h5 style="margin-right: 10px;">Certified DAB: <strong style="color: #832f2c; margin: 0;">{{$regbcheck[0]->totaldab}}</strong></h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                   
                    <!-- Grid row -->
                    <div class="row">
                        <!-- Grid column -->
                        <!--  -->
                        <div class="col-md-12"></div>
                        <!-- Grid column -->
                    </div>
                    <!-- Grid row -->
                    <div class="dx-viewport demo-container d-flex justify-content-center">
                        <div class="" id="gridContainer"></div>
                    </div>
                    <div class="note">

                        <h5>Note :</h5>
                        <ul>
                            <li><b>Priority 01:</b> Old data before October 1, 2021, is not live.</li>
                            <li><b>Priority 02:</b>The data that is currently live is missing required fields related to the
                                Disability Certificate.</li>
                        </ul>
                    </div>
                    <style>
                        .note {
                            padding-top: 10px;
                            margin-top: 10px;
                            padding: 20px;
                            border: 1px solid #ced4da;
                            border-radius: 8px;
                        }

                        .note h5 {
                            color: #050E18;
                        }

                        .note ul {
                            list-style-type: disc;
                            margin-left: 20px;
                        }
                    </style>
                </div>
            </div>
            &nbsp;
        </div>
    </div>
@endsection
@section('script')
    <script>
        window.onresize = function() {
            window.location.reload()
        }
    </script>
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
    {{-- <style>
    .bullet {
        background-color: #CFDAF5;
    }

    .profileImage {
        max-width: 70px;
        height: auto;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
</style> --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.3/css/dx.light.css">
    {{-- <link rel="stylesheet" href="index.css"> --}}
    <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.0.1/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        var i = 0;
        $("#gridContainer").dxDataGrid({
            dataSource: @json($totaldabs),
            paging: {
                pageSize: 10,
            },
            pager: {
                showPageSizeSelector: true,
                allowedPageSizes: [10, 25, 50, 100],
            },
            remoteOperations: false,
            groupPanel: {
                visible: false
            },
            grouping: {
                autoExpandAll: false,
            },
            summary: {
                totalItems: [{
                        column: 'dname',
                        summaryType: 'count',
                        customizeText: function(data) {
                            return 'Total Count';
                        },
                    },
                    {
                        column: 'priority1',
                        summaryType: 'sum',
                    },
                    {
                        column: 'priority2',
                        summaryType: 'sum',
                    },
                ],
            },
            columns: [{
                    dataField: 'dname',
                    caption: "District",
                    cssClass: "bullet",
                    disableColumnReorder: true,
                    alignment: 'center',
                },
                {
                    dataField: 'bname',
                    caption: "DAB",
                    cssClass: "bullet",
                    disableColumnReorder: true,
                    alignment: 'center',
                },
                // {
                //     dataField: 'totalpwd',
                //     caption: "  Total PWDs", // provides actual values
                //     cssClass: "bullet",
                //     allowFiltering: false,
                //     alignment: 'center',
                //     cellTemplate: function(container, options) {
                //         // console.log(options,options.data);
                //         $('<a style="" class="">')
                //             .text(options.value)
                //             // .attr('href', '/dd/missingdatapwd/' + options.data.bid)
                //             .css({
                //                 whiteSpace: 'normal',
                //                 overflow: 'visible',
                //                 textOverflow: 'unset'
                //             })
                //             .appendTo(container);
                //     },
                // },
                {


                    caption: "  Priority", // provides actual values
                    cssClass: "bullet",
                    allowFiltering: false,
                    alignment: 'center',
                    headerFilter: {
                        allowSearch: true
                    },
                    columns: [{
                            caption: "Priority 01",
                            dataField: 'priority1',
                            cssClass: "bullet",
                            allowFiltering: false,
                            alignment: 'center',
                            cellTemplate: function(container, options) {
                                $('<a style="" class="">')
                                    .text(options.value)
                                    .attr('href', '/dd/missingPriorityOne/' + options.data.bid)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            },
                        },
                        {
                            caption: "Priority 02",
                            dataField: 'priority2',
                            cssClass: "bullet",
                            allowFiltering: false,
                            alignment: 'center',
                            cellTemplate: function(container, options) {
                                $('<a style="" class="">')
                                    .text(options.value)
                                    .attr('href', '/dd/missingPriorityTwo/' + options.data.bid)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            },

                        }
                    ]
                },
            ],
            onContentReady: function(e) {
                $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', 'lightblue').css(
                    'color', 'white').css('font-weight', 'bold').css('font', '28px').css('text-align',
                    'center').css('word-wrap', 'break-word');
                $(e.element).find('.dx-datagrid-content').css('text-align', 'center');
            },
            allowColumnReordering: true,
            allowColumnResizing: false,
            rowAlternationEnabled: true,
            columnAutoWidth: true,
            showBorders: true,
            width: "100%",
        }).dxDataGrid("instance");
    </script>

    {{-- <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script> --}}
@endsection
