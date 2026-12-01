<script>
@verbatim
window.approvalCard = function (d, role) {
  const R = Object.assign({}, window.DEO && window.DEO.routes, window.DEO && window.DEO.api);
  const adm = role === 'admin';
  const nf = v => Number(v || 0).toLocaleString();
  const cnt = v => `<span class="num" data-count="${+v || 0}" data-fmt="int">${nf(v)}</span>`;
  const g = k => +d[k] || 0;

  /* Link of each stage list.
     admin -> {ap_base}/{stage}        e.g. /sed/approval/deo_rejected
     deo   -> {ap_list}?stage={stage}  (only that DEO's own schools)
     Stage keys: verifier_approved, verifier_rejected, pending_deo, deo_approved, deo_rejected,
                 pending_admin, admin_approved, admin_rejected, all_rejected */
  const L = key => {
    if (adm) return R.ap_base ? R.ap_base + '/' + key : null;
    return R.ap_list ? R.ap_list + '?stage=' + key : null;
  };

  const tile = t => {
    const el = t.href ? 'a' : 'div';
    return `<${el} class="ht" ${t.href ? `href="${t.href}" target="_blank"` : ''} style="--c:${t.c}">
      <b>${cnt(t.v)}</b><small>${t.l}</small><span class="pc">${t.s}</span></${el}>`;
  };
  const card = (n, step, title, sub, tag, tiles) => `
    <section class="card" style="--n:${n}">
      <div class="ch"><div><h3><span class="chipx" style="margin-right:8px">Step ${step}</span>${title}</h3><span class="sub">${sub}</span></div><span class="tag">${tag}</span></div>
      <div class="health h2">${tiles.map(tile).join('')}</div>
    </section>`;

  const verifier = card(5, 1, 'Verifier', 'School verifier decision on opened accounts',
    nf(g('ap_verifier_approved') + g('ap_verifier_rejected')) + ' decided', [
      {l: 'Approved by Verifier', v: g('ap_verifier_approved'), c: '#1e8e3e', href: L('verifier_approved'), s: 'Open the list'},
      {l: 'Rejected by Verifier', v: g('ap_verifier_rejected'), c: '#c62f35', href: L('verifier_rejected'), s: 'Open the list'}
    ]);

  const deo = card(5, 2, 'DEO', 'District Education Officer decision',
    nf(g('ap_pending_deo')) + ' awaiting DEO', [
      {l: 'Pending at DEO',  v: g('ap_pending_deo'),  c: '#d98b00', href: L('pending_deo'),  s: 'Open the list'},
      {l: 'Approved by DEO', v: g('ap_deo_approved'), c: '#2f6fd0', href: L('deo_approved'), s: 'Open the list'},
      {l: 'Rejected by DEO', v: g('ap_deo_rejected'), c: '#c62f35', href: L('deo_rejected'), s: 'Open the list'}
    ]);

  const admin = card(5, 3, 'Administrator (Final)', 'Final approval for top-up',
    adm ? nf(g('ap_pending_admin')) + ' awaiting you' : nf(g('ap_admin_approved')) + ' final approved', [
      {l: 'Pending at Administrator',
       v: adm ? g('ap_pending_admin') : Math.max(0, g('ap_deo_approved') - g('ap_admin_approved') - g('ap_admin_rejected')),
       c: '#d98b00', href: adm ? R.director_accounts : L('pending_admin'), s: adm ? 'Open to approve / reject' : 'Open the list'},
      {l: 'Final Approved', v: g('ap_admin_approved'), c: '#1e8e3e', href: L('admin_approved'), s: 'Open the list'},
      {l: 'Rejected by Administrator', v: g('ap_admin_rejected'), c: '#c62f35', href: L('admin_rejected'), s: 'Open the list'}
    ]);

  const totalRej = adm ? g('ap_total_rejected') : g('ap_verifier_rejected') + g('ap_deo_rejected') + g('ap_admin_rejected');
  const overview = adm && R.ap_overview
    ? ` &middot; <a class="lnk" href="${R.ap_overview}" target="_blank"><b>View all approvals</b></a>` : '';

  return `<div class="pagehead sect" style="margin-bottom:0"><div class="ph-l">
      <span class="eyebrow">Account approval &middot; Top-up</span>
      <h2>Approval Flow</h2>
      <span class="hint">Verifier &rarr; DEO &rarr; Administrator. Total rejected at any level: <a class="lnk" href="${L('all_rejected') || '#'}" target="_blank"><b>${nf(totalRej)}</b></a>${overview}</span>
    </div></div>
    <div class="row3" style="--n:5">${verifier}${deo}${admin}</div>`;
};
@endverbatim
</script>