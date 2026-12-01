<!-- resources/views/dashboard.blade.php -->

@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Inter', sans-serif; background: #f8fafc; }
    .card-custom { background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
    .header-gradient { background: linear-gradient(255deg, #000000, #6286C2); color: white; padding: 2rem 0; text-align: center; border-radius: 16px 16px 0 0; }
    .btn-primary-custom { background: #0ea5e9; border: none; }
    .btn-primary-custom:hover { background: #0284c7; }
</style>

<div class="container-fluid py-4 px-4 px-md-5">

    <!-- Title -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-dark">
            HIMMAT CARD SPECIAL CASE PORTAL
        </h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center py-3 rounded-4 shadow-sm">
            <i class="fas fa-check-circle fa-2x"></i> <strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger text-center py-3 rounded-4 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- === DIRECTOR کے لیے: نیا CNIC ایڈ کرنے کا فارم === -->
    @if(auth()->user()->hasRole('Directorpcrdp')) 
    <div class="card-custom mb-5 overflow-hidden">
        <div class="header-gradient">
            <h3 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-3"></i> ADD NEW CNIC RECORD</h3>
        </div>
        <div class="card-body p-5">

            <form method="POST" action="{{ route('himmat.store') }}" id="add-form">
                @csrf

                <div class="row g-4 align-items-end">

                    <!-- CNIC Input -->
                    <div class="col-lg-5">
                        <label class="form-label fw-bold">CNIC Number <span class="text-danger">*</span></label>
                        <input type="text" name="cnic" id="cnic-input" class="form-control form-control-lg" 
                               placeholder="3410100000001" maxlength="13"
                               oninput="this.value = this.value.replace(/\D/g,'')" required>
                        <small class="text-muted">13 digits only</small>
                    </div>

                    <!-- Remarks by Director -->
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Director Remarks</label>
                        <textarea name="director_remarks" rows="3" class="form-control" placeholder="Internal note..."></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-lg-4">
                        <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                            <i class="fas fa-save me-2"></i> SAVE RECORD
                        </button>
                    </div>
                </div>

                <!-- PWD Info Display -->
                <div id="pwd-info" class="mt-4 alert alert-info" style="display:none;">
                    <strong>PWD Record Found:</strong><br>
                    Name: <span id="pwd-name"></span><br>
                    Phone: <span id="pwd-phone"></span><br>
                    District: <span id="pwd-district"></span>
                </div>

                <!-- Error if CNIC already exists -->
                <div id="cnic-exists" class="mt-4 alert alert-warning" style="display:none;">
                   ALREADY SAVE UNDER Record
                </div>

                <!-- نیا: لائیو Himmat Card سٹیٹس -->
                <div id="live-himmat-status" class="mt-5"></div>

            </form>

        </div>
    </div>
    @endif

    <!-- === تمام ریکارڈز کی ٹیبل === -->
    <div class="card-custom overflow-hidden">
        <div class="header-gradient">
            <h3 class="mb-0 fw-bold">
                <i class="fas fa-list me-3"></i>
                {{ Auth::user()->role == 'Directorpcrdp' ? 'ALL RECORDS' : 'ALL RECORDS' }} 
                ({{ $records->total() }})
            </h3>
        </div>

        <div class="table-responsive p-4">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>CNIC</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>District</th>
                        <th>Remarks</th>
                        @if(auth()->user()->hasRole('Directorpcrdp')) 
                            <th>Director Note</th>
                            <th>Updated By</th>
                        @endif
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $index => $record)
                    <tr>
                        <td>{{ $records->firstItem() + $index }}</td>
                        <td><strong>{{ $record->cnic }}</strong></td>
                        <td>{{ $record->name }}</td>
                        <td>{{ $record->phone ?? '-' }}</td>
                        <td>
                            <span class="badge bg-primary text-white">
                                {{ $record->districtName?->name ?? 'District ' . $record->district }}
                            </span>
                        </td>
                        <td>{{ Str::limit($record->remarks, 60) }}</td>

                        @if(auth()->user()->hasRole('Directorpcrdp')) 
                            <td>{{ Str::limit($record->director_remarks, 40) }}</td>
                            <td>
                                @if($record->updatedBy)
                                    {{ $record->updatedBy->name }}<br>
                                    <small class="text-muted">({{ $record->updatedBy->district ?? 'Director' }})</small>
                                @else
                                    -
                                @endif
                            </td>
                        @endif

                        <td>
                            <!-- District User: Remarks ایڈ کرنے کا چھوٹا فارم -->
                            @if(!auth()->user()->hasRole('Directorpcrdp'))
                                <form action="{{ route('himmat.update', $record->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="remarks" class="form-control" 
                                               placeholder="Add remark..." value="{{ $record->remarks }}">
                                        <button class="btn btn-outline-primary btn-sm" type="submit">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </div>
                                </form>
                            @else
                                <span class="text-success"><i class="fas fa-check"></i> Added</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->hasRole('Directorpcrdp') ? 9 : 7 }}" class="text-center py-5 text-muted">
                            کوئی ریکارڈ نہیں ملا
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $records->links() }}
            </div>
        </div>
    </div>

</div>

<!-- JavaScript: مکمل اپ ڈیٹڈ (PWD + Exists + Live Himmat Status) -->
<script>
document.getElementById('cnic-input')?.addEventListener('input', function () {
    let cnic = this.value.trim();
    let box = document.getElementById('live-himmat-status');
    let pwdInfo = document.getElementById('pwd-info');
    let cnicExists = document.getElementById('cnic-exists');

    pwdInfo.style.display = 'none';
    cnicExists.style.display = 'none';
    box.innerHTML = '';

    if (cnic.length !== 13) {
        return;
    }

    box.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" style="width:5rem;height:5rem;"></div>
            <h3 class="mt-4 text-primary fw-bold">Loading Status.....</h3>
        </div>`;

    // پہلے چیک: CNIC موجود ہے؟
    fetch(`/check-cnic/${cnic}`)
        .then(r => r.json())
        .then(data => {
            if (data.exists || data.id) {
                cnicExists.style.display = 'block';
                box.innerHTML = '';
                return;
            }

            // PWD info
            fetch(`/pwd-info/${cnic}`)
                .then(r => r.json())
                .then(pwd => {
                    if (pwd.name) {
                        document.getElementById('pwd-name').textContent = pwd.name;
                        document.getElementById('pwd-phone').textContent = pwd.phone || '-';
                        document.getElementById('pwd-district').textContent = pwd.district;
                        pwdInfo.style.display = 'block';
                    }
                });

            // لائیو Himmat Card سٹیٹس
            fetch(`/himmatcard-status/${cnic}`)
                .then(r => r.text())
                .then(html => {
                    box.innerHTML = html;
                })
                .catch(() => {
                    box.innerHTML = `
                        <div class="alert alert-danger rounded-4 text-center py-5">
                            <h3>سرور ایشو</h3>
                            <a href="/himmatcard-status/${cnic}" target="_blank" class="btn btn-warning btn-lg mt-3">
                            Quick access
                            </a>
                        </div>`;
                });
        })
        .catch(() => {
            box.innerHTML = '<div class="alert alert-danger">نیٹ ورک ایشو</div>';
        });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection