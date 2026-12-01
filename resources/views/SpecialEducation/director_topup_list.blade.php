<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Accepted Topup List – SWD Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" />

    <style>
        *, *::before, *::after {  margin: 0; padding: 0; }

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
            --accent:       #16a34a;
            --accent-mid:   #22c55e;
            --accent-light: #f0fdf4;
            --accent-rule:  #bbf7d0;
            --school-bg:    #f0fdf4;
            --school-fg:    #14532d;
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
            background: #1a3c5e;;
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
            font-size: .8rem; color: var(--text-muted);
            display: flex; align-items: center; gap: 5px;
        }
        .nav-breadcrumb .sep   { color: var(--border-dark); }
        .nav-breadcrumb .curr  { color: var(--text); font-weight: 600; }
        .topnav-right {
            font-size: .7rem; color: var(--text-muted);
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
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .heading-badge i { color: var(--accent); font-size: 18px; }
        .heading-badge span {
            font-size: 3rem; font-weight: 700;
            color: var(--text); letter-spacing: .02em;
        }

        /* ── STAT CARDS ── */
        .stats-row {
            display: flex; justify-content: center;
            gap: 14px; margin-bottom: 26px; flex-wrap: wrap;
        }
        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 18px 32px;
            text-align: center;
            min-width: 140px;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
            transition: box-shadow .15s;
        }
        .stat-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.09); }
        .stat-num {
            font-size: 2rem; font-weight: 700;
            line-height: 1; margin-bottom: 6px;
        }
        .stat-num.green  { color: #16a34a; }
        .stat-num.blue   { color: #1a56db; }
        .stat-num.amber  { color: #b45309; }
        .stat-num.teal   { color: #0891b2; }
        .stat-lbl {
            font-size: .63rem; font-weight: 700;
            letter-spacing: .1em; text-transform: uppercase;
            color: var(--text-muted); font-family: var(--mono);
        }

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-bottom: 12px; gap: 12px; flex-wrap: wrap;
        }
        .search-box { position: relative; }
        .search-box i {
            position: absolute; left: 11px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted); font-size: 12px; pointer-events: none;
        }
        .search-box input {
            padding: 8px 14px 8px 34px;
            border: 1px solid var(--border-dark);
            border-radius: 6px; font-size: .82rem;
            font-family: var(--ff); color: var(--text);
            background: var(--white); outline: none; width: 280px;
            transition: border-color .15s, box-shadow .15s;
        }
        .search-box input::placeholder { color: var(--text-muted); }
        .search-box input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(22,163,74,.12);
        }
        .filter-pills { display: flex; align-items: center; gap: 6px; }
        .filter-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 13px;
            border: 1px solid var(--border-dark);
            background: var(--white); border-radius: 4px;
            font-size: .72rem; font-weight: 600;
            color: var(--text-muted); cursor: pointer;
            font-family: var(--ff); transition: all .15s;
        }
        .filter-pill:hover  { border-color: var(--accent); color: var(--accent); }
        .filter-pill.active { background: var(--accent-light); color: var(--school-fg); border-color: var(--accent-rule); font-weight: 700; }
        .filter-pill.active-amber { background: #fef3c7; color: #92400e; border-color: #fde68a; font-weight: 700; }
        .toolbar-right { display: flex; align-items: center; gap: 10px; }
        .showing-text {
            font-size: .76rem; font-weight: 600;
            color: var(--text-sub); font-family: var(--mono);
        }
        .btn-export {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 16px; background: var(--header-bg);
            color: #fff; border: none; border-radius: 6px;
            font-size: .76rem; font-weight: 600;
            cursor: pointer; font-family: var(--ff);
            transition: background .15s;
        }
        .btn-export:hover { background: #2d3f52; }
        .btn-print {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px; background: var(--white);
            color: var(--text-sub);
            border: 1px solid var(--border-dark); border-radius: 6px;
            font-size: .76rem; font-weight: 600;
            cursor: pointer; font-family: var(--ff);
            transition: background .15s;
        }
        .btn-print:hover { background: var(--bg); }

        /* ── TABLE ── */
        .table-wrap {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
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
        thead th:last-child  { text-align: center; }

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
            background: #dcfce7; color: var(--accent);
            border-radius: 10px; padding: 1px 9px;
            font-size: .63rem; font-weight: 700;
            letter-spacing: .04em;
        }

        /* Data rows */
        tbody tr.data-row { border-bottom: 1px solid var(--border); transition: background .1s; }
        tbody tr.data-row:hover { background: #f7faf8; }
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
            background: #dcfce7; color: #15803d;
            border: 1px solid #bbf7d0;
            border-radius: 20px; padding: 3px 12px;
            font-size: .68rem; font-weight: 700; white-space: nowrap;
            font-family: var(--mono);
        }
        .badge-approved .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #22c55e; display: inline-block;
        }

        /* Date */
        .date-cell {
            font-family: var(--mono); font-size: .73rem;
            color: var(--text-muted); white-space: nowrap;
        }

        /* CNIC */
        .cnic-cell {
            font-family: var(--mono); font-size: .76rem;
            color: var(--text-sub); white-space: nowrap;
        }

        /* Empty */
        .empty-row td {
            text-align: center; padding: 48px 20px;
            color: var(--text-muted); font-size: .88rem;
        }

        /* ── PAGE FOOTER ── */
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

        /* Search highlight */
        mark.hl { background: #fef08a; border-radius: 2px; }

        /* ── BULK & TRANCHE CONTROLS ── */
        .bulk-bar {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            flex-wrap: wrap;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }
        .tranche-select {
            padding: 5px 10px;
            border-radius: 6px;
            border: 1px solid var(--border-dark);
            font-size: .78rem;
            font-weight: 700;
            background: #fff;
            color: var(--text);
            cursor: pointer;
            outline: none;
        }
        .tranche-select:focus { border-color: var(--accent); }
        .btn-row-approve {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 12px;
            background: #16a34a;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: .75rem;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s, transform .1s;
        }
        .btn-row-approve:hover { background: #15803d; transform: translateY(-1px); }
        .btn-row-approve:disabled { opacity: .5; cursor: not-allowed; }
        .btn-bulk-approve {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            background: #16a34a;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: .78rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
        }
        .btn-bulk-approve:hover:not(:disabled) { background: #15803d; }
        .btn-bulk-approve:disabled { opacity: .45; cursor: not-allowed; }
        .badge-t2-done {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #ccfbf1;
            color: #0f766e;
            border: 1px solid #99f6e4;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: .68rem;
            font-weight: 700;
            font-family: var(--mono);
        }
        .toast-msg {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            background: #1e293b;
            color: #fff;
            border-left: 4px solid #22c55e;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0,0,0,.25);
            font-size: .84rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideUp .25s ease-out;
        }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        @media (max-width: 900px) {
            thead th:nth-child(5), tbody td:nth-child(5),
            thead th:nth-child(9), tbody td:nth-child(9) { display: none; }
        }
        @media (max-width: 620px) {
            .search-box input { width: 100%; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .filter-pills { flex-wrap: wrap; }
            .bulk-bar { flex-direction: column; align-items: stretch; }
        }
        @media print {
            .topnav, .toolbar .toolbar-right, .filter-pills, .bulk-bar, th:nth-child(1), td:nth-child(1), th:nth-child(11), td:nth-child(11), th:nth-child(12), td:nth-child(12) { display: none !important; }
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
            <span class="curr">Approved Topup List</span>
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
            <span>DIRECTOR APPROVED — TOPUP LIST</span>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num green">{{ $acceptedCount }}</div>
            <div class="stat-lbl">Accepted Accounts</div>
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
            <div class="stat-num teal">{{ $schoolAccepted }}</div>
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

    <!-- BULK ACTION BAR -->
    <div class="bulk-bar">
        <div style="display:flex; align-items:center; gap:12px;">
            <label style="display:flex; align-items:center; gap:6px; font-weight:700; font-size:.8rem; cursor:pointer;">
                <input type="checkbox" id="checkAllTop" onchange="toggleSelectAll(this)" style="width:16px; height:16px; cursor:pointer;">
                <span>Select All Shown</span>
            </label>
            <span id="selectedCountBadge" style="background:#e0f2fe; color:#0369a1; border-radius:12px; padding:3px 12px; font-weight:700; font-size:.75rem; display:none;">0 Selected</span>
        </div>
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <span style="font-size:.78rem; font-weight:600; color:var(--text-sub);">Assign Tranche:</span>
            <select id="bulkTrancheSelect" class="tranche-select" onchange="onBulkTrancheChange()">
                <option value="t1" selected>T1 (Tranche 1)</option>
                <option value="t2">T2 (Transaction 2)</option>
                <option value="t3">T3 (Transaction 3)</option>
            </select>
            <button class="btn-bulk-approve" id="btnBulkApprove" onclick="bulkApprove()" disabled>
                <i class="fa fa-check-circle"></i> Approve Selected (T1)
            </button>
            <a href="{{ route('director.topup.t2.list') }}" target="_blank" style="display:inline-flex; align-items:center; gap:6px; padding:6px 14px; background:#0d9488; color:#fff; border:none; border-radius:6px; font-weight:600; font-size:.78rem; text-decoration:none;">
                <i class="fa fa-list"></i> View T2 List
            </a>
        </div>
    </div>

    <!-- TABLE -->
    @if($acceptedAccounts->isEmpty())
        <div class="table-wrap">
            <table><thead><tr>
                <th>#</th><th>Student Name</th><th>Student CNIC</th>
                <th>Account Holder</th><th>Holder CNIC</th><th>Phone</th>
                <th>Beneficiary</th><th>Verified On</th><th>Status</th>
                <th>Select Tranche</th><th>Action</th><th>School</th>
            </tr></thead>
            <tbody>
                <tr class="empty-row">
                    <td colspan="13">
                        <i class="fa fa-inbox" style="font-size:28px;color:#cbd5e0;display:block;margin-bottom:10px;"></i>
                        No approved records found. Once the Director verifies accounts, they will appear here.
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
                        <th style="width:36px; text-align:center;"><input type="checkbox" id="tableCheckAll" onchange="toggleSelectAll(this)" style="cursor:pointer;" /></th>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Student CNIC</th>
                        <th>Account Holder</th>
                        <th>Holder CNIC</th>
                        <th>Phone</th>
                        <th>Beneficiary</th>
                        <th>Verified On</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:center;">Select Tranche</th>
                        <th style="text-align:center;">Action</th>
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
            Total approved: {{ $acceptedCount }} &nbsp;·&nbsp; Grouped by institute &nbsp;·&nbsp; director_verification = 1
        </span>
        <span class="foot-seal"><i class="fa fa-lock"></i>&nbsp; Official Use Only</span>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    var rawData = @json($acceptedAccounts->values());
    var trancheApprovalMap = @json($trancheApprovalMap ?? []);
    // Admin final T1–T3 — pehle se admin_approved wale approved hi dikhte hain.
    var trancheOptions = ['t1', 't2', 't3'];

    var allData = rawData.map(function(item, idx) {
        var approvalStages = trancheApprovalMap[String(item.pwdpinfos_id)] || {};
        return {
            idx:                 idx,
            student_firstname:   item.student_firstname   || '',
            student_lastname:    item.student_lastname    || '',
            student_cnic:        item.student_cnic        || 'N/A',
            account_holder_name: item.account_holder_name || 'N/A',
            account_holder_cnic: item.account_holder_cnic || 'N/A',
            phone:               item.phone               || 'N/A',
            beneficiary_status:  (item.beneficiary_status || 'self').toLowerCase(),
            verification_date:   item.verification_date   || '',
            pwdpinfos_id:        item.pwdpinfos_id        || null,
            transactions2:       item.transactions2       || null,
            transactions3:       item.transactions3       || null,
            transactions4:       item.transactions4       || null,
            transactions5:       item.transactions5       || null,
            transactions6:       item.transactions6       || null,
            transactions7:       item.transactions7       || null,
            transactions8:       item.transactions8       || null,
            transactions9:       item.transactions9       || null,
             school_name:         item.school              || 'N/A',
            tranche_approval_stages: approvalStages
        };
    });

    var currentFilter = 'all';
    var selectedIds = new Set();

    function filtered() {
        if (currentFilter === 'self')     return allData.filter(function(r){ return r.beneficiary_status === 'self'; });
        if (currentFilter === 'guardian') return allData.filter(function(r){ return r.beneficiary_status === 'guardian'; });
        return allData;
    }

    function isTrancheReady(row, tranche) {
        return row.tranche_approval_stages[tranche] === 'deo_approved';
    }

    function approvalStageLabel(stage) {
        var labels = {
            verifier_pending: 'Waiting for verifier',
            verifier_rejected: 'Verifier rejected',
            deo_pending: 'Waiting for DEO',
            deo_rejected: 'DEO rejected',
            admin_approved: 'Already approved'
        };
        return labels[stage] || 'Not submitted';
    }

    function escHtml(s) {
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }
    function hl(text, q) {
        if (!q) return escHtml(text);
        var re = new RegExp('(' + q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&') + ')', 'gi');
        return escHtml(text).replace(re, '<mark class="hl">$1</mark>');
    }

    function showToast(msg, isError) {
        var existing = document.querySelectorAll('.toast-msg');
        existing.forEach(function(t){ t.remove(); });

        var toast = document.createElement('div');
        toast.className = 'toast-msg';
        if (isError) toast.style.borderLeftColor = '#ef4444';
        toast.innerHTML = (isError ? '<i class="fa fa-exclamation-triangle" style="color:#ef4444; font-size:16px;"></i>' : '<i class="fa fa-check-circle" style="color:#22c55e; font-size:16px;"></i>') + ' <span>' + escHtml(msg) + '</span>';
        document.body.appendChild(toast);
        setTimeout(function() {
            toast.style.transition = 'opacity .3s, transform .3s';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(10px)';
            setTimeout(function(){ toast.remove(); }, 300);
        }, 3500);
    }

    function postApproval(ids, tranche, callback, action) {
        action = action || 'approved';
        var remarks = '';
        if (action === 'rejected') {
            remarks = prompt('Rejection remarks (required)') || '';
            if (!remarks.trim()) {
                showToast('Rejection remarks zaroori hain.', true);
                if (callback) callback(false);
                return;
            }
        }
        fetch('{{ route("director.approve.tranche") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                pwdpinfos_ids: ids,
                tranche: tranche,
                action: action,
                remarks: remarks
            })
        })
        .then(function(res){ return res.json(); })
        .then(function(res){
            if (res.success) {
                showToast(res.message, false);
                allData.forEach(function(r){
                    if (ids.indexOf(r.pwdpinfos_id) !== -1) {
                        if (res.column) {
                            r[res.column] = new Date().toISOString().slice(0,10);
                        }
                        r.tranche_approval_stages = r.tranche_approval_stages || {};
                        r.tranche_approval_stages[tranche] = action === 'approved' ? 'admin_approved' : 'admin_rejected';
                    }
                });
                if (callback) callback(true);
            } else {
                showToast(res.message || 'Approval failed.', true);
                if (callback) callback(false);
            }
        })
        .catch(function(err){
            showToast('Server error during approval.', true);
            if (callback) callback(false);
        });
    }

    function approveSingle(pwdId) {
        var sel = document.getElementById('tranche_' + pwdId);
        var tranche = sel ? sel.value : 't1';
        var row = allData.find(function(item) { return item.pwdpinfos_id === pwdId; });
        if (!row) return;
        if (row.tranche_approval_stages[tranche] === 'admin_approved'
            || (tranche === 't2' && row.transactions2)
            || (tranche === 't3' && row.transactions3)) {
            showToast(tranche.toUpperCase() + ' already approved.', false);
            return;
        }
        if (!isTrancheReady(row, tranche)) {
            showToast('This tranche must be approved by the DEO before final approval.', true);
            return;
        }
        var btn = document.getElementById('btn_app_' + pwdId);
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
        }

        postApproval([pwdId], tranche, function(success) {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-check"></i> Approve';
            }
            render(filtered(), document.getElementById('searchInput').value);
        }, 'approved');
    }

    function rejectSingle(pwdId) {
        var sel = document.getElementById('tranche_' + pwdId);
        var tranche = sel ? sel.value : 't1';
        var row = allData.find(function(item) { return item.pwdpinfos_id === pwdId; });
        if (!row || !isTrancheReady(row, tranche)) {
            showToast('This tranche must be approved by the DEO before final rejection.', true);
            return;
        }
        postApproval([pwdId], tranche, function() {
            render(filtered(), document.getElementById('searchInput').value);
        }, 'rejected');
    }

    function onRowCheck(el) {
        var id = parseInt(el.value, 10);
        var row = allData.find(function(item) { return item.pwdpinfos_id === id; });
        var bulkTranche = document.getElementById('bulkTrancheSelect').value;
        if (el.checked && row && isTrancheReady(row, bulkTranche)) selectedIds.add(id);
        else if (el.checked) el.checked = false;
        else selectedIds.delete(id);
        updateBulkControls();
    }

    function toggleSelectAll(el) {
        var checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(function(cb){
            var id = parseInt(cb.value, 10);
            var row = allData.find(function(item) { return item.pwdpinfos_id === id; });
            var ready = row && isTrancheReady(row, document.getElementById('bulkTrancheSelect').value);
            cb.checked = el.checked && !!ready;
            if (cb.checked) selectedIds.add(id);
            else selectedIds.delete(id);
        });
        var checkAllTop = document.getElementById('checkAllTop');
        var tableCheckAll = document.getElementById('tableCheckAll');
        var allReadySelected = Array.from(checkboxes).every(function(cb) {
            var row = allData.find(function(item) { return item.pwdpinfos_id === parseInt(cb.value, 10); });
            return !row || !isTrancheReady(row, document.getElementById('bulkTrancheSelect').value) || cb.checked;
        });
        if (checkAllTop) checkAllTop.checked = el.checked && allReadySelected;
        if (tableCheckAll) tableCheckAll.checked = el.checked && allReadySelected;
        updateBulkControls();
    }

    function onBulkTrancheChange() {
        var tranche = document.getElementById('bulkTrancheSelect').value;
        Array.from(selectedIds).forEach(function(id) {
            var row = allData.find(function(item) { return item.pwdpinfos_id === id; });
            if (!row || !isTrancheReady(row, tranche)) selectedIds.delete(id);
        });
        render(filtered(), document.getElementById('searchInput').value);
        updateBulkControls();
    }

    function updateBulkControls() {
        var count = selectedIds.size;
        var btn = document.getElementById('btnBulkApprove');
        var badge = document.getElementById('selectedCountBadge');
        if (btn) btn.disabled = (count === 0);
        if (btn) btn.innerHTML = '<i class="fa fa-check-circle"></i> Approve Selected (' +
            document.getElementById('bulkTrancheSelect').value.toUpperCase() + ')';
        if (badge) {
            badge.style.display = count > 0 ? 'inline-block' : 'none';
            badge.textContent = count + ' Selected';
        }
    }

    function bulkApprove() {
        if (selectedIds.size === 0) return;
        var tranche = document.getElementById('bulkTrancheSelect').value;
        var count = selectedIds.size;
        if (!confirm('Are you sure you want to approve ' + count + ' account(s) for ' + tranche.toUpperCase() + '?')) return;

        var btn = document.getElementById('btnBulkApprove');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Approving...';
        }

        postApproval(Array.from(selectedIds), tranche, function(success) {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-check-circle"></i> Approve Selected';
            }
            if (success) {
                selectedIds.clear();
                var checkAllTop = document.getElementById('checkAllTop');
                var tableCheckAll = document.getElementById('tableCheckAll');
                if (checkAllTop) checkAllTop.checked = false;
                if (tableCheckAll) tableCheckAll.checked = false;
                updateBulkControls();
                render(filtered(), document.getElementById('searchInput').value);
            }
        });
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
            html = '<tr class="empty-row"><td colspan="13"><i class="fa fa-search" style="font-size:24px;color:#cbd5e0;display:block;margin-bottom:10px;"></i>No matching records found.</td></tr>';
        } else {
            schools.forEach(function(school) {
                var rows = grouped[school];
                html += '<tr class="school-row"><td colspan="13">' +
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

                    var isChecked = selectedIds.has(r.pwdpinfos_id) ? 'checked' : '';
                    var bulkTranche = document.getElementById('bulkTrancheSelect').value;
                    var bulkReady = isTrancheReady(r, bulkTranche);
                    var selectedTranche = document.getElementById('tranche_' + r.pwdpinfos_id)
                        ? document.getElementById('tranche_' + r.pwdpinfos_id).value
                        : 't1';
                    var selectedStage = r.tranche_approval_stages[selectedTranche];
                    var selectedReady = isTrancheReady(r, selectedTranche);
                    var selectedAlreadyApproved = selectedStage === 'admin_approved'
                        || (selectedTranche === 't2' && !!r.transactions2)
                        || (selectedTranche === 't3' && !!r.transactions3);
                    var t1Stage = r.tranche_approval_stages.t1;
                    var t2Stage = r.tranche_approval_stages.t2;
                    var t3Stage = r.tranche_approval_stages.t3;
                    var t1Badge = t1Stage === 'admin_approved'
                        ? '<span class="badge-approved"><span class="dot"></span> T1 Approved</span>'
                        : (t1Stage === 'deo_approved'
                            ? '<span class="badge-t2-done"><i class="fa fa-check"></i> T1 DEO done</span>'
                            : '<span style="font-size:.68rem;color:#64748b;">T1 ' + escHtml(approvalStageLabel(t1Stage)) + '</span>');
                    var t2Badge = (t2Stage === 'admin_approved' || r.transactions2)
                        ? '<br><span class="badge-t2-done" style="margin-top:3px;"><i class="fa fa-check"></i> T2 Approved' + (r.transactions2 ? ' (' + escHtml(r.transactions2) + ')' : '') + '</span>'
                        : (t2Stage === 'deo_approved'
                            ? '<br><span class="badge-t2-done" style="margin-top:3px;"><i class="fa fa-check"></i> T2 DEO done</span>'
                            : '<br><span style="display:inline-block;margin-top:3px;font-size:.68rem;color:#64748b;">T2 ' + escHtml(approvalStageLabel(t2Stage)) + '</span>');
                    var t3Badge = (t3Stage === 'admin_approved' || r.transactions3)
                        ? '<br><span class="badge-t2-done" style="margin-top:3px;"><i class="fa fa-check"></i> T3 Approved' + (r.transactions3 ? ' (' + escHtml(r.transactions3) + ')' : '') + '</span>'
                        : (t3Stage === 'deo_approved'
                            ? '<br><span class="badge-t2-done" style="margin-top:3px;"><i class="fa fa-check"></i> T3 DEO done</span>'
                            : '<br><span style="display:inline-block;margin-top:3px;font-size:.68rem;color:#64748b;">T3 ' + escHtml(approvalStageLabel(t3Stage)) + '</span>');
                    var stageBadge = selectedAlreadyApproved
                        ? '<br><span class="badge-t2-done" style="margin-top:3px;"><i class="fa fa-check"></i> ' + selectedTranche.toUpperCase() + ' already approved</span>'
                        : (selectedReady
                            ? '<br><span class="badge-t2-done" style="margin-top:3px;"><i class="fa fa-check"></i> DEO approved ' + selectedTranche.toUpperCase() + '</span>'
                            : '<br><span style="display:inline-block;margin-top:3px;font-size:.68rem;color:#64748b;">' + escHtml(approvalStageLabel(selectedStage)) + ' ' + selectedTranche.toUpperCase() + '</span>');
                    var canAct = selectedReady && !selectedAlreadyApproved;

                    html += '<tr class="data-row">' +
                        '<td style="text-align:center;"><input type="checkbox" class="row-checkbox" value="' + r.pwdpinfos_id + '" onchange="onRowCheck(this)" ' + isChecked + ' ' + (bulkReady ? '' : 'disabled') + ' style="cursor:' + (bulkReady ? 'pointer' : 'not-allowed') + '; width:15px; height:15px;"></td>' +
                        '<td>' + serial++ + '</td>' +
                        '<td><span class="cell-name">' + hl(fullName, q) + '</span></td>' +
                        '<td><span class="cnic-cell">' + hl(r.student_cnic, q) + '</span></td>' +
                        '<td>' + escHtml(r.account_holder_name) + '</td>' +
                        '<td><span class="cnic-cell">' + escHtml(r.account_holder_cnic) + '</span></td>' +
                        '<td><span class="cell-mono">' + hl(r.phone, q) + '</span></td>' +
                        '<td>' + benBadge + '</td>' +
                        '<td><span class="date-cell">' + (r.verification_date ? '<i class="fa fa-calendar-check-o" style="margin-right:4px;color:#9ca3af;"></i>' + escHtml(r.verification_date) : '—') + '</span></td>' +
                        '<td style="text-align:center;">' + t1Badge + t2Badge + t3Badge + stageBadge + '</td>' +
                        '<td style="text-align:center;">' +
                            '<select id="tranche_' + r.pwdpinfos_id + '" class="tranche-select" onchange="render(filtered(), document.getElementById(\'searchInput\').value)">' +
                                trancheOptions.map(function(option) {
                                    return '<option value="' + option + '"' + (option === selectedTranche ? ' selected' : '') + '>' + option.toUpperCase() + '</option>';
                                }).join('') +
                            '</select>' +
                        '</td>' +
                        '<td style="text-align:center; white-space:nowrap;">' +
                            '<button class="btn-row-approve" id="btn_app_' + r.pwdpinfos_id + '" onclick="approveSingle(' + r.pwdpinfos_id + ')" ' + (canAct ? '' : 'disabled') + '>' +
                                (selectedAlreadyApproved
                                    ? '<i class="fa fa-check"></i> Already approved'
                                    : (selectedReady
                                        ? '<i class="fa fa-check"></i> Approve ' + selectedTranche.toUpperCase()
                                        : '<i class="fa fa-clock-o"></i> ' + escHtml(approvalStageLabel(selectedStage)))) +
                            '</button>' +
                            (canAct
                                ? ' <button class="btn-row-approve" style="background:#b91c1c;" onclick="rejectSingle(' + r.pwdpinfos_id + ')"><i class="fa fa-times"></i> Reject</button>'
                                : '') +
                        '</td>' +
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
        if (ft) ft.textContent = 'Total approved: ' + total + '  ·  Grouped by institute  ·  director_verification = 1';
    }

    // Initial render
    render(allData, '');

    // Search
    document.getElementById('searchInput').addEventListener('input', function() {
        render(filtered(), this.value);
    });

    // Filter pills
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

    // Export
    document.getElementById('exportBtn').addEventListener('click', function() {
        var rows = [['#','Student Name','Student CNIC','Account Holder','Holder CNIC','Phone','Beneficiary','Verified On','T1 Status','T2 Status','School']];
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
                r.verification_date || '',
                'T1 Approved',
                r.transactions2 ? 'T2 Done (' + r.transactions2 + ')' : 'Pending',
                r.school_name
            ]);
        });
        var wb = XLSX.utils.book_new();
        var ws = XLSX.utils.aoa_to_sheet(rows);
        ws['!cols'] = [{wch:4},{wch:26},{wch:16},{wch:24},{wch:16},{wch:14},{wch:12},{wch:14},{wch:12},{wch:18},{wch:30}];
        XLSX.utils.book_append_sheet(wb, ws, 'Approved Topup');
        var d = new Date();
        var ds = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
        XLSX.writeFile(wb, 'Approved_Topup_List_' + ds + '.xlsx');
    });
</script>
</body>
</html>