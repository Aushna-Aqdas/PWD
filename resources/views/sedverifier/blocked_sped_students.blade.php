<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Blocked SPED Students | SWD Portal</title>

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
            background: radial-gradient(circle, rgba(248,113,113,.12) 0%, transparent 65%);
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
        .live-dot { width: 6px; height: 6px; border-radius: 50%; background: #ef4444; animation: livePulse 1.8s infinite; }

        @keyframes livePulse {
            0%   { box-shadow: 0 0 0 0   rgba(248,113,113,.6); }
            70%  { box-shadow: 0 0 0 6px rgba(248,113,113,0); }
            100% { box-shadow: 0 0 0 0   rgba(248,113,113,0); }
        }

        .page { width: 100%; max-width: 1380px; padding: clamp(28px,4vw,52px) clamp(16px,3vw,40px) 60px; flex: 1; position: relative; z-index: 1; }

        .hero { margin-bottom: 24px; animation: fadeSlide .4s ease both; }
        .hero-eyebrow { display: inline-flex; align-items: center; gap: 7px; background: rgba(248,113,113,.1); color: rgba(255,255,255,.7); border: 1px solid rgba(248,113,113,.25); border-radius: 20px; padding: 5px 15px; font-size: .68rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 14px; font-family: var(--ff-mono); }
        .hero-eyebrow .dot { width: 5px; height: 5px; border-radius: 50%; background: #ef4444; }
        .hero-title { font-family: var(--ff-head); font-size: clamp(1.8rem,4vw,2.7rem); font-weight: 800; color: #fff; line-height: 1.06; letter-spacing: -.03em; }
        .hero-title .accent { background: linear-gradient(135deg, #fda4af, #ef4444); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero-desc { margin-top: 9px; font-size: .88rem; color: var(--text-sub); max-width: 620px; line-height: 1.65; }

        .panel { background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; backdrop-filter: blur(12px); overflow: hidden; animation: fadeSlide .4s .16s ease both; }
        .panel-head { background: linear-gradient(135deg, rgba(15,32,53,.9) 0%, rgba(84,26,26,.5) 55%, rgba(239,68,68,.4) 100%); border-bottom: 1px solid rgba(255,255,255,.1); padding: 20px 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .panel-head-left { display: flex; align-items: center; gap: 14px; }
        .panel-head-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.9); font-size: 15px; flex-shrink: 0; }
        .panel-head-title { font-family: var(--ff-head); font-size: .95rem; font-weight: 700; color: #fff; }
        .panel-head-sub   { font-size: .7rem; color: rgba(255,255,255,.38); margin-top: 2px; }
        .count-pill { background: rgba(248,113,113,.2); border: 1px solid rgba(248,113,113,.35); color: #fda4af; border-radius: 20px; padding: 5px 18px; font-size: .8rem; font-weight: 800; font-family: var(--ff-head); }
        .toolbar { padding: 14px 24px; background: rgba(255,255,255,.03); border-bottom: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .search-box { position: relative; flex: 1; min-width: 220px; max-width: 340px; }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; pointer-events: none; }
        .search-box input { width: 100%; padding: 9px 14px 9px 38px; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .875rem; font-family: var(--ff-body); color: #fff; background: rgba(255,255,255,.06); outline: none; transition: border-color .2s, box-shadow .2s; }
        .search-box input::placeholder { color: rgba(255,255,255,.28); }
        .search-box input:focus { border-color: rgba(248,113,113,.5); box-shadow: 0 0 0 3px rgba(248,113,113,.15); }
        .toolbar-right { margin-left: auto; display: flex; gap: 10px; }
        .btn-refresh { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; background: rgba(255,255,255,.06); color: rgba(255,255,255,.7); border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .82rem; font-weight: 600; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; text-decoration: none; }
        .btn-refresh:hover { background: rgba(255,255,255,.12); transform: translateY(-1px); }

        #blockedSpedGrid { width: 100%; height: 620px; }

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
        .info-chip { display: inline-flex; align-items: center; gap: 6px; background: #fef2f2; border: 1px solid #fdd7d7; border-radius: 7px; padding: 4px 10px; }
        .info-chip .dot { width: 6px; height: 6px; border-radius: 50%; background: #ef4444; }
        .panel-foot { padding: 13px 28px; background: rgba(255,255,255,.02); border-top: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .foot-left { display: flex; align-items: center; gap: 10px; font-size: .8rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .foot-divider { width: 1px; height: 14px; background: rgba(255,255,255,.12); }
        .foot-chip { display: inline-flex; align-items: center; gap: 5px; background: rgba(248,113,113,.12); color: #fda4af; border: 1px solid rgba(248,113,113,.25); border-radius: 20px; padding: 4px 13px; font-size: .72rem; font-weight: 600; }

        @keyframes fadeSlide { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="topbar-brand" href="{{ route('sed.verifier.dashboard') }}">
            <div class="brand-logo"><i class="fa fa-shield"></i></div>
            <div>
                <div class="brand-name">SWD Portal</div>
                <div class="brand-sub">SPED Blocked Students</div>
            </div>
        </a>
        <div class="topbar-center">
            <span class="active">Blocked SPED Cases</span>
            <span class="sep">•</span>
            <span>{{ $schoolName ?? 'School' }}</span>
        </div>
        <div class="topbar-right">
            <div class="live-badge"><span class="live-dot"></span>Live Records</div>
        </div>
    </header>

    <main class="page">
        <section class="hero">
            <div class="hero-eyebrow"><span class="dot"></span>SPED Verification</div>
            <h1 class="hero-title">Blocked SPED Students <span class="accent">Review</span></h1>
            <p class="hero-desc">This list contains SPED beneficiaries whose card/block status is currently marked as blocked for review.</p>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-ban"></i></div>
                    <div>
                        <div class="panel-head-title">Blocked SPED Student Records</div>
                        <div class="panel-head-sub">Filtered for your school and SPED beneficiaries</div>
                    </div>
                </div>
                <div class="count-pill">Total: {{ $totalCount }}</div>
            </div>
            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input id="blockedSearch" type="text" placeholder="Search by name, CNIC, district or phone..." />
                </div>
                <div class="toolbar-right">
                    <a href="{{ route('sed.verifier.sped.blocked.students') }}" class="btn-refresh"><i class="fa fa-refresh"></i> Refresh</a>
                </div>
            </div>
            <div id="blockedSpedGrid" class="ag-theme-alpine"></div>
            <div class="panel-foot">
                <div class="foot-left">
                    <span class="foot-chip"><i class="fa fa-database"></i> {{ $totalCount }} records</span>
                    <span class="foot-divider"></span>
                    <span>School filter: {{ $schoolName ?? 'N/A' }}</span>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/dist/ag-grid-community.min.js"></script>
    <script>
        const rowData = @json($blockedStudents);

        const gridOptions = {
            rowData,
            pagination: true,
            paginationPageSize: 20,
            domLayout: 'normal',
            defaultColDef: {
                sortable: true,
                filter: true,
                resizable: true,
                wrapText: true,
                autoHeight: true,
            },
            columnDefs: [
                {
                    headerName: 'Sr. No.',
                    valueGetter: 'node.rowIndex + 1',
                    width: 90,
                    cellClass: 'serial-num',
                    sortable: false,
                    filter: false,
                },
                {
                    headerName: 'Name',
                    field: 'name',
                    width: 220,
                    cellRenderer: params => {
                        const value = params.value || '';
                        const fname = params.data?.pwd_fname || '';
                        const lname = params.data?.pwd_lname || '';
                        const displayName = value || [fname, lname].filter(Boolean).join(' ');
                        return `<div class="name-cell"><div class="name-text">${displayName}</div><div class="name-sub">${params.data?.relationship || ''}</div></div>`;
                    }
                },
                {
                    headerName: 'Father/Spouse Name',
                    field: 'father_spouse_name',
                    width: 180,
                },
                {
                    headerName: 'CNIC',
                    field: 'cnic',
                    width: 170,
                    cellRenderer: params => `<span class="info-chip"><span class="dot"></span>${params.value || ''}</span>`,
                },
                {
                    headerName: 'Phone',
                    field: 'phone',
                    width: 150,
                },
                {
                    headerName: 'District',
                    field: 'district',
                    width: 160,
                },
                {
                    headerName: 'Tehsil',
                    field: 'tehsil',
                    width: 160,
                },
                {
                    headerName: 'Beneficiary Status',
                    field: 'beneficiary_status',
                    width: 170,
                },
                {
                    headerName: 'BVS Status',
                    field: 'bvsissue',
                    width: 170,
                },
                {
                    headerName: 'Remarks',
                    field: 'bvsremarks',
                    width: 220,
                },
                {
                    headerName: 'Temp Block',
                    field: 'temp_block',
                    width: 180,
                },
            ],
        };

        document.addEventListener('DOMContentLoaded', () => {
            const gridDiv = document.querySelector('#blockedSpedGrid');
            new agGrid.createGrid(gridDiv, gridOptions);

            const searchInput = document.querySelector('#blockedSearch');
            searchInput.addEventListener('input', (e) => {
                gridOptions.api.setQuickFilter(e.target.value);
            });
        });
    </script>
</body>
</html>
