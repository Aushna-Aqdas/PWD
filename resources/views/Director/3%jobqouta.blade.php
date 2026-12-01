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
                            
                            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">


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

                    <style>
   
    body {
        font-family: 'Inter', sans-serif;
        background: #eef1f5;
        background-image: radial-gradient(1200px 420px at 8% -10%, #d9eee1 0, transparent 60%), radial-gradient(900px 380px at 100% 0, #fff1cf 0, transparent 55%);
        background-attachment: fixed;
    }

    .dash-container {
        max-width: 1450px;
        margin: 0 auto;
        padding:  20px 30px;
    }

    /* Page Header */
    .page-head { margin-bottom: 32px; }
    .eyebrow {
        display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 800;
        letter-spacing: 0.14em; text-transform: uppercase; color: #146b45; margin-bottom: 6px;
    }
    .eyebrow::before { content: ''; width: 18px; height: 3px; border-radius: 2px; background: #f2b705; }
    .page-head h1 { font-size: 32px; font-weight: 900; letter-spacing: -0.03em; margin: 0; line-height: 1.1; color: #0d1b2a; }

    /* Base Card Styling */
    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e6eb;
        box-shadow: 0 4px 12px rgba(13,27,42,0.05);
        margin-bottom: 24px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        display: flex;
        margin:10px;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(13,27,42,0.1);
    }

    /* Color Accents (Top Border & Number Colors) */
    .card-blue { border-top: 5px solid #2f6fd0; }
    .card-blue .stat-value { color: #2f6fd0; }

    .card-purple { border-top: 5px solid #7b2a99; }
    .card-purple .stat-value { color: #7b2a99; }

    .card-teal { border-top: 5px solid #12a38a; }
    .card-teal .stat-value { color: #12a38a; }

    .card-dark { border-top: 5px solid #35475a; }
    .card-dark .stat-value { color: #35475a; }

    .card-orange { border-top: 5px solid #f28a30; }
    .card-orange .stat-value { color: #f28a30; }

    .card-green { border-top: 5px solid #1e8e3e; }
    .card-green .stat-value { color: #1e8e3e; }

    .card-gold { border-top: 5px solid #d99b00; }
    .card-gold .stat-value { color: #d99b00; }

    .card-red { border-top: 5px solid #c62f35; }
    .card-red .stat-value { color: #c62f35; }

    /* Text Styling */
    .stat-label { 
        font-size: 13px; 
        color: #5f6f80; 
        text-transform: uppercase; 
        letter-spacing: 0.05em; 
        margin-bottom: 8px; 
        font-weight: 700; 
    }
    .stat-value { 
        font-size: 36px; 
        font-weight: 900; 
        margin-bottom: 4px; 
        line-height: 1;
        letter-spacing: -0.03em;
    }
    .stat-sub { 
        font-size: 13px; 
        color: #8a98a8; 
        font-weight: 500;
    }

    /* Data Grid Container */
    .dx-viewport.demo-container {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e6eb;
        box-shadow: 0 4px 12px rgba(13,27,42,0.05);
        margin-top: 10px;
    }

    .bullet { background-color: #f6f8fa; }
    .wrap-text { white-space: normal !important; }
    
    /* DevExtreme Override */
    .dx-datagrid { font-family: 'Inter', sans-serif; }
    .dx-datagrid-headers { background-color: #f6f8fa !important; font-weight: 700; color: #35475a; }

    
    #exportExcelBtn {
        background: linear-gradient(135deg, #2f6fd0 0%, #1e5bb8 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(47, 111, 208, 0.3);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
    #exportExcelBtn:hover {
        background: linear-gradient(135deg, #1e5bb8 0%, #154a99 100%);
        box-shadow: 0 6px 12px rgba(47, 111, 208, 0.4);
        transform: translateY(-2px);
        color: white;
    }
    #exportExcelBtn i {
        font-size: 16px;
    }
</style>

                        <div class="container-fluid mt-4">
                            <div class="dash-container">
                                
                                <div class="page-head text-center">
                                    <span class="eyebrow">Director Dashboard</span>
                                    <h1>3% Quota Reports Summary</h1>
                                </div>

                                <div class="card mb-4" style="border:none; background: transparent;">
                                    <div class="card-body p-0">

                               <!-- Cards Row 1 -->
<div class="row mb-2">
    <div class="col-md-3 mb-3">
        <div class="stat-card card-blue"> 
            <div class="stat-label">TOTAL DEPARTMENTS</div>
            <div class="stat-value">{{ $stats['totalDepartments'] ?? 0 }}</div>
            <div class="stat-sub">Active Departments</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card card-purple"> 
            <div class="stat-label">DEPARTMENTS WITH ENTRIES</div>
            <div class="stat-value">{{ $stats['departmentsWithEntry'] ?? 0 }}</div>
            <div class="stat-sub">Departments Entered in Job Quota</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card card-teal"> 
            <div class="stat-label">ATTACHED DEPARTMENTS</div>
            <div class="stat-value">{{ $stats['totalAttachedDepts'] ?? 0 }}</div>
            <div class="stat-sub">Sub Departments</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card card-dark"> 
            <div class="stat-label">ATTACHED DEPTS WITH ENTRIES</div>
            <div class="stat-value">{{ $stats['attachedDeptsWithEntry'] ?? 0 }}</div>
            <div class="stat-sub">Attached Departments Entered</div>
        </div>
    </div>
</div>

<!-- Cards Row 2 -->
<div class="row mb-2">
    <div class="col-md-3 mb-3">
        <div class="stat-card card-orange">
            <div class="stat-label">JOB POSTS</div>
            <div class="stat-value">{{ $stats['totalJobPosts'] ?? 0 }}</div>
            <div class="stat-sub">Total Positions</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card card-green"> 
            <div class="stat-label">DESIGNATIONS</div>
            <div class="stat-value">{{ $stats['totalDesignations'] ?? 0 }}</div>
            <div class="stat-sub">Job Titles</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card card-blue"> 
            <div class="stat-label">TOTAL SEATS</div>
            <div class="stat-value">{{ $stats['totalSeats'] ?? 0 }}</div>
            <div class="stat-sub">Total Capacity</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card card-red"> 
            <div class="stat-label">VACANT SEATS</div>
            <div class="stat-value">{{ $stats['totalVacant'] ?? 0 }}</div>
            <div class="stat-sub">Need Filling</div>
        </div>
    </div>
</div>

<!-- Cards Row 3 -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card card-green">
            <div class="stat-label">FILLED SEATS</div>
            <div class="stat-value">{{ $stats['totalFilled'] ?? 0 }}</div>
            <div class="stat-sub">Occupied</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card card-gold">
            <div class="stat-label">FILL RATE</div>
            <div class="stat-value">
                @php
                $totalSeats = $stats['totalSeats'] ?? 0;
                $totalFilled = $stats['totalFilled'] ?? 0;
                $fillRate = $totalSeats > 0 ? round(($totalFilled / $totalSeats) * 100) : 0;
                @endphp
                {{ $fillRate }}%
            </div>
            <div class="stat-sub">Seats Filled</div>
        </div>
    </div>
</div>
                                        <!-- Grid View -->
                                        <div class="dx-viewport demo-container">
                                            <div style="display: flex; justify-content: flex-start; margin-bottom: 15px;">
                                                <button id="exportExcelBtn">
                                                    <i class="fa fa-file-excel-o"></i> Export to Excel
                                                </button>
                                            </div>
                                            
                                            <div class="table-responsive p-0" id="gridContainer">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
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
                        
                        <script>
                            $(() => {
                                $('#gridContainer').dxDataGrid({
                                    dataSource: @json($jsonDecodepwddep),
                                    keyExpr: 'department_id',
                                    columnAutoWidth: true,
                                    showBorders: true,
                                    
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
                                            dataField: 'sr',
                                            caption: 'Sr No',
                                            allowFiltering: false,
                                            allowSorting: false,
                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';

                                                subdepartmentsHtml += `<tr style="border:" ><td style="padding:10px;">${options.data.sr}</td></tr>`;

                                                $(container).html(subdepartmentsHtml);
                                            },

                                        },
                                        {
                                            dataField: 'department_id',
                                            caption: 'Departments',
                                            allowFiltering: false,
                                            allowSorting: false,
                                            wordWrap: true,
                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';
                                                subdepartmentsHtml += `<tr style="border:" ><td style="padding:10px;">${options.data.department_id}</td></tr>`;

                                                $(container).html(subdepartmentsHtml);
                                            },

                                        },
                                        {
                                            dataField: 'subdepartments',
                                            caption: 'Attached Departments',
                                            wordWrap: true,
                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';
                                                options.value.forEach(sub => {
                                                    subdepartmentsHtml += `<tr style="border:" ><td style="padding:10px;">${sub.subdepartment_id}</td></tr>`;
                                                });
                                                $(container).html(subdepartmentsHtml);
                                            },
                                        },
                                        {
                                            dataField: 'subdepartments',
                                            caption: 'Name of Post',
                                            wordWrap: true,

                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';
                                                options.value.forEach(sub => {
                                                    subdepartmentsHtml += `<tr style="border:" ><td style="padding:10px;">${sub.postname}</td></tr>`;
                                                });
                                                $(container).html(subdepartmentsHtml);
                                            },
                                        },
                                        {
                                            dataField: 'subdepartments',
                                            caption: 'Basic Pay',
                                            wordWrap: true,


                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';
                                                options.value.forEach(sub => {
                                                    subdepartmentsHtml += `<tr style="border:" ><td style="padding:10px;">${sub.scale}</td></tr>`;
                                                });
                                                $(container).html(subdepartmentsHtml);
                                            },
                                        },
                                        {
                                            dataField: 'subdepartments',
                                            caption: 'Vacant Posts',
                                            wordWrap: true,


                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';
                                                options.value.forEach(sub => {
                                                    subdepartmentsHtml += `<tr style="border:" ><td style="padding:10px;">${sub.postvacant}</td></tr>`;
                                                });
                                                $(container).html(subdepartmentsHtml);
                                            },
                                        },
                                        {
                                            dataField: 'subdepartments',
                                            caption: 'Initial Recruitment',
                                            wordWrap: true,
                                            width: 140,

                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';
                                                options.value.forEach(sub => {
                                                    subdepartmentsHtml += `<tr style="border:" ><td style="padding:10px;">${sub.postrecruitment}</td></tr>`;
                                                });
                                                $(container).html(subdepartmentsHtml);
                                            },
                                        },
                                        {
                                            dataField: 'subdepartments',
                                            caption: 'Total',
                                            wordWrap: true,

                                            cellTemplate: function(container, options) {
                                                var subdepartmentsHtml = '';
                                                options.value.forEach(sub => {
                                                    var anchor = $('<a>')
                                                        .attr('href', '/director/pwdsjobqouta/' + options.data.department + '/' + sub.subdepart)
                                                        .text(sub.totalcount)
                                                        .css({
                                                            display: 'inline-block',
                                                            padding: '8px 12px',
                                                            background: '#146b45',
                                                            color: 'white',
                                                            textDecoration: 'none',
                                                            border: 'none',
                                                            borderRadius: '6px',
                                                            cursor: 'pointer',
                                                            fontWeight: 'bold'
                                                        });

                                                    subdepartmentsHtml += `<tr>
                                                            <td style="padding: 10px; "></td>
                                                            <td>${anchor.prop('outerHTML')}</td>
                                                        </tr>`;
                                                });
                                                $(container).html(subdepartmentsHtml);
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


                                $('#exportExcelBtn').on('click', function() {
                                    const data = @json($jsonDecodepwddep);
                                    
                                    // Create workbook & sheet
                                    const workbook = new ExcelJS.Workbook();
                                    const worksheet = workbook.addWorksheet('3% Quota Reports');

                                    worksheet.columns = [
                                        { header: 'Sr No', key: 'sr', width: 10 },
                                        { header: 'Departments', key: 'department', width: 30 },
                                        { header: 'Attached Departments', key: 'subdepartments', width: 30 },
                                        { header: 'Name of Post', key: 'postname', width: 30 },
                                        { header: 'Basic Pay', key: 'scale', width: 15 },
                                        { header: 'Vacant Posts', key: 'postvacant', width: 15 },
                                        { header: 'Initial Recruitment', key: 'postrecruitment', width: 20 },
                                        { header: 'Total', key: 'totalcount', width: 15 }
                                    ];

                                    worksheet.getRow(1).font = { bold: true, color: { argb: 'FFFFFFFF' } };
                                    worksheet.getRow(1).fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF2D3748' } };

                                    data.forEach(record => {
                                        if (record.subdepartments && record.subdepartments.length > 0) {
                                            record.subdepartments.forEach(sub => {
                                                worksheet.addRow({
                                                    sr: record.sr,
                                                    department: record.department_id,
                                                    subdepartments: sub.subdepartment_id,
                                                    postname: sub.postname,
                                                    scale: sub.scale,
                                                    postvacant: sub.postvacant,
                                                    postrecruitment: sub.postrecruitment,
                                                    totalcount: sub.totalcount
                                                });
                                            });
                                        }
                                    });

                                    // Generate and download file
                                    workbook.xlsx.writeBuffer().then(function(buffer) {
                                        saveAs(new Blob([buffer], { type: "application/octet-stream" }), "3_Percent_Quota_Reports.xlsx");
                                    });
                                });
                            });
                        </script>

                        @endsection
                    </div>

                </div>
            </div>
        </div>
    </x-app-layout>