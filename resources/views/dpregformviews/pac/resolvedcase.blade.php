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
                            </head>


                        <!-- registration <button> css -->
                        <style>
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
                        <!-- <button> registration css -->
                        </header>



                        <?php
                        
                        $i = 1;
                        
                        ?>

                        <div class="container mt-4">


                            <div class="card mb-4">

                                <div class="card-body">

                                    <!-- Grid row -->

                                    <div class="row">

                                        <!-- Grid column -->

                                        <div class="col-md-12">

                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Medical Reports Solved
                                                By PAC</h1>

                                        </div>

                                        <!-- Grid column -->

                                    </div>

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
                             <script>
                                window.onresize = function() {
                                    window.location.reload()
                                }
                                </script>
                                 <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }
                                .profileImage{
                                    max-width: 70px;
                                    height: auto;
                                    display: block;
                                    margin-left: auto;
                                    margin-right: auto;
                                }
                            </style>
                            <script>
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($docprofiles),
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
                                            caption: '#',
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
                                        },
                                        {
                                            dataField: 'image',
                                            caption: 'image',
                                            cssClass: 'bullet',
                                            alignment: 'center',
                                            width: 100,
                                            cellTemplate: function(container, options) {
                                                $('<img>')
                                                    .attr('src', '{{ asset('uploads/profileimg/') }}/' + options.value)
                                                    .addClass('profileImage')
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'first name',
                                            caption: 'Name',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
                                            calculateCellValue: function(data) {
                                                if(data.firstname == null)
                                                {
                                                    data.firstname = '';
                                                }
                                                return data.firstname;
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
                                            dataField: 'last name',
                                            caption: 'Last Name',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
                                            calculateCellValue: function(data) {
                                                if(data.lastname == null)
                                                {
                                                    data.lastname = '';
                                                }
                                                return data.lastname;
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
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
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
                                            caption: 'Phone #',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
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
                                            dataField: 'board_id',
                                            caption: 'Board',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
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
                                            dataField: 'Disability',
                                            caption: 'Disability Details',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
                                            cellTemplate: function(container, options) {
                                                $('<div id="text"></div>')
                                                    .text(options.data.natureofd + "\n" + options.data.causeofd + "\n" + options.data.typeofd)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            },
                                        },
                                        
                                        {
                                            dataField: 'suggestcause',
                                            caption: 'Suggested cause by board ',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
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
                                            dataField: 'pac_approval',
                                            caption: 'Suggested cause by PAC ',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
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
                                            dataField: 'pacremarks',
                                            caption: 'pac remarks',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            width: 212,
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
                                            width:212,
                                            cellTemplate: function(container, options) {
                                                $('<a style="" class="btn btn-sm btn-primary">')
                                                .text('View Assessment Report')
                                                    .attr('href', '/assessmentreport/' + options.data.id)
                                                    .appendTo(container);
                                                $('<br>').appendTo(container);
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
                                    // export: {
                                    //     enabled: true
                                    // },
                                    
                                }).dxDataGrid('instance');
                            </script>




                                     
                                                      

                                                    <?php $i++; ?>

                                             

                                </div>
                            </div>

                            </p>

                            <script>
                                $(document).ready(function() {
                                    $('#myTable').dataTable();
                                });
                            </script>


                            <script type="text/javascript" src="jquery.dataTables.js"></script>
                            <script type="text/javascript" src="dataTables.filter.html.js"></script>

                             <!-- Google tag (gtag.js) -->
                             <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                             <script>
                               window.dataLayer = window.dataLayer || [];
                               function gtag(){dataLayer.push(arguments);}
                               gtag('js', new Date());
                               gtag('config', 'G-MEJMNHHFKH');
                             </script>

                        </div>


                    @endsection
                </div>

            </div>
        </div>




</x-app-layout>