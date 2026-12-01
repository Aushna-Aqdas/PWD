@extends('layouts.app')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded" style="background: linear-gradient(135deg, #1e9a95 0%, #3594c7 100%); color: white;">
        <div>
            <h3 class="mb-1"><i class="fas fa-file-alt me-2"></i>1st Visit Reports</h3>
            <p class="mb-0">Deficiency reports generated for building owners</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-0 text-secondary">Total Reports Generated: <strong>{{ $totalReports }}</strong></h5>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @forelse($reports as $report)
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 text-dark">#{{ $report->building->id }} — {{ $report->building->buildingname }}</h5>
                        <p class="text-muted mb-0 small"><i class="fas fa-map-marker-alt me-1"></i>{{ $report->building->buildingaddress }}</p>
                    </div>
                    <div>
                        <a href="{{ route('director.amm.view-report', $report->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i> View Report
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-folder-open text-muted mb-3" style="font-size: 3rem;"></i>
                    <h5>No Reports Found</h5>
                </div>
            @endforelse
        </div>
        @if($reports->hasPages())
            <div class="card-footer bg-white">{{ $reports->links() }}</div>
        @endif
    </div>
</div>
@endsection