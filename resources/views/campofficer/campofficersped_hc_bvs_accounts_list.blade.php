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
                                                    PWD's Biometric For HC Verification
                                                </h1>
                                                <p class="text-center font-bold font-up" style="color: red;">
                                                    Officials are strictly prohibited from issuing "Himmat Cards" without
                                                    first completing the mandatory BIOMETRIC verification of the user.
                                                </p>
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
                                            <h5 class="modal-title" id="myModalLabel">Add Details for <span
                                                    id="userName"></span></h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="detailsForm">
                                                <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id">
                                                <input type="hidden" id="accountNo" name="account_no">
                                                <div class="form-group">
                                                    <label for="cardNumber"><b>Card Receive : </b></label>
                                                    <div>
                                                        <label><input type="radio" name="card_no" value="yes"> Yes
                                                        </label>
                                                        <label><input type="radio" name="card_no" value="no"> No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="bvs"><b>Biometric : </b></label>
                                                    <div>
                                                        <label><input type="radio" name="bvs" value="yes"> Yes
                                                        </label>
                                                        <label><input type="radio" name="bvs" value="no"> No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for=""><b>Status : </b></label>
                                                    <div>
                                                        <select class="form-control" id="bvs_status" name="bvs_status">
                                                            <option value="">PWD File Status</option>
                                                            @foreach (App\Models\HcbopBvsissue::all() as $key => $value)
                                                                <option value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="remarks"><b>Remarks : </b></label>
                                                    <textarea id="remarks" name="remarks" placeholder="Enter remarks"></textarea>
                                                </div>
                                                {{-- <div class="form-group">
                                                    <label for="selfie"><b>Take a picture with PWD / Guardian:</b></label>
                                                    <input type="file" id="selfie" name="selfie" accept="image/*"
                                                        class="form-control">
                                                    <small class="form-text text-muted">Accepted formats: JPEG, PNG.</small>
                                                </div> --}}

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
                                            caption: 'Phone',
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
                                            dataField: 'beneficiary_status',
                                            caption: 'Beneficiary Status',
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
                                            caption: 'PWD Info',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            // width: 112,
                                            cellTemplate: function(container, options) {
                                                const data = options.data;

                                                // Create a div for each value with label in bold
                                                const content = `
                                                    <div>
                                                        <strong>Full Name:</strong> ${data.pwd_fname} &nbsp; ${data.pwd_lname}<br>
                                                        <strong>Gender:</strong> ${data.pwd_gender}<br>
                                                        <strong>CNIC:</strong> ${data.pwd_cnic}<br>
                                                        <strong>School:</strong> ${data.school}
                                                    </div>
                                                `;

                                                // Append the content to the container
                                                $(content).css({
                                                    whiteSpace: 'normal',
                                                    overflow: 'visible',
                                                    textOverflow: 'unset'
                                                }).appendTo(container);
                                            }
                                        },
                                                                                {
                                            dataField: 'school',
                                            caption: 'School Name',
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
                                            dataField: 'tehsil',
                                            caption: 'Tehsil',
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
                                        // {
                                        //     dataField: 'sms_date',
                                        //     caption: 'SMS Date',
                                        //     dataType: 'string',
                                        //     alignment: 'center',
                                        //     allowGrouping: false,
                                        //     cssClass: 'bullet',
                                        //     // width: 112,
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
                                            caption: 'Actions',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            cellTemplate: function(container, options) {
                                                var addDetailsButton = $('<button class="btn btn-sm btn-primary">')
                                                    .text('Add Details')
                                                    .on('click', function() {
                                                        openModal(options.data.account_no, options.data.name, options.data
                                                            .pwdpinfos_id);
                                                    });
                                                container.append(addDetailsButton);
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
                                    $('#accountNo').val(account_no);
                                    $('#userName').text(user_name);
                                    $('#pwdpinfos_id').val(pwdpinfosId);
                                    $('#myModal').modal('show');
                                }

                                $(document).ready(function() {
                                    var csrfToken = $('meta[name="csrf-token"]').attr('content');

                                    $('#detailsForm').on('submit', function(event) {
                                        event.preventDefault();

                                        var formData = new FormData(); // Use FormData for file uploads
                                        formData.append('card_no', $('input[name="card_no"]:checked').val());
                                        formData.append('bvs', $('input[name="bvs"]:checked').val());
                                        formData.append('bvs_status', $('#bvs_status').val());
                                        formData.append('remarks', $('#remarks').val());
                                        formData.append('account_no', $('#accountNo').val());
                                        formData.append('pwdpinfos_id', $('#pwdpinfos_id').val());
                                        formData.append('_token', csrfToken);

                                        // if ($('#selfie')[0].files.length > 0) {
                                        //     formData.append('selfie', $('#selfie')[0].files[0]);
                                        // }

                                        if (!formData.get('bvs') || !formData.get('account_no') || !formData.get('card_no') ||
                                            !formData.get('pwdpinfos_id') || !formData.get('bvs_status') || !formData.get('remarks')
                                        ) {
                                            alert('Please fill all required fields');
                                            return;
                                        }

                                        $.ajax({
                                            url: '/verifier/dashboard/hc_accounts/save-account-details',
                                            type: 'POST',
                                            data: formData,
                                            contentType: false, // Prevent jQuery from processing the data
                                            processData: false, // Prevent jQuery from converting it into a query string
                                            success: function(response) {
                                                $('#myModal').modal('hide');

                                                const accountNoToRemove = response.account_no;
                                                const dataGrid = $('#gridContainer').dxDataGrid('instance');

                                                const updatedData = dataGrid.option('dataSource').filter(item => item
                                                    .account_no !== accountNoToRemove);
                                                dataGrid.option('dataSource', updatedData);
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
