<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Director Verification — Accounts</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/styles/ag-grid.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/styles/ag-theme-alpine.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #1a3c5e;
            --navy-dark:  #0f2035;
            --blue:       #2d6a9f;
            --blue-light: #3d82bf;
            --blue-pale:  rgba(61,130,191,.15);
            --green:      #4ade80;
            --green-d:    #22c55e;
            --red:        #f87171;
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
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none; z-index: 0;
        }

        /* ── TOPBAR ── */
        .topbar {
            width: 100%;
            background: rgba(15,32,53,.9);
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
        .brand-logo { width: 38px; height: 38px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; }
        .brand-name { font-family: var(--ff-head); font-size: .9rem; font-weight: 800; color: #fff; }
        .brand-sub  { font-size: .67rem; color: rgba(255,255,255,.38); letter-spacing: .04em; text-transform: uppercase; }
        .topbar-center {
            position: absolute; left: 50%; transform: translateX(-50%);
            display: flex; align-items: center; gap: 6px;
            font-size: .74rem; color: rgba(255,255,255,.38);
            font-weight: 500; letter-spacing: .05em; text-transform: uppercase;
        }
        .topbar-center .sep    { color: rgba(255,255,255,.15); }
        .topbar-center .active { color: rgba(255,255,255,.88); font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .topbar-link {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 16px; border-radius: 10px;
            background: rgba(61,130,191,.15); border: 1px solid rgba(61,130,191,.3);
            color: #7dc4f8; font-size: .75rem; font-weight: 700; text-decoration: none;
            transition: background .18s;
        }
        .topbar-link:hover { background: rgba(61,130,191,.28); }
        .live-badge { display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); border-radius: 20px; padding: 4px 14px; font-size: .7rem; color: rgba(255,255,255,.6); font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .live-dot { width: 6px; height: 6px; border-radius: 50%; background: #4ade80; animation: livePulse 1.8s infinite; }
        @keyframes livePulse { 0%{box-shadow:0 0 0 0 rgba(74,222,128,.6)} 70%{box-shadow:0 0 0 6px rgba(74,222,128,0)} 100%{box-shadow:0 0 0 0 rgba(74,222,128,0)} }

        /* ── PAGE ── */
        .page { width: 100%; max-width: 1420px; padding: clamp(24px,4vw,48px) clamp(16px,3vw,40px) 60px; flex: 1; position: relative; z-index: 1; }

        /* ── HERO ── */
        .hero { margin-bottom: 28px; animation: fadeSlide .4s ease both; }
        .hero-eyebrow { display: inline-flex; align-items: center; gap: 7px; background: rgba(255,255,255,.06); color: rgba(255,255,255,.6); border: 1px solid rgba(255,255,255,.12); border-radius: 20px; padding: 5px 15px; font-size: .68rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 12px; font-family: var(--ff-mono); }
        .hero-eyebrow .dot { width: 5px; height: 5px; border-radius: 50%; background: #4ade80; }
        .hero-title { font-family: var(--ff-head); font-size: clamp(1.6rem,3.5vw,2.4rem); font-weight: 800; color: #fff; line-height: 1.08; letter-spacing: -.03em; }
        .hero-title .accent { background: linear-gradient(135deg, var(--blue-light), #7dc4f8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero-desc { margin-top: 8px; font-size: .87rem; color: var(--text-sub); max-width: 560px; line-height: 1.65; }

        /* ── STATS ROW ── */
        .stats-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 22px; animation: fadeSlide .4s .08s ease both; }
        .stat { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 18px 20px 16px; position: relative; overflow: hidden; backdrop-filter: blur(8px); transition: transform .2s; }
        .stat:hover { transform: translateY(-2px); }
        .stat::after { content:''; position:absolute; top:14px; bottom:14px; left:0; width:3px; border-radius:0 3px 3px 0; }
        .stat.s-blue::after  { background: linear-gradient(180deg,#7dc4f8,var(--blue-light)); }
        .stat.s-green::after { background: linear-gradient(180deg,#86efac,var(--green-d)); }
        .stat.s-gold::after  { background: linear-gradient(180deg,#fcd34d,var(--gold)); }
        .stat.s-red::after   { background: linear-gradient(180deg,#fca5a5,#ef4444); }
        .stat-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 15px; margin-bottom: 10px; }
        .stat.s-blue  .stat-icon { background: rgba(61,130,191,.2);  color: #7dc4f8; }
        .stat.s-green .stat-icon { background: rgba(74,222,128,.15); color: #86efac; }
        .stat.s-gold  .stat-icon { background: rgba(201,151,58,.15); color: #fcd34d; }
        .stat.s-red   .stat-icon { background: rgba(248,113,113,.15);color: #fca5a5; }
        .stat-num { font-family: var(--ff-head); font-size: 1.9rem; font-weight: 800; color: #fff; line-height: 1; letter-spacing: -.03em; }
        .stat-lbl { font-size: .7rem; color: var(--text-muted); margin-top: 4px; font-weight: 500; font-family: var(--ff-mono); letter-spacing: .04em; text-transform: uppercase; }

        /* ── BULK ACTION BAR ── */
        .bulk-bar {
            background: linear-gradient(135deg, rgba(15,32,53,.95) 0%, rgba(26,60,94,.9) 100%);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 16px;
            padding: 16px 24px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            animation: fadeSlide .4s .12s ease both;
            position: relative;
            overflow: hidden;
        }
        .bulk-bar::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, rgba(201,151,58,.6), transparent);
        }
        .bulk-bar-label {
            display: flex; align-items: center; gap: 8px;
            font-family: var(--ff-head); font-size: .8rem; font-weight: 800; color: #fff;
            flex-shrink: 0;
        }
        .bulk-bar-label .icon-wrap {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(201,151,58,.15); border: 1px solid rgba(201,151,58,.3);
            display: flex; align-items: center; justify-content: center;
            color: #fcd34d; font-size: 13px;
        }
        .bulk-divider { width: 1px; height: 32px; background: rgba(255,255,255,.1); flex-shrink: 0; }

        /* Selection checkboxes area */
        .bulk-select-area { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .select-toggle-label {
            display: flex; align-items: center; gap: 7px;
            font-size: .78rem; color: rgba(255,255,255,.65); font-weight: 600; cursor: pointer;
            padding: 7px 14px; border-radius: 10px;
            background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1);
            transition: all .18s; user-select: none;
        }
        .select-toggle-label:hover { background: rgba(255,255,255,.1); }
        .select-toggle-label.intent-accept { background: rgba(74,222,128,.1); border-color: rgba(74,222,128,.3); color: #86efac; }
        .select-toggle-label.intent-reject { background: rgba(248,113,113,.1); border-color: rgba(248,113,113,.3); color: #fca5a5; }
        .select-toggle-label input[type=checkbox] { width: 15px; height: 15px; accent-color: #3d82bf; cursor: pointer; }

        .bulk-count-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 14px; border-radius: 20px;
            background: rgba(61,130,191,.2); border: 1px solid rgba(61,130,191,.3);
            color: #7dc4f8; font-size: .75rem; font-weight: 800; font-family: var(--ff-head);
            transition: all .2s;
        }
        .bulk-count-badge.has-accept { background: rgba(74,222,128,.15); border-color: rgba(74,222,128,.3); color: #4ade80; }
        .bulk-count-badge.has-reject  { background: rgba(248,113,113,.12); border-color: rgba(248,113,113,.3); color: #f87171; }
        .bulk-count-badge.has-count   { background: rgba(201,151,58,.2);  border-color: rgba(201,151,58,.3);  color: #fcd34d; }

        .bulk-actions { display: flex; align-items: center; gap: 8px; margin-left: auto; flex-wrap: wrap; }

        .btn-bulk-accept {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 22px; border-radius: 10px;
            background: rgba(74,222,128,.18); color: #15803d;
            border: 1px solid rgba(74,222,128,.4);
            font-size: .82rem; font-weight: 800; font-family: var(--ff-body);
            cursor: pointer; white-space: nowrap;
            transition: background .18s, transform .12s, opacity .18s;
        }
        .btn-bulk-accept:hover:not(:disabled)  { background: rgba(74,222,128,.3); transform: translateY(-1px); }
        .btn-bulk-accept:disabled { opacity: .4; cursor: not-allowed; }

        .btn-bulk-reject {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 22px; border-radius: 10px;
            background: rgba(248,113,113,.12); color: #b91c1c;
            border: 1px solid rgba(248,113,113,.35);
            font-size: .82rem; font-weight: 800; font-family: var(--ff-body);
            cursor: pointer; white-space: nowrap;
            transition: background .18s, transform .12s, opacity .18s;
        }
        .btn-bulk-reject:hover:not(:disabled)  { background: rgba(248,113,113,.24); transform: translateY(-1px); }
        .btn-bulk-reject:disabled { opacity: .4; cursor: not-allowed; }

        /* Pending-only notice chip */
        .pending-only-note {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: .68rem; color: rgba(255,255,255,.35); font-weight: 500; font-family: var(--ff-mono);
            padding: 4px 10px; border-radius: 20px;
            border: 1px solid rgba(255,255,255,.08);
            white-space: nowrap;
        }

        /* ── PANEL ── */
        .panel { background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; backdrop-filter: blur(12px); overflow: hidden; animation: fadeSlide .4s .18s ease both; }
        .panel-head { background: linear-gradient(135deg, rgba(15,32,53,.9) 0%, rgba(26,60,94,.8) 55%, rgba(45,106,159,.6) 100%); border-bottom: 1px solid rgba(255,255,255,.1); padding: 20px 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .panel-head-left { display: flex; align-items: center; gap: 14px; }
        .panel-head-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.9); font-size: 15px; }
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
        .filter-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .filter-pill { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: 20px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.05); font-size: .73rem; font-weight: 600; color: rgba(255,255,255,.5); cursor: pointer; transition: all .18s; font-family: var(--ff-body); white-space: nowrap; }
        .filter-pill:hover { border-color: rgba(61,130,191,.5); color: #7dc4f8; background: rgba(61,130,191,.12); }
        .filter-pill.active-blue { background: rgba(61,130,191,.4); color: #fff; border-color: rgba(61,130,191,.5); }
        .filter-pill.active-gold { background: rgba(201,151,58,.25); color: #fcd34d; border-color: rgba(201,151,58,.4); }
        .toolbar-right { margin-left: auto; display: flex; gap: 8px; }
        .btn-export { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: rgba(74,222,128,.18); color: #86efac; border: 1px solid rgba(74,222,128,.3); border-radius: 10px; font-size: .82rem; font-weight: 700; font-family: var(--ff-body); cursor: pointer; white-space: nowrap; transition: background .2s; }
        .btn-export:hover { background: rgba(74,222,128,.3); }

        /* ── AG GRID ── */
        #accountsGrid { width: 100%; height: 580px; }
        .ag-theme-alpine {
            --ag-font-family: 'DM Sans', sans-serif;
            --ag-font-size: 13.5px;
            --ag-background-color: #ffffff;
            --ag-header-background-color: #f0f2f5;
            --ag-header-foreground-color: #000000;
            --ag-row-hover-color: #eef4fb;
            --ag-selected-row-background-color: #d4e8f7;
            --ag-border-color: #dde4ee;
            --ag-odd-row-background-color: #f8fafc;
            --ag-row-border-color: #e8eef6;
            --ag-foreground-color: #1e2940;
            --ag-secondary-foreground-color: #5a6a85;
            --ag-checkbox-checked-color: #2d6a9f;
        }
        .ag-theme-alpine .ag-header-cell-label { font-weight: 700; justify-content: center; font-family: 'JetBrains Mono', monospace; font-size: .63rem; letter-spacing: .1em; text-transform: uppercase; color: #000 !important; }
        .ag-theme-alpine .ag-cell { display: flex; align-items: center; justify-content: center; }
        .ag-theme-alpine .ag-cell, .ag-theme-alpine .ag-cell span, .ag-theme-alpine .ag-cell div { color: #1e2940 !important; }
        .ag-theme-alpine .ag-row { color: #1e2940 !important; }
        .ag-theme-alpine .ag-paging-panel { color: #5a6a85 !important; background: rgba(0,0,0,.03); border-top: 1px solid rgba(0,0,0,.07); }

        /* ── Cell styles ── */
        .serial-num { font-weight: 700; font-size: .72rem; color: #5a6a85; width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; background: #e8eef6; border-radius: 6px; font-family: 'JetBrains Mono', monospace; }
        .name-cell { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 2px; padding-left: 4px; width: 100%; }
        .name-text { font-weight: 700; color: #1a3c5e; font-size: .875rem; }
        .name-sub  { font-size: .67rem; color: #5a6a85; }
        .cnic-wrap { display: inline-flex; align-items: center; gap: 7px; background: #eef4fb; border: 1px solid #dde4ee; border-radius: 7px; padding: 4px 10px; }
        .cnic-icon { width: 16px; height: 16px; background: rgba(61,130,191,.3); border-radius: 3px; display: flex; align-items: center; justify-content: center; color: #2d6a9f; font-size: 8px; }
        .cnic-text { font-family: 'JetBrains Mono', monospace; font-size: .8rem; color: #1e2940; letter-spacing: .4px; }
        .beneficiary-badge { display: inline-flex; align-items: center; gap: 5px; border-radius: 20px; padding: 5px 14px; font-size: .73rem; font-weight: 700; white-space: nowrap; }
        .badge-self { background: rgba(61,130,191,.15); color: #1d4ed8; border: 1px solid rgba(61,130,191,.3); }
        .badge-guardian { background: rgba(201,151,58,.15); color: #92400e; border: 1px solid rgba(201,151,58,.3); }
        .action-cell { display: flex; align-items: center; justify-content: center; gap: 7px; }
        .btn-accept { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border-radius: 8px; background: rgba(74,222,128,.15); color: #15803d; border: 1px solid rgba(74,222,128,.4); font-size: .75rem; font-weight: 700; font-family: 'DM Sans', sans-serif; cursor: pointer; white-space: nowrap; transition: background .18s, transform .12s; }
        .btn-accept:hover { background: rgba(74,222,128,.28); transform: translateY(-1px); }
        .btn-reject { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border-radius: 8px; background: rgba(248,113,113,.12); color: #b91c1c; border: 1px solid rgba(248,113,113,.35); font-size: .75rem; font-weight: 700; font-family: 'DM Sans', sans-serif; cursor: pointer; white-space: nowrap; transition: background .18s, transform .12s; }
        .btn-reject:hover { background: rgba(248,113,113,.24); transform: translateY(-1px); }
        .status-accepted { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px; background: rgba(74,222,128,.12); color: #15803d; border: 1px solid rgba(74,222,128,.3); font-size: .73rem; font-weight: 700; white-space: nowrap; }
        .status-rejected { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px; background: rgba(248,113,113,.1); color: #b91c1c; border: 1px solid rgba(248,113,113,.3); font-size: .73rem; font-weight: 700; white-space: nowrap; }

        /* ── CONFIRMATION MODAL ── */
        .modal-overlay { display: none; position: fixed; inset: 0; z-index: 9000; background: rgba(10,20,35,.75); backdrop-filter: blur(6px); align-items: center; justify-content: center; }
        .modal-overlay.active { display: flex; }
        .modal-box { background: #0f2035; border: 1px solid rgba(255,255,255,.14); border-radius: 20px; padding: 36px 40px 32px; max-width: 500px; width: 92%; box-shadow: 0 24px 64px rgba(0,0,0,.55); animation: modalPop .22s ease both; }
        @keyframes modalPop { from{opacity:0;transform:scale(.93) translateY(12px)} to{opacity:1;transform:scale(1) translateY(0)} }
        .modal-icon-wrap { width: 60px; height: 60px; border-radius: 16px; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .modal-icon-wrap.accept-icon { background: rgba(74,222,128,.15); border: 1px solid rgba(74,222,128,.3); color: #22c55e; }
        .modal-icon-wrap.reject-icon { background: rgba(248,113,113,.12); border: 1px solid rgba(248,113,113,.3); color: #ef4444; }
        .modal-title { font-family: 'Sora', sans-serif; font-size: 1.18rem; font-weight: 800; color: #fff; text-align: center; margin-bottom: 8px; }
        .modal-subtitle { font-size: .83rem; color: rgba(255,255,255,.5); text-align: center; line-height: 1.6; margin-bottom: 24px; }
        .modal-info-card { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-radius: 12px; padding: 14px 18px; margin-bottom: 26px; }
        .modal-info-row { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 7px; font-size: .78rem; }
        .modal-info-row:last-child { margin-bottom: 0; }
        .modal-info-label { color: rgba(255,255,255,.38); font-weight: 500; }
        .modal-info-value { color: #fff; font-weight: 700; text-align: right; word-break: break-word; }
        .modal-btn-row { display: flex; gap: 10px; }
        .modal-btn-cancel { flex: 1; padding: 11px; border-radius: 10px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); color: rgba(255,255,255,.65); font-weight: 700; font-family: 'DM Sans', sans-serif; font-size: .88rem; cursor: pointer; transition: background .18s; }
        .modal-btn-cancel:hover { background: rgba(255,255,255,.12); }
        .modal-btn-confirm { flex: 1.4; padding: 11px; border-radius: 10px; font-weight: 800; font-family: 'DM Sans', sans-serif; font-size: .88rem; cursor: pointer; border: none; transition: opacity .18s, transform .12s; }
        .modal-btn-confirm.confirm-accept { background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; }
        .modal-btn-confirm.confirm-reject { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; }
        .modal-btn-confirm:hover { opacity: .88; transform: translateY(-1px); }
        .modal-btn-confirm:disabled { opacity: .5; cursor: not-allowed; }

        /* Bulk progress bar in modal */
        .bulk-progress { margin-bottom: 16px; }
        .bulk-progress-bar { height: 6px; background: rgba(255,255,255,.1); border-radius: 10px; overflow: hidden; margin-top: 8px; }
        .bulk-progress-fill { height: 100%; border-radius: 10px; transition: width .3s ease; }
        .bulk-progress-fill.accept-fill { background: linear-gradient(90deg, #22c55e, #4ade80); }
        .bulk-progress-fill.reject-fill { background: linear-gradient(90deg, #ef4444, #f87171); }
        .bulk-progress-label { font-size: .75rem; color: rgba(255,255,255,.5); margin-top: 6px; text-align: center; }

        /* ── TOAST ── */
        .toast-container { position: fixed; bottom: 28px; right: 28px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; }
        .toast { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-radius: 14px; min-width: 300px; max-width: 400px; font-size: .85rem; font-weight: 600; font-family: 'DM Sans', sans-serif; box-shadow: 0 8px 32px rgba(0,0,0,.4); animation: toastIn .3s ease both; backdrop-filter: blur(12px); }
        .toast.toast-success { background: rgba(20,40,28,.95); border: 1px solid rgba(74,222,128,.3); color: #86efac; }
        .toast.toast-error   { background: rgba(40,15,15,.95);  border: 1px solid rgba(248,113,113,.3); color: #fca5a5; }
        .toast.toast-info    { background: rgba(15,30,53,.95);  border: 1px solid rgba(61,130,191,.3);  color: #7dc4f8; }
        .toast-close { margin-left: auto; cursor: pointer; opacity: .6; font-size: 14px; background: none; border: none; color: inherit; }
        @keyframes toastIn { from{opacity:0;transform:translateX(30px)} to{opacity:1;transform:translateX(0)} }

        /* Panel footer */
        .panel-foot { padding: 13px 28px; background: rgba(255,255,255,.02); border-top: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .foot-left { display: flex; align-items: center; gap: 10px; font-size: .8rem; color: rgba(255,255,255,.35); font-weight: 500; }
        .foot-divider { width: 1px; height: 14px; background: rgba(255,255,255,.12); }
        .foot-chip { display: inline-flex; align-items: center; gap: 5px; background: rgba(74,222,128,.12); color: rgba(74,222,128,.7); border: 1px solid rgba(74,222,128,.25); border-radius: 20px; padding: 4px 13px; font-size: .72rem; font-weight: 600; }
        .bg-blob { position: fixed; width: 500px; height: 500px; border-radius: 50%; background: radial-gradient(circle,rgba(201,151,58,.07) 0%,transparent 65%); bottom:-100px; left:-80px; pointer-events:none; z-index:0; }

        @keyframes fadeSlide { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

        @media (max-width:900px) { .stats-row{grid-template-columns:repeat(2,1fr)} .topbar-center{display:none} }
        @media (max-width:620px) { .toolbar{flex-direction:column;align-items:stretch} .search-box{max-width:100%} .toolbar-right{margin-left:0} #accountsGrid{height:500px} .bulk-bar{flex-direction:column;align-items:flex-start} .bulk-actions{margin-left:0;width:100%} .btn-bulk-accept,.btn-bulk-reject{flex:1;justify-content:center} }
        @media (max-width:420px) { .stats-row{grid-template-columns:1fr} }
    </style>
</head>
<body>
    <div class="bg-blob"></div>

    <!-- ── CONFIRMATION MODAL ── -->
    <div class="modal-overlay" id="confirmModal">
        <div class="modal-box">
            <div class="modal-icon-wrap" id="modalIcon"></div>
            <div class="modal-title" id="modalTitle"></div>
            <div class="modal-subtitle" id="modalSubtitle"></div>
            <div class="modal-info-card" id="modalInfoCard"></div>
            <div class="bulk-progress" id="bulkProgressWrap" style="display:none">
                <div class="bulk-progress-bar"><div class="bulk-progress-fill" id="bulkProgressFill" style="width:0%"></div></div>
                <div class="bulk-progress-label" id="bulkProgressLabel">Processing 0 of 0…</div>
            </div>
            <div class="modal-btn-row">
                <button class="modal-btn-cancel" id="modalCancelBtn" onclick="closeModal()">Cancel</button>
                <button class="modal-btn-confirm" id="modalConfirmBtn" onclick="submitAction()"></button>
            </div>
        </div>
    </div>

    <!-- ── TOAST CONTAINER ── -->
    <div class="toast-container" id="toastContainer"></div>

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
            <span class="active">Director Verification</span>
        </div>
        <div class="topbar-right">
            <a href="{{ route('director.topup.list') }}" class="topbar-link">
                <i class="fa fa-list-alt"></i> Topup List
            </a>
            <div class="live-badge"><span class="live-dot"></span> Live</div>
        </div>
    </header>

    <main class="page">

        @if(session('message'))
            <div style="display:flex;align-items:center;gap:10px;background:rgba(74,222,128,.1);color:#4ade80;border:1px solid rgba(74,222,128,.25);border-radius:10px;padding:12px 18px;margin-bottom:22px;font-size:.875rem;font-weight:500;">
                <i class="fa fa-check-circle"></i> {{ session('message') }}
            </div>
        @endif

        <div class="hero">
            <div class="hero-eyebrow"><span class="dot"></span> Director Verification Panel</div>
            <h1 class="hero-title">Accounts &mdash; <span class="accent">For TOPUP</span></h1>
            <p class="hero-desc">Accept or reject individual records, or use bulk actions to process multiple pending accounts at once.</p>
        </div>

        <!-- STATS -->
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
            <div class="stat s-blue">
                <div class="stat-icon"><i class="fa fa-building-o"></i></div>
                <div class="stat-num">{{ $schoolCount }}</div>
                <div class="stat-lbl">Institutes</div>
            </div>
        </div>

        <!-- ── BULK ACTION BAR ── -->
        <div class="bulk-bar">
            <div class="bulk-bar-label">
                <div class="icon-wrap"><i class="fa fa-bolt"></i></div>
                Bulk Actions
            </div>
            <div class="bulk-divider"></div>

            <div class="bulk-select-area">

                {{-- Step 1: Select all pending --}}
                <label class="select-toggle-label" id="lblSelectAllPending" title="Select all pending records">
                    <input type="checkbox" id="chkSelectAllPending" onchange="onSelectAllPendingChange(this)" />
                    <i class="fa fa-clock-o"></i> All Pending
                </label>

                {{-- Step 2a: Mark selected pending → Accept --}}
                <label class="select-toggle-label" id="lblMarkAccept" title="Select all pending and mark for acceptance">
                    <input type="checkbox" id="chkMarkAccept" onchange="onMarkAcceptChange(this)" />
                    <i class="fa fa-check-circle" style="color:#22c55e"></i> Mark to Accept
                </label>

                {{-- Step 2b: Mark selected pending → Reject --}}
                <label class="select-toggle-label" id="lblMarkReject" title="Select all pending and mark for rejection">
                    <input type="checkbox" id="chkMarkReject" onchange="onMarkRejectChange(this)" />
                    <i class="fa fa-times-circle" style="color:#ef4444"></i> Mark to Reject
                </label>

                <div class="bulk-count-badge" id="bulkCountBadge">
                    <i class="fa fa-check-square-o"></i>
                    <span id="bulkCountText">0 selected</span>
                </div>

                <span class="pending-only-note">
                    <i class="fa fa-info-circle"></i> Pending records only
                </span>
            </div>

            <div class="bulk-actions">
                <button class="btn-bulk-accept" id="btnBulkAccept" disabled onclick="openBulkModal('accept')">
                    <i class="fa fa-check-circle"></i> Accept Selected
                </button>
                <button class="btn-bulk-reject" id="btnBulkReject" disabled onclick="openBulkModal('reject')">
                    <i class="fa fa-times-circle"></i> Reject Selected
                </button>
            </div>
        </div>

        <!-- PANEL -->
        <div class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-table"></i></div>
                    <div>
                        <div class="panel-head-title">All Accounts — Director Verification</div>
                        <div class="panel-head-sub">Accept or reject each record individually or use bulk actions above</div>
                    </div>
                </div>
                <span class="count-pill">{{ $totalAccounts }} Records</span>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="gridSearch" placeholder="Search by name, CNIC, school, phone…" />
                </div>
                <div class="filter-pills">
                    <button class="filter-pill active-blue" id="fpAll"      onclick="applyFilter('all')"><i class="fa fa-list"></i> All</button>
                    <button class="filter-pill"             id="fpSelf"     onclick="applyFilter('self')"><i class="fa fa-user"></i> Self</button>
                    <button class="filter-pill"             id="fpGuardian" onclick="applyFilter('guardian')"><i class="fa fa-shield"></i> Guardian</button>
                    <button class="filter-pill"             id="fpPending"  onclick="applyFilter('pending')"><i class="fa fa-clock-o"></i> Pending</button>
                    <button class="filter-pill"             id="fpAccepted" onclick="applyFilter('accepted')"><i class="fa fa-check"></i> Accepted</button>
                    <button class="filter-pill"             id="fpRejected" onclick="applyFilter('rejected')"><i class="fa fa-times"></i> Rejected</button>
                </div>
                <div class="toolbar-right">
                    <button class="btn-export" id="exportBtn"><i class="fa fa-file-excel-o"></i> Export</button>
                </div>
            </div>

            <div id="accountsGrid" class="ag-theme-alpine"></div>

            <div class="panel-foot">
                <div class="foot-left">
                    <i class="fa fa-database" style="color:var(--text-muted)"></i>
                    <span id="recordsInfo">Total Records: {{ $totalAccounts }}</span>
                    <span class="foot-divider"></span>
                    <span style="font-size:.72rem;">SED = 2 active accounts</span>
                </div>
                <div class="foot-chip"><i class="fa fa-check-circle"></i> Director Verification</div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.2/dist/ag-grid-community.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script>
        var rawData         = @json($accounts->values());
        var verificationMap = @json($verificationMap ?? []);
        var t1ApprovalMap   = @json($t1ApprovalMap ?? []);
        var accountApprovalMap = @json($accountApprovalMap ?? []);
        var csrfToken       = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // ── State ──
        var pendingAction = null;
        var isBulkMode    = false;
        var selectedIds   = new Set();   // pwdpinfos_id values selected via checkboxes
        var bulkIntent    = null;         // 'accept' | 'reject' | null

        // ── Build rowData ──
        var rowData = rawData.map(function(item, idx) {
            var pwdId = item.pwdpinfos_id || null;

            // verificationMap keys are always strings in JSON (e.g. "123").
            // Controller stores 'accepted' or 'rejected' as string values.
            // We convert to numeric: 'accepted'->1, 'rejected'->0, missing->null (pending)
            var mapKey = String(pwdId);
            var mapRaw = verificationMap.hasOwnProperty(mapKey) ? verificationMap[mapKey] : null;

            // Normalise: accept both numeric (1/0) and string ('accepted'/'rejected') values
            var dirVerification = null;
            if (mapRaw === 1 || mapRaw === 'accepted')  dirVerification = 1;
            else if (mapRaw === 0 || mapRaw === 'rejected') dirVerification = 0;
            // else null = pending (no hcbop_topups row, or director_verification is NULL in DB)

            var dirStatus = dirVerification === 1 ? 'accepted'
                          : dirVerification === 0 ? 'rejected'
                          : null;
            var accountStage = accountApprovalMap.hasOwnProperty(mapKey) ? accountApprovalMap[mapKey] : null;
            var t1Stage = accountStage === 'deo_approved'
                ? 'deo_approved'
                : (t1ApprovalMap.hasOwnProperty(mapKey)
                    ? t1ApprovalMap[mapKey]
                    : (accountStage === 'verifier_approved' ? 'verifier_pending' : null));

            return {
                serial:              idx + 1,
                student_firstname:   item.student_firstname || 'N/A',
                student_lastname:    item.student_lastname  || 'N/A',
                student_cnic:        item.student_cnic      || 'N/A',
                account_holder_name: item.account_holder_name || 'N/A',
                account_holder_cnic: item.account_holder_cnic || 'N/A',
                phone:               item.phone   || 'N/A',
                address:             item.address || 'N/A',
                school_name:         item.school  || 'N/A',
                beneficiary_status:  item.beneficiary_status || 'self',
                pwdpinfos_id:        pwdId,
                director_verification: dirVerification, // null | 0 | 1  (matches DB column)
                director_status:       dirStatus,       // null | 'accepted' | 'rejected'
                t1_approval_stage:     t1Stage,
                _checked:              false
            };
        });

        // ── Derived datasets ──
        // director_verification in hcbop_topups: null = no row / pending, 1 = accepted, 0 = rejected
        // pending  → director_verification is null  (no hcbop_topups row yet)
        // accepted → director_verification === 1
        // rejected → director_verification === 0    (explicitly rejected — NOT null)
        var allData      = rowData;
        var selfData     = allData.filter(function(r){ return ['self','Self','SELF'].indexOf(r.beneficiary_status) !== -1; });
        var guardianData = allData.filter(function(r){ return ['guardian','Guardian','GUARDIAN'].indexOf(r.beneficiary_status) !== -1; });
        var pendingData  = allData.filter(function(r){
            return r.director_verification === null && r.t1_approval_stage === 'deo_approved';
        });
        var acceptedData = allData.filter(function(r){ return r.director_verification === 1; });
        var rejectedData = allData.filter(function(r){ return r.director_verification === 0; });

        // ── Checkbox renderer ──
        function CheckboxRenderer() {}
        CheckboxRenderer.prototype.init = function(params) {
            this.params = params;
            this.eGui = document.createElement('div');
            this.eGui.style.cssText = 'display:flex;align-items:center;justify-content:center;height:100%';
            var cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.style.cssText = 'width:16px;height:16px;accent-color:#2d6a9f;cursor:pointer;';

            var isPending = params.data.director_verification === null
                && params.data.t1_approval_stage === 'deo_approved';
            cb.checked  = !!params.data._checked;
            cb.disabled = !isPending;
            if (!isPending) cb.style.opacity = '0.3';

            cb.addEventListener('change', function() {
                if (!isPending) return;
                params.data._checked = cb.checked;
                if (cb.checked) selectedIds.add(params.data.pwdpinfos_id);
                else            selectedIds.delete(params.data.pwdpinfos_id);
                updateBulkControls();
            });
            this.eGui.appendChild(cb);
            this.cb = cb;
        };
        CheckboxRenderer.prototype.getGui  = function() { return this.eGui; };
        CheckboxRenderer.prototype.refresh = function(params) {
            var canSelect = params.data.director_verification === null
                && params.data.t1_approval_stage === 'deo_approved';
            this.cb.checked = !!params.data._checked;
            this.cb.disabled = !canSelect;
            this.cb.style.opacity = canSelect ? '1' : '0.3';
            return true;
        };
        CheckboxRenderer.prototype.destroy = function() {};

        // ── Column defs ──
        var columnDefs = [
            {
                headerName: '✓', field: '_checked',
                width: 52, minWidth: 50, maxWidth: 60,
                pinned: 'left', sortable: false, filter: false, resizable: false,
                cellRenderer: CheckboxRenderer,
                headerComponentParams: {
                    template: '<div class="ag-cell-label-container"><span class="ag-header-cell-text" style="cursor:default">✓</span></div>'
                }
            },
            {
                headerName: '#', field: 'serial',
                width: 68, minWidth: 58, maxWidth: 78,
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
                flex: 1.4, minWidth: 140, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'name-cell';
                    var full = (p.data.student_firstname || '') + ' ' + (p.data.student_lastname || '');
                    w.innerHTML = '<span class="name-text">' + full + '</span><span class="name-sub">PWD Student</span>';
                    return w;
                }
            },
            {
                headerName: 'Student CNIC', field: 'student_cnic',
                flex: 1.1, minWidth: 130, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'cnic-wrap';
                    w.innerHTML = '<div class="cnic-icon"><i class="fa fa-id-card"></i></div><span class="cnic-text">' + (p.value || 'N/A') + '</span>';
                    return w;
                }
            },
            {
                headerName: 'Account Holder', field: 'account_holder_name',
                flex: 1.3, minWidth: 140, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#a0aec0;font-size:.8rem;">N/A</span>';
                    var w = document.createElement('div');
                    w.className = 'name-cell';
                    w.innerHTML = '<span class="name-text">' + p.value + '</span><span class="name-sub">Account Holder</span>';
                    return w;
                }
            },
            {
                headerName: 'Holder CNIC', field: 'account_holder_cnic',
                flex: 1.1, minWidth: 130, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div');
                    w.className = 'cnic-wrap';
                    w.innerHTML = '<div class="cnic-icon"><i class="fa fa-id-card"></i></div><span class="cnic-text">' + (p.value || 'N/A') + '</span>';
                    return w;
                }
            },
            {
                headerName: 'Phone', field: 'phone',
                width: 118, minWidth: 105, maxWidth: 135, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    return '<span style="font-family:JetBrains Mono,monospace;font-size:.8rem;">' + (p.value || 'N/A') + '</span>';
                }
            },
            {
                headerName: 'Institute', field: 'school_name',
                flex: 1.2, minWidth: 140, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">N/A</span>';
                    return '<span style="font-size:.82rem;color:#1e2940;">' + p.value + '</span>';
                }
            },
            {
                headerName: 'Beneficiary', field: 'beneficiary_status',
                width: 120, minWidth: 110, maxWidth: 145, sortable: true, resizable: false,
                cellRenderer: function(p) {
                    var isSelf = ['self','Self','SELF'].indexOf(p.value) !== -1;
                    return '<span class="beneficiary-badge ' + (isSelf ? 'badge-self' : 'badge-guardian') + '">' +
                        (isSelf ? '<i class="fa fa-user"></i> Self' : '<i class="fa fa-shield"></i> Guardian') + '</span>';
                }
            },
            {
                headerName: 'Action', field: 'director_status',
                width: 200, minWidth: 188, maxWidth: 220,
                pinned: 'right', sortable: false, filter: false, resizable: false,
                cellRenderer: function(p) {
                    var status = p.data.director_status;
                    var pwdId  = p.data.pwdpinfos_id;
                    var name   = ((p.data.student_firstname || '') + ' ' + (p.data.student_lastname || '')).trim();

                    if (status === 'accepted') {
                        return '<span class="status-accepted"><i class="fa fa-check-circle"></i> Accepted</span>';
                    }
                    if (status === 'rejected') {
                        return '<span class="status-rejected"><i class="fa fa-times-circle"></i> Rejected</span>';
                    }

                    if (p.data.t1_approval_stage !== 'deo_approved') {
                        var stageLabels = {
                            verifier_pending: 'Waiting for verifier',
                            verifier_rejected: 'Verifier rejected',
                            deo_pending: 'Waiting for DEO',
                            deo_rejected: 'DEO rejected',
                            admin_approved: 'Already approved'
                        };
                        var stageLabel = stageLabels[p.data.t1_approval_stage] || 'Not submitted for T1 approval';
                        return '<span class="status-rejected" style="background:#f1f5f9;color:#475569;border-color:#cbd5e1;">' +
                            '<i class="fa fa-clock-o"></i> ' + stageLabel + '</span>';
                    }

                    var wrap = document.createElement('div');
                    wrap.className = 'action-cell';

                    var aBtn = document.createElement('button');
                    aBtn.className = 'btn-accept';
                    aBtn.innerHTML = '<i class="fa fa-check"></i> Accept';
                    aBtn.addEventListener('click', function() { openSingleModal(p.node, pwdId, name, 'accept'); });

                    var rBtn = document.createElement('button');
                    rBtn.className = 'btn-reject';
                    rBtn.innerHTML = '<i class="fa fa-times"></i> Reject';
                    rBtn.addEventListener('click', function() { openSingleModal(p.node, pwdId, name, 'reject'); });

                    wrap.appendChild(aBtn);
                    wrap.appendChild(rBtn);
                    return wrap;
                }
            }
        ];

        // ── Grid init ──
        var gridApi = null;
        agGrid.createGrid(document.getElementById('accountsGrid'), {
            columnDefs: columnDefs,
            rowData: rowData,
            defaultColDef: {
                sortable: true, resizable: true,
                cellStyle: { display: 'flex', alignItems: 'center', justifyContent: 'center' }
            },
            pagination: true,
            paginationPageSize: 10,
            paginationPageSizeSelector: [5, 10, 20, 50, 100],
            animateRows: true,
            rowHeight: 64,
            headerHeight: 44,
            onGridReady: function(p) { gridApi = p.api; p.api.sizeColumnsToFit(); updateInfo(p.api); },
            onFilterChanged:    function(p) { updateInfo(p.api); },
            onPaginationChanged: function(p) { updateInfo(p.api); }
        });

        function updateInfo(api) {
            var shown = api.getDisplayedRowCount(), total = rowData.length;
            document.getElementById('recordsInfo').textContent =
                shown === total ? 'Total Records: ' + total : 'Showing ' + shown + ' of ' + total + ' records';
        }

        document.getElementById('gridSearch').addEventListener('input', function() {
            gridApi.setGridOption('quickFilterText', this.value);
        });

        // ── Filter pills ──
        function applyFilter(type) {
            ['fpAll','fpSelf','fpGuardian','fpPending','fpAccepted','fpRejected'].forEach(function(id) {
                document.getElementById(id).className = 'filter-pill';
            });
            var map = {
                all:      { id: 'fpAll',      cls: 'active-blue', data: allData },
                self:     { id: 'fpSelf',     cls: 'active-blue', data: selfData },
                guardian: { id: 'fpGuardian', cls: 'active-gold', data: guardianData },
                pending:  { id: 'fpPending',  cls: 'active-blue', data: pendingData },
                accepted: { id: 'fpAccepted', cls: 'active-blue', data: acceptedData },
                rejected: { id: 'fpRejected', cls: 'active-gold', data: rejectedData }
            };
            var e = map[type] || map.all;
            document.getElementById(e.id).classList.add(e.cls);
            gridApi.setGridOption('rowData', e.data);
        }

        // ── Helper: reset all bulk checkboxes ──
        function resetBulkCheckboxes() {
            ['chkSelectAllPending', 'chkMarkAccept', 'chkMarkReject'].forEach(function(id) {
                document.getElementById(id).checked = false;
            });
            document.getElementById('lblMarkAccept').classList.remove('intent-accept');
            document.getElementById('lblMarkReject').classList.remove('intent-reject');
            bulkIntent = null;
        }

        // ── Helper: clear all row selections ──
        function clearAllSelections() {
            allData.forEach(function(r) { r._checked = false; });
            selectedIds.clear();
        }

        // ── Bulk checkbox: "All Pending" ──
        // Selects every pending row but does NOT commit intent yet.
        // User must then click Accept Selected or Reject Selected.
        function onSelectAllPendingChange(chk) {
            // Clear other checkboxes
            document.getElementById('chkMarkAccept').checked = false;
            document.getElementById('chkMarkReject').checked = false;
            document.getElementById('lblMarkAccept').classList.remove('intent-accept');
            document.getElementById('lblMarkReject').classList.remove('intent-reject');
            bulkIntent = null;

            clearAllSelections();

            if (chk.checked) {
                pendingData.forEach(function(r) {
                    r._checked = true;
                    selectedIds.add(r.pwdpinfos_id);
                });
            }

            if (gridApi) gridApi.refreshCells({ force: true });
            updateBulkControls();
        }

        // ── Bulk checkbox: "Mark to Accept" ──
        // Selects all pending rows AND sets intent = accept.
        function onMarkAcceptChange(chk) {
            document.getElementById('chkSelectAllPending').checked = false;
            document.getElementById('chkMarkReject').checked = false;
            document.getElementById('lblMarkReject').classList.remove('intent-reject');

            clearAllSelections();

            if (chk.checked) {
                bulkIntent = 'accept';
                document.getElementById('lblMarkAccept').classList.add('intent-accept');
                pendingData.forEach(function(r) {
                    r._checked = true;
                    selectedIds.add(r.pwdpinfos_id);
                });
            } else {
                bulkIntent = null;
                document.getElementById('lblMarkAccept').classList.remove('intent-accept');
            }

            if (gridApi) gridApi.refreshCells({ force: true });
            updateBulkControls();
        }

        // ── Bulk checkbox: "Mark to Reject" ──
        // Selects all pending rows AND sets intent = reject.
        function onMarkRejectChange(chk) {
            document.getElementById('chkSelectAllPending').checked = false;
            document.getElementById('chkMarkAccept').checked = false;
            document.getElementById('lblMarkAccept').classList.remove('intent-accept');

            clearAllSelections();

            if (chk.checked) {
                bulkIntent = 'reject';
                document.getElementById('lblMarkReject').classList.add('intent-reject');
                pendingData.forEach(function(r) {
                    r._checked = true;
                    selectedIds.add(r.pwdpinfos_id);
                });
            } else {
                bulkIntent = null;
                document.getElementById('lblMarkReject').classList.remove('intent-reject');
            }

            if (gridApi) gridApi.refreshCells({ force: true });
            updateBulkControls();
        }

        // ── Update bulk bar counters & buttons ──
        function updateBulkControls() {
            var count = selectedIds.size;
            var badge = document.getElementById('bulkCountBadge');
            document.getElementById('bulkCountText').textContent = count + ' selected';

            // Badge colour depends on intent
            badge.className = 'bulk-count-badge';
            if (count > 0) {
                if (bulkIntent === 'accept')      badge.classList.add('has-accept');
                else if (bulkIntent === 'reject') badge.classList.add('has-reject');
                else                              badge.classList.add('has-count');
            }

            document.getElementById('btnBulkAccept').disabled = count === 0;
            document.getElementById('btnBulkReject').disabled = count === 0;
        }

        // ── Single-row modal ──
        function openSingleModal(rowNode, pwdpinfosId, studentName, action) {
            isBulkMode    = false;
            pendingAction = { rowNode: rowNode, pwdpinfosId: pwdpinfosId, studentName: studentName, action: action };
            var isAccept  = action === 'accept';

            document.getElementById('modalIcon').className    = 'modal-icon-wrap ' + (isAccept ? 'accept-icon' : 'reject-icon');
            document.getElementById('modalIcon').innerHTML    = isAccept ? '<i class="fa fa-check-circle"></i>' : '<i class="fa fa-times-circle"></i>';
            document.getElementById('modalTitle').textContent = isAccept ? 'Confirm Acceptance' : 'Confirm Rejection';
            document.getElementById('modalSubtitle').textContent = isAccept
                ? 'This will approve the record for topup.'
                : 'This record will be rejected for topup.';
            document.getElementById('modalInfoCard').innerHTML =
                '<div class="modal-info-row"><span class="modal-info-label">Student</span><span class="modal-info-value">' + studentName + '</span></div>' +
                '<div class="modal-info-row"><span class="modal-info-label">PWD ID</span><span class="modal-info-value">#' + pwdpinfosId + '</span></div>' +
                '<div class="modal-info-row"><span class="modal-info-label">Action</span><span class="modal-info-value" style="color:' + (isAccept ? '#22c55e' : '#ef4444') + ';">' + (isAccept ? 'Accept & Approve' : 'Reject') + '</span></div>';

            document.getElementById('bulkProgressWrap').style.display = 'none';
            var btn = document.getElementById('modalConfirmBtn');
            btn.textContent = isAccept ? 'Yes, Accept' : 'Yes, Reject';
            btn.className   = 'modal-btn-confirm ' + (isAccept ? 'confirm-accept' : 'confirm-reject');
            btn.disabled    = false;
            document.getElementById('modalCancelBtn').style.display = '';
            document.getElementById('confirmModal').classList.add('active');
        }

        // ── Bulk modal ──
        // action param comes from the button click ('accept' or 'reject').
        // If bulkIntent was already set via checkbox, that is used too —
        // but the button click always takes priority so the director can
        // override the pre-selection intent at the last second.
        function openBulkModal(action) {
            if (selectedIds.size === 0) return;

            var effectiveAction = action; // button click wins
            pendingAction = { action: effectiveAction };
            var isAccept  = effectiveAction === 'accept';

            document.getElementById('modalIcon').className = 'modal-icon-wrap ' + (isAccept ? 'accept-icon' : 'reject-icon');
            document.getElementById('modalIcon').innerHTML = isAccept ? '<i class="fa fa-layer-group"></i>' : '<i class="fa fa-ban"></i>';
            document.getElementById('modalTitle').textContent = isAccept ? 'Bulk Accept' : 'Bulk Reject';
            document.getElementById('modalSubtitle').textContent =
                'You are about to ' + effectiveAction + ' ' + selectedIds.size + ' pending record(s). This cannot be undone easily.';
            document.getElementById('modalInfoCard').innerHTML =
                '<div class="modal-info-row"><span class="modal-info-label">Records Selected</span><span class="modal-info-value">' + selectedIds.size + '</span></div>' +
                '<div class="modal-info-row"><span class="modal-info-label">Records Type</span><span class="modal-info-value">Pending only</span></div>' +
                '<div class="modal-info-row"><span class="modal-info-label">Action</span><span class="modal-info-value" style="color:' + (isAccept ? '#22c55e' : '#ef4444') + ';">' + (isAccept ? 'Bulk Accept All' : 'Bulk Reject All') + '</span></div>';

            document.getElementById('bulkProgressWrap').style.display = 'none';
            var btn = document.getElementById('modalConfirmBtn');
            btn.textContent = isAccept ? 'Yes, Accept All' : 'Yes, Reject All';
            btn.className   = 'modal-btn-confirm ' + (isAccept ? 'confirm-accept' : 'confirm-reject');
            btn.disabled    = false;
            document.getElementById('modalCancelBtn').style.display = '';
            document.getElementById('confirmModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('confirmModal').classList.remove('active');
            pendingAction = null;
            isBulkMode    = false;
        }
        document.getElementById('confirmModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // ── Submit single row via AJAX ──
        function submitSingle(pwdpinfosId, action, rowNode) {
            return fetch('{{ route("director.verify") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ pwdpinfos_id: pwdpinfosId, action: action })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    // Sync local state with what the controller just saved:
                    // director_verification: 1 = accepted, 0 = rejected (matches DB column)
                    var newDirVerification = action === 'accept' ? 1 : 0;
                    var newDirStatus       = action === 'accept' ? 'accepted' : 'rejected';
                    verificationMap[pwdpinfosId] = newDirVerification;

                    // Update the row in allData
                    allData.forEach(function(r) {
                        if (r.pwdpinfos_id === pwdpinfosId) {
                            r.director_verification = newDirVerification;
                            r.director_status       = newDirStatus;
                            r.t1_approval_stage     = action === 'accept' ? 'admin_approved' : 'admin_rejected';
                            r._checked              = false;
                        }
                    });

                    // Rebuild derived arrays with correct rules:
                    // pending  → director_verification === null  (no hcbop_topups row)
                    // accepted → director_verification === 1
                    // rejected → director_verification === 0  (NOT null — explicit rejection)
                    pendingData  = allData.filter(function(r) {
                        return r.director_verification === null && r.t1_approval_stage === 'deo_approved';
                    });
                    acceptedData = allData.filter(function(r) { return r.director_verification === 1; });
                    rejectedData = allData.filter(function(r) { return r.director_verification === 0; });

                    selectedIds.delete(pwdpinfosId);

                    if (rowNode) {
                        rowNode.data.director_verification = newDirVerification;
                        rowNode.data.director_status       = newDirStatus;
                        rowNode.data.t1_approval_stage     = action === 'accept' ? 'admin_approved' : 'admin_rejected';
                        rowNode.data._checked              = false;
                        rowNode.setData(rowNode.data);
                    }
                }
                return data;
            });
        }

        // ── Main submit handler (single or bulk) ──
        function submitAction() {
            if (!pendingAction) return;

            var btn       = document.getElementById('modalConfirmBtn');
            var cancelBtn = document.getElementById('modalCancelBtn');
            btn.disabled  = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing…';

            var isBulk = !pendingAction.rowNode && selectedIds.size > 0;

            if (!isBulk && pendingAction.rowNode) {
                // ── Single row ──
                submitSingle(pendingAction.pwdpinfosId, pendingAction.action, pendingAction.rowNode)
                    .then(function(data) {
                        if (data.success) showToast(data.message || 'Record updated successfully.', 'success');
                        else              showToast(data.message || 'An error occurred.', 'error');
                    })
                    .catch(function() { showToast('Network error. Please try again.', 'error'); })
                    .finally(function() {
                        closeModal();
                        updateBulkControls();
                        if (gridApi) gridApi.refreshCells({ force: true });
                    });

            } else {
                // ── Bulk rows ──
                cancelBtn.style.display = 'none';

                var progressWrap  = document.getElementById('bulkProgressWrap');
                var progressFill  = document.getElementById('bulkProgressFill');
                var progressLabel = document.getElementById('bulkProgressLabel');
                progressWrap.style.display = 'block';

                var fillClass = pendingAction.action === 'accept' ? 'accept-fill' : 'reject-fill';
                progressFill.className = 'bulk-progress-fill ' + fillClass;

                var idsArray = Array.from(selectedIds);
                var total    = idsArray.length;
                var done     = 0;
                var errors   = 0;

                function processNext(index) {
                    if (index >= total) {
                        var actionLabel = pendingAction.action === 'accept' ? 'acceptance' : 'rejection';
                        showToast(
                            'Bulk ' + actionLabel + ' complete. ' + done + ' done' + (errors ? ', ' + errors + ' errors.' : '.'),
                            errors ? 'error' : 'success'
                        );
                        closeModal();

                        // Reset all bulk controls
                        clearAllSelections();
                        resetBulkCheckboxes();
                        updateBulkControls();

                        if (gridApi) gridApi.refreshCells({ force: true });
                        return;
                    }

                    var id = idsArray[index];
                    submitSingle(id, pendingAction.action, null)
                        .then(function(data) {
                            if (data.success) done++;
                            else              errors++;
                        })
                        .catch(function() { errors++; })
                        .finally(function() {
                            var pct = Math.round(((index + 1) / total) * 100);
                            progressFill.style.width  = pct + '%';
                            progressLabel.textContent = 'Processing ' + (index + 1) + ' of ' + total + '…';
                            processNext(index + 1);
                        });
                }

                processNext(0);
            }
        }

        // ── Toast notifications ──
        function showToast(msg, type) {
            var tc = document.getElementById('toastContainer');
            var t  = document.createElement('div');
            t.className = 'toast toast-' + type;
            var icon = type === 'success' ? 'fa-check-circle' : type === 'info' ? 'fa-info-circle' : 'fa-exclamation-circle';
            t.innerHTML =
                '<i class="fa ' + icon + '"></i> <span>' + msg + '</span>' +
                '<button class="toast-close" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>';
            tc.appendChild(t);
            setTimeout(function() { if (t.parentElement) t.remove(); }, 5000);
        }

        // ── Export to Excel ──
        document.getElementById('exportBtn').addEventListener('click', function() {
            var data = [['#','Student Name','Student CNIC','Account Holder','Holder CNIC','Phone','Address','Institute','Beneficiary','Director Status']];
            var i = 1, rows = [];
            gridApi.forEachNodeAfterFilterAndSort(function(n) { rows.push(n.data); });
            rows.forEach(function(row) {
                var sl = row.director_status === 'accepted' ? 'Accepted' : row.director_status === 'rejected' ? 'Rejected' : 'Pending';
                var isSelf = ['self','Self','SELF'].indexOf(row.beneficiary_status) !== -1;
                data.push([
                    i++,
                    (row.student_firstname || '') + ' ' + (row.student_lastname || ''),
                    row.student_cnic,
                    row.account_holder_name,
                    row.account_holder_cnic,
                    row.phone,
                    row.address,
                    row.school_name,
                    isSelf ? 'Self' : 'Guardian',
                    sl
                ]);
            });
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            ws['!cols'] = [
                {wch:5},{wch:30},{wch:18},{wch:28},{wch:18},
                {wch:15},{wch:40},{wch:30},{wch:12},{wch:12}
            ];
            XLSX.utils.book_append_sheet(wb, ws, 'Accounts');
            var d  = new Date();
            var ds = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
            XLSX.writeFile(wb, 'Director_Accounts_' + ds + '.xlsx');
        });

        window.addEventListener('resize', function() {
            setTimeout(function() { if (gridApi) gridApi.sizeColumnsToFit(); }, 100);
        });
    </script>
</body>
</html>