{{-- Controller: SEDVerifierController@approvedAccounts  (passes $rows) --}}
@php
    $stageMap = [
        'verifier_approved' => ['At DEO', 'warn'],
        'deo_approved'      => ['DEO approved', 'info'],
        'admin_approved'    => ['Final approved', 'ok'],
        'deo_rejected'      => ['Rejected by DEO', 'bad'],
        'admin_rejected'    => ['Rejected by Admin', 'bad'],
    ];
    $total   = $rows->count();
    $atDeo   = $rows->where('stage', 'verifier_approved')->count();
    $deoOk   = $rows->whereIn('stage', ['deo_approved', 'admin_approved'])->count();
    $final   = $rows->where('stage', 'admin_approved')->count();
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Approved Accounts — SPED Verifier</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
@include('sedverifier.partials.list_styles')
</head>
<body>
<div class="shell">
  <div class="top">
    <div><h1>Approved accounts</h1><small>Accounts you approved for the top-up, with their progress at DEO and Administrator.</small></div>
    <a class="btn" href="{{ route('sed.verifier.dashboard') }}">Back to dashboard</a>
  </div>

  <div class="stats">
    <div class="stat" style="--c:#1e8e3e"><b>{{ number_format($total) }}</b><small>Approved by you</small></div>
    <div class="stat" style="--c:#d98b00"><b>{{ number_format($atDeo) }}</b><small>Pending at DEO</small></div>
    <div class="stat" style="--c:#2f6fd0"><b>{{ number_format($deoOk) }}</b><small>DEO approved</small></div>
    <div class="stat" style="--c:#146b45"><b>{{ number_format($final) }}</b><small>Final approved</small></div>
  </div>

  <div class="tools">
    <input id="q" type="search" placeholder="Search by name, CNIC, or phone" aria-label="Search">
  </div>

  <div class="tw">
    <table id="tbl">
      <thead><tr>
        <th>#</th><th>Student</th><th>Account holder</th><th>CNIC</th><th>Phone</th><th>School</th><th>Approved on</th><th>Status</th>
      </tr></thead>
      <tbody>
      @forelse ($rows as $i => $r)
        @php [$label, $cls] = $stageMap[$r->stage] ?? [$r->stage, '']; @endphp
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><b>{{ $r->student_name ?: 'N/A' }}</b></td>
          <td>{{ $r->account_holder_name ?: 'N/A' }}</td>
          <td class="mono">{{ $r->cnic }}</td>
          <td class="mono">{{ $r->phone }}</td>
          <td>{{ $r->school ?: 'N/A' }}</td>
          <td class="mono">{{ $r->verifier_date ?: '—' }}</td>
          <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
        </tr>
      @empty
        <tr><td colspan="8" class="empty">No approved accounts yet. Approve accounts from the Accounts opened page and they will appear here.</td></tr>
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