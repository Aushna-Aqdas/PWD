{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Complaints Dashboard') }}</h2>
        <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('content')
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Complaints Dashboard</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                crossorigin="anonymous">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet">
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
            <style>
                :root {
                    --primary-color: #4a6cf7;
                    --secondary-color: #6c757d;
                    --success-color: #28a745;
                    --light-bg: #f8f9fa;
                    --border-color: #e9ecef;
                    --text-dark: #343a40;
                    --text-light: #6c757d;
                    --modal-bg: #ffffff;
                    --modal-accent: #f1f5ff;
                }

                body {
                    background-color: #f5f7fb;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                }

                .app-layout-container {
                    background-color: #f5f7fb;
                }

                .main-content {
                    padding: 2rem 1rem;
                }

                .card {
                    border: none;
                    border-radius: 12px;
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
                    overflow: hidden;
                }

                .card-title {
                    color: var(--text-dark);
                    font-weight: 600;
                    font-size: 1.5rem;
                    margin-bottom: 1.5rem;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                }

                .dx-viewport {
                    width: 100%;
                    display: flex;
                    justify-content: center;
                    padding: 0 15px;
                }

                #dataGridContainer {
                    margin: 0 auto;
                    max-width: 1200px;
                    width: 95%;
                    padding: 0;
                    border-radius: 12px;
                    overflow: hidden;
                }

                #dataGridContainer .dx-datagrid {
                    border: 1px solid var(--border-color);
                    border-radius: 12px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                    font-size: 14px;
                }

                #dataGridContainer .dx-datagrid-headers .dx-header-row {
                    background-color: var(--primary-color) !important;
                    color: white;
                    font-weight: 600;
                }

                .btn-primary {
                    background-color: var(--primary-color);
                    border-color: var(--primary-color);
                    border-radius: 6px;
                    padding: 6px 12px;
                    font-size: 13px;
                    font-weight: 500;
                    transition: all 0.2s;
                }

                .btn-primary:hover {
                    background-color: #3a5bd9;
                    border-color: #3a5bd9;
                    transform: translateY(-1px);
                    box-shadow: 0 2px 8px rgba(74, 108, 247, 0.3);
                }

                .alert-success {
                    background-color: rgba(40, 167, 69, 0.1);
                    border-color: rgba(40, 167, 69, 0.2);
                    color: var(--text-dark);
                    border-radius: 8px;
                    margin-bottom: 1.5rem;
                }

                .footer {
                    background-color: white;
                    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
                    border-top: 1px solid var(--border-color);
                }

                .modal-content {
                    border-radius: 12px;
                    border: none;
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
                    background: var(--modal-bg);
                }

                .modal-dialog .modal-content {
                    border-radius: 0 !important;
                    border: 0;
                }

                .modal-header {
                    background: var(--primary-color);
                    color: white;
                    border-radius: 12px 12px 0 0;
                    padding: 1.5rem;
                    border-bottom: none;
                }

                .modal-title {
                    font-weight: 600;
                    font-size: 1.4rem;
                    line-height: 1.5;
                }

                .modal-body {
                    padding: 2rem;
                    background: var(--modal-bg);
                }

                .complaint-table {
                    width: 100%;
                    border-collapse: separate;
                    border-spacing: 0;
                    background: var(--modal-bg);
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                }

                .complaint-table th,
                .complaint-table td {
                    padding: 10px 12px;
                    text-align: left;
                    border-bottom: 1px solid var(--border-color);
                    vertical-align: top;
                }

                .complaint-table th {
                    background: var(--modal-accent);
                    color: var(--text-dark);
                    font-weight: 600;
                    width: 20%;
                }

                .complaint-table td {
                    color: var(--text-dark);
                    background: var(--modal-bg);
                }

                .complaint-table tr:last-child td,
                .complaint-table tr:last-child th {
                    border-bottom: none;
                }

                .complaint-table .column-group {
                    display: flex;
                    flex-wrap: wrap;
                }

                .complaint-table .column {
                    flex: 1;
                    min-width: 0;
                    padding-right: 1rem;
                }

                .complaint-table .column:last-child {
                    padding-right: 0;
                }

                .media-container {
                    margin-top: 1.5rem;
                    padding: 1rem;
                    background: var(--modal-accent);
                    border-radius: 8px;
                }

                .media-container img {
                    max-width: 100%;
                    height: auto;
                    border-radius: 6px;
                    margin-top: 10px;
                    border: 1px solid var(--border-color);
                }

                .media-container audio {
                    width: 100%;
                    margin: 10px 0;
                    border-radius: 20px;
                }

                .modal-footer {
                    border-top: none;
                    padding: 1rem 2rem;
                    background: var(--modal-bg);
                    border-radius: 0 0 12px 12px;
                }

                .btn-secondary {
                    background-color: var(--secondary-color);
                    border-color: var(--secondary-color);
                    border-radius: 6px;
                    padding: 6px 20px;
                    transition: all 0.2s;
                }

                .btn-secondary:hover {
                    background-color: #5a6268;
                    border-color: #5a6268;
                    transform: translateY(-1px);
                }

                #loading-message {
                    color: var(--primary-color);
                    font-weight: 500;
                    padding: 1rem;
                    background: var(--modal-accent);
                    border-radius: 6px;
                }

                #error-message {
                    color: #dc3545;
                    font-weight: 500;
                    padding: 1rem;
                    background: rgba(220, 53, 69, 0.1);
                    border-radius: 6px;
                }

                #forward-message {
                    color: var(--success-color);
                    font-weight: 500;
                    padding: 1rem;
                    background: rgba(40, 167, 69, 0.1);
                    border-radius: 6px;
                }

                .form-group {
                    margin-bottom: 1rem;
                }

                .form-check-label {
                    margin-left: 0.5rem;
                    color: var(--text-dark);
                }

                textarea.form-control {
                    border-radius: 6px;
                    border: 1px solid var(--border-color);
                    font-size: 14px;
                }

                @media (max-width: 768px) {
                    .modal-dialog {
                        margin: 0.5rem;
                        max-width: 95%;
                    }

                    .complaint-table th,
                    .complaint-table td {
                        padding: 8px;
                        font-size: 14px;
                    }

                    .complaint-table .column {
                        flex: 100%;
                        padding-right: 0;
                        margin-bottom: 0.5rem;
                    }
                }
            </style>
        </head>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="main-content flex-grow-1">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body p-4">
                                        <h2 class="card-title">
                                            Complaints : {{ count($complaints) }}
                                        </h2>

                                        @if (session('message'))
                                            <div class="alert alert-success alert-dismissible fade show">
                                                {{ session('message') }}
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                </button>
                                            </div>
                                        @endif

                                        <div class="dx-viewport">
                                            <div id="dataGridContainer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer d-flex justify-content-center align-items-center py-3">
                    <img style="width: 50px;" src="{{ asset('images/images/PITBLOGO.png') }}" alt="PITB Logo">
                    <small class="mx-3"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{{ asset('images/images/swd.png') }}" alt="SWD Logo">
                </div>

                <!-- Complaint Details Modal -->
                <div class="modal fade" id="complaintDetailsModal" tabindex="-1" role="dialog"
                    aria-labelledby="complaintDetailsModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="complaintDetailsModalLabel">Complaint Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="complaint-table">
                                    <tr>
                                        <th>Name</th>
                                        <td id="complaint-name">N/A</td>
                                        <th>CNIC</th>
                                        <td id="complaint-cnic">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td id="complaint-phoneno">N/A</td>
                                        <th>Complaint Type</th>
                                        <td id="complaint-type">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <td id="complaint-category">N/A</td>
                                        <th>Subcategory</th>
                                        <td id="complaint-subcategory">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>Registration Date</th>
                                        <td id="complaint-reg-date">N/A</td>
                                        <th>Status</th>
                                        <td id="complaint-status">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>Details</th>
                                        <td id="complaint-details">N/A</td>
                                        <th>L1 Remark</th>
                                        <td id="complaint-l1-remark">N/A</td>
                                    </tr>
                                </table>
                                <div id="complaint-image-container" class="media-container" style="display: none;">
                                    <p><strong>Image</strong></p>
                                    <img id="complaint-image" src="" alt="Complaint Image" class="max-w-full h-auto rounded">
                                </div>
                                <div id="complaint-audio-container" class="media-container" style="display: none;">
                                    <p><strong>Audio</strong></p>
                                    <audio id="complaint-audio" controls>
                                        <source src="" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                                <!-- Forward to CRPD Form -->
                                <div id="forward-form-container" class="mt-4">
                                    <h5 class="font-weight-bold text-center mb-3">Forward to Divisional Director</h5>
                                    <form id="forward-complaint-form">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="complaint_status" id="status-inprocess" value="inprocess" checked>
                                                <label class="form-check-label" for="status-inprocess">Forward to Divisional Director</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="remarks" class="font-weight-bold">Remarks</label>
                                            <textarea class="form-control" id="remarks" name="remarks" rows="4" placeholder="Enter remarks..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-block">Proceed</button>
                                    </form>
                                    <div id="forward-message" style="display: none;"></div>
                                    <div id="loading-message" style="display: none;">Loading...</div>
                                    <div id="error-message" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    const complaintData = @json($complaints);
                    const categories = @json($categories);
                    const subcategories = @json($subcategories);

                    // Helper function to reset modal
                    function resetModal() {
                        $('#complaint-id, #complaint-name, #complaint-cnic, #complaint-phoneno, #complaint-type, ' +
                                '#complaint-category, #complaint-subcategory, #complaint-reg-date, #complaint-details, ' +
                                '#complaint-status, #complaint-transfer, #complaint-l1-remark')
                            .text('N/A');
                        $('#complaint-image-container, #complaint-audio-container, #error-message, #forward-message').hide();
                        $('#complaint-image').attr('src', '');
                        $('#complaint-audio source').attr('src', '');
                        $('#complaint-audio')[0].load();
                        $('#forward-complaint-form')[0].reset();
                        $('#status-inprocess').prop('checked', true);
                    }

                    $('#dataGridContainer').dxDataGrid({
                        dataSource: complaintData,
                        paging: {
                            pageSize: 10
                        },
                        pager: {
                            showPageSizeSelector: true,
                            allowedPageSizes: [10, 25, 50, 100],
                            showNavigationButtons: true,
                            infoText: 'Page {0} of {1} ({2} items)'
                        },
                        remoteOperations: false,
                        searchPanel: {
                            visible: true,
                            highlightCaseSensitive: true,
                            placeholder: 'Search complaints...',
                            width: 300
                        },
                        groupPanel: {
                            visible: false
                        },
                        grouping: {
                            autoExpandAll: false
                        },
                        allowColumnReordering: true,
                        rowAlternationEnabled: true,
                        showBorders: false,
                        columnAutoWidth: true,
                        columnHidingEnabled: true,
                        hoverStateEnabled: true,
                        height: 'auto',
                        columns: [{
                                caption: '#',
                                alignment: 'center',
                                width: 60,
                                cellTemplate: function(container, options) {
                                    const pageIndex = $('#dataGridContainer').dxDataGrid('instance').pageIndex();
                                    const pageSize = $('#dataGridContainer').dxDataGrid('instance').pageSize();
                                    const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                    $('<div>').text(rowIndex).appendTo(container);
                                }
                            },
                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                width: 180,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'cnic',
                                caption: 'CNIC',
                                alignment: 'center',
                                width: 160,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'complaint_type',
                                caption: 'Complaint Type',
                                alignment: 'center',
                                width: 200,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                caption: 'Complaint Category',
                                alignment: 'center',
                                width: 250,
                                cellTemplate: function(container, options) {
                                    const category = categories.find(c => c.value == options.data.category)?.label || 'Unknown Category';
                                    const subcategory = subcategories.find(sc => sc.value == options.data.subcategory)?.label || 'Unknown Subcategory';
                                    $('<div>').text(`${category} - ${subcategory}`).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                caption: 'Action',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<button>')
                                        .addClass('btn btn-sm btn-primary complaint-details-btn')
                                        .attr('data-id', options.data.id)
                                        .html('<i class="fas fa-eye mr-1"></i> Details')
                                        .css({
                                            display: 'inline-flex',
                                            alignItems: 'center',
                                            justifyContent: 'center'
                                        })
                                        .appendTo(container);
                                }
                            }
                        ],
                        headerFilter: {
                            visible: true,
                            allowSearch: true,
                            showRelevantValues: true
                        },
                        onContentReady: function(e) {
                            e.component.option('loadPanel.enabled', false);
                        },
                        export: {
                            enabled: false
                        }
                    });

                    // Handle Details button click
                    $(document).on('click', '.complaint-details-btn', function() {
                        const complaintId = $(this).data('id');
                        const complaint = complaintData.find(c => c.id == complaintId);
                        resetModal();

                        if (complaint) {
                            $('#complaint-id').text(complaint.id || 'N/A');
                            $('#complaint-name').text(complaint.name || 'N/A');
                            $('#complaint-cnic').text(complaint.cnic || 'N/A');
                            $('#complaint-phoneno').text(complaint.phoneno || 'N/A');
                            $('#complaint-type').text(complaint.complaint_type || 'N/A');
                            $('#complaint-category').text(complaint.category_name || 'Unknown Category');
                            $('#complaint-subcategory').text(complaint.subcategory_name || 'Unknown Subcategory');
                            $('#complaint-reg-date').text(complaint.reg_date || 'N/A');
                            $('#complaint-details').text(complaint.complaint_details || 'N/A');
                            $('#complaint-status').text(complaint.status || 'N/A');
                            $('#complaint-transfer').text(complaint.transfer || 'N/A');
                            $('#complaint-l1-remark').text(complaint.l1_remark || 'N/A');

                            if (complaint.complaint_file) {
                                $('#complaint-image').attr('src', complaint.complaint_file);
                                $('#complaint-image-container').show();
                            }
                            if (complaint.complaint_audio) {
                                $('#complaint-audio source').attr('src', complaint.complaint_audio);
                                $('#complaint-audio')[0].load();
                                $('#complaint-audio-container').show();
                            }

                            $('#complaintDetailsModal').modal('show');
                        } else {
                            $('#error-message').text('Complaint not found in local data. Fetching from server...').show();
                            $.ajax({
                                url: '/complaints/' + complaintId,
                                method: 'GET',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                beforeSend: function() {
                                    $('#loading-message').show();
                                },
                                success: function(response) {
                                    $('#loading-message').hide();
                                    if (response.complaint) {
                                        const complaint = response.complaint;
                                        $('#complaint-id').text(complaint.id || 'N/A');
                                        $('#complaint-name').text(complaint.name || 'N/A');
                                        $('#complaint-cnic').text(complaint.cnic || 'N/A');
                                        $('#complaint-phoneno').text(complaint.phoneno || 'N/A');
                                        $('#complaint-type').text(complaint.complaint_type || 'N/A');
                                        $('#complaint-category').text(complaint.category_name || 'Unknown Category');
                                        $('#complaint-subcategory').text(complaint.subcategory_name || 'Unknown Subcategory');
                                        $('#complaint-reg-date').text(complaint.reg_date || 'N/A');
                                        $('#complaint-details').text(complaint.complaint_details || 'N/A');
                                        $('#complaint-status').text(complaint.status || 'N/A');
                                        $('#complaint-transfer').text(complaint.transfer || 'N/A');
                                        $('#complaint-l1-remark').text(complaint.l1_remark || 'N/A');

                                        if (complaint.complaint_file) {
                                            $('#complaint-image').attr('src', complaint.complaint_file);
                                            $('#complaint-image-container').show();
                                        }
                                        if (complaint.complaint_audio) {
                                            $('#complaint-audio source').attr('src', complaint.complaint_audio);
                                            $('#complaint-audio')[0].load();
                                            $('#complaint-audio-container').show();
                                        }

                                        $('#error-message').hide();
                                        $('#complaintDetailsModal').modal('show');
                                    } else {
                                        $('#error-message').text(response.message || 'Failed to load complaint details.').show();
                                        $('#complaintDetailsModal').modal('show');
                                    }
                                },
                                error: function(xhr) {
                                    $('#loading-message').hide();
                                    $('#error-message').text('Error: ' + (xhr.responseJSON?.message || 'Failed to fetch complaint details.')).show();
                                    $('#complaintDetailsModal').modal('show');
                                }
                            });
                        }
                    });

                    // Handle Forward to CRPD form submission
                    $('#forward-complaint-form').on('submit', function(e) {
                        e.preventDefault();
                        const complaintId = $('#complaint-id').text();
                        const status = $('#status-inprocess').val();
                        const remarks = $('#remarks').val();

                        if (!remarks) {
                            $('#error-message').text('Please enter remarks before proceeding.').show();
                            $('#forward-message').hide();
                            return;
                        }

                        const formData = new FormData();
                        formData.append('complaint_id', complaintId);
                        formData.append('current_status', status);
                        formData.append('remarks', remarks);

                        $.ajax({
                            url: 'https://complaint-swbm-mis.punjab.gov.pk/api/verify-complaint',
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'secret': 'pwdreg'
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            beforeSend: function() {
                                $('#loading-message').show();
                                $('#error-message, #forward-message').hide();
                            },
                            success: function(response) {
                                $('#loading-message').hide();
                                $('#forward-message').text(response.message || 'Complaint forwarded successfully!').show();
                                $('#error-message').hide();
                                $('#forward-complaint-form')[0].reset();
                                $('#status-inprocess').prop('checked', true);

                                // Refresh DataGrid
                                $.ajax({
                                    url: '/complaints/refresh',
                                    method: 'GET',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function(response) {
                                        if (response.complaints) {
                                            $('#dataGridContainer').dxDataGrid('instance').option('dataSource', response.complaints);
                                        }
                                    },
                                    error: function() {
                                        $('#error-message').text('Failed to refresh complaints list.').show();
                                    }
                                });
                            },
                            error: function(xhr) {
                                $('#loading-message').hide();
                                $('#error-message').text('Error: ' + (xhr.responseJSON?.message || 'Failed to forward complaint.')).show();
                                $('#forward-message').hide();
                            }
                        });
                    });
                });
            </script>
        </body>
    @endsection
