{{-- transactions_without_card.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transactions Without Card | SWD Portal</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/styles/ag-grid.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/styles/ag-theme-alpine.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&family=DM+Sans:wght@300;400;500;600;700&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #1a3c5e;
            --navy-dark:  #0f2035;
            --blue:       #2d6a9f;
            --blue-light: #3d82bf;
            --green:      #4ade80;
            --green-d:    #22c55e;
            --red:        #f87171;
            --red-d:      #ef4444;
            --gold:       #c9973a;
            --bg:         #0f2035;
            --border:     rgba(255,255,255,.1);
            --text:       #ffffff;
            --text-sub:   rgba(255,255,255,.6);
            --text-muted: rgba(255,255,255,.35);
            --ff-head: 'Sora', sans-serif;
            --ff-body: 'DM Sans', sans-serif;
            --ff-mono: 'JetBrains Mono', monospace;
        }

        html { font-size: 15px; }

        body {
            background: var(--navy-dark);
            font-family: var(--ff-body);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none; z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 700px; height: 700px; border-radius: 50%;
            background: radial-gradient(circle, rgba(239,68,68,.12) 0%, transparent 65%);
            top: -200px; right: -150px;
            pointer-events: none; z-index: 0;
        }

        .topbar {
            width: 100%;
            background: rgba(15,32,53,.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 0 clamp(18px,4vw,56px);
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 200;
        }

        .topbar::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--red), var(--gold), var(--red), transparent);
        }

        .topbar-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo { width: 38px; height: 38px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; flex-shrink: 0; }
        .brand-name { font-family: var(--ff-head); font-size: .9rem; font-weight: 800; color: #fff; line-height: 1.2; }
        .brand-sub  { font-size: .67rem; color: rgba(255,255,255,.38); font-weight: 400; letter-spacing: .04em; text-transform: uppercase; }

        .topbar-center {
            position: absolute; left: 50%; transform: translateX(-50%);
            display: flex; align-items: center; gap: 6px;
            font-size: .74rem; color: rgba(255,255,255,.38);
            font-weight: 500; letter-spacing: .05em; text-transform: uppercase;
        }
        .topbar-center .sep    { color: rgba(255,255,255,.15); }
        .topbar-center .active { color: rgba(255,255,255,.88); font-weight: 700; }
        .topbar-right { display: flex; align-items: center; }

        .live-badge { display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); border-radius: 20px; padding: 4px 14px; font-size: .7rem; color: rgba(255,255,255,.6); font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .live-dot { width: 6px; height: 6px; border-radius: 50%; background: #f87171; animation: livePulse 1.8s infinite; }

        @keyframes livePulse {
            0%   { box-shadow: 0 0 0 0   rgba(248,113,113,.6); }
            70%  { box-shadow: 0 0 0 6px rgba(248,113,113,0); }
            100% { box-shadow: 0 0 0 0   rgba(248,113,113,0); }
        }

        .page { width: 100%; max-width: 1380px; padding: clamp(28px,4vw,52px) clamp(16px,3vw,40px) 60px; flex: 1; position: relative; z-index: 1; }

        .alert-success { display: flex; align-items: center; gap: 10px; background: rgba(74,222,128,.1); color: #4ade80; border: 1px solid rgba(74,222,128,.25); border-radius: 10px; padding: 12px 18px; margin-bottom: 26px; font-size: .875rem; font-weight: 500; }

        .hero { margin-bottom: 32px; animation: fadeSlide .4s ease both; }
        .hero-eyebrow { display: inline-flex; align-items: center; gap: 7px; background: rgba(239,68,68,.1); color: rgba(255,255,255,.7); border: 1px solid rgba(239,68,68,.25); border-radius: 20px; padding: 5px 15px; font-size: .68rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 14px; font-family: var(--ff-mono); }
        .hero-eyebrow .dot { width: 5px; height: 5px; border-radius: 50%; background: #f87171; }
        .hero-title { font-family: var(--ff-head); font-size: clamp(1.8rem,4vw,2.7rem); font-weight: 800; color: #fff; line-height: 1.06; letter-spacing: -.03em; }
        .hero-title .accent { background: linear-gradient(135deg, #fca5a5, #f87171); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero-desc { margin-top: 9px; font-size: .88rem; color: var(--text-sub); max-width: 620px; line-height: 1.65; }

        .stats-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 24px; animation: fadeSlide .4s .08s ease both; }

        .stat { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 18px 20px 16px; position: relative; overflow: hidden; backdrop-filter: blur(8px); transition: transform .2s, background .2s; cursor: default; }
        .stat:hover { transform: translateY(-3px); background: rgba(255,255,255,.07); }
        .stat::after { content: ''; position: absolute; top: 14px; bottom: 14px; left: 0; width: 3px; border-radius: 0 3px 3px 0; }
        .stat.s-red::after   { background: linear-gradient(180deg, #fca5a5, var(--red-d)); }
        .stat.s-blue::after  { background: linear-gradient(180deg, #7dc4f8, var(--blue-light)); }
        .stat.s-green::after { background: linear-gradient(180deg, #86efac, var(--green-d)); }
        .stat.s-gold::after  { background: linear-gradient(180deg, #fcd34d, var(--gold)); }

        .stat-icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 12px; }
        .stat.s-red   .stat-icon { background: rgba(239,68,68,.2);  color: #fca5a5; }
        .stat.s-blue  .stat-icon { background: rgba(61,130,191,.2);  color: #7dc4f8; }
        .stat.s-green .stat-icon { background: rgba(74,222,128,.15);  color: #86efac; }
        .stat.s-gold  .stat-icon { background: rgba(201,151,58,.15);  color: #fcd34d; }

        .stat-num { font-family: var(--ff-head); font-size: 2rem; font-weight: 800; color: #fff; line-height: 1; letter-spacing: -.03em; }
        .stat-lbl { font-size: .72rem; color: var(--text-muted); margin-top: 4px; font-weight: 500; font-family: var(--ff-mono); letter-spacing: .04em; text-transform: uppercase; }

        .panel { background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; backdrop-filter: blur(12px); overflow: hidden; animation: fadeSlide .4s .16s ease both; }

        .panel-head { background: linear-gradient(135deg, rgba(15,32,53,.9) 0%, rgba(60,20,20,.6) 55%, rgba(127,29,29,.5) 100%); border-bottom: 1px solid rgba(255,255,255,.1); padding: 20px 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .panel-head-left { display: flex; align-items: center; gap: 14px; }
        .panel-head-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.9); font-size: 15px; flex-shrink: 0; }
        .panel-head-title { font-family: var(--ff-head); font-size: .95rem; font-weight: 700; color: #fff; }
        .panel-head-sub   { font-size: .7rem; color: rgba(255,255,255,.38); margin-top: 2px; }
        .count-pill { background: rgba(239,68,68,.2); border: 1px solid rgba(239,68,68,.35); color: #fca5a5; border-radius: 20px; padding: 5px 18px; font-size: .8rem; font-weight: 800; font-family: var(--ff-head); }

        .toolbar { padding: 14px 24px; background: rgba(255,255,255,.03); border-bottom: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .search-box { position: relative; flex: 1; min-width: 220px; max-width: 440px; }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; pointer-events: none; }
        .search-box input { width: 100%; padding: 9px 14px 9px 38px; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .875rem; font-family: var(--ff-body); color: #fff; background: rgba(255,255,255,.06); outline: none; transition: border-color .2s, box-shadow .2s; }
        .search-box input::placeholder { color: rgba(255,255,255,.28); }
        .search-box input:focus { border-color: rgba(239,68,68,.5); box-shadow: 0 0 0 3px rgba(239,68,68,.15); }

        .filter-pills { display: flex; align-items: center; gap: 6px; }
        .filter-pill { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: 20px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.05); font-size: .73rem; font-weight: 600; color: rgba(255,255,255,.5); cursor: pointer; transition: all .18s; font-family: var(--ff-body); white-space: nowrap; }
        .filter-pill:hover      { border-color: rgba(239,68,68,.5); color: #fca5a5; background: rgba(239,68,68,.12); }
        .filter-pill.fp-self    { background: rgba(61,130,191,.4);   color: #fff;    border-color: rgba(61,130,191,.5); }
        .filter-pill.fp-guardian { background: rgba(201,151,58,.25); color: #fcd34d; border-color: rgba(201,151,58,.4); }

        .toolbar-right { margin-left: auto; }
        .btn-export { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: rgba(74,222,128,.2); color: #86efac; border: 1px solid rgba(74,222,128,.3); border-radius: 10px; font-size: .82rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; }
        .btn-export:hover  { background: rgba(74,222,128,.3); transform: translateY(-1px); }

        #accountsGrid { width: 100%; height: 580px; }

        .ag-theme-alpine {
            --ag-font-family: 'DM Sans', sans-serif;
            --ag-font-size: 13.5px;
            --ag-background-color: #ffffff;
            --ag-header-background-color: #f0f2f5;
            --ag-header-foreground-color: #000000;
            --ag-row-hover-color: #fef2f2;
            --ag-selected-row-background-color: #fee2e2;
            --ag-border-color: #dde4ee;
            --ag-odd-row-background-color: #f8fafc;
            --ag-row-border-color: #e8eef6;
            --ag-foreground-color: #1e2940;
        }

        .ag-theme-alpine .ag-header-cell-label { font-weight: 700; justify-content: center; font-family: var(--ff-mono); font-size: .64rem; letter-spacing: .1em; text-transform: uppercase; color: #000 !important; }
        .ag-theme-alpine .ag-cell { display: flex; align-items: center; justify-content: center; }
        .ag-theme-alpine .ag-cell, .ag-theme-alpine .ag-cell span, .ag-theme-alpine .ag-cell div { color: #1e2940 !important; }

        .serial-num { font-weight: 700; font-size: .72rem; color: #5a6a85; width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; background: #e8eef6; border-radius: 6px; font-family: var(--ff-mono); }
        .name-cell { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 2px; padding-left: 4px; width: 100%; }
        .name-text { font-weight: 700; color: #1a3c5e; font-size: .875rem; line-height: 1.2; }
        .name-sub  { font-size: .67rem; color: #5a6a85; font-weight: 400; }
        .cnic-wrap { display: inline-flex; align-items: center; gap: 7px; background: #eef4fb; border: 1px solid #dde4ee; border-radius: 7px; padding: 4px 10px; }
        .cnic-icon { width: 16px; height: 16px; background: rgba(61,130,191,.3); border-radius: 3px; display: flex; align-items: center; justify-content: center; color: #7dc4f8; font-size: 8px; flex-shrink: 0; }
        .cnic-text { font-family: var(--ff-mono); font-size: .8rem; color: #1e2940; letter-spacing: .4px; }
        .beneficiary-badge { display: inline-flex; align-items: center; gap: 5px; border-radius: 20px; padding: 5px 14px; font-size: .73rem; font-weight: 700; font-family: var(--ff-head); white-space: nowrap; }
        .badge-self { background: rgba(61,130,191,.15); color: #1d4ed8; border: 1px solid rgba(61,130,191,.3); }
        .badge-guardian { background: rgba(201,151,58,.15); color: #92400e; border: 1px solid rgba(201,151,58,.3); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; background: rgba(45,106,159,.12); color: #1d4ed8; border: 1px solid rgba(45,106,159,.3); border-radius: 8px; font-size: .75rem; font-weight: 700; cursor: pointer; font-family: var(--ff-body); transition: background .18s; }
        .btn-action:hover { background: rgba(45,106,159,.22); }

        .panel-foot { padding: 13px 28px; background: rgba(255,255,255,.02); border-top: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .foot-left { display: flex; align-items: center; gap: 10px; font-size: .8rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .foot-divider { width: 1px; height: 14px; background: rgba(255,255,255,.12); }
        .legend { display: flex; align-items: center; gap: 14px; }
        .legend-item { display: flex; align-items: center; gap: 5px; font-size: .72rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .legend-dot { width: 8px; height: 8px; border-radius: 50%; }
        .legend-dot.self { background: #3d82bf; }
        .legend-dot.guardian { background: #c9973a; }
        .foot-chip { display: inline-flex; align-items: center; gap: 5px; background: rgba(239,68,68,.12); color: rgba(248,113,113,.8); border: 1px solid rgba(239,68,68,.25); border-radius: 20px; padding: 4px 13px; font-size: .72rem; font-weight: 600; }

        .bg-blob-gold { position: fixed; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle, rgba(239,68,68,.06) 0%, transparent 65%); bottom: -100px; left: -80px; pointer-events: none; z-index: 0; }

        /* Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.65); backdrop-filter: blur(6px); z-index: 1000; align-items: center; justify-content: center; padding: 20px; }
        .modal-overlay.open { display: flex; }
        .modal-box { background: linear-gradient(160deg, #1a3c5e 0%, #0f2035 100%); border: 1px solid rgba(255,255,255,.12); border-radius: 18px; width: 100%; max-width: 520px; max-height: 90vh; overflow-y: auto; box-shadow: 0 24px 60px rgba(0,0,0,.5); animation: fadeSlide .25s ease both; }
        .modal-head { padding: 20px 24px 16px; border-bottom: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; justify-content: space-between; }
        .modal-head h3 { font-family: var(--ff-head); font-size: 1rem; font-weight: 800; color: #fff; }
        .modal-head h3 span { color: #fca5a5; }
        .modal-close { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15); border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: rgba(255,255,255,.6); font-size: 18px; }
        .modal-close:hover { background: rgba(239,68,68,.2); color: #fca5a5; }
        .modal-body { padding: 20px 24px 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: .78rem; font-weight: 700; color: rgba(255,255,255,.7); margin-bottom: 8px; letter-spacing: .03em; text-transform: uppercase; }
        .form-group .radio-row { display: flex; flex-direction: column; gap: 8px; }
        .form-group .radio-row label { display: flex; align-items: center; gap: 8px; font-size: .875rem; font-weight: 500; color: rgba(255,255,255,.85); text-transform: none; cursor: pointer; }
        .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 1px solid rgba(255,255,255,.15); border-radius: 10px; background: rgba(255,255,255,.06); color: #fff; font-family: var(--ff-body); font-size: .875rem; outline: none; }
        .form-group select option { background: #1a3c5e; color: #fff; }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .btn-submit { width: 100%; padding: 12px; background: linear-gradient(135deg, #3d82bf, #2d6a9f); color: #fff; border: none; border-radius: 10px; font-family: var(--ff-head); font-size: .875rem; font-weight: 800; cursor: pointer; transition: opacity .2s; margin-top: 8px; }
        .btn-submit:hover { opacity: .9; }

        @keyframes fadeSlide { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 900px) { .stats-row { grid-template-columns: repeat(2,1fr); } .topbar-center { display: none; } }
        @media (max-width: 620px) { .toolbar { flex-direction: column; align-items: stretch; } .search-box { max-width: 100%; } .filter-pills { flex-wrap: wrap; } .toolbar-right { margin-left: 0; } .btn-export { justify-content: center; } #accountsGrid { height: 500px; } .legend { display: none; } }
        @media (max-width: 420px) { .stats-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="bg-blob-gold"></div>

    <header class="topbar">
        <a class="topbar-brand" href="{{ route('sed.dashboard') }}">
            <div class="brand-logo"><i class="fa fa-institution"></i></div>
            <div>
                <div class="brand-name">SWD Portal</div>
                <div class="brand-sub">Government of Punjab</div>
            </div>
        </a>
        <div class="topbar-center">
            <span>Dashboard</span>
            <span class="sep">/</span>
            <span class="active">Transactions Without Card</span>
        </div>
        <div class="topbar-right">
            <div class="live-badge"><span class="live-dot"></span> Live</div>
        </div>
    </header>

    <main class="page">

        <div class="hero">
            <div class="hero-eyebrow"><span class="dot"></span> Debit Without Card Distribution</div>
            <h1 class="hero-title">Transactions Without Card &mdash; <span class="accent">SPED</span></h1>
            <p class="hero-desc">Opened accounts with debit transactions but no card distribution recorded. Add card/BVS details to resolve each case.</p>
        </div>

        <div class="stats-row">
            <div class="stat s-red">
                <div class="stat-icon"><i class="fa fa-exclamation-triangle"></i></div>
                <div class="stat-num">{{ $totalCount }}</div>
                <div class="stat-lbl">Need Action</div>
            </div>
            <div class="stat s-blue">
                <div class="stat-icon"><i class="fa fa-user"></i></div>
                <div class="stat-num">{{ $selfCount }}</div>
                <div class="stat-lbl">Self Beneficiaries</div>
            </div>
            <div class="stat s-gold">
                <div class="stat-icon"><i class="fa fa-shield"></i></div>
                <div class="stat-num">{{ $guardianCount }}</div>
                <div class="stat-lbl">Guardian Beneficiaries</div>
            </div>
            <div class="stat s-green">
                <div class="stat-icon"><i class="fa fa-building-o"></i></div>
                <div class="stat-num">{{ $schoolCount }}</div>
                <div class="stat-lbl">Institutes</div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-table"></i></div>
                    <div>
                        <div class="panel-head-title">Transactions Without Card Records</div>
                        <div class="panel-head-sub">Opened SPED accounts (sed=2, SED-Batch-1) with debit transactions, no card marked</div>
                    </div>
                </div>
                <span class="count-pill">{{ $totalCount }} Records</span>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="gridSearch" placeholder="Search by Student Name, CNIC, Account No, Phone, Institute..." />
                </div>
                <div class="filter-pills">
                    <button class="filter-pill fp-self" id="fpAll" onclick="applyFilter('all')"><i class="fa fa-list"></i> All</button>
                    <button class="filter-pill" id="fpSelf" onclick="applyFilter('self')"><i class="fa fa-user"></i> Self</button>
                    <button class="filter-pill" id="fpGuardian" onclick="applyFilter('guardian')"><i class="fa fa-shield"></i> Guardian</button>
                </div>
                <div class="toolbar-right">
                    <button class="btn-export" id="exportBtn">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </button>
                </div>
            </div>

            <div id="accountsGrid" class="ag-theme-alpine"></div>

            <div class="panel-foot">
                <div class="foot-left">
                    <i class="fa fa-database" style="color:var(--text-muted)"></i>
                    <span id="recordsInfo">Total Records: {{ $totalCount }}</span>
                    <span class="foot-divider"></span>
                    <div class="legend">
                        <div class="legend-item"><span class="legend-dot self"></span> Self Beneficiary</div>
                        <div class="legend-item"><span class="legend-dot guardian"></span> Guardian Beneficiary</div>
                    </div>
                </div>
                <div class="foot-chip">
                    <i class="fa fa-warning"></i> SED-Batch-1 | Debit without card
                </div>
            </div>
        </div>

    </main>

    {{-- Add Details Modal --}}
    <div class="modal-overlay" id="detailsModal">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Add Details for <span id="userName"></span></h3>
                <button type="button" class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="detailsForm">
                    <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id">
                    <input type="hidden" id="accountNo" name="account_no">

                    <div class="form-group">
                        <label>Card Receive</label>
                        <div class="radio-row">
                            <label><input type="radio" name="card_no" value="yes"> Yes</label>
                            <label><input type="radio" name="card_no" value="no"> No</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Biometric</label>
                        <div class="radio-row">
                            <label><input type="radio" name="bvs" value="yes"> Yes</label>
                            <label><input type="radio" name="bvs" value="no"> No</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Cash From</label>
                        <div class="radio-row">
                            <label><input type="radio" name="cash_from" value="within_camp"> Cash received within Camp Officer</label>
                            <label><input type="radio" name="cash_from" value="outside_camp"> Cash received outside Camp Officer</label>
                            <label><input type="radio" name="cash_from" value="pwd_died"> The PWD passed away; didn't receive any cash</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select id="bvs_status" name="bvs_status">
                            <option value="">PWD File Status</option>
                            @foreach (App\Models\HcbopBvsissue::all() as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Remarks</label>
                        <textarea id="remarks" name="remarks" placeholder="Enter remarks"></textarea>
                    </div>

                    <button type="submit" class="btn-submit"><i class="fa fa-check"></i> Submit Details</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/dist/ag-grid-community.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        var rawData = @json($records->values());
        var saveUrl = @json(route('sed.verifier.transactions.without.card.save'));
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function ValueListFilter() {}
        ValueListFilter.prototype.init = function(params) {
            this.params = params;
            this.field = (params.colDef && params.colDef.field) ? params.colDef.field : null;
            this.maxValues = 500;
            this.selectedSet = Object.create(null);
            this.eGui = document.createElement('div');
            this.eGui.style.cssText = 'padding:10px;min-width:260px;max-width:320px;font-family:DM Sans, sans-serif;';
            var head = document.createElement('div');
            head.style.cssText = 'display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;';
            var title = document.createElement('div');
            title.style.cssText = 'font-weight:800;font-size:12px;color:#1e2940;';
            title.textContent = (params.colDef && params.colDef.headerName ? params.colDef.headerName : 'Filter');
            this.eMeta = document.createElement('div');
            this.eMeta.style.cssText = 'font-size:11px;color:#5a6a85;';
            head.appendChild(title); head.appendChild(this.eMeta); this.eGui.appendChild(head);
            this.eSearch = document.createElement('input');
            this.eSearch.type = 'text'; this.eSearch.placeholder = 'Search values…';
            this.eSearch.style.cssText = 'width:100%;padding:8px 10px;border:1px solid #dde4ee;border-radius:10px;outline:none;margin-bottom:8px;font-size:13px;';
            this.eGui.appendChild(this.eSearch);
            this.eList = document.createElement('div');
            this.eList.style.cssText = 'border:1px solid #dde4ee;border-radius:12px;max-height:260px;overflow:auto;padding:6px;background:#fff;';
            this.eGui.appendChild(this.eList);
            this.eApply = document.createElement('button');
            this.eApply.type = 'button'; this.eApply.textContent = 'Apply';
            this.eApply.style.cssText = 'padding:7px 12px;border-radius:10px;border:1px solid rgba(61,130,191,.45);background:rgba(61,130,191,.12);cursor:pointer;font-weight:900;font-size:12px;color:#1d4ed8;margin-top:10px;float:right;';
            this.eGui.appendChild(this.eApply);
            this.rebuildValues(); this.renderList('');
            this.eSearch.addEventListener('input', function(){ this.renderList(this.eSearch.value); }.bind(this));
            this.eApply.addEventListener('click', function(){ this.params.filterChangedCallback(); if(this.params.hidePopup) this.params.hidePopup(); }.bind(this));
        };
        ValueListFilter.prototype.getGui = function(){ return this.eGui; };
        ValueListFilter.prototype.isFilterActive = function(){ for(var k in this.selectedSet) return true; return false; };
        ValueListFilter.prototype.doesFilterPass = function(params){
            if(!this.isFilterActive()) return true;
            var v = (params.data && this.field in params.data) ? params.data[this.field] : null;
            if(v === null || v === undefined || v === '') v = '—';
            return !!this.selectedSet[String(v)];
        };
        ValueListFilter.prototype.getModel = function(){ var values=[]; for(var k in this.selectedSet) values.push(k); return values.length ? {values:values} : null; };
        ValueListFilter.prototype.setModel = function(model){ this.selectedSet=Object.create(null); if(model&&model.values) model.values.forEach(function(v){this.selectedSet[String(v)]=true;},this); if(this.renderList) this.renderList(''); };
        ValueListFilter.prototype.onNewRowsLoaded = function(){ this.rebuildValues(); if(this.renderList) this.renderList(''); };
        ValueListFilter.prototype.rebuildValues = function(){
            if(!this.params||!this.params.api||!this.field){ this.allValues=[]; return; }
            var set=Object.create(null);
            this.params.api.forEachNode(function(n){ if(!n||!n.data) return; var v=n.data[this.field]; if(v===null||v===undefined||v==='') v='—'; set[String(v)]=true; }.bind(this));
            this.allValues=Object.keys(set).sort(function(a,b){return a.localeCompare(b);});
        };
        ValueListFilter.prototype.renderList = function(filterText){
            var ft=(filterText||'').toLowerCase();
            var values=ft?this.allValues.filter(function(v){return v.toLowerCase().indexOf(ft)!==-1;}):this.allValues.slice();
            this.visibleValues=values; this.eList.innerHTML='';
            values.forEach(function(v){
                var row=document.createElement('label');
                row.style.cssText='display:flex;align-items:center;gap:10px;padding:7px 8px;cursor:pointer;';
                var cb=document.createElement('input'); cb.type='checkbox'; cb.checked=!!this.selectedSet[v];
                cb.addEventListener('change',function(){ if(cb.checked) this.selectedSet[v]=true; else delete this.selectedSet[v]; }.bind(this));
                var txt=document.createElement('div'); txt.textContent=v; txt.style.cssText='font-size:13px;color:#1e2940;';
                row.appendChild(cb); row.appendChild(txt); this.eList.appendChild(row);
            }, this);
        };

        var rowData = rawData.map(function(item, idx) {
            return {
                serial: idx + 1,
                pwdpinfos_id: item.pwdpinfos_id,
                student_firstname: item.student_firstname || 'N/A',
                student_lastname: item.student_lastname || 'N/A',
                student_cnic: item.student_cnic || 'N/A',
                account_holder_name: item.account_holder_name || 'N/A',
                account_holder_cnic: item.account_holder_cnic || 'N/A',
                phone: item.phone || 'N/A',
                account_no: item.account_no || 'N/A',
                batch_no: item.batch_no || 'N/A',
                school_name: item.school_name || 'N/A',
                district: item.district || 'N/A',
                tehsil: item.tehsil || 'N/A',
                beneficiary_status: item.beneficiary_status || 'self'
            };
        });

        window.openDetailsModal = function(accountNo, userName, pwdpinfosId) {
            document.getElementById('accountNo').value = accountNo;
            document.getElementById('userName').textContent = userName;
            document.getElementById('pwdpinfos_id').value = pwdpinfosId;
            document.getElementById('detailsForm').reset();
            document.getElementById('accountNo').value = accountNo;
            document.getElementById('pwdpinfos_id').value = pwdpinfosId;
            document.getElementById('detailsModal').classList.add('open');
        };

        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('detailsModal').classList.remove('open');
        });
        document.getElementById('detailsModal').addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('open');
        });

        var columnDefs = [
            { headerName: '#', field: 'serial', width: 72, pinned: 'left', sortable: false, filter: false,
              cellRenderer: function(p){ var s=document.createElement('span'); s.className='serial-num'; s.textContent=p.value; return s; } },
            { headerName: 'Student Name', field: 'student_firstname', flex: 1.4, minWidth: 140, filter: ValueListFilter,
              cellRenderer: function(p){ var w=document.createElement('div'); w.className='name-cell'; w.innerHTML='<span class="name-text">'+(p.data.student_firstname||'')+' '+(p.data.student_lastname||'')+'</span><span class="name-sub">PWD Student</span>'; return w; } },
            { headerName: 'Student CNIC', field: 'student_cnic', flex: 1.1, minWidth: 130, filter: ValueListFilter,
              cellRenderer: function(p){ var w=document.createElement('div'); w.className='cnic-wrap'; w.innerHTML='<div class="cnic-icon"><i class="fa fa-id-card"></i></div><span class="cnic-text">'+(p.value||'N/A')+'</span>'; return w; } },
            { headerName: 'Account Holder', field: 'account_holder_name', flex: 1.3, minWidth: 130, filter: ValueListFilter,
              cellRenderer: function(p){ var w=document.createElement('div'); w.className='name-cell'; w.innerHTML='<span class="name-text">'+(p.value||'N/A')+'</span><span class="name-sub">Account Holder</span>'; return w; } },
            { headerName: 'Account No', field: 'account_no', flex: 1.1, minWidth: 120, filter: ValueListFilter,
              cellRenderer: function(p){ return '<span style="font-family:JetBrains Mono,monospace;font-size:.8rem;font-weight:700;">'+(p.value||'N/A')+'</span>'; } },
            { headerName: 'Phone', field: 'phone', width: 120, filter: ValueListFilter,
              cellRenderer: function(p){ return '<span style="font-family:JetBrains Mono,monospace;font-size:.8rem;">'+(p.value||'N/A')+'</span>'; } },
            { headerName: 'Batch', field: 'batch_no', width: 100, filter: ValueListFilter },
            { headerName: 'Institute', field: 'school_name', flex: 1.2, minWidth: 130, filter: ValueListFilter },
            { headerName: 'Type', field: 'beneficiary_status', width: 130, filter: ValueListFilter,
              cellRenderer: function(p){ var isSelf=(p.value==='self'); return '<span class="beneficiary-badge '+(isSelf?'badge-self':'badge-guardian')+'"><i class="fa fa-'+(isSelf?'user':'shield')+'"></i> '+(isSelf?'Self':'Guardian')+'</span>'; } },
            { headerName: 'Actions', field: 'actions', width: 130, sortable: false, filter: false, pinned: 'right',
              cellRenderer: function(p){
                  var btn=document.createElement('button');
                  btn.className='btn-action';
                  btn.innerHTML='<i class="fa fa-edit"></i> Add Details';
                  btn.addEventListener('click', function(){
                      openDetailsModal(p.data.account_no, p.data.account_holder_name, p.data.pwdpinfos_id);
                  });
                  return btn;
              }
            }
        ];

        var gridApi = null;
        var gridOptions = {
            columnDefs: columnDefs,
            rowData: rowData,
            defaultColDef: { sortable: true, filter: ValueListFilter, resizable: true, cellStyle: { display:'flex', alignItems:'center', justifyContent:'center' } },
            pagination: true,
            paginationPageSize: 10,
            paginationPageSizeSelector: [5, 10, 20, 50, 100],
            animateRows: true,
            rowHeight: 64,
            headerHeight: 44,
            onGridReady: function(p){ gridApi=p.api; p.api.sizeColumnsToFit(); updateInfo(p.api); },
            onFilterChanged: function(p){ updateInfo(p.api); },
            onPaginationChanged: function(p){ updateInfo(p.api); }
        };

        gridApi = agGrid.createGrid(document.getElementById('accountsGrid'), gridOptions);

        function updateInfo(api) {
            var shown = api.getDisplayedRowCount(), total = rowData.length;
            document.getElementById('recordsInfo').textContent = shown === total ? 'Total Records: ' + total : 'Showing ' + shown + ' of ' + total + ' records';
        }

        document.getElementById('gridSearch').addEventListener('input', function(){ gridApi.setGridOption('quickFilterText', this.value); });

        var allData = rowData;
        var selfData = allData.filter(function(r){ return r.beneficiary_status === 'self'; });
        var guardianData = allData.filter(function(r){ return r.beneficiary_status === 'guardian'; });

        function applyFilter(type) {
            document.getElementById('fpAll').className = 'filter-pill';
            document.getElementById('fpSelf').className = 'filter-pill';
            document.getElementById('fpGuardian').className = 'filter-pill';
            if (type === 'all') { document.getElementById('fpAll').classList.add('fp-self'); gridApi.setGridOption('rowData', allData); }
            else if (type === 'self') { document.getElementById('fpSelf').classList.add('fp-self'); gridApi.setGridOption('rowData', selfData); }
            else if (type === 'guardian') { document.getElementById('fpGuardian').classList.add('fp-guardian'); gridApi.setGridOption('rowData', guardianData); }
        }

        document.getElementById('exportBtn').addEventListener('click', function() {
            var data = [['#', 'Student Name', 'Student CNIC', 'Account Holder', 'Holder CNIC', 'Account No', 'Phone', 'Batch', 'Institute', 'District', 'Tehsil', 'Beneficiary Type']];
            var i = 1, rowsToExport = [];
            gridApi.forEachNodeAfterFilterAndSort(function(node){ rowsToExport.push(node.data); });
            rowsToExport.forEach(function(row) {
                data.push([i++, (row.student_firstname||'')+' '+(row.student_lastname||''), row.student_cnic, row.account_holder_name, row.account_holder_cnic, row.account_no, row.phone, row.batch_no, row.school_name, row.district, row.tehsil, row.beneficiary_status === 'self' ? 'Self' : 'Guardian']);
            });
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            XLSX.utils.book_append_sheet(wb, ws, 'Transactions Without Card');
            var d = new Date();
            XLSX.writeFile(wb, 'Transactions_Without_Card_' + d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0') + '.xlsx');
        });

        document.getElementById('detailsForm').addEventListener('submit', function(event) {
            event.preventDefault();
            var formData = new FormData();
            var cardNo = document.querySelector('input[name="card_no"]:checked');
            var bvs = document.querySelector('input[name="bvs"]:checked');
            var cashFrom = document.querySelector('input[name="cash_from"]:checked');
            if (!cardNo || !bvs || !cashFrom || !document.getElementById('bvs_status').value || !document.getElementById('remarks').value.trim()) {
                alert('Please fill all required fields');
                return;
            }
            formData.append('card_no', cardNo.value);
            formData.append('bvs', bvs.value);
            formData.append('cash_from', cashFrom.value);
            formData.append('bvs_status', document.getElementById('bvs_status').value);
            formData.append('remarks', document.getElementById('remarks').value);
            formData.append('account_no', document.getElementById('accountNo').value);
            formData.append('pwdpinfos_id', document.getElementById('pwdpinfos_id').value);
            formData.append('_token', csrfToken);

            fetch(saveUrl, { method: 'POST', body: formData })
                .then(function(r){ if(!r.ok) throw new Error('Request failed'); return r.json(); })
                .then(function(response) {
                    document.getElementById('detailsModal').classList.remove('open');
                    var accountNoToRemove = response.account_no;
                    rowData = rowData.filter(function(item){ return item.account_no !== accountNoToRemove; });
                    allData = rowData;
                    selfData = allData.filter(function(r){ return r.beneficiary_status === 'self'; });
                    guardianData = allData.filter(function(r){ return r.beneficiary_status === 'guardian'; });
                    gridApi.setGridOption('rowData', rowData);
                    updateInfo(gridApi);
                })
                .catch(function(err){ alert('Error: ' + err.message); });
        });

        window.addEventListener('resize', function(){ setTimeout(function(){ if(gridApi) gridApi.sizeColumnsToFit(); }, 100); });
    </script>

</body>
</html>
