<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"></div>
        </div>
    </div>

    @section('content')
        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>DD Dashboard - Short-Listed Applicants</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                crossorigin="anonymous" />
            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
            <link rel='stylesheet'
                href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="main-content flex-grow-1 d-flex justify-content-center align-items-center">
                    <div class="row custom-row justify-content-center align-items-center">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="card-title mb-4" style="font-weight: 600;">
                                        Short-Listed Applicants in
                                        {{ auth()->user()->district_name ?? ($district_name ?? 'N/A') }} (Total:
                                        {{ $totalCases }})
                                    </h2>

                                    @if (session('message'))
                                        <div class="alert alert-success">
                                            {{ session('message') }}
                                        </div>
                                    @endif

                                    <div class="dx-viewport demo-container"
                                        style="display: flex; justify-content-center; align-items: center;">
                                        <div class="table-responsive" id="dataGridContainer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer box d-flex justify-content-center align-items-center">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>

            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

            <style>
                .bullet {
                    background-color: #cfdaf5;
                }

                .app-layout-container {
                    background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                    min-height: 100vh;
                    display: flex;
                    flex-direction: column;
                    width: 100%;
                    margin: 0;
                }

                .main-content {
                    padding: 20px 0;
                    width: 100%;
                }

                .card {
                    background: linear-gradient(145deg, #ffffff, #e6f0fa);
                    border-radius: 15px;
                    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                }

                .card-body {
                    text-align: center;
                    padding: 1rem;
                }

                .card-title {
                    color: #0E3E65;
                    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
                    font-size: 1.6rem;
                }

                .custom-row {
                    margin: 0;
                }

                .custom-row .col-md-12 {
                    padding-left: 0;
                    padding-right: 0;
                }

                .footer {
                    background: linear-gradient(to right, #e9ecef, #f8f9fa);
                    padding: 20px;
                    width: 100%;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 15px;
                    direction: rtl;
                    margin-top: auto;
                    box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.1);
                }

                #dataGridContainer {
                    background: #fff;
                    border-radius: 10px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                    margin: 10px 0;
                    padding: 10px;
                    max-width: 100%;
                }

                .table-responsive {
                    margin: 0;
                    padding: 0;
                }

                .dx-datagrid {
                    padding: 8px;
                }

                .dx-datagrid-rowsview .dx-row {
                    padding: 8px 0;
                }

                .dx-datagrid .dx-data-row > td {
                    padding: 8px 10px;
                    vertical-align: middle;
                }

                .dx-datagrid-headers .dx-header-row {
                    background: linear-gradient(to right, #4a7bcb, #2a498a) !important;
                    color: white !important;
                    font-weight: bold;
                    padding: 8px;
                }

                .dx-datagrid-headers .dx-header-row > th {
                    padding: 8px 10px;
                    font-size: 0.9rem;
                }

                .alert-success {
                    background-color: #d4edda;
                    border-color: #c3e6cb;
                    color: #155724;
                    border-radius: 5px;
                    margin-bottom: 10px;
                }

                .btn-sm {
                    padding: 0.3rem 0.6rem;
                    font-size: 0.8rem;
                    margin: 2px;
                    line-height: 1.2;
                }

                .remarks-input {
                    width: 100%;
                    margin-top: 6px;
                    padding: 5px;
                    border-radius: 5px;
                    border: 1px solid #ccc;
                    font-size: 0.8rem;
                }

                .device-status-container {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 6px;
                    padding: 6px 0;
                }

                .device-status-container .btn-group {
                    display: flex;
                    justify-content: center;
                    gap: 5px;
                    flex-wrap: wrap;
                }
            </style>

            <script>
                $(document).ready(function() {
                    const dd_cases = @json($dd_cases, JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

                    const dataGrid = $('#dataGridContainer').dxDataGrid({
                        dataSource: dd_cases,
                        paging: {
                            pageSize: 10
                        },
                        pager: {
                            showPageSizeSelector: true,
                            allowedPageSizes: [10, 25, 50, 100]
                        },
                        remoteOperations: false,
                        searchPanel: {
                            visible: true,
                            highlightCaseSensitive: true,
                            placeholder: 'Search...'
                        },
                        groupPanel: {
                            visible: false
                        },
                        grouping: {
                            autoExpandAll: false
                        },
                        allowColumnReordering: true,
                        rowAlternationEnabled: true,
                        showBorders: true,
                        columns: [{
                                caption: '#',
                                alignment: 'center',
                                width: 25,
                                cellTemplate: function(container, options) {
                                    const pageIndex = dataGrid.pageIndex();
                                    const pageSize = dataGrid.pageSize();
                                    const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                    $('<div>').text(rowIndex).appendTo(container);
                                }
                            },
                            {
                                dataField: 'applicant_id',
                                caption: 'ID',
                                alignment: 'center',
                                width: 70,
                                visible: false
                            },
                            {
                                dataField: 'name',
                                caption: 'Name',
                                alignment: 'center',
                                width: 130,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'father_name',
                                caption: 'Father/Spouse Name',
                                alignment: 'center',
                                width: 130,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'cnic',
                                caption: 'CNIC',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'phone',
                                caption: 'Phone',
                                alignment: 'center',
                                width: 90,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value).css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'tehsil_name',
                                caption: 'Tehsil',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                dataField: 'device_name',
                                caption: 'Device Applied',
                                alignment: 'center',
                                width: 100,
                                cellTemplate: function(container, options) {
                                    $('<div>').text(options.value || 'N/A').css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    }).appendTo(container);
                                }
                            },
                            {
                                caption: 'Attachment',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    if (options.data.device_picture) {
                                        $('<img>')
                                            .attr('src', '/' + options.data.device_picture)
                                            .attr('alt', 'Device Picture')
                                            .css({
                                                'max-width': '90px',
                                                'max-height': '90px',
                                                'object-fit': 'cover',
                                                'border-radius': '5px'
                                            })
                                            .appendTo(container);
                                    } else {
                                        $('<form>')
                                            .attr('id', 'uploadForm-' + options.data.applicant_id)
                                            .attr('enctype', 'multipart/form-data')
                                            .append(
                                                $('<input>')
                                                .attr('type', 'file')
                                                .attr('name', 'device_picture')
                                                .attr('accept', 'image/*')
                                                .addClass('d-none')
                                                .on('change', function() {
                                                    const form = $(this).closest('form');
                                                    const formData = new FormData(form[0]);
                                                    formData.append('applicant_id', options.data
                                                        .applicant_id);
                                                    formData.append('_token', "{{ csrf_token() }}");

                                                    $.ajax({
                                                        url: "{{ route('upload_device_picture') }}",
                                                        method: 'POST',
                                                        data: formData,
                                                        processData: false,
                                                        contentType: false,
                                                        success: function(response) {
                                                            if (response.success) {
                                                                alert(
                                                                    'Picture uploaded successfully!'
                                                                    );
                                                                location.reload();
                                                            } else {
                                                                alert('Failed to upload picture: ' +
                                                                    response.message);
                                                            }
                                                        },
                                                        error: function(xhr) {
                                                            alert('An error occurred: ' +
                                                                xhr.responseText);
                                                        }
                                                    });
                                                })
                                            )
                                            .append(
                                                $('<button>')
                                                .attr('type', 'button')
                                                .addClass('btn btn-sm btn-primary')
                                                .text('Upload')
                                                .on('click', function() {
                                                    $(this).siblings('input[type="file"]').click();
                                                })
                                            )
                                            .appendTo(container);
                                    }
                                }
                            },
                            {
                                caption: 'Thumb impression',
                                alignment: 'center',
                                width: 120,
                                cellTemplate: function(container, options) {
                                    if (options.data.thumb_impression) {
                                        $('<img>')
                                            .attr('src', '/' + options.data.thumb_impression)
                                            .attr('alt', 'Thumb Impression')
                                            .css({
                                                'max-width': '90px',
                                                'max-height': '90px',
                                                'object-fit': 'cover',
                                                'border-radius': '5px'
                                            })
                                            .appendTo(container);
                                    } else {
                                        $('<form>')
                                            .attr('id', 'thumbUploadForm-' + options.data.applicant_id)
                                            .attr('enctype', 'multipart/form-data')
                                            .append(
                                                $('<input>')
                                                .attr('type', 'file')
                                                .attr('name', 'thumb_impression')
                                                .attr('accept', 'image/*')
                                                .addClass('d-none')
                                                .on('change', function() {
                                                    const form = $(this).closest('form');
                                                    const formData = new FormData(form[0]);
                                                    formData.append('applicant_id', options.data
                                                        .applicant_id);
                                                    formData.append('_token', "{{ csrf_token() }}");

                                                    $.ajax({
                                                        url: "{{ route('upload_thumb_impression') }}",
                                                        method: 'POST',
                                                        data: formData,
                                                        processData: false,
                                                        contentType: false,
                                                        success: function(response) {
                                                            if (response.success) {
                                                                alert(
                                                                    'Thumb impression uploaded successfully!'
                                                                    );
                                                                location.reload();
                                                            } else {
                                                                alert('Failed to upload thumb impression: ' +
                                                                    response.message);
                                                            }
                                                        },
                                                        error: function(xhr) {
                                                            alert('An error occurred: ' +
                                                                xhr.responseText);
                                                        }
                                                    });
                                                })
                                            )
                                            .append(
                                                $('<button>')
                                                .attr('type', 'button')
                                                .addClass('btn btn-sm btn-primary')
                                                .text('Upload')
                                                .on('click', function() {
                                                    $(this).siblings('input[type="file"]').click();
                                                })
                                            )
                                            .appendTo(container);
                                    }
                                }
                            },
                            {
                                caption: 'Device Status',
                                alignment: 'center',
                                width: 180,
                                cellTemplate: function(container, options) {
                                    const $container = $('<div>').addClass('device-status-container');
                                    if (options.data.device_received_status) {
                                        $('<div>')
                                            .text(options.data.device_received_status)
                                            .addClass(options.data.device_received_status === 'Received' ?
                                                'text-success' :
                                                options.data.device_received_status === 'Dead' ?
                                                'text-warning' : 'text-danger')
                                            .appendTo($container);
                                        if (options.data.deviceremarks) {
                                            $('<div>')
                                                .text('Remarks: ' + options.data.deviceremarks)
                                                .css({
                                                    'font-size': '0.75rem',
                                                    'color': '#555',
                                                    'margin-top': '5px'
                                                })
                                                .appendTo($container);
                                        }
                                    } else {
                                        const $btnGroup = $('<div>').addClass('btn-group');
                                        $btnGroup
                                            .append(
                                                $('<button>')
                                                .addClass('btn btn-sm btn-success')
                                                .text('Received')
                                                .on('click', function() {
                                                    const remarks = $container.find('.remarks-input').val();
                                                    updateDeviceStatus(options.data.applicant_id,
                                                        'Received', remarks);
                                                })
                                            )
                                            .append(
                                                $('<button>')
                                                .addClass('btn btn-sm btn-danger')
                                                .text('Not Received')
                                                .on('click', function() {
                                                    const remarks = $container.find('.remarks-input').val();
                                                    updateDeviceStatus(options.data.applicant_id,
                                                        'Not Received', remarks);
                                                })
                                            )
                                            .append(
                                                $('<button>')
                                                .addClass('btn btn-sm btn-warning')
                                                .text('Dead')
                                                .on('click', function() {
                                                    const remarks = $container.find('.remarks-input').val();
                                                    updateDeviceStatus(options.data.applicant_id,
                                                        'Dead', remarks);
                                                })
                                            );
                                        $container
                                            .append($btnGroup)
                                            .append(
                                                $('<input>')
                                                .attr('type', 'text')
                                                .attr('placeholder', 'Enter remarks')
                                                .addClass('remarks-input')
                                            );
                                    }
                                    $container.appendTo(container);
                                }
                            }
                        ],
                        headerFilter: {
                            visible: true,
                            allowSearch: true,
                            showRelevantValues: true
                        },
                        export: {
                            enabled: true,
                            formats: ['excel'],
                            allowExportSelectedData: true,
                            texts: {
                                exportAll: 'Export all data',
                                exportSelectedRows: 'Export selected rows'
                            }
                        },
                        onExporting: function(e) {
                            try {
                                if (e.format === 'excel') {
                                    const workbook = new ExcelJS.Workbook();
                                    const worksheet = workbook.addWorksheet('Forwarded Cases');
                                    DevExpress.excelExporter.exportDataGrid({
                                        component: e.component,
                                        worksheet: worksheet,
                                        autoFilterEnabled: true,
                                        customizeCell: function(options) {
                                            const {
                                                gridCell,
                                                excelCell
                                            } = options;
                                            if (gridCell.rowType === 'data') {
                                                excelCell.alignment = {
                                                    horizontal: 'center',
                                                    vertical: 'middle',
                                                    wrapText: true
                                                };
                                            }
                                        }
                                    }).then(function() {
                                        workbook.xlsx.writeBuffer().then(function(buffer) {
                                            saveAs(new Blob([buffer], {
                                                type: 'application/octet-stream'
                                            }), 'Forwarded_Cases.xlsx');
                                        });
                                    }).catch(function(error) {
                                        console.error('Excel Export Error:', error);
                                        alert('Failed to export to Excel: ' + error.message);
                                    });
                                    e.cancel = true;
                                }
                            } catch (error) {
                                console.error('Export Error:', error);
                                alert('An error occurred during export: ' + error.message);
                            }
                        },
                        onContentReady: function(e) {
                            $(e.element).find('.dx-datagrid-headers .dx-header-row')
                                .css('background', 'linear-gradient(to right, #4a7bcb, #2a498a)')
                                .css('color', 'white')
                                .css('font-weight', 'bold')
                                .css('padding', '8px');
                            $(e.element).find('.dx-datagrid-rowsview').css('margin', '0');
                        }
                    }).dxDataGrid('instance');

                    function updateDeviceStatus(applicantId, status, remarks) {
                        if (confirm(`Are you sure you want to mark this device as ${status}?`)) {
                            $.ajax({
                                url: "{{ route('update_device_status') }}",
                                method: 'POST',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    applicant_id: applicantId,
                                    status: status,
                                    remarks: remarks
                                },
                                success: function(response) {
                                    console.log("Response:", response);
                                    if (response.success) {
                                        alert('Device status updated successfully!');
                                        location.reload();
                                    } else {
                                        alert('Failed to update device status: ' + response.message);
                                    }
                                },
                                error: function(xhr) {
                                    alert('An error occurred: ' + xhr.responseText);
                                }
                            });
                        }
                    }
                });
            </script>
        </body>
    @endsection
</x-app-layout>
