@php
    $label = $label ?? 'Punjab · All districts';
    $deoJs = [
        'label'  => $label,
        'api'    => [
            'main' => url('/api/get-sed-dashboard-data'),
            't1'   => url('/api/sed-transaction1-data'),
            'institute_stats' => route('sed.institute.stats'),
            'ap_rejected'     => route('sed.account.rejected'),
            'verifier_passout'=> route('sped.verifier.stat', 'passout'),
        ],
        'routes' => [
            'new_case'           => route('sped.newdivision'),
            'already_hc'         => route('AlreadyHc'),
            'bop_accounts'       => route('bop.stats'),
            'bop_issues'         => route('bop.SPED.issues'),
            'cnic_issues'        => route('sped.cnic'),
            'cards'              => route('SPEDcards'),
            'breakdown'          => route('sped.breakdown'),
            'verifier_not'       => route('sped.verifier.stat', 'not_in_my_school'),
            'verifier_ine'       => route('sped.verifier.stat', 'itself_not_eligible'),
            'verifier_died'      => route('sped.verifier.stat', 'died'),
            'director_accounts'  => route('director.accounts'),
            'topup_list'         => route('director.topup.list'),
            'topup_t2_list'      => route('director.topup.t2.list'),
            'debit_card'         => route('without.card.debit'),
            'successful_topup'   => route('sped.successfult1b1'),
            'debit'              => route('sped.debit'),
            'issues_t1' => route('hcbop.stats.type', 't1'),
            'issues_t2' => route('hcbop.stats.type', 't2'),
            'ap_base'       => url('/sed/approval'),
             'ap_overview'   => route('sed.approvals.overview'),
            'dc_admin'      => route('sed.datacorrect.admin'),
        ],
    ];
    $u = auth()->user();
    $uName = $u->name ?? 'Administrator';
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Special Education Department &mdash; Dashboard</title>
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
.ht .xl{margin-top:8px;padding-top:8px;border-top:1px dashed var(--line-strong);display:flex;flex-wrap:wrap;align-items:center;gap:4px 6px;font-size:12px}
.ht .xl .xt{font-weight:900;font-size:13px;color:var(--bad);margin-right:2px}
.ht .xl .xc{background:var(--surface);border:1px solid var(--line);border-radius:var(--rp);padding:1px 8px;font-weight:700;color:var(--ink-2);white-space:nowrap;cursor:help}
.ht .xl .xc b{font-size:12px;font-weight:800;letter-spacing:0;color:var(--ink);line-height:1.4}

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
.inst-tools{display:flex;flex-wrap:wrap;gap:var(--s2);align-items:center;margin-bottom:var(--s3)}
.inst-tools input{max-width:380px}
.inst-wrap{overflow:auto;max-height:68vh;border:1px solid var(--line);border-radius:var(--r2)}
.inst-table{border-collapse:separate;border-spacing:0;font-size:12px;min-width:2600px;width:100%}
.inst-table th,.inst-table td{padding:9px 10px;border-bottom:1px solid var(--line);text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
.inst-table th{position:sticky;z-index:2;background:var(--surface-2);color:var(--ink-2);font-weight:800}
.inst-table thead tr:first-child th{top:0;z-index:4;text-align:center;border-bottom-color:var(--line-strong)}
.inst-table thead tr:nth-child(2) th{top:38px;z-index:3}
.inst-table td:first-child,.inst-table th:first-child,.inst-table td:nth-child(2),.inst-table th:nth-child(2){text-align:left}
.inst-emis{color:var(--muted);font-size:11px}
.inst-table tbody tr:hover{background:var(--surface-2)}
.inst-foot{display:flex;align-items:center;justify-content:space-between;gap:var(--s3);padding-top:var(--s3)}
.inst-pager{display:flex;gap:var(--s2);align-items:center}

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

/* ===== Not-eligible list: legend rows + modal ===== */
.leg .leg-sep{border-top:1px dashed var(--line);margin:4px 0}
.leg .ne-open{border-color:var(--line);background:var(--surface-2)}
.leg .ne-open b{color:var(--bad)}
.leg .ne-open small{color:var(--info);font-weight:700;min-width:auto}
.leg .ne-open:hover{background:var(--info-bg)}
.leg-net{display:flex;align-items:center;justify-content:space-between;gap:10px;background:var(--accent-soft);border:1px solid #f2d27a;border-radius:var(--r2);padding:8px 12px;font-weight:700;color:var(--accent-ink);font-size:13px}
.leg-net b{font-size:22px;font-weight:900;letter-spacing:-.03em;color:var(--ink);font-variant-numeric:tabular-nums}
.nem{position:fixed;inset:0;z-index:80;background:#0d1b2a99;display:flex;align-items:center;justify-content:center;padding:var(--s4)}
.nem-box{background:var(--surface);border-radius:var(--r3);box-shadow:var(--sh3);width:min(1240px,100%);max-height:92vh;display:flex;flex-direction:column;overflow:hidden}
.nem-h{display:flex;align-items:flex-start;justify-content:space-between;gap:var(--s3);padding:var(--s4) var(--s5);border-bottom:1px solid var(--line)}
.nem-h h3{font-size:18px;font-weight:800}
.nem-h .hint{display:block;margin-top:2px}
.nem-tools{display:flex;flex-wrap:wrap;gap:var(--s2);align-items:center;padding:var(--s3) var(--s5);border-bottom:1px solid var(--line);background:var(--surface-2)}
.nem-tools input{flex:1 1 240px;max-width:360px}
.nem-tools select{flex:0 1 240px}
.nem-tools .cnt{margin-left:auto}
.nem-body{overflow:auto;flex:1}
.nem-body table{font-size:12.5px;min-width:1100px}
.nem-body th{position:sticky;top:0;z-index:1;white-space:nowrap}
.nem-body td{vertical-align:top}
.nem-body td.nw{white-space:nowrap}
.nem-stats{display:grid;grid-template-columns:repeat(5,minmax(110px,1fr));gap:var(--s2);padding:var(--s3) var(--s5);border-bottom:1px solid var(--line);background:var(--surface)}
.nem-stat{border:1px solid var(--line);border-radius:var(--r2);padding:var(--s3);background:var(--surface-2);min-width:0}
.nem-stat b{display:block;font-size:20px;line-height:1.2;font-variant-numeric:tabular-nums}
.nem-stat span{display:block;margin-top:4px;font-size:12px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.nem-breakdown{display:flex;flex-wrap:wrap;gap:6px;padding:0 var(--s5) var(--s3);border-bottom:1px solid var(--line);background:var(--surface)}
.nem-breakdown .chipx{max-width:260px;overflow:hidden;text-overflow:ellipsis}
.nem-f{display:flex;align-items:center;justify-content:space-between;gap:var(--s3);padding:var(--s3) var(--s5);border-top:1px solid var(--line)}
@media(max-width:760px){.nem-stats{grid-template-columns:repeat(2,minmax(110px,1fr))}.nem-stats .nem-stat:first-child{grid-column:1/-1}}
@endverbatim
</style>
</head>
<body>
<div class="shell">
<a class="skip" href="#main">Skip to main content</a>

<header class="topbar">
  <div class="brand">
    <span class="seal" aria-hidden="true">SED</span>
    <div><h1>Special Education Department</h1><small>{{ $label }}</small></div>
  </div>
  <span class="sync">Live data &middot; Himmat Card SPED programme</span>
  <div class="umenu" style="display:flex;gap:10px;align-items:center">
    <div class="ubtn" style="cursor:default">
      <span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr($uName, 0, 1)) }}</span>
      <span class="un"><b>{{ $uName }}</b><small>Administrator</small></span>
    </div>
    @if (Route::has('logout'))
      <form class="logout" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn sm" type="submit">Sign out</button>
      </form>
    @endif
  </div>
</header>

<main id="main" tabindex="-1">

  <section class="khero" aria-label="Programme highlights">
    <div class="kh-brand">
      <span class="kh-eb">Government of the Punjab</span>
      <h2 class="kh-title">Special Education Department Dashboard</h2>
      <p class="kh-lead">Digitized students, bank accounts, Himmat Cards and top-ups for the SPED programme across Punjab, monitored in one place.</p>
    </div>
    <div class="kh-board" id="khBoard" aria-live="polite"><div class="ld" style="color:#d9efe3"><i></i>Loading&hellip;</div></div>
  </section>

  <div class="pagehead">
    <div class="ph-l">
      <span class="eyebrow">Special Education &middot; Punjab</span>
      <h2 id="dashTitle">Programme Overview</h2>
      <span class="hint" id="stripInfo" role="status">{{ $label }}</span>
    </div>
    <div class="segbar" role="group" aria-label="Sections">
      <button class="seg" type="button" aria-pressed="true" data-go="dashTitle"><span class="sg-t"><b>Data finalization</b></span></button>
      <button class="seg" type="button" aria-pressed="false" data-go="sectT1"><span class="sg-t"><b>Transactions</b></span></button>
      <button class="seg" type="button" aria-pressed="false" data-go="sectInstitute"><span class="sg-t"><b>Institute stats</b></span></button>
    </div>
  </div>

  <div id="dash" class="dash"><div class="ld"><i></i>Loading dashboard&hellip;</div></div>

  <div class="pagehead sect" id="sectT1" tabindex="-1">
    <div class="ph-l">
      <span class="eyebrow">Top-up &amp; debit</span>
      <h2>Transaction Data</h2>
      <span class="hint">Tranche 1 and Tranche 2 &mdash; all districts</span>
    </div>
  </div>
  <div id="dashT1" class="dash"><div class="ld"><i></i>Loading transactions&hellip;</div></div>

  <div class="pagehead sect" id="sectInstitute" tabindex="-1">
    <div class="ph-l">
      <span class="eyebrow">Institute-wise progress</span>
      <h2>DEO &amp; Institute Statistics</h2>
      <span class="hint">Per-institute eligible targets are not available in the source data; those columns are shown as &mdash;.</span>
    </div>
  </div>
  <div id="instituteStats" class="dash"><div class="ld"><i></i>Loading institute statistics&hellip;</div></div>

</main>
</div>

<div class="nem" id="neModal" role="dialog" aria-modal="true" aria-labelledby="neTitle" hidden>
  <div class="nem-box">
    <div class="nem-h">
      <div><h3 id="neTitle">Not Disable students</h3><span class="hint">Department sheet &middot; Not Disable.xlsx</span></div>
      <button class="btn sm" type="button" id="neClose">Close</button>
    </div>
    <div class="nem-tools">
      <input type="search" id="neQ" placeholder="Search name, B-Form, SEMIS code, school, district&hellip;" aria-label="Search the list">
      <select id="neR" aria-label="Filter by remarks"></select>
      <select id="neC" aria-label="Filter by gender"><option value="">All genders</option><option value="Male">Male</option><option value="Female">Female</option></select>
      <span class="cnt" id="neCnt"></span>
      <button class="btn sm pri" type="button" id="neCsv">Download CSV</button>
    </div>
    <div class="nem-stats" aria-label="Department sheet summary">
      <div class="nem-stat"><b id="neStatTotal">0</b><span>Total Not Disable</span></div>
      <div class="nem-stat"><b id="neStatMale">0</b><span>Male</span></div>
      <div class="nem-stat"><b id="neStatFemale">0</b><span>Female</span></div>
      <div class="nem-stat"><b id="neStatCertificate">0</b><span>Disability certificate: Yes</span></div>
      <div class="nem-stat"><b id="neStatDistricts">0</b><span>Districts</span></div>
    </div>
    <div class="nem-breakdown" id="neBreakdown" aria-label="Top department sheet remarks"></div>
    <div class="nem-body"><table><thead><tr id="neHead"></tr></thead><tbody id="neBody"></tbody></table></div>
    <div class="nem-f"><span class="hint" id="nePg"></span><span style="display:flex;gap:8px"><button class="btn sm" type="button" id="nePrev">Previous</button><button class="btn sm" type="button" id="neNext">Next</button></span></div>
  </div>
</div>

<button id="toTop" class="totop" type="button" hidden aria-label="Back to top" title="Back to top"><span aria-hidden="true">&uarr;</span></button>

<script>
window.DEO = @json($deoJs);
</script>

{{-- The partial has its own <script> tags, so it must be included OUTSIDE any <script> block --}}
@include('SpecialEducation.partials.approval_card_js')

@include('SpecialEducation.not_eligible')

<script>
@verbatim
(function(){
const D = window.DEO;
const $ = id => document.getElementById(id);
const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
const nf = v => Number(v || 0).toLocaleString();
const pc = (n, d) => d ? Math.round(n / d * 100) : 0;
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const cnt = (v, f) => `<span class="num" data-count="${+v || 0}" data-fmt="${f || 'int'}">${f === 'pct' ? (+v || 0) + '%' : nf(v)}</span>`;
const T1_START = '2026-06-18 00:00:00', T2_START = '2026-09-28 00:00:00';
const url = (name, q) => D.routes[name] + (q ? '?' + q : '');
const startUrl = (name, s, t) => url(name, 'start_date=' + encodeURIComponent(s) + (t ? '&trans%5B%5D=' + t : ''));

/* Department sheet data is separate from the database-backed dashboard API. */
const NOT_ELIGIBLE_SHEET = {
  total: (window.NE_ROWS || []).length
};

/* ---------- svg helpers (same as the KDP dashboard) ---------- */
function ringSvg(p, size, sw, col, track){
  const r = (size - sw) / 2, c = 2 * Math.PI * r;
  return `<svg viewBox="0 0 ${size} ${size}" aria-hidden="true"><circle cx="${size/2}" cy="${size/2}" r="${r}" fill="none" stroke="${track || '#eceff3'}" stroke-width="${sw}"/><circle class="arc" cx="${size/2}" cy="${size/2}" r="${r}" fill="none" stroke="${col}" stroke-width="${sw}" stroke-linecap="round" stroke-dasharray="${c}" style="--C:${c};--o:${c * (1 - Math.max(0, Math.min(1, p)))}" transform="rotate(-90 ${size/2} ${size/2})"/></svg>`;
}
function donutHtml(data, centre, label, extra){
  const tot = data.reduce((s, d) => s + d.v, 0), R = 78, C = 2 * Math.PI * R; let off = 0;
  const segs = data.filter(d => d.v).map(d => {
    const l = d.v / tot * C;
    const s = `<circle class="dseg" r="${R}" cx="100" cy="100" fill="none" stroke="${d.c}" stroke-width="28" stroke-dashoffset="${-off}" style="--C:${C};--l:${l - 2};--rest:${C - l + 2}" transform="rotate(-90 100 100)"><title>${esc(d.l)}: ${d.v}</title></circle>`;
    off += l; return s;
  }).join('');
  return `<div class="donut-wrap"><div class="donut"><svg viewBox="0 0 200 200" role="img" aria-label="${tot} ${esc(label)}"><circle r="${R}" cx="100" cy="100" fill="none" stroke="#eceff3" stroke-width="28"/>${segs}</svg><div class="dc"><b>${centre}</b><small>${esc(label)}</small></div></div>
  <div class="leg">${data.map(d => `<button type="button" ${d.href ? `data-href="${d.href}"` : ''} ${d.neOpen ? 'data-ne-open' : ''} title="${esc(d.l)}"><i style="background:${d.c}"></i><span class="n">${esc(d.l)}</span><b>${nf(d.v)}</b><small>${d.neOpen ? 'View list' : pc(d.v, tot) + '%'}</small></button>`).join('')}${extra || ''}</div></div>`;
}
function gaugeHtml(p, label, foot){
  const R = 100, C = Math.PI * R, v = Math.max(0, Math.min(100, p));
  return `<div class="gauge"><svg viewBox="0 0 240 140" aria-hidden="true"><path d="M20 120 A100 100 0 0 1 220 120" fill="none" stroke="#eceff3" stroke-width="22" stroke-linecap="round"/><path class="arc" d="M20 120 A100 100 0 0 1 220 120" fill="none" stroke="#146b45" stroke-width="22" stroke-linecap="round" stroke-dasharray="${C}" style="--C:${C};--o:${C * (1 - v / 100)}"/></svg>
  <div class="gv">${cnt(Math.round(v), 'pct')}</div><div class="gl">${esc(label)}</div>${foot ? `<div class="gf">${foot}</div>` : ''}</div>`;
}

/* ---------- main dashboard ---------- */
function heroCard(d){
  const S = NOT_ELIGIBLE_SHEET;
  const recv = d.total_received ?? 39437, elig = 38265, dig = +d.total_main || 0;
  const need = Math.max(0, elig - dig);
  const left = Math.max(0, need - S.total);
  const needAll = d.Not_digitize ?? Math.max(0, recv - elig);
  return `<div class="hero-card" style="--n:0">
    <div class="hero-k"><span class="eb">SPED data finalization from field</span>
      <b class="big">${cnt(recv)}<small>students received</small></b>
      <p class="lead">Students received from the field across Punjab. <b>${nf(elig)}</b> are eligible; the remaining cases still need to be digitized.</p>
      <div class="split">
        <div class="kv2" style="--c:#146b45"><b>${cnt(elig)}</b><small>Eligible students</small><i><b style="--w:${pc(elig, recv)}%"></b></i></div>
        <div class="kv2" style="--c:#2f6fd0"><b>${cnt(dig)}</b><small>Digitized</small><i><b style="--w:${pc(dig, elig)}%"></b></i></div>
        <div class="kv2" style="--c:#f2b705"><b>${cnt(needAll)}</b><small>Need to digitize</small><i><b style="--w:${pc(needAll, recv)}%"></b></i></div>
      </div></div>
    <div>${donutHtml([
      {l:'Digitized', v:dig, c:'#146b45'},
      {l:'Need to digitize (eligible)', v:left, c:'#f2b705'},
      {l:'Not Disable (department sheet)', v:S.total, c:'#7b8794', neOpen:true}
    ], cnt(elig), 'eligible students')}</div>
  </div>`;
}
function ringCards(d){
  const dig = +d.total_main || 0, newN = +d.not_in_himmat || 0;
  const items = [
    {t:'New case', v:newN, p:pc(newN, dig), c:'#146b45', href:url('new_case'), lead:true, s:'of digitized students'},
    {t:'Already in HC', v:d.in_himmat_card, p:pc(d.in_himmat_card, dig), c:'#2f6fd0', href:url('already_hc'), s:'already hold a Himmat Card'},
    {t:'Accounts created', v:d.bop_account_total, p:pc(d.bop_account_total, newN), c:'#1f9a62', s:`of ${nf(newN)} new cases`},
    {t:'Cards distributed', v:d.carddistribute, p:pc(d.carddistribute, d.bop_account), c:'#f2b705', href:url('cards'), s:`of ${nf(d.bop_account)} accounts`}
  ];
  return `<div class="rings" style="--n:1">${items.map((x, i) => `<a class="rg ${x.lead ? 'lead' : ''}" href="${x.href}" target="_blank" style="--i:${i};text-decoration:none;color:${x.lead ? '#fff' : 'inherit'}">
    <div class="ring">${ringSvg(x.p / 100, 92, 11, x.lead ? '#f2b705' : x.c, x.lead ? '#ffffff33' : '#eceff3')}<div class="rc">${x.p}%</div></div>
    <div class="rt"><small>${esc(x.t)}</small><b>${cnt(x.v)}</b><div class="lf2"><span>${esc(x.s)}</span></div></div></a>`).join('')}</div>`;
}
function funnel(d){
  const steps = [
    ['New case', 'Pushed for account opening', d.not_in_himmat, '#0b3d2a', null],
    ['Accounts created', 'Opened at the bank', d.bop_account_total, '#146b45', null],
    ['Cards distributed', 'Debit card handed over', d.carddistribute, '#1f9a62', url('cards')],
    ['Director accepted', 'Transaction 1 top-up list', d.director_accepted, '#2f6fd0', url('topup_list')],
    ['Transaction 2 approved', 'Transaction 2 top-up list', d.director_t2_accepted, '#f2b705', url('topup_t2_list')]
  ];
  const base = Math.max(1, ...steps.map(s => s[2]));
  const rows = steps.map(([l, s, v, c, href], i) => {
    const prev = i ? steps[i - 1][2] : v;
    const name = href ? `<a class="lnk" href="${href}" target="_blank">${l}</a>` : l;
    return `<div class="cas" style="--i:${i};--c:${c}"><div class="lbl"><span class="st">${i + 1}</span><span>${name}<small>${s}</small></span></div><div class="trk"><b style="--w:${pc(v, base)}%"></b></div><div class="val"><b>${cnt(v)}</b>${i ? `<small class="dp">${pc(v, prev)}% of previous</small>` : '<small class="dp">Base 100%</small>'}</div></div>`;
  }).join('');
  return `<section class="card" style="--n:2"><div class="ch"><div><h3>From new case to top-up</h3><span class="sub">How many students have reached each stage of the pipeline</span></div><span class="tag">Delivery pipeline</span></div><div class="cascade">${rows}</div>
  <div class="flow-foot"><span><i style="background:#0b3d2a"></i>Each bar is relative to the largest stage</span><span>Director pending: <b>${nf(d.director_pending)}</b></span><span>Director rejected: <b>${nf(d.director_rejected)}</b></span></div></section>`;
}
function genderCard(d){
  const m = +d.total_male || 0, f = +d.total_female || 0, t = +d.total_Transgender || 0, tot = m + f + t;
  const seg = [['Male', m, '#2f6fd0'], ['Female', f, '#c0398a'], ['Transgender', t, '#f2b705']];
  return `<section class="card" style="--n:3"><div class="ch"><div><h3>Gender-wise accounts</h3><span class="sub">Beneficiary accounts opened</span></div><span class="tag">${nf(tot)} accounts</span></div>
  <div class="strip"><div class="bar tall">${seg.filter(s => s[1]).map(s => `<i style="--w:${pc(s[1], tot)}%;--c:${s[2]}">${pc(s[1], tot)}%</i>`).join('')}</div>
  <div class="strip-leg" style="grid-template-columns:repeat(3,minmax(0,1fr))">${seg.map(s => `<div class="sl" style="--c:${s[2]}"><b>${nf(s[1])}</b><small>${s[0]}</small><em>${pc(s[1], tot)}%</em></div>`).join('')}</div></div></section>`;
}
function verifierCard(d){
  const rows = [
    ['Not in my school', d.not_in_my_school, '#2f6fd0', url('verifier_not')],
    ['Itself not eligible', d.itself_not_eligible, '#f28a30', url('verifier_ine')],
    ['Died', d.died, '#7b8794', url('verifier_died')],
    ['Passout', d.passout, '#7b2a99', D.api.verifier_passout]
  ];
  const mx = Math.max(1, ...rows.map(r => +r[1] || 0));
  return `<section class="card" style="--n:3"><div class="ch"><div><h3>Verifier rejection stats</h3><span class="sub">Students rejected during field verification. Click a row to open the list.</span></div><span class="tag">${nf(rows.reduce((s, r) => s + (+r[1] || 0), 0))} total</span></div>
  <div class="rank" style="max-height:none">${rows.map(([n, v, c, h], i) => `<a class="rk" href="${h}" target="_blank" style="--i:${i};--c:${c};grid-template-columns:150px minmax(0,1fr) 60px"><span class="nm">${n}</span><span class="bar"><i style="--w:${pc(v, mx)}%"></i></span><span class="v">${nf(v)}</span></a>`).join('')}</div></section>`;
}
function tilesCard(title, sub, tag, tiles, cls, n){
  return `<section class="card" style="--n:${n}"><div class="ch"><div><h3>${title}</h3><span class="sub">${sub}</span></div><span class="tag">${tag}</span></div>
  <div class="health ${cls}">${tiles.map(t => { const el = t.href ? 'a' : 'div'; return `<${el} class="ht" ${t.href ? `href="${t.href}" target="_blank"` : ''} style="--c:${t.c}"><b>${cnt(t.v)}</b><small>${t.l}</small><span class="pc">${t.s}</span>${t.x || ''}</${el}>`; }).join('')}</div></section>`;
}
function renderMain(d){
  const debTot = (+d.debit_with_card || 0) + (+d.debit_without_card || 0) + (+d.debit_other || 0);
const exRows = [
  ['N.S',   'Not in my school',    d.bop_excl_not_in_my_school],
  ['IT.N.E','Itself not eligible', d.bop_excl_itself_not_eligible],
  ['Died',  'Died',                d.bop_excl_died],
  ['P.O',   'Passout',             d.bop_excl_passout]
];
const hasKeys = exRows.some(r => r[2] !== undefined && r[2] !== null);
const exSum   = exRows.reduce((s, r) => s + (+r[2] || 0), 0);
const exTot   = (+d.bop_excluded_total || 0) || exSum || Math.max(0, (+d.bop_account_total || 0) - (+d.bop_account || 0));
console.log('excluded debug', {total: d.bop_account_total, acc: d.bop_account, keys: hasKeys, exTot});
const exHtml = `<div class="xl" title="Excluded from the count above"><span class="xt">${nf(exTot)}</span>${hasKeys
    ? exRows.map(([s, f, v]) => `<span class="xc" title="${f}">${s}=<b>${nf(v)}</b></span>`).join('')
    : '<span class="xc">API keys missing</span>'}</div>`;
  const bop = tilesCard('BOP pushed data', 'Bank account opening for new cases', nf(d.not_in_himmat) + ' pushed', [
    {l:'Account create', v:d.bop_account, c:'#1e8e3e', href:url('bop_accounts'), s:'Accounts opened at the bank', x:exHtml},
    {l:'BOP issues', v:d.bop_issues, c:'#c62f35', href:url('bop_issues'), s:'Failed bank responses'},
    {l:'SPED CNIC issues', v:d.SPEDissues, c:'#d98b00', href:url('cnic_issues'), s:'Data to be corrected'},
    {l:'In process', v:d.inprocess, c:'#2f6fd0', s:'Waiting for the next step'}
  ], 'h2', 4);
  const director = tilesCard('Director top-up verification', 'Accounts verified by the Director for top-up', nf(d.topup_all_accounts) + ' awaiting', [
    {l:'All accounts', v:d.topup_all_accounts, c:'#146b45', href:url('director_accounts'), s:'Open the account list'},
    {l:'Transaction 1 top-up list', v:d.director_accepted, c:'#2f6fd0', href:url('topup_list'), s:'Accepted by the Director'},
    {l:'Transaction 2 top-up list', v:d.director_t2_accepted, c:'#f2b705', href:url('topup_t2_list'), s:'Approved for Transaction 2'}
  ], 'h3', 6);

  const approval = (typeof window.approvalCard === 'function') ? window.approvalCard(d, 'admin') : '';

  const dataCorrection = tilesCard('Account Opening Approvals', 'Verifier → DEO → Administrator final approval', nf(d.dc_pending_admin) + ' awaiting administrator', [
    {l:'Pending at Administrator', v:d.dc_pending_admin, c:'#d98b00', href:url('dc_admin'), s:'Open to approve / reject'},
    {l:'Final approved', v:d.dc_admin_final, c:'#1e8e3e', href:url('dc_admin'), s:'Registration created in BOP'},
    {l:'Rejected', v:d.dc_rejected, c:'#c62f35', href:url('dc_admin'), s:'Open processed cases'}
  ], 'h3', 8);

  const debit = tilesCard('Debit card status', 'Payments after the top-up, by card position', nf(debTot) + ' payments', [
    {l:'Payment with card', v:d.debit_with_card, c:'#1e8e3e', href:url('debit_card', 'status=with_card'), s:pc(d.debit_with_card, debTot) + '% of payments'},
    {l:'Payment without card', v:d.debit_without_card, c:'#d98b00', href:url('debit_card', 'status=without_card'), s:pc(d.debit_without_card, debTot) + '% of payments'},
    {l:'Payment outside camp', v:d.debit_other, c:'#7b2a99', href:url('debit_card', 'status=other'), s:pc(d.debit_other, debTot) + '% of payments'}
  ], 'h3', 7);
  return heroCard(d) + ringCards(d) +
    `<div class="row2" style="--n:2">${funnel(d)}<div style="display:grid;gap:var(--s4);align-content:start"><section class="card soft"><div class="ch"><div><h3>Card distribution</h3><span class="sub">Cards handed over against accounts opened</span></div></div>${gaugeHtml(+d.Breakdown, 'Card breakdown', `<a class="lnk" href="${url('breakdown')}" target="_blank">Open breakdown</a><span>${nf(d.carddistribute)} / ${nf(d.bop_account)}</span>`)}</section></div></div>` +
    `<div class="row2" style="--n:3">${bop}${genderCard(d)}</div>` +
    `<div class="row2" style="--n:4">${verifierCard(d)}${director}</div>` +
    approval +
    dataCorrection +
    debit;
}

/* ---------- transaction 1 ---------- */
function trancheCard(n, topup, debit, rej, pend, start){
  const tiles = [
    {l:'Successful top-up', v:topup, c:'#1e8e3e', href:startUrl('successful_topup', start, 't' + n), s:'Open the list'},
    {l:'Debit', v:debit, c:'#f28a30', href:startUrl('debit', start), s:pc(debit, topup) + '% of top-ups debited'},
    {l:'Issues', v:rej, c:'#c62f35', href:D.routes['issues_t' + n], s:'Failed transactions · open list'},
    {l:'Pending in reconcile', v:pend, c:'#d98b00', href:'#', s:'Eligible, top-up not yet done'}
  ];
  const tot = Math.max(1, topup + pend);
  return `<section class="card" style="--n:${n}"><div class="ch"><div><h3>Tranche ${n}</h3><span class="sub">Top-up progress against eligible students</span></div><span class="tag">${pc(topup, tot)}% done</span></div>
  <div class="meters" style="margin-bottom:var(--s4)">
    <div class="mt2"><span>Top-up</span><span class="bar"><i style="--w:${pc(topup, tot)}%;--c:#1e8e3e"></i></span><span class="v">${pc(topup, tot)}%</span></div>
    <div class="mt2"><span>Debit</span><span class="bar"><i style="--w:${pc(debit, tot)}%;--c:#f28a30"></i></span><span class="v">${pc(debit, tot)}%</span></div>
  </div>
  <div class="health h4">${tiles.map(t => `<${t.href === '#' ? 'div' : 'a'} class="ht" ${t.href === '#' ? '' : `href="${t.href}" target="_blank"`} style="--c:${t.c}"><b>${cnt(t.v)}</b><small>${t.l}</small><span class="pc">${t.s}</span></${t.href === '#' ? 'div' : 'a'}>`).join('')}</div></section>`;
}
function renderT1(d){
  return `<div class="tr2">${trancheCard(1, d.topup_t1, d.debit_t1, d.rejected_t1, d.pending_t1, T1_START)}${trancheCard(2, d.topup_t2, d.debit_t2, d.rejected_t2, d.pending_t2, T2_START)}</div>`;
}

function renderInstituteStats(rows){
  const fixedColumns = [
    {label:'DEO', key:'deo_name'},
    {label:'Institute (EMIS code)', key:'institute_name'}
  ];
  const groups = [
    {label:'Digitize', columns:[
      {label:'Digitized', key:'digitized'}
    ]},
    {label:'Account Opening', columns:[
      {label:'Total', key:'account_total'},
      {label:'Open account', key:'accounts_open'},
      {label:'Pending', key:'account_pending'}
    ]},
    {label:'T1 Top-up', columns:[
      {label:'Total', key:'topup_t1_total'},
      {label:'Successful', key:'topup_t1'},
      {label:'Issues', key:'issues_t1'},
      {label:'Pending', key:'topup_t1_pending'}
    ]},
    {label:'T1 Debit', columns:[
      {label:'Total', key:'debit_t1_total'},
      {label:'Debit', key:'debit_t1'},
      {label:'Pending', key:'debit_t1_pending'}
    ]},
    {label:'T2 Top-up', columns:[
      {label:'Total', key:'topup_t2_total'},
      {label:'Successful', key:'topup_t2'},
      {label:'Issues', key:'issues_t2'},
      {label:'Pending', key:'topup_t2_pending'}
    ]},
    {label:'T2 Debit', columns:[
      {label:'Total', key:'debit_t2_total'},
      {label:'Debit', key:'debit_t2'},
      {label:'Pending', key:'debit_t2_pending'}
    ]},
    {label:'Verifier Rejected', columns:[
      {label:'Not in my school', key:'verifier_not_in_my_school'},
      {label:'Passout', key:'verifier_passout'},
      {label:'Itself not eligible', key:'verifier_itself_not_eligible'},
      {label:'Died', key:'verifier_died'}
    ]},
    {label:'Issues', columns:[
      {label:'SPED issues', key:'sped_issues'},
      {label:'BOP issues', key:'bop_issues'}
    ]},
  ];
  const columns = [...fixedColumns, ...groups.flatMap(group => group.columns)];
  const pageSize = 50;
  let page = 0;
  let filtered = rows;
  const root = $('instituteStats');
  root.innerHTML = `<section class="card">
    <div class="ch"><div><h3>DEO &amp; Institute Statistics</h3><span class="sub">Counts are by institute/EMIS code; table refreshes with the dashboard.</span></div><span class="tag">${nf(rows.length)} institutes</span></div>
    <div class="inst-tools"><input id="instSearch" type="search" placeholder="Search DEO, institute, or EMIS code" aria-label="Search institute statistics"><span class="hint" id="instCount"></span></div>
    <div class="inst-wrap"><table class="inst-table"><thead>
      <tr>${fixedColumns.map(column => `<th rowspan="2">${column.label}</th>`).join('')}${groups.map(group => `<th colspan="${group.columns.length}">${group.label}</th>`).join('')}</tr>
      <tr>${groups.flatMap(group => group.columns).map(column => `<th>${column.label}</th>`).join('')}</tr>
    </thead><tbody id="instRows"></tbody></table></div>
    <div class="inst-foot"><span class="hint" id="instPage"></span><span class="inst-pager"><button class="btn sm" type="button" id="instPrev">Previous</button><button class="btn sm" type="button" id="instNext">Next</button></span></div>
  </section>`;

  const draw = () => {
    const pageCount = Math.max(1, Math.ceil(filtered.length / pageSize));
    page = Math.min(page, pageCount - 1);
    const start = page * pageSize;
    $('instRows').innerHTML = filtered.slice(start, start + pageSize).map(row =>
      `<tr>${columns.map(({key}) => {
        const value = row[key];
        if (key === 'institute_name') {
          return `<td>${esc(value || '—')}<small class="inst-emis"> (${esc(row.emis_code || '')})</small></td>`;
        }
        const text = value === null || value === undefined ? '—' :
          (typeof value === 'number' ? nf(value) : esc(value));
        return `<td>${text}</td>`;
      }).join('')}</tr>`
    ).join('');
    $('instCount').textContent = `${nf(filtered.length)} institutes`;
    $('instPage').textContent = `Page ${page + 1} of ${pageCount}`;
    $('instPrev').disabled = page === 0;
    $('instNext').disabled = page >= pageCount - 1;
  };
  $('instSearch').addEventListener('input', event => {
    const query = event.target.value.trim().toLowerCase();
    filtered = rows.filter(row => [row.deo_name, row.institute_name, row.emis_code]
      .some(value => String(value || '').toLowerCase().includes(query)));
    page = 0;
    draw();
  });
  $('instPrev').addEventListener('click', () => { page--; draw(); });
  $('instNext').addEventListener('click', () => { page++; draw(); });
  draw();
}

/* ---------- hero board (right side of the top banner) ---------- */
function renderBoard(d){
  const dig = +d.total_main || 0, newN = +d.not_in_himmat || 0, recv = d.total_received ?? 39437;
  const tiles = [
    ['Digitized', dig, pc(dig, 34600), url('digitized')],
    ['New case', newN, pc(newN, dig), url('new_case')],
    ['Accounts created', d.bop_account_total, pc(d.bop_account_total, newN)],
    ['Cards distributed', d.carddistribute, pc(d.carddistribute, d.bop_account), url('cards')]
  ];
  $('khBoard').innerHTML = `<span class="kb-eb">Special education · live position</span>
    <b class="kb-big">${cnt(recv)}<small>students received</small></b>
    <div class="kb-grid">${tiles.map(([l, v, p, h]) => `<${h ? 'a' : 'div'} class="kb" ${h ? `href="${h}" target="_blank"` : ''}><small>${l}</small><b>${cnt(v)}</b><i><s style="--w:${p}%"></s></i></${h ? 'a' : 'div'}>`).join('')}</div>`;
  animate($('khBoard'), 'go-hero');
}

/* ---------- animation: count-up, then release CSS transitions ---------- */
function animate(root, goClass){
  goClass = goClass || 'go';
  const counters = [...root.querySelectorAll('[data-count]')];
  const show = (el, v) => { el.textContent = el.dataset.fmt === 'pct' ? Math.round(v) + '%' : nf(Math.round(v)); };
  if (RM) { root.classList.add('still', goClass); counters.forEach(el => show(el, +el.dataset.count)); requestAnimationFrame(() => root.classList.remove('still')); return; }
  root.classList.add('anim');
  counters.forEach(el => { el.textContent = el.dataset.fmt === 'pct' ? '0%' : '0'; });
  const t0 = performance.now(), DUR = 2000;
  (function tick(t){ const k = Math.min(1, (t - t0) / DUR), e = 1 - Math.pow(1 - k, 3); counters.forEach(el => show(el, +el.dataset.count * e)); if (k < 1) requestAnimationFrame(tick); })(t0);
  requestAnimationFrame(() => requestAnimationFrame(() => root.classList.add(goClass)));
}
function wire(root){
  root.querySelectorAll('[data-href]').forEach(b => b.addEventListener('click', () => window.open(b.dataset.href, '_blank')));
}
const fail = (id, msg) => { $(id).innerHTML = `<div class="errcard">${esc(msg)}</div>`; };
const getJson = u => fetch(u, {headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, credentials:'same-origin'}).then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); });

