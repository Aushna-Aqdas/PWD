
@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fc;
    }

    .page-header {
        background-color: #1e3a8a;
        color: white;
        padding: 25px 35px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 4px solid #3b82f6;
        margin-bottom: 25px;
    }

    .page-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 23px;
    }

    .card-container {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
    }

    .dx-datagrid-headers .dx-header-row td {
        background-color: #0f4f86 !important;
        color: white !important;
        font-weight: 700 !important;
        border-bottom: 2px solid #0a3a63 !important;
        font-size: 13px !important;
    }

    .dx-datagrid-headers .dx-header-row .dx-datagrid-text-content {
        color: white !important;
        font-weight: 700 !important;
    }

    .assign-grid-btn {
        height: 32px;
        padding: 4px 12px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .assign-grid-btn:hover {
        background: #1d4ed8;
    }

    .assign-grid-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .verifier-select {
        padding: 4px 8px;
        height: 32px;
        border-radius: 5px;
        border: 1px solid #ccc;
        width: 145px;
        font-size: 12px;
    }

    .bulk-toolbar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 15px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .status-badge {
        padding: 6px 10px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-verified {
        background: #dcfce7;
        color: #166534;
    }

    .status-not-assigned {
        background: #e5e7eb;
        color: #374151;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 18px;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .card-container {
            padding: 12px;
        }
    }
</style>

<div class="page-header">
    <div>
        <h2>
            <i class="fas fa-user-check me-2"></i>
            VIP PWD Applications
        </h2>

        <p class="mb-0 mt-1" style="color:#bfdbfe;font-size:14px;">
            Total Applications in {{ $ddDistrict }}: {{ $totalCount }}
        </p>
    </div>

    <a href="{{ route('DD.jobquota.dashboard') }}"
       class="btn btn-light fw-bold">
        <i class="fas fa-arrow-left me-2"></i>
        Back to Dashboard
    </a>
</div>

<div class="container-fluid pb-5">
    <div class="card-container">

        {{-- Bulk Assign Toolbar --}}
        <div class="bulk-toolbar">

            <label class="fw-bold mb-0 text-dark">
                Assign Selected To:
            </label>

            <select id="bulkVerifierSelect"
                    class="form-select w-auto"
                    style="min-width:250px;">

                <option value="">Select Verifier</option>

                @foreach($verifiers as $verifier)
                    <option value="{{ $verifier->id }}">
                        {{ $verifier->name }}
                    </option>
                @endforeach

            </select>

            <button type="button"
                    id="bulkAssignBtn"
                    class="btn btn-primary fw-bold px-4">

                <i class="fas fa-user-plus me-2"></i>
                Assign Selected
            </button>

            <button type="button"
                    id="exportExcelBtn"
                    class="btn btn-success fw-bold px-4">

                <i class="fas fa-file-excel me-2"></i>
                Export to Excel
            </button>

        </div>

        {{-- Applications Grid --}}
        <div id="dataGridContainer"></div>

    </div>
</div>


<script>
$(document).ready(function () {

    const combinedData = @json($applications);
    const verifiers = @json($verifiers);

    let dataGrid;

    function assignApplicants(applicantIds, verifierId, button) {

        const originalText = button.html();

        button.prop('disabled', true);
        button.html('<i class="fas fa-spinner fa-spin me-1"></i> Assigning...');

        $.ajax({

            url: "{{ route('vip.assignVerifier') }}",

            type: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                verifier_id: verifierId,
                applicant_ids: applicantIds
            },

            success: function(response) {

                alert(response.message || 'Applicants assigned successfully.');

                location.reload();

            },

            error: function(xhr) {

                let message = 'Unable to assign applicants. Please try again.';

                if (xhr.responseJSON) {

                    if (xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    if (xhr.responseJSON.errors) {

                        const errors = Object.values(xhr.responseJSON.errors)
                            .flat();

                        message = errors.join('\n');
                    }
                }

                alert(message);

                button.prop('disabled', false);
                button.html(originalText);

            }

        });
    }

    dataGrid = $('#dataGridContainer').dxDataGrid({

        dataSource: combinedData,

        keyExpr: 'applicant_id',

        showBorders: true,
        rowAlternationEnabled: true,
        columnAutoWidth: false,
        allowColumnResizing: true,
        columnResizingMode: 'widget',

        paging: {
            pageSize: 10
        },

        pager: {
            visible: true,
            showPageSizeSelector: true,
            allowedPageSizes: [10, 25, 50, 100],
            showInfo: true
        },

        searchPanel: {
            visible: true,
            width: 250,
            placeholder: 'Search applications...'
        },

        selection: {
            mode: 'multiple',
            showCheckBoxesMode: 'always',
            allowSelectAll: true
        },

        noDataText: 'No Visual Impaired Fit to Work applications found.',

        columns: [

            // Sr No
            {
                caption: 'Sr No',
                width: 70,
                alignment: 'center',
                allowSorting: false,
                allowExporting: true,

                calculateCellValue: function(rowData) {
                    return combinedData.indexOf(rowData) + 1;
                }
            },

            // PWD Name
            {
                dataField: 'pwd_name',
                caption: 'PWD Name',
                width: 180,
                alignment: 'center'
            },

            // CNIC
            {
                dataField: 'cnic',
                caption: 'CNIC',
                width: 155,
                alignment: 'center'
            },

            // Registration No
            {
                dataField: 'registration_no',
                caption: 'Registration No',
                width: 145,
                alignment: 'center'
            },

            // Disability Type
            {
                dataField: 'disability_type',
                caption: 'Disability Type',
                width: 155,
                alignment: 'center'
            },

            // Fit to Work
            {
                dataField: 'fittowork',
                caption: 'Fit to Work',
                width: 110,
                alignment: 'center'
            },

            // Assignment Status
            {
                dataField: 'assignment_status',
                caption: 'Assignment Status',
                width: 145,
                alignment: 'center',

                calculateCellValue: function(rowData) {
                    return rowData.assignment_status || 'not_assigned';
                },

                cellTemplate: function(container, options) {

                    const status = options.value || 'not_assigned';

                    let badgeClass = 'status-not-assigned';

                    if (status === 'pending') {
                        badgeClass = 'status-pending';
                    }

                    if (status === 'verified') {
                        badgeClass = 'status-verified';
                    }

                    $('<span>')
                        .addClass('status-badge ' + badgeClass)
                        .text(status.replace('_', ' ').toUpperCase())
                        .appendTo(container);
                }
            },

            // District / Tehsil
            {
                caption: 'District / Tehsil',
                width: 210,
                alignment: 'center',
                dataField: 'district_tehsil',

                calculateCellValue: function(rowData) {

                    return (rowData.district_name || 'N/A') +
                        ' / ' +
                        (rowData.tehsil_name || 'N/A');
                }
            },

            // Assign Task To
            {
                caption: 'Assign Task To',
                width: 270,
                alignment: 'center',
                allowSorting: false,
                allowExporting: false,

                cellTemplate: function(container, options) {

                    const applicantId = options.data.applicant_id;

                    const wrapper = $('<div>').css({
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'center',
                        gap: '7px',
                        width: '100%'
                    });

                    const select = $('<select>')
                        .addClass('verifier-select');

                    select.append(
                        $('<option>')
                            .val('')
                            .text('Select Verifier')
                    );

                    // Populate verifier dropdown
                    verifiers.forEach(function(verifier) {

                        select.append(
                            $('<option>')
                                .val(verifier.id)
                                .text(verifier.name)
                        );

                    });

                    const button = $('<button>')
                        .attr('type', 'button')
                        .addClass('assign-grid-btn')
                        .text('Assign')
                        .on('click', function() {

                            const verifierId = select.val();

                            if (!verifierId) {
                                alert('Please select a verifier first.');
                                return;
                            }

                            assignApplicants(
                                [applicantId],
                                verifierId,
                                button
                            );

                        });

                    wrapper.append(select);
                    wrapper.append(button);

                    container.append(wrapper);
                }
            }

        ],

        onContentReady: function(e) {

            $(e.element)
                .find('.dx-datagrid-headers .dx-header-row td')
                .css({
                    'background-color': '#0f4f86',
                    'color': '#ffffff'
                });
        }

    }).dxDataGrid('instance');


    $('#bulkAssignBtn').on('click', function() {

        const button = $(this);

        const verifierId = $('#bulkVerifierSelect').val();

        const selectedRows = dataGrid.getSelectedRowsData();

        if (!verifierId) {
            alert('Please select a verifier first.');
            return;
        }

        if (selectedRows.length === 0) {
            alert('Please select at least one applicant.');
            return;
        }

        const applicantIds = selectedRows.map(function(row) {
            return row.applicant_id;
        });

        if (!confirm(
            'Are you sure you want to assign ' +
            applicantIds.length +
            ' applicant(s) to the selected verifier?'
        )) {
            return;
        }

        assignApplicants(
            applicantIds,
            verifierId,
            button
        );

    });


    $('#exportExcelBtn').on('click', function() {

        const button = $(this);

        button.prop('disabled', true);
        button.html('<i class="fas fa-spinner fa-spin me-2"></i> Exporting...');

        const workbook = new ExcelJS.Workbook();

        const worksheet = workbook.addWorksheet('Visual Impaired PWDs');

        DevExpress.excelExporter.exportDataGrid({

            component: dataGrid,

            worksheet: worksheet,

            autoFilterEnabled: true,

            customizeCell: function(options) {

                const excelCell = options.excelCell;
                const gridCell = options.gridCell;

                excelCell.alignment = {
                    horizontal: 'center',
                    vertical: 'middle'
                };

                if (gridCell.rowType === 'header') {

                    excelCell.font = {
                        bold: true,
                        color: {
                            argb: 'FFFFFFFF'
                        }
                    };

                    excelCell.fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: {
                            argb: 'FF0F4F86'
                        }
                    };
                }
            }

        }).then(function() {

            worksheet.columns.forEach(function(column) {
                column.width = 22;
            });

            return workbook.xlsx.writeBuffer();

        }).then(function(buffer) {

            saveAs(

                new Blob([buffer], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                }),

                'Visual_Impaired_PWD_Applications.xlsx'

            );

            button.prop('disabled', false);

            button.html('<i class="fas fa-file-excel me-2"></i> Export to Excel');

        }).catch(function(error) {

            console.error('Excel Export Error:', error);

            alert('Unable to export Excel file. Please try again.');

            button.prop('disabled', false);

            button.html('<i class="fas fa-file-excel me-2"></i> Export to Excel');

        });

    });

});
</script>

@endsection
