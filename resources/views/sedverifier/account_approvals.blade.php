@extends('frontside.layouts.app')
@section('content')
<div class="container-fluid py-4">
    @if(session('message')) <div class="alert alert-success">{{ session('message') }}</div> @endif
    @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <h4>Account Opening Approvals <span class="badge bg-warning">{{ $candidates->count() }}</span></h4>

    <form method="POST" action="{{ route('sed.verifier.account.approvals.store') }}"
          onsubmit="return confirm('Selected records approve karke BOP registration me bhej dein?')">
        @csrf
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th><input type="checkbox" id="checkAll"></th>
                    <th>Name</th><th>CNIC</th><th>Phone</th><th>Father/Spouse</th>
                    <th>Beneficiary</th><th>School</th><th>District</th><th>Tehsil</th>
                </tr>
            </thead>
            <tbody>
            @foreach($candidates as $c)
                <tr>
                    <td><input type="checkbox" class="row-check" name="ids[]" value="{{ $c->pwdpinfos_id }}"></td>
                    <td>{{ $c->name }}</td><td>{{ $c->cnic }}</td><td>{{ $c->phone }}</td>
                    <td>{{ $c->father_spouse_name }}</td><td>{{ ucfirst($c->beneficiary_status) }}</td>
                    <td>{{ $c->school }}</td><td>{{ $c->district }}</td><td>{{ $c->tehsil }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <button class="btn btn-success" id="approveBtn" disabled>Approve Selected</button>
    </form>

    <hr>
    <h5>Approved <span class="badge bg-success">{{ $approved->count() }}</span></h5>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Name</th><th>CNIC</th><th>Phone</th><th>Approval Date</th><th>In BOP Registration</th></tr></thead>
        <tbody>
        @foreach($approved as $r)
            <tr>
                <td>{{ $r->name }}</td><td>{{ $r->cnic }}</td><td>{{ $r->phone }}</td>
                <td>{{ $r->approved_date }}</td>
                <td>{!! $r->in_bop ? '<span class="text-success">Yes</span>' : '<span class="text-danger">No</span>' !!}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<script>
    const checks = () => [...document.querySelectorAll('.row-check')];
    const btn = document.getElementById('approveBtn');
    const refresh = () => btn.disabled = !checks().some(c => c.checked);
    document.getElementById('checkAll').addEventListener('change', e => {
        checks().forEach(c => c.checked = e.target.checked); refresh();
    });
    checks().forEach(c => c.addEventListener('change', refresh));
</script>
@endsection