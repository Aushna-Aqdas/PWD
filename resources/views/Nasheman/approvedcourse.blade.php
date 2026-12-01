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

                        <title>PWDs Approved for Courses</title>
                        <meta charset="UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="preconnect" href="https://fonts.googleapis.com">
                        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
                        <link rel="stylesheet" href="/css/style1.css">
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />

                        <!-- Google tag (gtag.js) -->
                        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                        <script>
                            window.dataLayer = window.dataLayer || [];
                            function gtag() { dataLayer.push(arguments); }
                            gtag('js', new Date());
                            gtag('config', 'G-MEJMNHHFKH');
                        </script>

                        <style>
                            /* KDP design system (light, corporate, green + gold). Scoped under .kdp. */
                            .kdp {
                                --surface: #fff; --surface-2: #f6f8fa; --surface-3: #eceff3;
                                --ink: #0d1b2a; --ink-2: #35475a; --muted: #5f6f80;
                                --line: #e2e6eb;
                                --brand: #146b45; --brand-deep: #0b3d2a; --brand-hover: #0f5536; --brand-soft: #e4f3ea; --brand-ink: #0f5536; --brand-glow: #1f9a62;
                                --accent: #f2b705;
                                --ok: #0f6a2f; --ok-bg: #dff3e5;
                                --s1: 4px; --s2: 8px; --s3: 12px; --s4: 16px; --s5: 24px; --s6: 32px;
                                --r1: 8px; --r2: 12px; --r3: 18px; --r4: 24px; --rp: 999px;
                                --sh1: 0 1px 2px #0d1b2a0a, 0 4px 16px #0d1b2a0a;
                                font: 15px/1.5 'Inter', 'Segoe UI', system-ui, -apple-system, Roboto, Arial, sans-serif;
                                color: var(--ink);
                                -webkit-font-smoothing: antialiased;
                                padding: var(--s4);
                                border-radius: var(--r4);
                                background: var(--surface);
                                background-image: radial-gradient(900px 320px at 8% -10%, #d9eee1 0, transparent 60%);
                            }
                            .kdp *, .kdp *::before, .kdp *::after { box-sizing: border-box; }
                            .kdp h1, .kdp h2, .kdp h3, .kdp p { margin: 0; }
                            .kdp a { text-decoration: none; }
                            .kdp :focus-visible { outline: 3px solid #0b57d0; outline-offset: 2px; border-radius: 6px; }

                            /* page heading */
                            .kdp .pagehead { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: var(--s3) var(--s5); margin: var(--s2) 0 var(--s5); }
                            .kdp .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 11.5px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--brand-ink); margin-bottom: 6px; }
                            .kdp .eyebrow::before { content: ''; width: 18px; height: 3px; border-radius: 2px; background: var(--accent); }
                            .kdp .pagehead h1 { font-size: 30px; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
                            .kdp .hint { display: block; margin-top: 6px; font-size: 13px; color: var(--muted); }
                            .kdp .count { display: flex; flex-direction: column; align-items: flex-end; padding: 10px 18px; border-radius: var(--r2); background: var(--brand-soft); color: var(--brand-ink); }
                            .kdp .count b { font-size: 26px; font-weight: 900; letter-spacing: -.03em; line-height: 1; font-variant-numeric: tabular-nums; }
                            .kdp .count small { font-size: 12px; font-weight: 700; }

                            /* card holding the grid */
                            .kdp .card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--r3); padding: var(--s4); box-shadow: var(--sh1); }
                            .kdp #gridContainer { width: 100%; }

                            /* action cell */
                            .kdp .btn-form { display: inline-flex; align-items: center; gap: 8px; min-height: 32px; padding: 4px 16px; border-radius: var(--r1); background: linear-gradient(135deg, var(--brand-glow), var(--brand)); color: #fff; font-size: 13px; font-weight: 700; transition: background .15s; }
                            .kdp .btn-form:hover { background: var(--brand-hover); color: #fff; }
                            .kdp .badge-cert { display: inline-flex; align-items: center; gap: 6px; min-height: 28px; padding: 3px 14px; border-radius: var(--rp); background: var(--ok-bg); color: var(--ok); font-size: 13px; font-weight: 800; }

                            /* DevExtreme grid, toned to the same system */
                            .kdp .dx-widget, .kdp .dx-datagrid { font-family: inherit; color: var(--ink); }
                            .kdp .dx-datagrid { border-radius: var(--r2); }
                            .kdp .dx-datagrid-borders > .dx-datagrid-headers,
                            .kdp .dx-datagrid-borders > .dx-datagrid-rowsview,
                            .kdp .dx-datagrid-borders > .dx-datagrid-pager { border-color: var(--line); }
                            .kdp .dx-datagrid-headers { background: var(--surface-2); color: var(--ink-2); font-weight: 700; }
                            .kdp .dx-datagrid-headers .dx-header-row > td { border-bottom: 1px solid var(--line); vertical-align: middle; }
                            .kdp .dx-datagrid-rowsview .dx-row > td { border-color: var(--line); vertical-align: middle; padding-top: 10px; padding-bottom: 10px; }
                            .kdp .dx-datagrid-rowsview .dx-row.dx-row-alt > td { background: #f8fbf9; }
                            .kdp .dx-datagrid-rowsview .dx-row.dx-state-hover > td { background: var(--brand-soft) !important; }
                            .kdp .dx-datagrid .col-no { color: var(--muted); font-weight: 700; background: var(--surface-2); }
                            .kdp .dx-datagrid-search-panel { margin: 0 0 var(--s3); }
                            .kdp .dx-datagrid-search-panel.dx-texteditor { border-radius: var(--r2); border-color: var(--line); }
                            .kdp .dx-datagrid-header-panel { padding-bottom: var(--s2); }
                            .kdp .dx-pager { padding-top: var(--s3); }
                            .kdp .dx-pager .dx-page.dx-selection { background: var(--brand); color: #fff; border-radius: 6px; }
                            .kdp .dx-pager .dx-page-size.dx-selection { background: var(--brand); color: #fff; border-radius: 6px; }
                            .kdp .dx-datagrid .dx-header-filter { color: var(--muted); }
                            .kdp .dx-datagrid .dx-header-filter-empty:hover { color: var(--brand); }

                            @media (max-width: 600px) {
                                .kdp { padding: var(--s3); border-radius: var(--r3); }
                                .kdp .pagehead h1 { font-size: 24px; }
                                .kdp .card { padding: var(--s2); }
                            }
                        </style>

                        @php $total = collect($data)->count(); @endphp

                        <div class="kdp">

                            <div class="pagehead">
                                <div>
                                    <span class="eyebrow">SDC (PWD)</span>
                                    <h1>PWDs Approved for Courses</h1>
                                    <span class="hint">Search, filter or reorder columns. Open FORM to continue an active trainee.</span>
                                </div>
                                <div class="count" role="status">
                                    <b>{{ number_format($total) }}</b>
                                    <small>approved trainees</small>
                                </div>
                            </div>

                            <div class="card">
                                <div class="dx-viewport">
                                    <div id="gridContainer"></div>
                                </div>
                            </div>
                        </div>

                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

                        <script>
                            const dataGrid = $('#gridContainer').dxDataGrid({
                                dataSource: @json($data),
                                paging: { pageSize: 10 },
                                pager: {
                                    showPageSizeSelector: true,
                                    allowedPageSizes: [10, 25, 50, 100],
                                    showInfo: true
                                },
                                remoteOperations: false,
                                searchPanel: { visible: true, highlightCaseSensitive: true, placeholder: 'Search trainees' },
                                groupPanel: { visible: false },
                                grouping: { autoExpandAll: false },
                                headerFilter: { visible: true, allowSearch: true, showRelevantValues: true },
                                allowColumnReordering: true,
                                rowAlternationEnabled: true,
                                hoverStateEnabled: true,
                                showBorders: true,
                                wordWrapEnabled: true,
                                noDataText: 'No approved trainees yet.',

                                columns: [
                                    {
                                        caption: '#',
                                        alignment: 'center',
                                        width: 60,
                                        allowFiltering: false,
                                        cssClass: 'col-no',
                                        cellTemplate: function(container, options) {
                                            const g = options.component;
                                            $('<div>').text(g.pageIndex() * g.pageSize() + options.rowIndex + 1).appendTo(container);
                                        }
                                    },
                                    {
                                        caption: 'Trainee',
                                        alignment: 'center',
                                        width: 160,
                                        calculateCellValue: function(d) {
                                            return ((d.firstname || '') + ' ' + (d.lastname || '')).trim();
                                        }
                                    },
                                    { dataField: 'district', caption: 'District', alignment: 'center', width: 160 },
                                    {
                                        caption: 'Marital status / gender',
                                        alignment: 'center',
                                        width: 190,
                                        calculateCellValue: function(d) {
                                            return (d.maritalstatus || '') + ' / ' + (d.gender || '');
                                        }
                                    },
                                    { dataField: 'dob', caption: 'Date of Birth', alignment: 'center', width: 150 },
                                    { dataField: 'typeofd', caption: 'Type of Disability', alignment: 'center', width: 190 },
                                    { dataField: 'phone', caption: 'Phone Number', dataType: 'string', alignment: 'center', allowGrouping: false, width: 160 },
                                    { dataField: 'cnic', caption: 'CNIC', alignment: 'center', width: 170 },
                                    { dataField: 'district_id', caption: 'Course District', alignment: 'center', width: 170 },
                                    { dataField: 'center_id', caption: 'Course Center', alignment: 'center', width: 200 },
                                    { dataField: 'course_id', caption: 'Course', alignment: 'center', width: 200 },
                                    { dataField: 'qualification_id', caption: 'Qualification', alignment: 'center', width: 170 },
                                    { dataField: 'duration', caption: 'Course Duration', alignment: 'center', width: 150 },
                                    { dataField: 'residence', caption: 'Residential', alignment: 'center', width: 140 },
                                    {
                                        caption: 'Actions',
                                        alignment: 'center',
                                        width: 150,
                                        allowFiltering: false,
                                        allowHeaderFiltering: false,
                                        cellTemplate: function(container, options) {
                                            const d = options.data;
                                            if (d.statustrainee === 'Active') {
                                                $('<a>')
                                                    .attr({ href: '/snasheman/create/' + d.nashemans_id, target: '_blank', rel: 'noopener' })
                                                    .addClass('btn-form')
                                                    .html('<i class="fa fa-pencil-square-o" aria-hidden="true"></i> FORM')
                                                    .appendTo(container);
                                            } else {
                                                $('<span>')
                                                    .addClass('badge-cert')
                                                    .html('<i class="fa fa-certificate" aria-hidden="true"></i> Certified')
                                                    .appendTo(container);
                                            }
                                        }
                                    }
                                ]
                            }).dxDataGrid('instance');
                        </script>

                    @endsection
                </div>
            </div>
        </div>
</x-app-layout>