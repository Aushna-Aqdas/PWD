<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SPED BVS Accounts | SWD Portal</title>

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
            background: radial-gradient(circle, rgba(74,222,128,.12) 0%, transparent 65%);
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
            background: linear-gradient(90deg, transparent, var(--green), var(--gold), var(--green), transparent);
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

        .page { width: 100%; max-width: 1380px; padding: clamp(28px,4vw,52px) clamp(16px,3vw,40px) 60px; flex: 1; position: relative; z-index: 1; }

        .hero { margin-bottom: 32px; animation: fadeSlide .4s ease both; }
        .hero-eyebrow { display: inline-flex; align-items: center; gap: 7px; background: rgba(74,222,128,.1); color: rgba(255,255,255,.7); border: 1px solid rgba(74,222,128,.25); border-radius: 20px; padding: 5px 15px; font-size: .68rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 14px; font-family: var(--ff-mono); }
        .hero-eyebrow .dot { width: 5px; height: 5px; border-radius: 50%; background: #4ade80; }
        .hero-title { font-family: var(--ff-head); font-size: clamp(1.8rem,4vw,2.7rem); font-weight: 800; color: #fff; line-height: 1.06; letter-spacing: -.03em; }
        .hero-title .accent { background: linear-gradient(135deg, #86efac, #22c55e); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero-desc { margin-top: 9px; font-size: .88rem; color: var(--text-sub); max-width: 620px; line-height: 1.65; }

        .stats-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 24px; animation: fadeSlide .4s .08s ease both; }

        .stat { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 18px 20px 16px; position: relative; overflow: hidden; backdrop-filter: blur(8px); transition: transform .2s, background .2s; cursor: default; }
        .stat:hover { transform: translateY(-3px); background: rgba(255,255,255,.07); }
        .stat::after { content: ''; position: absolute; top: 14px; bottom: 14px; left: 0; width: 3px; border-radius: 0 3px 3px 0; }
        .stat.s-green::after { background: linear-gradient(180deg, #86efac, var(--green-d)); }
        .stat.s-blue::after  { background: linear-gradient(180deg, #7dc4f8, var(--blue-light)); }
        .stat.s-gold::after  { background: linear-gradient(180deg, #fcd34d, var(--gold)); }
        .stat.s-purple::after { background: linear-gradient(180deg, #a78bfa, #7c3aed); }

        .stat-icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 12px; }
        .stat.s-green .stat-icon { background: rgba(74,222,128,.15);  color: #86efac; }
        .stat.s-blue  .stat-icon { background: rgba(61,130,191,.2);  color: #7dc4f8; }
        .stat.s-gold  .stat-icon { background: rgba(201,151,58,.15);  color: #fcd34d; }
        .stat.s-purple .stat-icon { background: rgba(167,139,250,.15);  color: #a78bfa; }

        .stat-num { font-family: var(--ff-head); font-size: 2rem; font-weight: 800; color: #fff; line-height: 1; letter-spacing: -.03em; }
        .stat-lbl { font-size: .72rem; color: var(--text-muted); margin-top: 4px; font-weight: 500; font-family: var(--ff-mono); letter-spacing: .04em; text-transform: uppercase; }

        .panel { background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; backdrop-filter: blur(12px); overflow: hidden; animation: fadeSlide .4s .16s ease both; }

        .panel-head { background: linear-gradient(135deg, rgba(15,32,53,.9) 0%, rgba(20,60,40,.6) 55%, rgba(34,197,94,.5) 100%); border-bottom: 1px solid rgba(255,255,255,.1); padding: 20px 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .panel-head-left { display: flex; align-items: center; gap: 14px; }
        .panel-head-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.9); font-size: 15px; flex-shrink: 0; }
        .panel-head-title { font-family: var(--ff-head); font-size: .95rem; font-weight: 700; color: #fff; }
        .panel-head-sub   { font-size: .7rem; color: rgba(255,255,255,.38); margin-top: 2px; }
        .count-pill { background: rgba(74,222,128,.2); border: 1px solid rgba(74,222,128,.35); color: #86efac; border-radius: 20px; padding: 5px 18px; font-size: .8rem; font-weight: 800; font-family: var(--ff-head); }

        .toolbar { padding: 14px 24px; background: rgba(255,255,255,.03); border-bottom: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .search-box { position: relative; flex: 1; min-width: 220px; max-width: 340px; }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; pointer-events: none; }
        .search-box input { width: 100%; padding: 9px 14px 9px 38px; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .875rem; font-family: var(--ff-body); color: #fff; background: rgba(255,255,255,.06); outline: none; transition: border-color .2s, box-shadow .2s; }
        .search-box input::placeholder { color: rgba(255,255,255,.28); }
        .search-box input:focus { border-color: rgba(74,222,128,.5); box-shadow: 0 0 0 3px rgba(74,222,128,.15); }

        .toolbar-right { margin-left: auto; display: flex; gap: 10px; }
        .btn-export { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: rgba(74,222,128,.2); color: #86efac; border: 1px solid rgba(74,222,128,.3); border-radius: 10px; font-size: .82rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; }
        .btn-export:hover  { background: rgba(74,222,128,.3); transform: translateY(-1px); }
        .btn-refresh { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; background: rgba(255,255,255,.06); color: rgba(255,255,255,.7); border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-size: .82rem; font-weight: 600; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s, transform .12s; text-decoration: none; }
        .btn-refresh:hover  { background: rgba(255,255,255,.12); transform: translateY(-1px); }

        #spedGrid { width: 100%; height: 580px; }

        .ag-theme-alpine {
            --ag-font-family: 'DM Sans', sans-serif;
            --ag-font-size: 13.5px;
            --ag-background-color: #ffffff;
            --ag-header-background-color: #f0f2f5;
            --ag-header-foreground-color: #000000;
            --ag-row-hover-color: #f0fdf4;
            --ag-selected-row-background-color: #dcfce7;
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
        .status-badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 12px; border-radius: 20px; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
        .status-badge.self { background: #dbeafe; color: #1e3a8a; }
        .status-badge.guardian { background: #d1fae5; color: #065f46; }
        .bvs-select { padding: 5px 10px; border: 1px solid #dde4ee; border-radius: 6px; font-size: .78rem; font-family: var(--ff-body); background: #fff; color: #1e2940; cursor: pointer; outline: none; transition: border-color .2s; }
        .bvs-select:focus { border-color: #22c55e; }
        .btn-form { padding: 5px 16px; background: #22c55e; color: #fff; border: none; border-radius: 6px; font-size: .78rem; font-weight: 700; cursor: pointer; transition: background .2s, transform .12s; }
        .btn-form:hover { background: #16a34a; transform: translateY(-1px); }

        .pwd-info-cell { font-size: .78rem; line-height: 1.5; text-align: left; padding: 4px 0; }
        .pwd-info-cell strong { color: #1a3c5e; font-weight: 700; }

        .panel-foot { padding: 13px 28px; background: rgba(255,255,255,.02); border-top: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .foot-left { display: flex; align-items: center; gap: 10px; font-size: .8rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .foot-divider { width: 1px; height: 14px; background: rgba(255,255,255,.12); }
        .foot-chip { display: inline-flex; align-items: center; gap: 5px; background: rgba(74,222,128,.12); color: #86efac; border: 1px solid rgba(74,222,128,.25); border-radius: 20px; padding: 4px 13px; font-size: .72rem; font-weight: 600; }

        .bg-blob-green { position: fixed; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle, rgba(74,222,128,.06) 0%, transparent 65%); bottom: -100px; left: -80px; pointer-events: none; z-index: 0; }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(8px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: #1a2d45;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            padding: 30px;
            animation: fadeSlide .3s ease;
        }
        .modal-box h3 { font-family: var(--ff-head); font-size: 1.2rem; color: #fff; margin-bottom: 12px; }
        .modal-box p { color: rgba(255,255,255,.7); font-size: .9rem; line-height: 1.6; margin-bottom: 20px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
        .modal-actions .btn-cancel { padding: 8px 20px; background: rgba(255,255,255,.08); color: rgba(255,255,255,.6); border: 1px solid rgba(255,255,255,.1); border-radius: 8px; cursor: pointer; font-weight: 600; transition: background .2s; }
        .modal-actions .btn-cancel:hover { background: rgba(255,255,255,.15); }
        .modal-actions .btn-danger { padding: 8px 20px; background: #ef4444; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; transition: background .2s; }
        .modal-actions .btn-danger:hover { background: #dc2626; }
        .modal-actions .btn-primary { padding: 8px 20px; background: #3d82bf; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; transition: background .2s; }
        .modal-actions .btn-primary:hover { background: #2d6a9f; }

        @keyframes fadeSlide { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 900px) { .stats-row { grid-template-columns: repeat(2,1fr); } .topbar-center { display: none; } }
        @media (max-width: 620px) { .toolbar { flex-direction: column; align-items: stretch; } .search-box { max-width: 100%; } .toolbar-right { margin-left: 0; flex-wrap: wrap; } .btn-export, .btn-refresh { justify-content: center; flex: 1; } #spedGrid { height: 500px; } }
        @media (max-width: 420px) { .stats-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="bg-blob-green"></div>

    <!-- PWD Died Modal -->
    <div class="modal-overlay" id="pwdDiedModal">
        <div class="modal-box">
            <h3>⚠️ PWD Died Warning</h3>
            <p>Warning: If you select 'PWD Died', the person's card will be permanently blocked and all the money in their account will be removed. Click the 'Confirm' button only if you are sure and want to change the BVS.</p>
            <div class="modal-actions">
                <button class="btn-cancel" onclick="closeModal('pwdDiedModal')">Cancel</button>
                <button class="btn-danger" id="confirmPwdDied">Confirm</button>
            </div>
        </div>
    </div>

    <!-- Guardian Died Modal -->
    <div class="modal-overlay" id="guardianDiedModal">
        <div class="modal-box">
            <h3>👤 Guardian Died</h3>
            <p>The guardian of this applicant has been reported as deceased. Please confirm to proceed. You will be redirected to the guardian update page to enter new information.</p>
            <div class="modal-actions">
                <button class="btn-cancel" onclick="closeModal('guardianDiedModal')">Cancel</button>
                <button class="btn-primary" id="confirmGuardianDied">OK</button>
            </div>
        </div>
    </div>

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
            <span class="active">SPED BVS Accounts</span>
        </div>
        <div class="topbar-right">
            <div class="live-badge"><span class="live-dot"></span> Live</div>
        </div>
    </header>

    <main class="page">

        <div class="hero">
            <div class="hero-eyebrow"><span class="dot"></span> BVS Verification</div>
            <h1 class="hero-title">SPED BVS Accounts <span class="accent">Verification</span></h1>
            <p class="hero-desc">Manage BVS verification for SPED beneficiaries. Update PWD or Guardian status and track verification progress.</p>
        </div>

        <div class="stats-row">
            @php
                $selfCount = $spedAccounts->where('beneficiary_status', 'self')->count();
                $guardianCount = $spedAccounts->where('beneficiary_status', 'guardian')->count();
                $schoolName = $spedAccounts->first()->school_name ?? 'SPED';
            @endphp
            <div class="stat s-green">
                <div class="stat-icon"><i class="fa fa-users"></i></div>
                <div class="stat-num">{{ $totalCount }}</div>
                <div class="stat-lbl">Total Accounts</div>
            </div>
            <div class="stat s-blue">
                <div class="stat-icon"><i class="fa fa-user"></i></div>
                <div class="stat-num">{{ $selfCount }}</div>
                <div class="stat-lbl">Self Beneficiaries</div>
            </div>
            <div class="stat s-gold">
                <div class="stat-icon"><i class="fa fa-user-circle"></i></div>
                <div class="stat-num">{{ $guardianCount }}</div>
                <div class="stat-lbl">Guardian Beneficiaries</div>
            </div>
            <div class="stat s-purple">
                <div class="stat-icon"><i class="fa fa-building"></i></div>
                <div class="stat-num">{{ $schoolName }}</div>
                <div class="stat-lbl">School</div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-table"></i></div>
                    <div>
                        <div class="panel-head-title">SPED BVS Accounts</div>
                        <div class="panel-head-sub">BVS Status: 4 | BVS: Yes | Account Number: Present</div>
                    </div>
                </div>
                <span class="count-pill">{{ $totalCount }} Records</span>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="gridSearch" placeholder="Search by Name, CNIC, Phone, School..." />
                </div>
                <div class="toolbar-right">
                    <a href="{{ route('sed.verifier.sped.bvs.accounts') }}" class="btn-refresh">
                        <i class="fa fa-refresh"></i> Refresh
                    </a>
                    <button class="btn-export" id="exportBtn">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </button>
                </div>
            </div>

            <div id="spedGrid" class="ag-theme-alpine"></div>

            <div class="panel-foot">
                <div class="foot-left">
                    <i class="fa fa-database" style="color:var(--text-muted)"></i>
                    <span id="recordsInfo">Total Records: {{ $totalCount }}</span>
                    <span class="foot-divider"></span>
                    <span><i class="fa fa-tag"></i> SPED Cases</span>
                </div>
                <div class="foot-chip">
                    <i class="fa fa-check-circle"></i> BVS Verification | SPED-Batch
                </div>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/dist/ag-grid-community.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        var rawData = @json($spedAccounts);
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var pendingSelections = {};

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }

        function ValueListFilter() {}
        ValueListFilter.prototype.init = function(params) {
            this.params = params;
            this.field = (params.colDef && params.colDef.field) ? params.colDef.field : null;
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
            this.eApply.style.cssText = 'padding:7px 12px;border-radius:10px;border:1px solid rgba(34,197,94,.45);background:rgba(34,197,94,.12);cursor:pointer;font-weight:900;font-size:12px;color:#166534;margin-top:10px;float:right;';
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
                name: item.name || 'N/A',
                father_spouse_name: item.father_spouse_name || 'N/A',
                cnic: item.cnic || 'N/A',
                phone: item.phone || 'N/A',
                beneficiary_status: item.beneficiary_status || 'N/A',
                pwd_fname: item.pwd_fname || 'N/A',
                pwd_lname: item.pwd_lname || 'N/A',
                pwd_gender: item.pwd_gender || 'N/A',
                pwd_cnic: item.pwd_cnic || 'N/A',
                sms_date: item.sms_date || 'N/A',
                tehsil: item.tehsil || 'N/A',
                bvsissue: item.bvsissue || 'N/A',
                bvsremarks: item.bvsremarks || 'N/A',
                school_name: item.school_name || 'N/A'
            };
        });

        var gridApi = null;

        var columnDefs = [
            { headerName: '#', field: 'serial', width: 65, pinned: 'left', sortable: false, filter: false,
              cellRenderer: function(p){ var s=document.createElement('span'); s.className='serial-num'; s.textContent=p.value; return s; } },
            { headerName: 'Name', field: 'name', flex: 1.2, minWidth: 130, filter: ValueListFilter,
              cellRenderer: function(p){ var w=document.createElement('div'); w.className='name-cell'; w.innerHTML='<span class="name-text">'+(p.value||'N/A')+'</span><span class="name-sub">Account Holder</span>'; return w; } },
            { headerName: 'Father/Spouse', field: 'father_spouse_name', flex: 1.1, minWidth: 120, filter: ValueListFilter,
              cellRenderer: function(p){ var w=document.createElement('div'); w.className='name-cell'; w.innerHTML='<span class="name-text">'+(p.value||'N/A')+'</span><span class="name-sub">Father/Spouse</span>'; return w; } },
            { headerName: 'CNIC', field: 'cnic', flex: 0.9, minWidth: 120, filter: ValueListFilter,
              cellRenderer: function(p){ var w=document.createElement('div'); w.className='cnic-wrap'; w.innerHTML='<div class="cnic-icon"><i class="fa fa-id-card"></i></div><span class="cnic-text">'+(p.value||'N/A')+'</span>'; return w; } },
            { headerName: 'Phone', field: 'phone', width: 120, filter: ValueListFilter,
              cellRenderer: function(p){ return '<span style="font-family:var(--ff-mono);font-size:.8rem;">'+(p.value||'N/A')+'</span>'; } },
            { headerName: 'Status', field: 'beneficiary_status', width: 120, filter: ValueListFilter,
              cellRenderer: function(p){ var cls = p.value === 'self' ? 'self' : 'guardian'; return '<span class="status-badge '+cls+'">'+p.value+'</span>'; } },
            { headerName: 'PWD Info', field: 'pwd_fname', flex: 1.3, minWidth: 150, filter: ValueListFilter,
              cellRenderer: function(p){ var data = p.data; return '<div class="pwd-info-cell"><strong>'+(data.pwd_fname||'N/A')+' '+(data.pwd_lname||'')+'</strong><br><span style="color:#5a6a85;">Gender: '+(data.pwd_gender||'N/A')+' | CNIC: '+(data.pwd_cnic||'N/A')+'</span></div>'; } },
            { headerName: 'SMS Date', field: 'sms_date', width: 120, filter: ValueListFilter,
              cellRenderer: function(p){ return '<span style="font-family:var(--ff-mono);font-size:.75rem;">'+(p.value||'N/A')+'</span>'; } },
            { headerName: 'Tehsil', field: 'tehsil', width: 110, filter: ValueListFilter,
              cellRenderer: function(p){ return '<span style="font-size:.78rem;">'+(p.value||'N/A')+'</span>'; } },
            { headerName: 'BVS Issue', field: 'bvsissue', width: 110, filter: ValueListFilter,
              cellRenderer: function(p){ return '<span style="font-weight:600;color:#1a3c5e;">'+(p.value||'N/A')+'</span>'; } },
            { headerName: 'Remarks', field: 'bvsremarks', flex: 0.8, minWidth: 100, filter: ValueListFilter,
              cellRenderer: function(p){ return '<span style="font-size:.75rem;color:#5a6a85;">'+(p.value||'')+'</span>'; } },
            { headerName: 'BVS Change', field: 'bvs_change', width: 150, sortable: false, filter: false,
              cellRenderer: function(p) {
                var container = document.createElement('div');
                container.style.cssText = 'width:100%;display:flex;justify-content:center;';
                var select = document.createElement('select');
                select.className = 'bvs-select';
                select.style.width = '100%';
                var opt1 = document.createElement('option'); opt1.value = ''; opt1.textContent = 'Select';
                var opt2 = document.createElement('option'); opt2.value = 'pwd_died'; opt2.textContent = 'PWD Died';
                select.appendChild(opt1); select.appendChild(opt2);
                if (p.data.beneficiary_status !== 'self') {
                    var opt3 = document.createElement('option'); opt3.value = 'guardian_died'; opt3.textContent = 'Guardian Died';
                    select.appendChild(opt3);
                }
                var id = p.data.pwdpinfos_id;
                if (pendingSelections[id]) { select.value = pendingSelections[id]; }
                select.addEventListener('change', function() {
                    var action = this.value;
                    pendingSelections[id] = action;
                    if (action === 'pwd_died') {
                        openModal('pwdDiedModal');
                        document.getElementById('confirmPwdDied').onclick = function() {
                            $.ajax({
                                url: '{{ route('sed.verifier.sped.bvs.update') }}',
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    applicant_id: id,
                                    issue_id: 9
                                },
                                success: function(response) {
                                    alert(response.message);
                                    closeModal('pwdDiedModal');
                                    delete pendingSelections[id];
                                    gridApi.refreshCells({force: true});
                                },
                                error: function(xhr) {
                                    alert('Error: ' + (xhr.responseJSON?.message || 'Failed to update status'));
                                    closeModal('pwdDiedModal');
                                    select.value = '';
                                    delete pendingSelections[id];
                                }
                            });
                        };
                    } else if (action === 'guardian_died') {
                        openModal('guardianDiedModal');
                        document.getElementById('confirmGuardianDied').onclick = function() {
                            $.ajax({
                                url: '{{ route('sed.verifier.sped.bvs.update') }}',
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    applicant_id: id,
                                    issue_id: 10
                                },
                                success: function(response) {
                                    closeModal('guardianDiedModal');
                                    window.location.href = '{{ route('sed.verifier.sped.guardian.update.form', ['type' => 'guardian', 'id' => ':id']) }}'.replace(':id', id);
                                },
                                error: function(xhr) {
                                    alert('Error: ' + (xhr.responseJSON?.message || 'Failed to update status'));
                                    closeModal('guardianDiedModal');
                                    select.value = '';
                                    delete pendingSelections[id];
                                }
                            });
                        };
                    }
                });
                container.appendChild(select);
                return container;
              } },
            { headerName: 'Update Guardian', field: 'update_guardian', width: 130, sortable: false, filter: false,
              cellRenderer: function(p) {
                var container = document.createElement('div');
                container.style.cssText = 'width:100%;display:flex;justify-content:center;';
                var id = p.data.pwdpinfos_id;
                if (pendingSelections[id] === 'guardian_died') {
                    var btn = document.createElement('button');
                    btn.className = 'btn-form';
                    btn.textContent = 'Form';
                    btn.onclick = function() {
                        window.location.href = '{{ route('sed.verifier.sped.guardian.update.form', ['type' => 'guardian', 'id' => ':id']) }}'.replace(':id', id);
                    };
                    container.appendChild(btn);
                }
                return container;
              } }
        ];

        var gridOptions = {
            columnDefs: columnDefs,
            rowData: rowData,
            defaultColDef: { sortable: true, filter: ValueListFilter, resizable: true },
            pagination: true,
            paginationPageSize: 10,
            paginationPageSizeSelector: [5, 10, 20, 50, 100],
            animateRows: true,
            rowHeight: 68,
            headerHeight: 44,
            onGridReady: function(p){ gridApi=p.api; p.api.sizeColumnsToFit(); updateInfo(p.api); },
            onFilterChanged: function(p){ updateInfo(p.api); },
            onPaginationChanged: function(p){ updateInfo(p.api); }
        };

        gridApi = agGrid.createGrid(document.getElementById('spedGrid'), gridOptions);

        function updateInfo(api) {
            var shown = api.getDisplayedRowCount(), total = rowData.length;
            document.getElementById('recordsInfo').textContent = shown === total ? 'Total Records: ' + total : 'Showing ' + shown + ' of ' + total + ' records';
        }

        document.getElementById('gridSearch').addEventListener('input', function(){ gridApi.setGridOption('quickFilterText', this.value); });

        document.getElementById('exportBtn').addEventListener('click', function() {
            var data = [['#', 'Name', 'Father/Spouse', 'CNIC', 'Phone', 'Beneficiary Status', 'PWD Name', 'PWD Gender', 'PWD CNIC', 'SMS Date', 'Tehsil', 'BVS Issue', 'Remarks']];
            var i = 1, rowsToExport = [];
            gridApi.forEachNodeAfterFilterAndSort(function(node){ rowsToExport.push(node.data); });
            rowsToExport.forEach(function(row) {
                data.push([i++, row.name, row.father_spouse_name, row.cnic, row.phone, row.beneficiary_status, 
                    (row.pwd_fname||'') + ' ' + (row.pwd_lname||''), row.pwd_gender, row.pwd_cnic, 
                    row.sms_date, row.tehsil, row.bvsissue, row.bvsremarks]);
            });
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            XLSX.utils.book_append_sheet(wb, ws, 'SPED_BVS_Accounts');
            var d = new Date();
            XLSX.writeFile(wb, 'SPED_BVS_Accounts_' + d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0') + '.xlsx');
        });

        window.addEventListener('resize', function(){ setTimeout(function(){ if(gridApi) gridApi.sizeColumnsToFit(); }, 100); });

        // Close modals on outside click
        document.querySelectorAll('.modal-overlay').forEach(function(modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) this.classList.remove('active');
            });
        });
    </script>

</body>
</html>