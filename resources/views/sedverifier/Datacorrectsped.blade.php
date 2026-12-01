@extends('frontside.layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

    .dc-wrap {
        font-family: 'Sora', sans-serif;
        min-height: calc(100vh - 64px);
        background: linear-gradient(160deg, #0f2035 0%, #122840 45%, #1a3c5e 100%);
        padding: clamp(24px, 4vw, 56px);
        color: #fff;
    }
    .dc-inner { max-width: 1440px; margin: 0 auto; }

    .dc-back {
        display: inline-flex; align-items: center; gap: 6px;
        color: rgba(255,255,255,.55); text-decoration: none; font-size: .8rem; margin-bottom: 18px;
    }
    .dc-back:hover { color: #fff; text-decoration: none; }

    .dc-title { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; letter-spacing: -.02em; margin-bottom: 6px; }
    .dc-sub   { font-size: .88rem; color: rgba(255,255,255,.55); max-width: 640px; line-height: 1.6; margin-bottom: 26px; }

    /* stats */
    .dc-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 26px; }
    .dc-stat {
        background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1);
        border-radius: 14px; padding: 16px 20px;
    }
    .dc-stat-label { font-size: .72rem; color: rgba(255,255,255,.5); margin-bottom: 6px; }
    .dc-stat-num   { font-size: 1.9rem; font-weight: 800; line-height: 1; }
    .dc-stat.pending  .dc-stat-num { color: #fdba74; }
    .dc-stat.approved .dc-stat-num { color: #4ade80; }
    .dc-stat.rejected .dc-stat-num { color: #f87171; }

    /* toolbar */
    .dc-toolbar { display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-bottom: 14px; }
    .dc-tabs { display: flex; gap: 6px; background: rgba(255,255,255,.05); padding: 4px; border-radius: 12px; }
    .dc-tab {
        border: 0; background: transparent; color: rgba(255,255,255,.6);
        font-family: inherit; font-size: .82rem; font-weight: 600;
        padding: 8px 18px; border-radius: 9px; cursor: pointer;
    }
    .dc-tab.active { background: #2d6a9f; color: #fff; }
    .dc-search {
        background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
        border-radius: 10px; color: #fff; font-family: inherit; font-size: .84rem;
        padding: 9px 14px; min-width: 260px; outline: none;
    }
    .dc-search:focus { border-color: #3d82bf; }
    .dc-search::placeholder { color: rgba(255,255,255,.35); }

    /* table */
    .dc-table-box {
        background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1);
        border-radius: 16px; overflow-x: auto;
    }
    .dc-table { width: 100%; border-collapse: collapse; font-size: .82rem; min-width: 1100px; }
    .dc-table th {
        text-align: left; padding: 13px 14px; font-size: .72rem; font-weight: 600;
        color: rgba(255,255,255,.5); border-bottom: 1px solid rgba(255,255,255,.1);
        background: rgba(0,0,0,.15); white-space: nowrap;
    }
    .dc-table td { padding: 12px 14px; border-bottom: 1px solid rgba(255,255,255,.05); vertical-align: middle; }
    .dc-table tr:hover td { background: rgba(255,255,255,.03); }
    .dc-mono { font-family: 'JetBrains Mono', monospace; font-size: .78rem; }
    .dc-empty { text-align: center; padding: 48px 16px !important; color: rgba(255,255,255,.4); }

    .dc-pill { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 600; border: 1px solid; }
    .dc-pill.self     { background: rgba(125,196,248,.12); border-color: rgba(125,196,248,.3); color: #7dc4f8; }
    .dc-pill.guardian { background: rgba(240,192,96,.12);  border-color: rgba(240,192,96,.3);  color: #f0c060; }
    .dc-pill.approved { background: rgba(34,197,94,.12);   border-color: rgba(34,197,94,.3);   color: #4ade80; }
    .dc-pill.rejected { background: rgba(239,68,68,.12);   border-color: rgba(239,68,68,.3);   color: #f87171; }

    .dc-actions { display: flex; gap: 8px; }
    .dc-btn {
        border: 1px solid; font-family: inherit; font-size: .76rem; font-weight: 700;
        padding: 7px 14px; border-radius: 9px; cursor: pointer; transition: background .2s;
    }
    .dc-btn.approve { background: rgba(34,197,94,.15); border-color: rgba(34,197,94,.45); color: #4ade80; }
    .dc-btn.approve:hover { background: rgba(34,197,94,.3); }
    .dc-btn.reject  { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.4); color: #f87171; }
    .dc-btn.reject:hover  { background: rgba(239,68,68,.28); }
    .dc-btn:disabled { opacity: .45; cursor: not-allowed; }

    .dc-panel { display: none; }
    .dc-panel.active { display: block; }

    /* toast */
    .dc-toast {
        position: fixed; top: 90px; right: 24px; z-index: 9999;
        padding: 13px 22px; border-radius: 14px; font-size: .85rem; font-weight: 500; color: #fff;
        box-shadow: 0 20px 40px -12px rgba(0,0,0,.4); border: 1px solid rgba(255,255,255,.2);
    }
    .dc-toast.ok  { background: rgba(22,163,74,.95); }
    .dc-toast.err { background: rgba(220,38,38,.95); }

    @media (max-width: 700px) {
        .dc-stats { grid-template-columns: 1fr; }
        .dc-search { min-width: 0; width: 100%; }
    }
</style>

<div class="dc-wrap">
<div class="dc-inner">

    <a href="{{ route('sed.verifier.dashboard') }}" class="dc-back">← Back to dashboard</a>

    <h1 class="dc-title">Data Correct SPED</h1>
    <p class="dc-sub">
        Students whose data passes all checks but are not yet registered with BOP.
        Approve to send the record to BOP registration, or reject to remove it from this list.
    </p>

    <div class="dc-stats">
        <div class="dc-stat pending">
            <div class="dc-stat-label">Pending review</div>
            <div class="dc-stat-num" id="statPending">{{ number_format($pendingCount) }}</div>
        </div>
        <div class="dc-stat approved">
            <div class="dc-stat-label">Approved</div>
            <div class="dc-stat-num" id="statApproved">{{ number_format($approvedCount) }}</div>
        </div>
        <div class="dc-stat rejected">
            <div class="dc-stat-label">Rejected</div>
            <div class="dc-stat-num" id="statRejected">{{ number_format($rejectedCount) }}</div>
        </div>
    </div>

    <div class="dc-toolbar">
        <div class="dc-tabs">
            <button type="button" class="dc-tab active" data-tab="pending">Pending</button>
            <button type="button" class="dc-tab" data-tab="processed">Processed</button>
        </div>
        <input type="text" id="dcSearch" class="dc-search" placeholder="Search name, CNIC or phone">
    </div>

    {{-- ── Pending ── --}}
    <div class="dc-panel active" id="panel-pending">
        <div class="dc-table-box">
            <table class="dc-table" id="tablePending">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Account holder</th>
                        <th>Father / spouse</th>
                        <th>CNIC</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>CNIC issue date</th>
                        <th>Type</th>
                        <th>District / Tehsil</th>
                        <th>School</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($pending as $i => $row)
                    <tr id="row-{{ $row->pwdpinfos_id }}">
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->father_spouse_name }}</td>
                        <td class="dc-mono">{{ $row->cnic }}</td>
                        <td class="dc-mono">{{ $row->phone }}</td>
                        <td>{{ $row->gender }}</td>
                        <td class="dc-mono">{{ $row->dob }}</td>
                        <td class="dc-mono">{{ $row->cnic_issuedate }}</td>
                        <td><span class="dc-pill {{ $row->beneficiary_status === 'guardian' ? 'guardian' : 'self' }}">{{ ucfirst($row->beneficiary_status ?? 'self') }}</span></td>
                        <td>{{ $row->district }}<br><span style="color:rgba(255,255,255,.45);font-size:.74rem;">{{ $row->tehsil }}</span></td>
                        <td>{{ $row->school_name }}</td>
                        <td>
                            <div class="dc-actions">
                                <button type="button" class="dc-btn approve" onclick="dcAct({{ $row->pwdpinfos_id }}, 'approved', this)">Approve</button>
                                <button type="button" class="dc-btn reject"  onclick="dcAct({{ $row->pwdpinfos_id }}, 'rejected', this)">Reject</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="dc-empty-row"><td colspan="12" class="dc-empty">No pending cases. Everything has been reviewed.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── Processed ── --}}
    <div class="dc-panel" id="panel-processed">
        <div class="dc-table-box">
            <table class="dc-table" id="tableProcessed" style="min-width:800px;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Account holder</th>
                        <th>CNIC</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>By</th>
                    </tr>
                </thead>
                <tbody id="processedBody">
                @forelse($processed as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td class="dc-mono">{{ $row->cnic }}</td>
                        <td class="dc-mono">{{ $row->phone }}</td>
                        <td><span class="dc-pill {{ $row->action }}">{{ ucfirst($row->action) }}</span></td>
                        <td class="dc-mono">{{ $row->action_date }}</td>
                        <td>{{ $row->action_by_name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr class="dc-empty-row"><td colspan="7" class="dc-empty">Nothing processed yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

<script>
    const DC_URL  = "{{ route('sed.verifier.datacorrect.action') }}";
    const DC_CSRF = "{{ csrf_token() }}";

    // Tabs
    document.querySelectorAll('.dc-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.dc-tab').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.dc-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('panel-' + btn.dataset.tab).classList.add('active');
        });
    });

    // Search (works on both tables)
    document.getElementById('dcSearch').addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('#tablePending tbody tr:not(.dc-empty-row), #tableProcessed tbody tr:not(.dc-empty-row)')
            .forEach(tr => { tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none'; });
    });

    function dcToast(msg, ok) {
        const el = document.createElement('div');
        el.className = 'dc-toast ' + (ok ? 'ok' : 'err');
        el.textContent = msg;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 4000);
    }

    function dcBump(id, delta) {
        const el = document.getElementById(id);
        el.textContent = (parseInt(el.textContent.replace(/,/g, '')) + delta).toLocaleString();
    }

    async function dcAct(id, action, btn) {
        const label = action === 'approved' ? 'approve' : 'reject';
        if (!confirm('Are you sure you want to ' + label + ' this case?')) return;

        const row = document.getElementById('row-' + id);
        row.querySelectorAll('button').forEach(b => b.disabled = true);

        try {
            const res = await fetch(DC_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': DC_CSRF
                },
                body: JSON.stringify({ pwdpinfos_id: id, action: action })
            });
            const data = await res.json();

            if (!res.ok || !data.success) {
                dcToast(data.message || 'Something went wrong.', false);
                row.querySelectorAll('button').forEach(b => b.disabled = false);
                return;
            }

            // Move row into Processed tab
            const cells = row.children;
            const body  = document.getElementById('processedBody');
            body.querySelectorAll('.dc-empty-row').forEach(r => r.remove());

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + (body.children.length + 1) + '</td>' +
                '<td>' + cells[1].textContent + '</td>' +
                '<td class="dc-mono">' + cells[3].textContent + '</td>' +
                '<td class="dc-mono">' + cells[4].textContent + '</td>' +
                '<td><span class="dc-pill ' + data.action + '">' + (data.action === 'approved' ? 'Approved' : 'Rejected') + '</span></td>' +
                '<td class="dc-mono">' + data.action_date + '</td>' +
                '<td>You</td>';
            body.prepend(tr);

            row.remove();
            dcBump('statPending', -1);
            dcBump(action === 'approved' ? 'statApproved' : 'statRejected', 1);

            const pendingBody = document.querySelector('#tablePending tbody');
            if (!pendingBody.children.length) {
                pendingBody.innerHTML = '<tr class="dc-empty-row"><td colspan="12" class="dc-empty">No pending cases. Everything has been reviewed.</td></tr>';
            }

            dcToast(data.message, true);
        } catch (e) {
            dcToast('Network error. Please try again.', false);
            row.querySelectorAll('button').forEach(b => b.disabled = false);
        }
    }
</script>

@endsection