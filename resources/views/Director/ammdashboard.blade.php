@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    .page-header {
        background: linear-gradient(135deg, #1a2a6c, #2d4373, #4a6fa5);
        padding: 25px 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        color: white;
        box-shadow: 0 4px 20px rgba(26, 42, 108, 0.3);
    }
    .page-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 28px;
    }
    .page-header h2 i {
        margin-right: 12px;
        color: #ffd700;
    }
    .page-header p {
        margin: 8px 0 0 0;
        opacity: 0.85;
        font-size: 15px;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 22px 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border-left: 4px solid #2563eb;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    .stat-card .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
        float: right;
    }
    .stat-card .stat-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .stat-card .stat-icon.green { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .stat-card .stat-icon.red { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .stat-card .stat-icon.yellow { background: linear-gradient(135deg, #eab308, #ca8a04); }

    .stat-card .stat-label {
        font-size: 14px;
        color: #6b7280;
        font-weight: 500;
        margin-bottom: 4px;
    }
    .stat-card .stat-value {
        font-size: 30px;
        font-weight: 700;
        color: #1e293b;
    }
    .stat-card .stat-value.blue { color: #2563eb; }
    .stat-card .stat-value.green { color: #16a34a; }
    .stat-card .stat-value.red { color: #dc2626; }
    .stat-card .stat-value.yellow { color: #ca8a04; }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 3px solid #e2e8f0;
    }
    .section-title i {
        color: #2563eb;
        margin-right: 10px;
    }

    .compliance-box {
        text-align: center;
        padding: 20px 15px;
        border-radius: 12px;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        transition: all 0.2s ease;
        height: 100%;
    }
    .compliance-box:hover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .compliance-box .number {
        font-size: 32px;
        font-weight: 700;
    }
    .compliance-box .label {
        font-size: 14px;
        color: #64748b;
        margin-top: 4px;
        font-weight: 500;
    }
    .compliance-box .label i {
        margin-right: 5px;
    }
    .compliance-box .text-success { color: #16a34a; }
    .compliance-box .text-danger { color: #dc2626; }
    .compliance-box .text-warning { color: #ca8a04; }

    .fine-box {
        text-align: center;
        padding: 20px 15px;
        border-radius: 12px;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        height: 100%;
        transition: all 0.2s ease;
    }
    .fine-box:hover {
        transform: translateY(-3px);
    }
    .fine-box .amount {
        font-size: 28px;
        font-weight: 700;
    }
    .fine-box .label {
        font-size: 14px;
        color: #64748b;
        margin-top: 4px;
        font-weight: 500;
    }
    .fine-box .amount.gray { color: #475569; }
    .fine-box .amount.green { color: #16a34a; }
    .fine-box .amount.red { color: #dc2626; }
    .fine-box.border-green { border-color: #16a34a; background: #f0fdf4; }
    .fine-box.border-red { border-color: #dc2626; background: #fef2f2; }
    .fine-box.border-gray { border-color: #94a3b8; }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }
    .table-custom thead th {
        background: #f1f5f9;
        padding: 12px 15px;
        font-weight: 600;
        color: #475569;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }
    .table-custom tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 14px;
    }
    .table-custom tbody tr:hover {
        background: #f8fafc;
    }
    .table-custom .badge-violations {
        background: #dc2626;
        color: white;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }
    .table-custom .badge-type {
        background: #3b82f6;
        color: white;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .btn-view {
        background: #2563eb;
        color: white;
        border: none;
        padding: 5px 14px;
        border-radius: 8px;
        font-size: 13px;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-block;
    }
    .btn-view:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-1px);
    }

    .debug-box {
        background: #fffbeb;
        border: 2px solid #f59e0b;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }
    .debug-box h4 {
        color: #92400e;
        margin: 0 0 12px 0;
        font-weight: 600;
    }
    .debug-box table {
        width: 100%;
        background: white;
        border-collapse: collapse;
        font-size: 14px;
        border-radius: 8px;
        overflow: hidden;
    }
    .debug-box th {
        background: #f3f4f6;
        padding: 10px 15px;
        border: 1px solid #d1d5db;
        text-align: left;
    }
    .debug-box td {
        padding: 10px 15px;
        border: 1px solid #d1d5db;
    }
    .debug-box .val {
        font-weight: 600;
        color: #2563eb;
    }

    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        margin-bottom: 25px;
        overflow: hidden;
    }
    .card-custom .card-header-custom {
        background: #f8fafc;
        padding: 18px 22px;
        border-bottom: 2px solid #e2e8f0;
    }
    .card-custom .card-body-custom {
        padding: 22px;
    }

    .clickable-main-card {
        background: white;
        border-radius: 16px;
        padding: 35px 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        text-align: center;
        height: 100%;
        border: 3px solid transparent;
        position: relative;
        overflow: hidden;
    }
    .clickable-main-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #2563eb, #3b82f6);
        transition: height 0.3s ease;
    }
    .clickable-main-card:hover::before {
        height: 8px;
    }
    .clickable-main-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.12);
        border-color: #e2e8f0;
    }
    .clickable-main-card:active {
        transform: scale(0.97);
    }
    .clickable-main-card .main-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-size: 36px;
        color: white;
    }
    .clickable-main-card .main-icon.building { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .clickable-main-card .main-icon.district { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .clickable-main-card .main-title {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }
    .clickable-main-card .main-subtitle {
        font-size: 15px;
        color: #64748b;
        margin-bottom: 15px;
    }
    .clickable-main-card .main-count {
        display: inline-block;
        background: #f1f5f9;
        padding: 6px 20px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        color: #475569;
    }
    .clickable-main-card .main-count i {
        margin-right: 8px;
        color: #2563eb;
    }
    .clickable-main-card .click-hint {
        margin-top: 15px;
        font-size: 13px;
        color: #94a3b8;
    }
    .clickable-main-card .click-hint i {
        animation: bounceRight 1.5s infinite;
    }

    @keyframes bounceRight {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(5px); }
    }

    .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    .modal-header-custom {
        background: linear-gradient(135deg, #1a2a6c, #2d4373, #4a6fa5);
        color: white;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }
    .modal-header-custom h5 {
        font-weight: 700;
        margin: 0;
    }
    .modal-header-custom h5 i {
        margin-right: 10px;
        color: #ffd700;
    }
    .modal-header-custom .btn-close {
        filter: brightness(0) invert(1);
    }
    .modal-body-custom {
        padding: 24px;
        max-height: 75vh;
        overflow-y: auto;
    }

    .modal-stat-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 15px 20px;
        text-align: center;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .modal-stat-box:hover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .modal-stat-box .number {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
    }
    .modal-stat-box .label {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    .badge-status {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-status.compliant { background: #dcfce7; color: #16a34a; }
    .badge-status.non-compliant { background: #fee2e2; color: #dc2626; }
    .badge-status.needs-improvement { background: #fef3c7; color: #ca8a04; }
</style>

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2><i class="fas fa-wheelchair"></i> Accessibility & Mobility Dashboard</h2>
                <p><i class="fas fa-building me-1"></i> Overview of building accessibility inspections, violations, and compliance status</p>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                    <i class="fas fa-calendar-alt me-2 text-primary"></i> {{ date('d M Y') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-building"></i></div>
                <div class="stat-label">Total Buildings</div>
                <div class="stat-value blue">{{ $totalBuildings ?? 0 }}</div>
                <small class="text-muted"><i class="fas fa-arrow-up text-success"></i> {{ $totalBuildings ?? 0 }} total</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stat-card" style="border-left-color: #16a34a;">
                <div class="stat-icon green"><i class="fas fa-clipboard-check"></i></div>
                <div class="stat-label">Total Assessments</div>
                <div class="stat-value green">{{ $totalAssessments ?? 0 }}</div>
                <small class="text-muted"><i class="fas fa-check-circle text-success"></i> Buildings inspected</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stat-card" style="border-left-color: #dc2626;">
                <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-label">Total Violations</div>
                <div class="stat-value red">{{ $totalFactors ?? 0 }}</div>
                <small class="text-muted"><i class="fas fa-times-circle text-danger"></i> Non-compliant factors</small>
            </div>
        </div>
    </div>
{{-- ═══════════ APPROVAL STATUS CARDS ═══════════ --}}
<div class="row g-4 mb-4">
    {{-- Approved --}}
    <div class="col-xl-4 col-lg-6 col-md-6">
        <div class="stat-card" style="border-left-color: #16a34a;">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-label">Approved Cases</div>
            <div class="stat-value green">{{ $approvedCases ?? 0 }}</div>
            <small class="text-muted">
                <i class="fas fa-thumbs-up text-success"></i> Certificate + Challan approved
            </small>
        </div>
    </div>

    {{-- Pending --}}
    <div class="col-xl-4 col-lg-6 col-md-6">
        <div class="stat-card" style="border-left-color: #eab308;">
            <div class="stat-icon yellow"><i class="fas fa-hourglass-half"></i></div>
            <div class="stat-label">Pending Cases</div>
            <div class="stat-value yellow">{{ $pendingCases ?? 0 }}</div>
            <small class="text-muted">
                <i class="fas fa-clock text-warning"></i> Awaiting director review
            </small>
        </div>
    </div>

    {{-- Rejected --}}
    <div class="col-xl-4 col-lg-6 col-md-6">
        <div class="stat-card" style="border-left-color: #dc2626;">
            <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
            <div class="stat-label">Rejected / Re-Inspection</div>
            <div class="stat-value red">{{ $rejectedCases ?? 0 }}</div>
            <small class="text-muted">
                <i class="fas fa-redo text-danger"></i> Sent back to inspector
            </small>
        </div>
    </div>
</div>
    {{-- Compliance Status --}}
    <div class="card-custom">
        <div class="card-header-custom">
            <h5 class="section-title mb-0"><i class="fas fa-check-double"></i> Compliance Status</h5>
        </div>
        <div class="card-body-custom">
            @if(isset($complianceStats) && $complianceStats->count() > 0)
                <div class="row g-3">
                    @foreach($complianceStats as $stat)
                        <div class="col-md-3 col-sm-6">
                            <div class="compliance-box">
                                <div class="number 
                                    @if($stat->assessment == 'Yes') text-success
                                    @elseif($stat->assessment == 'No') text-danger
                                    @elseif($stat->assessment == 'Needs Improvement') text-warning
                                    @endif">
                                    {{ $stat->count }}
                                </div>
                                <div class="label">
                                    @if($stat->assessment == 'Yes')
                                        <i class="fas fa-check-circle text-success"></i> Compliant
                                    @elseif($stat->assessment == 'No')
                                        <i class="fas fa-times-circle text-danger"></i> Non-Compliant
                                    @elseif($stat->assessment == 'Needs Improvement')
                                        <i class="fas fa-exclamation-circle text-warning"></i> Needs Improvement
                                    @else($stat->assessment == 'Not Defined')
                                        <i class="fas fa-question-circle text-muted"></i> Not Defined
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center py-3"><i class="fas fa-database me-2"></i>No compliance data available</p>
            @endif
        </div>
    </div>

    {{-- ===== 2 CLICKABLE MAIN CARDS ===== --}}
    <div class="row g-4 mb-4">
        {{-- Building Type Card --}}
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="clickable-main-card" onclick="openBuildingTypeModal()">
                <div class="main-icon building"><i class="fas fa-building"></i></div>
                <h3 class="main-title">Building Type</h3>
                <p class="main-subtitle">View complete building type statistics</p>
                <span class="main-count"><i class="fas fa-chart-simple"></i> {{ $buildingTypeStats->count() ?? 0 }} Types</span>
                <div class="click-hint"><i class="fas fa-arrow-right"></i> Click to view details</div>
            </div>
        </div>

        {{-- District Wise Card --}}
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="clickable-main-card" onclick="openDistrictModal()">
                <div class="main-icon district"><i class="fas fa-map-marker-alt"></i></div>
                <h3 class="main-title"> District-wise</h3>
                <p class="main-subtitle">View complete district wise statistics</p>
                <span class="main-count"><i class="fas fa-chart-simple"></i> {{ $districtStats->count() ?? 0 }} Districts</span>
                <div class="click-hint"><i class="fas fa-arrow-right"></i> Click to view details</div>
            </div>
        </div>
    {{-- Approved Cases --}}
    <div class="col-xl-3 col-lg-4 col-md-6">
 <div class="clickable-main-card" onclick="window.open('{{ route('director.amm.approved-cases') }}', '_blank')">
            <div class="main-icon" style="background: linear-gradient(135deg, #22c55e, #16a34a);">                
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="main-title">Approved</h3>
            <p class="main-subtitle">Approved cases overview</p>
            <span class="main-count"><i class="fas fa-thumbs-up"></i> {{ $approvedCases ?? 0 }} Approved</span>
            <div class="click-hint"><i class="fas fa-arrow-right"></i> Click to view details</div>
        </div>
    </div>
 {{-- Rejected Cases Card --}}
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="clickable-main-card" onclick="window.open('{{ route('director.amm.rejected-cases') }}', '_blank')">
            <div class="main-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                <i class="fas fa-times-circle"></i>
            </div>
            <h3 class="main-title">Rejected</h3>
            <p class="main-subtitle">Re-inspection cases overview</p>
            <span class="main-count"><i class="fas fa-redo"></i> {{ $rejectedCases ?? 0 }} Rejected</span>
            <div class="click-hint"><i class="fas fa-arrow-right"></i> Click to view details</div>
        </div>
    </div>
    {{-- Reports Card --}}
<div class="col-xl-3 col-lg-4 col-md-6">
    <div class="clickable-main-card" onclick="window.open('{{ route('director.amm.reports-list') }}', '_blank')" style="padding: 20px 15px;">
        <div class="main-icon" style="background: linear-gradient(135deg, #0dcaf0, #0aa2c0); width: 50px; height: 50px; font-size: 22px; margin-bottom: 12px;">
            <i class="fas fa-file-alt"></i>
        </div>
        <h3 class="main-title" style="font-size: 17px; margin-bottom: 5px;">Reports</h3>
        <p class="main-subtitle" style="font-size: 12px; margin-bottom: 10px;">1st visit reports</p>
        <span class="main-count" style="font-size: 11px; padding: 4px 12px;">
            <i class="fas fa-list"></i> {{ $reportGeneratedCases ?? 0 }} Reports
        </span>
        <div class="click-hint" style="font-size: 11px; margin-top: 10px;">
            <i class="fas fa-external-link-alt"></i> Click to view details
        </div>
    </div>
</div>
</div>

   {{-- Buildings --}}
<div class="card-custom">
    <div class="card-header-custom d-flex align-items-center justify-content-between">
        <h5 class="section-title mb-0">
            <i class="fas fa-clock text-info me-2"></i> Assessments
        </h5>
        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
            <i class="fas fa-building me-1"></i> {{ $allBuildings->total() }} Total Records
        </span>
    </div>
    <div class="card-body-custom p-0">
        @if($allBuildings->count() > 0)
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Building</th>
                            <th>Type</th>
                            <th style="width: 100px;">Violations</th>
                            <th style="width: 130px;">Date</th>
                            <th style="width: 100px;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allBuildings as $index => $building)
                            <tr>
                                <td>
                                    <strong>{{ $allBuildings->firstItem() + $index }}</strong>
                                </td>
                                <td>
                                    <i class="fas fa-building text-primary me-2"></i>
                                    {{ $building->buildingname }}
                                </td>
                                <td>
                                    <span class="badge-type 
                                        @if($building->buildingtype == 'hospital') bg-primary
                                        @elseif($building->buildingtype == 'school_university') bg-success
                                        @elseif($building->buildingtype == 'government_office') bg-info
                                        @elseif($building->buildingtype == 'bank') bg-warning text-dark
                                        @elseif($building->buildingtype == 'shopping_mall') bg-danger
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $building->buildingtype)) ?: 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    @if(($building->factors_count ?? 0) > 0)
                                        <span class="badge-violations">{{ $building->factors_count ?? 0 }}</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                            <i class="fas fa-check-circle me-1"></i> 0
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <i class="far fa-calendar-alt me-1 text-muted"></i>
                                    {{ $building->created_at->format('d M Y') }}
                                </td>
                                <td class="text-center">
                                    <a href="/challan/{{ $building->id }}" class="btn-view">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

       {{-- ===== PAGINATION ===== --}}
<div class="d-flex justify-content-between align-items-center p-3 border-top">
    <div>
        <small class="text-muted">
            <i class="fas fa-list me-1"></i> 
            Showing {{ $allBuildings->firstItem() }} to {{ $allBuildings->lastItem() }} 
            of <strong>{{ $allBuildings->total() }}</strong> records
        </small>
    </div>
    <div>
        {{ $allBuildings->links('pagination::bootstrap-4') }}
    </div>
</div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-database fa-3x text-muted mb-3 d-block"></i>
                <p class="text-muted mb-0">No buildings found</p>
            </div>
        @endif
    </div>

</div>

{{-- ===== MODAL ===== --}}
<div class="modal fade" id="statsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-custom">
                <h5><i class="fas fa-chart-bar"></i> <span id="modalTitle">Details</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body-custom" id="modalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Store data globally
    let buildingTypeData = @json($buildingTypeStats);
    let districtData = @json($districtStats);
    let buildingsData = @json($allBuildingsData ?? []);

    // Helper function
    function ucFirst(str) {
        if (!str) return 'Not Specified';
        return str.charAt(0).toUpperCase() + str.slice(1).replace('_', ' ');
    }

    // ===== BUILDING TYPE MODAL =====
    function openBuildingTypeModal() {
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');

        modalTitle.innerHTML = `Building Type Statistics`;

        let totalBuildings = buildingTypeData.reduce((sum, item) => sum + item.count, 0);
        let totalViolations = 0;

        buildingTypeData.forEach(item => {
            let typeBuildings = buildingsData.filter(b => b.buildingtype === item.buildingtype);
            typeBuildings.forEach(b => { totalViolations += b.factors_count || 0; });
        });

        modalBody.innerHTML = `
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="modal-stat-box">
                        <div class="number">${buildingTypeData.length}</div>
                        <div class="label"><i class="fas fa-tags me-1"></i> Total Types</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="modal-stat-box">
                        <div class="number">${totalBuildings}</div>
                        <div class="label"><i class="fas fa-building me-1"></i> Total Buildings</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="modal-stat-box">
                        <div class="number">${totalViolations}</div>
                        <div class="label"><i class="fas fa-exclamation-triangle me-1"></i> Total Violations</div>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-3"><i class="fas fa-list me-2"></i> Building Type Wise Breakdown</h6>
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead style="background: #f1f5f9;">
                        <tr>
                            <th>#</th>
                            <th>Building Type</th>
                            <th>Total Buildings</th>
                            <th>Total Violations</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${buildingTypeData.map((item, index) => {
                            let typeBuildings = buildingsData.filter(b => b.buildingtype === item.buildingtype);
                            let violations = typeBuildings.reduce((sum, b) => sum + (b.factors_count || 0), 0);
                            let status = violations === 0 ? 'Compliant' : 'Needs Attention';
                            let statusClass = violations === 0 ? 'compliant' : 'non-compliant';
                            return `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td><strong>${ucFirst(item.buildingtype)}</strong></td>
                                    <td><span class="badge bg-primary">${item.count}</span></td>
                                    <td><span class="badge bg-danger">${violations}</span></td>
                                    <td><span class="badge-status ${statusClass}">${status}</span></td>
                                </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
            </div>
        `;

        const modal = new bootstrap.Modal(document.getElementById('statsModal'));
        modal.show();
    }

    // ===== DISTRICT WISE MODAL =====
    function openDistrictModal() {
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');

        modalTitle.innerHTML = `District Wise Statistics`;

        let totalBuildings = districtData.reduce((sum, item) => sum + item.count, 0);
        let totalViolations = 0;

        districtData.forEach(item => {
            let districtId = parseInt(item.id);
            let districtBuildings = buildingsData.filter(b => parseInt(b.buildingcity) === districtId);
            districtBuildings.forEach(b => { totalViolations += b.factors_count || 0; });
        });

        modalBody.innerHTML = `
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="modal-stat-box">
                        <div class="number">${districtData.length}</div>
                        <div class="label"><i class="fas fa-map-pin me-1"></i> Total Districts</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="modal-stat-box">
                        <div class="number">${totalBuildings}</div>
                        <div class="label"><i class="fas fa-building me-1"></i> Total Buildings</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="modal-stat-box">
                        <div class="number">${totalViolations}</div>
                        <div class="label"><i class="fas fa-exclamation-triangle me-1"></i> Total Violations</div>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-3"><i class="fas fa-list me-2"></i> District Wise Breakdown</h6>
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead style="background: #f1f5f9;">
                        <tr>
                            <th>#</th>
                            <th>District</th>
                            <th>Total Buildings</th>
                            <th>Total Violations</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${districtData.map((item, index) => {
                            let districtId = parseInt(item.id);
                            let districtBuildings = buildingsData.filter(b => parseInt(b.buildingcity) === districtId);
                            let violations = districtBuildings.reduce((sum, b) => sum + (b.factors_count || 0), 0);
                            let status = violations === 0 ? 'Compliant' : 'Needs Attention';
                            let statusClass = violations === 0 ? 'compliant' : 'non-compliant';
                            return `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td><strong>${item.district_name || 'Not Specified'}</strong></td>
                                    <td><span class="badge bg-primary">${item.count}</span></td>
                                    <td><span class="badge bg-danger">${violations}</span></td>
                                    <td><span class="badge-status ${statusClass}">${status}</span></td>
                                </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
            </div>
        `;

        const modal = new bootstrap.Modal(document.getElementById('statsModal'));
        modal.show();
    }
</script>
  <div class="footer box d-flex justify-content-center align-items-center">
                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
            </div>
        </div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@endsection