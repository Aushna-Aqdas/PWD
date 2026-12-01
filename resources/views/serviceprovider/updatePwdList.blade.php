@extends('frontside.layouts.app')
@section('content')
    <div class="container">
        <div class="" style="margin-left:17%;">

            <head>
                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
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

            <div class="mt-4">
                <div class="card">
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif
                        @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-12">
                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                    Update PWD`s Request
                                </h1>
                            </div>
                        </div>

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
            <style>
                .bullet {
                    background-color: #cfdaf5;
                }

                .profileImage {
                    max-width: 60px;
                    height: auto;
                    display: block;
                    margin-left: auto;
                    margin-right: auto;
                }

                .custom-btn {
                    background-color: rgb(93, 93, 187);
                    color: white;
                }

                .custom-btn:hover {
                    background-color: rgb(93, 93, 187);
                    color: white;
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
                                var lname = options.data.lastname;
                                if (lname == null || lname == "null") {
                                    lname = '';
                                }
                                $('<div>')
                                    .text(options.data.firstname + ' ' + lname)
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
                            caption: 'Phone #',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 100,

                            cellTemplate: function(container, options) {
                                var phoneno = options.value;
                                if (phoneno == null || phoneno == "null") {
                                    phoneno = '';
                                }
                                $('<div>')
                                    .text(phoneno)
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
                        {
                            caption: 'Actions',
                            alignment: 'center',
                            cssClass: 'bullet',

                            cellTemplate: function(container, options) {
                                var isServiceProvider =
                                    {{ auth()->user()->hasRole('serviceprovider') ? 'true' : 'false' }};
                                var requestId = options.data.id;
                                var requestUserId = options.data.user_id;
                                var regdate = options.data.regdate;
                                console.log('regdate', regdate);

                                var form = $('<form>').attr({
                                    method: 'GET',
                                    action: '/user-registration/' + requestId
                                });

                                $('<input>').attr({
                                    type: 'hidden',
                                    name: 'role',
                                    value: isServiceProvider ? 'serviceprovider' : ''
                                }).appendTo(form);

                                $('<input>').attr({
                                    type: 'hidden',
                                    name: 'id',
                                    value: options.data.id
                                }).appendTo(form);

                                $('<input>').attr({
                                    type: 'hidden',
                                    name: 'user_id',
                                    value: options.data.user_id
                                }).appendTo(form);


                                $.ajax({
                                    url: `/getassessmentreport/${requestId}`,
                                    method: 'GET',
                                    success: function(response) {
                                        var assrpt = response;
                                        var regb = assrpt.assrpt[0].regb;

                                        if (isServiceProvider) {

                                            var dropdownContainer = $('<div>').addClass(
                                                'dropdown-show custom-btn');
                                            var dropdownToggle = $('<a>').addClass(
                                                'btn dropdown-toggle ml-n2 custom-btn').attr({
                                                href: '#',
                                                role: 'button',
                                                id: 'dropdownMenuLink',
                                                'data-toggle': 'dropdown',
                                                'aria-haspopup': 'true',
                                                'aria-expanded': 'false'
                                            }).css('color', 'white').text('Edit Detail');

                                            var dropdownMenu = $('<div>').addClass('dropdown-menu')
                                                .attr('aria-labelledby', 'dropdownMenuLink');
                                            dropdownMenu.append($('<a>').addClass('dropdown-item').attr(
                                                    'href', '/basicInformationUpdate/' + requestId)
                                                .text('Basic Information'));
                                            dropdownMenu.append($('<a>').addClass('dropdown-item').attr(
                                                'href', '/userUpdate/' + requestId).text(
                                                'Personal Information'));
                                            dropdownMenu.append($('<a>').addClass('dropdown-item').attr(
                                                'href', '/educationupdate/' + requestId).text(
                                                'Education Information'));
                                            dropdownMenu.append($('<a>').addClass('dropdown-item').attr(
                                                'href', '/experienceupdate/' + requestId).text(
                                                'Experience Information'));


                                            if (new Date(regdate) < new Date('2021-10-01') && regb !=
                                                'THQ') {
                                                dropdownMenu.append($('<a>').addClass('dropdown-item')
                                                    .attr('href', '/medicalupdate/' + requestId)
                                                    .text('Medical Information'));
                                            } else if (new Date(regdate) < new Date('2023-07-01') &&
                                                regb == 'THQ') {
                                                dropdownMenu.append($('<a>').addClass('dropdown-item')
                                                    .attr('href', '/medicalupdate/' + requestId)
                                                    .text('Medical Information'));
                                            }

                                            dropdownContainer.append(dropdownToggle, dropdownMenu);
                                            container.append(form, dropdownContainer);
                                        }

                                        form.on('submit', function() {
                                            if (!isServiceProvider) {
                                                return false;
                                            }
                                        });
                                    },
                                    error: function(xhr, status, error) {
                                        console.error('Error fetching assessment reports:', error);
                                    }
                                });

                                container.append(form);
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
