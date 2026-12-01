{{-- Generic approval list (DEO + Administrator). Receives $title, $rows, $backUrl --}}
@php
    $stageMap = [
        'verifier_approved' => ['Pending at DEO', 'warn'],
        'verifier_rejected' => ['Rejected by Verifier', 'bad'],
        'deo_approved'      => ['Pending at Administrator', 'info'],
        'deo_rejected'      => ['Rejected by DEO', 'warn'],
        'admin_approved'    => ['Final approved', 'ok'],
        'admin_rejected'    => ['Rejected by Administrator', 'bad'],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'Approvals' }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
@include('sedverifier.partials.list_styles')
</head>
<body>
<div class="shell">
  <div class="top">
    <div><h1>{{ $title ?? 'Approvals' }}</h1><small>{{ number_format($rows->count()) }} {{ \Illuminate\Support\Str::plural('account', $rows->count()) }} in this list.</small></div>
    <a class="btn" href="{{ $backUrl ?? url()->previous() }}">Back to dashboard</a>
  </div>

  <div class="tools" style="margin-top:16px"><input id="q" type="search" placeholder="Search by name, CNIC, or phone" aria-label="Search"></div>

  <div class="tw">
    <table id="tbl">
      <thead><tr><th>#</th><th>Student</th><th>Account holder</th><th>CNIC</th><th>Phone</th><th>District</th><th>Status</th><th>Verifier</th><th>DEO</th><th>Administrator</th></tr></thead>
      <tbody>
      @forelse ($rows as $i => $r)
        @php [$label, $cls] = $stageMap[$r->stage] ?? [$r->stage, '']; @endphp
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><b>{{ $r->student_name ?: 'N/A' }}</b><span class="sub">{{ $r->school }}</span></td>
          <td>{{ $r->account_holder_name ?: 'N/A' }}@if(!empty($r->beneficiary_status))<span class="sub">{{ ucfirst($r->beneficiary_status) }}</span>@endif</td>
          <td class="mono">{{ $r->cnic }}</td>
          <td class="mono">{{ $r->phone }}</td>
          <td>{{ $r->district }}</td>
          <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
          <td>@if($r->verifier_name){{ $r->verifier_name }}<span class="sub">{{ $r->verifier_date }}{{ $r->verifier_remarks ? ' · '.$r->verifier_remarks : '' }}</span>@else — @endif</td>
          <td>@if($r->deo_name){{ $r->deo_name }}<span class="sub">{{ $r->deo_date }}{{ $r->deo_remarks ? ' · '.$r->deo_remarks : '' }}</span>@else — @endif</td>
          <td>@if($r->admin_name){{ $r->admin_name }}<span class="sub">{{ $r->admin_date }}{{ $r->admin_remarks ? ' · '.$r->admin_remarks : '' }}</span>@else — @endif</td>
        </tr>
      @empty
        <tr><td colspan="10" class="empty">No accounts in this list.</td></tr>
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