<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SPED Tranche Approval — DEO</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #17212b; }
        .toolbar { display: flex; gap: 12px; align-items: center; margin: 20px 0; flex-wrap: wrap; }
        .tabs { display: flex; gap: 8px; flex-wrap: wrap; margin: 12px 0 20px; }
        .tabs a { padding: 7px 12px; border: 1px solid #d5dbe1; border-radius: 999px; text-decoration: none; color: #17212b; background: #fff; }
        .tabs a.active { background: #2f6fd0; border-color: #2f6fd0; color: #fff; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #d5dbe1; padding: 9px; text-align: left; }
        th { background: #f2f5f8; }
        button, select, input { padding: 7px 10px; }
        button { cursor: pointer; }
        .approve { color: #176b37; }
        .reject { color: #a32027; }
        .remarks { min-width: 150px; }
        .empty { text-align: center; padding: 24px; }
        .muted { color: #667; font-size: 14px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; background: #eef3f8; font-size: 12px; }
        .pager { display: flex; gap: 10px; align-items: center; margin-top: 16px; flex-wrap: wrap; }
        .pager a { text-decoration: none; }
    </style>
</head>
<body>
    <h1>SPED Tranche Approval — DEO</h1>
    <p class="muted">Account admin final ke baad T1–T5: verifier → DEO → SED final. CNIC, name, phone ya school se search karein.</p>

    <form class="toolbar" method="get" action="{{ route('deo.tranche.approvals') }}">
        <label for="tranche">Tranche</label>
        <select id="tranche" name="tranche" onchange="this.form.submit()">
            @foreach(['t1', 't2', 't3'] as $option)
                <option value="{{ $option }}" @selected($tranche === $option)>{{ strtoupper($option) }}</option>
            @endforeach
        </select>
        <input type="hidden" name="stage" value="{{ $stageFilter }}">
        <label for="q">Search</label>
        <input id="q" type="search" name="q" value="{{ $q ?? '' }}" placeholder="CNIC / student / account holder / phone / school" style="min-width:280px">
        <button type="submit">Search</button>
        @if(!empty($q))
            <a href="{{ route('deo.tranche.approvals', ['tranche' => $tranche, 'stage' => $stageFilter]) }}">Clear</a>
        @endif
        <a href="{{ route('sed.district.dashboard') }}">Back to DEO dashboard</a>
    </form>

    <div class="tabs">
        @php
            $tabs = [
                'pending' => ['Pending at DEO', (int) ($stageCounts->pending ?? 0)],
                'deo_approved' => ['Approved by DEO', (int) ($stageCounts->deo_approved ?? 0)],
                'admin_approved' => ['Final approved', (int) ($stageCounts->admin_approved ?? 0)],
                'rejected' => ['Rejected', (int) ($stageCounts->rejected ?? 0)],
            ];
        @endphp
        @foreach($tabs as $key => [$label, $count])
            <a class="{{ $stageFilter === $key ? 'active' : '' }}"
               href="{{ route('deo.tranche.approvals', array_filter(['tranche' => $tranche, 'stage' => $key, 'q' => $q ?? null])) }}">
                {{ $label }} ({{ number_format($count) }})
            </a>
        @endforeach
    </div>

    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Account holder</th>
                <th>CNIC</th>
                <th>Phone</th>
                <th>School</th>
                <th>Stage</th>
                <th>Verifier / date</th>
                <th>Verifier remarks</th>
                <th>DEO remarks</th>
                <th>Decision</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr data-id="{{ $row->pwdpinfos_id }}">
                    <td>{{ $row->student_name ?: 'N/A' }}</td>
                    <td>{{ $row->account_holder_name }}</td>
                    <td>{{ $row->cnic }}</td>
                    <td>{{ $row->phone }}</td>
                    <td>{{ $row->school }}</td>
                    <td><span class="badge">{{ str_replace('_', ' ', $row->stage) }}</span></td>
                    <td>{{ $row->verifier_name ?: 'N/A' }} / {{ $row->verifier_date }}</td>
                    <td>{{ $row->verifier_remarks ?: '—' }}</td>
                    <td>
                        @if($canDecide)
                            <input class="remarks" type="text" maxlength="255" aria-label="DEO remarks">
                        @else
                            {{ $row->deo_remarks ?: '—' }}
                        @endif
                    </td>
                    <td>
                        @if($canDecide)
                            <button class="approve" type="button" onclick="act(this, 'approved')">Approve</button>
                            <button class="reject" type="button" onclick="act(this, 'rejected')">Reject</button>
                        @else
                            <span class="muted">View only</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="10">
                        @if(!empty($q))
                            No match for “{{ $q }}” in {{ strtoupper($tranche) }} / {{ str_replace('_', ' ', $stageFilter) }}.
                        @elseif($stageFilter === 'pending')
                            No verifier-approved cases are waiting for {{ strtoupper($tranche) }}.
                        @else
                            No {{ str_replace('_', ' ', $stageFilter) }} cases for {{ strtoupper($tranche) }}.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if(method_exists($rows, 'links'))
        <div class="pager">
            <span class="muted">
                Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }}
                of {{ number_format($rows->total()) }}
            </span>
            {{ $rows->links() }}
        </div>
    @endif

    <script>
        async function act(button, action) {
            const row = button.closest('tr');
            const buttons = row.querySelectorAll('button');
            buttons.forEach(item => item.disabled = true);

            try {
                const response = await fetch(@json(route('deo.tranche.approvals.action')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        pwdpinfos_id: Number(row.dataset.id),
                        tranche: @json($tranche),
                        action: action,
                        remarks: (row.querySelector('.remarks') || {}).value || ''
                    })
                });
                const data = await response.json();
                if (!response.ok || !data.success) throw new Error(data.message || 'Approval failed.');
                alert(data.message);
                row.remove();
            } catch (error) {
                alert(error.message || 'Could not submit the DEO decision.');
                buttons.forEach(item => item.disabled = false);
            }
        }
    </script>
</body>
</html>
