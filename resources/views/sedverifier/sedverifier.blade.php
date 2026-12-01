{{-- SPED Verifier Dashboard - design system taken from the KDP dashboard (data logic unchanged) --}}
@php
    $total    = (int) ($totalAccountsOpened    ?? 0);
    $self     = (int) ($selfAccountsOpened     ?? 0);
    $guardian = (int) ($guardianAccountsOpened ?? 0);
    $spedCount = (int) ($spedIssueCount ?? 0);
    $bopCount  = (int) ($bopIssueCount  ?? 0);
    $pending   = (int) ($totalPendingCases ?? 0);
    $dcPending = (int) ($dataCorrectCounts['pending'] ?? 0);
    $dcApproved = (int) ($dataCorrectCounts['approved'] ?? 0);
    $dcRejected = (int) ($dataCorrectCounts['rejected'] ?? 0);
    $approvedAcc = (int) ($approvedAccountsCount ?? 0);
    $trancheCounts = $trancheApprovalCounts ?? [];
    $verifierStatusCounts = $verifierStatusCounts ?? [];
    $pendingTrancheVerifications = array_sum($trancheCounts);

    $pct = fn ($a, $b) => $b > 0 ? (int) round($a / $b * 100) : 0;
    $f   = fn ($x) => number_format($x, 3, '.', '');
    $cnt = fn ($v) => '<span class="num" data-count="' . (int) $v . '" data-fmt="int">' . number_format((int) $v) . '</span>';
    $sev = fn ($c) => $c === 0 ? ['#1e8e3e', 'All clear'] : ($c < 20 ? ['#d98b00', 'Needs attention'] : ['#c62f35', 'High backlog']);

    $ring = function ($p, $size, $sw, $col, $track = '#eceff3') use ($f) {
        $r = ($size - $sw) / 2; $c = 2 * M_PI * $r; $p = max(0, min(1, $p)); $m = $size / 2;
        return '<svg viewBox="0 0 ' . $size . ' ' . $size . '" aria-hidden="true"><circle cx="' . $m . '" cy="' . $m . '" r="' . $f($r) . '" fill="none" stroke="' . $track . '" stroke-width="' . $sw . '"/><circle class="arc" cx="' . $m . '" cy="' . $m . '" r="' . $f($r) . '" fill="none" stroke="' . $col . '" stroke-width="' . $sw . '" stroke-linecap="round" stroke-dasharray="' . $f($c) . '" style="--C:' . $f($c) . ';--o:' . $f($c * (1 - $p)) . '" transform="rotate(-90 ' . $m . ' ' . $m . ')"/></svg>';
    };
    $donut = function (array $data, $centre, $label) use ($f) {
        $tot = array_sum(array_column($data, 'v')); $C = 2 * M_PI * 78; $off = 0; $segs = ''; $leg = '';
        foreach ($data as $d) {
            if ($d['v'] && $tot) {
                $l = $d['v'] / $tot * $C;
                $segs .= '<circle class="dseg" r="78" cx="100" cy="100" fill="none" stroke="' . $d['c'] . '" stroke-width="28" stroke-dashoffset="' . $f(-$off) . '" style="--C:' . $f($C) . ';--l:' . $f($l - 2) . ';--rest:' . $f($C - $l + 2) . '" transform="rotate(-90 100 100)"><title>' . e($d['l']) . ': ' . $d['v'] . '</title></circle>';
                $off += $l;
            }
            $leg .= '<button type="button"><i style="background:' . $d['c'] . '"></i><span class="n">' . e($d['l']) . '</span><b>' . number_format($d['v']) . '</b><small>' . ($tot ? round($d['v'] / $tot * 100) : 0) . '%</small></button>';
        }
        return '<div class="donut-wrap"><div class="donut"><svg viewBox="0 0 200 200" role="img" aria-label="' . $tot . ' ' . e($label) . '"><circle r="78" cx="100" cy="100" fill="none" stroke="#eceff3" stroke-width="28"/>' . $segs . '</svg><div class="dc"><b>' . $centre . '</b><small>' . e($label) . '</small></div></div><div class="leg">' . $leg . '</div></div>';
    };

    $uName = auth()->user()->name ?? 'Verifier';
    [$spedC, $spedT] = $sev($spedCount);
    [$bopC,  $bopT]  = $sev($bopCount);

    $rings = [
        ['t' => 'Accounts opened',     'v' => $total,      'p' => $pct($total, $total + $pending),         'c' => '#146b45', 'href' => route('sed.verifier.accounts.opened'),        'lead' => true,  's' => 'of ' . number_format($total + $pending) . ' registered'],
        ['t' => 'Data correction',     'v' => $dcApproved, 'p' => $pct($dcApproved, $dcApproved + $dcRejected), 'c' => '#2f6fd0', 'href' => route('sed.verifier.datacorrect'),            'lead' => false, 's' => 'approved vs rejected'],
        ['t' => 'Approved for top-up', 'v' => $approvedAcc, 'p' => $pct($approvedAcc, $total),            'c' => '#f2b705', 'href' => route('sed.verifier.approved.accounts'),       'lead' => false, 's' => 'of accounts opened'],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SPED Verifier Dashboard &mdash; SWD Punjab</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
@verbatim
/* ---------- 1 | tokens ---------- */
:root{
  color-scheme:light;
  --bg:#eef1f5;--surface:#fff;--surface-2:#f6f8fa;--surface-3:#eceff3;--surface-4:#e3e7ec;
  --ink:#0d1b2a;--ink-2:#35475a;--muted:#5f6f80;--faint:#8a98a8;
  --line:#e2e6eb;--line-strong:#7c8898;
  --brand:#146b45;--brand-deep:#0b3d2a;--brand-hover:#0f5536;--brand-soft:#e4f3ea;--brand-ink:#0f5536;--brand-glow:#1f9a62;
  --accent:#f2b705;--accent-hover:#dba500;--accent-soft:#fff4d1;--accent-ink:#7a5200;
  --ok:#0f6a2f;--ok-bg:#dff3e5;--ok-solid:#1e8e3e;
  --warn:#7a4b00;--warn-bg:#fff0d3;--warn-solid:#d98b00;
  --bad:#a32027;--bad-bg:#fde6e6;--bad-solid:#c62f35;
  --info:#17428a;--info-bg:#e2edfc;--info-solid:#2f6fd0;
  --ppp:#7b2a99;--ppp-bg:#f3e3f8;
  --peach:#fff7ea;--peach-2:#fdeedc;--peach-line:#f0dcc0;
  --green:var(--brand-soft);--dg:var(--brand);--teal:var(--accent);--amber:var(--warn-solid);--red:var(--bad-solid);--ok2:var(--ok-solid);
  --focus:#0b57d0;
  --s1:4px;--s2:8px;--s3:12px;--s4:16px;--s5:24px;--s6:32px;--s7:48px;
  --r1:8px;--r2:12px;--r3:18px;--r4:24px;--rp:999px;
  --sh1:0 1px 2px #0d1b2a0a,0 4px 16px #0d1b2a0a;
  --sh2:0 12px 40px #0d1b2a26;
  --sh3:0 24px 64px #0b3d2a33;
  --font:'Inter','Segoe UI Variable Text','Segoe UI',system-ui,-apple-system,Roboto,'Helvetica Neue',Arial,sans-serif;
  --tap:40px;
  --ease:cubic-bezier(.2,.75,.2,1);
}

/* ---------- 2 | base ---------- */
*{box-sizing:border-box}
html{-webkit-text-size-adjust:100%;scroll-padding-top:var(--s5)}
body{margin:0;background:var(--bg);background-image:radial-gradient(1200px 420px at 8% -10%,#d9eee1 0,transparent 60%),radial-gradient(900px 380px at 100% 0,#fff1cf 0,transparent 55%);background-attachment:fixed;color:var(--ink);font:15px/1.5 var(--font);padding:18px;-webkit-font-smoothing:antialiased}
body.loggedout{padding:0;background:#0b3d2a;background-image:radial-gradient(900px 600px at 15% 20%,#1f8a58 0,transparent 60%),radial-gradient(700px 500px at 90% 90%,#f2b70533 0,transparent 55%),linear-gradient(160deg,#0b3d2a,#146b45 70%,#1a7a4f)}
h1,h2,h3,h4{line-height:1.2;margin:0;letter-spacing:-.01em}
button,input,select,textarea{font:inherit;color:inherit}
button{cursor:pointer}
[hidden]{display:none!important}
a{color:var(--info)}
:focus-visible{outline:3px solid var(--focus);outline-offset:2px;border-radius:3px}
.hero :focus-visible,.lb :focus-visible,.loggedout :focus-visible{outline-color:#fff;box-shadow:0 0 0 5px #0b57d0}
[tabindex="-1"]:focus{outline:none}
code{background:var(--surface-3);border-radius:4px;padding:1px 5px}
.hint{font-size:13px;color:var(--muted)}
.empty{padding:var(--s6) var(--s4);text-align:center;color:var(--muted);background:var(--surface);border:1px dashed var(--line-strong);border-radius:var(--r2)}
.sr-only{position:absolute!important;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0}
.skip{position:absolute;left:var(--s4);top:-60px;z-index:100;background:var(--ink);color:#fff;padding:var(--s2) var(--s4);border-radius:var(--r1);text-decoration:none;font-weight:600}
.skip:focus{top:var(--s2)}
.num{font-variant-numeric:tabular-nums;letter-spacing:-.02em}

/* ---------- 3 | primitives ---------- */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:var(--s2);min-height:var(--tap);border:1px solid var(--line-strong);background:var(--surface);color:var(--ink);border-radius:var(--r2);padding:var(--s2) var(--s4);font-weight:600;text-decoration:none;transition:background .15s,border-color .15s,transform .15s,box-shadow .15s}
.btn:hover{background:var(--surface-3)}
.btn:active{transform:translateY(1px)}
.btn.pri{background:linear-gradient(135deg,var(--brand-glow),var(--brand));border-color:transparent;color:#fff;box-shadow:0 6px 16px #146b4540}.btn.pri:hover{background:linear-gradient(135deg,var(--brand),var(--brand-hover))}
.btn.tl2{background:var(--accent);border-color:var(--accent);color:var(--ink)}.btn.tl2:hover{background:var(--accent-hover)}
.btn.tl2.big{padding:var(--s3) var(--s6);font-size:16px}
.btn.dark{background:var(--ink);border-color:var(--ink);color:#fff}.btn.dark:hover{background:#1f3246}
.btn.out{background:var(--accent-soft);border-color:#f2d27a;color:var(--accent-ink)}.btn.out:hover{background:#ffe7b0}
.btn.sm{min-height:32px;padding:var(--s1) var(--s3);font-size:13px;border-radius:var(--r1)}
.btn.big{padding:var(--s3) var(--s5);font-size:16px}
.btn:disabled{opacity:.55;cursor:not-allowed}
label.btn:focus-within{outline:3px solid var(--focus);outline-offset:2px}
.goy{border:0;background:var(--accent);color:#1d1d1d;font-weight:800;border-radius:var(--r2);min-height:var(--tap);padding:var(--s2) var(--s5);box-shadow:0 6px 16px #f2b70555}.goy:hover{background:var(--accent-hover)}

select,input[type=text],input[type=number],input[type=date],input[type=search],input[type=password],textarea{min-height:var(--tap);width:100%;border:1px solid var(--line-strong);border-radius:var(--r1);padding:var(--s2) var(--s3);background:var(--surface);min-width:0;transition:border-color .15s,box-shadow .15s}
select:hover,input:hover,textarea:hover{border-color:var(--ink-2)}
textarea{resize:vertical;min-height:84px}
select:disabled,input:disabled,textarea:disabled{background:var(--surface-3);color:var(--muted);border-color:var(--line)}
input[type=checkbox]{width:20px;height:20px;accent-color:var(--brand);flex:none}
input.bad,select.bad,textarea.bad,[aria-invalid=true]{border-color:var(--bad);box-shadow:inset 0 0 0 1px var(--bad)}
.err{color:var(--bad);font-size:13px;font-weight:600;min-height:20px;margin-top:var(--s1)}
.err:not(:empty)::before{content:'Error: '}
.err[tabindex]:focus{outline:none}

.chips{display:flex;flex-wrap:wrap;gap:var(--s2)}
.chip{min-height:36px;display:inline-flex;align-items:center;gap:6px;border:1px solid #bcd6c5;background:#fff;color:var(--brand-ink);border-radius:var(--rp);padding:var(--s1) var(--s4);font-weight:600;font-size:14px;transition:background .15s,border-color .15s}
.chip:hover{background:var(--brand-soft)}
.chip[aria-pressed=true]{background:var(--brand);border-color:var(--brand);color:#fff}
.chip[aria-pressed=true]::before{content:'';width:8px;height:8px;border-radius:50%;background:var(--accent)}
.chips.l2{background:var(--surface-3);border-radius:var(--rp);padding:var(--s1);width:fit-content;max-width:100%;gap:var(--s1)}
.chips.l2 .chip{border-color:transparent;background:transparent;color:var(--ink-2);font-weight:600}
.chips.l2 .chip:hover{background:#fff}
.chips.l2 .chip[aria-pressed=true]{background:#fff;color:var(--brand-ink);font-weight:700;box-shadow:var(--sh1)}
.chips.l2 .chip[aria-pressed=true]::before{background:var(--brand)}

.cnt{background:var(--surface-3);border-radius:var(--rp);padding:1px var(--s2);font-size:12px;font-weight:700;color:var(--ink-2)}
.cnt.full{background:var(--ok-bg);color:var(--ok)}
.chipx{background:var(--surface);border:1px solid var(--line);border-radius:var(--rp);padding:2px var(--s3);font-size:12px;font-weight:600;color:var(--ink-2);white-space:nowrap}
.stb{display:inline-block;border-radius:var(--rp);padding:3px var(--s3);font-size:12px;font-weight:700;background:var(--surface-3);color:var(--ink-2);white-space:nowrap}
.stb.ok{background:var(--ok-bg);color:var(--ok)}.stb.bad{background:var(--bad-bg);color:var(--bad)}.stb.prog{background:var(--info-bg);color:var(--info)}
.spill{display:block;width:136px;margin:0 auto;background:var(--surface-3);color:var(--ink-2);border-radius:var(--rp);padding:4px var(--s2);font-size:12.5px;font-weight:700;line-height:1.3;text-align:center;overflow-wrap:anywhere}
.spill.ok{background:var(--ok-bg);color:var(--ok)}
.spill.warn{background:var(--info-bg);color:var(--info)}
.spill.bad{background:var(--bad-bg);color:var(--bad)}
.spill.ppp{background:var(--ppp-bg);color:#6b1f86}
.spd{display:block;margin-top:4px;font-size:12px;color:var(--muted);white-space:nowrap;text-align:center}
.rb{display:inline-block;margin-top:3px;background:var(--brand-soft);color:var(--brand-ink);border-radius:var(--rp);padding:1px var(--s2);font-size:12px;font-weight:700}
.vr{font-size:12px;font-weight:700;border-radius:var(--rp);padding:0 var(--s2);background:var(--ok-bg);color:var(--ok);white-space:nowrap}.vr.l{background:var(--bad-bg);color:var(--bad)}
.banner{background:var(--accent-soft);border-left:4px solid var(--accent);color:#3d2900;padding:var(--s3) var(--s4);border-radius:var(--r1);margin-bottom:var(--s4);font-size:14px}

.tw{overflow-x:auto;border:1px solid var(--line);border-radius:var(--r2);background:var(--surface)}
table{border-collapse:collapse;width:100%}
th,td{border:1px solid var(--line);padding:var(--s2) var(--s3);text-align:left}
th{background:var(--surface-2);font-weight:700}

/* ---------- 4 | app shell ---------- */
.shell{max-width:1540px;margin:0 auto;background:var(--surface);border-radius:var(--r4);padding:var(--s4) var(--s6) var(--s7);box-shadow:var(--sh2)}
.topbar{display:flex;justify-content:space-between;align-items:center;gap:var(--s4);flex-wrap:wrap;padding:var(--s3) 0 var(--s4);margin-bottom:var(--s2);border-bottom:1px solid var(--line)}
.brand{display:flex;align-items:center;gap:var(--s3);min-width:0}
.brand h1{font-size:19px;font-weight:800;letter-spacing:-.02em}
.brand small{display:block;color:var(--muted);font-size:12.5px;font-weight:500}
.seal{width:auto;min-width:50px;padding:0 11px;height:46px;border-radius:14px;font-size:12.5px;letter-spacing:.04em;background:linear-gradient(140deg,var(--brand-glow),var(--brand-deep));color:#fff;display:grid;place-items:center;font-weight:900;letter-spacing:.5px;flex:none;box-shadow:0 8px 18px #146b4540,inset 0 0 0 2px #ffffff33}
.topbar .sync{font-size:12.5px;color:var(--muted);flex:1;text-align:right;min-width:220px;display:flex;justify-content:flex-end;align-items:center;gap:8px}
.topbar .sync::before{content:'';width:8px;height:8px;border-radius:50%;background:var(--ok-solid);box-shadow:0 0 0 4px #1e8e3e22;animation:pulse 2.4s infinite}
.umenu{position:relative}
.ubtn{display:flex;align-items:center;gap:var(--s3);min-height:var(--tap);border:1px solid var(--line);background:var(--surface);border-radius:var(--rp);padding:var(--s1) var(--s3) var(--s1) var(--s1);box-shadow:var(--sh1)}
.ubtn:hover{background:var(--surface-2)}
.av{width:36px;height:36px;border-radius:50%;background:linear-gradient(140deg,var(--brand-glow),var(--brand-deep));color:#fff;display:grid;place-items:center;font-weight:700;font-size:14px;flex:none}
.av.big{width:46px;height:46px;font-size:16px}
.ubtn .un{display:flex;flex-direction:column;text-align:left;line-height:1.2}.ubtn .un b{font-size:14px}.ubtn .un small{font-size:12px;color:var(--muted)}
.ubtn .car{color:var(--muted)}
.upop{position:absolute;right:0;top:calc(100% + var(--s2));width:288px;background:var(--surface);border:1px solid var(--line);border-radius:var(--r3);box-shadow:var(--sh2);z-index:25;padding:var(--s2)}
.uph{display:flex;gap:var(--s3);align-items:center;padding:var(--s3);border-bottom:1px solid var(--line);margin-bottom:var(--s1)}
.uph small{display:block;color:var(--muted);font-size:12px;word-break:break-all}.uph b{display:block}
.upop button{display:flex;gap:var(--s2);align-items:center;width:100%;min-height:var(--tap);text-align:left;border:0;background:transparent;padding:var(--s2) var(--s3);border-radius:var(--r1);font-size:14px}
.upop button:hover,.upop button:focus-visible{background:var(--surface-3)}.upop button.danger{color:var(--bad)}
.upop hr{border:0;border-top:1px solid var(--line);margin:var(--s1) 0}

.pagehead{display:flex;flex-wrap:wrap;align-items:center;gap:var(--s3) var(--s5);margin:var(--s4) 0 var(--s4)}
.pagehead .ph-l{flex:1;min-width:260px}
.pagehead .eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:11.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-ink);margin-bottom:6px}
.pagehead .eyebrow::before{content:'';width:18px;height:3px;border-radius:2px;background:var(--accent)}
.pagehead h2{font-size:30px;font-weight:800;letter-spacing:-.03em;line-height:1.1}
.pagehead .hint{display:block;margin-top:6px}
.toolrow{display:flex;gap:var(--s3);align-items:center;flex-wrap:wrap;margin-bottom:var(--s3)}

/* segmented program selector */
.segbar{display:inline-flex;gap:4px;background:var(--surface-3);border-radius:var(--r3);padding:5px;position:relative;max-width:100%;overflow-x:auto}
.seg{display:flex;align-items:center;gap:10px;border:0;background:transparent;border-radius:14px;padding:8px 16px 8px 10px;min-height:52px;color:var(--ink-2);font-weight:700;text-align:left;transition:background .25s var(--ease),color .25s,box-shadow .25s;white-space:nowrap}
.seg .sg-ic{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;background:#fff;color:var(--brand);flex:none;transition:background .25s,color .25s}
.seg .sg-ic svg{width:19px;height:19px}
.seg .sg-t{display:flex;flex-direction:column;line-height:1.15}
.seg .sg-t b{font-size:15px}.seg .sg-t small{display:none;font-size:11.5px;font-weight:600;color:var(--muted)}
@media(min-width:1500px){.seg .sg-t small{display:block}}
.seg .sg-n{margin-left:6px;font-size:12px;font-weight:800;background:#fff;color:var(--ink-2);border-radius:var(--rp);padding:2px 9px}
.seg:hover{background:#fff}
.seg[aria-pressed=true]{background:linear-gradient(135deg,var(--brand-glow),var(--brand-deep));color:#fff;box-shadow:0 8px 20px #146b4545}
.seg[aria-pressed=true] .sg-ic{background:#ffffff22;color:#fff}
.seg[aria-pressed=true] .sg-t small{color:#d9efe3}
.seg[aria-pressed=true] .sg-n{background:var(--accent);color:var(--ink)}
@media(max-width:760px){.segbar{display:flex;flex-wrap:wrap;width:100%;overflow:visible}.seg{flex:1 1 30%;justify-content:center;padding:8px 10px;min-height:46px}.seg .sg-ic{width:28px;height:28px}.seg .sg-ic svg{width:16px;height:16px}}

.grid{display:grid;gap:var(--s3)}
.g4{grid-template-columns:repeat(4,1fr)}
@media(max-width:1000px){.g4{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.g4{grid-template-columns:1fr}body{padding:6px}.shell{padding:var(--s3);border-radius:var(--r3)}.pagehead h2{font-size:24px}}

.totop{position:fixed;right:var(--s5);bottom:var(--s5);width:48px;height:48px;border-radius:50%;border:0;background:var(--brand);color:#fff;font-size:22px;line-height:1;box-shadow:var(--sh2);z-index:15;display:grid;place-items:center}
.totop:hover{background:var(--brand-hover)}
#toast{position:fixed;bottom:var(--s5);left:50%;transform:translateX(-50%);background:var(--ink);color:#fff;padding:var(--s3) var(--s5);border-radius:var(--r2);z-index:60;box-shadow:var(--sh2);max-width:min(560px,92vw)}

@media(max-width:560px){.topbar .sync{text-align:left;flex-basis:100%;order:3;justify-content:flex-start}.pagehead .btn{width:100%}}

/* ---------- 5 | dashboard infographics ---------- */
.dash{display:grid;gap:var(--s4);margin:var(--s2) 0 var(--s5)}
.dash .card{background:var(--surface);border:1px solid var(--line);border-radius:var(--r3);padding:var(--s5);box-shadow:var(--sh1);position:relative;min-width:0;max-width:none}
.dash .card.soft{background:linear-gradient(180deg,#f8fbf9,#fff)}
.ch{display:flex;align-items:flex-start;justify-content:space-between;gap:var(--s3);flex-wrap:wrap;margin-bottom:var(--s4)}
.ch h3{font-size:16px;font-weight:800;letter-spacing:-.01em}
.ch .sub{display:block;font-size:12.5px;color:var(--muted);font-weight:500;margin-top:2px}
.ch .tag{font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--brand-ink);background:var(--brand-soft);border-radius:var(--rp);padding:3px 10px}
.row2{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:var(--s4)}
.row3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:var(--s4)}
.row4{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:var(--s4)}
@media(max-width:1100px){.row2,.row3{grid-template-columns:1fr}.row4{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.row4{grid-template-columns:1fr}}

/* hero card */
.hero-card{position:relative;display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:var(--s5);align-items:center;overflow:hidden;background:#fff;border:1px solid var(--line);border-radius:var(--r4);padding:var(--s5) var(--s6);box-shadow:var(--sh1)}
.hero-card::before{content:'';position:absolute;inset:0;background:radial-gradient(700px 300px at 0 0,#e4f3ea 0,transparent 60%),radial-gradient(500px 260px at 100% 100%,#fff4d1 0,transparent 60%);pointer-events:none}
.hero-card>*{position:relative}
@media(max-width:1000px){.hero-card{grid-template-columns:1fr}}
.hero-k .eb{font-size:11.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-ink)}
.hero-k .big{display:block;font-size:72px;font-weight:900;letter-spacing:-.05em;line-height:1;margin:6px 0 2px;color:var(--ink);font-variant-numeric:tabular-nums}
.hero-k .big small{font-size:22px;font-weight:700;letter-spacing:-.02em;color:var(--muted);margin-left:6px}
.hero-k .lead{font-size:15px;color:var(--ink-2);max-width:46ch}
.hero-k .split{display:flex;gap:var(--s4);margin-top:var(--s4);flex-wrap:wrap}
.kv2{display:flex;flex-direction:column;gap:2px;padding:10px 14px;border-radius:var(--r2);background:#ffffffcc;border:1px solid var(--line);min-width:120px}
.kv2 b{font-size:20px;font-weight:800;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
.kv2 small{font-size:12px;color:var(--muted);font-weight:600}
.kv2 i{display:block;height:4px;border-radius:2px;margin-top:6px;background:var(--surface-3);overflow:hidden}
.kv2 i b{display:block;height:100%;width:0;background:var(--c,var(--brand));font-size:0;transition:width 1.8s var(--ease)}
.go .kv2 i b{width:var(--w)}
.hero-sub{margin-top:var(--s4)}

/* donut + legend */
.donut-wrap{display:flex;align-items:center;gap:var(--s5);flex-wrap:wrap;justify-content:center}
.donut{position:relative;width:200px;height:200px;flex:none}
.donut svg{width:100%;height:100%;display:block}
.donut .dseg{transition:stroke-dasharray 2s var(--ease),opacity .2s;stroke-dasharray:0 var(--C)}
.go .donut .dseg{stroke-dasharray:var(--l) var(--rest)}
.donut .dseg:hover{opacity:.8}
.donut .dc{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;pointer-events:none}
.donut .dc b{display:block;font-size:34px;font-weight:900;letter-spacing:-.04em;line-height:1;font-variant-numeric:tabular-nums}
.donut .dc small{font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
.leg{display:grid;gap:6px;min-width:190px;flex:1}
.leg button{display:flex;align-items:center;gap:10px;border:1px solid transparent;background:transparent;padding:7px 10px;border-radius:var(--r2);text-align:left;font-weight:600;color:var(--ink-2);transition:background .15s}
.leg button:hover{background:var(--surface-2)}
.leg button[aria-pressed=true]{background:var(--surface-3);border-color:var(--line);color:var(--ink)}
.leg i{width:12px;height:12px;border-radius:4px;flex:none}
.leg .n{flex:1}.leg b{font-variant-numeric:tabular-nums}.leg small{color:var(--muted);font-weight:600;min-width:38px;text-align:right}

/* generic animated bar */
.bar{height:10px;background:var(--surface-3);border-radius:5px;overflow:hidden;display:flex}
.bar i{display:block;height:100%;width:0;background:var(--c,var(--brand));transition:width 1.8s var(--ease)}
.bar i+i{box-shadow:-1px 0 0 #fff}
.go .bar i{width:var(--w)}
.bar.tall{height:28px;border-radius:8px}
.bar.tall i{display:grid;place-items:center;color:#fff;font-size:12px;font-weight:800;overflow:hidden;white-space:nowrap}

/* cascade / waterfall (ADP) */
.cascade{display:grid;gap:10px}
.cas{display:grid;grid-template-columns:190px minmax(0,1fr) 150px;gap:var(--s3);align-items:center;--i:0}
.cas .lbl{display:flex;align-items:center;gap:10px;font-weight:700;font-size:13.5px}
.cas .lbl .st{width:26px;height:26px;border-radius:8px;display:grid;place-items:center;font-size:12px;font-weight:800;color:#fff;background:var(--c);flex:none}
.cas .lbl small{display:block;font-weight:500;color:var(--muted);font-size:11.5px}
.cas .trk{position:relative;height:30px;background:var(--surface-2);border-radius:8px;overflow:hidden}
.cas .trk b{position:absolute;left:0;top:0;bottom:0;width:0;border-radius:8px;background:linear-gradient(90deg,var(--c),color-mix(in srgb,var(--c) 70%,#fff));transition:width 2s var(--ease);transition-delay:calc(var(--i)*160ms)}
.cas .trk b::after{content:'';position:absolute;right:0;top:0;bottom:0;width:0;background:#0d1b2a2e}
.go .cas .trk b{width:var(--w)}
.cas .trk b i{position:absolute;left:0;top:0;bottom:0;background:#ffffff55;width:var(--fx,0%)}
.cas .trk .drop{position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:11.5px;font-weight:700;color:var(--muted)}
.cas .val{text-align:right}
.cas .val b{display:block;font-size:17px;font-weight:800;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
.cas .val small{display:block;font-size:11.5px;color:var(--muted);font-weight:600;white-space:nowrap}
.cas .val .dp{display:inline-block;margin:2px 0 3px;font-size:11px;font-weight:800;color:var(--c);background:color-mix(in srgb,var(--c) 12%,#fff);border-radius:var(--rp);padding:1px 8px}
@media(max-width:700px){.cas{grid-template-columns:1fr;gap:4px}.cas .val{text-align:left}}
.flow-foot{display:flex;gap:var(--s4);flex-wrap:wrap;margin-top:var(--s4);padding-top:var(--s3);border-top:1px dashed var(--line);font-size:12.5px;color:var(--muted)}
.flow-foot i{display:inline-block;width:12px;height:12px;border-radius:3px;vertical-align:-2px;margin-right:6px}

/* gauge */
.gauge{display:flex;flex-direction:column;align-items:center;gap:4px}
.gauge svg{width:100%;max-width:260px;height:auto;display:block;overflow:visible}
.gauge .arc{stroke-dashoffset:var(--C);transition:stroke-dashoffset 2.2s var(--ease)}
.go .gauge .arc{stroke-dashoffset:var(--o)}
.gauge .gv{font-size:40px;font-weight:900;letter-spacing:-.04em;line-height:1;margin-top:-54px;font-variant-numeric:tabular-nums}
.gauge .gl{font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.gauge .gf{display:flex;justify-content:space-between;width:100%;max-width:260px;font-size:12px;color:var(--muted);font-weight:600;margin-top:6px}

/* stage steps (milestone distribution) */
.steps{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:8px;align-items:end;height:190px}
.step{display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:6px;--i:0}
.step .col{width:100%;max-width:46px;flex:1;display:flex;align-items:flex-end;border-radius:10px;background:var(--surface-2);overflow:hidden}
.step .col b{display:block;width:100%;height:0;border-radius:10px;background:var(--c);transition:height 1.8s var(--ease);transition-delay:calc(var(--i)*130ms)}
.go .step .col b{height:var(--h)}
.step .sv{font-size:16px;font-weight:800;font-variant-numeric:tabular-nums;line-height:1}
.step .sn{font-size:10.5px;font-weight:700;color:var(--muted);text-align:center;line-height:1.2;height:28px;overflow:hidden}
.step .dot{width:22px;height:22px;border-radius:50%;background:var(--c);color:#fff;font-size:11px;font-weight:800;display:grid;place-items:center}
@media(max-width:560px){.steps{height:150px}.step .sn{font-size:9px}}

/* health tiles */
.health{display:grid;grid-template-columns:repeat(2,1fr);gap:var(--s3)}
.ht{border-radius:var(--r2);padding:14px 16px;background:var(--surface-2);border:1px solid var(--line);display:flex;flex-direction:column;gap:4px;position:relative;overflow:hidden}
.ht::before{content:'';position:absolute;left:0;top:0;bottom:0;width:5px;background:var(--c)}
.ht b{font-size:28px;font-weight:900;letter-spacing:-.04em;line-height:1;font-variant-numeric:tabular-nums}
.ht small{font-size:12.5px;font-weight:700;color:var(--ink-2)}
.ht .pc{font-size:12px;color:var(--muted);font-weight:600}

/* department chart (ranked horizontal) */
.rank{display:grid;gap:7px;max-height:520px;overflow:auto;padding-right:4px}
.rk{display:grid;grid-template-columns:190px minmax(0,1fr) 70px;gap:12px;align-items:center;font-size:13px;--i:0}
.rk .nm{font-weight:600;color:var(--ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.rk .bar{height:16px;border-radius:6px}
.rk .bar i{transition-delay:calc(var(--i)*50ms)}
.rk .v{font-weight:800;text-align:right;font-variant-numeric:tabular-nums}
@media(max-width:700px){.rk{grid-template-columns:120px 1fr 60px}}
.toggle{display:inline-flex;background:var(--surface-3);border-radius:var(--rp);padding:3px}
.toggle button{min-height:30px;border:0;background:transparent;padding:var(--s1) var(--s3);font-size:12.5px;font-weight:700;color:var(--ink-2);border-radius:var(--rp)}
.toggle button[aria-pressed=true]{background:#fff;color:var(--brand-ink);box-shadow:var(--sh1)}
.leg2{display:flex;gap:var(--s4);justify-content:flex-start;flex-wrap:wrap;font-size:12.5px;margin-top:var(--s3);color:var(--ink-2);font-weight:600}
.leg2 i{display:inline-block;width:12px;height:12px;border-radius:3px;margin-right:6px;vertical-align:-1px}
details.datatbl{margin-top:var(--s3)}details.datatbl>summary{cursor:pointer;font-weight:700;font-size:13px;min-height:32px;display:flex;align-items:center;color:var(--info)}
details.datatbl table{font-size:13px}

/* lollipop (Non-ADP) */
.lolli{display:grid;gap:9px;max-height:520px;overflow:auto;padding-right:4px}
.lp{display:grid;grid-template-columns:190px minmax(0,1fr) 54px;gap:12px;align-items:center;font-size:13px;--i:0}
.lp .nm{font-weight:600;color:var(--ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.lp .ln{position:relative;height:22px}
.lp .ln::before{content:'';position:absolute;left:0;right:0;top:50%;height:2px;background:var(--surface-3)}
.lp .ln i{position:absolute;left:0;top:50%;height:4px;margin-top:-2px;width:0;background:var(--c);border-radius:2px;transition:width 1.8s var(--ease);transition-delay:calc(var(--i)*60ms)}
.lp .ln b{position:absolute;top:50%;left:0;width:22px;height:22px;margin:-11px 0 0 -11px;border-radius:50%;background:#fff;border:4px solid var(--c);transition:left 1.8s var(--ease);transition-delay:calc(var(--i)*60ms);box-shadow:0 2px 6px #0d1b2a22}
.go .lp .ln i{width:var(--w)}.go .lp .ln b{left:var(--w)}
.lp .v{font-weight:800;text-align:right;font-variant-numeric:tabular-nums}
@media(max-width:700px){.lp{grid-template-columns:120px 1fr 44px}}

/* ring gallery (Non-ADP heads) */
.rings{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:var(--s4)}
.rings .rg.lead{grid-column:span 2}
@media(max-width:560px){.rings .rg.lead{grid-column:span 1}}
@media(max-width:1100px){.rings{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.rings{grid-template-columns:1fr}}
.rg{background:var(--surface);border:1px solid var(--line);border-radius:var(--r3);padding:var(--s4);box-shadow:var(--sh1);display:flex;gap:var(--s3);align-items:center;--i:0}
.rg.lead{background:linear-gradient(135deg,var(--brand-glow),var(--brand-deep));color:#fff;border-color:transparent}
.rg .ring{position:relative;width:92px;height:92px;flex:none}
.rg .ring svg{width:100%;height:100%;display:block}
.rg .ring .arc{stroke-dashoffset:var(--C);transition:stroke-dashoffset 2s var(--ease);transition-delay:calc(var(--i)*150ms)}
.go .rg .ring .arc{stroke-dashoffset:var(--o)}
.rg .ring .rc{position:absolute;inset:0;display:grid;place-items:center;font-size:15px;font-weight:900;letter-spacing:-.03em;font-variant-numeric:tabular-nums}
.rg .rt{min-width:0;flex:1}
.rg .rt small{display:block;font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em}
.rg.lead .rt small{color:#d9efe3}
.rg .rt b{display:block;font-size:24px;font-weight:900;letter-spacing:-.03em;line-height:1.1;margin:4px 0;font-variant-numeric:tabular-nums}
.rg .lf2{display:flex;flex-wrap:wrap;gap:4px 10px;font-size:11.5px;color:var(--muted);font-weight:600}.rg .lf2 span{white-space:nowrap}
.rg.lead .lf2{color:#d9efe3}
.rg .lf2 i{display:inline-block;width:8px;height:8px;border-radius:2px;margin-right:4px}
.rg .mini{height:5px;border-radius:3px;background:var(--surface-3);overflow:hidden;display:flex;margin-top:6px}
.rg.lead .mini{background:#ffffff33}
.rg .mini i{display:block;height:100%;width:0;transition:width 1.8s var(--ease)}
.go .rg .mini i{width:var(--w)}

/* allocation strip (Non-ADP) */
.strip{display:grid;gap:10px}
.strip .bar.tall{height:40px;border-radius:12px}
.strip .bar.tall i{font-size:13px}
.strip-leg{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
@media(max-width:800px){.strip-leg{grid-template-columns:1fr 1fr}}
.sl{display:flex;flex-direction:column;gap:2px;padding:10px 12px;border-radius:var(--r2);background:var(--surface-2);border-left:4px solid var(--c)}
.sl b{font-size:18px;font-weight:800;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
.sl small{font-size:12px;color:var(--muted);font-weight:600}
.sl em{font-style:normal;font-size:12px;font-weight:800;color:var(--c)}

/* pills meter (New vs On Going) */
.meters{display:grid;gap:12px}
.mt2{display:grid;grid-template-columns:110px minmax(0,1fr) 60px;gap:12px;align-items:center;font-size:13.5px;font-weight:700}
.mt2 .bar{height:22px;border-radius:11px}
.mt2 .v{text-align:right;font-variant-numeric:tabular-nums;font-weight:800}

/* SDCU pulse */
.pulse-wrap{display:grid;grid-template-columns:260px minmax(0,1fr);gap:var(--s5);align-items:center}
@media(max-width:900px){.pulse-wrap{grid-template-columns:1fr;justify-items:center}}
.pulse{position:relative;width:260px;height:260px}
.pulse svg{width:100%;height:100%;display:block}
.pulse .arc{stroke-dashoffset:var(--C);transition:stroke-dashoffset 2.4s var(--ease);transition-delay:calc(var(--i)*220ms)}
.go .pulse .arc{stroke-dashoffset:var(--o)}
.pulse .pc{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;pointer-events:none}
.pulse .pc b{display:block;font-size:38px;font-weight:900;letter-spacing:-.04em;line-height:1;font-variant-numeric:tabular-nums}
.pulse .pc small{font-size:10.5px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.ptiles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--s3)}
@media(max-width:560px){.ptiles{grid-template-columns:1fr}}
.pt{border-radius:var(--r3);padding:16px 18px;background:var(--surface);border:1px solid var(--line);display:flex;gap:14px;align-items:flex-start;box-shadow:var(--sh1);--i:0}
.pt.main{background:linear-gradient(135deg,var(--brand-glow),var(--brand-deep));color:#fff;border-color:transparent;grid-column:span 2}
@media(max-width:560px){.pt.main{grid-column:span 1}}
.pt .pi{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:color-mix(in srgb,var(--c) 14%,#fff);color:var(--c);flex:none}
.pt.main .pi{background:#ffffff22;color:#fff}
.pt .pi svg{width:22px;height:22px}
.pt .pb2{flex:1;min-width:0}
.pt .pb2 small{display:block;font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.pt.main .pb2 small{color:#d9efe3}
.pt .pb2 b{display:block;font-size:34px;font-weight:900;letter-spacing:-.04em;line-height:1.05;margin:4px 0;font-variant-numeric:tabular-nums}
.pt.main .pb2 b{font-size:48px}
.pt .pb2 .d{font-size:12.5px;color:var(--muted);font-weight:600}
.pt.main .pb2 .d{color:#e4f3ea}
.pt .bar{margin-top:8px;height:6px}
.pt.main .bar{background:#ffffff33}

/* small multiples (SDCU stages) */
.smx{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:var(--s3)}
@media(max-width:1100px){.smx{grid-template-columns:repeat(3,1fr)}}
@media(max-width:560px){.smx{grid-template-columns:repeat(2,1fr)}}
.sm{display:flex;flex-direction:column;align-items:center;gap:6px;padding:12px 8px;border-radius:var(--r2);background:var(--surface-2);border:1px solid var(--line);--i:0}
.sm .ring{position:relative;width:84px;height:84px}
.sm .ring svg{width:100%;height:100%;display:block}
.sm .ring .arc{stroke-dashoffset:var(--C);transition:stroke-dashoffset 2s var(--ease);transition-delay:calc(var(--i)*160ms)}
.go .sm .ring .arc{stroke-dashoffset:var(--o)}
.sm .ring .rc{position:absolute;inset:0;display:grid;place-items:center;font-size:14px;font-weight:900;letter-spacing:-.03em;font-variant-numeric:tabular-nums}
.sm .n{font-size:12px;font-weight:700;text-align:center;line-height:1.2;color:var(--ink-2)}
.sm .s{font-size:11.5px;color:var(--muted);font-weight:600}

/* heat strip (SDCU months) */
.heat{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:6px}
.hm{display:flex;flex-direction:column;align-items:center;gap:6px;--i:0}
.hm .cell{width:100%;aspect-ratio:1/1;max-height:64px;border-radius:10px;background:var(--surface-3);display:grid;place-items:center;font-weight:800;font-size:13px;color:var(--ink);transform:scale(.6);opacity:0;transition:transform 1.1s var(--ease),opacity 1.1s;transition-delay:calc(var(--i)*80ms);font-variant-numeric:tabular-nums}
.go .hm .cell{transform:scale(1);opacity:1}
.hm .cell.l1{background:#e4f3ea}.hm .cell.l2{background:#b9e1c9}.hm .cell.l3{background:#7cc79b;color:#0b3d2a}.hm .cell.l4{background:#2e9e63;color:#fff}.hm .cell.l5{background:#0f5536;color:#fff}
.hm .cell.now{box-shadow:0 0 0 3px var(--accent)}
.hm small{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.04em}
@media(max-width:700px){.heat{grid-template-columns:repeat(6,1fr)}}
.hm small{white-space:nowrap}
.heat-leg{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--muted);font-weight:600;margin-top:var(--s3)}
.heat-leg i{width:16px;height:12px;border-radius:3px;display:inline-block}

/* ---------- 10 | motion ---------- */
@keyframes rise{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 #1e8e3e55}60%{box-shadow:0 0 0 7px #1e8e3e00}}
.dash.anim>*{animation:rise 1s var(--ease) both}
.dash.anim>*:nth-child(1){animation-delay:0ms}.dash.anim>*:nth-child(2){animation-delay:160ms}.dash.anim>*:nth-child(3){animation-delay:320ms}.dash.anim>*:nth-child(4){animation-delay:480ms}.dash.anim>*:nth-child(5){animation-delay:640ms}
.dash.still *,.dash.still *::before,.dash.still *::after{transition:none!important;animation:none!important}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
@media(forced-colors:active){.btn,.chip,.ubtn,.card,.cx,.dept,.scheme,.tile,.seg,.rg,.pt{border:1px solid CanvasText}.chip[aria-pressed=true],.toggle button[aria-pressed=true],.seg[aria-pressed=true]{outline:2px solid Highlight}}

.khero{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.5fr);border-radius:var(--r4);overflow:hidden;margin:var(--s3) 0 var(--s5);min-height:440px;box-shadow:var(--sh3);background:#0b3d2a}
.kh-brand{position:relative;padding:34px 34px 26px;color:#fff;background:linear-gradient(160deg,#0b3d2a,#146b45 70%,#1f9a62);display:flex;flex-direction:column;gap:14px;overflow:hidden}
.kh-brand::after{content:'';position:absolute;right:-130px;top:-130px;width:330px;height:330px;border-radius:50%;border:46px solid #f2b70522;pointer-events:none}
.kh-brand>*{position:relative}
.kh-eb{font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:#f6d36a;font-weight:800;display:inline-flex;align-items:center;gap:8px}.kh-eb::before{content:'';width:18px;height:3px;background:#f2b705;border-radius:2px}
.kh-title{font-size:34px;font-weight:900;letter-spacing:-.03em;line-height:1.05;max-width:15ch}
.kh-lead{margin:0;color:#d9efe3;font-size:14px;max-width:44ch;line-height:1.5}
.kh-feed{margin-top:auto;display:grid;gap:8px}
.kh-feed .fh{font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#f6d36a;font-weight:800;display:flex;align-items:center;gap:8px;margin-bottom:2px}
.kh-feed .fh i{width:8px;height:8px;border-radius:50%;background:#ff5a5a;box-shadow:0 0 0 4px #ff5a5a33;animation:pulse 2s infinite}
.kf{display:grid;grid-template-columns:56px minmax(0,1fr);gap:12px;align-items:center;border:1px solid #ffffff22;background:#ffffff10;border-radius:12px;padding:8px 10px;color:#fff;text-align:left;cursor:pointer;transition:background .2s,border-color .2s,transform .2s;font:inherit}
.kf:hover{background:#ffffff1c;transform:translateX(2px)}
.kf[aria-pressed=true]{background:#ffffff22;border-color:#f2b705}
.kf img{width:56px;height:42px;object-fit:cover;border-radius:8px;display:block}
.kf b{display:block;font-size:13px;font-weight:800;line-height:1.2}.kf small{font-size:11.5px;color:#d9efe3;font-weight:600}
.kh-slider{position:relative;overflow:hidden;background:#06281b;min-height:440px}
.ks{position:absolute;inset:0;opacity:0;transition:opacity 1.2s ease;pointer-events:none}
.ks.on{opacity:1;pointer-events:auto}
.ks img{width:100%;height:100%;object-fit:cover;display:block;transform:scale(1.02);transition:transform 10s linear}
.ks.on img{transform:scale(1.1)}
.ks .kc{position:absolute;left:0;right:0;bottom:0;padding:40px 40px 44px;background:linear-gradient(transparent,#06281be0 62%);color:#fff}
.ks .ktag{display:inline-flex;align-items:center;gap:8px;background:#f2b705;color:#0b1b2a;font-size:11px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;border-radius:var(--rp);padding:5px 12px;margin-bottom:14px}
.ks h3{font-size:34px;font-weight:900;letter-spacing:-.03em;line-height:1.08;max-width:22ch;text-shadow:0 2px 12px #0006}
.ks p{margin:10px 0 0;color:#e4f3ea;font-size:14.5px;max-width:62ch;line-height:1.5}
.kh-ctl{position:absolute;right:24px;top:22px;display:flex;gap:8px;z-index:2}
.kh-ctl button{width:42px;height:42px;border-radius:50%;border:1px solid #ffffff66;background:#0b1b2a66;backdrop-filter:blur(6px);color:#fff;font-size:24px;line-height:1;display:grid;place-items:center;padding:0;transition:background .15s}
.kh-ctl button:hover{background:#ffffff33}
.kh-prog{position:absolute;left:0;right:0;bottom:0;height:4px;background:#ffffff22;z-index:2}
.kh-prog i{display:block;height:100%;width:0;background:#f2b705}
.kh-prog.run i{animation:kprog 6.5s linear forwards}
.kh-slider:hover .kh-prog i{animation-play-state:paused}
@keyframes kprog{to{width:100%}}
@media(max-width:1000px){.khero{grid-template-columns:1fr}.kh-slider{min-height:340px}.kh-title{font-size:28px}.ks h3{font-size:22px}.ks .kc{padding:24px 22px 30px}}
/* ===== DEO dashboard additions (same design system) ===== */
a.ht,a.rk,a.kv2,a.kb{text-decoration:none;color:inherit}
a.ht:hover{background:var(--surface-3)}
a.rk:hover .nm{color:var(--brand-ink)}
.rk .nm,.lnk{font-weight:700}
.lnk{color:inherit;text-decoration:underline;text-decoration-color:var(--accent);text-underline-offset:3px}
.kh-board{position:relative;padding:34px 38px;color:#fff;display:flex;flex-direction:column;justify-content:center;gap:20px;background:radial-gradient(700px 360px at 90% 0,#1f9a6240 0,transparent 60%),radial-gradient(500px 300px at 0 100%,#f2b70526 0,transparent 60%),#06281b}
.kh-board .kb-eb{font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:#f6d36a;font-weight:800;display:inline-flex;align-items:center;gap:8px}
.kh-board .kb-eb::before{content:'';width:18px;height:3px;background:#f2b705;border-radius:2px}
.kh-board .kb-big{display:block;font-size:84px;font-weight:900;letter-spacing:-.05em;line-height:1;font-variant-numeric:tabular-nums}
.kh-board .kb-big small{font-size:20px;font-weight:700;letter-spacing:-.01em;color:#d9efe3;margin-left:8px}
.kb-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.kb{display:block;border:1px solid #ffffff22;background:#ffffff10;border-radius:14px;padding:14px 16px;color:#fff;transition:background .2s,transform .2s}
a.kb:hover{background:#ffffff1c;transform:translateY(-2px)}
.kb small{display:block;font-size:11.5px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#d9efe3}
.kb b{display:block;font-size:30px;font-weight:900;letter-spacing:-.04em;line-height:1.1;margin-top:4px;font-variant-numeric:tabular-nums}
.kb i{display:block;height:4px;border-radius:2px;margin-top:8px;background:#ffffff26;overflow:hidden}
.kb i s{display:block;height:100%;background:#f2b705;width:0;transition:width 1.8s var(--ease)}
.go-hero .kb i s{width:var(--w)}
@media(max-width:560px){.kh-board{padding:24px 20px}.kh-board .kb-big{font-size:60px}.kb-grid{grid-template-columns:1fr}}
.ld{display:flex;flex-direction:column;align-items:center;gap:12px;padding:var(--s7) 0;color:var(--muted);font-weight:700}
.ld i{width:38px;height:38px;border-radius:50%;border:4px solid var(--brand-soft);border-top-color:var(--brand);animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.errcard{padding:var(--s5);border-radius:var(--r3);border:1px solid #f1b9bb;background:var(--bad-bg);color:var(--bad);font-weight:700}
.sect{margin-top:var(--s6)}
.tr2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--s4)}
@media(max-width:1000px){.tr2{grid-template-columns:1fr}}
.health.h4{grid-template-columns:repeat(2,1fr)}
.health.h3{grid-template-columns:repeat(3,minmax(0,1fr))}
@media(max-width:700px){.health.h3{grid-template-columns:1fr}}
.cmeta{display:flex;gap:var(--s3);flex-wrap:wrap;margin-top:var(--s4)}
.logout{margin:0}
.ubtn .un b{max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dash.anim>*{animation-delay:calc(var(--n,0)*120ms)}

/* ===== SPED verifier additions ===== */
.health.h2{grid-template-columns:repeat(2,minmax(0,1fr))}
@media(max-width:700px){.health.h2{grid-template-columns:1fr}}
.lks{display:grid;gap:10px}
a.lk{display:grid;grid-template-columns:42px minmax(0,1fr) 28px;gap:14px;align-items:center;padding:13px 16px;border:1px solid var(--line);border-radius:var(--r2);background:var(--surface);text-decoration:none;color:inherit;transition:border-color .2s,background .2s,transform .2s,box-shadow .2s}
a.lk:hover{border-color:var(--brand);background:var(--brand-soft);transform:translateX(4px);box-shadow:var(--sh1)}
a.lk .li{width:42px;height:42px;border-radius:12px;background:var(--brand-soft);color:var(--brand);display:grid;place-items:center}
a.lk .li svg{width:20px;height:20px}
a.lk b{display:block;font-size:14.5px;font-weight:800;letter-spacing:-.01em}
a.lk small{display:block;color:var(--muted);font-size:12.5px;margin-top:2px;line-height:1.4}
a.lk .ar{width:28px;height:28px;border-radius:50%;border:1px solid var(--line);display:grid;place-items:center;color:var(--muted);transition:all .2s}
a.lk:hover .ar{background:var(--brand);border-color:var(--brand);color:#fff}
a.lk .ar svg{width:13px;height:13px}
a.lk.gold .li{background:var(--accent-soft);color:var(--accent-ink)}
a.lk.blue .li{background:var(--info-bg);color:var(--info)}
a.lk.red .li{background:var(--bad-bg);color:var(--bad)}
.cta{display:grid;grid-template-columns:56px minmax(0,1fr) auto;gap:18px;align-items:center;padding:22px 26px;border-radius:var(--r3);background:linear-gradient(135deg,var(--brand-deep),var(--brand));color:#fff;text-decoration:none;box-shadow:var(--sh2);transition:transform .25s var(--ease),box-shadow .25s}
.cta:hover{transform:translateY(-3px);box-shadow:var(--sh3)}
.cta .ci{width:56px;height:56px;border-radius:16px;background:#ffffff1f;border:1px solid #ffffff33;display:grid;place-items:center}
.cta .ci svg{width:26px;height:26px}
.cta b{display:block;font-size:19px;font-weight:900;letter-spacing:-.02em}
.cta small{display:block;color:#d9efe3;font-size:13.5px;margin-top:3px}
.cta .go-btn{background:var(--accent);color:#3a2800;font-weight:900;border-radius:var(--rp);padding:11px 20px;font-size:13.5px;white-space:nowrap}
@media(max-width:700px){.cta{grid-template-columns:48px 1fr}.cta .go-btn{grid-column:1/-1;text-align:center}}
.toasts{position:fixed;top:84px;right:20px;z-index:9999;display:grid;gap:10px;max-width:min(420px,calc(100vw - 40px))}
.toast{display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:var(--r2);color:#fff;font-weight:700;font-size:14px;box-shadow:var(--sh2);animation:tin .3s var(--ease)}
.toast.ok{background:var(--ok-solid)}.toast.bad{background:var(--bad-solid)}
.toast span{flex:1}.toast button{background:none;border:0;color:#fff;font-size:20px;line-height:1;cursor:pointer;opacity:.8}
.toast.out{animation:tout .3s ease forwards}
@keyframes tin{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:none}}
@keyframes tout{to{opacity:0;transform:translateX(30px)}}

.rings.r3{grid-template-columns:repeat(3,minmax(0,1fr))}
@media(max-width:700px){.rings.r3{grid-template-columns:1fr}}
@endverbatim
</style>
</head>
<body>
<div class="shell">
<a class="skip" href="#main">Skip to main content</a>

<header class="topbar">
  <div class="brand">
    <span class="seal" aria-hidden="true">SED</span>
    <div><h1>Special Education Department</h1><small>SPED Verifier Dashboard</small></div>
  </div>
  <span class="sync">SWD Portal &mdash; Punjab</span>
  <div class="umenu" style="display:flex;gap:10px;align-items:center">
    <div class="ubtn" style="cursor:default">
      <span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr($uName, 0, 1)) }}</span>
      <span class="un"><b>{{ $uName }}</b><small>SPED Verifier</small></span>
    </div>
    @if (Route::has('logout'))
      <form class="logout" method="POST" action="{{ route('logout') }}">@csrf<button class="btn sm" type="submit">Sign out</button></form>
    @endif
  </div>
</header>

<main id="main" tabindex="-1">

  <section class="khero" aria-label="Highlights">
    <div class="kh-brand">
      <span class="kh-eb">SWD Portal &mdash; Punjab</span>
      <h2 class="kh-title">SPED Verifier Dashboard</h2>
      <p class="kh-lead">A unified workspace for reviewing, verifying, and resolving beneficiary data issues across SPED and BOP modules.</p>
    </div>
    <div class="kh-board" id="khBoard">
      <span class="kb-eb">Accounts opened</span>
      <b class="kb-big">{!! $cnt($total) !!}<small>total</small></b>
      <div class="kb-grid">
        <div class="kb"><small>Self beneficiary</small><b>{!! $cnt($self) !!}</b><i><s style="--w:{{ $pct($self, $total) }}%"></s></i></div>
        <div class="kb"><small>Guardian beneficiary</small><b>{!! $cnt($guardian) !!}</b><i><s style="--w:{{ $pct($guardian, $total) }}%"></s></i></div>
        <a class="kb" href="{{ route('sed.verifier.issues') }}"><small>SPED issues</small><b>{!! $cnt($spedCount) !!}</b><i><s style="--w:{{ min(100, $spedCount) }}%"></s></i></a>
        <a class="kb" href="{{ route('bop.verifier.issues') }}"><small>BOP issues</small><b>{!! $cnt($bopCount) !!}</b><i><s style="--w:{{ min(100, $bopCount) }}%"></s></i></a>
      </div>
    </div>
  </section>

  <div class="pagehead">
    <div class="ph-l">
      <span class="eyebrow">SPED &middot; Verifier</span>
      <h2 id="dashTitle">Verifier Workspace</h2>
      <span class="hint">Select a module to continue</span>
    </div>
    <div class="segbar" role="group" aria-label="Sections">
      <button class="seg" type="button" aria-pressed="true" data-go="dashTitle"><span class="sg-t"><b>Overview</b></span></button>
      <button class="seg" type="button" aria-pressed="false" data-go="sectTx"><span class="sg-t"><b>Transactions</b></span></button>
    </div>
  </div>

  <div id="dash" class="dash">

    {{-- New student form --}}
    <a class="cta" style="--n:0" href="{{ route('sed.verifier.create') }}">
      <span class="ci"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg></span>
      <span><b>New Student Form</b><small>Register a student not yet in the Himmat Card system.</small></span>
      <span class="go-btn">Open form &rarr;</span>
    </a>

    {{-- Accounts opened --}}
    <div class="hero-card" style="--n:1">
      <div class="hero-k"><span class="eb">Accounts opened</span>
        <b class="big">{!! $cnt($total) !!}<small>accounts</small></b>
        <p class="lead">Beneficiary bank accounts opened for SPED students, split by who receives the benefit.</p>
        <div class="split">
          <div class="kv2" style="--c:#2f6fd0"><b>{!! $cnt($self) !!}</b><small>Self beneficiary</small><i><b style="--w:{{ $pct($self, $total) }}%"></b></i></div>
          <div class="kv2" style="--c:#f2b705"><b>{!! $cnt($guardian) !!}</b><small>Guardian beneficiary</small><i><b style="--w:{{ $pct($guardian, $total) }}%"></b></i></div>
          <a class="kv2" style="--c:#d98b00" href="{{ route('sed.verifier.pending.cases') }}"><b>{!! $cnt($pending) !!}</b><small>Pending cases</small><i><b style="--w:{{ $pct($pending, $total + $pending) }}%"></b></i></a>
        </div>
      </div>
      <div>{!! $donut([['l' => 'Self beneficiary', 'v' => $self, 'c' => '#2f6fd0'], ['l' => 'Guardian beneficiary', 'v' => $guardian, 'c' => '#f2b705']], $cnt($total), 'accounts') !!}</div>
    </div>

    {{-- Progress rings --}}
    <div class="rings r3" style="--n:2">
      @foreach ($rings as $i => $x)
        <a class="rg {{ $x['lead'] ? 'lead' : '' }}" href="{{ $x['href'] }}" style="--i:{{ $i }};text-decoration:none;color:{{ $x['lead'] ? '#fff' : 'inherit' }}">
          <div class="ring">{!! $ring($x['p'] / 100, 92, 11, $x['lead'] ? '#f2b705' : $x['c'], $x['lead'] ? '#ffffff33' : '#eceff3') !!}<div class="rc">{{ $x['p'] }}%</div></div>
          <div class="rt"><small>{{ $x['t'] }}</small><b>{!! $cnt($x['v']) !!}</b><div class="lf2"><span>{{ $x['s'] }}</span></div></div>
        </a>
      @endforeach
    </div>

    {{-- Issue queues + reports --}}
    <div class="row2" style="--n:3">
      <section class="card">
        <div class="ch"><div><h3>Issue queues</h3><span class="sub">Records waiting to be corrected</span></div><span class="tag">{{ number_format($spedCount + $bopCount) }} pending</span></div>
        <div class="health h2">
          <a class="ht" href="{{ route('sed.verifier.issues') }}" style="--c:{{ $spedC }}"><b>{!! $cnt($spedCount) !!}</b><small>SPED issues</small><span class="pc">Invalid CNIC or phone, no BOP response &middot; {{ $spedT }}</span></a>
          <a class="ht" href="{{ route('bop.verifier.issues') }}" style="--c:{{ $bopC }}"><b>{!! $cnt($bopCount) !!}</b><small>BOP issues</small><span class="pc">Failed BOP responses to resolve &middot; {{ $bopT }}</span></a>
        </div>
      </section>
      <section class="card">
        <div class="ch"><div><h3>Reports &amp; verification</h3><span class="sub">Bank account progress</span></div><span class="tag">{{ number_format($total + $pending) }} registered</span></div>
        <div class="health h2">
          <a class="ht" href="{{ route('sed.verifier.accounts.opened') }}" style="--c:#1e8e3e"><b>{!! $cnt($total) !!}</b><small>Accounts opened</small><span class="pc">Beneficiaries with bank accounts</span></a>
          <a class="ht" href="{{ route('sed.verifier.pending.cases') }}" style="--c:#d98b00"><b>{!! $cnt($pending) !!}</b><small>Pending cases</small><span class="pc">Registered with BOP, account not opened yet</span></a>
        </div>
      </section>
    </div>

    {{-- Verifier status cases for this school --}}
    <section class="card" style="--n:3">
      <div class="ch"><div><h3>Verifier status cases</h3><span class="sub">Only records currently assigned to your school</span></div></div>
      <div class="health h4">
        <a class="ht" href="{{ route('sed.verifier.status', 'not_in_my_school') }}" style="--c:#3498db">
          <b>{!! $cnt($verifierStatusCounts['not_in_my_school'] ?? 0) !!}</b><small>Not in my school</small><span class="pc">Open list to transfer a student to the correct school</span>
        </a>
        <a class="ht" href="{{ route('sed.verifier.status', 'died') }}" style="--c:#7f8c8d">
          <b>{!! $cnt($verifierStatusCounts['died'] ?? 0) !!}</b><small>Died</small><span class="pc">View cases marked as died</span>
        </a>
        <a class="ht" href="{{ route('sed.verifier.status', 'itself_not_eligible') }}" style="--c:#e67e22">
          <b>{!! $cnt($verifierStatusCounts['itself_not_eligible'] ?? 0) !!}</b><small>Itself not eligible</small><span class="pc">View ineligible cases</span>
        </a>
        <a class="ht" href="{{ route('sed.verifier.status', 'passout') }}" style="--c:#9b59b6">
          <b>{!! $cnt($verifierStatusCounts['passout'] ?? 0) !!}</b><small>Passout</small><span class="pc">View passout cases</span>
        </a>
      </div>
    </section>

    {{-- Data correction --}}
    <section class="card" style="--n:4">
      <div class="ch"><div><h3>Data For &amp; approval</h3><span class="sub">Verified data ready for account opening </span></div><span class="tag">Accounts open approval</span></div>
      <div class="health h4">
        <a class="ht" href="{{ route('sed.verifier.datacorrect') }}" style="--c:#d98b00"><b>{!! $cnt($dcPending) !!}</b><small>Pending</small><span class="pc">Eligible SPED cases awaiting a decision</span></a>
        <a class="ht" href="{{ route('sed.verifier.datacorrect') }}" style="--c:#1e8e3e"><b>{!! $cnt($dcApproved) !!}</b><small>Approved</small><span class="pc">Verified data approved for account opening</span></a>
        <a class="ht" href="{{ route('sed.verifier.datacorrect') }}" style="--c:#c62f35"><b>{!! $cnt($dcRejected) !!}</b><small>Rejected</small><span class="pc">Sent back for correction</span></a>
        <a class="ht" href="{{ route('sed.verifier.approved.accounts') }}" style="--c:#2f6fd0"><b>{!! $cnt($approvedAcc) !!}</b><small>Approved accounts</small><span class="pc">Ready for the top-up decision</span></a>
      </div>
    </section>

    @include('sedverifier.partials.approval_section')

    {{-- Tranche approvals T1–T3 --}}
    <section class="card" style="--n:5">
      <div class="ch"><div><h3>T1–T3 tranche approval</h3><span class="sub">Account admin final → T1; T1 admin → T2; T2 admin → T3. Verifier → DEO → Admin. Pehle se admin_approved dobara queue mein nahi aate.</span></div><span class="tag">{{ number_format(($trancheCounts['t1'] ?? 0) + ($trancheCounts['t2'] ?? 0) + ($trancheCounts['t3'] ?? 0)) }} awaiting verifier</span></div>
      <div class="health h3">
        @foreach (['t1', 't2', 't3'] as $tranche)
          <a class="ht" href="{{ route('sed.verifier.accounts.opened', ['tranche' => $tranche]) }}" style="--c:#2f6fd0"><b>{!! $cnt($trancheCounts[$tranche] ?? 0) !!}</b><small>{{ strtoupper($tranche) }} ready</small><span class="pc">Open eligible accounts for verifier approval</span></a>
        @endforeach
      </div>
    </section>

        {{--Debit card status --}}
      <section class="card" style="--n:4">
      <div class="ch"><div><h3>Debit Card Status</h3><span class="sub">Debit payments for beneficiaries assigned to your school</span></div><span class="tag">School-specific</span></div>
      <div class="health h3">
        <a class="ht" href="{{ route('sed.verifier.debit.card.status', ['status' => 'with_card']) }}" style="--c:#1e8e3e"><b>{!! $cnt($debitCardStatusCounts['with_card'] ?? 0) !!}</b><small>Payment with card</small><span class="pc">Open transactions paid with a card</span></a>
        <a class="ht" href="{{ route('sed.verifier.debit.card.status', ['status' => 'without_card']) }}" style="--c:#d98b00"><b>{!! $cnt($debitCardStatusCounts['without_card'] ?? 0) !!}</b><small>Payment without card</small><span class="pc">Open transactions paid without a card</span></a>
        <a class="ht" href="{{ route('sed.verifier.debit.card.status', ['status' => 'other']) }}" style="--c:#7b2a99"><b>{!! $cnt($debitCardStatusCounts['other'] ?? 0) !!}</b><small>Payment outside camp</small><span class="pc">Open transactions paid outside camp</span></a>
+6      </div>
    </section>

    {{-- Transactions + submitted issues --}}
    <div class="row2" id="sectTx" tabindex="-1" style="--n:6">
      <section class="card">
        <div class="ch"><div><h3>Transaction details</h3><span class="sub">View and process transaction records</span></div><span class="tag">5 modules</span></div>
        <div class="lks">
          <a class="lk" href="{{ route('sed.verifier.sped.bvs.accounts.list') }}"><span class="li"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0119.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 004.5 10.5a7.464 7.464 0 01-1.15 3.993m1.989 3.559A11.209 11.209 0 008.25 10.5a3.75 3.75 0 117.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 01-3.6 9.75m6.633-4.596a18.666 18.666 0 01-2.485 5.33"/></svg></span><span><b>SPED BVS Verification (Top-up)</b><small>Add BVS details for SPED beneficiaries</small></span><span class="ar"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span></a>
          <a class="lk" href="{{ route('sed.verifier.sped.bvs.accounts') }}"><span class="li"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0119.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 004.5 10.5a7.464 7.464 0 01-1.15 3.993m1.989 3.559A11.209 11.209 0 008.25 10.5a3.75 3.75 0 117.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 01-3.6 9.75m6.633-4.596a18.666 18.666 0 01-2.485 5.33"/></svg></span><span><b>SPED BVS Submitted (Withdrawal)</b><small>BVS verification and status updates</small></span><span class="ar"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span></a>
          <a class="lk red" href="{{ route('sed.verifier.sped.bvs.issues') }}"><span class="li"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg></span><span><b>SPED BVS Issues</b><small>PWDs with issues during the biometric process</small></span><span class="ar"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span></a>
          <a class="lk gold" href="{{ route('sed.verifier.sped.blocked.students') }}"><span class="li"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg></span><span><b>Blocked SPED Students</b><small>SPED PWDs with blocked card status</small></span><span class="ar"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span></a>
          <a class="lk blue" href="{{ route('sed.verifier.transactions.without.card') }}"><span class="li"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg></span><span><b>Transactions without cards</b><small>SPED Phase-1 transactions without card</small></span><span class="ar"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span></a>
        </div>
      </section>
      <section class="card">
        <div class="ch"><div><h3>Submitted issues</h3><span class="sub">Issues already submitted for review</span></div><span class="tag">2 modules</span></div>
        <div class="lks">
          <a class="lk" href="{{ route('sed.verifier.sped.bvs.issues.submitted') }}"><span class="li"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span><span><b>Submitted BVS Issues</b><small>SPED BVS issues already submitted for review</small></span><span class="ar"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span></a>
          <a class="lk blue" href="{{ route('sed.verifier.sped.beneficiary.issues.submitted') }}"><span class="li"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg></span><span><b>Submitted Beneficiary Issues</b><small>SPED beneficiary changes already submitted</small></span><span class="ar"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span></a>
        </div>
      </section>
    </div>

  </div>
</main>
</div>

<div class="toasts" id="toasts" aria-live="polite">
  @if (session('message'))
    <div class="toast ok" data-toast><span>{{ session('message') }}</span><button type="button" data-close aria-label="Close">&times;</button></div>
  @endif
  @if (session('error'))
    <div class="toast bad" data-toast><span>{{ session('error') }}</span><button type="button" data-close aria-label="Close">&times;</button></div>
  @endif
</div>

<button id="toTop" class="totop" type="button" hidden aria-label="Back to top" title="Back to top"><span aria-hidden="true">&uarr;</span></button>

<script>
@verbatim
(function(){
const $ = id => document.getElementById(id);
const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
const nf = v => Number(v || 0).toLocaleString();

function animate(root, goClass){
  if (!root) return;
  goClass = goClass || 'go';
  const counters = [...root.querySelectorAll('[data-count]')];
  const show = (el, v) => { el.textContent = nf(Math.round(v)); };
  if (RM) { root.classList.add('still', goClass); counters.forEach(el => show(el, +el.dataset.count)); requestAnimationFrame(() => root.classList.remove('still')); return; }
  root.classList.add('anim');
  counters.forEach(el => { el.textContent = '0'; });
  const t0 = performance.now(), DUR = 1800;
  (function tick(t){ const k = Math.min(1, (t - t0) / DUR), e = 1 - Math.pow(1 - k, 3); counters.forEach(el => show(el, +el.dataset.count * e)); if (k < 1) requestAnimationFrame(tick); })(t0);
  requestAnimationFrame(() => requestAnimationFrame(() => root.classList.add(goClass)));
}
animate($('dash'));
animate($('khBoard'), 'go-hero');

/* segmented jump buttons + back-to-top */
document.querySelectorAll('.seg[data-go]').forEach(b => b.addEventListener('click', () => {
  document.querySelectorAll('.seg[data-go]').forEach(x => x.setAttribute('aria-pressed', x === b));
  const el = $(b.dataset.go); if (el) el.scrollIntoView({behavior: RM ? 'auto' : 'smooth', block:'start'});
}));
const top = $('toTop');
addEventListener('scroll', () => { top.hidden = scrollY < 600; }, {passive:true});
top.addEventListener('click', () => scrollTo({top:0, behavior: RM ? 'auto' : 'smooth'}));

/* toasts */
function closeToast(el){ if (!el) return; el.classList.add('out'); setTimeout(() => el.remove(), 300); }
document.querySelectorAll('[data-toast]').forEach(t => {
  t.querySelector('[data-close]').addEventListener('click', () => closeToast(t));
  setTimeout(() => closeToast(t), 4000);
});
})();

@endverbatim
</script>
</body>
</html>