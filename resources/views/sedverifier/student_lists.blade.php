<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SPED Student Lists | SWD Portal</title>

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
        .page { width: 100%; max-width: 1440px; padding: clamp(28px,4vw,52px) clamp(16px,3vw,40px) 60px; flex: 1; position: relative; z-index: 1; }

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
        .stat.s-blue::after   { background: linear-gradient(180deg, #7dc4f8, var(--blue-light)); }
        .stat.s-green::after  { background: linear-gradient(180deg, #86efac, var(--green-d)); }
        .stat.s-gold::after   { background: linear-gradient(180deg, #fcd34d, var(--gold)); }
        .stat.s-purple::after { background: linear-gradient(180deg, #c4b5fd, #7c3aed); }

        .stat-icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 12px; }
        .stat.s-blue   .stat-icon { background: rgba(61,130,191,.2);  color: #7dc4f8; }
        .stat.s-green  .stat-icon { background: rgba(74,222,128,.15);  color: #86efac; }
        .stat.s-gold   .stat-icon { background: rgba(201,151,58,.15);  color: #fcd34d; }
        .stat.s-purple .stat-icon { background: rgba(139,92,246,.15);  color: #c4b5fd; }

        .stat-num { font-family: var(--ff-head); font-size: 2rem; font-weight: 800; color: #fff; line-height: 1; letter-spacing: -.03em; }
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
        .search-box { position: relative; flex: 1; min-width: 220px; max-width: 400px; }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; pointer-events: none; }
        .search-box input { width: 100%; padding: 9px 14px 9px 38px; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .875rem; font-family: var(--ff-body); color: #fff; background: rgba(255,255,255,.06); outline: none; transition: border-color .2s, box-shadow .2s; }
        .search-box input::placeholder { color: rgba(255,255,255,.28); }
        .search-box input:focus { border-color: rgba(61,130,191,.6); box-shadow: 0 0 0 3px rgba(45,106,159,.2); }

        .filter-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }

        .filter-pill { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: 20px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.05); font-size: .73rem; font-weight: 600; color: rgba(255,255,255,.5); cursor: pointer; transition: all .18s; font-family: var(--ff-body); white-space: nowrap; }
        .filter-pill:hover       { border-color: rgba(61,130,191,.5); color: #7dc4f8; background: rgba(61,130,191,.12); }
        .filter-pill.fp-all      { background: rgba(45,106,159,.4);   color: #fff;    border-color: rgba(61,130,191,.5); }

        .toolbar-right { margin-left: auto; }
        .btn-export { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: rgba(74,222,128,.2); color: #86efac; border: 1px solid rgba(74,222,128,.3); border-radius: 10px; font-size: .82rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; }
        .btn-export:hover  { background: rgba(74,222,128,.3); transform: translateY(-1px); }
        .btn-export:active { transform: translateY(0); }

        .btn-add { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: rgba(59,130,246,.2); color: #60a5fa; border: 1px solid rgba(59,130,246,.3); border-radius: 10px; font-size: .82rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; text-decoration: none; }
        .btn-add:hover  { background: rgba(59,130,246,.3); transform: translateY(-1px); color: #60a5fa; }

        /* ── AG GRID ── */
        #studentsGrid { width: 100%; height: 580px; }

        .ag-theme-alpine {
            --ag-font-family:                  'DM Sans', sans-serif;
            --ag-font-size:                    13.5px;
            --ag-background-color:             #ffffff;
            --ag-header-background-color:      #f0f2f5;
            --ag-header-foreground-color:      #000000;
            --ag-row-hover-color:              #eef4fb;
            --ag-selected-row-background-color: #d4e8f7;
            --ag-border-color:                 #dde4ee;
            --ag-odd-row-background-color:     #f8fafc;
            --ag-row-border-color:             #e8eef6;
            --ag-foreground-color:             #1e2940;
            --ag-secondary-foreground-color:   #5a6a85;
            --ag-disabled-foreground-color:    #8fa0b8;
            --ag-input-focus-border-color:     rgba(61,130,191,.6);
            --ag-range-selection-border-color: rgba(61,130,191,.6);
        }

        .ag-theme-alpine .ag-header-cell-label { font-weight: 700; justify-content: center; font-family: var(--ff-mono); font-size: .63rem; letter-spacing: .08em; text-transform: uppercase; color: #000 !important; }
        .ag-theme-alpine .ag-cell { display: flex; align-items: center; justify-content: center; }
        .ag-theme-alpine .ag-cell, .ag-theme-alpine .ag-cell span, .ag-theme-alpine .ag-cell div { color: #1e2940 !important; }
        .ag-theme-alpine .ag-row { color: #1e2940 !important; }
        .ag-theme-alpine .ag-paging-panel { color: #5a6a85 !important; background: rgba(0,0,0,.03); border-top: 1px solid rgba(0,0,0,.07); }

        /* Cell components */
        .serial-num { font-weight: 700; font-size: .72rem; color: #5a6a85; width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; background: #e8eef6; border-radius: 6px; font-family: var(--ff-mono); }

        .name-cell { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 2px; padding-left: 4px; width: 100%; }
        .name-text { font-weight: 700; color: #1a3c5e; font-size: .875rem; line-height: 1.2; }
        .name-sub  { font-size: .67rem; color: #5a6a85; font-weight: 400; }

        .cnic-wrap { display: inline-flex; align-items: center; gap: 7px; background: #eef4fb; border: 1px solid #dde4ee; border-radius: 7px; padding: 4px 10px; }
        .cnic-icon { width: 16px; height: 16px; background: rgba(61,130,191,.3); border-radius: 3px; display: flex; align-items: center; justify-content: center; color: #7dc4f8; font-size: 8px; flex-shrink: 0; }
        .cnic-text { font-family: var(--ff-mono); font-size: .8rem; color: #1e2940; letter-spacing: .4px; }

        .district-tag { display: inline-flex; align-items: center; gap: 5px; background: rgba(201,151,58,.2); color: #92400e; border: 1px solid rgba(201,151,58,.3); border-radius: 20px; padding: 4px 12px; font-size: .74rem; font-weight: 700; }

        .phone-wrap { display: inline-flex; align-items: center; gap: 6px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 7px; padding: 4px 10px; }
        .phone-icon { color: #22c55e; font-size: 10px; }

        .panel-foot { padding: 13px 28px; background: rgba(255,255,255,.02); border-top: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .foot-left { display: flex; align-items: center; gap: 10px; font-size: .8rem; color: rgba(255,255,255,.35); font-weight: 500; }

        .bg-blob-gold { position: fixed; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle, rgba(201,151,58,.08) 0%, transparent 65%); bottom: -100px; left: -80px; pointer-events: none; z-index: 0; }

        @keyframes fadeSlide { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 1100px) { .stats-row { grid-template-columns: repeat(2,1fr); } }
        @media (max-width: 900px)  { .topbar-center { display: none; } }
        @media (max-width: 620px)  { .toolbar { flex-direction: column; align-items: stretch; } .search-box { max-width: 100%; } .toolbar-right { margin-left: 0; } .btn-export, .btn-add { justify-content: center; } #studentsGrid { height: 500px; } }
        @media (max-width: 420px)  { .stats-row { grid-template-columns: 1fr; } }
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
            <span class="active">SPED Student Lists</span>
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
            <div class="hero-eyebrow"><span class="dot"></span> Registered Students</div>
            <h1 class="hero-title">SPED <span class="accent">Student Lists</span></h1>
            <p class="hero-desc">Complete list of all registered SPED students with their basic information.</p>
        </div>

        <!-- Stats Row -->
        <div class="stats-row">
            <div class="stat s-blue">
                <div class="stat-icon"><i class="fa fa-users"></i></div>
                <div class="stat-num">{{ $totalStudents }}</div>
                <div class="stat-lbl">Total Students</div>
            </div>
            <div class="stat s-green">
                <div class="stat-icon"><i class="fa fa-venus-mars"></i></div>
                <div class="stat-num">{{ $maleCount ?? 0 }}</div>
                <div class="stat-lbl">Male Students</div>
            </div>
            <div class="stat s-gold">
                <div class="stat-icon"><i class="fa fa-female"></i></div>
                <div class="stat-num">{{ $femaleCount ?? 0 }}</div>
                <div class="stat-lbl">Female Students</div>
            </div>
            <div class="stat s-purple">
                <div class="stat-icon"><i class="fa fa-building"></i></div>
                <div class="stat-num">{{ $districtCount ?? 0 }}</div>
                <div class="stat-lbl">Districts Covered</div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-table"></i></div>
                    <div>
                        <div class="panel-head-title">Student Records</div>
                        <div class="panel-head-sub">Complete list of SPED registered students</div>
                    </div>
                </div>
                <span class="count-pill">{{ $totalStudents }} Records</span>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="gridSearch" placeholder="Search by CNIC, Name, District, Tehsil or Phone…" />
                </div>

                <div class="filter-pills">
                    <button class="filter-pill fp-all" id="fpAll" onclick="applyFilter('all')">
                        <i class="fa fa-list"></i> All
                    </button>
                </div>

                <div class="toolbar-right">
                    <a href="{{ route('sed.verifier.create') }}" class="btn-add">
                        <i class="fa fa-plus"></i> Add New
                    </a>
                    <button class="btn-export" id="exportBtn">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </button>
                </div>
            </div>

            <div id="studentsGrid" class="ag-theme-alpine"></div>

            <div class="panel-foot">
                <div class="foot-left">
                    <i class="fa fa-database" style="color:var(--text-muted)"></i>
                    <span id="recordsInfo">Total Records: {{ $totalStudents }}</span>
                </div>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/dist/ag-grid-community.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        var rawData = @json($students);
        var studentsData = rawData.map(function(item, idx) {
            return {
                serial: idx + 1,
                cnic: item.cnic || 'N/A',
                name: (item.firstname || '') + ' ' + (item.lastname || ''),
                district: item.district_name || 'N/A',
                tehsil: item.tehsil_name || 'N/A',
                phone: item.phone || 'N/A'
            };
        });

        // Column definitions - only CNIC, Name, District, Tehsil, Phone
        var columnDefs = [
            {
                headerName: '#', field: 'serial',
                width: 68, minWidth: 60, maxWidth: 80,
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
                headerName: 'CNIC', field: 'cnic',
                flex: 1.4, minWidth: 150,
                filter: 'agTextColumnFilter', sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var val = p.value || 'N/A';
                    var w = document.createElement('div');
                    w.className = 'cnic-wrap';
                    w.innerHTML = '<div class="cnic-icon"><i class="fa fa-id-card"></i></div>' +
                                  '<span class="cnic-text">' + val + '</span>';
                    return w;
                }
            },
            {
                headerName: 'Name', field: 'name',
                flex: 1.8, minWidth: 170,
                filter: 'agTextColumnFilter', sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'name-cell';
                    w.innerHTML = '<span class="name-text">' + (p.value || 'N/A') + '</span>' +
                                  '<span class="name-sub">Beneficiary</span>';
                    return w;
                }
            },
            {
                headerName: 'District', field: 'district',
                flex: 1.2, minWidth: 130,
                filter: 'agTextColumnFilter', sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">Not set</span>';
                    var s = document.createElement('span');
                    s.className = 'district-tag';
                    s.innerHTML = '<i class="fa fa-map-marker" style="font-size:9px;"></i> ' + p.value;
                    return s;
                }
            },
            {
                headerName: 'Tehsil', field: 'tehsil',
                flex: 1.2, minWidth: 130,
                filter: 'agTextColumnFilter', sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">Not set</span>';
                    var s = document.createElement('span');
                    s.className = 'district-tag';
                    s.innerHTML = '<i class="fa fa-map-pin" style="font-size:9px;"></i> ' + p.value;
                    return s;
                }
            },
            {
                headerName: 'Phone', field: 'phone',
                flex: 1.1, minWidth: 130,
                filter: 'agTextColumnFilter', sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var val = p.value || 'N/A';
                    var w = document.createElement('div');
                    w.className = 'phone-wrap';
                    w.innerHTML = '<i class="fa fa-phone phone-icon"></i>' +
                                  '<span style="font-size:.85rem;color:#1e2940;">' + val + '</span>';
                    return w;
                }
            }
        ];

        var gridOptions = {
            columnDefs: columnDefs,
            rowData: studentsData,
            defaultColDef: {
                sortable: true,
                filter: 'agTextColumnFilter',
                resizable: true,
                cellStyle: function(params) {
                    return { display: 'flex', alignItems: 'center', justifyContent: 'center' };
                }
            },
            pagination: true,
            paginationPageSize: 10,
            paginationPageSizeSelector: [5, 10, 20, 50, 100],
            animateRows: true,
            rowHeight: 56,
            headerHeight: 44,
            onGridReady: function(p) { 
                p.api.sizeColumnsToFit(); 
                updateInfo(p.api); 
            },
            onFilterChanged: function(p) { 
                updateInfo(p.api); 
            },
            onPaginationChanged: function(p) { 
                updateInfo(p.api); 
            }
        };

        var gridApi = agGrid.createGrid(document.getElementById('studentsGrid'), gridOptions);

        function updateInfo(api) {
            var shown = api.getDisplayedRowCount();
            var total = studentsData.length;
            document.getElementById('recordsInfo').textContent = 
                shown === total ? 'Total Records: ' + total : 'Showing ' + shown + ' of ' + total + ' records';
        }

        // Quick search
        document.getElementById('gridSearch').addEventListener('input', function() {
            gridApi.setGridOption('quickFilterText', this.value);
        });

        // Filter pills (just all filter for now)
        function applyFilter(type) {
            if (type === 'all') {
                gridApi.setGridOption('rowData', studentsData);
            }
        }

        // Export to Excel
        document.getElementById('exportBtn').addEventListener('click', function() {
            var data = [['#', 'CNIC', 'Name', 'District', 'Tehsil', 'Phone Number']];
            var displayedRows = [];
            gridApi.forEachNodeAfterFilterAndSort(function(node) {
                displayedRows.push(node.data);
            });
            
            displayedRows.forEach(function(row, idx) {
                data.push([
                    idx + 1,
                    row.cnic,
                    row.name,
                    row.district,
                    row.tehsil,
                    row.phone
                ]);
            });
            
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            ws['!cols'] = [{wch:5}, {wch:18}, {wch:30}, {wch:20}, {wch:20}, {wch:15}];
            XLSX.utils.book_append_sheet(wb, ws, 'SPED Students');
            var d = new Date();
            var ds = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
            XLSX.writeFile(wb, 'SPED_Students_' + ds + '.xlsx');
        });

        window.addEventListener('resize', function(){
            setTimeout(function(){ gridApi.sizeColumnsToFit(); }, 100);
        });
    </script>

</body>
</html>