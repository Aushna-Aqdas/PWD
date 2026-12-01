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

                            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                            <link rel="stylesheet" href="/css/style1.css">

                            {{-- /Table --}}

                            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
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
                        <!-- <button> registration css -->
                        </header>



                        <div class="container-fluid mt-4">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">

                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                                Updated and Accurate PWD`s Data
                                            </h1>



                                        </div>

                                        <!-- Grid column -->

                                    </div>

                                    <!-- Grid row -->

                                    <div class="dx-viewport demo-container">
                                        <div class="table-responsive p-0 m-4" id="gridContainer">
                                        </div>
                                    </div>

                                    <div style="width: 100%; text-align: center; display: flex; flex-direction: column; align-items: center;">
                                        <div id="activityIndicator" class="spinner-border text-primary mb-3" role="status" style="display: none;"></div>
                                        <div style="width: 50%; display: flex; justify-content: space-between; align-items: center;">
                                            <button type="button" class="btn btn-primary" id="inc" onclick="previousTenEntries()" style="width: 30%;">Previous</button>
                                            <button type="button" class="btn btn-primary" id="dec" onclick="nextTenEntries()" style="width: 30%;">Next</button>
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
                            let currentOffset = 0;

                            const activityIndicator = document.getElementById("activityIndicator");

                            function fetchData(offset) {
                                $.ajax({
                                    url: `/`,
                                    type: 'GET',

                                    success: function(response) {
                                        console.log(response)

                                        $('#gridContainer').dxDataGrid({
                                            dataSource: response.showInfo,

                                        });


                                    },
                                    error: function(xhr, status, error) {
                                        console.error('Error:', error);
                                    },
                                    complete: function() {
                                        activityIndicator.style.display = "none";
                                    }
                                });
                            }

                            function nextTenEntries() {

                                activityIndicator.style.display = "block";
                                currentOffset += 10;
                                fetchData(currentOffset);
                            }


                            function previousTenEntries() {
                                activityIndicator.style.display = "block";
                                currentOffset = Math.max(0, currentOffset - 10);

                                fetchData(currentOffset);
                            }


                            $(document).ready(function() {
                                fetchData(currentOffset);
                            });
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
                                dataSource: @json($showInfo),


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
                                        dataField: 'firstname',
                                        caption: 'First Name',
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
                                                    textOverflow: 'unset',
                                                    flex: 1
                                                })
                                                .appendTo(container);
                                        }
                                    },
                                    {
                                        dataField: 'lastname',
                                        caption: 'Last Name',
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
                                    }, {
                                        dataField: 'relationship',
                                        caption: 'Relationship',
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

                                        dataField: 'father_spouse_name',
                                        caption: 'Father/Spouse Name',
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

                                        dataField: 'adistrict',
                                        caption: 'District',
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

                                        dataField: 'phone',
                                        caption: 'Phone no',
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
                                    {

                                        dataField: 'ppaddress',
                                        caption: 'Present Address',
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
                                    {

                                        dataField: 'paddress',
                                        caption: 'Permanent Address',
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
                                    {

                                        dataField: 'gender',
                                        caption: 'Gender',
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
                                    {

                                        dataField: 'religion',
                                        caption: 'Religion',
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
                                    },
                                    {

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
                                    },
                                    {

                                        dataField: 'regnum',
                                        caption: 'PCRDP No',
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
                                    {

                                        dataField: 'adate',
                                        caption: 'Dated',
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
                                    {

                                        dataField: 'pmtscore',
                                        caption: 'PMT score',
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
                        </script>
                        @endsection
                    </div>

                </div>
            </div>
</x-app-layout>