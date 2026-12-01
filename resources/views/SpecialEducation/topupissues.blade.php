@extends('layouts.app')

@section('content')
@php
    $type     = $type ?? null;
    $students = $students ?? null;
    $isAll    = empty($type);
    $grand    = collect($stats)->sum('total');
    $colors   = ['T1' => '#0d6efd', 'T2' => '#1e7e34'];
    $color    = $colors[strtoupper($type ?? '')] ?? '#c0392b';
@endphp

<style>
    .vsd-page-bg { background:#c8d4f9; min-height:100vh; padding:20px 10px; }
    .vsd-container {
        border:1px solid #000; box-shadow:0 0 8px rgba(0,0,0,.4); border-radius:10px;
        background:#ffffffa0; padding:30px 25px; max-width:1300px; margin:0 auto 20px auto;
    }
    .vsd-heading {
        border:1px solid #000; background:#f5f5f5; padding:11px 20px; border-radius:8px;
        font-weight:800; text-align:center; font-size:17px; box-shadow:0 3px 8px rgba(0,0,0,.25);
        text-transform:uppercase; max-width:750px; margin:0 auto 6px auto;
    }
    .vsd-sub { text-align:center; font-size:12.5px; color:#555; margin-bottom:20px; }
    .back-btn {
        display:inline-flex; align-items:center; gap:6px; background:#343a40; color:#fff; border:none;
        border-radius:6px; padding:7px 16px; font-size:13px; font-weight:600; text-decoration:none; margin-bottom:18px;
    }
    .back-btn:hover { background:#23272b; color:#fff; text-decoration:none; }

    .vsd-tabs { display:flex; gap:8px; justify-content:center; margin-bottom:22px; flex-wrap:wrap; }
    .vsd-tab {
        padding:8px 26px; border-radius:20px; border:1px solid #343a40; background:#fff; color:#343a40;
        font-size:13px; font-weight:700; text-decoration:none; box-shadow:0 2px 5px rgba(0,0,0,.12);
    }
    .vsd-tab:hover { background:#eaf2ff; color:#343a40; text-decoration:none; }
    .vsd-tab.active { background:#343a40; color:#fff; }

    .vsd-summary { display:flex; flex-wrap:wrap; gap:14px; justify-content:center; margin-bottom:22px; }
    .vsd-sum-card {
        background:#fff; border:1px solid #ddd; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,.12);
        padding:14px 30px; text-align:center; min-width:190px;
    }
    .vsd-sum-card .tag { display:inline-block; padding:3px 12px; border-radius:12px; color:#fff; font-size:11px; font-weight:700; margin-bottom:6px; }
    .vsd-sum-card .val { font-size:32px; font-weight:800; line-height:1.1; }
    .vsd-sum-card .lbl { font-size:11px; font-weight:600; text-transform:uppercase; color:#666; margin-top:4px; }
    .vsd-sum-card .since { font-size:12px; color:#444; margin-top:8px; padding-top:8px; border-top:1px solid #eee; }

    .vsd-toolbar { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:12px; }
    .vsd-toolbar-right { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .vsd-showing { font-size:13px; font-weight:700; color:#333; white-space:nowrap; }
    .vsd-input {
        display:block; width:300px; max-width:100%; padding:7px 10px; font-size:13px; color:#222; background:#fff;
        border:1px solid #aab; border-radius:6px; outline:none; box-sizing:border-box;
    }
    .vsd-input:focus { border-color:#3498db; box-shadow:0 0 0 2px rgba(52,152,219,.25); }
    .download-btn {
        display:inline-flex; align-items:center; gap:6px; background:#1e7e34; color:#fff; border:none;
        border-radius:6px; padding:7px 16px; font-size:13px; font-weight:600; cursor:pointer; white-space:nowrap;
    }
    .download-btn:hover { background:#17652b; }
    .download-btn:disabled { opacity:.6; cursor:not-allowed; }

    .vsd-table-wrap { overflow-x:auto; border-radius:6px; }
    .vsd-table { width:100%; border-collapse:collapse; font-size:12.5px; }
    .vsd-table thead th { background:#343a40; color:#fff; padding:9px 10px; text-align:center; white-space:nowrap; position:sticky; top:0; z-index:2; }
    .vsd-table tbody td { padding:7px 10px; border:1px solid #e3e3e3; vertical-align:middle; }
    .vsd-table tbody tr:nth-child(even) { background:#f9f9f9; }
    .vsd-table tbody tr:hover { background:#eaf2ff; }
    .vsd-badge { display:inline-block; padding:3px 10px; border-radius:12px; color:#fff; font-size:11px; font-weight:700; white-space:nowrap; }

    @media (max-width:768px) {
        .vsd-container { padding:15px 8px; }
        .vsd-heading { font-size:14px; }
        .vsd-toolbar { flex-direction:column; align-items:flex-start; }
        .vsd-input { width:100%; }
        .vsd-toolbar-right { width:100%; justify-content:space-between; }
    }
</style>

<div class="vsd-page-bg">
<div class="container-fluid">
<div class="vsd-container">

    <a href="javascript:history.back()" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>

    <div class="vsd-heading">
        <i class="fas fa-exclamation-triangle" style="color:{{ $color }}; margin-right:6px;"></i>
        Top-up Issues {{ $isAll ? '' : '— ' . strtoupper($type) }}
    </div>

    {{-- Tabs --}}
    <div class="vsd-tabs">
        <a href="{{ route('hcbop.stats') }}" class="vsd-tab {{ $isAll ? 'active' : '' }}">All</a>
        <a href="{{ route('hcbop.stats.type', 't1') }}" class="vsd-tab {{ $type === 't1' ? 'active' : '' }}">T1</a>
        <a href="{{ route('hcbop.stats.type', 't2') }}" class="vsd-tab {{ $type === 't2' ? 'active' : '' }}">T2</a>
    </div>

    {{-- Summary --}}
    <div class="vsd-summary">
        @foreach ($stats as $stat)
            <div class="vsd-sum-card">
                <span class="tag" style="background:{{ $colors[$stat['type']] ?? '#6c757d' }};">{{ $stat['type'] }}</span>
                <div class="val" style="color:#c0392b;">{{ number_format($stat['total']) }}</div>
                <div class="lbl">Failed Students</div>
            </div>
        @endforeach

        @if ($isAll)
            <div class="vsd-sum-card" style="background:#343a40; border-color:#343a40;">
                <span class="tag" style="background:#fff; color:#343a40;">TOTAL</span>
                <div class="val" style="color:#fff;">{{ number_format($grand) }}</div>
                <div class="lbl" style="color:#ccc;">T1 + T2</div>
            </div>
        @endif
    </div>

    @if ($isAll)
        <p style="text-align:center; color:#555; font-size:13px;">
            Students ki list dekhne ke liye upar <strong>T1</strong> ya <strong>T2</strong> par click karein.
        </p>
    @else
        {{-- Toolbar --}}
        <div class="vsd-toolbar">
            <input type="text" id="vsdSearch" class="vsd-input" placeholder="Search name / CNIC / phone / school / district...">
            <div class="vsd-toolbar-right">
                <span class="vsd-showing">Showing: <span id="vsdShowing">{{ number_format($students->count()) }}</span> records</span>
                <button type="button" id="vsdExportBtn" class="download-btn">
                    <i class="fas fa-file-excel"></i> Download Excel
                </button>
            </div>
        </div>

        {{-- Students table --}}
        <div class="vsd-table-wrap">
            <table class="vsd-table" id="vsdTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>CNIC</th>
                        <th>Phone</th>
                        <th>School</th>
                        <th>District</th>
                        <th>Tehsil</th>
                        <th>Response Message</th>
                        <th>Failed Date</th>
                    </tr>
                </thead>
                <tbody id="vsdTbody">
                    @forelse ($students as $row)
                        @php $fullName = trim(($row->firstname ?? '') . ' ' . ($row->lastname ?? '')); @endphp
                        <tr data-search="{{ strtolower($fullName.' '.$row->cnic.' '.$row->phone.' '.$row->school_name.' '.$row->district.' '.$row->tehsil.' '.$row->cr) }}">
                            <td style="text-align:center;" class="row-serial">{{ $loop->iteration }}</td>
                            <td>{{ $fullName ?: '—' }}</td>
                            <td style="white-space:nowrap;">{{ $row->cnic ?: '—' }}</td>
                            <td style="white-space:nowrap;">{{ $row->phone ?: '—' }}</td>
                            <td>{{ $row->school_name ?: '—' }}</td>
                            <td>{{ $row->district ?: '—' }}</td>
                            <td>{{ $row->tehsil ?: '—' }}</td>
                            <td>
                                <span class="vsd-badge" style="background:#c0392b; white-space:normal;">{{ $row->cr ?: $row->responseCode }}</span>
                            </td>
                            <td style="text-align:center; white-space:nowrap;">{{ $row->failed_at }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" style="text-align:center; color:#777; padding:20px;">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

</div>
</div>
</div>

@if (!$isAll)
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('vsdSearch');
    var showingSpan = document.getElementById('vsdShowing');
    var dataRows    = document.querySelectorAll('#vsdTbody tr[data-search]');
    var exportBtn   = document.getElementById('vsdExportBtn');

    // Search
    searchInput.addEventListener('input', function () {
        var q = this.value.toLowerCase().trim(), visible = 0;
        dataRows.forEach(function (row) {
            var match = !q || row.getAttribute('data-search').indexOf(q) !== -1;
            row.style.display = match ? '' : 'none';
            if (match) { row.querySelector('.row-serial').textContent = ++visible; }
        });
        showingSpan.textContent = new Intl.NumberFormat().format(visible);
    });

    // Excel
    exportBtn.addEventListener('click', function () {
        var data = [['#','Student Name','CNIC','Phone','School','District','Tehsil','Response Message','Failed Date']];
        var n = 1;
        dataRows.forEach(function (row) {
            if (row.style.display === 'none') return;
            var c = row.querySelectorAll('td');
            data.push([n++, c[1].innerText.trim(), c[2].innerText.trim(), c[3].innerText.trim(),
                       c[4].innerText.trim(), c[5].innerText.trim(), c[6].innerText.trim(),
                       c[7].innerText.trim(), c[8].innerText.trim()]);
        });
        if (data.length === 1) { alert('No records to export.'); return; }

        var wb = XLSX.utils.book_new();
        var ws = XLSX.utils.aoa_to_sheet(data);
        ws['!cols'] = [{wch:5},{wch:28},{wch:18},{wch:15},{wch:32},{wch:18},{wch:18},{wch:40},{wch:20}];
        XLSX.utils.book_append_sheet(wb, ws, 'Failed {{ strtoupper($type) }}');

        var d = new Date();
        var ds = d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
        XLSX.writeFile(wb, 'Topup_Issues_{{ strtoupper($type) }}_' + ds + '.xlsx');
    });
});
</script>
@endif
@endsection