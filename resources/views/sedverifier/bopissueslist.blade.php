<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BOP Issues | SWD Portal</title>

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
            --blue-pale:  rgba(61,130,191,.15);
            --blue-pale2: rgba(61,130,191,.08);
            --green:      #4ade80;
            --green-d:    #22c55e;
            --green-pale: rgba(74,222,128,.12);
            --red:        #f87171;
            --red-pale:   rgba(248,113,113,.12);
            --gold:       #c9973a;
            --gold-pale:  rgba(201,151,58,.12);
            --bg:         #0f2035;
            --surface:    rgba(255,255,255,.04);
            --surface-2:  rgba(255,255,255,.07);
            --border:     rgba(255,255,255,.1);
            --border-d:   rgba(255,255,255,.16);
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
            background: radial-gradient(circle, rgba(45,106,159,.18) 0%, transparent 65%);
            top: -200px; right: -150px;
            pointer-events: none; z-index: 0;
        }

        /* ── TOPBAR ── */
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
            background: linear-gradient(90deg, transparent, var(--blue-light), var(--gold), var(--blue-light), transparent);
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
        .live-dot { width: 6px; height: 6px; border-radius: 50%; background: #4ade80; animation: livePulse 1.8s infinite; }

        @keyframes livePulse {
            0%   { box-shadow: 0 0 0 0   rgba(74,222,128,.6); }
            70%  { box-shadow: 0 0 0 6px rgba(74,222,128,0); }
            100% { box-shadow: 0 0 0 0   rgba(74,222,128,0); }
        }

        /* ── PAGE ── */
        .page { width: 100%; max-width: 1380px; padding: clamp(28px,4vw,52px) clamp(16px,3vw,40px) 60px; flex: 1; position: relative; z-index: 1; }

        /* ── Alert ── */
        .alert-success { display: flex; align-items: center; gap: 10px; background: rgba(74,222,128,.1); color: #4ade80; border: 1px solid rgba(74,222,128,.25); border-radius: 10px; padding: 12px 18px; margin-bottom: 26px; font-size: .875rem; font-weight: 500; }

        /* ── HERO ── */
        .hero { margin-bottom: 32px; animation: fadeSlide .4s ease both; }
        .hero-eyebrow { display: inline-flex; align-items: center; gap: 7px; background: rgba(255,255,255,.06); color: rgba(255,255,255,.6); border: 1px solid rgba(255,255,255,.12); border-radius: 20px; padding: 5px 15px; font-size: .68rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 14px; font-family: var(--ff-mono); }
        .hero-eyebrow .dot { width: 5px; height: 5px; border-radius: 50%; background: #4ade80; }
        .hero-title { font-family: var(--ff-head); font-size: clamp(1.8rem,4vw,2.7rem); font-weight: 800; color: #fff; line-height: 1.06; letter-spacing: -.03em; }
        .hero-title .accent { background: linear-gradient(135deg, var(--blue-light), #7dc4f8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero-desc { margin-top: 9px; font-size: .88rem; color: var(--text-sub); max-width: 540px; line-height: 1.65; }

        /* ── STATS ROW ── */
        .stats-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 24px; animation: fadeSlide .4s .08s ease both; }

        .stat { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 18px 20px 16px; position: relative; overflow: hidden; backdrop-filter: blur(8px); transition: transform .2s, background .2s; cursor: default; }
        .stat:hover { transform: translateY(-3px); background: rgba(255,255,255,.07); }
        .stat::after { content: ''; position: absolute; top: 14px; bottom: 14px; left: 0; width: 3px; border-radius: 0 3px 3px 0; }
        .stat.s-blue::after  { background: linear-gradient(180deg, #7dc4f8, var(--blue-light)); }
        .stat.s-red::after   { background: linear-gradient(180deg, #fca5a5, var(--red)); }
        .stat.s-green::after { background: linear-gradient(180deg, #86efac, var(--green-d)); }
        .stat.s-gold::after  { background: linear-gradient(180deg, #fcd34d, var(--gold)); }

        .stat-icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 12px; }
        .stat.s-blue  .stat-icon { background: rgba(61,130,191,.2);  color: #7dc4f8; }
        .stat.s-red   .stat-icon { background: rgba(248,113,113,.15); color: #fca5a5; }
        .stat.s-green .stat-icon { background: rgba(74,222,128,.15);  color: #86efac; }
        .stat.s-gold  .stat-icon { background: rgba(201,151,58,.15);  color: #fcd34d; }

        .stat-num { font-family: var(--ff-head); font-size: 2rem; font-weight: 800; color: #fff; line-height: 1; letter-spacing: -.03em; }
        .stat-num.sm { font-size: 1rem; padding-top: 7px; }
        .stat-lbl { font-size: .72rem; color: var(--text-muted); margin-top: 4px; font-weight: 500; font-family: var(--ff-mono); letter-spacing: .04em; text-transform: uppercase; }

        /* ── PANEL ── */
        .panel { background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; backdrop-filter: blur(12px); overflow: hidden; animation: fadeSlide .4s .16s ease both; }

        .panel-head { background: linear-gradient(135deg, rgba(15,32,53,.9) 0%, rgba(26,60,94,.8) 55%, rgba(45,106,159,.6) 100%); border-bottom: 1px solid rgba(255,255,255,.1); padding: 20px 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .panel-head-left { display: flex; align-items: center; gap: 14px; }
        .panel-head-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.9); font-size: 15px; flex-shrink: 0; }
        .panel-head-title { font-family: var(--ff-head); font-size: .95rem; font-weight: 700; color: #fff; }
        .panel-head-sub   { font-size: .7rem; color: rgba(255,255,255,.38); margin-top: 2px; }
        .count-pill { background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); color: #fff; border-radius: 20px; padding: 5px 18px; font-size: .8rem; font-weight: 800; font-family: var(--ff-head); }

        /* Toolbar */
        .toolbar { padding: 14px 24px; background: rgba(255,255,255,.03); border-bottom: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .search-box { position: relative; flex: 1; min-width: 220px; max-width: 440px; }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; pointer-events: none; }
        .search-box input { width: 100%; padding: 9px 14px 9px 38px; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .875rem; font-family: var(--ff-body); color: #fff; background: rgba(255,255,255,.06); outline: none; transition: border-color .2s, box-shadow .2s; }
        .search-box input::placeholder { color: rgba(255,255,255,.28); }
        .search-box input:focus { border-color: rgba(61,130,191,.6); box-shadow: 0 0 0 3px rgba(45,106,159,.2); }

        .filter-pills { display: flex; align-items: center; gap: 6px; }
        .filter-pill { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: 20px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.05); font-size: .73rem; font-weight: 600; color: rgba(255,255,255,.5); cursor: pointer; transition: all .18s; font-family: var(--ff-body); white-space: nowrap; }
        .filter-pill:hover      { border-color: rgba(61,130,191,.5); color: #7dc4f8; background: rgba(61,130,191,.12); }
        .filter-pill.fp-all     { background: rgba(45,106,159,.4);   color: #fff;    border-color: rgba(61,130,191,.5); }
        .filter-pill.fp-pending { background: rgba(248,113,113,.15); color: #fca5a5; border-color: rgba(248,113,113,.3); }
        .filter-pill.fp-updated { background: rgba(74,222,128,.15);  color: #86efac; border-color: rgba(74,222,128,.3); }

        .toolbar-right { margin-left: auto; }
        .btn-export { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: rgba(74,222,128,.2); color: #86efac; border: 1px solid rgba(74,222,128,.3); border-radius: 10px; font-size: .82rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; }
        .btn-export:hover  { background: rgba(74,222,128,.3); transform: translateY(-1px); }
        .btn-export:active { transform: translateY(0); }

        /* ── AG GRID ── */
        #pwdGrid { width: 100%; height: 580px; }

        .ag-theme-alpine {
            --ag-font-family:                   'DM Sans', sans-serif;
            --ag-font-size:                     13.5px;
            --ag-background-color:              #ffffff;
            --ag-header-background-color:       #f0f2f5;
            --ag-header-foreground-color:       #000000;
            --ag-row-hover-color:               #eef4fb;
            --ag-selected-row-background-color: #d4e8f7;
            --ag-border-color:                  #dde4ee;
            --ag-odd-row-background-color:      #f8fafc;
            --ag-row-border-color:              #e8eef6;
            --ag-foreground-color:              #1e2940;
            --ag-secondary-foreground-color:    #5a6a85;
            --ag-disabled-foreground-color:     #8fa0b8;
            --ag-input-focus-border-color:      rgba(61,130,191,.6);
            --ag-range-selection-border-color:  rgba(61,130,191,.6);
        }

        .ag-theme-alpine .ag-header-cell-label { font-weight: 700; justify-content: center; font-family: var(--ff-mono); font-size: .64rem; letter-spacing: .1em; text-transform: uppercase; color: #000 !important; }
        .ag-theme-alpine .ag-cell { display: flex; align-items: center; justify-content: center; }
        .ag-theme-alpine .ag-cell, .ag-theme-alpine .ag-cell span, .ag-theme-alpine .ag-cell div { color: #1e2940 !important; }
        .ag-theme-alpine .ag-row { color: #1e2940 !important; }
        .ag-theme-alpine .ag-paging-panel { color: #5a6a85 !important; background: rgba(0,0,0,.03); border-top: 1px solid rgba(0,0,0,.07); }

        /* ── Cell components ── */
        .serial-num { font-weight: 700; font-size: .72rem; color: #5a6a85; width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; background: #e8eef6; border-radius: 6px; font-family: var(--ff-mono); }

        .name-cell { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 2px; padding-left: 4px; width: 100%; }
        .name-text { font-weight: 700; color: #1a3c5e; font-size: .875rem; line-height: 1.2; }
        .name-sub  { font-size: .67rem; color: #5a6a85; font-weight: 400; }

        .cnic-wrap { display: inline-flex; align-items: center; gap: 7px; background: #eef4fb; border: 1px solid #dde4ee; border-radius: 7px; padding: 4px 10px; }
        .cnic-icon { width: 16px; height: 16px; background: rgba(61,130,191,.3); border-radius: 3px; display: flex; align-items: center; justify-content: center; color: #7dc4f8; font-size: 8px; flex-shrink: 0; }
        .cnic-text { font-family: var(--ff-mono); font-size: .8rem; color: #1e2940; letter-spacing: .4px; }

        .district-tag { display: inline-flex; align-items: center; gap: 5px; background: rgba(201,151,58,.2); color: #92400e; border: 1px solid rgba(201,151,58,.3); border-radius: 20px; padding: 4px 12px; font-size: .74rem; font-weight: 700; }

        /* ── BOP Response cell ── */
        .bop-msg-cell {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: 4px;
            padding: 6px 4px;
            width: 100%;
        }

        .bop-msg-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(248,113,113,.12);
            color: #b91c1c;
            border: 1px solid rgba(248,113,113,.3);
            border-radius: 6px;
            padding: 3px 10px;
            font-size: .72rem;
            font-weight: 600;
            line-height: 1.4;
            max-width: 100%;
            white-space: normal;
            word-break: break-word;
        }

        .bop-msg-tag.single {
            background: rgba(248,113,113,.1);
        }

        .bop-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 20px;
            padding: 2px 9px;
            font-size: .66rem;
            font-weight: 700;
            font-family: var(--ff-mono);
            white-space: nowrap;
        }

        /* expand/collapse for multiple messages */
        .bop-expand-btn {
            background: none;
            border: none;
            color: #2563eb;
            font-size: .7rem;
            font-weight: 700;
            cursor: pointer;
            padding: 0;
            font-family: var(--ff-body);
            text-decoration: underline;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .bop-messages-list {
            display: flex;
            flex-direction: column;
            gap: 3px;
            width: 100%;
        }

        .bop-messages-list.collapsed .bop-msg-tag:nth-child(n+2) {
            display: none;
        }

        .badge-updated { display: inline-flex; align-items: center; gap: 5px; background: rgba(74,222,128,.15); color: #15803d; border: 1px solid rgba(74,222,128,.3); border-radius: 20px; padding: 5px 14px; font-size: .73rem; font-weight: 700; font-family: var(--ff-head); white-space: nowrap; }
        .badge-pending { display: inline-flex; align-items: center; gap: 5px; background: rgba(248,113,113,.15); color: #b91c1c; border: 1px solid rgba(248,113,113,.3); border-radius: 20px; padding: 5px 14px; font-size: .73rem; font-weight: 700; font-family: var(--ff-head); white-space: nowrap; }

        .edit-btn { display: inline-flex; align-items: center; gap: 6px; padding: 6px 15px; background: rgba(45,106,159,.35); color: #1d4ed8; border: 1px solid rgba(61,130,191,.4); border-radius: 8px; text-decoration: none; font-size: .76rem; font-weight: 700; font-family: var(--ff-body); transition: background .18s, transform .1s; }
        .edit-btn:hover  { background: rgba(45,106,159,.55); transform: translateY(-1px); }
        .edit-btn:active { transform: translateY(0); }

        /* Panel footer */
        .panel-foot { padding: 13px 28px; background: rgba(255,255,255,.02); border-top: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .foot-left { display: flex; align-items: center; gap: 10px; font-size: .8rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .foot-divider { width: 1px; height: 14px; background: rgba(255,255,255,.12); }
        .legend { display: flex; align-items: center; gap: 14px; }
        .legend-item { display: flex; align-items: center; gap: 5px; font-size: .72rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .legend-dot { width: 8px; height: 8px; border-radius: 50%; }
        .legend-dot.updated { background: #4ade80; }
        .legend-dot.pending { background: #f87171; }
        .foot-chip { display: inline-flex; align-items: center; gap: 5px; background: rgba(201,151,58,.12); color: rgba(255,204,0,.7); border: 1px solid rgba(201,151,58,.25); border-radius: 20px; padding: 4px 13px; font-size: .72rem; font-weight: 600; }

        .bg-blob-gold { position: fixed; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle, rgba(201,151,58,.08) 0%, transparent 65%); bottom: -100px; left: -80px; pointer-events: none; z-index: 0; }

        @keyframes fadeSlide { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 900px) { .stats-row { grid-template-columns: repeat(2,1fr); } .topbar-center { display: none; } }
        @media (max-width: 620px) { .toolbar { flex-direction: column; align-items: stretch; } .search-box { max-width: 100%; } .filter-pills { flex-wrap: wrap; } .toolbar-right { margin-left: 0; } .btn-export { justify-content: center; } #pwdGrid { height: 500px; } .legend { display: none; } }
        @media (max-width: 420px) { .stats-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="bg-blob-gold"></div>

    <header class="topbar">
        <a class="topbar-brand" href="#">
            <div class="brand-logo"><i class="fa fa-institution"></i></div>
            <div>
                <div class="brand-name">SWD Portal</div>
                <div class="brand-sub">Government of Punjab</div>
            </div>
        </a>
        <div class="topbar-center">
            <span>Dashboard</span>
            <span class="sep">/</span>
            <span class="active">BOP Issue Tracker</span>
        </div>
        <div class="topbar-right">
            <div class="live-badge"><span class="live-dot"></span> Live</div>
        </div>
    </header>

    <main class="page">

        @if(session('message'))
            <div class="alert-success">
                <i class="fa fa-check-circle"></i>
                {{ session('message') }}
            </div>
        @endif

        <div class="hero">
            <div class="hero-eyebrow"><span class="dot"></span> Flagged for Review</div>
            <h1 class="hero-title">BOP Issues &mdash; <span class="accent">PWDs</span></h1>
            <p class="hero-desc">Persons with Disabilities whose account responses returned errors. Review each record, apply corrections, and mark as resolved.</p>
        </div>

        <div class="stats-row">
            <div class="stat s-blue">
                <div class="stat-icon"><i class="fa fa-users"></i></div>
                <div class="stat-num">{{ $count }}</div>
                <div class="stat-lbl">Total Flagged Records</div>
            </div>
            <div class="stat s-red">
                <div class="stat-icon"><i class="fa fa-clock-o"></i></div>
                <div class="stat-num" id="pendingCount">—</div>
                <div class="stat-lbl">Pending Review</div>
            </div>
            <div class="stat s-green">
                <div class="stat-icon"><i class="fa fa-check-circle"></i></div>
                <div class="stat-num" id="updatedCount">—</div>
                <div class="stat-lbl">Updated &amp; Resolved</div>
            </div>
            <div class="stat s-gold">
                <div class="stat-icon"><i class="fa fa-file-excel-o"></i></div>
                <div class="stat-num sm">Export</div>
                <div class="stat-lbl">Download as Excel</div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-table"></i></div>
                    <div>
                        <div class="panel-head-title">BOP Issue Records</div>
                        <div class="panel-head-sub">All non-200 BOP responses excluding transient errors</div>
                    </div>
                </div>
                <span class="count-pill">{{ $count }} Records</span>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="gridSearch" placeholder="Search by Name, CNIC, District, Tehsil or BOP Response…" />
                </div>
                <div class="filter-pills">
                    <button class="filter-pill fp-all"  id="fpAll"     onclick="applyFilter('all')"><i class="fa fa-list"></i> All</button>
                    <button class="filter-pill"         id="fpPending" onclick="applyFilter('pending')"><i class="fa fa-clock-o"></i> Pending</button>
                    <button class="filter-pill"         id="fpUpdated" onclick="applyFilter('updated')"><i class="fa fa-check"></i> Updated</button>
                </div>
                <div class="toolbar-right">
                    <button class="btn-export" id="exportBtn">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </button>
                </div>
            </div>

            <div id="pwdGrid" class="ag-theme-alpine"></div>

            <div class="panel-foot">
                <div class="foot-left">
                    <i class="fa fa-database" style="color:var(--text-muted)"></i>
                    <span id="recordsInfo">Total Records: {{ $count }}</span>
                    <span class="foot-divider"></span>
                    <div class="legend">
                        <div class="legend-item"><span class="legend-dot updated"></span> Updated</div>
                        <div class="legend-item"><span class="legend-dot pending"></span> Pending</div>
                    </div>
                </div>
                <div class="foot-chip">
                    <i class="fa fa-info-circle"></i> Excludes transient &amp; processing errors
                </div>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/dist/ag-grid-community.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        var rawData  = @json($responses->values());
        var editBase = '{{ url("sed-issues") }}';
        /**
         * Community-compatible "value list" filter (better UI).
         * Checkbox list of distinct values from rows + search + select all/clear.
         */
        function ValueListFilter() {}
        ValueListFilter.prototype.init = function(params) {
            this.params = params;
            this.field = (params.colDef && params.colDef.field) ? params.colDef.field : null;
            this.maxValues = 500; // safety for very high-cardinality columns
            this.selectedSet = Object.create(null); // value -> true

            this.eGui = document.createElement('div');
            this.eGui.style.cssText = 'padding:10px;min-width:260px;max-width:320px;font-family:DM Sans, sans-serif;';

            var head = document.createElement('div');
            head.style.cssText = 'display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;';

            var title = document.createElement('div');
            title.style.cssText = 'font-weight:800;font-size:12px;color:#1e2940;letter-spacing:.02em;';
            title.textContent = (params.colDef && params.colDef.headerName ? params.colDef.headerName : 'Filter');

            this.eMeta = document.createElement('div');
            this.eMeta.style.cssText = 'font-size:11px;color:#5a6a85;';

            head.appendChild(title);
            head.appendChild(this.eMeta);
            this.eGui.appendChild(head);

            this.eSearch = document.createElement('input');
            this.eSearch.type = 'text';
            this.eSearch.placeholder = 'Search values…';
            this.eSearch.style.cssText = 'width:100%;padding:8px 10px;border:1px solid #dde4ee;border-radius:10px;outline:none;margin-bottom:8px;font-size:13px;';
            this.eGui.appendChild(this.eSearch);

            var chipRow = document.createElement('div');
            chipRow.style.cssText = 'display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;';

            this.eSelectAll = document.createElement('button');
            this.eSelectAll.type = 'button';
            this.eSelectAll.textContent = 'Select all';
            this.eSelectAll.style.cssText = 'padding:6px 10px;border-radius:999px;border:1px solid #dde4ee;background:#fff;cursor:pointer;font-weight:800;font-size:12px;color:#1e2940;';

            this.eClear = document.createElement('button');
            this.eClear.type = 'button';
            this.eClear.textContent = 'Clear';
            this.eClear.style.cssText = 'padding:6px 10px;border-radius:999px;border:1px solid #dde4ee;background:#fff;cursor:pointer;font-weight:800;font-size:12px;color:#1e2940;';

            chipRow.appendChild(this.eSelectAll);
            chipRow.appendChild(this.eClear);
            this.eGui.appendChild(chipRow);

            this.eList = document.createElement('div');
            this.eList.style.cssText = 'border:1px solid #dde4ee;border-radius:12px;max-height:260px;overflow:auto;padding:6px;background:#fff;';
            this.eGui.appendChild(this.eList);

            var btnRow = document.createElement('div');
            btnRow.style.cssText = 'display:flex;gap:8px;margin-top:10px;justify-content:flex-end;';

            this.eReset = document.createElement('button');
            this.eReset.type = 'button';
            this.eReset.textContent = 'Reset';
            this.eReset.style.cssText = 'padding:7px 12px;border-radius:10px;border:1px solid #dde4ee;background:#fff;cursor:pointer;font-weight:800;font-size:12px;';

            this.eApply = document.createElement('button');
            this.eApply.type = 'button';
            this.eApply.textContent = 'Apply';
            this.eApply.style.cssText = 'padding:7px 12px;border-radius:10px;border:1px solid rgba(61,130,191,.45);background:rgba(61,130,191,.12);cursor:pointer;font-weight:900;font-size:12px;color:#1d4ed8;';

            btnRow.appendChild(this.eReset);
            btnRow.appendChild(this.eApply);
            this.eGui.appendChild(btnRow);

            this.rebuildValues();
            this.renderList('');

            this.eSearch.addEventListener('input', function() {
                this.renderList(this.eSearch.value);
            }.bind(this));

            this.eSelectAll.addEventListener('click', function() {
                this.visibleValues.forEach(function(v) { this.selectedSet[v] = true; }, this);
                this.renderList(this.eSearch.value);
            }.bind(this));

            this.eClear.addEventListener('click', function() {
                this.selectedSet = Object.create(null);
                this.renderList(this.eSearch.value);
            }.bind(this));

            this.eReset.addEventListener('click', function() {
                this.selectedSet = Object.create(null);
                if (this.eSearch) this.eSearch.value = '';
                this.renderList('');
                this.params.filterChangedCallback();
            }.bind(this));

            this.eApply.addEventListener('click', function() {
                this.params.filterChangedCallback();
                if (this.params && this.params.hidePopup) this.params.hidePopup();
            }.bind(this));
        };

        ValueListFilter.prototype.getGui = function() { return this.eGui; };
        ValueListFilter.prototype.isFilterActive = function() {
            for (var k in this.selectedSet) return true;
            return false;
        };
        ValueListFilter.prototype.doesFilterPass = function(params) {
            if (!this.isFilterActive()) return true;
            var v = (params.data && this.field in params.data) ? params.data[this.field] : null;
            if (v === null || v === undefined || v === '') v = '—';
            v = String(v);
            return !!this.selectedSet[v];
        };
        ValueListFilter.prototype.getModel = function() {
            var values = [];
            for (var k in this.selectedSet) values.push(k);
            return values.length ? { values: values } : null;
        };
        ValueListFilter.prototype.setModel = function(model) {
            this.selectedSet = Object.create(null);
            if (model && model.values && model.values.length) {
                model.values.forEach(function(v) { this.selectedSet[String(v)] = true; }, this);
            }
            if (this.renderList) this.renderList(this.eSearch ? this.eSearch.value : '');
        };
        ValueListFilter.prototype.onNewRowsLoaded = function() {
            this.rebuildValues();
            if (this.renderList) this.renderList(this.eSearch ? this.eSearch.value : '');
        };
        ValueListFilter.prototype.rebuildValues = function() {
            if (!this.params || !this.params.api || !this.field) {
                this.allValues = [];
                return;
            }
            var set = Object.create(null);
            this.params.api.forEachNode(function(n) {
                if (!n || !n.data) return;
                var v = n.data[this.field];
                if (v === null || v === undefined || v === '') v = '—';
                v = String(v);
                set[v] = true;
            }.bind(this));
            this.allValues = Object.keys(set).sort(function(a,b){ return a.localeCompare(b); });
        };
        ValueListFilter.prototype.renderList = function(filterText) {
            var ft = (filterText || '').toLowerCase();
            var values = ft
                ? this.allValues.filter(function(v){ return v.toLowerCase().indexOf(ft) !== -1; })
                : this.allValues.slice();

            var total = values.length;
            if (values.length > this.maxValues) values = values.slice(0, this.maxValues);

            this.visibleValues = values;
            if (this.eMeta) {
                this.eMeta.textContent = (total > this.maxValues)
                    ? ('Showing ' + this.maxValues + ' of ' + total)
                    : (total + ' values');
            }

            this.eList.innerHTML = '';
            if (!values.length) {
                var empty = document.createElement('div');
                empty.style.cssText = 'padding:10px;color:#5a6a85;font-size:12px;';
                empty.textContent = 'No values found';
                this.eList.appendChild(empty);
                return;
            }

            values.forEach(function(v) {
                var row = document.createElement('label');
                row.style.cssText = 'display:flex;align-items:center;gap:10px;padding:7px 8px;border-radius:10px;cursor:pointer;';
                row.addEventListener('mouseenter', function(){ row.style.background = 'rgba(61,130,191,.08)'; });
                row.addEventListener('mouseleave', function(){ row.style.background = 'transparent'; });

                var cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.checked = !!this.selectedSet[v];
                cb.addEventListener('change', function() {
                    if (cb.checked) this.selectedSet[v] = true;
                    else delete this.selectedSet[v];
                }.bind(this));

                var txt = document.createElement('div');
                txt.style.cssText = 'font-size:13px;color:#1e2940;line-height:1.3;word-break:break-word;';
                txt.textContent = v;

                row.appendChild(cb);
                row.appendChild(txt);
                this.eList.appendChild(row);
            }, this);
        };

        function parseDmyDate(value) {
            if (!value) return null;
            var parts = value.split('-');
            if (parts.length !== 3) return null;
            return new Date(parts[2], parts[1] - 1, parts[0]);
        }

        function computeCurrentStatus(editTimestamp, bopTimestamp) {
            if (!editTimestamp) {
                return 'Pending';
            }
            if (!bopTimestamp) {
                return 'Updated';
            }
            var editDate = new Date(editTimestamp.replace(' ', 'T'));
            var rejectedDate = new Date(bopTimestamp.replace(' ', 'T'));
            return rejectedDate > editDate ? 'Rejected after update' : 'Updated';
        }

        var rowData = rawData.map(function(item, idx) {
            return {
                serial:                    idx + 1,
                name:                      item.name          || 'N/A',
                cnic:                      item.cnic          || 'N/A',
                district:                  item.district      || 'N/A',
                tehsil:                    item.tehsil        || 'N/A',
                school:                    item.school        || 'N/A',
                last_edit_date:            item.last_edit_date || 'N/A',
                last_edit_timestamp:       item.last_edit_timestamp || null,
                bop_response_timestamp:    item.bop_response_timestamp || null,
                bop_response_updated_at:   item.bop_response_updated_at || null,
                bop_messages:              item.bop_messages  || '',
                failure_count:             item.failure_count || 0,
                is_updated:                item.is_updated    || 0,
                current_status:            computeCurrentStatus(item.last_edit_timestamp, item.bop_response_timestamp),
                pwdpinfos_id:              item.pwdpinfos_id  || null
            };
        });

        document.getElementById('pendingCount').textContent =
            rowData.filter(function(r){ return r.current_status !== 'Updated'; }).length;
        document.getElementById('updatedCount').textContent =
            rowData.filter(function(r){ return r.current_status === 'Updated'; }).length;

        /* ── Column definitions ── */
        var columnDefs = [
            {
                headerName: '#', field: 'serial',
                width: 72, minWidth: 60, maxWidth: 84,
                pinned: 'left', sortable: false, filter: false,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.style.cssText = 'display:flex;align-items:center;justify-content:center;height:100%';
                    var s = document.createElement('span');
                    s.className = 'serial-num';
                    s.textContent = p.value;
                    w.appendChild(s);
                    return w;
                }
            },
            {
                headerName: 'Name', field: 'name',
                flex: 1.8, minWidth: 180,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'name-cell';
                    w.innerHTML =
                        '<span class="name-text">' + (p.value || 'N/A') + '</span>' +
                        '<span class="name-sub">Beneficiary</span>';
                    return w;
                }
            },
            {
                headerName: 'CNIC', field: 'cnic',
                flex: 1.4, minWidth: 155,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'cnic-wrap';
                    w.innerHTML =
                        '<div class="cnic-icon"><i class="fa fa-id-card"></i></div>' +
                        '<span class="cnic-text">' + (p.value || 'N/A') + '</span>';
                    return w;
                }
            },
            {
                headerName: 'District', field: 'district',
                flex: 1.2, minWidth: 130,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') {
                        return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">Not set</span>';
                    }
                    var s = document.createElement('span');
                    s.className = 'district-tag';
                    s.innerHTML = '<i class="fa fa-map-marker" style="font-size:9px;"></i> ' + p.value;
                    return s;
                }
            },
            {
                headerName: 'Tehsil', field: 'tehsil',
                flex: 1.2, minWidth: 130,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') {
                        return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">Not set</span>';
                    }
                    var s = document.createElement('span');
                    s.className = 'district-tag';
                    s.innerHTML = '<i class="fa fa-map-pin" style="font-size:9px;"></i> ' + p.value;
                    return s;
                }
            },
            {
                headerName: 'Institute', field: 'school',
                flex: 1.3, minWidth: 140,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#8fa0b8;font-size:.8rem;font-style:italic;">N/A</span>';
                    return '<span style="font-size:.84rem;color:#1e2940;">' + p.value + '</span>';
                }
            },
            {
                headerName: 'Updated At', field: 'last_edit_date',
                width: 140, minWidth: 120, maxWidth: 160,
                sortable: true, filter: ValueListFilter, resizable: true,
                cellRenderer: function(p) {
                    return '<span style="font-size:.84rem;color:#1e2940;">' + (p.value || 'N/A') + '</span>';
                }
            },
            {
                headerName: 'BOP Response Time', field: 'bop_response_updated_at',
                width: 190, minWidth: 160, maxWidth: 220,
                sortable: true, filter: ValueListFilter, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value) {
                        return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">No reject time</span>';
                    }
                    return '<div style="text-align:left;line-height:1.2;">' +
                        '<span style="display:block;font-weight:700;color:#1e2940;">BOP Rejected</span>' +
                        '<span style="display:block;font-size:.78rem;color:#5a6a85;">' + p.value + '</span>' +
                        '</div>';
                }
            },
            {
                /* ── BOP RESPONSE COLUMN ── */
                headerName: 'BOP Response',
                field: 'bop_messages',
                flex: 2.6,
                minWidth: 260,
                filter: ValueListFilter,
                sortable: true,
                resizable: true,
                autoHeight: true,
                wrapText: true,
                cellRenderer: function(p) {
                    var raw   = p.value || '';
                    var count = p.data.failure_count || 0;

                    if (!raw) {
                        return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">No message</span>';
                    }

                    // Split on the separator used in GROUP_CONCAT
                    var msgs = raw.split(' | ').map(function(m){ return m.trim(); }).filter(Boolean);

                    var wrapper = document.createElement('div');
                    wrapper.className = 'bop-msg-cell';

                    // Failure count badge (only when >1 failure)
                    if (count > 1) {
                        var badge = document.createElement('span');
                        badge.className = 'bop-count-badge';
                        badge.innerHTML = '<i class="fa fa-exclamation-circle" style="font-size:9px;"></i> ' + count + ' failure' + (count !== 1 ? 's' : '');
                        wrapper.appendChild(badge);
                    }

                    // Messages list
                    var list = document.createElement('div');
                    list.className = 'bop-messages-list' + (msgs.length > 2 ? ' collapsed' : '');

                    msgs.forEach(function(msg) {
                        var tag = document.createElement('span');
                        tag.className = 'bop-msg-tag' + (msgs.length === 1 ? ' single' : '');
                        tag.innerHTML = '<i class="fa fa-times-circle" style="font-size:9px;flex-shrink:0;"></i> ' + msg;
                        tag.title = msg;
                        list.appendChild(tag);
                    });

                    wrapper.appendChild(list);

                    // Show more / less toggle for >2 messages
                    if (msgs.length > 2) {
                        var toggle = document.createElement('button');
                        toggle.className = 'bop-expand-btn';
                        toggle.innerHTML = '<i class="fa fa-chevron-down" style="font-size:9px;"></i> +' + (msgs.length - 2) + ' more';
                        toggle.addEventListener('click', function() {
                            if (list.classList.contains('collapsed')) {
                                list.classList.remove('collapsed');
                                toggle.innerHTML = '<i class="fa fa-chevron-up" style="font-size:9px;"></i> Show less';
                            } else {
                                list.classList.add('collapsed');
                                toggle.innerHTML = '<i class="fa fa-chevron-down" style="font-size:9px;"></i> +' + (msgs.length - 2) + ' more';
                            }
                        });
                        wrapper.appendChild(toggle);
                    }

                    return wrapper;
                }
            },
            {
                headerName: 'Status', field: 'current_status',
                width: 185, minWidth: 160, maxWidth: 200,
                sortable: true, filter: ValueListFilter, resizable: false,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.style.cssText = 'display:flex;align-items:center;justify-content:center;height:100%';
                    if (p.value === 'Updated') {
                        w.innerHTML = '<span class="badge-updated"><i class="fa fa-check-circle"></i> Updated</span>';
                    } else if (p.value === 'Rejected after update') {
                        w.innerHTML = '<span class="badge-pending"><i class="fa fa-exclamation-circle"></i> Rejected again</span>';
                    } else {
                        w.innerHTML = '<span class="badge-pending"><i class="fa fa-hourglass-half"></i> Pending</span>';
                    }
                    return w;
                }
            },
            {
                headerName: 'Action', field: 'action',
                width: 100, minWidth: 90, maxWidth: 115,
                sortable: false, filter: false, resizable: false,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.style.cssText = 'display:flex;align-items:center;justify-content:center;height:100%';
                    var a = document.createElement('a');
                    a.className = 'edit-btn';
                    a.innerHTML = '<i class="fa fa-pencil"></i> Edit';
                    var id = p.data.pwdpinfos_id;
                    if (id) {
                        a.href = editBase + '/' + id;
                    } else {
                        a.href = '#';
                        a.addEventListener('click', function(e){
                            e.preventDefault();
                            alert('Cannot open record — missing identifier.');
                        });
                    }
                    w.appendChild(a);
                    return w;
                }
            }
        ];

        var gridOptions = {
            columnDefs: columnDefs,
            rowData: rowData,
            defaultColDef: {
                sortable: true, filter: ValueListFilter, resizable: true,
                cellStyle: { display:'flex', alignItems:'center', justifyContent:'center' }
            },
            pagination: true,
            paginationPageSize: 10,
            paginationPageSizeSelector: [5, 10, 20, 50, 100],
            animateRows: true,
            rowHeight: 64,
            headerHeight: 44,
            onGridReady:         function(p) { p.api.sizeColumnsToFit(); updateInfo(p.api); },
            onFilterChanged:     function(p) { updateInfo(p.api); },
            onPaginationChanged: function(p) { updateInfo(p.api); }
        };

        var gridApi = agGrid.createGrid(document.getElementById('pwdGrid'), gridOptions);

        function updateInfo(api) {
            var shown = api.getDisplayedRowCount(), total = rowData.length;
            document.getElementById('recordsInfo').textContent =
                shown === total
                    ? 'Total Records: ' + total
                    : 'Showing ' + shown + ' of ' + total + ' records';
        }

        /* Quick search — searches across all fields including bop_messages */
        document.getElementById('gridSearch').addEventListener('input', function() {
            gridApi.setGridOption('quickFilterText', this.value);
        });

        /* Filter pills */
        function applyFilter(type) {
            document.getElementById('fpAll').className     = 'filter-pill';
            document.getElementById('fpPending').className = 'filter-pill';
            document.getElementById('fpUpdated').className = 'filter-pill';

            if (type === 'all') {
                document.getElementById('fpAll').classList.add('fp-all');
                gridApi.setGridOption('rowData', rowData);
            } else if (type === 'pending') {
                document.getElementById('fpPending').classList.add('fp-pending');
                gridApi.setGridOption('rowData', rowData.filter(function(r){ return r.current_status !== 'Updated'; }));
            } else {
                document.getElementById('fpUpdated').classList.add('fp-updated');
                gridApi.setGridOption('rowData', rowData.filter(function(r){ return r.current_status === 'Updated'; }));
            }
        }

        /* Export — includes BOP Response column */
        document.getElementById('exportBtn').addEventListener('click', function() {
            var data = [['#', 'Name', 'CNIC', 'District', 'Tehsil', 'Institute', 'Updated At', 'BOP Response Time', 'BOP Response', 'Failures', 'Status']];
            var i = 1;
            gridApi.forEachNodeAfterFilterAndSort(function(node) {
                // Clean pipe-separated messages into comma-separated for Excel
                var msgs = (node.data.bop_messages || '').split(' | ').join(', ');
                data.push([
                    i++,
                    node.data.name,
                    node.data.cnic,
                    node.data.district,
                    node.data.tehsil,
                    node.data.school,
                    node.data.last_edit_date || 'N/A',
                    node.data.bop_response_updated_at ? 'BOP Rejected – ' + node.data.bop_response_updated_at : 'N/A',
                    msgs,
                    node.data.failure_count,
                    node.data.current_status || 'Pending'
                ]);
            });
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            ws['!cols'] = [{wch:5},{wch:32},{wch:18},{wch:22},{wch:20},{wch:25},{wch:18},{wch:55},{wch:10},{wch:12}];
            XLSX.utils.book_append_sheet(wb, ws, 'BOP Issues');
            var d = new Date();
            var ds = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
            XLSX.writeFile(wb, 'BOP_Issues_' + ds + '.xlsx');
        });

        window.addEventListener('resize', function(){
            setTimeout(function(){ gridApi.sizeColumnsToFit(); }, 100);
        });
    </script>

</body>
</html>