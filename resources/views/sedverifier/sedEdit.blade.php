{{-- =============================================================================
     EDIT SPED RECORD PAGE FOR SED VERIFIER
     =============================================================================
     This page allows SED verifiers to edit beneficiary records, check eligibility,
     and save verification details to hc_verifier table.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit SPED Record | SWD Portal</title>
    {{-- Font preconnects for performance --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
    {{-- Inline CSS styles for the page --}}
    <style>
        {{-- Import additional fonts --}}
        @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&family=DM+Sans:wght@300;400;500;600;700&display=swap');

        {{-- Reset box-sizing and margins --}}
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        {{-- CSS custom properties for consistent theming --}}
        :root {
            --navy:       #1a3c5e; {{-- Primary navy color --}}
            --navy-dark:  #0f2035; {{-- Dark navy for backgrounds --}}
            --blue:       #2d6a9f; {{-- Standard blue --}}
            --blue-light: #3d82bf; {{-- Light blue --}}
            --blue-pale:  rgba(61,130,191,.15); {{-- Pale blue with opacity --}}
            --blue-pale2: rgba(61,130,191,.08); {{-- Lighter pale blue --}}
            --green:      #4ade80; {{-- Success green --}}
            --green-d:    #22c55e; {{-- Darker green --}}
            --green-pale: rgba(74,222,128,.12); {{-- Pale green --}}
            --red:        #f87171; {{-- Error red --}}
            --red-pale:   rgba(248,113,113,.12); {{-- Pale red --}}
            --gold:       #c9973a; {{-- Gold accent --}}
            --gold-pale:  rgba(201,151,58,.15); {{-- Pale gold --}}
            --bg:         #0f2035; {{-- Background color --}}
            --surface:    rgba(255,255,255,.04); {{-- Surface with low opacity --}}
            --surface-2:  rgba(255,255,255,.06); {{-- Secondary surface --}}
            --border:     rgba(255,255,255,.1); {{-- Border color --}}
            --border-d:   rgba(255,255,255,.16); {{-- Darker border --}}
            --text:       #ffffff; {{-- Primary text color --}}
            --text-sub:   rgba(255,255,255,.6); {{-- Subtle text --}}
            --text-label: rgba(255,255,255,.5); {{-- Label text --}}
            --text-muted: rgba(255,255,255,.3); {{-- Muted text --}}
            --radius-sm:  8px; {{-- Small border radius --}}
            --radius-md:  14px; {{-- Medium border radius --}}
            --ff-head:    'Sora', sans-serif; {{-- Heading font --}}
            --ff-body:    'DM Sans', sans-serif; {{-- Body font --}}
            --ff-mono:    'JetBrains Mono', monospace; {{-- Monospace font --}}
        }

        {{-- Base HTML font size --}}
        html { font-size: 15px; }

        {{-- Body styling with dark theme --}}
        body {
            background: var(--navy-dark);
            font-family: var(--ff-body);
            color: var(--text);
            min-height: 100vh;
            display: flex; flex-direction: column; align-items: center;
            position: relative;
        }

        {{-- Background dot pattern --}}
        body::before {
            content: ''; position: fixed; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none; z-index: 0;
        }

        {{-- Decorative background blob --}}
        body::after {
            content: ''; position: fixed;
            width: 600px; height: 600px; border-radius: 50%;
            background: radial-gradient(circle, rgba(45,106,159,.16) 0%, transparent 65%);
            top: -150px; right: -100px;
            pointer-events: none; z-index: 0;
        }

        .bg-blob-gold {
            position: fixed; width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(201,151,58,.08) 0%, transparent 65%);
            bottom: -100px; left: -80px; pointer-events: none; z-index: 0;
        }

        /* ── Topbar ── */
        .topbar {
            width: 100%;
            background: rgba(15,32,53,.85); backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,.08);
            padding: 0 clamp(16px,4vw,48px); height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100; flex-shrink: 0;
        }
        .topbar::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--blue-light), var(--gold), var(--blue-light), transparent);
        }
        .topbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; color: #fff; }
        .topbar-brand-icon { width: 34px; height: 34px; border-radius: 8px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16); display: flex; align-items: center; justify-content: center; font-size: 15px; }
        .topbar-brand-text { font-family: var(--ff-head); font-size: .92rem; font-weight: 700; line-height: 1.2; color: #fff; }
        .topbar-brand-text small { display: block; font-family: var(--ff-body); font-size: .72rem; font-weight: 400; color: rgba(255,255,255,.38); }
        .topbar-right { font-size: .78rem; color: rgba(255,255,255,.45); font-weight: 500; }

        /* ── Page ── */
        .page { width: 100%; max-width: 1060px; padding: clamp(20px,3vw,40px) clamp(12px,3vw,28px) 56px; flex: 1; position: relative; z-index: 1; }

        /* ── Breadcrumb ── */
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: rgba(255,255,255,.35); margin-bottom: 20px; }
        .breadcrumb a { color: #7dc4f8; text-decoration: none; font-weight: 500; }
        .breadcrumb a:hover { color: #fff; }
        .breadcrumb i { font-size: 10px; color: rgba(255,255,255,.2); }

        /* ── Page title ── */
        .page-title-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 26px; flex-wrap: wrap; }
        .page-title { font-family: var(--ff-head); font-size: clamp(1.25rem,3vw,1.7rem); font-weight: 800; color: #fff; line-height: 1.15; }
        .page-title span { background: linear-gradient(135deg, var(--blue-light), #7dc4f8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .page-subtitle { font-size: .83rem; color: rgba(255,255,255,.4); font-weight: 400; margin-top: 4px; }

        /* ── Alerts ── */
        .alert { border-radius: var(--radius-sm); padding: 12px 18px; margin-bottom: 20px; font-size: .875rem; display: flex; align-items: flex-start; gap: 8px; }
        .alert-success { background: rgba(74,222,128,.1); color: #86efac; border: 1px solid rgba(74,222,128,.25); }
        .alert-error   { background: rgba(248,113,113,.1); color: #fca5a5; border: 1px solid rgba(248,113,113,.25); }
        .alert-error ul { margin: 6px 0 0 18px; }
        .alert-error li { margin-bottom: 3px; }

        /* ═══════════════════════════════════════════════════
           ISSUES BANNER
        ═══════════════════════════════════════════════════ */
        .issues-banner {
            background: rgba(15,32,53,.7);
            border: 1px solid rgba(248,113,113,.3);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
            backdrop-filter: blur(12px);
        }
        .issues-banner-head {
            background: linear-gradient(135deg, rgba(248,113,113,.18) 0%, rgba(201,51,51,.12) 100%);
            border-bottom: 1px solid rgba(248,113,113,.2);
            padding: 14px 20px;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
        }
        .issues-banner-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(248,113,113,.2); border: 1px solid rgba(248,113,113,.35);
            display: flex; align-items: center; justify-content: center;
            color: #fca5a5; font-size: 15px; flex-shrink: 0;
        }
        .issues-banner-title { font-family: var(--ff-head); font-size: .92rem; font-weight: 800; color: #fff; }
        .issues-banner-sub   { font-size: .72rem; color: rgba(255,255,255,.45); margin-top: 1px; }
        .issues-count-pill {
            margin-left: auto;
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(248,113,113,.2); border: 1px solid rgba(248,113,113,.35);
            color: #fca5a5; border-radius: 20px; padding: 4px 14px;
            font-size: .75rem; font-weight: 700; font-family: var(--ff-head);
        }
        .issues-list { padding: 16px 20px; display: flex; flex-direction: column; gap: 10px; }
        .issue-item {
            display: flex; align-items: flex-start; gap: 14px;
            background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.07);
            border-radius: 12px; padding: 14px 16px; transition: background .15s;
        }
        .issue-item:hover { background: rgba(255,255,255,.05); }
        .issue-item-left { display: flex; flex-direction: column; align-items: center; gap: 6px; flex-shrink: 0; padding-top: 2px; }
        .issue-sev-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .sev-high   { background: #f87171; box-shadow: 0 0 0 3px rgba(248,113,113,.2); }
        .sev-med    { background: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,.2); }
        .sev-low    { background: #60a5fa; box-shadow: 0 0 0 3px rgba(96,165,250,.2); }
        .issue-field-tag {
            font-family: var(--ff-mono); font-size: .6rem; font-weight: 700;
            background: rgba(61,130,191,.2); color: #7dc4f8;
            border: 1px solid rgba(61,130,191,.3); border-radius: 4px;
            padding: 2px 7px; white-space: nowrap; letter-spacing: .03em; text-transform: uppercase;
        }
        .issue-field-tag.gold { background: rgba(201,151,58,.2); color: #fcd34d; border-color: rgba(201,151,58,.3); }
        .issue-field-tag.red  { background: rgba(248,113,113,.15); color: #fca5a5; border-color: rgba(248,113,113,.3); }
        .issue-content { flex: 1; }
        .issue-title { font-size: .88rem; font-weight: 700; color: #fff; margin-bottom: 4px; }
        .issue-desc  { font-size: .8rem; color: rgba(255,255,255,.55); line-height: 1.6; }
        .issue-fix-box {
            margin-top: 8px; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.09);
            border-left: 3px solid; border-radius: 0 8px 8px 0;
            padding: 9px 13px; font-size: .78rem; color: rgba(255,255,255,.65); line-height: 1.6;
        }
        .fix-amber  { border-left-color: #f59e0b; }
        .fix-red    { border-left-color: #f87171; }
        .fix-blue   { border-left-color: #60a5fa; }
        .fix-green  { border-left-color: #4ade80; }
        .fix-purple { border-left-color: #a78bfa; }
        .issue-fix-box strong { color: rgba(255,255,255,.9); font-weight: 600; }
        .issue-fix-box code { font-family: var(--ff-mono); font-size: .75rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); border-radius: 4px; padding: 1px 6px; color: #7dc4f8; }
        .ex-strip { display: inline-flex; align-items: center; gap: 8px; margin-top: 6px; padding: 5px 10px; background: rgba(255,255,255,.06); border-radius: 6px; border: 1px solid rgba(255,255,255,.1); font-size: .76rem; }
        .ex-bad  { color: #fca5a5; text-decoration: line-through; font-family: var(--ff-mono); }
        .ex-arr  { color: rgba(255,255,255,.3); }
        .ex-good { color: #86efac; font-family: var(--ff-mono); }
        .issues-footer { padding: 12px 20px; border-top: 1px solid rgba(255,255,255,.06); display: flex; align-items: center; gap: 8px; font-size: .75rem; color: rgba(255,255,255,.35); }

        /* ═══════════════════════════════════════════════════
           INLINE FIELD HINTS
        ═══════════════════════════════════════════════════ */
        .field-hint {
            display: flex; align-items: flex-start; gap: 8px; margin-top: 6px;
            background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08);
            border-left: 2px solid; border-radius: 0 6px 6px 0;
            padding: 7px 11px; font-size: .75rem; color: rgba(255,255,255,.5); line-height: 1.55;
        }
        .fh-blue   { border-left-color: #60a5fa; }
        .fh-amber  { border-left-color: #f59e0b; }
        .fh-red    { border-left-color: #f87171; }
        .fh-green  { border-left-color: #4ade80; }
        .fh-purple { border-left-color: #a78bfa; }
        .field-hint i { margin-top: 1px; flex-shrink: 0; font-size: 11px; }
        .field-hint .fh-example { display: inline-flex; align-items: center; gap: 5px; margin-top: 4px; font-family: var(--ff-mono); font-size: .71rem; }
        .fh-example .bad  { color: #fca5a5; text-decoration: line-through; }
        .fh-example .sep  { color: rgba(255,255,255,.25); }
        .fh-example .good { color: #86efac; }

        /* ── Form card ── */
        .form-card { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; backdrop-filter: blur(12px); overflow: hidden; margin-bottom: 20px; }

        /* ── Section header ── */
        .sec-head { background: linear-gradient(135deg, rgba(15,32,53,.95) 0%, rgba(26,60,94,.85) 55%, rgba(45,106,159,.65) 100%); border-bottom: 1px solid rgba(255,255,255,.1); padding: 14px 24px; display: flex; align-items: center; gap: 10px; }
        .sec-head-icon { width: 30px; height: 30px; border-radius: 7px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; font-size: 13px; color: #fff; flex-shrink: 0; }
        .sec-head h2 { font-family: var(--ff-head); font-size: .9rem; font-weight: 700; color: #fff; letter-spacing: .02em; }
        .sec-head p  { font-size: .7rem; color: rgba(255,255,255,.4); margin-top: 1px; }
        .sec-head.readonly-head { background: linear-gradient(135deg, rgba(15,32,53,.95) 0%, rgba(30,55,85,.85) 100%); }
        .sec-head.history-head  { background: linear-gradient(135deg, rgba(15,32,53,.95) 0%, rgba(35,65,105,.85) 100%); }

        /* ── Section body ── */
        .sec-body { padding: 22px 24px 18px; background: rgba(255,255,255,.02); }

        /* ── Read-only info grid ── */
        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px 20px; }
        .info-item { display: flex; flex-direction: column; gap: 4px; }
        .info-item label { font-size: .68rem; font-weight: 700; color: rgba(255,255,255,.35); letter-spacing: .08em; text-transform: uppercase; font-family: var(--ff-mono); }
        .info-item .info-val { font-size: .88rem; font-weight: 500; color: rgba(255,255,255,.8); padding: 8px 12px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-radius: var(--radius-sm); min-height: 38px; display: flex; align-items: center; }
        .info-item.full { grid-column: 1 / -1; }
        .info-val.readonly { background: rgba(255,255,255,.03); color: rgba(255,255,255,.5); }

        /* ── Unlock button ── */
        .btn-unlock { display: inline-flex; align-items: center; gap: 7px; padding: 7px 18px; background: rgba(201,151,58,.18); color: #fcd34d; border: 1px solid rgba(201,151,58,.4); border-radius: var(--radius-sm); font-size: .78rem; font-weight: 700; font-family: var(--ff-head); cursor: pointer; transition: background .2s, transform .1s; margin-left: auto; flex-shrink: 0; }
        .btn-unlock:hover  { background: rgba(201,151,58,.32); transform: translateY(-1px); }
        .btn-unlock:active { transform: translateY(0); }
        .pi-locked-view  { display: block; }
        .pi-edit-view    { display: none; }
        .pi-section-unlocked .pi-locked-view { display: none; }
        .pi-section-unlocked .pi-edit-view   { display: block; }
        .unlock-warning { display: none; align-items: flex-start; gap: 10px; background: rgba(201,151,58,.12); border: 1px solid rgba(201,151,58,.3); color: #fcd34d; border-radius: 8px; padding: 10px 16px; margin-bottom: 18px; font-size: .82rem; font-weight: 500; line-height: 1.5; }
        .pi-section-unlocked .unlock-warning { display: flex; }
        .disability-locked-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.12); color: rgba(255,255,255,.5); border-radius: 6px; padding: 5px 13px; font-size: .72rem; font-weight: 600; font-family: var(--ff-mono); margin-bottom: 16px; }
        .readonly-strip { display: inline-flex; align-items: center; gap: 6px; background: rgba(201,151,58,.12); color: #fcd34d; border: 1px solid rgba(201,151,58,.3); border-radius: 6px; padding: 5px 14px; font-size: .72rem; font-weight: 600; margin-bottom: 18px; font-family: var(--ff-mono); }
        .req-note { display: inline-flex; align-items: center; gap: 6px; background: rgba(248,113,113,.1); border: 1px solid rgba(248,113,113,.25); color: #fca5a5; border-radius: 6px; padding: 5px 14px; font-size: .72rem; font-weight: 600; margin-bottom: 18px; }

        /* ── Form grid ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 22px; }

        /* ── Field ── */
        .field { display: flex; flex-direction: column; gap: 5px; }
        .field.full { grid-column: 1 / -1; }
        .field label { font-size: .68rem; font-weight: 700; color: rgba(255,255,255,.4); letter-spacing: .06em; text-transform: uppercase; font-family: var(--ff-mono); display: flex; align-items: center; gap: 3px; }
        .field label .req { color: #f87171; font-size: .85rem; }
        .field label .lbl-flag { margin-left: 6px; display: inline-flex; align-items: center; gap: 3px; background: rgba(248,113,113,.15); color: #fca5a5; border: 1px solid rgba(248,113,113,.3); border-radius: 4px; padding: 1px 7px; font-size: .6rem; letter-spacing: .04em; }
        .field label .lbl-flag.flag-amber { background: rgba(245,158,11,.15); color: #fcd34d; border-color: rgba(245,158,11,.3); }
        .field input, .field select, .field textarea { padding: 9px 13px; border: 1px solid rgba(255,255,255,.12); border-radius: var(--radius-sm); font-size: .875rem; font-family: var(--ff-body); color: #fff; background: rgba(255,255,255,.06); width: 100%; transition: border-color .2s, box-shadow .2s, background .2s; appearance: none; -webkit-appearance: none; }
        .field input.field-has-issue { border-color: rgba(248,113,113,.5); background: rgba(248,113,113,.05); }
        .field select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='rgba(255,255,255,0.4)' stroke-width='1.6' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 13px center; padding-right: 36px; }
        .field select option { background: #1a3c5e; color: #fff; }
        .field input[type="date"] { cursor: pointer; color-scheme: dark; }
        .field input::placeholder, .field textarea::placeholder { color: rgba(255,255,255,.2); }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: rgba(61,130,191,.6); box-shadow: 0 0 0 3px rgba(45,106,159,.2); background: rgba(255,255,255,.09); }
        .field input.is-invalid, .field select.is-invalid { border-color: rgba(248,113,113,.6); box-shadow: 0 0 0 3px rgba(248,113,113,.15); }
        .field-error { font-size: .73rem; color: #f87171; display: none; align-items: center; gap: 4px; }
        .field-error.visible { display: flex; }
        .field textarea { resize: vertical; min-height: 80px; }
        .field input.display-only { background: rgba(255,255,255,.03); color: rgba(255,255,255,.3); cursor: default; }

        /* ═══════════════════════════════════════════════════
           ELIGIBILITY CARD — specific styles
        ═══════════════════════════════════════════════════ */
        .eligibility-radio-group {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .eligibility-radio-label {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 15px 22px;
            border-radius: var(--radius-md);
            border: 1.5px solid rgba(255,255,255,.12);
            background: rgba(255,255,255,.03);
            transition: border-color .2s, background .2s, transform .1s;
            flex: 1;
            min-width: 200px;
            user-select: none;
        }
        .eligibility-radio-label:hover { background: rgba(255,255,255,.06); transform: translateY(-1px); }
        .eligibility-radio-label:active { transform: translateY(0); }

        .eligibility-radio-label.is-eligible.active {
            border-color: rgba(74,222,128,.55);
            background: rgba(74,222,128,.1);
        }
        .eligibility-radio-label.is-not-eligible.active {
            border-color: rgba(248,113,113,.55);
            background: rgba(248,113,113,.1);
        }

        .eligibility-radio-label input[type="radio"] {
            width: 18px; height: 18px; cursor: pointer; flex-shrink: 0;
            accent-color: #4ade80;
        }
        .eligibility-radio-label.is-not-eligible input[type="radio"] { accent-color: #f87171; }

        .eligibility-radio-content { display: flex; flex-direction: column; gap: 3px; }
        .eligibility-radio-title   { font-family: var(--ff-head); font-size: .95rem; font-weight: 700; color: #fff; }
        .eligibility-radio-sub     { font-size: .73rem; color: rgba(255,255,255,.45); }

        .eligibility-status-badge {
            margin-left: auto;
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 13px; border-radius: 20px;
            font-size: .7rem; font-weight: 700; font-family: var(--ff-head);
            letter-spacing: .03em; flex-shrink: 0;
        }
        .badge-eligible     { background: rgba(74,222,128,.18); color: #86efac; border: 1px solid rgba(74,222,128,.3); }
        .badge-not-eligible { background: rgba(248,113,113,.18); color: #fca5a5; border: 1px solid rgba(248,113,113,.3); }

        .reason-dropdown-wrap {
            overflow: hidden;
            transition: max-height .25s ease, opacity .25s ease;
        }
        .reason-dropdown-wrap.hidden {
            max-height: 0;
            opacity: 0;
            pointer-events: none;
        }
        .reason-dropdown-wrap.visible {
            max-height: 300px;
            opacity: 1;
            pointer-events: all;
        }

        /* ── Submit row ── */
        .submit-row { padding: 18px 24px; background: rgba(255,255,255,.03); border-top: 1px solid rgba(255,255,255,.08); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .btn-save { display: inline-flex; align-items: center; gap: 7px; padding: 10px 28px; background: rgba(45,106,159,.45); color: #fff; border: 1px solid rgba(61,130,191,.5); border-radius: var(--radius-sm); cursor: pointer; font-size: .9rem; font-weight: 700; font-family: var(--ff-head); transition: background .2s, transform .1s; }
        .btn-save:hover  { background: rgba(45,106,159,.7); transform: translateY(-1px); }
        .btn-save:active { transform: translateY(0); }
        .btn-back { display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; background: transparent; color: rgba(255,255,255,.45); border: 1px solid rgba(255,255,255,.14); border-radius: var(--radius-sm); font-size: .85rem; font-weight: 600; font-family: var(--ff-body); text-decoration: none; transition: border-color .2s, color .2s; }
        .btn-back:hover { border-color: rgba(61,130,191,.5); color: #7dc4f8; }
        .btn-hint { font-size: .77rem; color: rgba(255,255,255,.3); font-style: italic; }

        /* ── History table ── */
        .history-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        table thead tr { background: rgba(255,255,255,.04); }
        table th { padding: 11px 16px; text-align: left; font-family: var(--ff-mono); font-size: .66rem; font-weight: 700; color: rgba(255,255,255,.35); letter-spacing: .08em; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,.08); white-space: nowrap; }
        table td { padding: 10px 16px; font-size: .855rem; color: rgba(255,255,255,.75); border-bottom: 1px solid rgba(255,255,255,.06); vertical-align: middle; }
        table tr:last-child td { border-bottom: none; }
        table tr:nth-child(even) td { background: rgba(255,255,255,.02); }
        table tr:hover td { background: rgba(61,130,191,.1); }
        .h-ts    { font-family: var(--ff-mono); font-size: .78rem; color: rgba(255,255,255,.35); white-space: nowrap; }
        .h-field { background: rgba(61,130,191,.2); color: #7dc4f8; padding: 2px 10px; border-radius: 20px; font-size: .74rem; font-weight: 600; font-family: var(--ff-mono); white-space: nowrap; }
        .h-change { display: flex; align-items: center; gap: 7px; font-size: .82rem; }
        .h-old { background: rgba(248,113,113,.12); color: #fca5a5; padding: 2px 9px; border-radius: 5px; font-size: .77rem; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; border: 1px solid rgba(248,113,113,.2); }
        .h-new { background: rgba(74,222,128,.12); color: #86efac; padding: 2px 9px; border-radius: 5px; font-size: .77rem; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; border: 1px solid rgba(74,222,128,.2); }

        /* ── Modal ── */
        .modal-overlay { position: fixed; inset: 0; background: rgba(10,20,38,.75); backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; z-index: 999; animation: fadeIn .2s ease both; }
        .modal-box { background: #1a3c5e; border: 1px solid rgba(255,255,255,.14); border-radius: 16px; box-shadow: 0 32px 80px rgba(0,0,0,.5); width: min(520px, 92vw); overflow: hidden; animation: slideUp .25s ease both; }
        .modal-header { padding: 18px 24px 16px; border-bottom: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; gap: 12px; }
        .modal-header-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .modal-header-icon.self     { background: rgba(74,222,128,.15); color: #86efac; }
        .modal-header-icon.guardian { background: rgba(201,151,58,.15); color: #fcd34d; }
        .modal-header h3 { font-family: var(--ff-head); font-size: 1rem; font-weight: 800; color: #fff; }
        .modal-header p  { font-size: .78rem; color: rgba(255,255,255,.4); margin-top: 2px; }
        .modal-body { padding: 20px 24px; }
        .modal-verdict { display: flex; align-items: flex-start; gap: 14px; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: 16px; }
        .modal-verdict.self     { background: rgba(74,222,128,.1);  border: 1px solid rgba(74,222,128,.25); }
        .modal-verdict.guardian { background: rgba(201,151,58,.1);  border: 1px solid rgba(201,151,58,.25); }
        .modal-verdict-icon { font-size: 22px; margin-top: 2px; flex-shrink: 0; }
        .modal-verdict.self     .modal-verdict-icon { color: #86efac; }
        .modal-verdict.guardian .modal-verdict-icon { color: #fcd34d; }
        .modal-verdict-title { font-family: var(--ff-head); font-size: .95rem; font-weight: 800; color: #fff; }
        .modal-verdict-desc  { font-size: .83rem; color: rgba(255,255,255,.5); margin-top: 4px; line-height: 1.5; }
        .modal-detail-row { display: flex; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; }
        .modal-chip { display: inline-flex; align-items: center; gap: 5px; padding: 5px 13px; border-radius: 20px; font-size: .76rem; font-weight: 600; background: rgba(61,130,191,.2); color: #7dc4f8; border: 1px solid rgba(61,130,191,.3); }
        .modal-note { font-size: .78rem; color: rgba(255,255,255,.45); line-height: 1.55; padding: 10px 14px; background: rgba(255,255,255,.05); border-radius: 6px; border-left: 3px solid rgba(61,130,191,.5); }
        .modal-footer { padding: 14px 24px; border-top: 1px solid rgba(255,255,255,.1); display: flex; justify-content: flex-end; background: rgba(255,255,255,.03); }
        .modal-btn-close { padding: 9px 24px; background: rgba(45,106,159,.45); color: #fff; border: 1px solid rgba(61,130,191,.5); border-radius: var(--radius-sm); font-size: .875rem; font-weight: 700; font-family: var(--ff-head); cursor: pointer; transition: background .2s; }
        .modal-btn-close:hover { background: rgba(45,106,159,.7); }

        /* ── Animations ── */
        @keyframes fadeUp  { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn  { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
        .page-title-row, .breadcrumb { animation: fadeUp .35s ease both; }
        .issues-banner { animation: fadeUp .35s .04s ease both; }
        .form-card { animation: fadeUp .35s .07s ease both; }

        /* ── Responsive ── */
        @media (max-width: 680px) {
            .form-grid { grid-template-columns: 1fr; }
            .field.full { grid-column: 1; }
            .topbar-right { display: none; }
            .sec-body { padding: 16px; }
            .submit-row { padding: 14px 16px; }
            .info-grid { grid-template-columns: 1fr 1fr; }
            .eligibility-radio-label { min-width: 100%; }
        }
        @media (max-width: 420px) { .info-grid { grid-template-columns: 1fr; } .sec-head { padding: 12px 16px; } table th, table td { padding: 9px 12px; } }
    </style>
</head>
<body>
    <div class="bg-blob-gold"></div>

    <header class="topbar">
        <div class="topbar-brand">
            <div class="topbar-brand-icon"><i class="fa fa-institution"></i></div>
            <div class="topbar-brand-text">
                SWD Portal
                <small>Government of Punjab</small>
            </div>
        </div>
        <div class="topbar-right">
            <i class="fa fa-pencil-square-o" style="margin-right:5px;"></i>
            SPED Record Editor
        </div>
    </header>

    <main class="page">

        @if(session('message'))
            <div class="alert alert-success">
                <i class="fa fa-check-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <span>{{ session('message') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fa fa-exclamation-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            </div>
        @endif

        <nav class="breadcrumb">
            <a href="{{ url('sed-issues') }}"><i class="fa fa-home"></i> SPED Issues</a>
                         <a href="{{ route('bop.verifier.issues') }}"><i class="fa fa-home"></i> BOP Issues</a>
            <i class="fa fa-chevron-right"></i>
            <span>Edit Record</span>
        </nav>

        <div class="page-title-row">
            <div>
                <h1 class="page-title">Edit <span>SPED Record</span></h1>
                <p class="page-subtitle">Review personal info, update account details — all changes are logged automatically</p>
            </div>
        </div>

        @php
            $pi           = $personalInfo;
            $districtName = $pi ? (DB::table('bdistricts')->where('id', $pi->district)->value('name') ?? 'N/A') : 'N/A';
            $tehsilName   = $pi ? (DB::table('btehsils')->where('id', $pi->tehsil)->value('name') ?? 'N/A') : 'N/A';

            $issueItems = [];

            // ── 1. BOP response messages ──
            $bopMessages = DB::table('hcbop_responses')
                ->where('pwdpinfos_id', $account->pwdpinfos_id)
                ->where('responseCode', '<>', 200)
                ->pluck('responseMessage')
                ->unique()
                ->values();

            $bopGuidance = [
                'Mobile number already used for another CNIC' => [
                    'field' => 'phone', 'title' => 'Mobile number already registered to a different CNIC',
                    'desc' => 'This phone number is linked to another person\'s account in the system. Each account must have a unique mobile number.',
                    'fix' => 'Ask the family for a different, unused mobile number — a sibling\'s, spouse\'s, or any family member\'s number that has never been registered in Himmat Card before. Do not reuse a number already in the system.',
                    'fix_type' => 'fix-amber', 'sev' => 'sev-high', 'tag' => 'phone', 'tag_class' => '', 'example' => null,
                ],
                'cnic does not exists in NADRA database' => [
                    'field' => 'cnic', 'title' => 'CNIC not found in NADRA database',
                    'desc' => 'The CNIC number entered could not be verified against NADRA records. Even one wrong digit will cause this failure.',
                    'fix' => 'Double-check the number directly from the physical CNIC card. Re-enter carefully — every digit must match exactly.',
                    'fix_type' => 'fix-red', 'sev' => 'sev-high', 'tag' => 'cnic', 'tag_class' => 'red', 'example' => null,
                ],
                'Account cannot be opened due to minor.' => [
                    'field' => 'beneficiary_status', 'title' => 'Beneficiary requires a guardian',
                    'desc' => 'BOP cannot open an account in the name of a person under 18 years of age, or for those with Intellectual Disability who are 18 or older.',
                    'fix' => '<strong>Steps:</strong> (1) Change Beneficiary Status to <code>Guardian</code>. (2) Fill in the guardian\'s CNIC, name, phone, and father/husband name. (3) The guardian must be 18+ with a valid NADRA-verified CNIC. (4) The guardian\'s mobile number must also be unique in the system.',
                    'fix_type' => 'fix-amber', 'sev' => 'sev-high', 'tag' => 'beneficiary status', 'tag_class' => 'gold', 'example' => null,
                ],
                'The provided CNIC is in negative list' => [
                    'field' => 'cnic', 'title' => 'CNIC is on the BOP negative list',
                    'desc' => 'This CNIC has been flagged by NADRA or BOP and cannot be used to open an account.',
                    'fix' => 'This cannot be resolved by editing alone. Contact your supervisor to escalate this case — it requires manual clearance from BOP.',
                    'fix_type' => 'fix-red', 'sev' => 'sev-high', 'tag' => 'cnic', 'tag_class' => 'red', 'example' => null,
                ],
                'incorrect issue date' => [
                    'field' => 'cnic_issuedate', 'title' => 'CNIC issuance date does not match NADRA records',
                    'desc' => 'The date of issue entered does not match what NADRA has on record for this CNIC.',
                    'fix' => 'Look at the physical CNIC card and enter the <strong>Date of Issue</strong> (not the expiry date — the earlier date printed on the card).',
                    'fix_type' => 'fix-amber', 'sev' => 'sev-med', 'tag' => 'cnic issue date', 'tag_class' => 'gold',
                    'example' => ['bad' => 'Expiry: 2029-05-12', 'good' => 'Issue: 2019-05-12'],
                ],
                'citizen number is not verified' => [
                    'field' => 'cnic', 'title' => 'CNIC could not be verified with NADRA',
                    'desc' => 'NADRA\'s verification service was unable to confirm this CNIC number. This may be due to a formatting issue or an unregistered number.',
                    'fix' => 'Verify the CNIC is exactly <strong>13 digits</strong> with no dashes or spaces. If the number is correct, the NADRA record itself may need updating — escalate to supervisor.',
                    'fix_type' => 'fix-red', 'sev' => 'sev-high', 'tag' => 'cnic', 'tag_class' => 'red',
                    'example' => ['bad' => '42301-1234567-9', 'good' => '4230112345679'],
                ],
                'new identity card has been issued against this citizen number.' => [
                    'field' => 'cnic', 'title' => 'A new CNIC has been issued — old number is no longer valid',
                    'desc' => 'The beneficiary has been assigned a new identity card by NADRA. The previous CNIC number is no longer active.',
                    'fix' => 'Update both the <strong>CNIC number</strong> and the <strong>CNIC issuance date</strong> to match the new card. Both fields must reflect the current physical card.',
                    'fix_type' => 'fix-amber', 'sev' => 'sev-med', 'tag' => 'cnic', 'tag_class' => 'gold', 'example' => null,
                ],
                'FatherOrHusband_Name' => [
                    'field' => 'father_spouse_name', 'title' => 'Father / husband name is missing or invalid',
                    'desc' => 'BOP requires a valid father\'s or husband\'s name for account opening. This field was rejected by BOP.',
                    'fix' => 'Enter the <strong>full name</strong> as it appears on the CNIC. For unmarried females, use the father\'s name. For married females, use the husband\'s name. Do not leave blank or enter placeholder text.',
                    'fix_type' => 'fix-amber', 'sev' => 'sev-med', 'tag' => 'father/spouse name', 'tag_class' => '',
                    'example' => ['bad' => 'null', 'good' => 'Muhammad Aslam'],
                ],
                'Invalid title name' => [
                    'field' => 'name', 'title' => 'Account name is invalid or does not match NADRA',
                    'desc' => 'The name entered was rejected by BOP. This usually means it doesn\'t match NADRA records or contains invalid characters.',
                    'fix' => 'Enter the <strong>exact full name</strong> as printed on the CNIC — same spelling, same word order. Avoid abbreviations, nicknames, or titles like "Mr." or "Mrs.".',
                    'fix_type' => 'fix-amber', 'sev' => 'sev-med', 'tag' => 'account name', 'tag_class' => '',
                    'example' => ['bad' => 'M. Ali / null', 'good' => 'Muhammad Ali'],
                ],
                'General Processing Error' => [
                    'field' => null, 'title' => 'General processing error — response pending from BOP',
                    'desc' => 'BOP returned a general error. This is typically a temporary issue on BOP\'s side and is not caused by incorrect data.',
                    'fix' => 'No data change is needed for this error. The record will be retried automatically. If this error persists for more than 48 hours, escalate to the supervisor.',
                    'fix_type' => 'fix-blue', 'sev' => 'sev-low', 'tag' => 'system', 'tag_class' => '', 'example' => null,
                ],
            ];

            foreach ($bopMessages as $msg) {
                $matched = false;
                foreach ($bopGuidance as $key => $guide) {
                    if (stripos($msg, $key) !== false || stripos($key, $msg) !== false || $msg === $key) {
                        $guide['raw_message'] = $msg;
                        $issueItems[] = $guide;
                        $matched = true;
                        break;
                    }
                }
                if (!$matched) {
                    $issueItems[] = [
                        'field' => null, 'title' => 'BOP response error', 'desc' => $msg,
                        'fix' => 'Review the message carefully. If unsure how to resolve it, escalate to your supervisor with the exact error text.',
                        'fix_type' => 'fix-blue', 'sev' => 'sev-med', 'tag' => 'bop response', 'tag_class' => '',
                        'example' => null, 'raw_message' => $msg,
                    ];
                }
            }

            // ── 2. SPED data-quality checks ──
            $acctArr = (array) $account;

            if (empty($acctArr['cnic']) || strlen(preg_replace('/\D/', '', $acctArr['cnic'])) !== 13) {
                $issueItems[] = ['field' => 'cnic', 'title' => 'CNIC must be exactly 13 digits', 'desc' => 'The current value is either blank or does not contain 13 numeric digits.', 'fix' => 'Enter the full 13-digit CNIC number with <strong>no dashes and no spaces</strong>.', 'fix_type' => 'fix-red', 'sev' => 'sev-high', 'tag' => 'cnic', 'tag_class' => 'red', 'example' => ['bad' => '42301-1234567-9', 'good' => '4230112345679']];
            }
            if (empty($acctArr['phone']) || strlen(preg_replace('/\D/', '', $acctArr['phone'])) !== 11) {
                $issueItems[] = ['field' => 'phone', 'title' => 'Phone number must be exactly 11 digits', 'desc' => 'The current value is either blank or does not contain exactly 11 digits.', 'fix' => 'Enter a Pakistani mobile number starting with <strong>03</strong>, exactly 11 digits, no dashes.', 'fix_type' => 'fix-amber', 'sev' => 'sev-high', 'tag' => 'phone', 'tag_class' => '', 'example' => ['bad' => '+923001234567', 'good' => '03001234567']];
            }
            if (empty($acctArr['name']) || stripos($acctArr['name'], 'null') !== false || stripos($acctArr['name'], 'nill') !== false) {
                $issueItems[] = ['field' => 'name', 'title' => 'Account name is missing or contains placeholder text', 'desc' => 'The name field is blank, or contains "null" / "nill" — these are invalid placeholder values.', 'fix' => 'Enter the beneficiary\'s (or guardian\'s) <strong>full name exactly as on the CNIC</strong>.', 'fix_type' => 'fix-amber', 'sev' => 'sev-high', 'tag' => 'account name', 'tag_class' => '', 'example' => ['bad' => 'null / nill', 'good' => 'Muhammad Ali']];
            }
            $issueDateVal = $acctArr['cnic_issuedate'] ?? '';
            if (empty($issueDateVal) || $issueDateVal === '0000-00-00') {
                $issueItems[] = ['field' => 'cnic_issuedate', 'title' => 'CNIC issuance date is missing', 'desc' => 'This field has never been filled in or was saved as an invalid date.', 'fix' => 'Check the <strong>Date of Issue</strong> printed on the physical CNIC card and enter it here. Do not enter today\'s date.', 'fix_type' => 'fix-amber', 'sev' => 'sev-med', 'tag' => 'cnic issue date', 'tag_class' => 'gold', 'example' => null];
            }
            if (empty($acctArr['father_spouse_name'])) {
                $issueItems[] = ['field' => 'father_spouse_name', 'title' => 'Father / spouse name is missing', 'desc' => 'This mandatory BOP field has not been filled in.', 'fix' => 'Enter the full father\'s name (if unmarried) or husband\'s name (if married) as it appears on the CNIC.', 'fix_type' => 'fix-amber', 'sev' => 'sev-med', 'tag' => 'father/spouse name', 'tag_class' => '', 'example' => ['bad' => '(empty)', 'good' => 'Muhammad Aslam']];
            }
            if (empty($acctArr['gender'])) {
                $issueItems[] = ['field' => 'gender', 'title' => 'Gender is not selected', 'desc' => 'The gender field is required and must be set before BOP submission.', 'fix' => 'Select Male, Female, or Transgender — as registered with NADRA.', 'fix_type' => 'fix-blue', 'sev' => 'sev-med', 'tag' => 'gender', 'tag_class' => '', 'example' => null];
            }
            if (empty($acctArr['dob'])) {
                $issueItems[] = ['field' => 'dob', 'title' => 'Date of birth is missing', 'desc' => 'Date of birth is required. Without it, the system cannot determine whether the account should be Self or Guardian.', 'fix' => 'Enter the date of birth exactly as printed on the CNIC. An incorrect date of birth may incorrectly trigger the "minor" rejection.', 'fix_type' => 'fix-blue', 'sev' => 'sev-med', 'tag' => 'date of birth', 'tag_class' => '', 'example' => null];
            }

            $seen = []; $uniqueIssues = [];
            foreach ($issueItems as $item) {
                $key = ($item['field'] ?? '') . '|' . $item['title'];
                if (!in_array($key, $seen)) { $seen[] = $key; $uniqueIssues[] = $item; }
            }
            $issueItems = $uniqueIssues;
            $fieldsWithIssues = array_filter(array_column($issueItems, 'field'));

            // ── Eligibility defaults ──
            $isNotEligible      = !empty($existingVerificationStatus);
            $eligibilityDefault = null; // Always start with no default selection

            $verificationOptions = [
                'Not in my school', 'Itself not eligible', 'Died','Passout',
            ];
        @endphp

        {{-- ════════════════════════════════════
             ISSUES BANNER
        ════════════════════════════════════ --}}
        @if(count($issueItems) > 0)
        <div class="issues-banner">
            <div class="issues-banner-head">
                <div class="issues-banner-icon"><i class="fa fa-exclamation-triangle"></i></div>
                <div>
                    <div class="issues-banner-title">Issues found on this record</div>
                    <div class="issues-banner-sub">Review each item below and apply the fix described before saving</div>
                </div>
                <span class="issues-count-pill">
                    <i class="fa fa-flag" style="font-size:11px;"></i>
                    {{ count($issueItems) }} {{ count($issueItems) === 1 ? 'issue' : 'issues' }}
                </span>
            </div>
            <div class="issues-list">
                @foreach($issueItems as $issue)
                <div class="issue-item">
                    <div class="issue-item-left">
                        <span class="issue-sev-dot {{ $issue['sev'] }}"></span>
                        @if($issue['field'])
                            <span class="issue-field-tag {{ $issue['tag_class'] ?? '' }}">{{ $issue['tag'] ?? $issue['field'] }}</span>
                        @else
                            <span class="issue-field-tag">{{ $issue['tag'] ?? 'system' }}</span>
                        @endif
                    </div>
                    <div class="issue-content">
                        <div class="issue-title">{{ $issue['title'] }}</div>
                        <div class="issue-desc">{{ $issue['desc'] }}</div>
                        <div class="issue-fix-box {{ $issue['fix_type'] }}">
                            <i class="fa fa-wrench" style="margin-right:6px;font-size:11px;color:rgba(255,255,255,.4);"></i>
                            <strong>How to fix:</strong> {!! $issue['fix'] !!}
                            @if(!empty($issue['example']))
                                <div class="ex-strip">
                                    <span class="ex-bad">{{ $issue['example']['bad'] }}</span>
                                    <span class="ex-arr"><i class="fa fa-arrow-right" style="font-size:10px;"></i></span>
                                    <span class="ex-good">{{ $issue['example']['good'] }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="issues-footer">
                <i class="fa fa-info-circle" style="font-size:12px;"></i>
                <span>Red dot = must fix before BOP will succeed &nbsp;·&nbsp; Orange = data quality &nbsp;·&nbsp; Blue = system / informational</span>
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('sed.verifier.update', $account->pwdpinfos_id) }}" id="sedEditForm" novalidate>
            @csrf
            <input type="hidden" name="pi_unlocked"        id="piUnlockedFlag"  value="0">
            <input type="hidden" name="verifier_latitude"  id="verifierLatitude"  value="">
            <input type="hidden" name="verifier_longitude" id="verifierLongitude" value="">

            {{-- ══════════════════════════════════════════════════════════════
                 CARD 0 — ELIGIBILITY STATUS  (sits above personal info)
                 ─────────────────────────────────────────────────────────────
                 No verifier_id logic here. Purely stores verification_status
                 in hc_verifier keyed by pwdpinfos_id.
            ══════════════════════════════════════════════════════════════ --}}
            <div class="form-card" id="eligibilityCard">

                <div class="sec-head" style="background: linear-gradient(135deg, rgba(15,32,53,.95) 0%, rgba(26,60,94,.85) 55%, rgba(61,130,191,.45) 100%); justify-content: space-between;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="sec-head-icon" style="background:rgba(74,222,128,.15);border-color:rgba(74,222,128,.3);color:#86efac;">
                            <i class="fa fa-check-square-o"></i>
                        </div>
                        <div>
                            <h2>Eligibility Status</h2>
                            <p>Mark whether this beneficiary qualifies for Himmat Card</p>
                        </div>
                    </div>
                    {{-- Live badge that reflects current selection ──────── --}}
                    <span class="eligibility-status-badge {{ $isNotEligible ? 'badge-not-eligible' : 'badge-eligible' }}" id="eligibilityBadge">
                        <i class="fa {{ $isNotEligible ? 'fa-times-circle' : 'fa-check-circle' }}" id="eligibilityBadgeIcon"></i>
                        <span id="eligibilityBadgeText">{{ $isNotEligible ? 'Not Eligible' : 'Eligible' }}</span>
                    </span>
                </div>

                <div class="sec-body">

                    {{-- ── Checkbox for Not Eligible ── --}}
                    <div class="eligibility-radio-group" id="eligibilityRadioGroup">

                        <label class="eligibility-radio-label is-not-eligible {{ $eligibilityDefault === 'not_eligible' ? 'active' : '' }}" id="lblNotEligible">
                            <input type="checkbox" name="eligibility" value="not_eligible" id="radioNotEligible"
                                   {{ $eligibilityDefault === 'not_eligible' ? 'checked' : '' }}>
                            <div class="eligibility-radio-content">
                                <div class="eligibility-radio-title">
                                    <i class="fa fa-times-circle" style="color:#f87171;margin-right:6px;font-size:14px;"></i>
                                    Mark as Not Eligible
                                </div>
                                <div class="eligibility-radio-sub">Check if beneficiary does not qualify — select reason below</div>
                            </div>
                        </label>

                    </div>

                    {{-- ── Reason dropdown — visible only when Not Eligible ── --}}
                    <div class="reason-dropdown-wrap {{ $isNotEligible ? 'visible' : 'hidden' }}" id="reasonDropdownWrap">
                        <div class="field" style="max-width: 440px;">
                            <label for="verification_status">
                                Reason for Ineligibility <span class="req">*</span>
                            </label>
                            <select name="verification_status" id="verification_status"
                                    class="{{ $isNotEligible && empty($existingVerificationStatus) ? 'field-has-issue' : '' }}">
                                <option value="" disabled {{ empty($existingVerificationStatus) ? 'selected' : '' }}>
                                    — Select a reason —
                                </option>
                                @foreach($verificationOptions as $opt)
                                    <option value="{{ $opt }}"
                                        {{ ($existingVerificationStatus ?? '') === $opt ? 'selected' : '' }}>
                                        {{ $opt }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="field-hint fh-amber">
                                <i class="fa fa-info-circle"></i>
                                <span>Choose the reason this beneficiary has been found ineligible. This value is saved to the verifier record and can be updated at any time.</span>
                            </div>
                            <span class="field-error" id="err_verification_status">
                                <i class="fa fa-exclamation-circle"></i> Please select a reason for ineligibility.
                            </span>
                        </div>
                    </div>

                </div>
            </div>
            {{-- ── END CARD 0 ── --}}


            {{-- ══════════════════════════════════════════
                 CARD 1 — PERSONAL INFORMATION (pwdpinfos)
            ══════════════════════════════════════════ --}}
            <div class="form-card" id="piCard">
                <div class="sec-head readonly-head" style="justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="sec-head-icon"><i class="fa fa-id-card-o"></i></div>
                        <div>
                            <h2>Personal Information</h2>
                            <p id="piCardSub">From pwdpinfos — click unlock to edit</p>
                        </div>
                    </div>
                    <button type="button" class="btn-unlock" id="piUnlockBtn" title="Unlock to edit personal information">
                        <i class="fa fa-lock"   id="piLockIcon"></i>
                        <i class="fa fa-unlock" id="piUnlockIcon" style="display:none;"></i>
                        <span id="piUnlockBtnLabel">Edit Personal Info</span>
                    </button>
                </div>

                <div class="sec-body" id="piCardBody">

                    <div class="unlock-warning">
                        <i class="fa fa-exclamation-triangle" style="margin-top:2px;flex-shrink:0;"></i>
                        <span>
                            <strong>Personal information is now unlocked.</strong>
                            Edit carefully — these changes update the core <code>pwdpinfos</code> record
                            and are logged in the audit trail.
                            Disability type is permanently locked and cannot be changed here.
                        </span>
                    </div>

                    {{-- ── LOCKED VIEW ── --}}
                    <div class="pi-locked-view">
                        <div class="readonly-strip">
                            <i class="fa fa-lock" style="font-size:11px;"></i>
                            This section is read-only — click "Edit Personal Info" to unlock
                        </div>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>First Name</label>
                                <div class="info-val readonly">{{ $pi->firstname ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>Last Name</label>
                                <div class="info-val readonly">{{ $pi->lastname ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>CNIC</label>
                                <div class="info-val readonly" style="font-family:monospace;letter-spacing:.5px;">{{ $pi->cnic ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>CNIC Issuance Date</label>
                                <div class="info-val readonly">{{ $pi->cnicIssuanceDate ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>Date of Birth</label>
                                <div class="info-val readonly">{{ $pi->dob ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>Gender</label>
                                <div class="info-val readonly">{{ $pi->gender ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>Father / Spouse</label>
                                <div class="info-val readonly">{{ $pi->father_spouse_name ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>Phone</label>
                                <div class="info-val readonly">{{ $pi->phone ?? '—' }}</div>
                            </div>
                            <div class="info-item">
                                <label>District</label>
                                <div class="info-val readonly">{{ $districtName }}</div>
                            </div>
                            <div class="info-item">
                                <label>Tehsil</label>
                                <div class="info-val readonly">{{ $tehsilName }}</div>
                            </div>
                            <div class="info-item">
                                <label>
                                    Disability Type
                                    <span style="margin-left:5px;background:rgba(248,113,113,.15);color:#fca5a5;border:1px solid rgba(248,113,113,.3);border-radius:4px;padding:1px 7px;font-size:.62rem;letter-spacing:.05em;">LOCKED</span>
                                </label>
                                <div class="info-val readonly">{{ $disabilityName }}</div>
                            </div>
                            <div class="info-item full">
                                <label>Permanent Address</label>
                                <div class="info-val readonly" style="min-height:52px;align-items:flex-start;padding-top:10px;">{{ $pi->paddress ?? $pi->ppaddress ?? '—' }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- ── EDIT VIEW ── --}}
                    <div class="pi-edit-view">
                        <div class="disability-locked-badge">
                            <i class="fa fa-lock" style="font-size:10px;"></i>
                            Disability Type: <strong style="color:rgba(255,255,255,.7);margin-left:4px;">{{ $disabilityName }}</strong>
                            &nbsp;—&nbsp; permanently locked, cannot be edited
                        </div>

                        <div class="form-grid">
                            <div class="field">
                                <label for="pi_firstname">First Name</label>
                                <input type="text" name="pi_firstname" id="pi_firstname"
                                       value="{{ old('pi_firstname', $pi->firstname ?? '') }}" placeholder="First name">
                            </div>
                            <div class="field">
                                <label for="pi_lastname">Last Name</label>
                                <input type="text" name="pi_lastname" id="pi_lastname"
                                       value="{{ old('pi_lastname', $pi->lastname ?? '') }}" placeholder="Last name">
                            </div>
                            <div class="field">
                                <label for="pi_cnic">CNIC</label>
                                <input type="text" name="pi_cnic" id="pi_cnic"
                                       value="{{ old('pi_cnic', $pi->cnic ?? '') }}"
                                       placeholder="4230112345679" maxlength="13"
                                       class="{{ in_array('cnic', $fieldsWithIssues) ? 'field-has-issue' : '' }}">
                                <div class="field-hint fh-red">
                                    <i class="fa fa-info-circle"></i>
                                    <span>Enter exactly <strong>13 digits</strong> — no dashes or spaces.
                                        <span class="fh-example"><span class="bad">42301-1234567-9</span><span class="sep">→</span><span class="good">4230112345679</span></span>
                                    </span>
                                </div>
                            </div>
                            <div class="field">
                                <label for="pi_cnicIssuanceDate">CNIC Issuance Date</label>
                                @php
                                    $piCnicDv = '';
                                    if (!empty($pi->cnicIssuanceDate)) {
                                        try { $piCnicDv = \Carbon\Carbon::parse($pi->cnicIssuanceDate)->format('Y-m-d'); }
                                        catch (\Exception $e) { $piCnicDv = ''; }
                                    }
                                @endphp
                                <input type="date" name="pi_cnicIssuanceDate" id="pi_cnicIssuanceDate"
                                       value="{{ old('pi_cnicIssuanceDate', $piCnicDv) }}"
                                       class="{{ in_array('cnic_issuedate', $fieldsWithIssues) ? 'field-has-issue' : '' }}">
                                <div class="field-hint fh-amber">
                                    <i class="fa fa-calendar"></i>
                                    <span>Use the <strong>Date of Issue</strong> from the CNIC card — not the expiry date. It is the earlier of the two dates.</span>
                                </div>
                            </div>
                            <div class="field">
                                <label for="pi_dob">Date of Birth</label>
                                <input type="date" name="pi_dob" id="pi_dob"
                                       value="{{ old('pi_dob', $pi->dob ?? '') }}"
                                       class="{{ in_array('dob', $fieldsWithIssues) ? 'field-has-issue' : '' }}">
                                <div class="field-hint fh-blue">
                                    <i class="fa fa-info-circle"></i>
                                    <span>Must match the date of birth on the physical CNIC. Determines if this is a minor account (under 18) requiring a guardian.</span>
                                </div>
                            </div>
                            <div class="field">
                                <label for="pi_gender">Gender
                                    @if(in_array('gender', $fieldsWithIssues))<span class="lbl-flag">Issue</span>@endif
                                </label>
                                <select name="pi_gender" id="pi_gender"
                                        class="{{ in_array('gender', $fieldsWithIssues) ? 'field-has-issue' : '' }}">
                                    <option value="" disabled {{ empty($pi->gender) ? 'selected' : '' }}>Select Gender</option>
                                    <option value="Male"        {{ ($pi->gender??'')==='Male'||($pi->gender??'')==='M'   ? 'selected':'' }}>Male</option>
                                    <option value="Female"      {{ ($pi->gender??'')==='Female'||($pi->gender??'')==='F' ? 'selected':'' }}>Female</option>
                                    <option value="Transgender" {{ ($pi->gender??'')==='Transgender'                    ? 'selected':'' }}>Transgender</option>
                                </select>
                                @if(in_array('gender', $fieldsWithIssues))
                                <div class="field-hint fh-blue">
                                    <i class="fa fa-info-circle"></i>
                                    <span>Select as registered with NADRA. Do not leave blank.</span>
                                </div>
                                @endif
                            </div>
                            <div class="field">
                                <label for="pi_father_spouse_name">Father / Spouse Name
                                    @if(in_array('father_spouse_name', $fieldsWithIssues))<span class="lbl-flag flag-amber">Issue</span>@endif
                                </label>
                                <input type="text" name="pi_father_spouse_name" id="pi_father_spouse_name"
                                       value="{{ old('pi_father_spouse_name', $pi->father_spouse_name ?? '') }}"
                                       placeholder="Father or spouse full name"
                                       class="{{ in_array('father_spouse_name', $fieldsWithIssues) ? 'field-has-issue' : '' }}">
                                <div class="field-hint fh-amber">
                                    <i class="fa fa-info-circle"></i>
                                    <span>Required by BOP. Use father's name if unmarried, husband's name if married. Must match CNIC records exactly.</span>
                                </div>
                            </div>
                            <div class="field">
                                <label for="pi_phone">Phone</label>
                                <input type="text" name="pi_phone" id="pi_phone"
                                       value="{{ old('pi_phone', $pi->phone ?? '') }}"
                                       placeholder="03XXXXXXXXX" maxlength="11">
                                <div class="field-hint fh-amber">
                                    <i class="fa fa-mobile"></i>
                                    <span>Exactly <strong>11 digits</strong>, starting with 03. No dashes, no spaces, no country code.
                                        <span class="fh-example"><span class="bad">+923001234567</span><span class="sep">→</span><span class="good">03001234567</span></span>
                                    </span>
                                </div>
                            </div>
                            <div class="field">
                                <label for="pi_district">District</label>
                                <select name="pi_district" id="pi_district">
                                    <option value="" disabled {{ empty($pi->district) ? 'selected' : '' }}>Select District</option>
                                    @foreach($districts as $d)
                                        <option value="{{ $d->id }}" {{ ($pi->district ?? '') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="pi_tehsil">Tehsil</label>
                                <select name="pi_tehsil" id="pi_tehsil">
                                    <option value="" disabled>Select Tehsil</option>
                                    @foreach($piTehsils as $t)
                                        <option value="{{ $t->id }}" {{ ($pi->tehsil ?? '') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field full">
                                <label for="pi_paddress">Permanent Address</label>
                                <textarea name="pi_paddress" id="pi_paddress">{{ old('pi_paddress', $pi->paddress ?? $pi->ppaddress ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ══════════════════════════════════════════
                 CARD 2 — ACCOUNT DETAILS
            ══════════════════════════════════════════ --}}
            @php
                $acct              = (array) $account;
                $beneficiaryStatus = $account->beneficiary_status ?? '';

                $hiddenFields = [
                    'id','pwdpinfos_id','created_at','updated_at',
                    'registrations_id','registration_id','registeration_id',
                    'sed','SED','segment_id','segment_name',
                    'directorverification','int_flag','campofficer_id',
                    'soft_del','batch_no','account_no','account_status','cardstatus',
                    'adate','retrieval_ref_no','data_ex_check','apicheck',
                    'trans_issues','trans_send','guardian_update','card_no',
                    'bvs','remarks','bvs_status','updated_bvs_status',
                    'camp_date','camp_photo','cash_from','updated_by',
                    'pending_acc',
                ];

                $requiredFields = ['name','cnic','gender','cnic_issuedate'];

                $skipFields = array_merge($hiddenFields, [
                    'beneficiary_status', 'relationship', 'agegroup',
                ]);

                $fieldOrder = ['name', 'phone', 'cnic', 'cnic_issuedate', 'cnicIssuanceDate', 'cnic_issuance_date', 'gender', 'dob', 'district', 'tehsil', 'father_spouse_name', 'address'];
            @endphp

            <div class="form-card">
                <div class="sec-head" id="accountCardHead">
                    <div class="sec-head-icon"><i class="fa fa-credit-card"></i></div>
                    <div>
                        <h2 id="accountCardTitle">Account Details</h2>
                        <p id="accountCardSub">Editable fields below</p>
                    </div>
                </div>
                <div class="sec-body">

                    @if($beneficiaryStatus === 'guardian')
                        <div style="display:flex;align-items:flex-start;gap:10px;background:#fff7ed;border:1px solid #fed7aa;color:#7c2d12;border-radius:8px;padding:10px 16px;margin-bottom:18px;font-size:.82rem;font-weight:500;line-height:1.5;">
                            <i class="fa fa-info-circle" style="margin-top:2px;flex-shrink:0;color:#d97706;"></i>
                            <span id="accountContextNote">
                                <strong>Guardian's Details:</strong> The fields below belong to the <strong>guardian</strong>, not the beneficiary (PWD).
                            </span>
                        </div>
                    @else
                        <div style="display:flex;align-items:flex-start;gap:10px;background:var(--blue-pale);border:1px solid #bfdbf7;color:#1e3a5f;border-radius:8px;padding:10px 16px;margin-bottom:18px;font-size:.82rem;font-weight:500;line-height:1.5;">
                            <i class="fa fa-info-circle" style="margin-top:2px;flex-shrink:0;color:var(--blue);"></i>
                            <span id="accountContextNote">
                                <strong>Beneficiary's Details:</strong> The fields below belong to the <strong>beneficiary (PWD)</strong> directly.
                            </span>
                        </div>
                    @endif

                    <div class="req-note">
                        <i class="fa fa-asterisk" style="font-size:9px;"></i>
                        Fields marked <strong style="margin:0 3px;">*</strong> are required
                    </div>

                    <div class="form-grid">

                        <div class="field">
                            <label for="beneficiary_status">Beneficiary Status</label>
                            <select name="beneficiary_status" id="beneficiary_status">
                                <option value="" disabled>Select Status</option>
                                <option value="self"     {{ $beneficiaryStatus === 'self'     ? 'selected' : '' }}>Self</option>
                                <option value="guardian" {{ $beneficiaryStatus === 'guardian' ? 'selected' : '' }}>Guardian</option>
                            </select>
                            <div class="field-hint fh-amber">
                                <i class="fa fa-info-circle"></i>
                                <span>Set to <strong>Guardian</strong> if the beneficiary is under 18 or has Intellectual Disability (even if 18+). Set to <strong>Self</strong> if they are 18 or older and do not have Intellectual Disability.</span>
                            </div>
                        </div>

                        <div class="field">
                            <label for="relationship">Relationship</label>
                            <input type="text" name="relationship" id="relationship"
                                   value="{{ old('relationship', $account->relationship ?? '') }}"
                                   placeholder="e.g. Father, Mother, Self">
                        </div>

                        @foreach($fieldOrder as $field)
                            @if(!isset($acct[$field]) || in_array($field, $skipFields))
                                @continue
                            @endif
                            @php
                                $value    = $acct[$field];
                                $isReq    = in_array($field, $requiredFields);
                                $hasIssue = in_array($field, $fieldsWithIssues);
                            @endphp

                            @if($field === 'name')
                                <div class="field">
                                    <label for="{{ $field }}">Account Name @if($isReq)<span class="req">*</span>@endif @if($hasIssue)<span class="lbl-flag">Issue</span>@endif</label>
                                    <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field,$value) }}" class="{{ $hasIssue ? 'field-has-issue' : '' }}" {{ $isReq ? 'required' : '' }}>
                                    <div class="field-hint fh-amber">
                                        <i class="fa fa-info-circle"></i>
                                        <span>Enter the <strong>full name exactly as on the CNIC</strong> — same spelling, same order. No abbreviations, no nicknames, no titles.
                                            <span class="fh-example"><span class="bad">M. Ali / null</span><span class="sep">→</span><span class="good">Muhammad Ali</span></span>
                                        </span>
                                    </div>
                                    @if($isReq)<span class="field-error" id="err_{{ $field }}"><i class="fa fa-exclamation-circle"></i> Required.</span>@endif
                                </div>

                            @elseif($field === 'phone')
                                <div class="field">
                                    <label for="{{ $field }}">Phone Number @if($isReq)<span class="req">*</span>@endif @if($hasIssue)<span class="lbl-flag">Issue</span>@endif</label>
                                    <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field,$value) }}" placeholder="03XXXXXXXXX" maxlength="11" class="{{ $hasIssue ? 'field-has-issue' : '' }}" {{ $isReq ? 'required' : '' }}>
                                    <div class="field-hint fh-amber">
                                        <i class="fa fa-mobile"></i>
                                        <span>Exactly <strong>11 digits</strong>, starting with 03. No dashes, no spaces, no country code.
                                            <span class="fh-example"><span class="bad">+923001234567</span><span class="sep">→</span><span class="good">03001234567</span></span>
                                        </span>
                                    </div>
                                    @if($isReq)<span class="field-error" id="err_{{ $field }}"><i class="fa fa-exclamation-circle"></i> Required.</span>@endif
                                </div>

                            @elseif($field === 'cnic')
                                <div class="field">
                                    <label for="{{ $field }}">CNIC @if($isReq)<span class="req">*</span>@endif @if($hasIssue)<span class="lbl-flag">Issue</span>@endif</label>
                                    <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field,$value) }}" placeholder="4230112345679" maxlength="13" class="{{ $hasIssue ? 'field-has-issue' : '' }}" {{ $isReq ? 'required' : '' }}>
                                    <div class="field-hint fh-red">
                                        <i class="fa fa-id-card"></i>
                                        <span>Exactly <strong>13 digits</strong> — no dashes or spaces.
                                            <span class="fh-example"><span class="bad">42301-1234567-9</span><span class="sep">→</span><span class="good">4230112345679</span></span>
                                        </span>
                                    </div>
                                    @if($isReq)<span class="field-error" id="err_{{ $field }}"><i class="fa fa-exclamation-circle"></i> CNIC is required.</span>@endif
                                </div>

                            @elseif($field === 'cnic_issuedate' || $field === 'cnicIssuanceDate' || $field === 'cnic_issuance_date')
                                <div class="field">
                                    <label for="{{ $field }}">CNIC Issuance Date @if($isReq)<span class="req">*</span>@endif @if($hasIssue)<span class="lbl-flag flag-amber">Issue</span>@endif</label>
                                    @php
                                        $dv = '';
                                        if (!empty($value)) {
                                            try { $dv = \Carbon\Carbon::parse($value)->format('Y-m-d'); }
                                            catch (\Exception $e) { $dv = ''; }
                                        }
                                    @endphp
                                    <input type="date" name="{{ $field }}" id="{{ $field }}" value="{{ old($field,$dv) }}" class="{{ $hasIssue ? 'field-has-issue' : '' }}" {{ $isReq ? 'required' : '' }}>
                                    <div class="field-hint fh-amber">
                                        <i class="fa fa-calendar"></i>
                                        <span>Enter the <strong>Date of Issue</strong> from the CNIC card — not the expiry. Must match NADRA records exactly.</span>
                                    </div>
                                    @if($isReq)<span class="field-error" id="err_{{ $field }}"><i class="fa fa-exclamation-circle"></i> Required.</span>@endif
                                </div>

                            @elseif($field === 'gender')
                                <div class="field">
                                    <label for="{{ $field }}">Gender @if($isReq)<span class="req">*</span>@endif @if($hasIssue)<span class="lbl-flag">Issue</span>@endif</label>
                                    <select name="{{ $field }}" id="{{ $field }}" class="{{ $hasIssue ? 'field-has-issue' : '' }}" {{ $isReq ? 'required' : '' }}>
                                        <option value="" disabled {{ empty($value) ? 'selected' : '' }}>Select Gender</option>
                                        <option value="Male"        {{ $value==='Male'||$value==='M'   ? 'selected' : '' }}>Male</option>
                                        <option value="Female"      {{ $value==='Female'||$value==='F' ? 'selected' : '' }}>Female</option>
                                        <option value="Transgender" {{ $value==='Transgender'          ? 'selected' : '' }}>Transgender</option>
                                    </select>
                                    @if($isReq)<span class="field-error" id="err_{{ $field }}"><i class="fa fa-exclamation-circle"></i> Required.</span>@endif
                                </div>

                            @elseif($field === 'dob')
                                <div class="field">
                                    <label for="{{ $field }}">Date of Birth of Guardian @if($hasIssue)<span class="lbl-flag flag-amber">Issue</span>@endif</label>
                                    <input type="date" name="{{ $field }}" id="{{ $field }}" value="{{ old($field,$value) }}" class="{{ $hasIssue ? 'field-has-issue' : '' }}">
                                    <div class="field-hint fh-blue">
                                        <i class="fa fa-info-circle"></i>
                                        <span>Must match the date of birth on the CNIC. Used to determine if this account needs a guardian (under 18).</span>
                                    </div>
                                </div>

                            @elseif($field === 'district')
                                <div class="field">
                                    <label for="{{ $field }}">District</label>
                                    <select name="{{ $field }}" id="{{ $field }}" class="district-select">
                                        <option value="" disabled {{ empty($value) ? 'selected' : '' }}>Select District</option>
                                        @foreach($districts as $d)
                                            <option value="{{ $d->id }}" {{ $value==$d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            @elseif($field === 'tehsil')
                                <div class="field">
                                    <label for="{{ $field }}">Tehsil</label>
                                    <select name="{{ $field }}" id="{{ $field }}" class="tehsil-select">
                                        <option value="" disabled>Select Tehsil</option>
                                        @foreach($tehsils as $t)
                                            <option value="{{ $t->id }}" {{ $value==$t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            @elseif($field === 'father_spouse_name')
                                <div class="field">
                                    <label for="{{ $field }}">Father / Spouse Name of Guardian @if($hasIssue)<span class="lbl-flag flag-amber">Issue</span>@endif</label>
                                    <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field,$value) }}" placeholder="Father or spouse full name" class="{{ $hasIssue ? 'field-has-issue' : '' }}">
                                    <div class="field-hint fh-amber">
                                        <i class="fa fa-info-circle"></i>
                                        <span>Mandatory for BOP. Father's name if unmarried, husband's name if married — full name as on CNIC.</span>
                                    </div>
                                </div>

                            @elseif($field === 'address')
                                <div class="field full">
                                    <label for="{{ $field }}">Address</label>
                                    <textarea name="{{ $field }}" id="{{ $field }}">{{ old($field,$value) }}</textarea>
                                </div>

                            @else
                                <div class="field">
                                    <label for="{{ $field }}">{{ ucfirst(str_replace('_',' ',$field)) }} @if($isReq)<span class="req">*</span>@endif</label>
                                    <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field,$value) }}" {{ $isReq ? 'required' : '' }}>
                                    @if($isReq)<span class="field-error" id="err_{{ $field }}"><i class="fa fa-exclamation-circle"></i> Required.</span>@endif
                                </div>
                            @endif

                        @endforeach

                    </div>
                </div>

                <div class="submit-row">
                    <button type="submit" class="btn-save" id="saveBtn">
                        <i class="fa fa-floppy-o"></i> Save Changes
                    </button>
                     <a href="{{ url('sed-issues') }}" class="btn-back">
            <i class="fa fa-arrow-left"></i> Back to SPED Issues
        </a>
        <a href="{{ route('bop.verifier.issues') }}" class="btn-back">
            <i class="fa fa-arrow-left"></i> Back to BOP Issues
        </a>
                    <span class="btn-hint"><i class="fa fa-shield"></i> All edits are logged in the audit trail.</span>
                </div>

            </div>
        </form>

    </main>

    {{-- ══════════════════════════════════════════
         REFERRAL RECOMMENDATION MODAL
    ══════════════════════════════════════════ --}}
    @php
        $dobRaw       = $personalInfo->dob ?? null;
        $ageYears     = $dobRaw ? \Carbon\Carbon::parse($dobRaw)->age : null;
        $isMinor      = $ageYears !== null && $ageYears < 18;
        $disabilityType = $account->disability_type ?? null;
        $isIntellectualDisability = $disabilityType == 4;
        $needsGuardian = $isMinor || ($ageYears !== null && $ageYears >= 18 && $isIntellectualDisability);
        $modalVerdict = $needsGuardian ? 'guardian' : 'self';
        $ageDisplay   = $ageYears !== null ? $ageYears . ' years old' : 'Age unknown';
        $dobDisplay   = $dobRaw ? \Carbon\Carbon::parse($dobRaw)->format('d M Y') : 'N/A';
    @endphp

    <div class="modal-overlay" id="referralModal">
        <div class="modal-box">
            <div class="modal-header">
                <div class="modal-header-icon {{ $modalVerdict }}">
                    <i class="fa {{ $needsGuardian ? 'fa-users' : 'fa-user' }}"></i>
                </div>
                <div>
                    <h3>Referral Recommendation</h3>
                    <p>Based on beneficiary's date of birth</p>
                </div>
            </div>
            <div class="modal-body">
                <div class="modal-verdict {{ $modalVerdict }}">
                    <div class="modal-verdict-icon">
                        <i class="fa {{ $isMinor ? 'fa-exclamation-triangle' : 'fa-check-circle' }}"></i>
                    </div>
                    <div>
                        <div class="modal-verdict-title">
                            @if($needsGuardian) Refer as <strong>Guardian</strong>
                            @else Refer as <strong>Self</strong>
                            @endif
                        </div>
                        <div class="modal-verdict-desc">
                            @if($needsGuardian)
                                @if($isMinor)
                                    This beneficiary is under 18 years of age. A guardian must be assigned.
                                @else
                                    This beneficiary has Intellectual Disability and is 18 or older. A guardian must be assigned.
                                @endif
                            @else
                                This beneficiary is 18 or older and does not have Intellectual Disability. They can manage their own account.
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-detail-row">
                    <span class="modal-chip"><i class="fa fa-calendar" style="font-size:11px;"></i> DOB: {{ $dobDisplay }}</span>
                    <span class="modal-chip"><i class="fa fa-user" style="font-size:11px;"></i> Age: {{ $ageDisplay }}</span>
                    <span class="modal-chip" style="{{ $needsGuardian ? 'background:#fde8e6;color:#921c28;border-color:#f5a0a8;' : 'background:var(--green-pale);color:#155724;border-color:#9fd9ae;' }}">
                        <i class="fa fa-{{ $needsGuardian ? 'times' : 'check' }}"></i>
                        {{ $needsGuardian ? 'Guardian Required' : 'Self Eligible' }}
                    </span>
                </div>
                <div class="modal-note">
                    <i class="fa fa-info-circle" style="margin-right:5px;color:var(--blue);"></i>
                    @if($needsGuardian)
                        Please ensure <strong>Beneficiary Status</strong> is set to <em>Guardian</em> and fill in the guardian's information.
                    @else
                        Please ensure <strong>Beneficiary Status</strong> is set to <em>Self</em>. No guardian details are required.
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn-close" id="modalClose">
                    <i class="fa fa-check" style="margin-right:6px;"></i> Understood, Continue
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(function () {

        /* ════════════════════════════════════════════════════════════
           GEOLOCATION — capture on page load, store in hidden inputs
           Silently stores null if permission denied or unavailable.
        ════════════════════════════════════════════════════════════ */
        (function () {
            if (!navigator.geolocation) { return; }

            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    /* Success — store decimal values exactly as DB expects */
                    $('#verifierLatitude').val(pos.coords.latitude);
                    $('#verifierLongitude').val(pos.coords.longitude);
                },
                function () {
                    /* Denied or unavailable — leave inputs empty, form still saves */
                },
                {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 0
                }
            );
        })();
        /* ── END GEOLOCATION ── */

        /* ── Modal close ── */
        $('#modalClose').on('click', function () {
            $('#referralModal').fadeOut(180, function () { $(this).remove(); });
        });

        /* ════════════════════════════════════════════════════════════
           ELIGIBILITY CHECKBOX — show/hide reason dropdown + update badge
        ════════════════════════════════════════════════════════════ */
        (function () {
            var $checkboxNotEligible = $('#radioNotEligible');
            var $lblNotEligible      = $('#lblNotEligible');
            var $wrap                = $('#reasonDropdownWrap');
            var $badge               = $('#eligibilityBadge');
            var $badgeIcon           = $('#eligibilityBadgeIcon');
            var $badgeText           = $('#eligibilityBadgeText');

            function applyEligibilityState(isChecked) {
                if (isChecked) {
                    /* ── Show reason dropdown ── */
                    $wrap.removeClass('hidden').addClass('visible');

                    /* ── Checkbox label styles ── */
                    $lblNotEligible.addClass('active');

                    /* ── Header badge ── */
                    $badge.removeClass('badge-eligible').addClass('badge-not-eligible');
                    $badgeIcon.removeClass('fa-check-circle').addClass('fa-times-circle');
                    $badgeText.text('Not Eligible');

                } else {
                    /* ── Hide reason dropdown ── */
                    $wrap.removeClass('visible').addClass('hidden');

                    /* ── Clear any validation state on the reason select ── */
                    $('#verification_status').removeClass('is-invalid field-has-issue');
                    $('#err_verification_status').removeClass('visible');

                    /* ── Checkbox label styles ── */
                    $lblNotEligible.removeClass('active');

                    /* ── Header badge ── */
                    $badge.removeClass('badge-not-eligible').addClass('badge-eligible');
                    $badgeIcon.removeClass('fa-times-circle').addClass('fa-check-circle');
                    $badgeText.text('Eligible');
                }
            }

            /* Initialize state based on current checkbox state */
            applyEligibilityState($checkboxNotEligible.is(':checked'));

            /* Bind change event */
            $checkboxNotEligible.on('change', function () {
                applyEligibilityState($(this).is(':checked'));
            });

            /* Clear reason-select validation on change */
            $('#verification_status').on('change', function () {
                if ($(this).val()) {
                    $(this).removeClass('is-invalid field-has-issue');
                    $('#err_verification_status').removeClass('visible');
                }
            });
        })();
        /* ── END ELIGIBILITY BLOCK ── */


        /* ── Personal Info unlock / lock toggle ── */
        var isUnlocked = false;
        $('#piUnlockBtn').on('click', function () {
            isUnlocked = !isUnlocked;
            if (isUnlocked) {
                $('#piCardBody').addClass('pi-section-unlocked');
                $('#piLockIcon').hide();
                $('#piUnlockIcon').show();
                $('#piUnlockBtnLabel').text('Lock Personal Info');
                $('#piCardSub').text('Personal info is now editable — changes will be saved');
                $('#piUnlockedFlag').val('1');
            } else {
                $('#piCardBody').removeClass('pi-section-unlocked');
                $('#piLockIcon').show();
                $('#piUnlockIcon').hide();
                $('#piUnlockBtnLabel').text('Edit Personal Info');
                $('#piCardSub').text('From pwdpinfos — click unlock to edit');
                $('#piUnlockedFlag').val('0');
            }
        });

        /* ── Account card context note ── */
        function updateAccountCardLabel(status) {
            if (status === 'guardian') {
                $('#accountCardTitle').text('Account Details — Guardian');
                $('#accountCardSub').text('These fields belong to the guardian');
                $('#accountContextNote').html('<strong>Guardian\'s Details:</strong> The fields below belong to the <strong>guardian</strong>, not the beneficiary (PWD).');
                $('#accountContextNote').closest('div').css({ 'background': '#fff7ed', 'border-color': '#fed7aa', 'color': '#7c2d12' }).find('i').css('color', '#d97706');
            } else {
                $('#accountCardTitle').text('Account Details');
                $('#accountCardSub').text('Editable fields below');
                $('#accountContextNote').html('<strong>Beneficiary\'s Details:</strong> The fields below belong to the <strong>beneficiary (PWD)</strong> directly.');
                $('#accountContextNote').closest('div').css({ 'background': '#eef4fb', 'border-color': '#bfdbf7', 'color': '#1e3a5f' }).find('i').css('color', '#2d6a9f');
            }
        }
        $('#beneficiary_status').on('change', function () { updateAccountCardLabel($(this).val()); });

        /* ── District → Tehsil: Account ── */
        $('.district-select').on('change', function () {
            var id = $(this).val();
            var sel = $('.tehsil-select');
            sel.empty().append('<option value="" disabled selected>Select Tehsil</option>');
            if (id) {
                $.get('{{ url("/api/pwd-tehsils") }}/' + id, function (d) {
                    if (d.tehsils) { $.each(d.tehsils, function (_, t) { sel.append('<option value="' + t.id + '">' + t.name + '</option>'); }); }
                });
            }
        });

        /* ── District → Tehsil: Personal Info ── */
        $('#pi_district').on('change', function () {
            var id = $(this).val();
            var sel = $('#pi_tehsil');
            sel.empty().append('<option value="" disabled selected>Select Tehsil</option>');
            if (id) {
                $.get('{{ url("/api/pwd-tehsils") }}/' + id, function (d) {
                    if (d.tehsils) { $.each(d.tehsils, function (_, t) { sel.append('<option value="' + t.id + '">' + t.name + '</option>'); }); }
                });
            }
        });

        /* ── District → Tehsil: Guardians ── */
        $(document).on('change', '.guardian-district-select', function () {
            var id  = $(this).val();
            var gid = $(this).data('guardian-id');
            var sel = gid === 'new' ? $('#g_new_tehsil') : $('#g_' + gid + '_tehsil');
            sel.empty().append('<option value="" disabled selected>Select Tehsil</option>');
            if (id) {
                $.get('{{ url("/api/pwd-tehsils") }}/' + id, function (d) {
                    if (d.tehsils) { $.each(d.tehsils, function (_, t) { sel.append('<option value="' + t.id + '">' + t.name + '</option>'); }); }
                });
            }
        });

        /* ── Client-side validation ── */
        $('#sedEditForm').on('submit', function (e) {
            var valid = true;
            $('.field-error').removeClass('visible');
            $('input.is-invalid, select.is-invalid').removeClass('is-invalid');

            /* Standard required fields */
            $(this).find('input[required], select[required]').each(function () {
                if (!$.trim($(this).val())) {
                    valid = false;
                    $(this).addClass('is-invalid');
                    $('#err_' + $(this).attr('id')).addClass('visible');
                }
            });

            /* ── Eligibility: require reason when Not Eligible is selected ── */
            if ($('#radioNotEligible').is(':checked')) {
                var $reasonSel = $('#verification_status');
                if (!$.trim($reasonSel.val())) {
                    valid = false;
                    $reasonSel.addClass('is-invalid');
                    $('#err_verification_status').addClass('visible');
                }
            }
            /* ── END eligibility validation ── */

            if (!valid) {
                e.preventDefault();
                var first = $(this).find('.is-invalid').first();
                if (first.length) { $('html,body').animate({ scrollTop: first.offset().top - 130 }, 280); }
                if (!$('#jsErrBanner').length) {
                    $('<div class="alert alert-error" id="jsErrBanner"><i class="fa fa-exclamation-circle" style="flex-shrink:0;"></i><strong>Please fill all required fields before saving.</strong></div>').insertBefore('.breadcrumb');
                }
            } else {
                $('#jsErrBanner').remove();
            }
        });

        /* ── Clear validation on fix ── */
        $(document).on('input change', 'input[required], select[required]', function () {
            if ($.trim($(this).val())) {
                $(this).removeClass('is-invalid');
                $('#err_' + $(this).attr('id')).removeClass('visible');
            }
        });

    });
    </script>

</body>
</html>