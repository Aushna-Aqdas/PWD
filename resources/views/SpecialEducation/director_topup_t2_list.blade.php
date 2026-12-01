<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaction 2 Topup List – SWD Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" />

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg:           #f4f6f9;
            --white:        #ffffff;
            --border:       #e2e6ea;
            --border-dark:  #cbd0d8;
            --text:         #1a202c;
            --text-sub:     #4a5568;
            --text-muted:   #718096;
            --header-bg:    #1e2d3d;
            --header-fg:    #ffffff;
            --accent:       #0d9488;
            --accent-mid:   #14b8a6;
            --accent-light: #f0fdfa;
            --accent-rule:  #99f6e4;
            --school-bg:    #f0fdfa;
            --school-fg:    #115e59;
            --badge-self:   #1a56db;
            --badge-guard:  #b45309;
            --ff:           'Inter', system-ui, sans-serif;
            --mono:         'JetBrains Mono', monospace;
        }

        html { font-size: 14px; }

        body {
            background: var(--bg);
            font-family: var(--ff);
            color: var(--text);
            min-height: 100vh;
            padding-bottom: 48px;
        }

        /* ── TOP NAV ── */
        .topnav {
            background: #1a3c5e;
            border-bottom: 1px solid var(--border);
            padding: 0 clamp(16px,3vw,40px);
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .topnav-left { display: flex; align-items: center; gap: 14px; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px;
            background: var(--header-bg); color: #fff;
            border: none; border-radius: 6px;
            font-size: .78rem; font-weight: 600;
            cursor: pointer; font-family: var(--ff);
            text-decoration: none; transition: background .15s;
        }
        .btn-back:hover { background: #2d3f52; }
        .nav-breadcrumb {
            font-size: .8rem; color: #cbd5e1;
            display: flex; align-items: center; gap: 5px;
        }
        .nav-breadcrumb .sep   { color: #64748b; }
        .nav-breadcrumb .curr  { color: #ffffff; font-weight: 600; }
        .topnav-right {
            font-size: .7rem; color: #94a3b8;
            font-family: var(--mono);
        }

        /* ── PAGE ── */
        .page {
            max-width: 1400px;
            margin: 0 auto;
            padding: 28px clamp(16px,3vw,40px);
        }

        /* ── PAGE HEADING ── */
        .page-heading {
            text-align: center;
            margin-bottom: 26px;
        }
        .heading-badge {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--white);
            border: 1.5px solid var(--border-dark);
            border-radius: 8px;
            padding: 13px 32px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .heading-badge i { color: var(--accent-mid); font-size: 18px; }
        .heading-badge span {
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: .06em;
            color: var(--text);
            text-transform: uppercase;
        }

        /* ── STATS ROW ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }
        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
            border-top: 3px solid var(--border-dark);
        }
        .stat-card:nth-child(1) { border-top-color: var(--accent); }
        .stat-card:nth-child(2) { border-top-color: #2563eb; }
        .stat-card:nth-child(3) { border-top-color: #d97706; }
        .stat-card:nth-child(4) { border-top-color: #0891b2; }

        .stat-num {
            font-size: 1.6rem;
            font-weight: 800;
            font-family: var(--mono);
            line-height: 1.1;
        }
        .stat-num.teal  { color: var(--accent); }
        .stat-num.blue  { color: #2563eb; }
        .stat-num.amber { color: #d97706; }
        .stat-num.cyan  { color: #0891b2; }

        .stat-lbl {
            font-size: .68rem;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        /* ── TOOLBAR ── */
        .toolbar {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }
        .search-box { position: relative; min-width: 260px; }
        .search-box i {
            position: absolute; left: 11px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted); font-size: 12px;
        }
        .search-box input {
            width: 100%;
            padding: 7px 12px 7px 32px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: .8rem;
            font-family: var(--ff);
            color: var(--text);
            outline: none;
            transition: border .15s;
        }
        .search-box input:focus { border-color: var(--accent); }

        .filter-pills { display: flex; gap: 6px; }
        .filter-pill {
            padding: 5px 13px;
            border-radius: 20px;
            border: 1px solid var(--border);
            background: var(--white);
            font-size: .73rem;
            font-weight: 600;
            color: var(--text-sub);
            cursor: pointer;
            transition: all .15s;
            font-family: var(--ff);
        }
        .filter-pill:hover { border-color: var(--border-dark); }
        .filter-pill.active { background: var(--header-bg); color: #fff; border-color: var(--header-bg); }
        .filter-pill.active-amber { background: #d97706; color: #fff; border-color: #d97706; }

        .toolbar-right { display: flex; align-items: center; gap: 8px; }
        .showing-text { font-size: .73rem; color: var(--text-muted); font-family: var(--mono); }
        .btn-export {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px;
            background: #0d9488; color: #fff;
            border: none; border-radius: 6px;
            font-size: .78rem; font-weight: 600;
            cursor: pointer; font-family: var(--ff);
            transition: background .15s;
        }
        .btn-export:hover { background: #0f766e; }
        .btn-print {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 13px;
            background: var(--white); color: var(--text-sub);
            border: 1px solid var(--border); border-radius: 6px;
            font-size: .78rem; font-weight: 600;
            cursor: pointer; font-family: var(--ff);
            transition: background .15s;
        }
        .btn-print:hover { background: var(--bg); }

        /* ── TABLE ── */
        .table-wrap {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        table { width: 100%; border-collapse: collapse; }

        thead th {
            background: var(--header-bg);
            color: var(--header-fg);
            font-size: .66rem; font-weight: 700;
            letter-spacing: .08em; text-transform: uppercase;
            padding: 13px 12px;
            text-align: left; white-space: nowrap;
            font-family: var(--mono);
        }
        thead th:first-child { padding-left: 20px; width: 46px; text-align: center; }
        thead th:nth-child(9) { text-align: center; }

        /* School group row */
        .school-row td {
            background: var(--school-bg);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--accent-rule);
            padding: 9px 12px 9px 20px;
            font-size: .7rem; font-weight: 700;
            color: var(--school-fg);
            letter-spacing: .08em; text-transform: uppercase;
            font-family: var(--mono);
        }
        .school-row td i { color: var(--accent); margin-right: 6px; font-size: 11px; }
        .school-count {
            display: inline-block; margin-left: 8px;
            background: #ccfbf1; color: var(--accent);
            border-radius: 10px; padding: 1px 9px;
            font-size: .63rem; font-weight: 700;
            letter-spacing: .04em;
        }

        /* Data rows */
        tbody tr.data-row { border-bottom: 1px solid var(--border); transition: background .1s; }
        tbody tr.data-row:hover { background: #f0fdfa; }
        tbody tr.data-row td {
            padding: 11px 12px;
            font-size: .81rem; color: var(--text-sub);
            vertical-align: middle;
        }
        tbody tr.data-row td:first-child {
            text-align: center; padding-left: 20px;
            color: var(--text-muted); font-size: .73rem;
            font-weight: 700; font-family: var(--mono);
        }
        .cell-name { font-weight: 600; color: var(--text); white-space: nowrap; }
        .cell-mono { font-family: var(--mono); font-size: .75rem; color: var(--text-sub); white-space: nowrap; }

        /* Beneficiary badge */
        .badge-self {
            display: inline-flex; align-items: center; gap: 5px;
            background: #dbeafe; color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 20px; padding: 3px 11px;
            font-size: .68rem; font-weight: 700; white-space: nowrap;
        }
        .badge-guardian {
            display: inline-flex; align-items: center; gap: 5px;
            background: #fef3c7; color: #92400e;
            border: 1px solid #fde68a;
            border-radius: 20px; padding: 3px 11px;
            font-size: .68rem; font-weight: 700; white-space: nowrap;
        }

        /* Approved badge */
        .badge-approved {
            display: inline-flex; align-items: center; gap: 5px;
            background: #ccfbf1; color: #0f766e;
            border: 1px solid #99f6e4;
            border-radius: 20px; padding: 3px 12px;
            font-size: .68rem; font-weight: 700; white-space: nowrap;
            font-family: var(--mono);
        }
        .badge-approved .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #14b8a6; display: inline-block;
        }

        .date-cell {
            font-family: var(--mono); font-size: .73rem;
            color: var(--text-muted); white-space: nowrap;
        }

        .cnic-cell {
            font-family: var(--mono); font-size: .76rem;
            color: var(--text-sub); white-space: nowrap;
        }

        .empty-row td {
            text-align: center; padding: 48px 20px;
            color: var(--text-muted); font-size: .88rem;
        }

        .page-foot {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-top: 14px; flex-wrap: wrap; gap: 8px;
        }
        .foot-text { font-size: .71rem; color: var(--text-muted); font-family: var(--mono); }
        .foot-seal {
            font-size: .67rem; color: var(--text-muted);
            border: 1px solid var(--border-dark);
            border-radius: 4px; padding: 4px 10px;
            background: var(--white); font-family: var(--mono);
        }

        mark.hl { background: #fef08a; border-radius: 2px; }

        @media (max-width: 620px) {
            .search-box input { width: 100%; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .filter-pills { flex-wrap: wrap; }
        }
        @media print {
            .topnav, .toolbar .toolbar-right, .filter-pills { display: none !important; }
            body { background: #fff; }
            .table-wrap { box-shadow: none; border: 1px solid #ccc; }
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
            <span class="sep">/</span>
            <span class="curr">Transaction 2 Topup List</span>
        </div>
    </div>
    <div class="topnav-right">SWD Portal &nbsp;·&nbsp; Government of Punjab</div>
</nav>

<!-- PAGE -->
<div class="page">

    <!-- HEADING -->
    <div class="page-heading">
        <div class="heading-badge">
            <i class="fa fa-check-circle"></i>
            <span>DIRECTOR APPROVED — TRANSACTION 2 TOPUP LIST</span>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num teal">{{ $acceptedCount }}</div>
            <div class="stat-lbl">T2 Approved Accounts</div>
        </div>
        <div class="stat-card">
            <div class="stat-num blue">{{ $selfAccepted }}</div>
            <div class="stat-lbl">Self Beneficiaries</div>
        </div>
        <div class="stat-card">
            <div class="stat-num amber">{{ $guardianAccepted }}</div>
            <div class="stat-lbl">Guardian Beneficiaries</div>
        </div>
        <div class="stat-card">
            <div class="stat-num cyan">{{ $schoolAccepted }}</div>
            <div class="stat-lbl">Institutes</div>
        </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <div class="search-box">
                <i class="fa fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search name / CNIC / school / phone…" />
            </div>
            <div class="filter-pills">
                <button class="filter-pill active" id="fpAll"      onclick="applyFilter('all')">      <i class="fa fa-list"></i> All</button>
                <button class="filter-pill"        id="fpSelf"     onclick="applyFilter('self')">     <i class="fa fa-user"></i> Self</button>
                <button class="filter-pill"        id="fpGuardian" onclick="applyFilter('guardian')"> <i class="fa fa-shield"></i> Guardian</button>
            </div>
        </div>
        <div class="toolbar-right">
            <span class="showing-text" id="showingText">Showing: {{ $acceptedCount }} records</span>
            <button class="btn-print" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
            <button class="btn-export" id="exportBtn"><i class="fa fa-file-excel-o"></i> Export</button>
        </div>
    </div>

    <!-- TABLE -->
    @if($acceptedAccounts->isEmpty())
        <div class="table-wrap">
            <table><thead><tr>
                <th>#</th><th>Student Name</th><th>Student CNIC</th>
                <th>Account Holder</th><th>Holder CNIC</th><th>Phone</th>
                <th>Beneficiary</th><th>T2 Verified On</th><th>Status</th><th>School</th>
            </tr></thead>
            <tbody>
                <tr class="empty-row">
                    <td colspan="10">
                        <i class="fa fa-inbox" style="font-size:28px;color:#cbd5e0;display:block;margin-bottom:10px;"></i>
                        No Transaction 2 approved records found. Once the Director approves accounts for T2, they will appear here.
                    </td>
                </tr>
            </tbody>
            </table>
        </div>
    @else
        <div class="table-wrap">
            <table id="mainTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Student CNIC</th>
                        <th>Account Holder</th>
                        <th>Holder CNIC</th>
                        <th>Phone</th>
                        <th>Beneficiary</th>
                        <th>T2 Verified On</th>
                        <th style="text-align:center;">Status</th>
                        <th>School</th>
                    </tr>
                </thead>
                <tbody id="tableBody"></tbody>
            </table>
        </div>
    @endif

    <!-- PAGE FOOTER -->
    <div class="page-foot">
        <span class="foot-text" id="footText">
            Total T2 approved: {{ $acceptedCount }} &nbsp;·&nbsp; Grouped by institute &nbsp;·&nbsp; transactions2 IS NOT NULL
        </span>
        <span class="foot-seal"><i class="fa fa-lock"></i>&nbsp; Official Use Only</span>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    var rawData = @json($acceptedAccounts->values());

    var allData = rawData.map(function(item, idx) {
        return {
            idx:                 idx,
            student_firstname:   item.student_firstname   || '',
            student_lastname:    item.student_lastname    || '',
            student_cnic:        item.student_cnic        || 'N/A',
            account_holder_name: item.account_holder_name || 'N/A',
            account_holder_cnic: item.account_holder_cnic || 'N/A',
            phone:               item.phone               || 'N/A',
            beneficiary_status:  (item.beneficiary_status || 'self').toLowerCase(),
            transactions2:       item.transactions2       || '',
            school_name:         item.school              || 'N/A',
            pwdpinfos_id:        item.pwdpinfos_id        || null
        };
    });

    var currentFilter = 'all';

    function filtered() {
        if (currentFilter === 'self')     return allData.filter(function(r){ return r.beneficiary_status === 'self'; });
        if (currentFilter === 'guardian') return allData.filter(function(r){ return r.beneficiary_status === 'guardian'; });
        return allData;
    }

    function escHtml(s) {
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }
    function hl(text, q) {
        if (!q) return escHtml(text);
        var re = new RegExp('(' + q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&') + ')', 'gi');
        return escHtml(text).replace(re, '<mark class="hl">$1</mark>');
    }

    function render(data, q) {
        q = (q || '').trim();
        var ql = q.toLowerCase();

        var shown = ql ? data.filter(function(r) {
            var full = r.student_firstname + ' ' + r.student_lastname;
            return (full + r.student_cnic + r.account_holder_name + r.account_holder_cnic + r.phone + r.school_name).toLowerCase().includes(ql);
        }) : data;

        // Group by school
        var grouped = {};
        shown.forEach(function(r) {
            var key = r.school_name || 'N/A';
            if (!grouped[key]) grouped[key] = [];
            grouped[key].push(r);
        });
        var schools = Object.keys(grouped).sort();

        var html = '';
        var serial = 1;

        if (shown.length === 0) {
            html = '<tr class="empty-row"><td colspan="10"><i class="fa fa-search" style="font-size:24px;color:#cbd5e0;display:block;margin-bottom:10px;"></i>No matching records found.</td></tr>';
        } else {
            schools.forEach(function(school) {
                var rows = grouped[school];
                html += '<tr class="school-row"><td colspan="10">' +
                    '<i class="fa fa-university"></i>' +
                    hl(school, q) +
                    ' <span class="school-count">' + rows.length + ' RECORD' + (rows.length > 1 ? 'S' : '') + '</span>' +
                    '</td></tr>';

                rows.forEach(function(r) {
                    var fullName = (r.student_firstname + ' ' + r.student_lastname).trim();
                    var isSelf = r.beneficiary_status === 'self';
                    var benBadge = isSelf
                        ? '<span class="badge-self"><i class="fa fa-user"></i> Self</span>'
                        : '<span class="badge-guardian"><i class="fa fa-shield"></i> Guardian</span>';

                    html += '<tr class="data-row">' +
                        '<td>' + serial++ + '</td>' +
                        '<td><span class="cell-name">' + hl(fullName, q) + '</span></td>' +
                        '<td><span class="cnic-cell">' + hl(r.student_cnic, q) + '</span></td>' +
                        '<td>' + escHtml(r.account_holder_name) + '</td>' +
                        '<td><span class="cnic-cell">' + escHtml(r.account_holder_cnic) + '</span></td>' +
                        '<td><span class="cell-mono">' + hl(r.phone, q) + '</span></td>' +
                        '<td>' + benBadge + '</td>' +
                        '<td><span class="date-cell">' + (r.transactions2 ? '<i class="fa fa-calendar-check-o" style="margin-right:4px;color:#0d9488;"></i>' + escHtml(r.transactions2) : '—') + '</span></td>' +
                        '<td style="text-align:center;"><span class="badge-approved"><span class="dot"></span> T2 Approved</span></td>' +
                        '<td><span class="cell-mono">' + hl(r.school_name, q) + '</span></td>' +
                    '</tr>';
                });
            });
        }

        var tb = document.getElementById('tableBody');
        if (tb) tb.innerHTML = html;

        var total = shown.length;
        var st = document.getElementById('showingText');
        if (st) st.textContent = 'Showing: ' + total + ' record' + (total !== 1 ? 's' : '');
        var ft = document.getElementById('footText');
        if (ft) ft.textContent = 'Total T2 approved: ' + total + '  ·  Grouped by institute  ·  transactions2 IS NOT NULL';
    }

    render(allData, '');

    document.getElementById('searchInput').addEventListener('input', function() {
        render(filtered(), this.value);
    });

    function applyFilter(type) {
        currentFilter = type;
        ['fpAll','fpSelf','fpGuardian'].forEach(function(id) {
            document.getElementById(id).className = 'filter-pill';
        });
        var map = { all:'fpAll', self:'fpSelf', guardian:'fpGuardian' };
        if (type === 'guardian') document.getElementById('fpGuardian').classList.add('active-amber');
        else document.getElementById(map[type]).classList.add('active');
        render(filtered(), document.getElementById('searchInput').value);
    }

    document.getElementById('exportBtn').addEventListener('click', function() {
        var rows = [['#','Student Name','Student CNIC','Account Holder','Holder CNIC','Phone','Beneficiary','T2 Verified On','Status','School']];
        var data = filtered();
        var q = document.getElementById('searchInput').value.trim().toLowerCase();
        if (q) data = data.filter(function(r) {
            var full = r.student_firstname + ' ' + r.student_lastname;
            return (full + r.student_cnic + r.account_holder_name + r.account_holder_cnic + r.phone + r.school_name).toLowerCase().includes(q);
        });
        data.sort(function(a,b){ return a.school_name.localeCompare(b.school_name); });
        data.forEach(function(r, i) {
            var fullName = (r.student_firstname + ' ' + r.student_lastname).trim();
            rows.push([
                i+1, fullName, r.student_cnic,
                r.account_holder_name, r.account_holder_cnic,
                r.phone,
                r.beneficiary_status === 'self' ? 'Self' : 'Guardian',
                r.transactions2 || '',
                'T2 Approved',
                r.school_name
            ]);
        });
        var wb = XLSX.utils.book_new();
        var ws = XLSX.utils.aoa_to_sheet(rows);
        ws['!cols'] = [{wch:4},{wch:26},{wch:16},{wch:24},{wch:16},{wch:14},{wch:12},{wch:16},{wch:14},{wch:30}];
        XLSX.utils.book_append_sheet(wb, ws, 'T2 Topup List');
        var d = new Date();
        var ds = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
        XLSX.writeFile(wb, 'Transaction_2_Topup_List_' + ds + '.xlsx');
    });
</script>
</body>
</html>
