@extends('layouts.app')
@section('content')
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>In Himmat Card</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, sans-serif; background: #c9d6f7; color: #222; }

        /* Top bar */
        .topbar {
            background: #0f3f66; color: #fff; height: 85px; padding: 0 100px;
            display: flex; align-items: center; justify-content: space-between;
            font-weight: 600; font-size: 17px;
        }
        .avatar {
            width: 38px; height: 38px; border-radius: 50%; background: #fff; color: #7b8cff;
            display: grid; place-items: center; font-size: 14px;
        }

        /* Main card */
        .wrap {
            max-width: 1560px; margin: 24px auto; background: #e9edfc;
            border: 1px solid #222; border-radius: 16px; padding: 36px 30px 30px;
        }
        .btn-back {
            background: #343a40; color: #fff; border: 0; border-radius: 6px;
            padding: 11px 18px; font-weight: 600; cursor: pointer; font-size: 14px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        }

        .title-box {
            width: 900px; max-width: 100%; margin: 4px auto 22px; text-align: center;
            background: #f4f4f4; border: 1px solid #333; border-radius: 6px;
            padding: 14px; font-size: 20px; font-weight: 800; text-transform: uppercase;
            box-shadow: 0 2px 4px rgba(0,0,0,.25);
        }
        .title-box i { color: #2c7be5; margin-right: 8px; }

        /* Stat cards */
        .stats { display: flex; justify-content: center; gap: 14px; margin-bottom: 28px; flex-wrap: wrap; }
        .stat {
            background: #fff; width: 172px; text-align: center; border-radius: 8px;
            padding: 16px 10px; box-shadow: 0 2px 6px rgba(0,0,0,.18);
        }
        .stat b { display: block; font-size: 26px; }
        .stat span { font-size: 12px; text-transform: uppercase; color: #444; }
        .c-orange { color: #e67e22; } .c-blue { color: #3498db; } .c-purple { color: #8e44ad; }

        /* Toolbar */
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; gap: 12px; flex-wrap: wrap; }
        .toolbar input {
            border: 0; background: #fff; padding: 6px 8px; font-size: 17px; width: 260px;
            outline: none; border-radius: 3px;
        }
        .toolbar .right { display: flex; align-items: center; gap: 14px; font-weight: 600; font-size: 15px; }
        .btn-excel {
            background: #1e7e34; color: #fff; border: 0; border-radius: 6px;
            padding: 11px 18px; font-weight: 600; cursor: pointer; font-size: 14px;
        }
        .btn-excel:hover { background: #196b2c; }

        /* Table */
        .table-scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; font-size: 14px; }
        thead th {
            background: #343a40; color: #fff; padding: 14px 12px; text-align: left;
            font-weight: 700; white-space: nowrap; position: sticky; top: 0;
        }
        tbody td { padding: 11px 12px; border-bottom: 1px solid #e3e6f0; }
        tbody tr.data:hover { background: #f4f7ff; }
        tr.group td {
            background: #dfe4f6; font-weight: 800; text-transform: uppercase;
            color: #1f2d5a; padding: 10px 12px; letter-spacing: .3px;
        }
        tr.group td small { font-weight: 600; opacity: .7; margin-left: 8px; text-transform: uppercase; }
        tr.group i { color: #2c7be5; margin-right: 8px; }
        .mono { font-family: Consolas, monospace; white-space: nowrap; }
        .muted { color: #adb5bd; }
        .empty { text-align: center; padding: 30px; color: #777; }
    </style>
</head>
<body>
@php
    $list      = collect($rows);
    $total     = $list->count();
    $grouped   = $list->groupBy('district');
    $districts = $grouped->keys()->filter(fn($d) => $d && $d !== 'N/A')->count();
    $schools   = $list->pluck('school')->filter(fn($v) => $v && $v !== 'N/A')->unique()->count();
    $dash      = fn($v) => ($v === null || $v === '' || $v === '—') ? '<span class="muted">—</span>' : e($v);
@endphp

{{-- Top bar (agar aapka layout hai to isay hata kar @extends use karein) --}}


<div class="wrap">

    <a href="{{ url()->previous() }}" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back</a>

    <div class="title-box">
        <i class="fa-solid fa-id-card"></i> SPED — In Himmat Card
    </div>

    <div class="stats">
        <div class="stat"><b class="c-orange">{{ number_format($total) }}</b><span>Total Students</span></div>
        <div class="stat"><b class="c-blue">{{ number_format($districts) }}</b><span>Districts</span></div>
        <div class="stat"><b class="c-purple">{{ number_format($schools) }}</b><span>Schools</span></div>
    </div>

    <div class="toolbar">
        <input type="text" id="searchBox" placeholder="Search name / CNIC / dist">
        <div class="right">
            <span>Showing: <span id="showCount">{{ number_format($total) }}</span> records</span>
            <button class="btn-excel" id="btnExcel"><i class="fa-solid fa-file-excel"></i> Download Excel</button>
        </div>
    </div>

    <div class="table-scroll">
        <table id="hcTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Father / Spouse</th>
                    <th>CNIC</th>
                    <th>Phone</th>
                    <th>School</th>
                    <th>District</th>
                    <th>Tehsil</th>
                </tr>
            </thead>
            <tbody>
                @php $n = 0; @endphp
                @forelse($grouped as $district => $items)
                    <tr class="group" data-district="{{ $district }}">
                        <td colspan="8">
                            <i class="fa-solid fa-location-dot"></i>{{ $district }}
                            <small>({{ $items->count() }} records)</small>
                        </td>
                    </tr>
                    @foreach($items as $r)
                        @php $n++; @endphp
                        <tr class="data">
                            <td>{{ $n }}</td>
                            <td><b>{{ $r->name }}</b></td>
                            <td>{!! $dash($r->father_spouse_name) !!}</td>
                            <td class="mono">{!! $dash($r->cnic) !!}</td>
                            <td class="mono">{!! $dash($r->phone) !!}</td>
                            <td>{{ $r->school }}</td>
                            <td>{{ $r->district }}</td>
                            <td>{{ $r->tehsil }}</td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="8" class="empty">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    const searchBox = document.getElementById('searchBox');
    const showCount = document.getElementById('showCount');
    const dataRows  = [...document.querySelectorAll('#hcTable tbody tr.data')];

    // Search: rows filter + empty district headers hide
    searchBox.addEventListener('input', () => {
        const q = searchBox.value.trim().toLowerCase();
        let visible = 0;
        let lastGroup = null, groupHasRow = false;

        document.querySelectorAll('#hcTable tbody tr').forEach(tr => {
            if (tr.classList.contains('group')) {
                if (lastGroup) lastGroup.style.display = groupHasRow ? '' : 'none';
                lastGroup = tr; groupHasRow = false;
            } else if (tr.classList.contains('data')) {
                const show = tr.innerText.toLowerCase().includes(q);
                tr.style.display = show ? '' : 'none';
                if (show) { visible++; groupHasRow = true; }
            }
        });
        if (lastGroup) lastGroup.style.display = groupHasRow ? '' : 'none';
        showCount.textContent = visible.toLocaleString();
    });

    // Excel: only visible data rows
    document.getElementById('btnExcel').addEventListener('click', () => {
        const head = ['#', 'Student Name', 'Father / Spouse', 'CNIC', 'Phone', 'School', 'District', 'Tehsil'];
        const body = dataRows
            .filter(tr => tr.style.display !== 'none')
            .map(tr => [...tr.children].map(td => td.innerText.trim()));
        const ws = XLSX.utils.aoa_to_sheet([head, ...body]);
        ws['!cols'] = [6, 26, 26, 18, 15, 36, 18, 18].map(w => ({ wch: w }));
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'In Himmat Card');
        XLSX.writeFile(wb, 'in_himmat_card.xlsx');
    });
</script>
</body>
</html>
@endsection