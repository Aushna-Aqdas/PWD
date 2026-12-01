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
        background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
        color: #fff;
        border-radius: 14px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 24px rgba(22, 163, 74, 0.25);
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
    }
    .stat-card.total::before   { background: #16a34a; }
    .stat-card.cert::before    { background: #0891b2; }
    .stat-card.challan::before { background: #f59e0b; }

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
    .type-icon.cert    { background: #e0f2fe; color: #0891b2; }
    .type-icon.challan { background: #fff3e0; color: #f57c00; }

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
    .meta-pill.ok { background: #dcfce7; color: #16a34a; }

    /* ── Buttons ── */
    .btn-brand {
        background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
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
        box-shadow: 0 6px 18px rgba(22,163,74,0.35);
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
            <h3><i class="fas fa-check-circle me-2"></i>Approved Cases</h3>
            <p>All cases approved by the Director (Certificate &amp; Challan)</p>
        </div>
        <a href="{{ route('director.amm.dashboard') }}" class="btn btn-light fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    {{-- ═══════════ STAT CARDS ═══════════ --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card total">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Approved</div>
                        <div class="stat-value text-success">{{ $totalApprovedCount }}</div>
                    </div>
                    <i class="fas fa-check-double stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card cert">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Certificate Approved</div>
                        <div class="stat-value" style="color:#0891b2;">{{ $certificateApprovedCount }}</div>
                    </div>
                    <i class="fas fa-certificate stat-icon" style="color:#0891b2;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card challan">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Challan Approved</div>
                        <div class="stat-value" style="color:#f59e0b;">{{ $challanApprovedCount }}</div>
                    </div>
                    <i class="fas fa-file-invoice-dollar stat-icon" style="color:#f59e0b;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════ APPROVED LIST ═══════════ --}}
    <div class="list-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color:var(--brand-success);">
                <i class="fas fa-list me-2"></i>Approved Cases
            </h5>
            <span class="badge rounded-pill bg-success px-3 py-2">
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
                                <div class="type-icon {{ $isCert ? 'cert' : 'challan' }}">
                                    <i class="fas {{ $isCert ? 'fa-certificate' : 'fa-file-invoice-dollar' }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="building-title">
                                            #{{ $building->id }} — {{ $building->buildingname }}
                                        </span>
                                        @if($isCert)
                                            <span class="badge bg-success rounded-pill">
                                                <i class="fas fa-certificate me-1"></i>Certificate
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark rounded-pill">
                                                <i class="fas fa-file-invoice-dollar me-1"></i>Challan
                                            </span>
                                        @endif
                                        @if($approval->approval_round > 1)
                                            <span class="badge bg-secondary rounded-pill">
                                                Round {{ $approval->approval_round }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $building->buildingaddress }}
                                    </div>

                                   <div class="d-flex flex-wrap gap-2">
    {{-- Tier 1 Status --}}
    @if($approval->tier1_compliant)
        <span class="meta-pill ok">
            <i class="fas fa-check-circle"></i> Tier 1: Compliant
        </span>
    @else
        <span class="meta-pill" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-times-circle"></i> Tier 1: Missing
        </span>
    @endif

    {{-- Tier 2 Status --}}
    @if($approval->tier2_compliant)
        <span class="meta-pill ok">
            <i class="fas fa-check-circle"></i> Tier 2: Compliant
        </span>
    @else
        <span class="meta-pill" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-times-circle"></i> Tier 2: Missing
        </span>
    @endif
</div>

                                    @if($approval->certificate_number ?? false)
                                        <div class="small mt-2">
                                            <i class="fas fa-certificate text-success me-1"></i>
                                            <strong>Certificate No:</strong> {{ $approval->certificate_number }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- ▸ Right: Approval Info --}}
                        <div class="col-lg-5 text-lg-end">
                            @if($approval->approver)
                                <div class="mb-2">
                                    <span class="text-muted small d-block">Approved By</span>
                                    <strong class="text-success">
                                        <i class="fas fa-user-check me-1"></i>
                                        {{ $approval->approver->name }}
                                    </strong>
                                </div>
                            @endif

                            @if($approval->approved_at)
                                <div class="text-muted small mb-2">
                                    <i class="fas fa-calendar-check me-1"></i>
                                    {{ $approval->approved_at->format('M d, Y h:i A') }}
                                </div>
                            @endif

                            @if($approval->director_remarks)
                                <div class="small text-muted mb-2 fst-italic">
                                    "{{ \Illuminate\Support\Str::limit($approval->director_remarks, 60) }}"
                                </div>
                            @endif

                            <a href="{{ route('director.amm.case-details', $approval->id) }}"
                               class="btn btn-brand btn-sm">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4 class="fw-bold" style="color:var(--brand-success);">No Approved Cases Yet</h4>
                    <p class="text-muted mb-0">Approved certificates and challans will appear here.</p>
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