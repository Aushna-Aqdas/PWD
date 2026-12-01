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

                                {{-- /Table --}}

                                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />
                                     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
                            </head>

                        <!-- registration <button> css -->
                        <style>
                            .dxcaption{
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

                        <div class="container mt-4">
                            <div class="row">

                                <!-- Grid column -->

                                <div class="col-md-12">

                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">PWD`s App Users : ({{$num}})</h1>

                                </div>

                                <!-- Grid column -->

                            </div>

                            <div class="card mb-4">

                                <div class="card-body">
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
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                                
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />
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
                                    dataSource: @json($appdata),
                                    paging: {
                                        pageSize: 10,
                                    },
                                    pager: {
                                        showPageSizeSelector: true,
                                        allowedPageSizes: [25, 50, 100],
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
                                    // filterRow:{
                                    //     visible:true,
                                    // },
                                    // summary: {
                                    //     totalItems: [
                                    //         {
                                    //             column: 'CombinedDates',
                                    //             summaryType: 'count',
                                    //             customizeText: function(data) {
                                    //                 return 'Total Count';
                                    //             },
                                    //         },
                                    //         {
                                    //             column: 'Loggedin',
                                    //             summaryType: 'sum',
                                    //         },
                                    //         {
                                    //             column: 'Registered',
                                    //             summaryType: 'sum',
                                    //         },
                                    //         {
                                    //             column: 'Pwdpinfos',
                                    //             summaryType: 'sum',
                                    //         },
                                    //         {
                                    //             column: 'Appointments',
                                    //             summaryType: 'sum',
                                    //         },
                                    //         {
                                    //             column: 'UpdateInfos',
                                    //             summaryType: 'sum',
                                    //         },
                                    //         {
                                    //             column: 'Reassessments',
                                    //             summaryType: 'sum',
                                    //         },
                                    //         {
                                    //             column: 'NashemanRequests',
                                    //             summaryType: 'sum',
                                    //         },
                                    //         {
                                    //             column: 'DRTCrequests',
                                    //             summaryType: 'sum',
                                    //         },
                                    //     ],
                                    // },
                                    columns: [
                                        {
                                                caption: 'Date',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    const dateValue = new Date(data.CombinedDates);
                                                    return dateValue.toLocaleDateString();
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold', 
                                                            
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<div>')
                                                        .text(options.value)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset',
                                                            fontSize: '16px'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {       
                                                dataField: 'Loggedin',
                                                caption: 'PWD`s SignIn',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var checkLoggedin = data.Loggedin;
                                                    if (checkLoggedin == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.Loggedin;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/Loggedin/' + options.data.CombinedDates)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                dataField: 'Registered',
                                                caption: 'PWD`s SignUp',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var checkRegistered = data.Registered;
                                                    if (checkRegistered == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.Registered;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/Registered/' + options.data.CombinedDates)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                dataField: 'Pwdpinfos', 
                                                caption: 'PWD`s Registration',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var checkPwdpinfos = data.Pwdpinfos;
                                                    if (checkPwdpinfos == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.Pwdpinfos;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/Pwdpinfos/' + options.data.CombinedDates)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {   
                                                dataField: 'Appointments',
                                                caption: 'PWD`s Appointments',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var checkAppointments = data.Appointments;
                                                    if (checkAppointments == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.Appointments;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/Appointments/' + options.data.CombinedDates)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                caption: 'PWD`s UpdateInfos Requests',
                                                dataField: 'UpdateInfos',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var check = data.UpdateInfos;
                                                    if (check == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.UpdateInfos;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/UpdateInfos/' + options.data.CombinedDates)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                caption: 'PWD`s Reassessments',
                                                dataField: 'Reassessments',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var checkReassessments = data.Reassessments;
                                                    if (checkReassessments == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.Reassessments;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/Reassessments/' + options.data.CombinedDates)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                caption: 'PWD`s DRTC Requests',
                                                dataField: 'DRTCrequests',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var checkDRTCrequests = data.DRTCrequests;
                                                    if (checkDRTCrequests == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.DRTCrequests;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/DRTCrequests/' + options.data.CombinedDates)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                caption: 'PWD`s Nasheman Requests',
                                                dataField: 'NashemanRequests',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 220,
                                                calculateCellValue: function(data) {
                                                    var checkNashemanRequests = data.NashemanRequests;
                                                    if (checkNashemanRequests == null) {
                                                        return '0';
                                                    } else {
                                                        return  data.NashemanRequests;
                                                    }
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
                                                        .attr('href', '/director/appdatapwdstats/NashemanRequests/' + options.data.CombinedDates)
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
                                  
             

                                }).dxDataGrid('instance');
                                </script>
                           
                                </div>
                            </div>

                            </p>

                        </div>


                    @endsection
                </div>

            </div>
        </div>




</x-app-layout>