</x-app-layout> --}}


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Complaints Dashboard') }}</h2>
        <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('content')
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Complaints Dashboard</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                crossorigin="anonymous">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet">
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
            <style>
                :root {
                    --primary-color: #4a6cf7;
                    --secondary-color: #6c757d;
                    --success-color: #28a745;
                    --light-bg: #f8f9fa;
                    --border-color: #e9ecef;
                    --text-dark: #343a40;
                    --text-light: #6c757d;
                    --modal-bg: #ffffff;
                    --modal-accent: #f1f5ff;
                }

                body {
                    background-color: #f5f7fb;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                }

                .app-layout-container {
                    background-color: #f5f7fb;
                }

                .main-content {
                    padding: 2rem 1rem;
                }

                .card {
                    border: none;
                    border-radius: 12px;
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
                    overflow: hidden;
                }

                .card-title {
                    color: var(--text-dark);
                    font-weight: 600;
                    font-size: 1.5rem;
                    margin-bottom: 1.5rem;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                }

                .dx-viewport {
                    width: 100%;
                    display: flex;
                    justify-content: center;
                    padding: 0 15px;
                }

                #dataGridContainer {
                    margin: 0 auto;
                    max-width: 1200px;
                    width: 95%;
                    padding: 0;
                    border-radius: 12px;
                    overflow: hidden;
                }

                #dataGridContainer .dx-datagrid {
                    border: 1px solid var(--border-color);
                    border-radius: 12px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                    font-size: 14px;
                }

                #dataGridContainer .dx-datagrid-headers .dx-header-row {
                    background-color: var(--primary-color) !important;
                    color: white;
                    font-weight: 600;
                }

                .btn-primary {
                    background-color: var(--primary-color);
                    border-color: var(--primary-color);
                    border-radius: 6px;
                    padding: 6px 12px;
                    font-size: 13px;
                    font-weight: 500;
                    transition: all 0.2s;
                }

                .btn-primary:hover {
                    background-color: #3a5bd9;
                    border-color: #3a5bd9;
                    transform: translateY(-1px);
                    box-shadow: 0 2px 8px rgba(74, 108, 247, 0.3);
                }

                .alert-success {
                    background-color: rgba(40, 167, 69, 0.1);
                    border-color: rgba(40, 167, 69, 0.2);
                    color: var(--text-dark);
                    border-radius: 8px;
                    margin-bottom: 1.5rem;
                }

                .footer {
                    background-color: white;
                    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
                    border-top: 1px solid var(--border-color);
                }

                .modal-content {
                    border-radius: 12px;
                    border: none;
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
                    background: var(--modal-bg);
                }

                .modal-dialog .modal-content {
                    border-radius: 0 !important;
                    border: 0;
                }

                .modal-header {
                    background: var(--primary-color);
                    color: white;
                    border-radius: 12px 12px 0 0;
                    padding: 1.5rem;
                    border-bottom: none;
                }

                .modal-title {
                    font-weight: 600;
                    font-size: 1.4rem;
                    line-height: 1.5;
                }

                .modal-body {
                    padding: 2rem;
                    background: var(--modal-bg);
                }

                .complaint-table {
                    width: 100%;
                    border-collapse: separate;
                    border-spacing: 0;
                    background: var(--modal-bg);
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                }

                .complaint-table th,
                .complaint-table td {
                    padding: 10px 12px;
                    text-align: left;
                    border-bottom: 1px solid var(--border-color);
                    vertical-align: top;
                }

                .complaint-table th {
                    background: var(--modal-accent);
                    color: var(--text-dark);
                    font-weight: 600;
                    width: 20%;
                }

                .complaint-table td {
                    color: var(--text-dark);
                    background: var(--modal-bg);
                }

                .complaint-table tr:last-child td,
                .complaint-table tr:last-child th {
                    border-bottom: none;
                }

                .complaint-table .column-group {
                    display: flex;
                    flex-wrap: wrap;
                }

                .complaint-table .column {
                    flex: 1;
                    min-width: 0;
                    padding-right: 1rem;
                }

                .complaint-table .column:last-child {
                    padding-right: 0;
                }

                .media-container {
                    margin-top: 1.5rem;
                    padding: 1rem;
                    background: var(--modal-accent);
                    border-radius: 8px;
                }

                .media-container img {
                    max-width: 100%;
                    height: auto;
                    border-radius: 6px;
                    margin-top: 10px;
                    border: 1px solid var(--border-color);
                }

                .media-container audio {
                    width: 100%;
                    margin: 10px 0;
                    border-radius: 20px;
                }

                .modal-footer {
                    border-top: none;
                    padding: 1rem 2rem;
                    background: var(--modal-bg);
                    border-radius: 0 0 12px 12px;
                }

                .btn-secondary {
                    background-color: var(--secondary-color);
                    border-color: var(--secondary-color);
                    border-radius: 6px;
                    padding: 6px 20px;
                    transition: all 0.2s;
                }

                .btn-secondary:hover {
                    background-color: #5a6268;
                    border-color: #5a6268;
                    transform: translateY(-1px);
                }

                #loading-message {
                    color: var(--primary-color);
                    font-weight: 500;
                    padding: 1rem;
                    background: var(--modal-accent);
                    border-radius: 6px;
                }

                #error-message {
                    color: #dc3545;
                    font-weight: 500;
                    padding: 1rem;
                    background: rgba(220, 53, 69, 0.1);
                    border-radius: 6px;
                }

                #forward-message {
                    color: var(--success-color);
                    font-weight: 500;
                    padding: 1rem;
                    background: rgba(40, 167, 69, 0.1);
                    border-radius: 6px;
                }

                .form-group {
                    margin-bottom: 1rem;
                }

                .form-check-label {
                    margin-left: 0.5rem;
                    color: var(--text-dark);
                }

                textarea.form-control {
                    border-radius: 6px;
                    border: 1px solid var(--border-color);
                    font-size: 14px;
                }

                @media (max-width: 768px) {
                    .modal-dialog {
                        margin: 0.5rem;
                        max-width: 95%;
                    }

                    .complaint-table th,
                    .complaint-table td {
                        padding: 8px;
                        font-size: 14px;
                    }

                    .complaint-table .column {
                        flex: 100%;
                        padding-right: 0;
                        margin-bottom: 0.5rem;
                    }
                }
            </style>
        </head>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="main-content flex-grow-1">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body p-4">
                                        <h2 class="card-title">
                                            Complaints : {{ count($complaints) }}
                                        </h2>

                                        @if (session('message'))
                                            <div class="alert alert-success alert-dismissible fade show">
                                                {{ session('message') }}
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                </button>
                                            </div>
                                        @endif

                                        <div class="dx-viewport">
                                            <div id="dataGridContainer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer d-flex justify-content-center align-items-center py-3">
                    <img style="width: 50px;" src="{{ asset('images/images/PITBLOGO.png') }}" alt="PITB Logo">
                    <small class="mx-3"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{{ asset('images/images/swd.png') }}" alt="SWD Logo">
                </div>

                <!-- Complaint Details Modal -->
                <div class="modal fade" id="complaintDetailsModal" tabindex="-1" role="dialog"
                    aria-labelledby="complaintDetailsModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="complaintDetailsModalLabel">Complaint Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="complaint-table">
                                    <tr>
                                        <th>ID</th>
                                        <td id="complaint-id">N/A</td>
                                        <th>Name</th>
                                        <td id="complaint-name">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>CNIC</th>
                                        <td id="complaint-cnic">N/A</td>
                                        <th>Phone</th>
                                        <td id="complaint-phoneno">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>Complaint Type</th>
                                        <td id="complaint-type">N/A</td>
                                        <th>Category</th>
                                        <td id="complaint-category">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>Subcategory</th>
                                        <td id="complaint-subcategory">N/A</td>
                                        <th>Registration Date</th>
                                        <td id="complaint-reg-date">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td id="complaint-status">N/A</td>
                                        <th>Details</th>
                                        <td id="complaint-details">N/A</td>
                                    </tr>
                                    <tr>
                                        <th>L1 Remark</th>
                                        <td id="complaint-l1-remark">N/A</td>
                                        <th></th>
                                        <td></td>
                                    </tr>
                                </table>
                                <div id="complaint-image-container" class="media-container" style="display: none;">
                                    <p><strong>Image</strong></p>
                                    <img id="complaint-image" src="" alt="Complaint Image" class="max-w-full h-auto rounded">
                                </div>
                                <div id="complaint-audio-container" class="media-container" style="display: none;">
                                    <p><strong>Audio</strong></p>
                                    <audio id="complaint-audio" controls>
                                        <source src="" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                                <!-- Forward to CRPD Form -->
                                <div id="forward-form-container" class="mt-4">
                                    <h5 class="font-weight-bold text-center mb-3">Forward to Divisional Director</h5>
                                    <form id="forward-complaint-form">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="complaint_status" id="status-inprocess" value="inprocess" checked>
                                                <label class="form-check-label" for="status-inprocess">Forward to Divisional Director</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="remarks" class="font-weight-bold">Remarks</label>
                                            <textarea class="form-control" id="remarks" name="remarks" rows="4" placeholder="Enter remarks..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-block">Proceed</button>
                                    </form>
                                    <div id="forward-message" style="display: none;"></div>
                                    <div id="loading-message" style="display: none;">Loading...</div>
                                    <div id="error-message" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    const complaintData = @json($complaints);
                    const categories = @json($categories);
                    const subcategories = @json($subcategories);

                    // Helper function to reset modal
                    function resetModal() {
                        $('#complaint-id, #complaint-name, #complaint-cnic, #complaint-phoneno, #complaint-type, ' +
                                '#complaint-category, #complaint-subcategory, #complaint-reg-date, #complaint-details, ' +
                                '#complaint-status, #complaint-l1-remark')
                            .text('N/A');
                        $('#complaint-image-container, #complaint-audio-container, #error-message, #forward-message').hide();
                        $('#complaint-image').attr('src', '');
                        $('#complaint-audio source').attr('src', '');
                        $('#complaint-audio')[0].load();
                        $('#forward-complaint-form')[0].reset();
                        $('#status-inprocess').prop('checked', true);
                    }

                    $('#dataGridContainer').dxDataGrid({
                        dataSource: complaintData,
                        paging: {
                            pageSize: 10
                        },
                        pager: {
                            showPageSizeSelector: true,
                            allowedPageSizes: [10, 25, 50, 100],
                            showNavigationButtons: true,
                            infoText: 'Page {0} of {1} ({2} items)'
                        },
                        remoteOperations: false,
                        searchPanel: {
                            visible: true,
                            highlightCaseSensitive: true,
                            placeholder: 'Search complaints...',
                            width: 300
                        },
                        groupPanel: {
                            visible: false
                        },
                        grouping: {
                            autoExpandAll: false
                        },
                        allowColumnReordering: true,
                        rowAlternationEnabled: true,
                        showBorders: false,
                        columnAutoWidth: true,
                        columnHidingEnabled: true,
                        hoverStateEnabled: true,
                        height: 'auto',
                        columns: [{
                                caption: '#',
                                alignment: 'center',
                                width: 60,
                                cellTemplate: function(container, options) {
                                    const pageIndex = $('#dataGridContainer').dxDataGrid('instance').pageIndex();
                                    const pageSize = $('#dataGridContainer').dxDataGrid('instance').pageSize();
                                    const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                    $('<div>').text(rowIndex).appendTo(container);
                                }
                            },
                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                width: 180,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'cnic',
                                caption: 'CNIC',
                                alignment: 'center',
                                width: 160,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'complaint_type',
                                caption: 'Complaint Type',
                                alignment: 'center',
                                width: 200,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                caption: 'Complaint Category',
                                alignment: 'center',
                                width: 250,
                                cellTemplate: function(container, options) {
                                    const category = categories.find(c => c.value == options.data.category)?.label || 'Unknown Category';
                                    const subcategory = subcategories.find(sc => sc.value == options.data.subcategory)?.label || 'Unknown Subcategory';
                                    $('<div>').text(`${category} - ${subcategory}`).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        padding: '8px 12px'
                                    }).appendTo(container);
                                }
                            },
                            {
                                caption: 'Action',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    $('<button>')
                                        .addClass('btn btn-sm btn-primary complaint-details-btn')
                                        .attr('data-id', options.data.id)
                                        .html('<i class="fas fa-eye mr-1"></i> Details')
                                        .css({
                                            display: 'inline-flex',
                                            alignItems: 'center',
                                            justifyContent: 'center'
                                        })
                                        .appendTo(container);
                                }
                            }
                        ],
                        headerFilter: {
                            visible: true,
                            allowSearch: true,
                            showRelevantValues: true
                        },
                        onContentReady: function(e) {
                            e.component.option('loadPanel.enabled', false);
                        },
                        export: {
                            enabled: false
                        }
                    });

                    // Handle Details button click
                    $(document).on('click', '.complaint-details-btn', function() {
                        const complaintId = $(this).data('id');
                        const complaint = complaintData.find(c => c.id == complaintId);
                        resetModal();

                        if (complaint) {
                            $('#complaint-id').text(complaint.id || 'N/A');
                            $('#complaint-name').text(complaint.name || 'N/A');
                            $('#complaint-cnic').text(complaint.cnic || 'N/A');
                            $('#complaint-phoneno').text(complaint.phoneno || 'N/A');
                            $('#complaint-type').text(complaint.complaint_type || 'N/A');
                            $('#complaint-category').text(complaint.category_name || 'Unknown Category');
                            $('#complaint-subcategory').text(complaint.subcategory_name || 'Unknown Subcategory');
                            $('#complaint-reg-date').text(complaint.reg_date || 'N/A');
                            $('#complaint-details').text(complaint.complaint_details || 'N/A');
                            $('#complaint-status').text(complaint.status || 'N/A');
                            $('#complaint-l1-remark').text(complaint.l1_remark || 'N/A');

                            if (complaint.complaint_file) {
                                $('#complaint-image').attr('src', complaint.complaint_file);
                                $('#complaint-image-container').show();
                            }
                            if (complaint.complaint_audio) {
                                $('#complaint-audio source').attr('src', complaint.complaint_audio);
                                $('#complaint-audio')[0].load();
                                $('#complaint-audio-container').show();
                            }

                            $('#complaintDetailsModal').modal('show');
                        } else {
                            $('#error-message').text('Complaint not found in local data. Fetching from server...').show();
                            $.ajax({
                                url: '/complaints/' + complaintId,
                                method: 'GET',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                beforeSend: function() {
                                    $('#loading-message').show();
                                },
                                success: function(response) {
                                    $('#loading-message').hide();
                                    if (response.complaint) {
                                        const complaint = response.complaint;
                                        $('#complaint-id').text(complaint.id || 'N/A');
                                        $('#complaint-name').text(complaint.name || 'N/A');
                                        $('#complaint-cnic').text(complaint.cnic || 'N/A');
                                        $('#complaint-phoneno').text(complaint.phoneno || 'N/A');
                                        $('#complaint-type').text(complaint.complaint_type || 'N/A');
                                        $('#complaint-category').text(complaint.category_name || 'Unknown Category');
                                        $('#complaint-subcategory').text(complaint.subcategory_name || 'Unknown Subcategory');
                                        $('#complaint-reg-date').text(complaint.reg_date || 'N/A');
                                        $('#complaint-details').text(complaint.complaint_details || 'N/A');
                                        $('#complaint-status').text(complaint.status || 'N/A');
                                        $('#complaint-l1-remark').text(complaint.l1_remark || 'N/A');

                                        if (complaint.complaint_file) {
                                            $('#complaint-image').attr('src', complaint.complaint_file);
                                            $('#complaint-image-container').show();
                                        }
                                        if (complaint.complaint_audio) {
                                            $('#complaint-audio source').attr('src', complaint.complaint_audio);
                                            $('#complaint-audio')[0].load();
                                            $('#complaint-audio-container').show();
                                        }

                                        $('#error-message').hide();
                                        $('#complaintDetailsModal').modal('show');
                                    } else {
                                        $('#error-message').text(response.message || 'Failed to load complaint details.').show();
                                        $('#complaintDetailsModal').modal('show');
                                    }
                                },
                                error: function(xhr) {
                                    $('#loading-message').hide();
                                    $('#error-message').text('Error: ' + (xhr.responseJSON?.message || 'Failed to fetch complaint details.')).show();
                                    $('#complaintDetailsModal').modal('show');
                                }
                            });
                        }
                    });

                    // Handle Forward to CRPD form submission
                    $('#forward-complaint-form').on('submit', function(e) {
                        e.preventDefault();
                        const complaintId = $('#complaint-id').text();
                        const status = $('#status-inprocess').val();
                        const remarks = $('#remarks').val();

                        if (!remarks) {
                            $('#error-message').text('Please enter remarks before proceeding.').show();
                            $('#forward-message').hide();
                            return;
                        }

                        const formData = new FormData();
                        formData.append('complaint_id', complaintId);
                        formData.append('current_status', status);
                        formData.append('remarks', remarks);

                        $.ajax({
                            url: 'https://complaint-swbm-mis.punjab.gov.pk/api/verify-complaint',
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'secret': 'pwdreg'
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            beforeSend: function() {
                                $('#loading-message').show();
                                $('#error-message, #forward-message').hide();
                            },
                            success: function(response) {
                                $('#loading-message').hide();
                                $('#forward-message').text(response.message || 'Complaint forwarded successfully!').show();
                                $('#error-message').hide();
                                $('#forward-complaint-form')[0].reset();
                                $('#status-inprocess').prop('checked', true);

                                // Refresh DataGrid
                                $.ajax({
                                    url: '/complaints/refresh',
                                    method: 'GET',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function(response) {
                                        if (response.complaints) {
                                            $('#dataGridContainer').dxDataGrid('instance').option('dataSource', response.complaints);
                                        }
                                    },
                                    error: function() {
                                        $('#error-message').text('Failed to refresh complaints list.').show();
                                    }
                                });
                            },
                            error: function(xhr) {
                                $('#loading-message').hide();
                                $('#error-message').text('Error: ' + (xhr.responseJSON?.message || 'Failed to forward complaint.')).show();
                                $('#forward-message').hide();
                            }
                        });
                    });
                });
            </script>
        </body>
    @endsection
</x-app-layout>
