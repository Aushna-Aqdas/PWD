<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SED Report – SWD Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg:#f4f6f9; --white:#fff; --border:#e2e6ea; --border-dark:#cbd0d8;
            --text:#1a202c; --text-sub:#4a5568; --text-muted:#718096;
            --header-bg:#1e2d3d; --header-fg:#fff;
            --accent:#16a34a; --accent-light:#f0fdf4; --accent-rule:#bbf7d0;
            --school-bg:#f0fdf4; --school-fg:#14532d;
            --ff:'Inter',system-ui,sans-serif; --mono:'JetBrains Mono',monospace;
        }
        html { font-size: 14px; }
        body { background:var(--bg); font-family:var(--ff); color:var(--text); min-height:100vh; padding-bottom:48px; }

        /* TOP NAV */
        .topnav {
            background:#1a3c5e; padding:0 clamp(16px,3vw,40px); height:56px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:100; box-shadow:0 1px 4px rgba(0,0,0,.06);
        }
        .topnav-left { display:flex; align-items:center; gap:14px; }
        .btn-back {
            display:inline-flex; align-items:center; gap:6px; padding:6px 14px;
            background:var(--header-bg); color:#fff; border:none; border-radius:6px;
            font-size:.78rem; font-weight:600; text-decoration:none; transition:background .15s;
        }
        .btn-back:hover { background:#2d3f52; }
        .nav-breadcrumb { font-size:.8rem; color:#cbd5e0; display:flex; align-items:center; gap:5px; }
        .nav-breadcrumb .curr { color:#fff; font-weight:600; }
        .topnav-right { font-size:.7rem; color:#cbd5e0; font-family:var(--mono); }

        /* PAGE */
        .page { max-width:1400px; margin:0 auto; padding:28px clamp(16px,3vw,40px); }
        .page-heading { text-align:center; margin-bottom:26px; }
        .heading-badge {
            display:inline-flex; align-items:center; gap:10px; background:var(--white);
            border:1.5px solid var(--border-dark); border-radius:8px; padding:13px 32px;
            box-shadow:0 1px 4px rgba(0,0,0,.06);
        }
        .heading-badge i { color:var(--accent); font-size:18px; }
        .heading-badge span { font-size:2rem; font-weight:700; letter-spacing:.02em; }

        /* STATS */
        .stats-row { display:flex; justify-content:center; gap:14px; margin-bottom:26px; flex-wrap:wrap; }
        .stat-card {
            background:var(--white); border:1px solid var(--border); border-radius:8px;
            padding:18px 32px; text-align:center; min-width:140px; box-shadow:0 1px 3px rgba(0,0,0,.05);
        }
        .stat-num { font-size:2rem; font-weight:700; line-height:1; margin-bottom:6px; }
        .stat-num.green{color:#16a34a} .stat-num.blue{color:#1a56db}
        .stat-num.amber{color:#b45309} .stat-num.teal{color:#0891b2}
        .stat-lbl { font-size:.63rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--text-muted); font-family:var(--mono); }

        /* TOOLBAR */
        .toolbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:12px; gap:12px; flex-wrap:wrap; }
        .search-form { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
        .search-box { position:relative; }
        .search-box i { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:12px; pointer-events:none; }
        .search-box input {
            padding:8px 14px 8px 34px; border:1px solid var(--border-dark); border-radius:6px;
            font-size:.82rem; font-family:var(--ff); background:var(--white); outline:none; width:300px;
        }
        .search-box input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(22,163,74,.12); }
        .btn {
            display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border:none; border-radius:6px;
            font-size:.76rem; font-weight:600; cursor:pointer; font-family:var(--ff); text-decoration:none; transition:background .15s;
        }
        .btn-green { background:#16a34a; color:#fff; } .btn-green:hover { background:#15803d; }
        .btn-dark  { background:var(--header-bg); color:#fff; } .btn-dark:hover { background:#2d3f52; }
        .btn-light { background:var(--white); color:var(--text-sub); border:1px solid var(--border-dark); } .btn-light:hover { background:var(--bg); }
        .toolbar-right { display:flex; align-items:center; gap:10px; }
        .showing-text { font-size:.76rem; font-weight:600; color:var(--text-sub); font-family:var(--mono); }

        /* TABLE */
        .table-wrap { background:var(--white); border:1px solid var(--border); border-radius:10px; overflow-x:auto; box-shadow:0 1px 4px rgba(0,0,0,.06); }
        table { width:100%; border-collapse:collapse; }
        thead th {
            background:var(--header-bg); color:var(--header-fg); font-size:.66rem; font-weight:700;
            letter-spacing:.08em; text-transform:uppercase; padding:13px 12px; text-align:left;
            white-space:nowrap; font-family:var(--mono);
        }
        thead th:first-child { padding-left:20px; width:46px; text-align:center; }
        .school-row td {
            background:var(--school-bg); border-top:1px solid var(--border); border-bottom:1px solid var(--accent-rule);
            padding:9px 12px 9px 20px; font-size:.7rem; font-weight:700; color:var(--school-fg);
            letter-spacing:.08em; text-transform:uppercase; font-family:var(--mono);
        }
        .school-row td i { color:var(--accent); margin-right:6px; font-size:11px; }
        .school-count {
            display:inline-block; margin-left:8px; background:#dcfce7; color:var(--accent);
            border-radius:10px; padding:1px 9px; font-size:.63rem; font-weight:700;
        }
        tbody tr.data-row { border-bottom:1px solid var(--border); }
        tbody tr.data-row:hover { background:#f7faf8; }
        tbody tr.data-row td { padding:11px 12px; font-size:.81rem; color:var(--text-sub); vertical-align:middle; }
        tbody tr.data-row td:first-child { text-align:center; padding-left:20px; color:var(--text-muted); font-size:.73rem; font-weight:700; font-family:var(--mono); }
        .cell-name { font-weight:600; color:var(--text); white-space:nowrap; }
        .cell-mono { font-family:var(--mono); font-size:.75rem; color:var(--text-sub); white-space:nowrap; }
        .empty-row td { text-align:center; padding:48px 20px; color:var(--text-muted); font-size:.88rem; }

        /* PAGER */
        .pager { display:flex; justify-content:center; gap:10px; margin-top:16px; }
        .pager .disabled { opacity:.45; pointer-events:none; }

        .page-foot { display:flex; align-items:center; justify-content:space-between; margin-top:14px; flex-wrap:wrap; gap:8px; }
        .foot-text { font-size:.71rem; color:var(--text-muted); font-family:var(--mono); }
        .foot-seal { font-size:.67rem; color:var(--text-muted); border:1px solid var(--border-dark); border-radius:4px; padding:4px 10px; background:var(--white); font-family:var(--mono); }

        @media (max-width:620px) {
            .search-box input { width:100%; }
            .toolbar { flex-direction:column; align-items:stretch; }
        }
        @media print {
            .topnav, .toolbar, .pager { display:none !important; }
            body { background:#fff; }
            .table-wrap { box-shadow:none; border:1px solid #ccc; }
        }
    </style>
</head>
<body>

<!-- TOP NAV -->
<nav class="topnav">
    <div class="topnav-left">
        <a class="btn-back" href="{{ route('sed.verifier.dashboard') }}">
            <i class="fa fa-arrow-left"></i> Back
        </a>
        <div class="nav-breadcrumb">
            <span>Dashboard</span>
            <span>/</span>
            <span class="curr">SED Report</span>
        </div>
    </div>
    <div class="topnav-right">SWD Portal &nbsp;·&nbsp; Government of Punjab</div>
</nav>

<div class="page">

    <!-- HEADING -->
    <div class="page-heading">
        <div class="heading-badge">
            <i class="fa fa-bar-chart"></i>
            <span>SED — STATS REPORT</span>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num green">{{ number_format($total) }}</div>
            <div class="stat-lbl">Total SED Records</div>
        </div>
        <div class="stat-card">
            <div class="stat-num teal">{{ number_format($institutes) }}</div>
            <div class="stat-lbl">Institutes</div>
        </div>
        <div class="stat-card">
            <div class="stat-num amber">{{ number_format($noSchool) }}</div>
            <div class="stat-lbl">Without School</div>
        </div>
        <div class="stat-card">
            <div class="stat-num blue">{{ $records->count() }}</div>
            <div class="stat-lbl">On This Page</div>
        </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
        <form method="GET" action="{{ route('reports.sed') }}" class="search-form">
            <div class="search-box">
                <i class="fa fa-search"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search name / CNIC / school / phone…" />
            </div>
            <button class="btn btn-green"><i class="fa fa-search"></i> Search</button>
            @if(request('search'))
                <a href="{{ route('reports.sed') }}" class="btn btn-light"><i class="fa fa-times"></i> Reset</a>
            @endif
        </form>

        <div class="toolbar-right">
            <span class="showing-text">
                Showing: {{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }}
            </span>
            <button class="btn btn-light" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
            <a href="{{ route('reports.sed.export', request()->only('search')) }}" class="btn btn-dark">
                <i class="fa fa-file-excel-o"></i> Download Excel
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>CNIC</th>
                    <th>Father/Spouse</th>
                    <th>Phone</th>
                    <th>School</th>
                    <th>District</th>
                    <th>Tehsil</th>
                </tr>
            </thead>
            <tbody>
                @php $serial = $records->firstItem() ?? 1; @endphp

                @forelse ($records->groupBy(fn ($r) => $r->school_name ?? 'N/A') as $school => $rows)
                    <tr class="school-row">
                        <td colspan="9">
                            <i class="fa fa-university"></i>{{ $school }}
                            <span class="school-count">{{ $rows->count() }} RECORD{{ $rows->count() > 1 ? 'S' : '' }}</span>
                        </td>
                    </tr>

                    @foreach ($rows as $row)
                        <tr class="data-row">
                            <td>{{ $serial++ }}</td>
                            <td><span class="cell-name">{{ $row->firstname }}</span></td>
                            <td><span class="cell-name">{{ $row->lastname }}</span></td>
                            <td><span class="cell-mono">{{ $row->cnic }}</span></td>
                            <td>{{ $row->father_spouse_name ?? '-' }}</td>
                            <td><span class="cell-mono">{{ $row->phone_no ?? '-' }}</span></td>
                            <td>{{ $row->school_name ?? '-' }}</td>
                            <td>{{ $row->district ?? '-' }}</td>
                            <td>{{ $row->tehsil ?? '-' }}</td>
                        </tr>
                    @endforeach
                @empty
                    <tr class="empty-row">
                        <td colspan="9">
                            <i class="fa fa-inbox" style="font-size:28px;color:#cbd5e0;display:block;margin-bottom:10px;"></i>
                            No records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGER -->
    <div class="pager">
        <a href="{{ $records->previousPageUrl() ?? '#' }}"
           class="btn btn-light {{ $records->onFirstPage() ? 'disabled' : '' }}">
            <i class="fa fa-chevron-left"></i> Previous
        </a>
        <span class="btn btn-light" style="pointer-events:none;">Page {{ $records->currentPage() }}</span>
        <a href="{{ $records->nextPageUrl() ?? '#' }}"
           class="btn btn-light {{ $records->hasMorePages() ? '' : 'disabled' }}">
            Next <i class="fa fa-chevron-right"></i>
        </a>
    </div>

    <!-- FOOTER -->
    <div class="page-foot">
        <span class="foot-text">Total: {{ number_format($total) }} &nbsp;·&nbsp; Grouped by institute (per page) &nbsp;·&nbsp; sed = 2</span>
        <span class="foot-seal"><i class="fa fa-lock"></i>&nbsp; Official Use Only</span>
    </div>

</div>
</body>
</html>