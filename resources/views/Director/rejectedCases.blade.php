@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    :root {
        --brand-primary: #1a5f23;
        --brand-success: #2e7d32;
        --brand-warning: #f57c00;
        --brand-danger: #c62828;
    }

    body { background: #f5f7fa; }

    /* ── Page Header ── */
    .page-header {
        background: linear-gradient(135deg, #c62828 0%, #ef4444 100%);
        color: #fff;
        border-radius: 14px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 24px rgba(198, 40, 40, 0.25);
    }
    .page-header h3 { font-weight: 700; margin: 0; }
    .page-header p  { opacity: 0.95; margin: 0.25rem 0 0; }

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
        background: var(--brand-danger);
    }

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
    .approval-row:hover { background: #fef2f2; }

    .type-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
        background: #fee2e2;
        color: var(--brand-danger);
    }

    .building-title {
        font-weight: 700;
        color: var(--brand-primary);
        font-size: 1.05rem;
    }

    /* ── Rejection Reason Box ── */
    .rejection-reason {
        background: #fff3e0;
        border-left: 3px solid var(--brand-warning);
        padding: 0.6rem 0.9rem;
        border-radius: 6px;
        font-size: 0.85rem;
        color: #7c2d12;
        margin-top: 0.75rem;
    }

    /* ── Buttons ── */
    .btn-brand {
        background: linear-gradient(135deg, #c62828 0%, #ef4444 100%);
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
        box-shadow: 0 6px 18px rgba(198,40,40,0.35);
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

    @media (max-width: 768px) {
        .page-header { padding: 1.25rem; }
        .approval-row { padding: 1rem; }
    }
</style>

<div class="container-fluid py-4">

    {{-- ═══════════ PAGE HEADER ═══════════ --}}
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3><i class="fas fa-times-circle me-2"></i>Rejected Cases</h3>
            <p>Cases sent back to inspector for re-inspection</p>
        </div>
        <a href="{{ route('director.amm.dashboard') }}" class="btn btn-light fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    {{-- ═══════════ STAT CARDS ═══════════ --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Rejected Cases</div>
                        <div class="stat-value text-danger">{{ $totalRejectedCount }}</div>
                    </div>
                    <i class="fas fa-redo stat-icon text-danger"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Round-wise Breakdown</div>
                        <div class="mt-2">
                            @foreach($roundWiseBreakdown as $round)
                                <span class="badge bg-danger me-1 mb-1">
                                    Round {{ $round->approval_round }}: {{ $round->total }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <i class="fas fa-layer-group stat-icon text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════ REJECTED LIST ═══════════ --}}
    <div class="list-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color:var(--brand-danger);">
                <i class="fas fa-list me-2"></i>Rejected / Re-Inspection Cases
            </h5>
            <span class="badge rounded-pill bg-danger px-3 py-2">
                {{ $approvals->total() }} case(s)
            </span>
        </div>

        <div class="card-body p-0">
            @forelse($approvals as $approval)
                @php
                    $building = $approval->building;
                    $isCert   = $approval->approval_type === 'certificate';
                @endphp

                <div class="approval-row">
                    <div class="row align-items-center g-3">

                        {{-- ▸ Left: Building Info --}}
                        <div class="col-lg-7">
                            <div class="d-flex align-items-start gap-3">
                                <div class="type-icon">
                                    <i class="fas fa-redo"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="building-title">
                                            #{{ $building->id }} — {{ $building->buildingname }}
                                        </span>
                                        @if($isCert)
                                            <span class="badge bg-info rounded-pill">
                                                <i class="fas fa-certificate me-1"></i>Certificate Case
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark rounded-pill">
                                                <i class="fas fa-file-invoice-dollar me-1"></i>Challan Case
                                            </span>
                                        @endif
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

                                    @if($approval->rejection_reason)
                                        <div class="rejection-reason">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            <strong>Rejection Reason:</strong>
                                            {{ $approval->rejection_reason }}
                                        </div>
                                    @endif

                                    @if($approval->previous_rejection_reason)
                                        <div class="small text-muted mt-2">
                                            <i class="fas fa-history me-1"></i>
                                            <strong>Previous Rejection:</strong>
                                            {{ \Illuminate\Support\Str::limit($approval->previous_rejection_reason, 80) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- ▸ Right: Rejection Info --}}
                        <div class="col-lg-5 text-lg-end">
                            @if($approval->approver)
                                <div class="mb-2">
                                    <span class="text-muted small d-block">Rejected By</span>
                                    <strong class="text-danger">
                                        <i class="fas fa-user-times me-1"></i>
                                        {{ $approval->approver->name }}
                                    </strong>
                                </div>
                            @endif

                            @if($approval->re_inspection_requested_at)
                                <div class="text-muted small mb-2">
                                    <i class="fas fa-calendar-times me-1"></i>
                                    {{ $approval->re_inspection_requested_at->format('M d, Y h:i A') }}
                                </div>
                            @endif

                            <div class="text-muted small mb-2">
                                <i class="fas fa-clock me-1"></i>
                                {{ $approval->re_inspection_requested_at?->diffForHumans() ?? 'N/A' }}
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
                    <h4 class="fw-bold" style="color:var(--brand-success);">No Rejected Cases</h4>
                    <p class="text-muted mb-0">All cases have been handled smoothly.</p>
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