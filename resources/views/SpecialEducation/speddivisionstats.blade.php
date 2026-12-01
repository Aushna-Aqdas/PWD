<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SPED Account</title>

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
        .stats-row { display: grid; grid-template-columns: repeat(5,1fr); gap: 14px; margin-bottom: 24px; animation: fadeSlide .4s .08s ease both; }

        .stat { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 18px 20px 16px; position: relative; overflow: hidden; backdrop-filter: blur(8px); transition: transform .2s, background .2s; cursor: default; }
        .stat:hover { transform: translateY(-3px); background: rgba(255,255,255,.07); }
        .stat::after { content: ''; position: absolute; top: 14px; bottom: 14px; left: 0; width: 3px; border-radius: 0 3px 3px 0; }
        .stat.s-blue::after  { background: linear-gradient(180deg, #7dc4f8, var(--blue-light)); }
        .stat.s-green::after { background: linear-gradient(180deg, #86efac, var(--green-d)); }
        .stat.s-gold::after  { background: linear-gradient(180deg, #fcd34d, var(--gold)); }
        .stat.s-red::after   { background: linear-gradient(180deg, #fca5a5, #ef4444); }

        .stat-icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 12px; }
        .stat.s-blue  .stat-icon { background: rgba(61,130,191,.2);  color: #7dc4f8; }
        .stat.s-green .stat-icon { background: rgba(74,222,128,.15);  color: #86efac; }
        .stat.s-gold  .stat-icon { background: rgba(201,151,58,.15);  color: #fcd34d; }
        .stat.s-red   .stat-icon { background: rgba(248,113,113,.15); color: #fca5a5; }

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

        /* ── Action Buttons ── */
        .action-cell { display: flex; align-items: center; justify-content: center; gap: 7px; }

        .btn-accept {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 14px; border-radius: 8px;
            background: rgba(74,222,128,.15); color: #15803d;
            border: 1px solid rgba(74,222,128,.4);
            font-size: .75rem; font-weight: 700; font-family: 'DM Sans', sans-serif;
            cursor: pointer; white-space: nowrap;
            transition: background .18s, transform .12s, box-shadow .18s;
        }
        .btn-accept:hover  { background: rgba(74,222,128,.28); box-shadow: 0 2px 8px rgba(74,222,128,.2); transform: translateY(-1px); }
        .btn-accept:active { transform: translateY(0); }
        .btn-accept:disabled { opacity: .45; cursor: not-allowed; transform: none; }

        .btn-reject {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 14px; border-radius: 8px;
            background: rgba(248,113,113,.12); color: #b91c1c;
            border: 1px solid rgba(248,113,113,.35);
            font-size: .75rem; font-weight: 700; font-family: 'DM Sans', sans-serif;
            cursor: pointer; white-space: nowrap;
            transition: background .18s, transform .12s, box-shadow .18s;
        }
        .btn-reject:hover  { background: rgba(248,113,113,.24); box-shadow: 0 2px 8px rgba(248,113,113,.18); transform: translateY(-1px); }
        .btn-reject:active { transform: translateY(0); }
        .btn-reject:disabled { opacity: .45; cursor: not-allowed; transform: none; }

        /* Already‑decided badges */
        .status-accepted { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px; background: rgba(74,222,128,.12); color: #15803d; border: 1px solid rgba(74,222,128,.3); font-size: .73rem; font-weight: 700; white-space: nowrap; }
        .status-rejected { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px; background: rgba(248,113,113,.1);  color: #b91c1c;  border: 1px solid rgba(248,113,113,.3); font-size: .73rem; font-weight: 700; white-space: nowrap; }
        .status-pending { display:inline-flex; align-items:center; gap:5px; padding:5px 12px; border-radius:20px; background: rgba(255,255,255,.08); color: rgba(255,255,255,.55); border: 1px solid rgba(255,255,255,.15); font-size:.73rem; font-weight:700; white-space:nowrap; }
        /* ── CONFIRMATION MODAL ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0; z-index: 9000;
            background: rgba(10,20,35,.72);
            backdrop-filter: blur(6px);
            align-items: center; justify-content: center;
        }
        .modal-overlay.active { display: flex; }

        .modal-box {
            background: #0f2035;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 20px;
            padding: 36px 40px 32px;
            max-width: 460px; width: 92%;
            box-shadow: 0 24px 64px rgba(0,0,0,.55);
            animation: modalPop .22s ease both;
            position: relative;
        }
        @keyframes modalPop { from { opacity:0; transform: scale(.93) translateY(12px); } to { opacity:1; transform: scale(1) translateY(0); } }

        .modal-icon-wrap {
            width: 60px; height: 60px; border-radius: 16px; margin: 0 auto 20px;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .modal-icon-wrap.accept-icon { background: rgba(74,222,128,.15);  border: 1px solid rgba(74,222,128,.3);  color: #22c55e; }
        .modal-icon-wrap.reject-icon { background: rgba(248,113,113,.12); border: 1px solid rgba(248,113,113,.3); color: #ef4444; }

        .modal-title { font-family: 'Sora', sans-serif; font-size: 1.18rem; font-weight: 800; color: #fff; text-align: center; margin-bottom: 8px; }
        .modal-subtitle { font-size: .83rem; color: rgba(255,255,255,.5); text-align: center; line-height: 1.6; margin-bottom: 24px; }

        .modal-info-card {
            background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px; padding: 14px 18px; margin-bottom: 26px;
        }
        .modal-info-row { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 7px; font-size: .78rem; }
        .modal-info-row:last-child { margin-bottom: 0; }
        .modal-info-label { color: rgba(255,255,255,.38); font-weight: 500; flex-shrink: 0; }
        .modal-info-value { color: #fff; font-weight: 700; text-align: right; word-break: break-word; }

        .modal-btn-row { display: flex; gap: 10px; }
        .modal-btn-cancel {
            flex: 1; padding: 11px; border-radius: 10px;
            background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14);
            color: rgba(255,255,255,.65); font-weight: 700; font-family: 'DM Sans', sans-serif;
            font-size: .88rem; cursor: pointer; transition: background .18s;
        }
        .modal-btn-cancel:hover { background: rgba(255,255,255,.12); }

        .modal-btn-confirm {
            flex: 1.4; padding: 11px; border-radius: 10px;
            font-weight: 800; font-family: 'DM Sans', sans-serif;
            font-size: .88rem; cursor: pointer; border: none;
            transition: opacity .18s, transform .12s;
        }
        .modal-btn-confirm.confirm-accept { background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; }
        .modal-btn-confirm.confirm-reject { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; }
        .modal-btn-confirm:hover  { opacity: .88; transform: translateY(-1px); }
        .modal-btn-confirm:active { transform: translateY(0); }
        .modal-btn-confirm:disabled { opacity: .5; cursor: not-allowed; }

        /* ── TOAST ── */
        .toast-container { position: fixed; bottom: 28px; right: 28px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; }
        .toast {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 20px; border-radius: 14px; min-width: 300px; max-width: 400px;
            font-size: .85rem; font-weight: 600; font-family: 'DM Sans', sans-serif;
            box-shadow: 0 8px 32px rgba(0,0,0,.4);
            animation: toastIn .3s ease both;
            backdrop-filter: blur(12px);
        }
        .toast.toast-success { background: rgba(20,40,28,.95); border: 1px solid rgba(74,222,128,.3); color: #86efac; }
        .toast.toast-error   { background: rgba(40,15,15,.95);  border: 1px solid rgba(248,113,113,.3); color: #fca5a5; }
        .toast-close { margin-left: auto; cursor: pointer; opacity: .6; font-size: 14px; background: none; border: none; color: inherit; }
        @keyframes toastIn { from { opacity:0; transform: translateX(30px); } to { opacity:1; transform: translateX(0); } }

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

        @media (max-width: 1100px) { .stats-row { grid-template-columns: repeat(3,1fr); } }
        @media (max-width: 900px) { .stats-row { grid-template-columns: repeat(2,1fr); } .topbar-center { display: none; } }
        @media (max-width: 620px) { .toolbar { flex-direction: column; align-items: stretch; } .search-box { max-width: 100%; } .filter-pills { flex-wrap: wrap; } .toolbar-right { margin-left: 0; } .btn-export { justify-content: center; } #accountsGrid { height: 500px; } .legend { display: none; } }
        @media (max-width: 420px) { .stats-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="bg-blob-gold"></div>

    <!-- ── CONFIRMATION MODAL ── -->
    <div class="modal-overlay" id="confirmModal">
        <div class="modal-box">
            <div class="modal-icon-wrap" id="modalIcon"></div>
            <div class="modal-title"  id="modalTitle"></div>
            <div class="modal-subtitle" id="modalSubtitle"></div>
            <div class="modal-info-card" id="modalInfoCard"></div>
            <div class="modal-btn-row">
                <button class="modal-btn-cancel" onclick="closeModal()">Cancel</button>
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
            <div class="hero-eyebrow"><span class="dot"></span> Director Verification Panel</div>
            <h1 class="hero-title">Accounts Opened &mdash; <span class="accent">PWDs</span></h1>
            <p class="hero-desc">Review and verify each account. Accept to grant director approval or Reject to deny.</p>
        </div>

        <div class="stats-row">
            <a href="{{ route('bop.create') }}"
            class="stat s-blue"
            style="text-decoration:none;display:block;"
            target="_blank"
            rel="noopener noreferrer">
                <div class="stat-icon"><i class="fa fa-users"></i></div>
                <div class="stat-num">{{ $totalAccounts }}</div>
                <div class="stat-lbl">TOTAL ACCOUNTS <i class="fa fa-arrow-right" style="font-size:10px; margin-left:4px;"></i></div>
            </a>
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
            <div class="stat s-green">
                <div class="stat-icon"><i class="fa fa-credit-card"></i></div>
                <div class="stat-num">{{ $cardReceivedYesCount }}</div>
                <div class="stat-lbl">Cards Received</div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div class="panel-head-left">
                    <div class="panel-head-icon"><i class="fa fa-table"></i></div>
                    <div>
                        <div class="panel-head-title">Accounts Opened Records</div>
                        <div class="panel-head-sub">Accept or Reject each record for director verification</div>
                    </div>
                </div>
                <span class="count-pill">{{ $totalAccounts }} Records</span>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="gridSearch" placeholder="Search by Student Name, CNIC, Account Holder, Phone, Address, School, District..." />
                </div>
                <div class="filter-pills">
                    <button class="filter-pill fp-self" id="fpAll"      onclick="applyFilter('all')"><i class="fa fa-list"></i> All</button>
                    <button class="filter-pill"         id="fpSelf"     onclick="applyFilter('self')"><i class="fa fa-user"></i> Self</button>
                    <button class="filter-pill"         id="fpGuardian" onclick="applyFilter('guardian')"><i class="fa fa-shield"></i> Guardian</button>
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

        // ── Director verification status map (keyed by registration_id) ──
        // Preloaded from server: null = pending, 1 = accepted, 0 = rejected
        var verificationMap = @json($verificationMap ?? []);

        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // ── Modal state ──
        var pendingAction = null; // { rowNode, registrationId, studentName, action: 'accept'|'reject' }

        function openModal(rowNode, pwdpinfosId, studentName, action) {
            pendingAction = { rowNode, pwdpinfosId, studentName, action };

            var isAccept = action === 'accept';
            var iconEl  = document.getElementById('modalIcon');
            var titleEl = document.getElementById('modalTitle');
            var subEl   = document.getElementById('modalSubtitle');
            var infoEl  = document.getElementById('modalInfoCard');
            var btnEl   = document.getElementById('modalConfirmBtn');

            iconEl.className  = 'modal-icon-wrap ' + (isAccept ? 'accept-icon' : 'reject-icon');
            iconEl.innerHTML  = isAccept ? '<i class="fa fa-check-circle"></i>' : '<i class="fa fa-times-circle"></i>';
            titleEl.textContent = isAccept ? 'Confirm Acceptance' : 'Confirm Rejection';
            subEl.textContent   = isAccept
                ? 'This will add the record successfully for topup.'
                : 'This record will be rejected for topup.';

            infoEl.innerHTML =
                '<div class="modal-info-row"><span class="modal-info-label">Student</span><span class="modal-info-value">' + studentName + '</span></div>' +
                '<div class="modal-info-row"><span class="modal-info-label">PWD ID</span><span class="modal-info-value">#' + pwdpinfosId + '</span></div>' +
                '<div class="modal-info-row"><span class="modal-info-label">Action</span><span class="modal-info-value" style="color:' + (isAccept ? '#22c55e' : '#ef4444') + '">' + (isAccept ? 'Accept & Approve' : 'Reject') + '</span></div>';

            btnEl.textContent = isAccept ? 'Yes, Accept' : 'Yes, Reject';
            btnEl.className   = 'modal-btn-confirm ' + (isAccept ? 'confirm-accept' : 'confirm-reject');

            document.getElementById('confirmModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('confirmModal').classList.remove('active');
            pendingAction = null;
        }

        // Close on overlay click
        document.getElementById('confirmModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        function submitAction() {
            if (!pendingAction) return;
            var btn = document.getElementById('modalConfirmBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing…';

            fetch('{{ route("director.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    pwdpinfos_id: pendingAction.pwdpinfosId,
                    action: pendingAction.action
                })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    var newStatus = pendingAction.action === 'accept' ? 'accepted' : 'rejected';
                    verificationMap[pendingAction.pwdpinfosId] = newStatus;

                    // Update the row data
                    var node = pendingAction.rowNode;
                    node.data.director_status = newStatus;
                    node.setData(node.data);

                    showToast(data.message || 'Action completed successfully.', 'success');
                } else {
                    showToast(data.message || 'Something went wrong. Please try again.', 'error');
                }
            })
            .catch(function() {
                showToast('Network error. Please check your connection.', 'error');
            })
            .finally(function() {
                closeModal();
            });
        }

        // ── Toast helper ──
        function showToast(msg, type) {
            var tc = document.getElementById('toastContainer');
            var t  = document.createElement('div');
            t.className = 'toast toast-' + type;
            t.innerHTML = '<i class="fa ' + (type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle') + '"></i> ' +
                '<span>' + msg + '</span>' +
                '<button class="toast-close" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>';
            tc.appendChild(t);
            setTimeout(function() { if (t.parentElement) t.remove(); }, 5000);
        }
        function updateCardStatus(accountId, status) {
            if (!accountId) {
                alert('Error: Account ID is missing. Please refresh the page and try again.');
                return;
            }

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
                if (data.success) {
                    showToast('Card status updated to: ' + status.toUpperCase(), 'success');
                } else {
                    showToast(data.message || 'Failed to update status', 'error');
                    console.error('Error:', data);
                }
            })
            .catch(error => {
                showToast('Error updating card status', 'error');
                console.error('Error:', error);
            });
        }

        // ── ValueListFilter ──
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
            head.appendChild(title); head.appendChild(this.eMeta);
            this.eGui.appendChild(head);

            this.eSearch = document.createElement('input');
            this.eSearch.type = 'text';
            this.eSearch.placeholder = 'Search values…';
            this.eSearch.style.cssText = 'width:100%;padding:8px 10px;border:1px solid #dde4ee;border-radius:10px;outline:none;margin-bottom:8px;font-size:13px;';
            this.eGui.appendChild(this.eSearch);

            var chipRow = document.createElement('div');
            chipRow.style.cssText = 'display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;';
            this.eSelectAll = document.createElement('button');
            this.eSelectAll.type = 'button'; this.eSelectAll.textContent = 'Select all';
            this.eSelectAll.style.cssText = 'padding:6px 10px;border-radius:999px;border:1px solid #dde4ee;background:#fff;cursor:pointer;font-weight:800;font-size:12px;color:#1e2940;';
            this.eClear = document.createElement('button');
            this.eClear.type = 'button'; this.eClear.textContent = 'Clear';
            this.eClear.style.cssText = 'padding:6px 10px;border-radius:999px;border:1px solid #dde4ee;background:#fff;cursor:pointer;font-weight:800;font-size:12px;color:#1e2940;';
            chipRow.appendChild(this.eSelectAll); chipRow.appendChild(this.eClear);
            this.eGui.appendChild(chipRow);

            this.eList = document.createElement('div');
            this.eList.style.cssText = 'border:1px solid #dde4ee;border-radius:12px;max-height:260px;overflow:auto;padding:6px;background:#fff;';
            this.eGui.appendChild(this.eList);

            var btnRow = document.createElement('div');
            btnRow.style.cssText = 'display:flex;gap:8px;margin-top:10px;justify-content:flex-end;';
            this.eReset = document.createElement('button');
            this.eReset.type = 'button'; this.eReset.textContent = 'Reset';
            this.eReset.style.cssText = 'padding:7px 12px;border-radius:10px;border:1px solid #dde4ee;background:#fff;cursor:pointer;font-weight:800;font-size:12px;';
            this.eApply = document.createElement('button');
            this.eApply.type = 'button'; this.eApply.textContent = 'Apply';
            this.eApply.style.cssText = 'padding:7px 12px;border-radius:10px;border:1px solid rgba(61,130,191,.45);background:rgba(61,130,191,.12);cursor:pointer;font-weight:900;font-size:12px;color:#1d4ed8;';
            btnRow.appendChild(this.eReset); btnRow.appendChild(this.eApply);
            this.eGui.appendChild(btnRow);

            this.rebuildValues();
            this.renderList('');

            var self = this;
            this.eSearch.addEventListener('input', function() { self.renderList(self.eSearch.value); });
            this.eSelectAll.addEventListener('click', function() { self.visibleValues.forEach(function(v) { self.selectedSet[v] = true; }); self.renderList(self.eSearch.value); });
            this.eClear.addEventListener('click', function() { self.selectedSet = Object.create(null); self.renderList(self.eSearch.value); });
            this.eReset.addEventListener('click', function() { self.selectedSet = Object.create(null); self.eSearch.value = ''; self.renderList(''); self.params.filterChangedCallback(); });
            this.eApply.addEventListener('click', function() { self.params.filterChangedCallback(); if (self.params.hidePopup) self.params.hidePopup(); });
        };

        ValueListFilter.prototype.getGui = function() { return this.eGui; };
        ValueListFilter.prototype.isFilterActive = function() { for (var k in this.selectedSet) return true; return false; };
        ValueListFilter.prototype.doesFilterPass = function(params) {
            if (!this.isFilterActive()) return true;
            var v = (params.data && this.field in params.data) ? params.data[this.field] : null;
            if (v === null || v === undefined || v === '') v = '—';
            return !!this.selectedSet[String(v)];
        };
        ValueListFilter.prototype.getModel = function() { var values = []; for (var k in this.selectedSet) values.push(k); return values.length ? { values: values } : null; };
        ValueListFilter.prototype.setModel = function(model) { this.selectedSet = Object.create(null); if (model && model.values) { model.values.forEach(function(v) { this.selectedSet[String(v)] = true; }, this); } if (this.renderList) this.renderList(this.eSearch ? this.eSearch.value : ''); };
        ValueListFilter.prototype.onNewRowsLoaded = function() { this.rebuildValues(); if (this.renderList) this.renderList(this.eSearch ? this.eSearch.value : ''); };
        ValueListFilter.prototype.rebuildValues = function() {
            if (!this.params || !this.params.api || !this.field) { this.allValues = []; return; }
            var set = Object.create(null); var self = this;
            this.params.api.forEachNode(function(n) { if (!n || !n.data) return; var v = n.data[self.field]; if (v === null || v === undefined || v === '') v = '—'; set[String(v)] = true; });
            this.allValues = Object.keys(set).sort(function(a,b){ return a.localeCompare(b); });
        };
        ValueListFilter.prototype.renderList = function(filterText) {
            var ft = (filterText || '').toLowerCase();
            var values = ft ? this.allValues.filter(function(v){ return v.toLowerCase().indexOf(ft) !== -1; }) : this.allValues.slice();
            var total = values.length;
            if (values.length > this.maxValues) values = values.slice(0, this.maxValues);
            this.visibleValues = values;
            if (this.eMeta) this.eMeta.textContent = (total > this.maxValues) ? ('Showing ' + this.maxValues + ' of ' + total) : (total + ' values');
            this.eList.innerHTML = '';
            if (!values.length) { var empty = document.createElement('div'); empty.style.cssText = 'padding:10px;color:#5a6a85;font-size:12px;'; empty.textContent = 'No values found'; this.eList.appendChild(empty); return; }
            var self = this;
            values.forEach(function(v) {
                var row = document.createElement('label');
                row.style.cssText = 'display:flex;align-items:center;gap:10px;padding:7px 8px;border-radius:10px;cursor:pointer;';
                row.addEventListener('mouseenter', function(){ row.style.background='rgba(61,130,191,.08)'; });
                row.addEventListener('mouseleave', function(){ row.style.background='transparent'; });
                var cb = document.createElement('input'); cb.type = 'checkbox'; cb.checked = !!self.selectedSet[v];
                cb.addEventListener('change', function() { if (cb.checked) self.selectedSet[v] = true; else delete self.selectedSet[v]; });
                var txt = document.createElement('div'); txt.style.cssText = 'font-size:13px;color:#1e2940;line-height:1.3;word-break:break-word;'; txt.textContent = v;
                row.appendChild(cb); row.appendChild(txt); self.eList.appendChild(row);
            });
        };

        // ── Build row data ──
        var rowData = rawData.map(function(item, idx) {
            var pwdId = item.pwdpinfos_id || null;
            var existingStatus = (verificationMap[pwdId] !== undefined) ? verificationMap[pwdId] : null;
            return {
                id:                   item.id, 
                serial:               idx + 1,
                student_firstname:    item.student_firstname || 'N/A',
                student_lastname:     item.student_lastname  || 'N/A',
                student_cnic:         item.student_cnic      || 'N/A',
                account_holder_name:  item.account_holder_name || 'N/A',
                account_holder_cnic:  item.account_holder_cnic || 'N/A',
                phone:                item.phone   || 'N/A',
                address:              item.address || 'N/A',
                school_name:          item.school  || 'N/A',
                district:             item.district || 'N/A',
                tehsil:                item.tehsil  || 'N/A',
                beneficiary_status:   item.beneficiary_status || 'self',
                card_received:        item.card_received || null,
                pwdpinfos_id:         pwdId,
                director_status:      existingStatus  // null | 'accepted' | 'rejected'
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
                    var s = document.createElement('span'); s.className = 'serial-num'; s.textContent = p.value;
                    w.appendChild(s); return w;
                }
            },
            {
                headerName: 'Student Name', field: 'student_firstname',
                flex: 1.5, minWidth: 150, filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div'); w.className = 'name-cell';
                    var fullName = (p.data.student_firstname || 'N/A') + ' ' + (p.data.student_lastname || '');
                    w.innerHTML = '<span class="name-text">' + fullName + '</span><span class="name-sub">PWD Student</span>';
                    return w;
                }
            },
            {
                headerName: 'Student CNIC', field: 'student_cnic',
                flex: 1.2, minWidth: 140, filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div'); w.className = 'cnic-wrap';
                    w.innerHTML = '<div class="cnic-icon"><i class="fa fa-id-card"></i></div><span class="cnic-text">' + (p.value || 'N/A') + '</span>';
                    return w;
                }
            },
            {
                headerName: 'Account Holder', field: 'account_holder_name',
                flex: 1.5, minWidth: 150, filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#a0aec0;font-size:.8rem;">' + p.value + '</span>';
                    var w = document.createElement('div'); w.className = 'name-cell';
                    w.innerHTML = '<span class="name-text">' + p.value + '</span><span class="name-sub">Account Holder</span>';
                    return w;
                }
            },
            {
                headerName: 'Holder CNIC', field: 'account_holder_cnic',
                flex: 1.2, minWidth: 140, filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    var w = document.createElement('div'); w.className = 'cnic-wrap';
                    w.innerHTML = '<div class="cnic-icon"><i class="fa fa-id-card"></i></div><span class="cnic-text">' + (p.value || 'N/A') + '</span>';
                    return w;
                }
            },
            {
                headerName: 'Phone', field: 'phone',
                width: 105, minWidth: 100, maxWidth: 120, filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    return '<span style="font-family:JetBrains Mono,monospace;font-size:.8rem;">' + (p.value || 'N/A') + '</span>';
                }
            },
            {
                headerName: 'Institute', field: 'school_name',
                flex: 1.3, minWidth: 150, filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">N/A</span>';
                    return '<span style="font-size:.82rem;color:#1e2940;">' + p.value + '</span>';
                }
            },
            {
                headerName: 'District', field: 'district',
                width: 140, minWidth: 120, maxWidth: 160, filter: ValueListFilter, sortable: true, resizable: true,
                cellRenderer: function(p) {
                    if (!p.value || p.value === 'N/A') return '<span style="color:#a0aec0;font-size:.8rem;font-style:italic;">N/A</span>';
                    return '<span class="district-tag"><i class="fa fa-map-marker"></i> ' + p.value + '</span>';
                }
            },
            {
                headerName: 'Beneficiary', field: 'beneficiary_status',
                width: 130, minWidth: 120, maxWidth: 150, sortable: true, filter: ValueListFilter, resizable: false,
                cellRenderer: function(p) {
                    var isSelf = ['self','Self','SELF'].indexOf(p.value) !== -1;
                    var badgeClass = isSelf ? 'badge-self' : 'badge-guardian';
                    var icon  = isSelf ? '<i class="fa fa-user"></i>' : '<i class="fa fa-shield"></i>';
                    var label = isSelf ? 'Self' : 'Guardian';
                    return '<span class="beneficiary-badge ' + badgeClass + '">' + icon + ' ' + label + '</span>';
                }
            },
            {
                headerName: 'Card Received', field: 'card_received',
                width: 140, minWidth: 130, maxWidth: 160,
                sortable: true, filter: ValueListFilter, resizable: true,
                cellRenderer: function(p) {
                    var currentValue = p.value || 'pending';
                    var isYes = currentValue === 'yes';
                    var isNo  = currentValue === 'no';

                    var label, cls, icon;
                    if (isYes) {
                        label = 'Yes'; cls = 'status-accepted'; icon = 'fa-check-circle';
                    } else if (isNo) {
                        label = 'No'; cls = 'status-rejected'; icon = 'fa-times-circle';
                    } else {
                        label = 'Pending'; cls = 'status-accepted'; icon = 'fa-clock-o';
                        // Optional: neutral pending style instead of reusing accepted's green
                    }

                    var w = document.createElement('div');
                    w.style.cssText = 'display:flex;justify-content:center;align-items:center;';
                    w.innerHTML = '<span class="' + cls + '"><i class="fa ' + icon + '"></i> ' + label + '</span>';
                    return w;
                }
            },
        //     {
        //         headerName: 'Action', field: 'director_status',
        //         width: 200, minWidth: 190, maxWidth: 220,
        //         pinned: 'right', sortable: false, filter: false, resizable: false,
        //         cellRenderer: function(p) {
        //             var status = p.data.director_status;
        //             var pwdId  = p.data.pwdpinfos_id;
        //             var name   = (p.data.student_firstname || '') + ' ' + (p.data.student_lastname || '');

        //             // Already decided
        //             if (status === 'accepted') {
        //                 return '<span class="status-accepted"><i class="fa fa-check-circle"></i> Accepted</span>';
        //             }
        //             if (status === 'rejected') {
        //                 return '<span class="status-rejected"><i class="fa fa-times-circle"></i> Rejected</span>';
        //             }

        //             // Pending — show buttons
        //             var wrap = document.createElement('div');
        //             wrap.className = 'action-cell';

        //             var acceptBtn = document.createElement('button');
        //             acceptBtn.className = 'btn-accept';
        //             acceptBtn.innerHTML = '<i class="fa fa-check"></i> Accept';
        //             acceptBtn.addEventListener('click', function() {
        //                 openModal(p.node, pwdId, name.trim(), 'accept');
        //             });

        //             var rejectBtn = document.createElement('button');
        //             rejectBtn.className = 'btn-reject';
        //             rejectBtn.innerHTML = '<i class="fa fa-times"></i> Reject';
        //             rejectBtn.addEventListener('click', function() {
        //                 openModal(p.node, pwdId, name.trim(), 'reject');
        //             });

        //             wrap.appendChild(acceptBtn);
        //             wrap.appendChild(rejectBtn);
        //             return wrap;
        //         }
        //     }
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
            paginationPageSize: 10,
            paginationPageSizeSelector: [5, 10, 20, 50, 100],
            animateRows: true,
            rowHeight: 64,
            headerHeight: 44,
            onGridReady: function(p) { gridApi = p.api; updateInfo(p.api); },
            onFilterChanged: function(p) { updateInfo(p.api); },
            onPaginationChanged: function(p) { updateInfo(p.api); }
        };

        gridApi = agGrid.createGrid(document.getElementById('accountsGrid'), gridOptions);

        function updateInfo(api) {
            var shown = api.getDisplayedRowCount(), total = rowData.length;
            document.getElementById('recordsInfo').textContent =
                shown === total ? 'Total Records: ' + total : 'Showing ' + shown + ' of ' + total + ' records';
        }

        document.getElementById('gridSearch').addEventListener('input', function() {
            gridApi.setGridOption('quickFilterText', this.value);
        });

        // ── Filter pills ──
        var allData      = rowData;
        var selfData     = allData.filter(function(r) { return ['self','Self','SELF'].indexOf(r.beneficiary_status) !== -1; });
        var guardianData = allData.filter(function(r) { return ['guardian','Guardian','GUARDIAN'].indexOf(r.beneficiary_status) !== -1; });
        // var pendingData  = allData.filter(function(r) { return r.director_status === null; });
        // var acceptedData = allData.filter(function(r) { return r.director_status === 'accepted'; });
        // var rejectedData = allData.filter(function(r) { return r.director_status === 'rejected'; });

        function applyFilter(type) {
            ['fpAll','fpSelf','fpGuardian'].forEach(function(id) {
                document.getElementById(id).className = 'filter-pill';
            });
            var map = {
                all: { id:'fpAll', cls:'fp-self', data: allData },
                self: { id:'fpSelf', cls:'fp-self', data: selfData },
                guardian: { id:'fpGuardian', cls:'fp-guardian', data: guardianData }
                // pending:  { id:'fpPending',  cls:'fp-self',     data: pendingData },
                // accepted: { id:'fpAccepted', cls:'fp-self',     data: acceptedData },
                // rejected: { id:'fpRejected', cls:'fp-guardian', data: rejectedData }
            };
            var entry = map[type] || map.all;
            document.getElementById(entry.id).classList.add(entry.cls);
            gridApi.setGridOption('rowData', entry.data);
        }

        // ── Export ──
        document.getElementById('exportBtn').addEventListener('click', function() {
            var data = [['#','Student Name','Student CNIC','Account Holder Name','Account Holder CNIC','Phone','Address','Institute','District','Beneficiary Type','Card Received','Director Status']];
            var i = 1;
            var rows = [];
            gridApi.forEachNodeAfterFilterAndSort(function(node) { rows.push(node.data); });
            rows.forEach(function(row) {
                var statusLabel = row.director_status === 'accepted' ? 'Accepted' : row.director_status === 'rejected' ? 'Rejected' : 'Pending';
                var cardLabel = row.card_received === 'yes' ? 'Yes' : row.card_received === 'no' ? 'No' : 'Pending';
                data.push([
                    i++,
                    (row.student_firstname || '') + ' ' + (row.student_lastname || ''),
                    row.student_cnic, row.account_holder_name, row.account_holder_cnic,
                    row.phone, row.address, row.school_name, row.district,
                    ['self','Self','SELF'].indexOf(row.beneficiary_status) !== -1 ? 'Self Beneficiary' : 'Guardian Beneficiary',
                    cardLabel,
                    statusLabel
                ]);
            });
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            ws['!cols'] = [{wch:5},{wch:32},{wch:18},{wch:28},{wch:18},{wch:15},{wch:45},{wch:30},{wch:16},{wch:18},{wch:12},{wch:12}];
            XLSX.utils.book_append_sheet(wb, ws, 'Accounts Opened');
            var d = new Date();
            var ds = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
            XLSX.writeFile(wb, 'Accounts_Opened_' + ds + '.xlsx');
        });

        window.addEventListener('resize', function(){
            setTimeout(function(){ if(gridApi) gridApi.sizeColumnsToFit(); }, 100);
        });
    </script>

</body>
</html>