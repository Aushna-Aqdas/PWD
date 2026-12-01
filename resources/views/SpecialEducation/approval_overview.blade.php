{{-- Administrator: every decision taken by Verifier, DEO and Administrator. Receives $title, $rows, $backUrl --}}
@php
    $dec = function ($r) {
        $v = $r->stage === 'verifier_rejected' ? 'rejected' : 'approved';
        $d = $r->stage === 'deo_rejected' ? 'rejected'
           : (in_array($r->stage, ['deo_approved', 'admin_approved', 'admin_rejected']) ? 'approved' : 'none');
        $a = $r->stage === 'admin_approved' ? 'approved' : ($r->stage === 'admin_rejected' ? 'rejected' : 'none');
        return [$v, $d, $a];
    };
    $c = ['va' => 0, 'vr' => 0, 'da' => 0, 'dr' => 0, 'aa' => 0, 'ar' => 0];
    foreach ($rows as $r) {
        [$v, $d, $a] = $dec($r);
        $v === 'approved' ? $c['va']++ : $c['vr']++;
        if ($d === 'approved') $c['da']++; if ($d === 'rejected') $c['dr']++;
        if ($a === 'approved') $c['aa']++; if ($a === 'rejected') $c['ar']++;
    }
    $chips = [
        ['all',  'All',                    $rows->count()],
        ['v:approved', 'Accepted by Verifier', $c['va']],
        ['v:rejected', 'Rejected by Verifier', $c['vr']],
        ['d:approved', 'Accepted by DEO',      $c['da']],
        ['d:rejected', 'Rejected by DEO',      $c['dr']],
        ['a:approved', 'Final accepted',       $c['aa']],
        ['a:rejected', 'Final rejected',       $c['ar']],
    ];
    $stageMap = [
        'verifier_approved' => ['Pending at DEO', 'warn'],
        'verifier_rejected' => ['Rejected by Verifier', 'bad'],
        'deo_approved'      => ['Pending at Administrator', 'info'],
        'deo_rejected'      => ['Rejected by DEO', 'warn'],
        'admin_approved'    => ['Final accepted', 'ok'],
        'admin_rejected'    => ['Final rejected', 'bad'],
    ];
    $pill = fn ($x) => $x === 'approved' ? ['Accepted', 'ok'] : ($x === 'rejected' ? ['Rejected', 'bad'] : ['—', '']);
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'All Approvals' }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
@include('sedverifier.partials.list_styles')
<style>
.chips{display:flex;gap:6px;flex-wrap:wrap;margin:16px 0 10px}
.chip{display:inline-flex;gap:8px;align-items:center;min-height:38px;padding:5px 14px;border-radius:999px;border:1px solid var(--line);background:#fff;font:inherit;font-weight:700;color:var(--ink-2);cursor:pointer}
.chip span{background:var(--surface-3);border-radius:999px;padding:0 9px;font-size:12px}
.chip:hover{background:var(--brand-soft)}
.chip[aria-pressed=true]{background:var(--brand);border-color:var(--brand);color:#fff}
.chip[aria-pressed=true] span{background:#fff;color:var(--ink)}
.lv{display:flex;flex-direction:column;gap:4px;min-width:150px}
</style>
</head>
<body>
<div class="shell">
  <div class="top">
    <div><h1>{{ $title ?? 'All Approvals' }}</h1><small>Every accept and reject by the Verifier, the DEO and the Administrator.</small></div>
    <a class="btn" href="{{ $backUrl ?? url()->previous() }}">Back to dashboard</a>
  </div>

  <div class="chips" role="group" aria-label="Filter">
    @foreach ($chips as [$key, $label, $n])
      <button type="button" class="chip" data-f="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}">{{ $label }} <span>{{ number_format($n) }}</span></button>
    @endforeach
  </div>

  <div class="tools"><input id="q" type="search" placeholder="Search by name, CNIC, or phone" aria-label="Search"></div>

  <div class="tw">
    <table id="tbl">
      <thead><tr><th>#</th><th>Student</th><th>Account holder</th><th>CNIC</th><th>Phone</th><th>District</th><th>Verifier</th><th>DEO</th><th>Administrator</th><th>Current status</th></tr></thead>
      <tbody>
      @forelse ($rows as $i => $r)
        @php
            [$v, $d, $a] = $dec($r);
            [$vl, $vc] = $pill($v); [$dl, $dc] = $pill($d); [$al, $ac] = $pill($a);
            [$sl, $sc] = $stageMap[$r->stage] ?? [$r->stage, ''];
        @endphp
        <tr data-v="{{ $v }}" data-d="{{ $d }}" data-a="{{ $a }}">
          <td>{{ $i + 1 }}</td>
          <td><b>{{ $r->student_name ?: 'N/A' }}</b><span class="sub">{{ $r->school }}</span></td>
          <td>{{ $r->account_holder_name ?: 'N/A' }}@if(!empty($r->beneficiary_status))<span class="sub">{{ ucfirst($r->beneficiary_status) }}</span>@endif</td>
          <td class="mono">{{ $r->cnic }}</td>
          <td class="mono">{{ $r->phone }}</td>
          <td>{{ $r->district }}</td>
          <td><div class="lv"><span class="pill {{ $vc }}">{{ $vl }}</span>@if($r->verifier_name)<span class="sub">{{ $r->verifier_name }} · {{ $r->verifier_date }}{{ $r->verifier_remarks ? ' · '.$r->verifier_remarks : '' }}</span>@endif</div></td>
          <td><div class="lv"><span class="pill {{ $dc }}">{{ $dl }}</span>@if($r->deo_name)<span class="sub">{{ $r->deo_name }} · {{ $r->deo_date }}{{ $r->deo_remarks ? ' · '.$r->deo_remarks : '' }}</span>@endif</div></td>
          <td><div class="lv"><span class="pill {{ $ac }}">{{ $al }}</span>@if($r->admin_name)<span class="sub">{{ $r->admin_name }} · {{ $r->admin_date }}{{ $r->admin_remarks ? ' · '.$r->admin_remarks : '' }}</span>@endif</div></td>
          <td><span class="pill {{ $sc }}">{{ $sl }}</span></td>
        </tr>
      @empty
        <tr><td colspan="10" class="empty">No approval decisions yet.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
<script>
(function () {
  var f = 'all', rows = document.querySelectorAll('#tbl tbody tr[data-v]'), q = document.getElementById('q');
  function apply() {
    var t = q.value.toLowerCase();
    rows.forEach(function (tr) {
      var ok = true;
      if (f !== 'all') { var p = f.split(':'); ok = tr.getAttribute('data-' + p[0]) === p[1]; }
      if (ok && t) ok = tr.textContent.toLowerCase().indexOf(t) > -1;
      tr.style.display = ok ? '' : 'none';
    });
  }
  document.querySelectorAll('.chip').forEach(function (b) {
    b.addEventListener('click', function () {
      f = b.dataset.f;
      document.querySelectorAll('.chip').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      apply();
    });
  });
  q.addEventListener('input', apply);
})();
</script>
</body>
</html>