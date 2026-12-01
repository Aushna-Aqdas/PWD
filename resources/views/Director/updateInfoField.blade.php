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
                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Update
                                                Information PWD`s Summary</h1>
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

                            .profileImage {
                                max-width: 70px;
                                height: auto;
                                display: block;
                                margin-left: auto;
                                margin-right: auto;
                            }
                        </style>
                        <script>
                            var fieldname = <?php echo json_encode($name); ?>;
                            const dataGrid = $('#gridContainer').dxDataGrid({
                                dataSource: @json($update),
                                paging: {
                                    pageSize: 20,
                                },
                                pager: {
                                    showPageSizeSelector: true,
                                    allowedPageSizes: [50, 80, 120, 150],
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
                                        minWidth: 60,
                                        headerCellTemplate: function(header, info) {
                                            $('<div>')
                                                .text(info.column.caption)
                                                .css({
                                                    fontWeight: 'bold'
                                                })
                                                .appendTo(header);
                                        },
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
                                        caption: 'District Name',
                                        alignment: 'center',
                                        cssClass: 'bullet',

                                        dataType: 'string',
                                        minWidth: 200,
                                        dataField: 'dname',
                                        headerCellTemplate: function(header, info) {
                                            $('<div>')
                                                .text(info.column.caption)
                                                .css({
                                                    fontWeight: 'bold'
                                                })
                                                .appendTo(header);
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
                                        },
                                        calculateCellValue: function(data) {
                                            return data.dname;
                                        }
                                    },
                                    {
                                        caption: 'Board Name',
                                        alignment: 'center',
                                        cssClass: 'bullet',
                                        allowFiltering: true,
                                        wordWrapEnabled: true,
                                        minWidth: 200,
                                        calculateCellValue: function(data) {
                                            return data.mname;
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
                                        caption: 'Total Cases',
                                        alignment: 'center',
                                        cssClass: 'bullet',

                                        wordWrapEnabled: true,
                                        columns: [{
                                                caption: 'Total',
                                                calculateCellValue: function(data) {
                                                    if ( fieldname == 'phone') {
                                                        return data.total+data.totalphone;
                                                    }
                                                    else if (fieldname == 'image') {
                                                        return data.total+data.totalimage;
                                                    }
                                                    else if (fieldname == 'ppaddress') {
                                                        return data.total+data.totalppaddress;
                                                    }
                                                    else {
                                                        return data.total;
                                                    }
                                                },
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/total/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            },
                                            {
                                                caption: 'Web',
                                                calculateCellValue: function(data) {
                                                    if ( fieldname == 'phone') {
                                                        return data.webtotal+data.webphone;
                                                    }
                                                    else if (fieldname == 'image') {
                                                        return data.webtotal+data.webimage;
                                                    }
                                                    else if (fieldname == 'ppaddress') {
                                                        return data.webtotal+data.webppaddress;
                                                    }
                                                    else {
                                                        return data.webtotal;
                                                    }
                                                },
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/webtotal/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }, {
                                                caption: 'App ',
                                                // dataField: 'apptotal',
                                                calculateCellValue: function(data) {
                                                    if ( fieldname == 'phone') {
                                                        return data.apptotal+data.appphone;
                                                    }
                                                    else if (fieldname == 'image') {
                                                        return data.apptotal+data.appimage;
                                                    }
                                                    else if (fieldname == 'ppaddress') {
                                                        return data.apptotal+data.appppaddress;
                                                    }
                                                    else {
                                                        return data.apptotal;
                                                    }
                                                },
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/apptotal/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }
                                        ],
                                        headerCellTemplate: function(header, info) {
                                            $('<div>')
                                                .text(info.column.caption)
                                                .css({
                                                    fontWeight: 'bold'
                                                })
                                                .appendTo(header);
                                        },
                                    },
                                    {
                                        caption: 'Approved Cases',
                                        alignment: 'center',
                                        cssClass: 'bullet',
                                        allowFiltering: false,
                                        wordWrapEnabled: true,
                                        visible:(function() {
                                                    if (fieldname == 'image' || fieldname == 'phone' || fieldname == 'ppaddress') {
                                                        return false;
                                                    } else {
                                                        return true;
                                                    }
                                                })(),
                                        columns: [{
                                                caption: 'Total',
                                                dataField: 'approved',
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/approved/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            },
                                            {
                                                caption: 'Web',
                                                dataField: 'webapproved',
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/webapproved/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }, {
                                                caption: 'App ',
                                                dataField: 'appapproved',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                minWidth: 100,
                                                
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/appapproved/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }
                                        ],
                                        headerCellTemplate: function(header, info) {
                                            $('<div>')
                                                .text(info.column.caption)
                                                .css({
                                                    fontWeight: 'bold'
                                                })
                                                .appendTo(header);
                                        },
                                    },
                                    {
                                        caption: 'Rejected Cases',
                                        alignment: 'center',
                                        cssClass: 'bullet',
                                        allowFiltering: false,
                                        wordWrapEnabled: true,
                                        visible:(function() {
                                            if (fieldname == 'image' || fieldname == 'phone' || fieldname == 'ppaddress') {
                                                return false;
                                            } else {
                                                return true;
                                            }
                                        })(),
                                        columns: [{
                                                caption: 'Total',
                                                dataField: 'rejected',
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/rejected/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            },
                                            {
                                                caption: 'Web',
                                                dataField: 'webrejected',
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/webrejected/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }, {
                                                caption: 'App ',
                                                dataField: 'apprejected',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/apprejected/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }
                                        ],
                                        headerCellTemplate: function(header, info) {
                                            $('<div>')
                                                .text(info.column.caption)
                                                .css({
                                                    fontWeight: 'bold'
                                                })
                                                .appendTo(header);
                                        },
                                    },
                                    {
                                        caption: 'Pending Cases',
                                        alignment: 'center',
                                        cssClass: 'bullet',
                                        allowFiltering: false,
                                        wordWrapEnabled: true,
                                        visible:(function() {
                                            if (fieldname == 'image' || fieldname == 'phone' || fieldname == 'ppaddress') {
                                                return false;
                                            } else {
                                                return true;
                                            }
                                        })(),
                                        columns: [{
                                                caption: 'Total',
                                                dataField: 'pending',
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/pending/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            },
                                            {
                                                caption: 'Web',
                                                dataField: 'webpending',
                                                cssClass: 'bullet',
                                                alignment: 'center',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/webpending/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }, {
                                                caption: 'App ',
                                                dataField: 'apppending',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                minWidth: 100,
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofieldpwd/'+fieldname+'/apppending/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
                                            }
                                        ],
                                        headerCellTemplate: function(header, info) {
                                            $('<div>')
                                                .text(info.column.caption)
                                                .css({
                                                    fontWeight: 'bold'
                                                })
                                                .appendTo(header);
                                        },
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
            </div>
        @endsection
        </div>

        </div>
        </div>




</x-app-layout>
