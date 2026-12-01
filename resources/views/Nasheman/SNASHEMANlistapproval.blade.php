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

                        <title>PWDs for Courses Status</title>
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
                                --line: #e2e6eb; --line-strong: #7c8898;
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
                            .kdp button { font: inherit; cursor: pointer; }
                            .kdp :focus-visible { outline: 3px solid #0b57d0; outline-offset: 2px; border-radius: 6px; }

                            /* page heading */
                            .kdp .pagehead { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: var(--s3) var(--s5); margin: var(--s2) 0 var(--s5); }
                            .kdp .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 11.5px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--brand-ink); margin-bottom: 6px; }
                            .kdp .eyebrow::before { content: ''; width: 18px; height: 3px; border-radius: 2px; background: var(--accent); }
                            .kdp .pagehead h1 { font-size: 30px; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
                            .kdp .hint { display: block; margin-top: 6px; font-size: 13px; color: var(--muted); }
                            .kdp .counts { display: flex; gap: var(--s3); }
                            .kdp .count { display: flex; flex-direction: column; align-items: flex-end; padding: 10px 18px; border-radius: var(--r2); background: var(--brand-soft); color: var(--brand-ink); }
                            .kdp .count b { font-size: 26px; font-weight: 900; letter-spacing: -.03em; line-height: 1; font-variant-numeric: tabular-nums; }
                            .kdp .count small { font-size: 12px; font-weight: 700; }

                            /* card holding the grid */
                            .kdp .card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--r3); padding: var(--s4); box-shadow: var(--sh1); }
                            .kdp #gridContainer { width: 100%; }

                            /* option groups inside cells (residence + status) */
                            .kdp .opts { display: grid; gap: 2px; justify-items: start; margin: 0 auto; width: fit-content; text-align: left; }
                            .kdp .opt { display: inline-flex; align-items: center; gap: 8px; min-height: 28px; padding: 2px 10px 2px 6px; border-radius: var(--r1); font-size: 13.5px; font-weight: 600; color: var(--ink-2); cursor: pointer; }
                            .kdp .opt:hover { background: var(--brand-soft); }
                            .kdp .opt input { width: 16px; height: 16px; margin: 0; accent-color: var(--brand); cursor: pointer; }
                            .kdp .opt:has(input:checked) { color: var(--brand-ink); font-weight: 800; }
                            .kdp .cell-status { display: grid; gap: var(--s2); justify-items: center; }
                            .kdp .btn-save { display: inline-flex; align-items: center; gap: 8px; min-height: 32px; padding: 4px 18px; border: 0; border-radius: var(--r1); background: linear-gradient(135deg, var(--brand-glow), var(--brand)); color: #fff; font-size: 13px; font-weight: 700; transition: background .15s; }
                            .kdp .btn-save:hover { background: var(--brand-hover); }
                            .kdp .btn-save:disabled { opacity: .55; cursor: not-allowed; }

                            /* feedback toast (replaces browser alerts) */
                            .kdp-toast { position: fixed; left: 50%; bottom: 24px; transform: translateX(-50%); z-index: 9999; max-width: min(520px, 92vw); padding: 12px 20px; border-radius: 12px; background: #0d1b2a; color: #fff; font: 600 14px/1.4 'Inter', system-ui, sans-serif; box-shadow: 0 12px 40px #0d1b2a40; }
                            .kdp-toast.ok { background: #0f5536; }
                            .kdp-toast.bad { background: #a32027; }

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
                            .kdp .dx-datagrid .col-no { color: var(--muted); font-weight: 700; background: var(--surface-2); }
                            .kdp .dx-datagrid-search-panel { margin: 0 0 var(--s3); }
                            .kdp .dx-datagrid-search-panel.dx-texteditor { border-radius: var(--r2); border-color: var(--line); }
                            .kdp .dx-datagrid-header-panel { padding-bottom: var(--s2); }
                            .kdp .dx-pager { padding-top: var(--s3); }
                            .kdp .dx-pager .dx-page.dx-selection,
                            .kdp .dx-pager .dx-page-size.dx-selection { background: var(--brand); color: #fff; border-radius: 6px; }
                            .kdp .dx-datagrid .dx-header-filter { color: var(--muted); }
                            .kdp .dx-datagrid .dx-header-filter-empty:hover { color: var(--brand); }

                            @media (max-width: 600px) {
                                .kdp { padding: var(--s3); border-radius: var(--r3); }
                                .kdp .pagehead h1 { font-size: 24px; }
                                .kdp .card { padding: var(--s2); }
                            }
                        </style>

                        @php
                            $rowsAll = collect($data);
                            $total = $rowsAll->count();
                            $activeCount = $rowsAll->filter(fn ($r) => data_get($r, 'statustrainee') === 'Active')->count();
                        @endphp

                        <div class="kdp">

                            <div class="pagehead">
                                <div>
                                    <span class="eyebrow">SDC (PWD)</span>
                                    <h1>PWDs for Courses Status</h1>
                                    <span class="hint">Set each trainee's residence and status, then press Submit to save the status.</span>
                                </div>
                                <div class="counts" role="status">
                                    <div class="count"><b>{{ number_format($total) }}</b><small>trainees</small></div>
                                    <div class="count"><b>{{ number_format($activeCount) }}</b><small>active</small></div>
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
                            /* small feedback message instead of alert() */
                            let toastTimer;
                            function toast(msg, kind) {
                                $('.kdp-toast').remove();
                                clearTimeout(toastTimer);
                                $('<div class="kdp-toast" role="status" aria-live="polite">')
                                    .addClass(kind || '')
                                    .text(msg)
                                    .appendTo(document.body);
                                toastTimer = setTimeout(() => $('.kdp-toast').fadeOut(200, function() { $(this).remove(); }), 2800);
                            }

                            const csrf = '{{ csrf_token() }}';

                            function refreshGrid() {
                                $('#gridContainer').dxDataGrid('instance').refresh();
                            }

                            /* save residence for one trainee */
                            function updateResidence(id, type) {
                                if (!type) return;
                                $.ajax({
                                    url: '/snasheman/update-residence/' + id,
                                    type: 'POST',
                                    data: { _token: csrf, residence: type },
                                    success: function() {
                                        toast('Residence updated.', 'ok');
                                        refreshGrid();
                                    },
                                    error: function(xhr) {
                                        console.log(xhr.responseText);
                                        toast('Residence update failed. Please try again.', 'bad');
                                    }
                                });
                            }

                            /* on wide screens keep the key columns pinned; on small screens just scroll */
                            const wide = window.matchMedia('(min-width: 1100px)').matches;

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
                                noDataText: 'No trainees found.',
                                scrolling: { showScrollbar: 'always' },
                                columnFixing: { enabled: true },
                                columnChooser: { enabled: true, mode: 'select' },

                                columns: [
                                    {
                                        caption: '#',
                                        fixed: wide,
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
                                        fixed: wide,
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
                                    { dataField: 'residence', caption: 'Residential', alignment: 'center', width: 140, visible: false },

                                    /* Residential type: pick one, saved straight away */
                                    {
                                        caption: 'Residential Type',
                                        alignment: 'center',
                                        width: 170,
                                        allowFiltering: false,
                                        allowHeaderFiltering: false,
                                        cellTemplate: function(container, options) {
                                            const d = options.data;
                                            const current = (d.residence || '').toLowerCase();
                                            const group = $('<div class="opts" role="radiogroup" aria-label="Residential type">');

                                            [['Day Scholar', 'day scholar'], ['Border', 'border']].forEach(function(o) {
                                                const input = $('<input type="radio">')
                                                    .attr('name', 'res_' + d.nashemans_id)
                                                    .val(o[0])
                                                    .prop('checked', current === o[1])
                                                    .on('change', function() { updateResidence(d.nashemans_id, o[0]); });
                                                $('<label class="opt">').append(input).append($('<span>').text(o[0])).appendTo(group);
                                            });
                                            group.appendTo(container);
                                        }
                                    },

                                    /* Trainee status: choose, then Submit */
                                    {
                                        caption: 'Trainee Status / Submit',
                                        fixed: wide,
                                        fixedPosition: 'right',
                                        alignment: 'center',
                                        width: 210,
                                        allowFiltering: false,
                                        allowHeaderFiltering: false,
                                        cellTemplate: function(container, options) {
                                            const d = options.data;
                                            const wrap = $('<div class="cell-status">');
                                            const group = $('<div class="opts" role="radiogroup" aria-label="Trainee status">');

                                            ['Active', 'Left', 'Discharge', 'Died'].forEach(function(status) {
                                                const input = $('<input type="radio">')
                                                    .attr('name', 'status_' + d.nashemans_id)
                                                    .val(status)
                                                    .prop('checked', d.statustrainee === status);
                                                $('<label class="opt">').append(input).append($('<span>').text(status)).appendTo(group);
                                            });

                                            const submitBtn = $('<button type="button" class="btn-save"><i class="fa fa-check" aria-hidden="true"></i> Submit</button>');
                                            submitBtn.on('click', function() {
                                                const selected = $('input[name="status_' + d.nashemans_id + '"]:checked').val();

                                                if (!selected) {
                                                    toast('Choose a status first.', 'bad');
                                                    return;
                                                }
                                                if (d.statustrainee === selected) {
                                                    toast('No changes to save.');
                                                    return;
                                                }

                                                submitBtn.prop('disabled', true);
                                                $.ajax({
                                                    url: '/snasheman/update-status/' + d.nashemans_id,
                                                    type: 'POST',
                                                    data: { _token: csrf, status: selected },
                                                    success: function() {
                                                        toast('Status updated.', 'ok');
                                                        refreshGrid();
                                                        if (selected === 'Active') {
                                                            setTimeout(function() { window.location.href = '/snasheman/approved'; }, 700);
                                                        }
                                                    },
                                                    error: function() {
                                                        submitBtn.prop('disabled', false);
                                                        toast('Failed to update status. Please try again.', 'bad');
                                                    }
                                                });
                                            });

                                            wrap.append(group).append(submitBtn).appendTo(container);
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
