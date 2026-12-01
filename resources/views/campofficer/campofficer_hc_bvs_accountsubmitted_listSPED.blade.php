<x-app-layout>
    <x-slot name="header">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')
                    <div class="">
                        <header style="background-color:#2d3748; padding: 5px;"></header>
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
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />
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

                            <!-- PWD Died Warning Modal -->
                            <div class="modal fade" id="pwdDiedModal" tabindex="-1" role="dialog"
                                aria-labelledby="pwdDiedModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="pwdDiedModalLabel">PWD Died Warning</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Warning: If you select 'PWD Died', the person's card will be permanently
                                                blocked and all the money in their account will be removed. Click the
                                                'Confirm' button only if you are sure and want to change the BVS.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Cancel</button>
                                            <button type="button" class="btn btn-danger"
                                                id="confirmPwdDied">Confirm</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Guardian Died Modal -->
                            <div class="modal fade" id="guardianDiedModal" tabindex="-1" role="dialog"
                                aria-labelledby="guardianDiedModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="guardianDiedModalLabel">Guardian Died</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>The guardian of this applicant has been reported as deceased. Please confirm
                                                to proceed. You will be redirected to the guardian update page to enter new
                                                information.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Cancel</button>
                                            <button type="button" class="btn btn-primary"
                                                id="confirmGuardianDied">OK</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <style>

                                
.action-select {
    padding: 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

                                .btn-custom {
                                    background-color: #6c757d;
                                    border: 2px solid #6c757d;
                                    border-radius: 8px;
                                    padding: 10px 20px;
                                    font-weight: bold;
                                    text-decoration: none;
                                    color: white;
                                    transition: background-color 0.3s, color 0.3s, box-shadow 0.3s;
                                }

                                .btn-custom:hover {
                                    background-color: #949ea7;
                                    color: #fff;
                                    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
                                }

                                .action-select {
                                    width: 150px;
                                    padding: 8px;
                                    border-radius: 5px;
                                    border: 1px solid #ccc;
                                }

                                .bullet {
                                    background-color: #cfdaf5;
                                }
                            </style>

                            <div class="container-fluid mt-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                @php
                                                    $district = $hc_accounts->first()->district ?? 'Unknown District';
                                                    $formattedStatuses = collect($status_counts)
                                                        ->map(function ($count, $status) {
                                                            return ucfirst($status) . ': ' . $count;
                                                        })
                                                        ->implode(', ');
                                                @endphp
                                                <h1 class="pt-3 text-center font-bold font-up danger-text">
                                                    Submitted PWD's Biometric for HC Verification - {{ $district }}:
                                                    {{ $total_count }}{{ $formattedStatuses ? ' (' . $formattedStatuses . ')' : '' }}
                                                </h1>
                                            </div>
                                        </div>
                                        <div class="row justify-content-center mt-3">
                                            <div class="col-auto">
                                                <a href="/campofficer/himmatcard-transaction/batch01SPED"
                                                    class="btn btn-lg btn-custom">Batch 01</a>
                                            </div>
                                            <div class="col-auto">
                                                <a href="/campofficer/himmatcard-transaction/batch02SPED"
                                                    class="btn btn-lg btn-custom">Batch 02</a>
                                            </div>
                                        </div>
                                        <div class="dx-viewport demo-container"
                                            style="display: flex; justify-content: center; align-items: center;">
                                            <div class="table-responsive p-0 m-4" id="gridContainer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
                            <script>
                                $(document).ready(function() {
                                 const bvsChangeSelections = {};
    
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
                                                    $('<div>').text(rowIndex).appendTo(container);
                                                }
                                            },
                                            {
                                                alignment: 'center',
                                                caption: 'Name',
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
                                                cellTemplate: function(container, options) {
                                                    const data = options.data;
                                                    const content = `
                                                        <div>
                                                            <strong>Full Name:</strong> ${data.pwd_fname} ${data.pwd_lname}<br>
                                                            <strong>Gender:</strong> ${data.pwd_gender}<br>
                                                            <strong>CNIC:</strong> ${data.pwd_cnic}
                                                        </div>
                                                    `;
                                                    $(content).css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    }).appendTo(container);
                                                }
                                            },
                                            {
                                                dataField: 'sms_date',
                                                caption: 'SMS Date',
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
                                                dataField: 'tehsil',
                                                caption: 'Tehsil',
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
                                                dataField: 'bvsissue',
                                                caption: 'BVS Issue',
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
                                                dataField: 'bvsremarks',
                                                caption: 'Remarks',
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
                caption: 'BVS Change',
                alignment: 'center',
                width: 150,
                cssClass: 'bullet',
                cellTemplate: function(container, options) {
                    const applicantId = options.data.pwdpinfos_id;
                    const beneficiaryStatus = options.data.beneficiary_status;
                    
                    const select = $('<select>')
                        .addClass('action-select')
                        .attr('data-applicant-id', applicantId)
                        .css({ width: '100%' });
                    
                    select.append($('<option>').val('').text('Select'));
                    select.append($('<option>').val('pwd_died').text('PWD Died'));
                    
                    if (beneficiaryStatus !== 'self') {
                        select.append($('<option>').val('guardian_died').text('Guardian Died'));
                    }
                    
                    select.on('change', function() {
                        const action = $(this).val();
                        bvsChangeSelections[applicantId] = action;
                        
                        // Refresh the grid to show/hide action button
                        $("#gridContainer").dxDataGrid("instance").refresh();
                        
                        if (action === 'pwd_died') {
                            $('#pwdDiedModal').modal('show');
                            $('#confirmPwdDied').off('click').on('click', function() {
                                $.ajax({
                                    url: '{{ route('campofficer.bvs.update_status') }}',
                                    type: 'POST',
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                        applicant_id: applicantId,
                                        issue_id: 9
                                    },
                                    success: function(response) {
                                        alert(response.message);
                                        $('#pwdDiedModal').modal('hide');
                                        delete bvsChangeSelections[applicantId];
                                        $("#gridContainer").dxDataGrid("instance").refresh();
                                    },
                                    error: function(xhr) {
                                        alert('Error: ' + (xhr.responseJSON?.message || 'Failed to update status'));
                                        $('#pwdDiedModal').modal('hide');
                                        select.val('');
                                    }
                                });
                            });
                        }
                    });
                    
                    // Restore selection if it exists
                    if (bvsChangeSelections[applicantId]) {
                        select.val(bvsChangeSelections[applicantId]);
                    }
                    
                    container.append(select);
                }
            },