getJson(D.api.main).then(d => {
  $('dash').innerHTML = renderMain(d); wire($('dash')); animate($('dash'));
  renderBoard(d);
  $('stripInfo').textContent = nf(d.total_main) + ' students digitized';
}).catch(e => { console.error(e); fail('dash', 'Could not load the dashboard data. Please refresh the page.'); $('khBoard').innerHTML = ''; });

getJson(D.api.t1).then(d => { $('dashT1').innerHTML = renderT1(d); animate($('dashT1')); })
  .catch(e => { console.error(e); fail('dashT1', 'Could not load Transaction data. Please refresh the page.'); });

(function loadInstituteStats(attempt) {
  getJson(D.api.institute_stats).then(d => {
    if (d && d.building && (!d.rows || !d.rows.length)) {
      if (attempt < 8) {
        $('instituteStats').innerHTML = '<div class="ld"><i></i>Preparing institute statistics&hellip; retrying</div>';
        setTimeout(() => loadInstituteStats(attempt + 1), 5000);
        return;
      }
      throw new Error('Institute statistics still building');
    }
    if (!Array.isArray(d.rows)) throw new Error('Invalid institute stats response');
    renderInstituteStats(d.rows);
  }).catch(e => {
    console.error(e);
    if (attempt < 5) {
      setTimeout(() => loadInstituteStats(attempt + 1), 4000);
      return;
    }
    fail('instituteStats', 'Could not load institute statistics. Please refresh the page.');
  });
})(0);

