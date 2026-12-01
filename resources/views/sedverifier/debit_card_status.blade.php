@extends('layouts.app')

@section('content')
@php
    $records = collect($records);
    $districtCount = $records->pluck('district')->filter()->unique()->count();
    $tehsilCount = $records->pluck('tehsil')->filter()->unique()->count();
@endphp
<style>
    .debit-status-page{min-height:100vh;background:#c8d4f9;padding:20px 10px}
    .debit-status{max-width:1300px;margin:0 auto 20px;padding:30px 25px;background:#ffffffd9;border:1px solid #000;border-radius:10px;box-shadow:0 0 8px #0006}
    .debit-status .back-btn{display:inline-flex;align-items:center;gap:6px;margin-bottom:18px;padding:7px 16px;border:0;border-radius:6px;background:#343a40;color:#fff;font-size:13px;font-weight:600;text-decoration:none}
    .debit-status .back-btn:hover{background:#23272b;color:#fff;text-decoration:none}
    .debit-status h1{max-width:750px;margin:0 auto 20px;padding:11px 20px;border:1px solid #000;border-radius:8px;background:#f5f5f5;box-shadow:0 3px 8px #0004;color:#17212b;font-size:17px;font-weight:800;text-align:center;text-transform:uppercase}
    .debit-status .scope{margin:-8px 0 18px;color:#5f6f80;text-align:center;font-size:13px}
    .debit-status .filters{display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:18px}
    .debit-status .filters label{display:flex;align-items:center;gap:7px;font-size:13px;font-weight:600}
    .debit-status input{box-sizing:border-box;min-height:36px;padding:7px 10px;border:1px solid #aab;border-radius:6px;background:#fff;color:#222;font-size:13px}
    .debit-status input:focus{border-color:#3498db;outline:0;box-shadow:0 0 0 2px #3498db40}
    .debit-status .filters button{min-height:36px;padding:7px 16px;border:0;border-radius:6px;background:#1e7e34;color:#fff;font-size:13px;font-weight:600;cursor:pointer}
    .debit-status .filters button:hover{background:#17652b}
    .debit-status .filters .back-dashboard{display:inline-flex;align-items:center;min-height:36px;padding:7px 14px;border:0;border-radius:6px;background:#343a40;color:#fff;font-size:13px;font-weight:600;text-decoration:none}
    .debit-status .filters .back-dashboard:hover{background:#23272b;color:#fff;text-decoration:none}
    .debit-status .summary{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:20px}
    .debit-status .sum-card{min-width:145px;padding:10px 24px;border:1px solid #ddd;border-radius:8px;background:#fff;box-shadow:0 2px 6px #0002;text-align:center}
    .debit-status .sum-value{font-size:22px;font-weight:800}
    .debit-status .sum-label{margin-top:2px;color:#666;font-size:11px;font-weight:600;text-transform:uppercase}
    .debit-status .toolbar{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;margin-bottom:12px}
    .debit-status .toolbar .search-input{width:300px;max-width:100%}
    .debit-status .showing{color:#333;font-size:13px;font-weight:700;white-space:nowrap}
    .debit-status .table-wrap{overflow-x:auto;border-radius:6px}
    .debit-status table{width:100%;border-collapse:collapse;font-size:12.5px}
    .debit-status th{position:sticky;top:0;z-index:2;padding:9px 10px;background:#343a40;color:#fff;text-align:center;white-space:nowrap}
    .debit-status td{padding:7px 10px;border:1px solid #e3e3e3;vertical-align:middle}
    .debit-status tbody tr:nth-child(even){background:#f9f9f9}
    .debit-status tbody tr:hover{background:#eaf2ff}
    .debit-status .empty{text-align:center;padding:20px;color:#777}
    @media(max-width:768px){
        .debit-status{padding:15px 8px}
        .debit-status h1{font-size:14px}
        .debit-status .toolbar{flex-direction:column;align-items:flex-start}
        .debit-status .toolbar .search-input{width:100%}
        .debit-status .showing{width:100%;text-align:right}
    }
</style>

<div class="debit-status-page">
<div class="debit-status">
    <a href="javascript:history.back()" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    <h1>{{ $batch }} — {{ $title }}</h1>
    <p class="scope">Only debit transactions for SPED beneficiaries currently assigned to your school are shown.</p>

    <form class="filters" method="GET" action="{{ route('sed.verifier.debit.card.status') }}">
        <input type="hidden" name="status" value="{{ $status }}">
        <label>Batch <input type="text" name="batch" value="{{ $batch }}" maxlength="100"></label>
        <label>From date <input type="datetime-local" name="from_date" value="{{ \Carbon\Carbon::parse($fromDate)->format('Y-m-d\TH:i') }}"></label>
        <button type="submit">Filter</button>
        <a class="back-dashboard" href="{{ route('sed.verifier.dashboard') }}">Back to dashboard</a>
    </form>

    <div class="summary">
        <div class="sum-card"><div class="sum-value" style="color:#{{ $status === 'with_card' ? '1e7e34' : ($status === 'without_card' ? 'd98b00' : '8e44ad') }}">{{ number_format($records->count()) }}</div><div class="sum-label">Total Records</div></div>
        <div class="sum-card"><div class="sum-value" style="color:#3498db">{{ number_format($districtCount) }}</div><div class="sum-label">Districts</div></div>
        <div class="sum-card"><div class="sum-value" style="color:#8e44ad">{{ number_format($tehsilCount) }}</div><div class="sum-label">Tehsils</div></div>
    </div>

    <div class="toolbar">
        <input class="search-input" id="debitSearch" type="text" placeholder="Search name / CNIC / district / tehsil...">
        <span class="showing">Showing: <span id="visibleCount">{{ number_format($records->count()) }}</span> records</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Father / Husband</th><th>CNIC</th><th>Phone</th>
                    <th>Tehsil</th><th>District</th><th>Batch</th><th>Last debit date</th>
                </tr>
            </thead>
            <tbody id="debitRows">
                @forelse ($records as $record)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $record->name }}</td>
                        <td>{{ $record->fatherorhusband_name }}</td>
                        <td>{{ $record->cnic }}</td>
                        <td>{{ $record->phone }}</td>
                        <td>{{ $record->tehsil }}</td>
                        <td>{{ $record->district }}</td>
                        <td>{{ $record->BATCH }}</td>
                        <td>{{ $record->created_at }}</td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="9">No records found for this school and status.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>

<script>
    const searchInput = document.getElementById('debitSearch');
    const rows = [...document.querySelectorAll('#debitRows tr')].filter(row => row.cells.length > 1);
    const visibleCount = document.getElementById('visibleCount');
    searchInput.addEventListener('input', () => {
        const term = searchInput.value.trim().toLowerCase();
        let visible = 0;
        rows.forEach(row => {
            const matches = row.textContent.toLowerCase().includes(term);
            row.hidden = !matches;
            if (matches) visible++;
        });
        visibleCount.textContent = visible.toLocaleString();
    });
</script>
@endsection
