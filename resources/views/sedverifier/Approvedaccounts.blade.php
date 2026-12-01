@extends('frontside.layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

    .ap-wrap {
        font-family: 'Sora', sans-serif;
        min-height: calc(100vh - 64px);
        background: linear-gradient(160deg, #0f2035 0%, #122840 45%, #1a3c5e 100%);
        padding: clamp(24px, 4vw, 56px);
        color: #fff;
    }
    .ap-inner { max-width: 1440px; margin: 0 auto; }

    .ap-back { display: inline-flex; align-items: center; gap: 6px; color: rgba(255,255,255,.55); text-decoration: none; font-size: .8rem; margin-bottom: 18px; }
    .ap-back:hover { color: #fff; text-decoration: none; }

    .ap-title { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; letter-spacing: -.02em; margin-bottom: 6px; }
    .ap-sub   { font-size: .88rem; color: rgba(255,255,255,.55); max-width: 680px; line-height: 1.6; margin-bottom: 26px; }

    /* stats */
    .ap-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 26px; }
    .ap-stat { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 16px 20px; }
    .ap-stat-label { font-size: .72rem; color: rgba(255,255,255,.5); margin-bottom: 6px; }
    .ap-stat-num   { font-size: 1.9rem; font-weight: 800; line-height: 1; }
    .ap-stat.blue   .ap-stat-num { color: #7dc4f8; }
    .ap-stat.gold   .ap-stat-num { color: #f0c060; }
    .ap-stat.orange .ap-stat-num { color: #fdba74; }
    .ap-stat.green  .ap-stat-num { color: #4ade80; }
    .ap-stat.red    .ap-stat-num { color: #f87171; }

    /* toolbar */
    .ap-toolbar { display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-bottom: 14px; }
    .ap-pills { display: flex; gap: 6px; background: rgba(255,255,255,.05); padding: 4px; border-radius: 12px; flex-wrap: wrap; }
    .ap-pill { border: 0; background: transparent; color: rgba(255,255,255,.6); font-family: inherit; font-size: .8rem; font-weight: 600; padding: 8px 16px; border-radius: 9px; cursor: pointer; }
    .ap-pill.active { background: #2d6a9f; color: #fff; }
    .ap-search { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 10px; color: #fff; font-family: inherit; font-size: .84rem; padding: 9px 14px; min-width: 280px; outline: none; }
    .ap-search:focus { border-color: #3d82bf; }
    .ap-search::placeholder { color: rgba(255,255,255,.35); }

    /* table */
    .ap-table-box { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; overflow-x: auto; }
    .ap-table { width: 100%; border-collapse: collapse; font-size: .82rem; min-width: 1150px; }
    .ap-table th { text-align: left; padding: 13px 14px; font-size: .72rem; font-weight: 600; color: rgba(255,255,255,.5); border-bottom: 1px solid rgba(255,255,255,.1); background: rgba(0,0,0,.15); white-space: nowrap; }
    .ap-table td { padding: 12px 14px; border-bottom: 1px solid rgba(255,255,255,.05); vertical-align: middle; }
    .ap-table tr:hover td { background: rgba(255,255,255,.03); }
    .ap-mono { font-family: 'JetBrains Mono', monospace; font-size: .78rem; }
    .ap-empty { text-align: center; padding: 48px 16px !important; color: rgba(255,255,255,.4); }

    .ap-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 600; border: 1px solid; }
    .ap-badge.self      { background: rgba(125,196,248,.12); border-color: rgba(125,196,248,.3); color: #7dc4f8; }
    .ap-badge.guardian  { background: rgba(240,192,96,.12);  border-color: rgba(240,192,96,.3);  color: #f0c060; }
    .ap-badge.approved  { background: rgba(34,197,94,.12);   border-color: rgba(34,197,94,.3);   color: #4ade80; }
    .ap-badge.rejected  { background: rgba(239,68,68,.12);   border-color: rgba(239,68,68,.3);   color: #f87171; }
    .ap-date { display: block; margin-top: 4px; font-family: 'JetBrains Mono', monospace; font-size: .7rem; color: rgba(255,255,255,.45); }

    .ap-actions { display: flex; gap: 8px; }
    .ap-btn { border: 1px solid; font-family: inherit; font-size: .76rem; font-weight: 700; padding: 7px 14px; border-radius: 9px; cursor: pointer; transition: background .2s; }
    .ap-btn.approve { background: rgba(34,197,94,.15); border-color: rgba(34,197,94,.45); color: #4ade80; }
    .ap-btn.approve:hover { background: rgba(34,197,94,.3); }
    .ap-btn.reject  { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.4); color: #f87171; }
    .ap-btn.reject:hover  { background: rgba(239,68,68,.28); }
    .ap-btn:disabled { opacity: .45; cursor: not-allowed; }

    .ap-toast { position: fixed; top: 90px; right: 24px; z-index: 9999; padding: 13px 22px; border-radius: 14px; font-size: .85rem; font-weight: 500; color: #fff; box-shadow: 0 20px 40px -12px rgba(0,0,0,.4); border: 1px solid rgba(255,255,255,.2); }
    .ap-toast.ok  { background: rgba(22,163,74,.95); }
    .ap-toast.err { background: rgba(220,38,38,.95); }

    @media (max-width: 700px) { .ap-search { min-width: 0; width: 100%; } }
</style>

<div class="ap-wrap">
<div class="ap-inner">

    <a href="{{ route('sed.verifier.dashboard') }}" class="ap-back">← Back to dashboard</a>

    <h1 class="ap-title">Approved Accounts</h1>
    <p class="ap-sub">
        Accounts approved from the Accounts Opened list. Approve here to clear an account for top-up,
        or reject it. Each decision is saved with its date.
    </p>

    <div class="ap-stats">
        <div class="ap-stat blue">
            <div class="ap-stat-label">Total approved</div>
            <div class="ap-stat-num">{{ number_format($totalApproved) }}</div>
        </div>
        <div class="ap-stat blue">
            <div class="ap-stat-label">Self beneficiary</div>
            <div class="ap-stat-num">{{ number_format($selfCount) }}</div>
        </div>
        <div class="ap-stat gold">
            <div class="ap-stat-label">Guardian beneficiary</div>
            <div class="ap-stat-num">{{ number_format($guardianCount) }}</div>
        </div>
        <div class="ap-stat orange">
            <div class="ap-stat-label">Awaiting top-up decision</div>
            <div class="ap-stat-num" id="statAwaiting">{{ number_format($awaitingCount) }}</div>
        </div>
        <div class="ap-stat green">
            <div class="ap-stat-label">Top-up approved</div>
            <div class="ap-stat-num" id="statTopApproved">{{ number_format($topupApproved) }}</div>
        </div>
        <div class="ap-stat red">
            <div class="ap-stat-label">Top-up rejected</div>
            <div class="ap-stat-num" id="statTopRejected">{{ number_format($topupRejected) }}</div>
        </div>
    </div>

    <div class="ap-toolbar">
        <div class="ap-pills">
            <button type="button" class="ap-pill active" data-filter="all">All</button>
            <button type="button" class="ap-pill" data-filter="awaiting">Awaiting</button>
            <button type="button" class="ap-pill" data-filter="approved">Top-up approved</button>
            <button type="button" class="ap-pill" data-filter="rejected">Top-up rejected</button>
        </div>
        <input type="text" id="apSearch" class="ap-search" placeholder="Search name, CNIC, phone or account no">
    </div>

    <div class="ap-table-box">
        <table class="ap-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Student CNIC</th>
                    <th>Account holder</th>
                    <th>Holder CNIC</th>
                    <th>Phone</th>
                    <th>Account no</th>
                    <th>Type</th>
                    <th>Institute</th>
                    <th>Approved on</th>
                    <th>Top-up</th>
                    <th>Top-up date</th>
                </tr>
            </thead>
            <tbody>
            @forelse($accounts as $i => $row)
                @php $st = $row->topup_status ?? 'awaiting'; @endphp
                <tr class="ap-row" id="row-{{ $row->account_id }}" data-status="{{ $st }}">
                    <td>{{ $i + 1 }}</td>
                    <td>{{ trim(($row->student_firstname ?? '') . ' ' . ($row->student_lastname ?? '')) ?: 'N/A' }}</td>
                    <td class="ap-mono">{{ $row->student_cnic ?? 'N/A' }}</td>
                    <td>{{ $row->account_holder_name }}</td>
                    <td class="ap-mono">{{ $row->account_holder_cnic }}</td>
                    <td class="ap-mono">{{ $row->phone }}</td>
                    <td class="ap-mono">{{ $row->account_no }}</td>
                    <td><span class="ap-badge {{ $row->beneficiary_status === 'guardian' ? 'guardian' : 'self' }}">{{ ucfirst($row->beneficiary_status ?? 'self') }}</span></td>
                    <td>{{ $row->school_name }}</td>
                    <td class="ap-mono">{{ $row->approved_date }}</td>
                    <td class="ap-topup-cell">
                        @if($row->topup_status)
                            <span class="ap-badge {{ $row->topup_status }}">{{ ucfirst($row->topup_status) }}</span>
                        @else
                            <div class="ap-actions">
                                <button type="button" class="ap-btn approve" onclick="apAct({{ $row->account_id }}, 'approved')">Approve</button>
                                <button type="button" class="ap-btn reject"  onclick="apAct({{ $row->account_id }}, 'rejected')">Reject</button>
                            </div>
                        @endif
                    </td>
                    <td class="ap-topdate ap-mono">{{ $row->topup_date ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="12" class="ap-empty">No approved accounts yet. Approve accounts from the Accounts Opened list first.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>
</div>

<script>
    const AP_URL  = "{{ route('sed.verifier.approved.topup.action') }}";
    const AP_CSRF = "{{ csrf_token() }}";
    let apFilter = 'all';

    function apApplyFilters() {
        const q = document.getElementById('apSearch').value.trim().toLowerCase();
        document.querySelectorAll('.ap-row').forEach(tr => {
            const okFilter = apFilter === 'all' || tr.dataset.status === apFilter;
            const okSearch = tr.textContent.toLowerCase().includes(q);
            tr.style.display = (okFilter && okSearch) ? '' : 'none';
        });
    }

    document.getElementById('apSearch').addEventListener('input', apApplyFilters);
    document.querySelectorAll('.ap-pill').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.ap-pill').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            apFilter = btn.dataset.filter;
            apApplyFilters();
        });
    });

    function apToast(msg, ok) {
        const el = document.createElement('div');
        el.className = 'ap-toast ' + (ok ? 'ok' : 'err');
        el.textContent = msg;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 4000);
    }

    function apBump(id, delta) {
        const el = document.getElementById(id);
        el.textContent = (parseInt(el.textContent.replace(/,/g, '')) + delta).toLocaleString();
    }

    async function apAct(id, action) {
        const label = action === 'approved' ? 'approve this account for top-up' : 'reject this account for top-up';
        if (!confirm('Are you sure you want to ' + label + '?')) return;

        const row = document.getElementById('row-' + id);
        row.querySelectorAll('button').forEach(b => b.disabled = true);

        try {
            const res = await fetch(AP_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': AP_CSRF },
                body: JSON.stringify({ account_id: id, action: action })
            });
            const data = await res.json();

            if (!res.ok || !data.success) {
                apToast(data.message || 'Something went wrong.', false);
                row.querySelectorAll('button').forEach(b => b.disabled = false);
                return;
            }

            row.querySelector('.ap-topup-cell').innerHTML =
                '<span class="ap-badge ' + data.action + '">' + (data.action === 'approved' ? 'Approved' : 'Rejected') + '</span>';
            row.querySelector('.ap-topdate').textContent = data.action_date;
            row.dataset.status = data.action;

            apBump('statAwaiting', -1);
            apBump(data.action === 'approved' ? 'statTopApproved' : 'statTopRejected', 1);
            apApplyFilters();
            apToast(data.message, true);
        } catch (e) {
            apToast('Network error. Please try again.', false);
            row.querySelectorAll('button').forEach(b => b.disabled = false);
        }
    }
</script>

@endsection