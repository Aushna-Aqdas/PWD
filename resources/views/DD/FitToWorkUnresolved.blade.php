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
                            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
                            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                            <link rel="stylesheet" href="/css/style1.css">

                            {{-- /Table --}}
                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                            <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.2.1/exceljs.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
                            <script src="https://cdn3.devexpress.com/jslib/22.1.4/js/vectormap.js"></script>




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

                            .centered-flex-container {
                                display: flex;
                                justify-content: center;
                                align-items: center;
                            }

                            .child-flex-item {
                                margin: 0 5px;
                                /* Minimal spacing between child elements */
                            }

                            .label-text {
                                font-weight: bold;
                                color: #333;
                                /* Darker color for label */
                            }

                            .variable-text {
                                font-weight: normal;
                                color: #007BFF;
                                /* Blue color for variable content */
                            }

                            .pt-3 {
                                padding-top: 1rem;
                            }

                            .pb-4 {
                                padding-bottom: 1.5rem;
                            }

                            .text-center {
                                text-align: center;
                            }

                            .font-up {
                                text-transform: uppercase;
                            }

                            .danger-text {
                                color: red;
                            }
                        </style>
                        <!-- <button> registration css -->
                        </header>



                        <div class="container-fluid mt-4">


                            <div class="card mb-4">

                                <div class="card-body">

                                    <!-- Grid row -->

                                    <div class="row">

                                        <!-- Grid column -->

                                        <div class="col-md-12">

                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                                Fit to Work Cases (Not Defined)
                                            </h1>

                                            <div class="centered-flex-container">
                                                <h4 class="pt-3 pb-4 text-center font-up danger-text child-flex-item">
                                                    <span class="label-text">Total:</span>
                                                    <span class="variable-text">{{$resolvedCount+$pending}}</span>
                                                </h4>
                                                <h4 class="pt-3 pb-4 text-center font-up danger-text child-flex-item">
                                                    <span class="label-text">Pending:</span>
                                                    <span class="variable-text">{{$pending}}</span>
                                                </h4>
                                                <h4 class="pt-3 pb-4 text-center font-up danger-text child-flex-item">
                                                    <span class="label-text">Resolved:</span>
                                                    <span class="variable-text">{{$resolvedCount}}</span>
                                                </h4>
                                            </div>






                                        </div>

                                        <!-- Grid column -->

                                    </div>




                                    <!-- Grid row -->

                                    <div class="dx-viewport demo-container">
                                        <div class="table-responsive p-0 m-4" id="gridContainer">
                                        </div>
                                    </div>


                                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title" id="exampleModalLabel" style="font-weight: bold;">Confirmation</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                </div>
                                                <div class="modal-body">

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary" id="update">Update Fit to Work</button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                                </p>
                                &nbsp;
                            </div>
                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

                            <script>
                                window.onresize = function() {
                                    window.location.reload();
                                };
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
                                $(document).ready(function() {

                                    $('.btn-primary').click(function() {
                                        $('#exampleModal').modal('show');
                                    });
                                    $('.btn-secondary').click(function() {
                                        $('#exampleModal').modal('hide');
                                    });
                                    $('.close').click(function() {
                                        $('#exampleModal').modal('hide');
                                    });

                                    $('#update').click(function() {
                                        const ftwValue = $('#ftw').val();
                                        const pwd_id = $('#hiddenNumber').val();
                                        if (!ftwValue) {
                                            alert('Please Select a Value for Fit to Work...!');
                                            console.log(pwd_id);
                                            return;
                                        }
                                        $('#exampleModal').modal('hide');
                                        UpdateFitToWork(pwd_id, ftwValue);

                                    });


                                    const dropdown = $('<select>')
                                        .attr('id', 'ftw')
                                        .css({
                                            width: '100%',
                                            backgroundColor: '#f0f0f0',
                                            border: '1px solid #ccc',
                                            borderRadius: '4px',
                                            padding: '5px'
                                        });


                                    $('<option>')
                                        .text('Update Fit to Work')
                                        .val('')
                                        .attr('disabled', 'disabled')
                                        .attr('selected', 'selected')
                                        .appendTo(dropdown);
                                    $('<option>')
                                        .text('Yes')
                                        .val('Yes')
                                        .appendTo(dropdown);

                                    $('<option>')
                                        .text('No')
                                        .val('No')
                                        .appendTo(dropdown);

                                    $(dropdown).appendTo('.modal-body');

                                })

                                function UpdateFitToWork(id, value) {
                                    $.ajax({
                                        url: "{{ url('fitToWorkUpdate') }}",
                                        type: "POST",
                                        data: {
                                            id: id,
                                            value: value,
                                            _token: '{{ csrf_token() }}'
                                        },
                                        dataType: 'json',
                                        success: function(result) {

                                            location.reload();
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Error:', error);
                                        },

                                    });
                                }
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($UnresolvedCases),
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
                                            caption: 'Sr. No.',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            width: 60,
                                            cellTemplate: function(container, options) {
                                                var pageIndex = dataGrid.pageIndex();
                                                var pageSize = dataGrid.pageSize();
                                                var rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                                $('<div>')
                                                    .text(rowIndex)
                                                    .appendTo(container);
                                            }
                                        }, {

                                            caption: 'Full Name',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            calculateCellValue: function(data) {
                                                return `${data.firstname} ${data.lastname}`;
                                            },
                                            cellTemplate: function(container, options) {
                                                $('<div>')
                                                    .text(options.value)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset',
                                                        flex: 1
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
                                            dataField: 'phone',
                                            caption: 'Phone No',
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
                                            dataField: 'adate',
                                            caption: 'Board Date',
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
                                            dataField: 'regnum',
                                            caption: 'PCRDP #',
                                            alignment: 'center',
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
                                        // {

                                        //     dataField: 'district',
                                        //     caption: 'District',
                                        //     alignment: 'center',
                                        //     cssClass: 'bullet',
                                        //     cellTemplate: function(container, options) {
                                        //         $('<div>')
                                        //             .text(options.value)
                                        //             .css({
                                        //                 whiteSpace: 'normal',
                                        //                 overflow: 'visible',
                                        //                 textOverflow: 'unset'
                                        //             })
                                        //             .appendTo(container);
                                        //     }
                                        // },
                                        {

                                            dataField: 'typeofd',
                                            caption: 'Type of Disability',
                                            alignment: 'center',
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
                                        }, {

                                            dataField: 'causeofd',
                                            caption: 'Cause of Disability',
                                            alignment: 'center',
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
                                        }, , {

                                            dataField: 'fittowork',
                                            caption: 'Fit to Work',
                                            alignment: 'center',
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
                                        }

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

                                $('#gridContainer').dxDataGrid({
                                    export: {
                                        enabled: true
                                    },
                                    onExporting: function(e) {
                                        var workbook = new ExcelJS.Workbook();
                                        var worksheet = workbook.addWorksheet('Main sheet');
                                        DevExpress.excelExporter.exportDataGrid({
                                            worksheet: worksheet,
                                            component: e.component,
                                            customizeCell: function(options) {
                                                options.excelCell.font = {
                                                    name: 'Calibri',
                                                    size: 11
                                                };
                                                options.excelCell.alignment = {
                                                    horizontal: 'left'
                                                };
                                            }
                                        }).then(function() {
                                            workbook.xlsx.writeBuffer().then(function(buffer) {
                                                saveAs(new Blob([buffer], {
                                                    type: 'application/octet-stream'
                                                }), 'Fit to work (Not Defined)');
                                            });
                                        });
                                    }
                                });
                            </script>

                            <script>

                            </script>
                            @endsection
                        </div>

                    </div>
                </div>
</x-app-layout>
