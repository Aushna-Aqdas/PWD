<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
            {{ __('Dashboard') }}

        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                    <x-jet-welcome />

                </div>

            </div>
        </div>
        @section('content')

            {{-- <div class="container-fluid d-flex justify-center" > --}}


            <head>

                <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                <style>
                    .dx-datagrid .dx-toolbar .dx-datagrid-search-panel {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }

                    .dx-datagrid {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }

                    .dx-datagrid-headers .dx-datagrid-filter-row {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }

                    .dx-datagrid-search-panel input {
                        background-color: rgba(0, 0, 0, 0) !important;
                        color: inherit;
                    }

                    .dx-widget .dx-visibility-change-handler {
                        background-color: rgba(0, 0, 0, 0) !important;
                    }

                    #h1 {
                        font-size: 30px;
                        font-weight: bold;
                        text-align: left;
                    }

                    #grid {
                        margin-top: -30px;
                    }

                    @media screen and (max-width: 1240px) {
                        #grid {
                            margin-top: 0px;
                        }

                        #form {
                            position: absolute;
                            top: 65px;
                        }
                    }

                    @media screen and (min-width: 998px) and (max-width: 1240px) {
                        h1 {
                            text-align: center !important;
                            width: 1000px;
                            overflow: hidden;
                        }
                    }

                    @media screen and (max-width: 1000px) {
                        #h1 {
                            font-size: 25px;
                            text-align: right;
                        }

                        #filter {
                            position: relative;
                        }
                    }

                    @media screen and (max-width: 767px) {
                        #h1 {
                            font-size: 20px !important;
                            text-align: center;
                            margin-top: -50px;
                        }

                        #grid {
                            margin-top: 50px;
                        }

                        #filter {
                            margin-top: 40px;
                        }

                        #submit {
                            top: 35px;
                        }
                    }
                </style>
            </head>


            <div class="mt-4 " style="display: flex; justify-content:center !important;">
                <div class="card" style="width:90%;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">

                                @if ($errors->any())
                                    <div class="error alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if (session('message'))
                                    <div class="alert alert-info">
                                        {{ session('message') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-10 col-lg-12" id="heading">
                                <div class="row justify-content-center">
                                    <div class="col-auto text-center">
                                        <h1 id="h1 text-center">PWD`s VERIFIED BY VERIFIER</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (session('danger'))
                            <div class="alert alert-danger">
                                {{ session('danger') }}
                            </div>
                        @endif
                        <!-- Grid row -->

                        <div class="container">
                            <div class="row justify-content-center mb-3">
                                <div class="col-md-4">
                                    <div class="card " style="border-radius: 10px; background:#6cb993;">
                                        <div class="card-body text-center">
                                            <h4 class="card-title">Total Fund</h4>
                                            <p class="card-text">
                                                <span
                                                    class="variable-text">{{ number_format($fund->total_amount ?? 0, 2) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card " style="border-radius: 10px; background:#b9b46c;">
                                        <div class="card-body text-center">
                                            <h4 class="card-title">Remaining Fund</h4>
                                            <p class="card-text">
                                                <span
                                                    class="variable-text">{{ number_format($fund ? $fund->topup_balance_amount  - $fund->topup_distributed_amount  : 0, 2) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card " style="border-radius: 10px; background:#6ca9b9;">
                                        <div class="card-body text-center">
                                            <h4 class="card-title">Distributed Fund</h4>
                                            <p class="card-text">
                                                <span
                                                    class="variable-text">{{ number_format($fund ? $fund->topup_distributed_amount : 0, 2) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-1">
                                    <div class="card " style="border-radius: 10px; background:#56b686;">
                                        <div class="card-body text-center">
                                            <h4 class="card-title">Total PWD's</h4>
                                            <p class="card-text">
                                                <span
                                                    class="variable-text">{{ number_format($data2[0]->total_pwd ?? 0) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-1">
                                    <div class="card " style="border-radius: 10px; background:#b6b055;">
                                        <div class="card-body text-center">
                                            <h4 class="card-title">BOP PUSHED PWD's</h4>
                                            <p class="card-text">
                                                <span
                                                    class="variable-text">{{ number_format($data2[0]->selected_pwd ?? 0) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-1">
                                    <div class="card " style="border-radius: 10px; background:#54a6bb;">
                                        <div class="card-body text-center">
                                            <h4 class="card-title">Pending PWD's</h4>
                                            <p class="card-text">
                                                <span
                                                    class="variable-text">{{ number_format($data2[0]->pending_pwd ?? 0) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6" id="form">

                            <input type="hidden" id="remainingAmount" value="{{ $fund->balance_amount ?? 0 }}">
                            <form id="myForm" action="/director/himmatcard/directorApprovedFundPwds" method="POST">
                                <!-- CSRF Token -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <!-- Hidden input for selected users -->
                                <input type="hidden" id="selectedUsers" name="selectedUsers">
                                <input type="hidden" id="selectedPWDs" name="selectedPWDs">

                                <!-- Select element -->
                                <div class="row px-3">

                                    <div class="col-md-10"id="filter">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <script>
                                                    function restrictToNumbers(input) {
                                                        input.value = input.value.replace(/[^0-9]/g, '');
                                                    }
                                                </script>
                                                <div class="form-group" style="position: relative;">
                                                    <label for="approvedAmount"><b>Approved Amount:</b></label>
                                                    <input type="number" class="form-control" id="approvedAmount"
                                                        placeholder="Enter Fund Amount For PWD`s" name="approved_amount"
                                                        min="0" required oninput="restrictToNumbers(this)">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group" style="position: relative;">
                                                    <label for="batchNo"><b>Batch No#:</b></label>
                                                    <input type="number" class="form-control" id="batchNo"
                                                        placeholder="Enter Batch No#" name="batchno" min="0"
                                                        required oninput="restrictToNumbers(this)">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-2" style="position: relative;">
                                        <button type="submit" id="submit"
                                            style="position: absolute; z-index:200; margin-top:30px;"
                                            class=" btn btn-primary ml-3">Submit</button>
                                    </div>
                                </div>

                                <!-- Submit button -->
                            </form>
                        </div>

                        <div id="selectedUsersCount" style="margin-left:15px;">
                            <strong>Selected PWD`s: <span id="count">0</span></strong>
                        </div>
                        <!-- Grid row -->
                        <div class="col-md-12 " id="grid" style="background:transparent;">
                            <div class="table-responsive mx-auto" id="gridContainer">
                            </div>
                        </div>

                    </div>
                </div>
                </p>
                &nbsp;
            </div>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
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
                    // Initialize the modal
                    $('body').append(`
                            <div class="modal fade" id="selectAllModal" tabindex="-1" aria-labelledby="selectAllModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="selectAllModalLabel">Selection Alert</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            You have selected all rows from page 1 to the last page for fund allocation. Please confirm your selection.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary" id="confirmModalButton" data-dismiss="modal">Confirm</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        `);

                    var confirmClicked = false;
                    $('#select-all-checkbox').change(function() {
                        var isChecked = $(this).is(':checked');
                        $('.select-checkbox').prop('checked', isChecked).change();
                        updateSelectionState(isChecked);
                        const dataGrid = $('#gridContainer').dxDataGrid('instance');
                        const selectedRowKeys = dataGrid.option('selectedRowKeys');
                        $('#count').text(selectedRowKeys.length);
                    });


                    $(document).on('change', '.select-checkbox', function() {
                        var totalCheckboxes = $('.select-checkbox').length;
                        var checkedCheckboxes = $('.select-checkbox:checked').length;

                        $('#select-all-checkbox').prop('checked', totalCheckboxes === checkedCheckboxes);
                    });

                    $('#confirmModalButton').on('click', function() {
                        confirmClicked = true;
                    });

                    
                    $('#selectAllModal').on('hidden.bs.modal', function() {
                        if (!confirmClicked) {
                            $('#select-all-checkbox').prop('checked', false)
                        .change(); 
                            $('.select-checkbox').prop('checked', false)
                        .change(); 
                            updateSelectionState(false); 
                            const dataGrid = $('#gridContainer').dxDataGrid('instance');
                            const selectedRowKeys = dataGrid.option('selectedRowKeys');
                            $('#count').text(selectedRowKeys.length);
                        } else {
                            confirmClicked = false; 
                        }
                    });
                });


                function updateSelectionState(isSelected) {
                    const dataGrid = $('#gridContainer').dxDataGrid('instance');

                    // Fetch all data from the dataSource
                    const dataSource = dataGrid.getDataSource();

                    // Ensure that you are getting all rows, not just the current page
                    dataSource.store().load().done(function(allData) {
                        const allRowKeys = allData.map(item => item.id); // Assuming 'id' is the key field

                        // Set selection state for all rows
                        dataGrid.option('selectedRowKeys', isSelected ? allRowKeys : []);

                        // Update checkbox states in the header
                        $("#select-all-checkbox").prop('checked', isSelected);

                        // Update the selected users
                        updateSelectedUsers();
                        if (isSelected) {
                            $('#selectAllModal').modal('show'); // Trigger Bootstrap modal
                        }
                    });
                }

                // function updateSelectedUsersCount() {
                //     const dataGrid = $('#gridContainer').dxDataGrid('instance');
                //     const selectedRowKeys = dataGrid.option('selectedRowKeys');
                //     $('#count').text(selectedRowKeys.length);
                // }

                document.getElementById('myForm').addEventListener('submit', function(event) {
                    var remainingAmount = parseFloat(document.getElementById('remainingAmount').value);
                    var approvedAmount = parseFloat(document.getElementById('approvedAmount').value);
                    var selectedUsersCount = JSON.parse(document.getElementById('selectedUsers').value).length;
                    var totalAllocate = selectedUsersCount * approvedAmount;
                    if (totalAllocate > remainingAmount) {
                        event.preventDefault();
                        alert('We do not have this much Fund as allocated to selected PWD`s. The total remaining Fund is ' +
                remainingAmount + ' and you`re allocation this much fund to selected PWD`s (' +
                            selectedUsersCount + ') is ' + totalAllocate + '.');
                    }
                });

                function updateSelectiveUsers() {
                    var selectedUserIds = [];
                    var selectedpwdpIds = [];
                    $(".select-checkbox:checked").each(function() {
                        var rowData = $(this).closest("tr").data("options").data;
                        selectedUserIds.push(rowData.hid);
                        selectedpwdpIds.push(rowData.id);
                    });
                    $('#count').text(selectedUserIds.length);
                    document.getElementById('selectedUsers').value = JSON.stringify(selectedUserIds);
                    document.getElementById('selectedPWDs').value = JSON.stringify(selectedpwdpIds);

                }

                function updateSelectedUsers() {
                    console.log('selected pwds one by one ');
                    const dataGrid = $('#gridContainer').dxDataGrid('instance');
                    const selectedRowKeys = dataGrid.option('selectedRowKeys');
                    const selectedUserIds = [];
                    const selectedpwdpIds = [];
                    const dataSource = dataGrid.option('dataSource');

                    dataSource.forEach(item => {
                        if (selectedRowKeys.includes(item.id)) {
                            selectedUserIds.push(item.hid);
                            selectedpwdpIds.push(item.id);
                        }
                    });
                    document.getElementById('selectedUsers').value = JSON.stringify(selectedUserIds);
                    document.getElementById('selectedPWDs').value = JSON.stringify(selectedpwdpIds);
                    // $('#count').text('this is me');
                    // updateSelectedUsersCount();

                }

                let data = @json($data);
                let modifiedData = data.map(user => {
                    let fullName = user.firstname;
                    if (user.lastname && user.lastname !== "null") {
                        fullName += ' ' + user.lastname;
                    }

                    return {
                        ...user,
                        fullName: fullName
                    };
                });

                const dataGrid = $('#gridContainer').dxDataGrid({
                    dataSource: modifiedData,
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
                            caption: 'Select',
                            width: 70,
                            alignment: 'center',
                            cssClass: 'bullet',
                            width: 50,
                            cellTemplate: function(container, options) {
                                $('<input type="checkbox" class="select-checkbox">')
                                    .appendTo(container)
                                    .change(function() {
                                        options.data.selected = $(this).is(':checked');
                                        updateSelectiveUsers(options);
                                    });
                            },
                            headerCellTemplate: function(header, info) {
                                $('<input type="checkbox" id="select-all-checkbox">')
                                    .appendTo(header)
                                    .change(function() {
                                        var isChecked = $(this).is(':checked');
                                        // $(".select-checkbox").prop('checked', isChecked).change();
                                        updateSelectionState(isChecked);
                                    });
                            }
                        },
                        {

                            dataField: '',
                            caption: 'Sr. No',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 50,
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                const pageIndex = dataGrid.pageIndex();
                                const pageSize = dataGrid.pageSize();
                                const rowIndex = options.rowIndex + 1 + (pageIndex * pageSize);
                                $('<div>').text(rowIndex).appendTo(container);
                            }
                        },
                        {
                            dataField: 'fullName',
                            caption: 'Name',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 110,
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
                                    .text(options.data.firstname + ' ' + options.data.lastname)
                                    .attr('href', '/user-registration/' + options.data.id)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);

                            },
                            headerFilter: {
                                visible: true,
                                allowSearch: true,
                            },
                            allowFiltering: true,
                        },
                        {
                            dataField: 'cnic',
                            caption: 'CNIC',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 120,
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<div style="" class="">')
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
                            caption: 'PCRDP',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<div class="">')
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
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 70,
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<div class="">')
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
                            dataField: 'pmt_score',
                            caption: 'PMT Score',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 80,
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<div class="">')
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
                            dataField: 'tehsil_name',
                            caption: 'Tehsil',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 110,
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<div class="">')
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
                            dataField: 'district_name',
                            caption: 'District',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<div class="">')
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
                            dataField: 'beneficiary_info',
                            caption: 'Beneficiary',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            width: 90,
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                $('<div class="">')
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
                            caption: 'Address',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            headerCellTemplate: function(header, info) {
                                $('<div>')
                                    .text(info.column.caption)
                                    .css({
                                        fontWeight: 'bold'
                                    })
                                    .appendTo(header);
                            },
                            cellTemplate: function(container, options) {
                                const fullAddress = options.value;
                                const shortAddress = fullAddress.length > 30 ? fullAddress.substring(0, 30) +
                                    '...' : fullAddress;

                                const cellContent = $('<div>')
                                    .text(shortAddress)
                                    .css({
                                        height: '20px', // Initial height
                                        overflow: 'hidden',
                                        textOverflow: 'ellipsis',
                                        whiteSpace: 'nowrap',
                                        cursoe: 'pointer',

                                    })
                                    .appendTo(container);


                                cellContent.on('mouseenter', function() {
                                    cellContent.text(fullAddress).css({
                                        height: 'auto', // Expand to show all details
                                        whiteSpace: 'normal'
                                    });
                                });

                                // Handle mouse leave event to collapse and show truncated address
                                cellContent.on('mouseleave', function() {
                                    cellContent.text(shortAddress).css({
                                        height: '20px', // Collapse to fixed height
                                        whiteSpace: 'nowrap'
                                    });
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
                    onSelectionChanged: function(e) {
                        updateSelectedUsers();
                    },
                    export: {
                        enabled: false
                    },
                }).dxDataGrid('instance');
            </script>

            {{-- ddddddd --}}
            </div>
        @endsection
</x-app-layout>
