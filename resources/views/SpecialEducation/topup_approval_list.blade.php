{{-- DEO controller: accountApprovalsDeo. Receives $title,$tab,$rows,$counts,$showAction,$actionUrl,$baseUrl --}}
@php
    $rejTotal = ($counts['verifier_rejected'] ?? 0) + ($counts['deo_rejected'] ?? 0) + ($counts['admin_rejected'] ?? 0);
    $tabs = [
        'pending'  => ['Pending with DEO', $counts['pending_deo'] ?? 0],
        'approved' => ['Approved by DEO',  max(0, ($counts['deo_approved'] ?? 0) - ($counts['admin_rejected'] ?? 0))],
        'rejected' => ['Rejected',         $rejTotal],
    ];
    $stageMap = [
        'verifier_approved' => ['Awaiting your decision', 'warn'],
        'deo_approved'      => ['Sent to Administrator', 'info'],
        'admin_approved'    => ['Final approved', 'ok'],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Account Approvals' }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
@include('sedverifier.partials.list_styles')
<style>
.tabs{display:flex;gap:6px;flex-wrap:wrap;margin:16px 0}
.tab{display:inline-flex;gap:8px;align-items:center;min-height:40px;padding:6px 16px;border-radius:999px;background:var(--surface-3);color:var(--ink-2);font-weight:700;text-decoration:none}
.tab.on{background:var(--brand);color:#fff}
.tab span{background:#fff;color:var(--ink);border-radius:999px;padding:0 9px;font-size:12px}
.act{display:flex;gap:6px}
.abtn{min-height:34px;padding:4px 14px;border-radius:8px;font:inherit;font-weight:700;cursor:pointer;border:1px solid}
.abtn.ap{background:#fff;color:var(--ok);border-color:var(--ok)}.abtn.ap:hover{background:var(--ok-bg)}
.abtn.rj{background:#fff;color:var(--bad);border-color:var(--bad)}.abtn.rj:hover{background:var(--bad-bg)}
.abtn:disabled{opacity:.5;cursor:wait}
#toast{position:fixed;top:20px;right:20px;z-index:50;padding:12px 18px;border-radius:12px;color:#fff;font-weight:700;display:none;max-width:420px}
#toast.ok{background:#1e8e3e}#toast.bad{background:#c62f35}
</style>
</head>
<body>
<div class="shell">
  <div class="top">
    <div><h1>{{ $title ?? 'Account Approvals' }}</h1><small>Accounts approved by the verifier, waiting for your decision before the Administrator.</small></div>
    <a class="btn" href="{{ route('sed.district.dashboard') }}">Back to dashboard</a>
  </div>

  <div class="tabs">
    @foreach ($tabs as $key => [$lbl, $n])
      <a class="tab {{ $tab === $key ? 'on' : '' }}" href="{{ $baseUrl }}?tab={{ $key }}">{{ $lbl }} <span>{{ number_format($n) }}</span></a>
    @endforeach
  </div>

  <div class="tools"><input id="q" type="search" placeholder="Search by name, CNIC, or phone" aria-label="Search"></div>

  <div class="tw">
    <table id="tbl">
      <thead><tr>
        <th>#</th><th>Student</th><th>Account holder</th><th>CNIC</th><th>Phone</th><th>District</th><th>Verifier</th><th>Status</th>@if($showAction)<th>Action</th>@endif
      </tr></thead>
      <tbody>
      @forelse ($rows as $i => $r)
        @php [$label, $cls] = $stageMap[$r->stage] ?? [$r->stage, '']; @endphp
        <tr data-id="{{ $r->pwdpinfos_id }}">
          <td>{{ $i + 1 }}</td>
          <td><b>{{ $r->student_name ?: 'N/A' }}</b><span class="sub">{{ $r->school }}</span></td>
          <td>{{ $r->account_holder_name ?: 'N/A' }}<span class="sub">{{ ucfirst($r->beneficiary_status) }}</span></td>
          <td class="mono">{{ $r->cnic }}</td>
          <td class="mono">{{ $r->phone }}</td>
          <td>{{ $r->district }}<span class="sub">{{ $r->tehsil }}</span></td>
          <td>{{ $r->verifier_name ?: '—' }}<span class="sub">{{ $r->verifier_date }}{{ $r->verifier_remarks ? ' · '.$r->verifier_remarks : '' }}</span></td>
          <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
          @if ($showAction)
          <td><div class="act">
            <button class="abtn ap" type="button" data-act="approved">Approve</button>
            <button class="abtn rj" type="button" data-act="rejected">Reject</button>
          </div></td>
          @endif
        </tr>
      @empty
        <tr><td colspan="{{ $showAction ? 9 : 8 }}" class="empty">No accounts in this list.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
<div id="toast" role="status"></div>
<script>
var URL_ACTION = @json($actionUrl);
var CSRF = document.querySelector('meta[name=csrf-token]').content;
function toast(msg, ok){var t=document.getElementById('toast');t.textContent=msg;t.className=ok?'ok':'bad';t.style.display='block';setTimeout(function(){t.style.display='none'},3500);}
document.getElementById('q').addEventListener('input', function () {
  var v = this.value.toLowerCase();
  document.querySelectorAll('#tbl tbody tr').forEach(function (tr) {
    tr.style.display = tr.textContent.toLowerCase().indexOf(v) > -1 ? '' : 'none';
  });
});
document.querySelectorAll('.abtn').forEach(function (b) {
  b.addEventListener('click', function () {
    var tr = b.closest('tr'), act = b.dataset.act;
    var remarks = prompt(act === 'approved' ? 'Remarks (optional):' : 'Reason for rejection:');
    if (remarks === null) return;
    if (act === 'rejected' && !remarks.trim()) { toast('Please enter a reason for rejection.', false); return; }
    tr.querySelectorAll('.abtn').forEach(function (x) { x.disabled = true; });
    fetch(URL_ACTION, {
      method: 'POST',
      headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
      body: JSON.stringify({pwdpinfos_id: tr.dataset.id, action: act, remarks: remarks})
    }).then(function (r) { return r.json().then(function (j) { return {ok:r.ok, j:j}; }); })
    .then(function (x) {
      if (x.ok && x.j.success) { toast(x.j.message, true); tr.remove(); }
      else { toast((x.j && x.j.message) || 'Something went wrong.', false); tr.querySelectorAll('.abtn').forEach(function (y) { y.disabled = false; }); }
    }).catch(function () { toast('Network error. Please try again.', false); tr.querySelectorAll('.abtn').forEach(function (y) { y.disabled = false; }); });
  });
});
</script>
</body>
</html>