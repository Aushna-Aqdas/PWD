{{-- studentsaccount.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Accounts Opened | SWD Portal</title>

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
        .stats-row { display: grid; grid-template-columns: repeat(5,minmax(0,1fr)); gap: 14px; margin-bottom: 24px; animation: fadeSlide .4s .08s ease both; }
        .stats-row.approval-stats { grid-template-columns: repeat(auto-fit,minmax(135px,1fr)); }

        .stat { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 18px 20px 16px; position: relative; overflow: hidden; backdrop-filter: blur(8px); transition: transform .2s, background .2s; cursor: default; }
        .stat:hover { transform: translateY(-3px); background: rgba(255,255,255,.07); }
        .stat::after { content: ''; position: absolute; top: 14px; bottom: 14px; left: 0; width: 3px; border-radius: 0 3px 3px 0; }
        .stat.s-blue::after  { background: linear-gradient(180deg, #7dc4f8, var(--blue-light)); }
        .stat.s-green::after { background: linear-gradient(180deg, #86efac, var(--green-d)); }
        .stat.s-gold::after  { background: linear-gradient(180deg, #fcd34d, var(--gold)); }

        .stat-icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 12px; }
        .stat.s-blue  .stat-icon { background: rgba(61,130,191,.2);  color: #7dc4f8; }
        .stat.s-green .stat-icon { background: rgba(74,222,128,.15);  color: #86efac; }
        .stat.s-gold  .stat-icon { background: rgba(201,151,58,.15);  color: #fcd34d; }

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
        .search-box { position: relative; flex: 1; min-width: 220px; max-width: 440px; }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; pointer-events: none; }
        .search-box input { width: 100%; padding: 9px 14px 9px 38px; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .875rem; font-family: var(--ff-body); color: #fff; background: rgba(255,255,255,.06); outline: none; transition: border-color .2s, box-shadow .2s; }
        .search-box input::placeholder { color: rgba(255,255,255,.28); }
        .search-box input:focus { border-color: rgba(61,130,191,.6); box-shadow: 0 0 0 3px rgba(45,106,159,.2); }

        .filter-pills { display: flex; align-items: center; gap: 6px; }
        .filter-pill { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: 20px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.05); font-size: .73rem; font-weight: 600; color: rgba(255,255,255,.5); cursor: pointer; transition: all .18s; font-family: var(--ff-body); white-space: nowrap; }
        .filter-pill:hover      { border-color: rgba(61,130,191,.5); color: #7dc4f8; background: rgba(61,130,191,.12); }
        .filter-pill.fp-self    { background: rgba(61,130,191,.4);   color: #fff;    border-color: rgba(61,130,191,.5); }
        .filter-pill.fp-guardian { background: rgba(201,151,58,.25); color: #fcd34d; border-color: rgba(201,151,58,.4); }

        .toolbar-right { margin-left: auto; }
        .btn-export { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: rgba(74,222,128,.2); color: #86efac; border: 1px solid rgba(74,222,128,.3); border-radius: 10px; font-size: .82rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; }
        .btn-export:hover  { background: rgba(74,222,128,.3); transform: translateY(-1px); }
        .btn-export:active { transform: translateY(0); }

        /* ── AG GRID ── */
        #accountsGrid { width: 100%; height: 580px; }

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

        .beneficiary-badge { display: inline-flex; align-items: center; gap: 5px; border-radius: 20px; padding: 5px 14px; font-size: .73rem; font-weight: 700; font-family: var(--ff-head); white-space: nowrap; }
        .badge-self { background: rgba(61,130,191,.15); color: #1d4ed8; border: 1px solid rgba(61,130,191,.3); }
        .badge-guardian { background: rgba(201,151,58,.15); color: #92400e; border: 1px solid rgba(201,151,58,.3); }

        /* ── Approval column (Approve / Reject) ── */
        .apv-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: .72rem; font-weight: 700; border: 1px solid; }
        .ag-theme-alpine .ag-cell .apv-badge.ok { background: rgba(34,197,94,.15); border-color: rgba(34,197,94,.4); color: #15803d !important; }
        .ag-theme-alpine .ag-cell .apv-badge.no { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.4); color: #b91c1c !important; }
        .ag-theme-alpine .ag-cell .apv-date { font-family: var(--ff-mono); font-size: .68rem; color: #5a6a85 !important; }
        .apv-btn { border: 1px solid; font-family: var(--ff-body); font-size: .74rem; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer; background: #fff; }
        .apv-btn.yes { border-color: rgba(34,197,94,.55); color: #15803d; }
        .apv-btn.yes:hover { background: rgba(34,197,94,.15); }
        .apv-btn.no  { border-color: rgba(239,68,68,.5); color: #b91c1c; }
        .apv-btn.no:hover  { background: rgba(239,68,68,.12); }
        .apv-btn:disabled { opacity: .45; cursor: not-allowed; }

        /* Panel footer */
        .panel-foot { padding: 13px 28px; background: rgba(255,255,255,.02); border-top: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .foot-left { display: flex; align-items: center; gap: 10px; font-size: .8rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .foot-divider { width: 1px; height: 14px; background: rgba(255,255,255,.12); }
        .legend { display: flex; align-items: center; gap: 14px; }
        .legend-item { display: flex; align-items: center; gap: 5px; font-size: .72rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .legend-dot { width: 8px; height: 8px; border-radius: 50%; }
        .legend-dot.self { background: #3d82bf; }
        .legend-dot.guardian { background: #c9973a; }
        .foot-chip { display: inline-flex; align-items: center; gap: 5px; background: rgba(74,222,128,.12); color: rgba(74,222,128,.7); border: 1px solid rgba(74,222,128,.25); border-radius: 20px; padding: 4px 13px; font-size: .72rem; font-weight: 600; }

        .bg-blob-gold { position: fixed; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle, rgba(201,151,58,.08) 0%, transparent 65%); bottom: -100px; left: -80px; pointer-events: none; z-index: 0; }

        @keyframes fadeSlide { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 900px) { .stats-row { grid-template-columns: repeat(2,1fr); } .topbar-center { display: none; } }
        @media (max-width: 620px) { .toolbar { flex-direction: column; align-items: stretch; } .search-box { max-width: 100%; } .filter-pills { flex-wrap: wrap; } .toolbar-right { margin-left: 0; } .btn-export { justify-content: center; } #accountsGrid { height: 500px; } .legend { display: none; } }
        @media (max-width: 420px) { .stats-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="bg-blob-gold"></div>

    <header class="topbar">
        <a class="topbar-brand" href="{{ route('sed.verifier.dashboard') }}">
            <div class="brand-logo"><i class="fa fa-institution"></i></div>
            <div>
                <div class="brand-name">SWD Portal</div>
                <div class="brand-sub">Government of Punjab</div>
            </div>
        </a>
        <div class="topbar-center">
            <span>Dashboard</span>
            <span class="sep">/</span>
            <span class="active">Accounts Opened</span>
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
            <div class="hero-eyebrow"><span class="dot"></span> {{ $trancheFilter ? strtoupper($trancheFilter) . ' verifier approval' : 'Successful Account Openings' }}</div>
            <h1 class="hero-title">{{ $trancheFilter ? strtoupper($trancheFilter) . ' Approval Queue' : 'Accounts Opened' }} &mdash; <span class="accent">PWDs</span></h1>
            <p class="hero-desc">{{ $trancheFilter ? 'Only accounts eligible for ' . strtoupper($trancheFilter) . ' verifier approval are loaded.' : 'Beneficiaries with successfully opened bank accounts. All records have valid account numbers and are ready for verification.' }}</p>
        </div>

        <div class="stats-row">
            <div class="stat s-blue">
                <div class="stat-icon"><i class="fa fa-users"></i></div>
                <div class="stat-num">{{ $totalAccounts }}</div>
                <div class="stat-lbl">Total Accounts</div>
            </div>
            <div class="stat s-green">
                <div class="stat-icon"><i class="fa fa-user"></i></div>
                <div class="stat-num">{{ $selfCount }}</div>
                <div class="stat-lbl">Self Beneficiaries</div>
            </div>
            <div class="stat s-gold">
                <div class="stat-icon"><i class="fa fa-shield"></i></div>
                <div class="stat-num">{{ $guardianCount }}</div>
                <div class="stat-lbl">Guardian Beneficiaries</div>
            </div>
            <div class="stat s-gold">
                <div class="stat-icon"><i class="fa fa-question-circle"></i></div>
                <div class="stat-num">{{ $otherBeneficiaryCount }}</div>
                <div class="stat-lbl">Other / Not Set</div>
            </div>
            <div class="stat s-blue">
                <div class="stat-icon"><i class="fa fa-building-o"></i></div>
                <div class="stat-num">{{ $schoolCount }}</div>
                <div class="stat-lbl">Institutes</div>
            </div>
        </div>

        @if(!$trancheFilter)
            <div class="stats-row approval-stats">
                <div class="stat s-blue">
                    <div class="stat-num">{{ $approvalStats['waiting'] }}</div>
                    <div class="stat-lbl">Awaiting verifier</div>
                </div>
                <div class="stat s-green">
                    <div class="stat-num">{{ $approvalStats['verifier_approved'] }}</div>
                    <div class="stat-lbl">Sent to DEO</div>
                </div>
                <div class="stat s-gold">
                    <div class="stat-num">{{ $approvalStats['deo_approved'] }}</div>
                    <div class="stat-lbl">Sent to admin</div>
                </div>
                <div class="stat s-green">
                    <div class="stat-num">{{ $approvalStats['admin_approved'] }}</div>
                    <div class="stat-lbl">Final approved</div>
                </div>
                <div class="stat s-gold">
                    <div class="stat-num">{{ $approvalStats['verifier_rejected'] + $approvalStats['deo_rejected'] + $approvalStats['admin_rejected'] + $approvalStats['other'] }}</div>
                    <div class="stat-lbl">Rejected / Other</div>
                </div>
            </div>
        @endif

        <div class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-table"></i></div>
                    <div>
                        <div class="panel-head-title">Accounts Opened Records</div>
                        <div class="panel-head-sub">{{ $trancheFilter ? 'Eligible ' . strtoupper($trancheFilter) . ' tranche approval cases only' : 'All accounts with active account numbers (sed=2)' }}</div>
                    </div>
                </div>
                <span class="count-pill">{{ $totalAccounts }} Records</span>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="gridSearch" placeholder="Search by Student Name, CNIC, Account Holder, Phone, Address, School..." />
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
                    <span id="recordsInfo">Total Records: {{ $totalAccounts }}</span>
                    <span class="foot-divider"></span>
                    <div class="legend">
                        <div class="legend-item"><span class="legend-dot self"></span> Self Beneficiary</div>
                        <div class="legend-item"><span class="legend-dot guardian"></span> Guardian Beneficiary</div>
                    </div>
                </div>
                <div class="foot-chip">
                    <i class="fa fa-check-circle"></i> Active accounts with SED=2
                </div>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/dist/ag-grid-community.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        var rawData = @json($accounts->values());
        var focusedTranche = @json($trancheFilter);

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

        var rowData = rawData.map(function(item, idx) {
            return {
                id: item.id,
                pwdpinfos_id: item.pwdpinfos_id,
                serial: idx + 1,
                student_firstname: item.student_firstname || 'N/A',
                student_lastname: item.student_lastname || 'N/A',
                student_cnic: item.student_cnic || 'N/A',
                account_holder_name: item.account_holder_name || 'N/A',
                account_holder_cnic: item.account_holder_cnic || 'N/A',
                phone: item.phone || 'N/A',
                address: item.address || 'N/A',
                school_name: item.school_name || 'N/A',
                beneficiary_status: item.beneficiary_status || 'self',
                card_received: item.card_received || null,
                verification_status: ['Not in my school', 'Died', 'Itself not eligible', 'Passout'].indexOf(item.verification_status) >= 0
                    ? item.verification_status
                    : '',
                approval_status: item.approval_status || null,
                approval_date: item.approval_date || null
            };
        });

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
                headerName: 'Student Name', field: 'student_firstname',
                flex: 1.5, minWidth: 150,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'name-cell';
                    var fullName = (p.data.student_firstname || 'N/A') + ' ' + (p.data.student_lastname || '');
                    w.innerHTML = '<span class="name-text">' + fullName + '</span>' +
                        '<span class="name-sub">PWD Student</span>';
                    return w;
                }
            },
            {
                headerName: 'Student CNIC', field: 'student_cnic',
                flex: 1.2, minWidth: 140,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'cnic-wrap';
                    w.innerHTML = '<div class="cnic-icon"><i class="fa fa-id-card"></i></div>' +
                        '<span class="cnic-text">' + (p.value || 'N/A') + '</span>';
                    return w;
                }
            },
            {
                headerName: 'Account Holder', field: 'account_holder_name',
                flex: 1.5, minWidth: 150,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') {
                        return '<span style="color:#a0aec0;font-size:.8rem;">' + p.value + '</span>';
                    }
                    var w = document.createElement('div');
                    w.className = 'name-cell';
                    w.innerHTML = '<span class="name-text">' + p.value + '</span>' +
                        '<span class="name-sub">Account Holder</span>';
                    return w;
                }
            },
            {
                headerName: 'Holder CNIC', field: 'account_holder_cnic',
                flex: 1.2, minWidth: 140,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'cnic-wrap';
                    w.innerHTML = '<div class="cnic-icon"><i class="fa fa-id-card"></i></div>' +
                        '<span class="cnic-text">' + (p.value || 'N/A') + '</span>';
                    return w;
                }
            },
            {
                headerName: 'Phone', field: 'phone',
                width: 120, minWidth: 110, maxWidth: 140,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    return '<span style="font-family:JetBrains Mono, monospace;font-size:.8rem;">' + (p.value || 'N/A') + '</span>';
                }
            },

            {
                headerName: 'Institute', field: 'school_name',
                flex: 1.3, minWidth: 150,
                filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') {
                        return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">N/A</span>';
                    }
                    return '<span style="font-size:.82rem;color:#1e2940;">' + p.value + '</span>';
                }
            },
            {
                headerName: 'Beneficiary Type', field: 'beneficiary_status',
                width: 150, minWidth: 130, maxWidth: 170,
                sortable: true, filter: ValueListFilter, resizable: false,
                cellRenderer: function(p) {
                    var status = p.value;
                    var isSelf = (status === 'self' || status === 'Self' || status === 'SELF');
                    var badgeClass = isSelf ? 'badge-self' : 'badge-guardian';
                    var icon = isSelf ? '<i class="fa fa-user"></i>' : '<i class="fa fa-shield"></i>';
                    var label = isSelf ? 'Self ' : 'Guardian ';
                    return '<span class="beneficiary-badge ' + badgeClass + '">' + icon + ' ' + label + '</span>';
                }
            },
            {
                headerName: 'Verifier status', field: 'verification_status',
                width: 220, minWidth: 200, maxWidth: 250,
                sortable: true, filter: ValueListFilter, resizable: true,
                cellRenderer: function(p) {
                    if (p.data.verification_status) {
                        var statusLabel = document.createElement('span');
                        statusLabel.textContent = p.data.verification_status;
                        statusLabel.style.cssText = 'font-size:12px;font-weight:600;color:#1e2940;';
                        return statusLabel;
                    }

                    var select = document.createElement('select');
                    select.style.cssText = 'width:100%;min-height:32px;padding:4px 6px;font-size:12px;';
                    [
                        ['', 'Select status'],
                        ['Not in my school', 'Not in my school'],
                        ['Died', 'Died'],
                        ['Itself not eligible', 'Itself not eligible'],
                        ['Passout', 'Passout']
                    ].forEach(function(optionData) {
                        var option = document.createElement('option');
                        option.value = optionData[0];
                        option.textContent = optionData[1];
                        if (!optionData[0]) {
                            option.disabled = true;
                            option.selected = !p.data.verification_status;
                        }
                        select.appendChild(option);
                    });
                    select.selectedIndex = 0;
                    if (p.data.verification_status) {
                        select.value = p.data.verification_status;
                    }
                    select.addEventListener('change', function() {
                        if (!select.value) {
                            select.value = p.data.verification_status || '';
                            return;
                        }
                        if (!confirm('Are you sure you want to set this student\'s status to "' + select.value + '"? This will remove the student from active queues and stop further tranche approvals.')) {
                            select.value = p.data.verification_status || '';
                            return;
                        }
                        updateVerifierStatus(p.data.pwdpinfos_id, select.value, select, p.data.verification_status);
                    });
                    return select;
                }
            },
            {
                headerName: 'Card Received', field: 'card_received',
                width: 180, minWidth: 160, maxWidth: 200,
                sortable: true, filter: ValueListFilter, resizable: true,
                cellRenderer: function(p) {
                    var accountId = p.data.id;
                    var currentValue = p.value || 'pending';
                    var w = document.createElement('div');
                    w.style.cssText = 'display:flex;gap:8px;justify-content:center;align-items:center;flex-wrap:wrap;padding:4px;';

                    var radioYes = document.createElement('label');
                    radioYes.style.cssText = 'display:flex;align-items:center;gap:4px;cursor:pointer;font-size:12px;';
                    var inputYes = document.createElement('input');
                    inputYes.type = 'radio';
                    inputYes.name = 'card_' + accountId;
                    inputYes.value = 'yes';
                    inputYes.checked = (currentValue === 'yes');
                    inputYes.onchange = function() { updateCardStatus(accountId, 'yes'); };
                    radioYes.appendChild(inputYes);
                    var spanYes = document.createElement('span');
                    spanYes.textContent = 'Yes';
                    spanYes.style.color = '#22c55e';
                    radioYes.appendChild(spanYes);
                    w.appendChild(radioYes);

                    var radioNo = document.createElement('label');
                    radioNo.style.cssText = 'display:flex;align-items:center;gap:4px;cursor:pointer;font-size:12px;';
                    var inputNo = document.createElement('input');
                    inputNo.type = 'radio';
                    inputNo.name = 'card_' + accountId;
                    inputNo.value = 'no';
                    inputNo.checked = (currentValue === 'no');
                    inputNo.onchange = function() { updateCardStatus(accountId, 'no'); };
                    radioNo.appendChild(inputNo);
                    var spanNo = document.createElement('span');
                    spanNo.textContent = 'No';
                    spanNo.style.color = '#ef4444';
                    radioNo.appendChild(spanNo);
                    w.appendChild(radioNo);

                    return w;
                }
            },
            {
                headerName: 'Approval', field: 'approval_status',
                width: 210, minWidth: 190, maxWidth: 240,
                sortable: true, filter: ValueListFilter, resizable: true,
                cellRenderer: function(p) {
                    var approvalLabels = {
                        verifier_pending: 'Waiting for verifier',
                        verifier_approved: 'Sent to DEO',
                        verifier_rejected: 'Verifier rejected',
                        deo_approved: 'Sent to admin',
                        deo_rejected: 'DEO rejected',
                        admin_approved: 'Account approved',
                        admin_rejected: 'Admin rejected'
                    };
                    var w = document.createElement('div');
                    w.style.cssText = 'display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;';

                    if (focusedTranche) {
                        w.textContent = approvalLabels[p.value] || 'Account approval already completed';
                        return w;
                    }

                    if (p.value !== null && p.value !== undefined && p.value !== '') {
                        var statusLabel = approvalLabels[p.value] ||
                            (p.value === 'approved' ? 'Approved' :
                                (p.value === 'rejected' ? 'Rejected' : String(p.value).replace(/_/g, ' ')));
                        var rejected = p.value === 'rejected' || /_rejected$/.test(p.value);
                        var badge = document.createElement('span');
                        badge.className = 'apv-badge ' + (rejected ? 'no' : 'ok');
                        badge.textContent = statusLabel;
                        w.appendChild(badge);
                        return w;
                    }

                    var row = document.createElement('div');
                    row.style.cssText = 'display:flex;gap:6px;';

                    var yes = document.createElement('button');
                    yes.type = 'button';
                    yes.className = 'apv-btn yes';
                    yes.textContent = 'Approve';
                    yes.onclick = function() { updateApproval(p.data.pwdpinfos_id, 'approved', p.node, row); };

                    var no = document.createElement('button');
                    no.type = 'button';
                    no.className = 'apv-btn no';
                    no.textContent = 'Reject';
                    no.onclick = function() { updateApproval(p.data.pwdpinfos_id, 'rejected', p.node, row); };

                    row.appendChild(yes);
                    row.appendChild(no);
                    w.appendChild(row);
                    return w;
                }
            },
            {
                headerName: 'Tranche approval', field: 'tranche_approvals',
                width: 300, minWidth: 270, maxWidth: 330,
                sortable: false, filter: false, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.style.cssText = 'display:flex;align-items:center;gap:6px;flex-wrap:wrap;';

                    var select = document.createElement('select');
                    select.style.cssText = 'width:74px;min-height:30px;padding:3px 6px;font-size:12px;';
                    ['t1', 't2', 't3'].forEach(function(tranche) {
                        var option = document.createElement('option');
                        option.value = tranche;
                        option.textContent = tranche.toUpperCase();
                        select.appendChild(option);
                    });
                    if (focusedTranche) {
                        select.value = focusedTranche;
                    }
                    if (focusedTranche || p.data.verification_status) select.disabled = true;

                    var status = document.createElement('span');
                    status.style.cssText = 'font-size:11px;font-weight:600;';
                    var approveBtn = document.createElement('button');
                    approveBtn.type = 'button';
                    approveBtn.className = 'apv-btn yes';
                    approveBtn.textContent = 'Approve';
                    var rejectBtn = document.createElement('button');
                    rejectBtn.type = 'button';
                    rejectBtn.className = 'apv-btn no';
                    rejectBtn.textContent = 'Reject';

                    function refreshStatus() {
                        if (p.data.verification_status) {
                            status.textContent = 'Stopped: ' + p.data.verification_status;
                            approveBtn.disabled = true;
                            rejectBtn.disabled = true;
                            select.disabled = true;
                            return;
                        }

                        var stage = (p.data.tranche_approvals || {})[select.value];
                        var rejected = !!stage && /_rejected$/.test(stage);
                        status.textContent = stage ? stage.replace(/_/g, ' ') : 'Not submitted';
                        // Already approved / in-flight: no action. Rejected: allow resubmit.
                        var canAct = !stage || rejected;
                        approveBtn.disabled = !canAct;
                        rejectBtn.disabled = !canAct;
                    }

                    select.addEventListener('change', refreshStatus);
                    approveBtn.addEventListener('click', function() {
                        updateTrancheApproval(p.data.pwdpinfos_id, select.value, p.node, approveBtn, status, 'approved');
                    });
                    rejectBtn.addEventListener('click', function() {
                        updateTrancheApproval(p.data.pwdpinfos_id, select.value, p.node, rejectBtn, status, 'rejected');
                    });
                    refreshStatus();

                    w.appendChild(select);
                    w.appendChild(approveBtn);
                    w.appendChild(rejectBtn);
                    w.appendChild(status);
                    return w;
                }
            },
            {
                headerName: 'Action Date', field: 'approval_date',
                width: 140, minWidth: 120, maxWidth: 160,
                sortable: true, filter: ValueListFilter, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value) return '<span style="color:#a0aec0;">—</span>';
                    return '<span style="font-family:JetBrains Mono, monospace;font-size:.8rem;">' + p.value + '</span>';
                }
            }
        ];

        var gridApi = null;

        var gridOptions = {
            columnDefs: columnDefs,
            rowData: rowData,
            defaultColDef: {
                sortable: true, filter: ValueListFilter, resizable: true,
                cellStyle: { display:'flex', alignItems:'center', justifyContent:'center' }
            },
            pagination: true,
            paginationPageSize: 50,
            paginationPageSizeSelector: [10, 20, 50, 100],
            animateRows: true,
            rowHeight: 64,
            headerHeight: 44,
            onGridReady: function(p) {
                gridApi = p.api;
                p.api.sizeColumnsToFit();
                updateInfo(p.api);
            },
            onFilterChanged: function(p) { updateInfo(p.api); },
            onPaginationChanged: function(p) { updateInfo(p.api); }
        };

        gridApi = agGrid.createGrid(document.getElementById('accountsGrid'), gridOptions);

        function updateInfo(api) {
            var shown = api.getDisplayedRowCount(), total = rowData.length;
            document.getElementById('recordsInfo').textContent =
                shown === total
                    ? 'Total Records: ' + total
                    : 'Showing ' + shown + ' of ' + total + ' records';
        }

        document.getElementById('gridSearch').addEventListener('input', function() {
            gridApi.setGridOption('quickFilterText', this.value);
        });

        var allData = rowData;
        var selfData = allData.filter(function(r) {
            return String(r.beneficiary_status || '').trim().toLowerCase() === 'self';
        });
        var guardianData = allData.filter(function(r) {
            return String(r.beneficiary_status || '').trim().toLowerCase() === 'guardian';
        });

        function applyFilter(type) {
            document.getElementById('fpAll').className = 'filter-pill';
            document.getElementById('fpSelf').className = 'filter-pill';
            document.getElementById('fpGuardian').className = 'filter-pill';

            if (type === 'all') {
                document.getElementById('fpAll').classList.add('fp-self');
                gridApi.setGridOption('rowData', allData);
            } else if (type === 'self') {
                document.getElementById('fpSelf').classList.add('fp-self');
                gridApi.setGridOption('rowData', selfData);
            } else if (type === 'guardian') {
                document.getElementById('fpGuardian').classList.add('fp-guardian');
                gridApi.setGridOption('rowData', guardianData);
            }
        }

        document.getElementById('exportBtn').addEventListener('click', function() {
            var data = [['#', 'Student Name', 'Student CNIC', 'Account Holder Name', 'Account Holder CNIC', 'Phone', 'Address', 'Institute', 'Beneficiary Type', 'Approval', 'Approval Date']];
            var i = 1;
            var rowsToExport = [];
            gridApi.forEachNodeAfterFilterAndSort(function(node) {
                rowsToExport.push(node.data);
            });
            rowsToExport.forEach(function(row) {
                data.push([
                    i++,
                    (row.student_firstname || '') + ' ' + (row.student_lastname || ''),
                    row.student_cnic,
                    row.account_holder_name,
                    row.account_holder_cnic,
                    row.phone,
                    row.address,
                    row.school_name,
                    row.beneficiary_status === 'self' || row.beneficiary_status === 'Self' ? 'Self Beneficiary' : 'Guardian Beneficiary',
                    row.approval_status || 'Pending',
                    row.approval_date || ''
                ]);
            });
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            ws['!cols'] = [{wch:5},{wch:32},{wch:18},{wch:28},{wch:18},{wch:15},{wch:45},{wch:30},{wch:18},{wch:14},{wch:14}];
            XLSX.utils.book_append_sheet(wb, ws, 'Accounts Opened');
            var d = new Date();
            var ds = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
            XLSX.writeFile(wb, 'Accounts_Opened_' + ds + '.xlsx');
        });

        window.addEventListener('resize', function(){
            setTimeout(function(){ if(gridApi) gridApi.sizeColumnsToFit(); }, 100);
        });

        // Update Card Received Status
        function updateCardStatus(accountId, status) {
            if (!accountId) {
                alert('Error: Account ID is missing. Please refresh the page and try again.');
                return;
            }

            var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            fetch('{{ route("sed.update.card.received") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    account_id: accountId,
                    card_received: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Show success notification
                    var message = 'Card status updated to: ' + status.toUpperCase();
                    console.log(message);
                    // Optionally show a toast notification
                    var notification = document.createElement('div');
                    notification.style.cssText = 'position:fixed;top:20px;right:20px;background:#22c55e;color:white;padding:12px 20px;border-radius:6px;z-index:9999;font-size:14px;box-shadow:0 4px 6px rgba(0,0,0,0.1);';
                    notification.textContent = message;
                    document.body.appendChild(notification);
                    setTimeout(function() {
                        notification.remove();
                    }, 2500);
                } else {
                    alert('Error: ' + (data.message || 'Failed to update status'));
                    console.error('Error:', data);
                }
            })
            .catch(error => {
                alert('Error updating card status');
                console.error('Error:', error);
            });
        }

        function updateVerifierStatus(pwdpinfosId, status, select, previousStatus) {
            select.disabled = true;
            fetch('{{ route("sed.verifier.status.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    pwdpinfos_id: pwdpinfosId,
                    verification_status: status
                })
            })
            .then(function(response) {
                return response.json().then(function(data) {
                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Failed to update verifier status.');
                    }
                    return data;
                });
            })
            .then(function() {
                window.location.reload();
            })
            .catch(function(error) {
                select.disabled = false;
                select.value = previousStatus || '';
                alert(error.message || 'Error updating verifier status.');
            });
        }

        // Approve / Reject (date server par save hoti hai)
        function updateApproval(pwdpinfosId, action, node, btnRow) {
            var label = action === 'approved' ? 'approve' : 'reject';
            if (!confirm('Are you sure you want to ' + label + ' this account?')) return;

            btnRow.querySelectorAll('button').forEach(function(b) { b.disabled = true; });
            var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            fetch('{{ route("sed.verifier.accounts.action") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ pwdpinfos_id: pwdpinfosId, action: action })
            })
            .then(function(r) { return r.json().then(function(d) { return { ok: r.ok, d: d }; }); })
            .then(function(res) {
                if (!res.ok || !res.d.success) {
                    var validationErrors = res.d.errors
                        ? Object.keys(res.d.errors).map(function(key) {
                            return res.d.errors[key].join(' ');
                        }).join(' ')
                        : '';
                    alert(validationErrors || res.d.message || 'Failed to save action');
                    btnRow.querySelectorAll('button').forEach(function(b) { b.disabled = false; });
                    return;
                }

                // Pehle date, phir status set karein taake renderer dono values ke saath refresh ho
                node.setDataValue('approval_date', res.d.action_date);
                node.setDataValue('approval_status', res.d.tranche_stage);

                var n = document.createElement('div');
                n.style.cssText = 'position:fixed;top:20px;right:20px;background:' + (action === 'approved' ? '#22c55e' : '#ef4444') + ';color:white;padding:12px 20px;border-radius:6px;z-index:9999;font-size:14px;box-shadow:0 4px 6px rgba(0,0,0,0.1);';
                n.textContent = res.d.message;
                document.body.appendChild(n);
                setTimeout(function() { n.remove(); }, 2500);
            })
            .catch(function() {
                alert('Error saving action');
                btnRow.querySelectorAll('button').forEach(function(b) { b.disabled = false; });
            });
        }

        function updateTrancheApproval(pwdpinfosId, tranche, node, button, status, action) {
            action = action || 'approved';
            var remarks = '';
            if (action === 'rejected') {
                remarks = prompt('Rejection remarks (required)') || '';
                if (!remarks.trim()) {
                    alert('Rejection remarks zaroori hain.');
                    return;
                }
            } else {
                remarks = prompt('Remarks (optional)') || '';
            }
            if (!confirm((action === 'approved' ? 'Approve ' : 'Reject ') + tranche.toUpperCase() + '?')) return;
            button.disabled = true;

            fetch('{{ route("sed.verifier.tranche.approval") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    pwdpinfos_id: pwdpinfosId,
                    tranche: tranche,
                    action: action,
                    remarks: remarks
                })
            })
            .then(function(response) {
                return response.json().then(function(data) {
                    if (!response.ok || !data.success) {
                        var validationErrors = data.errors
                            ? Object.keys(data.errors).map(function(key) {
                                return data.errors[key].join(' ');
                            }).join(' ')
                            : '';
                        throw new Error(validationErrors || data.message || 'Approval failed.');
                    }
                    return data;
                });
            })
            .then(function(data) {
                node.data.tranche_approvals = node.data.tranche_approvals || {};
                node.data.tranche_approvals[tranche] = data.stage;
                status.textContent = data.stage.replace(/_/g, ' ');
                node.setData(node.data);
                alert(data.message);
                if (focusedTranche) {
                    window.location.reload();
                }
            })
            .catch(function(error) {
                button.disabled = false;
                alert(error.message || 'Error saving tranche approval.');
            });
        }

        function accountAct(id, action) {
        const remarks = prompt('Remarks (optional)') || '';
        fetch("{{ route('sed.verifier.account.approval') }}", {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
            body: JSON.stringify({pwdpinfos_id: id, action: action, remarks: remarks})
        }).then(r => r.json()).then(j => { alert(j.message); if (j.success) location.reload(); });
        }
    </script>

</body>
</html>