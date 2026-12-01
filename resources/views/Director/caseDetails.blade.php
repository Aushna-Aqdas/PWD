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

    /* ── Cards ── */
    .info-card {
        border: 0;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .info-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eef2f5;
        padding: 1rem 1.5rem;
        font-weight: 700;
        color: var(--brand-primary);
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .info-card .card-body { padding: 1.5rem; }

    /* ── Data Row ── */
    .data-row { margin-bottom: 1rem; }
    .data-row:last-child { margin-bottom: 0; }
    .data-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #94a3b8;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    .data-value {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
    }

    /* ── Tier Cards ── */
    .tier-card {
        border-radius: 12px;
        padding: 1.25rem;
        height: 100%;
        position: relative;
        border-left: 4px solid;
    }
    .tier-card.compliant {
        background: linear-gradient(135deg, #e8f5e9 0%, #d4ebd7 100%);
        border-color: var(--brand-success);
    }
    .tier-card.missing {
        background: linear-gradient(135deg, #ffebee 0%, #ffdadf 100%);
        border-color: var(--brand-danger);
    }
    .tier-card h6 {
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #1e293b;
    }
    .tier-progress {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 500;
    }
    .tier-missing-list {
        margin: 0.75rem 0 0;
        padding-left: 1.25rem;
        font-size: 0.85rem;
        color: var(--brand-danger);
    }
    .tier-missing-list li { margin-bottom: 0.25rem; }

    /* ── Table ── */
    .factors-table {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eef2f5;
    }
    .factors-table table { margin: 0; }
    .factors-table thead th {
        background: linear-gradient(135deg, #2e7d32 0%, #1a5f23 100%);
        color: #fff;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        font-weight: 600;
        border: 0;
        padding: 0.85rem 1rem;
        white-space: nowrap;
    }
    .factors-table tbody td {
        padding: 0.85rem 1rem;
        vertical-align: middle;
        border-color: #eef2f5;
        font-size: 0.9rem;
    }
    .factors-table tbody tr:hover { background: #f8fdf8; }

    .evidence-thumb {
        width: 60px;
        height: 45px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 2px solid #e8f5e9;
        transition: transform 0.2s;
    }
    .evidence-thumb:hover { transform: scale(1.08); }

    /* ── Audit Trail ── */
    .audit-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #eef2f5;
    }
    .audit-item:last-child { border-bottom: 0; }
    .audit-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #a5d6a7;
        flex-shrink: 0;
        margin-top: 6px;
    }

    /* ── Action Panel ── */
    .action-panel {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .action-panel .card-header {
        background: linear-gradient(135deg, #1a5f23 0%, #2e7d32 100%);
        color: #fff;
        padding: 1rem 1.5rem;
        border: 0;
    }
    .action-panel .card-header h5 { margin: 0; color: #fff; font-weight: 700; }
    .action-panel .card-body { padding: 1.5rem; }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 1rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
    }
    .status-pending   { background: #fff3e0; color: #e65100; }
    .status-approved  { background: #e8f5e9; color: #1b5e20; }
    .status-rejected  { background: #ffebee; color: #b71c1c; }

    .btn-brand {
        background: linear-gradient(135deg, #2e7d32 0%, #1a5f23 100%);
        border: 0;
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        transition: all 0.25s;
    }
    .btn-brand:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(46,125,50,0.35);
    }
    .btn-danger-soft {
        background: #fff;
        border: 2px solid var(--brand-danger);
        color: var(--brand-danger);
        font-weight: 600;
        border-radius: 10px;
        padding: 0.7rem 1.5rem;
        transition: all 0.25s;
    }
    .btn-danger-soft:hover {
        background: var(--brand-danger);
        color: #fff;
    }

    /* ── Rejection Alert ── */
    .rejection-banner {
        border-radius: 12px;
        border: 0;
        border-left: 5px solid var(--brand-warning);
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 992px) {
        .sticky-top { position: relative !important; top: 0 !important; }
    }
    @media (max-width: 768px) {
        .page-header { padding: 1.25rem; }
        .info-card .card-body { padding: 1rem; }
    }
</style>

<div class="container-fluid py-4">

    {{-- ═══════════ PAGE HEADER ═══════════ --}}
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3><i class="fas fa-file-signature me-2"></i>Case Details</h3>
            <p>Case #{{ $approval->id }} — Round {{ $approval->approval_round }}</p>
        </div>
        <a href="{{ route('director.amm.pending-approvals') }}" class="btn btn-light fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <div class="row g-4">

        {{-- ═══════════ LEFT COLUMN ═══════════ --}}
        <div class="col-lg-8">

            {{-- Previous Rejection Banner --}}
            @if($approval->previous_rejection_reason)
                <div class="rejection-banner">
                    <i class="fas fa-history me-2" style="color:var(--brand-warning);"></i>
                    <strong>Previous Rejection (Round {{ $approval->approval_round - 1 }}):</strong>
                    {{ $approval->previous_rejection_reason }}
                </div>
            @endif

            {{-- Building Info --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-building"></i>
                    Building Information
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="data-row">
                                <div class="data-label">Building Name</div>
                                <div class="data-value">{{ $building->buildingname }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-row">
                                <div class="data-label">Type</div>
                                <div class="data-value">{{ $building->buildingtype }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-row">
                                <div class="data-label">Address</div>
                                <div class="data-value">{{ $building->buildingaddress }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-row">
                                <div class="data-label">Ownership</div>
                                <div class="data-value">{{ $building->buildingownership }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-row">
                                <div class="data-label">Focal Person</div>
                                <div class="data-value">{{ $building->focalperson ?: 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-row">
                                <div class="data-label">Phone</div>
                                <div class="data-value">{{ $building->phoneno ?: 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tier Compliance --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-layer-group"></i>
                    Tier Compliance
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        {{-- Tier 1 --}}
                        <div class="col-md-6">
                            <div class="tier-card {{ $tierStatus['tier1_compliant'] ? 'compliant' : 'missing' }}">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0">Tier 1 — Basic Access</h6>
                                    @if($tierStatus['tier1_compliant'])
                                        <span class="badge bg-success rounded-pill">Compliant</span>
                                    @else
                                        <span class="badge bg-danger rounded-pill">Missing</span>
                                    @endif
                                </div>
                                <div class="tier-progress">
                                    <i class="fas fa-chart-line me-1"></i>
                                    {{ $tierStatus['tier1_completed'] }}/{{ $tierStatus['tier1_total'] }} factors compliant
                                </div>
                                @if(!empty($tierStatus['tier1_missing']))
                                    <ul class="tier-missing-list">
                                        @foreach($tierStatus['tier1_missing'] as $missing)
                                            <li>{{ $missing }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                        {{-- Tier 2 --}}
                        <div class="col-md-6">
                            <div class="tier-card {{ $tierStatus['tier2_compliant'] ? 'compliant' : 'missing' }}">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0">Tier 2 — Functional</h6>
                                    @if($tierStatus['tier2_compliant'])
                                        <span class="badge bg-success rounded-pill">Compliant</span>
                                    @else
                                        <span class="badge bg-danger rounded-pill">Missing</span>
                                    @endif
                                </div>
                                <div class="tier-progress">
                                    <i class="fas fa-chart-line me-1"></i>
                                    {{ $tierStatus['tier2_completed'] }}/{{ $tierStatus['tier2_total'] }} factors compliant
                                </div>
                                @if(!empty($tierStatus['tier2_missing']))
                                    <ul class="tier-missing-list">
                                        @foreach($tierStatus['tier2_missing'] as $missing)
                                            <li>{{ $missing }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Factors Table --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-clipboard-check"></i>
                    All Factors / Evidence
                </div>
                <div class="card-body p-0">
                    <div class="factors-table border-0">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Factor</th>
                                        <th>Assessment</th>
                                        <th>Evidence</th>
                                        <th class="text-end">Fine (PKR)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($building->factors as $idx => $factor)
                                        @php $a = strtolower($factor->assessment ?? ''); @endphp
                                        <tr>
                                            <td class="text-muted">{{ $idx + 1 }}</td>
                                            <td><strong>{{ $factor->factor }}</strong></td>
                                            <td>
                                                @if(in_array($a, ['yes', 'compliant']))
                                                    <span class="badge bg-success rounded-pill">✅ Yes</span>
                                                @elseif($a === 'no')
                                                    <span class="badge bg-danger rounded-pill">❌ No</span>
                                                @elseif($a === 'needs improvement')
                                                    <span class="badge bg-warning rounded-pill">⚠️ Needs Improv.</span>
                                                @else
                                                    <span class="badge bg-secondary rounded-pill">{{ $factor->assessment ?: 'N/A' }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($factor->picture)
                                                    <img src="{{ asset('assets/buildingassessment/pictures/' . $factor->picture) }}"
                                                         class="evidence-thumb"
                                                         data-bs-toggle="modal"
                                                         data-bs-target="#imgModal"
                                                         data-img="{{ asset('assets/buildingassessment/pictures/' . $factor->picture) }}"
                                                         data-label="{{ $factor->factor }}"
                                                         alt="{{ $factor->factor }}">
                                                @else
                                                    <span class="text-muted small"><i class="fas fa-image me-1"></i>No image</span>
                                                @endif
                                            </td>
                                            <td class="text-end fw-bold {{ $factor->fine > 0 ? 'text-danger' : 'text-muted' }}">
                                                {{ $factor->fine > 0 ? number_format($factor->fine, 2) : '—' }}
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if($totalFine > 0)
                                        <tr style="background:#fff3e0;">
                                            <td colspan="4" class="text-end fw-bold">Total Fine:</td>
                                            <td class="text-end fw-bold text-danger">PKR {{ number_format($totalFine, 2) }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Audit Trail --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-history"></i>
                    Audit Trail
                </div>
                <div class="card-body">
                    @forelse($approval->logs as $log)
                        <div class="audit-item">
                            <div class="audit-dot"></div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between flex-wrap gap-2 mb-1">
                                    <strong class="text-capitalize">
                                        {{ str_replace('_', ' ', $log->action) }}
                                    </strong>
                                    <small class="text-muted">
                                        {{ $log->created_at->format('M d, Y h:i A') }}
                                    </small>
                                </div>
                                <small class="text-muted d-block">
    <i class="fas fa-user me-1"></i>
    {{ $log->performer->name ?? 'System' }}
    
    @if($log->previous_status)
        @php
            \Log::info("Status changed by {$log->performer->name}: {$log->previous_status} to {$log->new_status}");
        @endphp
    @endif
</small>
                                @if($log->remarks)
                                    <div class="small mt-2 p-2 rounded" style="background:#f8fafc; border-left:3px solid #a5d6a7;">
                                        {{ $log->remarks }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No logs yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ═══════════ RIGHT COLUMN — ACTION PANEL ═══════════ --}}
        <div class="col-lg-4">
            <div class="action-panel sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5><i class="fas fa-gavel me-2"></i>Director Action</h5>
                </div>
                <div class="card-body">

                    {{-- Status --}}
                    <div class="mb-3">
                        <div class="data-label mb-2">Current Status</div>
                        @php
                            $statusClass = 'status-pending';
                            if (str_contains($approval->status, 'approved')) $statusClass = 'status-approved';
                            if (str_contains($approval->status, 'rejected')) $statusClass = 'status-rejected';
                        @endphp
                        <span class="status-pill {{ $statusClass }}">
                            <i class="fas fa-circle" style="font-size:0.5rem;"></i>
                            {{ ucwords(str_replace('_', ' ', $approval->status)) }}
                        </span>
                    </div>

                    {{-- Type --}}
                    <div class="mb-4">
                        <div class="data-label mb-2">Approval Type</div>
                        @if($approval->approval_type === 'certificate')
                            <span class="status-pill" style="background:#e8f5e9; color:#1b5e20;">
                                Certificate
                            </span>
                        @else
                            <span class="status-pill" style="background:#fff3e0; color:#e65100;">
                                Challan
                            </span>
                        @endif
                    </div>

                    <hr>

                    {{-- Actions --}}
                    @if($approval->status === 'pending')

                        {{-- Approve Form --}}
                        <form action="{{ $approval->approval_type === 'certificate' 
                            ? route('director.amm.approve-certificate', $approval->id)
                            : route('director.amm.approve-challan', $approval->id) }}" 
                            method="POST" class="mb-3">
                            @csrf
                            <label class="data-label mb-2">Remarks (optional)</label>
                            <textarea name="remarks" class="form-control mb-3" rows="2"
                                placeholder="Add remarks..."></textarea>
                            <button type="submit" class="btn btn-brand w-100"
                                onclick="return confirm('Approve this case?')">
                                <i class="fas fa-check-circle me-1"></i>
                                Approve {{ ucfirst($approval->approval_type) }}
                            </button>
                        </form>

                        <button type="button" class="btn btn-danger-soft w-100" 
                            data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="fas fa-times-circle me-1"></i> Reject / Re-Inspect
                        </button>

                    @else
                        <div class="alert alert-secondary border-0 mb-0">
                            <i class="fas fa-check-circle me-1"></i>
                            <strong>Case Processed</strong>
                            <div class="small mt-2">
                                <strong>Status:</strong> 
                                {{ ucwords(str_replace('_', ' ', $approval->status)) }}
                            </div>
                            @if($approval->approver)
                                <div class="small mt-1">
                                    <i class="fas fa-user me-1"></i>
                                    {{ $approval->approver->name }}
                                </div>
                                <div class="small">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $approval->approved_at?->format('M d, Y h:i A') }}
                                </div>
                            @endif
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ IMAGE MODAL ═══════════ --}}
<div class="modal fade" id="imgModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:0; border-radius:14px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1a5f23,#2e7d32); color:#fff; border:0;">
                <h5 class="modal-title" id="imgLabel">Evidence</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" style="padding:1.5rem;">
                <img id="modalImg" src="" class="img-fluid rounded" alt="">
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ REJECT MODAL ═══════════ --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:0; border-radius:14px; overflow:hidden;">
            <form action="{{ route('director.amm.reject-case', $approval->id) }}" method="POST">
                @csrf
                <div class="modal-header" style="background:linear-gradient(135deg,#c62828,#d32f2f); color:#fff; border:0;">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Reject Case
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">
                        This case will be sent back to the inspector for re-inspection.
                        Please provide a clear reason.
                    </p>
                    <label class="form-label fw-bold">
                        Rejection Reason <span class="text-danger">*</span>
                    </label>
                    <textarea name="rejection_reason" class="form-control" rows="4" required
                        placeholder="e.g. Ramp slope measurement is incorrect. Please re-inspect and update."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-paper-plane me-1"></i> Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('imgModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function(e) {
            const btn = e.relatedTarget;
            document.getElementById('modalImg').src = btn.dataset.img;
            document.getElementById('imgLabel').textContent = btn.dataset.label;
        });
    }
});
</script>

@endsection