<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @section('content')
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>MKB Verified Cases</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
            integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
            crossorigin="anonymous" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
        <link rel='stylesheet'
            href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        
        <style>
            /* Layout */
            .app-layout-container {
                background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .main-content {
                padding: 30px 15px;
                width: 100%;
                flex-grow: 1;
            }

            /* Card styling */
            .card {
                background: linear-gradient(145deg, #ffffff, #f8fbff);
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                width: 100%;
                max-width: 1600px;
                margin: 0 auto;
                border: none;
            }

            .card-body {
                padding: 35px;
            }

            .card-title {
                color: #0E3E65;
                font-size: 1.75rem;
                font-weight: 600;
                margin-bottom: 30px;
                text-align: left;
                border-bottom: 3px solid #4a7bcb;
                padding-bottom: 15px;
                display: inline-block;
            }

            /* Alert Styling */
            .alert-success {
                background: linear-gradient(to right, #d4edda, #c3e6cb);
                border-color: #c3e6cb;
                color: #155724;
                border-radius: 12px;
                padding: 15px 20px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                margin-bottom: 25px;
                border-left: 4px solid #28a745;
            }

            .alert-warning {
                background: linear-gradient(to right, #fff3cd, #ffeaa7);
                border-color: #ffeaa7;
                color: #856404;
                border-radius: 12px;
                padding: 15px 20px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                border-left: 4px solid #ffc107;
            }

            /* DataGrid container */
            .dx-viewport.demo-container {
                display: flex;
                justify-content: center;
                align-items: flex-start;
            }

            #dataGridContainer {
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                width: 100%;
                overflow: hidden;
                border: 1px solid #e6f0fa;
            }

            /* DataGrid headers */
            .dx-datagrid-headers .dx-header-row {
                background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                color: white !important;
                font-weight: 600 !important;
                font-size: 14px !important;
            }

            .dx-datagrid-headers .dx-datagrid-table .dx-row > td {
                border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
                padding: 15px 10px !important;
            }

            /* DataGrid rows */
            .dx-datagrid .dx-data-row td {
                padding: 12px 10px !important;
                vertical-align: middle !important;
                overflow: visible !important;
            }

            .dx-datagrid-rowsview .dx-row {
                min-height: 60px;
            }

            .dx-datagrid .dx-row-alt {
                background-color: #f8fbff !important;
            }

            .dx-datagrid .dx-row:hover {
                background-color: #e6f0fa !important;
            }

            /* Action button in grid */
            .grid-action-btn {
                height: 38px;
                padding: 8px 18px;
                background: linear-gradient(to right, #4a7bcb, #2a498a);
                color: white;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-size: 13px;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 2px 6px rgba(74, 123, 203, 0.3);
            }

            .grid-action-btn:hover {
                background: linear-gradient(to right, #2a498a, #1a3461);
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(74, 123, 203, 0.4);
            }

            /* Modal Styles */
            .modal-content {
                border-radius: 15px;
                border: none;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }

            .modal-header {
                background: linear-gradient(135deg, #4a7bcb, #2a498a);
                color: white;
                border-radius: 15px 15px 0 0;
                padding: 20px 30px;
            }

            .modal-title {
                font-weight: 600;
                font-size: 1.3rem;
            }

            .modal-body {
                padding: 30px;
                max-height: 70vh;
                overflow-y: auto;
            }

            .modal-footer {
                border-top: 1px solid #e9ecef;
                padding: 20px 30px;
            }

            /* Action Section Styles */
            .action-section {
                background: #f8f9fa;
                border-radius: 10px;
                padding: 20px;
                margin-bottom: 20px;
                border: 1px solid #e9ecef;
            }

            .action-section h6 {
                color: #2c3e50;
                font-weight: 600;
                margin-bottom: 15px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .action-section h6 i {
                color: #4a7bcb;
            }

            .status-summary-section {
                background: #fff;
                border-radius: 10px;
                padding: 20px;
                margin-bottom: 20px;
                border: 2px solid #e9ecef;
            }

            .status-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 12px 15px;
                border-bottom: 1px solid #e9ecef;
                transition: background-color 0.2s;
            }

            .status-item:hover {
                background-color: #f8f9fa;
            }

            .status-item:last-child {
                border-bottom: none;
            }

            .status-label {
                font-weight: 500;
                color: #495057;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .badge {
                padding: 6px 12px;
                font-weight: 600;
                border-radius: 6px;
            }

            .badge-success { background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; }
            .badge-danger { background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; }
            .badge-warning { background: linear-gradient(135deg, #f39c12, #e67e22); color: white; }
            .badge-secondary { background: linear-gradient(135deg, #7f8c8d, #95a5a6); color: white; }
            .badge-info { background: linear-gradient(135deg, #3498db, #2980b9); color: white; }

            .btn-primary { background: linear-gradient(135deg, #4a7bcb, #2a498a); border: none; }
            .btn-success { background: linear-gradient(135deg, #27ae60, #2ecc71); border: none; }
            .btn-danger { background: linear-gradient(135deg, #e74c3c, #c0392b); border: none; }
            .btn-warning { background: linear-gradient(135deg, #f39c12, #e67e22); border: none; color: white; }
            .btn-info { background: linear-gradient(135deg, #3498db, #2980b9); border: none; }
            .btn-secondary { background: linear-gradient(135deg, #6c757d, #495057); border: none; }

            .form-group label {
                font-weight: 500;
                color: #495057;
                margin-bottom: 8px;
            }

            .form-group label i {
                color: #4a7bcb;
                margin-right: 8px;
            }

            .form-check-label {
                color: #495057;
            }

            /* Footer */
            .footer {
                background: linear-gradient(to right, #f0f4f8, #e6f0fa);
                padding: 25px 20px;
                text-align: center;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 20px;
                direction: rtl;
                margin-top: auto;
                box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.08);
                border-top: 2px solid #d1e0f0;
            }

            .footer img {
                filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
            }

            .footer small {
                color: #0E3E65;
                font-weight: 600;
                font-size: 14px;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .card-body {
                    padding: 20px;
                }
                .modal-body {
                    padding: 20px;
                }
                .action-section {
                    padding: 15px;
                }
                .modal-dialog {
                    margin: 10px;
                }
            }
        </style>
    </head>

    <body>
        <!-- Action Modal - Single Button -->
        <div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="actionModalLabel">
                            <i class="fa fa-check-circle"></i>
                            Complete Applicant Processing
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Current Status Summary -->
                        <div class="status-summary-section mb-4">
                            <h6><i class="fa fa-info-circle"></i> Device Status</h6>
                            <div class="status-summary" id="currentStatusSummary">
                                <!-- Dynamic status will be loaded here -->
                            </div>
                        </div>

                        <!-- Single Action Form -->
                        <form id="actionForm" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="applicant_id" id="modalApplicantId">
                            <input type="hidden" name="action_type" value="mark_received">
                            
                            <!-- File Upload Section -->
                            <div class="action-section mb-4">
                                <h6><i class="fa fa-paperclip"></i> Upload Documents (Optional)</h6>
                                <div class="form-group">
                                    <label for="device_picture"><i class="fa fa-camera"></i> Device Picture</label>
                                    <input type="file" class="form-control-file" id="device_picture" name="attachments[]" accept="image/*,.pdf">
                                    <small class="form-text text-muted">Upload picture of the delivered device</small>
                                </div>
                                <div class="form-group">
                                    <label for="thumb_impression"><i class="fa fa-hand-paper"></i> Thumb Impression</label>
                                    <input type="file" class="form-control-file" id="thumb_impression" name="attachments[]" accept="image/*,.pdf">
                                    <small class="form-text text-muted">Upload thumb impression document</small>
                                </div>
                                <div class="form-group">
                                    <label for="other_docs"><i class="fa fa-file"></i> Other Documents</label>
                                    <input type="file" class="form-control-file" id="other_docs" name="attachments[]" multiple accept="image/*,.pdf,.doc,.docx">
                                    <small class="form-text text-muted">Any other supporting documents</small>
                                </div>
                            </div>

                            <!-- Remarks Section -->
                            <div class="action-section mb-4">
                                <h6><i class="fa fa-edit"></i> Remarks (Optional)</h6>
                                <div class="form-group">
                                    <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter any remarks or notes about this case..."></textarea>
                                </div>
                            </div>

                            <!-- Confirmation Checkbox -->
                            <div class="form-group form-check mb-4">
                                <input type="checkbox" class="form-check-input" id="confirmAction" required>
                                <label class="form-check-label" for="confirmAction">
                                    <strong>I confirm that I want to complete all approvals and mark device as received</strong>
                                </label>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fa fa-times"></i> Cancel
                        </button>
                        <button type="button" class="btn btn-success" id="submitAction">
                            <i class="fa fa-check-double"></i> Mark as Received & Complete All Approvals
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-layout-container d-flex flex-column min-vh-100">
            <div class="main-content flex-grow-1">
                <div class="row justify-content-center" style="margin: 0;">
                    <div class="col-12" style="max-width: 1600px;">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">
                                    <i class="fa fa-check-square-o" style="margin-right: 10px;"></i>
                                    MKB Verified Cases in {{ $ddDistrict }}
                                    <span style="font-size: 1.5rem; color: #4a7bcb; margin-left: 15px;">({{ $totalApplicants }})</span>
                                </h2>

                                @if (session('message'))
                                    <div class="alert alert-success">
                                        <i class="fa fa-check-circle" style="margin-right: 8px;"></i>
                                        {{ session('message') }}
                                    </div>
                                @endif

                                <div class="dx-viewport demo-container">
                                    <div class="table-responsive p-0 m-0" id="dataGridContainer"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" />
                <small><b>A Project of Government of Punjab</b></small>
                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" />
            </div>
        </div>

        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

        <script>
            $(document).ready(function() {
                const combinedData = @json($combined);
                const baseActionUrl = "{{ route('applicant.mkb.action') }}";
                
                // Store current applicant data
                let currentApplicant = null;

                // Initialize DataGrid
                const dataGrid = $('#dataGridContainer').dxDataGrid({
                    dataSource: combinedData,
                    paging: { pageSize: 20 },
                    pager: {
                        showPageSizeSelector: true,
                        allowedPageSizes: [10, 20, 50, 100],
                        showInfo: true,
                        showNavigationButtons: true
                    },
                    remoteOperations: false,
                    searchPanel: {
                        visible: true,
                        width: 300,
                        placeholder: 'Search...'
                    },
                    groupPanel: { visible: false },
                    grouping: { autoExpandAll: false },
                    allowColumnReordering: true,
                    rowAlternationEnabled: true,
                    showBorders: true,
                    hoverStateEnabled: true,
                    columnAutoWidth: true,
                    columns: [
                        {
                            caption: '#',
                            alignment: 'center',
                            width: 50,
                            cellTemplate: function(container, options) {
                                const pageIndex = dataGrid.pageIndex();
                                const pageSize = dataGrid.pageSize();
                                const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                $('<div>')
                                    .text(rowIndex)
                                    .css({ 
                                        fontWeight: '600',
                                        color: '#495057'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'name',
                            caption: 'Name',
                            alignment: 'left',
                            width: 140,
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value || 'N/A')
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        fontWeight: '600',
                                        color: '#0E3E65'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'cnic',
                            caption: 'CNIC',
                            alignment: 'center',
                            width: 140,
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value || 'N/A')
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        fontFamily: 'monospace',
                                        fontSize: '13px',
                                        color: '#495057'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'phone',
                            caption: 'Phone',
                            alignment: 'center',
                            width: 120,
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value || 'N/A')
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        fontFamily: 'monospace',
                                        fontSize: '13px',
                                        color: '#495057'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'device_name',
                            caption: 'Device',
                            alignment: 'center',
                            width: 130,
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value || 'N/A')
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset',
                                        color: '#495057'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            caption: 'Device Status',
                            alignment: 'center',
                            width: 150,
                            cellTemplate: function(container, options) {
                                const deviceStatus = options.data.device_received_status || 'Not Received';
                                let statusText, bgColor, textColor, icon;
                                
                                if (deviceStatus === 'Received') {
                                    statusText = '✓ Device Received';
                                    bgColor = '#d4edda';
                                    textColor = '#155724';
                                    icon = 'fa-check-circle';
                                } else if (deviceStatus === 'Rejected' || deviceStatus === 'Denied') {
                                    statusText = '✗ ' + deviceStatus;
                                    bgColor = '#f8d7da';
                                    textColor = '#721c24';
                                    icon = 'fa-times-circle';
                                } else if (deviceStatus === 'Pending' || deviceStatus === 'In Progress') {
                                    statusText = '⌛ ' + deviceStatus;
                                    bgColor = '#fff3cd';
                                    textColor = '#856404';
                                    icon = 'fa-clock-o';
                                } else {
                                    statusText = '⏳ Not Received';
                                    bgColor = '#e2e3e5';
                                    textColor = '#383d41';
                                    icon = 'fa-box';
                                }
                                
                                $('<div>')
                                    .html(`<i class="fa ${icon}" style="margin-right: 5px;"></i>${statusText}`)
                                    .css({
                                        fontSize: '12px',
                                        padding: '6px 10px',
                                        borderRadius: '20px',
                                        backgroundColor: bgColor,
                                        color: textColor,
                                        fontWeight: '600',
                                        textAlign: 'center',
                                        display: 'inline-block',
                                        minWidth: '130px',
                                        border: `1px solid ${textColor}20`
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            caption: 'Attachments',
                            alignment: 'center',
                            width: 120,
                            cellTemplate: function(container, options) {
                                const hasDevicePic = options.data.device_picture;
                                const hasThumbImp = options.data.thumb_impression;
                                
                                if (hasDevicePic || hasThumbImp) {
                                    const attachments = [];
                                    if (hasDevicePic) attachments.push('Device Pic');
                                    if (hasThumbImp) attachments.push('Thumb Imp');
                                    
                                    $('<div>')
                                        .html('<i class="fa fa-paperclip"></i> ' + attachments.join(', '))
                                        .css({
                                            color: '#4a7bcb',
                                            fontWeight: '500',
                                            fontSize: '12px'
                                        })
                                        .appendTo(container);
                                } else {
                                    $('<div>')
                                        .html('<i class="fa fa-times"></i> None')
                                        .css({
                                            color: '#6c757d',
                                            fontSize: '12px'
                                        })
                                        .appendTo(container);
                                }
                            }
                        },
                        {
                            caption: 'Actions',
                            alignment: 'center',
                            width: 120,
                            cellTemplate: function(container, options) {
                                const button = $('<button>')
                                    .addClass('grid-action-btn')
                                    .html('<i class="fa fa-check-circle" style="margin-right: 6px;"></i>Action')
                                    .attr('data-id', options.data.id)
                                    .on('click', function() {
                                        openActionModal(options.data);
                                    });
                                container.append(button);
                            }
                        }
                    ],
                    headerFilter: {
                        visible: true,
                        allowSearch: true,
                        showRelevantValues: true
                    },
                    filterRow: { visible: true },
                    export: { enabled: false },
                    height: 'auto'
                }).dxDataGrid('instance');

                // Open action modal with applicant data
                function openActionModal(applicantData) {
                    currentApplicant = applicantData;
                    
                    // Reset form
                    $('#actionForm')[0].reset();
                    $('#modalApplicantId').val(applicantData.id);
                    $('#confirmAction').prop('checked', false);
                    
                    // Update current status summary
                    updateStatusSummary(applicantData);
                    
                    // Show modal
                    $('#actionModal').modal('show');
                }

                // Update status summary
                function updateStatusSummary(applicantData) {
                    const deviceStatus = applicantData.device_received_status || 'Not Received';
                    let statusIcon, statusClass;
                    
                    if (deviceStatus === 'Received') {
                        statusIcon = 'fa-check-circle';
                        statusClass = 'badge-success';
                    } else if (deviceStatus === 'Rejected' || deviceStatus === 'Denied') {
                        statusIcon = 'fa-times-circle';
                        statusClass = 'badge-danger';
                    } else if (deviceStatus === 'Pending' || deviceStatus === 'In Progress') {
                        statusIcon = 'fa-clock-o';
                        statusClass = 'badge-warning';
                    } else {
                        statusIcon = 'fa-box';
                        statusClass = 'badge-secondary';
                    }
                    
                    const summaryHtml = `
                        <div class="status-item">
                            <span class="status-label">
                                <i class="fa fa-box"></i>
                                Device Status
                            </span>
                            <span class="badge ${statusClass}">
                                <i class="fa ${statusIcon}" style="margin-right: 5px;"></i>
                                ${deviceStatus}
                            </span>
                        </div>
                    `;
                    
                    $('#currentStatusSummary').html(summaryHtml);
                }

                // Handle form submission
                $('#submitAction').click(function() {
                    if (!currentApplicant) {
                        alert('No applicant selected');
                        return;
                    }
                    
                    // Check confirmation
                    if (!$('#confirmAction').is(':checked')) {
                        alert('Please confirm by checking the checkbox');
                        return;
                    }
                    
                    // Final confirmation
                    if (!confirm('Are you sure you want to complete ALL approvals and mark device as received?\n\nThis action will set:\n• DD Approval: Accepted\n• NAC: Accept\n• Security: Accept\n• DWRU: Accept\n• Forward to: Shortlist\n• Device: Received')) {
                        return;
                    }
                    
                    const formData = new FormData($('#actionForm')[0]);
                    
                    // Show loading
                    $(this).html('<i class="fa fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
                    
                    $.ajax({
                        url: baseActionUrl,
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                alert('Success: ' + response.message);
                                dataGrid.refresh();
                                $('#actionModal').modal('hide');
                                setTimeout(() => location.reload(), 1000);
                            } else {
                                alert('Error: ' + response.message);
                                $('#submitAction').html('<i class="fa fa-check-double"></i> Mark as Received & Complete All Approvals').prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            console.error('AJAX Error:', xhr);
                            let errorMsg = 'An error occurred';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            } else if (xhr.responseText) {
                                errorMsg = xhr.responseText;
                            }
                            alert('Error: ' + errorMsg);
                            $('#submitAction').html('<i class="fa fa-check-double"></i> Mark as Received & Complete All Approvals').prop('disabled', false);
                        }
                    });
                });

                // Reset modal when closed
                $('#actionModal').on('hidden.bs.modal', function () {
                    currentApplicant = null;
                    $('#actionForm')[0].reset();
                    $('#submitAction').html('<i class="fa fa-check-double"></i> Mark as Received & Complete All Approvals').prop('disabled', false);
                    $('#confirmAction').prop('checked', false);
                });
                
                // Open modal from grid action button
                window.openActionModal = openActionModal;
            });
        </script>
    </body>
    @endsection
</x-app-layout>