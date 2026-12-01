@extends('layouts.app')

@section('content')

{{-- Bootstrap 5.3 + Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    :root {
        --brand-primary: #1a5f23;
        --brand-success: #2e7d32;
        --brand-warning: #f57c00;
        --brand-danger: #c62828;
        --brand-info: #0288d1;
    }

    body { background: #f5f7fa; }

    /* ── Page Header ── */
    .page-header {
        background: linear-gradient(135deg, #1a5f23 0%, #2e7d32 100%);
        color: #fff;
        border-radius: 14px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 24px rgba(26, 95, 35, 0.18);
    }
    .page-header h3 { font-weight: 700; margin: 0; }
    .page-header p  { opacity: 0.9; margin: 0.25rem 0 0; }

    /* ── Stat Cards ── */
    .stat-card {
        border: 0;
        border-radius: 14px;
        background: #fff;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        transition: transform 0.25s, box-shadow 0.25s;
        position: relative;
        overflow: hidden;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.09);
    }
    .stat-card::before {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 5px;
        border-radius: 14px 0 0 14px;
    }
    .stat-card.cert::before    { background: var(--brand-success); }
    .stat-card.challan::before { background: var(--brand-warning); }
    .stat-card.reins::before   { background: var(--brand-danger); }

    .stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #6c757d;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
    }
    .stat-icon {
        font-size: 2.25rem;
        opacity: 0.15;
    }

    /* ── List Card ── */
    .list-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .list-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eef2f5;
        padding: 1.1rem 1.5rem;
    }

    /* ── Approval Row ── */
    .approval-row {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #eef2f5;
        transition: background 0.2s;
    }
    .approval-row:last-child { border-bottom: 0; }
    .approval-row:hover { background: #f8fdf8; }

    .type-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .type-icon.cert    { background: #e8f5e9; color: var(--brand-success); }
    .type-icon.challan { background: #fff3e0; color: var(--brand-warning); }

    .building-title {
        font-weight: 700;
        color: var(--brand-primary);
        font-size: 1.05rem;
    }
    .meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.7rem;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 50px;
        background: #f1f5f9;
        color: #475569;
    }
    .meta-pill.ok  { background: #e8f5e9; color: var(--brand-success); }
    .meta-pill.bad { background: #ffebee; color: var(--brand-danger); }

    .fine-badge {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--brand-danger);
    }

    /* ── Empty State ── */
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
    }
    .empty-state i {
        font-size: 4rem;
        color: #a5d6a7;
        margin-bottom: 1rem;
    }

    /* ── Buttons ── */
    .btn-brand {
        background: linear-gradient(135deg, #2e7d32 0%, #1a5f23 100%);
        border: 0;
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
        padding: 0.55rem 1.25rem;
        transition: all 0.25s;
    }
    .btn-brand:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(46,125,50,0.35);
    }

    @media (max-width: 768px) {
        .page-header { padding: 1.25rem; }
        .approval-row { padding: 1rem; }
    }
</style>

<div class="container-fluid py-4">

    {{-- ═══════════ PAGE HEADER ═══════════ --}}
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3><i class="fas fa-clock me-2"></i>Pending Approvals</h3>
            <p>All assessment cases awaiting director review</p>
        </div>
        <a href="{{ route('director.amm.dashboard') }}" class="btn btn-light fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    {{-- ═══════════ FLASH MESSAGES ═══════════ --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ═══════════ STAT CARDS ═══════════ --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card cert">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Certificate Pending</div>
                        <div class="stat-value text-success">{{ $certificateCount }}</div>
                    </div>
                    <i class="fas fa-certificate stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card challan">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Challan Pending</div>
                        <div class="stat-value" style="color:#f57c00;">{{ $challanCount }}</div>
                    </div>
                    <i class="fas fa-file-invoice-dollar stat-icon" style="color:#f57c00;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card reins">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Re-Inspection Cases</div>
                        <div class="stat-value text-danger">{{ $reInspectionCount }}</div>
                    </div>
                    <i class="fas fa-redo stat-icon text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════ APPROVALS LIST ═══════════ --}}
    <div class="list-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color:var(--brand-primary);">
                <i class="fas fa-list me-2"></i>Awaiting Your Review
            </h5>
            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                {{ $approvals->total() }} case(s)
            </span>
        </div>

        <div class="card-body p-0">
            @forelse($approvals as $approval)
                @php
                    $building   = $approval->building;
                    $isCert     = $approval->approval_type === 'certificate';
                    $violations = \App\Models\BuildingFactor::where('building_id', $building->id)
                                    ->whereIn('assessment', ['No', 'Needs Improvement'])
                                    ->sum('fine');
                @endphp

                <div class="approval-row">
                    <div class="row align-items-center g-3">

                        {{-- ▸ Left: Building Info --}}
                        <div class="col-lg-7">
                            <div class="d-flex align-items-start gap-3">
                                <div class="type-icon {{ $isCert ? 'cert' : 'challan' }}">
                                    <i class="fas {{ $isCert ? 'fa-certificate' : 'fa-file-invoice-dollar' }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="building-title">
                                            #{{ $building->id }} — {{ $building->buildingname }}
                                        </span>
                                        @if($approval->approval_round > 1)
                                            <span class="badge bg-danger rounded-pill">
                                                Round {{ $approval->approval_round }} 
                                            </span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill">Round 1</span>
                                        @endif
                                    </div>

                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $building->buildingaddress }}
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="meta-pill {{ $isCert ? 'ok' : '' }}">
                                            {{ $isCert ? ' Certificate' : ' Challan' }}
                                        </span>
                                        <span class="meta-pill {{ $approval->tier1_compliant ? 'ok' : 'bad' }}">
                                            Tier 1: {{ $approval->tier1_compliant ? 'Compliant' : 'Missing' }}
                                        </span>
                                        <span class="meta-pill {{ $approval->tier2_compliant ? 'ok' : 'bad' }}">
                                            Tier 2: {{ $approval->tier2_compliant ? 'Compliant' : 'Missing' }}
                                        </span>
                                    </div>

                                    @if($approval->previous_rejection_reason)
                                        <div class="alert alert-warning mt-2 mb-0 py-2 small border-0">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            <strong>Previous Rejection:</strong>
                                            {{ $approval->previous_rejection_reason }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- ▸ Right: Fine + Action --}}
                        <div class="col-lg-5 text-lg-end">
                            @if(!$isCert && $violations > 0)
                                <div class="mb-2">
                                    <span class="text-muted small d-block">Total Fine</span>
                                    <span class="fine-badge">PKR {{ number_format($violations, 2) }}</span>
                                </div>
                            @endif

                            <div class="text-muted small mb-2">
                                <i class="fas fa-clock me-1"></i>
                                Submitted {{ $approval->created_at->diffForHumans() }}
                            </div>

                            <a href="{{ route('director.amm.case-details', $approval->id) }}"
                               class="btn btn-brand btn-sm">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h4 class="fw-bold" style="color:var(--brand-primary);">All Caught Up!</h4>
                    <p class="text-muted mb-0">No pending approvals at the moment.</p>
                </div>
            @endforelse
        </div>

        @if($approvals->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $approvals->links() }}
            </div>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@endsection