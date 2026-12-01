@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #e0e7ff 0%, #c3dafe 100%); min-height: 100vh; }
    .page-title { color: #2c3e50; font-weight: 700; margin-bottom: 20px; }
    .card { border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); border: none; }
    
    .stat-card { border-radius: 10px; color: #fff; padding: 20px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .stat-card h3 { margin: 0; font-size: 28px; font-weight: 700; }
    .stat-card p { margin: 0; font-size: 14px; opacity: 0.9; }
    .stat-card i { font-size: 40px; opacity: 0.3; }
    
    .bg-total { background: linear-gradient(45deg, #4e73df, #224abe); }
    .bg-green { background: linear-gradient(45deg, #1cc88a, #13855c); }
    .bg-yellow { background: linear-gradient(45deg, #f6c23e, #dda20a); }
    .bg-red { background: linear-gradient(45deg, #e74a3b, #be2617); }
    .bg-pending { background: linear-gradient(45deg, #858796, #60616f); }

    .table thead th { background: #2cb5a0; color: #fff; font-weight: 600; border: none; padding: 12px; }
    .table tbody td { padding: 12px; vertical-align: middle; }
    .btn-edit { background: #2cb5a0; color: #fff; border: none; border-radius: 6px; padding: 6px 14px; font-size: 13px; font-weight: 500; }
    .btn-edit:hover { background: #239b88; color: #fff; }
    .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .status-green { background: #d4edda; color: #155724; }
    .status-yellow { background: #fff3cd; color: #856404; }
    .status-red { background: #f8d7da; color: #721c24; }
    .status-pending { background: #e2e3e5; color: #383d41; }
</style>

<div class="container py-5">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title mb-0"><i class="fas fa-list-alt"></i> All Private Department Enrollments</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ===== STATISTICS CARDS ===== -->
    <div class="row">
        <!-- Total Forms -->
        <div class="col-md-3">
            <div class="stat-card bg-total">
                <div>
                    <p>Total Enrollments</p>
                    <h3>{{ $stats['total'] }}</h3>
                </div>
                <i class="fas fa-building"></i>
            </div>
        </div>
        
        <!-- Green -->
        <div class="col-md-3">
            <div class="stat-card bg-green">
                <div>
                    <p>Compliant </p>
                    <h3>{{ $stats['green'] }}</h3>
                </div>
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <!-- Yellow -->
        <div class="col-md-3">
            <div class="stat-card bg-yellow">
                <div>
                    <p>Partial </p>
                    <h3>{{ $stats['yellow'] }}</h3>
                </div>
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>

        <!-- Red -->
        <div class="col-md-3">
            <div class="stat-card bg-red">
                <div>
                    <p>Non-Compliant </p>
                    <h3>{{ $stats['red'] }}</h3>
                </div>
                <i class="fas fa-times-circle"></i>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <!-- Pending -->
        <div class="col-md-4">
            <div class="stat-card bg-pending">
                <div>
                    <p>Pending Status</p>
                    <h3>{{ $stats['pending'] }}</h3>
                </div>
                <i class="fas fa-clock"></i>
            </div>
        </div>

        <!-- Total Employees Sum -->
        <div class="col-md-4">
            <div class="stat-card" style="background: #17a2b8; color: white;">
                <div>
                    <p>Total Employees Surveyed</p>
                    <h3>{{ number_format($stats['total_employees']) }}</h3>
                </div>
                <i class="fas fa-users"></i>
            </div>
        </div>

        <!-- Total PWDs Sum -->
        <div class="col-md-4">
            <div class="stat-card" style="background: #6f42c1; color: white;">
                <div>
                    <p>Total PWDs Employed</p>
                    <h3>{{ number_format($stats['total_pwds']) }}</h3>
                </div>
                <i class="fas fa-wheelchair"></i>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Establishment</th>
                            <th>Division</th>
                            <th>District</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($establishments as $est)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $est->name }}</strong></td>
                            <td>{{ $est->division->name ?? 'N/A' }}</td>
                            <td>{{ $est->district->name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $cls = 'status-pending';
                                    if ($est->status == 'green') $cls = 'status-green';
                                    elseif ($est->status == 'yellow') $cls = 'status-yellow';
                                    elseif ($est->status == 'red') $cls = 'status-red';
                                @endphp
                                <span class="status-badge {{ $cls }}">{{ $est->status ?? 'pending' }}</span>
                            </td>
                            <td>
                                    <a href="{{ route('Director.establishment.edit', $est->id) }}" class="btn btn-edit">                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No Enrollments Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $establishments->links() }}
    </div>
</div>
@endsection