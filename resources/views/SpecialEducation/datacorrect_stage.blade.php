<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    :root { --nav:#0f3d68; --dark:#2f343f; --panel:#e9ecfa; --ok:#1e7e34; --bad:#c0392b; --line:#e3e6ee; }
    * { box-sizing: border-box; }
    body { margin:0; background:#fff; color:#1d2430; font:14px/1.5 "Inter", system-ui, "Segoe UI", Arial, sans-serif; }

    /* Top bar */
    .navbar { background:var(--nav); color:#fff; height:76px; padding:0 95px 0 95px; display:flex; align-items:center; justify-content:space-between; }
    .navbar .brand { font-weight:700; font-size:15px; }
    .avatar { width:38px; height:38px; border-radius:50%; background:#e8efff; color:#4a7bd8; display:flex; align-items:center; justify-content:center; font-size:14px; }

    /* Main panel */
    .panel { margin:27px 70px 40px; background:var(--panel); border:1.5px solid var(--dark); border-radius:26px; padding:40px 34px 34px; }
    .btn-back { display:inline-flex; align-items:center; gap:8px; background:var(--dark); color:#fff; border:0; border-radius:8px; padding:12px 20px; font:inherit; font-weight:600; cursor:pointer; }

    /* Title card */
    .title-card { max-width:1013px; margin:-8px auto 22px; background:#f1f2f5; border:1px solid var(--dark); border-radius:6px; text-align:center; padding:18px 12px; font-size:22px; font-weight:800; text-transform:uppercase; box-shadow:0 1px 3px rgba(0,0,0,.15); }
    .title-card i { color:#2f7be5; margin-right:12px; }

    /* Stat cards (also tabs) */
    .stats { display:flex; justify-content:center; gap:16px; flex-wrap:wrap; margin-bottom:34px; }
    .stat-card { width:194px; background:#fff; border:2px solid transparent; border-radius:10px; padding:22px 10px 18px; text-align:center; cursor:pointer; box-shadow:0 2px 8px rgba(30,40,80,.12); font:inherit; color:inherit; }
    .stat-card .n { font-size:30px; font-weight:700; line-height:1.1; }
    .stat-card .l { font-size:12.5px; text-transform:uppercase; margin-top:8px; color:#333; }
    .stat-card.active { border-color:var(--nav); }
    .c-wait .n { color:#e67e22; } .c-ok .n { color:#27ae60; } .c-bad .n { color:var(--bad); }

    /* DEO count chips */
    .chips { display:flex; justify-content:center; gap:10px; flex-wrap:wrap; margin:-14px 0 28px; font-size:13px; }
    .chips span { background:#fff; border-radius:999px; padding:4px 12px; box-shadow:0 1px 3px rgba(30,40,80,.12); }

    /* Toolbar */
    .toolbar { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:14px; }
    .search { width:292px; max-width:100%; border:1px solid var(--line); border-radius:4px; padding:12px 9px; font:inherit; font-size:16px; background:#fff; }
    .toolbar-right { display:flex; align-items:center; gap:14px; font-weight:600; }
    .btn-excel { display:inline-flex; align-items:center; gap:6px; background:var(--ok); color:#fff; text-decoration:none; border-radius:5px; padding:13px 18px; font-weight:600; }
    .btn-excel:hover { background:#17652a; }

    /* Table */
    .table-wrap { overflow-x:auto; background:#fff; }
    table { width:100%; border-collapse:collapse; min-width:820px; }
    thead th { background:var(--dark); color:#fff; font-weight:700; text-align:left; padding:19px 14px; white-space:nowrap; }
    tbody td { padding:12px 14px; border-bottom:1px solid var(--line); vertical-align:middle; }
    tbody tr.data-row:hover td { background:#f4f7fc; }
    td.empty-row { text-align:center; color:#666; padding:38px 14px; }
    td small { display:block; color:#6b7482; font-size:12px; }

    input.remarks { width:100%; min-width:160px; border:1px solid #cfd5e1; border-radius:5px; padding:7px 9px; font:inherit; }
    .actions { display:flex; gap:6px; white-space:nowrap; }
    .actions button { border:0; border-radius:5px; padding:7px 13px; font:inherit; font-weight:600; color:#fff; cursor:pointer; }
    .b-ok { background:var(--ok); } .b-bad { background:var(--bad); }
    .actions button:disabled { opacity:.5; cursor:not-allowed; }
    .pill { background:#fbe9e7; color:var(--bad); border-radius:999px; padding:2px 10px; font-size:12.5px; font-weight:500; }

    @media (max-width:900px) {
      .navbar { padding:0 20px; } .panel { margin:16px 10px 30px; padding:24px 14px; }
      .title-card { font-size:17px; }
    }
  </style>
</head>
<body>

<div class="navbar">
  <div class="brand">Disabled Persons Management System (DPMIS)</div>
  <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'SU', 0, 2)) }}</div>
</div>

<div class="panel">
  <button class="btn-back" onclick="history.back()"><i class="fa-solid fa-arrow-left"></i> Back</button>

  <div class="title-card"><i class="fa-solid fa-circle-check"></i>{{ $title }}</div>

  <div class="stats">
    <button class="stat-card c-wait active" data-tab="pending" onclick="showTab('pending')">
      <div class="n">{{ $pending->count() }}</div><div class="l">Pending</div>
    </button>
    <button class="stat-card c-ok" data-tab="processed" onclick="showTab('processed')">
      <div class="n">{{ $processed->count() }}</div><div class="l">{{ $role==='admin' ? 'Final Approved' : 'Approved' }}</div>
    </button>
    <button class="stat-card c-bad" data-tab="rejected" onclick="showTab('rejected')">
      <div class="n">{{ $rejected->count() }}</div><div class="l">Rejected</div>
    </button>
  </div>

  @if($role === 'deo')
  <div class="chips">
    <span>Verifier Approved: <b>{{ $counts['verifier_approved'] ?? 0 }}</b></span>
    <span>Pending (DEO): <b>{{ $counts['pending_deo'] ?? 0 }}</b></span>
    <span>DEO Approved: <b>{{ $counts['deo_approved'] ?? 0 }}</b></span>
    <span>Admin Final: <b>{{ $counts['admin_final'] ?? 0 }}</b></span>
    <span>Rejected: <b>{{ $counts['rejected'] ?? 0 }}</b></span>
  </div>
  @endif

  <div class="toolbar">
    <input type="search" id="search" class="search" placeholder="Search name / CNIC / school">
    <div class="toolbar-right">
      <span>Showing: <span id="showing">0</span> records</span>
      @isset($exportUrl)
        <a class="btn-excel" href="{{ $exportUrl }}"><i class="fa-solid fa-file-excel"></i> Download Excel</a>
      @endisset
    </div>
  </div>

  {{-- PENDING --}}
  <div class="table-wrap tab-pane" data-tab="pending">
    <table>
      <thead>
        <tr><th>ID</th><th>Name</th><th>CNIC</th><th>Phone</th><th>School</th><th>District</th>
            <th>Verifier / Date</th>@if($role==='admin')<th>DEO / Date</th>@endif<th>Remarks</th><th>Action</th></tr>
      </thead>
      <tbody>
        @forelse($pending as $r)
        <tr class="data-row" id="row-{{ $r->pwdpinfos_id }}">
          <td>{{ $r->pwdpinfos_id }}</td><td>{{ $r->name }}</td><td>{{ $r->cnic }}</td>
          <td>{{ $r->phone }}</td><td>{{ $r->school }}</td><td>{{ $r->district }}</td>
          <td>{{ $r->verifier_name }}<small>{{ $r->verifier_date }}</small></td>
          @if($role==='admin')<td>{{ $r->deo_name }}<small>{{ $r->deo_date }}</small></td>@endif
          <td><input type="text" class="remarks" id="rem-{{ $r->pwdpinfos_id }}" maxlength="255"></td>
          <td>
            <div class="actions">
              <button class="b-ok"  onclick="act({{ $r->pwdpinfos_id }}, 'approved', this)">Approve</button>
              <button class="b-bad" onclick="act({{ $r->pwdpinfos_id }}, 'rejected', this)">Reject</button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td class="empty-row" colspan="{{ $role==='admin' ? 10 : 9 }}">No records found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- APPROVED --}}
  <div class="table-wrap tab-pane" data-tab="processed" hidden>
    <table>
      <thead>
        <tr><th>ID</th><th>Name</th><th>CNIC</th><th>School</th><th>Verifier Date</th><th>DEO Date</th><th>Admin (Final) Date</th></tr>
      </thead>
      <tbody>
        @forelse($processed as $r)
        <tr class="data-row">
          <td>{{ $r->pwdpinfos_id }}</td><td>{{ $r->name }}</td><td>{{ $r->cnic }}</td><td>{{ $r->school }}</td>
          <td>{{ $r->verifier_date }}</td><td>{{ $r->deo_date }}</td><td>{{ $r->admin_date }}</td>
        </tr>
        @empty
        <tr><td class="empty-row" colspan="7">No records found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- REJECTED --}}
  <div class="table-wrap tab-pane" data-tab="rejected" hidden>
    <table>
      <thead>
        <tr><th>ID</th><th>Name</th><th>CNIC</th><th>School</th><th>Rejected By</th><th>Date</th><th>Remarks</th></tr>
      </thead>
      <tbody>
        @forelse($rejected as $r)
        <tr class="data-row">
          <td>{{ $r->pwdpinfos_id }}</td><td>{{ $r->name }}</td><td>{{ $r->cnic }}</td><td>{{ $r->school }}</td>
          <td><span class="pill">
            @if($r->stage==='verifier_rejected') Verifier ({{ $r->verifier_name }})
            @elseif($r->stage==='deo_rejected') DEO ({{ $r->deo_name }})
            @else Administrator ({{ $r->admin_name }}) @endif
          </span></td>
          <td>{{ $r->stage==='verifier_rejected' ? $r->verifier_date : ($r->stage==='deo_rejected' ? $r->deo_date : $r->admin_date) }}</td>
          <td>{{ $r->stage==='verifier_rejected' ? $r->verifier_remarks : ($r->stage==='deo_rejected' ? $r->deo_remarks : $r->admin_remarks) }}</td>
        </tr>
        @empty
        <tr><td class="empty-row" colspan="7">No records found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script>
const searchBox = document.getElementById('search');
const showing   = document.getElementById('showing');

function showTab(tab) {
  document.querySelectorAll('.tab-pane').forEach(p => p.hidden = p.dataset.tab !== tab);
  document.querySelectorAll('.stat-card').forEach(c => c.classList.toggle('active', c.dataset.tab === tab));
  applySearch();
}

function applySearch() {
  const q = searchBox.value.trim().toLowerCase();
  const pane = document.querySelector('.tab-pane:not([hidden])');
  let n = 0;
  pane.querySelectorAll('tbody tr.data-row').forEach(tr => {
    const match = tr.textContent.toLowerCase().includes(q);
    tr.style.display = match ? '' : 'none';
    if (match) n++;
  });
  showing.textContent = n;
}
searchBox.addEventListener('input', applySearch);
applySearch();

function act(id, action, btn) {
  if (!confirm(action === 'approved' ? 'Approve karna hai?' : 'Reject karna hai?')) return;
  const buttons = btn.closest('.actions').querySelectorAll('button');
  buttons.forEach(b => b.disabled = true);

  fetch(@json($actionUrl), {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json'
    },
    body: JSON.stringify({
      pwdpinfos_id: id,
      action: action,
      remarks: document.getElementById('rem-' + id).value
    })
  })
  .then(r => r.json().then(j => ({ok: r.ok, j})))
  .then(({ok, j}) => {
    alert(j.message);
    if (ok && j.success) location.reload();
    else buttons.forEach(b => b.disabled = false);
  })
  .catch(() => { alert('Server error'); buttons.forEach(b => b.disabled = false); });
}
</script>
</body>
</html>