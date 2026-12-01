{{-- Controller: SEDVerifierController@accountRejected  (passes $title, $rows, $backUrl) --}}
@php
    $stageMap = [
        'verifier_rejected' => ['Rejected by you', 'bad'],
        'deo_rejected'      => ['Rejected by DEO', 'warn'],
        'admin_rejected'    => ['Rejected by Admin', 'bad'],
    ];
    $byV = $rows->where('stage', 'verifier_rejected')->count();
    $byD = $rows->where('stage', 'deo_rejected')->count();
    $byA = $rows->where('stage', 'admin_rejected')->count();
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'Rejected Accounts' }} — SPED Verifier</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
@include('sedverifier.partials.list_styles')
</head>
<body>
<div class="shell">
  <div class="top">
    <div><h1>{{ $title ?? 'Rejected Accounts' }}</h1><small>Rejected accounts for your school, with remarks from each level.</small></div>
    <a class="btn" href="{{ $backUrl ?? route('sed.verifier.dashboard') }}">Back to dashboard</a>
  </div>

  <div class="stats">
    <div class="stat" style="--c:#c62f35"><b>{{ number_format($rows->count()) }}</b><small>Total rejected</small></div>
    <div class="stat" style="--c:#c62f35"><b>{{ number_format($byV) }}</b><small>Rejected by you</small></div>
    <div class="stat" style="--c:#d98b00"><b>{{ number_format($byD) }}</b><small>Rejected by DEO</small></div>
    <div class="stat" style="--c:#7b2a99"><b>{{ number_format($byA) }}</b><small>Rejected by Admin</small></div>
  </div>

  <div class="tools">
    <input id="q" type="search" placeholder="Search by name, CNIC, or phone" aria-label="Search">
  </div>

  <div class="tw">
    <table id="tbl">
      <thead><tr>
        <th>#</th><th>Student</th><th>Account holder</th><th>CNIC</th><th>Phone</th><th>District</th><th>Status</th><th>Remarks</th>
      </tr></thead>
      <tbody>
      @forelse ($rows as $i => $r)
        @php [$label, $cls] = $stageMap[$r->stage] ?? [$r->stage, '']; @endphp
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><b>{{ $r->student_name ?: 'N/A' }}</b><span class="sub">{{ $r->school }}</span></td>
          <td>{{ $r->account_holder_name ?: 'N/A' }}</td>
          <td class="mono">{{ $r->cnic }}</td>
          <td class="mono">{{ $r->phone }}</td>
          <td>{{ $r->district }}</td>
          <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
          <td>
            @if ($r->verifier_name)<span class="sub"><b>Verifier</b> ({{ $r->verifier_name }}, {{ $r->verifier_date ?: '—' }}): {{ $r->verifier_remarks ?: 'No remarks' }}</span>@endif
            @if ($r->deo_name)<span class="sub"><b>DEO</b> ({{ $r->deo_name }}, {{ $r->deo_date ?: '—' }}): {{ $r->deo_remarks ?: 'No remarks' }}</span>@endif
            @if ($r->admin_name)<span class="sub"><b>Admin</b> ({{ $r->admin_name }}, {{ $r->admin_date ?: '—' }}): {{ $r->admin_remarks ?: 'No remarks' }}</span>@endif
          </td>
        </tr>
      @empty
        <tr><td colspan="8" class="empty">No rejected accounts found.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
<script>
document.getElementById('q').addEventListener('input', function () {
  var v = this.value.toLowerCase();
  document.querySelectorAll('#tbl tbody tr').forEach(function (tr) {
    tr.style.display = tr.textContent.toLowerCase().indexOf(v) > -1 ? '' : 'none';
  });
});
</script>
</body>
</html>