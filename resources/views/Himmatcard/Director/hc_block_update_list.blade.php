<x-app-layout>
    <x-slot name="header">
        <meta name="csrf-token" content="{{ csrf_token() }}">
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
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">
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

                                    function gtag() {
                                        dataLayer.push(arguments);
                                    }
                                    gtag('js', new Date());
                                    gtag('config', 'G-MEJMNHHFKH');
                                </script>
                            </head>

                            </header>

                            <div class="container-fluid mt-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h1 class="pt-3 text-center font-bold font-up danger-text">
                                                    Block & Update PWD's at BOP
                                                </h1>
                                            </div>
                                        </div>
                                        <div class="dx-viewport demo-container"
                                            style="display: flex; justify-content: center; align-items: center;">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                </p>
                                &nbsp;
                            </div>

                            <div class="modal fade" id="myModal" tabindex="-1" role="dialog"
                                aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="myModalLabel"><strong>Block Verification</strong>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="detailsForm">
                                                <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id">
                                                <p><strong>Note:</strong>By checking this box, you are authorizing the
                                                    action to block the PWD account from BOP services.</p>
                                                <div class="form-group">

                                                    <label for="director_verification"><strong>Block PWD
                                                            Account</strong></label>
                                                    <div>
                                                        <label><input type="checkbox" name="director_verification"
                                                                value="yes"> YES
                                                        </label>
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="myModal1" tabindex="-1" role="dialog"
                                aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="myModalLabel"><strong>Update Verification</strong>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="detailsForm1">
                                                <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id">
                                                <p><strong>Note:</strong>Are you sure to update that PWD account
                                                    information.</p>
                                                <div class="form-group">

                                                    <label for="director_verification"><strong>Are you
                                                            sure?</strong></label>
                                                    <div>
                                                        <label><input type="checkbox" name="director_verification"
                                                                value="yes"> YES
                                                        </label>
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

                            <script>
                                window.onresize = function() {
                                    window.location.reload()
                                }
                            </script>
                            <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }
                            </style>
                            <script>
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($hc_accounts),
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
                                        },
                                        {
                                            alignment: 'center',
                                            caption: 'Name',
                                            // width: 110,
                                            calculateCellValue: function(data) {

                                                return data.name;
                                            },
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
                                            caption: 'Father Spouse Name',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            // width: 80,
                                            calculateCellValue: function(data) {
                                                return data.father_spouse_name;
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
                                            // width: 112,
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
                                            // width: 112,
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
                                            dataField: 'account_no',
                                            caption: 'Account No',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            // width: 112,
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
                                            // width: 112,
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
                                                // Create a button group to hold the buttons
                                                var buttonGroup = $('<div class="btn-group" role="group"></div>');

                                                // Create the "Block Account" button
                                                var addDetailsButton = $('<button class="btn btn-sm btn-primary">')
                                                    .text('Block Account')
                                                    .on('click', function() {
                                                        openModal(options.data.account_no, options.data.name, options.data
                                                            .pwdpinfos_id);
                                                    });

                                                // Create the "Update Details" anchor
                                                var editLink = $('<a class="btn btn-sm btn-secondary">')
                                                    .text('Update Details')
                                                    .attr('href', 'update_pwd_account?account_no=' + options.data.account_no + 
                                                                '&name=' + encodeURIComponent(options.data.name) + 
                                                                '&pwdpinfos_id=' + options.data.pwdpinfos_id);

                                                // Append buttons to the button group
                                                buttonGroup.append(addDetailsButton, editLink);

                                                // Append the button group to the container
                                                container.append(buttonGroup);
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
                            <script>
                                function openModal(account_no, user_name, pwdpinfosId) {
                                    $('#userName').text(user_name);
                                    $('#pwdpinfos_id').val(pwdpinfosId);
                                    // alert(JSON.stringify(pwdpinfosId, null, 2));
                                    $('#myModal').modal('show');

                                }

                                function openModal1(account_no, user_name, pwdpinfosId) {
                                    $('#userName').text(user_name);
                                    $('#pwdpinfos_id').val(pwdpinfosId);
                                    // alert(JSON.stringify(pwdpinfosId, null, 2));
                                    $('#myModal1').modal('show');

                                }

                                $(document).ready(function() {
                                    var csrfToken = $('meta[name="csrf-token"]').attr('content');

                                    $('#detailsForm').on('submit', function(event) {
                                        event.preventDefault();

                                        const formData = {
                                            director_verification: $('input[name="director_verification"]:checked').val(),
                                            pwdpinfos_id: $('#pwdpinfos_id').val(),
                                            _token: csrfToken
                                        };

                                        if (!formData.director_verification || !formData.pwdpinfos_id) {
                                            alert('Please fill all required fields');
                                            return;
                                        }

                                        $.ajax({
                                            url: '/director/himmatcard/block_account',
                                            type: 'POST',
                                            data: formData,
                                            success: function(response) {
                                                $('#myModal').modal('hide');

                                                const accountNoToRemove = response.account_no;
                                                const dataGrid = $('#gridContainer').dxDataGrid('instance');

                                                const updatedData = dataGrid.option('dataSource').filter(item => item
                                                    .account_no !== accountNoToRemove);
                                                dataGrid.option('dataSource',
                                                    updatedData);
                                                location.reload();
                                            },
                                            error: function(xhr, status, error) {
                                                console.error(error);
                                                alert('Error: ' + xhr.responseText);
                                            }
                                        });
                                    });
                                });

                                $(document).ready(function() {
                                    var csrfToken = $('meta[name="csrf-token"]').attr('content');

                                    $('#detailsForm1').on('submit', function(event) {
                                        event.preventDefault();

                                        const formData = {
                                            director_verification: $('input[name="director_verification"]:checked').val(),
                                            pwdpinfos_id: $('#pwdpinfos_id').val(),
                                            _token: csrfToken
                                        };

                                        if (!formData.director_verification || !formData.pwdpinfos_id) {
                                            alert('Please fill all required fields');
                                            return;
                                        }

                                        $.ajax({
                                            url: '/director/himmatcard/update_account',
                                            type: 'POST',
                                            data: formData,
                                            success: function(response) {
                                                $('#myModal1').modal('hide');

                                                const accountNoToRemove = response.account_no;
                                                const dataGrid = $('#gridContainer').dxDataGrid('instance');

                                                const updatedData = dataGrid.option('dataSource').filter(item => item
                                                    .account_no !== accountNoToRemove);
                                                dataGrid.option('dataSource',
                                                    updatedData);
                                                location.reload();
                                            },
                                            error: function(xhr, status, error) {
                                                console.error(error);
                                                alert('Error: ' + xhr.responseText);
                                            }
                                        });
                                    });
                                });
                            </script>
                        @endsection
                    </div>
                </div>
            </div>
</x-app-layout>
