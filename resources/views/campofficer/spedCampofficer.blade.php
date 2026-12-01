@php
    $user_id  = auth()->user()->id;
    $district = auth()->user()->district;

    // ── District Name ──────────────────────────────────────────────────────────
    $district_row       = DB::table('bdistricts')->where('id', $district)->first();
    $user_district_name = $district_row->name ?? '—';

    // ── STAT 1: Total PWDs Registered in district ──────────────────────────────
    $total_pwds = DB::table('hc_accounts')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->whereNull('hcbop_registrations.soft_del')
        ->whereNotNull('hc_accounts.account_no')
        ->where('hc_accounts.district', $district)
        ->count();

    // ── STAT 2: Biometric Verified (this campofficer) ──────────────────────────
    $bio_verified = DB::table('hc_accounts')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->whereNull('hcbop_registrations.soft_del')
        ->where('hc_accounts.bvs', 'yes')
        ->where('hc_accounts.bvs_status', '4')
        ->whereNotNull('hc_accounts.account_no')
        ->where('hc_accounts.campofficer_id', $user_id)
        ->whereNull('hc_accounts.updated_bvs_status')
        ->count();

    // ── STAT 3: Biometric Issues (this campofficer) ────────────────────────────
    $bio_issues = DB::table('hc_accounts')
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->whereNull('hcbop_registrations.soft_del')
        ->whereNull('hcbop_registrations.block_bop')
        ->whereNotNull('hc_accounts.card_no')
        ->whereNotNull('hc_accounts.account_no')
        ->where('hc_accounts.campofficer_id', $user_id)
        ->where(function ($q) {
            $q->where(function ($s) {
                $s->where('hc_accounts.bvs_status', '!=', '4')
                  ->whereNotNull('hc_accounts.bvs_status');
            })->orWhere(function ($s) {
                $s->where('hc_accounts.bvs_status', '4')
                  ->where('hc_accounts.bvs', 'no');
            });
        })
        ->count();

    // ── STAT 4: Blocked PWDs (this campofficer) ────────────────────────────────
    $blocked_pwds = DB::table('hc_accounts')
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->whereNotNull('hcbop_registrations.temp_block')
        ->where('hc_accounts.campofficer_id', $user_id)
        ->count();

    // ── STAT 5: Pending Verification (district-wide, no card yet) ─────────────
    $pending_verification = DB::table('hc_accounts')
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->whereNull('hcbop_registrations.soft_del')
        ->whereNull('hcbop_registrations.block_bop')
        ->whereNull('hcbop_registrations.update_bop')
        ->whereNull('hc_accounts.card_no')
        ->whereNotNull('hc_accounts.account_no')
        ->where('hc_accounts.district', $district)
        ->whereIn('hc_accounts.pwdpinfos_id', function ($s) {
            $s->select('pwdpinfos_id')->from('hcboptrans_responses')->where('responsecode', '200');
        })
        ->count();

    // ── STAT 6: Transactions Without Cards ────────────────────────────────────
    $without_cards = DB::table('hc_accounts')
        ->join('account_transactions', 'account_transactions.Accountnumber', '=', 'hc_accounts.account_no')
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->where(function ($q) {
            $q->where('hc_accounts.card_no', 'not like', 'yes')->orWhereNull('hc_accounts.card_no');
        })
        ->where('account_transactions.transactiontype', 'like', 'debit')
        ->where('account_transactions.transaction_code', '!=', 'BLB')
        ->whereNull('hcbop_registrations.block_bop')
        ->where(function ($q) {
            $q->where('hcbop_registrations.temp_block', 'not like', 'Blocked Debit%')
              ->orWhereNull('hcbop_registrations.temp_block');
        })
        ->whereIn('hc_accounts.batch_no', ['Batch-1', 'Batch-2'])
        ->where('hc_accounts.district', $district)
        ->count();

    // ── STAT 7: Submitted Issues (this campofficer) ───────────────────────────
    $submitted_issues = DB::table('hc_accounts')
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->whereNull('hcbop_registrations.soft_del')
        ->whereNull('hcbop_registrations.block_bop')
        ->whereNotNull('hc_accounts.card_no')
        ->where('hcbop_registrations.update_bop', '1')
        ->whereNotNull('hc_accounts.account_no')
        ->where('hc_accounts.campofficer_id', $user_id)
        ->count();

    // ── STAT 8: Beneficiary Issues Submitted (this campofficer) ──────────────
    $beneficiary_issues = DB::table('hc_accounts')
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('himmatcards', function ($j) {
            $j->on('himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
              ->where('himmatcards.sed', 2);
        })
        ->whereNull('hcbop_registrations.soft_del')
        ->where('hcbop_registrations.block_bop', '1')
        ->whereNotNull('hc_accounts.card_no')
        ->where('hcbop_registrations.update_bop', '1')
        ->whereNotNull('hc_accounts.account_no')
        ->where('hc_accounts.campofficer_id', $user_id)
        ->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampOfficer SPED Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy:      #0e3e66;
            --navy-dark: #082b4a;
            --navy-mid:  #134f80;
            --accent:    #1a8fe3;
            --light:     #f0f5fb;
            --card:      #ffffff;
            --text:      #0d2035;
            --muted:     #5a7a99;
            --border:    #d6e5f3;
            --font:      'Sora', sans-serif;
            --mono:      'DM Mono', monospace;
        }
        body { font-family: var(--font); background: var(--light); color: var(--text); min-height: 100vh; }

        /* HEADER */
        .dash-header {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 60%, var(--navy-mid) 100%);
            padding: 0 32px; display: flex; align-items: center; justify-content: space-between;
            height: 66px; position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 20px rgba(14,62,102,0.3);
        }
        .h-left { display: flex; align-items: center; gap: 14px; }
        .h-logo {
            width: 40px; height: 40px; background: rgba(255,255,255,0.1);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.18); flex-shrink: 0;
        }
        .h-logo svg { width: 20px; height: 20px; }
        .h-title h1 { font-size: 16px; font-weight: 700; color: #fff; }
        .h-title p  { font-size: 10.5px; color: rgba(255,255,255,0.45); letter-spacing: 0.06em; text-transform: uppercase; margin-top: 1px; }
        .h-right { display: flex; align-items: center; gap: 14px; }
        .h-date   { font-size: 11px; color: rgba(255,255,255,0.45); font-family: var(--mono); }
        .h-badge  { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 20px; padding: 4px 13px; font-size: 11px; color: rgba(255,255,255,0.8); font-weight: 500; }
        .h-dist   { font-size: 11px; color: #7ecef5; font-weight: 600; background: rgba(126,206,245,0.1); border: 1px solid rgba(126,206,245,0.22); border-radius: 20px; padding: 4px 13px; }
        .h-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #fff; border: 2px solid rgba(255,255,255,0.2); }

        /* NAV */
        .dash-nav { background: var(--navy); padding: 0 32px; display: flex; border-bottom: 1px solid rgba(255,255,255,0.07); overflow-x: auto; }
        .nav-tab  { padding: 12px 17px; font-size: 12px; font-weight: 500; color: rgba(255,255,255,0.38); cursor: pointer; border-bottom: 2px solid transparent; text-decoration: none; white-space: nowrap; transition: color 0.2s, border-color 0.2s; }
        .nav-tab:hover  { color: rgba(255,255,255,0.75); }
        .nav-tab.active { color: #fff; border-bottom-color: #1a8fe3; }

        /* BODY */
        .dash-body { padding: 24px 32px 44px; max-width: 1380px; margin: 0 auto; }

        /* PAGE TITLE */
        .page-title { margin-bottom: 20px; animation: fadeUp 0.4s ease both; }
        .page-title h2 { font-size: 21px; font-weight: 700; color: var(--navy-dark); }
        .page-title p  { font-size: 12px; color: var(--muted); margin-top: 3px; }

        /* STAT CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 13px; margin-bottom: 20px; }
        .scard {
            background: var(--card); border-radius: 13px; padding: 17px 19px;
            border: 1px solid var(--border); display: flex; flex-direction: column; gap: 8px;
            animation: fadeUp 0.4s ease both;
            transition: box-shadow 0.18s, transform 0.18s;
        }
        .scard:hover { box-shadow: 0 6px 20px rgba(14,62,102,0.10); transform: translateY(-2px); }
        .scard:nth-child(1){ animation-delay:.04s } .scard:nth-child(2){ animation-delay:.08s }
        .scard:nth-child(3){ animation-delay:.12s } .scard:nth-child(4){ animation-delay:.16s }
        .sc-top { display: flex; align-items: center; justify-content: space-between; }
        .sc-icon { width: 35px; height: 35px; border-radius: 9px; display: flex; align-items: center; justify-content: center; }
        .sc-icon svg { width: 16px; height: 16px; }
        .sc-val  { font-size: 25px; font-weight: 700; color: var(--navy-dark); font-family: var(--mono); letter-spacing: -0.02em; }
        .sc-lbl  { font-size: 11px; color: var(--muted); font-weight: 500; }
        .sc-bar  { height: 3px; background: var(--light); border-radius: 4px; overflow: hidden; }
        .sc-fill { height: 100%; border-radius: 4px; }

        /* MAIN GRID */
        .main-grid { display: grid; grid-template-columns: 1fr 310px; gap: 16px; margin-bottom: 16px; }

        /* PANEL */
        .panel { background: var(--card); border-radius: 13px; border: 1px solid var(--border); overflow: hidden; animation: fadeUp 0.4s ease both; }
        .p-head { padding: 15px 19px 12px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border); }
        .p-head h3 { font-size: 13px; font-weight: 600; color: var(--navy-dark); }
        .p-head a  { font-size: 11px; color: var(--accent); font-weight: 500; text-decoration: none; }

        /* SECTION LABEL */
        .sec-lbl { padding: 13px 19px 0; font-size: 9.5px; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: var(--muted); }

        /* TILE GRID */
        .tile-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 9px; padding: 11px 19px; }
        .mtile {
            display: flex; flex-direction: column; align-items: flex-start; gap: 6px;
            padding: 11px 12px; border-radius: 10px; border: 1px solid var(--border);
            text-decoration: none; background: var(--light);
            transition: background 0.16s, border-color 0.16s, transform 0.13s, box-shadow 0.16s;
        }
        .mtile:hover { background: var(--navy); border-color: var(--navy); transform: translateY(-2px); box-shadow: 0 5px 16px rgba(14,62,102,0.17); }
        .mtile:hover .ti-w { background: rgba(255,255,255,0.1); }
        .mtile:hover .ti-n { color: #fff; }
        .mtile:hover .ti-d { color: rgba(255,255,255,0.48); }
        .ti-w { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: background 0.16s; }
        .ti-w svg { width: 14px; height: 14px; }
        .ti-n { font-size: 11px; font-weight: 600; color: var(--navy-dark); line-height: 1.3; transition: color 0.16s; }
        .ti-d { font-size: 9.5px; color: var(--muted); line-height: 1.3; transition: color 0.16s; }

        /* SIDE COLUMN */
        .side-col { display: flex; flex-direction: column; gap: 16px; }

        /* DISTRICT INFO */
        .dist-body { padding: 14px 19px; }
        .dist-row { display: flex; justify-content: space-between; align-items: center; padding: 7px 0; border-bottom: 1px solid var(--border); font-size: 12px; }
        .dist-row:last-child { border-bottom: none; }
        .dist-row span:first-child { color: var(--muted); }
        .dist-row span:last-child  { font-weight: 600; color: var(--navy-dark); }

        /* QUICK STATUS */
        .qs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; padding: 13px 19px 17px; }
        .qs-pill { display: flex; flex-direction: column; gap: 3px; padding: 10px 12px; border-radius: 9px; border: 1px solid var(--border); }
        .qs-val  { font-size: 19px; font-weight: 700; font-family: var(--mono); }
        .qs-lbl  { font-size: 10px; color: var(--muted); font-weight: 500; }

        /* BOTTOM */
        .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* QUICK LINKS */
        .ql-list { padding: 11px 19px 17px; display: flex; flex-direction: column; gap: 7px; }
        .ql-item { display: flex; align-items: center; justify-content: space-between; padding: 9px 12px; border-radius: 9px; background: var(--light); border: 1px solid var(--border); text-decoration: none; transition: background 0.14s, border-color 0.14s; }
        .ql-item:hover { background: #e2eef9; border-color: var(--accent); }
        .ql-left { display: flex; align-items: center; gap: 9px; }
        .ql-icon { width: 26px; height: 26px; border-radius: 7px; display: flex; align-items: center; justify-content: center; }
        .ql-icon svg { width: 13px; height: 13px; }
        .ql-text  { font-size: 11.5px; font-weight: 500; color: var(--navy-dark); }
        .ql-count { font-family: var(--mono); font-size: 11.5px; font-weight: 600; }
        .ql-arrow { font-size: 14px; color: var(--muted); }

        /* ANIMATIONS */
        @keyframes fadeUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }

        /* RESPONSIVE */
        @media (max-width: 1100px) { .main-grid { grid-template-columns:1fr; } .stats-grid { grid-template-columns:repeat(2,1fr); } .bottom-grid { grid-template-columns:1fr; } }
        @media (max-width: 680px)  { .dash-body { padding:14px 12px 28px; } .dash-header,.dash-nav { padding:0 12px; } .stats-grid { grid-template-columns:repeat(2,1fr); } .tile-grid { grid-template-columns:repeat(2,1fr); } .h-date,.h-badge { display:none; } }
    </style>
</head>
<body>

{{-- HEADER --}}
<header class="dash-header">
    <div class="h-left">
        <div class="h-logo">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 2L3 7v10l9 5 9-5V7L12 2z" stroke="white" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 12l9-5M12 12v10M12 12L3 7" stroke="white" stroke-width="1.3" stroke-opacity="0.5"/></svg>
        </div>
        <div class="h-title">
            <h1>CampOfficer SPED Dashboard</h1>
        </div>
    </div>
    <div class="h-right">
        <span class="h-dist">{{ $user_district_name }}</span>
        <span class="h-date" id="live-date">—</span>
        <span class="h-badge">Camp Officer</span>
    </div>
</header>


<main class="dash-body">

    <div class="page-title">
        <p>District: <strong>{{ $user_district_name }}</strong> </p>
    </div>
    @php
        $pct = fn($n) => $total_pwds > 0 ? min(100, round($n / $total_pwds * 100)) : 0;
    @endphp
    <div class="stats-grid">
        <div class="scard">
            <div class="sc-top">
                <div class="sc-icon" style="background:#e6f1fb">
                    <svg viewBox="0 0 16 16" fill="none"><circle cx="8" cy="5.5" r="2.5" stroke="#185FA5" stroke-width="1.4"/><path d="M2 14c0-3 2.686-4.5 6-4.5s6 1.5 6 4.5" stroke="#185FA5" stroke-width="1.4" stroke-linecap="round"/></svg>
                </div>
            </div>
            <div class="sc-val">{{ number_format($total_pwds) }}</div>
            <div class="sc-lbl">Total PWDs Registered</div>
            <div class="sc-bar"><div class="sc-fill" style="width:100%;background:#185FA5"></div></div>
        </div>

        <div class="scard">
            <div class="sc-top">
                <div class="sc-icon" style="background:#e1f5ee">
                    <svg viewBox="0 0 16 16" fill="none"><path d="M2.5 8.5l4 4L13.5 4" stroke="#0F6E56" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>
            <div class="sc-val">{{ number_format($bio_verified) }}</div>
            <div class="sc-lbl">Biometric Verified</div>
            <div class="sc-bar"><div class="sc-fill" style="width:{{ $pct($bio_verified) }}%;background:#0F6E56"></div></div>
        </div>

        <div class="scard">
            <div class="sc-top">
                <div class="sc-icon" style="background:#faeeda">
                    <svg viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="#BA7517" stroke-width="1.4"/><path d="M8 5.5v3" stroke="#BA7517" stroke-width="1.6" stroke-linecap="round"/><circle cx="8" cy="11" r="0.75" fill="#BA7517"/></svg>
                </div>
            </div>
            <div class="sc-val">{{ number_format($bio_issues) }}</div>
            <div class="sc-lbl">Biometric Issues</div>
            <div class="sc-bar"><div class="sc-fill" style="width:{{ $pct($bio_issues) }}%;background:#BA7517"></div></div>
        </div>

        <div class="scard">
            <div class="sc-top">
                <div class="sc-icon" style="background:#fcebeb">
                    <svg viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="#A32D2D" stroke-width="1.4"/><path d="M5.5 5.5l5 5M10.5 5.5l-5 5" stroke="#A32D2D" stroke-width="1.4" stroke-linecap="round"/></svg>
                </div>
            </div>
            <div class="sc-val">{{ number_format($blocked_pwds) }}</div>
            <div class="sc-lbl">Blocked PWDs</div>
            <div class="sc-bar"><div class="sc-fill" style="width:{{ $pct($blocked_pwds) }}%;background:#A32D2D"></div></div>
        </div>
    </div>

    {{-- MAIN GRID --}}
    <div class="main-grid">

        {{-- Tiles --}}
        <div class="panel" style="animation-delay:.2s">
            <div class="p-head"><h3>Quick Access</h3></div>

            <div class="sec-lbl">PWD Management</div>
            <div class="tile-grid">
                <a class="mtile" href="/campofficer/himmatcard/bvs/hc_accounts_submittedSPED" target="_blank">
                    <div class="ti-w" style="background:#e6f1fb"><svg viewBox="0 0 14 14" fill="none"><circle cx="7" cy="4.5" r="2.5" stroke="#185FA5" stroke-width="1.3"/><path d="M1.5 12.5c0-3 2.5-4.5 5.5-4.5s5.5 1.5 5.5 4.5" stroke="#185FA5" stroke-width="1.3" stroke-linecap="round"/></svg></div>
                    <div class="ti-n">Life Status</div><div class="ti-d">Verification</div>
                </a>
                <a class="mtile" href="/campofficer/himmatcard/bvs/hc_accountsSPED" target="_blank">
                    <div class="ti-w" style="background:#e1f5ee"><svg viewBox="0 0 14 14" fill="none"><rect x="2" y="4" width="8" height="8" rx="1.5" stroke="#0F6E56" stroke-width="1.3"/><path d="M4 4V3a3 3 0 016 0v1" stroke="#0F6E56" stroke-width="1.2" stroke-linecap="round"/></svg></div>
                    <div class="ti-n">Biometric</div><div class="ti-d">Verification</div>
                </a>
                <a class="mtile" href="/campofficer/himmatcard/bvs/hc_accounts_submittedSPED" target="_blank">
                    <div class="ti-w" style="background:#eaf3de"><svg viewBox="0 0 14 14" fill="none"><path d="M2 7.5l3.5 3.5L12 3" stroke="#3B6D11" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                    <div class="ti-n">Successful</div><div class="ti-d">Biometric</div>
                </a>
                <a class="mtile" href="/campofficer/himmatcard/bvs/hc_accounts_issuesSPED" target="_blank">
                    <div class="ti-w" style="background:#faeeda"><svg viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5.5" stroke="#BA7517" stroke-width="1.3"/><path d="M7 4.5v3" stroke="#BA7517" stroke-width="1.5" stroke-linecap="round"/><circle cx="7" cy="9.5" r="0.7" fill="#BA7517"/></svg></div>
                    <div class="ti-n">Biometric Issues</div><div class="ti-d">Review</div>
                </a>
                <a class="mtile" href="/campofficer/himmatcard-transaction/blocked_pwdsSPED" target="_blank">
                    <div class="ti-w" style="background:#fcebeb"><svg viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5.5" stroke="#A32D2D" stroke-width="1.3"/><path d="M4.5 4.5l5 5M9.5 4.5l-5 5" stroke="#A32D2D" stroke-width="1.3" stroke-linecap="round"/></svg></div>
                    <div class="ti-n">Blocked PWDs</div><div class="ti-d">Manage</div>
                </a>
                <a class="mtile" href="/campofficer/himmatcard/bvs/pwds_complaints" target="_blank">
                    <div class="ti-w" style="background:#f1efe8"><svg viewBox="0 0 14 14" fill="none"><path d="M2 2h10a1 1 0 011 1v5a1 1 0 01-1 1H8L5.5 11V9H2a1 1 0 01-1-1V3a1 1 0 011-1z" stroke="#5F5E5A" stroke-width="1.2" stroke-linejoin="round"/></svg></div>
                    <div class="ti-n">Complaints</div><div class="ti-d">Grievances</div>
                </a>
            </div>

            <div class="sec-lbl">Issues</div>
            <div class="tile-grid" style="padding-bottom:19px">
                <a class="mtile" href="/campofficer/himmatcard/bvs/hc_accounts_issues_submittedSPED" target="_blank">
                    <div class="ti-w" style="background:#eeedfe"><svg viewBox="0 0 14 14" fill="none"><rect x="2.5" y="1.5" width="9" height="11" rx="1.5" stroke="#534AB7" stroke-width="1.3"/><path d="M4.5 5.5h5M4.5 8h3" stroke="#534AB7" stroke-width="1.1" stroke-linecap="round"/></svg></div>
                    <div class="ti-n">Submitted Issues</div><div class="ti-d">Applications</div>
                </a>
                <a class="mtile" href="/campofficer/himmatcard/bvs/hc_accounts_beneficiary_issues_submittedSPED" target="_blank">
                    <div class="ti-w" style="background:#fbeaf0"><svg viewBox="0 0 14 14" fill="none"><rect x="2.5" y="1.5" width="9" height="11" rx="1.5" stroke="#993556" stroke-width="1.3"/><path d="M4.5 5.5h5M4.5 8h3" stroke="#993556" stroke-width="1.1" stroke-linecap="round"/></svg></div>
                    <div class="ti-n">Beneficiary Issues</div><div class="ti-d">Applications</div>
                </a>
                <a class="mtile" href="/campofficer/himmatcard/bvs/pwds_outside_campofficerSPED" target="_blank">
                    <div class="ti-w" style="background:#faece7"><svg viewBox="0 0 14 14" fill="none"><rect x="1" y="4.5" width="7" height="5" rx="1.5" stroke="#993C1D" stroke-width="1.3"/><path d="M8 6.5l4.5-2.5v5L8 6.5z" stroke="#993C1D" stroke-width="1.2" stroke-linejoin="round"/></svg></div>
                    <div class="ti-n">Without Cards</div><div class="ti-d">Transactions</div>
                </a>
            </div>
        </div>

        {{-- Side Column --}}
        <div class="side-col">

            <div class="panel" style="animation-delay:.26s">
                <div class="p-head"><h3>District Info</h3></div>
                <div class="dist-body">
                    <div class="dist-row"><span>District</span><span>{{ $user_district_name }}</span></div>
                    <div class="dist-row"><span>Role</span><span>Camp Officer</span></div>
                    <div class="dist-row"><span>Department</span><span>SPED</span></div>
                    <div class="dist-row"><span>Status</span><span style="color:#0f9b74">● Active</span></div>
                </div>
            </div>

            <div class="panel" style="animation-delay:.31s">
                <div class="p-head"><h3>Quick Status</h3></div>
                <div class="qs-grid">
                    <div class="qs-pill"><span class="qs-val" style="color:#185FA5">{{ number_format($total_pwds) }}</span><span class="qs-lbl">Total PWDs</span></div>
                    <div class="qs-pill"><span class="qs-val" style="color:#0F6E56">{{ number_format($bio_verified) }}</span><span class="qs-lbl">Verified</span></div>
                    <div class="qs-pill"><span class="qs-val" style="color:#BA7517">{{ number_format($pending_verification) }}</span><span class="qs-lbl">Pending</span></div>
                    <div class="qs-pill"><span class="qs-val" style="color:#A32D2D">{{ number_format($blocked_pwds) }}</span><span class="qs-lbl">Blocked</span></div>
                    <div class="qs-pill"><span class="qs-val" style="color:#534AB7">{{ number_format($submitted_issues) }}</span><span class="qs-lbl">Submitted Issues</span></div>
                    <div class="qs-pill"><span class="qs-val" style="color:#993556">{{ number_format($beneficiary_issues) }}</span><span class="qs-lbl">Benef. Issues</span></div>
                </div>
            </div>

        </div>
    </div>

        

    </div>
</main>

<script>
    function updateDate() {
        document.getElementById('live-date').textContent =
            new Date().toLocaleDateString('en-PK', { weekday:'short', year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
    }
    updateDate(); setInterval(updateDate, 60000);

    document.querySelectorAll('.nav-tab').forEach(t => {
        t.addEventListener('click', function(e) {
            if (this.getAttribute('href') === '#') e.preventDefault();
            document.querySelectorAll('.nav-tab').forEach(x => x.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
</body>
</html>