{
                caption: 'Update Guardian',
                alignment: 'center',
                width: 120,
                cssClass: 'bullet',
                cellTemplate: function(container, options) {
                    const applicantId = options.data.pwdpinfos_id;
                    const currentSelection = bvsChangeSelections[applicantId];
                    
                    if (currentSelection === 'guardian_died') {
                        const button = $('<button>')
                            .addClass('btn btn-sm btn-success')
                            .text('Form')
                            .on('click', function() {
                                // Update BVS status first
                                $.ajax({
                                    url: '{{ route('campofficer.bvs.update_status') }}',
                                    type: 'POST',
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                        applicant_id: applicantId,
                                        issue_id: 10
                                    },
                                    success: function(response) {
                                        // Redirect to the guardian update form page
                                        window.location.href = '{{ route('campofficer.guardian.update.form', ':id') }}'.replace(':id', applicantId);
                                    },
                                    error: function(xhr) {
                                        alert('Error: ' + (xhr.responseJSON?.message || 'Failed to update status'));
                                    }
                                });
                            });
                        
                        container.append(button);
                    }
                }
            }

                                        ],
                                        
                                        
                                        headerFilter: {
                                            visible: true,
                                            allowSearch: true,
                                            showRelevantValues: true,
                                        },
                                        onContentReady: function(e) {
                                            $(e.element).find('.dx-datagrid-headers .bullet').css('background-color',
                                            '#F0F8FF');
                                        },
                                        export: {
                                            enabled: false
                                        },
                                    }).dxDataGrid('instance');

                                    $.ajaxSetup({
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        }
                                        
                                    });
                                });
                            </script>
      
                        </div>
                    @endsection
                </div>
            </div>
        </div>
</x-app-layout>
