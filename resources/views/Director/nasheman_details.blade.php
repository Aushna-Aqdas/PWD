<?php
header('X-Frame-Options: ALLOW-FROM https://swbm-mis.punjab.gov.pk/');
header("Content-Security-Policy: frame-ancestors 'self' https://swbm-mis.punjab.gov.pk/;");
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('') }}</h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')

                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">

                    <style>
                        .ndd {
                            --navy: #1a2b4b;
                            --ink: #1a2332;
                            --muted: #6b7a8c;
                            --line: #d8dee8;
                            --bg: #f3f5f8;
                            --card: #fff;
                            font: 14px/1.45 'Source Sans 3', 'Segoe UI', sans-serif;
                            color: var(--ink);
                            background: var(--bg);
                            padding: 18px;
                            border-radius: 12px;
                        }
                        .ndd * { box-sizing: border-box; }
                        .ndd-banner {
                            background: var(--navy);
                            color: #fff;
                            border-radius: 8px;
                            padding: 18px 22px;
                            margin-bottom: 16px;
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            flex-wrap: wrap;
                            gap: 12px;
                        }
                        .ndd-banner h1 { margin: 0; font-size: 22px; font-weight: 800; }
                        .ndd-banner p { margin: 4px 0 0; font-size: 12.5px; color: #c9d4e6; font-weight: 600; }
                        .ndd-actions { display: flex; gap: 8px; flex-wrap: wrap; }
                        .ndd-btn {
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            padding: 8px 14px;
                            border-radius: 6px;
                            font-size: 13px;
                            font-weight: 700;
                            text-decoration: none;
                            cursor: pointer;
                            border: 1px solid #ffffff44;
                            background: #ffffff1f;
                            color: #fff;
                        }
                        .ndd-btn:hover { background: #fff; color: var(--navy); text-decoration: none; }
                        .ndd-btn-green { background: #1e8e3e; border-color: #1e8e3e; }
                        .ndd-btn-green:hover { background: #166f30; color: #fff; }
                        .ndd-toolbar {
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            flex-wrap: wrap;
                            gap: 10px;
                            margin-bottom: 12px;
                        }
                        .ndd-badge {
                            background: #dce8f6;
                            color: var(--navy);
                            padding: 6px 12px;
                            border-radius: 6px;
                            font-weight: 700;
                            font-size: 13px;
                        }
                        .ndd-search {
                            padding: 8px 12px;
                            border: 1px solid var(--line);
                            border-radius: 6px;
                            min-width: 260px;
                            font-size: 13.5px;
                            background: #fff;
                        }
                        .ndd-tw {
                            overflow-x: auto;
                            border: 1px solid var(--line);
                            border-radius: 8px;
                            background: #fff;
                        }
                        .ndd-table {
                            width: 100%;
                            border-collapse: collapse;
                            font-size: 13px;
                        }
                        .ndd-table th, .ndd-table td {
                            border-bottom: 1px solid var(--line);
                            padding: 10px 10px;
                            text-align: left;
                            vertical-align: middle;
                        }
                        .ndd-table thead th {
                            background: var(--navy);
                            color: #fff;
                            font-weight: 700;
                            font-size: 12px;
                            white-space: nowrap;
                            border-bottom: 0;
                        }
                        .ndd-table tbody tr:nth-child(even) td { background: #f7f9fc; }
                        .ndd-pill {
                            display: inline-block;
                            padding: 2px 8px;
                            border-radius: 12px;
                            font-size: 11.5px;
                            font-weight: 700;
                            background: #eef2f7;
                            color: var(--navy);
                            white-space: nowrap;
                        }
                        .ndd-pill.ok { background: #e6f4ea; color: #137333; }
                        .ndd-pill.warn { background: #fef7e0; color: #b06000; }
                    </style>

                    <div class="ndd">
                        <section class="ndd-banner">
                            <div>
                                <h1>{{ $title }}</h1>
                                <p>{{ $subtitle }} &bull; Reporting Period: {{ $periodLabel }}</p>
                            </div>
                            <div class="ndd-actions">
                                @if($records->count() > 0)
                                <button type="button" class="ndd-btn ndd-btn-green" onclick="exportTableToCSV()">
                                    <i class="fa fa-download"></i> Export CSV
                                </button>
                                @endif
                                <a href="{{ route('nasheman') }}" class="ndd-btn">
                                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                                </a>
                            </div>
                        </section>

                        <div class="ndd-toolbar">
                            <span class="ndd-badge">
                                Total Records: <span id="visibleCount">{{ number_format($records->count()) }}</span>
                            </span>
                            <input type="text" id="tableSearch" class="ndd-search" placeholder="Search by Name, CNIC, Institute, Course...">
                        </div>

                        <div class="ndd-tw">
                            <table class="ndd-table" id="detailsTable">
                                <thead>
                                    <tr>
                                        <th>Sr.</th>
                                        <th>Name</th>
                                        <th>CNIC</th>
                                        <th>Gender</th>
                                        <th>Institute</th>
                                        <th>Division</th>
                                        <th>District</th>
                                        <th>Course</th>
                                        <th>Disability Type</th>
                                        <th>Residence</th>
                                        <th>Approval</th>
                                        <th>Status</th>
                                        <th>Reg. Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($records as $idx => $row)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td style="font-weight:600">{{ $row->trainee_name }}</td>
                                        <td style="font-variant-numeric:tabular-nums">{{ $row->cnic }}</td>
                                        <td>{{ $row->gender }}</td>
                                        <td>{{ $row->institute }}</td>
                                        <td>{{ $row->division }}</td>
                                        <td>{{ $row->district }}</td>
                                        <td>{{ $row->course_name }}</td>
                                        <td>{{ $row->disability_type }}</td>
                                        <td><span class="ndd-pill">{{ $row->residence_label }}</span></td>
                                        <td><span class="ndd-pill {{ $row->approval === 'Accepted' ? 'ok' : 'warn' }}">{{ $row->approval }}</span></td>
                                        <td>{{ $row->statustrainee }}</td>
                                        <td style="white-space:nowrap">{{ $row->registrationdate ?: '—' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="13" style="text-align:center;padding:28px;color:#6b7a8c;font-weight:600;">
                                            No records found for this filter in the current database.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <script>
                        (function () {
                            const input = document.getElementById('tableSearch');
                            const tbody = document.querySelector('#detailsTable tbody');
                            const countEl = document.getElementById('visibleCount');
                            if (input && tbody) {
                                input.addEventListener('input', function () {
                                    const q = this.value.trim().toLowerCase();
                                    let visible = 0;
                                    tbody.querySelectorAll('tr').forEach(function (tr) {
                                        if (tr.querySelector('td[colspan]')) return;
                                        const match = !q || tr.innerText.toLowerCase().includes(q);
                                        tr.style.display = match ? '' : 'none';
                                        if (match) visible++;
                                    });
                                    if (countEl) countEl.textContent = visible.toLocaleString();
                                });
                            }
                        })();

                        function exportTableToCSV() {
                            const table = document.getElementById('detailsTable');
                            if (!table) return;
                            const rows = [];
                            table.querySelectorAll('tr').forEach(function (tr) {
                                if (tr.style.display === 'none' || tr.querySelector('td[colspan]')) return;
                                const cols = [];
                                tr.querySelectorAll('th, td').forEach(function (cell) {
                                    let text = (cell.innerText || '').replace(/\r?\n|\r/g, ' ').trim();
                                    cols.push('"' + text.replace(/"/g, '""') + '"');
                                });
                                rows.push(cols.join(','));
                            });
                            const blob = new Blob([rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
                            const url = URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = 'nasheman_{{ preg_replace('/[^a-z0-9_]+/i', '_', $metric) }}.csv';
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            URL.revokeObjectURL(url);
                        }
                    </script>

                    @endsection
                </div>
            </div>
        </div>
</x-app-layout>
