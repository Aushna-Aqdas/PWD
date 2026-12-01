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
                                    PWD`s Registered
                                </h1>

                                @if (session('message'))
                                    <div class="alert alert-warning text-center">
                                        {{ session('message') }}
                                    </div>
                                @endif

                            </div>

                            <!-- Grid column -->

                        </div>

                        <!-- Grid row -->
                        <div class="dx-viewport demo-container ">
                            <a href="/serviceprovider/oldpwdappointmentlist"  class="btn btn-success" style="margin-left: auto; color:whitesmoke;">Do Old PWD's Appointment</a>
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

                    columns: [{
                            caption: '#',
                            alignment: 'center',
                            cssClass: 'bullet',
                            width: 50,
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
                            dataField: 'phoneno',
                            caption:    'Phone #',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 100,
                            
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
                            width: 100,
                            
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
                            dataField: 'board',
                            caption: 'Board',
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
                        // {
                        //     caption: 'Actions',
                        //     alignment: 'center',
                        //     cssClass: 'bullet',
                        //     cellTemplate: function(container, options) {
                        //             var isServiceProvider = {{ auth()->user()->hasRole('serviceprovider')? 'true': 'false' }};
                        //             var regButton = $('<a style="text:white;" class="btn btn-sm btn-warning">')
                        //             .text('Appointment')
                        //             .attr('href', '/appointment/create');
                        //             if(isServiceProvider){
                        //                 container.append(regButton);
                        //             }
                        //             else{
                        //                 container.text('');
                        //             }
                        //     }
                        // },
                        {
                        caption: 'Actions',
                        alignment: 'center',
                        cssClass: 'bullet',
                        cellTemplate: function(container, options) {
                            var isServiceProvider = {{ auth()->user()->hasRole('serviceprovider') ? 'true' : 'false' }};
                            var requestId = options.data.id; // Assuming the request ID is available in the data object
                            var requestuserId = options.data.user_id; // Assuming the request ID is available in the data object
                            
                            // Creating the form element
                            var form = $('<a>').attr({
                                href: '/suserCertificate/'+options.data.pwdpinfoid
                            });
                            
                            
                            // Creating the button
                            var regButton = $('<button>').addClass('btn btn-sm btn-success').text('View Certificate');
                            
                            // Appending the button to the form
                            form.append(regButton);
                            
                            // Appending the form to the container
                            container.append(form);
                            
                            // Handling form submission
                            form.on('submit', function() {
                                // If it's not a service provider, prevent the form from being submitted
                                if (!isServiceProvider) {
                                    return false;
                                }
                            });
                        }
                    },
                        {
                        caption: 'Actions',
                        alignment: 'center',
                        cssClass: 'bullet',
                        // width: 80,
                        
                        cellTemplate: function(container, options) {
                            var isServiceProvider = {{ auth()->user()->hasRole('serviceprovider') ? 'true' : 'false' }};
                            var requestId = options.data.id; // Assuming the request ID is available in the data object
                            var requestuserId = options.data.user_id; // Assuming the request ID is available in the data object
                            
                            // Creating the form element
                            var form = $('<form>').attr({
                                method: 'GET',
                                action: '/appointment/create'
                            });
                            
                            // Adding a hidden input field to store the role information
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'role',
                                value: isServiceProvider ? 'serviceprovider' : ''
                            }).appendTo(form);
                            
                            // Adding a hidden input field to store the request ID
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'id',
                                value: requestId
                            }).appendTo(form);
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'user_id',
                                value: requestuserId
                            }).appendTo(form);
                            
                            
                            // Creating the button
                            var regButton = $('<button>').addClass('btn btn-sm btn-warning').text('Appointment');
                            
                            // Appending the button to the form
                            form.append(regButton);
                            
                            // Appending the form to the container
                            container.append(form);
                            
                            // Handling form submission
                            form.on('submit', function() {
                                // If it's not a service provider, prevent the form from being submitted
                                if (!isServiceProvider) {
                                    return false;
                                }
                            });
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
