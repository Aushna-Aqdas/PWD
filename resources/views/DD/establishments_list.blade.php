@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e0e7ff 0%, #c3dafe 100%);
        min-height: 100vh;
    }
    .page-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: none;
    }
    .table {
        margin-bottom: 0;
    }
    .table thead th {
        background: #2cb5a0;
        color: #fff;
        font-weight: 600;
        border: none;
        padding: 12px;
    }
    .table tbody td {
        padding: 12px;
        vertical-align: middle;
    }
    .table tbody tr:hover {
        background: #f0fdfa;
    }
    .btn-edit {
        background: #2cb5a0;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 500;
    }
    .btn-edit:hover {
        background: #239b88;
        color: #fff;
    }
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }
    .status-green { background: #d4edda; color: #155724; }
    .status-yellow { background: #fff3cd; color: #856404; }
    .status-red { background: #f8d7da; color: #721c24; }
    .status-pending { background: #e2e3e5; color: #383d41; }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }
    .empty-state i {
        font-size: 60px;
        margin-bottom: 16px;
    }
     .pagination-wrapper nav p {
    display: none !important;
    }
</style>

<div class="container py-5">
    <h3 class="page-title">
        <i class="fas fa-list-alt"></i> My Enrollments
    </h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            @if($establishments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Establishment</th>
                                <th>Division</th>
                                <th>District</th>
                                <th>Status</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($establishments as $est)
                            <tr>
                                <td>{{ $loop->iteration + ($establishments->currentPage() - 1) * $establishments->perPage() }}</td>                                <td>
                                    <strong>{{ $est->name }}</strong>
                                </td>
                                <td>{{ $est->division->name ?? 'N/A' }}</td>
                                <td>{{ $est->district->name ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $statusClass = 'status-pending';
                                        if ($est->status == 'green') $statusClass = 'status-green';
                                        elseif ($est->status == 'yellow') $statusClass = 'status-yellow';
                                        elseif ($est->status == 'red') $statusClass = 'status-red';
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $est->status ?? 'pending' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('DD.establishment.edit', $est->id) }}" 
                                       class="btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h5>No Enrollments Yet</h5>
                    <p>You have not submitted any enrollment form yet.</p>
                    <a href="{{ route('DD.enrollment.form') }}" class="btn btn-edit mt-2">
                        <i class="fas fa-plus"></i> Create Enrollment
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Pagination --}}
   <div class="mt-3 d-flex justify-content-between align-items-center">

    <div>
        <span class="text-muted">
            Showing {{ $establishments->firstItem() ?? 0 }}
            to {{ $establishments->lastItem() ?? 0 }}
            of {{ $establishments->total() }} results
        </span>
    </div>

    <div class="pagination-wrapper">
        {{ $establishments->links() }}
    </div>

</div>
</div>

@endsection