/* segmented jump buttons + back-to-top */
document.querySelectorAll('.seg[data-go]').forEach(b => b.addEventListener('click', () => {
  document.querySelectorAll('.seg[data-go]').forEach(x => x.setAttribute('aria-pressed', x === b));
  const el = $(b.dataset.go); if (el) el.scrollIntoView({behavior: RM ? 'auto' : 'smooth', block:'start'});
}));
const toTopBtn = $('toTop');
addEventListener('scroll', () => { toTopBtn.hidden = scrollY < 600; }, {passive:true});
toTopBtn.addEventListener('click', () => scrollTo({top:0, behavior: RM ? 'auto' : 'smooth'}));

/* ---------- Not Disable list modal (data from the department Excel sheet) ---------- */
(function(){
  const rows = window.NE_ROWS || [], PER = 50;
  const headers = window.NE_HEADERS || [];
  const col = name => headers.indexOf(name);
  const genderCol = col('Gender'), districtCol = col('District');
  const certificateCol = col('Disability Certificate'), remarkCol = col('PITB Remars');
  const m = $('neModal'); let page = 0, view = rows, opener = null;
  const rs = $('neR');
  $('neHead').innerHTML = headers.map(header => `<th>${esc(header)}</th>`).join('');
  rs.innerHTML = '<option value="">All remarks</option>' + [...new Set(rows.map(r => r[remarkCol]).filter(Boolean))].sort().map(x => `<option value="${esc(x)}">${esc(x)}</option>`).join('');
  $('neStatTotal').textContent = nf(rows.length);
  $('neStatMale').textContent = nf(rows.filter(r => r[genderCol] === 'Male').length);
  $('neStatFemale').textContent = nf(rows.filter(r => r[genderCol] === 'Female').length);
  $('neStatCertificate').textContent = nf(rows.filter(r => r[certificateCol] === 'Yes').length);
  $('neStatDistricts').textContent = nf(new Set(rows.map(r => r[districtCol]).filter(Boolean)).size);
  const remarkCounts = rows.reduce((map, r) => {
    const remark = r[remarkCol] || 'No remark';
    map.set(remark, (map.get(remark) || 0) + 1);
    return map;
  }, new Map());
  $('neBreakdown').innerHTML = [...remarkCounts.entries()]
    .sort((a, b) => b[1] - a[1])
    .slice(0, 6)
    .map(([remark, count]) => `<span class="chipx" title="${esc(remark)}">${esc(remark)} <b>${nf(count)}</b></span>`)
    .join('');
  function filt(){
    const q = $('neQ').value.trim().toLowerCase(), rm = rs.value, gender = $('neC').value;
    view = rows.filter(r => (!rm || r[remarkCol] === rm) && (!gender || r[genderCol] === gender) && (!q || r.join(' ').toLowerCase().includes(q)));
    page = 0; draw();
  }
  function draw(){
    const pages = Math.max(1, Math.ceil(view.length / PER)); page = Math.min(page, pages - 1);
    $('neBody').innerHTML = view.slice(page * PER, page * PER + PER).map(r => '<tr>' + r.map(v => `<td>${esc(v)}</td>`).join('') + '</tr>').join('') || `<tr><td colspan="${headers.length}" class="hint">No students match.</td></tr>`;
    $('neCnt').textContent = nf(view.length) + ' of ' + nf(rows.length);
    $('nePg').textContent = 'Page ' + (page + 1) + ' of ' + pages;
    $('nePrev').disabled = page === 0; $('neNext').disabled = page >= pages - 1;
  }
  function open(){ opener = document.activeElement; m.hidden = false; document.body.style.overflow = 'hidden'; filt(); $('neQ').focus(); }
  function close(){ m.hidden = true; document.body.style.overflow = ''; if (opener) opener.focus(); }
  document.addEventListener('click', e => { if (e.target.closest('[data-ne-open]')) open(); });
  $('neClose').addEventListener('click', close);
  m.addEventListener('click', e => { if (e.target === m) close(); });
  addEventListener('keydown', e => { if (e.key === 'Escape' && !m.hidden) close(); });
  $('neQ').addEventListener('input', filt); rs.addEventListener('change', filt); $('neC').addEventListener('change', filt);
  $('nePrev').addEventListener('click', () => { page--; draw(); });
  $('neNext').addEventListener('click', () => { page++; draw(); });
  $('neCsv').addEventListener('click', () => {
    const q = v => '"' + String(v).replace(/"/g, '""') + '"';
    const csv = '\ufeff' + [headers, ...view].map(r => r.map(q).join(',')).join('\r\n');
    const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], {type:'text/csv;charset=utf-8'}));
    a.download = 'not_disable_students.csv'; a.click(); URL.revokeObjectURL(a.href);
  });
})();
})();
@endverbatim
</script>
</body>
</html>