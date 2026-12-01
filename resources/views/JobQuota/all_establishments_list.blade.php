@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- SheetJS Library for Excel Export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<style>
    body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
    
    .main-card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; background: white; }
    
    /* Modern Filter Cards */
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid #edf2f9;
        box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        position: relative;
        overflow: hidden;
    }
    .filter-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
    
    /* Left border indicator */
    .filter-card::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; }
    
    .filter-card.all::before { background: #4e73df; }
    .filter-card.green::before { background: #1cc88a; }
    .filter-card.yellow::before { background: #f6c23e; }
    .filter-card.red::before { background: #e74a3b; }
    .filter-card.pending::before { background: #858796; }

    .filter-card.active { border-color: transparent; }
    .filter-card.active.all { background: #4e73df; color: white; }
    .filter-card.active.green { background: #1cc88a; color: white; }
    .filter-card.active.yellow { background: #f6c23e; color: white; }
    .filter-card.active.red { background: #e74a3b; color: white; }
    .filter-card.active.pending { background: #858796; color: white; }
    
    .filter-card.active h4, .filter-card.active p, .filter-card.active i { color: white !important; }

    .filter-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    .filter-card.all .filter-icon { background: #eaecf4; color: #4e73df; }
    .filter-card.green .filter-icon { background: #e3f8e9; color: #1cc88a; }
    .filter-card.yellow .filter-icon { background: #fff4de; color: #f6c23e; }
    .filter-card.red .filter-icon { background: #fbe4e4; color: #e74a3b; }
    .filter-card.pending .filter-icon { background: #eaecf4; color: #858796; }

    .filter-card.active .filter-icon { background: rgba(255,255,255,0.2); color: white; }

    .filter-info h4 { margin: 0; font-size: 24px; font-weight: 700; color: #333; }
    .filter-info p { margin: 0; font-size: 13px; color: #888; font-weight: 500; }

    /* Table Style */
    .table thead th { background: #f8f9fc; color: #6c757d; font-weight: 600; border-bottom: 2px solid #edf2f9; padding: 18px 15px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
    .table tbody td { padding: 18px 15px; vertical-align: middle; border-color: #edf2f9; font-size: 14px; color: #333; }
    .table tbody tr { transition: all 0.2s; }
    .table tbody tr:hover { background-color: #f8fbff; }
    
    /* Row Left Borders */
    .row-green { border-left: 4px solid #1cc88a !important; }
    .row-yellow { border-left: 4px solid #f6c23e !important; }
    .row-red { border-left: 4px solid #e74a3b !important; }
    .row-pending { border-left: 4px solid #858796 !important; }
    
    /* Print Settings */
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .main-card { box-shadow: none !important; border: 1px solid #ccc !important; }
    }
</style>

<div class="container py-5">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0e3e66; letter-spacing: -0.5px;"><i class="fas fa-list-alt text-success"></i> All Establishments</h3>
            <p class="text-muted small mb-0">Manage and export your private department enrollments.</p>
        </div>
        <div>
             <a href="{{ route('JobQuota.dashboard') }}" class="btn btn-outline-secondary px-4 py-2 ms-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <button onclick="exportToExcel()" class="btn btn-success px-4 py-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
                <i class="fas fa-file-excel"></i> Export to Excel
            </button>
            <button onclick="window.print()" class="btn btn-outline-secondary px-4 py-2 ms-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    <!-- Modern Filter Cards -->
    <div class="row mb-4 no-print">
        <!-- All -->
        <div class="col-md-2">
            <a href="{{ route('JobQuota.establishments.all') }}" class="filter-card all {{ !request()->has('filter') ? 'active' : '' }}">
                <div class="filter-icon"><i class="fas fa-building"></i></div>
                <div class="filter-info">
                    <h4>{{ $stats['total'] }}</h4>
                    <p>All</p>
                </div>
            </a>
        </div>
        <!-- Compliant -->
        <div class="col-md-2">
            <a href="{{ route('JobQuota.establishments.all', ['filter' => 'green']) }}" class="filter-card green {{ request('filter') == 'green' ? 'active' : '' }}">
                <div class="filter-icon"><i class="fas fa-check-circle"></i></div>
                <div class="filter-info">
                    <h4>{{ $stats['green'] }}</h4>
                    <p>Compliant</p>
                </div>
            </a>
        </div>
        <!-- Partial -->
        <div class="col-md-2">
            <a href="{{ route('JobQuota.establishments.all', ['filter' => 'yellow']) }}" class="filter-card yellow {{ request('filter') == 'yellow' ? 'active' : '' }}">
                <div class="filter-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="filter-info">
                    <h4>{{ $stats['yellow'] }}</h4>
                    <p>Partial</p>
                </div>
            </a>
        </div>
        <!-- Non-Compliant -->
        <div class="col-md-3">
            <a href="{{ route('JobQuota.establishments.all', ['filter' => 'red']) }}" class="filter-card red {{ request('filter') == 'red' ? 'active' : '' }}">
                <div class="filter-icon"><i class="fas fa-times-circle"></i></div>
                <div class="filter-info">
                    <h4>{{ $stats['red'] }}</h4>
                    <p>Non-Compliant</p>
                </div>
            </a>
        </div>
        <!-- Pending -->
        <div class="col-md-3">
            <a href="{{ route('JobQuota.establishments.all', ['filter' => 'pending']) }}" class="filter-card pending {{ request('filter') == 'pending' ? 'active' : '' }}">
                <div class="filter-icon"><i class="fas fa-clock"></i></div>
                <div class="filter-info">
                    <h4>{{ $stats['pending'] }}</h4>
                    <p>Pending</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="establishmentTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">Establishment Name</th>
                            <th>Division</th>
                            <th>District</th>
                            <th>Status</th>
                            <th class="no-print text-end" width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($establishments as $est)
                        <tr class="
                            @if($est->status == 'green') row-green
                            @elseif($est->status == 'yellow') row-yellow
                            @elseif($est->status == 'red') row-red
                            @else row-pending @endif
                        ">
                            <td class="fw-bold text-muted">{{ $loop->iteration + ($establishments->currentPage() - 1) * $establishments->perPage() }}</td>
                            <td class="fw-semibold" style="color: #0e3e66;">{{ $est->name }}</td>
                            <td>{{ $est->division->name ?? 'N/A' }}</td>
                            <td>{{ $est->district->name ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $est->status == 'green' ? 'success' : ($est->status == 'yellow' ? 'warning text-dark' : ($est->status == 'red' ? 'danger' : 'secondary')) }}" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                    {{ ucfirst($est->status ?? 'pending') }}
                                </span>
                            </td>
                            <td class="no-print text-end">
                                <a href="{{ route('JobQuota.establishment.edit', $est->id) }}" target="_blank" class="btn btn-sm btn-primary shadow-sm" style="border-radius: 6px;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 text-light"></i>
                                <h5>No Records Found</h5>
                                <p>No establishments match your criteria.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-between align-items-center no-print">
        <div>
            <span class="text-muted small">
                Showing {{ $establishments->firstItem() ?? 0 }} to {{ $establishments->lastItem() ?? 0 }} of {{ $establishments->total() }} results
            </span>
        </div>
        <div class="pagination-wrapper">
            {{ $establishments->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    var allDataForExport = @json($allEstablishmentsForExport);

    function exportToExcel() {
        var excelData = allDataForExport.map(function(item, index) {
            return {
                "#": index + 1,
                "Establishment Name": item.name,
                "Division": item.division ? item.division.name : 'N/A',
                "District": item.district ? item.district.name : 'N/A',
                "Status": item.status ? item.status.charAt(0).toUpperCase() + item.status.slice(1) : 'Pending'
            };
        });

        var wb = XLSX.utils.book_new();
        var ws = XLSX.utils.json_to_sheet(excelData);

        ws['!cols'] = [
            { wch: 5 },  // #
            { wch: 35 }, // Establishment Name
            { wch: 15 }, // Division
            { wch: 15 }, // District
            { wch: 12 }  // Status
        ];

        XLSX.utils.book_append_sheet(wb, ws, "Establishments");

        XLSX.writeFile(wb, "Establishments_List.xlsx");
    }
</script>
@endsection