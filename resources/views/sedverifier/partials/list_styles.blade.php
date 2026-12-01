{{-- Shared styles for verifier list pages (same tokens as the dashboard) --}}
<style>
:root{--bg:#eef1f5;--surface:#fff;--surface-2:#f6f8fa;--surface-3:#eceff3;--ink:#0d1b2a;--ink-2:#35475a;--muted:#5f6f80;--line:#e2e6eb;--brand:#146b45;--brand-deep:#0b3d2a;--brand-soft:#e4f3ea;--accent:#f2b705;--ok:#0f6a2f;--ok-bg:#dff3e5;--bad:#a32027;--bad-bg:#fde6e6;--warn:#7a4b00;--warn-bg:#fff0d3;--info:#17428a;--info-bg:#e2edfc;--font:'Inter','Segoe UI',system-ui,-apple-system,Roboto,Arial,sans-serif}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.5 var(--font);padding:18px}
.shell{max-width:1540px;margin:0 auto;background:var(--surface);border-radius:24px;padding:20px 32px 40px;box-shadow:0 12px 40px #0d1b2a26}
.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding-bottom:16px;border-bottom:1px solid var(--line)}
.top h1{margin:0;font-size:26px;font-weight:800;letter-spacing:-.02em}
.top small{display:block;color:var(--muted);font-size:13px;margin-top:2px}
.btn{display:inline-flex;align-items:center;min-height:40px;padding:8px 16px;border-radius:12px;border:1px solid #7c8898;background:#fff;color:var(--ink);font-weight:600;text-decoration:none}
.btn:hover{background:var(--surface-3)}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:18px 0}
.stat{border:1px solid var(--line);border-left:5px solid var(--c,var(--brand));border-radius:12px;padding:12px 16px;background:var(--surface-2)}
.stat b{display:block;font-size:28px;font-weight:900;letter-spacing:-.03em;line-height:1.1}
.stat small{font-size:12.5px;font-weight:700;color:var(--ink-2)}
.tools{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px}
.tools input{flex:1;min-width:240px;min-height:40px;border:1px solid #7c8898;border-radius:8px;padding:8px 12px;font:inherit}
.tw{overflow-x:auto;border:1px solid var(--line);border-radius:12px}
table{border-collapse:collapse;width:100%;font-size:14px}
th,td{border-bottom:1px solid var(--line);padding:10px 12px;text-align:left;vertical-align:top}
th{background:var(--surface-2);font-weight:700;white-space:nowrap;position:sticky;top:0}
tr:hover td{background:#fafcfb}
.pill{display:inline-block;border-radius:999px;padding:3px 12px;font-size:12px;font-weight:700;white-space:nowrap;background:var(--surface-3);color:var(--ink-2)}
.pill.ok{background:var(--ok-bg);color:var(--ok)}.pill.bad{background:var(--bad-bg);color:var(--bad)}
.pill.warn{background:var(--warn-bg);color:var(--warn)}.pill.info{background:var(--info-bg);color:var(--info)}
.sub{display:block;font-size:12px;color:var(--muted);margin-top:2px}
.empty{padding:40px 16px;text-align:center;color:var(--muted)}
.mono{font-variant-numeric:tabular-nums}
@media(max-width:560px){body{padding:6px}.shell{padding:14px;border-radius:18px}.top h1{font-size:21px}}
</style>